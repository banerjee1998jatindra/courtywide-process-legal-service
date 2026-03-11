<?php

namespace Database\Seeders;

use App\Models\CourtDefinedDocument;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;
use League\Csv\Exception;
use Illuminate\Support\Facades\Storage;

class CourtDefinedDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        CourtDefinedDocument::truncate();
        // Path to the CSV file in storage
        $csvFilePath = storage_path('csv/court_defined_documents.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset

            // Iterate through each record
            foreach ($csv as $record) {
                // Insert into the database
                DB::table('court_defined_documents')->insert([
                    'category' => $record['category'],
                    'document' => $record['document'],
                    'proof_type_id' => $record['proof'],
                ]);
            }
        } catch (Exception $e) {
            // Handle the exception
            echo "Error reading CSV file: " . $e->getMessage();
        }
    }
}
