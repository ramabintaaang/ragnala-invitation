@php
    $bride = $couple->firstWhere('gender', 'female') ?? $couple->first();
    $groom = $couple->firstWhere('gender', 'male') ?? $couple->last();

    $isDemoMode = ! empty($isDemo);
    $guestName = $guest?->name ?? ($demoGuestName ?? 'Tamu Undangan');
    $firstEvent = $events->first();
    $mainEventDate = $firstEvent?->event_date ? \Carbon\Carbon::parse($firstEvent->event_date)->format('Y-m-d') : ($isDemoMode ? '2026-12-10' : '');
    $mainEventTime = $firstEvent?->start_time ? \Carbon\Carbon::parse($firstEvent->start_time)->format('H:i') : ($isDemoMode ? '12:30' : '08:00');

    $rsvpRoute = $isDemoMode
        ? route('template.demo.rsvp', $invitation->slug ?? 'renjana')
        : route('invitation.rsvp', $invitation->slug);
    $wishRoute = $isDemoMode
        ? route('template.demo.wish', $invitation->slug ?? 'renjana')
        : route('invitation.wish', $invitation->slug);

    $brideCall    = $bride?->call_name ?: ($isDemoMode ? 'Erina' : '');
    $brideFull    = $bride?->full_name ?: ($isDemoMode ? 'Erina Sofia Gudono, B.Sc., M.P.A.' : '');
    $brideOrder   = $bride?->order_text ?: ($isDemoMode ? 'Putri Ketiga dari' : '');
    $brideFather  = $bride?->father_name ?: ($isDemoMode ? 'Alm. Prof. Dr. Gudono, MBA.' : '');
    $brideMother  = $bride?->mother_name ?: ($isDemoMode ? 'Dra. Sofiatun Gudono, M.Si.' : '');
    $brideParentsText = trim(implode(' & ', array_filter([$brideFather, $brideMother])));

    $groomCall    = $groom?->call_name ?: ($isDemoMode ? 'Kaesang' : '');
    $groomFull    = $groom?->full_name ?: ($isDemoMode ? 'Kaesang Pangarep, B.Sc.' : '');
    $groomOrder   = $groom?->order_text ?: ($isDemoMode ? 'Putra Bungsu dari' : '');
    $groomFather  = $groom?->father_name ?: ($isDemoMode ? 'Ir. H. Joko Widodo' : '');
    $groomMother  = $groom?->mother_name ?: ($isDemoMode ? 'Hj. Iriana Joko Widodo' : '');
    $groomParentsText = trim(implode(' & ', array_filter([$groomFather, $groomMother])));

    $quoteContentText = $invitation->quote_content ?: ($isDemoMode ? 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.' : '');
    $quoteDesktopDesc = $invitation->quote_content ?: ($isDemoMode ? 'Menjadi sebuah kehormatan dan kebahagiaan bagi kami sekeluarga untuk mengundang Anda merayakan awal dari ikatan suci pernikahan kami.' : '');
    $quoteRefText = $invitation->quote_title ?: ($isDemoMode ? 'QS. Ar-Rum: 21' : '');

    $bgMusic = $invitation->music_url ?? asset('templates/renjana/bg-sound.mp3');
    $bridePhoto = $isDemoMode ? asset('templates/renjana/bride.jpg') : '';
    if ($bride && !empty($bride->photo_url)) {
        $bridePhoto = (str_starts_with($bride->photo_url, 'http://') || str_starts_with($bride->photo_url, 'https://') || str_starts_with($bride->photo_url, '/')) ? $bride->photo_url : asset('storage/' . $bride->photo_url);
    }
    $groomPhoto = $isDemoMode ? asset('templates/renjana/groom.jpg') : '';
    if ($groom && !empty($groom->photo_url)) {
        $groomPhoto = (str_starts_with($groom->photo_url, 'http://') || str_starts_with($groom->photo_url, 'https://') || str_starts_with($groom->photo_url, '/')) ? $groom->photo_url : asset('storage/' . $groom->photo_url);
    }

    $coverPhoto = $invitation->cover_photo
        ? ((str_starts_with($invitation->cover_photo, 'http://') || str_starts_with($invitation->cover_photo, 'https://') || str_starts_with($invitation->cover_photo, '/'))
            ? $invitation->cover_photo
            : asset('storage/' . $invitation->cover_photo))
        : asset('templates/renjana/prewedding-desktop.jpg');
@endphp
<!DOCTYPE html>
<html lang="id" class="is-locked">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->title ?? ($isDemoMode ? 'The Wedding of Kaesang & Erina' : 'Undangan Pernikahan') }}</title>
    <meta name="description" content="Undangan Pernikahan Digital {{ $invitation->title ?? trim(implode(' & ', array_filter([$brideCall, $groomCall]))) }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $invitation->title ?? ($isDemoMode ? 'The Wedding of Kaesang & Erina' : 'Undangan Pernikahan') }}">
    <meta property="og:description" content="Bersama memohon doa restu dalam momen istimewa pernikahan kami.">
    <meta property="og:image" content="{{ asset('templates/renjana/bg-cover.jpg') }}">
    <meta property="og:type" content="website">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Upright:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Outfit:wght@300;400;500;600;700&family=Alex+Brush&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ── LOCAL FONTS (Extracted from Invitato Rominadia) ───────────────── */
        @font-face {
            font-family: 'BauerBodoni';
            src: url('{{ asset('templates/renjana/BauerBodoniRoman.otf') }}') format('opentype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'BodegaScript';
            src: url('{{ asset('templates/renjana/BodegaScript.otf') }}') format('opentype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'LoraCustom';
            src: url('{{ asset('templates/renjana/Lora-Regular.otf') }}') format('opentype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        /* ── DESIGN SYSTEM VARIABLES (Matching Invitato Botanical Palette) ── */
        :root {
            --renjana-primary: #1f6d71;       /* Deep Emerald Teal */
            --renjana-secondary: #5f726d;     /* Sage Pine Teal */
            --renjana-soft-sage: #a5b0a8;     /* Light Muted Sage */
            --renjana-olive-text: #464b41;    /* Deep Moss Olive Text */
            --renjana-bg-cream: #faf7f2;      /* Warm Linen / Cream Ivory */
            --renjana-card-bg: #ffffff;
            --renjana-border: rgba(95, 114, 109, 0.18);
            --renjana-gold: #cfaa64;
            --renjana-font-heading: 'BauerBodoni', 'Playfair Display', serif;
            --renjana-font-script: 'BodegaScript', 'Alex Brush', cursive;
            --renjana-font-body: 'Cormorant Upright', 'LoraCustom', serif;
            --renjana-font-sans: 'Outfit', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html {
            scroll-behavior: smooth;
            font-family: var(--renjana-font-body);
            background-color: #0d1e20;
            color: var(--renjana-olive-text);
        }

        body {
            background-color: #0f2729;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* ── SCROLL LOCKING STATES ────────────────────────────────────────── */
        /* State 1: Locked before opening invitation */
        html.is-locked,
        body.is-locked {
            overflow: hidden !important;
            height: 100vh !important;
            height: 100dvh !important;
            touch-action: none !important;
            -webkit-overflow-scrolling: auto !important;
        }

        body.is-locked .desktop-split-layout,
        body.is-locked .invitation-frame-wrap,
        body.is-locked .invitation-mobile-frame {
            overflow: hidden !important;
            height: 100vh !important;
            height: 100dvh !important;
            touch-action: none !important;
        }

        body.is-locked #mainInvitationBody {
            display: none !important;
        }

        /* State 2: Unlocked immediately upon opening (user can scroll anytime) */
        html.is-unlocked,
        body.is-unlocked {
            overflow-y: auto !important;
            height: auto !important;
            touch-action: auto !important;
        }

        body.is-unlocked .invitation-mobile-frame {
            height: auto !important;
            min-height: 100vh;
            overflow-x: clip;
            overflow-y: visible;
        }

        body.is-unlocked #mainInvitationBody {
            display: block !important;
            height: auto !important;
            overflow: visible !important;
        }

        /* ── DESKTOP SPLIT VIEW CONTAINER ────────────────────────────────── */
        .desktop-split-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Left Side Desktop Cover (Editorial Showcase) */
        .desktop-left-side {
            display: none;
        }

        @media (min-width: 1024px) {
            .desktop-left-side {
                display: flex;
                flex: 1;
                position: sticky;
                top: 0;
                height: 100vh;
                background-image: linear-gradient(180deg, rgba(15, 39, 41, 0.45) 0%, rgba(15, 39, 41, 0.85) 100%),
                                  url('{{ $coverPhoto }}');
                background-size: cover;
                background-position: center 25%;
                flex-direction: column;
                justify-content: space-between;
                padding: 60px 70px;
                color: #ffffff;
                z-index: 5;
            }

            .desktop-left-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: rgba(255, 255, 255, 0.12);
                backdrop-filter: blur(8px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                padding: 6px 18px;
                border-radius: 9999px;
                font-family: var(--renjana-font-sans);
                font-size: 0.8rem;
                letter-spacing: 2px;
                text-transform: uppercase;
                width: fit-content;
            }

            .desktop-left-title {
                font-family: var(--renjana-font-heading);
                font-size: 3.2rem;
                line-height: 1.15;
                font-weight: 400;
                letter-spacing: 1px;
                margin-bottom: 12px;
            }

            .desktop-left-names {
                font-family: var(--renjana-font-script);
                font-size: 5rem;
                color: #e5ece8;
                line-height: 1;
                margin-bottom: 16px;
                text-shadow: 0 4px 16px rgba(0, 0, 0, 0.4);
            }

            .desktop-left-desc {
                font-family: var(--renjana-font-body);
                font-size: 1.25rem;
                color: #d1ded8;
                max-width: 480px;
                line-height: 1.6;
            }

            .desktop-left-footer {
                font-family: var(--renjana-font-sans);
                font-size: 0.82rem;
                color: rgba(255, 255, 255, 0.65);
                letter-spacing: 1px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
            }

            .desktop-kreasi-pill {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: linear-gradient(135deg, var(--renjana-primary) 0%, #13484b 100%);
                color: #ffffff;
                border: 1px solid var(--renjana-gold);
                padding: 12px 24px;
                border-radius: 9999px;
                font-size: 0.9rem;
                font-weight: 600;
                letter-spacing: 0.5px;
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
                cursor: pointer;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
            }

            .desktop-kreasi-pill:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(31, 109, 113, 0.45);
            }
        }

        /* ── Mobile Trigger Studio Kreasi ───────────────────────────────── */
        .mobile-kreasi-pill {
            display: none;
        }

        @media (max-width: 1023px) {
            .mobile-kreasi-pill {
                position: fixed;
                bottom: 84px;
                right: 20px;
                z-index: 92;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: var(--renjana-primary);
                color: #ffffff;
                font-size: 0.82rem;
                font-weight: 600;
                letter-spacing: 0.5px;
                padding: 11px 18px;
                border-radius: 9999px;
                border: 1px solid var(--renjana-gold);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
                cursor: pointer;
                transition: transform 0.2s ease, background 0.2s ease;
                min-height: 44px;
            }

            .mobile-kreasi-pill:hover {
                background: #13484b;
                transform: translateY(-2px);
            }
        }

        /* ── Studio Kreasi: Drawer Panel ────────────────────────────────── */
        .studio-kreasi-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 39, 41, 0.7);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 10000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .studio-kreasi-backdrop.is-active {
            opacity: 1;
            pointer-events: auto;
        }

        .studio-kreasi-panel {
            position: fixed;
            top: 0;
            left: 0;
            width: 440px;
            max-width: 94vw;
            height: 100vh;
            height: 100dvh;
            background: #faf7f2;
            box-shadow: 20px 0 50px rgba(0, 0, 0, 0.45);
            border-right: 1px solid var(--renjana-border);
            z-index: 10001;
            transform: translateX(-100%);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }

        .studio-kreasi-panel.is-active {
            transform: translateX(0);
        }

        .kreasi-header {
            padding: 22px 24px;
            background: linear-gradient(135deg, var(--renjana-primary) 0%, #13484b 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid var(--renjana-gold);
        }

        .kreasi-header-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .kreasi-header-badge {
            background: rgba(255, 255, 255, 0.2);
            font-size: 0.68rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .kreasi-close-btn {
            background: none;
            border: none;
            color: #ffffff;
            cursor: pointer;
            padding: 6px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s ease;
        }

        .kreasi-close-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .kreasi-tabs-bar {
            display: flex;
            background: #eef2ef;
            border-bottom: 1px solid var(--renjana-border);
            padding: 6px 12px 0;
            gap: 6px;
        }

        .kreasi-tab-btn {
            flex: 1;
            padding: 10px 8px;
            background: none;
            border: none;
            border-bottom: 2px solid transparent;
            font-family: var(--renjana-font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--renjana-secondary);
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .kreasi-tab-btn.is-active {
            color: var(--renjana-primary);
            border-bottom-color: var(--renjana-primary);
            background: #faf7f2;
            border-radius: 8px 8px 0 0;
        }

        .kreasi-body {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
        }

        .kreasi-group-title {
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--renjana-primary);
            margin-bottom: 14px;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--renjana-border);
        }

        .kreasi-field {
            margin-bottom: 16px;
        }

        .kreasi-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--renjana-olive-text);
            margin-bottom: 6px;
        }

        .kreasi-input {
            width: 100%;
            padding: 10px 14px;
            font-family: var(--renjana-font-sans);
            font-size: 0.9rem;
            border: 1px solid #c2cdc6;
            border-radius: 8px;
            background: #ffffff;
            color: var(--renjana-olive-text);
            transition: border 0.2s ease, box-shadow 0.2s ease;
        }

        .kreasi-input:focus {
            outline: none;
            border-color: var(--renjana-primary);
            box-shadow: 0 0 0 3px rgba(31, 109, 113, 0.18);
        }

        .kreasi-file-row {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .kreasi-file-tip {
            font-size: 0.72rem;
            color: var(--renjana-secondary);
            line-height: 1.4;
        }

        .kreasi-info-card {
            background: #edf3f0;
            border: 1px solid var(--renjana-border);
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 0.78rem;
            color: var(--renjana-primary);
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-top: 16px;
            line-height: 1.45;
        }

        .kreasi-footer {
            padding: 16px 20px;
            background: #edf3f0;
            border-top: 1px solid var(--renjana-border);
            display: flex;
            gap: 10px;
        }

        .kreasi-btn-reset {
            flex: 1;
            padding: 10px 14px;
            background: #ffffff;
            border: 1px solid #c2cdc6;
            border-radius: 8px;
            font-family: var(--renjana-font-sans);
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--renjana-secondary);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .kreasi-btn-reset:hover {
            background: #e2ece6;
            color: var(--renjana-primary);
        }

        .kreasi-btn-apply {
            flex: 1;
            padding: 10px 14px;
            background: var(--renjana-primary);
            border: none;
            border-radius: 8px;
            font-family: var(--renjana-font-sans);
            font-size: 0.84rem;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .kreasi-btn-apply:hover {
            background: #13484b;
        }

        .kreasi-btn-order {
            flex: 1.2;
            padding: 10px 14px;
            background: linear-gradient(135deg, var(--renjana-gold) 0%, #b38b42 100%);
            border: none;
            border-radius: 8px;
            font-family: var(--renjana-font-sans);
            font-size: 0.84rem;
            font-weight: 700;
            color: #ffffff;
            text-align: center;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(207, 170, 100, 0.3);
            transition: transform 0.2s ease;
        }

        .kreasi-btn-order:hover {
            transform: translateY(-1px);
        }

        /* Right Side Mobile Column (Invitation Main Container) */
        .invitation-frame-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
            background: #0f2729;
            min-height: 100vh;
        }

        @media (min-width: 1024px) {
            .invitation-frame-wrap {
                width: 480px;
                flex-shrink: 0;
                box-shadow: -10px 0 40px rgba(0, 0, 0, 0.45);
                border-left: 1px solid rgba(255, 255, 255, 0.08);
                height: 100vh;
                overflow-y: hidden;
            }

            body.is-unlocked .invitation-frame-wrap {
                overflow-y: auto !important;
            }
        }

        .invitation-mobile-frame {
            width: 100%;
            max-width: 480px;
            background: var(--renjana-bg-cream);
            position: relative;
            min-height: 100vh;
            overflow-x: clip;
            box-shadow: 0 0 40px rgba(0,0,0,0.3);
        }

        /* ── KEYFRAME ANIMATIONS ─────────────────────────────────────────── */
        @keyframes coverZoomIn {
            0% { opacity: 0; transform: scale(1.15); }
            100% { opacity: 1; transform: scale(1); }
        }
        .anim-cover-zoom {
            animation: coverZoomIn 3.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes flowerSway {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(3.5deg); }
            100% { transform: rotate(-2deg); }
        }
        @keyframes flowerSwayInvert {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(-3.5deg); }
            100% { transform: rotate(2deg); }
        }
        .anim-flower-sway {
            animation: flowerSway 6s ease-in-out infinite alternate;
        }
        .anim-flower-sway-invert {
            animation: flowerSwayInvert 6s ease-in-out infinite alternate;
        }

        @keyframes butterflyFly {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            25% { transform: translate(6px, -10px) rotate(6deg) scaleX(0.92); }
            50% { transform: translate(0, -18px) rotate(0deg) scale(1); }
            75% { transform: translate(-6px, -10px) rotate(-6deg) scaleX(0.92); }
            100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        }
        .anim-butterfly {
            animation: butterflyFly 6.5s ease-in-out infinite;
        }

        @keyframes heartPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); box-shadow: 0 6px 20px rgba(31, 109, 113, 0.4); }
            100% { transform: scale(1); }
        }
        .anim-heart-pulse {
            animation: heartPulse 2s ease-in-out infinite;
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .anim-spin-music {
            animation: spinSlow 8s linear infinite;
        }

        /* ── SECTION 1: COVER HERO LOCK SCREEN ───────────────────────────── */
        .cover-hero-section {
            position: relative;
            width: 100%;
            height: 100vh;
            min-height: 640px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            background: #182b2c;
            color: #ffffff;
            z-index: 40;
            transition: transform 0.9s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.8s ease;
        }

        .cover-hero-section.opened {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
        }

        .cover-hero-bg {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('templates/renjana/bg-cover.jpg') }}');
            background-size: cover;
            background-position: center top;
            z-index: 1;
        }

        .cover-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 39, 41, 0.3) 0%, rgba(15, 39, 41, 0.6) 55%, rgba(15, 39, 41, 0.9) 100%);
            z-index: 2;
        }

        /* Top Botanical Foliage */
        .botanical-top-wrap {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 240px;
            pointer-events: none;
            z-index: 10;
        }

        .tree-top-left {
            position: absolute;
            top: -15px;
            left: -110px;
            width: 78%;
            max-width: 320px;
            transform-origin: top left;
        }

        .tree-top-right {
            position: absolute;
            top: 0;
            right: -30px;
            width: 48%;
            max-width: 200px;
            transform-origin: top right;
        }

        .flower-top-1 {
            position: absolute;
            top: 0;
            left: 0;
            width: 25%;
            max-width: 100px;
        }

        .flower-top-2 {
            position: absolute;
            top: 15px;
            left: 0;
            width: 18%;
            max-width: 75px;
            transform: scaleX(-1);
        }

        .flower-top-3 {
            position: absolute;
            top: 70px;
            left: -10px;
            width: 20%;
            max-width: 80px;
        }

        .flower-top-right-1 {
            position: absolute;
            top: 0;
            right: 0;
            width: 25%;
            max-width: 100px;
            transform: scaleX(-1);
        }

        .flower-top-right-2 {
            position: absolute;
            top: 20px;
            right: 0;
            width: 18%;
            max-width: 75px;
        }

        /* Center Content */
        .cover-center-content {
            position: relative;
            z-index: 20;
            padding: 80px 24px 0;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .cover-monogram {
            width: 110px;
            height: auto;
            margin-bottom: 18px;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.4));
        }

        .cover-pre-title {
            font-family: var(--renjana-font-heading);
            font-size: 0.95rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #d1ded8;
            margin-bottom: 8px;
        }

        .cover-couple-names-wrap {
            position: relative;
            display: inline-block;
            margin-bottom: 12px;
        }

        .cover-couple-names {
            font-family: var(--renjana-font-script);
            font-size: 4.2rem;
            color: #ffffff;
            line-height: 1.1;
            text-shadow: 0 4px 16px rgba(0, 0, 0, 0.5);
        }

        .cover-butterfly-icon {
            position: absolute;
            right: -24px;
            top: 4px;
            width: 38px;
            height: auto;
            transform: scaleX(-1);
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.3));
        }

        /* Bottom Guest Pill & Open Button */
        .cover-bottom-content {
            position: relative;
            z-index: 25;
            padding: 0 24px 65px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .cover-guest-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 10px 24px;
            border-radius: 16px;
            width: 100%;
            max-width: 340px;
        }

        .cover-guest-label {
            font-family: var(--renjana-font-sans);
            font-size: 0.72rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #c4d4cd;
            margin-bottom: 2px;
        }

        .cover-guest-name {
            font-family: var(--renjana-font-heading);
            font-size: 1.35rem;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .btn-open-invitation {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, #a5b0a8 0%, #5f726d 100%);
            color: #ffffff;
            border: none;
            border-radius: 9999px;
            padding: 12px 32px;
            font-family: var(--renjana-font-heading);
            font-size: 1.05rem;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 4px 18px rgba(31, 109, 113, 0.45);
            transition: all 0.3s ease;
        }

        .btn-open-invitation:hover {
            opacity: 0.95;
            transform: translateY(-2px);
        }

        /* Bottom Botanical Foliage */
        .botanical-bottom-wrap {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 180px;
            pointer-events: none;
            z-index: 10;
        }

        .bottom-leaf-left {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 32%;
            max-width: 140px;
        }

        .bottom-flower-left {
            position: absolute;
            bottom: 12px;
            left: 12px;
            width: 24%;
            max-width: 110px;
        }

        .bottom-leaf-right {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 32%;
            max-width: 140px;
            transform: scaleX(-1);
        }

        .bottom-flower-right {
            position: absolute;
            bottom: 12px;
            right: 12px;
            width: 24%;
            max-width: 110px;
            transform: scaleX(-1);
        }

        /* ── MAIN INVITATION CONTENT AREA ────────────────────────────────── */
        .main-invitation-body {
            position: relative;
            background: var(--renjana-bg-cream) url('{{ asset('templates/renjana/bg-content.jpg') }}') repeat-y center top;
            background-size: 100% auto;
            color: var(--renjana-olive-text);
            z-index: 1;
            padding-bottom: 0;
        }

        /* ── CINEMATIC MOTION VIDEO HERO (ENCHANTED GARDEN GATEWAY) ────────── */
        .renjana-motion-section {
            position: relative;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            min-height: 100vh;
            min-height: 100dvh;
            background: #182b2c;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .renjana-motion-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .renjana-motion-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            pointer-events: none;
        }

        .motion-flower-top {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 82%;
            max-width: 420px;
            z-index: 10;
            pointer-events: none;
        }

        .motion-flower-left {
            position: absolute;
            bottom: 40px;
            left: -12px;
            width: 32%;
            max-width: 155px;
            z-index: 10;
            pointer-events: none;
        }

        .motion-flower-right {
            position: absolute;
            bottom: 40px;
            right: -12px;
            width: 32%;
            max-width: 155px;
            z-index: 10;
            pointer-events: none;
            transform: scaleX(-1);
        }

        .motion-bottom-gradient {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 150px;
            background: linear-gradient(to bottom, rgba(250, 247, 242, 0) 0%, rgba(250, 247, 242, 0.7) 60%, var(--renjana-bg-cream) 100%);
            z-index: 12;
            pointer-events: none;
        }

        /* ── STICKY BOTANICAL CANOPY OVERLAY (ROMI NADIA INVITATO SIGNATURE) ─── */
        .renjana-sticky-canopy {
            position: sticky;
            top: 0;
            left: 0;
            width: 100%;
            height: 0;
            z-index: 35;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }

        .sticky-canopy-inner {
            position: relative;
            width: 100%;
            height: 220px;
            pointer-events: none;
        }

        .sticky-tree-left {
            position: absolute;
            top: -15px;
            left: -110px;
            width: 78%;
            max-width: 320px;
            transform-origin: top left;
            pointer-events: none;
            z-index: 2;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.12));
        }

        .sticky-tree-right {
            position: absolute;
            top: 0;
            right: -30px;
            width: 48%;
            max-width: 200px;
            transform-origin: top right;
            pointer-events: none;
            z-index: 2;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.12));
        }

        .sticky-flower-1 {
            position: absolute;
            top: 0;
            left: 0;
            width: 25%;
            max-width: 100px;
            pointer-events: none;
            z-index: 3;
        }

        .sticky-flower-2 {
            position: absolute;
            top: 15px;
            left: 0;
            width: 18%;
            max-width: 75px;
            transform: scaleX(-1);
            pointer-events: none;
            z-index: 4;
        }

        .sticky-flower-3 {
            position: absolute;
            top: 70px;
            left: -10px;
            width: 20%;
            max-width: 80px;
            pointer-events: none;
            z-index: 5;
        }

        .sticky-flower-right-1 {
            position: absolute;
            top: 0;
            right: 0;
            width: 25%;
            max-width: 100px;
            transform: scaleX(-1);
            pointer-events: none;
            z-index: 3;
        }

        .sticky-flower-right-2 {
            position: absolute;
            top: 20px;
            right: 0;
            width: 18%;
            max-width: 75px;
            pointer-events: none;
            z-index: 4;
        }

        /* Motion Video Scroll Down Prompt (Immediate Scroll without Waiting) */
        .motion-scroll-down-cue {
            position: absolute;
            bottom: 22px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            z-index: 25;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .motion-scroll-down-cue:hover {
            opacity: 0.85;
            transform: translateX(-50%) translateY(-2px);
        }

        .cue-chevron-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
        }

        .cue-text {
            font-family: var(--renjana-font-sans);
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.8);
        }

        @keyframes bounceDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(6px); }
        }

        .anim-bounce {
            animation: bounceDown 1.8s ease-in-out infinite;
        }

        @keyframes bounceSlow {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-8px);
            }
        }

        .anim-bounce-slow {
            animation: bounceSlow 2s ease-in-out infinite;
        }

        /* Section Layout Common */
        .renjana-section {
            padding: 70px 24px;
            position: relative;
            text-align: center;
        }

        .renjana-sec-tag {
            display: inline-block;
            font-family: var(--renjana-font-heading);
            font-size: 0.85rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--renjana-secondary);
            margin-bottom: 8px;
        }

        .renjana-sec-title {
            font-family: var(--renjana-font-script);
            font-size: 3.5rem;
            color: var(--renjana-primary);
            line-height: 1.15;
            margin-bottom: 18px;
        }

        .renjana-divider-leaf {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin: 0 auto 32px;
            width: 100%;
            max-width: 260px;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(95, 114, 109, 0.4), transparent);
        }

        .divider-symbol {
            color: var(--renjana-primary);
            font-size: 1.2rem;
        }

        /* ── SECTION 2: DEDICATED GUEST SALUTATION (YTH. TAMU) ───────────── */
        .renjana-guest-section {
            padding: 60px 24px 30px;
            position: relative;
            text-align: center;
        }

        .guest-card-container {
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(31, 109, 113, 0.25);
            border-radius: 24px;
            padding: 36px 24px;
            box-shadow: 0 12px 35px rgba(31, 109, 113, 0.08);
            max-width: 420px;
            margin: 0 auto 30px;
            text-align: center;
        }

        .guest-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(31, 109, 113, 0.08);
            border: 1px solid rgba(31, 109, 113, 0.2);
            border-radius: 9999px;
            padding: 5px 16px;
            font-family: var(--renjana-font-sans);
            font-size: 0.78rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--renjana-primary);
            font-weight: 600;
            margin-bottom: 16px;
        }

        .guest-salutation-label {
            font-family: var(--renjana-font-heading);
            font-size: 1.15rem;
            color: #6a7770;
            font-weight: 400;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .guest-salutation-fullname {
            font-family: var(--renjana-font-heading);
            font-size: 2.1rem;
            font-weight: 700;
            color: var(--renjana-primary);
            line-height: 1.25;
            margin-bottom: 14px;
            letter-spacing: 0.5px;
            text-shadow: 0 2px 8px rgba(95, 114, 109, 0.15);
        }

        .guest-salutation-desc {
            font-family: var(--renjana-font-body);
            font-size: 1.05rem;
            line-height: 1.65;
            color: var(--renjana-olive-text);
            max-width: 340px;
            margin: 0 auto;
        }

        /* ── SECTION 3: ARCHED AYAT & DOA QUOTE ──────────────────────────── */
        .renjana-intro-section {
            padding: 25px 20px 40px;
            position: relative;
            text-align: center;
        }

        .arched-ayat-card {
            position: relative;
            max-width: 92%;
            margin: 0 auto;
            min-height: 420px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-top-left-radius: 200px;
            border-top-right-radius: 200px;
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
            border: 1.5px solid rgba(31, 109, 113, 0.35);
            box-shadow: 0 16px 40px rgba(31, 109, 113, 0.1);
            padding: 55px 24px 38px;
            text-align: center;
        }

        .arched-bird-left {
            position: absolute;
            top: 75px;
            left: -12px;
            width: 72px;
            height: auto;
            opacity: 0.65;
            pointer-events: none;
            filter: drop-shadow(0 2px 4px rgba(31, 109, 113, 0.2));
        }

        .arched-bird-right {
            position: absolute;
            top: 130px;
            right: -12px;
            width: 72px;
            height: auto;
            opacity: 0.65;
            transform: scaleX(-1);
            pointer-events: none;
            filter: drop-shadow(0 2px 4px rgba(31, 109, 113, 0.2));
        }

        .arched-pre-title {
            font-family: var(--renjana-font-heading);
            font-size: 0.85rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--renjana-secondary);
            display: block;
            margin-bottom: 6px;
        }

        .arched-couple-names {
            font-family: var(--renjana-font-script);
            font-size: 3.2rem;
            color: var(--renjana-primary);
            line-height: 1.15;
            margin-bottom: 22px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .quote-arabic {
            font-size: 1.3rem;
            line-height: 2.1;
            direction: rtl;
            color: var(--renjana-primary);
            margin-bottom: 16px;
            font-family: 'Amiri', serif, sans-serif;
        }

        .quote-meaning {
            font-size: 1.05rem;
            font-style: italic;
            color: #555e58;
            line-height: 1.7;
            margin-bottom: 14px;
        }

        .quote-source {
            font-family: var(--renjana-font-sans);
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--renjana-secondary);
            text-transform: uppercase;
        }

        /* ── SECTION 3: THE COUPLE (MEMPELAI) ────────────────────────────── */
        .couple-card-container {
            display: flex;
            flex-direction: column;
            gap: 40px;
            margin-top: 20px;
        }

        .mempelai-card {
            background: #ffffff;
            border: 1px solid var(--renjana-border);
            border-radius: 24px;
            padding: 32px 20px;
            box-shadow: 0 8px 24px rgba(31, 109, 113, 0.04);
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Arched Photo Frame */
        .mempelai-photo-arch {
            width: 170px;
            height: 230px;
            border-radius: 100px 100px 16px 16px;
            overflow: hidden;
            position: relative;
            border: 4px solid #ffffff;
            box-shadow: 0 10px 25px rgba(31, 109, 113, 0.15);
            margin-bottom: 20px;
            background: #eef2f0;
        }

        .mempelai-photo-arch img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            transition: transform 0.4s ease;
        }

        .mempelai-photo-arch:hover img {
            transform: scale(1.04);
        }

        .mempelai-call-name {
            font-family: var(--renjana-font-script);
            font-size: 3.2rem;
            color: var(--renjana-primary);
            line-height: 1;
            margin-bottom: 6px;
        }

        .mempelai-full-name {
            font-family: var(--renjana-font-heading);
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--renjana-olive-text);
            margin-bottom: 10px;
        }

        .mempelai-parents {
            font-size: 1rem;
            color: #616c66;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .btn-instagram-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f0f5f3;
            color: var(--renjana-secondary);
            border: 1px solid rgba(95, 114, 109, 0.25);
            padding: 6px 16px;
            border-radius: 9999px;
            font-family: var(--renjana-font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-instagram-pill:hover {
            background: var(--renjana-secondary);
            color: #ffffff;
        }

        .couple-ampersand-circle {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: var(--renjana-primary);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-family: var(--renjana-font-script);
            font-size: 2.2rem;
            margin: -10px auto;
            box-shadow: 0 4px 15px rgba(31, 109, 113, 0.3);
            z-index: 5;
        }

        /* ── SECTION 4: SAVE THE DATE & COUNTDOWN ─────────────────────────── */
        .countdown-row-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin: 24px auto 36px;
            max-width: 380px;
        }

        .countdown-item-box {
            background: #ffffff;
            border: 1px solid var(--renjana-border);
            border-radius: 14px;
            padding: 14px 6px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
            text-align: center;
        }

        .cd-number {
            font-family: var(--renjana-font-heading);
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--renjana-primary);
            line-height: 1;
        }

        .cd-label {
            font-family: var(--renjana-font-sans);
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #718079;
            margin-top: 4px;
        }

        /* Event Cards */
        .events-cards-wrap {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .event-detail-card {
            background: #ffffff;
            border: 1px solid var(--renjana-border);
            border-radius: 24px;
            padding: 30px 22px;
            box-shadow: 0 8px 24px rgba(31, 109, 113, 0.04);
            position: relative;
            text-align: center;
        }

        .event-card-type {
            display: inline-block;
            font-family: var(--renjana-font-sans);
            font-size: 0.72rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #ffffff;
            background: var(--renjana-primary);
            padding: 4px 14px;
            border-radius: 9999px;
            margin-bottom: 12px;
        }

        .event-card-name {
            font-family: var(--renjana-font-heading);
            font-size: 1.75rem;
            color: var(--renjana-olive-text);
            margin-bottom: 14px;
        }

        .event-info-line {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 1.1rem;
            color: #4b5550;
            margin-bottom: 6px;
        }

        .event-venue-text {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--renjana-primary);
            margin-top: 8px;
        }

        .event-address-text {
            font-size: 0.95rem;
            color: #6a7670;
            line-height: 1.5;
            margin: 4px 0 18px;
        }

        .event-btn-row {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-event-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            border-radius: 9999px;
            font-family: var(--renjana-font-sans);
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-event-primary {
            background: var(--renjana-primary);
            color: #ffffff;
            border: 1px solid var(--renjana-primary);
        }

        .btn-event-primary:hover {
            opacity: 0.92;
        }

        .btn-event-ghost {
            background: transparent;
            color: var(--renjana-secondary);
            border: 1px solid var(--renjana-secondary);
        }

        .btn-event-ghost:hover {
            background: #f0f5f3;
        }

        /* ── SECTION 5: LOVE STORY ───────────────────────────────────────── */
        .story-timeline-wrap {
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: relative;
            padding: 10px 0;
        }

        .story-timeline-wrap::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 20px;
            bottom: 20px;
            width: 2px;
            background: linear-gradient(180deg, var(--renjana-soft-sage), var(--renjana-primary), var(--renjana-soft-sage));
        }

        .story-card-item {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            position: relative;
            text-align: left;
        }

        .story-point-dot {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--renjana-card-bg);
            border: 3px solid var(--renjana-primary);
            display: grid;
            place-items: center;
            font-family: var(--renjana-font-heading);
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--renjana-primary);
            flex-shrink: 0;
            z-index: 2;
            box-shadow: 0 4px 10px rgba(0,0,0,0.06);
        }

        .story-content-card {
            background: #ffffff;
            border: 1px solid var(--renjana-border);
            border-radius: 18px;
            padding: 20px 22px;
            flex: 1;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.02);
        }

        .story-year-pill {
            font-family: var(--renjana-font-sans);
            font-size: 0.72rem;
            font-weight: 700;
            color: var(--renjana-secondary);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .story-card-title {
            font-family: var(--renjana-font-heading);
            font-size: 1.25rem;
            color: var(--renjana-olive-text);
            margin-bottom: 8px;
        }

        .story-card-desc {
            font-size: 0.98rem;
            color: #5d6761;
            line-height: 1.6;
        }

        /* ── SECTION 6: RUNNING GALLERY AUTO-SLIDER ──────────────────────── */
        .gallery-slider-section {
            padding: 65px 0 45px !important;
            position: relative;
            text-align: center;
            overflow: hidden;
            width: 100%;
        }

        .gallery-marquee-wrap {
            position: relative;
            width: 100%;
            overflow: hidden;
            margin-top: 24px;
            padding: 10px 0;
            mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
            -webkit-mask-image: linear-gradient(to right, transparent 0%, black 8%, black 92%, transparent 100%);
        }

        .gallery-marquee-track {
            display: flex;
            gap: 16px;
            width: max-content;
            animation: galleryScroll 28s linear infinite;
            will-change: transform;
            cursor: grab;
        }

        .gallery-marquee-track:hover,
        .gallery-marquee-track:active {
            animation-play-state: paused;
        }

        @keyframes galleryScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        .gallery-slide-card {
            position: relative;
            width: 230px;
            height: 320px;
            border-radius: 20px;
            overflow: hidden;
            flex-shrink: 0;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(31, 109, 113, 0.16);
            border: 2px solid rgba(255, 255, 255, 0.9);
            background: #182b2c;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
        }

        .gallery-slide-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 16px 35px rgba(31, 109, 113, 0.28);
        }

        .gallery-slide-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s ease;
        }

        .gallery-slide-card:hover img {
            transform: scale(1.06);
        }

        .gallery-slide-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 65%, rgba(15, 39, 41, 0.6) 100%);
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 14px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-slide-card:hover .gallery-slide-overlay {
            opacity: 1;
        }

        .gallery-slide-zoom-btn {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(6px);
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--renjana-primary);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .gallery-hint-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: var(--renjana-font-sans);
            font-size: 0.78rem;
            color: #7b8882;
            margin-top: 20px;
            background: rgba(31, 109, 113, 0.06);
            border: 1px solid rgba(31, 109, 113, 0.15);
            padding: 5px 14px;
            border-radius: 9999px;
        }

        /* ── SECTION 7: RSVP & UCAPAN DOA ────────────────────────────────── */
        .rsvp-form-card {
            background: #ffffff;
            border: 1px solid var(--renjana-border);
            border-radius: 24px;
            padding: 30px 22px;
            box-shadow: 0 8px 30px rgba(31, 109, 113, 0.05);
            margin-bottom: 36px;
            text-align: left;
        }

        .form-group-item {
            margin-bottom: 18px;
        }

        .form-label-title {
            display: block;
            font-family: var(--renjana-font-sans);
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--renjana-olive-text);
            margin-bottom: 6px;
        }

        .form-input-control {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #d4ded8;
            font-family: var(--renjana-font-sans);
            font-size: 0.9rem;
            background: #fbfdfc;
            color: var(--renjana-olive-text);
            transition: border-color 0.2s ease;
        }

        .form-input-control:focus {
            outline: none;
            border-color: var(--renjana-primary);
            background: #ffffff;
        }

        .btn-submit-rsvp {
            width: 100%;
            padding: 13px;
            border-radius: 9999px;
            background: var(--renjana-primary);
            color: #ffffff;
            border: none;
            font-family: var(--renjana-font-heading);
            font-size: 1.05rem;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(31, 109, 113, 0.35);
            transition: all 0.2s ease;
        }

        .btn-submit-rsvp:hover {
            opacity: 0.92;
        }

        /* Wishes Stream Feed */
        .wishes-feed-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-height: 420px;
            overflow-y: auto;
            padding-right: 4px;
            text-align: left;
        }

        .wishes-feed-list::-webkit-scrollbar {
            width: 5px;
        }
        .wishes-feed-list::-webkit-scrollbar-thumb {
            background: #c2d1cb;
            border-radius: 10px;
        }

        .wish-single-bubble {
            background: #ffffff;
            border: 1px solid var(--renjana-border);
            border-radius: 16px;
            padding: 16px 18px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }

        .wish-bubble-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .wish-sender-title {
            font-family: var(--renjana-font-heading);
            font-weight: 600;
            font-size: 1.05rem;
            color: var(--renjana-primary);
        }

        .wish-time-pill {
            font-family: var(--renjana-font-sans);
            font-size: 0.68rem;
            color: #8c9b94;
        }

        .wish-message-body {
            font-size: 0.96rem;
            color: #555e58;
            line-height: 1.5;
        }

        /* ── SECTION 8: WEDDING GIFT (TANDA KASIH) ────────────────────────── */
        .gift-cards-list {
            display: flex;
            flex-direction: column;
            gap: 18px;
            margin-top: 20px;
        }

        .gift-account-card {
            background: #ffffff;
            border: 1px solid var(--renjana-border);
            border-radius: 20px;
            padding: 24px 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.03);
            text-align: center;
        }

        .bank-badge-title {
            display: inline-block;
            font-family: var(--renjana-font-sans);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 3px 12px;
            background: #edf5f2;
            color: var(--renjana-primary);
            border-radius: 9999px;
            margin-bottom: 8px;
        }

        .account-number-mono {
            font-family: 'SFMono-Regular', Consolas, monospace;
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--renjana-olive-text);
            letter-spacing: 1px;
            margin: 6px 0;
        }

        .account-holder-name {
            font-size: 1rem;
            color: #65706a;
            margin-bottom: 14px;
        }

        .btn-copy-account {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 18px;
            border-radius: 9999px;
            border: 1px solid var(--renjana-primary);
            background: #fbfdfc;
            color: var(--renjana-primary);
            font-family: var(--renjana-font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-copy-account:hover {
            background: var(--renjana-primary);
            color: #ffffff;
        }

        /* ── SECTION 9: CLOSING & THANK YOU ──────────────────────────────── */
        .closing-section {
            padding: 80px 24px 40px;
            text-align: center;
            position: relative;
        }

        .closing-couple-names {
            font-family: var(--renjana-font-script);
            font-size: 4rem;
            color: var(--renjana-primary);
            line-height: 1;
            margin: 20px 0 10px;
        }

        .closing-family-note {
            font-family: var(--renjana-font-heading);
            font-size: 1.15rem;
            color: #616c66;
            margin-bottom: 30px;
        }

        /* ── FLOATING AUDIO & BOTTOM CONTROLS ────────────────────────────── */
        .floating-audio-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: var(--renjana-primary);
            color: #ffffff;
            border: 2px solid #ffffff;
            display: grid;
            place-items: center;
            cursor: pointer;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
            z-index: 99;
            transition: transform 0.2s ease;
        }

        .floating-audio-btn:hover {
            transform: scale(1.08);
        }

        /* Toast Feedback */
        .toast-notification {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%) translateY(-100px);
            background: #182b2c;
            color: #ffffff;
            padding: 10px 22px;
            border-radius: 9999px;
            font-family: var(--renjana-font-sans);
            font-size: 0.82rem;
            font-weight: 500;
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 9999;
            opacity: 0;
            transition: transform 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.35s ease;
        }

        .toast-notification.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* Modal Lightbox for Gallery */
        .lightbox-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 39, 41, 0.94);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            padding: 20px;
        }

        .lightbox-modal.active {
            opacity: 1;
            pointer-events: auto;
        }

        .lightbox-modal img {
            max-width: 92vw;
            max-height: 85vh;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
            object-fit: contain;
        }

        .lightbox-close-btn {
            position: absolute;
            top: 24px;
            right: 24px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            cursor: pointer;
        }
    </style>
