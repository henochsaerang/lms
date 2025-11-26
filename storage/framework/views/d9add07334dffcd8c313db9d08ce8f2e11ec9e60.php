<?php 
// views/dosen/courses_create.php
$active_page = 'dosen_courses';
?>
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
        <?php require_once '../views/layouts/sidebar_dosen.php'; ?>
        
        <div class="flex-grow-1 p-4">
            <h3 class="mb-4">Buat Kursus Baru</h3>
            <div class="card" style="max-width: 700px;">
                <div class="card-body">
                    <?php if(isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                        <div class="alert alert-danger">Gagal membuat kursus. Silakan coba lagi.</div>
                    <?php endif; ?>
                    <form action="<?= route('dosen.courses.store') ?>" method="POST">
                        <div class="mb-3">
                            <label for="nama_course" class="form-label">Nama Kursus</label>
                            <input type="text" class="form-control" id="nama_course" name="nama_course" placeholder="Contoh: Pemrograman Web Lanjut" required>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah_modul" class="form-label">Jumlah Modul/Pertemuan</label>
                            <input type="number" class="form-control" id="jumlah_modul" name="jumlah_modul" placeholder="Contoh: 14" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Kursus</button>
                        <a href="<?= route('dosen.courses') ?>" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
