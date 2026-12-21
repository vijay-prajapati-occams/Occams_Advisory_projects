<?php

namespace App\Enums;

use App\Enums\Concerns\HasOptions;

enum RoleSlug: string
{
    use HasOptions;

    case SuperAdmin = 'super_admin';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin => 'Admin',
        };
    }
}
