@props(['title' => 'Admin Panel'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex">

    {{-- Sidebar --}}
    <aside class="w-64 min-h-screen bg-white shadow-md">
        <div class="p-4 text-xl font-bold border-b">Admin Panel</div>
        <nav class="p-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Dashboard</a>
            <a href="{{ route('admin.users') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Manajemen Pengguna</a>
            <a href="{{ route('admin.verifikasi') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Verifikasi Penyedia Jasa</a>
            <a href="{{ route('admin.moderasi') }}" class="block px-3 py-2 rounded hover:bg-gray-200">Moderasi Konten</a>
        </nav>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col">
        
        {{-- Header --}}
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
            <div class="text-lg font-semibold">Admin: {{ Auth::user()->name }}</div>
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.settings') }}" title="Settings" class="text-gray-600 hover:text-gray-800">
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
        <main class="p-6">
            {{ $slot }}
        </main>
    </div>
</body>
</html>
