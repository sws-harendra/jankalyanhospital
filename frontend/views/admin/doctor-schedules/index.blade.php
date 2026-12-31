@extends('layouts.admin')

@section('title', 'OPD Timings')
@section('header', 'OPD Timings & Doctor Schedules')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form method="GET" action="{{ route('admin.doctor-schedules.index') }}" class="flex gap-2 items-center">
        <select name="doctor_id" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-sm">
            <option value="">All Doctors</option>
            @foreach($doctors as $doc)
                <option value="{{ $doc->id }}" @selected($selectedDoctorId === $doc->id)>{{ $doc->name }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('admin.doctor-schedules.create') }}" class="btn-primary">+ Add Schedule</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3 text-left">Doctor</th>
                <th class="px-5 py-3 text-left">Day</th>
                <th class="px-5 py-3 text-left">Timing</th>
                <th class="px-5 py-3 text-left">Session</th>
                <th class="px-5 py-3 text-left">Available</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($schedules as $schedule)
                <tr>
                    <td class="px-5 py-3.5 font-semibold text-brand-navy">{{ $schedule->doctor?->name }}</td>
                    <td class="px-5 py-3.5">{{ $schedule->day_of_week }}</td>
                    <td class="px-5 py-3.5">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                    <td class="px-5 py-3.5 text-slate-500">{{ $schedule->session_label }}</td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $schedule->is_available ? 'bg-emerald-50 text-brand-green' : 'bg-slate-100 text-slate-500' }}">
                            {{ $schedule->is_available ? 'Available' : 'Off' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('admin.doctor-schedules.edit', $schedule) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.doctor-schedules.destroy', $schedule) }}" class="inline" onsubmit="return confirm('Remove schedule?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
