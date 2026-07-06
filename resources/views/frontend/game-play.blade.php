<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $game['name'] }} | ANDI777</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root{
            --bg:#0d0d0d;--card:#161616;--card2:#1e1e1e;
            --gold:#f0c040;--gold2:#c8960a;--red:#e94560;
            --txt:#e8e8e8;--muted:#8a8a9a;--border:rgba(240,192,64,.15);
        }
        *{margin:0;padding:0;box-sizing:border-box;}
        html,body{height:100%;font-family:'Outfit',sans-serif;background:#000;color:var(--txt);overflow:hidden;}

        /* TOP BAR */
        .topbar{
            position:fixed;top:0;left:0;right:0;z-index:200;
            background:linear-gradient(180deg,rgba(0,0,0,.97) 0%,rgba(0,0,0,.8) 100%);
            border-bottom:1px solid var(--border);
            padding:8px 12px;
            display:flex;align-items:center;gap:10px;
            height:50px;
        }
        .tb-back{width:32px;height:32px;background:var(--card2);border:1px solid var(--border);
            border-radius:50%;display:flex;align-items:center;justify-content:center;
            color:var(--gold);text-decoration:none;font-size:13px;transition:all .2s;flex-shrink:0;}
        .tb-back:hover{background:var(--gold);color:#000;}
        .tb-title{flex:1;display:flex;flex-direction:column;}
        .tb-game{font-size:13px;font-weight:800;color:var(--txt);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
        .tb-provider{font-size:10px;color:var(--muted);}
        .tb-right{display:flex;align-items:center;gap:8px;flex-shrink:0;}
        .tb-bal{background:var(--card2);border:1px solid var(--border);border-radius:20px;
            padding:4px 10px;font-size:11px;font-weight:700;color:var(--gold);
            text-decoration:none;white-space:nowrap;}
        .tb-full{background:none;border:1px solid var(--border);border-radius:8px;
            width:30px;height:30px;display:flex;align-items:center;justify-content:center;
            color:var(--muted);cursor:pointer;transition:all .2s;font-size:13px;}
        .tb-full:hover{border-color:var(--gold);color:var(--gold);}

        /* GAME FRAME */
        .game-wrap{
            position:fixed;
            top:50px;left:0;right:0;bottom:0;
            display:flex;flex-direction:column;
        }
        #game-iframe{
            width:100%;flex:1;border:none;display:block;background:#111;
        }

        /* LOADING SCREEN */
        .loading-screen{
            position:absolute;inset:0;
            background:#000;
            display:flex;flex-direction:column;
            align-items:center;justify-content:center;
            gap:16px;z-index:10;
            transition:opacity .5s;
        }
        .loading-screen.hide{opacity:0;pointer-events:none;}
        .loading-logo{font-size:28px;font-weight:900;color:var(--gold);letter-spacing:3px;}
        .loading-sub{font-size:11px;color:var(--muted);letter-spacing:2px;text-transform:uppercase;}
        .loading-game{font-size:16px;font-weight:700;color:var(--txt);margin-top:8px;}
        .loader-bar{width:200px;height:4px;background:var(--card2);border-radius:4px;overflow:hidden;}
        .loader-fill{height:100%;background:linear-gradient(90deg,var(--gold2),var(--gold));
            border-radius:4px;animation:fill 2.5s ease-in-out forwards;}
        @keyframes fill{0%{width:0}60%{width:80%}90%{width:95%}100%{width:100%}}
        .loading-tip{font-size:11px;color:var(--muted);text-align:center;max-width:280px;line-height:1.5;}

        /* NO DEMO overlay — shown when provider has no free demo URL */
        .no-demo{
            position:absolute;inset:0;
            background:linear-gradient(135deg,#0d0d0d,#1a1000);
            display:flex;flex-direction:column;align-items:center;justify-content:center;
            gap:16px;padding:32px;text-align:center;
        }
        .no-demo-icon{font-size:64px;}
        .no-demo h2{font-size:20px;font-weight:900;color:var(--gold);}
        .no-demo p{font-size:13px;color:var(--muted);max-width:280px;line-height:1.6;}
        .no-demo .btn-login{
            background:linear-gradient(135deg,var(--gold2),var(--gold));
            color:#000;font-weight:800;font-size:13px;padding:12px 32px;
            border-radius:24px;text-decoration:none;margin-top:8px;
            display:inline-flex;align-items:center;gap:8px;
        }
        .no-demo .btn-back{
            background:var(--card2);border:1px solid var(--border);
            color:var(--muted);font-size:12px;padding:10px 24px;
            border-radius:24px;text-decoration:none;
            display:inline-flex;align-items:center;gap:6px;
        }

        /* BOTTOM QUICK ACTION BAR */
        .quick-bar{
            position:fixed;bottom:0;left:0;right:0;
            background:rgba(0,0,0,.95);
            border-top:1px solid var(--border);
            padding:8px 16px;
            display:flex;align-items:center;justify-content:space-between;
            z-index:200;
        }
        .qb-item{display:flex;flex-direction:column;align-items:center;gap:3px;
            font-size:9px;color:var(--muted);cursor:pointer;background:none;
            border:none;transition:color .2s;font-family:'Outfit',sans-serif;}
        .qb-item:hover{color:var(--gold);}
        .qb-item i{font-size:16px;}
        .qb-center{background:linear-gradient(135deg,var(--gold2),var(--gold));
            color:#000;font-size:11px;font-weight:800;padding:8px 24px;
            border-radius:20px;border:none;cursor:pointer;font-family:'Outfit',sans-serif;
            display:flex;align-items:center;gap:6px;}
    </style>
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
    <a href="{{ url('/games/'.$provider) }}" class="tb-back"><i class="fas fa-arrow-left"></i></a>
    <div class="tb-title">
        <div class="tb-game">{{ $game['name'] }}</div>
        <div class="tb-provider">{{ $providerData['name'] }} &bull; RTP {{ $game['rtp'] }}</div>
    </div>
    <div class="tb-right">
        @auth
            <a href="/dashboard" class="tb-bal"><i class="fas fa-wallet"></i> IDR 50.000</a>
        @else
            <a href="{{ url('/') }}" class="tb-bal" style="color:var(--muted);"><i class="fas fa-lock"></i> Login</a>
        @endauth
        <button class="tb-full" onclick="toggleFull()" title="Fullscreen"><i class="fas fa-expand"></i></button>
    </div>
</div>

<!-- GAME AREA -->
<div class="game-wrap" id="game-wrap">

    @if($demoUrl)
        <!-- Loading Overlay -->
        <div class="loading-screen" id="loading-screen">
            <div class="loading-logo">ANDI777</div>
            <div class="loading-sub">Memuat Game</div>
            <div class="loading-game">{{ $providerData['icon'] }} {{ $game['name'] }}</div>
            <div class="loader-bar"><div class="loader-fill"></div></div>
            <div class="loading-tip">Mohon tunggu, game sedang dipersiapkan untuk Anda...</div>
        </div>

        <!-- Game iframe -->
        <iframe
            id="game-iframe"
            src="{{ $demoUrl }}"
            allowfullscreen
            allow="autoplay; fullscreen"
            sandbox="allow-scripts allow-same-origin allow-forms allow-popups allow-popups-to-escape-sandbox allow-presentation"
            onload="iframeLoaded()"
        ></iframe>

    @else
        <!-- No demo available -->
        <div class="no-demo">
            <div class="no-demo-icon">{{ $providerData['icon'] }}</div>
            <h2>{{ $game['name'] }}</h2>
            <p>Game ini memerlukan akun aktif dan saldo untuk dimainkan. Silakan login atau deposit terlebih dahulu.</p>
            @auth
                <a href="/dashboard" class="btn-login"><i class="fas fa-wallet"></i> Deposit Sekarang</a>
            @else
                <a href="{{ url('/') }}" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login untuk Bermain</a>
            @endauth
            <a href="{{ url('/games/'.$provider) }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    @endif

</div>

<!-- QUICK BAR (only shown when game loads) -->
@if($demoUrl)
<div class="quick-bar" id="quick-bar" style="display:none;">
    <button class="qb-item" onclick="window.location='{{ url('/games/'.$provider) }}'">
        <i class="fas fa-th-large"></i><span>Lobby</span>
    </button>
    <button class="qb-item" onclick="window.location='{{ url('/') }}'">
        <i class="fas fa-home"></i><span>Beranda</span>
    </button>
    @auth
    <button class="qb-center" onclick="window.location='/dashboard'">
        <i class="fas fa-wallet"></i> DEPOSIT
    </button>
    @else
    <button class="qb-center" onclick="window.location='{{ url('/') }}'">
        <i class="fas fa-sign-in-alt"></i> LOGIN
    </button>
    @endauth
    <button class="qb-item" onclick="reloadGame()">
        <i class="fas fa-redo"></i><span>Refresh</span>
    </button>
    <button class="qb-item" onclick="toggleFull()">
        <i class="fas fa-expand"></i><span>Layar</span>
    </button>
</div>
@endif

<script>
function iframeLoaded(){
    setTimeout(()=>{
        const ls=document.getElementById('loading-screen');
        if(ls){ls.classList.add('hide');setTimeout(()=>ls.remove(),600);}
        const qb=document.getElementById('quick-bar');
        if(qb)qb.style.display='flex';
    },1500);
}

function reloadGame(){
    const iframe=document.getElementById('game-iframe');
    if(iframe){
        const src=iframe.src;
        iframe.src='';
        const ls=document.createElement('div');
        ls.className='loading-screen';
        ls.id='loading-screen';
        ls.innerHTML=`<div class="loading-logo">ANDI777</div><div class="loading-sub">Memuat Ulang</div><div class="loader-bar"><div class="loader-fill"></div></div>`;
        document.getElementById('game-wrap').prepend(ls);
        const qb=document.getElementById('quick-bar');
        if(qb)qb.style.display='none';
        setTimeout(()=>{ iframe.src=src; },500);
    }
}

function toggleFull(){
    const wrap=document.getElementById('game-iframe')||document.body;
    if(!document.fullscreenElement){
        (wrap.requestFullscreen||wrap.webkitRequestFullscreen||wrap.mozRequestFullScreen).call(wrap);
    } else {
        (document.exitFullscreen||document.webkitExitFullscreen||document.mozCancelFullScreen).call(document);
    }
}

// Auto-hide loading after 5s even if iframe event fails
setTimeout(()=>{
    const ls=document.getElementById('loading-screen');
    if(ls){ls.classList.add('hide');setTimeout(()=>ls.remove(),600);}
    const qb=document.getElementById('quick-bar');
    if(qb)qb.style.display='flex';
},5000);
</script>
</body>
</html>
