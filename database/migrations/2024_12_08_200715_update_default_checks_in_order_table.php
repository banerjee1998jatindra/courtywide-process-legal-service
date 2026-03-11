<?php

use Illuminate\Database\Migrations\Migration;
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
        DB::statement("ALTER TABLE `orders` ALTER COLUMN `doc_check` SET DEFAULT true");
        DB::statement("ALTER TABLE `orders` ALTER COLUMN `add_check` SET DEFAULT true");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE `orders` ALTER COLUMN `doc_check` SET DEFAULT false");
        DB::statement("ALTER TABLE `orders` ALTER COLUMN `add_check` SET DEFAULT false");
    }
};
