<div class="sp">
<footer class="mt-16 bg-ink-900 text-ink-300">

    <div class="border-b border-white/10">
        <div class="container grid gap-6 py-8 md:grid-cols-3">
            <div class="flex items-center gap-4">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-white/10 text-brand-300"><x-icon name="headphones" class="h-6 w-6"/></span>
                <p class="font-bold text-white">۷ روز هفته، ۲۴ ساعته پاسخگوی شما هستیم.</p>
            </div>
            <a class="flex items-center gap-3 text-sm hover:text-white">
                <x-icon name="mail" class="h-5 w-5 text-brand-300"/>
                <span class="dir-ltr">{{ getSetting('email_address') }}</span>
            </a>
            <a class="flex items-center gap-3 text-sm hover:text-white">
                <x-icon name="phone" class="h-5 w-5 text-brand-300"/>
                <span class="dir-ltr">{{ engToPersian('021-'.getSetting('phone_number_1').' / 021-'.getSetting('phone_number_2')) }}</span>
            </a>
        </div>
    </div>

    <div class="container grid gap-10 py-12 md:grid-cols-2 lg:grid-cols-4">
        <div>
            <x-brand-logo dark/>
            <p class="mt-4 text-sm leading-7 text-ink-400">فروشگاه اینترنتی شاپینو؛ خرید مطمئن، قیمت مناسب و ارسال سریع به سراسر کشور.</p>
            <div class="mt-5 flex gap-2">
                <a title="اینستاگرام" class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 transition hover:bg-brand-600 hover:text-white"><x-icon name="instagram" class="h-5 w-5"/></a>
                <a title="تلگرام" class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 transition hover:bg-brand-600 hover:text-white"><x-icon name="send" class="h-5 w-5"/></a>
                <a title="اپلیکیشن" class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 transition hover:bg-brand-600 hover:text-white"><x-icon name="smartphone" class="h-5 w-5"/></a>
            </div>
        </div>

        <div>
            <h3 class="mb-4 font-black text-white">راهنمای خرید از شاپینو</h3>
            <ul class="space-y-2.5 text-sm">
                <li><a class="cursor-pointer hover:text-white">ثبت سفارش</a></li>
                <li><a class="cursor-pointer hover:text-white">رویه‌های ارسال سفارش</a></li>
                <li><a class="cursor-pointer hover:text-white">شیوه‌های پرداخت</a></li>
                <li><a class="cursor-pointer hover:text-white">معرفی بن شاپینو</a></li>
            </ul>
        </div>

        <div>
            <h3 class="mb-4 font-black text-white">خدمات مشتریان</h3>
            <ul class="space-y-2.5 text-sm">
                <li><a class="cursor-pointer hover:text-white">پاسخ به پرسش‌های متداول</a></li>
                <li><a class="cursor-pointer hover:text-white">رویه‌های بازگرداندن کالا</a></li>
                <li><a class="cursor-pointer hover:text-white">شرایط استفاده</a></li>
                <li><a class="cursor-pointer hover:text-white">حریم خصوصی</a></li>
            </ul>
        </div>

        <div>
            <h3 class="mb-4 font-black text-white">اولین نفری که مطلع می‌شود، باشید!</h3>
            <div class="flex overflow-hidden rounded-xl bg-white/10 ring-1 ring-white/10 focus-within:ring-brand-400">
                <input type="text" placeholder="آدرس ایمیل خود را وارد کنید" class="h-11 min-w-0 flex-1 px-4 text-sm text-white placeholder:text-ink-400">
                <span class="grid cursor-pointer place-items-center bg-brand-600 px-4 text-sm font-bold text-white transition hover:bg-brand-500">تایید ایمیل</span>
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container grid gap-x-8 gap-y-8 py-10 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6">
            @foreach(\App\Models\Category::with('children')->where('parent', 0)->get() as $category)
                <div>
                    <h3 class="mb-3 text-sm font-black text-white"><a href="{{ route('category.search', $category->slug) }}" class="hover:text-brand-300">{{ $category->title }}</a></h3>
                    <ul class="space-y-1.5 text-xs">
                        @foreach($category->children as $subCategory)
                            <li><a href="{{ route('category.search', $subCategory->slug) }}" class="hover:text-white">{{ $subCategory->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>

    <div class="border-t border-white/10 py-5 text-center text-xs text-ink-500">
        <div class="container">تمامی حقوق این وب‌سایت متعلق به فروشگاه اینترنتی شاپینو است.</div>
    </div>
</footer>
</div>

<script>

    /* Carousels (product rows) */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-carousel-prev], [data-carousel-next]');
        if (!btn) return;
        var track = btn.closest('[data-carousel]').querySelector('[data-carousel-track]');
        var step = track.clientWidth * 0.85;
        // The page is RTL: the "next" items are on the left.
        track.scrollBy({left: btn.hasAttribute('data-carousel-next') ? -step : step, behavior: 'smooth'});
    });

    //Submit a Form

    function submitForm(formID) {
        $('#' + formID).submit();
    }

    /*Show Password*/

    function showPassword(tag) {
        let input = $(tag).parents('.password').find('#password');
        let eyeSlash = $(tag).parents('.password').find('.fa-eye-slash');
        let eye = $(tag).parents('.password').find('.fa-eye');
        let type = input.attr('type');

        if (type === "password") {
            input.attr('type','text');
            eyeSlash.fadeIn(0);
            eye.fadeOut(0);
        } else {
            input.attr('type','password');
            eyeSlash.fadeOut(0);
            eye.fadeIn(0);
        }
    }

    // Convert English Numbers To Persian in Input
    // How To Use? ->  <input  type="text" id="mobile" name="mobile" onkeyup="toEnglishNumber(this.value,'mobile');">

    function toPersianNumber(strNum, name) {
        var pn = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹"];
        var en = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];

        var cache = strNum;
        for (var i = 0; i < 10; i++) {
            var regex_fa = new RegExp(en[i], 'g');
            cache = cache.replace(regex_fa, pn[i]);
            new RegExp()
        }
        $('#' + name).val(cache);
    }

    // Convert Persian Numbers To English in Input

    function toEnglishNumber(strNum, name) {
        var pn = ["۰", "۱", "۲", "۳", "۴", "۵", "۶", "۷", "۸", "۹"];
        var en = ["0", "1", "2", "3", "4", "5", "6", "7", "8", "9"];

        var cache = strNum;
        for (var i = 0; i < 10; i++) {
            var regex_fa = new RegExp(pn[i], 'g');
            cache = cache.replace(regex_fa, en[i]);
            new RegExp()
        }
        $('#' + name).val(cache);
    }

    /*Check Box*/

    function checkBox(tag, parent) {

        var inputTag = $(tag);
        if (inputTag.is(':checked')) {
            inputTag.parents('.' + parent).find('.check-box').addClass('checked');
        } else {
            inputTag.parents('.' + parent).find('.check-box').removeClass('checked');
        }
    }

    /*Custom Checkbox*/

    function customCheckbox(tag) {
        var thisTag = $(tag);
        if (thisTag.hasClass('active')) {
            thisTag.removeClass('active');
            thisTag.find('input').removeAttr('checked');
        } else {
            thisTag.addClass('active');
            thisTag.find('input').attr('checked', 'checked');
        }
    }

    /*Add Commas to prices*/
    function itpro(Number) {
        Number += '';
        Number = Number.replace(',', '');
        Number = Number.replace(',', '');
        Number = Number.replace(',', '');
        Number = Number.replace(',', '');
        Number = Number.replace(',', '');
        Number = Number.replace(',', '');
        x = Number.split('.');
        y = x[0];
        z = x.length > 1 ? '.' + x[1] : '';
        var rgx = /(\d+)(\d{3})/;
        while (rgx.test(y))
            y = y.replace(rgx, '$1' + ',' + '$2');
        return y + z;
    }

    /* Make Persian all English numbers */
    $(document).ready(function () {
        $('.fa-num').persiaNumber();
    })


    /* Make english numbers to persian Example for input tags when it has an old value */
    function replaceDigits(input) {
        var map = {
            '0': '۰',
            '1': '۱',
            '2': '۲',
            '3': '۳',
            '4': '۴',
            '5': '۵',
            '6': '۶',
            '7': '۷',
            '8': '۸',
            '9': '۹'
        };
        return input.replace(/\d/g, function (match) {
            return map[match];
        });
    }

</script>

</body>
</html>
