<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    public function index()
    {
        $pinjamanAktif = Transaksi::where('id_anggota_fk', Auth::id())
                                  ->where('status', 'dipinjam')
                                  ->with('buku')->get();

        return view('siswa.pengembalian.index', compact('pinjamanAktif'));
    }

    public function store(Transaksi $transaksi)
    {
        abort_if($transaksi->id_anggota_fk !== Auth::id(), 403);

        $status = now()->gt($transaksi->tanggal_kembali) ? 'terlambat' : 'dikembalikan';
        $transaksi->update(['status' => $status]);

        $msg = $status === 'terlambat'
             ? 'Buku dikembalikan (terlambat).'
             : 'Buku berhasil dikembalikan!';

        return redirect()->route('siswa.pengembalian.index')->with('success', $msg);
    }
}