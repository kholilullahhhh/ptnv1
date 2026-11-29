<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->enum('direction', ['purchase', 'sale']);
            $table->foreignId('offerer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('coffee_lots')->nullOnDelete();
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->restrictOnDelete();
            $table->foreignId('variety_id')->nullable()->constrained('coffee_varieties')->nullOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->decimal('quantity_kg', 12, 2);
            $table->decimal('unit_price', 18, 2);
            $table->string('currency', 10)->default('IDR');
            $table->decimal('total_amount', 18, 2);
            $table->enum('status', ['draft', 'pending', 'accepted', 'rejected', 'expired', 'cancelled'])->default('draft');
            $table->date('valid_until')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['offerer_id', 'status']);
            $table->index(['receiver_id', 'status']);
            $table->index('lot_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
