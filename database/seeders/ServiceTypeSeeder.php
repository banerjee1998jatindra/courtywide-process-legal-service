<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ServiceType::truncate();
        //
        // Path to the CSV file in storage
        $csvFilePath = storage_path('csv/service_types.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            // Iterate through each record
            foreach ($csv as $type) {
                // Insert into the database
                DB::table('service_types')->insert([
                    'code' => $type['Code'],
                    'name' => $type['Name'],
                    'zip_required' => $type['Zip Required'] == 'Yes',
                    'price' => floatval($type['Price']),
                    'affiliate_price' => floatval($type['Affiliate Price']),
                    'base_price' => $type['Base Price'] == 'Yes',
                    'order_type' => $type['Order Type'],
                    'coverage_area_fees' => $type['Coverage Area Fees'],
                    'status' => $type['Status'] == ServiceType::STATUS_ACTIVE,
                ]);
            }
        } catch (Exception $e) {
            // Handle the exception
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
