@extends('user.layouts.app')

@section('content')

<h2>Profile Saya</h2>

<div class="card border-0 rounded-4 p-4">
    <h5>Nama</h5>
    <p>{{ Auth::user()->name }}</p>

    <h5>Email</h5>
    <p>{{ Auth::user()->email }}</p>

    <h5>Role</h5>
    <p>{{ Auth::user()->role }}</p>
</div>

@endsection
