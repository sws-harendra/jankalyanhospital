@extends('layouts.admin')

@section('title', 'Specialities Management')
@section('header', 'Specialities Management')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Manage medical departments and specialities shown on the website.</p>
    <a href="{{ route('admin.specialities.create') }}" class="btn-primary">+ Add Speciality</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3 text-left">Speciality</th>
                <th class="px-5 py-3 text-left">Doctors</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($specialities as $spec)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3.5">
                        <div class="font-bold text-brand-navy">{{ $spec->name }}</div>
                        <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($spec->short_description, 75) }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs font-semibold text-slate-600">{{ $spec->doctors_count }} doctors</td>
                    <td class="px-5 py-3.5">
                        <form method="POST" action="{{ route('admin.specialities.toggle-publish', $spec) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer {{ $spec->is_published ? 'bg-emerald-50 text-brand-green' : 'bg-slate-100 text-slate-500' }}">
                                {{ $spec->is_published ? 'Published' : 'Unpublished' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('admin.specialities.edit', $spec) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.specialities.destroy', $spec) }}" class="inline" onsubmit="return confirm('Delete this speciality?')">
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
