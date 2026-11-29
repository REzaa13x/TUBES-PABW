<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('withdrawals', function (Blueprint $table) {
            if (!Schema::hasColumn('withdrawals', 'invoice_number')) {
                $table->string('invoice_number')->nullable()->after('amount');
            }
            if (!Schema::hasColumn('withdrawals', 'receipt_detail')) {
                $table->text('receipt_detail')->nullable()->after('invoice_number');
            }
            if (!Schema::hasColumn('withdrawals', 'validator_checklist')) {
                $table->text('validator_checklist')->nullable()->after('proof_file');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('withdrawals', function (Blueprint $table) {
            $table->dropColumn(['invoice_number', 'receipt_detail', 'validator_checklist']);
        });
    }
};
