@php
    $maleChild   = $couple->firstWhere('gender', 'male');
    $femaleChild = $couple->firstWhere('gender', 'female');
    $hasData = fn ($c) => $c && (trim((string) $c->full_name) !== '' || trim((string) $c->call_name) !== '' || trim((string) $c->photo_url) !== '' || trim((string) $c->father_name) !== '' || trim((string) $c->mother_name) !== '');
    $child = $hasData($maleChild) ? $maleChild : ($hasData($femaleChild) ? $femaleChild : $couple->first());

    $isDemoMode = ! empty($isDemo);
    $guestName  = $guest?->name ?? ($demoGuestName ?? request()->query('to') ?? request()->query('code') ?? 'Tamu Undangan');
    $firstEvent = $events->first();
    $mainEventDate = $firstEvent?->event_date ? \Carbon\Carbon::parse($firstEvent->event_date)->format('Y-m-d') : ($isDemoMode ? '2026-12-27' : '');
    $mainEventTime = $firstEvent?->start_time ? \Carbon\Carbon::parse($firstEvent->start_time)->format('H:i') : ($isDemoMode ? '09:30' : '08:00');

    $rsvpRoute = $isDemoMode
        ? route('template.demo.rsvp', $invitation->slug ?? 'khitanan-2')
        : route('invitation.rsvp', $invitation->slug);
    $wishRoute = $isDemoMode
        ? route('template.demo.wish', $invitation->slug ?? 'khitanan-2')
        : route('invitation.wish', $invitation->slug);

    $childCall   = $child?->call_name ?: ($isDemoMode ? 'Danish' : '');
    $childFull   = $child?->full_name ?: ($isDemoMode ? 'Danish Farhan Al-Ghifari' : '');
    $childOrder  = $child?->order_text ?: ($isDemoMode ? 'Putra kedua dari' : '');
    $childFather = $child?->father_name ?: ($isDemoMode ? 'Bpk. Ir. Rizky Darmawan' : '');
    $childMother = $child?->mother_name ?: ($isDemoMode ? 'Ibu dr. Nabila Putri' : '');
    $parentsDisplay = trim(implode(' & ', array_filter([$childFather, $childMother])));

    $rawChildPhoto = $child?->photo_url ?? '';
    $childPhoto = $rawChildPhoto !== ''
        ? ((str_starts_with($rawChildPhoto, 'http://') || str_starts_with($rawChildPhoto, 'https://') || str_starts_with($rawChildPhoto, '/'))
            ? $rawChildPhoto
            : asset('storage/' . ltrim($rawChildPhoto, '/')))
        : ($isDemoMode ? asset('templates/khitanan-2/child-portrait.svg') : '');

    $rawCover = $invitation->cover_photo ?? '';
    $coverPhoto = $rawCover !== ''
        ? ((str_starts_with($rawCover, 'http://') || str_starts_with($rawCover, 'https://') || str_starts_with($rawCover, '/'))
            ? $rawCover
            : asset('storage/' . ltrim($rawCover, '/')))
        : asset('templates/khitanan-2/cover-desktop.svg');

    $quoteContentText = $invitation->quote_content ?: ($isDemoMode ? 'Ya Allah, anugerahkanlah kepada putra kami keberanian, keteguhan iman, kesehatan paripurna, serta hati yang senantiasa mencintai Al-Qur\'an dan berbakti kepada kedua orang tuanya.' : '');
    $quoteRefText     = $invitation->quote_title ?: ($isDemoMode ? 'Doa Tasyakuran Khitan' : '');

    $rawMusic = $invitation->music_url ?? '';
    $bgMusic = $rawMusic !== ''
        ? ((str_starts_with($rawMusic, 'http://') || str_starts_with($rawMusic, 'https://') || str_starts_with($rawMusic, '/'))
            ? $rawMusic
            : asset('storage/' . ltrim($rawMusic, '/')))
        : asset('templates/khitanan-2/bg-sound.mp3');

    $primaryEvent = $events->firstWhere('is_main_event', true) ?? $firstEvent;
    $pageTitle = $invitation->title ?: ($isDemoMode ? 'Walimatul Khitan Ananda Danish' : 'Undangan Walimatul Khitan');
    $calendarTitle = urlencode($pageTitle);
    $calendarLocation = urlencode(trim(($primaryEvent?->location_name ?? '') . ' ' . ($primaryEvent?->location_address ?? '')));
    $calStart = $mainEventDate !== '' ? \Carbon\Carbon::parse($mainEventDate . ' ' . $mainEventTime) : null;
    $calEnd = $calStart ? (clone $calStart)->addHours(3) : null;
    $calendarDates = $calStart ? ($calStart->format('Ymd\THis') . '/' . $calEnd->format('Ymd\THis')) : '';
    $googleCalUrl = $calendarDates !== ''
        ? "https://www.google.com/calendar/render?action=TEMPLATE&text={$calendarTitle}&dates={$calendarDates}&location={$calendarLocation}&details=" . urlencode("Undangan Walimatul Khitan: {$pageTitle}")
        : '';

    $livestreamUrl = $invitation->custom_config['livestream_url'] ?? null;
    $highlightVideoUrl = $invitation->custom_config['prewedding_video_url'] ?? null;
    $resolveYoutubeEmbed = function (?string $url): ?string {
        if (! $url) {
            return null;
        }
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([A-Za-z0-9_-]{11})/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        return null;
    };
    $embedVideoUrl = $resolveYoutubeEmbed($livestreamUrl ?: $highlightVideoUrl);
