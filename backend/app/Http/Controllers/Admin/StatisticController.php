<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HospitalStatistic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatisticController extends Controller
{
    public function index(): View
    {
        return view('admin.statistics.index', [
            'statistics' => HospitalStatistic::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.statistics.form', ['statistic' => new HospitalStatistic(['is_active' => true, 'sort_order' => 0])]);
    }

    public function store(Request $request): RedirectResponse
    {
        HospitalStatistic::create($this->validatedData($request));

        return redirect()->route('admin.statistics.index')
            ->with('success', 'Statistic added successfully.');
    }

    public function edit(HospitalStatistic $statistic): View
    {
        return view('admin.statistics.form', compact('statistic'));
    }

    public function update(Request $request, HospitalStatistic $statistic): RedirectResponse
    {
        $statistic->update($this->validatedData($request));

        return redirect()->route('admin.statistics.index')
            ->with('success', 'Statistic updated successfully.');
    }

    public function destroy(HospitalStatistic $statistic): RedirectResponse
    {
        $statistic->delete();

        return redirect()->route('admin.statistics.index')
            ->with('success', 'Statistic deleted.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'value_text' => ['required', 'string', 'max:50'],
            'icon_name' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
