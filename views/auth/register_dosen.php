<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dosen Registration - LMS</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; opacity: 0; transform: translateY(10px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
        [x-cloak] { display: none !important; }

        /* Autofill Hack for Dark Mode */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #0f172a inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
            caret-color: white;
        }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 antialiased relative overflow-hidden">

    <div class="fixed inset-0 -z-10">
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-emerald-600/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="min-h-screen flex flex-col items-center justify-center p-4">
        
        <div class="w-full max-w-md mb-6 animate-fade-in">
            <?php if (isset($_GET['error'])): ?>
                <div class="p-4 bg-rose-500/10 border border-rose-500/20 rounded-xl flex items-center gap-3 text-rose-400 shadow-lg backdrop-blur-md">
                    <i class="fa-solid fa-triangle-exclamation text-xl"></i>
                    <div>
                        <p class="font-bold text-sm">Registrasi Gagal</p>
                        <p class="text-xs opacity-80">
                            <?php 
                                switch ($_GET['error']) {
                                    case 'invalid_code': echo 'Kode Registrasi salah.'; break;
                                    case 'invalid_input': echo 'Semua field wajib diisi.'; break;
                                    case 'email_exists': echo 'Email ini sudah terdaftar.'; break;
                                    default: echo 'Terjadi kesalahan saat membuat akun.'; break;
                                }
                            ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="w-full max-w-md bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-2xl relative overflow-hidden animate-fade-in" style="animation-delay: 100ms;">
            
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 via-teal-500 to-indigo-500"></div>

            <div class="p-8">
                
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 mb-4 border border-emerald-500/20 shadow-inner">
                        <i class="fa-solid fa-chalkboard-user text-xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Faculty Registration</h2>
                    <p class="text-slate-400 text-sm mt-1">Buat akun Dosen/Admin baru</p>
                </div>

                <form action="<?= route('register.dosen.process') ?>" method="POST" class="space-y-4" x-data="{ showPass: false }">
                    
                    @tuama

                    <div class="group">
                        <label for="fullname" class="block text-xs font-medium text-slate-300 mb-1.5 uppercase tracking-wide">Full Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-user text-slate-500 group-focus-within:text-emerald-400 transition-colors"></i>
                            </div>
                            <input type="text" id="fullname" name="fullname" required 
                                   class="block w-full pl-10 pr-3 py-3 bg-[#0f172a] border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all sm:text-sm shadow-inner" 
                                   placeholder="e.g. Dr. John Doe">
                        </div>
                    </div>

                    <div class="group">
                        <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5 uppercase tracking-wide">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-envelope text-slate-500 group-focus-within:text-emerald-400 transition-colors"></i>
                            </div>
                            <input type="email" id="email" name="email" required 
                                   class="block w-full pl-10 pr-3 py-3 bg-[#0f172a] border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all sm:text-sm shadow-inner" 
                                   placeholder="dosen@lms.ac.id">
                        </div>
                    </div>

                    <div class="group">
                        <label for="password" class="block text-xs font-medium text-slate-300 mb-1.5 uppercase tracking-wide">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-lock text-slate-500 group-focus-within:text-emerald-400 transition-colors"></i>
                            </div>
                            <input :type="showPass ? 'text' : 'password'" id="password" name="password" required 
                                   class="block w-full pl-10 pr-10 py-3 bg-[#0f172a] border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all sm:text-sm shadow-inner" 
                                   placeholder="••••••••">
                            <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-white transition-colors focus:outline-none">
                                <i class="fa-regular" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                    </div>

                    <div class="group">
                        <label for="registration_code" class="block text-xs font-medium text-slate-300 mb-1.5 uppercase tracking-wide">
                            Registration Code <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-shield-halved text-slate-500 group-focus-within:text-emerald-400 transition-colors"></i>
                            </div>
                            <input type="text" id="registration_code" name="registration_code" required 
                                   class="block w-full pl-10 pr-3 py-3 bg-[#0f172a] border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 transition-all sm:text-sm shadow-inner" 
                                   placeholder="Enter faculty code">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold rounded-xl shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                            Create Account
                            <i class="fa-solid fa-user-plus"></i>
                        </button>
                    </div>

                </form>

                <div class="text-center mt-6">
                    <a href="<?= route('login') ?>" class="inline-flex items-center text-sm text-slate-400 hover:text-white transition-colors group">
                        <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                        Back to Login
                    </a>
                </div>

            </div>
        </div>

    </div>
</body>
</html>