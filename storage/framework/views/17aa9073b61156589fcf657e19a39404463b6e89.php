<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Password - LMS</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php
        // PHP Setup
        $page_title = 'Change Password';
        $active_page = 'profile';
        $user_role = $_SESSION['user_role'] ?? 'Mahasiswa';

        if ($user_role == 'Dosen') {
            require_once '../views/layouts/sidebar_dosen.php';
        } else {
            require_once '../views/layouts/sidebar_mahasiswa.php';
        }
        ?>

        <main class="flex-1 ml-[300px] p-8 flex flex-col justify-center min-h-screen relative overflow-hidden transition-all duration-300">
            
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-cyan-600/5 rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-600/5 rounded-full blur-[120px] pointer-events-none"></div>

            <div class="w-full max-w-lg mx-auto z-10 animate-fade-up">
                
                <a href="/profile" class="inline-flex items-center text-sm text-slate-500 hover:text-cyan-400 mb-6 transition-colors group">
                    <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                    Kembali ke Profil
                </a>

                <?php if(isset($_GET['error'])): ?>
                    <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 rounded-xl flex items-center gap-3 text-rose-400 shadow-lg backdrop-blur-sm animate-fade-up">
                        <div class="w-8 h-8 rounded-full bg-rose-500/20 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-lock-open"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">Gagal Mengubah Password</p>
                            <p class="text-xs opacity-90">
                                <?php
                                    if ($_GET['error'] == 'current_password') echo "Password Anda saat ini salah.";
                                    if ($_GET['error'] == 'mismatch') echo "Konfirmasi password baru tidak cocok.";
                                ?>
                            </p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="bg-slate-800 border border-slate-700 rounded-3xl shadow-2xl overflow-hidden relative">
                    
                    <div class="h-1.5 w-full bg-gradient-to-r from-cyan-500 via-blue-500 to-indigo-500"></div>

                    <div class="p-8 md:p-10">
                        
                        <div class="text-center mb-8">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-slate-900 text-cyan-400 mb-4 shadow-inner ring-1 ring-slate-700">
                                <i class="fa-solid fa-shield-halved text-2xl"></i>
                            </div>
                            <h1 class="text-2xl font-bold text-white">Amankan Akun Anda</h1>
                            <p class="text-slate-400 text-sm mt-1">Buat password yang kuat dan unik.</p>
                        </div>

                        <form action="/profile/password/update" method="POST" class="space-y-6">
                            
                            <div x-data="{ show: false }" class="group">
                                <label for="current_password" class="block text-sm font-medium text-slate-300 mb-2">Password Saat Ini</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-key text-slate-500 group-focus-within:text-cyan-400 transition-colors"></i>
                                    </div>
                                    <input :type="show ? 'text' : 'password'" id="current_password" name="current_password" 
                                           class="block w-full pl-11 pr-12 py-3.5 bg-slate-900 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-all" 
                                           placeholder="••••••••" required>
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-white transition-colors">
                                        <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>

                            <hr class="border-slate-700/50">

                            <div x-data="{ show: false }" class="group">
                                <label for="new_password" class="block text-sm font-medium text-slate-300 mb-2">Password Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-lock text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                                    </div>
                                    <input :type="show ? 'text' : 'password'" id="new_password" name="new_password" 
                                           class="block w-full pl-11 pr-12 py-3.5 bg-slate-900 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all" 
                                           placeholder="Kombinasi huruf, angka & simbol" required>
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-white transition-colors">
                                        <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>

                            <div x-data="{ show: false }" class="group">
                                <label for="confirm_password" class="block text-sm font-medium text-slate-300 mb-2">Konfirmasi Password Baru</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-circle-check text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                                    </div>
                                    <input :type="show ? 'text' : 'password'" id="confirm_password" name="confirm_password" 
                                           class="block w-full pl-11 pr-12 py-3.5 bg-slate-900 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all" 
                                           placeholder="Ulangi password baru" required>
                                    <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-white transition-colors">
                                        <i class="fa-regular" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="pt-4 flex flex-col-reverse sm:flex-row items-center gap-4">
                                <a href="/profile" class="w-full sm:w-auto px-6 py-3.5 rounded-xl border border-slate-600 text-slate-300 font-medium hover:bg-slate-700 hover:text-white hover:border-slate-500 transition-all text-center">
                                    Batal
                                </a>
                                <button type="submit" class="w-full sm:flex-1 py-3.5 px-6 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 hover:from-cyan-500 hover:to-blue-500 text-white font-bold shadow-lg shadow-cyan-500/30 hover:shadow-cyan-500/50 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-shield-check"></i>
                                    Ubah Password
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>