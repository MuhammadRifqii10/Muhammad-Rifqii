<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Menampilkan daftar berita [cite: 46]
    public function index()
    {
        $posts = Post::with('category', 'user')->latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    // Menampilkan halaman tambah berita [cite: 38]
    public function create()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    // Handle Upload Image dari Summernote menggunakan AJAX [cite: 57, 59]
    public function uploadImage(Request $request)
{
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        
        // Ganti 'post_images' menjadi 'news_images' agar sesuai dengan View kamu
        $path = $file->storeAs('news_images', $filename, 'public'); 

        return response()->json([
            'url' => asset("storage/{$path}"),
            'filename' => $filename
        ]);
    }
    return response()->json(['error' => 'Gagal mengupload gambar'], 400);
}

    // Menyimpan berita ke database 
  public function store(Request $request)
{
    $request->validate([
        'title'       => 'required|string|max:255',
        'content'     => 'required',
        // UBAH BAGIAN INI: Jangan pakai 'image' atau 'mimes' karena yang dikirim cuma string nama file
        'image'       => 'required', 
        'category_id' => 'required|exists:categories,id',
    ]);

    Post::create([
        'title'       => $request->title,
        'slug'        => \Illuminate\Support\Str::slug($request->title),
        'content'     => $request->content,
        'image'       => $request->image, // Ini akan menyimpan nama file (hasil dari AJAX)
        'user_id'     => auth()->id(),
        'category_id' => $request->category_id,
    ]);

    return redirect()->route('posts.index')->with('success', 'Berita berhasil disimpan!');
}
    // Menampilkan form edit berita
public function edit($id)
{
    $post = Post::findOrFail($id);
    $categories = Category::all();
    return view('admin.posts.edit', compact('post', 'categories'));
}

// Memperbarui berita di database
public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);
    
    $request->validate([
        'title'       => 'required|string|max:255',
        'content'     => 'required',
        'category_id' => 'required|exists:categories,id',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Tambahkan validasi image
    ]);

    $data = [
        'title'       => $request->title,
        'slug'        => Str::slug($request->title),
        'content'     => $request->content,
        'category_id' => $request->category_id,
    ];

    // Cek jika ada upload gambar baru
    if ($request->hasFile('image')) {
        // Hapus gambar lama dari storage
        if ($post->image) {
            Storage::disk('public')->delete('post_images/' . $post->image);
        }

        // Upload gambar baru
        $file = $request->file('image');
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('post_images', $filename, 'public');
        
        $data['image'] = $filename;
    }

    $post->update($data);

    return redirect()->route('posts.index')->with('success', 'Berita berhasil diperbarui.');
}

// Menghapus berita
public function destroy($id)
{
    $post = Post::findOrFail($id);
    
    // Hapus file fisik gambar jika ada
    if ($post->image) {
        Storage::disk('public')->delete('post_images/' . $post->image);
    }
    
    $post->delete();
    return redirect()->route('posts.index')->with('success', 'Berita berhasil dihapus.');
}
}