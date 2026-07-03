<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Digital Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff8fa; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 260px; background-color: #c95b91; color: white;
            padding: 30px 20px; display: flex; flex-direction: column; gap: 20px;
            position: fixed; top: 0; left: 0; height: 100vh;
        }
        .sidebar-logo { font-size: 20px; font-weight: 700; margin-bottom: 10px; }
        .user-card {
            background: white; color: #333; border-radius: 12px;
            padding: 16px; font-size: 14px; line-height: 1.8;
        }
        .user-card strong { font-size: 16px; color: #2c2c2c; }
        .user-card span { color: #888; font-size: 12px; }
        .sidebar-nav { display: flex; flex-direction: column; gap: 8px; margin-top: 10px; }
        .sidebar-nav a {
            color: white; text-decoration: none; padding: 10px 14px;
            border-radius: 8px; font-size: 14px; font-weight: 500;
            display: flex; align-items: center; gap: 10px;
            transition: background 0.2s;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(255,255,255,0.2); }
        .btn-logout {
            margin-top: auto; color: #ffcce0; text-decoration: none;
            font-size: 14px; display: flex; align-items: center; gap: 8px;
            padding: 10px 14px; border-radius: 8px; transition: background 0.2s;
        }
        .btn-logout:hover { background: rgba(255,255,255,0.15); }

        /* Main Content */
        .main { margin-left: 260px; padding: 40px; flex: 1; }
        .page-title { font-size: 24px; font-weight: 700; color: #2c2c2c; margin-bottom: 30px; }

        /* Section */
        .section-card {
            background: white; border-radius: 14px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            padding: 28px; margin-bottom: 30px;
        }
        .section-header {
            display: flex; align-items: center; gap-10px;
            font-size: 18px; font-weight: 700; color: #2c2c2c;
            margin-bottom: 20px; padding-bottom: 12px;
            border-left: 4px solid #c95b91; padding-left: 12px;
        }
        .section-header i { color: #c95b91; margin-right: 8px; }

        /* Favorit Grid */
        .fav-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
        }
        .fav-card {
            background: #fff8fa; border-radius: 10px; padding: 14px;
            text-align: center; border: 1px solid #f0e0e8;
            transition: transform 0.2s;
        }
        .fav-card:hover { transform: translateY(-3px); }
        .fav-cover {
            width: 100%; height: 160px; background: #ebdbe3; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #c95b91; font-size: 32px; margin-bottom: 10px; overflow: hidden;
        }
        .fav-cover img { width: 100%; height: 100%; object-fit: cover; }
        .fav-title { font-size: 13px; font-weight: 600; color: #2c2c2c; margin-bottom: 4px; line-height: 1.3; }
        .fav-author { font-size: 12px; color: #888; margin-bottom: 10px; }
        .fav-link {
            display: block; font-size: 12px; font-weight: 600;
            color: #c95b91; text-decoration: none;
            padding: 5px 10px; border: 1px solid #c95b91;
            border-radius: 5px; transition: all 0.2s;
        }
        .fav-link:hover { background: #c95b91; color: white; }

        /* Tabel Riwayat */
        .table-custom { width: 100%; border-collapse: collapse; }
        .table-custom th {
            background: #fcf0f4; color: #c95b91; text-align: left;
            padding: 12px 16px; font-size: 13px; font-weight: 700;
            border-bottom: 2px solid #ebdbe3;
        }
        .table-custom td {
            padding: 13px 16px; font-size: 13px; color: #555;
            border-bottom: 1px solid #f5eaf0;
        }
        .badge {
            padding: 4px 10px; border-radius: 12px;
            font-size: 11px; font-weight: 700;
        }
        .badge-pending { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d1f5e0; color: #1a7a40; }
        .badge-returned { background: #e2e3e5; color: #555; }

        .empty-msg { text-align: center; padding: 30px; color: #bbb; font-size: 14px; }
        .empty-msg i { display: block; font-size: 32px; color: #e0c0cc; margin-bottom: 8px; }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <aside class="sidebar">
        <div class="sidebar-logo"><i class="fas fa-book-open"></i> Digital Library</div>
        <a href="{{ route('welcome') }}" style="
            display: inline-flex; align-items: center; gap: 8px;
            color: white; text-decoration: none; font-size: 13px;
            background: rgba(255,255,255,0.15); padding: 8px 14px;
            border-radius: 8px; margin-top: -10px; transition: background 0.2s;">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
        <div class="user-card">
            <strong>{{ Auth::user()->name }}</strong><br>
            <span>{{ Auth::user()->email }}</span><br>
            <span>{{ ucfirst(Auth::user()->role ?? 'User') }}</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('user.dashboard') }}" class="active">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="{{ route('catalog.index') }}">
                <i class="fas fa-book"></i> Katalog Buku
            </a>
        </nav>
        <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
            @csrf
            <button type="submit" class="btn-logout" style="background:none; border:none; cursor:pointer; width:100%; text-align:left;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </aside>

    {{-- Main --}}
    <main class="main">
        <h1 class="page-title">Halo, {{ Auth::user()->name }}! 👋</h1>

        {{-- Notifikasi --}}
        @if(session('fav_message'))
            <div style="background:#fff0f5; border:1px solid #c95b91; color:#c95b91; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:14px;">
                <i class="fas fa-heart"></i> {{ session('fav_message') }}
            </div>
        @endif

        {{-- Buku Favorit --}}
        <div class="section-card">
            <div class="section-header">
                <i class="fas fa-heart"></i> Buku Favorit
            </div>
            @if($bukuFavorit->count() > 0)
                <div class="fav-grid">
                    @foreach($bukuFavorit as $fav)
                        <div class="fav-card">
                            <div class="fav-cover">
                                @if($fav->book->cover)
                                    <img src="{{ asset('storage/' . $fav->book->cover) }}" alt="{{ $fav->book->title }}">
                                @else
                                    <i class="fas fa-book-open"></i>
                                @endif
                            </div>
                            <div class="fav-title">{{ $fav->book->title }}</div>
                            <div class="fav-author">{{ $fav->book->author }}</div>
                            <a href="{{ route('catalog.show', $fav->book->id) }}?from={{ urlencode(url()->current()) }}" class="fav-link">
                                Lihat Detail
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-msg">
                    <i class="far fa-heart"></i>
                    Belum ada buku favorit. Jelajahi katalog dan tambahkan buku favoritmu!
                </div>
            @endif
        </div>

        {{-- Riwayat Peminjaman --}}
        <div class="section-card">
            <div class="section-header">
                <i class="fas fa-history"></i> Riwayat Peminjaman
            </div>
            @if($riwayatPeminjaman->count() > 0)
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayatPeminjaman as $pinjam)
                            <tr>
                                <td>{{ $pinjam->book->title ?? '-' }}</td>
                                <td>{{ $pinjam->created_at->format('d M Y') }}</td>
                                <td>{{ $pinjam->return_date ? \Carbon\Carbon::parse($pinjam->return_date)->format('d M Y') : '-' }}</td>
                                <td>
                                    @if($pinjam->status == 'pending')
                                        <span class="badge badge-pending">Menunggu</span>
                                    @elseif($pinjam->status == 'approved')
                                        <span class="badge badge-approved">Disetujui</span>
                                    @elseif($pinjam->status == 'returned')
                                        <span class="badge badge-returned">Dikembalikan</span>
                                    @else
                                        <span class="badge badge-pending">{{ $pinjam->status }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-msg">
                    <i class="fas fa-book"></i>
                    Belum ada riwayat peminjaman.
                </div>
            @endif
        </div>
    </main>

</body>
</html>