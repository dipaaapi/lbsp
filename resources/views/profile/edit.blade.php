<x-layouts.authenticated title="Edit Account Profile - Barangay LBSP">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        
        <div class="flex items-center justify-between pb-2 border-b border-gray-200">
            <div>
                <h2 class="text-2xl font-black dynamic-primary-text">
                    👤 Manage Account & Profile
                </h2>
                <p class="text-xs text-gray-500 mt-1">
                    I-update ang iyong personal na impormasyon, password, at account security.
                </p>
            </div>
            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full border border-blue-300 uppercase">
                Role: {{ Auth::user()->role }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Update Profile Information Card -->
            <div class="p-6 dynamic-card-bg shadow-xs rounded-xl border border-gray-200">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Update Password Card -->
            <div class="p-6 dynamic-card-bg shadow-xs rounded-xl border border-gray-200">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account Section -->
        <div class="p-6 dynamic-card-bg shadow-xs rounded-xl border border-gray-200">
            @include('profile.partials.delete-user-form')
        </div>

    </div>
</x-layouts.authenticated>