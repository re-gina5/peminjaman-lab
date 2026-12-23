<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Pengajuan | Peminjaman Alat Lab</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font: 16px/1.5 "Segoe UI", system-ui, sans-serif;
            color: #18332c;
            background: #eff5f2;
        }

        main {
            width: min(1200px, calc(100% - 32px));
            margin: 32px auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            padding: 26px;
            border-radius: 18px;
            background: linear-gradient(120deg, #123b31, #205f4d);
            color: white;
        }

        h1 {
            margin: 0 0 8px;
            font-size: clamp(1.6rem, 5vw, 2.3rem);
        }

        header p {
            margin: 0;
            color: #d5eee3;
        }

        .menu-petugas {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .menu-petugas a,
        .menu-petugas button {
            display: inline-block;
            padding: 9px 14px;
            border: 0;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .menu-petugas a:hover,
        .menu-petugas button:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .menu-petugas form {
            margin: 0;
        }

        .ringkasan {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }

        .kartu {
            flex: 1 1 180px;
            padding: 18px 22px;
            border: 1px solid #d6e5de;
            border-radius: 14px;
            background: white;
        }

        .kartu strong {
            display: block;
            font-size: 26px;
            color: #17634f;
        }

        .kartu span {
            color: #65776f;
            font-size: 14px;
        }

        .notifikasi {
            margin-top: 18px;
            padding: 12px 16px;
            border-radius: 9px;
        }

        .pesan {
            background: #dff3e7;
            color: #155c35;
        }

        .error {
            background: #ffe5e5;
            color: #a51f1f;
        }

        .tabel {
            margin-top: 20px;
            overflow-x: auto;
            border: 1px solid #d6e5de;
            border-radius: 14px;
            background: white;
        }

        table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px 15px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #e1f0e9;
            color: #244b3d;
            white-space: nowrap;
        }

        td {
            border-top: 1px solid #e6eeea;
        }

        .status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .disetujui {
            background: #d1ecf1;
            color: #0c5460;
        }

        .dipinjam {
            background: #cce5ff;
            color: #004085;
        }

        .dikembalikan {
            background: #d4edda;
            color: #155724;
        }

        .ditolak {
            background: #f8d7da;
            color: #721c24;
        }

        .aksi {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 160px;
        }

        button {
            font: inherit;
        }

        .aksi button {
            border: 0;
            padding: 8px 12px;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-weight: 600;
        }

        .aksi button:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .setujui {
            background: #198754;
        }

        .tolak {
            background: #dc3545;
        }

        .serahkan {
            background: #0d6efd;
        }

        .kembalikan {
            background: #6f42c1;
        }

        .alasan {
            width: 190px;
            max-width: 100%;
            padding: 8px;
            border: 1px solid #ccd9d2;
            border-radius: 7px;
            font: inherit;
        }

        .kosong {
            padding: 25px;
            text-align: center;
            color: #718078;
        }

        #pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
            margin-top: 20px;
        }

        #pagination button {
            padding: 8px 14px;
            border: 0;
            border-radius: 7px;
            background: #17634f;
            color: white;
            cursor: pointer;
        }

        #pagination button:disabled {
            background: #cbd8d1;
            cursor: not-allowed;
        }

        #pagination span {
            color: #65776f;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            .menu-petugas {
                width: 100%;
            }

            .menu-petugas a,
            .menu-petugas form,
            .menu-petugas button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>
<main>

    <!-- HEADER -->
    <header>
        <div>
            <h1>Daftar Pengajuan Peminjaman</h1>
            <p>Kelola pengajuan peminjaman alat laboratorium.</p>
        </div>

        <nav class="menu-petugas">
            <a href="{{ route('lab.katalog') }}">
                ← Kembali ke katalog
            </a>

            <a href="{{ route('lab.alat.index') }}">
                Manajemen Data Alat
            </a>

            <form method="POST" action="{{ route('lab.logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </nav>
    </header>

    <!-- RINGKASAN -->
    <section class="ringkasan">
        <div class="kartu">
            <strong id="totalPengajuan">0</strong>
            <span>Total pengajuan</span>
        </div>

        <div class="kartu">
            <strong id="totalMenunggu">0</strong>
            <span>Menunggu persetujuan</span>
        </div>

        <div class="kartu">
            <strong id="totalDipinjam">0</strong>
            <span>Sedang dipinjam</span>
        </div>
    </section>

    <!-- PESAN -->
    <div id="pesan" role="status" aria-live="polite"></div>

    <!-- TABEL PENGAJUAN -->
    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>Mahasiswa</th>
                    <th>Nama alat</th>
                    <th>Jumlah</th>
                    <th>Tanggal pengajuan</th>
                    <th>Rencana pengembalian</th>
                    <th>Status</th>
                    <th>Alasan penolakan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="isiPengajuan">
                <tr>
                    <td colspan="8" class="kosong">
                        Memuat data pengajuan...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <nav id="pagination" aria-label="Navigasi halaman"></nav>

