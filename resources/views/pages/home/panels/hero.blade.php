<!-- PANEL 1: HERO -->
<section class="border-b border-line" aria-labelledby="hero-title">
    <div class="lb-wrap grid grid-cols-1 gap-12 py-14 sm:py-20 lg:grid-cols-12 lg:gap-16 lg:py-24">

        <div class="lg:col-span-7 flex flex-col justify-center">
            <h1 id="hero-title"
                class="lb-display lb-enter text-[2.6rem] sm:text-6xl lg:text-[4.25rem] text-ink"
                x-text="lang === 'en'
                    ? 'Barangay papers, without the long line.'
                    : 'Papeles sa barangay, hindi na kailangang pumila.'">
                Barangay papers, without the long line.
            </h1>

            <p class="lb-lede lb-enter lb-enter-2 mt-6"
               x-text="lang === 'en'
                   ? 'Request clearances and certificates online, track them, and pick them up at the Barangay Hall when they are ready. Announcements and advisories for residents are posted here too.'
                   : 'Mag-request ng clearance at sertipiko online, subaybayan ang status, at kunin sa Barangay Hall kapag handa na. Nandito rin ang mga anunsyo at abiso para sa mga residente.'">
                Request clearances and certificates online, track them, and pick them up at the Barangay Hall when they are ready. Announcements and advisories for residents are posted here too.
            </p>

            <div class="lb-enter lb-enter-3 mt-9 flex flex-col gap-3 sm:flex-row sm:items-center">
                @guest
                    <a href="{{ route('register') }}" class="lb-btn lb-btn-primary h-12 px-6 text-base">
                        <span x-text="lang === 'en' ? 'Register as a resident' : 'Mag-register bilang residente'">Register as a resident</span>
                        <x-lbsp.icon name="arrow-right" class="size-4" data-arrow />
                    </a>
                    <a href="#services" class="lb-btn lb-btn-quiet h-12 px-6 text-base"
                       x-text="lang === 'en' ? 'See available services' : 'Tingnan ang mga serbisyo'">See available services</a>
                @else
                    <a href="{{ route('dashboard') }}" class="lb-btn lb-btn-primary h-12 px-6 text-base">
                        <span x-text="lang === 'en' ? 'Open my dashboard' : 'Buksan ang aking dashboard'">Open my dashboard</span>
                        <x-lbsp.icon name="arrow-right" class="size-4" data-arrow />
                    </a>
                @endguest
            </div>
        </div>

        {{-- How it works: a real sequence, so the numbers carry meaning --}}
        <aside class="lg:col-span-5 lb-enter lb-enter-3" aria-labelledby="how-title">
            <div class="rounded-xl border border-line bg-surface p-6 sm:p-8 shadow-[0_1px_0_rgba(14,26,51,0.04),0_12px_32px_-16px_rgba(14,26,51,0.18)]">
                <div class="flex items-center gap-3 border-b border-line pb-5">
                    <img src="{{ asset('images/barangay-logo.webp') }}" alt="Official seal of Barangay LBSP" class="size-12 object-contain">
                    <div>
                        <h2 id="how-title" class="font-display text-xl font-medium text-ink"
                            x-text="lang === 'en' ? 'How a request works' : 'Paano mag-request'">How a request works</h2>
                        <p class="text-sm text-muted" x-text="lang === 'en' ? 'Three steps, one visit to the Hall' : 'Tatlong hakbang, isang punta sa Hall'">Three steps, one visit to the Hall</p>
                    </div>
                </div>

                <ol class="mt-2">
                    @foreach ([
                        ['en' => ['Register once', 'Create a resident account with your name and purok. The barangay verifies it.'],
                         'tl' => ['Mag-register nang isang beses', 'Gumawa ng resident account gamit ang pangalan at purok. Iveverify ito ng barangay.']],
                        ['en' => ['Request online', 'Choose the document and its purpose. You can follow its status from your dashboard.'],
                         'tl' => ['Mag-request online', 'Piliin ang dokumento at layunin. Masusubaybayan mo ang status sa iyong dashboard.']],
                        ['en' => ['Claim at the Hall', 'Bring one valid ID when your request is marked ready for pickup.'],
                         'tl' => ['Kunin sa Hall', 'Magdala ng isang valid ID kapag handa na ang iyong request.']],
                    ] as $i => $step)
                        <li class="flex gap-4 py-4 {{ $i ? 'border-t border-line' : '' }}">
                            <span class="font-display text-2xl leading-none text-brand tabular w-6 shrink-0 pt-0.5">{{ $i + 1 }}</span>
                            <div>
                                <p class="font-semibold text-ink" x-text="lang === 'en' ? @js($step['en'][0]) : @js($step['tl'][0])">{{ $step['en'][0] }}</p>
                                <p class="mt-1 text-[0.9375rem] leading-relaxed text-ink-2" x-text="lang === 'en' ? @js($step['en'][1]) : @js($step['tl'][1])">{{ $step['en'][1] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </aside>

    </div>
</section>
