<section id="my-digibon" class="hidden">

    <div class="coupon-code flex flex-wrap items-center gap-3 rounded-2xl bg-brand-50 p-4">
        <span class="grid h-10 w-10 place-items-center rounded-xl bg-white text-brand-600"><x-icon name="gift" class="h-5 w-5"/></span>
        <p class="font-bold text-ink-800">کد دریافت دیجی بن:</p>
        <input class="discount-code sp-input max-w-xs flex-1" name="code" autocomplete="off">
        <button type="button" class="sp-btn-primary" onclick="updateDigibon();">ثبت کد</button>
    </div>

    <div class="mt-5 overflow-x-auto">
        <table class="main-table w-full min-w-[44rem] text-sm">
            <thead>
            <tr class="head bg-ink-50 text-xs text-ink-500">
                @foreach(['ردیف', 'کد', 'مبلغ (تومان)', 'تاریخ ثبت', 'تاریخ انقضا', 'اعتبار اولیه', 'اعتبار مصرفی', 'مانده', 'وضعیت'] as $heading)
                    <th class="p-3 text-start font-bold">{{ $heading }}</th>
                @endforeach
            </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
            @forelse($digibons as $digibon)
                @php
                    $credit = $digibon->initial_credit - $digibon->used;
                @endphp
                <tr class="value">
                    <td class="p-3">{{ engToPersian($loop->iteration) }}</td>
                    <td class="p-3 font-bold">{{ $digibon->code }}</td>
                    <td class="p-3">{{ engToPersian(number_format($digibon->amount)) }}</td>
                    <td class="p-3">{{ engToPersian(jdate($digibon->created_at)->format('Y/m/d')) }}</td>
                    <td class="p-3">{{ engToPersian(jdate($digibon->expired_at)->format('Y/m/d')) }}</td>
                    <td class="p-3">{{ engToPersian($digibon->initial_credit) }}</td>
                    <td class="p-3">{{ engToPersian($digibon->used) }}</td>
                    <td class="p-3">{{ engToPersian($credit) }}</td>
                    <td class="p-3 font-bold">{{ digibonStatus($digibon->id) }}</td>
                </tr>
            @empty
                <tr class="profile-empty"><td colspan="9">آیتمی برای نمایش وجود ندارد.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

</section>

<script>

    function updateDigibon() {

        var code = $.trim($('.discount-code').val());

        if (!code) {
            Swal.fire({icon: 'warning', title: 'کد وارد نشده', text: 'لطفاً کد دیجی بن را وارد کنید.', confirmButtonText: 'باشه'});
            return;
        }

        $.post('/profile/update-digibon', {'code': code}, function () {
            window.location = '/profile?activeTab=digibon';
        }).fail(function () {
            Swal.fire({icon: 'error', title: 'خطا', text: 'ثبت کد انجام نشد. لطفاً کد را بررسی کنید و دوباره تلاش کنید.', confirmButtonText: 'باشه'});
        });
    }

</script>
