@extends('layouts.admin')
@section('title', $session->session_name)
@section('page-title', $session->session_name)
@section('page-subtitle', 'Detail sesi · ' . $session->session_code)

@section('content')

{{-- Top action bar --}}
<div style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
    <a href="{{ route('admin.sessions.index') }}" class="btn btn-secondary">← Kembali</a>

    @if($session->status === 'draft')
    <form method="POST" action="{{ route('admin.sessions.publish', $session) }}">
        @csrf
        <button type="submit" class="btn btn-primary">🚀 Publish Sesi</button>
    </form>
    @endif

    @if(in_array($session->status, ['published','ongoing']))
    <button onclick="openInviteModal()" class="btn btn-success">✉️ Undang Kandidat</button>
    <form method="POST" action="{{ route('admin.sessions.reminders', $session) }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-secondary">🔔 Kirim Reminder</button>
    </form>
    @endif

    <a href="{{ route('admin.sessions.report', $session) }}" class="btn btn-secondary">📊 Laporan</a>
    <a href="{{ route('admin.sessions.export', $session) }}" class="btn btn-secondary">⬇ Export Excel</a>

    @if($session->status !== 'cancelled')
    <form method="POST" action="{{ route('admin.sessions.cancel', $session) }}"
          onsubmit="return confirm('Batalkan sesi ini?')">
        @csrf
        <button type="submit" class="btn btn-danger">✕ Batalkan</button>
    </form>
    @endif
</div>

