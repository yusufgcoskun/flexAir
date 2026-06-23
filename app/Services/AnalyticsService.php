<?php

namespace App\Services;

use Google\Analytics\Data\V1beta\Client\BetaAnalyticsDataClient;
use Google\Analytics\Data\V1beta\DateRange;
use Google\Analytics\Data\V1beta\Dimension;
use Google\Analytics\Data\V1beta\Metric;
use Google\Analytics\Data\V1beta\RunReportRequest;

class AnalyticsService
{
    protected BetaAnalyticsDataClient $client;
    protected string $propertyId;

    public function __construct()
    {
        $this->client = new BetaAnalyticsDataClient([
            'credentials' => config('analytics.ga4_credentials'),
        ]);
        $this->propertyId = 'properties/' . config('analytics.ga4_property_id');
    }
        /*public function __construct()
        {
            try {
                $this->client = new BetaAnalyticsDataClient([
                    'credentials' => config('analytics.ga4_credentials'),
                ]);
                $this->propertyId = 'properties/' . config('analytics.ga4_property_id');
            } catch (\Exception $e) {
                dd($e->getMessage());
            }
        }*/

    /**
     * Son N günün günlük ziyaretçi sayısı
     */
    public function getDailyUsers(int $days = 30): array
    {
        $response = $this->client->runReport(new RunReportRequest([
            'property'    => $this->propertyId,
            'date_ranges' => [new DateRange(['start_date' => "{$days}daysAgo", 'end_date' => 'today'])],
            'dimensions'  => [new Dimension(['name' => 'date'])],
            'metrics'     => [new Metric(['name' => 'activeUsers'])],
        ]));

        $result = [];
        foreach ($response->getRows() as $row) {
            $result[] = [
                'date'  => $row->getDimensionValues()[0]->getValue(),
                'users' => (int) $row->getMetricValues()[0]->getValue(),
            ];
        }

        return $result;
    }

    /**
     * Ülkeye göre ziyaretçi dağılımı
     */
    public function getUsersByCountry(int $days = 30): array
    {
        $response = $this->client->runReport(new RunReportRequest([
            'property'    => $this->propertyId,
            'date_ranges' => [new DateRange(['start_date' => "{$days}daysAgo", 'end_date' => 'today'])],
            'dimensions'  => [new Dimension(['name' => 'country'])],
            'metrics'     => [new Metric(['name' => 'activeUsers'])],
        ]));

        $result = [];
        foreach ($response->getRows() as $row) {
            $result[] = [
                'country' => $row->getDimensionValues()[0]->getValue(),
                'users'   => (int) $row->getMetricValues()[0]->getValue(),
            ];
        }

        usort($result, fn($a, $b) => $b['users'] <=> $a['users']);

        return array_slice($result, 0, 10); // top 10
    }

    /**
     * En çok ziyaret edilen sayfalar
     */
    public function getTopPages(int $days = 30): array
    {
        $response = $this->client->runReport(new RunReportRequest([
            'property'    => $this->propertyId,
            'date_ranges' => [new DateRange(['start_date' => "{$days}daysAgo", 'end_date' => 'today'])],
            'dimensions'  => [new Dimension(['name' => 'pagePath'])],
            'metrics'     => [
                new Metric(['name' => 'screenPageViews']),
                new Metric(['name' => 'activeUsers']),
            ],
        ]));

        $result = [];
        foreach ($response->getRows() as $row) {
            $result[] = [
                'page'      => $row->getDimensionValues()[0]->getValue(),
                'pageviews' => (int) $row->getMetricValues()[0]->getValue(),
                'users'     => (int) $row->getMetricValues()[1]->getValue(),
            ];
        }

        usort($result, fn($a, $b) => $b['pageviews'] <=> $a['pageviews']);

        return array_slice($result, 0, 10);
    }

    /**
     * Özet istatistikler (bugün / bu ay)
     */
    public function getSummary(): array
    {
        $fetch = function (string $startDate) {
            $response = $this->client->runReport(new RunReportRequest([
                'property'    => $this->propertyId,
                'date_ranges' => [new DateRange(['start_date' => $startDate, 'end_date' => 'today'])],
                'metrics'     => [
                    new Metric(['name' => 'activeUsers']),
                    new Metric(['name' => 'sessions']),
                    new Metric(['name' => 'screenPageViews']),
                ],
            ]));
            $row = $response->getRows()[0] ?? null;
            return $row ? [
                'users'     => (int) $row->getMetricValues()[0]->getValue(),
                'sessions'  => (int) $row->getMetricValues()[1]->getValue(),
                'pageviews' => (int) $row->getMetricValues()[2]->getValue(),
            ] : ['users' => 0, 'sessions' => 0, 'pageviews' => 0];
        };

        return [
            'today'     => $fetch('today'),
            'this_month'=> $fetch('30daysAgo'),
        ];
    }
}