<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami - Digital Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff8fa; color: #333; }
        
        /* Navbar */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background-color: white; box-shadow: 0 2px 10px rgba(0,0,0,0.03); }
        .logo { font-size: 24px; font-weight: 700; color: #c95b91; text-decoration: none; }
        .nav-links { display: flex; list-style: none; gap: 25px; }
        .nav-links a { text-decoration: none; color: #555; font-weight: 500; }
        .nav-links a:hover, .nav-links .active { color: #c95b91; }

        /* Content */
        .container { max-width: 600px; margin: 60px auto; padding: 40px; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h1 { color: #c95b91; text-align: center; margin-bottom: 30px; }
        .contact-info { margin-bottom: 25px; display: flex; align-items: center; gap: 15px; font-size: 16px; color: #555; }
        .contact-info i { color: #c95b91; font-size: 20px; width: 25px; }
        .btn-back { display: block; text-align: center; margin-top: 30px; background-color: #c95b91; color: white; text-decoration: none; padding: 10px 25px; border-radius: 20px; font-weight: 600; }
    
        /* --- Login dan Daftar Sekarang --- */
        .auth-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-login {
            color: #c95b91;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
        }

        .btn-register {
            background-color: #c95b91;
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-register:hover {
            background-color: #b04b7b;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ url('/') }}#home-top" class="logo">Digital Library</a>
        
        <ul class="nav-links">
            <li><a href="#home-top">Home</a></li>
            <li><a href="{{ route('catalog') }}">Katalog Buku</a></li>
            <li><a href="#tentang-kami">Tentang Kami</a></li>
            <li><a href="{{ route('contact') }}">Kontak</a></li>
        </ul>

        <div class="auth-buttons">
            <a href="{{ route('login') }}" class="btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn-register">Daftar Sekarang</a>
        </div>
    </nav>

    <div class="container">
        <h1>Hubungi Kami</h1>
        <div class="contact-info">
            <i class="fas fa-map-marker-alt"></i>
            <p>Jl. Edukasi No. 45, Jakarta Selatan, Indonesia</p>
        </div>
        <div class="contact-info">
            <i class="fas fa-envelope"></i>
            <p>support@digitallibrary.com</p>
        </div>
        <div class="contact-info">
            <i class="fab fa-instagram"></i>
            <p>@digitallibrary.id</p>
        </div>
        <a href="/" class="btn-back">Kembali ke Home</a>
    </div>

</body>
</html>