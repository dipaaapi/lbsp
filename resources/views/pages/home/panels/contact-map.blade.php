<!-- PANEL 4: CONTACT US & GOOGLE MAP LOCATION PANEL -->
<div class="dynamic-card-bg p-8 sm:p-10 rounded-3xl border border-slate-200 shadow-sm space-y-6">
    <div class="border-b pb-4 border-slate-200">
        <h2 class="text-2xl font-black text-slate-900 flex items-center gap-2">
            📬 Makipag-ugnayan at Lokasyon ng Barangay
        </h2>
        <p class="text-xs text-slate-500 mt-1">
            Mag-iwan ng mensahe o sumangguni sa aming opisyal na lokasyon sa ibaba.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Interactive Contact Form -->
        <div class="lg:col-span-6 space-y-4">
            <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4 text-xs font-bold text-slate-700">
                @csrf
                
                <div>
                    <label class="block mb-1">Pangalan (Sender Name)</label>
                    <input type="text" name="sender_name" required placeholder="Hal. Juan Dela Cruz" class="w-full p-3 border border-slate-300 rounded-xl bg-slate-50 focus:bg-white text-slate-900">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1">Email / Mobile Number</label>
                        <input type="text" name="contact_info" required placeholder="09123456789 o email@domain.com" class="w-full p-3 border border-slate-300 rounded-xl bg-slate-50 focus:bg-white text-slate-900">
                    </div>
                    <div>
                        <label class="block mb-1">Layunin (Purpose)</label>
                        <select name="purpose" class="w-full p-3 border border-slate-300 rounded-xl bg-slate-50 focus:bg-white text-slate-900">
                            <option value="Inquiry">Pangkalahatang Sangguni (Inquiry)</option>
                            <option value="Clearance">Katanungan sa E-Clearance</option>
                            <option value="Reservation">Court / Hall Rental Inquiry</option>
                            <option value="Complaint">Ulat / Complaint</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block mb-1">Mensahe / Deskripsyon (Description)</label>
                    <textarea name="description" rows="4" required placeholder="Isulat dito ang detalye ng iyong mensahe..." class="w-full p-3 border border-slate-300 rounded-xl bg-slate-50 focus:bg-white text-slate-900"></textarea>
                </div>

                <button type="submit" class="w-full py-3.5 dynamic-btn-primary shadow-md font-extrabold text-xs cursor-pointer">
                    ✉️ Isumite ang Mensahe sa Barangay
                </button>
            </form>
        </div>

        <!-- Embedded Google Map Location -->
        <div class="lg:col-span-6 space-y-3">
            <div class="flex items-center justify-between text-xs font-extrabold text-slate-800">
                <span>📍 Google Map Location</span>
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