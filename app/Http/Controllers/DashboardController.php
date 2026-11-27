<?php 

namespace App\Http\Controllers; 

use App\Models\Book; 
use App\Models\Borrowing; 
use App\Models\BorrowingDetail; 
use App\Models\Member;

class DashboardController extends Controller 
{ 
    public function index() 
    { 
        $totalJudulBuku = Book::count(); 
        $totalStokBuku = Book::sum('stok'); 
        $totalMember = Member::count(); 
 
        // Jumlah eksemplar buku yang sedang dipinjam (belum dikembalikan) 
        $totalSedangDipinjam = BorrowingDetail::whereHas('borrowing', function 
($query) { 
            $query->where('status', 'borrowed'); 
        })->sum('jumlah'); 
 
        $peminjamanTerakhir = Borrowing::with(['user', 'member']) 
            ->orderBy('created_at', 'desc') 
            ->take(5) 
            ->get(); 
 
        return view('dashboard', compact( 
            'totalJudulBuku', 
            'totalStokBuku', 
            'totalMember', 
            'totalSedangDipinjam', 
            'peminjamanTerakhir' 
        )); 
    } 
} 
