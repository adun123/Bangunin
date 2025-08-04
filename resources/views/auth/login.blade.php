<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bangun.In</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cover bg-center flex items-center justify-center" style="background-image: url('/images/login.png')">

    <div class="w-full max-w-6xl bg-white/90 backdrop-blur-md  rounded-lg flex flex-col md:flex-row overflow-hidden">

        <!-- Section Kiri -->
        <div class="md:w-1/2 p-10 ">
            <div class="flex flex-col h-full justify-center items-start">
                <img src="/images/logo-bangunin.png" alt="Logo Bangun.in" class="w-32 mb-6">

                <p class="text-xl font-semibold text-gray-800 leading-relaxed mb-4">
                    Mau buat rumah impian dengan pekerja <br>
                    yang berkualitas?
                </p>

                <p class="text-gray-700 mb-2">
                    Yuk bergabung dengan <span class="font-semibold">Bangun.In!</span>
                </p>

                <p class="text-sm text-gray-600">
                    Belum mempunyai akun? 
                    <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a>
                </p>
            </div>
        </div>

        <!-- Section Kanan -->
        <div class="md:w-1/2 flex items-center justify-center" style="background-color: #D9E0E8;">
            <div class="w-full max-w-md p-10">
            <h2 class="text-xl font-semibold mt-10 text-gray-800 text-center mb-6">
                Pilih salah satu opsi <br>
                untuk masuk ke akun anda
            </h2>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input id="email" name="email" type="email" required autofocus
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Password -->
                <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Tombol Login -->
                <div>
                <button type="submit" class="w-full mt-10 bg-black text-white font-semibold py-2 rounded-md hover:bg-gray-800">
                    Login
                </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="flex items-center mt-5 my-6">
                <div class="flex-grow h-px bg-gray-300"></div>
                <span class="mx-4 text-sm text-gray-500 mt-5">atau</span>
                <div class="flex-grow h-px bg-gray-300"></div>
            </div>

            <!-- Tombol Login Alternatif -->
           <!-- Tombol Login Alternatif -->
                <div class="space-y-3">
                    <a href="#" class="w-full mt-7 block bg-black text-white text-center py-2 rounded-md hover:bg-gray-800">
                        Login dengan Google
                    </a>
                    <a href="#" class="w-full px-10 block bg-black text-white text-center py-2 rounded-md hover:bg-gray-800">
                        Login dengan Nomor
                    </a>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
