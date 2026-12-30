<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculator_cost_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scenario_id')->constrained('calculator_scenarios')->cascadeOnDelete();
            $table->foreignId('snapshot_id')->nullable()->constrained('calculator_result_snapshots')->nullOnDelete();
            $table->string('parameter_code', 100)->nullable();
            $table->string('code', 120);
            $table->string('name');
            $table->string('category', 50);
            $table->string('basis', 40)->default('value');
            $table->decimal('quantity', 20, 4)->default(1);
            $table->string('unit', 40)->nullable();
            $table->decimal('unit_cost', 20, 4)->default(0);
            $table->decimal('amount_per_unit', 20, 4)->default(0);
            $table->decimal('total_amount', 24, 4)->default(0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['scenario_id', 'category']);
            $table->index('snapshot_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculator_cost_items');
    }
};
