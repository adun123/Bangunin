<x-penyedia-layout>
 
<div class="max-w-4xl mx-auto my-10 bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Tambah Portofolio</h2>

    @if(session('error'))
        <div class="text-red-600 mb-4">{{ session('error') }}</div>
    @endif

    <form action="{{ route('penyedia.portofolio.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="nama_portofolio" class="block text-sm font-semibold mb-1">Nama Portofolio</label>
            <input type="text" name="nama_portofolio" id="nama_portofolio" class="w-full border p-2 rounded" required>
        </div>

        <div class="mb-4">
            <label for="jenis_layanan" class="block text-sm font-semibold mb-1">Jenis Layanan</label>
            <select name="jenis_layanan" id="jenis_layanan" class="w-full border p-2 rounded" required>
                <option value="">Pilih...</option>
                <option value="Desain Interior">Desain Interior</option>
                <option value="Arsitek">Arsitek</option>
                <option value="Desain Eksterior">Desain Eksterior</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="images[]" class="block text-sm font-semibold mb-1">Upload Foto (bisa lebih dari 1)</label>
            <input type="file" name="images[]" multiple class="w-full border p-2 rounded" accept="image/*" required>
        </div>
        <div class="mb-4">
                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
            </div>

            <div class="mb-4">
                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
            </div>

            <div class="mb-4">
                <label for="foto_utama" class="block text-sm font-medium text-gray-700">Foto Utama</label>
                <input type="file" name="foto_utama" id="foto_utama" class="mt-1 block w-full border border-gray-300 rounded-md p-2">
            </div>    


        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Simpan Portofolio
            </button>
        </div>
        
    </form>
</div>
</x-penyedia-layout>