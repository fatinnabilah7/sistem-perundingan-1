<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk Personel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="flex w-full max-w-4xl bg-[#111827] rounded-2xl shadow-2xl overflow-hidden">
        <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-blue-600 to-purple-700 p-12 flex-col justify-center items-center text-white relative">
            <div class="bg-white/10 p-8 rounded-xl backdrop-blur-sm border border-white/20 text-center">
                <h1 class="text-6xl font-bold tracking-tighter mb-2">SP</h1>
                <div class="h-1 w-24 bg-gray-400 mx-auto mb-4"></div>
                <p class="text-xs uppercase tracking-widest font-medium">Sistem Perkhidmatan Perundingan</p>
            </div>
            <div class="mt-12 text-center">
                <p class="font-bold text-lg uppercase">Bahagian Perundingan Digital</p>
                <p class="text-sm opacity-80">Jabatan Digital Negara</p>
            </div>
        </div>

        <div class="w-full md:w-1/2 p-12 flex flex-col justify-center">
            <h2 class="text-white text-3xl font-bold mb-8 text-center">Log Masuk Personel</h2>

            <form method="POST" action="{{ route('personel.login') }}">
                @csrf
                <div class="mb-6">
                    <label class="text-gray-400 block mb-2 text-sm">ID Pengguna (Emel)</label>
                    <input type="email" name="EmelPer" value="{{ old('EmelPer') }}" 
                        class="w-full p-3 rounded-lg bg-white text-gray-900 border-none focus:ring-2 focus:ring-blue-500 transition shadow-inner" 
                        required autofocus placeholder="emel@jdn.gov.my">
                    @error('EmelPer')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8">
                    <label class="text-gray-400 block mb-2 text-sm">Kata Laluan</label>
                    <input type="password" name="password" 
                        class="w-full p-3 rounded-lg bg-white text-gray-900 border-none focus:ring-2 focus:ring-blue-500 transition shadow-inner" 
                        required placeholder="••••••••">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition-all duration-200 transform hover:scale-[1.02] shadow-lg">
                    Log Masuk
                </button>
            </form>

            <div class="mt-8 flex flex-col space-y-3 text-center">
                <a href="#" class="text-blue-400 hover:text-blue-300 text-sm transition">Lupa Kata Laluan?</a>
                <div class="pt-4 border-t border-gray-800">
                    <a href="{{ route('pmo.login') }}" class="text-gray-500 hover:text-gray-400 text-xs transition">Log Masuk sebagai PMO</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>