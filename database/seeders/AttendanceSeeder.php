<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['Hadir', 'Izin', 'Alpa'];

        // contoh 30 data dummy
        for ($i = 1; $i <= 30; $i++) {
            Attendance::create([
                'name' => 'User ' . $i,
                'date' => Carbon::now()->subDays(rand(0, 15))->format('Y-m-d'),
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
