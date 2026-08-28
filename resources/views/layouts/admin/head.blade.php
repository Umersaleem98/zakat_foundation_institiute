<!DOCTYPE html>
<html lang="en" data-theme="light" data-accent="gold">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZFI Admin · Zakat Foundation Institute</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Public+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <style>
        
        :root {
            --zfi-green-900: #0A3B2E;
            --zfi-green-800: #0D4A38;
            --zfi-green-700: #0F5A42;
            --zfi-green-600: #146B4F;
            --zfi-green-100: #E3EFE8;
            --zfi-gold-600: #B9862B;
            --zfi-gold-500: #C79A3B;
            --zfi-gold-300: #E3C374;
            --zfi-gold-100: #F7ECD3;
            --zfi-cream-50: #F8F5EE;
            --zfi-cream-100: #F1ECE0;
            --zfi-ink-900: #1B231F;
            --zfi-ink-700: #38423D;
            --zfi-ink-500: #657066;
            --zfi-ink-300: #9AA39C;
            --zfi-line: #E6E0D2;
            --zfi-white: #FFFFFF;

            --accent: var(--zfi-gold-500);
            --accent-dark: var(--zfi-gold-600);
            --accent-tint: var(--zfi-gold-100);

            --success: #2E9B63;
            --warning: #D68A2A;
            --danger: #C24A3E;
            --info: #2E7DA6;

            --surface: var(--zfi-white);
            --page-bg: var(--zfi-cream-50);
            --text-main: var(--zfi-ink-900);
            --text-muted: var(--zfi-ink-500);
            --border-color: var(--zfi-line);
            --sidebar-bg: var(--zfi-green-900);
            --sidebar-bg-2: var(--zfi-green-800);
            --sidebar-text: #D8E6DE;
            --sidebar-text-muted: #8FAE9E;
            --sidebar-active: var(--zfi-green-700);

            --sidebar-w: 268px;
            --sidebar-w-collapsed: 82px;
            --topbar-h: 72px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --shadow-soft: 0 2px 10px rgba(21, 35, 28, .05), 0 1px 2px rgba(21, 35, 28, .06);
            --shadow-pop: 0 12px 32px rgba(21, 35, 28, .12);
        }

        [data-theme="dark"] {
            --surface: #132420;
            --page-bg: #0E1C18;
            --text-main: #EEF3EF;
            --text-muted: #93A79C;
            --border-color: #22372F;
            --zfi-cream-100: #1A2E27;
            --sidebar-bg: #081611;
            --sidebar-bg-2: #0D2019;
            --shadow-soft: 0 2px 10px rgba(0, 0, 0, .3);
            --shadow-pop: 0 16px 40px rgba(0, 0, 0, .45);
        }

        [data-accent="green"] {
            --accent: var(--zfi-green-600);
            --accent-dark: var(--zfi-green-700);
            --accent-tint: var(--zfi-green-100);
        }

        [data-accent="maroon"] {
            --accent: #9C4239;
            --accent-dark: #7E332B;
            --accent-tint: #F3E1DE;
        }

        [data-accent="navy"] {
            --accent: #2E4E7D;
            --accent-dark: #243E64;
            --accent-tint: #E2E9F3;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
        }

        body {
            margin: 0;
            font-family: 'Public Sans', system-ui, -apple-system, sans-serif;
            background: var(--page-bg);
            color: var(--text-main);
            font-size: 14.5px;
            transition: background .25s ease, color .25s ease;
        }

        .font-display {
            font-family: 'Fraunces', Georgia, serif;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ::selection {
            background: var(--accent-tint);
            color: var(--zfi-ink-900);
        }

        /* Scrollbars */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--zfi-ink-300);
            border-radius: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        /* ============ LAYOUT ============ */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* ============ SIDEBAR ============ */
        .sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background: linear-gradient(185deg, var(--sidebar-bg) 0%, var(--sidebar-bg-2) 100%);
            color: var(--sidebar-text);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1030;
            display: flex;
            flex-direction: column;
            transition: width .28s cubic-bezier(.4, 0, .2, 1), transform .28s ease;
            overflow: hidden;
        }

        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-w-collapsed);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            min-height: var(--topbar-h);
            white-space: nowrap;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--zfi-gold-300), var(--zfi-gold-600));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--zfi-green-900);
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-size: 18px;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .3);
        }

        .brand-text {
            overflow: hidden;
        }

        .brand-text .name {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 16.5px;
            color: #fff;
            line-height: 1.15;
        }

        .brand-text .sub {
            font-size: 10.5px;
            letter-spacing: .09em;
            text-transform: uppercase;
            color: var(--sidebar-text-muted);
        }

        body.sidebar-collapsed .brand-text {
            opacity: 0;
            width: 0;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 18px 14px 20px;
        }

        .nav-section-label {
            font-size: 10.5px;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--sidebar-text-muted);
            padding: 16px 12px 8px;
            font-weight: 700;
            white-space: nowrap;
        }

        body.sidebar-collapsed .nav-section-label {
            text-align: center;
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-collapsed .nav-section-label span {
            display: none;
        }

        body.sidebar-collapsed .nav-section-label::before {
            content: '•';
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 10.5px 12px;
            margin-bottom: 3px;
            border-radius: 10px;
            color: var(--sidebar-text);
            font-weight: 500;
            font-size: 13.8px;
            position: relative;
            cursor: pointer;
            white-space: nowrap;
            transition: background .15s ease, color .15s ease;
        }

        .nav-item i {
            font-size: 17px;
            width: 22px;
            text-align: center;
            flex-shrink: 0;
            color: var(--sidebar-text-muted);
            transition: color .15s ease;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, .07);
            color: #fff;
        }

        .nav-item:hover i {
            color: var(--zfi-gold-300);
        }

        .nav-item.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: var(--shadow-soft);
        }

        .nav-item.active i {
            color: var(--zfi-gold-300);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            left: -14px;
            top: 8px;
            bottom: 8px;
            width: 3px;
            background: var(--zfi-gold-300);
            border-radius: 0 4px 4px 0;
        }

        .nav-item .label {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .nav-item .chev {
            font-size: 11px;
            color: var(--sidebar-text-muted);
            transition: transform .2s ease;
        }

        .nav-item.open .chev {
            transform: rotate(90deg);
        }

        .nav-badge {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 20px;
            background: var(--zfi-gold-300);
            color: var(--zfi-green-900);
        }

        body.sidebar-collapsed .label,
        body.sidebar-collapsed .chev,
        body.sidebar-collapsed .nav-badge {
            display: none;
        }

        body.sidebar-collapsed .nav-item {
            justify-content: center;
        }

        .submenu {
            padding-left: 38px;
            overflow: hidden;
            max-height: 0;
            transition: max-height .25s ease;
        }

        .submenu.show {
            max-height: 220px;
        }

        .submenu a {
            display: block;
            padding: 7px 10px;
            font-size: 13px;
            color: var(--sidebar-text-muted);
            border-radius: 8px;
        }

        .submenu a:hover {
            color: #fff;
            background: rgba(255, 255, 255, .06);
        }

        body.sidebar-collapsed .submenu {
            display: none;
        }

        .sidebar-footer {
            border-top: 1px solid rgba(255, 255, 255, .08);
            padding: 14px;
        }

        .collapse-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(255, 255, 255, .06);
            border: none;
            color: var(--sidebar-text);
            padding: 9px;
            border-radius: 10px;
            font-size: 13px;
            cursor: pointer;
            transition: background .15s ease;
        }

        .collapse-btn:hover {
            background: rgba(255, 255, 255, .13);
        }

        .collapse-btn i {
            transition: transform .28s ease;
        }

        body.sidebar-collapsed .collapse-btn i {
            transform: rotate(180deg);
        }

        body.sidebar-collapsed .collapse-btn span {
            display: none;
        }

    /* Allow real links to use nav-item design */
