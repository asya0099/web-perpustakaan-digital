@extends('layouts.admin')

@section('styles')
<style>
    .page-header { margin-bottom: 28px; display: flex; justify-content: space-between; align-items: flex-start; }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1a202c; margin-bottom: 4px; }
    .page-header p { font-size: 13px; color: #94a3b8; }

    .filter-bar {
        background: white; border-radius: 12px; padding: 16px 20px;
        border: 1px solid #f1f5f9; margin-bottom: 20px;
        display: flex; align-items: center; gap: 12px; flex-wrap: wrap;
    }
    .filter-bar label { font-size: 13px; font-weight: 600; color: #4a5568; }
    .filter-bar select {
        padding: 8px 12px; border: 1px solid #e2e8f0; border-radius: 8px;
        font-size: 13px; color: #1a202c; outline: none;
    }
    .filter-bar select:focus { border-color: #c95b91; }
    .btn-filter {
        background: #c95b91; color: white; border: none;
        padding: 8px 18px; border-radius: 8px; font-size: 13px;
        font-weight: 600; cursor: pointer;
    }
    .btn-filter:hover { background: #b04b7b; }

    .summary-bar {
        display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap;
    }
    .summary-item {
        background: white; border-radius: 10px; padding: 14px 20px;
        border: 1px solid #f1f5f9; flex: 1; min-width: 140px;
    }
    .summary-label { font-size: 11px; color: #94a3b8; font-weight: 600; text-transform: uppercase; margin-bottom: 6px; }
    .summary-value { font-size: 24px; font-weight: 800; color: #1a202c; }

    .table-custom { width: 100%; border-collapse: collapse; }
    .table-custom thead th {
        text-align: left; font-size: 12px; text-transform: uppercase;
        letter-spacing: 0.5px; color: #94a3b8; font-weight: 600;
        padding: 12px 16px; border-bottom: 1px solid #f1f5f9;
    }
    .table-custom tbody td {
        padding: 13px 16px; font-size: 13px; color: #4a5568;
        border-bottom: 1px solid #f8fafc; vertical-align: middle;
    }
    .table-custom tbody tr:last-child td { border-bottom: none; }

    .user-name { font-weight: 600; color: #1a202c; }
    .user-email { font-size: 11px; color: #94a3b8; }
    .book-title { font-weight: 600; color: #1a202c; }
    .book-author { font-size: 11px; color: #94a3b8; }

    .badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .badge-pending  { background: #fff7ed; color: #ea580c; }
    .badge-borrowed { background: #eef2ff; color: #4f46e5; }
    .badge-returned { background: #ecfdf5; color: #059669; }

    .empty-state { text-align: center; padding: 50px; color: #cbd5e0; }
    .empty-state i { font-size: 30px; margin-bottom: 10px; display: block; }
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <h1>Laporan Peminjaman</h1>
        <p>Data peminjaman buku berdasarkan periode waktu.</p>
    </div>
</div>

{{-- Filter --}}
<form action="{{ route('admin.reports.index') }}" method="GET">
    <div class="filter-bar">
        <label>Bulan:</label>
        <select name="bulan">
            @foreach(['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $val => $nama)
                <option value="{{ $val }}" {{ $bulan == $val ? 'selected' : '' }}>{{ $nama }}</option>
            @endforeach
        </select>

        <label>Tahun:</label>
        <select name="tahun">
            @for($y = date('Y'); $y >= 2023; $y--)
                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>

        <button type="submit" class="btn-filter">
            <i class="fas fa-search"></i> Tampilkan
        </button>
    </div>
</form>

{{-- Summary --}}
<div class="summary-bar">
    <div class="summary-item">
        <div class="summary-label">Total Peminjaman</div>
        <div class="summary-value">{{ $borrowings->count() }}</div>
    </div>
    <div class="summary-item">
        <div class="summary-label">Sudah Dikembalikan</div>
        <div class="summary-value" style="color:#059669;">{{ $borrowings->where('status','returned')->count() }}</div>
    </div>
    <div class="summary-item">
        <div class="summary-label">Sedang Dipinjam</div>
        <div class="summary-value" style="color:#4f46e5;">{{ $borrowings->where('status','borrowed')->count() }}</div>
    </div>
    <div class="summary-item">
        <div class="summary-label">Menunggu Konfirmasi</div>
        <div class="summary-value" style="color:#ea580c;">{{ $borrowings->where('status','pending')->count() }}</div>
    </div>
</div>

{{-- Tabel --}}
<div class="card-custom">
    @if($borrowings->count() > 0)
    <table class="table-custom">
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Buku Dipinjam</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowings as $i => $b)
            <tr>
                <td style="color:#cbd5e0;">{{ $i + 1 }}</td>
                <td>
                    <div class="user-name">{{ $b->user->name ?? '-' }}</div>
                    <div class="user-email">{{ $b->user->email ?? '' }}</div>
                </td>
                <td>
                    <div class="book-title">{{ $b->book->title ?? '-' }}</div>
                    <div class="book-author">{{ $b->book->author ?? '' }}</div>
                </td>
                <td>{{ $b->created_at->format('d M Y') }}</td>
                <td>
                    @if($b->return_date)
                        {{ \Carbon\Carbon::parse($b->return_date)->format('d M Y') }}
                    @else
                        <span style="color:#cbd5e0;">-</span>
                    @endif
                </td>
                <td>
                    @if($b->status === 'pending')
                        <span class="badge badge-pending">Menunggu</span>
                    @elseif($b->status === 'borrowed')
                        <span class="badge badge-borrowed">Dipinjam</span>
                    @else
                        <span class="badge badge-returned">Dikembalikan</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state">
        <i class="fas fa-file-alt"></i>
        <span>Tidak ada data peminjaman pada periode ini.</span>
    </div>
    @endif
</div>

@endsection