<x-guest-layout>

    <h1 class="mb-1 text-xl font-black text-ink-900">فراموشی کلمه عبور</h1>
    <p class="mb-6 text-sm leading-7 text-ink-500">
        پست الکترونیک خود را وارد کنید تا لینک تعیین کلمه عبور جدید برایتان ارسال شود.
    </p>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label class="sp-label" for="email">پست الکترونیک</label>
            <input id="email" class="sp-input dir-ltr @error('email') sp-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus>
            <x-input-error :messages="$errors->get('email')" class="sp-error"/>
        </div>

        <button type="submit" class="sp-btn-primary w-full">ارسال لینک بازیابی</button>

        <a class="block text-center text-sm font-bold text-brand-700" href="{{ route('login') }}">بازگشت به صفحه ورود</a>
    </form>
</x-guest-layout>
