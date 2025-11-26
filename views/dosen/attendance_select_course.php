<?php 
// views/dosen/attendance_select_course.php
$active_page = 'dosen_attendance';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Pilih Kelas'; ?> - LMS Dosen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php require_once '../views/layouts/sidebar_dosen.php'; ?>
        
        <main class="flex-1 ml-[300px] p-8 transition-all duration-300 flex flex-col justify-center min-h-screen">
            
            <div class="max-w-5xl mx-auto w-full animate-fade-up">
                
                <div class="text-center mb-10">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-500/10 text-indigo-400 mb-4 border border-indigo-500/20 shadow-[0_0_30px_rgba(99,102,241,0.2)]">
                        <i class="fa-solid fa-clipboard-user text-3xl"></i>
                    </div>
                    <h1 class="text-3xl font-extrabold text-white tracking-tight mb-2">Kelola Kehadiran</h1>
                    <p class="text-slate-400 max-w-lg mx-auto">
                        Pilih mata kuliah di bawah ini untuk memulai pencatatan presensi atau melihat rekap kehadiran mahasiswa.
                    </p>
                </div>

                <?php if (!empty($courses)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($courses as $index => $course): ?>
                            <a href="<?= route('dosen.attendance', ['course_id' => $course['id']]) ?>" 
                               class="group relative flex flex-col p-6 bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden hover:border-indigo-500/50 hover:shadow-[0_0_30px_rgba(99,102,241,0.15)] hover:-translate-y-1 transition-all duration-300 animate-fade-up"
                               style="animation-delay: <?php echo ($index * 100); ?>ms;">
                                
                                <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/5 to-purple-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                
                                <div class="relative z-10 flex items-start justify-between">
                                    <div class="w-10 h-10 rounded-lg bg-slate-700/50 text-slate-400 flex items-center justify-center group-hover:bg-indigo-500 group-hover:text-white transition-colors duration-300">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                    </div>
                                    <div class="w-8 h-8 rounded-full border border-slate-600 flex items-center justify-center text-slate-500 group-hover:border-indigo-500 group-hover:text-indigo-400 transition-colors">
                                        <i class="fa-solid fa-arrow-right text-xs -rotate-45 group-hover:rotate-0 transition-transform duration-300"></i>
                                    </div>
                                </div>

                                <div class="relative z-10 mt-6">
                                    <h3 class="text-lg font-bold text-white group-hover:text-indigo-300 transition-colors line-clamp-2">
                                        <?php echo htmlspecialchars($course['nama_course']); ?>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-2 font-mono">
                                        ID: #<?php echo $course['id']; ?>
                                    </p>
                                </div>
                                
                                <div class="absolute bottom-0 left-0 h-1 w-0 bg-indigo-500 group-hover:w-full transition-all duration-500 ease-out"></div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center py-16 bg-slate-800/50 rounded-3xl border border-dashed border-slate-700 animate-fade-up delay-100">
                        <div class="w-20 h-20 bg-slate-700/30 rounded-full flex items-center justify-center mb-4">
                            <i class="fa-solid fa-folder-open text-3xl text-slate-500"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Belum Ada Kursus</h3>
                        <p class="text-slate-400 text-center max-w-sm mb-6">
                            Anda belum memiliki kursus aktif untuk dikelola. Silakan buat kursus terlebih dahulu.
                        </p>
                        <a href="<?= route('dosen.courses.create') ?>" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/25 transition-all hover:scale-105">
                            <i class="fa-solid fa-plus mr-2"></i> Buat Kursus
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </main>
    </div>
</body>
</html>