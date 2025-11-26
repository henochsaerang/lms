<?php

namespace App\Models;

use App\Core\Model;
use App\Models\Enrollment; // Include the new Enrollment model
use App\Models\User;       // Include related model
use App\Models\Assignment;  // Include related model

class Course extends Model {
    protected static $table = 'courses';

    protected static function defineRelationships() {
        static::BanyakKeSatu('dosen', User::class, 'dosen_id');               // Course belongs to one User (Dosen)
        static::SatuKeBanyak('assignments', Assignment::class, 'course_id'); // Course has many Assignments
        static::SatuKeBanyak('enrollments', Enrollment::class, 'course_id');   // Course has many Enrollments
    }

    /**
     * Mengambil semua kursus yang ada.
     */
    public static function getAll() {
        // Can be simplified with eager loading 'dosen'
        return static::with('dosen')->get();
    }

    /**
     * Mengambil ID kursus yang sudah diikuti oleh mahasiswa.
     */
    public static function getEnrolledCourseIds($userId) {
        $results = Enrollment::query() // Use Enrollment model's query
            ->select('course_id')
            ->whereEquals('user_id', $userId)
            ->get();
        
        $enrolled_ids = [];
        foreach ($results as $row) {
            $enrolled_ids[] = $row['course_id'];
        }
        return $enrolled_ids;
    }

    /**
     * Mengecek apakah mahasiswa sudah terdaftar di kursus tertentu.
     */
    public static function isEnrolled($userId, $courseId) {
        $result = Enrollment::query() // Use Enrollment model's query
            ->select('id')
            ->whereEquals('user_id', $userId)
            ->whereEquals('course_id', $courseId)
            ->first();
        return !empty($result);
    }

    /**
     * Mendaftarkan mahasiswa ke sebuah kursus.
     */
    public static function enroll($userId, $courseId) {
        return Enrollment::create([
            'user_id' => $userId,
            'course_id' => $courseId
        ]);
    }

    /**
     * Mengambil semua kursus yang diajar oleh seorang dosen.
     */
    public static function getByDosenId($dosenId) {
        return static::query()
            ->select('id', 'nama_course', 'jumlah_modul')
            ->whereEquals('dosen_id', $dosenId)
            ->orderBy('nama_course')
            ->get();
    }

    /**
     * Mengambil satu kursus berdasarkan ID, dengan validasi kepemilikan dosen.
     */
    public static function findById($courseId, $dosenId) {
        return static::query()
            ->select('id', 'nama_course')
            ->whereEquals('id', $courseId)
            ->whereEquals('dosen_id', $dosenId)
            ->first();
    }

    /**
     * Mengambil daftar mahasiswa yang terdaftar di sebuah kursus.
     */
    public static function getEnrolledStudents($courseId) {
        return static::query()
            ->select('u.id', 'u.nama', 'u.email')
            ->table('users', 'u')
            ->join('enrollments', 'u.id = e.user_id', alias: 'e')
            ->where('e.course_id', '=', $courseId)
            ->get();
    }
}