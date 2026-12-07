<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $invitation->title ?? ($isDemo ? 'The Wedding of Kaesang & Erina' : 'Undangan Pernikahan') }}</title>
    <meta name="description" content="Undangan Pernikahan Digital {{ $invitation->title ?? '' }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/webp" href="/templates/asmaraloka/bg-header-1.webp">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cambo&family=Cormorant+Upright:wght@300;400;500;600;700&family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: 'Hatolie';
            src: url('/templates/asmaraloka/Hatolie.otf') format('opentype');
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
            background: url('/templates/asmaraloka/prewedding-desktop.jpg') center center / cover no-repeat;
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
            background: #f7f5ef url('/templates/asmaraloka/bg-asset.webp') repeat center center;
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
            background: #f7f5ef url('/templates/asmaraloka/thumbnail-motion.webp') center center / cover no-repeat;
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

        /* ── Sticky Decor Canvases: Top Chandelier & Bottom Garden (Invitato Exact) ── */
        .sekar-sections-wrapper {
            position: relative;
            width: 100%;
        }

        .sekar-sticky-decor-top {
            position: sticky;
            top: 0;
            height: 0;
            z-index: 90;
            width: min(100%, 500px);
            left: 0;
            right: 0;
            margin: 0 auto;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }

        .sekar-sticky-decor-bottom {
            position: sticky;
            bottom: env(safe-area-inset-bottom, 0px);
            height: 0;
            z-index: 90;
            width: min(100%, 500px);
            left: 0;
            right: 0;
            margin: 0 auto;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }

        .sekar-sticky-decor-canvas {
            position: absolute;
            width: 810px;
            height: 1440px;
            pointer-events: none;
            transform: scale(var(--sekar-sticky-scale, 0.617));
        }

        .sekar-sticky-decor-canvas.top {
            top: 0;
            left: 0;
            transform-origin: top left;
        }

        .sekar-sticky-decor-canvas.bottom {
            bottom: 0;
            left: 0;
            transform-origin: bottom left;
        }

        .sekar-decor-item {
            position: absolute;
            left: 0;
            top: 0;
            transform-origin: top left;
            pointer-events: none;
        }
        .sekar-decor-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            pointer-events: none;
            display: block;
        }

        /* Subtle Chandelier Sway (Lampu) */
        @keyframes chandelierSway {
            0% { transform: rotate(-1.2deg); }
            50% { transform: rotate(1.2deg); }
            100% { transform: rotate(-1.2deg); }
        }
        .animation__chandelier {
            animation: 5.5s ease-in-out infinite alternate chandelierSway;
            transform-origin: 50% 0%;
            will-change: transform;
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
            background: #fff7ed url('/templates/asmaraloka/bg-asset.webp') center center / cover no-repeat;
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
            padding: 185px 20px 40px;
            text-align: center;
            position: relative;
        }
        @media (max-width: 480px) {
            .intro-section {
                padding-top: 155px;
            }
        }
        @media (max-width: 360px) {
            .intro-section {
                padding-top: 135px;
            }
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
            width: 216px;
            height: 270px;
            margin: 0 auto 22px;
        }
        .couple-photo {
            position: absolute;
            top: 13%;
            left: 12.5%;
            width: 75%;
            height: 77.5%;
            object-fit: cover;
            object-position: center 15%;
            border-radius: 90px 90px 6px 6px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.12);
            z-index: 1;
        }
        .couple-frame-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            background: url('/templates/asmaraloka/frame-couple.webp') center center / contain no-repeat;
            z-index: 2;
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


        /* ── SECTION 4: SAVE THE DATE & COUNTDOWN (Invitato Exact) ──────── */
        .sekar-save-date-section {
            position: relative;
            width: 100%;
            overflow: hidden;
            background-color: #fff7ed;
            line-height: 0;
            margin: 0;
            padding: 0;
        }

        .sekar-counting-bg {
            width: 100%;
            height: auto;
            min-height: 520px;
            display: block;
            object-fit: cover;
            object-position: center top;
        }

        /* Top & Bottom seamless gradient transitions matching Invitato */
        .sekar-counting-overlay-top {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom, rgba(255, 247, 237, 1) 0%, rgba(255, 247, 237, 0) 20%, rgba(255, 247, 237, 0) 80%, rgba(255, 247, 237, 0.95) 100%);
            z-index: 1;
            pointer-events: none;
        }

        .sekar-counting-overlay-soft {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(to bottom, rgba(255, 247, 237, 0.56) 0%, rgba(255, 247, 237, 0.12) 40%, rgba(255, 247, 237, 0.45) 100%);
            z-index: 1;
            pointer-events: none;
        }

        /* Content positioned at bottom (12%-15% from bottom, matching Invitato) */
        .sekar-counting-content {
            position: absolute;
            bottom: 12%;
            left: 0;
            width: 100%;
            z-index: 2;
            padding: 0 16px;
            text-align: center;
            line-height: normal;
        }

        @media (max-width: 480px) {
            .sekar-counting-content {
                bottom: 8%;
            }
        }

        .sekar-save-date-title {
            font-family: 'Hatolie', cursive, serif;
            font-size: 2.35rem;
            font-weight: 400;
            color: #cfaa64;
            text-align: center;
            text-transform: lowercase;
            margin: 0 0 16px;
            line-height: 1.15;
            letter-spacing: 0.02em;
            text-shadow: 0 2px 10px rgba(255, 247, 237, 0.85);
        }

        .sekar-counting-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            width: fit-content;
            margin: 0 auto;
            padding: 0 8px;
        }

        .sekar-counting-box {
            background-color: rgba(255, 247, 237, 0.81);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            border: 1px solid #cfaa64;
            border-radius: 28px;
            width: 70px;
            padding: 16px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(99, 99, 69, 0.08);
            box-sizing: border-box;
        }

        @media (max-width: 360px) {
            .sekar-counting-box {
                width: 62px;
                padding: 12px 0;
                border-radius: 22px;
            }
            .sekar-counting-row {
                gap: 6px;
            }
        }

        .sekar-counting-num {
            font-family: 'Cambo', 'Cormorant Upright', Georgia, serif;
            font-size: 24px;
            font-weight: 600;
            color: #cfaa64;
            line-height: 1.15;
            text-align: center;
        }

        .sekar-counting-lbl {
            font-family: 'Cambo', 'Cormorant Upright', Georgia, serif;
            font-size: 12px;
            font-weight: 400;
            color: #636345;
            line-height: 1.2;
            margin-top: 2px;
            text-align: center;
        }

        .sekar-reminder-wrap {
            margin-top: 18px;
            display: flex;
            justify-content: center;
            position: relative;
            z-index: 10;
        }

        .sekar-reminder-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to right, #8e8f51, #98957e);
            color: #ffffff !important;
            font-family: 'Cambo', serif;
            font-size: 14px;
            font-weight: 400;
            padding: 13px 26px;
            border-radius: 18px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(142, 143, 81, 0.28);
            transition: all 0.25s ease;
        }

        .sekar-reminder-btn:hover {
            opacity: 0.88;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(142, 143, 81, 0.38);
        }

        /* Fallbacks for legacy references */
        .countdown-wrap { display: flex; justify-content: center; gap: 8px; }
        .cd-box { border-radius: 28px; }
        .cd-num { font-family: var(--font-serif); }
        .cd-lbl { font-size: 12px; }
        .cal-btn { display: inline-flex; }

        /* ── SECTION 5: WAKTU & TEMPAT ACARA (Invitato Exact) ──────────── */
        .sekar-events-section {
            position: relative;
            width: 100%;
            background-color: rgba(255, 247, 237, 0.79);
            margin: 0;
            padding: 0;
            /* CRITICAL: Must be visible (NO overflow: hidden, NO transform) so sticky works! */
            overflow: visible;
        }

        /* Sticky Gerbang Arch at Top (stays pinned until section ends after Resepsi) */
        .sekar-events-gate-sticky {
            position: -webkit-sticky;
            position: sticky;
            top: -20px;
            left: 0;
            width: 100%;
            z-index: 10;
            pointer-events: none;
            /* Negative margin allows the content to start naturally framed beneath the arch */
            margin-bottom: -150px;
        }

        .sekar-events-gate-img {
            width: 100%;
            max-width: 100%;
            height: auto;
            display: block;
            pointer-events: none;
        }

        /* Content Area for Events (Akad Nikah & Resepsi) */
        .sekar-events-content {
            position: relative;
            padding: 180px 24px 20px;
            z-index: 4;
            text-align: center;
            pointer-events: auto;
        }

        @media (min-width: 480px) {
            .sekar-events-content {
                padding: 200px 36px 30px;
            }
        }

        .sekar-event-block {
            position: relative;
            width: 100%;
            margin-bottom: 48px;
            text-align: center;
        }

        .sekar-event-block:last-child {
            margin-bottom: 10px;
        }

        .sekar-event-continued {
            font-family: 'Cambo', serif;
            font-size: 14px;
            font-weight: 700;
            font-style: italic;
            color: #8e8f51;
            margin: 28px 0 16px;
            text-align: center;
        }

        .sekar-event-icon-wrap {
            margin: 0 auto 16px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .sekar-event-icon-wrap img {
            height: auto;
            display: block;
            object-fit: contain;
        }

        .sekar-event-title {
            font-family: 'Hatolie', cursive, serif;
            font-size: 2.2rem;
            font-weight: 400;
            color: #cfaa64;
            text-align: center;
            text-transform: lowercase;
            margin: 0 0 16px;
            line-height: 1.15;
            letter-spacing: 0.02em;
        }

        .sekar-event-datetime {
            margin: 16px 0;
            text-align: center;
        }

        .sekar-event-date {
            font-family: 'Cambo', serif;
            font-size: 16px;
            color: #636345;
            line-height: 1.5;
            margin: 0;
        }

        .sekar-event-time {
            font-family: 'Cambo', serif;
            font-size: 16px;
            color: #636345;
            line-height: 1.5;
            margin: 4px 0 0;
        }

        .sekar-event-notes {
            font-family: 'Cambo', serif;
            font-size: 13.5px;
            font-style: italic;
            color: #636345;
            margin-bottom: 12px;
            text-align: center;
        }

        .sekar-event-venue {
            font-family: 'Cambo', serif;
            font-size: 16px;
            font-weight: 600;
            color: #636345;
            margin: 12px 0 6px;
            text-align: center;
        }

        .sekar-event-address {
            font-family: 'Cambo', serif;
            font-size: 13.5px;
            color: #8e8f51;
            line-height: 1.5;
            max-width: 380px;
            margin: 0 auto;
            text-align: center;
        }

        .sekar-event-dresscode {
            font-family: 'Cambo', serif;
            font-size: 13px;
            color: #636345;
            margin-top: 14px;
            text-align: center;
            line-height: 1.4;
        }

        .sekar-event-btn-wrap {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 18px;
        }

        .sekar-event-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to right, #8e8f51, #98957e);
            color: #ffffff !important;
            font-family: 'Cambo', serif;
            font-size: 14px;
            font-weight: 400;
            padding: 12px 24px;
            border-radius: 18px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(142, 143, 81, 0.25);
            transition: all 0.25s ease;
        }

        .sekar-event-btn:hover {
            opacity: 0.88;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(142, 143, 81, 0.35);
        }

        /* Gedung / Wedding Castle at Bottom of the Section */
        .sekar-events-castle {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            z-index: 5;
            pointer-events: none;
            line-height: 0;
        }

        .sekar-events-castle-img {
            width: 100%;
            height: auto;
            display: block;
            pointer-events: none;
        }

        /* Legacy compatibility classes */
        .event-card { text-align: center; }
        .event-title { font-family: 'Hatolie', cursive; color: #cfaa64; text-transform: lowercase; }
        .maps-btn { display: inline-flex; }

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

        /* ── YouTube Video & Live Streaming (Invitato Asmaraloka Exact) ───── */
        .sekar-video-section {
            padding: 48px 16px 40px;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        @media (min-width: 480px) {
            .sekar-video-section {
                padding: 48px 24px 40px;
            }
        }
        .sekar-video-title {
            font-family: 'Hatolie', cursive;
            font-size: 2.6rem;
            color: #272421;
            text-transform: lowercase;
            margin: 0 0 8px;
            line-height: 1;
            font-weight: normal;
        }
        .sekar-video-subtitle {
            font-family: 'Cambo', serif;
            font-size: 0.88rem;
            color: #636345;
            line-height: 1.6;
            margin: 0 auto 20px;
            max-width: 380px;
        }
        .sekar-video-tabs {
            display: inline-flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 22px;
        }
        .sekar-video-tab-btn {
            padding: 8px 20px;
            border-radius: 20px;
            border: 1px solid #cfaa64;
            background: rgba(255, 247, 237, 0.85);
            color: #636345;
            font-family: 'Cambo', serif;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .sekar-video-tab-btn.active {
            background: #8e8f51;
            color: #fff;
            border-color: #8e8f51;
            box-shadow: 0 4px 12px rgba(142, 143, 81, 0.3);
        }
        .sekar-video-frame-wrap {
            position: relative;
            max-width: 440px;
            margin: 0 auto;
        }
        .sekar-video-corner-flower-tl {
            position: absolute;
            top: -14px;
            left: -14px;
            width: 72px;
            z-index: 5;
            pointer-events: none;
        }
        .sekar-video-corner-flower-bl {
            position: absolute;
            bottom: -18px;
            left: -14px;
            width: 62px;
            z-index: 5;
            pointer-events: none;
        }
        .sekar-video-corner-flower-br {
            position: absolute;
            bottom: -10px;
            right: -10px;
            width: 58px;
            z-index: 5;
            pointer-events: none;
        }
        .sekar-video-player-box {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%; /* 16:9 ratio */
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.16);
            background: #1c1917;
            z-index: 2;
            border: 2px solid rgba(207, 170, 100, 0.4);
        }
        .sekar-video-player-box iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        .sekar-video-help {
            font-family: 'Cambo', serif;
            font-size: 0.78rem;
            color: #766963;
            line-height: 1.5;
            margin: 18px auto 14px;
            max-width: 380px;
            font-style: italic;
        }
        .sekar-youtube-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border-radius: 18px;
            background: linear-gradient(to right, #8e8f51, #98957e);
            color: #FFF;
            text-decoration: none;
            font-family: 'Cambo', serif;
            font-size: 0.82rem;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(142, 143, 81, 0.28);
            transition: all 0.2s ease;
        }
        .sekar-youtube-btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            color: #FFF;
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

        /* ── RSVP & Wishes (Invitato Asmaraloka Exact) ───────────────────── */
        .sekar-rsvp-section {
            padding: 48px 16px 40px;
            text-align: center;
            position: relative;
            z-index: 2;
        }
        @media (min-width: 480px) {
            .sekar-rsvp-section {
                padding: 48px 24px 40px;
            }
        }
        .sekar-rsvp-title {
            font-family: 'Hatolie', cursive;
            font-size: 2.6rem;
            color: #272421;
            text-transform: lowercase;
            margin: 0 0 10px;
            line-height: 1;
            font-weight: normal;
        }
        .sekar-rsvp-subtitle {
            font-family: 'Cambo', serif;
            font-size: 0.88rem;
            color: #636345;
            line-height: 1.6;
            margin: 0 auto;
            max-width: 360px;
        }

        /* Bordered Framed Card with Invitato Border Image */
        .sekar-rsvp-card {
            position: relative;
            margin: 36px auto 30px;
            padding: 24px 18px 28px;
            background-color: rgba(255, 247, 237, 0.81);
            border: 20px solid rgba(255, 247, 237, 0.81);
            border-image: url('/templates/asmaraloka/rsvp-border-square.webp') 90 round;
            border-image-outset: 13px;
            border-radius: 16px;
            box-sizing: border-box;
            text-align: left;
            z-index: 2;
        }
        @media (min-width: 480px) {
            .sekar-rsvp-card {
                padding: 24px 24px 32px;
            }
        }

        .sekar-field-group {
            margin-bottom: 18px;
        }
        .sekar-field-label {
            display: block;
            font-family: 'Cambo', serif;
            font-size: 0.82rem;
            font-weight: 600;
            color: #636345;
            margin-bottom: 8px;
        }
        .sekar-field-input, .sekar-field-select, .sekar-field-textarea {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid #cfaa64;
            background-color: #FFF;
            font-family: 'Cambo', serif;
            font-size: 0.85rem;
            color: #272421;
            outline: none;
            box-sizing: border-box;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .sekar-field-input:focus, .sekar-field-select:focus, .sekar-field-textarea:focus {
            border-color: #636345;
            box-shadow: 0 0 0 2px rgba(99, 99, 69, 0.12);
        }
        .sekar-field-helper {
            font-size: 0.72rem;
            color: #766963;
            font-style: italic;
            margin-top: 5px;
            line-height: 1.4;
            text-align: left;
        }

        /* Attendance 2-Pill Buttons (Invitato Style) */
        .sekar-attend-toggle-row {
            display: flex;
            gap: 12px;
            justify-content: center;
        }
        .sekar-attend-btn {
            flex: 1;
            padding: 11px 12px;
            border-radius: 12px;
            font-family: 'Cambo', serif;
            font-size: 0.8rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            color: #FFF;
            transition: all 0.2s ease;
            text-align: center;
        }
        .sekar-attend-btn.btn-attend-yes {
            background-color: #8e8f51;
            opacity: 0.55;
        }
        .sekar-attend-btn.btn-attend-yes.active {
            opacity: 1;
            box-shadow: 0 4px 12px rgba(142, 143, 81, 0.35);
        }
        .sekar-attend-btn.btn-attend-no {
            background-color: #cfaa64;
            opacity: 0.55;
        }
        .sekar-attend-btn.btn-attend-no.active {
            opacity: 1;
            box-shadow: 0 4px 12px rgba(207, 170, 100, 0.35);
        }

        /* Submit Button (Invitato Olive Gradient) */
        .sekar-submit-btn {
            display: inline-block;
            padding: 12px 32px;
            border-radius: 18px;
            background: linear-gradient(to right, #8e8f51, #98957e);
            color: #FFF;
            border: none;
            font-family: 'Cambo', serif;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(142, 143, 81, 0.3);
            transition: all 0.2s ease;
        }
        .sekar-submit-btn:hover:not(:disabled) {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        .sekar-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* ── Wishes List & Scrollable Pagination ────────────────────────── */
        .sekar-wishes-wrap {
            margin-top: 36px;
            text-align: left;
        }
        .sekar-wishes-header {
            text-align: center;
            margin-bottom: 18px;
        }
        .sekar-wishes-title {
            font-family: 'Hatolie', cursive;
            font-size: 2.2rem;
            color: #272421;
            text-transform: lowercase;
            margin: 0 0 4px;
            font-weight: normal;
        }
        .sekar-wishes-subtitle {
            font-family: 'Cambo', serif;
            font-size: 0.8rem;
            color: #766963;
        }

        /* Scrollable container with fixed maximum height */
        .sekar-wishes-scroll-box {
            max-height: 310px;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 4px 2px 10px;
            margin-bottom: 14px;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }
        .sekar-wishes-scroll-box::-webkit-scrollbar {
            width: 5px;
        }
        .sekar-wishes-scroll-box::-webkit-scrollbar-track {
            background: rgba(207, 170, 100, 0.1);
            border-radius: 10px;
        }
        .sekar-wishes-scroll-box::-webkit-scrollbar-thumb {
            background: rgba(207, 170, 100, 0.45);
            border-radius: 10px;
        }
        .sekar-wishes-scroll-box::-webkit-scrollbar-thumb:hover {
            background: rgba(142, 143, 81, 0.7);
        }

        /* Wish Item Card */
        .sekar-wish-card {
            background-color: rgba(255, 247, 237, 0.85);
            border-radius: 16px;
            border: 1px solid #cfaa64;
            padding: 14px 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            transition: transform 0.2s ease;
        }
        .sekar-wish-card:hover {
            transform: translateY(-1px);
        }
        .sekar-wish-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
        }
        .sekar-wish-sender {
            font-family: 'Cambo', serif;
            font-size: 0.9rem;
            font-weight: 700;
            color: #636345;
        }
        .sekar-wish-time {
            font-size: 0.68rem;
            color: #8c827a;
            white-space: nowrap;
        }
        .sekar-wish-message {
            font-family: 'Cambo', serif;
            font-size: 0.82rem;
            color: #272421;
            line-height: 1.5;
            word-break: break-word;
        }

        /* Pagination Bar */
        .sekar-pagination-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            margin-top: 10px;
            padding: 6px 0;
        }
        .sekar-page-nav-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 14px;
            border-radius: 14px;
            border: 1px solid #cfaa64;
            background: rgba(255, 247, 237, 0.95);
            color: #636345;
            font-family: 'Cambo', serif;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .sekar-page-nav-btn:hover:not(:disabled) {
            background-color: #8e8f51;
            color: #FFF;
            border-color: #8e8f51;
        }
        .sekar-page-nav-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            border-color: #e5d7bd;
        }
        .sekar-page-indicator {
            font-family: 'Cambo', serif;
            font-size: 0.78rem;
            color: #636345;
            font-weight: 600;
            min-width: 100px;
            text-align: center;
        }

        /* ── E-Ticket / QR Code ─────────────────────────────────────────── */
        .section-ticket {
            padding-bottom: 240px !important;
        }
        @media (max-width: 480px) {
            .section-ticket {
                padding-bottom: 200px !important;
            }
        }
        @media (max-width: 360px) {
            .section-ticket {
                padding-bottom: 180px !important;
            }
        }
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

        /* ── Section Photobooth Asmaraloka ──────────────────────────────── */
        .sekar-photobooth-section {
            padding: 58px 24px 64px;
            background: linear-gradient(180deg, rgba(255, 247, 237, 0.94) 0%, #f7efe2 100%);
            border-top: 1px solid rgba(171, 142, 92, 0.2);
            border-bottom: 1px solid rgba(171, 142, 92, 0.2);
            text-align: center;
            position: relative;
        }
        .sekar-pb-card {
            max-width: 390px;
            margin: 22px auto 0;
            padding: 26px 20px 24px;
            background: #fffdf9;
            border: 1px solid rgba(171, 142, 92, 0.35);
            border-radius: 20px;
            box-shadow: 0 14px 36px rgba(64, 51, 33, 0.08);
            position: relative;
        }
        .sekar-pb-card::before {
            content: '';
            position: absolute;
            inset: 7px;
            border: 1px dashed rgba(171, 142, 92, 0.28);
            border-radius: 14px;
            pointer-events: none;
        }
        .sekar-pb-preview-strip {
            width: 142px;
            margin: 0 auto 18px;
            padding: 12px 10px 10px;
            background: #636345;
            border-radius: 12px;
            border: 1.5px solid #cfaa64;
            box-shadow: 0 10px 24px rgba(39, 36, 33, 0.18);
            transform: rotate(-2deg);
        }
        .sekar-pb-preview-head {
            font-family: var(--font-script);
            font-size: 1.05rem;
            color: #f6e7c8;
            line-height: 1.1;
            margin-bottom: 8px;
        }
        .sekar-pb-preview-slots {
            display: grid;
            gap: 6px;
        }
        .sekar-pb-preview-slot {
            height: 44px;
            border-radius: 5px;
            border: 1px solid rgba(207, 170, 100, 0.55);
            overflow: hidden;
            background: #2b2924;
        }
        .sekar-pb-preview-slot img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: sepia(0.22) saturate(1.1);
        }
        .sekar-pb-preview-foot {
            margin-top: 7px;
            font-size: 0.52rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(246, 231, 200, 0.78);
        }
        .sekar-pb-desc {
            font-family: var(--font-serif);
            font-size: 0.92rem;
            color: var(--color-dark-muted);
            line-height: 1.55;
            margin-bottom: 14px;
        }
        .sekar-pb-tags {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px;
            margin-bottom: 18px;
        }
        .sekar-pb-tag {
            font-size: 0.68rem;
            font-weight: 600;
            color: #636345;
            background: rgba(99, 99, 69, 0.08);
            border: 1px solid rgba(99, 99, 69, 0.18);
            border-radius: 999px;
            padding: 4px 10px;
        }
        .sekar-pb-launch-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px 20px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #636345 0%, #4b4b32 100%);
            color: #fff7ed;
            font-family: var(--font-sans);
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(99, 99, 69, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            position: relative;
            z-index: 1;
        }
        .sekar-pb-launch-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 24px rgba(99, 99, 69, 0.34);
        }

        /* ── Native Top-Layer Photobooth Dialog ─────────────────────────── */
        dialog#pbDialog {
            width: min(468px, calc(100vw - 20px));
            max-width: 100vw;
            max-height: calc(100dvh - 20px);
            margin: auto;
            padding: 0;
            border: 1px solid rgba(207, 170, 100, 0.42);
            border-radius: 22px;
            background: #1b1815;
            color: #faf6ee;
            box-shadow: 0 28px 65px rgba(0, 0, 0, 0.72);
            overflow: hidden;
        }
        dialog#pbDialog[open] {
            display: flex;
            flex-direction: column;
        }
        dialog#pbDialog:modal {
            overscroll-behavior: contain;
        }
        dialog#pbDialog::backdrop {
            overflow: hidden;
            overscroll-behavior: contain;
            background: rgba(12, 10, 9, 0.84);
            backdrop-filter: blur(8px);
        }
        .pb-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(207, 170, 100, 0.18);
            flex-shrink: 0;
        }
        .pb-header-title-wrap {
            text-align: left;
        }
        .pb-header-eyebrow {
            font-size: 0.62rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #d8c29d;
            font-weight: 600;
        }
        .pb-header-title {
            font-family: var(--font-serif);
            font-size: 1.05rem;
            font-weight: 700;
            color: #fff8ec;
            margin: 1px 0 0;
        }
        .pb-close-btn {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.06);
            color: #f5efe6;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .pb-close-btn:hover {
            background: rgba(255, 255, 255, 0.16);
        }
        .pb-body {
            padding: 14px 16px 18px;
            overflow-y: auto;
            overscroll-behavior: contain;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .pb-mode-switch {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            padding: 4px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 12px;
        }
        .pb-mode-btn {
            border: none;
            border-radius: 9px;
            padding: 8px 10px;
            background: transparent;
            color: #cfc6b8;
            font-family: var(--font-sans);
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .pb-mode-btn.active {
            background: linear-gradient(135deg, #cfaa64, #ab8e5c);
            color: #1b1815;
            box-shadow: 0 3px 10px rgba(207, 170, 100, 0.28);
        }
        .pb-stage-box {
            position: relative;
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            background: #100e0c;
            border: 1px solid rgba(207, 170, 100, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .pb-stage-box.mode-single {
            aspect-ratio: 4 / 5;
            max-height: 50dvh;
        }
        .pb-stage-box.mode-strip {
            aspect-ratio: 4 / 3;
            max-height: 44dvh;
        }
        .pb-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: filter 0.2s ease;
        }
        .pb-video.mirrored {
            transform: scaleX(-1);
        }
        .pb-camera-placeholder {
            padding: 26px 18px;
            text-align: center;
            color: #cfc6b8;
            font-size: 0.8rem;
            line-height: 1.5;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .pb-countdown-overlay {
            position: absolute;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(15, 13, 11, 0.42);
            font-family: var(--font-serif);
            font-size: 4.4rem;
            font-weight: 700;
            color: #fff8ec;
            text-shadow: 0 6px 24px rgba(0,0,0,0.65);
            z-index: 4;
        }
        .pb-countdown-overlay.visible {
            display: flex;
        }
        .pb-flash-overlay {
            position: absolute;
            inset: 0;
            background: #ffffff;
            opacity: 0;
            pointer-events: none;
            z-index: 5;
            transition: opacity 0.18s ease-out;
        }
        .pb-flash-overlay.flash {
            opacity: 0.92;
            transition: none;
        }
        .pb-pose-pill {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 3;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(18, 16, 14, 0.72);
            border: 1px solid rgba(207, 170, 100, 0.4);
            font-size: 0.68rem;
            font-weight: 600;
            color: #f6e7c8;
        }
        .pb-flip-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 3;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(18, 16, 14, 0.72);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .pb-strip-slots-bar {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }
        .pb-slot-thumb {
            aspect-ratio: 4 / 3;
            border-radius: 10px;
            border: 1px dashed rgba(207, 170, 100, 0.35);
            background: rgba(255, 255, 255, 0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 0.68rem;
            color: #a89f91;
            position: relative;
        }
        .pb-slot-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .pb-result-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .pb-result-canvas {
            max-width: 100%;
            max-height: 48dvh;
            width: auto;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.55);
            border: 1px solid rgba(207, 170, 100, 0.25);
        }
        .pb-control-label {
            font-size: 0.66rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #b7ad9f;
            font-weight: 600;
            text-align: left;
            margin-bottom: 6px;
        }
        .pb-pills-row {
            display: flex;
            gap: 6px;
            overflow-x: auto;
            padding-bottom: 2px;
            scrollbar-width: none;
        }
        .pb-pills-row::-webkit-scrollbar {
            display: none;
        }
        .pb-chip-btn {
            flex: 0 0 auto;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.05);
            color: #e6dfd3;
            border-radius: 999px;
            padding: 6px 12px;
            font-family: var(--font-sans);
            font-size: 0.72rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.18s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .pb-chip-btn.active {
            border-color: #d8c29d;
            background: rgba(207, 170, 100, 0.2);
            color: #fce9c2;
            font-weight: 600;
        }
        .pb-swatch {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.4);
        }
        .pb-actions-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 2px;
        }
        .pb-btn-secondary {
            flex: 1;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.07);
            color: #f5efe6;
            font-family: var(--font-sans);
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .pb-btn-primary {
            flex: 1.3;
            padding: 11px 16px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(135deg, #d6b26e 0%, #ab8e5c 100%);
            color: #1a1612;
            font-family: var(--font-sans);
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .pb-btn-primary:disabled,
        .pb-btn-secondary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .pb-shutter-btn {
            width: 62px;
            height: 62px;
            border-radius: 50%;
            border: 3px solid #d8c29d;
            background: #fff7ed;
            padding: 4px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.45);
            transition: transform 0.15s ease;
        }
        .pb-shutter-btn:active {
            transform: scale(0.93);
        }
        .pb-shutter-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #cfaa64;
        }
        .pb-status-note {
            font-size: 0.71rem;
            color: #cfc6b8;
            text-align: center;
            line-height: 1.45;
        }
        /* ── Studio Kreasi Triggers & Drawer (Asmaraloka Theme) ───────── */
        .desktop-kreasi-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 42px;
            padding: 0 18px;
            border-radius: 9999px;
            background: rgba(99, 99, 69, 0.9);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(216, 194, 157, 0.55);
            color: #fff8ec;
            font-family: var(--font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .desktop-kreasi-pill:hover {
            background: #636345;
            transform: translateY(-2px);
        }
        .mobile-kreasi-pill {
            display: none;
        }
        @media (max-width: 991px) {
            .mobile-kreasi-pill {
                position: fixed;
                bottom: 78px;
                right: 20px;
                z-index: 92;
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 10px 16px;
                border-radius: 9999px;
                background: rgba(39, 36, 33, 0.92);
                backdrop-filter: blur(8px);
                border: 1.5px solid var(--color-gold);
                color: #f6e7c8;
                font-family: var(--font-sans);
                font-size: 0.78rem;
                font-weight: 600;
                letter-spacing: 0.03em;
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.38);
                cursor: pointer;
                transition: transform 0.2s ease, background 0.2s ease;
            }
            .mobile-kreasi-pill:hover {
                background: #272421;
                transform: translateY(-2px);
            }
        }
        .studio-kreasi-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(18, 16, 14, 0.68);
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
            background: #fffdf8;
            box-shadow: 20px 0 50px rgba(0, 0, 0, 0.45);
            border-right: 1px solid rgba(171, 142, 92, 0.25);
            z-index: 10001;
            transform: translateX(-100%);
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            color: var(--color-dark);
        }
        @media (max-width: 991px) {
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
                border-top: 1px solid rgba(171, 142, 92, 0.28);
                box-shadow: 0 -15px 40px rgba(0, 0, 0, 0.45);
                transform: translateY(100%);
            }
        }
        .studio-kreasi-panel.is-active {
            transform: translate(0, 0);
        }
        .kreasi-header {
            padding: 22px 22px 16px;
            border-bottom: 1px solid rgba(171, 142, 92, 0.2);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            background: #fff7ed;
        }
        .kreasi-badge {
            display: inline-block;
            font-family: var(--font-sans);
            font-size: 0.64rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 9999px;
            background: rgba(171, 142, 92, 0.16);
            color: var(--color-gold-dark);
            margin-bottom: 6px;
        }
        .kreasi-title {
            font-family: var(--font-serif);
            font-size: 1.4rem;
            font-weight: 700;
            color: #636345;
            margin: 0 0 4px;
            line-height: 1.2;
        }
        .kreasi-desc {
            font-family: var(--font-sans);
            font-size: 0.78rem;
            line-height: 1.45;
            color: var(--color-dark-muted);
            margin: 0;
        }
        .kreasi-close-btn {
            background: transparent;
            border: none;
            color: #636345;
            padding: 8px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            min-width: 44px;
            transition: background 0.2s ease;
        }
        .kreasi-close-btn:hover {
            background: rgba(99, 99, 69, 0.1);
        }
        .kreasi-tabs {
            display: flex;
            padding: 6px 14px;
            background: #f6efe2;
            border-bottom: 1px solid rgba(171, 142, 92, 0.18);
            gap: 6px;
        }
        .kreasi-tab-btn {
            flex: 1;
            padding: 10px 8px;
            border-radius: 8px;
            border: none;
            background: transparent;
            font-family: var(--font-sans);
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--color-dark-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            min-height: 42px;
        }
        .kreasi-tab-btn.active {
            background: #ffffff;
            color: #636345;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        .kreasi-body {
            padding: 20px 22px;
            overflow-y: auto;
            flex: 1;
        }
        .kreasi-group-title {
            font-family: var(--font-sans);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--color-gold-dark);
            margin-bottom: 12px;
            padding-bottom: 4px;
            border-bottom: 1px dashed rgba(171, 142, 92, 0.35);
        }
        .kreasi-field {
            margin-bottom: 14px;
        }
        .kreasi-label {
            display: block;
            font-family: var(--font-sans);
            font-size: 0.76rem;
            font-weight: 600;
            color: #3f3b36;
            margin-bottom: 6px;
        }
        .kreasi-input {
            width: 100%;
            padding: 10px 13px;
            border-radius: 10px;
            border: 1px solid #d9cbb6;
            background: #ffffff;
            font-family: var(--font-sans);
            font-size: 0.84rem;
            color: var(--color-dark);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .kreasi-input:focus {
            border-color: #636345;
            box-shadow: 0 0 0 3px rgba(99, 99, 69, 0.14);
        }
        .kreasi-file-tip {
            font-family: var(--font-sans);
            font-size: 0.71rem;
            color: #78716c;
            margin-top: 5px;
            line-height: 1.4;
        }
        .kreasi-info-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            background: rgba(207, 170, 100, 0.12);
            border: 1px solid rgba(171, 142, 92, 0.3);
            border-radius: 10px;
            color: var(--color-gold-dark);
            font-family: var(--font-sans);
            font-size: 0.75rem;
            line-height: 1.45;
            margin-top: 12px;
        }
        .kreasi-footer {
            padding: 14px 18px;
            background: #fff7ed;
            border-top: 1px solid rgba(171, 142, 92, 0.22);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .kreasi-btn-reset {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid #d9cbb6;
            background: #ffffff;
            color: #59534c;
            font-family: var(--font-sans);
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            min-height: 42px;
            white-space: nowrap;
        }
        .kreasi-btn-reset:hover {
            background: #f6efe2;
        }
        .kreasi-btn-apply {
            flex: 1;
            padding: 10px 14px;
            border-radius: 10px;
            border: none;
            background: #636345;
            color: #ffffff;
            font-family: var(--font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            min-height: 42px;
            text-align: center;
        }
        .kreasi-btn-apply:hover {
            background: #4e4e35;
        }
        .kreasi-btn-order {
            padding: 10px 13px;
            border-radius: 10px;
            border: none;
            background: var(--color-gold-dark);
            color: #ffffff;
            font-family: var(--font-sans);
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            white-space: nowrap;
        }
    </style>
</head>
<body>

@php
    $isDemoMode = ! empty($isDemo);
    $groom = $couple->where('gender', 'male')->first();
    $bride = $couple->where('gender', 'female')->first();
    $firstEvent = $events->first();
    $secondEvent = $events->count() > 1 ? $events->skip(1)->first() : null;
    $guestName = $guest?->name ?? request('to', 'Tamu Undangan');

    $brideCall    = $bride?->call_name ?: ($isDemoMode ? 'Erina' : '');
    $brideFull    = ($bride?->full_name ?? $bride?->name) ?: ($isDemoMode ? 'Erina Sofia Gudono, B.A., M.P.A.' : '');
    $brideOrder   = $bride?->order_text ?: ($isDemoMode ? 'Putri Ketiga dari' : '');
    $brideFather  = $bride?->father_name ?: ($isDemoMode ? 'Alm. Prof. Dr. Mohammad Gudono, MBA.' : '');
    $brideMother  = $bride?->mother_name ?: ($isDemoMode ? 'Dra. Sofiatun Gudono, M.Si.' : '');
    $brideParents = trim(implode(' & ', array_filter([$brideFather, $brideMother])));

    $groomCall    = $groom?->call_name ?: ($isDemoMode ? 'Kaesang' : '');
    $groomFull    = ($groom?->full_name ?? $groom?->name) ?: ($isDemoMode ? 'Kaesang Pangarep, B.Sc.' : '');
    $groomOrder   = $groom?->order_text ?: ($isDemoMode ? 'Putra Bungsu dari' : '');
    $groomFather  = $groom?->father_name ?: ($isDemoMode ? 'Ir. H. Joko Widodo' : '');
    $groomMother  = $groom?->mother_name ?: ($isDemoMode ? 'Hj. Iriana Joko Widodo' : '');
    $groomParents = trim(implode(' & ', array_filter([$groomFather, $groomMother])));

    $bridePhoto = $isDemoMode ? '/templates/asmaraloka/bride.jpg' : '';
    if ($bride && !empty($bride->photo_url)) {
        $bridePhoto = (str_starts_with($bride->photo_url, 'http://') || str_starts_with($bride->photo_url, 'https://') || str_starts_with($bride->photo_url, '/'))
            ? $bride->photo_url
            : \Illuminate\Support\Facades\Storage::url($bride->photo_url);
    }

    $groomPhoto = $isDemoMode ? '/templates/asmaraloka/groom.jpg' : '';
    if ($groom && !empty($groom->photo_url)) {
        $groomPhoto = (str_starts_with($groom->photo_url, 'http://') || str_starts_with($groom->photo_url, 'https://') || str_starts_with($groom->photo_url, '/'))
            ? $groom->photo_url
            : \Illuminate\Support\Facades\Storage::url($groom->photo_url);
    }

    $quoteTextDefault = $invitation->quote_content ?: ($isDemoMode ? 'Di antara tanda-tanda (kebesaran)-Nya ialah bahwa Dia menciptakan pasangan-pasangan untukmu dari (jenis) dirimu sendiri agar kamu merasa tenteram kepadanya. Dia menjadikan di antaramu rasa cinta dan kasih sayang. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda (kebesaran Allah) bagi kaum yang berpikir.' : '');
    $quoteRefDefault = $invitation->quote_title ?: ($isDemoMode ? 'QS. Ar-Rum: 21' : '');

    // Dynamic Title & Sublabel resolution from $invitation->title and couple names
    $displayLabel = 'THE WEDDING OF';
    $displayNames = ($brideCall !== '' && $groomCall !== '')
        ? (($bride?->order_index ?? 1) <= ($groom?->order_index ?? 2)
            ? "{$brideCall} & {$groomCall}"
            : "{$groomCall} & {$brideCall}")
        : ($brideCall ?: ($groomCall ?: ($isDemoMode ? 'Kaesang & Erina' : '')));

    if (!empty($invitation->title)) {
        $rawTitle = trim($invitation->title);
        $prefixes = [
            'The Wedding of',
            'Wedding of',
            'Pernikahan',
            'Walimatul \'Ursy',
            'Walimatul Ursy',
            'Walimatul-Ursy',
            'Pawiwahan',
            'Khidmat Pernikahan',
            'Khidmat',
            'Undangan Pernikahan',
            'Undangan',
        ];
        $matched = false;
        foreach ($prefixes as $p) {
            if (stripos($rawTitle, $p) === 0) {
                $displayLabel = strtoupper(trim(substr($rawTitle, 0, strlen($p))));
                $rest = trim(substr($rawTitle, strlen($p)));
                if (!empty($rest)) {
                    $displayNames = $rest;
                }
                $matched = true;
                break;
            }
        }
        if (!$matched) {
            $displayNames = $rawTitle;
        }
    }
    $coverBgUrl = $invitation->cover_photo
        ? ((str_starts_with($invitation->cover_photo, 'http://') || str_starts_with($invitation->cover_photo, 'https://') || str_starts_with($invitation->cover_photo, '/'))
            ? $invitation->cover_photo
            : '/storage/' . ltrim($invitation->cover_photo, '/'))
        : '';
@endphp

<div class="sekar-layout">

    {{-- ── DESKTOP LEFT SIDE HERO ─────────────────────────────────────── --}}
    <div class="sekar-desktop-left" style="{{ $coverBgUrl !== '' ? 'background-image: url(\'' . e($coverBgUrl) . '\');' : '' }}">
        <div class="sekar-desktop-overlay"></div>
        <div class="sekar-desktop-content">
            <div class="sekar-desktop-label">{{ $displayLabel }}</div>
            <h1 class="sekar-desktop-title" data-live="couple-title">
                {!! e($displayNames) !!}
            </h1>
            @if($quoteTextDefault !== '' || $quoteRefDefault !== '')
            <div class="sekar-desktop-quote" data-live="quote-text">
                @if($quoteTextDefault !== '') "{{ $quoteTextDefault }}" @endif
            </div>
            <div class="sekar-desktop-source" data-live="quote-ref">
                @if($quoteRefDefault !== '') ({{ trim($quoteRefDefault, '()') }}) @endif
            </div>
            @endif
        </div>
        <div class="sekar-desktop-controls">
            <div class="sekar-ctrl-btn" onclick="toggleAudio()" title="Musik">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>
            </div>
            <button type="button" class="desktop-kreasi-pill" id="btnOpenStudioKreasi" aria-label="Buka Studio Kreasi Simulasi Desain">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Studio Kreasi</span>
            </button>
        </div>
    </div>

    {{-- ── RIGHT SIDE INVITATION CONTAINER ────────────────────────────── --}}
    <div class="sekar-main-container" id="mainContainer">

        {{-- ── SCENIC MOTION VIDEO BANNER (Invitato Exact) ────────────── --}}
        <div class="sekar-motion-container" id="sekarMotionBanner">
            {{-- Soft Top Gradient Overlay --}}
            <div class="sekar-motion-overlay"></div>

            <video id="motionVideo"
                   poster="/templates/asmaraloka/thumbnail-motion.webp"
                   autoplay
                   playsinline
                   muted
                   preload="metadata"
                   class="sekar-motion-video">
                <source src="/templates/asmaraloka/motion.mp4" type="video/mp4">
                <img src="/templates/asmaraloka/thumbnail-motion.webp" alt="Wedding Motion Landscape" class="sekar-motion-fallback">
            </video>

            {{-- Floating Scroll / Skip Hint --}}
            <div class="sekar-motion-scroll-indicator" onclick="scrollToIntro()" title="Lanjut ke Undangan">
                <span class="sekar-motion-scroll-text">Buka Konten</span>
                <svg class="sekar-motion-scroll-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 13l5 5 5-5M7 6l5 5 5-5"/></svg>
            </div>
        </div>

        {{-- ── SECTIONS WRAPPER: Contains Section 1 to Section 9 with Sticky Overhead Chandelier & Bottom Garden (Invitato Exact) ── --}}
        <div class="sekar-sections-wrapper" id="sekarSectionsWrapper">

            {{-- ── TOP STICKY OVERHEAD CANOPY & CHANDELIER (LAMPU) ── --}}
            <div class="sekar-sticky-decor-top" id="sekarStickyTop">
                <div class="sekar-sticky-decor-canvas top">
                    {{-- 1. header-3 Left --}}
                    <div class="sekar-decor-item" style="width: 590px; height: 348px; transform: matrix(0.427119, 0, 0, 0.426724, 66.064481, -0.00002);">
                        <img src="/templates/asmaraloka/header-3.webp" class="animation__flower" alt="Header Flower">
                    </div>
                    {{-- 2. header-3 Right --}}
                    <div class="sekar-decor-item" style="width: 590px; height: 348px; transform: matrix(1, 0, 0, 1, 473, 0) matrix(-0.427119, 0, 0, 0.426724, 253.034935, -0.00002);">
                        <img src="/templates/asmaraloka/header-3.webp" class="animation__flower-invert" alt="Header Flower">
                    </div>
                    {{-- 3. header-2 Left --}}
                    <div class="sekar-decor-item" style="width: 509px; height: 877px; transform: matrix(0.40668, 0, 0, 0.406214, -14.432368, -31.608387);">
                        <img src="/templates/asmaraloka/header-2.webp" class="animation__flower" alt="Header Flower">
                    </div>
                    {{-- 4. header-2 Right --}}
                    <div class="sekar-decor-item" style="width: 509px; height: 877px; transform: matrix(1, 0, 0, 1, 603, 0) matrix(-0.40668, 0, 0, 0.406214, 206.824695, -31.608387);">
                        <img src="/templates/asmaraloka/header-2.webp" class="animation__flower-invert" alt="Header Flower">
                    </div>
                    {{-- 5. header-1 Left --}}
                    <div class="sekar-decor-item" style="width: 219px; height: 182px; transform: matrix(0.407534, 0, 0, 0.407967, -0.660696, 12.711262);">
                        <img src="/templates/asmaraloka/header-1.webp" class="animation__flower" alt="Header Flower">
                    </div>
                    {{-- 6. header-1 Right --}}
                    <div class="sekar-decor-item" style="width: 219px; height: 182px; transform: matrix(1, 0, 0, 1, 720, 12) matrix(-0.407534, 0, 0, 0.407967, 89.997721, 0.711262);">
                        <img src="/templates/asmaraloka/header-1.webp" class="animation__flower-invert" alt="Header Flower">
                    </div>
                    {{-- 7. header-4 Left --}}
                    <div class="sekar-decor-item" style="width: 415px; height: 405px; transform: matrix(0.36506, 0, 0, 0.364815, 95.829027, 87.147248);">
                        <img src="/templates/asmaraloka/header-4.webp" class="animation__flower" alt="Header Flower">
                    </div>
                    {{-- 8. header-4 Right --}}
                    <div class="sekar-decor-item" style="width: 415px; height: 405px; transform: matrix(1, 0, 0, 1, 554, 87) matrix(-0.36506, 0, 0, 0.364815, 152.489644, 0.147248);">
                        <img src="/templates/asmaraloka/header-4.webp" class="animation__flower-invert" alt="Header Flower">
                    </div>
                    {{-- 9. Center Chandelier (Lampu Gantung Mewah) --}}
                    <div class="sekar-decor-item" style="width: 176px; height: 232px; transform: translate(320px, 0px);">
                        <img src="/templates/asmaraloka/chandelier.webp" class="animation__chandelier" alt="Chandelier Lampu">
                    </div>
                </div>
            </div>

            {{-- ── SECTION 1: HEADER & QUOTE ───────────────────────────────── --}}
            <section class="intro-section reveal" id="introSection">
            <div class="intro-guest-box">
                <p class="intro-guest-label">Kepada Bapak/Ibu/Saudara/i,</p>
                <p class="intro-guest-name" data-live="guest-name">{{ $guestName }}</p>
            </div>

            <div class="intro-couple-names" data-live="couple-title">
                {!! e($displayNames) !!}
            </div>
            @if($firstEvent?->event_date || $isDemoMode)
            <div class="intro-date-text">
                {{ \Carbon\Carbon::parse($firstEvent?->event_date ?? '2026-12-20')->translatedFormat('l, d F Y') }}
            </div>
            @endif

            @if($invitation->isSectionVisible('quote') && ($quoteTextDefault !== '' || $quoteRefDefault !== ''))
            <div class="intro-frame-wrap">
                <img src="/templates/asmaraloka/frame-welcome.webp" class="intro-frame-img" alt="Frame Welcome">
                <div class="intro-frame-quote">
                    <p data-live="quote-text">@if($quoteTextDefault !== '') "{{ $quoteTextDefault }}" @endif</p>
                    <p class="intro-frame-source" data-live="quote-ref">@if($quoteRefDefault !== '') ({{ trim($quoteRefDefault, '()') }}) @endif</p>
                </div>
            </div>
            @endif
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
            @if($brideCall !== '' || $brideFull !== '' || $bridePhoto !== '' || $isDemoMode)
            <div class="couple-card">
                @if($bridePhoto !== '')
                <div class="couple-frame-wrap">
                    <img src="{{ $bridePhoto }}"
                         class="couple-photo" data-live="bride-photo" alt="{{ $brideCall }}">
                    <div class="couple-frame-svg"></div>
                </div>
                @endif
                @if($brideCall !== '')<div class="couple-callname" data-live="bride-call">{{ $brideCall }}</div>@endif
                @if($brideFull !== '')<div class="couple-fullname" data-live="bride-full">{{ $brideFull }}</div>@endif
                @if($brideOrder !== '' || $brideParents !== '')
                <div class="couple-desc">
                    @if($brideOrder !== ''){{ $brideOrder }}<br>@endif
                    @if($brideParents !== '')<strong data-live="bride-parents">{{ $brideParents }}</strong>@endif
                </div>
                @endif
                @if($bride?->instagram)
                <a href="https://instagram.com/{{ $bride->instagram }}" target="_blank" class="couple-ig">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    {{ '@' . $bride->instagram }}
                </a>
                @endif
            </div>
            @endif

            @if(($brideCall !== '' || $brideFull !== '' || $isDemoMode) && ($groomCall !== '' || $groomFull !== '' || $isDemoMode))
            <div class="couple-ampersand">&</div>
            @endif

            {{-- Groom --}}
            @if($groomCall !== '' || $groomFull !== '' || $groomPhoto !== '' || $isDemoMode)
            <div class="couple-card">
                @if($groomPhoto !== '')
                <div class="couple-frame-wrap">
                    <img src="{{ $groomPhoto }}"
                         class="couple-photo" data-live="groom-photo" alt="{{ $groomCall }}">
                    <div class="couple-frame-svg"></div>
                </div>
                @endif
                @if($groomCall !== '')<div class="couple-callname" data-live="groom-call">{{ $groomCall }}</div>@endif
                @if($groomFull !== '')<div class="couple-fullname" data-live="groom-full">{{ $groomFull }}</div>@endif
                @if($groomOrder !== '' || $groomParents !== '')
                <div class="couple-desc">
                    @if($groomOrder !== ''){{ $groomOrder }}<br>@endif
                    @if($groomParents !== '')<strong data-live="groom-parents">{{ $groomParents }}</strong>@endif
                </div>
                @endif
                @if($groom?->instagram)
                <a href="https://instagram.com/{{ $groom->instagram }}" target="_blank" class="couple-ig">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    {{ '@' . $groom->instagram }}
                </a>
                @endif
            </div>
            @endif
        </section>

        {{-- ── SECTION 3: OUR LOVE STORY (Invitato Exact) ────────────────── --}}
        @if($invitation->isSectionVisible('love_story') && ($stories->isNotEmpty() || $isDemoMode))
        {{-- Spacer before Love Story (Invitato Exact) --}}
        <div class="sekar-story-spacer"></div>

        {{-- ── SECTION 3: OUR LOVE STORY (Invitato Exact) ────────────────── --}}
        <section class="sekar-story-section reveal" id="loveStorySection">
            {{-- Left Floating Leaf --}}
            <div class="story-leaf-left">
                <img src="/templates/asmaraloka/header-7.webp" class="story-leaf-img-l" alt="Decor Leaf">
            </div>

            {{-- Right Floating Leaf --}}
            <div class="story-leaf-right">
                <img src="/templates/asmaraloka/header-7.webp" class="story-leaf-img-r" alt="Decor Leaf">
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
                                <img src="/templates/asmaraloka/footer-4.webp" class="story-flower-img" alt="Flower Pin">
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
        @endif

        {{-- ── SECTION 4: SAVE THE DATE & COUNTDOWN (Invitato Exact) ──────── --}}
        @php
            $rawCountingBg = $invitation->cover_photo
                ?? ($galleries->where('media_type', 'image')->first()?->media_url ?? null);

            if ($rawCountingBg) {
                $countingBg = (str_starts_with($rawCountingBg, 'http://') || str_starts_with($rawCountingBg, 'https://') || str_starts_with($rawCountingBg, '/'))
                    ? $rawCountingBg
                    : \Illuminate\Support\Facades\Storage::url($rawCountingBg);
            } else {
                $countingBg = '/templates/asmaraloka/prewedding-desktop.jpg';
            }

            $firstEvt = $events->first();
            $evtDateStr = $firstEvt?->event_date ? \Carbon\Carbon::parse($firstEvt->event_date)->format('Y-m-d') : ($isDemoMode ? '2026-12-20' : '');
            $evtStartStr = $firstEvt?->start_time ? \Carbon\Carbon::parse($firstEvt->start_time)->format('H:i:s') : '08:00:00';
            $evtEndStr = $firstEvt?->end_time ? \Carbon\Carbon::parse($firstEvt->end_time)->format('H:i:s') : '12:00:00';
            $calDatesFormatted = $evtDateStr !== '' ? \Carbon\Carbon::parse($evtDateStr . ' ' . $evtStartStr)->format('Ymd\THis') . '/' . \Carbon\Carbon::parse($evtDateStr . ' ' . $evtEndStr)->format('Ymd\THis') : '';
            $calLocation = $firstEvt ? trim(($firstEvt->location_name ?? '') . ' ' . ($firstEvt->location_address ?? '')) : ($isDemoMode ? 'Masjid Agung Jawa Tengah, Semarang' : '');
        @endphp
        @if($invitation->isSectionVisible('countdown') && ($firstEvt?->event_date || $isDemoMode))
        <section class="sekar-save-date-section reveal" id="saveTheDateSection">
            {{-- Background Prewedding Couple Photo --}}
            <img src="{{ $countingBg }}" alt="{{ $invitation->title ?? 'Save The Date' }}" class="sekar-counting-bg">

            {{-- Gradient Overlays Matching Invitato --}}
            <div class="sekar-counting-overlay-top"></div>
            <div class="sekar-counting-overlay-soft"></div>

            {{-- Floating Elements: Title, Countdown & Calendar Button --}}
            <div class="sekar-counting-content">
                <h2 class="sekar-save-date-title">save the date</h2>

                <div class="sekar-counting-row" id="countdown">
                    <div class="sekar-counting-box">
                        <div class="sekar-counting-num" id="cdDays">00</div>
                        <div class="sekar-counting-lbl">Hari</div>
                    </div>
                    <div class="sekar-counting-box">
                        <div class="sekar-counting-num" id="cdHours">00</div>
                        <div class="sekar-counting-lbl">Jam</div>
                    </div>
                    <div class="sekar-counting-box">
                        <div class="sekar-counting-num" id="cdMins">00</div>
                        <div class="sekar-counting-lbl">Menit</div>
                    </div>
                    <div class="sekar-counting-box">
                        <div class="sekar-counting-num" id="cdSecs">00</div>
                        <div class="sekar-counting-lbl">Detik</div>
                    </div>
                </div>

                <div class="sekar-reminder-wrap">
                    <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text={{ urlencode($invitation->title ?? ($displayNames ?: 'Undangan Pernikahan')) }}&dates={{ $calDatesFormatted }}&location={{ urlencode($calLocation) }}"
                       target="_blank" rel="noopener noreferrer" class="sekar-reminder-btn">
                        Ingatkan Acara
                    </a>
                </div>
            </div>
        </section>
        @endif

        {{-- ── SECTION 5: WAKTU & TEMPAT ACARA (Invitato Exact) ───────────── --}}
        @if($events->isNotEmpty() || $isDemoMode)
        <section class="sekar-events-section" id="eventsSection">
            {{-- Sticky Gerbang Arch at Top --}}
            <div class="sekar-events-gate-sticky">
                <img src="/templates/asmaraloka/frame-wedding.webp" alt="Gerbang Pernikahan" class="sekar-events-gate-img">
            </div>

            {{-- Content Area for Akad Nikah & Resepsi --}}
            <div class="sekar-events-content">
                @if($events->isNotEmpty())
                    @foreach($events as $event)
                    <div class="sekar-event-block reveal">
                        @if(!$loop->first)
                        <p class="sekar-event-continued">Dilanjutkan dengan:</p>
                        @endif

                        <div class="sekar-event-icon-wrap">
                            <img src="{{ $loop->first ? '/templates/asmaraloka/icon-akad.webp' : '/templates/asmaraloka/icon-panggih.webp' }}"
                                 alt="{{ $event->title }}"
                                 style="width: {{ $loop->first ? '80px' : '100px' }};">
                        </div>

                        <h3 class="sekar-event-title">{{ strtolower($event->title) }}</h3>

                        <div class="sekar-event-datetime">
                            <p class="sekar-event-date">{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('l, d F Y') }}</p>
                            <p class="sekar-event-time">
                                {{ \Carbon\Carbon::parse($event->start_time)->format('H.i') }} - {{ $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('H.i') : 'Selesai' }} {{ $event->timezone ?? 'WIB' }}
                            </p>
                        </div>

                        @if($event->notes)
                        <p class="sekar-event-notes">{{ $event->notes }}</p>
                        @endif

                        <p class="sekar-event-venue">{{ $event->location_name }}</p>
                        <p class="sekar-event-address">{{ $event->location_address }}</p>

                        @if($event->dresscode)
                        <p class="sekar-event-dresscode">*) Dresscode <br> {{ $event->dresscode }}</p>
                        @endif

                        @if($event->google_maps_url)
                        <div class="sekar-event-btn-wrap">
                            <a href="{{ $event->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="sekar-event-btn">
                                Lihat Lokasi
                            </a>
                        </div>
                        @endif
                    </div>
                    @endforeach
                @else
                    {{-- Fallback Demo Data --}}
                    <div class="sekar-event-block reveal">
                        <div class="sekar-event-icon-wrap">
                            <img src="/templates/asmaraloka/icon-akad.webp" alt="Akad Nikah" style="width: 80px;">
                        </div>
                        <h3 class="sekar-event-title">akad nikah</h3>
                        <div class="sekar-event-datetime">
                            <p class="sekar-event-date">Minggu, 20 Desember 2026</p>
                            <p class="sekar-event-time">08.00 - 10.00 WIB</p>
                        </div>
                        <p class="sekar-event-venue">Masjid Agung Jawa Tengah</p>
                        <p class="sekar-event-address">Jl. Gajah Raya, Sambirejo, Kec. Gayamsari, Kota Semarang</p>
                        <div class="sekar-event-btn-wrap">
                            <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="sekar-event-btn">
                                Lihat Lokasi
                            </a>
                        </div>
                    </div>

                    <div class="sekar-event-block reveal">
                        <p class="sekar-event-continued">Dilanjutkan dengan:</p>
                        <div class="sekar-event-icon-wrap">
                            <img src="/templates/asmaraloka/icon-panggih.webp" alt="Resepsi" style="width: 100px;">
                        </div>
                        <h3 class="sekar-event-title">resepsi</h3>
                        <div class="sekar-event-datetime">
                            <p class="sekar-event-date">Minggu, 20 Desember 2026</p>
                            <p class="sekar-event-time">11.00 - 14.00 WIB</p>
                        </div>
                        <p class="sekar-event-venue">Grand Ballroom Hotel Ciputra Semarang</p>
                        <p class="sekar-event-address">Simpang Lima, Jl. KH Ahmad Dahlan No.2, Semarang</p>
                        <div class="sekar-event-btn-wrap">
                            <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="sekar-event-btn">
                                Lihat Lokasi
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Gedung / Wedding Castle at Bottom of the Section --}}
            <div class="sekar-events-castle">
                <img src="/templates/asmaraloka/frame-wedding-castle.webp" alt="Gedung Pernikahan" class="sekar-events-castle-img">
            </div>
        </section>
        @endif

        {{-- ── SECTION 6: GALERI FOTO ───────────────────────────────────── --}}
        @if($invitation->isSectionVisible('gallery') && ($galleries->isNotEmpty() || $isDemoMode))
        <section class="content-section">
            <div class="section-label">Dokumentasi</div>
            <h2 class="section-title">Galeri Momen</h2>
            <div class="section-divider">
                <div class="divider-bar"></div>
                <div class="divider-icon">♡</div>
                <div class="divider-bar"></div>
            </div>

            <div class="gallery-grid">
                @php
                    $imageGalleries = $galleries->filter(fn($g) => in_array($g->media_type, ['image', 'photo']) || empty($g->media_type));
                @endphp
                @if($imageGalleries->isNotEmpty())
                    @foreach($imageGalleries as $img)
                    @php
                        $imgUrl = (str_starts_with($img->media_url, 'http://') || str_starts_with($img->media_url, 'https://') || str_starts_with($img->media_url, '/'))
                            ? $img->media_url
                            : \Illuminate\Support\Facades\Storage::url($img->media_url);
                    @endphp
                    <div class="gallery-item" onclick="openPhotoModal('{{ $imgUrl }}')">
                        <img src="{{ $imgUrl }}" alt="Galeri" loading="lazy" decoding="async">
                    </div>
                    @endforeach
                @else
                    <div class="gallery-item" onclick="openPhotoModal('/templates/asmaraloka/gallery-2.jpg')">
                        <img src="/templates/asmaraloka/gallery-2.jpg" alt="Gallery 1" loading="lazy" decoding="async">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/asmaraloka/gallery-3.jpg')">
                        <img src="/templates/asmaraloka/gallery-3.jpg" alt="Gallery 2" loading="lazy" decoding="async">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/asmaraloka/gallery-4.jpg')">
                        <img src="/templates/asmaraloka/gallery-4.jpg" alt="Gallery 3" loading="lazy" decoding="async">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/asmaraloka/gallery-5.jpg')">
                        <img src="/templates/asmaraloka/gallery-5.jpg" alt="Gallery 4" loading="lazy" decoding="async">
                    </div>
                @endif
            </div>
        </section>
        @endif

        {{-- ── SECTION 6B: WEDDING PHOTOBOOTH (Toggleable via Dashboard) ──── --}}
        @if($invitation->isSectionVisible('photobooth'))
        <section class="sekar-photobooth-section reveal" id="photoboothSection">
            <div class="section-label">Kenangan Interaktif</div>
            <h2 class="section-title">Wedding Photobooth</h2>
            <div class="section-divider">
                <div class="divider-bar"></div>
                <div class="divider-icon">✦</div>
                <div class="divider-bar"></div>
            </div>

            <div class="sekar-pb-card">
                <div class="sekar-pb-preview-strip" aria-hidden="true">
                    <div class="sekar-pb-preview-head">{{ $displayNames }}</div>
                    <div class="sekar-pb-preview-slots">
                        <div class="sekar-pb-preview-slot">
                            <img src="/templates/asmaraloka/gallery-2.jpg" alt="">
                        </div>
                        <div class="sekar-pb-preview-slot">
                            <img src="/templates/asmaraloka/gallery-3.jpg" alt="">
                        </div>
                        <div class="sekar-pb-preview-slot">
                            <img src="/templates/asmaraloka/gallery-4.jpg" alt="">
                        </div>
                    </div>
                    <div class="sekar-pb-preview-foot">Invitation by Ragnala</div>
                </div>

                <p class="sekar-pb-desc">
                    Abadikan momen spesialmu langsung dari kamera atau galeri HP dengan filter estetik &amp; bingkai resmi pernikahan <strong>{{ $displayNames }}</strong>.
                </p>

                <div class="sekar-pb-tags">
                    <span class="sekar-pb-tag">Single &amp; Photostrip 3-Pose</span>
                    <span class="sekar-pb-tag">5 Filter Warna</span>
                    <span class="sekar-pb-tag">Siap Unduh HD</span>
                </div>

                <button type="button" class="sekar-pb-launch-btn" id="pbOpenBtn" onclick="openPhotobooth()">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    Buka Wedding Photobooth
                </button>
            </div>
        </section>
        @endif

        {{-- ── SECTION 7: WEDDING VIDEO & LIVE STREAMING (Invitato Exact) ──────── --}}
        @php
            $resolveYoutube = function(?string $url) {
                if (empty($url)) return null;
                if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/\n\s]+/\S+/|(?:v|e(?:mbed)?|live)/|\S*?[?&]v=)|youtu\.be/)([a-zA-Z0-9_-]{11})%i', $url, $m)) {
                    $id = $m[1];
                    return [
                        'id' => $id,
                        'embed_url' => "https://www.youtube.com/embed/{$id}?rel=0&modestbranding=1",
                        'watch_url' => "https://www.youtube.com/watch?v={$id}"
                    ];
                }
                return null;
            };

            $customConfig = $invitation->custom_config ?? [];
            $videoItems = [];

            // 1. Prawedding (Prewedding Video)
            $rawPrewed = $customConfig['prewedding_video_url'] 
                ?? ($customConfig['youtube_url'] 
                ?? ($customConfig['video_url'] ?? null));
            
            $videoGalleries = $galleries->whereIn('media_type', ['video', 'youtube']);
            if (!$rawPrewed && $videoGalleries->isNotEmpty()) {
                $rawPrewed = $videoGalleries->first()->media_url;
            }

            $prewedData = $resolveYoutube($rawPrewed) ?? [
                'id' => '5qap5aO4i9A',
                'embed_url' => 'https://www.youtube.com/embed/5qap5aO4i9A?rel=0&modestbranding=1',
                'watch_url' => 'https://www.youtube.com/watch?v=5qap5aO4i9A'
            ];
            $videoItems['prewedding'] = [
                'key' => 'prewedding',
                'tab_label' => 'Prewedding Video',
                'title' => 'prewedding video',
                'desc' => 'Saksikan momen bahagia dan cerita perjalanan cinta kami:',
                'embed_url' => $prewedData['embed_url'],
                'watch_url' => $prewedData['watch_url']
            ];

            // 2. Siaran Langsung (Live Streaming)
            $rawLive = $customConfig['livestream_url'] 
                ?? ($customConfig['live_streaming_url'] 
                ?? ($customConfig['live_url'] ?? null));
            $liveData = $resolveYoutube($rawLive) ?? [
                'id' => '5qap5aO4i9A',
                'embed_url' => 'https://www.youtube.com/embed/5qap5aO4i9A?rel=0&modestbranding=1',
                'watch_url' => 'https://www.youtube.com/watch?v=5qap5aO4i9A'
            ];
            $videoItems['livestream'] = [
                'key' => 'livestream',
                'tab_label' => 'Siaran Langsung',
                'title' => 'siaran langsung',
                'desc' => 'Bagi keluarga dan sahabat yang belum dapat hadir secara langsung, silakan ikuti prosesi pernikahan kami melalui siaran langsung berikut:',
                'embed_url' => $liveData['embed_url'],
                'watch_url' => $liveData['watch_url']
            ];

            // 3. Highlight / Video Acara / Yang lainnya
            $rawHighlight = $customConfig['highlight_video_url'] 
                ?? ($customConfig['other_video_url'] ?? null);
            if ($rawHighlight && ($highlightData = $resolveYoutube($rawHighlight))) {
                $videoItems['highlight'] = [
                    'key' => 'highlight',
                    'tab_label' => 'Highlight Video',
                    'title' => 'highlight video',
                    'desc' => 'Cuplikan momen terindah perayaan kebahagiaan dan cinta kami bersama keluarga:',
                    'embed_url' => $highlightData['embed_url'],
                    'watch_url' => $highlightData['watch_url']
                ];
            }

            // 4. Tambahan video dari galeri jika ada
            $extraGalleries = $videoGalleries->slice($rawPrewed == null && $videoGalleries->isNotEmpty() ? 1 : 0);
            $gIdx = 1;
            foreach ($extraGalleries as $g) {
                if ($gRes = $resolveYoutube($g->media_url)) {
                    $gKey = 'gallery_video_' . $gIdx;
                    $videoItems[$gKey] = [
                        'key' => $gKey,
                        'tab_label' => $g->caption ?: ('Video ' . ($gIdx > 1 ? $gIdx : 'Dokumentasi')),
                        'title' => strtolower($g->caption ?: 'video dokumentasi'),
                        'desc' => 'Dokumentasi momen istimewa perjalanan cinta dan kebahagiaan kami:',
                        'embed_url' => $gRes['embed_url'],
                        'watch_url' => $gRes['watch_url']
                    ];
                    $gIdx++;
                }
            }

            // 5. Custom videos array from custom_config (jika ada input fleksibel lainnya)
            if (!empty($customConfig['videos']) && is_array($customConfig['videos'])) {
                foreach ($customConfig['videos'] as $vIdx => $vItem) {
                    if (!empty($vItem['url']) && ($vRes = $resolveYoutube($vItem['url']))) {
                        $vKey = 'custom_' . $vIdx;
                        $videoItems[$vKey] = [
                            'key' => $vKey,
                            'tab_label' => $vItem['tab_label'] ?? $vItem['title'] ?? ('Video ' . ($vIdx + 1)),
                            'title' => strtolower($vItem['title'] ?? 'video dokumentasi'),
                            'desc' => $vItem['desc'] ?? 'Saksikan momen bahagia dan cerita perjalanan cinta kami:',
                            'embed_url' => $vRes['embed_url'],
                            'watch_url' => $vRes['watch_url']
                        ];
                    }
                }
            }

            $firstKey = array_key_first($videoItems);
            $initialVideo = $videoItems[$firstKey];
        @endphp
        <section class="sekar-video-section reveal" id="videoSection">
            <div class="section-label">Video Dokumentasi</div>
            <h2 class="sekar-video-title" id="videoSectionTitle">{{ $initialVideo['title'] }}</h2>
            <p class="sekar-video-subtitle" id="videoSectionDesc">
                {{ $initialVideo['desc'] }}
            </p>

            {{-- Mode Switcher Tabs (Prewedding Video, Siaran Langsung, atau Lainnya) --}}
            @if (count($videoItems) > 1)
                <div class="sekar-video-tabs">
                    @foreach ($videoItems as $k => $v)
                        <button type="button" 
                                class="sekar-video-tab-btn {{ $k === $firstKey ? 'active' : '' }}" 
                                data-video-key="{{ $k }}" 
                                onclick="switchVideoTab('{{ $k }}')">
                            {{ $v['tab_label'] }}
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- Video Frame Wrapper with Invitato Floral Corner Accents --}}
            <div class="sekar-video-frame-wrap">
                <img src="/templates/asmaraloka/header-2.webp" class="sekar-video-corner-flower-tl animation__flower" alt="Flower Accent">
                <img src="/templates/asmaraloka/footer-2.webp" class="sekar-video-corner-flower-bl animation__flower" alt="Flower Accent">
                <img src="/templates/asmaraloka/footer-1.webp" class="sekar-video-corner-flower-br animation__flower" alt="Flower Accent">

                <div class="sekar-video-player-box">
                    <iframe id="sekarYoutubeIframe"
                            src="{{ $initialVideo['embed_url'] }}"
                            title="Wedding Video"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                            loading="lazy">
                    </iframe>
                </div>
            </div>

            {{-- Helpful fallback button linking directly to YouTube --}}
            <p class="sekar-video-help">
                Jika Anda mengalami kendala saat memutar video di atas, silakan tonton langsung melalui YouTube:
            </p>
            <div style="margin-top: 10px;">
                <a id="btnOpenYoutube"
                   href="{{ $initialVideo['watch_url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="sekar-youtube-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    Buka via YouTube
                </a>
            </div>
        </section>

        {{-- ── SECTION 8: WEDDING GIFT ──────────────────────────────────── --}}
        @if($invitation->isSectionVisible('gift') && ($gifts->isNotEmpty() || $isDemoMode))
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
                @elseif($isDemoMode)
                    <div class="gift-card">
                        <div class="gift-bank-title">Bank BCA</div>
                        <div class="gift-number">1234567890</div>
                        <div class="gift-holder">a.n. Kaesang Pangarep</div>
                        <button type="button" class="copy-btn" onclick="copyText('1234567890', this)">📋 Salin Nomor Rekening</button>
                    </div>
                    <div class="gift-card">
                        <div class="gift-bank-title">Bank Mandiri</div>
                        <div class="gift-number">9876543210123</div>
                        <div class="gift-holder">a.n. Erina Sofia Gudono</div>
                        <button type="button" class="copy-btn" onclick="copyText('9876543210123', this)">📋 Salin Nomor Rekening</button>
                    </div>
                @endif
            </div>

            {{-- Physical Gift Content --}}
            <div id="giftPhysicalContent" style="display:none;">
                @php
                    $physGift = $gifts->where('gift_type', 'physical_address')->first();
                    $recvName = $physGift?->receiver_name ?: $displayNames;
                    $physAddr = $physGift?->physical_address ?: ($isDemoMode ? 'Jl. Laksda Adisucipto No.81, Sleman, D.I. Yogyakarta (Kediaman Kaesang & Erina)' : '');
                @endphp
                @if($physAddr !== '')
                <div class="gift-card">
                    <div class="gift-bank-title">Alamat Pengiriman Kado</div>
                    <p style="font-size:0.84rem;color:#333;margin:10px 0;line-height:1.6;">
                        <strong>Penerima:</strong> {{ $recvName }}<br>
                        <strong>Alamat:</strong> {{ $physAddr }}
                    </p>
                    <button type="button" class="copy-btn" onclick="copyText('{{ addslashes($physAddr) }}', this)">
                        📋 Salin Alamat Pengiriman
                    </button>
                </div>
                @endif
            </div>
        </section>
        @endif

        {{-- ── SECTION 8: RSVP & WISHES (Invitato Exact) ─────────────────── --}}
        @php
            $wishesData = $wishes->map(function($w) {
                return [
                    'id' => $w->id,
                    'name' => e($w->sender_name),
                    'message' => e($w->message),
                    'is_pinned' => (bool)$w->is_pinned,
                    'time' => $w->created_at ? $w->created_at->diffForHumans() : 'Baru saja',
                ];
            })->values();

            if ($wishesData->isEmpty() && $isDemoMode) {
                $wishesData = collect([
                    [
                        'id' => 1,
                        'name' => 'Dimas & Keluarga',
                        'message' => "Barakallahu lakuma wa baraka alaikuma wa jama'a bainakuma fii khoir. Selamat menempuh hidup baru Kaesang & Erina!",
                        'is_pinned' => true,
                        'time' => '1 hari lalu'
                    ],
                    [
                        'id' => 2,
                        'name' => 'Sarah Amalia',
                        'message' => "MasyaAllah, lancar sampai hari H ya Mbak Erina & Mas Kaesang! Semoga menjadi keluarga yang sakinah mawaddah warahmah. 🤍",
                        'is_pinned' => false,
                        'time' => '2 hari lalu'
                    ],
                    [
                        'id' => 3,
                        'name' => 'Bambang & Ratih',
                        'message' => "Selamat untuk kedua mempelai dan keluarga besar. Semoga langgeng bahagia selalu sampai kakek nenek.",
                        'is_pinned' => false,
                        'time' => '3 hari lalu'
                    ],
                    [
                        'id' => 4,
                        'name' => 'Aditya Pratama',
                        'message' => "Happy wedding Kaesang & Erina! Selamat berbahagia dan sukses selalu dalam membina rumah tangga.",
                        'is_pinned' => false,
                        'time' => '4 hari lalu'
                    ],
                    [
                        'id' => 5,
                        'name' => 'Nadia Utami',
                        'message' => "Selamat Mbak Erina cantik! Semoga rumah tangganya senantiasa dipenuhi berkah dan cinta dari Allah SWT.",
                        'is_pinned' => false,
                        'time' => '5 hari lalu'
                    ],
                    [
                        'id' => 6,
                        'name' => 'Rizky Fadillah',
                        'message' => "Congrats Mas Kaesang bro! Semoga menjadi imam yang amanah dan keluarga yang sakinah selalu.",
                        'is_pinned' => false,
                        'time' => '6 hari lalu'
                    ]
                ]);
            }
        @endphp
        @if($invitation->isSectionVisible('rsvp') || $invitation->isSectionVisible('wishes'))
        <section class="sekar-rsvp-section reveal" id="rsvpSection">
            <h2 class="sekar-rsvp-title">rsvp &amp; ucapan</h2>
            <p class="sekar-rsvp-subtitle">
                Kami ingin mendengar kabar dari Anda! <br> Silakan isi konfirmasi di bawah ini:
            </p>

            @if($invitation->isSectionVisible('rsvp'))
            {{-- RSVP Framed Card with Invitato Border Image --}}
            <div class="sekar-rsvp-card">
                <div id="rsvpFormFields">
                    <div class="sekar-field-group">
                        <label class="sekar-field-label">Nama</label>
                        <input type="text" class="sekar-field-input" id="rsvpName" value="{{ $guest?->name ?? '' }}" placeholder="...">
                        <div class="sekar-field-helper">*) RSVP bersifat personal sehingga hanya bisa mengkonfirmasikan 1 nama tamu undangan saja</div>
                    </div>

                    <div class="sekar-field-group">
                        <label class="sekar-field-label">Apakah Anda akan hadir?</label>
                        <div class="sekar-attend-toggle-row">
                            <button type="button" id="btnAttendYes" class="sekar-attend-btn btn-attend-yes active" onclick="setAttendance('attending')">
                                Saya Akan Hadir
                            </button>
                            <button type="button" id="btnAttendNo" class="sekar-attend-btn btn-attend-no" onclick="setAttendance('not_attending')">
                                Tidak Bisa Hadir
                            </button>
                        </div>
                        <input type="hidden" id="rsvpAttendance" value="attending">
                    </div>

                    <div class="sekar-field-group" id="guestCountRow">
                        <label class="sekar-field-label">Berapa jumlah tamu yang akan hadir?</label>
                        <select class="sekar-field-select" id="rsvpGuests">
                            <option value="1">1 Orang</option>
                            <option value="2" selected>2 Orang</option>
                            @if(($guest?->max_seats ?? 2) > 2)
                                @for($i = 3; $i <= ($guest->max_seats ?? 5); $i++)
                                <option value="{{ $i }}">{{ $i }} Orang</option>
                                @endfor
                            @endif
                        </select>
                    </div>

                    <div class="sekar-field-group">
                        <label class="sekar-field-label">Pesan &amp; Doa untuk {{ ($brideCall || $groomCall) ? trim(implode(' & ', array_filter([$brideCall, $groomCall]))) : 'Mempelai' }}...</label>
                        <textarea class="sekar-field-textarea" id="wishMsg" rows="3" placeholder="..."></textarea>
                    </div>

                    <div style="text-align: center; margin-top: 24px;">
                        <button type="button" class="sekar-submit-btn" id="btnSubmitRsvp" onclick="sendRsvpAndWish()">
                            Kirim Konfirmasi
                        </button>
                    </div>
                </div>

                {{-- Success State --}}
                <div id="rsvpSuccessCard" style="display: none; text-align: center; padding: 20px 8px;">
                    <div style="font-family: 'Hatolie', cursive; font-size: 2.2rem; color: #636345; text-transform: lowercase; margin-bottom: 6px;">terima kasih</div>
                    <div style="font-family: 'Cambo', serif; font-size: 0.95rem; color: #636345; font-weight: 700; margin-bottom: 6px;">Terima kasih atas konfirmasi Anda!</div>
                    <p style="font-size: 0.82rem; color: #766963; margin-bottom: 20px; line-height: 1.5;">Formulir reservasi Anda berhasil dikirim.</p>
                    <button type="button" class="sekar-submit-btn" style="padding: 8px 24px; font-size: 0.78rem;" onclick="resetRsvpForm()">Ubah RSVP</button>
                </div>
            </div>
            @endif

            {{-- ── Wishes Wall (Scrollable & Paginated to prevent bloating height) ── --}}
            @if($invitation->isSectionVisible('wishes'))
            <div class="sekar-wishes-wrap">
                <div class="sekar-wishes-header">
                    <h3 class="sekar-wishes-title">Doa &amp; Ucapan</h3>
                    <p class="sekar-wishes-subtitle">
                        <span id="wishesCountDisplay">{{ count($wishesData) }}</span> doa &amp; ucapan tulus dari tamu undangan
                    </p>
                </div>

                {{-- Fixed height scrollable box --}}
                <div class="sekar-wishes-scroll-box" id="wishesScrollBox">
                    <div id="wishesListContainer">
                        {{-- Items injected dynamically via JS --}}
                    </div>
                </div>

                {{-- Pagination Navigation --}}
                <div class="sekar-pagination-bar" id="wishesPagination">
                    <button type="button" class="sekar-page-nav-btn" id="btnPrevPage" onclick="changeWishesPage(-1)">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        Sebelumnya
                    </button>
                    <div class="sekar-page-indicator">
                        Halaman <span id="currentPageNum">1</span> / <span id="totalPagesNum">1</span>
                    </div>
                    <button type="button" class="sekar-page-nav-btn" id="btnNextPage" onclick="changeWishesPage(1)">
                        Selanjutnya
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                </div>
            </div>
            @endif
        </section>
        @endif

        {{-- ── SECTION 9: ACCESS CARD / E-TICKET ─────────────────────────── --}}
        <section class="content-section section-ticket" style="background:rgba(255,255,255,0.45);">
            <div class="section-label">Kartu Undangan</div>
            <h2 class="section-title">Kartu Akses Masuk</h2>

            <div class="ticket-card">
                <div style="font-family:var(--font-serif);font-size:1.15rem;font-weight:700;color:#272421;" data-live="couple-title-reverse">
                    {{ $displayNames }}
                </div>
                <div style="font-size:0.75rem;color:var(--color-dark-muted);margin:4px 0 14px;">
                    {{ $firstEvent?->location_name ?? ($isDemoMode ? 'Grand Ballroom Hotel Ciputra' : '') }}
                </div>

                <div class="ticket-qr">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($guest?->code ?? 'DUMMY-P0001') }}"
                         alt="QR Code Tamu">
                </div>

                <div style="font-size:0.76rem;color:var(--color-dark-muted);">Tamu Terhormat:</div>
                <div style="font-family:var(--font-serif);font-size:1.1rem;font-weight:700;color:var(--color-gold-dark);margin-bottom:6px;" data-live="guest-name">
                    {{ $guestName }}
                </div>
                <div style="font-size:0.72rem;color:#78716c;letter-spacing:0.1em;">
                    KODE: {{ $guest?->code ?? 'DUMMY-P0001' }}
                </div>
            </div>
        </section>

            {{-- ── BOTTOM STICKY LUSH FLORAL GARDEN (Invitato Exact) ── --}}
            <div class="sekar-sticky-decor-bottom" id="sekarStickyBottom">
                <div class="sekar-sticky-decor-canvas bottom">
                    {{-- 1. footer-3 --}}
                    <div class="sekar-decor-item" style="width: 596px; height: 487px; transform: matrix(0.317114, 0, 0, 0.317248, 25.60319, 1202.734781);">
                        <img src="/templates/asmaraloka/footer-3.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                    {{-- 2. footer-11 --}}
                    <div class="sekar-decor-item" style="width: 368px; height: 323px; transform: matrix(0.505435, 0, 0, 0.50387, 69.225943, 1306.792595);">
                        <img src="/templates/asmaraloka/footer-11.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                    {{-- 3. footer-7 --}}
                    <div class="sekar-decor-item" style="width: 341px; height: 327px; transform: matrix(0.184447, -0.243809, 0.243273, 0.184041, 140.185715, 1318.162046);">
                        <img src="/templates/asmaraloka/footer-7.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                    {{-- 4. footer-10 --}}
                    <div class="sekar-decor-item" style="width: 230px; height: 240px; transform: matrix(0.446739, 0, 0, 0.446875, 120.192533, 1305.371235);">
                        <img src="/templates/asmaraloka/footer-10.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                    {{-- 5. footer-8 --}}
                    <div class="sekar-decor-item" style="width: 513px; height: 506px; transform: matrix(0.442982, 0, 0, 0.443182, 222.980711, 1264.238774);">
                        <img src="/templates/asmaraloka/footer-8.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                    {{-- 6. footer-9 --}}
                    <div class="sekar-decor-item" style="width: 344px; height: 262px; transform: matrix(0.490552, 0, 0, 0.489504, 328.15168, 1199.412524);">
                        <img src="/templates/asmaraloka/footer-9.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                    {{-- 7. footer-10 Invert --}}
                    <div class="sekar-decor-item" style="width: 230px; height: 240px; transform: matrix(0.557609, 0, 0, 0.559375, 412.575198, 1254.267519);">
                        <img src="/templates/asmaraloka/footer-10.webp" class="animation__flower-invert" alt="Footer Flower">
                    </div>
                    {{-- 8. footer-11 Invert --}}
                    <div class="sekar-decor-item" style="width: 368px; height: 322px; transform: matrix(0.531929, 0, 0, 0.531056, 392.436577, 1302.726673);">
                        <img src="/templates/asmaraloka/footer-11.webp" class="animation__flower-invert" alt="Footer Flower">
                    </div>
                    {{-- 9. footer-13 Invert --}}
                    <div class="sekar-decor-item" style="width: 684px; height: 822px; transform: matrix(0.452851, 0, 0, 0.452555, 576.28432, 1176.263355);">
                        <img src="/templates/asmaraloka/footer-13.webp" class="animation__flower-invert" alt="Footer Flower">
                    </div>
                    {{-- 10. footer-12 Invert --}}
                    <div class="sekar-decor-item" style="width: 346px; height: 355px; transform: matrix(0.492052, 0, 0, 0.492253, 542.862283, 1328.011161);">
                        <img src="/templates/asmaraloka/footer-12.webp" class="animation__flower-invert" alt="Footer Flower">
                    </div>
                    {{-- 11. footer-17 Invert --}}
                    <div class="sekar-decor-item" style="width: 315px; height: 361px; transform: matrix(0.383333, 0, 0, 0.382271, 706.493165, 1107.152812);">
                        <img src="/templates/asmaraloka/footer-17.webp" class="animation__flower-invert" alt="Footer Flower">
                    </div>
                    {{-- 12. footer-15 Invert --}}
                    <div class="sekar-decor-item" style="width: 557px; height: 512px; transform: matrix(0.342011, 0, 0, 0.341309, 635.887883, 1117.721595);">
                        <img src="/templates/asmaraloka/footer-15.webp" class="animation__flower-invert" alt="Footer Flower">
                    </div>
                    {{-- 13. footer-14 Invert --}}
                    <div class="sekar-decor-item" style="width: 188px; height: 210px; transform: matrix(0.726064, 0, 0, 0.725, 685.103455, 1205.170195);">
                        <img src="/templates/asmaraloka/footer-14.webp" class="animation__flower-invert" alt="Footer Flower">
                    </div>
                    {{-- 14. footer-16 Invert --}}
                    <div class="sekar-decor-item" style="width: 300px; height: 216px; transform: matrix(0.38, 0, 0, 0.378472, 542.862283, 1127.705289);">
                        <img src="/templates/asmaraloka/footer-16.webp" class="animation__flower-invert" alt="Footer Flower">
                    </div>
                    {{-- 15. footer-1 --}}
                    <div class="sekar-decor-item" style="width: 327px; height: 341px; transform: matrix(0.499067, 0.215427, -0.216171, 0.50079, 14.366374, 1089.282483);">
                        <img src="/templates/asmaraloka/footer-1.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                    {{-- 16. footer-2 --}}
                    <div class="sekar-decor-item" style="width: 338px; height: 661px; transform: matrix(0.328402, 0, 0, 0.327912, -15.186015, 1192.187445);">
                        <img src="/templates/asmaraloka/footer-2.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                    {{-- 17. footer-4 --}}
                    <div class="sekar-decor-item" style="width: 259px; height: 212px; transform: matrix(0.625483, 0, 0, 0.626179, -21.579941, 1322.107257);">
                        <img src="/templates/asmaraloka/footer-4.webp" class="animation__flower" alt="Footer Flower">
                    </div>
                </div>
            </div>

        </div>{{-- /sekar-sections-wrapper --}}
        <footer class="sekar-footer">
            <div class="footer-title">Terima Kasih</div>
            <p style="font-size:0.85rem;color:#a8a29e;margin-bottom:12px;">
                Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.
            </p>
            <div class="footer-music-credit">
                Song by: Lelo Ledung — KHP Kridhamardawa Karaton Ngayogyakarta Hadiningrat
            </div>
        </footer>

        {{-- ── GLOBAL BERKAHBAHAGIA INVITATION FOOTER ───────────────── --}}
        <x-invitation-footer theme="asmaraloka" />

    </div>{{-- /sekar-main-container --}}

