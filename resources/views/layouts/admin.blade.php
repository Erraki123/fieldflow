<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Field Service — @yield('title', 'Administration')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

    <style>
        :root {
            --fs-font-display : 'Syne', sans-serif;
            --fs-font-body    : 'DM Sans', sans-serif;
            --fs-bg           : #F5F6FA;
            --fs-surface      : #FFFFFF;
            --fs-surface-2    : #F0F2F9;
            --fs-border       : rgba(0,0,0,.08);
            --fs-border-2     : rgba(0,0,0,.13);
            --fs-text-primary : #111827;
            --fs-text-muted   : #6B7280;
            --fs-text-light   : #9CA3AF;
            --fs-accent       : #2057E3;
            --fs-accent-hover : #1848C8;
            --fs-accent-muted : rgba(32,87,227,.10);
            --fs-accent-text  : #1E4EC4;
            --fs-success      : #059669;
            --fs-success-bg   : #ECFDF5;
            --fs-success-text : #065F46;
            --fs-warning      : #D97706;
            --fs-warning-bg   : #FFFBEB;
            --fs-warning-text : #92400E;
            --fs-danger       : #DC2626;
            --fs-danger-bg    : #FEF2F2;
            --fs-danger-text  : #991B1B;
            --fs-info         : #0284C7;
            --fs-info-bg      : #E0F2FE;
            --fs-info-text    : #075985;
            --fs-sidebar-w    : 268px;
            --fs-sidebar-w-sm : 72px;
            --fs-header-h     : 64px;
            --fs-radius       : 12px;
            --fs-radius-sm    : 8px;
            --fs-radius-lg    : 16px;
            --fs-shadow       : 0 1px 3px rgba(0,0,0,.07),0 4px 16px rgba(0,0,0,.05);
            --fs-shadow-lg    : 0 8px 32px rgba(0,0,0,.10);
            --fs-transition   : 0.22s cubic-bezier(.4,0,.2,1);
        }
        [data-theme="dark"] {
            --fs-bg           : #0F1117;
            --fs-surface      : #1A1D27;
            --fs-surface-2    : #22263A;
            --fs-border       : rgba(255,255,255,.07);
            --fs-border-2     : rgba(255,255,255,.12);
            --fs-text-primary : #F1F5F9;
            --fs-text-muted   : #94A3B8;
            --fs-text-light   : #64748B;
            --fs-accent       : #4F7EF7;
            --fs-accent-hover : #6B92F8;
            --fs-accent-muted : rgba(79,126,247,.14);
            --fs-accent-text  : #93B4FF;
            --fs-success-bg   : rgba(5,150,105,.12);
            --fs-success-text : #6EE7B7;
            --fs-warning-bg   : rgba(217,119,6,.12);
            --fs-warning-text : #FCD34D;
            --fs-danger-bg    : rgba(220,38,38,.12);
            --fs-danger-text  : #FCA5A5;
            --fs-info-bg      : rgba(2,132,199,.12);
            --fs-info-text    : #7DD3FC;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 15px; }
        body {
            font-family: var(--fs-font-body);
            background: var(--fs-bg);
            color: var(--fs-text-primary);
            line-height: 1.6;
            min-height: 100vh;
            transition: background var(--fs-transition), color var(--fs-transition);
        }
        a { text-decoration: none; color: inherit; }
        button { cursor: pointer; font-family: inherit; }
        ul { list-style: none; }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--fs-sidebar-w); height: 100vh;
            background: var(--fs-surface);
            border-right: 1px solid var(--fs-border);
            display: flex; flex-direction: column;
            z-index: 200;
            transition: width var(--fs-transition), transform var(--fs-transition);
            overflow: hidden;
        }
        .sidebar.collapsed { width: var(--fs-sidebar-w-sm); }

        .sidebar-brand {
            display: flex; align-items: center; gap: 12px;
            padding: 0 18px; height: var(--fs-header-h);
            border-bottom: 1px solid var(--fs-border);
            flex-shrink: 0;
        }
        .sidebar-brand-icon {
            width: 36px; height: 36px;
            background: var(--fs-accent);
            border-radius: var(--fs-radius-sm);
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 18px; flex-shrink: 0;
        }
        .sidebar-brand-text { overflow: hidden; white-space: nowrap; transition: opacity var(--fs-transition), width var(--fs-transition); }
        .sidebar-brand-text strong { font-family: var(--fs-font-display); font-size: 15px; font-weight: 700; display: block; color: var(--fs-text-primary); }
        .sidebar-brand-text span { font-size: 11.5px; color: var(--fs-text-muted); text-transform: uppercase; letter-spacing: .06em; }
        .sidebar.collapsed .sidebar-brand-text { opacity: 0; width: 0; }

        .sidebar-nav {
            flex: 1; overflow-y: auto; overflow-x: hidden;
            padding: 16px 10px;
            scrollbar-width: thin; scrollbar-color: var(--fs-border-2) transparent;
        }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: var(--fs-border-2); border-radius: 4px; }

        .nav-section-label {
            font-size: 10.5px; font-weight: 600; color: var(--fs-text-light);
            text-transform: uppercase; letter-spacing: .09em;
            padding: 14px 10px 6px;
            white-space: nowrap; overflow: hidden;
            transition: opacity var(--fs-transition);
        }
        .sidebar.collapsed .nav-section-label { opacity: 0; }

        .nav-item { position: relative; }
        .nav-link {
            display: flex; align-items: center; gap: 11px;
            padding: 9px 10px; border-radius: var(--fs-radius-sm);
            color: var(--fs-text-muted); font-size: 13.5px; font-weight: 400;
            white-space: nowrap;
            transition: background var(--fs-transition), color var(--fs-transition);
            position: relative;
        }
        .nav-link:hover { background: var(--fs-surface-2); color: var(--fs-text-primary); }
        .nav-link.active { background: var(--fs-accent-muted); color: var(--fs-accent); font-weight: 500; }
        .nav-link.active::before {
            content: ''; position: absolute; left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 60%;
            background: var(--fs-accent); border-radius: 0 3px 3px 0;
        }
        .nav-link i { font-size: 18px; flex-shrink: 0; }
        .nav-link-text { overflow: hidden; transition: opacity var(--fs-transition), max-width var(--fs-transition); max-width: 200px; }
        .sidebar.collapsed .nav-link-text { opacity: 0; max-width: 0; }
        .nav-badge {
            margin-left: auto;
            background: var(--fs-accent); color: #fff;
            font-size: 10px; font-weight: 600;
            padding: 1px 6px; border-radius: 20px;
            flex-shrink: 0; transition: opacity var(--fs-transition);
        }
        .sidebar.collapsed .nav-badge { opacity: 0; }
        .nav-tooltip {
            display: none; position: absolute;
            left: calc(var(--fs-sidebar-w-sm) - 4px); top: 50%;
            transform: translateY(-50%);
            background: var(--fs-text-primary); color: var(--fs-surface);
            font-size: 12px; padding: 5px 10px;
            border-radius: var(--fs-radius-sm);
            white-space: nowrap; z-index: 300; pointer-events: none;
        }
        .sidebar.collapsed .nav-link:hover .nav-tooltip { display: block; }

        .sidebar-footer { padding: 12px 10px; border-top: 1px solid var(--fs-border); flex-shrink: 0; }
        .sidebar-user { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: var(--fs-radius-sm); overflow: hidden; }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--fs-accent); color: #fff;
            font-size: 13px; font-weight: 600;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .user-info { overflow: hidden; transition: opacity var(--fs-transition), max-width var(--fs-transition); max-width: 200px; }
        .user-info strong { font-size: 13px; font-weight: 500; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-info span { font-size: 11px; color: var(--fs-text-muted); }
        .sidebar.collapsed .user-info { opacity: 0; max-width: 0; }
        .logout-btn {
            margin-left: auto; background: none; border: none;
            color: var(--fs-text-muted); font-size: 18px;
            display: flex; align-items: center; padding: 4px;
            border-radius: 6px;
            transition: color var(--fs-transition), background var(--fs-transition); flex-shrink: 0;
        }
        .logout-btn:hover { color: var(--fs-danger); background: var(--fs-danger-bg); }
        .sidebar.collapsed .logout-btn { display: none; }

        /* ── TOPBAR ── */
        .topbar {
            position: fixed; top: 0;
            left: var(--fs-sidebar-w); right: 0;
            height: var(--fs-header-h);
            background: var(--fs-surface);
            border-bottom: 1px solid var(--fs-border);
            display: flex; align-items: center;
            padding: 0 24px; gap: 12px;
            z-index: 100;
            transition: left var(--fs-transition);
        }
        .topbar.sidebar-collapsed { left: var(--fs-sidebar-w-sm); }

        .topbar-toggle {
            background: none; border: 1px solid var(--fs-border-2);
            color: var(--fs-text-muted);
            width: 34px; height: 34px; border-radius: var(--fs-radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; transition: all var(--fs-transition); flex-shrink: 0;
        }
        .topbar-toggle:hover { background: var(--fs-surface-2); color: var(--fs-text-primary); }

        .topbar-breadcrumb {
            display: flex; align-items: center; gap: 6px;
            font-size: 13px; color: var(--fs-text-muted); flex: 1;
        }
        .topbar-breadcrumb strong { color: var(--fs-text-primary); font-weight: 500; }

        .topbar-actions { display: flex; align-items: center; gap: 8px; }
        .topbar-btn {
            background: none; border: 1px solid var(--fs-border-2);
            color: var(--fs-text-muted);
            width: 34px; height: 34px; border-radius: var(--fs-radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 17px; position: relative;
            transition: all var(--fs-transition);
        }
        .topbar-btn:hover { background: var(--fs-surface-2); color: var(--fs-text-primary); }

        /* ── LANGUAGE SWITCHER ── */
        .lang-switcher {
            display: flex; align-items: center; gap: 0;
            border: 1px solid var(--fs-border-2); border-radius: var(--fs-radius-sm);
            overflow: hidden; background: var(--fs-surface-2);
        }
        .lang-btn {
            background: none; border: none;
            padding: 6px 10px; font-size: 12px; font-weight: 500;
            color: var(--fs-text-muted); cursor: pointer;
            transition: all var(--fs-transition);
            display: flex; align-items: center; gap: 5px;
            white-space: nowrap;
        }
        .lang-btn:hover { background: var(--fs-surface); color: var(--fs-text-primary); }
        .lang-btn.active { background: var(--fs-accent); color: #fff; }
        .lang-btn + .lang-btn { border-left: 1px solid var(--fs-border-2); }

        /* Translation progress bar */
        .translate-progress {
            position: fixed; top: 0; left: 0; right: 0;
            height: 3px; z-index: 9999;
            background: var(--fs-accent);
            transform: scaleX(0); transform-origin: left;
            transition: transform .3s ease;
            display: none;
        }
        .translate-progress.active { display: block; }

        /* Translation overlay */
        .translate-overlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,.18);
            z-index: 8000;
            display: none; align-items: center; justify-content: center;
        }
        .translate-overlay.active { display: flex; }
        .translate-spinner {
            background: var(--fs-surface);
            border-radius: var(--fs-radius-lg);
            padding: 28px 36px;
            display: flex; flex-direction: column; align-items: center; gap: 14px;
            box-shadow: var(--fs-shadow-lg);
        }
        .translate-spinner-icon {
            width: 44px; height: 44px;
            border: 3px solid var(--fs-surface-2);
            border-top-color: var(--fs-accent);
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
        .translate-spinner p { font-size: 13.5px; color: var(--fs-text-muted); }

        /* ── DROPDOWN ── */
        .dropdown-menu {
            position: absolute; top: calc(100% + 6px); right: 0;
            background: var(--fs-surface);
            border: 1px solid var(--fs-border-2);
            border-radius: var(--fs-radius);
            box-shadow: var(--fs-shadow-lg);
            min-width: 180px; z-index: 400;
            display: none; padding: 6px;
        }
        .dropdown-menu.open { display: block; animation: popIn .15s ease; }
        @keyframes popIn { from { opacity:0; transform: scale(.95) translateY(-6px); } to { opacity:1; transform: scale(1) translateY(0); } }
        .dropdown-item {
            display: flex; align-items: center; gap: 9px;
            padding: 8px 10px; border-radius: var(--fs-radius-sm);
            font-size: 13px; color: var(--fs-text-primary);
            cursor: pointer; transition: background var(--fs-transition);
            width: 100%; border: none; background: none; text-align: left; font-family: inherit;
        }
        .dropdown-item:hover { background: var(--fs-surface-2); }
        .dropdown-item i { font-size: 16px; color: var(--fs-text-muted); }

        /* ── MAIN ── */
        .main-content {
            margin-left: var(--fs-sidebar-w);
            padding-top: var(--fs-header-h);
            min-height: 100vh;
            transition: margin-left var(--fs-transition);
        }
        .main-content.sidebar-collapsed { margin-left: var(--fs-sidebar-w-sm); }
        .content-inner { padding: 28px; animation: fadeIn .25s ease; }
        @keyframes fadeIn { from { opacity:0; transform: translateY(6px); } to { opacity:1; transform: translateY(0); } }

        /* ── PAGE HEADER ── */
        .page-header { margin-bottom: 24px; }
        .page-header h1 { font-family: var(--fs-font-display); font-size: 22px; font-weight: 700; color: var(--fs-text-primary); }
        .page-header p { font-size: 13px; color: var(--fs-text-muted); margin-top: 3px; }

        /* ── CARDS ── */
        .card { background: var(--fs-surface); border: 1px solid var(--fs-border); border-radius: var(--fs-radius); }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--fs-border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h3 { font-size: 14px; font-weight: 500; }
        .card-body { padding: 20px; }

        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--fs-surface); border: 1px solid var(--fs-border);
            border-radius: var(--fs-radius); padding: 20px;
            display: flex; align-items: flex-start; gap: 16px;
            transition: box-shadow var(--fs-transition);
        }
        .stat-card:hover { box-shadow: var(--fs-shadow); }
        .stat-icon { width: 44px; height: 44px; border-radius: var(--fs-radius-sm); display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
        .stat-icon.blue   { background: var(--fs-info-bg);     color: var(--fs-info-text); }
        .stat-icon.green  { background: var(--fs-success-bg);  color: var(--fs-success-text); }
        .stat-icon.amber  { background: var(--fs-warning-bg);  color: var(--fs-warning-text); }
        .stat-icon.red    { background: var(--fs-danger-bg);   color: var(--fs-danger-text); }
        .stat-icon.purple { background: var(--fs-accent-muted); color: var(--fs-accent-text); }
        .stat-info { flex: 1; }
        .stat-label { font-size: 12px; color: var(--fs-text-muted); margin-bottom: 4px; }
        .stat-value { font-family: var(--fs-font-display); font-size: 24px; font-weight: 700; line-height: 1; }
        .stat-change { font-size: 11.5px; margin-top: 5px; display: flex; align-items: center; gap: 4px; }
        .stat-change.up { color: var(--fs-success); }
        .stat-change.down { color: var(--fs-danger); }

        /* ── BADGES ── */
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 20px; font-size: 11.5px; font-weight: 500; }
        .badge-nouveau  { background: #F1F5F9; color: #475569; }
        .badge-en_cours { background: var(--fs-warning-bg); color: var(--fs-warning-text); }
        .badge-termine  { background: var(--fs-info-bg);    color: var(--fs-info-text); }
        .badge-valide   { background: var(--fs-success-bg); color: var(--fs-success-text); }
        .badge-rejete   { background: var(--fs-danger-bg);  color: var(--fs-danger-text); }
        [data-theme="dark"] .badge-nouveau { background: rgba(255,255,255,.08); color: #94A3B8; }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th { font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .05em; color: var(--fs-text-muted); padding: 10px 16px; background: var(--fs-surface-2); border-bottom: 1px solid var(--fs-border); white-space: nowrap; }
        tbody td { padding: 12px 16px; font-size: 13.5px; border-bottom: 1px solid var(--fs-border); color: var(--fs-text-primary); }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: var(--fs-surface-2); }

        /* ── ALERTS ── */
        .alert { display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: var(--fs-radius-sm); font-size: 13.5px; margin-bottom: 20px; animation: slideDown .3s ease; }
        .alert-success { background: var(--fs-success-bg); color: var(--fs-success-text); border: 1px solid rgba(5,150,105,.2); }
        .alert-error   { background: var(--fs-danger-bg);  color: var(--fs-danger-text);  border: 1px solid rgba(220,38,38,.2); }
        .alert-warning { background: var(--fs-warning-bg); color: var(--fs-warning-text); border: 1px solid rgba(217,119,6,.2); }
        .alert-close { margin-left: auto; background: none; border: none; font-size: 16px; color: inherit; opacity: .6; cursor: pointer; }
        @keyframes slideDown { from { opacity:0; transform: translateY(-8px); } to { opacity:1; transform: translateY(0); } }

        /* ── BUTTONS ── */
        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; border-radius: var(--fs-radius-sm); font-family: var(--fs-font-body); font-size: 13.5px; font-weight: 500; border: 1px solid transparent; cursor: pointer; transition: all var(--fs-transition); white-space: nowrap; }
        .btn-primary { background: var(--fs-accent); color: #fff; }
        .btn-primary:hover { background: var(--fs-accent-hover); }
        .btn-outline { background: none; border-color: var(--fs-border-2); color: var(--fs-text-primary); }
        .btn-outline:hover { background: var(--fs-surface-2); }
        .btn-danger { background: var(--fs-danger); color: #fff; }
        .btn-danger:hover { background: #B91C1C; }
        .btn-sm { padding: 5px 10px; font-size: 12.5px; }

        /* ── FORMS ── */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 12.5px; font-weight: 500; color: var(--fs-text-muted); margin-bottom: 6px; }
        .form-control { display: block; width: 100%; padding: 9px 12px; background: var(--fs-surface); border: 1px solid var(--fs-border-2); border-radius: var(--fs-radius-sm); font-family: var(--fs-font-body); font-size: 13.5px; color: var(--fs-text-primary); transition: border-color var(--fs-transition); outline: none; }
        .form-control:focus { border-color: var(--fs-accent); }
        .form-control::placeholder { color: var(--fs-text-light); }

        /* ── UTILS ── */
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .flex-between { display: flex; align-items: center; justify-content: space-between; }
        .mt-1{margin-top:8px}.mt-2{margin-top:16px}.mt-3{margin-top:24px}.mb-2{margin-bottom:16px}
        .text-muted { color: var(--fs-text-muted); font-size: 13px; }
        .divider { border: none; border-top: 1px solid var(--fs-border); margin: 16px 0; }

        /* ── RESPONSIVE ── */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 150; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: var(--fs-sidebar-w) !important; }
            .sidebar.mobile-open { transform: translateX(0); }
            .sidebar-overlay.active { display: block; }
            .topbar, .main-content { left: 0 !important; margin-left: 0 !important; }
            .content-inner { padding: 20px 16px; }
            .lang-btn span { display: none; }
        }
    </style>
</head>
<body>

{{-- Progress bar traduction --}}
<div class="translate-progress" id="translateProgress"></div>

{{-- Overlay spinner --}}
<div class="translate-overlay" id="translateOverlay">
    <div class="translate-spinner">
        <div class="translate-spinner-icon"></div>
        <p id="translateSpinnerText">Traduction en cours…</p>
    </div>
</div>

{{-- Overlay mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

{{-- ══════════════ SIDEBAR ══════════════ --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon"><i class="ti ti-tool"></i></div>
        <div class="sidebar-brand-text">
            <strong data-i18n="brand_name">Field Service</strong>
            <span data-i18n="brand_sub">Administration</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <p class="nav-section-label" data-i18n="nav_principal">Principal</p>

        <div class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="ti ti-layout-dashboard"></i>
                <span class="nav-link-text" data-i18n="nav_dashboard">Tableau de bord</span>
                <span class="nav-tooltip" data-i18n="nav_dashboard">Tableau de bord</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.interventions.index') }}" class="nav-link {{ request()->is('admin/interventions*') ? 'active' : '' }}">
                <i class="ti ti-clipboard-list"></i>
                <span class="nav-link-text" data-i18n="nav_interventions">Interventions</span>
                @php try { $pending = \App\Models\Intervention::where('statut','nouveau')->count(); } catch(\Exception $e) { $pending = 0; } @endphp
                @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
                <span class="nav-tooltip" data-i18n="nav_interventions">Interventions</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.map.index') }}" class="nav-link {{ request()->is('admin/map*') ? 'active' : '' }}">
                <i class="ti ti-map-2"></i>
                <span class="nav-link-text" data-i18n="nav_map">Carte techniciens</span>
                @php try { $actifs = \App\Models\User::where('role','technicien')->where('en_ligne',true)->whereNotNull('current_lat')->count(); } catch(\Exception $e) { $actifs = 0; } @endphp
                @if($actifs > 0)<span class="nav-badge" style="background:var(--fs-success)">{{ $actifs }}</span>@endif
                <span class="nav-tooltip" data-i18n="nav_map">Carte</span>
            </a>
        </div>

        <p class="nav-section-label" data-i18n="nav_gestion">Gestion</p>

        <div class="nav-item">
            <a href="{{ route('admin.techniciens.index') }}" class="nav-link {{ request()->is('admin/techniciens*') ? 'active' : '' }}">
                <i class="ti ti-users"></i>
                <span class="nav-link-text" data-i18n="nav_techniciens">Techniciens</span>
                <span class="nav-tooltip" data-i18n="nav_techniciens">Techniciens</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->is('admin/clients*') ? 'active' : '' }}">
                <i class="ti ti-building-store"></i>
                <span class="nav-link-text" data-i18n="nav_clients">Clients</span>
                <span class="nav-tooltip" data-i18n="nav_clients">Clients</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
                <i class="ti ti-tag"></i>
                <span class="nav-link-text" data-i18n="nav_categories">Catégories</span>
                <span class="nav-tooltip" data-i18n="nav_categories">Catégories</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.evaluations.index') }}" class="nav-link {{ request()->is('admin/evaluations*') ? 'active' : '' }}">
                <i class="ti ti-star"></i>
                <span class="nav-link-text" data-i18n="nav_evaluations">Évaluations</span>
                <span class="nav-tooltip" data-i18n="nav_evaluations">Évaluations</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.stock.index') }}" class="nav-link {{ request()->is('admin/stock*') ? 'active' : '' }}">
                <i class="ti ti-box"></i>
                <span class="nav-link-text" data-i18n="nav_stock">Stock</span>
                <span class="nav-tooltip" data-i18n="nav_stock">Stock</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('admin.rapport.mensuel') }}" class="nav-link {{ request()->is('admin/rapport-mensuel*') ? 'active' : '' }}">
                <i class="ti ti-chart-bar"></i>
                <span class="nav-link-text" data-i18n="nav_rapport">Rapport mensuel</span>
                <span class="nav-tooltip" data-i18n="nav_rapport">Rapport</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}</div>
            <div class="user-info">
                <strong>{{ auth()->user()->name ?? 'Administrateur' }}</strong>
                <span data-i18n="role_admin">Administrateur</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="logout-btn" title="Déconnexion">
                    <i class="ti ti-logout"></i>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- ══════════════ TOPBAR ══════════════ --}}
