@extends('layouts.app')

@section('page-title', 'Tambah Pengguna')

@section('content')
<div class="ek-page">

    <a href="{{ route('admin.users.index') }}" class="ek-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Kembali ke Data Pengguna</span>
    </a>

    <div class="ek-page-header">
        <div>
            <h2 class="ek-page-title">Tambah Data Pengguna</h2>
            <p class="ek-page-subtitle">Buat akun baru dan tentukan satu atau lebih role akses.</p>
        </div>
    </div>

    <div class="ek-form-card">
        <h3 class="ek-form-section-title">Form Data Pengguna</h3>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Nama Pengguna <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           required>

                    @error('name')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text"
                           id="username"
                           name="username"
                           class="form-control @error('username') is-invalid @enderror"
                           value="{{ old('username') }}"
                           placeholder="Contoh: budi.santoso"
                           required>

                    @error('username')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="nama@sekolah.sch.id"
                           required>

                    @error('email')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter"
                           required>

                    @error('password')
                        <div class="ek-field-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Role Pengguna <span class="text-danger">*</span></label>
                <p class="text-muted small mb-2">Kamu dapat memilih lebih dari satu role untuk satu akun.</p>

                @php
                    $selectedRoles = old('roles', []);
                @endphp

                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="ek-check-card mb-0" for="roleAdmin">
                            <input type="checkbox"
                                   name="roles[]"
                                   value="admin"
                                   class="form-check-input"
                                   id="roleAdmin"
                                   @checked(in_array('admin', $selectedRoles))>
                            <span class="form-check-label">Admin</span>
                        </label>
                    </div>

                    <div class="col-md-4">
                        <label class="ek-check-card mb-0" for="roleGuru">
                            <input type="checkbox"
                                   name="roles[]"
                                   value="guru_eksku"
                                   class="form-check-input"
                                   id="roleGuru"
                                   @checked(in_array('guru_eksku', $selectedRoles))>
                            <span class="form-check-label">Guru Ekskul</span>
                        </label>
                    </div>

                    <div class="col-md-4">
                        <label class="ek-check-card mb-0" for="roleWali">
                            <input type="checkbox"
                                   name="roles[]"
                                   value="wali_kelas"
                                   class="form-check-input"
                                   id="roleWali"
                                   @checked(in_array('wali_kelas', $selectedRoles))>
                            <span class="form-check-label">Wali Kelas</span>
                        </label>
                    </div>
                </div>

                @error('roles')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror

                @error('roles.*')
                    <div class="ek-field-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $message }}</span>
                    </div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('admin.users.index') }}" class="ek-btn ek-btn-secondary">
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
