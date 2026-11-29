@extends('layouts.guest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    
    <!-- HEADER BANNER -->
    <div class="dynamic-card-bg p-8 sm:p-12 rounded-2xl shadow-xs border border-slate-200 text-center space-y-4">
        <span class="text-xs font-black tracking-widest text-blue-800 uppercase block">
            Republika ng Pilipinas • Pambansang Estruktura ng Lokal na Pamamahala
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900">
            🏛️ Pamamahala, Sangay, at Estruktura ng Barangay LBSP
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 max-w-3xl mx-auto font-medium leading-relaxed">
            Unawain ang ugnayan at tungkulin ng tatlong pangunahing sangay na nagpapatakbo at nagpapanatili ng kaayusan, serbisyong pampubliko, at pag-unlad ng kabataan sa pinakamababang kapulungan ng ating gobyerno.
        </p>
    </div>

    <!-- THE 3 PILLARS OF LOCAL GOVERNANCE (WITH LOGOS) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
        
        <!-- 1. DILG CARD -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6 flex flex-col justify-between">
            <div class="space-y-4 text-center">
                <div class="w-28 h-28 mx-auto flex items-center justify-center p-2 bg-white rounded-2xl border border-slate-100 shadow-2xs">
                    <img src="{{ asset('images/dilg-logo.svg') }}" alt="DILG Official Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-red-600">Supervisory Authority</span>
                    <h2 class="text-lg font-black text-slate-900">Department of the Interior and Local Government (DILG)</h2>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed font-medium text-justify">
                    Ang DILG ang katuwang ng Pambansang Pamahalaan sa pangkalahatang pangangasiwa (general supervision) sa lahat ng Local Government Units (LGUs). Tinitiyak nito na ang mga barangay ay sumusunod sa batas, transparent sa badyet, at naghahatid ng tapat na serbisyo.
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2 text-[11px] font-bold text-slate-700">
                <div class="flex items-center gap-2">
                    <span class="text-red-500">📜</span>
                    <span>Legal Basis: RA 6975 / Local Govt Code</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-red-500">🛡️</span>
                    <span>Tungkulin: Peace, Order & Good Governance</span>
                </div>
            </div>
        </div>

        <!-- 2. BARANGAY CARD -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6 flex flex-col justify-between">
            <div class="space-y-4 text-center">
                <div class="w-28 h-28 mx-auto flex items-center justify-center p-2 bg-white rounded-2xl border border-slate-100 shadow-2xs">
                    <img src="{{ asset('images/barangay-logo.webp') }}" alt="Official Barangay Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-blue-600">Primary Political Unit</span>
                    <h2 class="text-lg font-black text-slate-900">Pamahalaang Barangay</h2>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed font-medium text-justify">
                    Ang Barangay ang batayang yunit ng politika sa Pilipinas. Ito ang pangunahing tagapagpatupad ng mga kaukulang batas, ordinansa, at mga proyektong pampamahalaan. Dito direktang kumukuha ng mga katibayan, clearance, at tulong ang mga mamamayan.
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2 text-[11px] font-bold text-slate-700">
                <div class="flex items-center gap-2">
                    <span class="text-blue-500">📜</span>
                    <span>Legal Basis: RA 7160 (LGC of 1991)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-blue-500">🏛️</span>
                    <span>Tungkulin: Direct Citizen Basic Services</span>
                </div>
            </div>
        </div>

        <!-- 3. SK CARD -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6 flex flex-col justify-between">
            <div class="space-y-4 text-center">
                <div class="w-28 h-28 mx-auto flex items-center justify-center p-2 bg-white rounded-2xl border border-slate-100 shadow-2xs">
                    <img src="{{ asset('images/sk-logo.svg') }}" alt="Sangguniang Kabataan Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600">Youth Council Arm</span>
                    <h2 class="text-lg font-black text-slate-900">Sangguniang Kabataan (SK)</h2>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed font-medium text-justify">
                    Ang SK ang opisyal na kinatawan at lupon ng mga kabataan (edad 15 hanggang 30) sa barangay. Tungkulin nitong magpanukala ng mga proyektong nakatutok sa edukasyon, palakasan, kapakanan, at pamumuno ng kabataan sa tulong ng 10% SK fund allocation.
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2 text-[11px] font-bold text-slate-700">
                <div class="flex items-center gap-2">
                    <span class="text-amber-500">📜</span>
                    <span>Legal Basis: RA 10742 (SK Reform Act)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-amber-500">🌟</span>
                    <span>Tungkulin: Youth Empowerment & Sports</span>
                </div>
            </div>
        </div>

    </div>

    <!-- DETAILED MANDATES & INSTITUTIONAL LAWS -->
    <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6">
        <div class="border-b pb-4 border-slate-100">
            <h3 class="text-xl font-black text-slate-900">📖 Batayang Batas at Mandato ng Bawat Sangay</h3>
            <p class="text-xs text-slate-500 mt-1">
                Pinahihintulutan at ginagabayan ng Saligang Batas at mga Pambansang Batas ang operasyon ng ating barangay:
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-slate-700 font-medium">
            <div class="p-4 bg-slate-50 rounded-xl space-y-2 border border-slate-200/80">
                <h4 class="font-black text-sm text-slate-900">1. DILG Supervision</h4>
                <p class="leading-relaxed">
                    Sa ilalim ng Executive Order at RA 6975, binabantayan ng DILG ang pagsunod ng Barangay sa Full Disclosure Policy (FDP), pagsusumite ng badyet, at pagiging handa sa mga sakuna (BDRRMC).
                </p>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl space-y-2 border border-slate-200/80">
                <h4 class="font-black text-sm text-slate-900">2. Barangay Autonomy</h4>
                <p class="leading-relaxed">
                    Alinsunod sa RA 7160 (Local Government Code), may kapangyarihan ang Kapitan at Sangguniang Barangay na magpasa ng lokal na ordinansa, mangolekta ng permit fees, at pamunuan ang Lupon Tagapamayapa.
                </p>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl space-y-2 border border-slate-200/80">
                <h4 class="font-black text-sm text-slate-900">3. SK Financial Independence</h4>
                <p class="leading-relaxed">
                    Sa ilalim ng RA 10742 at RA 11768, ang SK ay may sariling pamamahala sa pondo para sa Comprehensive Barangay Youth Development Plan (CBYDP) at Annual Barangay Youth Investment Program (ABYIP).
                </p>
            </div>
        </div>
    </div>

</div>
@endsection