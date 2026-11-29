<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lot_lineages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('source_lot_id')->constrained('coffee_lots')->cascadeOnDelete();
            $table->foreignId('target_lot_id')->constrained('coffee_lots')->cascadeOnDelete();
            $table->decimal('quantity_kg', 12, 2);
            $table->timestamp('created_at')->nullable();

            $table->index('target_lot_id');
            $table->index('source_lot_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lot_lineages');
    }
};
