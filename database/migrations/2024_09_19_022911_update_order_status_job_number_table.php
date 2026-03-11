<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Modify the 'your_column_name' column to be nullable
        DB::statement('ALTER TABLE order_status MODIFY job_number VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert the column to NOT NULL if needed
        DB::statement('ALTER TABLE order_status MODIFY job_number VARCHAR(255) NOT NULL');
    }
};
