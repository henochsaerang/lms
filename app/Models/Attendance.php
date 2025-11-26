<?php

namespace App\Models;

use App\Core\Model;
use App\Models\User;    // Menggunakan use statement untuk Model User
use App\Models\Course; // Menggunakan use statement untuk Model Course

class Attendance extends Model {
    protected static $table = 'attendance';

    protected static function defineRelationships() {
        static::BanyakKeSatu('user', User::class, 'user_id');    // Attendance belongs to one User
        static::BanyakKeSatu('course', Course::class, 'course_id'); // Attendance belongs to one Course
    }

    /**
     * Mengambil data kehadiran untuk satu sesi (kursus & tanggal).
     */
    public static function getForSession($courseId, $sessionDate) {
        return static::query()
            ->select('user_id', 'status')
            ->whereEquals('course_id', $courseId)
            ->whereEquals('session_date', $sessionDate)
            ->get();
    }

    /**
     * Menyimpan atau memperbarui data kehadiran untuk satu sesi.
     */
    public static function saveForSession($courseId, $sessionDate, $attendanceData): bool {
        return static::transaction(function() use ($courseId, $sessionDate, $attendanceData) {
            foreach ($attendanceData as $userId => $status) {
                // Use the new insertOrUpdate method
                $success = static::query()->insertOrUpdate(
                    [
                        'course_id' => $courseId,
                        'user_id' => $userId,
                        'session_date' => $sessionDate,
                        'status' => $status
                    ],
                    ['status' => 'VALUES(status)'] // Columns to update on duplicate key
                );
                if (!$success) {
                    throw("Failed to save attendance for user {$userId}");
                }
            }
            return true; // All operations successful
        });
    }
}
