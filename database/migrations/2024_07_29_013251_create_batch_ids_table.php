<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateBatchIdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the old table if it exists
        Schema::dropIfExists('batch_ids');

        // Create the new table with the updated structure
        Schema::create('batch_ids', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('post_batch_id')->default(10000);
            $table->unsignedBigInteger('pay_batch_id')->default(10000);
            $table->timestamps();
        });

        // Insert initial batch IDs
        DB::table('batch_ids')->insert([
            'post_batch_id' => 10000,
            'pay_batch_id' => 10000,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Drop the new table if it exists
        Schema::dropIfExists('batch_ids');
    }
}
