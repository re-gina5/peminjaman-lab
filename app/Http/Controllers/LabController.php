<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LabController extends Controller
{
    // ==========================================
    // LOGIN DAN LOGOUT
    // ==========================================

    public function loginForm()
    {
        return view('lab.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'petugas') {
                return redirect()->route('lab.pengajuan');
            }

            return redirect()->route('lab.katalog');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }


    // ==========================================
    // KATALOG ALAT
    // ==========================================

    public function katalog()
    {
        return view('lab.katalog');
    }

    public function apiAlat(Request $request)
    {
        $query = DB::table('alats')
            ->select(
                'id',
                'nama',
                'stok_total',
                'stok_tersedia'
            );

        if ($request->filled('q')) {
            $query->where(
                'nama',
                'like',
                '%' . $request->q . '%'
            );
        }

        $alat = $query
            ->orderBy('nama')
            ->paginate(12);

        return response()->json([
            'success' => true,
            'message' => 'Daftar alat berhasil ditampilkan.',
            'data' => $alat,
        ]);
    }


    // ==========================================
    // PENGAJUAN PEMINJAMAN MAHASISWA
    // ==========================================

    public function ajukan(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'mahasiswa') {
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'jumlah' => 'required|integer|min:1',
            'rencana_kembali' => 'required|date',
        ]);

        $hasil = DB::transaction(function () use ($data) {
            $alat = DB::table('alats')
                ->where('id', $data['alat_id'])
                ->lockForUpdate()
                ->first();

            if (!$alat || $alat->stok_tersedia < $data['jumlah']) {
                return false;
            }

            DB::table('peminjamans')->insert([
                'mahasiswa_id' => Auth::id(),
                'alat_id' => $data['alat_id'],
                'jumlah' => $data['jumlah'],
                'rencana_kembali' => $data['rencana_kembali'],
                'status' => 'Menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->withErrors([
                'jumlah' => 'Stok alat tidak mencukupi.',
            ]);
        }

        return back()->with(
            'success',
            'Pengajuan berhasil dikirim dan menunggu persetujuan.'
        );
    }

    public function apiAjukan(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'mahasiswa') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya mahasiswa yang dapat mengajukan peminjaman.',
            ], 403);
        }

        $data = $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'jumlah' => 'required|integer|min:1',
            'rencana_kembali' => 'required|date',
        ]);

        $hasil = DB::transaction(function () use ($data) {
            $alat = DB::table('alats')
                ->where('id', $data['alat_id'])
                ->lockForUpdate()
                ->first();

            if (!$alat || $alat->stok_tersedia < $data['jumlah']) {
                return false;
            }

            $id = DB::table('peminjamans')->insertGetId([
                'mahasiswa_id' => Auth::id(),
                'alat_id' => $data['alat_id'],
                'jumlah' => $data['jumlah'],
                'rencana_kembali' => $data['rencana_kembali'],
                'status' => 'Menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $id;
        });

        if (!$hasil) {
            return response()->json([
                'success' => false,
                'message' => 'Stok alat tidak mencukupi.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan berhasil dikirim dan menunggu persetujuan.',
            'data' => [
                'id' => $hasil,
                'status' => 'Menunggu',
            ],
        ], 201);
    }


    // ==========================================
    // RIWAYAT PEMINJAMAN MAHASISWA
    // ==========================================

    public function riwayat(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'mahasiswa') {
            abort(403, 'Akses ditolak.');
        }

        $riwayat = DB::table('peminjamans as p')
            ->join('alats as a', 'p.alat_id', '=', 'a.id')
            ->where('p.mahasiswa_id', Auth::id())
            ->select(
                'p.id',
                'a.nama as nama_alat',
                'p.jumlah',
                'p.rencana_kembali',
                'p.status',
                'p.alasan_penolakan',
                'p.created_at'
            )
            ->orderByDesc('p.created_at')
            ->paginate(10);

        return view('lab.riwayat', compact('riwayat'));
    }


    // ==========================================
    // DAFTAR PENGAJUAN PETUGAS
    // ==========================================

    public function daftarPengajuan(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $pengajuan = DB::table('peminjamans as p')
            ->join('users as u', 'p.mahasiswa_id', '=', 'u.id')
            ->join('alats as a', 'p.alat_id', '=', 'a.id')
            ->select(
                'p.id',
                'u.name as mahasiswa',
                'a.nama as nama_alat',
                'p.jumlah',
                'p.rencana_kembali',
                'p.status',
                'p.alasan_penolakan',
                'p.created_at'
            )
            ->orderByDesc('p.created_at')
            ->paginate(10);

        return view('lab.pengajuan', compact('pengajuan'));
    }

    public function apiDaftarPengajuan(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk petugas.',
            ], 403);
        }

        $pengajuan = DB::table('peminjamans as p')
            ->join('users as u', 'p.mahasiswa_id', '=', 'u.id')
            ->join('alats as a', 'p.alat_id', '=', 'a.id')
            ->select(
                'p.id',
                'u.name as mahasiswa',
                'a.nama as nama_alat',
                'p.jumlah',
                'p.rencana_kembali',
                'p.status',
                'p.alasan_penolakan',
                'p.created_at'
            )
            ->orderByDesc('p.created_at')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar pengajuan berhasil ditampilkan.',
            'data' => $pengajuan,
        ]);
    }


    // ==========================================
    // PERSETUJUAN DAN PENOLAKAN PENGAJUAN WEB
    // ==========================================

    public function putuskanPengajuan(Request $request, int $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'aksi' => 'required|in:setujui,tolak',
            'alasan_penolakan' => 'required_if:aksi,tolak|nullable|string|max:500',
        ]);

        DB::transaction(function () use ($data, $id) {
            $peminjaman = DB::table('peminjamans')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman || $peminjaman->status !== 'Menunggu') {
                abort(422, 'Pengajuan tidak ditemukan atau sudah diproses.');
            }

            if ($data['aksi'] === 'setujui') {
                $alat = DB::table('alats')
                    ->where('id', $peminjaman->alat_id)
                    ->lockForUpdate()
                    ->first();

                if (!$alat || $alat->stok_tersedia < $peminjaman->jumlah) {
                    abort(422, 'Stok alat tidak mencukupi.');
                }

                DB::table('alats')
                    ->where('id', $peminjaman->alat_id)
                    ->decrement('stok_tersedia', $peminjaman->jumlah);

                DB::table('peminjamans')
                    ->where('id', $id)
                    ->update([
                        'status' => 'Disetujui',
                        'petugas_id' => Auth::id(),
                        'alasan_penolakan' => null,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('peminjamans')
                    ->where('id', $id)
                    ->update([
                        'status' => 'Ditolak',
                        'petugas_id' => Auth::id(),
                        'alasan_penolakan' => $data['alasan_penolakan'],
                        'updated_at' => now(),
                    ]);
            }
        });

        return redirect()
            ->route('lab.pengajuan')
            ->with(
                'success',
                $data['aksi'] === 'setujui'
                    ? 'Pengajuan berhasil disetujui.'
                    : 'Pengajuan berhasil ditolak.'
            );
    }


    // ==========================================
    // API PERSETUJUAN PENGAJUAN
    // ==========================================

    public function apiSetujui($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk petugas.',
            ], 403);
        }

        return DB::transaction(function () use ($id) {
            $peminjaman = DB::table('peminjamans')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data peminjaman tidak ditemukan.',
                ], 404);
            }

            if ($peminjaman->status !== 'Menunggu') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan sudah diproses.',
                ], 422);
            }

            $alat = DB::table('alats')
                ->where('id', $peminjaman->alat_id)
                ->lockForUpdate()
                ->first();

            if (!$alat || $alat->stok_tersedia < $peminjaman->jumlah) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok alat tidak mencukupi.',
                ], 422);
            }

            DB::table('alats')
                ->where('id', $peminjaman->alat_id)
                ->decrement('stok_tersedia', $peminjaman->jumlah);

            DB::table('peminjamans')
                ->where('id', $id)
                ->update([
                    'status' => 'Disetujui',
                    'petugas_id' => Auth::id(),
                    'alasan_penolakan' => null,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan berhasil disetujui.',
                'status' => 'Disetujui',
            ]);
        });
    }


    // ==========================================
    // API PENOLAKAN PENGAJUAN
    // ==========================================

    public function apiTolak(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk petugas.',
            ], 403);
        }

        $data = $request->validate([
            'alasan_penolakan' => 'required|string|max:500',
        ]);

        return DB::transaction(function () use ($data, $id) {
            $peminjaman = DB::table('peminjamans')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data peminjaman tidak ditemukan.',
                ], 404);
            }

            if ($peminjaman->status !== 'Menunggu') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan sudah diproses.',
                ], 422);
            }

            DB::table('peminjamans')
                ->where('id', $id)
                ->update([
                    'status' => 'Ditolak',
                    'petugas_id' => Auth::id(),
                    'alasan_penolakan' => $data['alasan_penolakan'],
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan berhasil ditolak.',
                'status' => 'Ditolak',
            ]);
        });
    }


    // ==========================================
    // API SERAH TERIMA ALAT
    // ==========================================

    public function apiSerahkan($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk petugas.',
            ], 403);
        }

        return DB::transaction(function () use ($id) {
            $peminjaman = DB::table('peminjamans')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data peminjaman tidak ditemukan.',
                ], 404);
            }

            if ($peminjaman->status !== 'Disetujui') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya peminjaman berstatus Disetujui yang dapat diserahkan.',
                ], 422);
            }

            DB::table('peminjamans')
                ->where('id', $id)
                ->update([
                    'status' => 'Dipinjam',
                    'petugas_id' => Auth::id(),
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Alat berhasil diserahkan kepada mahasiswa.',
                'status' => 'Dipinjam',
            ]);
        });
    }


    // ==========================================
    // API PENGEMBALIAN ALAT
    // ==========================================

    public function apiKembalikan($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk petugas.',
            ], 403);
        }

        return DB::transaction(function () use ($id) {
            $peminjaman = DB::table('peminjamans')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$peminjaman) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data peminjaman tidak ditemukan.',
                ], 404);
            }

            if ($peminjaman->status !== 'Dipinjam') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya alat berstatus Dipinjam yang dapat dikembalikan.',
                ], 422);
            }

            $alat = DB::table('alats')
                ->where('id', $peminjaman->alat_id)
                ->lockForUpdate()
                ->first();

            if (!$alat) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data alat tidak ditemukan.',
                ], 404);
            }

            if (
                $alat->stok_tersedia + $peminjaman->jumlah
                > $alat->stok_total
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengembalian melebihi stok total alat.',
                ], 422);
            }

            DB::table('alats')
                ->where('id', $peminjaman->alat_id)
                ->increment('stok_tersedia', $peminjaman->jumlah);

            DB::table('peminjamans')
                ->where('id', $id)
                ->update([
                    'status' => 'Dikembalikan',
                    'petugas_id' => Auth::id(),
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Alat berhasil dikembalikan.',
                'status' => 'Dikembalikan',
            ]);
        });
    }


    // ==========================================
    // PENGELOLAAN DATA ALAT OLEH PETUGAS
    // ==========================================

    public function daftarAlat()
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $alats = DB::table('alats')
            ->orderBy('nama')
            ->paginate(10);

        return view('lab.alat', compact('alats'));
    }

    // TAMBAH ALAT
    public function simpanAlat(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'stok_total' => 'required|integer|min:0',
        ]);

        DB::table('alats')->insert([
            'nama' => $data['nama'],
            'stok_total' => $data['stok_total'],
            'stok_tersedia' => $data['stok_total'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('lab.alat.index')
            ->with('success', 'Alat berhasil ditambahkan.');
    }

    // UBAH ALAT
    public function ubahAlat(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'stok_total' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($data, $id) {
            $alat = DB::table('alats')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$alat) {
                abort(404, 'Data alat tidak ditemukan.');
            }

            // Stok yang sedang dipinjam atau dipesan
            $stokTerpakai = $alat->stok_total - $alat->stok_tersedia;

            if ($data['stok_total'] < $stokTerpakai) {
                abort(
                    422,
                    'Stok total tidak boleh lebih kecil dari stok yang sedang digunakan.'
                );
            }

            DB::table('alats')
                ->where('id', $id)
                ->update([
                    'nama' => $data['nama'],
                    'stok_total' => $data['stok_total'],
                    'stok_tersedia' => $data['stok_total'] - $stokTerpakai,
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('lab.alat.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    // HAPUS ALAT
    public function hapusAlat($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'petugas') {
            abort(403, 'Akses ditolak.');
        }

        $alat = DB::table('alats')
            ->where('id', $id)
            ->first();

        if (!$alat) {
            abort(404, 'Data alat tidak ditemukan.');
        }

        $memilikiRiwayat = DB::table('peminjamans')
            ->where('alat_id', $id)
            ->exists();

        if ($memilikiRiwayat) {
            return redirect()
                ->route('lab.alat.index')
                ->with('error', 'Alat tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        DB::table('alats')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('lab.alat.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }
}
