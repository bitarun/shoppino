<x-guest-layout>

    <h1 class="mb-1 text-xl font-black text-ink-900">تأیید پست الکترونیک</h1>
    <p class="mb-6 text-sm leading-7 text-ink-500">
        از ثبت نام شما سپاسگزاریم! پیش از شروع، لطفاً با کلیک روی لینکی که برایتان ایمیل شد، پست الکترونیک خود را تأیید کنید. اگر ایمیلی دریافت نکردید، می‌توانیم دوباره برایتان ارسال کنیم.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">
            لینک تأیید جدید به پست الکترونیکی که هنگام ثبت نام وارد کردید ارسال شد.
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="sp-btn-primary">ارسال مجدد ایمیل تأیید</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-bold text-ink-500 hover:text-rose-600">خروج از حساب</button>
        </form>
    </div>
</x-guest-layout>
