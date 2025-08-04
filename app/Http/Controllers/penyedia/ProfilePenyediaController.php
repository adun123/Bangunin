<?php

namespace App\Http\Controllers\penyedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PortofolioPenyedia;

class ProfilePenyediaController extends Controller
{
    //
    public function index()
    {
    $perusahaan = Auth::user()->perusahaan;
    // Hanya ambil portofolio milik user yang sedang login
    $portofolios = PortofolioPenyedia::where('user_id', Auth::id())
        ->where('status', 'accepted')
        ->get();
    return view('penyedia.Portofolio.profile-penyedia', compact('perusahaan', 'portofolios'));
        }
}
