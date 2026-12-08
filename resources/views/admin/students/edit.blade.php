@extends('layouts.app')

@section('page-title', 'Edit Data Siswa')

@section('content')
<div class="ek-page">

    <a href="{{ route('admin.students.index') }}" class="ek-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Kelola Siswa</span>
    </a>

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Edit Data Siswa</h2>
            <p class="ek-page-subtitle">Perbarui informasi siswa, kelas, dan keanggotaan ekstrakurikuler.</p>
        </div>
    </div>

    <div class="ek-form-card">
        <h3 class="ek-form-section-title">Form Data Siswa</h3>

        <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-5">
                    <label for="nis" class="form-label">NIS <span class="text-danger">*</span></label>
                    <input type="text"
                           id="nis"
                           name="nis"
                           class="form-control @error('nis') is-invalid @enderror"
                           value="{{ old('nis', $student->nis) }}"
                           required>

                    @error('nis')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="col-md-7">
                    <label for="nama" class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $student->nama) }}"
                           required>

                    @error('nama')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="id_kelas" class="form-label">Kelas <span class="text-danger">*</span></label>
                <select id="id_kelas" name="id_kelas" class="form-select @error('id_kelas') is-invalid @enderror" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}"
                            {{ old('id_kelas', $student->id_kelas) == $class->id ? 'selected' : '' }}>
                            {{ $class->nama_kelas }}
                        </option>
                    @endforeach
                </select>

                @error('id_kelas')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Ekstrakurikuler yang Diikuti</label>
                <p class="text-muted small mb-2">Centang ekstrakurikuler yang diikuti siswa.</p>

                @php
                    $selectedEkskul = old(
                        'extracurricular_ids',
                        $student->extracurriculars->pluck('id')->toArray()
                    );
                @endphp

                <div class="row g-2">
                    @forelse ($extracurriculars as $extracurricular)
                        <div class="col-md-6">
                            <label class="ek-check-card mb-0" for="ekskul{{ $extracurricular->id }}">
                                <input type="checkbox"
                                       class="form-check-input"
                                       name="extracurricular_ids[]"
                                       value="{{ $extracurricular->id }}"
                                       id="ekskul{{ $extracurricular->id }}"
                                       {{ in_array($extracurricular->id, $selectedEkskul) ? 'checked' : '' }}>
                                <span class="form-check-label">{{ $extracurricular->nama_ekskul }}</span>
                            </label>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted small mb-0">Belum ada data ekstrakurikuler.</p>
                        </div>
                    @endforelse
                </div>

                @error('extracurricular_ids')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                @error('extracurricular_ids.*')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.students.index') }}" class="ek-btn ek-btn-secondary">
                    Batal
                </a>

                <button type="submit" class="ek-btn ek-btn-teal">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
