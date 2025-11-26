<?php 
// views/dosen/dashboard.php
$active_page = 'dosen_dashboard';
?>
<!DOCTYPE html>
<html lang="en" class="dark"> <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - LMS Dosen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; /* Slate 900 Background */ }
        
        /* Smooth Fade Up Animation */
        .animate-fade-up { animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php require_once '../views/layouts/sidebar_dosen.php'; ?>

        <main class="flex-1 ml-[300px] p-8 transition-all duration-300">
            
            <div class="max-w-7xl mx-auto">
                
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10 animate-fade-up">
                    <div>
                        <h1 class="text-3xl font-extrabold text-white tracking-tight">
                            Dashboard Overview
                        </h1>
                        <p class="text-slate-400 mt-1">
                            Selamat Datang kembali, <span class="text-indigo-400 font-semibold"><?php echo htmlspecialchars($_SESSION['user_nama']); ?></span> 👋
                        </p>
                    </div>
                    
                    <div class="flex items-center gap-3 bg-slate-800/50 px-4 py-2 rounded-xl shadow-lg border border-slate-700 backdrop-blur-sm">
                        <div class="p-2 bg-indigo-500/20 rounded-lg text-indigo-400">
                            <i class="fa-regular fa-calendar-days"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Hari ini</span>
                            <span class="text-sm font-semibold text-slate-200"><?php echo date('l, d F Y'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    
                    <div class="relative overflow-hidden bg-slate-800 p-6 rounded-2xl shadow-lg border border-slate-700/50 group hover:shadow-indigo-500/10 hover:-translate-y-1 transition-all duration-300 animate-fade-up delay-100">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-indigo-500/20 rounded-full blur-2xl group-hover:bg-indigo-500/30 transition-colors"></div>
                        
                        <div class="flex justify-between items-start relative z-10">
                            <div>
                                <p class="text-sm font-medium text-slate-400 mb-1">Total Kursus</p>
                                <h3 class="text-4xl font-bold text-white"><?php echo $total_courses; ?></h3>
                            </div>
                            <div class="p-3 bg-slate-700/50 rounded-xl text-indigo-400 group-hover:scale-110 transition-transform border border-slate-600">
                                <i class="fa-solid fa-book-open text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-xs font-medium text-indigo-300 bg-indigo-500/10 w-fit px-2 py-1 rounded-md border border-indigo-500/20">
                            <i class="fa-solid fa-arrow-right mr-1"></i> Kelas Aktif
                        </div>
                    </div>

                    <div class="relative overflow-hidden bg-slate-800 p-6 rounded-2xl shadow-lg border border-slate-700/50 group hover:shadow-amber-500/10 hover:-translate-y-1 transition-all duration-300 animate-fade-up delay-200">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-amber-500/20 rounded-full blur-2xl group-hover:bg-amber-500/30 transition-colors"></div>
                        
                        <div class="flex justify-between items-start relative z-10">
                            <div>
                                <p class="text-sm font-medium text-slate-400 mb-1">Perlu Dinilai</p>
                                <h3 class="text-4xl font-bold text-white"><?php echo $needs_grading; ?></h3>
                            </div>
                            <div class="p-3 bg-slate-700/50 rounded-xl text-amber-400 group-hover:scale-110 transition-transform border border-slate-600">
                                <i class="fa-solid fa-pen-to-square text-xl"></i>
                            </div>
                        </div>
                        <?php if($needs_grading > 0): ?>
                            <div class="mt-4 flex items-center text-xs font-medium text-amber-300 bg-amber-500/10 w-fit px-2 py-1 rounded-md border border-amber-500/20 animate-pulse">
                                <i class="fa-solid fa-circle-exclamation mr-1"></i> Segera periksa
                            </div>
                        <?php else: ?>
                             <div class="mt-4 flex items-center text-xs font-medium text-slate-400 bg-slate-700/30 w-fit px-2 py-1 rounded-md border border-slate-600">
                                <i class="fa-solid fa-check mr-1"></i> Semua selesai
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="relative overflow-hidden bg-slate-800 p-6 rounded-2xl shadow-lg border border-slate-700/50 group hover:shadow-emerald-500/10 hover:-translate-y-1 transition-all duration-300 animate-fade-up delay-300">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-500/20 rounded-full blur-2xl group-hover:bg-emerald-500/30 transition-colors"></div>
                        
                        <div class="flex justify-between items-start relative z-10">
                            <div>
                                <p class="text-sm font-medium text-slate-400 mb-1">Total Mahasiswa</p>
                                <h3 class="text-4xl font-bold text-white"><?php echo $total_students; ?></h3>
                            </div>
                            <div class="p-3 bg-slate-700/50 rounded-xl text-emerald-400 group-hover:scale-110 transition-transform border border-slate-600">
                                <i class="fa-solid fa-users text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center text-xs font-medium text-emerald-300 bg-emerald-500/10 w-fit px-2 py-1 rounded-md border border-emerald-500/20">
                            <i class="fa-solid fa-chart-line mr-1"></i> Terdaftar
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-fade-up delay-300">
                    
                    <div class="lg:col-span-2 bg-slate-800 rounded-2xl shadow-lg border border-slate-700 overflow-hidden">
                        <div class="px-6 py-5 border-b border-slate-700 flex items-center justify-between">
                            <h3 class="font-bold text-white">Quick Actions</h3>
                            <i class="fa-solid fa-bolt text-amber-400"></i>
                        </div>
                        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <a href="/dosen/courses" class="group flex items-center p-4 rounded-xl border border-slate-700 bg-slate-800/50 hover:border-indigo-500 hover:bg-indigo-500/10 hover:shadow-lg hover:shadow-indigo-500/10 transition-all duration-200">
                                <div class="w-12 h-12 rounded-lg bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-layer-group"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-semibold text-slate-200 group-hover:text-indigo-300">Kelola Kursus</h4>
                                    <p class="text-xs text-slate-500 group-hover:text-slate-400">Buat atau edit materi ajar</p>
                                </div>
                                <i class="fa-solid fa-chevron-right ml-auto text-slate-600 group-hover:text-indigo-400"></i>
                            </a>

                            <a href="/dosen/grading" class="group flex items-center p-4 rounded-xl border border-slate-700 bg-slate-800/50 hover:border-amber-500 hover:bg-amber-500/10 hover:shadow-lg hover:shadow-amber-500/10 transition-all duration-200">
                                <div class="w-12 h-12 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                </div>
                                <div class="ml-4">
                                    <h4 class="font-semibold text-slate-200 group-hover:text-amber-300">Nilai Tugas</h4>
                                    <p class="text-xs text-slate-500 group-hover:text-slate-400">Input nilai mahasiswa</p>
                                </div>
                                <i class="fa-solid fa-chevron-right ml-auto text-slate-600 group-hover:text-amber-400"></i>
                            </a>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-[#1e1b4b] to-[#312e81] rounded-2xl p-6 text-white flex flex-col justify-between relative overflow-hidden shadow-lg border border-indigo-900/50">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/20 rounded-full blur-3xl -mr-10 -mt-10"></div>
                        
                        <div>
                            <div class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center mb-4 backdrop-blur-md border border-white/10">
                                <i class="fa-solid fa-bullhorn text-indigo-200"></i>
                            </div>
                            <h4 class="font-bold text-lg">Pengumuman Sistem</h4>
                            <p class="text-indigo-200 text-sm mt-2 leading-relaxed">
                                Pastikan seluruh nilai UTS telah diinput sebelum tanggal <span class="text-white font-semibold underline decoration-indigo-400 decoration-2">30 November</span>.
                            </p>
                        </div>
                        
                        <div class="mt-6 pt-6 border-t border-white/10">
                            <a href="#" class="text-sm font-medium text-indigo-300 hover:text-white transition-colors flex items-center gap-2 group">
                                Lihat Jadwal Akademik <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>