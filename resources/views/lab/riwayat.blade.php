<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Peminjaman | Peminjaman Alat Lab</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font: 16px/1.5 "Segoe UI", system-ui, sans-serif;
            background: #eff5f2;
            color: #18332c;
        }

        main {
            width: min(1100px, calc(100% - 32px));
            margin: 32px auto;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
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
            margin: 0 0 14px;
            color: #d5eee3;
        }

        .menu {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .menu a,
        .menu button {
            padding: 9px 14px;
            border: none;
            border-radius: 8px;
            background: #17634f;
            color: white;
            font: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        .menu a:hover,
        .menu button:hover {
            background: #104b3c;
        }

        .menu form {
            margin: 0;
        }

        .ringkasan {
            margin-top: 20px;
            padding: 18px 22px;
            border: 1px solid #d6e5de;
            border-radius: 14px;
            background: white;
        }

        .ringkasan strong {
            display: block;
            font-size: 25px;
            color: #17634f;
        }

        .ringkasan span {
            color: #65776f;
            font-size: 14px;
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
            min-width: 650px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 14px 16px;
            text-align: left;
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

        .kosong {
            padding: 25px;
            text-align: center;
            color: #718078;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
            margin-top: 20px;
        }

        .pagination a {
            padding: 8px 14px;
            border-radius: 7px;
            background: #17634f;
            color: white;
            text-decoration: none;
        }

        .pagination a:hover {
            background: #123b31;
        }

        .pagination span {
            color: #65776f;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            .menu {
                width: 100%;
            }

            .menu a,
            .menu form,
            .menu button {
                width: 100%;
                text-align: center;
            }

            .pagination {
                gap: 8px;
            }
        }
    </style>
</head>

<body>
<main>

    <header>
        <div>
            <h1>Riwayat Peminjaman</h1>
            <p>
                Lihat seluruh pengajuan dan status peminjaman
                alat laboratorium.
            </p>
        </div>

        <div class="menu">

            <a href="{{ route('lab.katalog') }}">
                ← Kembali ke katalog
            </a>

            <form method="POST" action="{{ route('lab.logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>

        </div>
    </header>

    <!-- RINGKASAN -->
    <section class="ringkasan">
        <strong>{{ $riwayat->total() }}</strong>
        <span>Total pengajuan peminjaman kamu</span>
    </section>

    <!-- TABEL RIWAYAT -->
    <div class="tabel">

        <table>
            <thead>
                <tr>
                    <th>Nama alat</th>
                    <th>Jumlah</th>
                    <th>Tanggal pengajuan</th>
                    <th>Rencana pengembalian</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($riwayat as $item)

                    @php
                        $statusClass = match ($item->status) {
                            'Menunggu' => 'menunggu',
                            'Disetujui' => 'disetujui',
                            'Dipinjam' => 'dipinjam',
                            'Dikembalikan' => 'dikembalikan',
                            'Ditolak' => 'ditolak',
                            default => '',
                        };
                    @endphp

                    <tr>
                        <td>{{ $item->nama_alat }}</td>

                        <td>{{ $item->jumlah }}</td>

                        <td>
                            {{ $item->created_at
                                ? \Illuminate\Support\Carbon::parse($item->created_at)->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            {{ $item->rencana_kembali
                                ? \Illuminate\Support\Carbon::parse($item->rencana_kembali)->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            <span class="status {{ $statusClass }}">
                                {{ $item->status }}
                            </span>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="kosong">
                            Kamu belum memiliki pengajuan peminjaman.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    <!-- PAGINATION -->
    @if ($riwayat->hasPages())

        <nav class="pagination" aria-label="Navigasi riwayat peminjaman">

            @if ($riwayat->previousPageUrl())
                <a href="{{ $riwayat->previousPageUrl() }}">
                    ← Sebelumnya
                </a>
            @endif

            <span>
                Halaman {{ $riwayat->currentPage() }}
                dari {{ $riwayat->lastPage() }}
            </span>

            @if ($riwayat->nextPageUrl())
                <a href="{{ $riwayat->nextPageUrl() }}">
                    Berikutnya →
                </a>
            @endif

        </nav>

    @endif

</main>
</body>
</html>