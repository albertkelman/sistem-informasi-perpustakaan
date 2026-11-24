<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        // 4 Stats untuk cards
        $totalJudulBuku = Book::count();
        $totalStokBuku = Book::sum('stok');
        $totalMember = Member::count();
        $totalPeminjamanAktif = Borrowing::where('status', 'borrowed')->count();

        // 5 Peminjaman terakhir
        $peminjamanTerakhir = Borrowing::with(['user', 'member', 'details.book'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalJudulBuku',
            'totalStokBuku',
            'totalMember',
            'totalPeminjamanAktif',
            'peminjamanTerakhir'
        ));
    }
}
