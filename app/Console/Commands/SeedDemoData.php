<?php

namespace App\Console\Commands;

use Database\Seeders\Demo\DemoDataSeeder;
use Illuminate\Console\Command;

class SeedDemoData extends Command
{
    protected $signature = 'coftrace:seed-demo {--force : Allow running outside local/testing}';

    protected $description = 'Seed realistic, idempotent COFTRACE demo data (development/testing only)';

    public function handle(): int
    {
        $env = app()->environment();
        $allowed = in_array($env, ['local', 'testing'], true);

        if (! $allowed && ! $this->option('force')) {
            $this->error("Refusing to seed demo data in environment [{$env}]. Use --force only if you are absolutely sure.");
            return self::FAILURE;
        }

        if (! $allowed && $this->option('force')) {
            if (! $this->confirm('You are forcing demo seeding outside local/testing. Continue?')) {
                $this->warn('Cancelled.');
                return self::INVALID;
            }
        }

        $this->info('Seeding COFTRACE demo data...');

        $seeder = new DemoDataSeeder();
        $seeder->setCommand($this);
        $seeder->run();

        $this->newLine();
        $this->info('COFTRACE demo data seeded successfully.');

        return self::SUCCESS;
    }
}
