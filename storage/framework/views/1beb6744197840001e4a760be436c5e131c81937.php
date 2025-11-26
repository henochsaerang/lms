<?php 
// views/dosen/attendance_index.php
$active_page = 'dosen_attendance';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Kehadiran'; ?> - LMS Dosen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; /* Dark Background */ }
        
        /* Animation Entry */
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }

        /* Custom Scrollbar for Table */
        .table-container::-webkit-scrollbar { height: 6px; }
        .table-container::-webkit-scrollbar-track { background: #1e293b; }
        .table-container::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        
        /* Fix Date Picker Icon Color */
        ::-webkit-calendar-picker-indicator { filter: invert(1); opacity: 0.6; }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php require_once '../views/layouts/sidebar_dosen.php'; ?>

        <main class="flex-1 ml-[300px] p-8 transition-all duration-300">
            
            <div class="max-w-6xl mx-auto animate-fade-up">
                
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                    <div>
                        <h1 class="text-3xl font-bold text-white tracking-tight">Rekap Kehadiran</h1>
                        <p class="text-slate-400 mt-1 flex items-center gap-2">
                            <i class="fa-solid fa-book-open text-indigo-400"></i>
                            <span class="font-medium text-indigo-300 bg-indigo-500/10 border border-indigo-500/20 px-2 py-0.5 rounded text-sm">
                                <?php echo htmlspecialchars($course['nama_course']); ?>
                            </span>
                        </p>
                    </div>
                    
                    <form method="GET" action="<?= route('dosen.attendance', ['course_id' => $course['id']]) ?>" 
                          class="flex items-center bg-slate-800 p-1.5 rounded-xl shadow-lg border border-slate-700">
                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                        
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fa-regular fa-calendar text-slate-400"></i>
                            </div>
                            <input type="date" id="session_date" name="session_date" 
                                   value="<?php echo htmlspecialchars($sessionDate); ?>" 
                                   class="pl-10 pr-3 py-2 bg-transparent border-none text-sm font-medium text-white focus:ring-0 cursor-pointer outline-none placeholder-slate-400" required>
                        </div>
                        <button type="submit" class="ml-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold uppercase tracking-wider rounded-lg transition-colors shadow-lg shadow-indigo-500/20">
                            Filter
                        </button>
                    </form>
                </div>

                <?php if(isset($_GET['status'])): ?>
                    <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 shadow-sm animate-fade-up 
                        <?php echo $_GET['status'] == 'success' ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-rose-500/10 border-rose-500/20 text-rose-400'; ?>">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 
                            <?php echo $_GET['status'] == 'success' ? 'bg-emerald-500/20' : 'bg-rose-500/20'; ?>">
                            <i class="fa-solid <?php echo $_GET['status'] == 'success' ? 'fa-check' : 'fa-xmark'; ?>"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">Notifikasi Sistem</p>
                            <p class="text-xs opacity-90"><?php echo $_GET['status'] == 'success' ? 'Data kehadiran berhasil disimpan.' : 'Terjadi kesalahan saat menyimpan data.'; ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="bg-slate-800 border border-slate-700 rounded-2xl shadow-xl shadow-black/20 overflow-hidden">
                    
                    <div class="px-6 py-5 border-b border-slate-700 flex justify-between items-center bg-slate-900/50">
                        <h2 class="font-semibold text-white flex items-center gap-2">
                            <i class="fa-solid fa-list-check text-slate-400"></i>
                            Input Presensi
                        </h2>
                        <span class="text-xs font-medium text-slate-300 bg-slate-700 border border-slate-600 px-3 py-1 rounded-full shadow-sm">
                            <?php echo date('d F Y', strtotime($sessionDate)); ?>
                        </span>
                    </div>

                    <form action="<?= route('dosen.attendance.save') ?>" method="POST">
                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                        <input type="hidden" name="session_date" value="<?php echo $sessionDate; ?>">
                        
                        <div class="overflow-x-auto table-container">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-900/80 text-slate-400 text-xs uppercase tracking-wider font-semibold border-b border-slate-700">
                                        <th class="px-6 py-4 w-1/3">Mahasiswa</th>
                                        <th class="px-4 py-4 text-center">Hadir</th>
                                        <th class="px-4 py-4 text-center">Izin</th>
                                        <th class="px-4 py-4 text-center">Sakit</th>
                                        <th class="px-4 py-4 text-center">Alpa</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-700/50">
                                    <?php foreach ($students as $student): 
                                        $current_status = array_key_exists($student['id'], $attendanceRecords) ? $attendanceRecords[$student['id']] : 'Alpa'; 
                                        $initial = strtoupper(substr($student['nama'], 0, 1));
                                    ?>
                                    <tr class="hover:bg-slate-700/30 transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-500 to-slate-600 flex items-center justify-center text-white font-bold text-sm shadow-lg">
                                                    <?= $initial ?>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-slate-200 text-sm"><?php echo htmlspecialchars($student['nama']); ?></p>
                                                    <p class="text-xs text-slate-500">ID: #<?php echo $student['id']; ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <?php 
                                        $statuses = [
                                            'Hadir' => ['color' => 'emerald', 'icon' => 'fa-check'], 
                                            'Izin' => ['color' => 'blue', 'icon' => 'fa-envelope'], 
                                            'Sakit' => ['color' => 'amber', 'icon' => 'fa-hospital'], 
                                            'Alpa' => ['color' => 'rose', 'icon' => 'fa-xmark']
                                        ];
                                        foreach ($statuses as $val => $style): 
                                            $isChecked = ($current_status == $val);
                                            $color = $style['color'];
                                        ?>
                                        <td class="px-2 py-4 text-center">
                                            <label class="relative cursor-pointer block">
                                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" value="<?= $val ?>" class="peer sr-only" <?= $isChecked ? 'checked' : '' ?>>
                                                
                                                <div class="w-10 h-10 mx-auto rounded-lg border-2 border-slate-600 bg-slate-800 text-slate-500 flex items-center justify-center transition-all duration-200 hover:border-<?= $color ?>-400 hover:bg-<?= $color ?>-500/10 peer-checked:hidden">
                                                    <span class="text-[10px] font-bold"><?= substr($val, 0, 1) ?></span>
                                                </div>

                                                <div class="hidden peer-checked:flex w-10 h-10 mx-auto rounded-lg bg-<?= $color ?>-500 border-2 border-<?= $color ?>-400 text-white items-center justify-center shadow-[0_0_15px_rgba(var(--color-<?= $color ?>-500),0.4)] transform scale-110 transition-all duration-200">
                                                    <i class="fa-solid <?= $style['icon'] ?> text-sm"></i>
                                                </div>
                                            </label>
                                        </td>
                                        <?php endforeach; ?>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-6 py-6 bg-slate-900/50 border-t border-slate-700 flex justify-end">
                            <button type="submit" class="group relative inline-flex h-12 items-center justify-center overflow-hidden rounded-xl bg-indigo-600 px-8 font-medium text-white shadow-lg shadow-indigo-500/30 transition-all duration-300 hover:bg-indigo-500 hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 ring-offset-slate-900">
                                <span class="mr-2">Simpan Perubahan</span>
                                <i class="fa-solid fa-floppy-disk group-hover:animate-bounce"></i>
                                <div class="absolute inset-0 -z-10 bg-gradient-to-r from-indigo-600 to-violet-600 opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                            </button>
                        </div>
                    </form>
                </div>
                
                <p class="text-center text-slate-500 text-xs mt-8 pb-4">
                    &copy; <?= date('Y') ?> Learning Management System. All rights reserved.
                </p>

            </div>
        </main>
    </div>

</body>
</html>