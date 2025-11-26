<?php 
// views/student/dashboard.php
$active_page = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Dashboard'; ?> - LMS Mahasiswa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }

        /* Custom Scrollbar */
        .timeline-scroll::-webkit-scrollbar { width: 4px; }
        .timeline-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php require_once '../views/layouts/sidebar_mahasiswa.php'; ?>
        
        <main class="flex-1 ml-[300px] p-8 transition-all duration-300">
            <div class="max-w-7xl mx-auto">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10 animate-fade-up">
                    <div>
                        <h1 class="text-3xl font-extrabold text-white tracking-tight">Dashboard Overview</h1>
                        <p class="text-slate-400 mt-1">
                            Selamat Datang, <span class="text-indigo-400 font-semibold"><?php echo htmlspecialchars($_SESSION['user_nama']); ?></span> 👋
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

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10 animate-fade-up delay-100">
                    
                    <div class="relative overflow-hidden bg-slate-800 p-6 rounded-3xl border border-slate-700/50 shadow-xl group hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-purple-500/20 rounded-full blur-3xl group-hover:bg-purple-500/30 transition-colors"></div>
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-slate-400 mb-1">Kursus Diambil</p>
                                <h3 class="text-4xl font-bold text-white"><?php echo $courses_taken; ?></h3>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-purple-500/10 flex items-center justify-center text-purple-400 border border-purple-500/20">
                                <i class="fa-solid fa-book text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 w-full h-1.5 bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-purple-500 to-fuchsia-500 w-[75%] rounded-full"></div>
                        </div>
                    </div>

                    <div class="relative overflow-hidden bg-slate-800 p-6 rounded-3xl border border-slate-700/50 shadow-xl group hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-emerald-500/20 rounded-full blur-3xl group-hover:bg-emerald-500/30 transition-colors"></div>
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-slate-400 mb-1">Tugas Dinilai</p>
                                <h3 class="text-4xl font-bold text-white"><?php echo $assignments_graded; ?></h3>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 border border-emerald-500/20">
                                <i class="fa-solid fa-list-check text-xl"></i>
                            </div>
                        </div>
                        <div class="mt-4 w-full h-1.5 bg-slate-700 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-500 w-[60%] rounded-full"></div>
                        </div>
                    </div>

                    <div class="relative overflow-hidden bg-slate-800 p-6 rounded-3xl border border-slate-700/50 shadow-xl group hover:-translate-y-1 transition-all duration-300">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-blue-500/20 rounded-full blur-3xl group-hover:bg-blue-500/30 transition-colors"></div>
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-sm font-medium text-slate-400 mb-1">Total Pengguna</p>
                                <h3 class="text-4xl font-bold text-white"><?php echo $total_users; ?></h3>
                            </div>
                            <div class="w-12 h-12 rounded-2xl bg-blue-500/10 flex items-center justify-center text-blue-400 border border-blue-500/20">
                                <i class="fa-solid fa-users text-xl"></i>
                            </div>
                        </div>
                         <div class="mt-4 flex items-center text-xs text-slate-400">
                            <span class="text-blue-400 font-bold mr-1">+5</span> baru minggu ini
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-up delay-200">
                    
                    <div class="lg:col-span-2 flex flex-col gap-6">
                        <div class="bg-slate-800 border border-slate-700 rounded-3xl p-6 shadow-xl">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                                    <i class="fa-solid fa-chart-pie text-indigo-400"></i> Progres Belajar
                                </h3>
                                <button class="text-xs text-indigo-400 hover:text-indigo-300 font-medium">Lihat Semua</button>
                            </div>

                            <?php if (!empty($progress_data)): ?>
                                <div class="space-y-6">
                                    <?php foreach ($progress_data as $progress): 
                                        $total = $progress['total_assignments'];
                                        $submitted = $progress['submitted_assignments'];
                                        $percentage = ($total > 0) ? ($submitted / $total) * 100 : 0;
                                        $percentage = round($percentage);
                                        
                                        // Dynamic Color based on completion
                                        $barColor = $percentage == 100 ? 'from-emerald-500 to-teal-400' : 'from-indigo-500 to-purple-500';
                                    ?>
                                    <div class="group">
                                        <div class="flex justify-between items-end mb-2">
                                            <div>
                                                <h4 class="font-semibold text-slate-200 text-sm group-hover:text-white transition-colors">
                                                    <?php echo htmlspecialchars($progress['nama_course']); ?>
                                                </h4>
                                                <p class="text-[10px] text-slate-500">
                                                    <?php echo $submitted; ?> / <?php echo $total; ?> Tugas Selesai
                                                </p>
                                            </div>
                                            <span class="text-sm font-bold text-white bg-slate-700 px-2 py-1 rounded-md">
                                                <?php echo $percentage; ?>%
                                            </span>
                                        </div>
                                        <div class="w-full bg-slate-700 rounded-full h-2.5 overflow-hidden">
                                            <div class="bg-gradient-to-r <?php echo $barColor; ?> h-2.5 rounded-full transition-all duration-1000 ease-out" style="width: <?php echo $percentage; ?>%"></div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="flex flex-col items-center justify-center py-10 text-center">
                                    <div class="w-16 h-16 bg-slate-700/50 rounded-full flex items-center justify-center mb-3">
                                        <i class="fa-solid fa-layer-group text-slate-500 text-2xl"></i>
                                    </div>
                                    <p class="text-slate-400 text-sm">Anda belum mengambil kursus apapun.</p>
                                    <a href="/student/courses" class="mt-4 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-lg transition-colors">
                                        Cari Kursus
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="bg-slate-800 border border-slate-700 rounded-3xl p-6 shadow-xl h-full">
                            <h3 class="text-lg font-bold text-white mb-6 flex items-center gap-2">
                                <i class="fa-solid fa-clock-rotate-left text-amber-400"></i> Aktivitas Terbaru
                            </h3>

                            <div class="relative pl-4 border-l-2 border-slate-700 space-y-8 timeline-scroll max-h-[400px] overflow-y-auto pr-2">
                                <?php if (!empty($recent_activities)): ?>
                                    <?php foreach ($recent_activities as $activity): ?>
                                        <div class="relative ml-2 group">
                                            <span class="absolute -left-[25px] top-1.5 w-4 h-4 rounded-full bg-slate-800 border-2 border-indigo-500 group-hover:bg-indigo-500 transition-colors"></span>
                                            
                                            <div class="flex flex-col">
                                                <span class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">
                                                    Submitted
                                                </span>
                                                <h4 class="text-sm font-semibold text-slate-200 group-hover:text-indigo-300 transition-colors mb-1">
                                                    <?php echo htmlspecialchars($activity['nama_tugas']); ?>
                                                </h4>
                                                <span class="text-[10px] text-slate-500 bg-slate-900/50 px-2 py-1 rounded w-fit">
                                                    <i class="fa-regular fa-clock mr-1"></i>
                                                    <?php echo time_ago($activity['submission_date']); ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="ml-4 text-sm text-slate-500 italic">
                                        Belum ada aktivitas terbaru.
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="h-8 -mt-8 bg-gradient-to-t from-slate-800 to-transparent relative z-10 pointer-events-none"></div>
                        </div>
                    </div>

                </div>

            </div>
        </main>
    </div>

</body>
</html>