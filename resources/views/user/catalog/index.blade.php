<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Digital Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff8fa; color: #333; }

        .container { padding: 40px 8%; }
        .page-title { margin-bottom: 30px; color: #2c2c2c; font-size: 28px; font-weight: 700; }

        .filter-panel { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); margin-bottom: 40px; }
        .filter-form { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; }
        .form-group { flex: 1; min-width: 200px; }
        .form-group input, .form-group select { width: 100%; padding: 10px 15px; border: 1px solid #ebdbe3; border-radius: 8px; outline: none; font-size: 14px; }
        .btn-filter { background: #c95b91; color: white; border: none; padding: 10px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; height: 41px; font-size: 14px; }
        .btn-filter:hover { background: #b04b7b; }

        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 24px; }

        .book-card { background: white; border-radius: 12px; padding: 20px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.04); display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s; }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(201,91,145,0.12); }

        .book-cover-wrap { width: 100%; height: 240px; background: #ebdbe3; border-radius: 8px; margin-bottom: 14px; display: flex; align-items: center; justify-content: center; color: #c95b91; font-size: 45px; overflow: hidden; }
        .book-cover-wrap img { width: 100%; height: 100%; object-fit: cover; }

        .book-category { font-size: 11px; text-transform: uppercase; color: #c95b91; font-weight: 700; margin-bottom: 5px; letter-spacing: 1px; }
        .book-title { font-size: 15px; font-weight: 600; margin-bottom: 4px; color: #2c2c2c; line-height: 1.4; }
        .book-author { font-size: 13px; color: #777; margin-bottom: 14px; }

        .action-buttons { display: flex; flex-direction: column; gap: 8px; margin-top: auto; }
        .btn-action { text-decoration: none; display: block; text-align: center; padding: 8px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; transition: all 0.2s; border: none; cursor: pointer; width: 100%; }
        .btn-detail { background: #fff0f5; color: #c95b91; border: 1px solid #c95b91; }
        .btn-detail:hover { background: #c95b91; color: white; }
        .btn-fav { background: #f5f5f5; color: #555; }
        .btn-fav:hover { background: #ffe0ee; color: #c95b91; }
        .btn-borrow { background: #c95b91; color: white; }
        .btn-borrow:hover { background: #b04b7b; }

        .empty-state { grid-column: 1/-1; text-align: center; padding: 60px 20px; color: #aaa; }
        .empty-state i { font-size: 48px; color: #e0c0cc; margin-bottom: 16px; display: block; }
    </style>
</head>
<body>

<div class="container">
    <a href="{{ route('welcome') }}"
    style="display:inline-flex; align-items:center; gap:8px; color:#c95b91; text-decoration:none; font-weight:600; margin-bottom:20px; transition:0.3s;"
    onmouseover="this.style.transform='translateX(-5px)'" 
    onmouseout="this.style.transform='translateX(0)'">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

    <h1 class="page-title">Katalog Koleksi Buku</h1>

    <div class="filter-panel">
        <form action="{{ route('catalog.index') }}" method="GET" class="filter-form">
            <div class="form-group">
                <input type="text" name="search" placeholder="Cari judul atau penulis..." value="{{ request('search') }}">
            </div>
            <div class="form-group">
                <select name="category">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <select name="sort">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="az" {{ request('sort') == 'az' ? 'selected' : '' }}>Abjad A - Z</option>
                    <option value="za" {{ request('sort') == 'za' ? 'selected' : '' }}>Abjad Z - A</option>
                </select>
            </div>
            <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Filter</button>
        </form>
    </div>

    <div class="book-grid">
        @forelse($books as $book)
            <div class="book-card">
                <div class="book-cover-wrap">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
                    @else
                        <i class="fas fa-book-open"></i>
                    @endif
                </div>

                <div class="book-category">{{ $book->category->name ?? 'Umum' }}</div>
                <h3 class="book-title">{{ $book->title }}</h3>
                <p class="book-author">{{ $book->author }}</p>

                <div class="action-buttons">
                    <a href="{{ route('catalog.show', $book->id) }}" class="btn-action btn-detail">
                        <i class="fas fa-eye"></i> Detail Buku
                    </a>
                    @auth
                        {{-- Favorit (sudah ada) --}}
                        @php
                            $isFav = \App\Models\Favorite::where('user_id', auth()->id())
                                        ->where('book_id', $book->id)->exists();
                            $isPinjam = \App\Models\Borrowing::where('user_id', auth()->id())
                                        ->where('book_id', $book->id)
                                        ->whereIn('status', ['pending', 'borrowed'])->exists();
                        @endphp
                        <form action="{{ route('user.favorites.toggle', $book->id) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-action {{ $isFav ? 'btn-detail' : 'btn-fav' }}" style="width:100%;">
                                <i class="{{ $isFav ? 'fas' : 'far' }} fa-heart"></i>
                                {{ $isFav ? 'Hapus Favorit' : 'Tambah Favorit' }}
                            </button>
                        </form>

                        {{-- ✅ Tombol Pinjam --}}
                        @if($isPinjam)
                            <button class="btn-action btn-borrow" disabled style="opacity:0.6; cursor:not-allowed;">
                                <i class="fas fa-clock"></i> Sedang Dipinjam
                            </button>
                        @else
                            <form action="{{ route('user.borrow', $book->id) }}" method="POST" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn-action btn-borrow" style="width:100%;">
                                    <i class="fas fa-book"></i> Pinjam
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-action btn-fav">
                            <i class="far fa-heart"></i> Tambah Favorit
                        </a>
                        <a href="{{ route('login') }}" class="btn-action btn-borrow">
                            <i class="fas fa-book"></i> Pinjam
                        </a>
                        // Tombol kembali katalog → pakai clear.from juga:
                        <a href="{{ route('clear.from') }}" 
                        style="display:inline-flex; align-items:center; gap:8px; color:#c95b91; ...">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <p>Buku tidak ditemukan.</p>
            </div>
        @endforelse
    </div>
</div>
</body>
</html>