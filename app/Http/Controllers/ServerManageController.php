<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelpers;
use App\Helpers\UsaStateNameHelper;
use App\Http\Controllers\Controller;
use App\Models\admin;
use App\Models\AgentCoverageArea;
use App\Models\City;
use App\Models\County;
use App\Models\Court;
use App\Models\CourtCase;
use App\Models\document;
use App\Models\JobSettings;
use App\Models\JobType;
use App\Models\MobileCarrier;
use App\Models\Office;
use App\Models\order;
use App\Models\OrderJobsStatus;
use App\Models\OrderStatus;
use App\Models\party;
use App\Models\PaymentFrequency;
use App\Models\ProcessServer;
use App\Models\ProcessServerStatus;
use App\Models\ServeCoverageArea;
use App\Models\State;
use App\Models\Zip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use setasign\Fpdi\Fpdi;
use Intervention\Image\Laravel\Facades\Image;
use App\Services\PdfMergeService;
use Aws\S3\S3Client;
use Exception;
use SoapClient;
use SoapFault;
use PDF;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;

class ServerManageController extends Controller
{
    protected $pdfMergeService;

    public function executed_orders(Request $req)
    {

        $orders = OrderJobsStatus::with('order', 'order.case')->where('status', 'executed')->where('server_id', session('server_id'))->get()->toArray();
        return view('server.executed_orders', compact('orders'));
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
            },
            'settings',
            'server',
            'servee'
        ])->where('server_id', session('server_id'))->get();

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
        return view('server.dashboard', compact('allOrders'));
    }

    public function incoming_orders(Request $request)
    {
        $orders = OrderJobsStatus::with('order', 'order.case')->where('status', OrderJobsStatus::STATUS_INCOMING)->where('server_id', session('server_id'))->get()->toArray();
        return view('server.incoming_orders', compact('orders'));
    }

    public function closed_orders( Request $req )
    {
        $orders = OrderJobsStatus::with('order', 'order.case')->where('status', 'completed')->where('server_id', session('server_id'))->get()->toArray();
        return view('server.closed_orders', compact('orders'));
    }

    public function close_order(Request $request)
    {
        $id = $request->input('id');

        $orderJobStatus = OrderJobsStatus::with('order', 'order.case')->where('id', $id)->first();

        if (empty($orderJobStatus)) return response()->json(['status' => false, 'message' => 'Order Not Found']);

        $orderJobStatus->status = 'completed';
        $orderJobStatus->save();

        return response()->json([
            'status' => true,
            'message' => 'Order has been accepted successfully'
        ]);
    }
    
    public function accept_order(Request $request)
    {
        $id = $request->input('id');

        $orderJobStatus = OrderJobsStatus::with('order', 'order.case')->where('id', $id)->first();

        if (empty($orderJobStatus)) return response()->json(['status' => false, 'message' => 'Order Not Found']);

        $orderJobStatus->status = OrderJobsStatus::STATUS_PENDING;
        $orderJobStatus->save();

        $receivedId = ProcessServerStatus::where('type', 'dispatched')->orderBy('id', 'DESC')->first();

        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $orderJobStatus->order_id;
        $orderStatus->job_number = $orderJobStatus->job_id;
        $orderStatus->date = date('Y-m-d');
        $orderStatus->time = date('H:i:s');
        $orderStatus->status_id = $receivedId->id;
        $orderStatus->child_status_id = 0;
        $orderStatus->related_orders = "[]";
        $orderStatus->field_attempt = 0;
        $orderStatus->internal = 0;
        $orderStatus->save();

        $subject = 'You Have A New Notification on ' . $orderJobStatus->attempt_type . ': ' . $orderJobStatus->job_id . '; from Countrywide Process, LLC';

        $mail = Mail::send('client.mail.serverAcceptMail', ['orderid' => $orderJobStatus->job_id], function ($message) use ($subject) {
            $message->to(env('ADMIN_INFO_EMAIL'))->subject($subject);
        });

        return response()->json([
            'status' => true,
            'message' => 'Order has been accepted successfully'
        ]);
    }

    public function reject_order(Request $request)
    {
        $id = $request->input('id');

        $orderJobStatus = OrderJobsStatus::with('order', 'order.case')->where('id', $id)->first();

        if (empty($orderJobStatus)) return response()->json(['status' => false, 'message' => 'Order Not Found']);

        $orderJobStatus->server_id = null;
        $orderJobStatus->save();

        $subject = 'You Have A New Notification on ' . $orderJobStatus->attempt_type . ': ' . $orderJobStatus->job_id . '; from Countrywide Process, LLC';

        $mail = Mail::send('client.mail.serverRejectMail', ['orderid' => $orderJobStatus->job_id], function ($message) use ($subject) {
            $message->to(env('ADMIN_INFO_EMAIL'))->subject($subject);
        });

        return response()->json([
            'status' => true,
            'message' => 'Order has been rejected successfully'
        ]);
    }

    public function generate_sig(Request $request)
    {
        $name = $request->input('name');
        $selectedFont = $request->input('font');

        $fontDirectory = public_path('sig-fonts');
        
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
        $imagePath = "sig/{$name}.png";
        $img->save(public_path($imagePath));

        // Return response with image download
        return response()->download(public_path($imagePath));
    }

    public function server_logout()
    {
        session()->flush();
        return redirect('/server');
    }

    public function affiliates()
    {
        $affiliates = ProcessServer::where('role', 'affiliate')->get();
        return view('server.affiliate', compact('affiliates'));
    }

    public function add_affiliate()
    {
        return view('server.add-affiliate');
    }

    public function store_affiliates(Request $req)
    {
        try {
            // Validation rules for all required fields
            $rules = [
                'name' => 'required|string|max:255',
                'attention' => 'required|string|max:255',
                'street_address_1' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'zip_code' => 'required|string|max:255',
                'email' => 'required|email|unique:process_servers,email',
                'phone' => 'required|string|max:255|min:10',
                'notes' => 'nullable|string',
                'password' => [
                    'required',
                    'string',
                    'min:8',
                    'max:255',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]+$/'
                ],
            ];

            $validatedData = $req->validate($rules);

            $hashedPassword = Hash::make($validatedData['password']);
            unset($validatedData['password']);

            $processServer = new ProcessServer($validatedData);
            $processServer->password = $hashedPassword;
            $processServer->vendor_id = session('server_id');
            $processServer->role = 'affiliate';

            $processServer->save();

            return redirect('/server/affiliates')->with('success', 'Process server registered successfully!');
        } catch (ValidationException $e) {
            // Handle validation errors (e.g., redirect back with errors)
            return back()->withErrors($e->validator->errors());
        }
    }

    public function store_field_agents(Request $request)
    {
        $validatedData = $request->validate([
            'fname' => 'required|string|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/|max:255', // Allow spaces along with letters or alphanumeric
            'lname' => 'required|string|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/|max:255', // Allow spaces along with letters or alphanumeric
            'email' => 'required|email|unique:process_servers,email',
            'phone' => 'required|min:12|max:12',
            'mobile_number' => 'nullable|min:12|max:12',
            'mobile_carrier' => 'nullable|string|max:10',
            'role' => 'required|string|max:255',
            'password' => 'required|string|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/',
            'notes' => 'nullable|string|max:255',
            'driving_license_number' => 'required|string|regex:/^[A-Za-z0-9]+$/|max:255',
            'state_id' => 'required|string|max:255',
            'county_id' => 'nullable|string|max:255',
            'service_types' => 'required|string|max:255',
            'registered_as' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_county' => 'nullable|string|max:255',
            'reg_number' => 'nullable|string|max:255',
            'reg_expiry_date' => 'nullable|string|max:255',
            'agent_signature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240', // Max size 10MB
        ], [
            'fname.regex' => 'Please enter a valid first name.',
            'lname.regex' => 'Please enter a valid last name.',
            'phone.required' => 'The phone number field is required.',
            'phone.min' => 'The phone number must be 10 digits.', // Custom message for min
            'phone.max' => 'The phone number must be 10 digits.',
            'mobile_number.min' => 'The mobile number must be 10 digits.', // Custom message for min
            'mobile_number.max' => 'The mobile number must be 10 digits.',
            'password.regex' => 'The password must be 8 characters which contain at least one uppercase letter, one lowercase letter, and one number.',
            'driving_license_number.regex' => 'Please enter a valid driving license number.',
           
        ]); 

        

        // Process the image
        if ($request->has('agent_signature_image') && !empty($request->agent_signature_image)) {
            $image = $request->agent_signature_image;
            $explode = explode('.', $request->agent_signature_image->getClientOriginalName());
            $ext = $explode[count($explode) - 1];
            $image_name = $request->post('title');
            $image_name = 'signature_' . time() . '_' . rand(1000, 9999) . '.' . $ext ;
            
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

            // Specify the bucket name and the object key (filename)
            $bucket = env('AWS_BUCKET');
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
                return response()->json(['status' => false]);
            }
        
            // Save the S3 image path to the database
            $agent_signature_image = $image_name;
        } else {
            $agent_signature_image = null;
        }

        $registration_expiry_date = null;

        if ($validatedData['service_types'] == \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER || $validatedData['service_types'] == \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER) {
            $registration_expiry_date = $request->reg_expiry_date ?: null;
        }
        

        $processServer = ProcessServer::create([
            'vendor_id' => $request->owner_id,
            'role' => $request->role,
            'name' => $request->fname . ' ' . $request->lname,
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'email' => $request->email,
            'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
            'password' => bcrypt($request->password),
            'office_phone' => CustomHelpers::cleanPhoneInput($validatedData['mobile_number']),
            'mobile_carrier' => $request->mobile_carrier,
            'state_id' => $request->state_id,
            'county_id' => $request->county_id,
            'notes' => $request->notes,
            'driving_license_number' => $request->driving_license_number,
            'service_type' => $request->service_types,
            'registered_as' => $request->registered_as,
            'registration_county' => $request->reg_county,
            'registration_no' => $request->reg_number,
            'registration_expiry_date' => $registration_expiry_date,
            'signature' => $agent_signature_image,
            'field_agent' => 1,
            'status' => 1
        ]);

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->fname . ' ' . $request->lname, 'email' => $request->email, 'id' => $processServer->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Added Successfully');
        return response()->json([
            'success' => true,
            'redirect_url' => url('view-vendor/' . $request->owner_id . '?tab=field_agents')
        ]);
    }

    public function store_server_field_agents(Request $request)
    {
        $validatedData = $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:process_servers,email',
            'phone' => 'required|min:12|max:12',
            'mobile_number' => 'nullable|min:12|max:12',
            'mobile_carrier' => 'nullable|string|max:10',
            'role' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'notes' => 'nullable|string|max:255',
            'driving_license_number' => 'required|string|max:255',
            'state_id' => 'required|string|max:255',
            'county_id' => 'nullable|string|max:255',
            'service_types' => 'required|string|max:255',
            'registered_as' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_county' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_number' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_expiry_date' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'agent_signature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240', // Max size 10MB
        ]);

        

        // Process the image
        if ($request->has('agent_signature_image') && !empty($request->agent_signature_image)) {
            $image = $request->agent_signature_image;
            $explode = explode('.', $request->agent_signature_image->getClientOriginalName());
            $ext = $explode[count($explode) - 1];
            $image_name = $request->post('title');
            $image_name = 'signature_' . time() . '_' . rand(1000, 9999) . ' . ' . $ext ;
            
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

            // Specify the bucket name and the object key (filename)
            $bucket = env('AWS_BUCKET');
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
                return response()->json(['status' => false]);
            }
        
            // Save the S3 image path to the database
            $agent_signature_image = $image_name;
        } else {
            $agent_signature_image = null;
        }

        $registration_expiry_date = null;

        if ($validatedData['service_types'] == \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER || $validatedData['service_types'] == \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER) {
            $registration_expiry_date = $request->reg_expiry_date;
        }
        

        $processServer = ProcessServer::create([
            'vendor_id' => $request->owner_id,
            'role' => $request->role,
            'name' => $request->fname . ' ' . $request->lname,
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'email' => $request->email,
            'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
            'password' => bcrypt($request->password),
            'office_phone' => CustomHelpers::cleanPhoneInput($validatedData['mobile_number']),
            'mobile_carrier' => $request->mobile_carrier,
            'state_id' => $request->state_id,
            'county_id' => $request->county_id,
            'notes' => $request->notes,
            'driving_license_number' => $request->driving_license_number,
            'service_type' => $request->service_types,
            'registered_as' => $request->registered_as,
            'registration_county' => $request->reg_county,
            'registration_no' => $request->reg_number,
            'registration_expiry_date' => $registration_expiry_date,
            'signature' => $agent_signature_image,
            'field_agent' => 1,
            'status' => 1
        ]);

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->fname . ' ' . $request->lname, 'email' => $request->email, 'id' => $processServer->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Added Successfully');
        return response()->json([
            'success' => true,
            'redirect_url' => url('server/server-profile?tab=field_agents')
        ]);
    }

    public function update_field_agents(Request $request, $id)
    {
        $validatedData = $request->validate([
            'fname' => 'required|string|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/|max:255', // Allow spaces along with letters or alphanumeric
            'lname' => 'required|string|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/|max:255', // Allow spaces along with letters or alphanumeric           
            'email' => 'required|email|unique:process_servers,email,' . $id,
            'phone' => 'required|min:12|max:12',
            'office_phone' => 'nullable|min:12|max:12',
            'mobile_carrier' => 'nullable|string|max:10',
            'role' => 'required|string|max:255',
            'notes' => 'nullable|string|max:255',
            'service_types' => 'required|string|max:255',
            'driving_license_number' => 'required|string|regex:/^[A-Za-z0-9]+$/|max:255',
            'registered_as' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_county' => 'nullable|string|max:255',
            'reg_number' => 'nullable|string|max:255',
            'reg_expiry_date' => 'nullable|string|max:255',
            'state_id' => 'required|string|max:255',
            'signature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240', // Max size 10MB
        ], [
            'fname.regex' => 'Please enter a valid first name.',
            'lname.regex' => 'Please enter a valid last name.',
            'driving_license_number.regex' => 'Please enter a valid driving license number.',
           
        ]);

        $processServer = ProcessServer::find($id);

        $processServer->role = $request->role;
        $processServer->name = $request->fname . ' ' . $request->lname;
        $processServer->first_name = $request->fname;
        $processServer->last_name = $request->lname;
        $processServer->email = $request->email;
        $processServer->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
        $processServer->office_phone = CustomHelpers::cleanPhoneInput($validatedData['office_phone']);
        $processServer->mobile_carrier = $request->mobile_carrier;
        $processServer->state_id = $request->state_id;
        $processServer->county_id = $request->county_id;
        $processServer->notes = $request->notes;
        $processServer->service_type = $validatedData['service_types'];
        $processServer->driving_license_number = $validatedData['driving_license_number'];

        if ($validatedData['service_types'] == \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER || $validatedData['service_types'] == \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER) {        
            $processServer->registered_as = $validatedData['registered_as'];
            $processServer->registration_county = $validatedData['reg_county'] ?: null;
            $processServer->registration_no = $validatedData['reg_number'] ?: null;
            $processServer->registration_expiry_date = $validatedData['reg_expiry_date'] ?: null;
        } else {        
            $processServer->registered_as = null;
            $processServer->registration_county = null;
            $processServer->registration_no = null;
            $processServer->registration_expiry_date = null;
        }

        // Process the image
        if ($request->has('signature_image') && !empty($request->signature_image)) {
            $image = $request->signature_image;
            $explode = explode('.', $request->signature_image->getClientOriginalName());
            $ext = $explode[count($explode) - 1];
            $image_name = $request->post('title');
            $image_name = 'signature_' . time() . '_' . rand(1000, 9999) . '.' . $ext ;
            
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

            // Specify the bucket name and the object key (filename)
            $bucket = env('AWS_BUCKET');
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
                return response()->json(['status' => false]);
            }
        
            // Save the S3 image path to the database
            $processServer->signature = $image_name;
        }

        $processServer->save();

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->fname . ' ' . $request->lname, 'email' => $request->email, 'id' => $processServer->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }

    public function update_server_field_agents(Request $request, $id)
    {
        $validatedData = $request->validate([
            'role' => 'required',
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:process_servers,email,' . $id,
            'phone' => 'required|min:12|max:12',
            'office_phone' => 'nullable|min:12|max:12',
            'mobile_carrier' => 'nullable|string|max:10',
            'role' => 'required|string|max:255',
            'notes' => 'nullable|string|max:255',
            'service_types' => 'required|string|max:255',
            'driving_license_number' => 'required|string|max:255',
            'registered_as' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_county' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_number' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_expiry_date' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'state_id' => 'required|string|max:255',
            'signature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240', // Max size 10MB
        ]);

        $processServer = ProcessServer::find($id);

        $processServer->role = $request->role;
        $processServer->name = $request->fname . ' ' . $request->lname;
        $processServer->first_name = $request->fname;
        $processServer->last_name = $request->lname;
        $processServer->email = $request->email;
        $processServer->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
        $processServer->office_phone = CustomHelpers::cleanPhoneInput($validatedData['office_phone']);
        $processServer->mobile_carrier = $request->mobile_carrier;
        $processServer->state_id = $request->state_id;
        $processServer->county_id = $request->county_id;
        $processServer->notes = $request->notes;
        $processServer->service_type = $validatedData['service_types'];
        $processServer->driving_license_number = $validatedData['driving_license_number'];

        if ($validatedData['service_types'] == \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER || $validatedData['service_types'] == \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER) {        
            $processServer->registered_as = $validatedData['registered_as'];
            $processServer->registration_county = $validatedData['reg_county'];
            $processServer->registration_no = $validatedData['reg_number'];
            $processServer->registration_expiry_date = $validatedData['reg_expiry_date'];
        } else {        
            $processServer->registered_as = null;
            $processServer->registration_county = null;
            $processServer->registration_no = null;
            $processServer->registration_expiry_date = null;
        }

        // Process the image
        if ($request->has('signature_image') && !empty($request->signature_image)) {
            $image = $request->signature_image;
            $explode = explode('.', $request->signature_image->getClientOriginalName());
            $ext = $explode[count($explode) - 1];
            $image_name = $request->post('title');
            $image_name = 'signature_' . time() . '_' . rand(1000, 9999) . ' . ' . $ext ;
            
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

            // Specify the bucket name and the object key (filename)
            $bucket = env('AWS_BUCKET');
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
                return response()->json(['status' => false]);
            }
        
            // Save the S3 image path to the database
            $processServer->signature = $image_name;
        }

        $processServer->save();

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->fname . ' ' . $request->lname, 'email' => $request->email, 'id' => $processServer->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }

    public function field_agent_profile_update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'role' => 'required',
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:process_servers,email,' . $id,
            'phone' => 'required|min:12|max:12',
            'office_phone' => 'nullable|min:12|max:12',
            'mobile_carrier' => 'nullable|string|max:10',
            'role' => 'required|string|max:255',
            'notes' => 'nullable|string|max:255',
            'service_types' => 'required|string|max:255',
            'driving_license_number' => 'required|string|max:255',
            'registered_as' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_county' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_number' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'reg_expiry_date' => 'required_if:service_types,' . \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER . ',required_if:service_types,' . \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER . '|string|max:255',
            'state_id' => 'required|string|max:255',
            'signature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240', // Max size 10MB
        ]);

        $processServer = ProcessServer::find($id);

        $processServer->role = $request->role;
        $processServer->name = $request->fname . ' ' . $request->lname;
        $processServer->first_name = $request->fname;
        $processServer->last_name = $request->lname;
        $processServer->email = $request->email;
        $processServer->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
        $processServer->office_phone = CustomHelpers::cleanPhoneInput($validatedData['office_phone']);
        $processServer->mobile_carrier = $request->mobile_carrier;
        $processServer->state_id = $request->state_id;
        $processServer->county_id = $request->county_id;
        $processServer->notes = $request->notes;
        $processServer->service_type = $validatedData['service_types'];
        $processServer->driving_license_number = $validatedData['driving_license_number'];

        if ($validatedData['service_types'] == \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER || $validatedData['service_types'] == \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER) {        
            $processServer->registered_as = $validatedData['registered_as'];
            $processServer->registration_county = $validatedData['reg_county'];
            $processServer->registration_no = $validatedData['reg_number'];
            $processServer->registration_expiry_date = $validatedData['reg_expiry_date'];
        } else {        
            $processServer->registered_as = null;
            $processServer->registration_county = null;
            $processServer->registration_no = null;
            $processServer->registration_expiry_date = null;
        }

        // Process the image
        if ($request->has('signature_image') && !empty($request->signature_image)) {
            $image = $request->signature_image;
            $explode = explode('.', $request->signature_image->getClientOriginalName());
            $ext = $explode[count($explode) - 1];
            $image_name = $request->post('title');
            $image_name = 'signature_' . time() . '_' . rand(1000, 9999) . '.' . $ext ;
            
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

            // Specify the bucket name and the object key (filename)
            $bucket = env('AWS_BUCKET');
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
                return response()->json(['status' => false]);
            }
        
            // Save the S3 image path to the database
            $processServer->signature = $image_name;
        }

        $processServer->save();

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->fname . ' ' . $request->lname, 'email' => $request->email, 'id' => $processServer->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }

    public function store_coverage_area(Request $request)
    {
        $validatedData = $request->validate([
            'routine_fees' => 'required|numeric',
            'priority_fees' => 'required|numeric',
            'urgent_fees' => 'required|numeric',
            'on_demand_fees' => 'required|numeric',
        ],
        [
            'routine_fees.required' => 'Routine fee is required.',
            'priority_fees.required' => 'Priority fee is required.',
            'urgent_fees.required' => 'Urgent fee is required.',
            'on_demand_fees.required' => 'On-demand fee is required.',
            'routine_fees.numeric' => 'Routine fee must be a number.',
            'priority_fees.numeric' => 'Priority fee must be a number.',
            'urgent_fees.numeric' => 'Urgent fee must be a number.',
            'on_demand_fees.numeric' => 'On-demand fee must be a number.',
        ]);

        // Use updateOrCreate to either update the record or create a new one
        $coverageArea = ServeCoverageArea::updateOrCreate(
            [
                'zip_id' => $request->zipID, // Search criteria
                'server_id' => $request->server_id,
                'job_type_id' => $request->job_type_id,
            ],
            [
                'routine_fees' => $validatedData['routine_fees'],
                'priority_fees' => $validatedData['priority_fees'],
                'urgent_fees' => $validatedData['urgent_fees'],
                'on_demand_fees' => $validatedData['on_demand_fees'], // Optional
                'status' => $request->status
            ]
        );
    
        return response()->json([
            'status' => 'success',
            'message' => $coverageArea->wasRecentlyCreated 
                ? 'New record created successfully!' 
                : 'Record updated successfully!',
            'data' => $coverageArea,
        ]);
    }

    public function store_multiple_coverage_areas(Request $request)
    {
        // Retrieve the data as an array from the request
        $data = $request->input('data');  // This will be an array of JSON strings
    
        // Decode each entry in the array
        $decodedData = array_map('json_decode', $data);
    
        // Process the data
        foreach ($decodedData as $entry) {
            // Assuming you have a ServeCoverageArea model
            ServeCoverageArea::updateOrCreate(
                [
                    'zip_id' => $entry->zip_id,
                    'server_id' => $entry->server_id,
                    'job_type_id' => $entry->job_type_id
                ],
                [
                    'routine_fees' => $entry->routine_fees,
                    'priority_fees' => $entry->priority_fees,
                    'urgent_fees' => $entry->urgent_fees,
                    'on_demand_fees' => $entry->on_demand_fees,
                    'status' => $entry->status // Optional, if you want to handle status
                ]
            );
        }

        $url = '/view-vendor/' . $decodedData[0]->server_id . '?tab=add_new_area';
    
        return response()->json([
            'status' => 'success',
            'message' => 'Data saved successfully.',
            'url' => $url
        ]);
    }

    public function status_update_coverage_area(Request $request)
    {
        // Use updateOrCreate to either update the record or create a new one
        $coverageArea = ServeCoverageArea::where('zip_id', $request->zipID)->where('server_id', $request->server_id)->first();
        $coverageArea->status = $request->status;
        $coverageArea->save();
    
        return response()->json([
            'status' => 'success',
            'message' => 'Status updated successfully!',
            'data' => $coverageArea,
        ]);
    }

    public function assignAgentCoverageArea(Request $request)
    {
        // Use updateOrCreate to either update the record or create a new one
        $coverageArea = AgentCoverageArea::where('zip_id', $request->area_id)->where('agent_id', $request->agent_id)->where('server_id', $request->server_id)->first();
        if ($coverageArea) {
            $coverageArea->delete();
    
            return response()->json([
                'status' => 'success',
                'message' => 'The agent is removed from location'
            ]);
        } else {
            // If the record does not exist, create a new one
            AgentCoverageArea::create([
                'zip_id' => $request->area_id,
                'server_id' => $request->server_id,
                'serve_coverage_area_id' => $request->serve_coverage_area_id,
                'agent_id' => $request->agent_id,
                // Add other necessary fields here
            ]);
    
            return response()->json([
                'status' => 'success',
                'message' => 'The agent is assigned in this location successfully!',
            ]);
        }
    }

    public function pending_orders()
    {
        $orders = OrderJobsStatus::with('order', 'order.case')->where('status', OrderJobsStatus::STATUS_PENDING)->where('server_id', session('server_id'))->get()->toArray();
        return view('server.pending_orders', compact('orders'));
    }

    public function update_job_settings(Request $request)
    {
        $key = $request->post('key');
        $value = str_replace('T', ' ', $request->post('value'));
        $job_number = $request->post('job_number');
        $order_id = $request->post('order_id');

        $settings = JobSettings::where('key', $key)->where('job_number', $job_number)->where('order_id', $order_id)->first();

        if (empty($settings)) {
            $setting = new JobSettings();
            $setting->key = $key;
            $setting->value = $value;
            $setting->job_number = $job_number;
            $setting->order_id = $order_id;
            $setting->save();
        } else {
            $settings->value = $value;
            $settings->save();
        }

        return response()->json([
            'status' => true
        ]);
    }

    public function order_details(Request $request, $id)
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
            'orderJobSettings',
            'server',
            'servee',
            'servee.documents',
            'proofType',
            'all_status',
            'all_status.status'
        ])->where('id', $id)->first()->toArray();

        if( $order['server_id'] != session('server_id') ) return redirect('server/incoming-orders');
        
        if( empty($order) ) return redirect()->back();

        $orderStatuses = OrderStatus::whereHas('status', function ($query) {
            $query->where('type', 'executed');
        })->where('job_number', $order['job_id'])->get();
        
        $settings = [];
        foreach ($order['settings'] as $key => $setting) {
            $settings[$setting['key']] = $setting;
        }

        $order['settings'] = $settings;
        
        if( count($orderStatuses) < 1 )
        {
            $serverStatuses = ProcessServerStatus::orderBy('type')->orWhereIn('type', ['executed', 'pending'])->where('parent_id', null)->where('role', 'server')->get();
        } else {
            $serverStatuses = ProcessServerStatus::orderBy('type')->where('parent_id', null)->where('type', 'pending')->where('role', 'server')->get();
        }

        $serverInfo = ProcessServer::find(session('server_id'));

        $serveeInfo = json_decode($order['servee_info']);

        return view('server.order_details', compact('order', 'serverStatuses', 'serveeInfo', 'serverInfo'));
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

        try {

            $document = document::where('order_id', $order->order_id)->where('pos' , false)->get();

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

            foreach ($order->servee->documents as $key => $doc) 
            {
                $files[] = route('getStorageFile', $doc->id);
            }

            return response()->json(['files' => $files]);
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
                $jurisdictionName = $jurData->court_name;
            }

            $document = Document::where('order_id', $order->order_id)->where('pos', false)->get();

            $data = [
                'order' => $order,
                'document' => $document,
                'jurisdictionName' => $jurisdictionName
            ];

            $pdf = PDF::loadView('client.pdf.document', $data);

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

        $files = $order->servee->documents;
        foreach ($files as $file) {
            $filename = $file->document;
            $s3FilePath = 'apmaas/' . $filename;
            $tempFilePath = public_path('uploads/' . $filename);

            if (!File::exists(public_path('uploads/'))) {
                File::makeDirectory(public_path('uploads/'), 0755, true);
            }

            // Download the file from S3 to the local storage
            $tempFile = Storage::disk('s3')->get($s3FilePath);
            File::put($tempFilePath, $tempFile);

            $tempFiles[] = $tempFilePath;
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
            $this->mergePdf($tempFiles, $outputPath);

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

    public function fetch_child_server_status( Request $request, $id )
    {
        $status = false;
        $statusInfo = ProcessServerStatus::find($id);
        $data = [];

        if( $statusInfo->type == ProcessServerStatus::STATUS_PENDING )
        {
            $status = true;
            $data = ProcessServerStatus::where('parent_id', $id)->orWhere('parent_id', 0)->get();
        }

        return response()->json([
            'status' => $status,
            'data' => $data,
            'statusInfo' => $statusInfo
        ]);
    }

    public function settings()
    {
        $userInfo = ProcessServer::find(session('server_id'));

        $mobileCarriers = MobileCarrier::get();

        return view('server.settings', compact('userInfo', 'mobileCarriers'));
    }

    public function server_update(Request $req)
    {
        $server_id = session('server_id');
        // Validation rules for all required fields
        $rules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'street_address_1' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip_code' => 'required|string|max:255',
            'registration_county' => 'required|string|max:255',
            'registration_no' => 'required|string|max:255',
            'registration_expiry_date' => 'required|string|max:255',
            'phone' => 'required|regex:/^\+?1?[-. ]?\(?([0-9]{3})\)?[-. ]?([0-9]{3})[-. ]?([0-9]{4})$/',
            'office_phone' => 'required|regex:/^\+?1?[-. ]?\(?([0-9]{3})\)?[-. ]?([0-9]{3})[-. ]?([0-9]{4})$/',
            'mobile_carrier' => 'required',
            'role' => 'required',
            'notes' => 'nullable|string',
        ];

        // Validate the request
        $validatedData = $req->validate($rules);

        // Find the process server by server_id
        $processServer = ProcessServer::findOrFail($server_id);
    
        // Update the process server with the validated data
        $processServer->update($validatedData);

        // Redirect with a success message
        return redirect()->back()->with('success', 'Process server updated successfully!');
    }

    public function update_server_password_info(Request $req)
    {
        $server_id = session('server_id');

        // Validate the password fields
        $req->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]+$/'
            ],
            'confirm_password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]+$/',
                'same:password',
            ],
        ]);

        $processServer = ProcessServer::find($server_id);

        $processServer->update([
            'password' => Hash::make($req->input('password'))
        ]);

        return redirect()->back()->with('success', 'Password updated successfully');
    }

    public function add_vendors()
    {
        $states = State::all();
        return view('client.add_vendors', compact('states'));
    }

    public function store_vendors(Request $request)
    {
        
        $validatedData = $request->validate([
            'fname' => 'required|string|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/|max:255', // Allow spaces along with letters or alphanumeric
            'lname' => 'required|string|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/|max:255', // Allow spaces along with letters or alphanumeric
            'role' => 'required|string',
            'company_name' => 'required|string|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/|max:255', // Allow spaces along with letters or alphanumeric
            'email' => 'required|email|unique:process_servers,email',
            'phone' => 'required|min:12|max:12',
            'password' => 'required|string|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/|confirmed',
            'street_address_1' => 'required|string|max:255',
            'street_address_2' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zipcode' => 'required|string|regex:/^\d{5,6}$/', // Validates 5 or 6 digits
        ], [
            'fname.regex' => 'Please enter a valid first name.',
            'lname.regex' => 'Please enter a valid last name.',
            'company_name.regex' => 'Please enter a valid company name.',
            'phone.required' => 'The phone number field is required.',
            'phone.min' => 'The phone number must be 10 digits.', // Custom message for min
            'phone.max' => 'The phone number must be 10 digits.',
            'password.regex' => 'Please enter valid Password.',
            'zipcode.regex' => 'Please enter a valid 5 or 6 digits zip code.',
        ]);

        $phoneNumber = $request->phone;
        $phoneNumberWithoutSpaces = str_replace(' ', '', $phoneNumber);

        $serverRecord =   ProcessServer::create([
            'name' => $request->fname . ' ' . $request->lname,
            'first_name' => $request->fname,
            'last_name' => $request->lname,
            'role' => $request->role,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'phone' => $phoneNumberWithoutSpaces,
            'password' => bcrypt($request->password),
            'street_address_1' => $request->street_address_1,
            'street_address_2' => $request->street_address_2,
            'notes' => $request->notes,
            'state_id' => $request->state,
            'city' => $request->city,
            'zip_code' => $request->zipcode,
            'field_agent' => 0,
            'status' => 1,
        ]);

        if ($validatedData['role'] == \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE) {
            $serverRecord = ProcessServer::find($serverRecord->id);
            $serverRecord->affiliate = 1;
            $serverRecord->field_agent = 1;
            $serverRecord->vendor_id = $serverRecord->id;
            $serverRecord->save();
        }

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->name, 'email' => $request->email, 'id' => $serverRecord->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Added Successfully');
        return redirect()->back();
    }

    public function view_vendors(Request $request, $id)
    {
        $activeTab = !empty($request->get('tab')) ? $request->get('tab') : 'profile';
        $serverData = ProcessServer::where('id', $id)->first();
        $states = State::all();
        $mobileCarriers = MobileCarrier::all();
        $jobTypes = JobType::all();
        $california_state_id = UsaStateNameHelper::getStateId('CA');
        return view('client.vendor-details', compact('activeTab', 'serverData', 'states', 'mobileCarriers', 'jobTypes', 'california_state_id'));
    }

    public function update_vendors(Request $request, $id)
    {
        $validatedData = $request->validate([
            'company_name' => 'required|string|regex:/^(?=.*[A-Za-z])[A-Za-z0-9\s]+$/|max:255', // Allow spaces along with letters or alphanumeric
            'role' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:process_servers,email,' . $id,
            'phone' => 'required|min:12|max:12',
            'street_address_1' => 'required|string|max:255',
            'street_address_2' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zipcode' => 'required|string|regex:/^\d{5,6}$/', // Validates 5 or 6 digits
        ], [
            'phone.required' => 'The phone number field is required.',
            'phone.min' => 'The phone number must be 10 digits.', // Custom message for min
            'phone.max' => 'The phone number must be 10 digits.',
            'company_name.regex' => 'Please enter a valid company name.',
            'zipcode.regex' => 'Please enter a valid 5 or 6 digits zip code.',
        ]);       

        $processServer = ProcessServer::where('id', $id)->first();
        $processServer->company_name = $validatedData['company_name'];
        $processServer->role = $validatedData['role'];
        $processServer->name = $validatedData['name'];
        $processServer->email = $validatedData['email'];
        $processServer->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
        $processServer->street_address_1 = $validatedData['street_address_1'];
        $processServer->street_address_2 = $validatedData['street_address_2'];
        $processServer->notes = $validatedData['notes'];
        $processServer->state_id = $validatedData['state'];
        $processServer->city = $validatedData['city'];
        $processServer->zip_code = $validatedData['zipcode'];
        $processServer->save();

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => '', 'name' => $request->name, 'email' => $request->email, 'id' => $processServer->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }

    public function update_server_vendors(Request $request, $id)
    {
        $validatedData = $request->validate([
            'company_name' => 'required|string|max:255',
            'role' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:process_servers,email,' . $id,
            'phone' => 'required|min:12|max:12',
            'street_address_1' => 'required|string|max:255',
            'street_address_2' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zipcode' => 'required|string|max:255',
        ]);        

        $processServer = ProcessServer::where('id', $id)->first();
        $processServer->company_name = $validatedData['company_name'];
        $processServer->role = $validatedData['role'];
        $processServer->name = $validatedData['name'];
        $processServer->email = $validatedData['email'];
        $processServer->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
        $processServer->street_address_1 = $validatedData['street_address_1'];
        $processServer->street_address_2 = $validatedData['street_address_2'];
        $processServer->notes = $validatedData['notes'];
        $processServer->state_id = $validatedData['state'];
        $processServer->city = $validatedData['city'];
        $processServer->zip_code = $validatedData['zipcode'];
        $processServer->save();

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => '', 'name' => $request->name, 'email' => $request->email, 'id' => $processServer->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }
    
    public function processServersStatusChange(Request $request){
        $processServerData = ProcessServer::find($request->server_id);
        if ($processServerData->status == 1) {
            $status = 0;
        } else {
            $status = 1;
        }

        $processServerData->update([
            'status' => $status
        ]);
        
        return response()->json([
            'processServerData' => $processServerData,
            'message' => 'Status updated Successfully'
        ]);
    }
    
    public function filterProcessServers(Request $request){
        $query = ProcessServer::query();
    
        $query->where('status', $request->vendor_status)
              ->with('state')
              ->with('serveCoverageArea')
              ->orderBy('id', 'desc');


        if (!empty($request->vendor_id)) {
            $vendorID = $request->input('vendor_id');
            $query->where('id', $vendorID);
        }
        
        if (!empty($request->vendor_name)) {
            $userEmail = $request->input('vendor_name');
            $query->where('name', 'LIKE', '%' . $userEmail . '%');
        }

        if (!empty($request->vendor_address)) {
            $vendor_address = $request->input('vendor_address');
            $query->where('street_address_1', 'LIKE', '%' . $vendor_address . '%')
            ->orWhere('street_address_2', 'LIKE', '%' . $vendor_address . '%');
        }

        if (!empty($request->job_type)) {
            $jobType = $request->input('job_type');
            $query = $query->whereHas('serveCoverageArea', function ($subQuery) use ($jobType) {
                $subQuery->where('job_type_id', $jobType);
            });
        }

        if (!empty($request->area_state_id)) {
            $stateID = $request->input('area_state_id');
            $zipIDs = Zip::whereIn('state_id', $stateID)->pluck('id')->toArray();
            $query = $query->whereHas('serveCoverageArea', function ($subQuery) use ($zipIDs) {
                $subQuery->whereIn('zip_id', $zipIDs);
            });
        }

        if (!empty($request->area_county_id)) {
            $countyID = $request->input('area_county_id');
            $zipIDs = Zip::whereIn('county_id', $countyID)->pluck('id')->toArray();
            $query = $query->whereHas('serveCoverageArea', function ($subQuery) use ($zipIDs) {
                $subQuery->whereIn('zip_id', $zipIDs);
            });
        }

        if (!empty($request->area_city_id)) {
            $cityNames = $request->input('area_city_id');  // Retrieves the array of city IDs
            $cities = City::whereIn('state_id', $stateID)->whereIn('county_id', $countyID)->whereIn('alias_name', $cityNames)->get();
            $cityIDs = $cities->pluck('id')->toArray(); // Get all city IDs
            $zipIDs = Zip::whereIn('city_id', $cityIDs)->pluck('id')->toArray();
            $query = $query->whereHas('serveCoverageArea', function ($subQuery) use ($zipIDs) {
                if (is_array($zipIDs)) {
                    $subQuery->whereIn('zip_id', $zipIDs);
                } else {
                    $subQuery->where('zip_id', $zipIDs); // Handles single city ID as fallback
                }
            });
        }

        $query->where(function ($q) {
            $q->where(function ($nestedQuery) {
                $nestedQuery->where('vendor_id', null)
                            ->where('field_agent', 0);
            })
            ->orWhere('affiliate', 1);
        });
        
        $admins = $query->get();
        return response()->json($admins);
    }

    public function view_field_agent(Request $request, $id)
    {
        $activeTab = !empty($request->get('tab')) ? $request->get('tab') : 'profile';
        $serverData = ProcessServer::where('id', $id)->first();
        $states = State::all();
        $mobileCarriers = MobileCarrier::all();
        $jobTypes = JobType::all();
        $counties = County::where('state_id', $serverData->state_id)->get();
        if ($serverData->affiliate == 1) {
            $activeTab = 'add_new_area';
        }
        $california_state_id = UsaStateNameHelper::getStateId('CA');
        return view('client.field-agent-details', compact('activeTab', 'serverData', 'states', 'mobileCarriers', 'jobTypes', 'counties', 'california_state_id'));
    }

    public function view_server_field_agent(Request $request, $id)
    {
        $activeTab = !empty($request->get('tab')) ? $request->get('tab') : 'profile';
        $serverData = ProcessServer::where('id', $id)->first();
        $states = State::all();
        $mobileCarriers = MobileCarrier::all();
        $jobTypes = JobType::all();
        $counties = County::where('state_id', $serverData->state_id)->get();
        if ($serverData->affiliate == 1) {
            $activeTab = 'add_new_area';
        }
        $california_state_id = UsaStateNameHelper::getStateId('CA');
        return view('server.field-agent-details', compact('activeTab', 'serverData', 'states', 'mobileCarriers', 'jobTypes', 'counties', 'california_state_id'));
    }
    
    public function filterFieldAgents(Request $request){
        $query = ProcessServer::query();
        $query = $query
        ->where('vendor_id', $request->server_id)
        ->where('field_agent', 1)
        ->orderBy('id', 'desc');
        
        $severs = $query->get();
        return response()->json($severs);
    }

    public function server_profile(Request $request)
    {
        $activeTab = !empty($request->get('tab')) ? $request->get('tab') : 'profile';
        $serverData = ProcessServer::where('id', session('server_id'))->first();
        $states = State::all();
        $mobileCarriers = MobileCarrier::all();
        $jobTypes = JobType::all();
        $california_state_id = UsaStateNameHelper::getStateId('CA');
        $counties = [];
        if (($serverData->vendor_id == null && $serverData->field_agent == 0) || $serverData->affiliate == 1 ) {
            $view_blade = 'server.vendor-profile';
        } else {
            $counties = County::where('state_id', $serverData->state_id)->get();
            $view_blade = 'server.field-agent.agent-profile';
        }
        
        return view($view_blade , compact('activeTab', 'serverData', 'states', 'mobileCarriers', 'jobTypes', 'counties', 'california_state_id'));
    }

    public function recreate_deliverables_document_generate(Request $request){
        $tempFiles = [];
        $document = $request->data;
        foreach ($document as $file) {
            $filename = $file['document'];
            $s3FilePath = 'apmaas/' . $filename;
            $flattenedFilePath = public_path('uploads/flattened_' . $filename);

            if (!File::exists(public_path('uploads/'))) {
                File::makeDirectory(public_path('uploads/'), 0755, true);
            }

            // Download the file from S3 to the local storage
            $tempFileStream = Storage::disk('s3')->get($s3FilePath);

            // Flatten the PDF
            try {
                $this->flattenPdfWithPdftk($tempFileStream , $flattenedFilePath);
                $tempFiles[] = $flattenedFilePath;
            } catch (\Exception $e) {
                return response()->json(['status' => false, 'error' => 'Failed to flatten PDF: ' . $e->getMessage()], 500);
            }
        }

        $serviceFileName = 'deliver-pos-' . $request->job_id . '.pdf';
        $outputPath = public_path('uploads/deliver_pos/' . $serviceFileName);

        if (!File::exists(public_path('uploads/deliver_pos/'))) {
            File::makeDirectory(public_path('uploads/deliver_pos/'), 0755, true);
        }

        try {

            $this->mergePdf($tempFiles, $outputPath);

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

        $orderJobStatus = OrderJobsStatus::where('job_id', $request->job_id)->where('order_id', $request->order_id)->first();
        $orderJobStatus->deliver_document = $serviceFileName;
        $orderJobStatus->save();

        $base64EncodedName = base64_encode($serviceFileName);

        return response()->json([
            'status' => true,
            'service_link' => route('getS3File', [$base64EncodedName]),
            'service_name' => $serviceFileName
        ]);
    }

    function flattenPdfWithPdftk($inputStream, $outputPath)
    {
        $tempInputPath = tempnam(sys_get_temp_dir(), 'input_') . '.pdf';
        file_put_contents($tempInputPath, $inputStream);
    
        $command = "pdftk " . escapeshellarg($tempInputPath) . " output " . escapeshellarg($outputPath) . " flatten";
        exec($command, $output, $returnVar);
    
        // Clean up the temporary input file
        unlink($tempInputPath);
    
        if ($returnVar !== 0) {
            throw new \Exception("Failed to flatten PDF: " . implode("\n", $output));
        }
    }

    public function deliver_email_send(Request $request){
        $jobInfo = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'user',
                ]);
            },
            
        ])->where('order_id', $request->order_id)->where('job_id', $request->job_id)->first();
        $order = order::find($request->order_id);
        $case = CourtCase::where('order_id', $request->order_id)->first();
        $plaintiff_party = party::where('case_no', $case->case_no)->where('role_type', 'plaintiff')->first();
        $defendant_party = party::where('case_no', $case->case_no)->where('role_type', 'defendant')->first();

        $subject = $request->email_subject . ' for '. $plaintiff_party->name . ' vs ' . $defendant_party->name . ' , ' .$case->case_no;
        $base64EncodedName = base64_encode($jobInfo->deliver_document); 
        $service_link = route('getS3File', [$base64EncodedName]);
        $tosSend = $jobInfo->order->user->email;
        $data['service_link'] = $service_link;
        $data['order_number'] = $jobInfo->order_number;
        $data['b_code'] = $jobInfo->order->b_code;
        $data['internal_reference_number'] = $jobInfo->order->internal_reference_number;
        $data['email_subject'] = $request->email_subject;
        try {
            $mail = Mail::send('client.mail.pos-email', [
                'data' => $data,
            ], function ($message) use ($subject,  $tosSend) {
                $message->to([$tosSend])->subject($subject);
            });
        } catch (Exception $e) {
            throw $e;
        }
        if($request->type == 'email-close'){
            $jobInfo->status = 'completed';
            $jobInfo->save();
            $order->status = 'completed';
            $order->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Email sent successfully'
        ]);
    }
}
