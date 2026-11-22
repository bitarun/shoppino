<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The old table had the primary key (order_id, product_id), so the same product could
     * not appear twice in one order (e.g. two colors or sizes) and the color was not stored.
     * Rebuild it with its own id plus nullable color_id / size_id. Existing rows are copied.
     */
    public function up(): void
    {
        Schema::create('order_product_new', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->unsignedBigInteger('color_id')->nullable();
            $table->unsignedBigInteger('size_id')->nullable();
            $table->integer('number')->default(1);
            $table->bigInteger('price');
            $table->integer('discount');
        });

        DB::statement('INSERT INTO order_product_new (order_id, product_id, number, price, discount)
                       SELECT order_id, product_id, number, price, discount FROM order_product');

        Schema::drop('order_product');
        Schema::rename('order_product_new', 'order_product');
    }

    /**
     * Reverse the migrations (rows with the same product twice in one order cannot be kept).
     */
    public function down(): void
    {
        Schema::create('order_product_old', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->primary(['order_id', 'product_id']);
            $table->integer('number')->default(1);
            $table->bigInteger('price');
            $table->integer('discount');
        });

        DB::statement('INSERT IGNORE INTO order_product_old (order_id, product_id, number, price, discount)
                       SELECT order_id, product_id, number, price, discount FROM order_product');

        Schema::drop('order_product');
        Schema::rename('order_product_old', 'order_product');
    }
};
