@php
    $soldOut = $product->inventory < 1;
    // موجودی به تفکیک رنگ/سایز (فقط برای محصولاتی که ادمین موجودی جدا ثبت کرده)
    $hasVariants = $product->hasVariants();
    $variantMap = [];
    $variantSizes = collect();
    if ($hasVariants) {
        foreach ($product->variants as $variant) {
            $variantMap[(int) $variant->color_id][(int) $variant->size_id] = (int) $variant->inventory;
        }
        $variantSizes = \App\Models\Size::query()
            ->whereIn('id', $product->variants->pluck('size_id')->filter()->unique())
            ->orderBy('sort_order')->get();
    }
    $approvedCount = $product->comments()->where('approved', 1)->count();
    $score = $approvedCount > 0 ? productScore($product->id) : 0;
    $services = [
        ['truck', 'تحویل اکسپرس'],
        ['banknote', 'پرداخت در محل'],
        ['rotate-ccw', '۷ روز ضمانت بازگشت'],
        ['shield-check', 'ضمانت اصل بودن کالا'],
        ['badge-percent', 'تضمین بهترین قیمت'],
    ];
@endphp

<div class="features space-y-5">

    {{-- Title + rating --}}
    <div>
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h1 class="text-xl font-black leading-9 text-ink-900 sm:text-2xl">{{ $product->title }}</h1>
                @if($product->en_title)
                    <p class="dir-ltr mt-1 text-sm text-ink-400">{{ $product->en_title }}</p>
                @endif
            </div>
            @include('product.favorite')
        </div>

        @if($approvedCount > 0)
            <div class="mt-3 flex items-center gap-2 text-sm text-ink-500">
                <span class="inline-flex items-center gap-1 rounded-lg bg-amber-50 px-2 py-1 font-black text-amber-600">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></svg>
                    {{ $score }}
                </span>
                <span>از {{ $approvedCount }} رأی</span>
            </div>
        @endif
    </div>

    {{-- Colors --}}
    @if($product->colors()->count() > 0)
        <div>
            <h4 class="mb-2 text-sm font-black text-ink-800">انتخاب رنگ</h4>
            <ul class="colors flex flex-wrap gap-2" role="radiogroup" aria-label="رنگ">
                @foreach($product->colors as $color)
                    <li data-id="{{ $color->id }}" role="radio" tabindex="0"
                        class="color-item inline-flex cursor-pointer items-center gap-2 rounded-xl border-2 border-ink-200 px-3 py-2 text-sm font-bold text-ink-700 transition hover:border-brand-300">
                        @if($color->hex == '')
                            <span class="h-5 w-5 rounded-full ring-1 ring-ink-200" style="background: conic-gradient(#ef4444, #f59e0b, #22c55e, #3b82f6, #a855f7, #ef4444);"></span>
                        @else
                            <span class="h-5 w-5 rounded-full ring-1 ring-ink-200" style="background-color: #{{ ltrim($color->hex, '#') }};"></span>
                        @endif
                        <p>{{ $color->name }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Sizes --}}
    @if($variantSizes->count() > 0)
        <div>
            <h4 class="mb-2 text-sm font-black text-ink-800">انتخاب سایز</h4>
            <ul class="sizes flex flex-wrap gap-2" role="radiogroup" aria-label="سایز">
                @foreach($variantSizes as $size)
                    <li data-id="{{ $size->id }}" role="radio" tabindex="0"
                        class="size-item inline-flex min-w-[3rem] cursor-pointer items-center justify-center rounded-xl border-2 border-ink-200 px-3 py-2 text-sm font-bold text-ink-700 transition hover:border-brand-300">
                        {{ $size->name }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Price & buy --}}
    <div class="space-y-3 rounded-2xl bg-ink-50 p-4 sm:p-5">

        @if($product->special_time > time())
            @include('product.amazing-offer')
        @endif

        @if($soldOut)
            <div class="flex items-center gap-3 rounded-xl bg-white p-4 ring-1 ring-ink-200">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-ink-100 text-ink-500"><x-icon name="package" class="h-5 w-5"/></span>
                <div>
                    <p class="font-black text-ink-700">ناموجود</p>
                    <p class="text-xs text-ink-500">این کالا در حال حاضر موجود نیست.</p>
                </div>
            </div>
            <p class="flex items-baseline gap-1 text-lg font-black text-ink-400 line-through decoration-1">{{ number_format($product->final_price) }}<span class="text-xs font-medium">تومان</span></p>
        @else
            <div id="buttons" class="flex flex-wrap items-end justify-between gap-4">
                <div class="price-off">
                    @if($product->discount)
                        <div class="price mb-1 flex items-center gap-2">
                            <del class="text-sm text-ink-400">{{ number_format($product->price) }}</del>
                            <span class="rounded-lg bg-sun-500 px-2 py-0.5 text-xs font-black text-white">{{ $product->discount }}٪ تخفیف</span>
                        </div>
                    @endif
                    <p class="text-xs text-ink-500">قیمت برای شما</p>
                    <p class="flex items-baseline gap-1.5 text-3xl font-black text-ink-900"><span class="num">{{ number_format($product->final_price) }}</span><span class="text-sm font-medium text-ink-500">تومان</span></p>
                    @if($product->discount)
                        <p class="mt-1 text-xs font-bold text-emerald-600">{{ number_format($product->discount_amount) }} تومان سود شما از این خرید</p>
                    @endif
                </div>

                <div class="add-to-cart w-full sm:w-auto">
                    <button type="button" onclick="addToCart({{ $product->id }});" class="sp-btn-primary w-full px-8 py-3.5 text-base sm:w-auto">
                        <x-icon name="shopping-cart" class="h-5 w-5"/>
                        افزودن به سبد خرید
                    </button>
                </div>
            </div>

            @if($hasVariants)
                <p id="stock-note" class="items-center gap-1.5 text-sm font-bold text-rose-600" style="display:none;"><x-icon name="triangle-alert" class="h-4 w-4"/><span></span></p>
            @elseif($product->inventory <= 5)
                <p class="flex items-center gap-1.5 text-sm font-bold text-rose-600"><x-icon name="triangle-alert" class="h-4 w-4"/>تنها {{ engToPersian($product->inventory) }} عدد در انبار باقی مانده است</p>
            @endif
        @endif
    </div>

    {{-- Attributes (دسته‌بندی + دلخواه) --}}
    @php
        $specAll = $product->specItems();
    @endphp
    @if($specAll->count())
        <div>
            <h4 class="mb-2 text-sm font-black text-ink-800">ویژگی‌های کالا</h4>
            <ul class="divide-y divide-ink-100 rounded-2xl ring-1 ring-ink-100">
                @foreach($specAll->take(5) as $spec)
                    <li class="flex items-center justify-between gap-4 px-4 py-2.5 text-sm">
                        <p class="text-ink-500">{{ $spec['title'] }}</p>
                        <span class="text-left font-bold text-ink-800">{{ $spec['value'] }}</span>
                    </li>
                @endforeach
            </ul>

            @if($specAll->count() > 5)
                <button type="button" class="show-more mt-2 inline-flex items-center gap-1 text-sm font-bold text-brand-700 hover:text-brand-800" onclick="showMoreAttributes();">
                    مشاهده همه مشخصات
                    <x-icon name="chevron-left" class="h-4 w-4"/>
                </button>
            @endif
        </div>
    @endif

    <div class="flex items-start gap-3 rounded-2xl bg-brand-50 p-4 text-sm text-brand-800">
        <x-icon name="gift" class="mt-0.5 h-5 w-5"/>
        <div>
            <p class="font-black">هدایای همراه این کالا</p>
            <p class="mt-0.5 text-brand-700">سرویس ویژه شاپینو: ۷ روز تضمین تعویض کالا</p>
        </div>
    </div>

    <ul id="service-features" class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-5">
        @foreach($services as $service)
            <li class="flex flex-col items-center gap-1.5 rounded-xl bg-white p-3 text-center text-xs font-bold text-ink-600 ring-1 ring-ink-100">
                <x-icon :name="$service[0]" class="h-6 w-6 text-brand-600"/>
                {{ $service[1] }}
            </li>
        @endforeach
    </ul>

