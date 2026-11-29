@extends('validator.layouts.validator')

@section('title', 'Detail & Hasil Laporan Kampanye')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    <!-- Back Button & Quick Jump -->
    <div class="flex items-center justify-between">
        <a href="{{ route('validator.dashboard', $token) }}" class="inline-flex items-center gap-2 text-[10px] font-black text-slate-500 hover:text-blue-600 bg-white border border-slate-200/60 px-4 py-2.5 rounded-xl transition-all shadow-xs">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Kampanye
        </a>

        <div class="flex items-center gap-2">
            @if(isset($pendingDonations) && $pendingDonations->count() > 0)
                <button type="button" onclick="switchTab('pemasukan'); document.getElementById('acc-donasi-section')?.scrollIntoView({behavior: 'smooth'})" 
                        class="inline-flex items-center gap-1.5 text-[10px] font-black text-emerald-900 bg-emerald-100 border border-emerald-300 px-3.5 py-2 rounded-xl hover:bg-emerald-200 transition-all animate-pulse">
                    <i class="fas fa-hand-holding-heart text-emerald-700"></i> ACC Donasi Masuk ({{ $pendingDonations->count() }})
                </button>
            @endif
            @if(isset($pendingWithdrawals) && $pendingWithdrawals->count() > 0)
                <a href="#acc-penarikan-section" class="inline-flex items-center gap-1.5 text-[10px] font-black text-amber-900 bg-amber-100 border border-amber-300 px-3.5 py-2 rounded-xl hover:bg-amber-200 transition-all animate-pulse">
                    <i class="fas fa-hand-holding-usd text-amber-700"></i> Butuh ACC Penarikan ({{ $pendingWithdrawals->count() }})
                </a>
            @endif
            <a href="#hasil-laporan-section" class="inline-flex items-center gap-1.5 text-[10px] font-black text-emerald-700 bg-emerald-50 border border-emerald-200/60 px-3.5 py-2 rounded-xl hover:bg-emerald-100 transition-all">
                <i class="fas fa-clipboard-check"></i> Langsung ke Hasil Laporan ({{ $distributions->count() }})
            </a>
            <a href="{{ route('validator.upload', $token) }}" class="inline-flex items-center gap-1.5 text-[10px] font-black text-blue-600 bg-blue-50 border border-blue-200/60 px-3.5 py-2 rounded-xl hover:bg-blue-100 transition-all">
                <i class="fas fa-plus"></i> Unggah Laporan
            </a>
        </div>
    </div>

    <!-- Header Image -->
    <div class="relative h-96 rounded-[3rem] overflow-hidden shadow-2xl">
        <img src="{{ $campaign->image }}" class="w-full h-full object-cover" alt="{{ $campaign->title }}">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-transparent to-transparent"></div>
        <div class="absolute bottom-12 left-12 right-12">
            <span class="px-4 py-1.5 bg-blue-600 text-white text-[10px] font-black uppercase tracking-widest rounded-full">
                {{ $campaign->kategori ?: 'Sosial' }}
            </span>
            <h1 class="text-3xl sm:text-4xl font-black text-white mt-4 tracking-tighter">{{ $campaign->title }}</h1>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Target</p>
            <p class="text-lg sm:text-xl font-black text-slate-800">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Terkumpul</p>
            <p class="text-lg sm:text-xl font-black text-blue-600">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Dana Disalurkan</p>
            <p class="text-lg sm:text-xl font-black text-emerald-600">Rp {{ number_format($totalPenyaluran, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Status</p>
            <span class="px-3 py-1 bg-green-100 text-green-700 text-[10px] font-black uppercase tracking-widest rounded-full inline-block">
                {{ $campaign->status }}
            </span>
        </div>
    </div>

    <!-- =============================================================== -->
    <!-- LAPORAN AKHIR & REKAPAN PERTANGGUNGJAWABAN KAMPANYE (VALIDATOR) -->
    <!-- =============================================================== -->
    @if($campaign->final_report_status === 'sent')
    <div id="laporan-akhir-section" class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 rounded-[2.5rem] p-6 sm:p-10 shadow-xl shadow-blue-500/10 border-2 border-blue-400 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-blue-200">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-100 text-blue-900 mb-2 border border-blue-300">
                    <i class="fas fa-paper-plane text-xs text-blue-600"></i> Rekapan Akhir dari Admin
                </span>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <span>Laporan Pertanggungjawaban Akhir Kampanye</span>
                    <span class="px-3 py-0.5 rounded-full text-xs font-black bg-blue-600 text-white shadow-sm">Perlu ACC</span>
                </h3>
                <p class="text-slate-600 text-xs sm:text-sm mt-1">
                    Admin telah mengirimkan rekapan akhir seluruh mutasi kas dan bukti transaksi untuk kampanye ini. Mohon periksa rekapan di bawah dan sahkan laporan ini.
                </p>
            </div>
            <span class="text-[11px] font-bold text-blue-800 bg-white/80 px-3.5 py-1.5 rounded-xl border border-blue-200 self-start sm:self-auto">
                <i class="far fa-clock mr-1"></i> Terkirim: {{ $campaign->final_report_sent_at ? $campaign->final_report_sent_at->format('d M Y, H:i') : 'Baru saja' }}
            </span>
        </div>

        @if($campaign->final_report_note)
            <div class="p-4 bg-white rounded-2xl border border-blue-100 text-xs text-slate-700">
                <p class="font-bold text-blue-900 mb-1 flex items-center gap-1.5">
                    <i class="fas fa-sticky-note text-blue-500"></i> Catatan Pertanggungjawaban dari Admin:
                </p>
                <p class="italic leading-relaxed text-slate-600">"{{ $campaign->final_report_note }}"</p>
            </div>
        @endif

        {{-- Mini Grid Kas Rekapan --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-white p-5 rounded-2xl border border-blue-100 shadow-xs">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Donasi Masuk</span>
                <h4 class="text-xl font-black text-emerald-600 mt-0.5">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}</h4>
            </div>
            <div class="border-t sm:border-t-0 sm:border-x border-slate-100 pt-3 sm:pt-0 sm:px-4">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Dana Disalurkan</span>
                <h4 class="text-xl font-black text-rose-600 mt-0.5">Rp {{ number_format($totalPenarikan + $totalPenyaluran, 0, ',', '.') }}</h4>
            </div>
            <div class="border-t sm:border-t-0 border-slate-100 pt-3 sm:pt-0 sm:pl-4">
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sisa Saldo Kas</span>
                <h4 class="text-xl font-black text-blue-600 mt-0.5">Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</h4>
            </div>
        </div>

        {{-- Form ACC Pengesahan Laporan Akhir --}}
        <form action="{{ route('validator.approveFinalReport', $token) }}" method="POST" class="bg-white p-6 rounded-2xl border border-blue-200 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Catatan Audit Validator Lapangan
                </label>
                <textarea name="validator_note" rows="2" 
                          placeholder="Contoh: Seluruh rekapan uang masuk, penarikan dana, kuitansi dan nota belanja telah saya periksa dan sesuai dengan fakta penyaluran di lapangan. Laporan akhir disahkan."
                          class="w-full px-4 py-3 text-xs rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:border-blue-500 font-medium"></textarea>
            </div>

            <label class="flex items-start gap-3 p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200 cursor-pointer select-none">
                <input type="checkbox" required
                       class="mt-0.5 w-4 h-4 rounded text-emerald-600 focus:ring-0 cursor-pointer">
                <div class="text-xs">
                    <strong class="block text-emerald-900 font-bold">Pakta Pengesahan Laporan Akhir:</strong>
                    <span class="text-emerald-700 text-[11px] leading-relaxed">
                        "Saya menyatakan bahwa saya telah meninjau seluruh mutasi kas, bukti nota belanja, dan dokumentasi penyaluran. Dengan ini saya memberikan persetujuan (ACC) resmi untuk menutup kampanye ini."
                    </span>
                </div>
            </label>

            <button type="submit" 
                    class="w-full py-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fas fa-certificate text-base"></i>
                <span>ACC & Sahkan Laporan Akhir Kampanye</span>
            </button>
        </form>
    </div>
    @elseif($campaign->final_report_status === 'verified')
    <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-[2.5rem] p-6 sm:p-8 border border-purple-200 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-purple-600 text-white flex items-center justify-center text-2xl flex-shrink-0 shadow-md shadow-purple-300">
                <i class="fas fa-certificate"></i>
            </div>
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-purple-200/60 text-purple-900 mb-1">
                    ✓ Laporan Akhir Terverifikasi
                </span>
                <h4 class="text-xl font-black text-slate-900">Pertanggungjawaban Kampanye Telah Sah & Selesai</h4>
                <p class="text-xs text-slate-500 mt-0.5">
                    Disahkan oleh <strong>{{ $campaign->validator_name ?: 'Validator Lapangan' }}</strong> pada {{ $campaign->final_report_verified_at ? $campaign->final_report_verified_at->format('d M Y, H:i') : '' }} WIB.
                </p>
                @if($campaign->final_report_validator_note)
                    <p class="text-xs text-purple-900 mt-2 italic bg-white/80 p-2.5 rounded-xl border border-purple-100">
                        "{{ $campaign->final_report_validator_note }}"
                    </p>
                @endif
            </div>
        </div>
        <div class="text-center sm:text-right flex-shrink-0">
            <span class="px-4 py-2 bg-purple-100 text-purple-800 rounded-xl text-xs font-black inline-block">
                Status: Selesai (ACC Penuh)
            </span>
        </div>
    </div>
    @endif

    <!-- =============================================================== -->
    <!-- PERSETUJUAN (ACC) PENARIKAN & PENGGUNAAN DANA (VALIDATOR) -->
    <!-- =============================================================== -->
    @if(isset($pendingWithdrawals) && $pendingWithdrawals->count() > 0)
    <div id="acc-penarikan-section" class="bg-gradient-to-br from-amber-50 via-white to-amber-50 rounded-[2.5rem] p-6 sm:p-10 shadow-xl shadow-amber-500/10 border-2 border-amber-300 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-amber-200">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-900 mb-2 border border-amber-300">
                    <i class="fas fa-hand-holding-usd text-xs text-amber-600"></i> Verifikasi Penggunaan Dana Kampanye
                </span>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <span>ACC Penggunaan Dana & Detail Nota</span>
                    <span class="px-3 py-0.5 rounded-full text-xs font-black bg-amber-500 text-white shadow-sm">{{ $pendingWithdrawals->count() }} Pengajuan</span>
                </h3>
                <p class="text-slate-600 text-xs sm:text-sm mt-1">
                    Admin mengajukan pemakaian dana untuk kampanye ini. Periksa nominal, foto bukti nota, dan rincian belanja. <strong>Centang seluruh 3 syarat verifikasi</strong> untuk meng-ACC. Dana <strong>baru akan resmi tercatat di riwayat keluar</strong> setelah Anda setujui.
                </p>
            </div>
        </div>

        <div class="space-y-6">
            @foreach($pendingWithdrawals as $pending)
                <div class="bg-white rounded-3xl p-6 sm:p-8 border-2 border-amber-200/90 shadow-md space-y-6">
                    
                    {{-- Header Pengajuan: Kategori, Tanggal, Pengaju --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-xl text-xs font-black bg-blue-50 text-blue-700 border border-blue-200">
                                📁 {{ $pending->account_number ?: 'Kategori Pengeluaran' }}
                            </span>
                            @if($pending->invoice_number)
                                <span class="px-2.5 py-1 rounded-xl text-xs font-mono font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                    <i class="fas fa-hashtag text-[10px]"></i> {{ $pending->invoice_number }}
                                </span>
                            @endif
                            <span class="text-xs text-slate-400 font-medium">
                                • Diajukan {{ $pending->created_at->format('d M Y, H:i') }} WIB oleh <strong>{{ $pending->user ? $pending->user->name : 'Admin' }}</strong>
                            </span>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-300 self-start sm:self-auto">
                            <i class="fas fa-clock animate-pulse"></i> Menunggu ACC Validator
                        </span>
                    </div>

                    {{-- Grid Informasi: Dana yang Mau Dipakai & Detail Kebutuhan --}}
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        
                        {{-- Kolom 1: Berapa Dana yang Mau Dipakai --}}
                        <div class="p-5 bg-gradient-to-br from-amber-50 to-orange-50/50 rounded-2xl border border-amber-200 flex flex-col justify-between">
                            <div>
                                <p class="text-[10px] font-bold text-amber-800 uppercase tracking-widest">Dana yang Mau Dipakai</p>
                                <h4 class="text-2xl sm:text-3xl font-black text-amber-900 mt-1">
                                    Rp {{ number_format($pending->amount, 0, ',', '.') }}
                                </h4>
                                <div class="mt-3 pt-3 border-t border-amber-200/60 text-xs text-slate-600 space-y-1">
                                    <div class="flex justify-between">
                                        <span class="text-slate-500">Sisa Saldo Kas:</span>
                                        <span class="font-bold text-blue-700">Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-500">Saldo Setelah ACC:</span>
                                        <span class="font-bold text-slate-800">Rp {{ number_format(max(0, $sisaSaldo - $pending->amount), 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 pt-2">
                                <span class="text-[10px] text-amber-800 font-semibold italic block">
                                    *Dana belum dipotong dari kas sebelum Anda ACC dengan centang di bawah.
                                </span>
                            </div>
                        </div>

                        {{-- Kolom 2: Tujuan & Rincian Belanja Nota --}}
                        <div class="lg:col-span-2 space-y-3">
                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">
                                    <i class="fas fa-bullseye text-blue-500 mr-1"></i> Keperluan / Tujuan Penggunaan
                                </p>
                                <p class="text-xs sm:text-sm font-bold text-slate-800 leading-relaxed">
                                    {{ $pending->account_holder_name ?: 'Tidak ada rincian tujuan tambahan.' }}
                                </p>
                            </div>

                            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">
                                    <i class="fas fa-receipt text-blue-500 mr-1"></i> Detail Nota & Rincian Item Belanja
                                </p>
                                @if($pending->receipt_detail)
                                    <p class="text-xs text-slate-700 font-medium leading-relaxed whitespace-pre-line">
                                        {{ $pending->receipt_detail }}
                                    </p>
                                @else
                                    <p class="text-xs text-slate-400 italic">
                                        Tidak ada rincian item teks. Silakan periksa dokumen bukti foto nota di bawah.
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Seksi Foto Nota / Struk Fisik --}}
                    <div class="p-4 bg-slate-50/80 rounded-2xl border border-slate-200">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 flex items-center justify-between">
                            <span><i class="fas fa-camera text-blue-500 mr-1"></i> Bukti Fisik Nota / Kwitansi Belanja</span>
                            @if($pending->proof_file)
                                <a href="{{ asset('storage/' . $pending->proof_file) }}" target="_blank" class="text-blue-600 hover:underline font-bold text-xs inline-flex items-center gap-1">
                                    <span>Buka Foto Ukuran Penuh</span>
                                    <i class="fas fa-external-link-alt text-[9px]"></i>
                                </a>
                            @endif
                        </p>

                        @if($pending->proof_file)
                            <div class="flex flex-col sm:flex-row items-center gap-4 bg-white p-3.5 rounded-xl border border-slate-200/80">
                                <div class="w-full sm:w-44 h-36 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0 border border-slate-200 cursor-pointer group"
                                     onclick="previewImageModal('{{ asset('storage/' . $pending->proof_file) }}', 'Bukti Nota Pengeluaran Rp {{ number_format($pending->amount, 0, ',', '.') }}')">
                                    <img src="{{ asset('storage/' . $pending->proof_file) }}" 
                                         alt="Bukti Nota Pengeluaran" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                </div>
                                <div class="flex-1 space-y-1.5 text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-800">Lampiran Dokumen Nota Asli</span>
                                        <span class="px-2 py-0.5 rounded text-[9px] font-black bg-blue-100 text-blue-700">Foto Fisik</span>
                                    </div>
                                    <p class="text-slate-500 leading-relaxed">
                                        Periksa keaslian stempel toko, tanggal pembelian, dan total belanja pada struk fisik ini sebelum menyetujui.
                                    </p>
                                    <button type="button" 
                                            onclick="previewImageModal('{{ asset('storage/' . $pending->proof_file) }}', 'Bukti Nota Pengeluaran Rp {{ number_format($pending->amount, 0, ',', '.') }}')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs transition-all">
                                        <i class="fas fa-search-plus"></i>
                                        <span>Perbesar Foto Nota</span>
                                    </button>
                                </div>
                            </div>
                        @else
                            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-800 text-xs flex items-center gap-2">
                                <i class="fas fa-exclamation-triangle text-amber-600"></i>
                                <span>Admin tidak melampirkan foto nota fisik. Pastikan Anda telah mengonfirmasi bukti transaksi sebelum menyetujui.</span>
                            </div>
                        @endif
                    </div>

                    {{-- FORMULIR ACC DENGAN CHECKLIST VERIFIKASI (3 POIN WAJIB DICENTANG) --}}
                    <div class="p-6 bg-slate-50 rounded-2xl border-2 border-emerald-200/90 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-200">
                            <div>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    <i class="fas fa-check-double text-emerald-600"></i> Lembar Verifikasi Validator
                                </span>
                                <h5 class="text-sm font-black text-slate-900 mt-1">Checklist Persetujuan (ACC) Penggunaan Dana & Nota</h5>
                                <p class="text-xs text-slate-500">Centang seluruh 3 poin di bawah ini untuk membuka tombol persetujuan (ACC).</p>
                            </div>

                            <span id="withdrawal-counter-{{ $pending->id }}" class="px-3 py-1.5 rounded-xl text-xs font-black bg-amber-100 text-amber-800 border border-amber-300 self-start sm:self-auto transition-all">
                                0/3 Dicentang
                            </span>
                        </div>

                        <form action="{{ route('validator.withdrawals.approve', [$token, $pending->id]) }}" method="POST" id="form-withdrawal-{{ $pending->id }}" class="space-y-3">
                            @csrf

                            {{-- Poin 1: Konfirmasi Nominal Dana --}}
                            <label class="flex items-start gap-3 p-3.5 bg-white rounded-xl border-2 border-slate-200 hover:border-emerald-300 cursor-pointer select-none transition-all group">
                                <input type="checkbox" name="check_withdrawal_amount" value="1" required 
                                       onchange="updateWithdrawalChecklistProgress({{ $pending->id }})"
                                       class="withdrawal-item-{{ $pending->id }} mt-0.5 w-5 h-5 rounded-md border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                                <div class="flex-1 text-xs">
                                    <strong class="text-slate-800 font-bold block group-hover:text-emerald-700">
                                        1. Verifikasi Jumlah Dana yang Mau Dipakai (Rp {{ number_format($pending->amount, 0, ',', '.') }})
                                    </strong>
                                    <span class="text-slate-500 leading-relaxed block mt-0.5">
                                        Saya menyatakan telah memeriksa nominal dana yang mau dipakai sebesar <strong>Rp {{ number_format($pending->amount, 0, ',', '.') }}</strong> dan dinilai wajar, rasional, serta sesuai kebutuhan program.
                                    </span>
                                </div>
                            </label>

                            {{-- Poin 2: Konfirmasi Detail & Keaslian Nota --}}
                            <label class="flex items-start gap-3 p-3.5 bg-white rounded-xl border-2 border-slate-200 hover:border-emerald-300 cursor-pointer select-none transition-all group">
                                <input type="checkbox" name="check_withdrawal_note" value="1" required 
                                       onchange="updateWithdrawalChecklistProgress({{ $pending->id }})"
                                       class="withdrawal-item-{{ $pending->id }} mt-0.5 w-5 h-5 rounded-md border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                                <div class="flex-1 text-xs">
                                    <strong class="text-slate-800 font-bold block group-hover:text-emerald-700">
                                        2. Verifikasi Detail & Keaslian Nota / Struk Belanja
                                    </strong>
                                    <span class="text-slate-500 leading-relaxed block mt-0.5">
                                        Saya telah memeriksa bukti fisik nota belanja / struk @if($pending->invoice_number) (No. {{ $pending->invoice_number }}) @endif beserta rincian belanjanya, dan memastikan dokumen ini sah, asli, serta dapat dipertanggungjawabkan.
                                    </span>
                                </div>
                            </label>

                            {{-- Poin 3: Pernyataan Persetujuan Resmi (ACC) --}}
                            <label class="flex items-start gap-3 p-3.5 bg-white rounded-xl border-2 border-emerald-200 bg-emerald-50/30 hover:border-emerald-300 cursor-pointer select-none transition-all group">
                                <input type="checkbox" name="check_withdrawal_permission" value="1" required 
                                       onchange="updateWithdrawalChecklistProgress({{ $pending->id }})"
                                       class="withdrawal-item-{{ $pending->id }} mt-0.5 w-5 h-5 rounded-md border-emerald-400 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                                <div class="flex-1 text-xs">
                                    <strong class="text-emerald-900 font-bold block">
                                        3. Persetujuan Resmi (ACC) Pencairan Kas
                                    </strong>
                                    <span class="text-emerald-800 italic leading-relaxed block mt-0.5">
                                        "Saya memberikan persetujuan (ACC) pencairan dana ini agar resmi tercatat di riwayat keluar Buku Kas penyaluran dana kampanye."
                                    </span>
                                </div>
                            </label>

                            {{-- Catatan Validator Opsional --}}
                            <div class="pt-1">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Catatan Validator (Opsional)</label>
                                <input type="text" name="validator_note" placeholder="Misal: Nota telah diverifikasi langsung ke toko penyedia..." 
                                       class="w-full text-xs px-3.5 py-2 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 font-medium">
                            </div>

                            {{-- Tombol Aksi (Terkunci sampai 3 dicentang) --}}
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-3">
                                <button type="submit" id="submit-withdrawal-btn-{{ $pending->id }}" disabled
                                        class="flex-1 py-3.5 sm:py-4 px-6 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 cursor-not-allowed bg-slate-200 text-slate-400 shadow-sm">
                                    <i class="fas fa-lock text-sm" id="submit-withdrawal-icon-{{ $pending->id }}"></i>
                                    <span id="submit-withdrawal-text-{{ $pending->id }}">Centang Semua 3 Poin untuk Mengaktifkan ACC (0/3)</span>
                                </button>

                                <button type="button" onclick="openRejectModal({{ $pending->id }}, '{{ number_format($pending->amount, 0, ',', '.') }}')" 
                                        class="py-3.5 sm:py-4 px-5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs uppercase tracking-wider transition-all inline-flex items-center justify-center gap-1.5 flex-shrink-0">
                                    <i class="fas fa-times-circle text-xs"></i>
                                    <span>Tolak Pengajuan</span>
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- =============================================================== -->
    <!-- HASIL LAPORAN KAMPANYE & DOKUMENTASI PENYALURAN (VALIDATOR) -->
    <!-- =============================================================== -->
    <div id="hasil-laporan-section" class="bg-white rounded-[2.5rem] p-8 sm:p-10 shadow-sm border border-slate-100 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 mb-2">
                    <i class="fas fa-shield-alt text-xs"></i> Laporan Resmi Validator
                </span>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2.5">
                    <span>Hasil Laporan & Dokumentasi Penyaluran</span>
                </h3>
                <p class="text-slate-500 text-xs sm:text-sm mt-1">Daftar realisasi dan hasil kegiatan kampanye yang telah disalurkan kepada penerima manfaat.</p>
            </div>
            
            <a href="{{ route('validator.upload', $token) }}" 
               class="inline-flex items-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl text-xs font-bold shadow-md shadow-blue-500/20 transition-all transform hover:-translate-y-0.5 self-start sm:self-auto">
                <i class="fas fa-plus-circle"></i>
                <span>Unggah Laporan Tambahan</span>
            </a>
        </div>

        {{-- Mini Highlight Dana --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50/80 p-5 rounded-2xl border border-slate-100">
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Dana Disalurkan</p>
                <h4 class="text-xl font-black text-emerald-600 mt-0.5">Rp {{ number_format($totalPenyaluran, 0, ',', '.') }}</h4>
            </div>
            <div class="border-t sm:border-t-0 sm:border-x border-slate-200 pt-3 sm:pt-0 sm:px-5">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Jumlah Laporan Hasil</p>
                <h4 class="text-xl font-black text-slate-800 mt-0.5">{{ $distributions->count() }} Laporan</h4>
            </div>
            <div class="border-t sm:border-t-0 border-slate-200 pt-3 sm:pt-0 sm:pl-5">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Sisa Saldo Kampanye</p>
                <h4 class="text-xl font-black text-blue-600 mt-0.5">Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</h4>
            </div>
        </div>

        {{-- Grid Kartu Hasil Laporan Penyaluran --}}
        @if($distributions->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
            @foreach($distributions as $dist)
            <div class="bg-white rounded-2xl border border-slate-200/80 hover:border-blue-300 hover:shadow-xl hover:shadow-blue-500/5 transition-all overflow-hidden flex flex-col group">
                
                {{-- Foto Dokumentasi Bukti --}}
                <div class="relative h-56 w-full bg-slate-100 overflow-hidden">
                    <img src="{{ $dist->proof_image }}" alt="Dokumentasi Hasil Penyaluran" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 via-transparent to-transparent"></div>
                    
                    {{-- Status Badge --}}
                    <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider shadow-sm
                        {{ $dist->status === 'verified' ? 'bg-emerald-600 text-white' : ($dist->status === 'rejected' ? 'bg-rose-600 text-white' : 'bg-amber-500 text-white') }}">
                        {{ $dist->status === 'verified' ? '✓ Terverifikasi' : ucfirst($dist->status) }}
                    </span>

                    {{-- Nominal di atas foto --}}
                    <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between text-white">
                        <span class="text-base font-black tracking-tight drop-shadow">
                            Rp {{ number_format($dist->amount, 0, ',', '.') }}
                        </span>
                        <span class="text-[10px] font-bold opacity-90 drop-shadow">
                            <i class="far fa-calendar-alt mr-1"></i> {{ $dist->created_at->format('d M Y') }}
                        </span>
                    </div>
                </div>

                {{-- Detail Laporan --}}
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div class="space-y-2.5">
                        {{-- Penerima Manfaat --}}
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xs flex-shrink-0">
                                <i class="fas fa-user-tag text-[10px]"></i>
                            </span>
                            <span class="text-xs font-bold text-slate-900">
                                Penerima: <span class="text-blue-600 font-extrabold">{{ $dist->recipient ?: 'Penerima Manfaat Lapangan' }}</span>
                            </span>
                        </div>

                        {{-- Uraian Hasil Kegiatan --}}
                        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100/80">
                            <p class="text-xs text-slate-700 leading-relaxed font-medium">
                                {{ $dist->description }}
                            </p>
                        </div>

                        {{-- Catatan Verifikasi / Admin --}}
                        @if($dist->admin_note)
                        <div class="flex items-start gap-2 text-[11px] text-slate-500 italic pt-1">
                            <i class="fas fa-comment-alt text-blue-500 mt-0.5 text-xs"></i>
                            <span>Catatan: "{{ $dist->admin_note }}"</span>
                        </div>
                        @endif
                    </div>

                    {{-- Tombol Buka Foto Penuh --}}
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-[10px] font-bold text-slate-400">
                            <i class="far fa-clock mr-1"></i> Dilaporkan {{ $dist->created_at->diffForHumans() }}
                        </span>
                        <a href="{{ $dist->proof_image }}" target="_blank" 
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline">
                            <span>Lihat Foto Penuh</span>
                            <i class="fas fa-external-link-alt text-[10px]"></i>
                        </a>
                    </div>
                </div>

            </div>
            @endforeach
        </div>
        @else
        {{-- Empty State jika belum ada laporan --}}
        <div class="text-center py-12 bg-slate-50/80 rounded-2xl border border-dashed border-slate-200">
            <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-xs text-slate-400">
                <i class="fas fa-clipboard-list text-2xl"></i>
            </div>
            <h4 class="text-sm font-bold text-slate-800">Belum Ada Laporan Hasil Kampanye</h4>
            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Dokumentasi hasil penyaluran dana akan otomatis tercantum di sini setelah admin atau validator mengunggah bukti penyaluran.</p>
            <a href="{{ route('validator.upload', $token) }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                <i class="fas fa-cloud-upload-alt"></i>
                <span>Unggah Laporan Lapangan</span>
            </a>
        </div>
        @endif
    </div>

    <!-- Description -->
    <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 shadow-sm border border-slate-100">
        <h3 class="text-xl font-black text-slate-800 mb-6 tracking-tight flex items-center gap-3">
            <i class="fas fa-align-left text-blue-600"></i>
            Deskripsi Program Kampanye
        </h3>
        <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed italic text-sm">
            {!! nl2br(e($campaign->description)) !!}
        </div>
    </div>

    <!-- Need Details -->
    <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 shadow-sm border border-slate-100">
        <h3 class="text-xl font-black text-slate-800 mb-6 tracking-tight flex items-center gap-3">
            <i class="fas fa-list-check text-blue-600"></i>
            Informasi Penyaluran & Lokasi
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Lokasi Distribusi</p>
                <p class="font-black text-slate-800 text-sm">{{ $campaign->lokasi ?: 'Nasional / Belum ditentukan' }}</p>
            </div>
            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Sasaran Penerima Manfaat</p>
                <p class="font-black text-slate-800 text-sm">{{ $campaign->jenis_penerima ?: 'Umum' }}</p>
            </div>
            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Yayasan / Penanggung Jawab</p>
                <p class="font-black text-slate-800 text-sm">{{ $campaign->yayasan ?: 'DonGiv Foundation' }}</p>
            </div>
            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">WhatsApp Official</p>
                <p class="font-black text-blue-600 text-sm">{{ $campaign->whatsapp ?: '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Financial Transparency Ledger -->
    <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 shadow-sm border border-slate-100">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
            <h3 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-3">
                <i class="fas fa-chart-line text-blue-600"></i>
                Buku Besar Aliran Dana (Ledger)
            </h3>
            
            <!-- Tab Switcher Buttons -->
            <div class="inline-flex bg-slate-100 p-1 rounded-2xl" role="tablist">
                <button onclick="switchTab('pemasukan')" id="tab-pemasukan-btn" class="px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all bg-white text-blue-600 shadow-sm">
                    Pemasukan ({{ $donations->count() + (isset($pendingDonations) ? $pendingDonations->count() : 0) }})
                </button>
                <button onclick="switchTab('pengeluaran')" id="tab-pengeluaran-btn" class="px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all text-slate-500 hover:text-slate-800">
                    Pengeluaran ({{ $withdrawals->count() + $distributions->count() }})
                </button>
            </div>
        </div>

        <!-- Pemasukan Content Tab -->
        <div id="tab-pemasukan-content" class="space-y-6">
            {{-- SEKSI PERSETUJUAN (ACC) DONASI TRANSFER MANUAL MENUNGGU VALIDATOR --}}
            @if(isset($pendingDonations) && $pendingDonations->count() > 0)
            <div id="acc-donasi-section" class="bg-gradient-to-br from-emerald-50 via-white to-emerald-50 rounded-3xl p-6 border-2 border-emerald-300 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-emerald-200">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                            <i class="fas fa-money-check-alt text-emerald-600"></i> Donasi Transfer Manual Menunggu ACC
                        </span>
                        <h4 class="text-lg font-black text-slate-800 mt-1">
                            Konfirmasi Bukti Transfer Masuk
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-black bg-emerald-600 text-white ml-1">{{ $pendingDonations->count() }} Donasi</span>
                        </h4>
                        <p class="text-xs text-slate-500 mt-0.5">Donatur telah mengunggah bukti transfer manual. Periksa bukti dan klik ACC untuk mengesahkan donasi ke saldo kampanye.</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @foreach($pendingDonations as $pDonation)
                        <div class="p-4 bg-white rounded-2xl border-2 border-emerald-200/80 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4 hover:border-emerald-300 transition-all">
                            <div class="space-y-2 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded text-[8px] font-black bg-amber-100 text-amber-800 uppercase tracking-wider">Perlu ACC</span>
                                    <h5 class="text-sm font-bold text-slate-900">{{ $pDonation->donor_name ?: 'Hamba Allah' }}</h5>
                                    <span class="text-[10px] text-slate-400">• {{ $pDonation->created_at->format('d M Y, H:i') }} WIB</span>
                                </div>
                                
                                <div class="flex items-baseline gap-2">
                                    <span class="text-xl font-black text-emerald-600">+ Rp {{ number_format($pDonation->amount, 0, ',', '.') }}</span>
                                    <span class="text-[10px] text-slate-400 font-semibold">• {{ $pDonation->payment_method ?: 'Transfer Manual' }}</span>
                                </div>

                                @if($pDonation->prayer)
                                    <p class="text-xs text-slate-500 italic bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                                        "{{ $pDonation->prayer }}"
                                    </p>
                                @endif

                                @if($pDonation->proof_of_transfer_path)
                                    <div class="pt-1">
                                        <a href="{{ asset('storage/' . $pDonation->proof_of_transfer_path) }}" target="_blank"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-700 hover:bg-blue-100 font-bold text-xs border border-blue-200/60 transition-all">
                                            <i class="fas fa-file-invoice-dollar text-blue-600"></i>
                                            <span>Buka Foto Bukti Transfer Donatur</span>
                                            <i class="fas fa-external-link-alt text-[9px] opacity-70"></i>
                                        </a>
                                    </div>
                                @else
                                    <p class="text-[10px] text-rose-500 font-bold italic"><i class="fas fa-exclamation-triangle mr-1"></i> Donatur belum mengunggah foto struk transfer</p>
                                @endif
                            </div>

                            {{-- Tombol ACC & Tolak Donasi --}}
                            <div class="flex items-center gap-2 flex-shrink-0 pt-3 md:pt-0 border-t md:border-t-0 md:border-l border-slate-100 md:pl-4">
                                <form action="{{ route('validator.donations.approve', [$token, $pDonation->order_id]) }}" method="POST"
                                      onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI (ACC) donasi masuk sebesar Rp {{ number_format($pDonation->amount, 0, ',', '.') }} dari {{ $pDonation->donor_name ?: 'donatur' }}? Saldo kampanye akan langsung bertambah.')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider shadow-md shadow-emerald-500/20 transition-all transform hover:-translate-y-0.5 active:scale-95">
                                        <i class="fas fa-check-circle"></i>
                                        <span>ACC Donasi</span>
                                    </button>
                                </form>

                                <button type="button" onclick="openRejectDonationModal('{{ $pDonation->order_id }}', '{{ number_format($pDonation->amount, 0, ',', '.') }}', '{{ addslashes($pDonation->donor_name ?: 'Hamba Allah') }}')"
                                        class="inline-flex items-center gap-1 px-3 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs uppercase tracking-wider transition-all">
                                    <i class="fas fa-times-circle"></i>
                                    <span>Tolak</span>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="space-y-4">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2 mb-2">
                    <i class="fas fa-hand-holding-heart text-emerald-500"></i>
                    Daftar Donasi Terverifikasi (Telah Masuk)
                </h4>
                <div class="space-y-3 max-h-[400px] overflow-y-auto pr-2">
                @forelse($donations as $donation)
                    <div class="flex justify-between items-start p-4 bg-emerald-50/30 rounded-2xl border border-emerald-100/50 hover:bg-emerald-50/60 transition-colors gap-4">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 flex-shrink-0 mt-0.5">
                                <i class="fas fa-arrow-down text-sm"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">{{ $donation->donor_name ?: 'Hamba Allah' }}</h4>
                                <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">
                                    {{ $donation->verified_at ? $donation->verified_at->format('d M Y H:i') : $donation->created_at->format('d M Y H:i') }} WIB • {{ $donation->payment_method ?: 'Manual Transfer' }}
                                </p>
                                @if($donation->prayer)
                                    <p class="text-xs text-slate-500 italic mt-2 bg-white/70 p-2.5 rounded-xl border border-slate-100/80 shadow-xs leading-relaxed">
                                        "{{ $donation->prayer }}"
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="text-sm font-black text-emerald-600">+ Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm text-slate-300">
                            <i class="fas fa-folder-open text-lg"></i>
                        </div>
                        <p class="text-xs font-bold text-slate-400">Belum ada donasi terverifikasi masuk.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pengeluaran Content Tab (Hidden by Default) -->
        <div id="tab-pengeluaran-content" class="space-y-6 hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Sub-section: Withdrawals -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-university text-rose-500"></i>
                        Penarikan Yayasan / Pengelola
                    </h4>
                    <div class="space-y-3 max-h-[300px] overflow-y-auto pr-1">
                        @if(isset($pendingWithdrawals) && $pendingWithdrawals->count() > 0)
                            <div class="mb-3 space-y-2">
                                <span class="text-[9px] font-black text-amber-700 uppercase tracking-wider block">
                                    ⏳ Menunggu Persetujuan Anda ({{ $pendingWithdrawals->count() }})
                                </span>
                                @foreach($pendingWithdrawals as $pending)
                                    <div class="p-3 bg-amber-50/70 rounded-2xl border border-amber-200/80 flex justify-between items-center gap-3">
                                        <div>
                                            <span class="px-2 py-0.5 rounded text-[8px] font-black bg-amber-200 text-amber-800">Perlu ACC</span>
                                            <h6 class="text-xs font-bold text-slate-800 mt-1">{{ $pending->account_holder_name ?: 'Pengeluaran' }}</h6>
                                            <p class="text-[8px] text-slate-400 font-semibold">{{ $pending->created_at->format('d M Y H:i') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-xs font-black text-amber-600">Rp {{ number_format($pending->amount, 0, ',', '.') }}</span>
                                            <a href="#acc-penarikan-section" class="block text-[8px] font-bold text-blue-600 hover:underline">ACC Sekarang</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @forelse($withdrawals as $withdrawal)
                            <div class="p-4 bg-rose-50/30 rounded-2xl border border-rose-100/50 hover:bg-rose-50/60 transition-colors flex justify-between items-start gap-4">
                                <div>
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <span class="px-2 py-0.5 rounded text-[8px] font-black bg-emerald-100 text-emerald-800">Di-ACC</span>
                                        <h5 class="text-xs font-bold text-slate-800">{{ $withdrawal->account_number ?: 'Penarikan Dana Mandiri' }}</h5>
                                    </div>
                                    <p class="text-[10px] text-slate-600 font-medium">{{ $withdrawal->account_holder_name }}</p>
                                    <p class="text-[9px] font-semibold text-slate-400 mt-1">
                                        {{ $withdrawal->transferred_at ? $withdrawal->transferred_at->format('d M Y') : $withdrawal->created_at->format('d M Y') }} • {{ $withdrawal->bank_name }}
                                    </p>
                                </div>
                                <div class="text-right flex flex-col items-end gap-1.5 flex-shrink-0">
                                    <span class="text-xs font-black text-rose-600">- Rp {{ number_format($withdrawal->amount, 0, ',', '.') }}</span>
                                    @if($withdrawal->proof_file)
                                        <a href="{{ asset('storage/' . $withdrawal->proof_file) }}" target="_blank" class="inline-flex items-center gap-1 text-[8px] font-bold text-blue-600 bg-white border border-blue-100 px-2 py-1 rounded-lg hover:bg-blue-50 transition-colors shadow-sm">
                                            <i class="fas fa-file-pdf"></i> Bukti Transfer
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            @if(!isset($pendingWithdrawals) || $pendingWithdrawals->count() == 0)
                                <div class="text-center py-10 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                                    <p class="text-[10px] font-bold text-slate-400">Belum ada penarikan dana.</p>
                                </div>
                            @endif
                        @endforelse
                    </div>
                </div>

                <!-- Sub-section: Distributions -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                        <i class="fas fa-receipt text-amber-500"></i>
                        Laporan Penyaluran Lapangan
                    </h4>
                    <div class="space-y-3 max-h-[300px] overflow-y-auto pr-1">
                        @forelse($distributions as $dist)
                            <div class="p-4 bg-amber-50/30 rounded-2xl border border-amber-100/50 hover:bg-amber-50/60 transition-colors flex justify-between items-start gap-4">
                                <div>
                                    <h5 class="text-xs font-bold text-slate-800 line-clamp-1">{{ $dist->description }}</h5>
                                    @if($dist->recipient)
                                        <p class="text-[10px] font-black text-blue-600 mt-1 flex items-center gap-1">
                                            <i class="fas fa-user-tag text-[9px]"></i> Penerima: {{ $dist->recipient }}
                                        </p>
                                    @endif
                                    <p class="text-[9px] font-semibold text-slate-400 mt-1">
                                        {{ $dist->created_at->format('d M Y') }} • {{ $dist->status }}
                                    </p>
                                </div>
                                <div class="text-right flex flex-col items-end gap-1.5 flex-shrink-0">
                                    <span class="text-xs font-black text-amber-600">- Rp {{ number_format($dist->amount, 0, ',', '.') }}</span>
                                    <a href="{{ $dist->proof_image }}" target="_blank" class="inline-flex items-center gap-1 text-[8px] font-bold text-blue-600 bg-white border border-blue-100 px-2 py-1 rounded-lg hover:bg-blue-50 transition-colors shadow-sm">
                                        <i class="fas fa-image"></i> Foto Bukti
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                                <p class="text-[10px] font-bold text-slate-400">Belum ada laporan penyaluran.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Security/Role Notice -->
    <div class="flex justify-center pt-4">
        <div class="inline-flex items-center gap-3 px-8 py-4 bg-slate-50 border border-slate-200/80 rounded-2xl text-slate-500 shadow-xs">
            <i class="fas fa-shield-check text-blue-500 text-lg"></i>
            <span class="text-xs font-bold">Portal ini menjamin transparansi penuh antara pihak yayasan, admin, dan validator lapangan.</span>
        </div>
    </div>
</div>

{{-- MODAL TOLAK PENARIKAN DANA --}}
<div id="rejectModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeRejectModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        
        <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-slate-100 p-6 sm:p-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-lg font-black text-slate-800 flex items-center gap-2">
                    <i class="fas fa-times-circle text-rose-600"></i>
                    Tolak Pengajuan Penarikan Dana
                </h3>
                <button type="button" onclick="closeRejectModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="rejectForm" method="POST" class="mt-4 space-y-4">
                @csrf
                <p class="text-xs text-slate-500 leading-relaxed">
                    Anda akan menolak pengajuan penarikan dana sebesar <strong id="rejectAmount" class="text-slate-800 font-bold">Rp 0</strong>. Pengajuan yang ditolak tidak akan dicairkan.
                </p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Alasan Penolakan</label>
                    <textarea name="reason" rows="3" required 
                              class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-rose-500" 
                              placeholder="Misal: Bukti nota belum jelas, anggaran melebihi kebutuhan..."></textarea>
                </div>
                <div class="flex gap-2 justify-end pt-2">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-500/20">
                        Konfirmasi Tolak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TOLAK DONASI MASUK --}}
<div id="rejectDonationModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" onclick="closeRejectDonationModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        
        <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-slate-100 p-6 sm:p-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-lg font-black text-slate-800 flex items-center gap-2">
                    <i class="fas fa-times-circle text-rose-600"></i>
                    Tolak Donasi Masuk
                </h3>
                <button type="button" onclick="closeRejectDonationModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="rejectDonationForm" method="POST" class="mt-4 space-y-4">
                @csrf
                <p class="text-xs text-slate-500 leading-relaxed">
                    Anda akan menolak donasi dari <strong id="rejectDonationDonor" class="text-slate-800 font-bold">Donatur</strong> sebesar <strong id="rejectDonationAmount" class="text-slate-800 font-bold">Rp 0</strong>.
                </p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Alasan Penolakan</label>
                    <textarea name="reason" rows="3" required 
                              class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-rose-500" 
                              placeholder="Misal: Bukti transfer buram/palsu, dana belum masuk rekening yayasan..."></textarea>
                </div>
                <div class="flex gap-2 justify-end pt-2">
                    <button type="button" onclick="closeRejectDonationModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-500/20">
                        Konfirmasi Tolak Donasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function switchTab(tab) {
        const pemBtn = document.getElementById('tab-pemasukan-btn');
        const pengBtn = document.getElementById('tab-pengeluaran-btn');
        const pemCont = document.getElementById('tab-pemasukan-content');
        const pengCont = document.getElementById('tab-pengeluaran-content');
        
        if (tab === 'pemasukan') {
            pemBtn.className = "px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all bg-white text-blue-600 shadow-sm";
            pengBtn.className = "px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all text-slate-500 hover:text-slate-800";
            
            pemCont.classList.remove('hidden');
            pengCont.classList.add('hidden');
        } else {
            pengBtn.className = "px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all bg-white text-blue-600 shadow-sm";
            pemBtn.className = "px-5 py-2.5 rounded-xl font-black text-xs uppercase tracking-wider transition-all text-slate-500 hover:text-slate-800";
            
            pengCont.classList.remove('hidden');
            pemCont.classList.add('hidden');
        }
    }

    function openRejectModal(withdrawalId, amountFormatted) {
        const modal = document.getElementById('rejectModal');
        const form = document.getElementById('rejectForm');
        const amountEl = document.getElementById('rejectAmount');
        
        form.action = "{{ url('validator/' . $token . '/withdrawals') }}/" + withdrawalId + "/reject";
        amountEl.innerText = "Rp " + amountFormatted;
        
        modal.classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }

    function openRejectDonationModal(orderId, amountFormatted, donorName) {
        const modal = document.getElementById('rejectDonationModal');
        const form = document.getElementById('rejectDonationForm');
        const amountEl = document.getElementById('rejectDonationAmount');
        const donorEl = document.getElementById('rejectDonationDonor');
        
        form.action = "{{ url('validator/' . $token . '/donations') }}/" + orderId + "/reject";
        amountEl.innerText = "Rp " + amountFormatted;
        donorEl.innerText = donorName;
        
        modal.classList.remove('hidden');
    }

    function closeRejectDonationModal() {
        document.getElementById('rejectDonationModal').classList.add('hidden');
    }

    function updateWithdrawalChecklistProgress(id) {
        const items = document.querySelectorAll('.withdrawal-item-' + id);
        let checkedCount = 0;
        items.forEach(item => {
            if (item.checked) checkedCount++;
        });

        const counter = document.getElementById('withdrawal-counter-' + id);
        const submitBtn = document.getElementById('submit-withdrawal-btn-' + id);
        const submitIcon = document.getElementById('submit-withdrawal-icon-' + id);
        const submitText = document.getElementById('submit-withdrawal-text-' + id);

        if (counter) {
            counter.innerText = checkedCount + '/3 Dicentang';
            if (checkedCount === 3) {
                counter.className = "px-3 py-1.5 rounded-xl text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-300 shadow-xs";
            } else {
                counter.className = "px-3 py-1.5 rounded-xl text-xs font-black bg-amber-100 text-amber-800 border border-amber-300";
            }
        }

        if (submitBtn) {
            if (checkedCount === 3) {
                submitBtn.disabled = false;
                submitBtn.className = "flex-1 py-3.5 sm:py-4 px-6 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 cursor-pointer bg-emerald-600 hover:bg-emerald-700 text-white shadow-lg shadow-emerald-500/25 transform hover:-translate-y-0.5 active:scale-98";
                submitIcon.className = "fas fa-check-circle text-base";
                submitText.innerText = "Setujui & Terbitkan ke Riwayat Keluar (ACC)";
            } else {
                submitBtn.disabled = true;
                submitBtn.className = "flex-1 py-3.5 sm:py-4 px-6 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider transition-all flex items-center justify-center gap-2 cursor-not-allowed bg-slate-200 text-slate-400 shadow-sm";
                submitIcon.className = "fas fa-lock text-sm";
                submitText.innerText = `Centang Semua 3 Poin untuk Mengaktifkan ACC (${checkedCount}/3)`;
            }
        }
    }

    function previewImageModal(src, title) {
        const modal = document.getElementById('imagePreviewModal');
        const img = document.getElementById('previewModalImg');
        const titleEl = document.getElementById('previewModalTitle');
        const link = document.getElementById('previewModalLink');

        img.src = src;
        titleEl.innerText = title || 'Pratinjau Foto Bukti Nota';
        link.href = src;
        modal.classList.remove('hidden');
    }

    function closePreviewImageModal() {
        document.getElementById('imagePreviewModal').classList.add('hidden');
    }
</script>

{{-- MODAL PREVIEW FOTO NOTA / BUKTI --}}
<div id="imagePreviewModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 text-center">
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-xs transition-opacity" onclick="closePreviewImageModal()"></div>
        <div class="inline-block bg-white rounded-3xl overflow-hidden shadow-2xl transform transition-all my-8 max-w-2xl w-full border border-slate-100 relative z-10 p-6 text-left">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                <h4 id="previewModalTitle" class="text-sm font-black text-slate-800">Pratinjau Foto Bukti Nota</h4>
                <button type="button" onclick="closePreviewImageModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="rounded-2xl overflow-hidden max-h-[70vh] bg-slate-100 flex items-center justify-center">
                <img id="previewModalImg" src="" alt="Bukti Foto Nota" class="max-w-full max-h-[70vh] object-contain">
            </div>
            <div class="mt-4 flex justify-between items-center text-xs">
                <span class="text-slate-400 font-medium">Pastikan detail angka dan stempel pada nota terlihat jelas.</span>
                <a id="previewModalLink" href="#" target="_blank" class="px-4 py-2 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-xl font-bold transition-all">
                    Buka Tab Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