<div style="display:grid;grid-template-columns:1fr 340px;gap:20px;">

    {{-- Main: Candidates table --}}
    <div>
        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h3 style="font-size:15px;font-weight:800;color:#1E293B;">
                    Daftar Kandidat
                    <span style="font-size:13px;font-weight:500;color:#94A3B8;margin-left:8px;">
                        ({{ $session->candidates->count() }} peserta)
                    </span>
                </h3>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Kandidat</th>
                            <th>Status</th>
                            <th>Waktu Mulai</th>
                            <th>Nilai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($session->candidates as $i => $sc)
                        <tr>
                            <td style="color:#94A3B8;font-size:13px;">{{ $i+1 }}</td>
                            <td>
                                <div style="font-weight:600;color:#1E293B;">{{ $sc->candidate->name }}</div>
                                <div style="font-size:12px;color:#94A3B8;">{{ $sc->candidate->email }}</div>
                                @if(!in_array($sc->status, ['completed','disqualified']))
                                <button onclick="copyLink('{{ url('/test/start/'.$sc->invitation_token) }}', this)"
                                        style="margin-top:4px;padding:2px 8px;font-size:11px;background:#EFF6FF;color:#3B82F6;border:1px solid #BFDBFE;border-radius:6px;cursor:pointer;">
                                    🔗 Salin Link
                                </button>
                                @endif
                            </td>
                            <td>
                                @php $statusMap = [
                                    'invited'      => ['badge-blue',   'Diundang'],
                                    'confirmed'    => ['badge-purple', 'Konfirmasi'],
                                    'in_progress'  => ['badge-yellow', 'Mengerjakan'],
                                    'completed'    => ['badge-green',  'Selesai'],
                                    'absent'       => ['badge-gray',   'Absen'],
                                    'disqualified' => ['badge-red',    'Diskualifikasi'],
                                ]; @endphp
                                <span class="badge {{ $statusMap[$sc->status][0] ?? 'badge-gray' }}">
                                    {{ $statusMap[$sc->status][1] ?? $sc->status }}
                                </span>
                                @if($sc->tab_switch_count > 0)
                                <span class="badge badge-red" style="margin-left:4px;" title="Tab switching">
                                    ⚠ {{ $sc->tab_switch_count }}x
                                </span>
                                @endif
                            </td>
                            <td>
                                @if($sc->started_at)
                                <div style="font-size:13px;">{{ $sc->started_at->format('H:i') }}</div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $sc->elapsed_minutes }} menit</div>
                                @else
                                <span style="color:#CBD5E1;">—</span>
                                @endif
                            </td>
                            <td>
                                @if($sc->result)
                                <div style="font-size:16px;font-weight:800;color:{{ $sc->result->is_passed ? '#059669' : '#DC2626' }};">
                                    {{ number_format($sc->result->percentage, 0) }}%
                                </div>
                                <div style="font-size:11px;color:#94A3B8;">{{ $sc->result->is_passed ? '✓ Lulus' : '✗ Tidak Lulus' }}</div>
                                @else
                                <span style="color:#CBD5E1;">—</span>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    @if($sc->result)
                                    <a href="{{ route('admin.candidates.result', $sc) }}"
                                       class="btn btn-secondary" style="padding:5px 10px;font-size:12px;">Detail</a>
                                    @endif
                                    @if(!in_array($sc->status, ['completed','disqualified']))
                                    <form method="POST" action="{{ route('admin.candidates.disqualify', $sc) }}"
                                          onsubmit="return confirm('Diskualifikasi kandidat ini?')">
                                        @csrf
                                        <input type="hidden" name="reason" value="Manual disqualification by HR">
                                        <button type="submit" class="btn btn-danger" style="padding:5px 10px;font-size:12px;">DQ</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align:center;padding:40px;color:#94A3B8;">
                                Belum ada kandidat. Klik "Undang Kandidat" untuk menambahkan peserta.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Sidebar: Session info + summary --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Session info --}}
        <div class="card">
            <h3 style="font-size:14px;font-weight:800;color:#1E293B;margin-bottom:16px;">Info Sesi</h3>
            <div style="display:flex;flex-direction:column;gap:10px;">
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Status</div>
                    @php $s = $session->status; @endphp
                    <span class="badge {{ $s==='ongoing'?'badge-green':($s==='published'?'badge-blue':($s==='completed'?'badge-purple':'badge-gray')) }}" style="margin-top:4px;">
                        {{ ucfirst($s) }}
                    </span>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Paket Tes</div>
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">{{ $session->package->name }}</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Jadwal</div>
                    <div style="font-size:13px;color:#1E293B;">{{ $session->start_datetime->format('d M Y H:i') }}</div>
                    <div style="font-size:13px;color:#64748B;">s/d {{ $session->end_datetime->format('d M Y H:i') }}</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Durasi</div>
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">{{ $session->package->total_duration }} menit</div>
                </div>
                <div>
                    <div style="font-size:11px;font-weight:600;color:#94A3B8;text-transform:uppercase;">Nilai Lulus</div>
                    <div style="font-size:14px;font-weight:600;color:#1E293B;">{{ $session->package->passing_score }}%</div>
                </div>
            </div>
        </div>

        {{-- Summary stats --}}
        <div class="card">
            <h3 style="font-size:14px;font-weight:800;color:#1E293B;margin-bottom:16px;">Ringkasan</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div style="text-align:center;padding:14px;background:#F8FAFC;border-radius:12px;">
                    <div style="font-size:24px;font-weight:800;color:#3B82F6;">{{ $summary['total_invited'] }}</div>
                    <div style="font-size:11px;color:#94A3B8;">Diundang</div>
                </div>
                <div style="text-align:center;padding:14px;background:#F8FAFC;border-radius:12px;">
                    <div style="font-size:24px;font-weight:800;color:#10B981;">{{ $summary['total_completed'] }}</div>
                    <div style="font-size:11px;color:#94A3B8;">Selesai</div>
                </div>
                <div style="text-align:center;padding:14px;background:#F8FAFC;border-radius:12px;">
                    <div style="font-size:24px;font-weight:800;color:#8B5CF6;">{{ $summary['average_score'] }}%</div>
                    <div style="font-size:11px;color:#94A3B8;">Rata-rata</div>
                </div>
                <div style="text-align:center;padding:14px;background:#F8FAFC;border-radius:12px;">
                    <div style="font-size:24px;font-weight:800;color:#F59E0B;">{{ $summary['pass_rate'] }}%</div>
                    <div style="font-size:11px;color:#94A3B8;">Lulus</div>
                </div>
            </div>

            @if($summary['total_completed'] > 0)
            <div style="margin-top:14px;padding-top:14px;border-top:1px solid #F1F5F9;">
                <div style="font-size:12px;font-weight:600;color:#64748B;margin-bottom:8px;">Rekomendasi</div>
                @foreach([
                    ['highly_recommended', '#10B981', '⭐ Sangat Direkomendasikan'],
                    ['recommended',        '#3B82F6', '👍 Direkomendasikan'],
                    ['consider',           '#F59E0B', '🤔 Pertimbangkan'],
                    ['not_recommended',    '#EF4444', '❌ Tidak Direkomendasikan'],
                ] as [$key, $color, $label])
                @if($summary['recommendation_dist'][$key] > 0)
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                    <span style="font-size:12px;color:#64748B;">{{ $label }}</span>
                    <span style="font-size:14px;font-weight:700;color:{{ $color }};">
                        {{ $summary['recommendation_dist'][$key] }}
                    </span>
                </div>
                @endif
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Invite Modal --}}
<div id="invite-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:100;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:20px;padding:36px;max-width:560px;width:90%;max-height:80vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <h2 style="font-size:18px;font-weight:800;color:#1E293B;">✉️ Undang Kandidat</h2>
            <button onclick="closeInviteModal()" style="background:none;border:none;cursor:pointer;color:#94A3B8;font-size:20px;">✕</button>
        </div>

        <form method="POST" action="{{ route('admin.sessions.invite', $session) }}" id="invite-form">
            @csrf
            <div id="candidates-list">
                <div class="candidate-row" style="display:grid;grid-template-columns:1fr 1fr auto;gap:8px;margin-bottom:10px;">
                    <input type="text" name="candidates[0][name]" class="form-input" placeholder="Nama Lengkap" required>
                    <input type="email" name="candidates[0][email]" class="form-input" placeholder="email@domain.com" required>
                    <button type="button" onclick="removeRow(this)" class="btn btn-danger" style="padding:8px 12px;">✕</button>
                </div>
            </div>

            <button type="button" onclick="addRow()" class="btn btn-secondary" style="width:100%;margin:10px 0;justify-content:center;">
                + Tambah Kandidat
            </button>

            <div style="background:#DBEAFE;border-radius:10px;padding:12px 14px;font-size:13px;color:#1D4ED8;margin-bottom:16px;">
                💡 Link ujian akan dikirim otomatis ke email masing-masing kandidat
            </div>

            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <button type="button" onclick="closeInviteModal()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">✉️ Kirim Undangan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openInviteModal() {
        document.getElementById('invite-modal').style.display = 'flex';
    }
    function closeInviteModal() {
        document.getElementById('invite-modal').style.display = 'none';
    }

    // Salin link undangan ke clipboard
    function copyLink(url, btn) {
        navigator.clipboard.writeText(url).then(() => {
            const original = btn.innerHTML;
            btn.innerHTML  = '✅ Tersalin!';
            btn.style.background = '#D1FAE5';
            btn.style.color      = '#059669';
            btn.style.borderColor= '#A7F3D0';
            setTimeout(() => {
                btn.innerHTML        = original;
                btn.style.background = '#EFF6FF';
                btn.style.color      = '#3B82F6';
                btn.style.borderColor= '#BFDBFE';
            }, 2000);
        }).catch(() => {
            // Fallback untuk browser yang tidak support clipboard API
            const el = document.createElement('textarea');
            el.value = url;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
            btn.innerHTML = '✅ Tersalin!';
            setTimeout(() => { btn.innerHTML = '🔗 Salin Link'; }, 2000);
        });
    }

    let rowCount = 1;
    function addRow() {
        const list = document.getElementById('candidates-list');
        const div  = document.createElement('div');
        div.className = 'candidate-row';
        div.style.cssText = 'display:grid;grid-template-columns:1fr 1fr auto;gap:8px;margin-bottom:10px;';
        div.innerHTML = `
            <input type="text"  name="candidates[${rowCount}][name]"  class="form-input" placeholder="Nama Lengkap" required>
            <input type="email" name="candidates[${rowCount}][email]" class="form-input" placeholder="email@domain.com" required>
            <button type="button" onclick="removeRow(this)" class="btn btn-danger" style="padding:8px 12px;">✕</button>
        `;
        list.appendChild(div);
        rowCount++;
    }

    function removeRow(btn) {
        const rows = document.querySelectorAll('.candidate-row');
        if (rows.length > 1) btn.closest('.candidate-row').remove();
    }
</script>
@endpush
@endsection
