<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menandai lahan yang datanya sudah dilengkapi collector di lapangan.
     * Petani hanya mengisi data dasar; kelengkapan data dicatat terpisah
     * dari status verifikasi agar bisa diaudit.
     */
    public function up(): void
    {
        Schema::table('farmer_lands', function (Blueprint $table) {
            $table->foreignId('completed_by')->nullable()->after('submitted_at')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable()->after('completed_by');
        });
    }

    public function down(): void
    {
        Schema::table('farmer_lands', function (Blueprint $table) {
            $table->dropForeign(['completed_by']);
            $table->dropColumn(['completed_by', 'completed_at']);
        });
    }
};
