@extends('layouts.app')
@section('title', 'Kelola Anggota')
@section('page-title', 'Kelola Anggota')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap gap-3 align-items-center justify-content-between">
        <h6 class="card-title mb-0"><i class="fas fa-users me-2 text-primary"></i>Daftar Anggota Perpustakaan</h6>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <div class="input-group" style="width:240px">
                    <span class="input-group-text bg-white border-end-0" style="border-radius:8px 0 0 8px">
                        <i class="fas fa-search text-muted" style="font-size:0.85rem"></i>
                    </span>
                    <input type="text" class="form-control border-start-0 ps-0" name="search"
                        value="{{ request('search') }}" placeholder="Cari nama, NIS..."
                        style="border-radius:0 8px 8px 0">
                </div>
                <button class="btn btn-primary"><i class="fas fa-search"></i></button>
            </form>
            <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th><th>NIS</th><th>Nama Anggota</th>
                        <th>Kelas</th><th>Jurusan</th><th>Username</th><th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggotas as $a)
                    <tr>
                        <td style="font-size:0.85rem">{{ $a->id_anggota }}</td>
                        <td style="font-size:0.85rem">{{ $a->nis }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.8rem;color:#1d4ed8;font-weight:700;flex-shrink:0">
                                    {{ strtoupper(substr($a->nama_anggota, 0, 1)) }}
                                </div>
                                <span style="font-size:0.875rem;font-weight:500">{{ $a->nama_anggota }}</span>
                            </div>
                        </td>
                        <td style="font-size:0.85rem">{{ $a->kelas }}</td>
                        <td style="font-size:0.85rem">{{ $a->jurusan }}</td>
                        <td><code style="background:#f1f5f9;padding:3px 8px;border-radius:4px;font-size:0.8rem">{{ $a->username }}</code></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.anggota.edit', $a->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.anggota.destroy', $a->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus anggota ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7">
                        <div class="empty-state"><i class="fas fa-users d-block"></i><h6>Belum ada anggota</h6></div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($anggotas->hasPages())
    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">{{ $anggotas->firstItem() }}-{{ $anggotas->lastItem() }} dari {{ $anggotas->total() }}</small>
            {{ $anggotas->withQueryString()->links() }}
        </div>
    </div>
    @endif
</div>
@endsection