@props(['items' => []])

@if(count($items) > 0)
<nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-2 text-xs sm:text-sm text-slate-500">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-1 hover:text-brand-navy transition-colors">
        <i data-lucide="home" class="w-3.5 h-3.5"></i>
        <span>Home</span>
    </a>
    @foreach($items as $item)
        <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400"></i>
        @if(!empty($item['url']) && !$loop->last)
            <a href="{{ $item['url'] }}" class="hover:text-brand-navy transition-colors">{{ $item['label'] }}</a>
        @else
            <span class="font-medium text-brand-navy" aria-current="page">{{ $item['label'] }}</span>
        @endif
    @endforeach
</nav>
@endif
