<div x-data="accessibilityEngine()" x-init="initEngine()" class="relative z-50">

    <!-- Modal Backdrop & Window -->
    <div x-show="openModal"
         x-cloak
         @click.away="openModal = false"
         x-transition
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-6 text-slate-800">

            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b pb-3 border-slate-200">
                <div class="flex items-center gap-2">
                    <span class="text-xl">♿</span>
                    <h3 class="text-base font-extrabold text-slate-900" x-text="lang === 'en' ? 'Accessibility Options' : 'Mga Pilian sa Accessibilidad'">Accessibility Options</h3>
                </div>
                <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 text-2xl font-black cursor-pointer">&times;</button>
            </div>

            <div class="space-y-4 text-xs font-semibold">

                <!-- 1. Wika / Language Option (WORKING) -->
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-between gap-4">
                    <div class="space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="text-base">🌐</span>
                            <h4 class="font-extrabold text-sm text-slate-800">Wika / Language</h4>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium">
                            <span x-text="lang === 'en' ? 'Switch entire portal language' : 'Isalin ang buong portal sa Tagalog / English'"></span>
                        </p>
                    </div>

                    <!-- Active Working Language Toggle Button -->
                    <button type="button"
                            @click="toggleLanguage()"
                            class="px-4 py-2 text-xs font-black rounded-xl border transition shadow-2xs flex items-center gap-1.5 cursor-pointer"
                            :class="lang === 'en' ? 'bg-blue-900 text-white border-blue-900 hover:bg-blue-800' : 'bg-emerald-600 text-white border-emerald-600 hover:bg-emerald-700'">
                        <span x-text="lang === 'en' ? '🇺🇸 English' : '🇵🇭 Tagalog'"></span>
                    </button>
                </div>

                <!-- 2. Dyslexia Font Toggle (WORKING) -->
                <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-xl border border-slate-200">
                    <div>
                        <span class="block font-extrabold text-sm text-slate-900" x-text="lang === 'en' ? '📖 Dyslexia-Friendly Font' : '📖 Font para sa Dyslexia'">📖 Dyslexia-Friendly Font</span>
                        <span class="text-[10px] text-slate-500" x-text="lang === 'en' ? 'Enable easy-to-read typeface' : 'Paganahin ang madaling basahing font'">Paganahin ang madaling basahing font</span>
                    </div>
                    <button @click="toggleDyslexiaFont()" type="button" :class="isDyslexic ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-800'" class="px-3.5 py-2 font-black rounded-lg cursor-pointer transition">
                        <span x-text="isDyslexic ? (lang === 'en' ? '✓ Enabled' : '✓ Naka-on') : (lang === 'en' ? 'Disabled' : 'Naka-off')"></span>
                    </button>
                </div>

                <!-- 3. Font Scaling (WORKING) -->
                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="block font-extrabold text-sm text-slate-900" x-text="lang === 'en' ? '🔤 Font Size Scaling' : '🔤 Sukat ng Teksto'">🔤 Font Size Scaling</span>
                        <span class="text-xs font-black text-blue-700" x-text="fontSize + '%'"></span>
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <button @click="adjustFontSize(-10)" type="button" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 rounded-lg font-black text-sm cursor-pointer">A-</button>
                        <button @click="resetFontSize()" type="button" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 rounded-lg font-black text-xs cursor-pointer" x-text="lang === 'en' ? 'Reset' : 'I-reset'">Reset</button>
                        <button @click="adjustFontSize(10)" type="button" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 rounded-lg font-black text-sm cursor-pointer">A+</button>
                    </div>
                </div>

            </div>

            <div class="pt-2 border-t border-slate-200 flex justify-end">
                <button @click="openModal = false" class="px-5 py-2 bg-blue-700 hover:bg-blue-800 text-white font-extrabold text-xs rounded-xl shadow-sm cursor-pointer">
                    <span x-text="lang === 'en' ? 'Done & Close' : 'Tapos at Isara'">Done & Close</span>
                </button>
            </div>

        </div>
    </div>

</div>

<script>
    function accessibilityEngine() {
        return {
            openModal: false,
            lang: localStorage.getItem('lbsp_lang') || 'en',
            isDyslexic: localStorage.getItem('lbsp_dyslexic') === 'true',
            fontSize: parseInt(localStorage.getItem('lbsp_font_size') || '100'),

            initEngine() {
                // Standard global window listener
                window.addEventListener('open-accessibility', () => {
                    this.openModal = true;
                });

                this.applySettings();
            },

            toggleLanguage() {
                this.lang = (this.lang === 'en' ? 'tl' : 'en');
                localStorage.setItem('lbsp_lang', this.lang);
                window.dispatchEvent(new CustomEvent('lang-changed', { detail: this.lang, bubbles: true }));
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
                if (this.isDyslexic) {
                    document.body.style.fontFamily = 'Comic Sans MS, OpenDyslexic, sans-serif';
                } else {
                    document.body.style.fontFamily = '';
                }

                document.documentElement.style.fontSize = this.fontSize + '%';
            }
        }
    }
</script>
