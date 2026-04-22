<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\post;
use App\Models\Category;

class homeController extends Controller
{
   public function index()
    {
        // Mengambil 6 berita terbaru
        $posts = Post::with('category')->latest()->paginate(6);
        // Mengambil semua kategori untuk sidebar/menu
        $categories = \App\Models\Category::withCount('posts')->get();

        return view('welcome', compact('posts', 'categories'));
    }
}
