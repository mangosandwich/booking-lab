<?php

namespace Database\Seeders;

use App\Models\Settings\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil satu schedule untuk testing (misal ID 1)
        // Pastikan schedule ini punya capacity >= 50
        $schedule = Schedule::first();

        if (!$schedule) {
            $this->command->error("Gak ada data Schedule! Buat schedule dulu ya.");
            return;
        }

        // Ambil beberapa user untuk variasi user_id (atau pakai satu user saja)
        $userIds = User::pluck('id')->toArray();

        $bookings = [];

        // 1. Generate 50 APPROVED
        for ($i = 1; $i <= 50; $i++) {
            $bookings[] = $this->createBookingData($userIds, $schedule->id, 'approved');
        }

        // 2. Tambah 1 PENDING
        $bookings[] = $this->createBookingData($userIds, $schedule->id, 'pending');

        // 3. Tambah 1 CANCELLED
        $bookings[] = $this->createBookingData($userIds, $schedule->id, 'cancelled');

        // 4. Tambah 1 REJECTED
        $bookings[] = $this->createBookingData($userIds, $schedule->id, 'rejected');

        // Masukkan ke Database
        DB::table('bookings')->insert($bookings);

        $this->command->info("Sip! 53 data booking berhasil di-seed ke Schedule: " . $schedule->name);
    }

    /**
     * Helper untuk buat array data booking
     */
    private function createBookingData($userIds, $scheduleId, $status)
    {
        return [
            'user_id'      => $userIds[array_rand($userIds)],
            'schedule_id'  => $scheduleId,
            'booking_code' => 'BK-' . strtoupper(Str::random(8)) . rand(100, 999),
            'status'       => $status,
            'is_submitted' => true,
            'created_at'   => now(),
            'updated_at'   => now(),
        ];
    }
}
