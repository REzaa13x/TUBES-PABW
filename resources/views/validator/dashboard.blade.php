@extends('validator.layouts.validator')

@section('title', 'Dashboard Validator')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Stats -->
    <div class="lg:col-span-2 space-y-8">
        <!-- Verification Panel (Mode 1: Pending) -->
        @if(strtolower($campaign->status) === 'pending')
        <div class="bg-blue-600 rounded-[2.5rem] p-8 sm:p-10 text-white shadow-xl shadow-blue-500/20 mb-8 relative overflow-hidden">
            <div class="relative z-10">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center text-2xl">
                            <i class="fas fa-shield-check"></i>
                        </div>
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-white/20 text-white mb-1 border border-white/30">
                                <i class="fas fa-clipboard-check"></i> Syarat Verifikasi Wajib
                            </span>
                            <h3 class="text-2xl font-black tracking-tight">Verifikasi Kelayakan Kampanye</h3>
                        </div>
                    </div>
                    <span id="dashboard-checklist-counter" class="px-4 py-2 rounded-xl text-xs font-black bg-white/20 text-white border border-white/30 self-start sm:self-auto">
                        0/5 Dicentang
                    </span>
                </div>
                <p class="text-blue-100 mb-6 leading-relaxed font-medium">Kampanye ini baru saja dibuat dan memerlukan persetujuan Anda sebelum bisa tampil di halaman publik dan menerima donasi. Centang seluruh 5 poin checklist di bawah ini untuk mengaktifkan tombol ACC.</p>
                
                <form action="{{ route('validator.verify', $token) }}" method="POST" class="space-y-3">
                    @csrf
                    
                    <label class="flex items-start gap-3 p-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 cursor-pointer select-none transition-all">
                        <input type="checkbox" name="check_identity" value="1" required onchange="updateDashboardChecklistProgress()"
                               class="dash-checklist-item mt-1 w-5 h-5 rounded-md border-white/30 bg-white/20 text-blue-600 focus:ring-0 cursor-pointer">
                        <div class="text-xs">
                            <strong class="block text-white font-bold">1. Verifikasi Identitas & Penanggung Jawab</strong>
                            <span class="text-blue-100">Identitas pengelola ({{ $campaign->yayasan ?: 'Pembuat Kampanye' }}) & kontak HP/WhatsApp ({{ $campaign->whatsapp ?: '-' }}) valid dan dapat dihubungi.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 cursor-pointer select-none transition-all">
                        <input type="checkbox" name="check_location" value="1" required onchange="updateDashboardChecklistProgress()"
                               class="dash-checklist-item mt-1 w-5 h-5 rounded-md border-white/30 bg-white/20 text-blue-600 focus:ring-0 cursor-pointer">
                        <div class="text-xs">
                            <strong class="block text-white font-bold">2. Tinjauan Lokasi & Lapangan Riil</strong>
                            <span class="text-blue-100">Lokasi penyaluran di {{ $campaign->lokasi ?: 'wilayah program' }} telah ditinjau dan kondisi kebutuhan penerima sesuai fakta.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 cursor-pointer select-none transition-all">
                        <input type="checkbox" name="check_target" value="1" required onchange="updateDashboardChecklistProgress()"
                               class="dash-checklist-item mt-1 w-5 h-5 rounded-md border-white/30 bg-white/20 text-blue-600 focus:ring-0 cursor-pointer">
                        <div class="text-xs">
                            <strong class="block text-white font-bold">3. Kewajaran Target Donasi & Anggaran</strong>
                            <span class="text-blue-100">Target donasi Rp {{ number_format($campaign->target_amount, 0, ',', '.') }} dinilai wajar dan peruntukannya jelas.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 cursor-pointer select-none transition-all">
                        <input type="checkbox" name="check_document" value="1" required onchange="updateDashboardChecklistProgress()"
                               class="dash-checklist-item mt-1 w-5 h-5 rounded-md border-white/30 bg-white/20 text-blue-600 focus:ring-0 cursor-pointer">
                        <div class="text-xs">
                            <strong class="block text-white font-bold">4. Keaslian Foto & Narasi Cerita</strong>
                            <span class="text-blue-100">Foto dan deskripsi program asli, tidak melanggar hak cipta, serta bebas dari rekayasa/penipuan.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 cursor-pointer select-none transition-all">
                        <input type="checkbox" name="check_declaration" value="1" required onchange="updateDashboardChecklistProgress()"
                               class="dash-checklist-item mt-1 w-5 h-5 rounded-md border-white/30 bg-white/20 text-blue-600 focus:ring-0 cursor-pointer">
                        <div class="text-xs">
                            <strong class="block text-white font-bold">5. Pakta Integritas Validator</strong>
                            <span class="text-blue-100 italic">"Saya bertanggung jawab penuh atas hasil validasi ini dan menyetujui kampanye ini resmi terbit di Home DonGiv."</span>
                        </div>
                    </label>

                    <div class="pt-4">
                        <button type="submit" id="dash-submit-verify-btn" disabled
                                class="w-full py-4 bg-white/40 text-blue-900 cursor-not-allowed font-black uppercase tracking-widest rounded-2xl shadow-xl transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-lock" id="dash-submit-icon"></i>
                            <span id="dash-submit-text">Centang Semua 5 Poin untuk Mengaktifkan ACC</span>
                        </button>
                    </div>
                </form>
            </div>
            <!-- Decorative Icon -->
            <i class="fas fa-shield-halved absolute -bottom-10 -right-10 text-[12rem] text-white/5 rotate-12"></i>
        </div>

        <script>
            function updateDashboardChecklistProgress() {
                const items = document.querySelectorAll('.dash-checklist-item');
                let checkedCount = 0;
                items.forEach(item => {
                    if (item.checked) checkedCount++;
                });

                const counter = document.getElementById('dashboard-checklist-counter');
                const submitBtn = document.getElementById('dash-submit-verify-btn');
                const submitIcon = document.getElementById('dash-submit-icon');
                const submitText = document.getElementById('dash-submit-text');

                if (counter) {
                    counter.innerText = checkedCount + '/5 Dicentang';
                    if (checkedCount === 5) {
                        counter.className = "px-4 py-2 rounded-xl text-xs font-black bg-emerald-500 text-white border border-emerald-400";
                    } else {
                        counter.className = "px-4 py-2 rounded-xl text-xs font-black bg-white/20 text-white border border-white/30";
                    }
                }

                if (submitBtn) {
                    if (checkedCount === 5) {
                        submitBtn.disabled = false;
                        submitBtn.className = "w-full py-5 bg-white text-blue-600 hover:bg-blue-50 font-black uppercase tracking-widest rounded-2xl shadow-xl transition-all transform hover:-translate-y-1 cursor-pointer flex items-center justify-center gap-2";
                        submitIcon.className = "fas fa-check-circle";
                        submitText.innerText = "Setujui & Terbitkan Kampanye ke Home (ACC)";
                    } else {
                        submitBtn.disabled = true;
                        submitBtn.className = "w-full py-4 bg-white/40 text-blue-900 cursor-not-allowed font-black uppercase tracking-widest rounded-2xl shadow-xl transition-all flex items-center justify-center gap-2";
                        submitIcon.className = "fas fa-lock";
                        submitText.innerText = `Centang Semua 5 Poin untuk Mengaktifkan ACC (${checkedCount}/5)`;
                    }
                }
            }
        </script>
        @endif

        <!-- Campaign Card -->
        <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
            <div class="flex flex-col md:flex-row gap-8 items-start">
                <div class="w-full md:w-48 h-48 rounded-[2rem] overflow-hidden flex-shrink-0">
                    <img src="{{ $campaign->image }}" class="w-full h-full object-cover" alt="{{ $campaign->title }}">
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="px-3 py-1 bg-blue-100 text-blue-600 text-[10px] font-black uppercase tracking-widest rounded-full">
                            {{ $campaign->kategori ?: 'Sosial' }}
                        </span>
                        <span class="px-3 py-1 text-[10px] font-black uppercase tracking-widest rounded-full 
                            @if(strtolower($campaign->status) == 'verified') bg-green-100 text-green-600 @else bg-yellow-100 text-yellow-600 @endif">
                            {{ $campaign->status }}
                        </span>
                    </div>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tighter mb-4">{{ $campaign->title }}</h1>
                    <p class="text-slate-500 text-sm line-clamp-2 mb-6">{{ Str::limit($campaign->description, 150) }}</p>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Terkumpul</p>
                            <p class="text-xl font-black text-blue-600">Rp {{ number_format($campaign->current_amount, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Disalurkan</p>
                            <p class="text-xl font-black text-green-600">Rp {{ number_format($totalPenyaluran, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Semua Kampanye yang Dikelola -->
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Daftar Kampanye yang Anda Kelola</h3>
                <span class="px-3 py-1 bg-blue-100 text-blue-600 text-[10px] font-black uppercase rounded-full">
                    {{ count($activeTasks) + 1 }} Kampanye Aktif
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Kartu Kampanye Saat Ini --}}
                <div class="bg-blue-600 rounded-[2rem] p-8 text-white shadow-lg shadow-blue-500/20 border-2 border-blue-400 relative overflow-hidden group">
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-2 py-0.5 bg-white/20 text-white text-[8px] font-black uppercase rounded-full backdrop-blur-sm">Sedang Dibuka</span>
                        </div>
                        <h4 class="text-xl font-black leading-tight mb-4">{{ $campaign->title }}</h4>
                        <div class="flex items-center gap-4 mt-auto pt-4 border-t border-white/10">
                            <a href="{{ route('validator.campaign', $token) }}" class="flex-1 text-center py-3 bg-white text-blue-600 hover:bg-blue-50 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg">
                                <i class="fas fa-eye mr-1"></i> Lihat Detail & Dana
                            </a>
                        </div>
                    </div>
                    <i class="fas fa-hand-holding-heart absolute -bottom-4 -right-4 text-7xl text-white/10 rotate-12 group-hover:scale-110 transition-transform"></i>
                </div>

                {{-- Kartu Kampanye Lainnya --}}
                @foreach($activeTasks as $task)
                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100 hover:shadow-xl hover:shadow-blue-500/5 hover:border-blue-100 transition-all group relative overflow-hidden flex flex-col h-full">
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-2 py-0.5 bg-slate-100 text-slate-500 text-[8px] font-black uppercase rounded-full group-hover:bg-blue-50 group-hover:text-blue-600 transition-colors">Tugas Lainnya</span>
                        </div>
                        <h4 class="text-lg font-black text-slate-800 leading-tight mb-4 group-hover:text-blue-600 transition-colors">{{ $task->title }}</h4>
                        <div class="flex items-center gap-4 mt-auto pt-4 border-t border-slate-50">
                            <a href="{{ route('validator.campaign', $task->distribution_token) }}" class="flex-1 text-center py-3 bg-blue-50 hover:bg-blue-100 rounded-xl text-[10px] font-black uppercase tracking-widest text-blue-600 transition-all">
                                <i class="fas fa-eye mr-1"></i> Lihat Detail & Dana
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        @if(count($completedTasks) > 0)
        <!-- Riwayat Kampanye yang Diverifikasi -->
        <div class="space-y-6 mt-8">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Riwayat Kampanye yang Anda Verifikasi</h3>
                <span class="px-3 py-1 bg-emerald-100 text-emerald-600 text-[10px] font-black uppercase rounded-full">
                    {{ count($completedTasks) }} Kampanye Terverifikasi
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($completedTasks as $task)
                <div class="bg-white rounded-[2rem] p-8 shadow-sm border border-emerald-100 hover:shadow-xl hover:shadow-emerald-500/5 transition-all group relative overflow-hidden flex flex-col h-full">
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-600 text-[8px] font-black uppercase rounded-full">Telah Diverifikasi</span>
                        </div>
                        <h4 class="text-lg font-black text-slate-800 leading-tight mb-4 group-hover:text-emerald-600 transition-colors">{{ $task->title }}</h4>
                        <p class="text-[11px] text-slate-400 font-bold mb-4">
                            Target Tercapai: Rp {{ number_format($task->current_amount, 0, ',', '.') }} / Rp {{ number_format($task->target_amount, 0, ',', '.') }}
                        </p>
                        <div class="flex items-center gap-4 mt-auto pt-4 border-t border-slate-50">
                            <a href="{{ route('validator.dashboard', $task->distribution_token) }}" class="flex-1 text-center py-3 bg-emerald-50 hover:bg-emerald-100 rounded-xl text-[10px] font-black uppercase tracking-widest text-emerald-600 transition-all">
                                <i class="fas fa-eye mr-1"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Activity -->
        <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-xl font-black text-slate-800 tracking-tight">Riwayat Terbaru</h3>
                <a href="{{ route('validator.history', $token) }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua</a>
            </div>

            <div class="space-y-6">
                @forelse($reports as $report)
                    <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center text-blue-600 shadow-sm">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-black text-slate-800">{{ Str::limit($report->description, 50) }}</h4>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $report->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-slate-800">Rp {{ number_format($report->amount, 0, ',', '.') }}</p>
                            <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded-full {{ $report->status == 'verified' ? 'bg-green-100 text-green-600' : ($report->status == 'rejected' ? 'bg-red-100 text-red-600' : 'bg-yellow-100 text-yellow-600') }}">
                                {{ $report->status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-folder-open text-2xl text-slate-300"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-400">Belum ada laporan penyaluran.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar Stats -->
    <div class="space-y-8">
        <!-- Role Info -->
        <div class="bg-blue-600 rounded-[2.5rem] p-8 text-white shadow-xl shadow-blue-500/20">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center text-2xl">
                    <i class="fas fa-shield-check"></i>
                </div>
                <h3 class="text-lg font-black tracking-tight">Peran Validator</h3>
            </div>
            <p class="text-blue-100 text-sm font-medium leading-relaxed mb-6">Anda bertugas sebagai <strong>pengawas transparansi</strong> dana kampanye ini. Pantau aliran dana masuk (donasi) dan keluar (penyaluran) secara real-time.</p>
            <div class="space-y-3">
                <a href="{{ route('validator.campaign', $token) }}" class="flex items-center gap-4 p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all border border-white/10 group">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <p class="text-sm font-black">Lihat Aliran Dana</p>
                        <p class="text-[10px] text-white/60">Pemasukan &amp; Pengeluaran</p>
                    </div>
                </a>
                <a href="{{ route('validator.history', $token) }}" class="flex items-center gap-4 p-4 bg-white/10 hover:bg-white/20 rounded-2xl transition-all border border-white/10 group">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                        <i class="fas fa-history"></i>
                    </div>
                    <div>
                        <p class="text-sm font-black">Riwayat Verifikasi</p>
                        <p class="text-[10px] text-white/60">Kampanye yang pernah diawasi</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Info Card -->
        <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
            <h3 class="text-lg font-black text-slate-800 mb-6 tracking-tight">Detail Penyaluran</h3>
            <div class="space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Lokasi</p>
                        <p class="text-sm font-black text-slate-800">{{ $campaign->lokasi ?: 'Tidak ditentukan' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Target Penerima</p>
                        <p class="text-sm font-black text-slate-800">{{ $campaign->jenis_penerima ?: 'Umum' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Kontak</p>
                        <p class="text-sm font-black text-slate-800">{{ $campaign->whatsapp ?: '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
