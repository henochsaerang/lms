<?php 
// views/student/dashboard.php
$active_page = 'dashboard';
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
        <?php require_once '../views/layouts/sidebar_mahasiswa.php'; // Include the new sidebar ?>
        
        <div class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3>Dashboard</h3>
            </div>
            <div class="card mb-4">
                <div class="card-body"><h4>Welcome, <?php echo htmlspecialchars($_SESSION['user_nama']); ?></h4></div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-white" style="background-color: #6f42c1;">
                         <div class="card-body d-flex justify-content-between align-items-center"><div><h2><?php echo $courses_taken; ?></h2><span>Kursus Diambil</span></div><i class="fa fa-book fa-3x"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-success">
                        <div class="card-body d-flex justify-content-between align-items-center"><div><h2><?php echo $assignments_graded; ?></h2><span>Tugas Dinilai</span></div><i class="fa fa-tasks fa-3x"></i></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body d-flex justify-content-between align-items-center"><div><h2><?php echo $total_users; ?></h2><span>Total Pengguna</span></div><i class="fa fa-users fa-3x"></i></div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-7">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Course Progress</h5>
                            <?php if (!empty($progress_data)): ?>
                                <?php foreach ($progress_data as $progress): ?>
                                    <?php
                                        $total = $progress['total_assignments'];
                                        $submitted = $progress['submitted_assignments'];
                                        $percentage = ($total > 0) ? ($submitted / $total) * 100 : 0;
                                    ?>
                                    <div class="mb-3">
                                        <strong><?php echo htmlspecialchars($progress['nama_course']); ?></strong>
                                        <span class="float-end"><?php echo round($percentage); ?>%</span>
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar" role="progressbar" style="width: <?php echo $percentage; ?>%;" aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">Anda belum mengambil kursus apapun.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Recent Activity</h5>
                            <ul class="list-group list-group-flush">
                                <?php if (!empty($recent_activities)): ?>
                                    <?php foreach ($recent_activities as $activity): ?>
                                        <li class="list-group-item">
                                            Mengumpulkan: <strong><?php echo htmlspecialchars($activity['nama_tugas']); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo time_ago($activity['submission_date']); ?></small>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li class="list-group-item text-muted">Belum ada aktivitas terbaru.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
