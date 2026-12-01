<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara massal (Wajib ada untuk create/update)
    protected $fillable = [
        'campaign_id',
        'user_id',
        'amount',
        'invoice_number',
        'receipt_detail',
        'bank_name',
        'account_number',
        'account_holder_name',
        'status',      
        'proof_file',   
        'validator_checklist',
        'admin_note',   
        'transferred_at', 
    ];

    // Ubah tipe data saat diambil dari database
    protected $casts = [
        'amount' => 'decimal:2',
        'transferred_at' => 'datetime',
        'validator_checklist' => 'array',
    ];

    // Accessor URL bukti nota
    public function getProofUrlAttribute()
    {
        if (!$this->proof_file) return null;
        if (str_starts_with($this->proof_file, 'http://') || str_starts_with($this->proof_file, 'https://')) {
            return $this->proof_file;
        }
        return asset('storage/' . $this->proof_file);
    }

    // --- RELASI ---

    // Setiap penarikan milik satu kampanye
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    // Setiap penarikan diajukan oleh satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Laporan penyaluran yang otomatis dibuat dari penarikan ini
    public function distributionReport()
    {
        return $this->hasOne(DistributionReport::class, 'withdrawal_id');
    }
}