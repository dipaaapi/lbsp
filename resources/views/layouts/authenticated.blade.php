<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Barangay LBSP - Portal' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        :root {
            --lbsp-primary: {{ $themeSettings['primary_color'] ?? '#1E3A8A' }};
            --lbsp-secondary: {{ $themeSettings['secondary_color'] ?? '#1D4ED8' }};
            --lbsp-accent: {{ $themeSettings['accent_color'] ?? '#F59E0B' }};
            --lbsp-hover: {{ $themeSettings['btn_hover_color'] ?? '#1D4ED8' }};
            --lbsp-focus: {{ $themeSettings['input_focus_color'] ?? '#2563EB' }};
            --lbsp-body-bg: {{ $themeSettings['body_bg_color'] ?? '#F1F5F9' }};
            --lbsp-card-bg: {{ $themeSettings['card_bg_color'] ?? '#FFFFFF' }};
            --lbsp-radius: {{ $themeSettings['border_radius'] ?? '0.375rem' }};
        }

        body {
            background-color: var(--lbsp-body-bg) !important;
            color: #1E293B;
        }

        .dynamic-card-bg { background-color: var(--lbsp-card-bg) !important; }
        .dynamic-primary-text { color: var(--lbsp-primary) !important; }
        .dynamic-secondary-text { color: var(--lbsp-secondary) !important; }

        .dynamic-btn-primary {
            background-color: var(--lbsp-primary) !important;
            color: #FFFFFF !important;
            border-radius: var(--lbsp-radius) !important;
            transition: all 0.2s ease-in-out;
        }
        .dynamic-btn-primary:hover {
            background-color: var(--lbsp-hover) !important;
            transform: translateY(-1px);
        }

        .dynamic-btn-outline {
            border: 2px solid var(--lbsp-primary) !important;
            color: var(--lbsp-primary) !important;
            border-radius: var(--lbsp-radius) !important;
        }
    </style>
</head>
<body x-data="{ lang: localStorage.getItem('lbsp_lang') || 'en' }" @lang-changed.window="lang = $event.detail" class="font-sans antialiased min-h-screen flex flex-col justify-between transition-colors duration-300">

    <!-- Authenticated Header Navigation Component -->
    <x-authenticated-header />

    <!-- Protected Main Content -->
    <main class="flex-grow w-full py-8 pb-24">
        {{ $slot }}
    </main>

    <!-- Global Accessibility Modal Component -->
    <x-accessibility-modal />

    <!-- Idle Session Handler -->
    <x-session-and-scroll />

    <!-- Fixed Bottom Sticky Footer -->
    <x-authenticated-footer />

</body>
</html>
