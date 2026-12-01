<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Validasi + kalkulasi geometri GeoJSON untuk batas lahan.
 *
 * - Koordinat mengikuti RFC 7946: [longitude, latitude].
 * - Luas dihitung geodesik (spherical excess) dalam m², bukan piksel/planar.
 * - Tidak bergantung pada extension GIS MySQL sehingga aman untuk SQLite/MySQL.
 */
class LandGeometryService
{
    public const EARTH_RADIUS = 6378137.0;

    public const MAX_VERTICES = 2000;

    public const MAX_DETAIL_FEATURES = 500;

    public const DETAIL_TYPES = [
        'block' => ['Polygon'],
        'plant' => ['Point'],
        'tree' => ['Point'],
        'road' => ['LineString', 'Polygon'],
        'building' => ['Point', 'Polygon'],
        'facility' => ['Point', 'Polygon'],
        'water' => ['Point', 'LineString', 'Polygon'],
        'storage' => ['Point', 'Polygon'],
    ];

    /**
     * @return array<int, string> daftar error (kosong jika valid)
     */
    public function validationErrors(mixed $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        try {
            $geometry = $this->parseGeometry($value);
        } catch (InvalidArgumentException $e) {
            return [$e->getMessage()];
        }

        return $this->validateGeometry($geometry);
    }

    /**
     * Hitung metadata tersimpan dari boundary GeoJSON.
     *
     * @return array{geometry: array, area_sqm: float, area_hectare: float, centroid_lat: float, centroid_lon: float, point_count: int}
     */
    public function analyze(mixed $value): array
    {
        $errors = $this->validationErrors($value);

        if ($errors !== []) {
            throw new InvalidArgumentException($errors[0]);
        }

        $geometry = $this->normalizeGeometry($this->parseGeometry($value));
        $polygons = $geometry['type'] === 'Polygon'
            ? [$geometry['coordinates']]
            : $geometry['coordinates'];

        $areaSqm = 0.0;
        $pointCount = 0;
        $weightedLat = 0.0;
        $weightedLon = 0.0;
        $allPositions = [];

        foreach ($polygons as $polygon) {
            $outer = $polygon[0];
            $outerArea = $this->ringArea($outer);
            $holesArea = 0.0;

            foreach (array_slice($polygon, 1) as $hole) {
                $holesArea += $this->ringArea($hole);
            }

            $polygonArea = $outerArea - $holesArea;

            if ($polygonArea <= 0) {
                throw new InvalidArgumentException('Luas batas lahan harus lebih besar dari nol.');
            }

            $areaSqm += $polygonArea;
            $pointCount += $this->pointCount($polygon);
            $allPositions = array_merge($allPositions, array_slice($outer, 0, -1));

            $centroid = $this->ringCentroid($outer);
            $weightedLat += $centroid[1] * $polygonArea;
            $weightedLon += $centroid[0] * $polygonArea;
        }

        if ($areaSqm <= 0) {
            throw new InvalidArgumentException('Luas batas lahan harus lebih besar dari nol.');
        }

        if (abs($weightedLat) < 1e-12 && abs($weightedLon) < 1e-12) {
            $avg = $this->averagePosition($allPositions);
            $centroidLat = $avg[1];
            $centroidLon = $avg[0];
        } else {
            $centroidLat = $weightedLat / $areaSqm;
            $centroidLon = $weightedLon / $areaSqm;
        }

        return [
            'geometry' => $geometry,
            'area_sqm' => round($areaSqm, 2),
            'area_hectare' => round($areaSqm / 10000, 4),
            'centroid_lat' => round($centroidLat, 7),
            'centroid_lon' => round($centroidLon, 7),
            'point_count' => $pointCount,
        ];
    }

