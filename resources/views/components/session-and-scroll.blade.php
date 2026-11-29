<div x-data="sessionAndScrollHandler()" x-init="init()" class="relative z-50">

    <!-- IDLE SESSION WARNING TOAST (Lower-Left) -->
    <div x-show="showToast" 
         x-cloak 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-16 left-6 max-w-sm w-full bg-white border border-gray-200 dynamic-card-bg rounded-2xl shadow-2xl p-5 space-y-3 z-50">
        
        <div class="flex items-start gap-3">
            <span class="text-2xl">⏳</span>
            <div>
                <h4 class="text-sm font-extrabold dynamic-primary-text">Idle Session Warning</h4>
                <p class="text-xs text-gray-600 mt-1">
                    Matagal kang hindi gumagalaw. Awtomatikong magso-close ang iyong session pagkatapos ng 300 seconds.
                </p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-200/60">
            <form method="POST" action="{{ route('logout') }}" id="autoLogoutForm">
                @csrf
                <button type="submit" class="px-3.5 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-lg border border-red-200 transition">
                    I-logout na
                </button>
            </form>

            <button @click="keepSessionAlive()" class="px-4 py-2 text-xs font-bold dynamic-btn-primary shadow-sm">
                Oo, Ituloy
            </button>
        </div>
    </div>

</div>

<script>
function sessionAndScrollHandler() {
    return {
        showToast: false,
        elapsedSeconds: 0,
        secondInterval: null,
        toastTriggerLimit: 120, // 120s Limit
        autoLogoutLimit: 300,  // 300s Auto Logout

        init() {
            this.startCounter();

            ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach(evt => {
                window.addEventListener(evt, () => {
                    if (!this.showToast) {
                        this.resetCounter();
                    }
                });
            });
        },

        startCounter() {
            this.secondInterval = setInterval(() => {
                this.elapsedSeconds++;

                let remainingToToast = Math.max(0, this.toastTriggerLimit - this.elapsedSeconds);

                window.dispatchEvent(new CustomEvent('idle-tick', { 
                    detail: { 
                        remaining: remainingToToast,
                        totalElapsed: this.elapsedSeconds,
                        isIdle: this.elapsedSeconds >= 10
                    } 
                }));

                if (this.elapsedSeconds >= this.toastTriggerLimit && !this.showToast) {
                    this.showToast = true;
                }

                if (this.elapsedSeconds >= this.autoLogoutLimit) {
                    document.getElementById('autoLogoutForm').submit();
                }
            }, 1000);
        },

        resetCounter() {
            this.elapsedSeconds = 0;
            window.dispatchEvent(new CustomEvent('idle-tick', { 
                detail: { remaining: 120, totalElapsed: 0, isIdle: false } 
            }));
        },

        keepSessionAlive() {
            this.showToast = false;
            this.resetCounter();
        }
    }
}
</script>