</div>{{-- /sekar-layout --}}

{{-- ── GATE COVER: di luar layout, fixed ke viewport (Invitato Exact) ── --}}
<div class="sekar-gate" id="openingGate">
    {{-- 1. Flying Birds --}}
    <div class="gate-birds-wrap">
        <div class="gbird" style="top: 10%; animation-duration: 13s; animation-delay: 0.8s;">
            <img src="/templates/asmaraloka/bird-cover-1.webp" class="animation__bird-bob" style="width: min(6vw, 30px); animation-duration: 0.7s; animation-delay: 0s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 17%; animation-duration: 13s; animation-delay: 2.2s;">
            <img src="/templates/asmaraloka/bird-cover-3.webp" class="animation__bird-bob" style="width: min(7vw, 34px); animation-duration: 0.65s; animation-delay: -0.4s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 24%; animation-duration: 13s; animation-delay: 4.5s;">
            <img src="/templates/asmaraloka/bird-cover-2.webp" class="animation__bird-bob" style="width: min(8vw, 40px); animation-duration: 0.8s; animation-delay: -0.2s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 6%; animation-duration: 13s; animation-delay: 6.5s;">
            <img src="/templates/asmaraloka/bird-cover-1.webp" class="animation__bird-bob" style="width: min(5.5vw, 28px); animation-duration: 0.6s; animation-delay: -0.3s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 32%; animation-duration: 13s; animation-delay: 8.5s;">
            <img src="/templates/asmaraloka/bird-cover-4.webp" class="animation__bird-bob" style="width: min(5.2vw, 26px); animation-duration: 0.85s; animation-delay: -0.1s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 40%; animation-duration: 13s; animation-delay: 10.5s;">
            <img src="/templates/asmaraloka/bird-cover-2.webp" class="animation__bird-bob" style="width: min(6vw, 30px); animation-duration: 0.75s; animation-delay: -0.15s;" alt="Bird">
        </div>
        <div class="gbird" style="top: 46%; animation-duration: 13s; animation-delay: 12s;">
            <img src="/templates/asmaraloka/bird-cover-3.webp" class="animation__bird-bob" style="width: min(5vw, 25px); animation-duration: 0.7s; animation-delay: -0.35s;" alt="Bird">
        </div>
    </div>

    {{-- 2. Top Soft Gradient Overlay --}}
    <div class="gate-gradient-top"></div>

    {{-- 3. Top Floral Frame (header-3, header-2, header-1, header-4) --}}
    <div class="gate-top-frame">
        <div class="gate-top-frame-inner">
            <div class="gtf-h3-l"><img src="/templates/asmaraloka/header-3.webp" class="animation__flower flower-item" alt="Flower"></div>
            <div class="gtf-h3-r"><img src="/templates/asmaraloka/header-3.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
            <div class="gtf-h2-l"><img src="/templates/asmaraloka/header-2.webp" class="animation__flower flower-item" alt="Flower"></div>
            <div class="gtf-h2-r"><img src="/templates/asmaraloka/header-2.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
            <div class="gtf-h1-l"><img src="/templates/asmaraloka/header-1.webp" class="animation__flower flower-item" alt="Flower"></div>
            <div class="gtf-h1-r"><img src="/templates/asmaraloka/header-1.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
            <div class="gtf-h4-l"><img src="/templates/asmaraloka/header-4.webp" class="animation__flower flower-item" alt="Flower"></div>
            <div class="gtf-h4-r"><img src="/templates/asmaraloka/header-4.webp" class="animation__flower-invert flower-item" alt="Flower"></div>
        </div>
    </div>

    {{-- 4. Castle / Landscape Illustration --}}
    <img src="/templates/asmaraloka/bg-header-1.webp" class="gate-castle-img" alt="Wedding Castle">

    {{-- 5. Mid-level Florals & Janur Ornaments --}}
    <div class="gate-mid-flower-l">
        <img src="/templates/asmaraloka/header-6.webp" class="animation__flower flower-item" alt="Flower Left">
    </div>
    <div class="gate-mid-flower-r">
        <img src="/templates/asmaraloka/header-6.webp" class="animation__flower-flipped flower-item" alt="Flower Right">
    </div>
    <div class="gate-mid-leaf-l">
        <img src="/templates/asmaraloka/header-7.webp" class="animation__flower-cover-left flower-item" alt="Leaf Left">
    </div>
    <div class="gate-mid-leaf-r">
        <img src="/templates/asmaraloka/header-7.webp" class="animation__flower-cover-right flower-item" alt="Leaf Right">
    </div>
    <div class="gate-mid-janur-l">
        <img src="/templates/asmaraloka/asset-janur-left.webp" class="animation__flower flower-item" alt="Janur Left">
    </div>
    <div class="gate-mid-janur-r">
        <img src="/templates/asmaraloka/asset-janur-right.webp" class="animation__flower-invert flower-item" alt="Janur Right">
    </div>

    {{-- 6. Gate Titles & Buka Undangan Button --}}
    <div class="gate-titles-wrap">
        <p class="gate-title-sublabel">{{ $displayLabel }}</p>
        <p class="gate-title-names" data-live="couple-title">{!! e($displayNames) !!}</p>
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
            <div class="gbf-3"><img src="/templates/asmaraloka/footer-3.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-11"><img src="/templates/asmaraloka/footer-11.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-7"><img src="/templates/asmaraloka/footer-7.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-10"><img src="/templates/asmaraloka/footer-10.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-8"><img src="/templates/asmaraloka/footer-8.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-9"><img src="/templates/asmaraloka/footer-9.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-10-inv"><img src="/templates/asmaraloka/footer-10.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-11-inv"><img src="/templates/asmaraloka/footer-11.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-13-inv"><img src="/templates/asmaraloka/footer-13.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-12-inv"><img src="/templates/asmaraloka/footer-12.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-17-inv"><img src="/templates/asmaraloka/footer-17.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-15-inv"><img src="/templates/asmaraloka/footer-15.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-14-inv"><img src="/templates/asmaraloka/footer-14.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-16-inv"><img src="/templates/asmaraloka/footer-16.webp" class="animation__flower-invert flower-item" alt="Footer Flower"></div>
            <div class="gbf-1"><img src="/templates/asmaraloka/footer-1.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-2"><img src="/templates/asmaraloka/footer-2.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
            <div class="gbf-4"><img src="/templates/asmaraloka/footer-4.webp" class="animation__flower flower-item" alt="Footer Flower"></div>
        </div>
    </div>
</div>

{{-- ── FLOATING MUSIC PLAYER ─────────────────────────────────────────── --}}
<audio id="bgMusic" src="{{ $invitation->music_url ?? '/templates/asmaraloka/bg-sound.mp3' }}" loop preload="none"></audio>
<div class="music-widget" id="musicWidget" onclick="toggleAudio()" title="Musik">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>
</div>

{{-- FLOATING STUDIO KREASI BUTTON (MOBILE ONLY) --}}
<button id="btnMobileStudioKreasi" type="button" class="mobile-kreasi-pill" title="Studio Kreasi" aria-label="Buka Studio Kreasi Simulasi Undangan">
    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
    </svg>
    <span>Studio Kreasi</span>
</button>

{{-- ═════════════════════════════════════════════════════════════════════ --}}
{{-- STUDIO KREASI (LIVE PLAYGROUND CUSTOMIZER / CLIENT-SIDE SANDBOX)       --}}
{{-- ═════════════════════════════════════════════════════════════════════ --}}
<div id="kreasiBackdrop" class="studio-kreasi-backdrop" aria-hidden="true"></div>

<aside id="kreasiPanel" class="studio-kreasi-panel" aria-label="Studio Kreasi Simulasi Undangan" role="dialog" aria-modal="true" aria-hidden="true">
    <div class="kreasi-header">
        <div>
            <span class="kreasi-badge">Simulasi Interaktif</span>
            <h2 class="kreasi-title">Studio Kreasi</h2>
            <p class="kreasi-desc">Coba kustomisasi nama, teks &amp; foto pengantin secara langsung di browser tanpa menyimpan ke database.</p>
        </div>
        <button type="button" id="btnCloseKreasi" class="kreasi-close-btn" aria-label="Tutup Studio Kreasi">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <div class="kreasi-tabs" role="tablist">
        <button type="button" class="kreasi-tab-btn active" data-tab="tabMempelai" role="tab" aria-selected="true">Mempelai</button>
        <button type="button" class="kreasi-tab-btn" data-tab="tabFoto" role="tab" aria-selected="false">Foto</button>
        <button type="button" class="kreasi-tab-btn" data-tab="tabTamu" role="tab" aria-selected="false">Tamu &amp; Kutipan</button>
    </div>

    <div class="kreasi-body">
        <div id="tabMempelai" class="kreasi-tab-content active" role="tabpanel">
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
                <input type="text" id="skGroomParents" class="kreasi-input" placeholder="Ayah &amp; Ibu Pria" value="{{ $groomParents }}">
            </div>

            <div class="kreasi-group-title" style="margin-top: 22px;">Mempelai Wanita (Bride)</div>
            <div class="kreasi-field">
                <label for="skBrideCall" class="kreasi-label">Nama Panggilan Wanita</label>
                <input type="text" id="skBrideCall" class="kreasi-input" placeholder="Contoh: Erina" value="{{ $brideCall }}">
            </div>
            <div class="kreasi-field">
                <label for="skBrideFull" class="kreasi-label">Nama Lengkap &amp; Gelar Wanita</label>
                <input type="text" id="skBrideFull" class="kreasi-input" placeholder="Contoh: Erina Sofia Gudono, B.A., M.P.A." value="{{ $brideFull }}">
            </div>
            <div class="kreasi-field">
                <label for="skBrideParents" class="kreasi-label">Nama Orang Tua Wanita</label>
                <input type="text" id="skBrideParents" class="kreasi-input" placeholder="Ayah &amp; Ibu Wanita" value="{{ $brideParents }}">
            </div>
        </div>

        <div id="tabFoto" class="kreasi-tab-content" role="tabpanel" style="display: none;">
            <div class="kreasi-field">
                <label for="skGroomPhoto" class="kreasi-label">Ganti Foto Mempelai Pria</label>
                <input type="file" id="skGroomPhoto" accept="image/*" class="kreasi-input">
                <div class="kreasi-file-tip">Unggah foto dari perangkat Anda untuk melihat pratinjau avatar pria secara instan.</div>
            </div>

            <div class="kreasi-field" style="margin-top: 20px;">
                <label for="skBridePhoto" class="kreasi-label">Ganti Foto Mempelai Wanita</label>
                <input type="file" id="skBridePhoto" accept="image/*" class="kreasi-input">
                <div class="kreasi-file-tip">Unggah foto dari perangkat Anda untuk melihat pratinjau avatar wanita secara instan.</div>
            </div>

            <div class="kreasi-info-card">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Foto diproses langsung di memori browser Anda (tidak diunggah ke server / database).</span>
            </div>
        </div>

        <div id="tabTamu" class="kreasi-tab-content" role="tabpanel" style="display: none;">
            <div class="kreasi-field">
                <label for="skGuestName" class="kreasi-label">Nama Tamu Kehormatan</label>
                <input type="text" id="skGuestName" class="kreasi-input" placeholder="Contoh: Bapak Joko &amp; Ibu Iriana" value="{{ $guestName }}">
                <div class="kreasi-file-tip">Uji bagaimana nama tamu Anda tampil di undangan dan kartu akses masuk.</div>
            </div>

            <div class="kreasi-field" style="margin-top: 20px;">
                <label for="skQuoteText" class="kreasi-label">Kutipan Ayat / Doa</label>
                <textarea id="skQuoteText" rows="4" class="kreasi-input" style="height: auto; resize: vertical;">{{ $quoteTextDefault }}</textarea>
            </div>

            <div class="kreasi-field">
                <label for="skQuoteRef" class="kreasi-label">Referensi Kutipan</label>
                <input type="text" id="skQuoteRef" class="kreasi-input" placeholder="Contoh: QS. Ar-Rum: 21" value="{{ trim($quoteRefDefault, '()') }}">
            </div>
        </div>
    </div>

    <div class="kreasi-footer">
        <button type="button" id="btnResetKreasi" class="kreasi-btn-reset">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
            </svg>
            Reset Semula
        </button>
        <button type="button" id="btnApplyKreasi" class="kreasi-btn-apply">
            Tutup &amp; Lihat
        </button>
        <a href="{{ auth()->check() ? route('customer.invitations.create') : route('register') }}" class="kreasi-btn-order" target="_blank">
            Pakai Template Ini
        </a>
    </div>
</aside>

{{-- ── FLOATING DEMO PREVIEW BADGE (FOR VISITORS WITHOUT ACCOUNT) ────── --}}
@if(isset($isDemo) && $isDemo)
<div style="position:fixed;bottom:24px;left:50%;transform:translateX(-50%);z-index:9999;background:rgba(24,24,27,0.92);backdrop-filter:blur(14px);border:1px solid rgba(212,175,55,0.4);border-radius:9999px;padding:8px 14px 8px 18px;box-shadow:0 8px 32px rgba(0,0,0,0.45);display:flex;align-items:center;gap:14px;color:#fff;font-family:'Plus Jakarta Sans',sans-serif;max-width:92vw;">
    <div style="display:flex;align-items:center;gap:8px;">
        <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#10b981;box-shadow:0 0 8px #10b981;"></span>
        <span style="font-size:0.8rem;color:#e4e4e7;">Demo: <strong style="color:#fef08a;">{{ $template->name }}</strong></span>
        <span style="font-size:0.75rem;background:rgba(212,175,55,0.2);color:#fde047;padding:2px 8px;border-radius:12px;font-weight:600;">Rp {{ number_format($template->price, 0, ',', '.') }}</span>
    </div>
    <a href="{{ auth()->check() ? route('customer.invitations.create') : route('register') }}" style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#18181b;font-weight:700;font-size:0.78rem;padding:7px 16px;border-radius:9999px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:opacity .2s;" onmouseover="this.style.opacity='.9'" onmouseout="this.style.opacity='1'">
        Gunakan Template Ini ➔
    </a>
