<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4" x-data="{ role: 'personel' }">
    <div class="flex w-full max-w-4xl bg-[#111827] rounded-2xl shadow-2xl overflow-hidden">
        
                 <div class="w-full md:w-1/2 bg-gradient-to-br from-blue-700 via-indigo-600 to-purple-800 flex flex-col justify-center items-center p-8 text-white relative overflow-hidden">
                <div class="w-full max-w-md text-center z-10">
                    <!-- Logo Box -->
                    <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl p-8 relative">
                        <!-- New Formal SP Logo SVG -->
                        <svg class="w-48 h-auto mx-auto" viewBox="0 0 200 100" xmlns="http://www.w3.org/2000/svg">
                            <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-family="Georgia, Times, serif" font-size="90" font-weight="bold">
                                <tspan fill="#1f2937">S</tspan><tspan fill="#3b82f6">P</tspan>
                            </text>
                        </svg>

                        <div class="h-1 bg-gray-800/80 w-56 mx-auto mt-2 rounded-full"></div>
                        <div class="h-0.5 bg-gray-800/80 w-48 mx-auto mt-1 rounded-full"></div>
                        <p class="mt-4 text-sm tracking-widest font-light">SISTEM PERKHIDMATAN PERUNDINGAN</p>
                    </div>
                    
                    <div class="mt-8 text-center">
                        <p class="font-semibold text-lg">BAHAGIAN PERUNDINGAN DIGITAL</p>
                        <p class="font-light">JABATAN DIGITAL NEGARA</p>
                    </div>
                </div>
            </div>

        <div class="w-full md:w-1/2 p-12 flex flex-col justify-center">
            <h2 class="text-white text-3xl font-bold mb-8 text-center" x-text="role === 'personel' ? 'Log Masuk Personel' : 'Log Masuk PMO'"></h2>

            <div class="mb-6">
                <label class="text-gray-400 block mb-2 text-sm font-semibold">Pilih Peranan</label>
                <select x-model="role" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 transition cursor-pointer">
                    <option value="personel">Personel / Pegawai BPD</option>
                    <option value="pmo">PMO (Project Management Office)</option>
                </select>
            </div>

            <form method="POST" :action="role === 'personel' ? '{{ route('personel.login') }}' : '{{ route('pmo.login.post') }}'">
                @csrf
                
 <div class="mb-6">
    <label class="text-gray-400 block mb-2 text-sm" 
           x-text="role === 'personel' ? 'Emel Pengguna (tanpa @)' : 'Nama Pengguna'"></label>
    
    <input 
        type="text" 
        :name="role === 'personel' ? 'EmelPer' : 'username'" 
        class="w-full p-3 rounded-lg bg-white text-gray-900 border-none focus:ring-2 focus:ring-blue-500 transition shadow-inner" 
        required 
        :placeholder="role === 'personel' ? 'salimah.yusop' : 'Masukkan nama pengguna'">
    
    @error('EmelPer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>

                <div class="mb-8">
                    <label class="text-gray-400 block mb-2 text-sm">Kata Laluan</label>
                    <input type="password" name="password" class="w-full p-3 rounded-lg bg-white text-gray-900 border-none focus:ring-2 focus:ring-blue-500 transition shadow-inner" required placeholder="••••••••">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 transition-all transform hover:scale-[1.01] shadow-lg">
                    Log Masuk
                </button>
            </form>

            <div class="mt-8 flex flex-col space-y-3 text-center">
                <a :href="role === 'personel' ? '{{ route('personel.password.request') }}' : '{{ route('password.request.pmo') }}'" class="text-blue-400 hover:text-blue-300 text-sm transition">Lupa Kata Laluan?</a>
               <a 
    x-show="role === 'personel'" 
    :href="'{{ route('personel.register') }}'" 
    class="text-blue-400 hover:text-blue-300 text-sm transition"
>
    Daftar Akaun Baru
</a>
                <div class="pt-4 border-t border-gray-800">
                    <a href="{{ route('agency.login') }}" class="text-gray-500 hover:text-gray-400 text-xs transition">Log Masuk sebagai Agensi</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>