<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Campaign;
use App\Models\DonationTransaction;
use App\Models\AdminNotification;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function index($campaignId = null)
    {
        $campaign = null;
        $donaturCount = 0;
        $sisaHari = 0;
        $summary = [
            'withdrawals' => collect(),
            'distributionHistory' => collect(),
            'totalDistributed' => 0,
            'totalDonated' => 0,
            'remainingFunds' => 0,
        ];

        // If a campaign ID is provided, try to fetch the campaign details
        if ($campaignId) {
            $campaign = Campaign::find($campaignId);

            if ($campaign) {
                // Hitung jumlah donatur (jumlah transaksi donasi yang telah diverifikasi untuk kampanye ini)
                $donaturCount = \App\Models\DonationTransaction::where('campaign_id', $campaign->id)
                    ->where('status', 'VERIFIED')
                    ->count();

                // Hitung sisa hari dari tanggal akhir kampanye
                $endDate = \Carbon\Carbon::parse($campaign->end_date);
                $sisaHari = max(0, \Carbon\Carbon::today()->diffInDays($endDate, false));

                $summary = $campaign->getPublicDistributionSummary();
            }
        }

        return view('donation-details', array_merge(
            compact('campaign', 'donaturCount', 'sisaHari'),
            $summary
        ));
    }

    public function detail($campaignId = null)
    {
        $campaign = null;

        // If a campaign ID is provided, try to fetch the campaign details
        if ($campaignId) {
            $campaign = Campaign::find($campaignId);
        }

        return view('donation-detail', compact('campaign'));
    }

    public function checkout($campaignId = null)
    {
        $campaign = null;

        // If a campaign ID is provided, try to fetch the campaign details
        if ($campaignId) {
            $campaign = Campaign::find($campaignId);
        }

        return view('donation-checkout', compact('campaign'));
    }

    public function manualTransfer($order_id)
    {
        $transaction = \App\Models\DonationTransaction::where('order_id', $order_id)->first();

        if (!$transaction) {
            abort(404, 'Transaction not found');
        }

        // Check if the transaction belongs to the authenticated user
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Access denied. This transaction does not belong to you.');
        }

        return view('manual-transfer-instruction', compact('transaction'));
    }

    public function downloadTransactionPDF($order_id)
    {
        $transaction = \App\Models\DonationTransaction::where('order_id', $order_id)->first();

        if (!$transaction) {
            abort(404, 'Transaction not found');
        }

        // Check if the transaction belongs to the authenticated user
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Access denied. This transaction does not belong to you.');
        }

        // Generate PDF using laravel-dompdf
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('pdf.transaction-instruction', compact('transaction'));

        return $pdf->download('instruksi-transfer-' . $order_id . '.pdf');
    }

    public function process(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1000',
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'required|email|max:255',
            'donor_phone' => 'nullable|string|max:20',
            'anonymous' => 'nullable|boolean',
            'campaign_id' => 'required|exists:campaigns,id',
            'prayer' => 'nullable|string|max:1000',
            'payment_method' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Generate unique order ID
        $order_id = 'DONGIV-' . strtoupper(Str::random(10));

        // Create transaction with AWAITING_TRANSFER status
        $transaction = \App\Models\DonationTransaction::create([
            'order_id' => $order_id,
            'amount' => $request->amount,
            'donor_name' => $request->donor_name,
            'donor_email' => $request->donor_email,
            'donor_phone' => $request->donor_phone,
            'user_id' => auth()->id() ?? null,
            'anonymous' => $request->anonymous ?? 0,
            'status' => 'AWAITING_TRANSFER',
            'campaign_id' => $request->campaign_id,
            'prayer' => $request->prayer,
            'payment_method' => $request->payment_method,
            'transfer_deadline' => now()->addHours(24)
        ]);

        // Notifikasi otomatis: Donasi dibuat
        try {
            $campaign = Campaign::find($request->campaign_id);
            $campaignTitle = $campaign ? $campaign->title : 'Kampanye DonGiv';

            // Notifikasi ke User (jika login)
            if (auth()->check()) {
                auth()->user()->notify(new \App\Notifications\CustomNotification(
                    'Donasi Dibuat 💰',
                    'Transaksi donasi sebesar Rp ' . number_format($request->amount, 0, ',', '.') . ' untuk kampanye "' . $campaignTitle . '" berhasil dibuat. Silakan lakukan pembayaran dan unggah bukti transfer sebelum batas waktu.',
                    'fas fa-hand-holding-heart',
                    'text-blue-500',
                    route('donation.manual.transfer', ['order_id' => $order_id]),
                    'donasi'
                ));
            }

            // Notifikasi ke Admin
            AdminNotification::create([
                'title'               => '💰 Donasi Baru Dibuat',
                'message'             => $request->donor_name . ' membuat pesanan donasi Rp ' . number_format($request->amount, 0, ',', '.') . ' untuk kampanye "' . $campaignTitle . '" (Menunggu transfer).',
                'category'            => 'donasi',
                'priority'            => 'low',
                'icon'                => '💰',
                'type'                => 'donation_created',
                'action_label'        => 'Lihat Transaksi',
                'action_url'          => route('admin.donations.show', $order_id),
                'related_campaign_id' => $request->campaign_id,
                'related_user_id'     => auth()->id(),
                'metadata'            => [
                    'order_id'       => $order_id,
                    'amount'         => $request->amount,
                    'donor_name'     => $request->donor_name,
                    'campaign_title' => $campaignTitle,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::warning('Notification on donation create failed: ' . $e->getMessage());
        }

        return redirect()->route('donation.manual.transfer', ['order_id' => $order_id])
            ->with('success', 'Pemesanan donasi berhasil! Silakan lakukan pembayaran dan upload bukti transfer.');
    }

    public function uploadProof(Request $request, $order_id)
    {
        $transaction = \App\Models\DonationTransaction::where('order_id', $order_id)->first();

        if (!$transaction) {
            return redirect()->back()->with('error', 'Transaksi tidak ditemukan');
        }

        // Check if the transaction belongs to the authenticated user
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Access denied. This transaction does not belong to you.');
        }

        // Only allow uploading proof for transactions with status AWAITING_TRANSFER
        if ($transaction->status !== 'AWAITING_TRANSFER') {
            return redirect()->back()->with('error', 'Bukti transfer hanya bisa diupload untuk transaksi yang menunggu transfer');
        }

        $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('proof')) {
            $file = $request->file('proof');
            $filename = 'transfer-proof-' . $order_id . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('transfer-proofs', $filename, 'public');

            $transaction->update([
                'proof_of_transfer_path' => $path,
                'status' => 'PENDING_VERIFICATION'  // This means it's added to history and waiting admin verification
            ]);

            // Notifikasi ke admin: bukti transfer diunggah
            try {
                $campaign = $transaction->campaign_id ? Campaign::find($transaction->campaign_id) : null;
                AdminNotification::create([
                    'title'               => '📎 Bukti Transfer Diunggah',
                    'message'             => ($transaction->donor_name ?? auth()->user()->name ?? 'Pengguna') .
                        ' telah mengunggah bukti transfer untuk donasi Rp' .
                        number_format($transaction->amount, 0, ',', '.') .
                        ($campaign ? ' pada kampanye "' . $campaign->title . '"' : '') . '. Harap verifikasi segera.',
                    'category'            => 'donasi',
                    'priority'            => 'high',
                    'icon'                => '📎',
                    'type'                => 'donation_proof_uploaded',
                    'action_label'        => 'Verifikasi Sekarang',
                    'action_url'          => route('admin.donations.show', $order_id),
                    'related_campaign_id' => $transaction->campaign_id,
                    'related_user_id'     => auth()->id(),
                    'metadata'            => [
                        'order_id'       => $order_id,
                        'amount'         => $transaction->amount,
                        'donor_name'     => $transaction->donor_name,
                        'campaign_title' => $campaign ? $campaign->title : null,
                        'proof_path'     => $path,
                    ],
                ]);

                // Notifikasi otomatis ke User (Donatur)
                if (auth()->check()) {
                    auth()->user()->notify(new \App\Notifications\CustomNotification(
                        'Bukti Transfer Diterima 📎',
                        'Bukti transfer donasi Anda sebesar Rp ' . number_format($transaction->amount, 0, ',', '.') .
                            ($campaign ? ' untuk kampanye "' . $campaign->title . '"' : '') .
                            ' berhasil diunggah. Tim kami sedang memverifikasi pembayaran Anda.',
                        'fas fa-file-invoice-dollar',
                        'text-amber-500',
                        route('profiles.index'),
                        'donasi'
                    ));
                }
            } catch (\Exception $notifEx) {
                \Log::warning('Admin/User notification for proof upload failed: ' . $notifEx->getMessage());
            }

            return redirect()->route('donation.success', ['order_id' => $order_id, 'amount' => $transaction->amount])
                ->with('success', 'Bukti transfer berhasil diupload. Mohon tunggu verifikasi admin.');
        }

        return redirect()->back()->with('error', 'Gagal mengupload bukti transfer');
    }

    /**
     * Admin index to show all donation transactions
     */
    public function adminIndex()
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Access denied. You must be an admin to access this page.');
        }

        // Load all donation transactions with user and campaign data
        $transactions = \App\Models\DonationTransaction::with(['user', 'campaign'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.donations.index', compact('transactions'));
    }

    /**
     * Show single donation transaction for admin
     */
    public function showForAdmin($order_id)
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Access denied. You must be an admin to access this page.');
        }

        $transaction = \App\Models\DonationTransaction::where('order_id', $order_id)
            ->with(['user', 'campaign'])
            ->first();

        if (!$transaction) {
            abort(404, 'Transaction not found');
        }

        return view('admin.donations.show', compact('transaction'));
    }

    /**
     * Show invoice for admin to verify payment
     */
    public function showInvoiceForAdmin($order_id)
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Access denied. You must be an admin to access this page.');
        }

        $transaction = \App\Models\DonationTransaction::where('order_id', $order_id)
            ->with(['user', 'campaign'])
            ->first();

        if (!$transaction) {
            abort(404, 'Transaction not found');
        }

        return view('admin.donations.invoice', compact('transaction'));
    }


    /**
     * Update transaction status - for admin use
     */
    public function updateStatus(Request $request, $order_id)
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Access denied. You must be an admin to update transaction status.');
        }

        $transaction = \App\Models\DonationTransaction::where('order_id', $order_id)->first();

        if (!$transaction) {
            abort(404, 'Transaction not found');
        }

        $request->validate([
            'status' => 'required|in:AWAITING_TRANSFER,PENDING_VERIFICATION,VERIFIED,CANCELLED'
        ]);

        $oldStatus = $transaction->status;
        $transaction->update(['status' => $request->status]);

        // If status is changing to VERIFIED (Paid) from a non-verified status, update campaign amount
        if ($request->status === 'VERIFIED' && $oldStatus !== 'VERIFIED' && $transaction->campaign_id) {
            // Add the donation amount to the campaign's current amount
            $campaign = \App\Models\Campaign::find($transaction->campaign_id);
            if ($campaign) {
                $campaign->increment('current_amount', $transaction->amount);
            }
        }
        // If status is changing from VERIFIED to something else, subtract the donation amount
        elseif ($oldStatus === 'VERIFIED' && $request->status !== 'VERIFIED' && $transaction->campaign_id) {
            $campaign = \App\Models\Campaign::find($transaction->campaign_id);
            if ($campaign) {
                $campaign->decrement('current_amount', $transaction->amount);
            }
        }

        // Award coins and notify user if transaction is marked as VERIFIED (Paid) and was previously not verified
        if ($request->status === 'VERIFIED' && $oldStatus !== 'VERIFIED' && $transaction->user) {
            $transaction->user->addCoins(1, 'donation_completed');

            try {
                $campaign = \App\Models\Campaign::find($transaction->campaign_id);
                $campaignTitle = $campaign ? $campaign->title : 'DonGiv';

                $transaction->user->notify(new \App\Notifications\CustomNotification(
                    'Donasi Berhasil Diverifikasi! 💰',
                    'Terima kasih banyak! Donasi Anda sebesar Rp ' . number_format($transaction->amount, 0, ',', '.') . ' untuk kampanye "' . $campaignTitle . '" telah berhasil diverifikasi. Poin kebaikan telah ditambahkan ke profil Anda.',
                    'fas fa-coins',
                    'text-emerald-500',
                    route('profiles.index'),
                    'donasi'
                ));
            } catch (\Exception $userNotifEx) {
                \Log::warning('User notification on donation verified failed: ' . $userNotifEx->getMessage());
            }
        }

        // Determine success message based on status
        $statusMessages = [
            'VERIFIED' => 'Pembayaran berhasil diverifikasi. Donasi telah diproses dan poin kebaikan ditambahkan.',
            'CANCELLED' => 'Pembayaran ditolak. Donasi dibatalkan.',
            'PENDING_VERIFICATION' => 'Status pembayaran diubah menjadi menunggu verifikasi.',
            'AWAITING_TRANSFER' => 'Status pembayaran diubah menjadi menunggu transfer.'
        ];

        $message = $statusMessages[$request->status] ?? 'Status transaksi berhasil diperbarui';

        return redirect()->back()->with('success', $message);
    }

    /**
     * Delete a donation transaction - for admin use
     */
    public function destroy($order_id)
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Access denied. You must be an admin to delete transaction.');
        }

        $transaction = \App\Models\DonationTransaction::where('order_id', $order_id)->first();

        if (!$transaction) {
            return redirect()->back()->with('error', 'Transaction not found');
        }

        // Delete the transaction
        $transaction->delete();

        return redirect()->back()->with('success', 'Donasi berhasil dihapus');
    }
}