<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Favorite;

class DashboardController extends Controller
{
    public function index()
{
    // Ambil riwayat peminjaman milik user yang login
    $riwayatPeminjaman = Borrowing::with('book')
        ->where('user_id', Auth::id())
        ->orderBy('created_at', 'desc')
        ->get();

    // Ambil daftar buku favorit milik user yang login
    $bukuFavorit = Favorite::with('book')
        ->where('user_id', Auth::id())
        ->get();

    // AMBIL KATALOG BUKU TERBARU (Misal kita ambil 6 buku terbaru untuk Dashboard)
    $katalogBuku = \App\Models\Book::latest()->take(6)->get(); 

    // Kirim semua variabel ke view
    return view('user.dashboard', compact('riwayatPeminjaman', 'bukuFavorit', 'katalogBuku'));
}
}