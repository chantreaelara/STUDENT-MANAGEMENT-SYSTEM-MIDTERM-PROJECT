<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        /* ── GLOBAL ── */
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f1eb;
            color: #2c2416;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: 225px;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: #1a3628;
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        /* Brand / logo area */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 18px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .sidebar-brand-icon {
            width: 36px; height: 36px;
            background: rgba(120,190,150,0.2);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .sidebar-brand-name {
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .sidebar-brand-sub {
            font-size: 9.5px;
            color: rgba(255,255,255,0.3);
            margin-top: 1px;
        }

        /* Nav section labels */
        .sidebar-section {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.22);
            padding: 16px 18px 4px;
        }

        /* Nav links */
        .sidebar a {
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 8px 12px;
            margin: 1px 8px;
            border-radius: 7px;
            font-size: 12.5px;
            transition: background .15s, color .15s;
        }

        .sidebar a:hover,
        .sidebar a.active-link {
            background: rgba(120,190,150,0.14);
            color: #c8e8d4;
        }

        .sidebar a .bi {
            font-size: 14px;
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        /* Submenu indent */
        .sidebar-submenu {
            border-left: 2px solid rgba(120,190,150,0.28);
            margin-left: 26px !important;
        }

        .sidebar-submenu a {
            font-size: 12px;
            padding: 6px 10px;
            color: rgba(255,255,255,0.42);
            margin: 1px 4px 1px 0;
        }

        /* Sidebar footer — profile + stat */
        .sidebar-footer {
            margin-top: auto;
            padding: 12px 12px 14px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

   

       

       
        /* User profile card */
        .sidebar-profile {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 10px;
            border-radius: 9px;
            background: rgba(255,255,255,0.05);
            margin-bottom: 8px;
        }

        .sidebar-profile-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: rgba(120,190,150,0.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #c8e8d4;
            flex-shrink: 0;
            letter-spacing: .5px;
        }

        .sidebar-profile-name {
            font-size: 11.5px;
            font-weight: 600;
            color: #fff;
            line-height: 1.2;
        }

        .sidebar-profile-role {
            font-size: 9.5px;
            color: rgba(255,255,255,0.3);
            margin-top: 1px;
        }

     

        /* ── TOPBAR ── */
        .topbar {
            position: fixed;
            top: 0;
            left: 225px;
            right: 0;
            height: 62px;
            background: #fff;
            border-bottom: 1px solid #e8e2d8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 99;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a3628;
            line-height: 1.2;
        }

        .topbar-sub {
            font-size: 11px;
            color: #a09880;
            margin-top: 1px;
        }

        /* ── MAIN CONTENT ── */
        .content {
            margin-left: 225px;
            margin-top: 62px;
            padding: 24px 26px;
            background: #f4f1eb;
            min-height: calc(100vh - 62px);
        }

        /* ── STAT CARDS ── */
        .stat-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #e2dbd0;
            border-radius: 12px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .stat-card-icon {
            width: 42px; height: 42px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .stat-card-label {
            font-size: 10px;
            font-weight: 700;
            color: #9a9080;
            letter-spacing: .5px;
            text-transform: uppercase;
        }

        .stat-card-number {
            font-size: 24px;
            font-weight: 800;
            color: #1a3628;
            line-height: 1.1;
            margin-top: 2px;
        }

        .stat-card-sub {
            font-size: 10px;
            color: #b0a898;
            margin-top: 2px;
        }

        /* ── ALERT ── */
        .alert-success {
            background: #eef7f0;
            border: 1px solid #b8d8be;
            border-radius: 9px;
            color: #1a3628;
            font-size: 13px;
        }

        /* ── CARD ── */
        .card {
            border: 1px solid #e2dbd0 !important;
            border-radius: 13px !important;
            box-shadow: none !important;
            background: #fff;
        }

        /* Card header */
        .card-header-custom {
            background: #faf8f4;
            border-bottom: 1px solid #ece6da;
            padding: 13px 20px;
            border-radius: 13px 13px 0 0 !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header-custom .title {
            font-size: 13.5px;
            font-weight: 700;
            color: #1a3628;
        }

        /* ── FORM CONTROLS ── */
        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #2d5a3d;
            margin-bottom: 5px;
        }

        .form-control {
            border: 1px solid #d8d0c0;
            border-radius: 8px;
            font-size: 13px;
            padding: 9px 13px;
            background: #fdfcf9;
            color: #2c2416;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus {
            border-color: #3a8a5a;
            box-shadow: 0 0 0 3px rgba(58,138,90,0.1);
            background: #fff;
            outline: none;
        }

        .form-control::placeholder { color: #b8b0a0; }

        /* ── BUTTONS ── */
        .btn-sms-primary {
            background: #1a3628;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: .2px;
            transition: background .15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-sms-primary:hover { background: #122619; color: #fff; }

        .btn-sms-outline {
            background: transparent;
            color: #4a7a58;
            border: 1px solid #c0d0c4;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 500;
            transition: background .15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-sms-outline:hover { background: #f0f7f2; color: #1a3628; }

        /* ── TABLE ── */
        .sms-table { width: 100%; border-collapse: collapse; }

        /* Table header */
        .sms-table thead th {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            color: #8a9a88;
            background: #faf8f4;
            padding: 11px 16px;
            border-bottom: 1px solid #ece6da;
        }

        /* Table rows */
        .sms-table tbody td {
            padding: 10px 16px;
            font-size: 13px;
            color: #2c2416;
            border-bottom: 1px solid #f2ede6;
            vertical-align: middle;
        }

        .sms-table tbody tr:last-child td { border-bottom: none; }
        .sms-table tbody tr:hover td { background: #f8f5ef; }

        /* Row number badge */
        .badge-num {
            width: 24px; height: 24px;
            border-radius: 50%;
            background: #ece6da;
            color: #7a6a50;
            font-size: 10.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Age pill */
        .badge-age {
            background: #e2f2e8;
            color: #1a5c38;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 11px;
            border-radius: 20px;
        }

        /* Action buttons */
        .action-btn {
            width: 30px; height: 30px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            transition: all .15s;
            text-decoration: none;
            border: 1px solid;
            cursor: pointer;
            background: none;
        }

        .action-btn.edit {
            background: #eaf5ef;
            border-color: #b8d8c4;
            color: #1a5c38;
        }

        .action-btn.edit:hover { background: #d4eedd; }

        .action-btn.del {
            background: #fef5f5;
            border-color: #f5c8c8;
            color: #c42828;
        }

        .action-btn.del:hover { background: #fee2e2; }

    </style>
</head>
<body>

{{-- ═══════════════════════════════ --}}
{{--           SIDEBAR              --}}
{{-- ═══════════════════════════════ --}}
<div class="sidebar">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <div>
            <div class="sidebar-brand-name">SMS Admin</div>
            <div class="sidebar-brand-sub">Student Management</div>
        </div>
    </div>

    {{-- Main nav --}}
    <div class="sidebar-section">Main</div>
    <a href="{{ route('students.index') }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    {{-- Users nav --}}
    <div class="sidebar-section">Users</div>

    {{-- Collapsible menu --}}
    <a data-bs-toggle="collapse" href="#userMenu" role="button" aria-expanded="true">
        <i class="bi bi-people"></i> User Management
        <i class="bi bi-chevron-down ms-auto" style="font-size:10px"></i>
    </a>

    {{-- Submenu items --}}
    <div class="collapse show sidebar-submenu" id="userMenu">

        {{-- Students list --}}
        <a href="{{ route('students.list') }}">
            <i class="bi bi-person-lines-fill"></i> Students
        </a>

        {{-- Add student --}}
        <a href="{{ route('students.create') }}">
            <i class="bi bi-person-plus"></i> Add Student
        </a>

    </div>

    {{-- ── SIDEBAR FOOTER ── --}}
    <div class="sidebar-footer">

       

        {{-- User profile --}}
        <div class="sidebar-profile">
            {{-- Avatar initials --}}
            <div class="sidebar-profile-avatar">LC</div>
            <div>
                <div class="sidebar-profile-name">LeCelle RexChell</div>
                <div class="sidebar-profile-role">Administrator</div>
            </div>
        </div>

       

    </div>

</div>

{{-- ═══════════════════════════════ --}}
{{--            TOPBAR              --}}
{{-- ═══════════════════════════════ --}}
<div class="topbar">

    {{-- Page title + subtitle --}}
    <div>
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-sub">@yield('page-sub', 'Student Management System')</div>
    </div>

    {{-- Action slot (e.g. Add Student button) --}}
    <div>
        @yield('topbar-actions')
    </div>

</div>

{{-- ═══════════════════════════════ --}}
{{--          MAIN CONTENT          --}}
{{-- ═══════════════════════════════ --}}
<div class="content">

    {{-- Flash success message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Page content --}}
    @yield('content')

</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>