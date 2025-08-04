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
                <a href=" {{ route('customer.home') }} " class="hover:text-gray-300">Home</a>
                 <a href="{{ route('customer.chat.index') }}" class="hover:text-gray-300">Chat</a>
                 
                <a href="{{ route('customer.portofolio.index') }}" class="hover:text-gray-300">Portofolio</a>

                <a href="{{ route('customer.ajukan.proyek.index') }}" class="hover:text-gray-300">Proyek</a>
                
                <a href="{{ route('customer.shop.index') }}" class="hover:text-gray-300">Shop</a>
                
                <a href="{{ route('customer.shop.cart') }}" class="inline-flex items-center hover:text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m13-9l2 9m-5-9V6a2 2 0 10-4 0v7" />
                    </svg>
                    Keranjang
                </a>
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
                <a href="#" class="text-sm hover:text-gray-300">Home</a>
                <a href="#" class="text-sm hover:text-gray-300">Contact</a>
                <a href="#" class="text-sm hover:text-gray-300">About</a>
                 <a href="{{ route('customer.profile.index') }}" class="hover:text-gray-300">Profile</a>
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
