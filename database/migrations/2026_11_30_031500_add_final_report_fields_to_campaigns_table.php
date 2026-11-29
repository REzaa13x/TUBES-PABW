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
        Schema::table('campaigns', function (Blueprint $table) {
            if (!Schema::hasColumn('campaigns', 'final_report_status')) {
                $table->string('final_report_status')->default('not_sent')->after('status');
            }
            if (!Schema::hasColumn('campaigns', 'final_report_sent_at')) {
                $table->timestamp('final_report_sent_at')->nullable()->after('final_report_status');
            }
            if (!Schema::hasColumn('campaigns', 'final_report_note')) {
                $table->text('final_report_note')->nullable()->after('final_report_sent_at');
            }
            if (!Schema::hasColumn('campaigns', 'final_report_validator_note')) {
                $table->text('final_report_validator_note')->nullable()->after('final_report_note');
            }
            if (!Schema::hasColumn('campaigns', 'final_report_verified_at')) {
                $table->timestamp('final_report_verified_at')->nullable()->after('final_report_validator_note');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropColumn([
                'final_report_status',
                'final_report_sent_at',
                'final_report_note',
                'final_report_validator_note',
                'final_report_verified_at',
            ]);
        });
    }
};
