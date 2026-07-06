/**
 * File        : app.js
 * Deskripsi   : Mengendalikan interaksi front-end Sistem Pendaftaran
 *               Beasiswa: navigasi tab, pengambilan IPK otomatis dari
 *               endpoint api/ipk.php, aktif/nonaktif elemen form sesuai
 *               kelayakan IPK, validasi ringan sisi klien, submit form
 *               via AJAX ke api/daftar.php, dan render tabel di menu Hasil.
 * Initial State : Belum ada data apa pun yang dimuat ke DOM.
 * Final State   : Seluruh menu (Pilihan Beasiswa, Daftar, Hasil) berfungsi
 *                 penuh dan saling terhubung dengan backend PHP.
 * Author        : Web Developer Team
 * Versi         : 1.0.0 (2026-07-04)
 */

document.addEventListener('DOMContentLoaded', () => {
    initTabs();
    muatJenisBeasiswa();
    muatIpkOtomatis();
    initFormDaftar();
});

/* ------------------------------------------------------------------ */
/* NAVIGASI TAB                                                        */
/* ------------------------------------------------------------------ */
function initTabs() {
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach((b) => b.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach((c) => c.classList.remove('active'));

            btn.classList.add('active');
            document.getElementById(btn.dataset.tab).classList.add('active');

            // Setiap kali menu Hasil dibuka, muat ulang data terbaru
            if (btn.dataset.tab === 'tab-hasil') {
                muatHasil();
            }
        });
    });
}

/* ------------------------------------------------------------------ */
/* MENU 1a: PILIHAN BEASISWA                                           */
/* ------------------------------------------------------------------ */
async function muatJenisBeasiswa() {
    const wrapper = document.getElementById('daftar-jenis-beasiswa');
    const selectJenis = document.getElementById('jenis_beasiswa');

    try {
        const res = await fetch('api/beasiswa.php');
        const json = await res.json();

        wrapper.innerHTML = '';
        json.data.forEach((item) => {
            const card = document.createElement('div');
            card.className = 'card';
            card.innerHTML = `
                <span class="badge">IPK min. ${item.ipk_min.toFixed(2)}</span>
                <h3>${item.nama}</h3>
                <p>${item.syarat}</p>
            `;
            wrapper.appendChild(card);

            const opt = document.createElement('option');
            opt.value = item.id;
            opt.textContent = item.nama;
            selectJenis.appendChild(opt);
        });
    } catch (err) {
        wrapper.innerHTML = '<p class="error-text">Gagal memuat data jenis beasiswa.</p>';
    }
}

/* ------------------------------------------------------------------ */
/* MENU 2: FORM DAFTAR - IPK OTOMATIS & KELAYAKAN                       */
/* ------------------------------------------------------------------ */
async function muatIpkOtomatis() {
    const banner = document.getElementById('ipk-banner');
    const inputIpk = document.getElementById('ipk');
    const selectJenis = document.getElementById('jenis_beasiswa');
    const inputBerkas = document.getElementById('berkas');
    const btnDaftar = document.getElementById('btn-daftar');

    try {
        const res = await fetch('api/ipk.php');
        const json = await res.json();

        inputIpk.value = json.ipk.toFixed(2);

        if (json.layak) {
            // Ketentuan poin 7: IPK >= 3.0 -> elemen aktif, kursor otomatis
            // pindah ke pilihan beasiswa.
            banner.textContent = '✅ ' + json.pesan;
            banner.className = 'ipk-banner ok';

            selectJenis.disabled = false;
            inputBerkas.disabled = false;
            btnDaftar.disabled = false;

            selectJenis.focus();
        } else {
            // Ketentuan poin 6: IPK < 3.0 -> elemen tetap nonaktif.
            banner.textContent = '❌ ' + json.pesan;
            banner.className = 'ipk-banner fail';

            selectJenis.disabled = true;
            inputBerkas.disabled = true;
            btnDaftar.disabled = true;
        }
    } catch (err) {
        banner.textContent = 'Gagal mengambil data IPK dari sistem.';
        banner.className = 'ipk-banner fail';
    }
}

