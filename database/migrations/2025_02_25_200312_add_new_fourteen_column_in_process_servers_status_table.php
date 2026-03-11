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
        Schema::table('process_servers_status', function (Blueprint $table) {
            DB::statement("ALTER TABLE process_servers_status 
                    ADD COLUMN additional_service_information_modal ENUM('show', 'hide') DEFAULT 'hide' AFTER additional_info_placeholder,
                    ADD COLUMN mailed_date_show BOOLEAN NOT NULL DEFAULT FALSE AFTER additional_service_information_modal,
                    ADD COLUMN mailed_date_required BOOLEAN NOT NULL DEFAULT FALSE AFTER mailed_date_show,
                    ADD COLUMN mailed_from_city_show BOOLEAN NOT NULL DEFAULT FALSE AFTER mailed_date_required,
                    ADD COLUMN mailed_from_city_required BOOLEAN NOT NULL DEFAULT FALSE AFTER mailed_from_city_show,
                    ADD COLUMN title_relationship_show BOOLEAN NOT NULL DEFAULT FALSE AFTER mailed_from_city_required,
                    ADD COLUMN title_relationship_required BOOLEAN NOT NULL DEFAULT FALSE AFTER title_relationship_show,
                    ADD COLUMN servee_personal_info_show BOOLEAN NOT NULL DEFAULT FALSE AFTER title_relationship_required,
                    ADD COLUMN servee_personal_info_required BOOLEAN NOT NULL DEFAULT FALSE AFTER servee_personal_info_show,
                    ADD COLUMN description_show BOOLEAN NOT NULL DEFAULT FALSE AFTER servee_personal_info_required,
                    ADD COLUMN description_title VARCHAR(255) NULL AFTER description_show,
                    ADD COLUMN description_required BOOLEAN NOT NULL DEFAULT FALSE AFTER description_title,
                    ADD COLUMN photo_required BOOLEAN NOT NULL DEFAULT FALSE AFTER description_required,
                    ADD COLUMN skip_button_show BOOLEAN NOT NULL DEFAULT FALSE AFTER photo_required
            ");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('process_servers_status', function (Blueprint $table) {
            DB::statement("ALTER TABLE process_servers_status 
                DROP COLUMN additional_service_information_modal,
                DROP COLUMN mailed_date_show,
                DROP COLUMN mailed_date_required,
                DROP COLUMN mailed_from_city_show,
                DROP COLUMN mailed_from_city_required,
                DROP COLUMN title_relationship_show,
                DROP COLUMN title_relationship_required,
                DROP COLUMN servee_personal_info_show,
                DROP COLUMN servee_personal_info_required,
                DROP COLUMN description_show,
                DROP COLUMN description_title,
                DROP COLUMN description_required,
                DROP COLUMN photo_required,
                DROP COLUMN skip_button_show
            ");
        });
    }
};
