<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css"> <!-- Path changed -->
</head>
<body class="login-bg">
    <div class="container pt-4">
        <?php
        // Error and success messages will be passed from the controller
        if (isset($status) && $status == 'registered') { 
            echo '<div class="alert alert-success col-md-5 col-lg-4 mx-auto" role="alert">Akun berhasil dibuat! Silakan login.</div>'; 
        }
        if (isset($error)) {
            $errorMsg = ($error == 'empty') ? 'Semua field wajib diisi.' : 'Email atau Password salah.';
            echo '<div class="alert alert-danger col-md-5 col-lg-4 mx-auto" role="alert">' . $errorMsg . '</div>';
        }
        ?>
    </div>
    
    <div class="container login-container d-flex justify-content-center align-items-center pt-0">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card-compact shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h2 class="card-title text-center mb-4">LMS Login</h2>
                    <form action="<?= route('login.process') ?>" method="POST"> <!-- Path changed -->
                        <?php tuama_field(); ?>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="text-end mb-4">
                            <a href="<?= route('password.forgot') ?>" class="form-text text-decoration-none">Forgot password?</a>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-block fw-bold">Login</button>
                        </div>
                        <div class="text-center mt-3">
                            <p class="form-text">Don't have an account? <a href="<?= route('register.student') ?>" class="text-decoration-none">Create student account</a></p>
                            <p class="form-text"><a href="<?= route('register.dosen') ?>" class="text-decoration-none">Dosen Registration</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
