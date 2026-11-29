<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farmer_lands', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmer_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('area_hectares', 10, 2);
            $table->foreignId('variety_id')->nullable()->constrained('coffee_varieties')->nullOnDelete();
            $table->integer('planting_year')->nullable();
            $table->json('photos')->nullable();
            $table->enum('status', ['draft', 'submitted', 'verified', 'rejected', 'revision'])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['farmer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmer_lands');
    }
};
