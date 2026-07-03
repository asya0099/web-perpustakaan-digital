<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - {{ $book->title ?? 'Judul Buku' }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body { background-color: #fff8fa; color: #333; }
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px;
            color: #c95b91; text-decoration: none; font-weight: 600;
            margin-bottom: 20px; transition: 0.3s;
        }
        .btn-back:hover { transform: translateX(-5px); }
        .main-card {
            background: white; border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            padding: 40px; display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px; margin-bottom: 30px;
        }
        .cover-section { display: flex; flex-direction: column; gap: 20px; }
        .book-cover {
            width: 100%; height: 420px; background-color: #ebdbe3;
            border-radius: 12px; display: flex; align-items: center;
            justify-content: center; color: #c95b91; font-size: 80px;
            box-shadow: 0 8px 25px rgba(201,91,145,0.1); overflow: hidden;
        }
        .book-cover img { width: 100%; height: 100%; object-fit: cover; }
        .info-section { display: flex; flex-direction: column; }
        .badge-category {
            align-self: flex-start; background-color: #fff0f5; color: #c95b91;
            padding: 6px 14px; border-radius: 20px; font-size: 13px;
            font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
            margin-bottom: 15px;
        }
        .book-title { font-size: 32px; color: #2c2c2c; font-weight: 700; margin-bottom: 10px; line-height: 1.3; }
        .book-author { font-size: 16px; color: #666; margin-bottom: 25px; }
        .book-author span { color: #c95b91; font-weight: 600; }
        .synopsis-title { font-size: 16px; font-weight: 700; color: #2c2c2c; margin-bottom: 10px; }
        .synopsis-text { font-size: 15px; color: #555; line-height: 1.7; margin-bottom: 30px; text-align: justify; }
        .availability-title { font-size: 18px; font-weight: 700; color: #2c2c2c; margin-bottom: 15px; }
        .status-badge {
            padding: 6px 14px; border-radius: 6px;
            font-size: 13px; font-weight: bold;
        }
        .status-available { background-color: #2ecc71; color: white; }
        .status-unavailable { background-color: #e74c3c; color: white; }
        .detail-block {
            background: white; border-radius: 16px; padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        }
        .detail-block-title {
            font-size: 20px; font-weight: 700; color: #2c2c2c;
            margin-bottom: 20px; border-bottom: 2px solid #fff0f5; padding-bottom: 10px;
        }
        .detail-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .detail-item { display: grid; grid-template-columns: 150px 1fr; font-size: 14px; line-height: 1.8; }
        .detail-label { color: #777; font-weight: 500; }
        .detail-value { color: #333; font-weight: 600; }
        @media (max-width: 768px) {
            .main-card { grid-template-columns: 1fr; padding: 25px; }
            .book-cover { height: 350px; }
            .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('catalog.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <div class="main-card">
            <div class="cover-section">
                <div class="book-cover">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
                    @else
                        <i class="fas fa-book-open"></i>
                    @endif
                </div>
            </div>

            <div class="info-section">
                <div class="badge-category">
                    {{ $book->category->name ?? 'Umum' }}
                </div>

                <h1 class="book-title">{{ $book->title ?? '-' }}</h1>
                <p class="book-author">Oleh <span>{{ $book->author ?? '-' }}</span></p>

                <h3 class="synopsis-title">Deskripsi / Sinopsis</h3>
                <p class="synopsis-text">{{ $book->description ?? 'Tidak ada deskripsi.' }}</p>

                @auth
                    @php
                        $isFav = \App\Models\Favorite::where('user_id', auth()->id())
                                    ->where('book_id', $book->id)->exists();
                        $isPinjam = \App\Models\Borrowing::where('user_id', auth()->id())
                                    ->where('book_id', $book->id)
                                    ->whereIn('status', ['pending', 'borrowed'])->exists();
                    @endphp
                    <form action="{{ route('user.favorites.toggle', $book->id) }}" method="POST" style="margin-bottom: 12px;">
                        @csrf
                        <button type="submit" style="
                            background: {{ $isFav ? '#fff0f5' : '#f5f5f5' }};
                            color: {{ $isFav ? '#c95b91' : '#555' }};
                            border: {{ $isFav ? '1px solid #c95b91' : '1px solid #ddd' }};
                            padding: 10px 20px; border-radius: 8px;
                            font-size: 14px; font-weight: 600; cursor: pointer;
                            transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="{{ $isFav ? 'fas' : 'far' }} fa-heart"></i>
                            {{ $isFav ? 'Hapus dari Favorit' : 'Tambah ke Favorit' }}
                        </button>
                    </form>

                    @if($isPinjam)
                        <button style="
                            background: #f5f5f5; color: #aaa; border: 1px solid #ddd;
                            padding: 10px 20px; border-radius: 8px; font-size: 14px;
                            font-weight: 600; cursor: not-allowed;
                            display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px;">
                            <i class="fas fa-clock"></i> Sedang Dipinjam
                        </button>
                    @else
                        <form action="{{ route('user.borrow', $book->id) }}" method="POST" style="margin-bottom: 20px;">
                            @csrf
                            <button type="submit" style="
                                background: #c95b91; color: white; border: none;
                                padding: 10px 20px; border-radius: 8px; font-size: 14px;
                                font-weight: 600; cursor: pointer;
                                display: inline-flex; align-items: center; gap: 8px;">
                                <i class="fas fa-book"></i> Pinjam Buku
                            </button>
                        </form>
                    @endif
                @else
                    <div style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="{{ route('login') }}" style="
                            background: #f5f5f5; color: #555; border: 1px solid #ddd;
                            padding: 10px 20px; border-radius: 8px; font-size: 14px;
                            font-weight: 600; text-decoration: none;
                            display: inline-flex; align-items: center; gap: 8px;">
                            <i class="far fa-heart"></i> Login untuk Tambah Favorit
                        </a>
                        <a href="{{ route('login') }}" style="
                            background: #c95b91; color: white; border: none;
                            padding: 10px 20px; border-radius: 8px; font-size: 14px;
                            font-weight: 600; text-decoration: none;
                            display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fas fa-book"></i> Login untuk Pinjam
                        </a>
                    </div>
                @endauth

                {{-- ✅ Ketersediaan: hanya status, cek stok & peminjaman aktif --}}
                <h3 class="availability-title">Ketersediaan</h3>
                @php
                    $activeBorrowings = \App\Models\Borrowing::where('book_id', $book->id)
                        ->whereIn('status', ['pending', 'borrowed'])
                        ->count();
                    $tersedia = $book->stock > $activeBorrowings;
                @endphp
                <div style="margin-bottom: 20px;">
                    @if($tersedia)
                        <span class="status-badge status-available">
                            <i class="fas fa-check-circle"></i> Tersedia
                        </span>
                    @else
                        <span class="status-badge status-unavailable">
                            <i class="fas fa-times-circle"></i> Tidak Tersedia
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- ✅ Informasi Detail: pakai nama kolom yang benar --}}
        <div class="detail-block">
            <h2 class="detail-block-title">Informasi Detail</h2>
            <div class="detail-grid">
                <div>
                    <div class="detail-item">
                        <div class="detail-label">Penerbit</div>
                        <div class="detail-value">: {{ $book->publisher ?? '-' }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Tahun Terbit</div>
                        <div class="detail-value">: {{ $book->publication_year ?? '-' }}</div>
                    </div>
                </div>
                <div>
                    <div class="detail-item">
                        <div class="detail-label">Kategori / Subjek</div>
                        <div class="detail-value">: {{ $book->category->name ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>