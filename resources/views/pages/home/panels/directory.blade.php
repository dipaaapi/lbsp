<!-- PANEL 2: SERVICES DIRECTORY & SITEMAP PANEL -->
<div class="space-y-6">
    <div class="border-b pb-3 border-slate-200 flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-black text-slate-900 flex items-center gap-2">
                🗺️ Direktoryo ng mga Pampublikong Serbisyo
            </h2>
            <p class="text-xs text-slate-500 mt-1">
                Struktura ng e-services, mga issuances, at mga tanggapan alinsunod sa DILG.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Category 1 -->
        <div class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-2 border-b pb-3 border-slate-200">
                <span class="text-xl">🏛️</span>
                <h3 class="font-extrabold text-sm text-slate-900">1. Profiling at Layunin</h3>
            </div>
            <ul class="space-y-2.5 text-xs font-semibold text-slate-600">
                <li><a href="{{ route('governance') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Mission & Vision Statement</a></li>
                <li><a href="{{ route('governance') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Kasaysayan ng Barangay</a></li>
                <li><a href="{{ route('governance') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Sangguniang Kabataan (SK) History</a></li>
                <li><a href="{{ route('governance') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ DILG Legal Mandates</a></li>
            </ul>
        </div>

        <!-- Category 2 -->
        <div class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-2 border-b pb-3 border-slate-200">
                <span class="text-xl">📄</span>
                <h3 class="font-extrabold text-sm text-slate-900">2. E-Services & Issuances</h3>
            </div>
            <ul class="space-y-2.5 text-xs font-semibold text-slate-600">
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Request Barangay Clearance</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Certificate of Indigency</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Business Permit Clearance</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ First Time Jobseeker Certificate</a></li>
            </ul>
        </div>

        <!-- Category 3 -->
        <div class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-2 border-b pb-3 border-slate-200">
                <span class="text-xl">⚖️</span>
                <h3 class="font-extrabold text-sm text-slate-900">3. Kapayapaan at Katarungan</h3>
            </div>
            <ul class="space-y-2.5 text-xs font-semibold text-slate-600">
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Incident Reporting Desk</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Lupon Tagapamayapa Proceedings</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Barangay Tanod Patrol Unit</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ BDRRMC Disaster Response</a></li>
            </ul>
        </div>

        <!-- Category 4 -->
        <div class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
            <div class="flex items-center gap-2 border-b pb-3 border-slate-200">
                <span class="text-xl">📊</span>
                <h3 class="font-extrabold text-sm text-slate-900">4. Transpormasyon at Saklolo</h3>
            </div>
            <ul class="space-y-2.5 text-xs font-semibold text-slate-600">
                <li><a href="{{ route('citizens-charter') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Transparency Seal & FOI</a></li>
                <li><a href="{{ route('citizens-charter') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Citizen's Charter Manual</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ ARTA Ease of Doing Business</a></li>
                <li><a href="{{ route('login') }}" class="hover:text-blue-700 hover:underline flex items-center gap-1.5">▪ Full Disclosure Policy Board</a></li>
            </ul>
        </div>

    </div>
</div>