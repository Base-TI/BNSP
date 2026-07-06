# Sistem Pendaftaran Beasiswa Online (Versi PHP)

Aplikasi web sederhana untuk pendaftaran beasiswa kampus berbasis IPK
terakhir mahasiswa, dibangun dengan **PHP native** (tanpa framework),
HTML, CSS, dan JavaScript (AJAX / `fetch`).

## 1. Struktur Folder

```
beasiswa-php/
├── index.php               # Halaman utama (3 menu: Pilihan Beasiswa, Daftar, Hasil)
├── includes/
│   ├── config.php          # Konstanta: IPK minimal, IPK simulasi, daftar jenis beasiswa
│   └── functions.php       # Pipeline logika bisnis (validasi, cek IPK, simpan data)
├── api/
│   ├── ipk.php             # GET  -> ambil IPK otomatis dari "sistem" + status kelayakan
│   ├── beasiswa.php        # GET  -> daftar jenis beasiswa & syaratnya
│   ├── daftar.php          # POST -> pipeline pendaftaran lengkap (validasi -> simpan)
│   └── hasil.php           # GET  -> seluruh data pendaftaran yang tersimpan
├── assets/
│   ├── style.css           # Styling halaman
│   └── app.js              # Logika front-end: tab, validasi, AJAX ke folder api/
└── data/
    ├── registrations.json  # Media penyimpan data pendaftaran (dibuat otomatis)
    └── uploads/             # Media penyimpan berkas syarat yang diunggah (dibuat otomatis)
```

## 2. Alur Kerja (Pipeline) Pendaftaran

1. **`ambilIpkOtomatis()`** — IPK **tidak diinput manual**, melainkan diambil
   dari konstanta `IPK_SIMULASI` di `includes/config.php` (simulasi data dari
   Sistem Informasi Akademik).
2. **`validasiInput()`** — Memvalidasi Nama, format Email, No HP (harus
   angka), dan Semester (harus 1–8).
3. **`cekKelayakanIpk()`** — Jika IPK **< 3.00**, elemen Pilihan Beasiswa,
   Upload Berkas, dan tombol Daftar otomatis **nonaktif**. Jika IPK **≥ 3.00**,
   elemen tersebut **aktif** dan fokus (cursor) otomatis pindah ke dropdown
   Pilihan Beasiswa.
4. **`validasiLanjutan()`** — Memastikan jenis beasiswa dipilih dan berkas
   syarat diunggah.
5. **`simpanBerkasUpload()`** — Menyimpan berkas fisik ke folder
   `data/uploads/`.
6. **`simpanRegistrasi()`** — Menuliskan satu record baru ke
   `data/registrations.json`, lengkap dengan elemen **`status_ajuan`**
   berisi **"Belum Diverifikasi"**.

Data pendaftaran bersifat **persisten** (tersimpan di berkas), bukan hanya
di memori, sehingga tetap ada setelah server di-restart.

## 3. Cara Menjalankan

Cukup butuh **PHP** terpasang di komputer (tidak perlu XAMPP/Apache/MySQL
karena tidak memakai database — data disimpan di berkas JSON).

```bash
cd beasiswa-php
php -S localhost:8000
```

Lalu buka browser ke: `http://localhost:8000`

> Jika kampus/dosen mengharuskan stack XAMPP (Apache + MySQL), folder ini
> tetap bisa langsung diletakkan di `htdocs/` XAMPP dan dibuka lewat
> `http://localhost/beasiswa-php/` — PHP native ini kompatibel dengan
> Apache tanpa perubahan kode, hanya modul MySQL tidak dipakai karena
> penyimpanan menggunakan berkas JSON.

## 4. Mengubah Skenario IPK (untuk testing)

Buka `includes/config.php`, ubah baris:

```php
define('IPK_SIMULASI', 3.4);   // Ubah ke 2.9 untuk simulasi skenario ditolak
```

- `IPK_SIMULASI = 3.4` → pendaftaran **lolos**, form Pilihan Beasiswa aktif.
- `IPK_SIMULASI = 2.9` → pendaftaran **ditolak**, seluruh elemen lanjutan nonaktif.

## 5. Endpoint API

| Method | Endpoint          | Fungsi                                             |
|--------|-------------------|-----------------------------------------------------|
| GET    | `api/ipk.php`     | Ambil IPK otomatis + status kelayakan               |
| GET    | `api/beasiswa.php`| Daftar jenis beasiswa & syarat                      |
| POST   | `api/daftar.php`  | Kirim pendaftaran (multipart/form-data)             |
| GET    | `api/hasil.php`   | Ambil seluruh data pendaftaran yang tersimpan       |

## 6. Catatan Standar Kode

- Setiap file memiliki header komentar berisi deskripsi, *initial state*,
  *final state*, *author*, dan versi (sesuai *coding guidelines*).
- Setiap tahap pipeline dipisah menjadi fungsi tersendiri (pemrograman
  terstruktur) agar mudah dibaca dan diuji.
- Validasi dan error handling dilakukan di setiap tahap sebelum data
  disimpan.
