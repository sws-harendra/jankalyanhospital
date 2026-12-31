@extends('layouts.admin')

@section('title', 'Services Management')
@section('header', 'Services Management')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Manage clinical, diagnostic, and emergency services offered by the hospital.</p>
    <a href="{{ route('admin.services.create') }}" class="btn-primary">+ Add Service</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3 text-left">Service</th>
                <th class="px-5 py-3 text-left">Related Speciality</th>
                <th class="px-5 py-3 text-left">24x7</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($services as $service)
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3.5">
                        <div class="font-bold text-brand-navy">{{ $service->name }}</div>
                        <div class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($service->short_description, 70) }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600">{{ $service->speciality?->name ?? 'General Hospital Service' }}</td>
                    <td class="px-5 py-3.5 text-xs">
                        @if($service->is_emergency_24x7)
                            <span class="px-2 py-0.5 rounded-full bg-red-50 text-brand-red font-bold">24x7</span>
                        @else
                            <span class="text-slate-400">Standard</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5">
                        <form method="POST" action="{{ route('admin.services.toggle-publish', $service) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer {{ $service->is_published ? 'bg-emerald-50 text-brand-green' : 'bg-slate-100 text-slate-500' }}">
                                {{ $service->is_published ? 'Published' : 'Unpublished' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('admin.services.edit', $service) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline" onsubmit="return confirm('Delete this service?')">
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
