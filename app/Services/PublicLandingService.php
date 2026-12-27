<?php

namespace App\Services;

use App\Models\CoffeeCommodity;
use App\Models\CoffeeLot;
use App\Models\ExchangeRate;
use App\Models\GlobalPrice;
use App\Models\Offer;
use App\Models\PriceCalculation;
use App\Models\PriceFormula;
use App\Models\Products;
use App\Models\StockMovement;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

class PublicLandingService
{
    /**
     * Rentang riwayat harga yang tersedia pada grafik publik.
     *
     * @var array<string, array{days: int|null, label: string, bucket: string}>
     */
    public const PRICE_RANGES = [
        '1d' => ['days' => 1, 'label' => '1 Hari', 'bucket' => 'hour'],
        '5d' => ['days' => 5, 'label' => '5 Hari', 'bucket' => 'day'],
        '1m' => ['days' => 30, 'label' => '1 Bulan', 'bucket' => 'day'],
        '3m' => ['days' => 90, 'label' => '3 Bulan', 'bucket' => 'day'],
        '6m' => ['days' => 180, 'label' => '6 Bulan', 'bucket' => 'day'],
        '1y' => ['days' => 365, 'label' => '1 Tahun', 'bucket' => 'day'],
        'all' => ['days' => null, 'label' => 'Semua', 'bucket' => 'day'],
    ];

    /**
     * Data autentikasi yang dipakai navbar/footer di seluruh halaman publik.
     *
     * @return array<string, mixed>
     */
    public function authContext(): array
    {
        return [
            'check' => auth()->check(),
            'dashboardUrl' => Route::has('dashboard') ? route('dashboard') : url('/dashboard'),
            'loginUrl' => Route::has('login') ? route('login') : url('/login'),
            'registerUrl' => Route::has('register') ? route('register') : null,
            'registrationEnabled' => get_setting('allow_registration', '1') === '1',
        ];
    }

    /**
     * Ringkasan untuk Beranda.
     *
     * @return array<string, mixed>
     */
    public function homeData(): array
    {
        $pricing = $this->pricingSnapshot();

        return [
            'latestPrices' => $pricing['latestPrices']->take(3)->values(),
            'latestPrice' => $pricing['latestPrices']->first(),
            'commodityCount' => $pricing['commodityCount'],
            'hasSimulatedData' => $pricing['hasSimulatedData'],
            'lastUpdated' => $pricing['lastUpdated'],
            'featuredProducts' => Products::query()
                ->active()
                ->orderByDesc('is_featured')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->limit(4)
                ->get(),
        ];
    }

    /**
     * Data halaman Harga Acuan.
     *
     * @return array<string, mixed>
     */
    public function pricingData(): array
    {
        return $this->pricingSnapshot();
    }

    /**
     * Kurs USD → IDR terkini untuk konversi harga publik.
     *
     * Sumber utama adalah API kurs publik (di-cache 10 menit) agar nilai
     * rupiah mengikuti pasar. Bila API tidak tersedia, dipakai kurs terbaru
     * yang tersimpan di database.
     *
     * @return array<string, mixed>|null
     */
    public function usdIdrRate(): ?array
    {
        if (app()->environment('testing')) {
            return $this->storedUsdIdrRate();
        }

        return Cache::remember('public_usd_idr_rate', now()->addMinutes(10), function () {
            return $this->fetchLiveUsdIdrRate() ?? $this->storedUsdIdrRate();
        });
    }

