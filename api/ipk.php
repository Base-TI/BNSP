<?php
/**
 * File        : api/ipk.php
 * Deskripsi   : Endpoint GET yang mensimulasikan pengambilan IPK terakhir
 *               mahasiswa secara otomatis dari sistem akademik (SIAKAD),
 *               tanpa input manual dari mahasiswa (sesuai ketentuan poin 5).
 * Initial State : Belum ada IPK yang diketahui oleh front-end.
 * Final State   : Front-end menerima nilai IPK dan status kelayakan (>=3.0).
 * Author        : Web Developer Team
 * Versi         : 1.0.0 (2026-07-04)
 */

require_once __DIR__ . '/../includes/functions.php';

$ipk = ambilIpkOtomatis();
$kelayakan = cekKelayakanIpk($ipk);

kirimJson([
    'ipk'         => $ipk,
    'ipk_minimal' => IPK_MINIMAL,
    'layak'       => $kelayakan['layak'],
    'pesan'       => $kelayakan['pesan'],
]);
