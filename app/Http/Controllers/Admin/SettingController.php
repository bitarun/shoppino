<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private function defaultSettings(): array
    {
        return [
            'brand_color' => [
                'value' => '#6844f0',
                'description' => 'رنگ اصلی قالب و برند در فروشگاه و پنل مدیریت',
            ],
            'post_price' => [
                'value' => '150000',
                'description' => 'هزینه ارسال سفارش (تومان)',
            ],
            'product_active_tab' => [
                'value' => 'technical',
                'description' => 'تب فعال پیش‌فرض در صفحه محصول',
            ],
            'phone_number_1' => [
                'value' => '95119095',
                'description' => 'شماره تماس اول',
            ],
            'phone_number_2' => [
                'value' => '6391000',
                'description' => 'شماره تماس دوم (در صورت نیاز)',
            ],
            'email_address' => [
                'value' => 'info@shopino.ir',
                'description' => 'آدرس ایمیل',
            ],
        ];
    }

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            abort_unless($user && ($user->is_superuser || $user->can('show-users') || $user->can('show-products')), 403);
            return $next($request);
        });
    }

    public function index()
    {
        $defaults = $this->defaultSettings();

        $stored = Setting::query()
            ->whereIn('option', array_keys($defaults))
            ->pluck('value', 'option')
            ->toArray();

        $data = [
            'brand_color' => $stored['brand_color'] ?? $defaults['brand_color']['value'],
            'post_price' => $stored['post_price'] ?? $defaults['post_price']['value'],
            'product_active_tab' => $stored['product_active_tab'] ?? $defaults['product_active_tab']['value'],
            'phone_number_1' => $stored['phone_number_1'] ?? $defaults['phone_number_1']['value'],
            'phone_number_2' => $stored['phone_number_2'] ?? $defaults['phone_number_2']['value'],
            'email_address' => $stored['email_address'] ?? $defaults['email_address']['value'],
        ];

        return view('admin.setting.index', compact('data'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'brand_color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'post_price' => ['required', 'integer', 'min:0'],
            'product_active_tab' => ['required', 'in:review,technical,comments,questions'],
            'phone_number_1' => ['nullable', 'string', 'max:30'],
            'phone_number_2' => ['nullable', 'string', 'max:30'],
            'email_address' => ['nullable', 'email', 'max:150'],
        ], [
            'brand_color.required' => 'انتخاب رنگ اصلی سایت الزامی است.',
            'brand_color.regex' => 'کد رنگ باید به صورت هگز ۶ رقمی معتبر (مانند #6844f0) باشد.',
            'post_price.required' => 'تعیین هزینه ارسال الزامی است.',
            'post_price.integer' => 'هزینه ارسال باید عدد صحیح باشد.',
            'post_price.min' => 'هزینه ارسال نمی‌تواند کمتر از صفر باشد.',
            'product_active_tab.required' => 'انتخاب تب پیش‌فرض صفحه محصول الزامی است.',
            'product_active_tab.in' => 'تب انتخاب‌شده معتبر نیست.',
            'phone_number_1.max' => 'شماره تماس اول نباید بیش از ۳۰ کاراکتر باشد.',
            'phone_number_2.max' => 'شماره تماس دوم نباید بیش از ۳۰ کاراکتر باشد.',
            'email_address.email' => 'لطفاً یک آدرس ایمیل معتبر وارد کنید.',
            'email_address.max' => 'آدرس ایمیل نباید بیش از ۱۵۰ کاراکتر باشد.',
        ]);

        $defaults = $this->defaultSettings();

        $items = [
            'brand_color' => [
                'value' => strtolower($validated['brand_color']),
                'description' => $defaults['brand_color']['description'],
            ],
            'post_price' => [
                'value' => (string) (int) $validated['post_price'],
                'description' => $defaults['post_price']['description'],
            ],
            'product_active_tab' => [
                'value' => $validated['product_active_tab'],
                'description' => $defaults['product_active_tab']['description'],
            ],
            'phone_number_1' => [
                'value' => trim((string) ($validated['phone_number_1'] ?? '')),
                'description' => $defaults['phone_number_1']['description'],
            ],
            'phone_number_2' => [
                'value' => trim((string) ($validated['phone_number_2'] ?? '')),
                'description' => $defaults['phone_number_2']['description'],
            ],
            'email_address' => [
                'value' => trim((string) ($validated['email_address'] ?? '')),
                'description' => $defaults['email_address']['description'],
            ],
        ];

        foreach ($items as $option => $payload) {
            Setting::query()->updateOrCreate(
                ['option' => $option],
                ['value' => $payload['value'], 'description' => $payload['description']]
            );
        }

        alert()->success('انجام شد!', 'تنظیمات سایت با موفقیت ذخیره شد.');
        return redirect()->route('admin.setting.index');
    }

    public function reset()
    {
        $defaults = $this->defaultSettings();

        Setting::query()->whereIn('option', array_keys($defaults))->delete();

        alert()->success('انجام شد!', 'تنظیمات سایت به حالت پیش‌فرض اولیه بازگردانده شد.');
        return redirect()->route('admin.setting.index');
    }
}
