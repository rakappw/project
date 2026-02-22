<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index()
    {
        $bukus        = Buku::orderBy('judul_buku')->get();
        $peminjamans  = Transaksi::where('id_anggota_fk', Auth::id())
                            ->with('buku')->latest()->paginate(10);

        return view('siswa.peminjaman.index', compact('bukus', 'peminjamans'));
    }

    public function create()
    {
        return redirect()->route('siswa.peminjaman.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku'         => 'required|exists:bukus,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        ]);

        $user   = Auth::user();
        $exists = Transaksi::where('id_anggota_fk', $user->id)
                           ->where('id_buku', $request->id_buku)
                           ->where('status', 'dipinjam')->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah meminjam buku ini dan belum mengembalikannya.');
        }

        $count       = Transaksi::count() + 1;
        $idTransaksi = 'TRX' . str_pad($count, 5, '0', STR_PAD_LEFT);

        Transaksi::create([
            'id_transaksi'    => $idTransaksi,
            'nis'             => $user->nis,
            'id_buku'         => $request->id_buku,
            'id_anggota_fk'   => $user->id,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status'          => 'dipinjam',
        ]);

        return redirect()->route('siswa.peminjaman.index')
                         ->with('success', 'Peminjaman berhasil dicatat!');
    }
}