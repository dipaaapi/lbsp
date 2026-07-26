@extends('layouts.guest')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-14">
    
    <!-- Success Toast Notification -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" class="fixed top-24 right-6 z-50 bg-emerald-600 text-white font-extrabold text-xs px-5 py-3.5 rounded-xl shadow-2xl flex items-center gap-3">
            <span>✅ {{ session('success') }}</span>
            <button @click="show = false" class="text-white font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    <!-- PANEL 1: HERO PANEL -->
    @include('pages.home.panels.hero')

    <!-- PANEL 2: SERVICES DIRECTORY PANEL -->
    @include('pages.home.panels.directory')

    <!-- PANEL 3: QUICK ACTION MODULES PANEL -->
    @include('pages.home.panels.quick-actions')

    <!-- PANEL 4: CONTACT US & MAP LOCATION PANEL -->
    @include('pages.home.panels.contact-map')

</div>
@endsection