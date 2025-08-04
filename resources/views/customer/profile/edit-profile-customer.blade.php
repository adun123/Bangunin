<x-customer-layout>
    <div class="max-w-4xl mx-auto p-6">
        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        

        <form action="{{ route('customer.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md w-full">
            @csrf
            <div class="flex items-start gap-6 mb-8">
                    {{-- Foto Profil --}}
                <div class="flex-shrink-0">
                        <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : 'https://via.placeholder.com/120' }}"
                            alt="Profile Photo" class="w-32 h-32 rounded-full object-cover border">
                    </div>
                    {{-- Input Upload Foto --}}
                    <div class="mb-6">
                        <label for="profile_photo" class="block font-medium mb-1">Change Profile Photo</label>
                        <input type="file" name="profile_photo" id="profile_photo"
                            accept="image/*"
                            class="w-full border rounded px-3 py-2">
                    </div>


                    {{-- Nama dan Email --}}
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">{{ Auth::user()->name }}</h2>
                        <p class="text-gray-600">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            <div class="grid grid-cols-1 gap-4">
                {{-- Fullname --}}
                <div>
                    <label for="fullname" class="block font-medium mb-1">Full Name</label>
                    <input type="text" name="name" id="fullname"
                           class="w-full px-4 py-2 border rounded-md"
                           value="{{ old('name', Auth::user()->name) }}">
                </div>

       
                           {{-- Nickname --}}
                <div>
                    <label for="nickname" class="block font-medium mb-1">Nickname</label>
                    <input type="text" name="nickname" id="nickname"
                           class="w-full px-4 py-2 border rounded-md"
                           value="{{ old('nickname', Auth::user()->nickname) }}">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block font-medium mb-1">Email</label>
                    <input type="email" name="email" id="email"
                           class="w-full px-4 py-2 border rounded-md"
                           value="{{ old('email', Auth::user()->email) }}">
                </div>

                {{-- Phone --}}
                <div>
                    <label for="phone" class="block font-medium mb-1">Phone Number</label>
                    <input type="text" name="phone" id="phone"
                           class="w-full px-4 py-2 border rounded-md"
                           value="{{ old('phone', Auth::user()->phone) }}">
                </div>

                {{-- Country + Gender --}}
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label for="country" class="block font-medium mb-1">Country</label>
                        <input type="text" name="country" id="country"
                               class="w-full px-4 py-2 border rounded-md"
                               value="{{ old('country', Auth::user()->country) }}">
                    </div>
                    <div class="flex-1">
                        <label for="gender" class="block font-medium mb-1">Gender</label>
                        <select name="gender" id="gender" class="w-full px-4 py-2 border rounded-md">
                            <option value="">-- Pilih Gender --</option>
                            <option value="male" {{ Auth::user()->gender == 'male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="female" {{ Auth::user()->gender == 'female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                {{-- Address --}}
                <div>
                    <label for="alamat" class="block font-medium mb-1">Address</label>
                    <textarea name="alamat" id="alamat" rows="3"
                              class="w-full px-4 py-2 border rounded-md">{{ old('alamat', Auth::user()->alamat) }}</textarea>
                </div>

                {{-- Tombol Simpan --}}
                <div class="text-center mt-6">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-customer-layout>
