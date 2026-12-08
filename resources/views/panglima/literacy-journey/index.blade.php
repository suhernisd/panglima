<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>PANGLIMA — Petualang Literasi Masyarakat</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Cinzel Decorative, Cinzel & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700;900&family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'royal': ['"Cinzel Decorative"', 'serif'],
                        'title': ['"Cinzel"', 'serif'],
                        'sans': ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        royal: {
                            gold: '#f5c542',
                            goldLight: '#ffe89e',
                            goldDark: '#b38219',
                            crimson: '#7a1622',
                            crimsonDark: '#4a0911',
                            midnight: '#0c101d',
                            slate: '#171f33',
                            parchment: '#f4e8d1',
                            parchmentDark: '#dcc69e',
                            ink: '#2b1d12'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Royal RPG Styling & Animations */
        * {
            box-sizing: border-box;
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            height: 100dvh;
            max-height: 100dvh;
            width: 100%;
            margin: 0;
            padding: 0;
            background-color: #090d16;
            color: #f4e8d1;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Rotating Magic Rune Ring */
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes spinReverseSlow {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }

        .rune-ring-cw { animation: spinSlow 18s linear infinite; }
        .rune-ring-ccw { animation: spinReverseSlow 24s linear infinite; }

        /* Pulse Glow for Active Node */
        @keyframes activePulse {
            0%, 100% { box-shadow: 0 0 15px rgba(245, 197, 66, 0.5), 0 0 35px rgba(245, 197, 66, 0.3); transform: scale(1); }
            50% { box-shadow: 0 0 28px rgba(245, 197, 66, 0.9), 0 0 55px rgba(255, 170, 0, 0.6); transform: scale(1.06); }
        }

        .node-active-pulse {
            animation: activePulse 2.4s ease-in-out infinite;
        }

        /* Animated Dashed Road */
        @keyframes dashFlow {
            to { stroke-dashoffset: -48; }
        }

        .road-flow-active {
            stroke-dasharray: 12 12;
            animation: dashFlow 1.5s linear infinite;
        }

        /* Royal Parchment Texture */
        .parchment-card {
            background: 
                radial-gradient(circle at top left, rgba(255,255,255,0.4) 0%, transparent 45%),
                radial-gradient(circle at bottom right, rgba(139, 90, 43, 0.25) 0%, transparent 55%),
                linear-gradient(145deg, #f7ecd7 0%, #ead6b0 50%, #dec292 100%);
            box-shadow: 
                0 25px 60px -12px rgba(0, 0, 0, 0.85),
                inset 0 0 0 3px #b38219,
                inset 0 0 25px rgba(107, 68, 35, 0.35);
        }

        /* RPG Metallic Button */
        .btn-royal-gold {
            background: linear-gradient(180deg, #ffe285 0%, #e0a82e 50%, #b37b12 100%);
            border: 2px solid #fff0b8;
            box-shadow: 0 4px 15px rgba(245, 197, 66, 0.45), inset 0 1px 1px rgba(255, 255, 255, 0.8);
            color: #2b1804;
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-royal-gold:hover:not(:disabled) {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 25px rgba(245, 197, 66, 0.75), inset 0 1px 2px rgba(255, 255, 255, 0.9);
            filter: brightness(1.07);
        }

        .btn-royal-gold:active:not(:disabled) {
            transform: translateY(1px) scale(0.98);
        }

        .btn-royal-crimson {
            background: linear-gradient(180deg, #a82032 0%, #7a1622 55%, #4f0a13 100%);
            border: 2px solid #d98a4e;
            box-shadow: 0 4px 15px rgba(122, 22, 34, 0.5), inset 0 1px 1px rgba(255, 200, 180, 0.35);
            color: #fcefd9;
            transition: all 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-royal-crimson:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(180, 35, 50, 0.65);
            filter: brightness(1.1);
        }

        /* Modal Zoom Entrance */
        @keyframes modalZoomIn {
            0% { opacity: 0; transform: scale(0.82) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        .animate-modal-in {
            animation: modalZoomIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* Banner Celebration Pop */
        @keyframes bannerReveal {
            0% { opacity: 0; transform: scale(0.5) translateY(-30px); }
            70% { opacity: 1; transform: scale(1.05) translateY(0); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        .animate-banner {
            animation: bannerReveal 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        /* Responsive Node Positioning (Mobile Full 1-Screen Portrait vs Desktop Landscape) */
        .map-node-1 { left: 26%; top: 82%; }
        .map-node-2 { left: 73%; top: 61%; }
        .map-node-3 { left: 27%; top: 40%; }
        .map-node-4 { left: 73%; top: 19%; }

        @media (min-width: 768px) {
            .map-node-1 { left: 17.5%; top: 78%; }
            .map-node-2 { left: 37.5%; top: 59.3%; }
            .map-node-3 { left: 59.6%; top: 48.6%; }
            .map-node-4 { left: 79.6%; top: 27.3%; }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #0c101d; }
        ::-webkit-scrollbar-thumb { background: #b38219; border-radius: 99px; }
    </style>
</head>
<body class="h-[100dvh] max-h-[100dvh] w-full flex flex-col justify-between overflow-hidden relative selection:bg-amber-500 selection:text-black pt-[env(safe-area-inset-top)] pb-[env(safe-area-inset-bottom)]">

    <!-- Canvas for Celebration Confetti & Magic Sparks -->
    <canvas id="fx-canvas" class="fixed inset-0 pointer-events-none z-50"></canvas>

    <!-- RPG TOP HUD (HEADS-UP DISPLAY) - COMPACT 1-SCREEN MOBILE FIT -->
    <header class="relative z-30 flex-shrink-0 w-full bg-gradient-to-b from-[#080c17]/95 via-[#11182b]/95 to-[#0c1120]/90 backdrop-blur-md border-b border-amber-500/30 px-2.5 py-1.5 sm:px-6 sm:py-2.5 md:px-8">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-1.5 sm:gap-2.5">
            
            <!-- Top Row on Mobile: Crest + Title + Audio/Reset Buttons -->
            <div class="w-full md:w-auto flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 sm:gap-3.5 min-w-0">
                    <div class="relative w-8 h-8 sm:w-12 sm:h-12 md:w-14 md:h-14 rounded-lg sm:rounded-xl bg-gradient-to-br from-amber-300 via-amber-600 to-red-900 p-0.5 shadow-lg shadow-amber-500/25 flex-shrink-0">
                        <div class="w-full h-full bg-[#121726] rounded-[7px] sm:rounded-[10px] flex items-center justify-center">
                            <svg class="w-5 h-5 sm:w-8 sm:h-8 text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M3 18h18M4 15l2-9 6 4 6-4 2 9H4z" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="5" r="1.5" fill="currentColor"/>
                                <circle cx="5" cy="6" r="1.2" fill="currentColor"/>
                                <circle cx="19" cy="6" r="1.2" fill="currentColor"/>
                            </svg>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <h1 class="font-royal text-base sm:text-2xl md:text-3xl font-black tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-amber-400 to-amber-200 drop-shadow-[0_2px_4px_rgba(0,0,0,0.9)] leading-none">
                                PANGLIMA
                            </h1>
                            <span class="text-[8px] sm:text-[10px] font-bold tracking-[0.15em] uppercase text-amber-400 bg-amber-500/15 border border-amber-500/30 px-1.5 py-0.5 rounded-full whitespace-nowrap">
                                Kerajaan Literasi
                            </span>
                        </div>
                        <p class="text-[10px] sm:text-xs md:text-sm text-amber-100/80 font-medium leading-tight truncate mt-0.5">
                            Petualang Literasi Masyarakat
                        </p>
                    </div>
                </div>

                <!-- Mobile-only Sound & Reset Quick Icons -->
                <div class="flex md:hidden items-center gap-1 flex-shrink-0">
                    <button onclick="toggleSound()" class="p-1.5 rounded-lg bg-[#161f36] active:scale-95 border border-amber-500/35 text-amber-300 transition cursor-pointer" title="Suara Efek RPG">
                        <svg class="icon-sound-on w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 5L6 9H2v6h4l5 4V5zM19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <svg class="icon-sound-off w-3.5 h-3.5 hidden text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button onclick="resetProgress()" class="p-1.5 rounded-lg bg-[#161f36] active:scale-95 border border-amber-500/35 text-amber-300/80 transition cursor-pointer" title="Ulangi Petualangan">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3 3v5h5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Player Status & Quick Quest Controls (Single Compact Row on Mobile) -->
            <div class="w-full md:w-auto flex items-center justify-between md:justify-end gap-1.5 sm:gap-3">
                
                <!-- Current Rank Badge -->
                <div class="flex items-center gap-1.5 bg-[#161f36]/90 border border-amber-500/40 rounded-lg sm:rounded-xl px-2 py-1 sm:px-3.5 sm:py-2 shadow-inner min-w-0 flex-1 sm:flex-initial">
                    <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-400 animate-ping flex-shrink-0"></div>
                    <div class="truncate">
                        <div class="text-[8px] sm:text-[10px] uppercase tracking-wider text-amber-300/70 font-semibold leading-none">Gelar</div>
                        <div id="hud-current-rank" class="font-title text-[10px] sm:text-sm md:text-base font-bold text-amber-300 truncate leading-tight mt-0.5">
                            Calon Petualang
                        </div>
                    </div>
                </div>

                <!-- Total Kingdom XP -->
                <div class="flex items-center gap-1.5 bg-[#161f36]/90 border border-amber-500/40 rounded-lg sm:rounded-xl px-2 py-1 sm:px-3.5 sm:py-2 shadow-inner flex-shrink-0">
                    <svg class="w-3.5 h-3.5 sm:w-5 sm:h-5 text-amber-400 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
                    </svg>
                    <div>
                        <div class="text-[8px] sm:text-[10px] uppercase tracking-wider text-amber-300/70 font-semibold leading-none">Total XP</div>
                        <div id="hud-total-xp" class="font-title text-[10px] sm:text-sm md:text-base font-bold text-white leading-tight mt-0.5">
                            0 <span class="text-amber-400 text-[9px] sm:text-xs">XP</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Quest Simulation Button -->
                <button id="btn-quick-quest" onclick="gainActiveXP(150)" class="btn-royal-gold rounded-lg sm:rounded-xl px-2.5 py-1.5 sm:px-3.5 sm:py-2 text-[10px] sm:text-sm font-extrabold flex items-center justify-center gap-1 cursor-pointer flex-shrink-0" title="Selesaikan misi literasi untuk menambah XP pangkat saat ini">
                    <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="sm:hidden">+150 XP</span>
                    <span class="hidden sm:inline">Misi Literasi (+150 XP)</span>
                </button>

                <!-- Desktop-only Sound & Reset Controls -->
                <div class="hidden md:flex items-center gap-1.5">
                    <button onclick="toggleSound()" class="p-2.5 rounded-xl bg-[#161f36] hover:bg-[#212e4f] border border-amber-500/30 text-amber-300 transition cursor-pointer" title="Suara Efek RPG">
                        <svg class="icon-sound-on w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 5L6 9H2v6h4l5 4V5zM19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <svg class="icon-sound-off w-4 h-4 hidden text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 5L6 9H2v6h4l5 4V5zM23 9l-6 6M17 9l6 6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button onclick="resetProgress()" class="p-2.5 rounded-xl bg-[#161f36] hover:bg-red-950/80 border border-amber-500/30 text-amber-300/80 hover:text-red-300 transition cursor-pointer" title="Ulangi Petualangan dari Awal">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M3 3v5h5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN INTERACTIVE KINGDOM MAP ARENA (FILLS REMAINING 100dvh EXACTLY) -->
    <main class="relative flex-1 min-h-0 w-full flex flex-col items-center justify-center overflow-hidden p-1.5 sm:py-3 sm:px-6">
        
        <!-- High-DPI Realistic Painted Fantasy Kingdom Canvas Container -->
        <div id="kingdom-map-container" class="relative w-full h-full max-w-6xl md:max-h-[720px] rounded-xl sm:rounded-3xl border border-amber-500/45 sm:border-2 shadow-[0_0_50px_rgba(0,0,0,0.95)] overflow-hidden bg-[#142030]">
            
            <!-- Layer 1: High-DPI Procedural Realistic Kingdom Landscape Canvas (Crisp, Zero Fog/Bubbles) -->
            <canvas id="kingdom-bg-canvas" class="absolute inset-0 w-full h-full block"></canvas>

            <!-- Layer 2: Interactive Cobblestone Pathway Overlay SVG (Desktop) -->
            <svg id="svg-path-desktop" class="hidden md:block absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1200 750" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="d-road-stone" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#8c7355"/>
                        <stop offset="50%" stop-color="#b59874"/>
                        <stop offset="100%" stop-color="#dec08a"/>
                    </linearGradient>
                    <filter id="goldGlowDesktop" x="-25%" y="-25%" width="150%" height="150%">
                        <feGaussianBlur stdDeviation="4" result="blur"/>
                        <feComposite in="SourceGraphic" in2="blur" operator="over"/>
                    </filter>
                </defs>
                <!-- Stone Road Base & Paving -->
                <path d="M 210 585 C 290 565, 360 480, 450 445 C 545 408, 620 405, 715 365 C 815 322, 875 255, 955 205" 
                      fill="none" stroke="#241b12" stroke-width="26" stroke-linecap="round" opacity="0.8"/>
                <path d="M 210 585 C 290 565, 360 480, 450 445 C 545 408, 620 405, 715 365 C 815 322, 875 255, 955 205" 
                      fill="none" stroke="url(#d-road-stone)" stroke-width="17" stroke-linecap="round"/>
                <path d="M 210 585 C 290 565, 360 480, 450 445 C 545 408, 620 405, 715 365 C 815 322, 875 255, 955 205" 
                      fill="none" stroke="#4a3a28" stroke-width="13" stroke-linecap="round" stroke-dasharray="4 8" opacity="0.65"/>

                <!-- Dynamic Progress Segments (Desktop) -->
                <path id="d-path-seg-1" d="M 210 585 C 290 565, 360 480, 450 445" fill="none" stroke="#78634a" stroke-width="5" stroke-linecap="round" class="transition-all duration-700"/>
                <path id="d-path-glow-1" d="M 210 585 C 290 565, 360 480, 450 445" fill="none" stroke="#f5c542" stroke-width="6" stroke-linecap="round" filter="url(#goldGlowDesktop)" opacity="0" class="transition-opacity duration-700"/>

                <path id="d-path-seg-2" d="M 450 445 C 545 408, 620 405, 715 365" fill="none" stroke="#78634a" stroke-width="5" stroke-linecap="round" class="transition-all duration-700"/>
                <path id="d-path-glow-2" d="M 450 445 C 545 408, 620 405, 715 365" fill="none" stroke="#f5c542" stroke-width="6" stroke-linecap="round" filter="url(#goldGlowDesktop)" opacity="0" class="transition-opacity duration-700"/>

                <path id="d-path-seg-3" d="M 715 365 C 815 322, 875 255, 955 205" fill="none" stroke="#78634a" stroke-width="5" stroke-linecap="round" class="transition-all duration-700"/>
                <path id="d-path-glow-3" d="M 715 365 C 815 322, 875 255, 955 205" fill="none" stroke="#f5c542" stroke-width="6" stroke-linecap="round" filter="url(#goldGlowDesktop)" opacity="0" class="transition-opacity duration-700"/>
            </svg>

            <!-- Layer 2B: Interactive Cobblestone Pathway Overlay SVG (Mobile Portrait) -->
            <svg id="svg-path-mobile" class="block md:hidden absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 600 900" preserveAspectRatio="none">
                <defs>
                    <filter id="goldGlowMobile" x="-25%" y="-25%" width="150%" height="150%">
                        <feGaussianBlur stdDeviation="4" result="blur"/>
                        <feComposite in="SourceGraphic" in2="blur" operator="over"/>
                    </filter>
                </defs>
                <path d="M 156 738 C 280 710, 445 645, 438 549 C 425 450, 175 445, 162 360 C 155 270, 345 225, 438 171" 
                      fill="none" stroke="#241b12" stroke-width="23" stroke-linecap="round" opacity="0.8"/>
                <path d="M 156 738 C 280 710, 445 645, 438 549 C 425 450, 175 445, 162 360 C 155 270, 345 225, 438 171" 
                      fill="none" stroke="#b59874" stroke-width="15" stroke-linecap="round"/>
                <path d="M 156 738 C 280 710, 445 645, 438 549 C 425 450, 175 445, 162 360 C 155 270, 345 225, 438 171" 
                      fill="none" stroke="#4a3a28" stroke-width="11" stroke-linecap="round" stroke-dasharray="4 8" opacity="0.65"/>

                <path id="m-path-seg-1" d="M 156 738 C 280 710, 445 645, 438 549" fill="none" stroke="#78634a" stroke-width="5" stroke-linecap="round" class="transition-all duration-700"/>
                <path id="m-path-glow-1" d="M 156 738 C 280 710, 445 645, 438 549" fill="none" stroke="#f5c542" stroke-width="6" stroke-linecap="round" filter="url(#goldGlowMobile)" opacity="0" class="transition-opacity duration-700"/>

                <path id="m-path-seg-2" d="M 438 549 C 425 450, 175 445, 162 360" fill="none" stroke="#78634a" stroke-width="5" stroke-linecap="round" class="transition-all duration-700"/>
                <path id="m-path-glow-2" d="M 438 549 C 425 450, 175 445, 162 360" fill="none" stroke="#f5c542" stroke-width="6" stroke-linecap="round" filter="url(#goldGlowMobile)" opacity="0" class="transition-opacity duration-700"/>

                <path id="m-path-seg-3" d="M 162 360 C 155 270, 345 225, 438 171" fill="none" stroke="#78634a" stroke-width="5" stroke-linecap="round" class="transition-all duration-700"/>
                <path id="m-path-glow-3" d="M 162 360 C 155 270, 345 225, 438 171" fill="none" stroke="#f5c542" stroke-width="6" stroke-linecap="round" filter="url(#goldGlowMobile)" opacity="0" class="transition-opacity duration-700"/>
            </svg>

            <!-- Layer 3: Subtle Crisp Edge Vignette (No Fog, No Bubbles) -->
            <div class="absolute inset-0 pointer-events-none shadow-[inset_0_0_55px_rgba(6,10,18,0.65)]"></div>

            <!-- Layer 4: Map Legend Pill (Ultra-Compact on Mobile so Node 04 has breathing room) -->
            <div class="absolute top-2 left-2 right-2 sm:top-3 sm:left-3 sm:right-auto z-20 flex items-center gap-1.5 sm:gap-2 bg-[#0d1322]/90 backdrop-blur-md border border-amber-500/45 rounded-lg sm:rounded-2xl px-2.5 py-1 sm:px-4 sm:py-2 shadow-lg">
                <span class="w-2 h-2 rounded-full bg-amber-400 flex-shrink-0"></span>
                <p class="text-[10px] sm:text-sm text-amber-100/95 leading-tight truncate">
                    Ketuk <strong class="text-amber-400">Titik Pangkat</strong> untuk misi & klaim gelar!
                </p>
            </div>

            <!-- ========================================================= -->
            <!-- Layer 5: 4 INTERACTIVE RANK NODES (RESPONSIVE COORDS)     -->
            <!-- ========================================================= -->

            <!-- NODE 01: PENJELAJAH -->
            <div id="node-wrapper-1" class="map-node-1 absolute -translate-x-1/2 -translate-y-1/2 z-20 group">
                <button onclick="openRankModal(1)" class="relative flex flex-col items-center focus:outline-none cursor-pointer touch-manipulation">
                    <div id="ring-1" class="w-14 h-14 sm:w-20 sm:h-20 md:w-24 md:h-24 rounded-full border-2 border-dashed border-amber-400/70 rune-ring-cw flex items-center justify-center transition-all duration-300 group-hover:scale-110"></div>
                    
                    <div id="medallion-1" class="absolute top-1.5 sm:top-3 w-[44px] h-[44px] sm:w-16 sm:h-16 md:w-[76px] md:h-[76px] rounded-full bg-gradient-to-b from-amber-500 via-amber-700 to-stone-900 p-0.5 sm:p-1 shadow-xl transition-transform duration-300 group-hover:scale-110 active:scale-95">
                        <div class="w-full h-full rounded-full bg-[#192136] border border-amber-300/60 flex items-center justify-center relative overflow-hidden">
                            <svg class="w-5 h-5 sm:w-8 sm:h-8 md:w-9 md:h-9 text-amber-300 drop-shadow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="12" cy="12" r="9"/>
                                <polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" fill="currentColor" fill-opacity="0.35"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-0.5 sm:mt-2 bg-[#111729]/95 border border-amber-500/55 group-hover:border-amber-300 px-2 py-0.5 sm:px-3 sm:py-1 rounded-lg sm:rounded-xl shadow-lg text-center transition-all min-w-[92px] sm:min-w-[132px]">
                        <div class="flex items-center justify-center gap-1">
                            <span class="text-[7px] sm:text-[10px] font-extrabold tracking-widest text-amber-400 uppercase">Pangkat 01</span>
                            <span id="badge-status-1" class="text-[9px] sm:text-[10px]">⚔️</span>
                        </div>
                        <div class="font-title text-[10px] sm:text-sm font-bold text-white leading-tight">Penjelajah</div>
                        <div id="mini-xp-1" class="text-[8px] sm:text-[10px] text-amber-300/85 font-semibold leading-tight">0 / 500 XP</div>
                    </div>
                </button>
            </div>

            <!-- NODE 02: CENDEKIA -->
            <div id="node-wrapper-2" class="map-node-2 absolute -translate-x-1/2 -translate-y-1/2 z-20 group">
                <button onclick="openRankModal(2)" class="relative flex flex-col items-center focus:outline-none cursor-pointer touch-manipulation">
                    <div id="ring-2" class="w-14 h-14 sm:w-20 sm:h-20 md:w-24 md:h-24 rounded-full border-2 border-dashed border-slate-500/50 rune-ring-ccw flex items-center justify-center transition-all duration-300 group-hover:scale-110"></div>
                    
                    <div id="medallion-2" class="absolute top-1.5 sm:top-3 w-[44px] h-[44px] sm:w-16 sm:h-16 md:w-[76px] md:h-[76px] rounded-full bg-gradient-to-b from-slate-500 via-slate-700 to-stone-900 p-0.5 sm:p-1 shadow-xl transition-transform duration-300 group-hover:scale-110 active:scale-95">
                        <div class="w-full h-full rounded-full bg-[#192136] border border-slate-400/40 flex items-center justify-center relative">
                            <svg class="w-5 h-5 sm:w-8 sm:h-8 md:w-9 md:h-9 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M9 7h6M9 11h4" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-0.5 sm:mt-2 bg-[#111729]/95 border border-amber-500/45 group-hover:border-amber-300 px-2 py-0.5 sm:px-3 sm:py-1 rounded-lg sm:rounded-xl shadow-lg text-center transition-all min-w-[92px] sm:min-w-[132px]">
                        <div class="flex items-center justify-center gap-1">
                            <span class="text-[7px] sm:text-[10px] font-extrabold tracking-widest text-amber-400 uppercase">Pangkat 02</span>
                            <span id="badge-status-2" class="text-[9px] sm:text-[10px]">🔒</span>
                        </div>
                        <div class="font-title text-[10px] sm:text-sm font-bold text-white leading-tight">Cendekia</div>
                        <div id="mini-xp-2" class="text-[8px] sm:text-[10px] text-amber-300/85 font-semibold leading-tight">0 / 500 XP</div>
                    </div>
                </button>
            </div>

            <!-- NODE 03: KSATRIA -->
            <div id="node-wrapper-3" class="map-node-3 absolute -translate-x-1/2 -translate-y-1/2 z-20 group">
                <button onclick="openRankModal(3)" class="relative flex flex-col items-center focus:outline-none cursor-pointer touch-manipulation">
                    <div id="ring-3" class="w-14 h-14 sm:w-20 sm:h-20 md:w-24 md:h-24 rounded-full border-2 border-dashed border-slate-500/50 rune-ring-cw flex items-center justify-center transition-all duration-300 group-hover:scale-110"></div>
                    
                    <div id="medallion-3" class="absolute top-1.5 sm:top-3 w-[44px] h-[44px] sm:w-16 sm:h-16 md:w-[76px] md:h-[76px] rounded-full bg-gradient-to-b from-slate-500 via-slate-700 to-stone-900 p-0.5 sm:p-1 shadow-xl transition-transform duration-300 group-hover:scale-110 active:scale-95">
                        <div class="w-full h-full rounded-full bg-[#192136] border border-slate-400/40 flex items-center justify-center relative">
                            <svg class="w-5 h-5 sm:w-8 sm:h-8 md:w-9 md:h-9 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 7v10M9 10h6" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-0.5 sm:mt-2 bg-[#111729]/95 border border-amber-500/45 group-hover:border-amber-300 px-2 py-0.5 sm:px-3 sm:py-1 rounded-lg sm:rounded-xl shadow-lg text-center transition-all min-w-[92px] sm:min-w-[132px]">
                        <div class="flex items-center justify-center gap-1">
                            <span class="text-[7px] sm:text-[10px] font-extrabold tracking-widest text-amber-400 uppercase">Pangkat 03</span>
                            <span id="badge-status-3" class="text-[9px] sm:text-[10px]">🔒</span>
                        </div>
                        <div class="font-title text-[10px] sm:text-sm font-bold text-white leading-tight">Ksatria</div>
                        <div id="mini-xp-3" class="text-[8px] sm:text-[10px] text-amber-300/85 font-semibold leading-tight">0 / 500 XP</div>
                    </div>
                </button>
            </div>

            <!-- NODE 04: PANGLIMA - PUNCAK -->
            <div id="node-wrapper-4" class="map-node-4 absolute -translate-x-1/2 -translate-y-1/2 z-20 group">
                <button onclick="openRankModal(4)" class="relative flex flex-col items-center focus:outline-none cursor-pointer touch-manipulation">
                    <div class="absolute -top-2.5 sm:-top-4 px-1.5 py-0.5 rounded-full bg-gradient-to-r from-red-800 via-amber-600 to-red-800 border border-amber-300 text-[7px] sm:text-[9px] font-black tracking-widest text-amber-100 uppercase shadow-md z-30 whitespace-nowrap">
                        ★ Puncak ★
                    </div>

                    <div id="ring-4" class="w-16 h-16 sm:w-24 sm:h-24 md:w-28 md:h-28 rounded-full border-2 border-dashed border-amber-500/40 rune-ring-ccw flex items-center justify-center transition-all duration-300 group-hover:scale-110"></div>
                    
                    <div id="medallion-4" class="absolute top-1.5 sm:top-3 w-[50px] h-[50px] sm:w-[74px] sm:h-[74px] md:w-[88px] md:h-[88px] rounded-full bg-gradient-to-b from-slate-500 via-slate-700 to-stone-900 p-0.5 sm:p-1 shadow-2xl transition-transform duration-300 group-hover:scale-110 active:scale-95">
                        <div class="w-full h-full rounded-full bg-[#192136] border-2 border-amber-400/50 flex items-center justify-center relative">
                            <svg class="w-6 h-6 sm:w-9 sm:h-9 md:w-11 md:h-11 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M2 19h20M3 16l2-10 7 5 7-5 2 10H3z" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="5" r="1.5" fill="currentColor"/>
                                <circle cx="4.5" cy="6" r="1.2" fill="currentColor"/>
                                <circle cx="19.5" cy="6" r="1.2" fill="currentColor"/>
                            </svg>
                        </div>
                    </div>

                    <div class="mt-0.5 sm:mt-2 bg-gradient-to-b from-[#2b1016]/95 to-[#111729]/95 border border-amber-400/65 group-hover:border-amber-200 px-2.5 py-0.5 sm:px-3.5 sm:py-1.5 rounded-lg sm:rounded-xl shadow-xl text-center transition-all min-w-[98px] sm:min-w-[145px]">
                        <div class="flex items-center justify-center gap-1">
                            <span class="text-[7px] sm:text-[10px] font-extrabold tracking-widest text-amber-300 uppercase">Pangkat 04</span>
                            <span id="badge-status-4" class="text-[9px] sm:text-[10px]">🔒</span>
                        </div>
                        <div class="font-royal text-[11px] sm:text-base font-black text-amber-200 leading-tight">Panglima</div>
                        <div id="mini-xp-4" class="text-[8px] sm:text-[10px] text-amber-300/90 font-semibold leading-tight">0 / 500 XP</div>
                    </div>
                </button>
            </div>

            <!-- Bottom Quick Rank Selector Strip (4-Column Grid on Mobile for Zero Overlap) -->
            <div class="absolute bottom-1.5 left-1.5 right-1.5 sm:bottom-2.5 sm:left-2.5 sm:right-2.5 z-20 grid grid-cols-4 sm:flex items-center justify-center gap-1 sm:gap-3">
                <button onclick="openRankModal(1)" class="px-1 py-1.5 sm:px-3 sm:py-1.5 rounded-lg sm:rounded-xl bg-[#111729]/90 active:bg-amber-900/70 hover:bg-amber-900/60 border border-amber-500/40 text-[9px] sm:text-xs font-semibold text-amber-200 transition cursor-pointer truncate">
                    01. Penjelajah
                </button>
                <button onclick="openRankModal(2)" class="px-1 py-1.5 sm:px-3 sm:py-1.5 rounded-lg sm:rounded-xl bg-[#111729]/90 active:bg-amber-900/70 hover:bg-amber-900/60 border border-amber-500/40 text-[9px] sm:text-xs font-semibold text-amber-200 transition cursor-pointer truncate">
                    02. Cendekia
                </button>
                <button onclick="openRankModal(3)" class="px-1 py-1.5 sm:px-3 sm:py-1.5 rounded-lg sm:rounded-xl bg-[#111729]/90 active:bg-amber-900/70 hover:bg-amber-900/60 border border-amber-500/40 text-[9px] sm:text-xs font-semibold text-amber-200 transition cursor-pointer truncate">
                    03. Ksatria
                </button>
                <button onclick="openRankModal(4)" class="px-1 py-1.5 sm:px-3 sm:py-1.5 rounded-lg sm:rounded-xl bg-gradient-to-r from-red-950/95 to-amber-950/95 active:from-red-900 hover:from-red-900 hover:to-amber-800 border border-amber-400/65 text-[9px] sm:text-xs font-bold text-amber-300 transition cursor-pointer truncate">
                    04. Panglima ★
                </button>
            </div>
        </div>
    </main>

    <!-- ===================================================================== -->
    <!-- INTERACTIVE ROYAL SCROLL MODAL (BOTTOM SHEET ON MOBILE, CARD DESKTOP) -->
    <!-- ===================================================================== -->
    <div id="rank-modal" class="fixed inset-0 z-40 hidden items-end sm:items-center justify-center p-0 sm:p-4 bg-black/80 backdrop-blur-sm">
        <!-- Modal Parchment Container -->
        <div id="rank-modal-card" class="parchment-card relative w-full max-w-lg max-h-[85dvh] overflow-y-auto rounded-t-3xl sm:rounded-3xl p-4 sm:p-8 text-royal-ink animate-modal-in">
            
            <!-- Mobile Drag Handle Indicator -->
            <div class="w-12 h-1.5 bg-amber-900/30 rounded-full mx-auto mb-3 sm:hidden"></div>

            <!-- Decorative Corner Filigree Borders -->
            <div class="hidden sm:block absolute top-3 left-3 w-6 h-6 border-t-2 border-l-2 border-amber-700/60 rounded-tl-lg pointer-events-none"></div>
            <div class="hidden sm:block absolute top-3 right-3 w-6 h-6 border-t-2 border-r-2 border-amber-700/60 rounded-tr-lg pointer-events-none"></div>
            <div class="hidden sm:block absolute bottom-3 left-3 w-6 h-6 border-b-2 border-l-2 border-amber-700/60 rounded-bl-lg pointer-events-none"></div>
            <div class="hidden sm:block absolute bottom-3 right-3 w-6 h-6 border-b-2 border-r-2 border-amber-700/60 rounded-br-lg pointer-events-none"></div>

            <!-- Close Button -->
            <button onclick="closeRankModal()" class="absolute top-3.5 right-3.5 sm:top-4 sm:right-4 w-9 h-9 rounded-full bg-amber-950/15 hover:bg-red-900 hover:text-amber-100 text-amber-950 flex items-center justify-center transition cursor-pointer" title="Tutup Gulungan">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M18 6L6 18M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <!-- Modal Header: Rank Tag & Status Pill -->
            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-3 pr-9">
                <span id="modal-rank-number" class="font-title text-[11px] sm:text-sm font-extrabold tracking-[0.18em] uppercase px-2.5 py-1 rounded-lg bg-royal-crimson text-amber-200 shadow">
                    PANGKAT 01
                </span>
                <span id="modal-rank-tier" class="text-[11px] sm:text-xs font-bold uppercase tracking-wider px-2 py-1 rounded-lg bg-amber-900/15 text-amber-900 border border-amber-800/30">
                    Tingkat Awal
                </span>
                <span id="modal-status-badge" class="sm:ml-auto text-[11px] sm:text-xs font-bold px-2.5 py-1 rounded-full">
                    Status
                </span>
            </div>

            <!-- Rank Emblem + Title + Description -->
            <div class="flex items-center sm:items-start gap-3.5 sm:gap-4 my-3 sm:my-4">
                <div id="modal-icon-box" class="w-14 h-14 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-[#23192d] to-[#121624] border-2 border-amber-500 shadow-lg flex items-center justify-center flex-shrink-0 text-amber-400">
                    <!-- Injected via JS -->
                </div>
                <div>
                    <h2 id="modal-rank-title" class="font-royal text-xl sm:text-3xl font-black text-royal-crimsonDark tracking-wide">
                        Penjelajah
                    </h2>
                    <p id="modal-rank-desc" class="text-xs sm:text-base font-semibold text-amber-950/90 mt-0.5 sm:mt-1 leading-relaxed">
                        Menemukan dan mengakses informasi.
                    </p>
                </div>
            </div>

            <!-- XP Progress Section -->
            <div class="bg-amber-950/10 border border-amber-800/25 rounded-2xl p-3.5 sm:p-4 my-3 sm:my-4">
                <div class="flex items-center justify-between text-xs sm:text-sm font-bold mb-2">
                    <span id="modal-xp-label" class="text-amber-950">Progres XP Penjelajah</span>
                    <span id="modal-xp-value" class="font-title text-royal-crimson text-xs sm:text-base">0 / 500 XP</span>
                </div>
                <div class="w-full h-3.5 sm:h-4 bg-amber-950/25 rounded-full overflow-hidden p-0.5 border border-amber-800/30 shadow-inner">
                    <div id="modal-xp-bar" class="h-full rounded-full bg-gradient-to-r from-amber-600 via-amber-400 to-yellow-300 transition-all duration-500 relative" style="width: 0%;">
                        <div class="absolute inset-0 bg-white/30 animate-pulse"></div>
                    </div>
                </div>
            </div>

            <!-- Official Royal Requirement Scroll Box -->
            <div class="bg-[#efe0c2] border-l-4 border-royal-crimson rounded-r-xl p-3 sm:p-3.5 mb-4 sm:mb-5 shadow-sm">
                <div class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-royal-crimson mb-0.5">
                    Titah & Syarat Klaim Pangkat:
                </div>
                <p id="modal-rank-req" class="text-xs sm:text-sm font-semibold text-amber-950 leading-relaxed">
                    Klaim pangkat dengan kumpulkan 500XP Penjelajah.
                </p>
            </div>

            <!-- Interactive Action Buttons (Large Touch Targets for Mobile) -->
            <div class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 pb-2 sm:pb-0">
                <button id="modal-btn-quest" onclick="earnRankXPFromModal()" class="flex-1 btn-royal-crimson rounded-xl py-3.5 sm:py-3 px-4 font-bold text-xs sm:text-sm flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14" stroke-linecap="round"/>
                    </svg>
                    <span id="modal-btn-quest-text">Kumpulkan +150 XP</span>
                </button>

                <button id="modal-btn-claim" onclick="claimCurrentModalRank()" class="flex-1 btn-royal-gold rounded-xl py-3.5 sm:py-3 px-4 font-extrabold text-xs sm:text-sm flex items-center justify-center gap-2 cursor-pointer disabled:opacity-45 disabled:cursor-not-allowed disabled:filter-none disabled:transform-none">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span id="modal-btn-claim-text">Klaim Pangkat</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- CELEBRATION BANNER OVERLAY WHEN A RANK IS CLAIMED                     -->
    <!-- ===================================================================== -->
    <div id="celebration-overlay" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div class="animate-banner relative max-w-md w-full bg-gradient-to-b from-[#2b0e16] via-[#181226] to-[#0f1322] border-2 border-amber-400 rounded-3xl p-7 text-center shadow-[0_0_70px_rgba(245,197,66,0.6)]">
            <div class="mx-auto w-20 h-20 rounded-full bg-gradient-to-tr from-amber-500 to-yellow-200 p-1 mb-4 shadow-lg shadow-amber-500/40">
                <div class="w-full h-full rounded-full bg-[#1a1329] flex items-center justify-center text-4xl">
                    👑
                </div>
            </div>
            <div class="text-xs font-extrabold tracking-[0.25em] text-amber-400 uppercase mb-1">
                Selamat Petualang!
            </div>
            <h3 id="celeb-title" class="font-royal text-2xl sm:text-3xl font-black text-white mb-2">
                PANGKAT DIKLAIM!
            </h3>
            <p id="celeb-desc" class="text-sm text-amber-100/90 mb-6 leading-relaxed">
                Engkau telah resmi menyandang gelar baru di Kerajaan Literasi!
            </p>
            <button onclick="closeCelebration()" class="btn-royal-gold w-full py-3 rounded-xl font-extrabold text-sm tracking-wide uppercase cursor-pointer">
                Lanjutkan Petualangan
            </button>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- FLOATING TOAST FEEDBACK MESSAGE                                       -->
    <!-- ===================================================================== -->
    <div id="toast-box" class="fixed bottom-12 sm:bottom-5 right-3 sm:right-5 z-50 pointer-events-none transition-all duration-300 opacity-0 translate-y-4">
        <div class="bg-[#141c30]/95 border border-amber-400/70 text-amber-100 px-3.5 py-2 sm:px-4 sm:py-3 rounded-xl sm:rounded-2xl shadow-2xl flex items-center gap-2 text-xs sm:text-sm font-semibold">
            <span id="toast-icon">✨</span>
            <span id="toast-msg">XP Bertambah!</span>
        </div>
    </div>

    <!-- Footer (Hidden on small mobile to preserve 100% 1-screen map space, visible on tablet/desktop) -->
    <footer class="hidden sm:block relative z-20 flex-shrink-0 text-center py-2 px-4 text-xs text-amber-200/50 border-t border-amber-500/15 bg-[#090d16]/90">
        PANGLIMA — Petualang Literasi Masyarakat &bull; Jelajahi Ilmu, Kuasai Pengetahuan, Berdampak bagi Negeri
    </footer>

    <!-- ===================================================================== -->
    <!-- JAVASCRIPT: GAME STATE, SVG ICONS, SYNTH AUDIO & PARTICLE ENGINE      -->
    <!-- ===================================================================== -->
    <script>
        // 1. RANK DATA DEFINITION (Strictly matching user specifications)
        const RANKS = [
            {
                id: 1,
                code: "PANGKAT 01",
                tier: "Langkah Pertama",
                name: "Penjelajah",
                description: "Menemukan dan mengakses informasi.",
                requirementText: "Klaim pangkat dengan kumpulkan 500XP Penjelajah.",
                requiredXP: 500,
                prerequisiteId: null,
                iconSvg: `<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76" fill="currentColor" fill-opacity="0.35"/></svg>`
            },
            {
                id: 2,
                code: "PANGKAT 02",
                tier: "Berikutnya",
                name: "Cendekia",
                description: "Memahami dan mengolah pengetahuan.",
                requirementText: "Klaim pangkat dengan kumpulkan 500XP Cendekia dan telah klaim Pejelajah.",
                requiredXP: 500,
                prerequisiteId: 1,
                iconSvg: `<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" stroke-linecap="round" stroke-linejoin="round"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 7h6M9 11h4" stroke-linecap="round"/></svg>`
            },
            {
                id: 3,
                code: "PANGKAT 03",
                tier: "Berikutnya",
                name: "Ksatria",
                description: "Berkarya dan mengembangkan gagasan.",
                requirementText: "Klaim pangkat dengan kumpulkan 500XP Ksatria dan telah klaim Cendekia.",
                requiredXP: 500,
                prerequisiteId: 2,
                iconSvg: `<svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 7v10M9 10h6" stroke-linecap="round"/></svg>`
            },
            {
                id: 4,
                code: "PANGKAT 04",
                tier: "Puncak",
                name: "Panglima",
                description: "Memberi dampak bagi masyarakat.",
                requirementText: "Klaim pangkat dengan kumpulkan 500XP Panglima dan telah klaim Ksatria.",
                requiredXP: 500,
                prerequisiteId: 3,
                iconSvg: `<svg class="w-11 h-11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 19h20M3 16l2-10 7 5 7-5 2 10H3z" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="5" r="1.5" fill="currentColor"/><circle cx="4.5" cy="6" r="1.2" fill="currentColor"/><circle cx="19.5" cy="6" r="1.2" fill="currentColor"/></svg>`
            }
        ];
        // 9. HIGH-DPI REALISTIC KINGDOM LANDSCAPE PAINTER (Crisp AAA Concept Art Style)
        function drawRealisticKingdomMap() {
            const bgCanvas = document.getElementById('kingdom-bg-canvas');
            const container = document.getElementById('kingdom-map-container');
            if (!bgCanvas || !container) return;

            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const rect = container.getBoundingClientRect();
            const w = rect.width;
            const h = rect.height;
            bgCanvas.width = w * dpr;
            bgCanvas.height = h * dpr;

            const c = bgCanvas.getContext('2d');
            c.scale(dpr, dpr);

            const isMobile = w < 768;

            // Deterministic pseudo-random helper so terrain textures stay crisp on resize
            let seed = 4219;
            const rand = () => {
                seed = (seed * 16807) % 2147483647;
                return (seed - 1) / 2147483646;
            };

            // A. GOLDEN HOUR / CRISP ROYAL SKY GRADIENT
            const skyGrad = c.createLinearGradient(0, 0, w * 0.85, h * 0.65);
            skyGrad.addColorStop(0, '#162847');    // Deep royal azure zenith
            skyGrad.addColorStop(0.35, '#2b4d78'); // Clear mid-sky blue
            skyGrad.addColorStop(0.68, '#7a6c7d'); // Warm alpine horizon
            skyGrad.addColorStop(1, '#d99b52');    // Warm golden sunlight near peaks
            c.fillStyle = skyGrad;
            c.fillRect(0, 0, w, h);

            // Crisp distant mountain range with faceted light & shadow planes
            function drawFacetedMountain(peakX, peakY, baseLeftX, baseRightX, baseY, litColor, shadowColor, snowCap) {
                // Lit right face (sun coming from top-right)
                c.beginPath();
                c.moveTo(peakX, peakY);
                c.lineTo(baseRightX, baseY);
                c.lineTo(peakX - (peakX - baseLeftX) * 0.12, baseY);
                c.closePath();
                c.fillStyle = litColor;
                c.fill();

                // Shadow left face
                c.beginPath();
                c.moveTo(peakX, peakY);
                c.lineTo(baseLeftX, baseY);
                c.lineTo(peakX - (peakX - baseLeftX) * 0.12, baseY);
                c.closePath();
                c.fillStyle = shadowColor;
                c.fill();

                // Ridge crag detail lines
                c.strokeStyle = 'rgba(255, 232, 185, 0.18)';
                c.lineWidth = 1.2;
                c.beginPath();
                c.moveTo(peakX, peakY);
                c.lineTo(peakX + (baseRightX - peakX) * 0.35, peakY + (baseY - peakY) * 0.55);
                c.stroke();

                // Crisp Alpine Snow Ridge
                if (snowCap) {
                    const snowH = (baseY - peakY) * 0.28;
                    c.beginPath();
                    c.moveTo(peakX, peakY);
                    c.lineTo(peakX + (baseRightX - peakX) * 0.25, peakY + snowH);
                    c.lineTo(peakX + (baseRightX - peakX) * 0.08, peakY + snowH * 0.85);
                    c.lineTo(peakX - (peakX - baseLeftX) * 0.05, peakY + snowH * 1.05);
                    c.closePath();
                    c.fillStyle = '#f5ead6';
                    c.fill();

                    c.beginPath();
                    c.moveTo(peakX, peakY);
                    c.lineTo(peakX - (peakX - baseLeftX) * 0.22, peakY + snowH * 0.92);
                    c.lineTo(peakX - (peakX - baseLeftX) * 0.05, peakY + snowH * 1.05);
                    c.closePath();
                    c.fillStyle = '#9fb4cc';
                    c.fill();
                }
            }

            // Distant Mountain Chain
            drawFacetedMountain(w * 0.14, h * 0.22, -w * 0.05, w * 0.36, h * 0.52, '#5a6885', '#344059', true);
            drawFacetedMountain(w * 0.38, h * 0.17, w * 0.18, w * 0.62, h * 0.52, '#687491', '#3b4763', true);
            drawFacetedMountain(w * 0.64, h * 0.15, w * 0.42, w * 0.88, h * 0.50, '#787e99', '#434d69', true);
            drawFacetedMountain(w * 0.89, h * 0.19, w * 0.68, w * 1.12, h * 0.50, '#858399', '#4a506b', true);

            // B. ROCKY CITADEL CRAG & MAJESTIC MEDIEVAL CASTLE (Behind Node 04)
            const castleX = isMobile ? w * 0.72 : w * 0.80;
            const castleBaseY = isMobile ? h * 0.19 : h * 0.28;

            // Steep textured cliff promontory
            c.beginPath();
            c.moveTo(castleX - w * 0.14, castleBaseY + h * 0.18);
            c.lineTo(castleX - w * 0.09, castleBaseY);
            c.lineTo(castleX + w * 0.11, castleBaseY);
            c.lineTo(castleX + w * 0.18, castleBaseY + h * 0.19);
            c.closePath();
            const cliffGrad = c.createLinearGradient(castleX - w * 0.1, castleBaseY, castleX + w * 0.12, castleBaseY + h * 0.18);
            cliffGrad.addColorStop(0, '#5e5852');
            cliffGrad.addColorStop(0.5, '#45413e');
            cliffGrad.addColorStop(1, '#2b2928');
            c.fillStyle = cliffGrad;
            c.fill();

            // Lit rock facets on the cliff
            c.fillStyle = 'rgba(219, 189, 145, 0.24)';
            c.beginPath();
            c.moveTo(castleX - w * 0.02, castleBaseY);
            c.lineTo(castleX + w * 0.11, castleBaseY);
            c.lineTo(castleX + w * 0.14, castleBaseY + h * 0.14);
            c.lineTo(castleX + w * 0.01, castleBaseY + h * 0.14);
            c.closePath();
            c.fill();

            // Crisp Mountain Waterfall cascading down cliff
            const wfX = castleX - w * 0.055;
            const wfGrad = c.createLinearGradient(wfX, castleBaseY + 6, wfX, castleBaseY + h * 0.18);
            wfGrad.addColorStop(0, '#e0f2fe');
            wfGrad.addColorStop(0.5, '#7dd3fc');
            wfGrad.addColorStop(1, '#0284c7');
            c.fillStyle = wfGrad;
            c.beginPath();
            c.moveTo(wfX, castleBaseY + 6);
            c.lineTo(wfX + 7, castleBaseY + 6);
            c.lineTo(wfX + 12, castleBaseY + h * 0.18);
            c.lineTo(wfX - 4, castleBaseY + h * 0.18);
            c.closePath();
            c.fill();

            // Detailed Medieval Stone Citadel Architecture
            const cs = isMobile ? 0.68 : 0.95;
            c.save();
            c.translate(castleX, castleBaseY);
            c.scale(cs, cs);

            // Outer stone curtain wall with battlements
            c.fillStyle = '#c4b49a';
            c.fillRect(-78, -26, 156, 26);
            c.fillStyle = '#8c7d67';
            c.fillRect(-78, -26, 52, 26); // shaded left wall
            for (let bx = -76; bx <= 68; bx += 14) {
                c.fillStyle = bx < -26 ? '#8c7d67' : '#d6c6ad';
                c.fillRect(bx, -32, 8, 6);
            }

            // Left & Right Stone Watchtowers with Royal Crimson/Blue Conical Roofs
            const drawTower = (tx, ty, tw, th, roofColor) => {
                c.fillStyle = '#b8a68b';
                c.fillRect(tx, ty, tw, th);
                c.fillStyle = '#85755f';
                c.fillRect(tx, ty, tw * 0.38, th);
                // Conical spire
                c.beginPath();
                c.moveTo(tx - 4, ty);
                c.lineTo(tx + tw / 2, ty - 34);
                c.lineTo(tx + tw + 4, ty);
                c.closePath();
                c.fillStyle = roofColor;
                c.fill();
                // Gold finial & lit window
                c.fillStyle = '#fbbf24';
                c.fillRect(tx + tw / 2 - 1, ty - 40, 2, 7);
                c.fillStyle = '#fef08a';
                c.fillRect(tx + tw * 0.42, ty + 10, 4, 9);
            };

            drawTower(-72, -62, 24, 38, '#7f1d1d');
            drawTower(48, -64, 24, 40, '#7f1d1d');

            // Central Grand Keep
            c.fillStyle = '#d4c3a8';
            c.fillRect(-34, -84, 68, 60);
            c.fillStyle = '#998870';
            c.fillRect(-34, -84, 24, 60);
            // Grand Spire Roof
            c.beginPath();
            c.moveTo(-40, -84);
            c.lineTo(0, -132);
            c.lineTo(40, -84);
            c.closePath();
            c.fillStyle = '#991b1b';
            c.fill();
            c.strokeStyle = '#f59e0b';
            c.lineWidth = 1.5;
            c.stroke();

            // Royal Gold Banner on Peak
            c.fillStyle = '#f5c542';
            c.fillRect(-1, -146, 2, 15);
            c.beginPath();
            c.moveTo(1, -146);
            c.lineTo(18, -141);
            c.lineTo(1, -136);
            c.closePath();
            c.fill();

            // Gothic Illuminated Windows on Keep
            c.fillStyle = '#fef08a';
            c.fillRect(-18, -68, 6, 13);
            c.fillRect(-3, -72, 7, 15);
            c.fillRect(13, -68, 6, 13);
            c.restore();

            // C. LAYERED ROLLING HILLS & REALISTIC MEADOW TERRAIN
            const drawTerrainLayer = (topY, cTop, cBot, amp1, amp2) => {
                c.beginPath();
                c.moveTo(0, h);
                c.lineTo(0, topY);
                for (let x = 0; x <= w; x += 20) {
                    const wave = Math.sin(x * 0.0045 + amp1) * (h * 0.045) + Math.cos(x * 0.011 + amp2) * (h * 0.02);
                    c.lineTo(x, topY + wave);
                }
                c.lineTo(w, h);
                c.closePath();
                const g = c.createLinearGradient(0, topY - 30, 0, h);
                g.addColorStop(0, cTop);
                g.addColorStop(1, cBot);
                c.fillStyle = g;
                c.fill();
            };

            drawTerrainLayer(h * 0.38, '#3c6348', '#24402f', 0.4, 1.2);
            drawTerrainLayer(h * 0.50, '#32573c', '#1c3626', 2.1, 0.5);
            drawTerrainLayer(h * 0.64, '#294a32', '#14291c', 3.7, 2.4);

            // Organic Grass & Earth Grain Texture Across Terrain (Sharp & Crisp)
            for (let i = 0; i < 950; i++) {
                const gx = rand() * w;
                const gy = h * (0.38 + rand() * 0.62);
                const gw = 2 + rand() * 5;
                c.fillStyle = rand() > 0.45 ? 'rgba(134, 179, 102, 0.14)' : 'rgba(15, 31, 20, 0.22)';
                c.fillRect(gx, gy, gw, 1.5);
            }

            // D. CLEAR WINDING VALLEY RIVER WITH SKY REFLECTION & STONE ARCH BRIDGE
            c.save();
            c.beginPath();
            if (isMobile) {
                c.moveTo(wfX + 2, castleBaseY + h * 0.17);
                c.bezierCurveTo(w * 0.55, h * 0.42, w * 0.22, h * 0.50, w * 0.46, h * 0.64);
                c.bezierCurveTo(w * 0.72, h * 0.78, w * 0.52, h * 0.90, w * 0.62, h);
                c.lineTo(w * 0.72, h);
                c.bezierCurveTo(w * 0.62, h * 0.90, w * 0.82, h * 0.78, w * 0.54, h * 0.64);
                c.bezierCurveTo(w * 0.30, h * 0.50, w * 0.62, h * 0.42, wfX + 9, castleBaseY + h * 0.17);
            } else {
                c.moveTo(wfX + 2, castleBaseY + h * 0.17);
                c.bezierCurveTo(w * 0.68, h * 0.52, w * 0.46, h * 0.58, w * 0.48, h * 0.72);
                c.bezierCurveTo(w * 0.50, h * 0.84, w * 0.40, h * 0.92, w * 0.42, h);
                c.lineTo(w * 0.50, h);
                c.bezierCurveTo(w * 0.48, h * 0.92, w * 0.58, h * 0.84, w * 0.55, h * 0.72);
                c.bezierCurveTo(w * 0.53, h * 0.58, w * 0.73, h * 0.52, wfX + 9, castleBaseY + h * 0.17);
            }
            c.closePath();

            const riverGrad = c.createLinearGradient(0, h * 0.35, 0, h);
            riverGrad.addColorStop(0, '#7dd3fc');
            riverGrad.addColorStop(0.45, '#0ea5e9');
            riverGrad.addColorStop(1, '#0369a1');
            c.fillStyle = riverGrad;
            c.fill();
            c.strokeStyle = '#a39171';
            c.lineWidth = 2;
            c.stroke();

            // Crisp water surface shimmer lines
            c.strokeStyle = 'rgba(224, 242, 254, 0.55)';
            c.lineWidth = 1.5;
            for (let r = 0; r < 14; r++) {
                const ry = h * (0.45 + r * 0.038);
                const rx = (isMobile ? w * 0.46 : w * 0.51) + Math.sin(r * 1.7) * (w * 0.05);
                c.beginPath();
                c.moveTo(rx - 10, ry);
                c.lineTo(rx + 12, ry);
                c.stroke();
            }
            c.restore();

            // E. DETAILED MULTI-TIERED PINE & OAK WOODLANDS
            function drawPineTree(tx, ty, scale) {
                c.save();
                c.translate(tx, ty);
                c.scale(scale, scale);

                // Trunk
                c.fillStyle = '#3b2618';
                c.fillRect(-3, 0, 6, 14);

                // 3 Layered Foliage Tiers (Shaded Left, Sunlit Right)
                const tiers = [
                    { y: -42, w: 14, h: 20 },
                    { y: -28, w: 19, h: 22 },
                    { y: -14, w: 24, h: 22 }
                ];
                tiers.forEach(t => {
                    // Left shaded half
                    c.beginPath();
                    c.moveTo(0, t.y);
                    c.lineTo(-t.w, t.y + t.h);
                    c.lineTo(0, t.y + t.h);
                    c.closePath();
                    c.fillStyle = '#153022';
                    c.fill();

                    // Right sunlit half
                    c.beginPath();
                    c.moveTo(0, t.y);
                    c.lineTo(t.w, t.y + t.h);
                    c.lineTo(0, t.y + t.h);
                    c.closePath();
                    c.fillStyle = '#29573b';
                    c.fill();
                });
                c.restore();
            }

            // Place curated forest clusters around valleys (never blocking the 4 rank nodes)
            const treeCoords = isMobile
                ? [
                    [0.08, 0.72, 0.9], [0.14, 0.77, 1.05], [0.07, 0.86, 1.1],
                    [0.86, 0.68, 0.95], [0.92, 0.74, 1.1], [0.88, 0.48, 0.85],
                    [0.10, 0.46, 0.85], [0.16, 0.51, 0.75], [0.88, 0.28, 0.8]
                  ]
                : [
                    [0.06, 0.68, 1.05], [0.10, 0.74, 1.2], [0.05, 0.82, 1.15],
                    [0.28, 0.46, 0.8], [0.32, 0.49, 0.75], [0.68, 0.36, 0.85],
                    [0.73, 0.39, 0.95], [0.90, 0.56, 1.15], [0.94, 0.63, 1.25],
                    [0.84, 0.75, 1.1]
                  ];

            treeCoords.forEach(([fx, fy, sc]) => drawPineTree(w * fx, h * fy, sc));
        }

        // 10. CANVAS GOLDEN CONFETTI & SPARKS ENGINE (Only triggered when claiming a rank!)
        const canvas = document.getElementById('fx-canvas');
        const ctx = canvas.getContext('2d');
        let particles = [];

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            drawRealisticKingdomMap();
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        function launchConfettiBurst() {
            const colors = ['#f5c542', '#ffe89e', '#ff9e2c', '#d92638', '#ffffff'];
            for (let i = 0; i < 120; i++) {
                const angle = Math.random() * Math.PI * 2;
                const speed = Math.random() * 10 + 4;
                particles.push({
                    x: canvas.width / 2,
                    y: canvas.height / 2,
                    vx: Math.cos(angle) * speed,
                    vy: Math.sin(angle) * speed - 3,
                    size: Math.random() * 7 + 4,
                    color: colors[Math.floor(Math.random() * colors.length)],
                    alpha: 1,
                    rotation: Math.random() * 360,
                    rotSpeed: (Math.random() - 0.5) * 12
                });
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let i = particles.length - 1; i >= 0; i--) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.18; // gravity
                p.alpha -= 0.012;
                p.rotation += p.rotSpeed;

                if (p.alpha <= 0) {
                    particles.splice(i, 1);
                    continue;
                }

                ctx.save();
                ctx.globalAlpha = p.alpha;
                ctx.translate(p.x, p.y);
                ctx.rotate((p.rotation * Math.PI) / 180);
                ctx.fillStyle = p.color;
                ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size * 0.6);
                ctx.restore();
            }
            requestAnimationFrame(animateParticles);
        }

        // Close modal when clicking backdrop
        document.getElementById('rank-modal').addEventListener('click', (e) => {
            if (e.target.id === 'rank-modal') closeRankModal();
        });

        // Initialize on Window Load
        window.onload = function () {
            drawRealisticKingdomMap();
            updateUI();
            animateParticles();
        };
    </script>
</body>
</html>