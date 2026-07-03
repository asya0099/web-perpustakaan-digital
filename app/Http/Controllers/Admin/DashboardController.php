<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use App\Models\Borrowing;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Total Data Riil dari Database
        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalCategories = Category::count();
        $totalBorrowings = Borrowing::count();

        // 2. Ambil Log Aktivitas Peminjaman Terbaru (Menampilkan nama asli user)
        $recentActivities = Borrowing::with(['user', 'book'])
            ->latest('updated_at')
            ->take(8)
            ->get();

        // 3. Hitung Data Peminjaman Riil Per Bulan untuk Grafik Chart.js
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[] = Borrowing::whereMonth('created_at', $m)
                ->whereYear('created_at', date('Y'))
                ->count();
        }

        return view('admin.dashboard', compact(
            'totalBooks', 
            'totalUsers', 
            'totalCategories', 
            'totalBorrowings',
            'recentActivities',
            'monthlyData'
        ));
    }
}