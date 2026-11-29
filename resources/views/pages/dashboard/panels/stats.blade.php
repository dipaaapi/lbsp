<!-- DASHBOARD PANEL 1: METRICS STATS SUMMARY -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    
    <div class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-between">
        <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 block">Total Services Served</span>
            <span class="text-2xl font-black text-slate-900">{{ number_format($totalServicesServed ?? 0) }}</span>
            <span class="text-[10px] text-emerald-600 font-bold block mt-1">✓ Completed Issuances</span>
        </div>
        <div class="w-12 h-12 bg-blue-100 text-blue-900 rounded-xl flex items-center justify-center text-xl font-bold">📄</div>
    </div>

    <div class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-between">
        <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 block">Contact Desk Messages</span>
            <span class="text-2xl font-black text-slate-900">{{ number_format($totalMessagesReceived ?? 0) }}</span>
            <span class="text-[10px] text-blue-600 font-bold block mt-1">✉️ Homepage Inquiries</span>
        </div>
        <div class="w-12 h-12 bg-amber-100 text-amber-900 rounded-xl flex items-center justify-center text-xl font-bold">📬</div>
    </div>

    <div class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-between">
        <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 block">Active Residents</span>
            <span class="text-2xl font-black text-slate-900">{{ number_format($totalResidents ?? 0) }}</span>
            <span class="text-[10px] text-emerald-600 font-bold block mt-1">Registered Portal Users</span>
        </div>
        <div class="w-12 h-12 bg-emerald-100 text-emerald-900 rounded-xl flex items-center justify-center text-xl font-bold">👥</div>
    </div>

    <div class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-between">
        <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-slate-500 block">System Logs Recorded</span>
            <span class="text-2xl font-black text-slate-900">{{ number_format($totalLogs ?? 0) }}</span>
            <span class="text-[10px] text-purple-600 font-bold block mt-1">Audit Trail Actions</span>
        </div>
        <div class="w-12 h-12 bg-purple-100 text-purple-900 rounded-xl flex items-center justify-center text-xl font-bold">🛡️</div>
    </div>

</div>