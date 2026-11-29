<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formula_id')->constrained('price_formulas')->restrictOnDelete();
            $table->foreignId('global_price_id')->constrained('global_prices')->restrictOnDelete();
            $table->foreignId('exchange_rate_id')->constrained('exchange_rates')->restrictOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('coffee_lots')->nullOnDelete();
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->restrictOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->decimal('quantity_kg', 12, 2)->default(1);
            $table->json('inputs');
            $table->decimal('indicative_price', 18, 2);
            $table->string('currency', 10);
            $table->timestamp('calculated_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index('lot_id');
            $table->index('calculated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_calculations');
    }
};
