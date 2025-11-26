<?php

use App\Core\Migration;

class CreateSubmissionsTable extends Migration {
    public function up() {
        $this->createTable('submissions', [
            col('id')->id(),
            col('assignment_id')->integer()->nullable()->foreign()->references('id')->on('assignments')->onDelete('CASCADE'),
            col('user_id')->integer()->nullable()->foreign()->references('id')->on('users')->onDelete('CASCADE'),
            col('status')->enum(['Submitted','Pending'])->default('Pending'),
            col('grade')->integer()->nullable(),
            col('feedback')->text()->nullable(),
            col('submission_date')->timestamp()->default('CURRENT_TIMESTAMP'),
        ], [ // New array for composite unique keys
            ['assignment_id', 'user_id']
        ]);
    }

    public function down() {
        $this->dropTable('submissions', [ // Pass composite unique keys to dropTable
            ['assignment_id', 'user_id']
        ]);
    }
}
