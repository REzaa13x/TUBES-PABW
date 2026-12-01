<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('log:last', function () {
    $logFile = storage_path('logs/laravel.log');
    $this->info('=== ENV & STORAGE CHECK ===');
    $this->line('APP_ENV: ' . config('app.env'));
    $this->line('DB_CONNECTION: ' . config('database.default'));
    $this->line('SESSION_DRIVER: ' . config('session.driver'));
    $this->line('CACHE_STORE: ' . config('cache.default'));
    $this->line('logs writable: ' . (is_writable(storage_path('logs')) ? 'YES' : 'NO'));
    $this->line('sessions writable: ' . (is_writable(storage_path('framework/sessions')) ? 'YES' : 'NO'));
    $this->line('views writable: ' . (is_writable(storage_path('framework/views')) ? 'YES' : 'NO'));

    $this->info('=== DB & WITHDRAWALS TEST ===');
    try {
        foreach (['campaigns', 'withdrawals', 'distribution_reports', 'admin_notifications', 'donation_transactions', 'donations'] as $table) {
            $has = \Illuminate\Support\Facades\Schema::hasTable($table);
            $cols = $has ? implode(',', \Illuminate\Support\Facades\Schema::getColumnListing($table)) : 'MISSING';
            $this->line("{$table}: " . ($has ? $cols : 'MISSING'));
        }
        $ctrl = app(\App\Http\Controllers\Admin\WithdrawalController::class);
        $view = $ctrl->index();
        $html = $view->render();
        $this->info('WithdrawalController::index() rendered OK (' . strlen($html) . ' bytes)');
    } catch (\Throwable $e) {
        $this->error('TEST ERROR: ' . get_class($e) . ': ' . $e->getMessage());
        $this->error('AT: ' . $e->getFile() . ':' . $e->getLine());
    }

    $this->info('=== LAST LARAVEL LOG ERRORS ===');
    if (!file_exists($logFile)) {
        $this->warn('laravel.log not found at ' . $logFile);
        return;
    }
    $lines = file($logFile, FILE_IGNORE_NEW_LINES);
    $errors = array_values(array_filter($lines, fn ($l) => str_contains($l, '.ERROR:')));
    if (empty($errors)) {
        $this->line('(No .ERROR: entries found; showing last 10 lines)');
        foreach (array_slice($lines, -10) as $l) {
            $this->line(substr($l, 0, 300));
        }
        return;
    }
    foreach (array_slice($errors, -5) as $e) {
        $this->line(substr($e, 0, 350));
    }
})->purpose('Show diagnostics for withdrawals and recent Laravel log errors');
