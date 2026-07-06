<?php
/**
 * File        : functions.php
 * Deskripsi   : Kumpulan fungsi (pipeline) logika bisnis Sistem Pendaftaran
 *               Beasiswa. Setiap tahap pipeline dipisah menjadi satu fungsi
 *               agar mudah diuji dan dibaca ulang (pemrograman terstruktur):
 *                  1. ambilIpkOtomatis()   -> ambil IPK dari "sistem"
 *                  2. validasiInput()      -> validasi format field form
 *                  3. cekKelayakanIpk()    -> tolak jika IPK < 3.0
 *                  4. simpanBerkasUpload() -> simpan berkas ke media penyimpan
 *                  5. simpanRegistrasi()   -> tulis record + status_ajuan
 *                  6. ambilSemuaRegistrasi() -> baca seluruh data untuk menu Hasil
 * Initial State : Belum ada data pendaftaran / file JSON belum tentu ada.
 * Final State   : Fungsi-fungsi siap dipanggil oleh endpoint di folder api/.
 * Author        : Web Developer Team
 * Versi         : 1.0.0 (2026-07-04)
 */

require_once __DIR__ . '/config.php';

/**
 * Tahap 1: Mengambil IPK secara otomatis (simulasi pemanggilan dari SIAKAD).
 * Tidak ada input dari mahasiswa untuk IPK, sesuai ketentuan tugas poin 5.
 */
function ambilIpkOtomatis(): float
{
    return (float) IPK_SIMULASI;
}

/**
 * Tahap 2: Validasi seluruh input form pendaftaran.
 * Mengembalikan array asosiatif ['valid' => bool, 'errors' => [...]].
 */
function validasiInput(array $data): array
{
    $errors = [];

    // 1. Nama wajib diisi, minimal 3 karakter
    $nama = trim($data['nama'] ?? '');
    if ($nama === '') {
        $errors['nama'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($nama) < 3) {
        $errors['nama'] = 'Nama minimal 3 karakter.';
    }

    // 2. Email wajib valid formatnya
    $email = trim($data['email'] ?? '');
    if ($email === '') {
        $errors['email'] = 'Email wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }

    // 3. No HP wajib hanya berisi angka
    $noHp = trim($data['no_hp'] ?? '');
    if ($noHp === '') {
        $errors['no_hp'] = 'Nomor HP wajib diisi.';
    } elseif (!ctype_digit($noHp)) {
        $errors['no_hp'] = 'Nomor HP hanya boleh berisi angka.';
    }

    // 4. Semester wajib angka 1 s.d. 8
    $semester = $data['semester'] ?? '';
    if ($semester === '') {
        $errors['semester'] = 'Semester wajib dipilih.';
    } elseif (
        !ctype_digit((string) $semester)
        || (int) $semester < SEMESTER_MIN
        || (int) $semester > SEMESTER_MAX
    ) {
        $errors['semester'] = 'Semester hanya boleh diisi angka ' . SEMESTER_MIN . ' sampai ' . SEMESTER_MAX . '.';
    }

    return [
        'valid'  => empty($errors),
        'errors' => $errors,
    ];
}

/**
 * Tahap 3: Cek kelayakan berdasarkan IPK.
 * Sesuai ketentuan poin 6 & 7: IPK < 3.0 -> ditolak sebelum sempat
 * memilih jenis beasiswa/upload berkas.
 */
function cekKelayakanIpk(float $ipk): array
{
    if ($ipk < IPK_MINIMAL) {
        return [
            'layak'  => false,
            'pesan'  => "IPK ({$ipk}) di bawah syarat minimal " . IPK_MINIMAL . ". Pendaftaran tidak dapat dilanjutkan.",
        ];
    }

    return [
        'layak' => true,
        'pesan' => "IPK ({$ipk}) memenuhi syarat minimal " . IPK_MINIMAL . ". Silakan lanjutkan memilih jenis beasiswa.",
    ];
}

/**
 * Tahap 3b: Validasi lanjutan (hanya dijalankan bila IPK layak):
 * jenis beasiswa harus dipilih dan berkas syarat harus diunggah.
 */
function validasiLanjutan(array $data, ?array $file): array
{
    $errors = [];
    $jenisValid = array_column(daftarBeasiswa(), 'id');

    $jenisBeasiswa = $data['jenis_beasiswa'] ?? '';
    if ($jenisBeasiswa === '' || !in_array($jenisBeasiswa, $jenisValid, true)) {
        $errors['jenis_beasiswa'] = 'Jenis beasiswa wajib dipilih.';
    }

    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors['berkas'] = 'Berkas syarat wajib diunggah (pdf/jpg/zip, dsb).';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $errors['berkas'] = 'Terjadi kesalahan saat mengunggah berkas.';
    }

    return [
        'valid'  => empty($errors),
        'errors' => $errors,
    ];
}

/**
 * Tahap 4: Menyimpan berkas upload ke media penyimpan (folder data/uploads).
 * Mengembalikan nama file yang tersimpan, atau null bila gagal.
 */
function simpanBerkasUpload(array $file): ?string
{
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }

    $ekstensi = pathinfo($file['name'], PATHINFO_EXTENSION);
    $namaUnik = 'berkas_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ekstensi;
    $tujuan   = UPLOAD_DIR . '/' . $namaUnik;

    if (move_uploaded_file($file['tmp_name'], $tujuan)) {
        return $namaUnik;
    }

    return null;
}

/**
 * Tahap 5: Membentuk satu record pendaftaran lengkap dengan status_ajuan,
 * lalu menuliskannya ke berkas JSON (media penyimpan) agar persisten.
 */
function simpanRegistrasi(array $data, float $ipk, string $namaBerkas): array
{
    $semuaData = ambilSemuaRegistrasi();

    $record = [
        'id'             => count($semuaData) + 1,
        'nama'           => trim($data['nama']),
        'email'          => trim($data['email']),
        'no_hp'          => trim($data['no_hp']),
        'semester'       => (int) $data['semester'],
        'ipk'            => $ipk,
        'jenis_beasiswa' => $data['jenis_beasiswa'],
        'nama_berkas'    => $namaBerkas,
        'status_ajuan'   => STATUS_AJUAN_DEFAULT, // sesuai ketentuan poin 9
        'tanggal_daftar' => date('Y-m-d H:i:s'),
    ];

    $semuaData[] = $record;
    tulisRegistrasi($semuaData);

    return $record;
}

/**
 * Membaca seluruh data pendaftaran dari berkas JSON.
 * Bila berkas belum ada, kembalikan array kosong (tanpa error).
 */
function ambilSemuaRegistrasi(): array
{
    if (!file_exists(DATA_FILE)) {
        return [];
    }

    $isi = file_get_contents(DATA_FILE);
    $data = json_decode($isi, true);

    return is_array($data) ? $data : [];
}

/**
 * Menuliskan seluruh data pendaftaran ke berkas JSON (menimpa isi lama).
 */
function tulisRegistrasi(array $semuaData): bool
{
    if (!is_dir(dirname(DATA_FILE))) {
        mkdir(dirname(DATA_FILE), 0777, true);
    }

    $hasil = file_put_contents(
        DATA_FILE,
        json_encode($semuaData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
    );

    return $hasil !== false;
}

/**
 * Helper: mengirim response JSON lalu menghentikan eksekusi.
 */
function kirimJson(array $payload, int $httpCode = 200): void
{
    http_response_code($httpCode);
    header('Content-Type: application/json');
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}
