<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - LMS</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php
        // PHP Setup
        $page_title = 'Edit Profile';
        $active_page = 'profile';
        $user_role = $_SESSION['user_role'] ?? 'Mahasiswa'; 

        if ($user_role == 'Dosen') {
            require_once '../views/layouts/sidebar_dosen.php';
        } else {
            require_once '../views/layouts/sidebar_mahasiswa.php';
        }

        $profile_pic_path = !empty($user['profile_picture']) 
            ? '/assets/img/' . htmlspecialchars($user['profile_picture']) 
            : 'https://ui-avatars.com/api/?name='.urlencode($user['nama'] ?? 'User').'&background=random&size=256';
        ?>

        <main class="flex-1 ml-[300px] p-8 flex flex-col justify-center min-h-screen relative overflow-hidden transition-all duration-300">
            
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-indigo-600/5 rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-emerald-600/5 rounded-full blur-[120px] pointer-events-none"></div>

            <div class="w-full max-w-2xl mx-auto z-10 animate-fade-up">
                
                <a href="/profile" class="inline-flex items-center text-sm text-slate-500 hover:text-indigo-400 mb-6 transition-colors group">
                    <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                    Kembali ke Profil
                </a>

                <div class="bg-slate-800 border border-slate-700 rounded-3xl shadow-2xl overflow-hidden">
                    
                    <div class="h-1.5 w-full bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

                    <div class="p-8 md:p-10">
                        <div class="flex items-center justify-between mb-8">
                            <h1 class="text-2xl font-bold text-white">Edit Informasi Pribadi</h1>
                            <div class="p-2 bg-slate-700/50 rounded-lg text-slate-400">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                        </div>

                        <form action="/profile/update" method="POST" enctype="multipart/form-data" class="space-y-8">
                            
                            <div class="flex flex-col sm:flex-row items-center gap-8 p-6 bg-slate-900/50 rounded-2xl border border-slate-700/50">
                                <div class="relative group">
                                    <div class="absolute -inset-0.5 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full opacity-50 group-hover:opacity-100 transition duration-500 blur"></div>
                                    <img id="preview-image" 
                                         src="<?php echo $profile_pic_path; ?>" 
                                         alt="Profile Picture" 
                                         class="relative w-24 h-24 rounded-full object-cover border-4 border-slate-800 shadow-xl">
                                    
                                    <label for="profile_picture" class="absolute bottom-0 right-0 bg-indigo-600 text-white p-1.5 rounded-full cursor-pointer hover:bg-indigo-500 transition-colors shadow-lg z-20 border-2 border-slate-800">
                                        <i class="fa-solid fa-camera text-xs"></i>
                                    </label>
                                </div>

                                <div class="flex-1 text-center sm:text-left">
                                    <label class="block text-sm font-medium text-white mb-1">Foto Profil</label>
                                    <p class="text-xs text-slate-500 mb-3">Format: JPG, PNG. Maksimal 2MB.</p>
                                    
                                    <div class="relative group w-full">
                                        <input type="file" id="profile_picture" name="profile_picture" accept="image/png, image/jpeg" 
                                               class="block w-full text-sm text-slate-400
                                               file:mr-4 file:py-2 file:px-4
                                               file:rounded-full file:border-0
                                               file:text-xs file:font-semibold
                                               file:bg-slate-700 file:text-indigo-400
                                               hover:file:bg-slate-600 cursor-pointer"
                                               onchange="previewFile()">
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-5">
                                <div class="group">
                                    <label for="nama" class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fa-regular fa-id-card text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                                        </div>
                                        <input type="text" id="nama" name="nama" 
                                               value="<?php echo htmlspecialchars($user['nama']); ?>" 
                                               class="block w-full pl-11 pr-4 py-3 bg-slate-900 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all" 
                                               required>
                                    </div>
                                </div>

                                <div class="group">
                                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Alamat Email</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <i class="fa-regular fa-envelope text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                                        </div>
                                        <input type="email" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($user['email']); ?>" 
                                               class="block w-full pl-11 pr-4 py-3 bg-slate-900 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all" 
                                               required>
                                    </div>
                                    <p class="mt-2 text-[11px] text-slate-500">
                                        <i class="fa-solid fa-circle-info mr-1"></i> Email digunakan untuk login dan notifikasi sistem.
                                    </p>
                                </div>
                            </div>

                            <div class="pt-6 border-t border-slate-700/50 flex flex-col-reverse sm:flex-row items-center gap-4">
                                <a href="/profile" class="w-full sm:w-auto px-6 py-3 rounded-xl border border-slate-600 text-slate-300 font-medium hover:bg-slate-700 hover:text-white hover:border-slate-500 transition-all text-center">
                                    Batal
                                </a>
                                <button type="submit" class="w-full sm:flex-1 px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-check"></i>
                                    Simpan Perubahan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        function previewFile() {
            const preview = document.getElementById('preview-image');
            const file = document.querySelector('input[type=file]').files[0];
            const reader = new FileReader();

            reader.addEventListener("load", function () {
                preview.src = reader.result;
            }, false);

            if (file) {
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>