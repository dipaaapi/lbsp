@extends('layouts.guest')

@section('content')
<div x-data="{ activeTab: 'description' }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <div class="bg-base-100 rounded-2xl p-6 sm:p-8 shadow-xs border border-base-300 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 transition-all">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="badge badge-primary font-bold text-xs tracking-wider uppercase px-2.5 py-1">GOV.PH Reference</span>
                <span class="badge badge-outline text-xs font-medium opacity-80">Proclamation No. 727</span>
            </div>
            <h1 class="text-3xl font-black text-base-content tracking-tight sm:text-4xl">
                National Holidays 2026
            </h1>
            <p class="text-sm text-base-content/70 max-w-2xl">
                Official schedule of regular holidays and special non-working days in the Philippines for the calendar year 2026.
            </p>
        </div>

        <a href="https://www.officialgazette.gov.ph/nationwide-holidays/2026/"
           target="_blank"
           rel="noopener noreferrer"
           class="btn btn-outline hover:btn-primary btn-sm sm:btn-md gap-2 rounded-xl border-base-300 shadow-xs transition-all self-start md:self-auto">
            <span>Official Gazette</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
        </a>
    </div>

    <div class="flex border-b border-base-300 gap-2 sm:gap-6 overflow-x-auto scrollbar-none">
        <button @click="activeTab = 'description'"
                :class="activeTab === 'description' ? 'border-primary text-primary font-bold' : 'border-transparent text-base-content/60 hover:text-base-content hover:border-base-300' "
                class="pb-4 px-2 text-sm sm:text-base border-b-2 font-medium transition-all duration-200 whitespace-nowrap flex items-center gap-2 focus:outline-hidden">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l5 5v11a2 2 0 01-2 2z"/></svg>
            <span>Overview & Guidelines</span>
        </button>

        <button @click="activeTab = 'regular'"
                :class="activeTab === 'regular' ? 'border-primary text-primary font-bold' : 'border-transparent text-base-content/60 hover:text-base-content hover:border-base-300' "
                class="pb-4 px-2 text-sm sm:text-base border-b-2 font-medium transition-all duration-200 whitespace-nowrap flex items-center gap-2 focus:outline-hidden">
            <span class="w-2 h-2 rounded-full bg-primary"></span>
            <span>Regular Holidays</span>
            <span class="badge badge-sm px-2 font-bold" :class="activeTab === 'regular' ? 'badge-primary' : 'badge-ghost'">{{ count($regularHolidays) }}</span>
        </button>

        <button @click="activeTab = 'special'"
                :class="activeTab === 'special' ? 'border-primary text-primary font-bold' : 'border-transparent text-base-content/60 hover:text-base-content hover:border-base-300' "
                class="pb-4 px-2 text-sm sm:text-base border-b-2 font-medium transition-all duration-200 whitespace-nowrap flex items-center gap-2 focus:outline-hidden">
            <span class="w-2 h-2 rounded-full bg-secondary"></span>
            <span>Special Non-Working Days</span>
            <span class="badge badge-sm px-2 font-bold" :class="activeTab === 'special' ? 'badge-secondary' : 'badge-ghost'">{{ count($specialHolidays) }}</span>
        </button>
    </div>

    <div x-show="activeTab === 'description'"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform translate-y-1"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="bg-base-100 rounded-2xl p-6 sm:p-8 shadow-xs border border-base-300 space-y-6">

        <div>
            <h3 class="text-lg font-bold text-base-content tracking-tight">Legal Framework</h3>
            <p class="text-sm text-base-content/80 leading-relaxed mt-2">
                Pursuant to **Proclamation No. 727**, these national declarations are established to govern domestic operations, public administration schedules, and employment policy regulations across the country for the year 2026.
            </p>
        </div>

        <div class="divider opacity-60">Holiday Pay Rules & Classifications</div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-5 rounded-2xl bg-base-200/50 border border-base-300 space-y-2">
                <h4 class="font-bold text-primary flex items-center gap-2 text-base">
                    <span class="w-2 h-2 rounded-full bg-primary"></span> Regular Holidays
                </h4>
                <p class="text-xs text-base-content/70 leading-relaxed">
                    Compensated days where employees receive 100% of their daily wage even if they do not report for work. If required to work, they are legally entitled to receive **200% (Double Pay)** of their regular pay rate.
                </p>
            </div>

            <div class="p-5 rounded-2xl bg-base-200/50 border border-base-300 space-y-2">
                <h4 class="font-bold text-secondary flex items-center gap-2 text-base">
                    <span class="w-2 h-2 rounded-full bg-secondary"></span> Special Non-Working Days
                </h4>
                <p class="text-xs text-base-content/70 leading-relaxed">
                    Operates primarily under the *"no work, no pay"* principle unless favorable company policies apply. Employees who perform duties during these days are entitled to an additional **30% premium rate (Total of 130%)**.
                </p>
            </div>
        </div>
    </div>

    <div x-show="activeTab === 'regular'"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform translate-y-1"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="bg-base-100 rounded-2xl shadow-xs border border-base-300 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead class="bg-base-200/60 text-base-content/80 border-b border-base-300 uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="py-4 px-6">Date</th>
                        <th>Day of the Week</th>
                        <th>Holiday Designation</th>
                        <th class="text-right px-6">Type</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-200">
                    @foreach ($regularHolidays as $holiday)
                        <tr class="hover:bg-base-200/40 transition-colors">
                            <td class="font-bold text-base-content whitespace-nowrap px-6 py-4">
                                {{ \Carbon\Carbon::parse($holiday['date'])->format('F j, Y') }}
                            </td>
                            <td class="text-sm text-base-content/80 font-medium">{{ $holiday['day'] }}</td>
                            <td class="font-medium text-base-content text-base">{{ $holiday['name'] }}</td>
                            <td class="text-right px-6">
                                <span class="badge badge-primary font-bold text-xs px-3 py-2.5 rounded-lg tracking-wide">
                                    {{ $holiday['type'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="activeTab === 'special'"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform translate-y-1"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="bg-base-100 rounded-2xl shadow-xs border border-base-300 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="table w-full">
                <thead class="bg-base-200/60 text-base-content/80 border-b border-base-300 uppercase text-xs font-bold tracking-wider">
                    <tr>
                        <th class="py-4 px-6">Date</th>
                        <th>Day of the Week</th>
                        <th>Holiday Designation</th>
                        <th class="text-right px-6">Type</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-base-200">
                    @foreach ($specialHolidays as $holiday)
                        <tr class="hover:bg-base-200/40 transition-colors">
                            <td class="font-bold text-base-content whitespace-nowrap px-6 py-4">
                                {{ \Carbon\Carbon::parse($holiday['date'])->format('F j, Y') }}
                            </td>
                            <td class="text-sm text-base-content/80 font-medium">{{ $holiday['day'] }}</td>
                            <td class="font-medium text-base-content text-base">{{ $holiday['name'] }}</td>
                            <td class="text-right px-6">
                                <span class="badge badge-secondary font-bold text-xs px-3 py-2.5 rounded-lg tracking-wide text-secondary-content">
                                    {{ $holiday['type'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="text-xs text-base-content/50 text-center tracking-wide pt-2">
        * National proclamations for Islamic religious observances such as Eid'l Fitr and Eid'l Adha will be issued separately relative to the lunar calendar coordinates.
    </p>

</div>
@endsection
