<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChecklistLead extends Model
{
    use HasFactory;

    protected $table = 'checklist_leads';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'page_url',
        'ip_address'
    ];
}
