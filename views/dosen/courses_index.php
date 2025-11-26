<?php 
// views/dosen/courses_index.php
$active_page = 'dosen_courses';

// Array warna gradasi untuk variasi visual kartu
$gradients = [
    'from-blue-600 to-indigo-600',
    'from-emerald-500 to-teal-600',
    'from-orange-500 to-red-600',
    'from-violet-600 to-fuchsia-600',
    'from-cyan-500 to-blue-500'
];
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Kursus Saya'; ?> - LMS Dosen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        
        .animate-fade-up { animation: fadeUp 0.6s ease-out forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        
        /* Staggered Delay Helpers */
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

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 animate-fade-up">
                    <div>
                        <h1 class="text-3xl font-extrabold text-white tracking-tight">Kursus Anda</h1>
                        <p class="text-slate-400 mt-1 flex items-center gap-2">
                            <span class="bg-indigo-500/10 text-indigo-400 px-2 py-0.5 rounded text-xs font-semibold border border-indigo-500/20">
                                <?php echo !empty($courses) ? count($courses) : 0; ?> Active
                            </span>
                            Kelola materi dan modul pembelajaran.
                        </p>
                    </div>
                    
                    <a href="<?= route('dosen.courses.create') ?>" class="group relative inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white transition-all duration-200 bg-indigo-600 rounded-xl hover:bg-indigo-700 hover:shadow-lg hover:shadow-indigo-500/30 hover:-translate-y-0.5 focus:outline-none ring-offset-2 focus:ring-2 ring-indigo-500">
                        <i class="fa-solid fa-plus mr-2 group-hover:rotate-90 transition-transform"></i>
                        Buat Kursus Baru
                    </a>
                </div>

                <?php if(isset($_GET['status']) && $_GET['status'] == 'course_created'): ?>
                    <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-xl flex items-center gap-3 text-emerald-400 animate-fade-up">
                        <div class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">Berhasil!</p>
                            <p class="text-xs text-emerald-300/80">Kursus baru telah berhasil ditambahkan ke katalog.</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-white transition-colors">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($courses)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-up delay-100">
                        
                        <?php 
                        $i = 0;
                        foreach($courses as $course): 
                            // Pilih warna header berdasarkan urutan (cycling)
                            $gradientClass = $gradients[$i % count($gradients)];
                            $i++;
                        ?>
                        <div class="group relative flex flex-col bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden hover:shadow-2xl hover:shadow-indigo-500/10 hover:-translate-y-1 transition-all duration-300">
                            
                            <div class="h-24 bg-gradient-to-r <?php echo $gradientClass; ?> relative overflow-hidden">
                                <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                                <div class="absolute bottom-0 left-0 w-full h-12 bg-gradient-to-t from-slate-800 to-transparent"></div>
                                
                                <div class="absolute top-4 right-4 bg-black/20 backdrop-blur-md text-white/90 text-[10px] font-bold px-2 py-1 rounded">
                                    ID: #<?php echo $course['id']; ?>
                                </div>
                            </div>

                            <div class="p-6 pt-2 flex-1 flex flex-col">
                                <div class="w-12 h-12 -mt-8 mb-4 rounded-xl bg-slate-900 border-2 border-slate-700 flex items-center justify-center text-white shadow-lg relative z-10 group-hover:scale-110 transition-transform duration-300">
                                    <i class="fa-solid fa-graduation-cap text-lg"></i>
                                </div>

                                <h3 class="text-lg font-bold text-white mb-2 line-clamp-2 leading-tight group-hover:text-indigo-400 transition-colors">
                                    <?php echo htmlspecialchars($course['nama_course']); ?>
                                </h3>

                                <div class="mt-auto pt-4 border-t border-slate-700/50 flex items-center justify-between">
                                    <div class="flex items-center text-slate-400 text-xs font-medium bg-slate-900/50 px-2 py-1 rounded-md">
                                        <i class="fa-solid fa-layer-group text-indigo-500 mr-2"></i>
                                        <?php echo $course['jumlah_modul']; ?> Modul
                                    </div>
                                    
                                    <a href="<?= route('dosen.courses.manage', ['course_id' => $course['id']]) ?>" class="text-xs font-bold text-white bg-slate-700 hover:bg-white hover:text-slate-900 px-3 py-1.5 rounded-lg transition-all duration-200">
                                        Kelola
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <a href="<?= route('dosen.courses.create') ?>" class="group flex flex-col items-center justify-center min-h-[200px] border-2 border-dashed border-slate-700 rounded-2xl hover:border-indigo-500 hover:bg-slate-800/50 transition-all duration-300 cursor-pointer text-slate-500 hover:text-indigo-400">
                            <div class="w-12 h-12 rounded-full bg-slate-800 group-hover:bg-indigo-500/10 flex items-center justify-center mb-3 transition-colors">
                                <i class="fa-solid fa-plus text-xl"></i>
                            </div>
                            <span class="font-semibold text-sm">Buat Kursus Baru</span>
                        </a>

                    </div>
                <?php else: ?>
                    
                    <div class="flex flex-col items-center justify-center py-20 animate-fade-up delay-100">
                        <div class="relative mb-6">
                            <div class="absolute inset-0 bg-indigo-500/20 blur-3xl rounded-full"></div>
                            <i class="fa-solid fa-folder-open text-6xl text-slate-600 relative z-10"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Belum ada Kursus</h3>
                        <p class="text-slate-400 text-center max-w-md mb-8">
                            Anda belum membuat materi pembelajaran apapun. Mulai bagikan pengetahuan Anda dengan membuat kursus pertama.
                        </p>
                        <a href="<?= route('dosen.courses.create') ?>" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/25 transition-all hover:scale-105">
                            <i class="fa-solid fa-plus mr-2"></i> Buat Kursus Pertama
                        </a>
                    </div>

                <?php endif; ?>

            </div>
        </main>
    </div>
</body>
</html>