    /**
     * @return array<int, string>
     */
    public function detailValidationErrors(mixed $value): array
    {
        if ($value === null || $value === '') {
            return [];
        }

        try {
            $features = $this->extractDetailFeatures($value);
        } catch (InvalidArgumentException $e) {
            return [$e->getMessage()];
        }

        if (count($features) > self::MAX_DETAIL_FEATURES) {
            return ['Detail perkebunan maksimal ' . self::MAX_DETAIL_FEATURES . ' objek.'];
        }

        $errors = [];

        foreach ($features as $index => $feature) {
            $label = 'Objek detail #' . ($index + 1);

            if (! is_array($feature) || ! isset($feature['geometry']) || ! is_array($feature['geometry'])) {
                $errors[] = $label . ' tidak memiliki geometry yang valid.';
                continue;
            }

            $properties = $feature['properties'] ?? [];

            if (! is_array($properties) || empty($properties['type'])) {
                $errors[] = $label . ' wajib memiliki properties.type.';
                continue;
            }

            $type = (string) $properties['type'];

            if (! array_key_exists($type, self::DETAIL_TYPES)) {
                $errors[] = $label . ' memiliki tipe "' . $type . '" yang tidak didukung.';
                continue;
            }

            $geometryType = $feature['geometry']['type'] ?? null;

            if (! in_array($geometryType, self::DETAIL_TYPES[$type], true)) {
                $errors[] = $label . ' tipe "' . $type . '" harus memakai geometri ' . implode('/', self::DETAIL_TYPES[$type]) . '.';
                continue;
            }

            $geometryErrors = $this->validateDetailGeometry($feature['geometry']);
            $errors = array_merge($errors, array_map(fn ($e) => $label . ': ' . $e, $geometryErrors));

            if (count($errors) >= 10) {
                break;
            }
        }

        return array_slice($errors, 0, 10);
    }

    public function normalizeDetails(mixed $value): ?array
    {
        if ($value === null || $value === '') {
            return null;
        }

        $features = $this->extractDetailFeatures($value);
        $normalized = [];

        foreach ($features as $feature) {
            $properties = is_array($feature['properties'] ?? null) ? $feature['properties'] : [];
            $geometry = $this->normalizeDetailGeometry($feature['geometry']);

            $cleanProperties = [
                'type' => (string) ($properties['type'] ?? ''),
            ];

            foreach (['name', 'description'] as $key) {
                if (isset($properties[$key]) && is_scalar($properties[$key])) {
                    $cleanProperties[$key] = mb_substr((string) $properties[$key], 0, 255);
                }
            }

            $normalized[] = [
                'type' => 'Feature',
                'properties' => $cleanProperties,
                'geometry' => $geometry,
            ];
        }

        return [
            'type' => 'FeatureCollection',
            'features' => $normalized,
        ];
    }

    public function pointCountFromGeometry(?array $geometry): int
    {
        if (! is_array($geometry) || empty($geometry['coordinates'])) {
            return 0;
        }

        $count = 0;
        $polygons = ($geometry['type'] ?? null) === 'Polygon'
            ? [$geometry['coordinates']]
            : ($geometry['coordinates'] ?? []);

        foreach ($polygons as $polygon) {
            if (! is_array($polygon)) {
                continue;
            }

            foreach ($polygon as $ring) {
                if (! is_array($ring)) {
                    continue;
                }

                $count += count($ring);

                if (count($ring) > 1 && $this->samePosition($ring[0], $ring[count($ring) - 1])) {
                    $count--;
                }
            }
        }

        return $count;
    }

