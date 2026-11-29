<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('lot_id')->unique()->constrained('coffee_lots')->restrictOnDelete();
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->restrictOnDelete();
            $table->foreignId('variety_id')->constrained('coffee_varieties')->restrictOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->decimal('quantity_kg', 12, 2)->default(0);
            $table->decimal('reserved_kg', 12, 2)->default(0);
            $table->string('location')->nullable();
            $table->timestamps();

            $table->index(['owner_id', 'commodity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_stocks');
    }
};
