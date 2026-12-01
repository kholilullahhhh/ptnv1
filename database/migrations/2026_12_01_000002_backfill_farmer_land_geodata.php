<?php

use App\Services\LandGeometryService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Lengkapi data lahan lama agar sesuai dengan fitur visualisasi 2D:
     * - land_code untuk semua lahan yang belum punya kode
     * - metadata centroid/luas dihitung ulang dari boundary yang sudah ada
     *
     * Boundary tidak dibuat untuk lahan yang memang belum memilikinya.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('farmer_lands', 'land_code')) {
            return;
        }

        $geometry = app(LandGeometryService::class);
        $usedCodes = DB::table('farmer_lands')
            ->whereNotNull('land_code')
            ->pluck('land_code')
            ->flip()
            ->all();

        DB::table('farmer_lands')
            ->orderBy('id')
            ->chunkById(100, function ($lands) use ($geometry, &$usedCodes) {
                foreach ($lands as $land) {
                    $updates = [];

                    if (empty($land->land_code)) {
                        do {
                            $code = 'LH-' . now()->format('ym') . '-' . Str::upper(Str::random(6));
                        } while (isset($usedCodes[$code]));

                        $usedCodes[$code] = true;
                        $updates['land_code'] = $code;
                    }

                    if (! empty($land->boundary_geojson)) {
                        try {
                            $boundary = json_decode($land->boundary_geojson, true);

                            if (is_array($boundary)) {
                                $metrics = $geometry->analyze($boundary);

                                $updates['boundary_geojson'] = json_encode($metrics['geometry']);
                                $updates['centroid_latitude'] = $metrics['centroid_lat'];
                                $updates['centroid_longitude'] = $metrics['centroid_lon'];
                                $updates['calculated_area_sqm'] = $metrics['area_sqm'];
                                $updates['calculated_area_hectare'] = $metrics['area_hectare'];
                                $updates['area_hectares'] = round($metrics['area_hectare'], 2);
                                $updates['latitude'] = $metrics['centroid_lat'];
                                $updates['longitude'] = $metrics['centroid_lon'];
                                $updates['boundary_updated_at'] = $land->boundary_updated_at ?? now();
                            }
                        } catch (\Throwable $e) {
                            // Data boundary lama yang tidak valid dibiarkan apa adanya.
                        }
                    }

                    if ($updates !== []) {
                        DB::table('farmer_lands')->where('id', $land->id)->update($updates);
                    }
                }
            });
    }

    public function down(): void
    {
        // Backfill data tidak dibalik agar kode lahan dan metadata tetap konsisten.
    }
};
