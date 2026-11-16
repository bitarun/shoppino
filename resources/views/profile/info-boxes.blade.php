@php
    $name = explode('-', $user->name);
    $fName = $name[0] ?? '';
    $lName = $name[1] ?? '';
    $infoRows = [
        ['نام و نام خانوادگی', trim($fName.' '.$lName)],
        ['آدرس الکترونیک', $user->email, true],
        ['کدملی', engToPersian($user->national_code)],
        ['شماره تلفن ثابت', engToPersian($user->area_code.'-'.$user->phone)],
        ['شماره تلفن همراه', engToPersian($user->mobile)],
        ['تاریخ تولد', $user->dob ? engToPersian(jdate($user->dob)->format('Y/m/d')) : ''],
        ['جنسیت', $user->sex == 'female' ? 'زن' : ($user->sex == 'male' ? 'مرد' : '')],
        ['دریافت خبرنامه', $user->newsletter == 1 ? 'بله' : 'خیر'],
        ['شماره کارت', engToPersian($user->credit_card)],
    ];
    $stats = [
        ['تعداد کل سفارشات', $ordersCount['count']],
        ['سفارشات پرداخت شده', $ordersCount['paid']],
        ['سفارشات در حال پردازش', $ordersCount['processing']],
        ['سفارشات ارسال شده', $ordersCount['posted']],
        ['سفارشات انصراف داده شده', $ordersCount['canceled']],
        ['کل دیجی بن دریافتی', digibonsCount()['count']],
        ['کل دیجی بن مصرفی', digibonsCount()['used']],
        ['کل دیجی بن باطل شده', digibonsCount()['expired']],
        ['دیجی بن مانده قابل مصرف', digibonsCount()['usable']],
        ['تعداد نظرات ارسال شده', $commentsCount],
        ['تعداد نقدهای ارسال شده', 0],
        ['تعداد پیغام های خوانده نشده', $unreadMessages],
    ];
@endphp

<div class="grid items-start gap-6 lg:grid-cols-12">

    <section class="information-box sp-card p-5 sm:p-6 lg:col-span-7">

        <div class="header flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="grid h-12 w-12 place-items-center rounded-full bg-brand-100 text-lg font-black text-brand-700">{{ mb_substr($fName, 0, 1) }}</span>
                <div>
                    <h2 class="font-black text-ink-900">اطلاعات کاربر</h2>
                    <p class="text-xs text-ink-500">اطلاعات مشتری حقیقی</p>
                </div>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('profile.edit' , $user) }}" class="edit sp-btn-ghost !px-4 !py-2"><x-icon name="pencil" class="h-4 w-4"/>ویرایش اطلاعات</a>
                <a href="{{ route('profile.change-password' , $user) }}" class="password sp-btn bg-ink-100 !px-4 !py-2 text-ink-700 hover:bg-ink-200"><x-icon name="lock" class="h-4 w-4"/>تغییر رمز عبور</a>
            </div>
        </div>

        <dl class="user-info mt-5 grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2">
            @foreach($infoRows as $row)
                <div class="flex flex-wrap items-baseline gap-2 border-b border-ink-100 pb-2">
                    <dt class="property text-ink-500">{{ $row[0] }}:</dt>
                    <dd class="value font-bold text-ink-800 {{ ! empty($row[2]) ? 'dir-ltr' : '' }}">{{ $row[1] }}</dd>
                </div>
            @endforeach
            <div class="flex flex-wrap items-baseline gap-2 sm:col-span-2">
                <dt class="property text-ink-500">محل سکونت:</dt>
                <dd class="value font-bold text-ink-800">{{ $user->address }}</dd>
            </div>
        </dl>

        @php
            // TODO make delete account button
        @endphp
    </section>

    <section class="information-box sp-card p-5 sm:p-6 lg:col-span-5">
        <h2 class="mb-4 flex items-center gap-2 font-black text-ink-900">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="trending-up" class="h-5 w-5"/></span>
            گزارش عملکرد
        </h2>

        <dl class="grid grid-cols-2 gap-3">
            @foreach($stats as $stat)
                <div class="rounded-xl bg-ink-50 px-3 py-2.5">
                    <dd class="value text-lg font-black text-ink-900">{{ engToPersian($stat[1]) }}</dd>
                    <dt class="property text-xs leading-5 text-ink-500">{{ $stat[0] }}</dt>
                </div>
            @endforeach
        </dl>
    </section>

</div>
