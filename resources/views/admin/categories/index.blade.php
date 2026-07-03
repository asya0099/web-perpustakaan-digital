@extends('layouts.admin')

@section('styles')
<style>
    .page-header { margin-bottom: 28px; display: flex; justify-content: space-between; align-items: flex-start; }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1a202c; margin-bottom: 4px; }
    .page-header p { font-size: 13px; color: #94a3b8; }

    .category-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    .category-panel {
        background: white;
        border-radius: 14px;
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .category-panel-header {
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: white;
    }

    .category-panel-header.fiksi { background: linear-gradient(135deg, #c95b91, #e07ab0); }
    .category-panel-header.nonfiksi { background: linear-gradient(135deg, #4f46e5, #7c73e6); }

    .category-panel-header span {
        margin-left: auto;
        font-size: 12px;
        background: rgba(255,255,255,0.25);
        padding: 3px 10px;
        border-radius: 20px;
    }

    .book-list { padding: 8px 0; }

    .book-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 20px;
        border-bottom: 1px solid #f8fafc;
        transition: background 0.15s;
    }

    .book-item:last-child { border-bottom: none; }
    .book-item:hover { background: #fdfcfe; }

    .book-thumb {
        width: 38px;
        height: 50px;
        border-radius: 5px;
        object-fit: cover;
        background: #fdf2f8;
        border: 1px solid #f0e0e8;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c95b91;
        font-size: 14px;
        flex-shrink: 0;
        overflow: hidden;
    }

    .book-thumb img { width: 100%; height: 100%; object-fit: cover; }

    .book-info { flex: 1; min-width: 0; }
    .book-info-title { font-size: 13px; font-weight: 600; color: #1a202c; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .book-info-author { font-size: 12px; color: #94a3b8; }

    .book-stock {
        font-size: 12px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        flex-shrink: 0;
    }
    .stock-ok { background: #ecfdf5; color: #059669; }
    .stock-low { background: #fee2e2; color: #e53e3e; }

    .empty-cat {
        text-align: center;
        padding: 30px;
        color: #cbd5e0;
        font-size: 13px;
    }
    .empty-cat i { display: block; font-size: 24px; margin-bottom: 8px; }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h1>Kelola Kategori</h1>
        <p>Daftar buku berdasarkan kategori koleksi Digital Library.</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn-pink">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>
</div>

<div class="category-grid">
    @forelse($categories as $category)
        <div class="category-panel">
            <div class="category-panel-header {{ strtolower($category->name) == 'fiksi' ? 'fiksi' : 'nonfiksi' }}">
                <i class="fas {{ strtolower($category->name) == 'fiksi' ? 'fa-book-open' : 'fa-book' }}"></i>
                {{ $category->name }}
                <span>{{ $category->books->count() }} buku</span>
            </div>

            <div class="book-list">
                @forelse($category->books as $book)
                    <div class="book-item">
                        <div class="book-thumb">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}">
                            @else
                                <i class="fas fa-book"></i>
                            @endif
                        </div>
                        <div class="book-info">
                            <div class="book-info-title">{{ $book->title }}</div>
                            <div class="book-info-author">{{ $book->author }}</div>
                        </div>
                        <span class="book-stock {{ $book->stock <= 2 ? 'stock-low' : 'stock-ok' }}">
                            Stok: {{ $book->stock }}
                        </span>
                    </div>
                @empty
                    <div class="empty-cat">
                        <i class="fas fa-inbox"></i>
                        Belum ada buku di kategori ini.
                    </div>
                @endforelse
            </div>
        </div>
    @empty
        <div style="grid-column:1/-1; text-align:center; padding:50px; color:#cbd5e0;">
            <i class="fas fa-tags" style="font-size:30px; display:block; margin-bottom:10px;"></i>
            Belum ada kategori.
        </div>
    @endforelse
</div>

@endsection