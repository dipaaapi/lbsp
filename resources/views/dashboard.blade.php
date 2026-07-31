<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        @if(session('welcome_toast'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 5000)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform translate-y-[-10px]"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform translate-y-[-10px]"
                 class="fixed top-20 right-6 z-50 bg-slate-900 text-white font-bold text-xs px-5 py-4 rounded-2xl shadow-2xl border border-slate-700 flex items-center gap-3">

                <span class="text-base">👋</span>
                <div>
                    <h4 class="font-black text-blue-400 uppercase text-[10px] tracking-wider">Access Granted</h4>
                    <p class="text-xs text-slate-200">{{ session('welcome_toast') }}</p>
                </div>

                <button @click="show = false" class="text-slate-400 hover:text-white font-bold ml-2 text-sm" aria-label="Close Toast">&times;</button>
            </div>
        @endif

        @include('pages.dashboard.panels.stats')

        @include('pages.dashboard.panels.chart')

        @include('pages.dashboard.panels.logs')

    </div>
</x-app-layout>
