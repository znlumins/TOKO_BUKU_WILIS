<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Shop;
use App\Models\Gallery; // [PENTING] Import model Gallery
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    // === BAGIAN PENGUNJUNG (PUBLIC) ===
    
    // 1. Halaman Depan (Home)
    public function publicIndex(Request $request)
    {
        $shops = Shop::all();
        $query = Book::with('shops'); 

        // Filter Toko
        if ($request->has('shop_id') && $request->shop_id != '') {
            $query->whereHas('shops', function($q) use ($request) {
                $q->where('shops.id', $request->shop_id);
            });
        }
        $books = $query->get();

        // Ambil 4 foto terbaru dari galeri untuk preview di Home
        $galleries = Gallery::latest()->take(4)->get();
        
        // Kirim semua data ke View
        return view('home', compact('books', 'shops', 'galleries'));
    }

    // 2. Halaman Detail Buku
    public function show($id)
    {
        $book = Book::with('shops')->findOrFail($id);
        return view('books.show', compact('book'));
    }

    // 3. Halaman Sejarah
    public function history()
    {
        return view('history');
    }

    // === BAGIAN ADMIN (CRUD) ===

    // List Buku (Admin)
    public function index()
    {
        $books = Book::with('shops')->get();
        return view('books.index', compact('books'));
    }

    // Form Tambah Buku
    public function create()
    {
        $shops = Shop::all();
        return view('books.create', compact('shops'));
    }

    // Simpan Buku Baru
    public function store(Request $request)
    {
        // Bersihkan titik dari harga (Format Rupiah)
        if($request->has('price')){
            $request->merge(['price' => str_replace('.', '', $request->price)]);
        }

        $request->validate([
            'shops' => 'required|array', 
            'title' => 'required',
            'author' => 'required',
            'image' => 'required|image|max:2048',
            'price' => 'required|numeric',
            'description' => 'required'
        ]);

        $imagePath = $request->file('image')->store('books', 'public');

        // Buat Buku
        $book = Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath
        ]);

        // Hubungkan ke Toko (Many-to-Many)
        $book->shops()->attach($request->shops);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // Form Edit Buku
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $shops = Shop::all();
        return view('books.edit', compact('book', 'shops'));
    }

    // Update Data Buku
    public function update(Request $request, $id)
    {
        // Bersihkan titik dari harga
        if($request->has('price')){
            $request->merge(['price' => str_replace('.', '', $request->price)]);
        }

        $request->validate([
            'shops' => 'required|array',
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|numeric',
            'description' => 'required'
        ]);

        $book = Book::findOrFail($id);

        // Update Gambar jika ada yang baru
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($book->image);
            $imagePath = $request->file('image')->store('books', 'public');
            $book->update(['image' => $imagePath]);
        }

        // Update Data Teks
        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'price' => $request->price,
            'description' => $request->description
        ]);

        // Update Toko (Sync)
        $book->shops()->sync($request->shops);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    // Hapus Buku
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        Storage::disk('public')->delete($book->image);
        $book->shops()->detach(); // Lepas hubungan toko
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }
}