<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login SIPAS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>

        body {
            background: #f0fdf4;
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 35px rgba(0,0,0,.08);
        }

        .logo {
            width: 65px;
            height: 65px;
            background: #166534;
            color: white;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: auto;
        }

        .btn-login {
            background: #166534;
            color: white;
            border: none;
        }

        .btn-login:hover {
            background: #14532d;
            color: white;
        }

        .form-control {
            padding: 12px;
        }

    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-card">

        <div class="text-center mb-4">

            <div class="logo mb-3">
                <i class="bi bi-recycle"></i>
            </div>

            <h3 class="fw-bold">SIPAS</h3>

            <p class="text-secondary">
                Sistem Informasi Analisis Penyebaran Sampah
            </p>

            <h5 class="mt-4">Login Pengguna</h5>

            <small class="text-secondary">
                Silakan masuk menggunakan akun Anda.
            </small>

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">Email</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Masukkan email"
                       value="{{ old('email') }}"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-login w-100 py-3 fw-bold">

                <i class="bi bi-box-arrow-in-right me-2"></i>
                Login

            </button>

        </form>

        <div class="text-center mt-3">
            <p class="mb-0">
            Belum punya akun?
                <a href="{{ route('register') }}" class="text-success fw-bold">
                    Daftar di sini
                </a>
             </p>
        </div>

        <div class="text-center mt-4">

            <small class="text-secondary">
                SIPAS &copy; {{ date('Y') }}
            </small>

        </div>

    </div>

</div>

</body>
</html>