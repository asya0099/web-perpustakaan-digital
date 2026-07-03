@extends('layouts.admin')

@section('content')

<div style="margin-bottom: 28px;">
    <h1 style="font-size: 22px; font-weight: 700; color: #1a202c; margin-bottom: 4px;">Tambah Kategori</h1>
    <p style="font-size: 13px; color: #94a3b8;">Tambahkan kategori buku baru ke Digital Library.</p>
</div>

<div class="card-custom" style="max-width: 500px;">
    @if($errors->any())
        <div style="background:#fee2e2; color:#e53e3e; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div style="margin-bottom: 18px;">
            <label style="display:block; font-size:13px; font-weight:600; color:#4a5568; margin-bottom:6px;">
                Nama Kategori <span style="color:red">*</span>
            </label>
            <input type="text" name="name" value="{{ old('name') }}"
                placeholder="cth: Fiksi, Non-Fiksi, Sains..."
                style="width:100%; padding:10px 14px; border:1px solid #e2e8f0; border-radius:8px; font-size:14px; outline:none;"
                required>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn-pink">
                <i class="fas fa-save"></i> Simpan Kategori
            </button>
            <a href="{{ route('admin.categories.index') }}"
                style="background:#f1f5f9; color:#4a5568; padding:10px 18px; border-radius:6px; text-decoration:none; font-weight:600; font-size:14px;">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection