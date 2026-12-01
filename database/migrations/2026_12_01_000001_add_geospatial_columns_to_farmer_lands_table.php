<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmer_lands', function (Blueprint $table) {
            $table->string('land_code', 40)->nullable()->unique();
            $table->text('description')->nullable();
            $table->json('boundary_geojson')->nullable();
            $table->decimal('centroid_latitude', 10, 7)->nullable();
            $table->decimal('centroid_longitude', 10, 7)->nullable();
            $table->decimal('calculated_area_sqm', 16, 2)->nullable();
            $table->decimal('calculated_area_hectare', 12, 4)->nullable();
            $table->unsignedInteger('plant_count')->nullable();
            $table->json('detail_geojson')->nullable();
            $table->timestamp('boundary_updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('farmer_lands', function (Blueprint $table) {
            $table->dropUnique(['land_code']);
            $table->dropColumn([
                'land_code',
                'description',
                'boundary_geojson',
                'centroid_latitude',
                'centroid_longitude',
                'calculated_area_sqm',
                'calculated_area_hectare',
                'plant_count',
                'detail_geojson',
                'boundary_updated_at',
            ]);
        });
    }
};
