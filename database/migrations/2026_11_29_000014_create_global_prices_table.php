<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->restrictOnDelete();
            $table->foreignId('variety_id')->nullable()->constrained('coffee_varieties')->nullOnDelete();
            $table->string('source', 50);
            $table->decimal('price', 18, 6);
            $table->string('currency', 10)->default('USD');
            $table->enum('unit', ['kg', 'lb'])->default('kg');
            $table->date('effective_date');
            $table->timestamp('fetched_at')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['commodity_id', 'source', 'effective_date', 'currency', 'unit'], 'global_prices_unique');
            $table->index(['status', 'effective_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('global_prices');
    }
};
