@extends('admin.layouts.master')

@section('title', 'Dashboard')

@section('content')
{{-- Header Section --}}
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Dashboard Overview</h2>
        <p class="text-slate-500 text-sm mt-1">Pantau performa donasi dan relawan secara real-time.</p>
    </div>

    {{-- Date Filter --}}
    <div class="flex bg-white rounded-xl p-1.5 shadow-sm border border-slate-200/80">
        <button class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-50 rounded-lg transition-colors">Minggu Ini</button>
        <button class="px-4 py-2 text-xs font-bold text-blue-700 bg-blue-50 rounded-lg shadow-sm transition-colors">Bulan Ini</button>
        <button class="px-4 py-2 text-xs font-semibold text-slate-500 hover:bg-slate-50 rounded-lg transition-colors">Tahun Ini</button>
    </div>
</div>

{{-- STATS CARDS --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    {{-- Card 1: Total Donasi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-start mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/25">
                    <i class="fas fa-wallet text-lg"></i>
                </div>
                <span class="flex items-center text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100">
                    <i class="fas fa-arrow-up mr-1 text-[10px]"></i> +12.5%
                </span>
            </div>
            <p class="text-slate-400 text-[11px] font-bold uppercase tracking-widest mb-1">Total Donasi</p>
            <p class="text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($totalAmount, 0, ',', '.') }}</p>
        </div>
        <div class="px-6 pb-4">
            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-2 rounded-full transition-all" style="width: {{ $monthlyAmount > 0 ? min(100, ($monthlyAmount / max(1, $monthlyAmount)) * 100) : 0 }}%"></div>
            </div>
            <p class="text-[11px] text-slate-400 mt-2 font-semibold">Rp {{ number_format($monthlyAmount, 0, ',', '.') }} <span class="text-slate-300">bulan ini</span></p>
        </div>
    </div>

    {{-- Card 2: Kampanye Aktif --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-start mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/25">
                    <i class="fas fa-bullhorn text-lg"></i>
                </div>
            </div>
            <p class="text-slate-400 text-[11px] font-bold uppercase tracking-widest mb-1">Kampanye Aktif</p>
            <p class="text-2xl font-extrabold text-slate-800 tracking-tight">{{ $activeCampaigns }} <span class="text-base font-semibold text-slate-300">/ {{ $totalCampaigns }}</span></p>
        </div>
        <div class="px-6 pb-4">
            <div class="flex items-center gap-2 text-xs text-slate-500 font-semibold bg-slate-50 px-3 py-2 rounded-xl">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse shadow-sm shadow-emerald-300"></span>
                {{ $activeVolunteerCampaigns }} Kampanye Relawan Aktif
            </div>
        </div>
    </div>

    {{-- Card 3: Total Transaksi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-start mb-5">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-500 to-purple-600 flex items-center justify-center text-white shadow-lg shadow-violet-500/25">
                    <i class="fas fa-chart-line text-lg"></i>
                </div>
                <span class="flex items-center text-xs font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100">
                    <i class="fas fa-arrow-up mr-1 text-[10px]"></i> +{{ $totalDonations > 0 ? number_format(($totalDonations / max(1, $totalDonations)) * 100, 1) : '0' }}%
                </span>
            </div>
            <p class="text-slate-400 text-[11px] font-bold uppercase tracking-widest mb-1">Total Transaksi</p>
            <p class="text-2xl font-extrabold text-slate-800 tracking-tight">{{ $totalDonations }} <span class="text-base font-semibold text-slate-300">donasi</span></p>
        </div>
        <div class="px-6 pb-4">
            <div class="flex items-center gap-2 text-xs text-slate-500 font-semibold bg-slate-50 px-3 py-2 rounded-xl">
                <i class="fas fa-users text-indigo-400"></i>
                {{ $totalUsers }} Pengguna Terdaftar
            </div>
        </div>
    </div>

    {{-- Card 4: Menunggu Verifikasi (Actionable - Gradient) --}}
    <div class="relative rounded-2xl overflow-hidden shadow-lg shadow-orange-200/50 hover:shadow-orange-300/60 hover:-translate-y-0.5 transition-all duration-300 group cursor-pointer">
        <div class="absolute inset-0 bg-gradient-to-br from-orange-500 via-red-500 to-rose-600"></div>
        <div class="absolute -right-6 -top-6 w-28 h-28 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
        <div class="absolute -left-4 -bottom-4 w-20 h-20 bg-white/5 rounded-full"></div>

        <div class="relative z-10 p-6">
            <div class="flex justify-between items-start mb-5">
                <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white shadow-lg">
                    <i class="fas fa-clock text-lg"></i>
                </div>
                @if($pendingTransactions > 0)
                <span class="flex items-center text-xs font-bold text-white bg-white/20 px-2.5 py-1 rounded-full animate-pulse">
                    <i class="fas fa-exclamation-circle mr-1"></i> Urgent
                </span>
                @endif
            </div>
            <p class="text-orange-100 text-[11px] font-bold uppercase tracking-widest mb-1">Perlu Tindakan</p>
            <p class="text-2xl font-extrabold text-white tracking-tight">{{ $pendingTransactions }} <span class="text-base font-semibold text-orange-100">Transaksi</span></p>

            <a href="{{ route('admin.donations.index') }}" class="inline-flex items-center gap-2 mt-5 text-xs font-bold bg-white/20 backdrop-blur-sm px-4 py-2.5 rounded-xl hover:bg-white/30 transition-all text-white border border-white/10">
                Verifikasi Sekarang <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>
</div>

{{-- CHART & ACTIVITY SECTION --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    {{-- Main Chart (Donasi) --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="flex justify-between items-center p-6 pb-0">
            <div>
                <h3 class="font-extrabold text-slate-800">Tren Donasi</h3>
                <p class="text-xs text-slate-400 mt-0.5">12 bulan terakhir</p>
            </div>
            <div class="flex items-center gap-2">
                <span class="flex items-center gap-1.5 text-xs text-slate-500 font-semibold">
                    <span class="w-3 h-3 rounded-full bg-gradient-to-r from-blue-400 to-blue-600"></span>
                    Total Donasi
                </span>
            </div>
        </div>
        <div class="h-80 w-full relative p-6 pt-4">
            <canvas id="donationsChart"></canvas>
        </div>
    </div>

    {{-- Side: Quick Activity --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
        <div class="p-6 pb-4 border-b border-slate-100">
            <h3 class="font-extrabold text-slate-800">Aktivitas Terbaru</h3>
            <p class="text-xs text-slate-400 mt-0.5">Donasi & pendaftaran relawan</p>
        </div>

        <div class="flex-1 overflow-y-auto p-6 pt-4">
            <div class="space-y-5 relative">
                {{-- Garis Vertikal --}}
                <div class="absolute left-[15px] top-3 bottom-3 w-0.5 bg-gradient-to-b from-slate-200 to-transparent"></div>

                @forelse($recentDonations as $donation)
                <div class="flex gap-4 relative group">
                    @if($donation->status === 'VERIFIED')
                        <div class="w-8 h-8 rounded-full bg-emerald-100 border-2 border-white shadow-sm flex items-center justify-center shrink-0 z-10 group-hover:scale-110 transition-transform" title="Diverifikasi">
                            <i class="fas fa-check text-emerald-600 text-xs"></i>
                        </div>
                    @elseif($donation->status === 'PENDING_VERIFICATION')
                        <div class="w-8 h-8 rounded-full bg-amber-100 border-2 border-white shadow-sm flex items-center justify-center shrink-0 z-10 group-hover:scale-110 transition-transform" title="Menunggu Verifikasi">
                            <i class="fas fa-clock text-amber-600 text-xs"></i>
                        </div>
                    @elseif($donation->status === 'AWAITING_TRANSFER')
                        <div class="w-8 h-8 rounded-full bg-blue-100 border-2 border-white shadow-sm flex items-center justify-center shrink-0 z-10 group-hover:scale-110 transition-transform" title="Menunggu Transfer">
                            <i class="fas fa-hourglass-half text-blue-600 text-xs"></i>
                        </div>
                    @else
                        <div class="w-8 h-8 rounded-full bg-red-100 border-2 border-white shadow-sm flex items-center justify-center shrink-0 z-10 group-hover:scale-110 transition-transform" title="Ditolak / Batal">
                            <i class="fas fa-times text-red-600 text-xs"></i>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="text-sm font-bold text-slate-700 truncate">{{ $donation->order_id }}</p>
                            @if($donation->status === 'VERIFIED')
                                <span class="text-emerald-700 font-bold text-[10px] bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-100">Paid</span>
                            @elseif($donation->status === 'PENDING_VERIFICATION')
                                <span class="text-amber-700 font-bold text-[10px] bg-amber-50 px-2 py-0.5 rounded-md border border-amber-100">Waiting</span>
                            @elseif($donation->status === 'AWAITING_TRANSFER')
                                <span class="text-blue-700 font-bold text-[10px] bg-blue-50 px-2 py-0.5 rounded-md border border-blue-100">Pending</span>
                            @else
                                <span class="text-red-700 font-bold text-[10px] bg-red-50 px-2 py-0.5 rounded-md border border-red-100">Rejected</span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-400 mt-1 font-medium">Rp {{ number_format($donation->amount, 0, ',', '.') }} • {{ $donation->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <div class="flex gap-4 relative">
                    <div class="w-8 h-8 rounded-full bg-slate-100 border-2 border-white shadow-sm flex items-center justify-center shrink-0 z-10">
                        <i class="fas fa-info text-slate-400 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-500">Belum ada aktivitas</p>
                        <p class="text-xs text-slate-400 mt-0.5">Tidak ada donasi baru</p>
                    </div>
                </div>
                @endforelse

                @forelse($recentVolunteers as $volunteer)
                <div class="flex gap-4 relative group">
                    <div class="w-8 h-8 rounded-full bg-blue-100 border-2 border-white shadow-sm flex items-center justify-center shrink-0 z-10 group-hover:scale-110 transition-transform">
                        <i class="fas fa-user-plus text-blue-600 text-xs"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-bold text-slate-700 truncate">{{ $volunteer->user->name ?? 'Relawan' }} mendaftar</p>
                        <p class="text-xs text-slate-400 mt-1 font-medium">Sebagai Relawan • {{ $volunteer->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <div class="flex gap-4 relative">
                    <div class="w-8 h-8 rounded-full bg-slate-100 border-2 border-white shadow-sm flex items-center justify-center shrink-0 z-10">
                        <i class="fas fa-info text-slate-400 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-500">Belum ada pendaftaran relawan</p>
                        <p class="text-xs text-slate-400 mt-0.5">Tidak ada relawan baru</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

        {{-- Quick Action Button --}}
        <div class="p-4 pt-0">
            <a href="{{ route('admin.notifications.index') }}" class="block w-full text-center py-3 text-xs font-bold text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all border border-slate-200 hover:border-blue-200">
                <i class="fas fa-history mr-1.5"></i> Lihat Semua Aktivitas
            </a>
        </div>
    </div>
</div>

{{-- CHART SCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('donationsChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.15)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

        const monthlyData = @json($monthlyDonationData);
        const labels = monthlyData.map(item => item.month);
        const amounts = monthlyData.map(item => item.amount / 1000000);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Donasi (Juta Rp)',
                    data: amounts,
                    borderColor: '#3b82f6',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2.5,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: '#3b82f6',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 14,
                        titleFont: { size: 13, weight: '600' },
                        bodyFont: { size: 12 },
                        cornerRadius: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toFixed(1) + ' Juta';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [4, 4], color: '#f1f5f9' },
                        ticks: {
                            font: { size: 11, weight: '500' },
                            color: '#94a3b8',
                            callback: function(value) { return 'Rp ' + value + 'J'; }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: '500' }, color: '#94a3b8' }
                    }
                }
            }
        });
    });
</script>
@endsection
