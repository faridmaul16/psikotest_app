{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/questions/index.blade.php        --}}
{{-- ============================================================ --}}
@extends('layouts.admin')
@section('title', 'Bank Soal')
@section('page-title', 'Bank Soal')
@section('page-subtitle', 'Kelola koleksi soal psikotes')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
    <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-input" style="width:200px;" placeholder="Cari soal...">
        <select name="category_id" class="form-input" style="width:180px;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
            @endforeach
        </select>
        <select name="difficulty" class="form-input" style="width:140px;">
            <option value="">Semua Tingkat</option>
            <option value="1" {{ request('difficulty')==1?'selected':'' }}>Mudah</option>
            <option value="2" {{ request('difficulty')==2?'selected':'' }}>Sedang</option>
            <option value="3" {{ request('difficulty')==3?'selected':'' }}>Sulit</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>
    <div style="display:flex;gap:8px;">
        <label class="btn btn-secondary" style="cursor:pointer;">
            📥 Import Excel
            <input type="file" style="display:none;" onchange="importQuestions(this)">
        </label>
        <a href="{{ route('admin.questions.create') }}" class="btn btn-primary">+ Tambah Soal</a>
    </div>
</div>

{{-- Stats by category --}}
<div style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap;">
    @foreach($categories as $cat)
    <div style="padding:8px 14px;border-radius:100px;font-size:12px;font-weight:600;
                background:{{ $cat->color }}15;color:{{ $cat->color }};border:1px solid {{ $cat->color }}30;">
        {{ $cat->name }}: {{ $cat->active_questions_count ?? $cat->activeQuestions->count() }} soal
    </div>
    @endforeach
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Soal</th>
                    <th>Kategori</th>
                    <th>Tipe</th>
                    <th>Tingkat</th>
                    <th>Poin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($questions as $q)
                <tr>
                    <td style="color:#94A3B8;font-size:13px;">{{ $q->id }}</td>
                    <td style="max-width:400px;">
                        <div style="font-size:14px;color:#1E293B;line-height:1.4;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">
                            {{ $q->question_text }}
                        </div>
                        @if($q->question_type === 'multiple_choice')
                        <div style="font-size:11px;color:#94A3B8;margin-top:3px;">
                            {{ $q->options->count() }} pilihan jawaban
                        </div>
                        @endif
                    </td>
                    <td>
                        <span style="padding:3px 10px;border-radius:100px;font-size:12px;font-weight:600;
                                     background:{{ $q->category->color }}15;color:{{ $q->category->color }};">
                            {{ $q->category->code }}
                        </span>
                    </td>
                    <td>
                        @php $typeMap = [
                            'multiple_choice' => 'Pilihan Ganda',
                            'true_false'      => 'Benar/Salah',
                            'essay'           => 'Essay',
                            'likert'          => 'Likert Scale',
                            'matrix'          => 'Matriks',
                            'opinion'         => 'Opini/Survey',
                        ]; @endphp
                        <span style="font-size:13px;color:#475569;">{{ $typeMap[$q->question_type] ?? $q->question_type }}</span>
                        @if($q->question_type === 'opinion')
                        <span style="display:inline-block;margin-left:4px;font-size:10px;padding:1px 6px;background:#EDE9FE;color:#7C3AED;border-radius:100px;font-weight:700;">No Key</span>
                        @endif
                    </td>
                    <td>
                        @php $diffColor = ['','#10B981','#F59E0B','#EF4444'][$q->difficulty] ?? '#64748B' @endphp
                        <span style="font-size:12px;font-weight:700;color:{{ $diffColor }};">
                            {{ $q->difficulty_label }}
                        </span>
                    </td>
                    <td>
                        <span style="font-weight:700;color:#3B82F6;">{{ $q->point }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.questions.edit', $q) }}"
                               class="btn btn-secondary" style="padding:5px 10px;font-size:12px;">Edit</a>
                            <form method="POST" action="{{ route('admin.questions.destroy', $q) }}"
                                  onsubmit="return confirm('Hapus soal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding:5px 10px;font-size:12px;">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:60px;color:#94A3B8;">
                        Belum ada soal. Klik "+ Tambah Soal" untuk mulai menambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 24px;border-top:1px solid #F1F5F9;">
        {{ $questions->withQueryString()->links() }}
    </div>
</div>
@endsection


{{-- ============================================================ --}}
{{-- FILE: resources/views/admin/questions/create.blade.php       --}}
{{-- (Simpan sebagai file terpisah di production)                  --}}
{{-- ============================================================ --}}
