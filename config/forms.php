<?php

use App\Models\ProcessServerStatus;
use App\Models\SubpoenaForm;

return [
    'subpoena' => [
        SubpoenaForm::SUBP_030 => [
            'name' => 'subp_030.pdf',
            'path' => 'forms/subp_030.pdf'
        ],
        SubpoenaForm::SUBP_035 => [
            'name' => 'subp_035.pdf',
            'path' => 'forms/subp_035.pdf',
            'pos' => 'forms/pos-35.pdf'
        ],
        SubpoenaForm::SUBP_040 => [
            'name' => 'subp_040.pdf',
            'path' => 'forms/subp_040.pdf',
            'pos' => 'forms/pos-40.pdf'
        ],
        SubpoenaForm::SUBP_045 => [
            'name' => 'subp_045.pdf',
            'path' => 'forms/subp_045.pdf',
            'pos' => 'forms/pos-45.pdf'
        ],
        SubpoenaForm::MC_025 => [
            'name' => 'mc_025.pdf',
            'path' => 'forms/mc_025.pdf'
        ],
    ],
    'process_serving' => [
        ProcessServerStatus::POSTED => [
            'name' => 'posted_pos.pdf',
            'path' => 'forms/process_serving/posted_pos.pdf',
        ],
        ProcessServerStatus::PERSONALLY_SERVED => [
            'name' => 'personally_served.pdf',
            'path' => 'forms/process_serving/personally_served.pdf',
        ],
        ProcessServerStatus::SUB_SERVICE_INDIVIDUAL => [
            'name' => 'sub_served_individual.pdf',
            'path' => 'forms/process_serving/sub_served_individual.pdf',
        ],
        ProcessServerStatus::SUB_SERVICE_BUSINESS => [
            'name' => 'sub_served_business.pdf',
            'path' => 'forms/process_serving/sub_served_business.pdf',
        ],
        ProcessServerStatus::MAILING_SERVICE => [
            'name' => 'mailing_service.pdf',
            'path' => 'forms/process_serving/mailing_service.pdf',
        ],
        ProcessServerStatus::PHOTO_ATTATCHEMENT => [
            'name' => 'photo_attatchment.pdf',
            'path' => 'forms/process_serving/photo_attatchment.pdf',
        ],
    ],
];
