<?php
/**
 * File        : api/beasiswa.php
 * Deskripsi   : Endpoint GET untuk menampilkan seluruh jenis beasiswa
 *               beserta ketentuan syaratnya (Menu 1a pada halaman utama).
 * Initial State : Daftar beasiswa tersimpan statis di includes/config.php.
 * Final State   : Front-end menerima array JSON jenis-jenis beasiswa.
 * Author        : Web Developer Team
 * Versi         : 1.0.0 (2026-07-04)
 */

require_once __DIR__ . '/../includes/functions.php';

kirimJson([
    'data' => daftarBeasiswa(),
]);
