<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClearAllData extends Command
{
    protected $signature   = 'fraud:clear-all
                                {--force : Skip confirmation prompt}';
    protected $description = 'Truncate ALL tables (transactions, cases, trace logs, audit logs, rules, users). Re-seeds the default admin account.';

    public function handle(): int
    {
        if (! $this->option('force')) {
            $this->warn('This will wipe EVERY table including users and inference rules.');
            if (! $this->confirm('Are you sure you want to clear ALL data?', false)) {
                $this->info('Aborted.');
                return self::SUCCESS;
            }
        }

        $this->info('Clearing all tables…');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('trace_logs')->truncate();
        DB::table('fraud_cases')->truncate();
        DB::table('transactions')->truncate();
        DB::table('audit_logs')->truncate();
        DB::table('inference_rules')->truncate();
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->line('  ✓ trace_logs, fraud_cases, transactions, audit_logs, inference_rules, users — cleared');

        $this->info('Re-seeding admin account and inference rules…');
        $this->call('db:seed', ['--class' => 'DatabaseSeeder', '--force' => true]);

        $this->newLine();
        $this->info('✅  All data cleared. Default admin and rules restored.');
        return self::SUCCESS;
    }
}
