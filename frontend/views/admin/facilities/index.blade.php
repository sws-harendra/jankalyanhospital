@extends('layouts.admin')

@section('title', 'Facilities Management')
@section('header', 'Hospital Facilities Management')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Manage hospital infrastructure and facilities with real photographs.</p>
    <a href="{{ route('admin.facilities.create') }}" class="btn-primary">+ Add Facility</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3 text-left">Facility</th>
                <th class="px-5 py-3 text-left">Category</th>
                <th class="px-5 py-3 text-left">24x7</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($facilities as $facility)
                <tr>
                    <td class="px-5 py-3.5 font-bold text-brand-navy">{{ $facility->name }}</td>
                    <td class="px-5 py-3.5 text-slate-600">{{ $facility->category }}</td>
                    <td class="px-5 py-3.5 text-xs">{{ $facility->is_24x7 ? 'Yes' : 'No' }}</td>
                    <td class="px-5 py-3.5 text-xs">{{ $facility->is_published ? 'Published' : 'Hidden' }}</td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('admin.facilities.edit', $facility) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Delete this facility?')">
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
