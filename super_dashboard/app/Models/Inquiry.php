<?php

namespace App\Models;

use App\Enums\InquiryType;
use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inquiry extends Model
{
    use BelongsToAgency, HasFactory, SoftDeletes;

    protected $fillable = [
        'agency_id', 'lead_id', 'travel_package_id', 'type', 'name', 'email', 'phone', 'whatsapp', 'destination',
        'travel_date', 'adults', 'children', 'budget', 'package_title', 'message', 'source_url', 'ip_hash',
        'user_agent', 'read_at',
    ];

    protected $hidden = ['ip_hash'];

    protected function casts(): array
    {
        return ['type' => InquiryType::class, 'travel_date' => 'date', 'read_at' => 'datetime'];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id');
    }
}
