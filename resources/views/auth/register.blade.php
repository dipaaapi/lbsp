<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resident Registration - Barangay LBSP Official Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-900 min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8"
      x-data="{ lang: 'en' }">

    <!-- Container Card -->
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200 grid grid-cols-1 md:grid-cols-12 min-h-[620px]">

        <!-- LEFT COLUMN: Official Branding & Info -->
        <div class="md:col-span-5 bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
            <!-- Decorative Accent Background -->
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-blue-600/20 rounded-full blur-2xl pointer-events-none"></div>

            <div class="space-y-6 relative z-10">
                <!-- Top Branding Header -->
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white rounded-xl p-1.5 shadow-md flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/barangay-logo.webp') }}" alt="Barangay LBSP Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <span class="text-[10px] font-black text-blue-200 tracking-widest block uppercase">REPUBLIC OF THE PHILIPPINES</span>
                        <h1 class="text-xl font-black text-white leading-none">LBSP</h1>
                        <p class="text-[10px] font-bold text-blue-200 tracking-wider uppercase mt-0.5">LOCAL BARANGAY SERVICE PORTAL</p>
                    </div>
                </div>

                <div class="pt-6 space-y-3">
                    <span class="inline-block bg-blue-700/60 border border-blue-400/30 text-blue-100 text-[11px] font-bold px-3 py-1 rounded-full"
                          x-text="lang === 'en' ? '📝 Resident Account Setup' : '📝 Pagpaparehistro ng Residente'">
                    </span>

                    <h2 class="text-2xl sm:text-3xl font-black text-white leading-tight"
                        x-text="lang === 'en' ? 'Register for E-Services' : 'Magparehistro para sa E-Services'">
                    </h2>

                    <p class="text-xs text-blue-100/80 leading-relaxed"
                       x-text="lang === 'en'
                           ? 'Create your official resident account to request certificates and communicate with the barangay governance.'
                           : 'Lumikha ng iyong opisyal na resident account upang mabilis na makahingi ng mga sertipikasyon at makipag-ugnayan sa pamahalaang barangay.'">
                    </p>
                </div>
            </div>

            <!-- Bottom Section: Language Toggle & Back to Home Link -->
            <div class="pt-8 border-t border-blue-700/50 space-y-4 relative z-10">
                <p class="text-[10px] text-blue-200/70 font-medium">
                    Compliant with DILG Directives & Republic Act 10173 (Data Privacy Act of 2012).
                </p>

                <div class="flex items-center justify-between gap-2 pt-1">
                    <!-- Return to Home -->
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-white hover:text-blue-200 transition">
                        ← <span x-text="lang === 'en' ? 'Return to Home' : 'Bumalik sa Homepage'"></span>
                    </a>

                    <!-- Language Switcher Button -->
                    <button type="button"
                            @click="lang = (lang === 'en' ? 'tl' : 'en')"
                            class="inline-flex items-center gap-1.5 text-[11px] font-extrabold bg-white/10 hover:bg-white/20 border border-white/20 px-2.5 py-1 rounded-lg text-white transition">
                        🌐 <span x-text="lang === 'en' ? ' Tagalog' : ' English'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Registration Form -->
        <div class="md:col-span-7 p-8 sm:p-10 flex flex-col justify-center bg-white">
            <div class="max-w-md mx-auto w-full space-y-5">
                <div>
                    <h2 class="text-2xl font-black text-slate-900"
                        x-text="lang === 'en' ? 'Barangay Resident Registration' : 'Pagpaparehistro ng Residente'">
                    </h2>
                    <p class="text-xs text-slate-500 mt-1"
                       x-text="lang === 'en' ? 'Fill out the required information below.' : 'Punan ang mga kinakailangang impormasyon sa ibaba.'">
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                    @csrf

                    <!-- Full Name -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1" x-text="lang === 'en' ? 'Full Name' : 'Buong Pangalan'"></label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Juan De La Cruz" required autofocus class="w-full text-sm border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="juan@gmail.com" required class="w-full text-sm border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <!-- Contact & Purok Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Contact Number -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1" x-text="lang === 'en' ? 'Contact Number' : 'Numero ng Telepono'"></label>
                            <input type="text" name="contact_number" value="{{ old('contact_number') }}" placeholder="09123456789" required class="w-full text-sm border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                            <x-input-error :messages="$errors->get('contact_number')" class="mt-1" />
                        </div>

                        <!-- Purok / Zone -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Purok / Zone</label>
                            <select name="purok" required class="w-full text-sm border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                                <option value="" disabled selected x-text="lang === 'en' ? '-- Select --' : '-- Pumili --'"></option>
                                <option value="Purok 1">Purok 1</option>
                                <option value="Purok 2">Purok 2</option>
                                <option value="Purok 3">Purok 3</option>
                                <option value="Purok 4">Purok 4</option>
                                <option value="Purok 5">Purok 5</option>
                                <option value="Purok 6">Purok 6</option>
                                <option value="Purok 7">Purok 7</option>
                            </select>
                            <x-input-error :messages="$errors->get('purok')" class="mt-1" />
                        </div>
                    </div>

                    <!-- Password & Confirmation Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Password</label>
                            <input type="password" name="password" required placeholder="••••••••" class="w-full text-sm border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                            <x-input-error :messages="$errors->get('password')" class="mt-1" />
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1" x-text="lang === 'en' ? 'Confirm Password' : 'Kumpirmahin ang Password'"></label>
                            <input type="password" name="password_confirmation" required placeholder="••••••••" class="w-full text-sm border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 font-extrabold text-sm bg-blue-700 hover:bg-blue-800 text-white rounded-lg shadow-md transition mt-2"
                            x-text="lang === 'en' ? 'Complete Registration' : 'Kumpirmahin ang Pagpaparehistro'">
                    </button>
                </form>

                <div class="pt-3 border-t border-slate-100 text-center text-xs text-slate-500">
                    <span x-text="lang === 'en' ? 'Already have an account?' : 'May umiiral ka nang account?'"></span>
                    <a href="{{ route('login') }}" class="font-bold text-blue-700 hover:underline"
                       x-text="lang === 'en' ? 'Log In Here' : 'Mag-login Dito'">
                    </a>
                </div>
            </div>
        </div>

    </div>

</body>
</html>
