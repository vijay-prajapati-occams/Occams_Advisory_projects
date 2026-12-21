@extends('layouts.admin_layout2')

@php
    $adminUser = auth('admin')->user();
@endphp

@section('top_css')
    <style>
        .leads-shell {
            display: grid;
            gap: 24px;
        }

        .leads-hero {
            background: linear-gradient(135deg, #0f141b 0%, #33241c 52%, #F47B39 100%);
            border-radius: 24px;
            padding: 22px 28px;
            color: #fff;
            box-shadow: 0 18px 40px rgba(18, 58, 123, 0.18);
        }

        .leads-hero__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .leads-hero__title {
            margin: 16px 0 8px;
            font-size: 30px;
            font-weight: 600;
            line-height: 1.1;
            color: #fff;
        }

        .leads-hero__subtitle {
            max-width: 700px;
            margin: 0;
            color: rgba(255, 255, 255, 0.82);
            font-size: 14px;
            line-height: 1.55;
        }

        .leads-hero__actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            height: 100%;
        }

        .leads-export-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 14px;
            background: rgba(16, 24, 34, 0.82);
            color: #f4f7fb;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 12px 24px rgba(9, 28, 59, 0.18);
        }

        .leads-export-btn:hover {
            color: #fff;
            background: rgba(244, 123, 57, 0.14);
            border-color: rgba(244, 123, 57, 0.22);
        }

        .leads-stat-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 18px;
        }

        .leads-stat-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.045) 0%, rgba(255, 255, 255, 0.02) 100%);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            padding: 22px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03), 0 10px 30px rgba(29, 52, 84, 0.08);
        }

        .leads-stat-card::after {
            content: "";
            position: absolute;
            right: -26px;
            top: -26px;
            width: 94px;
            height: 94px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(244, 123, 57, 0.18) 0%, transparent 70%);
            pointer-events: none;
        }

        .leads-stat-card__label {
            display: block;
            color: var(--color-text-tertiary);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .leads-stat-card__value {
            margin: 0;
            color: var(--color-text-primary);
            font-size: 36px;
            font-weight: 500;
            line-height: 1;
        }

        .leads-stat-card__hint {
            display: block;
            margin-top: 6px;
            color: var(--color-text-tertiary);
            font-size: 12px;
            line-height: 1.5;
        }

        .leads-panel {
            background: linear-gradient(180deg, rgba(23, 31, 43, 0.97) 0%, rgba(17, 24, 34, 0.99) 100%);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            box-shadow: 0 16px 38px rgba(8, 14, 22, 0.2);
            overflow: hidden;
        }

        .leads-panel__header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 24px 28px 0;
        }

        .leads-panel__title {
            margin: 0;
            color: #eef4fb;
            font-size: 22px;
            font-weight: 700;
        }

        .leads-panel__desc {
            margin: 6px 0 0;
            color: #8fa4be;
            font-size: 14px;
        }

        .leads-chip-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .leads-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 999px;
            color: #d8e3ef;
            background: rgba(255, 255, 255, 0.05);
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s ease;
        }

        .leads-chip:hover,
        .leads-chip.is-active {
            color: #f8fbff;
            border-color: rgba(244, 123, 57, 0.22);
            background: rgba(244, 123, 57, 0.12);
        }

        .leads-filter-wrap {
            padding: 24px 28px 28px;
        }

        .leads-filter-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.9fr 0.8fr 0.8fr 1.2fr;
            gap: 18px;
        }

        .leads-label {
            display: block;
            margin-bottom: 8px;
            color: #9db0c5;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .leads-input,
        .leads-select {
            width: 100%;
            min-height: 46px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.04);
            box-shadow: none;
            padding: 0 14px;
            color: #eef4fb;
        }

        .leads-select,
        .lead-status-select,
        .lead-assign-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: #222b37;
            color: #eef4fb;
        }

        .leads-select option,
        .lead-status-select option,
        .lead-assign-select option {
            background: #182230;
            color: #eef4fb;
        }

        .leads-input:focus,
        .leads-select:focus {
            border-color: rgba(240, 112, 48, 0.5);
            background: rgba(255, 255, 255, 0.03);
            box-shadow: 0 0 0 3px rgba(240, 112, 48, 0.10);
            outline: none;
        }

        .leads-filter-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
        }

        .leads-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border: 0;
            border-radius: 14px;
            background: #f07030;
            color: #fff;
            font-weight: 700;
            box-shadow: 0 14px 28px rgba(240, 112, 48, 0.18);
        }

        .leads-btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #c9d7e7;
            font-weight: 700;
            padding: 12px 14px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
        }

        .leads-table-wrap {
            padding: 0 28px 28px;
        }

        .leads-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 14px;
            table-layout: fixed;
        }

        .leads-table thead th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: rgba(255, 255, 255, 0.04);
            color: var(--color-text-tertiary);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 16px 18px;
            border-top: 0;
            border-bottom: 0;
        }

        .leads-table thead th:first-child {
            border-top-left-radius: 16px;
            border-bottom-left-radius: 16px;
        }

        .leads-table thead th:last-child {
            border-top-right-radius: 16px;
            border-bottom-right-radius: 16px;
        }

        .leads-table tbody tr {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .leads-table tbody tr:hover {
            transform: translateY(-1px);
        }

        .leads-table tbody td {
            padding: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.035);
            border-bottom: 1px solid rgba(255, 255, 255, 0.035);
            vertical-align: middle;
            background: rgba(255, 255, 255, 0.02);
        }

        .leads-table tbody td:first-child {
            border-left: 1px solid rgba(255, 255, 255, 0.035);
            border-top-left-radius: 18px;
            border-bottom-left-radius: 18px;
            padding-left: 26px;
        }

        .leads-table tbody td:last-child {
            border-right: 1px solid rgba(255, 255, 255, 0.035);
            border-top-right-radius: 18px;
            border-bottom-right-radius: 18px;
            padding-right: 26px;
        }

        .lead-person__name {
            margin: 0;
            color: #f4f7fb;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.35;
        }

        .lead-person__meta,
        .lead-muted {
            display: block;
            color: #90a4bb;
            font-size: 12px;
            margin-top: 5px;
            line-height: 1.45;
        }

        .lead-truncate {
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            vertical-align: bottom;
            color: #e3ebf5;
        }

        .lead-source {
            display: inline-flex;
            align-items: center;
            max-width: 100%;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.05);
            color: #b6cadf;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.35;
        }

        .lead-status-stack,
        .lead-assignee-stack {
            display: grid;
            gap: 10px;
        }

        .lead-status-select,
        .lead-assign-select {
            width: 100%;
            min-width: 0;
            min-height: 44px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: #222b37;
            padding: 0 12px;
            color: white;
        }

        .lead-date {
            display: grid;
            gap: 4px;
        }

        .lead-date strong {
            display: block;
            color: #f4f7fb;
            font-size: 14px;
            line-height: 1.35;
        }

        .lead-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .lead-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 116px;
            min-height: 44px;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .lead-action-btn--view {
            background: rgba(240, 112, 48, 0.12);
            color: #f07030;
        }

        .lead-action-btn--delete {
            background: rgba(244, 123, 57, 0.14);
            color: #d33d53;
        }

        .leads-footer {
            padding: 0 28px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .leads-empty {
            padding: 48px 20px;
            text-align: center;
            color: #90a4bb;
        }

        .leads-empty__icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 16px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.05);
            color: #0087bd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .leads-table thead th:nth-child(1),
        .leads-table tbody td:nth-child(1) {
            width: 22%;
        }

        .leads-table thead th:nth-child(2),
        .leads-table tbody td:nth-child(2) {
            width: 20%;
        }

        .leads-table thead th:nth-child(3),
        .leads-table tbody td:nth-child(3) {
            width: 16%;
        }

        .leads-table thead th:nth-child(4),
        .leads-table tbody td:nth-child(4) {
            width: 19%;
        }

        .leads-table thead th:nth-child(5),
        .leads-table tbody td:nth-child(5) {
            width: 10%;
        }

        .leads-table thead th:nth-child(6),
        .leads-table tbody td:nth-child(6) {
            width: 13%;
        }

        .pagination {
            gap: 8px;
            margin-bottom: 0;
        }

        .pagination .page-item .page-link {
            min-width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.04);
            color: #dce7f2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            box-shadow: none;
        }

        .pagination .page-item.active .page-link {
            background: #f07030;
            border-color: #f07030;
            color: #fff;
            box-shadow: 0 10px 22px rgba(240, 112, 48, 0.22);
        }

        .pagination .page-item.disabled .page-link {
            opacity: 0.45;
            color: #7f93aa;
        }

        @media (max-width: 1200px) {
            .leads-stat-grid,
            .leads-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .leads-table {
                table-layout: auto;
            }
        }

        @media (max-width: 767px) {
            .leads-hero,
            .leads-filter-wrap,
            .leads-table-wrap,
            .leads-footer,
            .leads-panel__header {
                padding-left: 18px;
                padding-right: 18px;
            }

            .leads-hero__actions {
                justify-content: flex-start;
                margin-top: 20px;
            }

            .leads-stat-grid,
            .leads-filter-grid {
                grid-template-columns: 1fr;
            }

            .lead-truncate {
                max-width: 180px;
            }

            .leads-table {
                min-width: 980px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="main_content_iner">
        <div class="container-fluid p-0">
            <div class="leads-shell">
                <section class="leads-hero">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <span class="leads-hero__eyebrow">
                                <i class="fas fa-sparkles"></i>
                                Revenue Pipeline
                            </span>
                            <h1 class="leads-hero__title">Leads Management</h1>
                            <p class="leads-hero__subtitle">
                                Track every enquiry across forms, assign ownership, and move high-intent leads through your pipeline with more clarity.
                            </p>
                        </div>
                        <div class="col-lg-4">
                            <div class="leads-hero__actions">
                                <a href="{{ route('admin.leads.export', request()->query()) }}" class="leads-export-btn">
                                    <i class="fa fa-download"></i>
                                    Export CSV
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="leads-stat-grid">
                    <div class="leads-stat-card">
                        <span class="leads-stat-card__label">Total Leads</span>
                        <p class="leads-stat-card__value">{{ $stats['total'] }}</p>
                        <span class="leads-stat-card__hint">All enquiries collected</span>
                    </div>
                    <div class="leads-stat-card">
                        <span class="leads-stat-card__label">New</span>
                        <p class="leads-stat-card__value">{{ $stats['new'] }}</p>
                        <span class="leads-stat-card__hint">Fresh leads awaiting action</span>
                    </div>
                    <div class="leads-stat-card">
                        <span class="leads-stat-card__label">Contacted</span>
                        <p class="leads-stat-card__value">{{ $stats['contacted'] }}</p>
                        <span class="leads-stat-card__hint">Outreach already started</span>
                    </div>
                    <div class="leads-stat-card">
                        <span class="leads-stat-card__label">Converted</span>
                        <p class="leads-stat-card__value">{{ $stats['converted'] }}</p>
                        <span class="leads-stat-card__hint">Successful conversions</span>
                    </div>
                    <div class="leads-stat-card">
                        <span class="leads-stat-card__label">Assigned To Me</span>
                        <p class="leads-stat-card__value">{{ $stats['assigned_to_me'] }}</p>
                        <span class="leads-stat-card__hint">Open ownership on your desk</span>
                    </div>
                </section>

                <section class="leads-panel">
                    <div class="leads-panel__header">
                        <div>
                            <h2 class="leads-panel__title">Pipeline Workspace</h2>
                            <p class="leads-panel__desc">Filter by source, status, time period, or direct contact details.</p>
                        </div>
                        <div class="leads-chip-group">
                            <a href="{{ route('admin.leads.index') }}" class="leads-chip {{ !($filters['status'] ?? null) ? 'is-active' : '' }}">
                                All
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['status' => 'new']) }}" class="leads-chip {{ ($filters['status'] ?? null) === 'new' ? 'is-active' : '' }}">
                                New
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['status' => 'contacted']) }}" class="leads-chip {{ ($filters['status'] ?? null) === 'contacted' ? 'is-active' : '' }}">
                                Contacted
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['status' => 'converted']) }}" class="leads-chip {{ ($filters['status'] ?? null) === 'converted' ? 'is-active' : '' }}">
                                Converted
                            </a>
                        </div>
                    </div>

                    <div class="leads-filter-wrap">
                        <form method="GET" action="{{ route('admin.leads.index') }}" id="leadFiltersForm">
                            <div class="leads-filter-grid">
                                <div>
                                    <label class="leads-label">Form Name</label>
                                    <select name="form_name" class="leads-select">
                                        <option value="">All Forms</option>
                                        @foreach ($formNames as $formName)
                                            <option value="{{ $formName }}" @selected(($filters['form_name'] ?? '') === $formName)>
                                                {{ $formName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="leads-label">Status</label>
                                    <select name="status" class="leads-select">
                                        <option value="">All Statuses</option>
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>
                                                {{ ucfirst($status) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="leads-label">Date From</label>
                                    <input type="date" name="date_from" class="leads-input" value="{{ $filters['date_from'] ?? '' }}">
                                </div>
                                <div>
                                    <label class="leads-label">Date To</label>
                                    <input type="date" name="date_to" class="leads-input" value="{{ $filters['date_to'] ?? '' }}">
                                </div>
                                <div>
                                    <label class="leads-label">Search</label>
                                    <input type="text" name="search" class="leads-input" placeholder="Email or phone" value="{{ $filters['search'] ?? '' }}">
                                </div>
                            </div>
                            <div class="leads-filter-actions">
                                <button type="submit" class="leads-btn-primary">
                                    <i class="fas fa-sliders-h"></i>
                                    Apply Filters
                                </button>
                                <a href="{{ route('admin.leads.index') }}" class="leads-btn-ghost">
                                    <i class="fas fa-rotate-left"></i>
                                    Clear All
                                </a>
                            </div>
                        </form>
                    </div>

                    <div class="leads-table-wrap">
                        <div class="table-responsive">
                            <table class="leads-table">
                                <thead>
                                    <tr>
                                        <th>Lead</th>
                                        <th>Source</th>
                                        <th>Status</th>
                                        <th>Assigned To</th>
                                        <th>Date</th>
                                        <th style="min-width: 170px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($leads as $lead)
                                        @php
                                            $canUpdateStatus = $adminUser && $adminUser->can('update-lead-status', $lead);
                                            $assigneeName = $lead->assignedUser?->name ?: 'Unassigned';
                                            $assigneeInitials = collect(explode(' ', trim($assigneeName)))
                                                ->filter()
                                                ->take(2)
                                                ->map(fn ($segment) => strtoupper(substr($segment, 0, 1)))
                                                ->implode('');
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="lead-person">
                                                    <p class="lead-person__name">{{ $lead->name ?: 'Unnamed Lead' }}</p>
                                                    <span class="lead-truncate" title="{{ $lead->email }}">{{ $lead->email }}</span>
                                                    <span class="lead-person__meta">{{ $lead->phone ?: 'Phone not available' }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="lead-source" title="{{ $lead->form_name }}">
                                                    {{ \Illuminate\Support\Str::limit($lead->form_name, 30) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="lead-status-stack">
                                                    <select
                                                        class="lead-status-select js-status-update"
                                                        data-url="{{ route('admin.leads.update-status', $lead) }}"
                                                        data-current-status="{{ $lead->status }}"
                                                        @disabled(! $canUpdateStatus)
                                                    >
                                                        @foreach ($statuses as $status)
                                                            <option value="{{ $status }}" @selected($lead->status === $status)>
                                                                {{ ucfirst($status) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="lead-assignee-stack">
                                                    @if ($canAssignLead)
                                                        <select class="lead-assign-select js-assign-lead" data-url="{{ route('admin.leads.assign', $lead) }}">
                                                            <option value="">Unassigned</option>
                                                            @foreach ($admins as $admin)
                                                                <option value="{{ $admin->id }}" @selected((int) $lead->assigned_to === (int) $admin->id)>
                                                                    {{ $admin->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    @else
                                                        <select class="lead-assign-select" disabled>
                                                            <option>{{ $assigneeName }}</option>
                                                        </select>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="lead-date">
                                                    <strong>{{ $lead->created_at?->format('d M Y') }}</strong>
                                                    <span class="lead-muted">{{ $lead->created_at?->format('h:i A') }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="lead-actions">
                                                    <a href="{{ route('admin.leads.show', $lead) }}" class="lead-action-btn lead-action-btn--view">
                                                        <i class="fas fa-eye"></i>
                                                        View
                                                    </a>
                                                    @if ($adminUser && $adminUser->can('delete-leads'))
                                                        <button
                                                            type="button"
                                                            class="lead-action-btn lead-action-btn--delete js-delete-lead"
                                                            data-action="{{ route('admin.leads.destroy', $lead) }}"
                                                            data-name="{{ $lead->email }}"
                                                        >
                                                            <i class="fas fa-trash"></i>
                                                            Delete
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">
                                                <div class="leads-empty">
                                                    <div class="leads-empty__icon">
                                                        <i class="fas fa-inbox"></i>
                                                    </div>
                                                    <h4>No leads found</h4>
                                                    <p class="mb-0">Try adjusting your filters or wait for new enquiries to arrive.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="leads-footer">
                        <p class="mb-0 lead-muted">Showing {{ $leads->firstItem() ?? 0 }} to {{ $leads->lastItem() ?? 0 }} of {{ $leads->total() }} leads</p>
                        {{ $leads->links() }}
                    </div>
                </section>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteLeadModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST" id="deleteLeadForm">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Lead</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-0">Are you sure you want to permanently delete this lead?</p>
                        <p class="font-weight-bold mb-0 mt-2" id="deleteLeadName"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete Lead</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('bottom_script')
    <script>
        $(function () {
            $('#leadFiltersForm').on('submit', function () {
                const form = $(this);

                form.find('input, select').each(function () {
                    const field = $(this);

                    if (!field.val()) {
                        field.prop('disabled', true);
                    }
                });
            });

            $('.js-status-update').on('change', function () {
                const select = $(this);
                const previousStatus = select.data('current-status');
                const row = select.closest('.lead-status-stack');

                $.ajax({
                    url: select.data('url'),
                    type: 'PATCH',
                    data: {
                        status: select.val()
                    },
                    success: function (response) {
                        select.data('current-status', response.status);
                        successSwal(response.message);
                    },
                    error: function (xhr) {
                        select.val(previousStatus);
                        errorSwal(xhr.responseJSON?.message || 'Unable to update lead status.');
                    }
                });
            });

            $('.js-assign-lead').on('change', function () {
                const select = $(this);
                const card = select.closest('.lead-assignee-stack');

                $.ajax({
                    url: select.data('url'),
                    type: 'PATCH',
                    data: {
                        assigned_to: select.val()
                    },
                    success: function (response) {
                        successSwal(response.message);
                    },
                    error: function (xhr) {
                        errorSwal(xhr.responseJSON?.message || 'Unable to assign lead.');
                    }
                });
            });

            $('.js-delete-lead').on('click', function () {
                $('#deleteLeadForm').attr('action', $(this).data('action'));
                $('#deleteLeadName').text($(this).data('name'));
                $('#deleteLeadModal').modal('show');
            });
        });
    </script>
@endpush
