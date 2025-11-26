<?php 
// views/student/courses.php
$active_page = 'courses';

// Variasi warna gradasi untuk header kartu agar lebih hidup
$gradients = [
    'from-indigo-600 to-blue-600',
    'from-emerald-600 to-teal-600',
    'from-rose-600 to-orange-600',
    'from-violet-600 to-purple-600',
    'from-amber-500 to-orange-500'
];
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Katalog Kursus'; ?> - LMS Mahasiswa</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        .delay-100 { animation-delay: 100ms; }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php require_once '../views/layouts/sidebar_mahasiswa.php'; ?>
        
        <main class="flex-1 ml-[300px] p-8 transition-all duration-300">
            <div class="max-w-7xl mx-auto animate-fade-up">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <div>
                        <h1 class="text-3xl font-extrabold text-white tracking-tight">Katalog Kursus</h1>
                        <p class="text-slate-400 mt-1 flex items-center gap-2">
                            <i class="fa-solid fa-compass text-indigo-400"></i>
                            Jelajahi dan daftar mata kuliah baru.
                        </p>
                    </div>
                    
                    <div class="relative w-full md:w-64">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fa-solid fa-search text-slate-500"></i>
                        </span>
                        <input type="text" class="w-full bg-slate-800 border border-slate-700 text-slate-200 text-sm rounded-xl focus:ring-indigo-500 focus:border-indigo-500 block pl-10 p-2.5 placeholder-slate-500" placeholder="Cari kursus...">
                    </div>
                </div>

                <?php if (isset($_GET['status'])): ?>
                    <div class="mb-8 animate-fade-up">
                        <?php if ($_GET['status'] == 'success'): ?>
                            <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 rounded-xl flex items-center gap-3 text-emerald-400 shadow-lg">
                                <i class="fa-solid fa-circle-check text-xl"></i>
                                <div>
                                    <p class="font-bold text-sm">Berhasil Mendaftar!</p>
                                    <p class="text-xs opacity-80">Anda telah resmi tergabung dalam kelas ini.</p>
                                </div>
                            </div>
                        <?php elseif ($_GET['status'] == 'enrolled'): ?>
                            <div class="p-4 bg-amber-500/10 border border-amber-500/20 rounded-xl flex items-center gap-3 text-amber-400 shadow-lg">
                                <i class="fa-solid fa-circle-info text-xl"></i>
                                <div>
                                    <p class="font-bold text-sm">Sudah Terdaftar</p>
                                    <p class="text-xs opacity-80">Anda sudah mengambil kursus ini sebelumnya.</p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="p-4 bg-rose-500/10 border border-rose-500/20 rounded-xl flex items-center gap-3 text-rose-400 shadow-lg">
                                <i class="fa-solid fa-circle-exclamation text-xl"></i>
                                <div>
                                    <p class="font-bold text-sm">Gagal Mendaftar</p>
                                    <p class="text-xs opacity-80">Terjadi kesalahan sistem. Silakan coba lagi.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($all_courses)): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fade-up delay-100">
                        
                        <?php 
                        $i = 0;
                        foreach ($all_courses as $course): 
                            $is_enrolled = in_array($course['id'], $enrolled_ids);
                            $gradientClass = $gradients[$i % count($gradients)];
                            $i++;
                        ?>
                        
                        <div class="group relative flex flex-col bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden hover:shadow-2xl hover:shadow-indigo-500/10 hover:-translate-y-1 transition-all duration-300">
                            
                            <div class="h-32 bg-gradient-to-r <?php echo $gradientClass; ?> relative overflow-hidden">
                                <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
                                <div class="absolute bottom-0 left-0 w-full h-16 bg-gradient-to-t from-slate-800 to-transparent"></div>
                                
                                <div class="absolute top-4 right-4 bg-black/20 backdrop-blur-md text-white/90 text-[10px] font-bold px-2 py-1 rounded border border-white/10">
                                    CODE: <?php echo $course['id']; ?>
                                </div>
                            </div>

                            <div class="p-6 pt-0 flex-1 flex flex-col relative z-10">
                                
                                <div class="w-14 h-14 -mt-7 mb-4 rounded-xl bg-slate-800 border-2 border-slate-700 flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <span class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-br <?php echo $gradientClass; ?>">
                                        <?php echo substr($course['nama_course'], 0, 1); ?>
                                    </span>
                                </div>

                                <h3 class="text-lg font-bold text-white mb-2 line-clamp-2 leading-tight group-hover:text-indigo-400 transition-colors">
                                    <?php echo htmlspecialchars($course['nama_course']); ?>
                                </h3>
                                
                                <div class="flex items-center gap-2 mb-6">
                                    <div class="w-6 h-6 rounded-full bg-slate-700 flex items-center justify-center text-xs text-slate-400">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <p class="text-sm text-slate-400 font-medium">
                                        <?php echo htmlspecialchars($course['nama_dosen']); ?>
                                    </p>
                                </div>

                                <div class="mt-auto pt-4 border-t border-slate-700/50">
                                    <?php if ($is_enrolled): ?>
                                        <button disabled class="w-full flex items-center justify-center gap-2 py-2.5 bg-emerald-500/10 border border-emerald-500/20 rounded-xl text-emerald-400 text-sm font-bold cursor-not-allowed opacity-80">
                                            <i class="fa-solid fa-check"></i>
                                            Sudah Terdaftar
                                        </button>
                                    <?php else: ?>
                                        <form action="/courses/enroll" method="POST">
                                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition-all hover:scale-[1.02] active:scale-95">
                                                Enroll Now
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                    </div>
                <?php else: ?>
                    
                    <div class="flex flex-col items-center justify-center py-20 text-center animate-fade-up">
                        <div class="w-24 h-24 bg-slate-800 rounded-full flex items-center justify-center mb-6 shadow-xl border border-slate-700">
                            <i class="fa-solid fa-box-open text-4xl text-slate-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-2">Tidak Ada Kursus Tersedia</h3>
                        <p class="text-slate-400 max-w-md mx-auto">
                            Saat ini belum ada mata kuliah baru yang dibuka untuk pendaftaran. Silakan cek kembali nanti.
                        </p>
                    </div>

                <?php endif; ?>

            </div>
        </main>
    </div>

</body>
</html>