<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentBookingController extends Controller
{
    public function index()
    {
        return view('pages.settings.student-booking.index');
    }
}
