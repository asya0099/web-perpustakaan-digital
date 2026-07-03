@extends('user.layouts.app')

@section('content')

<h2>Riwayat Peminjaman</h2>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach($borrowings as $b)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $b->book->title }}</td>
                <td>{{ $b->borrow_date }}</td>
                <td>
                    @if($b->status == 'approved')
                        <span class="badge bg-success">Disetujui</span>
                    @else
                        <span class="badge bg-warning">Pending</span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection