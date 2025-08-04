<?php

namespace App\Http\Controllers\penyedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proyek;
use Illuminate\Support\Facades\Auth;


class ProyekPenyediaController extends Controller
{
    //
    public function index()
    {
         $proyek = Proyek::with(['customer', 'penyedia'])
        ->where('penyedia_id', Auth::id()) // hanya proyek untuk penyedia yang login
        ->latest()
        ->get();
        return view('penyedia.proyek.proyek-penyedia', compact('proyek'));
    }

    public function show($id)
    {
    $proyek = Proyek::with('lastProgress')->findOrFail($id);
    $lastProgress = $proyek->lastProgress;
    $progressPercent = $lastProgress?->persentase_progress ?? 0;
        return view('penyedia.proyek.proyek-detail-penyedia', compact('proyek', 'progressPercent', 'lastProgress'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected,berjalan,selesai',
        ]);

        $proyek = Proyek::findOrFail($id);
        $proyek->status = $request->status;
        $proyek->save();

        return back()->with('success', 'Status proyek berhasil diperbarui');
    }
}
