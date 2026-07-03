@extends('layouts.admin')

@section('styles')
<style>
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1a202c; margin-bottom: 4px; }
    .page-header p { font-size: 13px; color: #94a3b8; }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 6px;
    }

    .form-control {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        color: #1a202c;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #c95b91;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 90px;
    }

    .form-error {
        color: #e53e3e;
        font-size: 12px;
        margin-top: 4px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 10px;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #4a5568;
        padding: 10px 18px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Tambah Buku</h1>
    <p>Tambahkan judul buku baru ke koleksi Digital Library.</p>
</div>

<div class="card-custom">
    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            {{-- ===== INFO UTAMA ===== --}}
            <div class="form-group" style="grid-column: 1/-1;">
                <div style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#c95b91; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #fff0f5;">
                    Informasi Utama
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Judul Buku <span style="color:red">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                @error('title') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Penulis <span style="color:red">*</span></label>
                <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
                @error('author') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Kategori <span style="color:red">*</span></label>
                <select name="category_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Stok <span style="color:red">*</span></label>
                <input type="number" name="stock" class="form-control" 
                    min="0" 
                    placeholder="0"
                    value="{{ old('stock') }}"
                    onfocus="if(this.value=='') this.value=''"
                    required>
                @error('stock') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group full">
                <label class="form-label">Cover Buku</label>
                <input type="file" name="cover" class="form-control" accept="image/png, image/jpeg, image/jpg">
                @error('cover') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group full">
                <label class="form-label">Deskripsi / Sinopsis</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                @error('description') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            {{-- ===== INFO DETAIL ===== --}}
            <div class="form-group" style="grid-column: 1/-1; margin-top:8px;">
                <div style="font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#c95b91; margin-bottom:14px; padding-bottom:8px; border-bottom:2px solid #fff0f5;">
                    Informasi Detail
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Penerbit</label>
                <input type="text" name="publisher" class="form-control" value="{{ old('publisher') }}" placeholder="cth: Gramedia Pustaka Utama">
                @error('publisher') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Tahun Terbit</label>
                <input type="number" name="publication_year" class="form-control" min="1000" max="{{ date('Y') }}" value="{{ old('publication_year') }}" placeholder="cth: 2023">
                @error('publication_year') <div class="form-error">{{ $message }}</div> @enderror
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn-pink"><i class="fas fa-save"></i> Simpan Buku</button>
            <a href="{{ route('admin.books.index') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>

@section('scripts')
<script>
    function handleBahasa(val) {
        const input = document.getElementById('language_input');
        if (val === 'Lainnya') {
            input.style.display = 'block';
            input.focus();
            input.value = '';
        } else {
            input.style.display = 'none';
            input.value = val;
        }
    }

    // Set nilai awal saat halaman load
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.querySelector('[name="language_select"]');
        const input = document.getElementById('language_input');
        if (select.value === '') {
            input.value = input.value || '';
        } else {
            input.value = select.value;
        }
    });
</script>
@endsection
@endsection
