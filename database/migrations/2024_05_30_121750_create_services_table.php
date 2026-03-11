<?php

use App\Models\Service;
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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_id');
            $table->string('added_by')->nullable();
            $table->string('title')->nullable();
            $table->string('img')->nullable();
            $table->string('category')->nullable();
            $table->text('gallery')->nullable();
            $table->text('description')->nullable();
            $table->text('title2')->nullable();
            $table->text('img2')->nullable();
            $table->text('description2')->nullable();
            $table->text('y_video_link1')->nullable();
            $table->text('y_video_link2')->nullable();
            $table->text('steps_inv')->nullable();
            $table->text('video')->nullable();
            $table->enum('status', [Service::STATUS_ACTIVE, Service::STATUS_INACTIVE])->default(Service::STATUS_ACTIVE);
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
        Schema::dropIfExists('services');
    }
};
