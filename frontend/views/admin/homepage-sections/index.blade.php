@extends('layouts.admin')

@section('title', 'Homepage Sections')
@section('header', 'Homepage Content Management')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="p-5 border-b border-slate-100">
        <p class="text-sm text-slate-600">Customize headings, badges, descriptions, images, and visibility for every section on the homepage.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Section Key</th>
                    <th class="px-5 py-3 text-left">Title</th>
                    <th class="px-5 py-3 text-left">Order</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($sections as $section)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5 font-mono text-xs font-bold text-brand-navy">{{ $section->section_key }}</td>
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $section->title }}</td>
                        <td class="px-5 py-3.5 text-slate-500">{{ $section->sort_order }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $section->is_active ? 'bg-emerald-50 text-brand-green' : 'bg-slate-100 text-slate-500' }}">
                                {{ $section->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.homepage-sections.edit', $section) }}" class="btn-secondary !py-1.5 !px-3 text-xs">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
