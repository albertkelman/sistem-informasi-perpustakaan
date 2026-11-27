<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\BorrowingStoreRequest;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'member', 'details.book'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();
        $books = Book::where('stok', '>', 0)->orderBy('title')->get();
        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(BorrowingStoreRequest $request)
{
    $validated = $request->validated();

        // Ambil hanya baris yang bukunya dipilih
        $items = collect($validated['items'])
            ->filter(fn ($item) => ! empty($item['book_id']))
            ->values();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal satu buku.',
            ]);
        }

        DB::transaction(function () use ($validated, $items) {
            // 1. Catat transaksi peminjaman
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'member_id' => $validated['member_id'],
                'tanggal_peminjaman' => now(),
                'due_date' => now()->addDays(7),
                'status' => 'borrowed',
            ]);

            foreach ($items as $item) {
                // Kunci baris buku supaya stok tidak dibaca ganda oleh request lain
                $book = Book::lockForUpdate()->findOrFail($item['book_id']);

                // 2. Cek stok setiap buku
                if ($book->stok < $item['jumlah']) {
                    // Exception membatalkan seluruh transaksi (rollback)
                    throw ValidationException::withMessages([
                        'items' => "Stok buku '{$book->title}' tidak cukup. Stok tersedia: {$book->stok}.",
                    ]);
                }

                // 3. Catat detail buku yang dipinjam
                $borrowing->details()->create([
                    'book_id' => $book->id,
                    'jumlah' => $item['jumlah'],
                ]);

                // 4. Kurangi stok
                $book->decrement('stok', $item['jumlah']);
            }
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil dibuat');
}

    public function show(string $id)
    {
        $borrowing = Borrowing::with(['user', 'member', 'details.book'])->findOrFail($id);
        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(string $id)
    {
        $borrowing = Borrowing::with(['member', 'details.book'])->findOrFail($id);

        if ($borrowing->status === 'returned') {
            return redirect()
                ->route('borrowings.show', $borrowing->id)
                ->with('error', 'Transaksi ini sudah dikembalikan dan tidak bisa diproses ulang.');
        }

        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate(
            ['status' => 'required|in:returned'],
            [
                'status.required' => 'Status wajib diisi.',
                'status.in' => 'Status hanya bisa diubah menjadi Dikembalikan.',
            ]
        );

        $processed = DB::transaction(function () use ($id) {
            // Kunci baris transaksi supaya klik dua kali tidak diproses dua kali
            $borrowing = Borrowing::with('details.book')->lockForUpdate()->findOrFail($id);

            if ($borrowing->status === 'returned') {
                return false;
            }

            $borrowing->update([
                'status' => 'returned',
                'tanggal_pengembalian' => now(),
            ]);

            foreach ($borrowing->details as $detail) {
                $detail->book->increment('stok', $detail->jumlah);
            }

            return true;
        });

        if (! $processed) {
            return redirect()
                ->route('borrowings.show', $id)
                ->with('error', 'Transaksi ini sudah dikembalikan dan tidak bisa diproses ulang.');
        }

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Buku berhasil dikembalikan, stok sudah ditambahkan');
    }

     public function destroy(string $id) 
    { 
        $borrowing = Borrowing::with('details.book')->findOrFail($id); 
 
        // Transaksi yang sudah dikembalikan adalah riwayat, tidak boleh dihapus 
        if ($borrowing->status === 'returned') { 
            return redirect()
             ->route('borrowings.index') 
                ->with('error', 'Transaksi yang sudah dikembalikan tidak bisa dihapus 
karena merupakan riwayat peminjaman.'); 
        } 
 
        // Transaksi yang masih dipinjam boleh dibatalkan, stok dikembalikan 
        DB::transaction(function () use ($borrowing) { 
            foreach ($borrowing->details as $detail) { 
                $detail->book->increment('stok', $detail->jumlah); 
            } 
 
            // Detail ikut terhapus karena cascadeOnDelete di migration 
            $borrowing->delete(); 
        }); 
 
        return redirect() 
            ->route('borrowings.index') 
            ->with('success', 'Peminjaman dibatalkan, stok buku sudah dikembalikan'); 
    }
}
