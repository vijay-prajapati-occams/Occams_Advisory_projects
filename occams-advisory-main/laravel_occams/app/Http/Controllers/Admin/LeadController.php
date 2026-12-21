<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Lead;
use App\Services\AdminActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('view-leads');

        $adminUser = Auth::guard('admin')->user();

        $validator = Validator::make($request->query(), [
            'form_name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:' . implode(',', Lead::statusOptions())],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $filters = collect($validator->validated())
            ->map(function ($value) {
                return is_string($value) ? trim($value) : $value;
            })
            ->filter(function ($value) {
                return !($value === null || $value === '');
            })
            ->all();

        $leads = Lead::with('assignedUser')
            ->filter($filters)
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $statsQuery = Lead::query();

        return view('admin.leads.index', [
            'leads' => $leads,
            'filters' => $filters,
            'statuses' => Lead::statusOptions(),
            'formNames' => Lead::query()->select('form_name')->distinct()->orderBy('form_name')->pluck('form_name'),
            'admins' => Admin::orderBy('name')->get(['id', 'name', 'email']),
            'canAssignLead' => $adminUser->can('assign-leads'),
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'new' => (clone $statsQuery)->where('status', Lead::STATUS_NEW)->count(),
                'contacted' => (clone $statsQuery)->where('status', Lead::STATUS_CONTACTED)->count(),
                'converted' => (clone $statsQuery)->where('status', Lead::STATUS_CONVERTED)->count(),
                'assigned_to_me' => (clone $statsQuery)->where('assigned_to', $adminUser->id)->count(),
            ],
        ]);
    }

    public function show(Lead $lead): View
    {
        $this->authorize('view-leads');

        $lead->load('assignedUser');

        return view('admin.leads.show', [
            'lead' => $lead,
            'statuses' => Lead::statusOptions(),
            'admins' => Admin::orderBy('name')->get(['id', 'name', 'email']),
            'canAssignLead' => Auth::guard('admin')->user()->can('assign-leads'),
            'canUpdateStatus' => Auth::guard('admin')->user()->can('update-lead-status', $lead),
        ]);
    }

    public function assign(Request $request, Lead $lead): JsonResponse
    {
        $this->authorize('assign-leads');

        $validated = $request->validate([
            'assigned_to' => ['nullable', 'exists:admins,id'],
        ]);

        $lead->update([
            'assigned_to' => $validated['assigned_to'] ?? null,
        ]);

        $lead->load('assignedUser');

        AdminActivityLogger::log(
            'lead.assigned',
            $lead,
            'Lead assignment updated',
            'Lead ownership was updated in the pipeline.',
            [
                'assigned_to' => $lead->assigned_to,
                'assigned_name' => $lead->assignedUser?->name,
            ]
        );

        return response()->json([
            'message' => 'Lead assigned successfully.',
            'assigned_to' => $lead->assigned_to,
            'assigned_name' => $lead->assignedUser?->name ?? 'Unassigned',
        ]);
    }

    public function updateStatus(Request $request, Lead $lead): JsonResponse
    {
        $this->authorize('update-lead-status', $lead);

        $validated = $request->validate([
            'status' => ['required', 'in:' . implode(',', Lead::statusOptions())],
        ]);

        $lead->update([
            'status' => $validated['status'],
        ]);

        AdminActivityLogger::log(
            'lead.status_updated',
            $lead,
            'Lead status changed',
            'Lead status was updated in the CRM.',
            [
                'status' => $lead->status,
            ]
        );

        return response()->json([
            'message' => 'Lead status updated successfully.',
            'status' => $lead->status,
            'badgeClass' => Lead::statusBadgeClass($lead->status),
        ]);
    }

    public function destroy(Lead $lead): RedirectResponse
    {
        $this->authorize('delete-leads');

        AdminActivityLogger::log(
            'lead.deleted',
            $lead,
            'Lead deleted',
            'A lead record was permanently removed from the CRM.',
            [
                'email' => $lead->email,
                'form_name' => $lead->form_name,
            ]
        );

        $lead->delete();

        return redirect()
            ->route('admin.leads.index')
            ->with('success', 'Lead deleted successfully.');
    }

    public function export(Request $request)
    {
        $this->authorize('view-leads');

        $validator = Validator::make($request->query(), [
            'form_name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:' . implode(',', Lead::statusOptions())],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $filters = collect($validator->validated())
            ->map(function ($value) {
                return is_string($value) ? trim($value) : $value;
            })
            ->filter(function ($value) {
                return !($value === null || $value === '');
            })
            ->all();

        $leads = Lead::with('assignedUser')
            ->filter($filters)
            ->latest()
            ->get();

        $fileName = 'leads-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $fileName,
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($leads) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Name',
                'Email',
                'Phone',
                'Form Name',
                'Message',
                'IP Address',
                'Country',
                'User Agent',
                'Status',
                'Assigned To',
                'Created At',
            ]);

            foreach ($leads as $lead) {
                fputcsv($handle, [
                    $lead->id,
                    $lead->name,
                    $lead->email,
                    $lead->phone,
                    $lead->form_name,
                    $lead->message,
                    $lead->ip_address,
                    $lead->country,
                    $lead->user_agent,
                    $lead->status,
                    $lead->assignedUser?->name,
                    optional($lead->created_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
