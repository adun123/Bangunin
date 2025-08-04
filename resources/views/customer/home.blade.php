<x-customer-layout>

    <!-- Hero Section -->
    <section class="bg-[#1B263B] text-white py-12">
        <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between">
            <!-- Text -->
            <div class="md:w-1/2 space-y-4">
                <h1 class="text-4xl md:text-5xl font-bold">Bangun.in</h1>
                <p class="text-lg md:text-xl leading-relaxed">
                    Platform terpercaya<br>
                    penyalur penyedia jasa terpercaya<br>
                    untuk membangun rumah impian mu!
                </p>
            </div>

            <!-- Image -->
            <div class="md:w-1/2 mt-6 md:mt-0">
                <img src="{{ asset('images/home.png') }}" alt="Bangun.in Hero" class="w-[576px] h-[530px] object-cover rounded-xl mx-auto">
            </div>
        </div>
    </section>

    <!-- Progress Proyek Baru -->
   <section class="py-12 bg-[#F0F3F7] text-gray-800 rounded-t-3xl">
        
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6">Progress Proyek Terbaru</h2>

            @forelse ($proyeks as $proyek)
                @php
                    $progressPercent = $proyek->lastProgress->persentase_progress ?? 0;
                @endphp
                <a href="{{ route('customer.proyek.penyedia.show', $proyek->id) }}">
                    <div class="bg-[#F5F7FA] p-6 rounded-lg shadow hover:shadow-lg transition cursor-pointer mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="font-semibold">{{ $proyek->nama_proyek }}</span>
                            <span class="text-sm text-gray-600">{{ $progressPercent }}%</span>
                        </div>
                        <div class="w-full bg-gray-300 rounded-full h-4 overflow-hidden">
                            <div class="bg-blue-600 h-full rounded-full" style="width: {{ $progressPercent }}%;"></div>
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-gray-600">Belum ada proyek.</p>
            @endforelse
        </div>


        {{-- Jenis Layanan --}}
        <div class="max-w-6xl mt-11 mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Jenis Layanan Kamu</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <!-- Layanan 1 -->
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <h3 class="font-semibold text-lg mb-2 text-gray-800">Desain Eksterior</h3>
                    <p class="text-sm text-gray-600">Desain tampak luar bangunan yang estetik dan fungsional.</p>
                </div>

                <!-- Layanan 2 -->
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <h3 class="font-semibold text-lg mb-2 text-gray-800">Arsitektur</h3>
                    <p class="text-sm text-gray-600">Rancang bangun struktur dan tata letak rumah Anda.</p>
                </div>

                <!-- Layanan 3 -->
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <h3 class="font-semibold text-lg mb-2 text-gray-800">Desain Interior</h3>
                    <p class="text-sm text-gray-600">Penataan ruang dalam yang nyaman dan elegan.</p>
                </div>
            </div>
        </div>

        {{-- Portofolio Penyedia --}}
        {{-- Portofolio Penyedia --}}
        <div class="max-w-6xl mt-11 mx-auto px-4">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Peneyedia Jasa</h2>

        @if ($perusahaans->isEmpty())
                <div class="text-center text-gray-600 py-12 border border-dashed border-gray-300 rounded-lg">
                    <p class="mb-4">Belum ada perusahaan yang memiliki portofolio diterima.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($perusahaans as $perusahaan)
                        <a href="{{ route('customer.penyedia.profile.index', $perusahaan->user->id) }}" class="block">
                            <div class="bg-gray-100 rounded-xl shadow-md overflow-hidden">
                                <img src="{{ $perusahaan->photo_perusahaan 
                                            ? asset('storage/'.$perusahaan->photo_perusahaan) 
                                            : asset('images/default-company.jpg') }}"
                                    alt="{{ $perusahaan->nama_pt }}"
                                    class="w-full h-56 object-cover">
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-center">
                                        {{ $perusahaan->nama_pt }}
                                    </h3>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

        </div>

    </section>
   
     <div class="max-w-6xl my-11 mx-auto px-4 mt-8 flex justify-center">
        <a href="{{ route('customer.proyek.index') }}" class="inline-block bg-[#1B263B] text-white px-6 py-3 rounded-lg shadow hover:bg-blue-700 transition">
            Tambah Proyek Baru
        </a>

    </div>


</x-customer-layout>