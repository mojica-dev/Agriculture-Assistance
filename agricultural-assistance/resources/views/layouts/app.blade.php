<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', __('messages.brand'))</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7f4;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Top Navigation */

        .navbar {
            background-color: #245c36;
            min-height: 72px;
        }

        .app-header {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .app-header-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ffffff;
            font-weight: 700;
            text-decoration: none;
            min-width: 0;
        }

        .app-header-brand:hover {
            color: #ffffff;
        }

        .app-header-seal {
            width: 44px;
            height: 44px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 50%;
            padding: 2px;
            flex-shrink: 0;
        }

        .app-header-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .app-header-brand-title {
            font-size: 0.98rem;
        }

        .app-header-brand-subtitle {
            margin-top: 3px;
            font-size: 0.55rem;
            font-weight: 400;
            opacity: 0.82;
        }

        .app-header-actions {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-left: auto;
        }

        .header-icon-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border: 1px solid rgba(255,255,255,0.28);
            border-radius: 8px;
            color: #ffffff;
            text-decoration: none;
        }

        .header-icon-button:hover {
            background-color: rgba(255,255,255,0.12);
            color: #ffffff;
        }

        .header-language-select {
            min-width: 105px;
        }

        .header-language-switcher {
            display: inline-flex;
            align-items: center;
            height: 36px;
            padding: 3px;
            border: 1px solid rgba(255,255,255,0.48);
            border-radius: 7px;
            background: rgba(255,255,255,0.08);
        }

        .header-language-switcher form {
            height: 28px;
            margin: 0;
        }

        .header-language-option {
            height: 28px;
            min-width: 38px;
            border: 0;
            border-radius: 5px;
            background: transparent;
            color: rgba(255,255,255,0.82);
            font-size: 0.78rem;
            font-weight: 700;
            line-height: 28px;
            text-align: center;
        }

        .header-language-option.active {
            background: #ffffff;
            color: #245c36;
            box-shadow: 0 1px 4px rgba(0,0,0,0.12);
        }

        .profile-header-button {
            height: 42px;
            border: 0;
            background: transparent;
            color: #ffffff;
            font-weight: 700;
            padding: 4px 8px;
        }

        .profile-header-button:hover,
        .profile-header-button:focus,
        .profile-header-button.show {
            background: rgba(255,255,255,0.12);
            color: #ffffff;
            box-shadow: none;
        }

        .profile-header-button::after {
            margin-left: 7px;
        }

        .profile-dropdown {
            min-width: 210px;
            border: 1px solid #dfe6df;
            border-radius: 8px;
            padding: 6px 0;
            box-shadow: 0 10px 28px rgba(36,92,54,0.16);
        }

        .profile-dropdown .dropdown-item {
            padding: 9px 14px;
            color: #3d5042;
        }

        .profile-dropdown .dropdown-item:hover,
        .profile-dropdown .dropdown-item:focus {
            background-color: #edf4ee;
            color: #245c36;
        }

        .profile-dropdown .dropdown-item.text-danger {
            color: #dc3545 !important;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            white-space: normal;
        }

        .navbar-brand:hover {
            color: white;
        }

        .navbar-brand img {
            width: 58px;
            height: 58px;
            object-fit: contain;
            background-color: white;
            border-radius: 50%;
            padding: 3px;
            flex-shrink: 0;
        }

        .navbar-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }

        .navbar-brand-title {
            font-size: 1.1rem;
            font-weight: bold;
        }

        .navbar-brand-subtitle {
            font-size: 0.62rem;
            font-weight: normal;
            white-space: nowrap;
            letter-spacing: -0.2px;
        }

        .navbar-brand,
        .navbar .nav-link {
            color: white;
        }

        .navbar .nav-link:hover {
            color: #d5ead9;
        }

        /* Main Content */

        .main-content {
            min-height: 75vh;
            padding-top: 35px;
            padding-bottom: 35px;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .btn-success {
            background-color: #287342;
            border-color: #287342;
        }

        .btn-success:hover {
            background-color: #1d572f;
        }

        .form-control,
        .form-select {
            border-color: #d9e2da;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #70a380;
            box-shadow: 0 0 0 0.2rem rgba(36,92,54,0.12);
        }

        .form-label {
            color: #405044;
            font-weight: 600;
        }

        .btn {
            border-radius: 8px;
        }

        .back-to-dashboard {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 7px 13px;
            border: 1px solid #9db4a4;
            background: #ffffff;
            color: #6b7b70;
            box-shadow: 0 1px 2px rgba(36,92,54,0.04);
            text-decoration: none;
        }

        .back-to-dashboard:hover,
        .back-to-dashboard:focus {
            border-color: #245c36;
            background: #f4f8f5;
            color: #245c36;
        }

        .standard-view-button {
            min-height: 34px;
            border: 1px solid #24824a;
            background: #ffffff;
            color: #24824a;
            border-radius: 7px;
            font-weight: 600;
            padding: 5px 11px;
            box-shadow: 0 1px 2px rgba(36,92,54,0.08);
        }

        .standard-view-button:hover,
        .standard-view-button:focus {
            border-color: #1d6a3b;
            background: #edf6f0;
            color: #1d6a3b;
        }

        .standard-edit-button {
            min-height: 34px;
            border: 1px solid #f0bd28;
            background: #ffc107;
            color: #212529;
            border-radius: 7px;
            font-weight: 600;
            padding: 5px 11px;
            box-shadow: 0 1px 2px rgba(120,86,0,0.08);
        }

        .standard-edit-button:hover,
        .standard-edit-button:focus {
            border-color: #d89a00;
            background: #f3b600;
            color: #212529;
        }

        .standard-danger-button {
            min-height: 34px;
            border: 1px solid #dc3545;
            background: #dc3545;
            color: #ffffff;
            border-radius: 7px;
            font-weight: 600;
            padding: 5px 11px;
            box-shadow: 0 1px 2px rgba(120,29,38,0.10);
        }

        .standard-danger-button:hover,
        .standard-danger-button:focus {
            border-color: #b02a37;
            background: #b02a37;
            color: #ffffff;
        }

        .modal-content {
            border-radius: 12px;
        }

        .modal .modal-header {
            background: #287342 !important;
            background-color: #287342 !important;
            color: #ffffff !important;
            border-bottom: 0;
        }

        .modal .modal-header .modal-title {
            color: #ffffff !important;
            font-weight: 700;
        }

        .modal .modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.9;
        }

        .table {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }

        .table > :not(caption) > * > * {
            padding: 0.78rem 0.75rem;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #f8faf8;
            color: #405044;
            font-size: 0.82rem;
            font-weight: 700;
            border-bottom: 1px solid #dfe6df;
        }

        .table tbody tr {
            border-color: #edf1ed;
        }

        .pagination {
            gap: 4px;
        }

        .page-link {
            border-radius: 7px !important;
            color: #245c36;
        }

        .page-item.active .page-link {
            background-color: #245c36;
            border-color: #245c36;
        }

        /* Authenticated Dashboard Layout */

        .authenticated-layout {
            display: flex;
            min-height: calc(100vh - 80px);
            width: 100%;
        }

        .public-layout {
            display: flex;
            min-height: calc(100vh - 72px);
            width: 100%;
        }

        .app-sidebar {
            width: 265px;
            min-width: 265px;
            background-color: #ffffff;
            border-right: 1px solid #e4e9e4;
            transition: width 0.25s ease, min-width 0.25s ease;
            z-index: 1020;
        }

        .sidebar-inner {
            position: sticky;
            top: 0;
            height: calc(100vh - 80px);
            overflow-y: auto;
            padding: 20px 12px;
        }

        .sidebar-heading {
            padding: 8px 12px;
            margin-top: 12px;
            margin-bottom: 5px;
            color: #89958b;
            font-size: 0.70rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 13px;
            margin-bottom: 4px;
            border-radius: 8px;
            color: #465348;
            text-decoration: none;
            font-size: 0.91rem;
            transition: background-color 0.2s, color 0.2s;
        }

        .sidebar-link i {
            width: 20px;
            min-width: 20px;
            font-size: 1.05rem;
            text-align: center;
        }

        .sidebar-link:hover {
            background-color: #edf4ee;
            color: #245c36;
        }

        .sidebar-link.active {
            background-color: #e4f1e7;
            color: #245c36;
            font-weight: bold;
        }

        .sidebar-divider {
            border-top: 1px solid #edf0ed;
            margin: 14px 8px;
        }

        .sidebar-toggle {
            border: 1px solid #dce5dc;
            background-color: #ffffff;
            color: #47634c;
            border-radius: 7px;
            padding: 6px 10px;
        }

        .sidebar-toggle:hover {
            background-color: #edf4ee;
        }

        .sidebar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 10px 12px;
            border-bottom: 1px solid #edf0ed;
        }

        .sidebar-title {
            font-size: 0.9rem;
            font-weight: bold;
            color: #245c36;
        }

        .main-panel {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .dashboard-content {
            flex: 1;
            width: 100%;
            min-width: 0;
            padding: 30px 28px;
        }

        .dashboard-mobile-toggle {
            display: none;
            margin-bottom: 18px;
        }

        /* Collapsed Sidebar */

        body.sidebar-collapsed .app-sidebar {
            width: 78px;
            min-width: 78px;
        }

        body.sidebar-collapsed .sidebar-title,
        body.sidebar-collapsed .sidebar-heading,
        body.sidebar-collapsed .sidebar-label {
            display: none;
        }

        body.sidebar-collapsed .sidebar-top {
            justify-content: center;
        }

        body.sidebar-collapsed .sidebar-link {
            justify-content: center;
            padding: 12px 8px;
        }

        body.sidebar-collapsed .sidebar-link i {
            font-size: 1.2rem;
        }

        body.sidebar-collapsed .sidebar-divider {
            margin: 12px 5px;
        }

        /* Mobile Sidebar */

        .sidebar-backdrop {
            display: none;
        }

        @media (max-width: 991.98px) {
            .app-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: 270px;
                min-width: 270px;
                height: 100vh;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                box-shadow: 3px 0 15px rgba(0,0,0,0.10);
            }

            .sidebar-inner {
                height: 100vh;
            }

            body.sidebar-open .app-sidebar {
                transform: translateX(0);
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background-color: rgba(0,0,0,0.35);
                z-index: 1010;
            }

            body.sidebar-open .sidebar-backdrop {
                display: block;
            }

            .dashboard-mobile-toggle {
                display: inline-flex;
            }

            body.sidebar-collapsed .app-sidebar {
                width: 270px;
                min-width: 270px;
            }

            body.sidebar-collapsed .sidebar-title,
            body.sidebar-collapsed .sidebar-heading,
            body.sidebar-collapsed .sidebar-label {
                display: block;
            }

            body.sidebar-collapsed .sidebar-link {
                justify-content: flex-start;
                padding: 11px 13px;
            }
        }

        @media (max-width: 575.98px) {
            .dashboard-content {
                padding: 20px 14px;
            }

            .app-header-seal {
                width: 38px;
                height: 38px;
            }

            .app-header-brand-subtitle {
                display: none;
            }

            .app-header-brand-title {
                font-size: 0.82rem;
            }

            .navbar-brand img {
                width: 45px;
                height: 45px;
            }

            .navbar-brand-title {
                font-size: 0.95rem;
            }

            .navbar-brand-subtitle {
                font-size: 0.52rem;
                white-space: normal;
            }
        }

        /* Footer */

        footer {
            background-color: #e9eee8;
            padding: 18px;
            text-align: center;
            color: #555;
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $userRole = Auth::check() ? Auth::user()->role : null;

    $showSidebar = Auth::check();

    $dashboardRoute = match ($userRole) {
        'administrator' => 'admin.dashboard',
        'chief' => 'chief.dashboard',
        'staff' => 'staff.dashboard',
        'farmer' => 'farmer.dashboard',
        default => 'dashboard',
    };
    $routePrefix = $userRole === 'administrator' ? 'admin' : $userRole;
@endphp

<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid px-3 px-lg-4">
        <div class="app-header">
            <button type="button"
                    class="btn btn-outline-light"
                    id="mobileSidebarButton"
                    aria-expanded="true"
                    aria-controls="appSidebar"
                    aria-label="Open sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>

            @auth
                <a class="app-header-brand" href="{{ route($dashboardRoute) }}">
                    <img src="{{ asset('images/lipa-city-seal.png') }}"
                         alt="Lipa City Official Seal"
                         class="app-header-seal">
                    <span class="app-header-brand-text">
                        <span class="app-header-brand-title">Lipa City Agriculture Office</span>
                        <span class="app-header-brand-subtitle">
                            Agricultural Assistance Request and Distribution Management System
                        </span>
                    </span>
                </a>
            @else
                <a class="app-header-brand d-none d-md-flex" href="{{ route('home') }}">
                    <img src="{{ asset('images/lipa-city-seal.png') }}"
                         alt="Lipa City Official Seal"
                         class="app-header-seal">
                    <span class="app-header-brand-text">
                        <span class="app-header-brand-title">Lipa City Agriculture Office</span>
                        <span class="app-header-brand-subtitle">
                            Agricultural Assistance Request and Distribution Management System
                        </span>
                    </span>
                </a>
            @endauth

            <div class="app-header-actions">
                @auth
                    @if (Auth::user()->role === 'farmer')
                        <div class="header-language-switcher" aria-label="Select Language">
                            <form method="POST" action="{{ route('language.switch') }}">
                                @csrf
                                <input type="hidden" name="locale" value="en">
                                <button type="submit"
                                        class="header-language-option {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                    EN
                                </button>
                            </form>
                            <form method="POST" action="{{ route('language.switch') }}">
                                @csrf
                                <input type="hidden" name="locale" value="fil">
                                <button type="submit"
                                        class="header-language-option {{ app()->getLocale() === 'fil' ? 'active' : '' }}">
                                    FIL
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="dropdown">
                        <button class="btn profile-header-button dropdown-toggle d-flex align-items-center"
                                type="button"
                                id="accountDropdown"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            @if (Auth::user()->profile_photo_path)
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}"
                                     alt="Profile"
                                     class="rounded-circle me-2"
                                     style="width:28px;height:28px;object-fit:cover;">
                            @else
                                <i class="bi bi-person-circle me-2 fs-5"></i>
                            @endif
                            <span class="d-none d-sm-inline">
                                {{ Auth::user()->name }}
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end profile-dropdown" aria-labelledby="accountDropdown">
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#myProfileModal">
                                    <i class="bi bi-person me-2"></i>{{ __('messages.my_profile') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                    <i class="bi bi-shield-lock me-2"></i>{{ __('messages.change_password') }}
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="dropdown-item text-danger"
                                            data-confirm="Are you sure you want to log out?"
                                            data-confirm-button="Yes, Log Out"
                                            data-confirm-button-class="btn-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>{{ __('messages.logout') }}
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <div class="header-language-switcher" aria-label="Select Language">
                        <form method="POST" action="{{ route('language.switch') }}">
                            @csrf
                            <input type="hidden" name="locale" value="en">
                            <button type="submit"
                                    class="header-language-option {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                EN
                            </button>
                        </form>
                        <form method="POST" action="{{ route('language.switch') }}">
                            @csrf
                            <input type="hidden" name="locale" value="fil">
                            <button type="submit"
                                    class="header-language-option {{ app()->getLocale() === 'fil' ? 'active' : '' }}">
                                FIL
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

@if ($showSidebar)

    <div class="authenticated-layout">

        <!-- Role-Based Sidebar -->
        <aside class="app-sidebar" id="appSidebar">

            <div class="sidebar-inner">

                <div class="sidebar-top">
                    <a class="d-flex align-items-center gap-2 text-decoration-none"
                       href="{{ route($dashboardRoute) }}">
                        <img src="{{ asset('images/lipa-city-seal.png') }}"
                             alt="Lipa City Official Seal"
                             style="width:38px;height:38px;object-fit:contain;background:white;border-radius:50%;">
                        <span class="sidebar-title">
                            @switch($userRole)
                                @case('administrator')
                                    {{ __('messages.administrator_navigation') }}
                                    @break
                                @case('chief')
                                    {{ __('messages.chief_navigation') }}
                                    @break
                                @case('staff')
                                    {{ __('messages.staff_navigation') }}
                                    @break
                                @default
                                    {{ __('messages.farmer_portal') }}
                            @endswitch
                        </span>
                    </a>

                </div>

                <nav class="mt-3">

                    <!-- Dashboard -->
                    <div class="sidebar-heading">{{ __('messages.overview') }}</div>

                    <a href="{{ route($dashboardRoute) }}"
                       class="sidebar-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span class="sidebar-label">{{ __('messages.dashboard') }}</span>
                    </a>

                    @if ($userRole === 'administrator' || $userRole === 'chief' || $userRole === 'staff')

                        <!-- Beneficiaries -->
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">Beneficiaries</div>

                        <a href="{{ route($routePrefix . '.farmers.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.farmers.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span class="sidebar-label">Farmer Management</span>
                        </a>

                        <!-- Assistance -->
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">Assistance</div>

                        <a href="{{ route($routePrefix . '.programs.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.programs.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-text"></i>
                            <span class="sidebar-label">Agricultural Programs</span>
                        </a>

                        <a href="{{ route($routePrefix . '.assistance-requests.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.assistance-requests.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span class="sidebar-label">Assistance Requests</span>
                        </a>

                        <!-- Agricultural Services -->
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">Agricultural Services</div>

                        <a href="{{ route($routePrefix . '.services.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.services.*') ? 'active' : '' }}">
                            <i class="bi bi-gear"></i>
                            <span class="sidebar-label">Services</span>
                        </a>

                        <a href="{{ route($routePrefix . '.service-requests.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.service-requests.*') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check"></i>
                            <span class="sidebar-label">Service Requests</span>
                        </a>

                        <!-- Inventory -->
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">Inventory</div>

                        <a href="{{ route($routePrefix . '.categories.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.categories.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span class="sidebar-label">Item Categories</span>
                        </a>

                        <a href="{{ route($routePrefix . '.items.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.items.*') ? 'active' : '' }}">
                            <i class="bi bi-box-seam"></i>
                            <span class="sidebar-label">Inventory Items</span>
                        </a>

                        <a href="{{ route($routePrefix . '.stock-transactions.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.stock-transactions.*') ? 'active' : '' }}">
                            <i class="bi bi-arrow-left-right"></i>
                            <span class="sidebar-label">Stock Transactions</span>
                        </a>

                        <!-- Distribution -->
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">Distribution</div>

                        <a href="{{ route($routePrefix . '.distributions.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.distributions.*') ? 'active' : '' }}">
                            <i class="bi bi-truck"></i>
                            <span class="sidebar-label">Distribution Management</span>
                        </a>

                        <!-- Communication -->
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">Communication</div>

                        <a href="{{ route($routePrefix . '.announcements.index') }}"
                           class="sidebar-link {{ request()->routeIs($routePrefix . '.announcements.*') ? 'active' : '' }}">
                            <i class="bi bi-megaphone"></i>
                            <span class="sidebar-label">Announcements</span>
                        </a>

                        <a href="{{ route($routePrefix . '.reports.index') }}"
                        class="sidebar-link {{ request()->routeIs($routePrefix . '.reports.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span class="sidebar-label">Reports</span>
                        </a>

                    @endif

                    @if ($userRole === 'administrator')

                        <!-- Administration -->
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">Administration</div>

                        <a href="{{ route('admin.users.index') }}"
                           class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="bi bi-person-gear"></i>
                            <span class="sidebar-label">User Management</span>
                        </a>

                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="sidebar-link {{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                            <i class="bi bi-clock-history"></i>
                            <span class="sidebar-label">Activity Logs</span>
                        </a>

                    @endif

                    @if ($userRole === 'farmer')

                        <!-- Farmer Navigation -->
                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">{{ __('messages.my_assistance') }}</div>

                        <a href="{{ route('farmer.assistance-requests.create') }}"
                           class="sidebar-link {{ request()->routeIs('farmer.assistance-requests.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle"></i>
                            <span class="sidebar-label">{{ __('messages.submit_assistance_request') }}</span>
                        </a>

                        <a href="{{ route('farmer.assistance-requests.index') }}"
                           class="sidebar-link {{ request()->routeIs('farmer.assistance-requests.index', 'farmer.assistance-requests.show') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span class="sidebar-label">{{ __('messages.my_assistance_requests') }}</span>
                        </a>

                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">{{ __('messages.available_services') }}</div>

                        <a href="{{ route('services.public') }}"
                           class="sidebar-link {{ request()->routeIs('services.public') ? 'active' : '' }}">
                            <i class="bi bi-gear"></i>
                            <span class="sidebar-label">{{ __('messages.browse_services') }}</span>
                        </a>

                        <a href="{{ route('farmer.service-requests.create') }}"
                           class="sidebar-link {{ request()->routeIs('farmer.service-requests.create') ? 'active' : '' }}">
                            <i class="bi bi-plus-circle"></i>
                            <span class="sidebar-label">{{ __('messages.submit_service_request') }}</span>
                        </a>

                        <a href="{{ route('farmer.service-requests.index') }}"
                           class="sidebar-link {{ request()->routeIs('farmer.service-requests.index', 'farmer.service-requests.show') ? 'active' : '' }}">
                            <i class="bi bi-clipboard-check"></i>
                            <span class="sidebar-label">{{ __('messages.my_service_requests') }}</span>
                        </a>

                        <div class="sidebar-divider"></div>
                        <div class="sidebar-heading">{{ __('messages.account') }}</div>

                        <a href="{{ route('farmer.notifications.index') }}"
                        class="sidebar-link {{ request()->routeIs('farmer.notifications.*') ? 'active' : '' }}">
                            <i class="bi bi-bell"></i>
                            <span class="sidebar-label">{{ __('messages.notifications') }}</span>

                            @php
                                $unreadNotificationsCount = Auth::user()->unreadNotifications()->count();
                            @endphp

                            @if ($unreadNotificationsCount > 0)
                                <span class="badge bg-danger ms-auto">
                                    {{ $unreadNotificationsCount }}
                                </span>
                            @endif
                        </a>

                    @endif

                </nav>
            </div>
        </aside>

        <!-- Mobile Sidebar Backdrop -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Main Dashboard Panel -->
        <div class="main-panel">

            <main class="dashboard-content">
                @foreach (['success', 'error', 'warning', 'info'] as $type)
                    @if (session($type))
                        @php
                            $alertStyles = [
                                'success' => [
                                    'class' => 'success',
                                    'icon' => 'check-circle-fill',
                                ],
                                'error' => [
                                    'class' => 'danger',
                                    'icon' => 'exclamation-circle-fill',
                                ],
                                'warning' => [
                                    'class' => 'warning',
                                    'icon' => 'exclamation-triangle-fill',
                                ],
                                'info' => [
                                    'class' => 'info',
                                    'icon' => 'info-circle-fill',
                                ],
                            ];

                            $alert = $alertStyles[$type];
                        @endphp

                        <div class="alert alert-{{ $alert['class'] }} alert-dismissible fade show shadow-sm"
                            role="alert">
                            <i class="bi bi-{{ $alert['icon'] }} me-2"></i>
                            {{ session($type) }}

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                        </div>
                    @endif
                @endforeach

                @yield('content')

            </main>

            <footer>
                <div class="container">
                    Lipa City Agriculture Office
                    <br>
                    <small>{{ __('messages.home_subtitle') }}</small>
                </div>
            </footer>

        </div>
    </div>

@else

    <!-- Public and Guest Page Layout -->
    <div class="public-layout">
        <aside class="app-sidebar" id="appSidebar">
            <div class="sidebar-inner">
                <div class="sidebar-top">
                    <a class="d-flex align-items-center gap-2 text-decoration-none"
                       href="{{ route('home') }}">
                        <img src="{{ asset('images/lipa-city-seal.png') }}"
                             alt="Lipa City Official Seal"
                             style="width:58px;height:58px;object-fit:contain;background:white;border-radius:50%;">
                        <span class="sidebar-title">Lipa City Agriculture Office</span>
                    </a>
                </div>

                <nav class="mt-3">
                    <div class="sidebar-heading">{{ __('messages.public_navigation') }}</div>
                    <a href="{{ route('home') }}"
                       class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="bi bi-house"></i>
                        <span class="sidebar-label">{{ __('messages.home') }}</span>
                    </a>
                    <a href="{{ route('programs.public') }}"
                       class="sidebar-link {{ request()->routeIs('programs.public') ? 'active' : '' }}">
                        <i class="bi bi-flower1"></i>
                        <span class="sidebar-label">{{ __('messages.programs') }}</span>
                    </a>
                    <a href="{{ route('services.public') }}"
                       class="sidebar-link {{ request()->routeIs('services.public') ? 'active' : '' }}">
                        <i class="bi bi-tools"></i>
                        <span class="sidebar-label">{{ __('messages.available_services') }}</span>
                    </a>
                    <a href="{{ route('announcements.public') }}"
                       class="sidebar-link {{ request()->routeIs('announcements.public') ? 'active' : '' }}">
                        <i class="bi bi-megaphone"></i>
                        <span class="sidebar-label">{{ __('messages.announcements') }}</span>
                    </a>
                    <a href="{{ route('about') }}"
                       class="sidebar-link {{ request()->routeIs('about') ? 'active' : '' }}">
                        <i class="bi bi-info-circle"></i>
                        <span class="sidebar-label">{{ app()->getLocale() === 'fil' ? 'Tungkol' : 'About' }}</span>
                    </a>

                    <div class="sidebar-divider"></div>
                    <a href="{{ route('login') }}"
                       class="sidebar-link {{ request()->routeIs('login') ? 'active' : '' }}">
                        <i class="bi bi-box-arrow-in-right"></i>
                        <span class="sidebar-label">{{ __('messages.login') }}</span>
                    </a>
                    <a href="{{ route('register') }}"
                       class="sidebar-link {{ request()->routeIs('register') ? 'active' : '' }}">
                        <i class="bi bi-person-plus"></i>
                        <span class="sidebar-label">{{ __('messages.farmer_registration') }}</span>
                    </a>
                </nav>
            </div>
        </aside>

        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <div class="main-panel">
            <main class="dashboard-content">
                @foreach (['success', 'error', 'warning', 'info'] as $type)
                    @if (session($type))
                        @php
                            $alertStyles = [
                                'success' => ['class' => 'success', 'icon' => 'check-circle-fill'],
                                'error' => ['class' => 'danger', 'icon' => 'exclamation-circle-fill'],
                                'warning' => ['class' => 'warning', 'icon' => 'exclamation-triangle-fill'],
                                'info' => ['class' => 'info', 'icon' => 'info-circle-fill'],
                            ];
                            $alert = $alertStyles[$type];
                        @endphp
                        <div class="alert alert-{{ $alert['class'] }} alert-dismissible fade show shadow-sm"
                             role="alert">
                            <i class="bi bi-{{ $alert['icon'] }} me-2"></i>
                            {{ session($type) }}
                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                        </div>
                    @endif
                @endforeach

                @yield('content')
            </main>

            <footer>
                <div class="container">
                    Lipa City Agriculture Office
                    <br>
                    <small>{{ __('messages.home_subtitle') }}</small>
                </div>
            </footer>
        </div>
    </div>

@endif


{{-- Announcement Popup After Successful Login --}}
@if(
    Auth::check() &&
    request()->session()->pull('show_login_announcements', false) &&
    (
        request()->routeIs('farmer.dashboard') ||
        request()->routeIs('staff.dashboard') ||
        request()->routeIs('chief.dashboard') ||
        request()->routeIs('admin.dashboard')
    )
)
    @include('announcements.partials.popup')
@endif

{{-- Account Modals --}}
@auth
    @include('profile.partials.my-profile-modal')
    @include('profile.partials.change-password-modal')
@endauth

{{-- Global Confirmation Modal --}}
<div class="modal fade"
     id="globalConfirmationModal"
     tabindex="-1"
     aria-labelledby="globalConfirmationModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header">
                <h5 class="modal-title" id="globalConfirmationModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>
                    Confirm Action
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p id="globalConfirmationMessage" class="mb-0">
                    Are you sure you want to proceed?
                </p>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button"
                        class="btn btn-danger"
                        id="globalConfirmationConfirmButton">
                    Confirm
                </button>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Global Bootstrap Confirmation Modal
        const confirmationModalElement = document.getElementById(
            'globalConfirmationModal'
        );

        const confirmationMessage = document.getElementById(
            'globalConfirmationMessage'
        );

        const confirmationButton = document.getElementById(
            'globalConfirmationConfirmButton'
        );


        let pendingForm = null;
        let pendingSubmitter = null;
        let pendingWarningMessage = null;
        let pendingWarningConfirmed = false;

        if (
            confirmationModalElement &&
            confirmationMessage &&
            confirmationButton
        ) {
            const confirmationModal = new bootstrap.Modal(
                confirmationModalElement
            );

            document.addEventListener('submit', function (event) {
                const form = event.target;
                const submitter = event.submitter;

                const confirmationSource =
                    submitter && submitter.hasAttribute('data-confirm')
                        ? submitter
                        : form;

                if (
                    !confirmationSource.hasAttribute('data-confirm') ||
                    form.dataset.confirmed === 'true'
                ) {
                    return;
                }

                event.preventDefault();

                pendingForm = form;
                pendingSubmitter = submitter;
                pendingWarningMessage =
                    confirmationSource.dataset.confirmWarningMessage || null;
                pendingWarningConfirmed = false;

                confirmationMessage.textContent =
                    confirmationSource.dataset.confirmMessage ||
                    'Are you sure you want to proceed?';

                confirmationButton.textContent =
                    confirmationSource.dataset.confirmButton || 'Confirm';

                confirmationButton.className =
                    'btn ' +
                    (confirmationSource.dataset.confirmButtonClass || 'btn-danger');

                confirmationModal.show();
            });

            confirmationButton.addEventListener('click', function () {
                if (!pendingForm) {
                    return;
                }

                // Show the additional warning before submitting.
                if (pendingWarningMessage && !pendingWarningConfirmed) {
                    pendingWarningConfirmed = true;

                    confirmationMessage.textContent = pendingWarningMessage;
                    confirmationButton.textContent = 'Yes, Approve Anyway';
                    confirmationButton.className = 'btn btn-warning';

                    return;
                }

                const formToSubmit = pendingForm;
                const submitter = pendingSubmitter;

                pendingForm = null;
                pendingSubmitter = null;
                pendingWarningMessage = null;
                pendingWarningConfirmed = false;

                formToSubmit.dataset.confirmed = 'true';

                confirmationModal.hide();

                if (submitter) {
                    formToSubmit.requestSubmit(submitter);
                } else {
                    formToSubmit.requestSubmit();
                }
            });

            confirmationModalElement.addEventListener('hidden.bs.modal', function () {
                pendingForm = null;
                pendingSubmitter = null;
                pendingWarningMessage = null;
                pendingWarningConfirmed = false;
            });
        }


        const mobileButton = document.getElementById('mobileSidebarButton');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (mobileButton) {
            mobileButton.setAttribute(
                'aria-expanded',
                (window.innerWidth > 991
                    ? !document.body.classList.contains('sidebar-collapsed')
                    : document.body.classList.contains('sidebar-open')
                ).toString()
            );
        }

        if (mobileButton) {
            mobileButton.addEventListener('click', function () {
                if (window.innerWidth > 991) {
                    document.body.classList.toggle('sidebar-collapsed');
                } else {
                    document.body.classList.toggle('sidebar-open');
                }

                mobileButton.setAttribute(
                    'aria-expanded',
                    window.innerWidth > 991
                        ? (!document.body.classList.contains('sidebar-collapsed')).toString()
                        : document.body.classList.contains('sidebar-open').toString()
                );
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', function () {
                document.body.classList.remove('sidebar-open');
                if (mobileButton) {
                    mobileButton.setAttribute('aria-expanded', 'false');
                }
            });
        }

        window.addEventListener('resize', function () {
            if (window.innerWidth > 991) {
                document.body.classList.remove('sidebar-open');
                if (mobileButton) {
                    mobileButton.setAttribute(
                        'aria-expanded',
                        (!document.body.classList.contains('sidebar-collapsed')).toString()
                    );
                }
            } else if (mobileButton) {
                mobileButton.setAttribute(
                    'aria-expanded',
                    document.body.classList.contains('sidebar-open').toString()
                );
            }
        });

    });
