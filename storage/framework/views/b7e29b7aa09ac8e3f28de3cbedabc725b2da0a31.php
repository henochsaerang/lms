<?php 
// views/student/courses.php
$active_page = 'courses';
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
            <h3 class="mb-4">Available Courses</h3>

            <?php
            // Tampilkan pesan status dari URL
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo '<div class="alert alert-success">Anda berhasil mendaftar di kursus!</div>';
                } else if ($_GET['status'] == 'enrolled') {
                    echo '<div class="alert alert-warning">Anda sudah terdaftar di kursus ini.</div>';
                } else {
                    echo '<div class="alert alert-danger">Terjadi kesalahan. Coba lagi.</div>';
                }
            }
            ?>

            <div class="row">
                <?php if (!empty($all_courses)): ?>
                    <?php
                        $colors = ['primary', 'success', 'warning', 'info'];
                        $color_index = 0;
                        foreach ($all_courses as $course):
                            $card_color = $colors[$color_index % count($colors)];
                            $is_enrolled = in_array($course['id'], $enrolled_ids);
                    ?>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-start border-5 border-<?php echo $card_color; ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($course['nama_course']); ?></h5>
                                <p class="card-text">
                                    <strong>Dosen:</strong> <?php echo htmlspecialchars($course['nama_dosen']); ?><br>
                                </p>
                                <div class="mt-auto">
                                    <?php if ($is_enrolled): ?>
                                        <button class="btn btn-secondary disabled" disabled>Sudah Terdaftar</button>
                                    <?php else: ?>
                                        <form action="/courses/enroll" method="POST" style="display:inline;">
                                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                            <button type="submit" class="btn btn-<?php echo $card_color; ?>">Enroll Now</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                        $color_index++;
                        endforeach;
                    ?>
                <?php else: ?>
                    <div class='alert alert-info'>Saat ini belum ada kursus yang tersedia.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
