<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Örn: SUMMER20
            $table->string('description')->nullable();

            // İndirim tipi ve değeri
            $table->enum('type', ['fixed', 'percent'])->default('percent');
            $table->unsignedInteger('value'); // fixed: pence, percent: 1-100

            // Koşullar
            $table->unsignedInteger('min_order_pence')->nullable();
            $table->unsignedInteger('max_discount_pence')->nullable();

            // Limitler
            $table->unsignedInteger('usage_limit')->nullable();      // Toplam kullanım limiti
            $table->unsignedInteger('per_user_limit')->nullable();   // Kişi başı limit (örn: 1)
            $table->unsignedInteger('used_count')->default(0);       // Toplam kullanılma sayısı

            // Kurallar
            $table->boolean('applies_to_all')->default(true);        // false ise product/category tablosuna bakılır
            $table->boolean('first_order_only')->default(false);     // Sadece ilk siparişe özel mi?
            $table->boolean('is_combinable')->default(false);        // Başka kuponla birleştirilebilir mi?
            $table->boolean('is_active')->default(true);

            // Tarihler
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};