</script>

@stack('scripts')
@if (in_array(old('_modal'), ['my-profile', 'change-password'], true))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalId = @json(
                old('_modal') === 'change-password'
                    ? 'changePasswordModal'
                    : 'myProfileModal'
            );

            const modalElement = document.getElementById(modalId);

            if (modalElement && typeof bootstrap !== 'undefined') {
                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            }
        });
    </script>
@endif
<script>
document.addEventListener('DOMContentLoaded', function () {

    function addPasswordToggle(input) {

        if (input.dataset.passwordToggleInitialized === 'true') {
            return;
        }

        input.dataset.passwordToggleInitialized = 'true';

        const wrapper = document.createElement('div');
        wrapper.className = 'position-relative';

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        input.style.paddingRight = '45px';

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-secondary';
        toggle.style.zIndex = '5';
        toggle.style.padding = '8px 12px';
        toggle.setAttribute('aria-label', 'Show password');
        toggle.setAttribute('aria-pressed', 'false');
        toggle.innerHTML = '<i class="bi bi-eye-slash"></i>';

        wrapper.appendChild(toggle);

        toggle.addEventListener('click', function () {

            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            toggle.innerHTML = isPassword
                ? '<i class="bi bi-eye"></i>'
                : '<i class="bi bi-eye-slash"></i>';

            toggle.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

            toggle.setAttribute(
                'aria-pressed',
                isPassword ? 'true' : 'false'
            );

        });
    }

    document.querySelectorAll('input[type="password"]').forEach(function (input) {
        addPasswordToggle(input);
    });

});
</script>

</body>
</html>
