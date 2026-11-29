<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collector_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('collector_assignments')->cascadeOnDelete();
            $table->foreignId('land_id')->constrained('farmer_lands')->cascadeOnDelete();
            $table->foreignId('collector_id')->constrained('users')->cascadeOnDelete();
            $table->text('report');
            $table->decimal('checked_area', 10, 2);
            $table->string('coffee_type_observed')->nullable();
            $table->string('plant_condition')->nullable();
            $table->json('photos')->nullable();
            $table->enum('recommendation', ['approve', 'reject', 'revision']);
            $table->timestamp('created_at')->nullable();

            $table->index('assignment_id');
            $table->index('land_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collector_reports');
    }
};
