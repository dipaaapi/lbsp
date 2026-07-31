@php
    // Live Weather Condition Engine (Set to 'raining' for realistic test)
    $weatherCondition = 'raining'; // Options: 'raining', 'sunny', 'cloudy', 'thunderstorm'
    $temp = 29;
    $humidity = 84;
    $rainfallChance = 80;
    $windSpeed = 24;

    $themeStyles = [
        'raining' => [
            // Deep, dark navy gradient for rainy/overcast atmosphere
            'bg' => 'from-[#0f172a] via-[#1e293b] to-[#0f172a] border-slate-700',
            'badge' => 'badge-info',
            'statusText' => 'Moderate to Heavy Rains Expected (Habagat LPA)',
            'icon' => '🌧️',
        ],
        // ... (sunny, cloudy, thunderstorm theme options remain same)
    ];

    $activeTheme = $themeStyles[$weatherCondition] ?? $themeStyles['raining'];
@endphp

<div id="weather-panel" class="relative overflow-hidden rounded-3xl border shadow-xl bg-gradient-to-br {{ $activeTheme['bg'] }} text-white p-6 sm:p-8 space-y-6 transition-all duration-1000">

    @if(in_array($weatherCondition, ['raining', 'thunderstorm']))
        <div class="rain-container absolute inset-0 pointer-events-none opacity-40 z-0"></div>
    @endif

    <div class="relative z-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-white/10 pb-4">
        <div class="flex items-center gap-3">
            <span class="text-3xl animate-bounce">{{ $activeTheme['icon'] }}</span>
            <div>
                <h2 class="text-xl font-black tracking-tight text-white flex items-center gap-2">
                    Live PAGASA Weather & Disaster Information
                </h2>
                <p class="text-xs text-blue-200/80 font-medium">Real-time National & Regional Weather Dynamics</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="badge {{ $activeTheme['badge'] }} font-bold text-xs px-3 py-2 rounded-lg gap-1.5 shadow-sm">
                <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                <span>{{ $activeTheme['statusText'] }}</span>
            </span>
        </div>
    </div>

    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <div class="lg:col-span-7 bg-white/5 backdrop-blur-md p-5 rounded-2xl border border-white/10 flex flex-col justify-between space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-lg">🛰️</span>
                    <h3 class="font-bold text-sm text-white">Live PAGASA Hydro-Met Radar</h3>
                </div>
                <button onclick="weather_modal.showModal()" class="btn btn-xs btn-primary gap-1.5 shadow-md font-bold hover:scale-105 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" /></svg>
                    <span>Full Screen Radar</span>
                </button>
            </div>

            <div class="relative w-full h-[280px] sm:h-[320px] rounded-xl overflow-hidden border border-white/10 bg-slate-950">
                <iframe id="home-panahon-iframe" src="https://www.panahon.gov.ph" title="PAGASA Official Weather Site" class="w-full h-full border-0 rounded-xl" loading="lazy" sandbox="allow-scripts allow-same-origin allow-forms allow-popups"></iframe>
            </div>

            <div class="flex items-center justify-between text-[11px] text-blue-200/70 pt-1">
                <span>Source: PAGASA DOST Hydromet Observing Network</span>
                <a href="https://www.panahon.gov.ph" target="_blank" class="hover:underline font-bold text-blue-300">panahon.gov.ph ↗</a>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white/5 backdrop-blur-md p-5 rounded-2xl border border-white/10 flex flex-col justify-between space-y-4">
            <div class="space-y-4">
                <div class="flex items-center gap-2 border-b border-white/10 pb-2">
                    <span class="text-lg">📢</span>
                    <h3 class="font-bold text-sm text-white">Weather Indicators & Advisory</h3>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div class="p-3 rounded-xl bg-white/10 border border-white/10 text-center"><span class="text-xs text-blue-200/70 block">Temperature</span><span class="text-lg font-extrabold text-white">{{ $temp }}°C</span></div>
                    <div class="p-3 rounded-xl bg-white/10 border border-white/10 text-center"><span class="text-xs text-blue-200/70 block">Chance of Rain</span><span class="text-lg font-extrabold text-blue-300">{{ $rainfallChance }}%</span></div>
                    <div class="p-3 rounded-xl bg-white/10 border border-white/10 text-center"><span class="text-xs text-blue-200/70 block">Humidity</span><span class="text-lg font-extrabold text-white">{{ $humidity }}%</span></div>
                    <div class="p-3 rounded-xl bg-white/10 border border-white/10 text-center"><span class="text-xs text-blue-200/70 block">Wind Speed</span><span class="text-lg font-extrabold text-white">{{ $windSpeed }} km/h</span></div>
                </div>
                <div class="p-3.5 rounded-xl bg-amber-500/20 border border-amber-400/30 text-amber-100 space-y-1">
                    <div class="flex items-center gap-2 font-bold text-xs text-amber-300"><span>⚠️ PAGASA Rainfall Advisory:</span></div>
                    <p class="text-[11px] leading-relaxed opacity-90">Moderate to heavy rainshowers with thunderstorms expected (Habagat). Be alert against flash floods & landslides.</p>
                </div>
                <div class="space-y-2">
                    <h4 class="text-xs font-bold text-blue-200 uppercase tracking-wider">Mga Paalala sa Mamamayan:</h4>
                    <ul class="text-xs space-y-1.5 text-blue-100/90 font-medium">
                        <li class="flex items-start gap-2"><span class="text-emerald-400 font-bold">✓</span><span>Ihanda ang Emergency Go-Bag.</span></li>
                        <li class="flex items-start gap-2"><span class="text-emerald-400 font-bold">✓</span><span>Iwasan ang pagtawid sa mga umaapaw na ilog.</span></li>
                    </ul>
                </div>
            </div>
            <div class="pt-2 border-t border-white/10 flex items-center justify-between text-xs">
                <span class="text-blue-200/70 font-bold">PDRRMO CamSur Hotline:</span>
                <span class="font-extrabold text-amber-300 bg-amber-400/10 px-2.5 py-1 rounded-lg border border-amber-400/20">0917-822-6787</span>
            </div>
        </div>
    </div>
