<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2057E3">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>Field Service — @yield('title', 'Technicien')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Syne:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">

    <style>
        :root {
            --fs-font-display : 'Syne', sans-serif;
            --fs-font-body    : 'DM Sans', sans-serif;
            --fs-bg           : #F0F4FF;
            --fs-surface      : #FFFFFF;
            --fs-surface-2    : #F5F7FB;
            --fs-border       : rgba(0,0,0,.06);
            --fs-border-2     : rgba(0,0,0,.10);
            --fs-text-primary : #111827;
            --fs-text-muted   : #6B7280;
            --fs-text-light   : #9CA3AF;
            --fs-accent       : #2057E3;
            --fs-accent-hover : #1848C8;
            --fs-accent-muted : rgba(32,87,227,.10);
            --fs-success      : #059669;
            --fs-success-bg   : #ECFDF5;
            --fs-warning      : #D97706;
            --fs-warning-bg   : #FFFBEB;
            --fs-danger       : #DC2626;
            --fs-danger-bg    : #FEF2F2;
            --fs-info         : #0284C7;
            --fs-info-bg      : #E0F2FE;
            --fs-header-h     : 60px;
            --fs-header-h-mobile : 56px;
            --fs-bottom-nav-h : 64px;
            --fs-radius       : 14px;
            --fs-radius-sm    : 10px;
            --fs-radius-lg    : 18px;
            --fs-shadow       : 0 1px 3px rgba(0,0,0,.06),0 4px 16px rgba(0,0,0,.04);
            --fs-shadow-lg    : 0 8px 32px rgba(0,0,0,.08);
            --fs-transition   : 0.22s cubic-bezier(.4,0,.2,1);
        }

        [data-theme="dark"] {
            --fs-bg           : #0F1117;
            --fs-surface      : #1A1D27;
            --fs-surface-2    : #22263A;
            --fs-border       : rgba(255,255,255,.06);
            --fs-border-2     : rgba(255,255,255,.10);
            --fs-text-primary : #F1F5F9;
            --fs-text-muted   : #94A3B8;
            --fs-text-light   : #64748B;
            --fs-accent       : #4F7EF7;
            --fs-accent-hover : #6B92F8;
            --fs-accent-muted : rgba(79,126,247,.14);
            --fs-success-bg   : rgba(5,150,105,.12);
            --fs-warning-bg   : rgba(217,119,6,.12);
            --fs-danger-bg    : rgba(220,38,38,.12);
            --fs-info-bg      : rgba(2,132,199,.12);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 15px; scroll-behavior: smooth; }
        body {
            font-family: var(--fs-font-body);
            background: var(--fs-bg);
            color: var(--fs-text-primary);
            line-height: 1.6;
            min-height: 100vh;
            min-height: 100dvh;
            transition: background var(--fs-transition), color var(--fs-transition);
            -webkit-font-smoothing: antialiased;
            -webkit-tap-highlight-color: transparent;
            padding-bottom: 0;
        }
        a { text-decoration: none; color: inherit; }
        button { cursor: pointer; font-family: inherit; border: none; outline: none; }
        ul { list-style: none; }
        img, svg { max-width: 100%; height: auto; }
        input, select, textarea { font-family: inherit; font-size: 16px; }

        /* ════════ TOP NAVBAR ════════ */
        .top-nav {
            position: sticky; top: 0; z-index: 100;
            background: linear-gradient(135deg, #1A365D 0%, #1E4B8F 50%, #2057E3 100%);
            padding: 0 16px;
            height: var(--fs-header-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 20px rgba(0,0,0,.15);
            gap: 8px;
        }
        .top-nav-brand { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .top-nav-brand-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,.18);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: #fff;
        }
        .top-nav-brand-text {
            font-family: var(--fs-font-display);
            font-size: 14px; font-weight: 700; color: #fff;
            white-space: nowrap;
        }
        .top-nav-brand-sub {
            font-size: 9px; color: rgba(255,255,255,.55);
            text-transform: uppercase; letter-spacing: .06em; display: none;
        }

        /* Navigation links - Desktop */
        .top-nav-links {
            display: flex;
            align-items: center;
            gap: 2px;
        }
        .nav-link-tech {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 50px;
            color: rgba(255,255,255,.75);
            font-size: 12.5px;
            font-weight: 500;
            white-space: nowrap;
            transition: all var(--fs-transition);
            flex-shrink: 0;
        }
        .nav-link-tech:hover { background: rgba(255,255,255,.12); color: #fff; }
        .nav-link-tech.active { background: rgba(255,255,255,.2); color: #fff; font-weight: 600; }
        .nav-link-tech i { font-size: 16px; }

        /* User area */
        .top-nav-user { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }
        .user-avatar-tech {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: rgba(255,255,255,.2);
            color: #fff;
            font-size: 12px; font-weight: 600;
            display: flex; align-items: center; justify-content: center;
        }
        .btn-logout {
            padding: 6px 12px;
            border-radius: 50px;
            background: rgba(255,255,255,.12);
            color: rgba(255,255,255,.85);
            font-size: 11px; font-weight: 500;
            display: flex; align-items: center; gap: 5px;
            transition: all var(--fs-transition);
            white-space: nowrap;
        }
        .btn-logout:hover { background: rgba(255,255,255,.22); color: #fff; }

        /* Hamburger menu button */
        .btn-menu {
            display: none;
            background: none;
            color: #fff;
            font-size: 22px;
            padding: 6px;
            border-radius: 8px;
            transition: background var(--fs-transition);
            flex-shrink: 0;
        }
        .btn-menu:active { background: rgba(255,255,255,.15); }

        /* Mobile bottom navigation */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: var(--fs-surface);
            border-top: 1px solid var(--fs-border);
            padding: 6px 4px max(6px, env(safe-area-inset-bottom));
            z-index: 100;
            justify-content: space-around;
            align-items: center;
            box-shadow: 0 -2px 16px rgba(0,0,0,.06);
            height: auto;
            min-height: var(--fs-bottom-nav-h);
        }
        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            padding: 6px 8px;
            border-radius: 12px;
            color: var(--fs-text-muted);
            font-size: 10px;
            font-weight: 500;
            transition: all var(--fs-transition);
            min-width: 56px;
            text-decoration: none;
            position: relative;
        }
        .bottom-nav-item i { font-size: 20px; }
        .bottom-nav-item.active { color: var(--fs-accent); }
        .bottom-nav-item.active::before {
            content: '';
            position: absolute;
            top: -6px;
            width: 24px;
            height: 3px;
            background: var(--fs-accent);
            border-radius: 0 0 3px 3px;
        }

        /* Mobile slide menu */
        .mobile-menu-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.5);
            z-index: 200;
            opacity: 0;
            transition: opacity .3s;
            pointer-events: none;
        }
        .mobile-menu-overlay.open { opacity: 1; pointer-events: all; }
        .mobile-menu {
            position: fixed;
            top: 0; left: 0;
            width: min(300px, 85vw);
            height: 100%;
            height: 100dvh;
            background: var(--fs-surface);
            z-index: 201;
            transform: translateX(-100%);
            transition: transform .3s cubic-bezier(.4,0,.2,1);
            display: flex;
            flex-direction: column;
            box-shadow: var(--fs-shadow-lg);
        }
        .mobile-menu.open { transform: translateX(0); }
        .mobile-menu-header {
            padding: 24px 20px 20px;
            background: linear-gradient(135deg, #1A365D, #2057E3);
            color: #fff;
        }
        .mobile-menu-nav {
            flex: 1;
            overflow-y: auto;
            padding: 12px 10px;
            -webkit-overflow-scrolling: touch;
        }
        .mobile-menu-nav .nav-link-tech {
            color: var(--fs-text-muted);
            border-radius: var(--fs-radius-sm);
            margin-bottom: 4px;
            padding: 10px 14px;
            font-size: 13px;
        }
        .mobile-menu-nav .nav-link-tech:hover { background: var(--fs-surface-2); color: var(--fs-text-primary); }
        .mobile-menu-nav .nav-link-tech.active { background: var(--fs-accent-muted); color: var(--fs-accent); }

        /* ════════ MAIN CONTENT ════════ */
        .main-content {
            max-width: 1100px;
            margin: 0 auto;
            padding: 20px 16px 90px;
            animation: fadeIn .3s ease;
            width: 100%;
            box-sizing: border-box;
        }
        @keyframes fadeIn { from { opacity:0; transform: translateY(8px); } to { opacity:1; transform: translateY(0); } }

        /* ════════ CARDS ════════ */
        .card {
            background: var(--fs-surface);
            border: 1px solid var(--fs-border);
            border-radius: var(--fs-radius);
            box-shadow: var(--fs-shadow);
            width: 100%;
            overflow: hidden;
        }
        .card-header {
            padding: 14px 18px;
            border-bottom: 1px solid var(--fs-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }
        .card-header h3 { font-size: 14px; font-weight: 600; }
        .card-body { padding: 18px; }

        /* ════════ KPI GRID ════════ */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }
        .kpi-card {
            background: var(--fs-surface);
            border: 1px solid var(--fs-border);
            border-radius: var(--fs-radius);
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: var(--fs-shadow);
            transition: transform .2s, box-shadow .2s;
        }
        .kpi-card:active { transform: scale(.98); }
        .kpi-icon {
            width: 38px; height: 38px;
            border-radius: var(--fs-radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; flex-shrink: 0;
        }
        .kpi-icon.blue  { background: var(--fs-info-bg);    color: var(--fs-info); }
        .kpi-icon.green { background: var(--fs-success-bg); color: var(--fs-success); }
        .kpi-icon.amber { background: var(--fs-warning-bg); color: var(--fs-warning); }
        .kpi-icon.purple{ background: #F3E8FF;             color: #7C3AED; }
        .kpi-label { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: var(--fs-text-muted); }
        .kpi-value { font-family: var(--fs-font-display); font-size: 20px; font-weight: 700; line-height: 1.1; }

        /* ════════ MISSION CARDS ════════ */
        .mission-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 14px;
        }
        .mission-card {
            background: var(--fs-surface);
            border: 1px solid var(--fs-border);
            border-radius: var(--fs-radius);
            padding: 18px;
            box-shadow: var(--fs-shadow);
            transition: all var(--fs-transition);
            border-left: 4px solid var(--fs-accent);
            width: 100%;
        }
        .mission-card:active { transform: scale(.99); }
        .mission-card.urgent { border-left-color: var(--fs-danger); }
        .mission-card.termine { border-left-color: var(--fs-success); opacity: .85; }
        .mission-numero {
            font-family: 'SF Mono','Fira Code',monospace;
            font-size: 11px;
            background: var(--fs-surface-2);
            padding: 3px 8px;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 8px;
        }
        .mission-client { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
        .mission-adresse { font-size: 12px; color: var(--fs-text-muted); margin-bottom: 8px; display: flex; align-items: center; gap: 4px; }
        .mission-meta { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 10px; }
        .mission-badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 8px; border-radius: 50px;
            font-size: 10.5px; font-weight: 500;
        }
        .mission-badge.en_cours { background: var(--fs-warning-bg); color: var(--fs-warning); }
        .mission-badge.termine  { background: var(--fs-success-bg); color: var(--fs-success); }
        .mission-badge.envoyee  { background: var(--fs-info-bg);    color: var(--fs-info); }

        /* ════════ TABLE ════════ */
        .table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin: 0 -18px;
            padding: 0 18px;
            width: calc(100% + 36px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 500px;
        }
        thead th {
            font-size: 10.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--fs-text-muted);
            padding: 10px 12px;
            background: var(--fs-surface-2);
            border-bottom: 1px solid var(--fs-border);
            white-space: nowrap;
            text-align: left;
        }
        tbody td {
            padding: 12px;
            font-size: 13px;
            border-bottom: 1px solid var(--fs-border);
            color: var(--fs-text-primary);
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:active { background: var(--fs-surface-2); }

        /* ════════ BUTTONS ════════ */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 18px; border-radius: 50px;
            font-family: var(--fs-font-body); font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all var(--fs-transition);
            white-space: nowrap; text-decoration: none; border: none;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
            user-select: none;
        }
        .btn:active { transform: scale(.96); }
        .btn-primary { background: var(--fs-accent); color: #fff; }
        .btn-primary:hover { background: var(--fs-accent-hover); }
        .btn-success { background: var(--fs-success); color: #fff; }
        .btn-outline { background: none; border: 1.5px solid var(--fs-border-2); color: var(--fs-text-primary); }
        .btn-outline:hover { background: var(--fs-surface-2); border-color: var(--fs-accent); }
        .btn-danger { background: var(--fs-danger); color: #fff; }
        .btn-sm { padding: 7px 14px; font-size: 12px; }
        .btn-block { width: 100%; justify-content: center; }

        /* ════════ ALERTS ════════ */
        .alert {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; border-radius: var(--fs-radius-sm);
            font-size: 13px; margin-bottom: 16px;
            animation: slideDown .3s ease;
        }
        .alert-success { background: var(--fs-success-bg); color: #065F46; border: 1px solid rgba(5,150,105,.2); }
        .alert-error   { background: var(--fs-danger-bg);  color: #991B1B; border: 1px solid rgba(220,38,38,.2); }
        .alert-close { margin-left: auto; background: none; border: none; font-size: 16px; color: inherit; opacity: .6; cursor: pointer; padding: 4px; }
        @keyframes slideDown { from { opacity:0; transform: translateY(-8px); } to { opacity:1; transform: translateY(0); } }

        /* ════════ PAGE HEADER ════════ */
        .page-header { margin-bottom: 20px; }
        .page-header h1 { font-family: var(--fs-font-display); font-size: 20px; font-weight: 700; }
        .page-header p { font-size: 12.5px; color: var(--fs-text-muted); margin-top: 3px; }

        /* ════════ GPS STATUS ════════ */
        .gps-indicator {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 10.5px;
            font-weight: 600;
            white-space: nowrap;
        }
        .gps-indicator.active   { background: var(--fs-success-bg); color: var(--fs-success); }
        .gps-indicator.inactive { background: var(--fs-danger-bg);  color: var(--fs-danger); }
        .gps-dot { width: 6px; height: 6px; border-radius: 50%; background: currentColor; animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.4} }

        /* ════════ FORM ELEMENTS ════════ */
        .form-group { margin-bottom: 14px; }
        .form-label { display: block; font-size: 12px; font-weight: 500; color: var(--fs-text-muted); margin-bottom: 5px; }
        .form-control {
            display: block; width: 100%; padding: 10px 14px;
            background: var(--fs-surface); border: 1px solid var(--fs-border-2);
            border-radius: var(--fs-radius-sm); font-size: 14px;
            color: var(--fs-text-primary); outline: none;
            transition: border-color var(--fs-transition);
            -webkit-appearance: none;
        }
        .form-control:focus { border-color: var(--fs-accent); }

        /* ════════ UTILITY ════════ */
        .text-center { text-align: center; }
        .text-muted { color: var(--fs-text-muted); }
        .mt-2 { margin-top: 16px; }
        .mb-2 { margin-bottom: 16px; }
        .flex-between { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

        /* ════════ RESPONSIVE BREAKPOINTS ════════ */

        /* Large Desktop (≥1200px) */
        @media (min-width: 1200px) {
            .main-content { padding: 28px 24px 40px; }
            .kpi-card { padding: 20px 24px; }
            .kpi-value { font-size: 24px; }
        }

        /* Desktop (≥1024px) */
        @media (min-width: 1024px) {
            .top-nav-brand-sub { display: block; }
            .top-nav-links .nav-link-tech { padding: 8px 16px; font-size: 13px; }
            .top-nav { padding: 0 24px; }
        }

        /* Tablet Landscape (≥769px) */
        @media (min-width: 769px) {
            .top-nav-links { display: flex; }
            .btn-menu { display: none; }
            .bottom-nav { display: none; }
            .mobile-menu-overlay { display: none; }
            .main-content { padding-bottom: 40px; }
            .mission-grid { grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); }
            .kpi-grid { grid-template-columns: repeat(4, 1fr); }
            .kpi-card:hover { transform: translateY(-2px); box-shadow: var(--fs-shadow-lg); }
            .mission-card:hover { box-shadow: var(--fs-shadow-lg); transform: translateY(-1px); }
            tbody tr:hover td { background: var(--fs-surface-2); }
            .table-wrap { margin: 0; padding: 0; width: 100%; }
        }

        /* Tablet Portrait & Mobile (≤768px) */
        @media (max-width: 768px) {
            .top-nav { height: var(--fs-header-h-mobile); padding: 0 12px; }
            .top-nav-links { display: none; }
            .top-nav-brand-sub { display: none; }
            .top-nav-brand-text { font-size: 13px; }
            .btn-menu { display: flex; }
            .bottom-nav { display: flex; }
            .mobile-menu-overlay { display: block; }
            .main-content { padding: 16px 12px calc(var(--fs-bottom-nav-h) + 24px); }
            .mission-grid { grid-template-columns: 1fr; }
            .kpi-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
            .kpi-card { padding: 14px; gap: 10px; }
            .kpi-icon { width: 34px; height: 34px; font-size: 16px; }
            .kpi-value { font-size: 18px; }
            .kpi-label { font-size: 9px; }
            .page-header h1 { font-size: 18px; }
            .card-header { padding: 12px 14px; }
            .card-body { padding: 14px; }
            .btn { padding: 10px 16px; font-size: 12.5px; }
            .btn-logout .hide-mobile { display: none; }
            .top-nav-user .gps-indicator { display: none; }
            .grid-2 { grid-template-columns: 1fr; }
            .form-control { font-size: 16px; }
        }

        /* Small Mobile (≤480px) */
        @media (max-width: 480px) {
            .kpi-grid { grid-template-columns: 1fr 1fr; gap: 8px; }
            .kpi-card { padding: 12px; gap: 8px; }
            .kpi-icon { width: 30px; height: 30px; font-size: 14px; border-radius: 8px; }
            .kpi-value { font-size: 16px; }
            .kpi-label { font-size: 8.5px; letter-spacing: .02em; }
            .page-header h1 { font-size: 16px; }
            .main-content { padding: 14px 10px calc(var(--fs-bottom-nav-h) + 20px); }
            .mission-card { padding: 14px; }
            .mission-client { font-size: 13px; }
            .btn { padding: 9px 14px; font-size: 12px; width: 100%; justify-content: center; }
            .btn-sm { padding: 7px 12px; font-size: 11px; width: auto; }
            .top-nav-brand-text { font-size: 12px; }
            .bottom-nav-item { min-width: 44px; padding: 4px 6px; font-size: 9px; }
            .bottom-nav-item i { font-size: 18px; }
            table { font-size: 11px; min-width: 400px; }
            thead th { font-size: 9px; padding: 8px 8px; }
            tbody td { padding: 10px 8px; font-size: 12px; }
        }

        /* Very Small Mobile (≤360px) */
        @media (max-width: 360px) {
            .kpi-grid { gap: 6px; }
            .kpi-card { padding: 10px; gap: 6px; }
            .kpi-icon { width: 28px; height: 28px; font-size: 13px; }
            .kpi-value { font-size: 15px; }
            .top-nav { padding: 0 8px; gap: 6px; }
            .btn-menu { font-size: 20px; padding: 4px; }
            .main-content { padding: 10px 8px calc(var(--fs-bottom-nav-h) + 16px); }
        }

        /* Safe area for iPhone X+ */
        @supports (padding-bottom: env(safe-area-inset-bottom)) {
            .bottom-nav { padding-bottom: calc(6px + env(safe-area-inset-bottom)); }
            .main-content { padding-bottom: calc(var(--fs-bottom-nav-h) + 10px + env(safe-area-inset-bottom)); }
        }
    </style>
</head>
<body>

{{-- ══════════ MOBILE SLIDE MENU ══════════ --}}
<div class="mobile-menu-overlay" id="mobileMenuOverlay" onclick="closeMobileMenu()"></div>
<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
            <div class="user-avatar-tech" style="width:40px;height:40px;font-size:14px">
                {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 2)) }}
            </div>
            <div>
                <div style="font-weight:700;font-size:14px">{{ auth()->user()->name }}</div>
                <div style="font-size:11px;opacity:.7">Technicien</div>
            </div>
        </div>
        <div class="gps-indicator active" id="gpsStatusMobile">
            <span class="gps-dot"></span> GPS actif
        </div>
    </div>
    <nav class="mobile-menu-nav">
        <a href="{{ route('technicien.dashboard') }}" class="nav-link-tech {{ request()->is('technicien/dashboard') ? 'active' : '' }}">
            <i class="ti ti-home"></i> Accueil
        </a>
        <a href="{{ route('technicien.missions.index') }}" class="nav-link-tech {{ request()->is('technicien/missions*') ? 'active' : '' }}">
            <i class="ti ti-clipboard-list"></i> Mes missions
        </a>
        <a href="{{ route('technicien.calendrier.index') }}" class="nav-link-tech {{ request()->is('technicien/calendrier*') ? 'active' : '' }}">
            <i class="ti ti-calendar"></i> Mon planning
        </a>
    </nav>
    <div style="padding:16px;border-top:1px solid var(--fs-border);margin-top:auto">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm btn-block">
                <i class="ti ti-logout"></i> Déconnexion
            </button>
        </form>
    </div>
</div>

{{-- ══════════ TOP NAVBAR ══════════ --}}
<header class="top-nav">
    <div style="display:flex;align-items:center;gap:10px">
        <button class="btn-menu" onclick="toggleMobileMenu()" aria-label="Menu">
            <i class="ti ti-menu-2"></i>
        </button>
        <div class="top-nav-brand">
            <div class="top-nav-brand-icon"><i class="ti ti-tool"></i></div>
            <div>
                <div class="top-nav-brand-text">Field Service</div>
                <div class="top-nav-brand-sub">Espace Technicien</div>
            </div>
        </div>
    </div>

    <nav class="top-nav-links">
        <a href="{{ route('technicien.dashboard') }}" class="nav-link-tech {{ request()->is('technicien/dashboard') ? 'active' : '' }}">
            <i class="ti ti-home"></i> <span>Accueil</span>
        </a>
        <a href="{{ route('technicien.missions.index') }}" class="nav-link-tech {{ request()->is('technicien/missions*') ? 'active' : '' }}">
            <i class="ti ti-clipboard-list"></i> <span>Missions</span>
        </a>
        <a href="{{ route('technicien.calendrier.index') }}" class="nav-link-tech {{ request()->is('technicien/calendrier*') ? 'active' : '' }}">
            <i class="ti ti-calendar"></i> <span>Planning</span>
        </a>
    </nav>

    <div class="top-nav-user">
        <span class="gps-indicator active" id="gpsStatusDesktop">
            <span class="gps-dot"></span> <span class="hide-mobile">GPS</span>
        </span>
        <div class="user-avatar-tech">{{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 2)) }}</div>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="ti ti-logout"></i> <span class="hide-mobile">Déconnexion</span>
            </button>
        </form>
    </div>
