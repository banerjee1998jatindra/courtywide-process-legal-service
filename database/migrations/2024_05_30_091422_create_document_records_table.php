<?php

use App\Models\DocumentRecords;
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
        Schema::create('document_records', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255)->nullable();
            $table->enum('status', [DocumentRecords::STATUS_ACTIVE, DocumentRecords::STATUS_INACTIVE])->default(DocumentRecords::STATUS_ACTIVE);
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
        Schema::dropIfExists('document_records');
    }
};
