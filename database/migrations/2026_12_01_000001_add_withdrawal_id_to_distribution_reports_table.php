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
        if (!Schema::hasTable('distribution_reports')) {
            return;
        }

        Schema::table('distribution_reports', function (Blueprint $table) {
            if (!Schema::hasColumn('distribution_reports', 'withdrawal_id')) {
                $table->unsignedBigInteger('withdrawal_id')->nullable()->after('campaign_id');
                $table->index('withdrawal_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasTable('distribution_reports')) {
            return;
        }

        Schema::table('distribution_reports', function (Blueprint $table) {
            if (Schema::hasColumn('distribution_reports', 'withdrawal_id')) {
                $table->dropIndex(['withdrawal_id']);
                $table->dropColumn('withdrawal_id');
            }
        });
    }
};
