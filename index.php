<?php
/**
 * File        : index.php
 * Deskripsi   : Halaman utama Sistem Pendaftaran Beasiswa Online.
 *               Terdiri dari 3 menu sesuai ketentuan poin 1:
 *                 a. Pilihan Beasiswa & syarat
 *                 b. Form Daftar Beasiswa
 *                 c. View Hasil Beasiswa yang telah didaftarkan
 * Initial State : Belum ada tampilan; hanya struktur HTML kosong.
 * Final State   : Halaman utama tampil dengan 3 tab yang dikendalikan oleh
 *                 assets/app.js melalui pemanggilan endpoint di folder api/.
 * Author        : Web Developer Team
 * Versi         : 1.0.0 (2026-07-04)
 */
require_once __DIR__ . '/includes/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Pendaftaran Beasiswa Online</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<header class="app-header">
    <h1>🎓 Sistem Pendaftaran Beasiswa Online</h1>
    <p>Kampus Digital &mdash; Pendaftaran berbasis IPK terakhir</p>
</header>

<nav class="tabs">
    <button class="tab-btn active" data-tab="tab-beasiswa">1. Pilihan Beasiswa</button>
    <button class="tab-btn" data-tab="tab-daftar">2. Daftar Beasiswa</button>
    <button class="tab-btn" data-tab="tab-hasil">3. View Hasil</button>
</nav>

<main class="container">

    <!-- ===================== TAB 1: PILIHAN BEASISWA ===================== -->
    <section id="tab-beasiswa" class="tab-content active">
        <h2>Jenis Pilihan Beasiswa &amp; Ketentuan Syarat</h2>
        <div id="daftar-jenis-beasiswa" class="card-grid">
            <p class="loading">Memuat data jenis beasiswa...</p>
        </div>
    </section>

    <!-- ===================== TAB 2: FORM DAFTAR ===================== -->
    <section id="tab-daftar" class="tab-content">
        <h2>Form Pendaftaran Beasiswa</h2>

        <div id="ipk-banner" class="ipk-banner">Memeriksa IPK dari sistem...</div>

        <form id="form-daftar" enctype="multipart/form-data" novalidate>

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required>
                <small class="error-text" data-error-for="nama"></small>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="nama@kampus.ac.id" required>
                <small class="error-text" data-error-for="email"></small>
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" inputmode="numeric" placeholder="Contoh: 081234567890" required>
                <small class="error-text" data-error-for="no_hp"></small>
            </div>

            <div class="form-group">
                <label for="semester">Semester Saat Ini</label>
                <select id="semester" name="semester" required>
                    <option value="">-- Pilih Semester (1-8) --</option>
                    <?php for ($i = SEMESTER_MIN; $i <= SEMESTER_MAX; $i++): ?>
                        <option value="<?= $i ?>">Semester <?= $i ?></option>
                    <?php endfor; ?>
                </select>
                <small class="error-text" data-error-for="semester"></small>
            </div>

            <div class="form-group">
                <label for="ipk">IPK Terakhir (otomatis dari sistem)</label>
                <input type="text" id="ipk" name="ipk_display" readonly class="readonly-field">
            </div>

            <hr>

            <div class="form-group">
                <label for="jenis_beasiswa">Pilihan Beasiswa</label>
                <select id="jenis_beasiswa" name="jenis_beasiswa" disabled required>
                    <option value="">-- Pilih Jenis Beasiswa --</option>
                </select>
                <small class="error-text" data-error-for="jenis_beasiswa"></small>
            </div>

            <div class="form-group">
                <label for="berkas">Upload Berkas Syarat (pdf/jpg/zip, dsb)</label>
                <input type="file" id="berkas" name="berkas" disabled required>
                <small class="error-text" data-error-for="berkas"></small>
            </div>

            <div class="form-actions">
                <button type="submit" id="btn-daftar" disabled>Daftar</button>
                <button type="button" id="btn-batal">Batal</button>
            </div>

            <div id="form-feedback" class="form-feedback"></div>
        </form>
    </section>

    <!-- ===================== TAB 3: VIEW HASIL ===================== -->
    <section id="tab-hasil" class="tab-content">
        <h2>Hasil Pendaftaran Beasiswa</h2>
        <div id="tabel-hasil-wrapper">
            <p class="loading">Memuat data hasil pendaftaran...</p>
        </div>
    </section>

</main>

<footer class="app-footer">
    <p>Dibangun dengan PHP native &mdash; tanpa framework tambahan.</p>
</footer>

<script src="assets/app.js"></script>
</body>
</html>