</main>

<script>
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const isiPengajuan = document.getElementById('isiPengajuan');
    const pesan = document.getElementById('pesan');
    const pagination = document.getElementById('pagination');

    let halamanSekarang = 1;

    // MENGHINDARI HTML YANG TIDAK AMAN
    function escapeHTML(nilai) {
        return String(nilai ?? '').replace(/[&<>"']/g, karakter => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[karakter]);
    }

    // FORMAT TANGGAL
    function formatTanggal(tanggal) {
        if (!tanggal) return '-';

        const bagian = String(tanggal).substring(0, 10).split('-');

        if (bagian.length !== 3) return '-';

        return `${bagian[2]}/${bagian[1]}/${bagian[0]}`;
    }

    // MENAMPILKAN NOTIFIKASI
    function tampilkanPesan(teks, jenis = 'pesan') {
        pesan.innerHTML = '';

        const notifikasi = document.createElement('div');

        notifikasi.className = `notifikasi ${jenis}`;
        notifikasi.textContent = teks;

        pesan.append(notifikasi);
    }

    // MENAMPILKAN STATUS
    function kelasStatus(status) {
        return {
            'Menunggu': 'menunggu',
            'Disetujui': 'disetujui',
            'Dipinjam': 'dipinjam',
            'Dikembalikan': 'dikembalikan',
            'Ditolak': 'ditolak'
        }[status] || '';
    }

    // MEMBUAT TOMBOL AKSI
    function buatAksi(item) {
        const id = Number(item.id);

        if (item.status === 'Menunggu') {
            return `
                <div class="aksi">
                    <button
                        class="setujui"
                        onclick="setujuiPengajuan(${id})">
                        Setujui
                    </button>

                    <input
                        type="text"
                        id="alasan-${id}"
                        class="alasan"
                        placeholder="Alasan penolakan"
                        maxlength="500"
                    >

                    <button
                        class="tolak"
                        onclick="tolakPengajuan(${id})">
                        Tolak
                    </button>
                </div>
            `;
        }

        if (item.status === 'Disetujui') {
            return `
                <div class="aksi">
                    <button
                        class="serahkan"
                        onclick="serahkanPengajuan(${id})">
                        Serahkan
                    </button>
                </div>
            `;
        }

        if (item.status === 'Dipinjam') {
            return `
                <div class="aksi">
                    <button
                        class="kembalikan"
                        onclick="kembalikanPengajuan(${id})">
                        Kembalikan
                    </button>
                </div>
            `;
        }

        return '-';
    }

    // MENAMPILKAN DATA KE TABEL
    function tampilkanData(daftar) {

        if (daftar.length === 0) {
            isiPengajuan.innerHTML = `
                <tr>
                    <td colspan="8" class="kosong">
                        Belum ada pengajuan peminjaman.
                    </td>
                </tr>
            `;
            return;
        }

        isiPengajuan.innerHTML = daftar.map(item => `
            <tr>
                <td>${escapeHTML(item.mahasiswa)}</td>

                <td>${escapeHTML(item.nama_alat)}</td>

                <td>${escapeHTML(item.jumlah)}</td>

                <td>${formatTanggal(item.created_at)}</td>

                <td>${formatTanggal(item.rencana_kembali)}</td>

                <td>
                    <span class="status ${kelasStatus(item.status)}">
                        ${escapeHTML(item.status)}
                    </span>
                </td>

                <td>
                    ${escapeHTML(item.alasan_penolakan || '-')}
                </td>

                <td>${buatAksi(item)}</td>
            </tr>
        `).join('');
    }

    // MENGAMBIL DATA DARI API
    async function muatPengajuan() {

        isiPengajuan.innerHTML = `
            <tr>
                <td colspan="8" class="kosong">
                    Memuat data pengajuan...
                </td>
            </tr>
        `;

        try {

            const response = await fetch(
                `/api/petugas/peminjaman?page=${halamanSekarang}`,
                {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(
                    hasil.message || 'Gagal mengambil data pengajuan.'
                );
            }

            if (!hasil.success) {
                throw new Error(
                    hasil.message || 'Data pengajuan tidak tersedia.'
                );
            }

            const halaman = hasil.data;
            const daftar = halaman.data || [];

            halamanSekarang = halaman.current_page;

            // MENAMPILKAN TABEL
            tampilkanData(daftar);

            // RINGKASAN DATA PADA HALAMAN AKTIF
            document.getElementById('totalPengajuan').textContent =
                halaman.total ?? daftar.length;

            document.getElementById('totalMenunggu').textContent =
                daftar.filter(item => item.status === 'Menunggu').length;

            document.getElementById('totalDipinjam').textContent =
                daftar.filter(item => item.status === 'Dipinjam').length;

            // PAGINATION
            pagination.innerHTML = `
                <button
                    type="button"
                    onclick="gantiHalaman(${halaman.current_page - 1})"
                    ${!halaman.prev_page_url ? 'disabled' : ''}>
                    ← Sebelumnya
                </button>

                <span>
                    Halaman ${halaman.current_page}
                    dari ${halaman.last_page}
                </span>

                <button
                    type="button"
                    onclick="gantiHalaman(${halaman.current_page + 1})"
                    ${!halaman.next_page_url ? 'disabled' : ''}>
                    Berikutnya →
                </button>
            `;

        } catch (error) {

            isiPengajuan.innerHTML = `
                <tr>
                    <td colspan="8" class="kosong">
                        Gagal memuat data pengajuan.
                    </td>
                </tr>
            `;

            tampilkanPesan(error.message, 'error');
        }
    }

    // PINDAH HALAMAN
    function gantiHalaman(halaman) {
        halamanSekarang = halaman;
        muatPengajuan();
    }

    // MENYETUJUI PENGAJUAN
    async function setujuiPengajuan(id) {

        if (!confirm('Setujui pengajuan ini?')) return;

        await kirimKeputusan(
            `/api/petugas/peminjaman/${id}/setujui`,
            {}
        );
    }

    // MENOLAK PENGAJUAN
    async function tolakPengajuan(id) {

        const inputAlasan = document.getElementById(`alasan-${id}`);
        const alasan = inputAlasan.value.trim();

        if (!alasan) {
            tampilkanPesan(
                'Alasan penolakan wajib diisi.',
                'error'
            );
            inputAlasan.focus();
            return;
        }

        if (!confirm('Tolak pengajuan ini?')) return;

        await kirimKeputusan(
            `/api/petugas/peminjaman/${id}/tolak`,
            {
                alasan_penolakan: alasan
            }
        );
    }

    // MENYERAHKAN ALAT
    async function serahkanPengajuan(id) {

        if (!confirm('Serahkan alat kepada mahasiswa?')) return;

        await kirimKeputusan(
            `/api/petugas/peminjaman/${id}/serahkan`,
            {}
        );
    }

    // MENGONFIRMASI PENGEMBALIAN
    async function kembalikanPengajuan(id) {

        if (!confirm('Konfirmasi bahwa alat sudah dikembalikan?')) return;

        await kirimKeputusan(
            `/api/petugas/peminjaman/${id}/kembalikan`,
            {}
        );
    }

    // MENGIRIM AKSI KE API
    async function kirimKeputusan(url, data) {

        try {

            const response = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },

                body: JSON.stringify(data)
            });

            const hasil = await response.json();

            if (!response.ok) {

                const pesanError =
                    hasil.message ||
                    Object.values(hasil.errors || {}).flat().join(' ') ||
                    'Proses gagal dilakukan.';

                throw new Error(pesanError);
            }

            tampilkanPesan(
                hasil.message || 'Proses berhasil dilakukan.'
            );

            await muatPengajuan();

        } catch (error) {

            tampilkanPesan(error.message, 'error');

        }
    }

    // MEMUAT DATA SAAT HALAMAN DIBUKA
    muatPengajuan();

</script>

</body>
</html>