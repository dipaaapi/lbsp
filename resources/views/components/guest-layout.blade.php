<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Barangay LBSP - Public Portal' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dynamic Theme Injector Engine -->
    <style>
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
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .dynamic-btn-primary:hover {
            background-color: var(--lbsp-hover) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .dynamic-btn-outline {
            border: 2px solid var(--lbsp-primary) !important;
            color: var(--lbsp-primary) !important;
            border-radius: var(--lbsp-radius) !important;
            transition: all 0.2s ease-in-out;
        }
        .dynamic-btn-outline:hover {
            background-color: var(--lbsp-primary) !important;
            color: #FFFFFF !important;
        }

        .dynamic-accent-badge {
            background-color: var(--lbsp-accent) !important;
            color: #0F172A !important;
            border-radius: var(--lbsp-radius) !important;
        }

        .dynamic-rounded { border-radius: var(--lbsp-radius) !important; }

        input:focus, select:focus, textarea:focus {
            border-color: var(--lbsp-focus) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2) !important;
            outline: none;
        }
    </style>
</head>
<body x-data="{ lang: localStorage.getItem('lbsp_lang') || 'en' }" @lang-changed.window="lang = $event.detail" class="font-sans antialiased min-h-screen flex flex-col justify-between transition-colors duration-300">

    <!-- 1. Guest Header Component -->
    <x-guest-header />

    <!-- 2. Main Page Content Slot (Full Width) -->
    <main class="flex-grow w-full">
        {{ $slot }}
    </main>

    <!-- 3. Guest Footer Component -->
    <x-guest-footer />

</body>
</html>
