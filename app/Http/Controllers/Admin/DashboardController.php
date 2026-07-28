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
        
        // Sum total population (Laki-laki + Perempuan only)
        $populationCount = \App\Models\Statistic::whereIn('key', ['laki_laki', 'perempuan'])->sum('value') ?? 0;
        
        $galleryCount = \App\Models\GalleryItem::count();

        return view('admin.dashboard', compact('postCount', 'publishedCount', 'populationCount', 'galleryCount'));
    }
}
