@extends('layouts.guest')

@section('content')

    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             x-transition:leave="transition ease-out duration-200" x-transition:leave-end="opacity-0 translate-y-1"
             role="status"
             class="fixed bottom-6 right-6 z-50 flex max-w-sm items-start gap-3 rounded-lg border border-line bg-surface px-4 py-3 text-ink shadow-[0_12px_32px_-12px_rgba(14,26,51,0.35)]">
            <x-lbsp.icon name="check" class="mt-0.5 size-5 text-[#1d7a4c]" />
            <span class="text-[0.9375rem]">{{ session('success') }}</span>
            <button @click="show = false" type="button" class="-mr-1 ml-2 inline-flex size-7 items-center justify-center rounded text-muted hover:bg-paper-2 hover:text-ink" aria-label="Dismiss">
                <x-lbsp.icon name="x" class="size-4" />
            </button>
        </div>
    @endif

    @include('pages.home.panels.hero')
    @include('pages.home.panels.action')
    @include('pages.home.panels.quick-actions')
    @include('pages.home.panels.contact-map')

@endsection
