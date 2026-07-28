<!-- PANEL 4: CONTACT US & GOOGLE MAP LOCATION PANEL -->
<div class="dynamic-card-bg p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    <div class="border-b pb-4 border-slate-200">
        <h2 class="text-2xl font-black text-slate-900 flex items-center gap-2">
            <span>📬</span>
            <span x-text="lang === 'en' ? 'Contact Us & Barangay Location' : 'Makipag-ugnayan at Lokasyon ng Barangay'">
                Contact Us & Barangay Location
            </span>
        </h2>
        <p class="text-xs text-slate-500 mt-1 font-medium"
           x-text="lang === 'en'
               ? 'Leave us a message or refer to our official barangay hall location below.'
               : 'Mag-iwan ng mensahe o sumangguni sa aming opisyal na lokasyon sa ibaba.'">
            Leave us a message or refer to our official barangay hall location below.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Interactive Contact Form -->
        <div class="lg:col-span-6 space-y-4">
            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4 text-xs font-bold text-slate-700">
                @csrf

                <!-- Sender Name -->
                <div>
                    <label class="block mb-1" x-text="lang === 'en' ? 'Sender Name' : 'Pangalan'"></label>
                    <input type="text"
                           name="sender_name"
                           required
                           :placeholder="lang === 'en' ? 'e.g. Juan Dela Cruz' : 'Hal. Juan Dela Cruz'"
                           class="w-full p-3 border border-slate-300 rounded-xl bg-slate-50 focus:bg-white text-slate-900">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Email / Mobile -->
                    <div>
                        <label class="block mb-1" x-text="lang === 'en' ? 'Email / Mobile Number' : 'Email / Mobile Number'"></label>
                        <input type="text"
                               name="contact_info"
                               required
                               :placeholder="lang === 'en' ? '09123456789 or email@domain.com' : '09123456789 o email@domain.com'"
                               class="w-full p-3 border border-slate-300 rounded-xl bg-slate-50 focus:bg-white text-slate-900">
                    </div>

                    <!-- Purpose / Subject -->
                    <div>
                        <label class="block mb-1" x-text="lang === 'en' ? 'Purpose' : 'Layunin'"></label>
                        <select name="purpose" class="w-full p-3 border border-slate-300 rounded-xl bg-slate-50 focus:bg-white text-slate-900">
                            <option value="Inquiry" x-text="lang === 'en' ? 'General Inquiry' : 'Pangkalahatang Sangguni (Inquiry)'"></option>
                            <option value="Clearance" x-text="lang === 'en' ? 'E-Clearance Question' : 'Katanungan sa E-Clearance'"></option>
                            <option value="Reservation" x-text="lang === 'en' ? 'Court / Hall Rental Inquiry' : 'Pareserba ng Court / Hall'"></option>
                            <option value="Complaint" x-text="lang === 'en' ? 'Report / Complaint' : 'Ulat / Reklamo'"></option>
                        </select>
                    </div>
                </div>

                <!-- Message Description -->
                <div>
                    <label class="block mb-1" x-text="lang === 'en' ? 'Message / Description' : 'Mensahe / Deskripsyon'"></label>
                    <textarea name="description"
                              rows="4"
                              required
                              :placeholder="lang === 'en' ? 'Write the details of your message here...' : 'Isulat dito ang detalye ng iyong mensahe...'"
                              class="w-full p-3 border border-slate-300 rounded-xl bg-slate-50 focus:bg-white text-slate-900"></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 dynamic-btn-primary shadow-md font-extrabold text-xs cursor-pointer flex items-center justify-center gap-2">
                    <span>✉️</span>
                    <span x-text="lang === 'en' ? 'Submit Message to Barangay' : 'Isumite ang Mensahe sa Barangay'"></span>
                </button>
            </form>
        </div>

        <!-- Embedded Google Map Location -->
        <div class="lg:col-span-6 space-y-3">
            <div class="flex items-center justify-between text-xs font-extrabold text-slate-800">
                <span x-text="lang === 'en' ? '📍 Google Map Location' : '📍 Lokasyon sa Google Map'">📍 Google Map Location</span>
                <span class="text-blue-700">Barangay Hall Complex, CamSur</span>
            </div>

            <div class="w-full h-80 rounded-2xl overflow-hidden border border-slate-300 shadow-inner bg-slate-100">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d124119.72124883492!2d123.13624835820312!3d13.621743100000008!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a1f1228f219f7f%3A0xb2cd3c948e488102!2sCamarines%20Sur!5e0!3m2!1sen!2sph!4v1700000000000!5m2!1sen!2sph"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>

    </div>
</div>
