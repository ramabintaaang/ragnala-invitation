<!DOCTYPE html>
<html lang="{{ $invitation->primary_lang ?? 'id' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>{{ $invitation->title }} — Berkah Bahagia</title>
    <meta name="description" content="Undangan pernikahan {{ $couple->pluck('full_name')->join(' & ') }} — {{ $invitation->title }}">
    <meta property="og:title" content="{{ $invitation->title }}">
    <meta property="og:type" content="website">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream:   #f5efe4;
            --warm:    #e8d5b7;
            --gold:    #b8905a;
            --gold-l:  #d4b483;
            --gold-d:  #8b6b3c;
            --brown:   #4a3520;
            --brown-l: #7a5c36;
            --text:    #3a2a18;
            --text-2:  #6b5240;
            --white:   #ffffff;
            --phone-w: min(440px, 100vw);
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            height: 100%;
            font-family: 'Montserrat', sans-serif;
            background: #1a1208;
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── DESKTOP WRAPPER ─────────────────── */
        .page-shell {
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 0;
        }

        @media (min-width: 768px) {
            .page-shell {
                padding: 40px 20px;
                background: radial-gradient(ellipse at 20% 80%, rgba(184,144,90,.15) 0%, transparent 60%),
                            radial-gradient(ellipse at 80% 20%, rgba(212,180,131,.1) 0%, transparent 60%),
                            linear-gradient(135deg, #0d0a06, #1a1208);
                align-items: flex-start;
            }
        }

        /* ── PHONE FRAME ─────────────────────── */
        .phone-frame {
            width: var(--phone-w);
            background: var(--cream);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 120px rgba(184,144,90,.3);
        }

        @media (min-width: 768px) {
            .phone-frame {
                min-height: auto;
                border-radius: 40px;
                box-shadow: 0 30px 100px rgba(0,0,0,.5), 0 0 60px rgba(184,144,90,.2), inset 0 0 0 1px rgba(212,180,131,.3);
            }
        }

        /* ── OPENING GATE ────────────────────── */
        #opening-gate {
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: var(--brown);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 30px;
            transition: opacity .8s ease, transform .8s ease;
        }
        #opening-gate.closed { opacity: 0; transform: translateY(-4px); pointer-events: none; }

        .gate-ornament {
            width: 80px; height: 80px;
            border: 1px solid var(--gold-l);
            border-radius: 50%;
            display: grid;
            place-items: center;
            margin-bottom: 24px;
            position: relative;
        }
        .gate-ornament::before {
            content: '';
            position: absolute;
            inset: -8px;
            border-radius: 50%;
            border: 1px solid rgba(212,180,131,.3);
        }
        .gate-ornament svg { width: 36px; height: 36px; fill: var(--gold-l); }

        .gate-to { font-size: .72rem; letter-spacing: .2em; text-transform: uppercase; color: var(--gold-l); opacity: .8; margin-bottom: 10px; }
        .gate-guest { font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; font-style: italic; color: var(--cream); text-align: center; margin-bottom: 6px; }
        .gate-subtitle { font-size: .7rem; letter-spacing: .15em; text-transform: uppercase; color: var(--gold-l); opacity: .6; margin-bottom: 40px; text-align: center; }
        .gate-line { width: 1px; height: 40px; background: linear-gradient(to bottom, transparent, var(--gold-l)); margin: 0 auto 40px; }
        .gate-from { font-size: .65rem; letter-spacing: .2em; text-transform: uppercase; color: var(--gold-l); opacity: .7; margin-bottom: 8px; text-align: center; }
        .gate-names { font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; font-weight: 600; color: var(--cream); text-align: center; margin-bottom: 36px; line-height: 1.3; }

        .open-btn {
            padding: 13px 36px;
            border: 1px solid var(--gold-l);
            background: transparent;
            color: var(--gold-l);
            font-family: 'Montserrat', sans-serif;
            font-size: .78rem;
            font-weight: 500;
            letter-spacing: .18em;
            text-transform: uppercase;
            cursor: pointer;
            border-radius: 2px;
            transition: all .3s;
            position: relative;
            overflow: hidden;
        }
        .open-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: var(--gold-l);
            transform: translateX(-100%);
            transition: transform .3s ease;
            z-index: -1;
        }
        .open-btn:hover { color: var(--brown); }
        .open-btn:hover::before { transform: translateX(0); }

        /* ── SECTIONS ────────────────────────── */
        section { width: 100%; }

        /* ── HERO ────────────────────────────── */
        .hero {
            min-height: 100svh;
            background: linear-gradient(to bottom, var(--brown) 0%, #2d1f0a 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 60px 30px 80px;
            position: relative;
            overflow: hidden;
        }
        .hero-deco-top {
            position: absolute; top: 0; left: 50%; transform: translateX(-50%);
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(212,180,131,.15) 0%, transparent 70%);
        }
        .hero-label { font-size: .62rem; letter-spacing: .25em; text-transform: uppercase; color: var(--gold-l); opacity: .8; margin-bottom: 20px; }
        .hero-names {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.4rem, 10vw, 3.5rem);
            font-weight: 300;
            color: var(--cream);
            line-height: 1.15;
            margin-bottom: 12px;
        }
        .hero-names em { display: block; font-style: italic; color: var(--gold-l); }
        .hero-amp { font-family: 'Cormorant Garamond', serif; font-size: 1.3rem; color: var(--gold-l); margin: 4px 0; display: block; }
        .hero-date { font-size: .7rem; letter-spacing: .2em; color: var(--warm); margin-top: 20px; text-transform: uppercase; opacity: .8; }
        .hero-scroll-hint {
            position: absolute; bottom: 24px; left: 50%; transform: translateX(-50%);
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            font-size: .6rem; letter-spacing: .15em; text-transform: uppercase; color: var(--gold-l); opacity: .6;
        }
        .scroll-arrow {
            width: 20px; height: 20px;
            border-right: 1px solid var(--gold-l);
            border-bottom: 1px solid var(--gold-l);
            transform: rotate(45deg);
            animation: bounce .8s ease-in-out infinite alternate;
        }
        @keyframes bounce { from { transform: rotate(45deg) translateY(0); } to { transform: rotate(45deg) translateY(4px); } }

        /* ── ORNAMENT DIVIDER ────────────────── */
        .divider {
            display: flex; align-items: center; gap: 12px;
            padding: 0 30px;
            margin: 8px 0;
        }
        .divider-line { flex: 1; height: 1px; background: linear-gradient(to right, transparent, var(--gold-l), transparent); opacity: .5; }
        .divider span { font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: var(--gold-l); opacity: .7; }

        /* ── QUOTE SECTION ───────────────────── */
        .quote-section {
            background: var(--cream);
            padding: 60px 36px;
            text-align: center;
        }
        .quote-text {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.2rem;
            font-style: italic;
            color: var(--text);
            line-height: 1.8;
            margin-bottom: 12px;
        }
        .quote-source { font-size: .68rem; letter-spacing: .15em; text-transform: uppercase; color: var(--gold-d); opacity: .8; }

        /* ── COUPLE SECTION ──────────────────── */
        .couple-section {
            background: linear-gradient(to bottom, var(--cream), #f0e4ce);
            padding: 60px 30px;
            text-align: center;
        }
        .section-label {
            font-size: .62rem; letter-spacing: .25em; text-transform: uppercase;
            color: var(--gold-d); opacity: .8; margin-bottom: 8px;
        }
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem; font-weight: 300; color: var(--brown);
            margin-bottom: 40px;
        }
        .person-card { margin-bottom: 36px; }
        .person-photo {
            width: 120px; height: 120px;
            border-radius: 50%;
            background: var(--warm);
            margin: 0 auto 16px;
            overflow: hidden;
            border: 2px solid var(--gold-l);
            box-shadow: 0 4px 20px rgba(139,107,60,.2);
            display: grid; place-items: center;
        }
        .person-photo img { width: 100%; height: 100%; object-fit: cover; }
        .person-photo-placeholder {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem; color: var(--gold-d); opacity: .5;
        }
        .person-role { font-size: .62rem; letter-spacing: .2em; text-transform: uppercase; color: var(--gold-d); margin-bottom: 6px; }
        .person-name { font-family: 'Cormorant Garamond', serif; font-size: 1.6rem; font-weight: 600; color: var(--brown); margin-bottom: 4px; }
        .person-full { font-size: .78rem; color: var(--text-2); margin-bottom: 6px; }
        .person-parents { font-size: .72rem; color: var(--text-2); line-height: 1.6; font-style: italic; }
        .ampersand-big {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem; font-style: italic;
            color: var(--gold-l);
            text-align: center;
            margin: 20px 0;
            opacity: .7;
        }

        /* ── EVENT SECTION ───────────────────── */
        .event-section {
            background: var(--brown);
            padding: 60px 30px;
            text-align: center;
        }
        .event-section .section-label { color: var(--gold-l); }
        .event-section .section-title { color: var(--cream); }
        .event-card {
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(212,180,131,.2);
            border-radius: 12px;
            padding: 28px 24px;
            margin-bottom: 16px;
        }
        .event-name { font-family: 'Cormorant Garamond', serif; font-size: 1.4rem; color: var(--gold-l); margin-bottom: 12px; }
        .event-row { font-size: .78rem; color: var(--warm); margin-bottom: 6px; display: flex; align-items: flex-start; gap: 8px; justify-content: center; }
        .event-icon { opacity: .6; flex-shrink: 0; margin-top: 1px; }
        .map-btn {
            display: inline-flex; align-items: center; gap: 6px;
            margin-top: 14px; padding: 8px 18px;
            border: 1px solid rgba(212,180,131,.3);
            border-radius: 4px; text-decoration: none;
            color: var(--gold-l); font-size: .68rem;
            letter-spacing: .1em; text-transform: uppercase;
            transition: all .2s;
        }
        .map-btn:hover { background: rgba(212,180,131,.1); }

        /* ── COUNTDOWN ───────────────────────── */
        .countdown-section {
            background: linear-gradient(135deg, #2d1f0a, var(--brown));
            padding: 50px 30px;
            text-align: center;
        }
        .countdown-grid { display: flex; justify-content: center; gap: 16px; margin-top: 28px; }
        .countdown-item { text-align: center; min-width: 60px; }
        .countdown-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem; font-weight: 600; color: var(--cream); line-height: 1;
        }
        .countdown-lbl { font-size: .58rem; letter-spacing: .15em; text-transform: uppercase; color: var(--gold-l); opacity: .7; margin-top: 4px; }
        .countdown-sep { font-size: 1.5rem; color: var(--gold-l); opacity: .4; line-height: 2.5rem; }

        /* ── LOVE STORY ──────────────────────── */
        .story-section { background: var(--cream); padding: 60px 30px; }
        .story-item {
            display: flex; gap: 20px; margin-bottom: 32px;
        }
        .story-year {
            flex-shrink: 0; text-align: center; width: 60px;
            font-family: 'Cormorant Garamond', serif;
            font-size: .9rem; color: var(--gold-d); font-weight: 600;
            padding-top: 2px;
        }
        .story-line { flex-shrink: 0; display: flex; flex-direction: column; align-items: center; gap: 0; }
        .story-dot {
            width: 10px; height: 10px; border-radius: 50%;
            background: var(--gold-l); border: 2px solid var(--warm);
            flex-shrink: 0;
        }
        .story-track { width: 1px; flex: 1; background: linear-gradient(to bottom, var(--gold-l), transparent); opacity: .4; min-height: 40px; }
        .story-content { flex: 1; }
        .story-title { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; color: var(--brown); margin-bottom: 6px; }
        .story-text { font-size: .78rem; color: var(--text-2); line-height: 1.7; }

        /* ── GALLERY ─────────────────────────── */
        .gallery-section { background: #f0e4ce; padding: 60px 20px; }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 6px;
            margin-top: 28px;
        }
        .gallery-item {
            aspect-ratio: 1;
            overflow: hidden;
            border-radius: 4px;
            background: var(--warm);
        }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
        .gallery-item:hover img { transform: scale(1.05); }

        /* ── WISHES ──────────────────────────── */
        .wish-section { background: var(--cream); padding: 60px 24px; }
        .wish-form { margin-bottom: 32px; }
        .wish-input {
            width: 100%; padding: 12px 16px;
            background: white; border: 1px solid var(--warm);
            border-radius: 8px; font-family: inherit; font-size: .84rem;
            color: var(--text); outline: none; transition: border-color .2s;
            margin-bottom: 10px;
        }
        .wish-input:focus { border-color: var(--gold-l); }
        .wish-btn {
            width: 100%; padding: 12px;
            background: var(--brown); color: var(--cream);
            border: none; border-radius: 6px; font-family: 'Montserrat', sans-serif;
            font-size: .78rem; font-weight: 600; letter-spacing: .12em;
            text-transform: uppercase; cursor: pointer; transition: background .2s;
        }
        .wish-btn:hover { background: var(--gold-d); }
        .wish-cards { display: flex; flex-direction: column; gap: 12px; }
        .wish-card {
            background: white; border-radius: 10px; padding: 16px;
            box-shadow: 0 2px 10px rgba(74,53,32,.08);
        }
        .wish-sender { font-size: .78rem; font-weight: 600; color: var(--brown); margin-bottom: 4px; }
        .wish-msg { font-size: .8rem; color: var(--text-2); line-height: 1.6; font-style: italic; }

        /* ── RSVP ────────────────────────────── */
        .rsvp-section {
            background: linear-gradient(to bottom, var(--brown), #1a0f05);
            padding: 60px 28px;
            text-align: center;
        }
        .rsvp-form { margin-top: 28px; text-align: left; }
        .rsvp-label { display: block; font-size: .7rem; letter-spacing: .1em; text-transform: uppercase; color: var(--gold-l); margin-bottom: 6px; opacity: .8; }
        .rsvp-input {
            width: 100%; padding: 12px 16px; margin-bottom: 14px;
            background: rgba(255,255,255,.06); border: 1px solid rgba(212,180,131,.2);
            border-radius: 6px; font-family: inherit; font-size: .84rem; color: var(--cream);
            outline: none; transition: border-color .2s;
        }
        .rsvp-input:focus { border-color: rgba(212,180,131,.5); }
        .rsvp-radio-group { display: flex; gap: 10px; margin-bottom: 14px; }
        .rsvp-radio-btn {
            flex: 1; padding: 10px; border: 1px solid rgba(212,180,131,.2);
            border-radius: 6px; font-size: .77rem; color: var(--warm); text-align: center;
            cursor: pointer; transition: all .2s; background: transparent;
            font-family: inherit;
        }
        .rsvp-radio-btn.selected { border-color: var(--gold-l); background: rgba(212,180,131,.15); color: var(--gold-l); }
        .rsvp-submit {
            width: 100%; padding: 13px;
            background: var(--gold-l); color: var(--brown);
            border: none; border-radius: 6px; font-family: 'Montserrat', sans-serif;
            font-size: .78rem; font-weight: 700; letter-spacing: .12em;
            text-transform: uppercase; cursor: pointer; transition: background .2s;
        }
        .rsvp-submit:hover { background: var(--gold-d); color: var(--cream); }

        /* ── GIFTS ───────────────────────────── */
        .gift-section {
            background: #150f09;
            padding: 60px 28px;
            text-align: center;
        }
        .gift-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(212,180,131,.18);
            border-radius: 12px;
            padding: 24px 20px;
            margin-top: 20px;
            text-align: center;
        }
        .gift-bank {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: .85rem;
            color: var(--gold-l);
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .gift-number {
            font-size: 1.15rem;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            color: var(--cream);
            margin: 10px 0;
            letter-spacing: .1em;
        }
        .gift-holder {
            font-size: .8rem;
            color: var(--warm);
            opacity: .85;
            margin-bottom: 16px;
        }
        .gift-copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            background: rgba(212,180,131,.12);
            border: 1px solid rgba(212,180,131,.3);
            border-radius: 20px;
            color: var(--gold-l);
            font-size: .72rem;
            font-family: 'Montserrat', sans-serif;
            cursor: pointer;
            transition: all .2s;
        }
        .gift-copy-btn:hover {
            background: var(--gold-l);
            color: var(--brown);
        }

        /* ── FOOTER ──────────────────────────── */
        .inv-footer {
            background: #0d0906;
            padding: 40px 30px;
            text-align: center;
        }
        .footer-brand { font-family: 'Cormorant Garamond', serif; font-size: 1.1rem; color: var(--gold-l); margin-bottom: 4px; letter-spacing: .1em; }
        .footer-sub { font-size: .62rem; color: rgba(212,180,131,.4); letter-spacing: .15em; text-transform: uppercase; }

        /* ── MUSIC CONTROL ───────────────────── */
        .music-fab {
            position: fixed; bottom: 24px; right: 20px;
            width: 48px; height: 48px; border-radius: 50%;
            background: var(--brown); border: 1px solid rgba(212,180,131,.3);
            display: grid; place-items: center;
            cursor: pointer; z-index: 500;
            box-shadow: 0 4px 20px rgba(0,0,0,.3);
            transition: background .2s;
        }
        .music-fab:hover { background: var(--gold-d); }
        .music-fab svg { width: 18px; height: 18px; fill: var(--gold-l); }

        /* ── ANIMATIONS ──────────────────────── */
        .fade-up { opacity: 0; transform: translateY(30px); transition: opacity .7s ease, transform .7s ease; }
        .fade-up.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>

