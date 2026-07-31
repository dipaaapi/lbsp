<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HolidayController extends Controller
{
    public function index()
    {
        $allHolidays = collect([
            // Regular Holidays
            ['date' => '2026-01-01', 'name' => "New Year's Day", 'type' => 'Regular Holiday', 'day' => 'Thursday'],
            ['date' => '2026-04-02', 'name' => 'Maundy Thursday', 'type' => 'Regular Holiday', 'day' => 'Thursday'],
            ['date' => '2026-04-03', 'name' => 'Good Friday', 'type' => 'Regular Holiday', 'day' => 'Friday'],
            ['date' => '2026-04-09', 'name' => 'Araw ng Kagitingan', 'type' => 'Regular Holiday', 'day' => 'Thursday'],
            ['date' => '2026-05-01', 'name' => 'Labor Day', 'type' => 'Regular Holiday', 'day' => 'Friday'],
            ['date' => '2026-06-12', 'name' => 'Independence Day', 'type' => 'Regular Holiday', 'day' => 'Friday'],
            ['date' => '2026-08-31', 'name' => 'National Heroes Day', 'type' => 'Regular Holiday', 'day' => 'Monday'],
            ['date' => '2026-11-30', 'name' => 'Bonifacio Day', 'type' => 'Regular Holiday', 'day' => 'Monday'],
            ['date' => '2026-12-25', 'name' => 'Christmas Day', 'type' => 'Regular Holiday', 'day' => 'Friday'],
            ['date' => '2026-12-30', 'name' => 'Rizal Day', 'type' => 'Regular Holiday', 'day' => 'Wednesday'],

            // Special Non-Working Days
            ['date' => '2026-02-17', 'name' => 'Chinese New Year', 'type' => 'Special Non-Working Day', 'day' => 'Tuesday'],
            ['date' => '2026-02-25', 'name' => 'EDSA People Power Revolution Anniversary', 'type' => 'Special Non-Working Day', 'day' => 'Wednesday'],
            ['date' => '2026-04-04', 'name' => 'Black Saturday', 'type' => 'Special Non-Working Day', 'day' => 'Saturday'],
            ['date' => '2026-08-21', 'name' => 'Ninoy Aquino Day', 'type' => 'Special Non-Working Day', 'day' => 'Friday'],
            ['date' => '2026-11-01', 'name' => "All Saints' Day", 'type' => 'Special Non-Working Day', 'day' => 'Sunday'],
            ['date' => '2026-11-02', 'name' => "All Souls' Day", 'type' => 'Special Non-Working Day', 'day' => 'Monday'],
            ['date' => '2026-12-08', 'name' => 'Feast of the Immaculate Conception of Mary', 'type' => 'Special Non-Working Day', 'day' => 'Tuesday'],
            ['date' => '2026-12-24', 'name' => 'Christmas Eve', 'type' => 'Special Non-Working Day', 'day' => 'Thursday'],
            ['date' => '2026-12-31', 'name' => 'Last Day of the Year', 'type' => 'Special Non-Working Day', 'day' => 'Thursday'],
        ]);

        // Pinaghihiwalay natin ang dalawang kategorya
        $regularHolidays = $allHolidays->where('type', 'Regular Holiday');
        $specialHolidays = $allHolidays->where('type', 'Special Non-Working Day');

        return view('pages.holidays.index', compact('regularHolidays', 'specialHolidays'));
    }
}
