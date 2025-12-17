<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // === PUBLIC (PENGUNJUNG) ===
    public function publicIndex()
    {
        $galleries = Gallery::latest()->get(); // Ambil foto terbaru
        return view('gallery.public', compact('galleries'));
    }

    // === ADMIN (CRUD) ===
    public function index()
    {
        $galleries = Gallery::all();
        return view('gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'caption' => 'required',
            'image' => 'required|image|max:5000' // Maks 5MB
        ]);

        $imagePath = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'caption' => $request->caption,
            'image' => $imagePath
        ]);

        return redirect()->route('galleries.index')->with('success', 'Foto berhasil diupload!');
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        return redirect()->route('galleries.index')->with('success', 'Foto dihapus!');
    }
}