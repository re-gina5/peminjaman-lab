<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog | Peminjaman Alat Lab</title>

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
            width: min(980px, calc(100% - 32px));
            margin: 32px auto;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            padding: clamp(20px, 5vw, 36px);
            border-radius: 20px;
            color: white;
            background: linear-gradient(120deg, #123b31, #205f4d);
        }

        h1 {
            margin: 0;
            font-size: clamp(1.6rem, 5vw, 2.4rem);
        }

        h2 {
            margin: 0 0 14px;
        }

        header p {
            color: #d5eee4;
        }

        .menu,
        .pencarian,
        .halaman {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .panel {
            margin-top: 20px;
            padding: 24px;
            border: 1px solid #d6e5de;
            border-radius: 18px;
            background: white;
            box-shadow: 0 6px 22px #18332c0a;
        }

        input,
        button,
        .tombol {
            font: inherit;
        }

        label {
            font-weight: 600;
        }

        #q {
            flex: 1 1 180px;
        }

        input:not([type="hidden"]) {
            min-width: 0;
            padding: 9px 12px;
            border: 1px solid #a9c1b5;
            border-radius: 9px;
        }

        button,
        .tombol {
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: #17634f;
            color: white;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover,
        .tombol:hover {
            background: #104b3c;
        }

        button:disabled {
            background: #e1ebe6;
            color: #52665d;
            cursor: not-allowed;
        }

        .tabel {
            overflow-x: auto;
            border: 1px solid #d6e5de;
            border-radius: 12px;
        }

        table {
            width: 100%;
            min-width: 420px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 11px 14px;
            text-align: left;
        }

        th {
            background: #e1f0e9;
        }

        td {
            border-top: 1px solid #e6eeea;
        }

        .halaman {
            margin-top: 12px;
        }

        #form-peminjaman {
            display: grid;
            gap: 8px;
            max-width: 440px;
        }

        #form-peminjaman button {
            justify-self: start;
            margin-top: 6px;
        }

        .pesan-form {
            padding: 10px 12px;
            border-radius: 9px;
            background: #eaf5ef;
            color: #165542;
        }

        .error {
            padding: 12px;
            border-radius: 9px;
            background: #fff1ef;
            color: #8c312c;
        }

        @media (max-width: 600px) {
            .menu {
                width: 100%;
            }

            .menu a,
            .menu form,
            .menu button {
                width: 100%;
                text-align: center;
            }

            .panel {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
<main>

    <header>
        <div>
            <h1>Katalog Alat Laboratorium</h1>
            <p>Selamat datang, {{ auth()->user()->name }}.</p>
        </div>

        <div class="menu">

            @if (auth()->user()->role === 'mahasiswa')
                <a class="tombol" href="{{ route('lab.riwayat') }}">
                    Lihat Riwayat Peminjaman
                </a>
            @elseif (auth()->user()->role === 'petugas')
                <a class="tombol" href="{{ route('lab.pengajuan') }}">
                    Daftar Pengajuan
                </a>

                <a class="tombol" href="{{ route('lab.alat.index') }}">
                    Manajemen Data Alat
                </a>
            @endif

            <form method="POST" action="{{ route('lab.logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>

        </div>
    </header>

    <!-- KATALOG ALAT -->
    <section class="panel">

        <form id="pencarian"
              class="pencarian"
              data-api="{{ url('/api/alat') }}">

            <label for="q">Nama alat</label>

            <input
                id="q"
                name="q"
                type="search"
                placeholder="Contoh: mikroskop"
            >

            <button type="submit">Cari</button>
        </form>

        <p id="pesan" role="status">Memuat alat...</p>

        <div class="tabel">
            <table>
                <thead>
                    <tr>
                        <th>Nama alat</th>
                        <th>Stok total</th>
                        <th>Stok tersedia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="daftar-alat"></tbody>
            </table>
        </div>

        <div class="halaman">
            <button id="sebelumnya" type="button" hidden>
                Sebelumnya
            </button>

            <button id="berikutnya" type="button" hidden>
                Berikutnya
            </button>
        </div>

    </section>

    <!-- FORM PENGAJUAN KHUSUS MAHASISWA -->
    @if (auth()->user()->role === 'mahasiswa')

        <section class="panel">

            <h2>Ajukan Peminjaman</h2>

            <p id="pesan-pengajuan" role="status"></p>

            <form id="form-peminjaman">

                @csrf

                <input type="hidden" name="alat_id">

                <p id="alat-terpilih" class="pesan-form">
                    Klik tombol Pilih pada alat yang ingin dipinjam.
                </p>

                <label for="jumlah">Jumlah</label>

                <input
                    id="jumlah"
                    name="jumlah"
                    type="number"
                    min="1"
                    value="1"
                    required
                >

                <label for="rencana_kembali">
                    Rencana pengembalian
                </label>

                <input
                    id="rencana_kembali"
                    name="rencana_kembali"
                    type="date"
                    min="{{ now()->toDateString() }}"
                    required
                >

                <button type="submit" disabled>
                    Kirim Pengajuan
                </button>

            </form>

        </section>

    @endif

</main>

<script>
    const pencarian = document.querySelector('#pencarian');
    const peminjaman = document.querySelector('#form-peminjaman');
    const daftar = document.querySelector('#daftar-alat');
    const pesan = document.querySelector('#pesan');
    const sebelumnya = document.querySelector('#sebelumnya');
    const berikutnya = document.querySelector('#berikutnya');

    let kataKunci = '';
    let halaman = 1;
    let permintaan;

    // MENAMPILKAN DATA ALAT
    function tampilkanAlat(alat) {

        const baris = daftar.insertRow();

        baris.insertCell().textContent = alat.nama;
        baris.insertCell().textContent = alat.stok_total;
        baris.insertCell().textContent = alat.stok_tersedia;

        const aksi = baris.insertCell();

        // Jika pengguna petugas atau stok habis
        if (!peminjaman || Number(alat.stok_tersedia) <= 0) {
            aksi.textContent = '—';
            return;
        }

        const tombol = document.createElement('button');

        tombol.type = 'button';
        tombol.textContent = 'Pilih';

        tombol.addEventListener('click', () => {

            peminjaman.elements.alat_id.value = alat.id;

            peminjaman.elements.jumlah.max = alat.stok_tersedia;
            peminjaman.elements.jumlah.value = 1;

            document.querySelector('#alat-terpilih').textContent =
                'Alat dipilih: ' + alat.nama;

            peminjaman.querySelector(
                'button[type="submit"]'
            ).disabled = false;

        });

        aksi.append(tombol);
    }

    // MENGAMBIL DATA DARI API
    async function muatAlat(tujuan = 1) {

        permintaan?.abort();

        permintaan = new AbortController();

        const signal = permintaan.signal;

        const url = new URL(
            pencarian.dataset.api,
            window.location.origin
        );

        url.searchParams.set('q', kataKunci);
        url.searchParams.set('page', tujuan);

        pesan.textContent = 'Memuat alat...';

        daftar.replaceChildren();

        try {

            const respons = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                },
                signal
            });

            if (!respons.ok) {
                throw new Error('Gagal mengambil data.');
            }

            const hasil = await respons.json();

            if (signal.aborted) return;

            if (!hasil.success) {
                throw new Error(
                    hasil.message || 'Gagal mengambil data alat.'
                );
            }

            hasil.data.data.forEach(tampilkanAlat);

            halaman = hasil.data.current_page;

            sebelumnya.hidden = !hasil.data.prev_page_url;
            berikutnya.hidden = !hasil.data.next_page_url;

            pesan.textContent = hasil.data.total
                ? hasil.data.total + ' alat ditemukan.'
                : 'Alat tidak ditemukan.';

        } catch (error) {

            if (!signal.aborted) {

                pesan.textContent =
                    'Data gagal dimuat. Silakan refresh halaman.';

                console.error(error);
            }
        }
    }

    // PENCARIAN ALAT
    pencarian.addEventListener('submit', function(event) {

        event.preventDefault();

        kataKunci = pencarian.elements.q.value.trim();

        muatAlat(1);

    });

    // PAGINATION
    sebelumnya.addEventListener('click', () => {
        muatAlat(halaman - 1);
    });

    berikutnya.addEventListener('click', () => {
        muatAlat(halaman + 1);
    });

    // PENGAJUAN PEMINJAMAN KHUSUS MAHASISWA
    if (peminjaman) {

        peminjaman.addEventListener('submit', async function(event) {

            event.preventDefault();

            const tombol = peminjaman.querySelector(
                'button[type="submit"]'
            );

            const pesanPengajuan = document.querySelector(
                '#pesan-pengajuan'
            );

            tombol.disabled = true;

            pesanPengajuan.textContent = 'Mengirim pengajuan...';

            try {

                const respons = await fetch('/api/peminjaman', {

                    method: 'POST',

                    credentials: 'same-origin',

                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },

                    body: new FormData(peminjaman)

                });

                const hasil = await respons.json();

                if (!respons.ok) {
                    throw new Error(
                        hasil.message || 'Pengajuan gagal.'
                    );
                }

                pesanPengajuan.textContent = hasil.message;

                peminjaman.reset();

                peminjaman.elements.alat_id.value = '';

                peminjaman.querySelector(
                    'button[type="submit"]'
                ).disabled = true;

                document.querySelector(
                    '#alat-terpilih'
                ).textContent =
                    'Klik tombol Pilih pada alat yang ingin dipinjam.';

                muatAlat();

            } catch (error) {

                pesanPengajuan.textContent = error.message;

                tombol.disabled =
                    !peminjaman.elements.alat_id.value;

            }

        });

    }

    // MEMUAT KATALOG SAAT HALAMAN DIBUKA
    muatAlat();

</script>

</body>
</html>