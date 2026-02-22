<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Sekolah Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; margin: 0; min-height: 100vh; background: #f0f4ff; }
        .login-wrapper { min-height: 100vh; display: flex; }
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #1e3a8a 0%, #1a56db 50%, #3b82f6 100%);
            display: flex; flex-direction: column; justify-content: center;
            align-items: center; padding: 48px; position: relative; overflow: hidden;
        }
        .left-panel::before { content: ''; position: absolute; top: -80px; right: -80px; width: 300px; height: 300px; border-radius: 50%; background: rgba(255,255,255,0.05); }
        .left-panel::after  { content: ''; position: absolute; bottom: -100px; left: -60px; width: 350px; height: 350px; border-radius: 50%; background: rgba(255,255,255,0.05); }
        .left-panel-content { position: relative; z-index: 1; text-align: center; color: #fff; max-width: 380px; }
        .brand-icon { width: 80px; height: 80px; background: rgba(255,255,255,0.15); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; font-size: 2.5rem; border: 1px solid rgba(255,255,255,0.2); }
        .left-panel-content h2 { font-size: 1.8rem; font-weight: 700; margin-bottom: 12px; }
        .left-panel-content p { opacity: 0.8; font-size: 0.95rem; line-height: 1.7; }
        .feature-list { list-style: none; padding: 0; margin: 28px 0 0; text-align: left; }
        .feature-list li { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; font-size: 0.88rem; opacity: 0.9; }
        .feature-list li i { width: 32px; height: 32px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .right-panel { width: 480px; background: #fff; display: flex; flex-direction: column; justify-content: center; padding: 48px; }
        .login-header { margin-bottom: 32px; }
        .login-header h3 { font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        .login-header p { color: #64748b; font-size: 0.9rem; }
        .role-selector { display: flex; background: #f1f5f9; border-radius: 10px; padding: 4px; margin-bottom: 28px; }
        .role-btn { flex: 1; padding: 10px; border: none; background: transparent; border-radius: 8px; font-size: 0.875rem; font-weight: 500; cursor: pointer; color: #64748b; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .role-btn.active { background: #fff; color: #1a56db; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .input-icon { position: relative; }
        .input-icon i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.9rem; z-index: 2; }
        .input-icon input { padding-left: 40px; }
        .form-control { width: 100%; border-radius: 10px; border: 1.5px solid #e2e8f0; font-size: 0.875rem; padding: 11px 14px; transition: all 0.2s; font-family: 'Inter', sans-serif; }
        .form-control:focus { border-color: #1a56db; box-shadow: 0 0 0 3px rgba(26,86,219,0.1); outline: none; }
        .btn-login { width: 100%; background: linear-gradient(135deg, #1a56db, #3b82f6); color: #fff; border: none; border-radius: 10px; padding: 13px; font-size: 0.95rem; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: 'Inter', sans-serif; }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(26,86,219,0.3); }
        .divider { text-align: center; position: relative; margin: 24px 0; }
        .divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #e2e8f0; }
        .divider span { position: relative; background: #fff; padding: 0 12px; color: #94a3b8; font-size: 0.82rem; }
        .btn-register { width: 100%; background: transparent; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 12px; font-size: 0.875rem; font-weight: 500; cursor: pointer; color: #1a56db; transition: all 0.2s; font-family: 'Inter', sans-serif; text-decoration: none; display: block; text-align: center; }
        .btn-register:hover { background: #f0f7ff; border-color: #1a56db; }
        .alert { border-radius: 10px; border: none; padding: 12px 16px; font-size: 0.875rem; margin-bottom: 20px; }
        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 32px 24px; }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="left-panel">
        <div class="left-panel-content">
            <div class="brand-icon"><i class="fas fa-book-open"></i></div>
            <h2>Perpustakaan Sekolah Digital</h2>
            <p>Platform manajemen perpustakaan modern untuk memudahkan peminjaman dan pengelolaan buku sekolah.</p>
            <ul class="feature-list">
                <li><i class="fas fa-check"></i> Peminjaman buku mudah & cepat</li>
                <li><i class="fas fa-check"></i> Katalog buku lengkap & terorganisir</li>
                <li><i class="fas fa-check"></i> Kelola anggota dengan efisien</li>
                <li><i class="fas fa-check"></i> Riwayat transaksi real-time</li>
            </ul>
        </div>
    </div>

    <div class="right-panel">
        <div class="login-header">
            <h3>Selamat Datang 👋</h3>
            <p>Masuk ke akun Anda untuk melanjutkan</p>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
        </div>
        @endif

        <div class="role-selector">
            <button type="button" class="role-btn active" id="btnAdmin" onclick="setRole('admin')">
                <i class="fas fa-user-shield"></i> Admin
            </button>
            <button type="button" class="role-btn" id="btnSiswa" onclick="setRole('siswa')">
                <i class="fas fa-user-graduate"></i> Siswa
            </button>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="role" id="roleInput" value="admin">
            <div class="form-group">
                <label class="form-label">Username</label>
                <div class="input-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" class="form-control" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" name="password" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk
            </button>
        </form>

        <div class="divider"><span>Belum punya akun?</span></div>
        <a href="{{ route('register') }}" class="btn-register">
            <i class="fas fa-user-plus me-2"></i>Daftar sebagai Siswa
        </a>
        <p class="text-center text-muted mt-4" style="font-size:0.78rem">&copy; {{ date('Y') }} Perpustakaan Sekolah Digital</p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function setRole(role) {
    document.getElementById('roleInput').value = role;
    document.getElementById('btnAdmin').classList.toggle('active', role === 'admin');
    document.getElementById('btnSiswa').classList.toggle('active', role === 'siswa');
}
</script>
</body>
</html>