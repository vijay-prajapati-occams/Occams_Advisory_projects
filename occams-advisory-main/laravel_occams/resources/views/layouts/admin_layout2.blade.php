<!DOCTYPE html>
<html>

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>OCCAMS</title>
    <link rel="icon" href="img/logo.svg" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/style/style.css') }}">
    <link rel="stylesheet" href="{{asset('admin2/css/bootstrap.min.css')}}" />
    <link rel="stylesheet" href="{{asset('admin2/css/style.css')}}" />
    <link rel="stylesheet" href="{{asset('admin2/vendors/themefy_icon/themify-icons.css')}}" />
    <link rel="stylesheet" href="{{asset('admin2/css/metisMenu.css')}}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style type="text/css">
        :root {
            --admin-font-family: "Source Sans 3", "Segoe UI", sans-serif;
            --brand-orange: #F47B39;
            --brand-blue: #0087bd;
            --brand-black: #0e1218;
            --brand-black-soft: #151b24;
            --brand-surface: #111821;
            --brand-surface-2: #182330;
            --brand-border: rgba(255, 255, 255, 0.08);
            --brand-text: #f4f7fb;
            --brand-text-muted: #9fb1c6;
            --brand-card-text: #dfe7f2;
            --brand-card-muted: #8fa0b6;
            --brand-shadow: 0 22px 55px rgba(0, 0, 0, 0.22);
            --color-text-primary: #f3f6fb;
            --color-text-secondary: #dbe3ef;
            --color-text-tertiary: #94a3b8;
            --color-border-secondary: rgba(255, 255, 255, 0.10);
            --color-border-tertiary: rgba(255, 255, 255, 0.06);
            --sidebar-active-bg: rgba(240, 112, 48, 0.10);
            --sidebar-active-border: #f07030;
        }

        body.crm_body_bg.theme-copper {
            --brand-orange: #f47b39;
            --brand-blue: #6d7a8d;
            --brand-black: #0d1015;
            --brand-black-soft: #171b22;
            --brand-surface: #131820;
            --brand-surface-2: #1b2230;
            --brand-border: rgba(255, 255, 255, 0.08);
            --brand-text: #f7f3ee;
            --brand-text-muted: #a8a29a;
            --brand-card-text: #ede5db;
            --brand-card-muted: #9e9a93;
            --brand-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
        }

        body.crm_body_bg.theme-ocean {
            --brand-orange: #ff8a3d;
            --brand-blue: #3ea9ff;
            --brand-black: #0b1320;
        }

        body.crm_body_bg.theme-ember {
            --brand-orange: #ff7a2f;
            --brand-blue: #6b7789;
            --brand-black: #121015;
        }

        body.crm_body_bg.theme-forest {
            --brand-orange: #e38b3d;
            --brand-blue: #2c9b8f;
            --brand-black: #0f1715;
        }

        body.crm_body_bg {
            font-family: var(--admin-font-family) !important;
            font-size: 15px;
            line-height: 1.55;
            background:
                radial-gradient(circle at top right, rgba(0, 135, 189, 0.18), transparent 28%),
                radial-gradient(circle at bottom left, rgba(244, 123, 57, 0.15), transparent 24%),
                linear-gradient(180deg, #0b1016 0%, #121922 100%);
            min-height: 100vh;
            color: var(--brand-text);
        }

        body.crm_body_bg,
        body.crm_body_bg h1,
        body.crm_body_bg h2,
        body.crm_body_bg h3,
        body.crm_body_bg h4,
        body.crm_body_bg h5,
        body.crm_body_bg h6,
        body.crm_body_bg button,
        body.crm_body_bg input,
        body.crm_body_bg select,
        body.crm_body_bg textarea,
        body.crm_body_bg .form-control,
        body.crm_body_bg .btn,
        body.crm_body_bg .sidebar,
        body.crm_body_bg .white_card,
        body.crm_body_bg .white_card_body,
        body.crm_body_bg .table,
        body.crm_body_bg .table th,
        body.crm_body_bg .table td,
        body.crm_body_bg .dropdown-item,
        body.crm_body_bg .nav-link,
        body.crm_body_bg .note-editor,
        body.crm_body_bg .note-editable,
        body.crm_body_bg .dataTables_wrapper {
            font-family: var(--admin-font-family) !important;
        }

        body.crm_body_bg .table th,
        body.crm_body_bg .table td,
        body.crm_body_bg .sidebar_menu li a,
        body.crm_body_bg .dataTables_wrapper .dataTables_info,
        body.crm_body_bg .dataTables_wrapper .dataTables_filter,
        body.crm_body_bg .dataTables_wrapper .dataTables_length,
        body.crm_body_bg .dataTables_wrapper .dataTables_paginate {
            font-size: 15px;
        }

        body.crm_body_bg [class^="ti-"],
        body.crm_body_bg [class*=" ti-"],
        body.crm_body_bg [class^="ti-"]::before,
        body.crm_body_bg [class*=" ti-"]::before {
            font-family: 'themify' !important;
        }

        body.crm_body_bg .fa,
        body.crm_body_bg .fas,
        body.crm_body_bg .far,
        body.crm_body_bg .fal,
        body.crm_body_bg .fab,
        body.crm_body_bg .fa::before,
        body.crm_body_bg .fas::before,
        body.crm_body_bg .far::before,
        body.crm_body_bg .fal::before,
        body.crm_body_bg .fab::before {
            font-family: "Font Awesome 6 Free", "Font Awesome 6 Brands" !important;
        }

        body.crm_body_bg.theme-copper {
            background:
                radial-gradient(circle at top right, rgba(244, 123, 57, 0.18), transparent 24%),
                radial-gradient(circle at bottom left, rgba(198, 142, 94, 0.12), transparent 26%),
                linear-gradient(180deg, #0b0f14 0%, #14181f 100%);
        }

        .main_content {
            min-height: 100vh;
            background: transparent;
        }

        .main_content_iner {
            padding: 36px 30px 40px;
        }

        .container-fluid.no-gutters {
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            background: rgba(255, 255, 255, 0.01);
            backdrop-filter: blur(14px);
        }

        .header_iner {
            min-height: 88px;
            padding: 0 24px;
        }

        .admin-app-shell {
            padding: 20px 30px 0;
        }

        .admin-app-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 16px 20px;
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(20, 28, 39, 0.92) 0%, rgba(16, 22, 32, 0.96) 100%);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 18px 44px rgba(0, 0, 0, 0.18);
            margin-bottom: 10px;
        }

        body.crm_body_bg.theme-copper .admin-app-topbar {
            background: linear-gradient(180deg, rgba(25, 19, 17, 0.92) 0%, rgba(19, 20, 24, 0.96) 100%);
            border-color: rgba(244, 123, 57, 0.08);
            box-shadow: 0 18px 44px rgba(0, 0, 0, 0.24);
        }

        .admin-app-topbar__meta {
            display: grid;
            gap: 2px;
        }

        .admin-app-topbar__eyebrow {
            color: #8ea0b6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .admin-app-topbar__title {
            color: #f2f7fc;
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }

        .admin-app-topbar__actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .admin-search-trigger {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 320px;
            min-height: 48px;
            padding: 0 16px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            background: rgba(255, 255, 255, 0.035);
            color: #d9e5f3;
            text-align: left;
        }

        body.crm_body_bg.theme-copper .admin-search-trigger {
            background: rgba(255, 255, 255, 0.03);
            border-color: rgba(244, 123, 57, 0.08);
        }

        .admin-search-trigger:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(244, 123, 57, 0.16);
            color: #fff;
        }

        .admin-search-trigger__hint {
            margin-left: auto;
            padding: 6px 9px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.06);
            color: #93a8c0;
            font-size: 11px;
            font-weight: 700;
        }

        .admin-quick-actions {
            position: relative;
        }

        .admin-quick-actions__menu {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: 260px;
            padding: 12px;
            border-radius: 20px;
            background: rgba(15, 21, 30, 0.98);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.26);
            display: none;
            z-index: 40;
        }

        .admin-quick-actions.is-open .admin-quick-actions__menu {
            display: block;
        }

        .admin-quick-actions__label {
            display: block;
            padding: 4px 6px 10px;
            color: #8ea0b6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .admin-quick-actions__menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 46px;
            padding: 0 14px;
            color: #dce6f3 !important;
            text-decoration: none;
            border-radius: 14px;
        }

        .admin-quick-actions__menu a:hover {
            background: rgba(244, 123, 57, 0.1);
            color: #fff !important;
        }

        .admin-command {
            position: fixed;
            inset: 0;
            display: none;
            align-items: flex-start;
            justify-content: center;
            padding: 72px 18px 18px;
            z-index: 2000;
        }

        .admin-command.is-open {
            display: flex;
        }

        .admin-command__backdrop {
            position: absolute;
            inset: 0;
            background: rgba(5, 8, 12, 0.72);
            backdrop-filter: blur(10px);
        }

        .admin-command__dialog {
            position: relative;
            width: min(860px, 100%);
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(19, 27, 38, 0.98) 0%, rgba(13, 19, 28, 0.99) 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 28px 80px rgba(0, 0, 0, 0.35);
            overflow: hidden;
        }

        .admin-command__header {
            padding: 18px 18px 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .admin-command__search {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 58px;
            padding: 0 18px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .admin-command__search input {
            flex: 1 1 auto;
            background: transparent;
            border: 0;
            color: #f4f7fb;
            outline: none;
            font-size: 17px;
        }

        .admin-command__search input::placeholder {
            color: #8ea0b6;
        }

        .admin-command__body {
            max-height: min(68vh, 680px);
            overflow: auto;
            padding: 12px;
        }

        .admin-command__results {
            display: grid;
            gap: 10px;
        }

        .admin-command__empty {
            padding: 32px 20px;
            text-align: center;
            color: #8fa0b6;
        }

        .admin-command__group {
            padding: 8px 10px 2px;
            color: #8ea0b6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .admin-command__item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px;
            border-radius: 18px;
            color: #e9f0f7;
            text-decoration: none !important;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .admin-command__item:hover {
            background: rgba(244, 123, 57, 0.1);
            border-color: rgba(244, 123, 57, 0.18);
            color: #fff;
        }

        .admin-command__icon {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(244, 123, 57, 0.18) 0%, rgba(0, 135, 189, 0.24) 100%);
            color: #fff;
            flex: 0 0 40px;
        }

        .admin-command__title {
            display: block;
            color: #f4f7fb;
            font-weight: 700;
        }

        .admin-command__meta {
            display: block;
            margin-top: 3px;
            color: #91a4bd;
            font-size: 13px;
        }

        .profile_info .user_name,
        .profile_info_details a {
            color: var(--brand-text) !important;
        }

        .sidebar {
            background: linear-gradient(180deg, rgba(17, 24, 33, 0.98) 0%, rgba(11, 16, 22, 0.98) 100%) !important;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 18px 0 40px rgba(0, 0, 0, 0.2);
        }

        body.crm_body_bg.theme-copper .sidebar {
            background: linear-gradient(180deg, rgba(18, 20, 25, 0.99) 0%, rgba(12, 14, 18, 0.99) 100%) !important;
            border-right: 1px solid rgba(244, 123, 57, 0.08);
        }

        .sidebar .logo {
            padding: 24px 22px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar #sidebar_menu > li > .nav_title > label {
            color: var(--brand-text-muted) !important;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 700;
            font-size: 12px;
        }

        .sidebar #sidebar_menu li a {
            position: relative;
            border-radius: 14px;
            margin: 6px 12px;
            color: var(--color-text-tertiary) !important;
            background: rgba(255, 255, 255, 0.035);
            border: 1px solid rgba(255, 255, 255, 0.04);
            min-height: 52px;
            padding: 8px 12px;
            display: grid !important;
            grid-template-columns: 28px minmax(0, 1fr) 14px;
            align-items: center;
            column-gap: 10px;
            transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
        }

        .sidebar #sidebar_menu li a:hover,
        .sidebar #sidebar_menu li.mm-active > a,
        .sidebar #sidebar_menu li.active > a {
            background: var(--sidebar-active-bg) !important;
            color: var(--color-text-primary) !important;
            box-shadow: inset 2px 0 0 var(--sidebar-active-border);
            border-color: rgba(240, 112, 48, 0.14);
        }

        body.crm_body_bg.theme-copper .sidebar #sidebar_menu li a:hover,
        body.crm_body_bg.theme-copper .sidebar #sidebar_menu li.mm-active > a,
        body.crm_body_bg.theme-copper .sidebar #sidebar_menu li.active > a {
            background: rgba(240, 112, 48, 0.10) !important;
            border-color: rgba(240, 112, 48, 0.16);
            box-shadow: inset 2px 0 0 #f07030;
        }

        .sidebar #sidebar_menu > li.mm-active > a.has-arrow,
        .sidebar #sidebar_menu > li.active > a.has-arrow {
            border-radius: 14px !important;
            margin-bottom: 6px;
        }

        .sidebar #sidebar_menu li a.has-arrow::after {
            position: static;
            justify-self: end;
            margin: 0;
            width: 8px;
            height: 8px;
            border-width: 0 1.6px 1.6px 0;
            border-style: solid;
            border-color: currentColor;
            opacity: 0.8;
            transform: rotate(45deg);
        }

        .sidebar #sidebar_menu li.mm-active > a.has-arrow::after,
        .sidebar #sidebar_menu li a:hover.has-arrow::after,
        .sidebar #sidebar_menu li.active > a.has-arrow::after {
            transform: rotate(-135deg);
        }

        .sidebar #sidebar_menu > li > ul {
            margin: 6px 12px 14px;
            padding: 10px;
            border-radius: 16px;
            background: rgba(20, 28, 39, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03), 0 14px 28px rgba(0, 0, 0, 0.16);
        }

        body.crm_body_bg.theme-copper .sidebar #sidebar_menu > li > ul {
            background: linear-gradient(180deg, rgba(20, 18, 18, 0.97) 0%, rgba(16, 17, 20, 0.99) 100%);
            border-color: rgba(244, 123, 57, 0.08);
        }

        .sidebar #sidebar_menu > li.mm-active {
            background: transparent !important;
        }

        .sidebar #sidebar_menu .mm-collapse {
            display: none;
        }

        .sidebar #sidebar_menu .mm-collapse.mm-show {
            display: block !important;
        }

        .sidebar #sidebar_menu > li > ul li + li {
            margin-top: 10px;
        }

        .sidebar #sidebar_menu li ul li a {
            min-height: 42px;
            margin: 0;
            padding: 8px 12px 8px 14px !important;
            display: flex !important;
            align-items: center;
            background: rgba(255, 255, 255, 0.03);
            color: var(--color-text-tertiary) !important;
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 12px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.02);
            font-size: 13px;
            font-weight: 400;
        }

        .sidebar #sidebar_menu li ul li a:hover {
            background: rgba(255, 255, 255, 0.06) !important;
            border-color: rgba(244, 123, 57, 0.16);
            color: #fff !important;
        }

        .sidebar #sidebar_menu > li > ul li a::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: rgba(244, 123, 57, 0.55);
            margin-right: 10px;
            flex-shrink: 0;
            box-shadow: 0 0 0 3px rgba(244, 123, 57, 0.08);
        }

        .sidebar #sidebar_menu > li > ul li.active > a,
        .sidebar #sidebar_menu > li > ul li.mm-active > a {
            background: rgba(244, 123, 57, 0.12) !important;
            border-color: rgba(244, 123, 57, 0.18);
            color: var(--color-text-primary) !important;
            font-weight: 500;
        }

        .sidebar #sidebar_menu > li > ul li.active > a::before,
        .sidebar #sidebar_menu > li > ul li.mm-active > a::before {
            background: #ffc39f;
            box-shadow: 0 0 0 4px rgba(244, 123, 57, 0.14);
        }

        .white_card {
            background: linear-gradient(180deg, rgba(25, 33, 45, 0.92) 0%, rgba(19, 26, 37, 0.94) 100%) !important;
            border-radius: 26px !important;
            overflow: hidden;
            box-shadow: var(--brand-shadow);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .white_card_header {
            background: linear-gradient(135deg, var(--brand-black) 0%, var(--brand-blue) 72%, var(--brand-orange) 100%) !important;
            border-bottom: 0 !important;
            min-height: 112px;
        }

        body.crm_body_bg.theme-copper .white_card_header {
            background: linear-gradient(135deg, #12161d 0%, #3c2b23 42%, #f47b39 100%) !important;
        }

        .white_card_header h4,
        .white_card_header .box_header h4 {
            color: #fff !important;
            font-size: 20px !important;
            font-weight: 500 !important;
            line-height: 1.25;
        }

        .white_card_body {
            color: var(--brand-card-text);
        }

        .brand-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 14px;
            border: 0;
            background: #f07030;
            color: #fff !important;
            font-weight: 700;
            box-shadow: 0 16px 28px rgba(240, 112, 48, 0.18);
            transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
        }

        body.crm_body_bg.theme-copper .brand-btn {
            background: #f07030;
            box-shadow: 0 16px 28px rgba(244, 123, 57, 0.2);
        }

        .brand-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 34px rgba(244, 123, 57, 0.18);
            filter: saturate(1.05);
        }

        .brand-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 14px;
            border: 1px solid rgba(240, 112, 48, 0.22);
            background: rgba(255, 255, 255, 0.04);
            color: #f6d4c2 !important;
            font-weight: 700;
            transition: transform 0.22s ease, background 0.22s ease, border-color 0.22s ease;
        }

        .brand-btn-outline:hover {
            transform: translateY(-2px);
            background: rgba(244, 123, 57, 0.08);
            border-color: rgba(244, 123, 57, 0.24);
        }

        .brand-section-title {
            color: var(--brand-card-text);
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .brand-section-subtitle {
            color: var(--brand-card-muted);
            font-size: 14px;
            margin-bottom: 0;
            line-height: 1.55;
            max-width: 72ch;
        }

        .brand-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .brand-table thead th {
            background: rgba(255, 255, 255, 0.04);
            color: var(--color-text-tertiary);
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 14px 16px;
            border-bottom: 0.5px solid var(--color-border-tertiary);
        }

        .brand-table tbody td {
            padding: 16px;
            border-bottom: 0.5px solid var(--color-border-tertiary);
            color: var(--brand-card-text);
            vertical-align: middle;
            transition: background 0.15s ease;
        }

        .brand-table tbody tr:hover td {
            background: rgba(255, 255, 255, 0.03);
        }

        .table-cell-title {
            display: block;
            color: var(--color-text-primary);
            font-size: 18px;
            font-weight: 500;
            line-height: 1.45;
        }

        .table-cell-meta {
            display: block;
            margin-top: 4px;
            color: var(--color-text-tertiary);
            font-size: 11px;
            line-height: 1.45;
        }

        .metric-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(240, 112, 48, 0.15);
            color: #f07030;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.4;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            line-height: 1.45;
            white-space: nowrap;
        }

        .status-badge--active {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
        }

        .status-badge--inactive {
            background: rgba(156, 163, 175, 0.15);
            color: #9ca3af;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .brand-badge--blue {
            background: rgba(0, 135, 189, 0.14);
            color: #74d0f3;
        }

        .brand-badge--orange {
            background: rgba(244, 123, 57, 0.14);
            color: #ffb183;
        }

        .brand-card-note {
            color: var(--brand-card-muted);
            font-size: 13px;
        }

        .send_doc,
        .back-btn-admin {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 48px;
            padding: 0 20px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: linear-gradient(180deg, #ff842f 0%, #f47b39 100%);
            color: #fff !important;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 12px 28px rgba(244, 123, 57, 0.24);
            transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease, border-color 0.22s ease;
        }

        .send_doc:hover,
        .back-btn-admin:hover {
            color: #fff !important;
            transform: translateY(-2px);
            background: linear-gradient(180deg, #ff8c40 0%, #f47b39 100%);
            border-color: rgba(255, 255, 255, 0.14);
            box-shadow: 0 18px 34px rgba(244, 123, 57, 0.3);
        }

        body.crm_body_bg.theme-copper .send_doc,
        body.crm_body_bg.theme-copper .back-btn-admin {
            background: linear-gradient(180deg, #ff8f47 0%, #f47b39 100%);
            border-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 14px 30px rgba(244, 123, 57, 0.22);
        }

        body.crm_body_bg.theme-copper .send_doc:hover,
        body.crm_body_bg.theme-copper .back-btn-admin:hover {
            background: linear-gradient(180deg, #ff9a59 0%, #f47b39 100%);
            box-shadow: 0 18px 38px rgba(244, 123, 57, 0.28);
        }

        .back-btn-admin {
            margin: 0 0 18px 6px;
        }

        .back-btn-admin .xyz-abc {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn-admin i,
        .send_doc i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            line-height: 1;
            color: #ffffff !important;
            opacity: 1 !important;
            text-shadow: none !important;
        }

        .white_card_body .QA_section {
            color: var(--brand-card-text);
        }

        .white_card_body .table,
        .white_card_body .table.table-bordered,
        .white_card_body .table.dataTable {
            width: 100%;
            color: var(--brand-card-text);
            margin-bottom: 0;
            border-color: rgba(255, 255, 255, 0.08) !important;
            background: transparent;
        }

        .white_card_body .table thead th,
        .white_card_body .table.table-bordered thead th,
        .white_card_body .table.dataTable thead th {
            background: rgba(255, 255, 255, 0.035) !important;
            color: var(--color-text-tertiary) !important;
            border-color: rgba(255, 255, 255, 0.09) !important;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            vertical-align: middle;
        }

        .white_card_body .table tbody td,
        .white_card_body .table tbody th {
            color: #e3eaf4 !important;
            border-color: var(--color-border-tertiary) !important;
            background: rgba(255, 255, 255, 0.01);
            vertical-align: middle;
            transition: background 0.15s ease;
        }

        .white_card_body .table tbody tr:hover td {
            background: rgba(255, 255, 255, 0.03) !important;
        }

        .white_card_body .table tbody a,
        .white_card_body .datatable tbody a {
            color: #63cbf3 !important;
        }

        .white_card_body .table tbody a[class*="ti-"],
        .white_card_body .table tbody a .ti-pencil-alt,
        .white_card_body .table tbody .ti-pencil-alt,
        .white_card_body .table tbody .ti-new-window,
        .white_card_body .table tbody .ti-trash {
            font-size: 16px;
        }

        .white_card_body .table tbody td a[class*="ti-"],
        .white_card_body .table tbody td .ti-pencil-alt,
        .white_card_body .table tbody td .ti-trash,
        .white_card_body .table tbody td .ti-new-window {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.04);
            color: #dbe3ef !important;
            text-decoration: none !important;
            margin-right: 6px;
        }

        .white_card_body .table tbody td .ti-trash,
        .white_card_body .table tbody td a.ti-trash {
            color: #f07030 !important;
        }

        .white_card_body .table tbody td a[class*="ti-"]:hover,
        .white_card_body .table tbody td .ti-pencil-alt:hover,
        .white_card_body .table tbody td .ti-trash:hover,
        .white_card_body .table tbody td .ti-new-window:hover {
            background: rgba(255, 255, 255, 0.10);
            transform: translateY(-1px);
            box-shadow: none;
        }

        .white_card_body .badge,
        .white_card_body .label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 30px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            border: 0;
        }

        .white_card_body .badge.bg-success,
        .white_card_body .label.label-success {
            background: rgba(52, 199, 89, 0.16) !important;
            color: #22c55e !important;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 10px;
        }

        .white_card_body .badge.bg-danger,
        .white_card_body .label.label-danger {
            background: rgba(156, 163, 175, 0.15) !important;
            color: #9ca3af !important;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 10px;
        }

        .white_card_body .form-control,
        .white_card_body .form-select,
        .white_card_body textarea,
        .white_card_body select,
        .white_card_body input[type="text"],
        .white_card_body input[type="number"],
        .white_card_body input[type="email"],
        .white_card_body input[type="url"],
        .white_card_body input[type="date"],
        .white_card_body input[type="password"],
        .white_card_body input[type="file"],
        .white_card_body .floating__input {
            background: rgba(255, 255, 255, 0.04) !important;
            border: 0.5px solid var(--color-border-secondary) !important;
            color: #eef4fb !important;
            border-radius: 8px !important;
            min-height: 48px;
            padding: 9px 13px !important;
            box-shadow: none !important;
        }

        .white_card_body .floating {
            display: grid;
            gap: 5px;
            margin-bottom: 18px;
        }

        .white_card_body .floating__label {
            position: static !important;
            inset: auto !important;
            transform: none !important;
            pointer-events: none;
            order: -1;
            opacity: 1 !important;
            padding: 0 !important;
            background: transparent !important;
            line-height: 1.35 !important;
        }

        .white_card_body .floating__label::before,
        .white_card_body .floating__label::after {
            content: none !important;
            display: none !important;
            transform: none !important;
            opacity: 0 !important;
        }

        .white_card_body .floating__input {
            order: 1;
        }

        .white_card_body .floating__input::placeholder {
            color: #8798ae !important;
            opacity: 1 !important;
        }

        .white_card_body textarea.form-control,
        .white_card_body textarea,
        .white_card_body .floating textarea {
            min-height: 110px;
        }

        .white_card_body input::placeholder,
        .white_card_body textarea::placeholder {
            color: #8798ae !important;
        }

        .white_card_body .floating__label,
        .white_card_body label:not(.custom-control-label) {
            color: var(--color-text-tertiary) !important;
            font-size: 11px !important;
            font-weight: 500 !important;
            letter-spacing: 0.04em !important;
            text-transform: uppercase !important;
            margin-bottom: 5px !important;
            display: inline-block !important;
        }

        .white_card_body .form-control:focus,
        .white_card_body .form-select:focus,
        .white_card_body textarea:focus,
        .white_card_body select:focus,
        .white_card_body .floating__input:focus {
            border-color: rgba(240, 112, 48, 0.5) !important;
            box-shadow: 0 0 0 3px rgba(240, 112, 48, 0.10) !important;
        }

        .white_card_body select option {
            background: #16202b;
            color: #edf4fb;
        }

        .white_card_body select[multiple],
        .white_card_body .floating__input[multiple] {
            min-height: 120px !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }

        .white_card_body input[type="file"],
        .white_card_body .form-control-file {
            min-height: 48px !important;
            padding: 10px 13px !important;
            border-radius: 8px !important;
            border: 0.5px solid var(--color-border-secondary) !important;
            background: rgba(255, 255, 255, 0.04) !important;
            color: #dbe5f0 !important;
        }

        .white_card_body input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 7px 12px;
            border: 0;
            border-radius: 8px;
            background: rgba(240, 112, 48, 0.16);
            color: #f7d8c4;
            font-weight: 500;
        }

        .white_card_body .form-section {
            background: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid rgba(255, 255, 255, 0.06) !important;
            color: var(--brand-card-text);
        }

        .white_card_body .btn-primary,
        .white_card_body button.btn-primary {
            border: 0 !important;
            border-radius: 10px !important;
            background: #f07030 !important;
            color: #fff !important;
            box-shadow: 0 14px 24px rgba(240, 112, 48, 0.16);
        }

        .white_card_body .btn-danger,
        .white_card_body button.btn-danger {
            min-width: 32px;
            min-height: 32px;
            padding: 0 10px !important;
            border-radius: 8px !important;
            background: rgba(244, 123, 57, 0.12) !important;
            border: 1px solid rgba(244, 123, 57, 0.22) !important;
            color: #ffb183 !important;
            box-shadow: none !important;
        }

        .white_card_body .btn-primary.btn-sm,
        .white_card_body .btn-danger.btn-sm {
            min-height: 32px;
            padding: 0 10px !important;
            font-size: 12px;
        }

        .white_card_body .dataTables_wrapper .dataTables_length,
        .white_card_body .dataTables_wrapper .dataTables_filter,
        .white_card_body .dataTables_wrapper .dataTables_info,
        .white_card_body .dataTables_wrapper .dataTables_paginate {
            color: #b9c7d8 !important;
        }

        .white_card_body .dataTables_wrapper .dataTables_length select,
        .white_card_body .dataTables_wrapper .dataTables_filter input {
            background: rgba(255, 255, 255, 0.045) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #eef4fb !important;
            border-radius: 12px !important;
        }

        .white_card_body .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #d8e2ee !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            background: rgba(255, 255, 255, 0.04) !important;
            border-radius: 12px;
        }

        .white_card_body .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .white_card_body .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f07030 !important;
            color: #fff !important;
            border-color: transparent !important;
        }

        .white_card_body .custom-control.custom-switch .custom-control-label::before {
            width: 36px;
            height: 20px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            border: 0;
            top: 0.2rem;
        }

        .white_card_body .custom-control.custom-switch .custom-control-label::after {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #ffffff;
            top: calc(0.2rem + 3px);
            left: calc(-2.25rem + 3px);
        }

        .white_card_body .custom-control.custom-switch .custom-control-input:checked ~ .custom-control-label::before {
            background: #f07030;
        }

        .white_card_body .custom-control.custom-switch .custom-control-input:focus ~ .custom-control-label::before {
            box-shadow: 0 0 0 3px rgba(240, 112, 48, 0.12);
        }

        .white_card_body .cke {
            width: 100% !important;
        }

        .white_card_body .cke_chrome {
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 18px !important;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.035) !important;
        }

        .white_card_body .cke_top,
        .white_card_body .cke_bottom {
            background: #1f2a38 !important;
            border-color: rgba(255, 255, 255, 0.06) !important;
            box-shadow: none !important;
        }

        .white_card_body .cke_toolgroup,
        .white_card_body a.cke_button,
        .white_card_body .cke_combo_button {
            background: rgba(255, 255, 255, 0.03) !important;
            border-color: rgba(255, 255, 255, 0.05) !important;
            box-shadow: none !important;
        }

        .white_card_body a.cke_button:hover,
        .white_card_body a.cke_button.cke_button_on,
        .white_card_body .cke_combo_button:hover,
        .white_card_body .cke_combo_button:focus {
            background: rgba(244, 123, 57, 0.12) !important;
            border-color: rgba(244, 123, 57, 0.22) !important;
        }

        .white_card_body .cke_button_label,
        .white_card_body .cke_combo_text,
        .white_card_body .cke_label {
            color: #dbe7f3 !important;
            text-shadow: none !important;
        }

        .white_card_body .cke_button_arrow,
        .white_card_body .cke_combo_arrow {
            border-top-color: #dbe7f3 !important;
            opacity: 0.9;
        }

        .white_card_body .cke_button_icon {
            filter: brightness(0) invert(0.88);
            opacity: 0.92 !important;
        }

        .white_card_body a.cke_button_disabled .cke_button_icon {
            filter: brightness(0) invert(0.78);
            opacity: 0.5 !important;
        }

        .white_card_body .cke a.cke_button_off:hover .cke_button_icon,
        .white_card_body .cke a.cke_button_on .cke_button_icon,
        .white_card_body .cke a.cke_button:hover .cke_button_icon,
        .white_card_body .cke a.cke_button_off:hover .cke_button_label,
        .white_card_body .cke a.cke_button_on .cke_button_label,
        .white_card_body .cke a.cke_button:hover .cke_button_label,
        .white_card_body .cke a.cke_button_off:hover .cke_combo_text,
        .white_card_body .cke a.cke_button_on .cke_combo_text,
        .white_card_body .cke a.cke_button:hover .cke_combo_text {
            opacity: 1 !important;
        }

        .white_card_body .cke a.cke_button_off:hover .cke_button_icon,
        .white_card_body .cke a.cke_button_on .cke_button_icon,
        .white_card_body .cke a.cke_button:hover .cke_button_icon {
            filter: brightness(0) invert(1);
        }

        .white_card_body .cke_contents {
            background: #182230 !important;
            border-top: 1px solid rgba(255, 255, 255, 0.04);
        }

        .white_card_body .cke_wysiwyg_frame,
        .white_card_body .cke_wysiwyg_div,
        .white_card_body .cke_editable {
            background: #182230 !important;
            color: #edf4fb !important;
        }

        .white_card_body .cke_path_item,
        .white_card_body .cke_path_empty {
            color: #9fb0c4 !important;
        }

        .nav_icon_small {
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: currentColor;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.05);
            transition: inherit;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.03);
        }

        .sidebar #sidebar_menu > li[class*="nav-accent-"] > a .nav_icon_small {
            background: rgba(255, 255, 255, 0.04);
            color: var(--color-border-secondary);
        }

        .sidebar #sidebar_menu li a .nav_title span {
            color: inherit !important;
            font-size: 16px;
            font-weight: 400;
            line-height: 1.2;
        }

        .sidebar #sidebar_menu li.mm-active > a .nav_title span,
        .sidebar #sidebar_menu li.active > a .nav_title span {
            font-weight: 500;
        }

        .sidebar #sidebar_menu li a:hover .nav_icon_small,
        .sidebar #sidebar_menu li.mm-active > a .nav_icon_small,
        .sidebar #sidebar_menu li.active > a .nav_icon_small {
            background: rgba(240, 112, 48, 0.12);
            color: #f07030;
            box-shadow: none;
        }

        .loader {
            animation: spin 1.5s linear infinite;
        }

        @media (max-width: 1199px) {
            .main_content_iner {
                padding: 28px 22px 34px;
            }

            .admin-app-shell {
                padding: 16px 22px 0;
            }

            .admin-search-trigger {
                min-width: 0;
                width: 100%;
            }
        }

        @media (max-width: 991px) {
            .header_iner {
                min-height: 72px;
                padding: 0 16px;
            }

            .main_content_iner {
                padding: 22px 16px 28px;
            }

            .admin-app-shell {
                padding: 14px 16px 0;
            }

            .admin-app-topbar {
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
                padding: 14px 16px;
                border-radius: 20px;
            }

            .admin-app-topbar__title {
                font-size: 18px;
            }

            .admin-app-topbar__actions {
                width: 100%;
                justify-content: stretch;
            }

            .admin-app-topbar__actions > * {
                flex: 1 1 100%;
            }

            .admin-search-trigger {
                width: 100%;
                min-width: 0;
            }

            .admin-search-trigger__hint {
                display: none;
            }

            .admin-quick-actions__menu {
                left: 0;
                right: auto;
                width: min(100%, 320px);
            }

            .admin-command {
                padding: 32px 12px 12px;
                align-items: flex-start;
            }

            .admin-command__dialog {
                border-radius: 22px;
            }

            .white_card {
                border-radius: 24px;
            }

            .white_card_header {
                padding: 18px 18px 0 !important;
            }

            .white_card_body {
                padding: 18px !important;
            }

            .box_header {
                flex-wrap: wrap;
                gap: 12px;
            }

            .white_card_body .dataTables_wrapper {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 6px;
            }

            .white_card_body .QA_section,
            .white_card_body .table-responsive,
            .white_card_body .admin-table-wrap {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .white_card_body .dataTables_wrapper .datatable,
            .white_card_body .dataTables_wrapper table,
            .white_card_body .brand-table,
            .white_card_body .table.dataTable,
            .white_card_body .table.table-bordered {
                min-width: 720px;
            }

            .white_card_body .dataTables_wrapper .dataTables_length,
            .white_card_body .dataTables_wrapper .dataTables_filter {
                width: 100%;
                display: block;
            }

            .white_card_body .dataTables_wrapper .dataTables_filter label,
            .white_card_body .dataTables_wrapper .dataTables_length label {
                width: 100%;
            }

            .white_card_body .dataTables_wrapper .dataTables_length select,
            .white_card_body .dataTables_wrapper .dataTables_filter input {
                width: 100% !important;
                margin-left: 0 !important;
                margin-top: 8px;
            }
        }

        @media (max-width: 767px) {
            .main_content_iner {
                padding: 18px 12px 24px;
            }

            .admin-app-shell {
                padding: 12px 12px 0;
            }

            .admin-app-topbar {
                padding: 13px 14px;
                border-radius: 18px;
            }

            .admin-app-topbar__eyebrow {
                font-size: 10px;
            }

            .admin-app-topbar__title {
                font-size: 17px;
            }

            .send_doc,
            .back-btn-admin,
            .brand-btn {
                min-height: 44px;
                padding: 0 16px;
                font-size: 14px;
            }

            .white_card_header {
                padding: 16px 14px 0 !important;
            }

            .white_card_body {
                padding: 16px 14px !important;
            }

            .brand-section-title {
                font-size: 28px !important;
                line-height: 1.15;
            }

            .brand-section-subtitle {
                font-size: 14px !important;
                line-height: 1.6;
            }

            .page-title-img {
                width: 32px;
                height: 32px;
            }

            .white_card_body .dataTables_wrapper .datatable,
            .white_card_body .dataTables_wrapper table,
            .white_card_body .brand-table,
            .white_card_body .table.dataTable,
            .white_card_body .table.table-bordered {
                min-width: 640px;
            }
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    @yield('top_css')
    @stack('top_css')
</head>

<body class="crm_body_bg theme-copper">
    <!-- main content part here -->
    <!-- sidebar  -->
    <nav class="sidebar">
        <div class="logo d-flex justify-content-between">
            <a class="large_logo" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('assets/images/white_logo.svg') }}" alt="Occams CMS">
            </a>
            <a class="small_logo" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('assets/images/white_logo.svg') }}" alt="Occams CMS" width="86" height="34">
            </a>
            <div class="sidebar_close_icon d-lg-none">
                <i class="ti-close"></i>
            </div>
        </div>
        <ul id="sidebar_menu" class="metismenu">
            <!-- <li class="">
                    <a class="has-arrow" href="#" aria-expanded="false">
                        <div class="nav_icon_small">
                            <img src="img/icon/dashboard.svg" alt="">
                        </div>
                        <div class="nav_title">
                            <span>User Management </span>
                        </div>
                    </a>
                    <ul>
                        <li><a href="index_2.html">Default</a></li>
                        <li><a href="index_3.html">Dark Sidebar</a></li>
                        <li><a href="index.html">Light Sidebar</a></li>
                    </ul>
                </li> -->
            <li>
                <div class="nav_title">
                    <label>Main Menu</label>
                </div>
            </li>

            <li class="nav-accent-dashboard {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" aria-expanded="false">
                    <div class="nav_icon_small">
                        <i class="fas fa-gauge-high"></i>
                    </div>
                    <div class="nav_title">
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>
            @hasrole('Super Admin')
            <li class="nav-accent-admin {{ request()->routeIs('admin.admin-users.*') ? 'active' : '' }}">
                <a href="{{route('admin.admin-users.create')}}" aria-expanded="false">
                    <div class="nav_icon_small">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="nav_title">
                        <span>Admin Users</span>
                    </div>
                </a>
            </li>
            @endif

            <li class="nav-accent-users {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <a href="{{route('admin.users.index')}}" aria-expanded="false">
                    <div class="nav_icon_small">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="nav_title">
                        <span>Users</span>
                    </div>
                </a>
            </li>
            <li class="nav-accent-leads {{ request()->routeIs('admin.leads.*') ? 'active' : '' }}">
                <a href="{{ route('admin.leads.index') }}" aria-expanded="false">
                    <div class="nav_icon_small">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="nav_title">
                        <span>Leads</span>
                    </div>
                </a>
            </li>
            <li class="nav-accent-podcast {{ request()->routeIs('admin.podcast-categories.*') || request()->routeIs('admin.podcasts.*') ? 'mm-active active' : '' }}">
                <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.podcast-categories.*') || request()->routeIs('admin.podcasts.*') ? 'true' : 'false' }}">
                    <div class="nav_icon_small">
                        <i class="fas fa-podcast"></i>
                    </div>
                    <div class="nav_title">
                        <span>Podcasts</span>
                    </div>
                </a>
                <ul class="mm-collapse {{ request()->routeIs('admin.podcast-categories.*') || request()->routeIs('admin.podcasts.*') ? 'mm-show' : '' }}" style="">
                    <li class="{{ request()->routeIs('admin.podcast-categories.*') ? 'active' : '' }}"><a href="{{route('admin.podcast-categories.index')}}">Categories</a></li>
                    <li class="{{ request()->routeIs('admin.podcasts.index') || request()->routeIs('admin.podcasts.edit') ? 'active' : '' }}"><a href="{{route('admin.podcasts.index')}}">View All</a></li>
                    @can('create')
                    <li class="{{ request()->routeIs('admin.podcasts.create') ? 'active' : '' }}"><a href="{{route('admin.podcasts.create')}}">Add New</a></li>
                    @endcan
                </ul>
            </li>

            <li class="nav-accent-blog {{ request()->routeIs('admin.blogpost-categories.*') || request()->routeIs('admin.blog-author.*') || request()->routeIs('admin.blogpost.*') ? 'mm-active active' : '' }}">
                <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.blogpost-categories.*') || request()->routeIs('admin.blog-author.*') || request()->routeIs('admin.blogpost.*') ? 'true' : 'false' }}">
                    <div class="nav_icon_small">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="nav_title">
                        <span>Blog Posts</span>
                    </div>
                </a>
                <ul class="mm-collapse {{ request()->routeIs('admin.blogpost-categories.*') || request()->routeIs('admin.blog-author.*') || request()->routeIs('admin.blogpost.*') ? 'mm-show' : '' }}" style="">
                    <li class="{{ request()->routeIs('admin.blogpost-categories.*') ? 'active' : '' }}"><a href="{{route('admin.blogpost-categories.index')}}">Categories</a></li>
                    <li class="{{ request()->routeIs('admin.blog-author.*') ? 'active' : '' }}"><a href="{{route('admin.blog-author.index')}}">Authors</a></li>
                    <li class="{{ request()->routeIs('admin.blogpost.index') || request()->routeIs('admin.blogpost.edit') ? 'active' : '' }}"><a href="{{route('admin.blogpost.index')}}">View All</a></li>
                    @can('create')
                    <li class="{{ request()->routeIs('admin.blogpost.create') ? 'active' : '' }}"><a href="{{route('admin.blogpost.create')}}">Add New</a></li>
                    @endcan
                </ul>
            </li>

            <li class="nav-accent-blog {{ request()->routeIs('admin.case-study-categories.*') || request()->routeIs('admin.case-study-authors.*') || request()->routeIs('admin.case-studies.*') ? 'mm-active active' : '' }}">
                <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.case-study-categories.*') || request()->routeIs('admin.case-study-authors.*') || request()->routeIs('admin.case-studies.*') ? 'true' : 'false' }}">
                    <div class="nav_icon_small">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="nav_title">
                        <span>Case Studies</span>
                    </div>
                </a>
                <ul class="mm-collapse {{ request()->routeIs('admin.case-study-categories.*') || request()->routeIs('admin.case-study-authors.*') || request()->routeIs('admin.case-studies.*') ? 'mm-show' : '' }}" style="">
                    <li class="{{ request()->routeIs('admin.case-study-categories.*') ? 'active' : '' }}"><a href="{{route('admin.case-study-categories.index')}}">Categories</a></li>
                    <li class="{{ request()->routeIs('admin.case-study-authors.*') ? 'active' : '' }}"><a href="{{route('admin.case-study-authors.index')}}">Authors</a></li>
                    <li class="{{ request()->routeIs('admin.case-studies.index') || request()->routeIs('admin.case-studies.edit') ? 'active' : '' }}"><a href="{{route('admin.case-studies.index')}}">View All</a></li>
                    @can('create')
                    <li class="{{ request()->routeIs('admin.case-studies.create') ? 'active' : '' }}"><a href="{{route('admin.case-studies.create')}}">Add New</a></li>
                    @endcan
                </ul>
            </li>

            <li class="nav-accent-insight {{ request()->routeIs('admin.insight-categories.*') || request()->routeIs('admin.insights.*') ? 'mm-active active' : '' }}">
                <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.insight-categories.*') || request()->routeIs('admin.insights.*') ? 'true' : 'false' }}">
                    <div class="nav_icon_small">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="nav_title">
                        <span>Insights</span>
                    </div>
                </a>
                <ul class="mm-collapse {{ request()->routeIs('admin.insight-categories.*') || request()->routeIs('admin.insights.*') ? 'mm-show' : '' }}" style="">
                    <li class="{{ request()->routeIs('admin.insight-categories.*') ? 'active' : '' }}"><a href="{{route('admin.insight-categories.index')}}">Categories</a></li>
                    <li class="{{ request()->routeIs('admin.insights.index') || request()->routeIs('admin.insights.edit') ? 'active' : '' }}"><a href="{{route('admin.insights.index')}}">View All</a></li>

                    @can('create')
                    <li class="{{ request()->routeIs('admin.insights.create') ? 'active' : '' }}"><a href="{{route('admin.insights.create')}}">Add New</a></li>
                    @endcan
                </ul>
            </li>
            <li class="nav-accent-event {{ request()->routeIs('admin.event-categories.*') || request()->routeIs('admin.events.*') ? 'mm-active active' : '' }}">
                <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.event-categories.*') || request()->routeIs('admin.events.*') ? 'true' : 'false' }}">
                    <div class="nav_icon_small">
                        <i class="fas fa-calendar-days"></i>
                    </div>
                    <div class="nav_title">
                        <span>Events</span>
                    </div>
                </a>
                <ul class="mm-collapse {{ request()->routeIs('admin.event-categories.*') || request()->routeIs('admin.events.*') ? 'mm-show' : '' }}" style="">
                    <li class="{{ request()->routeIs('admin.event-categories.*') ? 'active' : '' }}"><a href="{{route('admin.event-categories.index')}}">Categories</a></li>
                    <li class="{{ request()->routeIs('admin.events.index') || request()->routeIs('admin.events.edit') ? 'active' : '' }}"><a href="{{route('admin.events.index')}}">View All</a></li>
                    @can('create')
                    <li class="{{ request()->routeIs('admin.events.create') ? 'active' : '' }}"><a href="{{route('admin.events.create')}}">Add New</a></li>
                    @endcan
                </ul>
            </li>

            <li class="nav-accent-author {{ request()->routeIs('admin.team-groups.*') || request()->routeIs('admin.authors.*') ? 'mm-active active' : '' }}">
                <a class="has-arrow" href="#" aria-expanded="{{ request()->routeIs('admin.team-groups.*') || request()->routeIs('admin.authors.*') ? 'true' : 'false' }}">
                    <div class="nav_icon_small">
                        <i class="fas fa-feather-pointed"></i>
                    </div>
                    <div class="nav_title">
                        <span>Authors</span>
                    </div>
                </a>
                <ul class="mm-collapse {{ request()->routeIs('admin.team-groups.*') || request()->routeIs('admin.authors.*') ? 'mm-show' : '' }}" style="">
                    <li class="{{ request()->routeIs('admin.team-groups.*') ? 'active' : '' }}"><a href="{{route('admin.team-groups.index')}}">Groups</a></li>
                    <li class="{{ request()->routeIs('admin.authors.index') || request()->routeIs('admin.authors.edit') ? 'active' : '' }}"><a href="{{route('admin.authors.index')}}">View All</a></li>
                    @can('create')
                    <li class="{{ request()->routeIs('admin.authors.create') ? 'active' : '' }}"><a href="{{route('admin.authors.create')}}">Add New</a></li>
                    @endcan
                </ul>
            </li>
        </ul>
    </nav>
    <!--/ sidebar  -->
    <section class="main_content">
        <div class="container-fluid no-gutters">
            {{-- <div class="row">
                <div class="col-lg-12 p-0 ">
                    <div class="header_iner d-flex justify-content-between align-items-center">
                        @yield('header_content')

                         <div class="line_icon open_miniSide d-none d-lg-block">
                            <img src="img/line_img.svg" alt="">
                        </div>
                        <div class="serach_field-area d-flex align-items-center">
                        </div>
                        <div class="header_right d-flex justify-content-between align-items-center">
                            @hasSection('header_right')
                                @yield('header_right')
                            @else
                                <div class="profile_info">
                                    <p class="user_name">{{Auth::user()->name}}</p>
                                    <div class="profile_info_iner">
                                        <div class="profile_info_details">
                                            <a href="{{route('admin.logout')}}">Log Out </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="admin-app-shell">
            <div class="admin-app-topbar">
                <div class="admin-app-topbar__meta">
                    <span class="admin-app-topbar__eyebrow">Control Center</span>
                    <h1 class="admin-app-topbar__title">OCCAMS Admin</h1>
                </div>
                <div class="admin-app-topbar__actions">
                    <button type="button" class="admin-search-trigger" id="adminSearchOpen">
                        <i class="fas fa-magnifying-glass"></i>
                        <span>Search leads, users, posts, events, and authors</span>
                        <span class="admin-search-trigger__hint">Cmd/Ctrl + K</span>
                    </button>
                    @can('create')
                        <div class="admin-quick-actions" id="adminQuickActions">
                            <button type="button" class="brand-btn-outline" id="adminQuickActionsToggle">
                                <i class="fas fa-bolt"></i>
                                Quick Create
                            </button>
                            <div class="admin-quick-actions__menu">
                                <span class="admin-quick-actions__label">Shortcuts</span>
                                <a href="{{ route('admin.leads.index') }}"><i class="fas fa-bullseye"></i> Leads</a>
                                <a href="{{ route('admin.podcasts.create') }}"><i class="fas fa-podcast"></i> Add Podcast</a>
                                <a href="{{ route('admin.blogpost.create') }}"><i class="fas fa-newspaper"></i> Add Blog Post</a>
                                <a href="{{ route('admin.insights.create') }}"><i class="fas fa-lightbulb"></i> Add Insight</a>
                                <a href="{{ route('admin.events.create') }}"><i class="fas fa-calendar-days"></i> Add Event</a>
                                <a href="{{ route('admin.authors.create') }}"><i class="fas fa-feather-pointed"></i> Add Author</a>
                            </div>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
        @yield('content')
        <!-- menu  -->

    </section>
    <!-- main content part end -->
    <!-- ### CHAT_MESSAGE_BOX   ### -->
    <!--/### CHAT_MESSAGE_BOX  ### -->
    <div id="back-top" style="display: none;">
        <a title="Go to Top" href="#">
            <i class="ti-angle-up"></i>
        </a>
    </div>
    <div class="admin-command" id="adminCommandPalette" aria-hidden="true">
        <div class="admin-command__backdrop" data-command-close></div>
        <div class="admin-command__dialog" role="dialog" aria-modal="true" aria-labelledby="adminCommandTitle">
            <div class="admin-command__header">
                <div class="admin-command__search">
                    <i class="fas fa-magnifying-glass"></i>
                    <input type="text" id="adminCommandInput" placeholder="Search the CMS..." autocomplete="off">
                    <span class="admin-search-trigger__hint">Esc</span>
                </div>
            </div>
            <div class="admin-command__body">
                <div class="admin-command__results" id="adminCommandResults">
                    <div class="admin-command__empty">Start typing to search across the CMS.</div>
                </div>
            </div>
        </div>
    </div>
    <!-- footer  -->
    <script src="{{asset('admin2/js/jquery-3.4.1.min.js')}}"></script>
    <script src="{{asset('admin2/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('admin2/js/metisMenu.js')}}"></script>
    <script src="{{asset('js/sweetalert2.all.min.js')}}"></script>
    <script src="{{asset('js/vue_3.3.4.global.js')}}"></script>
    <script src="{{asset('admin2/js/custom.js')}}"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function successSwal(msg){
            Swal.fire('Success!',msg,'success')
        }

        function errorSwal(msg){
            Swal.fire('Error!',msg,'error')
        }

        const submitBtn = {
            enabled: function() {
                $(this.el).find('i').remove();
                $(this.el).removeAttr('disabled');
            },
            disabled: function(el) {
                this.el = el;
                $(el).append('<i class="fa-solid fa-spinner loader ml-2"></i>');
                $(el).attr('disabled', 'disabled');
            }
        }

        window.styleCkEditorBody = function(editor) {
            if (!editor || !editor.document) {
                return;
            }

            const body = editor.document.getBody();

            if (!body) {
                return;
            }

            body.setStyle('background-color', '#182230');
            body.setStyle('color', '#e9f0f7');
            body.setStyle('font-family', 'inherit');
            body.setStyle('padding', '16px');
            body.setStyle('line-height', '1.7');
        };

        window.getCkEditorConfig = function(options) {
            const defaultToolbar = [
                { name: 'document', items: ['Source', '-', 'Preview'] },
                { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
                { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll'] },
                '/',
                { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', '-', 'RemoveFormat'] },
                { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote'] },
                { name: 'links', items: ['Link', 'Unlink'] },
                { name: 'insert', items: ['Image', 'Table', 'HorizontalRule'] },
                '/',
                { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
                { name: 'colors', items: ['TextColor', 'BGColor'] }
            ];

            const baseConfig = {
                height: 320,
                toolbar: defaultToolbar,
                filebrowserUploadUrl: @json(route('admin.ckeditor.upload', ['_token' => csrf_token()])),
                filebrowserUploadMethod: 'form',
                removePlugins: 'easyimage,cloudservices',
                on: {
                    instanceReady: function(evt) {
                        window.styleCkEditorBody(evt.editor);
                    }
                }
            };

            return $.extend(true, {}, baseConfig, options || {});
        };

        (function () {
            const modal = document.getElementById('adminCommandPalette');
            const openButton = document.getElementById('adminSearchOpen');
            const input = document.getElementById('adminCommandInput');
            const results = document.getElementById('adminCommandResults');
            const quickActions = document.getElementById('adminQuickActions');
            const quickActionsToggle = document.getElementById('adminQuickActionsToggle');
            let debounceTimer = null;

            function openCommandPalette() {
                if (!modal) return;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                setTimeout(() => input && input.focus(), 20);
            }

            function closeCommandPalette() {
                if (!modal) return;
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            }

            function renderResults(items) {
                if (!results) return;

                if (!items.length) {
                    results.innerHTML = '<div class="admin-command__empty">No results matched your search.</div>';
                    return;
                }

                let currentGroup = null;
                results.innerHTML = items.map(function (item) {
                    let groupHtml = '';

                    if (currentGroup !== item.group) {
                        currentGroup = item.group;
                        groupHtml = '<div class="admin-command__group">' + currentGroup + '</div>';
                    }

                    return groupHtml +
                        '<a class="admin-command__item" href="' + item.url + '">' +
                            '<span class="admin-command__icon"><i class="fas ' + item.icon + '"></i></span>' +
                            '<span>' +
                                '<span class="admin-command__title">' + item.title + '</span>' +
                                '<span class="admin-command__meta">' + (item.meta || '') + '</span>' +
                            '</span>' +
                        '</a>';
                }).join('');
            }

            async function searchCms(query) {
                if (!query.trim()) {
                    results.innerHTML = '<div class="admin-command__empty">Start typing to search across the CMS.</div>';
                    return;
                }

                results.innerHTML = '<div class="admin-command__empty">Searching the CMS...</div>';

                const response = await fetch('{{ route('admin.search') }}?q=' + encodeURIComponent(query), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const payload = await response.json();
                renderResults(payload.results || []);
            }

            openButton && openButton.addEventListener('click', openCommandPalette);

            document.addEventListener('click', function (event) {
                if (event.target.matches('[data-command-close]')) {
                    closeCommandPalette();
                }

                if (quickActions && !quickActions.contains(event.target)) {
                    quickActions.classList.remove('is-open');
                }
            });

            quickActionsToggle && quickActionsToggle.addEventListener('click', function () {
                quickActions.classList.toggle('is-open');
            });

            input && input.addEventListener('input', function (event) {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    searchCms(event.target.value);
                }, 180);
            });

            document.addEventListener('keydown', function (event) {
                const isCommandK = (event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k';

                if (isCommandK) {
                    event.preventDefault();
                    openCommandPalette();
                }

                if (event.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                    closeCommandPalette();
                }
            });
        })();

        (function () {
            function toLabel(text) {
                return (text || '')
                    .replace(/[_-]+/g, ' ')
                    .replace(/\s+/g, ' ')
                    .trim()
                    .replace(/\b\w/g, function (char) { return char.toUpperCase(); });
            }

            function resolveLabel(control) {
                if (control.dataset.label) {
                    return control.dataset.label;
                }

                if (control.getAttribute('placeholder')) {
                    return toLabel(control.getAttribute('placeholder'));
                }

                if (control.name) {
                    return toLabel(control.name.replace(/\[\]$/, ''));
                }

                if (control.id) {
                    return toLabel(control.id);
                }

                if (control.tagName === 'SELECT' && control.options.length) {
                    const firstOption = control.options[0].textContent.trim();
                    if (firstOption && !/^select\b/i.test(firstOption)) {
                        return toLabel(firstOption);
                    }
                }

                return '';
            }

            function buildAutoLabels() {
                document.querySelectorAll('.white_card_body form').forEach(function (form) {
                    form.querySelectorAll('input, select, textarea').forEach(function (control) {
                        const type = (control.type || '').toLowerCase();

                        if (
                            !control.name ||
                            control.closest('.cke') ||
                            control.closest('.dataTables_wrapper') ||
                            ['hidden', 'submit', 'button', 'checkbox', 'radio'].includes(type)
                        ) {
                            return;
                        }

                        const wrapper = control.closest('.form-group, .input-effect, .floating, .col-md-12, .col-lg-12, .col-sm-12, .col-12, .col-md-6, .col-lg-6, .col-sm-6') || control.parentElement;
                        const existingLabel = wrapper ? wrapper.querySelector('label:not(.custom-control-label):not(.field-label-auto)') : null;

                        if (!wrapper) {
                            return;
                        }

                        const labelText = resolveLabel(control);

                        if (!labelText) {
                            return;
                        }

                        if (existingLabel) {
                            if (!existingLabel.textContent.trim()) {
                                existingLabel.textContent = existingLabel.dataset.content || labelText;
                            }

                            return;
                        }

                        const label = document.createElement('label');
                        label.className = 'field-label-auto';
                        label.setAttribute('for', control.id || '');
                        label.textContent = labelText;
                        wrapper.insertBefore(label, control);
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', buildAutoLabels);
            } else {
                buildAutoLabels();
            }
        })();
    </script>

    @if(session('success'))
    <script>
        Swal.fire(
            'Success!',
            '{{session('success')}}',
            'success'
        )
    </script>
    @endif

    @stack('bottom_script')
</body>

</html>
