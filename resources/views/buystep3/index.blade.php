@component('layouts.content')
    @php
        use Modules\Cart\Facade\Cart;
    @endphp

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            <x-buy-steps :step="3"/>

            <div id="buy-step3" class="mx-auto max-w-4xl space-y-6">

                {{-- Products --}}
                <section>
                    <h2 class="head mb-4 flex items-center gap-2 text-lg font-black text-ink-900">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="package" class="h-5 w-5"/></span>
                        بازبینی سفارش
                    </h2>

                    <ul id="product" class="space-y-3">
                        @foreach(Cart::all() as $cart)
                            @php
                                $product = $cart['product'];
                                $color = $cart['color'];
                            @endphp
                            <li class="sp-card p-4 sm:p-5">
                                <div class="flex gap-4">
                                    <a href="{{ route('product', $cart['product_id']) }}" class="image grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-xl bg-ink-50 sm:h-24 sm:w-24">
                                        <img src="/images/products/{{ $cart['product_id'] }}/product-{{ $cart['product_id'] }}_220.jpg" alt="{{ $product['title'] }}" class="h-full w-full object-contain p-1" onerror="this.style.opacity=0">
                                    </a>

                                    <div class="description min-w-0 flex-1">
                                        <p class="persian line-clamp-2 font-bold leading-7 text-ink-900">{{ $product['title'] }}</p>
                                        <p class="english dir-ltr mt-0.5 truncate text-xs text-ink-400">{{ $product['en_title'] }}</p>

                                        @if($color)
                                            <div class="color mt-2 inline-flex items-center gap-2 rounded-lg bg-ink-50 px-2.5 py-1 text-xs font-bold text-ink-600">
                                                <span class="h-4 w-4 rounded-full ring-1 ring-ink-300" style="background-color: #{{ ltrim($color['hex'], '#') }};"></span>
                                                رنگ: {{ $color['name'] }}
                                            </div>
                                        @endif

                                        <p class="mt-2 text-sm text-ink-500">تعداد: <span class="font-black text-ink-900">{{ engToPersian($cart['number']) }}</span></p>
                                    </div>
                                </div>

                                <div class="mt-4 grid gap-2 border-t border-ink-100 pt-4 text-sm sm:grid-cols-2">
                                    <p class="text-ink-500">قیمت واحد: <span class="price font-bold text-ink-700">{{ number_format($product['price']) }}</span> <span class="toman text-xs">تومان</span></p>

                                    @if($product['discount'] == 0)
                                        <p class="text-ink-500 sm:text-end">قیمت کل: <span class="price font-black text-ink-900">{{ number_format($product['price'] * $cart['number']) }}</span> <span class="toman text-xs">تومان</span></p>
                                    @else
                                        <div class="space-y-1 sm:text-end">
                                            <p class="price-box text-ink-500">قیمت کل: <span class="price">{{ number_format($product['price'] * $cart['number']) }}</span> <span class="toman text-xs">تومان</span></p>
                                            <p class="discount-box text-rose-600">(-) تخفیف شگفت انگیز: <span class="price font-bold">{{ number_format(($product['discount_amount']) * $cart['number']) }}</span> <span class="toman text-xs">تومان</span></p>
                                            <p class="final-price text-base font-black text-ink-900"><span class="price">{{ number_format($product['final_price'] * $cart['number']) }}</span> <span class="toman text-xs font-bold">تومان</span></p>
                                        </div>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('cart') }}" class="refresh mt-3 inline-flex items-center gap-1.5 text-sm font-bold text-brand-700 hover:text-brand-800">
                        <x-icon name="pencil" class="h-4 w-4"/>
                        ویرایش سبد خرید
                    </a>
                </section>

                {{-- Bill --}}
                <section>
                    <h2 class="head mb-4 flex items-center gap-2 text-lg font-black text-ink-900">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="receipt" class="h-5 w-5"/></span>
                        خلاصه صورتحساب شما
                    </h2>

                    <dl id="bills" class="sp-card divide-y divide-ink-100 text-sm">
                        <div class="flex items-center justify-between gap-3 p-4">
                            <dt class="title text-ink-600">جمع کل خرید شما:</dt>
                            <dd><span class="price font-bold text-ink-900">{{ number_format($amount) }}</span> <span class="toman text-xs text-ink-500">تومان</span></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 p-4">
                            <dt class="title text-ink-600">هزینه ارسال، بیمه و بسته بندی سفارش:</dt>
                            <dd><span class="price font-bold text-ink-900">{{ number_format(getSetting('post_price')) }}</span> <span class="toman text-xs text-ink-500">تومان</span></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 p-4">
                            <dt class="title text-ink-600">جمع کل تخفیف:</dt>
                            <dd class="text-rose-600"><span class="price font-bold">{{ number_format($discounts) }}</span> <span class="toman text-xs">تومان</span></dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 rounded-b-2xl bg-brand-50 p-4 text-brand-800">
                            <dt class="title font-black">جمع کل قابل پرداخت:</dt>
                            <dd><span class="price add-comma total-price text-lg font-black">{{ number_format($totalAmount) }}</span> <span class="toman text-xs">تومان</span></dd>
                        </div>
                    </dl>
                </section>

                {{-- Shipping info --}}
                <section>
                    <div class="head mb-4 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="flex items-center gap-2 text-lg font-black text-ink-900">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="truck" class="h-5 w-5"/></span>
                            اطلاعات ارسال سفارش:
                        </h2>
                        <a href="{{ route('addresses.index') }}" class="sp-btn-ghost !px-4 !py-2">ویرایش</a>
                    </div>

                    @php
                        $name = explode('-', $address->name);
                    @endphp

                    <ul id="send-info" class="sp-card space-y-3 p-4 text-sm leading-8 text-ink-700 sm:p-5">
                        <li class="flex gap-3"><x-icon name="map-pin" class="mt-1.5 h-5 w-5 text-brand-500"/>
                            <p>این سفارش به <b class="text-ink-900">{{ ($name[0] ?? '').' '.($name[1] ?? '') }}</b> به آدرس <b class="text-ink-900">{{ $address['address'] }}</b> و شماره تماس {{ $address['mobile'] }} تحویل می گردد</p>
                        </li>
                        <li class="flex gap-3"><x-icon name="truck" class="mt-1.5 h-5 w-5 text-brand-500"/>
                            <p>این سفارش از طریق <b class="text-ink-900">پست پیشتاز (هزینه ارسال طبق تعرفه پست)</b> با هزینه <b class="text-ink-900">{{ number_format(getSetting('post_price')) }}</b> تومان به شما تحویل داده خواهد شد.</p>
                        </li>
                    </ul>
                </section>

                <div class="buttons space-y-4">

                    <label class="agree sp-card flex cursor-pointer items-start gap-3 p-4 text-sm leading-7 text-ink-700">
                        <input type="checkbox" id="call-agree" class="mt-1.5 h-4 w-4 shrink-0 accent-brand-600">
                        <p>آماده پاسخگویی به تماس شاپینو در خارج از ساعات اداری از 21:00 تا 23:59 هستم.</p>
                    </label>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <a class="sp-btn bg-ink-100 text-ink-700 hover:bg-ink-200" href="{{ route('addresses.index') }}">
                            <x-icon name="arrow-right" class="h-4 w-4"/>
                            بازگشت
                        </a>

                        <a class="sp-btn-primary" onclick="return shoppinoCall(this, event);" href="{{ route('payment-info') }}">
                            ثبت اطلاعات و ادامه خرید
                            <x-icon name="arrow-left" class="h-4 w-4"/>
                        </a>
                    </div>

                    <p class="next-level text-center text-xs text-ink-400">مرحله بعد: تکمیل اطلاعات پرداخت</p>
                </div>

            </div>

        </main>
    </div>

    <script>

        /*Save the "call me" choice first, then continue to the payment step*/
        function shoppinoCall(link, event) {
            event.preventDefault();

            var data = {'call': $('#call-agree').is(':checked') ? 1 : 0};

            $.ajax({
                type: 'POST',
                url: '/shoppino-call',
                data: data,
            }).always(function () {
                window.location.href = link.href;
            });

            return false;
        }

    </script>
@endcomponent
