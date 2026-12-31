@extends('layouts.admin')

@section('title', 'Hospital Statistics')
@section('header', 'Hospital Statistics Management')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Configure hospital statistics displayed on the homepage and about page.</p>
    <a href="{{ route('admin.statistics.create') }}" class="btn-primary">+ Add Statistic</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3 text-left">Label</th>
                <th class="px-5 py-3 text-left">Value</th>
                <th class="px-5 py-3 text-left">Icon</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($statistics as $stat)
                <tr>
                    <td class="px-5 py-3.5 font-semibold text-brand-navy">{{ $stat->label }}</td>
                    <td class="px-5 py-3.5 font-bold text-brand-green">{{ $stat->value_text }}</td>
                    <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $stat->icon_name }}</td>
                    <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $stat->is_active ? 'bg-emerald-50 text-brand-green' : 'bg-slate-100 text-slate-500' }}">
                            {{ $stat->is_active ? 'Active' : 'Hidden' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('admin.statistics.edit', $stat) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.statistics.destroy', $stat) }}" class="inline" onsubmit="return confirm('Delete this statistic?')">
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
