<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dosen/Admin Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="login-bg">
    <div class="container login-container d-flex justify-content-center align-items-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card-compact shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <h2 class="card-title text-center mb-4">Dosen/Admin Registration</h2>
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php 
                                switch ($_GET['error']) {
                                    case 'invalid_code': echo 'Kode Registrasi salah.'; break;
                                    case 'invalid_input': echo 'Semua field wajib diisi.'; break;
                                    case 'email_exists': echo 'Email ini sudah terdaftar.'; break;
                                    default: echo 'Terjadi kesalahan saat membuat akun.'; break;
                                }
                            ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= route('register.dosen.process') ?>" method="POST">
                        <?php tuama_field(); ?>
                        <div class="mb-3"><label for="fullname" class="form-label">Full Name</label><input type="text" class="form-control" id="fullname" name="fullname" required></div>
                        <div class="mb-3"><label for="email" class="form-label">Email Address</label><input type="email" class="form-control" id="email" name="email" required></div>
                        <div class="mb-3"><label for="password" class="form-label">Password</label><input type="password" class="form-control" id="password" name="password" required></div>
                        <div class="mb-3"><label for="registration_code" class="form-label">Registration Code</label><input type="text" class="form-control" id="registration_code" name="registration_code" required></div>
                        <div class="d-grid"><button type="submit" class="btn btn-primary">Create Dosen Account</button></div>
                    </form>
                    <div class="text-center mt-4"><a href="<?= route('login') ?>" class="form-text text-decoration-none">← Back to Login</a></div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
