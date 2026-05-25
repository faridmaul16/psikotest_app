@extends('layouts.admin')
@section('title', 'Kategori Tes')
@section('page-title', 'Kategori Tes')
@section('page-subtitle', 'Kelola tipe dan kategori soal psikotes')

@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:20px;">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px;">
    @forelse($categories as $cat)
    <div style="background:white;border-radius:16px;border:1px solid #E2E8F0;overflow:hidden;">
        <div style="height:6px;background:{{ $cat->color }};"></div>
        <div style="padding:20px;">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                <div style="width:44px;height:44px;border-radius:12px;background:{{ $cat->color }}15;
                             display:flex;align-items:center;justify-content:center;font-size:20px;">
                    @switch($cat->code)
                        @case('IQ')     🧠 @break
                        @case('DISC')   🎭 @break
                        @case('MINAT')  💼 @break
                        @case('KONSEN') 🎯 @break
                        @case('VERBAL') 💬 @break
                        @default        📊
                    @endswitch
                </div>
                <div>
                    <div style="font-size:16px;font-weight:800;color:#1E293B;">{{ $cat->name }}</div>
                    <div style="font-size:12px;font-family:'DM Mono',monospace;color:{{ $cat->color }};font-weight:700;">
                        {{ $cat->code }}
                    </div>
                </div>
            </div>

            @if($cat->description)
            <p style="font-size:13px;color:#64748B;line-height:1.5;margin-bottom:14px;">
                {{ Str::limit($cat->description, 90) }}
            </p>
            @endif

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;">
                <div style="text-align:center;padding:10px;background:#F8FAFC;border-radius:10px;">
                    <div style="font-size:20px;font-weight:800;color:#3B82F6;">{{ $cat->questions_count }}</div>
                    <div style="font-size:11px;color:#94A3B8;">Total Soal</div>
                </div>
                <div style="text-align:center;padding:10px;background:#F8FAFC;border-radius:10px;">
                    <div style="font-size:13px;font-weight:700;color:#475569;">
                        @switch($cat->scoring_type)
                            @case('correct_answer') Benar/Salah @break
                            @case('likert')         Likert 1-5  @break
                            @case('weighted')       Berbobot    @break
                            @case('opinion')        Opini     @break
                            @default                —
                        @endswitch
                    </div>
                    <div style="font-size:11px;color:#94A3B8;">Tipe Penilaian</div>
                </div>
            </div>

            <div style="display:flex;gap:8px;">
                <a href="{{ route('admin.categories.edit', $cat) }}"
                   class="btn btn-secondary" style="flex:1;justify-content:center;font-size:13px;">Edit</a>
                <a href="{{ route('admin.questions.index', ['category_id' => $cat->id]) }}"
                   class="btn btn-secondary" style="flex:1;justify-content:center;font-size:13px;">Lihat</a>
                @if($cat->questions_count === 0)
                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                      onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="font-size:13px;">Hapus</button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;text-align:center;padding:60px;background:white;border-radius:16px;border:2px dashed #E2E8F0;color:#94A3B8;">
        <p style="font-size:16px;font-weight:600;margin-bottom:8px;">Belum ada kategori</p>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary" style="display:inline-flex;">+ Buat Kategori</a>
    </div>
    @endforelse
</div>
@endsection
