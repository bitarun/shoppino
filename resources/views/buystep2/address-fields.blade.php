{{-- Shared fields of the create / edit address forms. $p is the id prefix ('' or 'edit-') --}}
@php
    $field = function ($name) use ($errors) {
        return $errors->has($name) ? 'sp-invalid' : '';
    };
@endphp

<div class="grid gap-4 sm:grid-cols-2">

    <div>
        <label class="sp-label" for="{{ $p }}first-name">نام تحویل گیرنده <b class="sp-req">*</b></label>
        <input type="text" id="{{ $p }}first-name" class="sp-input {{ $field('first_name') }}" name="first_name" value="{{ old('first_name') }}" required>
        <x-input-error :messages="$errors->get('first_name')" class="sp-error"/>
    </div>

    <div>
        <label class="sp-label" for="{{ $p }}last-name">نام خانوادگی تحویل گیرنده <b class="sp-req">*</b></label>
        <input type="text" id="{{ $p }}last-name" class="sp-input {{ $field('last_name') }}" name="last_name" value="{{ old('last_name') }}" required>
        <x-input-error :messages="$errors->get('last_name')" class="sp-error"/>
    </div>

    <div>
        <label class="sp-label" for="{{ $p }}mobile">شماره تماس ضروری (تلفن همراه) <b class="sp-req">*</b></label>
        <input type="text" inputmode="tel" id="{{ $p }}mobile" class="sp-input {{ $field('mobile') }}" placeholder="۰۹..." name="mobile" value="{{ old('mobile') }}" required>
        <x-input-error :messages="$errors->get('mobile')" class="sp-error"/>
    </div>

    <div>
        <label class="sp-label" for="{{ $p }}phone">شماره تلفن ثابت تحویل گیرنده</label>
        <div class="flex gap-2">
            <input type="text" inputmode="tel" id="{{ $p }}phone" class="phone sp-input {{ $field('phone') }}" name="phone" value="{{ old('phone') }}" placeholder="شماره">
            <input type="text" inputmode="tel" id="{{ $p }}area-code" class="area-code sp-input w-24 shrink-0 {{ $field('area_code') }}" placeholder="۰۲۱" name="area_code" value="{{ old('area_code') }}" aria-label="پیش‌شماره">
        </div>
        <x-input-error :messages="$errors->get('area_code')" class="sp-error"/>
        <x-input-error :messages="$errors->get('phone')" class="sp-error"/>
    </div>

    <div class="sm:col-span-2">
        <label class="sp-label" for="{{ $p }}state">استان/شهر تحویل گیرنده <b class="sp-req">*</b></label>
        <div class="grid gap-2 sm:grid-cols-2">
            <select id="{{ $p }}state" class="state sp-input" name="state" onchange="loadCity(this, '{{ $p }}state-name', '{{ $p }}city');">
                <option value="">انتخاب استان</option>
            </select>
            <select id="{{ $p }}city" class="city sp-input" name="city">
                <option value="">انتخاب شهر</option>
            </select>
        </div>

        <input type="hidden" value="" id="{{ $p }}state-name" name="state_name">
        <input type="hidden" value="" id="{{ $p }}city-name" name="city_name">

        <x-input-error :messages="$errors->get('state')" class="sp-error"/>
        <x-input-error :messages="$errors->get('city')" class="sp-error"/>
        @if(! $errors->has('state') && ! $errors->has('city'))
            <x-input-error :messages="array_merge($errors->get('state_name'), $errors->get('city_name'))" class="sp-error"/>
        @endif
    </div>

    <div class="sm:col-span-2">
        <label class="sp-label" for="{{ $p }}address">آدرس پستی <b class="sp-req">*</b></label>
        <textarea id="{{ $p }}address" name="address" rows="3" class="sp-input resize-y {{ $field('address') }}" placeholder="ادامه آدرس خود را وارد نمایید..." required>{{ old('address') }}</textarea>
        <x-input-error :messages="$errors->get('address')" class="sp-error"/>
    </div>

    <div>
        <label class="sp-label" for="{{ $p }}zip-code">کد پستی <b class="sp-req">*</b></label>
        <input type="text" inputmode="numeric" id="{{ $p }}zip-code" class="sp-input {{ $field('postal_code') }}" name="postal_code" value="{{ old('postal_code') }}" required>
        <x-input-error :messages="$errors->get('postal_code')" class="sp-error"/>
    </div>

</div>

<p class="mt-3 text-xs text-ink-500"><b class="sp-req">*</b> فیلدهای ستاره‌دار الزامی هستند.</p>

<div class="mt-5 flex flex-wrap justify-end gap-2">
    <button type="button" class="sp-btn bg-ink-100 text-ink-700 hover:bg-ink-200" onclick="this.closest('dialog').close();">بازگشت</button>
    <button type="submit" class="sp-btn-primary">ثبت اطلاعات و بازگشت</button>
</div>