<header class="topbar" id="topbar">
    <button class="topbar-toggle" onclick="toggleSidebar()" aria-label="Toggle sidebar">
        <i class="ti ti-menu-2"></i>
    </button>

    <div class="topbar-breadcrumb">
        <i class="ti ti-home" style="font-size:14px"></i>
        <i class="ti ti-chevron-right"></i>
        <strong>@yield('breadcrumb', 'Administration')</strong>
    </div>

    <div class="topbar-actions">

        {{-- Sélecteur de langue — traduit toute la page --}}
        <div class="lang-switcher" id="langSwitcher">
            <button class="lang-btn" data-lang="fr" onclick="switchLanguage('fr')">🇫🇷 <span>FR</span></button>
            <button class="lang-btn" data-lang="ar" onclick="switchLanguage('ar')">🇸🇦 <span>AR</span></button>
            <button class="lang-btn" data-lang="en" onclick="switchLanguage('en')">🇬🇧 <span>EN</span></button>
            <button class="lang-btn" data-lang="es" onclick="switchLanguage('es')">🇪🇸 <span>ES</span></button>
        </div>

        {{-- Dark mode --}}
        <button class="topbar-btn" onclick="toggleTheme()" title="Thème clair/sombre">
            <i id="themeIcon" class="ti ti-moon"></i>
        </button>

        {{-- Profil --}}
        <div style="position:relative">
            <button class="topbar-btn" onclick="toggleDropdown('profileMenu')" style="width:auto;padding:0 8px;gap:8px">
                <div style="width:28px;height:28px;border-radius:50%;background:var(--fs-accent);color:#fff;font-size:11px;font-weight:600;display:flex;align-items:center;justify-content:center">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
                <i class="ti ti-chevron-down" style="font-size:13px"></i>
            </button>
            <div class="dropdown-menu" id="profileMenu">
                <button class="dropdown-item"><i class="ti ti-user"></i> <span data-i18n="menu_profil">Mon profil</span></button>
                <button class="dropdown-item"><i class="ti ti-settings"></i> <span data-i18n="menu_params">Paramètres</span></button>
                <hr style="border:none;border-top:1px solid var(--fs-border);margin:6px 0">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <i class="ti ti-logout" style="color:var(--fs-danger)"></i>
                        <span style="color:var(--fs-danger)" data-i18n="menu_logout">Déconnexion</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</header>

