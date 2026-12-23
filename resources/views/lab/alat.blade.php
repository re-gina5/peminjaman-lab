<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Manajemen Data Alat | Peminjaman Alat Lab</title>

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
            width: min(1100px, calc(100% - 32px));
            margin: 32px auto;
        }

        header {
            padding: 24px;
            border-radius: 18px;
            background: linear-gradient(120deg, #123b31, #205f4d);
            color: white;
        }

        h1 {
            margin: 0 0 12px;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        nav a {
            color: white;
        }

        .card {
            margin-top: 22px;
            padding: 22px;
            border: 1px solid #d6e5de;
            border-radius: 14px;
            background: white;
        }

        h2 {
            margin-top: 0;
        }

        input {
            width: 100%;
            max-width: 400px;
            display: block;
            margin: 8px 0 14px;
            padding: 11px;
            border: 1px solid #ccd9d2;
            border-radius: 8px;
        }

        button {
            border: 0;
            padding: 9px 14px;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-weight: 600;
        }

        .tambah {
            background: #198754;
        }

        .edit {
            background: #0d6efd;
        }

        .hapus {
            background: #dc3545;
        }

        .batal {
            background: #6c757d;
        }

        .tabel {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 650px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #e6eeea;
        }

        th {
            background: #e1f0e9;
        }

        .aksi {
            display: flex;
            gap: 8px;
        }

        .pesan {
            margin-top: 16px;
            padding: 12px;
            border-radius: 8px;
            background: #dff3e7;
            color: #155c35;
        }

        .error {
            margin-top: 16px;
            padding: 12px;
            border-radius: 8px;
            background: #ffe5e5;
            color: #a51f1f;
        }

        #formEdit {
            display: none;
        }
    </style>
</head>

<body>
<main>

    <header>
        <h1>Manajemen Data Alat</h1>

        <nav>
            <a href="{{ route('lab.katalog') }}">Katalog Alat</a>
            <a href="{{ route('lab.pengajuan') }}">Daftar Pengajuan</a>
        </nav>
    </header>

    @if (session('success'))
        <div class="pesan">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="card">
        <h2>Tambah Alat Baru</h2>

        <form action="{{ route('lab.alat.simpan') }}" method="POST">
            @csrf

            <label>Nama Alat</label>
            <input
                type="text"
                name="nama"
                placeholder="Masukkan nama alat"
                value="{{ old('nama') }}"
                required
            >

            <label>Stok Total</label>
            <input
                type="number"
                name="stok_total"
                min="0"
                placeholder="Masukkan jumlah stok"
                value="{{ old('stok_total') }}"
                required
            >

            <button type="submit" class="tambah">
                Tambahkan Alat
            </button>
        </form>
    </section>

    <section class="card" id="formEdit">
        <h2>Edit Data Alat</h2>

        <form id="editForm" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Alat</label>
            <input
                type="text"
                name="nama"
                id="editNama"
                required
            >

            <label>Stok Total</label>
            <input
                type="number"
                name="stok_total"
                id="editStok"
                min="0"
                required
            >

            <button type="submit" class="edit">
                Simpan Perubahan
            </button>

            <button
                type="button"
                class="batal"
                onclick="batalEdit()">
                Batal
            </button>
        </form>
    </section>

    <section class="card">
        <h2>Daftar Alat Laboratorium</h2>

        <div class="tabel">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Alat</th>
                        <th>Stok Total</th>
                        <th>Stok Tersedia</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($alats as $alat)
                        <tr>
                            <td>{{ $loop->iteration + $alats->firstItem() - 1 }}</td>

                            <td>{{ $alat->nama }}</td>

                            <td>{{ $alat->stok_total }}</td>

                            <td>{{ $alat->stok_tersedia }}</td>

                            <td>
                                <div class="aksi">
                                    <button
                                        type="button"
                                        class="edit"
                                        onclick="editAlat(
                                            {{ $alat->id }},
                                            {{ Illuminate\Support\Js::from($alat->nama) }},
                                            {{ $alat->stok_total }}
                                        )">
                                        Edit
                                    </button>

                                    <form
                                        action="{{ route('lab.alat.hapus', $alat->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="hapus">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                Belum ada data alat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 18px;">
            {{ $alats->links() }}
        </div>
    </section>

</main>

<script>
    function editAlat(id, nama, stok) {
        document.getElementById('formEdit').style.display = 'block';

        document.getElementById('editForm').action =
            `/petugas/alat/${id}`;

        document.getElementById('editNama').value = nama;
        document.getElementById('editStok').value = stok;

        document.getElementById('formEdit').scrollIntoView({
            behavior: 'smooth'
        });
    }

    function batalEdit() {
        document.getElementById('formEdit').style.display = 'none';
    }
</script>

</body>
</html>