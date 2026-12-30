<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculator_result_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scenario_id')->constrained('calculator_scenarios')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->string('label')->nullable();
            $table->json('inputs');
            $table->json('parameters');
            $table->string('formula_version', 30)->default('1.0');
            $table->json('result');
            $table->string('snapshot_hash', 64);
            $table->foreignId('saved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['scenario_id', 'version']);
            $table->index('snapshot_hash');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculator_result_snapshots');
    }
};
