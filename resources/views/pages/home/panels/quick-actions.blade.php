@php
    // Weather condition (static for now; wire to a PAGASA feed later)
    $weatherCondition = 'raining'; // 'raining', 'sunny', 'cloudy', 'thunderstorm'
    $temp = 29;
    $humidity = 84;
    $rainfallChance = 80;
    $windSpeed = 24;

    $statusText = [
        'raining' => 'Moderate to heavy rain expected (Habagat LPA)',
        'thunderstorm' => 'Thunderstorm advisory in effect',
        'cloudy' => 'Cloudy skies with isolated rain showers',
        'sunny' => 'Fair weather',
    ][$weatherCondition] ?? 'Weather update';

    $readings = [
        ['label' => 'Temperature', 'value' => $temp, 'unit' => '°C'],
        ['label' => 'Chance of rain', 'value' => $rainfallChance, 'unit' => '%'],
        ['label' => 'Humidity', 'value' => $humidity, 'unit' => '%'],
        ['label' => 'Wind', 'value' => $windSpeed, 'unit' => 'km/h'],
    ];
@endphp

<!-- PANEL 3: WEATHER & DISASTER INFORMATION -->
<section id="weather-panel" class="bg-ink text-white" aria-labelledby="weather-title">
    <div class="lb-wrap py-16 sm:py-24">

        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 id="weather-title" class="lb-h2 !text-white">
                    <span x-text="lang === 'en' ? 'Weather and disaster advisories' : 'Panahon at abiso sa sakuna'">Weather and disaster advisories</span>
                </h2>
                <p class="mt-3 text-[#b9c3d8]">Camarines Sur · Source: DOST-PAGASA</p>
            </div>
            <p class="inline-flex items-center gap-2 self-start rounded-md border border-white/15 px-3 py-2 text-sm text-white sm:self-auto">
                <x-lbsp.icon name="rain" class="size-4 text-[#9fb6e6]" />
                {{ $statusText }}
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12">

            {{-- Radar --}}
            <div class="lg:col-span-7">
                <div class="relative h-[300px] overflow-hidden rounded-lg border border-white/10 bg-[#081127] sm:h-[380px]">
                    <iframe id="home-panahon-iframe" src="https://www.panahon.gov.ph" title="PAGASA weather radar" class="h-full w-full border-0" loading="lazy" sandbox="allow-scripts allow-same-origin allow-forms allow-popups"></iframe>
                </div>
                <div class="mt-3 flex items-center justify-between text-sm text-[#b9c3d8]">
                    <a href="https://www.panahon.gov.ph" target="_blank" rel="noopener" class="inline-flex items-center gap-1 hover:text-white hover:underline">
                        panahon.gov.ph <x-lbsp.icon name="arrow-up-right" class="size-3.5" />
                    </a>
                    <button onclick="weather_modal.showModal()" type="button" class="inline-flex items-center gap-1.5 rounded-md px-2 py-1 text-white hover:bg-white/10">
                        <x-lbsp.icon name="expand" class="size-4" />
                        <span x-text="lang === 'en' ? 'Full screen' : 'Buong screen'">Full screen</span>
                    </button>
                </div>
            </div>

            {{-- Readings + advisory --}}
            <div class="lg:col-span-5 flex flex-col gap-8">
                <dl class="grid grid-cols-2 border-t border-white/15">
                    @foreach ($readings as $i => $r)
                        <div class="border-b border-white/15 py-4 {{ $i % 2 ? 'pl-5 border-l' : 'pr-5' }}">
                            <dt class="text-sm text-[#b9c3d8]">{{ $r['label'] }}</dt>
                            <dd class="mt-1 font-display text-4xl tabular text-white">{{ $r['value'] }}<span class="ml-1 font-sans text-base text-[#b9c3d8]">{{ $r['unit'] }}</span></dd>
                        </div>
                    @endforeach
                </dl>

                <div class="rounded-lg border border-sun/40 bg-sun/10 p-4">
                    <p class="flex items-center gap-2 font-semibold text-sun">
                        <x-lbsp.icon name="alert" class="size-4" />
                        PAGASA rainfall advisory
                    </p>
                    <p class="mt-1.5 text-[0.9375rem] leading-relaxed text-[#f3ecd0]">
                        Moderate to heavy rain with thunderstorms expected (Habagat). Watch for flash floods and landslides.
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold text-white">Mga paalala sa mamamayan</h3>
                    <ul class="mt-2 space-y-1.5 text-[0.9375rem] text-[#d5dcea]">
                        <li class="flex gap-2"><x-lbsp.icon name="check" class="mt-0.5 size-4 text-[#7fd1a8]" />Ihanda ang emergency go-bag.</li>
                        <li class="flex gap-2"><x-lbsp.icon name="check" class="mt-0.5 size-4 text-[#7fd1a8]" />Iwasang tumawid sa umaapaw na ilog.</li>
                    </ul>
                </div>

                <a href="tel:09178226787" class="mt-auto flex items-center justify-between gap-4 border-t border-white/15 pt-5 group">
                    <span class="text-sm text-[#b9c3d8]">PDRRMO CamSur hotline</span>
                    <span class="inline-flex items-center gap-2 font-display text-2xl tabular text-white group-hover:text-sun transition-colors">
                        <x-lbsp.icon name="phone" class="size-4" />0917 822 6787
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<dialog id="weather_modal" class="modal modal-bottom sm:modal-middle">
    <div class="modal-box flex h-[85vh] w-11/12 max-w-5xl flex-col rounded-xl border border-white/10 bg-ink p-5 text-white">
        <div class="flex items-center justify-between border-b border-white/10 pb-4">
            <h3 class="font-display text-xl">DOST-PAGASA weather radar</h3>
            <form method="dialog"><button class="inline-flex size-10 items-center justify-center rounded-md hover:bg-white/10" aria-label="Close"><x-lbsp.icon name="x" /></button></form>
        </div>
        <div class="my-4 flex-1 overflow-hidden rounded-lg border border-white/10 bg-[#081127]">
            <iframe src="https://www.panahon.gov.ph" title="PAGASA weather radar, full view" class="h-full w-full border-0" loading="lazy"></iframe>
        </div>
        <div class="flex items-center justify-between">
            <span class="text-sm text-[#b9c3d8]">panahon.gov.ph</span>
            <form method="dialog"><button class="lb-btn bg-white text-ink hover:bg-paper-2">Isara (Close)</button></form>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop bg-[#050b18]/80"><button>close</button></form>
</dialog>
