<!-- PANEL 4: CONTACT & LOCATION -->
<section id="contact" class="scroll-mt-24" aria-labelledby="contact-title">
    <div class="lb-wrap grid grid-cols-1 gap-12 py-16 sm:py-24 lg:grid-cols-12 lg:gap-16">

        <div class="lg:col-span-5">
            <h2 id="contact-title" class="lb-h2" x-text="lang === 'en' ? 'Send the barangay a message' : 'Magpadala ng mensahe sa barangay'">
                Send the barangay a message
            </h2>
            <p class="mt-3 text-ink-2 max-w-[48ch]" x-text="lang === 'en' ? 'Questions, reservations, or reports. Messages go to the Barangay Hall help desk.' : 'Tanong, reserbasyon, o ulat. Mapupunta ito sa help desk ng Barangay Hall.'">
                Questions, reservations, or reports. Messages go to the Barangay Hall help desk.
            </p>

            <form method="POST" action="{{ route('contact.submit') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="sender_name" class="lb-label" x-text="lang === 'en' ? 'Your name' : 'Pangalan'">Your name</label>
                    <input id="sender_name" type="text" name="sender_name" required autocomplete="name"
                           :placeholder="lang === 'en' ? 'Juan Dela Cruz' : 'Juan Dela Cruz'" class="lb-field">
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="contact_info" class="lb-label" x-text="lang === 'en' ? 'Mobile number or email' : 'Mobile number o email'">Mobile number or email</label>
                        <input id="contact_info" type="text" name="contact_info" required
                               placeholder="0912 345 6789" class="lb-field">
                    </div>
                    <div>
                        <label for="purpose" class="lb-label" x-text="lang === 'en' ? 'Purpose' : 'Layunin'">Purpose</label>
                        <select id="purpose" name="purpose" class="lb-field">
                            <option value="Inquiry" x-text="lang === 'en' ? 'General inquiry' : 'Pangkalahatang tanong'">General inquiry</option>
                            <option value="Clearance" x-text="lang === 'en' ? 'Clearance question' : 'Tanong sa clearance'">Clearance question</option>
                            <option value="Reservation" x-text="lang === 'en' ? 'Court or hall reservation' : 'Pareserba ng court o hall'">Court or hall reservation</option>
                            <option value="Complaint" x-text="lang === 'en' ? 'Report or complaint' : 'Ulat o reklamo'">Report or complaint</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="lb-label" x-text="lang === 'en' ? 'Message' : 'Mensahe'">Message</label>
                    <textarea id="description" name="description" rows="5" required
                              :placeholder="lang === 'en' ? 'What do you need help with?' : 'Ano ang maitutulong namin?'"
                              class="lb-field resize-y"></textarea>
                </div>

                <button type="submit" class="lb-btn lb-btn-primary w-full sm:w-auto">
                    <x-lbsp.icon name="mail" class="size-4" />
                    <span x-text="lang === 'en' ? 'Send message' : 'Ipadala ang mensahe'">Send message</span>
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 flex flex-col">
            <div class="flex items-center gap-2 text-sm text-ink-2">
                <x-lbsp.icon name="pin" class="size-4 text-flag-red" />
                <span>Barangay Hall Complex, Camarines Sur</span>
            </div>
            <div class="mt-3 min-h-80 flex-1 overflow-hidden rounded-lg border border-line bg-paper-2">
                <iframe title="Map showing the Barangay Hall location"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d124119.72124883492!2d123.13624835820312!3d13.621743100000008!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a1f1228f219f7f%3A0xb2cd3c948e488102!2sCamarines%20Sur!5e0!3m2!1sen!2sph!4v1700000000000!5m2!1sen!2sph"
                        class="h-full min-h-80 w-full border-0"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

    </div>
</section>
