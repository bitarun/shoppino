@component('admin.layouts.content')

    <div class="adm-page-head">
        <div>
            <h1 class="adm-page-title">تنظیمات سایت</h1>
            <small class="text-muted">مدیریت رنگ اصلی سایت، هزینه ارسال، تب پیش‌فرض محصول و اطلاعات تماس</small>
        </div>

        <form id="reset-settings-form" action="{{ route('admin.setting.reset') }}" method="POST" class="m-0">
            @csrf
            <button type="button" onclick="confirmResetSettings();" class="btn btn-outline-danger">
                <i class="fa fa-undo ml-1"></i>
                بازگرداندن تنظیمات به پیش‌فرض
            </button>
        </form>
    </div>

    @include('layouts.errors')

    <div class="row">
        <div class="col-12 col-xl-9">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">پیکربندی عمومی فروشگاه</h3>
                </div>

                <form action="{{ route('admin.setting.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div class="row">

                            {{-- ۱. رنگ اصلی سایت --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="brand_color" class="d-block font-weight-bold mb-2">
                                    رنگ اصلی سایت <span class="req">*</span>
                                </label>
                                <div class="d-flex align-items-center" style="gap: 10px;">
                                    <input type="color"
                                           id="brand_color_picker"
                                           value="{{ old('brand_color', $data['brand_color']) }}"
                                           oninput="var v = this.value.toLowerCase(); document.getElementById('brand_color').value = v; document.getElementById('brand_color_code').textContent = v;"
                                           style="width: 48px; height: 42px; padding: 2px; border: 1px solid #dfe2ec; border-radius: 10px; cursor: pointer; background: #fff; flex: none;">
                                    <input type="text"
                                           name="brand_color"
                                           id="brand_color"
                                           dir="ltr"
                                           maxlength="7"
                                           value="{{ old('brand_color', $data['brand_color']) }}"
                                           oninput="var v = this.value.trim().toLowerCase(); if(/^#[0-9a-f]{6}$/.test(v)){ document.getElementById('brand_color_picker').value = v; document.getElementById('brand_color_code').textContent = v; }"
                                           class="form-control @error('brand_color') is-invalid @enderror"
                                           style="max-width: 140px; font-weight: 700;">
                                    <span id="brand_color_code"
                                          dir="ltr"
                                          style="font-size: 12px; font-weight: 700; padding: 6px 10px; border-radius: 8px; background: #f7f8fb; border: 1px solid #eef0f6; color: #363c52;">
                                        {{ old('brand_color', $data['brand_color']) }}
                                    </span>
                                </div>
                                <small class="form-text text-muted mt-2">
                                    رنگ انتخابی روی دکمه‌ها، منوها، اسلایدر شگفت‌انگیزها، تب‌ها و کل پنل مدیریت همراه با طیف روشن و تیره اعمال می‌شود.
                                </small>
                                @error('brand_color')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ۲. هزینه ارسال --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="post_price" class="d-block font-weight-bold mb-2">
                                    هزینه ارسال (تومان) <span class="req">*</span>
                                </label>
                                <input type="number"
                                       name="post_price"
                                       id="post_price"
                                       dir="ltr"
                                       min="0"
                                       step="1000"
                                       value="{{ old('post_price', $data['post_price']) }}"
                                       class="form-control @error('post_price') is-invalid @enderror">
                                <small class="form-text text-muted mt-2">
                                    در سبد خرید، مراحل پرداخت و محاسبه مبلغ کل سفارش لحاظ می‌شود (۰ یعنی ارسال رایگان).
                                </small>
                                @error('post_price')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ۳. تب پیش‌فرض صفحه محصول --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="product_active_tab" class="d-block font-weight-bold mb-2">
                                    تب پیش‌فرض صفحه محصول <span class="req">*</span>
                                </label>
                                @php $currentTab = (string) old('product_active_tab', $data['product_active_tab']); @endphp
                                <select name="product_active_tab"
                                        id="product_active_tab"
                                        class="form-control @error('product_active_tab') is-invalid @enderror">
                                    <option value="technical" @selected($currentTab === 'technical' || $currentTab === '1')>مشخصات</option>
                                    <option value="review" @selected($currentTab === 'review' || $currentTab === '0')>نقد و بررسی تخصصی</option>
                                    <option value="comments" @selected($currentTab === 'comments' || $currentTab === '2')>نظرات کاربران</option>
                                    <option value="questions" @selected($currentTab === 'questions' || $currentTab === '3')>پرسش و پاسخ</option>
                                </select>
                                <small class="form-text text-muted mt-2">
                                    هنگام ورود به صفحه هر محصول، این تب به‌صورت پیش‌فرض باز و بارگذاری می‌شود.
                                </small>
                                @error('product_active_tab')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ۴. شماره تماس اول --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="phone_number_1" class="d-block font-weight-bold mb-2">
                                    شماره تماس اول
                                </label>
                                <input type="text"
                                       name="phone_number_1"
                                       id="phone_number_1"
                                       dir="ltr"
                                       maxlength="30"
                                       value="{{ old('phone_number_1', $data['phone_number_1']) }}"
                                       class="form-control @error('phone_number_1') is-invalid @enderror">
                                <small class="form-text text-muted mt-2">
                                    شماره تماس اصلی فروشگاه یا پشتیبانی.
                                </small>
                                @error('phone_number_1')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ۵. شماره تماس دوم --}}
                            <div class="col-12 col-md-6 mb-4">
                                <label for="phone_number_2" class="d-block font-weight-bold mb-2">
                                    شماره تماس دوم
                                </label>
                                <input type="text"
                                       name="phone_number_2"
                                       id="phone_number_2"
                                       dir="ltr"
                                       maxlength="30"
                                       value="{{ old('phone_number_2', $data['phone_number_2']) }}"
                                       class="form-control @error('phone_number_2') is-invalid @enderror">
                                <small class="form-text text-muted mt-2">
                                    شماره تماس دوم یا داخلی پشتیبانی (در صورت نیاز).
                                </small>
                                @error('phone_number_2')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- ۶. آدرس ایمیل --}}
                            <div class="col-12 col-md-6 mb-2">
                                <label for="email_address" class="d-block font-weight-bold mb-2">
                                    آدرس ایمیل
                                </label>
                                <input type="email"
                                       name="email_address"
                                       id="email_address"
                                       dir="ltr"
                                       maxlength="150"
                                       value="{{ old('email_address', $data['email_address']) }}"
                                       class="form-control @error('email_address') is-invalid @enderror">
                                <small class="form-text text-muted mt-2">
                                    ایمیل رسمی ارتباط با فروشگاه یا پشتیبانی.
                                </small>
                                @error('email_address')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end" style="background: #fff; border-top: 1px solid #eef0f6; padding: 14px 20px;">
                        <button type="submit" class="btn btn-primary">ذخیره تنظیمات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function confirmResetSettings() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'بازگرداندن تنظیمات به پیش‌فرض',
                    text: 'تمامی تنظیمات سفارشی حذف شده و ظاهر و تنظیمات سایت دقیقاً به حالت پیش‌فرض اولیه برمی‌گردد. ادامه می‌دهید؟',
                    showCancelButton: true,
                    confirmButtonText: 'بله، برگردان به پیش‌فرض',
                    cancelButtonText: 'انصراف'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        document.getElementById('reset-settings-form').submit();
                    }
                });
            } else if (confirm('تمامی تنظیمات به حالت پیش‌فرض اولیه برگردد؟')) {
                document.getElementById('reset-settings-form').submit();
            }
        }
    </script>

@endcomponent
