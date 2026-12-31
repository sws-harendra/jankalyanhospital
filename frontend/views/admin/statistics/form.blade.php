@extends('layouts.admin')

@section('title', $statistic->exists ? 'Edit Statistic' : 'Add Statistic')
@section('header', $statistic->exists ? 'Edit Statistic' : 'Add Hospital Statistic')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-2xl">
    <form method="POST" action="{{ $statistic->exists ? route('admin.statistics.update', $statistic) : route('admin.statistics.store') }}" class="space-y-4">
        @csrf
        @if($statistic->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Label *</label>
            <input type="text" name="label" value="{{ old('label', $statistic->label) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Display Value *</label>
                <input type="text" name="value_text" value="{{ old('value_text', $statistic->value_text) }}" required placeholder="e.g. 24x7 or Configurable" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Lucide Icon Name *</label>
                <input type="text" name="icon_name" value="{{ old('icon_name', $statistic->icon_name ?: 'activity') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Description</label>
                <input type="text" name="description" value="{{ old('description', $statistic->description) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $statistic->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $statistic->is_active)) class="rounded border-slate-300">
            <span>Active on website</span>
        </label>
        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save</button>
            <a href="{{ route('admin.statistics.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
