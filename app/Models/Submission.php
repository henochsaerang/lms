<?php

namespace App\Models;

use App\Core\Model;
use App\Models\Assignment; // Menggunakan use statement untuk Model Assignment
use App\Models\User;       // Menggunakan use statement untuk Model User
use App\Models\Course;    // Menggunakan use statement untuk Model Course

class Submission extends Model {
    protected static $table = 'submissions';

    protected static function defineRelationships() {
        static::BanyakKeSatu('assignment', Assignment::class, 'assignment_id'); // Submission belongs to one Assignment
        static::BanyakKeSatu('user', User::class, 'user_id');                   // Submission belongs to one User
    }

    /**
     * Mengambil semua submission untuk dosen yang login, dengan filter kursus opsional.
     */
    public static function getSubmissionsForDosen($dosenId, $courseIdFilter = null) {
        $queryBuilder = static::query()
            ->select(
                's.id as submission_id',
                'u.nama',
                'a.nama_tugas',
                'c.nama_course',
                's.status',
                's.grade',
                's.feedback',
                'a.course_id'
            )
            ->table('submissions', 's')
            ->join('users', 's.user_id = u.id', alias: 'u') // Corrected
            ->join('assignments', 's.assignment_id = a.id', alias: 'a') // Corrected
            ->join('courses', 'a.course_id = c.id', alias: 'c') // Corrected
            ->where('c.dosen_id', '=', $dosenId);

        if ($courseIdFilter) {
            $queryBuilder->whereEquals('c.id', $courseIdFilter)->orderBy('u.nama')->orderBy('a.nama_tugas');
        } else {
            $queryBuilder->orderBy('c.nama_course')->orderBy('u.nama');
        }

        return $queryBuilder->get();
    }

    /**
     * Memperbarui nilai dan feedback untuk sebuah submission.
     * Termasuk validasi keamanan untuk memastikan dosen hanya bisa menilai submission dari kursusnya.
     */
    public static function updateGrade($submissionId, $grade, $feedback, $dosenId) {
        // Security Check: Verify the lecturer owns the course this submission belongs to.
        $submissionCheck = static::query()
            ->select('s.id')
            ->table('submissions', 's')
            ->join('assignments', 's.assignment_id = a.id', alias: 'a') // Corrected
            ->join('courses', 'a.course_id = c.id', alias: 'c')
            ->where('s.id', '=', $submissionId)
            ->where('c.dosen_id', '=', $dosenId)
            ->first();

        if (empty($submissionCheck)) {
            return false; // The lecturer does not have permission to grade this.
        }

        // Use base update method
        return static::update($submissionId, [
            'grade' => $grade,
            'feedback' => $feedback
        ]);
    }

    /**
     * Membuat atau memperbarui submission dari mahasiswa (Upsert).
     */
    public static function upsert($assignmentId, $studentId, $status) {
        return static::query()->insertOrUpdate(
            [
                'assignment_id' => $assignmentId,
                'user_id' => $studentId,
                'status' => $status,
                'submission_date' => 'NOW()' // Insert this directly as SQL function
            ],
            [
                'status' => 'VALUES(status)', // Update status to the new status
                'submission_date' => 'NOW()' // Update timestamp to NOW()
            ]
        );
    }
}