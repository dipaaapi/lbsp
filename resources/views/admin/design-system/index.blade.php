<x-app-layout>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-6"
         x-data="{ targetComponent: 'primary_button', isDefault: true, lang: (typeof lang !== 'undefined' ? lang : 'en') }">

        <!-- 1. BREADCRUMB NAVIGATION BAR -->
        <nav class="flex items-center gap-2 text-xs font-extrabold text-slate-500 bg-white p-3.5 rounded-2xl border border-slate-200 shadow-2xs">
            <a href="{{ route('dashboard') }}" class="hover:text-blue-700 transition">📊 Dashboard</a>
            <span>/</span>
            <span class="text-slate-400">Admin</span>
            <span>/</span>
            <span class="text-blue-800 font-black">🎨 Theme System Engine</span>
        </nav>

        <!-- 2. TOP CARDS GRID -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

            <!-- System Theme Control Card with Dynamic Toggle -->
            <div class="md:col-span-6 bg-white p-6 rounded-3xl border border-slate-200 shadow-2xs space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">
                        SYSTEM THEME CONTROL
                    </span>
                    <span class="px-2.5 py-0.5 text-[10px] font-black rounded-full"
                          :class="isDefault ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-amber-100 text-amber-800 border border-amber-300'"
                          x-text="isDefault ? 'DEFAULT ACTIVE' : 'CUSTOM THEME'">
                        DEFAULT ACTIVE
                    </span>
                </div>

                <div>
                    <h3 class="text-lg font-black text-slate-900">
                        Official Barangay LBSP Theme
                    </h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">
                        Lock the entire portal to the official branding scheme or toggle for custom modifications.
                    </p>
                </div>

                <!-- Interactive Toggle Switch -->
                <div class="pt-2 flex items-center justify-between bg-slate-50 p-4 rounded-2xl border border-slate-200">
                    <span class="text-xs font-extrabold text-slate-800">
                        Lock to Official Default Theme
                    </span>

                    <button type="button"
                            @click="isDefault = !isDefault"
                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-hidden"
                            :class="isDefault ? 'bg-emerald-600' : 'bg-slate-300'">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out"
                              :class="isDefault ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                </div>
            </div>

            <!-- Preset Library Info -->
            <div class="md:col-span-6 bg-white p-6 rounded-3xl border border-slate-200 shadow-2xs flex flex-col justify-between space-y-4">
                <div class="space-y-1">
                    <span class="text-[10px] font-black uppercase text-slate-400 tracking-wider">THEME PRESETS</span>
                    <h3 class="text-lg font-black text-slate-900">
                        Preset Library & Backup
                    </h3>
                    <p class="text-xs text-slate-500 font-medium">
                        Apply pre-configured color schemes or export current theme settings.
                    </p>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="button" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold rounded-xl border border-slate-300 transition cursor-pointer">
                        📋 Load Preset Scheme
                    </button>
                    <button type="button" class="px-4 py-2 bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-bold rounded-xl border border-blue-200 transition cursor-pointer">
                        💾 Backup Config
                    </button>
                </div>
            </div>

        </div>

        <!-- 3. MAIN EDITOR FORM -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-2xs space-y-6">
            <div class="border-b pb-4 border-slate-200 space-y-1">
                <h3 class="text-xl font-black text-slate-900 flex items-center gap-2">
                    <span>⚙️</span>
                    <span>Select Specific Element to Edit</span>
                </h3>
                <p class="text-xs text-slate-500 font-medium">
                    Individual UI components are separated for exact style customization.
                </p>
            </div>

            <!-- FORM WITH CORRECT ROUTE ACTION -->
            <form method="POST" action="{{ route('admin.design-system.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Expanded Dropdown Target Menu -->
                <div class="space-y-2">
                    <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                        Target UI Component
                    </label>
                    <select name="target_component"
                            x-model="targetComponent"
                            class="w-full p-3 text-xs font-extrabold text-slate-800 bg-slate-50 border border-slate-300 rounded-2xl focus:ring-2 focus:ring-blue-600 focus:bg-white transition cursor-pointer">

                        <!-- Buttons Category -->
                        <optgroup label="🔘 Buttons & Actions">
                            <option value="primary_button">🔘 Primary Button Only</option>
                            <option value="secondary_button">⚪ Secondary Button Only (With Hover State)</option>
                            <option value="outline_button">🔲 Outline Button Only</option>
                        </optgroup>

                        <!-- Form Inputs Category -->
                        <optgroup label="📝 Form Inputs & Controls">
                            <option value="text_input">✏️ Text Input Fields Only</option>
                            <option value="textarea">📑 Textarea Fields Only</option>
                            <option value="dropdown">🔽 Dropdown Select Boxes Only</option>
                            <option value="checkbox">☑️ Checkboxes Only</option>
                            <option value="radio">🔘 Radio Buttons Only</option>
                        </optgroup>

                        <!-- Page & Structure Customization -->
                        <optgroup label="🖼️ Page Structure & Layout">
                            <option value="page_bg">🖼️ Page Background Color & Image Overlay</option>
                            <option value="card_style">🃏 Card Styles, Borders & Shadows</option>
                            <option value="toast_notification">🔔 Toast Notifications (Success / Error / Info)</option>
                        </optgroup>

                    </select>
                </div>

                <!-- DYNAMIC CONFIGURATION PANELS BASED ON SELECTED COMPONENT -->
                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200 space-y-4">

                    <!-- Panel A: Page Background & Image -->
                    <div x-show="targetComponent === 'page_bg'" class="space-y-4">
                        <h4 class="font-black text-xs text-slate-800 uppercase tracking-wider">🖼️ Page Background Settings</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs font-bold">
                            <div>
                                <label class="block mb-1 text-slate-700">Background Color</label>
                                <input type="color" name="bg_color" value="#f8fafc" class="w-full h-10 rounded-xl border border-slate-300 cursor-pointer">
                            </div>
                            <div>
                                <label class="block mb-1 text-slate-700">Background Image URL (Optional)</label>
                                <input type="text" name="bg_image_url" placeholder="https://domain.com/pattern.png" class="w-full p-2.5 rounded-xl border border-slate-300 text-xs">
                            </div>
                        </div>
                    </div>

                    <!-- Panel B: Card Styles & Modifications -->
                    <div x-show="targetComponent === 'card_style'" class="space-y-4">
                        <h4 class="font-black text-xs text-slate-800 uppercase tracking-wider">🃏 Card & Container Styling</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-bold">
                            <div>
                                <label class="block mb-1 text-slate-700">Card Background Color</label>
                                <input type="color" name="card_bg" value="#ffffff" class="w-full h-10 rounded-xl border border-slate-300 cursor-pointer">
                            </div>
                            <div>
                                <label class="block mb-1 text-slate-700">Border Radius</label>
                                <select name="card_radius" class="w-full p-2.5 rounded-xl border border-slate-300 text-xs">
                                    <option value="rounded-xl">Rounded XL (12px)</option>
                                    <option value="rounded-2xl">Rounded 2XL (16px)</option>
                                    <option value="rounded-3xl" selected>Rounded 3XL (24px)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block mb-1 text-slate-700">Shadow Elevation</label>
                                <select name="card_shadow" class="w-full p-2.5 rounded-xl border border-slate-300 text-xs">
                                    <option value="shadow-2xs">Extra Small (Flat)</option>
                                    <option value="shadow-md">Medium Elevation</option>
                                    <option value="shadow-xl">High Floating Shadow</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Panel C: Toast Notifications -->
                    <div x-show="targetComponent === 'toast_notification'" class="space-y-4">
                        <h4 class="font-black text-xs text-slate-800 uppercase tracking-wider">🔔 Toast Alert Colors</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-bold">
                            <div>
                                <label class="block mb-1 text-slate-700">Success Alert Color</label>
                                <input type="color" name="toast_success" value="#10b981" class="w-full h-10 rounded-xl border border-slate-300 cursor-pointer">
                            </div>
                            <div>
                                <label class="block mb-1 text-slate-700">Error Alert Color</label>
                                <input type="color" name="toast_error" value="#ef4444" class="w-full h-10 rounded-xl border border-slate-300 cursor-pointer">
                            </div>
                            <div>
                                <label class="block mb-1 text-slate-700">Info Alert Color</label>
                                <input type="color" name="toast_info" value="#3b82f6" class="w-full h-10 rounded-xl border border-slate-300 cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <!-- Default Button/Input Controls Panel -->
                    <div x-show="['primary_button', 'secondary_button', 'outline_button', 'text_input', 'textarea', 'dropdown', 'checkbox', 'radio'].includes(targetComponent)" class="space-y-4">
                        <h4 class="font-black text-xs text-slate-800 uppercase tracking-wider">🎨 Color & Typography Controls</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-bold">
                            <div>
                                <label class="block mb-1 text-slate-700">Primary Color</label>
                                <input type="color" name="primary_color" value="#1e3a8a" class="w-full h-10 rounded-xl border border-slate-300 cursor-pointer">
                            </div>
                            <div>
                                <label class="block mb-1 text-slate-700">Hover / Focus State</label>
                                <input type="color" name="hover_color" value="#1e40af" class="w-full h-10 rounded-xl border border-slate-300 cursor-pointer">
                            </div>
                            <div>
                                <label class="block mb-1 text-slate-700">Text Color</label>
                                <input type="color" name="text_color" value="#ffffff" class="w-full h-10 rounded-xl border border-slate-300 cursor-pointer">
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 bg-blue-900 hover:bg-blue-800 text-white font-extrabold text-xs rounded-2xl shadow-md transition cursor-pointer flex items-center justify-center gap-2">
                    <span>💾</span>
                    <span>Save Theme Changes</span>
                </button>

            </form>
        </div>

    </div>
</x-app-layout>
