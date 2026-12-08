<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ganti istilah "pengepul" menjadi "kelompok" pada data yang sudah tersimpan.
 *
 * Perubahan kode (role, tipe organisasi, view, konten) sudah memakai "kelompok";
 * migration ini menyelaraskan database lama tanpa kehilangan hak akses/menu.
 */
return new class extends Migration
{
    public function up(): void
    {
        $this->renameRole('pengepul', 'kelompok', 'Kelompok');

        if ($this->organizationTypeAllows('pengepul')) {
            Schema::withoutForeignKeyConstraints(function (): void {
                // Longgarkan enum agar nilai baru bisa masuk, ubah data, lalu rapikan enum.
                $this->changeOrganizationType(['pengepul', 'kelompok', 'cooperative', 'exporter']);
                DB::table('organizations')->where('type', 'pengepul')->update(['type' => 'kelompok']);
                $this->changeOrganizationType(['kelompok', 'cooperative', 'exporter']);
            });
        }

        $this->replaceOrganizationText('Pengepul', 'Kelompok');
        $this->replaceUserText('Pengepul', 'Kelompok', 'pengepul', 'kelompok');
    }

    public function down(): void
    {
        $this->renameRole('kelompok', 'pengepul', 'Pengepul');

        if ($this->organizationTypeAllows('kelompok')) {
            Schema::withoutForeignKeyConstraints(function (): void {
                $this->changeOrganizationType(['kelompok', 'pengepul', 'cooperative', 'exporter']);
                DB::table('organizations')->where('type', 'kelompok')->update(['type' => 'pengepul']);
                $this->changeOrganizationType(['pengepul', 'cooperative', 'exporter']);
            });
        }

        $this->replaceOrganizationText('Kelompok', 'Pengepul');
        $this->replaceUserText('Kelompok', 'Pengepul', 'kelompok', 'pengepul');
    }

    /**
     * Cek definisi kolom enum `type` (bukan baris data) agar database lama yang
     * belum punya baris organisasi tetap ikut diperbaiki.
     */
    private function organizationTypeAllows(string $value): bool
    {
        if (! Schema::hasTable('organizations')) {
            return false;
        }

        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'sqlite') {
            $row = DB::selectOne("SELECT sql FROM sqlite_master WHERE type = 'table' AND name = 'organizations'");
            $definition = strtolower((string) ($row->sql ?? ''));
        } elseif (in_array($driver, ['mysql', 'mariadb', 'pgsql'], true)) {
            $definition = '';

            foreach (Schema::getColumns('organizations') as $column) {
                if (($column['name'] ?? null) === 'type') {
                    $definition = strtolower((string) ($column['type'] ?? ''));
                    break;
                }
            }
        } else {
            return DB::table('organizations')->where('type', $value)->exists();
        }

        return str_contains($definition, "'" . $value . "'");
    }

    /**
     * @param  list<string>  $types
     */
    private function changeOrganizationType(array $types): void
    {
        Schema::table('organizations', function (Blueprint $table) use ($types) {
            $table->enum('type', $types)->change();
        });
    }

    /**
     * Pindahkan role lama ke role baru; bila role baru sudah ada, gabungkan grant menunya.
     */
    private function renameRole(string $fromSlug, string $toSlug, string $toName): void
    {
        if (! Schema::hasTable('roles')) {
            return;
        }

        $legacy = DB::table('roles')->where('slug', $fromSlug)->first();

        if (! $legacy) {
            return;
        }

        $target = DB::table('roles')->where('slug', $toSlug)->first();

        if (! $target) {
            DB::table('roles')->where('id', $legacy->id)->update([
                'slug' => $toSlug,
                'name' => $toName,
            ]);

            return;
        }

        if ((int) $target->id === (int) $legacy->id) {
            return;
        }

        foreach (DB::table('role_menu')->where('role_id', $legacy->id)->get() as $grant) {
            $existing = DB::table('role_menu')
                ->where('role_id', $target->id)
                ->where('menu_id', $grant->menu_id)
                ->first();

            if ($existing) {
                DB::table('role_menu')->where('id', $existing->id)->update([
                    'can_create' => (bool) $existing->can_create || (bool) $grant->can_create,
                    'can_read' => (bool) $existing->can_read || (bool) $grant->can_read,
                    'can_update' => (bool) $existing->can_update || (bool) $grant->can_update,
                    'can_delete' => (bool) $existing->can_delete || (bool) $grant->can_delete,
                ]);

                continue;
            }

            DB::table('role_menu')->insert([
                'role_id' => $target->id,
                'menu_id' => $grant->menu_id,
                'can_create' => (bool) $grant->can_create,
                'can_read' => (bool) $grant->can_read,
                'can_update' => (bool) $grant->can_update,
                'can_delete' => (bool) $grant->can_delete,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('role_menu')->where('role_id', $legacy->id)->delete();
        DB::table('users')->where('role_id', $legacy->id)->update(['role_id' => $target->id]);
        DB::table('roles')->where('id', $legacy->id)->delete();
    }

    private function replaceOrganizationText(string $from, string $to): void
    {
        if (! Schema::hasTable('organizations')) {
            return;
        }

        foreach (['name', 'legal_name'] as $column) {
            DB::table('organizations')
                ->where($column, 'like', '%' . $from . '%')
                ->update([$column => DB::raw(sprintf("REPLACE(%s, '%s', '%s')", $column, $from, $to))]);
        }
    }

    private function replaceUserText(string $nameFrom, string $nameTo, string $emailFrom, string $emailTo): void
    {
        if (! Schema::hasTable('users')) {
            return;
        }

        DB::table('users')
            ->where('name', 'like', '%' . $nameFrom . '%')
            ->update(['name' => DB::raw(sprintf("REPLACE(name, '%s', '%s')", $nameFrom, $nameTo))]);

        $legacyUsers = DB::table('users')
            ->where('email', 'like', $emailFrom . '%')
            ->get(['id', 'email']);

        foreach ($legacyUsers as $user) {
            $newEmail = str_replace($emailFrom, $emailTo, (string) $user->email);

            $taken = DB::table('users')
                ->where('email', $newEmail)
                ->where('id', '!=', $user->id)
                ->exists();

            if (! $taken) {
                DB::table('users')->where('id', $user->id)->update(['email' => $newEmail]);
            }
        }
    }
};
