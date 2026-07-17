<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $postCount = \App\Models\Post::count();
        $publishedCount = \App\Models\Post::where('status', 'published')->count();
        
        // Sum total population (Laki-laki + Perempuan or just total if we store it as a single row)
        // Usually stored as a specific key or sum of groups. We'll default to 0 for now.
        $populationCount = \App\Models\Statistic::where('group', 'penduduk')->sum('value') ?? 0;
        
        $galleryCount = \App\Models\GalleryItem::count();

        return view('admin.dashboard', compact('postCount', 'publishedCount', 'populationCount', 'galleryCount'));
    }
}
