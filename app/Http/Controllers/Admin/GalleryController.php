<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = GalleryItem::orderBy('created_at', 'desc')->paginate(12);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.gallery.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'caption' => 'nullable',
            'image_path' => 'required|image|max:3072',
        ]);

        if ($request->hasFile('image_path')) {
            $path = $request->file('image_path')->store('gallery', 'public');
            $validated['image_path'] = $path;
        }

        GalleryItem::create($validated);

        return redirect()->route('admin.gallery.index')->with('success', 'Foto berhasil diunggah.');
    }

    public function destroy(GalleryItem $gallery)
    {
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with('success', 'Foto berhasil dihapus.');
    }
}
