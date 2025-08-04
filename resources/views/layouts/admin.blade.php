@props(['title' => 'Admin Panel'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">

</head>
<body class="bg-gray-400 flex">

    {{-- Sidebar --}}
    <aside class="w-64 min-h-screen bg-grey shadow-md flex flex-col justify-between">
        <!-- Logo di Atas -->
        <div class="p-4 border-b flex justify-start">
            <img src="{{ asset('images/logo-bangunin.png') }}" alt="Logo" class="h-12 object-contain">
        </div>

        <!-- Menu Tengah -->
        <nav class="flex-1 flex flex-col items-start justify-start space-y-4 px-4 pt-8">
            <a href="{{ route('admin.dashboard') }}" class="group w-full flex items-center gap-2 px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.dashboard') ? 'bg-lime-400 font-semibold' : '' }}">
                🏠 <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.manajemen-pengguna') }}" class="group w-full flex items-center gap-2 px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.manajemen-pengguna') ? 'bg-lime-400 font-semibold' : '' }}">
                👤 <span>Manajemen Pengguna</span>
            </a>

            <a href="{{ route('admin.verifikasi-portofolio') }}" class="group w-full flex items-center gap-2 px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.verifikasi-portofolio') ? 'bg-lime-400 font-semibold' : '' }}">
                ✅ <span>Verifikasi Jasa</span>
            </a>

            <a href="{{ route('admin.comments.index') }}" class="group w-full flex items-center gap-2 px-4 py-2 rounded-md text-gray-700 hover:bg-gray-100 {{ request()->routeIs('admin.comments.index') ? 'bg-lime-400 font-semibold' : '' }}">
                💬 <span>Moderasi Konten</span>
            </a>
        </nav>

        <!-- Kosongkan bawah jika tidak ada footer -->
        <div class="p-4"></div>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col">
        
        {{-- Header --}}
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
            <div class="text-lg font-semibold">Admin: {{ Auth::user()->name }}</div>
            <div class="flex items-center gap-4">
                <a href="#" title="Settings" class="text-gray-600 hover:text-gray-800">
                    ⚙️
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Logout" class="text-red-600 hover:text-red-800">
                        🚪
                    </button>
                </form>
            </div>
        </header>

        {{-- Slot for page content --}}
      <main class="flex-1 p-6" style="background-color: #1B263B;">
                {{ $slot }}
            </main>
    </div>
</body>

</html>
