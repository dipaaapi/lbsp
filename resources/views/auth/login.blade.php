<x-layouts.public title="Log In - Barangay LBSP Official Portal">
    <div class="py-12 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto flex justify-center">
        <div class="w-full sm:max-w-md dynamic-card-bg p-8 dynamic-rounded shadow-xl border border-gray-200/80 space-y-6">

            <div class="text-center space-y-2">
                <span class="text-4xl">🔑</span>
                <h2 class="text-2xl font-black dynamic-primary-text">Log In to Your Account</h2>
                <p class="text-xs text-gray-500">Ipasok ang iyong email address at password para ma-access ang portal.</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email Address -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full text-sm border-gray-300 dynamic-rounded p-2.5">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full text-sm border-gray-300 dynamic-rounded p-2.5">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600">
                        <span class="font-medium text-gray-600">Remember Me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-bold dynamic-primary-text hover:underline">
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="w-full py-3 font-extrabold text-sm dynamic-btn-primary shadow-md mt-2">
                    Log In to Portal
                </button>
            </form>

            <div class="pt-4 border-t border-gray-200/60 text-center text-xs text-gray-500">
                Wala ka pang account?
                <a href="{{ route('register') }}" class="font-bold dynamic-primary-text hover:underline">
                    Mag-register bilang Resident
                </a>
            </div>

        </div>
    </div>
</x-layouts.public>
