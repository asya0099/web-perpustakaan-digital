@extends('user.layouts.app')

@section('content')

<h2>Buku Favorit</h2>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
        </tr>
    </thead>
    <tbody>
        @foreach($favorites as $favorite)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $favorite->book->title }}</td>
                <td>{{ $favorite->book->author }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection