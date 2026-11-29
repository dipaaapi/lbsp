@extends('layouts.guest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    
    <!-- Page Header Banner -->
    <div class="dynamic-card-bg p-8 rounded-2xl shadow-xs border border-slate-200 text-center space-y-3">
        <span class="text-xs font-black tracking-widest text-blue-800 uppercase block">Republika ng Pilipinas • DILG Compliant Portal</span>
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900">🏛️ Tungkol sa Barangay LBSP</h1>
        <p class="text-xs sm:text-sm text-slate-600 max-w-2xl mx-auto font-medium">
            Kilalanin ang aming kasaysayan, layunin, at ang mga pangunahing adhikain ng Pamahalaang Barangay at Sangguniang Kabataan.
        </p>
    </div>

    <!-- MISSION & VISION SECTION (DILG STANDARD) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- VISION CARD -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-3 border-b pb-4 border-slate-100">
                <div class="w-12 h-12 bg-amber-100 text-amber-900 rounded-xl flex items-center justify-center text-2xl font-black">
                    👁️
                </div>
                <div>
                    <h2 class="text-xl font-black text-slate-900">Aming Pananaw (Vision)</h2>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Barangay LBSP Vision Statement</span>
                </div>
            </div>
            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium">
                "Isang progresibo, ligtas, at maunlad na Pamayanang LBSP na may matatag na pananalig sa Diyos, nagkakaisang mamamayan, nagtataguyod ng malinis na kapaligiran, at pinamumunuan ng isang tapat, transparent, at makabagong pamahalaang lokal."
            </p>
        </div>

        <!-- MISSION CARD -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-3 border-b pb-4 border-slate-100">
                <div class="w-12 h-12 bg-blue-100 text-blue-900 rounded-xl flex items-center justify-center text-2xl font-black">
                    🎯
                </div>
                <div>
                    <h2 class="text-xl font-black text-slate-900">Aming Layunin (Mission)</h2>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Barangay LBSP Mission Statement</span>
                </div>
            </div>
            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-700 font-medium">
                <li class="flex items-start gap-2">
                    <span class="text-blue-600 font-bold">✓</span>
                    <span>Maghatid ng mabilis, maasahan, at epektibong serbisyong pampubliko gamit ang e-governance.</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-blue-600 font-bold">✓</span>
                    <span>Panatilihin ang kapayapaan, kaayusan, at kaligtasan sa bawat purok at tahanan.</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-blue-600 font-bold">✓</span>
                    <span>Isulong ang mga programang pangkalusugan, edukasyon, at pangkabuhayan para sa lahat.</span>
                </li>
            </ul>
        </div>

    </div>

    <!-- HISTORY SECTION: BARANGAY & SK -->
    <div class="space-y-8">
        
        <!-- BARANGAY HISTORY -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-3 border-b pb-4 border-slate-100">
                <span class="text-3xl">📜</span>
                <div>
                    <h2 class="text-xl font-black text-slate-900">Kasaysayan ng Barangay (Barangay History)</h2>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Lokal na Pinagmulan at Pag-unlad</span>
                </div>
            </div>
            <div class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium space-y-3">
                <p>
                    Ang Barangay LBSP ay opisyal na itinatag bilang isa sa mga pangunahing komunidad sa lalawigan. Mula sa isang simpleng pamayanan ng mga magsasaka at manggagawa, ito ay mabilis na umunlad tungo sa pagiging isang sentro ng e-governance at pampublikong serbisyo.
                </p>
                <p>
                    Sa paglipas ng mga taon, sa ilalim ng pamumuno ng iba't ibang Lupon ng Barangay at suporta ng DILG, napanatili ng Barangay LBSP ang mabilis na pagtugon sa mga pangangailangan ng mamamayan sa pamamagitan ng mga ordinansa at modernong pasilidad.
                </p>
            </div>
        </div>

        <!-- SK HISTORY & YOUTH DEVELOPMENT -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-3 border-b pb-4 border-slate-100">
                <span class="text-3xl">🌟</span>
                <div>
                    <h2 class="text-xl font-black text-slate-900">Sangguniang Kabataan (SK) History & Development</h2>
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pamumuno ng Kabataan sa Pamayanan</span>
                </div>
            </div>
            <div class="text-xs sm:text-sm text-slate-700 leading-relaxed font-medium space-y-3">
                <p>
                    Isinilang ang Sangguniang Kabataan (SK) ng Barangay LBSP alinsunod sa Republic Act No. 10742 (SK Reform Act of 2015). Ang lupon ng kabataan ay patuloy na nagiging boses at gabay ng mga kabataan sa larangan ng palakasan, edukasyon, usaping pangkaisipan (mental health awareness), at leadership training.
                </p>
            </div>
        </div>

    </div>

</div>
@endsection