<footer id="sitemap" class="dynamic-card-bg border-t mt-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 pb-12 border-b border-gray-200/50">

            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="text-2xl">🏛️</span>
                    <span class="text-base font-black dynamic-primary-text tracking-tight">PAMAHALAANG BARANGAY LBSP</span>
                </div>
                <p class="text-xs text-gray-500 leading-relaxed max-w-sm">
                    Ang opisyal na digital portal ng Barangay LBSP na naglalayong magbigay ng mabilis, maaasahan, at makabagong serbisyo para sa bawat mamamayan.
                </p>
            </div>

            <div class="space-y-3">
                <h4 class="text-xs font-extrabold uppercase tracking-wider dynamic-primary-text">Citizen Services</h4>
                <ul class="space-y-2 text-xs text-gray-600 font-medium">
                    <li><a href="#" class="hover:underline">Clearance Request</a></li>
                    <li><a href="#" class="hover:underline">Certificate of Indigency</a></li>
                    <li><a href="#" class="hover:underline">Business Permit Clearance</a></li>
                </ul>
            </div>

            <div class="space-y-3">
                <h4 class="text-xs font-extrabold uppercase tracking-wider dynamic-primary-text">Governance</h4>
                <ul class="space-y-2 text-xs text-gray-600 font-medium">
                    <li><a href="#" class="hover:underline">Barangay Officials</a></li>
                    <li><a href="#" class="hover:underline">Financial Transparency</a></li>
                    @auth
                        @if(in_array(auth()->user()->role, ['admin', 'chairman', 'secretary']))
                            <li><a href="{{ route('admin.design-system.index') }}" class="hover:underline font-bold dynamic-secondary-text">Theme System Engine</a></li>
                        @endif
                    @endauth
                </ul>
            </div>

            <div class="space-y-3">
                <h4 class="text-xs font-extrabold uppercase tracking-wider dynamic-primary-text">Emergency Hotlines</h4>
                <ul class="space-y-2 text-xs text-gray-600 font-medium">
                    <li>Tanod Response: <span class="font-bold text-gray-800">8123-4567</span></li>
                    <li>MDRRMO Rescue: <span class="font-bold text-gray-800">911</span></li>
                </ul>
            </div>

        </div>

        <div class="pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-500 font-medium">
            <p>&copy; 2026 Pamahalaang Barangay LBSP. All rights reserved.</p>
        </div>

    </div>
</footer>
