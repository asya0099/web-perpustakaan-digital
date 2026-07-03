<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function store($bookId)
    {
        // Cek apakah user sudah meminjam buku ini dan belum dikembalikan
        $existing = Borrowing::where('user_id', Auth::id())
            ->where('book_id', $bookId)
            ->whereIn('status', ['pending', 'borrowed'])
            ->first();

        if ($existing) {
            return back()->with('borrow_message', 'Kamu sudah meminjam buku ini.');
        }

        Borrowing::create([
            'user_id'     => Auth::id(),
            'book_id'     => $bookId,
            'borrow_date' => now(),
            'status'      => 'pending',
        ]);

        return back()->with('borrow_message', 'Permintaan peminjaman berhasil dikirim!');
    }
}