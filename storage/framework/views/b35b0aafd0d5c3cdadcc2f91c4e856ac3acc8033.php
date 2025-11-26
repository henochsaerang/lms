<?php 
// views/dosen/attendance_select_course.php
$active_page = 'dosen_attendance'; // Keep the sidebar highlighted correctly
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
            <h3 class="mb-4">Kelola Kehadiran</h3>

            <div class="card">
                <div class="card-header">
                    Pilih Kursus
                </div>
                <div class="card-body">
                    <p>Silakan pilih kursus untuk melanjutkan ke halaman rekap kehadiran.</p>
                    <div class="list-group">
                        <?php if (!empty($courses)): ?>
                            <?php foreach ($courses as $course): ?>
                                <a href="/dosen/attendance?course_id=<?php echo $course['id']; ?>" class="list-group-item list-group-item-action">
                                    <?php echo htmlspecialchars($course['nama_course']); ?>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-info">Anda belum memiliki kursus untuk dikelola.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
