<?php

namespace App\Http\Controllers\penyedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Perusahaan;
use Illuminate\Support\Facades\Auth;

class PerusahaanPenyediaController extends Controller
{
   public function store(Request $request)
{
    $request->validate([
        'nama_pt' => 'required|string|max:255',
        'bidang_jasa' => 'required|string|max:255',
        'lokasi' => 'required|string|max:255',
        'tahun_berdiri' => 'required|numeric|min:1900|max:' . date('Y'),
        'deskripsi' => 'required|string',
        'mengapa_memilih_kami' => 'nullable|string',
        'photo_perusahaan' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $photoPath = null;
    if ($request->hasFile('photo_perusahaan')) {
        $photoPath = $request->file('photo_perusahaan')->store('foto-perusahaan', 'public');
    }

    Perusahaan::create([
        'user_id' => Auth::id(),
        'nama_pt' => $request->nama_pt,
        'bidang_jasa' => $request->bidang_jasa,
        'lokasi' => $request->lokasi,
        'tahun_berdiri' => $request->tahun_berdiri,
        'deskripsi' => $request->deskripsi,
        'mengapa_memilih_kami' => $request->mengapa_memilih_kami,
        'photo_perusahaan' => $photoPath,
    ]);

    return redirect()->route('penyedia.home')->with('success', 'Perusahaan berhasil ditambahkan.');
}


    public function create()
    {
        return view('penyedia.perusahaan.tambah-perusahaan');
    }
    public function index()
    {
        $perusahaan = Auth::user()->perusahaan;

        if (!$perusahaan) {
            return redirect()->route('penyedia.perusahaan.create')
                ->with('error', 'Silakan isi data perusahaan terlebih dahulu.');
        }

        return view('penyedia.perusahaan.detail-perusahaan', compact('perusahaan'));
    }
}
