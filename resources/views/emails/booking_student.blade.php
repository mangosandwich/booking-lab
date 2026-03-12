<x-mail::message>
# Konfirmasi Booking Laboratorium

Halo **{{ $student->name }}**,

Booking Anda untuk laboratorium **{{ $schedule->laboratory->name }}** pada event **{{ $schedule->name }}** telah berhasil kami terima.

<x-mail::panel>
### Detail Reservasi:
* 📅 **Tanggal:** {{ \Carbon\Carbon::parse($schedule->start_datetime)->format('d F Y') }}
* ⏰ **Waktu:** {{ \Carbon\Carbon::parse($schedule->start_datetime)->format('H:i') }} – {{ \Carbon\Carbon::parse($schedule->end_datetime)->format('H:i') }} WIB
* 🆔 **Kode Booking:** `{{ $booking->booking_code }}`
</x-mail::panel>


Mohon pastikan Anda hadir tepat waktu sesuai dengan jadwal yang telah ditentukan. Tunjukkan kode booking atau email ini jika diminta oleh petugas laboratorium.

Terima kasih,<br>
**{{ config('app.name') }}**
</x-mail::message>