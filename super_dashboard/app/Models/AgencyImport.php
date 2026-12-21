<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyImport extends Model
{
    protected $fillable = ['user_id', 'filename', 'status', 'total_rows', 'created_count', 'failed_count', 'results'];

    protected function casts(): array
    {
        return ['results' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
