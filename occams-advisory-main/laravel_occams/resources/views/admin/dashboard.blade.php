@extends('layouts.admin_layout2')

@section('top_css')
    <style>
        .dashboard-shell {
            display: grid;
            gap: 30px;
        }

        .dashboard-hero {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            padding: 34px 40px;
            background:
                radial-gradient(circle at 85% 20%, rgba(244, 123, 57, 0.20), transparent 18%),
                radial-gradient(circle at 78% 84%, rgba(244, 123, 57, 0.16), transparent 16%),
                linear-gradient(120deg, #0c1117 0%, #101821 36%, #0d3547 66%, #F47B39 122%);
            color: #fff;
            box-shadow: 0 28px 70px rgba(0, 0, 0, 0.34);
        }

        .dashboard-hero::before,
        .dashboard-hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
        }

        .dashboard-hero::before {
            width: 220px;
            height: 220px;
            top: -60px;
            right: -20px;
        }

        .dashboard-hero::after {
            width: 160px;
            height: 160px;
            bottom: -60px;
            right: 180px;
        }

        .dashboard-chip {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .dashboard-title {
            position: relative;
            z-index: 1;
            margin: 8px 0 10px;
            color: #fff;
            font-size: 42px;
            font-weight: 600;
            line-height: 1.02;
        }

        .dashboard-subtitle {
            position: relative;
            z-index: 1;
            margin: 0;
            max-width: 760px;
            color: rgba(255, 255, 255, 0.84);
            font-size: 14px;
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .dashboard-hero__top {
            position: relative;
            z-index: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            margin-bottom: 20px;
        }

        .dashboard-profile {
            position: relative;
            z-index: 12;
        }

        .dashboard-profile .profile_info {
            margin: 0;
            position: relative;
        }

        .dashboard-profile__trigger {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px 10px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.10);
            cursor: pointer;
            transition: transform 0.22s ease, background 0.22s ease, border-color 0.22s ease;
        }

        .dashboard-profile__trigger:focus {
            outline: none;
            border-color: rgba(244, 123, 57, 0.3);
            box-shadow: 0 0 0 4px rgba(244, 123, 57, 0.12);
        }

        .dashboard-profile__trigger:hover {
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.11);
            border-color: rgba(244, 123, 57, 0.24);
        }

        .dashboard-profile__avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #F47B39 0%, #1a222e 55%, #0087bd 100%);
            color: #fff;
            font-weight: 800;
            letter-spacing: 0.04em;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.22);
        }

        .dashboard-profile__meta {
            display: grid;
            gap: 2px;
        }

        .dashboard-profile__role {
            color: rgba(255, 255, 255, 0.62);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .dashboard-profile .user_name {
            margin: 0;
            color: #fff !important;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.1;
        }

        .dashboard-profile .profile_info_iner {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            left: auto;
            min-width: 240px;
            border-radius: 20px;
            padding: 14px;
            background: rgba(15, 19, 26, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 26px 44px rgba(0, 0, 0, 0.36);
            display: none;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-6px);
            transition: opacity 0.18s ease, transform 0.18s ease, visibility 0.18s ease;
        }

        .dashboard-profile .profile_info:hover .profile_info_iner {
            top: calc(100% + 8px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-6px);
        }

        .dashboard-profile .profile_info_iner::before {
            background-color: rgba(15, 19, 26, 0.98);
            right: 28px;
        }

        .dashboard-profile.is-open .profile_info_iner {
            display: block;
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .dashboard-profile.is-open .profile_info:hover .profile_info_iner {
            top: calc(100% + 8px);
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0);
        }

        .dashboard-profile .profile_info_details a {
            color: #f4f7fb !important;
            font-weight: 700;
            border-radius: 14px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dashboard-profile .profile_info_details a:hover {
            background: rgba(244, 123, 57, 0.10);
            color: #ffd6bf !important;
        }

        .dashboard-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
            margin-top: 0;
        }

        .dashboard-kpi {
            background: linear-gradient(180deg, rgba(35, 46, 61, 0.9) 0%, rgba(24, 33, 45, 0.94) 100%);
            border-radius: 28px;
            padding: 24px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 14px 34px rgba(27, 43, 71, 0.07);
        }

        .dashboard-kpi__label {
            display: block;
            margin-bottom: 10px;
            color: var(--color-text-tertiary);
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .dashboard-kpi__value {
            margin: 0;
            color: var(--color-text-primary);
            font-size: 36px;
            font-weight: 500;
            line-height: 1;
        }

        .dashboard-kpi__note {
            display: block;
            margin-top: 6px;
            color: var(--color-text-tertiary);
            font-size: 12px;
            line-height: 1.5;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(320px, 0.75fr);
            gap: 30px;
        }

        .dashboard-card {
            background: linear-gradient(180deg, rgba(35, 46, 61, 0.9) 0%, rgba(24, 33, 45, 0.94) 100%);
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 16px 38px rgba(26, 43, 71, 0.07);
            overflow: hidden;
        }

        .dashboard-card__header {
            padding: 30px 32px 0;
        }

        .dashboard-card__title {
            margin: 0;
            color: #f4f7fb;
            font-size: 22px;
            font-weight: 700;
        }

        .dashboard-card__desc {
            margin: 6px 0 0;
            color: #90a4bb;
            font-size: 14px;
        }

        .dashboard-card__body {
            padding: 26px 32px 32px;
        }

        .dashboard-module-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .dashboard-module {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            padding: 22px 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: transform 0.22s ease, border-color 0.22s ease, background 0.22s ease;
        }

        .dashboard-module:hover {
            transform: translateY(-2px);
            border-color: rgba(244, 123, 57, 0.14);
            background: rgba(255, 255, 255, 0.045);
        }

        .dashboard-module__icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #121922 0%, #F47B39 18%, #0087bd 100%);
            color: #fff;
            font-size: 18px;
            box-shadow: 0 14px 24px rgba(0, 0, 0, 0.24);
        }

        .dashboard-module__title {
            margin: 0;
            color: #f4f7fb;
            font-size: 16px;
            font-weight: 700;
        }

        .dashboard-module__meta {
            display: block;
            margin-top: 6px;
            color: #90a4bb;
            font-size: 13px;
        }

        .dashboard-module__count {
            color: #ff9a63;
            font-size: 24px;
            font-weight: 700;
        }

        .dashboard-list {
            display: grid;
            gap: 16px;
        }

        .dashboard-activity-grid {
            display: grid;
            gap: 16px;
        }

        .dashboard-activity-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 18px 18px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .dashboard-activity-item__icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            flex: 0 0 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(244, 123, 57, 0.16) 0%, rgba(0, 135, 189, 0.24) 100%);
            color: #fff;
        }

        .dashboard-activity-item__title {
            margin: 0;
            color: #f4f7fb;
            font-size: 15px;
            font-weight: 700;
        }

        .dashboard-activity-item__meta {
            display: block;
            margin-top: 4px;
            color: #90a4bb;
            font-size: 13px;
            line-height: 1.55;
        }

        .dashboard-activity-item__time {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            padding: 8px 10px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.05);
            color: #a8b8cb;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .dashboard-list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            padding: 18px 18px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: transform 0.22s ease, border-color 0.22s ease;
        }

        .dashboard-list-item:hover {
            transform: translateY(-2px);
            border-color: rgba(0, 135, 189, 0.14);
        }

        .dashboard-list-item__content {
            flex: 1 1 auto;
            min-width: 0;
        }

        .dashboard-list-item__title {
            margin: 0;
            color: #f4f7fb;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.35;
        }

        .dashboard-list-item__text {
            display: block;
            margin-top: 4px;
            color: #90a4bb;
            font-size: 13px;
            line-height: 1.55;
        }

        .dashboard-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 104px;
            min-height: 72px;
            padding: 10px 14px;
            border-radius: 24px;
            background: rgba(244, 123, 57, 0.12);
            color: #ffc39f;
            font-size: 12px;
            font-weight: 700;
            text-align: center;
            line-height: 1.2;
        }

        @media (max-width: 1200px) {
            .dashboard-kpi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767px) {
            .dashboard-hero {
                padding: 30px 24px;
            }

            .dashboard-title {
                font-size: 34px;
            }

            .dashboard-hero__top {
                flex-direction: column;
                align-items: flex-start;
            }

            .dashboard-kpi-grid,
            .dashboard-module-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-list-item {
                align-items: flex-start;
            }

            .dashboard-pill {
                flex-basis: 84px;
                min-height: 64px;
                border-radius: 20px;
            }

            .dashboard-card__header,
            .dashboard-card__body {
                padding-left: 18px;
                padding-right: 18px;
            }
        }
    </style>
