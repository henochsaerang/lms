<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - LMS</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; }
        .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; opacity: 0; transform: translateY(10px); }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }

        /* Autofill Hack */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #0f172a inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
            caret-color: white;
        }
    </style>
</head>
<body class="bg-[#0f172a] text-slate-200 antialiased relative overflow-hidden">

    <div class="fixed inset-0 -z-10">
        <div class="absolute top-0 left-1/3 w-96 h-96 bg-blue-600/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 right-1/3 w-96 h-96 bg-purple-600/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="min-h-screen flex flex-col items-center justify-center p-4">
        
        <div class="w-full max-w-md mb-6 animate-fade-in">
            <?php if (isset($message) || isset($_GET['error'])): ?>
                <?php 
                    $isError = isset($_GET['error']);
                    $bgClass = $isError ? 'bg-rose-500/10 border-rose-500/20 text-rose-400' : 'bg-blue-500/10 border-blue-500/20 text-blue-400';
                    $icon = $isError ? 'fa-circle-exclamation' : 'fa-paper-plane';
                ?>
                <div class="p-4 border rounded-xl flex items-center gap-3 shadow-lg backdrop-blur-md <?php echo $bgClass; ?>">
                    <i class="fa-solid <?php echo $icon; ?> text-xl"></i>
                    <div>
                        <p class="font-bold text-sm"><?php echo $isError ? 'Access Denied' : 'Notification'; ?></p>
                        <p class="text-xs opacity-80">
                            <?php 
                                if (isset($message)) {
                                    echo $message;
                                } else if ($_GET['error'] == 'invalid_token') {
                                    echo 'Link reset password tidak valid atau sudah kedaluwarsa.';
                                }
                            ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="w-full max-w-md bg-slate-800/60 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-2xl relative overflow-hidden animate-fade-in" style="animation-delay: 100ms;">
            
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500"></div>

            <div class="p-8">
                
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-500/10 text-blue-400 mb-4 border border-blue-500/20 shadow-inner">
                        <i class="fa-solid fa-unlock-keyhole text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Forgot Password?</h2>
                    <p class="text-slate-400 text-sm mt-2 leading-relaxed">
                        Enter your email address below and we'll send you a link to reset your password.
                    </p>
                </div>

                <form action="<?= route('password.forgot.process') ?>" method="POST" class="space-y-6">
                    
                    <?php tuama_field(); ?>

                    <div class="group">
                        <label for="email" class="block text-xs font-medium text-slate-300 mb-1.5 uppercase tracking-wide">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fa-regular fa-envelope text-slate-500 group-focus-within:text-blue-400 transition-colors"></i>
                            </div>
                            <input type="email" id="email" name="email" required 
                                   class="block w-full pl-10 pr-3 py-3 bg-[#0f172a] border border-slate-600 rounded-xl text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all sm:text-sm shadow-inner" 
                                   placeholder="name@example.com">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                        Send Reset Link
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>

                </form>

                <div class="text-center mt-8 pt-6 border-t border-slate-700/50">
                    <a href="<?= route('login') ?>" class="inline-flex items-center text-sm text-slate-400 hover:text-white transition-colors group">
                        <i class="fa-solid fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                        Back to Login
                    </a>
                </div>

            </div>
        </div>

    </div>
</body>
</html>