@extends('layouts.admin')

@section('title', 'Edit SEO Settings')
@section('header', 'Edit SEO: ' . $seoSetting->page_label)

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-3xl">
    <form method="POST" action="{{ route('admin.seo-settings.update', $seoSetting) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Meta Title *</label>
            <input type="text" name="meta_title" value="{{ old('meta_title', $seoSetting->meta_title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Meta Description</label>
            <textarea name="meta_description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('meta_description', $seoSetting->meta_description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Meta Keywords</label>
                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $seoSetting->meta_keywords) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Canonical URL</label>
                <input type="url" name="canonical_url" value="{{ old('canonical_url', $seoSetting->canonical_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Open Graph Title</label>
                <input type="text" name="og_title" value="{{ old('og_title', $seoSetting->og_title) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Robots Directive *</label>
                <input type="text" name="robots_directive" value="{{ old('robots_directive', $seoSetting->robots_directive) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Open Graph Description</label>
            <textarea name="og_description" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('og_description', $seoSetting->og_description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Schema.org Type *</label>
                <input type="text" name="schema_type" value="{{ old('schema_type', $seoSetting->schema_type) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">OG Image</label>
                <input type="file" name="og_image_file" accept="image/*" class="text-xs text-slate-600">
            </div>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save SEO Settings</button>
            <a href="{{ route('admin.seo-settings.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
