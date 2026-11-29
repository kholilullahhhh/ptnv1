<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->string('currency', 10);
            $table->decimal('rate', 18, 6);
            $table->date('rate_date');
            $table->string('source', 50)->default('manual');
            $table->timestamps();

            $table->unique(['currency', 'rate_date', 'source']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
