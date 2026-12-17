<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmer_lands', function (Blueprint $table) {
            $table->decimal('altitude_mdpl', 8, 2)->nullable()->after('planting_year');
        });
    }

    public function down(): void
    {
        Schema::table('farmer_lands', function (Blueprint $table) {
            $table->dropColumn('altitude_mdpl');
        });
    }
};
