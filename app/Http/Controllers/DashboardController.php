<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Settings\Schedule;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Mengambil statistik data
        $stats = [
            'total_bookings' => Booking::count(),
            'active_labs'   => Schedule::where('is_open', true)->count(),
            'total_capacity' => Schedule::where('is_open', true)->sum('capacity'),
            'total_users'    => User::role('student')->count(), 
        ];

        return view('dashboard', compact('stats'));
    }
}
