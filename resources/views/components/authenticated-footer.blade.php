<footer x-data="{
            remaining: 120,
            isIdle: false,
            scrollPos: 0,
            isAtBottom: false,
            updateScrollState() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const windowHeight = window.innerHeight;
                const documentHeight = document.documentElement.scrollHeight;

                this.scrollPos = scrollTop;
                // Consider 'bottom' when within 100px of the page end
                this.isAtBottom = (scrollTop + windowHeight) >= (documentHeight - 100);
            }
        }"
        @idle-tick.window="remaining = $event.detail.remaining; isIdle = $event.detail.isIdle"
        @scroll.window="updateScrollState()"
        x-init="updateScrollState()"
        class="fixed bottom-0 left-0 right-0 z-40 dynamic-card-bg border-t shadow-lg transition-colors duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex justify-between items-center text-xs text-gray-500 font-medium">

            <!-- System Identity & Live Idle Counter -->
            <div class="flex items-center gap-3">
                <span class="font-bold text-gray-800">🏛️ LBSP Portal</span>
                <span class="hidden sm:inline">•</span>

                <!-- ACTIVE SESSION STATUS -->
                <template x-if="!isIdle">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        Active Session
                    </span>
                </template>

                <!-- IDLE COUNTDOWN STATUS -->
                <template x-if="isIdle">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-300">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-bounce"></span>
                        Idle Countdown: <span x-text="remaining" class="font-extrabold text-amber-900"></span>s
                    </span>
                </template>
            </div>

            <!-- Right Container: Footer Text + Exclusive Single Scroll Button -->
            <div class="flex items-center gap-3">
                <p class="hidden md:block">&copy; 2026 Barangay LBSP.</p>

                <!-- OPTION A: Show SCROLL DOWN when at the top of page -->
                <button x-show="scrollPos <= 150"
                        x-cloak
                        @click="window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' })"
                        x-transition
                        type="button"
                        class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 shadow-2xs rounded-lg text-xs font-extrabold flex items-center gap-1.5 cursor-pointer hover:scale-105 transition-all"
                        title="Scroll down to page bottom">
                    <span>▼</span>
                    <span class="hidden sm:inline">Scroll Down</span>
                </button>

                <!-- OPTION B: Show SCROLL TOP when scrolled down or at bottom -->
                <button x-show="scrollPos > 150"
                        x-cloak
                        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        x-transition
                        type="button"
                        class="px-3.5 py-1.5 dynamic-btn-primary shadow-md rounded-lg text-xs font-bold flex items-center gap-1.5 cursor-pointer hover:scale-105 transition-all"
                        title="Scroll back to top">
                    <span>▲</span>
                    <span class="hidden sm:inline">Scroll Top</span>
                </button>
            </div>

        </div>
    </div>
</footer>
