<?php

namespace App\Controllers;

use App\Models\Course;
use App\Models\Assignment;

class CourseController {

    /**
     * Menampilkan daftar kursus untuk mahasiswa.
     */
    public function listForStudent() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Student') {
            header('Location: ' . route('login'));
            exit();
        }

        // Ambil data dari Model
        $all_courses = Course::getAll();
        $enrolled_ids = Course::getEnrolledCourseIds($_SESSION['user_id']);

        // Muat view dan kirim data
        $page_title = 'Available Courses'; // Define page_title here
        render('student/courses', compact('all_courses', 'enrolled_ids', 'page_title'));
    }

    /**
     * Menangani proses pendaftaran kursus oleh mahasiswa.
     */
    public function enrollStudent() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['course_id'])) {
            header('Location: ' . route('student.courses'));
            exit();
        }

        $userId = $_SESSION['user_id'];
        $courseId = $_POST['course_id'];

        // Cek apakah sudah terdaftar menggunakan Model
        if (Course::isEnrolled($userId, $courseId)) {
            header("Location: " . route('student.courses', ['status' => 'enrolled']));
            exit();
        }

        // Daftarkan melalui Model
        if (Course::enroll($userId, $courseId)) {
            header("Location: " . route('student.courses', ['status' => 'success']));
        } else {
            header("Location: " . route('student.courses', ['status' => 'error']));
        }
        exit();
    }

    // ===============================================
    // == DOSEN / LECTURER METHODS
    // ===============================================

    /**
     * Menampilkan daftar kursus yang diajar oleh dosen.
     */
    public function listForDosen() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen') {
            header('Location: ' . route('login'));
            exit();
        }

        $courses = Course::getByDosenId($_SESSION['user_id']);

        $page_title = 'Kursus Saya'; // Define page_title here
        render('dosen/courses_index', ['courses' => $courses, 'page_title' => $page_title]);
    }

    /**
     * Menampilkan form untuk membuat kursus baru.
     */
    public function showCreateForm() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen') {
            header('Location: ' . route('login'));
            exit();
        }

        $page_title = 'Buat Kursus Baru'; // Define page_title here
        render('dosen/courses_create', ['page_title' => $page_title]);
    }

    /**
     * Menyimpan kursus baru yang dibuat oleh dosen.
     */
    public function storeCourse() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . route('login'));
            exit();
        }

        $dosenId = $_SESSION['user_id'];
        $dosenNama = $_SESSION['user_nama'];
        $namaCourse = $_POST['nama_course'];
        $jumlahModul = $_POST['jumlah_modul'];

        if (Course::create([
            'dosen_id' => $dosenId,
            'nama_dosen' => $dosenNama,
            'nama_course' => $namaCourse,
            'jumlah_modul' => $jumlahModul
        ])) {
            header("Location: " . route('dosen.courses', ['status' => 'course_created']));
        } else {
            header("Location: " . route('dosen.courses.create', ['status' => 'error']));
        }
        exit();
    }

    /**
     * Menampilkan halaman manajemen untuk satu kursus.
     */
    public function manageCourse() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen' || !isset($_GET['course_id'])) {
            header('Location: ' . route('login'));
            exit();
        }

        require_once '../app/Models/Assignment.php';

        $dosenId = $_SESSION['user_id'];
        $courseId = $_GET['course_id'];

        // Ambil data kursus, sekaligus validasi kepemilikan
        $course = Course::findById($courseId, $dosenId);
        if (!$course) {
            // Jika kursus tidak ada atau bukan milik dosen ini, tolak akses.
            http_response_code(403);
            echo "Akses Ditolak: Anda tidak memiliki hak untuk mengelola kursus ini.";
            exit();
        }

        // Ambil data mahasiswa dan tugas
        $students = Course::getEnrolledStudents($courseId);
        $assignments = Assignment::getByCourseId($courseId);

        $page_title = 'Kelola Kursus'; // Define page_title here
        render('dosen/courses_manage', compact('course', 'students', 'assignments', 'page_title'));
    }
}
