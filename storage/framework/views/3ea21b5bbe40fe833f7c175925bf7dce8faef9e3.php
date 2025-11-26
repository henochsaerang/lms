<?php 
// views/dosen/courses_manage.php
$active_page = 'dosen_courses';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Manage Course'; ?> - LMS Dosen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        
        /* Custom Scrollbar for Student List */
        .student-list::-webkit-scrollbar { width: 4px; }
        .student-list::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]" x-data="{ showModal: false }">

    <div class="flex min-h-screen">
        
        <?php require_once '../views/layouts/sidebar_dosen.php'; ?>
        
        <main class="flex-1 ml-[300px] p-8 transition-all duration-300">
            <div class="max-w-7xl mx-auto animate-fade-up">

                <div class="flex flex-col gap-1 mb-8">
                    <a href="<?= route('dosen.courses') ?>" class="text-xs font-medium text-slate-500 hover:text-indigo-400 transition-colors w-fit flex items-center gap-1">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-400">
                                <?php echo htmlspecialchars($course['nama_course']); ?>
                            </h1>
                            <p class="text-slate-400 text-sm mt-1">
                                Kode Kursus: <span class="font-mono text-indigo-400">#<?php echo $course['id']; ?></span>
                            </p>
                        </div>
                        <div class="flex gap-3">
                             <button @click="showModal = true" class="group relative px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow-lg shadow-indigo-500/30 transition-all hover:-translate-y-0.5">
                                <i class="fa-solid fa-plus mr-2"></i> Tambah Tugas
                            </button>
                        </div>
                    </div>
                </div>

                <?php if(isset($_GET['status'])): ?>
                    <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 shadow-sm animate-fade-up 
                        <?php echo $_GET['status'] == 'assignment_created' ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-rose-500/10 border-rose-500/20 text-rose-400'; ?>">
                        <i class="fa-solid <?php echo $_GET['status'] == 'assignment_created' ? 'fa-check-circle' : 'fa-triangle-exclamation'; ?> text-xl"></i>
                        <div>
                            <p class="font-semibold text-sm">System Notification</p>
                            <p class="text-xs opacity-90"><?php echo $_GET['status'] == 'assignment_created' ? 'Tugas baru berhasil ditambahkan.' : 'Gagal menambahkan tugas. Silakan coba lagi.'; ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 space-y-8">
                        
                        <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-xl">
                            <div class="px-6 py-5 border-b border-slate-700 flex justify-between items-center bg-slate-900/30">
                                <h3 class="font-bold text-white flex items-center gap-2">
                                    <i class="fa-solid fa-list-check text-indigo-400"></i> Daftar Tugas
                                </h3>
                                <span class="text-xs bg-slate-700 text-slate-300 px-2 py-1 rounded-md"><?php echo !empty($assignments) ? count($assignments) : 0; ?> Tasks</span>
                            </div>
                            
                            <div class="p-2">
                                <?php if(!empty($assignments)): ?>
                                    <div class="space-y-1">
                                        <?php foreach($assignments as $assignment): ?>
                                            <div class="group flex items-center justify-between p-4 rounded-xl hover:bg-slate-700/50 transition-all duration-200 border border-transparent hover:border-slate-600">
                                                <div class="flex items-center gap-4">
                                                    <div class="w-10 h-10 rounded-lg bg-indigo-500/10 text-indigo-400 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                                        <i class="fa-solid fa-file-pen"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="font-semibold text-slate-200 group-hover:text-white transition-colors">
                                                            <?php echo htmlspecialchars($assignment['nama_tugas']); ?>
                                                        </h4>
                                                        <p class="text-xs text-slate-500">Assignment ID: <?php echo $assignment['id']; ?></p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <div class="text-xs font-bold text-amber-400 bg-amber-400/10 px-2 py-1 rounded-lg mb-1 inline-flex items-center gap-1">
                                                        <i class="fa-regular fa-clock"></i>
                                                        <?php echo date('d M Y', strtotime($assignment['deadline'])); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-12">
                                        <div class="w-16 h-16 bg-slate-700/50 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <i class="fa-solid fa-clipboard-question text-slate-500 text-2xl"></i>
                                        </div>
                                        <p class="text-slate-400 font-medium">Belum ada tugas.</p>
                                        <p class="text-slate-500 text-sm">Klik tombol tambah untuk membuat tugas baru.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-xl">
                            <div class="px-6 py-5 border-b border-slate-700 flex justify-between items-center bg-slate-900/30">
                                <h3 class="font-bold text-white flex items-center gap-2">
                                    <i class="fa-solid fa-users text-emerald-400"></i> Mahasiswa Terdaftar
                                </h3>
                                <span class="text-xs bg-slate-700 text-slate-300 px-2 py-1 rounded-md"><?php echo count($students); ?> Students</span>
                            </div>
                            
                            <div class="max-h-[300px] overflow-y-auto student-list p-2">
                                <?php if(!empty($students)): ?>
                                    <table class="w-full text-left border-collapse">
                                        <thead class="bg-slate-900/50 text-xs uppercase text-slate-500 font-semibold sticky top-0">
                                            <tr>
                                                <th class="px-4 py-3 rounded-l-lg">Mahasiswa</th>
                                                <th class="px-4 py-3 rounded-r-lg">Kontak</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-700/50">
                                            <?php foreach($students as $student): 
                                                $initials = strtoupper(substr($student['nama'], 0, 2));
                                            ?>
                                                <tr class="hover:bg-slate-700/30 transition-colors">
                                                    <td class="px-4 py-3">
                                                        <div class="flex items-center gap-3">
                                                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-500 to-teal-600 text-white text-xs font-bold flex items-center justify-center shadow-lg">
                                                                <?= $initials ?>
                                                            </div>
                                                            <span class="font-medium text-slate-300 text-sm"><?php echo htmlspecialchars($student['nama']); ?></span>
                                                        </div>
                                                    </td>
                                                    <td class="px-4 py-3 text-sm text-slate-400">
                                                        <?php echo htmlspecialchars($student['email']); ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <div class="p-8 text-center text-slate-500">
                                        Belum ada mahasiswa yang mendaftar di kursus ini.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>

                    <div class="space-y-6">
                        
                        <div class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700 rounded-2xl p-6 shadow-xl relative overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-full blur-3xl -mr-10 -mt-10"></div>
                            
                            <h3 class="font-bold text-white mb-4 relative z-10">Aksi Cepat</h3>
                            
                            <div class="space-y-3 relative z-10">
                                <a href="<?= route('dosen.grading', ['course_id' => $course['id']]) ?>" class="flex items-center p-3 rounded-xl bg-slate-700/50 hover:bg-amber-500/10 border border-slate-600 hover:border-amber-500/50 group transition-all duration-200">
                                    <div class="w-10 h-10 rounded-lg bg-amber-500/20 text-amber-400 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                                        <i class="fa-solid fa-marker"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-semibold text-sm text-slate-200 group-hover:text-amber-300">Penilaian Tugas</p>
                                        <p class="text-[10px] text-slate-500">Input nilai mahasiswa</p>
                                    </div>
                                </a>

                                <a href="<?= route('dosen.attendance', ['course_id' => $course['id']]) ?>" class="flex items-center p-3 rounded-xl bg-slate-700/50 hover:bg-cyan-500/10 border border-slate-600 hover:border-cyan-500/50 group transition-all duration-200">
                                    <div class="w-10 h-10 rounded-lg bg-cyan-500/20 text-cyan-400 flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-semibold text-sm text-slate-200 group-hover:text-cyan-300">Kelola Kehadiran</p>
                                        <p class="text-[10px] text-slate-500">Rekap presensi kelas</p>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6">
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-4">Statistik Singkat</h4>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-slate-900/50 p-3 rounded-xl border border-slate-700/50 text-center">
                                    <span class="block text-2xl font-bold text-white"><?php echo !empty($assignments) ? count($assignments) : 0; ?></span>
                                    <span class="text-[10px] text-slate-500">Total Tugas</span>
                                </div>
                                <div class="bg-slate-900/50 p-3 rounded-xl border border-slate-700/50 text-center">
                                    <span class="block text-2xl font-bold text-white"><?php echo count($students); ?></span>
                                    <span class="text-[10px] text-slate-500">Mahasiswa</span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </main>
    </div>

    <div x-show="showModal" x-cloak 
         class="fixed inset-0 z-[60] overflow-y-auto" 
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <div x-show="showModal" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm transition-opacity" 
             @click="showModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="showModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-2xl bg-slate-800 border border-slate-700 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="bg-slate-800 px-4 pb-4 pt-5 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-indigo-500/10 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fa-solid fa-pen-to-square text-indigo-400"></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg font-semibold leading-6 text-white" id="modal-title">Tambah Tugas Baru</h3>
                            <div class="mt-2">
                                <p class="text-sm text-slate-400">Buat tugas baru untuk kursus ini. Tentukan tenggat waktu pengumpulan.</p>
                                
                                <form action="<?= route('dosen.assignments.store') ?>" method="POST" class="mt-4 space-y-4">
                                    <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                    
                                    <div>
                                        <label class="block text-xs font-medium text-slate-400 mb-1">Nama Tugas</label>
                                        <input type="text" name="nama_tugas" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 placeholder-slate-600" placeholder="Contoh: Tugas Pendahuluan 1">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-xs font-medium text-slate-400 mb-1">Deadline</label>
                                        <input type="date" name="deadline" required class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-white text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 [color-scheme:dark]">
                                    </div>

                                    <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse pt-4 border-t border-slate-700">
                                        <button type="submit" class="inline-flex w-full justify-center rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 sm:ml-3 sm:w-auto transition-colors">Simpan Tugas</button>
                                        <button type="button" @click="showModal = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-slate-700 px-3 py-2 text-sm font-semibold text-slate-300 shadow-sm ring-1 ring-inset ring-slate-600 hover:bg-slate-600 sm:mt-0 sm:w-auto transition-colors">Batal</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>