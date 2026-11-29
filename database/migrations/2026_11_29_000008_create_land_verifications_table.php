<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('land_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('land_id')->constrained('farmer_lands')->cascadeOnDelete();
            $table->foreignId('collector_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assignment_id')->nullable()->constrained('collector_assignments')->nullOnDelete();
            $table->enum('action', ['approve', 'reject', 'request_revision']);
            $table->text('notes')->nullable();
            $table->decimal('verified_area', 10, 2)->nullable();
            $table->text('condition_report')->nullable();
            $table->json('findings')->nullable();
            $table->json('photos')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index('land_id');
            $table->index('collector_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('land_verifications');
    }
};