</head>
<body class="is-locked">

{{-- Audio Element --}}
<audio id="invitationAudio" loop preload="none">
    <source src="{{ $bgMusic }}" type="audio/mp3">
</audio>

{{-- Toast Notification --}}
<div id="toastNotification" class="toast-notification">
    <i data-lucide="check-circle" style="width: 16px; height: 16px; color: #10b981;"></i>
    <span id="toastMessage">Tersalin ke clipboard!</span>
</div>

{{-- Lightbox Modal --}}
<div id="lightboxModal" class="lightbox-modal" onclick="closeLightbox()">
    <button class="lightbox-close-btn" aria-label="Tutup Galeri">
        <i data-lucide="x" style="width: 20px; height: 20px;"></i>
    </button>
    <img id="lightboxImg" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'%3E%3C/svg%3E" alt="Pratinjau Foto">
</div>

{{-- Floating Music Controller --}}
<button type="button" id="musicToggleBtn" class="floating-audio-btn" aria-label="Toggle Musik">
    <i data-lucide="music" id="musicIcon" style="width: 20px; height: 20px;"></i>
</button>

{{-- Floating Mobile Studio Kreasi Button --}}
<button type="button" class="mobile-kreasi-pill btn-open-kreasi" aria-label="Buka Studio Kreasi">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
    <span>Studio Kreasi</span>
