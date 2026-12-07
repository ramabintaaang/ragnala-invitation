@php
    $maleChild   = $couple->firstWhere('gender', 'male');
    $femaleChild = $couple->firstWhere('gender', 'female');
    $hasData = fn ($c) => $c && (trim((string) $c->full_name) !== '' || trim((string) $c->call_name) !== '' || trim((string) $c->photo_url) !== '' || trim((string) $c->father_name) !== '' || trim((string) $c->mother_name) !== '');
    $child = $hasData($maleChild) ? $maleChild : ($hasData($femaleChild) ? $femaleChild : $couple->first());

    $isDemoMode = ! empty($isDemo);
    $guestName  = $guest?->name ?? ($demoGuestName ?? request()->query('to') ?? request()->query('code') ?? 'Tamu Undangan');
    $firstEvent = $events->first();
    $mainEventDate = $firstEvent?->event_date ? \Carbon\Carbon::parse($firstEvent->event_date)->format('Y-m-d') : ($isDemoMode ? '2026-12-20' : '');
    $mainEventTime = $firstEvent?->start_time ? \Carbon\Carbon::parse($firstEvent->start_time)->format('H:i') : ($isDemoMode ? '09:00' : '08:00');

    $rsvpRoute = $isDemoMode
        ? route('template.demo.rsvp', $invitation->slug ?? 'khitanan-1')
        : route('invitation.rsvp', $invitation->slug);
    $wishRoute = $isDemoMode
        ? route('template.demo.wish', $invitation->slug ?? 'khitanan-1')
        : route('invitation.wish', $invitation->slug);

    $childCall   = $child?->call_name ?: ($isDemoMode ? 'Rayyan' : '');
    $childFull   = $child?->full_name ?: ($isDemoMode ? 'Ahmad Rayyan Al-Fatih' : '');
    $childOrder  = $child?->order_text ?: ($isDemoMode ? 'Putra pertama dari' : '');
    $childFather = $child?->father_name ?: ($isDemoMode ? 'Bpk. H. Hendra Pratama' : '');
    $childMother = $child?->mother_name ?: ($isDemoMode ? 'Ibu Hj. Siti Aminah' : '');
    $parentsDisplay = trim(implode(' & ', array_filter([$childFather, $childMother])));

    $rawChildPhoto = $child?->photo_url ?? '';
    $childPhoto = $rawChildPhoto !== ''
        ? ((str_starts_with($rawChildPhoto, 'http://') || str_starts_with($rawChildPhoto, 'https://') || str_starts_with($rawChildPhoto, '/'))
            ? $rawChildPhoto
            : asset('storage/' . ltrim($rawChildPhoto, '/')))
        : ($isDemoMode ? asset('templates/khitanan-1/child-portrait.jpg') : '');

    $rawCover = $invitation->cover_photo ?? '';
    $coverPhoto = $rawCover !== ''
        ? ((str_starts_with($rawCover, 'http://') || str_starts_with($rawCover, 'https://') || str_starts_with($rawCover, '/'))
            ? $rawCover
            : asset('storage/' . ltrim($rawCover, '/')))
        : asset('templates/khitanan-1/cover-desktop.jpg');

    $quoteContentText = $invitation->quote_content ?: ($isDemoMode ? 'Ya Allah, muliakanlah ananda kami dalam ketaatan kepada-Mu, jadikanlah ia anak yang sholeh, berbakti kepada kedua orang tua, cerdas akalnya, serta membawa keberkahan bagi agama, nusa, dan bangsa.' : '');
    $quoteRefText     = $invitation->quote_title ?: ($isDemoMode ? 'Doa Anak Sholeh' : '');

    $rawMusic = $invitation->music_url ?? '';
    $bgMusic = $rawMusic !== ''
        ? ((str_starts_with($rawMusic, 'http://') || str_starts_with($rawMusic, 'https://') || str_starts_with($rawMusic, '/'))
            ? $rawMusic
            : asset('storage/' . ltrim($rawMusic, '/')))
        : asset('templates/khitanan-1/bg-sound.mp3');

    $primaryEvent = $events->firstWhere('is_main_event', true) ?? $firstEvent;
    $pageTitle = $invitation->title ?: ($isDemoMode ? 'Walimatul Khitan Ananda Rayyan' : 'Undangan Walimatul Khitan');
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

    <!-- Google Fonts: Cormorant Garamond, Plus Jakarta Sans & Amiri -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ── DESIGN TOKENS: EMERALD SANCTUARY & GOLD NUSANTARA ───────── */
        :root {
            --kh-emerald: #0b4f3f;
            --kh-emerald-deep: #05271f;
            --kh-emerald-mid: #10634f;
            --kh-gold: #d4a84b;
            --kh-gold-light: #edd082;
            --kh-gold-soft: rgba(212, 168, 75, 0.22);
            --kh-cream: #fbf7ee;
            --kh-cream-alt: #f3ecdc;
            --kh-card: #fffdf9;
            --kh-text: #1c2824;
            --kh-muted: #56635e;
            --kh-serif: 'Cormorant Garamond', Georgia, serif;
            --kh-arabic: 'Amiri', Georgia, serif;
            --kh-sans: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            --kh-frame-w: 480px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            background-color: var(--kh-emerald-deep);
        }

        html.is-locked,
        html.is-locked body {
            overflow: hidden !important;
            height: 100vh !important;
        }

        body {
            font-family: var(--kh-sans);
            color: var(--kh-text);
            background-color: var(--kh-emerald-deep);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
        }

        /* ── SPLIT-SCREEN SHELL ARCHITECTURE (AGENTS.MD MANDATE) ────── */
        .kh-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
            position: relative;
        }

        /* Desktop Left Showcase: Strictly Fixed & Non-Scrollable */
        .kh-desktop-showcase {
            display: none;
        }

        @media (min-width: 1024px) {
            .kh-desktop-showcase {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                position: fixed;
                top: 0;
                left: 0;
                width: calc(100% - var(--kh-frame-w));
                height: 100vh;
                overflow: hidden;
                z-index: 10;
                padding: 44px 56px;
                color: #ffffff;
                background-color: var(--kh-emerald-deep);
            }
        }

        .kh-desktop-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            z-index: 0;
            filter: brightness(0.76) saturate(1.04);
        }

        .kh-desktop-overlay {
            position: absolute;
            inset: 0;
            z-index: 1;
            background:
                radial-gradient(circle at 18% 22%, rgba(212, 168, 75, 0.22) 0%, transparent 48%),
                linear-gradient(125deg, rgba(5, 39, 31, 0.90) 0%, rgba(11, 79, 63, 0.72) 55%, rgba(5, 39, 31, 0.88) 100%);
        }

        .kh-desktop-arch-decor {
            position: absolute;
            inset: 20px;
            border: 1px solid rgba(212, 168, 75, 0.24);
            border-radius: 24px;
            z-index: 2;
            pointer-events: none;
        }

        .kh-desktop-top {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .kh-desktop-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 999px;
            background: rgba(5, 39, 31, 0.65);
            border: 1px solid rgba(212, 168, 75, 0.42);
            color: var(--kh-gold-light);
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            backdrop-filter: blur(8px);
        }

        .kh-desktop-center {
            position: relative;
            z-index: 3;
            max-width: 560px;
        }

        .kh-desktop-arabic {
            font-family: var(--kh-arabic);
            font-size: 1.95rem;
            color: var(--kh-gold-light);
            margin-bottom: 10px;
            letter-spacing: 0.02em;
        }

        .kh-desktop-subtitle {
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--kh-gold-light);
            margin-bottom: 10px;
        }

        .kh-desktop-title {
            font-family: var(--kh-serif);
            font-size: clamp(2.65rem, 3.8vw, 4rem);
            font-weight: 600;
            line-height: 1.08;
            color: #fbf7ee;
            margin-bottom: 18px;
            text-shadow: 0 8px 26px rgba(0, 0, 0, 0.35);
        }

        .kh-desktop-quote {
            font-size: 0.96rem;
            line-height: 1.75;
            color: rgba(251, 247, 238, 0.9);
            border-left: 2px solid var(--kh-gold);
            padding-left: 16px;
            margin-bottom: 10px;
        }

        .kh-desktop-quote-ref {
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--kh-gold-light);
            padding-left: 18px;
        }

        .kh-desktop-bottom {
            position: relative;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }

        .kh-desktop-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .desktop-kreasi-pill,
        .kh-desktop-music-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 999px;
            border: 1px solid rgba(212, 168, 75, 0.5);
            background: rgba(5, 39, 31, 0.78);
            color: var(--kh-cream);
            font-family: var(--kh-sans);
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            backdrop-filter: blur(10px);
            transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }

        .desktop-kreasi-pill {
            background: linear-gradient(135deg, var(--kh-gold) 0%, #b58428 100%);
            color: #05271f;
            border-color: var(--kh-gold-light);
        }

        .desktop-kreasi-pill:hover,
        .kh-desktop-music-pill:hover {
            transform: translateY(-2px);
        }

        /* Right Mobile Invitation Frame */
        .kh-mobile-frame {
            width: 100%;
            min-height: 100vh;
            background-color: var(--kh-cream);
            position: relative;
            overflow-x: hidden;
        }

        @media (min-width: 1024px) {
            .kh-mobile-frame {
                width: var(--kh-frame-w);
                margin-left: auto;
                box-shadow: -15px 0 35px rgba(0, 0, 0, 0.45);
                border-left: 1px solid rgba(212, 168, 75, 0.22);
            }
        }

        /* ── STICKY ISLAMIC GEOMETRIC TOP ORNAMENT ──────────────────── */
        .kh-sticky-ornament {
            position: sticky;
            top: 0;
            z-index: 80;
            pointer-events: none;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0 14px;
            margin-bottom: -74px;
            height: 74px;
            overflow: visible;
        }

        .kh-lantern-svg {
            width: 56px;
            height: 74px;
            filter: drop-shadow(0 6px 12px rgba(5, 39, 31, 0.16));
        }

        @media (prefers-reduced-motion: no-preference) {
            .kh-lantern-sway {
                transform-origin: top center;
                animation: khLanternSway 5.5s ease-in-out infinite alternate;
            }
            @keyframes khLanternSway {
                0% { transform: rotate(-2.5deg); }
                100% { transform: rotate(2.5deg); }
            }
        }

        /* ── FIXED COVER GATE (NEVER SCROLLS BEFORE OPENING) ─────────── */
        .kh-cover-gate {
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
            padding: 36px 26px 40px;
            color: var(--kh-cream);
            background-color: var(--kh-emerald-deep);
            overflow: hidden;
            transition: opacity 0.65s ease, transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.65s;
        }

        @media (min-width: 1024px) {
            .kh-cover-gate {
                left: auto;
                right: 0;
                width: var(--kh-frame-w);
            }
        }

        .kh-cover-gate.is-opened {
            opacity: 0;
            transform: translateY(-28px);
            visibility: hidden;
            pointer-events: none;
        }

        .kh-gate-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.34;
            z-index: 0;
        }

        .kh-gate-gradient {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 50% 28%, rgba(212, 168, 75, 0.24) 0%, transparent 56%),
                linear-gradient(180deg, rgba(5, 39, 31, 0.88) 0%, rgba(11, 79, 63, 0.82) 52%, rgba(5, 39, 31, 0.96) 100%);
            z-index: 1;
        }

        .kh-gate-arch-border {
            position: relative;
            z-index: 2;
            width: 100%;
            height: 100%;
            border: 1px solid rgba(212, 168, 75, 0.38);
            border-top-left-radius: 190px;
            border-top-right-radius: 190px;
            border-bottom-left-radius: 24px;
            border-bottom-right-radius: 24px;
            padding: 36px 22px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(180deg, rgba(251, 247, 238, 0.04) 0%, rgba(5, 39, 31, 0.4) 100%);
        }

        .kh-gate-badge {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--kh-gold-light);
        }

        .kh-gate-title {
            font-family: var(--kh-serif);
            font-size: 2.6rem;
            font-weight: 600;
            line-height: 1.08;
            color: #ffffff;
            margin: 10px 0 6px;
        }

        .kh-gate-sub {
            font-family: var(--kh-arabic);
            font-size: 1.35rem;
            color: var(--kh-gold-light);
        }

        .kh-gate-guest-box {
            width: 100%;
            max-width: 320px;
            padding: 16px 20px;
            border-radius: 18px;
            background: rgba(5, 39, 31, 0.72);
            border: 1px solid rgba(212, 168, 75, 0.42);
            backdrop-filter: blur(8px);
        }

        .kh-gate-guest-label {
            font-size: 0.74rem;
            color: rgba(251, 247, 238, 0.78);
            letter-spacing: 0.04em;
            margin-bottom: 4px;
        }

        .kh-gate-guest-name {
            font-family: var(--kh-serif);
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--kh-gold-light);
            word-break: break-word;
        }

        .kh-open-btn {
            margin-top: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 30px;
            border-radius: 999px;
            border: 1px solid var(--kh-gold-light);
            background: linear-gradient(135deg, var(--kh-gold) 0%, #bd8d2d 100%);
            color: #05271f;
            font-family: var(--kh-sans);
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            cursor: pointer;
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kh-open-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.42);
        }

        /* ── SECTIONS & TYPOGRAPHY ───────────────────────────────────── */
        .kh-section {
            padding: 58px 24px;
            position: relative;
        }

        .kh-section-alt {
            background-color: var(--kh-cream-alt);
        }

        .kh-section-emerald {
            background: linear-gradient(165deg, var(--kh-emerald) 0%, var(--kh-emerald-deep) 100%);
            color: var(--kh-cream);
        }

        .kh-section-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .kh-tagline {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: #8c6920;
            background: rgba(212, 168, 75, 0.14);
            border: 1px solid rgba(212, 168, 75, 0.34);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .kh-section-emerald .kh-tagline {
            color: var(--kh-gold-light);
            background: rgba(251, 247, 238, 0.08);
            border-color: rgba(212, 168, 75, 0.42);
        }

        .kh-title {
            font-family: var(--kh-serif);
            font-size: 2.1rem;
            font-weight: 600;
            line-height: 1.15;
            color: var(--kh-emerald);
        }

        .kh-section-emerald .kh-title {
            color: var(--kh-cream);
        }

        .kh-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 14px auto 0;
            max-width: 220px;
        }

        .kh-divider-line {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--kh-gold), transparent);
        }

        /* Section 1: Guest Greeting Card (#guestSection - MANDATORY FIRST) */
        .kh-guest-card {
            background: linear-gradient(180deg, #ffffff 0%, #fcf8ef 100%);
            border: 1px solid rgba(212, 168, 75, 0.42);
            border-radius: 26px;
            padding: 30px 22px;
            text-align: center;
            box-shadow: 0 18px 38px rgba(11, 79, 63, 0.08);
            position: relative;
        }

        .kh-guest-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 999px;
            background: var(--kh-emerald);
            color: var(--kh-gold-light);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .kh-guest-to {
            font-size: 0.85rem;
            color: var(--kh-muted);
            margin-bottom: 4px;
        }

        .kh-guest-name-display {
            font-family: var(--kh-serif);
            font-size: 1.95rem;
            font-weight: 700;
            color: var(--kh-emerald);
            line-height: 1.2;
            margin-bottom: 14px;
            word-break: break-word;
        }

        .kh-guest-note {
            font-size: 0.88rem;
            color: var(--kh-muted);
            line-height: 1.7;
        }

        /* Section 2: Hero Bismillah & Prayer + Countdown */
        .kh-arabic-bismillah {
            font-family: var(--kh-arabic);
            font-size: 1.9rem;
            color: var(--kh-gold-light);
            text-align: center;
            margin-bottom: 10px;
        }

        .kh-hero-name {
            font-family: var(--kh-serif);
            font-size: 2.55rem;
            font-weight: 600;
            line-height: 1.12;
            text-align: center;
            color: #ffffff;
            margin-bottom: 16px;
        }

        .kh-quote-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(212, 168, 75, 0.34);
            border-radius: 20px;
            padding: 22px 20px;
            text-align: center;
            margin-bottom: 24px;
        }

        .kh-quote-text {
            font-size: 0.92rem;
            line-height: 1.75;
            color: rgba(251, 247, 238, 0.94);
            font-style: italic;
            margin-bottom: 10px;
        }

        .kh-quote-ref {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--kh-gold-light);
        }

        .kh-countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-top: 18px;
        }

        .kh-cd-item {
            background: rgba(5, 39, 31, 0.72);
            border: 1px solid rgba(212, 168, 75, 0.42);
            border-radius: 16px;
            padding: 12px 6px;
            text-align: center;
        }

        .kh-cd-num {
            display: block;
            font-family: var(--kh-serif);
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--kh-gold-light);
            line-height: 1.1;
        }

        .kh-cd-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(251, 247, 238, 0.8);
        }

        .kh-cal-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 22px;
            padding: 11px 22px;
            border-radius: 999px;
            border: 1px solid var(--kh-gold-light);
            background: rgba(212, 168, 75, 0.16);
            color: var(--kh-gold-light);
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .kh-cal-btn:hover {
            background: rgba(212, 168, 75, 0.28);
        }

        /* Section 3: Child Profile Arch Card */
        .kh-child-card {
            background: var(--kh-card);
            border: 1px solid rgba(212, 168, 75, 0.42);
            border-radius: 28px;
            padding: 32px 22px;
            text-align: center;
            box-shadow: 0 18px 40px rgba(11, 79, 63, 0.08);
        }

        .kh-arch-photo-wrap {
            width: 220px;
            height: 280px;
            margin: 0 auto 22px;
            border-top-left-radius: 120px;
            border-top-right-radius: 120px;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            padding: 7px;
            background: linear-gradient(145deg, var(--kh-gold), #a57a22, var(--kh-emerald));
            box-shadow: 0 16px 32px rgba(11, 79, 63, 0.18);
        }

        .kh-arch-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-top-left-radius: 114px;
            border-top-right-radius: 114px;
            border-bottom-left-radius: 14px;
            border-bottom-right-radius: 14px;
            display: block;
            background: var(--kh-cream-alt);
        }

        .kh-child-call {
            font-family: var(--kh-serif);
            font-size: 2.35rem;
            font-weight: 700;
            color: var(--kh-emerald);
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .kh-child-full {
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--kh-text);
            margin-bottom: 10px;
        }

        .kh-child-order {
            font-size: 0.84rem;
            color: var(--kh-muted);
        }

        .kh-child-parents {
            font-size: 0.94rem;
            font-weight: 600;
            color: var(--kh-emerald);
            margin-top: 3px;
        }

        /* Section 4: Events */
        .kh-event-stack {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .kh-event-card {
            background: var(--kh-card);
            border: 1px solid rgba(11, 79, 63, 0.16);
            border-top: 4px solid var(--kh-emerald);
            border-radius: 22px;
            padding: 24px 20px;
            text-align: center;
            box-shadow: 0 12px 28px rgba(11, 79, 63, 0.06);
        }

        .kh-event-title {
            font-family: var(--kh-serif);
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--kh-emerald);
            margin-bottom: 10px;
        }

        .kh-event-meta {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 0.88rem;
            color: var(--kh-text);
            margin-bottom: 14px;
        }

        .kh-event-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .kh-event-address {
            font-size: 0.82rem;
            color: var(--kh-muted);
            line-height: 1.55;
            margin-bottom: 14px;
        }

        .kh-dresscode-badge {
            display: inline-block;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--kh-emerald);
            background: rgba(11, 79, 63, 0.08);
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }

        .kh-map-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 20px;
            border-radius: 999px;
            background: var(--kh-emerald);
            color: var(--kh-cream);
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.2s ease;
        }

        .kh-map-btn:hover {
            background: var(--kh-emerald-mid);
        }

        /* Section 5: Milestones / Stories */
        .kh-story-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            border-left: 2px solid rgba(212, 168, 75, 0.55);
            padding-left: 18px;
            margin-left: 6px;
        }

        .kh-story-card {
            background: var(--kh-card);
            border: 1px solid rgba(11, 79, 63, 0.12);
            border-radius: 18px;
            padding: 18px;
            position: relative;
        }

        .kh-story-card::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 22px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--kh-gold);
            border: 2px solid var(--kh-cream);
        }

        .kh-story-year {
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            color: #8c6920;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .kh-story-title {
            font-family: var(--kh-serif);
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--kh-emerald);
            margin-bottom: 6px;
        }

        .kh-story-text {
            font-size: 0.86rem;
            color: var(--kh-muted);
            line-height: 1.65;
        }

        /* Section 6: Gallery Grid */
        .kh-gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .kh-gallery-btn {
            display: block;
            width: 100%;
            aspect-ratio: 4 / 5;
            border: 1px solid rgba(212, 168, 75, 0.36);
            border-radius: 16px;
            overflow: hidden;
            padding: 0;
            background: var(--kh-cream-alt);
            cursor: pointer;
        }

        .kh-gallery-btn img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }

        .kh-gallery-btn:hover img {
            transform: scale(1.04);
        }

        /* Section 7: Video / Live Stream */
        .kh-video-frame {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid rgba(212, 168, 75, 0.42);
            background: #05271f;
        }

        .kh-video-frame iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        /* Section 8: Tanda Kasih / Gifts */
        .kh-gift-stack {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .kh-gift-card {
            background: linear-gradient(135deg, var(--kh-emerald) 0%, #07382c 100%);
            color: var(--kh-cream);
            border: 1px solid rgba(212, 168, 75, 0.45);
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 14px 28px rgba(5, 39, 31, 0.16);
        }

        .kh-gift-provider {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--kh-gold-light);
            margin-bottom: 6px;
        }

        .kh-gift-number {
            font-family: var(--kh-sans);
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #ffffff;
            margin-bottom: 4px;
            word-break: break-word;
        }

        .kh-gift-holder {
            font-size: 0.86rem;
            color: rgba(251, 247, 238, 0.85);
            margin-bottom: 14px;
        }

        .kh-copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 999px;
            border: 1px solid rgba(212, 168, 75, 0.6);
            background: rgba(212, 168, 75, 0.2);
            color: var(--kh-gold-light);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
        }

        /* Section 9 & 10: Forms & Wishes */
        .kh-form-card {
            background: var(--kh-card);
            border: 1px solid rgba(11, 79, 63, 0.15);
            border-radius: 24px;
            padding: 24px 20px;
            box-shadow: 0 14px 30px rgba(11, 79, 63, 0.06);
        }

        .kh-form-group {
            margin-bottom: 14px;
            text-align: left;
        }

        .kh-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--kh-emerald);
            margin-bottom: 6px;
        }

        .kh-input,
        .kh-select,
        .kh-textarea {
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid rgba(11, 79, 63, 0.22);
            background: #ffffff;
            color: var(--kh-text);
            font-family: var(--kh-sans);
            font-size: 0.88rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .kh-input:focus,
        .kh-select:focus,
        .kh-textarea:focus {
            outline: none;
            border-color: var(--kh-emerald);
            box-shadow: 0 0 0 3px rgba(11, 79, 63, 0.12);
        }

        .kh-submit-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 20px;
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, var(--kh-emerald) 0%, #07382c 100%);
            color: var(--kh-cream);
            font-family: var(--kh-sans);
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s ease;
        }

        .kh-submit-btn:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .kh-wishes-feed {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 360px;
            overflow-y: auto;
        }

        .kh-wish-item {
            background: var(--kh-card);
            border: 1px solid rgba(11, 79, 63, 0.14);
            border-radius: 16px;
            padding: 14px 16px;
            text-align: left;
        }

        .kh-wish-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }

        .kh-wish-author {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--kh-emerald);
        }

        .kh-wish-badge {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(212, 168, 75, 0.18);
            color: #8c6920;
        }

        .kh-wish-msg {
            font-size: 0.85rem;
            color: var(--kh-muted);
            line-height: 1.6;
        }

        /* Closing Section */
        .kh-closing {
            text-align: center;
            padding: 52px 24px 44px;
            background: linear-gradient(180deg, var(--kh-emerald) 0%, var(--kh-emerald-deep) 100%);
            color: var(--kh-cream);
        }

        .kh-closing-salam {
            font-family: var(--kh-serif);
            font-size: 1.45rem;
            font-style: italic;
            color: var(--kh-gold-light);
            margin-bottom: 12px;
        }

        .kh-closing-text {
            font-size: 0.88rem;
            color: rgba(251, 247, 238, 0.88);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .kh-closing-family {
            font-family: var(--kh-serif);
            font-size: 1.35rem;
            font-weight: 700;
            color: #ffffff;
        }

        /* ── FLOATING MOBILE CONTROLS (MUSIC & STUDIO KREASI) ───────── */
        .kh-floating-controls {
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
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid var(--kh-gold-light);
            background: linear-gradient(135deg, var(--kh-gold) 0%, #bd8d2d 100%);
            color: #05271f;
            font-family: var(--kh-sans);
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(5, 39, 31, 0.35);
            cursor: pointer;
        }

        @media (min-width: 1024px) {
            .mobile-kreasi-pill {
                display: none;
            }
        }

        .kh-music-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1px solid var(--kh-gold-light);
            background: rgba(5, 39, 31, 0.86);
            color: var(--kh-gold-light);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
            backdrop-filter: blur(8px);
        }

        @media (prefers-reduced-motion: no-preference) {
            .kh-music-btn.is-playing svg {
                animation: khSpin 8s linear infinite;
            }
            @keyframes khSpin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
        }

        /* ── STUDIO KREASI DRAWER (#kreasiPanel) ────────────────────── */
        .studio-kreasi-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9990;
            background: rgba(5, 39, 31, 0.62);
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
            background: #fffdf9;
            color: var(--kh-text);
            box-shadow: 12px 0 40px rgba(0, 0, 0, 0.3);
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
            background: linear-gradient(135deg, var(--kh-emerald) 0%, var(--kh-emerald-deep) 100%);
            color: var(--kh-cream);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .kreasi-title {
            font-family: var(--kh-serif);
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--kh-gold-light);
        }

        .kreasi-close {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid rgba(251, 247, 238, 0.3);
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
            color: #065f46;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 16px;
        }

        .kreasi-footer {
            padding: 14px 20px;
            border-top: 1px solid rgba(11, 79, 63, 0.14);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            background: var(--kh-cream);
        }

        .kreasi-btn-reset {
            padding: 10px 12px;
            border-radius: 999px;
            border: 1px solid rgba(11, 79, 63, 0.28);
            background: #ffffff;
            color: var(--kh-emerald);
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
        }

        .kreasi-btn-use {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 999px;
            background: var(--kh-emerald);
            color: var(--kh-cream);
            font-size: 0.8rem;
            font-weight: 700;
        }

        /* Lightbox & Toast */
        .kh-lightbox {
            position: fixed;
            inset: 0;
            z-index: 10000;
            background: rgba(5, 39, 31, 0.92);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .kh-lightbox.is-open {
            display: flex;
        }

        .kh-lightbox img {
            max-width: 100%;
            max-height: 86vh;
            border-radius: 16px;
            border: 2px solid var(--kh-gold);
        }

        .kh-lightbox-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: rgba(0, 0, 0, 0.4);
            color: #ffffff;
            font-size: 1.4rem;
            cursor: pointer;
        }

        .kh-toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            z-index: 10001;
            background: var(--kh-emerald-deep);
            color: var(--kh-gold-light);
            border: 1px solid var(--kh-gold);
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 0.84rem;
            font-weight: 600;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease, transform 0.25s ease;
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.35);
        }

        .kh-toast.is-show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <!-- Background Audio -->
    <audio id="khAudio" loop preload="none">
        <source src="{{ $bgMusic }}" type="audio/mpeg">
    </audio>

    <!-- COVER GATE (POSITION: FIXED, LOCKED UNTIL OPENED) -->
    <div id="coverGate" class="kh-cover-gate" role="dialog" aria-modal="true" aria-label="Sampul Undangan Walimatul Khitan">
        <img src="{{ $coverPhoto }}" alt="Latar Undangan Khitanan" class="kh-gate-bg">
        <div class="kh-gate-gradient"></div>
        <div class="kh-gate-arch-border">
            <div>
                <div class="kh-gate-badge">Walimatul Khitan</div>
                <svg width="58" height="44" viewBox="0 0 64 48" fill="none" style="margin:12px auto 0; display:block;" aria-hidden="true">
                    <path d="M32 6C24.5 6 18.5 12 18.5 19.5C18.5 27 24.5 33 32 33C34.5 33 36.8 32.3 38.8 31.1C34.3 30.8 30.8 27 30.8 22.3C30.8 17.6 34.3 13.8 38.8 13.5C36.8 12.3 34.5 11.6 32 11.6" stroke="#EDD082" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="43" cy="18" r="2.2" fill="#EDD082"/>
                    <path d="M8 40H56" stroke="#D4A84B" stroke-width="1.2" stroke-opacity="0.6" stroke-linecap="round"/>
                </svg>
            </div>

            <div>
                <p style="font-size:0.78rem; letter-spacing:0.14em; text-transform:uppercase; color:rgba(251,247,238,0.82);">Tasyakuran Putra Kami</p>
                <h1 class="kh-gate-title" data-live="couple-title">{{ $childCall ?: $pageTitle }}</h1>
                <div class="kh-gate-sub" aria-hidden="true">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
            </div>

            <div style="width:100%; display:flex; flex-direction:column; align-items:center;">
                <div class="kh-gate-guest-box">
                    <div class="kh-gate-guest-label">Kepada Yth. Bapak/Ibu/Saudara/i:</div>
                    <div class="kh-gate-guest-name" data-live="guest-name">{{ $guestName }}</div>
                </div>

                <button type="button" id="btnOpenInvitation" class="kh-open-btn">
                    <i data-lucide="mail-open" style="width:18px; height:18px;"></i>
                    <span>Buka Undangan</span>
                </button>
            </div>
        </div>
    </div>

    <div class="kh-shell">
        <!-- DESKTOP LEFT COLUMN (FIXED NON-SCROLLABLE EDITORIAL SHOWCASE) -->
        <aside class="kh-desktop-showcase" aria-label="Sorotan Editorial Walimatul Khitan">
            <img src="{{ $coverPhoto }}" alt="Cover Undangan {{ $pageTitle }}" class="kh-desktop-bg">
            <div class="kh-desktop-overlay"></div>
            <div class="kh-desktop-arch-decor"></div>

            <div class="kh-desktop-top">
                <span class="kh-desktop-pill">
                    <i data-lucide="sparkles" style="width:14px; height:14px;"></i>
                    <span>Walimatul Khitan</span>
                </span>
                @if($mainEventDate !== '')
                    <span class="kh-desktop-pill">{{ \Carbon\Carbon::parse($mainEventDate)->translatedFormat('d F Y') }}</span>
                @endif
            </div>

            <div class="kh-desktop-center">
                <div class="kh-desktop-arabic" aria-hidden="true">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
                <div class="kh-desktop-subtitle">Tasyakuran &amp; Doa Bersama</div>
                <h2 class="kh-desktop-title" data-live="couple-title">{{ $childCall ? "Ananda {$childCall}" : $pageTitle }}</h2>
                @if($quoteContentText !== '')
                    <p class="kh-desktop-quote" data-live="quote-text">"{{ $quoteContentText }}"</p>
                    @if($quoteRefText !== '')
                        <div class="kh-desktop-quote-ref" data-live="quote-ref">— {{ $quoteRefText }}</div>
                    @endif
                @endif
            </div>

            <div class="kh-desktop-bottom">
                <div style="font-size:0.78rem; color:rgba(251,247,238,0.75);">
                    Kepada Yth: <strong style="color:#edd082;" data-live="guest-name">{{ $guestName }}</strong>
                </div>
                <div class="kh-desktop-actions">
                    <button type="button" id="btnDesktopMusic" class="kh-desktop-music-pill" aria-label="Putar atau jeda musik latar">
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

        <!-- RIGHT COLUMN: MOBILE INVITATION FRAME -->
        <main class="kh-mobile-frame" id="khMobileFrame">
            <!-- Sticky Top Lanterns -->
            <div class="kh-sticky-ornament" aria-hidden="true">
                <svg class="kh-lantern-svg kh-lantern-sway" viewBox="0 0 60 80" fill="none">
                    <line x1="30" y1="0" x2="30" y2="20" stroke="#D4A84B" stroke-width="1.6"/>
                    <path d="M22 20H38L42 32V52L30 64L18 52V32L22 20Z" fill="#0B4F3F" stroke="#D4A84B" stroke-width="1.8"/>
                    <path d="M26 32H34V50L30 56L26 50V32Z" fill="#EDD082" fill-opacity="0.85"/>
                </svg>
                <svg class="kh-lantern-svg kh-lantern-sway" style="animation-delay: -2s;" viewBox="0 0 60 80" fill="none">
                    <line x1="30" y1="0" x2="30" y2="24" stroke="#D4A84B" stroke-width="1.6"/>
                    <path d="M24 24H36L39 34V50L30 60L21 50V34L24 24Z" fill="#0B4F3F" stroke="#D4A84B" stroke-width="1.8"/>
                    <path d="M27 34H33V48L30 53L27 48V34Z" fill="#EDD082" fill-opacity="0.85"/>
                </svg>
            </div>

            <!-- SECTION 1 (MANDATORY FIRST): SAMBUTAN TAMU KEHORMATAN -->
            <section class="kh-section" id="guestSection" style="padding-top: 84px;">
                <div class="kh-guest-card">
                    <div class="kh-guest-badge">
                        <i data-lucide="award" style="width:14px; height:14px;"></i>
                        <span>Tamu Kehormatan</span>
                    </div>
                    <p class="kh-guest-to">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                    <h2 class="kh-guest-name-display" data-live="guest-name">{{ $guestName }}</h2>
                    <p class="kh-guest-note">
                        Dengan memohon rahmat dan ridho Allah SWT, merupakan suatu kehormatan dan kebahagiaan bagi keluarga kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu pada acara Walimatul Khitan putra kami.
                    </p>
                </div>
            </section>

            <!-- SECTION 2: HERO DOA & COUNTDOWN -->
            <section class="kh-section kh-section-emerald" id="heroSection">
                <div class="kh-arabic-bismillah">بِسْمِ اللّٰهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
                <div style="text-align:center; font-size:0.75rem; font-weight:700; letter-spacing:0.2em; text-transform:uppercase; color:var(--kh-gold-light); margin-bottom:8px;">
                    Walimatul Khitan
                </div>
                <h2 class="kh-hero-name" data-live="couple-title">{{ $childCall ? "Ananda {$childCall}" : $pageTitle }}</h2>

                @if($invitation->isSectionVisible('quote') && ($quoteContentText !== '' || $quoteRefText !== ''))
                    <div class="kh-quote-box">
                        <p class="kh-quote-text" data-live="quote-text">"{{ $quoteContentText }}"</p>
                        @if($quoteRefText !== '')
                            <div class="kh-quote-ref" data-live="quote-ref">— {{ $quoteRefText }}</div>
                        @endif
                    </div>
                @endif

                @if($mainEventDate !== '')
                    <div style="text-align:center;">
                        <p style="font-size:0.76rem; font-weight:600; letter-spacing:0.18em; text-transform:uppercase; color:var(--kh-gold-light);">
                            Menuju Hari Tasyakuran
                        </p>
                        <div class="kh-countdown-grid" id="khCountdown" data-target="{{ $mainEventDate }}T{{ $mainEventTime }}:00">
                            <div class="kh-cd-item"><span class="kh-cd-num" id="cdDays">00</span><span class="kh-cd-label">Hari</span></div>
                            <div class="kh-cd-item"><span class="kh-cd-num" id="cdHours">00</span><span class="kh-cd-label">Jam</span></div>
                            <div class="kh-cd-item"><span class="kh-cd-num" id="cdMins">00</span><span class="kh-cd-label">Menit</span></div>
                            <div class="kh-cd-item"><span class="kh-cd-num" id="cdSecs">00</span><span class="kh-cd-label">Detik</span></div>
                        </div>
                        @if($googleCalUrl !== '')
                            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener noreferrer" class="kh-cal-btn">
                                <i data-lucide="calendar-plus" style="width:16px; height:16px;"></i>
                                <span>Simpan ke Google Calendar</span>
                            </a>
                        @endif
                    </div>
                @endif
            </section>

            <!-- SECTION 3: PROFIL ANAK YANG DIKHITAN -->
            @if($invitation->isSectionVisible('couple') && ($childCall !== '' || $childFull !== '' || $childPhoto !== '' || $isDemoMode))
            <section class="kh-section" id="childProfile">
                <div class="kh-section-header">
                    <span class="kh-tagline">Putra Terkasih</span>
                    <h2 class="kh-title">Profil Ananda</h2>
                    <div class="kh-divider">
                        <div class="kh-divider-line"></div>
                        <i data-lucide="star" style="width:15px; height:15px; color:#d4a84b;"></i>
                        <div class="kh-divider-line"></div>
                    </div>
                </div>

                <div class="kh-child-card">
                    @if($childPhoto !== '')
                        <div class="kh-arch-photo-wrap">
                            <img src="{{ $childPhoto }}" data-live="groom-photo" class="kh-arch-photo" alt="{{ $childFull ?: $childCall ?: 'Potret Ananda' }}"@if($isDemoMode) onerror="this.onerror=null; this.src='{{ asset('templates/khitanan-1/child-portrait.jpg') }}';"@endif>
                        </div>
                    @endif

                    @if($childCall !== '')
                        <h3 class="kh-child-call" data-live="groom-call">{{ $childCall }}</h3>
                    @endif

                    @if($childFull !== '')
                        <p class="kh-child-full" data-live="groom-full">{{ $childFull }}</p>
                    @endif

                    @if($childOrder !== '' || $parentsDisplay !== '')
                        <div style="margin-top:12px; padding-top:12px; border-top:1px dashed rgba(11,79,63,0.18);">
                            @if($childOrder !== '')
                                <div class="kh-child-order">{{ $childOrder }}</div>
                            @endif
                            @if($parentsDisplay !== '')
                                <div class="kh-child-parents" data-live="groom-parents">{{ $parentsDisplay }}</div>
                            @endif
                        </div>
                    @endif
                </div>
            </section>
            @endif

            <!-- SECTION 4: RANGKAIAN ACARA -->
            @if($invitation->isSectionVisible('events') && $events->isNotEmpty())
            <section class="kh-section kh-section-alt" id="events">
                <div class="kh-section-header">
                    <span class="kh-tagline">Waktu &amp; Tempat</span>
                    <h2 class="kh-title">Rangkaian Acara</h2>
                    <div class="kh-divider">
                        <div class="kh-divider-line"></div>
                        <i data-lucide="calendar-heart" style="width:15px; height:15px; color:#d4a84b;"></i>
                        <div class="kh-divider-line"></div>
                    </div>
                </div>

                <div class="kh-event-stack">
                    @foreach($events as $event)
                        <div class="kh-event-card">
                            <h3 class="kh-event-title">{{ $event->title }}</h3>
                            <div class="kh-event-meta">
                                @if($event->event_date)
                                    <div class="kh-event-row">
                                        <i data-lucide="calendar" style="width:15px; height:15px; color:#0b4f3f;"></i>
                                        <strong>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}</strong>
                                    </div>
                                @endif
                                @if($event->start_time)
                                    <div class="kh-event-row">
                                        <i data-lucide="clock" style="width:15px; height:15px; color:#0b4f3f;"></i>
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
                                    <div class="kh-event-row" style="margin-top:4px;">
                                        <i data-lucide="map-pin" style="width:15px; height:15px; color:#0b4f3f;"></i>
                                        <strong>{{ $event->location_name }}</strong>
                                    </div>
                                @endif
                            </div>

                            @if($event->location_address)
                                <p class="kh-event-address">{{ $event->location_address }}</p>
                            @endif

                            @if($event->dresscode)
                                <div>
                                    <span class="kh-dresscode-badge">Busana: {{ $event->dresscode }}</span>
                                </div>
                            @endif

                            @if($event->google_maps_url)
                                <a href="{{ $event->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="kh-map-btn">
                                    <i data-lucide="navigation" style="width:14px; height:14px;"></i>
                                    <span>Petunjuk Lokasi</span>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- SECTION 5: JEJAK TUMBUH KEMBANG (STORIES) -->
            @if($invitation->isSectionVisible('love_story') && $stories->isNotEmpty())
            <section class="kh-section" id="stories">
                <div class="kh-section-header">
                    <span class="kh-tagline">Jejak Langkah</span>
                    <h2 class="kh-title">Momen Tumbuh Kembang</h2>
                    <div class="kh-divider">
                        <div class="kh-divider-line"></div>
                        <i data-lucide="sparkles" style="width:15px; height:15px; color:#d4a84b;"></i>
                        <div class="kh-divider-line"></div>
                    </div>
                </div>

                <div class="kh-story-list">
                    @foreach($stories as $story)
                        <div class="kh-story-card">
                            @if($story->year_date)
                                <div class="kh-story-year">{{ $story->year_date }}</div>
                            @endif
                            <h3 class="kh-story-title">{{ $story->title }}</h3>
                            <p class="kh-story-text">{{ $story->story }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- SECTION 6: GALERI KENANGAN -->
            @if($invitation->isSectionVisible('gallery') && $galleries->isNotEmpty())
            <section class="kh-section kh-section-alt" id="gallery">
                <div class="kh-section-header">
                    <span class="kh-tagline">Album Kebersamaan</span>
                    <h2 class="kh-title">Galeri Foto</h2>
                    <div class="kh-divider">
                        <div class="kh-divider-line"></div>
                        <i data-lucide="image" style="width:15px; height:15px; color:#d4a84b;"></i>
                        <div class="kh-divider-line"></div>
                    </div>
                </div>

                <div class="kh-gallery-grid">
                    @foreach($galleries as $gallery)
                        @php
                            $galUrl = $gallery->media_url ?? '';
                            $galSrc = (str_starts_with($galUrl, 'http://') || str_starts_with($galUrl, 'https://') || str_starts_with($galUrl, '/'))
                                ? $galUrl
                                : asset('storage/' . ltrim($galUrl, '/'));
                        @endphp
                        @if($galUrl !== '')
                            <button type="button" class="kh-gallery-btn" onclick="openKhLightbox('{{ e($galSrc) }}')" aria-label="Perbesar foto {{ $gallery->caption ?? 'galeri' }}">
                                <img src="{{ $galSrc }}" alt="{{ $gallery->caption ?? 'Foto Galeri Khitanan' }}" loading="lazy"@if($isDemoMode) onerror="this.onerror=null; this.src='{{ asset('templates/khitanan-1/child-portrait.jpg') }}';"@endif>
                            </button>
                        @endif
                    @endforeach
                </div>
            </section>
            @endif

            <!-- SECTION 7: LIVESTREAM / VIDEO -->
            @if($invitation->isSectionVisible('livestream') && $embedVideoUrl)
            <section class="kh-section" id="livestream">
                <div class="kh-section-header">
                    <span class="kh-tagline">Siaran &amp; Dokumentasi</span>
                    <h2 class="kh-title">Video Acara</h2>
                </div>
                <div class="kh-video-frame">
                    <iframe src="{{ $embedVideoUrl }}" title="Video Walimatul Khitan" allowfullscreen loading="lazy"></iframe>
                </div>
            </section>
            @endif

            <!-- SECTION 8: PHOTOBOOTH -->
            <x-wedding-photobooth theme="khitanan-1" :invitation="$invitation" :couple="$couple" :events="$events" :couple-names="$childCall ? 'Khitanan ' . $childCall : null" />

            <!-- SECTION 9: TANDA KASIH -->
            @if($invitation->isSectionVisible('gift') && $gifts->isNotEmpty())
            <section class="kh-section kh-section-alt" id="gifts">
                <div class="kh-section-header">
                    <span class="kh-tagline">Hadiah &amp; Salaman Digital</span>
                    <h2 class="kh-title">Tanda Kasih</h2>
                    <div class="kh-divider">
                        <div class="kh-divider-line"></div>
                        <i data-lucide="gift" style="width:15px; height:15px; color:#d4a84b;"></i>
                        <div class="kh-divider-line"></div>
                    </div>
                </div>

                <div class="kh-gift-stack">
                    @foreach($gifts as $gift)
                        <div class="kh-gift-card">
                            <div class="kh-gift-provider">{{ $gift->provider_name }}</div>
                            @if($gift->gift_type === 'address')
                                <p style="font-size:0.88rem; color:#fbf7ee; line-height:1.6; margin-bottom:12px;">{{ $gift->address_detail ?? $gift->account_number }}</p>
                                @if($gift->account_holder)
                                    <div class="kh-gift-holder">Penerima: {{ $gift->account_holder }}</div>
                                @endif
                            @else
                                <div class="kh-gift-number">{{ $gift->account_number }}</div>
                                @if($gift->account_holder)
                                    <div class="kh-gift-holder">a.n. {{ $gift->account_holder }}</div>
                                @endif
                                @if($gift->account_number)
                                    <button type="button" class="kh-copy-btn" onclick="copyKhText('{{ e($gift->account_number) }}')">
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
            <section class="kh-section" id="rsvp">
                <div class="kh-section-header">
                    <span class="kh-tagline">Konfirmasi Kehadiran</span>
                    <h2 class="kh-title">Reservasi Tamu</h2>
                </div>
                <div class="kh-form-card">
                    <form id="khRsvpForm" action="{{ $rsvpRoute }}" method="POST">
                        @csrf
                        <input type="hidden" name="guest_code" value="{{ $guest?->code ?? request()->query('code') ?? '' }}">
                        <div class="kh-form-group">
                            <label class="kh-label" for="rsvp_sender_name">Nama Lengkap</label>
                            <input type="text" name="sender_name" id="rsvp_sender_name" class="kh-input" value="{{ $guest?->name ?? '' }}" placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="kh-form-group">
                            <label class="kh-label" for="rsvp_attendance_status">Konfirmasi Kehadiran</label>
                            <select name="attendance_status" id="rsvp_attendance_status" class="kh-select" required>
                                <option value="attending">InsyaAllah Hadir</option>
                                <option value="not_attending">Maaf, Berhalangan Hadir</option>
                            </select>
                        </div>
                        <div class="kh-form-group">
                            <label class="kh-label" for="rsvp_total_guests">Jumlah Tamu</label>
                            <select name="total_guests" id="rsvp_total_guests" class="kh-select">
                                <option value="1">1 Orang</option>
                                <option value="2" selected>2 Orang</option>
                                <option value="3">3 Orang</option>
                                <option value="4">4 Orang</option>
                            </select>
                        </div>
                        <div class="kh-form-group">
                            <label class="kh-label" for="rsvp_notes">Catatan (Opsional)</label>
                            <textarea name="notes" id="rsvp_notes" class="kh-textarea" rows="2" placeholder="Pesan singkat untuk tuan rumah"></textarea>
                        </div>
                        <button type="submit" class="kh-submit-btn" id="btnSubmitRsvp">
                            <i data-lucide="send" style="width:16px; height:16px;"></i>
                            <span>Kirim Konfirmasi</span>
                        </button>
                    </form>
                </div>
            </section>
            @endif

            <!-- SECTION 11: DOA & UCAPAN RESTU -->
            @if($invitation->isSectionVisible('wishes'))
            <section class="kh-section kh-section-alt" id="wishes">
                <div class="kh-section-header">
                    <span class="kh-tagline">Buku Tamu Digital</span>
                    <h2 class="kh-title">Doa &amp; Ucapan</h2>
                </div>
                <div class="kh-form-card">
                    <form id="khWishForm" action="{{ $wishRoute }}" method="POST">
                        @csrf
                        <input type="hidden" name="guest_code" value="{{ $guest?->code ?? request()->query('code') ?? '' }}">
                        <div class="kh-form-group">
                            <label class="kh-label" for="wish_sender_name">Nama Pengirim</label>
                            <input type="text" name="sender_name" id="wish_sender_name" class="kh-input" value="{{ $guest?->name ?? '' }}" placeholder="Nama Anda / Keluarga" required>
                        </div>
                        <div class="kh-form-group">
                            <label class="kh-label" for="wish_message">Untaian Doa</label>
                            <textarea name="message" id="wish_message" class="kh-textarea" rows="3" placeholder="Tuliskan doa terbaik untuk ananda dan keluarga..." required></textarea>
                        </div>
                        <button type="submit" class="kh-submit-btn" id="btnSubmitWish">
                            <i data-lucide="heart" style="width:16px; height:16px;"></i>
                            <span>Kirim Doa Terbaik</span>
                        </button>
                    </form>
                </div>

                @if($wishes->isNotEmpty())
                    <div class="kh-wishes-feed" id="khWishesFeed">
                        @foreach($wishes as $wish)
                            <div class="kh-wish-item">
                                <div class="kh-wish-header">
                                    <span class="kh-wish-author">{{ $wish->sender_name }}</span>
                                    <span class="kh-wish-badge">{{ $wish->is_pinned ? 'Disematkan' : 'Doa Tamu' }}</span>
                                </div>
                                <p class="kh-wish-msg">{{ $wish->message }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="kh-wishes-feed" id="khWishesFeed"></div>
                @endif
            </section>
            @endif

            <!-- SECTION 12: PENUTUP & FOOTER -->
            <section class="kh-closing">
                <div class="kh-closing-salam">Wassalamu'alaikum Warahmatullahi Wabarakatuh</div>
                <p class="kh-closing-text">
                    Atas kehadiran dan doa restu Bapak/Ibu/Saudara/i untuk putra kami, kami sekeluarga mengucapkan jazakumullahu khairan katsiran.
                </p>
                @if($parentsDisplay !== '' || $childCall !== '')
                    <div style="font-size:0.78rem; color:rgba(251,247,238,0.72); letter-spacing:0.1em; text-transform:uppercase; margin-bottom:4px;">Hormat Kami yang Mengundang</div>
                    <div class="kh-closing-family" data-live="couple-title-reverse">
                        {{ $parentsDisplay ?: ($childCall ? "Keluarga Ananda {$childCall}" : $pageTitle) }}
                    </div>
                @endif
            </section>

            <x-invitation-footer theme="khitanan-1" :invitation="$invitation" />
        </main>
    </div>

    <!-- FLOATING MOBILE MUSIC & STUDIO KREASI TRIGGER -->
    <div class="kh-floating-controls">
        <button id="btnMobileStudioKreasi" type="button" class="mobile-kreasi-pill" title="Studio Kreasi" aria-label="Buka Studio Kreasi Simulasi Undangan">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
            </svg>
            <span>Studio Kreasi</span>
        </button>

        <button id="btnMobileMusic" type="button" class="kh-music-btn" aria-label="Putar atau jeda musik latar">
            <i data-lucide="disc-3" style="width:20px; height:20px;"></i>
        </button>
    </div>

    <!-- STUDIO KREASI DRAWER -->
    <div id="kreasiBackdrop" class="studio-kreasi-backdrop" aria-hidden="true"></div>
    <aside id="kreasiPanel" class="studio-kreasi-panel" aria-label="Studio Kreasi Simulasi Undangan" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="kreasi-header">
            <div>
                <h2 class="kreasi-title">Studio Kreasi</h2>
                <div style="font-size:0.74rem; color:rgba(251,247,238,0.82);">Simulasi Pratinjau Template Khitanan 1</div>
            </div>
            <button type="button" id="btnCloseStudioKreasi" class="kreasi-close" aria-label="Tutup Studio Kreasi">&times;</button>
        </div>

        <div class="kreasi-body">
            <div class="kreasi-note">
                Ubah data di bawah untuk mencoba pratinjau langsung di browser Anda. Perubahan di sini bersifat sementara (tidak tersimpan ke server).
            </div>

            <div class="kh-form-group">
                <label class="kh-label" for="skChildCall">Nama Panggilan Ananda</label>
                <input type="text" id="skChildCall" class="kh-input" value="{{ $childCall }}" placeholder="Masukkan nama panggilan anak">
            </div>

            <div class="kh-form-group">
                <label class="kh-label" for="skChildFull">Nama Lengkap Ananda</label>
                <input type="text" id="skChildFull" class="kh-input" value="{{ $childFull }}" placeholder="Masukkan nama lengkap anak">
            </div>

            <div class="kh-form-group">
                <label class="kh-label" for="skParents">Nama Orang Tua</label>
                <input type="text" id="skParents" class="kh-input" value="{{ $parentsDisplay }}" placeholder="Nama Bapak & Ibu">
            </div>

            <div class="kh-form-group">
                <label class="kh-label" for="skChildPhoto">Coba Ganti Foto Ananda</label>
                <input type="file" id="skChildPhoto" class="kh-input" accept="image/*" style="padding:8px;">
            </div>

            <div class="kh-form-group">
                <label class="kh-label" for="skGuestName">Nama Tamu Kehormatan</label>
                <input type="text" id="skGuestName" class="kh-input" value="{{ $guestName }}">
            </div>

            <div class="kh-form-group">
                <label class="kh-label" for="skQuoteText">Kutipan Doa Anak Sholeh</label>
                <textarea id="skQuoteText" class="kh-textarea" rows="3">{{ $quoteContentText }}</textarea>
            </div>

            <div class="kh-form-group">
                <label class="kh-label" for="skQuoteRef">Sumber / Judul Doa</label>
                <input type="text" id="skQuoteRef" class="kh-input" value="{{ $quoteRefText }}">
            </div>
        </div>

        <div class="kreasi-footer">
            <button type="button" id="btnResetStudioKreasi" class="kreasi-btn-reset">Reset Semula</button>
            <a href="{{ auth()->check() ? url('/dashboard/invitations/create?template=khitanan-1') : route('register') }}" class="kreasi-btn-use">Pakai Template Ini</a>
        </div>
    </aside>

    <!-- LIGHTBOX & TOAST -->
    <div id="khLightbox" class="kh-lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau Foto Galeri">
        <button type="button" class="kh-lightbox-close" onclick="closeKhLightbox()" aria-label="Tutup pratinjau">&times;</button>
        <img id="khLightboxImg" src="" alt="Pratinjau foto">
    </div>

    <div id="khToast" class="kh-toast" role="status" aria-live="polite"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.lucide) {
                lucide.createIcons();
            }

            const audio = document.getElementById('khAudio');
            const btnMobileMusic = document.getElementById('btnMobileMusic');
            const btnDesktopMusic = document.getElementById('btnDesktopMusic');
            const desktopMusicLabel = document.getElementById('desktopMusicLabel');
            let isPlaying = false;

            function updateMusicState(playing) {
                isPlaying = playing;
                if (btnMobileMusic) {
                    btnMobileMusic.classList.toggle('is-playing', playing);
                }
                if (desktopMusicLabel) {
                    desktopMusicLabel.textContent = playing ? 'Jeda Musik' : 'Musik Latar';
                }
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
                    toggleAudio(true);

                    if (guestSection) {
                        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                        setTimeout(() => {
                            guestSection.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
                        }, 180);
                    }
                });
            }

            // ── Countdown Timer ─────────────────────────────────────────────
            const cdEl = document.getElementById('khCountdown');
            if (cdEl && cdEl.dataset.target) {
                const targetTime = new Date(cdEl.dataset.target).getTime();
                if (!Number.isNaN(targetTime)) {
                    const tick = () => {
                        const diff = Math.max(0, targetTime - Date.now());
                        const d = Math.floor(diff / 86400000);
                        const h = Math.floor((diff % 86400000) / 3600000);
                        const m = Math.floor((diff % 3600000) / 60000);
                        const s = Math.floor((diff % 60000) / 1000);
                        document.getElementById('cdDays').textContent = String(d).padStart(2, '0');
                        document.getElementById('cdHours').textContent = String(h).padStart(2, '0');
                        document.getElementById('cdMins').textContent = String(m).padStart(2, '0');
                        document.getElementById('cdSecs').textContent = String(s).padStart(2, '0');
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

            const rsvpForm = document.getElementById('khRsvpForm');
            if (rsvpForm) {
                rsvpForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnSubmitRsvp');
                    const orig = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<span>Mengirim...</span>';

                    fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        showKhToast(data.message || 'Konfirmasi kehadiran berhasil dikirim.');
                    })
                    .catch(() => {
                        showKhToast('Konfirmasi kehadiran telah dicatat. Terima kasih!');
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                    });
                });
            }

            const wishForm = document.getElementById('khWishForm');
            if (wishForm) {
                wishForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const btn = document.getElementById('btnSubmitWish');
                    const orig = btn.innerHTML;
                    const senderName = document.getElementById('wish_sender_name').value;
                    const message = document.getElementById('wish_message').value;

                    btn.disabled = true;
                    btn.innerHTML = '<span>Mengirim...</span>';

                    fetch(this.action, {
                        method: 'POST',
                        body: new FormData(this),
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        showKhToast(data.message || 'Doa dan ucapan Anda telah terkirim!');
                        document.getElementById('wish_message').value = '';
                        const feed = document.getElementById('khWishesFeed');
                        if (feed) {
                            const item = document.createElement('div');
                            item.className = 'kh-wish-item';
                            item.innerHTML = `
                                <div class="kh-wish-header">
                                    <span class="kh-wish-author">${escapeHtml(senderName)}</span>
                                    <span class="kh-wish-badge">Baru saja</span>
                                </div>
                                <p class="kh-wish-msg">${escapeHtml(message)}</p>
                            `;
                            feed.prepend(item);
                        }
                    })
                    .catch(() => {
                        showKhToast('Doa Anda berhasil dikirim.');
                    })
                    .finally(() => {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                    });
                });
            }

            // ── Studio Kreasi Client-Side Playground ────────────────────────
            const panel = document.getElementById('kreasiPanel');
            const backdrop = document.getElementById('kreasiBackdrop');
            const btnDesktopSK = document.getElementById('btnOpenStudioKreasi');
            const btnMobileSK = document.getElementById('btnMobileStudioKreasi');
            const btnCloseSK = document.getElementById('btnCloseStudioKreasi');
            const btnResetSK = document.getElementById('btnResetStudioKreasi');

            const skChildCall = document.getElementById('skChildCall');
            const skChildFull = document.getElementById('skChildFull');
            const skParents = document.getElementById('skParents');
            const skChildPhoto = document.getElementById('skChildPhoto');
            const skGuestName = document.getElementById('skGuestName');
            const skQuoteText = document.getElementById('skQuoteText');
            const skQuoteRef = document.getElementById('skQuoteRef');

            const initialLive = {
                childCall: skChildCall ? skChildCall.value : '',
                childFull: skChildFull ? skChildFull.value : '',
                parents: skParents ? skParents.value : '',
                guestName: skGuestName ? skGuestName.value : '',
                quoteText: skQuoteText ? skQuoteText.value : '',
                quoteRef: skQuoteRef ? skQuoteRef.value : '',
                childPhoto: (document.querySelector('[data-live="groom-photo"]')?.getAttribute('src')) || ''
            };

            function setKreasiOpen(open) {
                if (!panel || !backdrop) return;
                panel.classList.toggle('is-open', open);
                backdrop.classList.toggle('is-open', open);
                panel.setAttribute('aria-hidden', open ? 'false' : 'true');
                backdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
            }

            if (btnDesktopSK) btnDesktopSK.addEventListener('click', () => setKreasiOpen(true));
            if (btnMobileSK) btnMobileSK.addEventListener('click', () => setKreasiOpen(true));
            if (btnCloseSK) btnCloseSK.addEventListener('click', () => setKreasiOpen(false));
            if (backdrop) backdrop.addEventListener('click', () => setKreasiOpen(false));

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
            if (skChildFull) {
                skChildFull.addEventListener('input', () => bindLiveText('[data-live="groom-full"]', skChildFull.value));
            }
            if (skParents) {
                skParents.addEventListener('input', () => {
                    bindLiveText('[data-live="groom-parents"]', skParents.value);
                    bindLiveText('[data-live="couple-title-reverse"]', skParents.value);
                });
            }
            if (skGuestName) {
                skGuestName.addEventListener('input', () => bindLiveText('[data-live="guest-name"]', skGuestName.value));
            }
            if (skQuoteText) {
                skQuoteText.addEventListener('input', () => bindLiveText('[data-live="quote-text"]', `"${skQuoteText.value}"`));
            }
            if (skQuoteRef) {
                skQuoteRef.addEventListener('input', () => bindLiveText('[data-live="quote-ref"]', skQuoteRef.value ? `— ${skQuoteRef.value}` : ''));
            }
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
                    showKhToast('Simulasi Studio Kreasi dikembalikan ke semula.');
                });
            }
        });

        function showKhToast(msg) {
            const toast = document.getElementById('khToast');
            if (!toast) return;
            toast.textContent = msg;
            toast.classList.add('is-show');
            setTimeout(() => toast.classList.remove('is-show'), 3200);
        }

        function copyKhText(text) {
            if (!navigator.clipboard) {
                showKhToast('Silakan salin nomor secara manual.');
                return;
            }
            navigator.clipboard.writeText(text).then(() => {
                showKhToast('Nomor rekening berhasil disalin!');
            });
        }

        function openKhLightbox(src) {
            const box = document.getElementById('khLightbox');
            const img = document.getElementById('khLightboxImg');
            if (!box || !img) return;
            img.src = src;
            box.classList.add('is-open');
        }

        function closeKhLightbox() {
            const box = document.getElementById('khLightbox');
            if (box) box.classList.remove('is-open');
        }
    </script>
</body>
</html>
