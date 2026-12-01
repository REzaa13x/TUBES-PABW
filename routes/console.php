<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('log:last', function () {
    $logFile = storage_path('logs/laravel.log');

    $this->info('=== LAST LARAVEL LOG ERRORS ===');
    if (!file_exists($logFile)) {
        $this->warn('laravel.log not found at ' . $logFile);
    } else {
        $lines = file($logFile, FILE_IGNORE_NEW_LINES);
        $errors = array_values(array_filter($lines, fn ($l) => str_contains($l, '.ERROR:')));
        if (empty($errors)) {
            $this->line('(No .ERROR: entries found; showing last 10 lines)');
            foreach (array_slice($lines, -10) as $l) {
                $this->line(substr($l, 0, 300));
            }
        } else {
            foreach (array_slice($errors, -5) as $e) {
                $this->line(substr($e, 0, 400));
            }
        }
    }

    $this->info('=== WITHDRAWALS TEST ===');
    try {
        $ctrl = app(\App\Http\Controllers\Admin\WithdrawalController::class);
        $view = $ctrl->index();
        $html = $view->render();
        $this->info('WithdrawalController::index() rendered OK (' . strlen($html) . ' bytes)');
    } catch (\Throwable $e) {
        $this->error('TEST ERROR: ' . get_class($e) . ': ' . $e->getMessage());
        $this->error('AT: ' . $e->getFile() . ':' . $e->getLine());
    }
})->purpose('Show recent Laravel log errors and test withdrawals page');

Artisan::command('db:fix-withdrawals', function () {
    $this->info('1. Running pending migrations...');
    try {
        Artisan::call('migrate', ['--force' => true]);
        $this->line(trim(Artisan::output()));
    } catch (\Throwable $e) {
        $this->error('migrate --force error: ' . $e->getMessage());
    }

    $this->info('2. Ensuring withdrawals & campaigns columns exist...');
    \Illuminate\Support\Facades\Schema::table('withdrawals', function (\Illuminate\Database\Schema\Blueprint $table) {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('withdrawals', 'invoice_number')) {
            $table->string('invoice_number')->nullable()->after('amount');
            $this->line('+ Added withdrawals.invoice_number');
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('withdrawals', 'receipt_detail')) {
            $table->text('receipt_detail')->nullable()->after('invoice_number');
            $this->line('+ Added withdrawals.receipt_detail');
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('withdrawals', 'validator_checklist')) {
            $table->text('validator_checklist')->nullable()->after('proof_file');
            $this->line('+ Added withdrawals.validator_checklist');
        }
    });

    \Illuminate\Support\Facades\Schema::table('campaigns', function (\Illuminate\Database\Schema\Blueprint $table) {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('campaigns', 'final_report_status')) {
            $table->string('final_report_status')->default('not_sent')->after('status');
            $this->line('+ Added campaigns.final_report_status');
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('campaigns', 'final_report_sent_at')) {
            $table->timestamp('final_report_sent_at')->nullable()->after('final_report_status');
            $this->line('+ Added campaigns.final_report_sent_at');
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('campaigns', 'final_report_note')) {
            $table->text('final_report_note')->nullable()->after('final_report_sent_at');
            $this->line('+ Added campaigns.final_report_note');
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('campaigns', 'final_report_validator_note')) {
            $table->text('final_report_validator_note')->nullable()->after('final_report_note');
            $this->line('+ Added campaigns.final_report_validator_note');
        }
        if (!\Illuminate\Support\Facades\Schema::hasColumn('campaigns', 'final_report_verified_at')) {
            $table->timestamp('final_report_verified_at')->nullable()->after('final_report_validator_note');
            $this->line('+ Added campaigns.final_report_verified_at');
        }
    });

    if (\Illuminate\Support\Facades\Schema::hasTable('distribution_reports')) {
        \App\Models\DistributionReport::ensureWithdrawalIdColumn();
        $synced = \App\Models\DistributionReport::syncMissingWithdrawals();
        if ($synced > 0) {
            $this->line("+ Synced {$synced} withdrawal(s) into distribution_reports");
        }
    }

    $this->info('Done! Current columns:');
    $this->line('withdrawals: ' . implode(',', \Illuminate\Support\Facades\Schema::getColumnListing('withdrawals')));
    $this->line('campaigns has final_report_status: ' . (\Illuminate\Support\Facades\Schema::hasColumn('campaigns', 'final_report_status') ? 'YES' : 'NO'));
})->purpose('Ensure all withdrawals and final-report columns exist on hosting DB');
