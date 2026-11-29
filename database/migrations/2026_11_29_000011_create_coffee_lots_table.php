<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_lots', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->foreignId('harvest_id')->nullable()->constrained('coffee_harvests')->nullOnDelete();
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('variety_id')->constrained('coffee_varieties')->restrictOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->restrictOnDelete();
            $table->decimal('quantity_kg', 12, 2);
            $table->decimal('remaining_kg', 12, 2);
            $table->enum('processing_method', ['natural', 'washed', 'honey', 'wet-hulled'])->default('washed');
            $table->enum('status', ['available', 'reserved', 'sold', 'shipped', 'consumed'])->default('available');
            $table->foreignId('origin_land_id')->nullable()->constrained('farmer_lands')->nullOnDelete();
            $table->string('location')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['owner_id', 'status']);
            $table->index('commodity_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_lots');
    }
};
