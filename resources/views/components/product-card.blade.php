@props(['product'])
@php
    $soldOut = $product->inventory < 1;
@endphp
<a href="{{ route('product', $product->id) }}"
   class="group relative flex h-full flex-col rounded-2xl bg-white p-3 shadow-soft ring-1 ring-ink-100 transition duration-300 hover:-translate-y-1 hover:shadow-lift">
    <div class="relative aspect-square overflow-hidden rounded-xl bg-ink-50">
        <img src="/images/products/{{ $product->id }}/product-{{ $product->id }}_220.jpg"
             alt="{{ $product->title }}" loading="lazy"
             onerror="this.style.opacity=0"
             class="h-full w-full object-contain p-3 transition duration-500 group-hover:scale-105 {{ $soldOut ? 'opacity-50 grayscale' : '' }}">

        @if($soldOut)
            <span class="absolute inset-x-0 top-1/2 -translate-y-1/2 bg-ink-800/80 py-1 text-center text-xs font-bold text-white">ناموجود</span>
        @elseif($product->discount > 0)
            <span class="absolute right-2 top-2 rounded-lg bg-sun-500 px-2 py-0.5 text-xs font-black text-white shadow-sm">{{ $product->discount }}٪ تخفیف</span>
        @endif
    </div>

    <h3 class="mt-3 line-clamp-2 min-h-[3.2rem] text-sm font-bold leading-[1.6rem] text-ink-800 group-hover:text-brand-700">{{ $product->fix_title ?? $product->title }}</h3>

    <div class="mt-auto pt-3">
        @if($soldOut)
            <p class="text-sm font-bold text-ink-400">ناموجود</p>
        @elseif($product->discount > 0)
            <del class="block text-xs text-ink-400">{{ $product->first_price }}</del>
            <p class="flex items-baseline gap-1 text-base font-black text-ink-900">{{ $product->discounted_price }}<span class="text-xs font-medium text-ink-500">تومان</span></p>
        @else
            <p class="flex items-baseline gap-1 pt-4 text-base font-black text-ink-900">{{ $product->first_price }}<span class="text-xs font-medium text-ink-500">تومان</span></p>
        @endif
    </div>
</a>
