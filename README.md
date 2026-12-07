# SPK MOORA — Sistem Pendukung Keputusan Pemilihan Mobil

Aplikasi web PHP native (tanpa framework) untuk membantu pemilihan mobil terbaik menggunakan metode **MOORA** (*Multiobjective Optimization on the Basis of Ratio Analysis*).

Fitur utama:

- Manajemen data mobil, jenis mobil, dan kriteria (bobot + jenis `benefit`/`cost`).
- Perhitungan MOORA otomatis dengan 7 kriteria (K1–K7) dan penyimpanan riwayat perhitungan.
- Ambang konversi K5–K7 dapat diatur lewat halaman web: global oleh admin, dengan override per pengguna.
- Tampilan hasil, peringkat, dan detail tahapan normalisasi.
- Peran pengguna: **admin** (mengelola data & melihat audit) dan **pengguna** (mengelola data sendiri & menghitung).
- CSRF protection, password hash bcrypt, penguncian akun setelah gagal login, cookie "ingat saya", dan audit log.

---

## 1. Persyaratan

- XAMPP (atau web server lain) dengan **PHP 7.4+** dan ekstensi **PDO MySQL**.
- **MySQL / MariaDB** yang sudah berjalan.
- Browser modern.

## 2. Instalasi

1. Pastikan folder aplikasi berada di dalam `htdocs`, misalnya `C:\xampp\htdocs\spk-moora-native`.
2. Jalankan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. (Opsional) Sesuaikan koneksi database di `config.php`:

   ```php
   define('DB_HOST', '127.0.0.1');
   define('DB_NAME', 'spk_moora');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. Buka di browser:

   ```
   http://localhost/spk-moora-native/install.php
   ```

   Halaman ini akan membuat database `spk_moora`, seluruh tabel, kolom keamanan, akun awal, kriteria, dan data contoh.

5. Setelah instalasi selesai, klik **Buka aplikasi** atau kunjungi:

   ```
   http://localhost/spk-moora-native/index.php
   ```

> `install.php` aman dijalankan ulang untuk memperbarui struktur/migrasi. Kata sandi dan peran pengguna yang sudah ada **tidak ditimpa**.

### Akun demo (local)

| Peran     | Email                 | Kata sandi |
|-----------|-----------------------|------------|
| Admin     | `admin@spk.test`      | `password` |
| Pengguna  | `pengguna@spk.test`   | `password` |

Kredensial ini hanya untuk pengembangan. **Ganti kata sandi** sebelum aplikasi dipakai secara nyata.

---

## 3. Cara penggunaan

### 3.1 Rute / URL

Aplikasi memakai satu entry point dengan parameter `r`:

```
index.php?r=<nama-rute>[&parameter=...]
```

Contoh: `index.php?r=home`, `index.php?r=login`, `index.php?r=admin/kriteria`, `index.php?r=saya/perhitungan`.

### 3.2 Pengunjung (publik)

- `home` — halaman utama.
- `tentang` — penjelasan aplikasi & metode.
- `hasil` / `hasil/show` — melihat hasil perhitungan terakhir dan detailnya.
- `mobil/show` — detail sebuah alternatif mobil.
- `login` / `register` — masuk atau mendaftar.

### 3.3 Admin

Masuk dengan akun admin, lalu:

1. **Jenis Mobil** (`admin/jenis-mobil`) — tambah/edit/hapus kategori (Sedan, SUV, MPV, Hatchback).
2. **Mobil** (`admin/mobil`) — kelola seluruh data alternatif mobil beserta nilai kriteria K1–K7.
3. **Kriteria** (`admin/kriteria`) — atur nama, jenis (`benefit`/`cost`), dan bobot kriteria. Total bobot disarankan = 1.
4. **Range Kriteria** (`admin/range-kriteria`) — ubah ambang konversi K5–K7 secara global; nilai K5–K7 semua mobil dihitung ulang otomatis.
5. **Perhitungan** (`admin/perhitungan`) — jalankan perhitungan MOORA untuk data mobil publik.
6. **Riwayat** (`admin/riwayat`) — lihat hasil perhitungan yang pernah dijalankan.
7. **Pengguna** (`admin/pengguna`) — kelola akun & peran.
8. **Audit** (`admin/audit`) — lihat jejak aktivitas (login, perubahan data, perhitungan, error).

### 3.4 Pengguna

1. Daftar/masuk, lalu buka **Dashboard** (`saya`).
2. **Mobil Saya** (`saya/mobil`) — tambah/edit/hapus data mobil milik sendiri; kode alternatif wajib berpolakan `[A-Z]##` (mis. `A01`).
3. **Range Kriteria** (`saya/range-kriteria`) — atur ambang konversi K5–K7 sendiri atau kembali ke range global.
4. **Perhitungan** (`saya/perhitungan`) — jalankan MOORA untuk data mobil Anda.
5. **Hasil** (`saya/hasil`) — lihat peringkat dan detail perhitungan.
6. **Riwayat** (`saya/riwayat`) — arsip perhitungan sebelumnya.

