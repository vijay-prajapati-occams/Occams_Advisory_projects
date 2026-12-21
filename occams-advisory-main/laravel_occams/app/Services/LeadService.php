<?php

namespace App\Services;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadService
{
    public function saveLead(Request $request, string $formName, array $overrides = []): Lead
    {
        return Lead::create([
            'name' => $overrides['name'] ?? ($request->input('name') ?: null),
            'email' => $overrides['email'] ?? $request->input('email'),
            'phone' => $overrides['phone'] ?? ($request->input('phone') ?: null),
            'form_name' => $formName,
            'message' => $overrides['message'] ?? ($request->input('message') ?: null),
            'ip_address' => $overrides['ip_address'] ?? $request->ip(),
            'country' => $overrides['country'] ?? null,
            // 'user_agent' => $overrides['user_agent'] ?? $request->userAgent(),
            'status' => $overrides['status'] ?? Lead::STATUS_NEW,
            'assigned_to' => $overrides['assigned_to'] ?? null,
        ]);
    }
}
