<?php

namespace App\Support;

/**
 * The single source of truth for dashboard permissions.
 * Super Admins implicitly hold all of them; the restricted "Admin" role is granted a subset.
 */
final class Permissions
{
    /** @var array<string, array<string, string>> group => [slug => label] */
    public const array MAP = [
        'Agency websites' => [
            'agencies.view' => 'View agency websites',
            'agencies.create' => 'Create & clone agency websites',
            'agencies.update' => 'Edit agency details',
            'agencies.publish' => 'Publish, suspend & archive websites',
            'agencies.delete' => 'Delete agency websites',
        ],
        'Website content' => [
            'content.manage' => 'Manage branding, pages, sections & menus',
            'seo.manage' => 'Manage SEO settings',
            'domains.manage' => 'Manage domains',
            'media.manage' => 'Manage the media library',
        ],
        'Master catalogue' => [
            'catalog.view' => 'View destinations & master packages',
            'catalog.manage' => 'Manage destinations, packages & categories',
            'themes.manage' => 'Manage themes & presets',
        ],
        'Sales' => [
            'leads.view' => 'View inquiries & leads',
            'leads.manage' => 'Update, assign & annotate leads',
            'leads.export' => 'Export leads',
            'quotations.manage' => 'Create & send quotations',
        ],
        'Platform' => [
            'analytics.view' => 'View website analytics',
            'users.manage' => 'Manage admin users',
            'settings.manage' => 'Manage platform settings',
            'audit.view' => 'View audit logs',
        ],
    ];

    /** Granted to the built-in Admin role. Global catalogue, users and platform settings stay Super Admin only. */
    public const array ADMIN_DEFAULTS = [
        'agencies.view', 'agencies.update', 'content.manage', 'seo.manage', 'media.manage', 'catalog.view',
        'leads.view', 'leads.manage', 'leads.export', 'quotations.manage', 'analytics.view',
    ];

    /** @return list<string> */
    public static function slugs(): array
    {
        return array_merge(...array_map('array_keys', array_values(self::MAP)));
    }

    public static function exists(string $slug): bool
    {
        return in_array($slug, self::slugs(), true);
    }
}
