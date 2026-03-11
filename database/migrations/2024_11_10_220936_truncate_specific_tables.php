<?php

use App\Models\admin;
use App\Models\AdminInfo;
use App\Models\Attorney;
use App\Models\CourtCase;
use App\Models\document;
use App\Models\DocumentRecords;
use App\Models\ERecord;
use App\Models\Office;
use App\Models\OfficeHour;
use App\Models\order;
use App\Models\OrderAttorneyAddress;
use App\Models\OrderFee;
use App\Models\OrderFile;
use App\Models\OrderJobSettings;
use App\Models\OrderJobsStatus;
use App\Models\OrderNotify;
use App\Models\OrderSettings;
use App\Models\OrderStatus;
use App\Models\party;
use App\Models\ProcessServer;
use App\Models\RecordData;
use App\Models\serve;
use App\Models\ServeAddress;
use App\Models\SubpoenaServee;
use App\Models\Transaction;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        admin::truncate();
        AdminInfo::truncate();
        Attorney::truncate();
        CourtCase::truncate();
        document::truncate();
        DocumentRecords::truncate();
        ERecord::truncate();
        OrderNotify::truncate();
        Office::truncate();
        OfficeHour::truncate();
        order::truncate();
        OrderAttorneyAddress::truncate();
        OrderFee::truncate();
        OrderFile::truncate();
        OrderJobSettings::truncate();
        OrderJobsStatus::truncate();
        OrderNotify::truncate();
        OrderSettings::truncate();
        OrderStatus::truncate();
        party::truncate();
        ProcessServer::truncate();
        RecordData::truncate();
        serve::truncate();
        ServeAddress::truncate();
        SubpoenaServee::truncate();
        Transaction::truncate();

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
