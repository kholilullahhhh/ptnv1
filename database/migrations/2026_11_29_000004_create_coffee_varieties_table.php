<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_varieties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['commodity_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coffee_varieties');
    }
};
