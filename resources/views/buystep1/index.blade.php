@component('layouts.content')

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            <x-buy-steps :step="1"/>

            <div class="sp-card mx-auto grid max-w-4xl overflow-hidden md:grid-cols-2">

                <section id="login" class="flex flex-col items-center gap-3 px-6 py-10 text-center sm:px-10">
                    <span class="grid h-16 w-16 place-items-center rounded-2xl bg-brand-50 text-brand-600"><x-icon name="log-in" class="h-8 w-8"/></span>
                    <h2 class="text-lg font-black text-ink-900">عضو شاپینو هستید؟</h2>
                    <p class="text-sm leading-7 text-ink-500">برای تکمیل فرایند خرید خود وارد شوید</p>
                    <a class="sp-btn-primary mt-2 w-full max-w-xs" href="{{ route('login') }}">ورود به شاپینو</a>
                </section>

                <section id="register" class="flex flex-col items-center gap-3 border-t border-ink-100 bg-gradient-to-b from-brand-50/60 to-white px-6 py-10 text-center sm:px-10 md:border-s md:border-t-0">
                    <span class="grid h-16 w-16 place-items-center rounded-2xl bg-white text-brand-600 shadow-soft"><x-icon name="user-round" class="h-8 w-8"/></span>
                    <h2 class="text-lg font-black text-ink-900">تازه وارد هستید؟</h2>
                    <p class="text-sm leading-7 text-ink-500">برای تکمیل فرایند خرید خود ثبت نام کنید</p>
                    <a class="sp-btn-ghost mt-2 w-full max-w-xs" href="{{ route('register') }}">ثبت نام در شاپینو</a>
                    <p class="description mt-2 text-xs leading-6 text-ink-500">
                        با عضویت در شاپینو تجربه متفاوتی از خرید اینترنتی داشته باشید. وضعیت سفارش خود را پیگیری نموده و سوابق خریدتان را مشاهده کنید.
                    </p>
                </section>

            </div>

        </main>
    </div>

@endcomponent
