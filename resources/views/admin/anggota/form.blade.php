@extends('layouts.app')
@section('title', isset($anggota) ? 'Edit Anggota' : 'Tambah Anggota')
@section('page-title', isset($anggota) ? 'Edit Anggota' : 'Tambah Anggota')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-7 col-lg-9">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title">
                    <i class="fas fa-{{ isset($anggota) ? 'edit' : 'user-plus' }} me-2 text-primary"></i>
                    {{ isset($anggota) ? 'Edit Data Anggota' : 'Tambah Anggota Baru' }}
                </h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ isset($anggota) ? route('admin.anggota.update', $anggota->id) : route('admin.anggota.store') }}">
                    @csrf
                    @if(isset($anggota)) @method('PUT') @endif
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nis') is-invalid @enderror"
                                name="nis" value="{{ old('nis', $anggota->nis ?? '') }}" required>
                            @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nama Anggota <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_anggota') is-invalid @enderror"
                                name="nama_anggota" value="{{ old('nama_anggota', $anggota->nama_anggota ?? '') }}" required>
                            @error('nama_anggota')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kelas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('kelas') is-invalid @enderror"
                                name="kelas" value="{{ old('kelas', $anggota->kelas ?? '') }}" required>
                            @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('jurusan') is-invalid @enderror"
                                name="jurusan" value="{{ old('jurusan', $anggota->jurusan ?? '') }}" required>
                            @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                name="username" value="{{ old('username', $anggota->username ?? '') }}" required>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password {{ isset($anggota) ? '(kosongkan jika tidak diubah)' : '' }} <span class="text-danger">{{ isset($anggota) ? '' : '*' }}</span></label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                name="password" {{ isset($anggota) ? '' : 'required' }}>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" name="password_confirmation">
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>{{ isset($anggota) ? 'Update' : 'Simpan' }}
                        </button>
                        <a href="{{ route('admin.anggota.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection