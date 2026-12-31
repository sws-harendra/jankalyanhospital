@extends('layouts.admin')

@section('title', 'Contact Enquiries')
@section('header', 'Contact Enquiries')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-4">
    <form method="GET" action="{{ route('admin.contact-enquiries.index') }}" class="flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, mobile, or subject..."
               class="flex-1 min-w-[200px] px-4 py-2 rounded-xl border border-slate-200 text-sm">
        <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white">
            <option value="">All Statuses</option>
            @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected($selectedStatus === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary !py-2">Filter</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="px-5 py-3 text-left">Sender</th>
                    <th class="px-5 py-3 text-left">Subject</th>
                    <th class="px-5 py-3 text-left">Date</th>
                    <th class="px-5 py-3 text-left">Status</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($enquiries as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-brand-navy">{{ $item->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $item->mobile_number }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $item->subject }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-500">{{ $item->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-brand-navy">
                                {{ $statuses[$item->status] ?? $item->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.contact-enquiries.show', $item) }}" class="text-xs font-semibold text-brand-navy hover:underline">View</a>
                            <form method="POST" action="{{ route('admin.contact-enquiries.destroy', $item) }}" class="inline" onsubmit="return confirm('Archive this enquiry?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Archive</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">No contact enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $enquiries->links() }}
@endsection
