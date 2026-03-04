<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function pageIndex()
    {
        return view('pages.attendance.index');
    }

    public function index(Request $request)
    {
         $attendances = Attendance::all();

        return response()->json(['success' => true, 'data' => $attendances]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'date' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Alpa'
        ]);

        $attendance = Attendance::create($data);

        return response()->json(['success' => true, 'message' => 'Created successfully', 'data' => $attendance]);
    }

    public function show($id)
    {
        $attendance = Attendance::findOrFail($id);
        return response()->json(['success' => true, 'data' => $attendance]);
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string',
            'date' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Alpa'
        ]);

        $attendance->update($data);

        return response()->json(['success' => true, 'message' => 'Updated successfully', 'data' => $attendance]);
    }

    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return response()->json(['success' => true, 'message' => 'Deleted successfully']);
    }
}