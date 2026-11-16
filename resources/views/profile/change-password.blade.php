@component('layouts.content')

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            <form action="{{ route('password.update') }}" method="post" id="pass-form" class="sp-card mx-auto max-w-lg p-5 sm:p-8">
                @csrf
                @method('put')

                <h3 class="mb-1 text-xl font-black text-ink-900">تغییر رمز عبور پنل کاربری</h3>
                <p class="mb-6 text-sm text-ink-500">برای امنیت بیشتر، رمز عبوری قوی و منحصربه‌فرد انتخاب کنید.</p>

                @include('layouts.errors')

                <div id="main-content" class="space-y-4">

                    <div>
                        <label class="sp-label" for="current_password">رمز عبور فعلی</label>
                        <input id="current_password" class="sp-input dir-ltr" type="password" name="current_password" autocomplete="current-password">
                    </div>

                    <div>
                        <label class="sp-label" for="new_password">رمز عبور جدید</label>
                        <input id="new_password" class="sp-input dir-ltr" type="password" name="password" autocomplete="new-password">
                    </div>

                    <div>
                        <label class="sp-label" for="new_password_confirmation">تکرار رمز عبور جدید</label>
                        <input id="new_password_confirmation" class="sp-input dir-ltr" type="password" name="password_confirmation" autocomplete="new-password">
                    </div>

                </div>

                <div class="button mt-6 flex justify-end gap-2">
                    <a href="{{ route('profile') }}" class="sp-btn bg-ink-100 text-ink-700 hover:bg-ink-200">انصراف</a>
                    <button type="submit" class="sp-btn-primary">ثبت اطلاعات</button>
                </div>

            </form>

        </main>
    </div>
@endcomponent