</header>

{{-- ══════════ MAIN CONTENT ══════════ --}}
<main class="main-content" id="mainContent">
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

    @yield('content')
</main>

{{-- ══════════ BOTTOM MOBILE NAV ══════════ --}}
<nav class="bottom-nav" id="bottomNav">
    <a href="{{ route('technicien.dashboard') }}" class="bottom-nav-item {{ request()->is('technicien/dashboard') ? 'active' : '' }}">
        <i class="ti ti-home"></i>
        <span>Accueil</span>
    </a>
    <a href="{{ route('technicien.missions.index') }}" class="bottom-nav-item {{ request()->is('technicien/missions*') ? 'active' : '' }}">
        <i class="ti ti-clipboard-list"></i>
        <span>Missions</span>
    </a>
    <a href="{{ route('technicien.calendrier.index') }}" class="bottom-nav-item {{ request()->is('technicien/calendrier*') ? 'active' : '' }}">
        <i class="ti ti-calendar"></i>
        <span>Planning</span>
    </a>
</nav>

{{-- ══════════ GPS TRACKING ══════════ --}}
@auth
@if(auth()->user()->role === 'technicien')
<script>
let watchId = null;
let gpsActive = false;

function updateGpsStatus(active) {
    gpsActive = active;
    const statusClass = active ? 'active' : 'inactive';
    const statusText = active ? 'GPS actif' : 'GPS inactif';

    ['gpsStatusDesktop', 'gpsStatusMobile'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.className = `gps-indicator ${statusClass}`;
            el.innerHTML = `<span class="gps-dot"></span> ${statusText}`;
        }
    });
}

