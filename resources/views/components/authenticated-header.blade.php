@php
    $totalAccountsCount = \App\Models\User::count();
    $canAccessUserMgmt = in_array(auth()->user()->role, ['developer', 'admin']) || auth()->user()->can_manage_users;
    $canAccessDesignSystem = in_array(auth()->user()->role, ['developer', 'admin', 'chairman', 'secretary']);
@endphp

<nav x-data="{ open: false, profileDropdown: false }" class="dynamic-card-bg border-b shadow-xs sticky top-0 z-40 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">

            <!-- Brand Logo (Main Dashboard Link with barangay-logo.webp) -->
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/barangay-logo.webp') }}"
                         alt="Barangay Logo"
                         class="w-10 h-10 object-contain drop-shadow-xs">
                    <div>
                        <span class="text-lg font-black tracking-tight dynamic-primary-text block leading-tight">
                            LBSP PORTAL
                        </span>
                        <span class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest block">
                            ● Authenticated Session
                        </span>
                    </div>
                </a>
            </div>

            <!-- User Profile Dropdown Menu -->
            <div class="hidden md:flex items-center gap-4 relative" @click.away="profileDropdown = false">
                <div class="text-right">
                    <span class="block text-xs font-bold text-gray-900 dark:text-slate-100 leading-none">{{ Auth::user()->name }}</span>
                    <span class="text-[10px] font-extrabold uppercase dynamic-secondary-text">{{ Auth::user()->role }}</span>
                </div>

                <button @click="profileDropdown = !profileDropdown" type="button" class="w-9 h-9 rounded-full bg-slate-200 border-2 border-gray-300 flex items-center justify-center text-sm font-bold dynamic-primary-text hover:border-blue-500 focus:outline-none cursor-pointer">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </button>

                <!-- Dropdown Items -->
                <div x-show="profileDropdown"
                     x-cloak
                     x-transition
                     class="absolute right-0 top-12 w-64 bg-white dark:bg-slate-900 border border-gray-200 dark:border-slate-800 rounded-xl shadow-xl py-2 z-50 text-xs">

                    <!-- Theme System Engine (Inside Dropdown) -->
                    @if($canAccessDesignSystem)
                        <a href="{{ route('admin.design-system.index') }}" class="flex items-center gap-2 px-4 py-2.5 text-amber-800 dark:text-amber-400 bg-amber-50/60 dark:bg-amber-950/30 hover:bg-amber-100 dark:hover:bg-amber-900/50 font-extrabold">
                            🎨 Theme System Engine
                        </a>
                        <div class="border-t my-1 dark:border-slate-800"></div>
                    @endif

                    <!-- Accessibility Option Button (Clean Single Event Dispatch) -->
                    <button @click="window.dispatchEvent(new Event('open-accessibility')); profileDropdown = false"
                            type="button"
                            class="w-full text-left flex items-center gap-2 px-4 py-2.5 text-purple-700 dark:text-purple-400 hover:bg-purple-50 dark:hover:bg-slate-800 font-extrabold cursor-pointer">
                        <span>♿</span>
                        <span>Accessibility Options</span>
                    </button>

                    <div class="border-t my-1 dark:border-slate-800"></div>

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-gray-700 dark:text-slate-200 hover:bg-gray-100 dark:hover:bg-slate-800 font-bold">
                        👤 Edit Profile & Password
                    </a>

                    @if($canAccessUserMgmt)
                        <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between px-4 py-2.5 text-blue-700 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-slate-800 font-extrabold border-y border-gray-100 dark:border-slate-800">
                            <span class="flex items-center gap-2">
                                👥 List of Accounts
                            </span>
                            <span class="px-2 py-0.5 text-[10px] font-black bg-blue-600 text-white rounded-full shadow-xs">
                                {{ $totalAccountsCount }}
                            </span>
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2.5 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-slate-800 font-bold cursor-pointer">
                            🚪 Log Out
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</nav>