    /**
     * @return array<string, mixed>|null
     */
    private function fetchLiveUsdIdrRate(): ?array
    {
        try {
            $response = Http::timeout(4)
                ->acceptJson()
                ->get('https://open.er-api.com/v6/latest/USD');

            if (! $response->successful()) {
                return null;
            }

            $payload = $response->json();
            $rate = $payload['rates']['IDR'] ?? null;

            if (! is_numeric($rate) || (float) $rate <= 0) {
                return null;
            }

            $updatedAt = isset($payload['time_last_update_unix'])
                ? Carbon::createFromTimestamp((int) $payload['time_last_update_unix'])
                : now();

            return [
                'currency' => 'USD',
                'target' => 'IDR',
                'rate' => (float) $rate,
                'source' => 'open.er-api.com',
                'rateDate' => $updatedAt->toDateString(),
                'fetchedAt' => now()->toIso8601String(),
                'isLive' => true,
                'isSimulated' => false,
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function storedUsdIdrRate(): ?array
    {
        $rate = ExchangeRate::query()
            ->where('currency', 'USD')
            ->orderByDesc('rate_date')
            ->orderByDesc('id')
            ->first();

        if (! $rate) {
            return null;
        }

        return [
            'currency' => 'USD',
            'target' => 'IDR',
            'rate' => (float) $rate->rate,
            'source' => $rate->source,
            'rateDate' => $rate->rate_date?->toDateString(),
            'fetchedAt' => $rate->rate_date?->toIso8601String(),
            'isLive' => false,
            'isSimulated' => $this->isSimulatedSource($rate->source),
        ];
    }

    /**
     * Konversi nominal USD ke rupiah memakai kurs yang diberikan.
     */
    private function toIdr(float $price, ?string $currency, ?array $rate): ?float
    {
        if (! $rate || strtoupper((string) $currency) !== strtoupper((string) ($rate['currency'] ?? ''))) {
            return null;
        }

        return round($price * (float) $rate['rate'], 2);
    }

    /**
     * Riwayat harga acuan untuk grafik publik dengan agregasi per rentang.
     *
     * @return array<string, mixed>
     */
    public function priceHistoryData(string $range = '1m'): array
    {
        $range = array_key_exists($range, self::PRICE_RANGES) ? $range : '1m';

        if (app()->environment('testing')) {
            return $this->buildPriceHistory($range);
        }

        return Cache::remember(
            'public_price_history_' . $range,
            now()->addSeconds(10),
            fn () => $this->buildPriceHistory($range)
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function buildPriceHistory(string $range): array
    {
        $config = self::PRICE_RANGES[$range];
        $relations = ['commodity:id,name', 'variety:id,name'];
        $rate = $this->usdIdrRate();

        $query = GlobalPrice::query()->with($relations)->active();

        if ($range === '1d') {
            $query->where('fetched_at', '>=', now()->subDay());
        } elseif ($config['days'] !== null) {
            $query->whereDate('effective_date', '>=', now()->subDays($config['days'] - 1)->toDateString());
        }

        $rows = $query
            ->orderBy('effective_date')
            ->orderBy('fetched_at')
            ->orderBy('id')
            ->get();

        // Bila belum ada pembaruan dalam 24 jam terakhir, tampilkan data terakhir
        // yang tersimpan agar grafik "1 Hari" tidak kosong tanpa alasan.
        if ($range === '1d' && $rows->isEmpty()) {
            $latestDate = GlobalPrice::query()->active()->max('effective_date');

            if ($latestDate) {
                $rows = GlobalPrice::query()
                    ->with($relations)
                    ->active()
                    ->whereDate('effective_date', $latestDate)
                    ->orderBy('fetched_at')
                    ->orderBy('id')
                    ->get();
            }
        }

        $bucket = $config['bucket'];

        if ($range === 'all' && $rows->isNotEmpty()) {
            $span = abs($rows->first()->effective_date->diffInDays($rows->last()->effective_date));

            $bucket = $span > 730 ? 'month' : ($span > 180 ? 'week' : 'day');
        }

        $commodities = $rows
            ->groupBy('commodity_id')
            ->map(function (Collection $items, $commodityId) use ($bucket, $rate) {
                $multiDay = $items
                    ->pluck('effective_date')
                    ->filter()
                    ->map(fn ($date) => $date->format('Y-m-d'))
                    ->unique()
                    ->count() > 1;

                $buckets = $items
                    ->groupBy(fn (GlobalPrice $price) => $this->priceBucketKey($price, $bucket))
                    ->map(function (Collection $bucketRows) {
                        return $bucketRows
                            ->sortByDesc(fn (GlobalPrice $price) => sprintf(
                                '%011d-%010d',
                                $price->fetched_at?->timestamp ?? 0,
                                $price->id
                            ))
                            ->first();
                    })
                    ->sortKeys()
                    ->values();

                $points = $buckets
                    ->map(function (GlobalPrice $row) use ($bucket, $multiDay, $rate) {
                        $date = $row->effective_date ?? $row->fetched_at ?? now();
                        // Untuk bucket per jam, waktu unggah (fetched_at) lebih informatif
                        // daripada tanggal efektif yang selalu jatuh pada 00:00.
                        $labelDate = $bucket === 'hour' ? ($row->fetched_at ?? $date) : $date;

                        return [
                            'date' => $date->format('Y-m-d'),
                            'label' => $this->pricePointLabel($labelDate, $bucket, $multiDay),
                            'fullLabel' => $bucket === 'hour'
                                ? $labelDate->translatedFormat('d F Y H:i')
                                : $labelDate->translatedFormat('d F Y'),
                            'price' => round((float) $row->price, 6),
                            'priceIdr' => $this->toIdr((float) $row->price, $row->currency, $rate),
                            'currency' => $row->currency,
                            'unit' => $row->unit,
                            'source' => $row->source,
                            'isSimulated' => $this->priceRowIsSimulated($row),
                            'fetchedAt' => $row->fetched_at?->toIso8601String(),
                        ];
                    })
                    ->values();

                $first = $buckets->first();
                $latest = $points->last();
                $previous = $points->count() > 1 ? $points->get($points->count() - 2) : null;
                $change = $latest && $previous ? $latest['price'] - $previous['price'] : null;
                $changePercent = $change !== null && (float) $previous['price'] !== 0.0
                    ? ($change / (float) $previous['price']) * 100
                    : null;
                $prices = $points->pluck('price');

                return [
                    'id' => (int) $commodityId,
                    'commodity' => $first?->commodity?->name ?? 'Komoditas',
                    'variety' => $first?->variety?->name,
                    'currency' => $latest['currency'] ?? 'USD',
                    'unit' => $latest['unit'] ?? 'kg',
                    'points' => $points,
                    'latest' => $latest,
                    'latestIdr' => $latest['priceIdr'] ?? null,
                    'previous' => $previous,
                    'change' => $change,
                    'changePercent' => $changePercent,
                    'min' => $prices->min(),
                    'max' => $prices->max(),
                    'average' => round((float) $prices->avg(), 6),
                    'isSimulated' => $points->contains(fn (array $point) => $point['isSimulated']),
                ];
            })
            ->sortBy('commodity')
            ->values();

        $sources = $rows
            ->groupBy(fn (GlobalPrice $price) => $price->source ?: 'Tidak diketahui')
            ->map(function (Collection $items, string $source) {
                return [
                    'source' => $source,
                    'count' => $items->count(),
                    'lastFetchedAt' => $items->pluck('fetched_at')->filter()->max()?->toIso8601String(),
                    'isSimulated' => $this->isSimulatedSource($source)
                        || $items->contains(fn (GlobalPrice $price) => $this->priceRowIsSimulated($price)),
                ];
            })
            ->values();

        $lastFetchedAt = $rows->pluck('fetched_at')->filter()->max();
        $lastEffectiveDate = $rows->pluck('effective_date')->filter()->max();
        $lastUpdated = $lastFetchedAt ?? $lastEffectiveDate?->endOfDay();

        return [
            'range' => $range,
            'rangeLabel' => $config['label'],
            'bucket' => $bucket,
            'generatedAt' => now()->toIso8601String(),
            'lastUpdated' => $lastUpdated?->toIso8601String(),
            'isSimulated' => $sources->contains(fn (array $source) => $source['isSimulated']),
            'exchangeRate' => $rate,
            'commodities' => $commodities,
            'sources' => $sources,
            'totalRows' => $rows->count(),
        ];
    }

    private function priceBucketKey(GlobalPrice $price, string $bucket): string
    {
        $date = $price->effective_date ?? $price->fetched_at ?? now();

        return match ($bucket) {
            'hour' => ($price->fetched_at ?? $date)->format('Y-m-d H:00'),
            'week' => $date->format('o-W'),
            'month' => $date->format('Y-m'),
            default => $date->format('Y-m-d'),
        };
    }

    private function pricePointLabel($date, string $bucket, bool $multiDay = false): string
    {
        return match ($bucket) {
            'hour' => $multiDay ? $date->translatedFormat('d M H:i') : $date->format('H:i'),
            'week' => 'Mgg ' . $date->isoWeek() . ' · ' . $date->translatedFormat('M'),
            'month' => $date->translatedFormat('M Y'),
            default => $date->translatedFormat('d M'),
        };
    }

    private function priceRowIsSimulated(GlobalPrice $price): bool
    {
        $notes = strtoupper((string) $price->notes);

        return $this->isSimulatedSource($price->source)
            || str_contains($notes, 'SIMULAT')
            || str_contains($notes, 'DEMO');
    }

    /**
     * Data halaman Traceability. Memilih satu lot contoh dari database,
     * lalu menyusun perjalanan lot tanpa menampilkan identitas pribadi.
     *
     * @return array<string, mixed>
     */
    public function traceabilityData(): array
    {
        $relations = [
            'lot.originLand',
            'lot.harvest',
            'lot.variety',
            'lot.grade',
            'lot.commodity',
            'lot.inspections.grade',
            'transaction.contract.payments',
            'transaction.payments',
        ];

        $offer = Offer::with($relations)
            ->whereNotNull('lot_id')
            ->whereHas('transaction')
            ->latest('id')
            ->first();

        $offer ??= Offer::with($relations)
            ->whereNotNull('lot_id')
            ->latest('id')
            ->first();

        $lot = $offer?->lot;

        if (! $lot) {
            $lot = CoffeeLot::with([
                'originLand',
                'harvest',
                'variety',
                'grade',
                'commodity',
                'inspections.grade',
            ])->whereHas('inspections')->latest('id')->first();
        }

        if (! $lot) {
            $lot = CoffeeLot::with([
                'originLand',
                'harvest',
                'variety',
                'grade',
                'commodity',
                'inspections.grade',
            ])->latest('id')->first();
        }

        $inspection = $lot?->inspections
            ?->sortByDesc(fn ($row) => $row->inspected_at?->timestamp ?? $row->id)
            ->first();

        $movement = $lot
            ? StockMovement::query()->where('lot_id', $lot->id)->latest('id')->first()
            : null;

        $movementCount = $lot
            ? StockMovement::query()->where('lot_id', $lot->id)->count()
            : 0;

        $transaction = $offer?->transaction;
        $contract = $transaction?->contract;
        $payment = $contract?->payments
            ?->sortByDesc(fn ($row) => $row->confirmed_at?->timestamp ?? $row->paid_at?->timestamp ?? $row->id)
            ->first();
        $payment ??= $transaction?->payments
            ?->sortByDesc(fn ($row) => $row->confirmed_at?->timestamp ?? $row->paid_at?->timestamp ?? $row->id)
            ->first();

        $land = $lot?->originLand;
        $region = $this->regionFromAddress($land?->address);
        $isDemo = $this->isDemoTrace($lot, $offer, $inspection);

        return [
            'hasData' => (bool) $lot,
            'isDemo' => $isDemo,
            'summary' => [
                'lotCode' => $lot?->code,
                'commodity' => $lot?->commodity?->name,
                'variety' => $lot?->variety?->name,
                'grade' => $inspection?->grade?->name ?? $lot?->grade?->name,
                'quantityKg' => $lot?->quantity_kg,
                'status' => $lot?->status,
                'region' => $region,
                'landStatus' => $land?->status_label,
            ],
            'journey' => $this->buildJourney(
                $lot,
                $offer,
                $transaction,
                $contract,
                $payment,
                $inspection,
                $movement,
                $movementCount,
                $region
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function pricingSnapshot(): array
    {
        $prices = GlobalPrice::query()
            ->with(['commodity:id,name', 'variety:id,name'])
            ->active()
            ->orderByDesc('effective_date')
            ->orderByDesc('fetched_at')
            ->orderByDesc('id')
            ->get();

        $grouped = $prices->groupBy('commodity_id');

        $latestPrices = $grouped
            ->map(fn (Collection $rows) => $rows->first())
            ->filter()
            ->sortByDesc(fn (GlobalPrice $price) => sprintf(
                '%s-%010d',
                $price->effective_date?->format('Y-m-d') ?? '0000-00-00',
                $price->id
            ))
            ->values();

        $history = $grouped
            ->map(function (Collection $rows, $commodityId) {
                $ordered = $rows->sortBy(fn (GlobalPrice $price) => sprintf(
                    '%s-%010d',
                    $price->effective_date?->format('Y-m-d') ?? '0000-00-00',
                    $price->id
                ))->values();

                $points = $ordered->map(fn (GlobalPrice $price) => [
                    'date' => $price->effective_date?->format('Y-m-d'),
                    'label' => $price->effective_date?->translatedFormat('d M') ?? '-',
                    'price' => (float) $price->price,
                ])->values()->all();

                $latest = $ordered->last();
                $previous = $ordered->count() > 1 ? $ordered->get($ordered->count() - 2) : null;
                $change = $latest && $previous ? (float) $latest->price - (float) $previous->price : null;
                $changePercent = $change !== null && (float) $previous?->price !== 0.0
                    ? ($change / (float) $previous->price) * 100
                    : null;

                return [
                    'commodityId' => (int) $commodityId,
                    'commodity' => $latest?->commodity?->name ?? 'Komoditas',
                    'currency' => $latest?->currency ?? 'USD',
                    'unit' => $latest?->unit ?? 'kg',
                    'points' => $points,
                    'sparkline' => $this->sparkline($points),
                    'change' => $change,
                    'changePercent' => $changePercent,
                ];
            })
            ->sortBy('commodity')
            ->values();

        $latest = $latestPrices->first();
        $exchangeRate = $this->usdIdrRate();

        $formula = $latest
            ? PriceFormula::query()
                ->with('commodity:id,name')
                ->where('commodity_id', $latest->commodity_id)
                ->where('is_active', true)
                ->orderByDesc('id')
                ->first()
            : null;

        $simulation = $this->buildSimulation($latest, $exchangeRate, $formula);
        $storedCalculation = $latest
            ? PriceCalculation::query()
                ->with(['commodity:id,name', 'grade:id,name'])
                ->where('commodity_id', $latest->commodity_id)
                ->latest('calculated_at')
                ->first()
            : null;

        $sources = $prices
            ->groupBy('source')
            ->map(function (Collection $rows, $source) {
                return [
                    'source' => $source ?: 'Tidak diketahui',
                    'count' => $rows->count(),
                    'lastFetchedAt' => $rows->max('fetched_at'),
                    'lastEffectiveDate' => $rows->max('effective_date'),
                    'isSimulated' => $this->isSimulatedSource($source),
                ];
            })
            ->values();

        return [
            'latestPrices' => $latestPrices,
            'history' => $history,
            'exchangeRate' => $exchangeRate,
            'formula' => $formula,
            'simulation' => $simulation,
            'storedCalculation' => $storedCalculation,
            'sources' => $sources,
            'commodityCount' => CoffeeCommodity::query()->where('is_active', true)->count(),
            'lastUpdated' => $prices->max('fetched_at') ?? $prices->max('effective_date'),
            'hasSimulatedData' => $prices->contains(fn (GlobalPrice $price) => $this->isSimulatedSource($price->source)
                || str_contains(strtoupper((string) $price->notes), 'SIMULAT')
                || str_contains(strtoupper((string) $price->notes), 'DEMO')),
            'totalRows' => $prices->count(),
        ];
    }

    /**
     * Hitung contoh indikatif dari data yang tersedia. Hasil selalu
     * ditampilkan sebagai simulasi, bukan harga transaksi final.
     *
     * @return array<string, mixed>|null
     */
    private function buildSimulation(?GlobalPrice $price, ?array $rate, ?PriceFormula $formula): ?array
    {
        if (! $price || ! $rate || ! $formula) {
            return null;
        }

        if (strtoupper((string) $price->currency) !== 'USD'
            || strtoupper((string) ($rate['currency'] ?? '')) !== 'USD') {
            return null;
        }

        $baseUsd = (float) $price->price;
        $rateValue = (float) $rate['rate'];
        $converted = $baseUsd * $rateValue;
        $processing = (float) $formula->processing_cost_per_kg;
        $distribution = (float) $formula->distribution_cost_per_kg;
        $subtotal = $converted + $processing + $distribution;
        $marginPercent = (float) $formula->margin_percent;
        $marginValue = $subtotal * ($marginPercent / 100);
        $indicative = $subtotal + $marginValue;

        return [
            'commodity' => $price->commodity?->name,
            'globalPriceUsd' => $baseUsd,
            'currency' => $price->currency,
            'unit' => $price->unit,
            'rate' => $rateValue,
            'rateDate' => $rate['rateDate'] ?? null,
            'rateIsLive' => (bool) ($rate['isLive'] ?? false),
            'convertedIdr' => $converted,
            'processing' => $processing,
            'distribution' => $distribution,
            'subtotal' => $subtotal,
            'marginPercent' => $marginPercent,
            'marginValue' => $marginValue,
            'indicative' => $indicative,
            'formulaName' => $formula->name,
            'effectiveDate' => $price->effective_date,
        ];
    }

    /**
     * @param  array<int, array{date: ?string, label: string, price: float}>  $points
     * @return array<string, mixed>|null
     */
    private function sparkline(array $points): ?array
    {
        $values = array_column($points, 'price');

        if (count($values) < 2) {
            return null;
        }

        $min = min($values);
        $max = max($values);
        $range = max($max - $min, 0.000001);
        $count = count($values);
        $coords = [];

        foreach ($values as $index => $value) {
            $x = ($index / ($count - 1)) * 100;
            $y = 28 - (($value - $min) / $range) * 24;
            $coords[] = round($x, 2) . ',' . round($y, 2);
        }

        $line = implode(' ', $coords);

        return [
            'line' => $line,
            'area' => '0,32 ' . $line . ' 100,32',
            'min' => $min,
            'max' => $max,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function buildJourney(
        ?CoffeeLot $lot,
        ?Offer $offer,
        $transaction,
        $contract,
        $payment,
        $inspection,
        ?StockMovement $movement,
        int $movementCount,
        string $region
    ): array {
        $land = $lot?->originLand;
        $harvest = $lot?->harvest;

        return [
            [
                'key' => 'origin',
                'label' => 'Asal lahan',
                'icon' => 'ri-map-pin-2-line',
                'available' => (bool) $land,
                'items' => [
                    ['label' => 'Kode lahan', 'value' => $land?->land_code],
                    ['label' => 'Wilayah', 'value' => $region],
                    ['label' => 'Luas terhitung', 'value' => $land
                        ? number_format((float) ($land->calculated_area_hectare ?? $land->area_hectares), 2, ',', '.') . ' ha'
                        : null],
                    ['label' => 'Status verifikasi', 'value' => $land?->status_label],
                ],
            ],
            [
                'key' => 'harvest',
                'label' => 'Panen',
                'icon' => 'ri-plant-line',
                'available' => (bool) $harvest,
                'items' => [
                    ['label' => 'Tanggal panen', 'value' => $harvest?->harvest_date?->translatedFormat('d M Y')],
                    ['label' => 'Musim', 'value' => $harvest?->season],
                    ['label' => 'Kuantitas', 'value' => $harvest?->quantity_kg !== null
                        ? number_format((float) $harvest->quantity_kg, 2, ',', '.') . ' kg'
                        : null],
                    ['label' => 'Varietas', 'value' => $lot?->variety?->name],
                ],
            ],
            [
                'key' => 'lot',
                'label' => 'Coffee lot',
                'icon' => 'ri-archive-2-line',
                'available' => (bool) $lot,
                'items' => [
                    ['label' => 'Kode lot', 'value' => $lot?->code],
                    ['label' => 'Metode proses', 'value' => $lot?->processing_method],
                    ['label' => 'Kuantitas', 'value' => $lot?->quantity_kg !== null
                        ? number_format((float) $lot->quantity_kg, 2, ',', '.') . ' kg'
                        : null],
                    ['label' => 'Status lot', 'value' => $lot?->status],
                ],
            ],
            [
                'key' => 'quality',
                'label' => 'Kualitas',
                'icon' => 'ri-flask-line',
                'available' => (bool) $inspection,
                'items' => [
                    ['label' => 'Skor', 'value' => $inspection?->total_score !== null
                        ? number_format((float) $inspection->total_score, 2, ',', '.')
                        : null],
                    ['label' => 'Grade', 'value' => $inspection?->grade?->name],
                    ['label' => 'Kadar air', 'value' => $inspection?->moisture_content !== null
                        ? number_format((float) $inspection->moisture_content, 2, ',', '.') . '%'
                        : null],
                    ['label' => 'Defect', 'value' => $inspection?->defect_count !== null
                        ? number_format((int) $inspection->defect_count, 0, ',', '.')
                        : null],
                    ['label' => 'Cup notes', 'value' => $inspection?->cup_notes],
                    ['label' => 'Tanggal inspeksi', 'value' => $inspection?->inspected_at?->translatedFormat('d M Y')],
                ],
            ],
            [
                'key' => 'stock',
                'label' => 'Perpindahan stok',
                'icon' => 'ri-exchange-box-line',
                'available' => $movementCount > 0,
                'items' => [
                    ['label' => 'Jumlah pergerakan', 'value' => $movementCount > 0 ? (string) $movementCount : null],
                    ['label' => 'Pergerakan terakhir', 'value' => $movement?->movement_type],
                    ['label' => 'Kuantitas', 'value' => $movement?->quantity_kg !== null
                        ? number_format((float) $movement->quantity_kg, 2, ',', '.') . ' kg'
                        : null],
                    ['label' => 'Waktu', 'value' => $movement?->created_at?->translatedFormat('d M Y H:i')],
                ],
            ],
            [
                'key' => 'trade',
                'label' => 'Perdagangan',
                'icon' => 'ri-hand-coin-line',
                'available' => (bool) $offer || (bool) $contract || (bool) $transaction,
                'items' => [
                    ['label' => 'Kode penawaran', 'value' => $offer?->code],
                    ['label' => 'Arah', 'value' => $offer?->direction],
                    ['label' => 'Status penawaran', 'value' => $offer?->status],
                    ['label' => 'Kode kontrak', 'value' => $contract?->code],
                    ['label' => 'Status kontrak', 'value' => $contract?->status],
                    ['label' => 'Nilai transaksi', 'value' => $transaction?->total_amount !== null
                        ? trim(($transaction->currency ?? '') . ' ' . number_format((float) $transaction->total_amount, 2, ',', '.'))
                        : null],
                ],
            ],
            [
                'key' => 'payment',
                'label' => 'Pembayaran',
                'icon' => 'ri-secure-payment-line',
                'available' => (bool) $payment,
                'items' => [
                    ['label' => 'Kode pembayaran', 'value' => $payment?->code],
                    ['label' => 'Status', 'value' => $payment?->status],
                    ['label' => 'Jumlah', 'value' => $payment?->amount !== null
                        ? trim(($payment->currency ?? '') . ' ' . number_format((float) $payment->amount, 2, ',', '.'))
                        : null],
                    ['label' => 'Metode', 'value' => $payment?->method],
                    ['label' => 'Dikonfirmasi', 'value' => $payment?->confirmed_at?->translatedFormat('d M Y H:i')],
                ],
            ],
        ];
    }

    private function regionFromAddress(?string $address): string
    {
        if (! $address) {
            return 'Lokasi terdaftar';
        }

        $parts = array_values(array_filter(array_map('trim', explode(',', $address))));

        return $parts === [] ? 'Lokasi terdaftar' : end($parts);
    }

    private function isDemoTrace(?CoffeeLot $lot, ?Offer $offer, $inspection): bool
    {
        $haystack = strtoupper(implode(' ', array_filter([
            $lot?->code,
            $lot?->originLand?->name,
            $offer?->code,
            $inspection?->notes,
        ])));

        return str_contains($haystack, 'DEMO') || str_contains($haystack, 'SIMULAT');
    }

    private function isSimulatedSource(?string $source): bool
    {
        $source = strtoupper((string) $source);

        return str_contains($source, 'SIMULAT') || str_contains($source, 'DEMO');
    }
}
