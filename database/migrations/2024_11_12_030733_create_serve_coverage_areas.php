<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('serve_coverage_areas', function (Blueprint $table) {
            $table->id();
            $table->string('server_id');
            $table->string('job_type_id');
            $table->string('zip_id');
            $table->decimal('routine_fees', 8, 2);
            $table->decimal('priority_fees', 8, 2);
            $table->decimal('urgent_fees', 8, 2);
            $table->decimal('on_demand_fees', 8, 2);
            $table->boolean('status')->default(1)->comment('0 = Inactive, 1= Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('serve_coverage_areas');
    }
};
