<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; 

use App\Models\Proyek;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\PerusahaanReview;
class DashboardController extends Controller
{
    //
    public function index()
    {
     $month = now()->month;

    // Ambil jumlah user baru bulan ini (bisa semua role, atau filter tertentu)
    $newUsers = User::whereMonth('created_at', $month)->count();

    // Ambil pengguna berdasarkan role
    $providers = User::where('role', 'provider')->get();
    $customers = User::where('role', 'customer')->get();

       // Hitung pesanan dibatalkan
    $canceledOrders = Proyek::where('status', 'rejected')->count();

     // Hitung pesanan selesai
    $completedOrders = Proyek::where('status', 'selesai')->count();

        // Ambil pengguna yang sedang login
      $currentUser = Auth::user();

        // Ambil pengguna yang aktif dalam 5 menit terakhir
      $activeUsers = User::where('last_login', '>=', now()->subMinutes(5))->get();

        
          // --- Grafik Pesanan per Hari (7 hari terakhir) ---
    $dates = collect();
    $counts = collect();



    for ($i = 6; $i >= 0; $i--) {
        $date = now()->subDays($i)->format('Y-m-d');
        $dates->push(Carbon::parse($date)->format('d M')); // Label X
        $counts->push(
            Proyek::whereDate('created_at', $date)->count() // Jumlah proyek per hari
        );
    }

     // --- Aktivitas Terbaru ---
    $latestActivities = collect();

    // 1. Ulasan Terbaru
    $reviews = PerusahaanReview::with('user')
    ->orderBy('created_at', 'desc')
    ->take(5)
    ->get()
    ->map(function($review) {
        return [
            'type' => 'review',
            'user' => $review->user->name ?? 'User Tidak Diketahui',
            'message' => "Memberikan ulasan: \"{$review->ulasan}\"",
            'time' => $review->created_at->diffForHumans(),
        ];
    });


    // 2. Proyek Selesai atau Ditolak
    $projects = Proyek::with('customer')
        ->whereIn('status', ['selesai', 'rejected'])
        ->orderBy('updated_at', 'desc')
        ->take(5)
        ->get()
        ->map(function($proyek) {
            return [
                'type' => $proyek->status,
                'user' => $proyek->customer->name ?? 'Customer',
                'message' => $proyek->status === 'selesai'
                    ? 'Menyelesaikan proyek'
                    : 'Proyek ditolak oleh penyedia',
                'time' => $proyek->updated_at->diffForHumans(),
            ];
        });

    // Gabungkan & urutkan aktivitas terbaru
    $latestActivities = $reviews->merge($projects)
        ->sortByDesc('time')
        ->take(5);


        return view('admin.dashboard', compact('newUsers', 'providers', 'customers', 'canceledOrders', 'completedOrders','currentUser', 'activeUsers', 'dates', 'counts', 'latestActivities'));
    }
}
