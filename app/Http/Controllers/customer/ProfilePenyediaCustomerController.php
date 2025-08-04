<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PortofolioPenyedia;
use App\Models\User;

class ProfilePenyediaCustomerController extends Controller
{
    //
    
    
       public function show($id)
    {
        $penyedia = User::with(['perusahaan.reviews' => function($q) {
            $q->with('customer');
        }])->findOrFail($id);


        // Ambil hanya portofolio accepted milik user ini
        $portofolios = PortofolioPenyedia::where('user_id', $penyedia->id)
            ->where('status', 'accepted')
            ->get();

        return view('customer.penyedia.detail-penyedia', compact('penyedia', 'portofolios'));
    }

}
