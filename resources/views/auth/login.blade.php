<x-guest-layout>

    <h1 class="mb-1 text-xl font-black text-ink-900">ورود به شاپینو</h1>
    <p class="mb-6 text-sm text-ink-500">برای ادامه، وارد حساب کاربری خود شوید.</p>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-bold text-emerald-700">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <label class="sp-label" for="email">پست الکترونیک</label>
            <input id="email" class="sp-input dir-ltr @error('email') sp-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="sp-error"/>
        </div>

        <!-- Password -->
        <div>
            <label class="sp-label" for="password">کلمه عبور</label>
            <div class="relative">
                <input id="password" class="sp-input dir-ltr @error('password') sp-invalid @enderror" style="padding-right:2.75rem;padding-left:1rem" type="password" name="password" required autocomplete="current-password">
                <button type="button" style="right:.5rem" class="absolute top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-lg text-ink-400 hover:text-brand-700" onclick="togglePassword(this)" aria-label="نمایش کلمه عبور"><x-icon name="eye" class="h-5 w-5"/></button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="sp-error"/>
        </div>

        <!-- Remember Me -->
        <label for="remember_me" class="flex cursor-pointer items-center gap-2 text-sm text-ink-600">
            <input id="remember_me" type="checkbox" class="h-4 w-4 accent-brand-600" name="remember">
            مرا به خاطر بسپار
        </label>

        <!-- Google Recaptcha -->
        @recaptcha
        <x-input-error :messages="$errors->get('g-recaptcha-response')" class="sp-error"/>

        <button type="submit" class="sp-btn-primary w-full">ورود</button>

        @if (Route::has('password.request'))
            <a class="block text-center text-sm font-bold text-brand-700 hover:text-brand-800" href="{{ route('password.request') }}">رمز عبور خود را فراموش کرده‌اید؟</a>
        @endif

        <div class="flex items-center gap-3 text-xs text-ink-400"><span class="h-px flex-1 bg-ink-200"></span>یا<span class="h-px flex-1 bg-ink-200"></span></div>

        <a href="{{ route('auth.google') }}" class="block">
            <img class="google-button mx-auto w-48" src="/images/google-signin.png" alt="ورود با گوگل">
        </a>

        <p class="text-center text-sm text-ink-500">حساب کاربری ندارید؟ <a href="{{ route('register') }}" class="font-bold text-brand-700">ثبت نام در شاپینو</a></p>
    </form>

    <script>
        function togglePassword(button) {
            var input = button.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</x-guest-layout>
