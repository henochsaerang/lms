<?php 
// views/dosen/attendance_index.php
$active_page = 'dosen_attendance';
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
            <h3 class="mb-1">Rekap Kehadiran</h3>
            <h5 class="text-muted mb-4"><?php echo htmlspecialchars($course['nama_course']); ?></h5>

            <?php if(isset($_GET['status'])): ?>
                <div class="alert alert-<?php echo $_GET['status'] == 'success' ? 'success' : 'danger'; ?>">
                    <?php echo $_GET['status'] == 'success' ? 'Kehadiran berhasil disimpan!' : 'Gagal menyimpan kehadiran.'; ?>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header">Pilih Tanggal Pertemuan</div>
                <div class="card-body">
                    <form method="GET" action="<?= route('dosen.attendance', ['course_id' => $course['id']]) ?>" class="row g-3 align-items-end">
                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                        <div class="col-auto">
                            <label for="session_date" class="form-label">Tanggal:</label>
                            <input type="date" class="form-control" id="session_date" name="session_date" value="<?php echo htmlspecialchars($sessionDate); ?>" required>
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-secondary">Tampilkan</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Input Kehadiran untuk Tanggal: <strong><?php echo date('d F Y', strtotime($sessionDate)); ?></strong></div>
                <div class="card-body">
                    <form action="<?= route('dosen.attendance.save') ?>" method="POST">
                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                        <input type="hidden" name="session_date" value="<?php echo $sessionDate; ?>">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Mahasiswa</th>
                                    <th class="text-center">Hadir</th>
                                    <th class="text-center">Izin</th>
                                    <th class="text-center">Sakit</th>
                                    <th class="text-center">Alpa</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): 
                                    $current_status = array_key_exists($student['id'], $attendanceRecords) ? $attendanceRecords[$student['id']] : 'Alpa'; // Default to 'Alpa'
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['nama']); ?></td>
                                    <td class="text-center"><input class="form-check-input" type="radio" name="attendance[<?php echo $student['id']; ?>]" value="Hadir" <?php if($current_status == 'Hadir') echo 'checked'; ?>></td>
                                    <td class="text-center"><input class="form-check-input" type="radio" name="attendance[<?php echo $student['id']; ?>]" value="Izin" <?php if($current_status == 'Izin') echo 'checked'; ?>></td>
                                    <td class="text-center"><input class="form-check-input" type="radio" name="attendance[<?php echo $student['id']; ?>]" value="Sakit" <?php if($current_status == 'Sakit') echo 'checked'; ?>></td>
                                    <td class="text-center"><input class="form-check-input" type="radio" name="attendance[<?php echo $student['id']; ?>]" value="Alpa" <?php if($current_status == 'Alpa') echo 'checked'; ?>></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Simpan Kehadiran</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