</button>

<div class="desktop-split-layout">
    {{-- ── LEFT EDITORIAL SHOWCASE (Desktop View Only) ───────────────── --}}
    <div class="desktop-left-side">
        <div>
            <div class="desktop-left-badge">Luxury Botanical Series</div>
            <div style="margin-top: 28px;">
                <h1 class="desktop-left-title">THE WEDDING OF</h1>
                <div class="desktop-left-names" data-live="couple-title"><span data-live="groom-call">{{ $groomCall }}</span>@if($groomCall !== '' && $brideCall !== '') &amp; @endif<span data-live="bride-call">{{ $brideCall }}</span></div>
                @if($quoteDesktopDesc !== '')
                <p class="desktop-left-desc" data-live="quote-text">
                    {{ $quoteDesktopDesc }}
                </p>
                @endif
                @if($quoteRefText !== '')
                <div style="margin-top: 10px; font-size: 0.88rem; color: var(--renjana-gold); font-weight: 600;" data-live="quote-ref">
                    {{ $quoteRefText }}
                </div>
                @endif
            </div>
        </div>

        <div class="desktop-left-footer">
            <div>
                @if($firstEvent?->location_name || $isDemoMode)
                <div>{{ $firstEvent?->location_name ?? 'Pendopo Agung Royal Ambarrukmo' }}</div>
                @endif
                <div style="margin-top: 4px; opacity: 0.8;">Platform Undangan Digital Invitation by Ragnala</div>
            </div>
            <button type="button" class="desktop-kreasi-pill btn-open-kreasi" aria-label="Buka Studio Kreasi">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Studio Kreasi</span>
            </button>
        </div>
    </div>

    {{-- ── RIGHT INVITATION WORKSPACE (Mobile Frame) ─────────────────── --}}
    <div class="invitation-frame-wrap">
        <main class="invitation-mobile-frame">

            {{-- ── SECTION 1: COVER HERO LOCK SCREEN ─────────────────────── --}}
            <section id="coverHeroSection" class="cover-hero-section">
                <div class="cover-hero-bg anim-cover-zoom"></div>
                <div class="cover-hero-overlay"></div>

                {{-- Botanical Top Hanging Trees & Flowers --}}
                <div class="botanical-top-wrap">
                    <img src="{{ asset('templates/renjana/top-pohon-1.webp') }}" alt="Tree Left" class="tree-top-left anim-flower-sway">
                    <img src="{{ asset('templates/renjana/top-pohon-2.webp') }}" alt="Tree Right" class="tree-top-right anim-flower-sway-invert">
                    <img src="{{ asset('templates/renjana/top-flower-1.webp') }}" alt="Flower" class="flower-top-1">
                    <img src="{{ asset('templates/renjana/top-flower-2.webp') }}" alt="Flower" class="flower-top-2">
                    <img src="{{ asset('templates/renjana/top-flower-3.webp') }}" alt="Flower" class="flower-top-3 anim-flower-sway">
                    <img src="{{ asset('templates/renjana/top-flower-1.webp') }}" alt="Flower" class="flower-top-right-1">
                    <img src="{{ asset('templates/renjana/top-flower-2.webp') }}" alt="Flower" class="flower-top-right-2">
                </div>

                {{-- Center Monogram & Title --}}
                <div class="cover-center-content">
                    <img src="{{ asset('templates/renjana/logo.png') }}" alt="Monogram" class="cover-monogram">
                    <p class="cover-pre-title">THE WEDDING OF</p>
                    <div class="cover-couple-names-wrap">
                        <h2 class="cover-couple-names" data-live="couple-title"><span data-live="groom-call">{{ $groomCall }}</span>@if($groomCall !== '' && $brideCall !== '') &amp; @endif<span data-live="bride-call">{{ $brideCall }}</span></h2>
                        <img src="{{ asset('templates/renjana/butterfly.png') }}" alt="Butterfly" class="cover-butterfly-icon anim-butterfly">
                    </div>
                </div>

                {{-- Bottom Guest Info & Open Invitation Button --}}
                <div class="cover-bottom-content">
                    <div class="cover-guest-card">
                        <div class="cover-guest-label">Kepada Yth. Bapak/Ibu/Saudara/i:</div>
                        <div class="cover-guest-name" data-live="guest-name">{{ $guestName }}</div>
                    </div>

                    <button type="button" id="btnOpenInvitation" class="btn-open-invitation anim-heart-pulse">
                        <i data-lucide="mail-open" style="width: 18px; height: 18px;"></i>
                        <span>Buka Undangan</span>
                    </button>
                </div>

                {{-- Bottom Botanical Flowers & Leaves --}}
                <div class="botanical-bottom-wrap">
                    <img src="{{ asset('templates/renjana/bottom-daun-1.png') }}" alt="Leaf" class="bottom-leaf-left">
                    <img src="{{ asset('templates/renjana/bottom-flower-1.webp') }}" alt="Flower" class="bottom-flower-left anim-flower-sway">
                    <img src="{{ asset('templates/renjana/bottom-daun-3.webp') }}" alt="Leaf" class="bottom-leaf-right">
                    <img src="{{ asset('templates/renjana/bottom-flower-2.webp') }}" alt="Flower" class="bottom-flower-right anim-flower-sway-invert">
                </div>
            </section>

            {{-- ── MAIN SCROLLABLE CONTENT ────────────────────────────────── --}}
            <div id="mainInvitationBody" class="main-invitation-body">

                {{-- ── STICKY BOTANICAL CANOPY OVERLAY (ROMI NADIA INVITATO SIGNATURE) ── --}}
                <div class="renjana-sticky-canopy" id="stickyTopCanopy">
                    <div class="sticky-canopy-inner">
                        <img src="{{ asset('templates/renjana/top-pohon-1.webp') }}" alt="Tree Canopy Left" class="sticky-tree-left anim-flower-sway">
                        <img src="{{ asset('templates/renjana/top-pohon-2.webp') }}" alt="Tree Canopy Right" class="sticky-tree-right anim-flower-sway-invert">
                        <img src="{{ asset('templates/renjana/top-flower-1.webp') }}" alt="Flower" class="sticky-flower-1">
                        <img src="{{ asset('templates/renjana/top-flower-2.webp') }}" alt="Flower" class="sticky-flower-2">
                        <img src="{{ asset('templates/renjana/top-flower-3.webp') }}" alt="Flower" class="sticky-flower-3 anim-flower-sway">
                        <img src="{{ asset('templates/renjana/top-flower-1.webp') }}" alt="Flower" class="sticky-flower-right-1">
                        <img src="{{ asset('templates/renjana/top-flower-2.webp') }}" alt="Flower" class="sticky-flower-right-2">
                    </div>
                </div>

                {{-- ── SECTION 1: CINEMATIC MOTION VIDEO (ENCHANTED GARDEN GATEWAY) ───── --}}
                <section class="renjana-motion-section" id="motionSection">
                    <div class="renjana-motion-wrapper">
                        <video id="renjanaMotionVideo"
                               poster="{{ asset('templates/renjana/thumbnail-video.jpg') }}"
                               playsinline
                               muted
                               preload="metadata"
                               class="renjana-motion-video">
                            <source src="{{ asset('templates/renjana/motion.mp4') }}" type="video/mp4">
                            <img src="{{ asset('templates/renjana/thumbnail-video.jpg') }}" alt="Enchanted Garden Gateway" style="width: 100%;">
                        </video>

                        {{-- Ornaments Over Motion Video --}}
                        <img src="{{ asset('templates/renjana/video-flower-left.png') }}" alt="Floral Left" class="motion-flower-left anim-sway-left">
                        <img src="{{ asset('templates/renjana/video-flower-right.png') }}" alt="Floral Right" class="motion-flower-right anim-sway-right">

                        {{-- Bottom Gradient Seamless Blend --}}
                        <div class="motion-bottom-gradient"></div>

                        {{-- Scroll Down Cue (Can scroll immediately without waiting for video to end) --}}
                        <div class="motion-scroll-down-cue" onclick="scrollToSection('guestSection')">
                            <div class="cue-chevron-circle anim-bounce">
                                <i data-lucide="chevron-down" style="width: 24px; height: 24px; color: #ffffff;"></i>
                            </div>
                            <span class="cue-text">Gulir ke Bawah</span>
                        </div>
                    </div>
                </section>

                {{-- ── SECTION 2: DEDICATED GUEST SALUTATION (YTH. TAMU) ───────────── --}}
                <section class="renjana-guest-section" id="guestSection">
                    <div class="guest-card-container">
                        <div class="guest-badge-pill">
                            <i data-lucide="sparkles" style="width: 14px; height: 14px; color: var(--renjana-secondary);"></i>
                            <span>Tamu Kehormatan</span>
                        </div>
                        <div class="guest-salutation-label">Kepada Yth. Bapak/Ibu/Saudara/i:</div>
                        <h2 class="guest-salutation-fullname" data-live="guest-name">{{ $guestName }}</h2>
                        <p class="guest-salutation-desc">
                            Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai.
                        </p>
                    </div>

                    <div class="renjana-divider-leaf">
                        <div class="divider-line"></div>
                        <i data-lucide="flower-2" class="divider-symbol"></i>
                        <div class="divider-line"></div>
                    </div>
                </section>

                {{-- ── SECTION 3: ARCHED AYAT & DOA QUOTE ──────────────────────────── --}}
                @if($invitation->isSectionVisible('quote'))
                <section class="renjana-intro-section" id="introSection">
                    {{-- Arched Ayat & Doa Card with Flying Birds Ornaments --}}
                    <div class="arched-ayat-card">
                        <img src="{{ asset('templates/renjana/asset-birds.png') }}" alt="Birds" class="arched-bird-left anim-flower-sway">
                        <img src="{{ asset('templates/renjana/asset-birds.png') }}" alt="Birds" class="arched-bird-right anim-flower-sway-invert">

                        <div class="arched-card-content">
                            <span class="arched-pre-title">THE WEDDING OF</span>
                            <div class="arched-couple-names" data-live="couple-title"><span data-live="groom-call">{{ $groomCall }}</span>@if($groomCall !== '' && $brideCall !== '') &amp; @endif<span data-live="bride-call">{{ $brideCall }}</span></div>

                            @if($isDemoMode)
                            <div class="quote-arabic">
                                وَمِنْ ءَايَٰتِهِۦٓ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَٰجًا لِّتَسْكُنُوٓا۟ إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً ۚ
                            </div>
                            @endif

                            @if($quoteContentText !== '')
                            <p class="quote-meaning" data-live="quote-text">
                                "{{ $quoteContentText }}"
                            </p>
                            @endif

                            @if($quoteRefText !== '')
                            <div class="quote-source" data-live="quote-ref">{{ $quoteRefText }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="renjana-divider-leaf">
                        <div class="divider-line"></div>
                        <i data-lucide="flower-2" class="divider-symbol"></i>
                        <div class="divider-line"></div>
                    </div>
                </section>
                @endif

                {{-- ── SECTION 3: THE COUPLE (WITH LOVE) ─────────────────── --}}
                <section class="renjana-section" style="padding-top: 10px;">
                    <span class="renjana-sec-tag">With Love</span>
                    <h2 class="renjana-sec-title">Mempelai Bahagia</h2>
                    <p style="font-size: 1.05rem; color: #5d6761; max-width: 380px; margin: 0 auto 24px;">
                        Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan pernikahan putra-putri kami:
                    </p>

                    <div class="couple-card-container">
                        {{-- Mempelai Wanita --}}
                        @if($brideCall !== '' || $brideFull !== '' || $bridePhoto !== '' || $isDemoMode)
                        <div class="mempelai-card">
                            @if($bridePhoto !== '')
                            <div class="mempelai-photo-arch">
                                <img src="{{ $bridePhoto }}" data-live-src="bride-photo" alt="{{ $brideCall }}">
                            </div>
                            @endif
                            @if($brideCall !== '')<h3 class="mempelai-call-name" data-live="bride-call">{{ $brideCall }}</h3>@endif
                            @if($brideFull !== '')<div class="mempelai-full-name" data-live="bride-full">{{ $brideFull }}</div>@endif
                            @if($brideOrder !== '' || $brideFather !== '' || $brideMother !== '')
                            <div class="mempelai-parents" data-live="bride-parents">
                                @if($brideOrder !== ''){{ $brideOrder }}<br>@endif
                                @if($brideFather !== '')<strong>{{ $brideFather }}</strong>@endif
                                @if($brideFather !== '' && $brideMother !== '') &amp;<br>@endif
                                @if($brideMother !== '')<strong>{{ $brideMother }}</strong>@endif
                            </div>
                            @endif
                            @if($bride?->instagram)
                            <a href="https://instagram.com/{{ ltrim($bride->instagram, '@') }}" target="_blank" rel="noopener noreferrer" class="btn-instagram-pill">
                                <i data-lucide="instagram" style="width: 14px; height: 14px;"></i>
                                <span>{{ '@' . ltrim($bride->instagram, '@') }}</span>
                            </a>
                            @endif
                        </div>
                        @endif

                        {{-- Ampersand Center Ring --}}
                        @if(($brideCall !== '' || $brideFull !== '' || $isDemoMode) && ($groomCall !== '' || $groomFull !== '' || $isDemoMode))
                        <div class="couple-ampersand-circle">&amp;</div>
                        @endif

                        {{-- Mempelai Pria --}}
                        @if($groomCall !== '' || $groomFull !== '' || $groomPhoto !== '' || $isDemoMode)
                        <div class="mempelai-card">
                            @if($groomPhoto !== '')
                            <div class="mempelai-photo-arch">
                                <img src="{{ $groomPhoto }}" data-live-src="groom-photo" alt="{{ $groomCall }}">
                            </div>
                            @endif
                            @if($groomCall !== '')<h3 class="mempelai-call-name" data-live="groom-call">{{ $groomCall }}</h3>@endif
                            @if($groomFull !== '')<div class="mempelai-full-name" data-live="groom-full">{{ $groomFull }}</div>@endif
                            @if($groomOrder !== '' || $groomFather !== '' || $groomMother !== '')
                            <div class="mempelai-parents" data-live="groom-parents">
                                @if($groomOrder !== ''){{ $groomOrder }}<br>@endif
                                @if($groomFather !== '')<strong>{{ $groomFather }}</strong>@endif
                                @if($groomFather !== '' && $groomMother !== '') &amp;<br>@endif
                                @if($groomMother !== '')<strong>{{ $groomMother }}</strong>@endif
                            </div>
                            @endif
                            @if($groom?->instagram)
                            <a href="https://instagram.com/{{ ltrim($groom->instagram, '@') }}" target="_blank" rel="noopener noreferrer" class="btn-instagram-pill">
                                <i data-lucide="instagram" style="width: 14px; height: 14px;"></i>
                                <span>{{ '@' . ltrim($groom->instagram, '@') }}</span>
                            </a>
                            @endif
                        </div>
                        @endif
                    </div>
                </section>

                {{-- ── SECTION 4: SAVE THE DATE & EVENTS ──────────────────── --}}
                @if($events->isNotEmpty() || $isDemoMode)
                <section class="renjana-section">
                    <span class="renjana-sec-tag">Save The Date</span>
                    <h2 class="renjana-sec-title">Hari Bahagia</h2>

                    <div class="renjana-divider-leaf">
                        <div class="divider-line"></div>
                        <i data-lucide="calendar-heart" class="divider-symbol"></i>
                        <div class="divider-line"></div>
                    </div>

                    {{-- Live Countdown --}}
                    @if($invitation->isSectionVisible('countdown') && $mainEventDate !== '')
                    <div class="countdown-row-grid">
                        <div class="countdown-item-box">
                            <div id="cdDays" class="cd-number">00</div>
                            <div class="cd-label">Hari</div>
                        </div>
                        <div class="countdown-item-box">
                            <div id="cdHours" class="cd-number">00</div>
                            <div class="cd-label">Jam</div>
                        </div>
                        <div class="countdown-item-box">
                            <div id="cdMinutes" class="cd-number">00</div>
                            <div class="cd-label">Menit</div>
                        </div>
                        <div class="countdown-item-box">
                            <div id="cdSeconds" class="cd-number">00</div>
                            <div class="cd-label">Detik</div>
                        </div>
                    </div>
                    @endif

                    {{-- Event Cards List --}}
                    <div class="events-cards-wrap">
                        @forelse($events as $event)
                        <div class="event-detail-card">
                            <span class="event-card-type">{{ $event->event_type === 'ceremony' ? 'Akad Nikah' : 'Resepsi Pernikahan' }}</span>
                            <h3 class="event-card-name">{{ $event->title ?? ($event->event_type === 'ceremony' ? 'Akad Nikah' : 'Resepsi Pernikahan') }}</h3>

                            <div class="event-info-line">
                                <i data-lucide="calendar" style="width: 18px; height: 18px; color: var(--renjana-primary);"></i>
                                <span>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}</span>
                            </div>

                            <div class="event-info-line">
                                <i data-lucide="clock" style="width: 18px; height: 18px; color: var(--renjana-primary);"></i>
                                <span>{{ substr($event->start_time, 0, 5) }} - {{ $event->end_time ? substr($event->end_time, 0, 5) . ' ' . ($event->timezone ?? 'WIB') : 'Selesai' }}</span>
                            </div>

                            <div class="event-venue-text">{{ $event->location_name }}</div>
                            <div class="event-address-text">{{ $event->location_address }}</div>

                            <div class="event-btn-row">
                                @if($event->google_maps_url)
                                <a href="{{ $event->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="btn-event-action btn-event-primary">
                                    <i data-lucide="map-pin" style="width: 14px; height: 14px;"></i>
                                    <span>Buka Petunjuk Arah</span>
                                </a>
                                @endif

                                @php
                                    $eventDateStr = \Carbon\Carbon::parse($event->event_date)->format('Y-m-d');
                                    $startTimeStr = $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i:s') : '08:00:00';
                                    $endTimeStr = $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i:s') : null;

                                    $calDate = \Carbon\Carbon::parse($eventDateStr . ' ' . $startTimeStr)->format('Ymd\THis');
                                    $calEnd = $endTimeStr
                                        ? \Carbon\Carbon::parse($eventDateStr . ' ' . $endTimeStr)->format('Ymd\THis')
                                        : \Carbon\Carbon::parse($eventDateStr . ' ' . $startTimeStr)->addHours(2)->format('Ymd\THis');
                                    $gcalUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text=" . urlencode($event->title ?? 'Acara Pernikahan') . "&dates={$calDate}/{$calEnd}&details=" . urlencode($invitation->title ?? 'Undangan Pernikahan') . "&location=" . urlencode(($event->location_name ?? '') . ' ' . ($event->location_address ?? ''));
                                @endphp
                                <a href="{{ $gcalUrl }}" target="_blank" rel="noopener noreferrer" class="btn-event-action btn-event-ghost">
                                    <i data-lucide="calendar-plus" style="width: 14px; height: 14px;"></i>
                                    <span>Simpan Kalender</span>
                                </a>
                            </div>
                        </div>
                        @empty
                        @if($isDemoMode)
                        <div class="event-detail-card">
                            <span class="event-card-type">Akad Nikah</span>
                            <h3 class="event-card-name">Akad Nikah</h3>
                            <div class="event-info-line">
                                <i data-lucide="calendar" style="width: 18px; height: 18px; color: var(--renjana-primary);"></i>
                                <span>Kamis, 10 Desember 2026</span>
                            </div>
                            <div class="event-info-line">
                                <i data-lucide="clock" style="width: 18px; height: 18px; color: var(--renjana-primary);"></i>
                                <span>12:30 - 14:30 WIB</span>
                            </div>
                            <div class="event-venue-text">Pendopo Agung Royal Ambarrukmo</div>
                            <div class="event-address-text">Jl. Laksda Adisucipto No.81, Caturtunggal, Sleman, D.I. Yogyakarta</div>
                        </div>
                        @endif
                        @endforelse
                    </div>
                </section>
                @endif

                {{-- ── SECTION 5: LOVE STORY ───────────────────────────────── --}}
                @if($invitation->isSectionVisible('love_story') && ($stories->isNotEmpty() || $isDemoMode))
                <section class="renjana-section" style="padding-top: 10px;">
                    <span class="renjana-sec-tag">Our Journey</span>
                    <h2 class="renjana-sec-title">Kisah Cinta</h2>

                    <div class="renjana-divider-leaf">
                        <div class="divider-line"></div>
                        <i data-lucide="heart-handshake" class="divider-symbol"></i>
                        <div class="divider-line"></div>
                    </div>

                    <div class="story-timeline-wrap">
                        @php
                            $defaultStories = [
                                ['year' => '2021', 'title' => 'Pertemuan Pertama', 'desc' => 'Tuhan mempertemukan kami di sebuah kesempatan tak terduga. Sebuah perkenalan sederhana yang menumbuhkan rasa saling mengagumi.'],
                                ['year' => '2022', 'title' => 'Menjalin Kasih', 'desc' => 'Di tengah kesibukan masing-masing, kami saling bertukar cerita, saling menguatkan, dan menemukan ketenangan di dalam satu sama lain.'],
                                ['year' => '2022', 'title' => 'Momen Lamaran', 'desc' => 'Dengan restu kedua orang tua dan keluarga besar, Kaesang memantapkan niat suci melamar Erina untuk melangkah ke jenjang pernikahan.'],
                                ['year' => '2022', 'title' => 'Ikatan Abadi', 'desc' => 'Hari penuh berkah di mana kami mengikat janji suci di hadapan Allah SWT untuk saling mencintai hingga akhir hayat.'],
                            ];
                            $storyList = ($stories && $stories->isNotEmpty()) ? $stories : $defaultStories;
                        @endphp

                        @foreach($storyList as $index => $item)
                        @php
                            $sYear = is_array($item) ? ($item['year'] ?? $item['year_date'] ?? '2022') : ($item->year_date ?? $item->year ?? ('202' . ($index + 1)));
                            $sTitle = is_array($item) ? $item['title'] : $item->title;
                            $sDesc = is_array($item) ? $item['desc'] : $item->story;
                        @endphp
                        <div class="story-card-item">
                            <div class="story-point-dot">{{ $sYear }}</div>
                            <div class="story-content-card">
                                <div class="story-year-pill">Tahun {{ $sYear }}</div>
                                <h4 class="story-card-title">{{ $sTitle }}</h4>
                                <p class="story-card-desc">{{ $sDesc }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- ── SECTION 6: GALLERY MOMENTS (AUTO-SLIDER) ────────────── --}}
                @if($invitation->isSectionVisible('gallery') && ($galleries->isNotEmpty() || $isDemoMode))
                <section class="renjana-section gallery-slider-section">
                    <span class="renjana-sec-tag">Moments</span>
                    <h2 class="renjana-sec-title">Galeri Foto</h2>

                    <div class="renjana-divider-leaf">
                        <div class="divider-line"></div>
                        <i data-lucide="camera" class="divider-symbol"></i>
                        <div class="divider-line"></div>
                    </div>

                    @php
                        $imageGalleries = isset($galleries)
                            ? $galleries->filter(fn ($g) => in_array($g->media_type, ['image', 'photo']) || empty($g->media_type))
                            : collect();
                        $galleryList = [];
                        if (!request()->routeIs('template.demo') && $imageGalleries->isNotEmpty()) {
                            foreach ($imageGalleries as $g) {
                                $mediaPath = $g->media_url ?? $g->file_path ?? '';
                                $imgUrl = (str_starts_with($mediaPath, 'http://') || str_starts_with($mediaPath, 'https://') || str_starts_with($mediaPath, '/'))
                                    ? $mediaPath
                                    : '/storage/' . ltrim($mediaPath, '/');
                                $galleryList[] = [
                                    'url' => $imgUrl,
                                    'caption' => $g->caption ?? 'Momen Bahagia'
                                ];
                            }
                        } else {
                            $galleryList = [
                                ['url' => asset('templates/renjana/prewedding-desktop.jpg'), 'caption' => 'Prewedding Royal Garden'],
                                ['url' => asset('templates/renjana/gallery-1.jpg'), 'caption' => 'Momen Romantis'],
                                ['url' => asset('templates/renjana/gallery-2.jpg'), 'caption' => 'Busana Adat Paes Ageng'],
                                ['url' => asset('templates/renjana/gallery-3.jpg'), 'caption' => 'Pura Mangkunegaran'],
                                ['url' => asset('templates/renjana/gallery-4.jpg'), 'caption' => 'Sesi Foto Kasunanan'],
                                ['url' => asset('templates/renjana/gallery-5.jpg'), 'caption' => 'Keluarga Mempelai'],
                            ];
                        }
                    @endphp

                    <div class="gallery-marquee-wrap">
                        <div class="gallery-marquee-track">
                            {{-- Set 1 --}}
                            @foreach($galleryList as $idx => $gItem)
                            <div class="gallery-slide-card" onclick="openLightbox('{{ $gItem['url'] }}')">
                                <img src="{{ $gItem['url'] }}" alt="{{ $gItem['caption'] }}" loading="lazy">
                                <div class="gallery-slide-overlay">
                                    <div class="gallery-slide-zoom-btn">
                                        <i data-lucide="maximize-2" style="width: 16px; height: 16px;"></i>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            {{-- Set 2 (for seamless infinite marquee loop) --}}
                            @foreach($galleryList as $idx => $gItem)
                            <div class="gallery-slide-card" onclick="openLightbox('{{ $gItem['url'] }}')" aria-hidden="true">
                                <img src="{{ $gItem['url'] }}" alt="{{ $gItem['caption'] }}" loading="lazy">
                                <div class="gallery-slide-overlay">
                                    <div class="gallery-slide-zoom-btn">
                                        <i data-lucide="maximize-2" style="width: 16px; height: 16px;"></i>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="gallery-hint-pill">
                        <i data-lucide="hand" style="width: 13px; height: 13px;"></i>
                        <span>Sentuh foto untuk memperbesar tampilan</span>
                    </div>
                </section>
                @endif

                {{-- ── SECTION 6B: WEDDING PHOTOBOOTH (Toggleable) ─────────── --}}
                <x-wedding-photobooth theme="renjana" :invitation="$invitation" :couple="$couple" :events="$events" />

                {{-- ── SECTION 7: RSVP & UCAPAN DOA ────────────────────────── --}}
                <section class="renjana-section" style="padding-top: 20px;">
                    <span class="renjana-sec-tag">Confirmation &amp; Wishes</span>
                    <h2 class="renjana-sec-title">RSVP &amp; Doa Restu</h2>

                    <div class="renjana-divider-leaf">
                        <div class="divider-line"></div>
                        <i data-lucide="message-square-heart" class="divider-symbol"></i>
                        <div class="divider-line"></div>
                    </div>

                    {{-- Form RSVP Card --}}
                    @if($invitation->isSectionVisible('rsvp'))
                    <div class="rsvp-form-card">
                        <form id="rsvpForm" action="{{ $rsvpRoute }}" method="POST">
                            @csrf
                            <input type="hidden" name="guest_code" value="{{ $guest?->code ?? request('code') }}">

                            <div class="form-group-item">
                                <label class="form-label-title" for="sender_name">Nama Lengkap</label>
                                <input type="text" id="sender_name" name="sender_name" class="form-input-control" value="{{ $guestName !== 'Tamu Undangan' ? $guestName : '' }}" placeholder="Nama Anda" required>
                            </div>

                            <div class="form-group-item">
                                <label class="form-label-title" for="attendance_status">Konfirmasi Kehadiran</label>
                                <select id="attendance_status" name="attendance_status" class="form-input-control" required>
                                    <option value="attending">Hadir (Dapat menghadiri acara)</option>
                                    <option value="not_attending">Berhalangan (Tidak dapat hadir)</option>
                                </select>
                            </div>

                            <div class="form-group-item">
                                <label class="form-label-title" for="total_guests">Jumlah Tamu Hadir</label>
                                <select id="total_guests" name="total_guests" class="form-input-control">
                                    <option value="1">1 Orang</option>
                                    <option value="2" selected>2 Orang</option>
                                    <option value="3">3 Orang</option>
                                    <option value="4">4 Orang</option>
                                </select>
                            </div>

                            <div class="form-group-item">
                                <label class="form-label-title" for="notes">Pesan / Catatan Tambahan (Opsional)</label>
                                <textarea id="notes" name="notes" rows="2" class="form-input-control" placeholder="Tuliskan ucapan atau catatan untuk kedua mempelai..."></textarea>
                            </div>

                            <button type="submit" id="btnSubmitRsvp" class="btn-submit-rsvp">
                                <span>Kirim Konfirmasi Kehadiran</span>
                            </button>
                        </form>
                    </div>
                    @endif

                    {{-- Wish Submission Form --}}
                    @if($invitation->isSectionVisible('wishes'))
                    <div class="rsvp-form-card" style="margin-bottom: 24px;">
                        <h4 style="font-family: var(--renjana-font-heading); font-size: 1.25rem; color: var(--renjana-primary); margin-bottom: 14px;">
                            Kirim Doa Restu
                        </h4>
                        <form id="wishForm" action="{{ $wishRoute }}" method="POST">
                            @csrf
                            <input type="hidden" name="guest_code" value="{{ $guest?->code ?? request('code') }}">

                            <div class="form-group-item">
                                <label class="form-label-title" for="wish_sender_name">Nama Anda</label>
                                <input type="text" id="wish_sender_name" name="sender_name" class="form-input-control" value="{{ $guestName !== 'Tamu Undangan' ? $guestName : '' }}" placeholder="Nama Pengirim" required>
                            </div>

                            <div class="form-group-item">
                                <label class="form-label-title" for="wish_message">Untaian Doa &amp; Ucapan</label>
                                <textarea id="wish_message" name="message" rows="3" class="form-input-control" placeholder="Tulis doa restu penuh ketulusan untuk kedua mempelai..." required></textarea>
                            </div>

                            <button type="submit" id="btnSubmitWish" class="btn-submit-rsvp" style="background: var(--renjana-secondary);">
                                <span>Kirim Doa Restu</span>
                            </button>
                        </form>
                    </div>

                    {{-- Wishes Stream List --}}
                    <div class="wishes-feed-list" id="wishesListContainer">
                        @forelse($wishes as $wish)
                        <div class="wish-single-bubble">
                            <div class="wish-bubble-header">
                                <div class="wish-sender-title">{{ $wish->sender_name }}</div>
                                <div class="wish-time-pill">{{ $wish->created_at ? $wish->created_at->diffForHumans() : 'Baru saja' }}</div>
                            </div>
                            <div class="wish-message-body">{{ $wish->message }}</div>
                        </div>
                        @empty
                        <div class="wish-single-bubble" style="text-align: center; color: #8c9b94;">
                            Belum ada doa restu. Jadilah yang pertama mengirimkan ucapan selamat!
                        </div>
                        @endforelse
                    </div>
                    @endif
                </section>

                {{-- ── SECTION 8: WEDDING GIFT (TANDA KASIH) ────────────────── --}}
                @if($invitation->isSectionVisible('gift') && ($gifts->isNotEmpty() || $isDemoMode))
                <section class="renjana-section">
                    <span class="renjana-sec-tag">Wedding Gift</span>
                    <h2 class="renjana-sec-title">Tanda Kasih</h2>

                    <div class="renjana-divider-leaf">
                        <div class="divider-line"></div>
                        <i data-lucide="gift" class="divider-symbol"></i>
                        <div class="divider-line"></div>
                    </div>

                    <p style="font-size: 1.05rem; color: #5d6761; max-width: 380px; margin: 0 auto 20px;">
                        Doa restu Anda merupakan karunia terindah bagi kami. Bagi keluarga dan kerabat yang berkenan memberikan tanda kasih, dapat mengirimkan melalui:
                    </p>

                    <div class="gift-cards-list">
                        @forelse($gifts as $gift)
                        <div class="gift-account-card">
                            <span class="bank-badge-title">{{ $gift->provider_name ?? $gift->bank_name ?? 'Bank BCA' }}</span>
                            <div class="account-number-mono" id="accNumber_{{ $gift->id }}">{{ $gift->account_number }}</div>
                            <div class="account-holder-name">a.n. {{ $gift->account_holder }}</div>
                            <button type="button" class="btn-copy-account" onclick="copyToClipboard('{{ $gift->account_number }}', 'Nomor rekening')">
                                <i data-lucide="copy" style="width: 14px; height: 14px;"></i>
                                <span>Salin Nomor Rekening</span>
                            </button>
                        </div>
                        @empty
                        @if($isDemoMode)
                        <div class="gift-account-card">
                            <span class="bank-badge-title">Bank BCA</span>
                            <div class="account-number-mono">8210928172</div>
                            <div class="account-holder-name">a.n. Kaesang Pangarep</div>
                            <button type="button" class="btn-copy-account" onclick="copyToClipboard('8210928172', 'Nomor rekening BCA')">
                                <i data-lucide="copy" style="width: 14px; height: 14px;"></i>
                                <span>Salin Nomor Rekening</span>
                            </button>
                        </div>

                        <div class="gift-account-card">
                            <span class="bank-badge-title">Bank Mandiri</span>
                            <div class="account-number-mono">1370019283741</div>
                            <div class="account-holder-name">a.n. Erina Sofia Gudono</div>
                            <button type="button" class="btn-copy-account" onclick="copyToClipboard('1370019283741', 'Nomor rekening Mandiri')">
                                <i data-lucide="copy" style="width: 14px; height: 14px;"></i>
                                <span>Salin Nomor Rekening</span>
                            </button>
                        </div>
                        @endif
                        @endforelse
                    </div>
                </section>
                @endif

                {{-- ── SECTION 9: CLOSING & THANK YOU ──────────────────────── --}}
                <section class="closing-section">
                    <img src="{{ asset('templates/renjana/logo.png') }}" alt="Logo" style="width: 70px; margin: 0 auto 10px; opacity: 0.85;">
                    <p style="font-size: 1.05rem; color: #5d6761; max-width: 360px; margin: 0 auto;">
                        Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
                    </p>

                    <div class="closing-couple-names" data-live="couple-title-reverse"><span data-live="groom-call">{{ $groomCall }}</span>@if($groomCall !== '' && $brideCall !== '') &amp; @endif<span data-live="bride-call">{{ $brideCall }}</span></div>
                    <div class="closing-family-note">Beserta Keluarga Besar Kedua Mempelai</div>
                </section>

                {{-- ── GLOBAL BERKAHBAHAGIA INVITATION FOOTER ───────────────── --}}
                <x-invitation-footer theme="renjana" />

            </div>
        </main>
    </div>
</div>

{{-- ── STUDIO KREASI: LIVE INTERACTIVE PLAYGROUND (CLIENT-SIDE SANDBOX) ── --}}
<div id="kreasiBackdrop" class="studio-kreasi-backdrop"></div>
<aside id="kreasiPanel" class="studio-kreasi-panel" aria-label="Studio Kreasi Sandbox">
    {{-- Header --}}
    <div class="kreasi-header">
        <div class="kreasi-header-title">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            <span>Studio Kreasi</span>
            <span class="kreasi-header-badge">Simulasi</span>
        </div>
        <button type="button" id="btnCloseKreasi" class="kreasi-close-btn" aria-label="Tutup Studio Kreasi">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    {{-- Tabs Bar --}}
    <div class="kreasi-tabs-bar" role="tablist">
        <button type="button" class="kreasi-tab-btn is-active" data-tab="tabMempelai" role="tab" aria-selected="true">Mempelai</button>
        <button type="button" class="kreasi-tab-btn" data-tab="tabFoto" role="tab" aria-selected="false">Foto</button>
        <button type="button" class="kreasi-tab-btn" data-tab="tabTamu" role="tab" aria-selected="false">Tamu &amp; Doa</button>
    </div>

    {{-- Body Scrollable Form --}}
    <div class="kreasi-body">
        {{-- Tab 1: Mempelai --}}
        <div id="tabMempelai" class="kreasi-tab-content" role="tabpanel">
            <div class="kreasi-group-title">Mempelai Pria (Groom)</div>
            <div class="kreasi-field">
                <label for="skGroomCall" class="kreasi-label">Nama Panggilan Pria</label>
                <input type="text" id="skGroomCall" class="kreasi-input" placeholder="Contoh: Kaesang" value="{{ $groomCall }}">
            </div>
            <div class="kreasi-field">
                <label for="skGroomFull" class="kreasi-label">Nama Lengkap &amp; Gelar Pria</label>
                <input type="text" id="skGroomFull" class="kreasi-input" placeholder="Contoh: Kaesang Pangarep, B.Sc." value="{{ $groomFull }}">
            </div>
            <div class="kreasi-field">
                <label for="skGroomParents" class="kreasi-label">Nama Orang Tua Pria</label>
                <input type="text" id="skGroomParents" class="kreasi-input" placeholder="Ayah &amp; Ibu Pria" value="{{ $groomParentsText }}">
            </div>

            <div class="kreasi-group-title" style="margin-top: 24px;">Mempelai Wanita (Bride)</div>
            <div class="kreasi-field">
                <label for="skBrideCall" class="kreasi-label">Nama Panggilan Wanita</label>
                <input type="text" id="skBrideCall" class="kreasi-input" placeholder="Contoh: Erina" value="{{ $brideCall }}">
            </div>
            <div class="kreasi-field">
                <label for="skBrideFull" class="kreasi-label">Nama Lengkap &amp; Gelar Wanita</label>
                <input type="text" id="skBrideFull" class="kreasi-input" placeholder="Contoh: Erina Sofia Gudono, B.Sc., M.P.A." value="{{ $brideFull }}">
            </div>
            <div class="kreasi-field">
                <label for="skBrideParents" class="kreasi-label">Nama Orang Tua Wanita</label>
                <input type="text" id="skBrideParents" class="kreasi-input" placeholder="Ayah &amp; Ibu Wanita" value="{{ $brideParentsText }}">
            </div>
        </div>

        {{-- Tab 2: Foto --}}
        <div id="tabFoto" class="kreasi-tab-content" role="tabpanel" style="display: none;">
            <div class="kreasi-field">
                <label for="skGroomPhoto" class="kreasi-label">Ganti Foto Mempelai Pria</label>
                <div class="kreasi-file-row">
                    <input type="file" id="skGroomPhoto" accept="image/*" class="kreasi-input">
                    <span class="kreasi-file-tip">Pilih foto dari perangkat Anda untuk melihat pratinjau avatar pria.</span>
                </div>
            </div>

            <div class="kreasi-field" style="margin-top: 20px;">
                <label for="skBridePhoto" class="kreasi-label">Ganti Foto Mempelai Wanita</label>
                <div class="kreasi-file-row">
                    <input type="file" id="skBridePhoto" accept="image/*" class="kreasi-input">
                    <span class="kreasi-file-tip">Pilih foto dari perangkat Anda untuk melihat pratinjau avatar wanita.</span>
                </div>
            </div>

            <div class="kreasi-info-card">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Foto diproses langsung di memori browser Anda (FileReader API). Data tidak pernah diunggah ke server sebelum registrasi.</span>
            </div>
        </div>

        {{-- Tab 3: Tamu & Doa --}}
        <div id="tabTamu" class="kreasi-tab-content" role="tabpanel" style="display: none;">
            <div class="kreasi-field">
                <label for="skGuestName" class="kreasi-label">Nama Tamu Kehormatan</label>
                <input type="text" id="skGuestName" class="kreasi-input" placeholder="Contoh: Bapak Joko & Ibu Iriana" value="{{ $guestName }}">
                <span class="kreasi-file-tip">Mengubah nama tamu pada amplop sampul dan section sambutan tamu kehormatan.</span>
            </div>

            <div class="kreasi-field" style="margin-top: 20px;">
                <label for="skQuoteText" class="kreasi-label">Teks Kutipan Ayat / Doa</label>
                <textarea id="skQuoteText" rows="4" class="kreasi-input" style="height: auto; resize: vertical;">{{ $quoteContentText }}</textarea>
            </div>

            <div class="kreasi-field">
                <label for="skQuoteRef" class="kreasi-label">Referensi Kutipan</label>
                <input type="text" id="skQuoteRef" class="kreasi-input" placeholder="Contoh: QS. Ar-Rum: 21" value="{{ $quoteRefText }}">
            </div>
        </div>
    </div>

    {{-- Footer Actions --}}
    <div class="kreasi-footer">
        <button type="button" id="btnResetKreasi" class="kreasi-btn-reset">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            Reset
        </button>
        <button type="button" id="btnApplyKreasi" class="kreasi-btn-apply">
            Tutup
        </button>
        <a href="{{ route('register') }}" class="kreasi-btn-order" target="_blank">
            Pakai Template Ini
        </a>
    </div>
