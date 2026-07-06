<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Player - ANDI777</title>
    <meta name="description" content="Dashboard player ANDI777. Kelola akun, deposit, withdraw, dan mulai bermain game slot online terbaik.">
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
            --text-primary: #f0ece0;
            --text-muted: #8a8a9a;
            --red: #e83030;
            --green: #22c55e;
            --border: rgba(240,192,64,0.15);
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ==================== HEADER ==================== */
        #main-header {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 56px;
            background: var(--bg-header);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            z-index: 1000;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 20px rgba(0,0,0,0.6);
        }
        .logo-text {
            font-size: 20px;
            font-weight: 900;
            background: linear-gradient(135deg, #f0c040, #fff5a0, #c8960a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
            text-decoration: none;
        }
        .logout-btn {
            background: none;
            border: none;
            color: var(--red);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: opacity 0.2s;
        }
        .logout-btn:hover { opacity: 0.8; }

        /* ==================== DASHBOARD CONTAINER ==================== */
        .dashboard-container {
            margin-top: 56px;
            padding: 20px 16px 80px;
            flex: 1;
            width: 100%;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Player Profile Card */
        .profile-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .profile-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .avatar {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #f0c040, #c8960a);
            color: #000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 800;
        }
        .user-details h2 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
        }
        .user-details p {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Balance Info */
        .balance-info {
            background: #0f0f14;
            border-radius: 12px;
            padding: 16px;
            border: 1px solid rgba(255,255,255,0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .balance-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .balance-amount {
            font-size: 22px;
            font-weight: 900;
            color: var(--gold);
            letter-spacing: 0.5px;
            margin-top: 4px;
        }
        .refresh-btn {
            background: rgba(240,192,64,0.1);
            border: 1px solid rgba(240,192,64,0.2);
            color: var(--gold);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .refresh-btn:hover {
            background: var(--gold);
            color: #000;
        }

        /* Primary Play Button */
        .btn-play-game {
            background: linear-gradient(135deg, #f0c040, #c8960a);
            color: #000;
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            letter-spacing: 1px;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(240,192,64,0.3);
            transition: all 0.2s;
        }
        .btn-play-game:hover {
            box-shadow: 0 6px 20px rgba(240,192,64,0.5);
            transform: translateY(-2px);
        }

        /* Quick Action Cards */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .action-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            color: var(--text-primary);
        }
        .action-card:hover {
            border-color: var(--gold);
            background: rgba(240,192,64,0.05);
        }
        .action-card i {
            font-size: 24px;
            color: var(--gold);
            margin-bottom: 8px;
        }
        .action-card h3 {
            font-size: 13px;
            font-weight: 700;
        }

        /* History Section */
        .history-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 20px;
        }
        .history-title {
            font-size: 14px;
            font-weight: 800;
            color: var(--gold);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .history-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .history-item {
            background: #0f0f14;
            border-radius: 8px;
            padding: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }
        .history-left h4 {
            font-weight: 600;
            color: var(--text-primary);
        }
        .history-left p {
            color: var(--text-muted);
            font-size: 10px;
            margin-top: 2px;
        }
        .history-right {
            text-align: right;
        }
        .history-amount {
            font-weight: 700;
        }
        .history-amount.plus { color: var(--green); }
        .history-amount.minus { color: var(--red); }
        .history-status {
            font-size: 10px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* ==================== FOOTER ==================== */
        footer {
            margin-top: auto;
            background: var(--bg-header);
            border-top: 1px solid var(--border);
            padding: 16px;
            text-align: center;
        }
        footer p {
            font-size: 11px;
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<!-- ==================== HEADER ==================== -->
<header id="main-header">
    <a href="/" class="logo-text">ANDI777</a>
    
    <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
        @csrf
    </form>
    <button class="logout-btn" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt"></i> Logout
    </button>
</header>

<!-- ==================== DASHBOARD CONTAINER ==================== -->
<div class="dashboard-container">
    
    <!-- Profile & Wallet -->
    <div class="profile-card">
        <div class="profile-info">
            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="user-details">
                <h2>Selamat Datang, {{ Auth::user()->name }}</h2>
                <p><i class="fas fa-envelope"></i> {{ Auth::user()->email }}</p>
            </div>
        </div>

        <div class="balance-info">
            <div>
                <div class="balance-label">Total Saldo Dompet</div>
                <div class="balance-amount" id="balance-value">IDR 50.000</div>
            </div>
            <button class="refresh-btn" onclick="refreshBalance()" title="Refresh Saldo">
                <i class="fas fa-sync-alt" id="refresh-icon"></i>
            </button>
        </div>
    </div>

    <!-- Play Button CTA (Directly back to play games) -->
    <a href="/" class="btn-play-game">
        <i class="fas fa-gamepad" style="font-size: 20px;"></i> MASUK KE LOBBY GAME (MULAI BERMAIN)
    </a>

    <!-- Quick Transactions -->
    <div class="action-grid">
        <a href="#" class="action-card" onclick="alert('Fitur Deposit belum diaktifkan. Silakan hubungi Customer Service.')">
            <i class="fas fa-wallet"></i>
            <h3>Form Deposit</h3>
        </a>
        <a href="#" class="action-card" onclick="alert('Fitur Withdraw belum diaktifkan. Silakan hubungi Customer Service.')">
            <i class="fas fa-hand-holding-usd"></i>
            <h3>Form Withdraw</h3>
        </a>
    </div>

    <!-- Transaction History -->
    <div class="history-card">
        <div class="history-title">
            <i class="fas fa-history"></i> Riwayat Transaksi Terakhir
        </div>
        <div class="history-list">
            <div class="history-item">
                <div class="history-left">
                    <h4>Bonus New Member</h4>
                    <p>06/07/2026 - 14:30</p>
                </div>
                <div class="history-right">
                    <div class="history-amount plus">+ IDR 25.000</div>
                    <div class="history-status">SUKSES</div>
                </div>
            </div>
            <div class="history-item">
                <div class="history-left">
                    <h4>Deposit Pertama</h4>
                    <p>06/07/2026 - 14:28</p>
                </div>
                <div class="history-right">
                    <div class="history-amount plus">+ IDR 25.000</div>
                    <div class="history-status">SUKSES</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ==================== FOOTER ==================== -->
<footer>
    <p>© 2026 ANDI777 - All Rights Reserved</p>
</footer>

<!-- ==================== JAVASCRIPT ==================== -->
<script>
    function refreshBalance() {
        const icon = document.getElementById('refresh-icon');
        icon.classList.add('fa-spin');
        
        setTimeout(() => {
            icon.classList.remove('fa-spin');
            // Mock balance refresh
            document.getElementById('balance-value').textContent = 'IDR 50.000';
            alert('Saldo Anda berhasil diperbarui!');
        }, 1000);
    }
</script>
</body>
</html>
