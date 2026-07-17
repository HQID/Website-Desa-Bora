<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Statistic;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function sejarah()
    {
        return view('pages.sejarah');
    }

    public function infografis()
    {
        $stats = Statistic::all()->keyBy('key');
        return view('pages.infografis', compact('stats'));
    }

    public function kabarDesa()
    {
        $posts = Post::where('status', 'published')
                     ->orderBy('published_at', 'desc')
                     ->paginate(6);
        return view('pages.kabar_desa', compact('posts'));
    }

    public function transparansi()
    {
        $galleries = GalleryItem::orderBy('created_at', 'desc')->get();
        return view('pages.transparansi', compact('galleries'));
    }

    public function kontak()
    {
        return view('pages.kontak');
    }
}
