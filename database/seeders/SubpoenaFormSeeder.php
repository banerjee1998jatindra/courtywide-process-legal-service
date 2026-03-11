<?php

namespace Database\Seeders;

use App\Models\SubpoenaForm;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubpoenaFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SubpoenaForm::truncate();
        $subpoenaForms = [
            [
                'id' => 1,
                'form_name' => 'Application For Discovery Subpoena in Action Pending Outside California',
                'file_path' => url('/forms/subp_030.pdf'),
                'status' => SubpoenaForm::STATUS_INACTIVE,
            ],
            [
                'id' => 2,
                'form_name' => 'Subpoena For Production of Business Records in Action Pending Outside California',
                'file_path' => url('/forms/subp_035.pdf'),
                'status' => SubpoenaForm::STATUS_ACTIVE,
            ],
            [
                'id' => 3,
                'form_name' => 'Deposition Subpoena For Personal Appearance in Action Pending Outside California',
                'file_path' => url('/forms/subp_040.pdf'),
                'status' => SubpoenaForm::STATUS_ACTIVE,
            ],
            [
                'id' => 4,
                'form_name' => 'Deposition Subpoena For Personal Appearance & Production of Documents in Action Pending Outside California',
                'file_path' => url('/forms/subp_045.pdf'),
                'status' => SubpoenaForm::STATUS_ACTIVE,
            ],
            [
                'id' => 5,
                'form_name' => 'Attachment Form MC-25 ( Used to provide additional pages as needed )',
                'file_path' => url('/forms/mc_025.pdf'),
                'status' => SubpoenaForm::STATUS_INACTIVE,
            ],
        ];

        DB::table('subpoena_forms')->insert($subpoenaForms);
    }
}
