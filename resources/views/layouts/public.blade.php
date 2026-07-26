<body class="font-sans antialiased min-h-screen flex flex-col justify-between transition-colors duration-300">
    <x-public-header />

    <main class="flex-grow w-full py-8 pb-24">
        {{ $slot }}
    </main>

    <!-- Global Accessibility Modal Component -->
    <x-accessibility-modal />

    <x-public-footer />
</body>