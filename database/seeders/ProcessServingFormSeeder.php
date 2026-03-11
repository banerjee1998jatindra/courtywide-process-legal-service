<?php

namespace Database\Seeders;

use App\Models\ProcessServingForm;
use Exception;
use League\Csv\Reader;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProcessServingFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ProcessServingForm::truncate();
        //
        // Path to the CSV file in storage
        $csvFilePath = storage_path('csv/process_serving_forms.csv');

        try {
            // Load the CSV file
            $csv = Reader::createFromPath($csvFilePath, 'r');
            $csv->setHeaderOffset(0); // Set the CSV header offset
    
            // Iterate through each record
            foreach ($csv as $record) {
                // Save data into the model
                ProcessServingForm::create([
                    'form_name' => $record['Form Name'], // Match header name exactly
                    'file_path' => $record['File Path'],
                    'proof_type_id' => $record['Proof Type ID'],
                    'parent_id' => $record['Parent ID'],
                    'execution_type' =>$record['Execution Type'],
                    'capacity' => $record['Capacity'] ?: null,
                    'x_axis' => $record['X Axis'],
                    'y_axis' => $record['Y Axis'],
                    'x_axis_page_2' => $record['X Axis Page 2'],
                    'y_axis_page_2' => $record['Y Axis Page 2'],
                    'signature_height' => $record['Signature Height'],
                    'signature_width' => $record['Signature Width'],
                    'photo_attachment_x_axis' => $record['Photo Attachment X Axis'],
                    'photo_attachment_y_axis' => $record['Photo Attachment Y Axis'],
                    'photo_attachment_height' => $record['Photo Attachment Height'],
                    'photo_attachment_width' => $record['Photo Attachment Width'],
                    'photo_attachment' => $record['Photo Attachment'],
                    'mail_receipt' => $record['Mail Receipt'],
                    'main' => $record['Main'],
                    'mailing' => $record['Mailing'],
                    'diligence' => $record['Diligence'],
                    'certified_mailing' => $record['Certified Mailing'],
                    'status' => $record['Status'],
                ]);
            }
    
            return response()->json(['message' => 'CSV data successfully imported!']);
        } catch (Exception $e) {
            // Handle the exception
            return response()->json(['error' => 'Error reading CSV file: ' . $e->getMessage()], 500);
        }
    }
}
