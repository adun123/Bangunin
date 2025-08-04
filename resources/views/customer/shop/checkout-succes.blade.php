<x-customer-layout>
    <div class="max-w-md mx-auto px-4 py-10 text-center">
        <h1 class="text-xl font-bold text-[#1B263B] mb-4">Pesanan Berhasil</h1>
        <p class="mb-2">Barang akan segera dikirim ke alamat Anda.</p>
        <p class="mb-4">Total: <span class="font-semibold">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span></p>
        <a href="{{ route('customer.shop.index') }}" class="bg-green-600 hover:bg-green-700 text-black px-5 py-2 rounded inline-block">
            Kembali ke Toko
        </a>
    </div>
</x-customer-layout>
