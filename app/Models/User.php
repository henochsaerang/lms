<?php

namespace App\Models;

use App\Core\Model;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Submission;

class User extends Model {
    protected static $table = 'users';

    // Define relationships using the new helper syntax
    protected static function defineRelationships() {
        static::SatuKeBanyak('courses', Course::class, 'dosen_id'); // User (Dosen) has many Courses
        static::SatuKeBanyak('enrollments', Enrollment::class, 'user_id'); // User (Student) has many Enrollments
        static::SatuKeBanyak('submissions', Submission::class, 'user_id'); // User (Student) has many Submissions
    }

    public static function findByEmail($email) {
        return static::query()->whereEquals('email', $email)->first();
    }

    public static function findById($userId) {
        return static::find($userId);
    }

    public static function updateDetails($userId, $nama, $email, $pictureFilename) {
        return static::update($userId, [
            'nama' => $nama,
            'email' => $email,
            'profile_picture' => $pictureFilename
        ]);
    }

    public static function getCurrentPasswordHash($userId) {
        $user = static::find($userId);
        return $user['password'] ?? null;
    }

    public static function updatePasswordById($userId, $newHashedPassword) {
        return static::update($userId, ['password' => $newHashedPassword]);
    }

    public static function savePasswordResetToken($email, $token) {
        $expires = date("Y-m-d H:i:s", time() + 3600); // Token valid for 1 hour
        return static::updateWhere('email', $email, [
            'password_reset_token' => $token,
            'password_reset_expires' => $expires
        ]);
    }

    public static function findUserByResetToken($token) {
        $now = date("Y-m-d H:i:s");
        return static::query()
            ->whereEquals('password_reset_token', $token)
            ->where('password_reset_expires', '>', $now)
            ->first();
    }
}