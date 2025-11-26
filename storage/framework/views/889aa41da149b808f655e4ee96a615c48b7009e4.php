<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body style="background-color: #f0f2f5;">
    <div class="d-flex">
        <?php
        $page_title = 'Change Password';
        $active_page = 'profile';
        $user_role = $_SESSION['user_role'];

        if ($user_role == 'Dosen') {
            require_once '../views/layouts/sidebar_dosen.php';
        } else {
            require_once '../views/layouts/sidebar_mahasiswa.php';
        }
        ?>
        <div class="flex-grow-1 p-4">
            <h3 class="mb-4">Ubah Password</h3>

            <?php if(isset($_GET['error'])): ?>
                <div class="alert alert-danger" style="max-width: 600px;">
                    <?php
                        if ($_GET['error'] == 'current_password') echo "Password Anda saat ini salah.";
                        if ($_GET['error'] == 'mismatch') echo "Konfirmasi password baru tidak cocok.";
                    ?>
                </div>
            <?php endif; ?>

            <div class="card" style="max-width: 600px;">
                <div class="card-body">
                    <form action="/profile/password/update" method="POST">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Ubah Password</button>
                        <a href="/profile" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
