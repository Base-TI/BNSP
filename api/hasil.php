<?php
/**
 * File        : api/hasil.php
 * Deskripsi   : Endpoint GET untuk menampilkan seluruh data pendaftaran
 *               beasiswa yang telah tersimpan (Menu 1c: View Hasil Beasiswa),
 *               menampilkan semua elemen form pendaftaran + status_ajuan.
 * Initial State : data/registrations.json mungkin belum ada / masih kosong.
 * Final State   : Front-end menerima array seluruh record pendaftaran.
 * Author        : Web Developer Team
 * Versi         : 1.0.0 (2026-07-04)
 */

require_once __DIR__ . '/../includes/functions.php';

kirimJson([
    'data' => ambilSemuaRegistrasi(),
]);
