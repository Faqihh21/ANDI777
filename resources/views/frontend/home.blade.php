<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ANDI777: Portal Gaming Online Terpercaya Indonesia 2026</title>
    <meta name="description" content="ANDI777 adalah portal gaming online terpercaya dengan slot, live casino, sports, fishing, dan banyak lagi. Daftar sekarang dan raih kemenangan besar!">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ==================== RESET & BASE ==================== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --gold: #f0c040;
            --gold-light: #ffe07a;
            --gold-dark: #c8960a;
            --bg-dark: #0d0d0f;
            --bg-card: #18181e;
            --bg-header: #111116;
            --bg-sidebar: #141418;
            --text-primary: #f0ece0;
            --text-muted: #8a8a9a;
            --accent: #f0c040;
            --red: #e83030;
            --green: #22c55e;
            --border: rgba(240,192,64,0.15);
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: #111; }
        ::-webkit-scrollbar-thumb { background: var(--gold-dark); border-radius: 2px; }

        /* ==================== HEADER ==================== */
        #main-header {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 56px;
            background: var(--bg-header);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 12px;
            z-index: 1000;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 20px rgba(0,0,0,0.6);
        }
        .hamburger-btn {
            background: none;
            border: none;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 8px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        .hamburger-btn:hover { background: rgba(240,192,64,0.1); }
        .hamburger-btn span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--gold);
            border-radius: 2px;
            transition: all 0.3s;
        }
        .hamburger-btn.active span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); }
        .hamburger-btn.active span:nth-child(2) { opacity: 0; }
        .hamburger-btn.active span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); }
        .logo-container a {
            display: flex;
            align-items: center;
            text-decoration: none;
        }
        .logo-text {
            font-size: 22px;
            font-weight: 900;
            background: linear-gradient(135deg, #f0c040, #fff5a0, #c8960a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }
        .logo-sub {
            font-size: 10px;
            color: var(--text-muted);
            letter-spacing: 3px;
            text-transform: uppercase;
            display: block;
            text-align: center;
        }
        .header-right { display: flex; gap: 8px; align-items: center; }
        .btn-login {
            background: transparent;
            border: 1.5px solid var(--gold);
            color: var(--gold);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: 1px;
            transition: all 0.2s;
        }
        .btn-login:hover { background: var(--gold); color: #000; }
        .btn-daftar {
            background: linear-gradient(135deg, #f0c040, #c8960a);
            border: none;
            color: #000;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 1px;
            transition: all 0.2s;
        }
        .btn-daftar:hover { transform: scale(1.05); box-shadow: 0 0 15px rgba(240,192,64,0.4); }

        /* ==================== SIDEBAR OVERLAY ==================== */
        #sidebar-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            z-index: 1100;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }
        #sidebar-overlay.active { opacity: 1; pointer-events: all; }

        /* ==================== SIDEBAR ==================== */
        #sidebar {
            position: fixed;
            top: 0; left: -280px;
            width: 280px;
            height: 100vh;
            background: var(--bg-sidebar);
            z-index: 1200;
            overflow-y: auto;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-right: 1px solid var(--border);
        }
        #sidebar.open { left: 0; }
        .sidebar-header {
            padding: 20px 16px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sidebar-close {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 20px;
            padding: 4px;
        }
        .sidebar-close:hover { color: var(--gold); }
        .sidebar-nav { padding: 8px 0; }
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .sidebar-nav a:hover { background: rgba(240,192,64,0.08); color: var(--gold); }
        .sidebar-nav a i { width: 20px; color: var(--gold); font-size: 15px; }
        .sidebar-nav .menu-section {
            padding: 12px 20px 4px;
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .sidebar-game-item { cursor: pointer; }
        .sidebar-game-item.has-children > a::after {
            content: '\f054';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            font-size: 10px;
            margin-left: auto;
            transition: transform 0.2s;
        }
        .sidebar-game-item.has-children.open > a::after { transform: rotate(90deg); }
        .sidebar-submenu {
            display: none;
            background: rgba(0,0,0,0.3);
        }
        .sidebar-submenu.open { display: block; }
        .sidebar-submenu a {
            padding-left: 52px;
            font-size: 13px;
            color: var(--text-muted);
        }
        .sidebar-submenu a:hover { color: var(--gold); }
        .badge-new {
            background: #22c55e;
            color: #000;
            font-size: 9px;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 8px;
            letter-spacing: 0.5px;
        }
        .badge-hot {
            background: #e83030;
            color: #fff;
            font-size: 9px;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 8px;
        }
        .badge-promo {
            background: var(--gold);
            color: #000;
            font-size: 9px;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 8px;
        }

        /* ==================== MAIN CONTENT ==================== */
        #main-content {
            margin-top: 56px;
            padding-bottom: 70px;
        }

        /* ==================== CAROUSEL BANNER ==================== */
        .banner-section {
            position: relative;
            overflow: hidden;
            background: #000;
        }
        .carousel-container {
            position: relative;
            width: 100%;
            overflow: hidden;
        }
        .carousel-track {
            display: flex;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .carousel-slide {
            min-width: 100%;
            position: relative;
        }
        .carousel-slide img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }
        .carousel-indicators {
            position: absolute;
            bottom: 8px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 5px;
            z-index: 10;
        }
        .carousel-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: rgba(255,255,255,0.4);
            cursor: pointer;
            transition: all 0.2s;
        }
        .carousel-dot.active { background: var(--gold); width: 18px; border-radius: 3px; }
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.5);
            border: none;
            color: white;
            width: 30px;
            height: 50px;
            cursor: pointer;
            z-index: 10;
            font-size: 14px;
            transition: background 0.2s;
        }
        .carousel-btn:hover { background: rgba(240,192,64,0.7); }
        .carousel-btn.prev { left: 0; border-radius: 0 4px 4px 0; }
        .carousel-btn.next { right: 0; border-radius: 4px 0 0 4px; }

        /* ==================== JACKPOT TICKER ==================== */
        .jackpot-bar {
            background: linear-gradient(135deg, #1a1500, #2a2000, #1a1500);
            border-top: 1px solid rgba(240,192,64,0.2);
            border-bottom: 1px solid rgba(240,192,64,0.2);
            padding: 8px 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            overflow: hidden;
        }
        .jackpot-label {
            background: var(--gold);
            color: #000;
            font-size: 10px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 12px;
            white-space: nowrap;
            letter-spacing: 0.5px;
        }
        .jackpot-ticker {
            display: flex;
            gap: 24px;
            overflow: hidden;
            flex: 1;
        }
        .jackpot-item {
            display: flex;
            gap: 8px;
            white-space: nowrap;
            font-size: 12px;
            animation: marquee 18s linear infinite;
        }
        .jackpot-provider {
            color: var(--text-muted);
            font-weight: 500;
        }
        .jackpot-amount {
            color: var(--gold);
            font-weight: 700;
            font-size: 13px;
        }
        @keyframes marquee {
            0% { transform: translateX(100vw); }
            100% { transform: translateX(-200%); }
        }

        /* ==================== ACTION BUTTONS ==================== */
        .action-buttons {
            display: flex;
            gap: 10px;
            padding: 14px 12px;
            background: var(--bg-card);
        }
        .action-buttons a {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            letter-spacing: 1px;
            transition: all 0.2s;
        }
        .btn-action-login {
            background: transparent;
            border: 1.5px solid var(--gold);
            color: var(--gold);
        }
        .btn-action-login:hover { background: rgba(240,192,64,0.1); }
        .btn-action-daftar {
            background: linear-gradient(135deg, #f0c040, #c8960a);
            color: #000;
            border: none;
        }
        .btn-action-daftar:hover { box-shadow: 0 0 20px rgba(240,192,64,0.5); transform: scale(1.02); }

        /* ==================== GAME MENU HORIZONTAL ==================== */
        .game-menu-section {
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .game-menu-scroll {
            display: flex;
            overflow-x: auto;
            gap: 4px;
            padding: 10px 8px;
            scrollbar-width: none;
        }
        .game-menu-scroll::-webkit-scrollbar { display: none; }
        .game-menu-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
            padding: 8px 12px;
            min-width: 68px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s;
            border: 1.5px solid transparent;
            background: rgba(255,255,255,0.03);
        }
        .game-menu-item:hover, .game-menu-item.active {
            background: rgba(240,192,64,0.1);
            border-color: rgba(240,192,64,0.4);
        }
        .game-menu-item.active .game-icon-wrap { color: var(--gold); }
        .game-menu-item.active .game-cat-label { color: var(--gold); }
        .game-icon-wrap {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--text-muted);
            transition: color 0.2s;
        }
        .game-icon-wrap i { font-size: 20px; }
        .game-cat-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            white-space: nowrap;
            letter-spacing: 0.3px;
        }

        /* ==================== PROVIDERS GRID ==================== */
        .providers-section {
            padding: 12px;
        }
        .providers-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }
        .provider-card {
            position: relative;
            background: var(--bg-card);
            border-radius: 10px;
            overflow: hidden;
            aspect-ratio: 4/3;
            cursor: pointer;
            border: 1px solid var(--border);
            transition: all 0.25s;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .provider-card:hover {
            border-color: rgba(240,192,64,0.5);
            transform: scale(1.02);
            box-shadow: 0 4px 20px rgba(240,192,64,0.2);
        }
        .provider-card-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 10px;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1c1c24, #242430);
            gap: 6px;
        }
        .provider-icon {
            font-size: 24px;
            color: var(--gold);
        }
        .provider-name-text {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-primary);
            text-align: center;
            letter-spacing: 0.3px;
        }
        .provider-badge {
            position: absolute;
            top: 6px;
            right: 6px;
        }

        /* ==================== HOT GAMES ==================== */
        .section-title {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 14px 12px 10px;
            font-size: 14px;
            font-weight: 700;
            color: var(--gold);
        }
        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        .section-title i { font-size: 16px; }
        .hotgames-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            padding: 0 12px 12px;
        }
        .hotgame-card {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            border: 1px solid var(--border);
            transition: all 0.25s;
            background: var(--bg-card);
            aspect-ratio: 16/9;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hotgame-card:hover {
            border-color: rgba(240,192,64,0.5);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.6);
        }
        .hotgame-inner {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1a1a24, #0f0f1a);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 12px;
        }
        .hotgame-icon { font-size: 28px; color: var(--gold); }
        .hotgame-name {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-primary);
            text-align: center;
        }
        .hotgame-provider {
            font-size: 10px;
            color: var(--text-muted);
        }
        .hotgame-overlay {
            position: absolute;
            inset: 0;
            background: rgba(240,192,64,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .hotgame-card:hover .hotgame-overlay { opacity: 1; }
        .play-btn {
            background: var(--gold);
            color: #000;
            border: none;
            border-radius: 20px;
            padding: 6px 20px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        /* ==================== TOGEL RESULTS ==================== */
        .togel-section { padding: 0 12px 14px; }
        .togel-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }
        .togel-card {
            background: var(--bg-card);
            border-radius: 10px;
            border: 1px solid var(--border);
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s;
        }
        .togel-card:hover {
            border-color: rgba(240,192,64,0.4);
            transform: translateY(-1px);
        }
        .togel-header {
            background: linear-gradient(135deg, #2a1f00, #1a1300);
            padding: 8px 8px 6px;
            border-bottom: 1px solid var(--border);
        }
        .togel-name {
            font-size: 10px;
            font-weight: 700;
            color: var(--gold);
            text-align: center;
        }
        .togel-body {
            padding: 8px;
            text-align: center;
        }
        .togel-result-num {
            font-size: 20px;
            font-weight: 900;
            color: var(--gold);
            letter-spacing: 2px;
        }
        .togel-date {
            font-size: 9px;
            color: var(--text-muted);
            margin-top: 4px;
        }
        .togel-time {
            font-size: 9px;
            color: var(--text-muted);
        }

        /* ==================== BANK SECTION ==================== */
        .bank-section {
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            padding: 14px 12px;
        }
        .bank-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
            text-align: center;
        }
        .bank-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }
        .bank-item {
            background: #1e1e26;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s;
        }
        .bank-item:hover { border-color: var(--gold); color: var(--gold); }
        .bank-indicator {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 6px rgba(34,197,94,0.6);
        }

        /* ==================== FOOTER ==================== */
        footer.main-footer {
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            padding: 16px;
            text-align: center;
        }
        footer.main-footer p {
            font-size: 12px;
            color: var(--text-muted);
        }
        footer.main-footer a {
            color: var(--gold);
            text-decoration: none;
        }

        /* ==================== MOBILE BOTTOM NAV ==================== */
        #bottom-nav {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            height: 62px;
            background: var(--bg-header);
            border-top: 1px solid var(--border);
            display: flex;
            z-index: 900;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.5);
        }
        .bottom-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 0.3px;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            background: none;
        }
        .bottom-nav-item:hover, .bottom-nav-item.active {
            color: var(--gold);
        }
        .bottom-nav-item i {
            font-size: 18px;
        }
        .bottom-nav-item.active i { color: var(--gold); }

        /* ==================== LOGIN MODAL ==================== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
            padding: 20px;
        }
        .modal-overlay.active { opacity: 1; pointer-events: all; }
        .modal-box {
            background: #1a1a22;
            border: 1px solid var(--border);
            border-radius: 16px;
            width: 100%;
            max-width: 360px;
            overflow: hidden;
            transform: scale(0.9);
            transition: transform 0.3s;
            box-shadow: 0 20px 60px rgba(0,0,0,0.8);
        }
        .modal-overlay.active .modal-box { transform: scale(1); }
        .modal-header {
            background: linear-gradient(135deg, #2a2000, #1a1500);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }
        .modal-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--gold);
            letter-spacing: 1px;
        }
        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 20px;
            line-height: 1;
        }
        .modal-close:hover { color: var(--gold); }
        .modal-body { padding: 24px 20px; }
        .form-group { margin-bottom: 16px; }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }
        .form-input {
            width: 100%;
            background: #0e0e14;
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 10px 14px;
            color: var(--text-primary);
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-input:focus { border-color: var(--gold); }
        .form-input::placeholder { color: rgba(255,255,255,0.2); }
        .input-wrap { position: relative; }
        .show-pw-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
        }
        .captcha-row { display: flex; gap: 10px; }
        .captcha-row .form-input { flex: 1; }
        .captcha-box {
            background: #fff;
            border-radius: 8px;
            width: 90px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        .captcha-img {
            width: 90px;
            height: 42px;
            background: linear-gradient(135deg, #e0e0e0, #ccc);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 900;
            color: #333;
            letter-spacing: 6px;
            border-radius: 8px;
            font-style: italic;
            user-select: none;
        }
        .btn-submit-login {
            width: 100%;
            background: linear-gradient(135deg, #f0c040, #c8960a);
            border: none;
            border-radius: 8px;
            color: #000;
            font-size: 14px;
            font-weight: 700;
            padding: 12px;
            cursor: pointer;
            letter-spacing: 1px;
            transition: all 0.2s;
            margin-top: 8px;
        }
        .btn-submit-login:hover {
            box-shadow: 0 0 20px rgba(240,192,64,0.5);
            transform: translateY(-1px);
        }

        /* ==================== FLOATING CONTACT ==================== */
        #floating-contact {
            position: fixed;
            bottom: 80px;
            right: 12px;
            z-index: 800;
            display: flex;
            flex-direction: column;
            gap: 8px;
            align-items: flex-end;
        }
        .float-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
            transition: all 0.2s;
            text-decoration: none;
        }
        .float-btn:hover { transform: scale(1.1); }
        .float-btn.telegram { background: linear-gradient(135deg, #0088cc, #006eb3); color: white; }
        .float-btn.livechat { background: linear-gradient(135deg, #f0c040, #c8960a); color: #000; }
        .float-btn.whatsapp { background: linear-gradient(135deg, #25d366, #128c7e); color: white; }

        /* ==================== SCROLL ANIMATIONS ==================== */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s, transform 0.5s;
        }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        /* ==================== PROMO MARQUEE ==================== */
        .promo-bar {
            background: #0f0f00;
            border-bottom: 1px solid rgba(240,192,64,0.15);
            padding: 6px 0;
            overflow: hidden;
        }
        .promo-text {
            display: inline-flex;
            gap: 60px;
            white-space: nowrap;
            animation: promo-scroll 25s linear infinite;
            font-size: 11px;
            color: var(--gold);
        }
        .promo-text i { color: var(--red); }
        @keyframes promo-scroll {
            0% { transform: translateX(100vw); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>
<body>

<!-- ==================== SIDEBAR OVERLAY ==================== -->
<div id="sidebar-overlay" onclick="closeSidebar()"></div>

<!-- ==================== SIDEBAR ==================== -->
<div id="sidebar">
    <div class="sidebar-header">
        <span class="logo-text" style="font-size:18px;">ANDI777</span>
        <button class="sidebar-close" onclick="closeSidebar()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <nav class="sidebar-nav">
        <a href="#"><i class="fas fa-home"></i> Home</a>
        <a href="#" style="color:var(--gold); font-weight:700;"><i class="fas fa-gift"></i> PROMO !!! <span class="badge-hot" style="margin-left:auto">HOT</span></a>

        <div class="menu-section">GAME KATEGORI</div>

        <!-- Slot -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-dice-five"></i> Slot <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">PragmaticPlay <span class="badge-promo">Promo</span></a>
                <a href="#">PGSoft</a>
                <a href="#">Playtech</a>
                <a href="#">FatPanda</a>
                <a href="#">Joker <span class="badge-promo">Promo</span></a>
                <a href="#">SpadeGaming <span class="badge-promo">Promo</span></a>
                <a href="#">Habanero</a>
                <a href="#">GGSoft <span class="badge-new">NEW</span></a>
                <a href="#">JILI</a>
                <a href="#">JDB</a>
                <a href="#">CQ9</a>
                <a href="#">Hacksaw</a>
                <a href="#">Microgaming</a>
                <a href="#">BNG <span class="badge-new">NEW</span></a>
                <a href="#">SimplePlay <span class="badge-new">NEW</span></a>
            </div>
        </div>

        <!-- Live Casino -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-table"></i> Live Casino <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">PragmaticPlay</a>
                <a href="#">AESexy <span class="badge-hot">Hot</span></a>
                <a href="#">Trillion</a>
                <a href="#">Miki</a>
                <a href="#">Playtech <span class="badge-hot">Hot</span></a>
                <a href="#">WM</a>
                <a href="#">SA</a>
                <a href="#">DreamGaming</a>
            </div>
        </div>

        <!-- Sports -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-football-ball"></i> Sports <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">SBO</a>
                <a href="#">CMD</a>
                <a href="#">Saba</a>
            </div>
        </div>

        <!-- Fishing -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-fish"></i> Fishing <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">Joker</a>
                <a href="#">FastSpin</a>
                <a href="#">CQ9</a>
                <a href="#">JILI</a>
                <a href="#">SimplePlay <span class="badge-new">NEW</span></a>
            </div>
        </div>

        <!-- Crash Game -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-rocket"></i> Crash Game <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">PragmaticPlay</a>
                <a href="#">Joker</a>
                <a href="#">JILI</a>
                <a href="#">Microgaming</a>
            </div>
        </div>

        <!-- Bingo -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-th"></i> Bingo <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">Gemini <span class="badge-new">NEW</span></a>
            </div>
        </div>

        <!-- DD & Togel -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-ticket-alt"></i> DD & Togel <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">Togel</a>
            </div>
        </div>

        <!-- Sabung Ayam -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-feather-alt"></i> SabungAyam <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">SV388</a>
                <a href="#">GA28</a>
                <a href="#">WS168</a>
            </div>
        </div>

        <!-- E-Sports -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-gamepad"></i> E-Sports <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">TFGaming</a>
            </div>
        </div>

        <!-- Arcade -->
        <div class="sidebar-game-item has-children" onclick="toggleSubMenu(this)">
            <a href="#"><i class="fas fa-star"></i> Arcade <i class="fas fa-caret-down" style="margin-left:auto; font-size:11px;"></i></a>
            <div class="sidebar-submenu">
                <a href="#">PragmaticPlay</a>
                <a href="#">PGSoft</a>
                <a href="#">JILI</a>
                <a href="#">Microgaming</a>
                <a href="#">CQ9</a>
            </div>
        </div>

        <div style="margin-top:8px; border-top:1px solid var(--border);"></div>
        <a href="#" style="color:var(--gold);"><i class="fas fa-trophy"></i> World Cup 2026</a>
        <a href="#"><i class="fas fa-desktop"></i> Versi Desktop</a>
    </nav>
</div>

<!-- ==================== HEADER ==================== -->
<header id="main-header">
    <button class="hamburger-btn" id="hamburger-btn" onclick="openSidebar()">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <div class="logo-container">
        <a href="#">
            <div style="text-align:center;">
                <span class="logo-text">ANDI777</span>
                <span class="logo-sub">GAMING</span>
            </div>
        </a>
    </div>
    <div class="header-right">
        @auth
            <div class="user-logged-info" style="display: flex; align-items: center; gap: 10px;">
                <a href="/dashboard" class="avatar-link" style="text-decoration: none;" title="Ke Dashboard Akun">
                    <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #f0c040, #c8960a); color: #000; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 800;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </a>
                <div class="header-balance-wrap" style="text-align: right; display: flex; flex-direction: column;">
                    <span style="font-size: 8px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Saldo</span>
                    <span style="font-size: 13px; font-weight: 700; color: var(--gold);">IDR 50.000</span>
                </div>
                <!-- Logout Form and Button -->
                <form method="POST" action="{{ route('logout') }}" id="logout-form-header" style="display: none;">
                    @csrf
                </form>
                <button class="logout-btn-header" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();" style="background: none; border: none; color: var(--red); cursor: pointer; padding: 4px; font-size: 14px;" title="Keluar">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </div>
        @else
            <button class="btn-login" onclick="openLoginModal()">LOGIN</button>
            <a href="/daftar" class="btn-daftar">DAFTAR</a>
        @endauth
    </div>
</header>

<!-- ==================== MAIN CONTENT ==================== -->
<div id="main-content">

    <!-- PROMO TICKER -->
    <div class="promo-bar">
        <div class="promo-text">
            <span><i class="fas fa-fire"></i> Selamat Datang di ANDI777 - Platform Gaming Online Terpercaya Indonesia!</span>
            <span><i class="fas fa-star"></i> Bonus New Member 100% - Daftar Sekarang!</span>
            <span><i class="fas fa-gift"></i> Cashback Mingguan Hingga 10%</span>
            <span><i class="fas fa-crown"></i> Jackpot Terbesar - Raih Kemenangan Anda!</span>
            <span><i class="fas fa-bolt"></i> Deposit & Withdraw 24 Jam</span>
        </div>
    </div>

    @auth
    <!-- GREETING BAR FOR LOGGED-IN USERS -->
    <div style="background: linear-gradient(135deg, #1a1500, #2a2000); border-bottom: 1px solid rgba(240,192,64,0.2); padding: 8px 16px; display: flex; align-items: center; justify-content: space-between;">
        <span style="font-size: 12px; color: var(--gold); font-weight: 600;">
            <i class="fas fa-star" style="margin-right: 6px;"></i>
            Selamat datang, <strong>{{ Auth::user()->name }}</strong>!
        </span>
        <a href="/dashboard" style="font-size: 11px; color: var(--text-muted); text-decoration: none; display: flex; align-items: center; gap: 4px;">
            <i class="fas fa-wallet"></i> Akun & Saldo
        </a>
    </div>
    @endauth

    <!-- BANNER CAROUSEL -->
    <section class="banner-section fade-in">
        <div class="carousel-container" id="banner-carousel">
            <div class="carousel-track" id="carousel-track">
                <div class="carousel-slide">
                    <div style="width:100%; height:180px; background:linear-gradient(135deg, #1a1000, #3a2800, #1a1000); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px;">
                        <div style="font-size:36px;">🎰</div>
                        <div style="font-size:18px; font-weight:900; color:#f0c040; text-align:center;">BONUS NEW MEMBER</div>
                        <div style="font-size:32px; font-weight:900; color:#fff; text-align:center;">100%</div>
                        <div style="font-size:12px; color:#c8a020; letter-spacing:2px;">DAFTAR SEKARANG</div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div style="width:100%; height:180px; background:linear-gradient(135deg, #000a30, #001560, #000a30); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px;">
                        <div style="font-size:36px;">⚽</div>
                        <div style="font-size:18px; font-weight:900; color:#f0c040; text-align:center;">WORLD CUP 2026</div>
                        <div style="font-size:14px; font-weight:600; color:#fff; text-align:center;">Pasang Taruhan Sekarang!</div>
                        <div style="font-size:12px; color:#8898c8; letter-spacing:1px;">SPORTS BETTING</div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div style="width:100%; height:180px; background:linear-gradient(135deg, #1a0030, #300060, #1a0030); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px;">
                        <div style="font-size:36px;">🎲</div>
                        <div style="font-size:18px; font-weight:900; color:#c882ff; text-align:center;">LIVE CASINO</div>
                        <div style="font-size:14px; font-weight:600; color:#fff; text-align:center;">Dealer Cantik 24 Jam</div>
                        <div style="font-size:12px; color:#9060b0; letter-spacing:1px;">PRAGMATICPLAY · PLAYTECH</div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div style="width:100%; height:180px; background:linear-gradient(135deg, #001a08, #002a10, #001a08); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px;">
                        <div style="font-size:36px;">🐟</div>
                        <div style="font-size:18px; font-weight:900; color:#60ff88; text-align:center;">FISHING FRENZY</div>
                        <div style="font-size:14px; font-weight:600; color:#fff; text-align:center;">Jackpot Setiap Hari!</div>
                        <div style="font-size:12px; color:#30a850; letter-spacing:1px;">JOKER · CQ9 · JILI</div>
                    </div>
                </div>
                <div class="carousel-slide">
                    <div style="width:100%; height:180px; background:linear-gradient(135deg, #300000, #600000, #300000); display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px;">
                        <div style="font-size:36px;">🎁</div>
                        <div style="font-size:18px; font-weight:900; color:#ff6060; text-align:center;">CASHBACK MINGGUAN</div>
                        <div style="font-size:32px; font-weight:900; color:#fff; text-align:center;">10%</div>
                        <div style="font-size:12px; color:#c04040; letter-spacing:2px;">KLAIM SEKARANG</div>
                    </div>
                </div>
            </div>
            <button class="carousel-btn prev" onclick="prevSlide()"><i class="fas fa-chevron-left"></i></button>
            <button class="carousel-btn next" onclick="nextSlide()"><i class="fas fa-chevron-right"></i></button>
            <div class="carousel-indicators" id="carousel-dots"></div>
        </div>
    </section>

    <!-- JACKPOT TICKER -->
    <div class="jackpot-bar fade-in">
        <div class="jackpot-label"><i class="fas fa-trophy"></i> JACKPOT</div>
        <div class="jackpot-ticker">
            <div class="jackpot-item">
                <span class="jackpot-provider">Joker</span>
                <span class="jackpot-amount">IDR 1.077.473.973</span>
            </div>
            <div class="jackpot-item" style="animation-delay:3s">
                <span class="jackpot-provider">PragmaticPlay</span>
                <span class="jackpot-amount">IDR 850.231.500</span>
            </div>
            <div class="jackpot-item" style="animation-delay:6s">
                <span class="jackpot-provider">PGSoft</span>
                <span class="jackpot-amount">IDR 672.089.200</span>
            </div>
            <div class="jackpot-item" style="animation-delay:9s">
                <span class="jackpot-provider">Playtech</span>
                <span class="jackpot-amount">IDR 445.717.800</span>
            </div>
        </div>
    </div>

    <!-- ACTION BUTTONS -->
    <div class="action-buttons fade-in">
        @auth
            <a href="#" class="btn-action-daftar" style="flex:1; background: linear-gradient(135deg, #f0c040, #c8960a); color: #000; font-weight: 800;">
                <i class="fas fa-gamepad"></i> MULAI BERMAIN
            </a>
            <a href="/dashboard" class="btn-action-login" style="flex:1;">
                <i class="fas fa-wallet"></i> AKUN SAYA
            </a>
        @else
            <a href="#" class="btn-action-login" onclick="openLoginModal(); return false;">
                <i class="fas fa-sign-in-alt"></i> LOGIN
            </a>
            <a href="/daftar" class="btn-action-daftar">
                <i class="fas fa-user-plus"></i> DAFTAR
            </a>
        @endauth
    </div>

    <!-- GAME MENU HORIZONTAL -->
    <div class="game-menu-section fade-in">
        <div class="game-menu-scroll" id="game-menu-scroll">
            <div class="game-menu-item active" data-category="slot" onclick="selectCategory(this, 'slot')">
                <div class="game-icon-wrap"><i class="fas fa-dice-five"></i></div>
                <span class="game-cat-label">Slot</span>
            </div>
            <div class="game-menu-item" data-category="ddtogel" onclick="selectCategory(this, 'ddtogel')">
                <div class="game-icon-wrap"><i class="fas fa-ticket-alt"></i></div>
                <span class="game-cat-label">DD & Togel</span>
            </div>
            <div class="game-menu-item" data-category="livecasino" onclick="selectCategory(this, 'livecasino')">
                <div class="game-icon-wrap"><i class="fas fa-table"></i></div>
                <span class="game-cat-label">Live Casino</span>
            </div>
            <div class="game-menu-item" data-category="sports" onclick="selectCategory(this, 'sports')">
                <div class="game-icon-wrap"><i class="fas fa-football-ball"></i></div>
                <span class="game-cat-label">Sports</span>
            </div>
            <div class="game-menu-item" data-category="sabungayam" onclick="selectCategory(this, 'sabungayam')">
                <div class="game-icon-wrap"><i class="fas fa-feather-alt"></i></div>
                <span class="game-cat-label">SabungAyam</span>
            </div>
            <div class="game-menu-item" data-category="esports" onclick="selectCategory(this, 'esports')">
                <div class="game-icon-wrap"><i class="fas fa-gamepad"></i></div>
                <span class="game-cat-label">E-Sports</span>
            </div>
            <div class="game-menu-item" data-category="fishing" onclick="selectCategory(this, 'fishing')">
                <div class="game-icon-wrap"><i class="fas fa-fish"></i></div>
                <span class="game-cat-label">Fishing</span>
            </div>
            <div class="game-menu-item" data-category="crashgame" onclick="selectCategory(this, 'crashgame')">
                <div class="game-icon-wrap"><i class="fas fa-rocket"></i></div>
                <span class="game-cat-label">Crash Game</span>
            </div>
            <div class="game-menu-item" data-category="bingo" onclick="selectCategory(this, 'bingo')">
                <div class="game-icon-wrap"><i class="fas fa-th"></i></div>
                <span class="game-cat-label">Bingo</span>
            </div>
            <div class="game-menu-item" data-category="arcade" onclick="selectCategory(this, 'arcade')">
                <div class="game-icon-wrap"><i class="fas fa-star"></i></div>
                <span class="game-cat-label">Arcade</span>
            </div>
        </div>

        <!-- Providers Grid (changes by category) -->
        <div class="providers-section" id="providers-section">
            <!-- Slot providers (default) -->
            <div class="providers-grid" id="providers-grid">
                <div class="provider-card" onclick="window.location.href='/games/pragmaticplay'">
                    <div class="provider-card-inner">
                        <i class="fas fa-gem provider-icon"></i>
                        <span class="provider-name-text">PragmaticPlay</span>
                    </div>
                    <div class="provider-badge"><span class="badge-promo">Promo</span></div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games/pgsoft'">
                    <div class="provider-card-inner">
                        <i class="fas fa-paw provider-icon"></i>
                        <span class="provider-name-text">PGSoft</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games/playtech'">
                    <div class="provider-card-inner">
                        <i class="fas fa-play-circle provider-icon"></i>
                        <span class="provider-name-text">Playtech</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games/fatpanda'">
                    <div class="provider-card-inner">
                        <i class="fas fa-dragon provider-icon"></i>
                        <span class="provider-name-text">FatPanda</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games/joker'">
                    <div class="provider-card-inner">
                        <i class="fas fa-jedi provider-icon"></i>
                        <span class="provider-name-text">Joker</span>
                    </div>
                    <div class="provider-badge"><span class="badge-promo">Promo</span></div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games/spadegaming'">
                    <div class="provider-card-inner">
                        <i class="fas fa-spade provider-icon"></i>
                        <span class="provider-name-text">SpadeGaming</span>
                    </div>
                    <div class="provider-badge"><span class="badge-promo">Promo</span></div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games'">
                    <div class="provider-card-inner">
                        <i class="fas fa-pepper-hot provider-icon"></i>
                        <span class="provider-name-text">Habanero</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games'">
                    <div class="provider-card-inner">
                        <i class="fas fa-globe provider-icon"></i>
                        <span class="provider-name-text">GGSoft</span>
                    </div>
                    <div class="provider-badge"><span class="badge-new">NEW</span></div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games'">
                    <div class="provider-card-inner">
                        <i class="fas fa-bolt provider-icon"></i>
                        <span class="provider-name-text">JILI</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games'">
                    <div class="provider-card-inner">
                        <i class="fas fa-coins provider-icon"></i>
                        <span class="provider-name-text">JDB</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='/games'">
                    <div class="provider-card-inner">
                        <i class="fas fa-cube provider-icon"></i>
                        <span class="provider-name-text">CQ9</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='#'">
                    <div class="provider-card-inner">
                        <i class="fas fa-saw provider-icon" style="font-size:20px;"></i>
                        <span class="provider-name-text">Hacksaw</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='#'">
                    <div class="provider-card-inner">
                        <i class="fas fa-microchip provider-icon"></i>
                        <span class="provider-name-text">Microgaming</span>
                    </div>
                </div>
                <div class="provider-card" onclick="window.location.href='#'">
                    <div class="provider-card-inner">
                        <i class="fas fa-fire provider-icon"></i>
                        <span class="provider-name-text">FastSpin</span>
                    </div>
                    <div class="provider-badge"><span class="badge-promo">Promo</span></div>
                </div>
                <div class="provider-card" onclick="window.location.href='#'">
                    <div class="provider-card-inner">
                        <i class="fas fa-robot provider-icon"></i>
                        <span class="provider-name-text">BNG</span>
                    </div>
                    <div class="provider-badge"><span class="badge-new">NEW</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- HOT GAMES SECTION -->
    <div class="fade-in">
        <div class="section-title">
            <i class="fas fa-fire" style="color:var(--red);"></i> HOT GAMES
        </div>
        <div class="hotgames-grid">
            <div class="hotgame-card" onclick="window.location.href='/game/play/pragmaticplay/vs20olympgate'" style="cursor:pointer;">
                <div class="hotgame-inner">
                    <div class="hotgame-icon">🏛️</div>
                    <div class="hotgame-name">Gates of Olympus 1000</div>
                    <div class="hotgame-provider">PragmaticPlay</div>
                </div>
                <div class="hotgame-overlay">
                    <button class="play-btn">▶ MAIN</button>
                </div>
            </div>
            <div class="hotgame-card" onclick="window.location.href='/game/play/pragmaticplay/vs20starlight'" style="cursor:pointer;">
                <div class="hotgame-inner">
                    <div class="hotgame-icon">⭐</div>
                    <div class="hotgame-name">Starlight Princess 1000</div>
                    <div class="hotgame-provider">PragmaticPlay</div>
                </div>
                <div class="hotgame-overlay">
                    <button class="play-btn">▶ MAIN</button>
                </div>
            </div>
            <div class="hotgame-card" onclick="window.location.href='/game/play/pragmaticplay/vs20fruitsweets'" style="cursor:pointer;">
                <div class="hotgame-inner">
                    <div class="hotgame-icon">🍬</div>
                    <div class="hotgame-name">Sweet Bonanza 1000</div>
                    <div class="hotgame-provider">PragmaticPlay</div>
                </div>
                <div class="hotgame-overlay">
                    <button class="play-btn">▶ MAIN</button>
                </div>
            </div>
            <div class="hotgame-card" onclick="window.location.href='/game/play/pgsoft/mahjong-ways'" style="cursor:pointer;">
                <div class="hotgame-inner">
                    <div class="hotgame-icon">🀄</div>
                    <div class="hotgame-name">Mahjong Ways</div>
                    <div class="hotgame-provider">PGSoft</div>
                </div>
                <div class="hotgame-overlay">
                    <button class="play-btn">▶ MAIN</button>
                </div>
            </div>
            <div class="hotgame-card" onclick="window.location.href='/game/play/pgsoft/mahjong-ways-2'" style="cursor:pointer;">
                <div class="hotgame-inner">
                    <div class="hotgame-icon">🚀</div>
                    <div class="hotgame-name">Mahjong Ways 2</div>
                    <div class="hotgame-provider">PGSoft</div>
                </div>
                <div class="hotgame-overlay">
                    <button class="play-btn">▶ MAIN</button>
                </div>
            </div>
            <div class="hotgame-card" onclick="window.location.href='/game/play/pragmaticplay/vs20sugarrush'" style="cursor:pointer;">
                <div class="hotgame-inner">
                    <div class="hotgame-icon">🎯</div>
                    <div class="hotgame-name">Sugar Rush 1000</div>
                    <div class="hotgame-provider">PragmaticPlay</div>
                </div>
                <div class="hotgame-overlay">
                    <button class="play-btn">▶ MAIN</button>
                </div>
            </div>
            <div class="hotgame-card" onclick="window.location.href='/game/play/pragmaticplay/vs20doghouse'" style="cursor:pointer;">
                <div class="hotgame-inner">
                    <div class="hotgame-icon">🎰</div>
                    <div class="hotgame-name">The Dog House</div>
                    <div class="hotgame-provider">PragmaticPlay</div>
                </div>
                <div class="hotgame-overlay">
                    <button class="play-btn">▶ MAIN</button>
                </div>
            </div>
            <div class="hotgame-card" onclick="window.location.href='/game/play/pragmaticplay/vs20olympgate'" style="cursor:pointer;">
                <div class="hotgame-inner">
                    <div class="hotgame-icon">🏛️</div>
                    <div class="hotgame-name">Gates of Olympus</div>
                    <div class="hotgame-provider">PragmaticPlay</div>
                </div>
                <div class="hotgame-overlay">
                    <button class="play-btn">▶ MAIN</button>
                </div>
            </div>
        </div>
    </div>

    <!-- TOGEL RESULTS -->
    <div class="fade-in">
        <div class="section-title">
            <i class="fas fa-ticket-alt"></i> HASIL TOGEL
        </div>
        <div class="togel-section">
            <div class="togel-grid">
                <div class="togel-card">
                    <div class="togel-header">
                        <div class="togel-name">NamphoPools</div>
                    </div>
                    <div class="togel-body">
                        <div class="togel-result-num">7374</div>
                        <div class="togel-date">04/07/2026</div>
                        <div class="togel-time">06.50-07.00</div>
                    </div>
                </div>
                <div class="togel-card">
                    <div class="togel-header">
                        <div class="togel-name">Sino Pools</div>
                    </div>
                    <div class="togel-body">
                        <div class="togel-result-num">8063</div>
                        <div class="togel-date">04/07/2026</div>
                        <div class="togel-time">11.50-12.00</div>
                    </div>
                </div>
                <div class="togel-card">
                    <div class="togel-header">
                        <div class="togel-name">Singapore</div>
                    </div>
                    <div class="togel-body">
                        <div class="togel-result-num">8372</div>
                        <div class="togel-date">02/07/2026</div>
                        <div class="togel-time">17.25-17.40</div>
                    </div>
                </div>
                <div class="togel-card">
                    <div class="togel-header">
                        <div class="togel-name">Tokyo Pool</div>
                    </div>
                    <div class="togel-body">
                        <div class="togel-result-num">9479</div>
                        <div class="togel-date">03/07/2026</div>
                        <div class="togel-time">18.30-18.45</div>
                    </div>
                </div>
                <div class="togel-card">
                    <div class="togel-header">
                        <div class="togel-name">Hongkong</div>
                    </div>
                    <div class="togel-body">
                        <div class="togel-result-num">2581</div>
                        <div class="togel-date">04/07/2026</div>
                        <div class="togel-time">21.00-22.00</div>
                    </div>
                </div>
                <div class="togel-card">
                    <div class="togel-header">
                        <div class="togel-name">Sydney</div>
                    </div>
                    <div class="togel-body">
                        <div class="togel-result-num">6394</div>
                        <div class="togel-date">04/07/2026</div>
                        <div class="togel-time">13.50-14.00</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BANK / PAYMENT SECTION -->
    <div class="bank-section fade-in">
        <div class="bank-title">Metode Pembayaran</div>
        <div class="bank-grid">
            <div class="bank-item"><div class="bank-indicator"></div>BCA</div>
            <div class="bank-item"><div class="bank-indicator"></div>BNI</div>
            <div class="bank-item"><div class="bank-indicator"></div>BRI</div>
            <div class="bank-item"><div class="bank-indicator"></div>Mandiri</div>
            <div class="bank-item"><div class="bank-indicator"></div>Danamon</div>
            <div class="bank-item"><div class="bank-indicator"></div>BTPN</div>
            <div class="bank-item"><div class="bank-indicator"></div>Jago</div>
            <div class="bank-item"><div class="bank-indicator"></div>Dana</div>
            <div class="bank-item"><div class="bank-indicator"></div>GoPay</div>
            <div class="bank-item"><div class="bank-indicator"></div>OVO</div>
            <div class="bank-item"><div class="bank-indicator"></div>ShopeePay</div>
            <div class="bank-item"><div class="bank-indicator"></div>LinkAja</div>
            <div class="bank-item"><div class="bank-indicator"></div>QRIS</div>
            <div class="bank-item"><div class="bank-indicator"></div>Telkomsel</div>
            <div class="bank-item"><div class="bank-indicator"></div>XL Pulsa</div>
        </div>
    </div>

    <!-- SEO ARTICLE -->
    <div style="padding:16px 14px; background:var(--bg-dark);" class="fade-in">
        <h1 style="font-size:15px; font-weight:700; color:var(--gold); margin-bottom:10px; text-align:justify;">
            ANDI777 : Platform Game Online Super Seru 2026
        </h1>
        <p style="font-size:12px; color:var(--text-muted); line-height:1.7; text-align:justify; margin-bottom:10px;">
            ANDI777 hadir sebagai platform gaming online terpercaya dengan berbagai pilihan permainan menarik. Nikmati Slot, Live Casino, Sports Betting, Fishing, dan masih banyak lagi dengan tampilan yang ringan, cepat, dan nyaman digunakan di perangkat mobile maupun desktop.
        </p>
        <h2 style="font-size:13px; font-weight:700; color:var(--text-primary); margin-bottom:8px; text-align:justify;">
            Keunggulan Bermain di ANDI777
        </h2>
        <p style="font-size:12px; color:var(--text-muted); line-height:1.7; text-align:justify;">
            Dengan didukung provider terbaik dunia seperti PragmaticPlay, PGSoft, Playtech, dan puluhan provider lainnya, ANDI777 memberikan pengalaman bermain yang fair dan menguntungkan. Proses deposit dan withdraw cepat 24 jam melalui berbagai metode pembayaran termasuk QRIS, e-wallet, dan transfer bank.
        </p>
    </div>

    <!-- FOOTER -->
    <footer class="main-footer fade-in">
        <p>© 2026 <a href="#">ANDI777</a> - All Rights Reserved</p>
        <p style="margin-top:4px; font-size:10px; color:rgba(138,138,154,0.6);">18+ | Bermain dengan bijak</p>
    </footer>

</div>

<!-- ==================== BOTTOM NAVIGATION ==================== -->
<nav id="bottom-nav">
    <a href="#" class="bottom-nav-item active">
        <i class="fas fa-home"></i>
        <span>Home</span>
    </a>
    <a href="#" class="bottom-nav-item">
        <i class="fab fa-android"></i>
        <span>Android</span>
    </a>
    <a href="#" class="bottom-nav-item">
        <i class="fas fa-gift"></i>
        <span>Promo</span>
    </a>
    <a href="https://t.me/andi777" target="_blank" class="bottom-nav-item">
        <i class="fab fa-telegram-plane"></i>
        <span>ANDI777</span>
    </a>
    <a href="#" class="bottom-nav-item" onclick="openLoginModal(); return false;">
        <i class="fas fa-comments"></i>
        <span>Live Chat</span>
    </a>
</nav>

<!-- ==================== FLOATING CONTACT BUTTONS ==================== -->
<div id="floating-contact">
    <a href="https://t.me/andi777" target="_blank" class="float-btn telegram" title="Telegram">
        <i class="fab fa-telegram-plane"></i>
    </a>
    <a href="#" class="float-btn whatsapp" title="WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    <a href="#" class="float-btn livechat" title="Live Chat" onclick="openLoginModal(); return false;">
        <i class="fas fa-headset"></i>
    </a>
</div>

<!-- ==================== LOGIN MODAL ==================== -->
<div class="modal-overlay" id="login-modal" onclick="closeLoginModalOnOutsideClick(event)">
    <div class="modal-box" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3><i class="fas fa-sign-in-alt"></i> LOGIN</h3>
            <button class="modal-close" onclick="closeLoginModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            @if ($errors->any())
                <div style="background: rgba(232, 48, 48, 0.15); border: 1px solid var(--red); color: #ff8080; padding: 10px 14px; border-radius: 8px; font-size: 12px; margin-bottom: 16px;">
                    <ul style="list-style: none; margin: 0; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li style="margin-bottom: 4px;"><i class="fas fa-exclamation-circle" style="color: var(--red); margin-right: 6px;"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" onsubmit="return validateLogin()">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-wrap">
                        <input type="email" name="email" class="form-input" placeholder="Masukkan Email" id="login-email" required value="{{ old('email') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <input type="password" name="password" class="form-input" placeholder="Masukkan Password" id="login-password" style="padding-right:40px;" required>
                        <button type="button" class="show-pw-btn" onclick="togglePassword()">
                            <i class="fas fa-eye" id="eye-icon"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Validasi</label>
                    <div class="captcha-row">
                        <input type="tel" class="form-input" placeholder="Kode" maxlength="4" id="login-captcha-input" required>
                        <div class="captcha-img" id="login-captcha-display" onclick="generateLoginCaptcha()">
                            <span id="login-captcha-text">A3F9</span>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-submit-login">
                    <i class="fas fa-sign-in-alt"></i> LOGIN
                </button>
            </form>
            <div style="text-align:center; margin-top:16px;">
                <span style="font-size:12px; color:var(--text-muted);">Belum punya akun? </span>
                <a href="/daftar" style="font-size:12px; color:var(--gold); font-weight:600; text-decoration:none;">Daftar Sekarang</a>
            </div>
        </div>
    </div>
</div>

<!-- ==================== JAVASCRIPT ==================== -->
<script>
    // ==================== SIDEBAR ====================
    function openSidebar() {
        document.getElementById('sidebar').classList.add('open');
        document.getElementById('sidebar-overlay').classList.add('active');
        document.getElementById('hamburger-btn').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.remove('open');
        document.getElementById('sidebar-overlay').classList.remove('active');
        document.getElementById('hamburger-btn').classList.remove('active');
        document.body.style.overflow = '';
    }
    function toggleSubMenu(el) {
        el.classList.toggle('open');
        const submenu = el.querySelector('.sidebar-submenu');
        if (submenu) submenu.classList.toggle('open');
    }

    // ==================== CAROUSEL ====================
    let currentSlide = 0;
    const totalSlides = 5;
    let autoSlideTimer;

    function initCarousel() {
        const dotsContainer = document.getElementById('carousel-dots');
        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('div');
            dot.className = 'carousel-dot' + (i === 0 ? ' active' : '');
            dot.onclick = () => goToSlide(i);
            dotsContainer.appendChild(dot);
        }
        startAutoSlide();
    }

    function goToSlide(index) {
        currentSlide = index;
        document.getElementById('carousel-track').style.transform = `translateX(-${currentSlide * 100}%)`;
        document.querySelectorAll('.carousel-dot').forEach((d, i) => {
            d.classList.toggle('active', i === currentSlide);
        });
    }

    function nextSlide() {
        goToSlide((currentSlide + 1) % totalSlides);
        resetAutoSlide();
    }

    function prevSlide() {
        goToSlide((currentSlide - 1 + totalSlides) % totalSlides);
        resetAutoSlide();
    }

    function startAutoSlide() {
        autoSlideTimer = setInterval(() => {
            goToSlide((currentSlide + 1) % totalSlides);
        }, 4000);
    }

    function resetAutoSlide() {
        clearInterval(autoSlideTimer);
        startAutoSlide();
    }

    // ==================== CATEGORY MENU ====================
    const providerData = {
        slot: [
            {name:'PragmaticPlay', icon:'fas fa-gem', badge:'promo'},
            {name:'PGSoft', icon:'fas fa-paw', badge:null},
            {name:'Playtech', icon:'fas fa-play-circle', badge:null},
            {name:'FatPanda', icon:'fas fa-dragon', badge:null},
            {name:'Joker', icon:'fas fa-jedi', badge:'promo'},
            {name:'SpadeGaming', icon:'fas fa-spade', badge:'promo'},
            {name:'Habanero', icon:'fas fa-pepper-hot', badge:null},
            {name:'GGSoft', icon:'fas fa-globe', badge:'new'},
            {name:'JILI', icon:'fas fa-bolt', badge:null},
            {name:'JDB', icon:'fas fa-coins', badge:null},
            {name:'CQ9', icon:'fas fa-cube', badge:null},
            {name:'Hacksaw', icon:'fas fa-tools', badge:null},
            {name:'Microgaming', icon:'fas fa-microchip', badge:null},
            {name:'FastSpin', icon:'fas fa-fire', badge:'promo'},
            {name:'BNG', icon:'fas fa-robot', badge:'new'},
        ],
        ddtogel: [
            {name:'Togel', icon:'fas fa-ticket-alt', badge:null},
        ],
        livecasino: [
            {name:'PragmaticPlay', icon:'fas fa-gem', badge:null},
            {name:'AESexy', icon:'fas fa-venus', badge:'hot'},
            {name:'Trillion', icon:'fas fa-crown', badge:null},
            {name:'Miki', icon:'fas fa-smile', badge:null},
            {name:'Playtech', icon:'fas fa-play-circle', badge:'hot'},
            {name:'WM', icon:'fas fa-table', badge:null},
            {name:'SA', icon:'fas fa-star', badge:null},
            {name:'DreamGaming', icon:'fas fa-moon', badge:null},
        ],
        sports: [
            {name:'SBO', icon:'fas fa-football-ball', badge:null},
            {name:'CMD', icon:'fas fa-running', badge:null},
            {name:'Saba', icon:'fas fa-trophy', badge:null},
        ],
        sabungayam: [
            {name:'SV388', icon:'fas fa-feather', badge:null},
            {name:'GA28', icon:'fas fa-feather-alt', badge:null},
            {name:'WS168', icon:'fas fa-dove', badge:null},
        ],
        esports: [
            {name:'TFGaming', icon:'fas fa-gamepad', badge:null},
        ],
        fishing: [
            {name:'Joker', icon:'fas fa-jedi', badge:null},
            {name:'FastSpin', icon:'fas fa-fire', badge:null},
            {name:'CQ9', icon:'fas fa-cube', badge:null},
            {name:'JILI', icon:'fas fa-bolt', badge:null},
            {name:'SimplePlay', icon:'fas fa-fish', badge:'new'},
        ],
        crashgame: [
            {name:'PragmaticPlay', icon:'fas fa-rocket', badge:null},
            {name:'Joker', icon:'fas fa-jedi', badge:null},
            {name:'JILI', icon:'fas fa-bolt', badge:null},
            {name:'Microgaming', icon:'fas fa-microchip', badge:null},
        ],
        bingo: [
            {name:'Gemini', icon:'fas fa-th', badge:'new'},
        ],
        arcade: [
            {name:'PragmaticPlay', icon:'fas fa-gem', badge:null},
            {name:'PGSoft', icon:'fas fa-paw', badge:null},
            {name:'RICH88', icon:'fas fa-coins', badge:null},
            {name:'Evoplay', icon:'fas fa-play', badge:null},
            {name:'CQ9', icon:'fas fa-cube', badge:null},
            {name:'Hacksaw', icon:'fas fa-tools', badge:null},
            {name:'JILI', icon:'fas fa-bolt', badge:null},
            {name:'Microgaming', icon:'fas fa-microchip', badge:null},
        ],
    };

    function selectCategory(el, category) {
        document.querySelectorAll('.game-menu-item').forEach(i => i.classList.remove('active'));
        el.classList.add('active');
        renderProviders(category);
    }

    function renderProviders(category) {
        const grid = document.getElementById('providers-grid');
        const providers = providerData[category] || [];
        grid.innerHTML = providers.map(p => {
            let badge = '';
            if (p.badge === 'promo') badge = '<div class="provider-badge"><span class="badge-promo">Promo</span></div>';
            else if (p.badge === 'new') badge = '<div class="provider-badge"><span class="badge-new">NEW</span></div>';
            else if (p.badge === 'hot') badge = '<div class="provider-badge"><span class="badge-hot">Hot</span></div>';
            return `
                <div class="provider-card" onclick="window.location.href='#'">
                    <div class="provider-card-inner">
                        <i class="${p.icon} provider-icon"></i>
                        <span class="provider-name-text">${p.name}</span>
                    </div>
                    ${badge}
                </div>
            `;
        }).join('');
    }

    // ==================== LOGIN MODAL ====================
    function openLoginModal() {
        document.getElementById('login-modal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeLoginModal() {
        document.getElementById('login-modal').classList.remove('active');
        document.body.style.overflow = '';
    }
    function closeLoginModalOnOutsideClick(e) {
        if (e.target === document.getElementById('login-modal')) closeLoginModal();
    }
    function togglePassword() {
        const input = document.getElementById('login-password');
        const icon = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }

    // ==================== CAPTCHA ====================
    let loginCaptchaCode = '';
    function generateLoginCaptcha() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let code = '';
        for (let i = 0; i < 4; i++) code += chars[Math.floor(Math.random() * chars.length)];
        loginCaptchaCode = code;
        document.getElementById('login-captcha-text').textContent = code;
    }

    function validateLogin() {
        const userCaptcha = document.getElementById('login-captcha-input').value.toUpperCase();
        if (userCaptcha !== loginCaptchaCode) {
            alert('Kode validasi yang Anda masukkan salah. Silakan coba lagi.');
            generateLoginCaptcha();
            document.getElementById('login-captcha-input').value = '';
            document.getElementById('login-captcha-input').focus();
            return false;
        }
        return true;
    }

    // ==================== SCROLL ANIMATION ====================
    function initScrollAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    }

    // ==================== INIT ====================
    document.addEventListener('DOMContentLoaded', function() {
        initCarousel();
        initScrollAnimations();
        generateLoginCaptcha();

        @if ($errors->any())
            openLoginModal();
        @endif
    });
</script>
</body>
</html>
