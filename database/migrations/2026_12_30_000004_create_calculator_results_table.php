<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculator_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scenario_id')->unique()->constrained('calculator_scenarios')->cascadeOnDelete();
            $table->json('result');
            $table->string('parameter_snapshot_hash', 64)->nullable();
            $table->decimal('total_farm_cost_per_kg_ceri', 20, 4)->nullable();
            $table->decimal('harga_ceri_merah', 20, 4)->nullable();
            $table->decimal('hpp_per_kg_gb', 20, 4)->nullable();
            $table->decimal('selling_price_per_kg_gb', 20, 4)->nullable();
            $table->decimal('profit_monthly', 24, 4)->nullable();
            $table->decimal('bep_units_kg', 20, 4)->nullable();
            $table->decimal('bep_revenue', 24, 4)->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->foreignId('calculated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('calculated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculator_results');
    }
};
