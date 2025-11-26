<?php 
// views/dosen/courses_manage.php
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
            <h3 class="mb-1">Manajemen Kursus</h3>
            <h5 class="text-muted mb-4"><?php echo htmlspecialchars($course['nama_course']); ?></h5>

            <?php if(isset($_GET['status'])): ?>
                <?php if($_GET['status'] == 'assignment_created'): ?>
                    <div class="alert alert-success">Tugas baru berhasil ditambahkan!</div>
                <?php elseif($_GET['status'] == 'assignment_error'): ?>
                    <div class="alert alert-danger">Gagal menambahkan tugas.</div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5>Daftar Tugas</h5>
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
                                <i class="fa fa-plus me-1"></i> Tambah Tugas
                            </button>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <thead><tr><th>Nama Tugas</th><th>Deadline</th></tr></thead>
                                <tbody>
                                    <?php if(!empty($assignments)): foreach($assignments as $assignment): ?>
                                        <tr><td><?php echo htmlspecialchars($assignment['nama_tugas']); ?></td><td><?php echo date('d M Y', strtotime($assignment['deadline'])); ?></td></tr>
                                    <?php endforeach; else: ?>
                                        <tr><td colspan="2" class="text-center">Belum ada tugas untuk kursus ini.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header"><h5>Mahasiswa Terdaftar (<?php echo count($students); ?>)</h5></div>
                        <div class="card-body">
                            <table class="table">
                                <thead><tr><th>Nama</th><th>Email</th></tr></thead>
                                <tbody>
                                     <?php if(!empty($students)): foreach($students as $student): ?>
                                        <tr><td><?php echo htmlspecialchars($student['nama']); ?></td><td><?php echo htmlspecialchars($student['email']); ?></td></tr>
                                    <?php endforeach; else: ?>
                                        <tr><td colspan="2" class="text-center">Belum ada mahasiswa yang mendaftar.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header"><h5>Aksi Cepat</h5></div>
                        <div class="card-body"><div class="d-grid gap-2">
                            <a href="<?= route('dosen.grading', ['course_id' => $course['id']]) ?>" class="btn btn-warning"><i class="fa fa-edit me-2"></i> Penilaian Tugas</a>
                            <a href="<?= route('dosen.attendance', ['course_id' => $course['id']]) ?>" class="btn btn-info"><i class="fa fa-check-square me-2"></i> Kelola Kehadiran</a>
                        </div></div>
                    </div>
                </div>
            </div>

            <!-- Modal for Adding Assignment -->
            <div class="modal fade" id="addAssignmentModal" tabindex="-1">
              <div class="modal-dialog"><div class="modal-content">
                  <div class="modal-header"><h5 class="modal-title">Tambah Tugas Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                  <form action="<?= route('dosen.assignments.store') ?>" method="POST">
                      <div class="modal-body">
                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                            <div class="mb-3"><label for="nama_tugas" class="form-label">Nama Tugas</label><input type="text" class="form-control" name="nama_tugas" required></div>
                            <div class="mb-3"><label for="deadline" class="form-label">Deadline</label><input type="date" class="form-control" name="deadline" required></div>
                      </div>
                      <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan Tugas</button></div>
                  </form>
              </div></div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
