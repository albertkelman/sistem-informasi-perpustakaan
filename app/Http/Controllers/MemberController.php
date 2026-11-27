<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Http\Requests\MemberStoreRequest;
use App\Http\Requests\MemberUpdateRequest;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::all();
        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(MemberStoreRequest $request)
    {
        $validated = $request->validated();
        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member berhasil ditambahkan');
    }

    public function show(string $id)
    {
        $member = Member::with('borrowings.details.book')->findOrFail($id); 
        return view('members.show', compact('member')); 
    }

    public function edit(string $id)
    {
        $member = Member::findOrFail($id);
        return view('members.edit', compact('member'));
    }

    public function update(MemberUpdateRequest $request, string $id)
    {
        $member = Member::findOrFail($id);
        $validated = $request->validated();
        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Member berhasil diupdate');
    }

    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);

        // 1. Masih ada buku yang belum dikembalikan
        $activeCount = $member->borrowings()->where('status', 'borrowed')->count();
        if ($activeCount > 0) {
            return redirect()
                ->route('members.index')
                ->with('error', "Member '{$member->name}' tidak bisa dihapus karena masih punya {$activeCount} peminjaman aktif. Pastikan semua buku dikembalikan dulu.");
        }

        // 2. Sudah pernah meminjam: riwayat transaksi harus tetap tersimpan
        if ($member->borrowings()->exists()) {
            return redirect()
                ->route('members.index')
                ->with('error', "Member '{$member->name}' tidak bisa dihapus karena memiliki riwayat peminjaman. Riwayat transaksi perpustakaan harus tetap tersimpan.");
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Member berhasil dihapus');
    }
}