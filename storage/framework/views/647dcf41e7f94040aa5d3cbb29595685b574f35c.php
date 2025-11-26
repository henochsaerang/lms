<?php 
// views/dosen/grading_index.php
$active_page = 'dosen_grading';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Penilaian'; ?> - LMS Dosen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        
        /* Hide Number Spinners */
        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php require_once '../views/layouts/sidebar_dosen.php'; ?>
        
        <main class="flex-1 ml-[300px] p-8 transition-all duration-300">
            <div class="max-w-7xl mx-auto animate-fade-up">

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
                    <div>
                        <h1 class="text-3xl font-extrabold text-white tracking-tight">Gradebook</h1>
                        <p class="text-slate-400 mt-1 text-sm">
                            Kelola nilai dan berikan umpan balik kepada mahasiswa.
                        </p>
                    </div>
                    
                    <div class="flex gap-4">
                        <div class="px-4 py-2 bg-slate-800 rounded-xl border border-slate-700 shadow-lg">
                            <span class="block text-xs text-slate-500 uppercase font-bold tracking-wider">Total Submisi</span>
                            <span class="text-xl font-bold text-white"><?php echo !empty($submissions) ? count($submissions) : 0; ?></span>
                        </div>
                        <div class="px-4 py-2 bg-indigo-500/10 rounded-xl border border-indigo-500/20 shadow-lg">
                            <span class="block text-xs text-indigo-400 uppercase font-bold tracking-wider">Perlu Dinilai</span>
                            <span class="text-xl font-bold text-indigo-300">
                                <?php 
                                    $needs_grading = 0;
                                    if(!empty($submissions)){
                                        foreach($submissions as $s) { if($s['status'] == 'Submitted' && empty($s['grade'])) $needs_grading++; }
                                    }
                                    echo $needs_grading;
                                ?>
                            </span>
                        </div>
                    </div>
                </div>

                <?php if (isset($_GET['status'])): ?>
                    <div class="mb-6 p-4 rounded-xl border flex items-center gap-3 shadow-sm animate-fade-up 
                        <?php echo $_GET['status'] == 'success' ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-rose-500/10 border-rose-500/20 text-rose-400'; ?>">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 
                            <?php echo $_GET['status'] == 'success' ? 'bg-emerald-500/20' : 'bg-rose-500/20'; ?>">
                            <i class="fa-solid <?php echo $_GET['status'] == 'success' ? 'fa-check' : 'fa-xmark'; ?>"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm"><?php echo $_GET['status'] == 'success' ? 'Berhasil' : 'Error'; ?></p>
                            <p class="text-xs opacity-90"><?php echo $_GET['status'] == 'success' ? 'Nilai dan feedback berhasil disimpan ke database.' : 'Terjadi kesalahan saat menyimpan data.'; ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="bg-slate-800 border border-slate-700 rounded-2xl overflow-hidden shadow-2xl">
                    
                    <?php if (!empty($submissions)): ?>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-slate-900/80 text-xs uppercase text-slate-500 font-bold tracking-wider">
                                    <tr>
                                        <th class="px-6 py-4">Mahasiswa</th>
                                        <th class="px-6 py-4">Konteks Tugas</th>
                                        <th class="px-6 py-4 text-center">Status</th>
                                        <th class="px-6 py-4 w-[120px] text-center">Nilai (0-100)</th>
                                        <th class="px-6 py-4 w-[300px]">Feedback</th>
                                        <th class="px-6 py-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-700">
                                    <?php foreach($submissions as $row): 
                                        $formId = "form-grade-" . $row['submission_id'];
                                        $isDisabled = ($row['status'] != 'Submitted');
                                        $initial = strtoupper(substr($row['nama'], 0, 1));
                                    ?>
                                    <tr class="group hover:bg-slate-700/30 transition-colors duration-200">
                                        
                                        <form id="<?php echo $formId; ?>" action="<?= route('dosen.grading.submit') ?>" method="POST">
                                            <input type="hidden" name="submission_id" value="<?php echo $row['submission_id']; ?>">
                                            <input type="hidden" name="course_id" value="<?php echo $_GET['course_id'] ?? ''; ?>">
                                        </form>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-lg">
                                                    <?= $initial ?>
                                                </div>
                                                <div>
                                                    <p class="font-medium text-slate-200 text-sm"><?php echo htmlspecialchars($row['nama']); ?></p>
                                                    <p class="text-xs text-slate-500">ID: #<?php echo $row['submission_id']; ?></p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="text-xs font-bold text-slate-400 uppercase">Tugas</span>
                                                <span class="text-sm font-medium text-indigo-300 mb-1"><?php echo htmlspecialchars($row['nama_tugas']); ?></span>
                                                <span class="text-[10px] text-slate-500 bg-slate-900 px-2 py-0.5 rounded w-fit">
                                                    <?php echo htmlspecialchars($row['nama_course']); ?>
                                                </span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            <?php if($row['status'] == 'Submitted'): ?>
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 shadow-[0_0_10px_rgba(16,185,129,0.2)]">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                                    Submitted
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-400 border border-amber-500/20">
                                                    Pending
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="px-6 py-4">
                                            <input type="number" 
                                                   name="grade" 
                                                   form="<?php echo $formId; ?>"
                                                   value="<?php echo $row['grade']; ?>" 
                                                   min="0" max="100"
                                                   class="w-full text-center bg-slate-900 border <?php echo !empty($row['grade']) ? 'border-indigo-500/50 text-indigo-300' : 'border-slate-600 text-white'; ?> rounded-lg py-2 text-sm font-bold focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                                   placeholder="-"
                                                   <?php echo $isDisabled ? 'disabled' : ''; ?>>
                                        </td>

                                        <td class="px-6 py-4">
                                            <input type="text" 
                                                   name="feedback" 
                                                   form="<?php echo $formId; ?>"
                                                   value="<?php echo htmlspecialchars($row['feedback'] ?? ''); ?>" 
                                                   class="w-full bg-slate-900 border border-slate-600 rounded-lg px-3 py-2 text-sm text-slate-300 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all disabled:opacity-50 disabled:cursor-not-allowed placeholder-slate-600"
                                                   placeholder="Tulis catatan untuk mahasiswa..."
                                                   <?php echo $isDisabled ? 'disabled' : ''; ?>>
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            <button type="submit" 
                                                    form="<?php echo $formId; ?>"
                                                    class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-500/30 transition-all hover:scale-110 active:scale-95 disabled:opacity-50 disabled:scale-100 disabled:bg-slate-700 disabled:shadow-none disabled:cursor-not-allowed group/btn"
                                                    title="Simpan Nilai"
                                                    <?php echo $isDisabled ? 'disabled' : ''; ?>>
                                                <i class="fa-solid fa-floppy-disk text-sm group-hover/btn:animate-bounce"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center py-16 text-center">
                            <div class="w-20 h-20 bg-slate-700/50 rounded-full flex items-center justify-center mb-4">
                                <i class="fa-solid fa-clipboard-check text-4xl text-slate-500"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white mb-2">Semua Bersih!</h3>
                            <p class="text-slate-400 max-w-sm">
                                Belum ada tugas yang dikumpulkan oleh mahasiswa untuk saat ini. Silakan periksa kembali nanti.
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>
</body>
</html>