@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show ek-alert" role="alert">
        <i class="fa-solid fa-circle-check mt-1"></i>
        <div class="flex-grow-1">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show ek-alert" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-1"></i>
        <div class="flex-grow-1">{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div class="alert alert-danger alert-dismissible fade show ek-alert" role="alert">
        <i class="fa-solid fa-triangle-exclamation mt-1"></i>
        <div class="flex-grow-1">
            <strong class="d-block mb-1">Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