/* ------------------------------------------------------------------ */
/* MENU 2: VALIDASI SISI KLIEN + SUBMIT VIA AJAX                        */
/* ------------------------------------------------------------------ */
function initFormDaftar() {
    const form = document.getElementById('form-daftar');
    const inputNoHp = document.getElementById('no_hp');
    const btnBatal = document.getElementById('btn-batal');
    const feedback = document.getElementById('form-feedback');

    // No HP: hanya boleh angka (ketentuan poin 3)
    inputNoHp.addEventListener('input', () => {
        inputNoHp.value = inputNoHp.value.replace(/\D/g, '');
    });

    btnBatal.addEventListener('click', () => {
        form.reset();
        clearErrors();
        feedback.textContent = '';
        muatIpkOtomatis();
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();
        feedback.textContent = '';
        feedback.className = 'form-feedback';

        const formData = new FormData(form);

        try {
            const res = await fetch('api/daftar.php', {
                method: 'POST',
                body: formData,
            });
            const json = await res.json();

            if (json.status === 'sukses') {
                feedback.textContent = '✅ ' + json.pesan;
                feedback.className = 'form-feedback success';
                form.reset();
                muatIpkOtomatis();
            } else {
                // Tampilkan pesan gagal/ditolak sesuai tahap pipeline
                feedback.textContent = '❌ ' + json.pesan;
                feedback.className = 'form-feedback error';
                if (json.errors) {
                    tampilkanErrors(json.errors);
                }
            }
        } catch (err) {
            feedback.textContent = 'Terjadi kesalahan koneksi ke server.';
            feedback.className = 'form-feedback error';
        }
    });
}

function tampilkanErrors(errors) {
    Object.keys(errors).forEach((field) => {
        const el = document.querySelector(`small[data-error-for="${field}"]`);
        if (el) el.textContent = errors[field];
    });
}

function clearErrors() {
    document.querySelectorAll('.error-text').forEach((el) => (el.textContent = ''));
}

/* ------------------------------------------------------------------ */
/* MENU 1c: VIEW HASIL BEASISWA                                        */
/* ------------------------------------------------------------------ */
async function muatHasil() {
    const wrapper = document.getElementById('tabel-hasil-wrapper');
    wrapper.innerHTML = '<p class="loading">Memuat data hasil pendaftaran...</p>';

    try {
        const res = await fetch('api/hasil.php');
        const json = await res.json();

        if (!json.data || json.data.length === 0) {
            wrapper.innerHTML = '<p class="empty-state">Belum ada mahasiswa yang mendaftar beasiswa.</p>';
            return;
        }

        let html = `
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Semester</th>
                        <th>IPK</th>
                        <th>Jenis Beasiswa</th>
                        <th>Berkas</th>
                        <th>Status Ajuan</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
        `;

        json.data.forEach((row, idx) => {
            html += `
                <tr>
                    <td>${idx + 1}</td>
                    <td>${escapeHtml(row.nama)}</td>
                    <td>${escapeHtml(row.email)}</td>
                    <td>${escapeHtml(row.no_hp)}</td>
                    <td>${row.semester}</td>
                    <td>${Number(row.ipk).toFixed(2)}</td>
                    <td>${escapeHtml(row.jenis_beasiswa)}</td>
                    <td>${escapeHtml(row.nama_berkas)}</td>
                    <td><span class="status-pill">${escapeHtml(row.status_ajuan)}</span></td>
                    <td>${escapeHtml(row.tanggal_daftar)}</td>
                </tr>
            `;
        });

        html += '</tbody></table>';
        wrapper.innerHTML = html;
    } catch (err) {
        wrapper.innerHTML = '<p class="error-text">Gagal memuat data hasil pendaftaran.</p>';
    }
}

function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}
