@extends('layouts.guest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="text-center space-y-2 max-w-2xl mx-auto">
        <span class="text-xs font-black tracking-widest text-blue-900 uppercase">Republic of the Philippines • Public Assistance</span>
        <h1 class="text-3xl font-black text-slate-900">📬 Contact Us & Location Directory</h1>
        <p class="text-xs text-slate-600 font-medium leading-relaxed">
            Have questions or need assistance? Reach out to the Pamahalaang Barangay ng LBSP through our official contact form or visit our hall.
        </p>
    </div>

    <!-- Reusing our clean Contact & Map Panel -->
    @include('pages.home.panels.contact-map')
</div>
@endsection
