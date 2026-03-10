<?php

namespace App\Http\Controllers;

use App\DataTables\BookingDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Settings\Schedule;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(BookingDataTable $dataTable)
    {
        $user = Auth::user();

        if ($user->hasRole(['administrator', 'superadmin'])) {
            return $dataTable->render('pages.booking.manage-booking');
        }
        if ($user->hasRole('student')) {
            $activeLabs = Schedule::with('laboratory')
                ->where('is_open', true)
                ->get();
            $existingBookings = Booking::select('id', 'schedule_id', 'status', 'user_id') 
                ->whereIn('status', ['pending', 'approved'])
                ->get();

            return $dataTable->render('pages.booking.index', [
                'activeLabs' => $activeLabs,
                'existingBookings' => $existingBookings // Kirim ke view
            ]);
        }
        abort(403);
    }


    public function store(BookingRequest $request)
    {
        try {
            $booking = Booking::create([
                'user_id'      => Auth::id(),
                'schedule_id'  => $request->schedule_id,
                'booking_code' => 'BK-' . strtoupper(Str::random(8)),
                'status'       => 'pending',
                'is_submitted' => true,
                'created_by'   => Auth::user()->name,
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Booking successfully created!',
                'data'    => $booking
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Booking $manageBooking)
    {
        $students = User::role('student')
            ->pluck('name', 'id')
            ->toArray();

        $schedules = Schedule::pluck('name', 'id')->toArray();

        return view('pages.booking.manage-booking-form', [
            'data' => $manageBooking,
            'title' => 'Detail Booking',
            'students' => $students,
            'schedules' => $schedules,
        ]);
    }


    public function edit(Booking $manageBooking)
    {
        $students = User::role('student')
            ->pluck('name', 'id')
            ->toArray();

        $schedules = Schedule::pluck('name', 'id')->toArray();

        return view('pages.booking.manage-booking-form', [
            'data' => $manageBooking,
            'action' => route('booking-labs.manage-bookings.update', $manageBooking->id),
            'title' => 'Edit Booking',
            'students' => $students,
            'schedules' => $schedules,
        ]);
    }

    public function update(BookingRequest $request, Booking $manageBooking)
    {
        $data = $request->validated();
        $data['updated_by'] = Auth::user()->name ?? null;
        $manageBooking->update($data);
        return responseSuccess(true);
    }

    public function destroy(Booking $manageBooking)
    {
        $manageBooking->deleted_by = Auth::user()->name ?? null;
        $manageBooking->save();
        $manageBooking->delete();
        return responseSuccessDelete();
    }
}
