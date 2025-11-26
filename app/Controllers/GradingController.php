<?php

namespace App\Controllers;

use App\Models\Submission;

class GradingController {

    /**
     * Menampilkan halaman penilaian.
     */
    public function showGradingPage() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen') {
            header('Location: ' . route('login'));
            exit();
        }

        $dosenId = $_SESSION['user_id'];
        $courseIdFilter = isset($_GET['course_id']) && !empty($_GET['course_id']) ? $_GET['course_id'] : null;

        $submissions = Submission::getSubmissionsForDosen($dosenId, $courseIdFilter);

        render('dosen/grading_index', ['submissions' => $submissions, 'courseIdFilter' => $courseIdFilter, 'page_title' => 'Penilaian Tugas']);
    }

    /**
     * Menyimpan nilai yang disubmit.
     */
    public function submitGrade() {
        // Security Check
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Dosen' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . route('login'));
            exit();
        }

        $dosenId = $_SESSION['user_id'];
        $submissionId = $_POST['submission_id'];
        $grade = !empty($_POST['grade']) ? $_POST['grade'] : NULL;
        $feedback = $_POST['feedback'];
        $courseIdFilter = $_POST['course_id'];

        $params = [];
        if (!empty($courseIdFilter)) {
            $params['course_id'] = $courseIdFilter;
        }

        // Update grade via Model (includes security check)
        if (Submission::updateGrade($submissionId, $grade, $feedback, $dosenId)) {
            $params['status'] = 'success';
            header("Location: " . route('dosen.grading', $params));
        } else {
            $params['status'] = 'error';
            header("Location: " . route('dosen.grading', $params));
        }
        exit();
    }
}