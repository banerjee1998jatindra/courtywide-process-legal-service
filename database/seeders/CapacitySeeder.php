<?php

namespace Database\Seeders;

use App\Models\Capacity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CapacitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Capacity::truncate();
        // Define the data
        $capacities = [
            ['name' => 'Association or Partnership', 'slug' => 'association_or_partnership', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Authorized Person', 'slug' => 'authorized_person', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Business Organization, Form Unknown', 'slug' => 'business_organization_form_unknown', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Corporation', 'slug' => 'corporation', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Defunct Corporation', 'slug' => 'defunct_corporation', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Estate', 'slug' => 'estate', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Fictitious', 'slug' => 'fictitious', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Individual', 'slug' => 'individual', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Joint Stock Company/Association', 'slug' => 'joint_stock_company_association', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Minor', 'slug' => 'minor', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Occupant Prejudgment Claim', 'slug' => 'occupant_prejudgment_claim', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Public Entity', 'slug' => 'public_entity', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Sole Proprietorship', 'slug' => 'sole_proprietorship', 'type' => 'process_serving', 'status' => 1],
            ['name' => 'Trust', 'slug' => 'trust', 'type' => 'process_serving', 'status' => 1],
        ];
        

        // Insert data into the table
        foreach ($capacities as $capacity) {
            Capacity::create($capacity);
        }
    }
}
