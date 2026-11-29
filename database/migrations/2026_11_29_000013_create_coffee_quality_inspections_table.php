<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_quality_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lot_id')->constrained('coffee_lots')->cascadeOnDelete();
            $table->foreignId('inspector_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('inspected_at')->nullable();
            $table->decimal('total_score', 5, 2);
            $table->foreignId('grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->decimal('moisture_content', 5, 2)->nullable();
            $table->integer('defect_count')->default(0);
            $table->text('cup_notes')->nullable();
            $table->json('details')->nullable();
            $table->enum('status', ['pending', 'passed', 'failed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('lot_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_quality_inspections');
    }
};
