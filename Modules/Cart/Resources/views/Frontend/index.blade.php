@component('layouts.content')

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            @php $cartCount = \Modules\Cart\Facade\Cart::count(); @endphp

            <div id="shopping-cart" class="{{ $cartCount ? '' : 'hidden' }}">

                <h1 class="mb-5 flex items-center gap-2 text-xl font-black text-ink-900">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="shopping-cart" class="h-5 w-5"/></span>
                    سبد خرید شما در شاپینو
                </h1>

                <div class="grid items-start gap-6 lg:grid-cols-12">

                    <section class="lg:col-span-8">
                        <ul id="product" class="space-y-3">

                            @if($cartCount)
                                @foreach(\Cart::all() as $cart)

                                    @php
                                        $product = \App\Models\Product::query()->where('id', $cart['product_id'])->first();
                                        $color = \App\Models\Color::query()->where('id', $cart['color_id'])->first();
                                        $discountPrice = $product->final_price;
                                        $inventory = $cart['product']['inventory']; // موجودی همان رنگ/سایز
                                        $sizeID = (int) ($cart['size_id'] ?? 0);
                                    @endphp

                                    <li class="cart-row sp-card p-4 sm:p-5">
                                        <div class="flex gap-4">

                                            <a href="{{ route('product', $product->id) }}" class="image grid h-24 w-24 shrink-0 place-items-center overflow-hidden rounded-xl bg-ink-50 sm:h-28 sm:w-28">
                                                <img src="/images/products/{{ $product->id }}/product-{{ $product->id }}_220.jpg" alt="{{ $product->title }}"
                                                     class="h-full w-full object-contain p-1" onerror="this.style.opacity=0">
                                            </a>

                                            <div class="description min-w-0 flex-1">
                                                <a href="{{ route('product', $product->id) }}" class="persian line-clamp-2 font-bold leading-7 text-ink-900 hover:text-brand-700">{{ $product->title }}</a>
                                                <p class="english dir-ltr mt-0.5 truncate text-xs text-ink-400">{{ $product->en_title }}</p>

                                                @if($color || !empty($cart['size']))
                                                    <div class="chips" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:10px;">
                                                        @if($color)
                                                            <span class="color" style="display:inline-flex;align-items:center;gap:6px;height:30px;padding:0 12px;border-radius:9px;font-size:12px;font-weight:700;line-height:1;background:#f3f1ff;color:#5a35d6;">
                                                                <span style="width:14px;height:14px;border-radius:9999px;box-shadow:0 0 0 1px rgba(0,0,0,.25);background-color: #{{ ltrim($color->hex, '#') }}"></span>
                                                                {{ $color->name }}
                                                            </span>
                                                        @endif
                                                        @if(!empty($cart['size']))
                                                            <span class="size" style="display:inline-flex;align-items:center;gap:6px;height:30px;padding:0 12px;border-radius:9px;font-size:12px;font-weight:700;line-height:1;background:#fef3c7;color:#b45309;">
                                                                سایز: {{ $cart['size']['name'] }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                @endif

                                                @if($inventory < 1)
                                                    <p class="mt-2 flex items-start gap-1.5 text-xs font-bold text-rose-600"><x-icon name="triangle-alert" class="mt-0.5 h-4 w-4"/>این کالا ناموجود شده است؛ لطفاً آن را از سبد حذف کنید.</p>
                                                @elseif($cart['number'] > $inventory)
                                                    <p class="mt-2 flex items-start gap-1.5 text-xs font-bold text-rose-600"><x-icon name="triangle-alert" class="mt-0.5 h-4 w-4"/>فقط {{ engToPersian($inventory) }} عدد از این کالا موجود است؛ لطفاً تعداد را کاهش دهید.</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-ink-100 pt-4">

                                            <div class="number inline-flex items-center overflow-hidden rounded-xl ring-1 ring-ink-200">
                                                <button type="button" class="add grid h-10 w-10 place-items-center text-brand-600 hover:bg-brand-50" aria-label="افزایش تعداد"
                                                        onclick="updateNumber(this, {{ $inventory }}, {{ $cart['product_id'] }}, {{ $cart['color_id'] ?: 0 }}, {{ $sizeID }})"><x-icon name="plus" class="h-4 w-4"/></button>
                                                <p class="w-10 text-center font-black text-ink-900">{{ engToPersian($cart['number']) }}</p>
                                                <button type="button" class="reduce grid h-10 w-10 place-items-center text-brand-600 hover:bg-brand-50" aria-label="کاهش تعداد"
                                                        onclick="updateNumber(this, {{ $inventory }}, {{ $cart['product_id'] }}, {{ $cart['color_id'] ?: 0 }}, {{ $sizeID }})"><x-icon name="minus" class="h-4 w-4"/></button>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-sm">
                                                <p class="text-ink-500">قیمت واحد: <span class="price font-bold text-ink-700">{{ engToPersian(number_format($product->price)) }}</span> <span class="toman text-xs">تومان</span></p>
                                                <p class="text-ink-500">جمع (با تخفیف): <span class="price text-base font-black text-ink-900">{{ engToPersian(number_format($discountPrice * $cart['number'])) }}</span> <span class="toman text-xs">تومان</span></p>
                                            </div>

                                            <button type="button" class="remove inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50" onclick="deleteProduct('{{ $cart['id'] }}');">
                                                <x-icon name="trash-2" class="h-4 w-4"/>حذف
                                            </button>
                                        </div>
                                    </li>
                                @endforeach
                            @endif

                        </ul>
                    </section>

                    <aside class="lg:sticky lg:top-40 lg:col-span-4">
                        <div id="final-price" class="sp-card p-5">

                            @php
                                $allTotal = $cartCount ? \Cart::all()->sum(function ($item) {
                                    return $item['product']['price'] * $item['number'];
                                }) : 0;
                                $allPayable = $cartCount ? \Cart::all()->sum(function ($item) {
                                    return ($item['product']['price'] - ($item['product']['price'] * $item['product']['discount'] / 100)) * $item['number'];
                                }) : 0;
                            @endphp

                            <div class="total flex items-center justify-between gap-3 text-sm text-ink-600">
                                <p>جمع کل خرید شما:</p>
                                <p><span class="price font-bold">{{ engToPersian(number_format($allTotal)) }}</span> <span class="toman text-xs">تومان</span></p>
                            </div>

                            <div class="mt-3 flex items-center justify-between gap-3 text-sm text-emerald-700">
                                <p>سود شما از این خرید:</p>
                                <p><span class="saving font-bold">{{ engToPersian(number_format(max(0, $allTotal - $allPayable))) }}</span> <span class="text-xs">تومان</span></p>
                            </div>

                            <div class="payment mt-4 flex items-center justify-between gap-3 rounded-xl bg-brand-50 px-4 py-3 text-brand-800">
                                <p class="text-sm font-bold">مبلغ قابل پرداخت:</p>
                                <p><span class="price text-xl font-black">{{ engToPersian(number_format($allPayable)) }}</span> <span class="toman text-xs">تومان</span></p>
                            </div>

                            <a class="sp-btn-primary mt-5 w-full" href="{{ route('cart-login') }}">
                                انتخاب شیوه ارسال کالاها
                                <x-icon name="arrow-left" class="h-4 w-4"/>
                            </a>

                            <p class="mt-3 text-xs leading-6 text-ink-500">
                                بر اساس مکان تحویل سفارش، امکان افزوده شدن هزینه ارسال به این مبلغ وجود دارد.
                            </p>
                        </div>
                    </aside>

                </div>
            </div>

            <div id="empty-cart" class="{{ $cartCount ? 'hidden' : '' }}">
                <div class="sp-card mx-auto flex max-w-xl flex-col items-center gap-4 px-6 py-14 text-center">
                    <span class="grid h-20 w-20 place-items-center rounded-full bg-brand-50 text-brand-500"><x-icon name="shopping-cart" class="h-10 w-10"/></span>
                    <p class="text-lg font-black text-ink-900">سبد خرید شما خالیست!</p>
                    <p class="text-sm text-ink-500">می‌توانید از میان هزاران کالای شاپینو، محصول مورد نظرتان را پیدا کنید.</p>
                    <a href="{{ route('index') }}" class="sp-btn-primary">بازگشت به فروشگاه</a>
                </div>
            </div>

        </main>
    </div>

    <script>

        function faDigits(value) {
            return String(value).replace(/\d/g, function (d) {
                return '۰۱۲۳۴۵۶۷۸۹'[d];
            });
        }

        function enDigits(value) {
            return String(value).replace(/[۰-۹]/g, function (d) {
                return '۰۱۲۳۴۵۶۷۸۹'.indexOf(d);
            });
        }

        function escapeHtml(text) {
            return $('<div>').text(text == null ? '' : text).html();
        }

        function money(value) {
            return faDigits(itpro(Math.round(value)));
        }

        function icon(name, cls) {
            return '<svg class="' + cls + '"><use href="/images/icons.svg#i-' + name + '"></use></svg>';
        }

        /*Update Number of Product*/
        function updateNumber(tag, inventory, productID, colorID, sizeID) {

            if (typeof (colorID) === "undefined" || colorID === null) {
                colorID = 0;
            }
            if (typeof (sizeID) === "undefined" || sizeID === null) {
                sizeID = 0;
            }

            var button = $(tag);
            var numContainer = button.closest('.number').find('p');
            var number = parseInt(enDigits(numContainer.text()), 10) || 1;
            var newNumber = number;

            if (button.hasClass('add')) {
                if (number >= inventory) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'موجودی کافی نیست',
                        text: 'حداکثر موجودی این کالا ' + faDigits(inventory) + ' عدد است.',
                        confirmButtonText: 'باشه',
                    });
                    return;
                }
                newNumber = number + 1;
            } else {
                if (number < 2) {
                    return;
                }
                newNumber = number - 1;
            }

            var url = '/cart/updateNumber/' + productID + '/' + colorID + '/' + newNumber;
            $.post(url, {size_id: sizeID}, function (msg) {

                createBasketList(msg[0], msg[1], msg[2]);

            }, 'json').fail(function (xhr) {
                var message = (xhr.responseJSON && xhr.responseJSON.message) || 'تغییر تعداد انجام نشد. لطفاً دوباره تلاش کنید.';
                Swal.fire({icon: 'error', title: 'خطا', text: message, confirmButtonText: 'باشه'}).then(function () {
                    window.location.reload();
                });
            });
        }


        /*Delete Product from Basket*/
        function deleteProduct(productID) {
            var url = '/cart/deleteProduct/' + productID;
            $.post(url, {}, function (msg) {

                if (msg[0].length !== 0) {
                    createBasketList(msg[0], msg[1], msg[2]);
                } else {
                    emptyCart();
                }

            }, 'json').fail(function () {
                Swal.fire({icon: 'error', title: 'خطا', text: 'حذف کالا انجام نشد. لطفاً دوباره تلاش کنید.', confirmButtonText: 'باشه'});
            });
        }


        /*Show the empty cart state*/
        function emptyCart() {
            setHeaderCartCount(0);
            $('#shopping-cart').addClass('hidden');
            $('#empty-cart').removeClass('hidden');
        }


        /*Keep the cart counter in the site header in sync*/
        function setHeaderCartCount(count) {
            $('.shopping-basket .circle').text(faDigits(count));
        }


        /*Basket List After Use Ajax*/
        function createBasketList(products, allProductsPrice, allProductsDiscount) {

            var list = $('#product');
            list.html('');

            var totalCount = 0;
            $.each(products, function (index, value) {
                totalCount += parseInt(value['number']) || 0;
            });
            setHeaderCartCount(totalCount);

            $.each(products, function (index, value) {

                var product = value['product'];
                var colorID = value['color_id'] || 0;
                var id = value['product_id'];
                var number = value['number'];
                var price = product['price'];
                var unitFinal = price - (price * product['discount'] / 100);
                var inventory = product['inventory'];
                var basketID = value['id'];
                var warn = '';

                if (inventory < 1) {
                    warn = 'این کالا ناموجود شده است؛ لطفاً آن را از سبد حذف کنید.';
                } else if (number > inventory) {
                    warn = 'فقط ' + faDigits(inventory) + ' عدد از این کالا موجود است؛ لطفاً تعداد را کاهش دهید.';
                }

                var chipStyle = 'display:inline-flex;align-items:center;gap:6px;height:30px;padding:0 12px;border-radius:9px;font-size:12px;font-weight:700;line-height:1;';
                var colorBox = '';
                if (colorID != 0 && value['color']) {
                    var hex = String(value['color']['hex']).replace('#', '');
                    colorBox = '<span class="color" style="' + chipStyle + 'background:#f3f1ff;color:#5a35d6;"><span style="width:14px;height:14px;border-radius:9999px;box-shadow:0 0 0 1px rgba(0,0,0,.25);background-color: #' + escapeHtml(hex) + '"></span>' + escapeHtml(value['color']['name']) + '</span>';
                }

                var sizeBox = '';
                if ((value['size_id'] || 0) != 0 && value['size'] && value['size']['name']) {
                    sizeBox = '<span class="size" style="' + chipStyle + 'background:#fef3c7;color:#b45309;">سایز: ' + escapeHtml(value['size']['name']) + '</span>';
                }
                var chips = (colorBox || sizeBox) ? '<div class="chips" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:10px;">' + colorBox + sizeBox + '</div>' : '';

                var warnBox = warn ? '<p class="mt-2 flex items-start gap-1.5 text-xs font-bold text-rose-600">' + icon('triangle-alert', 'mt-0.5 h-4 w-4') + warn + '</p>' : '';
                var sizeID = value['size_id'] || 0;
                var args = inventory + ', ' + id + ', ' + colorID + ', ' + sizeID;

                list.append(
                    '<li class="cart-row sp-card p-4 sm:p-5"><div class="flex gap-4">' +
                    '<a href="/product/' + id + '" class="image grid h-24 w-24 shrink-0 place-items-center overflow-hidden rounded-xl bg-ink-50 sm:h-28 sm:w-28"><img src="/images/products/' + id + '/product-' + id + '_220.jpg" alt="" class="h-full w-full object-contain p-1" onerror="this.style.opacity=0"></a>' +
                    '<div class="description min-w-0 flex-1"><a href="/product/' + id + '" class="persian line-clamp-2 font-bold leading-7 text-ink-900 hover:text-brand-700">' + escapeHtml(product['title']) + '</a>' +
                    '<p class="english dir-ltr mt-0.5 truncate text-xs text-ink-400">' + escapeHtml(product['en_title']) + '</p>' + chips + warnBox + '</div></div>' +
                    '<div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-ink-100 pt-4">' +
                    '<div class="number inline-flex items-center overflow-hidden rounded-xl ring-1 ring-ink-200">' +
                    '<button type="button" class="add grid h-10 w-10 place-items-center text-brand-600 hover:bg-brand-50" aria-label="افزایش تعداد" onclick="updateNumber(this, ' + args + ')">' + icon('plus', 'h-4 w-4') + '</button>' +
                    '<p class="w-10 text-center font-black text-ink-900">' + faDigits(number) + '</p>' +
                    '<button type="button" class="reduce grid h-10 w-10 place-items-center text-brand-600 hover:bg-brand-50" aria-label="کاهش تعداد" onclick="updateNumber(this, ' + args + ')">' + icon('minus', 'h-4 w-4') + '</button></div>' +
                    '<div class="flex flex-wrap items-center gap-x-6 gap-y-1 text-sm"><p class="text-ink-500">قیمت واحد: <span class="price font-bold text-ink-700">' + money(price) + '</span> <span class="toman text-xs">تومان</span></p>' +
                    '<p class="text-ink-500">جمع (با تخفیف): <span class="price text-base font-black text-ink-900">' + money(unitFinal * number) + '</span> <span class="toman text-xs">تومان</span></p></div>' +
                    '<button type="button" class="remove inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-bold text-rose-600 hover:bg-rose-50" onclick="deleteProduct(\'' + String(basketID).replace(/[^\w.-]/g, '') + '\');">' + icon('trash-2', 'h-4 w-4') + 'حذف</button></div></li>'
                );
            });

            $('#final-price .total .price').text(money(allProductsPrice));
            $('#final-price .payment .price').text(money(allProductsDiscount));
            $('#final-price .saving').text(money(Math.max(0, allProductsPrice - allProductsDiscount)));
        }

    </script>

@endcomponent
