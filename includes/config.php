<?php
/**
 * File        : config.php
 * Deskripsi   : Menyimpan seluruh konstanta konfigurasi aplikasi Sistem
 *               Pendaftaran Beasiswa: daftar jenis beasiswa, ambang batas
 *               (threshold) IPK, dan nilai IPK simulasi yang dianggap
 *               "otomatis terpanggil dari sistem akademik".
 * Initial State : Tidak ada konstanta yang terdefinisi.
 * Final State   : Konstanta IPK_MINIMAL, IPK_SIMULASI, dan array
 *                 DAFTAR_BEASISWA siap dipakai oleh seluruh modul lain.
 * Author        : Web Developer Team
 * Versi         : 1.0.0 (2026-07-04)
 */

// Mencegah akses langsung file ini tanpa melalui aplikasi
if (!defined('BEASISWA_APP')) {
    define('BEASISWA_APP', true);
}

// ------------------------------------------------------------------
// KONSTANTA ATURAN BISNIS
// ------------------------------------------------------------------

// IPK minimal yang disyaratkan agar mahasiswa boleh melanjutkan
// pengisian pilihan beasiswa, upload berkas, dan menyimpan pendaftaran.
define('IPK_MINIMAL', 3.0);

// Nilai IPK "simulasi" yang berperan sebagai data yang seharusnya
// diambil otomatis dari Sistem Informasi Akademik (SIAKAD).
// Ubah nilai ini untuk mensimulasikan skenario lolos (>=3.0) atau
// ditolak (<3.0) tanpa perlu mengetik ulang IPK secara manual.
// Contoh: 3.4 (lolos) atau 2.9 (ditolak).
define('IPK_SIMULASI', 3.4);

// Batas semester aktif untuk jenjang S1 (8 semester)
define('SEMESTER_MIN', 1);
define('SEMESTER_MAX', 8);

// Status ajuan default ketika mahasiswa baru mendaftar
define('STATUS_AJUAN_DEFAULT', 'Belum Diverifikasi');

// Lokasi berkas penyimpanan data pendaftaran (persisten antar-request)
define('DATA_FILE', __DIR__ . '/../data/registrations.json');

// Direktori penyimpanan berkas unggahan syarat beasiswa
define('UPLOAD_DIR', __DIR__ . '/../data/uploads');

// ------------------------------------------------------------------
// DAFTAR JENIS BEASISWA (minimal 2 pilihan sesuai ketentuan tugas)
// ------------------------------------------------------------------
function daftarBeasiswa(): array
{
    return [
        [
            'id'      => 'akademik',
            'nama'    => 'Beasiswa Akademik',
            'syarat'  => 'IPK minimal 3.00, tidak memiliki nilai D/E, aktif sebagai mahasiswa.',
            'ipk_min' => 3.00,
        ],
        [
            'id'      => 'non_akademik',
            'nama'    => 'Beasiswa Non-Akademik',
            'syarat'  => 'IPK minimal 3.00, memiliki prestasi organisasi/olahraga/seni tingkat kampus atau nasional.',
            'ipk_min' => 3.00,
        ],
        [
            'id'      => 'kurang_mampu',
            'nama'    => 'Beasiswa Bidikmisi / Kurang Mampu',
            'syarat'  => 'IPK minimal 3.00, melampirkan Surat Keterangan Tidak Mampu (SKTM).',
            'ipk_min' => 3.00,
        ],
        [
            'id'      => 'riset',
            'nama'    => 'Beasiswa Riset/Penelitian',
            'syarat'  => 'IPK minimal 3.00, memiliki proposal atau publikasi ilmiah terkait.',
            'ipk_min' => 3.00,
        ],
    ];
}
