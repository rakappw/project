<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Perpustakaan Sekolah Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; background: linear-gradient(135deg, #f0f4ff, #e8f0fe); display: flex; align-items: center; justify-content: center; padding: 24px; }
        .register-card { background: #fff; border-radius: 20px; box-shadow: 0 10px 40px rgba(26,86,219,0.1); padding: 40px; width: 100%; max-width: 520px; }
        .register-header { text-align: center; margin-bottom: 32px; }
        .register-icon { width: 64px; height: 64px; background: linear-gradient(135deg, #1a56db, #3b82f6); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; font-size: 1.8rem; color: #fff; }
        .register-header h3 { font-size: 1.4rem; font-weight: 700; color: #1e293b; margin-bottom: 6px; }
        .register-header p { color: #64748b; font-size: 0.875rem; }
        .form-label { font-size: 0.84rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-control, .form-select { border-radius: 10px; border: 1.5px solid #e2e8f0; font-size: 0.875rem; padding: 10px 14px; font-family: 'Inter', sans-serif; transition: all 0.2s; }
        .form-control:focus, .form-select:focus { border-color: #1a56db; box-shadow: 0 0 0 3px rgba(26,86,219,0.1); }
        .btn-register { width: 100%; background: linear-gradient(135deg, #1a56db, #3b82f6); color: #fff; border: none; border-radius: 10px; padding: 13px; font-size: 0.95rem; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: 'Inter', sans-serif; margin-top: 8px; }
        .btn-register:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(26,86,219,0.3); }
        .login-link { text-align: center; margin-top: 20px; font-size: 0.875rem; color: #64748b; }
        .login-link a { color: #1a56db; font-weight: 600; text-decoration: none; }
        .alert { border-radius: 10px; border: none; padding: 12px 16px; font-size: 0.875rem; }
    </style>
</head>
<body>
<div class="register-card">
    <div class="register-header">
        <div class="register-icon"><i class="fas fa-user-graduate"></i></div>
        <h3>Daftar Anggota Baru</h3>
        <p>Isi data diri Anda untuk mendaftar sebagai anggota</p>
    </div>

    @if($errors->any())
    <div class="alert alert-danger mb-3">
        <i class="fas fa-exclamation-circle me-2"></i>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NIS <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nis" value="{{ old('nis') }}" placeholder="Nomor Induk Siswa" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nama_anggota" value="{{ old('nama_anggota') }}" placeholder="Nama lengkap" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Kelas <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="kelas" value="{{ old('kelas') }}" placeholder="Contoh: XI" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="jurusan" value="{{ old('jurusan') }}" placeholder="Contoh: RPL" required>
            </div>
            <div class="col-12">
                <label class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="username" value="{{ old('username') }}" placeholder="Buat username unik" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password" placeholder="Minimal 6 karakter" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" name="password_confirmation" placeholder="Ulangi password" required>
            </div>
        </div>
        <button type="submit" class="btn-register mt-3">
            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
        </button>
    </form>

    <div class="login-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>