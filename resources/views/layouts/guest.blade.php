<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Barangay LBSP - Official Government Portal' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|newsreader:400,500,600,400i&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }

        :root {
            --lbsp-primary: {{ $themeSettings['primary_color'] ?? '#0038A8' }}; /* Official Ph Flag Royal Blue Fallback */
            --lbsp-secondary: {{ $themeSettings['secondary_color'] ?? '#CE1126' }}; /* Ph Flag Red Accent Fallback */
            --lbsp-hover: {{ $themeSettings['btn_hover_color'] ?? '#002B82' }};
            --lbsp-focus: {{ $themeSettings['input_focus_color'] ?? '#0038A8' }};
            --lbsp-body-bg: {{ $themeSettings['body_bg_color'] ?? '#F7F5F0' }};
            --lbsp-card-bg: {{ $themeSettings['card_bg_color'] ?? '#FFFFFF' }};
            --lbsp-radius: {{ $themeSettings['border_radius'] ?? '0.375rem' }};
            --lbsp-border-width: {{ $themeSettings['border_width'] ?? '1px' }};
        }

        body {
            background-color: var(--lbsp-body-bg) !important;
            color: #0E1A33 !important; /* Navy ink, 15:1 on paper */
        }

        /* Clean Card Backgrounds with Strict Text Contrast */
        .dynamic-card-bg {
            background-color: var(--lbsp-card-bg) !important;
            border-width: var(--lbsp-border-width) !important;
            border-color: #E2E8F0 !important;
            color: #0F172A !important;
        }

        /* GOV.PH Standard Primary & Secondary Elements */
        .dynamic-gov-banner {
            background-color: var(--lbsp-primary) !important;
            color: #FFFFFF !important;
        }

        .dynamic-btn-primary {
            background-color: var(--lbsp-primary) !important;
            color: #FFFFFF !important; /* Laging puti ang text para readable */
            border-radius: var(--lbsp-radius) !important;
            transition: all 0.2s ease-in-out;
        }
        .dynamic-btn-primary:hover {
            background-color: var(--lbsp-hover) !important;
        }

        .dynamic-btn-outline {
            border: var(--lbsp-border-width) solid var(--lbsp-primary) !important;
            color: var(--lbsp-primary) !important;
            border-radius: var(--lbsp-radius) !important;
            background-color: transparent !important;
        }
        .dynamic-btn-outline:hover {
            background-color: var(--lbsp-primary) !important;
            color: #FFFFFF !important;
        }

        /* High-Contrast Force Readability Rules */
        .gov-title { color: #0F172A !important; font-weight: 900 !important; }
        .gov-subtext { color: #334155 !important; font-weight: 500 !important; }
        .gov-link { color: #1E293B !important; }
        .gov-link:hover { color: var(--lbsp-primary) !important; text-decoration: underline !important; }
    </style>
</head>
<body class="font-sans antialiased min-h-screen bg-paper text-ink">

    <div x-data="{ lang: localStorage.getItem('lbsp_lang') || 'en' }" @lang-changed.window="lang = $event.detail">
        <!-- Guest Navigation Header -->
        <x-guest-header />

        <!-- Guest Content -->
        <main id="main" class="w-full">
            @yield('content')
        </main>

        <!-- Global Accessibility Modal Component -->
        <x-accessibility-modal />

        <!-- Official Philippine Government Standard Footer & Sitemap -->
        <x-guest-footer />
    </div>

</body>
</html>
