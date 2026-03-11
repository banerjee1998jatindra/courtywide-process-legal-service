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
        Schema::table('serves', function (Blueprint $table) {
            DB::statement("ALTER TABLE serves ADD COLUMN file_proof ENUM('yes', 'no') DEFAULT 'no' AFTER status");
            DB::statement("ALTER TABLE serves ADD COLUMN notarize ENUM('yes', 'no') DEFAULT 'no' AFTER file_proof");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('serves', function (Blueprint $table) {
            DB::statement("ALTER TABLE serves DROP COLUMN file_proof");
            DB::statement("ALTER TABLE serves DROP COLUMN notarize");
        });
    }
};
