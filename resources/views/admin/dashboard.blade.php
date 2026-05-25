@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas psikotes hari ini')

@section('content')
{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">

    <div class="stat-card blue">
        <div class="flex items-center justify-between mb-3">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Sesi</div>
            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold text-slate-800">{{ $stats['total_sessions'] }}</div>
        <div class="text-xs text-slate-400 mt-1">Sesi terdaftar</div>
    </div>

    <div class="stat-card green">
        <div class="flex items-center justify-between mb-3">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Aktif</div>
            <div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center">
                <span class="w-3 h-3 rounded-full bg-green-500 animate-pulse block"></span>
            </div>
        </div>
        <div class="text-3xl font-bold text-slate-800">{{ $stats['active_sessions'] }}</div>
        <div class="text-xs text-slate-400 mt-1">Sesi berjalan</div>
    </div>

    <div class="stat-card purple">
        <div class="flex items-center justify-between mb-3">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kandidat</div>
            <div class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold text-slate-800">{{ $stats['total_candidates'] }}</div>
        <div class="text-xs text-slate-400 mt-1">Total peserta</div>
    </div>

    <div class="stat-card amber">
        <div class="flex items-center justify-between mb-3">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Bank Soal</div>
            <div class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold text-slate-800">{{ $stats['total_questions'] }}</div>
        <div class="text-xs text-slate-400 mt-1">Soal aktif</div>
    </div>

    <div class="stat-card blue">
        <div class="flex items-center justify-between mb-3">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Paket</div>
            <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold text-slate-800">{{ $stats['total_packages'] }}</div>
        <div class="text-xs text-slate-400 mt-1">Paket tes</div>
    </div>

    <div class="stat-card green">
        <div class="flex items-center justify-between mb-3">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Hari Ini</div>
            <div class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
        </div>
        <div class="text-3xl font-bold text-slate-800">{{ $stats['completed_today'] }}</div>
        <div class="text-xs text-slate-400 mt-1">Selesai hari ini</div>
    </div>
</div>

{{-- Chart + Recent Sessions --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Chart --}}
    <div class="card lg:col-span-2">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="font-bold text-slate-800">Aktivitas 7 Hari Terakhir</h3>
                <p class="text-xs text-slate-400 mt-0.5">Kandidat yang menyelesaikan tes</p>
            </div>
            <span class="badge badge-blue">Minggu ini</span>
        </div>
        <canvas id="activityChart" height="120"></canvas>
    </div>

    {{-- Quick actions --}}
    <div class="card">
        <h3 class="font-bold text-slate-800 mb-4">Aksi Cepat</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.sessions.create') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-blue-50 border border-transparent hover:border-blue-100 transition-all group">
                <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center group-hover:bg-blue-500 transition-colors">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" class="group-hover:stroke-white" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-800">Buat Sesi Baru</div>
                    <div class="text-xs text-slate-400">Jadwalkan sesi ujian</div>
                </div>
            </a>

            <a href="{{ route('admin.questions.create') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-purple-50 border border-transparent hover:border-purple-100 transition-all group">
                <div class="w-10 h-10 rounded-xl bg-purple-100 flex items-center justify-center group-hover:bg-purple-500 transition-colors">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#8B5CF6" class="group-hover:stroke-white" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                        <line x1="12" y1="17" x2="12.01" y2="17"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-800">Tambah Soal</div>
                    <div class="text-xs text-slate-400">Tambah ke bank soal</div>
                </div>
            </a>

            <a href="{{ route('admin.candidates.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-green-50 border border-transparent hover:border-green-100 transition-all group">
                <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center group-hover:bg-green-500 transition-colors">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10B981" class="group-hover:stroke-white" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-800">Lihat Kandidat</div>
                    <div class="text-xs text-slate-400">Daftar peserta tes</div>
                </div>
            </a>

            <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-amber-50 border border-transparent hover:border-amber-100 transition-all group">
                <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center group-hover:bg-amber-500 transition-colors">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" class="group-hover:stroke-white" stroke-width="2">
                        <line x1="18" y1="20" x2="18" y2="10"/>
                        <line x1="12" y1="20" x2="12" y2="4"/>
                        <line x1="6" y1="20" x2="6" y2="14"/>
                    </svg>
                </div>
                <div>
                    <div class="text-sm font-semibold text-slate-800">Export Laporan</div>
                    <div class="text-xs text-slate-400">Unduh hasil rekrutmen</div>
                </div>
            </a>
        </div>
    </div>
</div>

{{-- Recent sessions & results --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Recent sessions --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-800">Sesi Terbaru</h3>
            <a href="{{ route('admin.sessions.index') }}" class="text-blue-500 text-xs font-semibold hover:underline">Lihat semua →</a>
        </div>
        <div class="space-y-3">
            @forelse($recentSessions as $session)
            <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-100 hover:border-blue-100 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-violet-500 flex items-center justify-center text-white font-bold text-xs">
                    {{ strtoupper(substr($session->session_code, -3)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-slate-800 truncate">{{ $session->session_name }}</div>
                    <div class="text-xs text-slate-400">{{ $session->position_applied }} · {{ $session->start_datetime->format('d M Y') }}</div>
                </div>
                <span class="badge {{ $session->status === 'ongoing' ? 'badge-green' : ($session->status === 'completed' ? 'badge-gray' : 'badge-blue') }}">
                    {{ ucfirst($session->status) }}
                </span>
            </div>
            @empty
            <div class="text-center py-8 text-slate-400">
                <svg class="mx-auto mb-2" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <p class="text-sm">Belum ada sesi</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Recent results --}}
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-slate-800">Hasil Terbaru</h3>
            <a href="{{ route('admin.candidates.index') }}" class="text-blue-500 text-xs font-semibold hover:underline">Lihat semua →</a>
        </div>
        <div class="space-y-3">
            @forelse($recentResults as $result)
            <div class="flex items-center gap-3 p-3 rounded-xl border border-slate-100">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center text-slate-600 font-bold text-sm">
                    {{ strtoupper(substr($result->sessionCandidate->candidate->name ?? '?', 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-slate-800 truncate">
                        {{ $result->sessionCandidate->candidate->name ?? '-' }}
                    </div>
                    <div class="text-xs text-slate-400">{{ $result->sessionCandidate->session->session_name ?? '-' }}</div>
                </div>
                <div class="text-right">
                    <div class="text-lg font-bold {{ $result->is_passed ? 'text-green-600' : 'text-red-500' }}">
                        {{ number_format($result->percentage, 0) }}%
                    </div>
                    <div class="text-xs text-slate-400">{{ $result->is_passed ? 'Lulus' : 'Tidak Lulus' }}</div>
                </div>
            </div>
            @empty
            <div class="text-center py-8 text-slate-400">
                <svg class="mx-auto mb-2" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <line x1="18" y1="20" x2="18" y2="10"/>
                    <line x1="12" y1="20" x2="12" y2="4"/>
                    <line x1="6" y1="20" x2="6" y2="14"/>
                </svg>
                <p class="text-sm">Belum ada hasil</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('activityChart').getContext('2d');
    const weekly = @json($weeklyStats);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: weekly.map(d => d.date),
            datasets: [
                {
                    label: 'Total Kandidat',
                    data: weekly.map(d => d.candidates),
                    backgroundColor: 'rgba(59, 130, 246, 0.15)',
                    borderColor: '#3B82F6',
                    borderWidth: 2,
                    borderRadius: 6,
                },
                {
                    label: 'Lulus',
                    data: weekly.map(d => d.passed),
                    backgroundColor: 'rgba(16, 185, 129, 0.15)',
                    borderColor: '#10B981',
                    borderWidth: 2,
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { font: { family: 'Plus Jakarta Sans', size: 12 }, boxWidth: 12 }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { family: 'Plus Jakarta Sans' } } },
                y: {
                    beginAtZero: true,
                    grid: { color: '#F1F5F9' },
                    ticks: { font: { family: 'Plus Jakarta Sans' }, stepSize: 1 }
                }
            }
        }
    });
</script>
@endpush
