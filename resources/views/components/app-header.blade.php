<nav x-data="{ open: false }" class="dynamic-card-bg border-b shadow-2xs sticky top-0 z-40 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">

            <!-- Logo & Brand Title -->
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 dynamic-btn-primary flex items-center justify-center font-extrabold text-xl shadow-2xs">
                        🏛️
                    </div>
                    <div>
                        <span class="text-lg font-black tracking-tight dynamic-primary-text block leading-tight">
                            BARANGAY LBSP
                        </span>
                        <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest block">
                            Official Portal
                        </span>
                    </div>
                </a>
            </div>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-gray-700">
                <a href="{{ route('home') }}" class="hover:dynamic-primary-text transition">Home</a>
                <a href="{{ route('home') }}#services" class="hover:dynamic-primary-text transition">Services</a>
                <a href="{{ route('home') }}#sitemap" class="hover:dynamic-primary-text transition">Sitemap</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="hover:dynamic-primary-text transition">Dashboard</a>

                    @if(in_array(auth()->user()->role, ['admin', 'chairman', 'secretary']))
                        <a href="{{ route('admin.design-system.index') }}" class="hover:dynamic-primary-text transition font-bold dynamic-secondary-text">
                            🎨 Theme Engine
                        </a>
                    @endif
                @endauth
            </div>

            <!-- Right Desktop Auth Actions -->
            <div class="hidden md:flex items-center gap-3">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-lg border border-red-200 transition">
                            Log Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-bold text-gray-700 hover:text-gray-900 transition">
                        Log In
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 text-xs font-bold dynamic-btn-primary shadow-2xs">
                        Register
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex md:hidden items-center">
                <button @click="open = !open" class="p-2 rounded-md text-gray-600 hover:text-gray-900 focus:outline-hidden">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden md:hidden border-t border-gray-200/50 dynamic-card-bg px-4 pt-3 pb-6 space-y-3">
        <a href="{{ route('home') }}" class="block text-sm font-semibold text-gray-700">Home</a>
        <a href="{{ route('home') }}#services" class="block text-sm font-semibold text-gray-700">Services</a>
        <a href="{{ route('home') }}#sitemap" class="block text-sm font-semibold text-gray-700">Sitemap</a>

        @auth
            <a href="{{ route('dashboard') }}" class="block text-sm font-semibold text-gray-700">Dashboard</a>
            @if(in_array(auth()->user()->role, ['admin', 'chairman', 'secretary']))
                <a href="{{ route('admin.design-system.index') }}" class="block text-sm font-bold dynamic-secondary-text">🎨 Theme Engine</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t">
                @csrf
                <button type="submit" class="w-full text-left text-sm font-bold text-red-600">Log Out</button>
            </form>
        @else
            <div class="pt-2 border-t flex flex-col gap-2">
                <a href="{{ route('login') }}" class="block text-center py-2 text-sm font-bold text-gray-700 border rounded-lg">Log In</a>
                <a href="{{ route('register') }}" class="block text-center py-2 text-sm font-bold dynamic-btn-primary">Register</a>
            </div>
        @endauth
    </div>
</nav>
