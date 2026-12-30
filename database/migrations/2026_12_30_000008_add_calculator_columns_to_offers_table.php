<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->foreignId('calculator_scenario_id')->nullable()->after('lot_id')->constrained('calculator_scenarios')->nullOnDelete();
            $table->foreignId('calculator_snapshot_id')->nullable()->after('calculator_scenario_id')->constrained('calculator_result_snapshots')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('calculator_snapshot_id');
            $table->dropConstrainedForeignId('calculator_scenario_id');
        });
    }
};
