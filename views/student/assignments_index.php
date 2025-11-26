<?php 
// views/student/assignments_index.php
$active_page = 'assignments';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Tugas Saya'; ?> - LMS Mahasiswa</title>
    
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
                        <h1 class="text-3xl font-extrabold text-white tracking-tight">Tugas Saya</h1>
                        <p class="text-slate-400 mt-1 flex items-center gap-2">
                            <span class="bg-indigo-500/10 text-indigo-400 px-2 py-0.5 rounded text-xs font-semibold border border-indigo-500/20">
                                <?php echo !empty($assignments) ? count($assignments) : 0; ?> Total
                            </span>
                            Daftar semua tugas dan tenggat waktu Anda.
                        </p>
                    </div>
                </div>

                <?php if(isset($_GET['status'])): ?>
                    <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 shadow-lg backdrop-blur-md animate-fade-up 
                        <?php echo $_GET['status'] == 'submitted' ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-rose-500/10 border-rose-500/20 text-rose-400'; ?>">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 
                            <?php echo $_GET['status'] == 'submitted' ? 'bg-emerald-500/20' : 'bg-rose-500/20'; ?>">
                            <i class="fa-solid <?php echo $_GET['status'] == 'submitted' ? 'fa-check' : 'fa-xmark'; ?>"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">Status Pengumpulan</p>
                            <p class="text-xs opacity-90"><?php echo $_GET['status'] == 'submitted' ? 'Tugas berhasil dikumpulkan tepat waktu.' : 'Gagal mengumpulkan tugas. Silakan coba lagi.'; ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
                    
                    <div class="grid grid-cols-12 gap-4 px-6 py-4 bg-slate-900/50 border-b border-slate-700 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <div class="col-span-4">Detail Tugas</div>
                        <div class="col-span-3">Deadline</div>
                        <div class="col-span-2 text-center">Status</div>
                        <div class="col-span-1 text-center">Nilai</div>
                        <div class="col-span-2 text-right">Aksi</div>
                    </div>

                    <div class="divide-y divide-slate-700/50">
                        <?php if (!empty($assignments)): ?>
                            <?php foreach ($assignments as $row): 
                                // Logic Status & Styling
                                $isGraded = $row['grade'] !== null;
                                $isSubmitted = $row['status'] == 'Submitted';
                                
                                $statusClass = 'bg-amber-500/10 text-amber-400 border-amber-500/20';
                                $statusText = 'Belum Dikumpul';
                                $statusIcon = 'fa-clock';

                                if ($isGraded) {
                                    $statusClass = 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20';
                                    $statusText = 'Dinilai';
                                    $statusIcon = 'fa-star';
                                } elseif ($isSubmitted) {
                                    $statusClass = 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20';
                                    $statusText = 'Terkirim';
                                    $statusIcon = 'fa-check-circle';
                                }
                            ?>
                            <div class="grid grid-cols-12 gap-4 px-6 py-5 items-center hover:bg-slate-700/30 transition-colors group">
                                
                                <div class="col-span-4">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-slate-700 to-slate-800 border border-slate-600 flex items-center justify-center text-slate-400 group-hover:border-indigo-500/50 group-hover:text-indigo-400 transition-all">
                                            <i class="fa-solid fa-book-open"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-white text-sm group-hover:text-indigo-300 transition-colors">
                                                <?php echo htmlspecialchars($row['nama_tugas']); ?>
                                            </h3>
                                            <p class="text-xs text-slate-500 mt-0.5">
                                                <?php echo htmlspecialchars($row['nama_course']); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-span-3">
                                    <div class="flex items-center gap-2 text-sm text-slate-300">
                                        <i class="fa-regular fa-calendar text-slate-500"></i>
                                        <?php echo date('d M Y', strtotime($row['deadline'])); ?>
                                    </div>
                                </div>

                                <div class="col-span-2 flex justify-center">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold border uppercase tracking-wide <?php echo $statusClass; ?>">
                                        <i class="fa-solid <?php echo $statusIcon; ?>"></i>
                                        <?php echo $statusText; ?>
                                    </span>
                                </div>

                                <div class="col-span-1 text-center">
                                    <?php if ($row['grade'] !== null): ?>
                                        <span class="text-lg font-bold text-white"><?php echo $row['grade']; ?></span>
                                    <?php else: ?>
                                        <span class="text-slate-600 font-mono text-sm">-</span>
                                    <?php endif; ?>
                                </div>

                                <div class="col-span-2 text-right">
                                    <?php if (!$isSubmitted && !$isGraded): ?>
                                        <form action="/assignments/submit" method="POST">
                                            <input type="hidden" name="assignment_id" value="<?php echo $row['assignment_id']; ?>">
                                            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold rounded-lg shadow-lg shadow-indigo-500/30 transition-all hover:-translate-y-0.5 group/btn">
                                                <i class="fa-solid fa-upload mr-2 group-hover/btn:animate-bounce"></i>
                                                Submit
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button disabled class="inline-flex items-center justify-center px-4 py-2 bg-slate-800 text-slate-500 border border-slate-700 text-xs font-bold rounded-lg cursor-not-allowed opacity-70">
                                            <i class="fa-solid fa-lock mr-2"></i>
                                            Selesai
                                        </button>
                                    <?php endif; ?>
                                </div>

                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="flex flex-col items-center justify-center py-16 text-center">
                                <div class="w-16 h-16 bg-slate-700/50 rounded-full flex items-center justify-center mb-4">
                                    <i class="fa-solid fa-mug-hot text-3xl text-slate-500"></i>
                                </div>
                                <h3 class="text-lg font-bold text-white mb-1">Tidak Ada Tugas Aktif</h3>
                                <p class="text-slate-400 text-sm max-w-xs mx-auto">
                                    Anda bisa bersantai! Belum ada tugas baru yang diberikan oleh dosen Anda saat ini.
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