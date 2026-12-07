@php
    $isDemoMode = ! empty($isDemo) || empty($invitation->id) || request()->routeIs('template.demo');
    $isDemo = $isDemoMode;

    $bride = $couple->firstWhere('gender', 'female') ?? $couple->first();
    $groom = $couple->firstWhere('gender', 'male') ?? $couple->last();

    $brideCall   = $bride?->call_name ?: ($isDemoMode ? 'Erina' : '');
    $brideFull   = ($bride?->full_name ?? $bride?->name) ?: ($isDemoMode ? 'Erina Sofia Gudono, B.A., M.P.A.' : '');
    $brideOrder  = $bride?->order_text ?: ($isDemoMode ? 'Putri ketiga dari pasangan' : '');
    $brideFather = $bride?->father_name ?: ($isDemoMode ? 'Alm. Prof. Dr. Mohammad Gudono, MBA.' : '');
    $brideMother = $bride?->mother_name ?: ($isDemoMode ? 'Dra. Sofiatun Gudono, M.Si.' : '');
    $brideParentsText = trim(implode(' & ', array_filter([$brideFather, $brideMother])));
    $brideIg     = $bride?->instagram ?: ($isDemoMode ? 'erinagudono' : '');

    $groomCall   = $groom?->call_name ?: ($isDemoMode ? 'Kaesang' : '');
    $groomFull   = ($groom?->full_name ?? $groom?->name) ?: ($isDemoMode ? 'Kaesang Pangarep, B.Sc.' : '');
    $groomOrder  = $groom?->order_text ?: ($isDemoMode ? 'Putra bungsu dari pasangan' : '');
    $groomFather = $groom?->father_name ?: ($isDemoMode ? 'Ir. H. Joko Widodo' : '');
    $groomMother = $groom?->mother_name ?: ($isDemoMode ? 'Hj. Iriana' : '');
    $groomParentsText = trim(implode(' & ', array_filter([$groomFather, $groomMother])));
    $groomIg     = $groom?->instagram ?: ($isDemoMode ? 'kaesangp' : '');

    $coupleDisplayNames = trim(implode(' & ', array_filter([$groomCall, $brideCall])));
    $quoteContentText = $invitation->quote_content ?: ($isDemoMode ? 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya di antaramu rasa kasih dan sayang.' : '');
    $quoteRefText     = $invitation->quote_title ?: ($isDemoMode ? 'QS. Ar-Rum: 21' : '');

    $firstEvent = $events->first();
    $mainEventDate = $firstEvent?->event_date ? \Carbon\Carbon::parse($firstEvent->event_date)->format('Y-m-d') : ($isDemoMode ? now()->addMonths(1)->format('Y-m-d') : '');
    $mainEventTime = $firstEvent?->start_time ? $firstEvent->start_time : ($isDemoMode ? '09:00' : '08:00');
    $targetDateIso = $mainEventDate !== '' ? ($mainEventDate . 'T' . $mainEventTime) : '';

    $bgMusic = $invitation->music_url ?? asset('templates/gitasmara/bg-sound.mp3');
    $bridePhoto = $bride?->photo_url ?: ($isDemoMode ? asset('templates/gitasmara/bride.jpg') : '');
    $groomPhoto = $groom?->photo_url ?: ($isDemoMode ? asset('templates/gitasmara/groom.jpg') : '');
    $defaultCover = asset('templates/gitasmara/prewedding-desktop.jpg');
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
    $rsvpAction = $isDemo ? route('template.demo.rsvp', 'gitasmara') : route('invitation.rsvp', $invitation->slug);
    $wishAction = $isDemo ? route('template.demo.wish', 'gitasmara') : route('invitation.wish', $invitation->slug);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $invitation->title ?? ($isDemoMode ? 'The Wedding of Kaesang & Erina' : 'Undangan Pernikahan') }} — Gitasmara</title>
    <meta name="description" content="Undangan Pernikahan Digital {{ $invitation->title ?? $coupleDisplayNames }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,6..96,400;0,6..96,600;0,6..96,700;1,6..96,400;1,6..96,600&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: 'BauerBodoni';
            src: url('{{ asset("templates/gitasmara/bodoni.otf") }}') format('opentype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'BickhamScript';
            src: url('{{ asset("templates/gitasmara/bickham-script.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'CitadelScript';
            src: url('{{ asset("templates/gitasmara/citadel-script.ttf") }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --git-primary: #954557;
            --git-primary-dark: #6e2c3b;
            --git-primary-light: #b86277;
            --git-primary-soft: #f4dfe3;
            --git-blush: #f9f3f2;
            --git-cream-paper: #fdfaf9;
            --git-gold: #c5a059;
            --git-gold-light: #e8d7b3;
            --git-dark: #2d2426;
            --git-muted: #736164;
            --git-border: rgba(149, 69, 87, 0.15);
            --git-font-heading: 'BauerBodoni', 'Bodoni Moda', serif;
            --git-font-script: 'BickhamScript', 'CitadelScript', cursive;
            --git-font-serif: 'Cormorant Garamond', Georgia, serif;
            --git-font-sans: 'Outfit', sans-serif;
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
            background-color: #24171a;
            font-family: var(--git-font-sans);
            color: var(--git-dark);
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
        @keyframes floatButterfly {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            25% { transform: translate(-10px, -15px) rotate(-8deg) scale(0.95); }
            50% { transform: translate(6px, -28px) rotate(6deg) scale(1.05); }
            75% { transform: translate(-4px, -14px) rotate(-4deg) scale(0.98); }
            100% { transform: translate(0, 0) rotate(0deg) scale(1); }
        }

        @keyframes pulseHeart {
            0%, 100% { transform: scale(1); box-shadow: 0 4px 15px rgba(149, 69, 87, 0.35); }
            50% { transform: scale(1.04); box-shadow: 0 8px 25px rgba(149, 69, 87, 0.55); }
        }

        @keyframes gentleSway {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(1.5deg); }
        }

        @keyframes vinylSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* ── Desktop Split-Screen Editorial Layout ──────────────────────── */
        .desktop-editorial-showcase {
            display: none;
        }

        .invitation-mobile-frame {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
            min-height: 100vh;
            background: #fffdfc;
            background-image: url('{{ asset("templates/gitasmara/bg-texture.jpg") }}');
            background-repeat: repeat;
            position: relative;
            box-shadow: 0 0 35px rgba(0, 0, 0, 0.4);
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .desktop-editorial-showcase {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                position: fixed;
                top: 0;
                left: 0;
                width: calc(100% - 480px);
                height: 100vh;
                overflow: hidden;
                z-index: 10;
                padding: 55px 70px;
                color: #ffffff;
            }

            .desktop-editorial-bg {
                position: absolute;
                inset: 0;
                background-image: url('{{ $coverPhoto }}');
                background-size: cover;
                background-position: center;
                transform: scale(1.02);
                filter: brightness(0.72) contrast(1.05);
                transition: transform 12s ease-out;
                z-index: 1;
            }

            .desktop-editorial-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, rgba(36, 23, 26, 0.85) 0%, rgba(110, 44, 59, 0.6) 50%, rgba(36, 23, 26, 0.9) 100%);
                z-index: 2;
            }

            .desktop-editorial-content {
                position: relative;
                z-index: 3;
                max-width: 620px;
            }

            .desktop-editorial-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.25);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                padding: 6px 16px;
                border-radius: 9999px;
                font-size: 0.8rem;
                font-weight: 500;
                letter-spacing: 2px;
                text-transform: uppercase;
                margin-bottom: 22px;
            }

            .desktop-editorial-title {
                font-family: var(--git-font-heading);
                font-size: clamp(2.4rem, 3.6vw, 3.8rem);
                line-height: 1.15;
                font-weight: 600;
                color: #ffffff;
                margin-bottom: 20px;
                text-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            }

            .desktop-editorial-title .desktop-couple-names {
                font-family: var(--git-font-script);
                font-weight: normal;
                display: block;
                white-space: nowrap;
                font-size: clamp(3.2rem, 4.6vw, 4.5rem);
                color: #f7d8df;
                margin-top: 6px;
            }

            .desktop-editorial-title .desktop-couple-names span {
                display: inline;
                font-family: inherit;
                font-size: inherit;
                color: inherit;
            }

            .desktop-editorial-title .desktop-ampersand {
                font-family: var(--git-font-heading);
                font-size: 0.75em;
                color: #ffffff;
                margin: 0 6px;
            }

            .desktop-editorial-quote {
                font-family: var(--git-font-serif);
                font-size: 1.12rem;
                font-style: italic;
                line-height: 1.7;
                color: rgba(255, 255, 255, 0.9);
                border-left: 2px solid var(--git-gold);
                padding-left: 18px;
                margin-bottom: 28px;
            }

            .desktop-editorial-bottom {
                position: relative;
                z-index: 3;
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
            }

            .desktop-music-btn {
                display: flex;
                align-items: center;
                gap: 12px;
                background: rgba(255, 255, 255, 0.15);
                border: 1px solid rgba(255, 255, 255, 0.3);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                padding: 10px 22px;
                border-radius: 9999px;
                color: #ffffff;
                font-size: 0.88rem;
                cursor: pointer;
                transition: all 0.25s ease;
            }

            .desktop-music-btn:hover {
                background: rgba(255, 255, 255, 0.25);
                transform: translateY(-2px);
            }

            .desktop-music-btn.spinning svg {
                animation: vinylSpin 4s linear infinite;
            }

            .desktop-kreasi-pill {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: linear-gradient(135deg, var(--git-primary) 0%, var(--git-primary-dark) 100%);
                color: #ffffff;
                border: 1px solid var(--git-gold);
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
                box-shadow: 0 8px 25px rgba(149, 69, 87, 0.45);
            }

            .invitation-mobile-frame {
                margin-left: auto;
                margin-right: 0;
                box-shadow: -15px 0 35px rgba(0, 0, 0, 0.45);
                border-left: 1px solid rgba(255, 255, 255, 0.08);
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
                background: var(--git-primary);
                color: #ffffff;
                font-size: 0.82rem;
                font-weight: 600;
                letter-spacing: 0.5px;
                padding: 11px 18px;
                border-radius: 9999px;
                border: 1px solid var(--git-gold);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
                cursor: pointer;
                transition: transform 0.2s ease, background 0.2s ease;
                min-height: 44px;
            }

            .mobile-kreasi-pill:hover {
                background: var(--git-primary-dark);
                transform: translateY(-2px);
            }
        }

        /* ── Studio Kreasi: Drawer Panel ────────────────────────────────── */
        .studio-kreasi-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(20, 10, 13, 0.7);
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
            background: #fffdfb;
            box-shadow: 20px 0 50px rgba(0, 0, 0, 0.45);
            border-right: 1px solid var(--git-border);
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
            background: linear-gradient(135deg, var(--git-primary) 0%, var(--git-primary-dark) 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 2px solid var(--git-gold);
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
            background: #f4eaec;
            border-bottom: 1px solid var(--git-border);
            padding: 6px 12px 0;
            gap: 6px;
        }

        .kreasi-tab-btn {
            flex: 1;
            padding: 10px 8px;
            background: none;
            border: none;
            border-bottom: 2px solid transparent;
            font-family: var(--git-font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--git-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .kreasi-tab-btn.is-active {
            color: var(--git-primary);
            border-bottom-color: var(--git-primary);
            background: #fffdfb;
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
            color: var(--git-primary);
            margin-bottom: 14px;
            padding-bottom: 6px;
            border-bottom: 1px solid var(--git-border);
        }

        .kreasi-field {
            margin-bottom: 16px;
        }

        .kreasi-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--git-dark);
            margin-bottom: 6px;
        }

        .kreasi-input {
            width: 100%;
            padding: 10px 14px;
            font-family: var(--git-font-sans);
            font-size: 0.9rem;
            border: 1px solid #d4c4c8;
            border-radius: 8px;
            background: #ffffff;
            color: var(--git-dark);
            transition: border 0.2s ease, box-shadow 0.2s ease;
        }

        .kreasi-input:focus {
            outline: none;
            border-color: var(--git-primary);
            box-shadow: 0 0 0 3px rgba(149, 69, 87, 0.15);
        }

        .kreasi-file-row {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .kreasi-file-tip {
            font-size: 0.72rem;
            color: var(--git-muted);
            line-height: 1.4;
        }

        .kreasi-info-card {
            background: #fbf5f6;
            border: 1px solid var(--git-border);
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 0.78rem;
            color: var(--git-primary-dark);
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-top: 16px;
            line-height: 1.45;
        }

        .kreasi-footer {
            padding: 16px 20px;
            background: #fbf5f6;
            border-top: 1px solid var(--git-border);
            display: flex;
            gap: 10px;
        }

        .kreasi-btn-reset {
            flex: 1;
            padding: 10px 14px;
            background: #ffffff;
            border: 1px solid #d4c4c8;
            border-radius: 8px;
            font-family: var(--git-font-sans);
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--git-muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .kreasi-btn-reset:hover {
            background: #f0e4e7;
            color: var(--git-primary-dark);
        }

        .kreasi-btn-apply {
            flex: 1;
            padding: 10px 14px;
            background: var(--git-primary);
            border: 1px solid var(--git-primary);
            border-radius: 8px;
            font-family: var(--git-font-sans);
            font-size: 0.84rem;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
            transition: background 0.2s ease;
            text-align: center;
        }

        .kreasi-btn-apply:hover {
            background: var(--git-primary-dark);
        }

        .kreasi-btn-order {
            flex: 1.2;
            padding: 10px 14px;
            background: linear-gradient(135deg, var(--git-gold) 0%, #aa843f 100%);
            border: none;
            border-radius: 8px;
            font-family: var(--git-font-sans);
            font-size: 0.84rem;
            font-weight: 700;
            color: #ffffff;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            box-shadow: 0 4px 12px rgba(197, 160, 89, 0.35);
        }

        /* ── Cover Gate (Sampul Pembuka / Virtual Envelope) ──────────────── */
        .cover-gate {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            height: 100dvh;
            background-color: #fdfaf9;
            background-image: url('{{ asset("templates/gitasmara/bg-texture.jpg") }}');
            background-size: cover;
            background-position: center;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: transform 0.85s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.85s ease;
        }

        @media (min-width: 1024px) {
            .cover-gate {
                left: auto;
                right: 0;
                width: 480px;
            }
        }

        .cover-gate.is-opened {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }

        /* Cover Ornaments Architecture */
        .cover-ornament {
            position: absolute;
            pointer-events: none;
            z-index: 10;
        }

        .cov-branch-left {
            top: 0;
            left: 0;
            width: 42%;
            max-width: 200px;
            animation: gentleSway 7s ease-in-out infinite;
            transform-origin: top left;
        }

        .cov-branch-right {
            top: 0;
            right: 0;
            width: 42%;
            max-width: 200px;
            animation: gentleSway 7s ease-in-out infinite reverse;
            transform-origin: top right;
        }

        .cov-head-left {
            top: 0;
            left: 0;
            width: 32%;
            max-width: 155px;
        }

        .cov-head-right {
            top: 0;
            right: 0;
            width: 32%;
            max-width: 155px;
        }

        .cov-rose-top-left {
            top: 25px;
            left: -10px;
            width: 28%;
            max-width: 135px;
        }

        .cov-rose-top-right {
            top: 25px;
            right: -10px;
            width: 28%;
            max-width: 135px;
        }

        .cov-butterfly {
            top: 16%;
            right: 14%;
            width: 38px;
            animation: floatButterfly 6s ease-in-out infinite;
            filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.15));
            z-index: 15;
        }

        /* Center Content of Cover */
        .cover-center-content {
            position: relative;
            z-index: 20;
            text-align: center;
            width: 90%;
            max-width: 380px;
            padding: 30px 20px 140px;
        }

        .cover-the-wedding {
            font-family: var(--git-font-heading);
            font-size: 0.85rem;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: var(--git-primary);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .cover-couple-names {
            font-family: var(--git-font-script);
            font-size: clamp(2.2rem, 7vw, 2.9rem);
            color: var(--git-primary-light);
            line-height: 1.2;
            margin-bottom: 20px;
            font-weight: normal;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            white-space: nowrap;
            text-shadow: 0 2px 10px rgba(149, 69, 87, 0.15);
        }

        .cover-couple-names span {
            font-family: inherit;
            font-weight: inherit;
            font-size: inherit;
            display: inline;
            color: inherit;
            margin-top: 0;
        }

        .cover-couple-names .cover-ampersand {
            font-family: var(--git-font-heading);
            font-size: 0.75em;
            color: var(--git-primary);
            font-weight: 400;
            margin: 0 2px;
        }

        .cover-guest-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid var(--git-border);
            border-radius: 14px;
            padding: 14px 20px;
            margin-bottom: 24px;
            box-shadow: 0 8px 20px rgba(149, 69, 87, 0.08);
        }

        .cover-guest-label {
            font-size: 0.76rem;
            color: var(--git-muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 4px;
        }

        .cover-guest-name {
            font-family: var(--git-font-heading);
            font-size: 1.22rem;
            font-weight: 600;
            color: var(--git-primary-dark);
        }

        .btn-open-gate {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--git-primary) 0%, var(--git-primary-dark) 100%);
            color: #ffffff;
            font-family: var(--git-font-sans);
            font-size: 0.92rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 14px 34px;
            border-radius: 9999px;
            border: 1px solid var(--git-gold);
            cursor: pointer;
            animation: pulseHeart 2.5s infinite;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(149, 69, 87, 0.35);
        }

        .btn-open-gate:hover {
            transform: scale(1.05);
            background: linear-gradient(135deg, var(--git-primary-dark) 0%, #4b1a25 100%);
        }

        /* Bottom Stage of Cover: Grand Piano, Violin, & Rose Bushes */
        .cover-bottom-stage {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 250px;
            pointer-events: none;
            z-index: 12;
        }

        .cov-piano {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            width: 58%;
            max-width: 280px;
            z-index: 13;
            filter: drop-shadow(0 10px 15px rgba(0, 0, 0, 0.2));
        }

        .cov-piano-bush {
            position: absolute;
            bottom: 30px;
            right: 4%;
            width: 36%;
            max-width: 170px;
            z-index: 12;
        }

        .cov-violin {
            position: absolute;
            bottom: 14px;
            left: 10%;
            width: 24%;
            max-width: 115px;
            z-index: 15;
            transform: rotate(-15deg);
            filter: drop-shadow(0 5px 8px rgba(0, 0, 0, 0.25));
        }

        .cov-bow {
            position: absolute;
            bottom: 24px;
            left: 14%;
            width: 28%;
            max-width: 135px;
            z-index: 14;
            transform: rotate(20deg);
        }

        .cov-foot-rose-1 {
            position: absolute;
            bottom: -15px;
            left: -20px;
            width: 38%;
            max-width: 180px;
            z-index: 16;
        }

        .cov-foot-rose-2 {
            position: absolute;
            bottom: -20px;
            right: -20px;
            width: 42%;
            max-width: 200px;
            z-index: 16;
        }

        .cov-foot-bush {
            position: absolute;
            bottom: -10px;
            left: 20%;
            width: 50%;
            max-width: 240px;
            z-index: 11;
            opacity: 0.85;
        }

        /* ── Sticky Botanical Frames (Active from Section 1 to Footer) ──── */
        .git-sticky-top-frame {
            position: fixed;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            height: 85px;
            z-index: 85;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.4s ease;
            overflow: hidden;
        }

        .git-sticky-bottom-frame {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 480px;
            height: 85px;
            z-index: 85;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.4s ease;
            overflow: hidden;
        }

        @media (min-width: 1024px) {
            .git-sticky-top-frame {
                left: auto;
                right: 0;
                transform: none;
                width: 480px;
            }

            .git-sticky-bottom-frame {
                left: auto;
                right: 0;
                transform: none;
                width: 480px;
            }
        }

        .git-sticky-top-frame.is-active,
        .git-sticky-bottom-frame.is-active {
            opacity: 1;
        }

        .git-sticky-top-inner {
            position: relative;
            width: 100%;
            height: 85px;
        }

        .git-sticky-top-left {
            position: absolute;
            top: -5px;
            left: -15px;
            width: 95px;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.1));
            pointer-events: none;
        }

        .git-sticky-top-rose-l {
            position: absolute;
            top: 10px;
            left: 45px;
            width: 55px;
            pointer-events: none;
        }

        .git-sticky-top-rose-r {
            position: absolute;
            top: 10px;
            right: 45px;
            width: 55px;
            pointer-events: none;
        }

        .git-sticky-top-right {
            position: absolute;
            top: -5px;
            right: -15px;
            width: 95px;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.1));
            pointer-events: none;
        }

        .git-sticky-bottom-inner {
            position: relative;
            width: 100%;
            height: 75px;
        }

        .git-sticky-bot-left {
            position: absolute;
            bottom: -15px;
            left: -20px;
            width: 120px;
            filter: drop-shadow(0 -2px 6px rgba(0, 0, 0, 0.08));
            pointer-events: none;
        }

        .git-sticky-bot-right {
            position: absolute;
            bottom: -15px;
            right: -25px;
            width: 130px;
            filter: drop-shadow(0 -2px 6px rgba(0, 0, 0, 0.08));
            pointer-events: none;
        }

        /* ── Welcoming Cinematic Motion Video Section ─────────────────────── */
        .git-motion-section {
            position: relative;
            width: 100%;
            height: 90vh;
            height: 90dvh;
            min-height: 520px;
            background: #24171a;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .git-motion-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .git-motion-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            pointer-events: none;
        }

        .git-motion-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(36, 23, 26, 0.2) 0%, rgba(36, 23, 26, 0) 50%, rgba(253, 250, 249, 0.98) 100%);
            pointer-events: none;
            z-index: 2;
        }

        .git-motion-content {
            position: absolute;
            bottom: 22px;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 5;
            padding: 0 20px;
        }

        .git-motion-cue {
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

        .git-motion-cue:hover {
            transform: translateY(3px);
        }

        .git-cue-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(149, 69, 87, 0.88);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            border: 1px solid var(--git-gold);
            animation: pulseHeart 2.5s infinite;
        }

        .git-cue-text {
            font-family: var(--git-font-sans);
            font-size: 0.72rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--git-primary-dark);
            font-weight: 600;
            background: rgba(255, 255, 255, 0.85);
            padding: 2px 10px;
            border-radius: 9999px;
            backdrop-filter: blur(4px);
        }

        /* ── Main Invitation Sections ────────────────────────────────────── */
        .invitation-body-content {
            position: relative;
            z-index: 20;
            padding-bottom: 60px;
        }

        .inv-section {
            padding: 55px 24px;
            position: relative;
        }

        .section-header-tag {
            text-align: center;
            font-family: var(--git-font-heading);
            font-size: 0.82rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--git-primary);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .section-header-title {
            text-align: center;
            font-family: var(--git-font-heading);
            font-size: 2.1rem;
            color: var(--git-primary-dark);
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 16px;
        }

        .section-header-divider {
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--git-gold), transparent);
            margin: 0 auto 28px;
        }

        /* Section 1: Guest Honour (#guestSection) */
        #guestSection {
            padding-top: 45px;
            padding-bottom: 40px;
            text-align: center;
        }

        .guest-honour-card {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid var(--git-border);
            border-radius: 18px;
            padding: 32px 24px;
            box-shadow: 0 10px 30px rgba(149, 69, 87, 0.08);
            position: relative;
        }

        .badge-honour {
            display: inline-block;
            background: var(--git-primary-soft);
            color: var(--git-primary);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 9999px;
            margin-bottom: 14px;
        }

        .guest-greeting-label {
            font-size: 0.84rem;
            color: var(--git-muted);
            margin-bottom: 6px;
        }

        .guest-greeting-name {
            font-family: var(--git-font-heading);
            font-size: 1.65rem;
            color: var(--git-primary-dark);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .guest-greeting-msg {
            font-size: 0.88rem;
            color: var(--git-muted);
            line-height: 1.6;
            max-width: 380px;
            margin: 0 auto;
        }

        /* Section 2: Welcoming & Ayat Suci */
        .quote-box {
            background: #ffffff;
            border: 1px solid var(--git-border);
            border-radius: 16px;
            padding: 30px 22px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(149, 69, 87, 0.06);
            position: relative;
        }

        .quote-ornament-icon {
            color: var(--git-gold);
            margin-bottom: 14px;
        }

        .quote-text {
            font-family: var(--git-font-serif);
            font-size: 1.05rem;
            font-style: italic;
            line-height: 1.7;
            color: var(--git-dark);
            margin-bottom: 14px;
        }

        .quote-ref {
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--git-primary);
            text-transform: uppercase;
        }

        /* Section 3: The Loving Couple */
        .couple-card {
            background: #ffffff;
            border: 1px solid var(--git-border);
            border-radius: 20px;
            padding: 34px 22px;
            text-align: center;
            margin-bottom: 28px;
            box-shadow: 0 10px 25px rgba(149, 69, 87, 0.07);
            position: relative;
        }

        .couple-photo-wrapper {
            position: relative;
            width: 170px;
            height: 220px;
            margin: 0 auto 22px;
        }

        .couple-photo-frame {
            width: 100%;
            height: 100%;
            border-radius: 100px 100px 20px 20px;
            overflow: hidden;
            border: 3px solid var(--git-gold);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .couple-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .couple-photo-frame:hover img {
            transform: scale(1.06);
        }

        .couple-ornament-rose {
            position: absolute;
            bottom: -15px;
            right: -15px;
            width: 75px;
            pointer-events: none;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.15));
        }

        .couple-role-tag {
            font-family: var(--git-font-heading);
            font-size: 0.8rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--git-primary);
            font-weight: 600;
            margin-bottom: 6px;
        }

        .couple-full-name {
            font-family: var(--git-font-heading);
            font-size: 1.6rem;
            color: var(--git-primary-dark);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .couple-parents-desc {
            font-size: 0.86rem;
            color: var(--git-muted);
            line-height: 1.55;
            margin-bottom: 16px;
        }

        .couple-social-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--git-primary-soft);
            color: var(--git-primary);
            font-size: 0.82rem;
            font-weight: 600;
            padding: 7px 16px;
            border-radius: 9999px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .couple-social-link:hover {
            background: var(--git-primary);
            color: #ffffff;
        }

        /* Section 4: Symphony of Love / Timeline */
        .timeline-container {
            position: relative;
            padding-left: 28px;
        }

        .timeline-container::before {
            content: '';
            position: absolute;
            top: 10px;
            bottom: 10px;
            left: 8px;
            width: 2px;
            background: linear-gradient(180deg, var(--git-primary-light), var(--git-gold));
        }

        .timeline-item {
            position: relative;
            margin-bottom: 24px;
        }

        .timeline-dot {
            position: absolute;
            left: -28px;
            top: 4px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #ffffff;
            border: 3px solid var(--git-primary);
            box-shadow: 0 0 0 3px rgba(149, 69, 87, 0.2);
        }

        .timeline-card {
            background: #ffffff;
            border: 1px solid var(--git-border);
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: 0 6px 18px rgba(149, 69, 87, 0.05);
        }

        .timeline-year {
            font-family: var(--git-font-heading);
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--git-primary);
            margin-bottom: 4px;
        }

        .timeline-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--git-dark);
            margin-bottom: 4px;
        }

        .timeline-desc {
            font-size: 0.84rem;
            color: var(--git-muted);
            line-height: 1.5;
        }

        /* Section 5: Save The Date & Events */
        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 26px;
        }

        .countdown-box {
            background: #ffffff;
            border: 1px solid var(--git-border);
            border-radius: 12px;
            padding: 14px 6px;
            text-align: center;
            box-shadow: 0 6px 15px rgba(149, 69, 87, 0.05);
        }

        .countdown-val {
            font-family: var(--git-font-heading);
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--git-primary);
            line-height: 1;
            margin-bottom: 4px;
        }

        .countdown-lbl {
            font-size: 0.7rem;
            color: var(--git-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
        }

        .event-card {
            background: #ffffff;
            border: 1px solid var(--git-border);
            border-radius: 18px;
            padding: 30px 22px;
            margin-bottom: 22px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(149, 69, 87, 0.06);
            position: relative;
        }

        .event-badge {
            display: inline-block;
            background: var(--git-primary);
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 4px 14px;
            border-radius: 9999px;
            margin-bottom: 14px;
        }

        .event-title {
            font-family: var(--git-font-heading);
            font-size: 1.45rem;
            color: var(--git-primary-dark);
            font-weight: 700;
            margin-bottom: 12px;
        }

        .event-time-row {
            font-size: 0.9rem;
            color: var(--git-dark);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .event-venue-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--git-dark);
            margin-top: 10px;
        }

        .event-venue-addr {
            font-size: 0.82rem;
            color: var(--git-muted);
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .btn-event-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid var(--git-primary);
            color: var(--git-primary);
            padding: 10px 22px;
            border-radius: 9999px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-event-action:hover {
            background: var(--git-primary);
            color: #ffffff;
        }

        /* Section 6: Captured Memories (Gallery) */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .gallery-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            aspect-ratio: 1;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            border: 1px solid var(--git-border);
        }

        .gallery-item.span-2 {
            grid-column: span 2;
            aspect-ratio: 16/10;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        /* Section 7: Wedding Gift */
        .gift-card {
            background: #ffffff;
            border: 1px solid var(--git-border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 18px;
            box-shadow: 0 8px 20px rgba(149, 69, 87, 0.05);
            text-align: center;
        }

        .gift-bank-name {
            font-family: var(--git-font-heading);
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--git-primary);
            margin-bottom: 6px;
        }

        .gift-acc-number {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--git-dark);
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .gift-acc-holder {
            font-size: 0.84rem;
            color: var(--git-muted);
            margin-bottom: 16px;
        }

        .btn-copy-acc {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--git-primary-soft);
            color: var(--git-primary);
            border: 1px solid var(--git-primary-light);
            padding: 8px 18px;
            border-radius: 9999px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-copy-acc:hover {
            background: var(--git-primary);
            color: #ffffff;
        }

        /* Section 8: RSVP */
        .rsvp-form-card {
            background: #ffffff;
            border: 1px solid var(--git-border);
            border-radius: 18px;
            padding: 28px 22px;
            box-shadow: 0 8px 25px rgba(149, 69, 87, 0.06);
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--git-dark);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            font-family: var(--git-font-sans);
            font-size: 0.9rem;
            border: 1px solid #d4c4c8;
            border-radius: 8px;
            background: #fdfcfc;
            color: var(--git-dark);
            transition: border 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--git-primary);
            box-shadow: 0 0 0 3px rgba(149, 69, 87, 0.15);
        }

        .btn-submit-primary {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, var(--git-primary) 0%, var(--git-primary-dark) 100%);
            color: #ffffff;
            font-family: var(--git-font-sans);
            font-size: 0.92rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            border: none;
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 6px 18px rgba(149, 69, 87, 0.3);
        }

        .btn-submit-primary:hover {
            background: linear-gradient(135deg, var(--git-primary-dark) 0%, #4b1a25 100%);
        }

        /* Section 9: Kind Words (Wishes) */
        .wishes-list {
            margin-top: 24px;
            max-height: 420px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .wish-item-card {
            background: #ffffff;
            border: 1px solid var(--git-border);
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 12px;
            box-shadow: 0 4px 12px rgba(149, 69, 87, 0.04);
        }

        .wish-sender-name {
            font-family: var(--git-font-heading);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--git-primary);
            margin-bottom: 4px;
        }

        .wish-message-body {
            font-size: 0.86rem;
            color: var(--git-dark);
            line-height: 1.5;
            margin-bottom: 6px;
        }

        .wish-time-ago {
            font-size: 0.72rem;
            color: var(--git-muted);
        }

        /* ── Audio Floating Trigger ─────────────────────────────────────── */
        .audio-toggle-btn {
            position: fixed;
            bottom: 22px;
            right: 22px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--git-primary);
            color: #ffffff;
            border: 2px solid var(--git-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
            cursor: pointer;
            z-index: 90;
            transition: transform 0.2s ease;
        }

        .audio-toggle-btn.spinning svg {
            animation: vinylSpin 4s linear infinite;
        }

        .audio-toggle-btn:hover {
            transform: scale(1.08);
        }

        /* Toast feedback */
        .toast-notify {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(100px);
            background: rgba(36, 23, 26, 0.92);
            color: #ffffff;
            padding: 12px 24px;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 500;
            z-index: 10005;
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
            border: 1px solid var(--git-gold);
            opacity: 0;
            pointer-events: none;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .toast-notify.is-show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }

        /* Lightbox */
        .gallery-lightbox {
            position: fixed;
            inset: 0;
            background: rgba(20, 10, 13, 0.92);
            z-index: 10010;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .gallery-lightbox.is-open {
            opacity: 1;
            pointer-events: auto;
        }

        .lightbox-img-wrapper {
            position: relative;
            max-width: 90vw;
            max-height: 85vh;
        }

        .lightbox-img-wrapper img {
            max-width: 90vw;
            max-height: 85vh;
            border-radius: 8px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.6);
            object-fit: contain;
        }

        .lightbox-close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            color: #ffffff;
            background: rgba(0,0,0,0.5);
            border: none;
            border-radius: 50%;
            width: 44px;
            height: 44px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body class="is-locked">

    {{-- AUDIO PLAYER --}}
    <audio id="bgMusic" src="{{ $bgMusic }}" preload="none" loop></audio>

    {{-- DESKTOP EDITORIAL SHOWCASE (KOLOM KIRI FIXED - DILARANG IKUT TER-SCROLL) --}}
    <aside class="desktop-editorial-showcase" aria-label="Editorial Showcase Gitasmara">
        <div class="desktop-editorial-bg"></div>
        <div class="desktop-editorial-overlay"></div>

        <div class="desktop-editorial-content">
            <div class="desktop-editorial-badge">
                <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                Gitasmara Series • Symphony of Romance
            </div>
            <h1 class="desktop-editorial-title">
                The Wedding of
                <span class="desktop-couple-names">
                    <span data-live="groom-call">{{ $groomCall }}</span>
                    @if($groomCall !== '' && $brideCall !== '')<span class="desktop-ampersand">&amp;</span>@endif
                    <span data-live="bride-call">{{ $brideCall }}</span>
                </span>
            </h1>
            @if($quoteContentText !== '')
            <p class="desktop-editorial-quote" data-live="quote-text">
                "{{ $quoteContentText }}"
            </p>
            @endif
            @if($quoteRefText !== '')
            <div style="font-size: 0.85rem; letter-spacing: 2px; text-transform: uppercase; color: var(--git-gold-light); font-weight: 600;" data-live="quote-ref">
                {{ $quoteRefText }}
            </div>
            @endif
        </div>

        <div class="desktop-editorial-bottom">
            <button type="button" id="btnDesktopMusic" class="desktop-music-btn" aria-label="Putar Musik Latar">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
                <span id="desktopMusicText">Putar Simfoni</span>
            </button>

            <button type="button" class="desktop-kreasi-pill btn-open-kreasi" aria-label="Buka Studio Kreasi">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Studio Kreasi
            </button>
        </div>
    </aside>

    {{-- INVITATION MOBILE FRAME (KOLOM KANAN SCROLLABLE) --}}
    <main class="invitation-mobile-frame">

        {{-- COVER GATE (SAMPUL PEMBUKA / VIRTUAL ENVELOPE - FIXED) --}}
        <section id="coverGate" class="cover-gate" aria-label="Layar Sampul Gitasmara">
            {{-- Top Floral Arches & Corner Branches --}}
            <img src="{{ asset('templates/gitasmara/cover-top-left-branch.webp') }}" class="cover-ornament cov-branch-left" alt="Floral branch">
            <img src="{{ asset('templates/gitasmara/cover-top-right-branch.webp') }}" class="cover-ornament cov-branch-right" alt="Floral branch">
            <img src="{{ asset('templates/gitasmara/head-top-left.webp') }}" class="cover-ornament cov-head-left" alt="Corner foliage">
            <img src="{{ asset('templates/gitasmara/head-top-right.webp') }}" class="cover-ornament cov-head-right" alt="Corner foliage">
            <img src="{{ asset('templates/gitasmara/cover-rose-top-left.webp') }}" class="cover-ornament cov-rose-top-left" alt="Vintage rose">
            <img src="{{ asset('templates/gitasmara/cover-rose-top-right.webp') }}" class="cover-ornament cov-rose-top-right" alt="Vintage rose">
            <img src="{{ asset('templates/gitasmara/butterfly.webp') }}" class="cover-ornament cov-butterfly" alt="Butterfly">

            {{-- Center Card Typography --}}
            <div class="cover-center-content">
                <div class="cover-the-wedding">THE WEDDING OF</div>
                <h2 class="cover-couple-names">
                    <span data-live="groom-call">{{ $groomCall }}</span>
                    @if($groomCall !== '' && $brideCall !== '')<span class="cover-ampersand">&amp;</span>@endif
                    <span data-live="bride-call">{{ $brideCall }}</span>
                </h2>

                <div class="cover-guest-card">
                    <div class="cover-guest-label">Kepada Yth. Bapak/Ibu/Saudara/i:</div>
                    <div class="cover-guest-name" data-live="guest-name">{{ $guestName }}</div>
                </div>

                <button type="button" id="btnOpenInvitation" class="btn-open-gate">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5m0 0l-2.25 1.5-2.25-1.5"/></svg>
                    Buka Undangan
                </button>
            </div>

            {{-- Bottom Scene: Grand Piano, Violin, & Rose Bushes --}}
            <div class="cover-bottom-stage">
                <img src="{{ asset('templates/gitasmara/cover-piano-bush.webp') }}" class="cover-ornament cov-piano-bush" alt="Rose bush">
                <img src="{{ asset('templates/gitasmara/cover-piano.png') }}" class="cover-ornament cov-piano" alt="Grand Piano">
                <img src="{{ asset('templates/gitasmara/cover-bow.png') }}" class="cover-ornament cov-bow" alt="Violin bow">
                <img src="{{ asset('templates/gitasmara/cover-violin.webp') }}" class="cover-ornament cov-violin" alt="Violin">
                <img src="{{ asset('templates/gitasmara/cover-bottom-bush.webp') }}" class="cover-ornament cov-foot-bush" alt="Botanical bush">
                <img src="{{ asset('templates/gitasmara/foot-rose-1.webp') }}" class="cover-ornament cov-foot-rose-1" alt="Roses">
                <img src="{{ asset('templates/gitasmara/foot-rose-2.webp') }}" class="cover-ornament cov-foot-rose-2" alt="Roses">
            </div>
        </section>

        {{-- STICKY BOTANICAL FRAMES (ACTIVE FROM SECTION 1 ONWARDS) --}}
        <div id="gitStickyTop" class="git-sticky-top-frame" aria-hidden="true">
            <div class="git-sticky-top-inner">
                <img src="{{ asset('templates/gitasmara/head-top-left.webp') }}" class="git-sticky-top-left" alt="">
                <img src="{{ asset('templates/gitasmara/cover-rose-top-left.webp') }}" class="git-sticky-top-rose-l" alt="">
                <img src="{{ asset('templates/gitasmara/cover-rose-top-right.webp') }}" class="git-sticky-top-rose-r" alt="">
                <img src="{{ asset('templates/gitasmara/head-top-right.webp') }}" class="git-sticky-top-right" alt="">
            </div>
        </div>
        <div id="gitStickyBottom" class="git-sticky-bottom-frame" aria-hidden="true">
            <div class="git-sticky-bottom-inner">
                <img src="{{ asset('templates/gitasmara/foot-rose-1.webp') }}" class="git-sticky-bot-left" alt="">
                <img src="{{ asset('templates/gitasmara/foot-rose-2.webp') }}" class="git-sticky-bot-right" alt="">
            </div>
        </div>

        {{-- INVITATION CONTENT BODY --}}
        <div class="invitation-body-content">

            {{-- 0. CINEMATIC WELCOMING MOTION VIDEO ───────────────── --}}
            <section id="welcomingMotion" class="git-motion-section" aria-label="Cinematic Welcoming Video">
                <div class="git-motion-wrapper">
                    <video id="introVideo"
                           poster="{{ asset('templates/gitasmara/motion-poster.png') }}"
                           playsinline
                           muted
                           loop
                           preload="metadata"
                           class="git-motion-video">
                        <source src="{{ asset('templates/gitasmara/motion.mp4') }}" type="video/mp4">
                    </video>

                    {{-- Gradient Overlay --}}
                    <div class="git-motion-overlay"></div>

                    {{-- Scroll Down Cue (Tap anytime or auto-scrolls in 5s) --}}
                    <div class="git-motion-content">
                        <button type="button" class="git-motion-cue" onclick="window.autoScrollToGuest()" aria-label="Gulir ke bawah menuju sambutan tamu">
                            <div class="git-cue-circle">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                            <span class="git-cue-text">Menuju Sambutan Tamu</span>
                        </button>
                    </div>
                </div>
            </section>

            {{-- SECTION 1: SAMBUTAN TAMU KEHORMATAN (WAJIB PERTAMA PASCA-BUKA) --}}
            <section id="guestSection" class="inv-section">
                <div class="guest-honour-card">
                    <span class="badge-honour">Tamu Kehormatan</span>
                    <div class="guest-greeting-label">Kepada Yth. Bapak/Ibu/Saudara/i:</div>
                    <div class="guest-greeting-name" data-live="guest-name">{{ $guestName }}</div>
                    <p class="guest-greeting-msg">
                        Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu bagi lembaran baru kehidupan kami berdua.
                    </p>
                </div>
            </section>

            {{-- SECTION 2: THE WEDDING OF & AYAT SUCI --}}
            <section class="inv-section" style="padding-top: 15px;">
                <div class="section-header-tag">The Wedding Celebration</div>
                <h2 class="section-header-title">
                    <span data-live="groom-call">{{ $groomCall }}</span>@if($groomCall !== '' && $brideCall !== '') &amp; @endif<span data-live="bride-call">{{ $brideCall }}</span>
                </h2>
                <div class="section-header-divider"></div>

                @if($invitation->isSectionVisible('quote') && ($quoteContentText !== '' || $quoteRefText !== ''))
                <div class="quote-box">
                    <div class="quote-ornament-icon">
                        <svg width="28" height="28" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    </div>
                    @if($quoteContentText !== '')
                    <p class="quote-text" data-live="quote-text">
                        "{{ $quoteContentText }}"
                    </p>
                    @endif
                    @if($quoteRefText !== '')
                    <div class="quote-ref" data-live="quote-ref">{{ $quoteRefText }}</div>
                    @endif
                </div>
                @endif
            </section>

            {{-- SECTION 3: THE LOVING COUPLE (PROFIL MEMPELAI) --}}
            @if($invitation->isSectionVisible('couple') && ($groomCall !== '' || $groomFull !== '' || $brideCall !== '' || $brideFull !== '' || $isDemoMode))
            <section class="inv-section">
                <div class="section-header-tag">Mempelai Pengantin</div>
                <h2 class="section-header-title">The Loving Couple</h2>
                <div class="section-header-divider"></div>

                {{-- Groom Card --}}
                @if($groomCall !== '' || $groomFull !== '' || $groomPhoto !== '' || $isDemoMode)
                <div class="couple-card">
                    @if($groomPhoto !== '')
                    <div class="couple-photo-wrapper">
                        <div class="couple-photo-frame">
                            <img src="{{ $groomPhoto }}" data-live-src="groom-photo" alt="{{ $groomCall ?: 'Mempelai Pria' }}">
                        </div>
                        <img src="{{ asset('templates/gitasmara/foot-rose-4.webp') }}" class="couple-ornament-rose" alt="Rose ornament">
                    </div>
                    @endif
                    <div class="couple-role-tag">THE GROOM</div>
                    @if($groomFull !== '')<h3 class="couple-full-name" data-live="groom-full">{{ $groomFull }}</h3>@endif
                    @if($groomOrder !== '' || $groomParentsText !== '')
                    <p class="couple-parents-desc" data-live="groom-parents">
                        @if($groomOrder !== ''){{ $groomOrder }}<br>@endif
                        @if($groomFather !== '')<strong>{{ $groomFather }}</strong>@endif
                        @if($groomFather !== '' && $groomMother !== '') &amp; @endif
                        @if($groomMother !== '')<strong>{{ $groomMother }}</strong>@endif
                    </p>
                    @endif
                    @if($groomIg !== '')
                    <a href="https://instagram.com/{{ ltrim($groomIg, '@') }}" target="_blank" rel="noopener noreferrer" class="couple-social-link">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        {{ '@' . ltrim($groomIg, '@') }}
                    </a>
                    @endif
                </div>
                @endif

                {{-- Bride Card --}}
                @if($brideCall !== '' || $brideFull !== '' || $bridePhoto !== '' || $isDemoMode)
                <div class="couple-card">
                    @if($bridePhoto !== '')
                    <div class="couple-photo-wrapper">
                        <div class="couple-photo-frame">
                            <img src="{{ $bridePhoto }}" data-live-src="bride-photo" alt="{{ $brideCall ?: 'Mempelai Wanita' }}">
                        </div>
                        <img src="{{ asset('templates/gitasmara/foot-rose-5.webp') }}" class="couple-ornament-rose" alt="Rose ornament">
                    </div>
                    @endif
                    <div class="couple-role-tag">THE BRIDE</div>
                    @if($brideFull !== '')<h3 class="couple-full-name" data-live="bride-full">{{ $brideFull }}</h3>@endif
                    @if($brideOrder !== '' || $brideParentsText !== '')
                    <p class="couple-parents-desc" data-live="bride-parents">
                        @if($brideOrder !== ''){{ $brideOrder }}<br>@endif
                        @if($brideFather !== '')<strong>{{ $brideFather }}</strong>@endif
                        @if($brideFather !== '' && $brideMother !== '') &amp; @endif
                        @if($brideMother !== '')<strong>{{ $brideMother }}</strong>@endif
                    </p>
                    @endif
                    @if($brideIg !== '')
                    <a href="https://instagram.com/{{ ltrim($brideIg, '@') }}" target="_blank" rel="noopener noreferrer" class="couple-social-link">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        {{ '@' . ltrim($brideIg, '@') }}
                    </a>
                    @endif
                </div>
                @endif
            </section>
            @endif

            {{-- SECTION 4: SYMPHONY OF LOVE (TIMELINE / LOVE STORY) --}}
            @if($invitation->isSectionVisible('love_story') && ($stories->isNotEmpty() || $isDemoMode))
            <section class="inv-section">
                <div class="section-header-tag">Perjalanan Kasih</div>
                <h2 class="section-header-title">Our Symphony</h2>
                <div class="section-header-divider"></div>

                <div class="timeline-container">
                    @forelse($stories as $story)
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-card">
                                <div class="timeline-year">{{ $story->year ?? $story->date?->format('Y') ?? '2021' }}</div>
                                <h4 class="timeline-title">{{ $story->title }}</h4>
                                <p class="timeline-desc">{{ $story->story }}</p>
                            </div>
                        </div>
                    @empty
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-card">
                                <div class="timeline-year">2021</div>
                                <h4 class="timeline-title">Awal Perjumpaan Nada</h4>
                                <p class="timeline-desc">Pertemuan pertama yang hangat di Yogyakarta, berawal dari percakapan sederhana yang menumbuhkan rasa saling mengagumi.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-card">
                                <div class="timeline-year">2022, Mei</div>
                                <h4 class="timeline-title">Harmoni Kasih</h4>
                                <p class="timeline-desc">Merajut komitmen bersama, melangkah berdampingan melalui canda, tawa, dan doa yang saling menguatkan.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-card">
                                <div class="timeline-year">2022, Oktober</div>
                                <h4 class="timeline-title">Ikrar Lamaran Suci</h4>
                                <p class="timeline-desc">Pertemuan dua keluarga besar untuk memohon restu dalam mengikat janji suci pernikahan.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot"></div>
                            <div class="timeline-card">
                                <div class="timeline-year">2022, Desember</div>
                                <h4 class="timeline-title">Simfoni Menuju Abadi</h4>
                                <p class="timeline-desc">Menyatukan dua hati dalam ikatan suci pernikahan di hadapan Sang Maha Kuasa dan keluarga tercinta.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>
            @endif

            {{-- SECTION 5: SAVE THE DATE & ACARA --}}
            @if($events->isNotEmpty() || $isDemoMode)
            <section class="inv-section">
                <div class="section-header-tag">Waktu &amp; Tempat</div>
                <h2 class="section-header-title">Save The Date</h2>
                <div class="section-header-divider"></div>

                {{-- Countdown Timer --}}
                @if($invitation->isSectionVisible('countdown') && $targetDateIso !== '')
                <div class="countdown-grid" id="countdownGrid" data-target="{{ $targetDateIso }}">
                    <div class="countdown-box">
                        <div class="countdown-val" id="cdDays">00</div>
                        <div class="countdown-lbl">Hari</div>
                    </div>
                    <div class="countdown-box">
                        <div class="countdown-val" id="cdHours">00</div>
                        <div class="countdown-lbl">Jam</div>
                    </div>
                    <div class="countdown-box">
                        <div class="countdown-val" id="cdMinutes">00</div>
                        <div class="countdown-lbl">Menit</div>
                    </div>
                    <div class="countdown-box">
                        <div class="countdown-val" id="cdSeconds">00</div>
                        <div class="countdown-lbl">Detik</div>
                    </div>
                </div>

                <div style="text-align: center; margin-bottom: 30px;">
                    <a href="{{ $gcalLink }}" target="_blank" rel="noopener noreferrer" class="btn-event-action">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        Simpan ke Google Calendar
                    </a>
                </div>
                @endif

                {{-- Events Cards --}}
                @forelse($events as $event)
                    <div class="event-card">
                        <span class="event-badge">{{ $event->event_type === 'akad' ? 'Akad Nikah' : 'Resepsi Pernikahan' }}</span>
                        <h3 class="event-title">{{ $event->title ?? $event->name }}</h3>
                        <div class="event-time-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>{{ $event->event_date->translatedFormat('l, d F Y') }}</span>
                        </div>
                        <div class="event-time-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>{{ substr($event->start_time, 0, 5) }} WIB - {{ $event->end_time ? substr($event->end_time, 0, 5) . ' WIB' : 'Selesai' }}</span>
                        </div>
                        <div class="event-venue-name">{{ $event->location_name }}</div>
                        <div class="event-venue-addr">{{ $event->location_address }}</div>

                        @if($event->google_maps_url ?? $event->maps_url)
                            <a href="{{ $event->google_maps_url ?? $event->maps_url }}" target="_blank" rel="noopener noreferrer" class="btn-event-action">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                Buka Google Maps
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="event-card">
                        <span class="event-badge">Akad Nikah</span>
                        <h3 class="event-title">Akad Nikah</h3>
                        <div class="event-time-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>Sabtu, 10 Desember 2022</span>
                        </div>
                        <div class="event-time-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>12:00 WIB - Selesai</span>
                        </div>
                        <div class="event-venue-name">Pendopo Agung Royal Ambarrukmo</div>
                        <div class="event-venue-addr">Jl. Laksda Adisucipto No.81, Ambarukmo, Caturtunggal, Kec. Depok, Kabupaten Sleman, D.I. Yogyakarta</div>
                        <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="btn-event-action">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Buka Google Maps
                        </a>
                    </div>
                    <div class="event-card">
                        <span class="event-badge">Tasyakuran &amp; Resepsi</span>
                        <h3 class="event-title">Resepsi Pernikahan</h3>
                        <div class="event-time-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>Minggu, 11 Desember 2022</span>
                        </div>
                        <div class="event-time-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>09:30 WIB - 13:00 WIB</span>
                        </div>
                        <div class="event-venue-name">Pura Mangkunegaran</div>
                        <div class="event-venue-addr">Jl. Ronggowarsito No.83, Keprabon, Kec. Banjarsari, Kota Surakarta, Jawa Tengah</div>
                        <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="btn-event-action">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Buka Google Maps
                        </a>
                    </div>
                @endforelse
            </section>
            @endif

            {{-- SECTION 6: CAPTURED MEMORIES (GALERI FOTO) --}}
            @php
                $gitImageGalleries = $galleries->filter(fn ($g) => in_array($g->media_type, ['image', 'photo']) || empty($g->media_type));
            @endphp
            @if($invitation->isSectionVisible('gallery') && ($gitImageGalleries->isNotEmpty() || $isDemoMode))
            <section class="inv-section">
                <div class="section-header-tag">Dokumentasi</div>
                <h2 class="section-header-title">Captured Memories</h2>
                <div class="section-header-divider"></div>

                <div class="gallery-grid">
                    @forelse($gitImageGalleries->values() as $idx => $photo)
                        @php
                            $rawSrc = $photo->photo_url ?: ($photo->media_url ?: '');
                            $photoSrc = $rawSrc !== ''
                                ? ((str_starts_with($rawSrc, 'http://') || str_starts_with($rawSrc, 'https://') || str_starts_with($rawSrc, '/'))
                                    ? $rawSrc
                                    : '/storage/' . ltrim($rawSrc, '/'))
                                : asset('templates/gitasmara/gallery-' . (($idx % 4) + 1) . '.jpg');
                        @endphp
                        <div class="gallery-item {{ $idx === 0 ? 'span-2' : '' }}" onclick="openLightbox('{{ $photoSrc }}')">
                            <img src="{{ $photoSrc }}" alt="{{ $photo->caption ?? 'Galeri ' . ($idx + 1) }}" loading="lazy">
                        </div>
                    @empty
                        <div class="gallery-item span-2" onclick="openLightbox('{{ asset('templates/gitasmara/prewedding-desktop.jpg') }}')">
                            <img src="{{ asset('templates/gitasmara/prewedding-desktop.jpg') }}" alt="Prewedding Kaesang & Erina" loading="lazy">
                        </div>
                        <div class="gallery-item" onclick="openLightbox('{{ asset('templates/gitasmara/gallery-1.jpg') }}')">
                            <img src="{{ asset('templates/gitasmara/gallery-1.jpg') }}" alt="Prewedding portrait 1" loading="lazy">
                        </div>
                        <div class="gallery-item" onclick="openLightbox('{{ asset('templates/gitasmara/gallery-2.jpg') }}')">
                            <img src="{{ asset('templates/gitasmara/gallery-2.jpg') }}" alt="Prewedding portrait 2" loading="lazy">
                        </div>
                        <div class="gallery-item" onclick="openLightbox('{{ asset('templates/gitasmara/gallery-3.jpg') }}')">
                            <img src="{{ asset('templates/gitasmara/gallery-3.jpg') }}" alt="Prewedding portrait 3" loading="lazy">
                        </div>
                        <div class="gallery-item" onclick="openLightbox('{{ asset('templates/gitasmara/gallery-4.jpg') }}')">
                            <img src="{{ asset('templates/gitasmara/gallery-4.jpg') }}" alt="Prewedding portrait 4" loading="lazy">
                        </div>
                    @endforelse
                </div>
            </section>
            @endif

            {{-- SECTION 6B: WEDDING PHOTOBOOTH (Toggleable) --}}
            <x-wedding-photobooth theme="gitasmara" :invitation="$invitation" :couple="$couple" :events="$events" />

            {{-- SECTION 7: WEDDING GIFT (TANDA KASIH) --}}
            @if($invitation->isSectionVisible('gift') && ($gifts->isNotEmpty() || $isDemoMode))
            <section class="inv-section">
                <div class="section-header-tag">Tanda Kasih</div>
                <h2 class="section-header-title">Wedding Gift</h2>
                <div class="section-header-divider"></div>
                <p style="text-align: center; font-size: 0.88rem; color: var(--git-muted); margin-bottom: 24px; line-height: 1.6;">
                    Doa restu Anda merupakan karunia terindah bagi kami. Namun jika Anda berkenan memberikan tanda kasih, dapat mengirimkan melalui:
                </p>

                @forelse($gifts as $gift)
                    <div class="gift-card">
                        <div class="gift-bank-name">{{ $gift->provider_name ?? $gift->bank_name }}</div>
                        <div class="gift-acc-number">{{ $gift->account_number }}</div>
                        <div class="gift-acc-holder">a.n. {{ $gift->account_holder ?? $gift->account_name }}</div>
                        <button type="button" class="btn-copy-acc" onclick="copyToClipboard('{{ $gift->account_number }}', 'Nomor rekening berhasil disalin!')">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                            Salin No. Rekening
                        </button>
                    </div>
                @empty
                    <div class="gift-card">
                        <div class="gift-bank-name">Bank Central Asia (BCA)</div>
                        <div class="gift-acc-number">7310-9821-44</div>
                        <div class="gift-acc-holder">a.n. Kaesang Pangarep</div>
                        <button type="button" class="btn-copy-acc" onclick="copyToClipboard('7310982144', 'Nomor rekening BCA berhasil disalin!')">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                            Salin No. Rekening
                        </button>
                    </div>

                    <div class="gift-card">
                        <div class="gift-bank-name">Bank Mandiri</div>
                        <div class="gift-acc-number">1370-0199-8821</div>
                        <div class="gift-acc-holder">a.n. Erina Sofia Gudono</div>
                        <button type="button" class="btn-copy-acc" onclick="copyToClipboard('137001998821', 'Nomor rekening Mandiri berhasil disalin!')">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>
                            Salin No. Rekening
                        </button>
                    </div>

                    <div class="gift-card">
                        <div class="gift-bank-name">Kado Fisik</div>
                        <p style="font-size: 0.84rem; color: var(--git-muted); margin: 8px 0 14px; line-height: 1.5;">
                            Jl. Kutai Utara No. 25, Sumber, Kec. Banjarsari, Kota Surakarta, Jawa Tengah 57138 (u.p. Kaesang Pangarep)
                        </p>
                        <button type="button" class="btn-copy-acc" onclick="copyToClipboard('Jl. Kutai Utara No. 25, Sumber, Kec. Banjarsari, Kota Surakarta, Jawa Tengah 57138 (u.p. Kaesang Pangarep)', 'Alamat kado fisik berhasil disalin!')">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Salin Alamat Kirim
                        </button>
                    </div>
                @endforelse
            </section>
            @endif

            {{-- SECTION 8: RSVP --}}
            <section class="inv-section">
                <div class="section-header-tag">Konfirmasi Kehadiran</div>
                <h2 class="section-header-title">RSVP</h2>
                <div class="section-header-divider"></div>

                <div class="rsvp-form-card">
                    <form id="rsvpForm" method="POST" action="{{ $rsvpAction }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="rsvpName">Nama Tamu</label>
                            <input type="text" id="rsvpName" name="name" class="form-control" value="{{ $guestName }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="rsvpAttendance">Konfirmasi Kehadiran</label>
                            <select id="rsvpAttendance" name="attendance_status" class="form-control" required>
                                <option value="attending">Hadir</option>
                                <option value="tentative">Masih Ragu-ragu</option>
                                <option value="not_attending">Maaf, Tidak Bisa Hadir</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="rsvpGuestsCount">Jumlah Tamu Hadir</label>
                            <input type="number" id="rsvpGuestsCount" name="guest_count" class="form-control" min="1" max="5" value="1" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="rsvpNotes">Pesan / Catatan</label>
                            <textarea id="rsvpNotes" name="notes" class="form-control" rows="3" placeholder="Tuliskan ucapan atau catatan untuk kedua mempelai..."></textarea>
                        </div>
                        <button type="submit" id="btnSubmitRsvp" class="btn-submit-primary">
                            Kirim Konfirmasi
                        </button>
                    </form>
                </div>
            </section>

            {{-- SECTION 9: KIND WORDS (DOA & UCAPAN) --}}
            <section class="inv-section">
                <div class="section-header-tag">Doa &amp; Harapan</div>
                <h2 class="section-header-title">Kind Words</h2>
                <div class="section-header-divider"></div>
                <p style="text-align: center; font-size: 0.88rem; color: var(--git-muted); margin-bottom: 24px;">
                    Silakan kirimkan doa dan ucapan yang tulus untuk mengiringi langkah kami:
                </p>

                <div class="rsvp-form-card">
                    <form id="wishesForm" method="POST" action="{{ $wishAction }}">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="wishName">Nama Anda</label>
                            <input type="text" id="wishName" name="sender_name" class="form-control" value="{{ $guestName }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="wishMessage">Doa &amp; Ucapan</label>
                            <textarea id="wishMessage" name="message" class="form-control" rows="3" placeholder="Tuliskan doa restu yang tulus di sini..." required></textarea>
                        </div>
                        <button type="submit" id="btnSubmitWish" class="btn-submit-primary">
                            Kirim Doa Restu
                        </button>
                    </form>

                    {{-- Wishes List --}}
                    <div class="wishes-list" id="wishesContainer">
                        @forelse($wishes as $wish)
                            <div class="wish-item-card">
                                <div class="wish-sender-name">{{ $wish->sender_name }}</div>
                                <p class="wish-message-body">{{ $wish->message }}</p>
                                <div class="wish-time-ago">{{ $wish->created_at?->diffForHumans() ?? 'Baru saja' }}</div>
                            </div>
                        @empty
                            @if($isDemoMode)
                            <div class="wish-item-card" id="emptyWishCard">
                                <div class="wish-sender-name">Keluarga Besar Ragnala</div>
                                <p class="wish-message-body">Selamat berbahagia untuk Kaesang &amp; Erina! Semoga menjadi keluarga yang sakinah, mawaddah, warahmah, serta senantiasa dilimpahi keberkahan dan kebahagiaan abadi.</p>
                                <div class="wish-time-ago">Doa Utama</div>
                            </div>
                            @else
                            <div class="wish-item-card" id="emptyWishCard" style="text-align:center;">
                                <p class="wish-message-body">Jadilah yang pertama mengirimkan doa restu.</p>
                            </div>
                            @endif
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- SECTION 10: PENUTUP & WATERMARK INVITATION BY RAGNALA --}}
            <section class="inv-section" style="padding-bottom: 20px; text-align: center;">
                <p style="font-size: 0.88rem; color: var(--git-muted); line-height: 1.6; margin-bottom: 20px;">
                    Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i sekalian,<br>kami mengucapkan terima kasih yang sebesar-besarnya.
                </p>
                <div style="font-family: var(--git-font-script); font-size: 2.8rem; color: var(--git-primary); margin-bottom: 30px;">
                    <span data-live="groom-call">{{ $groomCall }}</span>@if($groomCall !== '' && $brideCall !== '') &amp; @endif<span data-live="bride-call">{{ $brideCall }}</span>
                </div>

                {{-- Official Invitation by Ragnala Footer Component --}}
                <x-invitation-footer brandName="Invitation by Ragnala" />
            </section>

        </div>{{-- end .invitation-body-content --}}

    </main>

    {{-- FLOATING MUSIC BUTTON (MOBILE) --}}
    <button type="button" id="btnAudioToggle" class="audio-toggle-btn" aria-label="Putar Musik">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
    </button>

    {{-- FLOATING STUDIO KREASI BUTTON (MOBILE) --}}
    <button type="button" class="mobile-kreasi-pill btn-open-kreasi" aria-label="Buka Studio Kreasi">
        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
        Studio Kreasi
    </button>

    {{-- STUDIO KREASI DRAWER (LIVE INTERACTIVE PLAYGROUND) --}}
    <div id="kreasiBackdrop" class="studio-kreasi-backdrop"></div>
    <aside id="kreasiPanel" class="studio-kreasi-panel" aria-label="Studio Kreasi Sandbox">
        {{-- Header --}}
        <div class="kreasi-header">
            <div class="kreasi-header-title">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span>Studio Kreasi</span>
                <span class="kreasi-header-badge">Sandbox</span>
            </div>
            <button type="button" id="btnCloseKreasi" class="kreasi-close-btn" aria-label="Tutup Studio Kreasi">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Tabs Bar --}}
        <div class="kreasi-tabs-bar" role="tablist">
            <button type="button" class="kreasi-tab-btn is-active" data-tab="tabMempelai" role="tab">Mempelai</button>
            <button type="button" class="kreasi-tab-btn" data-tab="tabFoto" role="tab">Foto Media</button>
            <button type="button" class="kreasi-tab-btn" data-tab="tabTamu" role="tab">Tamu &amp; Kutipan</button>
        </div>

        {{-- Body --}}
        <div class="kreasi-body">
            {{-- TAB 1: MEMPELAI --}}
            <div id="tabMempelai" class="kreasi-tab-content" role="tabpanel">
                <div class="kreasi-group-title">Mempelai Pria (Groom)</div>
                <div class="kreasi-field">
                    <label for="skGroomCall" class="kreasi-label">Nama Panggilan Pria</label>
                    <input type="text" id="skGroomCall" class="kreasi-input" value="{{ $groomCall }}">
                </div>
                <div class="kreasi-field">
                    <label for="skGroomFull" class="kreasi-label">Nama Lengkap &amp; Gelar Pria</label>
                    <input type="text" id="skGroomFull" class="kreasi-input" value="{{ $groomFull }}">
                </div>
                <div class="kreasi-field">
                    <label for="skGroomParents" class="kreasi-label">Nama Orang Tua Pria</label>
                    <input type="text" id="skGroomParents" class="kreasi-input" value="{{ $groomParentsText }}">
                </div>

                <div class="kreasi-group-title" style="margin-top: 24px;">Mempelai Wanita (Bride)</div>
                <div class="kreasi-field">
                    <label for="skBrideCall" class="kreasi-label">Nama Panggilan Wanita</label>
                    <input type="text" id="skBrideCall" class="kreasi-input" value="{{ $brideCall }}">
                </div>
                <div class="kreasi-field">
                    <label for="skBrideFull" class="kreasi-label">Nama Lengkap &amp; Gelar Wanita</label>
                    <input type="text" id="skBrideFull" class="kreasi-input" value="{{ $brideFull }}">
                </div>
                <div class="kreasi-field">
                    <label for="skBrideParents" class="kreasi-label">Nama Orang Tua Wanita</label>
                    <input type="text" id="skBrideParents" class="kreasi-input" value="{{ $brideParentsText }}">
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
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Foto diproses langsung di memori browser Anda (tidak diunggah ke server / database).</span>
                </div>
            </div>

            {{-- TAB 3: TAMU & KUTIPAN --}}
            <div id="tabTamu" class="kreasi-tab-content" role="tabpanel" style="display: none;">
                <div class="kreasi-field">
                    <label for="skGuestName" class="kreasi-label">Nama Tamu Kehormatan</label>
                    <input type="text" id="skGuestName" class="kreasi-input" value="{{ $guestName }}">
                    <div class="kreasi-file-tip">Uji bagaimana nama tamu Anda tampil di kartu amplop pembuka dan section kehormatan.</div>
                </div>

                <div class="kreasi-field" style="margin-top: 20px;">
                    <label for="skQuoteText" class="kreasi-label">Kutipan Ayat / Doa</label>
                    <textarea id="skQuoteText" rows="4" class="kreasi-input" style="height: auto; resize: vertical;">{{ $quoteContentText }}</textarea>
                </div>

                <div class="kreasi-field">
                    <label for="skQuoteRef" class="kreasi-label">Referensi Kutipan</label>
                    <input type="text" id="skQuoteRef" class="kreasi-input" value="{{ $quoteRefText }}">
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

    {{-- LIGHTBOX MODAL --}}
    <div id="galleryLightbox" class="gallery-lightbox" onclick="closeLightbox(event)">
        <button type="button" class="lightbox-close-btn" onclick="closeLightbox(event)" aria-label="Tutup Galeri">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="lightbox-img-wrapper">
            <img id="lightboxTarget" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1 1'%3E%3C/svg%3E" alt="Pratinjau Foto">
        </div>
    </div>

    {{-- TOAST NOTIFICATION --}}
    <div id="toastNotify" class="toast-notify" role="alert" aria-live="polite">Nomor rekening berhasil disalin!</div>

    {{-- SCRIPTS --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bgMusic = document.getElementById('bgMusic');
            const btnOpen = document.getElementById('btnOpenInvitation');
            const coverGate = document.getElementById('coverGate');
            const introVideo = document.getElementById('introVideo');
            const stickyTop = document.getElementById('gitStickyTop');
            const stickyBottom = document.getElementById('gitStickyBottom');
            const guestSection = document.getElementById('guestSection');
            const btnAudio = document.getElementById('btnAudioToggle');
            const btnDesktopMusic = document.getElementById('btnDesktopMusic');
            const desktopMusicText = document.getElementById('desktopMusicText');
            const toast = document.getElementById('toastNotify');

            let isPlaying = false;
            let autoScrollTimer = null;
            let hasAutoScrolled = false;

            // ── Sticky Botanical Ornaments Toggle (Active from Section 1 to Bottom)
            function updateStickyFrames() {
                if (!guestSection || !stickyTop || !stickyBottom) return;
                const rect = guestSection.getBoundingClientRect();
                if (rect.top <= window.innerHeight * 0.8) {
                    stickyTop.classList.add('is-active');
                    stickyBottom.classList.add('is-active');
                } else {
                    stickyTop.classList.remove('is-active');
                    stickyBottom.classList.remove('is-active');
                }
            }

            window.addEventListener('scroll', updateStickyFrames, { passive: true });
            window.addEventListener('resize', updateStickyFrames, { passive: true });
            updateStickyFrames();

            // Audio Player Controls
            function updateAudioUI(playing) {
                isPlaying = playing;
                if (playing) {
                    if (btnAudio) btnAudio.classList.add('spinning');
                    if (btnDesktopMusic) btnDesktopMusic.classList.add('spinning');
                    if (desktopMusicText) desktopMusicText.textContent = 'Jeda Simfoni';
                } else {
                    if (btnAudio) btnAudio.classList.remove('spinning');
                    if (btnDesktopMusic) btnDesktopMusic.classList.remove('spinning');
                    if (desktopMusicText) desktopMusicText.textContent = 'Putar Simfoni';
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

                if (stickyTop) stickyTop.classList.add('is-active');
                if (stickyBottom) stickyBottom.classList.add('is-active');

                const target = document.getElementById('guestSection');
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            };

            // Cancel timer if user manually scrolls or touches before 5s
            window.addEventListener('wheel', function () {
                hasAutoScrolled = true;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);
            }, { passive: true });

            window.addEventListener('touchmove', function () {
                hasAutoScrolled = true;
                if (autoScrollTimer) clearTimeout(autoScrollTimer);
            }, { passive: true });

            // Buka Undangan Action
            if (btnOpen) {
                btnOpen.addEventListener('click', function () {
                    // 1. Play background music
                    playAudio();

                    // 2. Unlock scrolling
                    document.body.classList.remove('is-locked');

                    // 3. Open cover gate
                    if (coverGate) {
                        coverGate.classList.add('is-opened');
                    }

                    // 4. Play welcoming motion video from start
                    if (introVideo) {
                        introVideo.currentTime = 0;
                        introVideo.play().catch(e => console.warn('Video auto-play:', e));
                    }

                    // Ensure initial view starts at top of welcoming video
                    window.scrollTo({ top: 0, behavior: 'instant' });

                    // 5. Play video for 8 seconds (extended +3s), then smooth scroll down to Section 1 (#guestSection)
                    hasAutoScrolled = false;
                    if (autoScrollTimer) clearTimeout(autoScrollTimer);
                    autoScrollTimer = setTimeout(() => {
                        window.autoScrollToGuest();
                    }, 8000);
                });
            }

            // Countdown Timer
            const countdownEl = document.getElementById('countdownGrid');
            if (countdownEl) {
                const targetIso = countdownEl.getAttribute('data-target');
                const targetDate = new Date(targetIso).getTime();

                function updateCountdown() {
                    const now = new Date().getTime();
                    const diff = targetDate - now;

                    if (diff <= 0) {
                        document.getElementById('cdDays').textContent = '00';
                        document.getElementById('cdHours').textContent = '00';
                        document.getElementById('cdMinutes').textContent = '00';
                        document.getElementById('cdSeconds').textContent = '00';
                        return;
                    }

                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                    document.getElementById('cdDays').textContent = String(days).padStart(2, '0');
                    document.getElementById('cdHours').textContent = String(hours).padStart(2, '0');
                    document.getElementById('cdMinutes').textContent = String(minutes).padStart(2, '0');
                    document.getElementById('cdSeconds').textContent = String(seconds).padStart(2, '0');
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);
            }

            // RSVP AJAX Submit
            const rsvpForm = document.getElementById('rsvpForm');
            if (rsvpForm) {
                rsvpForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnSubmitRsvp');
                    btn.disabled = true;
                    btn.textContent = 'Mengirim...';

                    const formData = new FormData(rsvpForm);
                    fetch(rsvpForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        showToast(data.message || 'Konfirmasi kehadiran Anda berhasil dikirim. Terima kasih!');
                        btn.textContent = 'Terkirim ✓';
                    })
                    .catch(() => {
                        showToast('Konfirmasi Anda telah dicatat. Terima kasih!');
                        btn.textContent = 'Terkirim ✓';
                    })
                    .finally(() => {
                        setTimeout(() => {
                            btn.disabled = false;
                            btn.textContent = 'Kirim Konfirmasi';
                        }, 3000);
                    });
                });
            }

            // Wishes AJAX Submit
            const wishesForm = document.getElementById('wishesForm');
            if (wishesForm) {
                wishesForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnSubmitWish');
                    btn.disabled = true;
                    btn.textContent = 'Mengirim...';

                    const formData = new FormData(wishesForm);
                    fetch(wishesForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        showToast(data.message || 'Doa restu Anda berhasil dikirim!');
                        appendWishItem(formData.get('sender_name'), formData.get('message'));
                        wishesForm.reset();
                    })
                    .catch(() => {
                        showToast('Doa restu Anda berhasil dikirim!');
                        appendWishItem(formData.get('sender_name'), formData.get('message'));
                        wishesForm.reset();
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.textContent = 'Kirim Doa Restu';
                    });
                });
            }

            function appendWishItem(name, msg) {
                const container = document.getElementById('wishesContainer');
                if (!container) return;
                const card = document.createElement('div');
                card.className = 'wish-item-card';
                card.innerHTML = `
                    <div class="wish-sender-name">${escapeHtml(name)}</div>
                    <p class="wish-message-body">${escapeHtml(msg)}</p>
                    <div class="wish-time-ago">Baru saja</div>
                `;
                container.prepend(card);
            }

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }

            // Studio Kreasi Logic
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

            // Reset Kreasi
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

                    // Re-trigger live updates
                    ['skGroomCall', 'skGroomFull', 'skGroomParents', 'skBrideCall', 'skBrideFull', 'skBrideParents', 'skGuestName', 'skQuoteText', 'skQuoteRef'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.dispatchEvent(new Event('input'));
                    });

                    // Reset photos
                    document.querySelectorAll('[data-live-src="groom-photo"]').forEach(img => img.src = @json($groomPhoto));
                    document.querySelectorAll('[data-live-src="bride-photo"]').forEach(img => img.src = @json($bridePhoto));

                    showToast('Data Studio Kreasi dikembalikan ke setelan awal.');
                });
            }
        });

        // Global Utility Functions
        function copyToClipboard(text, successMsg) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    showToast(successMsg);
                }).catch(() => {
                    fallbackCopy(text, successMsg);
                });
            } else {
                fallbackCopy(text, successMsg);
            }
        }

        function fallbackCopy(text, successMsg) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try {
                document.execCommand('copy');
                showToast(successMsg);
            } catch (err) {
                showToast('Gagal menyalin teks');
            }
            document.body.removeChild(ta);
        }

        function showToast(msg) {
            const toast = document.getElementById('toastNotify');
            if (!toast) return;
            toast.textContent = msg;
            toast.classList.add('is-show');
            setTimeout(() => {
                toast.classList.remove('is-show');
            }, 3000);
        }

        // Lightbox
        function openLightbox(src) {
            const lb = document.getElementById('galleryLightbox');
            const target = document.getElementById('lightboxTarget');
            if (!lb || !target) return;
            target.src = src;
            lb.classList.add('is-open');
        }

        function closeLightbox(e) {
            const lb = document.getElementById('galleryLightbox');
            if (!lb) return;
            if (e.target.id === 'galleryLightbox' || e.target.closest('.lightbox-close-btn')) {
                lb.classList.remove('is-open');
            }
        }
    </script>
</body>
</html>
