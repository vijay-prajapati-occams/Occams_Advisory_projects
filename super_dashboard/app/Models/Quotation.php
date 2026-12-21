<?php

namespace App\Models;

use App\Enums\DiscountType;
use App\Enums\QuotationStatus;
use App\Models\Concerns\Auditable;
use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Quotation extends Model
{
    use Auditable, BelongsToAgency, HasFactory, SoftDeletes;

    protected $fillable = [
        'agency_id', 'lead_id', 'travel_package_id', 'revision_of_id', 'number', 'version', 'status',
        'customer_name', 'customer_email', 'customer_phone', 'destination', 'package_title', 'travel_start',
        'travel_end', 'adults', 'children', 'adult_price', 'child_price', 'currency', 'hotels', 'activities',
        'transfers', 'tax_rate', 'discount_type', 'discount_value', 'subtotal', 'discount_amount', 'tax_amount',
        'total', 'snapshot', 'valid_until', 'terms', 'notes', 'pdf_path', 'sent_at', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => QuotationStatus::class,
            'discount_type' => DiscountType::class,
            'travel_start' => 'date',
            'travel_end' => 'date',
            'valid_until' => 'date',
            'sent_at' => 'datetime',
            'hotels' => 'array',
            'activities' => 'array',
            'transfers' => 'array',
            'snapshot' => 'array',
            'adult_price' => 'decimal:2',
            'child_price' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'discount_value' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('sort_order');
    }

    public function revisionOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'revision_of_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(self::class, 'revision_of_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isEditable(): bool
    {
        return $this->status === QuotationStatus::Draft;
    }

    public function reference(): string
    {
        return $this->version > 1 ? "{$this->number}-R{$this->version}" : $this->number;
    }
}