> Data mobil publik (`user_id = NULL`) dan data mobil pengguna dipisah. Perhitungan admin memakai data publik; perhitungan pengguna hanya memakai data miliknya sendiri.

---

## 4. Cara kerja metode MOORA

Untuk setiap kriteria ke-`i` (i = 1..7):

1. **Normalisasi**: bagi setiap nilai `n_i` dengan akar jumlah kuadrat semua nilai pada kriteria tersebut:

   ```
   denominator_i = sqrt( Σ n_i² )
   r_ij = n_i / denominator_i
   ```

2. **Nilai preferensi**:

   ```
   Yi = Σ (bobot benefit × r_ij) − Σ (bobot cost × r_ij)
   ```

3. Alternatif diurutkan dari **Yi terbesar** (peringkat 1 = terbaik).

Nilai K1–K4 diambil langsung dari data mobil (harga, tahun produksi, kapasitas mesin, kapasitas penumpang). Nilai K5–K7 dihitung otomatis oleh `hitungNilaiKriteria()` di `nilai_kriteria.php` dari jarak tempuh, tahun produksi, dan status asuransi. Ambang konversinya tidak hardcode: dibaca dari tabel `range_kriteria` (baris `user_id = NULL` untuk global, baris per pengguna sebagai override). Setiap perubahan range langsung menghitung ulang `n5`–`n7` mobil yang bersangkutan, tanpa mengubah riwayat perhitungan lama.

Setiap perhitungan menyimpan `input_hash` dan `input_snapshot` (data + tahapan normalisasi) di tabel `calculation_run`, sehingga detail perhitungan lama tetap bisa dilihat.

---

## 5. Struktur file

```
spk-moora-native/
├── index.php              # Router / entry point
├── install.php            # Instalasi & migrasi database
├── config.php             # Konfigurasi koneksi database & timezone
├── db.php                 # Helper PDO (all, one, run, insertRow, ...)
├── helpers.php            # Auth, CSRF, session, audit, validasi, URL helper
├── moora.php              # Logika perhitungan MOORA & riwayat
├── nilai_kriteria.php     # Perhitungan otomatis nilai K5–K7
├── css/
│   └── style.css          # Gaya tambahan
├── templates/             # Layout & partial (head, alert, form mobil, ...)
├── pages/                 # Halaman per rute (auth, admin, pengguna, hasil, ...)
└── README.md              # Dokumentasi ini
```

---

## 6. Konfigurasi & keamanan

- Zona waktu diatur ke `Asia/Jakarta` di `config.php`.
- Semua form POST dilindungi token CSRF (`csrfField()` / `verifyCsrf()`).
- Cookie session menggunakan `HttpOnly`, `SameSite=Lax`, dan `Secure` saat HTTPS.
- Kata sandi disimpan dengan `password_hash()` (bcrypt).
- Login gagal berulang akan mengunci akun sementara (`failed_login_count`, `locked_until`).
- Aktivitas penting dicatat ke tabel `audit_log`.

## 7. Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Halaman error "Database belum siap" | Pastikan MySQL aktif, cek `config.php`, lalu jalankan `install.php`. |
| `404 Halaman tidak ditemukan` | Parameter `r` tidak ditemukan di daftar rute `index.php`. |
| Form ditolak / "CSRF invalid" | Muat ulang halaman agar token CSRF baru, lalu kirim lagi. |
| Tidak bisa masuk | Gunakan akun demo di atas atau daftar akun baru; periksa akun tidak terkunci. |
| Hasil tidak berubah | Jalankan perhitungan ulang dari menu **Perhitungan** setelah mengubah data/bobot. |
