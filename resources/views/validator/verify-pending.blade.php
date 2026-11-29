@extends('validator.layouts.validator')

@section('title', 'Verifikasi & ACC Kelayakan Kampanye')

@section('content')
<div class="max-w-3xl mx-auto space-y-8 pb-12">
    
    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-[2.5rem] p-8 sm:p-10 text-white shadow-xl shadow-blue-500/20 relative overflow-hidden">
        <div class="relative z-10 space-y-3">
            <span class="px-3.5 py-1 bg-white/20 text-white text-[10px] font-black uppercase tracking-widest rounded-full backdrop-blur-md inline-block">
                Tinjauan Kelayakan Kampanye
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight leading-tight">Verifikasi & ACC Kampanye Baru</h1>
            <p class="text-blue-100 text-xs sm:text-sm leading-relaxed max-w-2xl font-medium">
                Kampanye ini baru didaftarkan dan berstatus <strong>Pending</strong>. Untuk menjamin transparansi, Anda sebagai validator wajib memeriksa seluruh kriteria di bawah ini dan mencentangnya sebelum kampanye resmi disetujui untuk terbit di halaman utama (Home) DonGiv.
            </p>
        </div>
        <i class="fas fa-shield-halved absolute -bottom-10 -right-10 text-[13rem] text-white/5 rotate-12"></i>
    </div>

    <!-- Campaign Details Preview Card -->
    <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 space-y-6">
        <div class="flex flex-col md:flex-row gap-8 items-start">
            <div class="w-full md:w-56 h-56 rounded-[2rem] overflow-hidden flex-shrink-0 shadow-md bg-slate-100">
                <img src="{{ $campaign->image }}" class="w-full h-full object-cover" alt="{{ $campaign->title }}">
            </div>
            <div class="flex-1 space-y-3">
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-blue-100 text-blue-600 text-[10px] font-black uppercase tracking-widest rounded-full">
                        {{ $campaign->kategori ?: 'Sosial' }}
                    </span>
                    <span class="px-3 py-1 bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-widest rounded-full border border-amber-200">
                        ⏳ Menunggu Verifikasi Validator
                    </span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight leading-tight">{{ $campaign->title }}</h2>
                
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100">
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Target Dana</p>
                        <p class="text-lg font-black text-slate-800 mt-0.5">Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100">
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Penanggung Jawab</p>
                        <p class="text-sm font-black text-slate-800 mt-0.5 truncate">{{ $campaign->yayasan ?: 'DonGiv Foundation' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-slate-100">

        <!-- Deskripsi -->
        <div class="space-y-2">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest flex items-center gap-2">
                <i class="fas fa-align-left text-blue-500"></i> Detail Narasi Kampanye
            </h4>
            <div class="text-slate-600 leading-relaxed text-xs sm:text-sm bg-slate-50 p-5 rounded-2xl border border-slate-100 max-h-60 overflow-y-auto">
                {!! nl2br(e($campaign->description)) !!}
            </div>
        </div>

        <!-- Rincian Lokasi & Kontak -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-blue-600 shadow-sm flex-shrink-0">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Lokasi Penyaluran</p>
                    <p class="text-xs sm:text-sm font-black text-slate-800">{{ $campaign->lokasi ?: 'Tidak ditentukan' }}</p>
                </div>
            </div>
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-emerald-600 shadow-sm flex-shrink-0">
                    <i class="fab fa-whatsapp text-lg"></i>
                </div>
                <div>
                    <p class="text-[8px] font-bold text-slate-400 uppercase tracking-widest">Kontak HP / WhatsApp</p>
                    <p class="text-xs sm:text-sm font-black text-slate-800">{{ $campaign->whatsapp ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Lembar Verifikasi Lapangan (Wajib Dicentang) -->
    <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 shadow-lg border-2 border-blue-200 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-blue-50 text-blue-700 mb-1 border border-blue-200">
                    <i class="fas fa-clipboard-check text-blue-600"></i> Syarat Verifikasi Wajib
                </span>
                <h3 class="text-xl sm:text-2xl font-black text-slate-800 tracking-tight">Checklist Validasi Lapangan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Centang seluruh 5 poin di bawah ini untuk membuka tombol persetujuan (ACC).</p>
            </div>
            
            <!-- Live Checklist Counter Badge -->
            <div class="text-right flex-shrink-0">
                <span id="checklist-counter" class="px-4 py-2 rounded-xl text-xs font-black bg-amber-100 text-amber-800 border border-amber-300 inline-block transition-all">
                    0/5 Dicentang
                </span>
            </div>
        </div>

        <form action="{{ route('validator.verify', $token) }}" method="POST" id="verify-form" class="space-y-4">
            @csrf
            
            <!-- Item 1: Identitas -->
            <label class="flex items-start gap-4 p-4 rounded-2xl border-2 border-slate-100 hover:border-blue-300 hover:bg-blue-50/20 transition-all cursor-pointer group select-none">
                <input type="checkbox" name="check_identity" value="1" required onchange="updateChecklistProgress()"
                       class="checklist-item mt-1 w-5 h-5 rounded-lg border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                <div class="flex-1">
                    <span class="text-xs sm:text-sm font-black text-slate-800 block group-hover:text-blue-700">
                        1. Verifikasi Identitas & Penanggung Jawab Program
                    </span>
                    <span class="text-[11px] text-slate-500 leading-relaxed block mt-1">
                        Identitas pengelola <strong>({{ $campaign->yayasan ?: 'Pembuat Kampanye' }})</strong> serta nomor kontak WhatsApp <strong>({{ $campaign->whatsapp ?: '-' }})</strong> telah diperiksa, valid, dan dapat dihubungi secara langsung.
                    </span>
                </div>
            </label>

            <!-- Item 2: Lokasi & Lapangan -->
            <label class="flex items-start gap-4 p-4 rounded-2xl border-2 border-slate-100 hover:border-blue-300 hover:bg-blue-50/20 transition-all cursor-pointer group select-none">
                <input type="checkbox" name="check_location" value="1" required onchange="updateChecklistProgress()"
                       class="checklist-item mt-1 w-5 h-5 rounded-lg border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                <div class="flex-1">
                    <span class="text-xs sm:text-sm font-black text-slate-800 block group-hover:text-blue-700">
                        2. Tinjauan Lokasi & Kondisi Lapangan Riil
                    </span>
                    <span class="text-[11px] text-slate-500 leading-relaxed block mt-1">
                        Lokasi penyaluran di <strong>{{ $campaign->lokasi ?: 'wilayah program' }}</strong> telah ditinjau dan kondisi kebutuhan penerima manfaat sesuai dengan fakta lapangan.
                    </span>
                </div>
            </label>

            <!-- Item 3: Target Dana -->
            <label class="flex items-start gap-4 p-4 rounded-2xl border-2 border-slate-100 hover:border-blue-300 hover:bg-blue-50/20 transition-all cursor-pointer group select-none">
                <input type="checkbox" name="check_target" value="1" required onchange="updateChecklistProgress()"
                       class="checklist-item mt-1 w-5 h-5 rounded-lg border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                <div class="flex-1">
                    <span class="text-xs sm:text-sm font-black text-slate-800 block group-hover:text-blue-700">
                        3. Kewajaran Target Donasi & Anggaran Kegiatan
                    </span>
                    <span class="text-[11px] text-slate-500 leading-relaxed block mt-1">
                        Target penggalangan dana sebesar <strong>Rp {{ number_format($campaign->target_amount, 0, ',', '.') }}</strong> dinilai wajar, rasional, dan peruntukannya jelas untuk kebutuhan program.
                    </span>
                </div>
            </label>

            <!-- Item 4: Keaslian Konten -->
            <label class="flex items-start gap-4 p-4 rounded-2xl border-2 border-slate-100 hover:border-blue-300 hover:bg-blue-50/20 transition-all cursor-pointer group select-none">
                <input type="checkbox" name="check_document" value="1" required onchange="updateChecklistProgress()"
                       class="checklist-item mt-1 w-5 h-5 rounded-lg border-slate-300 text-blue-600 focus:ring-blue-500 cursor-pointer">
                <div class="flex-1">
                    <span class="text-xs sm:text-sm font-black text-slate-800 block group-hover:text-blue-700">
                        4. Keaslian Foto Dokumentasi & Deskripsi Program
                    </span>
                    <span class="text-[11px] text-slate-500 leading-relaxed block mt-1">
                        Foto dan narasi cerita asli, tidak melanggar hak cipta, serta bebas dari unsur penipuan atau pemalsuan data.
                    </span>
                </div>
            </label>

            <!-- Item 5: Pakta Integritas -->
            <label class="flex items-start gap-4 p-4 rounded-2xl border-2 border-amber-200 bg-amber-50/40 hover:bg-amber-50/70 transition-all cursor-pointer group select-none">
                <input type="checkbox" name="check_declaration" value="1" required onchange="updateChecklistProgress()"
                       class="checklist-item mt-1 w-5 h-5 rounded-lg border-amber-400 text-amber-600 focus:ring-amber-500 cursor-pointer">
                <div class="flex-1">
                    <span class="text-xs sm:text-sm font-black text-amber-900 block">
                        5. Pakta Integritas Tanggung Jawab Validator
                    </span>
                    <span class="text-[11px] text-amber-800 italic leading-relaxed block mt-1">
                        "Saya menyatakan bertanggung jawab penuh atas hasil validasi lapangan kampanye ini dan menyetujui kampanye ini untuk resmi dipublikasikan di halaman utama (Home) DonGiv."
                    </span>
                </div>
            </label>

            <!-- Submit Button (Locked until 5 checked) -->
            <div class="pt-4">
                <button type="submit" id="submit-verify-btn" disabled
                        class="w-full py-4 sm:py-5 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider transition-all shadow-sm flex items-center justify-center gap-2.5 cursor-not-allowed bg-slate-200 text-slate-400">
                    <i class="fas fa-lock text-sm" id="submit-icon"></i>
                    <span id="submit-text">Centang Semua 5 Poin untuk Mengaktifkan ACC</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateChecklistProgress() {
        const items = document.querySelectorAll('.checklist-item');
        let checkedCount = 0;
        items.forEach(item => {
            if (item.checked) checkedCount++;
        });

        const counter = document.getElementById('checklist-counter');
        const submitBtn = document.getElementById('submit-verify-btn');
        const submitIcon = document.getElementById('submit-icon');
        const submitText = document.getElementById('submit-text');

        if (counter) {
            counter.innerText = checkedCount + '/5 Dicentang';
            if (checkedCount === 5) {
                counter.className = "px-4 py-2 rounded-xl text-xs font-black bg-emerald-100 text-emerald-800 border border-emerald-300 shadow-xs";
            } else {
                counter.className = "px-4 py-2 rounded-xl text-xs font-black bg-amber-100 text-amber-800 border border-amber-300";
            }
        }

        if (submitBtn) {
            if (checkedCount === 5) {
                submitBtn.disabled = false;
                submitBtn.className = "w-full py-4 sm:py-5 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider transition-all shadow-xl shadow-emerald-500/25 flex items-center justify-center gap-2.5 cursor-pointer bg-emerald-600 hover:bg-emerald-700 text-white transform hover:-translate-y-0.5 active:scale-98";
                submitIcon.className = "fas fa-check-circle text-base";
                submitText.innerText = "Setujui & Terbitkan Kampanye ke Home (ACC)";
            } else {
                submitBtn.disabled = true;
                submitBtn.className = "w-full py-4 sm:py-5 rounded-2xl text-xs sm:text-sm font-black uppercase tracking-wider transition-all shadow-sm flex items-center justify-center gap-2.5 cursor-not-allowed bg-slate-200 text-slate-400";
                submitIcon.className = "fas fa-lock text-sm";
                submitText.innerText = `Centang Semua 5 Poin untuk Mengaktifkan ACC (${checkedCount}/5)`;
            }
        }
    }
</script>
@endsection

