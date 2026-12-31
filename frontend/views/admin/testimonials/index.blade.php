@extends('layouts.admin')

@section('title', 'Testimonials Management')
@section('header', 'Patient Testimonials Management')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Add, edit, approve, or delete patient feedback. Mark placeholder entries as sample demo reviews.</p>
    <a href="{{ route('admin.testimonials.create') }}" class="btn-primary">+ Add Testimonial</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3 text-left">Patient</th>
                <th class="px-5 py-3 text-left">Review</th>
                <th class="px-5 py-3 text-left">Type</th>
                <th class="px-5 py-3 text-left">Approval</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($testimonials as $item)
                <tr>
                    <td class="px-5 py-3.5">
                        <div class="font-bold text-brand-navy">{{ $item->patient_name }}</div>
                        <div class="text-xs text-slate-500">{{ $item->department_or_treatment }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600 max-w-md">{{ \Illuminate\Support\Str::limit($item->review, 100) }}</td>
                    <td class="px-5 py-3.5 text-xs">
                        @if($item->is_sample_demo)
                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200">Sample Demo</span>
                        @else
                            <span class="text-slate-600">{{ $item->is_verified ? 'Verified' : 'Standard' }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5">
                        <form method="POST" action="{{ route('admin.testimonials.toggle-approve', $item) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold cursor-pointer {{ $item->is_approved ? 'bg-emerald-50 text-brand-green' : 'bg-slate-100 text-slate-500' }}">
                                {{ $item->is_approved ? 'Approved' : 'Pending' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('admin.testimonials.edit', $item) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.testimonials.destroy', $item) }}" class="inline" onsubmit="return confirm('Delete testimonial?')">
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
