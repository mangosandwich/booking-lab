<x-mail::message>
# Notifikasi Booking Baru

Halo Admin,

Mahasiswa **{{ $student->name }}** telah melakukan booking untuk event **{{ $schedule->name }}** di laboratorium **{{ $schedule->laboratory->name }}**.

<x-mail::panel>
**Detail Jadwal:**
* 📅 **Tanggal:** {{ \Carbon\Carbon::parse($schedule->start_datetime)->format('d F Y') }}
* ⏰ **Waktu:** {{ \Carbon\Carbon::parse($schedule->start_datetime)->format('H:i') }} – {{ \Carbon\Carbon::parse($schedule->end_datetime)->format('H:i') }} WIB
* 🆔 **Kode Booking:** `{{ $booking->booking_code }}`
</x-mail::panel>

Silakan cek dashboard untuk melakukan approval atau peninjauan lebih lanjut.

<x-mail::button :url="config('app.url') . '/booking-labs/manage-bookings'">
Lihat Detail Booking
</x-mail::button>

Terima kasih,<br>
**Tim {{ config('app.name') }}**
</x-mail::message>