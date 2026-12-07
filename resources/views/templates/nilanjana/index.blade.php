@php
    $bride = $couple->firstWhere('gender', 'female') ?? $couple->first();
    $groom = $couple->firstWhere('gender', 'male') ?? $couple->last();

    $isDemoMode = ! empty($isDemo);
    $guestName = $guest?->name ?? ($demoGuestName ?? request()->query('to') ?? request()->query('code') ?? 'Tamu Undangan');
    $firstEvent = $events->first();
    $mainEventDate = $firstEvent?->event_date ? \Carbon\Carbon::parse($firstEvent->event_date)->format('Y-m-d') : ($isDemoMode ? '2026-12-10' : '');
    $mainEventTime = $firstEvent?->start_time ? \Carbon\Carbon::parse($firstEvent->start_time)->format('H:i') : ($isDemoMode ? '12:30' : '08:00');

    $rsvpRoute = $isDemoMode
        ? route('template.demo.rsvp', $invitation->slug ?? 'nilanjana')
        : route('invitation.rsvp', $invitation->slug);
    $wishRoute = $isDemoMode
        ? route('template.demo.wish', $invitation->slug ?? 'nilanjana')
        : route('invitation.wish', $invitation->slug);

    $brideCall   = $bride?->call_name ?: ($isDemoMode ? 'Erina' : '');
    $brideFull   = $bride?->full_name ?: ($isDemoMode ? 'Erina Sofia Gudono, B.A., M.P.A.' : '');
    $brideOrder  = $bride?->order_text ?: ($isDemoMode ? 'Putri ketiga dari' : '');
    $brideFather = $bride?->father_name ?: ($isDemoMode ? 'Prof. Dr. Gudono, MBA' : '');
    $brideMother = $bride?->mother_name ?: ($isDemoMode ? 'Dra. Sofiatun Gudono, M.Si' : '');

    $groomCall   = $groom?->call_name ?: ($isDemoMode ? 'Kaesang' : '');
    $groomFull   = $groom?->full_name ?: ($isDemoMode ? 'Kaesang Pangarep, B.Sc.' : '');
    $groomOrder  = $groom?->order_text ?: ($isDemoMode ? 'Putra bungsu dari' : '');
    $groomFather = $groom?->father_name ?: ($isDemoMode ? 'Ir. H. Joko Widodo' : '');
    $groomMother = $groom?->mother_name ?: ($isDemoMode ? 'Hj. Iriana Joko Widodo' : '');

    $coupleDisplayNames = trim(implode(' & ', array_filter([$brideCall, $groomCall])));
    $quoteContentText = $invitation->quote_content ?: ($isDemoMode ? 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.' : '');
    $quoteRefText     = $invitation->quote_title ?: ($isDemoMode ? 'QS. Ar-Rum: 21' : '');

    $bgMusic = $invitation->music_url ?? asset('templates/nilanjana/bg-sound.mp3');

    $bridePhoto = $bride?->photo_url ?: ($isDemoMode ? asset('templates/nilanjana/bride.jpg') : '');
    $groomPhoto = $groom?->photo_url ?: ($isDemoMode ? asset('templates/nilanjana/groom.jpg') : '');
    $coverPhoto = $invitation->cover_photo
        ? (str_starts_with($invitation->cover_photo, 'http') || str_starts_with($invitation->cover_photo, '/') ? $invitation->cover_photo : asset('storage/' . $invitation->cover_photo))
        : asset('templates/nilanjana/prewedding-desktop.jpg');

    $primaryEvent = $events->firstWhere('is_main_event', true) ?? $firstEvent;
    $calendarTitle = urlencode($invitation->title ?: ($coupleDisplayNames ? "Pernikahan {$coupleDisplayNames}" : 'Undangan Pernikahan'));
    $calendarLocation = urlencode(trim(($primaryEvent?->location_name ?? '') . ' ' . ($primaryEvent?->location_address ?? '')));
    $calStart = $mainEventDate !== '' ? \Carbon\Carbon::parse($mainEventDate . ' ' . $mainEventTime) : null;
    $calEnd = $calStart ? (clone $calStart)->addHours(4) : null;
    $calendarDates = $calStart ? ($calStart->format('Ymd\THis') . '/' . $calEnd->format('Ymd\THis')) : '';
    $googleCalUrl = "https://www.google.com/calendar/render?action=TEMPLATE&text={$calendarTitle}&dates={$calendarDates}&location={$calendarLocation}&details=" . urlencode("Undangan Pernikahan: {$invitation->title}");
@endphp
<!DOCTYPE html>
<html lang="id" class="is-locked">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->title ?? ($isDemoMode ? 'The Wedding of Kaesang & Erina' : 'Undangan Pernikahan') }}</title>
    <meta name="description" content="Undangan Pernikahan Digital {{ $invitation->title ?? $coupleDisplayNames }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $invitation->title ?? ($isDemoMode ? 'The Wedding of Kaesang & Erina' : 'Undangan Pernikahan') }}">
    <meta property="og:description" content="Menjadi sebuah kebahagiaan bagi kami untuk mengumumkan awal dari babak baru kehidupan kami bersama.">
    <meta property="og:image" content="{{ $coverPhoto }}">
    <meta property="og:type" content="website">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400..900;1,6..96,400..900&family=Cormorant+Upright:wght@300;400;500;600;700&family=Jost:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Unna:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ── LOCAL FONTS (Extracted from Invitato Clara & Lxa) ─────────────── */
        @font-face {
            font-family: 'AstonScript';
            src: url('{{ asset('templates/nilanjana/AstonScript.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'BodoniCustom';
            src: url('{{ asset('templates/nilanjana/bodoni.otf') }}') format('opentype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        /* ── DESIGN TOKENS (Nilanjana: Dusty Blue Botanical Romance) ────────── */
        :root {
            --nil-primary: #687e96;          /* Muted Slate Blue */
            --nil-primary-dark: #485b70;     /* Deep Slate */
            --nil-dusty-blue: #9db2c6;       /* Serene Dusty Blue */
            --nil-light-blue: #d2dee9;       /* Soft Sky Ice */
            --nil-bg-cream: #fff8ed;         /* Warm Ivory Sand */
            --nil-bg-soft: #fbf5eb;          /* Warm Parchment */
            --nil-accent-gold: #c59f5b;      /* Subtle Champagne Gold */
            --nil-accent-sand: #ffebca;      /* Pale Sand Gold */
            --nil-text-dark: #2c3844;        /* Deep Charcoal Navy */
            --nil-text-muted: #5f7182;       /* Slate Grey Body */
            --nil-card-bg: #ffffff;
            --nil-border-soft: rgba(104, 126, 150, 0.2);
            --nil-border-gold: rgba(197, 159, 91, 0.35);

            --nil-font-script: 'AstonScript', cursive;
            --nil-font-serif: 'BodoniCustom', 'Bodoni Moda', serif;
            --nil-font-body: 'Cormorant Upright', 'Unna', serif;
            --nil-font-sans: 'Jost', 'Plus Jakarta Sans', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-tap-highlight-color: transparent;
        }

        html {
            scroll-behavior: smooth;
            font-family: var(--nil-font-body);
            background-color: #1a2530;
            color: var(--nil-text-dark);
            overflow-x: clip;
        }

        body {
            background-color: #1a2530;
            overflow-x: clip;
            line-height: 1.6;
        }

        /* ── SCROLL LOCKING STATES ────────────────────────────────────────── */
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

        /* State 2: Unlocked immediately upon opening */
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
                position: fixed;
                top: 0;
                left: 0;
                width: calc(100% - 480px);
                height: 100vh;
                height: 100dvh;
                background-image: linear-gradient(180deg, rgba(30, 45, 60, 0.45) 0%, rgba(18, 28, 38, 0.9) 100%),
                                  url('{{ $coverPhoto }}');
                background-size: cover;
                background-position: center 30%;
                flex-direction: column;
                justify-content: space-between;
                padding: 60px 70px;
                color: #ffffff;
                z-index: 10;
                overflow: hidden;
            }

            .desktop-left-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: rgba(255, 255, 255, 0.14);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.25);
                padding: 6px 18px;
                border-radius: 9999px;
                font-family: var(--nil-font-sans);
                font-size: 0.8rem;
                letter-spacing: 2.5px;
                text-transform: uppercase;
                width: fit-content;
                color: var(--nil-accent-sand);
            }

            .desktop-left-title {
                font-family: var(--nil-font-serif);
                font-size: 3.4rem;
                line-height: 1.15;
                font-weight: 400;
                letter-spacing: 1px;
                margin-bottom: 12px;
                color: #ffffff;
            }

            .desktop-left-names {
                font-family: var(--nil-font-script);
                font-size: 5.5rem;
                color: var(--nil-accent-sand);
                line-height: 1.05;
                margin-bottom: 16px;
                text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            }

            .desktop-left-desc {
                font-family: var(--nil-font-body);
                font-size: 1.35rem;
                color: #e0e8ef;
                max-width: 480px;
                line-height: 1.6;
            }

            .desktop-left-footer {
                font-family: var(--nil-font-sans);
                font-size: 0.82rem;
                color: rgba(255, 255, 255, 0.7);
                letter-spacing: 1px;
            }
        }

        /* Right Side Mobile Column (Invitation Main Container) */
        .invitation-frame-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
            background: #1a2530;
            min-height: 100vh;
        }

        @media (min-width: 1024px) {
            .invitation-frame-wrap {
                width: 480px;
                margin-left: auto;
                flex-shrink: 0;
                box-shadow: -15px 0 35px rgba(0, 0, 0, 0.45);
                border-left: 1px solid rgba(255, 255, 255, 0.08);
                position: relative;
                z-index: 20;
            }
        }

        .invitation-mobile-frame {
            width: 100%;
            max-width: 480px;
            min-height: 100vh;
            background-color: var(--nil-bg-cream);
            position: relative;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }

        /* ── INVITATION COVER GATE / ENVELOPE ─────────────────────────────── */
        .nil-gate-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(18, 28, 38, 0.95);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @media (min-width: 1024px) {
            .nil-gate-overlay {
                position: fixed;
                top: 0;
                left: auto;
                right: 0;
                width: 480px;
                height: 100vh;
                height: 100dvh;
                z-index: 9999;
            }
        }

        .nil-gate-overlay.is-opened {
            opacity: 0;
            pointer-events: none;
            transform: translateY(-100%);
        }

        .nil-gate-card {
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, #9db2c6 0%, #687e96 50%, #485b70 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 50px 28px 40px;
            position: relative;
            overflow: hidden;
            text-align: center;
            color: #ffffff;
        }

        /* Floating Botanical Ornaments in Gate */
        .nil-orn-corner-tl {
            position: absolute;
            top: -10px;
            left: -10px;
            width: 140px;
            pointer-events: none;
            z-index: 2;
            opacity: 0.9;
        }
        .nil-orn-corner-tr {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 140px;
            pointer-events: none;
            z-index: 2;
            opacity: 0.9;
            transform: scaleX(-1);
        }
        .nil-orn-bot-left {
            position: absolute;
            bottom: -5px;
            left: -10px;
            width: 170px;
            pointer-events: none;
            z-index: 2;
        }
        .nil-orn-bot-right {
            position: absolute;
            bottom: -5px;
            right: -10px;
            width: 170px;
            pointer-events: none;
            z-index: 2;
        }
        .nil-fountain-center {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 260px;
            opacity: 0.22;
            pointer-events: none;
            z-index: 1;
        }

        /* Animations */
        @keyframes butterfly {
            0% { transform: translate(0) scale(1) skew(0deg, 0deg); }
            10% { transform: translate(5px, -10px) scale(0.9) skew(-1deg, -1deg); }
            20% { transform: translate(5px, -10px) scale(1) skew(0deg, 0deg); }
            30% { transform: translate(5px, -10px) scale(0.9) skew(-1deg, -1deg); }
            40% { transform: translate(5px, -10px) scale(1) skew(0deg, 0deg); }
            50% { transform: translate(-15px, -15px) scale(0.9) skew(-1deg, -1deg); }
            60% { transform: translate(-15px, -15px) scale(1) skew(0deg, 0deg); }
            70% { transform: translate(-15px, -15px) scale(0.9) skew(-1deg, -1deg); }
            80% { transform: translate(-15px, -15px) scale(1) skew(0deg, 0deg); }
            90% { transform: translate(0) scale(0.9) skew(-1deg, -1deg); }
            100% { transform: translate(0) scale(1) skew(0deg, 0deg); }
        }

        .animation__butterfly {
            animation: butterfly 7s ease-in-out infinite;
        }

        @keyframes flowerAnimation {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(4deg); }
            100% { transform: rotate(-2deg); }
        }

        .animation__flower {
            animation: flowerAnimation 5s ease-in-out -4s infinite alternate;
        }

        @keyframes flowerAnimationInvert {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(-4deg); }
            100% { transform: rotate(2deg); }
        }

        .animation__flower-invert {
            animation: flowerAnimationInvert 5s ease-in-out -4s infinite alternate;
        }

        @keyframes flowerFall {
            0% { opacity: 0; transform: translateY(-5vh) translateX(20px) scale(0.8) rotate(0deg); }
            10% { opacity: 1; transform: translateY(5vh) translateX(-10px) scale(1) rotate(45deg); }
            20% { transform: translateY(15vh) translateX(-10px) scale(1) rotate(45deg); }
            40% { transform: translateY(40vh) translateX(20px) scale(1) rotate(90deg); }
            60% { transform: translateY(60vh) translateX(-30px) scale(1) rotate(135deg); }
            80% { transform: translateY(80vh) translateX(20px) scale(1) rotate(180deg); }
            90% { opacity: 1; transform: translateY(95vh) translateX(20px) scale(1) rotate(180deg); }
            100% { opacity: 0; transform: translateY(105vh) translateX(-30px) scale(0.8) rotate(225deg); }
        }

        .animation__falling-flower {
            animation: flowerFall 12s linear infinite;
        }

        @keyframes rotateFlower {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .animation-rotate-flower {
            animation: rotateFlower 12s linear infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .animation-heart {
            animation: pulse 1.6s ease infinite;
        }

        /* Butterfly flying badge */
        .nil-butterfly-badge {
            width: 70px;
            height: 70px;
            margin: 0 auto 10px;
            filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.25));
        }

        /* Gate Typography */
        .nil-gate-subtitle {
            font-family: var(--nil-font-sans);
            font-size: 0.78rem;
            letter-spacing: 3.5px;
            text-transform: uppercase;
            color: var(--nil-accent-sand);
            margin-bottom: 8px;
        }

        .nil-gate-names {
            font-family: var(--nil-font-script);
            font-size: 4.2rem;
            line-height: 1.05;
            color: #ffffff;
            margin-bottom: 12px;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.35);
        }

        .nil-gate-guest-box {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 18px 24px;
            margin: 20px 0;
            width: 100%;
            max-width: 340px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            z-index: 5;
        }

        .nil-gate-guest-label {
            font-family: var(--nil-font-sans);
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--nil-accent-sand);
            margin-bottom: 6px;
        }

        .nil-gate-guest-name {
            font-family: var(--nil-font-serif);
            font-size: 1.45rem;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.3;
        }

        .nil-gate-btn {
            background: linear-gradient(135deg, #fff8ed 0%, #ffebca 100%);
            color: #344759;
            font-family: var(--nil-font-sans);
            font-size: 0.92rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            padding: 14px 34px;
            border-radius: 9999px;
            border: none;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            z-index: 5;
            text-transform: uppercase;
        }

        .nil-gate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.4);
            background: #ffffff;
        }

        /* ── FIXED/STICKY TOP BOTANICAL HEADER (Across all sections) ─────── */
        .nil-sticky-header {
            position: fixed;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            height: 95px;
            z-index: 95;
            pointer-events: none;
            display: none;
        }

        body.is-unlocked .nil-sticky-header {
            display: block !important;
        }

        @media (min-width: 1024px) {
            .nil-sticky-header {
                left: auto;
                right: 0;
                transform: none;
                width: 480px;
            }
        }

        .nil-sticky-inner {
            position: relative;
            width: 100%;
            height: 95px;
            overflow: visible;
        }

        .nil-sticky-glitter {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            max-width: 480px;
            pointer-events: none;
            opacity: 0.75;
        }

        .nil-sticky-flower-left {
            position: absolute;
            left: -15.4%;
            top: -0.63vh;
            width: 45%;
            max-width: 220px;
            z-index: 96;
            pointer-events: none;
            transform-origin: top left;
        }

        .nil-sticky-flower-right {
            position: absolute;
            right: -15.4%;
            top: -0.63vh;
            width: 45%;
            max-width: 220px;
            z-index: 96;
            pointer-events: none;
            transform-origin: top right;
        }

        /* ── CINEMATIC WELCOMING MOTION VIDEO ────────────────────────────── */
        .nil-motion-section {
            position: relative;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            min-height: 85vh;
            background: #1e2d3c;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nil-motion-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .nil-motion-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            pointer-events: none;
        }

        .nil-motion-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(26, 37, 48, 0.25) 0%, rgba(26, 37, 48, 0) 50%, rgba(255, 248, 237, 0.95) 100%);
            pointer-events: none;
            z-index: 2;
        }

        .nil-motion-content {
            position: absolute;
            bottom: 24px;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 5;
            padding: 0 24px;
        }

        .nil-motion-scroll-cue {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .nil-motion-scroll-cue:hover {
            transform: translateY(3px);
        }

        .nil-cue-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--nil-border-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(104, 126, 150, 0.25);
            color: var(--nil-primary);
            animation: MoveUpDown 2s ease-in-out infinite;
        }

        .nil-cue-text {
            font-family: var(--nil-font-sans);
            font-size: 0.72rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--nil-primary-dark);
            font-weight: 600;
        }

        /* ── SECTION COMMON STYLING ───────────────────────────────────────── */
        .nil-section {
            padding: 55px 24px;
            position: relative;
            background-color: var(--nil-bg-cream);
            overflow: hidden;
        }

        .nil-section-alt {
            background-color: #f7f2e9;
        }

        .nil-section-slate {
            background: linear-gradient(180deg, #687e96 0%, #4f6379 100%);
            color: #ffffff;
        }

        .nil-section-header {
            text-align: center;
            margin-bottom: 36px;
            position: relative;
            z-index: 2;
        }

        .nil-tagline {
            font-family: var(--nil-font-sans);
            font-size: 0.78rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--nil-primary);
            margin-bottom: 6px;
            display: block;
            font-weight: 500;
        }

        .nil-section-slate .nil-tagline {
            color: var(--nil-accent-sand);
        }

        .nil-title {
            font-family: var(--nil-font-serif);
            font-size: 2.3rem;
            font-weight: 400;
            color: var(--nil-text-dark);
            line-height: 1.2;
            margin-bottom: 8px;
        }

        .nil-section-slate .nil-title {
            color: #ffffff;
        }

        .nil-divider-botanical {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 12px auto 0;
            max-width: 180px;
        }

        .nil-divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--nil-primary), transparent);
            opacity: 0.4;
        }

        .nil-divider-leaf {
            color: var(--nil-primary);
            width: 18px;
            height: 18px;
        }

        /* ── SECTION 1: GUEST SALUTATION (YTH. TAMU) ──────────────────────── */
        .nil-guest-section {
            padding: 55px 24px 35px;
            text-align: center;
            background: linear-gradient(180deg, #fffcf6 0%, var(--nil-bg-cream) 100%);
            position: relative;
        }

        .nil-guest-card-container {
            background: #ffffff;
            border: 1px solid var(--nil-border-soft);
            border-radius: 24px;
            padding: 36px 24px 30px;
            box-shadow: 0 12px 32px rgba(104, 126, 150, 0.12);
            position: relative;
            max-width: 420px;
            margin: 0 auto;
        }

        .nil-guest-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(104, 126, 150, 0.12);
            color: var(--nil-primary-dark);
            border: 1px solid var(--nil-border-soft);
            padding: 5px 14px;
            border-radius: 9999px;
            font-family: var(--nil-font-sans);
            font-size: 0.72rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .nil-guest-label {
            font-family: var(--nil-font-sans);
            font-size: 0.82rem;
            color: var(--nil-text-muted);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .nil-guest-fullname {
            font-family: var(--nil-font-serif);
            font-size: 2.2rem;
            color: var(--nil-primary-dark);
            line-height: 1.2;
            font-weight: 500;
            margin-bottom: 12px;
            word-break: break-word;
        }

        .nil-guest-desc {
            font-family: var(--nil-font-body);
            font-size: 1.15rem;
            color: var(--nil-text-dark);
            line-height: 1.6;
            max-width: 350px;
            margin: 0 auto;
        }

        /* ── SECTION 2: HERO BANNER (The Wedding Of Showcase) ─────────────── */
        .nil-hero {
            padding: 60px 24px 70px;
            text-align: center;
            position: relative;
            background: linear-gradient(180deg, #d8e3ed 0%, #fff8ed 100%);
            overflow: hidden;
        }

        .nil-hero-arch-frame {
            width: 250px;
            height: 340px;
            margin: 0 auto 30px;
            border-radius: 125px 125px 24px 24px;
            padding: 8px;
            background: #ffffff;
            box-shadow: 0 16px 36px rgba(104, 126, 150, 0.25);
            position: relative;
            z-index: 2;
            border: 1px solid var(--nil-border-gold);
        }

        .nil-hero-arch-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 120px 120px 18px 18px;
        }

        .nil-hero-names {
            font-family: var(--nil-font-script);
            font-size: 4.4rem;
            line-height: 1.05;
            color: var(--nil-primary-dark);
            margin-bottom: 12px;
        }

        .nil-hero-date-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 20px;
            background: rgba(104, 126, 150, 0.12);
            border: 1px solid var(--nil-border-soft);
            border-radius: 9999px;
            font-family: var(--nil-font-sans);
            font-size: 0.84rem;
            color: var(--nil-primary-dark);
            font-weight: 500;
            letter-spacing: 1px;
        }

        /* ── SECTION: QUOTE ──────────────────────────────────────────────── */
        .nil-quote-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 34px 26px;
            box-shadow: 0 12px 30px rgba(104, 126, 150, 0.12);
            border: 1px solid var(--nil-border-soft);
            position: relative;
            text-align: center;
            max-width: 420px;
            margin: 0 auto;
        }

        .nil-quote-icon {
            color: var(--nil-dusty-blue);
            margin-bottom: 14px;
        }

        .nil-quote-text {
            font-family: var(--nil-font-body);
            font-size: 1.25rem;
            line-height: 1.7;
            color: var(--nil-text-dark);
            font-style: italic;
            margin-bottom: 16px;
        }

        .nil-quote-source {
            font-family: var(--nil-font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--nil-primary);
        }

        /* ── SECTION: MEMPELAI (COUPLE) ──────────────────────────────────── */
        .nil-couple-card {
            background: #ffffff;
            border-radius: 28px;
            padding: 32px 22px;
            box-shadow: 0 12px 32px rgba(104, 126, 150, 0.12);
            border: 1px solid var(--nil-border-soft);
            text-align: center;
            margin-bottom: 30px;
            position: relative;
        }

        .nil-couple-photo-wrap {
            width: 170px;
            height: 230px;
            margin: 0 auto 20px;
            border-radius: 90px 90px 18px 18px;
            padding: 6px;
            background: #ffffff;
            box-shadow: 0 10px 24px rgba(104, 126, 150, 0.2);
            border: 1px solid var(--nil-border-gold);
            position: relative;
        }

        .nil-couple-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 84px 84px 14px 14px;
        }

        .nil-couple-name {
            font-family: var(--nil-font-script);
            font-size: 3.4rem;
            color: var(--nil-primary-dark);
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .nil-couple-fullname {
            font-family: var(--nil-font-serif);
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--nil-text-dark);
            margin-bottom: 10px;
        }

        .nil-couple-parents {
            font-family: var(--nil-font-body);
            font-size: 1.1rem;
            color: var(--nil-text-muted);
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .nil-social-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            background: rgba(104, 126, 150, 0.1);
            border: 1px solid var(--nil-border-soft);
            border-radius: 9999px;
            color: var(--nil-primary);
            text-decoration: none;
            font-family: var(--nil-font-sans);
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nil-social-pill:hover {
            background: var(--nil-primary);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .nil-ampersand-divider {
            font-family: var(--nil-font-script);
            font-size: 4rem;
            color: var(--nil-primary);
            text-align: center;
            margin: -10px 0 20px;
            line-height: 1;
        }

        /* ── SECTION: COUNTDOWN TIMER ────────────────────────────────────── */
        .nil-countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            max-width: 400px;
            margin: 0 auto 28px;
        }

        .nil-countdown-item {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border: 1px solid var(--nil-border-soft);
            border-radius: 18px;
            padding: 14px 6px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(104, 126, 150, 0.1);
        }

        .nil-countdown-num {
            font-family: var(--nil-font-serif);
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--nil-primary-dark);
            line-height: 1;
            margin-bottom: 4px;
        }

        .nil-countdown-label {
            font-family: var(--nil-font-sans);
            font-size: 0.7rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--nil-text-muted);
            font-weight: 600;
        }

        .nil-cal-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--nil-primary);
            color: #ffffff;
            font-family: var(--nil-font-sans);
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 12px 26px;
            border-radius: 9999px;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(104, 126, 150, 0.3);
            transition: all 0.25s ease;
        }

        .nil-cal-btn:hover {
            background: var(--nil-primary-dark);
            transform: translateY(-2px);
            color: #ffffff;
        }

        /* ── SECTION: JADWAL ACARA (EVENTS) ──────────────────────────────── */
        .nil-event-card {
            background: #ffffff;
            border-radius: 28px;
            padding: 34px 24px;
            box-shadow: 0 12px 32px rgba(104, 126, 150, 0.12);
            border: 1px solid var(--nil-border-soft);
            text-align: center;
            margin-bottom: 26px;
            position: relative;
        }

        .nil-event-badge {
            display: inline-block;
            font-family: var(--nil-font-sans);
            font-size: 0.72rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: rgba(104, 126, 150, 0.12);
            color: var(--nil-primary);
            padding: 4px 14px;
            border-radius: 9999px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .nil-event-title {
            font-family: var(--nil-font-serif);
            font-size: 2rem;
            color: var(--nil-primary-dark);
            margin-bottom: 14px;
        }

        .nil-event-datetime {
            background: #f7f9fb;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 20px;
            border: 1px dashed var(--nil-border-soft);
        }

        .nil-event-date-text {
            font-family: var(--nil-font-serif);
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--nil-text-dark);
            margin-bottom: 4px;
        }

        .nil-event-time-text {
            font-family: var(--nil-font-sans);
            font-size: 0.88rem;
            color: var(--nil-text-muted);
            font-weight: 500;
        }

        .nil-event-loc-name {
            font-family: var(--nil-font-serif);
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--nil-text-dark);
            margin-bottom: 6px;
        }

        .nil-event-loc-address {
            font-family: var(--nil-font-body);
            font-size: 1.1rem;
            color: var(--nil-text-muted);
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .nil-map-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            color: var(--nil-primary);
            border: 1.5px solid var(--nil-primary);
            font-family: var(--nil-font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 10px 22px;
            border-radius: 9999px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .nil-map-btn:hover {
            background: var(--nil-primary);
            color: #ffffff;
            transform: translateY(-2px);
        }

        /* ── SECTION: KISAH CINTA (LOVE STORY) ───────────────────────────── */
        .nil-timeline {
            position: relative;
            padding: 10px 0 10px 24px;
            border-left: 2px dashed var(--nil-dusty-blue);
            margin-left: 16px;
        }

        .nil-timeline-item {
            position: relative;
            margin-bottom: 32px;
        }

        .nil-timeline-item:last-child {
            margin-bottom: 0;
        }

        .nil-timeline-dot {
            position: absolute;
            left: -33px;
            top: 4px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: var(--nil-primary);
            border: 3px solid #ffffff;
            box-shadow: 0 0 0 2px var(--nil-dusty-blue);
        }

        .nil-timeline-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 20px;
            box-shadow: 0 8px 24px rgba(104, 126, 150, 0.08);
            border: 1px solid var(--nil-border-soft);
        }

        .nil-timeline-year {
            font-family: var(--nil-font-sans);
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            color: var(--nil-primary);
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .nil-timeline-title {
            font-family: var(--nil-font-serif);
            font-size: 1.35rem;
            color: var(--nil-text-dark);
            margin-bottom: 8px;
        }

        .nil-timeline-story {
            font-family: var(--nil-font-body);
            font-size: 1.1rem;
            color: var(--nil-text-muted);
            line-height: 1.6;
        }

        /* ── SECTION: GALERI (GALLERY) ───────────────────────────────────── */
        .nil-gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .nil-gallery-item {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(104, 126, 150, 0.12);
            border: 1px solid var(--nil-border-soft);
            background: #ffffff;
            position: relative;
            cursor: pointer;
            aspect-ratio: 4/5;
        }

        .nil-gallery-item:nth-child(3n+1) {
            aspect-ratio: 3/4;
        }

        .nil-gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .nil-gallery-item:hover .nil-gallery-img {
            transform: scale(1.04);
        }

        /* ── SECTION: RSVP & WISHES ──────────────────────────────────────── */
        .nil-form-card {
            background: #ffffff;
            border-radius: 28px;
            padding: 32px 24px;
            box-shadow: 0 12px 32px rgba(104, 126, 150, 0.12);
            border: 1px solid var(--nil-border-soft);
            margin-bottom: 30px;
        }

        .nil-form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .nil-label {
            display: block;
            font-family: var(--nil-font-sans);
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--nil-text-dark);
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .nil-input,
        .nil-select,
        .nil-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--nil-border-soft);
            border-radius: 12px;
            font-family: var(--nil-font-sans);
            font-size: 0.9rem;
            color: var(--nil-text-dark);
            background: #fbfcfe;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .nil-input:focus,
        .nil-select:focus,
        .nil-textarea:focus {
            outline: none;
            border-color: var(--nil-primary);
            box-shadow: 0 0 0 3px rgba(104, 126, 150, 0.15);
            background: #ffffff;
        }

        .nil-submit-btn {
            width: 100%;
            padding: 14px 20px;
            background: var(--nil-primary);
            color: #ffffff;
            border: none;
            border-radius: 9999px;
            font-family: var(--nil-font-sans);
            font-size: 0.88rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(104, 126, 150, 0.25);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .nil-submit-btn:hover {
            background: var(--nil-primary-dark);
            transform: translateY(-2px);
        }

        /* Wishes List Wall */
        .nil-wishes-list {
            max-height: 480px;
            overflow-y: auto;
            padding-right: 6px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .nil-wish-item {
            background: #ffffff;
            border-radius: 18px;
            padding: 18px 20px;
            border: 1px solid var(--nil-border-soft);
            box-shadow: 0 4px 14px rgba(104, 126, 150, 0.06);
            text-align: left;
        }

        .nil-wish-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .nil-wish-author {
            font-family: var(--nil-font-serif);
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--nil-primary-dark);
        }

        .nil-wish-time {
            font-family: var(--nil-font-sans);
            font-size: 0.72rem;
            color: var(--nil-text-muted);
        }

        .nil-wish-msg {
            font-family: var(--nil-font-body);
            font-size: 1.1rem;
            color: var(--nil-text-dark);
            line-height: 1.5;
        }

        /* ── SECTION: TANDA KASIH (GIFTS) ────────────────────────────────── */
        .nil-gift-card {
            background: linear-gradient(135deg, #ffffff 0%, #f7f9fc 100%);
            border-radius: 22px;
            padding: 24px;
            border: 1px solid var(--nil-border-soft);
            box-shadow: 0 8px 24px rgba(104, 126, 150, 0.1);
            text-align: center;
            margin-bottom: 18px;
        }

        .nil-bank-badge {
            display: inline-block;
            font-family: var(--nil-font-sans);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--nil-primary-dark);
            padding: 4px 16px;
            background: rgba(104, 126, 150, 0.14);
            border-radius: 9999px;
            margin-bottom: 10px;
        }

        .nil-account-num {
            font-family: var(--nil-font-serif);
            font-size: 1.6rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--nil-text-dark);
            margin-bottom: 4px;
        }

        .nil-account-holder {
            font-family: var(--nil-font-sans);
            font-size: 0.84rem;
            color: var(--nil-text-muted);
            margin-bottom: 16px;
        }

        .nil-copy-btn {
            background: #ffffff;
            color: var(--nil-primary);
            border: 1.5px solid var(--nil-primary);
            font-family: var(--nil-font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 8px 20px;
            border-radius: 9999px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .nil-copy-btn:hover {
            background: var(--nil-primary);
            color: #ffffff;
        }

        /* ── TOAST NOTIFICATION ──────────────────────────────────────────── */
        .nil-toast {
            position: fixed;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: #2c3844;
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 9999px;
            font-family: var(--nil-font-sans);
            font-size: 0.85rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            z-index: 10000;
            opacity: 0;
            pointer-events: none;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            align-items: center;
            gap: 8px;
            max-width: 90%;
        }

        .nil-toast.is-show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* ── FLOATING AUDIO & BOTTOM NAV ─────────────────────────────────── */
        .nil-music-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid var(--nil-border-soft);
            box-shadow: 0 6px 20px rgba(104, 126, 150, 0.3);
            color: var(--nil-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 900;
            transition: all 0.25s ease;
        }

        @media (min-width: 1024px) {
            .nil-music-btn {
                right: calc((100vw - 480px) / 2 + 20px);
            }
        }

        .nil-music-btn:hover {
            transform: scale(1.08);
            color: var(--nil-primary-dark);
        }

        .nil-music-btn.is-playing svg {
            animation: rotateFlower 8s linear infinite;
        }

        /* Lightbox Modal */
        .nil-lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(18, 28, 38, 0.94);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10001;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
            padding: 20px;
        }

        .nil-lightbox.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        .nil-lightbox-img {
            max-width: 92%;
            max-height: 85vh;
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.5);
        }

        .nil-lightbox-close {
            position: absolute;
            top: 24px;
            right: 24px;
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="is-locked">

    <!-- Audio Element -->
    <audio id="invitationAudio" loop preload="none">
        <source src="{{ $bgMusic }}" type="audio/mp3">
    </audio>

    <!-- DESKTOP SPLIT LAYOUT -->
    <div class="desktop-split-layout">

        <!-- Left Column: Desktop Editorial Hero Banner -->
        <aside class="desktop-left-side">
            <div>
                <div class="desktop-left-badge">
                    <i data-lucide="sparkles" style="width: 14px; height: 14px;"></i>
                    <span>The Wedding Celebration</span>
                </div>
            </div>

            <div>
                <p class="desktop-left-title">The Wedding of</p>
                <h1 class="desktop-left-names">{{ $coupleDisplayNames ?: $invitation->title }}</h1>
                <p class="desktop-left-desc">
                    Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan.
                    Dengan rasa syukur kami mengundang Anda untuk merayakan cinta suci kami.
                </p>
            </div>

            <div class="desktop-left-footer">
                <p>&copy; {{ date('Y') }} Invitation by Ragnala. All Rights Reserved.</p>
            </div>
        </aside>

        <!-- Right Column: Mobile Viewport Container -->
        <main class="invitation-frame-wrap">
            <div class="invitation-mobile-frame">

                <!-- ══════════════════════════════════════════════════════════════ -->
                <!-- 1. ENVELOPE / GATE COVER (Locked Viewport)                     -->
                <!-- ══════════════════════════════════════════════════════════════ -->
                <div class="nil-gate-overlay" id="invitationGate">
                    <div class="nil-gate-card">
                        <!-- Top Floral Ornaments -->
                        <img src="{{ asset('templates/nilanjana/blue_bottom_left.webp') }}" class="nil-orn-corner-tl animation__flower" alt="Flower Left">
                        <img src="{{ asset('templates/nilanjana/blue_bottom_right.webp') }}" class="nil-orn-corner-tr animation__flower" alt="Flower Right">

                        <!-- Bottom Classical Fountain & Carpet -->
                        <img src="{{ asset('templates/nilanjana/fountain.webp') }}" class="nil-fountain-center" alt="Fountain Ornament">
                        <img src="{{ asset('templates/nilanjana/white_bottom_left.webp') }}" class="nil-orn-bot-left" alt="Corner Flower Left">
                        <img src="{{ asset('templates/nilanjana/white_bottom_right.webp') }}" class="nil-orn-bot-right" alt="Corner Flower Right">

                        <!-- Top Brand / Motif -->
                        <div style="z-index: 5;">
                            <!-- Fluttering Butterfly -->
                            <img src="{{ asset('templates/nilanjana/butterfly.png') }}" class="nil-butterfly-badge animation__butterfly" alt="Butterfly">
                            <p class="nil-gate-subtitle">The Wedding Celebration</p>
                            <h2 class="nil-gate-names">{{ $coupleDisplayNames ?: $invitation->title }}</h2>
                        </div>

                        <!-- Guest Salutation Box -->
                        <div class="nil-gate-guest-box">
                            <p class="nil-gate-guest-label">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                            <h3 class="nil-gate-guest-name">{{ $guestName }}</h3>
                        </div>

                        <!-- Open Invitation Button -->
                        <div style="z-index: 5;">
                            <button type="button" class="nil-gate-btn" id="btnOpenInvitation">
                                <i data-lucide="mail-open" style="width: 18px; height: 18px;"></i>
                                <span>Buka Undangan</span>
                            </button>
                            <p style="font-family: var(--nil-font-sans); font-size: 0.72rem; color: rgba(255,255,255,0.7); margin-top: 10px; letter-spacing: 0.5px;">
                                *Sentuh untuk membuka alunan melodi & detail acara
                            </p>
                        </div>
                    </div>
                </div>

                <!-- ══════════════════════════════════════════════════════════════ -->
                <!-- 2. MAIN INVITATION BODY (Revealed after opening)               -->
                <!-- ══════════════════════════════════════════════════════════════ -->
                <div id="mainInvitationBody">

                    <!-- ══════════════════════════════════════════════════════════════ -->
                    <!-- STICKY BOTANICAL HEADER (Persists across all sections)         -->
                    <!-- ══════════════════════════════════════════════════════════════ -->
                    <div class="nil-sticky-header" id="nilStickyHeader" aria-hidden="true">
                        <div class="nil-sticky-inner">
                            <img src="{{ asset('templates/nilanjana/glitter.png') }}" class="nil-sticky-glitter" alt="">
                            <img src="{{ asset('templates/nilanjana/fixed_top_left.webp') }}" class="nil-sticky-flower-left animation__flower" alt="">
                            <img src="{{ asset('templates/nilanjana/fixed_top_right.webp') }}" class="nil-sticky-flower-right animation__flower-invert" alt="">
                        </div>
                    </div>

                    <!-- ══════════════════════════════════════════════════════════════ -->
                    <!-- 1. CINEMATIC OPENING VIDEO (WELCOMING MOTION)                  -->
                    <!-- ══════════════════════════════════════════════════════════════ -->
                    <section class="nil-motion-section" id="welcomingMotion">
                        <div class="nil-motion-wrapper">
                            <video id="nilMotionVideo"
                                   poster="{{ asset('templates/nilanjana/thumbnail-video.jpg') }}"
                                   playsinline
                                   muted
                                   loop
                                   preload="metadata"
                                   class="nil-motion-video">
                                <source src="{{ asset('templates/nilanjana/motion.mp4') }}" type="video/mp4">
                                <img src="{{ asset('templates/nilanjana/thumbnail-video.jpg') }}" alt="Welcoming Video Poster" style="width: 100%; height: 100%; object-fit: cover;">
                            </video>

                            <!-- Seamless Soft Gradient Overlay -->
                            <div class="nil-motion-overlay"></div>

                            <!-- Scroll Down Cue (Tap anytime or auto-scrolls in 4.5s) -->
                            <div class="nil-motion-content">
                                <div class="nil-motion-scroll-cue" onclick="autoScrollToSection1()">
                                    <div class="nil-cue-circle">
                                        <i data-lucide="chevron-down" style="width: 18px; height: 18px;"></i>
                                    </div>
                                    <span class="nil-cue-text">Gulir ke Bawah</span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- ══════════════════════════════════════════════════════════════ -->
                    <!-- SECTION 1: DEDICATED GUEST SALUTATION (YTH. TAMU KEHORMATAN)  -->
                    <!-- ══════════════════════════════════════════════════════════════ -->
                    <section class="nil-guest-section" id="guestSection">
                        <div class="nil-guest-card-container">
                            <div class="nil-guest-badge">
                                <i data-lucide="sparkles" style="width: 14px; height: 14px;"></i>
                                <span>Tamu Kehormatan</span>
                            </div>
                            <div class="nil-guest-label">Kepada Yth. Bapak/Ibu/Saudara/i:</div>
                            <h2 class="nil-guest-fullname">{{ $guestName }}</h2>
                            <p class="nil-guest-desc">
                                Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kedua mempelai.
                            </p>
                        </div>

                        <div class="nil-divider-botanical" style="margin-top: 24px;">
                            <div class="nil-divider-line"></div>
                            <i data-lucide="flower-2" class="nil-divider-leaf"></i>
                            <div class="nil-divider-line"></div>
                        </div>
                    </section>

                    <!-- ══════════════════════════════════════════════════════════════ -->
                    <!-- SECTION 2: THE WEDDING OF (HERO SHOWCASE)                     -->
                    <!-- ══════════════════════════════════════════════════════════════ -->
                    <section class="nil-hero" id="home">
                        <p class="nil-tagline">THE WEDDING OF</p>
                        <h2 class="nil-hero-names">{{ $coupleDisplayNames ?: $invitation->title }}</h2>

                        <!-- Arched Prewedding Portrait -->
                        <div class="nil-hero-arch-frame">
                            <img src="{{ $coverPhoto }}" class="nil-hero-arch-img" alt="Prewedding Portrait" onerror="this.onerror=null; this.src='{{ asset('templates/nilanjana/prewedding-desktop.jpg') }}';">
                        </div>

                        @if($mainEventDate !== '')
                        <div class="nil-hero-date-badge">
                            <i data-lucide="calendar" style="width: 14px; height: 14px;"></i>
                            <span>{{ \Carbon\Carbon::parse($mainEventDate)->translatedFormat('l, d F Y') }}</span>
                        </div>
                        @endif
                    </section>

                    <!-- SECTION: QUOTE / AYAT SUCI -->
                    @if($invitation->isSectionVisible('quote') && ($quoteContentText !== '' || $quoteRefText !== ''))
                    <section class="nil-section" id="quote">
                        <div class="nil-quote-card">
                            <i data-lucide="quote" class="nil-quote-icon" style="width: 28px; height: 28px;"></i>
                            @if($quoteContentText !== '')
                            <p class="nil-quote-text">
                                "{{ $quoteContentText }}"
                            </p>
                            @endif
                            @if($quoteRefText !== '')
                            <p class="nil-quote-source">{{ $quoteRefText }}</p>
                            @endif
                        </div>
                    </section>
                    @endif

                    <!-- SECTION: MEMPELAI (BRIDE & GROOM) -->
                    @if($invitation->isSectionVisible('couple') && ($brideCall !== '' || $brideFull !== '' || $groomCall !== '' || $groomFull !== '' || $isDemoMode))
                    <section class="nil-section nil-section-alt" id="couple">
                        <div class="nil-section-header">
                            <span class="nil-tagline">Pasangan Mempelai</span>
                            <h2 class="nil-title">Mempelai Pria & Wanita</h2>
                            <div class="nil-divider-botanical">
                                <div class="nil-divider-line"></div>
                                <i data-lucide="heart" class="nil-divider-leaf"></i>
                                <div class="nil-divider-line"></div>
                            </div>
                        </div>

                        <!-- Bride Card -->
                        @if($brideCall !== '' || $brideFull !== '' || $bridePhoto !== '' || $isDemoMode)
                        <div class="nil-couple-card">
                            @if($bridePhoto !== '')
                            <div class="nil-couple-photo-wrap">
                                <img src="{{ $bridePhoto }}" class="nil-couple-photo" alt="{{ $brideCall }}"@if($isDemoMode) onerror="this.onerror=null; this.src='{{ asset('templates/nilanjana/bride.jpg') }}';"@endif>
                            </div>
                            @endif
                            @if($brideCall !== '')<h3 class="nil-couple-name">{{ $brideCall }}</h3>@endif
                            @if($brideFull !== '')<p class="nil-couple-fullname">{{ $brideFull }}</p>@endif
                            @if($brideOrder !== '' || $brideFather !== '' || $brideMother !== '')
                            <p class="nil-couple-parents">
                                @if($brideOrder !== ''){{ $brideOrder }}<br>@endif
                                @if($brideFather !== '')<strong>{{ $brideFather }}</strong>@endif
                                @if($brideFather !== '' && $brideMother !== '')<br>&amp; @endif
                                @if($brideMother !== '')<strong>{{ $brideMother }}</strong>@endif
                            </p>
                            @endif
                            @if($bride?->instagram)
                            <a href="https://instagram.com/{{ ltrim($bride->instagram, '@') }}" target="_blank" rel="noopener noreferrer" class="nil-social-pill">
                                <i data-lucide="instagram" style="width: 14px; height: 14px;"></i>
                                <span>&#64;{{ ltrim($bride->instagram, '@') }}</span>
                            </a>
                            @endif
                        </div>
                        @endif

                        @if(($brideCall !== '' || $brideFull !== '' || $isDemoMode) && ($groomCall !== '' || $groomFull !== '' || $isDemoMode))
                        <div class="nil-ampersand-divider">&amp;</div>
                        @endif

                        <!-- Groom Card -->
                        @if($groomCall !== '' || $groomFull !== '' || $groomPhoto !== '' || $isDemoMode)
                        <div class="nil-couple-card">
                            @if($groomPhoto !== '')
                            <div class="nil-couple-photo-wrap">
                                <img src="{{ $groomPhoto }}" class="nil-couple-photo" alt="{{ $groomCall }}"@if($isDemoMode) onerror="this.onerror=null; this.src='{{ asset('templates/nilanjana/groom.jpg') }}';"@endif>
                            </div>
                            @endif
                            @if($groomCall !== '')<h3 class="nil-couple-name">{{ $groomCall }}</h3>@endif
                            @if($groomFull !== '')<p class="nil-couple-fullname">{{ $groomFull }}</p>@endif
                            @if($groomOrder !== '' || $groomFather !== '' || $groomMother !== '')
                            <p class="nil-couple-parents">
                                @if($groomOrder !== ''){{ $groomOrder }}<br>@endif
                                @if($groomFather !== '')<strong>{{ $groomFather }}</strong>@endif
                                @if($groomFather !== '' && $groomMother !== '')<br>&amp; @endif
                                @if($groomMother !== '')<strong>{{ $groomMother }}</strong>@endif
                            </p>
                            @endif
                            @if($groom?->instagram)
                            <a href="https://instagram.com/{{ ltrim($groom->instagram, '@') }}" target="_blank" rel="noopener noreferrer" class="nil-social-pill">
                                <i data-lucide="instagram" style="width: 14px; height: 14px;"></i>
                                <span>&#64;{{ ltrim($groom->instagram, '@') }}</span>
                            </a>
                            @endif
                        </div>
                        @endif
                    </section>
                    @endif

                    <!-- SECTION: COUNTDOWN & SAVE THE DATE -->
                    @if($invitation->isSectionVisible('countdown') && $mainEventDate !== '')
                    <section class="nil-section nil-section-slate" id="countdown">
                        <div class="nil-section-header">
                            <span class="nil-tagline">Save The Date</span>
                            <h2 class="nil-title">Menghitung Hari Bahagia</h2>
                            <p style="font-family: var(--nil-font-body); font-size: 1.15rem; color: #d2dee9; max-width: 340px; margin: 0 auto;">
                                Kami tak sabar menyambut hari penuh berkah dan bahagia bersama Anda.
                            </p>
                        </div>

                        <!-- Countdown Boxes -->
                        <div class="nil-countdown-grid" id="nilCountdown" data-target="{{ $mainEventDate }}T{{ $mainEventTime }}:00">
                            <div class="nil-countdown-item">
                                <div class="nil-countdown-num" id="cdDays">00</div>
                                <div class="nil-countdown-label">Hari</div>
                            </div>
                            <div class="nil-countdown-item">
                                <div class="nil-countdown-num" id="cdHours">00</div>
                                <div class="nil-countdown-label">Jam</div>
                            </div>
                            <div class="nil-countdown-item">
                                <div class="nil-countdown-num" id="cdMinutes">00</div>
                                <div class="nil-countdown-label">Menit</div>
                            </div>
                            <div class="nil-countdown-item">
                                <div class="nil-countdown-num" id="cdSeconds">00</div>
                                <div class="nil-countdown-label">Detik</div>
                            </div>
                        </div>

                        <!-- Google Calendar Button -->
                        <div style="text-align: center;">
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener noreferrer" class="nil-cal-btn">
                                <i data-lucide="calendar-plus" style="width: 16px; height: 16px;"></i>
                                <span>Ingatkan Acara ke Kalender</span>
                            </a>
                        </div>
                    </section>
                    @endif

                    <!-- SECTION: JADWAL ACARA (EVENTS) -->
                    @if($invitation->isSectionVisible('events') && ($events->isNotEmpty() || $isDemoMode))
                    <section class="nil-section" id="events">
                        <div class="nil-section-header">
                            <span class="nil-tagline">Rangkaian Acara</span>
                            <h2 class="nil-title">Waktu &amp; Tempat</h2>
                            <div class="nil-divider-botanical">
                                <div class="nil-divider-line"></div>
                                <i data-lucide="clock" class="nil-divider-leaf"></i>
                                <div class="nil-divider-line"></div>
                            </div>
                        </div>

                        @forelse($events as $event)
                        <div class="nil-event-card">
                            <span class="nil-event-badge">{{ $event->event_type === 'ceremony' ? 'Akad Nikah' : 'Resepsi Pernikahan' }}</span>
                            <h3 class="nil-event-title">{{ $event->title }}</h3>

                            <div class="nil-event-datetime">
                                <p class="nil-event-date-text">
                                    {{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}
                                </p>
                                <p class="nil-event-time-text">
                                    Pukul {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} -
                                    {{ $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i') . ' ' . $event->timezone : 'Selesai' }}
                                </p>
                            </div>

                            <p class="nil-event-loc-name">{{ $event->location_name }}</p>
                            <p class="nil-event-loc-address">{{ $event->location_address }}</p>

                            @if($event->dresscode)
                            <p style="font-family: var(--nil-font-sans); font-size: 0.8rem; color: var(--nil-primary); margin-bottom: 18px;">
                                <i data-lucide="shirt" style="width: 13px; height: 13px; display: inline-block; vertical-align: middle; margin-right: 4px;"></i>
                                <strong>Dresscode:</strong> {{ $event->dresscode }}
                            </p>
                            @endif

                            @if($event->google_maps_url)
                            <a href="{{ $event->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="nil-map-btn">
                                <i data-lucide="map-pin" style="width: 15px; height: 15px;"></i>
                                <span>Petunjuk Arah (Maps)</span>
                            </a>
                            @endif
                        </div>
                        @empty
                        @if($isDemoMode)
                        <div class="nil-event-card">
                            <span class="nil-event-badge">Akad Nikah</span>
                            <h3 class="nil-event-title">Akad Nikah</h3>
                            <div class="nil-event-datetime">
                                <p class="nil-event-date-text">Kamis, 10 Desember 2026</p>
                                <p class="nil-event-time-text">Pukul 12:30 WIB - Selesai</p>
                            </div>
                            <p class="nil-event-loc-name">Pendopo Agung Royal Ambarrukmo</p>
                            <p class="nil-event-loc-address">Jl. Laksda Adisucipto No.81, Sleman, D.I. Yogyakarta</p>
                        </div>
                        @endif
                        @endforelse
                    </section>
                    @endif

                    <!-- SECTION: KISAH CINTA (LOVE STORY) -->
                    @if($invitation->isSectionVisible('love_story') && $stories->count() > 0)
                    <section class="nil-section nil-section-alt" id="story">
                        <div class="nil-section-header">
                            <span class="nil-tagline">Kisah Kasih</span>
                            <h2 class="nil-title">Cerita Cinta Kami</h2>
                            <div class="nil-divider-botanical">
                                <div class="nil-divider-line"></div>
                                <i data-lucide="sparkles" class="nil-divider-leaf"></i>
                                <div class="nil-divider-line"></div>
                            </div>
                        </div>

                        <div class="nil-timeline">
                            @foreach($stories as $story)
                            <div class="nil-timeline-item">
                                <div class="nil-timeline-dot"></div>
                                <div class="nil-timeline-card">
                                    <p class="nil-timeline-year">{{ $story->year_date }}</p>
                                    <h4 class="nil-timeline-title">{{ $story->title }}</h4>
                                    <p class="nil-timeline-story">{{ $story->story }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </section>
                    @endif

                    <!-- SECTION: GALERI (GALLERY) -->
                    @php
                        $nilImageGalleries = $galleries->filter(fn ($g) => in_array($g->media_type, ['image', 'photo']) || empty($g->media_type));
                    @endphp
                    @if($invitation->isSectionVisible('gallery') && $nilImageGalleries->isNotEmpty())
                    <section class="nil-section" id="gallery">
                        <div class="nil-section-header">
                            <span class="nil-tagline">Potret Bahagia</span>
                            <h2 class="nil-title">Galeri Prewedding</h2>
                            <div class="nil-divider-botanical">
                                <div class="nil-divider-line"></div>
                                <i data-lucide="camera" class="nil-divider-leaf"></i>
                                <div class="nil-divider-line"></div>
                            </div>
                        </div>

                        <div class="nil-gallery-grid">
                            @foreach($nilImageGalleries as $gallery)
                            @php
                                $galUrl = $gallery->media_url ?? '';
                                $galSrc = (str_starts_with($galUrl, 'http://') || str_starts_with($galUrl, 'https://') || str_starts_with($galUrl, '/'))
                                    ? $galUrl
                                    : '/storage/' . ltrim($galUrl, '/');
                            @endphp
                            <div class="nil-gallery-item" onclick="openLightbox('{{ $galSrc }}')">
                                <img src="{{ $galSrc }}" class="nil-gallery-img" alt="{{ $gallery->caption ?? 'Foto Galeri' }}" loading="lazy"@if($isDemoMode) onerror="this.onerror=null; this.src='{{ asset('templates/nilanjana/gallery-1.jpg') }}';"@endif>
                            </div>
                            @endforeach
                        </div>
                    </section>
                    @endif

                    <!-- SECTION: WEDDING PHOTOBOOTH (Toggleable) -->
                    <x-wedding-photobooth theme="nilanjana" :invitation="$invitation" :couple="$couple" :events="$events" />

                    <!-- SECTION: RSVP -->
                    @if($invitation->isSectionVisible('rsvp'))
                    <section class="nil-section nil-section-alt" id="rsvp">
                        <div class="nil-section-header">
                            <span class="nil-tagline">Konfirmasi Kehadiran</span>
                            <h2 class="nil-title">Reservasi Tempat (RSVP)</h2>
                            <div class="nil-divider-botanical">
                                <div class="nil-divider-line"></div>
                                <i data-lucide="check-check" class="nil-divider-leaf"></i>
                                <div class="nil-divider-line"></div>
                            </div>
                        </div>

                        <div class="nil-form-card">
                            <form id="nilRsvpForm" action="{{ $rsvpRoute }}" method="POST">
                                @csrf
                                <input type="hidden" name="guest_code" value="{{ $guest?->code ?? request()->query('code') ?? '' }}">

                                <div class="nil-form-group">
                                    <label class="nil-label" for="rsvp_sender_name">Nama Lengkap</label>
                                    <input type="text" name="sender_name" id="rsvp_sender_name" class="nil-input" value="{{ $guest?->name ?? '' }}" placeholder="Masukkan nama lengkap Anda" required>
                                </div>

                                <div class="nil-form-group">
                                    <label class="nil-label" for="rsvp_attendance_status">Konfirmasi Kehadiran</label>
                                    <select name="attendance_status" id="rsvp_attendance_status" class="nil-select" required>
                                        <option value="attending">Ya, Saya Berkenan Hadir</option>
                                        <option value="not_attending">Maaf, Belum Bisa Hadir</option>
                                    </select>
                                </div>

                                <div class="nil-form-group" id="groupTotalGuests">
                                    <label class="nil-label" for="rsvp_total_guests">Jumlah Tamu</label>
                                    <select name="total_guests" id="rsvp_total_guests" class="nil-select">
                                        <option value="1">1 Orang</option>
                                        <option value="2" selected>2 Orang</option>
                                        <option value="3">3 Orang</option>
                                        <option value="4">4 Orang</option>
                                    </select>
                                </div>

                                <div class="nil-form-group">
                                    <label class="nil-label" for="rsvp_notes">Catatan Tambahan (Opsional)</label>
                                    <textarea name="notes" id="rsvp_notes" class="nil-textarea" rows="2" placeholder="Tuliskan catatan khusus atau pesan untuk mempelai"></textarea>
                                </div>

                                <button type="submit" class="nil-submit-btn" id="btnSubmitRsvp">
                                    <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                                    <span>Kirim Konfirmasi Kehadiran</span>
                                </button>
                            </form>
                        </div>
                    </section>
                    @endif

                    <!-- SECTION: UCAPAN DOA RESTU (WISHES) -->
                    @if($invitation->isSectionVisible('wishes'))
                    <section class="nil-section" id="wishes">
                        <div class="nil-section-header">
                            <span class="nil-tagline">Buku Tamu Digital</span>
                            <h2 class="nil-title">Doa &amp; Ucapan Restu</h2>
                            <div class="nil-divider-botanical">
                                <div class="nil-divider-line"></div>
                                <i data-lucide="message-square-heart" class="nil-divider-leaf"></i>
                                <div class="nil-divider-line"></div>
                            </div>
                        </div>

                        <!-- Form Kirim Doa -->
                        <div class="nil-form-card">
                            <form id="nilWishForm" action="{{ $wishRoute }}" method="POST">
                                @csrf
                                <input type="hidden" name="guest_code" value="{{ $guest?->code ?? request()->query('code') ?? '' }}">

                                <div class="nil-form-group">
                                    <label class="nil-label" for="wish_sender_name">Nama Pengirim</label>
                                    <input type="text" name="sender_name" id="wish_sender_name" class="nil-input" value="{{ $guest?->name ?? '' }}" placeholder="Nama / Keluarga Pengirim" required>
                                </div>

                                <div class="nil-form-group">
                                    <label class="nil-label" for="wish_message">Untaian Doa &amp; Harapan</label>
                                    <textarea name="message" id="wish_message" class="nil-textarea" rows="3" placeholder="Tuliskan doa terbaik untuk kedua mempelai..." required minlength="5"></textarea>
                                </div>

                                <button type="submit" class="nil-submit-btn" id="btnSubmitWish">
                                    <i data-lucide="heart" style="width: 16px; height: 16px;"></i>
                                    <span>Kirim Doa Restu</span>
                                </button>
                            </form>
                        </div>

                        <!-- Daftar Doa Restu -->
                        <div class="nil-wishes-list" id="nilWishesFeed">
                            @forelse($wishes as $wish)
                            <div class="nil-wish-item">
                                <div class="nil-wish-header">
                                    <span class="nil-wish-author">{{ $wish->sender_name }}</span>
                                    <span class="nil-wish-time">{{ $wish->created_at ? $wish->created_at->diffForHumans() : 'Baru saja' }}</span>
                                </div>
                                <p class="nil-wish-msg">{{ $wish->message }}</p>
                            </div>
                            @empty
                            <div class="nil-wish-item" style="text-align: center; color: var(--nil-text-muted);">
                                <p>Jadilah yang pertama mengirimkan doa restu untuk kedua mempelai.</p>
                            </div>
                            @endforelse
                        </div>
                    </section>
                    @endif

                    <!-- SECTION: TANDA KASIH (GIFTS) -->
                    @if($invitation->isSectionVisible('gift') && $gifts->count() > 0)
                    <section class="nil-section nil-section-alt" id="gifts">
                        <div class="nil-section-header">
                            <span class="nil-tagline">Tanda Kasih</span>
                            <h2 class="nil-title">Kado Pernikahan</h2>
                            <p style="font-family: var(--nil-font-body); font-size: 1.15rem; color: var(--nil-text-muted); max-width: 360px; margin: 0 auto;">
                                Doa restu Anda adalah karunia terindah. Namun jika ingin memberikan tanda kasih secara digital, Anda dapat melalui rekening berikut:
                            </p>
                        </div>

                        @foreach($gifts as $gift)
                        <div class="nil-gift-card">
                            <span class="nil-bank-badge">{{ strtoupper($gift->provider_name ?? 'BANK') }}</span>
                            <p class="nil-account-num" id="acc_{{ $loop->index }}">{{ $gift->account_number }}</p>
                            <p class="nil-account-holder">a.n {{ $gift->account_holder }}</p>
                            <button type="button" class="nil-copy-btn" onclick="copyToClipboard('{{ $gift->account_number }}', 'Nomor rekening')">
                                <i data-lucide="copy" style="width: 13px; height: 13px;"></i>
                                <span>Salin No. Rekening</span>
                            </button>
                        </div>
                        @endforeach
                    </section>
                    @endif

                    <!-- SECTION: CLOSING & FOOTER -->
                    <section class="nil-section" style="padding-bottom: 40px; text-align: center;">
                        <div style="max-width: 380px; margin: 0 auto 30px;">
                            <img src="{{ asset('templates/nilanjana/flower_center_left.webp') }}" style="width: 50px; margin-bottom: 12px; opacity: 0.8;" alt="Flower">
                            <p style="font-family: var(--nil-font-body); font-size: 1.25rem; color: var(--nil-text-dark); line-height: 1.6; margin-bottom: 20px;">
                                Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu kepada kami.
                            </p>
                            <p style="font-family: var(--nil-font-sans); font-size: 0.8rem; letter-spacing: 2px; text-transform: uppercase; color: var(--nil-primary); margin-bottom: 6px;">
                                Kami yang berbahagia,
                            </p>
                            <h3 style="font-family: var(--nil-font-script); font-size: 3.8rem; color: var(--nil-primary-dark); line-height: 1.1;">
                                {{ $coupleDisplayNames ?: $invitation->title }}
                            </h3>
                        </div>

                        <!-- Brand Standardized Footer -->
                        <x-invitation-footer theme="nilanjana" :invitation="$invitation" />
                    </section>

                </div><!-- End #mainInvitationBody -->

                <!-- Floating Music Player Button -->
                <button type="button" class="nil-music-btn" id="btnToggleMusic" title="Putar / Hentikan Musik" aria-label="Toggle Musik">
                    <i data-lucide="music" style="width: 20px; height: 20px;"></i>
                </button>

            </div><!-- End .invitation-mobile-frame -->
        </main>
    </div><!-- End .desktop-split-layout -->

    <!-- Lightbox Image Modal -->
    <div class="nil-lightbox" id="nilLightbox" onclick="closeLightbox()">
        <button type="button" class="nil-lightbox-close" onclick="closeLightbox()" title="Tutup">
            <i data-lucide="x" style="width: 22px; height: 22px;"></i>
        </button>
        <img src="" id="nilLightboxImg" class="nil-lightbox-img" alt="Lightbox Preview" onclick="event.stopPropagation()">
    </div>

    <!-- Toast Notification -->
    <div class="nil-toast" id="nilToast">
        <i data-lucide="check-circle" style="width: 18px; height: 18px; color: #6ee7b7;"></i>
        <span id="nilToastMsg">Pesan berhasil disimpan</span>
    </div>

    <!-- Lucide Init & Interactive Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                window.lucide.createIcons();
            }

            const gate = document.getElementById('invitationGate');
            const btnOpen = document.getElementById('btnOpenInvitation');
            const audio = document.getElementById('invitationAudio');
            const btnMusic = document.getElementById('btnToggleMusic');
            let isMusicPlaying = false;
            let hasAutoScrolled = false;
            let autoScrollTimer = null;

            // ── Auto-scroll to Section 1 (Dedicated Guest Salutation) ─────────
            window.autoScrollToSection1 = function () {
                if (hasAutoScrolled) return;
                hasAutoScrolled = true;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);

                const sec1 = document.getElementById('guestSection') || document.getElementById('home');
                if (sec1) {
                    sec1.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            };

            // Cancel auto-scroll if user manually scrolls or touches before 4.5s
            window.addEventListener('wheel', function () {
                hasAutoScrolled = true;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);
            }, { passive: true });

            window.addEventListener('touchmove', function () {
                hasAutoScrolled = true;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);
            }, { passive: true });

            // ── Open Invitation Handler ───────────────────────────────────────
            function openInvitation() {
                // Unlock scroll
                document.documentElement.classList.remove('is-locked');
                document.documentElement.classList.add('is-unlocked');
                document.body.classList.remove('is-locked');
                document.body.classList.add('is-unlocked');

                // Animate gate
                gate.classList.add('is-opened');

                // Reveal sticky botanical top ornament across all sections
                const stickyHeader = document.getElementById('nilStickyHeader');
                if (stickyHeader) {
                    stickyHeader.style.display = 'block';
                }

                // Play Audio
                if (audio) {
                    audio.play().then(() => {
                        isMusicPlaying = true;
                        btnMusic.classList.add('is-playing');
                    }).catch(e => {
                        console.warn("Audio auto-play was prevented by browser:", e);
                    });
                }

                // Play Welcoming Motion Video from start
                const motionVideo = document.getElementById('nilMotionVideo');
                if (motionVideo) {
                    motionVideo.currentTime = 0;
                    motionVideo.play().catch(e => {
                        console.warn("Video auto-play was prevented by browser:", e);
                    });
                }

                // Ensure initial view is at the top of the video
                window.scrollTo({ top: 0, behavior: 'instant' });

                // Selesaikan video kurang lebih 4.5 detik lalu otomatis scroll ke Section 1
                hasAutoScrolled = false;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);
                autoScrollTimer = setTimeout(() => {
                    window.autoScrollToSection1();
                }, 4500);
            }

            if (btnOpen) {
                btnOpen.addEventListener('click', openInvitation);
            }

            // ── Music Toggle Handler ──────────────────────────────────────────
            if (btnMusic && audio) {
                btnMusic.addEventListener('click', function () {
                    if (audio.paused) {
                        audio.play().then(() => {
                            isMusicPlaying = true;
                            btnMusic.classList.add('is-playing');
                        });
                    } else {
                        audio.pause();
                        isMusicPlaying = false;
                        btnMusic.classList.remove('is-playing');
                    }
                });
            }

            // ── Live Countdown ───────────────────────────────────────────────
            const cdElem = document.getElementById('nilCountdown');
            if (cdElem) {
                const targetStr = cdElem.getAttribute('data-target');
                const targetDate = new Date(targetStr).getTime();

                function updateCountdown() {
                    const now = new Date().getTime();
                    const distance = targetDate - now;

                    if (distance < 0) {
                        document.getElementById('cdDays').textContent = '00';
                        document.getElementById('cdHours').textContent = '00';
                        document.getElementById('cdMinutes').textContent = '00';
                        document.getElementById('cdSeconds').textContent = '00';
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById('cdDays').textContent = String(days).padStart(2, '0');
                    document.getElementById('cdHours').textContent = String(hours).padStart(2, '0');
                    document.getElementById('cdMinutes').textContent = String(minutes).padStart(2, '0');
                    document.getElementById('cdSeconds').textContent = String(seconds).padStart(2, '0');
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);
            }

            // ── RSVP Attendance Switch ────────────────────────────────────────
            const attendanceSelect = document.getElementById('rsvp_attendance_status');
            const totalGuestsGroup = document.getElementById('groupTotalGuests');
            if (attendanceSelect && totalGuestsGroup) {
                attendanceSelect.addEventListener('change', function () {
                    if (this.value === 'not_attending') {
                        totalGuestsGroup.style.display = 'none';
                    } else {
                        totalGuestsGroup.style.display = 'block';
                    }
                });
            }

            // ── RSVP AJAX Submission ──────────────────────────────────────────
            const rsvpForm = document.getElementById('nilRsvpForm');
            if (rsvpForm) {
                rsvpForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnSubmitRsvp');
                    const origHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<span>Mengirim...</span>';

                    const formData = new FormData(this);

                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        showToast(data.message || 'Konfirmasi kehadiran berhasil dikirim. Terima kasih!');
                        btn.disabled = false;
                        btn.innerHTML = origHtml;
                    })
                    .catch(err => {
                        console.error(err);
                        showToast('Terima kasih, konfirmasi kehadiran Anda telah tercatat.');
                        btn.disabled = false;
                        btn.innerHTML = origHtml;
                    });
                });
            }

            // ── Wish/Doa AJAX Submission ──────────────────────────────────────
            const wishForm = document.getElementById('nilWishForm');
            if (wishForm) {
                wishForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnSubmitWish');
                    const origHtml = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<span>Mengirim Doa...</span>';

                    const formData = new FormData(this);
                    const senderName = document.getElementById('wish_sender_name').value;
                    const message = document.getElementById('wish_message').value;

                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        showToast(data.message || 'Doa restu Anda telah terkirim. Terima kasih!');
                        btn.disabled = false;
                        btn.innerHTML = origHtml;
                        document.getElementById('wish_message').value = '';

                        // Prepend to live wishes feed
                        const feed = document.getElementById('nilWishesFeed');
                        if (feed) {
                            const newCard = document.createElement('div');
                            newCard.className = 'nil-wish-item';
                            newCard.innerHTML = `
                                <div class="nil-wish-header">
                                    <span class="nil-wish-author">${escapeHtml(senderName)}</span>
                                    <span class="nil-wish-time">Baru saja</span>
                                </div>
                                <p class="nil-wish-msg">${escapeHtml(message)}</p>
                            `;
                            feed.insertBefore(newCard, feed.firstChild);
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        showToast('Doa restu Anda berhasil dicatat.');
                        btn.disabled = false;
                        btn.innerHTML = origHtml;
                    });
                });
            }
        });

        // ── Toast Helper ──────────────────────────────────────────────────────
        function showToast(message) {
            const toast = document.getElementById('nilToast');
            const msgElem = document.getElementById('nilToastMsg');
            if (!toast || !msgElem) return;

            msgElem.textContent = message;
            toast.classList.add('is-show');

            setTimeout(() => {
                toast.classList.remove('is-show');
            }, 3500);
        }

        // ── Copy to Clipboard Helper ──────────────────────────────────────────
        function copyToClipboard(text, label) {
            navigator.clipboard.writeText(text).then(() => {
                showToast(`${label} ${text} berhasil disalin!`);
            }).catch(() => {
                const tempInput = document.createElement('input');
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                showToast(`${label} ${text} berhasil disalin!`);
            });
        }

        // ── Lightbox Helpers ──────────────────────────────────────────────────
        function openLightbox(imgSrc) {
            const box = document.getElementById('nilLightbox');
            const img = document.getElementById('nilLightboxImg');
            if (box && img) {
                img.src = imgSrc;
                box.classList.add('is-open');
            }
        }

        function closeLightbox() {
            const box = document.getElementById('nilLightbox');
            if (box) {
                box.classList.remove('is-open');
            }
        }

        // ── HTML Escape Helper ────────────────────────────────────────────────
        function escapeHtml(str) {
            const div = document.createElement('div');
            div.appendChild(document.createTextNode(str));
            return div.innerHTML;
        }
    </script>
</body>
</html>
