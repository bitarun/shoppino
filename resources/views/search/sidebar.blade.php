@php
    $minPrice = (int) ($minPrice ?? 0);
    $maxPrice = (int) ($maxPrice ?? 0);
    $colorModels = count($colors) ? \App\Models\Color::query()->whereIn('id', $colors)->get() : collect();
@endphp

@if($parents)
    <div class="sp-card p-4">
        <h3 class="mb-3 text-base font-black text-ink-900">{{ $category->title }}</h3>
        <ul class="space-y-1">
            @foreach($category->allParents() as $parent)
                <li>
                    <a href="{{ route('category.search', $parent->slug) }}"
                       class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm transition hover:bg-brand-50 hover:text-brand-700 {{ $loop->last ? 'bg-brand-50 font-bold text-brand-700' : 'text-ink-600' }}">
                        <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                        {{ $parent->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif

@if($brands != collect())
    <div class="sp-card p-4">
        <h4 class="mb-3 text-sm font-black text-ink-900">بر اساس برند</h4>
        <ul class="max-h-60 space-y-1 overflow-y-auto pe-1">
            @foreach($brands as $brand)
                <li>
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl px-2 py-2 text-sm transition hover:bg-ink-50">
                        <input type="checkbox" name="brands[]" value="{{ $brand->merged_ids ?? $brand->id }}" class="h-4 w-4 shrink-0 accent-brand-600" onchange="doSearch();">
                        <span class="font-bold text-ink-700">{{ $brand->name }}</span>
                        <span class="ms-auto text-xs text-ink-400">{{ $brand->en_name }}</span>
                    </label>
                </li>
            @endforeach
        </ul>
    </div>
@endif

@if(count($colorModels))
    <div class="sp-card p-4">
        <h4 class="mb-3 text-sm font-black text-ink-900">بر اساس رنگ</h4>
        <ul class="max-h-60 space-y-1 overflow-y-auto pe-1">
            @foreach($colorModels as $color)
                <li>
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl px-2 py-2 text-sm transition hover:bg-ink-50">
                        <input type="checkbox" name="colors[]" value="{{ $color->id }}" class="h-4 w-4 shrink-0 accent-brand-600" onchange="doSearch();">
                        <span class="h-5 w-5 shrink-0 rounded-full ring-1 ring-ink-200" style="background-color: #{{ ltrim($color->hex, '#') }};"></span>
                        <span class="font-bold text-ink-700">{{ $color->name }}</span>
                    </label>
                </li>
            @endforeach
        </ul>
    </div>
@endif

<div class="sp-card p-4">
    <h4 class="mb-4 text-sm font-black text-ink-900">محدوده قیمت</h4>

    <div class="relative mb-5 h-6 px-1" id="price-range" data-min="{{ $minPrice }}" data-max="{{ $maxPrice }}">
        <div class="absolute inset-x-1 top-1/2 h-1.5 -translate-y-1/2 rounded-full bg-ink-100"></div>
        <div id="range-fill" class="absolute top-1/2 h-1.5 -translate-y-1/2 rounded-full bg-brand-500"></div>
        <input type="range" id="range-min" class="sp-range" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="1" value="{{ $minPrice }}" aria-label="حداقل قیمت" {{ $maxPrice <= $minPrice ? 'disabled' : '' }}>
        <input type="range" id="range-max" class="sp-range" min="{{ $minPrice }}" max="{{ $maxPrice }}" step="1" value="{{ $maxPrice }}" aria-label="حداکثر قیمت" {{ $maxPrice <= $minPrice ? 'disabled' : '' }}>
    </div>

    <input type="hidden" id="price-slider" name="price-slider" value="{{ $minPrice }};{{ $maxPrice }}">
    <input type="hidden" id="min-price-hidden" value="{{ $minPrice }}">
    <input type="hidden" id="max-price-hidden" value="{{ $maxPrice }}">

    <div class="space-y-2 text-sm">
        <div class="flex items-center justify-between rounded-xl bg-ink-50 px-3 py-2"><span class="text-ink-500">از</span><span><b id="min-price" class="font-black text-ink-900">{{ engToPersian(number_format($minPrice)) }}</b> <span class="text-xs text-ink-500">تومان</span></span></div>
        <div class="flex items-center justify-between rounded-xl bg-ink-50 px-3 py-2"><span class="text-ink-500">تا</span><span><b id="max-price" class="font-black text-ink-900">{{ engToPersian(number_format($maxPrice)) }}</b> <span class="text-xs text-ink-500">تومان</span></span></div>
    </div>

    <button type="button" class="sp-btn-primary mt-4 w-full" onclick="doSearch(); $('#sp-filters').prop('checked', false);">اعمال فیلتر قیمت</button>
</div>

<script>

    /*Price range (two stacked range inputs; the form sends "min;max" in #price-slider)*/
    (function () {
        var box = document.getElementById('price-range');
        var lo = document.getElementById('range-min');
        var hi = document.getElementById('range-max');
        var fill = document.getElementById('range-fill');
        var hidden = document.getElementById('price-slider');
        var minLabel = document.getElementById('min-price');
        var maxLabel = document.getElementById('max-price');
        var MIN = parseInt(box.getAttribute('data-min'), 10);
        var MAX = parseInt(box.getAttribute('data-max'), 10);

        function fa(n) {
            return Math.round(n).toLocaleString('en-US').replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; });
        }

        // Round to the nearest 1,000 so prices look clean, but always keep the real ends.
        function clean(v) {
            if (v <= MIN) return MIN;
            if (v >= MAX) return MAX;
            return Math.min(MAX, Math.max(MIN, Math.round(v / 1000) * 1000));
        }

        function paint() {
            var a = parseInt(lo.value, 10), b = parseInt(hi.value, 10);
            if (a > b) { var t = a; a = b; b = t; }
            var span = Math.max(1, MAX - MIN);
            // The page is RTL: the minimum sits on the right side.
            fill.style.right = ((a - MIN) / span * 100) + '%';
            fill.style.width = ((b - a) / span * 100) + '%';
            minLabel.textContent = fa(clean(a));
            maxLabel.textContent = fa(clean(b));
            hidden.value = clean(a) + ';' + clean(b);
        }

        lo.addEventListener('input', paint);
        hi.addEventListener('input', paint);
        lo.addEventListener('change', function () { paint(); doSearch(); });
        hi.addEventListener('change', function () { paint(); doSearch(); });
        paint();
    })();

</script>
