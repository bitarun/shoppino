<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Shipping cost (setting "post_price") goes from 30,000 to 150,000 tomans.
 * Every place that shows or charges it reads getSetting('post_price'), so changing the value is enough.
 */
return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('settings')->where('option', 'post_price')->exists();

        if ($exists) {
            DB::table('settings')->where('option', 'post_price')->update(['value' => '150000', 'updated_at' => now()]);
        } else {
            DB::table('settings')->insert(['option' => 'post_price', 'value' => '150000', 'description' => 'هزینه ارسال سفارش (تومان)', 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        DB::table('settings')->where('option', 'post_price')->update(['value' => '30000', 'updated_at' => now()]);
    }
};
