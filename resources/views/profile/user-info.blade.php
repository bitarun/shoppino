@component('layouts.content')

    @php
        $name = explode('-' , $user->name);
        $fName = $name[0] ?? '';
        $lName = $name[1] ?? '';

        $jalaliBirth = jdate($user->dob)->format('Y-m-d');
        $dob = explode('-' , $jalaliBirth);
        $birthYear = $dob[0] ?? null;
        $birthMonth = $dob[1] ?? null;
        $birthDay = $dob[2] ?? null;

        $monthes = [1 => 'فروردین', 2 => 'اردیبهشت', 3 => 'خرداد', 4 => 'تیر', 5 => 'مرداد', 6 => 'شهریور', 7 => 'مهر', 8 => 'آبان', 9 => 'آذر', 10 => 'دی', 11 => 'بهمن', 12 => 'اسفند'];
        $thisYear = jdate()->format('Y');
        $twoYearsAgo = $thisYear - 2;
    @endphp

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            <form action="{{ route('profile.update' , $user) }}" method="post" id="info-form" class="sp-card mx-auto max-w-3xl p-5 sm:p-8">
                @csrf
                @method('patch')

                <h3 class="mb-1 text-xl font-black text-ink-900">ثبت اطلاعات شناسایی</h3>
                <p class="mb-6 text-sm text-ink-500">اطلاعات خود را بررسی و در صورت نیاز ویرایش کنید.</p>

                @include('layouts.errors')

                <div id="main-content" class="grid gap-4 sm:grid-cols-2">

                    <div class="sm:col-span-2">
                        <label class="sp-label" for="p-email">ایمیل</label>
                        <input id="p-email" class="sp-input dir-ltr" type="email" name="email" value="{{ old('email' , $user->email) }}">
                    </div>

                    <div>
                        <label class="sp-label" for="p-first-name">نام</label>
                        <input id="p-first-name" class="sp-input" type="text" name="first_name" value="{{ old('first_name' , $fName) }}">
                    </div>

                    <div>
                        <label class="sp-label" for="p-last-name">نام خانوادگی</label>
                        <input id="p-last-name" class="sp-input" type="text" name="last_name" value="{{ old('last_name' , $lName) }}">
                    </div>

                    <div>
                        <label class="sp-label" for="mobile">شماره تلفن همراه</label>
                        <input type="text" inputmode="tel" id="mobile" class="sp-input dir-ltr" name="mobile" value="{{ old('mobile' , engToPersian($user->mobile)) }}">
                    </div>

                    <div>
                        <label class="sp-label" for="national-code">کد ملی</label>
                        <input type="text" inputmode="numeric" id="national-code" class="sp-input dir-ltr" name="national_code" value="{{ old('national_code' , engToPersian($user->national_code)) }}">
                    </div>

                    <div class="sm:col-span-2">
                        <span class="sp-label">تاریخ تولد</span>
                        <div class="grid grid-cols-3 gap-2">
                            <select name="birth_day" class="sp-input" aria-label="روز">
                                @for($i = 1; $i <= 31; $i++)
                                    <option value="{{ $i }}" @if(!is_null($user->dob) && $i == $birthDay) selected="selected" @endif>{{ engToPersian($i) }}</option>
                                @endfor
                            </select>

                            <select name="birth_month" class="sp-input" aria-label="ماه">
                                @for($i = 1; $i <= 12; $i++)
                                    <option @if(!is_null($user->dob) && $i == $birthMonth) selected="selected" @endif value="{{ $i }}">{{ $monthes[$i] }}</option>
                                @endfor
                            </select>

                            <select name="birth_year" class="sp-input" aria-label="سال">
                                @for($i = 1300; $i <= $twoYearsAgo; $i++)
                                    <option @if($i == $birthYear) selected="selected" @endif value="{{ $i }}">{{ engToPersian($i) }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div>
                        <span class="sp-label">جنسیت</span>
                        <div class="flex gap-5 pt-1.5 text-sm">
                            <label class="flex cursor-pointer items-center gap-2"><input value="female" type="radio" name="sex" class="h-4 w-4 accent-brand-600" @if($user->sex == 'female') checked @endif> زن</label>
                            <label class="flex cursor-pointer items-center gap-2"><input value="male" type="radio" name="sex" class="h-4 w-4 accent-brand-600" @if($user->sex == 'male') checked @endif> مرد</label>
                        </div>
                    </div>

                    <div>
                        <span class="sp-label">آیا مایل به دریافت خبرنامه های شاپینو می باشید؟</span>
                        <div class="flex gap-5 pt-1.5 text-sm">
                            <label class="flex cursor-pointer items-center gap-2"><input value="1" type="radio" name="newsletter" class="h-4 w-4 accent-brand-600" @if($user->newsletter == '1') checked @endif> بله</label>
                            <label class="flex cursor-pointer items-center gap-2"><input value="0" type="radio" name="newsletter" class="h-4 w-4 accent-brand-600" @if($user->newsletter == '0') checked @endif> خیر</label>
                        </div>
                    </div>

                    <div>
                        <label class="sp-label" for="area-code">کد منطقه</label>
                        <input type="text" inputmode="tel" id="area-code" class="sp-input dir-ltr" name="area_code" value="{{ old('area_code' , engToPersian($user->area_code)) }}">
                    </div>

                    <div>
                        <label class="sp-label" for="tel">شماره تلفن ثابت</label>
                        <input type="text" inputmode="tel" id="tel" class="sp-input dir-ltr" name="phone" value="{{ old('phone' , engToPersian($user->phone)) }}">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="sp-label" for="p-address">محل سکونت</label>
                        <textarea id="p-address" name="address" rows="3" class="sp-input resize-y">{{ old('address' , $user->address) }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="sp-label" for="card-num">شماره کارت</label>
                        <input type="text" inputmode="numeric" id="card-num" class="sp-input dir-ltr" name="credit_card" value="{{ old('credit_card' , engToPersian( $user->credit_card)) }}">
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
