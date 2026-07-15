<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $postCount = Post::count();
        $publishedCount = Post::where('status', 'published')->count();

        return view('admin.dashboard', compact('postCount', 'publishedCount'));
    }
}
