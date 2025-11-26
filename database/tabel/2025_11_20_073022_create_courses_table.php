<?php

use App\Core\Migration;

class CreateCoursesTable extends Migration {
    public function up() {
        $this->createTable('courses', [
            col('id')->id(),
            col('nama_course')->string(100)->notNullable(),
            col('nama_dosen')->string(100)->notNullable(),
            col('dosen_id')->integer()->nullable()->foreign()->references('id')->on('users')->onDelete('SET NULL'), // Added foreign key
            col('jumlah_modul')->integer()->nullable(),
        ]);
    }

    public function down() {
        $this->dropTable('courses');
    }
}
