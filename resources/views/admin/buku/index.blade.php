@extends('layouts.app')
@section('title', 'Kelola Data Buku')
@section('page-title', 'Kelola Data Buku')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between">
        <h6 class="card-title mb-0"><i class="fas fa-book me-2 text-primary"></i>Daftar Buku Perpustakaan</h6>
        <div class="d-flex gap-2 align-items-center">
            <form method="GET" class="d-flex gap-2">
                <div class="input-group" style="width:260px">
                    <span class="input-group-text bg-white border-end-0" style="border-radius:8px 0 0 8px">
                        <i class="fas fa-search text-muted" style="font-size:0.85rem"></i>
                    </span>
                    <input type="text" class="form-control border-start-0 ps-0" name="search"
                        value="{{ request('search') }}" placeholder="Cari judul, pengarang..."
                        style="border-radius:0 8px 8px 0">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            </form>
            <a href="{{ route('admin.buku.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Buku
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukus as $i => $buku)
                    <tr>
                        <td>{{ $bukus->firstItem() + $i }}</td>
                        <td><code style="background:#f1f5f9;padding:3px 8px;border-radius:4px;font-size:0.8rem">{{ $buku->kode_buku }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="book-cover">📖</div>
                                <span style="font-weight:600;font-size:0.875rem">{{ $buku->judul_buku }}</span>
                            </div>
                        </td>
                        <td style="font-size:0.875rem">{{ $buku->pengarang }}</td>
                        <td style="font-size:0.875rem">{{ $buku->penerbit }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $buku->tahun }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.buku.destroy', $buku->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus buku ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-book d-block"></i>
                            <h6>Belum ada data buku</h6>
                            <a href="{{ route('admin.buku.create') }}" class="btn btn-primary btn-sm mt-2">
                                <i class="fas fa-plus me-1"></i>Tambah Buku
                            </a>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($bukus->hasPages())
    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Menampilkan {{ $bukus->firstItem() }}-{{ $bukus->lastItem() }} dari {{ $bukus->total() }} buku</small>
            {{ $bukus->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>
@endsection