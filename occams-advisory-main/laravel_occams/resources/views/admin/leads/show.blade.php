@extends('layouts.admin_layout2')

@section('top_css')
    <style>
        .lead-detail-shell {
            display: grid;
            gap: 24px;
        }

        .lead-detail-hero {
            background: linear-gradient(135deg, #0e1218 0%, #0087bd 58%, #F47B39 100%);
            border-radius: 24px;
            padding: 26px 30px;
            color: #fff;
            box-shadow: 0 18px 40px rgba(18, 58, 123, 0.18);
        }

        .lead-detail-hero__crumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .lead-detail-hero h1 {
            margin: 0 0 8px;
            color: #fff;
            font-size: 32px;
            font-weight: 700;
        }

        .lead-detail-hero p {
            margin: 0;
            color: rgba(255, 255, 255, 0.84);
        }

        .lead-detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(320px, 0.75fr);
            gap: 24px;
        }

        .lead-card {
            background: linear-gradient(180deg, rgba(35, 46, 61, 0.9) 0%, rgba(24, 33, 45, 0.94) 100%);
            border: 1px solid rgba(17, 38, 70, 0.08);
            border-radius: 24px;
            box-shadow: 0 16px 38px rgba(26, 43, 71, 0.07);
            overflow: hidden;
        }

        .lead-card__header {
            padding: 24px 26px 0;
        }

        .lead-card__title {
            margin: 0;
            color: #f4f7fb;
            font-size: 22px;
            font-weight: 700;
        }

        .lead-card__desc {
            margin: 6px 0 0;
            color: #90a4bb;
            font-size: 14px;
        }

        .lead-card__body {
            padding: 22px 26px 26px;
        }

        .lead-detail-list {
            display: grid;
            gap: 16px;
        }

        .lead-detail-row {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 18px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .lead-detail-row:last-child {
            border-bottom: 0;
        }

        .lead-detail-label {
            color: #8da2bb;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .lead-detail-value {
            color: #e2ebf5;
            font-size: 15px;
            line-height: 1.65;
            word-break: break-word;
        }

        .lead-side-stack {
            display: grid;
            gap: 18px;
        }

        .lead-control-card {
            background: linear-gradient(180deg, rgba(35, 46, 61, 0.9) 0%, rgba(24, 33, 45, 0.94) 100%);
            border: 1px solid rgba(17, 38, 70, 0.08);
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 16px 38px rgba(26, 43, 71, 0.07);
        }

        .lead-control-card h5 {
            margin: 0 0 12px;
            color: #f4f7fb;
            font-size: 18px;
            font-weight: 700;
        }

        .lead-control-card p {
            color: #90a4bb;
            font-size: 14px;
        }

        .lead-detail-select {
            width: 100%;
            min-height: 46px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background: #222b37;
            background-color: #222b37;
            padding: 0 14px;
            color: white;
        }

        .lead-detail-select option {
            background: #182230;
            color: #eef4fb;
        }

        .lead-detail-select:focus {
            border-color: #79aaf7;
            background: rgba(255, 255, 255, 0.03);
            box-shadow: 0 0 0 4px rgba(50, 111, 223, 0.08);
            outline: none;
        }

        .lead-current-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-top: 12px;
            padding: 10px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.05);
            color: #d9e5f1;
            font-weight: 700;
        }

        .lead-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 14px;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .lead-badge.badge-secondary {
            color: #4a5b74;
            background: #e9eff7;
        }

        .lead-badge.badge-info {
            color: #0b6785;
            background: #d9f3fb;
        }

        .lead-badge.badge-primary {
            color: #6544d8;
            background: #ece4ff;
        }

        .lead-badge.badge-success {
            color: #157347;
            background: #ddf7e9;
        }

        .lead-badge.badge-danger {
            color: #b43446;
            background: #fde3e8;
        }

        @media (max-width: 991px) {
            .lead-detail-grid {
                grid-template-columns: 1fr;
            }

            .lead-detail-row {
                grid-template-columns: 1fr;
                gap: 8px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="main_content_iner">
        <div class="container-fluid p-0">
            <div class="lead-detail-shell">
                <section class="lead-detail-hero">
                    <a href="{{ route('admin.leads.index') }}" class="lead-detail-hero__crumb">
                        <i class="fas fa-arrow-left"></i>
                        Back To Leads
                    </a>
                    <h1>{{ $lead->name ?: 'Unnamed Lead' }}</h1>
                    <p>{{ $lead->email }}{{ $lead->phone ? ' • ' . $lead->phone : '' }}</p>
                </section>

                <section class="lead-detail-grid">
                    <div class="lead-card">
                        <div class="lead-card__header">
                            <h2 class="lead-card__title">Lead Overview</h2>
                            <p class="lead-card__desc">A cleaner snapshot of contact, source, attribution, and technical metadata.</p>
                        </div>
                        <div class="lead-card__body">
                            <div class="lead-detail-list">
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">Name</div>
                                    <div class="lead-detail-value">{{ $lead->name ?: 'N/A' }}</div>
                                </div>
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">Email</div>
                                    <div class="lead-detail-value">{{ $lead->email }}</div>
                                </div>
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">Phone</div>
                                    <div class="lead-detail-value">{{ $lead->phone ?: 'N/A' }}</div>
                                </div>
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">Form Name</div>
                                    <div class="lead-detail-value">{{ $lead->form_name }}</div>
                                </div>
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">Message</div>
                                    <div class="lead-detail-value">{!! nl2br(e($lead->message ?: 'N/A')) !!}</div>
                                </div>
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">IP Address</div>
                                    <div class="lead-detail-value">{{ $lead->ip_address ?: 'N/A' }}</div>
                                </div>
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">Country</div>
                                    <div class="lead-detail-value">{{ $lead->country ?: 'N/A' }}</div>
                                </div>
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">User Agent</div>
                                    <div class="lead-detail-value">{{ $lead->user_agent ?: 'N/A' }}</div>
                                </div>
                                <div class="lead-detail-row">
                                    <div class="lead-detail-label">Received At</div>
                                    <div class="lead-detail-value">{{ $lead->created_at?->format('d M Y h:i A') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="lead-side-stack">
                        <div class="lead-control-card">
                            <h5>Assign Lead</h5>
                            <p>Select the internal owner who should work this enquiry.</p>
                            <select
                                class="lead-detail-select js-assign-lead"
                                data-url="{{ route('admin.leads.assign', $lead) }}"
                                @disabled(! $canAssignLead)
                            >
                                <option value="">Unassigned</option>
                                @foreach ($admins as $admin)
                                    <option value="{{ $admin->id }}" @selected((int) $lead->assigned_to === (int) $admin->id)>
                                        {{ $admin->name }} ({{ $admin->email }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="lead-current-chip">
                                <i class="fas fa-user-check"></i>
                                <span class="js-assignee-name">{{ $lead->assignedUser?->name ?: 'Unassigned' }}</span>
                            </div>
                            @if (! $canAssignLead)
                                <p class="mb-0 mt-3">Only Super Admin can assign or reassign leads.</p>
                            @endif
                        </div>

                        <div class="lead-control-card">
                            <h5>Update Status</h5>
                            <p>Move the lead through the pipeline as outreach and qualification progress.</p>
                            <select
                                class="lead-detail-select js-status-update"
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
                            <span class="lead-badge {{ \App\Models\Lead::statusBadgeClass($lead->status) }} js-status-badge">
                                {{ ucfirst($lead->status) }}
                            </span>

                            @if (! $canUpdateStatus)
                                <p class="mb-0 mt-3">Only the assigned user or Super Admin can change this lead status.</p>
                            @endif
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('bottom_script')
    <script>
        $(function () {
            $('.js-assign-lead').on('change', function () {
                const select = $(this);

                $.ajax({
                    url: select.data('url'),
                    type: 'PATCH',
                    data: {
                        assigned_to: select.val()
                    },
                    success: function (response) {
                        $('.js-assignee-name').text(response.assigned_name);
                        successSwal(response.message);
                    },
                    error: function (xhr) {
                        errorSwal(xhr.responseJSON?.message || 'Unable to assign lead.');
                    }
                });
            });

            $('.js-status-update').on('change', function () {
                const select = $(this);
                const previousStatus = select.data('current-status');

                $.ajax({
                    url: select.data('url'),
                    type: 'PATCH',
                    data: {
                        status: select.val()
                    },
                    success: function (response) {
                        select.data('current-status', response.status);
                        $('.js-status-badge')
                            .removeClass('badge-secondary badge-info badge-primary badge-success badge-danger')
                            .addClass(response.badgeClass)
                            .text(response.status.charAt(0).toUpperCase() + response.status.slice(1));
                        successSwal(response.message);
                    },
                    error: function (xhr) {
                        select.val(previousStatus);
                        errorSwal(xhr.responseJSON?.message || 'Unable to update lead status.');
                    }
                });
            });
        });
    </script>
@endpush
