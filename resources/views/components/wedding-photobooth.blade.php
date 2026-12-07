@props([
    'theme' => 'asmaraloka',
    'invitation' => null,
    'couple' => null,
    'events' => null,
    'coupleNames' => null,
    'eventDate' => null,
    'eventLocation' => null,
])

@if(!$invitation || $invitation->isSectionVisible('photobooth'))
@php
    $themeKey = match($theme) {
        'arunika', 'gitasmara', 'nilanjana', 'renjana', 'asmaraloka', 'khitanan-1', 'khitanan-2' => $theme,
        default => 'asmaraloka',
    };

    $isDemoPhotobooth = empty($invitation?->id) || request()->routeIs('template.demo');

    $coupleCollection = $couple ?? collect();
    $bride = $coupleCollection->firstWhere('gender', 'female') ?? $coupleCollection->first();
    $groom = $coupleCollection->firstWhere('gender', 'male') ?? $coupleCollection->last();

    if (empty($coupleNames)) {
        if ($bride?->call_name && $groom?->call_name && $bride !== $groom) {
            $coupleNames = $bride->order_index <= $groom->order_index
                ? "{$bride->call_name} & {$groom->call_name}"
                : "{$groom->call_name} & {$bride->call_name}";
        } elseif (!empty($invitation?->title)) {
            $coupleNames = trim(preg_replace('/^(The Wedding of|Wedding of|Undangan Pernikahan|Pernikahan|Undangan)\s+/i', '', $invitation->title)) ?: $invitation->title;
        } else {
            $coupleNames = $isDemoPhotobooth ? 'Kaesang & Erina' : '';
        }
    }

    $firstEvent = ($events ?? collect())->first();
    $resolvedDate = $eventDate ?: ($firstEvent?->event_date
        ? \Carbon\Carbon::parse($firstEvent->event_date)->translatedFormat('d F Y')
        : ($isDemoPhotobooth ? \Carbon\Carbon::parse('2026-12-20')->translatedFormat('d F Y') : ''));
    $resolvedLocation = $eventLocation ?: ($firstEvent?->location_name ?? ($isDemoPhotobooth ? 'Pendopo Agung Royal Ambarrukmo' : ''));
    $resolvedSlug = $invitation?->slug ?? $themeKey;
    $customFrameUrl = $invitation?->custom_config['photobooth_frame_url'] ?? null;

    $themePresets = [
        'asmaraloka' => [
            'sectionBg'      => 'linear-gradient(180deg, rgba(255, 247, 237, 0.94) 0%, #f7efe2 100%)',
            'sectionBorder'  => 'rgba(171, 142, 92, 0.22)',
            'cardBg'         => '#fffdf9',
            'cardBorder'     => 'rgba(171, 142, 92, 0.35)',
            'accent'         => '#ab8e5c',
            'primary'        => '#636345',
            'primaryDark'    => '#4b4b32',
            'titleColor'     => '#636345',
            'labelColor'     => '#8c7347',
            'bodyColor'      => '#59534c',
            'tagBg'          => 'rgba(99, 99, 69, 0.08)',
            'tagBorder'      => 'rgba(99, 99, 69, 0.18)',
            'btnText'        => '#fff7ed',
            'scriptFont'     => "'Hatolie', 'Cormorant Upright', cursive",
            'serifFont'      => "'Cambo', 'Cormorant Upright', Georgia, serif",
            'sansFont'       => "'Montserrat', 'Poppins', sans-serif",
            'previewImgs'    => ['/templates/asmaraloka/gallery-2.jpg', '/templates/asmaraloka/gallery-3.jpg', '/templates/asmaraloka/gallery-4.jpg'],
            'decorTop'       => '/templates/asmaraloka/header-3.webp',
            'decorBottom'    => '/templates/asmaraloka/footer-3.webp',
            'frames'         => [
                'ivory'     => ['label' => 'Ivory Floral',   'swatch' => '#fff7ed', 'bg' => '#fff7ed', 'cardBorder' => '#cfaa64', 'photoBorder' => 'rgba(171, 142, 92, 0.55)', 'titleColor' => '#636345', 'subColor' => '#8c7347', 'watermarkBg' => 'rgba(99, 99, 69, 0.10)',  'watermarkText' => '#636345'],
                'signature' => ['label' => 'Royal Olive',    'swatch' => '#636345', 'bg' => '#56583c', 'cardBorder' => '#d8c29d', 'photoBorder' => 'rgba(216, 194, 157, 0.65)', 'titleColor' => '#fff8ec', 'subColor' => '#e8d4ad', 'watermarkBg' => 'rgba(255, 248, 236, 0.12)', 'watermarkText' => '#f5e6c8'],
                'velvet'    => ['label' => 'Velvet Keraton', 'swatch' => '#231f1c', 'bg' => '#201c18', 'cardBorder' => '#d6a850', 'photoBorder' => 'rgba(214, 168, 80, 0.60)',  'titleColor' => '#f8eedb', 'subColor' => '#d6a850', 'watermarkBg' => 'rgba(214, 168, 80, 0.14)',  'watermarkText' => '#e6c989'],
            ],
        ],
        'arunika' => [
            'sectionBg'      => 'linear-gradient(180deg, rgba(255, 248, 237, 0.92) 0%, rgba(249, 237, 224, 0.95) 100%)',
            'sectionBorder'  => 'rgba(224, 175, 52, 0.25)',
            'cardBg'         => '#fffaf2',
            'cardBorder'     => 'rgba(224, 175, 52, 0.42)',
            'accent'         => '#e0af34',
            'primary'        => '#934b60',
            'primaryDark'    => '#682c3c',
            'titleColor'     => '#682c3c',
            'labelColor'     => '#8f6814',
            'bodyColor'      => '#6e6462',
            'tagBg'          => 'rgba(147, 75, 96, 0.08)',
            'tagBorder'      => 'rgba(147, 75, 96, 0.2)',
            'btnText'        => '#fff8ed',
            'scriptFont'     => "'BickhamScript', 'Cormorant Upright', cursive",
            'serifFont'      => "'NotoSerifDisplay', 'Cormorant Upright', Georgia, serif",
            'sansFont'       => "'Instrument Sans', sans-serif",
            'previewImgs'    => ['/templates/arunika/gallery-1.jpg', '/templates/arunika/gallery-2.jpg', '/templates/arunika/gallery-3.jpg'],
            'decorTop'       => '/templates/arunika/top-flower-a.png',
            'decorBottom'    => '/templates/arunika/bottom-flower-a.webp',
            'frames'         => [
                'ivory'     => ['label' => 'Ivory Gold',     'swatch' => '#fff8ed', 'bg' => '#fff8ed', 'cardBorder' => '#e0af34', 'photoBorder' => 'rgba(147, 75, 96, 0.45)',  'titleColor' => '#682c3c', 'subColor' => '#8f6814', 'watermarkBg' => 'rgba(147, 75, 96, 0.10)',  'watermarkText' => '#682c3c'],
                'signature' => ['label' => 'Royal Burgundy', 'swatch' => '#934b60', 'bg' => '#682c3c', 'cardBorder' => '#f7d88b', 'photoBorder' => 'rgba(247, 216, 139, 0.60)', 'titleColor' => '#fff8ed', 'subColor' => '#f7d88b', 'watermarkBg' => 'rgba(255, 248, 237, 0.12)', 'watermarkText' => '#f7d88b'],
                'velvet'    => ['label' => 'Deep Keraton',   'swatch' => '#2b0f18', 'bg' => '#240d15', 'cardBorder' => '#e0af34', 'photoBorder' => 'rgba(224, 175, 52, 0.58)',  'titleColor' => '#fff5e4', 'subColor' => '#f7d88b', 'watermarkBg' => 'rgba(224, 175, 52, 0.15)',  'watermarkText' => '#f7d88b'],
            ],
        ],
        'gitasmara' => [
            'sectionBg'      => 'linear-gradient(180deg, rgba(253, 250, 249, 0.94) 0%, #f7ecee 100%)',
            'sectionBorder'  => 'rgba(149, 69, 87, 0.18)',
            'cardBg'         => '#ffffff',
            'cardBorder'     => 'rgba(149, 69, 87, 0.25)',
            'accent'         => '#c5a059',
            'primary'        => '#954557',
            'primaryDark'    => '#6e2c3b',
            'titleColor'     => '#6e2c3b',
            'labelColor'     => '#954557',
            'bodyColor'      => '#736164',
            'tagBg'          => 'rgba(149, 69, 87, 0.08)',
            'tagBorder'      => 'rgba(149, 69, 87, 0.2)',
            'btnText'        => '#fdfaf9',
            'scriptFont'     => "'BickhamScript', 'CitadelScript', cursive",
            'serifFont'      => "'BauerBodoni', 'Cormorant Garamond', Georgia, serif",
            'sansFont'       => "'Outfit', sans-serif",
            'previewImgs'    => ['/templates/gitasmara/gallery-1.jpg', '/templates/gitasmara/gallery-2.jpg', '/templates/gitasmara/gallery-3.jpg'],
            'decorTop'       => '/templates/gitasmara/cover-rose-top-left.webp',
            'decorBottom'    => '/templates/gitasmara/foot-rose-1.webp',
            'frames'         => [
                'ivory'     => ['label' => 'Blush Ivory',  'swatch' => '#fdfaf9', 'bg' => '#fdfaf9', 'cardBorder' => '#c5a059', 'photoBorder' => 'rgba(149, 69, 87, 0.42)',  'titleColor' => '#6e2c3b', 'subColor' => '#954557', 'watermarkBg' => 'rgba(149, 69, 87, 0.09)',  'watermarkText' => '#6e2c3b'],
                'signature' => ['label' => 'Rose Sonata',  'swatch' => '#954557', 'bg' => '#6e2c3b', 'cardBorder' => '#e8d7b3', 'photoBorder' => 'rgba(232, 215, 179, 0.60)', 'titleColor' => '#fdfaf9', 'subColor' => '#e8d7b3', 'watermarkBg' => 'rgba(253, 250, 249, 0.12)', 'watermarkText' => '#e8d7b3'],
                'velvet'    => ['label' => 'Noir Classic', 'swatch' => '#24171a', 'bg' => '#201518', 'cardBorder' => '#c5a059', 'photoBorder' => 'rgba(197, 160, 89, 0.58)',  'titleColor' => '#f9f3f2', 'subColor' => '#e8d7b3', 'watermarkBg' => 'rgba(197, 160, 89, 0.14)',  'watermarkText' => '#e8d7b3'],
            ],
        ],
        'nilanjana' => [
            'sectionBg'      => 'linear-gradient(180deg, rgba(255, 248, 237, 0.86) 0%, rgba(240, 244, 248, 0.94) 100%)',
            'sectionBorder'  => 'rgba(104, 126, 150, 0.22)',
            'cardBg'         => '#ffffff',
            'cardBorder'     => 'rgba(104, 126, 150, 0.26)',
            'accent'         => '#c59f5b',
            'primary'        => '#687e96',
            'primaryDark'    => '#485b70',
            'titleColor'     => '#485b70',
            'labelColor'     => '#687e96',
            'bodyColor'      => '#5f7182',
            'tagBg'          => 'rgba(104, 126, 150, 0.09)',
            'tagBorder'      => 'rgba(104, 126, 150, 0.22)',
            'btnText'        => '#ffffff',
            'scriptFont'     => "'AstonScript', 'Cormorant Upright', cursive",
            'serifFont'      => "'BodoniCustom', 'Bodoni Moda', Georgia, serif",
            'sansFont'       => "'Jost', 'Plus Jakarta Sans', sans-serif",
            'previewImgs'    => ['/templates/nilanjana/gallery-1.jpg', '/templates/nilanjana/gallery-2.jpg', '/templates/nilanjana/gallery-3.jpg'],
            'decorTop'       => '/templates/nilanjana/fixed_top_left.webp',
            'decorBottom'    => '/templates/nilanjana/blue_bottom_left.webp',
            'frames'         => [
                'ivory'     => ['label' => 'Ivory Sand',   'swatch' => '#fff8ed', 'bg' => '#fff8ed', 'cardBorder' => '#9db2c6', 'photoBorder' => 'rgba(104, 126, 150, 0.45)', 'titleColor' => '#485b70', 'subColor' => '#687e96', 'watermarkBg' => 'rgba(104, 126, 150, 0.10)', 'watermarkText' => '#485b70'],
                'signature' => ['label' => 'Dusty Blue',   'swatch' => '#687e96', 'bg' => '#485b70', 'cardBorder' => '#d2dee9', 'photoBorder' => 'rgba(210, 222, 233, 0.62)', 'titleColor' => '#fff8ed', 'subColor' => '#d2dee9', 'watermarkBg' => 'rgba(255, 248, 237, 0.13)', 'watermarkText' => '#d2dee9'],
                'velvet'    => ['label' => 'Midnight Sea', 'swatch' => '#1a2530', 'bg' => '#18222d', 'cardBorder' => '#c59f5b', 'photoBorder' => 'rgba(197, 159, 91, 0.58)',  'titleColor' => '#f5f8fb', 'subColor' => '#d2dee9', 'watermarkBg' => 'rgba(197, 159, 91, 0.14)',  'watermarkText' => '#ffebca'],
            ],
        ],
        'renjana' => [
            'sectionBg'      => 'linear-gradient(180deg, rgba(250, 247, 242, 0.92) 0%, rgba(242, 236, 226, 0.96) 100%)',
            'sectionBorder'  => 'rgba(31, 109, 113, 0.16)',
            'cardBg'         => '#ffffff',
            'cardBorder'     => 'rgba(31, 109, 113, 0.22)',
            'accent'         => '#cfaa64',
            'primary'        => '#1f6d71',
            'primaryDark'    => '#165154',
            'titleColor'     => '#1f6d71',
            'labelColor'     => '#5f726d',
            'bodyColor'      => '#464b41',
            'tagBg'          => 'rgba(31, 109, 113, 0.08)',
            'tagBorder'      => 'rgba(31, 109, 113, 0.18)',
            'btnText'        => '#faf7f2',
            'scriptFont'     => "'BodegaScript', 'Alex Brush', cursive",
            'serifFont'      => "'BauerBodoni', 'Playfair Display', Georgia, serif",
            'sansFont'       => "'Outfit', sans-serif",
            'previewImgs'    => ['/templates/renjana/gallery-1.jpg', '/templates/renjana/gallery-2.jpg', '/templates/renjana/gallery-3.jpg'],
            'decorTop'       => '/templates/renjana/top-flower-1.webp',
            'decorBottom'    => '/templates/renjana/bottom-flower-1.webp',
            'frames'         => [
                'ivory'     => ['label' => 'Linen Ivory',   'swatch' => '#faf7f2', 'bg' => '#faf7f2', 'cardBorder' => '#cfaa64', 'photoBorder' => 'rgba(31, 109, 113, 0.42)',  'titleColor' => '#1f6d71', 'subColor' => '#5f726d', 'watermarkBg' => 'rgba(31, 109, 113, 0.09)',  'watermarkText' => '#1f6d71'],
                'signature' => ['label' => 'Emerald Sage',  'swatch' => '#1f6d71', 'bg' => '#185458', 'cardBorder' => '#d8c29d', 'photoBorder' => 'rgba(216, 194, 157, 0.62)', 'titleColor' => '#faf7f2', 'subColor' => '#d8c29d', 'watermarkBg' => 'rgba(250, 247, 242, 0.12)', 'watermarkText' => '#e8d8b9'],
                'velvet'    => ['label' => 'Forest Night',  'swatch' => '#0f2729', 'bg' => '#0f2325', 'cardBorder' => '#cfaa64', 'photoBorder' => 'rgba(207, 170, 100, 0.58)', 'titleColor' => '#faf7f2', 'subColor' => '#cfaa64', 'watermarkBg' => 'rgba(207, 170, 100, 0.14)', 'watermarkText' => '#e6c989'],
            ],
        ],
        'khitanan-1' => [
            'sectionBg'      => 'linear-gradient(180deg, rgba(251, 247, 238, 0.94) 0%, #f1ead8 100%)',
            'sectionBorder'  => 'rgba(212, 168, 75, 0.28)',
            'cardBg'         => '#fffdf8',
            'cardBorder'     => 'rgba(11, 79, 63, 0.22)',
            'accent'         => '#d4a84b',
            'primary'        => '#0b4f3f',
            'primaryDark'    => '#07362b',
            'titleColor'     => '#0b4f3f',
            'labelColor'     => '#8c6920',
            'bodyColor'      => '#3f4742',
            'tagBg'          => 'rgba(11, 79, 63, 0.08)',
            'tagBorder'      => 'rgba(11, 79, 63, 0.2)',
            'btnText'        => '#fbf7ee',
            'scriptFont'     => "'Cormorant Garamond', Georgia, serif",
            'serifFont'      => "'Cormorant Garamond', Georgia, serif",
            'sansFont'       => "'Plus Jakarta Sans', sans-serif",
            'previewImgs'    => ['/templates/khitanan-1/child-portrait.jpg', '/templates/khitanan-1/cover-desktop.jpg'],
            'decorTop'       => null,
            'decorBottom'    => null,
            'frames'         => [
                'ivory'     => ['label' => 'Ivory Zamrud',   'swatch' => '#fbf7ee', 'bg' => '#fbf7ee', 'cardBorder' => '#d4a84b', 'photoBorder' => 'rgba(11, 79, 63, 0.35)',    'titleColor' => '#0b4f3f', 'subColor' => '#8c6920', 'watermarkBg' => 'rgba(11, 79, 63, 0.09)',    'watermarkText' => '#0b4f3f'],
                'signature' => ['label' => 'Emerald Royal',  'swatch' => '#0b4f3f', 'bg' => '#0b4f3f', 'cardBorder' => '#e8c97b', 'photoBorder' => 'rgba(232, 201, 123, 0.65)', 'titleColor' => '#fbf7ee', 'subColor' => '#e8c97b', 'watermarkBg' => 'rgba(251, 247, 238, 0.12)', 'watermarkText' => '#f3dc9b'],
                'velvet'    => ['label' => 'Midnight Oasis', 'swatch' => '#05271f', 'bg' => '#06241d', 'cardBorder' => '#d4a84b', 'photoBorder' => 'rgba(212, 168, 75, 0.58)',  'titleColor' => '#fbf7ee', 'subColor' => '#d4a84b', 'watermarkBg' => 'rgba(212, 168, 75, 0.14)',  'watermarkText' => '#e8c97b'],
            ],
        ],
        'khitanan-2' => [
            'sectionBg'      => 'linear-gradient(180deg, rgba(246, 249, 252, 0.94) 0%, #eaf0f8 100%)',
            'sectionBorder'  => 'rgba(212, 165, 83, 0.28)',
            'cardBg'         => '#ffffff',
            'cardBorder'     => 'rgba(18, 38, 69, 0.18)',
            'accent'         => '#d4a553',
            'primary'        => '#122645',
            'primaryDark'    => '#081426',
            'titleColor'     => '#122645',
            'labelColor'     => '#966b1e',
            'bodyColor'      => '#475569',
            'tagBg'          => 'rgba(18, 38, 69, 0.08)',
            'tagBorder'      => 'rgba(18, 38, 69, 0.2)',
            'btnText'        => '#f6f9fc',
            'scriptFont'     => "'Cinzel', Georgia, serif",
            'serifFont'      => "'Cinzel', Georgia, serif",
            'sansFont'       => "'Plus Jakarta Sans', sans-serif",
            'previewImgs'    => ['/templates/khitanan-2/child-portrait.svg', '/templates/khitanan-2/cover-desktop.svg'],
            'decorTop'       => null,
            'decorBottom'    => null,
            'frames'         => [
                'ivory'     => ['label' => 'Sky Ivory',      'swatch' => '#f6f9fc', 'bg' => '#f6f9fc', 'cardBorder' => '#d4a553', 'photoBorder' => 'rgba(18, 38, 69, 0.35)',    'titleColor' => '#122645', 'subColor' => '#966b1e', 'watermarkBg' => 'rgba(18, 38, 69, 0.09)',    'watermarkText' => '#122645'],
                'signature' => ['label' => 'Royal Sapphire', 'swatch' => '#122645', 'bg' => '#122645', 'cardBorder' => '#f1d58a', 'photoBorder' => 'rgba(241, 213, 138, 0.65)', 'titleColor' => '#f6f9fc', 'subColor' => '#f1d58a', 'watermarkBg' => 'rgba(246, 249, 252, 0.12)', 'watermarkText' => '#f1d58a'],
                'velvet'    => ['label' => 'Midnight Dome',  'swatch' => '#081426', 'bg' => '#081426', 'cardBorder' => '#d4a553', 'photoBorder' => 'rgba(212, 165, 83, 0.58)',  'titleColor' => '#f6f9fc', 'subColor' => '#d4a553', 'watermarkBg' => 'rgba(212, 165, 83, 0.14)',  'watermarkText' => '#f1d58a'],
            ],
        ],
    ];

    $t = $themePresets[$themeKey];
    $pbConfig = [
        'theme'          => $themeKey,
        'coupleNames'    => $coupleNames,
        'eventDate'      => $resolvedDate,
        'eventLocation'  => $resolvedLocation,
        'slug'           => $resolvedSlug,
        'customFrameUrl' => $customFrameUrl,
        'decorTop'       => $t['decorTop'],
        'decorBottom'    => $t['decorBottom'],
        'scriptFont'     => $t['scriptFont'],
        'serifFont'      => $t['serifFont'],
        'sansFont'       => $t['sansFont'],
        'frames'         => $t['frames'],
    ];
