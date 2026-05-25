@extends('layouts.admin')
@section('title', 'Buat Sesi Ujian')
@section('page-title', 'Buat Sesi Ujian Baru')
@section('page-subtitle', 'Isi detail sesi dan jadwal psikotes')

@section('content')
    <div style="max-width:800px;">
        @if ($errors->any())
            <div class="alert alert-danger" style="margin-bottom:20px;">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('admin.sessions.store') }}">
            @csrf

            {{-- Section 1: Info Dasar --}}
            <div class="card" style="margin-bottom:20px;">
                <h3
                    style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
                    📋 Informasi Sesi
                </h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div style="grid-column:1/-1;">
                        <label class="form-label">Nama Sesi <span style="color:red">*</span></label>
                        <input type="text" name="session_name" value="{{ old('session_name') }}" class="form-input"
                            placeholder="cth: Rekrutmen Staff IT Batch 2 - Mei 2025" required>
                        @error('session_name')
                            <div style="color:#DC2626;font-size:12px;margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Posisi yang Dilamar <span style="color:red">*</span></label>
                        <input type="text" name="position_applied" value="{{ old('position_applied') }}"
                            class="form-input" placeholder="cth: Software Engineer" required>
                    </div>

                    <div>
                        <label class="form-label">Departemen <span style="color:red">*</span></label>
                        <input type="text" name="department" value="{{ old('department') }}" class="form-input"
                            placeholder="cth: Information Technology" required>
                    </div>

                    <div style="grid-column:1/-1;">
                        <label class="form-label">Paket Tes <span style="color:red">*</span></label>
                        <select name="package_id" class="form-input" required>
                            <option value="">-- Pilih Paket Tes --</option>
                            @foreach ($packages as $pkg)
                                <option value="{{ $pkg->id }}" {{ old('package_id') == $pkg->id ? 'selected' : '' }}>
                                    {{ $pkg->name }} ({{ $pkg->total_duration }} menit · {{ $pkg->total_questions }}
                                    soal)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="grid-column:1/-1;">
                        <label class="form-label">Deskripsi / Petunjuk Khusus</label>
                        <textarea name="instructions" rows="3" class="form-input" placeholder="Instruksi khusus untuk peserta...">{{ old('instructions') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Section 2: Jadwal --}}
            <div class="card" style="margin-bottom:20px;">
                <h3
                    style="font-size:15px;font-weight:800;color:#1E293B;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">
                    📅 Jadwal Ujian
                </h3>
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;">
                    <div>
                        <label class="form-label">Tanggal & Jam Mulai <span style="color:red">*</span></label>
                        <input type="datetime-local" name="start_datetime" value="{{ old('start_datetime') }}"
                            class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Tanggal & Jam Selesai <span style="color:red">*</span></label>
                        <input type="datetime-local" name="end_datetime" value="{{ old('end_datetime') }}"
                            class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Maks. Peserta</label>
                        <input type="number" name="max_candidates" value="{{ old('max_candidates') }}" class="form-input"
                            placeholder="Kosongkan = tak terbatas" min="1">
                    </div>
                    <div>
                        <label class="form-label">Nama Pengawas</label>
                        <input type="text" name="proctor_name" value="{{ old('proctor_name') }}" class="form-input"
                            placeholder="Nama pengawas ujian">
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:12px;justify-content:flex-end;">
                <a href="{{ route('admin.sessions.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    Simpan Sesi
                </button>
            </div>
        </form>
    </div>
@endsection
