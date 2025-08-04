<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\PortofolioPenyedia;
use Illuminate\Http\Request;

class PortofolioCustomerController extends Controller
{
    //
    public function index()
    {
        $portofolios = PortofolioPenyedia::where('status', 'accepted')->get();
        return view('customer.portofolio.portofolio-penyedia', compact('portofolios'));
    }
}
