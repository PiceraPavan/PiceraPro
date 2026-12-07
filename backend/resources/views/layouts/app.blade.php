<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Icons (Font Awesome CDN) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ================== GLOBAL RESET ================== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f9;
            color: #333;
            font-size: 14px;
            line-height: 1.5;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* ================== LAYOUT GRID ================== */
        .app-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .app-body {
            display: flex;
            flex: 1;
        }

        /* ================== SIDEBAR ================== */
        .sidebar {
            width: 250px;
            background: #1e293b;
            color: #cbd5e1;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: width .25s ease;
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 18px 20px;
            border-bottom: 1px solid #334155;
            color: #fff;
            font-weight: 700;
            font-size: 18px;
            white-space: nowrap;
            overflow: hidden;
        }

        .sidebar-brand i {
            font-size: 20px;
            color: #38bdf8;
        }

        .sidebar.collapsed .sidebar-brand span {
            display: none;
        }

        .sidebar-menu {
            list-style: none;
            padding: 12px 0;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #cbd5e1;
            font-size: 14px;
            transition: background .2s, color .2s;
            white-space: nowrap;
        }

        .sidebar-menu li a i {
            width: 20px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: #334155;
            color: #fff;
            border-left: 3px solid #38bdf8;
        }

        .sidebar.collapsed .sidebar-menu li a span {
            display: none;
        }

        .sidebar.collapsed .sidebar-menu li a {
            justify-content: center;
            padding: 12px 0;
        }

        .sidebar-section {
            padding: 14px 20px 6px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            font-weight: 600;
        }

        .sidebar.collapsed .sidebar-section {
            display: none;
        }

        /* ================== MAIN CONTENT ================== */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .content-body {
            padding: 24px;
            flex: 1;
        }

        /* ================== HEADER ================== */
        .app-header {
            height: 64px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .menu-toggle {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #475569;
            padding: 8px;
            border-radius: 6px;
        }

        .menu-toggle:hover {
            background: #f1f5f9;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: #f1f5f9;
            border-radius: 8px;
            padding: 8px 12px;
            width: 280px;
        }

        .search-box i {
            color: #94a3b8;
            margin-right: 8px;
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 14px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .header-icon {
            position: relative;
            font-size: 17px;
            color: #475569;
            cursor: pointer;
            padding: 8px;
            border-radius: 6px;
        }

        .header-icon:hover {
            background: #f1f5f9;
        }

        .badge-dot {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 8px;
            height: 8px;
            background: #ef4444;
            border-radius: 50%;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 8px;
        }

        .user-menu:hover {
            background: #f1f5f9;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5e7eb;
        }

        .user-info {
            line-height: 1.2;
        }

        .user-info .name {
            font-weight: 600;
            font-size: 13px;
            color: #1e293b;
        }

        .user-info .role {
            font-size: 11px;
            color: #64748b;
        }

        /* ================== FOOTER ================== */
        .app-footer {
            background: #fff;
            border-top: 1px solid #e5e7eb;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #64748b;
        }

        .app-footer a {
            color: #38bdf8;
        }

        .app-footer a:hover {
            text-decoration: underline;
        }

        /* ================== CARD / FORM UI ================== */
        .card {
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
        }

        .card-header {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        h1,
        h2,
        h3 {
            color: #1e293b;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 13px;
            color: #334155;
        }

        input[type=text],
        input[type=email],
        input[type=password],
        input[type=date],
        input[type=file],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            background: #fff;
            transition: border-color .2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, .15);
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #0ea5e9;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background .2s;
        }

        .btn:hover {
            background: #0284c7;
        }

        .btn-danger {
            background: #ef4444;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .error-text {
            color: #ef4444;
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }

        .is-invalid {
            border-color: #ef4444 !important;
        }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-row input {
            width: auto;
        }

        .link {
            color: #0ea5e9;
        }

        .link:hover {
            text-decoration: underline;
        }

        .mt-2 {
            margin-top: 12px;
        }

        .text-center {
            text-align: center;
        }

        .row {
            display: flex;
            gap: 12px;
        }

        .row .form-group {
            flex: 1;
        }

        img.avatar-lg {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5e7eb;
        }

        /* ================== RESPONSIVE ================== */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -260px;
                height: 100vh;
                z-index: 999;
            }

            .sidebar.mobile-open {
                left: 0;
            }

            .search-box {
                display: none;
            }

            .user-info {
                display: none;
            }

            .app-footer {
                flex-direction: column;
                gap: 6px;
                text-align: center;
            }
        }
    </style>
    <style>
        :root {
            --brand: #ed1943;
            --brand-dark: #d9143a;
            --ink: #25232a;
            --muted: #77747c;
            --surface: #fff;
            --page: #faf8f8;
            --line: #eee8e9;
        }

        .site-header {
            position: relative;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 78px;
            padding: 0 clamp(20px, 5vw, 72px);
            background: var(--surface);
            border-bottom: 1px solid var(--line);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
            font-size: 21px;
            font-weight: 800;
            letter-spacing: .045em;
        }

        .brand-mark {
            display: grid;
            width: 35px;
            height: 35px;
            place-items: center;
            border-radius: 11px;
            background: var(--brand);
            color: #fff;
            font-size: 17px;
        }

        .brand span span {
            color: var(--brand);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: clamp(18px, 3vw, 38px);
        }

        .header-link,
        .dropdown-trigger {
            border: 0;
            background: transparent;
            color: #454149;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .header-link:hover,
        .dropdown-trigger:hover {
            color: var(--brand);
        }

        .dropdown {
            position: relative;
        }

        .dropdown-trigger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
        }

        .profile-trigger {
            display: grid;
            width: 42px;
            height: 42px;
            place-items: center;
            overflow: hidden;
            border: 2px solid #f3d9de;
            border-radius: 50%;
            background: #fff1f3;
            color: var(--brand);
            font-size: 17px;
        }

        .profile-trigger img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 4px);
            right: 0;
            display: none;
            min-width: 190px;
            padding: 8px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--surface);
            box-shadow: 0 14px 35px rgba(37, 35, 42, .12);
        }

        .dropdown:hover .dropdown-menu,
        .dropdown:focus-within .dropdown-menu {
            display: block;
        }

        .dropdown-menu a,
        .dropdown-menu button {
            display: block;
            width: 100%;
            padding: 10px 12px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #454149;
            font: inherit;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background: #fff1f3;
            color: var(--brand);
        }

        .language-menu {
            right: -24px;
            display: none;
            grid-template-columns: repeat(2, minmax(110px, 1fr));
            width: 270px;
            max-height: 300px;
            overflow-y: auto;
        }

        .language-dropdown:hover .language-menu,
        .language-dropdown:focus-within .language-menu {
            display: grid;
        }

        .logout-form {
            margin: 0;
            border-top: 1px solid var(--line);
        }

        .logout-form button {
            color: var(--brand);
        }

        @media (max-width: 700px) {
            .site-header {
                min-height: 68px;
                padding: 0 18px;
            }

            .brand {
                font-size: 18px;
            }

            .header-actions {
                gap: 15px;
            }

            .header-link {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="{{ request()->routeIs('dashboard') ? 'dashboard-page' : '' }}">

    <div class="app-wrapper">
        @include('layouts.partials.header')

        <div class="app-body">


            <div class="main-content">
                <div class="content-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    {{-- @if($errors->any() && !$errors->has('login'))
                    <div class="alert alert-danger">
                        <strong>Please fix the following:</strong>
                        <ul style="margin:8px 0 0 18px;">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif --}}

                    @yield('content')
                </div>

                @include('layouts.partials.footer')
            </div>
        </div>
    </div>

    {{-- Sidebar toggle script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');

            if (toggle && sidebar) {
                toggle.addEventListener('click', function () {
                    if (window.innerWidth <= 768) {
                        sidebar.classList.toggle('mobile-open');
                    } else {
                        sidebar.classList.toggle('collapsed');
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>