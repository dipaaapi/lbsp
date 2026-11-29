@extends('layouts.guest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    
    <!-- PAGE HEADER BANNER -->
    <div class="dynamic-card-bg p-8 sm:p-12 rounded-2xl shadow-xs border border-slate-200 text-center space-y-4">
        <span class="text-xs font-black tracking-widest text-blue-900 uppercase block">
            Republika ng Pilipinas • Transparensya at Karapatan ng Mamamayan
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900">
            📜 Citizen's Charter & Freedom of Information (FOI) Portal
        </h1>
        <p class="text-xs sm:text-sm text-slate-600 max-w-3xl mx-auto font-medium leading-relaxed">
            Ipinagmamalaki ng Pamahalaang Barangay ng LBSP ang bukas, tapat, at transparent na pamamahala. Alamin ang aming mga pamantayan sa serbisyo, ang inyong karapatan sa pampublikong impormasyon, at ang aming pagtalima sa Anti-Red Tape Act.
        </p>
    </div>

    <!-- 3 KEY NATIONAL COMPLIANCE SEALS & LOGOS -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
        
        <!-- 1. TRANSPARENCY SEAL CARD -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6 flex flex-col justify-between">
            <div class="space-y-4 text-center">
                <div class="w-28 h-28 mx-auto flex items-center justify-center p-2 bg-white rounded-2xl border border-slate-100 shadow-2xs">
                    <img src="{{ asset('images/transparency-seal.svg') }}" alt="Transparency Seal Logo" class="w-full h-full object-contain" onerror="this.src='https://via.placeholder.com/150?text=Transparency+Seal'">
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-700">DBM Compliance</span>
                    <h2 class="text-lg font-black text-slate-900">Transparency Seal</h2>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed font-medium text-justify">
                    Ang Symbol of Openness ng pamahalaan. Dito inilalathala ang taunang badyet ng barangay, procurement plan, financial statements, at mga ulat ng audit mula sa Commission on Audit (COA).
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2 text-[11px] font-bold text-slate-700">
                <div class="flex items-center gap-2">
                    <span class="text-emerald-600">📜</span>
                    <span>Legal Basis: DBM National Budget Circular</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-emerald-600">📊</span>
                    <span>Full Disclosure of Barangay Badyet</span>
                </div>
            </div>
        </div>

        <!-- 2. FREEDOM OF INFORMATION (FOI) CARD -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6 flex flex-col justify-between">
            <div class="space-y-4 text-center">
                <div class="w-28 h-28 mx-auto flex items-center justify-center p-2 bg-white rounded-2xl border border-slate-100 shadow-2xs">
                    <img src="{{ asset('images/foi.png') }}" alt="Freedom of Information Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-blue-700">Executive Order No. 2</span>
                    <h2 class="text-lg font-black text-slate-900">Freedom of Information (FOI)</h2>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed font-medium text-justify">
                    Tinitiyak ng FOI na ang bawat mamamayan ay may karapatang humingi at makakita ng mga pampublikong rekord, dokumento, at opisyal na transaksyon ng barangay para sa malinis na pamamahala.
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2 text-[11px] font-bold text-slate-700">
                <div class="flex items-center gap-2">
                    <span class="text-blue-600">📜</span>
                    <span>Legal Basis: Executive Order No. 2, s. 2016</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-blue-600">🔍</span>
                    <span>Karapatan sa Pampublikong Impormasyon</span>
                </div>
            </div>
        </div>

        <!-- 3. ANTI-RED TAPE AUTHORITY (ARTA) CARD -->
        <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6 flex flex-col justify-between">
            <div class="space-y-4 text-center">
                <div class="w-28 h-28 mx-auto flex items-center justify-center p-2 bg-white rounded-2xl border border-slate-100 shadow-2xs">
                    <img src="{{ asset('images/arta-logo.svg') }}" alt="Anti-Red Tape Authority Logo" class="w-full h-full object-contain" onerror="this.src='https://via.placeholder.com/150?text=ARTA+Logo'">
                </div>
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-red-700">Republic Act No. 11032</span>
                    <h2 class="text-lg font-black text-slate-900">Anti-Red Tape Authority (ARTA)</h2>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed font-medium text-justify">
                    Sumusunod ang barangay sa "Ease of Doing Business Act". Binabawasan ang bureaucracy upang ang pagkuha ng clearance, indigency, at permit ay maging mabilis, walang lagay, at walang red tape.
                </p>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2 text-[11px] font-bold text-slate-700">
                <div class="flex items-center gap-2">
                    <span class="text-red-600">📜</span>
                    <span>Legal Basis: RA 11032 (EODB Act)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-red-600">⚡</span>
                    <span>Zero Tolerance sa Fixer at Delays</span>
                </div>
            </div>
        </div>

    </div>

    <!-- CITIZEN'S CHARTER SERVICE STANDARDS TABLE -->
    <div class="dynamic-card-bg p-8 rounded-2xl border border-slate-200 shadow-xs space-y-6">
        <div class="border-b pb-4 border-slate-100 flex flex-col sm:flex-row justify-between sm:items-center gap-2">
            <div>
                <h3 class="text-xl font-black text-slate-900">📋 Citizen's Charter - Service Standards Matrix</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pamantayan ng oras ng pagproseso, mga kailangan, at bayarin para sa bawat serbisyo:
                </p>
            </div>
            <span class="px-3 py-1 bg-emerald-100 text-emerald-800 font-extrabold text-[11px] rounded-full w-fit">
                ✓ 100% ARTA Compliant
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-900 border-b border-slate-200 font-extrabold uppercase">
                        <th class="p-3">Pangalan ng Serbisyo</th>
                        <th class="p-3">Mga Kinakailangang Dokumento</th>
                        <th class="p-3">Oras ng Pagproseso</th>
                        <th class="p-3">Opisyal na Bayarin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    <tr>
                        <td class="p-3 font-bold text-slate-900">Barangay Clearance</td>
                        <td class="p-3">Valid ID, Proof of Residency / Zone Certificate</td>
                        <td class="p-3">10 - 15 Mins (Digital Request)</td>
                        <td class="p-3">Standard Local Ordinance Fee</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-bold text-slate-900">Certificate of Indigency</td>
                        <td class="p-3">Valid ID, Endorsement mula sa Zone Leader</td>
                        <td class="p-3">10 Mins</td>
                        <td class="p-3 text-emerald-700 font-extrabold">LIBRE (Free)</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-bold text-slate-900">First Time Jobseeker Cert.</td>
                        <td class="p-3">Valid ID, Oath of Undertaking (RA 11261)</td>
                        <td class="p-3">10 Mins</td>
                        <td class="p-3 text-emerald-700 font-extrabold">LIBRE (RA 11261)</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-bold text-slate-900">Business Permit Clearance</td>
                        <td class="p-3">DTI/SEC Registration, Lease Contract / TCT</td>
                        <td class="p-3">15 - 20 Mins</td>
                        <td class="p-3">Based on Business Capitalization</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection