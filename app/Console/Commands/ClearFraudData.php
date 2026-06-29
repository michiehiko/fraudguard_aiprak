<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClearFraudData extends Command
{
    protected $signature   = 'fraud:clear-data
                                {--force : Skip confirmation prompt}';
    protected $description = 'Truncate fraud data tables (transactions, cases, trace logs, audit logs). Keeps users and inference rules.';

    public function handle(): int
    {
        if (! $this->option('force')) {
            $this->warn('This will wipe: transactions, fraud_cases, trace_logs, audit_logs.');
            $this->line('  Users and inference rules will NOT be affected.');
            if (! $this->confirm('Continue?', false)) {
                $this->info('Aborted.');
                return self::SUCCESS;
            }
        }

        $this->info('Clearing fraud data tables…');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('trace_logs')->truncate();
        DB::table('fraud_cases')->truncate();
        DB::table('transactions')->truncate();
        DB::table('audit_logs')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->line('  ✓ trace_logs    — cleared');
        $this->line('  ✓ fraud_cases   — cleared');
        $this->line('  ✓ transactions  — cleared');
        $this->line('  ✓ audit_logs    — cleared');
        $this->line('  – inference_rules — untouched');
        $this->line('  – users           — untouched');

        $this->newLine();
        $this->info('✅  Fraud data cleared. Rules and users preserved.');
        return self::SUCCESS;
    }
}
