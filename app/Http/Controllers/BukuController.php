<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Book::all();
        return view('page.book.index')->with([
        'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('page.book.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_buku'       => 'required|string|max:50|unique:books,id_buku',
            'judul'         => 'required|string|max:255',
            'jenis_koleksi' => 'nullable|string|max:100',
            'media'         => 'nullable|string|max:50',
            'pengarang'     => 'nullable|string|max:255',
            'penerbit'      => 'nullable|string|max:255',
            'tahun'         => 'nullable|integer|min:1900|max:' . date('Y'),
            'cetakan'       => 'nullable|integer',
            'edisi'         => 'nullable|string|max:50',
            'status'        => 'required|in:Tersedia,Dipinjam,Rusak',
        ]);

        Book::create([
            'id_buku'       => $request->id_buku,
            'judul'         => $request->judul,
            'jenis_koleksi' => $request->jenis_koleksi,
            'media'         => $request->media,
            'pengarang'     => $request->pengarang,
            'penerbit'      => $request->penerbit,
            'tahun'         => $request->tahun,
            'cetakan'       => $request->cetakan,
            'edisi'         => $request->edisi,
            'status'        => $request->status
        ]);

        return redirect()->route('book.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('book.index')
        ->with('success', 'Buku berhasil dihapus!');
    }
}
