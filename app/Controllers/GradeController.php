<?php

namespace App\Controllers;

use App\Models\Grade;

class GradeController {

    public function showForStudent() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'Student') {
            header('Location: ' . route('login'));
            exit();
        }

        $grades = Grade::getForStudent($_SESSION['user_id']);
        
        render('student/grades_index', ['grades' => $grades, 'page_title' => 'My Grades']);
    }
}