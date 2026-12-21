<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LeadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExternalLeadController extends Controller
{
    public function store(Request $request, LeadService $leadService): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'form_name' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
            'ip_address' => ['nullable', 'string', 'max:45'],
            'country' => ['nullable', 'string', 'max:255'],
            'user_agent' => ['nullable', 'string'],
        ]);

        if (! hash_equals((string) config('services.external_leads.token'), (string) $validated['token'])) {
            return response()->json([
                'message' => 'Unauthorized token.',
            ], 401);
        }

        $lead = $leadService->saveLead($request, $validated['form_name'], [
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'message' => $validated['message'] ?? null,
            'ip_address' => $validated['ip_address'] ?? $request->ip(),
            'country' => $validated['country'] ?? null,
            'user_agent' => $validated['user_agent'] ?? $request->userAgent(),
        ]);

        return response()->json([
            'message' => 'Lead stored successfully.',
            'lead_id' => $lead->id,
        ], 201);
    }
}
