<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $invitation->title ?? 'The Wedding of Sekar & Aby' }}</title>
    <meta name="description" content="Undangan Pernikahan Digital {{ $invitation->title ?? 'Sekar & Aby' }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/webp" href="/templates/sekar-aby/bg-header-1.webp">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cambo&family=Cormorant+Upright:wght@300;400;500;600;700&family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: 'Hatolie';
            src: url('/templates/sekar-aby/Hatolie.otf') format('opentype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --color-bg-paper: #f7f5ef;
            --color-cream: #faf8f5;
            --color-dark: #272421;
            --color-dark-muted: #59534c;
            --color-gold: #ab8e5c;
            --color-gold-dark: #8c7347;
            --color-gold-light: #d8c29d;
            --color-border: rgba(171, 142, 92, 0.25);
            --font-script: 'Hatolie', cursive;
            --font-serif: 'Cambo', 'Cormorant Upright', Georgia, serif;
            --font-serif-upright: 'Cormorant Upright', serif;
            --font-sans: 'Montserrat', 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            width: 100%;
            height: 100%;
            background-color: #12100e;
            font-family: var(--font-sans);
            color: var(--color-dark);
            overflow: hidden;
        }

        /* ── Animations ─────────────────────────────────────────────────── */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        @keyframes MoveUpDown {
            0% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(0, 10px, 0); }
            100% { transform: translate3d(0, 0, 0); }
        }
        @keyframes flowerAnimationCoverLeft {
            0% { transform: scaleX(-1) rotate(-50.1deg); }
            50% { transform: scaleX(-1) rotate(-46.1deg); }
            100% { transform: scaleX(-1) rotate(-52.1deg); }
        }
        @keyframes flowerAnimationCoverRight {
            0% { transform: rotate(-50.1deg); }
            50% { transform: rotate(-46.1deg); }
            100% { transform: rotate(-52.1deg); }
        }
        @keyframes flowerAnimationCoverBottomLeft {
            0% { transform: scaleX(-1) rotate(24.2deg); }
            50% { transform: scaleX(-1) rotate(26.2deg); }
            100% { transform: scaleX(-1) rotate(30.2deg); }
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
        @keyframes flowerAnimationFlipped {
            0% { transform: scaleX(-1) rotate(0deg); }
            50% { transform: scaleX(-1) rotate(4deg); }
            100% { transform: scaleX(-1) rotate(-2deg); }
        }

        /* ── Continuous Swaying Animations (Invitato Exact) ────────────── */
        .animation__flower {
            animation: 4s ease-in-out -4s infinite alternate none running flowerAnimation;
            transform-origin: 50% 25%;
            will-change: transform;
        }
        .animation__flower-invert {
            animation: 4s ease-in-out -4s infinite alternate none running flowerAnimationInvert;
            transform-origin: 50% 25%;
            will-change: transform;
        }
        .animation__flower-flipped {
            animation: 4s ease-in-out -4s infinite alternate none running flowerAnimationFlipped;
            transform-origin: 50% 25%;
            will-change: transform;
        }
        .animation__flower-cover-left {
            animation: 4s ease-in-out -4s infinite alternate none running flowerAnimationCoverLeft;
            transform-origin: 50% 50%;
            will-change: transform;
        }
        .animation__flower-cover-right {
            animation: 4s ease-in-out -4s infinite alternate none running flowerAnimationCoverRight;
            transform-origin: 50% 50%;
            will-change: transform;
        }
        .animation__flower-cover-bottom-left {
            animation: 4s ease-in-out -4s infinite alternate none running flowerAnimationCoverBottomLeft;
            transform-origin: 20% 80%;
            will-change: transform;
        }
        .animation__flower-secondary {
            animation: 5s ease-in-out -4s infinite alternate none running MoveUpDown;
            will-change: transform;
        }

        /* ── Gate Entrance Reveal Animations (Initial Load) ────────────── */
        @keyframes gateCanopyReveal {
            0% { opacity: 0; transform: translate3d(0, -60px, 0); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes gateGardenReveal {
            0% { opacity: 0; transform: translate3d(0, 60px, 0); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes janurRevealLeft {
            0% {
                opacity: 0;
                transform: translate3d(-35px, 50px, 0) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }
        @keyframes janurRevealRight {
            0% {
                opacity: 0;
                transform: translate3d(35px, 50px, 0) scale(0.9);
            }
            100% {
                opacity: 1;
                transform: translate3d(0, 0, 0) scale(1);
            }
        }
        @keyframes midOrnamentRevealL {
            0% { opacity: 0; transform: translate3d(-20px, 0, 0); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes midOrnamentRevealR {
            0% { opacity: 0; transform: translate3d(20px, 0, 0); }
            100% { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes castleReveal {
            0% { opacity: 0; transform: scale(1.03); }
            100% { opacity: 1; transform: scale(1); }
        }

        @keyframes flyCross {
            0% { opacity: 0; transform: translate(0, 0) scale(0.8); }
            10% { opacity: 0.9; }
            45% { opacity: 0.9; }
            55% { opacity: 0; transform: translate(320px, 60px) scale(1); }
            100% { opacity: 0; transform: translate(320px, 60px) scale(1); }
        }
        @keyframes birdBob {
            0% { transform: translateY(0) rotate(-3deg); }
            50% { transform: translateY(-4px) rotate(3deg); }
            100% { transform: translateY(0) rotate(-3deg); }
        }
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ── Split Layout Shell ─────────────────────────────────────────── */
        .sekar-layout {
            display: flex;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            background-color: #12100e;
        }

        /* Desktop Left Side View */
        .sekar-desktop-left {
            display: none;
            position: relative;
            flex: 1;
            height: 100%;
            background: url('/templates/sekar-aby/prewedding-desktop.jpg') center center / cover no-repeat;
            overflow: hidden;
        }

        @media (min-width: 992px) {
            .sekar-desktop-left {
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
                padding: 60px;
            }
        }

        .sekar-desktop-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(18,16,14,0.15) 0%, rgba(18,16,14,0.65) 60%, rgba(18,16,14,0.92) 100%);
            z-index: 1;
        }

        .sekar-desktop-content {
            position: relative;
            z-index: 2;
            max-width: 580px;
            color: #fff;
        }

        .sekar-desktop-label {
            font-family: var(--font-serif);
            font-size: 0.85rem;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.85);
            margin-bottom: 12px;
        }

        .sekar-desktop-title {
            font-family: 'Hatolie', var(--font-serif);
            font-size: clamp(2.8rem, 4.2vw, 3.8rem);
            line-height: 1.1;
            font-weight: 400;
            letter-spacing: 0.02em;
            color: #fff7ed;
            margin-bottom: 20px;
            text-transform: none;
        }

        .sekar-desktop-quote {
            font-family: var(--font-serif);
            font-style: italic;
            font-size: 1.05rem;
            line-height: 1.7;
            color: rgba(255,255,255,0.85);
            margin-bottom: 12px;
        }

        .sekar-desktop-source {
            font-family: var(--font-serif);
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            color: var(--color-gold-light);
        }

        .sekar-desktop-controls {
            position: absolute;
            bottom: 30px;
            left: 30px;
            z-index: 5;
            display: flex;
            gap: 12px;
        }

        .sekar-ctrl-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.25);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .sekar-ctrl-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        /* Right Side Scroll Container */
        .sekar-main-container {
            width: 100%;
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            position: relative;
            background: #f7f5ef url('/templates/sekar-aby/bg-asset.webp') repeat center center;
            background-size: 450px auto;
            box-shadow: 0 0 50px rgba(0,0,0,0.5);
            scroll-behavior: smooth;
        }

        @media (min-width: 992px) {
            .sekar-main-container {
                width: 500px;
                min-width: 500px;
                max-width: 500px;
            }
        }

        /* ── Detail Content Top Video & Canopy (Invitato Exact) ──────────── */
        .sekar-motion-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            height: 45vh;
            pointer-events: none;
            background-image: linear-gradient(to bottom, #f5e4cf, transparent 120%);
            z-index: 85;
        }

        .sekar-motion-container {
            width: 100%;
            min-height: 80vh;
            position: relative;
            z-index: 80;
            overflow: hidden;
            background: #f7f5ef url('/templates/sekar-aby/thumbnail-motion.webp') center center / cover no-repeat;
        }

        .sekar-motion-video {
            width: 100%;
            min-height: 80vh;
            object-fit: cover;
            pointer-events: none;
            position: relative;
            z-index: 80;
            display: block;
        }

        .sekar-motion-fallback {
            min-height: 80vh;
            width: 100%;
            object-fit: cover;
            display: block;
        }

        /* Floating Scroll / Skip Hint at bottom of motion video */
        .sekar-motion-scroll-indicator {
            position: absolute;
            bottom: 22px;
            left: 50%;
            transform: translateX(-50%);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(195, 154, 107, 0.45);
            border-radius: 9999px;
            cursor: pointer;
            z-index: 92;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.25s ease;
            animation: bounceIndicator 2.4s infinite ease-in-out;
        }
        .sekar-motion-scroll-indicator:hover {
            background: rgba(255, 255, 255, 0.98);
            border-color: #c39a6b;
            transform: translateX(-50%) translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }
        .sekar-motion-scroll-text {
            font-family: 'Cambo', serif;
            font-size: 13px;
            letter-spacing: 0.04em;
            color: #636345;
            white-space: nowrap;
        }
        .sekar-motion-scroll-arrow {
            stroke: #8e8f51;
            transition: transform 0.2s ease;
        }
        .sekar-motion-scroll-indicator:hover .sekar-motion-scroll-arrow {
            transform: translateY(2px);
        }

        @keyframes bounceIndicator {
            0%, 20%, 50%, 80%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            40% {
                transform: translateX(-50%) translateY(6px);
            }
            60% {
                transform: translateX(-50%) translateY(3px);
            }
        }

        .sekar-detail-canopy {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            margin: 0 auto;
            width: min(100%, 500px);
            height: 0;
            z-index: 86;
            pointer-events: none;
        }

        /* ── Fullscreen Cover Gate (Invitato Exact) ────────────────────── */
        .sekar-gate {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            min-height: 100vh;
            z-index: 9999;
            background: #fff7ed url('/templates/sekar-aby/bg-asset.webp') center center / cover no-repeat;
            overflow: hidden;
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1) 0.35s, visibility 0.8s cubic-bezier(0.4, 0, 0.2, 1) 0.35s;
            will-change: opacity, visibility;
        }

        @media (min-width: 992px) {
            .sekar-gate {
                left: auto;
                right: 0;
                width: 500px;
            }
        }

        .sekar-gate.opened {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        body.gate-visible {
            overflow: hidden !important;
        }

        /* Top Gradient Overlay */
        .gate-gradient-top {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 50vh;
            background-image: linear-gradient(to bottom, #fff7ed, transparent 120%);
            z-index: 1;
            pointer-events: none;
        }

        /* Castle / Landscape Illustration */
        .gate-castle-img {
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            width: min(100vw, 500px);
            pointer-events: none;
            animation: castleReveal 1.6s cubic-bezier(0.16, 1, 0.3, 1) both;
            transition: opacity 0.75s ease 0.1s;
            will-change: opacity;
        }
        .sekar-gate.opened .gate-castle-img {
            opacity: 0;
        }

        /* Top Floral Canopy Frame (810x1440 coordinate space scaled to 500px) */
        .gate-top-frame {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            margin: 0 auto;
            width: min(100%, 500px);
            height: 0;
            z-index: 90;
            pointer-events: none;
            animation: gateCanopyReveal 1.3s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
            transition: transform 0.85s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.65s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-top-frame {
            transform: translateY(-120%) !important;
            opacity: 0;
        }
        .gate-top-frame-inner {
            position: absolute;
            width: 810px;
            height: 1440px;
            transform: scale(0.61728395);
            transform-origin: top left;
            top: 0;
            left: 0;
            pointer-events: none;
        }

        .gtf-h3-l {
            position: absolute; left: 0; top: 0; width: 590px; height: 348px;
            transform: matrix(0.427119, 0, 0, 0.426724, 66.064481, -0.00002);
            transform-origin: top left; pointer-events: none;
        }
        .gtf-h3-r {
            position: absolute; left: 0; top: 0; width: 590px; height: 348px;
            transform: matrix(1, 0, 0, 1, 473, 0) matrix(-0.427119, 0, 0, 0.426724, 253.034935, -0.00002);
            transform-origin: top left; pointer-events: none;
        }
        .gtf-h2-l {
            position: absolute; left: 0; top: 0; width: 509px; height: 877px;
            transform: matrix(0.40668, 0, 0, 0.406214, -14.432368, -31.608387);
            transform-origin: top left; pointer-events: none;
        }
        .gtf-h2-r {
            position: absolute; left: 0; top: 0; width: 509px; height: 877px;
            transform: matrix(1, 0, 0, 1, 603, 0) matrix(-0.40668, 0, 0, 0.406214, 206.824695, -31.608387);
            transform-origin: top left; pointer-events: none;
        }
        .gtf-h1-l {
            position: absolute; left: 0; top: 0; width: 219px; height: 182px;
            transform: matrix(0.407534, 0, 0, 0.407967, -0.660696, 12.711262);
            transform-origin: top left; pointer-events: none;
        }
        .gtf-h1-r {
            position: absolute; left: 0; top: 0; width: 219px; height: 182px;
            transform: matrix(1, 0, 0, 1, 720, 12) matrix(-0.407534, 0, 0, 0.407967, 89.997721, 0.711262);
            transform-origin: top left; pointer-events: none;
        }
        .gtf-h4-l {
            position: absolute; left: 0; top: 0; width: 415px; height: 405px;
            transform: matrix(0.36506, 0, 0, 0.364815, 95.829027, 87.147248);
            transform-origin: top left; pointer-events: none;
        }
        .gtf-h4-r {
            position: absolute; left: 0; top: 0; width: 415px; height: 405px;
            transform: matrix(1, 0, 0, 1, 554, 87) matrix(-0.36506, 0, 0, 0.364815, 152.489644, 0.147248);
            transform-origin: top left; pointer-events: none;
        }

        /* Flying Birds */
        .gate-birds-wrap {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 3;
            pointer-events: none;
            transition: opacity 0.4s ease;
            will-change: opacity;
        }
        .sekar-gate.opened .gate-birds-wrap {
            opacity: 0;
        }
        .gbird {
            position: absolute;
            left: -50px;
            animation: flyCross 13s ease-in-out infinite;
            will-change: transform, opacity;
        }
        .gbird img {
            object-fit: contain;
            will-change: transform;
        }

        /* Mid Floral & Janur Ornaments */
        .gate-mid-flower-l {
            position: absolute;
            top: 25vh;
            left: 0;
            z-index: 3;
            width: min(15vw, 70px);
            pointer-events: none;
            animation: midOrnamentRevealL 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.5s both;
            transition: transform 0.75s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-mid-flower-l {
            transform: translateX(-70px) !important;
            opacity: 0;
        }
        .gate-mid-flower-r {
            position: absolute;
            top: 25vh;
            right: 0;
            z-index: 3;
            width: min(15vw, 70px);
            pointer-events: none;
            animation: midOrnamentRevealR 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.5s both;
            transition: transform 0.75s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-mid-flower-r {
            transform: translateX(70px) !important;
            opacity: 0;
        }
        .gate-mid-leaf-r {
            position: absolute;
            top: 23vh;
            right: 20px;
            z-index: 2;
            width: min(23vw, 110px);
            pointer-events: none;
            animation: midOrnamentRevealR 1.3s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
            transition: transform 0.75s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-mid-leaf-r {
            transform: translateX(70px) !important;
            opacity: 0;
        }
        .gate-mid-leaf-l {
            position: absolute;
            top: 23vh;
            left: 20px;
            z-index: 2;
            width: min(23vw, 110px);
            pointer-events: none;
            animation: midOrnamentRevealL 1.3s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
            transition: transform 0.75s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-mid-leaf-l {
            transform: translateX(-70px) !important;
            opacity: 0;
        }
        .gate-mid-janur-l {
            position: absolute;
            bottom: 15vh;
            left: -25px;
            z-index: 2;
            width: min(45vw, 220px);
            height: min(60vw, 290px);
            pointer-events: none;
            animation: janurRevealLeft 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
            transition: transform 0.75s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-mid-janur-l {
            transform: translateX(-80px) !important;
            opacity: 0;
        }
        .gate-mid-janur-r {
            position: absolute;
            bottom: 15vh;
            right: -25px;
            z-index: 2;
            width: min(45vw, 220px);
            height: min(60vw, 290px);
            pointer-events: none;
            animation: janurRevealRight 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
            transition: transform 0.75s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-mid-janur-r {
            transform: translateX(80px) !important;
            opacity: 0;
        }

        /* Titles & Button Container */
        .gate-titles-wrap {
            position: absolute;
            top: 20vh;
            text-align: center;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 5;
            pointer-events: none;
            animation: fadeInUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.7s both;
            transition: transform 0.65s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.5s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-titles-wrap {
            transform: translateY(-35px) !important;
            opacity: 0;
        }
        .gate-title-sublabel {
            font-family: 'Cambo', serif;
            font-size: 16px;
            font-weight: 400;
            color: #636345;
            margin-bottom: 4px;
            letter-spacing: 0.15em;
        }
        .gate-title-names {
            font-family: 'Hatolie', serif;
            font-size: 24px;
            font-weight: 400;
            color: #cfaa64;
            margin-top: 4px;
            letter-spacing: 0.05em;
        }

        .gate-btn-container {
            width: 100%;
            position: absolute;
            bottom: 22vh;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeInUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) 1.0s both;
            transition: transform 0.45s ease, opacity 0.35s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-btn-container {
            transform: scale(0.85) !important;
            opacity: 0;
        }
        .gate-open-pill-btn {
            background-image: linear-gradient(to right, rgb(142, 143, 81), rgb(152, 149, 126));
            color: #ffffff;
            border: none;
            border-radius: 18px;
            padding: 10px 24px;
            font-family: 'Cambo', serif;
            font-size: 14px;
            font-weight: 400;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            cursor: pointer;
            animation: pulse 1.2s ease infinite;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            min-width: 140px;
        }
        .gate-open-pill-btn:hover {
            transform: scale(1.05);
            filter: brightness(1.06);
        }
        .gate-open-pill-btn.loading {
            animation: none !important;
            opacity: 0.9;
        }
        .gate-btn-spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            display: inline-block;
            animation: spinSlow 0.65s linear infinite;
        }

        /* Bottom Floral Garden (810x1440 coordinate space scaled to 500px) */
        .gate-bottom-frame {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            margin: 0 auto;
            width: min(100%, 500px);
            height: 0;
            z-index: 90;
            pointer-events: none;
            animation: gateGardenReveal 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.3s both;
            transition: transform 0.85s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.65s ease;
            will-change: transform, opacity;
        }
        .sekar-gate.opened .gate-bottom-frame {
            transform: translateY(120%) !important;
            opacity: 0;
        }
        .gate-bottom-frame-inner {
            position: absolute;
            width: 810px;
            height: 1440px;
            transform: scale(0.61728395);
            transform-origin: bottom left;
            bottom: 0;
            left: 0;
            pointer-events: none;
        }

        .gbf-3 {
            position: absolute; left: 0; top: 0; width: 596px; height: 487px;
            transform: matrix(0.317114, 0, 0, 0.317248, 25.60319, 1202.734781);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-11 {
            position: absolute; left: 0; top: 0; width: 368px; height: 323px;
            transform: matrix(0.505435, 0, 0, 0.50387, 69.225943, 1306.792595);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-7 {
            position: absolute; left: 0; top: 0; width: 341px; height: 327px;
            transform: matrix(0.184447, -0.243809, 0.243273, 0.184041, 140.185715, 1318.162046);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-10 {
            position: absolute; left: 0; top: 0; width: 230px; height: 240px;
            transform: matrix(0.446739, 0, 0, 0.446875, 120.192533, 1305.371235);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-8 {
            position: absolute; left: 0; top: 0; width: 513px; height: 506px;
            transform: matrix(0.442982, 0, 0, 0.443182, 222.980711, 1264.238774);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-9 {
            position: absolute; left: 0; top: 0; width: 344px; height: 262px;
            transform: matrix(0.490552, 0, 0, 0.489504, 328.15168, 1199.412524);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-10-inv {
            position: absolute; left: 0; top: 0; width: 230px; height: 240px;
            transform: matrix(0.557609, 0, 0, 0.559375, 412.575198, 1254.267519);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-11-inv {
            position: absolute; left: 0; top: 0; width: 368px; height: 322px;
            transform: matrix(0.531929, 0, 0, 0.531056, 392.436577, 1302.726673);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-13-inv {
            position: absolute; left: 0; top: 0; width: 684px; height: 822px;
            transform: matrix(0.452851, 0, 0, 0.452555, 576.28432, 1176.263355);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-12-inv {
            position: absolute; left: 0; top: 0; width: 346px; height: 355px;
            transform: matrix(0.492052, 0, 0, 0.492253, 542.862283, 1328.011161);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-17-inv {
            position: absolute; left: 0; top: 0; width: 315px; height: 361px;
            transform: matrix(0.383333, 0, 0, 0.382271, 706.493165, 1107.152812);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-15-inv {
            position: absolute; left: 0; top: 0; width: 557px; height: 512px;
            transform: matrix(0.342011, 0, 0, 0.341309, 635.887883, 1117.721595);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-14-inv {
            position: absolute; left: 0; top: 0; width: 188px; height: 210px;
            transform: matrix(0.726064, 0, 0, 0.725, 685.103455, 1205.170195);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-16-inv {
            position: absolute; left: 0; top: 0; width: 300px; height: 216px;
            transform: matrix(0.38, 0, 0, 0.378472, 542.862283, 1127.705289);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-1 {
            position: absolute; left: 0; top: 0; width: 327px; height: 341px;
            transform: matrix(0.499067, 0.215427, -0.216171, 0.50079, 14.366374, 1089.282483);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-2 {
            position: absolute; left: 0; top: 0; width: 338px; height: 661px;
            transform: matrix(0.328402, 0, 0, 0.327912, -15.186015, 1192.187445);
            transform-origin: top left; pointer-events: none;
        }
        .gbf-4 {
            position: absolute; left: 0; top: 0; width: 259px; height: 212px;
            transform: matrix(0.625483, 0, 0, 0.626179, -21.579941, 1322.107257);
            transform-origin: top left; pointer-events: none;
        }

        .flower-item {
            object-fit: contain;
            width: 100%;
            height: 100%;
        }

        /* ── Content Sections ────────────────────────────────────────────── */
        .content-section {
            padding: 50px 24px;
            position: relative;
            text-align: center;
        }

        /* ── Scroll Reveal Animations ────────────────────────────────────── */
        .reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }

        .section-label {
            font-family: var(--font-serif-upright);
            font-size: 0.82rem;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--color-gold-dark);
            margin-bottom: 8px;
        }

        .section-title {
            font-family: var(--font-serif);
            font-size: 1.95rem;
            color: #272421;
            margin-bottom: 24px;
            line-height: 1.2;
        }

        .section-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin: 20px auto 30px;
            max-width: 220px;
        }
        .divider-bar {
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--color-gold), transparent);
        }
        .divider-icon {
            font-size: 0.9rem;
            color: var(--color-gold);
        }

        /* ── Hero / Intro Section ────────────────────────────────────────── */
        .intro-section {
            padding: 30px 20px 40px;
            text-align: center;
            position: relative;
        }
        .intro-guest-box {
            margin-bottom: 18px;
        }
        .intro-guest-label {
            font-family: 'Cambo', serif;
            font-size: 15px;
            color: #636345;
            margin-bottom: 4px;
            line-height: 24px;
        }
        .intro-guest-name {
            font-family: 'Cambo', serif;
            font-size: 18px;
            font-weight: 700;
            color: #272421;
            line-height: 26px;
        }
        .intro-couple-names {
            font-family: 'Hatolie', serif;
            font-size: 28px;
            color: #cfaa64;
            line-height: 36px;
            margin-bottom: 6px;
        }
        .intro-date-text {
            font-family: 'Cambo', serif;
            font-size: 15px;
            letter-spacing: 0.05em;
            color: #636345;
            margin-bottom: 24px;
            line-height: 24px;
        }
        .intro-frame-wrap {
            position: relative;
            max-width: 380px;
            margin: 0 auto;
        }
        .intro-frame-img {
            width: 100%;
            height: auto;
            display: block;
        }
        .intro-frame-quote {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 78%;
            font-family: 'Cambo', serif;
            font-style: italic;
            font-size: 0.86rem;
            line-height: 1.6;
            color: #3b3631;
            text-align: center;
        }
        .intro-frame-source {
            margin-top: 10px;
            font-style: normal;
            font-weight: 600;
            color: var(--color-gold-dark);
            font-size: 0.82rem;
        }

        /* ── Couple Section ──────────────────────────────────────────────── */
        .couple-card {
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid var(--color-border);
            border-radius: 20px;
            padding: 34px 24px;
            margin-bottom: 26px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.04);
            position: relative;
        }

        .couple-frame-wrap {
            position: relative;
            width: 190px;
            height: 230px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .couple-photo {
            width: 140px;
            height: 180px;
            object-fit: cover;
            border-radius: 60px 60px 10px 10px;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }
        .couple-frame-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            background: url('/templates/sekar-aby/frame-couple.webp') center center / contain no-repeat;
        }

        .couple-callname {
            font-family: var(--font-script);
            font-size: 3.2rem;
            color: #231f1c;
            line-height: 1;
            margin-bottom: 6px;
        }

        .couple-fullname {
            font-family: var(--font-serif);
            font-size: 1.15rem;
            font-weight: 700;
            color: #2c2724;
            margin-bottom: 8px;
        }

        .couple-desc {
            font-size: 0.82rem;
            color: var(--color-dark-muted);
            line-height: 1.6;
            margin-bottom: 12px;
        }

        .couple-ig {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 20px;
            background: rgba(171, 142, 92, 0.12);
            color: var(--color-gold-dark);
            font-size: 0.76rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .couple-ig:hover {
            background: var(--color-gold);
            color: #fff;
        }

        .couple-ampersand {
            font-family: var(--font-serif);
            font-size: 2.8rem;
            color: var(--color-gold);
            margin: 10px 0 30px;
            font-style: italic;
        }

        /* ── Spacer before Love Story (Invitato Exact) ───────────────────── */
        .sekar-story-spacer {
            height: 128px;
            width: 100%;
            background-image: linear-gradient(rgba(255, 247, 237, 0.9) 0%, rgba(0, 0, 0, 0) 100%, rgba(0, 0, 0, 0) 90%, rgba(0, 0, 0, 0) 100%);
            background-color: transparent;
            pointer-events: none;
        }

        /* ── Love Story Timeline (Invitato Exact) ────────────────────────── */
        .sekar-story-section {
            position: relative;
            background: rgba(255, 247, 237, 0.9);
            padding: 64px 0px;
            overflow: hidden;
            text-align: start;
            box-sizing: border-box;
        }

        /* Floating Leaves */
        .story-leaf-left {
            position: absolute;
            top: 388px;
            left: -39px;
            width: 100px;
            height: 72px;
            z-index: 3;
            pointer-events: none;
            animation: 6s ease-in-out 2s infinite leafFloat;
        }
        .story-leaf-img-l {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: rotate(120deg);
            display: block;
        }

        .story-leaf-right {
            position: absolute;
            top: 115px;
            right: -27px;
            width: 120px;
            height: 87px;
            z-index: 3;
            pointer-events: none;
            animation: 6s ease-in-out 2s infinite leafFloat;
        }
        .story-leaf-img-r {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transform: rotate(10deg);
            display: block;
        }

        @keyframes leafFloat {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(2deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        /* Title */
        .story-title-wrap {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .story-title {
            font-family: 'Hatolie', serif;
            font-size: 22px;
            font-weight: 400;
            color: #cfaa64;
            line-height: 33px;
            letter-spacing: normal;
            text-transform: lowercase;
            text-align: center;
            margin: 16px 0px 0px;
            padding: 0px 24px;
        }

        /* Scrollable Timeline Area */
        .story-scroll-wrap {
            position: relative;
            z-index: 2;
            width: 100%;
        }
        .story-scroll-container {
            position: relative;
            margin-top: 36px;
            padding-top: 24px;
            max-height: 363px;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
            scroll-behavior: smooth;
        }
        .story-scroll-container::-webkit-scrollbar {
            display: none;
        }
        @media (min-width: 768px) {
            .story-scroll-container {
                max-height: 519px;
            }
        }

        /* Timeline Inner & Track */
        .story-timeline-inner {
            position: relative;
            padding: 0px 36px;
        }
        .story-timeline-track {
            position: relative;
            font-size: 80%;
            font-weight: 300;
            padding: 10px 0px;
            width: 95%;
            margin: 0px auto;
        }

        /* Sticky Flower Pin centered on line */
        .story-flower-sticky {
            position: sticky;
            top: 0px;
            height: 0px;
            z-index: 4;
            pointer-events: none;
        }
        .story-flower-img {
            position: absolute;
            top: 0px;
            left: 8px;
            width: 50px;
            height: 41px;
            max-width: 50px;
            transform: translate(-50%, 11px);
            display: block;
        }

        /* Continuous Vertical Gold Line */
        .story-vertical-line {
            position: absolute;
            top: 20px;
            height: calc(100% - 60px);
            width: 2px;
            background-color: #cfaa64;
            left: 8px;
            z-index: 1;
        }

        /* Story Items */
        .story-timeline-item {
            position: relative;
            margin: 10px 0px 24px;
            padding-left: 45px;
            text-align: left;
            box-sizing: border-box;
        }
        .story-timeline-item:last-child {
            margin-bottom: 12px;
        }

        /* Gold Dot */
        .story-dot {
            position: absolute;
            top: 0px;
            left: 0px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background-color: #cfaa64;
            z-index: 2;
        }
        /* Hide dot for first item because flower pin is placed there */
        .story-timeline-item:first-child .story-dot {
            display: none;
        }

        /* Heading & Body */
        .story-heading {
            font-family: 'Cambo', serif;
            font-size: 16px;
            font-weight: 400;
            color: #636345;
            line-height: 24px;
            padding: 0px;
            margin: 0px;
            text-align: left;
        }
        .story-body {
            width: 98%;
            background-color: transparent;
            box-shadow: none;
            margin: 12px 0px 0px;
            line-height: 1.6;
            padding: 0px;
            font-family: 'Cambo', serif;
            font-size: 15px;
            font-weight: 300;
            color: #8e8f51;
            text-align: left;
        }


        /* ── Countdown & Save The Date ──────────────────────────────────── */
        .countdown-wrap {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: 24px auto 30px;
            max-width: 360px;
        }
        .cd-box {
            flex: 1;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--color-border);
            border-radius: 12px;
            padding: 14px 6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }
        .cd-num {
            font-family: var(--font-serif);
            font-size: 1.8rem;
            font-weight: 700;
            color: #272421;
            line-height: 1;
            margin-bottom: 4px;
        }
        .cd-lbl {
            font-size: 0.68rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--color-dark-muted);
        }

        .cal-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 24px;
            background: #272421;
            color: #fff;
            border-radius: 25px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .cal-btn:hover {
            background: var(--color-gold-dark);
        }

        /* ── Event Cards ─────────────────────────────────────────────────── */
        .event-card {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--color-border);
            border-radius: 20px;
            padding: 32px 22px;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.04);
            position: relative;
            overflow: hidden;
        }
        .event-icon-badge {
            width: 60px;
            height: 60px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .event-icon-badge img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .event-title {
            font-family: var(--font-serif);
            font-size: 1.6rem;
            font-weight: 700;
            color: #272421;
            margin-bottom: 8px;
        }
        .event-detail-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.88rem;
            color: var(--color-dark);
            margin-bottom: 8px;
        }
        .event-venue {
            font-family: var(--font-serif);
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--color-gold-dark);
            margin: 12px 0 4px;
        }
        .event-address {
            font-size: 0.8rem;
            color: var(--color-dark-muted);
            max-width: 320px;
            margin: 0 auto 18px;
            line-height: 1.5;
        }
        .maps-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 22px;
            border-radius: 25px;
            background: var(--color-gold);
            color: #fff;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            transition: all 0.2s ease;
        }
        .maps-btn:hover {
            background: var(--color-gold-dark);
        }

        /* ── Gallery Grid ────────────────────────────────────────────────── */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 16px;
        }
        .gallery-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            aspect-ratio: 3/4;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            cursor: pointer;
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .gallery-item:hover img {
            transform: scale(1.05);
        }

        /* ── Wedding Gift ────────────────────────────────────────────────── */
        .gift-tabs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 22px;
        }
        .gift-tab-btn {
            padding: 8px 20px;
            border-radius: 20px;
            border: 1px solid var(--color-border);
            background: rgba(255,255,255,0.7);
            color: var(--color-dark-muted);
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .gift-tab-btn.active {
            background: var(--color-gold);
            color: #fff;
            border-color: var(--color-gold);
        }
        .gift-card {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--color-border);
            border-radius: 16px;
            padding: 24px 20px;
            margin-bottom: 16px;
            text-align: center;
        }
        .gift-bank-title {
            font-family: var(--font-serif);
            font-size: 1.2rem;
            font-weight: 700;
            color: #272421;
            margin-bottom: 6px;
        }
        .gift-number {
            font-family: var(--font-serif);
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--color-gold-dark);
            letter-spacing: 0.08em;
            margin: 8px 0;
        }
        .gift-holder {
            font-size: 0.8rem;
            color: var(--color-dark-muted);
            margin-bottom: 14px;
        }
        .copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 18px;
            border-radius: 20px;
            background: rgba(171, 142, 92, 0.12);
            border: 1px solid rgba(171, 142, 92, 0.35);
            color: var(--color-gold-dark);
            font-size: 0.74rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .copy-btn:hover {
            background: var(--color-gold);
            color: #fff;
        }

        /* ── RSVP & Wishes ───────────────────────────────────────────────── */
        .rsvp-form-card {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--color-border);
            border-radius: 18px;
            padding: 28px 22px;
            margin-bottom: 30px;
            text-align: left;
        }
        .form-group {
            margin-bottom: 16px;
        }
        .form-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #272421;
            margin-bottom: 6px;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid rgba(171, 142, 92, 0.35);
            background: #fff;
            font-family: inherit;
            font-size: 0.84rem;
            color: #272421;
            outline: none;
            transition: border-color 0.2s;
        }
        .form-input:focus, .form-textarea:focus {
            border-color: var(--color-gold);
        }
        .form-submit-btn {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            background: var(--color-gold);
            color: #fff;
            border: none;
            font-family: var(--font-sans);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }
        .form-submit-btn:hover {
            background: var(--color-gold-dark);
        }

        .wishes-list {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .wish-item {
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid var(--color-border);
            border-radius: 12px;
            padding: 16px;
            text-align: left;
        }
        .wish-sender {
            font-family: var(--font-serif);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--color-gold-dark);
            margin-bottom: 4px;
        }
        .wish-msg {
            font-size: 0.82rem;
            color: #383430;
            line-height: 1.5;
        }

        /* ── E-Ticket / QR Code ─────────────────────────────────────────── */
        .ticket-card {
            background: #fff;
            border: 1px solid var(--color-border);
            border-radius: 18px;
            padding: 28px 20px;
            max-width: 340px;
            margin: 0 auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            position: relative;
        }
        .ticket-qr {
            width: 160px;
            height: 160px;
            margin: 16px auto;
            padding: 10px;
            background: #fdfcf9;
            border: 1px solid rgba(171, 142, 92, 0.25);
            border-radius: 12px;
        }
        .ticket-qr img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* ── Footer ──────────────────────────────────────────────────────── */
        .sekar-footer {
            background: #1c1917;
            color: #d6d3d1;
            padding: 50px 24px;
            text-align: center;
        }
        .footer-title {
            font-family: var(--font-serif);
            font-size: 1.4rem;
            color: var(--color-gold-light);
            margin-bottom: 6px;
        }
        .footer-music-credit {
            font-size: 0.72rem;
            color: #a8a29e;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .footer-brand {
            font-size: 0.68rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.4);
        }

        /* ── Floating Music Widget ───────────────────────────────────────── */
        .music-widget {
            position: fixed;
            bottom: 24px;
            right: 20px;
            z-index: 90;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(39, 36, 33, 0.9);
            border: 2px solid var(--color-gold);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-gold-light);
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(0,0,0,0.3);
            transition: transform 0.3s ease, opacity 0.4s ease;
            opacity: 0;
            pointer-events: none;
        }
        .music-widget.visible {
            opacity: 1;
            pointer-events: auto;
        }
        @media (min-width: 992px) {
            .music-widget {
                right: calc((100vw - 500px) / 2 + 20px);
            }
        }
        .music-widget.playing svg {
            animation: spinSlow 4s linear infinite;
        }
    </style>
</head>
<body>

@php
    $groom = $couple->where('gender', 'male')->first();
    $bride = $couple->where('gender', 'female')->first();
    $firstEvent = $events->first();
    $secondEvent = $events->count() > 1 ? $events->skip(1)->first() : null;
@endphp

<div class="sekar-layout">

    {{-- ── DESKTOP LEFT SIDE HERO ─────────────────────────────────────── --}}
    <div class="sekar-desktop-left">
        <div class="sekar-desktop-overlay"></div>
        <div class="sekar-desktop-content">
            <div class="sekar-desktop-label">THE WEDDING OF</div>
            <h1 class="sekar-desktop-title">
                {{ $bride?->call_name ?? 'Sekar' }} &amp; {{ $groom?->call_name ?? 'Aby' }}
            </h1>
            <div class="sekar-desktop-quote">
                "{{ $invitation->quote_content ?? 'Di antara tanda-tanda (kebesaran)-Nya ialah bahwa Dia menciptakan pasangan-pasangan untukmu dari (jenis) dirimu sendiri agar kamu merasa tenteram kepadanya. Dia menjadikan di antaramu rasa cinta dan kasih sayang. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda (kebesaran Allah) bagi kaum yang berpikir.' }}"
            </div>
            <div class="sekar-desktop-source">
                {{ $invitation->quote_title ?? '(Q.S. Ar-Rum: 21)' }}
            </div>
        </div>
        <div class="sekar-desktop-controls">
            <div class="sekar-ctrl-btn" onclick="toggleAudio()" title="Musik">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>
            </div>
        </div>
    </div>

    {{-- ── RIGHT SIDE INVITATION CONTAINER ────────────────────────────── --}}
    <div class="sekar-main-container" id="mainContainer">

        {{-- ── SCENIC MOTION VIDEO BANNER (Invitato Exact) ────────────── --}}
        <div class="sekar-motion-container" id="sekarMotionBanner">
            {{-- Soft Top Gradient Overlay --}}
            <div class="sekar-motion-overlay"></div>

            <video id="motionVideo"
                   poster="/templates/sekar-aby/thumbnail-motion.webp"
                   autoplay
                   playsinline
                   muted
                   preload="auto"
                   class="sekar-motion-video">
                <source src="/templates/sekar-aby/motion.mp4" type="video/mp4">
                <img src="/templates/sekar-aby/thumbnail-motion.webp" alt="Wedding Motion Landscape" class="sekar-motion-fallback">
            </video>

            {{-- Top Floral Canopy Arch (over video only, scrolls away with video) --}}
            <div class="sekar-detail-canopy">
                <div class="gate-top-frame-inner">
                    <div class="gtf-h3-l"><img src="/templates/sekar-aby/header-3.webp" class="animation__flower flower-item" alt="Flower"></div>
                    <div class="gtf-h3-r"><img src="/templates/sekar-aby/header-3.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
                    <div class="gtf-h2-l"><img src="/templates/sekar-aby/header-2.webp" class="animation__flower flower-item" alt="Flower"></div>
                    <div class="gtf-h2-r"><img src="/templates/sekar-aby/header-2.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
                    <div class="gtf-h1-l"><img src="/templates/sekar-aby/header-1.webp" class="animation__flower flower-item" alt="Flower"></div>
                    <div class="gtf-h1-r"><img src="/templates/sekar-aby/header-1.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
                    <div class="gtf-h4-l"><img src="/templates/sekar-aby/header-4.webp" class="animation__flower flower-item" alt="Flower"></div>
                    <div class="gtf-h4-r"><img src="/templates/sekar-aby/header-4.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
                </div>
            </div>

            {{-- Floating Scroll / Skip Hint --}}
            <div class="sekar-motion-scroll-indicator" onclick="scrollToIntro()" title="Lanjut ke Undangan">
                <span class="sekar-motion-scroll-text">Buka Konten</span>
                <svg class="sekar-motion-scroll-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 13l5 5 5-5M7 6l5 5 5-5"/></svg>
            </div>
        </div>

        {{-- ── SECTION 1: HEADER & QUOTE ───────────────────────────────── --}}
        <section class="intro-section reveal" id="introSection">
            <div class="intro-guest-box">
                <p class="intro-guest-label">Kepada Bapak/Ibu/Saudara/i,</p>
                <p class="intro-guest-name">{{ $guest?->name ?? 'Tamu Undangan' }}</p>
            </div>

            <div class="intro-couple-names">
                {{ $bride?->call_name ?? 'Sekar' }} &amp; {{ $groom?->call_name ?? 'Aby' }}
            </div>
            <div class="intro-date-text">
                {{ \Carbon\Carbon::parse($firstEvent?->event_date ?? '2026-12-20')->translatedFormat('l, d F Y') }}
            </div>

            <div class="intro-frame-wrap">
                <img src="/templates/sekar-aby/frame-welcome.webp" class="intro-frame-img" alt="Frame Welcome">
                <div class="intro-frame-quote">
                    <p>"{{ $invitation->quote_content ?? 'Di antara tanda-tanda (kebesaran)-Nya ialah bahwa Dia menciptakan pasangan-pasangan untukmu dari (jenis) dirimu sendiri agar kamu merasa tenteram kepadanya. Dia menjadikan di antaramu rasa cinta dan kasih sayang. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda (kebesaran Allah) bagi kaum yang berpikir.' }}"</p>
                    <p class="intro-frame-source">{{ $invitation->quote_title ?? '(Q.S. Ar-Rum: 21)' }}</p>
                </div>
            </div>
        </section>

        {{-- ── SECTION 2: THE COUPLE ────────────────────────────────────── --}}
        <section class="content-section">
            <div class="section-label">Mempelai</div>
            <h2 class="section-title">Kedua Pengantin</h2>
            <div class="section-divider">
                <div class="divider-bar"></div>
                <div class="divider-icon">✦</div>
                <div class="divider-bar"></div>
            </div>

            {{-- Bride --}}
            <div class="couple-card">
                <div class="couple-frame-wrap">
                    <img src="{{ $bride && $bride->photo_url ? Storage::url($bride->photo_url) : '/templates/sekar-aby/bride.jpg' }}"
                         class="couple-photo" alt="{{ $bride?->call_name ?? 'Sekar' }}">
                    <div class="couple-frame-svg"></div>
                </div>
                <div class="couple-callname">{{ $bride?->call_name ?? 'Sekar' }}</div>
                <div class="couple-fullname">{{ $bride?->full_name ?? 'Sekar Ayu Ningrum, S.Ds.' }}</div>
                <div class="couple-desc">
                    {{ $bride?->order_text ?? 'Putri Kedua dari' }}<br>
                    <strong>Bapak {{ $bride?->father_name ?? 'Hartono Kusuma' }}</strong> &<br>
                    <strong>Ibu {{ $bride?->mother_name ?? 'Endang Lestari' }}</strong>
                </div>
                @if($bride?->instagram)
                <a href="https://instagram.com/{{ $bride->instagram }}" target="_blank" class="couple-ig">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    {{ '@' . $bride->instagram }}
                </a>
                @endif
            </div>

            <div class="couple-ampersand">&</div>

            {{-- Groom --}}
            <div class="couple-card">
                <div class="couple-frame-wrap">
                    <img src="{{ $groom && $groom->photo_url ? Storage::url($groom->photo_url) : '/templates/sekar-aby/groom.jpg' }}"
                         class="couple-photo" alt="{{ $groom?->call_name ?? 'Aby' }}">
                    <div class="couple-frame-svg"></div>
                </div>
                <div class="couple-callname">{{ $groom?->call_name ?? 'Aby' }}</div>
                <div class="couple-fullname">{{ $groom?->full_name ?? 'Abyan Pradipta, S.Kom.' }}</div>
                <div class="couple-desc">
                    {{ $groom?->order_text ?? 'Putra Pertama dari' }}<br>
                    <strong>Bapak {{ $groom?->father_name ?? 'Bambang Sudarmono' }}</strong> &<br>
                    <strong>Ibu {{ $groom?->mother_name ?? 'Sri Wahyuni' }}</strong>
                </div>
                @if($groom?->instagram)
                <a href="https://instagram.com/{{ $groom->instagram }}" target="_blank" class="couple-ig">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    {{ '@' . $groom->instagram }}
                </a>
                @endif
            </div>
        </section>

        {{-- ── SECTION 3: OUR LOVE STORY (Invitato Exact) ────────────────── --}}
        {{-- Spacer before Love Story (Invitato Exact) --}}
        <div class="sekar-story-spacer"></div>

        {{-- ── SECTION 3: OUR LOVE STORY (Invitato Exact) ────────────────── --}}
        <section class="sekar-story-section reveal" id="loveStorySection">
            {{-- Left Floating Leaf --}}
            <div class="story-leaf-left">
                <img src="/templates/sekar-aby/header-7.webp" class="story-leaf-img-l" alt="Decor Leaf">
            </div>

            {{-- Right Floating Leaf --}}
            <div class="story-leaf-right">
                <img src="/templates/sekar-aby/header-7.webp" class="story-leaf-img-r" alt="Decor Leaf">
            </div>

            {{-- Title: Our Love Story (Hatolie font, lowercase stylized) --}}
            <div class="story-title-wrap">
                <p class="story-title">Our Love Story</p>
            </div>

            {{-- Timeline Area with inner scroll container --}}
            <div class="story-scroll-wrap">
                <div class="story-scroll-container">
                    <div class="story-timeline-inner">
                        <div class="story-timeline-track">
                            {{-- Sticky Flower Pin at Top of Line --}}
                            <div class="story-flower-sticky">
                                <img src="/templates/sekar-aby/footer-4.webp" class="story-flower-img" alt="Flower Pin">
                            </div>

                            {{-- Continuous Vertical Gold Line --}}
                            <div class="story-vertical-line"></div>

                            {{-- Timeline Items --}}
                            @if($stories->isNotEmpty())
                                @foreach($stories as $story)
                                <div class="story-timeline-item">
                                    <div class="story-dot"></div>
                                    <div class="story-item-content">
                                        <div class="story-heading">
                                            {{ $story->year_date ? $story->year_date . ' - ' : '' }}{{ $story->title }}
                                        </div>
                                        <div class="story-body">
                                            <span>{{ $story->story }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="story-timeline-item">
                                    <div class="story-dot"></div>
                                    <div class="story-item-content">
                                        <div class="story-heading">2022 - First Met</div>
                                        <div class="story-body">
                                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="story-timeline-item">
                                    <div class="story-dot"></div>
                                    <div class="story-item-content">
                                        <div class="story-heading">2022 - First Date</div>
                                        <div class="story-body">
                                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="story-timeline-item">
                                    <div class="story-dot"></div>
                                    <div class="story-item-content">
                                        <div class="story-heading">2025 - Engagement</div>
                                        <div class="story-body">
                                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="story-timeline-item">
                                    <div class="story-dot"></div>
                                    <div class="story-item-content">
                                        <div class="story-heading">2026 - Wedding</div>
                                        <div class="story-body">
                                            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ── SECTION 4: SAVE THE DATE & COUNTDOWN ─────────────────────── --}}
        <section class="content-section">
            <div style="width:80px;height:80px;margin:0 auto 12px;">
                <img src="/templates/sekar-aby/chandelier.webp" alt="Chandelier" style="width:100%;height:100%;object-fit:contain;">
            </div>
            <div class="section-label">Menghitung Hari</div>
            <h2 class="section-title">Save The Date</h2>

            <div class="countdown-wrap" id="countdown">
                <div class="cd-box"><div class="cd-num" id="cdDays">00</div><div class="cd-lbl">Hari</div></div>
                <div class="cd-box"><div class="cd-num" id="cdHours">00</div><div class="cd-lbl">Jam</div></div>
                <div class="cd-box"><div class="cd-num" id="cdMins">00</div><div class="cd-lbl">Menit</div></div>
                <div class="cd-box"><div class="cd-num" id="cdSecs">00</div><div class="cd-lbl">Detik</div></div>
            </div>

            <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text={{ urlencode($invitation->title ?? 'The Wedding of Sekar & Aby') }}"
               target="_blank" class="cal-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                Ingatkan Acara
            </a>
        </section>

        {{-- ── SECTION 5: WAKTU & TEMPAT ACARA ───────────────────────────── --}}
        <section class="content-section" style="background:rgba(255,255,255,0.45);">
            <div class="section-label">Waktu & Tempat</div>
            <h2 class="section-title">Rangkaian Acara</h2>
            <div class="section-divider">
                <div class="divider-bar"></div>
                <div class="divider-icon">✦</div>
                <div class="divider-bar"></div>
            </div>

            @if($events->isNotEmpty())
                @foreach($events as $event)
                <div class="event-card">
                    <div class="event-icon-badge">
                        <img src="{{ $loop->first ? '/templates/sekar-aby/icon-akad.webp' : '/templates/sekar-aby/icon-panggih.webp' }}" alt="Icon">
                    </div>
                    <div class="event-title">{{ $event->title }}</div>
                    <div class="event-detail-row">
                        <span>🗓</span>
                        <span>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div class="event-detail-row">
                        <span>🕐</span>
                        <span>{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} - {{ $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H:i') : 'Selesai' }} {{ $event->timezone ?? 'WIB' }}</span>
                    </div>
                    <div class="event-venue">{{ $event->location_name }}</div>
                    <div class="event-address">{{ $event->location_address }}</div>
                    @if($event->google_maps_url)
                    <a href="{{ $event->google_maps_url }}" target="_blank" class="maps-btn">
                        🗺 Buka Google Maps
                    </a>
                    @endif
                </div>
                @endforeach
            @else
                <div class="event-card">
                    <div class="event-icon-badge"><img src="/templates/sekar-aby/icon-akad.webp" alt="Akad"></div>
                    <div class="event-title">Akad Nikah</div>
                    <div class="event-detail-row"><span>🗓</span><span>Minggu, 20 Desember 2026</span></div>
                    <div class="event-detail-row"><span>🕐</span><span>08.00 - 10.00 WIB</span></div>
                    <div class="event-venue">Masjid Agung Jawa Tengah</div>
                    <div class="event-address">Jl. Gajah Raya, Sambirejo, Kec. Gayamsari, Kota Semarang</div>
                    <a href="https://maps.google.com" target="_blank" class="maps-btn">🗺 Buka Google Maps</a>
                </div>
                <div class="event-card">
                    <div class="event-icon-badge"><img src="/templates/sekar-aby/icon-panggih.webp" alt="Resepsi"></div>
                    <div class="event-title">Resepsi Pernikahan</div>
                    <div class="event-detail-row"><span>🗓</span><span>Minggu, 20 Desember 2026</span></div>
                    <div class="event-detail-row"><span>🕐</span><span>11.00 - 14.00 WIB</span></div>
                    <div class="event-venue">Grand Ballroom Hotel Ciputra Semarang</div>
                    <div class="event-address">Simpang Lima, Jl. KH Ahmad Dahlan No.2, Semarang</div>
                    <a href="https://maps.google.com" target="_blank" class="maps-btn">🗺 Buka Google Maps</a>
                </div>
            @endif
        </section>

        {{-- ── SECTION 6: GALERI FOTO ───────────────────────────────────── --}}
        <section class="content-section">
            <div class="section-label">Dokumentasi</div>
            <h2 class="section-title">Galeri Momen</h2>
            <div class="section-divider">
                <div class="divider-bar"></div>
                <div class="divider-icon">♡</div>
                <div class="divider-bar"></div>
            </div>

            <div class="gallery-grid">
                @if($galleries->where('media_type', 'image')->isNotEmpty())
                    @foreach($galleries->where('media_type', 'image') as $img)
                    <div class="gallery-item" onclick="openPhotoModal('{{ Storage::url($img->media_url) }}')">
                        <img src="{{ Storage::url($img->media_url) }}" alt="Galeri">
                    </div>
                    @endforeach
                @else
                    <div class="gallery-item" onclick="openPhotoModal('/templates/sekar-aby/gallery-2.jpg')">
                        <img src="/templates/sekar-aby/gallery-2.jpg" alt="Gallery 1">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/sekar-aby/gallery-3.jpg')">
                        <img src="/templates/sekar-aby/gallery-3.jpg" alt="Gallery 2">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/sekar-aby/gallery-4.jpg')">
                        <img src="/templates/sekar-aby/gallery-4.jpg" alt="Gallery 3">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/sekar-aby/gallery-5.jpg')">
                        <img src="/templates/sekar-aby/gallery-5.jpg" alt="Gallery 4">
                    </div>
                @endif
            </div>
        </section>

        {{-- ── SECTION 7: WEDDING GIFT ──────────────────────────────────── --}}
        <section class="content-section" style="background:rgba(255,255,255,0.4);">
            <div class="section-label">Tanda Kasih</div>
            <h2 class="section-title">Wedding Gift</h2>
            <p style="font-size:0.82rem;color:var(--color-dark-muted);max-width:360px;margin:0 auto 20px;">
                Doa restu Anda merupakan karunia terindah bagi kami. Bagi keluarga & sahabat yang ingin memberikan tanda kasih, dapat mengirimkan melalui:
            </p>

            <div class="gift-tabs">
                <button type="button" class="gift-tab-btn active" id="tabBankBtn" onclick="switchGiftTab('bank')">Bank Transfer</button>
                <button type="button" class="gift-tab-btn" id="tabPhysicalBtn" onclick="switchGiftTab('physical')">Kirim Kado Fisik</button>
            </div>

            {{-- Bank Transfer Content --}}
            <div id="giftBankContent">
                @if($gifts->where('gift_type', 'bank')->isNotEmpty())
                    @foreach($gifts->where('gift_type', 'bank') as $g)
                    <div class="gift-card">
                        <div class="gift-bank-title">{{ $g->provider_name }}</div>
                        <div class="gift-number">{{ $g->account_number }}</div>
                        <div class="gift-holder">a.n. {{ $g->account_holder }}</div>
                        <button type="button" class="copy-btn" onclick="copyText('{{ $g->account_number }}', this)">
                            📋 Salin Nomor Rekening
                        </button>
                    </div>
                    @endforeach
                @else
                    <div class="gift-card">
                        <div class="gift-bank-title">Bank BCA</div>
                        <div class="gift-number">1234567890</div>
                        <div class="gift-holder">a.n. Abyan Pradipta</div>
                        <button type="button" class="copy-btn" onclick="copyText('1234567890', this)">📋 Salin Nomor Rekening</button>
                    </div>
                    <div class="gift-card">
                        <div class="gift-bank-title">Bank Mandiri</div>
                        <div class="gift-number">9876543210123</div>
                        <div class="gift-holder">a.n. Sekar Ayu Ningrum</div>
                        <button type="button" class="copy-btn" onclick="copyText('9876543210123', this)">📋 Salin Nomor Rekening</button>
                    </div>
                @endif
            </div>

            {{-- Physical Gift Content --}}
            <div id="giftPhysicalContent" style="display:none;">
                <div class="gift-card">
                    <div class="gift-bank-title">Alamat Pengiriman Kado</div>
                    <p style="font-size:0.84rem;color:#333;margin:10px 0;line-height:1.6;">
                        <strong>Penerima:</strong> Sekar & Aby<br>
                        <strong>Alamat:</strong> Jl. Gajah Raya No. 18, Gayamsari, Semarang, Jawa Tengah 50161
                    </p>
                    <button type="button" class="copy-btn" onclick="copyText('Jl. Gajah Raya No. 18, Gayamsari, Semarang, Jawa Tengah 50161', this)">
                        📋 Salin Alamat Pengiriman
                    </button>
                </div>
            </div>
        </section>

        {{-- ── SECTION 8: RSVP & WISHES ─────────────────────────────────── --}}
        <section class="content-section">
            <div class="section-label">Konfirmasi Kehadiran</div>
            <h2 class="section-title">RSVP & Ucapan Doa</h2>
            <div class="section-divider">
                <div class="divider-bar"></div>
                <div class="divider-icon">✦</div>
                <div class="divider-bar"></div>
            </div>

            {{-- RSVP Form --}}
            <div class="rsvp-form-card">
                <div class="form-group">
                    <label class="form-label">Nama Anda</label>
                    <input type="text" class="form-input" id="rsvpName" value="{{ $guest?->name ?? '' }}" placeholder="Nama Lengkap">
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Kehadiran</label>
                    <select class="form-select" id="rsvpAttendance">
                        <option value="attending">✓ Saya Akan Hadir</option>
                        <option value="not_attending">✗ Mohon Maaf, Tidak Bisa Hadir</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Tamu</label>
                    <input type="number" class="form-input" id="rsvpGuests" min="1" max="{{ $guest?->max_seats ?? 5 }}" value="1">
                </div>
                <div class="form-group">
                    <label class="form-label">Ucapan & Doa Restu</label>
                    <textarea class="form-textarea" id="wishMsg" rows="3" placeholder="Tuliskan doa restu untuk kedua mempelai..."></textarea>
                </div>
                <button type="button" class="form-submit-btn" onclick="sendRsvpAndWish()">
                    Kirim Konfirmasi & Ucapan
                </button>
                <div id="rsvpFeedback" style="display:none;margin-top:14px;font-size:0.8rem;text-align:center;color:var(--color-gold-dark);"></div>
            </div>

            {{-- Wishes Wall --}}
            <div class="wishes-list" id="wishesList">
                @if($wishes->isNotEmpty())
                    @foreach($wishes as $w)
                    <div class="wish-item">
                        <div class="wish-sender">{{ $w->sender_name }}</div>
                        <div class="wish-msg">{{ $w->message }}</div>
                    </div>
                    @endforeach
                @else
                    <div class="wish-item">
                        <div class="wish-sender">Dimas & Keluarga</div>
                        <div class="wish-msg">Barakallahu lakuma wa baraka alaikuma wa jama'a bainakuma fii khoir. Selamat berbahagia Sekar & Aby!</div>
                    </div>
                    <div class="wish-item">
                        <div class="wish-sender">Sarah Amalia</div>
                        <div class="wish-msg">MasyaAllah, lancar sampai hari H ya Sekar & Mas Aby! Semoga menjadi keluarga yang sakinah mawaddah warahmah. 🤍</div>
                    </div>
                @endif
            </div>
        </section>

        {{-- ── SECTION 9: ACCESS CARD / E-TICKET ─────────────────────────── --}}
        <section class="content-section" style="background:rgba(255,255,255,0.45);">
            <div class="section-label">Kartu Undangan</div>
            <h2 class="section-title">Kartu Akses Masuk</h2>

            <div class="ticket-card">
                <div style="font-family:var(--font-serif);font-size:1.15rem;font-weight:700;color:#272421;">
                    {{ $groom?->call_name ?? 'Sekar' }} & {{ $bride?->call_name ?? 'Aby' }}
                </div>
                <div style="font-size:0.75rem;color:var(--color-dark-muted);margin:4px 0 14px;">
                    {{ $firstEvent?->location_name ?? 'Grand Ballroom Hotel Ciputra' }}
                </div>

                <div class="ticket-qr">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($guest?->code ?? 'DUMMY-P0001') }}"
                         alt="QR Code Tamu">
                </div>

                <div style="font-size:0.76rem;color:var(--color-dark-muted);">Tamu Terhormat:</div>
                <div style="font-family:var(--font-serif);font-size:1.1rem;font-weight:700;color:var(--color-gold-dark);margin-bottom:6px;">
                    {{ $guest?->name ?? 'Bpk. Budi Santoso & Rekan' }}
                </div>
                <div style="font-size:0.72rem;color:#78716c;letter-spacing:0.1em;">
                    KODE: {{ $guest?->code ?? 'DUMMY-P0001' }}
                </div>
            </div>
        </section>

        {{-- ── FOOTER ──────────────────────────────────────────────────── --}}
        <footer class="sekar-footer">
            <div class="footer-title">Terima Kasih</div>
            <p style="font-size:0.85rem;color:#a8a29e;margin-bottom:12px;">
                Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
            </p>
            <div class="footer-music-credit">
                Song by: Lelo Ledung — KHP Kridhamardawa Karaton Ngayogyakarta Hadiningrat
            </div>
            <div class="footer-brand">
                © {{ date('Y') }} Berkah Bahagia. All Rights Reserved.
            </div>
        </footer>

    </div>{{-- /sekar-main-container --}}

</div>{{-- /sekar-layout --}}

{{-- ── GATE COVER: di luar layout, fixed ke viewport (Invitato Exact) ── --}}
<div class="sekar-gate" id="openingGate">
    {{-- 1. Flying Birds --}}
    <div class="gate-birds-wrap">
        <div class="gbird" style="top: 10%; animation-duration: 13s; animation-delay: 0.8s;">
            <img src="/templates/sekar-aby/bird-cover-1.webp" class="animation__bird-bob" style="width: min(6vw, 30px); animation-duration: 0.7s; animation-delay: 0s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 17%; animation-duration: 13s; animation-delay: 2.2s;">
            <img src="/templates/sekar-aby/bird-cover-3.webp" class="animation__bird-bob" style="width: min(7vw, 34px); animation-duration: 0.65s; animation-delay: -0.4s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 24%; animation-duration: 13s; animation-delay: 4.5s;">
            <img src="/templates/sekar-aby/bird-cover-2.webp" class="animation__bird-bob" style="width: min(8vw, 40px); animation-duration: 0.8s; animation-delay: -0.2s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 6%; animation-duration: 13s; animation-delay: 6.5s;">
            <img src="/templates/sekar-aby/bird-cover-1.webp" class="animation__bird-bob" style="width: min(5.5vw, 28px); animation-duration: 0.6s; animation-delay: -0.3s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 32%; animation-duration: 13s; animation-delay: 8.5s;">
            <img src="/templates/sekar-aby/bird-cover-4.webp" class="animation__bird-bob" style="width: min(5.2vw, 26px); animation-duration: 0.85s; animation-delay: -0.1s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 40%; animation-duration: 13s; animation-delay: 10.5s;">
            <img src="/templates/sekar-aby/bird-cover-2.webp" class="animation__bird-bob" style="width: min(6vw, 30px); animation-duration: 0.75s; animation-delay: -0.15s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 46%; animation-duration: 13s; animation-delay: 12s;">
            <img src="/templates/sekar-aby/bird-cover-3.webp" class="animation__bird-bob" style="width: min(5vw, 25px); animation-duration: 0.7s; animation-delay: -0.35s;" alt="Bird">
        </div>
    </div>

    {{-- 2. Top Soft Gradient Overlay --}}
    <div class="gate-gradient-top"></div>

    {{-- 3. Top Floral Frame (header-3, header-2, header-1, header-4) --}}
    <div class="gate-top-frame">
        <div class="gate-top-frame-inner">
            <div class="gtf-h3-l"><img src="/templates/sekar-aby/header-3.webp" class="animation__flower flower-item" alt="Flower"></div>
            <div class="gtf-h3-r"><img src="/templates/sekar-aby/header-3.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
            <div class="gtf-h2-l"><img src="/templates/sekar-aby/header-2.webp" class="animation__flower flower-item" alt="Flower"></div>
            <div class="gtf-h2-r"><img src="/templates/sekar-aby/header-2.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
            <div class="gtf-h1-l"><img src="/templates/sekar-aby/header-1.webp" class="animation__flower flower-item" alt="Flower"></div>
            <div class="gtf-h1-r"><img src="/templates/sekar-aby/header-1.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
            <div class="gtf-h4-l"><img src="/templates/sekar-aby/header-4.webp" class="animation__flower flower-item" alt="Flower"></div>
            <div class="gtf-h4-r"><img src="/templates/sekar-aby/header-4.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
        </div>
    </div>

    {{-- 4. Castle / Landscape Illustration --}}
    <img src="/templates/sekar-aby/bg-header-1.webp" class="gate-castle-img" alt="Wedding Castle">

    {{-- 5. Mid-level Florals & Janur Ornaments --}}
    <div class="gate-mid-flower-l">
        <img src="/templates/sekar-aby/header-6.webp" class="animation__flower flower-item" alt="Flower Left">
    </div>
    <div class="gate-mid-flower-r">
        <img src="/templates/sekar-aby/header-6.webp" class="animation__flower-flipped flower-item" alt="Flower Right">
    </div>
    <div class="gate-mid-leaf-l">
        <img src="/templates/sekar-aby/header-7.webp" class="animation__flower-cover-left flower-item" alt="Leaf Left">
    </div>
    <div class="gate-mid-leaf-r">
        <img src="/templates/sekar-aby/header-7.webp" class="animation__flower-cover-right flower-item" alt="Leaf Right">
    </div>
    <div class="gate-mid-janur-l">
        <img src="/templates/sekar-aby/asset-janur-left.webp" class="animation__flower flower-item" alt="Janur Left">
    </div>
    <div class="gate-mid-janur-r">
        <img src="/templates/sekar-aby/asset-janur-right.webp" class="animation__flower-invert flower-item" alt="Janur Right">
    </div>

    {{-- 6. Gate Titles & Buka Undangan Button --}}
    <div class="gate-titles-wrap">
        <p class="gate-title-sublabel">THE WEDDING OF</p>
        <p class="gate-title-names">{{ $bride?->call_name ?? 'Sekar' }} &amp; {{ $groom?->call_name ?? 'Aby' }}</p>
    </div>

    <div class="gate-btn-container">
        <button type="button" class="gate-open-pill-btn" id="gateOpenBtn" onclick="openInvitation()">
            <span class="gate-btn-text">Buka Undangan</span>
            <span class="gate-btn-spinner" style="display: none;"></span>
        </button>
    </div>

    {{-- 7. Bottom Floral Garden (all 17 footer flowers in exact Invitato layout) --}}
    <div class="gate-bottom-frame">
        <div class="gate-bottom-frame-inner">
            <div class="gbf-3"><img src="/templates/sekar-aby/footer-3.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-11"><img src="/templates/sekar-aby/footer-11.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-7"><img src="/templates/sekar-aby/footer-7.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-10"><img src="/templates/sekar-aby/footer-10.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-8"><img src="/templates/sekar-aby/footer-8.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-9"><img src="/templates/sekar-aby/footer-9.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-10-inv"><img src="/templates/sekar-aby/footer-10.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-11-inv"><img src="/templates/sekar-aby/footer-11.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-13-inv"><img src="/templates/sekar-aby/footer-13.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-12-inv"><img src="/templates/sekar-aby/footer-12.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-17-inv"><img src="/templates/sekar-aby/footer-17.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-15-inv"><img src="/templates/sekar-aby/footer-15.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-14-inv"><img src="/templates/sekar-aby/footer-14.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-16-inv"><img src="/templates/sekar-aby/footer-16.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-1"><img src="/templates/sekar-aby/footer-1.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-2"><img src="/templates/sekar-aby/footer-2.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-4"><img src="/templates/sekar-aby/footer-4.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
        </div>
    </div>
</div>

{{-- ── FLOATING MUSIC PLAYER ─────────────────────────────────────────── --}}
<audio id="bgMusic" src="{{ $invitation->music_url ?? '/templates/sekar-aby/bg-sound.mp3' }}" loop preload="auto"></audio>
<div class="music-widget" id="musicWidget" onclick="toggleAudio()" title="Musik">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>
</div>

<script>
    const SLUG = '{{ $invitation->slug }}';
    const GUEST_CODE = '{{ $guest?->code ?? "DUMMY-P0001" }}';
    let isPlaying = false;

    // ── Init: tampilkan gate, kunci scroll body ────────────────────────
    document.addEventListener('DOMContentLoaded', () => {
        document.body.classList.add('gate-visible');

        // Intersection Observer untuk scroll reveal
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Sembunyikan tombol scroll indicator saat pengguna mulai scroll
        const mainCont = document.getElementById('mainContainer');
        if (mainCont) {
            mainCont.addEventListener('scroll', () => {
                const ind = document.querySelector('.sekar-motion-scroll-indicator');
                if (ind) {
                    if (mainCont.scrollTop > 50) {
                        ind.style.opacity = '0';
                        ind.style.pointerEvents = 'none';
                    } else {
                        ind.style.opacity = '1';
                        ind.style.pointerEvents = 'auto';
                    }
                }
            }, { passive: true });
        }

        // Video transition: otomatis scroll mulus ke section Kepada Bapak/Ibu/Saudara/i ketika video selesai
        const video = document.getElementById('motionVideo');
        if (video) {
            video.addEventListener('timeupdate', () => {
                if (!hasAutoScrolled && video.duration && (video.duration - video.currentTime <= 0.35)) {
                    hasAutoScrolled = true;
                    autoScrollToIntro();
                }
            });
            video.addEventListener('ended', () => {
                if (!hasAutoScrolled) {
                    hasAutoScrolled = true;
                    autoScrollToIntro();
                }
            });
        }
    });

    let hasAutoScrolled = false;
    let videoTimer = null;

    function startVideoTimer() {
        if (videoTimer) clearTimeout(videoTimer);
        // Durasi motion.mp4 adalah 15 detik; jadwalkan auto-scroll di t = 14.8s
        videoTimer = setTimeout(() => {
            if (!hasAutoScrolled) {
                hasAutoScrolled = true;
                autoScrollToIntro();
            }
        }, 14800);
    }

    function autoScrollToIntro() {
        const container = document.getElementById('mainContainer');
        const currentScroll = container ? container.scrollTop : (window.pageYOffset || document.documentElement.scrollTop);
        const intro = document.getElementById('introSection');
        const threshold = intro ? (intro.offsetTop - 50) : 200;
        if (currentScroll < threshold) {
            scrollToIntro();
        }
    }

    function scrollToIntro() {
        hasAutoScrolled = true;
        const container = document.getElementById('mainContainer');
        const intro = document.getElementById('introSection');
        if (!intro) return;

        if (container && (container.scrollHeight > container.clientHeight)) {
            // Scroll penuh melewati banner video ke awal section "Kepada Bapak/Ibu/Saudara/i"
            container.scrollTo({
                top: intro.offsetTop,
                behavior: 'smooth'
            });
        } else {
            intro.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // ── Open Invitation Gate ───────────────────────────────────────────
    function openInvitation() {
        const btn = document.getElementById('gateOpenBtn');
        if (btn) {
            btn.classList.add('loading');
            const txt = btn.querySelector('.gate-btn-text');
            const spn = btn.querySelector('.gate-btn-spinner');
            if (txt) txt.style.display = 'none';
            if (spn) spn.style.display = 'inline-block';
            btn.style.pointerEvents = 'none';
        }

        playAudio();

        // Trigger video playback immediately upon user interaction
        const video = document.getElementById('motionVideo');
        if (video) {
            video.currentTime = 0;
            video.play().catch(e => console.log('Video autoplay note:', e));
        }

        // Delay 220ms like Invitato for spinner feedback, then smoothly part the gate
        setTimeout(() => {
            const gate = document.getElementById('openingGate');
            if (gate) gate.classList.add('opened');

            // Mulai hitung mundur video untuk auto-scroll
            startVideoTimer();

            // Show floating music widget
            setTimeout(() => {
                const widget = document.getElementById('musicWidget');
                if (widget) widget.classList.add('visible');
            }, 450);

            // Unlock body scroll and trigger staggered reveal for Section 1
            setTimeout(() => {
                document.body.classList.remove('gate-visible');
                document.querySelectorAll('.reveal').forEach((el, index) => {
                    const rect = el.getBoundingClientRect();
                    if (rect.top < window.innerHeight + 150) {
                        setTimeout(() => el.classList.add('visible'), index * 120);
                    }
                });
            }, 800);
        }, 220);
    }

    // ── Audio Player ──────────────────────────────────────────────────
    function playAudio() {
        const audio = document.getElementById('bgMusic');
        const widget = document.getElementById('musicWidget');
        audio.play().then(() => {
            isPlaying = true;
            widget.classList.add('playing');
        }).catch(e => console.log('Autoplay blocked:', e));
    }

    function toggleAudio() {
        const audio = document.getElementById('bgMusic');
        const widget = document.getElementById('musicWidget');
        if (audio.paused) {
            audio.play();
            isPlaying = true;
            widget.classList.add('playing');
        } else {
            audio.pause();
            isPlaying = false;
            widget.classList.remove('playing');
        }
    }

    // ── Countdown Timer ───────────────────────────────────────────────
    @php
        $targetDate = $firstEvent ? $firstEvent->event_date . 'T' . ($firstEvent->start_time ?: '08:00:00') : '2026-12-20T08:00:00';
    @endphp
    const targetTime = new Date('{{ $targetDate }}').getTime();
    function runCountdown() {
        const now = new Date().getTime();
        const diff = targetTime - now;
        if (diff <= 0) return;
        const d = Math.floor(diff / (1000 * 60 * 60 * 24));
        const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const s = Math.floor((diff % (1000 * 60)) / 1000);
        document.getElementById('cdDays').textContent = String(d).padStart(2, '0');
        document.getElementById('cdHours').textContent = String(h).padStart(2, '0');
        document.getElementById('cdMins').textContent = String(m).padStart(2, '0');
        document.getElementById('cdSecs').textContent = String(s).padStart(2, '0');
    }
    runCountdown();
    setInterval(runCountdown, 1000);

    // ── Gift Tab Switch ───────────────────────────────────────────────
    function switchGiftTab(type) {
        const bankBtn = document.getElementById('tabBankBtn');
        const physicalBtn = document.getElementById('tabPhysicalBtn');
        const bankContent = document.getElementById('giftBankContent');
        const physicalContent = document.getElementById('giftPhysicalContent');

        if (type === 'bank') {
            bankBtn.classList.add('active');
            physicalBtn.classList.remove('active');
            bankContent.style.display = 'block';
            physicalContent.style.display = 'none';
        } else {
            physicalBtn.classList.add('active');
            bankBtn.classList.remove('active');
            physicalContent.style.display = 'block';
            bankContent.style.display = 'none';
        }
    }

    // ── Copy to Clipboard ─────────────────────────────────────────────
    function copyText(text, btn) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '✓ Berhasil Disalin';
                setTimeout(() => btn.innerHTML = orig, 2000);
            });
        } else {
            window.prompt('Salin teks:', text);
        }
    }

    // ── RSVP & Wishes Submission ──────────────────────────────────────
    async function sendRsvpAndWish() {
        const name = document.getElementById('rsvpName').value.trim();
        const attendance = document.getElementById('rsvpAttendance').value;
        const totalGuests = parseInt(document.getElementById('rsvpGuests').value) || 1;
        const message = document.getElementById('wishMsg').value.trim();
        const feedback = document.getElementById('rsvpFeedback');

        if (!name) {
            alert('Silakan masukkan nama Anda.');
            return;
        }

        try {
            // Send RSVP
            const resRsvp = await fetch(`/u/${SLUG}/rsvp`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    sender_name: name,
                    attendance_status: attendance,
                    total_guests: totalGuests,
                    notes: message,
                    guest_code: GUEST_CODE
                })
            });

            // Send Wish if message provided
            if (message.length >= 5) {
                await fetch(`/u/${SLUG}/wish`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        sender_name: name,
                        message: message,
                        guest_code: GUEST_CODE
                    })
                });

                // Add to list immediately
                const list = document.getElementById('wishesList');
                const newItem = document.createElement('div');
                newItem.className = 'wish-item';
                newItem.innerHTML = `<div class="wish-sender">${name}</div><div class="wish-msg">${message}</div>`;
                list.prepend(newItem);
                document.getElementById('wishMsg').value = '';
            }

            feedback.style.display = 'block';
            feedback.textContent = '✓ Terima kasih! Konfirmasi & ucapan Anda telah berhasil dikirim.';
        } catch (e) {
            alert('Terjadi kesalahan saat mengirim konfirmasi.');
        }
    }

    // Photo Modal (simple zoom)
    function openPhotoModal(src) {
        window.open(src, '_blank');
    }
</script>
</body>
</html>
