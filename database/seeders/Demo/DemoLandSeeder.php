<?php

namespace Database\Seeders\Demo;

use App\Models\CollectorAssignment;
use App\Models\CollectorReport;
use App\Models\CoffeeVariety;
use App\Models\FarmerLand;
use App\Models\LandVerification;
use App\Services\LandGeometryService;
use Illuminate\Database\Seeder;

class DemoLandSeeder extends Seeder
{
    public function run(): void
    {
        $farmers = DemoUserSeeder::usersByRole('farmer');
        $collectors = DemoUserSeeder::usersByRole('collector');
        $admin = DemoUserSeeder::usersByRole('admin')->first();
        // Fokus Robusta: lahan demo hanya memakai varietas Robusta.
        $varieties = CoffeeVariety::whereHas('commodity', fn ($query) => $query->where('slug', 'robusta'))
            ->orderBy('id')
            ->get();

        if ($varieties->isEmpty()) {
            $varieties = CoffeeVariety::orderBy('id')->get();
        }
        if ($farmers->isEmpty() || $collectors->isEmpty() || $varieties->isEmpty() || ! $admin) {
            return;
        }

        $geometry = app(LandGeometryService::class);

        $statuses = [
            'verified','verified','verified','verified','verified','verified','verified','verified','verified','verified',
            'submitted','submitted','submitted','submitted','submitted',
            'draft','draft','draft','draft','draft',
            'revision','revision','revision',
            'rejected','rejected',
        ];

        for ($i = 1; $i <= 25; $i++) {
            $farmer = $farmers[($i - 1) % $farmers->count()];
            $collector = $collectors[($i - 1) % $collectors->count()];
            $variety = $varieties[($i - 1) % $varieties->count()];
            $status = $statuses[$i - 1];
            $name = 'Lahan Demo ' . str_pad((string) $i, 2, '0', STR_PAD_LEFT);

            // Sebar lahan ke berbagai wilayah Sumatra agar tidak menumpuk di satu titik.
            $placement = $this->sumatraPlacement($i);
            [$latitude, $longitude] = [$placement['lat'], $placement['lon']];
            $targetHectares = 1 + ($i % 5) * 0.75;

            $boundary = $this->buildBoundary($geometry, $latitude, $longitude, $targetHectares, $i);
            $metrics = $geometry->analyze($boundary);
            $areaHectares = round($metrics['area_hectare'], 2);
            $detail = $this->buildDetails($geometry, $metrics['geometry'], $i);

            $land = FarmerLand::updateOrCreate(
                ['farmer_id' => $farmer->id, 'name' => $name],
                [
                    'address' => 'Blok ' . $i . ', Desa Kopi Demo, ' . $placement['label'],
                    'description' => '[DEMO] Lahan ' . $name . ' dengan batas polygon dan layer detail untuk demonstrasi visualisasi 2D.',
                    'latitude' => $metrics['centroid_lat'],
                    'longitude' => $metrics['centroid_lon'],
                    'area_hectares' => $areaHectares,
                    'boundary_geojson' => $metrics['geometry'],
                    'centroid_latitude' => $metrics['centroid_lat'],
                    'centroid_longitude' => $metrics['centroid_lon'],
                    'calculated_area_sqm' => $metrics['area_sqm'],
                    'calculated_area_hectare' => $metrics['area_hectare'],
                    'plant_count' => (int) round($areaHectares * 550),
                    'detail_geojson' => $detail,
                    'boundary_updated_at' => now(),
                    'variety_id' => $variety->id,
                    'planting_year' => 2018 + ($i % 6),
                    'altitude_mdpl' => $placement['altitude'],
                    'photos' => null,
                    'status' => $status,
                    'submitted_at' => in_array($status, ['draft'], true) ? null : now()->subDays(40 - $i),
                ]
            );

            // Baris lama yang dibuat sebelum fitur land_code ada.
            if (empty($land->land_code)) {
                $land->updateQuietly(['land_code' => FarmerLand::generateLandCode()]);
            }

            $assignmentStatus = match ($status) {
                'draft' => null,
                'submitted' => ($i % 2 === 0 ? 'in_progress' : 'assigned'),
                'verified', 'rejected', 'revision' => 'completed',
                default => 'assigned',
            };

            if ($assignmentStatus) {
                $assignment = CollectorAssignment::updateOrCreate(
                    ['land_id' => $land->id, 'collector_id' => $collector->id],
                    [
                        'assigned_by' => $admin->id,
                        'status' => $assignmentStatus,
                        'assigned_at' => now()->subDays(35 - ($i % 20)),
                        'completed_at' => $assignmentStatus === 'completed' ? now()->subDays(20 - ($i % 15)) : null,
                    ]
                );

                if ($assignmentStatus === 'completed') {
                    $action = match ($status) {
                        'verified' => 'approve',
                        'rejected' => 'reject',
                        'revision' => 'request_revision',
                        default => 'approve',
                    };
                    $recommendation = $action === 'request_revision' ? 'revision' : $action;

                    CollectorReport::updateOrCreate(
                        ['assignment_id' => $assignment->id, 'land_id' => $land->id, 'collector_id' => $collector->id],
                        [
                            'report' => '[DEMO] Laporan survei lahan ' . $land->name . '. Kondisi tanaman terpantau dan dicatat untuk kebutuhan demo.',
                            'checked_area' => $land->area_hectares,
                            'coffee_type_observed' => $variety->name,
                            'plant_condition' => $status === 'rejected' ? 'Perlu perbaikan data/batas lahan' : 'Baik',
                            'photos' => null,
                            'recommendation' => $recommendation,
                            'created_at' => now()->subDays(20 - ($i % 15)),
                        ]
                    );

                    LandVerification::updateOrCreate(
                        ['land_id' => $land->id, 'collector_id' => $collector->id, 'assignment_id' => $assignment->id],
                        [
                            'action' => $action,
                            'notes' => '[DEMO] Verifikasi oleh collector untuk skenario ' . $status . '.',
                            'verified_area' => $action === 'reject' ? null : $land->area_hectares,
                            'condition_report' => $status === 'verified' ? 'Lahan sesuai data yang diajukan.' : 'Ada catatan verifikasi demo.',
                            'findings' => ['demo' => true, 'status' => $status],
                            'photos' => null,
                            'verified_at' => now()->subDays(20 - ($i % 15)),
                        ]
                    );
                }
            }
        }
    }

