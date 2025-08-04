<x-penyedia-layout>
    <div class="max-w-6xl mx-auto py-12 px-4">
        {{-- Section: Portofolio Jasa --}}
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold flex items-center">
                    <span class="w-1 h-6 bg-blue-600 mr-3"></span>
                    Portofolio Jasa
                </h2>
                <a href="{{ route('penyedia.portofolio.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                    + Tambah Portofolio
                </a>
            </div>

            @if ($portofolios->isEmpty())
                <div class="text-center text-gray-600 py-12 border border-dashed border-gray-300 rounded-lg">
                    <p class="mb-4">Belum ada portofolio yang ditambahkan.</p>
                    <a href="{{ route('penyedia.portofolio.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg">
                        Tambah Portofolio
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach ($portofolios as $porto)
                        <div class="bg-white rounded-lg shadow overflow-hidden">
                            @if ($porto->images->isNotEmpty())
                                <img src="{{ asset('storage/' . $porto->foto_utama) }}" alt="{{ $porto->nama_portofolio }}" class="w-full h-48 object-cover">
                            @else
                                <img src="{{ asset('images/default-porto.jpg') }}" alt="Default" class="w-full h-48 object-cover">
                            @endif
                            <div class="p-4">
                                <h4 class="text-lg font-semibold text-gray-800">{{ $porto->nama_portofolio }}</h4>
                                <p class="text-sm text-gray-500">{{ $porto->jenis_layanan }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-penyedia-layout>
