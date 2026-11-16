<x-guest-layout>

    <h1 class="mb-1 text-xl font-black text-ink-900">تعیین کلمه عبور جدید</h1>
    <p class="mb-6 text-sm text-ink-500">کلمه عبور جدید خود را وارد کنید.</p>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label class="sp-label" for="email">پست الکترونیک</label>
            <input id="email" class="sp-input dir-ltr @error('email') sp-invalid @enderror" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
            <x-input-error :messages="$errors->get('email')" class="sp-error"/>
        </div>

        <!-- Password -->
        <div>
            <label class="sp-label" for="password">کلمه عبور جدید</label>
            <input id="password" class="sp-input dir-ltr @error('password') sp-invalid @enderror" type="password" name="password" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password')" class="sp-error"/>
        </div>

        <!-- Confirm Password -->
        <div>
            <label class="sp-label" for="password_confirmation">تکرار کلمه عبور</label>
            <input id="password_confirmation" class="sp-input dir-ltr @error('password_confirmation') sp-invalid @enderror" type="password" name="password_confirmation" required autocomplete="new-password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="sp-error"/>
        </div>

        <div>
            @recaptcha
            <x-input-error :messages="$errors->get('g-recaptcha-response')" class="sp-error"/>
        </div>

        <button type="submit" class="sp-btn-primary w-full">ثبت کلمه عبور جدید</button>
    </form>
</x-guest-layout>
