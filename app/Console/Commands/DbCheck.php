<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class DbCheck extends Command
{
    protected $signature = 'spice:db-check';

    protected $description = 'Verify the MySQL connection, tables and seeded row counts';

    public function handle(): int
    {
        try {
            DB::connection()->getPdo();
        } catch (Throwable $e) {
            $this->error('Connection failed: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info('Connected: '.DB::connection()->getDriverName().' / '.DB::connection()->getDatabaseName());

        $tables = ['users', 'personal_access_tokens', 'islands', 'spice_cards', 'ship_cards', 'role_cards', 'game_sessions', 'ar_marker_logs'];
        $ok = true;
        $rows = [];

        foreach ($tables as $table) {
            $exists = Schema::hasTable($table);
            $ok = $ok && $exists;
            $rows[] = [$table, $exists ? 'OK' : 'MISSING', $exists ? DB::table($table)->count() : '-'];
        }

        $this->table(['Table', 'Status', 'Rows'], $rows);

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
