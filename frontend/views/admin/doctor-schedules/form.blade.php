@extends('layouts.admin')

@section('title', $schedule->exists ? 'Edit Schedule' : 'Add Schedule')
@section('header', $schedule->exists ? 'Edit Doctor OPD Timing' : 'Add Doctor OPD Timing')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-2xl">
    <form method="POST" action="{{ $schedule->exists ? route('admin.doctor-schedules.update', $schedule) : route('admin.doctor-schedules.store') }}" class="space-y-4">
        @csrf
        @if($schedule->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Doctor *</label>
            <select name="doctor_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                @foreach($doctors as $doc)
                    <option value="{{ $doc->id }}" @selected((int) old('doctor_id', $schedule->doctor_id) === $doc->id)>{{ $doc->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Day of Week *</label>
                <select name="day_of_week" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                    @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                        <option value="{{ $day }}" @selected(old('day_of_week', $schedule->day_of_week) === $day)>{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Session Label</label>
                <input type="text" name="session_label" value="{{ old('session_label', $schedule->session_label ?: 'Morning OPD') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Start Time *</label>
                <input type="text" name="start_time" value="{{ old('start_time', $schedule->start_time ?: '10:00 AM') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">End Time *</label>
                <input type="text" name="end_time" value="{{ old('end_time', $schedule->end_time ?: '02:00 PM') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Notes</label>
            <input type="text" name="notes" value="{{ old('notes', $schedule->notes) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $schedule->is_available)) class="rounded border-slate-300">
            <span>Available</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save</button>
            <a href="{{ route('admin.doctor-schedules.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
