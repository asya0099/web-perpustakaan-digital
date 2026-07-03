<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // Tampilkan Daftar Buku
    public function index()
    {
        $books = Book::with('category')->latest()->get();
        return view('admin.books.index', compact('books'));
    }

    // Tampilkan Form Tambah Buku
    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    // Simpan Buku Baru
    public function store(Request $request)
    {
        $request->validate([
            'title'                => 'required|string|max:255',
            'author'               => 'required|string|max:255',
            'category_id'          => 'required|exists:categories,id',
            'stock'                => 'required|integer|min:0',
            'description'          => 'nullable|string',
            'cover'                => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'publisher'            => 'nullable|string|max:255',
            'publication_year'     => 'nullable|digits:4|integer',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        Book::create([
            'title'                => $request->title,
            'author'               => $request->author,
            'category_id'          => $request->category_id,
            'stock'                => $request->stock,
            'description'          => $request->description,
            'cover'                => $coverPath,
            'publisher'            => $request->publisher,
            'publication_year'     => $request->publication_year,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku baru berhasil ditambahkan!');
    }

    // Tampilkan Form Edit Buku
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    // Update Data Buku
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title'                => 'required|string|max:255',
            'author'               => 'required|string|max:255',
            'category_id'          => 'required|exists:categories,id',
            'stock'                => 'required|integer|min:0',
            'description'          => 'nullable|string',
            'cover'                => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'publisher'            => 'nullable|string|max:255',
            'publication_year'     => 'nullable|digits:4|integer',
        ]);

        if ($request->hasFile('cover')) {
            if ($book->cover && Storage::disk('public')->exists($book->cover)) {
                Storage::disk('public')->delete($book->cover);
            }
            $book->cover = $request->file('cover')->store('covers', 'public');
        }

        $book->update([
            'title'                => $request->title,
            'author'               => $request->author,
            'category_id'          => $request->category_id,
            'stock'                => $request->stock,
            'description'          => $request->description,
            'cover'                => $book->cover,
            'publisher'            => $request->publisher,
            'publication_year'     => $request->publication_year,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    // Hapus Buku
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus dari sistem.');
    }
}