@endphp

@once
<style>
    /* ── Wedding Photobooth Shared Section & Native Dialog ──────────── */
    .gp-photobooth-section {
        padding: 58px 24px 64px;
        background: {{ $t['sectionBg'] }};
        border-top: 1px solid {{ $t['sectionBorder'] }};
        border-bottom: 1px solid {{ $t['sectionBorder'] }};
        text-align: center;
        position: relative;
        z-index: 2;
    }
    .gp-pb-eyebrow {
        font-family: {{ $t['sansFont'] }};
        font-size: 0.7rem;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: {{ $t['labelColor'] }};
        font-weight: 600;
        margin-bottom: 6px;
    }
    .gp-pb-title {
        font-family: {{ $t['serifFont'] }};
        font-size: 1.75rem;
        font-weight: 700;
        color: {{ $t['titleColor'] }};
        margin: 0;
        line-height: 1.2;
    }
    .gp-pb-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin: 14px auto 0;
        max-width: 220px;
    }
    .gp-pb-divider-bar {
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, transparent, {{ $t['accent'] }}, transparent);
    }
    .gp-pb-divider-icon {
        color: {{ $t['accent'] }};
        font-size: 0.85rem;
        line-height: 1;
    }
    .gp-pb-card {
        max-width: 390px;
        margin: 22px auto 0;
        padding: 26px 20px 24px;
        background: {{ $t['cardBg'] }};
        border: 1px solid {{ $t['cardBorder'] }};
        border-radius: 20px;
        box-shadow: 0 14px 36px rgba(32, 28, 24, 0.08);
        position: relative;
    }
    .gp-pb-card::before {
        content: '';
        position: absolute;
        inset: 7px;
        border: 1px dashed {{ $t['cardBorder'] }};
        border-radius: 14px;
        pointer-events: none;
    }
    .gp-pb-preview-strip {
        width: 144px;
        margin: 0 auto 18px;
        padding: 12px 10px 10px;
        background: {{ $t['primary'] }};
        border-radius: 12px;
        border: 1.5px solid {{ $t['accent'] }};
        box-shadow: 0 10px 24px rgba(24, 20, 18, 0.2);
        transform: rotate(-2deg);
    }
    .gp-pb-preview-head {
        font-family: {{ $t['scriptFont'] }};
        font-size: 1.08rem;
        color: #fff8ed;
        line-height: 1.15;
        margin-bottom: 8px;
    }
    .gp-pb-preview-slots {
        display: grid;
        gap: 6px;
    }
    .gp-pb-preview-slot {
        height: 44px;
        border-radius: 5px;
        border: 1px solid rgba(255, 248, 237, 0.45);
        overflow: hidden;
        background: #1f1c18;
    }
    .gp-pb-preview-slot img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: sepia(0.18) saturate(1.1);
    }
    .gp-pb-preview-foot {
        margin-top: 7px;
        font-family: {{ $t['sansFont'] }};
        font-size: 0.5rem;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: rgba(255, 248, 237, 0.85);
    }
    .gp-pb-desc {
        font-family: {{ $t['serifFont'] }};
        font-size: 0.94rem;
        color: {{ $t['bodyColor'] }};
        line-height: 1.55;
        margin-bottom: 14px;
    }
    .gp-pb-tags {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 18px;
    }
    .gp-pb-tag {
        font-family: {{ $t['sansFont'] }};
        font-size: 0.68rem;
        font-weight: 600;
        color: {{ $t['primaryDark'] }};
        background: {{ $t['tagBg'] }};
        border: 1px solid {{ $t['tagBorder'] }};
        border-radius: 999px;
        padding: 4px 10px;
    }
    .gp-pb-launch-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 13px 20px;
        border: none;
        border-radius: 999px;
        background: linear-gradient(135deg, {{ $t['primary'] }} 0%, {{ $t['primaryDark'] }} 100%);
        color: {{ $t['btnText'] }};
        font-family: {{ $t['sansFont'] }};
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(24, 20, 18, 0.22);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        position: relative;
        z-index: 1;
    }
    .gp-pb-launch-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 24px rgba(24, 20, 18, 0.28);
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
        font-family: {{ $t['sansFont'] }};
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
        font-family: {{ $t['serifFont'] }};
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
        font-family: inherit;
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
        font-family: {{ $t['serifFont'] }};
        font-size: 4.4rem;
        font-weight: 700;
        color: #fff8ec;
        text-shadow: 0 6px 24px rgba(0, 0, 0, 0.65);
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
        font-family: inherit;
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
        border: 1px solid rgba(255, 255, 255, 0.4);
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
        font-family: inherit;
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
        font-family: inherit;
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
</style>
@endonce

