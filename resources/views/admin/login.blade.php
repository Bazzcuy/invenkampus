<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Panel - InvenKampus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="admin-body" style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:linear-gradient(135deg, #16a34a, #15803d)">
    <div style="background:white;border-radius:16px;padding:2.5rem;width:100%;max-width:400px;box-shadow:0 10px 40px rgba(0,0,0,0.2)">
        <div style="text-align:center;margin-bottom:2rem">
            <i class="bi bi-shield-check" style="font-size:3rem;color:#16a34a"></i>
            <h2 style="font-weight:800;margin-top:.8rem;color:#333">Admin Login</h2>
            <p style="color:#888;font-size:.9rem">InvenKampus Admin Panel</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger" style="background:#fde8e8;color:#e74a3b;border:1px solid #f5c6cb;border-radius:8px;padding:.6rem 1rem;margin-bottom:1rem;font-size:.85rem">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" style="background:#fde8e8;color:#e74a3b;border:1px solid #f5c6cb;border-radius:8px;padding:.6rem 1rem;margin-bottom:1rem;font-size:.85rem">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold small">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="admin@invenkampus.ac.id">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold small">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold" style="background:linear-gradient(135deg, #16a34a, #15803d);border:none;padding:.7rem">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>
