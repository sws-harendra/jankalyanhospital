@extends('layouts.admin')

@section('title', 'SEO Management')
@section('header', 'On-Page SEO Management')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-100">
        <p class="text-sm text-slate-600">Manage page titles, meta descriptions, canonical URLs, Open Graph tags, and Schema types for each public page.</p>
    </div>
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3 text-left">Page</th>
                <th class="px-5 py-3 text-left">Meta Title</th>
                <th class="px-5 py-3 text-left">Schema</th>
                <th class="px-5 py-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($seoPages as $page)
                <tr>
                    <td class="px-5 py-3.5">
                        <div class="font-bold text-brand-navy">{{ $page->page_label }}</div>
                        <div class="font-mono text-xs text-slate-400">{{ $page->page_key }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-slate-700">{{ $page->meta_title }}</td>
                    <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $page->schema_type }}</td>
                    <td class="px-5 py-3.5 text-right">
                        <a href="{{ route('admin.seo-settings.edit', $page) }}" class="btn-secondary !py-1.5 !px-3 text-xs">Edit SEO</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
