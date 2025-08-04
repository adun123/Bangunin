<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PortofolioPenyedia;

class PortfolioController extends Controller
{
    //
    public function index()
    {
         $portofolios = PortofolioPenyedia::with(['user', 'images'])->get();
        return view('admin.Verifikasi-portofolio', compact('portofolios'));
    }

 public function updateStatus(Request $request, $id)
{
    $validated = $request->validate([
        'status' => 'required|in:pending,accepted,denied'
    ]);

    $porto = PortofolioPenyedia::findOrFail($id);
    $porto->status = $validated['status'];
    $porto->save();

    return response()->json(['message' => 'Status updated successfully']);
}


}
