<?php

namespace App\Controllers;

use App\Core\Model;
use App\Models\User;
use PDO;

class DashboardController {

    public function studentDashboard() {
        // Security Check: Ensure user is logged in and is a Student
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Student') {
            header('Location: ' . route('login'));
            exit();
        }

        $user_id = $_SESSION['user_id'];
        $conn = Model::connect(); // This now returns PDO

        // -- DATA UNTUK KARTU STATISTIK --
        $stmt_courses = $conn->prepare("SELECT COUNT(id) as total FROM enrollments WHERE user_id = ?");
        $stmt_courses->execute([$user_id]);
        $courses_taken = $stmt_courses->fetch(PDO::FETCH_ASSOC)['total'];

        $stmt_grades = $conn->prepare("SELECT COUNT(id) as total FROM submissions WHERE user_id = ? AND grade IS NOT NULL");
        $stmt_grades->execute([$user_id]);
        $assignments_graded = $stmt_grades->fetch(PDO::FETCH_ASSOC)['total'];

        // Corrected: Model::query() returns QueryBuilder, call first() for single result
        $total_users = User::query()->select('COUNT(id) as total')->first()['total'];

        // -- DATA BARU UNTUK PROGRES KURSUS --
        $progress_data = [];
        $query_progress = "
            SELECT 
                c.nama_course,
                (SELECT COUNT(*) FROM assignments WHERE course_id = c.id) as total_assignments,
                (SELECT COUNT(*) FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE s.user_id = ? AND a.course_id = c.id) as submitted_assignments
            FROM courses c
            JOIN enrollments e ON c.id = e.course_id
            WHERE e.user_id = ?
        ";
        $stmt_progress = $conn->prepare($query_progress);
        $stmt_progress->execute([$user_id, $user_id]);
        $result_progress = $stmt_progress->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result_progress as $row) {
            $progress_data[] = $row;
        }

        // -- DATA BARU UNTUK AKTIVITAS TERBARU --
        $recent_activities = [];
        $query_activity = "
            SELECT 
                a.nama_tugas,
                s.submission_date
            FROM submissions s
            JOIN assignments a ON s.assignment_id = a.id
            WHERE s.user_id = ?
            ORDER BY s.submission_date DESC
            LIMIT 5
        ";
        $stmt_activity = $conn->prepare($query_activity);
        $stmt_activity->execute([$user_id]);
        $result_activity = $stmt_activity->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result_activity as $row) {
            $recent_activities[] = $row;
        }

        // Load the view for the student dashboard
        $page_title = 'Dashboard'; // Define page_title here
        render('student/dashboard', compact('courses_taken', 'assignments_graded', 'total_users', 'progress_data', 'recent_activities', 'page_title'));
    }

    public function dosenDashboard() {
        // Security Check: Ensure user is logged in and is a Dosen
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen') {
            header('Location: ' . route('login'));
            exit();
        }

        $dosen_id = $_SESSION['user_id'];
        $conn = Model::connect(); // This now returns PDO

        // Query to count courses taught by the lecturer
        $stmt_courses = $conn->prepare("SELECT COUNT(id) as total FROM courses WHERE dosen_id = ?");
        $stmt_courses->execute([$dosen_id]);
        $total_courses = $stmt_courses->fetch(PDO::FETCH_ASSOC)['total'];

        // Query to count assignments needing a grade
        $stmt_grading = $conn->prepare("
            SELECT COUNT(s.id) as total FROM submissions s
            JOIN assignments a ON s.assignment_id = a.id
            JOIN courses c ON a.course_id = c.id
            WHERE c.dosen_id = ? AND s.grade IS NULL AND s.status = 'Submitted'
        ");
        $stmt_grading->execute([$dosen_id]);
        $needs_grading = $stmt_grading->fetch(PDO::FETCH_ASSOC)['total'];

        // Query to count total students enrolled in the lecturer's courses
        $stmt_students = $conn->prepare("
            SELECT COUNT(DISTINCT e.user_id) as total FROM enrollments e
            JOIN courses c ON e.course_id = c.id
            WHERE c.dosen_id = ?
        ");
        $stmt_students->execute([$dosen_id]);
        $total_students = $stmt_students->fetch(PDO::FETCH_ASSOC)['total'];

        // Load the view for the lecturer dashboard
        $page_title = 'Dashboard Dosen'; // Define page_title here
        render('dosen/dashboard', compact('total_courses', 'needs_grading', 'total_students', 'page_title'));
    }
}
