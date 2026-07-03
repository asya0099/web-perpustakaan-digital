<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle($bookId)
    {
        $userId = Auth::id();

        $existing = Favorite::where('user_id', $userId)
                            ->where('book_id', $bookId)
                            ->first();

        if ($existing) {
            $existing->delete();
            $message = 'Buku dihapus dari favorit.';
            $isFav = false;
        } else {
            Favorite::create([
                'user_id' => $userId,
                'book_id' => $bookId,
            ]);
            $message = 'Buku ditambahkan ke favorit!';
            $isFav = true;
        }

        return back()->with('fav_message', $message)->with('isFav', $isFav);
    }
}