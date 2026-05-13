<?php

namespace App\Http\Controllers;

// Import Model Category supaya controller bisa mengenali tabel categories
use App\Models\Category; 
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Method untuk menyimpan kategori baru (Operasi Create)
     */
    public function store(Request $request)
    {
        // Mengambil data dari request dan menyimpannya ke database
        $category = Category::create([
            'name' => $request->name
        ]);

        // Mengembalikan respon berupa JSON agar bisa dibaca di Postman
        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dibuat!',
            'data'    => $category
        ], 201);
    }
}