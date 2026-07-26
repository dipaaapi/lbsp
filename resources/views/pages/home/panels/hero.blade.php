<!-- PANEL 1: HERO PANEL -->
<div class="dynamic-card-bg p-8 sm:p-12 rounded-3xl shadow-sm border border-slate-200">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        
        <!-- Left Column: Clean Statement & Main Action -->
        <div class="lg:col-span-7 space-y-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-blue-50 text-blue-900 font-extrabold text-[11px] border border-blue-200">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                <span>OPISYAL NA E-GOVERNANCE PORTAL</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 leading-tight">
                Mabilis, Transparent, at Serbisyong Tapat para sa Mamamayan
            </h1>

            <p class="text-sm sm:text-base text-slate-600 leading-relaxed font-medium">
                Maligayang pagdating sa digital portal ng Barangay LBSP. Ang platapormang ito ay naglalayong magbigay ng mabilis na access sa mga pampublikong dokumento, clearance, at mga anunsyo ng barangay.
            </p>

            <div class="pt-2">
                @guest
                    <a href="{{ route('register') }}" class="px-6 py-3.5 font-extrabold text-xs sm:text-sm dynamic-btn-primary shadow-md cursor-pointer inline-flex items-center gap-2">
                        <span>📝 Mag-register bilang Resident &rarr;</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="px-6 py-3.5 font-extrabold text-xs sm:text-sm dynamic-btn-primary shadow-md cursor-pointer inline-flex items-center gap-2">
                        <span>📊 Pumunta sa Resident Dashboard &rarr;</span>
                    </a>
                @endauth
            </div>
        </div>

        <!-- Right Column: Hero Graphic Canvas -->
        <div class="lg:col-span-5 flex justify-center">
            <div class="w-full max-w-md p-6 bg-slate-50 border border-slate-200/80 rounded-2xl flex flex-col items-center text-center space-y-4 shadow-xs">
                <div class="w-full h-48 bg-gradient-to-br from-blue-900 to-indigo-800 rounded-xl flex flex-col items-center justify-center text-white p-6 relative overflow-hidden shadow-inner">
                    <div class="absolute -right-6 -bottom-6 opacity-10 text-9xl font-black">🏛️</div>
                    <span class="text-5xl mb-2">🏛️</span>
                    <span class="font-black text-lg tracking-wider">BARANGAY LBSP</span>
                    <span class="text-[10px] font-bold text-blue-200 uppercase tracking-widest mt-1">Province of Camarines Sur</span>
                </div>

                <div class="space-y-1">
                    <h3 class="font-extrabold text-xs text-slate-800">Serbisyong Digital sa Inyong Kamay</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Ligtas, mabilis, at transparent na pampublikong transaksyon.</p>
                </div>
            </div>
        </div>

    </div>
</div>