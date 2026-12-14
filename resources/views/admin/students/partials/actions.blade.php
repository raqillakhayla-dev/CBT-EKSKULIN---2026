<div class="ek-table-actions">
    <a href="{{ route('admin.students.edit', $student->id) }}"
       class="ek-btn ek-btn-teal ek-btn-sm">
        <i class="fa-solid fa-pen-to-square"></i>
        <span>Ubah</span>
    </a>

    <form action="{{ route('admin.students.destroy', $student->id) }}"
          method="POST"
          class="d-inline"
          data-confirm="Yakin ingin menghapus data siswa {{ $student->nama }}?"
          data-confirm-title="Hapus Data Siswa"
          data-confirm-button="Ya, Hapus">
        @csrf
        @method('DELETE')

        <button type="submit" class="ek-btn ek-btn-danger ek-btn-sm">
            <i class="fa-solid fa-trash-can"></i>
            <span>Hapus</span>
        </button>
    </form>
</div>
