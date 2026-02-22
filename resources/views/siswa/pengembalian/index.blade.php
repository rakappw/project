@extends('layouts.app')
@section('title', 'Pengembalian Buku')
@section('page-title', 'Pengembalian Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="card-title"><i class="fas fa-undo me-2 text-primary"></i>Daftar Buku yang Perlu Dikembalikan</h6>
    </div>
    <div class="card-body p-0">
        @if($pinjamanAktif->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Buku</th><th>Pengarang</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Sisa</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach($pinjamanAktif as $p)
                    @php
                        $tglKembali = \Carbon\Carbon::parse($p->tanggal_kembali);
                        $isOverdue  = $tglKembali->isPast();
                        $daysLeft   = abs($tglKembali->diffInDays(now()));
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="book-cover">📚</div>
                                <span style="font-size:0.85rem;font-weight:600">{{ $p->buku->judul_buku ?? '-' }}</span>
                            </div>
                        </td>
                        <td style="font-size:0.84rem">{{ $p->buku->pengarang ?? '-' }}</td>
                        <td style="font-size:0.83rem">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        <td style="font-size:0.83rem">
                            <span class="{{ $isOverdue ? 'text-danger fw-bold' : '' }}">{{ $tglKembali->format('d M Y') }}</span>
                        </td>
                        <td>
                            @if($isOverdue)
                                <span class="badge bg-danger">Terlambat {{ $daysLeft }} hari</span>
                            @else
                                <span class="badge bg-info text-white">{{ $daysLeft }} hari lagi</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('siswa.pengembalian.store', $p->id) }}" method="POST"
                                onsubmit="return confirm('Kembalikan buku ini sekarang?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="fas fa-check me-1"></i>Kembalikan
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-check-circle d-block" style="color:#0e9f6e"></i>
            <h6>Tidak ada buku yang perlu dikembalikan</h6>
            <p>Semua buku sudah dikembalikan</p>
            <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-primary btn-sm mt-2">
                <i class="fas fa-book me-1"></i>Pinjam Buku Baru
            </a>
        </div>
        @endif
    </div>
</div>
@endsection