</div>
@endif

{{-- ── WEDDING PHOTOBOOTH NATIVE DIALOG ───────────────────────────────── --}}
@if($invitation->isSectionVisible('photobooth'))
<dialog id="pbDialog" aria-labelledby="pbDialogTitle" closedby="any">
    <div class="pb-header">
        <div class="pb-header-title-wrap">
            <div class="pb-header-eyebrow">Photobooth by Ragnala</div>
            <h1 id="pbDialogTitle" class="pb-header-title">{{ $displayNames }}</h1>
        </div>
        <button type="button" class="pb-close-btn" id="pbCloseBtn" onclick="closePhotobooth()" aria-label="Tutup Photobooth">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="pb-body">
        {{-- Mode Switcher --}}
        <div class="pb-mode-switch" role="group" aria-label="Pilih Format Photobooth">
            <button type="button" class="pb-mode-btn active" data-pb-mode="strip" onclick="setPhotoboothMode('strip')">
                Photostrip (3 Pose)
            </button>
            <button type="button" class="pb-mode-btn" data-pb-mode="single" onclick="setPhotoboothMode('single')">
                Single Frame (4:5)
            </button>
        </div>

        {{-- CAPTURE STAGE --}}
        <div id="pbCaptureStage">
            <div class="pb-stage-box mode-strip" id="pbStageBox">
                <video id="pbVideo" class="pb-video mirrored" autoplay playsinline muted></video>
                <div class="pb-camera-placeholder" id="pbCamPlaceholder" style="display:none;">
                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#d8c29d" stroke-width="1.6"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    <div id="pbCamMessage">Mengaktifkan kamera... atau unggah foto langsung dari galeri HP Anda.</div>
                    <button type="button" class="pb-chip-btn active" onclick="startPhotoboothCamera()">Coba Aktifkan Kamera</button>
                </div>
                <div class="pb-pose-pill" id="pbPosePill">Siap • Pose 1/3</div>
                <button type="button" class="pb-flip-btn" id="pbFlipBtn" onclick="flipPhotoboothCamera()" title="Ganti Kamera" aria-label="Ganti Kamera Depan atau Belakang">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                </button>
                <div class="pb-countdown-overlay" id="pbCountdown" aria-live="assertive">3</div>
                <div class="pb-flash-overlay" id="pbFlash"></div>
            </div>

            {{-- 3-Pose Slot Thumbnails (Strip Mode) --}}
            <div class="pb-strip-slots-bar" id="pbStripSlotsBar" style="margin-top: 10px;">
                <div class="pb-slot-thumb" id="pbSlot0">Pose 1</div>
                <div class="pb-slot-thumb" id="pbSlot1">Pose 2</div>
                <div class="pb-slot-thumb" id="pbSlot2">Pose 3</div>
            </div>
        </div>

        {{-- RESULT STAGE --}}
        <div id="pbResultStage" class="pb-result-wrap" style="display:none;">
            <canvas id="pbResultCanvas" class="pb-result-canvas"></canvas>
        </div>

        {{-- COLOR FILTER SELECTOR (Works live & on result) --}}
        <div>
            <div class="pb-control-label">Filter Warna</div>
            <div class="pb-pills-row" id="pbFilterRow">
                <button type="button" class="pb-chip-btn active" data-pb-filter="original" onclick="setPhotoboothFilter('original')">
                    <span class="pb-swatch" style="background:#f3efe6;"></span> Original
                </button>
                <button type="button" class="pb-chip-btn" data-pb-filter="royal_gold" onclick="setPhotoboothFilter('royal_gold')">
                    <span class="pb-swatch" style="background:#e5b963;"></span> Royal Gold
                </button>
                <button type="button" class="pb-chip-btn" data-pb-filter="vintage_film" onclick="setPhotoboothFilter('vintage_film')">
                    <span class="pb-swatch" style="background:#c59b76;"></span> Vintage Film
                </button>
                <button type="button" class="pb-chip-btn" data-pb-filter="classic_bw" onclick="setPhotoboothFilter('classic_bw')">
                    <span class="pb-swatch" style="background:linear-gradient(135deg,#111,#eee);"></span> Classic B&amp;W
                </button>
                <button type="button" class="pb-chip-btn" data-pb-filter="soft_cream" onclick="setPhotoboothFilter('soft_cream')">
                    <span class="pb-swatch" style="background:#fff5df;"></span> Soft Cream
                </button>
            </div>
        </div>

        {{-- FRAME THEME SELECTOR --}}
        <div>
            <div class="pb-control-label">Tema Bingkai Asmaraloka</div>
            <div class="pb-pills-row" id="pbThemeRow">
                <button type="button" class="pb-chip-btn active" data-pb-theme="ivory" onclick="setPhotoboothTheme('ivory')">
                    <span class="pb-swatch" style="background:#fff7ed;"></span> Ivory Floral
                </button>
                <button type="button" class="pb-chip-btn" data-pb-theme="olive" onclick="setPhotoboothTheme('olive')">
                    <span class="pb-swatch" style="background:#636345;"></span> Royal Olive
                </button>
                <button type="button" class="pb-chip-btn" data-pb-theme="velvet" onclick="setPhotoboothTheme('velvet')">
                    <span class="pb-swatch" style="background:#231f1c;"></span> Velvet Keraton
                </button>
            </div>
        </div>

        {{-- CAPTURE CONTROLS --}}
        <div class="pb-actions-bar" id="pbCaptureActions">
            <label class="pb-btn-secondary" for="pbFileInput" style="cursor:pointer;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                Upload Foto
            </label>
            <input type="file" id="pbFileInput" accept="image/*" multiple hidden onchange="handlePhotoboothUpload(event)">

            <button type="button" class="pb-shutter-btn" id="pbShutterBtn" onclick="triggerPhotoboothCapture()" aria-label="Ambil Foto">
                <span class="pb-shutter-inner"></span>
            </button>

            <button type="button" class="pb-btn-secondary" id="pbQuickFillBtn" onclick="duplicateCurrentSlotToStrip()" style="display:none;">
                Isi 3 Pose
            </button>
            <button type="button" class="pb-btn-secondary" id="pbTimerToggleBtn" onclick="togglePhotoboothTimer()">
                Timer: 3d
            </button>
        </div>

        {{-- RESULT CONTROLS --}}
        <div class="pb-actions-bar" id="pbResultActions" style="display:none;">
            <button type="button" class="pb-btn-secondary" onclick="resetPhotobooth(true)">
                Foto Ulang
            </button>
            <button type="button" class="pb-btn-secondary" id="pbShareBtn" onclick="sharePhotoboothResult()" style="display:none;">
                Bagikan
            </button>
            <button type="button" class="pb-btn-primary" onclick="downloadPhotoboothResult()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Simpan PNG
            </button>
        </div>

        <div class="pb-status-note" id="pbStatusNote">
            Tip: Jika akses kamera dibatasi di browser WhatsApp/IG, gunakan tombol <strong>Upload Foto</strong>.
        </div>
    </div>
