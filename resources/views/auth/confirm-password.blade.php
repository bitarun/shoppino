<x-guest-layout>

    <h1 class="mb-1 text-xl font-black text-ink-900">تأیید کلمه عبور</h1>
    <p class="mb-6 text-sm leading-7 text-ink-500">این بخش امن است. لطفاً پیش از ادامه، کلمه عبور خود را تأیید کنید.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <label class="sp-label" for="password">کلمه عبور</label>
            <input id="password" class="sp-input dir-ltr @error('password') sp-invalid @enderror" type="password" name="password" required autocomplete="current-password">
            <x-input-error :messages="$errors->get('password')" class="sp-error"/>
        </div>

        <button type="submit" class="sp-btn-primary w-full">تأیید</button>

        @if (Route::has('password.request'))
            <a class="block text-center text-sm font-bold text-brand-700" href="{{ route('password.request') }}">رمز عبور خود را فراموش کرده‌اید؟</a>
        @endif
    </form>
</x-guest-layout>
