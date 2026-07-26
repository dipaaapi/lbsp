<header class="w-full">
    <!-- 1. OFFICIAL GOV.PH TOP BAR (FLUID CONTAINER) -->
    <div class="dynamic-gov-banner text-[11px] py-1.5 font-bold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">

            <!-- Left Side: GOV.PH Anchor Link -->
            <a href="https://www.gov.ph" target="_blank" rel="noopener noreferrer" class="hover:underline flex items-center gap-1 text-white font-black">
                <span>GOV.PH</span>
            </a>

            <!-- Right Side: Animated PH Flag GIF + Live Continuous PST Clock -->
            <div class="flex items-center gap-2 text-white font-mono"
                 x-data="{
                    pstTime: '',
                    updateClock() {
                        const options = { 
                            timeZone: 'Asia/Manila', 
                            weekday: 'short', 
                            year: 'numeric', 
                            month: 'short', 
                            day: 'numeric', 
                            hour: '2-digit', 
                            minute: '2-digit', 
                            second: '2-digit',
                            hour12: true 
                        };
                        this.pstTime = new Intl.DateTimeFormat('en-PH', options).format(new Date());
                    }
                 }" 
                 x-init="updateClock(); setInterval(() => updateClock(), 1000)">
                
                <!-- Philippine Flag GIF with Rounded Corners -->
                <img src="{{ asset('images/flag-ph.gif') }}" 
                     alt="Philippine Flag" 
                     class="h-3.5 w-auto rounded-xs object-cover shadow-xs border border-white/20">

                <span class="text-[10px] font-extrabold tracking-wider uppercase hidden sm:inline text-slate-200">PST:</span>
                <span class="text-[11px] font-bold" x-text="pstTime || 'Loading PST...'"></span>
            </div>

        </div>
    </div>

    <!-- 2. MAIN NAVIGATION BAR (FLUID CONTAINER) -->
    <nav x-data="{ menuDropdown: false, mobileOpen: false }" class="dynamic-card-bg border-b shadow-xs sticky top-0 z-40 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Left Side: Barangay WebP Logo + LBSP & Full System Title -->
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/barangay-logo.webp') }}" 
                         alt="Barangay Logo" 
                         class="w-11 h-11 object-contain drop-shadow-xs">
                    <div>
                        <span class="text-xl font-black tracking-tight text-slate-900 block leading-none">
                            LBSP
                        </span>
                        <span class="text-[10px] font-bold uppercase text-slate-600 tracking-wider block mt-0.5">
                            Local Barangay Service Portal
                        </span>
                    </div>
                </a>

                <!-- Right Side: Combined Single Menu Dropdown (Desktop) -->
                <div class="hidden md:block relative" @click.away="menuDropdown = false">
                    <button @click="menuDropdown = !menuDropdown" 
                            type="button" 
                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-xl border border-slate-300 font-extrabold text-xs flex items-center gap-2 cursor-pointer transition shadow-xs">
                        <span>☰ Menu Options</span>
                        <span class="text-[10px]">▼</span>
                    </button>

                    <!-- Compact Dropdown Items -->
                    <div x-show="menuDropdown" 
                         x-cloak 
                         x-transition 
                         class="absolute right-0 top-11 w-56 bg-white border border-slate-200 rounded-xl shadow-xl py-2 z-50 text-xs font-extrabold space-y-1">
                        
                        <!-- Accessibility Action -->
                        <button @click="$dispatch('open-accessibility'); menuDropdown = false" 
                                type="button" 
                                class="w-full text-left px-4 py-2.5 text-slate-700 hover:bg-slate-100 flex items-center gap-2 cursor-pointer">
                            <span>♿ Accessibility</span>
                        </button>

                        <div class="border-t border-slate-100"></div>

                        <!-- Auth Actions -->
                        @auth
                            <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 text-blue-800 hover:bg-blue-50">
                                📊 Return to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block px-4 py-2.5 text-slate-800 hover:bg-slate-100">
                                🔑 Log In
                            </a>
                            <a href="{{ route('register') }}" class="block px-4 py-2.5 text-blue-800 hover:bg-blue-50">
                                📝 Register Resident
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Mobile Hamburger Toggle -->
                <div class="flex md:hidden items-center gap-2">
                    <button @click="mobileOpen = !mobileOpen" class="p-2 rounded-md text-slate-700 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': mobileOpen, 'inline-flex': !mobileOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !mobileOpen, 'inline-flex': mobileOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Drawer -->
        <div :class="{'block': mobileOpen, 'hidden': !mobileOpen}" class="hidden md:hidden border-t border-slate-200 dynamic-card-bg px-4 pt-3 pb-6 space-y-3 text-xs font-bold">
            <button @click="$dispatch('open-accessibility'); mobileOpen = false" class="block w-full text-left text-slate-800">♿ Accessibility</button>
            <a href="{{ route('home') }}" class="block text-slate-800">Home</a>
            <a href="{{ route('governance') }}" class="block text-blue-800">Estruktura (DILG, Barangay, SK)</a>
            <a href="{{ route('citizens-charter') }}" class="block text-blue-800">Citizen's Charter & FOI</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block text-blue-700">📊 Return to Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="block text-slate-800">Log In</a>
                <a href="{{ route('register') }}" class="block text-blue-700">Register Resident</a>
            @endauth
        </div>
    </nav>
</header>