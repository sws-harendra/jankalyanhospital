@extends('layouts.admin')

@section('title', 'Appointment Enquiries')
@section('header', 'Appointment Enquiries')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between">
    <form method="GET" action="{{ route('admin.appointment-enquiries.index') }}" class="flex flex-wrap gap-2 flex-1">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search by patient name, mobile, or ref code..."
               class="flex-1 min-w-[200px] px-4 py-2 rounded-xl border border-slate-200 text-sm">
        <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white">
            <option value="">All Statuses</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected($selectedStatus === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary !py-2">Filter</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Ref Code</th>
                    <th class="px-5 py-3 text-left">Patient</th>
                    <th class="px-5 py-3 text-left">Doctor / Speciality</th>
                    <th class="px-5 py-3 text-left">Preferred Date &amp; Slot</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($enquiries as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-mono text-xs font-bold text-brand-navy">{{ $item->reference_code }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-slate-800">{{ $item->patient_name }}</div>
                            <div class="text-xs text-slate-500">{{ $item->mobile_number }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">
                            <div>{{ $item->doctor?->name ?? 'Any Doctor' }}</div>
                            <div class="text-slate-400">{{ $item->speciality?->name ?? 'Any Speciality' }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">
                            <div class="font-medium">{{ $item->preferred_date->format('d M Y') }}</div>
                            <div>{{ $item->preferred_time }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $item->status === 'verified' ? 'bg-emerald-50 text-brand-green' : ($item->status === 'cancelled' ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-800') }}">
                                {{ $statuses[$item->status] ?? $item->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.appointment-enquiries.show', $item) }}" class="text-xs font-semibold text-brand-navy hover:underline">Manage</a>
                            <form method="POST" action="{{ route('admin.appointment-enquiries.destroy', $item) }}" class="inline" onsubmit="return confirm('Archive this enquiry?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Archive</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">No appointment enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $enquiries->links() }}
@endsection
