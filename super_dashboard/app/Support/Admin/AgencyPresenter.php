<?php

namespace App\Support\Admin;

use App\Models\Agency;

/** Consistent agency shapes for dashboard pages. */
final class AgencyPresenter
{
    /**
     * Compact identity used by every agency-scoped page header (AgencyHeader.vue).
     * Expects: theme, primaryDomain, branding.logo loaded (loads them if missing).
     *
     * @return array<string, mixed>
     */
    public static function summary(Agency $agency): array
    {
        $agency->loadMissing(['theme:id,key,name', 'primaryDomain', 'branding.logo', 'branding.favicon']);

        return [
            'id' => $agency->id,
            'name' => $agency->name,
            'slug' => $agency->slug,
            'status' => $agency->status->value,
            'status_label' => $agency->status->label(),
            'is_demo' => $agency->is_demo,
            'theme' => $agency->theme ? ['key' => $agency->theme->key, 'name' => $agency->theme->name] : null,
            'host' => $agency->primaryDomain?->host,
            'url' => $agency->url('/'),
            'preview_url' => route('admin.agencies.preview', ['agency' => $agency->id]),
            'logo' => $agency->branding?->logo?->url(),
            'icon' => $agency->branding?->favicon?->url(),   // square mark for avatars
            'tokens' => $agency->tokens()->toArray(),
        ];
    }
}
