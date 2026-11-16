@component('layouts.content')

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            <x-buy-steps :step="4"/>

            <div id="buy-step4" class="mx-auto max-w-4xl space-y-6">

                {{-- Discount code --}}
                <section>
                    <h2 class="head mb-4 flex items-center gap-2 text-lg font-black text-ink-900">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="percent" class="h-5 w-5"/></span>
                        کد تخفیف
                    </h2>

                    <div class="digibon sp-card grid gap-4 p-4 sm:p-5 md:grid-cols-12 md:items-center">
                        <div class="md:col-span-6">
                            <p class="font-bold text-ink-900">کد تخفیف شاپینو دارم</p>
                            <span class="text mt-1 block text-xs leading-6 text-ink-500">اگر مایل هستید از کد تخفیف شاپینو استفاده کنید، کافیست کد آن را وارد کرده و با انتخاب دکمه ثبت مبلغ آن از هزینه قابل پرداخت شما کسر می شود:</span>
                        </div>
                        <div class="md:col-span-4">
                            <input class="discount-code sp-input" name="code" placeholder="کد تخفیف" autocomplete="off">
                            <p class="code-status true sp-ok mt-1 text-xs font-bold text-emerald-600"></p>
                            <p class="code-status false sp-error"></p>
                        </div>
                        <div class="md:col-span-2">
                            <button type="button" class="sp-btn-primary w-full" onclick="checkCode();">ثبت کد</button>
                        </div>
                    </div>
                </section>

                {{-- Gift card --}}
                <section>
                    <h2 class="head mb-4 flex items-center gap-2 text-lg font-black text-ink-900">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="gift" class="h-5 w-5"/></span>
                        کارت هدیه
                    </h2>

                    <div class="digibon sp-card grid gap-4 p-4 sm:p-5 md:grid-cols-12 md:items-center">
                        <div class="md:col-span-6">
                            <p class="font-bold text-ink-900">کارت هدیه شاپینو دارم</p>
                            <span class="text mt-1 block text-xs leading-6 text-ink-500">اگر مایل هستید از کارت هدیه شاپینو استفاده کنید، کافیست کد آن را وارد کرده و با انتخاب دکمه ثبت مبلغ آن از هزینه قابل پرداخت شما کسر می شود:</span>
                        </div>
                        <div class="md:col-span-4">
                            <input class="sp-input" placeholder="کد کارت هدیه">
                        </div>
                        <div class="md:col-span-2">
                            <button type="button" class="sp-btn-ghost w-full">ثبت کارت</button>
                        </div>
                    </div>
                </section>

                {{-- Total --}}
                <div class="pay-total flex items-center justify-between gap-3 rounded-2xl bg-gradient-to-l from-brand-600 to-brand-800 px-5 py-4 text-white shadow-lift">
                    <div class="font-bold">مبلغ قابل پرداخت</div>
                    <div class="flex items-baseline gap-2">
                        <p id="final-price" class="text-2xl font-black"
                           data-amount="{{ \Cart::totalAmount() + getSetting('post_price') }}">{{ number_format(\Cart::totalAmount() + getSetting('post_price')) }}</p>
                        <span class="text-sm">تومان</span>
                    </div>
                </div>

                {{-- Payment way --}}
                <section>
                    <h2 class="head mb-4 flex items-center gap-2 text-lg font-black text-ink-900">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="credit-card" class="h-5 w-5"/></span>
                        شیوه پرداخت
                    </h2>

                    <div class="space-y-3">

                        <div class="pay-way active sp-card flex gap-4 p-4 ring-2 ring-transparent transition sm:p-5">
                            <button type="button" class="online-pay act mt-1 grid h-6 w-6 shrink-0 place-items-center rounded-full ring-2 ring-ink-300" onclick="chooseOnlinePay();" aria-label="پرداخت اینترنتی">
                                <span class="payment h-3 w-3 rounded-full bg-brand-600 opacity-0 transition"></span>
                            </button>

                            <div class="min-w-0 flex-1">
                                <p class="title flex items-center gap-2 font-black text-ink-900"><x-icon name="credit-card" class="h-5 w-5 text-brand-500"/>پرداخت اینترنتی</p>

                                <ul class="pay-choose mt-3 grid gap-2 sm:grid-cols-2">
                                    <li class="bank-li active pay-g cursor-pointer rounded-xl bg-ink-50 p-3 text-sm font-bold text-ink-700 ring-2 ring-transparent transition" onclick="choosePaymentDriver(this);" data-name="saman">
                                        درگاه پرداخت اینترنتی بانک سامان
                                    </li>
                                    <li class="bank-li pay-g cursor-pointer rounded-xl bg-ink-50 p-3 text-sm font-bold text-ink-700 ring-2 ring-transparent transition" onclick="choosePaymentDriver(this);" data-name="zarrinpal">
                                        درگاه پرداخت اینترنتی زرین پال
                                    </li>
                                </ul>

                                <p class="mt-3 text-xs text-sun-600">با پرداخت از درگاه سامان برنده جوایز ارزنده آن باشید</p>
                            </div>
                        </div>

                        <div class="pay-way pay-g sp-card flex gap-4 p-4 ring-2 ring-transparent transition sm:p-5" data-name="cash">
                            <button type="button" class="cash-pay act mt-1 grid h-6 w-6 shrink-0 place-items-center rounded-full ring-2 ring-ink-300" onclick="chooseCashPay();" aria-label="پرداخت در محل">
                                <span class="payment h-3 w-3 rounded-full bg-brand-600 opacity-0 transition"></span>
                            </button>

                            <div class="min-w-0 flex-1">
                                <p class="title flex items-center gap-2 font-black text-ink-900"><x-icon name="banknote" class="h-5 w-5 text-brand-500"/>پرداخت در محل</p>
                                <span class="mt-1 block text-sm text-ink-500">شما می‌توانید بعد از دریافت سفارش خود اقدام به پرداخت هزینه ی آن کنید.</span>
                            </div>
                        </div>

                    </div>
                </section>

                <div class="buttons space-y-4">

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('cart-review') }}" class="sp-btn bg-ink-100 text-ink-700 hover:bg-ink-200">
                            <x-icon name="arrow-right" class="h-4 w-4"/>
                            بازگشت
                        </a>

                        <form action="{{ route('payment.order') }}" method="post" id="order-reg">
                            @csrf
                            <button type="button" id="pay-button" class="sp-btn-primary" onclick="submitOrder(this);">
                                پرداخت و تکمیل خرید
                                <x-icon name="arrow-left" class="h-4 w-4"/>
                            </button>
                        </form>
                    </div>

                    <p class="agree text-center text-xs leading-6 text-ink-500">
                        با انتخاب دکمه (پرداخت و تکمیل خرید) موافقت خود را با
                        <a class="font-bold text-brand-700">شرایط و قوانین</a>
                        مربوط به ثبت و رویه های پردازش سفارشات شاپینو، اعلام نموده اید.
                    </p>

                </div>

            </div>

        </main>
    </div>

    <style>
        .sp .pay-way.active { box-shadow: 0 0 0 2px #6844f0; }
        .sp .pay-way.active > button .payment { opacity: 1; }
        .sp .pay-way.active > button { box-shadow: 0 0 0 2px #6844f0; background: #f3f1ff; }
        .sp .bank-li.active { background: #f3f1ff; color: #5a35d6; box-shadow: 0 0 0 2px #6844f0; }
        .sp .code-status:empty { display: none; }
        .sp .discount-code.true { box-shadow: 0 0 0 2px #34d399; }
        .sp .discount-code.false { box-shadow: 0 0 0 2px #fb7185; }
    </style>

    <script>

        function faDigits(value) {
            return String(value).replace(/\d/g, function (d) {
                return '۰۱۲۳۴۵۶۷۸۹'[d];
            });
        }

        /*Check Discount Code and add it to Cart Final Price*/
        function checkCode() {

            var codeInput = $('.discount-code');
            var code = $.trim(codeInput.val());
            var finalPrice = $('#final-price');

            if (!code) {
                codeInput.removeClass('true').addClass('false');
                $('.code-status.true').text('');
                $('.code-status.false').text('لطفاً کد تخفیف را وارد کنید.');
                return;
            }

            $.post('/orders/check-code', {'code': code}, function (msg) {
                if (msg['status'] === 'قابل استفاده') {
                    codeInput.removeClass('false').addClass('true');
                    $('.code-status.false').text('');
                    $('.code-status.true').text('کد تخفیف با موفقیت اعمال شد.');

                    var finalPriceWithCode = finalPrice.data('amount') - msg['amount'];
                    finalPrice.text(faDigits(itpro(finalPriceWithCode)));

                } else {
                    codeInput.removeClass('true').addClass('false');
                    $('.code-status.true').text('');
                    $('.code-status.false').text('کد تخفیف وارد شده، ' + msg['status'] + ' است.');

                    finalPrice.text(faDigits(itpro(finalPrice.data('amount'))));
                }
            }).fail(function () {
                codeInput.removeClass('true').addClass('false');
                $('.code-status.false').text('بررسی کد تخفیف انجام نشد. لطفاً دوباره تلاش کنید.');
            });
        }

        var payWay = $('.pay-way');
        var bank = $('.bank-li');
        var onlinePay = $('.online-pay.act').closest('.pay-way');
        var cashPay = $('.cash-pay.act').closest('.pay-way');


        function chooseOnlinePay() {
            onlinePay.addClass('active');
            cashPay.removeClass('active');
            bank.removeClass('active');
            bank.eq(0).addClass('active');
        }

        function chooseCashPay() {
            cashPay.addClass('active');
            onlinePay.removeClass('active');
            bank.removeClass('active');
        }

        function choosePaymentDriver(tag) {
            onlinePay.addClass('active');
            cashPay.removeClass('active');
            bank.removeClass('active');
            $(tag).addClass('active');
        }


        /*Save the chosen gateway first, and only then submit the order (so the server never sees an old choice)*/
        function submitOrder(button) {

            var payGateway = $('.pay-g.active').data('name');

            if (!payGateway) {
                Swal.fire({icon: 'error', title: 'شیوه پرداخت انتخاب نشده', text: 'لطفاً یکی از شیوه‌های پرداخت را انتخاب کنید.', confirmButtonText: 'باشه'});
                return;
            }

            $(button).prop('disabled', true).addClass('opacity-60');

            $.ajax({
                type: 'POST',
                data: {payGateway: payGateway},
                url: '/orders/order-amount',
            }).done(function () {
                $('#order-reg').submit();
            }).fail(function () {
                $(button).prop('disabled', false).removeClass('opacity-60');
                Swal.fire({icon: 'error', title: 'خطا', text: 'ثبت شیوه پرداخت انجام نشد. لطفاً دوباره تلاش کنید.', confirmButtonText: 'باشه'});
            });
        }

    </script>
@endcomponent
