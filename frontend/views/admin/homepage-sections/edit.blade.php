@extends('layouts.admin')

@section('title', 'Edit Homepage Section')
@section('header', 'Edit Section: ' . $section->section_key)

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-3xl">
    <form method="POST" action="{{ route('admin.homepage-sections.update', $section) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Badge Text</label>
                <input type="text" name="badge" value="{{ old('badge', $section->badge) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Section Title *</label>
            <input type="text" name="title" value="{{ old('title', $section->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Subtitle</label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $section->subtitle) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Description</label>
            <textarea name="description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('description', $section->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Section Image</label>
            @if($section->image_url)
                <img src="{{ $section->image_url }}" alt="Preview" class="w-40 h-28 object-cover rounded-xl mb-2 border border-slate-200">
            @endif
            <input type="file" name="image" accept="image/*" class="text-xs text-slate-600">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Primary Button Text</label>
                <input type="text" name="primary_button_text" value="{{ old('primary_button_text', $section->primary_button_text) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Secondary Button Text</label>
                <input type="text" name="secondary_button_text" value="{{ old('secondary_button_text', $section->secondary_button_text) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $section->is_active)) class="rounded border-slate-300 text-brand-navy">
            <span>Show this section on homepage</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="{{ route('admin.homepage-sections.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
