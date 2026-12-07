<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryProperty;
use Illuminate\Database\Seeder;

class BlouseShirtCategoryPropertySeeder extends Seeder
{
    public function run(): void
    {
        // ویژگی‌های مناسب برای دسته‌بندی «بلوز و شومیز» (در سلسله‌مراتب مد و پوشاک زنانه -> لباس زنانه -> بلوز و شومیز)
        $properties = [
            'کیفیت و جنس پارچه',
            'دوخت و ایستایی',
            'سایزبندی و تنخور',
            'ارزش خرید نسبت به قیمت',
        ];

        // پیدا کردن دسته‌بندی «بلوز و شومیز» (ترجیحاً با بررسی مسیر والدین)
        $targetCategory = Category::query()
            ->where('title', 'like', '%بلوز%شومیز%')
            ->with('parentCategory.parentCategory.parentCategory')
            ->get()
            ->first(function (Category $cat) {
                $titles = $cat->allParents()->pluck('title')->implode(' > ');
                return str_contains($titles, 'بلوز') && str_contains($titles, 'شومیز');
            })
            ?? Category::query()->where('title', 'like', '%بلوز و شومیز%')->first();

        if (! $targetCategory) {
            $this->command?->warn('دسته‌بندی «بلوز و شومیز» پیدا نشد. لطفاً عنوان دسته‌بندی را در دیتابیس بررسی کنید.');
            return;
        }

        foreach ($properties as $title) {
            CategoryProperty::query()->firstOrCreate([
                'category_id' => $targetCategory->id,
                'title' => $title,
            ]);
        }

        $this->command?->info("ویژگی‌های دسته‌بندی «{$targetCategory->title}» (ID: {$targetCategory->id}) با موفقیت ثبت شدند.");
    }
}
