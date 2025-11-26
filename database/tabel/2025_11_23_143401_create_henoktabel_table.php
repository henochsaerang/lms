<?php

use App\Core\Migration;

class CreateHenoktabelTable extends Migration {
    public function up() {
                $this->createTable('henoktabel', [
            col('id')->id(), // Auto-incrementing primary key
            // Add your table columns here, e.g.:
            // col('column_name')->string(255)->notNullable()->unique(),
            // col('description')->text()->nullable(),
            // col('is_active')->integer()->default(0),
            // col('status')->enum(['pending', 'approved', 'rejected'])->default('pending'),
            // col('price')->decimal(10, 2)->notNullable(),
            timestamps(), // created_at and updated_at
        ]);
    }

    public function down() {
                $this->dropTable('henoktabel');
    }
}