    /**
     * @return array<string, mixed>
     */
    private function parseGeometry(mixed $value): array
    {
        $decoded = $this->decodeJson($value);

        if (! is_array($decoded)) {
            throw new InvalidArgumentException('GeoJSON batas lahan tidak valid.');
        }

        $type = $decoded['type'] ?? null;

        if ($type === 'Feature') {
            $decoded = $decoded['geometry'] ?? null;

            if (! is_array($decoded)) {
                throw new InvalidArgumentException('Feature GeoJSON tidak memiliki geometry.');
            }

            $type = $decoded['type'] ?? null;
        } elseif ($type === 'FeatureCollection') {
            $features = $decoded['features'] ?? null;

            if (! is_array($features) || $features === []) {
                throw new InvalidArgumentException('FeatureCollection batas lahan kosong.');
            }

            $polygons = [];
            $hasMultiPolygon = false;

            foreach ($features as $feature) {
                if (! is_array($feature)) {
                    continue;
                }

                $feature = $feature['type'] === 'Feature' ? ($feature['geometry'] ?? null) : $feature;

                if (! is_array($feature)) {
                    continue;
                }

                $featureType = $feature['type'] ?? null;

                if ($featureType === 'Polygon') {
                    $polygons[] = $feature['coordinates'] ?? [];
                } elseif ($featureType === 'MultiPolygon') {
                    $hasMultiPolygon = true;
                    foreach ($feature['coordinates'] ?? [] as $polygon) {
                        $polygons[] = $polygon;
                    }
                } else {
                    throw new InvalidArgumentException('FeatureCollection hanya boleh berisi Polygon/MultiPolygon.');
                }
            }

            if ($polygons === []) {
                throw new InvalidArgumentException('FeatureCollection tidak memiliki Polygon.');
            }

            if (! $hasMultiPolygon && count($polygons) === 1) {
                return ['type' => 'Polygon', 'coordinates' => $polygons[0]];
            }

            return ['type' => 'MultiPolygon', 'coordinates' => $polygons];
        }

        if (! in_array($type, ['Polygon', 'MultiPolygon'], true)) {
            throw new InvalidArgumentException('Tipe geometri harus Polygon atau MultiPolygon.');
        }

        if (! isset($decoded['coordinates']) || ! is_array($decoded['coordinates'])) {
            throw new InvalidArgumentException('Koordinat GeoJSON tidak valid.');
        }

        return ['type' => $type, 'coordinates' => $decoded['coordinates']];
    }

    private function decodeJson(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $decoded = json_decode($value, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException('GeoJSON tidak dapat dibaca: ' . json_last_error_msg());
        }

        return $decoded;
    }

    /**
     * @return array<int, string>
     */
    private function validateGeometry(array $geometry): array
    {
        $type = $geometry['type'];
        $coordinates = $geometry['coordinates'];
        $errors = [];
        $totalVertices = 0;

        if ($type === 'Polygon') {
            $polygons = [$coordinates];
        } else {
            $polygons = $coordinates;
        }

        if (! is_array($polygons) || $polygons === []) {
            return ['Polygon tidak memiliki koordinat.'];
        }

        foreach ($polygons as $polygonIndex => $polygon) {
            $label = $type === 'MultiPolygon' ? 'Polygon #' . ($polygonIndex + 1) . ': ' : '';

            if (! is_array($polygon) || $polygon === []) {
                $errors[] = $label . 'ring koordinat tidak valid.';
                continue;
            }

            $ringCount = count($polygon);

            for ($ringIndex = 0; $ringIndex < $ringCount; $ringIndex++) {
                $ring = $polygon[$ringIndex];

                if (! is_array($ring)) {
                    $errors[] = $label . 'ring #' . ($ringIndex + 1) . ' tidak valid.';
                    continue;
                }

                $totalVertices += count($ring);
                $ringErrors = $this->validateRing($ring, $ringIndex === 0);

                foreach ($ringErrors as $ringError) {
                    $errors[] = $label . $ringError;
                }
            }

            if ($ringCount > 1) {
                $outer = $polygon[0];
                $outerArea = is_array($outer) ? $this->ringArea($outer) : 0.0;

                for ($i = 1; $i < $ringCount; $i++) {
                    $hole = $polygon[$i];

                    if (! is_array($hole) || count($hole) < 4) {
                        continue;
                    }

                    if (! $this->pointInRing($hole[0], $outer)) {
                        $errors[] = $label . 'lubang polygon harus berada di dalam batas luar.';
                    }

                    if ($this->ringsIntersect($outer, $hole)) {
                        $errors[] = $label . 'lubang polygon tidak boleh memotong batas luar.';
                    }

                    for ($j = $i + 1; $j < $ringCount; $j++) {
                        if (is_array($polygon[$j]) && $this->ringsIntersect($hole, $polygon[$j])) {
                            $errors[] = $label . 'lubang polygon tidak boleh saling memotong.';
                        }
                    }
                }

                $holesArea = 0.0;

                for ($i = 1; $i < $ringCount; $i++) {
                    if (is_array($polygon[$i])) {
                        $holesArea += $this->ringArea($polygon[$i]);
                    }
                }

                if ($outerArea - $holesArea <= 0) {
                    $errors[] = $label . 'luas batas harus lebih besar dari nol.';
                }
            } elseif (is_array($polygon[0] ?? null) && $this->ringArea($polygon[0]) <= 0) {
                $errors[] = $label . 'luas batas harus lebih besar dari nol.';
            }
        }

        if ($totalVertices > self::MAX_VERTICES) {
            $errors[] = 'Jumlah titik batas melebihi batas maksimal ' . self::MAX_VERTICES . ' titik.';
        }

        return array_values(array_unique($errors));
    }

