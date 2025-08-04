<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proyek;
use Illuminate\Support\Facades\Auth;
use App\Models\Perusahaan;
use App\Models\PerusahaanReview;

class ProyekPenyediaCustomerController extends Controller
{
    //
    public function index()
    {
        // Logic to fetch and display projects for penyedia
        return view('customer.proyek.tambah-proyek');
    }

     public function store(Request $request)
    {
        $request->validate([
            'style' => 'required|string',
            'bidang_jasa' => 'required|string',
            'luas' => 'required|numeric',
            'jumlah_kamar' => 'required|integer',
            'jumlah_lantai' => 'required|integer',
            'budget' => 'required|numeric',
        ]);

        // Cari perusahaan berdasarkan bidang_jasa yg mirip dengan style
        $perusahaan = Perusahaan::where('bidang_jasa', 'LIKE', "%{$request->bidang_jasa}%")
            ->inRandomOrder()
            ->first();

        return response()->json([
            'success' => true,
            'perusahaan' => $perusahaan,
        ]);
    }
       public function show($id)
        {
        $proyek = Proyek::with('lastProgress')->findOrFail($id);
            $lastProgress = $proyek->lastProgress;
            $progressPercent = $lastProgress?->persentase_progress ?? 0;
            return view('customer.proyek.detail-proyek', compact('proyek', 'progressPercent', 'lastProgress'));
        }


        
public function giveReview(Request $request, $id)
{
    $request->validate([
        'penilaian' => 'required|integer|min:1|max:5',
        'ulasan' => 'required|string|max:1000',
    ]);

    $proyek = Proyek::findOrFail($id);

    // Pastikan proyek selesai
    if ($proyek->status !== 'selesai') {
        return back()->with('error', 'Proyek belum selesai, tidak bisa memberi ulasan.');
    }

    // Ambil perusahaan penyedia terkait proyek
    $perusahaan = Perusahaan::where('user_id', $proyek->penyedia_id)->firstOrFail();

    // Simpan ulasan ke tabel perusahaan_reviews
    PerusahaanReview::create([
        'perusahaan_id' => $perusahaan->id,
        'customer_id' => $proyek->customer_id,
        'ulasan' => $request->ulasan,
        'penilaian' => $request->penilaian,
    ]);

    return back()->with('success', 'Ulasan dan penilaian berhasil dikirim!');
}



}
