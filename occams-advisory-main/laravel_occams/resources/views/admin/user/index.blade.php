@extends('layouts.admin_layout2')

@section('top_css')
    <style>
        .users-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .users-intro {
            max-width: 760px;
        }

        .users-kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .users-kpi-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.045) 0%, rgba(255, 255, 255, 0.02) 100%);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 24px;
            padding: 22px 24px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
        }

        .users-kpi-card::after {
            content: "";
            position: absolute;
            right: -24px;
            top: -24px;
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(244, 123, 57, 0.2) 0%, transparent 70%);
            pointer-events: none;
        }

        .users-kpi-card__label {
            display: block;
            color: var(--color-text-tertiary);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .users-kpi-card__value {
            margin: 0;
            color: var(--color-text-primary);
            font-size: 36px;
            font-weight: 500;
        }

        .users-kpi-card__meta {
            display: block;
            margin-top: 6px;
            color: var(--color-text-tertiary);
            font-size: 12px;
            line-height: 1.5;
        }

        .users-name {
            font-weight: 700;
            color: #f2f6fb;
            font-size: 18px;
            line-height: 1.25;
        }

        .users-email {
            color: #90a4be;
            font-size: 14px;
            margin-top: 4px;
        }

        .users-table-wrap {
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.025);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 20px;
            overflow: hidden;
        }

        .users-table-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .users-table-title {
            color: #f0f5fb;
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .users-table-note {
            color: #8fa0b8;
            font-size: 13px;
            margin: 4px 0 0;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 14px;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_info {
            color: #cad6e4 !important;
            font-size: 14px;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            min-height: 48px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(255, 255, 255, 0.03) !important;
            color: #f4f7fb !important;
            padding: 0 14px;
            outline: none;
            box-shadow: none !important;
        }

        .dataTables_wrapper .dataTables_filter input {
            margin-left: 10px;
            width: 240px;
        }

        .dataTables_wrapper .dataTables_length select:focus,
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: rgba(244, 123, 57, 0.3);
            box-shadow: 0 0 0 4px rgba(244, 123, 57, 0.08) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            min-width: 42px;
            min-height: 42px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            border-radius: 12px !important;
            border: 1px solid rgba(255, 255, 255, 0.06) !important;
            background: rgba(255, 255, 255, 0.035) !important;
            color: #d9e5f2 !important;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #f07030 !important;
            color: #fff !important;
            border-color: transparent !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: rgba(255, 255, 255, 0.06) !important;
            border-color: rgba(255, 255, 255, 0.06) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:active {
            background: rgba(255, 255, 255, 0.025) !important;
            color: #71839a !important;
            border-color: rgba(255, 255, 255, 0.04) !important;
            box-shadow: none !important;
        }

        .dataTables_wrapper .dataTables_paginate {
            display: flex;
            align-items: center;
            gap: 0;
        }

        .dataTables_wrapper .dataTables_paginate .ellipsis {
            color: #8fa0b8 !important;
            padding: 0 8px;
        }

        .dataTables_wrapper .dataTables_info {
            padding-top: 12px;
        }

        .users-status-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .users-status-switch .custom-control-label::before {
            width: 40px;
            height: 22px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 0;
            top: 0.15rem;
        }

        .users-status-switch .custom-control-label::after {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            top: calc(0.15rem + 3px);
            left: calc(-2.25rem + 3px);
        }

        .users-status-switch .custom-control-input:checked ~ .custom-control-label::before {
            background: #f07030;
        }

        .users-status-switch .custom-control-input:focus ~ .custom-control-label::before {
            box-shadow: 0 0 0 4px rgba(244, 123, 57, 0.08);
        }

        .users-user-cell {
            min-width: 280px;
        }

        .users-meta-cell {
            color: #d7e2ef;
        }

        .users-muted {
            color: #8fa0b8;
        }

        @media (max-width: 992px) {
            .users-toolbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .users-kpi-grid {
                grid-template-columns: 1fr;
            }

            .dataTables_wrapper .dataTables_filter input {
                width: 100%;
                margin-left: 0;
                margin-top: 8px;
            }
        }
    </style>
@endsection

@section('content')
<div class="main_content_iner" id="insightApp">
    <div class="container-fluid p-0">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <div class="d-flex justify-content-between align-items-center w-100 flex-wrap">
                    <div class="box_header m-0">
                        <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                        <h4>User Management</h4>
                    </div>
                    <a href="{{ url('admin/users/export') }}" class="brand-btn">
                        <i class="fa fa-file-export"></i>
                        Export Users
                    </a>
                </div>
            </div>
            <div class="white_card_body">
                <div class="users-toolbar">
                    <div class="users-intro">
                        <h2 class="brand-section-title">Customer Directory</h2>
                        <p class="brand-section-subtitle">Review registered users, monitor activity, and control account access cleanly.</p>
                    </div>
                </div>

                <div class="users-kpi-grid">
                    <div class="users-kpi-card">
                        <span class="users-kpi-card__label">Total Users</span>
                        <p class="users-kpi-card__value">{{ $users->count() }}</p>
                        <span class="users-kpi-card__meta">Current records inside the user database</span>
                    </div>
                    <div class="users-kpi-card">
                        <span class="users-kpi-card__label">Active Users</span>
                        <p class="users-kpi-card__value">{{ $users->where('active', 1)->count() }}</p>
                        <span class="users-kpi-card__meta">Accounts currently enabled</span>
                    </div>
                    <div class="users-kpi-card">
                        <span class="users-kpi-card__label">Blocked Users</span>
                        <p class="users-kpi-card__value">{{ $users->where('active', 0)->count() }}</p>
                        <span class="users-kpi-card__meta">Accounts restricted from access</span>
                    </div>
                </div>

                <div class="users-table-wrap">
                    <div class="users-table-head">
                        <div>
                            <h3 class="users-table-title">Registered Users</h3>
                            <p class="users-table-note">A cleaner operational view of signups, IPs, and access state.</p>
                        </div>
                    </div>

                    <table class="brand-table datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Date & Time</th>
                                <th>IP Address</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td class="users-meta-cell">{{ $user['id'] }}</td>
                                    <td class="users-user-cell">
                                        <div class="users-name">{{ $user['name'] }}</div>
                                        <div class="users-email">{{ $user['email'] }}</div>
                                    </td>
                                    <td class="users-meta-cell">{{ $user['created_at'] }}</td>
                                    <td class="users-meta-cell">{{ $user['ip_address'] ?: 'N/A' }}</td>
                                    <td>
                                        <div class="users-status-wrap">
                                            <div class="custom-control custom-switch users-status-switch mb-0">
                                                <input
                                                    type="checkbox"
                                                    class="custom-control-input"
                                                    id="customSwitch{{$user['id']}}"
                                                    @if($user['active']) checked @endif
                                                    onchange="changeStatus(this, '{{$user['id']}}')"
                                                >
                                                <label class="custom-control-label" for="customSwitch{{$user['id']}}"></label>
                                            </div>
                                            <span class="brand-badge {{ $user['active'] ? 'brand-badge--blue' : 'brand-badge--orange' }}">
                                                {{ $user['active'] ? 'Active' : 'Blocked' }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@push('bottom_script')
    <link rel="stylesheet" type="text/css" href="{{ config('assets.datatable_css') }}">
    <script src="{{ config('assets.datatable_js') }}"></script>

    <script>
        $('.datatable').DataTable({
            order: [[0, 'desc']],
            paging: true,
            scrollX: false,
            scrollCollapse: false
        });
    </script>

    <script>
        function changeStatus(el, id) {
            let status = $(el).is(':checked') ? 1 : 0;

            $.ajax({
                url: '{{ url('admin/users/update-status') }}/' + id,
                type: 'PATCH',
                data: {
                    active: status,
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    successSwal(res.message);
                    window.setTimeout(function () {
                        location.reload();
                    }, 500);
                },
                error: function() {
                    errorSwal('Something went wrong!');
                }
            });
        }
    </script>
@endpush
