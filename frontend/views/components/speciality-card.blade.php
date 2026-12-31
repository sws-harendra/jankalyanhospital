@props(['speciality'])

<article class="hospital-card p-6 flex flex-col">
    <div class="flex items-start justify-between gap-4 mb-4">
        @if($speciality->image_url)
            <img src="{{ $speciality->image_url }}"
                 alt="{{ $speciality->name }}"
                 loading="lazy"
                 class="w-14 h-14 rounded-2xl object-cover border border-slate-200 shrink-0">
        @else
            <div class="w-12 h-12 rounded-2xl bg-brand-navy/5 text-brand-navy inline-flex items-center justify-center shrink-0">
                <i data-lucide="{{ $speciality->icon_name ?: 'stethoscope' }}" class="w-6 h-6"></i>
            </div>
        @endif
        <span class="w-8 h-8 rounded-full bg-emerald-50 text-brand-green inline-flex items-center justify-center">
            <i data-lucide="{{ $speciality->icon_name ?: 'stethoscope' }}" class="w-4 h-4"></i>
        </span>
    </div>

    <h3 class="text-lg font-bold text-brand-navy mb-2">
        <a href="{{ route('specialities.show', $speciality->slug) }}" class="hover:text-brand-green transition-colors">
            {{ $speciality->name }}
        </a>
    </h3>

    <p class="text-sm text-slate-600 leading-relaxed flex-1 line-clamp-3">
        {{ $speciality->short_description }}
    </p>

    <div class="mt-5 pt-4 border-t border-slate-100">
        <a href="{{ route('specialities.show', $speciality->slug) }}"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-navy hover:text-brand-green transition-colors">
            <span>View Details</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
</article>
