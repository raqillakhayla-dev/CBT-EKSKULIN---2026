@extends('layouts.app')

@section('page-title', 'Edit Absensi')

@section('content')
<div class="ek-page">

    <a href="{{ route('admin.attendances.index') }}" class="ek-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Rekap Kehadiran</span>
    </a>

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Edit Absensi</h2>
            <p class="ek-page-subtitle">Perbarui catatan kehadiran atau keterangan siswa ekstrakurikuler.</p>
        </div>
    </div>

    <div class="ek-form-card">
        <h3 class="ek-form-section-title">Form Data Absensi</h3>

        <form action="{{ route('admin.attendances.update', $attendance->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="student_id" class="form-label">Nama Siswa <span class="text-danger">*</span></label>
                    <select id="student_id" name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                        @foreach ($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id', $attendance->student_id) == $student->id ? 'selected' : '' }}>
                                {{ $student->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('student_id')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="extracurricular_id" class="form-label">Ekstrakurikuler <span class="text-danger">*</span></label>
                    <select id="extracurricular_id" name="extracurricular_id" class="form-select @error('extracurricular_id') is-invalid @enderror" required>
                        @foreach ($extracurriculars as $extracurricular)
                            <option value="{{ $extracurricular->id }}"
                                {{ old('extracurricular_id', $attendance->extracurricular_id) == $extracurricular->id ? 'selected' : '' }}>
                                {{ $extracurricular->nama_ekskul }}
                            </option>
                        @endforeach
                    </select>

                    @error('extracurricular_id')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="tanggal" class="form-label">Tanggal Kehadiran <span class="text-danger">*</span></label>
                    <input type="date"
                           id="tanggal"
                           name="tanggal"
                           class="form-control @error('tanggal') is-invalid @enderror"
                           value="{{ old('tanggal', $attendance->tanggal) }}"
                           required>

                    @error('tanggal')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Status Kehadiran <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="hadir" {{ old('status', $attendance->status) == 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="izin" {{ old('status', $attendance->status) == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ old('status', $attendance->status) == 'sakit' ? 'selected' : '' }}>Sakit</option>
                    </select>

                    @error('status')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea id="keterangan"
                          name="keterangan"
                          class="form-control @error('keterangan') is-invalid @enderror"
                          rows="3">{{ old('keterangan', $attendance->keterangan) }}</textarea>

                @error('keterangan')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.attendances.index') }}" class="ek-btn ek-btn-secondary">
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
