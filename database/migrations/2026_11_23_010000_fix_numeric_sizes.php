<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Iranian numeric clothing sizes are even only: 36 38 40 ... 50.
     * Odd sizes that no product uses are removed, the missing even ones are added.
     */
    public function up(): void
    {
        foreach (['39', '41', '43', '45'] as $odd) {
            $id = DB::table('sizes')->where('name', $odd)->value('id');
            if ($id && !DB::table('product_variants')->where('size_id', $id)->exists()) {
                DB::table('sizes')->where('id', $id)->delete();
            }
        }

        foreach (['36', '38', '40', '42', '44', '46', '48', '50'] as $even) {
            if (!DB::table('sizes')->where('name', $even)->exists()) {
                DB::table('sizes')->insert(['name' => $even, 'sort_order' => 0, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        // letters first, then numbers ascending, anything custom keeps its place at the end
        $order = ['S', 'M', 'L', 'XL', 'XXL', '36', '38', '40', '42', '44', '46', '48', '50'];
        $next = count($order) + 1;
        foreach (DB::table('sizes')->orderBy('sort_order')->orderBy('id')->get() as $size) {
            $pos = array_search($size->name, $order, true);
            DB::table('sizes')->where('id', $size->id)->update(['sort_order' => $pos === false ? $next++ : $pos + 1]);
        }
    }

    public function down(): void
    {
        // nothing to roll back
    }
};
