<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Digital Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #fff8fa;
            padding: 2rem 1rem;
        }

        .card-register {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 44px 40px;
            border-radius: 20px;
            border: 1px solid #f0e0e8;
            box-shadow: 0 4px 20px rgba(201, 91, 145, 0.07);
        }

        /* Logo */
        .logo-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            color: #c95b91;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        /* Judul */
        .card-title {
            text-align: center;
            font-size: 26px;
            font-weight: 700;
            color: #2c2c2c;
            margin-bottom: 4px;
        }

        .card-subtitle {
            text-align: center;
            font-size: 14px;
            color: #999;
            margin-bottom: 6px;
        }

        .title-underline {
            width: 50px;
            height: 3px;
            background-color: #c95b91;
            border-radius: 2px;
            margin: 0 auto 28px;
        }

        /* Alert */
        .alert {
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-danger {
            background-color: #fff5f7;
            color: #9b1c3a;
            border: 1px solid #fecdd3;
        }

        /* Form */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 7px;
        }

        /* Input putih, oval */
        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #e8d0da;
            border-radius: 25px;
            font-size: 14px;
            color: #333;
            background-color: #ffffff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus {
            border-color: #c95b91;
            box-shadow: 0 0 0 3px rgba(201, 91, 145, 0.1);
        }

        .form-group input::placeholder {
            color: #c0a0b0;
        }

        /* Password toggle */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .password-wrapper button {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: none;
            color: #c0a0b0;
            font-size: 16px;
            padding: 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            transition: color 0.2s;
        }

        .password-wrapper button:hover {
            color: #c95b91;
        }

        /* Tombol Daftar — pink oval */
        .btn-register {
            width: 100%;
            padding: 13px;
            background-color: #c95b91;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
            box-shadow: 0 4px 14px rgba(201, 91, 145, 0.3);
            transition: background 0.2s, transform 0.2s;
        }

        .btn-register:hover {
            background-color: #b04b7b;
            transform: translateY(-2px);
        }

        /* Link bawah */
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #888;
        }

        .login-link a {
            color: #c95b91;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .back-link {
            text-align: center;
            margin-top: 10px;
        }

        .back-link a {
            font-size: 13px;
            color: #bbb;
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-link a:hover {
            color: #c95b91;
        }
    </style>
</head>
<body>

    <div class="card-register">

        {{-- Logo --}}
        <a href="{{ route('welcome') }}" class="logo-link">
            <i class="fas fa-book-open"></i> Digital Library
        </a>

        {{-- Judul --}}
        <h1 class="card-title">Buat akun baru</h1>
        <p class="card-subtitle">Daftar dan mulai membaca sekarang</p>
        <div class="title-underline"></div>

        {{-- Alert --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
            </div>
        @endif

        {{-- Form --}}
        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Masukkan nama lengkap kamu"
                    value="{{ old('name') }}"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email kamu"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Buat password baru"
                        required
                    >
                    <button type="button" onclick="togglePassword('password', this)" aria-label="Tampilkan password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password kamu"
                        required
                    >
                    <button type="button" onclick="togglePassword('password_confirmation', this)" aria-label="Tampilkan konfirmasi password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>

        <div class="back-link">
            <a href="{{ route('welcome') }}"><i class="fas fa-arrow-left"></i> Kembali ke beranda</a>
        </div>

    </div>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>

</body>
</html>