<x-admin-layout title="Verifikasi Portofolio">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="flex flex-wrap gap-4">
        @foreach ($portofolios as $porto)
            <div class="w-[300px] bg-white p-4 rounded-xl shadow relative">
                <div id="status-badge-{{ $porto->id }}"
                     class="absolute top-3 right-3 px-3 py-1 text-sm rounded-full
                            {{ $porto->status === 'accepted' ? 'bg-green-100 text-green-800' :
                            ($porto->status === 'denied' ? 'bg-red-100 text-red-800' :
                            'bg-yellow-100 text-yellow-800') }} font-medium">
                    {{ ucfirst($porto->status) }}
                </div>

                <h2 class="text-lg font-semibold">{{ $porto->user->perusahaan->nama_pt ?? 'Nama Perusahaan' }}</h2>
                <p class="text-gray-500">{{ $porto->jenis_layanan }}</p>

                <button 
                    onclick="openModal(this)" 
                    class="text-blue-600 mt-2 hover:underline"
                    data-id="{{ $porto->id }}"
                    data-nama="{{ $porto->nama_portofolio }}"
                    data-mulai="{{ $porto->tanggal_mulai }}"
                    data-selesai="{{ $porto->tanggal_selesai }}"
                    data-foto1="{{ $porto->images[0]->image_path ?? '' }}"
                    data-foto2="{{ $porto->images[1]->image_path ?? '' }}"
                    data-foto3="{{ $porto->images[2]->image_path ?? '' }}"
                >
                    See portfolio
                </button>
            </div>
        @endforeach
    </div>

    {{-- MODAL --}}
    <div id="portfolio-modal" class="fixed inset-0 bg-black/50 flex items-center justify-center hidden z-50">
        <div class="bg-white p-6 rounded-xl w-[500px] relative">
            <button onclick="closeModal()" class="absolute top-2 right-3 text-xl text-gray-600">&times;</button>
            <h3 class="text-xl font-bold mb-2">Nama portofolio: <span id="modal-nama">-</span></h3>
            <p class="text-gray-600">Tanggal Mulai: <span id="modal-mulai">-</span></p>
            <p class="text-gray-600 mb-3">Tanggal Selesai: <span id="modal-selesai">-</span></p>
            <div class="grid grid-cols-3 gap-2 mb-4">
                <img id="modal-foto1" src="" class="rounded-md" alt="foto1">
                <img id="modal-foto2" src="" class="rounded-md" alt="foto2">
                <img id="modal-foto3" src="" class="rounded-md" alt="foto3">
            </div>
            <div class="flex justify-end gap-2">
                <button onclick="setStatus('denied')" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Deny</button>
                <button onclick="setStatus('accepted')" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Allow</button>
            </div>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        let currentCardId = null;

        function openModal(button) {
            currentCardId = button.dataset.id;
            document.getElementById('modal-nama').textContent = button.dataset.nama;
            document.getElementById('modal-mulai').textContent = button.dataset.mulai;
            document.getElementById('modal-selesai').textContent = button.dataset.selesai;

            document.getElementById('modal-foto1').src = button.dataset.foto1 ? `/storage/${button.dataset.foto1}` : 'https://via.placeholder.com/100';
            document.getElementById('modal-foto2').src = button.dataset.foto2 ? `/storage/${button.dataset.foto2}` : 'https://via.placeholder.com/100';
            document.getElementById('modal-foto3').src = button.dataset.foto3 ? `/storage/${button.dataset.foto3}` : 'https://via.placeholder.com/100';

            document.getElementById('portfolio-modal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('portfolio-modal').classList.add('hidden');
        }

        function setStatus(status) {
            let url = `{{ url('/admin/portofolio') }}/${currentCardId}/update-status`;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => {
                if (!response.ok) throw new Error("Gagal update status");
                return response.json();
            })
            .then(data => {
                let badge = document.getElementById(`status-badge-${currentCardId}`);
                if (status === 'accepted') {
                    badge.textContent = 'Accepted';
                    badge.className = 'absolute top-3 right-3 px-3 py-1 text-sm rounded-full bg-green-100 text-green-800 font-medium';
                } else {
                    badge.textContent = 'Denied';
                    badge.className = 'absolute top-3 right-3 px-3 py-1 text-sm rounded-full bg-red-100 text-red-800 font-medium';
                }
                closeModal();
            })
            .catch(err => alert(err.message));
        }
    </script>
</x-admin-layout>
