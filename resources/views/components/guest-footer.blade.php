@php
    $national = [
        ['href' => 'https://www.gov.ph', 'label' => 'GOV.PH'],
        ['href' => 'https://www.officialgazette.gov.ph/nationwide-holidays/2026/', 'label' => 'National holidays 2026'],
        ['href' => 'https://dilg.gov.ph', 'label' => 'DILG'],
        ['href' => 'https://arta.gov.ph', 'label' => 'Anti-Red Tape Authority'],
        ['href' => 'https://www.foi.gov.ph', 'label' => 'Freedom of Information'],
    ];
    $local = [
        ['href' => route('governance'), 'label' => 'Governance structure'],
        ['href' => route('citizens-charter'), 'label' => "Citizen's Charter & FOI"],
        ['href' => route('holidays.index'), 'label' => 'Holiday schedule'],
        ['href' => route('contact'), 'label' => 'Contact & help desk'],
    ];
@endphp

<footer class="border-t border-line bg-paper-2 text-ink">
    <div class="lb-wrap py-14 sm:py-16">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-12">

            <div class="md:col-span-5">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/philippine-republic-logo.webp') }}" alt="Seal of the Republic of the Philippines" class="size-12 object-contain">
                    <img src="{{ asset('images/barangay-logo.webp') }}" alt="Seal of Barangay LBSP" class="size-12 object-contain">
                </div>
                <p class="mt-4 font-display text-xl text-ink">Barangay LBSP</p>
                <p class="text-sm text-muted">Camarines Sur, Republic of the Philippines</p>
                <p class="mt-4 max-w-[46ch] text-[0.9375rem] leading-relaxed text-ink-2">
                    Official portal of Barangay LBSP, run under Republic Act 7160 and DILG guidelines.
                </p>
            </div>

            <nav class="md:col-span-3" aria-labelledby="footer-national">
                <h2 id="footer-national" class="text-sm font-semibold text-ink">Republic of the Philippines</h2>
                <ul class="mt-3 space-y-2 text-[0.9375rem]">
                    @foreach ($national as $l)
                        <li>
                            <a href="{{ $l['href'] }}" target="_blank" rel="noopener" class="lb-link inline-flex items-center gap-1 text-ink-2 hover:text-ink">
                                {{ $l['label'] }} <x-lbsp.icon name="arrow-up-right" class="size-3.5 opacity-60" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <nav class="md:col-span-4" aria-labelledby="footer-local">
                <h2 id="footer-local" class="text-sm font-semibold text-ink">Transparency</h2>
                <ul class="mt-3 space-y-2 text-[0.9375rem]">
                    @foreach ($local as $l)
                        <li><a href="{{ $l['href'] }}" class="lb-link text-ink-2 hover:text-ink">{{ $l['label'] }}</a></li>
                    @endforeach
                </ul>
                <img src="{{ asset('images/transparency-seal.svg') }}" alt="Transparency Seal" class="mt-6 h-14 w-auto">
            </nav>
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-line pt-6 text-sm text-muted sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Barangay LBSP. All rights reserved.</p>
            <div class="flex items-center gap-5">
                <a href="{{ route('terms') }}" class="lb-link text-muted hover:text-ink">Terms and conditions</a>
                <a href="{{ route('privacy') }}" class="lb-link text-muted hover:text-ink">Privacy policy</a>
            </div>
        </div>
    </div>
</footer>
