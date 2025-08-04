<x-customer-layout>
    <div class="max-w-7xl mx-auto px-4 py-10">
        <h1 class="text-2xl font-bold mb-6">Daftar Proyek Anda</h1>

        @if ($proyek->isEmpty())
            <div class="text-center text-gray-500">Belum ada proyek yang tersedia.</div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($proyek as $item)
                    <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                        <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $item->judul_proyek }}</h2>

                        <p class="text-gray-700 text-sm mb-1">
                            <span class="font-medium">Nomor Kontrak:</span> {{ $item->nomor_kontrak }}
                        </p>

                        <p class="text-gray-700 text-sm mb-1">
                            <span class="font-medium">Nilai Kontrak:</span>
                            Rp {{ number_format($item->nilai_kontrak, 0, ',', '.') }}
                        </p>

                        <p class="text-gray-700 text-sm mb-4">
                            <span class="font-medium">Status:</span>
                            <span class="inline-block px-2 py-1 rounded 
                                {{ $item->status === 'selesai' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </p>

                        <a href="{{ route('customer.proyek.penyedia.show', $item->id) }}"
                           class="inline-block mt-auto text-sm text-white bg-blue-700 hover:bg-blue-800 px-4 py-2 rounded transition">
                            Lihat Detail
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-customer-layout>
