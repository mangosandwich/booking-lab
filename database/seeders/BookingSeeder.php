<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $students = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('roles.name', 'student')
            ->pluck('users.id');

        $schedules = DB::table('schedules')->pluck('id');

        foreach ($students as $student) {

            DB::table('bookings')->insert([
                'user_id' => $student,
                'schedule_id' => $schedules->random(),
                'booking_code' => 'BK-' . Str::upper(Str::random(6)),
                'status' => 'pending',
                'is_submitted' => true,
                'created_by' => 'Seeder',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
