<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Temel (varsayılan dil) içerik
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            // Fiyat: GBP, KDV dahil, pence cinsinden tam sayı (£49.99 => 4999)
            $table->unsignedInteger('price_pence');
            $table->decimal('vat_rate', 4, 2)->default(20.00);
            $table->unsignedInteger('weight_grams')->default(0);

            // Ürüne özel teknik özellikler
            $table->json('specifications')->nullable();

            // Stok: sadece admin görür
            $table->integer('stock_on_hand')->default(0);
            $table->unsignedInteger('low_stock_threshold')->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};