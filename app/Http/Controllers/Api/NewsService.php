<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class NewsService extends Controller
{
    public function index()
    {
        $news = News::with('category')->latest()->get();
        return response()->json(['status' => true, 'data' => $news], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string',
            'content'     => 'required',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) return response()->json($validator->errors(), 422);

        // Proses Upload
        $image = $request->file('image');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->storeAs('public/news', $imageName);

        $news = News::create([
            'title'       => $request->title,
            'slug'        => Str::slug($request->title),
            'content'     => $request->content,
            'category_id' => $request->category_id,
            'image'       => $imageName,
        ]);

        return response()->json(['status' => true, 'message' => 'Berhasil tambah berita', 'data' => $news], 201);
    }

    // Tambahkan juga fungsi show, update, dan destroy sesuai kebutuhan CRUD
}