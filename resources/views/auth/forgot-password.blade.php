<x-guest-layout title="Forgot Password - Barangay LBSP">
    <div class="min-h-[70vh] flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div class="w-full sm:max-w-md mt-6 px-6 py-8 dynamic-card-bg shadow-xl border border-gray-200/80 rounded-2xl space-y-6">

            <div class="text-center space-y-2">
                <span class="text-3xl">🔒</span>
                <h2 class="text-2xl font-black dynamic-primary-text">Forgot Password</h2>
                <p class="text-xs text-gray-500">Ibigay ang iyong rehistradong email para maipadala namin ang password reset link.</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" :value="old('email')" required autofocus class="w-full text-sm border-gray-300 rounded-md p-2.5">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <button type="submit" class="w-full py-3 font-extrabold text-sm dynamic-btn-primary shadow-sm mt-2">
                    Send Password Reset Link
                </button>
            </form>

        </div>
    </div>
</x-guest-layout>
