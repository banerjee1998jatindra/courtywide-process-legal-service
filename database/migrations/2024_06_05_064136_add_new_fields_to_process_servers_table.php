<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewFieldsToProcessServersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('process_servers', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('zip_code');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('company_name')->nullable()->after('last_name');
            $table->string('registration_state')->nullable()->after('company_name');
            $table->string('registration_county')->nullable()->after('registration_state');
            $table->string('registration_no')->nullable()->after('registration_county');
            $table->date('registration_expiry_date')->nullable()->after('registration_no');
            $table->string('office_phone')->nullable()->after('registration_expiry_date');
            $table->string('mobile_carrier')->nullable()->after('office_phone');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('process_servers', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'company_name',
                'registration_state',
                'registration_county',
                'registration_no',
                'registration_expiry_date',
                'office_phone',
                'mobile_carrier'
            ]);
        });
    }
}
