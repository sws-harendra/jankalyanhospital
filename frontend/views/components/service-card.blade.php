@props(['service'])

<article class="hospital-card overflow-hidden flex flex-col">
    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
        @if($service->image_url)
            <img src="{{ $service->image_url }}"
                 alt="{{ $service->name }}"
                 loading="lazy"
                 class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-emerald-50 text-brand-navy/30">
                <i data-lucide="{{ $service->icon_name ?: 'heart-pulse' }}" class="w-14 h-14"></i>
            </div>
        @endif

        @if($service->is_emergency_24x7)
            <span class="absolute top-3 right-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-brand-red text-white shadow-xs">
                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                <span>24x7</span>
            </span>
        @endif
    </div>

    <div class="p-5 sm:p-6 flex-1 flex flex-col">
        <div class="flex items-center gap-2.5 mb-2.5">
            <span class="w-9 h-9 rounded-xl bg-emerald-50 text-brand-green inline-flex items-center justify-center shrink-0">
                <i data-lucide="{{ $service->icon_name ?: 'heart-pulse' }}" class="w-4 h-4"></i>
            </span>
            <h3 class="text-base sm:text-lg font-bold text-brand-navy leading-snug">
                <a href="{{ route('services.show', $service->slug) }}" class="hover:text-brand-green transition-colors">
                    {{ $service->name }}
                </a>
            </h3>
        </div>

        <p class="text-sm text-slate-600 leading-relaxed flex-1 line-clamp-3">
            {{ $service->short_description }}
        </p>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
            @if($service->speciality)
                <span class="text-xs font-medium text-slate-500 truncate">{{ $service->speciality->name }}</span>
            @else
                <span></span>
            @endif
            <a href="{{ route('services.show', $service->slug) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-navy hover:text-brand-green transition-colors shrink-0">
                <span>View Details</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>
</article>
