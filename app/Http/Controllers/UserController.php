<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelpers;
use Illuminate\Http\Request;
use App\Models\admin;
use App\Models\AdminInfo;
use App\Models\Attorney;
use App\Models\Office;
use App\Models\PaymentFrequency;
use App\Models\State;
use Illuminate\Support\Facades\Mail;
use Aws\S3\S3Client;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Hash;
use App\Models\County;
use App\Models\ProcessServer;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function users()
    {
        $userInfo = admin::find(session('admin_id'));
        
        if( $userInfo->role == admin::ROLE_SUPER_ADMIN || $userInfo->role == admin::ROLE_OWNER_ADMIN )
        {
            $adminData = admin::orderBy('id', 'desc')->get();
        } else {
            $adminData = admin::where('owner_id', session('admin_id'))->orderBy('id', 'desc')->get();
        }

        $offices = Office::where('status', '1')->get();
        return view('client.users', compact('adminData', 'offices'));
    }

    public function accounts()
    {
        
        $clients = admin::where('role', admin::ROLE_OWNER_ADMIN)->with([
            'admin_info_single', 
            'adminInfo' => function ($query) {
            $query->with([
                'paymentFrequency'
            ]);
        }, 'attorney_info'])->orderBy('id', 'desc')->get();
        $payment_frequencies = PaymentFrequency::all();

        return view('client.accounts', compact('clients', 'payment_frequencies'));
    }
    
    public function filterAccounts(Request $request){
        $query = admin::query();
        $query = $query->where('role', admin::ROLE_OWNER_ADMIN)->where('owner_id', session('admin_id'))->with([
            'admin_info_single', 
            'adminInfo' => function ($query) {
            $query->with([
                'paymentFrequency',
                'office'
            ]);
        }, 'attorney_info'])->orderBy('id', 'desc');

        if (!empty($request->payment_frequency)) {
            $payment_frequency = $request->input('payment_frequency');

            // Modify the query to include payment_frequency filtering in the related order
            $query->whereHas('adminInfo', function ($query) use ($payment_frequency) {
                $query->where('payment_frequency', $payment_frequency);
            });
        }

        if (!empty($request->payment_option)) {
            $payment_option = $request->input('payment_option');

            // Modify the query to include payment_option filtering in the related order
            $query->whereHas('adminInfo', function ($query) use ($payment_option) {
                $query->where('payment_status', $payment_option);
            });
        }

        if (!empty($request->payment_type)) {
            $payment_type = $request->input('payment_type');

            // Modify the query to include payment_type filtering in the related order
            $query->whereHas('adminInfo', function ($query) use ($payment_type) {
                $query->where('payment_type', $payment_type);
            });
        }

        if (!empty($request->user_name)) {
            $userName = $request->input('user_name');
            $query->where('name', 'LIKE', '%' . $userName . '%');
        }
        
        if (!empty($request->user_email)) {
            $userEmail = $request->input('user_email');
            $query->where('email', 'LIKE', '%' . $userEmail . '%');
        }
        
        if (!empty($request->user_phone)) {
            $userPhone = $request->input('user_phone');
            $query->where('phone', 'LIKE', '%' . $userPhone . '%');
        }
        
        $admins = $query->get();
        return response()->json($admins);
    }
    
    public function openCreditStatusChange(Request $request){
        $adminData = admin::find($request->admin_id);
        if ($adminData->open_credit == 1) {
            $open_credit = 0;
        } else {
            $open_credit = 1;
        }

        $adminData->update([
            'open_credit' => $open_credit
        ]);
        
        return response()->json([
            'adminData' => $adminData,
            'message' => 'Open Credit updated Successfully'
        ]);
    }

    public function add_users()
    {
        $userInfo = admin::find(session('admin_id'));
        $offices = Office::where('status', '1')->get();
        $states = State::all();
        return view('client.add_users',compact('userInfo', 'offices', 'states'));
    }

    public function add_clients()
    {
        $ownerId = session('admin_id');
        $role = isset($_REQUEST['role']) ? $_REQUEST['role'] : '';
        $payment_frequency = PaymentFrequency::all();
        $offices = Office::where('status', '1')->get();
        return view('client.add_clients', compact('ownerId', 'role', 'payment_frequency', 'offices'));
    }

    public function store_users(Request $request)
    {
        $request->validate([
            'role' => 'required',
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'phone' => 'required|min:12|max:12',
            'job_title' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|min:12|max:12',
            'address1' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip' => 'required|string|max:10',
            'office_id' => 'required|string|max:10',
            'password' => 'required|string|min:8',
            'notes' => 'nullable|string|max:255',
            'auto_assign_orders' => 'nullable|string',
            'process_reg' => 'nullable|string|max:255',
            'reg_state' => 'required|string|max:255',
            'expiration_date' => 'nullable|string|max:255',
            'skype_id' => 'nullable|string|max:255',
            'signature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240', // Max size 10MB
            'service_types' => 'required|string|max:255',
            'registered_as' => [
                Rule::requiredIf(function () use ($request) {
                    return in_array($request->service_types, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::I_AM_LICENSED_PROCESS_SERVER]);
                }),
                'string', 'max:255'
            ]
        ],[
            'reg_state.required' => 'Reg County field is required.',
        ]);

        if ($request->auto_assign_orders == 'on') {
            $auto_sign_orders = 1;
        } else {
            $auto_sign_orders = 0;
        }

        $phoneNumber = $request->phone;
        $phoneNumberWithoutSpaces = str_replace(' ', '', $phoneNumber);

        $adminrecord =   admin::create([
            'owner_id' => session('admin_id'),
            'role' => $request->role,
            'name' => $request->fname . ' ' . $request->lname,
            'email' => $request->email,
            'phone' => $phoneNumberWithoutSpaces,
            'password' => bcrypt($request->password),
            'verified' => 1,
        ]);

        $mobileNumber = $request->mobile_number;
        $mobileNumberWithoutSpaces = str_replace(' ', '', $mobileNumber);

        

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
            $signature_image = $image_name;
        } else {
            $signature_image = null;
        }
        

        AdminInfo::create([
            'admin_id' => $adminrecord->id,
            'job_title' => $request->job_title,
            'mobile_number' => $mobileNumberWithoutSpaces,
            'address' => $request->address1,
            'address2' => $request->address2,
            'state' => $request->state,
            'state_id' => $request->state_id,
            'city' => $request->city,
            'zip' => $request->zip,
            'notes' => $request->notes,
            'auto_assign_orders' => $auto_sign_orders,
            'process_reg' => $request->process_reg,
            'county' => $request->county,
            'county_id' => $request->county_id,
            'office_id' => $request->office_id,
            'expiration_date' => $request->expiration_date,
            'skype_id' => $request->skype_id,
            'signature_image' => $signature_image,
            'service_type' => $request->service_types,
            'registered_as' => $request->registered_as
        ]);

        Mail::send('client.mail.welcome', ['type' => $request->deperment, 'pass' => $request->password, 'name' => $request->name, 'email' => $request->email, 'id' => $adminrecord->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        return response()->json([
            'message' => 'Added Successfully',
            'success' => true
        ]);
    }

    public function store_account_users(Request $request)
    {
        $validatedData = $request->validate([
            'role' => 'required',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'phone' => 'required|min:12|max:12',
            'password' => 'required|string|min:8',
            'attorney' => 'nullable|string',
            'bar_id' => 'nullable|required_if:attorney,on|string',
        ]);

        if ($request->attorney == 'on') {
            $attorney = 1;
        } else {
            $attorney = 0;
        }

        $phoneNumber = $request->phone;
        $phoneNumberWithoutSpaces = str_replace(' ', '', $phoneNumber);

        $adminrecord =   admin::create([
            'owner_id' => $request->owner_id,
            'role' => $request->role,
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'phone' => $phoneNumberWithoutSpaces,
            'password' => bcrypt($request->password),
            'attorney' => $attorney,
            'verified' => 1,
            'account_status' => 1
        ]);
        

        AdminInfo::create([
            'admin_id' => $adminrecord->id,
        ]);

        if (!empty($validatedData['attorney']) && $validatedData['attorney']) {
            Attorney::create([
                'admin_id' => $adminrecord->id,
                'owner_id' => $request->owner_id,
                'name' => $validatedData['first_name'] . ' ' . $validatedData['last_name'],
                'email' => $validatedData['email'],
                'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
                'temp_password' => $validatedData['password'],
                'password' => Hash::make($validatedData['password']),
                'b_id' => $validatedData['bar_id'],
            ]);
        }

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->name, 'email' => $request->email, 'id' => $adminrecord->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Added Successfully');
        return response()->json($adminrecord);
    }

    public function store_account_users_for_client(Request $request)
    {
        $validatedData = $request->validate([
            'role' => 'required',
            //'name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'phone' => 'required|min:12|max:12',
            'password' => 'required|string|min:8',
            'attorney' => 'nullable|string',
            'bar_id' => 'nullable|required_if:attorney,on|string',
        ]);

        if ($request->attorney == 'on') {
            $attorney = 1;
        } else {
            $attorney = 0;
        }

        $phoneNumber = $request->phone;
        $phoneNumberWithoutSpaces = str_replace(' ', '', $phoneNumber);

        $adminrecord =   admin::create([
            'owner_id' => $request->owner_id,
            'role' => $request->role,
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'phone' => $phoneNumberWithoutSpaces,
            'password' => bcrypt($request->password),
            'attorney' => $attorney,
            'verified' => 1,
            'account_status' => 1
        ]);
        

        AdminInfo::create([
            'admin_id' => $adminrecord->id,
        ]);

        if (!empty($validatedData['attorney']) && $validatedData['attorney']) {
            Attorney::create([
                'admin_id' => $adminrecord->id,
                'owner_id' => $request->owner_id,
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
                'temp_password' => $validatedData['password'],
                'password' => Hash::make($validatedData['password']),
                'b_id' => $validatedData['bar_id'],
            ]);
        }

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->name, 'email' => $request->email, 'id' => $adminrecord->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Added Successfully');
        return response()->json($adminrecord);
    }


    public function update_account_users(Request $request)
    {
        $validatedData = $request->validate([
            'role' => 'required',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                // Use the unique rule correctly by specifying the user ID to ignore
                'unique:admins,email,' . $request->user_id, // Correct syntax
            ],
            'phone' => 'required|min:12|max:12',
            'password' => 'required|string|min:8',
            'attorney' => 'nullable|string',
            'bar_id' => 'nullable|required_if:attorney,on|string',
        ]);

        if ($request->attorney == 'on') {
            $attorney = 1;
        } else {
            $attorney = 0;
        }

        $phoneNumber = $request->phone;
        $phoneNumberWithoutSpaces = str_replace(' ', '', $phoneNumber);

        $adminrecord = admin::where('id', $request->user_id)->first();
        $adminrecord->name = $validatedData['first_name'] . ' ' . $validatedData['last_name'];
        $adminrecord->email = $validatedData['email'];
        $adminrecord->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
        $adminrecord->password = Hash::make($validatedData['password']);
        $adminrecord->attorney = $attorney;
        $adminrecord->save();

        $existing_attorney = Attorney::where('admin_id', $request->user_id)->first();
        if (!empty($validatedData['attorney']) && $validatedData['attorney']) {
            if (empty($existing_attorney)) {
                Attorney::create([
                    'admin_id' => $adminrecord->id,
                    'owner_id' => $request->owner_id,
                    'name' => $validatedData['first_name'] . ' ' . $validatedData['last_name'],
                    'email' => $validatedData['email'],
                    'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
                    'temp_password' => $validatedData['password'],
                    'password' => Hash::make($validatedData['password']),
                    'b_id' => $validatedData['bar_id'],
                ]);
            }
            else {
                $existing_attorney->name = $validatedData['first_name'] . ' ' . $validatedData['last_name'];
                $existing_attorney->email = $validatedData['email'];
                $existing_attorney->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
                $existing_attorney->b_id = $validatedData['bar_id'];
                $existing_attorney->save();
            }
        }
        else {
            if ($existing_attorney) {
                $existing_attorney->delete(); // This line will throw an error if $existing_attorney is null
            }
        }

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->name, 'email' => $request->email, 'id' => $adminrecord->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Updated Successfully');
        return response()->json($adminrecord);
    }


    public function update_account_users_for_client(Request $request)
    {
        $validatedData = $request->validate([
            'role' => 'required',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                // Use the unique rule correctly by specifying the user ID to ignore
                'unique:admins,email,' . $request->user_id, // Correct syntax
            ],
            'phone' => 'required|min:12|max:12',
            'password' => 'required|string|min:8',
            'attorney' => 'nullable|string',
            'bar_id' => 'nullable|required_if:attorney,on|string',
        ]);

        if ($request->attorney == 'on') {
            $attorney = 1;
        } else {
            $attorney = 0;
        }

        $phoneNumber = $request->phone;
        $phoneNumberWithoutSpaces = str_replace(' ', '', $phoneNumber);

        $adminrecord = admin::where('id', $request->user_id)->first();
        $adminrecord->name = $validatedData['first_name'] . ' ' . $validatedData['last_name'];
        $adminrecord->email = $validatedData['email'];
        $adminrecord->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
        $adminrecord->password = Hash::make($validatedData['password']);
        $adminrecord->attorney = $attorney;
        $adminrecord->save();

        $existing_attorney = Attorney::where('admin_id', $request->user_id)->first();
        if (!empty($validatedData['attorney']) && $validatedData['attorney']) {
            if (empty($existing_attorney)) {
                Attorney::create([
                    'admin_id' => $adminrecord->id,
                    'owner_id' => $request->owner_id,
                    'name' => $validatedData['first_name'] . ' ' . $validatedData['last_name'],
                    'email' => $validatedData['email'],
                    'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
                    'temp_password' => $validatedData['password'],
                    'password' => Hash::make($validatedData['password']),
                    'b_id' => $validatedData['bar_id'],
                ]);
            }
            else {
                $existing_attorney->name = $validatedData['first_name'] . ' ' . $validatedData['last_name'];
                $existing_attorney->email = $validatedData['email'];
                $existing_attorney->phone = CustomHelpers::cleanPhoneInput($validatedData['phone']);
                $existing_attorney->b_id = $validatedData['bar_id'];
                $existing_attorney->save();
            }
        }
        else {
            if ($existing_attorney) {
                $existing_attorney->delete(); // This line will throw an error if $existing_attorney is null
            }
        }

        Mail::send('client.mail.welcome', ['type' => '', 'pass' => $request->password, 'name' => $request->name, 'email' => $request->email, 'id' => $adminrecord->id], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $request->session()->flash('success', 'Updated Successfully');
        return response()->json($adminrecord);
    }

    public function edit_users($id)
    {
        $adminData = admin::with('admin_info_single', 'attorney_info')->where('id', $id)->first();
        return view('client.edit_users', compact('adminData'));
    }

    public function view_clients($id, Request $request)
    {
        $activeTab = !empty($request->get('tab')) ? $request->get('tab') : 'profile';

        $adminData = admin::with([
            'admin_info_single', 
            'adminInfo' => function ($query) {
            $query->with([
                'paymentFrequency'
            ]);
        }, 'attorney_info'])->where('id', $id)->first();
        $payment_frequency = PaymentFrequency::all();
        $offices = Office::where('status', '1')->with('office_hours')->get();
        // Example usage
        $customerId = $adminData->adminInfo->stax_customer_id; // The tokenized payment method
        $paymentToken = $adminData->adminInfo->payment_token; // The tokenized payment method
        $paymentInfo = $this->getPaymentMethods($customerId, $paymentToken)[0];
        return view('client.client_details', compact('activeTab', 'adminData', 'payment_frequency', 'paymentInfo', 'offices'));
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

    public function update_users(Request $request, $id)
    {
        $request->validate([
            'role' => 'required',
            'name' => 'required|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'mobile_number' => 'nullable|min:12|max:12',
            'address1' => 'required|string|max:255',
            'address2' => 'nullable|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zip' => 'required|string|max:10',
            'office_id' => 'required|string|max:10',
            'notes' => 'nullable|string|max:255',
            'auto_assign_orders' => 'nullable|string',
            'process_reg' => 'nullable|string|max:255',
            'reg_state' => 'nullable|string|max:255',
            'expiration_date' => 'nullable|string|max:255',
            'skype_id' => 'nullable|string|max:255',
            'signature_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:10240', // Max size 10MB
            'service_types' => 'required|string|max:255',
            'registered_as' => [
                Rule::requiredIf(function () use ($request) {
                    return in_array($request->service_types, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::I_AM_LICENSED_PROCESS_SERVER]);
                }),
                'string', 'max:255'
            ]
        ],[
            'reg_state.required' => 'Reg County field is required.',
        ]);

        if ($request->auto_assign_orders == 'on') {
            $auto_sign_orders = 1;
        } else {
            $auto_sign_orders = 0;
        }

        $admin = admin::find($id);
        $admin->role = $request->role;
        $admin->name = $request->name;
        
        $admin->save();

        $mobileNumber = $request->mobile_number;
        $mobileNumberWithoutSpaces = str_replace(' ', '', $mobileNumber);

        $signature_image = null;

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
            $signature_image = $image_name;
        }else{
            $signature_image = $request->old_signature_image;
        }

        $adminInfo = AdminInfo::where('admin_id', $id)->first();
        if ($adminInfo) {
            $adminInfo->job_title = $request->job_title;
            $adminInfo->mobile_number = $mobileNumberWithoutSpaces;
            $adminInfo->address = $request->address1;
            $adminInfo->address2 = $request->address2;
            $adminInfo->state = $request->state;
            $adminInfo->state_id = $request->state_id;
            $adminInfo->city = $request->city;
            $adminInfo->zip = $request->zip;
            $adminInfo->notes = $request->notes;
            $adminInfo->auto_assign_orders = $auto_sign_orders;
            $adminInfo->process_reg = $request->process_reg;
            $adminInfo->county = $request->reg_state;
            $adminInfo->county_id = $request->county_id;
            $adminInfo->office_id = $request->office_id;
            $adminInfo->expiration_date = $request->expiration_date;
            $adminInfo->skype_id = $request->skype_id;
            $adminInfo->sign_type = $request->sign_type;
            $adminInfo->signature_image = $signature_image;
            $adminInfo->service_type = $request->service_types;
            $adminInfo->registered_as = $request->registered_as;
            $adminInfo->save();
        }

        return response()->json([
            'message' => 'Updated Successfully',
            'success' => true
        ]);
    }

    public function update_clients(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'deperment' => 'required|max:255',
            'acc_name' => 'required|max:255',
            'address' => 'required|string|max:255',
            'office_id' => 'required|string',
            'primary_contact_name' => 'required|string|max:255',
            'primary_contact_email' => 'required|email|max:255',
            'primary_contact_phone_number' => 'required|min:12|max:12',
            'secondary_contact_name' => 'nullable|string|max:255',
            'secondary_contact_email' => 'nullable|email|max:255',
            'secondary_contact_phone_number' => 'nullable|min:12|max:12',
            'notes' => 'nullable|string',
            'payment_status' => 'required|string',
            'payment_frequency' => 'required|string', // Password field
            'pre_auth' => 'required|string',
            'primary_billing_name' => 'required|max:255',
            'primary_billing_email' => 'required|max:255',
            'primary_billing_phone' => 'required|max:12',
            'business_state' => 'required|string|max:255',
            'business_city' => 'required|string|max:255',
            'business_zipcode' => 'required|string|max:10',
            'invoice_code' => 'nullable|string|max:255',
        ]);

        $admin = admin::find($id);
        $admin->name = $request->name;
        $admin->save();

        $adminInfo = AdminInfo::where('admin_id', $id)->first();
        if ($adminInfo) {
            $adminInfo->type_of_account = $request->deperment;
            $adminInfo->address = $request->address;
            $adminInfo->office_id = $request->office_id;
            $adminInfo->primary_contact_name = $request->primary_contact_name;
            $adminInfo->primary_contact_email = $request->primary_contact_email;
            $adminInfo->primary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->primary_contact_phone_number);
            $adminInfo->secondary_contact_name = $request->secondary_contact_name;
            $adminInfo->secondary_contact_email = $request->secondary_contact_email;
            $adminInfo->secondary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->secondary_contact_phone_number);
            $adminInfo->notes = $request->notes;
            $adminInfo->payment_status = $request->payment_status;
            $adminInfo->payment_frequency = $request->payment_frequency;
            $adminInfo->pre_auth = $request->pre_auth;
            $adminInfo->state = $request->business_state;
            $adminInfo->city = $request->business_city;
            $adminInfo->zip = $request->business_zipcode;
            $adminInfo->account_name = $request->acc_name;
            $adminInfo->billing_name = $request->primary_billing_name;
            $adminInfo->billing_email = $request->primary_billing_email;
            $adminInfo->billing_phone = CustomHelpers::cleanPhoneInput($request->primary_billing_phone);
            $adminInfo->billing_code_on_invoice = ($request->invoice_code == 'Yes') ? 1 : 0;
            $adminInfo->save();
        }

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }

    public function update_clients_profile(Request $request , $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'deperment' => 'required|max:255',
            'acc_name' => 'required|max:255',
            'address' => 'required|string|max:255',
            'office_id' => 'required|string',
            'primary_contact_name' => 'required|string|max:255',
            'primary_contact_email' => 'required|email|max:255',
            'primary_contact_phone_number' => 'required|min:12|max:12',
            'secondary_contact_name' => 'nullable|string|max:255',
            'secondary_contact_email' => 'nullable|email|max:255',
            'secondary_contact_phone_number' => 'nullable|min:12|max:12',
            'notes' => 'nullable|string',
            'payment_status' => 'required|string',
            'payment_frequency' => 'required|string', // Password field
            'pre_auth' => 'required|string',
            'primary_billing_name' => 'required|max:255',
            'primary_billing_email' => 'required|max:255',
            'primary_billing_phone' => 'required|max:12',
            'business_state' => 'required|string|max:255',
            'business_city' => 'required|string|max:255',
            'business_zipcode' => 'required|string|max:10',
            'invoice_code' => 'nullable|string|max:255',
        ]);

        $admin = admin::find($id);
        $admin->name = $request->name;
        $admin->save();

        $adminInfo = AdminInfo::where('admin_id', $id)->first();
        if ($adminInfo) {
            $adminInfo->type_of_account = $request->deperment;
            $adminInfo->address = $request->address;
            $adminInfo->office_id = $request->office_id;
            $adminInfo->primary_contact_name = $request->primary_contact_name;
            $adminInfo->primary_contact_email = $request->primary_contact_email;
            $adminInfo->primary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->primary_contact_phone_number);
            $adminInfo->secondary_contact_name = $request->secondary_contact_name;
            $adminInfo->secondary_contact_email = $request->secondary_contact_email;
            $adminInfo->secondary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->secondary_contact_phone_number);
            $adminInfo->notes = $request->notes;
            $adminInfo->payment_status = $request->payment_status;
            $adminInfo->payment_frequency = $request->payment_frequency;
            $adminInfo->pre_auth = $request->pre_auth;
            $adminInfo->state = $request->business_state;
            $adminInfo->city = $request->business_city;
            $adminInfo->zip = $request->business_zipcode;
            $adminInfo->account_name = $request->acc_name;
            $adminInfo->billing_name = $request->primary_billing_name;
            $adminInfo->billing_email = $request->primary_billing_email;
            $adminInfo->billing_phone = CustomHelpers::cleanPhoneInput($request->primary_billing_phone);
            $adminInfo->billing_code_on_invoice = ($request->invoice_code == 'Yes') ? 1 : 0;
            $adminInfo->save();
        }

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }

    public function update_account_users_profile(Request $request , $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'deperment' => 'required|max:255',
            'acc_name' => 'required|max:255',
            'address' => 'required|string|max:255',
            'office_id' => 'required|string',
            'primary_contact_name' => 'required|string|max:255',
            'primary_contact_email' => 'required|email|max:255',
            'primary_contact_phone_number' => 'required|min:12|max:12',
            'secondary_contact_name' => 'nullable|string|max:255',
            'secondary_contact_email' => 'nullable|email|max:255',
            'secondary_contact_phone_number' => 'nullable|min:12|max:12',
            'notes' => 'nullable|string',
            'payment_status' => 'required|string',
            'payment_frequency' => 'required|string', // Password field
            'pre_auth' => 'required|string',
            'primary_billing_name' => 'required|max:255',
            'primary_billing_email' => 'required|max:255',
            'primary_billing_phone' => 'required|max:12',
            'business_state' => 'required|string|max:255',
            'business_city' => 'required|string|max:255',
            'business_zipcode' => 'required|string|max:10',
            'invoice_code' => 'nullable|string|max:255',
        ]);

        $admin = admin::find($id);
        $admin->name = $request->name;
        $admin->save();

        $adminInfo = AdminInfo::where('admin_id', $id)->first();
        if ($adminInfo) {
            $adminInfo->type_of_account = $request->deperment;
            $adminInfo->address = $request->address;
            $adminInfo->office_id = $request->office_id;
            $adminInfo->primary_contact_name = $request->primary_contact_name;
            $adminInfo->primary_contact_email = $request->primary_contact_email;
            $adminInfo->primary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->primary_contact_phone_number);
            $adminInfo->secondary_contact_name = $request->secondary_contact_name;
            $adminInfo->secondary_contact_email = $request->secondary_contact_email;
            $adminInfo->secondary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->secondary_contact_phone_number);
            $adminInfo->notes = $request->notes;
            $adminInfo->payment_status = $request->payment_status;
            $adminInfo->payment_frequency = $request->payment_frequency;
            $adminInfo->pre_auth = $request->pre_auth;
            $adminInfo->state = $request->business_state;
            $adminInfo->city = $request->business_city;
            $adminInfo->zip = $request->business_zipcode;
            $adminInfo->account_name = $request->acc_name;
            $adminInfo->billing_name = $request->primary_billing_name;
            $adminInfo->billing_email = $request->primary_billing_email;
            $adminInfo->billing_phone = CustomHelpers::cleanPhoneInput($request->primary_billing_phone);
            $adminInfo->billing_code_on_invoice = ($request->invoice_code == 'Yes') ? 1 : 0;
            $adminInfo->save();
        } else {
            // If AdminInfo does not exist, create a new record
            $adminInfo = new AdminInfo();
            $adminInfo->admin_id = $admin->id;
            $adminInfo->type_of_account = $request->deperment;
            $adminInfo->address = $request->address;
            $adminInfo->office_id = $request->office_id;
            $adminInfo->primary_contact_name = $request->primary_contact_name;
            $adminInfo->primary_contact_email = $request->primary_contact_email;
            $adminInfo->primary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->primary_contact_phone_number);
            $adminInfo->secondary_contact_name = $request->secondary_contact_name;
            $adminInfo->secondary_contact_email = $request->secondary_contact_email;
            $adminInfo->secondary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->secondary_contact_phone_number);
            $adminInfo->notes = $request->notes;
            $adminInfo->payment_status = $request->payment_status;
            $adminInfo->payment_frequency = $request->payment_frequency;
            $adminInfo->pre_auth = $request->pre_auth;
            $adminInfo->state = $request->business_state;
            $adminInfo->city = $request->business_city;
            $adminInfo->zip = $request->business_zipcode;
            $adminInfo->account_name = $request->acc_name;
            $adminInfo->billing_name = $request->primary_billing_name;
            $adminInfo->billing_email = $request->primary_billing_email;
            $adminInfo->billing_phone = CustomHelpers::cleanPhoneInput($request->primary_billing_phone);
            $adminInfo->billing_code_on_invoice = ($request->invoice_code == 'Yes') ? 1 : 0;
            $adminInfo->save();
        }

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }

    public function update_offices(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'deperment' => 'nullable|string|max:255',
            'acc_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'primary_contact_name' => 'required|string|max:255',
            'primary_contact_email' => 'required|email|max:255',
            'primary_contact_phone_number' => 'required|min:12|max:12',
            'secondary_contact_name' => 'nullable|string|max:255',
            'secondary_contact_email' => 'nullable|email|max:255',
            'secondary_contact_phone_number' => 'nullable|min:12|max:12',
            'notes' => 'nullable|string',
            'payment_status' => 'required|string',
            'payment_frequency' => 'required|string', // Password field
            'pre_auth' => 'required|string',
            'primary_billing_name' => 'nullable|string|max:255',
            'primary_billing_email' => 'nullable|email|max:255',
            'business_state' => 'nullable|string|max:255',
            'business_city' => 'nullable|string|max:255',
            'primary_billing_phone' => 'nullable|min:12|max:12',
            'invoice_code' => 'nullable|string|max:255',
            'business_zipcode' => 'nullable|string|max:10',
        ]);

        $admin = admin::find($id);
        $admin->name = $request->name;
        $admin->save();

        $adminInfo = AdminInfo::where('admin_id', $id)->first();
        if ($adminInfo) {
            $adminInfo->type_of_account = $request->deperment;
            $adminInfo->address = $request->address;
            $adminInfo->primary_contact_name = $request->primary_contact_name;
            $adminInfo->primary_contact_email = $request->primary_contact_email;
            $adminInfo->primary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->primary_contact_phone_number);
            $adminInfo->secondary_contact_name = $request->secondary_contact_name;
            $adminInfo->secondary_contact_email = $request->secondary_contact_email;
            $adminInfo->secondary_contact_phone_number = CustomHelpers::cleanPhoneInput($request->secondary_contact_phone_number);
            $adminInfo->notes = $request->notes;
            $adminInfo->payment_status = $request->payment_status;
            $adminInfo->payment_frequency = $request->payment_frequency;
            $adminInfo->pre_auth = $request->pre_auth;
            $adminInfo->billing_state = $request->business_state;
            $adminInfo->billing_city = $request->business_city;
            $adminInfo->zip = $request->business_zipcode;
            $adminInfo->account_name = $request->acc_name;
            $adminInfo->billing_name = $request->primary_billing_name;
            $adminInfo->billing_email = $request->primary_billing_email;
            $adminInfo->billing_phone = CustomHelpers::cleanPhoneInput($request->primary_billing_phone);
            $adminInfo->billing_code_on_invoice = isset($validatedData['invoice_code']) && $validatedData['invoice_code'] == 'Yes' ? true : false;
            $adminInfo->save();
        }

        $request->session()->flash('success', 'Updated Successfully');
        return redirect()->back();
    }


    public function delete_users($id)
    {
        admin::find($id)->delete();
        $adminInfo = AdminInfo::where('admin_id', $id)->first();
        if( !empty($adminInfo) )
        {
            $adminInfo->delete();
        }
        
        $attorney = Attorney::where('admin_id', $id)->first();
        if( !empty($attorney) )
        {
            $attorney->delete();
        }
        
        return redirect()->route('users')->with('success', 'User was deleted successfully');
    }

    public function user_details($id)
    {
        $adminData = admin::with([
            'admin_info_single', 
            'adminInfo' => function ($query) {
            $query->with([
                'paymentFrequency',

            ]);
        }, 'attorney_info'])->where('id', $id)->first();        
        return response()->json($adminData);
    }

    public function view_users($id)
    {
        $userInfo = admin::find(session('admin_id'));
        $adminData = admin::with([
            'admin_info_single', 
            'adminInfo' => function ($query) {
            $query->with([
                'paymentFrequency',

            ]);
        }, 'attorney_info'])->where('id', $id)->first();
        $payment_frequency = PaymentFrequency::all();
        $offices = Office::where('status', '1')->with('office_hours')->get();
        // Example usage
        $customerId = $adminData->adminInfo->stax_customer_id; // The tokenized payment method
        $paymentToken = $adminData->adminInfo->payment_token; // The tokenized payment method
        $paymentInfo = $this->getPaymentMethods($customerId, $paymentToken)[0];
        $states = State::all();
        return view('client.user_details', compact('adminData', 'payment_frequency', 'paymentInfo', 'offices', 'userInfo','states'));
    }

    public function approve_users($id, Request $request)
    {
        $user = admin::find($id);
        $user->open_credit_verify = 1;
        $user->save();
        $request->session()->flash('success', 'Open credit request has been approved');
        return redirect()->route('open_credit_requests');
    }

    public function reject_users($id, Request $request)
    {
        $user = admin::find($id);
        $user->open_credit_verify = 2;
        $user->save();
        $request->session()->flash('error', 'Open credit request has been rejected successfully');
        return redirect()->route('open_credit_requests');
    }

    public function userDetails($id)
    {
        return admin::with('admin_info_single', 'attorney_info')->where('id', $id)->first();
    }

    public function inviteUser(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'role' => 'required',
        ]);

        $email = $request->email;
        $role = $request->role;

        Mail::send('client.mail.inviteUser', ['email' => $email, 'role' => $role, 'ownerId' => session('admin_id')], function ($message) use ($email) {
            $message->to($email)->subject("Your are Invited!!");
        });

        $request->session()->flash('success', 'Invitation link has been sent successfully');
        return redirect()->back();
    }
    
    public function filterUsers(Request $request){
        $query = admin::query();
        $query = $query
        ->where('owner_id', session('admin_id'))
        ->where(function ($query) {
            $query->where('role', admin::ROLE_STAFF_ADMIN)
                ->orWhere('role', admin::ROLE_ATTORNEY_ADMIN)
                ->orWhere('role', admin::ROLE_ATTORNEY_STAFF_MEMBER)
                ->orWhere('role', admin::ROLE_STAFF_MEMBER);
        })
        ->with([
            'admin_info_single', 
            'adminInfo' => function ($query) {
            $query->with([
                'paymentFrequency',
                'office'
            ]);
        }, 'attorney_info'])
        ->orderBy('id', 'desc');

        if (!empty($request->user_name)) {
            $userName = $request->user_name;
            $query->where('name', 'LIKE', '%' . $userName . '%');
        }
        
        if (!empty($request->user_email)) {
            $userEmail = $request->input('user_email');
            $query->where('email', 'LIKE', '%' . $userEmail . '%');
        }
        
        if (!empty($request->office_id)) {
            $office_id = $request->input('office_id');

            $query->whereHas('adminInfo', function ($query) use ($office_id) {
                $query->where('office_id', $office_id);
            });
        }

        if (!empty($request->user_role)) {
            $user_role = $request->input('user_role');
            $query->where('role', 'LIKE', '%' . $user_role . '%');
        }

        if ($request->auto_assign_orders != 'all') {
            $auto_assign_orders = $request->input('auto_assign_orders');

            $query->whereHas('adminInfo', function ($query) use ($auto_assign_orders) {
                $query->where('auto_assign_orders', $auto_assign_orders);
            });
        }
        
        $account_status = $request->input('account_status');

        $query->where('account_status', $account_status);
        
        $admins = $query->get();
        return response()->json($admins);
    }
    
    public function filterAccountUsers(Request $request){
        $query = admin::query();
        $account_status = (int) $request->input('account_status');
        $query = $query
        ->where('owner_id', $request->admin_id)
        ->where('role', admin::ROLE_STAFF)
        ->where('account_status', $account_status)
        ->with([
            'admin_info_single', 
            'adminInfo' => function ($query) {
            $query->with([
                'paymentFrequency',
                'office'
            ]);
        }, 'attorney_info'])
        ->orderBy('id', 'desc');

        if (!empty($request->user_name)) {
            $userName = $request->input('user_name');
            $query->where('name', 'LIKE', '%' . $userName . '%');
        }
        
        if (!empty($request->user_email)) {
            $userEmail = $request->input('user_email');
            $query->where('email', 'LIKE', '%' . $userEmail . '%');
        }

        if (!empty($request->user_phone)) {
            $user_phone = $request->input('user_phone');
            $query->where('phone', 'LIKE', '%' . $user_phone . '%');
        }

        if (!empty($request->account_status)) {
            $account_status = $request->input('account_status');

            $query->where('account_status', $account_status);
        }
        
        $admins = $query->get();
        return response()->json($admins);
    }
}
