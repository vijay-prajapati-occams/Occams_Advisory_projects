<?php

namespace App\Services;

use App\Models\AdminActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AdminActivityLogger
{
    public static function log(
        string $action,
        ?Model $subject = null,
        ?string $title = null,
        ?string $description = null,
        array $properties = []
    ): void {
        $request = request();
        $admin = Auth::guard('admin')->user();

        AdminActivityLog::query()->create([
            'admin_id' => $admin?->id,
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'title' => $title ?? self::defaultTitle($action, $subject),
            'description' => $description,
            'properties' => $properties,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }

    protected static function defaultTitle(string $action, ?Model $subject = null): string
    {
        if ($subject === null) {
            return ucfirst(str_replace(['.', '_'], ' ', $action));
        }

        return ucfirst(str_replace(['.', '_'], ' ', $action)) . ' ' . class_basename($subject);
    }
}
