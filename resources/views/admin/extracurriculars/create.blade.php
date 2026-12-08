@extends('layouts.app')

@section('page-title', 'Tambah Ekstrakurikuler')

@section('content')
<div class="ek-page">

    <a href="{{ route('admin.extracurriculars.index') }}" class="ek-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Kelola Ekstrakurikuler</span>
    </a>

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Tambah Data Ekstrakurikuler</h2>
            <p class="ek-page-subtitle">Masukkan informasi ekstrakurikuler, guru pembina, dan hari kegiatan.</p>
        </div>
    </div>

    <div class="ek-form-card">
        <h3 class="ek-form-section-title">Form Data Ekstrakurikuler</h3>

        <form action="{{ route('admin.extracurriculars.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama_ekskul" class="form-label">Nama Ekstrakurikuler <span class="text-danger">*</span></label>
                <input type="text"
                       id="nama_ekskul"
                       name="nama_ekskul"
                       class="form-control @error('nama_ekskul') is-invalid @enderror"
                       value="{{ old('nama_ekskul') }}"
                       placeholder="Masukkan nama ekstrakurikuler"
                       required>

                @error('nama_ekskul')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="guru_id" class="form-label">Pilih Guru Ekskul <span class="text-danger">*</span></label>
                    <select id="guru_id" name="guru_id" class="form-select @error('guru_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Guru Ekskul --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}"
                                {{ old('guru_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('guru_id')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="hari" class="form-label">Hari Kegiatan <span class="text-danger">*</span></label>
                    <select id="hari" name="hari" class="form-select @error('hari') is-invalid @enderror" required>
                        <option value="">-- Pilih Hari --</option>
                        @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                            <option value="{{ $hari }}"
                                {{ old('hari') == $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>

                    @error('hari')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea id="deskripsi"
                          name="deskripsi"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          rows="4"
                          placeholder="Masukkan deskripsi singkat kegiatan ekstrakurikuler">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.extracurriculars.index') }}" class="ek-btn ek-btn-secondary">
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