    /**
     * @return array<int, string>
     */
    private function validateRing(array $ring, bool $isOuter): array
    {
        $label = $isOuter ? 'ring luar' : 'lubang';
        $errors = [];
        $count = count($ring);

        if ($count < 4) {
            return [$label . ' minimal memiliki 4 posisi (3 titik + penutup).'];
        }

        $validPositions = true;
        $unique = [];

        foreach ($ring as $position) {
            if (! is_array($position) || count($position) < 2) {
                $validPositions = false;
                break;
            }

            $lon = $position[0];
            $lat = $position[1];

            if (! is_numeric($lon) || ! is_numeric($lat)) {
                $validPositions = false;
                break;
            }

            $lon = (float) $lon;
            $lat = (float) $lat;

            if ($lon < -180 || $lon > 180) {
                $errors[] = $label . ' memiliki longitude di luar rentang -180..180.';
            }

            if ($lat < -90 || $lat > 90) {
                $errors[] = $label . ' memiliki latitude di luar rentang -90..90.';
            }

            $unique[sprintf('%.7f,%.7f', $lon, $lat)] = true;
        }

        if (! $validPositions) {
            return array_merge($errors, [$label . ' memiliki koordinat yang tidak valid.']);
        }

        if (! $this->samePosition($ring[0], $ring[$count - 1])) {
            $errors[] = $label . ' harus tertutup (titik awal dan akhir harus sama).';
        }

        for ($i = 1; $i < $count; $i++) {
            if ($this->samePosition($ring[$i - 1], $ring[$i])) {
                $errors[] = $label . ' tidak boleh memiliki titik berurutan yang sama.';
                break;
            }
        }

        if (count($unique) < 3) {
            $errors[] = $label . ' minimal memiliki 3 titik unik.';
        }

        if ($this->ringSelfIntersects($ring)) {
            $errors[] = $label . ' memotong dirinya sendiri (self-intersection).';
        }

        if ($errors === [] && $this->ringArea($ring) <= 0) {
            $errors[] = $label . ' memiliki luas nol.';
        }

        return $errors;
    }

    /**
     * @return array<int, string>
     */
    private function validateDetailGeometry(array $geometry): array
    {
        $coordinates = $geometry['coordinates'] ?? null;

        if (! is_array($coordinates)) {
            return ['koordinat tidak valid.'];
        }

        return match ($geometry['type']) {
            'Point' => $this->validatePosition($coordinates),
            'LineString' => $this->validateLineString($coordinates),
            'Polygon' => $this->validatePolygonWithoutHoleRule($coordinates),
            default => ['tipe geometri detail tidak didukung.'],
        };
    }

    /**
     * @return array<int, string>
     */
    private function validatePosition(mixed $position): array
    {
        if (! is_array($position) || count($position) < 2 || ! is_numeric($position[0]) || ! is_numeric($position[1])) {
            return ['koordinat titik tidak valid.'];
        }

        $lon = (float) $position[0];
        $lat = (float) $position[1];

        return ($lon < -180 || $lon > 180 || $lat < -90 || $lat > 90)
            ? ['koordinat titik di luar rentang bumi.']
            : [];
    }

