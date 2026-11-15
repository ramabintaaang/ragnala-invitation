<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $invitation->title ?? 'The Wedding of Kaesang & Erina' }}</title>
    <meta name="description" content="Undangan Pernikahan Digital {{ $invitation->title ?? 'Kaesang & Erina' }}">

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
    </style>
</head>
<body>

@php
    $groom = $couple->where('gender', 'male')->first();
    $bride = $couple->where('gender', 'female')->first();
    $firstEvent = $events->first();
    $secondEvent = $events->count() > 1 ? $events->skip(1)->first() : null;

    // Dynamic Title & Sublabel resolution from $invitation->title and couple names
    $displayLabel = 'THE WEDDING OF';
    $displayNames = ($bride?->call_name && $groom?->call_name)
        ? ($bride->order_index <= $groom->order_index 
            ? "{$bride->call_name} & {$groom->call_name}" 
            : "{$groom->call_name} & {$bride->call_name}")
        : ($bride?->call_name ?? $groom?->call_name ?? 'Kaesang & Erina');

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
@endphp

<div class="sekar-layout">

    {{-- ── DESKTOP LEFT SIDE HERO ─────────────────────────────────────── --}}
    <div class="sekar-desktop-left" style="{{ $invitation->cover_photo ? 'background-image: url(' . Storage::url($invitation->cover_photo) . ');' : '' }}">
        <div class="sekar-desktop-overlay"></div>
        <div class="sekar-desktop-content">
            <div class="sekar-desktop-label">{{ $displayLabel }}</div>
            <h1 class="sekar-desktop-title">
                {!! e($displayNames) !!}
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
                   poster="/templates/asmaraloka/thumbnail-motion.webp"
                   autoplay
                   playsinline
                   muted
                   preload="auto"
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
                <p class="intro-guest-name">{{ $guest?->name ?? 'Tamu Undangan' }}</p>
            </div>

            <div class="intro-couple-names">
                {!! e($displayNames) !!}
            </div>
            <div class="intro-date-text">
                {{ \Carbon\Carbon::parse($firstEvent?->event_date ?? '2026-12-20')->translatedFormat('l, d F Y') }}
            </div>

            @if($invitation->isSectionVisible('quote'))
            <div class="intro-frame-wrap">
                <img src="/templates/asmaraloka/frame-welcome.webp" class="intro-frame-img" alt="Frame Welcome">
                <div class="intro-frame-quote">
                    <p>"{{ $invitation->quote_content ?? 'Di antara tanda-tanda (kebesaran)-Nya ialah bahwa Dia menciptakan pasangan-pasangan untukmu dari (jenis) dirimu sendiri agar kamu merasa tenteram kepadanya. Dia menjadikan di antaramu rasa cinta dan kasih sayang. Sesungguhnya pada yang demikian itu benar-benar terdapat tanda-tanda (kebesaran Allah) bagi kaum yang berpikir.' }}"</p>
                    <p class="intro-frame-source">{{ $invitation->quote_title ?? '(Q.S. Ar-Rum: 21)' }}</p>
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
            <div class="couple-card">
                <div class="couple-frame-wrap">
                    @php
                        $bridePhoto = '/templates/asmaraloka/bride.jpg';
                        if ($bride && !empty($bride->photo_url)) {
                            $bridePhoto = (str_starts_with($bride->photo_url, 'http://') || str_starts_with($bride->photo_url, 'https://') || str_starts_with($bride->photo_url, '/'))
                                ? $bride->photo_url
                                : \Illuminate\Support\Facades\Storage::url($bride->photo_url);
                        }
                    @endphp
                    <img src="{{ $bridePhoto }}"
                         class="couple-photo" alt="{{ $bride?->call_name ?? 'Erina' }}">
                    <div class="couple-frame-svg"></div>
                </div>
                <div class="couple-callname">{{ $bride?->call_name ?? 'Erina' }}</div>
                <div class="couple-fullname">{{ $bride?->full_name ?? 'Erina Sofia Gudono, B.Sc., M.P.A.' }}</div>
                <div class="couple-desc">
                    {{ $bride?->order_text ?? 'Putri Ketiga dari' }}<br>
                    <strong>Bapak {{ $bride?->father_name ?? 'Alm. Prof. Dr. Gudono, MBA.' }}</strong> &<br>
                    <strong>Ibu {{ $bride?->mother_name ?? 'Dra. Sofiatun Gudono, M.Si.' }}</strong>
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
                    @php
                        $groomPhoto = '/templates/asmaraloka/groom.jpg';
                        if ($groom && !empty($groom->photo_url)) {
                            $groomPhoto = (str_starts_with($groom->photo_url, 'http://') || str_starts_with($groom->photo_url, 'https://') || str_starts_with($groom->photo_url, '/'))
                                ? $groom->photo_url
                                : \Illuminate\Support\Facades\Storage::url($groom->photo_url);
                        }
                    @endphp
                    <img src="{{ $groomPhoto }}"
                         class="couple-photo" alt="{{ $groom?->call_name ?? 'Kaesang' }}">
                    <div class="couple-frame-svg"></div>
                </div>
                <div class="couple-callname">{{ $groom?->call_name ?? 'Kaesang' }}</div>
                <div class="couple-fullname">{{ $groom?->full_name ?? 'Kaesang Pangarep, B.Sc.' }}</div>
                <div class="couple-desc">
                    {{ $groom?->order_text ?? 'Putra Bungsu dari' }}<br>
                    <strong>Bapak {{ $groom?->father_name ?? 'Ir. H. Joko Widodo' }}</strong> &<br>
                    <strong>Ibu {{ $groom?->mother_name ?? 'Hj. Iriana Joko Widodo' }}</strong>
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
        @if($invitation->isSectionVisible('love_story') && ($stories->isNotEmpty() || isset($isDemo)))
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
            $evtDateStr = $firstEvt?->event_date ? \Carbon\Carbon::parse($firstEvt->event_date)->format('Y-m-d') : '2026-12-20';
            $evtStartStr = $firstEvt?->start_time ? \Carbon\Carbon::parse($firstEvt->start_time)->format('H:i:s') : '08:00:00';
            $evtEndStr = $firstEvt?->end_time ? \Carbon\Carbon::parse($firstEvt->end_time)->format('H:i:s') : '12:00:00';
            $calDatesFormatted = \Carbon\Carbon::parse($evtDateStr . ' ' . $evtStartStr)->format('Ymd\THis') . '/' . \Carbon\Carbon::parse($evtDateStr . ' ' . $evtEndStr)->format('Ymd\THis');
            $calLocation = $firstEvt ? ($firstEvt->location_name . ', ' . $firstEvt->location_address) : 'Masjid Agung Jawa Tengah, Semarang';
        @endphp
        @if($invitation->isSectionVisible('countdown'))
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
                    <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text={{ urlencode($invitation->title ?? 'The Wedding of Kaesang & Erina') }}&dates={{ $calDatesFormatted }}&location={{ urlencode($calLocation) }}"
                       target="_blank" rel="noopener noreferrer" class="sekar-reminder-btn">
                        Ingatkan Acara
                    </a>
                </div>
            </div>
        </section>
        @endif

        {{-- ── SECTION 5: WAKTU & TEMPAT ACARA (Invitato Exact) ───────────── --}}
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

        {{-- ── SECTION 6: GALERI FOTO ───────────────────────────────────── --}}
        @if($invitation->isSectionVisible('gallery') && ($galleries->isNotEmpty() || isset($isDemo)))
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
                        <img src="{{ $imgUrl }}" alt="Galeri">
                    </div>
                    @endforeach
                @else
                    <div class="gallery-item" onclick="openPhotoModal('/templates/asmaraloka/gallery-2.jpg')">
                        <img src="/templates/asmaraloka/gallery-2.jpg" alt="Gallery 1">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/asmaraloka/gallery-3.jpg')">
                        <img src="/templates/asmaraloka/gallery-3.jpg" alt="Gallery 2">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/asmaraloka/gallery-4.jpg')">
                        <img src="/templates/asmaraloka/gallery-4.jpg" alt="Gallery 3">
                    </div>
                    <div class="gallery-item" onclick="openPhotoModal('/templates/asmaraloka/gallery-5.jpg')">
                        <img src="/templates/asmaraloka/gallery-5.jpg" alt="Gallery 4">
                    </div>
                @endif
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
        @if($invitation->isSectionVisible('gift') && ($gifts->isNotEmpty() || isset($isDemo)))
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
                <div class="gift-card">
                    <div class="gift-bank-title">Alamat Pengiriman Kado</div>
                    @php
                        $physGift = $gifts->where('gift_type', 'physical_address')->first();
                        $recvName = $physGift?->receiver_name ?: $displayNames;
                        $physAddr = $physGift?->physical_address ?: 'Jl. Laksda Adisucipto No.81, Sleman, D.I. Yogyakarta (Kediaman Kaesang & Erina)';
                    @endphp
                    <p style="font-size:0.84rem;color:#333;margin:10px 0;line-height:1.6;">
                        <strong>Penerima:</strong> {{ $recvName }}<br>
                        <strong>Alamat:</strong> {{ $physAddr }}
                    </p>
                    <button type="button" class="copy-btn" onclick="copyText('{{ addslashes($physAddr) }}', this)">
                        📋 Salin Alamat Pengiriman
                    </button>
                </div>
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

            if ($wishesData->isEmpty()) {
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
                        <label class="sekar-field-label">Dear {{ $bride?->call_name ?? 'Erina' }} &amp; {{ $groom?->call_name ?? 'Kaesang' }}...</label>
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
                <div style="font-family:var(--font-serif);font-size:1.15rem;font-weight:700;color:#272421;">
                    {{ $displayNames }}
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
        <p class="gate-title-names">{!! e($displayNames) !!}</p>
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
<audio id="bgMusic" src="{{ $invitation->music_url ?? '/templates/asmaraloka/bg-sound.mp3' }}" loop preload="auto"></audio>
<div class="music-widget" id="musicWidget" onclick="toggleAudio()" title="Musik">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>
</div>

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
</script>
</body>
</html>
