<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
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

        foreach ($defaults as $option => $item) {
            Setting::query()->firstOrCreate(
                ['option' => $option],
                ['value' => $item['value'], 'description' => $item['description']]
            );
        }
    }
}
