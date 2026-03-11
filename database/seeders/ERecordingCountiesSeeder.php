<?php

namespace Database\Seeders;

use App\Models\ERecordingCounties;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;

class ERecordingCountiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ERecordingCounties::truncate();
        // Path to the CSV file in storage
        $csvFilePath = storage_path('csv/e_recording_counties.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            // Iterate through each record
            foreach ($csv as $record) {
                // Insert into the database
                DB::table('e_recording_counties')->insert([
                    'name' => $record['name'],
                    'recipientID' => $record['recipientID'],
                    'state' => $record['state'],
                    'link' => $record['link'],
                    'document_type' => $record['document_type'],
                    'status' => $record['status'],
                ]);
            }
        } catch (Exception $e) {
            // Handle the exception
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
