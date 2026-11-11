<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Cek stok cukup atau nggak
        if ($book->stok < $validated['jumlah']) {
            return back()
                ->withInput()
                ->with('error', "Stok buku '{$book->title}' tidak cukup. Stok tersedia: {$book->stok}");
        }

        DB::transaction(function () use ($validated, $book) {
            // 1. Bikin data borrowing
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'member_id' => $validated['member_id'],
                'tanggal_peminjaman' => now(),
                'due_date' => now()->addDays(7),
                'status' => 'borrowed',
            ]);

            // 2. Bikin detail borrowing
            BorrowingDetail::create([
                'borrowing_id' => $borrowing->id,
                'book_id' => $validated['book_id'],
                'jumlah' => $validated['jumlah'],
            ]);

            // 3. Kurangi stok buku
            $book->decrement('stok', $validated['jumlah']);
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
        $borrowing = Borrowing::with('details.book')->findOrFail($id);
        return view('borrowings.edit', compact('borrowing'));
    }

    public function update(Request $request, string $id)
    {
        $borrowing = Borrowing::with('details.book')->findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:borrowed,returned',
        ]);

        // Kalau status berubah dari borrowed jadi returned, kembaliin stok
        if ($borrowing->status === 'borrowed' && $validated['status'] === 'returned') {
            DB::transaction(function () use ($borrowing, $validated) {
                $borrowing->update([
                    'status' => 'returned',
                    'tanggal_pengembalian' => now(),
                ]);

                foreach ($borrowing->details as $detail) {
                    $detail->book->increment('stok', $detail->jumlah);
                }
            });

            return redirect()
                ->route('borrowings.index')
                ->with('success', 'Peminjaman berhasil dikembalikan, stok sudah ditambahkan');
        }

        $borrowing->update(['status' => $validated['status']]);

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $borrowing = Borrowing::with('details.book')->findOrFail($id);

        DB::transaction(function () use ($borrowing) {
            // Kalau masih status borrowed, kembaliin stok dulu
            if ($borrowing->status === 'borrowed') {
                foreach ($borrowing->details as $detail) {
                    $detail->book->increment('stok', $detail->jumlah);
                }
            }

            // Hapus borrowing (detail auto-hapus karena cascadeOnDelete di migration)
            $borrowing->delete();
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil dihapus');
    }
}
