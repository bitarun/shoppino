<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DashboardActivitySeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::query()->get();
        if ($products->isEmpty()) {
            $this->command?->warn('هیچ محصولی در جدول products یافت نشد؛ سفارش‌ها بدون آیتم محصول ساخته می‌شوند.');
        }

        // الگوی طبیعی و معقول برای ۷ روز اخیر (از ۶ روز قبل تا امروز)
        // ایندکس 0 = ۶ روز قبل ... ایندکس 6 = امروز
        $dailyMembers7d = [2, 3, 5, 4, 6, 3, 4]; // مجموع ۲۷ عضو جدید در ۷ روز اخیر
        $dailyOrders7d  = [3, 5, 7, 6, 9, 5, 6]; // مجموع ۳۸ سفارش جدید در ۷ روز اخیر

        // تعداد محدودی رکورد قدیمی‌تر (بین ۱۰ تا ۵۰ روز قبل) برای واقعی‌تر شدن دیتای تاریخی بدون تغییر داده‌های قبلی
        $olderMembersCount = 8;
        $olderOrdersCount  = 10;

        $sampleNames = [
            ['سارا', 'محمدی'],
            ['امیرحسین', 'رضایی'],
            ['نازنین', 'کریمی'],
            ['پارسا', 'حسینی'],
            ['مریم', 'موسوی'],
            ['آرش', 'کاظمی'],
            ['نگین', 'صادقی'],
            ['دانیال', 'جعفری'],
            ['شقایق', 'نوری'],
            ['کیان', 'رحمانی'],
            ['هانیه', 'علوی'],
            ['بردیا', 'مرادی'],
            ['غزل', 'اکبری'],
            ['سهراب', 'اسدی'],
            ['ملیکا', 'فرهادی'],
            ['عرفان', 'طاهری'],
        ];

        $gateways = ['zarinpal', 'payping', 'idpay', 'cash'];
        $statuses = ['paid', 'processing', 'posted', 'received', 'unpaid'];

        $createdUsers = collect();
        $runTag = now()->format('ymdHis') . '_' . Str::lower(Str::random(4));
        $nameIndex = 0;

        $generateUniqueEmail = function (): string {
            for ($attempt = 0; $attempt < 20; $attempt++) {
                $email = fake()->unique()->safeEmail();
                if (! User::query()->where('email', $email)->exists()) {
                    return $email;
                }
            }

            return Str::lower(Str::random(8)) . rand(10, 99) . '@' . fake()->freeEmailDomain();
        };

        $makeUserAt = function (\Carbon\Carbon $timestamp) use (&$nameIndex, $sampleNames, $generateUniqueEmail): User {
            [$first, $last] = $sampleNames[$nameIndex % count($sampleNames)];
            $seq = ++$nameIndex;

            $user = User::query()->create([
                'name' => $first . '-' . $last,
                'email' => $generateUniqueEmail(),
                'email_verified_at' => $timestamp,
                'password' => Hash::make('Password123!'),
                'mobile' => '09' . random_int(100000000, 999999999),
                'sex' => $seq % 2 === 0 ? 'male' : 'female',
                'newsletter' => random_int(0, 1),
                'is_superuser' => 0,
                'is_staff' => 0,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);

            return $user;
        };

        $makeOrderAt = function (User $user, \Carbon\Carbon $timestamp) use ($products, $gateways, $statuses, $runTag, &$nameIndex): void {
            $address = Address::query()->where('user_id', $user->id)->first();
            $addressId = $address ? $address->id : Address::query()->inRandomOrder()->value('id');

            $selectedProducts = $products->isNotEmpty()
                ? $products->shuffle()->take(random_int(1, min(3, $products->count())))
                : collect();

            $itemsAmount = 0;
            $discountTotal = 0;
            $pivotRows = [];

            foreach ($selectedProducts as $product) {
                $qty = random_int(1, 2);
                $unitPrice = max(100000, (int) ($product->price ?? 500000));
                $discountPct = max(0, min(50, (int) ($product->discount ?? 0)));
                $unitDiscount = (int) round(($unitPrice * $discountPct) / 100);

                $itemsAmount += $unitPrice * $qty;
                $discountTotal += $unitDiscount * $qty;

                $pivotRows[] = [
                    'product_id' => $product->id,
                    'color_id' => null,
                    'size_id' => null,
                    'number' => $qty,
                    'price' => $unitPrice,
                    'discount' => $discountPct,
                ];
            }

            if ($itemsAmount === 0) {
                $itemsAmount = random_int(450000, 3500000);
            }

            $postAmount = 45000;
            $payable = max(0, $itemsAmount - $discountTotal + $postAmount);
            $status = $statuses[array_rand($statuses)];
            $gateway = $gateways[array_rand($gateways)];
            $seq = ++$nameIndex;

            $order = Order::query()->create([
                'user_id' => $user->id,
                'address_id' => $addressId,
                'amount' => $itemsAmount,
                'post_amount' => $postAmount,
                'discount_id' => null,
                'payable' => $payable,
                'status' => $status,
                'pay_gateway' => $gateway,
                'factor' => random_int(0, 1),
                'call' => 0,
                'tracking_serial' => 'SHP-' . strtoupper($runTag) . '-' . $seq,
                'stock_taken' => in_array($status, ['paid', 'processing', 'posted', 'received'], true) ? 1 : 0,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);

            foreach ($pivotRows as $row) {
                DB::table('order_product')->insert([
                    'order_id' => $order->id,
                    'product_id' => $row['product_id'],
                    'color_id' => $row['color_id'],
                    'size_id' => $row['size_id'],
                    'number' => $row['number'],
                    'price' => $row['price'],
                    'discount' => $row['discount'],
                ]);
            }
        };

        // ۱. ساخت اعضای جدید و سفارش‌ها در بازه ۷ روز اخیر
        for ($i = 6; $i >= 0; $i--) {
            $dayIndex = 6 - $i;
            $dayStart = now()->subDays($i)->startOfDay();
            $maxMinute = $i === 0
                ? max(1, (int) now()->diffInMinutes($dayStart))
                : 1435;

            $membersToday = $dailyMembers7d[$dayIndex] ?? 2;
            for ($m = 0; $m < $membersToday; $m++) {
                $ts = (clone $dayStart)->addMinutes(random_int(10, $maxMinute));
                $createdUsers->push($makeUserAt($ts));
            }

            $ordersToday = $dailyOrders7d[$dayIndex] ?? 3;
            for ($o = 0; $o < $ordersToday; $o++) {
                $ts = (clone $dayStart)->addMinutes(random_int(15, $maxMinute));
                $existingUserId = User::query()->inRandomOrder()->value('id');
                $orderUser = $existingUserId ? User::query()->find($existingUserId) : $createdUsers->random();
                if ($orderUser) {
                    $makeOrderAt($orderUser, $ts);
                }
            }
        }

        // ۲. ساخت تعداد محدودی عضو و سفارش در بازه‌های قدیمی‌تر (۱۰ تا ۵۰ روز قبل)
        for ($i = 0; $i < $olderMembersCount; $i++) {
            $ts = now()->subDays(random_int(10, 50))->addMinutes(random_int(1, 1200));
            $createdUsers->push($makeUserAt($ts));
        }

        for ($i = 0; $i < $olderOrdersCount; $i++) {
            $ts = now()->subDays(random_int(10, 50))->addMinutes(random_int(1, 1200));
            $orderUser = User::query()->inRandomOrder()->first() ?? $createdUsers->random();
            if ($orderUser) {
                $makeOrderAt($orderUser, $ts);
            }
        }

        $this->command?->info('سیدینگ اعضای جدید و سفارش‌ها با موفقیت انجام شد و هیچ داده قبلی حذف نشد.');
    }
}
