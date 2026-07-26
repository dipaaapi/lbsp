<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        
        <!-- DASHBOARD PANEL 1: METRICS STATS SUMMARY -->
        @include('pages.dashboard.panels.stats')

        <!-- DASHBOARD PANEL 2: SERVICES & INQUIRIES STATISTICAL CHART -->
        @include('pages.dashboard.panels.chart')

        <!-- DASHBOARD PANEL 3: USER AUDIT ACTIVITY LOGS -->
        @include('pages.dashboard.panels.logs')

    </div>
</x-app-layout>