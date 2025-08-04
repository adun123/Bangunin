<x-customer-layout>
    <div class="max-w-5xl mx-auto py-10">
        <h2 class="text-2xl font-bold mb-6 border-l-4 border-orange-500 pl-4">Ajukan Proyek</h2>

        <form action="{{ route('customer.ajukan.proyek.store') }}" method="POST" class="bg-white shadow rounded-lg p-6">
    @csrf

    <input type="hidden" name="penyedia_id" value="{{ $penyedia_id }}">

    <!-- Judul Proyek -->
    <div class="mb-4">
        <label class="block text-gray-700 font-semibold">Judul Proyek</label>
        <input type="text" name="judul_proyek" class="w-full border rounded px-4 py-2 mt-1" required>
    </div>

    <!-- Bidang Jasa -->
    <div class="mb-4">
        <label class="block text-gray-700 font-semibold">Bidang Jasa</label>
        <select name="bidang_jasa" id="bidang_jasa" class="w-full border rounded px-4 py-2 mt-1" required>
            <option value="">-- Pilih Bidang Jasa --</option>
            <option value="Desain Interior">Desain Interior</option>
            <option value="Arsitektur">Arsitektur</option>
            <option value="Renovasi">Renovasi</option>
        </select>
    </div>

    <!-- Lokasi -->
    <div class="mb-4">
        <label class="block text-gray-700 font-semibold">Lokasi Proyek</label>
        <input type="text" name="lokasi" class="w-full border rounded px-4 py-2 mt-1" required>
    </div>

    <!-- Estimasi Durasi -->
    <div class="mb-4">
        <label class="block text-gray-700 font-semibold">Estimasi Durasi (bulan)</label>
        <input type="number" name="durasi" class="w-full border rounded px-4 py-2 mt-1" required>
    </div>

    <!-- Rincian Material -->
    <div class="mb-4">
        <label class="block text-gray-700 font-semibold">Rincian Material / Jasa</label>
        <textarea name="rincian_material" class="w-full border rounded px-4 py-2 mt-1" rows="4"></textarea>
    </div>

    <!-- Estimasi Total Harga -->
    <div class="mb-4">
        <label class="block text-gray-700 font-semibold">Estimasi Total Kontrak (Rp)</label>
        <input type="number" name="nilai_kontrak" class="w-full border rounded px-4 py-2 mt-1" required>
    </div>

    <div class="text-right">
        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-lg">
            Ajukan Proyek
        </button>
    </div>
</form>

    </div>
</x-customer-layout>
