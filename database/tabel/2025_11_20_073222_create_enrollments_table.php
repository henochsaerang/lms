<?php

use App\Core\Migration;

class CreateEnrollmentsTable extends Migration {
    public function up() {
        $this->createTable('enrollments', [
            col('id')->id(),
            col('user_id')->integer()->nullable()->foreign()->references('id')->on('users')->onDelete('CASCADE'),
            col('course_id')->integer()->nullable()->foreign()->references('id')->on('courses')->onDelete('CASCADE'),
        ], [ // New array for composite unique keys
            ['user_id', 'course_id']
        ]);
    }

    public function down() {
        $this->dropTable('enrollments', [ // Pass composite unique keys to dropTable
            ['user_id', 'course_id']
        ]);
    }
}
