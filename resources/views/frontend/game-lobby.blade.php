<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>{{ $providerData ? $providerData['name'].' - ' : '' }}Game Lobby | ANDI777</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{
            --bg:#0d0d0d;--card:#161616;--card2:#1e1e1e;
            --gold:#f0c040;--gold2:#c8960a;--red:#e94560;
            --txt:#e8e8e8;--muted:#8a8a9a;--border:rgba(240,192,64,.15);--r:12px;
        }
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Outfit',sans-serif;background:var(--bg);color:var(--txt);min-height:100vh;}

        /* HEADER */
        .hdr{position:sticky;top:0;z-index:100;background:linear-gradient(180deg,#111 0%,rgba(13,13,13,.92) 100%);
            backdrop-filter:blur(12px);border-bottom:1px solid var(--border);
            padding:12px 16px;display:flex;align-items:center;gap:12px;}
        .back-btn{width:36px;height:36px;background:var(--card2);border:1px solid var(--border);
            border-radius:50%;display:flex;align-items:center;justify-content:center;
            color:var(--gold);text-decoration:none;font-size:14px;transition:all .2s;flex-shrink:0;}
        .back-btn:hover{background:var(--gold);color:#000;}
        .logo-wrap a{text-decoration:none;}
        .logo-t{font-size:18px;font-weight:900;color:var(--gold);letter-spacing:2px;}
        .logo-s{font-size:8px;color:var(--muted);letter-spacing:3px;text-transform:uppercase;display:block;}
        .hdr-title{flex:1;text-align:center;font-size:14px;font-weight:700;}
        .bal-pill{background:var(--card2);border:1px solid var(--border);border-radius:20px;
            padding:4px 12px;font-size:12px;font-weight:700;color:var(--gold);
            text-decoration:none;white-space:nowrap;}

        /* HERO */
        .hero{background:linear-gradient(135deg,#1a1000,#2d1a00,#1a1000);
            border-bottom:1px solid var(--border);padding:20px 16px;
            display:flex;align-items:center;gap:16px;}
        .hero-icon{font-size:48px;width:72px;height:72px;display:flex;align-items:center;
            justify-content:center;background:var(--card);border-radius:16px;
            border:2px solid var(--border);flex-shrink:0;}
        .hero-meta h1{font-size:22px;font-weight:900;color:var(--gold);}
        .hero-meta p{font-size:12px;color:var(--muted);margin-top:4px;}
        .badge-live{background:var(--red);color:#fff;font-size:10px;font-weight:700;
            padding:2px 8px;border-radius:20px;display:inline-block;margin-top:6px;}

        /* FILTER BAR */
        .fbar{padding:12px 16px;display:flex;gap:10px;align-items:center;
            background:var(--card);border-bottom:1px solid var(--border);}
        .sw{flex:1;display:flex;align-items:center;background:var(--bg);
            border:1px solid var(--border);border-radius:24px;padding:8px 14px;gap:8px;}
        .sw i{color:var(--muted);font-size:13px;}
        .sw input{background:none;border:none;outline:none;color:var(--txt);
            font-size:13px;font-family:'Outfit',sans-serif;width:100%;}
        .sw input::placeholder{color:var(--muted);}
        .fbtn{background:var(--bg);border:1px solid var(--border);border-radius:24px;
            padding:8px 16px;font-size:12px;font-weight:700;color:var(--muted);
            cursor:pointer;transition:all .2s;font-family:'Outfit',sans-serif;white-space:nowrap;}
        .fbtn.active{border-color:var(--gold);color:var(--gold);background:rgba(240,192,64,.08);}

        /* GAME GRID */
        .gsec{padding:16px;}
        .stitle{font-size:13px;font-weight:800;color:var(--muted);text-transform:uppercase;
            letter-spacing:1px;margin-bottom:14px;display:flex;align-items:center;gap:8px;}
        .stitle::after{content:'';flex:1;height:1px;background:var(--border);}
        .gg{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;}
        @media(min-width:600px){.gg{grid-template-columns:repeat(4,1fr);}}
        @media(min-width:900px){.gg{grid-template-columns:repeat(5,1fr);}}
        @media(min-width:1200px){.gg{grid-template-columns:repeat(6,1fr);}}

        .gc{position:relative;background:var(--card);border:1px solid var(--border);
            border-radius:var(--r);overflow:hidden;cursor:pointer;text-decoration:none;
            display:flex;flex-direction:column;transition:transform .25s,border-color .25s,box-shadow .25s;}
        .gc:hover{transform:translateY(-4px) scale(1.02);border-color:var(--gold);
            box-shadow:0 8px 24px rgba(240,192,64,.25);}
        .gt{width:100%;aspect-ratio:1/1;display:flex;flex-direction:column;
            align-items:center;justify-content:center;position:relative;overflow:hidden;}
        .gt-bg{position:absolute;inset:0;opacity:.18;}
        .gt-e{position:relative;z-index:1;font-size:34px;filter:drop-shadow(0 4px 8px rgba(0,0,0,.6));}
        .gt-rtp{position:relative;z-index:1;font-size:9px;color:var(--gold);font-weight:700;
            margin-top:4px;background:rgba(0,0,0,.5);padding:1px 6px;border-radius:8px;}
        .gi{padding:8px 8px 10px;border-top:1px solid var(--border);}
        .gn{font-size:10px;font-weight:700;color:var(--txt);line-height:1.3;
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .gp{font-size:9px;color:var(--muted);margin-top:2px;}
        .bhot{position:absolute;top:6px;left:6px;background:var(--red);color:#fff;
            font-size:8px;font-weight:800;padding:2px 6px;border-radius:8px;z-index:2;}
        .bdemo{position:absolute;top:6px;right:6px;background:rgba(0,0,0,.6);
            color:var(--gold);font-size:8px;font-weight:700;padding:2px 6px;border-radius:8px;z-index:2;}
        .ov{position:absolute;inset:0;background:rgba(0,0,0,.72);display:flex;
            flex-direction:column;align-items:center;justify-content:center;gap:6px;
            opacity:0;transition:opacity .2s;z-index:3;}
        .gc:hover .ov{opacity:1;}
        .ov-btn{background:var(--gold);color:#000;font-size:11px;font-weight:800;
            padding:6px 18px;border-radius:20px;letter-spacing:.5px;}

        /* PROVIDER GRID */
        .pg{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;padding:16px;}
        @media(min-width:600px){.pg{grid-template-columns:repeat(3,1fr);}}
        @media(min-width:900px){.pg{grid-template-columns:repeat(4,1fr);}}
        .pc{background:var(--card);border:1px solid var(--border);border-radius:var(--r);
            padding:20px 16px;display:flex;flex-direction:column;align-items:center;gap:10px;
            cursor:pointer;text-decoration:none;transition:all .25s;}
        .pc:hover{border-color:var(--gold);transform:translateY(-3px);
            box-shadow:0 8px 24px rgba(240,192,64,.2);}
        .pc-icon{font-size:42px;}
        .pc-name{font-size:13px;font-weight:800;color:var(--txt);text-align:center;}
        .pc-cnt{font-size:11px;color:var(--muted);}

        /* BOTTOM NAV */
        .bnav{position:fixed;bottom:0;left:0;right:0;
            background:linear-gradient(0deg,#111 0%,rgba(17,17,17,.9) 80%,transparent 100%);
            padding:10px 16px 16px;display:flex;justify-content:space-around;z-index:100;}
        .bi{display:flex;flex-direction:column;align-items:center;gap:4px;
            text-decoration:none;color:var(--muted);font-size:10px;font-weight:600;
            transition:color .2s;background:none;border:none;cursor:pointer;}
        .bi.active,.bi:hover{color:var(--gold);}
        .bi i{font-size:18px;}
        .pb{padding-bottom:80px;}
        .hidden{display:none!important;}
    </style>
</head>
<body>

<header class="hdr">
    <a href="{{ url('/') }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>
    <div class="logo-wrap"><a href="{{ url('/') }}">
        <span class="logo-t">ANDI777</span>
        <span class="logo-s">GAMING</span>
    </a></div>
    <div class="hdr-title">{{ $providerData ? $providerData['name'] : 'GAME LOBBY' }}</div>
    @auth
        <a href="/dashboard" class="bal-pill"><i class="fas fa-wallet"></i> IDR 50.000</a>
    @else
        <a href="{{ url('/') }}" class="bal-pill" style="color:var(--muted);"><i class="fas fa-sign-in-alt"></i> Login</a>
    @endauth
</header>

@if($providerData)
    {{-- ── SINGLE PROVIDER VIEW ── --}}
    <div class="hero">
        <div class="hero-icon">{{ $providerData['icon'] }}</div>
        <div class="hero-meta">
            <h1>{{ $providerData['name'] }}</h1>
            <p>{{ count($providerData['games']) }} game tersedia &bull; Demo &amp; Real Play</p>
            <span class="badge-live"><i class="fas fa-bolt"></i> LIVE</span>
        </div>
    </div>

    <div class="fbar">
        <div class="sw">
            <i class="fas fa-search"></i>
            <input type="text" id="gsearch" placeholder="Cari game..." oninput="filterGames(this.value)">
        </div>
        <button class="fbtn active" id="btn-all" onclick="setFilter('all')">Semua</button>
        <button class="fbtn" id="btn-hot" onclick="setFilter('hot')">🔥 Hot</button>
    </div>

    <div class="gsec pb">
        <p class="stitle"><i class="fas fa-gamepad"></i> Pilih Game</p>
        <div class="gg" id="gg">
            @php
                $emojis=['🎰','💎','⚡','🌟','🎲','🃏','🔥','👑','🐉','🎯','🌈','🏆','💰','🌙','⚔️','🍭','🎪','🎭','🎨','🎁','🦁','🐯','🎸','🚀','🌊'];
                $colors=['#3a0a0a','#0a2a3a','#0a3a1a','#2a1a3a','#3a2a0a','#3a0a2a','#0a1a3a','#1a3a0a','#2a0a3a','#3a1a0a'];
            @endphp
            @foreach($games as $i => $game)
            <a href="{{ url('/game/play/'.$provider.'/'.$game['id']) }}"
               class="gc{{ $game['hot'] ? ' is-hot' : '' }}"
               data-name="{{ strtolower($game['name']) }}"
               data-hot="{{ $game['hot'] ? 'true' : 'false' }}">
                @if($game['hot'])<span class="bhot">🔥 HOT</span>@endif
                <span class="bdemo">DEMO</span>
                <div class="ov"><div class="ov-btn"><i class="fas fa-play"></i> MAINKAN</div></div>
                <div class="gt" style="background:{{ $colors[$i % count($colors)] }};">
                    <div class="gt-bg" style="background:radial-gradient(circle,rgba(240,192,64,.3) 0%,transparent 70%);"></div>
                    <div class="gt-e">{{ $emojis[$i % count($emojis)] }}</div>
                    <div class="gt-rtp">RTP {{ $game['rtp'] }}</div>
                </div>
                <div class="gi">
                    <div class="gn">{{ $game['name'] }}</div>
                    <div class="gp">{{ $providerData['name'] }}</div>
                </div>
            </a>
            @endforeach
        </div>
        <p id="no-res" class="hidden" style="text-align:center;color:var(--muted);padding:40px 0;font-size:14px;">
            <i class="fas fa-search" style="font-size:32px;display:block;margin-bottom:12px;"></i>
            Game tidak ditemukan
        </p>
    </div>

@else
    {{-- ── ALL PROVIDERS VIEW ── --}}
    <div style="padding:20px 16px 8px;">
        <h1 style="font-size:20px;font-weight:900;color:var(--gold);"><i class="fas fa-layer-group"></i> Semua Provider</h1>
        <p style="font-size:12px;color:var(--muted);margin-top:4px;">Pilih provider untuk melihat daftar game</p>
    </div>
    <div class="pg pb">
        @foreach($allProviders as $key => $prov)
        <a href="{{ url('/games/'.$key) }}" class="pc">
            <div class="pc-icon">{{ $prov['icon'] }}</div>
            <div class="pc-name">{{ $prov['name'] }}</div>
            <div class="pc-cnt">{{ count($prov['games']) }} games</div>
        </a>
        @endforeach
    </div>
@endif

<nav class="bnav">
    <a href="{{ url('/') }}" class="bi"><i class="fas fa-home"></i><span>Beranda</span></a>
    <a href="{{ url('/games') }}" class="bi active"><i class="fas fa-gamepad"></i><span>Game</span></a>
    <a href="{{ url('/') }}#promo" class="bi"><i class="fas fa-gift"></i><span>Promo</span></a>
    @auth
    <a href="{{ url('/dashboard') }}" class="bi"><i class="fas fa-wallet"></i><span>Akun</span></a>
    @else
    <a href="{{ url('/') }}" class="bi"><i class="fas fa-sign-in-alt"></i><span>Login</span></a>
    @endauth
</nav>

<script>
let cf='all';
function filterGames(q){
    const cards=document.querySelectorAll('.gc');
    q=(q||'').toLowerCase().trim();
    let vis=0;
    cards.forEach(c=>{
        const nm=c.dataset.name||'';
        const ht=c.dataset.hot==='true';
        const ms=!q||nm.includes(q);
        const mf=cf==='all'||(cf==='hot'&&ht);
        if(ms&&mf){c.style.display='';vis++;}else c.style.display='none';
    });
    const nr=document.getElementById('no-res');
    if(nr)nr.classList.toggle('hidden',vis>0);
}
function setFilter(f){
    cf=f;
    document.querySelectorAll('.fbtn').forEach(b=>b.classList.remove('active'));
    document.getElementById('btn-'+f)?.classList.add('active');
    filterGames(document.getElementById('gsearch')?.value||'');
}
</script>
</body>
</html>
