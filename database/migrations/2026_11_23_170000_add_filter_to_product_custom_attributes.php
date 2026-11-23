<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** filter: show this custom spec as a filter option on the category search page. */
    public function up(): void
    {
        Schema::table('product_custom_attributes', function (Blueprint $table) {
            $table->boolean('filter')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('product_custom_attributes', function (Blueprint $table) {
            $table->dropColumn('filter');
        });
    }
};
