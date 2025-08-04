<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Bangun.in</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-cover bg-center flex items-center justify-center" style="background-image: url('{{ asset('images/Login.png') }}')">

    <div class="w-full max-w-6xl  rounded-lg flex flex-col md:flex-row overflow-hidden">

        <!-- Section Kiri -->
        <div class="md:w-1/2 p-10">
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
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
                </p>
            </div>
        </div>

        <!-- Section Kanan -->
        <div class="md:w-1/2 flex items-center justify-center" style="background-color: #D9E0E8;">
            <div class="w-full max-w-md p-8">

                <h2 class="text-xl font-semibold text-gray-800 text-center mb-6">
                    Daftar untuk membuat akun baru
                </h2>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
                        <input id="phone" name="phone" type="text"
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input id="password" name="password" type="password" required
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Role Selection -->
                 <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Role</label>
                    <div class="flex space-x-4 mt-2">
                        <button type="button" 
                                class="role-btn w-1/2 px-4 py-2 bg-[#445A76] text-white rounded" 
                                data-role="customer">Customer</button>
                        <button type="button" 
                                class="role-btn w-1/2 px-4 py-2 bg-[#445A76] text-white rounded" 
                                data-role="provider">Provider</button>
                    </div>
                    <input type="hidden" name="role" id="roleInput" required>
                </div>

                    <!-- Button -->
                    <div class="pt-4">
                        <button type="submit" class="w-full bg-black text-white py-2 rounded-md hover:bg-gray-800">
                            Daftar
                        </button>
                    </div>

                    <div class="text-center mt-3 text-sm">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.role-btn').forEach(button => {
            button.addEventListener('click', function () {
                document.querySelectorAll('.role-btn').forEach(btn => {
                    btn.classList.remove('bg-blue-500', 'text-white');
                    btn.classList.add('bg-[#445A76]', 'text-white');
                });

                this.classList.remove('bg-[#445A76]');
                this.classList.add('bg-blue-500', 'text-white');

                document.getElementById('roleInput').value = this.getAttribute('data-role');
            });
        });
    </script>

</body>
</html>
