<?php

namespace App\Services;

use App\Models\Agency;
use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Writes the audit trail. Only actions performed by a signed-in dashboard user are
 * recorded automatically; seeders and background jobs stay silent unless they call record().
 */
class AuditLogger
{
    private const array REDACTED = ['password', 'remember_token', 'preview_token', 'verification_token', 'idempotency_key'];

    private const array NOISE = ['updated_at', 'created_at', 'content_version', 'content_updated_at', 'last_activity_at', 'view_count'];

    private bool $muted = false;

    /** Suppress automatic model logging while $callback runs (e.g. inside larger actions that log once). */
    public function withoutLogging(callable $callback): mixed
    {
        $previous = $this->muted;
        $this->muted = true;

        try {
            return $callback();
        } finally {
            $this->muted = $previous;
        }
    }

    public function record(
        string $action,
        string $description,
        ?Model $subject = null,
        Agency|int|null $agency = null,
        ?array $changes = null,
    ): ?AuditLog {
        $request = app()->runningInConsole() ? null : request();

        return AuditLog::create([
            'user_id' => auth()->id(),
            'agency_id' => $agency instanceof Agency ? $agency->getKey() : ($agency ?? $this->agencyIdOf($subject)),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'description' => Str::limit($description, 480),
            'changes' => $changes ?: null,
            'ip_address' => $request?->ip(),
            'user_agent' => Str::limit((string) $request?->userAgent(), 480) ?: null,
            'created_at' => now(),
        ]);
    }

    public function modelEvent(Model $model, string $event): void
    {
        if ($this->muted || ! auth()->check()) {
            return;
        }

        $changes = null;

        if ($event === 'updated') {
            $changes = $this->diff($model);

            if ($changes === []) {
                return;
            }
        }

        $name = Str::of(class_basename($model))->snake(' ')->toString();
        $label = $model->getAttribute('name') ?? $model->getAttribute('title') ?? $model->getAttribute('number') ?? '#'.$model->getKey();

        $this->record(
            action: Str::of(class_basename($model))->snake()->toString().'.'.$event,
            description: ucfirst("$name \"$label\" $event"),
            subject: $model,
            changes: $changes,
        );
    }

    /** @return array<string, array{from: mixed, to: mixed}> */
    private function diff(Model $model): array
    {
        $diff = [];

        foreach ($model->getChanges() as $key => $new) {
            if (in_array($key, self::NOISE, true)) {
                continue;
            }

            $old = $model->getOriginal($key);

            if (in_array($key, self::REDACTED, true)) {
                [$old, $new] = ['[redacted]', '[redacted]'];
            }

            $diff[$key] = ['from' => $this->scalar($old), 'to' => $this->scalar($new)];
        }

        return $diff;
    }

    private function scalar(mixed $value): mixed
    {
        if ($value instanceof \BackedEnum) {
            return $value->value;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('c');
        }
        if (is_string($value)) {
            return Str::limit($value, 300);
        }

        return is_scalar($value) || $value === null ? $value : Str::limit(json_encode($value), 300);
    }

    private function agencyIdOf(?Model $subject): ?int
    {
        return match (true) {
            $subject instanceof Agency => $subject->getKey(),
            $subject !== null && $subject->getAttribute('agency_id') !== null => (int) $subject->getAttribute('agency_id'),
            default => null,
        };
    }
}
