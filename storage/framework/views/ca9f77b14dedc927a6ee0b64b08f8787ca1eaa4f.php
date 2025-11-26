<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LMS</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; opacity: 0; transform: translateY(10px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
        [x-cloak] { display: none !important; }

        /* --- PERBAIKAN UTAMA: AUTOFILL HACK --- */
        /* Memaksa background tetap gelap saat browser mengisi otomatis email/password */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            /* Ganti warna #0f172a sesuai warna background input yang diinginkan */
            -webkit-box-shadow: 0 0 0 30px #0f172a inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
            caret-color: white;
        }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 antialiased relative overflow-hidden">

    <div class="fixed inset-0 -z-10">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-600/20 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="min-h-screen flex flex-col items-center justify-center p-4">
        
        <div class="w-full max-w-md mb-6 animate-fade-in">
            <?php
            if (isset($status) && $status == 'registered') { 
                echo '
                <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-xl flex items-center gap-3 text-emerald-400 shadow-lg backdrop-blur-md">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                    <div>
                        <p class="font-bold text-sm">Registrasi Berhasil</p>
                        <p class="text-xs opacity-80">Akun Anda telah dibuat. Silakan login.</p>
                    </div>
                </div>'; 
            }
            if (isset($error)) {
                $errorMsg = ($error == 'empty') ? 'Semua field wajib diisi.' : 'Email atau Password salah.';
                echo '
                <div class="p-4 bg-rose-500/10 border border-rose-500/20 rounded-xl flex items-center gap-3 text-rose-400 shadow-lg backdrop-blur-md">
                    <i class="fa-solid fa-circle-exclamation text-xl"></i>
                    <div>
                        <p class="font-bold text-sm">Login Gagal</p>
                        <p class="text-xs opacity-80">' . $errorMsg . '</p>
                    </div>
                </div>';
            }
            ?>
        </div>

        <div class="w-full max-w-md bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-2xl relative overflow-hidden animate-fade-in" style="animation-delay: 100ms;">
            
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

            <div class="p-8">
                
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-500/10 text-indigo-400 mb-4 border border-indigo-500/20 shadow-inner">
                        <i class="fa-solid fa-layer-group text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Welcome Back</h2>
                    <p class="text-slate-400 text-sm mt-1">Masuk untuk mengakses Learning Management System</p>
                </div>

                <form action="<?= route('login.process') ?>" method="POST" class="space-y-5" x-data="{ showPass: false }">
                    
                    <?php tuama_field(); ?>

                    <div class="group">
                        <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5 uppercase tracking-wide">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-regular fa-envelope text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                            </div>
                            <input type="email" id="email" name="email" required 
                                   class="block w-full pl-10 pr-3 py-3 bg-[#0f172a] border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all sm:text-sm shadow-inner" 
                                   placeholder="name@example.com">
                        </div>
                    </div>

                    <div class="group">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-medium text-slate-300 uppercase tracking-wide">Password</label>
                            <a href="<?= route('password.forgot') ?>" class="text-xs text-indigo-400 hover:text-indigo-300 hover:underline">Forgot password?</a>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                            </div>
                            <input :type="showPass ? 'text' : 'password'" id="password" name="password" required 
                                   class="block w-full pl-10 pr-10 py-3 bg-[#0f172a] border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all sm:text-sm shadow-inner" 
                                   placeholder="••••••••">
                            
                            <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-white transition-colors focus:outline-none">
                                <i class="fa-regular" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-500 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                        Sign In
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    </button>

                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center" aria-hidden="true">
                            <div class="w-full border-t border-slate-700"></div>
                        </div>
                        <div class="relative flex justify-center">
                            <span class="bg-[#1e293b] px-2 text-xs text-slate-500 uppercase rounded">Or register</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="<?= route('register.student') ?>" class="flex items-center justify-center px-4 py-2 border border-slate-600 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-700 hover:text-white hover:border-slate-500 transition-all text-center">
                            Mahasiswa
                        </a>
                        <a href="<?= route('register.dosen') ?>" class="flex items-center justify-center px-4 py-2 border border-slate-600 rounded-lg text-sm font-medium text-slate-300 hover:bg-slate-700 hover:text-white hover:border-slate-500 transition-all text-center">
                            Dosen
                        </a>
                    </div>

                </form>
            </div>
        </div>
        
        <p class="mt-8 text-center text-xs text-slate-500">
            &copy; <?= date('Y') ?> Learning Management System. <br>Secure & Modern Platform.
        </p>

    </div>
</body>
</html>