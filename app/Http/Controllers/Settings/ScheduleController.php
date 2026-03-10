<?php

namespace App\Http\Controllers\Settings;

use App\DataTables\Settings\ScheduleDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ScheduleRequest;
use App\Models\Referencies\Laboratory;
use App\Models\Settings\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index(ScheduleDataTable $dataTable)
    {
        return $dataTable->render('pages.settings.schedule.index');
    }

    public function create()
    {
        $schedule = new Schedule();
        $schedule->is_open = true;
        $labs = Laboratory::where('created_by', Auth::user()->name)
            ->where('is_active', true)
            ->first();
        return view('pages.settings.schedule.schedule-form', [
            'data' => $schedule,
            'labs' => $labs,
            'action' => route('settings.schedules.store'),
            'title' => 'Add Schedule',
        ]);
    }

    public function store(ScheduleRequest $request)
    {
        $data = $request->validated();
        $data['is_open'] = $request->boolean('is_open');
        $data['created_by'] = auth()->user()->name;
        Schedule::create($data);
        return responseSuccess();

    }
    public function show(Schedule $schedule)
    {
        $labs = Laboratory::find($schedule->lab_id);
        return view('pages.settings.schedule.schedule-form', [
            'data' => $schedule,
            'labs' => $labs,
            'title' => 'Detail Schedule',
        ]);
    }
    public function edit(Schedule $schedule)
    {
        $labs = Laboratory::find($schedule->lab_id);
        return view('pages.settings.schedule.schedule-form', [
            'data' => $schedule,
            'labs' => $labs,
            'action' => route('settings.schedules.update', $schedule->id),
            'title' => 'Edit Schedule',
        ]);
    }

    public function update(ScheduleRequest $request, Schedule $schedule)
    {
        $data = $request->validated();
        $data['updated_by'] = Auth::user()->name ?? null;
        $schedule->update($data);
        return responseSuccess(true);
    }


    public function destroy(Schedule $schedule)
    {
        $schedule->deleted_by = Auth::user()->name ?? null;
        $schedule->save();
        $schedule->delete();
        return responseSuccessDelete();
    }
}