@endsection

@section('header_right')
@endsection

@section('content')
    <div class="main_content_iner">
        <div class="container-fluid p-0">
            <div class="dashboard-shell">
                <section class="dashboard-hero">
                    <div class="dashboard-hero__top">
                        <span class="dashboard-chip">
                            <i class="fas fa-chart-line"></i>
                            OCCAMS CMS
                        </span>
                        <div class="dashboard-profile" id="dashboardProfileMenu">
                            <div class="profile_info">
                                <button type="button" class="dashboard-profile__trigger" id="dashboardProfileToggle" aria-expanded="false">
                                    <span class="dashboard-profile__avatar">
                                        {{ strtoupper(substr(auth('admin')->user()->name ?? 'A', 0, 1)) }}
                                    </span>
                                    <div class="dashboard-profile__meta">
                                        <span class="dashboard-profile__role">Administrator</span>
                                        <p class="user_name">{{ auth('admin')->user()->name }}</p>
                                    </div>
                                </button>
                                <div class="profile_info_iner">
                                    <div class="profile_info_details">
                                        <a href="{{ route('admin.logout') }}">
                                            <i class="fas fa-arrow-right-from-bracket"></i>
                                            Log Out
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <h1 class="dashboard-title">Welcome back, {{ auth()->user()->name ?? 'Admin' }}</h1>
                    <p class="dashboard-subtitle">
                        Manage content, leads, users, and publishing workflows from one cleaner control center designed for faster daily operations.
                    </p>
                </section>

                <section class="dashboard-kpi-grid">
                    <div class="dashboard-kpi">
                        <span class="dashboard-kpi__label">Admin Users</span>
                        <p class="dashboard-kpi__value">{{ $stats['admin_users'] }}</p>
                        <span class="dashboard-kpi__note">Internal team members with dashboard access</span>
                    </div>
                    <div class="dashboard-kpi">
                        <span class="dashboard-kpi__label">Registered Users</span>
                        <p class="dashboard-kpi__value">{{ $stats['users'] }}</p>
                        <span class="dashboard-kpi__note">Total users available inside the CMS</span>
                    </div>
                    <div class="dashboard-kpi">
                        <span class="dashboard-kpi__label">Leads</span>
                        <p class="dashboard-kpi__value">{{ $stats['leads'] }}</p>
                        <span class="dashboard-kpi__note">Enquiries currently flowing into the pipeline</span>
                    </div>
                    <div class="dashboard-kpi">
                        <span class="dashboard-kpi__label">Content Items</span>
                        <p class="dashboard-kpi__value">{{ $stats['podcasts'] + $stats['insights'] + $stats['events'] }}</p>
                        <span class="dashboard-kpi__note">Active publishing inventory across modules</span>
                    </div>
                </section>

                <section class="dashboard-grid">
                    <div class="dashboard-card">
                        <div class="dashboard-card__header">
                            <h2 class="dashboard-card__title">Module Overview</h2>
                            <p class="dashboard-card__desc">A quick look at the major sections powering your website management workflow.</p>
                        </div>
                        <div class="dashboard-card__body">
                            <div class="dashboard-module-grid">
                                <div class="dashboard-module">
                                    <div class="d-flex align-items-center">
                                        <span class="dashboard-module__icon"><i class="fas fa-user-shield"></i></span>
                                        <div class="ml-3">
                                            <h3 class="dashboard-module__title">Admin Users</h3>
                                            <span class="dashboard-module__meta">Team access & permissions</span>
                                        </div>
                                    </div>
                                    <span class="dashboard-module__count">{{ $stats['admin_users'] }}</span>
                                </div>
                                <div class="dashboard-module">
                                    <div class="d-flex align-items-center">
                                        <span class="dashboard-module__icon"><i class="fas fa-users"></i></span>
                                        <div class="ml-3">
                                            <h3 class="dashboard-module__title">Users</h3>
                                            <span class="dashboard-module__meta">Audience records & activity</span>
                                        </div>
                                    </div>
                                    <span class="dashboard-module__count">{{ $stats['users'] }}</span>
                                </div>
                                <div class="dashboard-module">
                                    <div class="d-flex align-items-center">
                                        <span class="dashboard-module__icon"><i class="fas fa-bullseye"></i></span>
                                        <div class="ml-3">
                                            <h3 class="dashboard-module__title">Leads</h3>
                                            <span class="dashboard-module__meta">Central enquiry pipeline</span>
                                        </div>
                                    </div>
                                    <span class="dashboard-module__count">{{ $stats['leads'] }}</span>
                                </div>
                                <div class="dashboard-module">
                                    <div class="d-flex align-items-center">
                                        <span class="dashboard-module__icon"><i class="fas fa-podcast"></i></span>
                                        <div class="ml-3">
                                            <h3 class="dashboard-module__title">Podcasts</h3>
                                            <span class="dashboard-module__meta">Audio publishing library</span>
                                        </div>
                                    </div>
                                    <span class="dashboard-module__count">{{ $stats['podcasts'] }}</span>
                                </div>
                                <div class="dashboard-module">
                                    <div class="d-flex align-items-center">
                                        <span class="dashboard-module__icon"><i class="fas fa-lightbulb"></i></span>
                                        <div class="ml-3">
                                            <h3 class="dashboard-module__title">Insights</h3>
                                            <span class="dashboard-module__meta">Research and thought leadership</span>
                                        </div>
                                    </div>
                                    <span class="dashboard-module__count">{{ $stats['insights'] }}</span>
                                </div>
                                <div class="dashboard-module">
                                    <div class="d-flex align-items-center">
                                        <span class="dashboard-module__icon"><i class="fas fa-calendar-alt"></i></span>
                                        <div class="ml-3">
                                            <h3 class="dashboard-module__title">Events</h3>
                                            <span class="dashboard-module__meta">Live and upcoming experiences</span>
                                        </div>
                                    </div>
                                    <span class="dashboard-module__count">{{ $stats['events'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <div class="dashboard-card__header">
                            <h2 class="dashboard-card__title">Quick Snapshot</h2>
                            <p class="dashboard-card__desc">A compact pulse check to orient your team at login.</p>
                        </div>
                        <div class="dashboard-card__body">
                            <div class="dashboard-list">
                                <div class="dashboard-list-item">
                                    <div class="dashboard-list-item__content">
                                        <h3 class="dashboard-list-item__title">Leads pipeline is active</h3>
                                        <span class="dashboard-list-item__text">Central capture is ready for internal and external forms.</span>
                                    </div>
                                    <span class="dashboard-pill">{{ $stats['leads'] }} leads</span>
                                </div>
                                <div class="dashboard-list-item">
                                    <div class="dashboard-list-item__content">
                                        <h3 class="dashboard-list-item__title">Publishing inventory</h3>
                                        <span class="dashboard-list-item__text">Podcasts, insights, events, and authors are available in one place.</span>
                                    </div>
                                    <span class="dashboard-pill">{{ $stats['podcasts'] + $stats['insights'] + $stats['events'] + $stats['authors'] }}</span>
                                </div>
                                <div class="dashboard-list-item">
                                    <div class="dashboard-list-item__content">
                                        <h3 class="dashboard-list-item__title">Team access</h3>
                                        <span class="dashboard-list-item__text">Admins can manage content while super admins control assignments and permissions.</span>
                                    </div>
                                    <span class="dashboard-pill">{{ $stats['admin_users'] }} admins</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="dashboard-card">
                    <div class="dashboard-card__header">
                        <h2 class="dashboard-card__title">Recent Activity</h2>
                        <p class="dashboard-card__desc">Track the latest admin actions across assignments, access changes, and publishing workflows.</p>
                    </div>
                    <div class="dashboard-card__body">
                        <div class="dashboard-activity-grid">
                            @forelse ($recentActivity as $activity)
                                <div class="dashboard-activity-item">
                                    <span class="dashboard-activity-item__icon">
                                        <i class="fas fa-bolt"></i>
                                    </span>
                                    <div>
                                        <h3 class="dashboard-activity-item__title">
                                            @if ($activity->admin && $activity->title)
                                                {{ \Illuminate\Support\Str::replaceFirst('Admin', $activity->admin->name, $activity->title) }}
                                            @else
                                                {{ $activity->title }}
                                            @endif
                                        </h3>
                                        <span class="dashboard-activity-item__meta">
                                            {{ $activity->description ?: 'Activity recorded in the CMS.' }}
                                            @if ($activity->admin)
                                                <br>By {{ $activity->admin->name }}
                                            @endif
                                        </span>
                                    </div>
                                    <span class="dashboard-activity-item__time">
                                        {{ $activity->created_at?->copy()->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST
                                    </span>
                                </div>
                            @empty
                                <div class="dashboard-list-item">
                                    <div class="dashboard-list-item__content">
                                        <h3 class="dashboard-list-item__title">No activity recorded yet</h3>
                                        <span class="dashboard-list-item__text">Recent admin actions will appear here once your team starts using the upgraded CMS workflows.</span>
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('bottom_script')
    <script>
        (function () {
            const menu = document.getElementById('dashboardProfileMenu');
            const toggle = document.getElementById('dashboardProfileToggle');

            if (!menu || !toggle) {
                return;
            }

            toggle.addEventListener('click', function (event) {
                event.stopPropagation();
                const isOpen = menu.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            document.addEventListener('click', function (event) {
                if (!menu.contains(event.target)) {
                    menu.classList.remove('is-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    menu.classList.remove('is-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>
@endpush
