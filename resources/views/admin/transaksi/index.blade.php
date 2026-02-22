@extends('layouts.app')
@section('title', 'Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between">
        <h6 class="card-title mb-0"><i class="fas fa-exchange-alt me-2 text-primary"></i>Data Transaksi Peminjaman</h6>
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <div class="input-group" style="width:220px">
                <span class="input-group-text bg-white border-end-0" style="border-radius:8px 0 0 8px">
                    <i class="fas fa-search text-muted" style="font-size:0.85rem"></i>
                </span>
                <input type="text" class="form-control border-start-0 ps-0" name="search"
                    value="{{ request('search') }}" placeholder="Cari NIS, nama..."
                    style="border-radius:0 8px 8px 0">
            </div>
            <select name="status" class="form-select" style="width:140px">
                <option value="">Semua Status</option>
                <option value="dipinjam"     {{ request('status')=='dipinjam'     ? 'selected':'' }}>Dipinjam</option>
                <option value="dikembalikan" {{ request('status')=='dikembalikan' ? 'selected':'' }}>Dikembalikan</option>
                <option value="terlambat"    {{ request('status')=='terlambat'    ? 'selected':'' }}>Terlambat</option>
            </select>
            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID Transaksi</th><th>NIS</th><th>Nama Anggota</th>
                        <th>Kelas</th><th>Jurusan</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                    <tr>
                        <td><span class="badge bg-light text-dark border">#{{ $t->id_transaksi }}</span></td>
                        <td style="font-size:0.85rem">{{ $t->nis }}</td>
                        <td style="font-size:0.85rem;font-weight:600">{{ $t->anggota->nama_anggota ?? '-' }}</td>
                        <td style="font-size:0.85rem">{{ $t->anggota->kelas ?? '-' }}</td>
                        <td style="font-size:0.85rem">{{ $t->anggota->jurusan ?? '-' }}</td>
                        <td style="font-size:0.83rem">{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d M Y') }}</td>
                        <td style="font-size:0.83rem">{{ \Carbon\Carbon::parse($t->tanggal_kembali)->format('d M Y') }}</td>
                        <td>
                            @if($t->status == 'dipinjam')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @elseif($t->status == 'dikembalikan')
                                <span class="badge bg-success">Dikembalikan</span>
                            @else
                                <span class="badge bg-danger">Terlambat</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8">
                        <div class="empty-state"><i class="fas fa-inbox d-block"></i><h6>Belum ada transaksi</h6></div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transaksis->hasPages())
    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">{{ $transaksis->firstItem() }}-{{ $transaksis->lastItem() }} dari {{ $transaksis->total() }}</small>
            {{ $transaksis->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>
@endsection