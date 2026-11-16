@component('layouts.content')

    <script src="/frotel/ostan.js"></script>
    <script src="/frotel/city.js"></script>

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            <x-buy-steps :step="2"/>

            @include('buystep2.create-address')
            @include('buystep2.edit-address')

            <div id="buy-step2" class="mx-auto max-w-4xl space-y-6">

                <section>
                    <div class="head mb-4 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="flex items-center gap-2 text-lg font-black text-ink-900">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="map-pin" class="h-5 w-5"/></span>
                            انتخاب آدرس
                        </h2>
                        <button type="button" class="sp-btn-ghost" onclick="openCreateAddress();">
                            <x-icon name="plus" class="h-4 w-4"/>
                            افزودن آدرس جدید
                        </button>
                    </div>

                    <div class="space-y-3">
                        @forelse($addresses as $address)

                            @php
                                $name = explode('-', $address->name);
                            @endphp

                            <div data-id="{{ $address->id }}" data-select="{{ $selectedAddress }}"
                                 class="address-table sp-card group flex gap-4 p-4 ring-2 ring-transparent transition sm:p-5 @if($selectedAddress == $address->id) active @endif">

                                <button type="button" class="click-to-active mt-1 grid h-6 w-6 shrink-0 place-items-center rounded-full ring-2 ring-ink-300 transition" onclick="chooseAddress(this);" aria-label="انتخاب این آدرس">
                                    <span class="h-3 w-3 rounded-full bg-brand-600 opacity-0 transition"></span>
                                </button>

                                <div class="min-w-0 flex-1 cursor-pointer" onclick="chooseAddress(this);">
                                    <p class="font-black text-ink-900">{{ ($name[0] ?? '') . ' ' . ($name[1] ?? '') }}</p>
                                    <p class="mt-2 text-sm leading-7 text-ink-700">{{ $address->state_name }}، {{ $address->city_name }} - {{ $address->address }}</p>
                                    <div class="mt-2 flex flex-wrap gap-x-6 gap-y-1 text-xs text-ink-500">
                                        <p>شماره تماس اضطراری: <span class="font-bold text-ink-700">{{ $address->mobile }}</span></p>
                                        <p>شماره تماس ثابت:
                                            <span class="font-bold text-ink-700">
                                                @if($address->phone)
                                                    {{ $address->phone }}-{{ $address->area_code }}
                                                @else
                                                    ثبت نشده
                                                @endif
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                <div class="icons flex shrink-0 flex-col gap-2">
                                    <button type="button" class="grid h-9 w-9 place-items-center rounded-lg bg-ink-50 text-ink-600 hover:bg-brand-50 hover:text-brand-700" aria-label="ویرایش آدرس"
                                            onclick="editAddress({{ $address->id }}); setEditRoute({{ $address->id }});"><x-icon name="pencil" class="h-4 w-4"/></button>

                                    <form class="delete-address" action="{{ route('addresses.destroy', $address->id) }}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid h-9 w-9 place-items-center rounded-lg bg-ink-50 text-ink-600 hover:bg-rose-50 hover:text-rose-600" aria-label="حذف آدرس"><x-icon name="trash-2" class="h-4 w-4"/></button>
                                    </form>
                                </div>

                            </div>
                        @empty
                            <div class="sp-card flex flex-col items-center gap-3 px-6 py-10 text-center">
                                <span class="grid h-14 w-14 place-items-center rounded-full bg-ink-50 text-ink-400"><x-icon name="map-pin" class="h-7 w-7"/></span>
                                <p class="text-sm font-bold text-ink-600">هنوز آدرسی ثبت نکرده‌اید. برای ادامه، یک آدرس جدید اضافه کنید.</p>
                            </div>
                        @endforelse
                    </div>
                </section>

                <section>
                    <h2 class="head mb-4 flex items-center gap-2 text-lg font-black text-ink-900">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="file-text" class="h-5 w-5"/></span>
                        شخص حقوقی هستید؟
                    </h2>
                    <div class="juridical-person sp-card p-4 text-sm leading-7 text-ink-600 sm:p-5">
                        در صورتی که تمایل دارید فاکتور این سفارش به نام شخص حقوقی، ثبت شود، کافی است
                        <a class="font-bold text-brand-700">اطلاعات حقوقی خود را تکمیل/ ویرایش کنید.</a>
                    </div>
                </section>

                <section class="send-factor sp-card p-4 sm:p-5">
                    <p class="font-bold text-ink-900">آیا مایل هستید به همراه این سفارش فاکتور ارسال شود؟</p>

                    <div class="sort mt-3">
                        <ul class="inline-flex gap-1 rounded-xl bg-ink-50 p-1">
                            @php
                                $factorOptions = ['خیر', 'بله'];
                            @endphp
                            @foreach($factorOptions as $key=>$option)
                                <li data-factor="{{ $key }}" onclick="factorSend(this);" class="factor-option cursor-pointer rounded-lg px-6 py-2 text-sm font-bold transition @if($selectedOption == $key) active @endif">
                                    {{ $option }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>

                <div class="buttons flex flex-wrap items-center justify-between gap-3">
                    <a class="sp-btn bg-ink-100 text-ink-700 hover:bg-ink-200" href="{{ route('cart') }}">
                        <x-icon name="arrow-right" class="h-4 w-4"/>
                        بازگشت به سبد خرید
                    </a>

                    <a class="sp-btn-primary" onclick="return goToReview(this, event);" href="{{ route('cart-review') }}">
                        ثبت اطلاعات و ادامه خرید
                        <x-icon name="arrow-left" class="h-4 w-4"/>
                    </a>
                </div>

                <p class="next-level text-center text-xs text-ink-400">مرحله بعد: بازبینی سفارش</p>

            </div>

        </main>
    </div>

    <style>
        .sp .address-table.active { box-shadow: 0 0 0 2px #6844f0; }
        .sp .address-table.active .click-to-active { background: #f3f1ff; box-shadow: 0 0 0 2px #6844f0; }
        .sp .address-table.active .click-to-active span { opacity: 1; }
        .sp .address-table.needs-choice:not(.active) { box-shadow: 0 0 0 2px #fda4af; }
        .sp .factor-option { color: #6c7490; }
        .sp .factor-option.active { background: #fff; color: #5a35d6; box-shadow: 0 1px 3px rgba(21,24,38,.12); }
    </style>

    <script>

        /*Set form action from edit address*/
        function setEditRoute(addressID) {
            $('#edit-address').find('form').attr('action', '/addresses/' + addressID);
        }


        /*Load cities after choosing state & Set State text in hidden input*/
        function loadCity(tag, id, cityID) {
            var i = $(tag).find('option:selected').val();
            var text = $(tag).find('option:selected').text();
            $('#' + id).val(text);
            ldMenu(i, cityID);
        }


        /*Make the Input Numbers Persian*/
        var inputs = ['first-name', 'last-name', 'mobile', 'phone', 'area-code', 'zip-code', 'edit-first-name', 'edit-last-name', 'edit-mobile', 'edit-phone', 'edit-area-code', 'edit-zip-code'];

        for (var i = 0; i < inputs.length; i++) {
            var inputTag = document.getElementById(inputs[i]);
            if (!inputTag) {
                continue;
            }
            inputTag.addEventListener("input", function () {
                var number = this.value;
                var persianNumber = "";

                for (var j = 0; j < number.length; j++) {
                    var charCode = number.charCodeAt(j);
                    if (charCode >= 48 && charCode <= 57) {
                        persianNumber += String.fromCharCode(charCode + 1728);
                    } else {
                        persianNumber += number.charAt(j);
                    }
                }

                this.value = persianNumber;
            });
        }


        /*Address choose*/
        function chooseAddress(tag) {
            $('.address-table').removeClass('active needs-choice');
            $(tag).closest('.address-table').addClass('active');
        }


        function factorSend(tag) {
            $('.sort li').removeClass('active');
            $(tag).addClass('active');
        }


        /*Ask before deleting an address*/
        $('.delete-address').on('submit', function (e) {
            var form = this;
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'حذف آدرس',
                text: 'این آدرس حذف شود؟',
                showCancelButton: true,
                confirmButtonText: 'بله، حذف شود',
                cancelButtonText: 'انصراف',
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });


        /*Close a dialog when clicking on its backdrop*/
        $('dialog').on('click', function (e) {
            if (e.target === this) {
                this.close();
            }
        });


        /*Validate the selection, save it, and only then go to the next step*/
        function goToReview(link, event) {
            event.preventDefault();

            var addressID = $('.address-table.active').data('id');
            var factor = $('.send-factor').find('li.active').data('factor');

            if (!addressID) {
                var message = $('.address-table').length
                    ? 'لطفاً یکی از آدرس‌های خود را برای ارسال سفارش انتخاب کنید.'
                    : 'هنوز آدرسی ثبت نکرده‌اید. ابتدا یک آدرس جدید اضافه کنید.';

                Swal.fire({icon: 'error', title: 'آدرس انتخاب نشده', text: message, confirmButtonText: 'باشه'});
                $('.address-table').addClass('needs-choice');
                return false;
            }

            $.ajax({
                type: 'POST',
                url: '/orders/set-address',
                data: {addressID: addressID, factor: factor},
            }).done(function () {
                window.location.href = link.href;
            }).fail(function (xhr) {
                var text = (xhr.responseJSON && xhr.responseJSON.message) || 'مشکلی پیش آمد. لطفاً دوباره تلاش کنید.';
                Swal.fire({icon: 'error', title: 'خطا', text: text, confirmButtonText: 'باشه'});
            });

            return false;
        }

    </script>

@endcomponent
