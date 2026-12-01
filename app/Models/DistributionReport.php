<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DistributionReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'withdrawal_id',
        'amount',
        'recipient',
        'description',
        'proof_image',
        'status',
        'admin_note',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function withdrawal()
    {
        return $this->belongsTo(Withdrawal::class);
    }

    /**
     * Standalone reports are created directly (not mirrored from a Withdrawal).
     * Excluding mirrored rows prevents double-counting campaign disbursements.
     */
    public function scopeStandalone($query)
    {
        if (static::ensureWithdrawalIdColumn()) {
            return $query->whereNull('withdrawal_id');
        }

        return $query;
    }

    public static function ensureWithdrawalIdColumn(): bool
    {
        static $hasColumn = null;
        if ($hasColumn !== null) {
            return $hasColumn;
        }

        try {
            if (!Schema::hasTable('distribution_reports')) {
                return $hasColumn = false;
            }
            if (!Schema::hasColumn('distribution_reports', 'withdrawal_id')) {
                Schema::table('distribution_reports', function (Blueprint $table) {
                    $table->unsignedBigInteger('withdrawal_id')->nullable()->after('campaign_id');
                    $table->index('withdrawal_id');
                });
            }
            return $hasColumn = true;
        } catch (\Throwable $e) {
            \Log::warning('Could not verify withdrawal_id column: ' . $e->getMessage());
            return $hasColumn = false;
        }
    }

    /**
     * Automatically create or update the DistributionReport mirrored from a Withdrawal.
     */
    public static function syncFromWithdrawal(Withdrawal $withdrawal): ?self
    {
        if (!static::ensureWithdrawalIdColumn()) {
            return null;
        }

        $status = match ($withdrawal->status) {
            'approved', 'completed' => 'verified',
            'rejected' => 'rejected',
            default => 'pending',
        };

        $descParts = array_filter([
            $withdrawal->account_holder_name ?: 'Penyaluran Dana Program',
            $withdrawal->invoice_number ? ('Nota: ' . $withdrawal->invoice_number) : null,
            $withdrawal->receipt_detail ?: null,
        ]);

        return static::updateOrCreate(
            ['withdrawal_id' => $withdrawal->id],
            [
                'campaign_id' => $withdrawal->campaign_id,
                'amount' => $withdrawal->amount,
                'recipient' => $withdrawal->account_number ?: 'Penyaluran Dana',
                'description' => implode(' — ', $descParts),
                'proof_image' => $withdrawal->proof_file ?: '',
                'status' => $status,
                'admin_note' => $withdrawal->admin_note,
            ]
        );
    }

    /**
     * Backfill DistributionReport rows for any existing Withdrawal missing one.
     */
    public static function syncMissingWithdrawals(): int
    {
        if (!static::ensureWithdrawalIdColumn() || !Schema::hasTable('withdrawals')) {
            return 0;
        }

        $existingIds = static::whereNotNull('withdrawal_id')->pluck('withdrawal_id');
        $missing = Withdrawal::whereNotIn('id', $existingIds)->get();
        $synced = 0;

        foreach ($missing as $withdrawal) {
            static::syncFromWithdrawal($withdrawal);
            $synced++;
        }

        return $synced;
    }

    public function getProofImageAttribute($value)
    {
        if (!$value) return asset('images/placeholder.jpg');
        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }
        if (file_exists(public_path($value))) {
            return asset($value);
        }
        if (file_exists(public_path('storage/' . $value))) {
            return asset('storage/' . $value);
        }
        $pathParts = explode('/', $value);
        if (count($pathParts) >= 2) {
            $folder = $pathParts[0];
            $filename = implode('/', array_slice($pathParts, 1));
            return url("/api/images/{$folder}/{$filename}");
        }
        return asset($value);
    }
}
