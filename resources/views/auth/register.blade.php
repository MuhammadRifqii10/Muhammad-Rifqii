<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pangestu Venture | Register</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('adminLTE/dist/css/adminlte.css') }}">
    
    @vite(['resources/css/app.css'])
</head>
<body class="register-page">
    <div class="register-box">
        <div class="card auth-card shadow-lg">
            <div class="card-header text-center border-0 pt-5 pb-4 bg-white">
                <div class="brand-title">
                    Pangestu<span class="brand-accent">Venture</span>
                </div>
                <p class="text-muted small mt-2">Create your account</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('register') }}" method="post">
                    @csrf
                    <div class="form-group mb-3">
                        <label class="form-label small fw-bold text-secondary">Full Name</label>
                        <div class="input-group">
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Full name" value="{{ old('name') }}" required>
                            <div class="input-group-text"><span class="bi bi-person"></span></div>
                        </div>
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label small fw-bold text-secondary">Email Address</label>
                        <div class="input-group">
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="email@example.com" value="{{ old('email') }}" required>
                            <div class="input-group-text"><span class="bi bi-envelope"></span></div>
                        </div>
                        @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min. 8 char" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-secondary">Confirm</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-2">CREATE ACCOUNT</button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="mb-0 small">Already have an account? <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-primary">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>