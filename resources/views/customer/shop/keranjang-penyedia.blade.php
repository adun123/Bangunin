<x-customer-layout>
    <div class="max-w-6xl mx-auto px-4 py-10">
        <h1 class="text-2xl font-bold mb-6 text-[#1B263B]">Keranjang Belanja</h1>

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow rounded-lg">
                <thead>
                    <tr class="text-left border-b bg-[#1B263B] text-white">
                        <th class="py-3 px-6">Produk</th>
                        <th class="py-3 px-6">Harga</th>
                        <th class="py-3 px-6">Jumlah</th>
                        <th class="py-3 px-6">Subtotal</th>
                        <th class="py-3 px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cart->items as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-4 px-6 flex items-center gap-4">
                            <img src="{{ asset('storage/' . $item->product->main_image) }}" class="w-16 h-16 rounded object-cover">
                            <span>{{ $item->product->name }}</span>
                        </td>
                        <td class="py-4 px-6">Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                        <td class="py-4 px-6">
                        <div class="flex items-center space-x-2">
                            {{-- Tombol Kurangi --}}
                            <form action="{{ route('customer.shop.cart.update', ['itemId' => $item->id]) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="decrease">
                                <button type="submit" class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">−</button>
                            </form>

                            {{-- Tampilkan Jumlah --}}
                            <input type="text" value="{{ $item->quantity }}" readonly class="w-10 text-center bg-gray-100 rounded">

                            {{-- Tombol Tambah --}}
                            <form action="{{ route('customer.shop.cart.update', ['itemId' => $item->id]) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="increase">
                                <button type="submit" class="px-2 py-1 bg-gray-200 rounded hover:bg-gray-300">+</button>
                            </form>
                        </div>
                    </td>

                        <td class="py-4 px-6">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                       <td class="py-4 px-6">
                            <form action="{{ route('customer.shop.cart.delete', ['itemId' => $item->id]) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini dari keranjang?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>


                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-4 px-6 text-center">Keranjang kosong</td>
                    </tr>
                    @endforelse

                    <tr class="font-semibold bg-gray-100">
                        <td colspan="3" class="py-4 px-6 text-right">Total</td>
                        <td class="py-4 px-6">
                            Rp {{ number_format($cart->items->sum(fn($i) => $i->product->price * $i->quantity), 0, ',', '.') }}
                        </td>
                        <td></td>
                    </tr>
                </tbody>

            </table>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('customer.shop.checkout') }}" class="bg-[#1B263B] hover:bg-[#32476B] text-white px-6 py-3 rounded-lg transition">
                Checkout Sekarang
            </a>
        </div>
    </div>
</x-customer-layout>
