<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'target_amount',
        'current_amount',
        'image',
        'end_date',
        'user_id',
        'slug',
        'status',
        'kategori',
        'yayasan',
        'verification_token',
        'validator_name',
        'verified_at',
        'validator_user_id',
        'penyaluran',
        'lokasi',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'alamat_lengkap',
        'kode_pos',
        'jenis_penerima',
        'whatsapp',
        'distribution_token',
        'validator_phone',
        'latitude',
        'longitude',
        'recipient_description',
        'final_report_status',
        'final_report_sent_at',
        'final_report_note',
        'final_report_validator_note',
        'final_report_verified_at',
    ];

    protected $casts = [
        'target_amount' => 'decimal:2',
        'current_amount' => 'decimal:2',
        'end_date' => 'date',
        'verified_at' => 'datetime',
        'final_report_sent_at' => 'datetime',
        'final_report_verified_at' => 'datetime',
        'status' => 'string',
        'kategori' => 'string',
        'latitude' => 'double',
        'longitude' => 'double',
    ];

    // Mutator to automatically create slug from title
    public function setSlugAttribute($value)
    {
        $this->attributes['slug'] = $value ?: Str::slug($this->title);
    }

    // Accessor to provide fallback for slug if not available
    public function getSlugAttribute($value)
    {
        if ($value) {
            return $value;
        }

        // If no slug exists, generate one from the title
        return Str::slug($this->title);
    }

    // Accessor to handle different image path formats
    public function getImageAttribute($value)
    {
        if (!$value) {
            return asset('images/placeholder.jpg');
        }

        // If it's already a proxy URL or external URL, return as is
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // For local storage files, return proxy URL instead of direct storage URL
        // This helps with Flutter access and CORS issues
        $pathParts = explode('/', $value);
        if (count($pathParts) >= 2) {
            $folder = $pathParts[0]; // e.g., 'campaigns'
            $filename = implode('/', array_slice($pathParts, 1)); // e.g., 'image.jpg' or 'subfolder/image.jpg'

            // Generate proxy URL using request host/port if available to avoid hardcoded APP_URL issues
            if (request()) {
                return request()->getSchemeAndHttpHost() . "/api/images/{$folder}/{$filename}";
            }
            return url("/api/images/{$folder}/{$filename}");
        }

        // Fallback to direct storage access if path format is unexpected
        try {
            return Storage::url($value);
        } catch (\Exception $e) {
            return asset($value);
        }
    }

    // Relationship: Campaign belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Campaign has many donation transactions
    public function donationTransactions()
    {
        return $this->hasMany(\App\Models\DonationTransaction::class, 'campaign_id');
    }

    // Relationship: Campaign has many donations (old system)
    public function donations()
    {
        return $this->hasMany(\App\Models\Donation::class, 'campaign_id');
    }
    // Relationship: Campaign has many withdrawals
    // Penting untuk menghitung total dana yang sudah ditarik
    public function withdrawals()
    {
        return $this->hasMany(\App\Models\Withdrawal::class, 'campaign_id');
    }

    // Accessor to calculate current amount from all verified donations
    public function getCurrentAmountAttribute($value)
    {
        // If the database value is available and not null, return it
        if ($value !== null) {
            return $value;
        }

        // Otherwise, calculate from verified donations
        $verifiedTransactions = $this->donationTransactions()->where('status', 'VERIFIED')->sum('amount');
        $verifiedDonations = $this->donations()->where('status', 'paid')->sum('amount');

        return $verifiedTransactions + $verifiedDonations;
    }

    // Relationship: Campaign has many distribution reports
    public function distributionReports()
    {
        return $this->hasMany(\App\Models\DistributionReport::class, 'campaign_id');
    }

    // Method to recalculate and update current amount
    public function recalculateCurrentAmount()
    {
        $verifiedTransactions = $this->donationTransactions()->where('status', 'VERIFIED')->sum('amount');
        $verifiedDonations = $this->donations()->where('status', 'paid')->sum('amount');

        $total = $verifiedTransactions + $verifiedDonations;

        $this->update(['current_amount' => $total]);

        return $total;
    }

    /**
     * Build unified public distribution history & totals from approved withdrawals
     * and verified standalone distribution reports (avoiding double counting).
     */
    public function getPublicDistributionSummary(): array
    {
        $withdrawals = $this->withdrawals()
            ->whereIn('status', ['approved', 'completed'])
            ->with('user')
            ->latest()
            ->get();

        $standaloneReports = $this->distributionReports()
            ->standalone()
            ->where('status', 'verified')
            ->latest()
            ->get();

        $withdrawalLogs = $withdrawals->map(function ($w) {
            return (object) [
                'source' => 'withdrawal',
                'title' => $w->account_number ?: ($w->bank_name ?: 'Penyaluran Dana'),
                'subtitle' => $w->account_holder_name ?: null,
                'amount' => (float) $w->amount,
                'note' => $w->admin_note ?: ($w->receipt_detail ?: null),
                'invoice_number' => $w->invoice_number,
                'proof_url' => $w->proof_url,
                'date' => $w->transferred_at ?? $w->updated_at ?? $w->created_at,
                'status' => $w->status === 'completed' ? 'Selesai' : 'Terverifikasi',
            ];
        });

        $reportLogs = $standaloneReports->map(function ($r) {
            return (object) [
                'source' => 'distribution_report',
                'title' => $r->recipient ? ('Penyaluran: ' . $r->recipient) : 'Penyaluran Program',
                'subtitle' => $r->description,
                'amount' => (float) $r->amount,
                'note' => $r->admin_note ?: $r->description,
                'invoice_number' => null,
                'proof_url' => $r->getRawOriginal('proof_image') ? $r->proof_image : null,
                'date' => $r->created_at,
                'status' => 'Terverifikasi',
            ];
        });

        $distributionHistory = $withdrawalLogs->concat($reportLogs)->sortByDesc('date')->values();
        $totalDistributed = (float) $withdrawals->sum('amount') + (float) $standaloneReports->sum('amount');
        $totalDonated = (float) ($this->current_amount ?? 0);
        $remainingFunds = max(0, $totalDonated - $totalDistributed);

        return compact('withdrawals', 'distributionHistory', 'totalDistributed', 'totalDonated', 'remainingFunds');
    }
}
