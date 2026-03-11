<?php

namespace App\Http\Controllers;

use App\Models\MobileCarrier;
use App\Models\ProcessServer;
use Aws\S3\S3Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ServerController extends Controller
{
    public function ghlServerRegister(Request $request)
    {
        try {
            // Log the start of the registration process
            Log::info('Server registration started', ['email' => $request->input('email')]);

            $hashedPassword = Hash::make($request->input('Password'));

            $server = new ProcessServer();
            $server->first_name = $request->input('first_name');
            $server->last_name = $request->input('last_name');
            $server->name = $request->input('full_name');
            $server->company_name = $request->input('company_name');
            $server->street_address_1 = $request->input('address1');
            $server->city = $request->input('city');
            $server->state = $request->input('state');
            $server->zip_code = $request->input('postal_code');
            $server->registration_county = $request->input('Registration County');
            $server->registration_no = $request->input('Registration No.');
            $server->registration_expiry_date = $request->input('Registration Expiry Date');
            $server->email = $request->input('email');
            $server->phone = $request->input('phone');
            $server->mobile_carrier = $request->input('Mobile Carrier');
            $server->password = $hashedPassword;
            $server->role = ProcessServer::ROLE_SERVER_VENDOR;

            Log::info('Server information populated', ['server' => $server->toArray()]);

            // Mandatory files
            $mandatoryFiles = [
                'Driver License Image Uploaded ' => 'driver_license_image',
                'Upload Coverage Area and Fees Details' => 'coverage_area_fees_details',
                'Upload Process Server License Image ' => 'process_server_license_image',
                'Copy of Bond Uploaded' => 'copy_of_bond'
            ];

            // Handle mandatory file uploads
            foreach ($mandatoryFiles as $inputName => $columnName) {
                if ($request->has($inputName) && !empty($request->input($inputName))) {
                    $fileUrl = $request->input($inputName)[0];
                    $fileContent = file_get_contents($fileUrl);
                    $fileName = $columnName . '_' . time() . '.' . pathinfo(parse_url($fileUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                    $s3Path = 'apmaas/' . $fileName;
                    Storage::disk('s3')->put($s3Path, $fileContent);
                    $server->$columnName = $fileName;

                    Log::info('Mandatory file uploaded', ['file' => $fileName, 'column' => $columnName]);
                }
            }

            // Optional files
            $optionalFiles = [
                'Upload Corporate Filing Documents' => 'corporate_filing_documents',
                'Upload W-9' => 'w9'
            ];

            // Handle optional file uploads
            foreach ($optionalFiles as $inputName => $columnName) {
                if ($request->has($inputName) && !empty($request->input($inputName))) {
                    $fileUrl = $request->input($inputName)[0];
                    $fileContent = file_get_contents($fileUrl);
                    $fileName = $columnName . '_' . time() . '.' . pathinfo(parse_url($fileUrl, PHP_URL_PATH), PATHINFO_EXTENSION);
                    $s3Path = 'apmaas/' . $fileName;
                    Storage::disk('s3')->put($s3Path, $fileContent);
                    $server->$columnName = $fileName;

                    Log::info('Optional file uploaded', ['file' => $fileName, 'column' => $columnName]);
                }
            }

            // Handle signature upload
            if (!empty($request->input('Draw Your Signature')['url'])) {
                $signatureUrl = $request->input('Draw Your Signature')['url'];
                $signatureData = file_get_contents($signatureUrl);
                $imageName = 'signature_' . time() . '_' . rand(1000, 9999) . '.png';
                $s3Path = 'apmaas/' . $imageName;
                Storage::disk('s3')->put($s3Path, $signatureData);
                $server->signature = $imageName;

                Log::info('Signature uploaded', ['signature' => $imageName]);
            }

            $server->save();

            Log::info('Server registration completed successfully', ['server_id' => $server->id]);

            return response()->json(['status' => true, 'message' => 'Server registered successfully']);
        } catch (Exception $e) {
            Bugsnag::notifyException($e);

            Log::error('Server registration failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return response()->json(['status' => false, 'message' => 'Server registration failed', 'error' => $e->getMessage()], 500);
        }
    }


    public function login(Request $req)
    {
        if (session()->has('server_id')) return redirect()->route('server_dashboard');
        return view('server.login');
    }

    public function server_login_submit( Request $req )
    {
        if (session()->has('server_id')) return redirect()->route('server_dashboard');
        $email = $req->input('email');
        $password = $req->input('password');

        try {
            $rules = [
                'email' => 'required|email',
                'password' => 'required',
            ];

            $validatedData = $req->validate($rules);

            // Check if email exists
            $processServer = ProcessServer::where('email', $email)->first();

            if (!$processServer) {
                return back()->withErrors(['email' => 'Email/Password you entered is incorrect']);
            }

            // Verify password
            if (!Hash::check($password, $processServer->password)) {
                return back()->withErrors(['password' => 'Email/Password you entered is incorrect']);
            }

            if ($processServer->status == 0) {
                return back()->with('error', "Your account is not activated yet");
            }


            $req->session()->put('server_id', $processServer->id);

            return redirect()->route('server_dashboard');

        } catch (ValidationException $e) {
            return back()->withErrors($e->validator->errors());
        }


    }

    public function register( Request $req )
    {
        if (session()->has('server_id')) return redirect()->route('server_dashboard');

        $mobileCarriers = MobileCarrier::get();

        return view('server.register', compact('mobileCarriers'));
    }

    public function server_register_submit(Request $req)
    {
        if (session()->has('server_id')) {
            return redirect()->route('server_dashboard');
        }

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
            'email' => 'required|email|unique:process_servers,email',
            'phone' => 'required|regex:/^\+?1?[-. ]?\(?([0-9]{3})\)?[-. ]?([0-9]{3})[-. ]?([0-9]{4})$/',
            'office_phone' => 'required|regex:/^\+?1?[-. ]?\(?([0-9]{3})\)?[-. ]?([0-9]{3})[-. ]?([0-9]{4})$/',
            'mobile_carrier' => 'required',
            'signature' => 'required_if:upload-signature,""',
            'upload-signature' => 'required_if:signature,"",mimes:png',
            'role' => 'required',
            'image' => 'nullable|required_if:other_field,"",mimes:png',
            'notes' => 'nullable|string',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]+$/'
            ],
        ];

        // Validate the request
        $validatedData = $req->validate($rules);

        // Hash the password
        $hashedPassword = Hash::make($validatedData['password']);
        unset($validatedData['password']);

        if( empty($validatedData['signature']) )
        {
            $image = $req->file('upload-signature');
            // // Generate a unique filename for the image
            $signature = 'signature_' . time() . '_' . rand(1000, 9999) .'.' . $image->getClientOriginalExtension();

            // // Move the uploaded file to the public directory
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
            $filesname = 'apmaas/' . $signature;

            $mime_type = mime_content_type($image->path());
            try {
                $result = $s3->putObject([
                    'Bucket'      => $bucket,
                    'Key'         => $filesname,
                    'Body'        => fopen($image->path(), 'r'),
                    'ContentType' => $mime_type, // Set the Content-Type header
                ]);
            } catch (Exception $e) {
                return redirect()->back()->with('errors', 'Error while uploading please try again');
            }
        } else {    
            $signature = $validatedData['signature'];
        }

        // Create the process server
        $processServer = new ProcessServer($validatedData);
        $processServer->password = $hashedPassword;
        $processServer->signature = $signature;
        $processServer->save();

        $validatedData['id'] = $processServer->id;

        Mail::send('client.mail.serverWelcomeEmail', ['serverData' => $validatedData], function ($message) use ($validatedData) {
            $message->to($validatedData['email'])->subject("Welcome to Countrywide Process");
        });

        // Redirect with a success message
        return redirect('/server')->with('success', 'Process server registered successfully!');
    }


    
}