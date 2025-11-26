<?php 
// views/dosen/grading_index.php
$active_page = 'dosen_grading';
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
            <h3 class="mb-4">Penilaian Tugas Mahasiswa</h3>

            <?php 
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo '<div class="alert alert-success">Nilai berhasil disimpan!</div>';
                } else {
                    echo '<div class="alert alert-danger">Gagal menyimpan nilai atau Anda tidak memiliki hak akses.</div>';
                }
            }
            ?>

            <div class="card">
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Kursus</th>
                                <th>Tugas</th>
                                <th>Status</th>
                                <th style="width: 10%;">Nilai</th>
                                <th style="width: 20%;">Feedback</th>
                                <th style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($submissions)): ?>
                                <?php foreach($submissions as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_course']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_tugas']); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($row['status'] == 'Submitted') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                            <?php echo $row['status']; ?>
                                        </span>
                                    </td>
                                    <form action="<?= route('dosen.grading.submit') ?>" method="POST">
                                        <input type="hidden" name="submission_id" value="<?php echo $row['submission_id']; ?>">
                                        <input type="hidden" name="course_id" value="<?php echo $_GET['course_id'] ?? ''; ?>">
                                        
                                        <td>
                                            <input 
                                                type="number" 
                                                name="grade" 
                                                value="<?php echo $row['grade']; ?>" 
                                                class="form-control form-control-sm" 
                                                <?php echo ($row['status'] != 'Submitted') ? 'disabled' : ''; ?>
                                            >
                                        </td>
                                        <td>
                                            <input 
                                                type="text" 
                                                name="feedback" 
                                                value="<?php echo htmlspecialchars($row['feedback'] ?? ''); ?>" 
                                                class="form-control form-control-sm" 
                                                <?php echo ($row['status'] != 'Submitted') ? 'disabled' : ''; ?>
                                            >
                                        </td>
                                        <td>
                                            <button 
                                                type="submit" 
                                                class="btn btn-sm btn-primary" 
                                                <?php echo ($row['status'] != 'Submitted') ? 'disabled' : ''; ?>
                                            >Simpan</button>
                                        </td>
                                    </form>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted">Belum ada tugas yang dikumpulkan oleh mahasiswa di kursus Anda.</td></tr>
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
