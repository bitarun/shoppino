@component('layouts.content')

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-sm text-ink-500" aria-label="مسیر">
                <a href="{{ route('index') }}" class="inline-flex items-center gap-1 hover:text-brand-700"><x-icon name="home" class="h-4 w-4"/>فروشگاه اینترنتی شاپینو</a>
                <x-icon name="chevron-left" class="h-4 w-4 text-ink-300"/>
                <span class="font-bold text-ink-800">ثبت نام در شاپینو</span>
            </nav>

            <div id="register" class="sp-card mx-auto grid max-w-5xl overflow-hidden lg:grid-cols-5">

                <div class="p-6 sm:p-8 lg:col-span-3">

                    <h2 class="mb-1 text-xl font-black text-ink-900">به شاپینو بپیوندید</h2>
                    <p class="mb-6 text-sm text-ink-500">ساخت حساب کاربری فقط چند لحظه زمان می‌برد.</p>

                    <form id="register-form" method="post" class="space-y-4">
                        @csrf

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="name">
                                <label class="sp-label" for="reg-name">نام</label>
                                <input id="reg-name" class="sp-input @error('name') sp-invalid @enderror" type="text" name="name" value="{{ old('name') }}" required autocomplete="given-name">
                                <x-input-error :messages="$errors->get('name')" class="sp-error"/>
                            </div>

                            <div class="last-name">
                                <label class="sp-label" for="reg-last-name">نام خانوادگی (اختیاری)</label>
                                <input id="reg-last-name" class="sp-input @error('last_name') sp-invalid @enderror" type="text" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name">
                                <x-input-error :messages="$errors->get('last_name')" class="sp-error"/>
                            </div>
                        </div>

                        <div class="email">
                            <label class="sp-label" for="reg-email">پست الکترونیک</label>
                            <input id="reg-email" class="sp-input dir-ltr @error('email') sp-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                            <x-input-error :messages="$errors->get('email')" class="sp-error"/>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="password">
                                <label class="sp-label" for="password">کلمه عبور</label>
                                <div class="relative">
                                    <input id="password" class="sp-input dir-ltr @error('password') sp-invalid @enderror" style="padding-right:2.75rem;padding-left:1rem" type="password" name="password" required autocomplete="new-password">
                                    <button type="button" style="right:.5rem" class="absolute top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-lg text-ink-400 hover:text-brand-700" onclick="showPassword(this);" aria-label="نمایش کلمه عبور"><x-icon name="eye" class="h-5 w-5"/></button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" class="sp-error"/>
                            </div>

                            <div class="password">
                                <label class="sp-label" for="password_confirmation">تکرار کلمه عبور</label>
                                <div class="relative">
                                    <input id="password_confirmation" class="sp-input dir-ltr @error('password_confirmation') sp-invalid @enderror" style="padding-right:2.75rem;padding-left:1rem" type="password" name="password_confirmation" required autocomplete="new-password">
                                    <button type="button" style="right:.5rem" class="absolute top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-lg text-ink-400 hover:text-brand-700" onclick="showPassword(this);" aria-label="نمایش کلمه عبور"><x-icon name="eye" class="h-5 w-5"/></button>
                                </div>
                                <x-input-error :messages="$errors->get('password_confirmation')" class="sp-error"/>
                            </div>
                        </div>

                        <!-- Google Recaptcha -->
                        @recaptcha
                        <x-input-error :messages="$errors->get('g-recaptcha-response')" class="sp-error"/>

                        <div class="terms check1">
                            <label class="flex cursor-pointer items-start gap-2 text-sm leading-7 text-ink-600">
                                <input type="checkbox" checked name="terms" class="mt-2 h-4 w-4 shrink-0 accent-brand-600">
                                <span>
                                    <a class="font-bold text-brand-700">حریم خصوصی</a>
                                    و
                                    <a class="font-bold text-brand-700">شرایط و قوانین</a>
                                    استفاده از سرویس های سایت شاپینو را مطالعه نموده و با کلیه مواردآن موافقم.
                                </span>
                            </label>
                            <x-input-error :messages="$errors->get('terms')" class="sp-error"/>
                        </div>

                        <div class="terms check2">
                            <label class="flex cursor-pointer items-center gap-2 text-sm text-ink-600">
                                <input type="checkbox" name="newsletter" checked class="h-4 w-4 shrink-0 accent-brand-600">
                                خبرنامه شاپینو را برای من ارسال کنید.
                            </label>
                            <x-input-error :messages="$errors->get('newsletter')" class="sp-error"/>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <button type="submit" class="sp-btn-primary">ثبت نام در شاپینو</button>

                            <a href="{{ route('auth.google') }}">
                                <img class="w-44" src="/images/google-signin.png" alt="ورود با گوگل">
                            </a>
                        </div>

                    </form>

                    <p class="mt-6 text-sm text-ink-500">قبلا در شاپینو ثبت نام کرده اید؟ <a href="{{ route('login') }}" class="font-bold text-brand-700">ورود به شاپینو</a></p>
                </div>

                <div class="content-left bg-gradient-to-br from-brand-600 to-brand-800 p-6 text-white sm:p-8 lg:col-span-2">
                    <p class="mb-5 text-lg font-black">مزایای عضویت در شاپینو</p>
                    <ul class="space-y-4 text-sm leading-7">
                        @foreach([
                            ['zap', 'سریع تر و ساده تر خرید کنید'],
                            ['receipt', 'به سادگی سوابق خرید و فعالیت های خود را مدیریت کنید'],
                            ['heart', 'لیست علاقه مندی های خود را بسازید و تغییرات آنها را دنبال کنید'],
                            ['message-circle', 'نقد، بررسی و نظرات خود را با دیگران به اشتراک گذارید'],
                            ['badge-percent', 'در جریان فروش های ویژه و قیمت روز محصولات قرار بگیرید'],
                        ] as $benefit)
                            <li class="flex items-start gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white/15"><x-icon :name="$benefit[0]" class="h-5 w-5"/></span>
                                <span class="pt-1">{{ $benefit[1] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

            </div>

        </main>
    </div>

    <script>
        function showPassword(button) {
            var input = button.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>

@endcomponent
