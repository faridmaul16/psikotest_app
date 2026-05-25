<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PsikoTest HR') — Sistem Psikotes Online</title>
    <link rel="icon" href="{{ asset('style/img/logohr.png') }}" type="image/x-icon">
    {{-- Google Fonts --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap"
        rel="stylesheet">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['DM Mono', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#EFF6FF',
                            100: '#DBEAFE',
                            500: '#3B82F6',
                            600: '#2563EB',
                            700: '#1D4ED8',
                            900: '#1E3A8A',
                        },
                        slate: {
                            750: '#293548',
                            850: '#172033',
                            950: '#0B1120',
                        }
                    }
                }
            }
        }
    </script>

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        :root {
            --sidebar-w: 260px;
        }

        body {
            background: #F1F5F9;
            color: #1E293B;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-w);
            background: linear-gradient(180deg, #0F172A 0%, #1E293B 100%);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 40;
            transition: transform .3s;
        }

        .sidebar-logo {
            background: linear-gradient(135deg, #3B82F6, #8B5CF6);
            -webkit-background-clip: text;

        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 10px;
            color: #94A3B8;
            font-size: 14px;
            font-weight: 500;
            transition: all .2s;
            text-decoration: none;
            margin: 2px 8px;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(59, 130, 246, 0.15);
            color: #60A5FA;
        }

        .nav-item.active {
            background: rgba(59, 130, 246, 0.2);
            color: #fff;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .nav-item svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* Main content */
        .main-content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            background: white;
            border-bottom: 1px solid #E2E8F0;
            padding: 0 24px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 30;
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 16px;
            border: 1px solid #E2E8F0;
            padding: 24px;
        }

        /* Stat cards */
        .stat-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #E2E8F0;
            padding: 20px 24px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
        }

        .stat-card.blue::before {
            background: linear-gradient(90deg, #3B82F6, #60A5FA);
        }

        .stat-card.purple::before {
            background: linear-gradient(90deg, #8B5CF6, #A78BFA);
        }

        .stat-card.green::before {
            background: linear-gradient(90deg, #10B981, #34D399);
        }

        .stat-card.amber::before {
            background: linear-gradient(90deg, #F59E0B, #FCD34D);
        }

        .stat-card.red::before {
            background: linear-gradient(90deg, #EF4444, #F87171);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-blue {
            background: #DBEAFE;
            color: #1D4ED8;
        }

        .badge-green {
            background: #D1FAE5;
            color: #065F46;
        }

        .badge-red {
            background: #FEE2E2;
            color: #991B1B;
        }

        .badge-yellow {
            background: #FEF3C7;
            color: #92400E;
        }

        .badge-purple {
            background: #EDE9FE;
            color: #5B21B6;
        }

        .badge-gray {
            background: #F1F5F9;
            color: #475569;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
            border: none;
            text-decoration: none;
        }

        .btn-primary {
            background: #3B82F6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563EB;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #F1F5F9;
            color: #475569;
            border: 1px solid #E2E8F0;
        }

        .btn-secondary:hover {
            background: #E2E8F0;
        }

        .btn-danger {
            background: #FEE2E2;
            color: #DC2626;
        }

        .btn-danger:hover {
            background: #FECACA;
        }

        .btn-success {
            background: #D1FAE5;
            color: #059669;
        }

        .btn-success:hover {
            background: #A7F3D0;
        }

        .btn svg {
            width: 16px;
            height: 16px;
        }

        /* Form inputs */
        .form-input {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #E2E8F0;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1E293B;
            background: white;
            transition: border .2s;
            outline: none;
        }

        .form-input:focus {
            border-color: #3B82F6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        /* Table */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #F8FAFC;
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #E2E8F0;
        }

        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #F1F5F9;
            font-size: 14px;
            color: #334155;
        }

        tbody tr:hover {
            background: #F8FAFC;
        }

        /* Progress bar */
        .progress-bar {
            height: 8px;
            background: #E2E8F0;
            border-radius: 100px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 100px;
            background: linear-gradient(90deg, #3B82F6, #8B5CF6);
            transition: width 0.5s ease;
        }

        /* Alerts */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: #D1FAE5;
            color: #065F46;
            border: 1px solid #A7F3D0;
        }

        .alert-error {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .alert-info {
            background: #DBEAFE;
            color: #1E40AF;
            border: 1px solid #BFDBFE;
        }

        /* Skeleton loader */
        @keyframes shimmer {
            0% {
                background-position: -200% 0
            }

            100% {
                background-position: 200% 0
            }
        }

        .skeleton {
            background: linear-gradient(90deg, #F1F5F9 25%, #E2E8F0 50%, #F1F5F9 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: 8px;
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="sidebar">
        {{-- Logo --}}
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center">
                    <img src="{{ asset('style/img/logohr.png') }}" alt="Logo" class="w-10 h-10">
                </div>
                <div>
                    <div class="text-white font-bold text-lg leading-none sidebar-logo">PsikoTest</div>
                    <div class="text-slate-400 text-xs mt-0.5">HR Assessment Platform</div>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="p-3 mt-2">
            <div class="text-slate-500 text-xs font-semibold uppercase tracking-widest px-4 mb-2">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
                class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg>
                Dashboard
            </a>

            <div class="text-slate-500 text-xs font-semibold uppercase tracking-widest px-4 mb-2 mt-4">Manajemen Tes
            </div>

            <a href="{{ route('admin.categories.index') }}"
                class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                </svg>
                Kategori Tes
            </a>

            <a href="{{ route('admin.questions.index') }}"
                class="nav-item {{ request()->routeIs('admin.questions.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3" />
                    <line x1="12" y1="17" x2="12.01" y2="17" />
                </svg>
                Bank Soal
            </a>

            <a href="{{ route('admin.packages.index') }}"
                class="nav-item {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                </svg>
                Paket Tes
            </a>

            <a href="{{ route('admin.sessions.index') }}"
                class="nav-item {{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                Sesi Ujian
            </a>

            <div class="text-slate-500 text-xs font-semibold uppercase tracking-widest px-4 mb-2 mt-4">Rekrutmen</div>

            <a href="{{ route('admin.candidates.index') }}"
                class="nav-item {{ request()->routeIs('admin.candidates.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                Kandidat
            </a>

            <a href="{{ route('admin.reports.index') }}"
                class="nav-item {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="20" x2="18" y2="10" />
                    <line x1="12" y1="20" x2="12" y2="4" />
                    <line x1="6" y1="20" x2="6" y2="14" />
                </svg>
                Laporan
            </a>
            @if (Auth::check() && Auth::user()->role == 'super_admin')
                <div class="text-slate-500 text-xs font-semibold uppercase tracking-widest px-4 mb-2 mt-4">Pengaturan
                </div>

                <a href="{{ route('admin.settings.email') }}"
                    class="nav-item {{ request()->routeIs('admin.settings.email') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                        <polyline points="22,6 12,13 2,6" />
                    </svg>
                    Pengaturan Email
                </a>
            @endif
        </nav>

        {{-- User info --}}
        @auth
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-white/10">
                <div class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-full bg-white flex items-center justify-center text-black font-bold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</div>
                        <div class="text-slate-400 text-xs truncate">
                            {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-slate-400 hover:text-red-400 transition-colors" title="Logout">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @endauth
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="main-content">

        {{-- TOPBAR --}}
        <header class="topbar">
            <div class="flex items-center gap-4">
                <button onclick="document.getElementById('sidebar').classList.toggle('open')"
                    class="lg:hidden text-slate-500 hover:text-slate-800">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>

                <div>
                    <h1 class="text-lg font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                    <div class="text-xs text-slate-400">@yield('page-subtitle', '')</div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                {{-- Notification bell --}}
                <button
                    class="relative w-9 h-9 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-500">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                    <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                </button>

                {{-- Current date --}}
                <div class="hidden md:block text-sm text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">
                    <span id="current-date"></span>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="p-6">

            {{-- Flash messages --}}
            @if (session('success'))
                <div class="alert alert-success mb-4">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-error mb-4">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="15" y1="9" x2="9" y2="15" />
                        <line x1="9" y1="9" x2="15" y2="15" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        // Icons
        lucide.createIcons();

        // Current date
        const dateEl = document.getElementById('current-date');
        if (dateEl) {
            const now = new Date();
            dateEl.textContent = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
        }
    </script>

    @stack('scripts')
</body>

</html>
