<div x-data="accessibilityEngine()" x-init="initEngine()" class="relative z-50">

    <div x-show="openModal" 
         x-cloak 
         @click.away="openModal = false"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        
        <div class="bg-white border border-slate-200 rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-6 text-slate-800">
            
            <div class="flex items-center justify-between border-b pb-3 border-slate-200">
                <div class="flex items-center gap-2">
                    <span class="text-xl">♿</span>
                    <h3 class="text-base font-extrabold text-slate-900">Accessibility Options</h3>
                </div>
                <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 text-2xl font-black cursor-pointer">&times;</button>
            </div>

            <div class="space-y-4 text-xs font-semibold">
                
                <!-- 1. Language Translation (SOON) -->
                <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-xl border border-slate-200 opacity-90">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="block font-extrabold text-sm text-slate-900">🌐 Wika / Language</span>
                            <span class="px-2 py-0.5 text-[9px] font-black bg-amber-100 text-amber-800 rounded-md uppercase">Coming Soon</span>
                        </div>
                        <span class="text-[10px] text-slate-500">Isalin ang buong portal sa Tagalog / English</span>
                    </div>
                    <button type="button" disabled class="px-3.5 py-2 font-black rounded-lg bg-slate-300 text-slate-600 shadow-xs cursor-not-allowed">
                        <span>🇵🇭 Tagalog</span>
                    </button>
                </div>

                <!-- 2. Dyslexia Font Toggle (WORKING) -->
                <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <div>
                        <span class="block font-extrabold text-sm text-slate-900">📖 Dyslexia-Friendly Font</span>
                        <span class="text-[10px] text-slate-500">Paganahin ang madaling basahing font</span>
                    </div>
                    <button @click="toggleDyslexiaFont()" type="button" :class="isDyslexic ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-800'" class="px-3.5 py-2 font-black rounded-lg cursor-pointer transition">
                        <span x-text="isDyslexic ? '✓ Enabled' : 'Disabled'"></span>
                    </button>
                </div>

                <!-- 3. Font Scaling (WORKING) -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="block font-extrabold text-sm text-slate-900">🔤 Font Size Scaling</span>
                        <span class="text-xs font-black text-blue-700" x-text="fontSize + '%'"></span>
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <button @click="adjustFontSize(-10)" type="button" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 rounded-lg font-black text-sm cursor-pointer">A-</button>
                        <button @click="resetFontSize()" type="button" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 rounded-lg font-black text-xs cursor-pointer">Reset</button>
                        <button @click="adjustFontSize(10)" type="button" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 rounded-lg font-black text-sm cursor-pointer">A+</button>
                    </div>
                </div>

            </div>

            <div class="pt-2 border-t border-slate-200 flex justify-end">
                <button @click="openModal = false" class="px-5 py-2 bg-blue-700 text-white font-extrabold text-xs rounded-xl shadow cursor-pointer">
                    Done & Close
                </button>
            </div>

        </div>
    </div>

</div>

<script>
function accessibilityEngine() {
    return {
        openModal: false,
        isDyslexic: localStorage.getItem('lbsp_dyslexic') === 'true',
        fontSize: parseInt(localStorage.getItem('lbsp_font_size') || '100'),

        initEngine() {
            window.addEventListener('open-accessibility', () => {
                this.openModal = true;
            });

            this.applySettings();
        },

        toggleDyslexiaFont() {
            this.isDyslexic = !this.isDyslexic;
            localStorage.setItem('lbsp_dyslexic', this.isDyslexic);
            this.applySettings();
        },

        adjustFontSize(amount) {
            if (this.fontSize + amount >= 80 && this.fontSize + amount <= 150) {
                this.fontSize += amount;
                localStorage.setItem('lbsp_font_size', this.fontSize);
                this.applySettings();
            }
        },

        resetFontSize() {
            this.fontSize = 100;
            localStorage.setItem('lbsp_font_size', 100);
            this.applySettings();
        },

        applySettings() {
            // Dyslexia Font Applied
            if (this.isDyslexic) {
                document.body.style.fontFamily = 'Comic Sans MS, OpenDyslexic, sans-serif';
            } else {
                document.body.style.fontFamily = '';
            }

            // Font Scaling Root
            document.documentElement.style.fontSize = this.fontSize + '%';
        }
    }
}
</script>