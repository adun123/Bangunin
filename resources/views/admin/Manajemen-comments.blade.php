<x-admin-layout>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
        @foreach ($reviews as $review)
            <div class="relative bg-white shadow-md rounded-xl p-5">
                <!-- User Info -->
                <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $review->user->name ?? 'Unknown User' }}</h3>
                <div class="flex items-center mb-2">
                    <!-- Bintang Rating -->
                    <div class="flex text-yellow-400 mr-2">
                        @for ($i = 1; $i <= 5; $i++)
                            {{ $i <= $review->penilaian ? '★' : '☆' }}
                        @endfor
                    </div>
                    <span class="text-sm text-gray-500">{{ $review->penilaian }} / 5</span>
                </div>

                <!-- Komentar -->
                <p class="text-gray-700 text-sm mb-4">
                    {{ $review->ulasan }}
                </p>

                <!-- Tanggal -->
                <p class="text-xs text-gray-400 mb-4">
                    Dikirim: {{ $review->created_at->format('d M Y') }}
                </p>

                <!-- Tombol Aksi -->
                <form action="{{ route('admin.comments.destroy', $review->id) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus ulasan ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white text-sm px-4 py-1 rounded hover:bg-red-600">
                        Hapus
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</x-admin-layout>
