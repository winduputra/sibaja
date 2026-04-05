<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class InaprocApiService
{
    protected string $baseUrl;
    protected string $bearerToken;
    protected string $kodeKlpd;
    protected int $limit;

    // Rate limiting constants
    protected const RATE_LIMIT_PER_MINUTE = 950;  // slightly under 1000 to be safe
    protected const RATE_LIMIT_PER_HOUR = 4800;    // slightly under 5000 to be safe
    protected const CACHE_KEY_MINUTE = 'inaproc_rate_minute';
    protected const CACHE_KEY_HOUR = 'inaproc_rate_hour';

    public function __construct()
    {
        $this->baseUrl = config('services.inaproc.base_url', env('INAPROC_BASE_URL'));
        $this->bearerToken = config('services.inaproc.bearer_token', env('INAPROC_BEARER_TOKEN'));
        $this->kodeKlpd = config('services.inaproc.kode_klpd', env('INAPROC_KODE_KLPD', 'D264'));
        $this->limit = (int) env('INAPROC_LIMIT', 1000);
    }

    /**
     * Fetch all pages from an API endpoint using cursor-based pagination
     */
    public function fetchAll(string $endpoint, int $tahun, array $extraParams = []): array
    {
        $allData = [];
        $cursor = null;
        $page = 0;

        do {
            $this->checkRateLimit();

            $params = array_merge([
                'kode_klpd' => $this->kodeKlpd,
                'tahun' => $tahun,
                'limit' => $this->limit,
            ], $extraParams);

            if ($cursor) {
                $params['cursor'] = $cursor;
            }

            $url = $this->baseUrl . $endpoint;

            Log::info("INAPROC API Request", [
                'url' => $url,
                'params' => $params,
                'page' => $page + 1,
            ]);

            try {
                $response = Http::withToken($this->bearerToken)
                    ->timeout(60)
                    ->retry(3, 2000, function ($exception) {
                        return $exception instanceof \Illuminate\Http\Client\ConnectionException;
                    })
                    ->get($url, $params);

                $this->incrementRateCounter();

                if ($response->failed()) {
                    Log::error("INAPROC API Error", [
                        'url' => $url,
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);

                    if ($response->status() === 429) {
                        Log::warning("Rate limited, sleeping 60 seconds...");
                        sleep(60);
                        continue;
                    }

                    break;
                }

                $json = $response->json();
                $data = $json['data'] ?? [];
                $cursor = $json['pagination']['next_cursor'] ?? null;

                if (empty($data)) {
                    break;
                }

                $allData = array_merge($allData, $data);
                $page++;

                Log::info("Fetched page {$page}", [
                    'records' => count($data),
                    'total_so_far' => count($allData),
                    'has_next' => !empty($cursor),
                ]);

            } catch (\Exception $e) {
                Log::error("INAPROC API Exception", [
                    'url' => $url,
                    'error' => $e->getMessage(),
                ]);
                break;
            }

        } while (!empty($cursor));

        return $allData;
    }

    /**
     * Fetch all pages for instansi satker (no tahun parameter)
     */
    public function fetchInstansiSatker(): array
    {
        $allData = [];
        $cursor = null;

        do {
            $this->checkRateLimit();

            $params = [
                'kode_klpd' => $this->kodeKlpd,
                'limit' => $this->limit,
            ];

            if ($cursor) {
                $params['cursor'] = $cursor;
            }

            $url = $this->baseUrl . env('INAPROC_URL_INSTANSI_SATKER');

            try {
                $response = Http::withToken($this->bearerToken)
                    ->timeout(60)
                    ->retry(3, 2000)
                    ->get($url, $params);

                $this->incrementRateCounter();

                if ($response->failed()) {
                    if ($response->status() === 429) {
                        sleep(60);
                        continue;
                    }
                    break;
                }

                $json = $response->json();
                $data = $json['data'] ?? [];
                $cursor = $json['pagination']['next_cursor'] ?? null;

                if (empty($data)) break;

                $allData = array_merge($allData, $data);

            } catch (\Exception $e) {
                Log::error("INAPROC Instansi Satker Error", ['error' => $e->getMessage()]);
                break;
            }

        } while (!empty($cursor));

        return $allData;
    }

    /**
     * Check rate limits and sleep if approaching threshold
     */
    protected function checkRateLimit(): void
    {
        $minuteCount = Cache::get(self::CACHE_KEY_MINUTE, 0);
        $hourCount = Cache::get(self::CACHE_KEY_HOUR, 0);

        if ($minuteCount >= self::RATE_LIMIT_PER_MINUTE) {
            $sleepTime = 65; // wait slightly more than a minute
            Log::warning("Approaching per-minute rate limit ({$minuteCount}), sleeping {$sleepTime}s...");
            sleep($sleepTime);
            Cache::put(self::CACHE_KEY_MINUTE, 0, 60);
        }

        if ($hourCount >= self::RATE_LIMIT_PER_HOUR) {
            $sleepTime = 120; // wait 2 minutes when approaching hourly limit
            Log::warning("Approaching per-hour rate limit ({$hourCount}), sleeping {$sleepTime}s...");
            sleep($sleepTime);
            Cache::put(self::CACHE_KEY_HOUR, 0, 3600);
        }
    }

    /**
     * Increment rate counters
     */
    protected function incrementRateCounter(): void
    {
        $minuteCount = Cache::get(self::CACHE_KEY_MINUTE, 0);
        $hourCount = Cache::get(self::CACHE_KEY_HOUR, 0);

        Cache::put(self::CACHE_KEY_MINUTE, $minuteCount + 1, 60);
        Cache::put(self::CACHE_KEY_HOUR, $hourCount + 1, 3600);
    }

    public function setToken(string $token): void
    {
        $this->bearerToken = $token;
    }
}
