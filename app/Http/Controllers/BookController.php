<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Http\Requests\BookStoreRequest;
use App\Http\Requests\BookUpdateRequest;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $books = Book::with('category')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            })
            ->paginate(10)
            ->withQueryString();

        return view('books.index', compact('books', 'search'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(BookStoreRequest $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stok' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $book = Book::with('category')->findOrFail($id);
        return view('books.show', compact('book'));
    }

    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(BookUpdateRequest $request, string $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stok' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil diupdate');
    }

     public function destroy(string $id) 
    { 
        $book = Book::findOrFail($id); 
 
        // 1. Masih dipinjam 
        $activeCount = $book->borrowingDetails() 
            ->whereHas('borrowing', function ($query) { 
                $query->where('status', 'borrowed'); 
            }) 
            ->count(); 
 
        if ($activeCount > 0) { 
            return redirect() 
                ->route('books.index') 
                ->with('error', "Buku '{$book->title}' tidak bisa dihapus karena 
masih dipinjam. Tunggu buku dikembalikan dulu."); 
        } 
 
        // 2. Pernah dipinjam: riwayat transaksi harus tetap tersimpan 
        if ($book->borrowingDetails()->exists()) { 
            return redirect() 
                ->route('books.index') 
                ->with('error', "Buku '{$book->title}' tidak bisa dihapus karena 
memiliki riwayat peminjaman. Riwayat transaksi perpustakaan harus tetap tersimpan."); 
        } 
 
        $book->delete(); 
 
        return redirect() 
            ->route('books.index') 
            ->with('success', 'Buku berhasil dihapus'); 
    } 
}
