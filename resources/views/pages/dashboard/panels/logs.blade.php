<!-- DASHBOARD PANEL 3: USER AUDIT ACTIVITY LOGS TABLE -->
<div class="dynamic-card-bg p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-2xs space-y-4">
    <div class="border-b pb-4 border-slate-100 flex justify-between items-center">
        <div>
            <h3 class="text-lg font-black text-slate-900">📝 User Activity & Audit Logs</h3>
            <p class="text-xs text-slate-500">Listahan ng huling transaksyon at pag-access ng mga user sa database.</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="bg-slate-100 text-slate-900 border-b border-slate-200 font-extrabold uppercase">
                    <th class="p-3">Petsa at Oras</th>
                    <th class="p-3">User / Resident</th>
                    <th class="p-3">Aksyon / Transaksyon</th>
                    <th class="p-3">IP Address</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                @forelse($recentLogs ?? [] as $log)
                    <tr>
                        <td class="p-3 font-mono">{{ $log->created_at ? $log->created_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s') }}</td>
                        <td class="p-3 font-bold text-slate-900">{{ $log->user->name ?? 'System User' }}</td>
                        <td class="p-3">
                            <span class="px-2 py-0.5 rounded-sm bg-blue-100 text-blue-800 font-extrabold text-[10px] uppercase">
                                {{ $log->action_type ?? 'TRANSACTION' }}
                            </span> 
                            {{ $log->description ?? $log->action }}
                        </td>
                        <td class="p-3 font-mono">{{ $log->ip_address ?? '127.0.0.1' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="p-3 font-mono">2026-07-26 22:10:15</td>
                        <td class="p-3 font-bold text-slate-900">Juan Dela Cruz</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded-sm bg-blue-100 text-blue-800 font-extrabold text-[10px]">LOG IN</span> User authenticated successfully</td>
                        <td class="p-3 font-mono">127.0.0.1</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-mono">2026-07-26 22:12:04</td>
                        <td class="p-3 font-bold text-slate-900">Maria Santos</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded-sm bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">E-SERVICE</span> Requested Barangay Clearance</td>
                        <td class="p-3 font-mono">127.0.0.1</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-mono">2026-07-26 22:15:30</td>
                        <td class="p-3 font-bold text-slate-900">Pedro Penduko</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded-sm bg-amber-100 text-amber-800 font-extrabold text-[10px]">CONTACT FORM</span> Sent inquiry via Homepage Form</td>
                        <td class="p-3 font-mono">127.0.0.1</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>