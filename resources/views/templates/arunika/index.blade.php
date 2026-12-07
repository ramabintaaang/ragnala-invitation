@php
    $isDemoMode = ! empty($isDemo) || empty($invitation->id) || request()->routeIs('template.demo');
    $isDemo = $isDemoMode;

    $bride = $couple->firstWhere('gender', 'female') ?? $couple->first();
    $groom = $couple->firstWhere('gender', 'male') ?? $couple->last();

    $brideCall   = $bride?->call_name ?: ($isDemoMode ? 'Erina' : '');
    $brideFull   = ($bride?->full_name ?? $bride?->name) ?: ($isDemoMode ? 'Erina Sofia Gudono, B.A., M.P.A.' : '');
    $brideOrder  = $bride?->order_text ?: ($isDemoMode ? 'Putri ketiga dari pasangan:' : '');
    $brideFather = $bride?->father_name ?: ($isDemoMode ? 'Alm. Prof. Dr. Mohammad Gudono, MBA.' : '');
    $brideMother = $bride?->mother_name ?: ($isDemoMode ? 'Dra. Sofiatun Gudono, M.Si.' : '');
    $brideParentsText = trim(implode(' & ', array_filter([$brideFather, $brideMother])));
    $brideIg     = $bride?->instagram_username ?? $bride?->instagram ?? '';

    $groomCall   = $groom?->call_name ?: ($isDemoMode ? 'Kaesang' : '');
    $groomFull   = ($groom?->full_name ?? $groom?->name) ?: ($isDemoMode ? 'Kaesang Pangarep, B.Sc.' : '');
    $groomOrder  = $groom?->order_text ?: ($isDemoMode ? 'Putra bungsu dari pasangan:' : '');
    $groomFather = $groom?->father_name ?: ($isDemoMode ? 'Ir. H. Joko Widodo' : '');
    $groomMother = $groom?->mother_name ?: ($isDemoMode ? 'Hj. Iriana' : '');
    $groomParentsText = trim(implode(' & ', array_filter([$groomFather, $groomMother])));
    $groomIg     = $groom?->instagram_username ?? $groom?->instagram ?? '';

    $coupleDisplayNames = trim(implode(' & ', array_filter([$brideCall, $groomCall])));
    $coupleDisplayNamesReverse = trim(implode(' & ', array_filter([$groomCall, $brideCall])));
    $quoteContentText = $invitation->quote_content ?: ($isDemoMode ? 'And of His signs is that He created for you from yourselves mates that you may find tranquillity in them, and He placed between you affection and mercy. Indeed in that are signs for a people who give thought' : '');
    $quoteRefText     = $invitation->quote_title ?: ($isDemoMode ? 'QS. Ar-Rum: 21' : '');

    $firstEvent = $events->first();
    $mainEventDate = $firstEvent?->event_date ? \Carbon\Carbon::parse($firstEvent->event_date)->format('Y-m-d') : ($isDemoMode ? now()->addMonths(1)->format('Y-m-d') : '');
    $mainEventTime = $firstEvent?->start_time ? $firstEvent->start_time : ($isDemoMode ? '09:00' : '08:00');
    $targetDateIso = $mainEventDate !== '' ? ($mainEventDate . 'T' . $mainEventTime) : '';

    $bgMusic = $invitation->music_url ?? asset('templates/arunika/bg-sound.mp3');
    $bridePhoto = $bride?->photo_url ?: ($isDemoMode ? asset('templates/arunika/bride.jpg') : '');
    $groomPhoto = $groom?->photo_url ?: ($isDemoMode ? asset('templates/arunika/groom.jpg') : '');
    $defaultCover = asset('templates/arunika/prewedding-desktop.jpg');
    $coverPhoto = $invitation->cover_url ?: (
        $invitation->cover_photo 
            ? (str_starts_with($invitation->cover_photo, 'http') || str_starts_with($invitation->cover_photo, '/') ? $invitation->cover_photo : asset('storage/' . $invitation->cover_photo))
            : $defaultCover
    );

    $primaryEvent = $events->firstWhere('is_main_event', true) ?? $firstEvent;
    $calendarTitle = urlencode($invitation->title ?: ($coupleDisplayNames ? "Pernikahan {$coupleDisplayNames}" : 'Undangan Pernikahan'));
    $calendarLocation = urlencode(trim(($primaryEvent?->location_name ?? '') . ' ' . ($primaryEvent?->location_address ?? '')));
    $calStart = $mainEventDate !== '' ? \Carbon\Carbon::parse($mainEventDate . ' ' . $mainEventTime) : null;
    $calEnd = $calStart ? $calStart->copy()->addHours(3) : null;
    $gcalLink = $calStart
        ? ("https://calendar.google.com/calendar/render?action=TEMPLATE&text={$calendarTitle}&dates=" . $calStart->format('Ymd\THis') . "/" . $calEnd->format('Ymd\THis') . "&details=" . urlencode($invitation->title ?? 'Undangan Pernikahan') . "&location={$calendarLocation}")
        : '#';

    $guestName = $guest->name ?? request('to', 'Tamu Kehormatan');
    $rsvpRoute = $isDemoMode ? route('template.demo.rsvp', $invitation->slug ?? 'arunika') : route('invitation.rsvp', $invitation->slug);
    $wishRoute = $isDemoMode ? route('template.demo.wish', $invitation->slug ?? 'arunika') : route('invitation.wish', $invitation->slug);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->title ?? ($isDemoMode ? 'The Wedding of Kaesang & Erina' : 'Undangan Pernikahan') }}</title>
    <meta name="description" content="Undangan Pernikahan Digital {{ $invitation->title ?? $coupleDisplayNames }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Upright:wght@400;600;700&family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"><!-- impeccable-disable-line overused-font: Instrument Sans is the approved brand font -->

    <style>
        @font-face {
            font-family: 'BickhamScript';
            src: url('{{ asset("templates/arunika/bickhamscript.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'NotoSerifDisplay';
            src: url('{{ asset("templates/arunika/notoserifdisplay.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --arun-burgundy: #934b60;
            --arun-burgundy-dark: #682c3c;
            --arun-burgundy-deep: #431320;
            --arun-cream: #fff8ed;
            --arun-cream-paper: #fcf4e8;
            --arun-cream-card: #f9ede0;
            --arun-gold: #e0af34;
            --arun-gold-light: #f7d88b;
            --arun-gold-dark: #8f6814;
            --arun-sand: #e5cc9e;
            --arun-sage: #5f726d;
            --arun-sage-light: #a5b0a8;
            --arun-dark: #221c1d;
            --arun-muted: #6e6462;
            --arun-font-script: 'BickhamScript', cursive;
            --arun-font-serif: 'NotoSerifDisplay', 'Cormorant Upright', serif;
            --arun-font-body: 'Lora', Georgia, serif;
            --arun-font-sans: 'Instrument Sans', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            background-color: #1a080e;
            font-family: var(--arun-font-body);
            color: var(--arun-dark);
            overflow-x: hidden;
        }

        body.is-locked {
            overflow: hidden !important;
            height: 100vh !important;
            touch-action: none !important;
        }

        @media (prefers-reduced-motion: reduce) {
            *, ::before, ::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* ── Animations ─────────────────────────────────────────────────── */
        @keyframes gununganAnimation {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(2deg); }
            100% { transform: rotate(-1.5deg); }
        }

        @keyframes butterfly {
            0% { transform: translate(0, 0) scale(1) rotate(0deg); }
            25% { transform: translate(8px, -12px) scale(0.9) rotate(-4deg); }
            50% { transform: translate(-10px, -18px) scale(1.05) rotate(5deg); }
            75% { transform: translate(-14px, -6px) scale(0.95) rotate(-2deg); }
            100% { transform: translate(0, 0) scale(1) rotate(0deg); }
        }

        @keyframes flowerFall {
            0% { opacity: 0; transform: translateY(-5vh) translateX(15px) scale(0.8) rotate(0deg); }
            15% { opacity: 0.9; transform: translateY(15vh) translateX(-10px) scale(1) rotate(45deg); }
            50% { opacity: 0.8; transform: translateY(50vh) translateX(15px) scale(0.9) rotate(110deg); }
            85% { opacity: 0.7; transform: translateY(85vh) translateX(-15px) scale(1) rotate(170deg); }
            100% { opacity: 0; transform: translateY(105vh) translateX(10px) scale(0.7) rotate(220deg); }
        }

        @keyframes pulseGlow {
            0%, 100% { transform: scale(1); box-shadow: 0 4px 20px rgba(147, 75, 96, 0.4); }
            50% { transform: scale(1.03); box-shadow: 0 6px 28px rgba(224, 175, 52, 0.55); }
        }

        @keyframes flowerAnimation {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(4deg); }
            100% { transform: rotate(-2deg); }
        }

        @keyframes flowerAnimationInvert {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(-4deg); }
            100% { transform: rotate(2deg); }
        }

        @keyframes rotateFlower {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .animation__flower {
            animation: flowerAnimation 4s ease-in-out infinite alternate;
        }

        .animation__flower-invert {
            animation: flowerAnimationInvert 4s ease-in-out infinite alternate;
        }

        .animation-rotate-flower {
            animation: rotateFlower 12s linear infinite;
        }

        @keyframes swaySoft {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        /* ── Layout Standard: Desktop Split-Screen Editorial ─────────────── */
        .desktop-split-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Fixed Left Column Editorial Showcase */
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
                background-image: linear-gradient(135deg, rgba(147, 75, 96, 0.82) 0%, rgba(147, 75, 96, 0.35) 25%, rgba(0, 0, 0, 0) 55%),
                                  url('{{ $coverPhoto }}');
                background-size: cover;
                background-position: center 25%;
                flex-direction: column;
                justify-content: space-between;
                padding: 55px 65px;
                color: #ffffff;
                z-index: 10;
                overflow: hidden;
            }

            .desktop-left-heading {
                font-family: var(--arun-font-sans);
                font-size: 0.88rem;
                letter-spacing: 3.5px;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.95);
                font-weight: 500;
                margin-bottom: 14px;
            }

            .desktop-left-names {
                font-family: 'NotoSerifDisplay', 'Lora', serif;
                font-style: italic;
                font-size: clamp(3.6rem, 5.2vw, 4.8rem);
                font-weight: 400;
                color: #ffffff;
                line-height: 1.1;
                margin-bottom: 22px;
                text-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
            }

            .desktop-left-desc {
                font-family: var(--arun-font-body);
                font-size: 1.05rem;
                color: rgba(255, 255, 255, 0.92);
                max-width: 460px;
                line-height: 1.65;
                font-style: italic;
            }

            .desktop-left-ref {
                font-family: var(--arun-font-body);
                font-size: 0.95rem;
                color: rgba(255, 255, 255, 0.85);
                margin-top: 14px;
                font-style: italic;
            }

            .desktop-left-bottom-bar {
                position: relative;
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                z-index: 5;
            }

            .desktop-music-btn {
                width: 46px;
                height: 46px;
                border-radius: 50%;
                background: #f5cf6d;
                color: #ffffff;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
                border: none;
                cursor: pointer;
                transition: transform 0.2s ease;
            }

            .desktop-music-btn:hover {
                transform: scale(1.08);
            }

            .desktop-kreasi-pill {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                bottom: 0;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #934b60;
                color: #ffffff;
                font-family: var(--arun-font-sans);
                font-size: 0.85rem;
                font-weight: 500;
                letter-spacing: 0.5px;
                padding: 10px 22px;
                border-radius: 9999px;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
                cursor: pointer;
                border: 1px solid rgba(255, 255, 255, 0.25);
                outline: none;
                transition: all 0.2s ease;
                min-height: 44px;
            }

            .desktop-kreasi-pill:hover {
                background: #7e3e50;
                transform: translateX(-50%) translateY(-2px);
            }
        }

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
                background: var(--arun-burgundy);
                color: #ffffff;
                font-family: var(--arun-font-sans);
                font-size: 0.82rem;
                font-weight: 600;
                letter-spacing: 0.5px;
                padding: 11px 18px;
                border-radius: 9999px;
                border: 1px solid var(--arun-gold);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
                cursor: pointer;
                transition: transform 0.2s ease, background 0.2s ease;
                min-height: 44px;
            }

            .mobile-kreasi-pill:hover {
                background: var(--arun-burgundy-dark);
                transform: translateY(-2px);
            }
        }

        /* ── Studio Kreasi: Drawer / Modal Panel ─────────────────────────── */
        .studio-kreasi-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(18, 5, 9, 0.65);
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
            background: #fffdf9;
            box-shadow: 20px 0 50px rgba(0, 0, 0, 0.4);
            border-right: 1px solid rgba(147, 75, 96, 0.15);
            z-index: 10001;
            transform: translateX(-100%);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        @media (max-width: 1023px) {
            .studio-kreasi-panel {
                top: auto;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                max-width: 100%;
                height: auto;
                max-height: 88vh;
                max-height: 88dvh;
                border-radius: 24px 24px 0 0;
                border-right: none;
                border-top: 1px solid rgba(147, 75, 96, 0.15);
                box-shadow: 0 -15px 40px rgba(0, 0, 0, 0.4);
                transform: translateY(100%);
            }
        }

        .studio-kreasi-panel.is-active {
            transform: translate(0, 0);
        }

        .kreasi-header {
            padding: 24px 22px 18px;
            border-bottom: 1px solid rgba(147, 75, 96, 0.12);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            background: #fff8f0;
        }

        .kreasi-badge {
            display: inline-block;
            font-family: var(--arun-font-sans);
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 9999px;
            background: rgba(143, 104, 20, 0.15);
            color: var(--arun-gold-dark);
            margin-bottom: 8px;
        }

        .kreasi-title {
            font-family: var(--arun-font-serif);
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--arun-burgundy);
            margin: 0 0 4px;
            line-height: 1.2;
        }

        .kreasi-desc {
            font-family: var(--arun-font-body);
            font-size: 0.82rem;
            line-height: 1.45;
            color: #635359;
            margin: 0;
        }

        .kreasi-close-btn {
            background: transparent;
            border: none;
            color: var(--arun-burgundy);
            padding: 8px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s ease;
            min-height: 44px;
            min-width: 44px;
        }

        .kreasi-close-btn:hover {
            background: rgba(147, 75, 96, 0.1);
        }

        .kreasi-tabs {
            display: flex;
            padding: 6px 14px;
            background: #f7eee4;
            border-bottom: 1px solid rgba(147, 75, 96, 0.1);
            gap: 6px;
        }

        .kreasi-tab-btn {
            flex: 1;
            padding: 10px 8px;
            border-radius: 8px;
            border: none;
            background: transparent;
            font-family: var(--arun-font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            color: #635359;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            min-height: 44px;
        }

        .kreasi-tab-btn.active {
            background: #ffffff;
            color: var(--arun-burgundy);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .kreasi-body {
            padding: 22px;
            overflow-y: auto;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .kreasi-group-title {
            font-family: var(--arun-font-sans);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--arun-gold-dark);
            margin-bottom: 12px;
            padding-bottom: 4px;
            border-bottom: 1px dashed rgba(143, 104, 20, 0.25);
        }

        .kreasi-field {
            margin-bottom: 14px;
        }

        .kreasi-label {
            display: block;
            font-family: var(--arun-font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            color: #401f28;
            margin-bottom: 6px;
        }

        .kreasi-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #d8cbba;
            background: #ffffff;
            font-family: var(--arun-font-body);
            font-size: 0.88rem;
            color: #1f0b12;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .kreasi-input:focus {
            border-color: var(--arun-burgundy);
            box-shadow: 0 0 0 3px rgba(147, 75, 96, 0.15);
        }

        .kreasi-file-tip {
            font-family: var(--arun-font-sans);
            font-size: 0.72rem;
            color: #7a6a70;
            margin-top: 4px;
            line-height: 1.4;
        }

        .kreasi-info-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            background: rgba(224, 175, 52, 0.12);
            border: 1px solid rgba(143, 104, 20, 0.3);
            border-radius: 10px;
            color: var(--arun-gold-dark);
            font-family: var(--arun-font-sans);
            font-size: 0.76rem;
            line-height: 1.45;
            margin-top: 10px;
        }

        .kreasi-footer {
            padding: 16px 20px;
            background: #fff8f0;
            border-top: 1px solid rgba(147, 75, 96, 0.12);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .kreasi-btn-reset {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #d8cbba;
            background: #ffffff;
            color: #5a3440;
            font-family: var(--arun-font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
            min-height: 44px;
            white-space: nowrap;
        }

        .kreasi-btn-reset:hover {
            background: #f7eee4;
        }

        .kreasi-btn-apply {
            flex: 1;
            padding: 10px 16px;
            border-radius: 10px;
            border: none;
            background: var(--arun-burgundy);
            color: #ffffff;
            font-family: var(--arun-font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
            min-height: 44px;
            text-align: center;
        }

        .kreasi-btn-apply:hover {
            background: var(--arun-burgundy-dark);
        }

        .kreasi-btn-order {
            padding: 10px 14px;
            border-radius: 10px;
            border: none;
            background: var(--arun-gold-dark);
            color: #ffffff;
            font-family: var(--arun-font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            white-space: nowrap;
            transition: background 0.2s ease;
        }

        .kreasi-btn-order:hover {
            background: #78560f;
            color: #ffffff;
        }
        }

        /* Right Column Invitation Mobile Frame */
        .invitation-frame-wrap {
            width: 100%;
            display: flex;
            justify-content: center;
            background: #1f0b12;
            min-height: 100vh;
        }

        @media (min-width: 1024px) {
            .invitation-frame-wrap {
                width: 480px;
                margin-left: auto;
                flex-shrink: 0;
                box-shadow: -15px 0 35px rgba(0, 0, 0, 0.5);
                border-left: 1px solid rgba(224, 175, 52, 0.2);
                position: relative;
            }
        }

        .invitation-mobile-frame {
            width: 100%;
            max-width: 480px;
            background-color: #fff8ed;
            background-image: url('{{ asset("templates/arunika/pattern-2.jpg") }}');
            background-repeat: repeat-y;
            background-size: 100% auto;
            background-position: top center;
            min-height: 100vh;
            position: relative;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.15);
        }

        /* ── Cover Gate (Virtual Envelope) ───────────────────────────────── */
        .cover-gate-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            height: 100dvh;
            z-index: 9999;
            background-image: linear-gradient(180deg, rgba(61, 16, 28, 0.88) 0%, rgba(26, 6, 12, 0.94) 100%),
                              url('{{ $coverPhoto }}');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.9s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.8s ease;
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .cover-gate-container {
                left: auto;
                right: 0;
                width: 480px;
            }
        }

        .cover-gate-container.opened {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }

        .cover-card-box {
            position: relative;
            width: 90%;
            max-width: 400px;
            background: rgba(255, 248, 237, 0.97);
            border-radius: 20px;
            padding: 38px 24px 32px;
            text-align: center;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(224, 175, 52, 0.4);
            z-index: 5;
        }

        .cover-gunungan {
            width: 110px;
            margin: -25px auto 14px;
            animation: gununganAnimation 4s ease-in-out infinite alternate;
            filter: drop-shadow(0 4px 8px rgba(147, 75, 96, 0.25));
        }

        .cover-butterfly {
            position: absolute;
            top: 18px;
            right: 22px;
            width: 42px;
            animation: butterfly 6s ease-in-out infinite;
            filter: drop-shadow(0 3px 6px rgba(0,0,0,0.2));
        }

        .cover-heading {
            font-family: var(--arun-font-serif);
            font-size: 0.85rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--arun-burgundy);
            font-weight: 600;
            margin-bottom: 6px;
        }

        .cover-names {
            font-family: var(--arun-font-script);
            font-size: 3.5rem;
            color: var(--arun-burgundy);
            line-height: 1.1;
            margin-bottom: 16px;
            text-shadow: 0 2px 8px rgba(147, 75, 96, 0.15);
        }

        .cover-guest-pill {
            background: var(--arun-cream-card);
            border: 1px dashed var(--arun-gold);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 22px;
        }

        .btn-open-gate {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--arun-burgundy) 0%, var(--arun-burgundy-dark) 100%);
            color: #ffffff;
            font-family: var(--arun-font-sans);
            font-size: 0.92rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 14px 34px;
            border-radius: 9999px;
            border: 1px solid var(--arun-gold);
            cursor: pointer;
            animation: pulseGlow 2.5s infinite;
            transition: all 0.3s ease;
        }

        .btn-open-gate:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, var(--arun-burgundy-dark) 0%, var(--arun-burgundy-deep) 100%);
        }

        @keyframes MoveUpDown {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(6px); }
        }

        /* ── Welcoming Cinematic Motion Video Section ─────────────────────── */
        .arun-motion-section {
            position: relative;
            width: 100%;
            height: 100vh;
            height: 100dvh;
            min-height: 85vh;
            background: #1a060c;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .arun-motion-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .arun-motion-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            pointer-events: none;
        }

        .arun-motion-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(34, 10, 18, 0.25) 0%, rgba(34, 10, 18, 0) 50%, rgba(255, 248, 237, 0.95) 100%);
            pointer-events: none;
            z-index: 2;
        }

        .arun-motion-content {
            position: absolute;
            bottom: 24px;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 5;
            padding: 0 24px;
        }

        .arun-motion-cue {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            background: transparent;
            border: none;
            outline: none;
            transition: transform 0.2s ease;
        }

        .arun-motion-cue:hover {
            transform: translateY(3px);
        }

        .arun-cue-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid var(--arun-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(147, 75, 96, 0.25);
            color: var(--arun-burgundy);
            animation: MoveUpDown 2s ease-in-out infinite;
        }

        .arun-cue-text {
            font-family: var(--arun-font-sans);
            font-size: 0.72rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--arun-burgundy-dark);
            font-weight: 600;
        }

        /* ── Sticky Botanical Header Ornament (Starts from Section 1) ────── */
        .arun-sticky-header {
            position: sticky;
            top: 0;
            z-index: 90;
            pointer-events: none;
            width: 100%;
            height: 95px;
            margin-bottom: -95px;
        }

        .arun-sticky-inner {
            position: relative;
            width: 100%;
            height: 95px;
        }

        .arun-sticky-flower-left {
            position: absolute;
            top: 0;
            left: 0;
            width: 95px;
            pointer-events: none;
            transform-origin: top left;
        }

        .arun-sticky-divider {
            position: absolute;
            top: 22px;
            left: 50%;
            transform: translateX(-50%);
            width: 50%;
            max-width: 200px;
            pointer-events: none;
        }

        .arun-sticky-flower-right {
            position: absolute;
            top: 0;
            right: 0;
            width: 95px;
            pointer-events: none;
            transform-origin: top right;
        }

        /* ── Ayat Frame Arched Box ───────────────────────────────────────── */
        .arun-ayat-frame-box {
            position: relative;
            width: 350px;
            max-width: 94%;
            height: 340px;
            margin: 55px auto 0;
            background: url('{{ asset("templates/arunika/ayat-frame.webp") }}') center center / contain no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .arun-ayat-logo {
            position: absolute;
            top: -38px;
            left: 53%;
            transform: translateX(-50%);
            width: 95px;
            max-width: 110px;
            z-index: 5;
            filter: drop-shadow(0 2px 6px rgba(147, 75, 96, 0.2));
        }

        .arun-ayat-butterfly {
            position: absolute;
            top: 10px;
            right: 26px;
            width: 44px;
            z-index: 6;
            filter: drop-shadow(0 2px 5px rgba(0,0,0,0.2));
        }

        .arun-ayat-inner-text {
            max-width: 195px;
            height: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding-top: 32px;
            padding-bottom: 10px;
        }

        .arun-ayat-quote {
            font-family: var(--arun-font-body);
            font-size: 13.5px;
            line-height: 1.7;
            font-style: italic;
            color: #221c1d;
            margin-bottom: 8px;
        }

        .arun-ayat-ref {
            font-family: var(--arun-font-serif);
            font-size: 13px;
            font-weight: 700;
            color: var(--arun-burgundy);
            letter-spacing: 0.5px;
        }

        /* ── Layered Lush Flower Bed at Bottom of Section 1 ──────────────── */
        .arun-bottom-flower-bed {
            position: relative;
            width: 100%;
            height: 180px;
            margin-top: -35px;
            pointer-events: none;
            overflow: visible;
        }

        .arun-bottom-flower-bed img {
            position: absolute;
            bottom: 0;
            pointer-events: none;
        }

        .b-flower-1 { left: 0px; width: 22%; z-index: 2; }
        .b-flower-2 { left: 4%; width: 36%; z-index: 4; }
        .b-flower-3 { left: 30%; width: 28%; z-index: 3; }
        .b-flower-4 { left: 22%; width: 22%; z-index: 5; }
        .b-flower-5 { right: 12%; width: 36%; z-index: 4; }
        .b-flower-6 { right: 0px; width: 22%; z-index: 2; }
        .b-flower-7 { right: 4%; width: 25%; z-index: 5; }

        /* ── Content Sections ────────────────────────────────────────────── */
        .arun-section {
            padding: 48px 24px;
            position: relative;
            text-align: center;
        }

        .arun-section-title {
            font-family: var(--arun-font-serif);
            font-size: 1.95rem;
            color: var(--arun-burgundy);
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .arun-section-subtitle {
            font-family: var(--arun-font-script);
            font-size: 2.8rem;
            color: var(--arun-gold-dark);
            line-height: 1;
            margin-bottom: 14px;
        }

        .arun-divider {
            max-width: 190px;
            margin: 12px auto 20px;
            display: block;
        }

        /* Guest Honor Section (Mandatory Section 1) */
        .guest-honor-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--arun-burgundy);
            color: #fff;
            padding: 5px 16px;
            border-radius: 9999px;
            font-family: var(--arun-font-sans);
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 14px;
            border: 1px solid var(--arun-gold);
        }

        .guest-honor-name {
            font-family: var(--arun-font-serif);
            font-size: 1.85rem;
            font-weight: 700;
            color: var(--arun-burgundy);
            margin: 6px 0 12px;
        }

        /* Couple Section */
        .couple-card {
            background: rgba(255, 255, 255, 0.7);
            border-radius: 18px;
            padding: 28px 20px;
            border: 1px solid rgba(224, 175, 52, 0.3);
            margin-bottom: 24px;
            position: relative;
            box-shadow: 0 10px 25px rgba(147, 75, 96, 0.08);
        }

        .couple-avatar-wrap {
            position: relative;
            width: 180px;
            height: 220px;
            margin: 0 auto 16px;
        }

        .couple-avatar-frame {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 2;
            pointer-events: none;
        }

        .couple-avatar-img {
            position: absolute;
            top: 22px;
            left: 22px;
            width: 136px;
            height: 176px;
            object-fit: cover;
            border-radius: 65px;
            z-index: 1;
        }

        .couple-flower-accent {
            position: absolute;
            bottom: -15px;
            right: -10px;
            width: 60px;
            z-index: 3;
            filter: drop-shadow(0 3px 6px rgba(0,0,0,0.15));
        }

        .couple-name {
            font-family: var(--arun-font-serif);
            font-size: 1.55rem;
            font-weight: 700;
            color: var(--arun-burgundy);
            margin-bottom: 4px;
        }

        .couple-callname {
            font-family: var(--arun-font-script);
            font-size: 2.5rem;
            color: var(--arun-gold-dark);
            line-height: 1;
            margin-bottom: 8px;
        }

        /* Event Cards */
        .event-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 26px 20px;
            border: 1.5px solid var(--arun-gold);
            margin-bottom: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            position: relative;
            overflow: hidden;
        }

        .event-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--arun-burgundy) 0%, var(--arun-gold) 100%);
        }

        .btn-arun-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--arun-burgundy);
            color: #ffffff;
            padding: 10px 22px;
            border-radius: 9999px;
            font-family: var(--arun-font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid var(--arun-gold);
            transition: all 0.2s ease;
        }

        .btn-arun-primary:hover {
            background: var(--arun-burgundy-dark);
            transform: translateY(-2px);
            color: #ffffff;
        }

        .btn-arun-sage {
            background: var(--arun-sage);
            border-color: var(--arun-sage-light);
        }

        .btn-arun-sage:hover {
            background: #4a5955;
        }

        /* Countdown Grid */
        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            max-width: 380px;
            margin: 22px auto;
        }

        .countdown-box {
            background: #ffffff;
            border: 1px solid var(--arun-gold);
            border-radius: 12px;
            padding: 12px 6px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(147, 75, 96, 0.08);
        }

        .countdown-num {
            font-family: var(--arun-font-serif);
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--arun-burgundy);
            line-height: 1;
        }

        .countdown-label {
            font-family: var(--arun-font-sans);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--arun-dark);
            margin-top: 4px;
        }

        /* ── Love Story Chapter Cards ("Our Forever Begins") ────────────── */
        .arun-story-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(224, 175, 52, 0.4);
            border-radius: 18px;
            padding: 24px 20px;
            text-align: center;
            position: relative;
            box-shadow: 0 10px 25px rgba(147, 75, 96, 0.08);
            transition: all 0.3s ease;
        }

        .arun-story-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(147, 75, 96, 0.12);
        }

        .arun-story-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 10px;
            border-bottom: 1px dashed rgba(224, 175, 52, 0.35);
        }

        .arun-story-chapter {
            font-family: var(--arun-font-sans);
            font-size: 0.72rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
            color: var(--arun-burgundy);
            background: rgba(147, 75, 96, 0.09);
            padding: 3px 12px;
            border-radius: 9999px;
            border: 1px solid rgba(147, 75, 96, 0.2);
        }

        .arun-story-date {
            font-family: var(--arun-font-sans);
            font-size: 0.75rem;
            letter-spacing: 1.5px;
            color: var(--arun-gold-dark);
            font-weight: 600;
            text-transform: uppercase;
        }

        .arun-story-title {
            font-family: var(--arun-font-serif);
            font-size: 1.35rem;
            font-weight: 600;
            color: var(--arun-burgundy);
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .arun-story-img-wrap {
            width: 100%;
            height: 180px;
            border-radius: 12px;
            overflow: hidden;
            margin: 12px 0 14px;
            border: 1px solid var(--arun-gold);
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .arun-story-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .arun-story-desc {
            font-family: var(--arun-font-body);
            font-size: 0.92rem;
            font-style: italic;
            line-height: 1.75;
            color: var(--arun-dark);
        }

        .arun-story-connector {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 18px 0;
        }

        .arun-story-line {
            width: 60px;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--arun-gold), transparent);
        }

        .arun-story-node {
            width: 28px;
            height: 28px;
            filter: drop-shadow(0 2px 4px rgba(224, 175, 52, 0.3));
        }

        /* Gift Tab & Cards */
        .gift-box {
            background: #ffffff;
            border: 1px solid rgba(224, 175, 52, 0.4);
            border-radius: 16px;
            padding: 22px 18px;
            margin-bottom: 16px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }

        /* Floating Audio Toggle */
        .audio-ctrl-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--arun-burgundy);
            border: 2px solid var(--arun-gold);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 900;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
            transition: all 0.25s ease;
        }

        @media (min-width: 1024px) {
            .audio-ctrl-btn {
                display: none !important;
            }
        }

        .audio-ctrl-btn.spinning svg,
        .desktop-music-btn.spinning svg {
            animation: spin 5s linear infinite;
        }

        @keyframes spin {
            100% { transform: rotate(360deg); }
        }

        /* Falling Flower Particles */
        .flower-particle {
            position: absolute;
            pointer-events: none;
            z-index: 10;
            width: 22px;
            animation: flowerFall 14s linear infinite;
        }

        /* Toast feedback */
        .copy-toast {
            position: fixed;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%) translateY(30px);
            background: rgba(34, 28, 29, 0.95);
            color: #fff;
            padding: 10px 22px;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-family: var(--arun-font-sans);
            letter-spacing: 0.5px;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
            z-index: 99999;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            border: 1px solid var(--arun-gold);
        }

        .copy-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body class="is-locked">

    {{-- AUDIO PLAYER --}}
    <audio id="bgMusic" loop preload="none">
        <source src="{{ $bgMusic }}" type="audio/mp3">
    </audio>

    {{-- ═════════════════════════════════════════════════════════════════════ --}}
    {{-- COVER GATE (AMPLOP VIRTUAL PEMBUKA)                                   --}}
    {{-- ═════════════════════════════════════════════════════════════════════ --}}
    <div id="coverGate" class="cover-gate-container">
        {{-- Falling flower particles --}}
        <img src="{{ asset('templates/arunika/top-flower-a.png') }}" class="flower-particle" style="left: 10%; animation-delay: 0s;" alt="" aria-hidden="true">
        <img src="{{ asset('templates/arunika/bottom-flower-c.png') }}" class="flower-particle" style="left: 45%; animation-delay: 4s;" alt="" aria-hidden="true">
        <img src="{{ asset('templates/arunika/top-flower-b.png') }}" class="flower-particle" style="left: 80%; animation-delay: 2s;" alt="" aria-hidden="true">

        <div class="cover-card-box">
            {{-- Butterfly decoration --}}
            <img src="{{ asset('templates/arunika/butterfly.webp') }}" class="cover-butterfly" alt="Butterfly">

            {{-- Gunungan wayang --}}
            <img src="{{ asset('templates/arunika/gunungan.webp') }}" class="cover-gunungan" alt="Gunungan">

            <div class="cover-heading">THE WEDDING CELEBRATION OF</div>
            <div class="cover-names" data-live="couple-title">{{ $coupleDisplayNames ?: $invitation->title }}</div>

            <div class="cover-guest-pill">
                <div style="font-family: var(--arun-font-sans); font-size: 0.72rem; letter-spacing: 1.5px; text-transform: uppercase; color: var(--arun-muted); margin-bottom: 4px;">
                    Kepada Yth. Bapak/Ibu/Saudara/i:
                </div>
                <div data-live="guest-name" style="font-family: var(--arun-font-serif); font-size: 1.35rem; font-weight: 700; color: var(--arun-burgundy);">
                    {{ $guestName }}
                </div>
                <div style="font-family: var(--arun-font-body); font-size: 0.78rem; font-style: italic; color: var(--arun-muted); margin-top: 4px;">
                    *Mohon maaf bila ada kesalahan penulisan nama/gelar
                </div>
            </div>

            <button id="btnOpenInvitation" type="button" class="btn-open-gate">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Buka Undangan
            </button>
        </div>
    </div>

    {{-- ═════════════════════════════════════════════════════════════════════ --}}
    {{-- SPLIT LAYOUT SHELL (DESKTOP EDITORIAL & MOBILE FRAME)                 --}}
    {{-- ═════════════════════════════════════════════════════════════════════ --}}
    <div class="desktop-split-layout">

        {{-- ── 1. KOLOM KIRI (EDITORIAL DESKTOP SHOWCASE) ─────────────────── --}}
        <aside class="desktop-left-side">
            <div>
                <div class="desktop-left-heading">THE WEDDING OF</div>
                <h1 class="desktop-left-names" data-live="couple-title">{{ $coupleDisplayNames ?: $invitation->title }}</h1>
                @if($quoteContentText !== '')
                <p class="desktop-left-desc" data-live="quote-text">
                    "{{ $quoteContentText }}"
                </p>
                @endif
                @if($quoteRefText !== '')
                <div class="desktop-left-ref" data-live="quote-ref">
                    ({{ trim($quoteRefText, '()') }})
                </div>
                @endif
            </div>

            <div class="desktop-left-bottom-bar">
                <button type="button" class="desktop-music-btn" id="btnDesktopMusic" title="Putar Musik" aria-label="Putar musik latar" aria-pressed="true">
                    <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                    </svg>
                </button>

                <button type="button" class="desktop-kreasi-pill" id="btnOpenStudioKreasi" aria-label="Buka Studio Kreasi Simulasi Desain">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <span>Studio Kreasi</span>
                </button>
            </div>
        </aside>

        {{-- ── 2. KOLOM KANAN (INVITATION MOBILE FRAME) ────────────────────── --}}
        <main class="invitation-frame-wrap">
            <div class="invitation-mobile-frame">

                {{-- ── 0. CINEMATIC WELCOMING MOTION VIDEO ───────────────── --}}
                <section id="welcomingMotion" class="arun-motion-section">
                    <div class="arun-motion-wrapper">
                        <video id="introVideo"
                               poster="{{ asset('templates/arunika/pattern-2.jpg') }}"
                               playsinline
                               muted
                               loop
                               preload="metadata"
                               class="arun-motion-video">
                            <source src="{{ asset('templates/arunika/motion.mp4') }}" type="video/mp4">
                        </video>

                        {{-- Gradient Overlay --}}
                        <div class="arun-motion-overlay"></div>

                        {{-- Scroll Down Cue (Tap anytime or auto-scrolls in 6s) --}}
                        <div class="arun-motion-content">
                            <button type="button" class="arun-motion-cue" onclick="window.autoScrollToGuest()" aria-label="Gulir ke bawah menuju sambutan tamu">
                                <div class="arun-cue-circle">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                                <span class="arun-cue-text">Gulir ke Bawah</span>
                            </button>
                        </div>
                    </div>
                </section>

                {{-- ── STICKY BOTANICAL HEADER (PERSISTENT FROM SECTION 1 ONWARDS) ── --}}
                <div class="arun-sticky-header" aria-hidden="true">
                    <div class="arun-sticky-inner">
                        <img src="{{ asset('templates/arunika/top-flower-a.png') }}" class="arun-sticky-flower-left animation__flower" alt="">
                        <img src="{{ asset('templates/arunika/top-divider.png') }}" class="arun-sticky-divider" alt="">
                        <img src="{{ asset('templates/arunika/top-flower-b.png') }}" class="arun-sticky-flower-right animation__flower-invert" alt="">
                    </div>
                </div>

                {{-- ── SECTION 1: SAMBUTAN TAMU & AYAT SUCI (#guestSection) ── --}}
                <section id="guestSection" class="arun-section" style="padding: 40px 24px 0px;">
                    {{-- 1. Dear / Guest Name --}}
                    <div class="guest-honor-salutation">
                        Dear Mr./Mrs./Ms.
                        <span style="display: none;">Kepada Yth. Bapak/Ibu/Saudara/i:</span>
                    </div>
                    <div class="guest-honor-name" data-live="guest-name">
                        {{ $guestName }}
                    </div>

                    {{-- 2. The Wedding Of --}}
                    <div class="arun-the-wedding-of">
                        the wedding of
                    </div>

                    {{-- 3. Big Couple Name (Noto Serif Display Italic) --}}
                    <h1 class="arun-couple-main-title" data-live="couple-title">
                        {{ $coupleDisplayNames ?: $invitation->title }}
                    </h1>

                    {{-- 4. Welcoming Announcement Text --}}
                    <p class="arun-welcoming-text">
                        By the grace of Allah SWT and the blessings of our family, we cordially request the honor of your present at our wedding.
                    </p>

                    {{-- 5. Iconic Arched Ayat Frame with Gold Monogram & Butterfly --}}
                    @if($invitation->isSectionVisible('quote') && ($quoteContentText !== '' || $quoteRefText !== ''))
                    <div class="arun-ayat-frame-box">
                        {{-- Gold Calligraphy Monogram Logo --}}
                        <img src="{{ asset('templates/arunika/logo.png') }}" class="arun-ayat-logo" alt="Logo">

                        {{-- Butterfly Decoration --}}
                        <img src="{{ asset('templates/arunika/butterfly.webp') }}" class="arun-ayat-butterfly animation__butterfly" alt="Butterfly">

                        {{-- Inside Arched Frame Text --}}
                        <div class="arun-ayat-inner-text">
                            @if($quoteContentText !== '')
                            <p class="arun-ayat-quote" data-live="quote-text">
                                {{ $quoteContentText }}
                            </p>
                            @endif
                            @if($quoteRefText !== '')
                            <div class="arun-ayat-ref" data-live="quote-ref">
                                ({{ trim($quoteRefText, '()') }})
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif

                    {{-- 6. Layered Lush Flower Bed at the Bottom of Section 1 --}}
                    <div class="arun-bottom-flower-bed">
                        <img src="{{ asset('templates/arunika/bottom-flower-a.webp') }}" class="animation__flower b-flower-1" alt="">
                        <img src="{{ asset('templates/arunika/bottom-flower-b.png') }}" class="animation__flower b-flower-2" alt="">
                        <img src="{{ asset('templates/arunika/bottom-flower-c.png') }}" class="animation__flower b-flower-3" alt="">
                        <img src="{{ asset('templates/arunika/bottom-flower-d.png') }}" class="animation__flower b-flower-4" alt="">
                        <img src="{{ asset('templates/arunika/bottom-flower-e.png') }}" class="animation__flower b-flower-5" alt="">
                        <img src="{{ asset('templates/arunika/bottom-flower-g.webp') }}" class="animation__flower b-flower-6" alt="">
                        <img src="{{ asset('templates/arunika/bottom-flower-f.png') }}" class="animation__flower b-flower-7" alt="">
                    </div>
                </section>

                {{-- ── WEDDING BANNER IMAGE (EXACT INVITATO) ───────────────── --}}
                <div style="width: 100%; position: relative; margin-top: 10px; margin-bottom: 24px;">
                    <img src="{{ asset('templates/arunika/bg-wedding.jpg') }}" style="width: 100%; display: block;" alt="The Wedding of Kaesang & Erina" loading="lazy" decoding="async">
                </div>

                {{-- ── SECTION 2: KEDUA MEMPELAI (THE LOVING COUPLE) ───────── --}}
                @if($invitation->isSectionVisible('couple') && ($groomCall !== '' || $groomFull !== '' || $brideCall !== '' || $brideFull !== '' || $isDemoMode))
                <section class="arun-section" style="padding-top: 10px;">
                    <div style="font-family: var(--arun-font-serif); font-size: 1.25rem; font-style: italic; color: var(--arun-muted); margin-bottom: 24px;">
                        the loving couple
                    </div>
                    <h2 class="arun-section-subtitle">Groom & Bride</h2>
                    <img src="{{ asset('templates/arunika/top-divider.png') }}" class="arun-divider" alt="Divider">

                    {{-- Groom --}}
                    @if($groomCall !== '' || $groomFull !== '' || $groomPhoto !== '' || $isDemoMode)
                    <div class="couple-card">
                        @if($groomPhoto !== '')
                        <div class="couple-avatar-wrap">
                            <img src="{{ asset('templates/arunika/couple-frame.webp') }}" class="couple-avatar-frame" alt="Frame" loading="lazy" decoding="async">
                            <img src="{{ $groomPhoto }}" class="couple-avatar-img" alt="{{ $groomCall ?: 'Mempelai Pria' }}" loading="lazy" decoding="async" data-live="groom-photo">
                            <img src="{{ asset('templates/arunika/hibiscus.webp') }}" class="couple-flower-accent" alt="Hibiscus" loading="lazy" decoding="async">
                        </div>
                        @endif
                        @if($groomFull !== '')<h3 class="couple-name" data-live="groom-full">{{ $groomFull }}</h3>@endif
                        @if($groomCall !== '')<div class="couple-callname" data-live="groom-call">{{ $groomCall }}</div>@endif
                        @if($groomOrder !== '' || $groomParentsText !== '')
                        <p style="font-size: 0.88rem; color: var(--arun-muted); margin-bottom: 12px;">
                            @if($groomOrder !== ''){{ $groomOrder }}<br>@endif
                            @if($groomParentsText !== '')
                            <span data-live="groom-parents" style="font-weight: 600; color: var(--arun-dark);">
                                {{ $groomParentsText }}
                            </span>
                            @endif
                        </p>
                        @endif
                        @if($groomIg !== '')
                            <a href="https://instagram.com/{{ ltrim($groomIg, '@') }}" target="_blank" class="btn-arun-primary" style="padding: 10px 22px; font-size: 0.78rem; min-height: 44px; display: inline-flex; align-items: center; justify-content: center;">
                                Instagram: {{ '@' . ltrim($groomIg, '@') }}
                            </a>
                        @endif
                    </div>
                    @endif

                    {{-- Rotating Flower Accent between Groom & Bride --}}
                    @if(($groomCall !== '' || $groomFull !== '' || $isDemoMode) && ($brideCall !== '' || $brideFull !== '' || $isDemoMode))
                    <div style="position: relative; margin: 32px auto; text-align: center;">
                        <img src="{{ asset('templates/arunika/couple-flower.webp') }}" class="animation-rotate-flower" style="width: 52px; height: 52px; margin: 0 auto; display: block;" alt="Flower">
                    </div>
                    @endif

                    {{-- Bride --}}
                    @if($brideCall !== '' || $brideFull !== '' || $bridePhoto !== '' || $isDemoMode)
                    <div class="couple-card">
                        @if($bridePhoto !== '')
                        <div class="couple-avatar-wrap">
                            <img src="{{ asset('templates/arunika/couple-frame.webp') }}" class="couple-avatar-frame" alt="Frame" loading="lazy" decoding="async">
                            <img src="{{ $bridePhoto }}" class="couple-avatar-img" alt="{{ $brideCall ?: 'Mempelai Wanita' }}" loading="lazy" decoding="async" data-live="bride-photo">
                            <img src="{{ asset('templates/arunika/hibiscus.webp') }}" class="couple-flower-accent" alt="Hibiscus" loading="lazy" decoding="async">
                        </div>
                        @endif
                        @if($brideFull !== '')<h3 class="couple-name" data-live="bride-full">{{ $brideFull }}</h3>@endif
                        @if($brideCall !== '')<div class="couple-callname" data-live="bride-call">{{ $brideCall }}</div>@endif
                        @if($brideOrder !== '' || $brideParentsText !== '')
                        <p style="font-size: 0.88rem; color: var(--arun-muted); margin-bottom: 12px;">
                            @if($brideOrder !== ''){{ $brideOrder }}<br>@endif
                            @if($brideParentsText !== '')
                            <span data-live="bride-parents" style="font-weight: 600; color: var(--arun-dark);">
                                {{ $brideParentsText }}
                            </span>
                            @endif
                        </p>
                        @endif
                        @if($brideIg !== '')
                            <a href="https://instagram.com/{{ ltrim($brideIg, '@') }}" target="_blank" class="btn-arun-primary" style="padding: 10px 22px; font-size: 0.78rem; min-height: 44px; display: inline-flex; align-items: center; justify-content: center;">
                                Instagram: {{ '@' . ltrim($brideIg, '@') }}
                            </a>
                        @endif
                    </div>
                    @endif
                </section>
                @endif

                {{-- ── SECTION 4: RANGKAIAN ACARA & COUNTDOWN ───────────────── --}}
                @if($events->isNotEmpty() || $isDemoMode)
                <section class="arun-section" style="background: rgba(255, 255, 255, 0.45);">
                    <h2 class="arun-section-title">Hari Bahagia</h2>
                    <div class="arun-section-subtitle">Wedding Events</div>
                    <img src="{{ asset('templates/arunika/top-divider.png') }}" class="arun-divider" alt="Divider">

                    {{-- Countdown Timer --}}
                    <div class="countdown-grid">
                        <div class="countdown-box">
                            <div id="cdDays" class="countdown-num">00</div>
                            <div class="countdown-label">Hari</div>
                        </div>
                        <div class="countdown-box">
                            <div id="cdHours" class="countdown-num">00</div>
                            <div class="countdown-label">Jam</div>
                        </div>
                        <div class="countdown-box">
                            <div id="cdMinutes" class="countdown-num">00</div>
                            <div class="countdown-label">Menit</div>
                        </div>
                        <div class="countdown-box">
                            <div id="cdSeconds" class="countdown-num">00</div>
                            <div class="countdown-label">Detik</div>
                        </div>
                    </div>

                    <a href="{{ $gcalLink }}" target="_blank" class="btn-arun-primary btn-arun-sage" style="margin-bottom: 28px;">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20a2 2 0 002 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10z"/></svg>
                        Simpan ke Google Calendar
                    </a>

                    {{-- Event Cards Loop --}}
                    @foreach($events as $event)
                        <div class="event-card">
                            <div style="font-family: var(--arun-font-serif); font-size: 1.45rem; font-weight: 700; color: var(--arun-burgundy); margin-bottom: 6px;">
                                {{ $event->title }}
                            </div>
                            <div style="font-family: var(--arun-font-sans); font-size: 0.85rem; letter-spacing: 2px; color: var(--arun-gold-dark); text-transform: uppercase; margin-bottom: 14px;">
                                {{ $event->event_date->isoFormat('dddd, D MMMM Y') }}
                            </div>
                            <div style="font-size: 0.95rem; color: var(--arun-dark); font-weight: 600; margin-bottom: 4px;">
                                Pukul {{ substr($event->start_time, 0, 5) }} - {{ $event->end_time ? substr($event->end_time, 0, 5) : 'Selesai' }} WIB
                            </div>
                            <div style="font-size: 0.9rem; color: var(--arun-muted); margin-bottom: 14px; line-height: 1.6;">
                                <strong style="color: var(--arun-dark);">{{ $event->location_name }}</strong><br>
                                {{ $event->location_address }}
                            </div>
                            @if($event->google_maps_url)
                                <a href="{{ $event->google_maps_url }}" target="_blank" class="btn-arun-primary" style="font-size: 0.78rem;">
                                    <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                                    Buka Google Maps
                                </a>
                            @endif
                        </div>
                    @endforeach
                </section>
                @endif

                {{-- ── SECTION 5: KISAH CINTA ("OUR FOREVER BEGINS") ───────── --}}
                @if(isset($stories) && count($stories) > 0)
                <section class="arun-section" style="padding-top: 10px;">
                    <div style="position: relative; max-width: 400px; margin: 0 auto 24px; text-align: center;">
                        {{-- Fluttering Butterfly Accent --}}
                        <img src="{{ asset('templates/arunika/butterfly.webp') }}" class="animation__butterfly" style="position: absolute; top: -16px; right: 12px; width: 44px; z-index: 3;" alt="Butterfly">

                        <h2 style="font-family: 'NotoSerifDisplay', 'Lora', serif; font-size: 2.15rem; font-style: italic; color: var(--arun-burgundy); margin-bottom: 6px; letter-spacing: 0.5px; font-weight: 400;">
                            our forever begin...
                        </h2>
                        <p style="font-family: var(--arun-font-body); font-size: 0.88rem; font-style: italic; color: var(--arun-muted); max-width: 340px; margin: 0 auto;">
                            Setiap kisah kasih memiliki keindahan tersendiri, dan inilah perjalanan cinta kami menuju ikatan suci:
                        </p>
                        <img src="{{ asset('templates/arunika/top-divider.png') }}" class="arun-divider" style="margin-top: 14px;" alt="Divider">
                    </div>

                    <div style="max-width: 400px; margin: 0 auto;">
                        @foreach($stories as $story)
                            <div class="arun-story-card">
                                <div class="arun-story-header">
                                    <span class="arun-story-chapter">Chapter 0{{ $loop->iteration }}</span>
                                    <span class="arun-story-date">{{ $story->year_date }}</span>
                                </div>
                                <h3 class="arun-story-title">{{ $story->title }}</h3>
                                @if($story->image_url)
                                    <div class="arun-story-img-wrap">
                                        <img src="{{ $story->image_url }}" class="arun-story-img" alt="{{ $story->title }}" loading="lazy" decoding="async">
                                    </div>
                                @endif
                                <p class="arun-story-desc">
                                    "{{ $story->story }}"
                                </p>
                            </div>

                            @if(! $loop->last)
                                <div class="arun-story-connector">
                                    <div class="arun-story-line"></div>
                                    <img src="{{ asset('templates/arunika/couple-flower.webp') }}" class="animation-rotate-flower arun-story-node" alt="">
                                    <div class="arun-story-line"></div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>
                @endif

                {{-- ── SECTION 6: GALERI FOTO ───────────────────────────────── --}}
                @php
                    $arunImageGalleries = isset($galleries)
                        ? $galleries->filter(fn ($g) => in_array($g->media_type, ['image', 'photo']) || empty($g->media_type))->values()
                        : collect();
                @endphp
                @if($invitation->isSectionVisible('gallery') && ($arunImageGalleries->isNotEmpty() || $isDemoMode))
                <section class="arun-section" style="background: rgba(255, 255, 255, 0.45);">
                    <h2 class="arun-section-title">Galeri Bahagia</h2>
                    <div class="arun-section-subtitle">Moments of Joy</div>
                    <img src="{{ asset('templates/arunika/top-divider.png') }}" class="arun-divider" alt="Divider">

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; max-width: 400px; margin: 0 auto;">
                        @if($arunImageGalleries->isNotEmpty())
                            @foreach($arunImageGalleries as $idx => $g)
                                @php
                                    $rawUrl = $g->photo_url ?: ($g->media_url ?: '');
                                    $gUrl = $rawUrl !== ''
                                        ? ((str_starts_with($rawUrl, 'http://') || str_starts_with($rawUrl, 'https://') || str_starts_with($rawUrl, '/'))
                                            ? $rawUrl
                                            : '/storage/' . ltrim($rawUrl, '/'))
                                        : asset('templates/arunika/gallery-' . (($idx % 4) + 1) . '.jpg');
                                @endphp
                                <img src="{{ $gUrl }}" class="gallery-thumb" style="width: 100%; height: 190px; object-fit: cover; border-radius: 12px; border: 1.5px solid var(--arun-gold); cursor: pointer;" alt="{{ $g->caption ?? 'Galeri ' . ($idx + 1) }}" loading="lazy" decoding="async">
                            @endforeach
                        @elseif($isDemoMode)
                            <img src="{{ asset('templates/arunika/gallery-1.jpg') }}" class="gallery-thumb" style="width: 100%; height: 190px; object-fit: cover; border-radius: 12px; border: 1.5px solid var(--arun-gold); cursor: pointer;" alt="Momen Prewedding Kaesang & Erina 1" loading="lazy" decoding="async">
                            <img src="{{ asset('templates/arunika/gallery-2.jpg') }}" class="gallery-thumb" style="width: 100%; height: 190px; object-fit: cover; border-radius: 12px; border: 1.5px solid var(--arun-gold); cursor: pointer;" alt="Momen Prewedding Kaesang & Erina 2" loading="lazy" decoding="async">
                            <img src="{{ asset('templates/arunika/gallery-3.jpg') }}" class="gallery-thumb" style="width: 100%; height: 190px; object-fit: cover; border-radius: 12px; border: 1.5px solid var(--arun-gold); cursor: pointer;" alt="Momen Prewedding Kaesang & Erina 3" loading="lazy" decoding="async">
                            <img src="{{ asset('templates/arunika/gallery-4.jpg') }}" class="gallery-thumb" style="width: 100%; height: 190px; object-fit: cover; border-radius: 12px; border: 1.5px solid var(--arun-gold); cursor: pointer;" alt="Momen Prewedding Kaesang & Erina 4" loading="lazy" decoding="async">
                        @endif
                    </div>
                </section>
                @endif

                {{-- ── SECTION 6B: WEDDING PHOTOBOOTH (Toggleable) ─────────── --}}
                <x-wedding-photobooth theme="arunika" :invitation="$invitation" :couple="$couple" :events="$events" />

                {{-- ── SECTION 7: TANDA KASIH DIGITAL ───────────────────────── --}}
                @if($invitation->isSectionVisible('gift') && ((isset($gifts) && count($gifts) > 0) || $isDemoMode))
                <section class="arun-section">
                    <h2 class="arun-section-title">Tanda Kasih</h2>
                    <div class="arun-section-subtitle">Wedding Gift</div>
                    <img src="{{ asset('templates/arunika/top-divider.png') }}" class="arun-divider" alt="Divider">

                    <p style="font-size: 0.88rem; color: var(--arun-muted); max-width: 360px; margin: 0 auto 20px; line-height: 1.7;">
                        Doa restu Anda merupakan karunia terindah bagi kami. Namun jika Anda bermaksud memberikan tanda kasih, dapat melalui rekening berikut:
                    </p>

                    {{-- Bank Transfer Cards --}}
                    @if(isset($gifts) && count($gifts) > 0)
                        @foreach($gifts as $gift)
                            <div class="gift-box">
                                <div style="font-family: var(--arun-font-sans); font-size: 0.8rem; letter-spacing: 2px; color: var(--arun-gold-dark); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">
                                    {{ $gift->provider_name }}
                                </div>
                                <div style="font-family: var(--arun-font-serif); font-size: 1.4rem; font-weight: 700; color: var(--arun-burgundy); letter-spacing: 1px; margin-bottom: 4px;">
                                    {{ $gift->account_number }}
                                </div>
                                <div style="font-size: 0.85rem; color: var(--arun-muted); margin-bottom: 14px;">
                                    a.n. {{ $gift->account_holder }}
                                </div>
                                <button type="button" class="btn-arun-primary btn-copy" data-copy="{{ $gift->account_number }}" aria-label="Salin nomor rekening {{ $gift->provider_name }} a.n. {{ $gift->account_holder }}" style="font-size: 0.8rem; padding: 10px 22px; min-height: 44px; display: inline-flex; align-items: center; justify-content: center;">
                                    Salin Nomor Rekening
                                </button>
                            </div>
                        @endforeach
                    @elseif($isDemoMode)
                        {{-- Default Demo Gifts --}}
                        <div class="gift-box">
                            <div style="font-family: var(--arun-font-sans); font-size: 0.8rem; letter-spacing: 2px; color: var(--arun-gold-dark); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">
                                BANK BCA
                            </div>
                            <div style="font-family: var(--arun-font-serif); font-size: 1.4rem; font-weight: 700; color: var(--arun-burgundy); letter-spacing: 1px; margin-bottom: 4px;">
                                124-567-999
                            </div>
                            <div style="font-size: 0.85rem; color: var(--arun-muted); margin-bottom: 14px;">
                                a.n. Kaesang Pangarep
                            </div>
                            <button type="button" class="btn-arun-primary btn-copy" data-copy="124567999" aria-label="Salin nomor rekening Bank BCA a.n. Kaesang Pangarep" style="font-size: 0.8rem; padding: 10px 22px; min-height: 44px; display: inline-flex; align-items: center; justify-content: center;">
                                Salin Nomor Rekening
                            </button>
                        </div>
                        <div class="gift-box">
                            <div style="font-family: var(--arun-font-sans); font-size: 0.8rem; letter-spacing: 2px; color: var(--arun-gold-dark); text-transform: uppercase; font-weight: 700; margin-bottom: 4px;">
                                BANK MANDIRI
                            </div>
                            <div style="font-family: var(--arun-font-serif); font-size: 1.4rem; font-weight: 700; color: var(--arun-burgundy); letter-spacing: 1px; margin-bottom: 4px;">
                                137-00-1234567-8
                            </div>
                            <div style="font-size: 0.85rem; color: var(--arun-muted); margin-bottom: 14px;">
                                a.n. Erina Sofia Gudono
                            </div>
                            <button type="button" class="btn-arun-primary btn-copy" data-copy="1370012345678" aria-label="Salin nomor rekening Bank Mandiri a.n. Erina Sofia Gudono" style="font-size: 0.8rem; padding: 10px 22px; min-height: 44px; display: inline-flex; align-items: center; justify-content: center;">
                                Salin Nomor Rekening
                            </button>
                        </div>
                    @endif
                </section>
                @endif

                {{-- ── SECTION 8: RSVP & WISHES WALL ────────────────────────── --}}
                <section class="arun-section" style="background: rgba(255, 255, 255, 0.45);">
                    <h2 class="arun-section-title">Konfirmasi & Doa</h2>
                    <div class="arun-section-subtitle">RSVP & Best Wishes</div>
                    <img src="{{ asset('templates/arunika/top-divider.png') }}" class="arun-divider" alt="Divider">

                    {{-- Form RSVP --}}
                    <div style="background: #fff; border: 1px solid var(--arun-gold); border-radius: 16px; padding: 24px 20px; max-width: 390px; margin: 0 auto 28px; text-align: left; box-shadow: 0 6px 20px rgba(0,0,0,0.06);">
                        <form id="rsvpForm" method="POST" action="{{ $rsvpRoute }}">
                            @csrf
                            <input type="hidden" name="invitation_slug" value="{{ $invitation->slug ?? 'arunika' }}">

                            <div style="margin-bottom: 14px;">
                                <label for="rsvp_name" style="display: block; font-family: var(--arun-font-sans); font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--arun-dark); font-weight: 600; margin-bottom: 6px;">
                                    Nama Lengkap
                                </label>
                                <input id="rsvp_name" type="text" name="name" value="{{ $guestName !== 'Tamu Kehormatan' ? $guestName : '' }}" required placeholder="Tuliskan nama Anda" style="width: 100%; padding: 10px 14px; border: 1px solid #d8cbba; border-radius: 8px; font-family: var(--arun-font-body); font-size: 0.9rem; background: var(--arun-cream);">
                            </div>

                            <div style="margin-bottom: 14px;">
                                <label for="rsvp_attendance" style="display: block; font-family: var(--arun-font-sans); font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--arun-dark); font-weight: 600; margin-bottom: 6px;">
                                    Konfirmasi Kehadiran
                                </label>
                                <select id="rsvp_attendance" name="attendance" required style="width: 100%; padding: 10px 14px; border: 1px solid #d8cbba; border-radius: 8px; font-family: var(--arun-font-body); font-size: 0.9rem; background: var(--arun-cream);">
                                    <option value="attending">Hadir</option>
                                    <option value="not_attending">Tidak Dapat Hadir</option>
                                    <option value="tentative">Masih Ragu</option>
                                </select>
                            </div>

                            <div style="margin-bottom: 18px;">
                                <label for="rsvp_pax" style="display: block; font-family: var(--arun-font-sans); font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--arun-dark); font-weight: 600; margin-bottom: 6px;">
                                    Jumlah Tamu
                                </label>
                                <select id="rsvp_pax" name="pax" style="width: 100%; padding: 10px 14px; border: 1px solid #d8cbba; border-radius: 8px; font-family: var(--arun-font-body); font-size: 0.9rem; background: var(--arun-cream);">
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-arun-primary" style="width: 100%; min-height: 44px;">
                                Kirim Konfirmasi RSVP
                            </button>
                        </form>
                    </div>

                    {{-- Form Doa & Ucapan --}}
                    <div style="background: #fff; border: 1px solid var(--arun-gold); border-radius: 16px; padding: 24px 20px; max-width: 390px; margin: 0 auto; text-align: left; box-shadow: 0 6px 20px rgba(0,0,0,0.06);">
                        <form id="wishForm" method="POST" action="{{ $wishRoute }}">
                            @csrf
                            <input type="hidden" name="invitation_slug" value="{{ $invitation->slug ?? 'arunika' }}">

                            <div style="margin-bottom: 14px;">
                                <label for="wish_name" style="display: block; font-family: var(--arun-font-sans); font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--arun-dark); font-weight: 600; margin-bottom: 6px;">
                                    Nama Anda
                                </label>
                                <input id="wish_name" type="text" name="name" value="{{ $guestName !== 'Tamu Kehormatan' ? $guestName : '' }}" required placeholder="Nama pengirim doa" style="width: 100%; padding: 10px 14px; border: 1px solid #d8cbba; border-radius: 8px; font-family: var(--arun-font-body); font-size: 0.9rem; background: var(--arun-cream);">
                            </div>

                            <div style="margin-bottom: 16px;">
                                <label for="wish_message" style="display: block; font-family: var(--arun-font-sans); font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--arun-dark); font-weight: 600; margin-bottom: 6px;">
                                    Doa & Ucapan
                                </label>
                                <textarea id="wish_message" name="message" rows="3" required placeholder="Tuliskan doa restu untuk kedua mempelai..." style="width: 100%; padding: 10px 14px; border: 1px solid #d8cbba; border-radius: 8px; font-family: var(--arun-font-body); font-size: 0.9rem; background: var(--arun-cream);"></textarea>
                            </div>

                            <button type="submit" class="btn-arun-primary" style="width: 100%; min-height: 44px;">
                                Kirim Doa Restu
                            </button>
                        </form>

                        {{-- Dinding Ucapan --}}
                        <div id="wishesContainer" style="margin-top: 24px; max-height: 350px; overflow-y: auto; padding-right: 4px;">
                            @if(isset($wishes) && count($wishes) > 0)
                                @foreach($wishes as $wish)
                                    <div style="border-bottom: 1px solid #efe5d8; padding: 10px 0;">
                                        <div style="display: flex; align-items: center; justify-content: space-between;">
                                            <strong style="color: var(--arun-burgundy); font-size: 0.9rem;">{{ $wish->sender_name ?? $wish->name }}</strong>
                                            <small style="color: var(--arun-muted); font-size: 0.72rem;">{{ $wish->created_at?->diffForHumans() ?? 'Baru saja' }}</small>
                                        </div>
                                        <p style="font-size: 0.85rem; color: var(--arun-dark); margin-top: 4px; line-height: 1.5;">
                                            {{ $wish->message }}
                                        </p>
                                    </div>
                                @endforeach
                            @elseif($isDemoMode)
                                <div style="border-bottom: 1px solid #efe5d8; padding: 10px 0;">
                                    <div style="display: flex; align-items: center; justify-content: space-between;">
                                        <strong style="color: var(--arun-burgundy); font-size: 0.9rem;">Keluarga Besar</strong>
                                        <small style="color: var(--arun-muted); font-size: 0.72rem;">Baru saja</small>
                                    </div>
                                    <p style="font-size: 0.85rem; color: var(--arun-dark); margin-top: 4px; line-height: 1.5;">
                                        Semoga menjadi keluarga yang sakinah, mawaddah, warahmah. Bahagia selalu Kaesang & Erina!
                                    </p>
                                </div>
                            @else
                                <div style="padding: 12px 0; text-align: center; color: var(--arun-muted); font-size: 0.85rem;">
                                    Belum ada ucapan doa restu.
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                {{-- ── SECTION 9: PENUTUP & FOOTER ─────────────────────────── --}}
                <footer class="arun-section" style="padding-bottom: 60px;">
                    <img src="{{ asset('templates/arunika/car.png') }}" style="width: 120px; margin: 0 auto 16px; display: block;" alt="Mobil Pengantin" loading="lazy" decoding="async">
                    <h2 class="arun-section-subtitle">Matur Nuwun</h2>
                    <p style="font-size: 0.9rem; line-height: 1.8; color: var(--arun-muted); max-width: 360px; margin: 0 auto 18px;">
                        Merupakan suatu kehormatan dan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.<br><br>
                        Kami yang berbahagia,<br>
                        <strong style="color: var(--arun-burgundy); font-family: var(--arun-font-serif); font-size: 1.35rem;" data-live="couple-title-reverse">
                            {{ $coupleDisplayNamesReverse ?: $invitation->title }}
                        </strong><br>
                        Beserta Keluarga Besar
                    </p>

                    <img src="{{ asset('templates/arunika/footer-frame.webp') }}" style="max-width: 220px; margin: 16px auto;" alt="Bingkai Ornamen Penutup" loading="lazy" decoding="async">

                    <div style="font-family: var(--arun-font-sans); font-size: 0.75rem; letter-spacing: 1.5px; text-transform: uppercase; color: var(--arun-muted); margin-top: 24px;">
                        Invitation by Ragnala &bull; Arunika Edition
                    </div>
                </footer>

            </div>
        </main>
    </div>

    {{-- FLOATING MUSIC TOGGLE BUTTON --}}
    <button id="btnAudioToggle" type="button" class="audio-ctrl-btn spinning" title="Putar / Hentikan Melodi" aria-label="Putar atau hentikan melodi latar" aria-pressed="true">
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
        </svg>
    </button>

    {{-- FLOATING STUDIO KREASI BUTTON (MOBILE ONLY) --}}
    <button id="btnMobileStudioKreasi" type="button" class="mobile-kreasi-pill" title="Studio Kreasi" aria-label="Buka Studio Kreasi Simulasi Undangan">
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        <span>Studio Kreasi</span>
    </button>

    {{-- ═════════════════════════════════════════════════════════════════════ --}}
    {{-- STUDIO KREASI (LIVE PLAYGROUND CUSTOMIZER / CLIENT-SIDE SANDBOX)       --}}
    {{-- ═════════════════════════════════════════════════════════════════════ --}}
    <div id="kreasiBackdrop" class="studio-kreasi-backdrop" aria-hidden="true"></div>

    <aside id="kreasiPanel" class="studio-kreasi-panel" aria-label="Studio Kreasi Simulasi Undangan" role="dialog" aria-modal="true" aria-hidden="true">
        {{-- Header --}}
        <div class="kreasi-header">
            <div>
                <span class="kreasi-badge">Simulasi Interaktif</span>
                <h2 class="kreasi-title">Studio Kreasi</h2>
                <p class="kreasi-desc">Coba kustomisasi nama, teks & foto pengantin secara langsung di browser tanpa menyimpan ke database.</p>
            </div>
            <button type="button" id="btnCloseKreasi" class="kreasi-close-btn" aria-label="Tutup Studio Kreasi">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Navigation Tabs --}}
        <div class="kreasi-tabs" role="tablist">
            <button type="button" class="kreasi-tab-btn active" data-tab="tabMempelai" role="tab" aria-selected="true">Mempelai</button>
            <button type="button" class="kreasi-tab-btn" data-tab="tabFoto" role="tab" aria-selected="false">Foto</button>
            <button type="button" class="kreasi-tab-btn" data-tab="tabTamu" role="tab" aria-selected="false">Tamu & Kutipan</button>
        </div>

        {{-- Tab Content (Scrollable) --}}
        <div class="kreasi-body">
            {{-- TAB 1: MEMPELAI --}}
            <div id="tabMempelai" class="kreasi-tab-content active" role="tabpanel">
                <div class="kreasi-group-title">Mempelai Pria (Groom)</div>
                <div class="kreasi-field">
                    <label for="skGroomCall" class="kreasi-label">Nama Panggilan Pria</label>
                    <input type="text" id="skGroomCall" class="kreasi-input" placeholder="Contoh: Kaesang" value="{{ $groomCall }}">
                </div>
                <div class="kreasi-field">
                    <label for="skGroomFull" class="kreasi-label">Nama Lengkap & Gelar Pria</label>
                    <input type="text" id="skGroomFull" class="kreasi-input" placeholder="Contoh: Kaesang Pangarep, B.Sc." value="{{ $groomFull }}">
                </div>
                <div class="kreasi-field">
                    <label for="skGroomParents" class="kreasi-label">Nama Orang Tua Pria</label>
                    <input type="text" id="skGroomParents" class="kreasi-input" placeholder="Ayah & Ibu Pria" value="{{ $groomParentsText }}">
                </div>

                <div class="kreasi-group-title" style="margin-top: 24px;">Mempelai Wanita (Bride)</div>
                <div class="kreasi-field">
                    <label for="skBrideCall" class="kreasi-label">Nama Panggilan Wanita</label>
                    <input type="text" id="skBrideCall" class="kreasi-input" placeholder="Contoh: Erina" value="{{ $brideCall }}">
                </div>
                <div class="kreasi-field">
                    <label for="skBrideFull" class="kreasi-label">Nama Lengkap & Gelar Wanita</label>
                    <input type="text" id="skBrideFull" class="kreasi-input" placeholder="Contoh: Erina Sofia Gudono, B.A., M.P.A." value="{{ $brideFull }}">
                </div>
                <div class="kreasi-field">
                    <label for="skBrideParents" class="kreasi-label">Nama Orang Tua Wanita</label>
                    <input type="text" id="skBrideParents" class="kreasi-input" placeholder="Ayah & Ibu Wanita" value="{{ $brideParentsText }}">
                </div>
            </div>

            {{-- TAB 2: FOTO & MEDIA --}}
            <div id="tabFoto" class="kreasi-tab-content" role="tabpanel" style="display: none;">
                <div class="kreasi-field">
                    <label for="skGroomPhoto" class="kreasi-label">Ganti Foto Mempelai Pria</label>
                    <div class="kreasi-file-row">
                        <input type="file" id="skGroomPhoto" accept="image/*" class="kreasi-input">
                        <div class="kreasi-file-tip">Unggah foto dari perangkat Anda untuk melihat pratinjau avatar pria secara instan.</div>
                    </div>
                </div>

                <div class="kreasi-field" style="margin-top: 20px;">
                    <label for="skBridePhoto" class="kreasi-label">Ganti Foto Mempelai Wanita</label>
                    <div class="kreasi-file-row">
                        <input type="file" id="skBridePhoto" accept="image/*" class="kreasi-input">
                        <div class="kreasi-file-tip">Unggah foto dari perangkat Anda untuk melihat pratinjau avatar wanita secara instan.</div>
                    </div>
                </div>

                <div class="kreasi-info-card">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Foto diproses langsung di memori browser Anda (tidak diunggah ke server / database).</span>
                </div>
            </div>

            {{-- TAB 3: TAMU & KUTIPAN --}}
            <div id="tabTamu" class="kreasi-tab-content" role="tabpanel" style="display: none;">
                <div class="kreasi-field">
                    <label for="skGuestName" class="kreasi-label">Nama Tamu Kehormatan</label>
                    <input type="text" id="skGuestName" class="kreasi-input" placeholder="Contoh: Bapak Joko & Ibu Iriana" value="{{ $guestName }}">
                    <div class="kreasi-file-tip">Uji bagaimana nama tamu Anda tampil di kartu amplop pembuka dan section kehormatan.</div>
                </div>

                <div class="kreasi-field" style="margin-top: 20px;">
                    <label for="skQuoteText" class="kreasi-label">Kutipan Ayat / Doa</label>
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
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Reset Semula
            </button>
            <button type="button" id="btnApplyKreasi" class="kreasi-btn-apply">
                Tutup & Lihat
            </button>
            <a href="{{ route('register') }}" class="kreasi-btn-order" target="_blank">
                Pakai Template Ini
            </a>
        </div>
    </aside>

    {{-- TOAST FEEDBACK --}}
    <div id="copyToast" class="copy-toast">Nomor rekening berhasil disalin!</div>

    {{-- SCRIPTS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bgMusic = document.getElementById('bgMusic');
            const btnOpen = document.getElementById('btnOpenInvitation');
            const coverGate = document.getElementById('coverGate');
            const videoMotionScreen = document.getElementById('videoMotionScreen');
            const introVideo = document.getElementById('introVideo');
            const btnAudio = document.getElementById('btnAudioToggle');
            const btnDesktopMusic = document.getElementById('btnDesktopMusic');
            const toast = document.getElementById('copyToast');

            let isPlaying = false;
            let autoScrollTimer = null;
            let hasAutoScrolled = false;

            function updateAudioUI(playing) {
                isPlaying = playing;
                if (playing) {
                    if (btnAudio) {
                        btnAudio.classList.add('spinning');
                        btnAudio.setAttribute('aria-pressed', 'true');
                    }
                    if (btnDesktopMusic) {
                        btnDesktopMusic.classList.add('spinning');
                        btnDesktopMusic.setAttribute('aria-pressed', 'true');
                    }
                } else {
                    if (btnAudio) {
                        btnAudio.classList.remove('spinning');
                        btnAudio.setAttribute('aria-pressed', 'false');
                    }
                    if (btnDesktopMusic) {
                        btnDesktopMusic.classList.remove('spinning');
                        btnDesktopMusic.setAttribute('aria-pressed', 'false');
                    }
                }
            }

            function playAudio() {
                if (bgMusic) {
                    bgMusic.play().then(() => {
                        updateAudioUI(true);
                    }).catch(() => {
                        updateAudioUI(false);
                    });
                }
            }

            function toggleAudio() {
                if (!bgMusic) return;
                if (isPlaying) {
                    bgMusic.pause();
                    updateAudioUI(false);
                } else {
                    bgMusic.play().then(() => {
                        updateAudioUI(true);
                    }).catch(() => {
                        updateAudioUI(false);
                    });
                }
            }

            if (btnAudio) btnAudio.addEventListener('click', toggleAudio);
            if (btnDesktopMusic) btnDesktopMusic.addEventListener('click', toggleAudio);

            // ── Auto-scroll to Section 1 (Guest Honor Salutation) ────────────
            window.autoScrollToGuest = function () {
                if (hasAutoScrolled) return;
                hasAutoScrolled = true;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);

                const target = document.getElementById('guestSection');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            };

            // Cancel timer if user manually scrolls or touches before 6s
            window.addEventListener('wheel', function () {
                hasAutoScrolled = true;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);
            }, { passive: true });

            window.addEventListener('touchmove', function () {
                hasAutoScrolled = true;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);
            }, { passive: true });

            // ── Buka Undangan Click ──────────────────────────────────────────
            btnOpen.addEventListener('click', function () {
                // 1. Play background music
                playAudio();

                // 2. Unlock scrolling
                document.body.classList.remove('is-locked');

                // 3. Open cover gate
                coverGate.classList.add('opened');

                // 4. Play welcoming video from start
                if (introVideo) {
                    introVideo.currentTime = 0;
                    introVideo.play().catch(e => console.warn('Video auto-play warning:', e));
                }

                // Ensure initial view is at top of welcoming video
                window.scrollTo({ top: 0, behavior: 'instant' });

                // 5. Play video for 9 seconds (extended +3s), then smooth scroll down to Section 1 (#guestSection)
                hasAutoScrolled = false;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);
                autoScrollTimer = setTimeout(() => {
                    window.autoScrollToGuest();
                }, 9000);
            });

            // Copy to Clipboard
            document.querySelectorAll('.btn-copy').forEach(btn => {
                btn.addEventListener('click', function () {
                    const text = this.getAttribute('data-copy');
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(text).then(() => showToast('Nomor rekening berhasil disalin!'));
                    } else {
                        const input = document.createElement('input');
                        input.value = text;
                        document.body.appendChild(input);
                        input.select();
                        document.execCommand('copy');
                        document.body.removeChild(input);
                        showToast('Nomor rekening berhasil disalin!');
                    }
                });
            });

            function showToast(msg) {
                toast.textContent = msg;
                toast.classList.add('show');
                setTimeout(() => toast.classList.remove('show'), 2500);
            }

            // Countdown Timer
            const targetTime = new Date('{{ $targetDateIso }}').getTime();
            function updateCountdown() {
                const now = new Date().getTime();
                const diff = targetTime - now;

                if (diff > 0) {
                    const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const s = Math.floor((diff % (1000 * 60)) / 1000);

                    document.getElementById('cdDays').textContent = String(d).padStart(2, '0');
                    document.getElementById('cdHours').textContent = String(h).padStart(2, '0');
                    document.getElementById('cdMinutes').textContent = String(m).padStart(2, '0');
                    document.getElementById('cdSeconds').textContent = String(s).padStart(2, '0');
                }
            }
            setInterval(updateCountdown, 1000);
            updateCountdown();

            // RSVP AJAX
            const rsvpForm = document.getElementById('rsvpForm');
            if (rsvpForm) {
                rsvpForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const submitBtn = rsvpForm.querySelector('button[type="submit"]');
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Mengirim...';

                    fetch(rsvpForm.action, {
                        method: 'POST',
                        body: new FormData(rsvpForm),
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        showToast('Terima kasih atas konfirmasi kehadiran Anda!');
                        submitBtn.textContent = 'Konfirmasi Terkirim ✓';
                    })
                    .catch(() => {
                        showToast('Konfirmasi RSVP tersimpan.');
                        submitBtn.textContent = 'Konfirmasi Terkirim ✓';
                    });
                });
            }

            // Wish AJAX
            const wishForm = document.getElementById('wishForm');
            if (wishForm) {
                wishForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const submitBtn = wishForm.querySelector('button[type="submit"]');
                    const msgInput = wishForm.querySelector('textarea[name="message"]');
                    const nameInput = wishForm.querySelector('input[name="name"]');

                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Mengirim...';

                    fetch(wishForm.action, {
                        method: 'POST',
                        body: new FormData(wishForm),
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        showToast('Doa restu Anda berhasil dikirim!');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Kirim Doa Restu';

                        const container = document.getElementById('wishesContainer');
                        const div = document.createElement('div');
                        div.style.cssText = 'border-bottom: 1px solid #efe5d8; padding: 10px 0;';
                        div.innerHTML = `<div style="display: flex; align-items: center; justify-content: space-between;">
                                            <strong style="color: var(--arun-burgundy); font-size: 0.9rem;">${nameInput.value}</strong>
                                            <small style="color: var(--arun-muted); font-size: 0.72rem;">Baru saja</small>
                                         </div>
                                         <p style="font-size: 0.85rem; color: var(--arun-dark); margin-top: 4px; line-height: 1.5;">${msgInput.value}</p>`;
                        container.insertBefore(div, container.firstChild);
                        msgInput.value = '';
                    })
                    .catch(() => {
                        showToast('Doa restu terkirim.');
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Kirim Doa Restu';
                    });
                });
            }

            // ── STUDIO KREASI (LIVE SANDBOX / IN-BROWSER CUSTOMIZER) ─────────
            const btnOpenKreasi = document.getElementById('btnOpenStudioKreasi');
            const btnMobileKreasi = document.getElementById('btnMobileStudioKreasi');
            const btnCloseKreasi = document.getElementById('btnCloseKreasi');
            const btnApplyKreasi = document.getElementById('btnApplyKreasi');
            const btnResetKreasi = document.getElementById('btnResetKreasi');
            const kreasiPanel = document.getElementById('kreasiPanel');
            const kreasiBackdrop = document.getElementById('kreasiBackdrop');

            const defaultState = {
                groomCall: @json($groomCall),
                groomFull: @json($groomFull),
                groomParents: @json($groomParentsText),
                groomPhoto: @json($groomPhoto),
                brideCall: @json($brideCall),
                brideFull: @json($brideFull),
                brideParents: @json($brideParentsText),
                bridePhoto: @json($bridePhoto),
                guestName: @json($guestName),
                quoteText: @json($quoteContentText),
                quoteRef: @json($quoteRefText)
            };

            function openKreasi() {
                if (kreasiPanel) {
                    kreasiPanel.classList.add('is-active');
                    kreasiPanel.setAttribute('aria-hidden', 'false');
                }
                if (kreasiBackdrop) {
                    kreasiBackdrop.classList.add('is-active');
                    kreasiBackdrop.setAttribute('aria-hidden', 'false');
                }
            }

            function closeKreasi() {
                if (kreasiPanel) {
                    kreasiPanel.classList.remove('is-active');
                    kreasiPanel.setAttribute('aria-hidden', 'true');
                }
                if (kreasiBackdrop) {
                    kreasiBackdrop.classList.remove('is-active');
                    kreasiBackdrop.setAttribute('aria-hidden', 'true');
                }
            }

            if (btnOpenKreasi) btnOpenKreasi.addEventListener('click', openKreasi);
            if (btnMobileKreasi) btnMobileKreasi.addEventListener('click', openKreasi);
            if (btnCloseKreasi) btnCloseKreasi.addEventListener('click', closeKreasi);
            if (btnApplyKreasi) btnApplyKreasi.addEventListener('click', closeKreasi);
            if (kreasiBackdrop) kreasiBackdrop.addEventListener('click', closeKreasi);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && kreasiPanel && kreasiPanel.classList.contains('is-active')) {
                    closeKreasi();
                }
            });

            // Tabs inside Studio Kreasi
            document.querySelectorAll('.kreasi-tab-btn').forEach(tabBtn => {
                tabBtn.addEventListener('click', function () {
                    document.querySelectorAll('.kreasi-tab-btn').forEach(b => {
                        b.classList.remove('active');
                        b.setAttribute('aria-selected', 'false');
                    });
                    document.querySelectorAll('.kreasi-tab-content').forEach(c => {
                        c.classList.remove('active');
                        c.style.display = 'none';
                    });
                    this.classList.add('active');
                    this.setAttribute('aria-selected', 'true');
                    const targetTab = document.getElementById(this.getAttribute('data-tab'));
                    if (targetTab) {
                        targetTab.classList.add('active');
                        targetTab.style.display = 'block';
                    }
                });
            });

            function updateCoupleTitles() {
                const bCall = document.getElementById('skBrideCall')?.value.trim() || defaultState.brideCall;
                const gCall = document.getElementById('skGroomCall')?.value.trim() || defaultState.groomCall;

                document.querySelectorAll('[data-live="couple-title"]').forEach(el => {
                    el.textContent = `${bCall} & ${gCall}`;
                });
                document.querySelectorAll('[data-live="couple-title-reverse"]').forEach(el => {
                    el.textContent = `${gCall} & ${bCall}`;
                });
            }

            const inputGroomCall = document.getElementById('skGroomCall');
            if (inputGroomCall) {
                inputGroomCall.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.groomCall;
                    document.querySelectorAll('[data-live="groom-call"]').forEach(el => el.textContent = val);
                    updateCoupleTitles();
                });
            }

            const inputGroomFull = document.getElementById('skGroomFull');
            if (inputGroomFull) {
                inputGroomFull.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.groomFull;
                    document.querySelectorAll('[data-live="groom-full"]').forEach(el => el.textContent = val);
                });
            }

            const inputGroomParents = document.getElementById('skGroomParents');
            if (inputGroomParents) {
                inputGroomParents.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.groomParents;
                    document.querySelectorAll('[data-live="groom-parents"]').forEach(el => el.textContent = val);
                });
            }

            const inputBrideCall = document.getElementById('skBrideCall');
            if (inputBrideCall) {
                inputBrideCall.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.brideCall;
                    document.querySelectorAll('[data-live="bride-call"]').forEach(el => el.textContent = val);
                    updateCoupleTitles();
                });
            }

            const inputBrideFull = document.getElementById('skBrideFull');
            if (inputBrideFull) {
                inputBrideFull.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.brideFull;
                    document.querySelectorAll('[data-live="bride-full"]').forEach(el => el.textContent = val);
                });
            }

            const inputBrideParents = document.getElementById('skBrideParents');
            if (inputBrideParents) {
                inputBrideParents.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.brideParents;
                    document.querySelectorAll('[data-live="bride-parents"]').forEach(el => el.textContent = val);
                });
            }

            // Photos upload (FileReader)
            const inputGroomPhoto = document.getElementById('skGroomPhoto');
            if (inputGroomPhoto) {
                inputGroomPhoto.addEventListener('change', function () {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            document.querySelectorAll('[data-live="groom-photo"]').forEach(img => {
                                img.src = e.target.result;
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            const inputBridePhoto = document.getElementById('skBridePhoto');
            if (inputBridePhoto) {
                inputBridePhoto.addEventListener('change', function () {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            document.querySelectorAll('[data-live="bride-photo"]').forEach(img => {
                                img.src = e.target.result;
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Guest Name
            const inputGuest = document.getElementById('skGuestName');
            if (inputGuest) {
                inputGuest.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.guestName;
                    document.querySelectorAll('[data-live="guest-name"]').forEach(el => el.textContent = val);
                });
            }

            // Quote & Ref
            const inputQuote = document.getElementById('skQuoteText');
            if (inputQuote) {
                inputQuote.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.quoteText;
                    document.querySelectorAll('[data-live="quote-text"]').forEach(el => el.textContent = val);
                });
            }

            const inputRef = document.getElementById('skQuoteRef');
            if (inputRef) {
                inputRef.addEventListener('input', function () {
                    const val = this.value.trim() || defaultState.quoteRef;
                    document.querySelectorAll('[data-live="quote-ref"]').forEach(el => {
                        el.textContent = val.startsWith('(') ? val : `(${val})`;
                    });
                });
            }

            // Reset Handler
            if (btnResetKreasi) {
                btnResetKreasi.addEventListener('click', function () {
                    if (inputGroomCall) inputGroomCall.value = defaultState.groomCall;
                    if (inputGroomFull) inputGroomFull.value = defaultState.groomFull;
                    if (inputGroomParents) inputGroomParents.value = defaultState.groomParents;
                    if (inputBrideCall) inputBrideCall.value = defaultState.brideCall;
                    if (inputBrideFull) inputBrideFull.value = defaultState.brideFull;
                    if (inputBrideParents) inputBrideParents.value = defaultState.brideParents;
                    if (inputGuest) inputGuest.value = defaultState.guestName;
                    if (inputQuote) inputQuote.value = defaultState.quoteText;
                    if (inputRef) inputRef.value = defaultState.quoteRef;
                    if (inputGroomPhoto) inputGroomPhoto.value = '';
                    if (inputBridePhoto) inputBridePhoto.value = '';

                    document.querySelectorAll('[data-live="groom-call"]').forEach(el => el.textContent = defaultState.groomCall);
                    document.querySelectorAll('[data-live="groom-full"]').forEach(el => el.textContent = defaultState.groomFull);
                    document.querySelectorAll('[data-live="groom-parents"]').forEach(el => el.textContent = defaultState.groomParents);
                    document.querySelectorAll('[data-live="bride-call"]').forEach(el => el.textContent = defaultState.brideCall);
                    document.querySelectorAll('[data-live="bride-full"]').forEach(el => el.textContent = defaultState.brideFull);
                    document.querySelectorAll('[data-live="bride-parents"]').forEach(el => el.textContent = defaultState.brideParents);
                    document.querySelectorAll('[data-live="groom-photo"]').forEach(el => el.src = defaultState.groomPhoto);
                    document.querySelectorAll('[data-live="bride-photo"]').forEach(el => el.src = defaultState.bridePhoto);
                    document.querySelectorAll('[data-live="guest-name"]').forEach(el => el.textContent = defaultState.guestName);
                    document.querySelectorAll('[data-live="quote-text"]').forEach(el => el.textContent = defaultState.quoteText);
                    document.querySelectorAll('[data-live="quote-ref"]').forEach(el => el.textContent = `(${defaultState.quoteRef})`);
                    updateCoupleTitles();
                    showToast('Data simulasi dikembalikan ke pengaturan awal.');
                });
            }
        });
    </script>
</body>
</html>