    /**
     * Penempatan lahan demo tersebar di 12 wilayah Sumatra (Aceh s.d. Bangka
     * Belitung), bukan menumpuk di satu grid. Lahan ke-n menempati wilayah
     * ke-(n mod jumlah wilayah); lahan berikutnya di wilayah yang sama diberi
     * offset ~4-6 km agar polygon tidak saling tumpang tindih.
     *
     * @return array{label: string, lat: float, lon: float, altitude: int}
     */
    private function sumatraPlacement(int $index): array
    {
        $regions = [
            ['label' => 'Aceh Besar, Aceh', 'lat' => 5.5500, 'lon' => 95.3200, 'altitude' => 750],
            ['label' => 'Lhokseumawe, Aceh', 'lat' => 5.1800, 'lon' => 97.1300, 'altitude' => 120],
            ['label' => 'Deli Serdang, Sumatera Utara', 'lat' => 3.4500, 'lon' => 98.6700, 'altitude' => 650],
            ['label' => 'Labuhanbatu, Sumatera Utara', 'lat' => 2.2400, 'lon' => 99.9500, 'altitude' => 150],
            ['label' => 'Dharmasraya, Sumatera Barat', 'lat' => -1.0300, 'lon' => 101.3800, 'altitude' => 450],
            ['label' => 'Kampar, Riau', 'lat' => 0.2800, 'lon' => 101.0300, 'altitude' => 180],
            ['label' => 'Merangin, Jambi', 'lat' => -2.4300, 'lon' => 102.2600, 'altitude' => 700],
            ['label' => 'Muara Enim, Sumatera Selatan', 'lat' => -3.6400, 'lon' => 103.7800, 'altitude' => 350],
            ['label' => 'Rejang Lebong, Bengkulu', 'lat' => -3.4700, 'lon' => 102.5600, 'altitude' => 950],
            ['label' => 'Tanggamus, Lampung', 'lat' => -5.5500, 'lon' => 104.6500, 'altitude' => 800],
            ['label' => 'Way Kanan, Lampung', 'lat' => -4.4500, 'lon' => 104.3500, 'altitude' => 250],
            ['label' => 'Bangka, Kepulauan Bangka Belitung', 'lat' => -2.1300, 'lon' => 106.1100, 'altitude' => 60],
        ];

        $regionIndex = ($index - 1) % count($regions);
        $occurrence = intdiv($index - 1, count($regions));
        $region = $regions[$regionIndex];

        $latOffsets = [0.0, 0.0500, -0.0450, 0.0250];
        $lonOffsets = [0.0, 0.0400, 0.0600, -0.0500];

        return [
            'label' => $region['label'],
            'altitude' => (int) max(0, $region['altitude'] + $occurrence * 35),
            'lat' => round($region['lat'] + $latOffsets[$occurrence % count($latOffsets)], 7),
            'lon' => round($region['lon'] + $lonOffsets[$occurrence % count($lonOffsets)], 7),
        ];
    }

    /**
     * Bangun polygon heksagon tidak beraturan dengan luas mendekati target.
     *
     * @return array<string, mixed>
     */
    private function buildBoundary(
        LandGeometryService $geometry,
        float $latitude,
        float $longitude,
        float $targetHectares,
        int $seed
    ): array {
        $targetSqm = $targetHectares * 10000;
        $radius = sqrt($targetSqm / (1.5 * sqrt(3)));

        $ring = $this->hexagon($latitude, $longitude, $radius, $seed);
        $initial = $geometry->analyze(['type' => 'Polygon', 'coordinates' => [$ring]]);

        $scale = sqrt($targetSqm / max(1.0, $initial['area_sqm']));
        $ring = $this->scaleRing($ring, $scale);

        return ['type' => 'Polygon', 'coordinates' => [$ring]];
    }

