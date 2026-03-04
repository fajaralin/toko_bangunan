<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($slug)
    {
        // Temukan kategori berdasarkan slug
        $category = Category::where('slug', $slug)->firstOrFail();
        
        // Ambil produk yang terhubung dengan kategori ini
        // Kita juga tambahkan paginasi agar tidak terlalu berat jika produknya banyak
        $products = $category->products()->latest()->paginate(12);

        // Kembalikan view (yang akan kita buat selanjutnya)
        return view('category.show', compact('category', 'products'));
    }
}
