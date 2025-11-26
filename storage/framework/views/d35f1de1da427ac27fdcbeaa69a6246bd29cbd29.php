<?php 
// views/dosen/courses_index.php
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Kursus yang Anda Ajar</h3>
                <a href="<?= route('dosen.courses.create') ?>" class="btn btn-primary"><i class="fa fa-plus me-2"></i> Buat Kursus Baru</a>
            </div>

            <?php if(isset($_GET['status']) && $_GET['status'] == 'course_created'): ?>
                <div class="alert alert-success">Kursus baru berhasil dibuat!</div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead><tr><th>Nama Kursus</th><th>Jumlah Modul</th><th class="text-center">Aksi</th></tr></thead>
                        <tbody>
                            <?php if (!empty($courses)): ?>
                                <?php foreach($courses as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['nama_course']); ?></td>
                                    <td><?php echo $course['jumlah_modul']; ?></td>
                                    <td class="text-center">
                                        <a href="<?= route('dosen.courses.manage', ['course_id' => $course['id']]) ?>" class="btn btn-sm btn-info">Kelola Kursus</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center">Anda belum membuat kursus.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
