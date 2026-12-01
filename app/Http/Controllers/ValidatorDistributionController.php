<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\DistributionReport;
use App\Models\Withdrawal;
use App\Models\DonationTransaction;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ValidatorDistributionController extends Controller
{
    private function getCampaign($token)
    {
        return Campaign::where('distribution_token', $token)
            ->orWhere('verification_token', $token) // Dukung token lama jika ada
            ->firstOrFail();
    }

    private function getValidatorData($campaign)
    {
        $activeTasks = [];
        $completedTasks = [];
        
        if ($campaign->validator_phone) {
            $allTasks = Campaign::where('validator_phone', $campaign->validator_phone)
                ->where('id', '!=', $campaign->id)
                ->with('distributionReports')
                ->get();
            
            foreach($allTasks as $task) {
                if ($task->status == 'verified' && $task->current_amount >= $task->target_amount) {
                    $completedTasks[] = $task;
                } else {
                    $activeTasks[] = $task;
                }
            }
        }

        return compact('activeTasks', 'completedTasks');
    }

    public function dashboard($token)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return redirect()->route('home')->with('error', 'Token tidak valid.');

        if (strtolower($campaign->status) === 'pending') {
            // Step 1: Halaman khusus untuk verifikasi kampanye baru yang terfokus
            return view('validator.verify-pending', compact('campaign', 'token'));
        }

        // Step 2: Halaman daftar riwayat seluruh kampanye yang dikelola/diverifikasi oleh validator ini
        $myCampaigns = [];
        if ($campaign->validator_phone) {
            $myCampaigns = Campaign::where('validator_phone', $campaign->validator_phone)
                ->with('distributionReports')
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $myCampaigns = [$campaign->load('distributionReports')];
        }

        return view('validator.my-campaigns', compact('campaign', 'myCampaigns', 'token'));
    }

    // Fitur: Verifikasi & ACC Kampanye Baru via Portal (Agar Tampil di Home)
    public function verifyCampaign(Request $request, $token)
    {
        $campaign = $this->getCampaign($token);
        
        if (strtolower($campaign->status) !== 'pending') {
            return redirect()->route('validator.dashboard', $token)->with('info', 'Kampanye ini sudah terverifikasi.');
        }

        $request->validate([
            'check_identity' => 'required',
            'check_location' => 'required',
            'check_target' => 'required',
            'check_document' => 'required',
            'check_declaration' => 'required',
        ], [
            'required' => 'Seluruh poin checklist verifikasi wajib dicentang oleh validator sebelum menyetujui kampanye.'
        ]);

        $validatorName = $campaign->validator_name ?: 'Validator Lapangan';

        $campaign->update([
            'status' => 'verified',
            'verified_at' => Carbon::now(),
            'validator_name' => $validatorName,
        ]);

        // Buat notifikasi untuk Admin
        AdminNotification::create([
            'title' => '✅ Kampanye Di-ACC Validator',
            'message' => 'Kampanye "' . $campaign->title . '" telah di-ACC oleh ' . $validatorName . ' dan kini resmi aktif tampil di Home.',
            'category' => 'kampanye',
            'priority' => 'high',
            'icon' => '✅',
            'action_label' => 'Lihat Kampanye',
            'action_url' => route('donations.details', $campaign->slug),
            'related_campaign_id' => $campaign->id,
            'is_read' => false,
        ]);

        return redirect()->route('validator.dashboard', $token)->with('success', 'Kampanye berhasil disetujui (ACC)! Kampanye kini aktif dan telah tampil di halaman utama (Home) untuk menerima donasi.');
    }

    public function campaign($token)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return redirect()->route('home')->with('error', 'Token tidak valid.');
        
        $data = $this->getValidatorData($campaign);
        
        // Pemasukan 1: Donasi yang SUDAH Terverifikasi (Masuk)
        $donations = $campaign->donationTransactions()
            ->where('status', 'VERIFIED')
            ->latest()
            ->get();

        // Pemasukan 2: Donasi Transfer Manual yang MENUNGGU ACC dari Validator (Pending)
        $pendingDonations = $campaign->donationTransactions()
            ->where('status', 'PENDING_VERIFICATION')
            ->latest()
            ->get();
            
        // Pengeluaran 1: Penarikan Dana yang sudah disetujui (Approved / Completed)
        $withdrawals = $campaign->withdrawals()
            ->whereIn('status', ['approved', 'completed'])
            ->latest()
            ->get();

        // Pengeluaran 2: Pengajuan Penarikan Dana yang MENUNGGU ACC dari Validator (Pending)
        $pendingWithdrawals = $campaign->withdrawals()
            ->where('status', 'pending')
            ->latest()
            ->get();
            
        // Pengeluaran 3: Seluruh Laporan Penyaluran Kampanye (Hasil Kegiatan)
        $distributions = $campaign->distributionReports()
            ->latest()
            ->get();

        $standaloneDistributions = $campaign->distributionReports()
            ->standalone()
            ->where('status', 'verified')
            ->get();

        $totalPenyaluran = $standaloneDistributions->sum('amount');
        $totalPenarikan = $withdrawals->sum('amount');
        $sisaSaldo = max(0, $campaign->current_amount - ($totalPenyaluran + $totalPenarikan));

        return view('validator.campaign-detail', array_merge($data, compact(
            'campaign', 
            'token', 
            'donations', 
            'pendingDonations',
            'withdrawals', 
            'pendingWithdrawals',
            'distributions',
            'totalPenyaluran',
            'totalPenarikan',
            'sisaSaldo'
        )));
    }

    // ACC / Verifikasi Donasi Masuk (Transfer Manual)
    public function approveDonation($token, $order_id)
    {
        $campaign = $this->getCampaign($token);
        $transaction = DonationTransaction::where('campaign_id', $campaign->id)
            ->where('order_id', $order_id)
            ->firstOrFail();

        if ($transaction->status === 'VERIFIED') {
            return back()->with('info', 'Donasi ini sudah diverifikasi sebelumnya.');
        }

        $oldStatus = $transaction->status;

        $transaction->update([
            'status' => 'VERIFIED',
            'verified_at' => Carbon::now(),
        ]);

        // Tambahkan dana ke saldo terkumpul kampanye
        if ($oldStatus !== 'VERIFIED') {
            $campaign->increment('current_amount', $transaction->amount);
        }

        // Berikan koin kebaikan ke user donatur jika ada
        if ($transaction->user && $oldStatus !== 'VERIFIED') {
            $transaction->user->addCoins(1, 'donation_completed');

            try {
                $transaction->user->notify(new \App\Notifications\CustomNotification(
                    'Donasi Berhasil Diverifikasi! 💰',
                    'Terima kasih banyak! Donasi Anda sebesar Rp ' . number_format($transaction->amount, 0, ',', '.') . ' untuk kampanye "' . $campaign->title . '" telah diverifikasi resmi oleh validator. Poin kebaikan telah ditambahkan ke profil Anda.',
                    'fas fa-coins',
                    'text-emerald-500',
                    route('profiles.index'),
                    'donasi'
                ));
            } catch (\Exception $userNotifEx) {
                \Log::warning('User notification on validator approve donation failed: ' . $userNotifEx->getMessage());
            }
        }

        $validatorName = $campaign->validator_name ?: 'Validator Lapangan';

        // Notifikasi Admin
        AdminNotification::create([
            'title' => '✅ Donasi Masuk Di-ACC Validator',
            'message' => 'Donasi sebesar Rp ' . number_format($transaction->amount, 0, ',', '.') . ' dari ' . ($transaction->donor_name ?: 'Hamba Allah') . ' untuk "' . $campaign->title . '" telah di-ACC oleh ' . $validatorName . '.',
            'category' => 'donasi',
            'priority' => 'medium',
            'icon' => '💰',
            'action_label' => 'Lihat Transaksi',
            'action_url' => route('admin.donations.show', $transaction->order_id),
            'related_campaign_id' => $campaign->id,
            'is_read' => false,
        ]);

        return back()->with('success', 'Donasi masuk sebesar Rp ' . number_format($transaction->amount, 0, ',', '.') . ' berhasil di-ACC! Saldo donasi kampanye telah bertambah.');
    }

    // Tolak Donasi Masuk
    public function rejectDonation(Request $request, $token, $order_id)
    {
        $campaign = $this->getCampaign($token);
        $transaction = DonationTransaction::where('campaign_id', $campaign->id)
            ->where('order_id', $order_id)
            ->firstOrFail();

        if ($transaction->status === 'CANCELLED') {
            return back()->with('info', 'Donasi ini sudah dibatalkan sebelumnya.');
        }

        $oldStatus = $transaction->status;
        $transaction->update([
            'status' => 'CANCELLED',
        ]);

        // Kurangi saldo jika sebelumnya sempat verified
        if ($oldStatus === 'VERIFIED') {
            $campaign->decrement('current_amount', $transaction->amount);
        }

        $validatorName = $campaign->validator_name ?: 'Validator Lapangan';
        $reason = $request->input('reason', 'Bukti transfer tidak valid atau dana tidak masuk.');

        AdminNotification::create([
            'title' => '❌ Donasi Masuk Ditolak Validator',
            'message' => 'Donasi Rp ' . number_format($transaction->amount, 0, ',', '.') . ' dari ' . ($transaction->donor_name ?: 'Hamba Allah') . ' untuk "' . $campaign->title . '" ditolak oleh ' . $validatorName . '. Alasan: ' . $reason,
            'category' => 'donasi',
            'priority' => 'medium',
            'icon' => '❌',
            'action_label' => 'Lihat Transaksi',
            'action_url' => route('admin.donations.show', $transaction->order_id),
            'related_campaign_id' => $campaign->id,
            'is_read' => false,
        ]);

        return back()->with('success', 'Donasi masuk telah ditolak.');
    }

    // ACC / Setujui Penarikan Dana
    public function approveWithdrawal(Request $request, $token, $withdrawal_id)
    {
        $campaign = $this->getCampaign($token);
        $withdrawal = Withdrawal::where('campaign_id', $campaign->id)
            ->where('id', $withdrawal_id)
            ->firstOrFail();

        if ($withdrawal->status !== 'pending') {
            return back()->with('info', 'Penarikan dana ini sudah diproses sebelumnya.');
        }

        // Checklist validasi wajib dari validator:
        $request->validate([
            'check_withdrawal_amount' => 'required|accepted',
            'check_withdrawal_note' => 'required|accepted',
            'check_withdrawal_permission' => 'required|accepted',
        ], [
            'check_withdrawal_amount.accepted' => 'Centang konfirmasi jumlah dana yang mau dipakai terlebih dahulu.',
            'check_withdrawal_note.accepted' => 'Centang konfirmasi pemeriksaan detail nota/struk belanja terlebih dahulu.',
            'check_withdrawal_permission.accepted' => 'Centang pernyataan persetujuan ACC pengeluaran dana terlebih dahulu.',
        ]);

        // Hitung saldo riil
        $usedManual = $campaign->withdrawals()
            ->whereIn('status', ['approved', 'completed'])
            ->where('id', '!=', $withdrawal->id)
            ->sum('amount');
        $usedValidator = $campaign->distributionReports()
            ->standalone()
            ->where('status', 'verified')
            ->sum('amount');
        $actualBalance = $campaign->current_amount - ($usedManual + $usedValidator);

        if ($withdrawal->amount > $actualBalance) {
            return back()->with('error', 'Gagal ACC! Saldo kampanye tidak mencukupi. Sisa saldo saat ini Rp ' . number_format($actualBalance, 0, ',', '.'));
        }

        $validatorName = $campaign->validator_name ?: 'Validator Lapangan';

        $checklistData = [
            'validator_name' => $validatorName,
            'approved_at' => now()->toIso8601String(),
            'check_withdrawal_amount' => true,
            'check_withdrawal_note' => true,
            'check_withdrawal_permission' => true,
            'validator_note' => $request->input('validator_note', null),
        ];

        $withdrawal->update([
            'status' => 'approved',
            'transferred_at' => now(),
            'validator_checklist' => $checklistData,
            'admin_note' => ($withdrawal->admin_note ? $withdrawal->admin_note . ' | ' : '') . 'Disetujui (ACC) oleh ' . $validatorName . ' pada ' . now()->format('d M Y, H:i') . ' WIB.' . ($request->filled('validator_note') ? ' Catatan: ' . $request->validator_note : ''),
        ]);

        // Otomatis sinkronkan status laporan penyaluran menjadi Terverifikasi
        try {
            DistributionReport::syncFromWithdrawal($withdrawal->fresh());
        } catch (\Throwable $e) {
            \Log::warning('Auto-sync DistributionReport gagal saat approveWithdrawal: ' . $e->getMessage());
        }

        // Buat notifikasi untuk Admin
        try {
            AdminNotification::create([
                'title' => '✅ Penarikan Dana Di-ACC Validator',
                'message' => 'Penarikan dana Rp ' . number_format($withdrawal->amount, 0, ',', '.') . ' (' . ($withdrawal->account_number ?: 'Biaya') . ') untuk "' . $campaign->title . '" telah di-ACC oleh validator dan kini resmi tercatat di riwayat keluar.',
                'category' => 'keuangan',
                'priority' => 'high',
                'icon' => '✅',
                'action_label' => 'Buka Buku Kas',
                'action_url' => route('admin.withdrawals.history', $campaign->id),
                'related_campaign_id' => $campaign->id,
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('AdminNotification gagal dibuat saat approveWithdrawal: ' . $e->getMessage());
        }

        return back()->with('success', 'Penarikan dana sebesar Rp ' . number_format($withdrawal->amount, 0, ',', '.') . ' berhasil di-ACC! Riwayat keluar sekarang resmi tercatat di penyaluran dana.');
    }

    // Tolak Pengajuan Penarikan Dana
    public function rejectWithdrawal(Request $request, $token, $withdrawal_id)
    {
        $campaign = $this->getCampaign($token);
        $withdrawal = Withdrawal::where('campaign_id', $campaign->id)
            ->where('id', $withdrawal_id)
            ->firstOrFail();

        if ($withdrawal->status !== 'pending') {
            return back()->with('info', 'Penarikan dana ini sudah diproses sebelumnya.');
        }

        $validatorName = $campaign->validator_name ?: 'Validator Lapangan';
        $reason = $request->input('reason', 'Ditolak oleh validator tanpa alasan tertulis.');

        $withdrawal->update([
            'status' => 'rejected',
            'admin_note' => ($withdrawal->admin_note ? $withdrawal->admin_note . ' | ' : '') . 'Ditolak oleh ' . $validatorName . ' pada ' . now()->format('d M Y, H:i') . ' WIB. Alasan: ' . $reason,
        ]);

        try {
            DistributionReport::syncFromWithdrawal($withdrawal->fresh());
        } catch (\Throwable $e) {
            \Log::warning('Auto-sync DistributionReport gagal saat rejectWithdrawal: ' . $e->getMessage());
        }

        // Buat notifikasi untuk Admin
        try {
            AdminNotification::create([
                'title' => '❌ Penarikan Dana Ditolak Validator',
                'message' => 'Penarikan dana Rp ' . number_format($withdrawal->amount, 0, ',', '.') . ' untuk "' . $campaign->title . '" ditolak oleh validator. Alasan: ' . $reason,
                'category' => 'keuangan',
                'priority' => 'high',
                'icon' => '❌',
                'action_label' => 'Buka Kas Kampanye',
                'action_url' => route('admin.withdrawals.history', $campaign->id),
                'related_campaign_id' => $campaign->id,
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('AdminNotification gagal dibuat saat rejectWithdrawal: ' . $e->getMessage());
        }

        return back()->with('success', 'Pengajuan penarikan dana berhasil ditolak.');
    }

    public function upload($token)
    {
        $campaign = $this->getCampaign($token);
        return view('validator.upload-proof', compact('campaign', 'token'));
    }

    public function store(Request $request, $token)
    {
        $campaign = $this->getCampaign($token);

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'recipient' => 'required|string|max:255',
            'description' => 'required|string',
            'proof_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $image = $request->file('proof_image');
        $imageName = 'dist_val_' . time() . '_' . Str::random(8) . '.' . $image->getClientOriginalExtension();
        
        $destinationPath = public_path('uploads/distributions');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        $image->move($destinationPath, $imageName);
        $imagePath = 'uploads/distributions/' . $imageName;

        $report = DistributionReport::create([
            'campaign_id' => $campaign->id,
            'amount' => $request->amount,
            'recipient' => $request->recipient,
            'description' => $request->description,
            'proof_image' => $imagePath,
            'status' => 'verified', // Terverifikasi langsung karena dilaporkan oleh validator resmi
            'admin_note' => 'Laporan penyaluran diunggah dan divalidasi langsung oleh Validator Lapangan.',
        ]);

        // Notifikasi Admin
        AdminNotification::create([
            'title' => 'Laporan Penyaluran dari Validator',
            'message' => 'Validator mengunggah laporan penyaluran Rp ' . number_format($request->amount, 0, ',', '.') . ' untuk ' . $campaign->title . '.',
            'category' => 'relawan',
            'priority' => 'medium',
            'icon' => '📑',
            'action_label' => 'Periksa Laporan',
            'action_url' => route('admin.distribution.show', $report->id),
            'related_campaign_id' => $campaign->id,
            'is_read' => false,
        ]);

        // Notifikasi otomatis ke Donatur: Dana Penyaluran Masuk
        try {
            $donorUserIds = \App\Models\DonationTransaction::where('campaign_id', $campaign->id)
                ->where('status', 'VERIFIED')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique();

            foreach ($donorUserIds as $donorId) {
                $donor = \App\Models\User::find($donorId);
                if ($donor) {
                    $donor->notify(new \App\Notifications\CustomNotification(
                        'Dana Donasi Telah Disalurkan 🎁',
                        'Kabar baik! Dana donasi untuk kampanye "' . $campaign->title . '" telah disalurkan sebesar Rp ' . number_format($request->amount, 0, ',', '.') . ' kepada penerima manfaat: ' . $request->recipient . ' oleh validator lapangan.',
                        'fas fa-gift',
                        'text-emerald-500',
                        route('donation.details', $campaign->id),
                        'donasi'
                    ));
                }
            }
        } catch (\Exception $donorEx) {
            \Log::warning('Donor notification on validator report upload failed: ' . $donorEx->getMessage());
        }

        return redirect()->route('validator.campaign', $token)
            ->with('success', 'Laporan penyaluran kampanye berhasil disimpan dan dicantumkan di portal!');
    }

    public function history($token)
    {
        $campaign = $this->getCampaign($token);
        
        $myCampaigns = collect();
        if ($campaign->validator_phone) {
            $myCampaigns = Campaign::where('validator_phone', $campaign->validator_phone)
                ->with('distributionReports')
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $myCampaigns = collect([$campaign->load('distributionReports')]);
        }
        
        $reports = $campaign->distributionReports()->latest()->get();
        return view('validator.history', compact('campaign', 'myCampaigns', 'token', 'reports'));
    }

    public function status($token)
    {
        $campaign = $this->getCampaign($token);
        $reports = $campaign->distributionReports()->latest()->get();
        $totalPenyaluran = $reports->where('status', 'verified')->sum('amount');
        return view('validator.status', compact('campaign', 'reports', 'token', 'totalPenyaluran'));
    }

    public function approveFinalReport(Request $request, $token)
    {
        $campaign = $this->getCampaign($token);

        $campaign->update([
            'final_report_status' => 'verified',
            'final_report_verified_at' => now(),
            'final_report_validator_note' => $request->input('validator_note', 'Laporan akhir pertanggungjawaban kas dan bukti transaksi kampanye telah ditinjau dan dinyatakan sah (ACC) oleh Validator Lapangan.'),
            'status' => 'completed',
        ]);

        \App\Models\AdminNotification::create([
            'title' => 'Laporan Akhir Disahkan Validator',
            'message' => ($campaign->validator_name ?: 'Validator') . ' telah mengesahkan (ACC) laporan akhir pertanggungjawaban kas untuk kampanye "' . $campaign->title . '".',
            'category' => 'laporan',
            'priority' => 'high',
            'icon' => '✅',
            'action_label' => 'Lihat Buku Kas',
            'action_url' => route('admin.withdrawals.history', $campaign->id),
            'related_campaign_id' => $campaign->id,
            'is_read' => false,
        ]);

        // Notifikasi ke Donatur: Kampanye Selesai & Laporan Akhir Disahkan
        try {
            $donorUserIds = \App\Models\DonationTransaction::where('campaign_id', $campaign->id)
                ->where('status', 'VERIFIED')
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique();

            foreach ($donorUserIds as $donorId) {
                $donor = \App\Models\User::find($donorId);
                if ($donor) {
                    $donor->notify(new \App\Notifications\CustomNotification(
                        'Kampanye Selesai & Laporan Akhir Disahkan 🏆',
                        'Seluruh penyaluran dana dan laporan pertanggungjawaban kas untuk kampanye "' . $campaign->title . '" telah disahkan resmi oleh validator. Terima kasih banyak atas peran serta Anda!',
                        'fas fa-award',
                        'text-indigo-500',
                        route('donation.details', $campaign->id),
                        'donasi'
                    ));
                }
            }
        } catch (\Exception $donorFinEx) {
            \Log::warning('Donor notification on final report failed: ' . $donorFinEx->getMessage());
        }

        return redirect()->route('validator.campaign', $token)->with('success', 'Laporan akhir kampanye berhasil disahkan (ACC)! Seluruh pertanggungjawaban kas dan bukti transaksi resmi tercatat sebagai program selesai.');
    }
}
