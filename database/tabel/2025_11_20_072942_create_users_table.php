<?php

use App\Core\Migration;

class CreateUsersTable extends Migration {
    public function up() {
        $this->createTable('users', [
            col('id')->id(),
            col('nama')->string(100)->notNullable(),
            col('email')->string(100)->unique()->notNullable(),
            col('password')->string(255)->notNullable(),
            col('role')->enum(['Student','Dosen','Admin'])->notNullable(),
            col('profile_picture')->string(255)->nullable(),
            col('password_reset_token')->string(255)->nullable(),
            col('password_reset_expires')->timestamp()->nullable(), // DATETIME is equivalent to TIMESTAMP without default current_timestamp
            timestamps(),
        ]);
    }

    public function down() {
        $this->dropTable('users');
    }
}
