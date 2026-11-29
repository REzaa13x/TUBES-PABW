@extends('admin.layouts.master')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- HEADER & NAVIGASI --}}
    <div class="mb-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-gray-200">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('admin.withdrawals.index') }}" class="text-xs font-bold text-gray-500 hover:text-blue-600 flex items-center gap-1 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                    <span>Dashboard Keuangan</span>
                </a>
                <span class="text-gray-300">•</span>
                <span class="text-xs font-semibold text-gray-400">Buku Kas & Rekapan Akhir</span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">{{ $campaign->title }}</h1>
                
                {{-- Status Kampanye Badge --}}
                @if($isCampaignDone)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                        <i class="fas fa-flag-checkered text-xs"></i> Kampanye Selesai
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-blue-50 text-blue-700 border border-blue-200">
                        <i class="fas fa-circle text-[8px] animate-pulse text-blue-500"></i> Kampanye Aktif
                    </span>
                @endif

                {{-- Status Pertanggungjawaban Akhir --}}
                @if($campaign->final_report_status === 'verified')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-purple-100 text-purple-800 border border-purple-300">
                        <i class="fas fa-certificate text-purple-600"></i> Laporan Akhir Sah (ACC Validator)
                    </span>
                @elseif($campaign->final_report_status === 'sent')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-amber-100 text-amber-800 border border-amber-300">
                        <i class="fas fa-paper-plane text-amber-600"></i> Rekapan Terkirim ke Validator
                    </span>
                @endif
            </div>

            <p class="text-gray-500 text-sm mt-1.5">
                Pengelola: <strong class="text-gray-700">{{ $campaign->yayasan ?: ($campaign->user->name ?? 'Pembuat Kampanye') }}</strong> 
                @if($campaign->validator_name)
                    • Validator Lapangan: <strong class="text-emerald-700">{{ $campaign->validator_name }}</strong> ({{ $campaign->validator_phone ?: 'No HP -' }})
                @endif
            </p>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="flex flex-wrap items-center gap-2.5">
            {{-- Tombol Cetak / Print Rekapan --}}
            <button type="button" onclick="window.print()" 
                    class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 font-bold text-xs shadow-xs transition-all">
                <i class="fas fa-print text-gray-500"></i>
                <span>Cetak Rekapan</span>
            </button>

            {{-- TOMBOL UTAMA: KIRIM REKAPAN AKHIR KE VALIDATOR --}}
            @if($campaign->final_report_status === 'verified')
                <button type="button" onclick="openSendReportModal()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-black text-xs shadow-md shadow-purple-200 transition-all">
                    <i class="fas fa-check-double"></i>
                    <span>Laporan Akhir Telah Sah (Kirim Ulang)</span>
                </button>
            @elseif($campaign->final_report_status === 'sent')
                <button type="button" onclick="openSendReportModal()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-black text-xs shadow-md shadow-amber-200 transition-all">
                    <i class="fas fa-sync-alt"></i>
                    <span>Kirim Ulang Rekapan ke Validator</span>
                </button>
            @else
                <button type="button" onclick="openSendReportModal()"
                        class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs shadow-lg shadow-blue-500/25 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-paper-plane"></i>
                    <span>Kirim Rekapan Akhir ke Validator</span>
                </button>
            @endif
        </div>
    </div>

    {{-- WHATSAPP SHARE BANNER --}}
    @if(session('waLink'))
        <div class="mb-6 bg-gradient-to-r from-emerald-600 to-teal-700 text-white p-5 rounded-2xl shadow-lg shadow-emerald-500/20 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 bg-white/20 rounded-xl flex items-center justify-center text-2xl flex-shrink-0">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <div>
                    <h4 class="font-black text-base">Rekapan Siap Dikirim ke WhatsApp Validator!</h4>
                    <p class="text-xs text-emerald-100 mt-0.5">Teks ringkasan keuangan dan link akses bukti nota sudah otomatis disiapkan.</p>
                </div>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <a href="{{ session('waLink') }}" target="_blank"
                   class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white text-emerald-800 font-black text-xs shadow-md hover:bg-emerald-50 transition-all">
                    <i class="fab fa-whatsapp text-emerald-600 text-sm"></i>
                    <span>Buka WhatsApp Sekarang</span>
                </a>
            </div>
        </div>
    @endif

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center flex-shrink-0 text-emerald-600">
                    <i class="fas fa-check text-xs"></i>
                </div>
                <span class="font-semibold text-sm">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3.5 rounded-xl flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-6 h-6 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0 text-red-600">
                    <i class="fas fa-exclamation text-xs"></i>
                </div>
                <span class="font-semibold text-sm">{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600">
                <i class="fas fa-times text-xs"></i>
            </button>
        </div>
    @endif

    {{-- KARTU RINGKASAN REKAPAN BUKU KAS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        {{-- Total Uang Masuk --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Donasi Masuk</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-black text-emerald-600">+ Rp {{ number_format($totalIn, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1 font-medium">{{ $totalDonorsCount }} Transaksi Terverifikasi</p>
            </div>
        </div>

        {{-- Total Uang Keluar (Di-ACC) --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total Dana Keluar (Di-ACC)</span>
                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-black text-rose-600">- Rp {{ number_format($totalOut, 0, ',', '.') }}</p>
                <p class="text-xs text-gray-400 mt-1 font-medium">{{ $totalExpensesCount }} Pengeluaran Disetujui</p>
            </div>
        </div>

        {{-- Sisa Saldo Kas --}}
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50/60 p-6 rounded-2xl shadow-sm border border-blue-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Sisa Saldo Kas Saat Ini</span>
                <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center text-sm font-bold">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
            <div>
                <p class="text-2xl font-black text-blue-700">Rp {{ number_format($balance, 0, ',', '.') }}</p>
                <p class="text-xs text-blue-500 mt-1 font-medium">{{ $balance > 0 ? 'Tersedia untuk disalurkan' : 'Kas telah habis tersalurkan' }}</p>
            </div>
        </div>

        {{-- Target & Capaian --}}
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Target Donasi</span>
                <span class="text-xs font-black text-indigo-600">{{ $progress }}%</span>
            </div>
            <div>
                <p class="text-lg font-black text-gray-800">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</p>
                <div class="w-full bg-gray-100 rounded-full h-2 mt-2 overflow-hidden">
                    <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                </div>
                <p class="text-[10px] text-gray-400 mt-1.5 font-medium">
                    {{ $campaign->end_date ? 'Batas: ' . $campaign->end_date->format('d M Y') : 'Tanpa batas waktu' }}
                </p>
            </div>
        </div>
    </div>

    {{-- SEKSI: PENGAJUAN PENARIKAN MENUNGGU ACC VALIDATOR (JIKA ADA) --}}
    @if(isset($pendingWithdrawals) && $pendingWithdrawals->count() > 0)
        <div class="bg-amber-50/90 border-2 border-amber-300 rounded-2xl p-6 mb-8 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-amber-200">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-3 w-3 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                        </span>
                        <h3 class="text-base font-black text-amber-900">
                            {{ $pendingWithdrawals->count() }} Pengajuan Penarikan Menunggu ACC Validator
                        </h3>
                    </div>
                    <p class="text-xs text-amber-800 mt-1">
                        Dana berikut <strong>belum tercatat resmi di Buku Kas keluar</strong> di bawah karena belum disetujui oleh validator lapangan.
                    </p>
                </div>

                @if($campaign->distribution_token)
                    <a href="{{ route('validator.campaign', $campaign->distribution_token) }}" target="_blank"
                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow-sm transition-all self-start md:self-auto">
                        <i class="fas fa-check-double text-xs"></i>
                        <span>Buka Validator untuk ACC</span>
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto mt-4">
                <table class="min-w-full divide-y divide-amber-200 text-xs">
                    <thead>
                        <tr class="text-left font-bold text-amber-900 uppercase tracking-wider">
                            <th class="py-2.5 px-3">Tanggal Pengajuan</th>
                            <th class="py-2.5 px-3">Kategori</th>
                            <th class="py-2.5 px-3">Keterangan</th>
                            <th class="py-2.5 px-3 text-right">Nominal</th>
                            <th class="py-2.5 px-3 text-center">Bukti Nota</th>
                            <th class="py-2.5 px-3 text-center">Status</th>
                            <th class="py-2.5 px-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-amber-200/60 bg-white/60 rounded-xl">
                        @foreach($pendingWithdrawals as $pending)
                            <tr>
                                <td class="py-3 px-3 whitespace-nowrap text-gray-600 font-medium">
                                    {{ $pending->created_at->format('d M Y, H:i') }} WIB
                                </td>
                                <td class="py-3 px-3 whitespace-nowrap font-bold text-gray-800">
                                    <span class="block">{{ $pending->account_number ?: 'Biaya' }}</span>
                                    @if($pending->invoice_number)
                                        <span class="inline-flex items-center gap-1 text-[10px] text-blue-600 bg-blue-50 px-2 py-0.5 rounded-md font-mono mt-0.5 border border-blue-200">
                                            <i class="fas fa-hashtag text-[8px]"></i> {{ $pending->invoice_number }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-gray-700 max-w-xs">
                                    <p class="font-semibold text-gray-800">{{ $pending->account_holder_name }}</p>
                                    @if($pending->receipt_detail)
                                        <p class="text-[10px] text-gray-500 mt-0.5 bg-white/80 p-1.5 rounded-lg border border-amber-200/50 leading-relaxed">
                                            <strong>Rincian:</strong> {{ $pending->receipt_detail }}
                                        </p>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-right whitespace-nowrap font-black text-amber-700 text-sm">
                                    Rp {{ number_format($pending->amount, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    @if($pending->proof_file)
                                        <button type="button" onclick="previewProof('{{ asset('storage/' . $pending->proof_file) }}', 'Bukti Nota: {{ addslashes($pending->account_holder_name) }}')"
                                                class="text-blue-600 hover:text-blue-800 font-bold text-[11px] inline-flex items-center gap-1 underline">
                                            <i class="fas fa-receipt"></i> Nota
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-[10px]">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-amber-100 text-amber-800 border border-amber-300">
                                        ⏳ Menunggu ACC
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <form action="{{ route('admin.withdrawals.destroy', $pending->id) }}" method="POST" class="inline" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan penarikan dana sebesar Rp {{ number_format($pending->amount, 0, ',', '.') }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold text-[11px] hover:underline" title="Batalkan Pengajuan">
                                            <i class="fas fa-trash-alt mr-0.5"></i> Batalkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- SEKSI: PENGAJUAN YANG DITOLAK VALIDATOR (JIKA ADA) --}}
    @if(isset($rejectedWithdrawals) && $rejectedWithdrawals->count() > 0)
        <div class="bg-rose-50 border border-rose-200 rounded-2xl p-5 mb-8 shadow-sm">
            <h4 class="text-sm font-bold text-rose-900 flex items-center gap-2 mb-2">
                <i class="fas fa-times-circle text-rose-600"></i>
                <span>{{ $rejectedWithdrawals->count() }} Pengajuan Penarikan Ditolak Validator</span>
            </h4>
            <div class="space-y-2 mt-3">
                @foreach($rejectedWithdrawals as $rejected)
                    <div class="bg-white p-3 rounded-xl border border-rose-100 text-xs flex justify-between items-center">
                        <div>
                            <span class="font-bold text-slate-800">Rp {{ number_format($rejected->amount, 0, ',', '.') }}</span>
                            <span class="text-slate-500">• {{ $rejected->account_holder_name }}</span>
                            <p class="text-[11px] text-rose-600 mt-0.5 italic">{{ $rejected->admin_note }}</p>
                        </div>
                        <span class="text-[10px] text-slate-400 font-medium">{{ $rejected->updated_at->format('d M Y') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- BUKU KAS & REKAPAN TRANSAKSI MASUK DAN KELUAR --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mb-12">
        
        {{-- TAB NAVIGASI --}}
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <button type="button" onclick="switchTab('keluar')" id="tab-btn-keluar"
                        class="px-4 py-2 rounded-xl text-xs font-black transition-all bg-rose-600 text-white shadow-xs">
                    <i class="fas fa-arrow-up mr-1.5"></i>
                    <span>Dana Keluar & Bukti Nota ({{ $outgoingLogs->count() }})</span>
                </button>
                <button type="button" onclick="switchTab('masuk')" id="tab-btn-masuk"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all text-gray-600 hover:bg-gray-200">
                    <i class="fas fa-arrow-down mr-1.5"></i>
                    <span>Donasi Masuk Otomatis ({{ $incomingLogs->count() }})</span>
                </button>
            </div>

            <div class="text-xs text-gray-500 flex items-center gap-3">
                <span class="inline-flex items-center gap-1 font-semibold">
                    <i class="fas fa-lock text-emerald-600"></i> Tercatat Resmi Sistem
                </span>
            </div>
        </div>

        {{-- KONTEN TAB 1: UANG KELUAR & BUKTI NOTA --}}
        <div id="tab-content-keluar" class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal & Waktu</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Peruntukan & Kategori</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Rincian Belanja / Uraian</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Nominal Keluar</th>
                        <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Bukti Nota / Kwitansi</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status & Verifikator</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($outgoingLogs as $log)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            {{-- Tanggal --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                <span class="font-bold text-gray-700 block">{{ \Carbon\Carbon::parse($log->date)->format('d M Y') }}</span>
                                <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($log->date)->format('H:i') }} WIB</span>
                            </td>

                            {{-- Peruntukan & Kategori --}}
                            <td class="px-6 py-4">
                                @if($log->log_type === 'manual')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-black bg-blue-100 text-blue-700 uppercase tracking-wider mb-1">
                                        {{ $log->category }}
                                    </span>
                                    <p class="text-xs font-black text-gray-900">{{ $log->title }}</p>
                                    @if($log->invoice_number)
                                        <span class="inline-flex items-center gap-1 font-mono text-[10px] text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded border border-blue-200 mt-1">
                                            #{{ $log->invoice_number }}
                                        </span>
                                    @endif
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-black bg-purple-100 text-purple-700 uppercase tracking-wider mb-1">
                                        Penyaluran Lapangan
                                    </span>
                                    <p class="text-xs font-black text-gray-900">{{ $log->title }}</p>
                                @endif
                            </td>

                            {{-- Rincian Belanja --}}
                            <td class="px-6 py-4 max-w-xs">
                                <p class="text-xs text-gray-600 leading-relaxed font-medium">
                                    {{ $log->receipt_detail ?: '-' }}
                                </p>
                            </td>

                            {{-- Nominal --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <span class="text-sm font-black text-rose-600 font-mono">
                                    - Rp {{ number_format($log->amount, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- Bukti Nota / Kwitansi --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($log->proof_url)
                                    <div class="inline-flex flex-col items-center gap-1">
                                        <button type="button" onclick="previewProof('{{ $log->proof_url }}', 'Bukti Nota: {{ addslashes($log->title) }}')"
                                                class="group relative w-12 h-12 rounded-xl overflow-hidden border border-gray-200 hover:border-blue-400 shadow-2xs transition-all">
                                            <img src="{{ $log->proof_url }}" alt="Nota" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-xs transition-opacity">
                                                <i class="fas fa-search-plus"></i>
                                            </div>
                                        </button>
                                        <a href="{{ $log->proof_url }}" target="_blank" class="text-[10px] font-bold text-blue-600 hover:underline">
                                            Buka Asli
                                        </a>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs italic">Tanpa Nota</span>
                                @endif
                            </td>

                            {{-- Status & Verifikator --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs">
                                <span class="inline-flex items-center gap-1 font-bold text-emerald-700">
                                    <i class="fas fa-check-circle text-emerald-600"></i> Di-ACC Validator
                                </span>
                                <p class="text-[10px] text-gray-400 mt-0.5">
                                    {{ $campaign->validator_name ?: 'Validator Lapangan' }}
                                </p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center opacity-40">
                                    <i class="fas fa-receipt text-5xl mb-4 text-gray-400"></i>
                                    <p class="font-bold text-sm text-gray-600">Belum ada dana keluar yang disetujui (ACC).</p>
                                    <p class="text-xs text-gray-400 mt-1">Setiap pengeluaran kas yang disetujui validator akan otomatis tercatat di sini lengkap dengan bukti nota.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- KONTEN TAB 2: UANG MASUK (DONASI DARI DONATUR) --}}
        <div id="tab-content-masuk" class="overflow-x-auto hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal & Waktu</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Order ID / Kode</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Donatur</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Metode Pembayaran</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Nominal Donasi</th>
                        <th class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($incomingLogs as $item)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            {{-- Tanggal --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                <span class="font-bold text-gray-700 block">{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</span>
                                <span class="text-[10px] text-gray-400">{{ \Carbon\Carbon::parse($item->date)->format('H:i') }} WIB</span>
                            </td>

                            {{-- Order ID --}}
                            <td class="px-6 py-4 whitespace-nowrap font-mono text-xs font-bold text-gray-800">
                                {{ $item->order_id }}
                            </td>

                            {{-- Donatur --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 font-black text-xs flex items-center justify-center flex-shrink-0">
                                        {{ strtoupper(substr($item->donor_name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-gray-900">{{ $item->donor_name }}</p>
                                        <span class="text-[10px] text-gray-400">{{ $item->donor_email }}</span>
                                    </div>
                                </div>
                            </td>

                            {{-- Metode Pembayaran --}}
                            <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600 font-medium">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 text-[11px] font-bold">
                                    <i class="far fa-credit-card text-gray-400"></i>
                                    {{ $item->payment_method }}
                                </span>
                            </td>

                            {{-- Nominal --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <span class="text-sm font-black text-emerald-600 font-mono">
                                    + Rp {{ number_format($item->amount, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    ✓ Berhasil Masuk
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center opacity-40">
                                    <i class="fas fa-hand-holding-usd text-5xl mb-4 text-gray-400"></i>
                                    <p class="font-bold text-sm text-gray-600">Belum ada donasi masuk yang terverifikasi.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

{{-- =============================================================== --}}
{{-- MODAL 1: KIRIM REKAPAN AKHIR KAMPANYE KE VALIDATOR --}}
{{-- =============================================================== --}}
<div id="sendReportModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-8 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeSendReportModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full border border-slate-100">
            <form action="{{ route('admin.withdrawals.sendFinalReport', $campaign->id) }}" method="POST">
                @csrf
                
                {{-- Modal Header --}}
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6 sm:p-8 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/20 text-white">
                            <i class="fas fa-paper-plane"></i> Laporan Pertanggungjawaban
                        </span>
                        <button type="button" onclick="closeSendReportModal()" class="text-white/70 hover:text-white p-1 rounded-lg">
                            <i class="fas fa-times text-sm"></i>
                        </button>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-black tracking-tight">Kirim Rekapan Akhir ke Validator</h3>
                    <p class="text-blue-100 text-xs sm:text-sm mt-1">Kirim seluruh riwayat keluar masuk kas dan bukti nota kepada validator lapangan untuk ditinjau dan disahkan.</p>
                </div>

                {{-- Modal Body --}}
                <div class="p-6 sm:p-8 space-y-6">
                    {{-- Summary Ringkas --}}
                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200/80 space-y-2.5 text-xs">
                        <div class="flex justify-between items-center text-slate-600">
                            <span>Program Kampanye:</span>
                            <strong class="text-slate-900 text-right">{{ $campaign->title }}</strong>
                        </div>
                        <div class="flex justify-between items-center text-slate-600">
                            <span>Validator Tujuan:</span>
                            <strong class="text-emerald-700">{{ $campaign->validator_name ?: 'Validator Lapangan' }} ({{ $campaign->validator_phone ?: 'No HP -' }})</strong>
                        </div>
                        <hr class="border-slate-200">
                        <div class="flex justify-between items-center font-bold">
                            <span class="text-emerald-700">Total Donasi Masuk:</span>
                            <span class="text-emerald-700 font-black">+ Rp {{ number_format($totalIn, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center font-bold">
                            <span class="text-rose-700">Total Dana Keluar (Di-ACC):</span>
                            <span class="text-rose-700 font-black">- Rp {{ number_format($totalOut, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center font-bold pt-1 border-t border-slate-200">
                            <span class="text-blue-700">Sisa Saldo Kas:</span>
                            <span class="text-blue-700 font-black text-sm">Rp {{ number_format($balance, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Catatan Pengesahan dari Admin --}}
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">
                            Catatan Pertanggungjawaban Admin (Opsional)
                        </label>
                        <textarea name="admin_note" rows="3" 
                                  placeholder="Tuliskan catatan atau instruksi penutup untuk validator (contoh: Semua nota belanja alat dan kuitansi obat sudah dilampirkan lengkap. Mohon disahkan sebagai laporan akhir kampanye.)"
                                  class="w-full px-4 py-3 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-blue-500 font-medium"></textarea>
                    </div>

                    {{-- Checkbox Tandai Selesai --}}
                    <label class="flex items-start gap-3 p-3.5 rounded-xl bg-blue-50/60 border border-blue-200 cursor-pointer select-none">
                        <input type="checkbox" name="mark_completed" value="1" {{ $isCampaignDone ? 'checked' : '' }}
                               class="mt-0.5 w-4 h-4 rounded text-blue-600 focus:ring-0 cursor-pointer">
                        <div class="text-xs">
                            <strong class="block text-blue-900 font-bold">Tandai Kampanye Ini Resmi Selesai (Completed)</strong>
                            <span class="text-blue-700 text-[11px]">Kampanye akan ditandai selesai dan ditutup untuk penerimaan donasi baru.</span>
                        </div>
                    </label>
                </div>

                {{-- Modal Footer --}}
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeSendReportModal()" 
                            class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs shadow-md shadow-blue-500/20 transition-all flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i>
                        <span>Kirim Rekapan Akhir</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =============================================================== --}}
{{-- MODAL 2: PREVIEW BUKTI NOTA / KWITANSI --}}
{{-- =============================================================== --}}
<div id="proofModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-8 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity" onclick="closeProofModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

        <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-100">
            <div class="p-4 sm:p-6 border-b border-gray-100 flex items-center justify-between">
                <h4 id="proofModalTitle" class="text-sm font-black text-gray-900 truncate pr-4">Bukti Nota / Kwitansi</h4>
                <button type="button" onclick="closeProofModal()" class="text-gray-400 hover:text-gray-600 p-1">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>
            <div class="p-4 bg-slate-900 flex items-center justify-center min-h-[300px]">
                <img id="proofModalImg" src="" alt="Bukti Nota" class="max-h-[70vh] max-w-full object-contain rounded-lg shadow-lg">
            </div>
            <div class="p-4 bg-gray-50 border-t border-gray-100 flex justify-between items-center text-xs">
                <span class="text-gray-500">Bukti resmi transaksi pengeluaran kas</span>
                <a id="proofModalDownload" href="" target="_blank" class="font-bold text-blue-600 hover:underline flex items-center gap-1">
                    <i class="fas fa-external-link-alt text-[10px]"></i> Buka Gambar Penuh
                </a>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT LOGIC --}}
<script>
    function switchTab(type) {
        const btnKeluar = document.getElementById('tab-btn-keluar');
        const btnMasuk = document.getElementById('tab-btn-masuk');
        const contentKeluar = document.getElementById('tab-content-keluar');
        const contentMasuk = document.getElementById('tab-content-masuk');

        if (type === 'keluar') {
            btnKeluar.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all bg-rose-600 text-white shadow-xs';
            btnMasuk.className = 'px-4 py-2 rounded-xl text-xs font-bold transition-all text-gray-600 hover:bg-gray-200';
            contentKeluar.classList.remove('hidden');
            contentMasuk.classList.add('hidden');
        } else {
            btnMasuk.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all bg-emerald-600 text-white shadow-xs';
            btnKeluar.className = 'px-4 py-2 rounded-xl text-xs font-bold transition-all text-gray-600 hover:bg-gray-200';
            contentMasuk.classList.remove('hidden');
            contentKeluar.classList.add('hidden');
        }
    }

    function openSendReportModal() {
        document.getElementById('sendReportModal').classList.remove('hidden');
    }

    function closeSendReportModal() {
        document.getElementById('sendReportModal').classList.add('hidden');
    }

    function previewProof(url, title) {
        document.getElementById('proofModalImg').src = url;
        document.getElementById('proofModalDownload').href = url;
        document.getElementById('proofModalTitle').innerText = title || 'Bukti Nota / Kwitansi';
        document.getElementById('proofModal').classList.remove('hidden');
    }

    function closeProofModal() {
        document.getElementById('proofModal').classList.add('hidden');
    }
</script>
@endsection
