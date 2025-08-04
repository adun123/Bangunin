<x-admin-layout>
   <div class="p-6">
        <h1 class="text-2xl font-bold mb-6 text-white">Manajemen Pengguna</h1>

        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">#</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Email</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Role</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Telepon</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($users as $index => $user)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $users->firstItem() + $index }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->email }}</td>
                            <td class="px-6 py-4 whitespace-nowrap capitalize">{{ $user->role }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $user->phone ?? '-' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-block px-2 py-1 text-xs font-medium rounded 
                                    {{ $user->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                               <button onclick="openEditModal({{ $user }})" class="bg-blue-500 text-white px-3 py-1 rounded">Edit</button>
                            <button onclick="openDeleteModal({{ $user->id }})" class="bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->links('pagination::tailwind') }}
        </div>
    </div>
    
    <!-- Edit Modal -->
        <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center z-50">
            <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg">
                <h2 class="text-xl font-bold mb-4">Edit Pengguna</h2>
                <form method="POST" action="{{ route('admin.users.update') }}">
                    @csrf
                    <input type="hidden" name="id" id="edit-id">
                    <div class="mb-2">
                        <label class="block">Nama</label>
                        <input type="text" name="name" id="edit-name" class="w-full border p-2 rounded">
                    </div>
                    <div class="mb-2">
                        <label class="block">Email</label>
                        <input type="email" name="email" id="edit-email" class="w-full border p-2 rounded">
                    </div>
                    <div class="mb-2">
                        <label class="block">Role</label>
                        <input type="text" name="role" id="edit-role" class="w-full border p-2 rounded">
                    </div>
                    <div class="mb-2">
                        <label class="block">No HP</label>
                        <input type="text" name="phone" id="edit-phone" class="w-full border p-2 rounded">
                    </div>
                    <div class="mb-2">
                        <label class="block">Status</label>
                        <select name="status" id="edit-status" class="w-full border p-2 rounded">
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', 'active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="closeEditModal()" class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Modal -->
        <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-40 flex justify-center items-center z-50">
            <div class="bg-white p-6 rounded shadow-lg">
                <h2 class="text-lg mb-4">Apakah Anda yakin ingin menghapus pengguna ini?</h2>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeDeleteModal()" class="bg-gray-300 px-4 py-2 rounded">Batal</button>
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Hapus</button>
                    </div>
                </form>
            </div>
        </div>

    <script>
        function toggleDropdown(id) {
            document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
                if (el.id !== id) el.classList.add('hidden');
            });
            document.getElementById(id).classList.toggle('hidden');
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('[id^="dropdown-"]') && !e.target.closest('button[onclick^="toggleDropdown"]')) {
                document.querySelectorAll('[id^="dropdown-"]').forEach(el => el.classList.add('hidden'));
            }
        });
    </script>

    <!-- Script -->
    <script>
        function openEditModal(user) {
            document.getElementById('edit-id').value = user.id;
            document.getElementById('edit-name').value = user.name;
            document.getElementById('edit-email').value = user.email;
            document.getElementById('edit-role').value = user.role;
            document.getElementById('edit-phone').value = user.phone;
            document.getElementById('edit-status').value = user.status;

            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        function openDeleteModal(userId) {
            const form = document.getElementById('deleteForm');
            form.action = `/admin/users/delete/${userId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
    </script>
</x-admin-layout>
