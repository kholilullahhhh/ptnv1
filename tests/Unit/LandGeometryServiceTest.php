<?php

use App\Services\LandGeometryService;

function landGeometrySquare(float $lon = 106.8, float $lat = -6.2, float $size = 0.001): array
{
    return [
        'type' => 'Polygon',
        'coordinates' => [[
            [$lon, $lat],
            [$lon + $size, $lat],
            [$lon + $size, $lat - $size],
            [$lon, $lat - $size],
            [$lon, $lat],
        ]],
    ];
}

test('area calculation is geodesic and expressed in square metres', function () {
    $service = new LandGeometryService;

    $metrics = $service->analyze(landGeometrySquare());

    // 0.001° x 0.001° di sekitar lintang -6.2 ≈ 12.300 m² (±5%).
    expect($metrics['area_sqm'])->toBeGreaterThan(11500)
        ->and($metrics['area_sqm'])->toBeLessThan(13200)
        ->and($metrics['area_hectare'])->toBeGreaterThan(1.15)
        ->and($metrics['area_hectare'])->toBeLessThan(1.32)
        ->and($metrics['point_count'])->toBe(4)
        ->and($metrics['centroid_lat'])->toBeGreaterThan(-6.21)
        ->and($metrics['centroid_lat'])->toBeLessThan(-6.19)
        ->and($metrics['centroid_lon'])->toBeGreaterThan(106.79)
        ->and($metrics['centroid_lon'])->toBeLessThan(106.81);
});

test('geometry service rejects self-intersecting polygons', function () {
    $service = new LandGeometryService;

    $bowtie = [
        'type' => 'Polygon',
        'coordinates' => [[
            [106.800, -6.200],
            [106.802, -6.202],
            [106.802, -6.200],
            [106.800, -6.202],
            [106.800, -6.200],
        ]],
    ];

    $errors = $service->validationErrors($bowtie);

    expect($errors)->not->toBeEmpty()
        ->and(implode(' ', $errors))->toContain('memotong dirinya sendiri');
});

test('geometry service rejects unclosed rings and out-of-range coordinates', function () {
    $service = new LandGeometryService;

    $unclosed = landGeometrySquare();
    array_pop($unclosed['coordinates'][0]);

    expect($service->validationErrors($unclosed))->not->toBeEmpty();

    $outOfRange = landGeometrySquare();
    $outOfRange['coordinates'][0][0] = [200, -6.2];

    expect($service->validationErrors($outOfRange))->not->toBeEmpty();
});

test('geometry service validates optional detail layers only for real data', function () {
    $service = new LandGeometryService;

    expect($service->detailValidationErrors(null))->toBe([]);

    $valid = [
        'type' => 'FeatureCollection',
        'features' => [[
            'type' => 'Feature',
            'properties' => ['type' => 'water', 'name' => 'Mata air'],
            'geometry' => ['type' => 'Point', 'coordinates' => [106.8, -6.2]],
        ]],
    ];

    expect($service->detailValidationErrors($valid))->toBe([]);

    $invalid = [
        'type' => 'FeatureCollection',
        'features' => [[
            'type' => 'Feature',
            'properties' => ['type' => 'block'],
            'geometry' => ['type' => 'Point', 'coordinates' => [106.8, -6.2]],
        ]],
    ];

    expect($service->detailValidationErrors($invalid))->not->toBeEmpty();
});
