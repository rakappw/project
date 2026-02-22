@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-blue-gradient">
            <div class="icon"><i class="fas fa-book"></i></div>
            <h3>{{ $totalBuku }}</h3>
            <p>Total Koleksi Buku</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-green-gradient">
            <div class="icon"><i class="fas fa-users"></i></div>
            <h3>{{ $totalAnggota }}</h3>
            <p>Total Anggota</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-purple-gradient">
            <div class="icon"><i class="fas fa-book-reader"></i></div>
            <h3>{{ $bukuDipinjam }}</h3>
            <p>Buku Dipinjam</p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card bg-orange-gradient">
            <div class="icon"><i class="fas fa-exchange-alt"></i></div>
            <h3>{{ $totalTransaksi }}</h3>
            <p>Total Transaksi</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title"><i class="fas fa-clock me-2 text-primary"></i>Transaksi Terbaru</h6>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($transaksiTerbaru->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th><th>Anggota</th><th>Kelas</th>
                                <th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksiTerbaru as $t)
                            <tr>
                                <td><span class="badge bg-light text-dark border">#{{ $t->id_transaksi }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:30px;height:30px;background:#dbeafe;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;color:#1d4ed8;font-weight:700;flex-shrink:0">
                                            {{ strtoupper(substr($t->anggota->nama_anggota ?? 'A', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div style="font-size:0.85rem;font-weight:500">{{ $t->anggota->nama_anggota ?? '-' }}</div>
                                            <div style="font-size:0.75rem;color:#94a3b8">NIS: {{ $t->nis }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:0.82rem">{{ $t->anggota->kelas ?? '-' }}</td>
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-inbox d-block"></i>
                    <h6>Belum ada transaksi</h6>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="card-title"><i class="fas fa-bolt me-2 text-warning"></i>Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.buku.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Buku Baru
                    </a>
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-2"></i>Lihat Semua Transaksi
                    </a>
                    <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-users me-2"></i>Kelola Anggota
                    </a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h6 class="card-title"><i class="fas fa-star me-2 text-warning"></i>Buku Populer</h6>
            </div>
            <div class="card-body p-0">
                @forelse($bukuPopuler as $buku)
                <div class="d-flex align-items-center gap-3 p-3 border-bottom" style="border-color:#f1f5f9!important">
                    <div class="book-cover">📚</div>
                    <div style="flex:1;min-width:0">
                        <div style="font-size:0.85rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $buku->judul_buku }}</div>
                        <div style="font-size:0.75rem;color:#94a3b8">{{ $buku->pengarang }}</div>
                    </div>
                    <span class="badge bg-primary rounded-pill">{{ $buku->transaksis_count }}x</span>
                </div>
                @empty
                <div class="p-3 text-center text-muted" style="font-size:0.85rem">Belum ada data</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection