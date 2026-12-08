# BUKU PANDUAN PENGGUNAAN APLIKASI (MANUAL BOOK)
## EKSKULIN — Sistem Informasi Absensi & Validasi Kehadiran Ekstrakurikuler

---

## DAFTAR ISI

1. [BAB I — Pendahuluan](#bab-i--pendahuluan)
   - 1.1 Tentang Aplikasi Ekskulin
   - 1.2 Tujuan Penyusunan Manual Book
   - 1.3 Peran Pengguna (Role) & Hak Akses
   - 1.4 Alur Kerja Sistem (Workflow)
2. [BAB II — Memulai Aplikasi (Login & Logout)](#bab-ii--memulai-aplikasi-login--logout)
   - 2.1 Mengakses Halaman Login
   - 2.2 Cara Masuk (Login)
   - 2.3 Akun Bawaan Administrator
   - 2.4 Cara Keluar (Logout)
3. [BAB III — Panduan Pengguna: Admin](#bab-iii--panduan-pengguna-admin)
   - 3.1 Dashboard Admin
   - 3.2 Mengelola Data Pengguna & Role
   - 3.3 Mengelola Data Kelas
   - 3.4 Mengelola Data Ekstrakurikuler
   - 3.5 Mengelola Data Siswa & Keanggotaan Ekskul
   - 3.6 Rekap Kehadiran
   - 3.7 Riwayat Validasi Kehadiran & Export Excel
4. [BAB IV — Panduan Pengguna: Guru Ekskul (Pembina)](#bab-iv--panduan-pengguna-guru-ekskul-pembina)
   - 4.1 Dashboard Guru Ekskul
   - 4.2 Memilih Ekstrakurikuler & Tanggal Kegiatan
   - 4.3 Mencatat Kehadiran Siswa (Hadir / Tidak Hadir)
   - 4.4 Pencatatan & Validasi Langsung (Multi-Role)
5. [BAB V — Panduan Pengguna: Wali Kelas](#bab-v--panduan-pengguna-wali-kelas)
   - 5.1 Dashboard Wali Kelas
   - 5.2 Validasi Ketidakhadiran Siswa
   - 5.3 Riwayat Validasi Wali Kelas
   - 5.4 Navigasi Pengguna Multi-Role (Guru Ekskul + Wali Kelas)
6. [BAB VI — Pemecahan Masalah (FAQ)](#bab-vi--pemecahan-masalah-faq)

---

## BAB I — PENDAHULUAN

### 1.1 Tentang Aplikasi Ekskulin
**Ekskulin** adalah aplikasi web berbasis Laravel untuk mengelola data kegiatan ekstrakurikuler sekolah, pencatatan absensi harian siswa oleh Pembina/Guru Ekskul, serta proses validasi ketidakhadiran siswa oleh Wali Kelas hingga rekapitulasi dan ekspor laporan Excel oleh Admin.

### 1.2 Tujuan Penyusunan Manual Book
Buku panduan ini disusun sebagai acuan operasional bagi seluruh pengguna aplikasi Ekskulin (**Admin**, **Guru Ekskul**, dan **Wali Kelas**) agar dapat mengoperasikan setiap fitur aplikasi secara tepat, konsisten, dan sesuai alur kerja yang berlaku.

### 1.3 Peran Pengguna (Role) & Hak Akses
Aplikasi Ekskulin membagi hak akses ke dalam 3 (tiga) peran utama. Satu akun pengguna dapat memiliki lebih dari satu peran (misalnya sekaligus menjadi **Guru Ekskul** dan **Wali Kelas**).

| Role | Kode Role | Portal | Tanggung Jawab Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | Portal Admin | Mengelola data master (Siswa, Kelas, Ekstrakurikuler, Pengguna & Role), rekap kehadiran, riwayat validasi, dan ekspor laporan Excel. |
| **Guru Ekskul** | `guru_eksku` | Portal Pembina | Mencatat absensi harian (`Hadir` / `Tidak Hadir`) peserta ekstrakurikuler yang diampu. |
| **Wali Kelas** | `wali_kelas` | Portal Wali Kelas | Memantau keaktifan ekskul siswa perwalian dan memvalidasi ketidakhadiran siswa (`Sakit`, `Izin`, atau `Tolak`). |

### 1.4 Alur Kerja Sistem (Workflow)

```mermaid
flowchart LR
    A["1. Admin Setup Data<br/>(User, Kelas, Ekskul, Siswa)"] --> B["2. Guru Ekskul<br/>Catat Absensi Harian"]
    B -->|Status: Hadir| C["Otomatis Disetujui<br/>(Tercatat di Riwayat)"]
    B -->|Status: Tidak Hadir| D["Status Validasi: Menunggu<br/>Konfirmasi Wali Kelas"]
    D --> E["3. Wali Kelas<br/>Validasi Ketidakhadiran"]
    E -->|Setujui: Sakit / Izin| C
    E -->|Tolak: Alfa / Tidak Hadir| C
    C --> F["4. Admin<br/>Pantau Rekap & Export Excel"]
```

---

## BAB II — MEMULAI APLIKASI (LOGIN & LOGOUT)

### 2.1 Mengakses Halaman Login
1. Buka peramban (*browser*) seperti Google Chrome, Microsoft Edge, atau Safari.
2. Masukkan alamat URL aplikasi Ekskulin (saat mengakses alamat utama `/`, sistem otomatis mengarahkan ke `/login`).

### 2.2 Cara Masuk (Login)
1. Pada halaman **Login — Ekskulin**, masukkan **Email** yang terdaftar.
2. Masukkan **Password** akun Anda.
3. Klik tombol **Masuk**.
4. Sistem akan mengarahkan Anda ke portal sesuai peran akun:
   - Role **Admin** → `/admin/dashboard`
   - Role **Guru Ekskul** → `/guru/dashboard`
   - Role **Wali Kelas** → `/wali-kelas/dashboard`

> [!NOTE]
> Jika muncul pesan *"Akun belum memiliki role"* atau *"Email atau password salah"*, hubungi Administrator untuk memeriksa status akun dan penugasan role Anda.

### 2.3 Akun Bawaan Administrator
Untuk penggunaan awal (setelah menjalankan seeder database), akun Administrator bawaan adalah:
- **Email**: `admin@ekskulin.test`
- **Username**: `admin`
- **Password**: `Admin12345`

> [!IMPORTANT]
> Segera ubah kata sandi akun bawaan melalui menu **Data Pengguna & Role** setelah berhasil masuk untuk menjaga keamanan sistem.

### 2.4 Cara Keluar (Logout)
1. Arahkan kursor ke bagian paling bawah pada menu navigasi kiri (*sidebar*).
2. Klik tombol **Keluar**.
3. Sesi Anda akan diakhiri dan halaman kembali ke tampilan Login.

---

## BAB III — PANDUAN PENGGUNA: ADMIN

Admin bertugas menyiapkan seluruh data induk sebelum Guru Ekskul dan Wali Kelas dapat menjalankan proses absensi dan validasi.

> [!TIP]
> **Urutan Pengisian Data Awal yang Disarankan:**
> 1. **Data Pengguna & Role** (buat akun Guru Ekskul dan Wali Kelas)
> 2. **Data Kelas** (hubungkan dengan Wali Kelas)
> 3. **Data Ekstrakurikuler** (hubungkan dengan Guru Ekskul / Pembina)
> 4. **Data Siswa** (hubungkan siswa ke Kelas dan Ekstrakurikuler)

### 3.1 Dashboard Admin
Menu **Dashboard** (`/admin/dashboard`) menampilkan ringkasan statistik sistem secara langsung:
- **Total Siswa**: Jumlah seluruh siswa terdaftar.
- **Total Guru**: Jumlah akun unik yang memiliki role `guru_eksku` atau `wali_kelas`.
- **Total Ekstrakurikuler**: Jumlah ekstrakurikuler aktif.
- **Total Kehadiran**: Total seluruh catatan absensi yang masuk.
- Tersedia tombol pintasan **Tambah Siswa** serta tautan cepat menuju masing-masing modul pengelolaan data.

### 3.2 Mengelola Data Pengguna & Role
Menu: **Data Pengguna & Role** (`/admin/users`)

1. **Melihat Daftar Pengguna**: Tabel menampilkan daftar akun beserta role yang dimiliki (10 data per halaman).
2. **Menambah Pengguna Baru**:
   - Klik tombol tambah pengguna (`/admin/users/create`).
   - Isi **Nama**, **Username** (harus unik), **Email** (harus unik), dan **Password** (minimal 8 karakter).
   - Centang minimal 1 **Role**: `Admin`, `Guru Ekskul`, atau `Wali Kelas` (boleh memilih lebih dari satu).
   - Klik **Simpan**.
3. **Mengubah Pengguna**:
   - Klik tombol **Edit** pada baris pengguna yang ingin diubah.
   - Kosongkan kolom **Password** jika tidak ingin mengubah kata sandi.
   - Sesuaikan pilihan **Role** sesuai kebutuhan, lalu simpan.
4. **Menghapus Pengguna**:
   - Klik tombol **Hapus** pada baris pengguna.
   - *Catatan*: Sistem mencegah penghapusan akun yang sedang Anda gunakan untuk login saat ini.

### 3.3 Mengelola Data Kelas
Menu: **Data Kelas** (`/admin/classes`)

1. **Melihat Daftar Kelas**: Menampilkan nama kelas, angkatan, wali kelas yang bertugas, dan jumlah siswa di setiap kelas.
2. **Menambah / Mengubah Kelas**:
   - Isi **Nama Kelas** (contoh: `X PPLG 1`), **Angkatan**, dan pilih **Wali Kelas** (opsional, hanya menampilkan akun ber-role `Wali Kelas`).
   - Klik **Simpan**.
3. **Menghapus Kelas**:
   - Kelas hanya dapat dihapus apabila sudah tidak memiliki siswa di dalamnya.

### 3.4 Mengelola Data Ekstrakurikuler
Menu: **Data Ekstrakurikuler** (`/admin/extracurriculars`)

1. **Menambah / Mengubah Ekstrakurikuler**:
   - Isi **Nama Ekskul**.
   - Pilih **Pembina / Guru Ekskul** (wajib dipilih dari pengguna ber-role `Guru Ekskul`).
   - Pilih **Hari** pelaksanaan (`Senin` sampai `Minggu`).
   - Isi **Deskripsi** kegiatan (opsional).
   - Klik **Simpan**.
2. **Menghapus Ekstrakurikuler**: Klik tombol **Hapus** pada baris ekstrakurikuler yang diinginkan.

### 3.5 Mengelola Data Siswa & Keanggotaan Ekskul
Menu: **Data Siswa** (`/admin/students`)

1. **Menyaring Data Siswa**: Gunakan filter **Angkatan** untuk menampilkan siswa pada angkatan tertentu.
2. **Menambah / Mengubah Siswa**:
   - Isi **NIS** (wajib dan unik), **Nama Siswa**, dan pilih **Kelas**.
   - Pilih satu atau lebih **Ekstrakurikuler** yang diikuti oleh siswa tersebut.
   - Klik **Simpan**. Siswa yang sudah didaftarkan ke ekstrakurikuler akan otomatis muncul di daftar absensi Guru Ekskul terkait.
3. **Menghapus Siswa**: Klik tombol **Hapus** pada data siswa yang bersangkutan.

### 3.6 Rekap Kehadiran
Menu: **Rekap Kehadiran** (`/admin/attendances`)

1. **Memantau & Memfilter Rekap**:
   - Gunakan **Filter Status Validasi** (`Semua Status`, `Menunggu`, `Disetujui`, atau `Ditolak`) lalu klik **Filter**.
   - Klik **Reset** untuk menampilkan kembali semua data.
2. **Menambah / Mengubah Absensi Manual**:
   - Klik **Tambah Absensi** (`/admin/attendances/create`) atau tombol **Edit** pada data absensi.
   - Pilih **Siswa**, **Ekstrakurikuler**, **Tanggal**, **Status** (`Hadir`, `Izin`, `Sakit`), dan **Keterangan** (opsional).
   - Klik **Simpan**.
3. **Menghapus Data Absensi**: Klik tombol **Hapus** pada baris data yang ingin dihapus.

### 3.7 Riwayat Validasi Kehadiran & Export Excel
Menu: **Riwayat Kehadiran** (`/admin/validations/history`)

Halaman ini menampilkan seluruh catatan kehadiran yang telah berstatus final (`Disetujui` atau `Ditolak`), lengkap dengan nama siswa, ekstrakurikuler, tanggal, status kehadiran, hasil validasi, nama validator, dan waktu validasi.

1. **Pencarian & Filter**:
   - Ketik pada kolom pencarian untuk mencari berdasarkan **Nama Siswa**, **NIS**, **Ekstrakurikuler**, atau **Validator**.
   - Pilih filter **Status Kehadiran** (`Hadir`, `Izin`, `Sakit`, `Tidak Hadir`) dan/atau **Hasil Validasi** (`Disetujui`, `Ditolak`).
   - Klik **Reset** untuk menghapus filter.
2. **Export Excel (`.xlsx`)**:
   - Klik tombol **Export Excel** di pojok kanan atas halaman.
   - Sistem akan mengunduh file bernama `Riwayat_Kehadiran_Ekskulin.xlsx` yang datanya otomatis mengikuti filter & pencarian yang sedang Anda aktifkan.
   - Kolom pada file Excel mencakup: `No`, `NIS`, `Nama Siswa`, `Kelas`, `Ekstrakurikuler`, `Tanggal Kehadiran`, `Status Kehadiran`, `Hasil Validasi`, `Validator`, dan `Waktu Validasi`.

---

## BAB IV — PANDUAN PENGGUNA: GURU EKSKUL (PEMBINA)

### 4.1 Dashboard Guru Ekskul
Setelah login sebagai Guru Ekskul, Anda akan masuk ke **Dashboard Guru Ekskul** (`/guru/dashboard`). Halaman ini menampilkan:
- Ringkasan statistik kehadiran peserta pada ekstrakurikuler dan tanggal yang dipilih (**Total Peserta**, **Hadir**, **Tidak Hadir**, **Belum Absen**).
- Panduan singkat prosedur absensi.
- Daftar siswa anggota ekstrakurikuler beserta status absensinya.

### 4.2 Memilih Ekstrakurikuler & Tanggal Kegiatan
1. Pilih nama ekstrakurikuler yang Anda ampu pada dropdown **Ekstrakurikuler** (jika Anda membina lebih dari satu ekskul).
2. Pilih **Tanggal** kegiatan (secara bawaan terisi tanggal hari ini).
3. Anda juga dapat memfilter tampilan daftar siswa berdasarkan **Kelas** agar lebih mudah saat melakukan presensi.

### 4.3 Mencatat Kehadiran Siswa (Hadir / Tidak Hadir)
Untuk setiap siswa yang belum diabsen pada tanggal tersebut:
1. **Jika siswa hadir**: Klik tombol **Hadir**.
   - Sistem langsung menyimpan status `Hadir` dengan status validasi `Disetujui`, dan mencatat Anda sebagai validator.
2. **Jika siswa tidak hadir**: Klik tombol **Tidak Hadir**.
   - Sistem menyimpan status `Tidak Hadir` dengan status validasi `Menunggu`.
   - Data ketidakhadiran tersebut akan otomatis masuk ke antrean validasi **Wali Kelas** siswa yang bersangkutan.

> [!IMPORTANT]
> Setiap siswa hanya dapat dicatat absensinya **1 (satu) kali** per ekstrakurikuler pada tanggal yang sama. Jika sudah tercatat, sistem akan menampilkan pemberitahuan *"Absensi siswa sudah tercatat"*.

### 4.4 Pencatatan & Validasi Langsung (Multi-Role)
Apabila Anda memiliki peran ganda (**Guru Ekskul** sekaligus **Wali Kelas**) dan siswa yang Anda absen merupakan **anak wali di kelas Anda sendiri**, maka saat memilih **Tidak Hadir**, Anda dapat langsung menetapkan hasil validasi (`Sakit`, `Izin`, atau `Ditolak`) tanpa harus berpindah ke halaman Wali Kelas.

---

## BAB V — PANDUAN PENGGUNA: WALI KELAS

### 5.1 Dashboard Wali Kelas
Menu **Dashboard Wali Kelas** (`/wali-kelas/dashboard`) menampilkan ringkasan seluruh siswa dari kelas yang Anda ampu:
- **5 Kartu Statistik Anak Wali**:
  1. **Total Murid**
  2. **Total Izin**
  3. **Total Sakit**
  4. **Total Alfa** (`Tidak Hadir`)
  5. **Total Hadir**
- **Tabel Murid Kelas Aktif Ekstrakurikuler**: Menampilkan daftar anak wali yang mengikuti ekstrakurikuler (lengkap dengan nama ekskul dan pembinanya). Gunakan filter **Ekstrakurikuler** atau kolom pencarian **NIS / Nama** untuk mencari siswa tertentu.
- Tombol pintasan **Buka Antrean Validasi** di bagian atas halaman.

### 5.2 Validasi Ketidakhadiran Siswa
Menu: **Validasi Kehadiran** (`/wali-kelas/validations`)

Halaman ini menampilkan seluruh laporan ketidakhadiran (`Tidak Hadir`, `Sakit`, `Izin`) dari siswa di kelas Anda pada **semua ekstrakurikuler** yang mereka ikuti.

1. Periksa data siswa, ekstrakurikuler, dan tanggal ketidakhadiran pada tabel antrean.
2. **Untuk Menyetujui Keterangan (Sakit / Izin)**:
   - Pilih status keterangan pada dropdown: **Sakit** atau **Izin**.
   - Klik tombol **Setujui / Simpan**. Status validasi akan berubah menjadi `Disetujui`.
3. **Untuk Menolak Keterangan (Alfa)**:
   - Klik tombol **Tolak**. Status kehadiran akan ditetapkan menjadi `Tidak Hadir` dan status validasi menjadi `Ditolak`.

### 5.3 Riwayat Validasi Wali Kelas
Menu: **Riwayat Validasi** (`/wali-kelas/validations/history`)

Menampilkan daftar seluruh ketidakhadiran anak wali Anda yang telah selesai divalidasi (`Disetujui` atau `Ditolak`), diurutkan dari waktu validasi terbaru, beserta nama validator dan waktu validasinya.

### 5.4 Navigasi Pengguna Multi-Role (Guru Ekskul + Wali Kelas)
Jika akun Anda memiliki dua peran sekaligus (`Guru Ekskul` dan `Wali Kelas`):
- Pada sidebar kiri akan muncul dua kelompok menu sekaligus: **Guru Ekskul** (*Dashboard Guru Ekskul*) dan **Wali Kelas** (*Dashboard Wali Kelas*, *Validasi Kehadiran*, *Riwayat Validasi*).
- Anda dapat berpindah antar portal kapan saja melalui sidebar tanpa perlu logout terlebih dahulu.

---

## BAB VI — PEMECAHAN MASALAH (FAQ)

| Masalah yang Ditemui | Penyebab Umum | Solusi |
| :--- | :--- | :--- |
| Muncul pesan *"Kamu tidak memiliki akses"* (403) | Akun tidak memiliki role yang sesuai untuk halaman tersebut, atau Guru mencoba mengabsen siswa dari ekskul/kelas yang bukan ampuannya. | Periksa kembali role akun di menu **Data Pengguna & Role** (hubungi Admin). |
| Nama siswa tidak muncul di absensi Guru Ekskul | Siswa belum didaftarkan sebagai anggota ekstrakurikuler tersebut. | Minta Admin mengedit data siswa di menu **Data Siswa** dan mencentang ekstrakurikuler terkait. |
| Wali Kelas tidak melihat data anak walinya | Akun Wali Kelas belum dihubungkan ke data kelas di menu **Data Kelas**. | Minta Admin membuka menu **Data Kelas**, edit kelas terkait, dan pilih nama Wali Kelas yang sesuai. |
| Kelas tidak bisa dihapus oleh Admin | Masih terdapat data siswa yang terdaftar di kelas tersebut. | Pindahkan atau hapus siswa dari kelas tersebut terlebih dahulu sebelum menghapus kelas. |
| File Excel hasil ekspor kosong / tidak sesuai | Filter pencarian atau status validasi di halaman **Riwayat Kehadiran** masih aktif. | Klik tombol **Reset** pada filter terlebih dahulu, lalu klik **Export Excel** kembali. |
