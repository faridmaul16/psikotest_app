{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/sessions/index.blade.php        --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', 'Sesi Ujian')
@section('page-title', 'Manajemen Sesi Ujian')
@section('page-subtitle', 'Kelola jadwal dan sesi psikotes')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div style="display:flex;gap:10px;">
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-input" style="width:220px;" placeholder="Cari sesi...">
            <select name="status" class="form-input" style="width:150px;">
                <option value="">Semua Status</option>
                <option value="draft"     {{ request('status')==='draft'     ?'selected':'' }}>Draft</option>
                <option value="published" {{ request('status')==='published' ?'selected':'' }}>Published</option>
                <option value="ongoing"   {{ request('status')==='ongoing'   ?'selected':'' }}>Ongoing</option>
                <option value="completed" {{ request('status')==='completed' ?'selected':'' }}>Completed</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
    </div>
    <a href="{{ route('admin.sessions.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
        </svg>
        Buat Sesi Baru
    </a>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Sesi</th>
                    <th>Paket Tes</th>
                    <th>Posisi</th>
                    <th>Jadwal</th>
                    <th>Kandidat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sessions as $session)
                <tr>
                    <td>
                        <div style="font-weight:700;color:#1E293B;">{{ $session->session_name }}</div>
                        <div style="font-size:12px;color:#94A3B8;font-family:'DM Mono',monospace;">{{ $session->session_code }}</div>
                    </td>
                    <td>
                        <div style="font-size:14px;color:#1E293B;">{{ $session->package->name ?? '-' }}</div>
                        <div style="font-size:12px;color:#94A3B8;">{{ $session->package->total_duration ?? 0 }} menit</div>
                    </td>
                    <td>
                        <div style="font-size:14px;color:#1E293B;">{{ $session->position_applied }}</div>
                        <div style="font-size:12px;color:#94A3B8;">{{ $session->department }}</div>
                    </td>
                    <td>
                        <div style="font-size:13px;color:#1E293B;">{{ $session->start_datetime->format('d M Y') }}</div>
                        <div style="font-size:12px;color:#94A3B8;">{{ $session->start_datetime->format('H:i') }} — {{ $session->end_datetime->format('H:i') }}</div>
                    </td>
                    <td>
                        <div style="font-size:14px;font-weight:700;color:#1E293B;">{{ $session->candidates_count ?? $session->candidates->count() }}</div>
                        <div style="font-size:12px;color:#10B981;">{{ $session->completed_candidates_count }} selesai</div>
                    </td>
                    <td>
                        @php $statusMap = [
                            'draft'     => ['badge-gray',   'Draft'],
                            'published' => ['badge-blue',   'Published'],
                            'ongoing'   => ['badge-green',  'Ongoing'],
                            'completed' => ['badge-purple', 'Completed'],
                            'cancelled' => ['badge-red',    'Cancelled'],
                        ]; @endphp
                        <span class="badge {{ $statusMap[$session->status][0] ?? 'badge-gray' }}">
                            {{ $statusMap[$session->status][1] ?? $session->status }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.sessions.show', $session) }}"
                               class="btn btn-secondary" style="padding:6px 12px;font-size:12px;">
                               Detail
                            </a>
                            @if($session->status === 'draft')
                            <form method="POST" action="{{ route('admin.sessions.publish', $session) }}">
                                @csrf
                                <button type="submit" class="btn btn-success" style="padding:6px 12px;font-size:12px;">
                                    Publish
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:60px;color:#94A3B8;">
                        <svg style="margin:0 auto 12px;display:block;" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        Belum ada sesi ujian
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 24px;border-top:1px solid #F1F5F9;">
        {{ $sessions->links() }}
    </div>
</div>
@endsection
