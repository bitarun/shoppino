@props(['title', 'products', 'icon' => 'sparkles'])
@if(count($products))
<section {{ $attributes->merge(['class' => 'sp-card p-4 sm:p-6']) }} data-carousel>
    <div class="mb-4 flex items-center justify-between gap-3">
        <h2 class="flex items-center gap-2 text-lg font-black text-ink-900 sm:text-xl">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon :name="$icon" class="h-5 w-5"/></span>
            {{ $title }}
        </h2>
        <div class="flex gap-2">
            <button type="button" data-carousel-prev aria-label="قبلی" class="grid h-9 w-9 place-items-center rounded-xl bg-ink-50 text-ink-600 transition hover:bg-brand-600 hover:text-white"><x-icon name="chevron-right" class="h-5 w-5"/></button>
            <button type="button" data-carousel-next aria-label="بعدی" class="grid h-9 w-9 place-items-center rounded-xl bg-ink-50 text-ink-600 transition hover:bg-brand-600 hover:text-white"><x-icon name="chevron-left" class="h-5 w-5"/></button>
        </div>
    </div>

    <div data-carousel-track class="sp-scroll -mx-1 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth px-1 pb-3 pt-1">
        @foreach($products as $product)
            <div class="w-[calc((100%-1rem)/2)] shrink-0 snap-start sm:w-[calc((100%-2rem)/3)] md:w-[calc((100%-3rem)/4)] xl:w-[calc((100%-4rem)/5)]">
                <x-product-card :product="$product"/>
            </div>
        @endforeach
    </div>
</section>
@endif
