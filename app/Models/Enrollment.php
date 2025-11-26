<?php

namespace App\Models;

use App\Core\Model;
use App\Models\User;    // Menggunakan use statement untuk Model User
use App\Models\Course;  // Menggunakan use statement untuk Model Course

class Enrollment extends Model {
    protected static $table = 'enrollments';

    protected static function defineRelationships() {
        static::BanyakKeSatu('user', User::class, 'user_id');    // Enrollment belongs to one User
        static::BanyakKeSatu('course', Course::class, 'course_id'); // Enrollment belongs to one Course
    }
}