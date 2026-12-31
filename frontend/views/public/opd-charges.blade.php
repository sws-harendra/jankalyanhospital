@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'OPD Charges & Timings', 'url' => route('opd-charges')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">OPD Charges &amp; Consultation Fees</h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
            Transparent outpatient consultation schedule, available days, and doctor OPD charges.
        </p>
    </div>
</section>

<section class="py-12 sm:py-16 bg-surface-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('opd-charges') }}"
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold {{ $selectedSpeciality === '' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
                All Specialities
            </a>
            @foreach($specialities as $spec)
                <a href="{{ route('opd-charges', ['speciality' => $spec->name]) }}"
                   class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold {{ $selectedSpeciality === $spec->name ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
                    {{ $spec->name }}
                </a>
            @endforeach
        </div>

        <div class="bg-white overflow-x-auto rounded-2xl border border-slate-200 shadow-xs">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-brand-navy text-white">
                    <tr>
                        <th class="px-5 py-4 text-left font-semibold">Doctor Name</th>
                        <th class="px-5 py-4 text-left font-semibold">Speciality</th>
                        <th class="px-5 py-4 text-left font-semibold">Consultation Type</th>
                        <th class="px-5 py-4 text-left font-semibold">OPD Charges</th>
                        <th class="px-5 py-4 text-left font-semibold">Available Days</th>
                        <th class="px-5 py-4 text-left font-semibold">Consultation Timing</th>
                        <th class="px-5 py-4 text-right font-semibold">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($opdCharges as $charge)
                        <tr class="hover:bg-slate-50/80">
                            <td class="px-5 py-4 font-semibold text-brand-navy whitespace-nowrap">{{ $charge->doctor_name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $charge->speciality_name }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $charge->consultation_type }}</td>
                            <td class="px-5 py-4 font-bold text-brand-green whitespace-nowrap">{{ $charge->opd_charges }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $charge->available_days }}</td>
                            <td class="px-5 py-4 text-slate-600 whitespace-nowrap">{{ $charge->consultation_timing }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('appointment.create', ['doctor' => $charge->doctor_id, 'speciality' => $charge->speciality_id]) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-brand-navy/5 text-brand-navy hover:bg-brand-navy hover:text-white text-xs font-semibold transition-colors">
                                    <span>Enquire</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500">No OPD charge records found for this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900 flex items-start gap-2.5">
            <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
            <span>{{ $hospital->opd_fee_note ?: 'Consultation fees and timings are subject to change. Please contact the hospital for the latest information.' }}</span>
        </div>
    </div>
</section>
@endsection
