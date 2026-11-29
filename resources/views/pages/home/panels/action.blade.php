<!-- PANEL: QUICK ACTIONS & MODULES (1 vs 1 Split Container) -->
<div class="space-y-6">
    <!-- Header Section -->
    <div class="border-b pb-3 border-slate-200 flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-black text-slate-900 flex items-center gap-2">
                <span>⚡</span>
                <span x-text="lang === 'en' ? 'Quick Actions & Portal Modules' : 'Mabilis na Aksyon at Mga Modyul'">
                    Quick Actions & Portal Modules
                </span>
            </h2>
            <p class="text-xs text-slate-500 mt-1 font-medium"
               x-text="lang === 'en'
                   ? 'Direct access to official barangay e-services, structure information, and portal modules.'
                   : 'Mabilis na access sa mga pangunahing digital na serbisyo at pampublikong modyul.'">
                Direct access to official barangay e-services, structure information, and portal modules.
            </p>
        </div>
    </div>

    <!-- Main 2-Column Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

        <!-- LEFT COLUMN: Barangay Structure Info Card (3 Paragraphs + Redirect Button) -->
        <div class="lg:col-span-6 bg-linear-to-br from-blue-900 via-blue-800 to-indigo-900 text-white p-6 sm:p-8 rounded-3xl shadow-xs flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <span class="inline-block bg-blue-700/60 border border-blue-400/30 text-blue-100 text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider"
                      x-text="lang === 'en' ? '🏛️ Governance Overview' : '🏛️ Estruktura ng Pamamahala'">
                    🏛️ Governance Overview
                </span>

                <h3 class="text-xl sm:text-2xl font-black leading-snug"
                    x-text="lang === 'en' ? 'Barangay LBSP Official Structure & Mandates' : 'Opisyal na Estruktura at Layunin ng Barangay LBSP'">
                    Barangay LBSP Official Structure & Mandates
                </h3>

                <!-- 3 Paragraphs about Barangay Structure -->
                <div class="space-y-3 text-xs text-blue-100/90 font-medium leading-relaxed pt-1">
                    <p x-text="lang === 'en'
                        ? 'The Pamahalaang Barangay ng LBSP operates directly under the legal directives of the Department of the Interior and Local Government (DILG) and Republic Act 7160 (Local Government Code of 1991).'
                        : 'Ang Pamahalaang Barangay ng LBSP ay gumagana alinsunod sa mga legal na atas ng Department of the Interior and Local Government (DILG) at Republic Act 7160.'">
                        The Pamahalaang Barangay ng LBSP operates directly under the legal directives of the Department of the Interior and Local Government (DILG) and Republic Act 7160 (Local Government Code of 1991).
                    </p>

                    <p x-text="lang === 'en'
                        ? 'Led by the Sangguniang Barangay alongside the Sangguniang Kabataan (SK), the local council enforces public safety, community health, peace and order, disaster response, and youth empowerment initiatives across all puroks.'
                        : 'Pinamumunuan ng Sangguniang Barangay kasama ang Sangguniang Kabataan (SK), ang lokal na konseho ay nagpapatupad ng pampublikong kaligtasan, kalusugan, kapayapaan, at saklolo sa sakuna.'">
                        Led by the Sangguniang Barangay alongside the Sangguniang Kabataan (SK), the local council enforces public safety, community health, peace and order, disaster response, and youth empowerment initiatives across all puroks.
                    </p>

                    <p x-text="lang === 'en'
                        ? 'Our e-governance initiative promotes full transparency, anti-red tape compliance (ARTA), and efficient citizen management to ensure every resident receives accessible and honest public service.'
                        : 'Ang aming e-governance ay nagsusulong ng buong transparency, pagsunod sa ARTA, at mabilis na pamamahala upang matiyak ang tapat na pampublikong serbisyo para sa lahat.'">
                        Our e-governance initiative promotes full transparency, anti-red tape compliance (ARTA), and efficient citizen management to ensure every resident receives accessible and honest public service.
                    </p>
                </div>
            </div>

            <!-- Direct Button to Governance Page -->
            <div class="pt-2 border-t border-blue-700/60">
                <a href="{{ route('governance') }}"
                   class="w-full py-3 px-5 bg-white hover:bg-blue-50 text-blue-900 font-extrabold text-xs rounded-2xl shadow-md transition-all duration-200 flex items-center justify-between group cursor-pointer">
                    <span x-text="lang === 'en' ? 'View Full Barangay & SK Structure' : 'Tingnan ang Buong Estruktura ng Barangay'">
                        View Full Barangay & SK Structure
                    </span>
                    <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>
        </div>

        <!-- RIGHT COLUMN: Infinite Seamless Vertical Loop Carousel -->
        <div class="lg:col-span-6 bg-slate-50 p-6 rounded-3xl border border-slate-200 shadow-2xs flex flex-col justify-between"
             x-data="{
                 offset: 0,
                 isHovered: false,
                 itemHeight: 100, // exact height per item + margin
                 totalOriginal: 6,
                 timer: null,
                 step() {
                     if (!this.isHovered) {
                         this.offset += 1;
                         // Height of original 6 items combined
                         const maxOffset = this.totalOriginal * this.itemHeight;
                         if (this.offset >= maxOffset) {
                             this.offset = 0; // Seamless reset back without sudden jump
                         }
                     }
                 },
                 startLoop() {
                     // Continuous smooth vertical crawl (every 30ms)
                     this.timer = setInterval(() => this.step(), 30);
                 },
                 scrollUp() {
                     this.offset = Math.max(0, this.offset - this.itemHeight * 2);
                 },
                 scrollDown() {
                     const maxOffset = this.totalOriginal * this.itemHeight;
                     this.offset = (this.offset + this.itemHeight * 2) % maxOffset;
                 }
             }"
             x-init="startLoop()"
             @mouseenter="isHovered = true"
             @mouseleave="isHovered = false">

            <!-- Carousel Header Bar -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-200 mb-4">
                <span class="text-xs font-extrabold text-slate-700 flex items-center gap-1.5">
                    <span>📌</span>
                    <span x-text="lang === 'en' ? 'E-Services Modules' : 'Mga Modyul ng E-Serbisyo'">E-Services Modules</span>
                    <span x-show="isHovered" class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200 transition">
                        ⏸ Paused
                    </span>
                </span>

                <!-- Manual Navigation Arrows -->
                <div class="flex items-center gap-1.5">
                    <button @click="scrollUp()" type="button" title="Scroll Up" class="w-7 h-7 bg-white hover:bg-slate-200 border border-slate-300 rounded-lg text-slate-700 text-xs font-black flex items-center justify-center transition cursor-pointer">
                        ▲
                    </button>
                    <button @click="scrollDown()" type="button" title="Scroll Down" class="w-7 h-7 bg-white hover:bg-slate-200 border border-slate-300 rounded-lg text-slate-700 text-xs font-black flex items-center justify-center transition cursor-pointer">
                        ▼
                    </button>
                </div>
            </div>

            <!-- Viewport Container (Height: 310px) -->
            <div class="relative overflow-hidden h-[310px] rounded-2xl">
                <!-- Moving track that transforms vertically -->
                <div class="space-y-3 transition-transform duration-75 ease-linear"
                     :style="'transform: translateY(-' + offset + 'px);'">

                    <!-- ================= SET 1 (ORIGINAL) ================= -->
                    <!-- Item 1: Barangay Clearance -->
                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-blue-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-blue-100/70 text-blue-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                📜
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-blue-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'Barangay Clearance Request' : 'Paghiling ng Barangay Clearance'">
                                    Barangay Clearance Request
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'Apply online for official employment and legal identification clearance.' : 'Mag-apply online para sa opisyal na clearance sa trabaho at paninirahan.'">
                                    Apply online for official employment and legal identification clearance.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-blue-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                    <!-- Item 2: Certificate of Indigency -->
                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-emerald-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-emerald-100/70 text-emerald-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                🩺
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-emerald-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'Certificate of Indigency' : 'Sertipiko ng Kakapusan (Indigency)'">
                                    Certificate of Indigency
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'Request official financial and medical assistance certificates.' : 'Kumuha ng sertipiko para sa tulong pinansyal at medikal.'">
                                    Request official financial and medical assistance certificates.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-emerald-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                    <!-- Item 3: Business Permit Clearance -->
                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-indigo-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-indigo-100/70 text-indigo-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                💼
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-indigo-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'Business Permit Clearance' : 'Permiso sa Negosyo'">
                                    Business Permit Clearance
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'Secure barangay endorsement and clearances for local business compliance.' : 'Mabilis na clearance para sa pagtatayo at operasyon ng negosyo.'">
                                    Secure barangay endorsement and clearances for local business compliance.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-indigo-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                    <!-- Item 4: First Time Jobseeker -->
                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-sky-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-sky-100/70 text-sky-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                🎓
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-sky-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'First Time Jobseeker Cert.' : 'Bagong Naghahanap ng Trabaho'">
                                    First Time Jobseeker Cert.
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'Avail free government document fee waivers under Republic Act 11261.' : 'Libreng sertipikasyon alinsunod sa First Time Jobseekers Assistance Act.'">
                                    Avail free government document fee waivers under Republic Act 11261.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-sky-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                    <!-- Item 5: Facility & Court Reservation -->
                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-amber-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-amber-100/70 text-amber-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                🏀
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-amber-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'Facility & Court Reservation' : 'Pareserba ng Pasilidad at Court'">
                                    Facility & Court Reservation
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'Reserve basketball courts, multi-purpose halls, and community equipment.' : 'Magpareserba ng covered court at barangay hall.'">
                                    Reserve basketball courts, multi-purpose halls, and community equipment.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-amber-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                    <!-- Item 6: Events & Assembly Calendar -->
                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-purple-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-purple-100/70 text-purple-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                📅
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-purple-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'Events & Assembly Calendar' : 'Kalendaryo ng mga Kaganapan'">
                                    Events & Assembly Calendar
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'View schedules for barangay assemblies, medical missions, and cleanups.' : 'Suriin ang mga takdang petsa ng asembleya at gawain.'">
                                    View schedules for barangay assemblies, medical missions, and cleanups.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-purple-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                    <!-- ================= SET 2 (DUPLICATED FOR SEAMLESS INFINITE LOOP) ================= -->
                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-blue-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-blue-100/70 text-blue-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                📜
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-blue-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'Barangay Clearance Request' : 'Paghiling ng Barangay Clearance'">
                                    Barangay Clearance Request
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'Apply online for official employment and legal identification clearance.' : 'Mag-apply online para sa opisyal na clearance sa trabaho at paninirahan.'">
                                    Apply online for official employment and legal identification clearance.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-blue-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-emerald-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-emerald-100/70 text-emerald-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                🩺
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-emerald-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'Certificate of Indigency' : 'Sertipiko ng Kakapusan (Indigency)'">
                                    Certificate of Indigency
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'Request official financial and medical assistance certificates.' : 'Kumuha ng sertipiko para sa tulong pinansyal at medikal.'">
                                    Request official financial and medical assistance certificates.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-emerald-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                    <a href="{{ route('login') }}" class="block p-3.5 bg-white rounded-2xl border border-slate-200 shadow-2xs hover:border-indigo-400 hover:shadow-md transition-all duration-200 group h-[88px]">
                        <div class="flex items-center gap-3.5 h-full">
                            <div class="w-11 h-11 rounded-xl bg-indigo-100/70 text-indigo-700 flex items-center justify-center text-lg shrink-0 group-hover:scale-110 transition-transform">
                                💼
                            </div>
                            <div class="flex-1 overflow-hidden">
                                <h4 class="font-extrabold text-xs sm:text-sm text-slate-900 group-hover:text-indigo-700 transition-colors truncate"
                                    x-text="lang === 'en' ? 'Business Permit Clearance' : 'Permiso sa Negosyo'">
                                    Business Permit Clearance
                                </h4>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5 leading-tight line-clamp-2"
                                   x-text="lang === 'en' ? 'Secure barangay endorsement and clearances for local business compliance.' : 'Mabilis na clearance para sa pagtatayo at operasyon ng negosyo.'">
                                    Secure barangay endorsement and clearances for local business compliance.
                                </p>
                            </div>
                            <span class="text-slate-300 group-hover:text-indigo-700 group-hover:translate-x-1 transition-all">→</span>
                        </div>
                    </a>

                </div>
            </div>

        </div>

    </div>
</div>
