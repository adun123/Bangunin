<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PerusahaanReview;

class CommentController extends Controller
{
    public function index()
    {
        $reviews = PerusahaanReview::with('user', 'perusahaan')
            ->latest()
            ->get();

        return view('admin.Manajemen-comments', compact('reviews'));
    }

    public function destroy($id)
    {
        $review = PerusahaanReview::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus!');
    }
}
