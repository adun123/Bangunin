<x-customer-layout>


    <!-- Hero Section -->
    <div class="relative w-full h-64 bg-cover bg-center" style="background-image: url('{{ asset('images/bangunan.png') }}');">
        <div class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center">
            <h1 class="text-3xl md:text-4xl font-bold text-white">Tambah Proyek Baru</h1>
        </div>
    </div>

    <!-- Form + Layanan Section -->
    <div class="max-w-6xl mx-auto grid mb-10 grid-cols-1 md:grid-cols-3 gap-8 mt-10 px-4 md:px-0">
        <!-- Form Section (Lebih luas) -->
       <div class="md:col-span-2 bg-white shadow rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-6 border-l-4 border-blue-800 pl-4">Form Proyek</h2>

            <form id="form-proyek">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700">Gaya/Style Bangunan</label>
                    <input type="text" name="style" class="w-full border rounded px-4 py-2 mt-1">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Bidang Jasa</label>
                    <input type="text" name="bidang_jasa" class="w-full border rounded px-4 py-2 mt-1">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Luas Tanah (m²)</label>
                    <input type="number" name="luas" class="w-full border rounded px-4 py-2 mt-1">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Jumlah Kamar</label>
                    <input type="number" name="jumlah_kamar" class="w-full border rounded px-4 py-2 mt-1">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Jumlah Lantai</label>
                    <input type="number" name="jumlah_lantai" class="w-full border rounded px-4 py-2 mt-1">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Budget (Rp)</label>
                    <input type="text" id="budgetInput" name="budget" class="w-full border rounded px-4 py-2 mt-1" placeholder="Masukkan budget">
                </div>

                <div class="text-right">
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded hover:bg-blue-800 transition">
                        Cari Provider
                    </button>
                </div>
            </form>
        </div>
        <!-- Modal Hasil Pencarian -->
        <div id="modal-provider" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
            <div class="bg-white p-6 rounded-xl w-[400px] relative">
                <button onclick="closeModal()" class="absolute top-2 right-3 text-xl text-gray-600">&times;</button>
                <h3 class="text-xl font-bold mb-2">Penyedia Jasa Ditemukan</h3>
                <div class="text-center">
                    <img id="provider-photo" src="" class="rounded-lg mx-auto mb-3 w-32 h-32 object-cover" alt="">
                    <p class="font-semibold text-lg" id="provider-nama"></p>
                    <p class="text-gray-600" id="provider-bidang"></p>
                </div>
                <div class="flex justify-center gap-3 mt-4">
                    <button onclick="closeModal()" class="bg-yellow-500 text-white px-4 py-2 rounded">Cari Lagi</button>
                    <a id="provider-link" href="#" class="bg-blue-600 text-white px-4 py-2 rounded">Lihat Penyedia</a>
                </div>
            </div>
        </div>

        <!-- Layanan Kami -->
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-2xl font-bold mb-4 border-l-4 border-blue-800 pl-4">Layanan Kami</h2>

            <!-- Dropdowns -->
            <div x-data="{ open1: false, open2: false, open3: false }" class="space-y-4">
                <!-- Desain Interior -->
                <div>
                    <button @click="open1 = !open1" class="flex justify-between w-full text-left text-blue-800 font-semibold">
                        > Desain Interior
                    </button>
                    <div x-show="open1" class="pl-4 mt-2 text-sm text-gray-600">
                        <ul class="list-disc">
                            <li>Ruang tamu modern</li>
                            <li>Dapur minimalis</li>
                            <li>Kamar tidur nyaman</li>
                        </ul>
                    </div>
                </div>

                <!-- Desain Eksterior -->
                <div>
                    <button @click="open2 = !open2" class="flex justify-between w-full text-left text-blue-800 font-semibold">
                        > Desain Eksterior
                    </button>
                    <div x-show="open2" class="pl-4 mt-2 text-sm text-gray-600">
                        <ul class="list-disc">
                            <li>Taman tropis</li>
                            <li>Fasad minimalis</li>
                            <li>Kolam renang</li>
                        </ul>
                    </div>
                </div>

                <!-- Arsitektur -->
                <div>
                    <button @click="open3 = !open3" class="flex justify-between w-full text-left text-blue-800 font-semibold">
                        > Arsitektur
                    </button>
                    <div x-show="open3" class="pl-4 mt-2 text-sm text-gray-600">
                        <ul class="list-disc">
                            <li>Perencanaan layout</li>
                            <li>Struktur bangunan</li>
                            <li>Konsultasi RAB</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>


<script>
function closeModal() {
    document.getElementById('modal-provider').classList.add('hidden');
}

document.getElementById('form-proyek').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("{{ route('customer.proyek.cari') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success && data.perusahaan) {
            document.getElementById('provider-nama').textContent = data.perusahaan.nama_pt;
            document.getElementById('provider-bidang').textContent = data.perusahaan.bidang_jasa;
            document.getElementById('provider-photo').src = data.perusahaan.photo_perusahaan 
                ? `/storage/${data.perusahaan.photo_perusahaan}`
                : `/images/default-company.jpg`;
            document.getElementById('provider-link').href = `/customer/penyedia/${data.perusahaan.user_id}`;
            
            document.getElementById('modal-provider').classList.remove('hidden');
        } else {
            alert('Tidak ada penyedia ditemukan. Coba lagi.');
        }
    });
});
</script>
<script>
    const budgetInput = document.getElementById('budgetInput');

    budgetInput.addEventListener('input', function (e) {
        // Ambil hanya angka
        let value = this.value.replace(/\D/g, '');

        // Format jadi ribuan pakai titik
        this.value = new Intl.NumberFormat('id-ID').format(value);
    });
</script>

</x-customer-layout>