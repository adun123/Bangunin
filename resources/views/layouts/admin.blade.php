<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Admin Panel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r shadow">
            <div class="p-6 text-lg font-bold">Admin Panel</div>
            <nav class="space-y-2 px-6">
                <a href="{{ route('admin.dashboard') }}" class="block py-2 px-3 rounded hover:bg-gray-100 {{ request()->routeIs('dashboard') ? 'bg-gray-200 font-semibold' : '' }}">Dashboard</a>
                <a href="#" class="block py-2 px-3 rounded hover:bg-gray-100">Manajemen Pengguna</a>
                <a href="#" class="block py-2 px-3 rounded hover:bg-gray-100">Verifikasi Penyedia Jasa</a>
                <a href="#" class="block py-2 px-3 rounded hover:bg-gray-100">Moderasi Konten</a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white border-b px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl justify-center font-semibold">Selamat Datang, {{ Auth::user()->name }}</h1>
                <div class="flex items-center gap-4">
                    <a href="#" title="Pengaturan">
                        <svg class="w-6 h-6 text-gray-600 hover:text-gray-800" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8c-2.2 0-4 1.8-4 4s1.8 4 4 4 4-1.8 4-4-1.8-4-4-4z" />
                            <path d="M12 2v2m0 16v2m8-10h2M2 12H4m14.8 5.2l1.4 1.4M4.8 4.8l1.4 1.4m0 12.4l-1.4 1.4m14.4-14.4l-1.4 1.4" />
                        </svg>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button title="Logout">
                            <svg class="w-6 h-6 text-red-600 hover:text-red-800" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 12H3m0 0l4-4m-4 4l4 4m6-8v16" />
                            </svg>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6" style="background-color: #1B263B;">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
