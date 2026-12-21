<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_QUALIFIED = 'qualified';
    public const STATUS_CONVERTED = 'converted';
    public const STATUS_SPAM = 'spam';

    public const STATUSES = [
        self::STATUS_NEW,
        self::STATUS_CONTACTED,
        self::STATUS_QUALIFIED,
        self::STATUS_CONVERTED,
        self::STATUS_SPAM,
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'form_name',
        'message',
        'ip_address',
        'country',
        'user_agent',
        'status',
        'assigned_to',
    ];

    public function assignedUser()
    {
        return $this->belongsTo(Admin::class, 'assigned_to');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['form_name'] ?? null, function (Builder $query, string $formName) {
                $query->where('form_name', $formName);
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status) {
                $query->where('status', $status);
            })
            ->when($filters['search'] ?? null, function (Builder $query, string $search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('email', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%');
                });
            })
            ->when($filters['date_from'] ?? null, function (Builder $query, string $dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            })
            ->when($filters['date_to'] ?? null, function (Builder $query, string $dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            });
    }

    public static function statusOptions(): array
    {
        return self::STATUSES;
    }

    public static function statusBadgeClass(string $status): string
    {
        return match ($status) {
            self::STATUS_CONTACTED => 'badge-info',
            self::STATUS_QUALIFIED => 'badge-primary',
            self::STATUS_CONVERTED => 'badge-success',
            self::STATUS_SPAM => 'badge-danger',
            default => 'badge-secondary',
        };
    }
}
