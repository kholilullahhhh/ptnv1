<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Setiap petani wajib terhubung ke satu kelompok petani, dan setiap kelompok
 * memiliki satu ketua (user dengan role farmer yang berlabel "Ketua Petani").
 *
 * Relasi:
 *   farmer_groups.leader_user_id -> users.id
 *   farmer_profiles.farmer_group_id -> farmer_groups.id
 *
 * Migration juga menautkan profil petani lama ke satu kelompok penampung agar
 * invariant "setiap petani punya kelompok" tetap benar untuk data yang sudah ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('farmer_groups')) {
            Schema::create('farmer_groups', function (Blueprint $table) {
                $table->id();
                $table->string('name', 150);
                $table->foreignId('leader_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->text('address')->nullable();
                $table->string('village', 100)->nullable();
                $table->string('district', 100)->nullable();
                $table->string('phone', 30)->nullable();
                $table->date('founded_at')->nullable();
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->text('notes')->nullable();
                $table->softDeletes();
                $table->timestamps();

                // Satu user hanya boleh menjadi ketua satu kelompok.
                $table->unique('leader_user_id');
                $table->index('name');
                $table->index('status');
            });
        }

        if (! Schema::hasTable('farmer_profiles')) {
            return;
        }

        if (! Schema::hasColumn('farmer_profiles', 'farmer_group_id')) {
            Schema::table('farmer_profiles', function (Blueprint $table) {
                $table->foreignId('farmer_group_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('farmer_groups')
                    ->nullOnDelete();
                $table->date('joined_at')->nullable()->after('farmer_group_id');
            });
        }

        $nikColumn = collect(Schema::getColumns('farmer_profiles'))->firstWhere('name', 'nik');

        if ($nikColumn && $nikColumn['nullable'] === false) {
            // Registrasi mandiri belum mengumpulkan NIK; profil dilengkapi belakangan.
            Schema::table('farmer_profiles', function (Blueprint $table) {
                $table->string('nik', 20)->nullable()->change();
            });
        }

        $this->backfillExistingFarmers();
    }

    public function down(): void
    {
        if (Schema::hasTable('farmer_profiles')) {
            $hasNullNik = DB::table('farmer_profiles')->whereNull('nik')->exists();

            if (Schema::hasColumn('farmer_profiles', 'farmer_group_id')) {
                Schema::table('farmer_profiles', function (Blueprint $table) {
                    $table->dropConstrainedForeignId('farmer_group_id');
                });
            }

            if (Schema::hasColumn('farmer_profiles', 'joined_at')) {
                Schema::table('farmer_profiles', function (Blueprint $table) {
                    $table->dropColumn('joined_at');
                });
            }

            // Jangan paksa NOT NULL bila masih ada NIK kosong.
            if (! $hasNullNik) {
                Schema::table('farmer_profiles', function (Blueprint $table) {
                    $table->string('nik', 20)->nullable(false)->change();
                });
            }
        }

        if (Schema::hasTable('farmer_groups')) {
            Schema::dropIfExists('farmer_groups');
        }
    }

    private function backfillExistingFarmers(): void
    {
        $hasUngrouped = DB::table('farmer_profiles')
            ->whereNull('deleted_at')
            ->whereNull('farmer_group_id')
            ->exists();

        if (! $hasUngrouped) {
            return;
        }

        $leaderId = DB::table('farmer_profiles')
            ->whereNull('deleted_at')
            ->whereNull('farmer_group_id')
            ->orderBy('id')
            ->value('user_id');

        if (! $leaderId) {
            return;
        }

        $now = now();

        $groupId = DB::table('farmer_groups')->insertGetId([
            'name' => 'Kelompok Petani Umum',
            'leader_user_id' => $leaderId,
            'status' => 'active',
            'notes' => 'Dibuat otomatis saat migrasi skema kelompok petani.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('farmer_profiles')
            ->whereNull('deleted_at')
            ->whereNull('farmer_group_id')
            ->update([
                'farmer_group_id' => $groupId,
                'joined_at' => $now->toDateString(),
                'updated_at' => $now,
            ]);
    }
};
