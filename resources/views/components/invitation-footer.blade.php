@props([
    'theme' => 'renjana', // 'renjana'|'emerald', 'asmaraloka'|'gold', 'dark', 'ivory'
    'brandName' => 'Invitation by Ragnala',
    'websiteUrl' => 'https://invitation.ragnala.com',
    'instagramUrl' => 'https://www.instagram.com/ragnala.com/',
    'invitation' => null,
])

@php
    // Normalize theme aliases
    $activeTheme = match($theme) {
        'nilanjana', 'dusty-blue', 'blue', 'khitanan-2' => 'nilanjana',
        'renjana', 'emerald', 'emerald-light', 'light', 'khitanan-1' => 'renjana',
        'asmaraloka', 'gold', 'gold-dark' => 'asmaraloka',
        'dark', 'slate' => 'dark',
        'ivory' => 'ivory',
        default => 'renjana',
    };

    $config = match($activeTheme) {
        'nilanjana' => [
            'bg' => 'linear-gradient(180deg, rgba(255, 248, 237, 0.8) 0%, rgba(240, 244, 248, 0.98) 100%)',
            'border' => 'rgba(104, 126, 150, 0.22)',
            'glow' => '#687e96',
            'titleColor' => '#485e75',
            'titleFont' => "'Bodoni', 'Bodoni Moda', Georgia, serif",
            'badgeBg' => 'rgba(104, 126, 150, 0.12)',
            'badgeColor' => '#485e75',
            'taglineColor' => '#687e96',
            'accentColor' => '#687e96',
            'emblemBg' => 'rgba(104, 126, 150, 0.08)',
            'emblemBorder' => 'rgba(104, 126, 150, 0.25)',
            'emblemColor' => '#485e75',
            'iconBtnBg' => '#ffffff',
            'iconBtnBorder' => 'rgba(104, 126, 150, 0.25)',
            'iconBtnColor' => '#485e75',
            'iconBtnHoverBg' => '#687e96',
            'iconBtnHoverColor' => '#ffffff',
            'urlColor' => '#485e75',
            'copyrightColor' => '#8396a8',
        ],
        'renjana' => [
            'bg' => 'linear-gradient(180deg, rgba(251, 248, 242, 0.5) 0%, rgba(244, 237, 227, 0.95) 100%)',
            'border' => 'rgba(31, 109, 113, 0.12)',
            'glow' => '#1f6d71',
            'titleColor' => '#1f6d71',
            'titleFont' => "'Playfair Display', Georgia, serif",
            'badgeBg' => 'rgba(31, 109, 113, 0.1)',
            'badgeColor' => '#1f6d71',
            'taglineColor' => '#5d6761',
            'accentColor' => '#1f6d71',
            'emblemBg' => 'rgba(31, 109, 113, 0.06)',
            'emblemBorder' => 'rgba(31, 109, 113, 0.22)',
            'emblemColor' => '#1f6d71',
            'iconBtnBg' => '#ffffff',
            'iconBtnBorder' => 'rgba(31, 109, 113, 0.22)',
            'iconBtnColor' => '#1f6d71',
            'iconBtnHoverBg' => '#1f6d71',
            'iconBtnHoverColor' => '#ffffff',
            'urlColor' => '#1f6d71',
            'copyrightColor' => '#7e8c85',
        ],
        'asmaraloka' => [
            'bg' => 'linear-gradient(180deg, rgba(28, 25, 23, 0.85) 0%, #0d0c0a 100%)',
            'border' => 'rgba(212, 175, 55, 0.22)',
            'glow' => '#d4af37',
            'titleColor' => '#fef08a',
            'titleFont' => "'Plus Jakarta Sans', system-ui, sans-serif",
            'badgeBg' => 'rgba(212, 175, 55, 0.2)',
            'badgeColor' => '#fde047',
            'taglineColor' => '#a8a29e',
            'accentColor' => '#d4af37',
            'emblemBg' => 'rgba(255, 255, 255, 0.04)',
            'emblemBorder' => 'rgba(212, 175, 55, 0.35)',
            'emblemColor' => '#d4af37',
            'iconBtnBg' => 'rgba(255, 255, 255, 0.04)',
            'iconBtnBorder' => 'rgba(212, 175, 55, 0.35)',
            'iconBtnColor' => '#fde047',
            'iconBtnHoverBg' => '#d4af37',
            'iconBtnHoverColor' => '#18181b',
            'urlColor' => '#fde047',
            'copyrightColor' => '#78716c',
        ],
        'dark' => [
            'bg' => 'linear-gradient(180deg, rgba(15, 23, 42, 0.95) 0%, rgba(2, 6, 23, 1) 100%)',
            'border' => 'rgba(255, 255, 255, 0.08)',
            'glow' => '#38bdf8',
            'titleColor' => '#ffffff',
            'titleFont' => "'Plus Jakarta Sans', system-ui, sans-serif",
            'badgeBg' => 'rgba(56, 189, 248, 0.15)',
            'badgeColor' => '#38bdf8',
            'taglineColor' => '#94a3b8',
            'accentColor' => '#38bdf8',
            'emblemBg' => 'rgba(255, 255, 255, 0.05)',
            'emblemBorder' => 'rgba(56, 189, 248, 0.3)',
            'emblemColor' => '#38bdf8',
            'iconBtnBg' => 'rgba(255, 255, 255, 0.05)',
            'iconBtnBorder' => 'rgba(255, 255, 255, 0.15)',
            'iconBtnColor' => '#e2e8f0',
            'iconBtnHoverBg' => '#38bdf8',
            'iconBtnHoverColor' => '#0f172a',
            'urlColor' => '#38bdf8',
            'copyrightColor' => '#64748b',
        ],
        'ivory' => [
            'bg' => 'linear-gradient(180deg, #faf7f2 0%, #f3eee6 100%)',
            'border' => 'rgba(180, 150, 120, 0.2)',
            'glow' => '#b49678',
            'titleColor' => '#3a322d',
            'titleFont' => "'Playfair Display', Georgia, serif",
            'badgeBg' => 'rgba(180, 150, 120, 0.15)',
            'badgeColor' => '#8b6f53',
            'taglineColor' => '#6e655f',
            'accentColor' => '#8b6f53',
            'emblemBg' => 'rgba(180, 150, 120, 0.08)',
            'emblemBorder' => 'rgba(180, 150, 120, 0.25)',
            'emblemColor' => '#8b6f53',
            'iconBtnBg' => '#ffffff',
            'iconBtnBorder' => 'rgba(180, 150, 120, 0.3)',
            'iconBtnColor' => '#8b6f53',
            'iconBtnHoverBg' => '#8b6f53',
            'iconBtnHoverColor' => '#ffffff',
            'urlColor' => '#8b6f53',
            'copyrightColor' => '#8c827a',
        ],
    };
