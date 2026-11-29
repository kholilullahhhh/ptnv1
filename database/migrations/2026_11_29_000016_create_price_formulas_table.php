<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_formulas', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->restrictOnDelete();
            $table->foreignId('variety_id')->nullable()->constrained('coffee_varieties')->nullOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->decimal('processing_cost_per_kg', 18, 2)->default(0);
            $table->decimal('distribution_cost_per_kg', 18, 2)->default(0);
            $table->decimal('margin_percent', 5, 2)->default(0);
            $table->string('target_currency', 10)->default('IDR');
            $table->boolean('is_active')->default(true);
            $table->integer('version')->default(1);
            $table->timestamps();

            $table->index(['commodity_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_formulas');
    }
};
