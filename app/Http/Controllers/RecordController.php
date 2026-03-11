<?php

namespace App\Http\Controllers;

use App\Models\DocumentRecords;
use Exception;
use Aws\S3\S3Client;
use App\Models\order;
use App\Models\ERecord;
use App\Models\OrderJobsStatus;
use App\Models\RecordData;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class RecordController extends Controller
{

    public function add_record_form(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'county_name' => 'required|string',
            'document_type' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $request->session()->put('step', 2);

        if (!session()->has('order_id')) {
            $maxOrderId = order::where('order_id', 'like', 'ER%')
            ->orderBy('order_id', 'desc')
            ->value('order_id');

            // Generate the new order ID
            if ($maxOrderId) {
                // Extract the numeric part and increment it
                $numericPart = intval(substr($maxOrderId, 2)); // Remove 'ER' and convert to int
                $newId = 'ER' . str_pad($numericPart + 1, 7, '0', STR_PAD_LEFT); // Increment and pad
            } else {
                // If there are no existing IDs, start with 'ER1000001'
                $newId = 'ER1000001';
            }

            $arr = [
                'user_id' => session('admin_id'),
                'order_id' => $newId,
                'step' => 2,
                'order_type' => $request->input('form_name'),
                'package_name' => $newId . '-' . $request->input('document_type'),
                'county_id' =>  $request->input('county_name'),
            ];
            $order = order::create($arr);
            if ($order) {
                $saverecord = new ERecord();
                $saverecord->order_id =  $order->id;
                $saverecord->doc_id = $request->input('document_type');
                $saverecord->save();

                $request->session()->put('doc_id', $saverecord->id);
            }
            $request->session()->put('order_id', $order->id);
        }else{
            $order = order::find(session('order_id'));
            $order->order_type =$request->input('form_name');
            $order->package_name =  $request->input('package_name');
            $order->county_id =  $request->input('county_name');
            $order->update(); 
            if ($order) {
                $saverecord = ERecord::where('order_id',$order->id)->first();
                $saverecord->doc_id = $request->input('document_type');
                $saverecord->update();

                $request->session()->put('doc_id', $saverecord->id);
            }
            $request->session()->put('order_id', $order->id);
        }
    }


    public function getuniquecountry($countyCode, $jurisdiction)
    {
        $endkey = '/recipients/' . $countyCode . '/requirements';
        $jdata = Http::get(env('SIMPLIFILE_ENDPOINT') . $endkey . '?key='. env('SIMPLIFILE_KEY'));
        $data = json_decode($jdata);

        foreach ($data->recipientRequirements->instruments as $val) {
            if ($val->instrument == $jurisdiction) {
                return [$val, $data->recipientRequirements->enumerations];
            }
        }
    }

    public function getInput($type, $isRequire, $lable, $fieldName, $option = [], $count = 0)
    {

        $fields = '';
        $optionfileds = '';

        $fieldId = str_replace("[].", "_", $fieldName);
        $fieldId = str_replace("(", "", $fieldId);
        $fieldId = str_replace(")", "", $fieldId);
        $fieldId = str_replace(";", "", $fieldId);
        $fieldId = str_replace("'", "", $fieldId);

        $blogId = $fieldId . "_blog";

        if ($type == 'radio') {
            if ($option != '') {

                foreach ($option as $val) {
                    $optionfileds .= '<option value=' . strtolower($val) . '>' . strtolower($val) . '</option>';
                }


                $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';

                $fields .= '<div class="col-md-12 mb-3" id="' . $blogId . '">
                <lable>' . $lable . ' :' . $isRequireSign . '</lable>
                <select class="form-control" name="' . $fieldName . '" id="' . $fieldId . '">
                ' . $optionfileds . '
                </select>
            </div>';
            } else {
                return "Require option values";
            }
        } else if ($type == 'STRING') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $fields .= '<div class="col-md-12 mb-3" id="' . $blogId . '">
            <lable>' . $lable . ' :' . $isRequireSign . '</lable>
                <input type="text" class="form-control"  name="' . $fieldName . '" id="' . $fieldId . '" placeholder="' . $lable . '">
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        } else if ($type == 'INTEGER') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $fields .= '<div class="col-md-12 mb-3" id="' . $blogId . '">
            <lable>' . $lable . ' :' . $isRequireSign . '</lable>
                <input type="number" class="form-control" name="' . $fieldName . '"  id="' . $fieldId . '" placeholder="' . $lable . '">
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        } else if ($type == 'BOOLEAN') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $fields .= '<div class="col-md-12 mb-3" id="' . $blogId . '">
                <lable>' . $lable . ' :' . $isRequireSign . '</lable>
                <input type="radio" name="' . $fieldName . '"  id="' . $fieldId . '" placeholder="' . $lable . '" value="Yes"> Yes
                <input type="radio" name="' . $fieldName . '"  id="' . $fieldId . '" placeholder="' . $lable . '" value="No"> No
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        } else if ($type == 'DOCUMENT') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $fields .= '<div class="col-md-6 mb-3" id="' . $blogId . '">
                <lable>Main Document Name:' . $isRequireSign . '</lable>
                <input type="text" name="documentname[]" class="form-control"  id="' . $fieldId . '" placeholder="Main Document Name" required="required"/> 
                <span id="organization_name_error" class="text-danger"></span>
                </div>
            <div class="col-md-4 mb-3" id="' . $blogId . '">
                <lable>Upload document:' . $isRequireSign . '</lable>
                <input type="file" name="document[]"  id="' . $fieldId . '" accept="application/pdf" placeholder="' . $lable . '" required="required" onchange="getFileData(this, ' . $count . ');"/> 
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        } else if ($type == 'HELPER_DOCUMENT') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $requiedStatus = $isRequire == 'ALWAYS' ? 'required' : '';
            $fields .= '<div class="col-md-6 mb-3 helperdocname" id="' . $blogId . '">
                <lable>Helper Document Name' . $isRequireSign . '</lable>
                <input type="text" name="documentname[]" class="form-control"  id="' . $fieldId . '"  placeholder="' . $lable . '" value="' . $lable . '" ' . $requiedStatus . '/> 
                <span id="organization_name_error" class="text-danger"></span>
                </div>
                <div class="col-md-4 mb-3 helperdoc" id="' . $blogId . '">
                <lable>Upload document</lable>
                <input type="file" name="document[]"  id="' . $fieldId . '" accept="application/pdf" placeholder="' . $lable . '" ' . $requiedStatus . ' onchange="getFileData(this, ' . $count . ');"/> 
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        }

        return $fields;
    }

    public function add_record_document(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'document_name' => 'required|string|max:255',
            'document_file' => 'required|file|mimes:pdf|max:10240', // 10 MB max
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $request->session()->put('step', 3);
        $requestData = $request->input();
        unset($requestData['_token']);
        unset($requestData['document_name']);
        $jsonData = json_encode($requestData);

        $order = order::where('id', session('order_id'))->first();
        $erecord = ERecord::where('id', session('doc_id'))->orderBy('created_at', 'desc')->first();
        $erecord->case_participant = $jsonData;
        $erecord->doc_name = $request->document_name;

        $credentials = [
            'key'    => env('AWS_KEY'),
            'secret' => env('AWS_SECRET'),
        ];

        $region = env('AWS_REGION');

        // Create an S3 client
        $s3 = new S3Client([
                'region'      => $region,
                'credentials' => $credentials,
                'endpoint'    => env('AWS_ENDPOINT'),
            ]);

        $bucket = env('AWS_BUCKET');

        if ($request->hasFile('document_file')) {
            $image = $request->file('document_file');
            $ext = $image->extension();
            $image_name = $request->post('title');
            $image_name = time() . '_' . str_replace(' ', '-', $image_name) . '.' . $ext;

            // Create an S3 client
            $s3 = new S3Client([
                'region'      => $region,
                'credentials' => $credentials,
                'endpoint'    => env('AWS_ENDPOINT'),
            ]);
            
            $filename = 'apmaas/' . $image_name;

            $mime_type = mime_content_type($image->path());

            // Make an HTTP GET request to retrieve the document
            try {
                $result = $s3->putObject([
                    'Bucket'      => $bucket,
                    'Key'         => $filename,
                    'Body'        => fopen($image->path(), 'r'),
                    'ContentType' => $mime_type, // Set the Content-Type header
                ]);
            } catch (Exception $e) {
                return response()->json(['errors' => [
                    'document_file' => 'File could not be uploaded. Please try again'
                ]], 422);
            }

            $erecord->doc_file = $image_name;
        }

        $erecord->save();

        if( !empty($request->file('document')) )
        {
            // Loop through each document and document name
            foreach ($request->file('document') as $index => $documentFile) {
                $documentName = $request->documentname[$index]; // Get the document name

                // Generate a unique file name using time() and rand()
                $ext = $documentFile->extension();
                $file_name = time() . '_' . rand(1000, 9999) . '.' . $ext;
                $filename = 'apmaas/' . $file_name;
                $mime_type = mime_content_type($documentFile->path());

                // Upload to S3
                try {
                    $result = $s3->putObject([
                        'Bucket'      => $bucket,
                        'Key'         => $filename,
                        'Body'        => fopen($documentFile->path(), 'r'),
                        'ContentType' => $mime_type,
                    ]);
                } catch (Exception $e) {
                    return response()->json(['errors' => [
                        'document_file' => 'File could not be uploaded. Please try again'
                    ]], 422);
                }

                // Save to DocumentRecords table
                DocumentRecords::create([
                    'county_id'   => $order->county_id, // Set the correct county_id here
                    'e_record_id' => $erecord->id, // Link it to the ERecord
                    'name'        => $documentName,
                    'document'    => $file_name,
                ]);
            }
        }
        
        session()->forget('doc_id');
        $request->session()->put('order_id', $order->id);

        return response()->json(['message' => 'Documents uploaded successfully.']);
    }


    public function finalRecord(Request $request)
    {
        $order = Order::with('e_records', 'case', 'documents', 'parties', 'servees', 'serveAddress', 'plaintiffParty', 'defendantParty')->find(session('order_id'));

        // Orders Table Update
        $order->attempt_type = json_encode([$request->data_type]);
        $order->attempt_time = json_encode([$request->optradios]);
        $order->step = 5;
        $order->status = order::STATUS_PENDING;
        $order->save();

        // Order Job Status Table Add
        do {
            $orderNumber = 'ER' . mt_rand(1000000, 9999999);

            $exists = OrderJobsStatus::where('order_id', $orderNumber)->exists();
        } while ($exists);

        $orderType = order::TYPE_ERECORDING_FORM;

        $routine_price = config("prices.{$orderType}.routine");
        $urgent_price = config("prices.{$orderType}.urgent");

        $chargeName = 'Routine Service';
        $price = $routine_price;

        if ($request->data_type == 'urgent') {
            $price = $urgent_price;
            $chargeName = 'Urgent Service';
        }

        $dateTime = Carbon::createFromFormat('l, F j, Y \a\t g A', $request->optradios);

        $serveeAttemptDate = $dateTime->format('Y-m-d');
        $serveeAttemptTime = $dateTime->format('H:i');

        $orderJobStatus = new OrderJobsStatus();
        $orderJobStatus->order_number = $orderNumber;
        $orderJobStatus->order_id = session('order_id');
        $orderJobStatus->attempt_type = $chargeName;
        $orderJobStatus->attempt_date = $serveeAttemptDate;
        $orderJobStatus->attempt_time = $serveeAttemptTime;
        $orderJobStatus->amount = $price;
        $orderJobStatus->status = OrderJobsStatus::STATUS_INCOMING;
        $orderJobStatus->save();

        session()->forget('order_id');
        session()->forget('step');
        return response()->json(['status' => true, 'message' => 'Submitted Successfully.']);
    }


    public function another_record_form(Request $request)
    {
        $request->session()->put('step', 2);

        $order = order::where('id', session('order_id'))->first();

        $erecord = new ERecord();
        $erecord->order_id = session('order_id');
        $erecord->doc_id = $request->doc_id;
        $erecord->save();

        $request->session()->put('doc_id', $erecord->id);
        $request->session()->put('order_id', $order->id);
    }
}
