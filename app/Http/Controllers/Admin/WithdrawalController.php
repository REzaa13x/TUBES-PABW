<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Withdrawal;
use App\Models\DistributionReport;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WithdrawalController extends Controller
{
    // Menampilkan Dashboard Keuangan (Neraca Saldo)
    public function index()
    {
        try {
            // Hitung pengeluaran per kampanye: Withdrawals (Approved/Completed) + Verified Distribution Reports
            $campaigns = Campaign::withSum(['withdrawals' => function($query) {
                $query->whereIn('status', ['approved', 'completed']);
            }], 'amount')
            ->withSum(['distributionReports' => function($query) {
                $query->standalone()->where('status', 'verified');
            }], 'amount')
            ->withCount(['withdrawals as pending_withdrawals_count' => function($query) {
                $query->where('status', 'pending');
            }])
            ->latest()
            ->paginate(10); 
        } catch (\Exception $e) {
            // Fallback: jika tabel withdrawals atau distribution_reports belum ada
            $campaigns = Campaign::latest()->paginate(10);
        }

        try {
            // Hitung Total Aset Yayasan (Global Stats)
            $totalDonasiMasuk = Campaign::sum('current_amount');
            
            // Total Pengeluaran = Withdrawal Manual Approved + Laporan Validator Verified (standalone)
            $totalWithdrawal = Withdrawal::whereIn('status', ['approved', 'completed'])->sum('amount');
            $totalValidatorReport = DistributionReport::standalone()->where('status', 'verified')->sum('amount');
            
            $totalPengeluaran = $totalWithdrawal + $totalValidatorReport;
            $totalSaldoTersedia = $totalDonasiMasuk - $totalPengeluaran;
        } catch (\Exception $e) {
            $totalDonasiMasuk = 0;
            $totalPengeluaran = 0;
            $totalSaldoTersedia = 0;
        }

        return view('admin.withdrawals.index', compact('campaigns', 'totalDonasiMasuk', 'totalPengeluaran', 'totalSaldoTersedia'));
    }

    // Mencatat Pengajuan Penarikan Dana Baru (Menunggu ACC Validator)
    public function store(Request $request)
    {
        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'amount' => 'required|numeric|min:1000',
            'expense_category' => 'required|string|max:100', 
            'custom_category' => 'nullable|string|max:100', 
            'description' => 'required|string|max:255', 
            'invoice_number' => 'nullable|string|max:100',
            'receipt_detail' => 'nullable|string',
            'proof_file' => 'nullable|image|max:5120', 
        ]);

        $campaign = Campaign::findOrFail($request->campaign_id);
        $finalCategory = $request->expense_category;
        if ($finalCategory === 'Lainnya' && $request->filled('custom_category')) {
            $finalCategory = $request->custom_category;
        }

        // HITUNG SALDO ASLI (Donasi - Penarikan Manual Approved/Completed - Penyaluran Validator Verified)
        $usedManual = $campaign->withdrawals()
            ->whereIn('status', ['approved', 'completed'])
            ->sum('amount'); 
        
        $usedValidator = $campaign->distributionReports()
            ->standalone()
            ->where('status', 'verified')
            ->sum('amount');

        // Total yang masih berstatus pending (belum di-ACC validator)
        $pendingAmount = $campaign->withdrawals()
            ->where('status', 'pending')
            ->sum('amount');

        $actualBalance = $campaign->current_amount - ($usedManual + $usedValidator);
        $availableBalance = $actualBalance - $pendingAmount;

        if ($request->amount > $availableBalance) {
            if ($pendingAmount > 0) {
                return back()->with('error', 'Gagal! Saldo kampanye tidak mencukupi. Sisa saldo saat ini Rp ' . number_format($actualBalance, 0, ',', '.') . ', namun ada pengajuan pending Rp ' . number_format($pendingAmount, 0, ',', '.') . ' sehingga saldo tersedia saat ini adalah Rp ' . number_format(max(0, $availableBalance), 0, ',', '.'));
            }
            return back()->with('error', 'Gagal! Saldo kampanye tidak mencukupi. Sisa saldo saat ini adalah Rp ' . number_format($actualBalance, 0, ',', '.'));
        }

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = $request->file('proof_file')->store('withdrawal-proofs', 'public');
        }

        // Pastikan kampanye memiliki token portal validator
        if (!$campaign->distribution_token) {
            $campaign->update([
                'distribution_token' => Str::uuid()->toString()
            ]);
        }

        $withdrawal = Withdrawal::create([
            'campaign_id' => $campaign->id,
            'user_id' => Auth::id(), 
            'amount' => $request->amount,
            'invoice_number' => $request->invoice_number,
            'receipt_detail' => $request->receipt_detail,
            'bank_name' => 'EXPENSE', 
            'account_number' => $finalCategory, // Simpan kategori final di sini
            'account_holder_name' => $request->description, 
            'status' => 'pending', // Menunggu persetujuan (ACC) dari validator
            'transferred_at' => null, // Belum cair sampai di-ACC validator
            'proof_file' => $proofPath,
            'admin_note' => 'Pengajuan penggunaan dana diajukan Admin. Menunggu verifikasi nota dan ACC dari Validator.',
        ]);

        // Otomatis buatkan entri di halaman Laporan Penyaluran (status pending hingga di-ACC validator)
        try {
            DistributionReport::syncFromWithdrawal($withdrawal);
        } catch (\Throwable $e) {
            \Log::warning('Auto-sync DistributionReport gagal saat store withdrawal: ' . $e->getMessage());
        }

        // Buat notifikasi admin (jangan sampai gagal notifikasi membatalkan pengajuan)
        try {
            AdminNotification::create([
                'title' => '⏳ Pengajuan Penarikan Dana Menunggu ACC',
                'message' => 'Pengajuan penarikan dana Rp ' . number_format($request->amount, 0, ',', '.') . ' (' . $finalCategory . ') untuk "' . $campaign->title . '" sedang menunggu persetujuan (ACC) dari validator.',
                'category' => 'keuangan',
                'priority' => 'high',
                'icon' => '⏳',
                'action_label' => 'Buka Buku Kas',
                'action_url' => route('admin.withdrawals.history', $campaign->id),
                'related_campaign_id' => $campaign->id,
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('AdminNotification gagal dibuat saat store withdrawal: ' . $e->getMessage());
        }

        return back()->with('success', 'Pengajuan penarikan dana sebesar Rp ' . number_format($request->amount, 0, ',', '.') . ' berhasil diajukan! Penarikan harus di-ACC oleh validator terlebih dahulu sebelum tercatat di riwayat keluar.');
    }

    // Menampilkan Riwayat Transaksi Per Kampanye (Buku Kas & Rekapan Akhir)
    public function history($id)
    {
        try {
            $campaign = Campaign::with([
                'withdrawals' => function($query) {
                    // HANYA yang sudah disetujui (ACC) atau selesai yang masuk ke riwayat keluar
                    $query->whereIn('status', ['approved', 'completed'])->latest();
                },
                'distributionReports' => function($query) {
                    $query->standalone()->where('status', 'verified')->latest();
                },
                'donationTransactions' => function($query) {
                    $query->where('status', 'VERIFIED')->latest();
                },
                'donations' => function($query) {
                    $query->where('status', 'paid')->latest();
                }
            ])->findOrFail($id);
        } catch (\Exception $e) {
            // Fallback tanpa eager load jika tabel belum ada
            $campaign = Campaign::findOrFail($id);
        }

        // Ambil pengajuan penarikan yang masih menunggu ACC validator
        try {
            $pendingWithdrawals = Withdrawal::where('campaign_id', $campaign->id)
                ->where('status', 'pending')
                ->latest()
                ->get();
        } catch (\Exception $e) {
            $pendingWithdrawals = collect();
        }

        // Ambil pengajuan yang ditolak validator jika ada
        try {
            $rejectedWithdrawals = Withdrawal::where('campaign_id', $campaign->id)
                ->where('status', 'rejected')
                ->latest()
                ->get();
        } catch (\Exception $e) {
            $rejectedWithdrawals = collect();
        }

        // Pastikan token ada untuk link validator
        if (!$campaign->distribution_token) {
            $campaign->update([
                'distribution_token' => Str::uuid()->toString()
            ]);
        }

        // 1. REKAPAN OTOMATIS: UANG MASUK (Donasi dari donatur)
        $txLogs = $campaign->donationTransactions->map(function($tx) {
            return (object) [
                'type' => 'transaction',
                'id' => $tx->id,
                'order_id' => $tx->order_id ?: ('TRX-' . $tx->id),
                'donor_name' => $tx->donor_name ?: 'Hamba Allah',
                'donor_email' => $tx->donor_email ?: '-',
                'donor_phone' => $tx->donor_phone ?: '-',
                'amount' => (float) $tx->amount,
                'payment_method' => $tx->payment_method ?: 'Online',
                'date' => $tx->created_at,
                'status' => 'VERIFIED',
            ];
        });

        $donLogs = $campaign->donations->map(function($don) {
            return (object) [
                'type' => 'donation',
                'id' => $don->id,
                'order_id' => $don->order_id ?: ('DON-' . $don->id),
                'donor_name' => $don->is_anonymous ? 'Hamba Allah' : ($don->donor_name ?: 'Hamba Allah'),
                'donor_email' => $don->donor_email ?: '-',
                'donor_phone' => '-',
                'amount' => (float) $don->amount,
                'payment_method' => 'Midtrans/Online',
                'date' => $don->created_at,
                'status' => 'PAID',
            ];
        });

        $incomingLogs = $txLogs->concat($donLogs)->sortByDesc('date');

        // 2. REKAPAN OTOMATIS: UANG KELUAR (Penarikan Yayasan Di-ACC + Laporan Penyaluran Lapangan)
        $manualLogs = $campaign->withdrawals->map(function($item) {
            return (object) [
                'id' => $item->id,
                'log_type' => 'manual',
                'title' => $item->account_holder_name ?: 'Penarikan Pelaksanaan Program',
                'category' => $item->account_number ?: 'Biaya Program',
                'invoice_number' => $item->invoice_number,
                'receipt_detail' => $item->receipt_detail,
                'amount' => (float) $item->amount,
                'proof_file' => $item->proof_file,
                'proof_url' => $item->proof_file ? (str_starts_with($item->proof_file, 'http') ? $item->proof_file : asset('storage/' . $item->proof_file)) : null,
                'verifier' => 'Validator Lapangan',
                'note' => $item->admin_note,
                'date' => $item->transferred_at ?: $item->updated_at ?: $item->created_at,
            ];
        });

        $validatorLogs = $campaign->distributionReports->map(function($dist) {
            return (object) [
                'id' => $dist->id,
                'log_type' => 'validator',
                'title' => $dist->recipient ? ('Penyaluran Langsung: ' . $dist->recipient) : 'Penyaluran Program',
                'category' => 'Penyaluran Langsung',
                'invoice_number' => null,
                'receipt_detail' => $dist->description,
                'amount' => (float) $dist->amount,
                'proof_file' => $dist->proof_image,
                'proof_url' => $dist->proof_image,
                'verifier' => $dist->campaign->validator_name ?: 'Validator Lapangan',
                'note' => $dist->admin_note,
                'date' => $dist->created_at,
            ];
        });

        $outgoingLogs = $manualLogs->concat($validatorLogs)->sortByDesc('date');

        // 3. STATISTIK & PERHITUNGAN BUKU KAS
        $totalIn = $campaign->current_amount > 0 ? (float) $campaign->current_amount : (float) $incomingLogs->sum('amount');
        $totalOutManual = (float) $campaign->withdrawals->sum('amount');
        $totalOutValidator = (float) $campaign->distributionReports->where('status', 'verified')->sum('amount');
        $totalOut = $totalOutManual + $totalOutValidator;
        $balance = max(0, $totalIn - $totalOut);

        $totalDonorsCount = $incomingLogs->count();
        $totalExpensesCount = $outgoingLogs->count();
        $progress = $campaign->target_amount > 0 ? min(100, round(($totalIn / $campaign->target_amount) * 100)) : 0;

        // Cek apakah kampanye sudah beres
        $isCampaignDone = in_array(strtolower($campaign->status), ['completed', 'selesai', 'closed']) 
                          || ($campaign->end_date && $campaign->end_date->isPast()) 
                          || ($campaign->target_amount > 0 && $totalIn >= $campaign->target_amount);

        return view('admin.withdrawals.history', compact(
            'campaign', 
            'totalIn', 
            'totalOut', 
            'balance', 
            'totalOutManual', 
            'totalOutValidator',
            'pendingWithdrawals',
            'rejectedWithdrawals',
            'incomingLogs',
            'outgoingLogs',
            'totalDonorsCount',
            'totalExpensesCount',
            'progress',
            'isCampaignDone'
        ));
    }

    // Mengirim Rekapan Akhir Kampanye & Bukti Transaksi kepada Validator
    public function sendFinalReport(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $request->validate([
            'admin_note' => 'nullable|string',
            'mark_completed' => 'nullable',
        ]);

        if (!$campaign->distribution_token) {
            $campaign->distribution_token = Str::uuid()->toString();
        }

        $campaign->final_report_status = 'sent';
        $campaign->final_report_sent_at = now();
        $campaign->final_report_note = $request->input('admin_note', 'Rekapan akhir kas & bukti transaksi telah dikirimkan oleh Admin untuk diperiksa dan disahkan oleh Validator.');

        if ($request->has('mark_completed')) {
            $campaign->status = 'completed';
        }

        $campaign->save();

        // Catat Notifikasi Sistem
        try {
            AdminNotification::create([
                'title' => 'Laporan Akhir Dikirim ke Validator',
                'message' => 'Rekapan akhir kas & bukti transaksi untuk kampanye "' . $campaign->title . '" berhasil dikirim ke ' . ($campaign->validator_name ?: 'Validator') . '.',
                'category' => 'laporan',
                'priority' => 'high',
                'icon' => '📊',
                'action_label' => 'Lihat Buku Kas',
                'action_url' => route('admin.withdrawals.history', $campaign->id),
                'related_campaign_id' => $campaign->id,
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('AdminNotification gagal dibuat saat sendFinalReport: ' . $e->getMessage());
        }

        // Hitung Keuangan untuk format Pesan WhatsApp
        $totalIn = number_format($campaign->current_amount, 0, ',', '.');
        $usedManual = $campaign->withdrawals()->whereIn('status', ['approved', 'completed'])->sum('amount');
        $usedVal = $campaign->distributionReports()->standalone()->where('status', 'verified')->sum('amount');
        $totalOut = number_format($usedManual + $usedVal, 0, ',', '.');
        $balance = number_format(max(0, $campaign->current_amount - ($usedManual + $usedVal)), 0, ',', '.');

        $validatorUrl = route('validator.campaign', $campaign->distribution_token);

        $waText = "Halo " . ($campaign->validator_name ?: 'Validator') . ",%0A%0A"
            . "*LAPORAN AKHIR & REKAPAN KAS KAMPANYE DONGIV*%0A"
            . "Program: *" . urlencode($campaign->title) . "*%0A"
            . "Status: *KAMPANYE SELESAI*%0A%0A"
            . "📊 *Ringkasan Kas Masuk & Keluar:*%0A"
            . "• Total Donasi Masuk : Rp " . $totalIn . "%0A"
            . "• Total Dana Keluar  : Rp " . $totalOut . "%0A"
            . "• Sisa Saldo Kas     : Rp " . $balance . "%0A%0A"
            . "Seluruh catatan uang masuk, uang keluar, serta *foto nota/bukti transaksi pengeluaran* telah direkap. Mohon lakukan pemeriksaan dan pengesahan (ACC Laporan Akhir) melalui tautan berikut:%0A"
            . $validatorUrl;

        $phone = preg_replace('/[^0-9]/', '', $campaign->validator_phone ?? '');
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $waLink = !empty($phone) ? "https://wa.me/{$phone}?text={$waText}" : "https://wa.me/?text={$waText}";

        return back()->with('success', 'Laporan akhir kampanye dan rekapan kas berhasil dikirim ke Validator!')
                     ->with('waLink', $waLink)
                     ->with('validatorUrl', $validatorUrl);
    }

    // Membatalkan Pengajuan Penarikan yang Masih Pending
    public function destroy($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan penarikan dana berstatus pending yang dapat dibatalkan.');
        }

        $amount = $withdrawal->amount;
        DistributionReport::where('withdrawal_id', $withdrawal->id)->delete();
        $withdrawal->delete();

        return back()->with('success', 'Pengajuan penarikan dana sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil dibatalkan.');
    }
}
