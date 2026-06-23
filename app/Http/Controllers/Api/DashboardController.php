<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AnalyticsService;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function __construct(protected AnalyticsService $analytics) {}

    public function index()
    {
        // GA4 API'yi her istekte çarpmamak için 1 saatlik cache
        $summary      = Cache::remember('ga4_summary',      3600, fn() => $this->analytics->getSummary());
        $dailyUsers   = Cache::remember('ga4_daily',        3600, fn() => $this->analytics->getDailyUsers(30));
        $byCountry    = Cache::remember('ga4_countries',    3600, fn() => $this->analytics->getUsersByCountry(30));
        $topPages     = Cache::remember('ga4_pages',        3600, fn() => $this->analytics->getTopPages(30));

        return view('admin.pages.welcome', compact('summary', 'dailyUsers', 'byCountry', 'topPages'));
    }
}