<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'content' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // Secara default, ulasan dari publik diset tidak aktif (menunggu persetujuan admin)
        $validated['is_active'] = false;

        if ($request->hasFile('image')) {
            $request->validate(['image' => 'image|mimes:jpeg,png,jpg,webp|max:2048']);
            $validated['image_path'] = $request->file('image')->store('reviews', 'public');
        }

        Review::create($validated);

        return redirect()->back()->with('success', 'Terima kasih! Ulasan Anda telah berhasil dikirim dan sedang menunggu persetujuan admin sebelum ditampilkan.');
    }
}
