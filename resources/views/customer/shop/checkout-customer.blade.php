<x-customer-layout>
    <div class="max-w-4xl mx-auto px-4 py-10">
        <h1 class="text-2xl font-bold mb-6 text-[#1B263B]">Checkout</h1>
        <form action="{{ route('customer.shop.checkout.store') }}" method="POST">
            @csrf
        {{-- Data Pengguna --}}
            <div class="mb-6">
                <label class="block font-semibold mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ auth()->user()->name }}" readonly class="w-full border rounded px-4 py-2 bg-gray-100">
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-1">Alamat Lengkap</label>
                <textarea name="shipping_address" rows="3" required class="w-full border rounded px-4 py-2">{{ auth()->user()->alamat }}</textarea>
            </div>


            {{-- Ringkasan Produk --}}
            <div class="mb-6">
                <h2 class="font-semibold mb-3">Barang Dipesan</h2>
                <div class="border rounded-lg p-4 bg-gray-50 space-y-4">
                    @foreach ($cart->items as $item)
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium">{{ $item->product->name }}</p>
                                <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-semibold">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>


            {{-- Metode Pengiriman --}}
            <div class="mb-6">
                <label class="block font-semibold mb-2">Metode Pengiriman</label>
                <select name="shipping_method" class="w-full border rounded px-4 py-2" required>

                      <option value="Reguler">JNE - Rp 50.000</option>
                        <option value="Fast">J&T - Rp 45.000</option>
                        <option value="Normal">SiCepat - Rp 40.000</option>
                </select>
            </div>

            {{-- Metode Pembayaran --}}
            <div class="mb-6">
                <label class="block font-semibold mb-2">Metode Pembayaran</label>
                <select name="payment_method" class="w-full border rounded px-4 py-2" required>
                    <option value="Bank">Transfer Bank</option>
                    <option value="eWallet">E Wallet</option>
                    <option value="COD">COD (Bayar di Tempat)</option>
                </select>
            </div>

            {{-- Total --}}
            <div class="flex justify-between items-center font-semibold text-lg mb-8">
                <p>Total Bayar</p>
                <p>Rp {{ number_format($cart->items->sum(fn($i) => $i->product->price * $i->quantity), 0, ',', '.') }}</p>

            </div>

             {{-- Tombol Bayar --}}
            <div class="text-right">
                <button type="submit" class="bg-[#1B263B] hover:bg-[#32476B] text-white px-6 py-3 rounded-lg transition">
                    Bayar Sekarang
                </button>
            </div>
        </form>
    </div>

    {{-- Modal Pop-up --}}
    <div id="popup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md text-center">
            <h2 class="text-xl font-bold text-[#1B263B] mb-4">Pesanan Berhasil</h2>
            <p class="mb-2">Barang akan segera dikirim ke alamat Anda.</p>
            <p class="mb-4">Kode Pembayaran: <span class="font-semibold">INV20250729XYZ</span></p>
            <a href="{{ route('customer.shop.index') }}" class="bg-green-600 hover:bg-green-700 text-black px-5 py-2 rounded inline-block">
                Selesai
            </a>
        </div>
    </div>
</x-customer-layout>
