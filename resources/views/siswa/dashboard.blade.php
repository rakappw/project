@extends('layouts.app')
@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')

@section('content')
<div class="card border-0 mb-4" style="background:linear-gradient(135deg,#1a56db,#3b82f6);color:#fff">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col">
                <p class="mb-1 opacity-75" style="font-size:0.85rem">Selamat datang,</p>
                <h4 class="fw-bold mb-1">{{ auth()->user()->nama_anggota }} 👋</h4>
                <p class="mb-0 opacity-75" style="font-size:0.85rem">
                    NIS: {{ auth()->user()->nis }} &bull; {{ auth()->user()->kelas }} - {{ auth()->user()->jurusan }}
                </p>
            </div>
            <div class="col-auto d-none d-md-block">
                <div style="width:80px;height:80px;background:rgba(255,255,255,0.15);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:2.5rem">🎓</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-4">
        <div class="stat-card bg-blue-gradient">
            <div class="icon"><i class="fas fa-book-reader"></i></div>
            <h3>{{ $sedangDipinjam }}</h3>
            <p>Buku Sedang Dipinjam</p>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card bg-green-gradient">
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <h3>{{ $sudahDikembalikan }}</h3>
            <p>Buku Dikembalikan</p>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card bg-orange-gradient">
            <div class="icon"><i class="fas fa-exchange-alt"></i></div>
            <h3>{{ $totalPeminjaman }}</h3>
            <p>Total Peminjaman</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="card-title mb-0"><i class="fas fa-book me-2 text-primary"></i>Buku Yang Sedang Dipinjam</h6>
                <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($pinjamanAktif->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($pinjamanAktif as $p)
                            @php
                                $tglKembali = \Carbon\Carbon::parse($p->tanggal_kembali);
                                $isOverdue  = $tglKembali->isPast();
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="book-cover">📚</div>
                                        <div>
                                            <div style="font-size:0.85rem;font-weight:600">{{ $p->buku->judul_buku ?? '-' }}</div>
                                            <div style="font-size:0.75rem;color:#94a3b8">{{ $p->buku->pengarang ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-size:0.83rem">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                                <td style="font-size:0.83rem">
                                    <span class="{{ $isOverdue ? 'text-danger fw-bold' : '' }}">{{ $tglKembali->format('d M Y') }}</span>
                                    @if($isOverdue)<span class="badge bg-danger ms-1" style="font-size:0.7rem">Terlambat</span>@endif
                                </td>
                                <td><span class="badge bg-warning text-dark">Dipinjam</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-book-open d-block"></i>
                    <h6>Tidak ada peminjaman aktif</h6>
                    <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-primary btn-sm mt-2">
                        <i class="fas fa-plus me-1"></i>Pinjam Buku
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0"><i class="fas fa-bolt me-2 text-warning"></i>Menu Utama</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('siswa.peminjaman.index') }}" class="card border text-decoration-none p-3" style="border-radius:10px!important;transition:all 0.2s" onmouseover="this.style.background='#f0f7ff'" onmouseout="this.style.background=''">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:44px;height:44px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem">📖</div>
                            <div>
                                <div style="font-size:0.9rem;font-weight:600;color:#1e293b">Pinjam Buku</div>
                                <div style="font-size:0.78rem;color:#64748b">Cari dan pinjam buku</div>
                            </div>
                            <i class="fas fa-chevron-right ms-auto text-muted"></i>
                        </div>
                    </a>
                    <a href="{{ route('siswa.pengembalian.index') }}" class="card border text-decoration-none p-3" style="border-radius:10px!important;transition:all 0.2s" onmouseover="this.style.background='#f0fff4'" onmouseout="this.style.background=''">
                        <div class="d-flex align-items-center gap-3">
                            <div style="width:44px;height:44px;background:#d1fae5;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.2rem">🔄</div>
                            <div>
                                <div style="font-size:0.9rem;font-weight:600;color:#1e293b">Kembalikan Buku</div>
                                <div style="font-size:0.78rem;color:#64748b">Proses pengembalian</div>
                            </div>
                            <i class="fas fa-chevron-right ms-auto text-muted"></i>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection