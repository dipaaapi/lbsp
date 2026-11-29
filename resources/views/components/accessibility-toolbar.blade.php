<div x-data="govAccessibility()">
    <button @click="openModal()"
            type="button"
            class="w-full px-4 py-2 m-0 btn btn-ghost btn-sm flex gap-2 text-base-content hover:bg-base-200 focus:outline-hidden focus:ring-2 focus:ring-primary normal-case font-medium"
            title="GOV.PH Accessibility Features"
            aria-label="GOV.PH Accessibility Features">

        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4a2 2 0 100-4 2 2 0 000 4zm0 18v-8m0 0l-3-3m3 3l3-3m-6-2h6" />
        </svg>

        <span class="text-xs uppercase tracking-wider font-semibold opacity-90">Accessibility</span>
    </button>

    <dialog id="gov_accessibility_modal" class="modal modal-bottom sm:modal-middle" :class="{'modal-open': isOpen}">
        <div class="modal-box bg-base-100 text-base-content border border-base-300 max-w-md p-0 overflow-hidden shadow-2xl">

            <div class="bg-primary text-primary-content px-5 py-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4a2 2 0 100-4 2 2 0 000 4zm0 18v-8m0 0l-3-3m3 3l3-3m-6-2h6" />
                    </svg>
                    <div>
                        <h3 class="font-bold text-base leading-tight">GOV.PH Accessibility Options</h3>
                        <p class="text-xs opacity-80">Universal Access Settings</p>
                    </div>
                </div>
                <button @click="closeModal()" type="button" class="btn btn-sm btn-circle btn-ghost text-primary-content">✕</button>
            </div>

            <div class="p-5 space-y-3 max-h-[70vh] overflow-y-auto">

                <button @click="toggleHighContrast()"
                        type="button"
                        class="w-full flex items-center justify-between p-3 rounded-lg border border-base-200 hover:bg-base-200 transition-all text-left">
                    <span class="font-medium text-sm">High Contrast Mode</span>
                    <input type="checkbox" class="toggle toggle-primary toggle-sm" :checked="highContrast" readonly />
                </button>

                <button @click="toggleInvert()"
                        type="button"
                        class="w-full flex items-center justify-between p-3 rounded-lg border border-base-200 hover:bg-base-200 transition-all text-left">
                    <span class="font-medium text-sm">Invert Colors</span>
                    <input type="checkbox" class="toggle toggle-primary toggle-sm" :checked="inverted" readonly />
                </button>

                <button @click="toggleGrayscale()"
                        type="button"
                        class="w-full flex items-center justify-between p-3 rounded-lg border border-base-200 hover:bg-base-200 transition-all text-left">
                    <span class="font-medium text-sm">Grayscale / Monochromatic</span>
                    <input type="checkbox" class="toggle toggle-primary toggle-sm" :checked="grayscale" readonly />
                </button>

                <div class="p-3 rounded-lg border border-base-200 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="font-medium text-sm">Text Size Scaling</span>
                        <span class="badge badge-sm badge-ghost" x-text="fontSizeStep === 0 ? 'Normal' : (fontSizeStep > 0 ? '+' + fontSizeStep : fontSizeStep)"></span>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <button @click="changeFontSize('increase')" type="button" class="btn btn-sm btn-outline">A+ Larger</button>
                        <button @click="changeFontSize('reset')" type="button" class="btn btn-sm btn-ghost">Reset</button>
                        <button @click="changeFontSize('decrease')" type="button" class="btn btn-sm btn-outline">A- Smaller</button>
                    </div>
                </div>

                <button @click="toggleUnderline()"
                        type="button"
                        class="w-full flex items-center justify-between p-3 rounded-lg border border-base-200 hover:bg-base-200 transition-all text-left">
                    <span class="font-medium text-sm underline">Underline All Links</span>
                    <input type="checkbox" class="toggle toggle-primary toggle-sm" :checked="underline" readonly />
                </button>

                <button @click="toggleReadableFont()"
                        type="button"
                        class="w-full flex items-center justify-between p-3 rounded-lg border border-base-200 hover:bg-base-200 transition-all text-left">
                    <span class="font-medium text-sm">Readable / Dyslexia Font</span>
                    <input type="checkbox" class="toggle toggle-primary toggle-sm" :checked="readableFont" readonly />
                </button>

            </div>

            <div class="p-4 bg-base-200/50 border-t border-base-200 flex items-center justify-between">
                <button @click="resetAll()" type="button" class="btn btn-sm btn-outline btn-error">
                    Reset All
                </button>
                <button @click="closeModal()" type="button" class="btn btn-sm btn-primary">
                    Done
                </button>
            </div>
        </div>

        <form method="dialog" class="modal-backdrop">
            <button @click="closeModal()">close</button>
        </form>
    </dialog>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('govAccessibility', () => ({
            isOpen: false,
            highContrast: localStorage.getItem('gov_high_contrast') === 'true',
            inverted: localStorage.getItem('gov_invert') === 'true',
            grayscale: localStorage.getItem('gov_grayscale') === 'true',
            underline: localStorage.getItem('gov_underline') === 'true',
            readableFont: localStorage.getItem('gov_readable_font') === 'true',
            fontSizeStep: parseInt(localStorage.getItem('gov_font_size') || '0'),

            init() {
                this.applyStyles();
            },

            openModal() {
                this.isOpen = true;
            },

            closeModal() {
                this.isOpen = false;
            },

            toggleHighContrast() {
                this.highContrast = !this.highContrast;
                localStorage.setItem('gov_high_contrast', this.highContrast);
                this.applyStyles();
            },

            toggleInvert() {
                this.inverted = !this.inverted;
                localStorage.setItem('gov_invert', this.inverted);
                this.applyStyles();
            },

            toggleGrayscale() {
                this.grayscale = !this.grayscale;
                localStorage.setItem('gov_grayscale', this.grayscale);
                this.applyStyles();
            },

            changeFontSize(action) {
                if (action === 'increase' && this.fontSizeStep < 3) this.fontSizeStep++;
                else if (action === 'decrease' && this.fontSizeStep > -2) this.fontSizeStep--;
                else if (action === 'reset') this.fontSizeStep = 0;

                localStorage.setItem('gov_font_size', this.fontSizeStep);
                this.applyStyles();
            },

            toggleUnderline() {
                this.underline = !this.underline;
                localStorage.setItem('gov_underline', this.underline);
                this.applyStyles();
            },

            toggleReadableFont() {
                this.readableFont = !this.readableFont;
                localStorage.setItem('gov_readable_font', this.readableFont);
                this.applyStyles();
            },

            resetAll() {
                this.highContrast = false;
                this.inverted = false;
                this.grayscale = false;
                this.underline = false;
                this.readableFont = false;
                this.fontSizeStep = 0;

                localStorage.removeItem('gov_high_contrast');
                localStorage.removeItem('gov_invert');
                localStorage.removeItem('gov_grayscale');
                localStorage.removeItem('gov_underline');
                localStorage.removeItem('gov_readable_font');
                localStorage.removeItem('gov_font_size');

                this.applyStyles();
            },

            applyStyles() {
                const root = document.documentElement;

                root.classList.toggle('gov-high-contrast', this.highContrast);
                root.classList.toggle('gov-invert', this.inverted);
                root.classList.toggle('gov-grayscale', this.grayscale);
                root.classList.toggle('gov-underline-links', this.underline);
                root.classList.toggle('gov-readable-font', this.readableFont);

                root.style.fontSize = this.fontSizeStep !== 0 ? `${100 + (this.fontSizeStep * 10)}%` : '';
            }
        }));
    });
</script>

<style>
    html.gov-high-contrast { filter: contrast(150%) !important; }
    html.gov-invert { filter: invert(100%) hue-rotate(180deg) !important; }
    html.gov-invert img, html.gov-invert video, html.gov-invert .avatar { filter: invert(100%) hue-rotate(180deg) !important; }
    html.gov-grayscale { filter: grayscale(100%) !important; }
    html.gov-underline-links a { text-decoration: underline !important; }
    html.gov-readable-font * { font-family: Arial, Helvetica, sans-serif !important; }
</style>
