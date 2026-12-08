@extends('layouts.app')

@section('page-title', 'Tambah Data Kelas')

@section('content')
<div class="ek-page">

    <a href="{{ route('admin.classes.index') }}" class="ek-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Kelola Kelas</span>
    </a>

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Tambah Data Kelas</h2>
            <p class="ek-page-subtitle">Masukkan informasi kelas, tahun angkatan, dan wali kelas.</p>
        </div>
    </div>

    <div class="ek-form-card">
        <h3 class="ek-form-section-title">Form Data Kelas</h3>

        <form action="{{ route('admin.classes.store') }}" method="POST">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-7">
                    <label for="nama_kelas" class="form-label">Nama Kelas <span class="text-danger">*</span></label>
                    <input type="text"
                           id="nama_kelas"
                           name="nama_kelas"
                           class="form-control @error('nama_kelas') is-invalid @enderror"
                           value="{{ old('nama_kelas') }}"
                           placeholder="Contoh: XI PPLG 1"
                           required>

                    @error('nama_kelas')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="col-md-5">
                    <label for="angkatan" class="form-label">Angkatan <span class="text-danger">*</span></label>
                    <input type="text"
                           id="angkatan"
                           name="angkatan"
                           class="form-control @error('angkatan') is-invalid @enderror"
                           value="{{ old('angkatan') }}"
                           placeholder="Contoh: 2025"
                           required>

                    @error('angkatan')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="wali_kelas_id" class="form-label">Wali Kelas</label>
                <select id="wali_kelas_id" name="wali_kelas_id" class="form-select @error('wali_kelas_id') is-invalid @enderror">
                    <option value="">-- Pilih Wali Kelas --</option>
                    @foreach ($waliKelas as $guru)
                        <option value="{{ $guru->id }}"
                            {{ old('wali_kelas_id') == $guru->id ? 'selected' : '' }}>
                            {{ $guru->name }}
                        </option>
                    @endforeach
                </select>

                @error('wali_kelas_id')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.classes.index') }}" class="ek-btn ek-btn-secondary">
                    Batal
                </a>

                <button type="submit" class="ek-btn ek-btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
