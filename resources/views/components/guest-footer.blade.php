<footer class="bg-slate-900 text-white pt-12 pb-20 border-t-4 border-blue-700 text-xs font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Standard 4-Column Government Footer Sitemap -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            
            <!-- Column 1: Official Coat of Arms of the Philippine Republic -->
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-14 h-14 bg-white/10 p-1 rounded-xl flex items-center justify-center border border-white/20">
                        <img src="{{ asset('images/philippine-republic-logo.webp') }}" alt="Seal of the Philippine Republic" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h4 class="font-black text-xs text-white tracking-wide uppercase">REPUBLIKA NG PILIPINAS</h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Barangay LBSP • CamSur</p>
                    </div>
                </div>
                <p class="text-[11px] text-slate-300 leading-relaxed pt-1">
                    Ang opisyal na digital e-governance portal ng Barangay LBSP alinsunod sa probisyon ng Local Government Code (RA 7160) at panuntunan ng DILG.
                </p>
            </div>

            <!-- Column 2: Republic of the Philippines Standard Links -->
            <div class="space-y-3">
                <h4 class="font-black text-xs uppercase tracking-wider text-slate-200 border-b border-slate-800 pb-2">
                    Republic of the Philippines
                </h4>
                <ul class="space-y-2 text-slate-400 font-medium text-[11px]">
                    <li><a href="https://www.gov.ph" target="_blank" class="hover:text-white transition">▪ Official Gazette (GOV.PH)</a></li>
                    <li><a href="https://dilg.gov.ph" target="_blank" class="hover:text-white transition">▪ Department of the Interior (DILG)</a></li>
                    <li><a href="https://arta.gov.ph" target="_blank" class="hover:text-white transition">▪ Anti-Red Tape Authority (ARTA)</a></li>
                    <li><a href="https://www.foi.gov.ph" target="_blank" class="hover:text-white transition">▪ Freedom of Information Portal</a></li>
                </ul>
            </div>

            <!-- Column 3: Local Governance & Transparency Links -->
            <div class="space-y-3">
                <h4 class="font-black text-xs uppercase tracking-wider text-slate-200 border-b border-slate-800 pb-2">
                    Pamamahala at Transparensya
                </h4>
                <ul class="space-y-2 text-slate-400 font-medium text-[11px]">
                    <li><a href="{{ route('governance') }}" class="hover:text-white transition">▪ Estruktura: DILG, Barangay, SK</a></li>
                    <li><a href="{{ route('citizens-charter') }}" class="hover:text-white transition">▪ Citizen's Charter & FOI Portal</a></li>
                    <li><a href="{{ route('citizens-charter') }}" class="hover:text-white transition">▪ ARTA Ease of Doing Business Compliance</a></li>
                    <li><a href="{{ route('citizens-charter') }}" class="hover:text-white transition">▪ Full Disclosure & Transparency Seal</a></li>
                </ul>
            </div>

            <!-- Column 4: Official Operating Hours & Location -->
            <div class="space-y-3">
                <h4 class="font-black text-xs uppercase tracking-wider text-slate-200 border-b border-slate-800 pb-2">
                    Tanggapan ng Pamahalaan
                </h4>
                <ul class="space-y-2 text-slate-300 font-medium text-[11px]">
                    <li>📍 Barangay Hall Complex, Zone 1, CamSur</li>
                    <li>✉️ Email: official@barangaylbsp.gov.ph</li>
                    <li>⏰ Lunes - Biyernes (8:00 AM - 5:00 PM)</li>
                    <li class="pt-1 text-slate-400 text-[10px]"><i>*Tumatanggap ng e-requests 24/7 sa portal.</i></li>
                </ul>
            </div>

        </div>

        <!-- Bottom Copyright & Legal Links Bar -->
        <div class="pt-8 border-t border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-4 text-slate-400 text-[11px] font-bold">
            <p>&copy; 2026 Barangay LBSP. All Rights Reserved. Built under Philippine Government Web Standards.</p>

            <!-- Separate Legal Page Links -->
            <div class="flex items-center gap-4 text-slate-300">
                <a href="{{ route('terms') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white hover:underline transition">
                    Terms & Conditions ↗
                </a>
                <span>•</span>
                <a href="{{ route('privacy') }}" target="_blank" rel="noopener noreferrer" class="hover:text-white hover:underline transition">
                    Privacy Policy ↗
                </a>
            </div>
        </div>

    </div>
</footer>