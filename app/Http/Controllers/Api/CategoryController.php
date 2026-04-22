<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return response()->json([
            'status' => $categories->count() > 0,
            'message' => $categories->count() > 0 ? 'Berhasil' : 'Data tidak ditemukan',
            'data' => $categories
        ], $categories->count() > 0 ? 200 : 404);
    }

    public function store(Request $request)
    {
        if ($request->has('name') && !empty($request->name)) {
            $category = Category::create(['name' => $request->name]);
            return response()->json(['status' => true, 'message' => 'Berhasil', 'data' => $category], 200);
        }
        return response()->json(['status' => false, 'message' => 'Gagal, nama tidak boleh kosong'], 400);
    }

    public function show($id)
    {
        $category = Category::find($id);
        if ($category) {
            return response()->json(['status' => true, 'message' => 'Berhasil', 'data' => $category], 200);
        }
        return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $category->update(['name' => $request->name]);
        return response()->json(['status' => true, 'message' => 'Berhasil memperbarui data', 'data' => $category], 200);
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        if (!$category) {
            return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
        }
        $category->delete();
        return response()->json(['status' => true, 'message' => 'Berhasil menghapus data', 'data' => $category], 200);
    }
}