</dialog>
@endif

<script>
    const SLUG = '{{ $invitation->slug }}';
    const GUEST_CODE = '{{ $guest?->code ?? "DUMMY-P0001" }}';
    const RSVP_URL = '{{ isset($isDemo) && $isDemo ? route("template.demo.rsvp", $invitation->slug) : route("invitation.rsvp", $invitation->slug) }}';
    const WISH_URL = '{{ isset($isDemo) && $isDemo ? route("template.demo.wish", $invitation->slug) : route("invitation.wish", $invitation->slug) }}';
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
        $targetDateStr = $firstEvent?->event_date ? \Carbon\Carbon::parse($firstEvent->event_date)->format('Y-m-d') : '2026-12-20';
        $targetTimeStr = $firstEvent?->start_time ? \Carbon\Carbon::parse($firstEvent->start_time)->format('H:i:s') : '08:00:00';
        $targetDate = $targetDateStr . 'T' . $targetTimeStr;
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

    // ── Attendance Toggle (Invitato Pill Buttons) ─────────────────────
    let currentAttendance = 'attending';
    function setAttendance(status) {
        currentAttendance = status;
        document.getElementById('rsvpAttendance').value = status;
        const btnYes = document.getElementById('btnAttendYes');
        const btnNo = document.getElementById('btnAttendNo');
        const guestRow = document.getElementById('guestCountRow');

        if (status === 'attending') {
            btnYes.classList.add('active');
            btnNo.classList.remove('active');
            if (guestRow) guestRow.style.display = 'block';
        } else {
            btnNo.classList.add('active');
            btnYes.classList.remove('active');
            if (guestRow) guestRow.style.display = 'none';
        }
    }

    function resetRsvpForm() {
        document.getElementById('rsvpSuccessCard').style.display = 'none';
        document.getElementById('rsvpFormFields').style.display = 'block';
    }

    // ── Wishes Wall: Scrollable & Paginated Logic ─────────────────────
    let wishesData = @json($wishesData);
    const pageSize = 3;
    let currentPage = 1;

    function renderWishesPage(page) {
        const totalPages = Math.ceil(wishesData.length / pageSize) || 1;
        if (page < 1) page = 1;
        if (page > totalPages) page = totalPages;
        currentPage = page;

        const container = document.getElementById('wishesListContainer');
        if (!container) return;
        container.innerHTML = '';

        const start = (page - 1) * pageSize;
        const end = start + pageSize;
        const pageItems = wishesData.slice(start, end);

        if (pageItems.length === 0) {
            container.innerHTML = '<div style="text-align: center; color: #8c827a; font-family: Cambo, serif; font-size: 0.82rem; padding: 24px;">Belum ada doa & ucapan. Jadilah yang pertama memberikan doa restu!</div>';
        } else {
            pageItems.forEach(item => {
                const card = document.createElement('div');
                card.className = 'sekar-wish-card';

                const header = document.createElement('div');
                header.className = 'sekar-wish-header';

                const nameWrap = document.createElement('div');
                nameWrap.style.display = 'flex';
                nameWrap.style.alignItems = 'center';
                nameWrap.style.gap = '6px';

                const sender = document.createElement('span');
                sender.className = 'sekar-wish-sender';
                sender.textContent = item.name;
                nameWrap.appendChild(sender);

                if (item.is_pinned) {
                    const pin = document.createElement('span');
                    pin.style.fontSize = '0.72rem';
                    pin.title = 'Disematkan';
                    pin.textContent = '📌';
                    nameWrap.appendChild(pin);
                }

                const time = document.createElement('span');
                time.className = 'sekar-wish-time';
                time.textContent = item.time || '';

                header.appendChild(nameWrap);
                header.appendChild(time);

                const msg = document.createElement('div');
                msg.className = 'sekar-wish-message';
                msg.textContent = item.message;

                card.appendChild(header);
                card.appendChild(msg);
                container.appendChild(card);
            });
        }

        // Update pagination numbers & buttons
        const currEl = document.getElementById('currentPageNum');
        const totEl = document.getElementById('totalPagesNum');
        const btnPrev = document.getElementById('btnPrevPage');
        const btnNext = document.getElementById('btnNextPage');
        const countDisplay = document.getElementById('wishesCountDisplay');

        if (currEl) currEl.textContent = currentPage;
        if (totEl) totEl.textContent = totalPages;
        if (countDisplay) countDisplay.textContent = wishesData.length;
        if (btnPrev) btnPrev.disabled = (currentPage === 1);
        if (btnNext) btnNext.disabled = (currentPage >= totalPages);

        // Scroll smoothly to top of wishes box
        const scrollBox = document.getElementById('wishesScrollBox');
        if (scrollBox) scrollBox.scrollTop = 0;
    }

    function changeWishesPage(delta) {
        renderWishesPage(currentPage + delta);
    }

    // Initialize wishes list
    renderWishesPage(1);

    // ── RSVP & Wishes Submission ──────────────────────────────────────
    async function sendRsvpAndWish() {
        const nameInput = document.getElementById('rsvpName');
        const name = nameInput.value.trim();
        const attendance = document.getElementById('rsvpAttendance').value;
        const totalGuests = parseInt(document.getElementById('rsvpGuests').value) || 1;
        const wishInput = document.getElementById('wishMsg');
        const message = wishInput.value.trim();
        const submitBtn = document.getElementById('btnSubmitRsvp');

        if (!name) {
            alert('Silakan masukkan nama Anda.');
            nameInput.focus();
            return;
        }

        submitBtn.disabled = true;
        const origBtnText = submitBtn.textContent;
        submitBtn.textContent = 'Mengirim...';

        try {
            // 1. Send RSVP to backend
            await fetch(RSVP_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    sender_name: name,
                    attendance_status: attendance,
                    total_guests: totalGuests,
                    notes: message || null,
                    guest_code: GUEST_CODE
                })
            });

            // 2. Send Wish if filled (min 5 chars)
            if (message.length >= 5) {
                await fetch(WISH_URL, {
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

                // Prepend new wish to list
                wishesData.unshift({
                    id: Date.now(),
                    name: name,
                    message: message,
                    is_pinned: false,
                    time: 'Baru saja'
                });

                // Re-render page 1
                currentPage = 1;
                renderWishesPage(1);
                wishInput.value = '';
            }

            // Display thank you confirmation state inside card
            document.getElementById('rsvpFormFields').style.display = 'none';
            document.getElementById('rsvpSuccessCard').style.display = 'block';

        } catch (e) {
            console.error('Error submitting RSVP/Wish:', e);
            alert('Terjadi kesalahan saat mengirim formulir. Silakan coba kembali.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = origBtnText;
        }
    }

    // Photo Modal (simple zoom)
    function openPhotoModal(src) {
        window.open(src, '_blank');
    }

    // ── Video & Live Streaming Tabs Switcher ──────────────────────────
    const videoItemsData = @json($videoItems);

    function switchVideoTab(key) {
        const item = videoItemsData[key];
        if (!item) return;

        // Toggle active button style
        document.querySelectorAll('.sekar-video-tab-btn').forEach(btn => {
            if (btn.getAttribute('data-video-key') === key) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });

        // Update section title and description
        const titleEl = document.getElementById('videoSectionTitle');
        const descEl = document.getElementById('videoSectionDesc');
        if (titleEl) titleEl.textContent = item.title;
        if (descEl) descEl.textContent = item.desc;

        // Update iframe video source
        const iframe = document.getElementById('sekarYoutubeIframe');
        if (iframe && iframe.getAttribute('src') !== item.embed_url) {
            iframe.src = item.embed_url;
        }

        // Update external youtube watch button
        const btnOpen = document.getElementById('btnOpenYoutube');
        if (btnOpen) {
            btnOpen.href = item.watch_url;
        }
    }

    // ── Sticky Decor Canvas Scaling (Invitato Exact 810px ratio) ──────
    function updateStickyDecorScale() {
        const container = document.getElementById('mainContainer');
        const width = container ? container.clientWidth : Math.min(window.innerWidth, 500);
        const scale = (width > 0 ? width : Math.min(window.innerWidth, 500)) / 810;
        document.documentElement.style.setProperty('--sekar-sticky-scale', scale);
    }
    window.addEventListener('resize', updateStickyDecorScale);
    window.addEventListener('load', updateStickyDecorScale);
    document.addEventListener('DOMContentLoaded', updateStickyDecorScale);
    updateStickyDecorScale();

    // ── WEDDING PHOTOBOOTH ENGINE (Client-Side Canvas & Camera) ────────
    @if($invitation->isSectionVisible('photobooth'))
    const PHOTOBOOTH_CONFIG = {
        coupleNames: @json($displayNames),
        eventDate: @json(\Carbon\Carbon::parse($firstEvent?->event_date ?? '2026-12-20')->translatedFormat('d F Y')),
        eventLocation: @json($firstEvent?->location_name ?? ($isDemoMode ? 'Grand Ballroom Hotel Ciputra' : '')),
        slug: @json($invitation->slug),
        customFrameUrl: @json($invitation->custom_config['photobooth_frame_url'] ?? null),
    };

    const PB_FILTERS = {
        original:     { css: 'none', label: 'Original' },
        royal_gold:   { css: 'sepia(0.28) saturate(1.24) contrast(1.06) brightness(1.04)', label: 'Royal Gold' },
        vintage_film: { css: 'sepia(0.36) contrast(0.94) brightness(1.03) saturate(0.84)', label: 'Vintage Film' },
        classic_bw:   { css: 'grayscale(1) contrast(1.18) brightness(1.02)', label: 'Classic B&W' },
        soft_cream:   { css: 'brightness(1.09) contrast(0.94) saturate(1.08)', label: 'Soft Cream' },
    };

    const PB_THEMES = {
        ivory: {
            bg: '#fff7ed',
            cardBorder: '#cfaa64',
            photoBorder: 'rgba(171, 142, 92, 0.55)',
            titleColor: '#636345',
            subColor: '#8c7347',
            watermarkBg: 'rgba(99, 99, 69, 0.1)',
            watermarkText: '#636345',
        },
        olive: {
            bg: '#56583c',
            cardBorder: '#d8c29d',
            photoBorder: 'rgba(216, 194, 157, 0.65)',
            titleColor: '#fff8ec',
            subColor: '#e8d4ad',
            watermarkBg: 'rgba(255, 248, 236, 0.12)',
            watermarkText: '#f5e6c8',
        },
        velvet: {
            bg: '#201c18',
            cardBorder: '#d6a850',
            photoBorder: 'rgba(214, 168, 80, 0.6)',
            titleColor: '#f8eedb',
            subColor: '#d6a850',
            watermarkBg: 'rgba(214, 168, 80, 0.14)',
            watermarkText: '#e6c989',
        },
    };

    const pbState = {
        mode: 'strip', // 'strip' | 'single'
        filter: 'original',
        theme: 'ivory',
        facingMode: 'user',
        timerEnabled: true,
        stream: null,
        photos: [],
        isCapturing: false,
        cancelSequence: false,
        assetsLoaded: false,
        decorTopImg: null,
        decorBottomImg: null,
        customFrameImg: null,
        canvasFilterSupported: null,
    };

    function supportsCanvasFilter() {
        if (pbState.canvasFilterSupported !== null) return pbState.canvasFilterSupported;
        try {
            const c = document.createElement('canvas');
            c.width = 2;
            c.height = 2;
            const ctx = c.getContext('2d');
            if (!ctx || typeof ctx.filter === 'undefined') {
                pbState.canvasFilterSupported = false;
                return false;
            }
            ctx.filter = 'grayscale(1)';
            ctx.fillStyle = '#ff0000';
            ctx.fillRect(0, 0, 2, 2);
            const data = ctx.getImageData(0, 0, 1, 1).data;
            pbState.canvasFilterSupported = (data[0] === data[1] && data[1] === data[2]);
        } catch (e) {
            pbState.canvasFilterSupported = false;
        }
        return pbState.canvasFilterSupported;
    }

    function loadPbImage(src) {
        return new Promise((resolve) => {
            if (!src) return resolve(null);
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = () => resolve(null);
            img.src = src;
        });
    }

    async function ensurePhotoboothAssets() {
        if (pbState.assetsLoaded) return;
        const [topImg, bottomImg, customImg] = await Promise.all([
            loadPbImage('/templates/asmaraloka/header-3.webp'),
            loadPbImage('/templates/asmaraloka/footer-3.webp'),
            PHOTOBOOTH_CONFIG.customFrameUrl ? loadPbImage(PHOTOBOOTH_CONFIG.customFrameUrl) : Promise.resolve(null),
        ]);
        pbState.decorTopImg = topImg;
        pbState.decorBottomImg = bottomImg;
        pbState.customFrameImg = customImg;
        pbState.assetsLoaded = true;
    }

    function setupPhotoboothDialogDismiss() {
        const dialog = document.getElementById('pbDialog');
        if (!dialog) return;

        dialog.addEventListener('close', () => {
            pbState.cancelSequence = true;
            pbState.isCapturing = false;
            stopPhotoboothCamera();
        });

        // Progressive enhancement light-dismiss fallback when closedBy is unsupported
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const outside = (e) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            let pressedOutside = false;
            dialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e); });
            dialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && outside(e)) dialog.close();
            });
        }
    }
    document.addEventListener('DOMContentLoaded', setupPhotoboothDialogDismiss);

    function openPhotobooth() {
        const dialog = document.getElementById('pbDialog');
        if (!dialog) return;
        if (!dialog.open) {
            dialog.showModal();
        }
        resetPhotobooth(true);
        ensurePhotoboothAssets();
    }

    function closePhotobooth() {
        const dialog = document.getElementById('pbDialog');
        if (dialog && dialog.open) {
            dialog.close();
        }
    }

    async function startPhotoboothCamera() {
        const video = document.getElementById('pbVideo');
        const placeholder = document.getElementById('pbCamPlaceholder');
        const msg = document.getElementById('pbCamMessage');
        const shutterBtn = document.getElementById('pbShutterBtn');
        const flipBtn = document.getElementById('pbFlipBtn');

        stopPhotoboothCamera();

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            if (video) video.style.display = 'none';
            if (placeholder) placeholder.style.display = 'flex';
            if (msg) msg.textContent = 'Kamera tidak tersedia di browser ini. Silakan unggah foto dari galeri HP Anda.';
            if (shutterBtn) shutterBtn.disabled = true;
            if (flipBtn) flipBtn.style.display = 'none';
            return;
        }

        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: pbState.facingMode,
                    width: { ideal: 1080 },
                    height: { ideal: 1440 },
                },
                audio: false,
            });
            pbState.stream = stream;
            if (video) {
                video.srcObject = stream;
                video.style.display = 'block';
                video.classList.toggle('mirrored', pbState.facingMode === 'user');
                applyVideoPreviewFilter();
                await video.play().catch(() => {});
            }
            if (placeholder) placeholder.style.display = 'none';
            if (shutterBtn) shutterBtn.disabled = false;
            if (flipBtn) flipBtn.style.display = 'inline-flex';
        } catch (err) {
            if (video) video.style.display = 'none';
            if (placeholder) placeholder.style.display = 'flex';
            if (msg) msg.textContent = 'Izin kamera dibatasi/ditolak. Gunakan tombol Upload Foto di bawah untuk membuat photobooth dari galeri.';
            if (shutterBtn) shutterBtn.disabled = true;
            if (flipBtn) flipBtn.style.display = 'none';
        }
    }

    function stopPhotoboothCamera() {
        if (pbState.stream) {
            pbState.stream.getTracks().forEach(track => track.stop());
            pbState.stream = null;
        }
        const video = document.getElementById('pbVideo');
        if (video) video.srcObject = null;
    }

    function flipPhotoboothCamera() {
        if (pbState.isCapturing) return;
        pbState.facingMode = pbState.facingMode === 'user' ? 'environment' : 'user';
        startPhotoboothCamera();
    }

    function setPhotoboothMode(mode) {
        if (pbState.isCapturing || pbState.mode === mode) return;
        pbState.mode = mode;

        document.querySelectorAll('[data-pb-mode]').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-pb-mode') === mode);
        });

        const stageBox = document.getElementById('pbStageBox');
        const slotsBar = document.getElementById('pbStripSlotsBar');
        const fileInput = document.getElementById('pbFileInput');
        if (stageBox) {
            stageBox.classList.toggle('mode-strip', mode === 'strip');
            stageBox.classList.toggle('mode-single', mode === 'single');
        }
        if (slotsBar) slotsBar.style.display = mode === 'strip' ? 'grid' : 'none';
        if (fileInput) fileInput.multiple = (mode === 'strip');

        const needed = mode === 'strip' ? 3 : 1;
        if (isResultVisible() && pbState.photos.length >= needed) {
            renderPhotoboothResult();
        } else {
            resetPhotobooth(true, pbState.photos.length > 0);
        }
    }

    function setPhotoboothFilter(filterKey) {
        pbState.filter = filterKey;
        document.querySelectorAll('[data-pb-filter]').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-pb-filter') === filterKey);
        });
        applyVideoPreviewFilter();
        if (isResultVisible()) {
            renderPhotoboothResult();
        }
    }

    function setPhotoboothTheme(themeKey) {
        pbState.theme = themeKey;
        document.querySelectorAll('[data-pb-theme]').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-pb-theme') === themeKey);
        });
        if (isResultVisible()) {
            renderPhotoboothResult();
        }
    }

    function togglePhotoboothTimer() {
        pbState.timerEnabled = !pbState.timerEnabled;
        const btn = document.getElementById('pbTimerToggleBtn');
        if (btn) btn.textContent = pbState.timerEnabled ? 'Timer: 3d' : 'Timer: Off';
    }

    function applyVideoPreviewFilter() {
        const video = document.getElementById('pbVideo');
        if (!video) return;
        const cfg = PB_FILTERS[pbState.filter] || PB_FILTERS.original;
        video.style.filter = cfg.css;
    }

    function isResultVisible() {
        const res = document.getElementById('pbResultStage');
        return res && res.style.display !== 'none';
    }

    function updateStripSlotsUI() {
        const slotsBar = document.getElementById('pbStripSlotsBar');
        const posePill = document.getElementById('pbPosePill');
        const quickFillBtn = document.getElementById('pbQuickFillBtn');
        const timerBtn = document.getElementById('pbTimerToggleBtn');
        const targetCount = pbState.mode === 'strip' ? 3 : 1;

        for (let i = 0; i < 3; i++) {
            const slotEl = document.getElementById('pbSlot' + i);
            if (!slotEl) continue;
            if (pbState.photos[i]) {
                slotEl.innerHTML = '';
                const img = document.createElement('img');
                img.src = pbState.photos[i].toDataURL('image/jpeg', 0.75);
                img.alt = 'Pose ' + (i + 1);
                slotEl.appendChild(img);
            } else {
                slotEl.textContent = 'Pose ' + (i + 1);
            }
        }

        if (posePill) {
            const current = Math.min(pbState.photos.length + 1, targetCount);
            posePill.textContent = pbState.mode === 'strip'
                ? `Siap • Pose ${current}/3`
                : 'Siap • Single Frame';
        }

        if (quickFillBtn && timerBtn) {
            const showQuickFill = pbState.mode === 'strip' && pbState.photos.length > 0 && pbState.photos.length < 3;
            quickFillBtn.style.display = showQuickFill ? 'inline-flex' : 'none';
            timerBtn.style.display = showQuickFill ? 'none' : 'inline-flex';
        }
        if (slotsBar) {
            slotsBar.style.display = pbState.mode === 'strip' ? 'grid' : 'none';
        }
    }

    function sleepMs(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    function triggerFlashEffect() {
        const flash = document.getElementById('pbFlash');
        if (!flash) return;
        flash.classList.add('flash');
        requestAnimationFrame(() => {
            setTimeout(() => flash.classList.remove('flash'), 60);
        });
    }

    async function runCountdown(seconds) {
        const el = document.getElementById('pbCountdown');
        if (!el || seconds <= 0) return true;
        el.classList.add('visible');
        for (let s = seconds; s >= 1; s--) {
            if (pbState.cancelSequence) {
                el.classList.remove('visible');
                return false;
            }
            el.textContent = String(s);
            await sleepMs(850);
        }
        el.classList.remove('visible');
        return !pbState.cancelSequence;
    }

    function captureVideoFrameRaw() {
        const video = document.getElementById('pbVideo');
        if (!video || !video.videoWidth || !video.videoHeight) return null;

        const c = document.createElement('canvas');
        c.width = video.videoWidth;
        c.height = video.videoHeight;
        const ctx = c.getContext('2d');
        if (!ctx) return null;

        if (pbState.facingMode === 'user') {
            ctx.translate(c.width, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(video, 0, 0, c.width, c.height);
        return c;
    }

    async function triggerPhotoboothCapture() {
        if (pbState.isCapturing || !pbState.stream) return;
        pbState.isCapturing = true;
        pbState.cancelSequence = false;

        const shutterBtn = document.getElementById('pbShutterBtn');
        const posePill = document.getElementById('pbPosePill');
        if (shutterBtn) shutterBtn.disabled = true;

        try {
            if (pbState.mode === 'single') {
                if (pbState.timerEnabled) {
                    const ok = await runCountdown(3);
                    if (!ok) return;
                }
                triggerFlashEffect();
                const frame = captureVideoFrameRaw();
                if (frame) {
                    pbState.photos = [frame];
                    await showPhotoboothResult();
                }
            } else {
                // Strip 3-Pose: capture remaining slots automatically
                while (pbState.photos.length < 3 && !pbState.cancelSequence) {
                    const poseIdx = pbState.photos.length + 1;
                    if (posePill) posePill.textContent = `Bersiap • Pose ${poseIdx}/3`;
                    const secs = pbState.timerEnabled ? (poseIdx === 1 ? 3 : 2) : 1;
                    const ok = await runCountdown(secs);
                    if (!ok) break;

                    triggerFlashEffect();
                    const frame = captureVideoFrameRaw();
                    if (frame) {
                        pbState.photos.push(frame);
                        updateStripSlotsUI();
                    }
                    if (pbState.photos.length < 3) {
                        await sleepMs(550);
                    }
                }
                if (pbState.photos.length >= 3 && !pbState.cancelSequence) {
                    await showPhotoboothResult();
                }
            }
        } finally {
            pbState.isCapturing = false;
            if (shutterBtn) shutterBtn.disabled = !pbState.stream;
        }
    }

    async function handlePhotoboothUpload(event) {
        const files = Array.from(event.target.files || []);
        event.target.value = '';
        if (!files.length) return;

        const maxNeeded = pbState.mode === 'strip' ? 3 : 1;
        const selected = files.slice(0, maxNeeded);

        for (const file of selected) {
            const url = URL.createObjectURL(file);
            const img = await loadPbImage(url);
            URL.revokeObjectURL(url);
            if (!img) continue;

            const c = document.createElement('canvas');
            c.width = img.naturalWidth || img.width;
            c.height = img.naturalHeight || img.height;
            const ctx = c.getContext('2d');
            if (ctx) {
                ctx.drawImage(img, 0, 0);
                if (pbState.mode === 'single') {
                    pbState.photos = [c];
                } else if (pbState.photos.length < 3) {
                    pbState.photos.push(c);
                }
            }
        }

        updateStripSlotsUI();
        if (pbState.photos.length >= maxNeeded) {
            await showPhotoboothResult();
        }
    }

    async function duplicateCurrentSlotToStrip() {
        if (pbState.mode !== 'strip' || !pbState.photos.length) return;
        const source = pbState.photos[0];
        while (pbState.photos.length < 3) {
            pbState.photos.push(source);
        }
        updateStripSlotsUI();
        await showPhotoboothResult();
    }

    async function showPhotoboothResult() {
        stopPhotoboothCamera();
        document.getElementById('pbCaptureStage').style.display = 'none';
        document.getElementById('pbCaptureActions').style.display = 'none';
        document.getElementById('pbResultStage').style.display = 'flex';
        document.getElementById('pbResultActions').style.display = 'flex';

        const shareBtn = document.getElementById('pbShareBtn');
        if (shareBtn) {
            shareBtn.style.display = (typeof navigator.share === 'function') ? 'inline-flex' : 'none';
        }
        const statusNote = document.getElementById('pbStatusNote');
        if (statusNote) {
            statusNote.innerHTML = 'Ganti <strong>Filter Warna</strong> atau <strong>Tema Bingkai</strong> di atas sebelum menyimpan PNG.';
        }

        await renderPhotoboothResult();
    }

    function resetPhotobooth(restartCam = true, keepPhotos = false) {
        pbState.cancelSequence = true;
        pbState.isCapturing = false;
        if (!keepPhotos) {
            pbState.photos = [];
        }

        document.getElementById('pbResultStage').style.display = 'none';
        document.getElementById('pbResultActions').style.display = 'none';
        document.getElementById('pbCaptureStage').style.display = 'block';
        document.getElementById('pbCaptureActions').style.display = 'flex';
        const countdown = document.getElementById('pbCountdown');
        if (countdown) countdown.classList.remove('visible');

        const statusNote = document.getElementById('pbStatusNote');
        if (statusNote) {
            statusNote.innerHTML = 'Tip: Jika akses kamera dibatasi di browser WhatsApp/IG, gunakan tombol <strong>Upload Foto</strong>.';
        }

        updateStripSlotsUI();
        if (restartCam) {
            startPhotoboothCamera();
        }
    }

    function applyPixelFilterFallback(ctx, w, h, filterKey) {
        if (filterKey === 'original') return;
        const imgData = ctx.getImageData(0, 0, w, h);
        const d = imgData.data;
        for (let i = 0; i < d.length; i += 4) {
            let r = d[i], g = d[i + 1], b = d[i + 2];
            if (filterKey === 'classic_bw') {
                const lum = 0.299 * r + 0.587 * g + 0.114 * b;
                const c = Math.min(255, Math.max(0, (lum - 128) * 1.18 + 132));
                r = g = b = c;
            } else if (filterKey === 'royal_gold') {
                r = Math.min(255, r * 1.09 + 10);
                g = Math.min(255, g * 1.03 + 4);
                b = Math.max(0, b * 0.86);
            } else if (filterKey === 'vintage_film') {
                const tr = 0.393 * r + 0.769 * g + 0.189 * b;
                const tg = 0.349 * r + 0.686 * g + 0.168 * b;
                const tb = 0.272 * r + 0.534 * g + 0.131 * b;
                r = Math.min(255, r * 0.62 + tr * 0.38 + 8);
                g = Math.min(255, g * 0.62 + tg * 0.38 + 6);
                b = Math.min(255, b * 0.62 + tb * 0.38 + 4);
            } else if (filterKey === 'soft_cream') {
                r = Math.min(255, r * 1.04 + 14);
                g = Math.min(255, g * 1.04 + 12);
                b = Math.min(255, b * 1.02 + 10);
            }
            d[i] = r; d[i + 1] = g; d[i + 2] = b;
        }
        ctx.putImageData(imgData, 0, 0);
    }

    function drawRoundedRectPath(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    function drawFilteredPhotoCover(targetCtx, srcCanvas, dx, dy, dw, dh, radius, filterKey) {
        const slotCanvas = document.createElement('canvas');
        slotCanvas.width = Math.round(dw);
        slotCanvas.height = Math.round(dh);
        const sctx = slotCanvas.getContext('2d');
        if (!sctx) return;

        const sw = srcCanvas.width;
        const sh = srcCanvas.height;
        const srcRatio = sw / sh;
        const dstRatio = dw / dh;

        let sx = 0, sy = 0, cw = sw, ch = sh;
        if (srcRatio > dstRatio) {
            cw = sh * dstRatio;
            sx = (sw - cw) / 2;
        } else {
            ch = sw / dstRatio;
            sy = (sh - ch) / 2;
        }

        const filterCfg = PB_FILTERS[filterKey] || PB_FILTERS.original;
        const useNativeFilter = supportsCanvasFilter();
        if (useNativeFilter) {
            sctx.filter = filterCfg.css;
        }
        sctx.drawImage(srcCanvas, sx, sy, cw, ch, 0, 0, slotCanvas.width, slotCanvas.height);
        if (useNativeFilter) {
            sctx.filter = 'none';
        } else {
            applyPixelFilterFallback(sctx, slotCanvas.width, slotCanvas.height, filterKey);
        }

        // Subtle warm vignette for Royal Gold / Vintage Film
        if (filterKey === 'royal_gold') {
            sctx.fillStyle = 'rgba(207, 170, 100, 0.08)';
            sctx.fillRect(0, 0, slotCanvas.width, slotCanvas.height);
        } else if (filterKey === 'vintage_film') {
            sctx.fillStyle = 'rgba(130, 96, 62, 0.08)';
            sctx.fillRect(0, 0, slotCanvas.width, slotCanvas.height);
        }

        targetCtx.save();
        drawRoundedRectPath(targetCtx, dx, dy, dw, dh, radius);
        targetCtx.clip();
        targetCtx.drawImage(slotCanvas, dx, dy, dw, dh);
        targetCtx.restore();
    }

    function drawRagnalaWatermark(ctx, W, y, theme) {
        const text = '✦  INVITATION BY RAGNALA';
        ctx.save();
        ctx.font = '600 18px "Montserrat", sans-serif';
        const metrics = ctx.measureText(text);
        const pillW = metrics.width + 44;
        const pillH = 34;
        const px = (W - pillW) / 2;

        drawRoundedRectPath(ctx, px, y - pillH / 2, pillW, pillH, 17);
        ctx.fillStyle = theme.watermarkBg;
        ctx.fill();
        ctx.lineWidth = 1;
        ctx.strokeStyle = theme.photoBorder;
        ctx.stroke();

        ctx.fillStyle = theme.watermarkText;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(text, W / 2, y + 1);
        ctx.restore();
    }

    async function renderPhotoboothResult() {
        await ensurePhotoboothAssets();
        if (document.fonts && document.fonts.ready) {
            await document.fonts.ready.catch(() => {});
        }

        const canvas = document.getElementById('pbResultCanvas');
        if (!canvas || !pbState.photos.length) return;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        const theme = PB_THEMES[pbState.theme] || PB_THEMES.ivory;
        const isStrip = pbState.mode === 'strip';
        const W = isStrip ? 900 : 1080;
        const H = isStrip ? 2100 : 1350;
        canvas.width = W;
        canvas.height = H;

        // Background
        ctx.fillStyle = theme.bg;
        ctx.fillRect(0, 0, W, H);

        // Subtle outer & inner border
        ctx.strokeStyle = theme.cardBorder;
        ctx.lineWidth = 4;
        ctx.strokeRect(24, 24, W - 48, H - 48);
        ctx.lineWidth = 1.5;
        ctx.globalAlpha = 0.45;
        ctx.strokeRect(36, 36, W - 72, H - 72);
        ctx.globalAlpha = 1;

        // Decorative Asmaraloka corner flowers
        if (pbState.decorTopImg) {
            ctx.save();
            ctx.globalAlpha = 0.85;
            ctx.drawImage(pbState.decorTopImg, 18, 12, 230, 136);
            ctx.translate(W - 18, 12);
            ctx.scale(-1, 1);
            ctx.drawImage(pbState.decorTopImg, 0, 0, 230, 136);
            ctx.restore();
        }

        if (isStrip) {
            // Header
            ctx.fillStyle = theme.subColor;
            ctx.textAlign = 'center';
            ctx.font = '600 18px "Montserrat", sans-serif';
            ctx.fillText('THE WEDDING OF', W / 2, 108);

            ctx.fillStyle = theme.titleColor;
            ctx.font = '68px "Hatolie", "Cormorant Upright", serif';
            ctx.fillText(PHOTOBOOTH_CONFIG.coupleNames, W / 2, 178, W - 140);

            ctx.fillStyle = theme.subColor;
            ctx.font = '500 22px "Cambo", serif';
            ctx.fillText(PHOTOBOOTH_CONFIG.eventDate, W / 2, 218, W - 140);

            // 3 Photo Slots
            const slotX = 80;
            const slotW = W - 160;
            const slotH = 515;
            const startY = 262;
            const gapY = 34;

            for (let i = 0; i < 3; i++) {
                const src = pbState.photos[i] || pbState.photos[0];
                const y = startY + i * (slotH + gapY);
                drawFilteredPhotoCover(ctx, src, slotX, y, slotW, slotH, 16, pbState.filter);

                ctx.save();
                drawRoundedRectPath(ctx, slotX, y, slotW, slotH, 16);
                ctx.lineWidth = 3;
                ctx.strokeStyle = theme.photoBorder;
                ctx.stroke();
                ctx.restore();
            }

            // Bottom florals & caption
            if (pbState.decorBottomImg) {
                ctx.save();
                ctx.globalAlpha = 0.72;
                ctx.drawImage(pbState.decorBottomImg, 22, H - 205, 195, 160);
                ctx.translate(W - 22, H - 205);
                ctx.scale(-1, 1);
                ctx.drawImage(pbState.decorBottomImg, 0, 0, 195, 160);
                ctx.restore();
            }

            ctx.fillStyle = theme.titleColor;
            ctx.textAlign = 'center';
            ctx.font = 'italic 24px "Cormorant Upright", Georgia, serif';
            ctx.fillText(PHOTOBOOTH_CONFIG.eventLocation, W / 2, 1955, W - 260);

            if (pbState.customFrameImg) {
                ctx.drawImage(pbState.customFrameImg, 0, 0, W, H);
            }
            drawRagnalaWatermark(ctx, W, 2022, theme);
        } else {
            // Single Portrait 4:5 (1080 x 1350)
            const photoX = 84;
            const photoY = 128;
            const photoW = W - 168;
            const photoH = 920;
            const src = pbState.photos[0];

            drawFilteredPhotoCover(ctx, src, photoX, photoY, photoW, photoH, 22, pbState.filter);

            ctx.save();
            drawRoundedRectPath(ctx, photoX, photoY, photoW, photoH, 22);
            ctx.lineWidth = 4;
            ctx.strokeStyle = theme.photoBorder;
            ctx.stroke();
            ctx.restore();

            if (pbState.decorBottomImg) {
                ctx.save();
                ctx.globalAlpha = 0.78;
                ctx.drawImage(pbState.decorBottomImg, 22, H - 210, 210, 172);
                ctx.translate(W - 22, H - 210);
                ctx.scale(-1, 1);
                ctx.drawImage(pbState.decorBottomImg, 0, 0, 210, 172);
                ctx.restore();
            }

            ctx.textAlign = 'center';
            ctx.fillStyle = theme.subColor;
            ctx.font = '600 18px "Montserrat", sans-serif';
            ctx.fillText('THE WEDDING OF', W / 2, 86);

            ctx.fillStyle = theme.titleColor;
            ctx.font = '76px "Hatolie", "Cormorant Upright", serif';
            ctx.fillText(PHOTOBOOTH_CONFIG.coupleNames, W / 2, 1140, W - 200);

            ctx.fillStyle = theme.subColor;
            ctx.font = '500 24px "Cambo", serif';
            ctx.fillText(`${PHOTOBOOTH_CONFIG.eventDate}  •  ${PHOTOBOOTH_CONFIG.eventLocation}`, W / 2, 1188, W - 220);

            if (pbState.customFrameImg) {
                ctx.drawImage(pbState.customFrameImg, 0, 0, W, H);
            }
            drawRagnalaWatermark(ctx, W, 1264, theme);
        }
    }

    function downloadPhotoboothResult() {
        const canvas = document.getElementById('pbResultCanvas');
        if (!canvas) return;
        const suffix = pbState.mode === 'strip' ? 'photostrip' : 'frame';
        const link = document.createElement('a');
        link.download = `photobooth-${PHOTOBOOTH_CONFIG.slug}-${suffix}.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
    }

    async function sharePhotoboothResult() {
        const canvas = document.getElementById('pbResultCanvas');
        if (!canvas || typeof navigator.share !== 'function') {
            downloadPhotoboothResult();
            return;
        }
        canvas.toBlob(async (blob) => {
            if (!blob) return downloadPhotoboothResult();
            const file = new File([blob], `photobooth-${PHOTOBOOTH_CONFIG.slug}.png`, { type: 'image/png' });
            try {
                if (navigator.canShare && navigator.canShare({ files: [file] })) {
                    await navigator.share({
                        title: `Wedding Photobooth - ${PHOTOBOOTH_CONFIG.coupleNames}`,
                        text: `Momen bahagia di pernikahan ${PHOTOBOOTH_CONFIG.coupleNames}`,
                        files: [file],
                    });
                } else {
                    downloadPhotoboothResult();
                }
            } catch (e) {
                if (e && e.name !== 'AbortError') {
                    downloadPhotoboothResult();
                }
            }
        }, 'image/png');
    }
    @endif
    // ── Studio Kreasi Live Playground (Client-Side Sandbox) ───────────
    document.addEventListener('DOMContentLoaded', function () {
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
            groomParents: @json($groomParents),
            groomPhoto: @json($groomPhoto),
            brideCall: @json($brideCall),
            brideFull: @json($brideFull),
            brideParents: @json($brideParents),
            bridePhoto: @json($bridePhoto),
            guestName: @json($guestName),
            quoteText: @json($quoteTextDefault),
            quoteRef: @json(trim($quoteRefDefault, '()')),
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
            const combined = `${bCall} & ${gCall}`;
            const reversed = `${gCall} & ${bCall}`;

            document.querySelectorAll('[data-live="couple-title"]').forEach(el => {
                el.textContent = combined;
            });
            document.querySelectorAll('[data-live="couple-title-reverse"]').forEach(el => {
                el.textContent = reversed;
            });
            if (typeof PHOTOBOOTH_CONFIG !== 'undefined') {
                PHOTOBOOTH_CONFIG.coupleNames = combined;
            }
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

        const inputGuest = document.getElementById('skGuestName');
        if (inputGuest) {
            inputGuest.addEventListener('input', function () {
                const val = this.value.trim() || defaultState.guestName;
                document.querySelectorAll('[data-live="guest-name"]').forEach(el => el.textContent = val);
            });
        }

        const inputQuote = document.getElementById('skQuoteText');
        if (inputQuote) {
            inputQuote.addEventListener('input', function () {
                const val = this.value.trim() || defaultState.quoteText;
                document.querySelectorAll('[data-live="quote-text"]').forEach(el => {
                    el.textContent = `"${val.replace(/^"+|"+$/g, '')}"`;
                });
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
                document.querySelectorAll('[data-live="quote-text"]').forEach(el => el.textContent = `"${defaultState.quoteText}"`);
                document.querySelectorAll('[data-live="quote-ref"]').forEach(el => el.textContent = `(${defaultState.quoteRef})`);
                updateCoupleTitles();
            });
        }
    });

</script>
</body>
</html>
