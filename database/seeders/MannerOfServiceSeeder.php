<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MannerOfService;

class MannerOfServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        MannerOfService::truncate();
        // Define the data
        $mannerOfServices = [
            // Subpoena Form Types
            ['name' => 'Personally Served', 'slug' => 'personally_served', 'type' => 'subpoena_form'],
            ['name' => 'Personally Served Agent', 'slug' => 'personally_served_agent', 'type' => 'subpoena_form'],
            ['name' => 'Not Found', 'slug' => 'not_found', 'type' => 'subpoena_form'],
            ['name' => 'Diligence', 'slug' => 'diligence', 'type' => 'subpoena_form'],
        
            // Process Serving Types
            ['name' => 'Personally Served', 'slug' => 'personally_served', 'type' => 'process_serving'],
            ['name' => 'Personally Served Agent', 'slug' => 'personally_served_agent', 'type' => 'process_serving'],
            ['name' => 'Sub-Served', 'slug' => 'sub_served', 'type' => 'process_serving'],
            ['name' => 'Posted', 'slug' => 'posted', 'type' => 'process_serving'],
            ['name' => 'Mailing', 'slug' => 'mailing', 'type' => 'process_serving'],
            ['name' => 'Not Found', 'slug' => 'not_found', 'type' => 'process_serving'],
            ['name' => 'Diligence', 'slug' => 'diligence', 'type' => 'process_serving'],
            ['name' => 'Fax', 'slug' => 'fax', 'type' => 'process_serving'],
        ];
        

        // Insert data into the table
        foreach ($mannerOfServices as $service) {
            MannerOfService::create($service);
        }
    }
}
