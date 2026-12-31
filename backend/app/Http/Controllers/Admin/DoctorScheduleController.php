<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $doctorId = $request->integer('doctor_id');

        $schedules = DoctorSchedule::query()
            ->with('doctor')
            ->when($doctorId, fn ($q) => $q->where('doctor_id', $doctorId))
            ->orderBy('doctor_id')
            ->orderBy('id')
            ->get();

        return view('admin.doctor-schedules.index', [
            'schedules' => $schedules,
            'doctors' => Doctor::query()->orderBy('name')->get(),
            'selectedDoctorId' => $doctorId,
        ]);
    }

    public function create(): View
    {
        return view('admin.doctor-schedules.form', [
            'schedule' => new DoctorSchedule(['is_available' => true]),
            'doctors' => Doctor::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        DoctorSchedule::create($this->validatedData($request));

        return redirect()->route('admin.doctor-schedules.index')
            ->with('success', 'OPD timing schedule added.');
    }

    public function edit(DoctorSchedule $doctorSchedule): View
    {
        return view('admin.doctor-schedules.form', [
            'schedule' => $doctorSchedule,
            'doctors' => Doctor::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, DoctorSchedule $doctorSchedule): RedirectResponse
    {
        $doctorSchedule->update($this->validatedData($request));

        return redirect()->route('admin.doctor-schedules.index')
            ->with('success', 'OPD timing schedule updated.');
    }

    public function destroy(DoctorSchedule $doctorSchedule): RedirectResponse
    {
        $doctorSchedule->delete();

        return redirect()->route('admin.doctor-schedules.index')
            ->with('success', 'OPD timing schedule removed.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'day_of_week' => ['required', 'string', 'max:30'],
            'start_time' => ['required', 'string', 'max:30'],
            'end_time' => ['required', 'string', 'max:30'],
            'session_label' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }
}
