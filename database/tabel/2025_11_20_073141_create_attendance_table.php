<?php

use App\Core\Migration;

class CreateAttendanceTable extends Migration {
    public function up() {
        $this->createTable('attendance', [
            col('id')->id(),
            col('user_id')->integer()->nullable()->foreign()->references('id')->on('users')->onDelete('SET NULL'),
            col('course_id')->integer()->nullable()->foreign()->references('id')->on('courses')->onDelete('SET NULL'),
            col('session_date')->string(10)->notNullable(),
            col('status')->enum(['Hadir','Izin','Sakit','Alpa'])->notNullable(),
        ], [ // New array for composite unique keys
            ['user_id', 'course_id', 'session_date']
        ]);
    }

    public function down() {
        $this->dropTable('attendance', [ // Pass composite unique keys to dropTable
            ['user_id', 'course_id', 'session_date']
        ]);
    }
}
