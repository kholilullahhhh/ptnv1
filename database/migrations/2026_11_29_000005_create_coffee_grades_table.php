<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->cascadeOnDelete();
            $table->string('code', 20);
            $table->string('name');
            $table->decimal('min_score', 5, 2)->nullable();
            $table->decimal('max_score', 5, 2)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['commodity_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_grades');
    }
};
