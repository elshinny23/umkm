<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ukuran custom: harga produk dipakai sebagai harga per m² bila allow_custom_size aktif.
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('allow_custom_size')->default(false)->after('min_order');
            $table->decimal('min_size', 6, 2)->default(0.10)->after('allow_custom_size'); // meter, per sisi
            $table->decimal('max_size', 6, 2)->default(10)->after('min_size');            // meter, per sisi
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('width', 6, 2)->nullable()->after('quantity');   // meter
            $table->decimal('height', 6, 2)->nullable()->after('width');     // meter
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('body');
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'product_id']); // satu ulasan per akun per produk (bisa diedit)
            $table->index(['product_id', 'is_published', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['width', 'height']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['allow_custom_size', 'min_size', 'max_size']);
        });
    }
};
