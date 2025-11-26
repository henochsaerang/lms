<?php

namespace App\Models;

use App\Core\Model;
use App\Models\Submission; // Menggunakan use statement untuk Model Submission
use App\Models\Assignment; // Menggunakan use statement untuk Model Assignment
use App\Models\Course;    // Menggunakan use statement untuk Model Course

class Grade extends Model {
    protected static $table = 'grades'; // For consistency, though not directly used in queries here

    protected static function defineRelationships() {
        // This model is primarily for reporting, so direct relationships might be less relevant.
        // If a 'grades' table were to exist, relationships would be defined here.
    }

    /**
     * Mengambil rekap nilai untuk seorang mahasiswa.
     */
    public static function getForStudent($studentId) {
        return static::query()
            ->select(
                'c.nama_course',
                'a.nama_tugas',
                's.grade',
                's.feedback'
            )
            ->table('submissions', 's')
            ->join('assignments', 's.assignment_id = a.id', alias: 'a')
            ->join('courses', 'a.course_id = c.id', alias: 'c')
            ->where('s.user_id', '=', $studentId)
            ->orderBy('c.nama_course')
            ->orderBy('a.nama_tugas')
            ->get();
    }
}
