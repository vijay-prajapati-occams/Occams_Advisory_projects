<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Occams Admin Login</title>

    <style>
        :root {
            --brand-orange: #F47B39;
            --brand-blue: #0087BD;
            --brand-ink: #09111A;
            --brand-ink-soft: #111B27;
            --brand-surface: rgba(12, 18, 27, 0.78);
            --brand-surface-strong: rgba(16, 24, 35, 0.92);
            --brand-card-border: rgba(255, 255, 255, 0.10);
            --brand-text: #F4F7FB;
            --brand-text-muted: #9FB2C8;
            --brand-input: rgba(255, 255, 255, 0.05);
            --brand-input-border: rgba(255, 255, 255, 0.10);
            --brand-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
            --brand-radius-xl: 32px;
            --brand-radius-lg: 22px;
            --brand-radius-md: 16px;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            font-family: "Inter", "Segoe UI", sans-serif;
            color: var(--brand-text);
            background:
                radial-gradient(circle at 14% 18%, rgba(0, 135, 189, 0.28), transparent 26%),
                radial-gradient(circle at 84% 16%, rgba(244, 123, 57, 0.22), transparent 24%),
                radial-gradient(circle at 78% 76%, rgba(0, 135, 189, 0.12), transparent 28%),
                linear-gradient(140deg, #071018 0%, #0d1620 34%, #111d29 68%, #17161e 100%);
        }

        body {
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 999px;
            pointer-events: none;
            filter: blur(8px);
            opacity: 0.7;
        }

        body::before {
            width: 420px;
            height: 420px;
            top: -120px;
            right: -120px;
            background: radial-gradient(circle, rgba(244, 123, 57, 0.18) 0%, transparent 68%);
        }

        body::after {
            width: 360px;
            height: 360px;
            bottom: -120px;
            left: -80px;
            background: radial-gradient(circle, rgba(0, 135, 189, 0.18) 0%, transparent 68%);
        }

        .admin-login-page {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 22px;
        }

        .admin-login-shell {
            position: relative;
            z-index: 1;
            width: min(1180px, 100%);
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(420px, 0.95fr);
            gap: 28px;
            align-items: stretch;
        }

        .admin-login-brand,
        .admin-login-panel {
            position: relative;
            overflow: hidden;
            border-radius: var(--brand-radius-xl);
            border: 1px solid var(--brand-card-border);
            box-shadow: var(--brand-shadow);
            backdrop-filter: blur(18px);
        }

        .admin-login-brand {
            padding: 42px;
            background:
                linear-gradient(160deg, rgba(10, 17, 26, 0.92) 0%, rgba(15, 26, 39, 0.94) 52%, rgba(9, 22, 34, 0.98) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 700px;
        }

        .admin-login-brand::before {
            content: "";
            position: absolute;
            inset: auto -120px -140px auto;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(244, 123, 57, 0.20) 0%, transparent 72%);
        }

        .admin-login-brand::after {
            content: "";
            position: absolute;
            top: -80px;
            right: -30px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 135, 189, 0.24) 0%, transparent 72%);
        }

        .admin-login-mark {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            width: fit-content;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #dfe9f4;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .admin-login-mark__dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--brand-orange), var(--brand-blue));
            box-shadow: 0 0 0 6px rgba(244, 123, 57, 0.10);
        }

        .admin-login-brand__content,
        .admin-login-brand__footer {
            position: relative;
            z-index: 1;
        }

        .admin-login-logo {
            width: clamp(180px, 28vw, 300px);
            max-width: 100%;
            display: block;
            margin-bottom: 28px;
        }

        .admin-login-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #dbe6f2;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .admin-login-title {
            margin: 20px 0 14px;
            max-width: 520px;
            font-size: clamp(40px, 5vw, 64px);
            line-height: 0.98;
            letter-spacing: -0.04em;
            font-weight: 700;
            color: #f8fbff;
        }

        .admin-login-title .accent {
            color: #ffb182;
        }

        .admin-login-copy {
            max-width: 520px;
            margin: 0;
            color: var(--brand-text-muted);
            font-size: 16px;
            line-height: 1.7;
        }

        .admin-login-metrics {
            margin-top: 36px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .admin-login-metric {
            padding: 18px;
            border-radius: 20px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.06) 0%, rgba(255, 255, 255, 0.03) 100%);
            border: 1px solid rgba(255, 255, 255, 0.07);
        }

        .admin-login-metric strong {
            display: block;
            margin-bottom: 8px;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
        }

        .admin-login-metric span {
            color: #c4d1df;
            font-size: 13px;
            line-height: 1.5;
        }

        .admin-login-brand__footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding-top: 32px;
        }

        .admin-login-footer-note {
            max-width: 420px;
            color: #9db0c5;
            font-size: 13px;
            line-height: 1.6;
        }

        .admin-login-footer-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            color: #ecf3fb;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.08);
            white-space: nowrap;
        }

        .admin-login-panel {
            background:
                linear-gradient(180deg, rgba(18, 26, 37, 0.92) 0%, rgba(14, 20, 29, 0.97) 100%);
            padding: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-login-card {
            width: 100%;
            max-width: 440px;
        }

        .admin-login-card__header {
            margin-bottom: 26px;
        }

        .admin-login-card__kicker {
            display: inline-block;
            margin-bottom: 12px;
            color: #9bb1c6;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .admin-login-card__title {
            margin: 0;
            color: #f8fbff;
            font-size: clamp(30px, 4vw, 40px);
            line-height: 1.02;
            letter-spacing: -0.03em;
            font-weight: 700;
        }

        .admin-login-card__subtitle {
            margin: 12px 0 0;
            color: var(--brand-text-muted);
            font-size: 15px;
            line-height: 1.65;
        }

        .admin-status,
        .admin-error-summary {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 16px;
            font-size: 14px;
            line-height: 1.6;
        }

        .admin-status {
            background: rgba(0, 135, 189, 0.10);
            border: 1px solid rgba(0, 135, 189, 0.18);
            color: #cfeeff;
        }

        .admin-error-summary {
            background: rgba(244, 123, 57, 0.10);
            border: 1px solid rgba(244, 123, 57, 0.20);
            color: #ffd9c4;
        }

        .admin-login-form {
            display: grid;
            gap: 18px;
        }

        .admin-login-field {
            display: grid;
            gap: 9px;
        }

        .admin-login-label {
            color: #dce7f3;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .admin-login-input-wrap {
            position: relative;
        }

        .admin-login-input-icon {
            position: absolute;
            top: 50%;
            left: 16px;
            transform: translateY(-50%);
            color: #6f8399;
            font-size: 15px;
            pointer-events: none;
        }

        .admin-login-input {
            width: 100%;
            min-height: 56px;
            padding: 0 18px 0 46px;
            border-radius: 16px;
            border: 1px solid var(--brand-input-border);
            background: var(--brand-input);
            color: #f5f8fc;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, transform 0.2s ease;
        }

        .admin-login-input::placeholder {
            color: #73879d;
        }

        .admin-login-input:focus {
            border-color: rgba(244, 123, 57, 0.52);
            background: rgba(255, 255, 255, 0.06);
            box-shadow: 0 0 0 4px rgba(244, 123, 57, 0.12);
        }

        .admin-login-help {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 2px;
        }

        .admin-login-help__text {
            color: #90a6bd;
            font-size: 13px;
            line-height: 1.5;
        }

        .admin-login-help__shield {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #d8e4f0;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .admin-login-submit {
            min-height: 58px;
            border: 0;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--brand-orange) 0%, #ff9f64 36%, var(--brand-blue) 120%);
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 18px 40px rgba(15, 30, 49, 0.28);
            transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
        }

        .admin-login-submit:hover {
            transform: translateY(-1px);
            filter: brightness(1.03);
            box-shadow: 0 22px 46px rgba(15, 30, 49, 0.34);
        }

        .admin-login-submit:active {
            transform: translateY(0);
        }

        .admin-login-error {
            margin: 0;
            color: #ffc9a9;
            font-size: 13px;
            line-height: 1.5;
        }

        .admin-login-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 24px 0 18px;
            color: #72859a;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .admin-login-divider::before,
        .admin-login-divider::after {
            content: "";
            flex: 1 1 auto;
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
        }

        .admin-login-support {
            display: grid;
            gap: 14px;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .admin-login-support-card {
            padding: 16px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .admin-login-support-card strong {
            display: block;
            margin-bottom: 8px;
            color: #f3f8fd;
            font-size: 14px;
        }

        .admin-login-support-card span {
            display: block;
            color: #93a6bc;
            font-size: 13px;
            line-height: 1.55;
        }

        @media (max-width: 1080px) {
            .admin-login-shell {
                grid-template-columns: 1fr;
            }

            .admin-login-brand {
                min-height: auto;
            }
        }

        @media (max-width: 768px) {
            .admin-login-page {
                padding: 18px;
            }

            .admin-login-brand,
            .admin-login-panel {
                padding: 26px 22px;
                border-radius: 26px;
            }

            .admin-login-title {
                font-size: 36px;
            }

            .admin-login-metrics,
            .admin-login-support {
                grid-template-columns: 1fr;
            }

            .admin-login-brand__footer,
            .admin-login-help {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <main class="admin-login-page">
        <section class="admin-login-shell">
            <aside class="admin-login-brand" aria-label="Occams brand overview">
                <div class="admin-login-brand__content">
                    <div class="admin-login-mark">
                        <span class="admin-login-mark__dot"></span>
                        Admin Control Center
                    </div>

                    <img
                        class="admin-login-logo"
                        src="{{ asset('assets/images/white_logo.svg') }}"
                        alt="Occams logo"
                    >

                    <div class="admin-login-eyebrow">Website Management</div>

                    <h1 class="admin-login-title">
                        Premium access for the teams behind <span class="accent">trusted execution</span>.
                    </h1>

                    <p class="admin-login-copy">
                        A refined entry point for Occams operations. Sign in to manage leads, publishing,
                        insights, and internal workflows inside a secure, brand-aligned admin experience.
                    </p>

                    <div class="admin-login-metrics">
                        <div class="admin-login-metric">
                            <strong>Brand-led</strong>
                            <span>Built around Occams blue, copper accents, and premium dark surfaces.</span>
                        </div>
                        <div class="admin-login-metric">
                            <strong>Focused</strong>
                            <span>Clear hierarchy and low-friction form design for quick team access.</span>
                        </div>
                        <div class="admin-login-metric">
                            <strong>Secure</strong>
                            <span>Reserved for authorized administrators managing internal systems.</span>
                        </div>
                    </div>
                </div>

                <div class="admin-login-brand__footer">
                    <p class="admin-login-footer-note">
                        This environment is restricted to Occams administrators. Unauthorized access attempts may
                        be monitored and reviewed.
                    </p>
                    <div class="admin-login-footer-badge">
                        <span>Occams Advisory</span>
                        <span>|</span>
                        <span>Admin Portal</span>
                    </div>
                </div>
            </aside>

            <section class="admin-login-panel" aria-label="Admin sign in form">
                <div class="admin-login-card">
                    <div class="admin-login-card__header">
                        <span class="admin-login-card__kicker">Secure Authentication</span>
                        <h2 class="admin-login-card__title">Welcome back</h2>
                        <p class="admin-login-card__subtitle">
                            Sign in with your admin credentials to continue into the Occams back office.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="admin-status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="admin-error-summary">
                            Please review the highlighted field{{ $errors->count() > 1 ? 's' : '' }} and try again.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" class="admin-login-form">
                        @csrf

                        <div class="admin-login-field">
                            <label class="admin-login-label" for="email">Email Address</label>
                            <div class="admin-login-input-wrap">
                                <span class="admin-login-input-icon">@</span>
                                <input
                                    id="email"
                                    class="admin-login-input"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="admin@occams.com"
                                    required
                                    autofocus
                                    autocomplete="username"
                                >
                            </div>
                            @error('email')
                                <p class="admin-login-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="admin-login-field">
                            <label class="admin-login-label" for="password">Password</label>
                            <div class="admin-login-input-wrap">
                                <span class="admin-login-input-icon">#</span>
                                <input
                                    id="password"
                                    class="admin-login-input"
                                    type="password"
                                    name="password"
                                    placeholder="Enter your password"
                                    required
                                    autocomplete="current-password"
                                >
                            </div>
                            @error('password')
                                <p class="admin-login-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="admin-login-help">
                            <span class="admin-login-help__text">
                                Use your designated admin account. Access is limited to approved internal team members.
                            </span>
                            <span class="admin-login-help__shield">Protected Access</span>
                        </div>

                        <button class="admin-login-submit" type="submit">
                            Log In
                        </button>
                    </form>

                    <div class="admin-login-divider">Operations Access</div>

                    <div class="admin-login-support">
                        <div class="admin-login-support-card">
                            <strong>Brand consistency</strong>
                            <span>The interface now reflects the premium visual system already used in the newer admin screens.</span>
                        </div>
                        <div class="admin-login-support-card">
                            <strong>Responsive layout</strong>
                            <span>The experience adapts cleanly from desktop to mobile without losing hierarchy or polish.</span>
                        </div>
                    </div>
                </div>
            </section>
        </section>
    </main>
</body>
</html>
