<?php

namespace App\Http\Controllers;

use App\Helpers\StringHelper;
use PDF;
use Exception;
use SoapFault;
use SoapClient;
use ZipArchive;
use DOMDocument;
use Carbon\Carbon;
use Aws\S3\S3Client;
use App\Models\admin;
use App\Models\Court;
use App\Models\order;
use App\Models\serve;
use SimpleXMLElement;
use App\Models\ERecord;
use App\Models\document;
use App\Models\ZipPrice;
use App\Models\AdminInfo;
use App\Models\Attorney;
use App\Models\City;
use App\Models\County;
use App\Models\CourtCase;
use App\Models\OrderFile;
use App\Models\PriceZone;
use App\Models\RecordData;
use Illuminate\Support\Str;
use App\Models\SubpoenaForm;
use Illuminate\Http\Request;
use App\Models\DocumentRecord;
use App\Models\SubpoenaServee;
use App\Models\OrderJobsStatus;
use App\Models\ERecordingCounties;
use App\Models\Office;
use App\Models\OrderAttorneyAddress;
use App\Models\party;
use App\Models\PaymentFrequency;
use App\Models\ServiceType;
use App\Models\Setting;
use App\Models\SubpoenaCourt;
use App\Models\Zip;
use App\Models\ZipCode;
use App\Models\ZipData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Illuminate\Support\Facades\File;
use setasign\Fpdi\Fpdi;
use GuzzleHttp\Client;
use Intervention\Image\Laravel\Facades\Image;
use App\Models\ProcessServer;
use App\Models\ProcessServerStatus;
use App\Models\OrderStatus;
use App\Models\SubpoenaStatus;
use App\Models\State;

