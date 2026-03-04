<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::latest()->get();
        return view('admin.reviews.index', compact('reviews'));
    }

    public function create()
    {
        return view('admin.reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('reviews', 'public');
        }

        Review::create($validated);
        return redirect()->route('admin.reviews.index')->with('success', 'Ulasan pembeli berhasil ditambahkan.');
    }

    public function edit(Review $review)
    {
        return view('admin.reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($review->image_path) {
                Storage::disk('public')->delete($review->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('reviews', 'public');
        }

        $review->update($validated);
        return redirect()->route('admin.reviews.index')->with('success', 'Ulasan pembeli berhasil diperbarui.');
    }

    public function destroy(Review $review)
    {
        if ($review->image_path) {
            Storage::disk('public')->delete($review->image_path);
        }
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Ulasan pembeli berhasil dihapus.');
    }
}
