<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Digital Library</title>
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
        .container { max-width: 800px; margin: 60px auto; padding: 40px; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; }
        h1 { color: #c95b91; margin-bottom: 20px; }
        p { color: #666; line-height: 1.8; font-size: 16px; margin-bottom: 20px; }
        .btn-back { display: inline-block; margin-top: 20px; background-color: #c95b91; color: white; text-decoration: none; padding: 10px 25px; border-radius: 20px; font-weight: 600; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/" class="logo">Digital Library</a>
        <ul class="nav-links">
            <li><a href="{{ route('catalog') }}">Home</a></li>
            <li><a href="{{ route('catalog') }}">Katalog Buku</a></li>
            <li><a href="{{ route('about') }}">Tentang Kami</a></li>
            <li><a href="{{ route('contact') }}">Kontak</a></li>
        </ul>
    </nav>

    <div class="container">
        <h1>Tentang Digital Library</h1>
        <p>Digital Library adalah platform perpustakaan digital modern yang dirancang untuk mempermudah akses membaca bagi semua kalangan. Kami percaya bahwa pengetahuan harus dapat diakses kapan saja dan di mana saja.</p>
        <p>Dengan koleksi ribuan buku dari berbagai kategori seperti Teknologi, Sains, Bisnis, hingga Novel fiksi, kami berkomitmen untuk terus meningkatkan minat baca dan literasi di era digital ini.</p>
        <a href="/" class="btn-back">Kembali ke Home</a>
    </div>

</body>
</html>