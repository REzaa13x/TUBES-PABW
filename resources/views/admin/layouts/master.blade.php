<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | @yield('title', 'DonGiv')</title>

    {{-- Tailwind & FontAwesome --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @stack('styles')

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        sidebar: {
                            start: '#3b82f6',
                            end: '#2563eb',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #f8fafc;
        }

        /* Modern Sidebar Gradient */
        .bright-sidebar {
            background: linear-gradient(180deg, #2563eb 0%, #1e40af 100%);
            box-shadow: 4px 0 25px rgba(37, 99, 235, 0.15);
        }

        /* Group Label Styling */
        .nav-label {
            font-size: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: rgba(255, 255, 255, 0.45);
            font-weight: 700;
            margin-top: 1.75rem;
            margin-bottom: 0.5rem;
            padding-left: 1.5rem;
        }

        .nav-label:first-child {
            margin-top: 0.5rem;
        }

        /* Menu Item Base Style */
        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            margin-bottom: 2px;
            margin-left: 0.75rem;
            margin-right: 0.75rem;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 0.82rem;
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.2s ease-in-out;
            position: relative;
        }

        /* Hover Effect */
        .nav-item:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            transform: translateX(3px);
        }

        /* ACTIVE STATE: White Pill */
        .nav-item.active {
            background-color: #ffffff;
            color: #1e40af;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08), 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .nav-item.active i {
            color: #2563eb;
        }

        /* Custom Scrollbar for Sidebar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 3px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Main content area background */
        body.admin-bg {
            background-color: #f8fafc;
            background-image:
                radial-gradient(ellipse 60% 40% at 10% 5%, rgba(99, 102, 241, 0.06) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 90% 8%, rgba(217, 70, 239, 0.04) 0%, transparent 55%);
            background-attachment: fixed;
        }

        /* Content cards default border styling */
        .admin-content .bg-white {
            border-color: rgba(226, 232, 240, 0.8);
        }
    </style>
</head>

<body class="admin-bg flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside class="bright-sidebar w-[280px] h-screen fixed left-0 top-0 flex flex-col z-50 text-white">

        {{-- Logo --}}
        <div class="h-20 flex items-center px-7 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/15 rounded-xl flex items-center justify-center backdrop-blur-sm">
                    <i class="fas fa-heart text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight leading-none">DonGiv<span class="text-blue-200">.</span></h1>
                    <p class="text-[10px] text-blue-200/70 font-semibold tracking-wide mt-0.5">Admin Panel</p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <div class="flex-1 overflow-y-auto py-4 custom-scrollbar">

            <div class="nav-label">Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large w-5 text-center text-sm mr-3"></i>
                <span>Dashboard</span>
            </a>

            <div class="nav-label">Manajemen Donasi</div>
            <a href="{{ route('admin.donations.index') }}" class="nav-item {{ request()->routeIs('admin.donations.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar w-5 text-center text-sm mr-3"></i>
                <span>Verifikasi Donasi</span>
                @php $pendingCount = 0; try { $pendingCount = \App\Models\DonationTransaction::where('status', 'PENDING_VERIFICATION')->count(); } catch (\Exception $e) {} @endphp
                @if($pendingCount > 0)
                    <span class="ml-auto bg-orange-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full min-w-[20px] text-center shadow-sm">{{ $pendingCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.withdrawals.index') }}" class="nav-item {{ request()->routeIs('admin.withdrawals.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave w-5 text-center text-sm mr-3"></i>
                <span>Penyaluran Dana</span>
            </a>

            <a href="{{ route('admin.campaigns.index') }}" class="nav-item {{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-heart w-5 text-center text-sm mr-3"></i>
                <span>Kampanye Donasi</span>
            </a>

            <a href="{{ route('admin.distribution.index') }}" class="nav-item {{ request()->routeIs('admin.distribution.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check w-5 text-center text-sm mr-3"></i>
                <span>Laporan Penyaluran</span>
            </a>

            <a href="{{ route('admin.validator-contacts.index') }}" class="nav-item {{ request()->routeIs('admin.validator-contacts.*') ? 'active' : '' }}">
                <i class="fas fa-address-book w-5 text-center text-sm mr-3"></i>
                <span>Data Validator</span>
            </a>

            <div class="nav-label">Manajemen Relawan</div>
            <a href="{{ route('admin.relawan.index') }}" class="nav-item {{ request()->routeIs('admin.relawan.*') ? 'active' : '' }}">
                <i class="fas fa-hands-helping w-5 text-center text-sm mr-3"></i>
                <span>Kampanye Relawan</span>
            </a>
            <a href="{{ route('admin.verifikasi-relawan.index') }}" class="nav-item {{ request()->routeIs('admin.verifikasi-relawan.*') ? 'active' : '' }}">
                <i class="fas fa-users w-5 text-center text-sm mr-3"></i>
                <span>Pendaftar Relawan</span>
            </a>

            <div class="nav-label">Sistem & Akun</div>
            <a href="{{ route('admin.notifications.index') }}" class="nav-item {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
                <i class="fas fa-bell w-5 text-center text-sm mr-3"></i>
                <span>Notifikasi</span>
                @php $unreadAdminNotif = 0; try { $unreadAdminNotif = \App\Models\AdminNotification::where('is_read', false)->count(); } catch (\Exception $e) {} @endphp
                @if($unreadAdminNotif > 0)
                    <span class="ml-auto bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full min-w-[20px] text-center shadow-sm animate-pulse">{{ $unreadAdminNotif }}</span>
                @endif
            </a>
            <a href="{{ route('admin.profiles.index') }}" class="nav-item {{ request()->routeIs('admin.profiles.*') ? 'active' : '' }}">
                <i class="fas fa-user-circle w-5 text-center text-sm mr-3"></i>
                <span>Kelola User</span>
            </a>

        </div>

        {{-- User Info & Logout --}}
        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-3 py-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center text-sm font-bold">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-bold truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[10px] text-blue-200/60 truncate">{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center w-full px-4 py-2.5 bg-white/10 hover:bg-white hover:text-red-600 rounded-xl transition-all duration-300 group text-sm">
                    <i class="fas fa-sign-out-alt w-5 text-sm mr-3 text-blue-200 group-hover:text-red-500 transition-colors"></i>
                    <span class="font-bold">Keluar Sistem</span>
                </button>
            </form>
        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 ml-[280px] overflow-x-hidden overflow-y-auto p-8 admin-content">
        @yield('content')
    </main>

    {{-- Bootstrap, ChartJS & SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
<script async defer data-website-id="73248af0-d1da-4028-9cc0-7b264fd9aec2" data-host-url="/umami-analytics" src="/umami-analytics/script.js"></script>
</body>

</html>