</div>

{{-- Mobile sticky buy bar --}}
<div class="fixed inset-x-0 bottom-0 z-30 border-t border-ink-100 bg-white/95 p-3 shadow-[0_-8px_24px_-12px_rgba(21,24,38,.25)] backdrop-blur lg:hidden">
    <div class="sp">
        <div class="flex items-center justify-between gap-3">
            @if($soldOut)
                <p class="font-black text-ink-500">ناموجود</p>
                <span class="sp-btn bg-ink-100 text-ink-400">اتمام موجودی</span>
            @else
                <p class="flex flex-col leading-6">
                    @if($product->discount)<del class="text-xs text-ink-400">{{ number_format($product->price) }}</del>@endif
                    <span class="text-lg font-black text-ink-900">{{ number_format($product->final_price) }} <span class="text-xs font-medium text-ink-500">تومان</span></span>
                </p>
                <button type="button" onclick="addToCart({{ $product->id }});" class="sp-btn-primary px-6 py-3"><x-icon name="shopping-cart" class="h-5 w-5"/>افزودن به سبد</button>
            @endif
        </div>
    </div>
</div>

<style>
    .sp .color-item.is-active, .sp .size-item.is-active { border-color: #6844f0; background-color: #f3f1ff; color: #5a35d6; }
    .sp .color-item.is-disabled, .sp .size-item.is-disabled { opacity: .4; cursor: not-allowed; text-decoration: line-through; }
    #stock-note { display: flex; }
</style>

<script>

    /* Color / Size Select */

    var VARIANTS = {!! json_encode((object) $variantMap) !!};
    var HAS_VARIANTS = {{ $hasVariants ? 'true' : 'false' }};
    var colorItems = $('.features .colors li');
    var sizeItems = $('.features .sizes li');

    function variantStock(colorID, sizeID) {
        return (VARIANTS[colorID] && VARIANTS[colorID][sizeID]) ? parseInt(VARIANTS[colorID][sizeID], 10) : 0;
    }

    function activeColorID() {
        return parseInt($('.features .colors li.is-active').attr('data-id') || 0, 10);
    }

    function activeSizeID() {
        return parseInt($('.features .sizes li.is-active').attr('data-id') || 0, 10);
    }

    // رنگ‌ها و سایزهای تمام‌شده را غیرفعال می‌کند و هشدار «تنها N عدد» را نشان می‌دهد
    function refreshVariants() {
        if (!HAS_VARIANTS) return;

        var colorID = activeColorID();

        colorItems.each(function () {
            var id = parseInt($(this).attr('data-id'), 10), total = 0;
            $.each(VARIANTS[id] || {}, function (k, v) { total += parseInt(v, 10) || 0; });
            $(this).toggleClass('is-disabled', total < 1).attr('aria-disabled', total < 1 ? 'true' : 'false');
        });

        sizeItems.each(function () {
            var id = parseInt($(this).attr('data-id'), 10);
            var out = variantStock(colorID, id) < 1;
            $(this).toggleClass('is-disabled', out).attr('aria-disabled', out ? 'true' : 'false');
            if (out && $(this).hasClass('is-active')) {
                $(this).removeClass('is-active').attr('aria-checked', 'false');
            }
        });

        var note = $('#stock-note');
        if (sizeItems.length === 0 || activeSizeID() !== 0) {
            var stock = variantStock(colorID, activeSizeID());
            if (stock > 0 && stock <= 5) {
                note.find('span').text('تنها ' + persianJs(String(stock)).englishNumber().toString() + ' عدد در انبار باقی مانده است');
                note.show();
                return;
            }
        }
        note.hide();
    }

    // رنگ پیش‌فرض: اولین رنگی که موجود است
    var firstColor = colorItems.filter(function () {
        var id = parseInt($(this).attr('data-id'), 10), total = 0;
        if (HAS_VARIANTS) { $.each(VARIANTS[id] || {}, function (k, v) { total += parseInt(v, 10) || 0; }); return total > 0; }
        return true;
    }).first();
    firstColor.addClass('is-active').attr('aria-checked', 'true');

    colorItems.on('click keydown', function (e) {
        if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
        if ($(this).hasClass('is-disabled')) return;
        colorItems.removeClass('is-active').attr('aria-checked', 'false');
        $(this).addClass('is-active').attr('aria-checked', 'true');
        refreshVariants();
    });

    sizeItems.on('click keydown', function (e) {
        if (e.type === 'keydown' && e.key !== 'Enter' && e.key !== ' ') return;
        if ($(this).hasClass('is-disabled')) return;
        sizeItems.removeClass('is-active').attr('aria-checked', 'false');
        $(this).addClass('is-active').attr('aria-checked', 'true');
        refreshVariants();
    });

    refreshVariants();

    /*Add Product to Basket*/

    function addToCart(productID) {

        var colorID = $('.features .colors li.is-active').attr('data-id');
        var sizeID = $('.features .sizes li.is-active').attr('data-id');

        if (sizeItems.length > 0 && !sizeID) {
            Swal.fire({icon: 'warning', title: 'سایز را انتخاب کنید', text: 'لطفاً قبل از افزودن به سبد خرید، سایز کالا را انتخاب کنید.', confirmButtonText: 'باشه'});
            return;
        }

        var url = '/cart/put';
        var data = {'product_id': productID, 'color_id': colorID, 'size_id': sizeID};

        $.post(url, data, function (response) {
            $('.shopping-basket').find('.circle').text(persianJs(String(response.count)).englishNumber().toString());

            Swal.fire({
                position: 'top-start',
                icon: 'success',
                title: 'رفت تو سبد خرید!',
                showConfirmButton: false,
                timer: 3000,
            })
        }, 'json').fail(function (xhr) {
            var message = (xhr.responseJSON && xhr.responseJSON.message) || 'افزودن کالا به سبد خرید انجام نشد. لطفاً دوباره تلاش کنید.';

            Swal.fire({
                icon: 'error',
                title: 'امکان افزودن نیست',
                text: message,
                confirmButtonText: 'باشه',
            });
        });
    }

    function showMoreAttributes() {
        $('#tab .technical').trigger('click');
        document.getElementById('tab-section').scrollIntoView({behavior: 'smooth', block: 'start'});
    }

</script>
