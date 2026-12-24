<?php

namespace App\Jobs;

use App\Models\Category;
use App\Services\TranslationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TranslateCategoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;
    public int $backoff = 60;
    public int $timeout = 300;

    public function __construct(
        public int $categoryId,
        public string $locale,
        public string $langName
    ) {}

    public function handle(TranslationService $translator): void
    {
        $category = Category::find($this->categoryId);

        if (!$category) {
            return;
        }

        try {
            $translator->translateCategoryToLocale($category, $this->locale, $this->langName);
        } catch (\Exception $e) {
            Log::error("Category Translation Job Error [Category: {$this->categoryId}, Locale: {$this->locale}]: " . $e->getMessage());
            throw $e;
        }
    }

    public function failed(\Throwable $exception): void
    {
        DB::table('category_translations')
            ->where('category_id', $this->categoryId)
            ->where('locale', $this->locale)
            ->update([
                'status'     => 'failed',
                'updated_at' => now(),
            ]);
    }
}