{{-- ── OPENING GATE ─────────────────────────────────────────────────── --}}
<div id="opening-gate">
    <div class="gate-ornament">
        <svg viewBox="0 0 24 24"><path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191 5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968 4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181 0 4.069-5.136 8.625-11 14.402z"/></svg>
    </div>
    <div class="gate-to">Kepada Yth.</div>
    @if($guest)
    <div class="gate-guest">{{ $guest->name }}</div>
    @else
    <div class="gate-guest">Tamu Undangan</div>
    @endif
    <div class="gate-subtitle">Kami mengundang kehadiran Anda</div>
    <div class="gate-line"></div>
    <div class="gate-from">Dari</div>
    <div class="gate-names">
        @foreach($couple as $person)
            {{ $person->call_name }}@if(!$loop->last) <span style="color:var(--gold-l);margin:0 6px;">&</span>@endif
        @endforeach
    </div>
    <button class="open-btn" onclick="openInvitation()">
        ♡ &nbsp; Buka Undangan &nbsp; ♡
    </button>
</div>

{{-- ── PHONE FRAME ──────────────────────────────────────────────────── --}}
<div class="page-shell">
<div class="phone-frame" id="main-content" style="opacity:0;transition:opacity .8s ease;">

    {{-- ── HERO ──────────────────────────────────────────────────────── --}}
    <section class="hero">
        <div class="hero-deco-top"></div>
        <div class="hero-label">The Wedding of</div>
        <div class="hero-names">
            @php $groom = $couple->where('gender','male')->first(); $bride = $couple->where('gender','female')->first(); @endphp
            <em>{{ $groom?->call_name ?? 'Pengantin Pria' }}</em>
            <span class="hero-amp">&</span>
            <em>{{ $bride?->call_name ?? 'Pengantin Wanita' }}</em>
        </div>
        @php $firstEvent = $events->first(); @endphp
        @if($firstEvent)
        <div class="hero-date">
            {{ \Carbon\Carbon::parse($firstEvent->event_date)->translatedFormat('l, d F Y') }}
        </div>
        @endif
        <div class="hero-scroll-hint">
            <div class="scroll-arrow"></div>
            <span>Scroll</span>
        </div>
    </section>

    {{-- ── QUOTE ─────────────────────────────────────────────────────── --}}
    @if($invitation->quote_content)
    <section class="quote-section fade-up">
        <div class="divider"><div class="divider-line"></div><span>✦</span><div class="divider-line"></div></div>
        <div class="quote-text" style="margin-top:20px;">"{{ $invitation->quote_content }}"</div>
        @if($invitation->quote_title || $invitation->quote_source)
        <div class="quote-source">{{ $invitation->quote_title }} {{ $invitation->quote_source ? '— ' . $invitation->quote_source : '' }}</div>
        @endif
    </section>
    @endif

    {{-- ── COUPLE ────────────────────────────────────────────────────── --}}
    <section class="couple-section fade-up">
        <div class="section-label">Mempelai</div>
        <div class="section-title">Kedua Pengantin</div>

        @foreach($couple->sortBy('order_index') as $person)
        <div class="person-card">
            <div class="person-photo">
                @if($person->photo_url)
                <img src="{{ Storage::url($person->photo_url) }}" alt="{{ $person->call_name }}">
                @else
                <div class="person-photo-placeholder">♡</div>
                @endif
            </div>
            <div class="person-role">{{ $person->gender === 'male' ? 'Pengantin Pria' : 'Pengantin Wanita' }}</div>
            <div class="person-name">{{ $person->call_name }}</div>
            <div class="person-full">{{ $person->full_name }}</div>
            @if($person->father_name || $person->mother_name)
            <div class="person-parents">
                Putra/Putri dari Bapak {{ $person->father_name }}<br>& Ibu {{ $person->mother_name }}
            </div>
            @endif
            @if($person->order_text)
            <div style="font-size:.7rem;color:var(--gold-d);margin-top:4px;">{{ $person->order_text }}</div>
            @endif
        </div>
        @if(!$loop->last)<div class="ampersand-big">&</div>@endif
        @endforeach
    </section>

    {{-- ── EVENTS ────────────────────────────────────────────────────── --}}
    @if($events->isNotEmpty())
    <section class="event-section fade-up">
        <div class="section-label" style="color:var(--gold-l);">Acara</div>
        <div class="section-title" style="color:var(--cream);">Waktu & Tempat</div>
        @foreach($events as $event)
        <div class="event-card">
            <div class="event-name">{{ $event->title }}</div>
            <div class="event-row">
                <span class="event-icon">🗓</span>
                <span>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}</span>
            </div>
            <div class="event-row">
                <span class="event-icon">🕐</span>
                <span>{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }}
                    @if($event->end_time) – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} {{ $event->timezone ?? 'WIB' }} @endif
                </span>
            </div>
            <div class="event-row">
                <span class="event-icon">📍</span>
                <span>{{ $event->location_name }}</span>
            </div>
            @if($event->location_address)
            <div class="event-row" style="font-size:.72rem;opacity:.7;">
                <span class="event-icon"></span>
                <span>{{ $event->location_address }}</span>
            </div>
            @endif
            @if($event->google_maps_url)
            <a href="{{ $event->google_maps_url }}" target="_blank" class="map-btn">
                🗺 Buka Maps
            </a>
            @endif
        </div>
        @endforeach
    </section>
    @endif

    {{-- ── COUNTDOWN ─────────────────────────────────────────────────── --}}
    @if($firstEvent)
    <section class="countdown-section fade-up" id="countdown-section">
        <div class="section-label" style="color:var(--gold-l);">Menghitung hari</div>
        <div class="section-title" style="color:var(--cream);font-size:1.5rem;">Hari Bahagia</div>
        <div class="countdown-grid">
            <div class="countdown-item"><div class="countdown-num" id="cd-days">—</div><div class="countdown-lbl">Hari</div></div>
            <div class="countdown-sep">:</div>
            <div class="countdown-item"><div class="countdown-num" id="cd-hours">—</div><div class="countdown-lbl">Jam</div></div>
            <div class="countdown-sep">:</div>
            <div class="countdown-item"><div class="countdown-num" id="cd-mins">—</div><div class="countdown-lbl">Menit</div></div>
            <div class="countdown-sep">:</div>
            <div class="countdown-item"><div class="countdown-num" id="cd-secs">—</div><div class="countdown-lbl">Detik</div></div>
        </div>
    </section>
    @endif

    {{-- ── LOVE STORY ────────────────────────────────────────────────── --}}
    @if($stories->isNotEmpty())
    <section class="story-section fade-up">
        <div style="text-align:center;margin-bottom:36px;">
            <div class="section-label">Perjalanan Cinta</div>
            <div class="section-title">Our Story</div>
        </div>
        @foreach($stories as $story)
        <div class="story-item">
            <div class="story-year">{{ $story->year_date }}</div>
            <div class="story-line">
                <div class="story-dot"></div>
                @if(!$loop->last)<div class="story-track"></div>@endif
            </div>
            <div class="story-content">
                <div class="story-title">{{ $story->title }}</div>
                <div class="story-text">{{ $story->story }}</div>
            </div>
        </div>
        @endforeach
    </section>
    @endif

    {{-- ── GALLERY ───────────────────────────────────────────────────── --}}
    @if($galleries->where('media_type','image')->isNotEmpty())
    <section class="gallery-section fade-up">
        <div style="text-align:center;margin-bottom:4px;">
            <div class="section-label">Galeri</div>
            <div class="section-title">Momen Berharga</div>
        </div>
        <div class="gallery-grid">
            @foreach($galleries->where('media_type','image') as $photo)
            <div class="gallery-item">
                <img src="{{ Storage::url($photo->media_url) }}" alt="{{ $photo->caption ?? 'Foto' }}" loading="lazy">
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ── WISHES ────────────────────────────────────────────────────── --}}
    <section class="wish-section fade-up">
        <div style="text-align:center;margin-bottom:28px;">
            <div class="section-label">Ucapan & Doa</div>
            <div class="section-title">Kirim Ucapan</div>
        </div>
        <div class="wish-form">
            <input type="text" class="wish-input" id="wish-name" placeholder="Nama Anda"
                   value="{{ $guest?->name ?? '' }}">
            <textarea class="wish-input" id="wish-msg" rows="3" placeholder="Tuliskan ucapan & doa untuk kedua mempelai..."></textarea>
            <button class="wish-btn" onclick="submitWish()">♡ &nbsp; Kirim Ucapan</button>
            <div id="wish-feedback" style="margin-top:10px;font-size:.78rem;text-align:center;color:var(--gold-d);display:none;"></div>
        </div>

        @if($wishes->isNotEmpty())
        <div class="wish-cards">
            @foreach($wishes as $wish)
            <div class="wish-card">
                <div class="wish-sender">{{ $wish->sender_name }}</div>
                <div class="wish-msg">{{ $wish->message }}</div>
            </div>
            @endforeach
        </div>
        @endif
    </section>

    {{-- ── RSVP ──────────────────────────────────────────────────────── --}}
    <section class="rsvp-section fade-up">
        <div class="section-label" style="color:var(--gold-l);">Konfirmasi Kehadiran</div>
        <div class="section-title" style="color:var(--cream);">RSVP</div>
        <p style="font-size:.78rem;color:var(--warm);opacity:.8;">Mohon konfirmasikan kehadiran Anda agar kami dapat mempersiapkan yang terbaik.</p>

        <div class="rsvp-form">
            <label class="rsvp-label">Nama</label>
            <input type="text" class="rsvp-input" id="rsvp-name" placeholder="Nama lengkap Anda"
                   value="{{ $guest?->name ?? '' }}">

            <label class="rsvp-label">Kehadiran</label>
            <div class="rsvp-radio-group">
                <button class="rsvp-radio-btn" id="btn-attend" onclick="selectAttend('attending')">✓ Hadir</button>
                <button class="rsvp-radio-btn" id="btn-decline" onclick="selectAttend('not_attending')">✗ Tidak Hadir</button>
            </div>

            <label class="rsvp-label">Jumlah Tamu</label>
            <input type="number" class="rsvp-input" id="rsvp-guests" min="1" max="{{ $guest?->max_seats ?? 10 }}" value="1">

            <label class="rsvp-label">Catatan (Opsional)</label>
            <input type="text" class="rsvp-input" id="rsvp-notes" placeholder="Alergi makanan, dll.">

            <button class="rsvp-submit" onclick="submitRsvp()">Konfirmasi Kehadiran</button>
            <div id="rsvp-feedback" style="margin-top:12px;font-size:.78rem;text-align:center;color:var(--gold-l);display:none;"></div>
        </div>
    </section>

    {{-- ── WEDDING GIFT ──────────────────────────────────────────────── --}}
    @if($gifts->isNotEmpty())
    <section class="gift-section fade-up">
        <div class="section-label" style="color:var(--gold-l);">Tanda Kasih</div>
        <div class="section-title" style="color:var(--cream);">Wedding Gift</div>
        <p style="font-size:.78rem;color:var(--warm);opacity:.8;margin-bottom:10px;">Doa restu Anda adalah karunia terindah bagi kami. Bagi Anda yang ingin memberikan tanda kasih, dapat melalui rekening berikut:</p>

        @foreach($gifts as $gift)
        <div class="gift-card">
            <div class="gift-bank">{{ $gift->provider_name }}</div>
            @if($gift->account_number)
            <div class="gift-number">{{ $gift->account_number }}</div>
            <div class="gift-holder">a.n. {{ $gift->account_holder }}</div>
            <button class="gift-copy-btn" onclick="copyToClipboard('{{ $gift->account_number }}', this)">
                📋 Salin Nomor Rekening
            </button>
            @elseif($gift->physical_address)
            <div class="gift-holder" style="margin-top:10px;text-align:left;font-size:.8rem;">
                <strong>Penerima:</strong> {{ $gift->receiver_name }}<br>
                <strong>Alamat:</strong> {{ $gift->physical_address }}
            </div>
            <button class="gift-copy-btn" onclick="copyToClipboard('{{ addslashes($gift->physical_address) }}', this)">
                📋 Salin Alamat
            </button>
            @endif
        </div>
        @endforeach
    </section>
    @endif

    {{-- ── FOOTER ────────────────────────────────────────────────────── --}}
    <footer class="inv-footer">
        <div class="footer-brand">Berkah Bahagia</div>
        <div class="footer-sub">Platform Undangan Digital</div>
    </footer>

