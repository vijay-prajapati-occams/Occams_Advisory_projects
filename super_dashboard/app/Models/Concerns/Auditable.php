<?php

namespace App\Models\Concerns;

use App\Services\AuditLogger;

/**
 * Records create / update / delete events for the model in the audit log
 * whenever they are performed by a signed-in dashboard user.
 */
trait Auditable
{
    public static function bootAuditable(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::$event(function ($model) use ($event): void {
                app(AuditLogger::class)->modelEvent($model, $event);
            });
        }
    }
}