.sidebar a.nav-item {
    text-decoration: none;
}

/* Keep sidebar brand fixed while sidebar collapses */
.sidebar-brand {
    flex-shrink: 0;
}

/* Prevent dropdown triggers from being selected */
.nav-item.has-sub {
    user-select: none;
}

/* Keyboard focus */
.nav-item.has-sub:focus-visible {
    outline: 2px solid var(--zfi-gold-300);
    outline-offset: -2px;
}

/* Optional selected dummy submenu item */
.submenu a.selected {
    color: #fff;
    background: rgba(255, 255, 255, .1);
}
        /* ============ MAIN ============ */
        .main-wrapper {
            flex: 1;
            margin-left: var(--sidebar-w);
            transition: margin-left .28s cubic-bezier(.4, 0, .2, 1);
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        body.sidebar-collapsed .main-wrapper {
            margin-left: var(--sidebar-w-collapsed);
        }

        /* ============ TOPBAR ============ */
        .topbar {
            height: var(--topbar-h);
            background: var(--surface);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 1020;
            gap: 16px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }

        .icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--surface);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-main);
            cursor: pointer;
            transition: all .15s ease;
            flex-shrink: 0;
        }

        .icon-btn:hover {
            background: var(--accent-tint);
            border-color: var(--accent);
            color: var(--accent-dark);
        }

        .search-box {
            position: relative;
            width: 320px;
            max-width: 38vw;
        }

        .search-box input {
            width: 100%;
            border: 1px solid var(--border-color);
            background: var(--zfi-cream-100);
            border-radius: 10px;
            padding: 8.5px 14px 8.5px 38px;
            font-size: 13.5px;
            color: var(--text-main);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--accent);
            background: var(--surface);
            box-shadow: 0 0 0 3px var(--accent-tint);
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .breadcrumb-mini {
            font-size: 12px;
            color: var(--text-muted);
        }

        .breadcrumb-mini .current {
            color: var(--text-main);
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 5px 10px 5px 5px;
            border-radius: 12px;
            border: 1px solid transparent;
        }

        .profile-chip:hover {
            border-color: var(--border-color);
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--zfi-green-600), var(--zfi-green-900));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            font-family: 'Fraunces', serif;
        }

        .profile-chip .pname {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.1;
        }

        .profile-chip .prole {
            font-size: 11px;
            color: var(--text-muted);
        }

        .notif-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--danger);
            border: 2px solid var(--surface);
        }

        /* ============ CONTENT ============ */
        .content {
            padding: 26px 28px 60px;
        }

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: 28px;
            font-weight: 600;
            margin: 0 0 4px;
        }

        .page-sub {
            color: var(--text-muted);
            font-size: 13.5px;
            margin: 0;
        }

        .range-toggle {
            display: flex;
            background: var(--zfi-cream-100);
            border-radius: 10px;
            padding: 3px;
            gap: 2px;
        }

        .range-toggle button {
            border: none;
            background: transparent;
            padding: 7px 14px;
            font-size: 12.5px;
            font-weight: 600;
            border-radius: 8px;
            color: var(--text-muted);
            cursor: pointer;
            transition: all .15s ease;
        }

        .range-toggle button.active {
            background: var(--surface);
            color: var(--accent-dark);
            box-shadow: var(--shadow-soft);
        }

        .btn-accent {
            background: var(--accent);
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            padding: 9px 18px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background .15s ease;
        }

        .btn-accent:hover {
            background: var(--accent-dark);
            color: #fff;
        }

        .btn-outline-soft {
            background: var(--surface);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            font-weight: 600;
            font-size: 13px;
            padding: 9px 16px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-soft:hover {
            border-color: var(--accent);
            color: var(--accent-dark);
        }

        /* Card base */
        .card-zfi {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-soft);
            padding: 22px;
        }

        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .card-head h6 {
            font-family: 'Fraunces', serif;
            font-size: 16px;
            font-weight: 600;
            margin: 0;
        }

        .card-head .muted {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Stat cards with crescent arc */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-soft);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-pop);
        }

        .stat-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent-tint);
            color: var(--accent-dark);
            font-size: 19px;
        }

        .stat-arc {
            width: 52px;
            height: 52px;
        }

        .stat-value {
            font-family: 'Fraunces', serif;
            font-size: 30px;
            font-weight: 600;
            margin: 14px 0 2px;
        }

        .stat-label {
            font-size: 12.5px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .stat-delta {
            font-size: 11.5px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 8px;
        }

        .stat-delta.up {
            background: #E3F3E9;
            color: var(--success);
        }

        .stat-delta.down {
            background: #F7E5E2;
            color: var(--danger);
        }

        [data-theme="dark"] .stat-delta.up {
            background: rgba(46, 155, 99, .15);
        }

        [data-theme="dark"] .stat-delta.down {
            background: rgba(194, 74, 62, .15);
        }

        /* charts row */
        .row-gap {
            display: grid;
            gap: 20px;
            margin-bottom: 20px;
        }

        .grid-8-4 {
            grid-template-columns: 8fr 4fr;
        }

        .grid-4-8 {
            grid-template-columns: 4fr 8fr;
        }

        @media (max-width:1100px) {

            .grid-8-4,
            .grid-4-8 {
                grid-template-columns: 1fr;
            }

            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .legend-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 6px;
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 3px;
            flex-shrink: 0;
        }

        .legend-row .val {
            margin-left: auto;
            font-weight: 700;
        }

        /* country bars */
        .country-row {
            margin-bottom: 14px;
        }

        .country-row .top {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .country-row .top .flag {
            margin-right: 6px;
        }

        .bar-track {
            height: 7px;
            border-radius: 6px;
            background: var(--zfi-cream-100);
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 6px;
            background: linear-gradient(90deg, var(--accent), var(--accent-dark));
        }

        /* table */
        .table-zfi {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13.3px;
        }

        .table-zfi thead th {
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--text-muted);
            font-weight: 700;
            padding: 0 12px 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .table-zfi tbody td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        .table-zfi tbody tr:last-child td {
            border-bottom: none;
        }

        .table-zfi tbody tr {
            transition: background .12s ease;
        }

        .table-zfi tbody tr:hover {
            background: var(--zfi-cream-100);
        }

        .applicant {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .applicant .ai {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--accent-tint);
            color: var(--accent-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            font-family: 'Fraunces', serif;
            flex-shrink: 0;
        }

        .applicant .an {
            font-weight: 700;
            font-size: 13.3px;
        }

        .applicant .ap {
            font-size: 11.5px;
            color: var(--text-muted);
        }

        .badge-status {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .badge-review {
            background: #FDF0DC;
            color: var(--warning);
        }

        .badge-accepted {
            background: #E3F3E9;
            color: var(--success);
        }

        .badge-waitlist {
            background: #E4ECF6;
            color: var(--info);
        }

        .badge-rejected {
            background: #F7E5E2;
            color: var(--danger);
        }

        [data-theme="dark"] .badge-review {
            background: rgba(214, 138, 42, .15);
        }

        [data-theme="dark"] .badge-accepted {
            background: rgba(46, 155, 99, .15);
        }

        [data-theme="dark"] .badge-waitlist {
            background: rgba(46, 125, 166, .15);
        }

        [data-theme="dark"] .badge-rejected {
            background: rgba(194, 74, 62, .15);
        }

        .row-action {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--surface);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }

        .row-action:hover {
            border-color: var(--accent);
            color: var(--accent-dark);
        }

        /* program cards */
        .program-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width:1100px) {
            .program-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .program-card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: var(--shadow-soft);
        }

        .program-tag {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: var(--accent-dark);
            background: var(--accent-tint);
            padding: 3px 9px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 12px;
        }

        .program-card h6 {
            font-family: 'Fraunces', serif;
            font-size: 16.5px;
            margin: 0 0 6px;
        }

        .program-meta {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 14px;
        }

        .program-progress .top {
            display: flex;
            justify-content: space-between;
            font-size: 11.5px;
            color: var(--text-muted);
            margin-bottom: 5px;
        }

        /* partners */
        .partner-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        @media (max-width:1100px) {
            .partner-strip {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .partner-card {
            background: var(--surface);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 18px;
            text-align: center;
        }

        .partner-logo {
            width: 52px;
            height: 52px;
            margin: 0 auto 10px;
            border-radius: 50%;
            background: var(--zfi-green-100);
            color: var(--zfi-green-700);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        [data-theme="dark"] .partner-logo {
            background: rgba(255, 255, 255, .06);
            color: var(--zfi-gold-300);
        }

        .partner-card .pn {
            font-weight: 700;
            font-size: 13px;
        }

        .partner-card .pt {
            font-size: 11px;
            color: var(--text-muted);
        }

        /* activity feed */
        .feed-item {
            display: flex;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .feed-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .feed-dot {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--accent-tint);
            color: var(--accent-dark);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .feed-text {
            font-size: 13px;
        }

        .feed-time {
            font-size: 11px;
            color: var(--text-muted);
        }

        /* events widget */
        .event-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 11px 0;
            border-bottom: 1px dashed var(--border-color);
        }

        .event-item:last-child {
            border-bottom: none;
        }

        .event-date {
            width: 46px;
            text-align: center;
            background: var(--zfi-cream-100);
            border-radius: 10px;
            padding: 6px 0;
            flex-shrink: 0;
        }

        .event-date .d {
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-size: 16px;
            line-height: 1;
        }

        .event-date .m {
            font-size: 9.5px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .event-title {
            font-size: 13px;
            font-weight: 700;
        }

        .event-sub {
            font-size: 11.5px;
            color: var(--text-muted);
        }

        /* Customizer offcanvas */
        .swatch {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .swatch.active {
            border-color: var(--text-main);
        }

        .swatch i {
            color: #fff;
            font-size: 12px;
            opacity: 0;
        }

        .swatch.active i {
            opacity: 1;
        }

        .mode-toggle {
            display: flex;
            gap: 10px;
        }

        .mode-opt {
            flex: 1;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 14px 10px;
            text-align: center;
            cursor: pointer;
        }

        .mode-opt.active {
            border-color: var(--accent);
            background: var(--accent-tint);
        }

        .mode-opt i {
            font-size: 20px;
            display: block;
            margin-bottom: 6px;
        }

        /* footer */
        .app-footer {
            margin-top: 10px;
            padding: 18px 4px 6px;
            font-size: 12px;
            color: var(--text-muted);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            border-top: 1px solid var(--border-color);
        }

        /* mobile */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10, 20, 16, .5);
            z-index: 1025;
        }

        @media (max-width:991px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-w) !important;
            }

            body.sidebar-mobile-open .sidebar {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0 !important;
            }

            body.sidebar-mobile-open .sidebar-backdrop {
                display: block;
            }

            .search-box {
                display: none;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }

            .program-grid,
            .partner-strip {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width:560px) {

            .stat-grid,
            .program-grid,
            .partner-strip {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 18px 14px 40px;
            }
        }

        .fade-in {
            animation: fadeIn .5s ease both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
