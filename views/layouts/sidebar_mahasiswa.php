<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Keyframes Animasi */
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }
    @keyframes shimmer {
        100% { transform: translateX(100%); }
    }

    /* Utilities */
    .animate-entry {
        opacity: 0;
        animation: slideInLeft 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .delay-100 { animation-delay: 100ms; }
    .delay-200 { animation-delay: 200ms; }
    .delay-300 { animation-delay: 300ms; }
    .delay-400 { animation-delay: 400ms; }
    .delay-500 { animation-delay: 500ms; }
    .delay-600 { animation-delay: 600ms; }

    /* Scrollbar */
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #0f172a; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    
    body { font-family: 'Inter', sans-serif; background: #0f172a; }
</style>

<?php
// views/layouts/sidebar_mahasiswa.php

// 1. Data Logic
$sidebar_pic_path = !empty($_SESSION['user_picture']) 
    ? '/assets/img/' . htmlspecialchars($_SESSION['user_picture']) 
    : 'https://ui-avatars.com/api/?name='.urlencode($_SESSION['user_nama'] ?? 'Guest').'&background=10b981&color=fff'; // Emerald theme fallback

$user_name = htmlspecialchars($_SESSION['user_nama'] ?? 'Guest');

// 2. Helper Animasi & Active State
function getAnimatedLinkClass($page, $active_page, $delay_class) {
    // Base classes
    $base = "group relative flex items-center w-full p-3.5 mb-2 rounded-xl text-sm font-medium border border-transparent 
             transition-all duration-300 ease-out animate-entry $delay_class ";
    
    if ($page === $active_page) {
        // Active: Emerald Gradient (Distinct for Students) + Glow
        return $base . "bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-[0_0_20px_rgba(16,185,129,0.5)] scale-[1.02]";
    }
    
    // Inactive
    return $base . "text-slate-400 hover:text-white hover:bg-white/5 hover:border-slate-700 hover:translate-x-2 hover:shadow-lg";
}
?>

<aside class="fixed top-0 left-0 z-50 w-[300px] h-screen bg-[#0B1120] border-r border-slate-800/60 flex flex-col shadow-2xl overflow-hidden">
    
    <div class="absolute -top-20 -right-20 w-64 h-64 bg-emerald-500/10 rounded-full blur-[80px] pointer-events-none" style="animation: float 7s ease-in-out infinite;"></div>
    <div class="absolute top-40 -left-10 w-40 h-40 bg-teal-500/10 rounded-full blur-[60px] pointer-events-none" style="animation: float 9s ease-in-out infinite reverse;"></div>

    <div class="relative z-10 px-8 pt-8 pb-6 animate-entry">
        <a href="<?= route('student.dashboard') ?>" class="flex items-center gap-3 group no-underline">
            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/30 transition-transform duration-500 group-hover:rotate-[360deg] group-hover:scale-110">
                <i class="fa-solid fa-graduation-cap text-lg"></i>
            </div>
            <div class="flex flex-col">
                <span class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-400 group-hover:from-emerald-400 group-hover:to-white transition-all duration-300">
                    LMS Student
                </span>
                <span class="text-[10px] font-semibold tracking-[0.2em] text-emerald-400 uppercase opacity-80 group-hover:opacity-100">
                    Learning Portal
                </span>
            </div>
        </a>
    </div>

    <div class="px-6 mb-6 animate-entry delay-100">
        <div class="relative overflow-hidden p-4 rounded-2xl bg-slate-800/40 border border-slate-700/50 backdrop-blur-md group hover:bg-slate-800/60 transition-all duration-300 hover:shadow-[0_0_15px_rgba(16,185,129,0.15)]">
            <div class="flex items-center gap-4">
                <div class="relative">
                    <img class="w-12 h-12 rounded-full object-cover border-2 border-slate-600 group-hover:border-emerald-400 transition-colors duration-300" 
                         src="<?= $sidebar_pic_path ?>" 
                         alt="Profile">
                    <span class="absolute bottom-0 right-0 flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-indigo-500 border-2 border-[#0B1120]"></span>
                    </span>
                </div>
                <div class="flex flex-col min-w-0">
                    <h4 class="text-sm font-bold text-slate-200 truncate group-hover:text-emerald-300 transition-colors">
                        <?= $user_name ?>
                    </h4>
                    <p class="text-xs text-slate-500 truncate">Mahasiswa Aktif</p>
                </div>
            </div>
        </div>
    </div>

    <div class="flex-1 px-6 overflow-y-auto custom-scrollbar">
        
        <div class="mb-2 px-2 text-[11px] font-bold text-slate-500 uppercase tracking-widest animate-entry delay-200">
            Academic
        </div>

        <nav class="space-y-1">
            <a href="<?= route('student.dashboard') ?>" class="<?= getAnimatedLinkClass('dashboard', $active_page, 'delay-200') ?>">
                <i class="fa-solid fa-chart-line w-6 text-center text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-12 <?= ($active_page == 'dashboard' ? 'text-white' : 'text-slate-500 group-hover:text-emerald-400') ?>"></i>
                <span class="ml-3">Dashboard</span>
            </a>

            <a href="<?= route('student.courses') ?>" class="<?= getAnimatedLinkClass('courses', $active_page, 'delay-300') ?>">
                <i class="fa-solid fa-book-bookmark w-6 text-center text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-12 <?= ($active_page == 'courses' ? 'text-white' : 'text-slate-500 group-hover:text-emerald-400') ?>"></i>
                <span class="ml-3">Kursus</span>
            </a>

            <a href="<?= route('student.assignments') ?>" class="<?= getAnimatedLinkClass('assignments', $active_page, 'delay-400') ?>">
                <i class="fa-solid fa-list-check w-6 text-center text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-12 <?= ($active_page == 'assignments' ? 'text-white' : 'text-slate-500 group-hover:text-emerald-400') ?>"></i>
                <span class="ml-3">Tugas</span>
                <span class="absolute right-3 w-2 h-2 rounded-full bg-rose-500 shadow-[0_0_8px_rgba(244,63,94,0.6)] animate-pulse"></span>
            </a>

            <a href="<?= route('student.grades') ?>" class="<?= getAnimatedLinkClass('grades', $active_page, 'delay-500') ?>">
                <i class="fa-solid fa-star w-6 text-center text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-12 <?= ($active_page == 'grades' ? 'text-white' : 'text-slate-500 group-hover:text-emerald-400') ?>"></i>
                <span class="ml-3">Nilai</span>
            </a>
        </nav>

        <div class="my-6 border-t border-slate-800/60 mx-2 animate-entry delay-500"></div>

        <div class="mb-2 px-2 text-[11px] font-bold text-slate-500 uppercase tracking-widest animate-entry delay-600">
            Account
        </div>

        <nav class="space-y-1">
             <a href="<?= route('profile.show') ?>" class="<?= getAnimatedLinkClass('profile', $active_page, 'delay-600') ?>">
                <i class="fa-solid fa-user-shield w-6 text-center text-lg transition-transform duration-300 group-hover:rotate-12 <?= ($active_page == 'profile' ? 'text-white' : 'text-slate-500 group-hover:text-emerald-400') ?>"></i>
                <span class="ml-3">Profile</span>
            </a>
        </nav>
    </div>

    <div class="p-6 border-t border-slate-800/60 bg-[#0B1120] relative z-20 animate-entry delay-600">
        <a href="<?= route('logout') ?>" 
           class="flex items-center justify-center w-full py-3 px-4 rounded-xl text-sm font-semibold text-rose-400 bg-rose-500/10 border border-transparent 
                  hover:bg-rose-600 hover:text-white hover:shadow-[0_0_20px_rgba(225,29,72,0.6)] hover:scale-105
                  transition-all duration-300 group overflow-hidden relative">
            
            <div class="absolute inset-0 w-full h-full bg-white/20 -translate-x-full skew-x-12 group-hover:animate-[shimmer_1s_infinite]"></div>
            
            <i class="fa-solid fa-arrow-right-from-bracket mr-2 transition-transform duration-300 group-hover:translate-x-1"></i>
            <span>Log Out</span>
        </a>
    </div>

</aside>