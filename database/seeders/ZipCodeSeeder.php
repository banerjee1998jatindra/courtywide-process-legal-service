<?php

namespace Database\Seeders;

use App\Models\ZipCode;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ZipCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ZipCode::truncate();
        //
        // Path to the CSV file in storage
        $csvFilePath = storage_path('csv/zip_codes.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            // Iterate through each record
            foreach ($csv as $record) {
                // Insert into the database
                DB::table('zip_codes')->insert([
                    'zip_code' => $record['zip_code'],
                    'city' => $record['city'],
                    'county' => $record['county'],
                ]);
            }
        } catch (Exception $e) {
            // Handle the exception
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
