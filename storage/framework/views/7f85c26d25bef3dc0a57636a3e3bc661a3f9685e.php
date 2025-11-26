<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - LMS</title>
    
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
        // PHP Logic Setup
        $page_title = 'Profile';
        $active_page = 'profile';
        $user_role = $_SESSION['user_role'] ?? 'Mahasiswa'; // Fallback

        // Sidebar Selection
        if ($user_role == 'Dosen') {
            require_once '../views/layouts/sidebar_dosen.php';
        } else {
            require_once '../views/layouts/sidebar_mahasiswa.php';
        }

        // Image Logic
        $profile_pic_path = !empty($user['profile_picture']) 
            ? '/assets/img/' . htmlspecialchars($user['profile_picture']) 
            : 'https://ui-avatars.com/api/?name='.urlencode($user['nama'] ?? 'User').'&background=random&size=256';
        ?>

        <main class="flex-1 ml-[300px] p-8 flex flex-col items-center justify-center min-h-screen relative overflow-hidden">
            
            <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-600/10 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="w-full max-w-md z-10 animate-fade-up">
                
                <?php if (isset($_GET['status'])): ?>
                    <?php 
                        $message = '';
                        $icon = 'fa-check-circle';
                        if ($_GET['status'] == 'profile_updated') $message = 'Profil berhasil diperbarui!';
                        if ($_GET['status'] == 'password_updated') { $message = 'Password berhasil diubah!'; $icon = 'fa-key'; }
                    ?>
                    <?php if ($message): ?>
                        <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-xl flex items-center gap-3 text-emerald-400 shadow-lg backdrop-blur-md">
                            <i class="fa-solid <?php echo $icon; ?> text-xl"></i>
                            <span class="font-medium"><?php echo $message; ?></span>
                            <button onclick="this.parentElement.remove()" class="ml-auto hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="bg-slate-800 border border-slate-700 rounded-3xl overflow-hidden shadow-2xl relative group">
                    
                    <div class="h-32 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 relative">
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-30"></div>
                        <div class="absolute top-4 right-4 bg-black/30 backdrop-blur-md text-white text-xs font-bold px-3 py-1 rounded-full border border-white/10 uppercase tracking-wider">
                            <?php echo htmlspecialchars($user['role']); ?>
                        </div>
                    </div>

                    <div class="px-6 pb-8 text-center relative">
                        
                        <div class="relative -mt-16 mb-4 inline-block">
                            <div class="p-1.5 bg-slate-800 rounded-full">
                                <img src="<?php echo $profile_pic_path; ?>" 
                                     alt="Profile Picture" 
                                     class="w-32 h-32 rounded-full object-cover border-4 border-slate-800 shadow-xl group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="absolute bottom-4 right-4 w-5 h-5 bg-emerald-500 border-4 border-slate-800 rounded-full" title="Online"></div>
                        </div>

                        <h2 class="text-2xl font-bold text-white mb-1">
                            <?php echo htmlspecialchars($user['nama']); ?>
                        </h2>
                        <p class="text-slate-400 text-sm font-medium mb-6 flex items-center justify-center gap-2">
                            <i class="fa-regular fa-envelope"></i>
                            <?php echo htmlspecialchars($user['email']); ?>
                        </p>

                        <div class="grid grid-cols-2 gap-4 mb-8 border-t border-b border-slate-700 py-4">
                            <div class="text-center border-r border-slate-700">
                                <span class="block text-xs text-slate-500 uppercase tracking-widest">User ID</span>
                                <span class="block text-lg font-mono text-white font-bold">#<?php echo $user['id'] ?? '001'; ?></span>
                            </div>
                            <div class="text-center">
                                <span class="block text-xs text-slate-500 uppercase tracking-widest">Status</span>
                                <span class="block text-lg text-emerald-400 font-bold">Active</span>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 justify-center">
                            <a href="/profile/edit" class="flex-1 inline-flex items-center justify-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold rounded-xl transition-all shadow-lg shadow-indigo-500/25 hover:-translate-y-0.5">
                                <i class="fa-solid fa-pen-to-square mr-2"></i> Edit Profil
                            </a>
                            <a href="/profile/password/change" class="flex-1 inline-flex items-center justify-center px-5 py-2.5 bg-slate-700 hover:bg-slate-600 text-slate-200 font-semibold rounded-xl transition-all border border-slate-600 hover:border-slate-500">
                                <i class="fa-solid fa-key mr-2"></i> Ubah Password
                            </a>
                        </div>
                    </div>

                </div>

                <p class="text-center text-slate-500 text-xs mt-6">
                    Last login: <?php echo date('d M Y, H:i'); ?>
                </p>

            </div>
        </main>
    </div>
</body>
</html>