<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bangun.in - Penyedia Jasa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <script src="//unpkg.com/alpinejs" defer></script>

</head>
<body class="flex flex-col min-h-screen bg-[#F5F7FA] ">

    <!-- Header -->
    <header class="bg-[#1B263B] shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-white">Bangun.in</div>
            <nav class="space-x-6 text-white text-sm font-medium">
                <a href="{{ route('penyedia.home') }}" class="hover:text-gray-300">Home</a>
                 <a href="{{ route('penyedia.chat.index') }}" class="hover:text-gray-300">Chat</a>
                <a href="{{ route('penyedia.portofolio.index') }}" class="hover:text-gray-300">Portofolio</a>
                <a href="{{ route('penyedia.proyek.index') }}" class="hover:text-gray-300">Proyek</a>
               
            </nav>
        </div>
    </header>

    <!-- Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
   <footer class="bg-[#1B263B] py-8 text-white">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <h2 class="text-2xl font-bold mb-2">Bangun.in</h2>
            <p class="text-sm leading-relaxed">Platform terpercaya penyalur penyedia jasa terpercaya<br>untuk membangun rumah impian mu!</p>
        </div>
        <div class="flex md:justify-end space-x-6 items-start mt-4 md:mt-0">
            <a href="{{ route('penyedia.profile.index') }}" class="text-sm hover:text-gray-300">Home</a>
            <a href="#" class="text-sm hover:text-gray-300">Contact</a>
            <a href="#" class="text-sm hover:text-gray-300">About</a>
            <a href="{{ route('penyedia.profile.index') }}" class="text-sm hover:text-gray-300">Profile</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button 
                    type="submit" 
                    class="text-sm bg-red-600 hover:bg-red-700 text-white px-4 py-1.5 rounded-md transition"
                >
                    Log Out
                </button>
            </form>
        </div>
    </div>
</footer>


</body>
</html>