<section class="gp-photobooth-section" id="photoboothSection">
    <div class="gp-pb-eyebrow">Kenangan Interaktif</div>
    <h2 class="gp-pb-title">Wedding Photobooth</h2>
    <div class="gp-pb-divider">
        <div class="gp-pb-divider-bar"></div>
        <div class="gp-pb-divider-icon">✦</div>
        <div class="gp-pb-divider-bar"></div>
    </div>

    <div class="gp-pb-card">
        <div class="gp-pb-preview-strip" aria-hidden="true">
            <div class="gp-pb-preview-head" data-live="couple-title">{{ $coupleNames }}</div>
            <div class="gp-pb-preview-slots">
                @foreach($t['previewImgs'] as $previewImg)
                <div class="gp-pb-preview-slot">
                    <img src="{{ $previewImg }}" alt="" loading="lazy">
                </div>
                @endforeach
            </div>
            <div class="gp-pb-preview-foot">Invitation by Ragnala</div>
        </div>

        <p class="gp-pb-desc">
            Abadikan momen spesialmu langsung dari kamera atau galeri HP dengan filter estetik &amp; bingkai resmi pernikahan <strong data-live="couple-title">{{ $coupleNames }}</strong>.
        </p>

        <div class="gp-pb-tags">
            <span class="gp-pb-tag">Single &amp; Photostrip 3-Pose</span>
            <span class="gp-pb-tag">5 Filter Warna</span>
            <span class="gp-pb-tag">Siap Unduh HD</span>
        </div>

        <button type="button" class="gp-pb-launch-btn" id="pbOpenBtn" onclick="openPhotobooth()">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
            Buka Wedding Photobooth
        </button>
    </div>
