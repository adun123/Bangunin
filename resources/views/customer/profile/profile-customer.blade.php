<x-customer-layout>
    {{-- Background Foto --}}
    <div class="w-full h-64 bg-cover bg-center mb-10" style="background-image: url('/images/bg-shop.png')">
        {{-- Bisa tambahkan teks di atas gambar kalau perlu --}}
    </div>

    {{-- Container Menu --}}
    <div class="px-4 sm:px-6">
        <div class="max-w-[691px] mx-auto mt-20 my-10 bg-white shadow-md rounded-xl overflow-hidden px-6">
            <ul class="divide-y divide-[#1B263B]">
                {{-- Menu Edit Profile --}}
                <li>
                    <a href="{{ route('customer.profile.edit') }}" class="flex items-center py-4 hover:bg-gray-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1B263B] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l6 6M3 21h6l9-9a2.121 2.121 0 00-3-3L6 18H3v3z" />
                        </svg>
                        <span class="text-gray-800 font-medium">Edit Profile</span>
                    </a>
                </li>

                {{-- Menu About --}}
                <li>
                    <a href="#" class="flex items-center py-4 hover:bg-gray-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1B263B] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 18.5a6.5 6.5 0 100-13 6.5 6.5 0 000 13z" />
                        </svg>
                        <span class="text-gray-800 font-medium">About</span>
                    </a>
                </li>

                {{-- Menu Language --}}
                <li>
                    <a href="#" class="flex items-center py-4 hover:bg-gray-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1B263B] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m-2 4h4m0 0l1.5 1.5M11 10l1.5-1.5M21 12h-6m3-3v6" />
                        </svg>
                        <span class="text-gray-800 font-medium">Language</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    

    <div class="px-4 sm:px-6">
               {{-- Container Menu --}}
        <div class="max-w-[691px] mx-auto mt-20 my-10 bg-white shadow-md rounded-xl overflow-hidden px-6">
            <ul class="divide-y divide-[#1B263B]">
                {{-- Menu Edit Profile --}}
                <li>
                    <a href="#" class="flex items-center py-4 hover:bg-gray-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1B263B] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l6 6M3 21h6l9-9a2.121 2.121 0 00-3-3L6 18H3v3z" />
                        </svg>
                        <span class="text-gray-800 font-medium">Change Password</span>
                    </a>
                </li>

                {{-- Menu About --}}
                <li>
                    <a href="#" class="flex items-center py-4 hover:bg-gray-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1B263B] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2v6a2 2 0 01-2 2H9a2 2 0 01-2-2V9a2 2 0 012-2h6zm-2 4h.01M12 16v.01" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8V7a5 5 0 00-10 0v1" />
                        </svg>
                        <span class="text-gray-800 font-medium">Help & Support</span>
                    </a>
                </li>

                {{-- Menu Contact Us --}}
                <li>
                    <a href="#" class="flex items-center py-4 hover:bg-gray-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1B263B] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H5a2 2 0 01-2-2V5zm0 0v14a2 2 0 002 2h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2zm7 7h2m-1 0v2m0-2v-2" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7h.01M9 7h.01" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h.01M9 17h.01" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 15h.01M7 15h.01" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9h.01M7 9h.01" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 12a5 5 0 100-10 5 5 0 000 10z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M22 16.92V19a2 2 0 01-2 2A16 16 0 013 5a2 2 0 012-2h2.09a2 2 0 012 1.72c.13.81.37 1.6.72 2.34a2 2 0 01-.45 2.11l-.27.27a12.07 12.07 0 005.66 5.66l.27-.27a2 2 0 012.11-.45c.74.35 1.53.59 2.34.72A2 2 0 0122 16.92z" />
                        </svg>
                        <span class="text-gray-800 font-medium">Contact Us</span>
                    </a>
                </li>

                {{-- Menu FAQ --}}
                <li>
                    <a href="#" class="flex items-center py-4 hover:bg-gray-50 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1B263B] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8s-9-3.582-9-8 4.03-8 9-8 9 3.582 9 8zm-9 4h.01" />
                        </svg>
                        <span class="text-gray-800 font-medium">FAQ</span>
                    </a>
                </li>

                {{-- Menu FAQ --}}
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full py-4 hover:bg-gray-50 transition px-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#1B263B] mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
                            </svg>
                            <span class="text-gray-800 font-medium">Logout</span>
                        </button>
                    </form>
                </li>

            </ul>
        </div>
    </div>
  
</x-customer-layout>