</aside>

<script>
    // Initialize Lucide Icons
    if (window.lucide) {
        lucide.createIcons();
    }

    // Audio Controller
    const audioEl = document.getElementById('invitationAudio');
    const musicBtn = document.getElementById('musicToggleBtn');
    const musicIcon = document.getElementById('musicIcon');
    let isPlaying = false;

    function toggleAudio() {
        if (!audioEl) return;
        if (isPlaying) {
            audioEl.pause();
            isPlaying = false;
            musicBtn.classList.remove('anim-spin-music');
            musicBtn.innerHTML = '<i data-lucide="volume-x" style="width: 20px; height: 20px;"></i>';
        } else {
            audioEl.play().then(() => {
                isPlaying = true;
                musicBtn.classList.add('anim-spin-music');
                musicBtn.innerHTML = '<i data-lucide="music" style="width: 20px; height: 20px;"></i>';
            }).catch(e => console.log('Audio autoplay prevented:', e));
        }
        if (window.lucide) lucide.createIcons();
    }

    if (musicBtn) {
        musicBtn.addEventListener('click', toggleAudio);
    }

    // ── SCROLL LOCK & VIDEO LIFECYCLE MANAGEMENT ───────────────────────
    const btnOpen = document.getElementById('btnOpenInvitation');
    const heroCover = document.getElementById('coverHeroSection');
    const mainBody = document.getElementById('mainInvitationBody');
    const motionVideo = document.getElementById('renjanaMotionVideo');

    // Smooth Scroll Helper (supports both mobile viewport & desktop split scroll container)
    function scrollToSection(id) {
        const el = document.getElementById(id);
        if (!el) return;

        const frameWrap = document.querySelector('.invitation-frame-wrap');
        const isDesktopFrame = window.innerWidth >= 1024 && frameWrap && frameWrap.scrollHeight > frameWrap.clientHeight;

        if (isDesktopFrame) {
            const wrapRect = frameWrap.getBoundingClientRect();
            const elRect = el.getBoundingClientRect();
            const targetTop = frameWrap.scrollTop + (elRect.top - wrapRect.top);
            frameWrap.scrollTo({ top: targetTop, behavior: 'smooth' });
        } else {
            el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
    window.scrollToSection = scrollToSection;

    if (btnOpen && heroCover) {
        btnOpen.addEventListener('click', function() {
            // Step 1: Open Cover Lock Screen
            heroCover.classList.add('opened');

            // Step 2: IMMEDIATELY unlock scrolling — user can scroll anytime without waiting!
            document.documentElement.classList.remove('is-locked', 'is-video-playing');
            document.body.classList.remove('is-locked', 'is-video-playing');
            document.documentElement.classList.add('is-unlocked');
            document.body.classList.add('is-unlocked');

            // Step 3: Play cinematic gateway video
            if (motionVideo) {
                motionVideo.currentTime = 0;
                const playPromise = motionVideo.play();
                if (playPromise !== undefined) {
                    playPromise.catch(e => {
                        console.log('Video play notice:', e);
                    });
                }
            }

            // Step 4: Trigger background romantic audio
            if (audioEl && !isPlaying) {
                toggleAudio();
            }

            // Refresh icons if needed
            if (window.lucide) lucide.createIcons();
        });
    }

    if (motionVideo) {
        // If user stayed watching the video near the top until it ended, gently smooth-scroll down
        motionVideo.addEventListener('ended', function() {
            const frameWrap = document.querySelector('.invitation-frame-wrap');
            const currentScroll = window.scrollY || document.documentElement.scrollTop || (frameWrap ? frameWrap.scrollTop : 0);
            if (currentScroll < 200) {
                scrollToSection('guestSection');
            }
        });
    }

    // Live Countdown Timer
    const targetDate = new Date("{{ $mainEventDate }}T{{ $mainEventTime }}:00+07:00").getTime();

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance < 0) {
            document.getElementById('cdDays').innerText = "00";
            document.getElementById('cdHours').innerText = "00";
            document.getElementById('cdMinutes').innerText = "00";
            document.getElementById('cdSeconds').innerText = "00";
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById('cdDays').innerText = String(days).padStart(2, '0');
        document.getElementById('cdHours').innerText = String(hours).padStart(2, '0');
        document.getElementById('cdMinutes').innerText = String(minutes).padStart(2, '0');
        document.getElementById('cdSeconds').innerText = String(seconds).padStart(2, '0');
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();

    // Toast Notification Helper
    function showToast(message) {
        const toast = document.getElementById('toastNotification');
        const msgEl = document.getElementById('toastMessage');
        if (!toast || !msgEl) return;
        msgEl.innerText = message;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    // Copy to Clipboard
    function copyToClipboard(text, label) {
        if (!navigator.clipboard) {
            prompt('Salin data ini:', text);
            return;
        }
        navigator.clipboard.writeText(text).then(() => {
            showToast(`${label || 'Teks'} berhasil disalin!`);
        }).catch(() => {
            prompt('Salin data ini:', text);
        });
    }

    // Lightbox Gallery
    function openLightbox(imgSrc) {
        const modal = document.getElementById('lightboxModal');
        const img = document.getElementById('lightboxImg');
        if (modal && img) {
            img.src = imgSrc;
            modal.classList.add('active');
        }
    }

    function closeLightbox() {
        const modal = document.getElementById('lightboxModal');
        if (modal) {
            modal.classList.remove('active');
        }
    }

    // AJAX RSVP Form
    const rsvpForm = document.getElementById('rsvpForm');
    if (rsvpForm) {
        rsvpForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmitRsvp');
            btn.disabled = true;
            btn.innerText = 'Mengirim...';

            const formData = new FormData(rsvpForm);
            fetch(rsvpForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = 'Konfirmasi Terkirim ✓';
                btn.style.background = '#059669';
                showToast(data.message || 'RSVP berhasil terkirim!');
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerText = 'Kirim Konfirmasi Kehadiran';
                showToast('Gagal mengirim RSVP. Silakan coba kembali.');
            });
        });
    }

    // AJAX Wish Form
    const wishForm = document.getElementById('wishForm');
    if (wishForm) {
        wishForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnSubmitWish');
            const senderInput = document.getElementById('wish_sender_name');
            const messageInput = document.getElementById('wish_message');

            btn.disabled = true;
            btn.innerText = 'Mengirim Doa...';

            const formData = new FormData(wishForm);
            fetch(wishForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = 'Doa Terkirim ✓';

                // Prepend new wish to the feed list
                const container = document.getElementById('wishesListContainer');
                if (container) {
                    const newBubble = document.createElement('div');
                    newBubble.className = 'wish-single-bubble';
                    newBubble.innerHTML = `
                        <div class="wish-bubble-header">
                            <div class="wish-sender-title">${senderInput.value}</div>
                            <div class="wish-time-pill">Baru saja</div>
                        </div>
                        <div class="wish-message-body">${messageInput.value}</div>
                    `;
                    container.prepend(newBubble);
                }

                messageInput.value = '';
                showToast('Terima kasih atas doa restunya!');
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerText = 'Kirim Doa Restu';
                showToast('Gagal mengirim doa. Mohon periksa isian Anda.');
            });
        });
    }

    // ── STUDIO KREASI INTERACTIVE SANDBOX LOGIC ────────────────────────────
    const kreasiBackdrop = document.getElementById('kreasiBackdrop');
    const kreasiPanel = document.getElementById('kreasiPanel');
    const btnCloseKreasi = document.getElementById('btnCloseKreasi');
    const btnApplyKreasi = document.getElementById('btnApplyKreasi');
    const btnResetKreasi = document.getElementById('btnResetKreasi');
    const openButtons = document.querySelectorAll('.btn-open-kreasi');

    function openKreasi() {
        if (kreasiBackdrop) kreasiBackdrop.classList.add('is-active');
        if (kreasiPanel) kreasiPanel.classList.add('is-active');
    }

    function closeKreasi() {
        if (kreasiBackdrop) kreasiBackdrop.classList.remove('is-active');
        if (kreasiPanel) kreasiPanel.classList.remove('is-active');
    }

    openButtons.forEach(btn => btn.addEventListener('click', openKreasi));
    if (btnCloseKreasi) btnCloseKreasi.addEventListener('click', closeKreasi);
    if (btnApplyKreasi) btnApplyKreasi.addEventListener('click', closeKreasi);
    if (kreasiBackdrop) kreasiBackdrop.addEventListener('click', closeKreasi);

    // Tab Switching in Kreasi
    const tabButtons = document.querySelectorAll('.kreasi-tab-btn');
    tabButtons.forEach(tab => {
        tab.addEventListener('click', function () {
            tabButtons.forEach(t => t.classList.remove('is-active'));
            document.querySelectorAll('.kreasi-tab-content').forEach(c => c.style.display = 'none');
            this.classList.add('is-active');
            const targetId = this.getAttribute('data-tab');
            const content = document.getElementById(targetId);
            if (content) content.style.display = 'block';
        });
    });

    // Live Reflection Inputs
    function bindLiveInput(inputId, liveAttr) {
        const el = document.getElementById(inputId);
        if (!el) return;
        el.addEventListener('input', function () {
            const targets = document.querySelectorAll(`[data-live="${liveAttr}"]`);
            targets.forEach(t => t.textContent = el.value);
        });
    }

    bindLiveInput('skGroomCall', 'groom-call');
    bindLiveInput('skGroomFull', 'groom-full');
    bindLiveInput('skGroomParents', 'groom-parents');
    bindLiveInput('skBrideCall', 'bride-call');
    bindLiveInput('skBrideFull', 'bride-full');
    bindLiveInput('skBrideParents', 'bride-parents');
    bindLiveInput('skGuestName', 'guest-name');
    bindLiveInput('skQuoteText', 'quote-text');
    bindLiveInput('skQuoteRef', 'quote-ref');

    // Image Upload via FileReader
    function bindLivePhoto(inputId, liveAttr) {
        const fileInput = document.getElementById(inputId);
        if (!fileInput) return;
        fileInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                const targets = document.querySelectorAll(`[data-live-src="${liveAttr}"]`);
                targets.forEach(img => img.src = e.target.result);
            };
            reader.readAsDataURL(file);
        });
    }

    bindLivePhoto('skGroomPhoto', 'groom-photo');
    bindLivePhoto('skBridePhoto', 'bride-photo');

    // Reset Kreasi to saved/default values
    if (btnResetKreasi) {
        btnResetKreasi.addEventListener('click', function () {
            document.getElementById('skGroomCall').value = @json($groomCall);
            document.getElementById('skGroomFull').value = @json($groomFull);
            document.getElementById('skGroomParents').value = @json($groomParentsText);
            document.getElementById('skBrideCall').value = @json($brideCall);
            document.getElementById('skBrideFull').value = @json($brideFull);
            document.getElementById('skBrideParents').value = @json($brideParentsText);
            document.getElementById('skGuestName').value = @json($guestName);
            document.getElementById('skQuoteText').value = @json($quoteContentText);
            document.getElementById('skQuoteRef').value = @json($quoteRefText);

            ['skGroomCall', 'skGroomFull', 'skGroomParents', 'skBrideCall', 'skBrideFull', 'skBrideParents', 'skGuestName', 'skQuoteText', 'skQuoteRef'].forEach(id => {
                const el = document.getElementById(id);
                if (el) el.dispatchEvent(new Event('input'));
            });

            document.querySelectorAll('[data-live-src="groom-photo"]').forEach(img => img.src = @json($groomPhoto));
            document.querySelectorAll('[data-live-src="bride-photo"]').forEach(img => img.src = @json($bridePhoto));

            showToast('Data Studio Kreasi dikembalikan ke setelan awal.');
        });
    }
</script>
</body>
</html>
