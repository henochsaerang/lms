<?php 
// views/dosen/courses_create.php
$active_page = 'dosen_courses';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Buat Kursus Baru'; ?> - LMS Dosen</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        
        /* Animations */
        .animate-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeUp { to { opacity: 1; transform: translateY(0); } }
        
        /* Custom Input Focus Ring */
        .input-focus-ring:focus-within {
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2), 0 0 0 4px rgba(99, 102, 241, 0.1);
            border-color: #6366f1;
        }
    </style>
</head>
<body class="text-slate-200 antialiased bg-[#0f172a]">

    <div class="flex min-h-screen">
        
        <?php require_once '../views/layouts/sidebar_dosen.php'; ?>
        
        <main class="flex-1 ml-[300px] p-8 flex flex-col justify-center min-h-screen transition-all duration-300 relative overflow-hidden">
            
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-600/10 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-emerald-600/5 rounded-full blur-[100px] pointer-events-none"></div>

            <div class="max-w-2xl mx-auto w-full z-10 animate-fade-up">
                
                <a href="<?= route('dosen.courses') ?>" class="inline-flex items-center text-sm text-slate-400 hover:text-indigo-400 mb-6 transition-colors">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar Kursus
                </a>

                <div class="bg-slate-800 border border-slate-700 rounded-3xl shadow-2xl overflow-hidden relative">
                    
                    <div class="h-1.5 w-full bg-gradient-to-r from-indigo-500 via-purple-500 to-emerald-500"></div>

                    <div class="p-8 md:p-10">
                        
                        <div class="flex items-start justify-between mb-8">
                            <div>
                                <h1 class="text-2xl font-bold text-white mb-2">Buat Kursus Baru</h1>
                                <p class="text-slate-400 text-sm">Isi detail di bawah untuk menambahkan materi pembelajaran baru ke dalam sistem.</p>
                            </div>
                            <div class="w-12 h-12 bg-indigo-500/10 rounded-2xl flex items-center justify-center text-indigo-400">
                                <i class="fa-solid fa-pen-nib text-xl"></i>
                            </div>
                        </div>

                        <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                            <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 rounded-xl flex items-center gap-3 text-rose-400">
                                <i class="fa-solid fa-circle-exclamation text-lg"></i>
                                <span class="text-sm font-medium">Gagal membuat kursus. Silakan periksa input Anda.</span>
                            </div>
                        <?php endif; ?>

                        <form action="<?= route('dosen.courses.store') ?>" method="POST" class="space-y-6">
                            
                            <div class="group">
                                <label for="nama_course" class="block text-sm font-medium text-slate-300 mb-2">Nama Kursus</label>
                                <div class="relative input-focus-ring rounded-xl transition-all duration-200">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-book text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                                    </div>
                                    <input type="text" id="nama_course" name="nama_course" 
                                           class="block w-full pl-11 pr-4 py-3.5 bg-slate-900/50 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:bg-slate-900 transition-colors" 
                                           placeholder="Contoh: Algoritma dan Pemrograman II" required>
                                </div>
                            </div>

                            <div class="group">
                                <label for="jumlah_modul" class="block text-sm font-medium text-slate-300 mb-2">
                                    Jumlah Modul / Pertemuan
                                    <span class="text-slate-500 text-xs font-normal ml-1">(Angka)</span>
                                </label>
                                <div class="relative input-focus-ring rounded-xl transition-all duration-200">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fa-solid fa-layer-group text-slate-500 group-focus-within:text-indigo-400 transition-colors"></i>
                                    </div>
                                    <input type="number" id="jumlah_modul" name="jumlah_modul" 
                                           class="block w-full pl-11 pr-4 py-3.5 bg-slate-900/50 border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:bg-slate-900 transition-colors" 
                                           placeholder="Contoh: 14" min="1" required>
                                </div>
                            </div>

                            <div class="pt-6 flex flex-col-reverse sm:flex-row items-center gap-4">
                                <a href="<?= route('dosen.courses') ?>" class="w-full sm:w-auto px-6 py-3.5 rounded-xl border border-slate-600 text-slate-300 font-medium hover:bg-slate-700 hover:text-white hover:border-slate-500 transition-all text-center">
                                    Batal
                                </a>
                                <button type="submit" class="w-full sm:flex-1 py-3.5 px-6 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-bold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-plus"></i>
                                    Simpan Kursus
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
                
                <p class="text-center text-slate-500 text-xs mt-6">
                    Pastikan nama kursus sesuai dengan kurikulum yang berlaku.
                </p>

            </div>
        </main>
    </div>
</body>
</html>