class PageManageController extends Controller
{
    public function reuploadRejectedRecording(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'doc_file.*' => 'file|mimes:pdf,doc,docx,jpeg,png|max:10240', // Modify file types and size as needed
            'doc_id.*' => 'required|exists:e_records,id',
        ]);

        try {
            // Retrieve order ID and associated document IDs
            $orderId = $request->input('order_id');
            $docIds = $request->input('doc_id');
            $docFiles = $request->file('doc_file'); // Use `file` to get uploaded files

            // Fetch the order and associated e_records
            $order = Order::with('e_records')->where('id', $orderId)->first();

            // Iterate through the document IDs and process each one
            foreach ($docIds as $key => $docId) {
                // Find the specific record in e_records by doc_id
                $record = $order->e_records->where('id', $docId)->first();

                if ($record) {
                    // Check if there's a new file uploaded for this document
                    if ($request->hasFile('doc_file.' . $key)) {
                        // Get the new file from the request
                        $newFile = $docFiles[$key];

                        // Keep your original naming convention for the file
                        $image_name = pathinfo($newFile->getClientOriginalName(), PATHINFO_FILENAME);
                        $ext = $newFile->extension();
                        $formattedImageName = time() . '_' . str_replace(' ', '-', $image_name) . '.' . $ext;

                        // Generate the S3 path (with 'apmaas/' prefix)
                        $filePath = 'apmaas/' . $formattedImageName;

                        // Upload the new file to S3
                        $uploadedFilePath = Storage::disk('s3')->put($filePath, file_get_contents($newFile), 'public');

                        if ($uploadedFilePath) {
                            // Delete the old file from S3 if it exists (only after the new file is uploaded)
                            if ($record->doc_file && Storage::disk('s3')->exists('apmaas/' . $record->doc_file)) {
                                Storage::disk('s3')->delete('apmaas/' . $record->doc_file); // Delete old file from S3
                            }

                            // Update the record, but only store the file name in the database (not the full path)
                            $record->update([
                                'doc_file' => $formattedImageName, // Store only the file name, no 'apmaas/' in DB
                            ]);
                        } else {
                            // If the file upload failed, throw an exception
                            throw new \Exception('File upload failed for ' . $formattedImageName);
                        }
                    }
                }
            }

            $documents = [];
            $documentFiles = [];

            foreach ($order->e_records as $key => $record) {
                $documentuploadedArray = [];
                $fileContent = Storage::disk('s3')->get('apmaas/' . $record->doc_file);
                $fileBase64 = base64_encode($fileContent);
                $documentFiles[$key] = $fileBase64;

                foreach ($record->documents as $doc) {
                    $docContent = Storage::disk('s3')->get('apmaas/' . $doc->document);

                    // Convert the file content to base64
                    $fileBase64 = base64_encode($docContent);

                    $documentuploadedArray[] =
                        [
                            "fileBytes" => [$fileBase64],
                            "helperKindOfInstrument" => $doc->name
                        ];
                }

                $caseInfo = json_decode($record->case_participant, true);

                if (
                    !empty($caseInfo['grantors'])
                ) {
                    switch (count($caseInfo['grantors'])) {
                        case 7:
                            $grantors['nameUnparsed'] = $caseInfo['grantors'][2];
                            $grantors['firstName'] = $caseInfo['grantors'][3];
                            $grantors['middleName'] = $caseInfo['grantors'][4];
                            $grantors['lastName'] = $caseInfo['grantors'][5];
                            $grantors['type'] = $caseInfo['grantors'][0];
                            break;

                        default:
                            $grantors['nameUnparsed'] = $caseInfo['grantors'][1];
                            $grantors['firstName'] = $caseInfo['grantors'][2];
                            $grantors['middleName'] = $caseInfo['grantors'][3];
                            $grantors['lastName'] = $caseInfo['grantors'][4];
                            $grantors['type'] = $caseInfo['grantors'][0];
                            break;
                    }
                }

                if (!empty($caseInfo['grantees'])) {
                    switch (count($caseInfo['grantees'])) {
                        case 7:
                            $grantees['nameUnparsed'] = $caseInfo['grantees'][2];
                            $grantees['firstName'] = $caseInfo['grantees'][3];
                            $grantees['middleName'] = $caseInfo['grantees'][4];
                            $grantees['lastName'] = $caseInfo['grantees'][5];
                            $grantees['type'] = $caseInfo['grantees'][0];
                            break;

                        default:
                            $grantees['nameUnparsed'] = $caseInfo['grantees'][1];
                            $grantees['firstName'] = $caseInfo['grantees'][2];
                            $grantees['middleName'] = $caseInfo['grantees'][3];
                            $grantees['lastName'] = $caseInfo['grantees'][4];
                            $grantees['type'] = $caseInfo['grantees'][0];
                            break;
                    }
                }

                $documents[] = [
                    "submitterDocumentID" => $record->id,
                    "name" => $record->doc_name,
                    "kindOfInstrument" => [
                        $record->doc_id
                    ],
                    "indexingData" => [
                        "mortgageConsideration" => "0.00",
                        "partyCount" => !empty($caseInfo['partyCount']) ? $caseInfo['partyCount'] : '',
                        "numberOfTitles" => !empty($caseInfo['numberOfTitles']) ? $caseInfo['numberOfTitles'] : '',
                        "filed" => !empty($caseInfo['filed']) ? $caseInfo['filed'] : '',
                        "exempt" => !empty($caseInfo['exempt']) ? $caseInfo['exempt'] : '',
                        "grantors" => [
                            [
                                "nameUnparsed" => !empty($grantors['nameUnparsed']) ? $grantors['nameUnparsed'] : '',
                                "firstName" => !empty($grantors['firstName']) ? $grantors['firstName'] : '',
                                "middleName" => !empty($grantors['middleName']) ? $grantors['middleName'] : '',
                                "lastName" => !empty($grantors['lastName']) ? $grantors['lastName'] : '',
                                "type" => !empty($grantors['type']) ? $grantors['type'] : '',
                            ]
                        ],
                        "grantees" => [
                            [
                                "nameUnparsed" => !empty($grantees['nameUnparsed']) ? $grantees['nameUnparsed'] : '',
                                "firstName" => !empty($grantees['firstName']) ? $grantees['firstName'] : '',
                                "middleName" => !empty($grantees['middleName']) ? $grantees['middleName'] : '',
                                "lastName" => !empty($grantees['lastName']) ? $grantees['lastName'] : '',
                                "type" => !empty($grantees['type']) ? $grantees['type'] : '',
                            ]
                        ]
                    ],
                    "fileBytes" => [
                        $documentFiles[$key]
                    ],
                    "helperDocuments" => $documentuploadedArray
                ];
            }

            $data = [
                "documents" => $documents,
                "recipient" => $order->county_id,
                "submitterPackageID" => $order->id,
                "name" => $order->package_name,
                "operations" => [
                    "draftOnErrors" => true,
                    "submitImmediately" => true,
                    "verifyPageMargins" => true
                ]
            ];

            $endkey = '/submitters/' . env('SIMPLIFILE_SUBMITTER_ID') . '/packages/create';

            $jdata = Http::withHeaders([
                'api_token' => env('SIMPLIFILE_KEY')
            ])->post(env('SIMPLIFILE_ENDPOINT') . $endkey, $data);

            $data = json_decode($jdata);
            $admin = admin::where('id',
                $order->user_id
            )->first();

            if ($data->resultCode == 'SUCCESS') 
            {
                $order->simplifile_id = !empty($data->packageStatus->id) ? $data->packageStatus->id : '';
                $order->simplifile_status = order::SIMPLIFILE_REQUESTED;
                $order->save();

                return response()->json(['status' => true, 'message' => 'Uploaded new documents successfully.']);
            } elseif( $data->resultCode == 'FAILURE' )
            {
                $reason = 'Error Submitting the form, Please try again.';
                if( !empty($data->failure->errors[0]->label) ) {
                    $reason = $data->failure->errors[0]->label;
                }

                return response()->json(['status' => false, 'message' => $reason]);
            }
            else {
                return response()->json(['status' => false, 'message' => 'Error Submitting the form, Please try again.']);
            }

        } catch (\Exception $e) {
            // Handle any errors that occur
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function cases( Request $request )
    {
        $cases = CourtCase::with([
            'orders' => function ($query) {
                $query->with([
                    'all_status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                    'jobStatus' => function ($jobStatusQuery) {
                        $jobStatusQuery->with([
                            'settings',
                            'server',
                            'servee'
                        ]);
                    }
                ])->orderBy('updated_at', 'DESC');
            },
            'jurisdiction_info',
        ],
        )->orderBy('id', 'DESC')->limit(10)->get();

        $cases->each(function ($case) {
            if ($case->orders->isNotEmpty()) {
                $case->last_activity = $case->orders->first()->updated_at;
            } else {
                $case->last_activity = null;
            }
        });

        return view('client.cases', compact('cases'));
    }

    public function case_details( $id )
    {
        $case = CourtCase::with(
            [
                'orders' => function ($query) {
                    $query->with([
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'ca_court',
                        'non_ca_courts',
                        'jobStatus' => function ($jobStatusQuery) {
                            $jobStatusQuery->with([
                                'settings',
                                'server',
                                'servee'
                            ]);
                        }
                    ])->orderBy('updated_at', 'DESC');
                },
                'jurisdiction_info',
            ],
        )->where('id', $id)->first();

        $jurData = Court::find($case->jurisdiction);        
        $jurisdictionName = $jurData->court_name;
        $attorney = $case->attorney;

        if ($case) {
            
            foreach ($case->orders as $order) {
                $court = $case->fetchCourt($order, $case->jurisdiction);
                
                $order->court = $court;
                $case->court = $court;
            }
        }

        $userInfo = admin::find(session('admin_id'));

        return view('client.case_details', compact('case', 'userInfo','jurisdictionName','attorney'));
    }

    public function zip_code_details( $zip_code )
    {
        $zipCodes = ZipCode::where('zip_code', $zip_code)->with('subpoena_courts')->first();

        if (!empty($zipCodes)) {
            // Handle any errors that occur
            return response()->json([
                'success' => true,
                'message' => 'Records Found',
                'zipCodes' => $zipCodes
            ], 200);
        } else {
            // Handle any errors that occur
            return response()->json([
                'success' => false,
                'message' => 'No data Found',
            ], 500);
        }
        

        return view('client.case_details', compact('zipCodes', 'userInfo'));
    }

    public function subpoena(Request $request)
    {
        return view('client.subpoena');
    }

    public function fetch_zip_price( Request $request )
    {
        $zipCode = $request->input('zipCode');
        $jobId = $request->input('jobId');
        $serviceId = $request->input('serviceId');

        $jobInfo = OrderJobsStatus::where('job_id', $jobId)->first();

        $feeInfo = PriceZone::where('zip_code', $zipCode)->first();

        $serviceInfo = ServiceType::find($serviceId);

        if( !empty($feeInfo) ) 
        {
            if (Str::contains($serviceInfo->name, 'Routine')) {
                $fee = $feeInfo->routine;
            } elseif (Str::contains($serviceInfo->name, 'Priority')) {
                $fee = $feeInfo->priority;
            } elseif (Str::contains($serviceInfo->name, 'Urgent')) {
                $fee = $feeInfo->urgent;
            } else {
                $fee = $feeInfo->on_demand;
            }
    
            return response()->json([
                'success' => true,
                'fee' => $fee
            ]);
        } else {
            return response()->json([
                'success' => false,
            ]);
        }
    }

    public function subpoena_order_details()
    {
        $orders = order::with('case', 'servees')->where('order_type', order::TYPE_SUBPOENA_FORM)->where('status', order::STATUS_PENDING)->orderBy('created_at', 'desc')->get();
        return view('client.subpoena_order_details', compact('orders'));
    }

    public function subpoenaorder_details_view($id)
    {
        $servees = serve::where('order_id', $id)->get();
        return view('client.subpoena_order_details_view', compact('servees', 'id'));
    }

    public function subpoenaorder_download($order_id, $servee_id)
    {

        // Retrieve the files for the given order_id and servee_id
        $orderfiles = OrderFile::where('order_id', $order_id)->where('servee_id', $servee_id)->get();
        // Create a new zip archive
        $zip = new \ZipArchive();
        $zipFileName = time() . '-orderfiles.zip';
        if ($zip->open(storage_path('app/public/pdfs/' . $zipFileName), ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            // Add each file to the zip archive
            foreach ($orderfiles as $orderfile) {
                $file_path = storage_path('app/public/pdfs/' . basename($orderfile->file_path));
                $filename = basename($file_path);
                if (file_exists($file_path)) {
                    $zip->addFile($file_path, $filename); // Assuming file_name is the name you want to give inside the zip
                }
            }
            // Close the zip file
            $zip->close();
            return response()->download(storage_path('app/public/pdfs/' . $zipFileName), $zipFileName)->deleteFileAfterSend(true);
        } else {
            return response()->json(['message' => 'Failed to create zip file'], 500);
        }
    }

    public function savePdf(Request $request)
    {
        $request->validate([
            'pdf' => 'required|file|mimes:pdf'
        ]);

        $serveedata = json_decode($request->servee, true);
        $filepath = $serveedata['form']['file_path'];
        $filename = pathinfo($filepath, PATHINFO_FILENAME);

        $pdf = $request->file('pdf');

        $image = $pdf;
        $ext = $image->extension();
        $image_name = $request->post('title');
        $image_name = md5(mt_rand()) . '_' . str_replace(' ', '-', $image_name) . '.' . $ext;
        $mc025name = config('forms.subpoena.mc_025.name');

        $order = new OrderFile();
        $order->order_id = session('order_id');
        $order->servee_id  = $serveedata['servee_id'];
        $order->order_type  = "subpoena";
        $order->file_type  = $filename;
        if ($request->newpath ==  $mc025name) {
            $order->file_type  = SubpoenaForm::MC_025;
            $order->file_name  = SubpoenaForm::MC_025;
        }
        $order->file_path  = $image_name;
        $order->attachment_no  = $request->attachment_no;
        $order->save();
        if ($order->save()) {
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
            $filesname = 'apmaas/' . $image_name;

            $mime_type = mime_content_type($image->path());
            try {
                $result = $s3->putObject([
                    'Bucket'      => $bucket,
                    'Key'         => $filesname,
                    'Body'        => fopen($image->path(), 'r'),
                    'ContentType' => $mime_type, // Set the Content-Type header
                ]);
            } catch (Exception $e) {
            }

            try {
                $results = $s3->getObject([
                    'Bucket' => $bucket,
                    'Key'    => $filesname,
                ]);
            } catch (Exception $e) {
            }

            $getcnt = base64_encode($results['Body']->getContents());
        }
        return response()->json(['message' => 'PDF saved successfully', 'path' => $filesname]);
    }

    public function getuniquecountry($countyCode, $jurisdiction)
    {
        $endkey = '/recipients/' . $countyCode . '/requirements';
        $jdata = Http::get(env('SIMPLIFILE_ENDPOINT') . $endkey . '?key=' . env('SIMPLIFILE_KEY'));
        $data = json_decode($jdata);
        foreach ($data->recipientRequirements->instruments as $val) {
            if ($val->instrument == $jurisdiction) {
                return [$val, $data->recipientRequirements->enumerations];
            }
        }
    }

    public function getInput($type, $isRequire, $label, $fieldName, $option = [], $count = 0, $helperDocumentCount = 0)
    {
        $required = $isRequire == 'ALWAYS' ? 'required' : '';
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
                <label>' . $label . ' :' . $isRequireSign . '</label>
                <select ' . $required . ' class="form-control" name="' . $fieldName . '" id="' . $fieldId . '">
                ' . $optionfileds . '
                </select>
            </div>';
            } else {
                return "Require option values";
            }
        } else if ($type == 'STRING') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $fields .= '<div class="col-md-12 mb-3" id="' . $blogId . '">
            <label>' . $label . ' :' . $isRequireSign . '</label>
                <input ' . $required . ' type="text" class="form-control"  name="' . $fieldName . '" id="' . $fieldId . '" placeholder="' . $label . '">
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        } else if ($type == 'INTEGER') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $fields .= '<div class="col-md-12 mb-3" id="' . $blogId . '">
            <label>' . $label . ' :' . $isRequireSign . '</label>
                <input ' . $required . ' type="number" class="form-control" name="' . $fieldName . '"  id="' . $fieldId . '" placeholder="' . $label . '">
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        } else if ($type == 'BOOLEAN') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $fields .= '<div class="col-md-12 mb-3" id="' . $blogId . '">
                <label>' . $label . ' :' . $isRequireSign . '</label>
                <input ' . $required . ' type="radio" name="' . $fieldName . '"  id="' . $fieldId . '" placeholder="' . $label . '" value="Yes"> Yes
                <input ' . $required . ' type="radio" name="' . $fieldName . '"  id="' . $fieldId . '" placeholder="' . $label . '" value="No"> No
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        } else if ($type == 'DOCUMENT') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $fields .= '<div class="col-md-6 mb-3" id="' . $blogId . '">
                <label>Main Document Name:' . $isRequireSign . '</label>
                <input ' . $required . ' type="text" name="documentname[]" class="form-control"  id="' . $fieldId . '" placeholder="Main Document Name" required="required"/> 
                <span id="organization_name_error" class="text-danger"></span>
                </div>
            <div class="col-md-4 mb-3" id="' . $blogId . '">
                <label>Upload document:' . $isRequireSign . '</label>
                <input ' . $required . ' type="file" name="document[]"  id="' . $fieldId . '" accept="application/pdf" placeholder="' . $label . '" required="required" onchange="getFileData(this, ' . $count . ');"/> 
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        } else if ($type == 'HELPER_DOCUMENT') {
            $isRequireSign = $isRequire == 'ALWAYS' ? '<span style="color:red;">*</span>' : '';
            $requiedStatus = $isRequire == 'ALWAYS' ? 'required' : 'required';
            $fields .= '<div class="col-md-6 mb-3 helperdocname" id="' . $blogId . '">
                <label>Helper Document ' . $helperDocumentCount . $isRequireSign . '</label>
                <input ' . $required . ' type="text" name="documentname[]" class="form-control"  id="' . $fieldId . '"  placeholder="' . $label . '" value="' . $label . '" ' . $requiedStatus . '/> 
                <span id="organization_name_error" class="text-danger"></span>
                </div>
                <div class="col-md-4 mb-3 helperdoc" id="' . $blogId . '">
                <label>Upload document</label>
                <input ' . $required . ' type="file" name="document[]"  id="' . $fieldId . '" accept="application/pdf" placeholder="' . $label . '" ' . $requiedStatus . ' onchange="getFileData(this, ' . $count . ');"/> 
                <span id="organization_name_error" class="text-danger"></span>
            </div>';
        }

        return $fields;
    }

    public function e_recording_order(Request $request)
    {
        $counties = ERecordingCounties::selectRaw('recipientID, MAX(id) as id, MAX(name) as name, MAX(state) as state, MAX(link) as link, MAX(document_type) as document_type')
            ->where('status', 1)
            ->groupBy('recipientID')
            ->get();


        $step = !empty(session('step')) ? session('step') : 1;
      
        $docs = [];
        $formData = [];
        $recorddata = [];
        $order = [];
        if (session('order_id')) {
            $orderDetails = order::where('id', session('order_id'))->where('order_type', order::TYPE_ERECORDING_FORM)->first();
            if (empty($orderDetails)) {
                return redirect()->route('reset_order', ['type' => order::TYPE_ERECORDING_FORM]);
            }
            $order = order::where('id', session('order_id'))->first();
            $recorddata=RecordData::where('order_id', session('order_id'))->first();
            $docs = ERecordingCounties::where('recipientID', $order->county_id)
            ->whereNotIn('document_type', function ($query) use ($order) {
                $query->select('doc_id')
                ->from('e_records')
                ->where('order_id', $order->id); // Add the condition for order_id
            })
            ->get();
            $erecord = ERecord::where('order_id', session('order_id'))->orderBy('created_at', 'desc')->first();
            $condition =  $this->getuniquecountry($order->county_id, $erecord->doc_id);
            $formData = '';
            $helperDocumentCount = 1;
            if (!empty($condition)) {
                foreach ($condition[0]->requirements as $inputd) {
                    if ($inputd->type == 'ENUMERATED' && $inputd->required != 'IF_AVAILABLE') {
                        foreach ($condition[1] as $optionval) {
                            if ($optionval->path == $inputd->path) {
                                $optionvalue = $optionval->options;
                                $formData .= $this->getInput('radio', $inputd->required, $inputd->label, $inputd->path, $optionvalue);
                            }
                        }
                    } elseif ($inputd->type == 'STRING' && $inputd->required != 'IF_AVAILABLE') {
                        $formData .= $this->getInput('STRING', $inputd->required, $inputd->label, $inputd->path);
                    } elseif ($inputd->type == 'INTEGER' && $inputd->required != 'IF_AVAILABLE') {
                        $formData .= $this->getInput('INTEGER', $inputd->required, $inputd->label, $inputd->path);
                    } elseif ($inputd->type == 'BOOLEAN' && $inputd->required != 'IF_AVAILABLE') {
                        $formData .= $this->getInput('BOOLEAN', $inputd->required, $inputd->label, $inputd->path);
                    } elseif ($inputd->type == 'HELPER_DOCUMENT') {
                        $formData .= $this->getInput('HELPER_DOCUMENT', $inputd->required, $inputd->label, strtolower(str_replace(" ", "_", $inputd->label)), [], 0, $helperDocumentCount);
                        $helperDocumentCount++;
                    }  
                }
            }
        }

        return view('client.e_recording_order', compact('counties', 'step', 'docs', 'formData','order','recorddata'));
    }

    public function getDcument($county_id)
    {
        $docs = ERecordingCounties::where('recipientID', $county_id)->get();
        $selected_doc_id = '';
        
        if (session('order_id')) {
            $eRecords = ERecord::where('order_id',session('order_id'))->first();
            if ($eRecords != '') {
                $selected_doc_id = $eRecords->doc_id;
            }
        }
        $docs['selected_doc_id'] = $selected_doc_id;
        return response()->json($docs);
    }


    public function subpoena_order(Request $request)
    {
        $ca_at = null;
        $orderInfo = null;
        $caseInfo = null;
        $parties = [];
        $par = [];

        $step = !empty(session('step')) ? session('step') : 1;
        $order_settings = [];
        $subpoena_forms = [];

        if (!empty(session('order_id'))) {
            $orderDetails = order::where('id', session('order_id'))->where('order_type', order::TYPE_SUBPOENA_FORM)->first();
            if (empty($orderDetails)) {
                return redirect()->route('reset_order', ['type' => order::TYPE_SUBPOENA_FORM]);
            }
            $orderInfo = order::with('order_setting')->with('subpoena_form')->with('subpoena_court')->find(session('order_id'));

            if (!empty($orderInfo->order_setting)) {
                foreach ($orderInfo->order_setting as $key => $data) {
                    $order_settings[$data->servee_id][$data->keys] = $data;
                }
            }
            if (!empty($orderInfo->subpoena_form)) {
                foreach ($orderInfo->subpoena_form as $key => $data) {
                    if ($data->subpoena_id != 1) {
                        $subpoena_forms[$data->servee_id] = $data->subpoena_id;
                    }
                }
            }
            $caseInfo = CourtCase::find(session('case_id'));
        }

        if (!empty(session('case_id'))) {
            if (!empty($caseInfo->case_no)) {
                $par = party::where('case_no', $caseInfo->case_no)
                    ->get();

                $parties = party::where(['case_no' => $caseInfo->case_no])
                    ->whereNotNull('type')
                    ->whereNotNull('role')
                    ->get();
            } else {
                $par = party::where('order_id', session('order_id'))
                    ->get();

                $parties = party::where('order_id', session('order_id'))
                    ->whereNotNull('type')
                    ->whereNotNull('role')
                    ->get();
            }
        }

        $s_d = serve::where(['order_id' => session('order_id')])
            ->get();

        $serve = serve::where(['order_id' => session('order_id')])
            ->get();

        $ca = CourtCase::where('order_id', session('order_id'))
            ->orWhere('id', session('case_id'))
            ->first();

        if (!empty($ca)) {
            $ca_at = OrderAttorneyAddress::with('state_details')->where('order_id', session('order_id'))->first();
        }

        $att = [];
        $userInfo = admin::find(session('admin_id'));
        if (!empty($userInfo) && ($userInfo->role == admin::ROLE_STAFF || $userInfo->role == admin::ROLE_ATTORNEY_ADMIN || $userInfo->role == admin::ROLE_STAFF_ADMIN || $userInfo->role == admin::ROLE_ATTORNEY_STAFF_MEMBER || $userInfo->role == admin::ROLE_STAFF_MEMBER)) {
            $att = Attorney::where('owner_id', session('admin_id'))->orWhere('admin_id', session('admin_id'))->get();
        } elseif (!empty($userInfo) && $userInfo->role == admin::ROLE_OWNER_ADMIN) {
            $att = Attorney::where('owner_id', session('admin_id'))->orWhere('admin_id', session('admin_id'))->get();
        } else {
            $att = Attorney::get();
        }

        $jur = XmlCallController::allCourts();

        $subpoenaform = SubpoenaForm::where('status', SubpoenaForm::STATUS_ACTIVE)->get();
        $allSubpoenaServee = SubpoenaServee::where('order_id', session('order_id'))->where('servee_id', null)->first();
        $SubpoenaServee = SubpoenaServee::where('order_id', session('order_id'))->get();
        $cacourt = SubpoenaCourt::where('state', 'CA')->get();
        $noncacourt = Court::where('state', '<>', 'CA')->get();
        $orderdata = order::with('non_ca_courts')->where('id', session('order_id'))->first();
        $subuserdata = admin::where('owner_id',session('admin_id'))->get();
        $states = State::get();
        $courts = Court::where('custom', 0)->get();
        return view('client.subpoena_order', compact('orderInfo', 'order_settings', 'subpoena_forms', 'par', 'parties', 'ca', 'jur', 'ca_at', 'att', 'step', 's_d', 'serve', 'subpoenaform', 'SubpoenaServee', 'allSubpoenaServee', 'cacourt', 'noncacourt', 'orderdata','subuserdata','states','courts'));
    }

    public function generate_sig(Request $request)
    {
        $name = $request->input('name');
        $selectedFont = $request->input('font');

        $fontDirectory = public_path('signature-fonts');

        $fontFilePath = "{$fontDirectory}/{$selectedFont}.ttf";
        if (!file_exists($fontFilePath)) {
            return response()->json(['error' => 'Font file not found'], 404);
        }

        $img = Image::create(400, 100, '#ffffff');
        $img->text($name, 200, 50, function ($font) use ($fontFilePath) {
            $font->file($fontFilePath);
            $font->size(24);
            $font->color('#000000');
            $font->align('center');
            $font->valign('middle');
        });

        // Save image to public directory
        $imagePath = "signature/{$name}.png";
        $img->save(public_path($imagePath));
        $imagePaths = url($imagePath);

        // Return response with image download
        return response()->json(['message' => 'Image saved successfully', 'imagePath' => $imagePaths]);
    }

    public function dashboard()
    {
        $orders = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                        'case',
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'ca_court',
                    'non_ca_courts',
                    ]);
                if (session('admin_role') == admin::ROLE_OWNER_ADMIN || session('admin_role') == admin::ROLE_STAFF) {
                    $query->whereHas('user', function ($subQuery) {
                        $subQuery->where('id', session('admin_id'));
                    });
                }
            },
            'settings',
            'server',
            'servee'
        ])
        ->whereHas('order', function ($query) {
            if (session('admin_role') == admin::ROLE_OWNER_ADMIN || session('admin_role') == admin::ROLE_STAFF) {
                $query->where('orders.user_id', session('admin_id'));
            }
        })->get();
                
        $cases = CourtCase::with([
            'orders' => function ($query) {
                $query->with([
                    'all_status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                    'jobStatus' => function ($jobStatusQuery) {
                        $jobStatusQuery->with([
                            'settings',
                            'server',
                            'servee'
                        ]);
                    }
                ])->orderBy('updated_at', 'DESC');
            },
            'jurisdiction_info',
        ],
        )->orderBy('id', 'DESC')->limit(10)->get();

        if (session('admin_role') == admin::ROLE_OWNER_ADMIN || session('admin_role') == admin::ROLE_STAFF) {    

            $draftOrders = Order::where('status', order::STATUS_DRAFT)->where('user_id', session('admin_id'))->with('case')->get();
        }
        else {    

            $draftOrders = Order::where('status', order::STATUS_DRAFT)->with('case')->get();
        }

        $allOrders = [
            'incoming' => [],
            'pending' => [],
            'executed' => [],
            'completed' => []
        ];

        foreach ($orders as $order) {
            switch ($order->status) {
                case OrderJobsStatus::STATUS_INCOMING:

                    $allOrders['incoming'][] = $order;
                    break;
                case OrderJobsStatus::STATUS_PENDING:
                    $allOrders['pending'][] = $order;
                    break;
                case OrderJobsStatus::STATUS_EXECUTED:
                    $allOrders['executed'][] = $order;
                    break;
                case OrderJobsStatus::STATUS_COMPLETED:
                    $allOrders['completed'][] = $order;
                    break;
                default:
                    break;
            }
        }

        $recentOrders = $orders->sortByDesc('created_at')->take(5);
        
        $incomingTitle = 'Incoming';
        if (session('admin_role') == admin::ROLE_OWNER_ADMIN || session('admin_role') == admin::ROLE_STAFF) {
            $incomingTitle='Submitted';
        }
        
        return view('client.dashboard', compact('allOrders', 'recentOrders', 'draftOrders', 'cases','incomingTitle'));
    }

    public function settings()
    {
        $customerId = '';
        $userInfo = admin::with('adminInfo')->find(session('admin_id'));
        $ch = curl_init();

        if ($userInfo->role == admin::ROLE_OWNER_ADMIN || $userInfo->role == admin::ROLE_SUPER_ADMIN) {
            $customerId = $userInfo->adminInfo->stax_customer_id;
            $paymentMethod = $userInfo->adminInfo->payment_token;
            $ownerId = $userInfo->id;
        } else {
            $ownerInfo = admin::with('adminInfo')->find($userInfo->owner_id);
            $ownerId = $userInfo->owner_id;
            $customerId = $ownerInfo->adminInfo->stax_customer_id;
            $paymentMethod = $ownerInfo->adminInfo->payment_token;
        }

        curl_setopt($ch, CURLOPT_URL, env('STAX_BACKEND_ENDPOINT') . "payment-method/" . $paymentMethod);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Get HTTP response code

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Bearer " . env('STAX_BACKEND_KEY'),
            "Accept: application/json"
        ));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Get HTTP response code
        curl_close($ch);
        
        // Debug step 3: Check the parsed response to see if it's valid JSON
        $paymentInfo = json_decode($response, true);

        $settings = Setting::where('key', 'sign')->first();

        return view('client.settings', compact('userInfo', 'paymentInfo', 'ownerId', 'customerId', 'settings'));
    }

    public function clientProfile(Request $request)
    {     
        $userInfo = admin::with('adminInfo')->find(session('admin_id'));   
        $activeTab = !empty($request->get('tab')) ? $request->get('tab') : 'profile';

        $adminData = admin::with([
            'admin_info_single', 
            'adminInfo' => function ($query) {
            $query->with([
                'paymentFrequency'
            ]);
        }, 'attorney_info'])->where('id', $userInfo->id)->first();
        $payment_frequency = PaymentFrequency::all();
        $offices = Office::where('status', '1')->with('office_hours')->get();
        // Example usage
        $customerId = $adminData->adminInfo->stax_customer_id ?? '' ; // The tokenized payment method
        $paymentToken = $adminData->adminInfo->payment_token ?? ''; // The tokenized payment method
        $paymentInfo = ($customerId && $paymentToken) ? $this->getPaymentMethods($customerId, $paymentToken)[0] : null;

        $settings = Setting::where('key', 'sign')->first();
        $ownerId = '';

         // Check the user's role and return the corresponding view
        if ($userInfo->role == admin::ROLE_OWNER_ADMIN){
            return view('client.user.user_details', compact(
                'userInfo', 
                'customerId',
                'activeTab', 
                'adminData', 
                'payment_frequency', 
                'paymentInfo', 
                'offices'
            ));
        } else if ($userInfo->role == admin::ROLE_STAFF){
            return view('client.account.account_user_details', compact(
                'userInfo', 
                'customerId',
                'activeTab', 
                'adminData', 
                'payment_frequency', 
                'paymentInfo', 
                'offices'
            ));
        } else {
            return view('client.settings', compact(
                'userInfo', 
                'customerId',
                'activeTab', 
                'adminData', 
                'payment_frequency', 
                'paymentInfo', 
                'offices', 
                'settings',
                'ownerId',
            ));
        }
    }

    public function getPaymentMethods($customerId, $paymentToken) {
        $apiUrl = env('STAX_PAYMENT_ENDPOINT') . '/' . $customerId . '/payment-method';
        $apiKey = env('STAX_BACKEND_KEY');  // Replace with your Stax API key
    
        $client = new Client();
    
        try {
            // Make the GET request to retrieve payment methods
            $response = $client->request('GET', $apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Accept'        => 'application/json',
                    'Payment-Token' => $paymentToken  // Include the payment token in the headers
                ]
            ]);
    
            // Decode the response into an array
            $paymentMethods = json_decode($response->getBody(), true);
    
            // Return the payment methods
            return $paymentMethods;
    
        } catch (\Exception $e) {
            // Handle errors
            return 'Error: ' . $e->getMessage();
        }
    }

    public function place_order()
    {
        
        $ca_at = null;
        $orderInfo = null;
        $caseInfo = null;
        $parties = [];
        $par = [];

        $step = !empty(session('step')) ? session('step') : 1;

        if (!empty(session('order_id'))) {
            $orderDetails = order::where('id', session('order_id'))->where('order_type', order::TYPE_PROCESS_SERVING)->first();
            if (empty($orderDetails)) {
                return redirect()->route('reset_order', ['type' => order::TYPE_PROCESS_SERVING]);
            }
            $orderInfo = order::find(session('order_id'));
            $caseInfo = CourtCase::find(session('case_id'));
        }


        if (!empty(session('case_id'))) {
            if (!empty($caseInfo->case_no)) {
                $par = party::where('case_no', $caseInfo->case_no)
                    ->get();

                $parties = party::where(['case_no' => $caseInfo->case_no])
                    ->whereNotNull('type')
                    ->whereNotNull('role')
                    ->get();
            } else {
                $par = party::where('order_id', session('order_id'))
                    ->get();

                $parties = party::where('order_id', session('order_id'))
                    ->whereNotNull('type')
                    ->whereNotNull('role')
                    ->get();
            }
        }
        $oldLeadClientPartyId =  $parties ? $parties->where('l_client', 'yes')
        ->where('serve_party', 0)
        ->pluck('existing_party_id')->first() : '';

        $s_d = serve::where(['order_id' => session('order_id')])
            ->get();

        $serve = serve::where(['order_id' => session('order_id')])
            ->get();

        $ca = CourtCase::where('order_id', session('order_id'))
            ->orWhere('id', session('case_id'))
            ->first();

        if (!empty($ca)) {
                $ca_at = OrderAttorneyAddress::where('order_id', session('order_id'))->first();
        }      

        $clientInfos = Admin::whereIn('role', [Admin::ROLE_OWNER_ADMIN, Admin::ROLE_STAFF])->where('account_status', 1)->where('verified', 1)->get();
        
        $att = [];
        $userInfo = admin::find(session('admin_id'));
        if (!empty($userInfo) && ($userInfo->role == admin::ROLE_STAFF || $userInfo->role == admin::ROLE_ATTORNEY_ADMIN || $userInfo->role == admin::ROLE_STAFF_ADMIN || $userInfo->role == admin::ROLE_ATTORNEY_STAFF_MEMBER || $userInfo->role == admin::ROLE_STAFF_MEMBER)) {
            $att = Attorney::where('owner_id', session('admin_id'))->orWhere('admin_id', session('admin_id'))->get();
        } elseif (!empty($userInfo) && $userInfo->role == admin::ROLE_OWNER_ADMIN) {
            $att = Attorney::where('owner_id', session('admin_id'))->orWhere('admin_id', session('admin_id'))->get();
        } else {
            $att = Attorney::get();
        }
        $admin_role = session('admin_role');
        if($admin_role == admin::ROLE_OWNER_ADMIN){
            $userdata = admin::where('owner_id',session('admin_id'))->get();

        }else if($admin_role == admin::ROLE_STAFF){
            $user = admin::select('owner_id')->where('id',session('admin_id'))->first();
            $userdata = admin::where('owner_id',$user->id)->get();
        }else{
            $order_user_id = order::where('id',session('order_id'))->first();
            $user_owner_id = isset($order_user_id->user) ? $order_user_id->user->id : 0;
            $userdata = admin::where('owner_id', $user_owner_id)->get();
        }

        $priceZone = PriceZone::get();

        $priceZones = [];
        foreach( $priceZone as $zone )
        {
            $priceZones[$zone['zip_code']] = $zone;
        }

        $courts = Court::where('status', '1')->where('custom', 0)->get();

        $clientInfos = Admin::whereIn('role', [Admin::ROLE_OWNER_ADMIN, Admin::ROLE_STAFF])->get();

        $attorney_id = isset($ca_at) ? $ca_at->attorney_id : null;
        return view('client.place_order', compact('userInfo','clientInfos' ,'orderInfo', 'par', 'parties', 'ca', 'courts', 'ca_at', 'att', 'step', 's_d', 'serve','userdata', 'priceZones','attorney_id','oldLeadClientPartyId'));
    }

    public function step1()
    {
        return view('client.step1');
    }

    public function step2()
    {
        return view('client.step2');
    }

    public function step3()
    {
        return view('client.step3');
    }

    public function step4()
    {
        return view('client.step4');
    }

    public function step5()
    {
        return view('client.step5');
    }

    public function step6()
    {
        return view('client.step6');
    }

    public function closed_order()
    {
        $query = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                        'case',
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'ca_court',
                        'non_ca_courts',
                    ]);
            },
            'settings',
            'server',
            'servee'
        ])->where('status', OrderJobsStatus::STATUS_COMPLETED);

        switch (session('admin_role')) {
            case admin::ROLE_SUPER_ADMIN:
            case admin::ROLE_ATTORNEY_ADMIN:
            case admin::ROLE_STAFF_ADMIN:
            case admin::ROLE_ATTORNEY_STAFF_MEMBER:
            case admin::ROLE_STAFF_MEMBER:
                $orders = $query->get();
            default:
                $query->whereHas('order', function ($q) {
                    $q->where('user_id', session('admin_id'));
                });
                $orders = $query->get();
        }

        return view('client.closed_orders', compact('orders'));
    }

    public function order()
    {
        $query = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                ]);
            },
            'settings',
            'server',
            'servee'
        ])->where('status', OrderJobsStatus::STATUS_INCOMING);

        switch ( session('admin_role') ) {
            case admin::ROLE_SUPER_ADMIN:
            case admin::ROLE_ATTORNEY_ADMIN:
            case admin::ROLE_STAFF_ADMIN:
            case admin::ROLE_ATTORNEY_STAFF_MEMBER:
            case admin::ROLE_STAFF_MEMBER:
                $orders = $query->get();

                return view('client.admin.incoming_order', compact('orders'));    
                break;
            
            default:
                $query->whereHas('order', function ($q) {
                    $q->where('user_id', session('admin_id'));
                });
                $orders = $query->get();
                
                return view('client.order', compact('orders'));
                break;
        }
    }

    public function executedOrder()
    {
        $query = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                ]);
            },
            'settings',
            'server',
            'servee'
        ])->where('status', 'executed');

        switch ( session('admin_role') ) {
            case admin::ROLE_SUPER_ADMIN:
            case admin::ROLE_ATTORNEY_ADMIN:
            case admin::ROLE_STAFF_ADMIN:
            case admin::ROLE_ATTORNEY_STAFF_MEMBER:
            case admin::ROLE_STAFF_MEMBER:
                $orders = $query->get();

                return view('client.admin.executed_order', compact('orders'));    
                break;
            
            default:
                $query->whereHas('order', function ($q) {
                    $q->where('user_id', session('admin_id'));
                });
                $orders = $query->get();
                
                return view('client.order', compact('orders'));
                break;
        }
    }

    public function orderView(Request $req, $id)
    {

        $jxml = "<?xml version=\"1.0\" ?>
            <auth>
                <ldapikey>" . env("LDMAX_API_KEY") . "</ldapikey>
                <custid>cw</custid>
                <func>SEARCHCASES</func>
                <filters>
                    <filter>
                        <param>cases.active</param>
                        <qualifier>=</qualifier>
                        <value>1</value>
                    </filter>
                    <filter>
                        <param>cases.instance</param>
                        <qualifier>=</qualifier>
                        <value>" . $id . "</value>
                    </filter>
                </filters>
                <agencylogin>1</agencylogin>
            </auth>";

        $ldserver = env('LDMAX_SERVER');

        $options = array(
            'cache_wsdl' => 0,
            'uri' => "urn:ld",
            'compression' => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE,
            'trace' => 1,
            'stream_context' => stream_context_create(array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            ))
        );

        try {
            $client = new SoapClient("https://" . $ldserver . "/doldmaxservices.wsdl", $options);
            $client->__setLocation("https://" . $ldserver . "/doldmaxservices.php");

            $result = $client->doFunction($jxml);

            $res = simplexml_load_string($result);

            $order = json_decode(json_encode($res), true);
            $order = $order['Case'];

            foreach ($order as $key => $orderMain) {
                $ldmaxId = $order['CaseID'];

                $order['orderInfo'] = order::with('case', 'servees', 'jobStatus')->where('ldmax_id', $ldmaxId)->first();
            }

            $jobid = [];
            foreach ($order['orderInfo']->jobStatus as $key => $value) {
                $jobid[$value->job_id] = $value;
            }

        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }

        return view('client.orderdetail', compact('order', 'id', 'jobid'));
    }

    public function get_job_info($jobId, $orderId)
    {
        $jxml = "<?xml version=\"1.0\" ?>
            <auth>
                <ldapikey>" . env("LDMAX_API_KEY") . "</ldapikey>
                <custid>cw</custid>
                <func>SEARCHJOBS</func>
                <filters>
                    <filter>
                        <param>jobs.instance</param>
                        <qualifier>=</qualifier>
                        <value>" . $jobId . "</value>
                    </filter>
                </filters>
                <agencylogin>1</agencylogin>
            </auth>";

        $ldserver = env('LDMAX_SERVER');

        $options = array(
            'cache_wsdl' => 0,
            'uri' => "urn:ld",
            'compression' => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE,
            'trace' => 1,
            'stream_context' => stream_context_create(array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            ))
        );

        try {
            $client = new SoapClient("https://" . $ldserver . "/doldmaxservices.wsdl", $options);
            $client->__setLocation("https://" . $ldserver . "/doldmaxservices.php");

            $result = $client->doFunction($jxml);

            $res = simplexml_load_string($result);

            $ju = [];
            $jur = XmlCallController::allCourts();

            $order = json_decode(json_encode($res), true);

            $order['orderInfo'] = order::with('case', 'servees', 'jobStatus', 'user')->where('id', $orderId)->first();

            foreach ($jur as $ju) {
                if ($ju->CourtID == $order['orderInfo']->case->jurisdiction) {
                    $jurdName = $ju;
                }
            }
            return $order;
        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }
    }

    public function dispatch_email(Request $request, $zipcode, $jobId, $id)
    {
        $zipdatas = ZipData::where('zipcode', $zipcode)->first();
        $case = CourtCase::where('order_id', $id)->first();
        $order = order::find($id);

        $jobInfo = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                ]);
            },
            'settings',
            'server',
            'servee',
            'all_status',
            'all_status.status'
        ])->where('job_id', $jobId)->first();

        $service = $jobInfo->attempt_type;

        $str = '';
        $docs = document::where('order_id', $id)->get();
        foreach ($docs as $doc) {
            $str .= $doc->d_title . "\n";
        }

        $str2 = '';
        $serve = serve::where('order_id', $id)->get();
        foreach ($jobInfo->servee as $servedoc) {
            $str2 .= "For: " . $servedoc->p_t_serve . ", " . $servedoc->role . "\n";
            $addresses = json_decode($servedoc->address);
            $str2 .= "At: " . implode("\n", $addresses);
            $str2 .= "\n";
        }

        $subject = 'You Have A New ' . $service . ': ' . $jobId . '; from Countrywide Process, LLC';

        $mail = Mail::send('client.mail.dispatchemail', ['orderid' => $jobId, 'id' => $id, 'jobInfo' => $jobInfo, 'str' => $str, 'str2' => $str2], function ($message) use ($zipdatas, $subject) {
            $message->to(env('ADMIN_INFO_EMAIL'))->subject($subject);
        });

        $mail = Mail::send('client.mail.dispatchemail', ['orderid' => $jobId, 'id' => $id, 'jobInfo' => $jobInfo, 'str' => $str, 'str2' => $str2], function ($message) use ($zipdatas, $case) {
            $email = $case->case_title ? $zipdatas->email : $zipdatas->email;
            $message->to($email)->subject("Order Dispatch");
        });

        return redirect()->back();
    }

    public function pending_order()
    {
        $query = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                        'case',
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'ca_court',
                        'non_ca_courts',
                    ]);
            },
            'settings',
            'server',
            'servee'
        ])->where('status', OrderJobsStatus::STATUS_PENDING);

        if (session('admin_role') == admin::ROLE_OWNER_ADMIN || session('admin_role') == admin::ROLE_STAFF) {
            $query->whereHas('order', function ($q) {
                $q->where('user_id', session('admin_id'));
            });
            $orders = $query->get();
        } else {
            $orders = $query->get();
        }

        return view('client.pending_order', compact('orders'));
    }

    public function draft_order()
    {
        $jur = XmlCallController::allCourts();
        if (session('admin_role') == admin::ROLE_OWNER_ADMIN || session('admin_role') == admin::ROLE_STAFF) {        
            $orders = order::with('case')->where('status', 'draft')->where('user_id', session('admin_id'))->get();
        } else {        
            $orders = order::with('case')->where('status', 'draft')->get();
        }

        return view('client.draft_order', compact('orders', 'jur'));
    }

    /**
     * Forget Password
     */

    public function forgot_Pass($verifyCode = null)
    {
        if ($verifyCode == null) {
            return view('client.forgot_password');
        } else {
            $check_code = admin::where('email_verify_code', $verifyCode)->first();

            if ($check_code != null) {
                return view('client.change_password', compact('verifyCode'));
            } else {
                Session()->flash('error', 'Please Verify Your Email Properly');
                return view('client.forgot_password');
            }
        }
    }

    public function forgot_Pass_action(Request $request)
    {
        $request->validate([
            'email' => 'required',
        ]);

        $email = $request->email;

        $check_email = admin::whereEmail($email)->first();

        if (!$check_email) {
            $request->session()->flash('error', 'The email you entered is not valid.');
            return redirect()->back();
        } else {
            $code = Str::random(20);

            admin::whereEmail($email)->update([
                'email_verify_code' => $code,
            ]);

            Mail::send('client.mail.forgot_pass_link', ['email' => $email, 'verifyCode' => $code], function ($message) use ($email) {
                $message->to($email)->subject("Forget Password");
            });

            $request->session()->flash('success', 'Please check your email');
            return redirect()->back();
        }
    }

    public function pass_change_action(Request $request)
    {
        if ($request->password == $request->confirm_password) {
            admin::where('email_verify_code', $request->verifyCode)->update([
                'password' => Hash::make($request->password),
            ]);

            $request->session()->flash('success', 'Password is successfully updated');
            return redirect('/');
        } else {
            $request->session()->flash('error', 'Password & Confirm Password Must Be Same');
            return redirect()->back();
        }
    }

    public function generatePDF($jobId, $id)
    {
        try {

            $order = OrderJobsStatus::with([
                'order' => function ($query) {
                    $query->with([
                        'case',
                        'all_status',
                        'all_status.status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'ca_court',
                        'non_ca_courts',
                    ]);
                },
                'settings',
                'server',
                'servee',
                'all_status',
                'all_status.status'
            ])->where('job_id', $jobId)->first();

            $document = Document::where('order_id', $id)->get();

            $jurisdictionName = '';

            if ($order && $order->order && $order->order->case) {
                $jurData = Court::find($order->order->case->jurisdiction);
                $jurisdictionName = $jurData->court_name;
            }

            $data = [
                'order' => $order,
                'document' => $document,
                'jurisdictionName' => $jurisdictionName
            ];
            $pdf = PDF::loadView('client.pdf.document', $data);
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream('document.pdf');
        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }
    }

    public function generateInvoiceStatementPDF(Request $request)
    {
        $query = OrderJobsStatus::query();
        $query = $query->with([
            'order' => function ($query) {
                $query->where(
                    'status',
                    'completed'
                )->with([
                        'case',
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'user.adminInfo',
                        'order_setting',
                        'subpoena_form',
                        'ca_court',
                        'non_ca_courts',
                    ]);
            },
            'settings',
            'server',
            'servee'
        ])->where('posted', 1);

        if ($request->has('from_date') && $request->has('to_date')) {
            $fromDate = $request->input('from_date');
            $toDate = $request->input('to_date');

            $query->whereBetween('post_date', [$fromDate, $toDate]);
        }

        if ($request->has('user_id')) {
            $userID = $request->input('user_id');

            // Modify the query to include user_id filtering in the related order
            $query->whereHas('order', function ($query) use ($userID) {
                $query->where('user_id', $userID);
            });
        }

        if ($request->has('invoice_status')) {
            $invoiceStatus = $request->input('invoice_status');

            if ($invoiceStatus == 'open') {
                $query->where('charged', 0);
            } elseif ($invoiceStatus == 'failed') {
                $query->where('charged', 1)->where('failed', 1);
            } elseif ($invoiceStatus == 'paid') {
                $query->where('charged', 1)->where('failed', 0);
            }
        }
        
        $orders = $query->get();

        // Filter based on charged and failed statuses
        $query->where(function ($query) {
            $query->where('charged', 0)
                ->orWhere(function ($query) {
                    $query->where('charged', 1)
                            ->where('failed', 1);
                });
        });

        // Get the filtered orders
        $unpaidOrders = $query->get();
        $totalUnpaidAmount = $unpaidOrders->sum('amount');

        // Calculate date ranges
        $today = Carbon::today();
        $dateRanges = [
            'one_plus' => [$today->copy()->subDays(30), $today],
            'thirty_plus' => [$today->copy()->subDays(60), $today->copy()->subDays(31)],
            'sixty_plus' => [$today->copy()->subDays(90), $today->copy()->subDays(61)],
            'ninety_plus' => [null, $today->copy()->subDays(91)],
        ];

        // Group orders by date ranges
        $dateWiseUnpaid = [];

        foreach ($dateRanges as $range => [$startDate, $endDate]) {
            $filteredOrders = $unpaidOrders->filter(function ($order) use ($startDate, $endDate) {
                $postDate = Carbon::parse($order->post_date);
                if (is_null($endDate)) {
                    return $postDate <= $startDate;
                }
                return $postDate >= $startDate && $postDate <= $endDate;
            });
            $dateWiseUnpaid[$range] = $filteredOrders;
            $dateWiseUnpaidSums[$range] = number_format($filteredOrders->sum('amount'),2,'.','');
        }

        $user = admin::where('id', $request->user_id)->with('adminInfo')->first();

        $statementBatchId = BatchIdController::getNextBatchId('statement');

        $data = [
            'orders' => $orders,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'user' => $user,
            'dateWiseUnpaidSums' => $dateWiseUnpaidSums,
            'totalUnpaidAmount' => number_format($totalUnpaidAmount, 2, '.', ''),
            'statementBatchId' => $statementBatchId
        ];
        
        $pdf = PDF::loadView('client.pdf.invoice-statement', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return response($pdf->stream('invoice-statement.pdf'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Statement-ID', $statementBatchId);
    }

    public function generate_service_copy(Request $request, $jobNumber)
    {
        $order = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                    'order_files',
                ]);
            },
            'settings',
            'server',
            'servee',
            'all_status',
            'all_status.status'
        ])->where('job_id', $jobNumber)->first();
            
        $tempFiles = [];

        if( $order->order->order_type == order::TYPE_SUBPOENA_FORM )
        {
            $files = $order->servee->order_files;
            foreach ($files as $file) {
                $filename = $file->file_path;
                $uniqueId = StringHelper::generateUniqueIdWithPrefix('file_');
                $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
                $shortFilename = $uniqueId . '.' . $fileExtension;
                $shortFilename = str_replace('.', '', substr($shortFilename, 0, strrpos($shortFilename, '.'))) . '.' . $fileExtension;
                $s3FilePath = 'apmaas/' . $filename;
                $tempFilePath = public_path('uploads/' . $shortFilename);
    
                if (!File::exists(public_path('uploads/'))) {
                    File::makeDirectory(public_path('uploads/'), 0755, true);
                }
    
                // Download the file from S3 to the local storage
                $tempFile = Storage::disk('s3')->get($s3FilePath);
                File::put($tempFilePath, $tempFile);
    
                $tempFiles[] = $tempFilePath;
            } 
        } else {
            $files = $order->servee->documents;
            foreach ($files as $file) {
                $filename = $file->document;
                $uniqueId = StringHelper::generateUniqueIdWithPrefix('file_');
                $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
                $shortFilename = $uniqueId . '.' . $fileExtension;
                $shortFilename = str_replace('.', '', substr($shortFilename, 0, strrpos($shortFilename, '.'))) . '.' . $fileExtension;
                $s3FilePath = 'apmaas/' . $filename;
                $tempFilePath = public_path('uploads/' . $shortFilename);
    
                if (!File::exists(public_path('uploads/'))) {
                    File::makeDirectory(public_path('uploads/'), 0755, true);
                }
    
                // Download the file from S3 to the local storage
                $tempFile = Storage::disk('s3')->get($s3FilePath);
                File::put($tempFilePath, $tempFile);
    
                $tempFiles[] = $tempFilePath;
            } 
        }

        $serviceFileName = 'service_' . $jobNumber . '.pdf';
        $outputPath = public_path('uploads/service_copy/' . $serviceFileName); // Path to save the merged PDF

        if (!File::exists(public_path('uploads/service_copy/'))) {
            File::makeDirectory(public_path('uploads/service_copy/'), 0755, true);
        }

        $orderJobStatus = OrderJobsStatus::where('job_id', $jobNumber)->first();
        $orderJobStatus->service_copy = $serviceFileName;
        $orderJobStatus->save();

        try {
            $this->mergePdfUsingPdftk($tempFiles, $outputPath);

            $s3OutputPath = 'apmaas/' . $serviceFileName;

            Storage::disk('s3')->put($s3OutputPath, file_get_contents($outputPath));

            // Delete the temporary output file
            unlink($outputPath);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => 'Failed to merge PDFs: ' . $e->getMessage()], 500);
        }

        foreach ($tempFiles as $tempFile) {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }

        $base64EncodedName = base64_encode($serviceFileName);

        return response()->json([
            'status' => true,
            'service_link' => route('getS3File', [$base64EncodedName]),
            'service_name' => $serviceFileName
        ]);
    }

    public function subpoena_generate_service_copy(Request $request, $jobNumber){
        
        $dispatchType = $request->dispatch_type;
        $order = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                    'order_files',
                ]);
            },
            'settings',
            'server',
            'servee',
            'all_status',
            'all_status.status'
        ])->where('job_id', $jobNumber)->first();
            
        $tempFiles = [];

        $files = $order->servee->order_files;
        foreach ($files as $file) {
            $filename = $file->file_path;
            $uniqueId = StringHelper::generateUniqueIdWithPrefix('file_');
            $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
            $shortFilename = $uniqueId . '.' . $fileExtension;
            $shortFilename = str_replace('.', '', substr($shortFilename, 0, strrpos($shortFilename, '.'))) . '.' . $fileExtension;
            $s3FilePath = 'apmaas/' . $filename;
            $tempFilePath = public_path('uploads/' . $shortFilename);

            if (!File::exists(public_path('uploads/'))) {
                File::makeDirectory(public_path('uploads/'), 0755, true);
            }

            // Download the file from S3 to the local storage
            $tempFile = Storage::disk('s3')->get($s3FilePath);
            File::put($tempFilePath, $tempFile);

            $tempFiles[] = $tempFilePath;
        } 

        $files = $order->servee->documents;
        foreach ($files as $file) {
            if($file->dispatch_type == $dispatchType){
                $filename = $file->document;
                $uniqueId = StringHelper::generateUniqueIdWithPrefix('file_');
                $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
                $shortFilename = $uniqueId . '.' . $fileExtension;
                $shortFilename = str_replace('.', '', substr($shortFilename, 0, strrpos($shortFilename, '.'))) . '.' . $fileExtension;
                $s3FilePath = 'apmaas/' . $filename;
                $tempFilePath = public_path('uploads/' . $shortFilename);
    
                if (!File::exists(public_path('uploads/'))) {
                    File::makeDirectory(public_path('uploads/'), 0755, true);
                }
    
                // Download the file from S3 to the local storage
                $tempFile = Storage::disk('s3')->get($s3FilePath);
                File::put($tempFilePath, $tempFile);
    
                $tempFiles[] = $tempFilePath;
            }
        } 

        if ($dispatchType == Document::COURT_DISPATCH) {
            $file_name = 'court_service_';
        } else {
            $file_name = 'service_';
        }

        $serviceFileName = $file_name . $jobNumber . '.pdf';
        $outputPath = public_path('uploads/service_copy/' . $serviceFileName); // Path to save the merged PDF

        if (!File::exists(public_path('uploads/service_copy/'))) {
            File::makeDirectory(public_path('uploads/service_copy/'), 0755, true);
        }

        $orderJobStatus = OrderJobsStatus::where('job_id', $jobNumber)->first();

        if ($dispatchType == Document::SERVICE_DISPATCH) {
            $orderJobStatus->service_dispatch_copy = $serviceFileName;
        } else {
            $orderJobStatus->service_copy = $serviceFileName;
        }

        $orderJobStatus->save();

        try {
            $this->mergePdfUsingPdftk($tempFiles, $outputPath);

            $s3OutputPath = 'apmaas/' . $serviceFileName;

            Storage::disk('s3')->put($s3OutputPath, file_get_contents($outputPath));

            // Delete the temporary output file
            unlink($outputPath);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'error' => 'Failed to merge PDFs: ' . $e->getMessage()], 500);
        }

        foreach ($tempFiles as $tempFile) {
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }

        $base64EncodedName = base64_encode($serviceFileName);

        return response()->json([
            'status' => true,
            'service_link' => route('getS3File', [$base64EncodedName]),
            'service_name' => $serviceFileName
        ]);
    }

    public function print_service_copy(Request $request, $jobNumber)
    {
        $order = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                ]);
            },
            'settings',
            'server',
            'servee',
            'all_status',
            'all_status.status'
        ])->where('job_id', $jobNumber)->first();

        $serverId = $request->serverId;
        $byType = $request->byType;

        $receivedId = ProcessServerStatus::where('type', 'dispatched')->first();
        $existingStatus = OrderStatus::where('job_number',$jobNumber)->where('status_id',$receivedId->id)->first();
        if(!$existingStatus){

            order::where('id', $order->order_id)
            ->update(['status' => order::STATUS_PENDING]);
            $order->server_id = $serverId;
            $order->save();

            $orderStatus = new OrderStatus();
            $orderStatus->order_id = $order->order_id;
            $orderStatus->job_number = $jobNumber;
            $orderStatus->date = date('Y-m-d');
            $orderStatus->time = date('H:i:s');
            $orderStatus->status_by = $serverId;
            $orderStatus->status_by_type = $byType;
            $orderStatus->status_id = $receivedId->id;
            $orderStatus->child_status_id = 0;
            $orderStatus->related_orders = "[]";
            $orderStatus->field_attempt = 0;
            $orderStatus->internal = 0;
            $orderStatus->save();
        }

        try {

            $document = document::where('order_id', $order->order_id)->where('pos' , false)->get();

            $jurisdictionName = '';

            if ($order && $order->order && $order->order->case) {
                $jurData = Court::find($order->order->case->jurisdiction);
                $jurisdictionName = $jurData ? $jurData->court_name : '';
            }

            $data = [
                'order' => $order,
                'document' => $document,
                'jurisdictionName' => $jurisdictionName
            ];

            $pdf = PDF::loadView('client.pdf.document', $data);

            $filePath = public_path('uploads/work_order');
            if (!File::exists($filePath)) {
                File::makeDirectory($filePath, 0755, true);
            }
            $fileName = 'workorder_' . $jobNumber . session('server_id') . '.pdf';

            $res = $pdf->save($filePath . '/' . $fileName);

            $orderJobStatus = OrderJobsStatus::where('job_id', $jobNumber)->first();
            $orderJobStatus->work_order = $fileName;
            $orderJobStatus->vendor_id = $serverId;
            $orderJobStatus->vendor_role = $byType;
            $orderJobStatus->save();

            $files = [url('uploads/work_order/' . $fileName)];

            $workOrderFilePath = $filePath . '/' . $fileName;
            $tempFiles = [$workOrderFilePath];

            if( $order->order->order_type == Order::TYPE_SUBPOENA_FORM )
            {
                foreach ($order->servee->order_files as $file) {
                    $filename = $file->file_path;
                    $uniqueId = StringHelper::generateUniqueIdWithPrefix('file_');
                    $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
                    $shortFilename = $uniqueId . '.' . $fileExtension;
                    $shortFilename = str_replace('.', '', substr($shortFilename, 0, strrpos($shortFilename, '.'))) . '.' . $fileExtension;
                    $s3FilePath = 'apmaas/' . $filename;
                    $tempFilePath = public_path('uploads/' . $shortFilename);
        
                    if (!File::exists(public_path('uploads/'))) {
                        File::makeDirectory(public_path('uploads/'), 0755, true);
                    }
        
                    $tempFile = Storage::disk('s3')->get($s3FilePath);
                    File::put($tempFilePath, $tempFile);
        
                    $tempFiles[] = $tempFilePath;
                } 
            } else {
                foreach ($order->servee->documents as $key => $doc) 
                {
                    $filename = $doc->document;
                    $uniqueId = StringHelper::generateUniqueIdWithPrefix('file_');
                    $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
                    $shortFilename = $uniqueId . '.' . $fileExtension;
                    $shortFilename = str_replace('.', '', substr($shortFilename, 0, strrpos($shortFilename, '.'))) . '.' . $fileExtension;
                    $s3FilePath = 'apmaas/' . $filename;
                    $tempFilePath = public_path('uploads/' . $shortFilename);
        
                    if (!File::exists(public_path('uploads/'))) {
                        File::makeDirectory(public_path('uploads/'), 0755, true);
                    }
        
                    $tempFile = Storage::disk('s3')->get($s3FilePath);
                    File::put($tempFilePath, $tempFile);
        
                    $tempFiles[] = $tempFilePath;
                }
            }

            $serviceFileName = 'service_' . $jobNumber . '.pdf';
            $outputPath = public_path('uploads/service_copy/' . $serviceFileName);

            if (!File::exists(public_path('uploads/service_copy/'))) {
                File::makeDirectory(public_path('uploads/service_copy/'), 0755, true);
            }

            try {
                $this->mergePdfUsingPdftk($tempFiles, $outputPath);
    
                $s3OutputPath = 'apmaas/' . $serviceFileName;
    
                Storage::disk('s3')->put($s3OutputPath, file_get_contents($outputPath));
    
                unlink($outputPath);
            } catch (\Exception $e) {
                return response()->json(['status' => false, 'error' => 'Failed to merge PDFs: ' . $e->getMessage()], 500);
            }
    
            foreach ($tempFiles as $tempFile) {
                if (file_exists($tempFile)) {
                    unlink($tempFile);
                }
            }
            $base64EncodedName = base64_encode($serviceFileName);
            return response()->json([
                'status' => true,
                'service_link' => route('getS3File', [$base64EncodedName]),
                'service_copy_link' => route('awsTemporaryImageUrl', ['name' => $base64EncodedName]),
                'service_name' => $serviceFileName
            ]);
        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }
    }

    public function print_work_order(Request $request, $jobNumber)
    {
        try {
            $order = OrderJobsStatus::with([
                'order' => function ($query) {
                    $query->with([
                        'case',
                        'all_status',
                        'all_status.status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'ca_court',
                        'non_ca_courts',
                    ]);
                },
                'settings',
                'server',
                'servee',
                'all_status',
                'all_status.status'
            ])->where('job_id', $jobNumber)->first();

            $jurisdictionName = '';

            if ($order && $order->order && $order->order->case) {
                $jurData = Court::find($order->order->case->jurisdiction);
                $jurisdictionName = $jurData ? $jurData->court_name : '';
            }

            
            $orderFiles = OrderFile::where('order_id', $order->order_id)->get();
            $document = Document::where('order_id', $order->order_id)->where('pos', false)->get();


            $data = [
                'order' => $order,
                'orderFiles' => $orderFiles,
                'document' => $document,
                'jurisdictionName' => $jurisdictionName
            ];
            
            $customPaperSize = [0, 0, 612, 828];

            $pdf = PDF::loadView('client.pdf.document', $data)->setPaper($customPaperSize);

            $fileName = 'workorder_' . $jobNumber . session('server_id') . '.pdf';
            $s3FilePath = 'apmaas/' . $fileName; // Path to save the PDF on S3

            // Store the PDF directly to S3
            Storage::disk('s3')->put($s3FilePath, $pdf->output());

            $orderJobStatus = OrderJobsStatus::where('job_id', $jobNumber)->first();
            $orderJobStatus->work_order = $fileName;
            $orderJobStatus->save();

            // Generate a temporary signed URL for downloading the file
            $s3Url = Storage::disk('s3')->temporaryUrl($s3FilePath, now()->addMinutes(5));

            return redirect($s3Url);
        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
            return response()->json(['status' => false, 'error' => 'Failed to generate work order: ' . $fault->getMessage()], 500);
        }

    }

    public function subpoena_print_service_copy(Request $request, $jobNumber){
        $order = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'ca_court',
                    'non_ca_courts',
                ]);
            },
            'settings',
            'server',
            'servee',
            'all_status',
            'all_status.status'
        ])->where('job_id', $jobNumber)->first();

        $serverId = $request->serverId;
        $byType = $request->byType;

        $receivedId = SubpoenaStatus::where('type', 'dispatched')->first();
        $existingStatus = false;
        if(($request->tab == Document::COURT_DISPATCH && empty($order->court_dispatch_vendor_id)) ||
           ($request->tab == Document::SERVICE_DISPATCH && empty($order->vendor_id)))
        {
            $existingStatus = true;
        }
        if($existingStatus){

            order::where('id', $order->order_id)
            ->update(['status' => order::STATUS_PENDING]);
            $order->server_id = $serverId;
            $order->save();

            $orderStatus = new OrderStatus();
            $orderStatus->order_id = $order->order_id;
            $orderStatus->job_number = $jobNumber;
            $orderStatus->date = date('Y-m-d');
            $orderStatus->time = date('H:i:s');
            $orderStatus->status_by = $serverId;
            $orderStatus->status_by_type = $byType;
            $orderStatus->status_id = $receivedId->id;
            $orderStatus->child_status_id = 0;
            $orderStatus->related_orders = "[]";
            $orderStatus->field_attempt = 0;
            $orderStatus->internal = 0;
            $orderStatus->save();
            
            if($request->tab == Document::COURT_DISPATCH)
            {
                $order->court_dispatch_vendor_id = $serverId;
                $order->court_dispatch_vendor_role = $byType;
    
            }else if($request->tab == Document::SERVICE_DISPATCH)
            {
                $order->vendor_id = $serverId;
                $order->vendor_role =  $byType;
            }
            
            $order->save();
        }

        try {

            $document = document::where('order_id', $order->order_id)->where('pos' , false)->get();

            $jurisdictionName = '';

            if ($order && $order->order && $order->order->case) {
                $jurData = Court::find($order->order->case->jurisdiction);
                $jurisdictionName = $jurData ? $jurData->court_name : '';
            }

            $data = [
                'order' => $order,
                'document' => $document,
                'jurisdictionName' => $jurisdictionName
            ];

            $pdf = PDF::loadView('client.pdf.document', $data);

            $filePath = public_path('uploads/work_order');
            if (!File::exists($filePath)) {
                File::makeDirectory($filePath, 0755, true);
            }
            $fileName = 'workorder_' . $jobNumber . session('server_id') . '.pdf';

            $res = $pdf->save($filePath . '/' . $fileName);

            $orderJobStatus = OrderJobsStatus::where('job_id', $jobNumber)->first();
            $orderJobStatus->work_order = $fileName;
            $orderJobStatus->save();

            $files = [url('uploads/work_order/' . $fileName)];

            $workOrderFilePath = $filePath . '/' . $fileName;
            $tempFiles = [$workOrderFilePath];

            if( $order->order->order_type == Order::TYPE_SUBPOENA_FORM )
            {
                foreach ($order->servee->order_files as $file) {
                    $filename = $file->file_path;
                    $uniqueId = StringHelper::generateUniqueIdWithPrefix('file_');
                    $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
                    $shortFilename = $uniqueId . '.' . $fileExtension;
                    $shortFilename = str_replace('.', '', substr($shortFilename, 0, strrpos($shortFilename, '.'))) . '.' . $fileExtension;
                    $s3FilePath = 'apmaas/' . $filename;
                    $tempFilePath = public_path('uploads/' . $shortFilename);
        
                    if (!File::exists(public_path('uploads/'))) {
                        File::makeDirectory(public_path('uploads/'), 0755, true);
                    }
        
                    $tempFile = Storage::disk('s3')->get($s3FilePath);
                    File::put($tempFilePath, $tempFile);
        
                    $tempFiles[] = $tempFilePath;
                } 
            } else {
                foreach ($order->servee->documents as $key => $doc) 
                {
                    $filename = $doc->document;
                    $uniqueId = StringHelper::generateUniqueIdWithPrefix('file_');
                    $fileExtension = pathinfo($filename, PATHINFO_EXTENSION);
                    $shortFilename = $uniqueId . '.' . $fileExtension;
                    $shortFilename = str_replace('.', '', substr($shortFilename, 0, strrpos($shortFilename, '.'))) . '.' . $fileExtension;
                    $s3FilePath = 'apmaas/' . $filename;
                    $tempFilePath = public_path('uploads/' . $shortFilename);
        
                    if (!File::exists(public_path('uploads/'))) {
                        File::makeDirectory(public_path('uploads/'), 0755, true);
                    }
        
                    $tempFile = Storage::disk('s3')->get($s3FilePath);
                    File::put($tempFilePath, $tempFile);
        
                    $tempFiles[] = $tempFilePath;
                }
            }

            $serviceFileName = 'service_' . $jobNumber . '.pdf';
            $outputPath = public_path('uploads/service_copy/' . $serviceFileName);

            if (!File::exists(public_path('uploads/service_copy/'))) {
                File::makeDirectory(public_path('uploads/service_copy/'), 0755, true);
            }

            try {
                $this->mergePdfUsingPdftk($tempFiles, $outputPath);
    
                $s3OutputPath = 'apmaas/' . $serviceFileName;
    
                Storage::disk('s3')->put($s3OutputPath, file_get_contents($outputPath));
    
                unlink($outputPath);
            } catch (\Exception $e) {
                return response()->json(['status' => false, 'error' => 'Failed to merge PDFs: ' . $e->getMessage()], 500);
            }
    
            foreach ($tempFiles as $tempFile) {
                if (file_exists($tempFile)) {
                    unlink($tempFile);
                }
            }
            $base64EncodedName = base64_encode($serviceFileName);
            return response()->json([
                'status' => true,
                'service_link' => route('getS3File', [$base64EncodedName]),
                'service_copy_link' => route('awsTemporaryImageUrl', ['name' => $base64EncodedName]),
                'service_name' => $serviceFileName
            ]);
        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }
    }

    public function subpoena_print_work_order(Request $request, $jobNumber){
        try {
            $order = OrderJobsStatus::with([
                'order' => function ($query) {
                    $query->with([
                        'case',
                        'all_status',
                        'all_status.status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'ca_court',
                        'non_ca_courts',
                    ]);
                },
                'settings',
                'server',
                'servee',
                'all_status',
                'all_status.status'
            ])->where('job_id', $jobNumber)->first();

            $jurisdictionName = '';

            if ($order && $order->order && $order->order->case) {
                $jurData = Court::find($order->order->case->jurisdiction);
                $jurisdictionName = $jurData ? $jurData->court_name : '';
            }

            
            $orderFiles = OrderFile::where('order_id', $order->order_id)->get();
            $document = Document::where('order_id', $order->order_id)->where('pos', false)->get();


            $data = [
                'order' => $order,
                'orderFiles' => $orderFiles,
                'document' => $document,
                'jurisdictionName' => $jurisdictionName
            ];
            
            $customPaperSize = [0, 0, 612, 828];

            $pdf = PDF::loadView('client.pdf.document', $data)->setPaper($customPaperSize);

            $fileName = 'workorder_' . $jobNumber . session('server_id') . '.pdf';
            $s3FilePath = 'apmaas/' . $fileName; // Path to save the PDF on S3

            // Store the PDF directly to S3
            Storage::disk('s3')->put($s3FilePath, $pdf->output());

            $orderJobStatus = OrderJobsStatus::where('job_id', $jobNumber)->first();
            $orderJobStatus->work_order = $fileName;
            $orderJobStatus->save();

            // Generate a temporary signed URL for downloading the file
            $s3Url = Storage::disk('s3')->temporaryUrl($s3FilePath, now()->addMinutes(5));

            return redirect($s3Url);
        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
            return response()->json(['status' => false, 'error' => 'Failed to generate work order: ' . $fault->getMessage()], 500);
        }
    }

    public function mergePdf($files = [], $outputPath)
    {
        $pdf = new Fpdi();

        foreach ($files as $filePath) {
            $pageCount = $pdf->setSourceFile($filePath);
            for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                $templateId = $pdf->importPage($pageNo);
                $pdf->AddPage();
                $pdf->useTemplate($templateId);
            }
        }

        // Save the merged PDF to a file
        $pdf->Output($outputPath, 'F');
    }

    public function mergePdfUsingPdftk($files = [], $outputPath)
    {
        // Prepare the pdftk command with input files and output path
        $command = "pdftk " . implode(" ", $files) . " cat output " . $outputPath;

        // Execute the command
        exec($command, $output, $resultCode);

        // Check if the command was successful
        if ($resultCode !== 0) {
            throw new \Exception("Failed to merge PDFs using pdftk.");
        }

        return $outputPath;
    }


    public function ldmaxApiCall($jxml)
    {
        $ldserver = env('LDMAX_SERVER');

        $options = array(
            'cache_wsdl' => 0,
            'uri' => "urn:ld",
            'compression' => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE,
            'trace' => 1,
            'stream_context' => stream_context_create(array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            ))
        );

        try {
            $client = new SoapClient("https://" . $ldserver . "/doldmaxservices.wsdl", $options);
            $client->__setLocation("https://" . $ldserver . "/doldmaxservices.php");

            $result = $client->doFunction($jxml);

            $res = simplexml_load_string($result);

            return json_decode(json_encode($res), true);
        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }
    }

    public function saveSignature(Request $request)
    {
        $image = $request->input('image');
        $image = str_replace('data:image/png;base64,', '', $image);
        $image = str_replace(' ', '+', $image);

        $imageName = 'signature_' . time(). '_' . rand(1000,9999) .'.png';

        // Decode the base64 image data
        $imageData = base64_decode($image);

        // Define the S3 path where the image will be stored
        $s3Path = 'apmaas/' . $imageName;

        // Upload the image to S3
        $uploaded = Storage::disk('s3')->put($s3Path, $imageData);

        if ($uploaded) {
            // Get the public URL of the uploaded image
            $s3Url = Storage::disk('s3')->temporaryUrl($s3Path, now()->addMinutes(5));
            return response()->json(['message' => 'Signature saved successfully', 'imagePath' => $s3Url, 'imgName' => $imageName, 'type' => 'manual']);
        } else {
            return response()->json(['message' => 'Failed to save image'], 500);
        }
    }

    public function auto_generate_sig(Request $request)
    {
        $name = $request->input('name');
        $imageName = 'signature_' . time(). '_' . rand(1000,9999) .'.png';
        $selectedFont = $request->input('font');

        $fontDirectory = public_path('sig-fonts');
        
        $fontFilePath = "{$fontDirectory}/{$selectedFont}.ttf";
        if (!file_exists($fontFilePath)) {
            return response()->json(['error' => 'Font file not found'], 404);
        }

        // Define the directory path for auto_signature
        $signatureDirectory = public_path('auto_signature');
        
        // Check if the directory exists; if not, create it
        if (!file_exists($signatureDirectory)) {
            mkdir($signatureDirectory, 0777, true);
        }
        
        // Full path to save the image locally in the auto_signature folder
        $localPath = $signatureDirectory . '/' . $imageName;
        
        $imageData = Image::create(400, 100, '#ffffff');
        $imageData->text($name, 200, 50, function ($font) use ($fontFilePath) {
            $font->file($fontFilePath);
            $font->size(24);
            $font->color('#000000');
            $font->align('center');
            $font->valign('middle');
        });
        // Save the image to the auto_signature folder in public
        $imageData->save($localPath);
        
        // Define the S3 path where the image will be stored
        $s3Path = 'apmaas/' . $imageName;

        // Upload the image from local storage to S3
        $uploaded = Storage::disk('s3')->put($s3Path, file_get_contents($localPath));
        
        $signatureData = base64_encode(file_get_contents($localPath));
        
        // Optionally, delete the local file after upload
        unlink($localPath);
        
        if ($uploaded) {
            // Get the public URL of the uploaded image
            $s3Url = Storage::disk('s3')->temporaryUrl($s3Path, now()->addMinutes(5));
            return response()->json(['message' => 'Signature saved successfully', 'imagePath' => $s3Url, 'imgName' => $imageName, 'signatureData' => $signatureData, 'type' => 'auto']);
        } else {
            return response()->json(['message' => 'Failed to save image'], 500);
        }
    }

    public function getCounty($id)
    {
        $counties = County::where('state_id', $id)->get();

        return response()->json([
            'status' => true,
            'counties' => $counties
        ]);
    }

    public function getCity($state_id, $county_id)
    {
        $cities = City::where('state_id', $state_id)
        ->where('county_id', $county_id)
        ->select('alias_name') // Select only the name column
        ->distinct()     // Ensure unique names
        ->get();
    
        return response()->json([
            'status' => true,
            'cities' => $cities
        ]);
    }
    
    public function filterZips(Request $request){
        $paged = $request->paged;
        $skipped_zips = $request->skipped_zips;
        $query = Zip::query();
        $query = $query
        ->with(['state', 'county', 'city', 'serveCoverageArea' => function ($q) use ($request) {
            $q->where('server_id', $request->server_id);
            $q->where('job_type_id', $request->job_type);
        }])      
        ->orderBy('id', 'desc');


        if ($request->status != 'all') 
        {
            $query->whereHas('serveCoverageArea', function ($subQuery) use ($request) {
                $subQuery->where('server_id', $request->server_id);
                $subQuery->where('job_type_id', $request->job_type);
                $subQuery->where('status', $request->status); // Include only serveCoverageArea with status = 1
            });
        }

        if (!empty($request->area_state_id)) {
            $stateID = $request->input('area_state_id');
            $query->where('state_id', $stateID);
        }

        if (!empty($request->area_county_id)) {
            $countyID = $request->input('area_county_id');
            $query->where('county_id', $countyID);
        }

        if (!empty($request->area_city_id)) {
            $cityNames = $request->input('area_city_id');  // Retrieves the array of city IDs
            $cities = City::where('state_id', $stateID)->where('county_id', $countyID)->whereIn('alias_name', $cityNames)->get();
            $cityIDs = $cities->pluck('id')->toArray(); // Get all city IDs
            if (is_array($cityIDs)) {
                $query->whereIn('city_id', $cityIDs);
            } else {
                $query->where('city_id', $cityIDs); // Handles single city ID as fallback
            }
        }

        $total_zips_count = $query->count();
        $total_pages = ceil($total_zips_count / $skipped_zips); // Total number of pages
    
        if ($paged == 'last') {
            $last_page_offset = ($total_pages - 1) * $skipped_zips; // Offset for the last page
            $query->skip($last_page_offset)->take($skipped_zips); // Fetch last page zips
            $current_page = $total_pages; // Set the current page to the last page
        } else {
            $total_skipped_zips = ($paged - 1) * $skipped_zips; // Offset for the current page
            $query->skip($total_skipped_zips)->take($skipped_zips); // Fetch zips for the current page
            $current_page = $paged;
        }
        
        $zips = $query->get();
        $data = array(
            'zips' => $zips,
            'total_zips_count' => $total_zips_count,
            'current_page' => $current_page,
            'total_pages' => $total_pages,
        );
        return response()->json($data);
    }
    
    public function filterZipsByMultipleData(Request $request){
        $paged = $request->paged;
        $skipped_zips = $request->skipped_zips;
        $query = Zip::query();
        $query = $query
        ->with(['state', 'county', 'city', 'agentCoverageArea' => function ($q) use ($request) {
            if ($request->agent_id) {
                $q->where('agent_id', $request->agent_id); // Add the nested relationship here
            }
        }, 'serveCoverageArea' => function ($q) use ($request) {
            $q->where('server_id', $request->server_id)
            ->where('job_type_id', $request->job_type); // Add the nested relationship here
        }])      
        ->orderBy('id', 'desc');

        $query = $query->whereHas('serveCoverageArea', function ($subQuery) use ($request) {
            $subQuery->where('server_id', $request->server_id);
            $subQuery->where('job_type_id', $request->job_type);
        });

        if ($request->status != 'all') 
        {
            $query->whereHas('serveCoverageArea', function ($subQuery) use ($request) {
                $subQuery->where('status', $request->status); // Include only serveCoverageArea with status = 1
            });
        }

        if (!empty($request->area_state_id)) {
            $stateID = $request->input('area_state_id');
            $query->whereIn('state_id', $stateID);
        }

        if (!empty($request->area_county_id)) {
            $countyID = $request->input('area_county_id');
            $query->whereIn('county_id', $countyID);
        }

        if (!empty($request->area_city_id)) {
            $cityNames = $request->input('area_city_id');  // Retrieves the array of city IDs
            $cities = City::whereIn('state_id', $stateID)->whereIn('county_id', $countyID)->whereIn('alias_name', $cityNames)->get();
            $cityIDs = $cities->pluck('id')->toArray(); // Get all city IDs
            if (is_array($cityIDs)) {
                $query->whereIn('city_id', $cityIDs);
            } else {
                $query->where('city_id', $cityIDs); // Handles single city ID as fallback
            }
        }

        $total_zips_count = $query->count();
        $total_pages = ceil($total_zips_count / $skipped_zips); // Total number of pages
    
        if ($paged == 'last') {
            $last_page_offset = ($total_pages - 1) * $skipped_zips; // Offset for the last page
            $query->skip($last_page_offset)->take($skipped_zips); // Fetch last page zips
            $current_page = $total_pages; // Set the current page to the last page
        } else {
            $total_skipped_zips = ($paged - 1) * $skipped_zips; // Offset for the current page
            $query->skip($total_skipped_zips)->take($skipped_zips); // Fetch zips for the current page
            $current_page = $paged;
        }
        
        $zips = $query->get();
        $data = array(
            'zips' => $zips,
            'total_zips_count' => $total_zips_count,
            'current_page' => $current_page,
            'total_pages' => $total_pages,
        );
        return response()->json($data);
    }

    public function getCountiesByMultipleStates(Request $request)
    {
        $counties = [];
        if (!empty($request->state_ids)) {
            $counties = County::whereIn('state_id', $request->state_ids)->get();
        }

        return response()->json([
            'status' => true,
            'counties' => $counties
        ]);
    }

    public function getCitiesByMultipleCounties(Request $request)
    {
        $cities = [];
        if (!empty($request->state_ids) && !empty($request->county_ids)) {
            $cities = City::whereIn('state_id', $request->state_ids)
            ->whereIn('county_id', $request->county_ids)
            ->select('alias_name') // Select only the name column
            ->distinct()     // Ensure unique names
            ->get();
        }
    
        return response()->json([
            'status' => true,
            'cities' => $cities
        ]);
    }
    
    public function submitted_order($id){
        $order = order::with([
            'case',
            'all_status',
            'attorney',
            'documents',
            'parties',
            'servees',
            'serveAddress',
            'plaintiffParty',
            'defendantParty',
            'user',
            'order_setting',
            'subpoena_form',
            'ca_court',
            'non_ca_courts',
            'jobStatus',
        ])->where('id', $id)->first();
        
        
        $jurisdictionName = '';

        if ($order && $order->case) {
            $jurData = Court::find($order->case->jurisdiction);
            $jurisdictionName = !empty($jurData->court_name) ? $jurData->court_name : 'N/A';
        }
        return view('client.order_submitted', compact('order','jurisdictionName'));
    }

    public  function submitted_subpoena_order($id){
        $order = order::with([
            'case',
            'all_status',
            'attorney',
            'documents',
            'parties',
            'servees',
            'serveAddress',
            'plaintiffParty',
            'defendantParty',
            'user',
            'order_setting',
            'subpoena_form',
            'ca_court',
            'non_ca_courts',
            'jobStatus',
        ])->where('id', $id)->first();
        
        
        $jurisdictionName = '';

        if ($order && $order->case) {
            $jurData = Court::find($order->case->jurisdiction);
            $jurisdictionName = !empty($jurData->court_name) ? $jurData->court_name : 'N/A';
        }
        return view('client.subpena_order_submitted', compact('order','jurisdictionName'));
    }
}
