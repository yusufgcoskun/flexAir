<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_translations', function (Blueprint $table) {
            $table->id();
            // Ana menü tablosuna bağlama (Cascade silme özellikli)
            $table->foreignId('menu_id')->constrained('menus')->onDelete('cascade');
            $table->string('locale', 10); // es, tr, de vb.
            $table->string('title'); // Menünün o dildeki adı
            $table->string('url')->nullable(); // Eğer o dilde farklı bir linke gidecekse (opsiyonel)
            $table->timestamps();

            // Bir menünün bir dilde sadece bir çevirisi olabilir
            $table->unique(['menu_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_translations');
    }
};