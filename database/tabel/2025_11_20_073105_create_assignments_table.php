<?php

use App\Core\Migration;

class CreateAssignmentsTable extends Migration {
    public function up() {
        $this->createTable('assignments', [
            col('id')->id(),
            col('course_id')->integer()->nullable()->foreign()->references('id')->on('courses')->onDelete('CASCADE'), // Added foreign key
            col('nama_tugas')->string(255)->notNullable(),
            col('deadline')->string(10)->nullable(), // Using string for DATE type
        ]);
    }

    public function down() {
        $this->dropTable('assignments');
    }
}
