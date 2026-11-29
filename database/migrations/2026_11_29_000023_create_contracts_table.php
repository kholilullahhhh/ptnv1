<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->unsignedBigInteger('rfq_id')->nullable();
            $table->unsignedBigInteger('rfq_offer_id')->nullable();
            $table->foreignId('buyer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('seller_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('commodity_id')->constrained('coffee_commodities')->restrictOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->decimal('quantity_kg', 12, 2);
            $table->decimal('unit_price', 18, 2);
            $table->string('currency', 10)->default('USD');
            $table->decimal('total_value', 18, 2);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('fulfilled_quantity_kg', 12, 2)->default(0);
            $table->json('payment_terms')->nullable();
            $table->enum('status', ['draft', 'active', 'partially_fulfilled', 'fulfilled', 'cancelled', 'expired'])->default('draft');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['buyer_id', 'status']);
            $table->index(['seller_id', 'status']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->foreign('contract_id')->references('id')->on('contracts')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['contract_id']);
        });
        Schema::dropIfExists('contracts');
    }
};
