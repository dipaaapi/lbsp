<footer x-data="{ remaining: 120, isIdle: false, showScrollTop: false }" 
        @idle-tick.window="remaining = $event.detail.remaining; isIdle = $event.detail.isIdle" 
        @scroll.window="showScrollTop = (window.pageYOffset > 150 || document.documentElement.scrollTop > 150)"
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
            
            <!-- Right Container: Footer Text + Working Auto Scroll-To-Top Button -->
            <div class="flex items-center gap-4">
                <p class="hidden md:block">&copy; 2026 Barangay LBSP.</p>

                <!-- Scroll To Top Button -->
                <button x-show="showScrollTop"
                        x-cloak
                        @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        x-transition
                        type="button"
                        class="px-3.5 py-1.5 dynamic-btn-primary shadow-md rounded-lg text-xs font-bold flex items-center gap-1.5 cursor-pointer hover:scale-105 transition-transform"
                        title="Scroll back to top">
                    <span>▲</span>
                    <span>Scroll Top</span>
                </button>
            </div>

        </div>
    </div>
</footer>