    /**
     * @return array<int, string>
     */
    private function validateLineString(array $line): array
    {
        if (count($line) < 2) {
            return ['garis minimal memiliki 2 titik.'];
        }

        $errors = [];

        foreach ($line as $position) {
            $errors = array_merge($errors, $this->validatePosition($position));
        }

        return $errors;
    }

    /**
     * @return array<int, string>
     */
    private function validatePolygonWithoutHoleRule(array $polygon): array
    {
        if (! is_array($polygon) || $polygon === []) {
            return ['polygon detail tidak memiliki ring.'];
        }

        $errors = [];

        foreach ($polygon as $ring) {
            if (! is_array($ring)) {
                $errors[] = 'ring polygon detail tidak valid.';
                continue;
            }

            $ringErrors = $this->validateRing($ring, true);
            $errors = array_merge($errors, $ringErrors);
        }

        return array_slice($errors, 0, 5);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function extractDetailFeatures(mixed $value): array
    {
        $decoded = $this->decodeJson($value);

        if (! is_array($decoded)) {
            throw new InvalidArgumentException('Detail GeoJSON tidak valid.');
        }

        $type = $decoded['type'] ?? null;

        if ($type === 'FeatureCollection') {
            $features = $decoded['features'] ?? null;

            if (! is_array($features)) {
                throw new InvalidArgumentException('FeatureCollection detail tidak memiliki features.');
            }

            return array_values(array_filter($features, 'is_array'));
        }

        if ($type === 'Feature') {
            return [$decoded];
        }

        if (in_array($type, ['Point', 'LineString', 'Polygon'], true)) {
            return [[
                'type' => 'Feature',
                'properties' => ['type' => 'block'],
                'geometry' => $decoded,
            ]];
        }

        throw new InvalidArgumentException('Detail harus berupa Feature atau FeatureCollection.');
    }

    private function normalizeGeometry(array $geometry): array
    {
        if ($geometry['type'] === 'Polygon') {
            return [
                'type' => 'Polygon',
                'coordinates' => $this->normalizePolygon($geometry['coordinates']),
            ];
        }

        return [
            'type' => 'MultiPolygon',
            'coordinates' => array_map(fn ($polygon) => $this->normalizePolygon($polygon), $geometry['coordinates']),
        ];
    }

    /**
     * @return array<int, array<int, array{0: float, 1: float}>>
     */
    private function normalizePolygon(array $polygon): array
    {
        $normalized = [];

        foreach ($polygon as $index => $ring) {
            $ring = array_map(function ($position) {
                return [
                    round((float) $position[0], 7),
                    round((float) $position[1], 7),
                ];
            }, $ring);

            $this->rewindRing($ring, $index > 0);
            $normalized[] = $ring;
        }

        return $normalized;
    }

    private function normalizeDetailGeometry(array $geometry): array
    {
        $round = function ($position) {
            return [round((float) $position[0], 7), round((float) $position[1], 7)];
        };

        $coordinates = match ($geometry['type']) {
            'Point' => $round($geometry['coordinates']),
            'LineString' => array_map($round, $geometry['coordinates']),
            'Polygon' => array_map(fn ($ring) => array_map($round, $ring), $geometry['coordinates']),
            default => $geometry['coordinates'],
        };

        return ['type' => $geometry['type'], 'coordinates' => $coordinates];
    }

    /**
     * @param  array<int, array{0: float|int, 1: float|int}>  $ring
     */
    private function rewindRing(array &$ring, bool $clockwise): void
    {
        $area = $this->planarRingArea($ring);

        if (($clockwise && $area > 0) || (! $clockwise && $area < 0)) {
            $ring = array_reverse($ring);
        }
    }

    /**
     * @param  array<int, array{0: float|int, 1: float|int}>  $ring
     */
    private function ringArea(array $ring): float
    {
        $total = 0.0;
        $count = count($ring);

        for ($i = 0; $i < $count - 1; $i++) {
            $lon1 = deg2rad((float) $ring[$i][0]);
            $lat1 = deg2rad((float) $ring[$i][1]);
            $lon2 = deg2rad((float) $ring[$i + 1][0]);
            $lat2 = deg2rad((float) $ring[$i + 1][1]);

            $total += ($lon2 - $lon1) * (2 + sin($lat1) + sin($lat2));
        }

        return abs($total * self::EARTH_RADIUS * self::EARTH_RADIUS / 2);
    }

    /**
     * @param  array<int, array{0: float|int, 1: float|int}>  $ring
     * @return array{0: float, 1: float} [lon, lat]
     */
    private function ringCentroid(array $ring): array
    {
        $count = count($ring);

        if ($count < 4) {
            return $this->averagePosition($ring);
        }

        $meanLat = 0.0;

        for ($i = 0; $i < $count - 1; $i++) {
            $meanLat += (float) $ring[$i][1];
        }

        $meanLat = deg2rad($meanLat / max(1, $count - 1));
        $cosLat = cos($meanLat) ?: 1.0;

        $area2 = 0.0;
        $cx = 0.0;
        $cy = 0.0;

        for ($i = 0; $i < $count - 1; $i++) {
            $x1 = (float) $ring[$i][0] * $cosLat;
            $y1 = (float) $ring[$i][1];
            $x2 = (float) $ring[$i + 1][0] * $cosLat;
            $y2 = (float) $ring[$i + 1][1];
            $cross = $x1 * $y2 - $x2 * $y1;

            $area2 += $cross;
            $cx += ($x1 + $x2) * $cross;
            $cy += ($y1 + $y2) * $cross;
        }

        if (abs($area2) < 1e-12) {
            return $this->averagePosition($ring);
        }

        $area = $area2 / 2;
        $lon = ($cx / (6 * $area)) / $cosLat;
        $lat = $cy / (6 * $area);

        return [$lon, $lat];
    }

    /**
     * @param  array<int, array{0: float|int, 1: float|int}>  $positions
     * @return array{0: float, 1: float}
     */
    private function averagePosition(array $positions): array
    {
        $positions = array_values(array_filter($positions, fn ($p) => is_array($p) && count($p) >= 2));

        if ($positions === []) {
            return [0.0, 0.0];
        }

        $lon = 0.0;
        $lat = 0.0;

        foreach ($positions as $position) {
            $lon += (float) $position[0];
            $lat += (float) $position[1];
        }

        return [$lon / count($positions), $lat / count($positions)];
    }

    /**
     * @param  array<int, array<int, array{0: float|int, 1: float|int}>>  $polygon
     */
    private function pointCount(array $polygon): int
    {
        $count = 0;

        foreach ($polygon as $ring) {
            $count += count($ring);

            if (count($ring) > 1 && $this->samePosition($ring[0], $ring[count($ring) - 1])) {
                $count--;
            }
        }

        return $count;
    }

    /**
     * @param  array{0: float|int, 1: float|int}  $a
     * @param  array{0: float|int, 1: float|int}  $b
     */
    private function samePosition(array $a, array $b): bool
    {
        return abs((float) $a[0] - (float) $b[0]) < 1e-9
            && abs((float) $a[1] - (float) $b[1]) < 1e-9;
    }

    /**
     * @param  array<int, array{0: float|int, 1: float|int}>  $ring
     */
    private function ringSelfIntersects(array $ring): bool
    {
        $segments = count($ring) - 1;

        for ($i = 0; $i < $segments; $i++) {
            for ($j = $i + 1; $j < $segments; $j++) {
                if ($j === $i + 1) {
                    continue;
                }

                if ($i === 0 && $j === $segments - 1) {
                    continue;
                }

                if ($this->segmentsIntersect($ring[$i], $ring[$i + 1], $ring[$j], $ring[$j + 1])) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param  array<int, array{0: float|int, 1: float|int}>  $ringA
     * @param  array<int, array{0: float|int, 1: float|int}>  $ringB
     */
    private function ringsIntersect(array $ringA, array $ringB): bool
    {
        $countA = count($ringA) - 1;
        $countB = count($ringB) - 1;

        for ($i = 0; $i < $countA; $i++) {
            for ($j = 0; $j < $countB; $j++) {
                if ($this->segmentsIntersect($ringA[$i], $ringA[$i + 1], $ringB[$j], $ringB[$j + 1])) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param  array{0: float|int, 1: float|int}  $p1
     * @param  array{0: float|int, 1: float|int}  $q1
     * @param  array{0: float|int, 1: float|int}  $p2
     * @param  array{0: float|int, 1: float|int}  $q2
     */
    private function segmentsIntersect(array $p1, array $q1, array $p2, array $q2): bool
    {
        $o1 = $this->orientation($p1, $q1, $p2);
        $o2 = $this->orientation($p1, $q1, $q2);
        $o3 = $this->orientation($p2, $q2, $p1);
        $o4 = $this->orientation($p2, $q2, $q1);

        if ($o1 !== 0 && $o2 !== 0 && $o3 !== 0 && $o4 !== 0 && $o1 !== $o2 && $o3 !== $o4) {
            return true;
        }

        return ($o1 === 0 && $this->onSegment($p1, $p2, $q1))
            || ($o2 === 0 && $this->onSegment($p1, $q2, $q1))
            || ($o3 === 0 && $this->onSegment($p2, $p1, $q2))
            || ($o4 === 0 && $this->onSegment($p2, $q1, $q2));
    }

    /**
     * @param  array{0: float|int, 1: float|int}  $p
     * @param  array{0: float|int, 1: float|int}  $q
     * @param  array{0: float|int, 1: float|int}  $r
     */
    private function orientation(array $p, array $q, array $r): int
    {
        $value = ((float) $q[1] - (float) $p[1]) * ((float) $r[0] - (float) $q[0])
            - ((float) $q[0] - (float) $p[0]) * ((float) $r[1] - (float) $q[1]);

        if (abs($value) < 1e-12) {
            return 0;
        }

        return $value > 0 ? 1 : 2;
    }

    /**
     * @param  array{0: float|int, 1: float|int}  $p
     * @param  array{0: float|int, 1: float|int}  $q
     * @param  array{0: float|int, 1: float|int}  $r
     */
    private function onSegment(array $p, array $q, array $r): bool
    {
        return (float) $q[0] <= max((float) $p[0], (float) $r[0])
            && (float) $q[0] >= min((float) $p[0], (float) $r[0])
            && (float) $q[1] <= max((float) $p[1], (float) $r[1])
            && (float) $q[1] >= min((float) $p[1], (float) $r[1]);
    }

    /**
     * @param  array{0: float|int, 1: float|int}  $point
     * @param  array<int, array{0: float|int, 1: float|int}>  $ring
     */
    private function pointInRing(array $point, array $ring): bool
    {
        $count = count($ring);
        $inside = false;

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            $xi = (float) $ring[$i][0];
            $yi = (float) $ring[$i][1];
            $xj = (float) $ring[$j][0];
            $yj = (float) $ring[$j][1];

            if ((($yi > (float) $point[1]) !== ($yj > (float) $point[1]))
                && ((float) $point[0] < ($xj - $xi) * ((float) $point[1] - $yi) / ($yj - $yi) + $xi)) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    /**
     * @param  array<int, array{0: float|int, 1: float|int}>  $ring
     */
    private function planarRingArea(array $ring): float
    {
        $count = count($ring);

        if ($count < 4) {
            return 0.0;
        }

        $meanLat = deg2rad(array_sum(array_map(fn ($p) => (float) $p[1], array_slice($ring, 0, -1))) / ($count - 1));
        $cosLat = cos($meanLat) ?: 1.0;
        $area = 0.0;

        for ($i = 0; $i < $count - 1; $i++) {
            $x1 = (float) $ring[$i][0] * $cosLat;
            $y1 = (float) $ring[$i][1];
            $x2 = (float) $ring[$i + 1][0] * $cosLat;
            $y2 = (float) $ring[$i + 1][1];
            $area += $x1 * $y2 - $x2 * $y1;
        }

        return $area / 2;
    }
}
