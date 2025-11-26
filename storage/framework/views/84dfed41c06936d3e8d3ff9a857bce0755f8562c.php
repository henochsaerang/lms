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
        $page_title = 'Edit Profile';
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
            <h3 class="mb-4">Edit Profil</h3>

            <div class="card" style="max-width: 600px;">
                <div class="card-body">
                    <form action="/profile/update" method="POST" enctype="multipart/form-data">
                        <div class="text-center mb-4">
                            <img src="<?php echo $profile_pic_path; ?>" alt="Profile Picture" class="rounded-circle" width="120" height="120" style="object-fit: cover;">
                        </div>
                        <div class="mb-3">
                            <label for="profile_picture" class="form-label">Ubah Foto Profil</label>
                            <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/png, image/jpeg">
                        </div>
                        <hr>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="/profile" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