{{-- ══════════════ CONTENU ══════════════ --}}
<main class="main-content" id="mainContent">
    <div class="content-inner">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="ti ti-circle-check" style="font-size:18px;flex-shrink:0"></i>
                <span>{{ session('success') }}</span>
                <button class="alert-close" onclick="this.parentElement.remove()"><i class="ti ti-x"></i></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <i class="ti ti-alert-circle" style="font-size:18px;flex-shrink:0"></i>
                <span>{{ session('error') }}</span>
                <button class="alert-close" onclick="this.parentElement.remove()"><i class="ti ti-x"></i></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">
                <i class="ti ti-alert-triangle" style="font-size:18px;flex-shrink:0"></i>
                <span>{{ session('warning') }}</span>
                <button class="alert-close" onclick="this.parentElement.remove()"><i class="ti ti-x"></i></button>
            </div>
        @endif

        @yield('content')

    </div>
</main>

<script>
/* ════════════════════════════════════════════
   1. SIDEBAR
════════════════════════════════════════════ */
let sidebarCollapsed = localStorage.getItem('fs_sidebar') === 'true';
const sidebar = document.getElementById('sidebar');
const topbar  = document.getElementById('topbar');
const main    = document.getElementById('mainContent');
const overlay = document.getElementById('sidebarOverlay');

