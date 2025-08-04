<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\PortofolioPenyedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Perusahaan;

class HomeCustomerController extends Controller
{
    //
    public function index()
    {
        $user = Auth::user();

        // Ambil semua perusahaan yang punya minimal 1 portofolio accepted
        $perusahaans = Perusahaan::whereHas('user.portofolioPenyedia', function ($q) {
                $q->where('status', 'accepted');
            })
            ->with('user') // agar bisa ambil relasi user jika perlu
            ->get();
              // Ambil proyek milik user dengan progress terakhir
        $proyeks = $user->proyeks()->with('lastProgress')->get();
        return view('customer.home', compact('perusahaans', 'proyeks'));
    }
}
