<footer class="bg-slate-900 text-white pt-12 pb-20 border-t-4 border-blue-700 text-xs font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 bg-white/10 p-1 rounded-xl flex items-center justify-center border border-white/20">
                        <img src="{{ asset('images/philippine-republic-logo.webp') }}" alt="Seal of the Philippine Republic" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h4 class="font-black text-xs text-white tracking-wide uppercase">REPUBLIC OF THE PHILIPPINES</h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Barangay LBSP • CamSur</p>
                    </div>
                </div>
                <p class="text-[11px] text-slate-300 leading-relaxed pt-1">
                    The official digital e-governance portal of Barangay LBSP in compliance with Republic Act 7160 and DILG directives.
                </p>
            </div>

            <div class="space-y-3">
                <h4 class="font-black text-xs uppercase tracking-wider text-slate-200 border-b border-slate-800 pb-2">
                    Republic of the Philippines
                </h4>
                <ul class="space-y-2 text-slate-400 font-medium text-[11px]">
                    <li><a href="https://www.gov.ph" target="_blank" class="hover:text-white transition">▪ Official Gazette (GOV.PH)</a></li>
                    <li><a href="https://www.officialgazette.gov.ph/nationwide-holidays/2026/" target="_blank" class="hover:text-white transition">▪ GOV.PH National Holidays 2026 ↗</a></li>
                    <li><a href="https://dilg.gov.ph" target="_blank" class="hover:text-white transition">▪ Dept. of the Interior and Local Gov. (DILG)</a></li>
                    <li><a href="https://arta.gov.ph" target="_blank" class="hover:text-white transition">▪ Anti-Red Tape Authority (ARTA)</a></li>
                    <li><a href="https://www.foi.gov.ph" target="_blank" class="hover:text-white transition">▪ Freedom of Information Portal</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <h4 class="font-black text-xs uppercase tracking-wider text-slate-200 border-b border-slate-800 pb-2">
                    Governance & Transparency
                </h4>
                <ul class="space-y-2 text-slate-400 font-medium text-[11px]">
                    <li><a href="{{ route('governance') }}" class="hover:text-white transition">▪ Governance Structure (DILG, Barangay, SK)</a></li>
                    <li><a href="{{ route('citizens-charter') }}" class="hover:text-white transition">▪ Citizen's Charter & FOI Guidelines</a></li>
                    <li><a href="{{ route('holidays.index') }}" class="hover:text-white transition text-blue-300 font-semibold">▪ Philippine Holidays 2026 Schedule</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition font-bold text-blue-400">▪ Contact Us & Help Desk ↗</a></li>
                </ul>
            </div>

        </div>

        <div class="pt-8 border-t border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-4 text-slate-400 text-[11px] font-bold"
             x-data="{ showScrollTop: false }"
             @scroll.window="showScrollTop = (window.pageYOffset > 150 || document.documentElement.scrollTop > 150)">

            <p>&copy; 2026 Barangay LBSP. All Rights Reserved. Built under Philippine Government Web Standards.</p>

            <div class="flex items-center gap-4 text-slate-300">
                <a href="{{ route('terms') }}" target="_blank" class="hover:text-white hover:underline transition">Terms & Conditions ↗</a>
                <span>•</span>
                <a href="{{ route('privacy') }}" target="_blank" class="hover:text-white hover:underline transition">Privacy Policy ↗</a>
            </div>
        </div>

    </div>
</footer>
