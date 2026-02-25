<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akaun Personel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #111827; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #374151; border-radius: 10px; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    
    <div class="flex w-full max-w-6xl bg-[#111827] rounded-2xl shadow-2xl overflow-hidden border border-gray-800">
        
        <div class="hidden md:flex md:w-1/3 bg-gradient-to-br from-blue-700 via-indigo-600 to-purple-800 flex-col justify-center items-center p-8 text-white relative overflow-hidden">
            <div class="w-full text-center z-10">
                <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl p-8 relative">
                    <svg class="w-40 h-auto mx-auto" viewBox="0 0 200 100" xmlns="http://www.w3.org/2000/svg">
                        <text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" font-family="Georgia, Times, serif" font-size="90" font-weight="bold">
                            <tspan fill="#1f2937">S</tspan><tspan fill="#3b82f6">P</tspan>
                        </text>
                    </svg>
                    <div class="h-1 bg-gray-900/40 w-32 mx-auto mt-2 rounded-full"></div>
                    <p class="mt-4 text-xs tracking-widest font-light">SISTEM PERKHIDMATAN PERUNDINGAN</p>
                </div>
                <div class="mt-8 text-center">
                    <p class="font-semibold text-lg">BAHAGIAN PERUNDINGAN DIGITAL</p>
                    <p class="font-light text-sm opacity-80">JABATAN DIGITAL NEGARA</p>
                </div>
            </div>
            <div class="absolute -bottom-20 -left-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <div class="w-full md:w-2/3 p-6 md:p-12 flex flex-col justify-start custom-scrollbar overflow-y-auto max-h-[90vh]">
            
            <div class="mb-8">
                <h2 class="text-white text-3xl font-bold">Daftar Akaun Personel</h2>
                <p class="text-gray-400 mt-2">Sila lengkapkan maklumat di bawah untuk pendaftaran sistem.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-900/20 border border-red-500 text-red-400 px-4 py-3 rounded-lg mb-6 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('personel.register.post') }}" method="POST" class="space-y-8" id="registrationForm">
                @csrf

                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded">1</span>
                        <h3 class="text-gray-300 font-semibold uppercase tracking-wider text-sm">Maklumat Peribadi</h3>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div class="md:col-span-2">
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">Nama Penuh <span class="text-red-500">*</span></label>
                            <input type="text" name="NamaPer" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 transition outline-none" placeholder="Contoh: Ali bin Abu" required>
                        </div>

                        <div>
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">No. Telefon Bimbit <span class="text-red-500">*</span></label>
                            <input type="tel" name="NoHPis" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 transition outline-none" placeholder="012-3456789" required>
                        </div>

                        <div>
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">Emel Rasmi (ID Pengguna) <span class="text-red-500">*</span></label>
                            <div class="relative flex items-center">
                                <input type="text" id="emailPrefix" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 transition outline-none pr-32" placeholder="contoh: ali.abu" required>
                                <span class="absolute right-3 text-gray-500 font-medium pointer-events-none text-sm">@jdn.gov.my</span>
                            </div>
                            <input type="hidden" name="EmelPer" id="fullEmailInput">
                            <p class="text-[10px] text-gray-500 mt-1 italic">Sila masukkan nama pengguna sahaja (tanpa @jdn.gov.my)</p>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded">2</span>
                        <h3 class="text-gray-300 font-semibold uppercase tracking-wider text-sm">Maklumat Perjawatan</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div class="md:col-span-2">
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">Jawatan <span class="text-red-500">*</span></label>
                            <input type="text" name="JawatanPer" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 transition outline-none" placeholder="Contoh: Pegawai Teknologi Maklumat" required>
                        </div>
                        <div>
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">Gred <span class="text-red-500">*</span></label>
                            <input type="text" name="GredPer" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 transition outline-none" placeholder="Contoh: F41" required>
                        </div>
                        <div><label class="text-gray-400 block mb-1.5 text-xs font-semibold">Bahagian</label><input type="text" name="BahagianPer" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 outline-none"></div>
                        <div><label class="text-gray-400 block mb-1.5 text-xs font-semibold">Seksyen</label><input type="text" name="SeksyenPer" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 outline-none"></div>
                        <div><label class="text-gray-400 block mb-1.5 text-xs font-semibold">Unit</label><input type="text" name="UnitPer" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 outline-none"></div>
                    </div>
                </div>

                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded">3</span>
                        <h3 class="text-gray-300 font-semibold uppercase tracking-wider text-sm">Kategori Perkhidmatan</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">Trek <span class="text-red-500">*</span></label>
                            <select id="trekSelect" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 outline-none" required>
                                <option value="">-- Sila Pilih Trek --</option>
                                @foreach($catalogData->unique('trek') as $item)
                                    <option value="{{ $item->trek }}">{{ $item->trek }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">Skop <span class="text-red-500">*</span></label>
                            <select id="skopSelect" class="w-full p-3 rounded-lg bg-gray-900 text-gray-500 border border-gray-700 outline-none" disabled required>
                                <option value="">-- Pilih Trek Dahulu --</option>
                            </select>
                        </div>
                    </div>
                    <input type="hidden" name="id_catalog" id="id_catalog_input" required>
                </div>

                <div class="pt-4 border-t border-gray-800">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">Kata Laluan <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="password" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="••••••••" required>
                        </div>
                        <div>
                            <label class="text-gray-400 block mb-1.5 text-xs font-semibold">Sahkan Kata Laluan <span class="text-red-500">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full p-3 rounded-lg bg-gray-800 text-white border border-gray-700 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="mt-3 bg-blue-900/10 p-3 rounded-lg border border-blue-800/30">
                        <p class="text-[11px] leading-relaxed text-blue-300">
                            <strong class="text-white">MAKLUMAN:</strong> Kata laluan hendaklah mempunyai 12 aksara termasuk sekurang-kurangnya 1 huruf besar, 1 huruf kecil, 1 nombor, dan 1 simbol.
                        </p>
                    </div>
                    <p id="password-error" class="text-red-500 text-xs mt-2 hidden"></p>
                </div>

                <div class="pt-4">
                    <button type="submit" id="submitBtn" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 transition-all transform hover:scale-[1.01] shadow-lg text-lg">
                        Daftar Akaun Sekarang
                    </button>
                    <div class="mt-6 text-center">
                        <a href="{{ route('personel.login') }}" class="text-blue-400 hover:text-blue-300 text-sm">Sudah mempunyai akaun? Log Masuk</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fullCatalog = @json($catalogData);
            const trekSelect = document.getElementById('trekSelect');
            const skopSelect = document.getElementById('skopSelect');
            const idInput = document.getElementById('id_catalog_input');
            const registrationForm = document.getElementById('registrationForm');
            const emailPrefix = document.getElementById('emailPrefix');
            const fullEmailInput = document.getElementById('fullEmailInput');
            const errorElement = document.getElementById('password-error');
            const submitBtn = document.getElementById('submitBtn');
            const domain = "@jdn.gov.my";

            // 1. DYNAMIC DROPDOWN
            trekSelect.addEventListener('change', function() {
                const selectedTrek = this.value;
                skopSelect.innerHTML = '<option value="">-- Sila Pilih Skop --</option>';
                idInput.value = ''; 
                if (selectedTrek) {
                    skopSelect.disabled = false;
                    skopSelect.classList.remove('bg-gray-900', 'text-gray-500');
                    skopSelect.classList.add('bg-gray-800', 'text-white');
                    fullCatalog.filter(item => item.trek === selectedTrek).forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.id; 
                        option.textContent = item.skop;
                        skopSelect.appendChild(option);
                    });
                } else {
                    skopSelect.disabled = true;
                    skopSelect.classList.add('bg-gray-900', 'text-gray-500');
                    skopSelect.classList.remove('bg-gray-800', 'text-white');
                }
            });

            skopSelect.addEventListener('change', function() { idInput.value = this.value; });

            // 2. REAL-TIME EMAIL/ID CHECK (Detect Duplicate Prefix)
            emailPrefix.addEventListener('blur', async function() {
                if (this.value) {
                    const cleanPrefix = this.value.split('@')[0];
                    
                    try {
                        const response = await fetch(`/check-email?email=${cleanPrefix}`);
                        const data = await response.json();
                        
                        if (data.exists) {
                            errorElement.textContent = "Ralat: ID Pengguna '" + cleanPrefix + "' sudah didaftarkan. Sila guna ID lain.";
                            errorElement.classList.remove('hidden');
                            this.classList.add('border-red-500');
                            submitBtn.disabled = true;
                            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                        } else {
                            errorElement.classList.add('hidden');
                            this.classList.remove('border-red-500');
                            submitBtn.disabled = false;
                            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                        }
                    } catch (e) { console.error("Check email failed"); }
                }
            });

            // 3. SUBMIT VALIDATION
            registrationForm.addEventListener('submit', function(e) {
                const password = document.getElementById('password').value;
                const confirmation = document.getElementById('password_confirmation').value;
                const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{12,}$/;

                if (emailPrefix.value) {
                    const cleanPrefix = emailPrefix.value.split('@')[0];
                    fullEmailInput.value = cleanPrefix + domain;
                }

                let errorMessage = "";
                if (!regex.test(password)) {
                    errorMessage = "Kata laluan mestilah sekurang-kurangnya 12 aksara dengan huruf besar, kecil, nombor, dan simbol.";
                } else if (password !== confirmation) {
                    errorMessage = "Kata laluan dan pengesahan kata laluan tidak sepadan.";
                }

                if (errorMessage) {
                    e.preventDefault();
                    errorElement.textContent = errorMessage;
                    errorElement.classList.remove('hidden');
                    errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    errorElement.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>