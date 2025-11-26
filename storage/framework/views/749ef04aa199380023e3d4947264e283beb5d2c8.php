<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="login-bg">
    <div class="container login-container d-flex justify-content-center align-items-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card-compact shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h2 class="card-title text-center mb-4">Create Student Account</h2>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php 
                                switch ($_GET['error']) {
                                    case 'invalid_input': echo 'Semua field wajib diisi dan password minimal 6 karakter.'; break;
                                    case 'email_exists': echo 'Email ini sudah terdaftar.'; break;
                                    default: echo 'Terjadi kesalahan saat membuat akun.'; break;
                                }
                            ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= route('register.student.process') ?>" method="POST">
                        <?php tuama_field(); ?>
                        <div class="mb-3">
                            <label for="fullname" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="fullname" name="fullname" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="6">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Create Account</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="form-text">Already have an account? <a href="<?= route('login') ?>" class="text-decoration-none">Log in</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
