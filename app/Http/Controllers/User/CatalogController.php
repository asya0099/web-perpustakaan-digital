<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // Halaman Daftar Katalog Buku
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Book::with('category');

        // Fitur Search Buku
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        // Fitur Filter Kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Fitur Sorting
        if ($request->filled('sort')) {
            if ($request->sort == 'latest') {
                $query->latest();
            } elseif ($request->sort == 'az') {
                $query->orderBy('title', 'asc');
            } elseif ($request->sort == 'za') {
                $query->orderBy('title', 'desc');
            }
        } else {
            $query->latest();
        }

        // Simpan halaman pemanggil ke history stack
        $referer = url()->previous();
        $current = url()->current();

        if ($referer && $referer !== $current) {
            $history = session('nav_history', []);
            if (empty($history) || end($history) !== $referer) {
                $history[] = $referer;
                session(['nav_history' => $history]);
            }
        }

        $books = $query->paginate(12)->withQueryString();

        // 🟢 BENAR: Mengarah ke resources/views/user/catalog/index.blade.php
        return view('user.catalog.index', compact('books', 'categories'));
    }

    // Halaman Detail Buku Berdasarkan ID
    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);

        // Simpan halaman pemanggil ke history stack
        $referer = url()->previous();
        $current = url('/catalog/' . $id);

        if ($referer && $referer !== $current) {
            $history = session('nav_history', []);
            if (empty($history) || end($history) !== $referer) {
                $history[] = $referer;
                session(['nav_history' => $history]);
            }
        }

        return view('user.catalog.show', compact('book'));
    }
}