</section>

@once
<dialog id="pbDialog" aria-labelledby="pbDialogTitle" closedby="any">
    <div class="pb-header">
        <div class="pb-header-title-wrap">
            <div class="pb-header-eyebrow">Photobooth by Ragnala</div>
            <h1 id="pbDialogTitle" class="pb-header-title" data-live="couple-title">{{ $coupleNames }}</h1>
        </div>
        <button type="button" class="pb-close-btn" id="pbCloseBtn" onclick="closePhotobooth()" aria-label="Tutup Photobooth">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="pb-body">
        <div class="pb-mode-switch" role="group" aria-label="Pilih Format Photobooth">
            <button type="button" class="pb-mode-btn active" data-pb-mode="strip" onclick="setPhotoboothMode('strip')">
                Photostrip (3 Pose)
            </button>
            <button type="button" class="pb-mode-btn" data-pb-mode="single" onclick="setPhotoboothMode('single')">
                Single Frame (4:5)
            </button>
        </div>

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

            <div class="pb-strip-slots-bar" id="pbStripSlotsBar" style="margin-top: 10px;">
                <div class="pb-slot-thumb" id="pbSlot0">Pose 1</div>
                <div class="pb-slot-thumb" id="pbSlot1">Pose 2</div>
                <div class="pb-slot-thumb" id="pbSlot2">Pose 3</div>
            </div>
        </div>

        <div id="pbResultStage" class="pb-result-wrap" style="display:none;">
            <canvas id="pbResultCanvas" class="pb-result-canvas"></canvas>
        </div>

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

        <div>
            <div class="pb-control-label">Tema Bingkai</div>
            <div class="pb-pills-row" id="pbThemeRow">
                @foreach($t['frames'] as $fKey => $fInfo)
                <button type="button" class="pb-chip-btn {{ $fKey === 'ivory' ? 'active' : '' }}" data-pb-theme="{{ $fKey }}" onclick="setPhotoboothTheme('{{ $fKey }}')">
                    <span class="pb-swatch" style="background:{{ $fInfo['swatch'] }};"></span> {{ $fInfo['label'] }}
                </button>
                @endforeach
            </div>
        </div>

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

