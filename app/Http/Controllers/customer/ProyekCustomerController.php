<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Proyek;
use Carbon\Carbon;

class ProyekCustomerController extends Controller
{
    public function create($penyedia_id)
    {
        return view('customer.proyek.ajukan-proyek', compact('penyedia_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyedia_id' => 'required|exists:users,id',
            'bidang_jasa' => 'required|string',
            'judul_proyek' => 'required|string',
            'lokasi' => 'required|string',
            'durasi' => 'required|integer',
            'nilai_kontrak' => 'required|numeric',
        ]);

        // Generate nomor kontrak otomatis
        $bulanRomawi = [1=>'I',2=>'II',3=>'III',4=>'IV',5=>'V',6=>'VI',7=>'VII',8=>'VIII',9=>'IX',10=>'X',11=>'XI',12=>'XII'];
        $nomorKontrak = sprintf(
            "%03d/KNTRK/%s/%s",
            Proyek::count() + 1,
            $bulanRomawi[date('n')],
            date('Y')
        );

        Proyek::create([
            'customer_id' => Auth::id(),
            'penyedia_id' => $request->penyedia_id,
            'nomor_kontrak' => $nomorKontrak,
            'bidang_jasa' => $request->bidang_jasa,
            'judul_proyek' => $request->judul_proyek,
            'lokasi' => $request->lokasi,
            'durasi' => $request->durasi,
            'deskripsi' => $request->deskripsi,
            'rincian_material' => $request->rincian_material,
            'nilai_kontrak' => $request->nilai_kontrak,
            'status' => 'pending',
        ]);

        return redirect()->route('customer.home')->with('success', 'Proyek berhasil diajukan!');
    }

    public function index()
    {
        $proyek = Proyek::where('customer_id', Auth::id())->latest()->get();
        return view('customer.proyek.proyek', compact('proyek'));
    }
}
