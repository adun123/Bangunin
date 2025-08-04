<x-customer-layout>
<div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-2 gap-16 md:gap-24">
    {{-- Section Kiri: Foto Produk --}}
    <div class="md:pr-8">
        {{-- Foto utama produk --}}
        <div class="w-full h-56 rounded-xl overflow-hidden">
            <img id="mainImage" src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}"
            class="w-full h-full object-cover transition duration-300">
        </div>

        {{-- Galeri foto kecil --}}
        <div class="flex gap-3 mt-2 overflow-x-auto">
            @foreach ($product->photos ?? [] as $image)
                <img
                    src="{{ asset('storage/' . $image) }}"
                    alt="Gallery Image"
                    class="w-20 h-20 object-cover rounded-md border cursor-pointer hover:scale-105 transition duration-200"
                    onclick="document.getElementById('mainImage').src = this.src;"
                >
            @endforeach
        </div>
    </div>

    {{-- Section Kanan: Detail Produk + Ulasan --}}
    <div class="md:pl-8">
        {{-- Detail Produk --}}
        <div class="space-y-3">
            <h1 class="text-3xl font-bold text-gray-800">{{ $product->name }}</h1>
            <p class="text-xl text-[#1B263B] font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="text-gray-600 text-sm leading-relaxed">{{ $product->description }}</p>
        </div>

        {{-- Form Tambah ke Keranjang --}}
       <form action="{{ route('customer.shop.cart.store', ['id' => $product->id]) }}" method="POST" class="space-y-3">

            @csrf
            <div>
                <label for="quantity" class="block mb-1 text-sm text-gray-700">Jumlah</label>
                <input type="number" name="quantity" id="quantity" value="1" min="1"
                    class="w-24 border rounded px-3 py-1.5 focus:outline-none focus:ring focus:border-blue-300">
            </div>
            <button type="submit"
                class="bg-[#1B263B] hover:bg-[#32476B] text-white px-6 py-2 rounded-md transition">
                + Tambah ke Keranjang
            </button>
        </form>

        {{-- Ulasan --}}
        <div class="mt-10 pt-6 border-t">
            <h2 class="text-lg font-semibold mb-3">Ulasan Pengguna</h2>
            <div class="space-y-4 max-h-60 overflow-y-auto pr-2">
                <div class="border-b pb-2">
                    <p class="font-semibold text-gray-800">Dian Pratama</p>
                    <p class="text-sm text-gray-600">"Produknya bagus dan pengiriman cepat. Recommended!"</p>
                </div>
                <div class="border-b pb-2">
                    <p class="font-semibold text-gray-800">Siti Aisyah</p>
                    <p class="text-sm text-gray-600">"Desainnya modern dan nyaman banget dipakai di ruang tamu."</p>
                </div>
                <div class="border-b pb-2">
                    <p class="font-semibold text-gray-800">Agus Santoso</p>
                    <p class="text-sm text-gray-600">"Sesuai ekspektasi. Harga terjangkau untuk kualitas sebagus ini."</p>
                </div>
            </div>
        </div>
    </div>
</div>

</x-customer-layout>
