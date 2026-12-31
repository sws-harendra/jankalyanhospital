@extends('layouts.admin')

@section('title', 'Doctors Management')
@section('header', 'Doctors Management')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <form method="GET" action="{{ route('admin.doctors.index') }}" class="flex gap-2 flex-1 max-w-md">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search doctor by name or qualification..."
               class="flex-1 px-4 py-2 rounded-xl border border-slate-200 bg-white text-sm">
        <button type="submit" class="btn-secondary !py-2">Search</button>
    </form>
    <a href="{{ route('admin.doctors.create') }}" class="btn-primary">+ Add Doctor</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Doctor</th>
                    <th class="px-5 py-3 text-left">Speciality</th>
                    <th class="px-5 py-3 text-left">OPD Timing &amp; Fee</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($doctors as $doctor)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                @if($doctor->photo_url)
                                    <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-11 h-11 rounded-xl object-cover object-top border border-slate-200">
                                @else
                                    <div class="w-11 h-11 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400">
                                        <i data-lucide="user-round" class="w-5 h-5"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="font-bold text-brand-navy">{{ $doctor->name }}</div>
                                    <div class="text-xs text-brand-green">{{ $doctor->qualification }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">
                            {{ $doctor->specialities->pluck('name')->implode(', ') ?: 'Unassigned' }}
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            <div class="font-medium text-slate-700">{{ $doctor->available_days }} ({{ $doctor->opd_timing }})</div>
                            <div class="text-brand-green font-bold">{{ $doctor->opd_fee }}</div>
                        </td>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.doctors.toggle-publish', $doctor) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer {{ $doctor->is_published ? 'bg-emerald-50 text-brand-green' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $doctor->is_published ? 'Published' : 'Unpublished' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.doctors.edit', $doctor) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.doctors.destroy', $doctor) }}" class="inline" onsubmit="return confirm('Remove this doctor?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">No doctors found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $doctors->links() }}
@endsection
