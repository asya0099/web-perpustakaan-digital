@extends('layouts.admin')

@section('styles')
<style>
    .page-header { margin-bottom: 28px; }
    .page-header h1 { font-size: 22px; font-weight: 700; color: #1a202c; margin-bottom: 4px; }
    .page-header p { font-size: 13px; color: #94a3b8; }

    .table-custom { width: 100%; border-collapse: collapse; }
    .table-custom thead th {
        text-align: left; font-size: 12px; text-transform: uppercase;
        letter-spacing: 0.5px; color: #94a3b8; font-weight: 600;
        padding: 12px 16px; border-bottom: 1px solid #f1f5f9;
    }
    .table-custom tbody td {
        padding: 14px 16px; font-size: 14px; color: #4a5568;
        border-bottom: 1px solid #f8fafc; vertical-align: middle;
    }
    .table-custom tbody tr:last-child td { border-bottom: none; }

    .user-info { display: flex; flex-direction: column; }
    .user-name { font-weight: 600; color: #1a202c; font-size: 13px; }
    .user-email { font-size: 11px; color: #94a3b8; }

    .book-info { display: flex; flex-direction: column; }
    .book-title { font-weight: 600; color: #1a202c; font-size: 13px; }
    .book-author { font-size: 11px; color: #94a3b8; }

    .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-pending  { background: #fff7ed; color: #ea580c; }
    .badge-borrowed { background: #eef2ff; color: #4f46e5; }
    .badge-returned { background: #ecfdf5; color: #059669; }

    .btn-act {
        border: none; padding: 5px 10px; border-radius: 6px;
        font-size: 12px; font-weight: 600; cursor: pointer;
        text-decoration: none; display: inline-flex; align-items: center;
        gap: 4px; margin-right: 3px; color: white;
    }
    .btn-approve  { background: #4f46e5; }
    .btn-returned { background: #059669; }
    .btn-delete   { background: #fee2e2; color: #e53e3e; }
    .btn-act:hover { opacity: 0.85; }

    .empty-state { text-align: center; padding: 50px 0; color: #cbd5e0; }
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
    <h1>Kelola Peminjaman</h1>
    <p>Daftar seluruh transaksi peminjaman buku oleh anggota.</p>
</div>

@if(session('success'))
    <div style="background:#ecfdf5; color:#059669; padding:12px 16px; border-radius:8px; margin-bottom:16px; font-size:13px;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<div class="card-custom">
    @if($borrowings->count() > 0)
    <table class="table-custom">
        <thead>
            <tr>
                <th>Info User</th>
                <th>Info Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowings as $borrowing)
            <tr>
                <td>
                    <div class="user-info">
                        <span class="user-name">{{ $borrowing->user->name ?? '-' }}</span>
                        <span class="user-email">{{ $borrowing->user->email ?? '' }}</span>
                    </div>
                </td>
                <td>
                    <div class="book-info">
                        <span class="book-title">{{ $borrowing->book->title ?? '-' }}</span>
                        <span class="book-author">{{ $borrowing->book->author ?? '' }}</span>
                    </div>
                </td>
                <td>{{ $borrowing->created_at->format('d M Y') }}</td>
                <td>
                    @if($borrowing->return_date)
                        {{ \Carbon\Carbon::parse($borrowing->return_date)->format('d M Y') }}
                    @else
                        <span style="color:#cbd5e0;">-</span>
                    @endif
                </td>
                <td>
                    @if($borrowing->status === 'pending')
                        <span class="badge badge-pending">Menunggu</span>
                    @elseif($borrowing->status === 'borrowed')
                        <span class="badge badge-borrowed">Dipinjam</span>
                    @else
                        <span class="badge badge-returned">Dikembalikan</span>
                    @endif
                </td>
                <td style="white-space:nowrap;">
                    @if($borrowing->status === 'pending')
                        <form action="{{ route('admin.borrowings.approve', $borrowing->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-act btn-approve">
                                <i class="fas fa-check"></i> Setujui
                            </button>
                        </form>
                    @elseif($borrowing->status === 'borrowed')
                        <form action="{{ route('admin.borrowings.returned', $borrowing->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-act btn-returned">
                                <i class="fas fa-undo"></i> Kembali
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('admin.borrowings.destroy', $borrowing->id) }}" method="POST" style="display:inline;" id="form-delete-{{ $borrowing->id }}">
                        @csrf
                        @method('DELETE')
                    </form>
                    <button class="btn-act btn-delete" onclick="showModal({{ $borrowing->id }})">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state">
        <i class="fas fa-exchange-alt"></i>
        <span>Belum ada data peminjaman.</span>
    </div>
    @endif
</div>

{{-- Modal Konfirmasi Hapus --}}
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-icon">
            <i class="fas fa-trash"></i>
        </div>
        <div class="modal-title">Hapus Data Peminjaman?</div>
        <div class="modal-desc">Data peminjaman ini akan dihapus permanen dan tidak dapat dikembalikan.</div>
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