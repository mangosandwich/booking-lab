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
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole('superadmin') || $user->role === 'superadmin';

        if ($isSuperAdmin) {
            $stats = [
                'total_bookings' => Booking::count(),
                'active_labs'    => Schedule::where('is_open', true)->count(),
                'total_capacity' => Schedule::where('is_open', true)->sum('capacity'),
                'total_users'    => User::role('student')->count(),
            ];
        } else {
            $stats = [
                'total_bookings' => Booking::whereHas('schedule', function ($q) use ($user) {
                    $q->where('created_by', $user->name);
                })->count(),
                'active_labs'    => Schedule::where('created_by', $user->name)
                    ->where('is_open', true)
                    ->count(),
                'total_capacity' => Schedule::where('created_by', $user->name)
                    ->where('is_open', true)
                    ->sum('capacity'),
                'total_users'    => User::role('student')->count()
            ];
        }

        return view('dashboard', compact('stats'));
    }
}