function startTracking() {
    if (!navigator.geolocation) {
        updateGpsStatus(false);
        return;
    }
    updateGpsStatus(true);
    watchId = navigator.geolocation.watchPosition(
        function(pos) {
            updateGpsStatus(true);
            fetch('{{ route("technicien.location.update") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ lat: pos.coords.latitude, lng: pos.coords.longitude })
            }).catch(() => {});
        },
        function() { updateGpsStatus(false); },
        { enableHighAccuracy: true, maximumAge: 10000, timeout: 8000 }
    );
}
startTracking();

window.addEventListener('beforeunload', function() {
    if (watchId) navigator.geolocation.clearWatch(watchId);
    navigator.sendBeacon('{{ route("technicien.location.update") }}',
        new Blob([JSON.stringify({ lat: 0, lng: 0, offline: true, _token: '{{ csrf_token() }}' })], { type: 'application/json' })
    );
});
</script>
@endif
@endauth

{{-- ══════════ SCRIPTS ══════════ --}}
<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    const overlay = document.getElementById('mobileMenuOverlay');
    const isOpen = menu.classList.contains('open');
    menu.classList.toggle('open', !isOpen);
    overlay.classList.toggle('open', !isOpen);
    document.body.style.overflow = !isOpen ? 'hidden' : '';
}
function closeMobileMenu() {
    document.getElementById('mobileMenu').classList.remove('open');
    document.getElementById('mobileMenuOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

// Swipe to close mobile menu
let touchStartX = 0;
document.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
document.addEventListener('touchend', e => {
    const diff = e.changedTouches[0].clientX - touchStartX;
    if (diff < -60) closeMobileMenu();
}, { passive: true });

// Auto-dismiss alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
        a.style.transition = 'opacity .4s';
        a.style.opacity = '0';
        setTimeout(() => a.remove(), 400);
    });
}, 5000);
</script>

@stack('scripts')
</body>
</html>
