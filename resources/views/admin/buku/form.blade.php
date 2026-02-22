@extends('layouts.app')
@section('title', isset($buku) ? 'Edit Buku' : 'Tambah Buku')
@section('page-title', isset($buku) ? 'Edit Buku' : 'Tambah Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-7 col-lg-9">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">
                    <i class="fas fa-{{ isset($buku) ? 'edit' : 'plus-circle' }} me-2 text-primary"></i>
                    {{ isset($buku) ? 'Edit Data Buku' : 'Tambah Buku Baru' }}
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ isset($buku) ? route('admin.buku.update', $buku->id) : route('admin.buku.store') }}">
                    @csrf
                    @if(isset($buku)) @method('PUT') @endif
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Buku <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kode_buku') is-invalid @enderror"
                                name="kode_buku" value="{{ old('kode_buku', $buku->kode_buku ?? '') }}" placeholder="Contoh: BK-001" required>
                            @error('kode_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('tahun') is-invalid @enderror"
                                name="tahun" value="{{ old('tahun', $buku->tahun ?? date('Y')) }}" min="1900" max="{{ date('Y') }}" required>
                            @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('judul_buku') is-invalid @enderror"
                                name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku ?? '') }}" placeholder="Masukkan judul buku" required>
                            @error('judul_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pengarang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('pengarang') is-invalid @enderror"
                                name="pengarang" value="{{ old('pengarang', $buku->pengarang ?? '') }}" placeholder="Nama pengarang" required>
                            @error('pengarang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Penerbit <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('penerbit') is-invalid @enderror"
                                name="penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}" placeholder="Nama penerbit" required>
                            @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ isset($buku) ? 'Update Buku' : 'Simpan Buku' }}
                        </button>
                        <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection