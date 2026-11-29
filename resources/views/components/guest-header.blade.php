@php
    $navLinks = [
        ['route' => 'home', 'en' => 'Home', 'tl' => 'Tahanan'],
        ['route' => 'governance', 'en' => 'Governance', 'tl' => 'Pamamahala'],
        ['route' => 'citizens-charter', 'en' => "Citizen's Charter", 'tl' => "Citizen's Charter"],
        ['route' => 'holidays.index', 'en' => 'Holidays', 'tl' => 'Pista Opisyal'],
        ['route' => 'contact', 'en' => 'Contact', 'tl' => 'Makipag-ugnayan'],
    ];
@endphp

<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:bg-surface focus:text-ink focus:px-4 focus:py-2 focus:rounded-md focus:shadow-lg">
    Skip to content
</a>

<header class="sticky -top-9 z-40 w-full">
    {{-- GOV.PH standard top bar --}}
    <div class="dynamic-gov-banner text-[12px]">
        <div class="lb-wrap flex h-9 items-center justify-between gap-4">
            <a href="https://www.gov.ph" target="_blank" rel="noopener noreferrer" class="font-semibold tracking-wide text-white hover:underline">
                GOV.PH
            </a>

            <div class="flex items-center gap-2.5 text-white/85"
                 x-data="{
                    pstTime: '',
                    updateClock() {
                        this.pstTime = new Intl.DateTimeFormat('en-PH', {
                            timeZone: 'Asia/Manila', weekday: 'short', month: 'short', day: 'numeric',
                            hour: 'numeric', minute: '2-digit', hour12: true
                        }).format(new Date());
                    }
                 }"
                 x-init="updateClock(); setInterval(() => updateClock(), 15000)">
                <img src="{{ asset('images/flag-ph.gif') }}" alt="" class="h-3 w-auto rounded-[2px]">
                <span class="hidden sm:inline">Philippine Standard Time</span>
                <span class="tabular font-medium text-white" x-text="pstTime">&nbsp;</span>
            </div>
        </div>
    </div>

    {{-- Main navigation --}}
    <nav x-data="{ mobileOpen: false, moreOpen: false }"
         @keydown.escape.window="mobileOpen = false; moreOpen = false"
         class="border-b border-line bg-paper/95 backdrop-blur-sm"
         aria-label="Main">
        <div class="lb-wrap flex h-[4.5rem] items-center justify-between gap-6">

            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0" aria-label="Barangay LBSP home">
                <img src="{{ asset('images/barangay-logo.webp') }}" alt="" class="size-10 object-contain">
                <span class="leading-tight">
                    <span class="block font-display text-[1.35rem] font-semibold tracking-tight text-ink">Barangay LBSP</span>
                    <span class="block text-[12px] text-muted">Camarines Sur</span>
                </span>
            </a>

            {{-- Desktop links --}}
            <ul class="hidden xl:flex items-center gap-7 whitespace-nowrap text-[0.9375rem]">
                @foreach ($navLinks as $link)
                    @php $active = request()->routeIs($link['route']); @endphp
                    <li>
                        <a href="{{ route($link['route']) }}"
                           @class(['lb-link py-1', 'font-semibold text-ink [background-size:100%_1px]' => $active, 'text-ink-2' => ! $active])
                           @if($active) aria-current="page" @endif
                           x-text="lang === 'en' ? @js($link['en']) : @js($link['tl'])">{{ $link['en'] }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="hidden xl:flex items-center gap-2">
                <button type="button"
                        @click="const next = lang === 'en' ? 'tl' : 'en'; localStorage.setItem('lbsp_lang', next); $dispatch('lang-changed', next)"
                        class="inline-flex h-10 items-center gap-1.5 rounded-md px-2.5 text-sm text-ink-2 hover:bg-paper-2 hover:text-ink transition-colors"
                        :aria-label="lang === 'en' ? 'Switch to Filipino' : 'Lumipat sa English'">
                    <x-lbsp.icon name="globe" class="size-4" />
                    <span x-text="lang === 'en' ? 'Filipino' : 'English'">Filipino</span>
                </button>

                <button type="button" @click="$dispatch('open-accessibility')"
                        class="inline-flex size-10 items-center justify-center rounded-md text-ink-2 hover:bg-paper-2 hover:text-ink transition-colors"
                        aria-label="Accessibility options" title="Accessibility options">
                    <x-lbsp.icon name="access" class="size-[1.15rem]" />
                </button>

                <span class="mx-1 h-6 w-px bg-line" aria-hidden="true"></span>

                @auth
                    <a href="{{ route('dashboard') }}" class="lb-btn lb-btn-primary">
                        <x-lbsp.icon name="dashboard" class="size-4" />
                        <span x-text="lang === 'en' ? 'My dashboard' : 'Aking dashboard'">My dashboard</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="lb-btn text-ink hover:bg-paper-2" x-text="lang === 'en' ? 'Log in' : 'Mag-log in'">Log in</a>
                    <a href="{{ route('register') }}" class="lb-btn lb-btn-primary" x-text="lang === 'en' ? 'Register' : 'Mag-register'">Register</a>
                @endauth
            </div>

            {{-- Mobile toggle --}}
            <button @click="mobileOpen = !mobileOpen" type="button"
                    class="xl:hidden inline-flex size-11 items-center justify-center rounded-md text-ink hover:bg-paper-2"
                    :aria-expanded="mobileOpen.toString()" aria-controls="mobile-nav" aria-label="Menu">
                <x-lbsp.icon name="menu" x-show="!mobileOpen" />
                <x-lbsp.icon name="x" x-show="mobileOpen" x-cloak />
            </button>
        </div>

        <div class="lb-flag-rule" aria-hidden="true"></div>

        {{-- Mobile drawer --}}
        <div id="mobile-nav" x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
             class="xl:hidden border-b border-line bg-paper">
            <div class="lb-wrap py-4">
                <ul class="divide-y divide-line">
                    @foreach ($navLinks as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="flex items-center justify-between py-3.5 text-base text-ink"
                               x-text="lang === 'en' ? @js($link['en']) : @js($link['tl'])">{{ $link['en'] }}</a>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-4 grid grid-cols-2 gap-2">
                    <button type="button"
                            @click="const next = lang === 'en' ? 'tl' : 'en'; localStorage.setItem('lbsp_lang', next); $dispatch('lang-changed', next)"
                            class="lb-btn lb-btn-quiet">
                        <x-lbsp.icon name="globe" class="size-4" />
                        <span x-text="lang === 'en' ? 'Filipino' : 'English'">Filipino</span>
                    </button>
                    <button type="button" @click="$dispatch('open-accessibility'); mobileOpen = false" class="lb-btn lb-btn-quiet">
                        <x-lbsp.icon name="access" class="size-4" />
                        <span>Accessibility</span>
                    </button>
                    @auth
                        <a href="{{ route('dashboard') }}" class="lb-btn lb-btn-primary col-span-2" x-text="lang === 'en' ? 'My dashboard' : 'Aking dashboard'">My dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="lb-btn lb-btn-quiet" x-text="lang === 'en' ? 'Log in' : 'Mag-log in'">Log in</a>
                        <a href="{{ route('register') }}" class="lb-btn lb-btn-primary" x-text="lang === 'en' ? 'Register' : 'Mag-register'">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>
