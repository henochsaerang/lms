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
        $page_title = 'Profile';
        $active_page = 'profile';
        $user_role = $_SESSION['user_role'];

        if ($user_role == 'Dosen') {
            require_once '../views/layouts/sidebar_dosen.php';
        } else {
            require_once '../views/layouts/sidebar_mahasiswa.php';
        }

        $profile_pic_path = !empty($user['profile_picture']) 
            ? '/assets/img/' . htmlspecialchars($user['profile_picture']) 
            : '/assets/img/default_avatar.png';
        ?>
        <div class="flex-grow-1 p-4">
            <h3 class="mb-4">Profil Saya</h3>

            <?php
            if (isset($_GET['status'])) {
                $message = '';
                if ($_GET['status'] == 'profile_updated') $message = 'Profil berhasil diperbarui!';
                if ($_GET['status'] == 'password_updated') $message = 'Password berhasil diubah!';
                if ($message) echo '<div class="alert alert-success" style="max-width: 500px;">' . $message . '</div>';
            }
            ?>

            <div class="card" style="max-width: 500px;">
                <div class="card-body text-center">
                    <img src="<?php echo $profile_pic_path; ?>" alt="Profile Picture" class="rounded-circle mb-3" width="150" height="150" style="object-fit: cover;">
                    <h4><?php echo htmlspecialchars($user['nama']); ?></h4>
                    <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                    <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($user['role']); ?></span>
                    <hr>
                    <div class="d-flex justify-content-center">
                        <a href="/profile/edit" class="btn btn-primary me-2"><i class="fa fa-pencil me-1"></i> Edit Profil</a>
                        <a href="/profile/password/change" class="btn btn-outline-secondary"><i class="fa fa-key me-1"></i> Ubah Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
