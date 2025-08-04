<x-customer-layout>
    {{-- Header gambar full --}}
    <div class="w-full h-64 bg-cover bg-center" style="background-image: url('/images/bg-shop.png')">
        {{-- Bisa tambahkan teks di atas gambar kalau perlu --}}
    </div>

    <div class="max-w-7xl mx-auto px-4 py-10">
        {{-- Judul Kategori --}}
        <h2 id="categoryTitle" class="text-2xl font-bold text-gray-800 mb-6">
            Semua Produk
        </h2>

        {{-- Filter Kategori --}}
        {{-- Filter Kategori --}}
        <div class="flex flex-wrap gap-3 mb-10">
            @php
                $filters = ['Semua', 'Sectional Sofa', 'Sofa Bed', 'Bed', 'Keramik', 'Meja', 'Lemari', 'Dekorasi', 'Lampu'];
            @endphp
            @foreach ($filters as $filter)
                <button 
                    onclick="setCategory('{{ $filter }}')" 
                    class="px-4 py-2 w-36 text-center rounded-md bg-[#1B263B] text-white text-sm shadow hover:scale-95 active:scale-90 active:ring-2 active:ring-offset-2 active:ring-[#1B263B] transition-all duration-150 ease-in-out"
                >
                    {{ $filter }}
                </button>
            @endforeach
        </div>


        {{-- Grid Produk (Dummy Card 4 kolom) --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($products as $product)
                <div class="bg-white shadow-md rounded-lg overflow-hidden group hover:shadow-lg transition cursor-pointer">
                    <a href="{{ route('customer.shop.show', ['id' => $product->id]) }}" class="block">
                        <img src="{{ asset('storage/' . $product->main_image) }}" 
                            alt="{{ $product->name }}" 
                            class="w-full h-48 object-cover group-hover:scale-105 transition">
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">{{ $product->name }}</h3>
                            <p class="text-gray-600 mb-2">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                            <a href="{{ route('customer.shop.cart.store', ['id' => $product->id]) }}" method="POST"
                            class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-md inline-block text-center">
                                Tambah ke Keranjang
                            </a>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>


    {{-- Script untuk ubah judul --}}
    <script>
        function setCategory(name) {
            const title = document.getElementById('categoryTitle');
            title.innerText = name === 'Semua' ? 'Semua Produk' : 'Kategori: ' + name;
        }
    </script>
</x-customer-layout>