@endphp

<footer class="bb-global-invitation-footer bb-theme-{{ $activeTheme }}" style="
    position: relative;
    width: 100%;
    background: {{ $config['bg'] }};
    padding: 42px 24px 34px;
    text-align: center;
    border-top: 1px solid {{ $config['border'] }};
    overflow: hidden;
    z-index: 10;
">
    {{-- Subtle Decorative Top Accent Glow --}}
    <div style="
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 160px;
        height: 1px;
        background: linear-gradient(90deg, transparent, {{ $config['glow'] }}, transparent);
        opacity: 0.7;
    "></div>

    <div style="max-width: 420px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; gap: 14px;">
        {{-- Brand Monogram / Emblem --}}
        <div style="
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: {{ $config['emblemBg'] }};
            border: 1px solid {{ $config['emblemBorder'] }};
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
            color: {{ $config['emblemColor'] }};
        ">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
            </svg>
        </div>

        {{-- Brand Title & Tagline --}}
        <div>
            <div style="
                font-family: {{ $config['titleFont'] }};
                font-size: 1.2rem;
                font-weight: 700;
                letter-spacing: 0.5px;
                color: {{ $config['titleColor'] }};
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 7px;
            ">
                <span>{{ $brandName }}</span>
                <span style="
                    font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
                    font-size: 0.68rem;
                    font-weight: 600;
                    padding: 2px 7px;
                    border-radius: 9999px;
                    background: {{ $config['badgeBg'] }};
                    color: {{ $config['badgeColor'] }};
                    letter-spacing: 1px;
                    text-transform: uppercase;
                ">Official</span>
            </div>
            <p style="
                font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
                font-size: 0.78rem;
                color: {{ $config['taglineColor'] }};
                margin-top: 5px;
                line-height: 1.45;
            ">
                Setiap kabar bahagia layak dirayakan dengan meriah.
            </p>
        </div>

        {{-- Social Icons & Website Link --}}
        <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-top: 2px;">
            {{-- Instagram Icon Button --}}
            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" title="Instagram: @ragnala.com" aria-label="Instagram Invitation by Ragnala" style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                border-radius: 50%;
                background: {{ $config['iconBtnBg'] }};
                border: 1px solid {{ $config['iconBtnBorder'] }};
                color: {{ $config['iconBtnColor'] }};
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
                text-decoration: none;
                transition: all 0.25s ease;
            " onmouseover="this.style.background='{{ $config['iconBtnHoverBg'] }}'; this.style.borderColor='{{ $config['iconBtnHoverBg'] }}'; this.style.color='{{ $config['iconBtnHoverColor'] }}'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='{{ $config['iconBtnBg'] }}'; this.style.borderColor='{{ $config['iconBtnBorder'] }}'; this.style.color='{{ $config['iconBtnColor'] }}'; this.style.transform='none';">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line>
                </svg>
            </a>

            {{-- Website Globe Icon Button --}}
            <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer" title="Website invitation.ragnala.com" aria-label="Website Invitation by Ragnala" style="
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                border-radius: 50%;
                background: {{ $config['iconBtnBg'] }};
                border: 1px solid {{ $config['iconBtnBorder'] }};
                color: {{ $config['iconBtnColor'] }};
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
                text-decoration: none;
                transition: all 0.25s ease;
            " onmouseover="this.style.background='{{ $config['iconBtnHoverBg'] }}'; this.style.borderColor='{{ $config['iconBtnHoverBg'] }}'; this.style.color='{{ $config['iconBtnHoverColor'] }}'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='{{ $config['iconBtnBg'] }}'; this.style.borderColor='{{ $config['iconBtnBorder'] }}'; this.style.color='{{ $config['iconBtnColor'] }}'; this.style.transform='none';">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="2" x2="22" y1="12" y2="12"></line>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
            </a>
        </div>

        {{-- Website URL Link Text --}}
        <div style="margin-top: -4px;">
            <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer" style="
                font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
                font-size: 0.8rem;
                font-weight: 600;
                color: {{ $config['urlColor'] }};
                text-decoration: none;
                letter-spacing: 0.4px;
                transition: opacity 0.2s ease;
                display: inline-flex;
                align-items: center;
                gap: 4px;
            " onmouseover="this.style.opacity='0.75'; this.style.textDecoration='underline';" onmouseout="this.style.opacity='1'; this.style.textDecoration='none';">
                <span>invitation.ragnala.com</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="7" y1="17" x2="17" y2="7"></line>
                    <polyline points="7 7 17 7 17 17"></polyline>
                </svg>
            </a>
        </div>

        {{-- Lini Ekosistem Ragnala --}}
        <div style="
            margin-top: 4px;
            padding-top: 12px;
            border-top: 1px solid {{ $config['border'] }};
            width: 100%;
        ">
            <div style="
                font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
                font-size: 0.64rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1.2px;
                color: {{ $config['taglineColor'] }};
                opacity: 0.85;
                margin-bottom: 8px;
            ">
                Lini Ekosistem Ragnala
            </div>
            <div style="
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 6px;
                font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
                font-size: 0.7rem;
            ">
                <a href="https://ragnala.com" target="_blank" rel="noopener noreferrer" style="
                    padding: 4px 10px;
                    border-radius: 9999px;
                    border: 1px solid {{ $config['border'] }};
                    background: {{ $config['emblemBg'] }};
                    color: {{ $config['taglineColor'] }};
                    text-decoration: none;
                    font-weight: 600;
                ">ragnala.com</a>
                <a href="https://invitation.ragnala.com" target="_blank" rel="noopener noreferrer" style="
                    padding: 4px 10px;
                    border-radius: 9999px;
                    border: 1px solid {{ $config['emblemBorder'] }};
                    background: {{ $config['badgeBg'] }};
                    color: {{ $config['badgeColor'] }};
                    text-decoration: none;
                    font-weight: 700;
                ">Invitation</a>
                <a href="https://photobooth.ragnala.com" target="_blank" rel="noopener noreferrer" style="
                    padding: 4px 10px;
                    border-radius: 9999px;
                    border: 1px solid {{ $config['border'] }};
                    background: {{ $config['emblemBg'] }};
                    color: {{ $config['taglineColor'] }};
                    text-decoration: none;
                    font-weight: 600;
                ">Photobooth</a>
                <a href="https://tech.ragnala.com" target="_blank" rel="noopener noreferrer" style="
                    padding: 4px 10px;
                    border-radius: 9999px;
                    border: 1px solid {{ $config['border'] }};
                    background: {{ $config['emblemBg'] }};
                    color: {{ $config['taglineColor'] }};
                    text-decoration: none;
                    font-weight: 600;
                ">Tech</a>
            </div>
        </div>

        {{-- Copyright --}}
        <div style="
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            font-size: 0.72rem;
            color: {{ $config['copyrightColor'] }};
            letter-spacing: 0.4px;
            opacity: 0.85;
            margin-top: 2px;
        ">
            &copy; {{ date('Y') }} Invitation by Ragnala. All Rights Reserved.
        </div>
    </div>
</footer>
