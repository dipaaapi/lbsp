<x-layouts.authenticated title="Theme System Engine - Barangay LBSP">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8" 
         x-data="{ 
            selectedElement: 'btn_primary',
            previewPrimary: '{{ $themeSettings['primary_color'] ?? '#1E3A8A' }}',
            previewSecondary: '{{ $themeSettings['secondary_color'] ?? '#1D4ED8' }}',
            previewHover: '{{ $themeSettings['btn_hover_color'] ?? '#1D4ED8' }}',
            previewSecondaryHover: '{{ $themeSettings['secondary_hover_color'] ?? '#1E40AF' }}',
            previewFocus: '{{ $themeSettings['input_focus_color'] ?? '#2563EB' }}',
            previewRadius: '{{ $themeSettings['border_radius'] ?? '0.375rem' }}',
            previewBorderWidth: '{{ $themeSettings['border_width'] ?? '1px' }}',
            createModal: false
         }">
        
        <!-- Toast Notification -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed top-24 right-6 z-50 bg-emerald-600 text-white font-extrabold text-xs px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3">
                <span>✅ {{ session('success') }}</span>
                <button @click="show = false" class="text-white font-bold cursor-pointer">&times;</button>
            </div>
        @endif

        <!-- Page Header -->
        <div class="dynamic-card-bg p-6 rounded-xl shadow-xs border border-slate-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-900 flex items-center gap-2">
                    🎨 Theme & Design System Engine
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Bawat UI Element ay may sariling hiwalay na styling controls, hover states, at radius options.
                </p>
            </div>
        </div>

        <!-- EQUAL-HEIGHT ALIGNED SYSTEM THEMES GRID -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            
            <!-- Default Toggle Switch Card -->
            <div class="lg:col-span-5 dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-2xs flex flex-col justify-between space-y-4 h-full">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase text-slate-400">System Theme Control</span>
                        <span class="px-2 py-0.5 text-[10px] font-black rounded-sm {{ $isDefault === '1' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $isDefault === '1' ? 'DEFAULT' : 'CUSTOM' }}
                        </span>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900 mt-2">Official Barangay LBSP Theme</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        I-lock ang buong portal sa opisyal na branding scheme.
                    </p>
                </div>

                <form method="POST" action="{{ route('admin.design-system.update') }}" class="pt-2">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="toggle_default" value="1">
                    <input type="hidden" name="is_default" value="{{ $isDefault === '1' ? '0' : '1' }}">

                    <button type="submit" class="w-full py-3 px-4 font-extrabold text-xs rounded-xl cursor-pointer transition flex items-center justify-center gap-2 {{ $isDefault === '1' ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-800 hover:bg-slate-300' }}">
                        <span>{{ $isDefault === '1' ? '🟢 Official Default Active' : '⚪ Switch to Official Default' }}</span>
                    </button>
                </form>
            </div>

            <!-- Preset Theme Cards -->
            <div class="lg:col-span-7 dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-2xs flex flex-col justify-between space-y-4 h-full">
                <div>
                    <span class="text-[11px] font-extrabold uppercase text-slate-400">Theme Presets Library</span>
                    <h3 class="text-base font-extrabold text-slate-900 mt-1">Preset Library</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    @foreach($themes as $t)
                        <div class="p-3 border rounded-xl bg-slate-50 relative space-y-2">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded-full border" style="background-color: {{ $t->primary_color }}"></span>
                                <span class="w-3.5 h-3.5 rounded-full border" style="background-color: {{ $t->secondary_color }}"></span>
                            </div>
                            <span class="block text-xs font-extrabold text-slate-800 truncate">{{ $t->name }}</span>
                            
                            <div class="flex items-center justify-between pt-1 border-t">
                                <form method="POST" action="{{ route('admin.design-system.update') }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="select_preset" value="1">
                                    <input type="hidden" name="preset_theme_id" value="{{ $t->id }}">
                                    <button type="submit" class="text-[10px] font-bold text-blue-600 hover:underline cursor-pointer">Apply</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- GRANULAR INDIVIDUAL TARGET UI COMPONENT CUSTOMIZER -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <div class="lg:col-span-6 space-y-6">
                <div class="dynamic-card-bg p-6 rounded-2xl shadow-xs border border-slate-200 space-y-5">
                    
                    <div>
                        <h3 class="font-extrabold text-base text-slate-900">⚙️ Select Specific Element to Edit</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Naka-hiwalay na ang bawat UI element para sa eksaktong customization.</p>
                    </div>

                    <!-- GRANULAR TARGET ELEMENT DROPDOWN -->
                    <div>
                        <label class="block text-xs font-extrabold text-slate-700 mb-1">Target UI Component</label>
                        <select x-model="selectedElement" class="w-full text-xs p-2.5 border border-slate-300 rounded-lg font-bold bg-slate-50 text-slate-900">
                            <option value="btn_primary">🔘 Primary Button Only</option>
                            <option value="btn_secondary">🔘 Secondary Button Only (With Hover State)</option>
                            <option value="btn_outline">🔘 Outline Button Only</option>
                            <option value="input_text">📝 Text Input Fields Only</option>
                            <option value="textarea">📄 Textarea Fields Only</option>
                            <option value="select">🔽 Dropdown Select Boxes Only</option>
                            <option value="checkbox">☑️ Checkboxes Only</option>
                            <option value="radio">🔘 Radio Buttons Only</option>
                        </select>
                    </div>

                    <form method="POST" action="{{ route('admin.design-system.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="primary_color" :value="previewPrimary">
                        <input type="hidden" name="secondary_color" :value="previewSecondary">
                        <input type="hidden" name="btn_hover_color" :value="previewHover">
                        <input type="hidden" name="secondary_hover_color" :value="previewSecondaryHover">
                        <input type="hidden" name="input_focus_color" :value="previewFocus">
                        <input type="hidden" name="border_radius" :value="previewRadius">
                        <input type="hidden" name="border_width" :value="previewBorderWidth">

                        <!-- 1. PRIMARY BUTTON CONTROLS -->
                        <div x-show="selectedElement === 'btn_primary'" class="space-y-3">
                            <div class="p-2.5 bg-blue-50 text-blue-900 rounded-lg text-xs font-bold">
                                Editing: Primary Button Color & Primary Hover State
                            </div>
                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <label class="block font-bold mb-1 text-slate-700">Primary Color</label>
                                    <input type="color" x-model="previewPrimary" class="w-full h-9 p-1 border rounded-sm cursor-pointer">
                                </div>
                                <div>
                                    <label class="block font-bold mb-1 text-slate-700">Primary Hover Color</label>
                                    <input type="color" x-model="previewHover" class="w-full h-9 p-1 border rounded-sm cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <!-- 2. SECONDARY BUTTON CONTROLS (WITH HOVER STATE) -->
                        <div x-show="selectedElement === 'btn_secondary'" class="space-y-3" x-cloak>
                            <div class="p-2.5 bg-indigo-50 text-indigo-900 rounded-lg text-xs font-bold">
                                Editing: Secondary Button Base & Secondary Hover State
                            </div>
                            <div class="grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <label class="block font-bold mb-1 text-slate-700">Secondary Base Color</label>
                                    <input type="color" x-model="previewSecondary" class="w-full h-9 p-1 border rounded-sm cursor-pointer">
                                </div>
                                <div>
                                    <label class="block font-bold mb-1 text-slate-700">Secondary Hover Color (Overstate)</label>
                                    <input type="color" x-model="previewSecondaryHover" class="w-full h-9 p-1 border rounded-sm cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <!-- 3. INPUTS, TEXTAREA, SELECT, CHECKBOX & RADIO CONTROLS -->
                        <div x-show="['input_text', 'textarea', 'select', 'checkbox', 'radio'].includes(selectedElement)" class="space-y-3" x-cloak>
                            <div class="p-2.5 bg-amber-50 text-amber-900 rounded-lg text-xs font-bold">
                                Editing Focus Glow & Element Border Radius
                            </div>
                            <div class="text-xs">
                                <label class="block font-bold mb-1 text-slate-700">Focus Outline Glow Color</label>
                                <input type="color" x-model="previewFocus" class="w-full h-9 p-1 border rounded-sm cursor-pointer">
                            </div>
                        </div>

                        <!-- SHARED BORDER & RADIUS CONTROLS -->
                        <div class="grid grid-cols-2 gap-3 text-xs pt-2 border-t">
                            <div>
                                <label class="block font-bold mb-1 text-slate-700">Border Radius for Element</label>
                                <select name="border_radius" x-model="previewRadius" class="w-full text-xs p-2 border rounded-sm">
                                    <option value="0rem">Square (0px)</option>
                                    <option value="0.375rem">Rounded Small (6px)</option>
                                    <option value="0.75rem">Rounded Medium (12px)</option>
                                    <option value="1.5rem">Pill Rounded (24px)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold mb-1 text-slate-700">Border Thickness</label>
                                <select name="border_width" x-model="previewBorderWidth" class="w-full text-xs p-2 border rounded-sm">
                                    <option value="0px">No Border (0px)</option>
                                    <option value="1px">Thin (1px)</option>
                                    <option value="2px">Medium (2px)</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3 font-extrabold text-xs dynamic-btn-primary shadow-md cursor-pointer mt-2">
                            💾 Save Changes
                        </button>
                    </form>

                </div>
            </div>

            <!-- LIVE REAL-TIME PREVIEW PANEL -->
            <div class="lg:col-span-6 space-y-6">
                <div class="dynamic-card-bg p-6 rounded-2xl shadow-xs border border-slate-200 space-y-6">
                    <h3 class="font-extrabold text-sm text-slate-900 border-b pb-2">👁️ Live Component Preview</h3>

                    <!-- Buttons Live Test -->
                    <div class="space-y-3">
                        <label class="block text-xs font-bold text-slate-500 uppercase">Interactive Buttons</label>
                        <div class="flex flex-wrap gap-2">
                            <button :style="{ backgroundColor: previewPrimary, borderRadius: previewRadius }" class="px-4 py-2 text-white text-xs font-bold shadow-2xs">Primary Button</button>

                            <!-- Secondary Button with Hover State Preview -->
                            <button :style="{ backgroundColor: previewSecondary, borderRadius: previewRadius }" 
                                    @mouseover="$el.style.backgroundColor = previewSecondaryHover"
                                    @mouseleave="$el.style.backgroundColor = previewSecondary"
                                    class="px-4 py-2 text-white text-xs font-bold shadow-2xs transition">
                                Secondary Button (Hover Me)
                            </button>

                            <button :style="{ borderWidth: previewBorderWidth, borderColor: previewPrimary, color: previewPrimary, borderRadius: previewRadius }" class="px-4 py-2 text-xs font-bold">Outline</button>
                        </div>
                    </div>

                    <!-- Individual Form Inputs Live Test -->
                    <div class="space-y-3 pt-2 border-t">
                        <label class="block text-xs font-bold text-slate-500 uppercase">Text Field & Textarea</label>
                        <input type="text" placeholder="Sample Text Field..." :style="{ borderRadius: previewRadius, borderWidth: previewBorderWidth }" class="w-full text-xs p-2.5 border">
                        <textarea rows="2" placeholder="Sample Textarea..." :style="{ borderRadius: previewRadius, borderWidth: previewBorderWidth }" class="w-full text-xs p-2.5 border"></textarea>
                    </div>

                    <!-- Individual Select, Checkbox & Radio Live Test -->
                    <div class="space-y-3 pt-2 border-t">
                        <label class="block text-xs font-bold text-slate-500 uppercase">Select, Checkbox, & Radio</label>
                        <select :style="{ borderRadius: previewRadius, borderWidth: previewBorderWidth }" class="w-full text-xs p-2.5 border">
                            <option>Barangay Clearance</option>
                            <option>Certificate of Indigency</option>
                        </select>

                        <div class="flex items-center gap-6 text-xs font-bold pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" checked class="w-4 h-4">
                                <span>Checkbox Option</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" checked class="w-4 h-4">
                                <span>Radio Option</span>
                            </label>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</x-layouts.authenticated>