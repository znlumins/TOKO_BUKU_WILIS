<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    // === UNTUK PENGUNJUNG (Updated for Modal) ===
    public function publicIndex()
    {
        // Ambil data Toko BESERTA Bukunya (Eager Loading)
        $shops = Shop::with('books')->get();
        
        return view('shops.public', compact('shops'));
    }

    // === UNTUK ADMIN (Tetap Sama) ===
    public function index()
    {
        $shops = Shop::all();
        return view('shops.index', compact('shops'));
    }

    public function create()
    {
        return view('shops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'open_hours' => 'required',
            'rating' => 'required|numeric|min:1|max:5',
            'image' => 'required|image|max:2048'
        ]);

        $imagePath = $request->file('image')->store('shops', 'public');

        Shop::create([
            'name' => $request->name,
            'location' => $request->location,
            'open_hours' => $request->open_hours,
            'rating' => $request->rating,
            'image' => $imagePath
        ]);

        return redirect()->route('shops.index')->with('success', 'Toko berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $shop = Shop::findOrFail($id);
        return view('shops.edit', compact('shop'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'open_hours' => 'required',
            'rating' => 'required|numeric',
        ]);

        $shop = Shop::findOrFail($id);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($shop->image);
            $imagePath = $request->file('image')->store('shops', 'public');
            $shop->update(['image' => $imagePath]);
        }

        $shop->update([
            'name' => $request->name,
            'location' => $request->location,
            'open_hours' => $request->open_hours,
            'rating' => $request->rating,
        ]);

        return redirect()->route('shops.index')->with('success', 'Toko berhasil diupdate!');
    }

    public function destroy($id)
    {
        $shop = Shop::findOrFail($id);
        Storage::disk('public')->delete($shop->image);
        $shop->delete(); // Karena cascade, data di tabel pivot book_shop otomatis aman
        return redirect()->route('shops.index')->with('success', 'Toko dihapus!');
    }
}