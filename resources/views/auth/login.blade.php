<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SPPedia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;600;700&family=Lora:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sp-deep: #0b2e33;
            --sp-teal: #00808f;
            --sp-mint: #12c29b;
            --sp-mist: #eef7f6;
            --sp-ink: #1c2b2d;
        }
        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--sp-mist);
            color: var(--sp-ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .font-lora { font-family: 'Lora', serif; }
        .login-card {
            max-width: 430px;
            width: 100%;
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(11, 46, 51, 0.08);
        }
        .login-header {
            background-color: var(--sp-deep);
            color: #ffffff;
            padding: 2rem 1.5rem;
            text-align: center;
        }
        .brand-badge {
            width: 52px;
            height: 52px;
            background-color: var(--sp-mint);
            color: var(--sp-deep);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
        }
        .btn-sp {
            background-color: var(--sp-teal);
            border-color: var(--sp-teal);
            color: #fff;
            font-weight: 700;
            padding: 0.65rem;
        }
        .btn-sp:hover {
            background-color: #006875;
            border-color: #006875;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container px-3">
        <div class="card login-card mx-auto">
            <div class="login-header">
                <div class="brand-badge">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <h3 class="font-lora fw-bold mb-1">SPPedia</h3>
                <p class="small mb-0 opacity-75">Sistem Manajemen Keuangan & Anggaran Sekolah</p>
            </div>
            <div class="card-body p-4">
                @if(session('sukses'))
                    <div class="alert alert-success small">{{ session('sukses') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger small">{{ session('error') }}</div>
                @endif

                <form action="{{ route('login.proses') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-regular fa-envelope text-muted"></i></span>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@sppedia.test" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-lock text-muted"></i></span>
                            <input type="password" name="password" id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="••••••••" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-sp w-100 rounded-3">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk ke Sistem
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>