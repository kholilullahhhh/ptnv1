<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculator_scenarios', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('module', 30)->default('full');
            $table->string('status', 20)->default('saved');
            $table->foreignId('commodity_id')->nullable()->constrained('coffee_commodities')->nullOnDelete();
            $table->foreignId('variety_id')->nullable()->constrained('clones')->nullOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->foreignId('land_id')->nullable()->constrained('farmer_lands')->nullOnDelete();
            $table->foreignId('farmer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('coffee_lots')->nullOnDelete();
            $table->foreignId('global_price_id')->nullable()->constrained('global_prices')->nullOnDelete();
            $table->foreignId('exchange_rate_id')->nullable()->constrained('exchange_rates')->nullOnDelete();
            $table->foreignId('price_formula_id')->nullable()->constrained('price_formulas')->nullOnDelete();
            $table->json('inputs')->nullable();
            $table->string('formula_version', 30)->default('1.0');
            $table->timestamp('last_calculated_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['created_by', 'created_at']);
            $table->index(['status', 'module']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculator_scenarios');
    }
};
