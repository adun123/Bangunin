<x-admin-layout title="Dashboard Admin">
    <div class="p-6  min-h-screen text-white">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Panel Pengguna Aktif -->
            <div class="bg-white text-black rounded-xl p-4 shadow-md col-span-1">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Pengguna Aktif</h2>
                    <span class="text-sm text-gray-500">{{ now()->format('F Y') }}</span>
                </div>
                <div class="space-y-4">
                    @auth
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
                                alt="{{ Auth::user()->name }}" 
                                class="w-10 h-10 rounded-full" />
                            <div>
                                <p class="font-semibold text-sm">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <i class="bi bi-check-circle-fill text-green-500" title="Sedang Aktif"></i>
                    </div>
                    @endauth
                </div>
            </div>


            <!-- Panel Statistik -->
            <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white rounded-xl p-5 shadow-md flex items-center gap-4">
                    <div class="bg-green-100 p-3 rounded-full">
                        <img src="https://cdn-icons-png.flaticon.com/512/4086/4086679.png" class="w-8 h-8" alt="New User">
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $newUsers }}</p>
                        <p class="text-sm text-gray-600">Pengguna Baru</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-5 shadow-md flex items-center gap-4">
                    <div class="bg-red-100 p-3 rounded-full">
                        <img src="https://cdn-icons-png.flaticon.com/512/4086/4086662.png" class="w-8 h-8" alt="Canceled">
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $canceledOrders }}</p>
                        <p class="text-sm text-gray-600">Pesanan Dibatalkan</p>
                    </div>
                </div>


                <div class="bg-white rounded-xl p-5 shadow-md flex items-center gap-4">
                    <div class="bg-green-100 p-3 rounded-full">
                        <img src="https://cdn-icons-png.flaticon.com/512/4086/4086670.png" class="w-8 h-8" alt="Completed">
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $completedOrders }}</p>
                        <p class="text-sm text-gray-600">Pesanan Selesai</p>
                    </div>
                </div>


                <!-- Notifikasi -->
                <div class="bg-blue-700 rounded-xl p-5 shadow-md flex items-start gap-4 text-white relative">
                    <i class="bi bi-bell text-xl"></i>
                    <div>
                        <p class="text-xs">10 menit lalu</p>
                        <p class="text-sm font-medium">Customer mengirim ulasan kasar</p>
                    </div>
                    <span class="absolute top-2 right-2 bg-white text-blue-700 text-xs px-2 py-1 rounded-full">21</span>
                </div>
            </div>
            
            
        </div>
        <div class="flex flex-col lg:flex-row gap-6">
            {{-- Section Grafik (Kiri) --}}
            <div class="flex-1 bg-white rounded-xl shadow-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-700">Pesanan</h2>
                        <p class="text-sm text-gray-500">Pesanan Pengguna selama 7 Hari Terakhir</p>
                    </div>
                    <button class="flex items-center border border-blue-500 text-blue-500 px-3 py-1.5 rounded-md hover:bg-blue-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Save Report
                    </button>
                </div>

                {{-- Grafik --}}
                <div class="bg-white rounded-xl p-6 shadow-md">
                    <h2 class="text-lg font-semibold mb-4">Grafik Pesanan 7 Hari Terakhir</h2>
                    <canvas id="ordersChart" height="100"></canvas>
                </div>
            </div>

           <!-- Aktivitas Terbaru -->
            <div class="bg-white rounded-xl p-5 shadow-md col-span-1">
                <h2 class="text-lg font-semibold text-black mb-4">Aktivitas Terbaru</h2>
                <div class="space-y-4">
                    @forelse($latestActivities as $activity)
                        <div class="flex items-start gap-3 border-b border-gray-100 pb-3">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full 
                                {{ $activity['type'] === 'review' ? 'bg-yellow-100' : ($activity['type'] === 'selesai' ? 'bg-green-100' : 'bg-red-100') }}">
                                @if($activity['type'] === 'review')
                                    ⭐
                                @elseif($activity['type'] === 'selesai')
                                    ✅
                                @else
                                    ❌
                                @endif
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-800">{{ $activity['user'] }}</p>
                                <p class="text-xs text-gray-600">{{ $activity['message'] }}</p>
                                <span class="text-[10px] text-gray-400">{{ $activity['time'] }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada aktivitas terbaru.</p>
                    @endforelse
                </div>
            </div>

        </div>


    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('ordersChart').getContext('2d');
    const ordersChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($dates), // Sumbu X (Tanggal)
            datasets: [{
                label: 'Jumlah Pesanan',
                data: @json($counts), // Sumbu Y (Jumlah Pesanan)
                fill: false,
                borderColor: 'rgb(37, 99, 235)', // Biru
                backgroundColor: 'rgba(37, 99, 235, 0.2)',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>

</x-admin-layout>
