<!-- DASHBOARD PANEL 2: SERVICES & INQUIRIES STATISTICAL CHART -->
<div class="dynamic-card-bg p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-2xs space-y-6">
    <div class="border-b pb-4 border-slate-100 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-black text-slate-900">📊 Statistics of Services Served & Contact Inquiries</h3>
            <p class="text-xs text-slate-500">Visual Breakdown ng mga naipamahaging dokumento at natanggap na mensahe mula sa database.</p>
        </div>
    </div>

    <div class="space-y-4 text-xs font-extrabold text-slate-700">
        <div>
            <div class="flex justify-between mb-1">
                <span>Barangay Clearances Issued</span>
                <span>{{ $clearanceCount ?? 0 }} Requests ({{ $clearancePercent ?? 0 }}%)</span>
            </div>
            <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                <div class="bg-blue-700 h-full rounded-full transition-all duration-500" style="width: {{ $clearancePercent ?? 0 }}%"></div>
            </div>
        </div>

        <div>
            <div class="flex justify-between mb-1">
                <span>Certificates of Indigency</span>
                <span>{{ $indigencyCount ?? 0 }} Requests ({{ $indigencyPercent ?? 0 }}%)</span>
            </div>
            <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                <div class="bg-emerald-600 h-full rounded-full transition-all duration-500" style="width: {{ $indigencyPercent ?? 0 }}%"></div>
            </div>
        </div>

        <div>
            <div class="flex justify-between mb-1">
                <span>Homepage Contact Messages & Inquiries</span>
                <span>{{ $inquiryCount ?? 0 }} Messages ({{ $inquiryPercent ?? 0 }}%)</span>
            </div>
            <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                <div class="bg-amber-500 h-full rounded-full transition-all duration-500" style="width: {{ $inquiryPercent ?? 0 }}%"></div>
            </div>
        </div>

        <div>
            <div class="flex justify-between mb-1">
                <span>Business Permit Clearances</span>
                <span>{{ $permitCount ?? 0 }} Requests ({{ $permitPercent ?? 0 }}%)</span>
            </div>
            <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                <div class="bg-purple-600 h-full rounded-full transition-all duration-500" style="width: {{ $permitPercent ?? 0 }}%"></div>
            </div>
        </div>
    </div>
</div>