@endphp
<!DOCTYPE html>
<html lang="id" class="is-locked">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="Undangan Digital Walimatul Khitan — {{ $pageTitle }}">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="Dengan memohon rahmat dan ridho Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara tasyakuran khitanan putra kami.">
    <meta property="og:image" content="{{ $coverPhoto }}">
    <meta property="og:type" content="website">

    <!-- Google Fonts: Cinzel, Plus Jakarta Sans & Amiri -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cinzel:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ── DESIGN TOKENS: ROYAL SAPPHIRE SANCTUARY & CHAMPAGNE GOLD ─── */
        :root {
            --kh2-navy: #122645;
            --kh2-navy-deep: #081426;
            --kh2-navy-mid: #1d3c6b;
            --kh2-gold: #d4a553;
            --kh2-gold-light: #f1d58a;
            --kh2-ivory: #f6f9fc;
            --kh2-ivory-alt: #eaf0f8;
            --kh2-card: #ffffff;
            --kh2-text: #16243b;
            --kh2-muted: #51627c;
            --kh2-display: 'Cinzel', Georgia, serif;
            --kh2-arabic: 'Amiri', Georgia, serif;
            --kh2-sans: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --kh2-frame-w: 480px;
        }

        :where(*, *::before, *::after) {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background-color: var(--kh2-navy-deep);
        }

        html {
            scroll-behavior: smooth;
        }

        html.is-locked,
        html.is-locked body {
            overflow: hidden !important;
            height: 100vh !important;
        }

        body {
            font-family: var(--kh2-sans);
            color: var(--kh2-text);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        :where(a:any-link, button, input, select, textarea):focus-visible {
            outline: 3px solid var(--kh2-gold-light);
            outline-offset: 3px;
        }

        /* ── SPLIT-SCREEN SHELL ARCHITECTURE ─────────────────────────── */
        .kh2-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            position: relative;
        }

        .kh2-desktop-showcase {
            display: none;
        }

        @media (min-width: 1024px) {
            .kh2-desktop-showcase {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                position: fixed;
                top: 0;
                left: 0;
                width: calc(100% - var(--kh2-frame-w));
                height: 100vh;
                overflow: hidden;
                z-index: 10;
                padding: 44px 56px;
                color: #ffffff;
                background-color: var(--kh2-navy-deep);
            }
        }

        .kh2-desktop-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            z-index: 0;
            filter: brightness(0.84);
        }

        .kh2-desktop-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                radial-gradient(circle at 22% 28%, rgba(212, 165, 83, 0.22) 0%, transparent 50%),
                linear-gradient(125deg, rgba(8, 20, 38, 0.92) 0%, rgba(18, 38, 69, 0.70) 58%, rgba(8, 20, 38, 0.90) 100%);
        }

        .kh2-desktop-border {
            position: absolute;
            inset: 22px;
            border: 1px solid rgba(212, 165, 83, 0.28);
            border-radius: 26px;
            z-index: 2;
            pointer-events: none;
        }

        .kh2-desktop-top,
        .kh2-desktop-center,
        .kh2-desktop-bottom {
            position: relative;
            z-index: 3;
        }

        .kh2-desktop-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .kh2-desktop-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: rgba(8, 20, 38, 0.72);
            border: 1px solid rgba(212, 165, 83, 0.44);
            color: var(--kh2-gold-light);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
        }

        .kh2-desktop-center {
            max-width: 560px;
        }

        .kh2-desktop-arabic {
            font-family: var(--kh2-arabic);
            font-size: 1.95rem;
            color: var(--kh2-gold-light);
            margin-bottom: 10px;
        }

        .kh2-desktop-subtitle {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: #c8dcf2;
            margin-bottom: 10px;
        }

        .kh2-desktop-title {
            font-family: var(--kh2-display);
            font-size: clamp(2.3rem, 3.3vw, 3.4rem);
            font-weight: 600;
            line-height: 1.12;
            color: #ffffff;
            margin: 0 0 18px;
            text-shadow: 0 8px 26px rgba(0, 0, 0, 0.4);
        }

        .kh2-desktop-quote {
            font-size: 0.95rem;
            line-height: 1.75;
            color: rgba(246, 249, 252, 0.92);
            border-inline-start: 2px solid var(--kh2-gold);
            padding-inline-start: 16px;
            margin: 0 0 10px;
        }

        .kh2-desktop-quote-ref {
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--kh2-gold-light);
            padding-inline-start: 18px;
        }

        .kh2-desktop-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .kh2-desktop-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .desktop-kreasi-pill,
        .kh2-desktop-music-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-block-size: 40px;
            padding: 10px 18px;
            border-radius: 999px;
            border: 1px solid rgba(212, 165, 83, 0.5);
            background: rgba(8, 20, 38, 0.8);
            color: var(--kh2-ivory);
            font-family: var(--kh2-sans);
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            backdrop-filter: blur(10px);
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .desktop-kreasi-pill {
            background: linear-gradient(135deg, var(--kh2-gold) 0%, #b38330 100%);
            color: var(--kh2-navy-deep);
            border-color: var(--kh2-gold-light);
        }

        .desktop-kreasi-pill:hover:not(:disabled),
        .kh2-desktop-music-pill:hover:not(:disabled) {
            transform: translateY(-2px);
        }

        /* Mobile Frame */
        .kh2-mobile-frame {
            width: 100%;
            min-height: 100vh;
            background-color: var(--kh2-ivory);
            position: relative;
            overflow-x: hidden;
        }

        @media (min-width: 1024px) {
            .kh2-mobile-frame {
                width: var(--kh2-frame-w);
                margin-inline-start: auto;
                box-shadow: -15px 0 35px rgba(0, 0, 0, 0.45);
                border-inline-start: 1px solid rgba(212, 165, 83, 0.22);
            }
        }

        /* Sticky Celestial Star Ornament */
        .kh2-sticky-ornament {
            position: sticky;
            top: 0;
            z-index: 80;
            pointer-events: none;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0 14px;
            margin-block-end: -68px;
            height: 68px;
        }

        .kh2-star-ornament {
            width: 48px;
            height: 68px;
            filter: drop-shadow(0 6px 12px rgba(8, 20, 38, 0.2));
        }

        @media (prefers-reduced-motion: no-preference) {
            .kh2-ornament-drift {
                transform-origin: top center;
                animation: kh2Drift 6s ease-in-out infinite alternate;
            }
            @keyframes kh2Drift {
                0% { transform: rotate(-2.5deg); }
                100% { transform: rotate(2.5deg); }
            }
        }

        /* Fixed Cover Gate */
        .kh2-cover-gate {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            text-align: center;
            padding: 34px 24px 38px;
            color: var(--kh2-ivory);
            background-color: var(--kh2-navy-deep);
            overflow: hidden;
            transition: opacity 0.65s ease, transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.65s;
        }

        @media (min-width: 1024px) {
            .kh2-cover-gate {
                left: auto;
                right: 0;
                width: var(--kh2-frame-w);
            }
        }

        .kh2-cover-gate.is-opened {
            opacity: 0;
            transform: translateY(-28px);
            visibility: hidden;
            pointer-events: none;
        }

        .kh2-gate-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.38;
            z-index: 0;
        }

        .kh2-gate-gradient {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 50% 28%, rgba(212, 165, 83, 0.26) 0%, transparent 58%),
                linear-gradient(180deg, rgba(8, 20, 38, 0.90) 0%, rgba(18, 38, 69, 0.84) 55%, rgba(8, 20, 38, 0.96) 100%);
            z-index: 1;
        }

        .kh2-gate-arch {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            border: 1px solid rgba(212, 165, 83, 0.42);
            border-radius: 26px;
            padding: 32px 22px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.04) 0%, rgba(8, 20, 38, 0.45) 100%);
        }

        .kh2-gate-badge {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--kh2-gold-light);
        }

        .kh2-gate-title {
            font-family: var(--kh2-display);
            font-size: 2.1rem;
            font-weight: 600;
            line-height: 1.15;
            color: #ffffff;
            margin: 10px 0 8px;
        }

        .kh2-gate-sub {
            font-family: var(--kh2-arabic);
            font-size: 1.35rem;
            color: var(--kh2-gold-light);
        }

        .kh2-gate-guest-box {
            width: 100%;
            max-width: 320px;
            padding: 16px 20px;
            border-radius: 18px;
            background: rgba(8, 20, 38, 0.75);
            border: 1px solid rgba(212, 165, 83, 0.44);
            backdrop-filter: blur(8px);
        }

        .kh2-gate-guest-label {
            font-size: 0.74rem;
            color: rgba(246, 249, 252, 0.78);
            margin-bottom: 4px;
        }

        .kh2-gate-guest-name {
            font-family: var(--kh2-display);
            font-size: 1.28rem;
            font-weight: 700;
            color: var(--kh2-gold-light);
            word-break: break-word;
        }

        .kh2-open-btn {
            margin-top: 16px;
            min-block-size: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 28px;
            border-radius: 999px;
            border: 1px solid var(--kh2-gold-light);
            background: linear-gradient(135deg, var(--kh2-gold) 0%, #b7852f 100%);
            color: var(--kh2-navy-deep);
            font-family: var(--kh2-sans);
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.35);
            transition: transform 0.2s ease;
        }

        .kh2-open-btn:hover:not(:disabled) {
            transform: translateY(-2px);
        }

        /* Sections */
        .kh2-section {
            padding: 56px 24px;
            position: relative;
        }

        .kh2-section-alt {
            background-color: var(--kh2-ivory-alt);
        }

        .kh2-section-sapphire {
            background: linear-gradient(165deg, var(--kh2-navy) 0%, var(--kh2-navy-deep) 100%);
            color: var(--kh2-ivory);
        }

        .kh2-section-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .kh2-tagline {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--kh2-navy-mid);
            background: rgba(18, 38, 69, 0.08);
            border: 1px solid rgba(18, 38, 69, 0.18);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .kh2-section-sapphire .kh2-tagline {
            color: var(--kh2-gold-light);
            background: rgba(246, 249, 252, 0.08);
            border-color: rgba(212, 165, 83, 0.42);
        }

        .kh2-title {
            font-family: var(--kh2-display);
            font-size: 1.75rem;
            font-weight: 600;
            line-height: 1.2;
            color: var(--kh2-navy);
            margin: 0;
        }

        .kh2-section-sapphire .kh2-title {
            color: var(--kh2-ivory);
        }

        .kh2-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 14px auto 0;
            max-width: 220px;
        }

        .kh2-divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--kh2-gold), transparent);
        }

        /* Guest Card (#guestSection - MANDATORY FIRST) */
        .kh2-guest-card {
            background: linear-gradient(180deg, #ffffff 0%, #f7faff 100%);
            border: 1px solid rgba(18, 38, 69, 0.16);
            border-top: 4px solid var(--kh2-gold);
            border-radius: 26px;
            padding: 30px 22px;
            text-align: center;
            box-shadow: 0 18px 36px rgba(18, 38, 69, 0.08);
        }

        .kh2-guest-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 999px;
            background: var(--kh2-navy);
            color: var(--kh2-gold-light);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .kh2-guest-name-display {
            font-family: var(--kh2-display);
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--kh2-navy);
            line-height: 1.25;
            margin: 6px 0 12px;
            word-break: break-word;
        }

        .kh2-guest-note {
            font-size: 0.88rem;
            color: var(--kh2-muted);
            line-height: 1.7;
            margin: 0;
        }

        /* Hero Section */
        .kh2-arabic-bismillah {
            font-family: var(--kh2-arabic);
            font-size: 1.9rem;
            color: var(--kh2-gold-light);
            text-align: center;
            margin-bottom: 8px;
        }

        .kh2-hero-name {
            font-family: var(--kh2-display);
            font-size: 2.05rem;
            font-weight: 600;
            line-height: 1.18;
            text-align: center;
            color: #ffffff;
            margin: 0 0 18px;
        }

        .kh2-quote-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(212, 165, 83, 0.36);
            border-radius: 20px;
            padding: 22px 20px;
            text-align: center;
            margin-bottom: 24px;
        }

        .kh2-quote-text {
            font-size: 0.92rem;
            line-height: 1.75;
            color: rgba(246, 249, 252, 0.95);
            font-style: italic;
            margin: 0 0 10px;
        }

        .kh2-quote-ref {
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--kh2-gold-light);
        }

        .kh2-countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-top: 16px;
        }

        .kh2-cd-item {
            background: rgba(8, 20, 38, 0.75);
            border: 1px solid rgba(212, 165, 83, 0.42);
            border-radius: 16px;
            padding: 12px 6px;
            text-align: center;
        }

        .kh2-cd-num {
            display: block;
            font-family: var(--kh2-display);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--kh2-gold-light);
            line-height: 1.1;
        }

        .kh2-cd-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(246, 249, 252, 0.8);
        }

        .kh2-cal-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-block-size: 42px;
            gap: 8px;
            margin-top: 22px;
            padding: 10px 22px;
            border-radius: 999px;
            border: 1px solid var(--kh2-gold-light);
            background: rgba(212, 165, 83, 0.18);
            color: var(--kh2-gold-light);
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
        }

        /* Child Profile Card */
        .kh2-child-card {
            background: var(--kh2-card);
            border: 1px solid rgba(18, 38, 69, 0.16);
            border-radius: 28px;
            padding: 32px 22px;
            text-align: center;
            box-shadow: 0 18px 40px rgba(18, 38, 69, 0.08);
        }

        .kh2-octa-frame {
            width: 224px;
            height: 284px;
            margin: 0 auto 22px;
            border-radius: 28px;
            padding: 7px;
            background: linear-gradient(145deg, var(--kh2-gold), #a67c2e, var(--kh2-navy));
            box-shadow: 0 16px 32px rgba(18, 38, 69, 0.2);
        }

        .kh2-octa-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 22px;
            display: block;
            background: var(--kh2-ivory-alt);
        }

        .kh2-child-call {
            font-family: var(--kh2-display);
            font-size: 2rem;
            font-weight: 700;
            color: var(--kh2-navy);
            line-height: 1.15;
            margin: 0 0 6px;
        }

        .kh2-child-full {
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--kh2-text);
            margin: 0 0 10px;
        }

        .kh2-child-order {
            font-size: 0.84rem;
            color: var(--kh2-muted);
        }

        .kh2-child-parents {
            font-size: 0.94rem;
            font-weight: 700;
            color: var(--kh2-navy-mid);
            margin-top: 4px;
        }

        /* Events */
        .kh2-event-stack {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .kh2-event-card {
            background: var(--kh2-card);
            border: 1px solid rgba(18, 38, 69, 0.14);
            border-top: 4px solid var(--kh2-navy);
            border-radius: 22px;
            padding: 24px 20px;
            text-align: center;
            box-shadow: 0 12px 26px rgba(18, 38, 69, 0.06);
        }

        .kh2-event-title {
            font-family: var(--kh2-display);
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--kh2-navy);
            margin: 0 0 12px;
        }

        .kh2-event-meta {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 0.88rem;
            margin-bottom: 14px;
        }

        .kh2-event-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .kh2-event-address {
            font-size: 0.82rem;
            color: var(--kh2-muted);
            line-height: 1.55;
            margin: 0 0 14px;
        }

        .kh2-dresscode-badge {
            display: inline-block;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--kh2-navy);
            background: rgba(18, 38, 69, 0.08);
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .kh2-map-btn {
            display: inline-flex;
            align-items: center;
            min-block-size: 40px;
            gap: 7px;
            padding: 9px 20px;
            border-radius: 999px;
            background: var(--kh2-navy);
            color: var(--kh2-ivory);
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
        }

        /* Stories */
        .kh2-story-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            border-inline-start: 2px solid rgba(212, 165, 83, 0.6);
            padding-inline-start: 18px;
            margin-inline-start: 6px;
        }

        .kh2-story-card {
            background: var(--kh2-card);
            border: 1px solid rgba(18, 38, 69, 0.12);
            border-radius: 18px;
            padding: 18px;
            position: relative;
        }

        .kh2-story-card::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 22px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--kh2-gold);
            border: 2px solid var(--kh2-ivory);
        }

        .kh2-story-year {
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: #966b1e;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .kh2-story-title {
            font-family: var(--kh2-display);
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--kh2-navy);
            margin: 0 0 6px;
        }

        .kh2-story-text {
            font-size: 0.86rem;
            color: var(--kh2-muted);
            margin: 0;
        }

        /* Gallery */
        .kh2-gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .kh2-gallery-btn {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 5;
            border: 1px solid rgba(212, 165, 83, 0.36);
            border-radius: 16px;
            overflow: hidden;
            padding: 0;
            background: var(--kh2-ivory-alt);
            cursor: pointer;
        }

        .kh2-gallery-btn img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .kh2-gallery-btn:hover img {
            transform: scale(1.04);
        }

        /* Video */
        .kh2-video-frame {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(212, 165, 83, 0.42);
            background: var(--kh2-navy-deep);
        }

        .kh2-video-frame iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Gifts */
        .kh2-gift-stack {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .kh2-gift-card {
            background: linear-gradient(135deg, var(--kh2-navy) 0%, #09172b 100%);
            color: var(--kh2-ivory);
            border: 1px solid rgba(212, 165, 83, 0.45);
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 14px 28px rgba(8, 20, 38, 0.16);
        }

        .kh2-gift-provider {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--kh2-gold-light);
            margin-bottom: 6px;
        }

        .kh2-gift-number {
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #ffffff;
            margin-bottom: 4px;
            word-break: break-word;
        }

        .kh2-gift-holder {
            font-size: 0.86rem;
            color: rgba(246, 249, 252, 0.85);
            margin-bottom: 14px;
        }

        .kh2-copy-btn {
            min-block-size: 38px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid rgba(212, 165, 83, 0.6);
            background: rgba(212, 165, 83, 0.2);
            color: var(--kh2-gold-light);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
        }

        /* Forms */
        .kh2-form-card {
            background: var(--kh2-card);
            border: 1px solid rgba(18, 38, 69, 0.14);
            border-radius: 24px;
            padding: 24px 20px;
            box-shadow: 0 14px 30px rgba(18, 38, 69, 0.06);
        }

        .kh2-form-group {
            margin-bottom: 14px;
            text-align: left;
        }

        .kh2-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--kh2-navy);
            margin-bottom: 6px;
        }

        .kh2-input,
        .kh2-select,
        .kh2-textarea {
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid rgba(18, 38, 69, 0.24);
            background: #ffffff;
            color: var(--kh2-text);
            font-family: var(--kh2-sans);
            font-size: 0.88rem;
        }

        .kh2-submit-btn {
            width: 100%;
            min-block-size: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, var(--kh2-navy) 0%, #09172b 100%);
            color: var(--kh2-ivory);
            font-family: var(--kh2-sans);
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
        }

        .kh2-submit-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .kh2-wishes-feed {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 360px;
            overflow-y: auto;
        }

        .kh2-wish-item {
            background: var(--kh2-card);
            border: 1px solid rgba(18, 38, 69, 0.14);
            border-radius: 16px;
            padding: 14px 16px;
            text-align: left;
        }

        .kh2-wish-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .kh2-wish-author {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--kh2-navy);
        }

        .kh2-wish-badge {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(212, 165, 83, 0.2);
            color: #8f651d;
        }

        .kh2-wish-msg {
            font-size: 0.85rem;
            color: var(--kh2-muted);
            margin: 0;
        }

        /* Closing */
        .kh2-closing {
            text-align: center;
            padding: 52px 24px 44px;
            background: linear-gradient(180deg, var(--kh2-navy) 0%, var(--kh2-navy-deep) 100%);
            color: var(--kh2-ivory);
        }

        .kh2-closing-salam {
            font-family: var(--kh2-display);
            font-size: 1.2rem;
            color: var(--kh2-gold-light);
            margin-bottom: 12px;
        }

        .kh2-closing-text {
            font-size: 0.88rem;
            color: rgba(246, 249, 252, 0.88);
            line-height: 1.7;
            margin: 0 0 20px;
        }

        .kh2-closing-family {
            font-family: var(--kh2-display);
            font-size: 1.18rem;
            font-weight: 700;
            color: #ffffff;
        }

        /* Floating Controls */
        .kh2-floating-controls {
            position: fixed;
            bottom: 20px;
            right: 18px;
            z-index: 900;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }

        .mobile-kreasi-pill {
            min-block-size: 40px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid var(--kh2-gold-light);
            background: linear-gradient(135deg, var(--kh2-gold) 0%, #b7852f 100%);
            color: var(--kh2-navy-deep);
            font-family: var(--kh2-sans);
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(8, 20, 38, 0.35);
            cursor: pointer;
        }

        @media (min-width: 1024px) {
            .mobile-kreasi-pill {
                display: none;
            }
        }

        .kh2-music-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid var(--kh2-gold-light);
            background: rgba(8, 20, 38, 0.88);
            color: var(--kh2-gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
            backdrop-filter: blur(8px);
        }

        @media (prefers-reduced-motion: no-preference) {
            .kh2-music-btn.is-playing svg {
                animation: kh2Spin 8s linear infinite;
            }
            @keyframes kh2Spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
        }

        /* Studio Kreasi Drawer */
        .studio-kreasi-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9990;
            background: rgba(8, 20, 38, 0.65);
            backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .studio-kreasi-backdrop.is-open {
            opacity: 1;
            visibility: visible;
        }

        .studio-kreasi-panel {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: min(100vw, 400px);
            z-index: 9995;
            background: #ffffff;
            color: var(--kh2-text);
            box-shadow: 12px 0 40px rgba(0, 0, 0, 0.32);
            transform: translateX(-100%);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            display: flex;
            flex-direction: column;
        }

        .studio-kreasi-panel.is-open {
            transform: translateX(0);
        }

        .kreasi-header {
            padding: 18px 20px;
            background: linear-gradient(135deg, var(--kh2-navy) 0%, var(--kh2-navy-deep) 100%);
            color: var(--kh2-ivory);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .kreasi-title {
            font-family: var(--kh2-display);
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--kh2-gold-light);
            margin: 0;
        }

        .kreasi-close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid rgba(246, 249, 252, 0.35);
            background: transparent;
            color: #ffffff;
            font-size: 1.2rem;
            cursor: pointer;
        }

        .kreasi-body {
            flex: 1;
            overflow-y: auto;
            padding: 18px 20px;
        }

        .kreasi-note {
            font-size: 0.78rem;
            color: var(--kh2-navy);
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 16px;
        }

        .kreasi-footer {
            padding: 14px 20px;
            border-top: 1px solid rgba(18, 38, 69, 0.14);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            background: var(--kh2-ivory);
        }

        .kreasi-btn-reset {
            min-block-size: 40px;
            padding: 10px 12px;
            border-radius: 999px;
            border: 1px solid rgba(18, 38, 69, 0.28);
            background: #ffffff;
            color: var(--kh2-navy);
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
        }

        .kreasi-btn-use {
            min-block-size: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 999px;
            background: var(--kh2-navy);
            color: var(--kh2-ivory);
            font-size: 0.8rem;
            font-weight: 700;
        }

        /* Native Lightbox Dialog */
        dialog.kh2-lightbox {
            border: none;
            padding: 20px;
            background: transparent;
            max-width: 92vw;
            max-height: 92vh;
            margin: auto;
        }

        dialog.kh2-lightbox::backdrop {
            background: rgba(8, 20, 38, 0.88);
            backdrop-filter: blur(4px);
        }

        .kh2-lightbox-wrap {
            position: relative;
            display: inline-block;
        }

        .kh2-lightbox img {
            max-width: 100%;
            max-height: 82vh;
            border-radius: 16px;
            border: 2px solid var(--kh2-gold);
            display: block;
        }

        .kh2-lightbox-close {
            position: absolute;
            top: -14px;
            right: -14px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--kh2-gold-light);
            background: var(--kh2-navy-deep);
            color: #ffffff;
            font-size: 1.35rem;
            cursor: pointer;
        }

        .kh2-toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            z-index: 10001;
            background: var(--kh2-navy-deep);
            color: var(--kh2-gold-light);
            border: 1px solid var(--kh2-gold);
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 600;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease, transform 0.25s ease;
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.35);
        }

        .kh2-toast.is-show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            :where(*, *::before, *::after) {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <audio id="kh2Audio" loop preload="none">
        <source src="{{ $bgMusic }}" type="audio/mpeg">
    </audio>

    <!-- FIXED COVER GATE -->
    <div id="coverGate" class="kh2-cover-gate" role="dialog" aria-modal="true" aria-label="Sampul Undangan Walimatul Khitan">
        <img src="{{ $coverPhoto }}" alt="Latar Undangan Walimatul Khitan" class="kh2-gate-bg">
        <div class="kh2-gate-gradient"></div>
        <div class="kh2-gate-arch">
            <div>
                <div class="kh2-gate-badge">Walimatul Khitan</div>
                <svg width="56" height="56" viewBox="0 0 64 64" fill="none" style="margin:12px auto 0; display:block;" aria-hidden="true">
                    <rect x="16" y="16" width="32" height="32" stroke="#D4A553" stroke-width="1.5"/>
                    <rect x="16" y="16" width="32" height="32" transform="rotate(45 32 32)" stroke="#F1D58A" stroke-width="1.5"/>
                    <circle cx="32" cy="32" r="8" stroke="#F1D58A" stroke-width="1.4"/>
                </svg>
            </div>

            <div>
                <p style="font-size:0.78rem; letter-spacing:0.16em; text-transform:uppercase; color:rgba(246,249,252,0.82); margin:0;">Tasyakuran Putra Kami</p>
                <h2 class="kh2-gate-title" data-live="couple-title">{{ $childCall ?: $pageTitle }}</h2>
                <div class="kh2-gate-sub" aria-hidden="true">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
            </div>

            <div style="width:100%; display:flex; flex-direction:column; align-items:center;">
                <div class="kh2-gate-guest-box">
                    <div class="kh2-gate-guest-label">Kepada Yth. Bapak/Ibu/Saudara/i:</div>
                    <div class="kh2-gate-guest-name" data-live="guest-name">{{ $guestName }}</div>
                </div>

                <button type="button" id="btnOpenInvitation" class="kh2-open-btn">
                    <i data-lucide="mail-open" style="width:18px; height:18px;"></i>
                    <span>Buka Undangan</span>
                </button>
            </div>
        </div>
    </div>

    <div class="kh2-shell" id="kh2Shell" inert>
        <!-- DESKTOP LEFT SHOWCASE (FIXED NON-SCROLLABLE) -->
        <aside class="kh2-desktop-showcase" aria-label="Sorotan Editorial Walimatul Khitan">
            <img src="{{ $coverPhoto }}" alt="Cover {{ $pageTitle }}" class="kh2-desktop-bg">
            <div class="kh2-desktop-overlay"></div>
            <div class="kh2-desktop-border"></div>

            <div class="kh2-desktop-top">
                <span class="kh2-desktop-pill">
                    <i data-lucide="moon-star" style="width:14px; height:14px;"></i>
                    <span>Walimatul Khitan</span>
                </span>
                @if($mainEventDate !== '')
                    <span class="kh2-desktop-pill">{{ \Carbon\Carbon::parse($mainEventDate)->translatedFormat('d F Y') }}</span>
                @endif
            </div>

            <div class="kh2-desktop-center">
                <div class="kh2-desktop-arabic" aria-hidden="true">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
                <div class="kh2-desktop-subtitle">Royal Sapphire Sanctuary</div>
                <div class="kh2-desktop-title" data-live="couple-title">{{ $childCall ? "Ananda {$childCall}" : $pageTitle }}</div>
                @if($quoteContentText !== '')
                    <p class="kh2-desktop-quote" data-live="quote-text">"{{ $quoteContentText }}"</p>
                    @if($quoteRefText !== '')
                        <div class="kh2-desktop-quote-ref" data-live="quote-ref">— {{ $quoteRefText }}</div>
                    @endif
                @endif
            </div>

            <div class="kh2-desktop-bottom">
                <div style="font-size:0.78rem; color:rgba(246,249,252,0.78);">
                    Kepada Yth: <strong style="color:#f1d58a;" data-live="guest-name">{{ $guestName }}</strong>
                </div>
                <div class="kh2-desktop-actions">
                    <button type="button" id="btnDesktopMusic" class="kh2-desktop-music-pill" aria-label="Putar atau jeda musik latar">
                        <i data-lucide="music" style="width:16px; height:16px;"></i>
                        <span id="desktopMusicLabel">Musik Latar</span>
                    </button>
                    <button type="button" class="desktop-kreasi-pill" id="btnOpenStudioKreasi" aria-label="Buka Studio Kreasi Simulasi Desain">
                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>Studio Kreasi</span>
                    </button>
                </div>
            </div>
        </aside>

        <!-- RIGHT MOBILE FRAME -->
        <main class="kh2-mobile-frame" id="kh2MobileFrame">
            <div class="kh2-sticky-ornament" aria-hidden="true">
                <svg class="kh2-star-ornament kh2-ornament-drift" viewBox="0 0 56 76" fill="none">
                    <line x1="28" y1="0" x2="28" y2="20" stroke="#D4A553" stroke-width="1.5"/>
                    <rect x="16" y="24" width="24" height="24" fill="#122645" stroke="#D4A553" stroke-width="1.6"/>
                    <rect x="16" y="24" width="24" height="24" transform="rotate(45 28 36)" fill="#122645" stroke="#F1D58A" stroke-width="1.6"/>
                    <circle cx="28" cy="36" r="5" fill="#F1D58A"/>
                </svg>
                <svg class="kh2-star-ornament kh2-ornament-drift" style="animation-delay: -2.4s;" viewBox="0 0 56 76" fill="none">
                    <line x1="28" y1="0" x2="28" y2="24" stroke="#D4A553" stroke-width="1.5"/>
                    <rect x="17" y="28" width="22" height="22" fill="#122645" stroke="#D4A553" stroke-width="1.6"/>
                    <rect x="17" y="28" width="22" height="22" transform="rotate(45 28 39)" fill="#122645" stroke="#F1D58A" stroke-width="1.6"/>
                    <circle cx="28" cy="39" r="4.5" fill="#F1D58A"/>
                </svg>
            </div>

            <!-- SECTION 1: TAMU KEHORMATAN -->
            <section class="kh2-section" id="guestSection" style="padding-top: 84px;">
                <div class="kh2-guest-card">
                    <div class="kh2-guest-badge">
                        <i data-lucide="award" style="width:14px; height:14px;"></i>
                        <span>Tamu Kehormatan</span>
                    </div>
                    <p style="font-size:0.85rem; color:var(--kh2-muted); margin:0 0 4px;">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                    <h2 class="kh2-guest-name-display" data-live="guest-name">{{ $guestName }}</h2>
                    <p class="kh2-guest-note">
                        Dengan mengharap ridho dan keberkahan Allah SWT, kami mengundang Bapak/Ibu/Saudara/i untuk hadir memberikan doa terbaik pada acara Walimatul Khitan putra kami.
                    </p>
                </div>
            </section>

            <!-- SECTION 2: HERO DOA & COUNTDOWN -->
            <section class="kh2-section kh2-section-sapphire" id="heroSection">
                <div class="kh2-arabic-bismillah">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
                <div style="text-align:center; font-size:0.75rem; font-weight:700; letter-spacing:0.2em; text-transform:uppercase; color:var(--kh2-gold-light); margin-bottom:8px;">
                    Walimatul Khitan
                </div>
                <h1 class="kh2-hero-name" data-live="couple-title">{{ $childCall ? "Ananda {$childCall}" : $pageTitle }}</h1>

                @if($invitation->isSectionVisible('quote') && ($quoteContentText !== '' || $quoteRefText !== ''))
                    <div class="kh2-quote-box">
                        <p class="kh2-quote-text" data-live="quote-text">"{{ $quoteContentText }}"</p>
                        @if($quoteRefText !== '')
                            <div class="kh2-quote-ref" data-live="quote-ref">— {{ $quoteRefText }}</div>
                        @endif
                    </div>
                @endif

                @if($mainEventDate !== '')
                    <div style="text-align:center;">
                        <p style="font-size:0.76rem; font-weight:600; letter-spacing:0.18em; text-transform:uppercase; color:var(--kh2-gold-light); margin:0;">
                            Hitung Mundur Acara
                        </p>
                        <div class="kh2-countdown-grid" id="kh2Countdown" data-target="{{ $mainEventDate }}T{{ $mainEventTime }}:00">
                            <div class="kh2-cd-item"><span class="kh2-cd-num" id="cd2Days">00</span><span class="kh2-cd-label">Hari</span></div>
                            <div class="kh2-cd-item"><span class="kh2-cd-num" id="cd2Hours">00</span><span class="kh2-cd-label">Jam</span></div>
                            <div class="kh2-cd-item"><span class="kh2-cd-num" id="cd2Mins">00</span><span class="kh2-cd-label">Menit</span></div>
                            <div class="kh2-cd-item"><span class="kh2-cd-num" id="cd2Secs">00</span><span class="kh2-cd-label">Detik</span></div>
                        </div>
                        @if($googleCalUrl !== '')
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener noreferrer" class="kh2-cal-btn">
                                <i data-lucide="calendar-plus" style="width:16px; height:16px;"></i>
                                <span>Simpan ke Google Calendar</span>
                            </a>
                        @endif
                    </div>
                @endif
            </section>

            <!-- SECTION 3: PROFIL ANANDA -->
            @if($invitation->isSectionVisible('couple') && ($childCall !== '' || $childFull !== '' || $childPhoto !== '' || $isDemoMode))
            <section class="kh2-section" id="childProfile">
                <div class="kh2-section-header">
                    <span class="kh2-tagline">Putra Terkasih</span>
                    <h2 class="kh2-title">Profil Ananda</h2>
                    <div class="kh2-divider">
                        <div class="kh2-divider-line"></div>
                        <i data-lucide="moon-star" style="width:15px; height:15px; color:#d4a553;"></i>
                        <div class="kh2-divider-line"></div>
                    </div>
                </div>

                <div class="kh2-child-card">
                    @if($childPhoto !== '')
                        <div class="kh2-octa-frame">
                            <img src="{{ $childPhoto }}" data-live="groom-photo" class="kh2-octa-photo" alt="{{ $childFull ?: $childCall ?: 'Potret Ananda' }}"@if($isDemoMode) onerror="this.onerror=null; this.src='{{ asset('templates/khitanan-2/child-portrait.svg') }}';"@endif>
                        </div>
                    @endif

                    @if($childCall !== '')
                        <h3 class="kh2-child-call" data-live="groom-call">{{ $childCall }}</h3>
                    @endif

                    @if($childFull !== '')
                        <p class="kh2-child-full" data-live="groom-full">{{ $childFull }}</p>
                    @endif

                    @if($childOrder !== '' || $parentsDisplay !== '')
                        <div style="margin-top:12px; padding-top:12px; border-top:1px dashed rgba(18,38,69,0.18);">
                            @if($childOrder !== '')
                                <div class="kh2-child-order">{{ $childOrder }}</div>
                            @endif
                            @if($parentsDisplay !== '')
                                <div class="kh2-child-parents" data-live="groom-parents">{{ $parentsDisplay }}</div>
                            @endif
                        </div>
                    @endif
                </div>
            </section>
            @endif

            <!-- SECTION 4: RANGKAIAN ACARA -->
            @if($invitation->isSectionVisible('events') && $events->isNotEmpty())
            <section class="kh2-section kh2-section-alt" id="events">
                <div class="kh2-section-header">
                    <span class="kh2-tagline">Jadwal &amp; Lokasi</span>
                    <h2 class="kh2-title">Rangkaian Acara</h2>
                    <div class="kh2-divider">
                        <div class="kh2-divider-line"></div>
                        <i data-lucide="calendar-days" style="width:15px; height:15px; color:#d4a553;"></i>
                        <div class="kh2-divider-line"></div>
                    </div>
                </div>

                <div class="kh2-event-stack">
                    @foreach($events as $event)
                        <div class="kh2-event-card">
                            <h3 class="kh2-event-title">{{ $event->title }}</h3>
                            <div class="kh2-event-meta">
                                @if($event->event_date)
                                    <div class="kh2-event-row">
                                        <i data-lucide="calendar" style="width:15px; height:15px; color:#122645;"></i>
                                        <strong>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}</strong>
                                    </div>
                                @endif
                                @if($event->start_time)
                                    <div class="kh2-event-row">
                                        <i data-lucide="clock" style="width:15px; height:15px; color:#122645;"></i>
                                        <span>
                                            Pukul {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }}
                                            @if($event->end_time)
                                                – {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }}
                                            @else
                                                – Selesai
                                            @endif
                                            {{ $event->timezone ?? 'WIB' }}
                                        </span>
                                    </div>
                                @endif
                                @if($event->location_name)
                                    <div class="kh2-event-row" style="margin-top:4px;">
                                        <i data-lucide="map-pin" style="width:15px; height:15px; color:#122645;"></i>
                                        <strong>{{ $event->location_name }}</strong>
                                    </div>
                                @endif
                            </div>

                            @if($event->location_address)
                                <p class="kh2-event-address">{{ $event->location_address }}</p>
                            @endif

                            @if($event->dresscode)
                                <div><span class="kh2-dresscode-badge">Busana: {{ $event->dresscode }}</span></div>
                            @endif

                            @if($event->google_maps_url)
                                <a href="{{ $event->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="kh2-map-btn">
                                    <i data-lucide="navigation" style="width:14px; height:14px;"></i>
                                    <span>Petunjuk Lokasi</span>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- SECTION 5: JEJAK TUMBUH KEMBANG -->
            @if($invitation->isSectionVisible('love_story') && $stories->isNotEmpty())
            <section class="kh2-section" id="stories">
                <div class="kh2-section-header">
                    <span class="kh2-tagline">Perjalanan Ananda</span>
                    <h2 class="kh2-title">Momen Tumbuh Kembang</h2>
                </div>
                <div class="kh2-story-list">
                    @foreach($stories as $story)
                        <div class="kh2-story-card">
                            @if($story->year_date)
                                <div class="kh2-story-year">{{ $story->year_date }}</div>
                            @endif
                            <h3 class="kh2-story-title">{{ $story->title }}</h3>
                            <p class="kh2-story-text">{{ $story->story }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- SECTION 6: GALERI -->
            @if($invitation->isSectionVisible('gallery') && $galleries->isNotEmpty())
            <section class="kh2-section kh2-section-alt" id="gallery">
                <div class="kh2-section-header">
                    <span class="kh2-tagline">Album Kebersamaan</span>
                    <h2 class="kh2-title">Galeri Foto</h2>
                </div>
                <div class="kh2-gallery-grid">
                    @foreach($galleries as $gallery)
                        @php
                            $galUrl = $gallery->media_url ?? '';
                            $galSrc = (str_starts_with($galUrl, 'http://') || str_starts_with($galUrl, 'https://') || str_starts_with($galUrl, '/'))
                                ? $galUrl
                                : asset('storage/' . ltrim($galUrl, '/'));
                        @endphp
                        @if($galUrl !== '')
                            <button type="button" class="kh2-gallery-btn" onclick="openKh2Lightbox('{{ e($galSrc) }}')" aria-label="Perbesar foto {{ $gallery->caption ?? 'galeri' }}">
                                <img src="{{ $galSrc }}" alt="{{ $gallery->caption ?? 'Foto Galeri Khitanan' }}" loading="lazy">
                            </button>
                        @endif
                    @endforeach
                </div>
            </section>
            @endif

            <!-- SECTION 7: LIVESTREAM / VIDEO -->
            @if($invitation->isSectionVisible('livestream') && $embedVideoUrl)
            <section class="kh2-section" id="livestream">
                <div class="kh2-section-header">
                    <span class="kh2-tagline">Siaran &amp; Dokumentasi</span>
                    <h2 class="kh2-title">Video Acara</h2>
                </div>
                <div class="kh2-video-frame">
                    <iframe src="{{ $embedVideoUrl }}" title="Video Walimatul Khitan" allowfullscreen loading="lazy"></iframe>
                </div>
            </section>
            @endif

            <!-- SECTION 8: PHOTOBOOTH -->
            <x-wedding-photobooth theme="khitanan-2" :invitation="$invitation" :couple="$couple" :events="$events" :couple-names="$childCall ? 'Khitanan ' . $childCall : null" />

            <!-- SECTION 9: TANDA KASIH -->
            @if($invitation->isSectionVisible('gift') && $gifts->isNotEmpty())
            <section class="kh2-section kh2-section-alt" id="gifts">
                <div class="kh2-section-header">
                    <span class="kh2-tagline">Salaman &amp; Hadiah</span>
                    <h2 class="kh2-title">Tanda Kasih</h2>
                </div>
                <div class="kh2-gift-stack">
                    @foreach($gifts as $gift)
                        <div class="kh2-gift-card">
                            <div class="kh2-gift-provider">{{ $gift->provider_name }}</div>
                            @if($gift->gift_type === 'address')
                                <p style="font-size:0.88rem; color:#f6f9fc; line-height:1.6; margin:0 0 12px;">{{ $gift->address_detail ?? $gift->account_number }}</p>
                                @if($gift->account_holder)
                                    <div class="kh2-gift-holder">Penerima: {{ $gift->account_holder }}</div>
                                @endif
                            @else
                                <div class="kh2-gift-number">{{ $gift->account_number }}</div>
                                @if($gift->account_holder)
                                    <div class="kh2-gift-holder">a.n. {{ $gift->account_holder }}</div>
                                @endif
                                @if($gift->account_number)
                                    <button type="button" class="kh2-copy-btn" onclick="copyKh2Text('{{ e($gift->account_number) }}')">
                                        <i data-lucide="copy" style="width:14px; height:14px;"></i>
                                        <span>Salin Nomor Rekening</span>
                                    </button>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- SECTION 10: RSVP -->
            @if($invitation->isSectionVisible('rsvp'))
            <section class="kh2-section" id="rsvp">
                <div class="kh2-section-header">
                    <span class="kh2-tagline">Konfirmasi Kehadiran</span>
                    <h2 class="kh2-title">Reservasi Tamu</h2>
                </div>
                <div class="kh2-form-card">
                    <form id="kh2RsvpForm" action="{{ $rsvpRoute }}" method="POST">
                        @csrf
                        <input type="hidden" name="guest_code" value="{{ $guest?->code ?? request()->query('code') ?? '' }}">
                        <div class="kh2-form-group">
                            <label class="kh2-label" for="rsvp2_sender_name">Nama Lengkap</label>
                            <input type="text" name="sender_name" id="rsvp2_sender_name" class="kh2-input" autocomplete="name" value="{{ $guest?->name ?? '' }}" placeholder="Masukkan nama lengkap Anda" required>
                        </div>
                        <div class="kh2-form-group">
                            <label class="kh2-label" for="rsvp2_attendance_status">Konfirmasi Kehadiran</label>
                            <select name="attendance_status" id="rsvp2_attendance_status" class="kh2-select" required>
                                <option value="attending">InsyaAllah Hadir</option>
                                <option value="not_attending">Maaf, Belum Dapat Hadir</option>
                            </select>
                        </div>
                        <div class="kh2-form-group">
                            <label class="kh2-label" for="rsvp2_total_guests">Jumlah Tamu</label>
                            <select name="total_guests" id="rsvp2_total_guests" class="kh2-select">
                                <option value="1">1 Orang</option>
                                <option value="2" selected>2 Orang</option>
                                <option value="3">3 Orang</option>
                                <option value="4">4 Orang</option>
                            </select>
                        </div>
                        <div class="kh2-form-group">
                            <label class="kh2-label" for="rsvp2_notes">Catatan (Opsional)</label>
                            <textarea name="notes" id="rsvp2_notes" class="kh2-textarea" rows="2" placeholder="Pesan singkat untuk tuan rumah"></textarea>
                        </div>
                        <button type="submit" class="kh2-submit-btn" id="btn2SubmitRsvp">
                            <i data-lucide="send" style="width:16px; height:16px;"></i>
                            <span>Kirim Konfirmasi</span>
                        </button>
                    </form>
                </div>
            </section>
            @endif

            <!-- SECTION 11: DOA & UCAPAN -->
            @if($invitation->isSectionVisible('wishes'))
            <section class="kh2-section kh2-section-alt" id="wishes">
                <div class="kh2-section-header">
                    <span class="kh2-tagline">Buku Tamu Digital</span>
                    <h2 class="kh2-title">Doa &amp; Ucapan</h2>
                </div>
                <div class="kh2-form-card">
                    <form id="kh2WishForm" action="{{ $wishRoute }}" method="POST">
                        @csrf
                        <input type="hidden" name="guest_code" value="{{ $guest?->code ?? request()->query('code') ?? '' }}">
                        <div class="kh2-form-group">
                            <label class="kh2-label" for="wish2_sender_name">Nama Pengirim</label>
                            <input type="text" name="sender_name" id="wish2_sender_name" class="kh2-input" autocomplete="name" value="{{ $guest?->name ?? '' }}" placeholder="Nama Anda / Keluarga" required>
                        </div>
                        <div class="kh2-form-group">
                            <label class="kh2-label" for="wish2_message">Untaian Doa</label>
                            <textarea name="message" id="wish2_message" class="kh2-textarea" rows="3" placeholder="Tuliskan doa terbaik untuk ananda..." required></textarea>
                        </div>
                        <button type="submit" class="kh2-submit-btn" id="btn2SubmitWish">
                            <i data-lucide="heart" style="width:16px; height:16px;"></i>
                            <span>Kirim Doa Terbaik</span>
                        </button>
                    </form>
                </div>

                @if($wishes->isNotEmpty())
                    <div class="kh2-wishes-feed" id="kh2WishesFeed">
                        @foreach($wishes as $wish)
                            <div class="kh2-wish-item">
                                <div class="kh2-wish-header">
                                    <span class="kh2-wish-author">{{ $wish->sender_name }}</span>
                                    <span class="kh2-wish-badge">{{ $wish->is_pinned ? 'Disematkan' : 'Doa Tamu' }}</span>
                                </div>
                                <p class="kh2-wish-msg">{{ $wish->message }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="kh2-wishes-feed" id="kh2WishesFeed"></div>
                @endif
            </section>
            @endif

            <!-- SECTION 12: PENUTUP & FOOTER -->
            <section class="kh2-closing">
                <div class="kh2-closing-salam">Wassalamu'alaikum Warahmatullahi Wabarakatuh</div>
                <p class="kh2-closing-text">
                    Merupakan kebahagiaan bagi kami sekeluarga apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu bagi putra tercinta kami.
                </p>
                @if($parentsDisplay !== '' || $childCall !== '')
                    <div style="font-size:0.78rem; color:rgba(246,249,252,0.74); letter-spacing:0.1em; text-transform:uppercase; margin-bottom:4px;">Hormat Kami yang Mengundang</div>
                    <div class="kh2-closing-family" data-live="couple-title-reverse">
                        {{ $parentsDisplay ?: ($childCall ? "Keluarga Ananda {$childCall}" : $pageTitle) }}
                    </div>
                @endif
            </section>

            <x-invitation-footer theme="khitanan-2" :invitation="$invitation" />
        </main>
    </div>

    <!-- FLOATING CONTROLS -->
    <div class="kh2-floating-controls">
        <button id="btnMobileStudioKreasi" type="button" class="mobile-kreasi-pill" title="Studio Kreasi" aria-label="Buka Studio Kreasi Simulasi Undangan">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            <span>Studio Kreasi</span>
        </button>

        <button id="btnMobileMusic" type="button" class="kh2-music-btn" aria-label="Putar atau jeda musik latar">
            <i data-lucide="disc-3" style="width:20px; height:20px;"></i>
        </button>
    </div>

    <!-- STUDIO KREASI DRAWER -->
    <div id="kreasiBackdrop" class="studio-kreasi-backdrop" aria-hidden="true"></div>
    <aside id="kreasiPanel" class="studio-kreasi-panel" aria-label="Studio Kreasi Simulasi Undangan" role="dialog" aria-modal="true" aria-hidden="true" tabindex="-1">
        <div class="kreasi-header">
            <div>
                <h2 class="kreasi-title">Studio Kreasi</h2>
                <div style="font-size:0.74rem; color:rgba(246,249,252,0.82);">Simulasi Pratinjau Template Khitanan 2</div>
            </div>
            <button type="button" id="btnCloseStudioKreasi" class="kreasi-close" aria-label="Tutup Studio Kreasi">&times;</button>
        </div>

        <div class="kreasi-body">
            <div class="kreasi-note">
                Ubah data di bawah untuk pratinjau langsung di browser Anda. Simulasi ini tidak menyimpan data ke server.
            </div>

            <div class="kh2-form-group">
                <label class="kh2-label" for="sk2ChildCall">Nama Panggilan Ananda</label>
                <input type="text" id="sk2ChildCall" class="kh2-input" value="{{ $childCall }}" placeholder="Masukkan nama panggilan anak">
            </div>

            <div class="kh2-form-group">
                <label class="kh2-label" for="sk2ChildFull">Nama Lengkap Ananda</label>
                <input type="text" id="sk2ChildFull" class="kh2-input" value="{{ $childFull }}" placeholder="Masukkan nama lengkap anak">
            </div>

            <div class="kh2-form-group">
                <label class="kh2-label" for="sk2Parents">Nama Orang Tua</label>
                <input type="text" id="sk2Parents" class="kh2-input" value="{{ $parentsDisplay }}" placeholder="Nama Bapak & Ibu">
            </div>

            <div class="kh2-form-group">
                <label class="kh2-label" for="sk2ChildPhoto">Coba Ganti Foto Ananda</label>
                <input type="file" id="sk2ChildPhoto" class="kh2-input" accept="image/*" style="padding:8px;">
            </div>

            <div class="kh2-form-group">
                <label class="kh2-label" for="sk2GuestName">Nama Tamu Kehormatan</label>
                <input type="text" id="sk2GuestName" class="kh2-input" value="{{ $guestName }}">
            </div>

            <div class="kh2-form-group">
                <label class="kh2-label" for="sk2QuoteText">Kutipan Doa</label>
                <textarea id="sk2QuoteText" class="kh2-textarea" rows="3">{{ $quoteContentText }}</textarea>
            </div>

            <div class="kh2-form-group">
                <label class="kh2-label" for="sk2QuoteRef">Sumber / Judul Doa</label>
                <input type="text" id="sk2QuoteRef" class="kh2-input" value="{{ $quoteRefText }}">
            </div>
        </div>

        <div class="kreasi-footer">
            <button type="button" id="btnResetStudioKreasi" class="kreasi-btn-reset">Reset Semula</button>
            <a href="{{ auth()->check() ? url('/dashboard/invitations/create?template=khitanan-2') : route('register') }}" class="kreasi-btn-use">Pakai Template Ini</a>
        </div>
    </aside>

    <!-- NATIVE DIALOG LIGHTBOX (ACCESSIBLE + LIGHT DISMISS) -->
    <dialog id="kh2Lightbox" class="kh2-lightbox" aria-label="Pratinjau Foto Galeri">
        <div class="kh2-lightbox-wrap">
            <button type="button" class="kh2-lightbox-close" onclick="closeKh2Lightbox()" aria-label="Tutup pratinjau">&times;</button>
            <img id="kh2LightboxImg" src="" alt="Pratinjau foto">
        </div>
    </dialog>

    <div id="kh2Toast" class="kh2-toast" role="status" aria-live="polite"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                lucide.createIcons();
            }

            const shell = document.getElementById('kh2Shell');
            const audio = document.getElementById('kh2Audio');
            const btnMobileMusic = document.getElementById('btnMobileMusic');
            const btnDesktopMusic = document.getElementById('btnDesktopMusic');
            const desktopMusicLabel = document.getElementById('desktopMusicLabel');

            function updateMusicState(playing) {
                if (btnMobileMusic) btnMobileMusic.classList.toggle('is-playing', playing);
                if (desktopMusicLabel) desktopMusicLabel.textContent = playing ? 'Jeda Musik' : 'Musik Latar';
            }

            function toggleAudio(forcePlay = null) {
                if (!audio) return;
                const shouldPlay = forcePlay !== null ? forcePlay : audio.paused;
                if (shouldPlay) {
                    audio.play().then(() => updateMusicState(true)).catch(() => updateMusicState(false));
                } else {
                    audio.pause();
                    updateMusicState(false);
                }
            }

            if (btnMobileMusic) btnMobileMusic.addEventListener('click', () => toggleAudio());
            if (btnDesktopMusic) btnDesktopMusic.addEventListener('click', () => toggleAudio());

            // ── Cover Gate & Mandatory Post-Open Scroll to #guestSection ────
            const coverGate = document.getElementById('coverGate');
            const btnOpen = document.getElementById('btnOpenInvitation');
            const guestSection = document.getElementById('guestSection');

            if (btnOpen && coverGate) {
                btnOpen.addEventListener('click', function () {
                    document.documentElement.classList.remove('is-locked');
                    coverGate.classList.add('is-opened');
                    if (shell) shell.removeAttribute('inert');
                    toggleAudio(true);

                    if (guestSection) {
                        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        setTimeout(() => {
                            guestSection.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
                        }, 180);
                    }
                });
            }

            // ── Countdown ───────────────────────────────────────────────────
            const cdEl = document.getElementById('kh2Countdown');
            if (cdEl && cdEl.dataset.target) {
                const targetTime = new Date(cdEl.dataset.target).getTime();
                if (!Number.isNaN(targetTime)) {
                    const tick = () => {
                        const diff = Math.max(0, targetTime - Date.now());
                        const d = Math.floor(diff / 86400000);
                        const h = Math.floor((diff % 86400000) / 3600000);
                        const m = Math.floor((diff % 3600000) / 60000);
                        const s = Math.floor((diff % 60000) / 1000);
                        document.getElementById('cd2Days').textContent = String(d).padStart(2, '0');
                        document.getElementById('cd2Hours').textContent = String(h).padStart(2, '0');
                        document.getElementById('cd2Mins').textContent = String(m).padStart(2, '0');
                        document.getElementById('cd2Secs').textContent = String(s).padStart(2, '0');
                    };
                    tick();
                    setInterval(tick, 1000);
                }
            }

            // ── RSVP & Wishes AJAX ──────────────────────────────────────────
            function escapeHtml(str) {
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            const rsvpForm = document.getElementById('kh2RsvpForm');
            if (rsvpForm) {
                rsvpForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('btn2SubmitRsvp');
                    const orig = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<span>Mengirim...</span>';

                    fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => showKh2Toast(data.message || 'Konfirmasi kehadiran berhasil dikirim.'))
                    .catch(() => showKh2Toast('Konfirmasi kehadiran telah dicatat. Terima kasih!'))
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                    });
                });
            }

            const wishForm = document.getElementById('kh2WishForm');
            if (wishForm) {
                wishForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('btn2SubmitWish');
                    const orig = btn.innerHTML;
                    const senderName = document.getElementById('wish2_sender_name').value;
                    const message = document.getElementById('wish2_message').value;

                    btn.disabled = true;
                    btn.innerHTML = '<span>Mengirim...</span>';

                    fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        showKh2Toast(data.message || 'Doa dan ucapan Anda telah terkirim!');
                        document.getElementById('wish2_message').value = '';
                        const feed = document.getElementById('kh2WishesFeed');
                        if (feed) {
                            const item = document.createElement('div');
                            item.className = 'kh2-wish-item';
                            item.innerHTML = `
                                <div class="kh2-wish-header">
                                    <span class="kh2-wish-author">${escapeHtml(senderName)}</span>
                                    <span class="kh2-wish-badge">Baru saja</span>
                                </div>
                                <p class="kh2-wish-msg">${escapeHtml(message)}</p>
                            `;
                            feed.prepend(item);
                        }
                    })
                    .catch(() => showKh2Toast('Doa Anda berhasil dikirim.'))
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                    });
                });
            }

            // ── Studio Kreasi Playground (with focus + Esc + inert) ─────────
            const panel = document.getElementById('kreasiPanel');
            const backdrop = document.getElementById('kreasiBackdrop');
            const btnDesktopSK = document.getElementById('btnOpenStudioKreasi');
            const btnMobileSK = document.getElementById('btnMobileStudioKreasi');
            const btnCloseSK = document.getElementById('btnCloseStudioKreasi');
            const btnResetSK = document.getElementById('btnResetStudioKreasi');

            const skChildCall = document.getElementById('sk2ChildCall');
            const skChildFull = document.getElementById('sk2ChildFull');
            const skParents = document.getElementById('sk2Parents');
            const skChildPhoto = document.getElementById('sk2ChildPhoto');
            const skGuestName = document.getElementById('sk2GuestName');
            const skQuoteText = document.getElementById('sk2QuoteText');
            const skQuoteRef = document.getElementById('sk2QuoteRef');

            const initialLive = {
                childCall: skChildCall ? skChildCall.value : '',
                childFull: skChildFull ? skChildFull.value : '',
                parents: skParents ? skParents.value : '',
                guestName: skGuestName ? skGuestName.value : '',
                quoteText: skQuoteText ? skQuoteText.value : '',
                quoteRef: skQuoteRef ? skQuoteRef.value : '',
                childPhoto: (document.querySelector('[data-live="groom-photo"]')?.getAttribute('src')) || ''
            };

            let lastKreasiTrigger = null;

            function setKreasiOpen(open, triggerEl = null) {
                if (!panel || !backdrop) return;
                if (open) {
                    lastKreasiTrigger = triggerEl || document.activeElement;
                    if (shell) shell.setAttribute('inert', '');
                } else {
                    if (shell) shell.removeAttribute('inert');
                }
                panel.classList.toggle('is-open', open);
                backdrop.classList.toggle('is-open', open);
                panel.setAttribute('aria-hidden', open ? 'false' : 'true');
                backdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
                if (open) {
                    panel.focus();
                } else if (lastKreasiTrigger && typeof lastKreasiTrigger.focus === 'function') {
                    lastKreasiTrigger.focus();
                }
            }

            if (btnDesktopSK) btnDesktopSK.addEventListener('click', () => setKreasiOpen(true, btnDesktopSK));
            if (btnMobileSK) btnMobileSK.addEventListener('click', () => setKreasiOpen(true, btnMobileSK));
            if (btnCloseSK) btnCloseSK.addEventListener('click', () => setKreasiOpen(false));
            if (backdrop) backdrop.addEventListener('click', () => setKreasiOpen(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && panel && panel.classList.contains('is-open')) {
                    setKreasiOpen(false);
                }
            });

            function bindLiveText(selector, value) {
                document.querySelectorAll(selector).forEach(el => {
                    el.textContent = value;
                });
            }

            if (skChildCall) {
                skChildCall.addEventListener('input', () => {
                    const val = skChildCall.value.trim();
                    bindLiveText('[data-live="groom-call"]', val);
                    bindLiveText('[data-live="couple-title"]', val ? `Ananda ${val}` : initialLive.childCall);
                });
            }
            if (skChildFull) skChildFull.addEventListener('input', () => bindLiveText('[data-live="groom-full"]', skChildFull.value));
            if (skParents) {
                skParents.addEventListener('input', () => {
                    bindLiveText('[data-live="groom-parents"]', skParents.value);
                    bindLiveText('[data-live="couple-title-reverse"]', skParents.value);
                });
            }
            if (skGuestName) skGuestName.addEventListener('input', () => bindLiveText('[data-live="guest-name"]', skGuestName.value));
            if (skQuoteText) skQuoteText.addEventListener('input', () => bindLiveText('[data-live="quote-text"]', `"${skQuoteText.value}"`));
            if (skQuoteRef) skQuoteRef.addEventListener('input', () => bindLiveText('[data-live="quote-ref"]', skQuoteRef.value ? `— ${skQuoteRef.value}` : ''));
            if (skChildPhoto) {
                skChildPhoto.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        document.querySelectorAll('[data-live="groom-photo"]').forEach(img => {
                            img.src = ev.target.result;
                        });
                    };
                    reader.readAsDataURL(file);
                });
            }
            if (btnResetSK) {
                btnResetSK.addEventListener('click', () => {
                    if (skChildCall) skChildCall.value = initialLive.childCall;
                    if (skChildFull) skChildFull.value = initialLive.childFull;
                    if (skParents) skParents.value = initialLive.parents;
                    if (skGuestName) skGuestName.value = initialLive.guestName;
                    if (skQuoteText) skQuoteText.value = initialLive.quoteText;
                    if (skQuoteRef) skQuoteRef.value = initialLive.quoteRef;
                    if (skChildPhoto) skChildPhoto.value = '';

                    bindLiveText('[data-live="groom-call"]', initialLive.childCall);
                    bindLiveText('[data-live="couple-title"]', initialLive.childCall ? `Ananda ${initialLive.childCall}` : initialLive.childCall);
                    bindLiveText('[data-live="groom-full"]', initialLive.childFull);
                    bindLiveText('[data-live="groom-parents"]', initialLive.parents);
                    bindLiveText('[data-live="couple-title-reverse"]', initialLive.parents);
                    bindLiveText('[data-live="guest-name"]', initialLive.guestName);
                    bindLiveText('[data-live="quote-text"]', initialLive.quoteText ? `"${initialLive.quoteText}"` : '');
                    bindLiveText('[data-live="quote-ref"]', initialLive.quoteRef ? `— ${initialLive.quoteRef}` : '');
                    if (initialLive.childPhoto) {
                        document.querySelectorAll('[data-live="groom-photo"]').forEach(img => {
                            img.src = initialLive.childPhoto;
                        });
                    }
                    showKh2Toast('Simulasi Studio Kreasi dikembalikan ke semula.');
                });
            }

            // Lightbox light-dismiss
            const lb = document.getElementById('kh2Lightbox');
            if (lb) {
                lb.addEventListener('click', (e) => {
                    if (e.target === lb) lb.close();
                });
            }
        });

        function showKh2Toast(msg) {
            const toast = document.getElementById('kh2Toast');
            if (!toast) return;
            toast.textContent = msg;
            toast.classList.add('is-show');
            setTimeout(() => toast.classList.remove('is-show'), 3200);
        }

        function copyKh2Text(text) {
            if (!navigator.clipboard) {
                showKh2Toast('Silakan salin nomor secara manual.');
                return;
            }
            navigator.clipboard.writeText(text).then(() => {
                showKh2Toast('Nomor rekening berhasil disalin!');
            });
        }

        function openKh2Lightbox(src) {
            const box = document.getElementById('kh2Lightbox');
            const img = document.getElementById('kh2LightboxImg');
            if (!box || !img) return;
            img.src = src;
            if (typeof box.showModal === 'function') {
                box.showModal();
            } else {
                box.setAttribute('open', '');
            }
        }

        function closeKh2Lightbox() {
            const box = document.getElementById('kh2Lightbox');
            if (!box) return;
            if (typeof box.close === 'function') {
                box.close();
            } else {
                box.removeAttribute('open');
            }
        }
    </script>
</body>
</html>

