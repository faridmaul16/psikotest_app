@extends('layouts.admin')
@section('title', 'Paket Tes')
@section('page-title', 'Manajemen Paket Tes')
@section('page-subtitle', 'Buat dan kelola bundel psikotes untuk rekrutmen')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <div style="font-size:14px;color:#64748B;">
        Total: <strong>{{ $packages->total() }}</strong> paket aktif
    </div>
    <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
        </svg>
        Buat Paket Baru
    </a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:20px;">
    @forelse($packages as $package)
    <div style="background:white;border-radius:20px;border:1px solid #E2E8F0;overflow:hidden;transition:box-shadow .2s;display:flex;flex-direction:column;"
         onmouseover="this.style.boxShadow='0 8px 30px rgba(0,0,0,0.1)'"
         onmouseout="this.style.boxShadow='none'">

        {{-- Card header gradient --}}
        <div style="background:linear-gradient(135deg,#1E3A8A,#3B82F6);padding:24px;color:white;">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;">
                <div>
                    <div style="font-size:11px;opacity:0.7;font-family:'DM Mono',monospace;margin-bottom:4px;">
                        {{ $package->code }}
                    </div>
                    <h3 style="font-size:17px;font-weight:800;line-height:1.3;margin-bottom:8px;">
                        {{ $package->name }}
                    </h3>
                </div>
                <span style="background:rgba(255,255,255,{{ $package->is_active ? '0.25' : '0.1' }});
                             padding:4px 10px;border-radius:100px;font-size:11px;font-weight:700;flex-shrink:0;">
                    {{ $package->is_active ? '● Aktif' : '○ Nonaktif' }}
                </span>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <span style="background:rgba(255,255,255,0.15);padding:4px 10px;border-radius:100px;font-size:12px;">
                    ⏱ {{ $package->total_duration }} menit
                </span>
                <span style="background:rgba(255,255,255,0.15);padding:4px 10px;border-radius:100px;font-size:12px;">
                    📋 {{ $package->total_questions }} soal
                </span>
                <span style="background:rgba(255,255,255,0.15);padding:4px 10px;border-radius:100px;font-size:12px;">
                    🎯 Lulus: {{ $package->passing_score }}%
                </span>
            </div>
        </div>

        {{-- Card body --}}
        <div style="padding:20px;flex:1;">
            @if($package->description)
            <p style="font-size:13px;color:#64748B;margin-bottom:16px;line-height:1.5;">
                {{ Str::limit($package->description, 100) }}
            </p>
            @endif

            {{-- Sections --}}
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;font-weight:700;color:#94A3B8;text-transform:uppercase;margin-bottom:8px;">Materi Tes</div>
                @foreach($package->sections as $section)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-bottom:1px solid #F8FAFC;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="width:8px;height:8px;border-radius:50%;background:{{ $section->category->color }};flex-shrink:0;"></div>
                        <span style="font-size:13px;color:#475569;">{{ $section->category->name }}</span>
                    </div>
                    <span style="font-size:12px;font-weight:600;color:#94A3B8;">
                        {{ $section->question_count }} soal · {{ $section->duration }}m
                    </span>
                </div>
                @endforeach
            </div>

            {{-- Settings badges --}}
            <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px;">
                @if($package->randomize_questions)
                <span class="badge badge-blue">🔀 Acak</span>
                @endif
                @if($package->show_result_to_candidate)
                <span class="badge badge-green">👁 Hasil Tampil</span>
                @endif
                @if($package->allow_review)
                <span class="badge badge-purple">↩ Review</span>
                @endif
            </div>

            {{-- Usage --}}
            <div style="font-size:12px;color:#94A3B8;">
                Digunakan dalam <strong style="color:#3B82F6;">{{ $package->sessions->count() }}</strong> sesi ujian
            </div>
        </div>

        {{-- Card footer --}}
        <div style="padding:14px 20px;border-top:1px solid #F1F5F9;display:flex;gap:8px;">
            <a href="{{ route('admin.packages.show', $package) }}"
               class="btn btn-secondary" style="flex:1;justify-content:center;font-size:13px;">
               Detail
            </a>
            <a href="{{ route('admin.packages.edit', $package) }}"
               class="btn btn-secondary" style="flex:1;justify-content:center;font-size:13px;">
               Edit
            </a>
            @if($package->sessions->count() === 0)
            <form method="POST" action="{{ route('admin.packages.destroy', $package) }}"
                  onsubmit="return confirm('Hapus paket ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger" style="font-size:13px;">Hapus</button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:80px;color:#94A3B8;background:white;border-radius:20px;border:2px dashed #E2E8F0;">
        <svg style="margin:0 auto 16px;display:block;" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#CBD5E1" stroke-width="1.5">
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
        </svg>
        <p style="font-size:16px;font-weight:600;margin-bottom:8px;">Belum ada paket tes</p>
        <p style="font-size:14px;margin-bottom:20px;">Buat paket tes pertama untuk mulai merekrut kandidat</p>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-primary" style="display:inline-flex;">
            + Buat Paket Sekarang
        </a>
    </div>
    @endforelse
</div>

@if($packages->hasPages())
<div style="margin-top:20px;">{{ $packages->links() }}</div>
@endif
@endsection