    /**
     * Layer detail demo: blok, tanaman, air, dan beberapa fasilitas.
     *
     * @param  array<string, mixed>  $boundary
     * @return array<string, mixed>|null
     */
    private function buildDetails(LandGeometryService $geometry, array $boundary, int $seed): ?array
    {
        if ($seed % 4 === 0) {
            return null;
        }

        $ring = $boundary['coordinates'][0] ?? [];

        if (count($ring) < 4) {
            return null;
        }

        $points = array_slice($ring, 0, -1);
        $centerLon = array_sum(array_column($points, 0)) / count($points);
        $centerLat = array_sum(array_column($points, 1)) / count($points);

        $block = $this->scaleRing($ring, 0.42);
        $road = $this->scaleRing($ring, 0.78);

        $features = [
            [
                'type' => 'Feature',
                'properties' => ['type' => 'block', 'name' => 'Blok utama', 'description' => 'Area tanaman kopi demo'],
                'geometry' => ['type' => 'Polygon', 'coordinates' => [$block]],
            ],
            [
                'type' => 'Feature',
                'properties' => ['type' => 'plant', 'name' => 'Pohon sampel'],
                'geometry' => ['type' => 'Point', 'coordinates' => [round($centerLon, 7), round($centerLat, 7)]],
            ],
            [
                'type' => 'Feature',
                'properties' => ['type' => 'water', 'name' => 'Mata air'],
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => $this->pointToward($centerLon, $centerLat, $points[0][0], $points[0][1], 0.55),
                ],
            ],
        ];

        if ($seed % 2 === 0) {
            $features[] = [
                'type' => 'Feature',
                'properties' => ['type' => 'road', 'name' => 'Jalan kebun'],
                'geometry' => ['type' => 'LineString', 'coordinates' => [$road[1], $road[4]]],
            ];
        }

        if ($seed % 3 === 0) {
            $features[] = [
                'type' => 'Feature',
                'properties' => ['type' => 'storage', 'name' => 'Gudang hasil'],
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => $this->pointToward($centerLon, $centerLat, $points[2][0], $points[2][1], 0.55),
                ],
            ];
        }

        if ($seed % 5 === 0) {
            $features[] = [
                'type' => 'Feature',
                'properties' => ['type' => 'building', 'name' => 'Pos panen'],
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => $this->pointToward($centerLon, $centerLat, $points[3][0], $points[3][1], 0.45),
                ],
            ];
            $features[] = [
                'type' => 'Feature',
                'properties' => ['type' => 'facility', 'name' => 'Fasilitas sortir'],
                'geometry' => [
                    'type' => 'Point',
                    'coordinates' => $this->pointToward($centerLon, $centerLat, $points[5][0], $points[5][1], 0.5),
                ],
            ];
        }

        $collection = ['type' => 'FeatureCollection', 'features' => $features];

        if ($geometry->detailValidationErrors($collection) !== []) {
            return null;
        }

        return $geometry->normalizeDetails($collection);
    }

    /**
     * @return array<int, array{0: float, 1: float}>
     */
    private function hexagon(float $latitude, float $longitude, float $radius, int $seed): array
    {
        $latScale = 110574.0;
        $lonScale = 111320.0 * max(0.1, cos(deg2rad($latitude)));
        $jitter = [1.0, 0.9, 1.06, 0.94, 1.08, 0.88];
        $offset = deg2rad(($seed * 37) % 360);
        $ring = [];

        for ($i = 0; $i < 6; $i++) {
            $angle = $offset + ($i * 2 * M_PI / 6);
            $factor = $jitter[($seed + $i) % count($jitter)];
            $dx = cos($angle) * $radius * $factor;
            $dy = sin($angle) * $radius * $factor;

            $ring[] = [
                round($longitude + $dx / $lonScale, 7),
                round($latitude + $dy / $latScale, 7),
            ];
        }

        $ring[] = $ring[0];

        return $ring;
    }

    /**
     * Skalakan ring terhadap titik pusatnya lalu tutup kembali.
     *
     * @param  array<int, array{0: float, 1: float}>  $ring
     * @return array<int, array{0: float, 1: float}>
     */
    private function scaleRing(array $ring, float $scale): array
    {
        $points = array_slice($ring, 0, -1);

        if ($points === []) {
            return $ring;
        }

        $centerLon = array_sum(array_column($points, 0)) / count($points);
        $centerLat = array_sum(array_column($points, 1)) / count($points);

        $scaled = array_map(
            fn (array $position) => [
                round($centerLon + ($position[0] - $centerLon) * $scale, 7),
                round($centerLat + ($position[1] - $centerLat) * $scale, 7),
            ],
            $points
        );

        $scaled[] = $scaled[0];

        return $scaled;
    }

    /**
     * @return array{0: float, 1: float}
     */
    private function pointToward(
        float $centerLon,
        float $centerLat,
        float $pointLon,
        float $pointLat,
        float $fraction
    ): array {
        return [
            round($centerLon + ($pointLon - $centerLon) * $fraction, 7),
            round($centerLat + ($pointLat - $centerLat) * $fraction, 7),
        ];
    }
}
