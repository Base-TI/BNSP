<?php
/**
 * File        : api/daftar.php
 * Deskripsi   : Endpoint POST yang menjalankan seluruh pipeline pendaftaran
 *               beasiswa: validasi input -> cek kelayakan IPK -> validasi
 *               lanjutan (jenis beasiswa & berkas) -> simpan berkas ->
 *               simpan record dengan status_ajuan "Belum Diverifikasi".
 * Initial State : Form pendaftaran sudah diisi mahasiswa di sisi front-end.
 * Final State   : Record pendaftaran baru tersimpan permanen di
 *                 data/registrations.json, atau response berisi pesan
 *                 error pada tahap yang gagal.
 * Author        : Web Developer Team
 * Versi         : 1.0.0 (2026-07-04)
 */

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    kirimJson(['status' => 'gagal', 'tahap' => 'metode', 'pesan' => 'Metode harus POST.'], 405);
}

// ---------- Tahap 1: Ambil IPK otomatis dari "sistem" ----------
$ipk = ambilIpkOtomatis();

// ---------- Tahap 2: Validasi input dasar ----------
$validasi = validasiInput($_POST);
if (!$validasi['valid']) {
    kirimJson([
        'status' => 'gagal',
        'tahap'  => 'validasi_input',
        'pesan'  => 'Beberapa field belum valid.',
        'errors' => $validasi['errors'],
    ], 422);
}

// ---------- Tahap 3: Cek kelayakan IPK (ketentuan poin 6 & 7) ----------
$kelayakan = cekKelayakanIpk($ipk);
if (!$kelayakan['layak']) {
    kirimJson([
        'status' => 'ditolak',
        'tahap'  => 'cek_kelayakan',
        'ipk'    => $ipk,
        'pesan'  => $kelayakan['pesan'],
    ], 403);
}

// ---------- Tahap 3b: Validasi lanjutan (jenis beasiswa & berkas) ----------
$file = $_FILES['berkas'] ?? null;
$validasiLanjut = validasiLanjutan($_POST, $file);
if (!$validasiLanjut['valid']) {
    kirimJson([
        'status' => 'gagal',
        'tahap'  => 'validasi_lanjutan',
        'pesan'  => 'Lengkapi jenis beasiswa dan berkas syarat.',
        'errors' => $validasiLanjut['errors'],
    ], 422);
}

// ---------- Tahap 4: Simpan berkas ke media penyimpan ----------
$namaBerkas = simpanBerkasUpload($file);
if ($namaBerkas === null) {
    kirimJson([
        'status' => 'gagal',
        'tahap'  => 'simpan_berkas',
        'pesan'  => 'Gagal menyimpan berkas yang diunggah.',
    ], 500);
}

// ---------- Tahap 5: Simpan record pendaftaran + status_ajuan ----------
$record = simpanRegistrasi($_POST, $ipk, $namaBerkas);

kirimJson([
    'status' => 'sukses',
    'tahap'  => 'selesai',
    'pesan'  => 'Pendaftaran berhasil disimpan dengan status "' . STATUS_AJUAN_DEFAULT . '".',
    'data'   => $record,
], 201);
