<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_harvests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('land_id')->constrained('farmer_lands')->cascadeOnDelete();
            $table->foreignId('variety_id')->constrained('coffee_varieties')->restrictOnDelete();
            $table->date('harvest_date');
            $table->string('season', 20);
            $table->decimal('quantity_kg', 12, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['farmer_id', 'harvest_date']);
            $table->index('land_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_harvests');
    }
};