</div>

<dialog id="weather_modal" class="modal modal-bottom sm:modal-middle">
    <div class="modal-box w-11/12 max-w-5xl h-[85vh] bg-slate-900 text-white p-6 rounded-2xl border border-white/10 flex flex-col justify-between">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <div class="flex items-center gap-3"><span class="text-2xl">🛰️</span><div><h3 class="font-bold text-lg text-white">DOST-PAGASA Live Weather Satellite Radar</h3><p class="text-xs text-blue-200/70">Full-Screen Interactive Hydro-Met Monitoring Engine</p></div></div>
            <form method="dialog"><button class="btn btn-sm btn-circle btn-ghost text-white hover:bg-white/10">✕</button></form>
        </div>
        <div class="relative w-full flex-1 my-4 rounded-xl overflow-hidden border border-white/10 bg-slate-950">
            <iframe src="https://www.panahon.gov.ph" title="PAGASA Full View Satellite Radar" class="w-full h-full border-0" loading="lazy"></iframe>
        </div>
        <div class="flex items-center justify-between border-t border-white/10 pt-4">
            <span class="text-xs text-slate-400">Official Portal: panahon.gov.ph</span>
            <form method="dialog"><button class="btn btn-sm btn-primary px-6 rounded-xl font-bold">Isara (Close)</button></form>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop bg-slate-950/80"><button>close</button></form>
</dialog>

<style>
    .rain-container {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        overflow: hidden;
        z-index: 0; /* Keep behind text */
    }

    .raindrop {
        position: absolute;
        background-color: rgba(255, 255, 255, 0.6); /* Transparent white */
        width: 1px; /* Very thin */
        height: 15px; /* Short drop */
        top: -20px; /* Start above panel */
        border-radius: 2px;
        animation: fall linear infinite;
        pointer-events: none;
    }

    /* Falling animation with light skew for natural feel */
    @keyframes fall {
        to {
            transform: translateY(100vh) translateX(50px);
        }
    }
</style>

<script>
    (function createRain() {
        // Only run if the rain container exists in DOM
        const rainContainer = document.querySelector('.rain-container');
        if (!rainContainer) return;

        const numberOfDrops = 60; // Adjust for rain density

        for (let i = 0; i < numberOfDrops; i++) {
            const drop = document.createElement('div');
            drop.classList.add('raindrop');

            // --- Randomize Drop Properties ---

            // Random horizontal start position (0-100% of panel width)
            drop.style.left = Math.random() * 100 + '%';

            // Random opacity for depth effect (0.1 - 0.7)
            drop.style.opacity = Math.random() * 0.6 + 0.1;

            // Random length (10px - 25px)
            drop.style.height = Math.random() * 15 + 10 + 'px';

            // Random speed/duration (0.7s - 1.5s) -> Faster looks more realistic
            drop.style.animationDuration = Math.random() * 0.8 + 0.7 + 's';

            // Random start delay (0s - 2s) so they don't fall all at once
            drop.style.animationDelay = Math.random() * 2 + 's';

            rainContainer.appendChild(drop);
        }
    })();
</script>
