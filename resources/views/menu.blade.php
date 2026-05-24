<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paradise</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Satisfy&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        :root {
            --red:    #C0231A;
            --red2:   #8B1610;
            --orange: #E87B1A;
            --gold:   #F2A800;
            --cream:  #FFF8EE;
            --dark:   #1A0800;
            --text:   #2A0D00;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'DM Sans', sans-serif; background: var(--cream); overflow-x: hidden; }

        /* ═══ SPLASH ═══ */
        #splash {
            position: fixed; inset: 0; z-index: 999;
            background: var(--red2);
            display: grid; grid-template-columns: 1fr 1fr;
            overflow: hidden;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        #splash.hide { opacity: 0; visibility: hidden; }

        .splash-left {
            display: flex; flex-direction: column;
            justify-content: center; padding: 48px 40px;
            position: relative; z-index: 2;
        }
        .splash-circle {
            position: absolute;
            width: 110%; aspect-ratio: 1;
            background: var(--orange);
            border-radius: 50%;
            top: 50%; left: -10%;
            transform: translateY(-50%) scale(0);
            animation: circleIn 0.9s cubic-bezier(0.34,1.56,0.64,1) 0.2s forwards;
            z-index: -1;
        }
        @keyframes circleIn {
            to { transform: translateY(-50%) scale(1); }
        }

        .splash-logo {
            display: flex; align-items: center; gap: 10px;
            opacity: 0; animation: fadeUp 0.6s ease 0.8s forwards;
            margin-bottom: 28px;
        }
        .splash-logo svg { width: 28px; height: 28px; }
        .splash-logo-text {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem; letter-spacing: 3px; color: var(--red2);
        }

        .splash-tag {
            font-size: 0.7rem; letter-spacing: 4px; text-transform: uppercase;
            color: var(--red2); opacity: 0;
            animation: fadeUp 0.6s ease 0.9s forwards;
            margin-bottom: 12px;
        }
        .splash-title {
            font-family: 'Satisfy', cursive;
            font-size: clamp(2.8rem, 7vw, 4.5rem);
            color: var(--red2); line-height: 1.1;
            opacity: 0; animation: fadeUp 0.7s ease 1s forwards;
            margin-bottom: 32px;
        }
        .splash-btn {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--red2); color: var(--cream);
            font-family: 'DM Sans', sans-serif; font-size: 0.8rem;
            font-weight: 600; letter-spacing: 2px; text-transform: uppercase;
            padding: 14px 28px; border-radius: 50px; border: none;
            cursor: pointer; width: fit-content;
            opacity: 0; animation: fadeUp 0.6s ease 1.2s forwards;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 8px 24px rgba(26,8,0,0.25);
        }
        .splash-btn:hover { transform: translateY(-3px); box-shadow: 0 14px 32px rgba(26,8,0,0.35); }
        .splash-btn-arrow { font-size: 1rem; transition: transform 0.2s; }
        .splash-btn:hover .splash-btn-arrow { transform: translateX(4px); }

        .splash-right {
            position: relative; overflow: hidden;
            background: var(--red2);
        }
        .splash-pics {
            position: absolute; inset: 0;
            display: flex; flex-direction: column; gap: 4px; padding: 4px;
        }
        .splash-pic {
            flex: 1; overflow: hidden; border-radius: 12px;
            clip-path: polygon(6% 0%, 100% 0%, 94% 100%, 0% 100%);
            opacity: 0;
            transform: translateX(60px);
        }
        .splash-pic:nth-child(1) { animation: slideLeft 0.7s ease 0.5s forwards; }
        .splash-pic:nth-child(2) { animation: slideLeft 0.7s ease 0.65s forwards; }
        .splash-pic:nth-child(3) { animation: slideLeft 0.7s ease 0.8s forwards; }
        @keyframes slideLeft {
            to { opacity: 1; transform: translateX(0); }
        }
        .splash-pic img { width:100%; height:100%; object-fit:cover; display:block; transition: transform 6s ease; }
        .splash-pic img:hover { transform: scale(1.05); }

        .splash-deco {
            position: absolute; opacity: 0.15;
            animation: rotateSlow 20s linear infinite;
        }
        .splash-deco-1 { top: 10%; right: 8%; width: 60px; }
        .splash-deco-2 { bottom: 15%; right: 15%; width: 40px; }
        @keyframes rotateSlow { to { transform: rotate(360deg); } }

        /* ═══ APP (hidden until splash gone) ═══ */
        #app { opacity: 0; transition: opacity 0.6s ease; }
        #app.show { opacity: 1; }

        /* ═══ HEADER ═══ */
        .header {
            position: sticky; top: 0; z-index: 100;
            background: var(--red2);
            box-shadow: 0 4px 20px rgba(26,8,0,0.3);
        }
        .header-top {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid rgba(242,168,0,0.2);
        }
        .header-logo {
            display: flex; align-items: center; gap: 8px;
        }
        .header-logo svg { width: 22px; height: 22px; }
        .header-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.4rem; letter-spacing: 3px; color: var(--cream);
        }
        .header-slogan {
            font-family: 'Satisfy', cursive;
            font-size: 0.75rem; color: var(--gold);
            display: none;
        }
        @media(min-width: 480px) { .header-slogan { display: block; } }

        .header-cats {
            display: flex; overflow-x: auto;
            scrollbar-width: none; gap: 0;
            padding: 0 12px;
        }
        .header-cats::-webkit-scrollbar { display: none; }
        .cat-btn {
            flex-shrink: 0; display: flex; align-items: center; gap: 6px;
            padding: 12px 16px; font-size: 0.72rem; font-weight: 500;
            letter-spacing: 1px; text-transform: uppercase;
            color: rgba(255,248,238,0.55); background: none; border: none;
            border-bottom: 2px solid transparent; cursor: pointer;
            transition: all 0.25s; white-space: nowrap;
        }
        .cat-btn.active, .cat-btn:hover {
            color: var(--gold); border-bottom-color: var(--gold);
        }
        .cat-btn span { font-size: 1rem; }

        /* ═══ MENU ═══ */
        .menu-wrap { max-width: 960px; margin: 0 auto; padding: 0 16px 80px; }

        .section { display: none; }
        .section.active { display: block; }

        .section-hero {
            padding: 36px 0 28px;
            display: flex; align-items: center; gap: 16px;
        }
        .section-emoji-big { font-size: 2.8rem; }
        .section-title-wrap {}
        .section-label {
            font-size: 0.65rem; letter-spacing: 4px; text-transform: uppercase;
            color: var(--orange); margin-bottom: 4px;
        }
        .section-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.8rem; letter-spacing: 2px; color: var(--dark);
            line-height: 1;
        }

        /* ═══ GRID ═══ */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
        }
        @media(max-width: 520px) { .grid { grid-template-columns: repeat(2, 1fr); gap: 10px; } }

        /* ═══ CARD ═══ */
        .card {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(26,8,0,0.08);
            border: 1.5px solid transparent;
            opacity: 0; transform: translateY(24px) scale(0.97);
            transition: border-color 0.3s, box-shadow 0.3s, transform 0.35s cubic-bezier(0.34,1.56,0.64,1);
        }
        .card.in {
            opacity: 1; transform: translateY(0) scale(1);
        }
        .card:hover {
            border-color: var(--orange);
            box-shadow: 0 12px 32px rgba(232,123,26,0.18);
            transform: translateY(-5px) scale(1.02);
        }

        .card-img {
            width: 100%; aspect-ratio: 1 / 1;
            object-fit: cover; display: block;
            transition: transform 0.5s ease;
        }
        .card:hover .card-img { transform: scale(1.06); }

        .card-img-placeholder {
            width: 100%; aspect-ratio: 1 / 1;
            background: linear-gradient(135deg, #FFF0DC, #FFD9A0);
            display: flex; align-items: center; justify-content: center;
            font-size: 3.5rem;
        }

        .card-body {
            padding: 14px 14px 16px;
            position: relative;
        }
        .card-nom {
            font-size: 0.92rem; font-weight: 600; color: var(--dark);
            margin-bottom: 4px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .card-desc {
            font-size: 0.72rem; color: #888; line-height: 1.45;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
            margin-bottom: 12px;
        }
        .card-footer {
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-prix {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem; letter-spacing: 1px; color: var(--red);
        }
        .card-tag {
            font-size: 0.65rem; font-weight: 600; letter-spacing: 1px;
            background: linear-gradient(135deg, var(--orange), var(--gold));
            color: #fff; padding: 4px 10px; border-radius: 20px;
            text-transform: uppercase;
        }

        /* ═══ MODAL ═══ */
        .overlay {
            position: fixed; inset: 0; z-index: 500;
            background: rgba(26,8,0,0.82);
            display: flex; align-items: flex-end; justify-content: center;
            opacity: 0; pointer-events: none;
            transition: opacity 0.3s;
        }
        .overlay.open { opacity: 1; pointer-events: all; }
        .modal {
            background: var(--cream); border-radius: 28px 28px 0 0;
            width: 100%; max-width: 600px; max-height: 88vh;
            overflow-y: auto;
            transform: translateY(100%);
            transition: transform 0.45s cubic-bezier(0.32,0.72,0,1);
            position: relative;
        }
        .overlay.open .modal { transform: translateY(0); }
        .modal-handle { width: 44px; height: 5px; background: #ddd; border-radius: 3px; margin: 14px auto 0; }
        .modal-img { width:100%; height: 280px; object-fit: cover; display:block; }
        .modal-img-ph { width:100%; height: 280px; background: linear-gradient(135deg,#FFE8C0,#FFCA70); display:flex; align-items:center; justify-content:center; font-size: 6rem; }
        .modal-body { padding: 24px 24px 40px; }
        .modal-cat { font-size: 0.65rem; letter-spacing: 3px; color: var(--orange); text-transform: uppercase; margin-bottom: 6px; }
        .modal-nom { font-family: 'Bebas Neue', sans-serif; font-size: 2.2rem; letter-spacing: 2px; color: var(--dark); margin-bottom: 10px; }
        .modal-desc { font-size: 0.85rem; color: #666; line-height: 1.8; margin-bottom: 24px; }
        .modal-prix-row { display:flex; align-items:center; justify-content:space-between; }
        .modal-prix { font-family: 'Bebas Neue', sans-serif; font-size: 2.6rem; color: var(--red); letter-spacing: 2px; }
        .modal-close {
            position: absolute; top: 14px; right: 14px;
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(26,8,0,0.08); border: none;
            font-size: 1rem; cursor: pointer; color: var(--dark);
            display: flex; align-items:center; justify-content:center;
            transition: background 0.2s;
        }
        .modal-close:hover { background: var(--red); color: #fff; }

        /* ═══ FOOTER ═══ */
        .footer {
            text-align: center; padding: 50px 20px;
            background: var(--red2); color: var(--cream);
        }
        .footer-logo { font-family: 'Bebas Neue', sans-serif; font-size: 2.5rem; letter-spacing: 4px; }
        .footer-slogan { font-family: 'Satisfy', cursive; color: var(--gold); font-size: 1rem; margin: 4px 0 20px; }
        .footer-line { width: 50px; height: 1px; background: rgba(242,168,0,0.4); margin: 0 auto 16px; }
        .footer-p { font-size: 0.75rem; color: rgba(255,248,238,0.5); letter-spacing: 1px; }

        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
    </style>
</head>
<body>

{{-- SPLASH --}}
<div id="splash">
    <div class="splash-left">
        <div class="splash-circle"></div>

        <div class="splash-logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="#8B1610" stroke-width="2" stroke-linecap="round">
                <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 00-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/>
            </svg>
            <span class="splash-logo-text">PARADISE</span>
        </div>

        <p class="splash-tag">Restaurant · Casablanca</p>
        <h1 class="splash-title">Goûtez au<br>prestige</h1>

        <button class="splash-btn" onclick="enterMenu()">
            Voir le menu
            <span class="splash-btn-arrow">→</span>
        </button>
    </div>

    <div class="splash-right">
        <div class="splash-pics">
            @php $splashPlats = \App\Models\Plat::whereNotNull('photo')->inRandomOrder()->take(3)->get(); @endphp
            @for($s = 0; $s < 3; $s++)
            <div class="splash-pic">
                @if(isset($splashPlats[$s]) && $splashPlats[$s]->photo)
                    <img src="{{ asset('storage/'.$splashPlats[$s]->photo) }}" alt="plat">
                @else
                    <div style="width:100%;height:100%;background:linear-gradient(135deg,#8B1610,#C0231A);display:flex;align-items:center;justify-content:center;font-size:3rem;">
                        {{ ['🍕','🍔','🍣'][$s] }}
                    </div>
                @endif
            </div>
            @endfor
        </div>

        {{-- Chopstick decos --}}
        <svg class="splash-deco splash-deco-1" viewBox="0 0 40 120" fill="none">
            <line x1="8" y1="0" x2="32" y2="120" stroke="#F2A800" stroke-width="3" stroke-linecap="round"/>
            <line x1="32" y1="0" x2="8" y2="120" stroke="#F2A800" stroke-width="3" stroke-linecap="round"/>
        </svg>
        <svg class="splash-deco splash-deco-2" viewBox="0 0 40 120" fill="none">
            <line x1="8" y1="0" x2="32" y2="120" stroke="#F2A800" stroke-width="3" stroke-linecap="round"/>
            <line x1="32" y1="0" x2="8" y2="120" stroke="#F2A800" stroke-width="3" stroke-linecap="round"/>
        </svg>
    </div>
</div>

{{-- APP --}}
<div id="app">

    {{-- HEADER --}}
    <header class="header">
        <div class="header-top">
            <div class="header-logo">
                <svg viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2" stroke-linecap="round">
                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 00-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/>
                </svg>
                <span class="header-name">PARADISE</span>
            </div>
            <span class="header-slogan">The World on Your Plate</span>
        </div>
        <nav class="header-cats">
            @php $emojis = ['🍕','🍣','🍝','🍔','🥗','🧁','🥤']; @endphp
            @foreach($categories as $i => $categorie)
            <button class="cat-btn {{ $i === 0 ? 'active' : '' }}"
                    onclick="showCat({{ $categorie->id }}, this)">
                <span>{{ $emojis[$i] ?? '🍽' }}</span>
                {{ $categorie->nom }}
            </button>
            @endforeach
        </nav>
    </header>

    {{-- MENU --}}
    <div class="menu-wrap">
        @foreach($categories as $i => $categorie)
        <section class="section {{ $i === 0 ? 'active' : '' }}" id="cat-{{ $categorie->id }}">

            <div class="section-hero">
                <span class="section-emoji-big">{{ $emojis[$i] ?? '🍽' }}</span>
                <div class="section-title-wrap">
                    <div class="section-label">Notre sélection</div>
                    <div class="section-title">{{ strtoupper($categorie->nom) }}</div>
                </div>
            </div>

            <div class="grid" id="grid-{{ $categorie->id }}">
                @foreach($categorie->plats as $j => $plat)
                @php
                    $photoUrl = $plat->photo ? asset('storage/'.$plat->photo) : '';
                    $platNom  = htmlspecialchars($plat->nom, ENT_QUOTES);
                    $platDesc = htmlspecialchars($plat->description ?? '', ENT_QUOTES);
                    $catNom   = htmlspecialchars($categorie->nom, ENT_QUOTES);
                @endphp
                <div class="card"
                     data-delay="{{ $j * 80 }}"
                     onclick="openModal('{{ $platNom }}','{{ $platDesc }}','{{ $plat->prix }}','{{ $photoUrl }}','{{ $catNom }}','{{ $emojis[$i] ?? '🍽' }}')">
                    @if($plat->photo)
                        <img class="card-img" src="{{ $photoUrl }}" alt="{{ $plat->nom }}" loading="lazy">
                    @else
                        <div class="card-img-placeholder">{{ $emojis[$i] ?? '🍽' }}</div>
                    @endif
                    <div class="card-body">
                        <div class="card-nom">{{ $plat->nom }}</div>
                        @if($plat->description)
                        <div class="card-desc">{{ $plat->description }}</div>
                        @endif
                        <div class="card-footer">
                            <span class="card-prix">{{ number_format($plat->prix, 0) }} MAD</span>
                            <span class="card-tag">{{ $categorie->nom }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </section>
        @endforeach
    </div>

    <footer class="footer">
        <div class="footer-logo">PARADISE</div>
        <div class="footer-slogan">The World on Your Plate</div>
        <div class="footer-line"></div>
        <p class="footer-p">Casablanca, Maroc</p>
    </footer>
</div>

{{-- MODAL --}}
<div class="overlay" id="overlay" onclick="handleOverlay(event)">
    <div class="modal">
        <div class="modal-handle"></div>
        <button class="modal-close" onclick="closeModal()">✕</button>
        <div id="mImgWrap"></div>
        <div class="modal-body">
            <div class="modal-cat" id="mCat"></div>
            <div class="modal-nom" id="mNom"></div>
            <div class="modal-desc" id="mDesc"></div>
            <div class="modal-prix-row">
                <div class="modal-prix" id="mPrix"></div>
            </div>
        </div>
    </div>
</div>

<script>
// Splash → Menu
function enterMenu() {
    document.getElementById('splash').classList.add('hide');
    const app = document.getElementById('app');
    app.classList.add('show');
    animateCards('cat-' + document.querySelector('.section.active').id.replace('cat-',''));
}

// Show category
function showCat(id, btn) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
    const sec = document.getElementById('cat-' + id);
    sec.classList.add('active');
    btn.classList.add('active');
    // Reset cards
    sec.querySelectorAll('.card').forEach(c => c.classList.remove('in'));
    setTimeout(() => animateCards(id), 30);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Animate cards in
function animateCards(id) {
    const grid = document.getElementById('grid-' + id);
    if (!grid) return;
    grid.querySelectorAll('.card').forEach(card => {
        const delay = parseInt(card.dataset.delay) || 0;
        setTimeout(() => card.classList.add('in'), delay);
    });
}

// Init first section
window.addEventListener('DOMContentLoaded', () => {
    const first = document.querySelector('.section.active');
    if (first) animateCards(first.id.replace('cat-',''));
});

// Modal
function openModal(nom, desc, prix, photo, cat, emoji) {
    document.getElementById('mCat').textContent = cat;
    document.getElementById('mNom').textContent = nom;
    document.getElementById('mDesc').textContent = desc || '';
    document.getElementById('mPrix').textContent = parseFloat(prix).toFixed(0) + ' MAD';
    const w = document.getElementById('mImgWrap');
    w.innerHTML = photo
        ? '<img class="modal-img" src="' + photo + '" alt="' + nom + '">'
        : '<div class="modal-img-ph">' + emoji + '</div>';
    document.getElementById('overlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeModal() {
    document.getElementById('overlay').classList.remove('open');
    document.body.style.overflow = '';
}
function handleOverlay(e) {
    if (e.target === document.getElementById('overlay')) closeModal();
}
</script>
</body>
</html>