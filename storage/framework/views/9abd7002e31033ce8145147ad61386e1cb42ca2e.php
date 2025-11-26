<?php 
// views/dosen/dashboard.php
$active_page = 'dosen_dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - LMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/assets/css/style.css"> <!-- Path updated -->
</head>
<body style="background-color: #f0f2f5;">
    <div class="d-flex">
        <?php require_once '../views/layouts/sidebar_dosen.php'; // Include the new sidebar ?>
        
        <div class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Dashboard Dosen</h3>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h4>Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_nama']); ?></h4>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="card text-white bg-primary mb-3">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div><h2><?php echo $total_courses; ?></h2><span>Kursus Anda</span></div>
                            <i class="fa fa-book fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div><h2><?php echo $needs_grading; ?></h2><span>Tugas Perlu Dinilai</span></div>
                            <i class="fa fa-edit fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-info mb-3">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div><h2><?php echo $total_students; ?></h2><span>Total Mahasiswa</span></div>
                            <i class="fa fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    Quick Actions
                </div>
                <div class="card-body">
                    <a href="/dosen/courses" class="btn btn-primary">Kelola Kursus</a>
                    <a href="/dosen/grading" class="btn btn-warning">Nilai Tugas</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