</div>{{-- /phone-frame --}}
</div>{{-- /page-shell --}}

{{-- ── MUSIC FAB ─────────────────────────────────────────────────────── --}}
@if($invitation->music_url)
<audio id="bg-music" src="{{ $invitation->music_url }}" loop preload="none"></audio>
<div class="music-fab" id="music-fab" onclick="toggleMusic()" title="Putar/Pause Musik">
    <svg id="music-icon-play" viewBox="0 0 24 24"><path d="M9 4l12 8-12 8V4z"/></svg>
    <svg id="music-icon-pause" viewBox="0 0 24 24" style="display:none;"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
</div>
@endif

<script>
    const SLUG = '{{ $invitation->slug }}';
    const GUEST_CODE = '{{ $guest?->code ?? "" }}';
    let attendanceStatus = null;

    // ── Open invitation gate ─────────────────────────────────────────
    function openInvitation() {
        document.getElementById('opening-gate').classList.add('closed');
        const main = document.getElementById('main-content');
        main.style.opacity = '1';
        @if($invitation->music_url)
        const audio = document.getElementById('bg-music');
        audio.play().catch(() => {});
        document.getElementById('music-icon-play').style.display = 'none';
        document.getElementById('music-icon-pause').style.display = 'block';
        @endif
    }

    // ── Music control ─────────────────────────────────────────────────
    function toggleMusic() {
        @if($invitation->music_url)
        const audio = document.getElementById('bg-music');
        const iconPlay = document.getElementById('music-icon-play');
        const iconPause = document.getElementById('music-icon-pause');
        if (audio.paused) {
            audio.play();
            iconPlay.style.display = 'none';
            iconPause.style.display = 'block';
        } else {
            audio.pause();
            iconPlay.style.display = 'block';
            iconPause.style.display = 'none';
        }
        @endif
    }

    // ── Scroll fade-up animations ─────────────────────────────────────
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.1 });
    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

    // ── Countdown ─────────────────────────────────────────────────────
    @if($firstEvent)
    const targetDate = new Date('{{ \Carbon\Carbon::parse($firstEvent->event_date)->format('Y-m-d') }}T{{ $firstEvent->start_time ? \Carbon\Carbon::parse($firstEvent->start_time)->format('H:i:s') : '00:00:00' }}').getTime();
    function updateCountdown() {
        const now = new Date().getTime();
        const diff = targetDate - now;
        if (diff <= 0) {
            ['cd-days','cd-hours','cd-mins','cd-secs'].forEach(id => document.getElementById(id).textContent = '00');
            return;
        }
        const d = Math.floor(diff / 86400000);
        const h = Math.floor((diff % 86400000) / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        document.getElementById('cd-days').textContent = String(d).padStart(2, '0');
        document.getElementById('cd-hours').textContent = String(h).padStart(2, '0');
        document.getElementById('cd-mins').textContent = String(m).padStart(2, '0');
        document.getElementById('cd-secs').textContent = String(s).padStart(2, '0');
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
    @endif

    // ── RSVP attendance toggle ─────────────────────────────────────────
    function selectAttend(status) {
        attendanceStatus = status;
        document.getElementById('btn-attend').classList.toggle('selected', status === 'attending');
        document.getElementById('btn-decline').classList.toggle('selected', status === 'not_attending');
    }

    // ── Submit RSVP ───────────────────────────────────────────────────
    async function submitRsvp() {
        if (!attendanceStatus) { alert('Silakan pilih status kehadiran.'); return; }
        const name = document.getElementById('rsvp-name').value.trim();
        if (!name) { alert('Nama tidak boleh kosong.'); return; }

        const res = await fetch(`/u/${SLUG}/rsvp`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                sender_name: name,
                attendance_status: attendanceStatus,
                total_guests: parseInt(document.getElementById('rsvp-guests').value) || 1,
                notes: document.getElementById('rsvp-notes').value,
                guest_code: GUEST_CODE,
            })
        });
        const data = await res.json();
        const feedback = document.getElementById('rsvp-feedback');
        feedback.textContent = data.message;
        feedback.style.display = 'block';
    }

    // ── Submit Wish ───────────────────────────────────────────────────
    async function submitWish() {
        const name = document.getElementById('wish-name').value.trim();
        const msg = document.getElementById('wish-msg').value.trim();
        if (!name || !msg) { alert('Nama dan pesan tidak boleh kosong.'); return; }

        const res = await fetch(`/u/${SLUG}/wish`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ sender_name: name, message: msg, guest_code: GUEST_CODE })
        });
        const data = await res.json();
        const feedback = document.getElementById('wish-feedback');
        feedback.textContent = data.message;
        feedback.style.display = 'block';
        if (res.ok) { document.getElementById('wish-msg').value = ''; }
    }

    // ── Copy to Clipboard ─────────────────────────────────────────────
    function copyToClipboard(text, btn) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(() => {
                const originalText = btn.innerHTML;
                btn.innerHTML = '✓ Berhasil Disalin';
                setTimeout(() => { btn.innerHTML = originalText; }, 2000);
            }).catch(() => {
                promptCopy(text);
            });
        } else {
            promptCopy(text);
        }
    }

    function promptCopy(text) {
        window.prompt("Salin teks berikut:", text);
    }
</script>
</body>
</html>
