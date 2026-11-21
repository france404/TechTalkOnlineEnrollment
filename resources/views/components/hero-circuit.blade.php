{{--
    Futuristic smartphone motherboard schematic illustration.
    Pure SVG: no external images required, fully responsive, neon TechTalk styling.
--}}
<svg viewBox="0 0 520 620" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Smartphone motherboard schematic" class="{{ $attributes->get('class', 'h-full w-full') }}">
    <defs>
        <linearGradient id="tt-board" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#0C141B" />
            <stop offset="100%" stop-color="#05090D" />
        </linearGradient>
        <linearGradient id="tt-mint" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="#5FFFA1" />
            <stop offset="100%" stop-color="#B7F500" />
        </linearGradient>
        <filter id="tt-glow" x="-50%" y="-50%" width="200%" height="200%">
            <feGaussianBlur stdDeviation="6" result="blur" />
            <feMerge>
                <feMergeNode in="blur" />
                <feMergeNode in="SourceGraphic" />
            </feMerge>
        </filter>
    </defs>

    {{-- Ambient board glow --}}
    <ellipse cx="260" cy="310" rx="230" ry="290" fill="#5FFFA1" opacity="0.05" />

    {{-- Main board --}}
    <rect x="140" y="60" width="240" height="500" rx="30" fill="url(#tt-board)" stroke="#18252B" stroke-width="2" />

    {{-- Board grid pattern --}}
    <g stroke="#18252B" stroke-width="1" opacity="0.9">
        @foreach (range(0, 12) as $i)
            <line x1="160" y1="{{ 90 + $i * 35 }}" x2="360" y2="{{ 90 + $i * 35 }}" />
        @endforeach
        @foreach (range(0, 6) as $i)
            <line x1="{{ 165 + $i * 35 }}" y1="80" x2="{{ 165 + $i * 35 }}" y2="540" />
        @endforeach
    </g>

    {{-- Circuit traces --}}
    <g stroke="url(#tt-mint)" stroke-width="1.6" fill="none" opacity="0.65" stroke-linecap="round">
        <path d="M170 120 L230 120 L230 160 L300 160" />
        <path d="M350 120 L300 120 L300 200" />
        <path d="M170 250 L210 250 L210 300 L280 300 L280 340" />
        <path d="M350 250 L310 250 L310 380" />
        <path d="M200 420 L200 470 L270 470 L270 500" />
        <path d="M330 430 L330 480" />
        <circle cx="170" cy="120" r="4" fill="#5FFFA1" stroke="none" />
        <circle cx="350" cy="120" r="4" fill="#5FFFA1" stroke="none" />
        <circle cx="170" cy="250" r="4" fill="#5FFFA1" stroke="none" />
        <circle cx="350" cy="250" r="4" fill="#5FFFA1" stroke="none" />
        <circle cx="200" cy="420" r="4" fill="#5FFFA1" stroke="none" />
        <circle cx="330" cy="430" r="4" fill="#5FFFA1" stroke="none" />
    </g>

    {{-- Central processor chip --}}
    <g filter="url(#tt-glow)">
        <rect x="215" y="215" width="90" height="90" rx="12" fill="#080F15" stroke="#5FFFA1" stroke-width="2" />
        <rect x="228" y="228" width="64" height="64" rx="8" fill="none" stroke="#5FFFA1" stroke-width="1" opacity="0.5" />
        <circle cx="260" cy="260" r="18" fill="none" stroke="url(#tt-mint)" stroke-width="1.5" />
        <circle cx="260" cy="260" r="7" fill="#5FFFA1" />
    </g>

    {{-- Chip pins --}}
    <g stroke="#5FFFA1" stroke-width="2" opacity="0.8">
        @foreach (range(0, 5) as $i)
            <line x1="{{ 220 + $i * 16 }}" y1="215" x2="{{ 220 + $i * 16 }}" y2="205" />
            <line x1="{{ 220 + $i * 16 }}" y1="305" x2="{{ 220 + $i * 16 }}" y2="315" />
        @endforeach
    </g>

    {{-- Secondary chips --}}
    <g>
        <rect x="168" y="105" width="52" height="40" rx="8" fill="#080F15" stroke="#18252B" stroke-width="1.5" />
        <rect x="300" y="105" width="52" height="40" rx="8" fill="#080F15" stroke="#18252B" stroke-width="1.5" />
        <rect x="168" y="440" width="52" height="40" rx="8" fill="#080F15" stroke="#00E5FF" stroke-width="1.5" />
        <rect x="302" y="440" width="52" height="40" rx="8" fill="#080F15" stroke="#18252B" stroke-width="1.5" />
    </g>

    {{-- NAND / storage chips label --}}
    <g font-family="Orbitron, monospace" font-size="9" fill="#5FFFA1" opacity="0.9">
        <text x="177" y="130" letter-spacing="2">NAND</text>
        <text x="309" y="130" letter-spacing="2">PMIC</text>
        <text x="172" y="465" letter-spacing="1" fill="#00E5FF">BASEBAND</text>
        <text x="312" y="465" letter-spacing="2">RF</text>
    </g>

    {{-- CPU label --}}
    <text x="243" y="272" font-family="Orbitron, monospace" font-size="11" fill="#F4F7FF" letter-spacing="3">CPU</text>

    {{-- Camera module circle --}}
    <circle cx="260" cy="105" r="0" fill="none" />

    {{-- Connector slots --}}
    <g>
        <rect x="235" y="66" width="50" height="10" rx="4" fill="#080F15" stroke="#18252B" stroke-width="1.5" />
        <rect x="235" y="545" width="50" height="10" rx="4" fill="#080F15" stroke="#18252B" stroke-width="1.5" />
    </g>

    {{-- Soldering tool hologram marks --}}
    <g opacity="0.85">
        <circle cx="445" cy="140" r="26" fill="none" stroke="#5FFFA1" stroke-width="1.5" stroke-dasharray="4 6" />
        <circle cx="445" cy="140" r="40" fill="none" stroke="#5FFFA1" stroke-width="1" stroke-dasharray="3 8" opacity="0.5" />
        <path d="M445 126 L445 154 M431 140 L459 140" stroke="#5FFFA1" stroke-width="2" stroke-linecap="round" />
    </g>

    <g opacity="0.7">
        <rect x="42" y="420" width="66" height="66" rx="10" fill="#080F15" stroke="#18252B" stroke-width="1.5" />
        <g stroke="#B7F500" stroke-width="1.5" fill="none">
            <path d="M55 445 L75 425 L95 445" />
            <path d="M55 455 L75 435" opacity="0.5" />
        </g>
        <text x="55" y="478" font-family="Orbitron, monospace" font-size="8" fill="#B7F500" letter-spacing="1">DIAG</text>
    </g>

    {{-- Floating data particles --}}
    <g fill="#5FFFA1">
        <circle cx="120" cy="90" r="2.5" opacity="0.7" />
        <circle cx="410" cy="240" r="2" opacity="0.5" />
        <circle cx="90" cy="220" r="2" opacity="0.6" />
        <circle cx="450" cy="360" r="2.5" opacity="0.7" />
        <circle cx="150" cy="560" r="2" opacity="0.5" />
        <circle cx="380" cy="575" r="2" opacity="0.6" />
    </g>

    {{-- Scan line --}}
    <g class="scanline" opacity="0.35">
        <rect x="140" y="60" width="240" height="3" fill="url(#tt-mint)" />
    </g>

    {{-- Corner brackets --}}
    <g stroke="#5FFFA1" stroke-width="2" fill="none" opacity="0.9">
        <path d="M30 40 L30 90 M30 40 L80 40" stroke-linecap="round" />
        <path d="M490 40 L490 90 M490 40 L440 40" stroke-linecap="round" />
        <path d="M30 580 L30 530 M30 580 L80 580" stroke-linecap="round" />
        <path d="M490 580 L490 530 M490 580 L440 580" stroke-linecap="round" />
    </g>
</svg>
