<?php

namespace App\Jobs;

use App\Models\Product;
use App\Services\TranslationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TranslateProductJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;
    public int $backoff = 60;
    public int $timeout = 300;

    public function __construct(
        public int $productId,
        public string $locale,
        public string $langName
    ) {}

    public function handle(TranslationService $translator): void
    {
        $product = Product::find($this->productId);

        if (!$product) {
            return;
        }

        try {
            $translator->translateProductToLocale($product, $this->locale, $this->langName);
        } catch (\Exception $e) {
            Log::error("Product Translation Job Error [Product: {$this->productId}, Locale: {$this->locale}]: " . $e->getMessage());
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        DB::table('product_translations')
            ->where('product_id', $this->productId)
            ->where('locale', $this->locale)
            ->update([
                'status'     => 'failed',
                'updated_at' => now(),
            ]);
    }
}