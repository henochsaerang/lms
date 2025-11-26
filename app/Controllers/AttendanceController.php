<?php

namespace App\Controllers;

use App\Models\Course;
use App\Models\Attendance;

class AttendanceController {

    public function showPage() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen') {
            header('Location: ' . route('login'));
            exit();
        }
        $dosenId = $_SESSION['user_id'];

        // Case 1: A specific course is selected to manage attendance
        if (isset($_GET['course_id']) && !empty($_GET['course_id'])) {
            $courseId = $_GET['course_id'];
            $sessionDate = $_GET['session_date'] ?? date('Y-m-d');

            $course = Course::findById($courseId, $dosenId);
            if (!$course) { http_response_code(403); echo "Akses Ditolak."; exit(); }

            $students = Course::getEnrolledStudents($courseId);
            $attendanceRecords = Attendance::getForSession($courseId, $sessionDate);

            $page_title = 'Rekap Kehadiran'; // Define page_title here
            render('dosen/attendance_index', compact('course', 'students', 'attendanceRecords', 'sessionDate', 'page_title'));
        } 
        // Case 2: No course is selected, show a list of courses to choose from
        else {
            $courses = Course::getByDosenId($dosenId);
            $page_title = 'Pilih Kursus'; // Define page_title here
            render('dosen/attendance_select_course', ['courses' => $courses, 'page_title' => $page_title]);
        }
    }

    public function save() {
        // Security & Input Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . route('login'));
            exit();
        }

        $dosenId = $_SESSION['user_id'];
        $courseId = $_POST['course_id'];
        $sessionDate = $_POST['session_date'];
        $attendanceData = $_POST['attendance'] ?? [];

        // Verify course ownership before saving
        $course = Course::findById($courseId, $dosenId);
        if (!$course) {
            http_response_code(403);
            echo "Akses Ditolak.";
            exit();
        }

        if (Attendance::saveForSession($courseId, $sessionDate, $attendanceData)) {
            header("Location: " . route('dosen.attendance', ['course_id' => $courseId, 'session_date' => $sessionDate, 'status' => 'success']));
        } else {
            header("Location: " . route('dosen.attendance', ['course_id' => $courseId, 'session_date' => $sessionDate, 'status' => 'error']));
        }
        exit();
    }
}