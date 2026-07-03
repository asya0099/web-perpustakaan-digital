<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;

class BorrowingController extends Controller
{

    public function index()
    {
        $borrowings = Borrowing::with(
            'user',
            'book'
        )->get();
        return view(
            'admin.borrowings.index',
            compact('borrowings')
        );
    }

    public function approve($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->status='borrowed';
        $borrowing->save();
        return back();
    }

    public function destroy($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->delete();
        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }

    public function returned($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->status = 'returned';
        $borrowing->return_date = now()->toDateString(); // ← tambahan ini
        $borrowing->save();
        return back()->with('success', 'Buku berhasil ditandai dikembalikan.');
    }
}