function applySidebarState() {
    const isMobile = window.innerWidth <= 768;
    if (isMobile) {
        sidebar.classList.toggle('mobile-open', sidebarCollapsed);
        overlay.classList.toggle('active', sidebarCollapsed);
        topbar.classList.remove('sidebar-collapsed');
        main.classList.remove('sidebar-collapsed');
    } else {
        sidebar.classList.toggle('collapsed', sidebarCollapsed);
        topbar.classList.toggle('sidebar-collapsed', sidebarCollapsed);
        main.classList.toggle('sidebar-collapsed', sidebarCollapsed);
        overlay.classList.remove('active');
    }
}
function toggleSidebar() {
    sidebarCollapsed = !sidebarCollapsed;
    localStorage.setItem('fs_sidebar', sidebarCollapsed);
    applySidebarState();
}
applySidebarState();
window.addEventListener('resize', applySidebarState);

/* ════════════════════════════════════════════
   2. DARK MODE
════════════════════════════════════════════ */
let darkMode = localStorage.getItem('fs_dark') === 'true';
function applyTheme() {
    document.documentElement.setAttribute('data-theme', darkMode ? 'dark' : 'light');
    document.getElementById('themeIcon').className = darkMode ? 'ti ti-sun' : 'ti ti-moon';
}
function toggleTheme() {
    darkMode = !darkMode;
    localStorage.setItem('fs_dark', darkMode);
    applyTheme();
}
applyTheme();

/* ════════════════════════════════════════════
   3. DROPDOWN
════════════════════════════════════════════ */
function toggleDropdown(id) {
    const menu = document.getElementById(id);
    const isOpen = menu.classList.contains('open');
    document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('open'));
    if (!isOpen) menu.classList.add('open');
}
document.addEventListener('click', e => {
    if (!e.target.closest('[onclick*="toggleDropdown"]') && !e.target.closest('.dropdown-menu'))
        document.querySelectorAll('.dropdown-menu').forEach(m => m.classList.remove('open'));
});

/* ════════════════════════════════════════════
   4. AUTO-DISMISS ALERTS
════════════════════════════════════════════ */
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
        a.style.transition = 'opacity .4s';
        a.style.opacity = '0';
        setTimeout(() => a.remove(), 400);
    });
}, 4500);

/* ════════════════════════════════════════════
   5. SYSTÈME DE TRADUCTION COMPLÈTE DE PAGE
   - Collecte tous les noeuds texte visibles du DOM
   - Envoie les textes uniques à MyMemory API (gratuite)
   - Cache les traductions dans localStorage par langue + url
   - Applique la traduction instantanément depuis le cache
   - Persiste la langue choisie sur toutes les pages
════════════════════════════════════════════ */

const SUPPORTED_LANGS = {
    fr: { label: 'Français',  flag: '🇫🇷' },
    ar: { label: 'Arabe',     flag: '🇸🇦' },
    en: { label: 'Anglais',   flag: '🇬🇧' },
    es: { label: 'Espagnol',  flag: '🇪🇸' }
};
const SOURCE_LANG    = 'fr';   // langue source du site
const CACHE_PREFIX   = 'fs_tr_';
const CACHE_VERSION  = 'v2';
const MYMEMORY_URL   = 'https://api.mymemory.translated.net/get';
const BATCH_SIZE     = 8;      // textes par requête API
const DELAY_MS       = 250;    // délai entre requêtes (rate limiting)

