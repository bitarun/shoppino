@php
    $specialProducts = \App\Models\Product::specialProducts();
@endphp

@if(count($specialProducts))
<section class="overflow-hidden rounded-3xl bg-gradient-to-l from-brand-600 via-brand-800 to-ink-900 p-5 text-white shadow-lift sm:p-7" data-carousel>

    <div class="mb-5 flex items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white/15 text-sun-400"><x-icon name="zap" class="h-7 w-7"/></span>
            <div>
                <h2 class="text-xl font-black sm:text-2xl">پیشنهاد ویژه شاپینو</h2>
                <p class="text-xs text-brand-200 sm:text-sm">تا پایان زمان‌های مشخص‌شده، با قیمت ویژه بخرید</p>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="button" data-carousel-prev aria-label="قبلی" class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 transition hover:bg-white hover:text-brand-700"><x-icon name="chevron-right" class="h-5 w-5"/></button>
            <button type="button" data-carousel-next aria-label="بعدی" class="grid h-9 w-9 place-items-center rounded-xl bg-white/15 transition hover:bg-white hover:text-brand-700"><x-icon name="chevron-left" class="h-5 w-5"/></button>
        </div>
    </div>

    <div data-carousel-track class="sp-scroll -mx-1 flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth px-1 pb-2">
        @foreach($specialProducts as $product)
            @php
                $active = $product->special_time > time() && $product->inventory > 0;
            @endphp
            <a href="{{ route('product', $product->id) }}"
               class="group relative flex w-[78%] shrink-0 snap-start flex-col rounded-2xl bg-white p-4 text-ink-800 transition hover:-translate-y-1 sm:w-[calc((100%-1rem)/2)] lg:w-[calc((100%-2rem)/3)] xl:w-[calc((100%-3rem)/4)]">

                <div class="relative aspect-square overflow-hidden rounded-xl bg-ink-50">
                    <img src="/images/products/{{ $product->id }}/product-{{ $product->id }}.jpg" alt="{{ $product->title }}" loading="lazy"
                         onerror="this.style.opacity=0"
                         class="h-full w-full object-contain p-3 transition duration-500 group-hover:scale-105 {{ $active ? '' : 'opacity-40 grayscale' }}">
                    @if($product->discount > 0 && $active)
                        <span class="absolute right-2 top-2 rounded-lg bg-sun-500 px-2 py-0.5 text-xs font-black text-white">{{ $product->discount }}٪ تخفیف</span>
                    @endif
                    @unless($active)
                        <span class="absolute inset-x-0 top-1/2 -translate-y-1/2 bg-ink-800/85 py-1.5 text-center text-sm font-bold text-white">تمام شد!</span>
                    @endunless
                </div>

                <h3 class="mt-3 line-clamp-2 min-h-[3.2rem] text-sm font-bold leading-[1.6rem]">{{ $product->con_title }}</h3>

                @if($active)
                    <div class="mt-2 flex items-center justify-center gap-1.5 rounded-xl bg-brand-50 px-2 py-2 text-brand-700 dir-ltr"
                         data-countdown="{{ $product->special_time }}">
                        <x-icon name="timer" class="h-4 w-4"/>
                        <span class="text-sm font-black tabular-nums" data-countdown-text>--:--:--</span>
                    </div>
                @endif

                <div class="mt-3">
                    @if($product->discount > 0)
                        <del class="block text-xs text-ink-400">{{ number_format($product->price) }}</del>
                    @endif
                    <p class="flex items-baseline gap-1 text-lg font-black text-ink-900">{{ number_format($product->final_price) }}<span class="text-xs font-medium text-ink-500">تومان</span></p>
                </div>

                @php
                    // ویژگی‌های دسته‌بندی + ویژگی‌های دلخواه؛ سه مورد اول
                    $cardSpecs = $product->specItems()->take(3);
                @endphp
                @if($cardSpecs->count())
                    <ul class="mt-3 space-y-1 border-t border-ink-100 pt-3 text-xs text-ink-500">
                        @foreach($cardSpecs as $spec)
                            <li class="line-clamp-1">{{ $spec['title'] }}: {{ $spec['value'] }}</li>
                        @endforeach
                    </ul>
                @endif
            </a>
        @endforeach
    </div>
</section>

<script>
    /* Countdown for special offers */
    (function () {
        var nodes = document.querySelectorAll('[data-countdown]');
        if (!nodes.length) return;

        function fa(str) {
            return String(str).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; });
        }

        function pad(n) { return n < 10 ? '0' + n : String(n); }

        function tick() {
            var now = Math.floor(Date.now() / 1000);
            nodes.forEach(function (node) {
                var left = parseInt(node.getAttribute('data-countdown'), 10) - now;
                var text = node.querySelector('[data-countdown-text]');
                if (left <= 0) {
                    text.textContent = 'پایان یافت';
                    return;
                }
                var days = Math.floor(left / 86400);
                var h = Math.floor((left % 86400) / 3600);
                var m = Math.floor((left % 3600) / 60);
                var s = left % 60;
                var clock = pad(h) + ':' + pad(m) + ':' + pad(s);
                text.textContent = fa(days > 0 ? days + ' روز و ' + clock : clock);
            });
        }

        tick();
        setInterval(tick, 1000);
    })();
</script>
@endif
