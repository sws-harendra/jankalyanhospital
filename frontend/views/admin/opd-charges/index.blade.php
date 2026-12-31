@extends('layouts.admin')

@section('title', 'OPD Charges Management')
@section('header', 'OPD Charges & Consultation Fees')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Manage doctor consultation fee rows shown on the homepage and OPD Charges page.</p>
    <a href="{{ route('admin.opd-charges.create') }}" class="btn-primary">+ Add OPD Charge</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Doctor Name</th>
                    <th class="px-5 py-3 text-left">Speciality</th>
                    <th class="px-5 py-3 text-left">Type</th>
                    <th class="px-5 py-3 text-left">OPD Charges</th>
                    <th class="px-5 py-3 text-left">Days &amp; Timing</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($charges as $charge)
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-brand-navy">{{ $charge->doctor_name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $charge->speciality_name }}</td>
                        <td class="px-5 py-3.5 text-slate-600">{{ $charge->consultation_type }}</td>
                        <td class="px-5 py-3.5 font-bold text-brand-green">{{ $charge->opd_charges }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">{{ $charge->available_days }} ({{ $charge->consultation_timing }})</td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.opd-charges.edit', $charge) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.opd-charges.destroy', $charge) }}" class="inline" onsubmit="return confirm('Delete this entry?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
