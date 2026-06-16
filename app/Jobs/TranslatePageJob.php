<?php

namespace App\Jobs;

use App\Models\Page;
use App\Services\TranslationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class TranslatePageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 600; // 15 dil x ~30sn

    public function __construct(public int $pageId)
    {
    }

    public function handle(TranslationService $translator): void
    {
        $page = Page::find($this->pageId);

        if (!$page) {
            return;
        }

        $translator->translatePageToAllLocales($page);
    }
}