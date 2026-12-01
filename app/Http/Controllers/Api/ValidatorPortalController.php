<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\DistributionReport;
use App\Models\Withdrawal;
use App\Models\DonationTransaction;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class ValidatorPortalController extends Controller
{
    private function getCampaign($token)
    {
        return Campaign::where('distribution_token', $token)
            ->orWhere('verification_token', $token)
            ->first();
    }

    public function dashboard($token)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) {
            return response()->json(['message' => 'Token tidak valid'], 404);
        }

        $totalPenyaluran = $campaign->distributionReports()->where('status', 'verified')->sum('amount');
        
        return response()->json([
            'status' => 'success',
            'data' => [
                'campaign' => [
                    'id' => $campaign->id,
                    'title' => $campaign->title,
                    'description' => $campaign->description,
                    'status' => $campaign->status,
                    'target_amount' => $campaign->target_amount,
                    'current_amount' => $campaign->current_amount,
                    'total_disbursed' => $totalPenyaluran,
                    'image' => $campaign->image,
                    'kategori' => $campaign->kategori,
                    'lokasi' => $campaign->lokasi,
                    'jenis_penerima' => $campaign->jenis_penerima,
                    'whatsapp' => $campaign->whatsapp,
                ],
                'latest_reports' => $campaign->distributionReports()->latest()->take(5)->get()
            ]
        ]);
    }

    public function verifyCampaign($token)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return response()->json(['message' => 'Token tidak valid'], 404);
        
        if (strtolower($campaign->status) !== 'pending') {
            return response()->json(['message' => 'Kampanye sudah terverifikasi'], 400);
        }

        // Gunakan nama yang sudah ditugaskan admin atau default jika tidak ada
        $finalValidatorName = $campaign->validator_name ?: 'Validator Lapangan';

        $campaign->update([
            'status' => 'verified',
            'verified_at' => Carbon::now(),
            'validator_name' => $finalValidatorName,
        ]);

        return response()->json(['message' => 'Kampanye berhasil disetujui']);
    }

    public function storeReport(Request $request, $token)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return response()->json(['message' => 'Token tidak valid'], 404);

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string',
            'proof_image' => 'required|image|max:5120',
        ]);

        $path = $request->file('proof_image')->store('distribution-proofs', 'public');

        $report = DistributionReport::create([
            'campaign_id' => $campaign->id,
            'amount' => $request->amount,
            'description' => $request->description,
            'proof_image' => $path,
            'status' => 'pending',
        ]);

        // Notifikasi ke Admin: Laporan Penyaluran Baru dari Validator
        try {
            AdminNotification::create([
                'title'               => '📋 Laporan Penyaluran Baru',
                'message'             => 'Laporan pertanggungjawaban penyaluran dana sebesar Rp ' . number_format($report->amount, 0, ',', '.') . ' untuk kampanye "' . $campaign->title . '" telah diajukan oleh validator lapangan.',
                'category'            => 'laporan',
                'priority'            => 'high',
                'icon'                => '📋',
                'type'                => 'distribution_report_submitted',
                'action_label'        => 'Tinjau Laporan',
                'action_url'          => route('admin.distribution.show', $report->id),
                'related_campaign_id' => $campaign->id,
                'metadata'            => [
                    'campaign_title' => $campaign->title,
                    'amount'         => $report->amount,
                    'description'    => $report->description,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to create admin notification for distribution report: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Laporan penyaluran berhasil dikirim',
            'data' => $report
        ]);
    }

    public function history($token)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return response()->json(['message' => 'Token tidak valid'], 404);

        $reports = $campaign->distributionReports()->latest()->get();
        return response()->json(['status' => 'success', 'data' => $reports]);
    }

    public function approveWithdrawal($token, $withdrawal_id)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return response()->json(['message' => 'Token tidak valid'], 404);

        $withdrawal = Withdrawal::where('campaign_id', $campaign->id)
            ->where('id', $withdrawal_id)
            ->first();

        if (!$withdrawal) return response()->json(['message' => 'Penarikan tidak ditemukan'], 404);
        if ($withdrawal->status !== 'pending') return response()->json(['message' => 'Penarikan sudah diproses'], 400);

        $usedManual = $campaign->withdrawals()->whereIn('status', ['approved', 'completed'])->sum('amount');
        $usedValidator = $campaign->distributionReports()->standalone()->where('status', 'verified')->sum('amount');
        $actualBalance = $campaign->current_amount - ($usedManual + $usedValidator);

        if ($withdrawal->amount > $actualBalance) {
            return response()->json(['message' => 'Saldo kampanye tidak mencukupi'], 400);
        }

        $validatorName = $campaign->validator_name ?: 'Validator Lapangan';

        $withdrawal->update([
            'status' => 'approved',
            'transferred_at' => now(),
            'admin_note' => ($withdrawal->admin_note ? $withdrawal->admin_note . ' | ' : '') . 'Disetujui (ACC) oleh ' . $validatorName . ' pada ' . now()->format('d M Y, H:i') . ' WIB.',
        ]);

        try {
            DistributionReport::syncFromWithdrawal($withdrawal->fresh());
        } catch (\Throwable $e) {
            \Log::warning('API approveWithdrawal sync DistributionReport failed: ' . $e->getMessage());
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Penarikan dana berhasil di-ACC',
            'data' => $withdrawal
        ]);
    }

    public function rejectWithdrawal(Request $request, $token, $withdrawal_id)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return response()->json(['message' => 'Token tidak valid'], 404);

        $withdrawal = Withdrawal::where('campaign_id', $campaign->id)
            ->where('id', $withdrawal_id)
            ->first();

        if (!$withdrawal) return response()->json(['message' => 'Penarikan tidak ditemukan'], 404);
        if ($withdrawal->status !== 'pending') return response()->json(['message' => 'Penarikan sudah diproses'], 400);

        $validatorName = $campaign->validator_name ?: 'Validator Lapangan';
        $reason = $request->input('reason', 'Ditolak oleh validator');

        $withdrawal->update([
            'status' => 'rejected',
            'admin_note' => ($withdrawal->admin_note ? $withdrawal->admin_note . ' | ' : '') . 'Ditolak oleh ' . $validatorName . ': ' . $reason,
        ]);

        try {
            DistributionReport::syncFromWithdrawal($withdrawal->fresh());
        } catch (\Throwable $e) {
            \Log::warning('API rejectWithdrawal sync DistributionReport failed: ' . $e->getMessage());
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Penarikan dana ditolak',
            'data' => $withdrawal
        ]);
    }

    public function approveDonation($token, $order_id)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return response()->json(['message' => 'Token tidak valid'], 404);

        $transaction = DonationTransaction::where('campaign_id', $campaign->id)
            ->where('order_id', $order_id)
            ->first();

        if (!$transaction) return response()->json(['message' => 'Transaksi donasi tidak ditemukan'], 404);
        if ($transaction->status === 'VERIFIED') return response()->json(['message' => 'Donasi sudah diverifikasi'], 400);

        $oldStatus = $transaction->status;

        $transaction->update([
            'status' => 'VERIFIED',
            'verified_at' => Carbon::now(),
        ]);

        if ($oldStatus !== 'VERIFIED') {
            $campaign->increment('current_amount', $transaction->amount);
        }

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
                \Log::warning('User notification on api approve donation failed: ' . $userNotifEx->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Donasi berhasil di-ACC oleh validator',
            'data' => $transaction
        ]);
    }

    public function rejectDonation(Request $request, $token, $order_id)
    {
        $campaign = $this->getCampaign($token);
        if (!$campaign) return response()->json(['message' => 'Token tidak valid'], 404);

        $transaction = DonationTransaction::where('campaign_id', $campaign->id)
            ->where('order_id', $order_id)
            ->first();

        if (!$transaction) return response()->json(['message' => 'Transaksi donasi tidak ditemukan'], 404);
        if ($transaction->status === 'CANCELLED') return response()->json(['message' => 'Donasi sudah dibatalkan'], 400);

        $oldStatus = $transaction->status;
        $transaction->update([
            'status' => 'CANCELLED',
        ]);

        if ($oldStatus === 'VERIFIED') {
            $campaign->decrement('current_amount', $transaction->amount);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Donasi berhasil ditolak oleh validator',
            'data' => $transaction
        ]);
    }
}
