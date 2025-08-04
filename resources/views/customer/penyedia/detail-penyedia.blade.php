<x-customer-layout>
    <div class="max-w-6xl mx-auto py-12 px-4">

        {{-- Section: Profil Penyedia Jasa --}}
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-6 flex items-center">
                <span class="w-1 h-6 bg-blue-600 mr-3"></span>
                Profil Penyedia Jasa
            </h2>

            <div class="flex flex-col md:flex-row items-center bg-white shadow rounded-lg p-6">
                 <div class="md:w-1/2 mb-6 md:mb-0">
                    <img src="{{ $penyedia->perusahaan->photo_perusahaan 
                                ? asset('storage/'.$penyedia->perusahaan->photo_perusahaan) 
                                : asset('images/perusahaan.jpg') }}" 
                        alt="{{ $penyedia->perusahaan->nama_pt }}" 
                        class="rounded-lg object-cover w-[437px] h-[284px] mx-autor">
                </div>
                <div class="md:w-1/2 md:pl-8 text-gray-800">
                    <h3 class="text-3xl font-semibold mb-4">{{ $penyedia->perusahaan->nama_pt }}</h3>
                    <p><strong>Rating:</strong> ⭐⭐⭐⭐☆</p>
                    <p><strong>Bidang:</strong> {{ $penyedia->perusahaan->bidang_jasa }}</p>
                    <p><strong>Lokasi:</strong> {{ $penyedia->perusahaan->lokasi }}</p>
                    <p><strong>Tahun Berdiri:</strong> {{ $penyedia->perusahaan->tahun_berdiri }}</p>
                    <p class="mt-4"><strong>Deskripsi:</strong><br>{{ $penyedia->perusahaan->deskripsi }}</p>
                    <div class="flex justify-between space-x-4 mt-6">
                        <a href="{{ route('customer.chat.index', $penyedia->id) }}" 
                            class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                            Hubungi
                        </a>

                        <a href=" {{ route('customer.ajukan.proyek.create', $penyedia->id) }} " class="bg-orange-500 hover:bg-orange-600 text-white py-2 px-4 rounded-lg">Ajukan Proyek</a>
                    </div>
                </div>
                
            </div>
            
        </div>

        {{-- Section: Portofolio Jasa --}}
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-6 flex items-center">
                <span class="w-1 h-6 bg-blue-600 mr-3"></span>
                Portofolio Penyedia Jasa
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @forelse ($portofolios as $porto)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <img src="{{ $porto->foto_utama ? asset('storage/'.$porto->foto_utama) : asset('images/default-porto.jpg') }}" 
                            alt="{{ $porto->nama_portofolio }}" 
                            class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h4 class="text-lg font-semibold text-gray-800">{{ $porto->nama_portofolio }}</h4>
                            <p class="text-sm text-gray-500">{{ $porto->jenis_layanan }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">Belum ada portofolio diterima.</p>
                @endforelse
            </div>

        </div>

        {{-- Section: ulasan--}}
       {{-- Section: ulasan--}}
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-6 flex items-center">
                <span class="w-1 h-6 bg-blue-600 mr-3"></span>
                Ulasan
            </h2>

            @forelse ($penyedia->perusahaan->reviews as $review)
                <div class="bg-white shadow rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <p class="font-semibold text-gray-800">{{ $review->customer->name }}</p>
                            <span class="text-xs text-gray-500">{{ $review->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-5 h-5 {{ $i <= $review->penilaian ? 'text-yellow-400' : 'text-gray-300' }}" 
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.174 3.62a1 1 0 00.95.69h3.813c.969 0 1.371 1.24.588 1.81l-3.087 2.244a1 1 0 00-.364 1.118l1.174 3.62c.3.921-.755 1.688-1.54 1.118l-3.087-2.244a1 1 0 00-1.175 0l-3.087 2.244c-.784.57-1.838-.197-1.539-1.118l1.174-3.62a1 1 0 00-.364-1.118L2.474 9.047c-.783-.57-.38-1.81.588-1.81h3.813a1 1 0 00.95-.69l1.174-3.62z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <p class="text-gray-700 italic">"{{ $review->ulasan }}"</p>
                </div>
            @empty
                <p class="text-gray-500">Belum ada ulasan untuk penyedia ini.</p>
            @endforelse
        </div>


    </div>    
</x-customer-layout>