<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library - Temukan Ribuan Buku Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html { scroll-behavior: smooth; }

        body { background-color: #fff8fa; color: #333; }

        .navbar {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 8%; background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky; top: 0; z-index: 1000;
        }

        .logo {
            font-size: 22px; font-weight: 700; color: #c95b91;
            text-decoration: none; display: flex; align-items: center; gap: 8px;
        }

        .nav-links { display: flex; list-style: none; align-items: center; gap: 6px; }

        .nav-links a {
            text-decoration: none; color: #555; font-weight: 500;
            padding: 7px 14px; border-radius: 8px; transition: all 0.2s; font-size: 15px;
        }

        .nav-links a:hover, .nav-links a.active { color: #c95b91; background-color: #fff0f5; }

        .btn-account {
            display: flex; align-items: center; justify-content: center;
            width: 38px; height: 38px; border-radius: 50%;
            background-color: #fff0f5; color: #c95b91; font-size: 22px;
            text-decoration: none; border: 1.5px solid #c95b91; transition: all 0.2s;
        }
        .btn-account:hover { background-color: #c95b91; color: white; }

        .auth-buttons { display: flex; gap: 10px; align-items: center; }

        .btn-login {
            color: #c95b91; text-decoration: none; font-weight: 600;
            padding: 8px 18px; border-radius: 20px; border: 1.5px solid #c95b91;
            transition: all 0.2s; font-size: 14px;
        }
        .btn-login:hover { background-color: #fff0f5; }

        .btn-register {
            background-color: #c95b91; color: white; text-decoration: none;
            padding: 8px 20px; border-radius: 20px; font-weight: 600;
            font-size: 14px; transition: background 0.2s;
        }
        .btn-register:hover { background-color: #b04b7b; }

        section { padding: 80px 8%; }

        .section-title { font-size: 30px; color: #2c2c2c; font-weight: 700; margin-bottom: 10px; }

        .section-label {
            font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px;
            color: #c95b91; font-weight: 700; margin-bottom: 8px;
        }

        .section-sub { font-size: 15px; color: #777; margin-bottom: 40px; line-height: 1.6; }

        .title-underline::after {
            content: ''; display: block; width: 55px; height: 4px;
            background-color: #c95b91; margin-top: 10px; border-radius: 2px;
        }

        #home {
            display: flex; justify-content: center; align-items: center;
            text-align: center; padding: 100px 8% 90px; min-height: 75vh;
            background: linear-gradient(135deg, #fff8fa 0%, #fff0f5 100%);
        }

        .hero-content { max-width: 750px; }

        .hero-badge {
            display: inline-block; font-size: 12px; color: #c95b91;
            text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; margin-bottom: 16px;
        }

        #home h1 { font-size: 46px; color: #2c2c2c; line-height: 1.2; margin-bottom: 20px; font-weight: 800; }
        #home p { font-size: 17px; color: #666; margin-bottom: 36px; line-height: 1.7; }

        .hero-cta { display: flex; justify-content: center; gap: 14px; flex-wrap: wrap; }

        .btn-primary {
            background-color: #c95b91; color: white; text-decoration: none;
            padding: 13px 30px; border-radius: 25px; font-weight: 600; font-size: 15px;
            box-shadow: 0 4px 14px rgba(201, 91, 145, 0.3); transition: transform 0.2s, background 0.2s;
        }
        .btn-primary:hover { background-color: #b04b7b; transform: translateY(-2px); }

        .btn-secondary {
            background-color: white; color: #c95b91; border: 2px solid #c95b91;
            text-decoration: none; padding: 11px 28px; border-radius: 25px;
            font-weight: 600; font-size: 15px; transition: transform 0.2s, background 0.2s;
        }
        .btn-secondary:hover { background-color: #fff0f5; transform: translateY(-2px); }

        #katalog { background-color: white; border-top: 1px solid #f0e0e8; border-bottom: 1px solid #f0e0e8; }

        .katalog-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 36px; }

        .link-all { font-size: 14px; color: #c95b91; text-decoration: none; font-weight: 600; }
        .link-all:hover { text-decoration: underline; }

        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 24px; }

        .book-card {
            background-color: #fff8fa; border-radius: 12px; padding: 20px;
            text-align: center; border: 1px solid #f0e0e8;
            transition: transform 0.2s, box-shadow 0.2s; display: flex; flex-direction: column;
        }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(201, 91, 145, 0.12); }

        .book-cover {
            width: 100%; height: 200px; background-color: #ebdbe3; border-radius: 8px;
            margin-bottom: 14px; display: flex; align-items: center; justify-content: center;
            color: #c95b91; font-size: 38px; overflow: hidden;
        }
        .book-cover img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }

        .book-title { font-size: 15px; font-weight: 600; color: #2c2c2c; margin-bottom: 5px; line-height: 1.4; }
        .book-author { font-size: 13px; color: #888; margin-bottom: 14px; }

        .btn-card-detail {
            display: inline-block; text-decoration: none; background-color: #fff0f5;
            color: #c95b91; border: 1px solid #c95b91; padding: 7px 16px;
            border-radius: 6px; font-size: 13px; font-weight: 600; margin-top: auto; transition: all 0.2s;
        }
        .btn-card-detail:hover { background-color: #c95b91; color: white; }

        .empty-catalog { grid-column: 1 / -1; text-align: center; padding: 3rem; color: #aaa; font-size: 15px; }

        #tentang-kami { background-color: #fff8fa; }

        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: start; }
        .about-text p { font-size: 15px; color: #555; line-height: 1.8; margin-bottom: 14px; }

        .features { display: flex; flex-direction: column; gap: 12px; }

        .feature-item {
            display: flex; gap: 14px; align-items: flex-start; padding: 16px;
            background-color: white; border: 1px solid #f0e0e8; border-radius: 10px;
        }

        .feature-icon {
            width: 40px; height: 40px; background-color: #fff0f5; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #c95b91; font-size: 18px; flex-shrink: 0;
        }

        .feature-text p { font-size: 14px; font-weight: 600; color: #2c2c2c; margin-bottom: 2px; }
        .feature-text span { font-size: 12px; color: #888; }

        #kontak { background-color: white; border-top: 1px solid #f0e0e8; }

        .contact-info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-top: 10px; }

        .contact-item {
            display: flex; gap: 14px; align-items: flex-start; padding: 20px;
            background-color: #fff8fa; border: 1px solid #f0e0e8; border-radius: 12px;
        }

        .contact-icon {
            width: 42px; height: 42px; background-color: #fff0f5; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #c95b91; font-size: 18px; flex-shrink: 0;
        }

        .contact-detail p { font-size: 14px; font-weight: 600; color: #2c2c2c; margin-bottom: 4px; }
        .contact-detail span { font-size: 13px; color: #888; }

        footer { background-color: #2c2c2c; color: #e0e0e0; padding: 60px 8% 24px; }

        .footer-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 40px; margin-bottom: 40px; }

        .footer-about h3 { color: white; font-size: 20px; margin-bottom: 12px; }
        .footer-about p { font-size: 14px; line-height: 1.7; color: #bbb; }

        .footer-contact h4, .footer-social h4 { color: white; font-size: 16px; margin-bottom: 14px; }

        .footer-contact ul { list-style: none; }
        .footer-contact ul li { margin-bottom: 10px; font-size: 14px; display: flex; align-items: center; gap: 10px; color: #bbb; }
        .footer-contact i { color: #c95b91; width: 16px; }

        .social-links a { color: #e0e0e0; font-size: 20px; margin-right: 14px; transition: color 0.2s; }
        .social-links a:hover { color: #c95b91; }

        .footer-bottom { text-align: center; padding-top: 20px; border-top: 1px solid #444; font-size: 13px; color: #888; }

        @media (max-width: 768px) {
            section { padding: 60px 5%; }
            .navbar { padding: 15px 5%; }
            .nav-links { display: none; }
            #home { padding: 80px 5%; min-height: auto; }
            #home h1 { font-size: 28px; }
            #home p { font-size: 15px; }
            .hero-cta { flex-direction: column; gap: 10px; align-items: center; }
            .about-grid { grid-template-columns: 1fr; }
            .katalog-header { flex-direction: column; align-items: flex-start; gap: 8px; }
            .contact-info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="#home" class="logo">
            <i class="fas fa-book-open"></i> Digital Library
        </a>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#katalog">Katalog Buku</a></li>
            <li><a href="#tentang-kami">Tentang Kami</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>
        <div class="auth-buttons">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-account" title="Admin Panel">
                        <i class="fas fa-user-circle"></i>
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}" class="btn-account" title="Dashboard Saya">
                        <i class="fas fa-user-circle"></i>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-login">Login</a>
                <a href="{{ route('register') }}" class="btn-register">Daftar Sekarang</a>
            @endauth
        </div>
    </nav>

    <section id="home">
        <div class="hero-content">
            <span class="hero-badge">✦ Perpustakaan Digital</span>
            <h1>Temukan Ribuan Buku Digital dalam Satu Platform</h1>
            <p>Baca, pinjam, dan kelola koleksi buku digital dengan mudah. Tersedia kapan saja dan di mana saja untuk semua kalangan.</p>
            <div class="hero-cta">
                {{-- ✅ Jelajahi Buku mengarah ke katalog dengan from parameter --}}
                <a href="{{ route('catalog.index') }}?from={{ urlencode(route('welcome')) }}" class="btn-primary">
                    <i class="fas fa-book"></i> Jelajahi Buku
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn-secondary">Daftar Sekarang</a>
                @endguest
            </div>
        </div>
    </section>

    <section id="katalog">
        <div class="katalog-header">
            <div>
                <div class="section-label">Katalog Buku</div>
                <div class="section-title title-underline">Buku Terbaru</div>
                <p class="section-sub" style="margin-bottom:0;">Koleksi buku yang baru ditambahkan ke perpustakaan kami</p>
            </div>
            {{-- ✅ Lihat semua buku dengan from parameter --}}
            <a href="{{ route('catalog.index') }}?from={{ urlencode(route('welcome')) }}" class="link-all">
                Lihat semua buku →
            </a>
        </div>
        <div class="book-grid">
            @forelse($books as $book)
                <div class="book-card">
                    <div class="book-cover">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
                        @else
                            <i class="fas fa-book"></i>
                        @endif
                    </div>
                    <div class="book-title">{{ $book->title }}</div>
                    <div class="book-author">{{ $book->author }}</div>
                    {{-- ✅ Lihat Detail dari welcome dengan from parameter --}}
                    <a href="{{ route('catalog.show', $book->id) }}?from={{ urlencode(route('welcome')) }}" class="btn-card-detail">
                        Lihat Detail
                    </a>
                </div>
            @empty
                <div class="empty-catalog">
                    <i class="fas fa-book-open" style="font-size:40px; color:#e0c0cc; display:block; margin-bottom:12px;"></i>
                    Belum ada buku tersedia saat ini.
                </div>
            @endforelse
        </div>
    </section>

    <section id="tentang-kami">
        <div class="section-label">Tentang Kami</div>
        <div class="section-title title-underline">Platform Bacaan Digital Terpercaya</div>
        <p class="section-sub">Dibangun untuk mahasiswa dan masyarakat umum yang ingin mengakses literasi dengan mudah</p>

        <div class="about-grid">
            <div class="about-text">
                <p>Digital Library adalah perpustakaan digital yang hadir untuk memudahkan akses literasi bagi semua kalangan. Kami menyediakan koleksi buku yang terus diperbarui setiap bulannya.</p>
                <p>Dengan sistem manajemen yang modern, kamu bisa meminjam, membaca, dan mengembalikan buku secara online tanpa perlu datang ke perpustakaan fisik.</p>
                <p>Didukung oleh teknologi terkini, platform kami dirancang agar mudah digunakan oleh siapa saja, dari pelajar hingga profesional.</p>
            </div>
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-search"></i></div>
                    <div class="feature-text">
                        <p>Pencarian Mudah</p>
                        <span>Temukan buku berdasarkan judul, penulis, atau kategori dengan cepat</span>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-clock"></i></div>
                    <div class="feature-text">
                        <p>Peminjaman Online</p>
                        <span>Pinjam dan kembalikan buku tanpa perlu antri atau datang langsung</span>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="feature-text">
                        <p>Akun Aman</p>
                        <span>Data dan riwayat peminjamanmu tersimpan dengan aman dan terlindungi</span>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                    <div class="feature-text">
                        <p>Akses Dari Mana Saja</p>
                        <span>Tersedia di perangkat apapun, kapanpun kamu butuhkan</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak">
        <div class="section-label">Kontak</div>
        <div class="section-title title-underline">Hubungi Kami</div>
        <p class="section-sub">Jangan ragu untuk menghubungi kami melalui informasi di bawah ini</p>

        <div class="contact-info-grid">
            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                <div class="contact-detail">
                    <p>Email</p>
                    <span>digitallibrary@kampus.ac.id</span>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-phone"></i></div>
                <div class="contact-detail">
                    <p>Telepon</p>
                    <span>(022) 123-4567</span>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="contact-detail">
                    <p>Alamat</p>
                    <span>Jl. Azeliery No. 1, Tebet, Jakarta Selatan</span>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon"><i class="fas fa-clock"></i></div>
                <div class="contact-detail">
                    <p>Jam Operasional</p>
                    <span>Senin – Jumat, 08.00 – 16.00 WIB</span>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-container">
            <div class="footer-about">
                <h3><i class="fas fa-book-open"></i> Digital Library</h3>
                <p>Platform perpustakaan digital yang menyediakan akses mudah ke ribuan koleksi buku untuk semua kalangan.</p>
            </div>
            <div class="footer-contact">
                <h4>Kontak</h4>
                <ul>
                    <li><i class="fas fa-envelope"></i> digitallibrary@kampus.ac.id</li>
                    <li><i class="fas fa-phone"></i> (022) 123-4567</li>
                    <li><i class="fas fa-map-marker-alt"></i> Jl. Azeliery No. 1, Tebet, Jakarta Selatan</li>
                </ul>
            </div>
            <div class="footer-social">
                <h4>Ikuti Kami</h4>
                <div class="social-links">
                    <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Digital Library. All rights reserved.</p>
        </div>
    </footer>

    <script>
        const navLinks = document.querySelectorAll('.nav-links a');
        const sections = document.querySelectorAll('section[id]');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                if (window.scrollY >= section.offsetTop - 80) {
                    current = section.getAttribute('id');
                }
            });
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });
    </script>

</body>
</html>