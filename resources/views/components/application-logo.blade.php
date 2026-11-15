<svg viewBox="0 0 256 256" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <defs>
        <linearGradient id="appLogoGold" x1="15%" y1="0%" x2="85%" y2="100%">
            <stop offset="0%" stop-color="#9E691A" />
            <stop offset="20%" stop-color="#DFAC42" />
            <stop offset="38%" stop-color="#FFF5C2" />
            <stop offset="52%" stop-color="#F2C457" />
            <stop offset="75%" stop-color="#B27821" />
            <stop offset="90%" stop-color="#FEDD7E" />
            <stop offset="100%" stop-color="#7B4E0D" />
        </linearGradient>
        <radialGradient id="appLogoSpark" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#FFFFFF" />
            <stop offset="25%" stop-color="#FFF8D6" />
            <stop offset="60%" stop-color="#F3C352" />
            <stop offset="100%" stop-color="#B27821" />
        </radialGradient>
        <filter id="appLogoGlow" x="-30%" y="-30%" width="160%" height="160%">
            <feGaussianBlur stdDeviation="3" result="blur" />
            <feComposite in="SourceGraphic" in2="blur" operator="over" />
        </filter>
    </defs>
    <g transform="translate(128, 128) scale(0.80) translate(-128, -128)">
        <!-- Loop 1: Upper-Left Ribbon -->
        <path fill="currentColor" fill-rule="evenodd" d="
            M 76,32
            C 120,32 156,68 156,112
            C 156,130 150,146 140,160
            L 162,182
            C 180,162 192,136 192,108
            C 192,44 140,-8 76,-8
            C 30,-8 -8,30 -8,76
            C -8,104 4,130 24,150
            L 46,128
            C 36,114 30,98 30,80
            C 30,54 50,32 76,32
            Z
        "/>
        <!-- Loop 2: Lower-Right Ribbon -->
        <path fill="currentColor" fill-rule="evenodd" d="
            M 180,224
            C 136,224 100,188 100,144
            C 100,126 106,110 116,96
            L 94,74
            C 76,94 64,120 64,148
            C 64,212 116,264 180,264
            C 226,264 264,226 264,180
            C 264,152 252,126 232,106
            L 210,128
            C 220,142 226,158 226,176
            C 226,202 206,224 180,224
            Z
        "/>
        <!-- Center Celebration Sparkle (Diamond Star of Joy) -->
        <circle cx="136" cy="128" r="14" fill="#F3C352" opacity="0.35" filter="url(#appLogoGlow)" />
        <path fill="url(#appLogoSpark)" d="
            M 136,110
            Q 136,128 118,128
            Q 136,128 136,146
            Q 136,128 154,128
            Q 136,128 136,110
            Z
        "/>
        <circle cx="136" cy="128" r="2.5" fill="#FFFFFF" />
    </g>
</svg>
