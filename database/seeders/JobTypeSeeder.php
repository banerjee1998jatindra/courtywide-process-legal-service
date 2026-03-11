<?php

namespace Database\Seeders;

use App\Models\JobType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        JobType::truncate();
        $types = [
            ['name' => 'Skip Trace'],
            ['name' => 'Write Service'],
            ['name' => 'Court Filing'],
            ['name' => 'Courtesy Copy Delivery'],
            ['name' => 'County Recorder'],
            ['name' => 'Document Retrieval'],
            ['name' => 'Secretary State Filing'],
            ['name' => 'Process Serving'],
        ];

        foreach ($types as $type) {
            JobType::create($type);
        }
    }
}
