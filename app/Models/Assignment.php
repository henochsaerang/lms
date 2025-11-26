<?php

namespace App\Models;

use App\Core\Model;
use App\Models\Course; // Menggunakan use statement untuk Model Course

class Assignment extends Model {
    protected static $table = 'assignments';

    protected static function defineRelationships() {
        static::BanyakKeSatu('course', Course::class, 'course_id'); // Assignment belongs to one Course
    }

    /**
     * Mengambil semua tugas berdasarkan ID kursus.
     */
    public static function getByCourseId($courseId) {
        return static::query()
            ->select('id', 'nama_tugas', 'deadline')
            ->whereEquals('course_id', $courseId)
            ->orderBy('deadline')
            ->get();
    }

    /**
     * Mengambil semua tugas untuk seorang mahasiswa dari kursus yang diikutinya.
     */
    public static function getForStudent($studentId) {
        return static::query()
            ->select(
                'a.id as assignment_id',
                'a.nama_tugas',
                'a.deadline',
                'c.nama_course',
                's.status',
                's.grade'
            )
            ->table('assignments', 'a')
            ->join('courses', 'a.course_id = c.id', alias: 'c')
            ->join('enrollments', 'c.id = e.course_id', alias: 'e')
            ->leftJoin('submissions', 'a.id = s.assignment_id AND s.user_id = e.user_id', alias: 's')
            ->where('e.user_id', '=', $studentId)
            ->orderBy('a.deadline', 'DESC')
            ->get();
    }
}
