@extends('layouts.admin')

@section('styles')
<style>
    .page-header {
        margin-bottom: 28px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1a202c; margin-bottom: 4px; }
    .page-header p { font-size: 13px; color: #94a3b8; }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }

    .table-custom thead th {
        text-align: left;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #94a3b8;
        font-weight: 600;
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .table-custom tbody td {
        padding: 12px 16px;
        font-size: 14px;
        color: #4a5568;
        border-bottom: 1px solid #f8fafc;
        vertical-align: middle;
    }

    .table-custom tbody tr:last-child td {
        border-bottom: none;
    }

    .book-cover {
        width: 42px;
        height: 58px;
        border-radius: 6px;
        object-fit: cover;
        background: #f1f5f9;
        border: 1px solid #f1f5f9;
    }

    .book-cover-placeholder {
        width: 42px;
        height: 58px;
        border-radius: 6px;
        background: #fdf2f8;
        color: #c95b91;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        border: 1px solid #f0e0e8;
    }

    .badge-category {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        background: #fff7ed;
        color: #ea580c;
    }

    .stock-low { color: #e53e3e; font-weight: 700; }
    .stock-ok { color: #1a202c; font-weight: 700; }

    .btn-edit, .btn-delete {
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-right: 4px;
    }

    .btn-edit { background: #eef2ff; color: #4f46e5; }
    .btn-delete { background: #fee2e2; color: #e53e3e; }
    .btn-edit:hover, .btn-delete:hover { opacity: 0.85; }

    .empty-state {
        text-align: center;
        padding: 50px 0;
        color: #cbd5e0;
    }
    .empty-state i { font-size: 30px; margin-bottom: 10px; display: block; }

    .modal-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,0.4); z-index: 999;
        align-items: center; justify-content: center;
    }
    .modal-overlay.show { display: flex; }
    .modal-box {
        background: white; border-radius: 16px; padding: 32px;
        max-width: 380px; width: 90%; text-align: center;
        box-shadow: 0 20px 60px rgba(201,91,145,0.2);
    }
    .modal-icon {
        width: 60px; height: 60px; border-radius: 50%;
        background: #fff0f5; color: #c95b91; font-size: 26px;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
    }
    .modal-title { font-size: 18px; font-weight: 700; color: #1a202c; margin-bottom: 8px; }
    .modal-desc { font-size: 13px; color: #94a3b8; margin-bottom: 24px; line-height: 1.6; }
    .modal-actions { display: flex; gap: 10px; justify-content: center; }
    .btn-modal-cancel {
        padding: 10px 24px; border-radius: 8px; border: 1.5px solid #e2e8f0;
        background: white; color: #4a5568; font-weight: 600; font-size: 14px;
        cursor: pointer; transition: all 0.2s;
    }
    .btn-modal-cancel:hover { background: #f8fafc; }
    .btn-modal-confirm {
        padding: 10px 24px; border-radius: 8px; border: none;
        background: #c95b91; color: white; font-weight: 600; font-size: 14px;
        cursor: pointer; transition: all 0.2s;
    }
    .btn-modal-confirm:hover { background: #b04b7b; }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h1>Kelola Buku</h1>
        <p>Daftar seluruh koleksi buku di Digital Library.</p>
    </div>
    <a href="{{ route('admin.books.create') }}" class="btn-pink">
        <i class="fas fa-plus"></i> Tambah Buku
    </a>
</div>

<div class="card-custom">
    @if($books->count() > 0)
    <table class="table-custom">
        <thead>
            <tr>
                <th>Cover</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->title }}" class="book-cover">
                    @else
                        <div class="book-cover-placeholder"><i class="fas fa-book"></i></div>
                    @endif
                </td>
                <td>{{ $book->title }}</td>
                <td>{{ $book->author }}</td>
                <td>
                    @if($book->category)
                        <span class="badge-category">{{ $book->category->name }}</span>
                    @else
                        <span style="color:#cbd5e0;">-</span>
                    @endif
                </td>
                <td>{{ $book->publication_year ?? '-' }}</td>
                <td>
                    <span class="{{ $book->stock <= 2 ? 'stock-low' : 'stock-ok' }}">{{ $book->stock }}</span>
                </td>
                <td style="white-space: nowrap;">
                    <a href="{{ route('admin.books.edit', $book->id) }}" class="btn-edit">
                        <i class="fas fa-pen"></i> Edit
                    </a>

                    {{-- Hidden form untuk submit delete --}}
                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" style="display:none;" id="form-delete-{{ $book->id }}">
                        @csrf
                        @method('DELETE')
                    </form>
                    <button class="btn-delete" onclick="showModal({{ $book->id }})">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state">
        <i class="fas fa-book"></i>
        <span>Belum ada data buku. Klik "Tambah Buku" untuk menambahkan.</span>
    </div>
    @endif
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">
            <i class="fas fa-trash"></i>
        </div>
        <div class="modal-title">Hapus Data Buku?</div>
        <div class="modal-desc">Data buku ini akan dihapus permanen dan tidak dapat dikembalikan.</div>
        <div class="modal-actions">
            <button class="btn-modal-cancel" onclick="closeModal()">Batal</button>
            <button class="btn-modal-confirm" onclick="submitDelete()">Ya, Hapus</button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    let targetId = null;

    function showModal(id) {
        targetId = id;
        document.getElementById('deleteModal').classList.add('show');
    }

    function closeModal() {
        targetId = null;
        document.getElementById('deleteModal').classList.remove('show');
    }

    function submitDelete() {
        if (targetId) {
            document.getElementById('form-delete-' + targetId).submit();
        }
    }

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
</script>
@endsection
