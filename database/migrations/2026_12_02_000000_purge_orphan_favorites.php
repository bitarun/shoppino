<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** Remove favorite items whose product was deleted (folders have parent = 0 and are kept). */
    public function up(): void
    {
        DB::table('favorites')
            ->where('parent', '!=', 0)
            ->whereNotIn('product_id', DB::table('products')->select('id'))
            ->delete();
    }

    public function down(): void
    {
        // nothing to restore
    }
};