let currentLang = localStorage.getItem('fs_lang') || SOURCE_LANG;

/* — Initialisation au chargement — */
document.addEventListener('DOMContentLoaded', () => {
    updateLangButtons(currentLang);
    if (currentLang !== SOURCE_LANG) {
        applyTranslation(currentLang);
    }
});

/* — Boutons de langue — */
function updateLangButtons(lang) {
    document.querySelectorAll('.lang-btn').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.lang === lang);
    });
}

/* — Changer la langue — */
async function switchLanguage(lang) {
    if (lang === currentLang) return;
    currentLang = lang;
    localStorage.setItem('fs_lang', lang);
    updateLangButtons(lang);

    if (lang === SOURCE_LANG) {
        restoreOriginal();
        return;
    }
    await applyTranslation(lang);
}

/* — Restaurer le français (recharge la page) — */
function restoreOriginal() {
    window.location.reload();
}

/* — Appliquer une traduction complète — */
async function applyTranslation(lang) {
    const cacheKey = CACHE_PREFIX + CACHE_VERSION + '_' + lang + '_' + window.location.pathname;
    const cached   = localStorage.getItem(cacheKey);

    if (cached) {
        try {
            const map = JSON.parse(cached);
            applyTextMap(map);
            showProgress(1);
            return;
        } catch (e) {
            localStorage.removeItem(cacheKey);
        }
    }

    /* Collecter tous les textes traductibles */
    const nodes   = collectTextNodes();
    const originals = [...new Set(nodes.map(n => n.textContent.trim()).filter(t => t.length > 1 && t.length < 500))];

    if (originals.length === 0) return;

    showOverlay(true);
    showProgress(0);

    const translationMap = {};
    const batches = [];
    for (let i = 0; i < originals.length; i += BATCH_SIZE) {
        batches.push(originals.slice(i, i + BATCH_SIZE));
    }

    let done = 0;
    for (const batch of batches) {
        await Promise.all(batch.map(async text => {
            try {
                const url = `${MYMEMORY_URL}?q=${encodeURIComponent(text)}&langpair=${SOURCE_LANG}|${lang}`;
                const res = await fetch(url);
                const data = await res.json();
                if (data.responseStatus === 200 && data.responseData.translatedText) {
                    translationMap[text] = data.responseData.translatedText;
                }
            } catch (e) { /* skip */ }
        }));
        done += batch.length;
        showProgress(done / originals.length);
        if (batches.indexOf(batch) < batches.length - 1) {
            await sleep(DELAY_MS);
        }
    }

    /* Sauvegarder dans le cache */
    try {
        localStorage.setItem(cacheKey, JSON.stringify(translationMap));
    } catch(e) {
        /* localStorage plein, vider les anciens caches */
        cleanOldCaches();
        try { localStorage.setItem(cacheKey, JSON.stringify(translationMap)); } catch(e2) {}
    }

    applyTextMap(translationMap);
    showOverlay(false);
    showProgress(1);
}

