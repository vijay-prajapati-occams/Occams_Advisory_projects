<?php

namespace App\Jobs;

use App\Actions\Agency\GenerateWebsite;
use App\Actions\Agency\WebsiteBlueprint;
use App\Exceptions\WebsiteNotReadyException;
use App\Http\Requests\Admin\Agency\UpdateAgencyRequest;
use App\Models\AgencyImport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Ramsey\Uuid\Uuid;

/**
 * Creates the agencies of a confirmed CSV import, one independent transaction per row.
 * Each row has a deterministic idempotency key, so a retried job never creates duplicates.
 */
class ImportAgencies implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 600;

    public function __construct(public readonly int $importId, public readonly bool $canPublish) {}

    public function handle(GenerateWebsite $generate): void
    {
        $import = AgencyImport::find($this->importId);

        if ($import === null || $import->status === 'completed') {
            return;
        }

        $import->update(['status' => 'processing']);

        $results = $import->results ?? [];
        $created = 0;
        $failed = 0;

        foreach ($results as $index => $row) {
            if (! empty($row['errors'])) {
                $failed++;

                continue;
            }

            try {
                $agency = $generate->handle(WebsiteBlueprint::fromArray([
                    ...UpdateAgencyRequest::normalise($row['data']),
                    'theme_id' => $row['data']['theme_id'],
                    'destination_ids' => $row['data']['destination_ids'],
                    'tokens' => $row['data']['tokens'] ?? [],
                    'slug' => $row['data']['slug'] ?? null,
                    'publish' => $this->canPublish && ($row['data']['publish'] ?? false),
                    'is_demo' => $row['data']['is_demo'] ?? true,
                    'idempotency_key' => Uuid::uuid5(Uuid::NAMESPACE_URL, "agency-import:{$import->id}:{$row['line']}")->toString(),
                    'created_by' => $import->user_id,
                ]));

                $results[$index]['agency'] = ['id' => $agency->id, 'name' => $agency->name, 'host' => $agency->primaryDomain?->host, 'status' => $agency->status->value];
                $created++;
            } catch (WebsiteNotReadyException $e) {
                $results[$index]['errors'] = [$e->getMessage()];
                $failed++;
            } catch (\Throwable $e) {
                report($e);
                $results[$index]['errors'] = ['This website could not be created. Please try this row again.'];
                $failed++;
            }
        }

        $import->update(['status' => 'completed', 'results' => $results, 'created_count' => $created, 'failed_count' => $failed]);
    }
}
