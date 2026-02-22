<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $transaksis = Transaksi::with(['anggota', 'buku'])
            ->when($request->search, fn($q) =>
                $q->where('nis', 'like', "%{$request->search}%")
                  ->orWhereHas('anggota', fn($aq) =>
                      $aq->where('nama_anggota', 'like', "%{$request->search}%")
                  )
            )
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15);

        return view('admin.transaksi.index', compact('transaksis'));
    }
}