/* — Collecter les noeuds texte du DOM (sans les scripts/styles) — */
function collectTextNodes() {
    const walker = document.createTreeWalker(
        document.getElementById('mainContent'),
        NodeFilter.SHOW_TEXT,
        {
            acceptNode(node) {
                const parent = node.parentElement;
                if (!parent) return NodeFilter.FILTER_REJECT;
                const tag = parent.tagName;
                if (['SCRIPT','STYLE','NOSCRIPT','CODE','PRE'].includes(tag)) return NodeFilter.FILTER_REJECT;
                if (parent.closest('.translate-overlay, .translate-progress')) return NodeFilter.FILTER_REJECT;
                const text = node.textContent.trim();
                if (!text || text.length < 2) return NodeFilter.FILTER_SKIP;
                /* Exclure les nombres purs, les URLs, les tokens */
                if (/^[\d\s.,:%€$#@/\-+()]+$/.test(text)) return NodeFilter.FILTER_SKIP;
                return NodeFilter.FILTER_ACCEPT;
            }
        }
    );
    /* Aussi traduire la sidebar et topbar */
    const walker2 = document.createTreeWalker(
        document.getElementById('sidebar'),
        NodeFilter.SHOW_TEXT,
        {
            acceptNode(node) {
                const text = node.textContent.trim();
                if (!text || text.length < 2) return NodeFilter.FILTER_SKIP;
                if (/^[\d\s.,:%€$#@/\-+()]+$/.test(text)) return NodeFilter.FILTER_SKIP;
                const parent = node.parentElement;
                if (parent && ['SCRIPT','STYLE'].includes(parent.tagName)) return NodeFilter.FILTER_REJECT;
                return NodeFilter.FILTER_ACCEPT;
            }
        }
    );

    const nodes = [];
    let node;
    while ((node = walker.nextNode())) nodes.push(node);
    while ((node = walker2.nextNode())) nodes.push(node);
    return nodes;
}

/* — Appliquer le dictionnaire de traduction au DOM — */
function applyTextMap(map) {
    const nodes = collectTextNodes();
    nodes.forEach(node => {
        const original = node.textContent.trim();
        if (map[original]) {
            /* Préserver les espaces */
            const leading  = node.textContent.match(/^\s*/)[0];
            const trailing = node.textContent.match(/\s*$/)[0];
            node.textContent = leading + map[original] + trailing;
        }
    });
}

/* — Barre de progression — */
function showProgress(ratio) {
    const bar = document.getElementById('translateProgress');
    bar.classList.add('active');
    bar.style.transform = `scaleX(${ratio})`;
    if (ratio >= 1) {
        setTimeout(() => {
            bar.classList.remove('active');
            bar.style.transform = 'scaleX(0)';
        }, 600);
    }
}

/* — Overlay spinner — */
function showOverlay(show) {
    document.getElementById('translateOverlay').classList.toggle('active', show);
}

/* — Nettoyage cache anciens — */
function cleanOldCaches() {
    const keys = Object.keys(localStorage).filter(k => k.startsWith(CACHE_PREFIX));
    keys.sort();
    keys.slice(0, Math.floor(keys.length / 2)).forEach(k => localStorage.removeItem(k));
}

function sleep(ms) { return new Promise(r => setTimeout(r, ms)); }

/* — Direction RTL pour l'arabe — */
function applyDir(lang) {
    document.documentElement.dir = lang === 'ar' ? 'rtl' : 'ltr';
    if (lang === 'ar') {
        sidebar.style.left = 'auto';
        sidebar.style.right = '0';
        topbar.style.left   = '0';
        topbar.style.right  = sidebar.classList.contains('collapsed') ? 'var(--fs-sidebar-w-sm)' : 'var(--fs-sidebar-w)';
        main.style.marginLeft  = '0';
        main.style.marginRight = sidebar.classList.contains('collapsed') ? 'var(--fs-sidebar-w-sm)' : 'var(--fs-sidebar-w)';
    } else {
        document.documentElement.dir = 'ltr';
        sidebar.style.left = '0';
        sidebar.style.right = 'auto';
        topbar.style.left   = sidebar.classList.contains('collapsed') ? 'var(--fs-sidebar-w-sm)' : 'var(--fs-sidebar-w)';
        topbar.style.right  = '0';
        main.style.marginLeft  = sidebar.classList.contains('collapsed') ? 'var(--fs-sidebar-w-sm)' : 'var(--fs-sidebar-w)';
        main.style.marginRight = '0';
    }
}

/* Appliquer la direction dès le chargement */
applyDir(currentLang);

/* Écouter les changements de langue pour la direction */
const _origSwitch = switchLanguage;
window.switchLanguage = async function(lang) {
    await _origSwitch(lang);
    applyDir(lang);
};
</script>

@stack('scripts')
</body>
</html>
