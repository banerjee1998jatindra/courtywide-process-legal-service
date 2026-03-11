<?php

namespace Database\Seeders;

use App\Models\ZipData;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ZipDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ZipData::truncate();
        //
        // Path to the CSV file in storage
        $csvFilePath = storage_path('csv/zip_datas.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            // Iterate through each record
            foreach ($csv as $record) {
                // Insert into the database
                DB::table('zip_datas')->insert([
                    'zipcode' => $record['zipcode'],
                    'city' => $record['city'],
                    'county' => $record['county'],
                    'ca' => $record['ca'],
                    'notices' => $record['notices'],
                    'complaints' => $record['complaints'],
                    'notice' => $record['notice'],
                    'notice_rush' => $record['notice_rush'],
                    'complaint' => $record['complaint'],
                    'complaint_rush' => $record['complaint_rush'],
                    'notice_email' => $record['notice_email'],
                    'complaint_email' => $record['complaint_email'],
                ]);
            }
        } catch (Exception $e) {
            // Handle the exception
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
