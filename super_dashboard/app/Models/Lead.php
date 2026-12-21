<?php

namespace App\Models;

use App\Enums\LeadStatus;
use App\Models\Concerns\BelongsToAgency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use BelongsToAgency, HasFactory, SoftDeletes;

    protected $fillable = [
        'agency_id', 'name', 'email', 'phone', 'whatsapp', 'status', 'source', 'assigned_to', 'travel_package_id',
        'destination', 'travel_date', 'adults', 'children', 'budget', 'last_activity_at',
    ];

    protected function casts(): array
    {
        return ['status' => LeadStatus::class, 'travel_date' => 'date', 'last_activity_at' => 'datetime'];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'travel_package_id');
    }

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class)->latest();
    }

    public function notes(): HasMany
    {
        return $this->hasMany(LeadNote::class)->latest();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class)->latest('created_at')->latest('id');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class)->latest();
    }

    public function recordActivity(string $type, string $description, array $meta = [], ?User $user = null): LeadActivity
    {
        $this->forceFill(['last_activity_at' => now()])->saveQuietly();

        return $this->activities()->create([
            'agency_id' => $this->agency_id,
            'user_id' => $user?->getKey() ?? auth()->id(),
            'type' => $type,
            'description' => $description,
            'meta' => $meta ?: null,
            'created_at' => now(),
        ]);
    }
}
