@php
    $services = [
        ['icon' => 'file', 'en' => ['Barangay Clearance', 'For employment, IDs, and other legal requirements.'],
            'tl' => ['Barangay Clearance', 'Para sa trabaho, ID, at iba pang legal na requirement.']],
        ['icon' => 'heart', 'en' => ['Certificate of Indigency', 'Supporting document for financial or medical assistance.'],
            'tl' => ['Sertipiko ng Indigency', 'Kailangan para sa tulong pinansyal o medikal.']],
        ['icon' => 'briefcase', 'en' => ['Business Permit Clearance', 'Barangay endorsement for opening or renewing a business.'],
            'tl' => ['Clearance sa Negosyo', 'Endorsement ng barangay para magbukas o mag-renew ng negosyo.']],
        ['icon' => 'cap', 'en' => ['First Time Jobseeker', 'Free certification under Republic Act 11261.'],
            'tl' => ['First Time Jobseeker', 'Libreng sertipikasyon alinsunod sa RA 11261.']],
        ['icon' => 'building', 'en' => ['Court & Hall Reservation', 'Book the covered court, multi-purpose hall, or equipment.'],
            'tl' => ['Pareserba ng Court at Hall', 'Magpareserba ng covered court, multi-purpose hall, o kagamitan.']],
        ['icon' => 'calendar', 'en' => ['Events & Assemblies', 'Schedules for assemblies, medical missions, and clean-up drives.'],
            'tl' => ['Mga Kaganapan at Asembleya', 'Iskedyul ng asembleya, medical mission, at clean-up drive.']],
    ];
@endphp

<!-- PANEL 2: SERVICES + GOVERNANCE -->
<section id="services" class="scroll-mt-24 border-b border-line" aria-labelledby="services-title">
    <div class="lb-wrap grid grid-cols-1 gap-14 py-16 sm:py-24 lg:grid-cols-12 lg:gap-16">

        {{-- Services index --}}
        <div class="lg:col-span-7">
            <h2 id="services-title" class="lb-h2" x-text="lang === 'en' ? 'Services you can request online' : 'Mga serbisyong pwedeng i-request online'">
                Services you can request online
            </h2>
            <p class="mt-3 text-ink-2" x-text="lang === 'en' ? 'Log in to start a request. You can follow every request from your dashboard.' : 'Mag-log in para magsimula ng request. Masusubaybayan mo ang bawat request sa iyong dashboard.'">
                Log in to start a request. You can follow every request from your dashboard.
            </p>

            <ul class="mt-8 border-t border-line">
                @foreach ($services as $s)
                    <li class="border-b border-line">
                        <a href="{{ route('login') }}" class="lb-row group -mx-3 flex items-center gap-4 rounded-md px-3 py-4 sm:gap-5">
                            <span class="flex size-10 shrink-0 items-center justify-center rounded-md bg-brand-soft text-brand">
                                <x-lbsp.icon :name="$s['icon']" class="size-5" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold text-ink" x-text="lang === 'en' ? @js($s['en'][0]) : @js($s['tl'][0])">{{ $s['en'][0] }}</span>
                                <span class="mt-0.5 block text-[0.9375rem] text-ink-2" x-text="lang === 'en' ? @js($s['en'][1]) : @js($s['tl'][1])">{{ $s['en'][1] }}</span>
                            </span>
                            <x-lbsp.icon name="arrow-right" class="lb-row-arrow size-5 text-line-strong" />
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Governance: typeset as a notice, not a gradient card --}}
        <aside class="lg:col-span-5" aria-labelledby="gov-title">
            <div class="h-full border-l-0 lg:border-l lg:border-line lg:pl-12">
                <h2 id="gov-title" class="lb-h2" x-text="lang === 'en' ? 'Who runs the barangay' : 'Sino ang namamahala sa barangay'">
                    Who runs the barangay
                </h2>

                <div class="mt-5 space-y-4 text-[0.9875rem] leading-relaxed text-ink-2 max-w-[62ch]">
                    <p x-text="lang === 'en'
                        ? 'The Pamahalaang Barangay ng LBSP works under the Department of the Interior and Local Government (DILG) and the Local Government Code of 1991 (RA 7160).'
                        : 'Ang Pamahalaang Barangay ng LBSP ay gumagana sa ilalim ng DILG at ng Local Government Code of 1991 (RA 7160).'">
                        The Pamahalaang Barangay ng LBSP works under the Department of the Interior and Local Government (DILG) and the Local Government Code of 1991 (RA 7160).
                    </p>
                    <p x-text="lang === 'en'
                        ? 'The Sangguniang Barangay and the Sangguniang Kabataan handle public safety, health, peace and order, disaster response, and youth programs across all puroks.'
                        : 'Ang Sangguniang Barangay at Sangguniang Kabataan ang humahawak sa kaligtasan, kalusugan, kapayapaan, pagtugon sa sakuna, at mga programa para sa kabataan sa lahat ng purok.'">
                        The Sangguniang Barangay and the Sangguniang Kabataan handle public safety, health, peace and order, disaster response, and youth programs across all puroks.
                    </p>
                    <p x-text="lang === 'en'
                        ? 'This portal follows the Anti-Red Tape Act (ARTA) and Freedom of Information guidelines.'
                        : 'Sumusunod ang portal na ito sa Anti-Red Tape Act (ARTA) at sa mga alituntunin ng Freedom of Information.'">
                        This portal follows the Anti-Red Tape Act (ARTA) and Freedom of Information guidelines.
                    </p>
                </div>

                <ul class="mt-7 flex flex-wrap items-center gap-5" aria-label="Partner agencies">
                    <li><img src="{{ asset('images/dilg-logo.svg') }}" alt="DILG" class="h-11 w-auto"></li>
                    <li><img src="{{ asset('images/sk-logo.svg') }}" alt="Sangguniang Kabataan" class="h-11 w-auto"></li>
                    <li><img src="{{ asset('images/arta-logo.svg') }}" alt="Anti-Red Tape Authority" class="h-11 w-auto"></li>
                    <li><img src="{{ asset('images/foi.png') }}" alt="Freedom of Information" class="h-11 w-auto"></li>
                </ul>

                <a href="{{ route('governance') }}" class="lb-btn lb-btn-quiet mt-8">
                    <span x-text="lang === 'en' ? 'See the barangay and SK officials' : 'Tingnan ang mga opisyal ng barangay at SK'">See the barangay and SK officials</span>
                    <x-lbsp.icon name="arrow-right" class="size-4" data-arrow />
                </a>
            </div>
        </aside>

    </div>
</section>
