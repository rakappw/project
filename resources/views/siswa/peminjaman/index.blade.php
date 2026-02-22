@extends('layouts.app')
@section('title', 'Peminjaman Buku')
@section('page-title', 'Peminjaman Buku')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title"><i class="fas fa-plus-circle me-2 text-primary"></i>Pinjam Buku Baru</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('siswa.peminjaman.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pilih Buku <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_buku') is-invalid @enderror" name="id_buku" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($bukus as $b)
                            <option value="{{ $b->id }}" {{ old('id_buku') == $b->id ? 'selected' : '' }}>
                                [{{ $b->kode_buku }}] {{ $b->judul_buku }}
                            </option>
                            @endforeach
                        </select>
                        @error('id_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                            name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                        @error('tanggal_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                            name="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}" required>
                        @error('tanggal_kembali')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-book me-2"></i>Ajukan Peminjaman
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title"><i class="fas fa-history me-2 text-primary"></i>Riwayat Peminjaman</h6>
            </div>
            <div class="card-body p-0">
                @if($peminjamans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamans as $p)
                            <tr>
                                <td>
                                    <div style="font-size:0.83rem;font-weight:600">{{ $p->buku->judul_buku ?? '-' }}</div>
                                    <div style="font-size:0.73rem;color:#94a3b8">{{ $p->buku->pengarang ?? '' }}</div>
                                </td>
                                <td style="font-size:0.82rem">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                                <td style="font-size:0.82rem">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                                <td>
                                    @if($p->status == 'dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @elseif($p->status == 'dikembalikan')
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
                    <i class="fas fa-book-open d-block"></i>
                    <h6>Belum ada riwayat peminjaman</h6>
                </div>
                @endif
            </div>
            @if($peminjamans->hasPages())
            <div class="card-footer bg-white">{{ $peminjamans->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection