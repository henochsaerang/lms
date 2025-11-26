<?php

namespace App\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Models\Submission;

class AssignmentController {

    public function store() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . route('login'));
            exit();
        }

        $dosenId = $_SESSION['user_id'];
        $courseId = $_POST['course_id'];
        $namaTugas = $_POST['nama_tugas'];
        $deadline = $_POST['deadline'];

        // Validasi bahwa dosen ini adalah pemilik kursus tersebut
        $course = Course::findById($courseId, $dosenId);
        if (!$course) {
            http_response_code(403);
            echo "Akses Ditolak.";
            exit();
        }

        // Buat tugas
        if (Assignment::create([
            'course_id' => $courseId,
            'nama_tugas' => $namaTugas,
            'deadline' => $deadline
        ])) {
            header("Location: " . route('dosen.courses.manage', ['course_id' => $courseId, 'status' => 'assignment_created']));
        } else {
            header("Location: " . route('dosen.courses.manage', ['course_id' => $courseId, 'status' => 'assignment_error']));
        }
        exit();
    }

    // ===============================================
    // == STUDENT METHODS
    // ===============================================

    public function listForStudent() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Student') {
            header('Location: ' . route('login'));
            exit();
        }

        $assignments = Assignment::getForStudent($_SESSION['user_id']);
        render('student/assignments_index', ['assignments' => $assignments, 'page_title' => 'My Assignments']);
    }

    public function handleSubmission() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Student' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . route('login'));
            exit();
        }

        $studentId = $_SESSION['user_id'];
        $assignmentId = $_POST['assignment_id'];

        // In a real app, you would handle file uploads here.
        // For now, we just update the status.
        $status = 'Submitted';

        if (Submission::upsert($assignmentId, $studentId, $status)) {
            header('Location: ' . route('student.assignments', ['status' => 'submitted']));
        } else {
            header('Location: ' . route('student.assignments', ['status' => 'error']));
        }
        exit();
    }
}