<script>
    const PHOTOBOOTH_CONFIG = @json($pbConfig);

    const PB_FILTERS = {
        original:     { css: 'none' },
        royal_gold:   { css: 'sepia(0.28) saturate(1.24) contrast(1.06) brightness(1.04)' },
        vintage_film: { css: 'sepia(0.36) contrast(0.94) brightness(1.03) saturate(0.84)' },
        classic_bw:   { css: 'grayscale(1) contrast(1.18) brightness(1.02)' },
        soft_cream:   { css: 'brightness(1.09) contrast(0.94) saturate(1.08)' },
    };

    const pbState = {
        mode: 'strip',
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
            loadPbImage(PHOTOBOOTH_CONFIG.decorTop),
            loadPbImage(PHOTOBOOTH_CONFIG.decorBottom),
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
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupPhotoboothDialogDismiss);
    } else {
        setupPhotoboothDialogDismiss();
    }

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
            if (msg) msg.textContent = 'Kamera tidak tersedia di browser ini. Silakan unggah foto langsung dari galeri HP Anda.';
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

    function drawDecorImageContain(ctx, img, x, y, boxW, boxH, flipX = false, alpha = 0.85) {
        if (!img || !img.naturalWidth) return;
        const ratio = Math.min(boxW / img.naturalWidth, boxH / img.naturalHeight);
        const w = img.naturalWidth * ratio;
        const h = img.naturalHeight * ratio;
        ctx.save();
        ctx.globalAlpha = alpha;
        if (flipX) {
            ctx.translate(x + boxW, y);
            ctx.scale(-1, 1);
            ctx.drawImage(img, 0, 0, w, h);
        } else {
            ctx.drawImage(img, x, y, w, h);
        }
        ctx.restore();
    }

    function drawRagnalaWatermark(ctx, W, y, theme) {
        const text = '✦  INVITATION BY RAGNALA';
        ctx.save();
        ctx.font = `600 18px ${PHOTOBOOTH_CONFIG.sansFont}`;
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

        const frames = PHOTOBOOTH_CONFIG.frames || {};
        const theme = frames[pbState.theme] || frames.ivory || Object.values(frames)[0];
        const isStrip = pbState.mode === 'strip';
        const W = isStrip ? 900 : 1080;
        const H = isStrip ? 2100 : 1350;
        canvas.width = W;
        canvas.height = H;

        ctx.fillStyle = theme.bg;
        ctx.fillRect(0, 0, W, H);

        ctx.strokeStyle = theme.cardBorder;
        ctx.lineWidth = 4;
        ctx.strokeRect(24, 24, W - 48, H - 48);
        ctx.lineWidth = 1.5;
        ctx.globalAlpha = 0.45;
        ctx.strokeRect(36, 36, W - 72, H - 72);
        ctx.globalAlpha = 1;

        drawDecorImageContain(ctx, pbState.decorTopImg, 18, 12, 220, 136, false, 0.85);
        drawDecorImageContain(ctx, pbState.decorTopImg, W - 238, 12, 220, 136, true, 0.85);

        if (isStrip) {
            ctx.fillStyle = theme.subColor;
            ctx.textAlign = 'center';
            ctx.font = `600 18px ${PHOTOBOOTH_CONFIG.sansFont}`;
            ctx.fillText('THE WEDDING OF', W / 2, 108);

            ctx.fillStyle = theme.titleColor;
            ctx.font = `66px ${PHOTOBOOTH_CONFIG.scriptFont}`;
            ctx.fillText(PHOTOBOOTH_CONFIG.coupleNames, W / 2, 178, W - 140);

            ctx.fillStyle = theme.subColor;
            ctx.font = `500 22px ${PHOTOBOOTH_CONFIG.serifFont}`;
            ctx.fillText(PHOTOBOOTH_CONFIG.eventDate, W / 2, 218, W - 140);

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

            drawDecorImageContain(ctx, pbState.decorBottomImg, 22, H - 205, 195, 160, false, 0.72);
            drawDecorImageContain(ctx, pbState.decorBottomImg, W - 217, H - 205, 195, 160, true, 0.72);

            ctx.fillStyle = theme.titleColor;
            ctx.textAlign = 'center';
            ctx.font = `italic 24px ${PHOTOBOOTH_CONFIG.serifFont}`;
            ctx.fillText(PHOTOBOOTH_CONFIG.eventLocation, W / 2, 1955, W - 260);

            if (pbState.customFrameImg) {
                ctx.drawImage(pbState.customFrameImg, 0, 0, W, H);
            }
            drawRagnalaWatermark(ctx, W, 2022, theme);
        } else {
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

            drawDecorImageContain(ctx, pbState.decorBottomImg, 22, H - 210, 210, 172, false, 0.78);
            drawDecorImageContain(ctx, pbState.decorBottomImg, W - 232, H - 210, 210, 172, true, 0.78);

            ctx.textAlign = 'center';
            ctx.fillStyle = theme.subColor;
            ctx.font = `600 18px ${PHOTOBOOTH_CONFIG.sansFont}`;
            ctx.fillText('THE WEDDING OF', W / 2, 86);

            ctx.fillStyle = theme.titleColor;
            ctx.font = `74px ${PHOTOBOOTH_CONFIG.scriptFont}`;
            ctx.fillText(PHOTOBOOTH_CONFIG.coupleNames, W / 2, 1140, W - 200);

            ctx.fillStyle = theme.subColor;
            ctx.font = `500 24px ${PHOTOBOOTH_CONFIG.serifFont}`;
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
</script>
@endonce
@endif
