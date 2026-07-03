<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. Tampilkan Semua Kategori
    public function index()
    {
        $categories = Category::with('books')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    // 2. Simpan Kategori Baru ke Database
    // Tampilkan Form Tambah Kategori
    public function create()
    {
        return view('admin.categories.create');
    }

    // Simpan Kategori Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    // 3. Proses Update Kategori
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    // 4. Hapus Kategori
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // Opsional: Validasi jika kategori masih terikat ke buku tertentu
        if ($category->books()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh beberapa buku.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}