<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\OpdCharge;
use App\Models\Speciality;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpdChargeController extends Controller
{
    public function index(): View
    {
        $charges = OpdCharge::query()->with(['doctor', 'speciality'])->orderBy('sort_order')->get();

        return view('admin.opd-charges.index', compact('charges'));
    }

    public function create(): View
    {
        return view('admin.opd-charges.form', [
            'charge' => new OpdCharge(['is_published' => true, 'consultation_type' => 'General OPD']),
            'doctors' => Doctor::query()->orderBy('name')->get(),
            'specialities' => Speciality::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        OpdCharge::create($this->validatedData($request));

        return redirect()->route('admin.opd-charges.index')
            ->with('success', 'OPD charge entry added.');
    }

    public function edit(OpdCharge $opdCharge): View
    {
        return view('admin.opd-charges.form', [
            'charge' => $opdCharge,
            'doctors' => Doctor::query()->orderBy('name')->get(),
            'specialities' => Speciality::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, OpdCharge $opdCharge): RedirectResponse
    {
        $opdCharge->update($this->validatedData($request));

        return redirect()->route('admin.opd-charges.index')
            ->with('success', 'OPD charge updated.');
    }

    public function destroy(OpdCharge $opdCharge): RedirectResponse
    {
        $opdCharge->delete();

        return redirect()->route('admin.opd-charges.index')
            ->with('success', 'OPD charge entry deleted.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'speciality_id' => ['nullable', 'exists:specialities,id'],
            'doctor_name' => ['required', 'string', 'max:150'],
            'speciality_name' => ['required', 'string', 'max:150'],
            'consultation_type' => ['required', 'string', 'max:100'],
            'opd_charges' => ['required', 'string', 'max:80'],
            'available_days' => ['required', 'string', 'max:120'],
            'consultation_timing' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
