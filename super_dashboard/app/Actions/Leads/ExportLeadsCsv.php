<?php

namespace App\Actions\Leads;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams leads as a spreadsheet-friendly CSV: UTF-8 with BOM (Excel detects the encoding),
 * RFC 4180 quoting, and cells that a spreadsheet would execute as a formula are neutralised.
 */
final class ExportLeadsCsv
{
    public const array HEADINGS = [
        'Lead ID', 'Agency', 'Name', 'Email', 'Phone', 'WhatsApp', 'Status', 'Assigned to', 'Source', 'Package',
        'Destination', 'Travel date', 'Adults', 'Children', 'Budget', 'Inquiries', 'Created at', 'Last activity',
    ];

    /** @param Builder<Lead> $query already filtered and restricted to what the user may see */
    public function stream(Builder $query, string $filename): StreamedResponse
    {
        $query->with([
            'agency' => fn ($q) => $q->withTrashed()->select('id', 'name'),
            'assignee' => fn ($q) => $q->withTrashed()->select('id', 'name'),
            'package:id,title',
        ])->withCount('inquiries');

        return response()->streamDownload(function () use ($query): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, self::HEADINGS, ',', '"', '');

            $query->chunkById(500, function (Collection $leads) use ($out): void {
                foreach ($leads as $lead) {
                    fputcsv($out, array_map(self::cell(...), $this->row($lead)), ',', '"', '');
                }
                flush();
            }, 'leads.id', 'id');

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** @return list<string|int|null> */
    private function row(Lead $lead): array
    {
        return [
            $lead->id,
            $lead->agency?->name,
            $lead->name,
            $lead->email,
            $lead->phone,
            $lead->whatsapp,
            $lead->status->label(),
            $lead->assignee?->name,
            $lead->source,
            $lead->package?->title,
            $lead->destination,
            $lead->travel_date?->format('Y-m-d'),
            $lead->adults,
            $lead->children,
            $lead->budget,
            $lead->inquiries_count,
            $lead->created_at?->format('Y-m-d H:i'),
            $lead->last_activity_at?->format('Y-m-d H:i'),
        ];
    }

    /**
     * Spreadsheet formula injection: a cell starting with = + - @ (or a control character that
     * shifts the cell) is prefixed with an apostrophe so Excel / Sheets treat it as plain text.
     */
    public static function cell(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_int($value)) {
            return (string) $value;
        }

        $value = str_replace(["\r\n", "\r"], "\n", (string) $value);

        return preg_match('/^[=+\-@\t]/', $value) === 1 ? "'".$value : $value;
    }
}
