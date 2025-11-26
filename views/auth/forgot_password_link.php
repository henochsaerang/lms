<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Link Generated - LMS</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; opacity: 0; transform: translateY(10px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 antialiased relative overflow-hidden">

    <div class="fixed inset-0 -z-10">
        <div class="absolute top-0 left-1/3 w-96 h-96 bg-emerald-600/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 right-1/3 w-96 h-96 bg-indigo-600/10 rounded-full blur-[120px]"></div>
    </div>

    <div class="min-h-screen flex flex-col items-center justify-center p-4">
        
        <div class="w-full max-w-lg bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-2xl relative overflow-hidden animate-fade-in">
            
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-emerald-500 via-teal-500 to-indigo-500"></div>

            <div class="p-8 md:p-10 text-center">
                
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-500/10 text-emerald-400 mb-6 border border-emerald-500/20 shadow-[0_0_30px_rgba(16,185,129,0.2)]">
                    <i class="fa-solid fa-envelope-open-text text-3xl"></i>
                </div>

                <h2 class="text-2xl font-bold text-white mb-2">Reset Link Generated</h2>
                <p class="text-slate-400 text-sm mb-8 leading-relaxed">
                    In a real application, this link would be sent to your email address securely.
                </p>

                <div class="bg-slate-900/80 border border-slate-700 rounded-xl p-6 text-left relative group overflow-hidden">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-white/5 rounded-full blur-xl -mr-8 -mt-8 pointer-events-none"></div>
                    
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-link"></i> Action Required
                    </p>
                    
                    <p class="text-sm text-slate-300 mb-4">
                        Click the link below to proceed with resetting your password:
                    </p>

                    <a href="<?php echo $reset_link; ?>" class="block w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-500 text-white text-center font-bold rounded-lg shadow-lg shadow-indigo-500/30 transition-all transform hover:-translate-y-0.5 hover:shadow-indigo-500/50 break-all">
                        <span class="hidden sm:inline">Reset Password Link</span>
                        <span class="sm:hidden">Reset Password</span>
                        <i class="fa-solid fa-arrow-right ml-2 text-sm"></i>
                    </a>
                    
                    <div class="mt-4 pt-4 border-t border-slate-800">
                        <p class="text-[10px] text-slate-500 font-mono break-all select-all cursor-text hover:text-slate-400 transition-colors">
                            <?php echo $reset_link; ?>
                        </p>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="<?= route('login') ?>" class="inline-flex items-center text-sm text-slate-400 hover:text-white transition-colors group">
                        <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                        Back to Login
                    </a>
                </div>

            </div>
        </div>

        <p class="mt-8 text-center text-xs text-slate-500">
            &copy; <?= date('Y') ?> Learning Management System.
        </p>

    </div>
</body>
</html>