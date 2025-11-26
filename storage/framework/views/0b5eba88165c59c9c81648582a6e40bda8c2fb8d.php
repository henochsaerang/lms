<?php 
// views/student/assignments_index.php
$active_page = 'assignments';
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
        <?php require_once '../views/layouts/sidebar_mahasiswa.php'; ?>
        
        <div class="flex-grow-1 p-4">
            <h3 class="mb-4">My Assignments</h3>

            <?php if(isset($_GET['status'])): ?>
                <div class="alert alert-<?php echo $_GET['status'] == 'submitted' ? 'success' : 'danger'; ?>">
                    <?php echo $_GET['status'] == 'submitted' ? 'Tugas berhasil dikumpulkan!' : 'Gagal mengumpulkan tugas.'; ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Kursus</th>
                                <th>Tugas</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Nilai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($assignments)): ?>
                                <?php foreach ($assignments as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['nama_course']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_tugas']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($row['deadline'])); ?></td>
                                    <td>
                                        <span class="badge <?php 
                                            if ($row['status'] == 'Submitted') echo 'bg-success';
                                            else if ($row['grade'] !== null) echo 'bg-primary';
                                            else echo 'bg-warning text-dark';
                                        ?>">
                                            <?php 
                                                if ($row['grade'] !== null) echo 'Graded';
                                                else if ($row['status'] == 'Submitted') echo 'Submitted';
                                                else echo 'Not Submitted';
                                            ?>
                                        </span>
                                    </td>
                                    <td><strong><?php echo $row['grade'] ?? '-'; ?></strong></td>
                                    <td>
                                        <?php if ($row['status'] !== 'Submitted' && $row['grade'] === null): ?>
                                            <form action="/assignments/submit" method="POST">
                                                <input type="hidden" name="assignment_id" value="<?php echo $row['assignment_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-primary">Submit</button>
                                            </form>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>Submit</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">Belum ada tugas yang tersedia.</td></tr>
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
