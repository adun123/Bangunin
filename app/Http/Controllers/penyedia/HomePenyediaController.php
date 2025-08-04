<?php

namespace App\Http\Controllers\penyedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PortofolioPenyedia;

class HomePenyediaController extends Controller
{
    //
    public function index()
    {

         $portofolios = PortofolioPenyedia::where('user_id', Auth::id())
        ->where('status', 'accepted')
        ->get();
        return view('penyedia.home', compact('portofolios'));
    }
}
