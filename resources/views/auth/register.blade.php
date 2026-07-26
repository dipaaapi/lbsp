<x-layouts.public title="Resident Registration - Barangay LBSP">
    <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto flex justify-center">
        <div class="w-full sm:max-w-lg dynamic-card-bg p-8 dynamic-rounded shadow-xl border border-gray-200/80 space-y-6">

            <div class="text-center space-y-2">
                <span class="text-4xl">📝</span>
                <h2 class="text-2xl font-black dynamic-primary-text">Barangay Resident Registration</h2>
                <p class="text-xs text-gray-500">Lumikha ng account para maka-access sa mga serbisyo ng barangay.</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Juan De La Cruz" required autofocus class="w-full text-sm border-gray-300 dynamic-rounded p-2.5">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="juan@gmail.com" required class="w-full text-sm border-gray-300 dynamic-rounded p-2.5">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Contact Number -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Contact Number</label>
                    <input type="text" name="contact_number" value="{{ old('contact_number') }}" placeholder="09123456789" class="w-full text-sm border-gray-300 dynamic-rounded p-2.5">
                    <x-input-error :messages="$errors->get('contact_number')" class="mt-2" />
                </div>

                <!-- Purok / Zone Dropdown -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Purok / Zone</label>
                    <select name="purok_zone" class="w-full text-sm border-gray-300 dynamic-rounded p-2.5">
                        <option value="">-- Select Your Purok --</option>
                        <option value="Purok 1">Purok 1</option>
                        <option value="Purok 2">Purok 2</option>
                        <option value="Purok 3">Purok 3</option>
                        <option value="Purok 4">Purok 4</option>
                    </select>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full text-sm border-gray-300 dynamic-rounded p-2.5">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full text-sm border-gray-300 dynamic-rounded p-2.5">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <button type="submit" class="w-full py-3 font-extrabold text-sm dynamic-btn-primary shadow-md mt-4">
                    Register Account
                </button>
            </form>

            <div class="pt-4 border-t border-gray-200/60 text-center text-xs text-gray-500">
                May account ka na?
                <a href="{{ route('login') }}" class="font-bold dynamic-primary-text hover:underline">
                    Log In dito
                </a>
            </div>

        </div>
    </div>
</x-layouts.public>
