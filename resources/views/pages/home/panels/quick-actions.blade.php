<!-- PANEL 3: 4 QUICK ACCESS MODULE CARDS -->
<div class="space-y-4">
    <div class="border-b pb-2 border-slate-200">
        <h2 class="text-xl font-black text-slate-900 flex items-center gap-2">
            ⚡ Mabilis na Aksyon at Mga Modyul
        </h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Button Card 1: Estruktura -->
        <a href="{{ route('governance') }}" class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition space-y-3 block group">
            <div class="w-10 h-10 bg-blue-100 text-blue-900 rounded-xl flex items-center justify-center text-xl font-bold group-hover:scale-105 transition-transform">
                🏛️
            </div>
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 group-hover:text-blue-700">Estruktura</h3>
                <p class="text-[11px] text-slate-500 font-medium mt-0.5">DILG, Barangay, at SK Info</p>
            </div>
        </a>

        <!-- Button Card 2: E-Clearance -->
        <a href="{{ route('login') }}" class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition space-y-3 block group">
            <div class="w-10 h-10 bg-emerald-100 text-emerald-900 rounded-xl flex items-center justify-center text-xl font-bold group-hover:scale-105 transition-transform">
                📄
            </div>
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 group-hover:text-blue-700">E-Clearance</h3>
                <p class="text-[11px] text-slate-500 font-medium mt-0.5">Online Clearance & Certificates</p>
            </div>
        </a>

        <!-- Button Card 3: Facility Reservation -->
        <a href="{{ route('login') }}" class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition space-y-3 block group">
            <div class="w-10 h-10 bg-amber-100 text-amber-900 rounded-xl flex items-center justify-center text-xl font-bold group-hover:scale-105 transition-transform">
                🏀
            </div>
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 group-hover:text-blue-700">Facility Reservation</h3>
                <p class="text-[11px] text-slate-500 font-medium mt-0.5">Court & Hall Rental Booking</p>
            </div>
        </a>

        <!-- Button Card 4: Events Calendar -->
        <a href="{{ route('login') }}" class="dynamic-card-bg p-6 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition space-y-3 block group">
            <div class="w-10 h-10 bg-purple-100 text-purple-900 rounded-xl flex items-center justify-center text-xl font-bold group-hover:scale-105 transition-transform">
                📅
            </div>
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 group-hover:text-blue-700">Events Calendar</h3>
                <p class="text-[11px] text-slate-500 font-medium mt-0.5">Barangay Activities & Schedule</p>
            </div>
        </a>

    </div>
</div>