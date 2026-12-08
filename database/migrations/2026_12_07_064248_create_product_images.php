<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');

            $table->string('file_name');
            $table->string('original_name');

            // Sadece yol saklanır, URL çalışma anında üretilir
            $table->string('path');          // büyük (zoom)
            $table->string('medium_path');   // orta (ürün detay)
            $table->string('thumb_path');    // küçük (liste / mobil)

            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->unsignedSmallInteger('width')->nullable();
            $table->unsignedSmallInteger('height')->nullable();

            $table->string('alt_text')->nullable();
            $table->unsignedInteger('sort_order')->default(0); // en düşük sıra = kapak resmi
            $table->timestamps();

            $table->index(['product_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};