<?php 
// views/student/grades_index.php
$active_page = 'grades';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Nilai Saya'; ?> - LMS Mahasiswa</title>
    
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
        
        <?php require_once '../views/layouts/sidebar_mahasiswa.php'; ?>
        
        <main class="flex-1 ml-[300px] p-8 transition-all duration-300">
            <div class="max-w-6xl mx-auto animate-fade-up">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                    <div>
                        <h1 class="text-3xl font-extrabold text-white tracking-tight">Transkrip Nilai</h1>
                        <p class="text-slate-400 mt-1 flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap text-emerald-400"></i>
                            Rekapitulasi hasil belajar dan evaluasi.
                        </p>
                    </div>
                    
                    <div class="flex items-center gap-4 bg-slate-800 p-2 rounded-xl border border-slate-700">
                        <div class="px-4 border-r border-slate-700">
                            <span class="block text-[10px] uppercase text-slate-500 font-bold tracking-wider">Total Dinilai</span>
                            <span class="text-lg font-bold text-white">
                                <?php 
                                    $graded_count = 0;
                                    if(!empty($grades)) {
                                        foreach($grades as $g) { if(isset($g['grade'])) $graded_count++; }
                                    }
                                    echo $graded_count;
                                ?>
                            </span>
                        </div>
                        <div class="px-2">
                            <span class="block text-[10px] uppercase text-slate-500 font-bold tracking-wider">Rata-rata</span>
                            <span class="text-lg font-bold text-emerald-400">
                                <?php 
                                    $total_score = 0;
                                    if($graded_count > 0) {
                                        foreach($grades as $g) { $total_score += (float)$g['grade']; }
                                        echo number_format($total_score / $graded_count, 1);
                                    } else {
                                        echo "-";
                                    }
                                ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl relative">
                    
                    <div class="h-1 w-full bg-gradient-to-r from-emerald-500 to-teal-500"></div>

                    <div class="grid grid-cols-12 gap-4 px-6 py-4 bg-slate-900/50 border-b border-slate-700 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <div class="col-span-4">Mata Kuliah</div>
                        <div class="col-span-4">Tugas</div>
                        <div class="col-span-1 text-center">Nilai</div>
                        <div class="col-span-3">Feedback Dosen</div>
                    </div>

                    <div class="divide-y divide-slate-700/50">
                        <?php if (!empty($grades)): ?>
                            <?php foreach ($grades as $row): 
                                // Logic pewarnaan nilai
                                $grade = $row['grade'];
                                $badgeClass = 'bg-slate-700 text-slate-400 border-slate-600'; // Default Belum Dinilai
                                
                                if (isset($grade)) {
                                    if ($grade >= 85) {
                                        $badgeClass = 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 shadow-[0_0_10px_rgba(16,185,129,0.2)]';
                                    } elseif ($grade >= 70) {
                                        $badgeClass = 'bg-blue-500/10 text-blue-400 border-blue-500/20';
                                    } else {
                                        $badgeClass = 'bg-amber-500/10 text-amber-400 border-amber-500/20';
                                    }
                                }
                            ?>
                            <div class="grid grid-cols-12 gap-4 px-6 py-5 items-center hover:bg-slate-700/30 transition-colors group">
                                
                                <div class="col-span-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-slate-700 flex items-center justify-center text-slate-400 group-hover:bg-indigo-500 group-hover:text-white transition-colors">
                                            <i class="fa-solid fa-book-bookmark text-xs"></i>
                                        </div>
                                        <span class="font-semibold text-white text-sm group-hover:text-indigo-300 transition-colors">
                                            <?php echo htmlspecialchars($row['nama_course']); ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-span-4">
                                    <span class="text-sm text-slate-400">
                                        <?php echo htmlspecialchars($row['nama_tugas']); ?>
                                    </span>
                                </div>

                                <div class="col-span-1 flex justify-center">
                                    <span class="inline-flex items-center justify-center w-12 h-8 rounded-lg text-sm font-bold border <?php echo $badgeClass; ?>">
                                        <?php echo $grade ?? '-'; ?>
                                    </span>
                                </div>

                                <div class="col-span-3">
                                    <?php if (!empty($row['feedback'])): ?>
                                        <div class="flex items-start gap-2 bg-slate-900/50 p-2 rounded-lg border border-slate-700/50">
                                            <i class="fa-regular fa-comment-dots text-indigo-400 mt-1 text-xs"></i>
                                            <p class="text-xs text-slate-300 leading-relaxed italic">
                                                "<?php echo htmlspecialchars($row['feedback']); ?>"
                                            </p>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-xs text-slate-600 italic pl-2">Tidak ada catatan</span>
                                    <?php endif; ?>
                                </div>

                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            
                            <div class="flex flex-col items-center justify-center py-16 text-center">
                                <div class="w-16 h-16 bg-slate-700/50 rounded-full flex items-center justify-center mb-4 border border-slate-600">
                                    <i class="fa-solid fa-chart-simple text-3xl text-slate-500"></i>
                                </div>
                                <h3 class="text-lg font-bold text-white mb-1">Belum Ada Nilai</h3>
                                <p class="text-slate-400 text-sm max-w-xs mx-auto">
                                    Hasil penilaian tugas Anda akan muncul di sini setelah diperiksa oleh dosen.
                                </p>
                            </div>

                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>