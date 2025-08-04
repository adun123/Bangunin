<?php

namespace App\Http\Controllers\penyedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PortofolioPenyedia;
use App\Models\PortofolioImage;

class PortofolioPenyediaController extends Controller
{
    //
    public function store(Request $request)
{
    $request->validate([
        'nama_portofolio' => 'required|string|max:255',
        'jenis_layanan' => 'required|string|max:255',
        'images.*' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        'tanggal_mulai' => 'nullable|date',
        'tanggal_selesai' => 'nullable|date',
        'foto_utama' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    
    ]);

    $user = Auth::user();

    $portofolio = PortofolioPenyedia::create([
        'user_id' => $user->id,
        'nama_portofolio' => $request->nama_portofolio,
        'jenis_layanan' => $request->jenis_layanan,
        'tanggal_mulai' => $request->tanggal_mulai,
        'tanggal_selesai' => $request->tanggal_selesai,
        'foto_utama' => $request->file('foto_utama') ? $request->file('foto_utama')->store('portofolio_images', 'public') : null,
    ]);

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('portofolio_images', 'public');

            PortofolioImage::create([
                'portofolio_id' => $portofolio->id,
                'image_path' => $path,
            ]);
        }
    }

    return redirect()->route('penyedia.profile.index')->with('success', 'Portofolio berhasil disimpan.');
}
    

    public function create()
{
    $perusahaan = Auth::user()->perusahaan;

    if (!$perusahaan) {
        return redirect()->route('penyedia.perusahaan.create') // Ganti dengan rute yang sesuai untuk membuat perusahaan
            ->with('error', 'Silakan isi data perusahaan terlebih dahulu.');
    }

    return view('penyedia.portofolio.tambah-portofolio');
}

    public function index()
    {
       $perusahaan = Auth::user()->perusahaan;
       $portofolios = PortofolioPenyedia::where('user_id', Auth::id())
        ->where('status', 'accepted')
        ->get();

        return view('penyedia.Portofolio.penyedia-portofolio', compact('perusahaan', 'portofolios'));
    }

}
