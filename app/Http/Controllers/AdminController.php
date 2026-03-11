<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelpers;
use SoapFault;
use SoapClient;
use App\Models\admin;
use App\Models\Court;
use App\Models\order;
use App\Models\PriceZone;
use App\Models\AdminInfo;
use App\Models\Attorney;
use App\Models\ZipData;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\QuickbookInfo;
use Illuminate\Http\Response;
use App\Models\OrderJobsStatus;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Models\OfficeHour;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use QuickBooksOnline\API\Facades\Customer;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Exception;
use QuickBooksOnline\API\DataService\DataService;
use QuickBooksOnline\API\Core\OAuth\OAuth2\OAuth2LoginHelper;
use QuickBooksOnline\API\Core\Http\Serialization\XmlObjectSerializer;

class AdminController extends Controller
{
    
    public function open_credit_requests()
    {
        $users = admin::where('open_credit', 1)->get();

        return view('client.open_credit_requests', compact('users'));
    }
    
     public function checkEmail(Request $request)
    {
        $email = $request->email;
        $admins = admin::where('email', $email)->first();
        
        if ($admins) {
            return response()->json(['exists' => true]);
        }else{
            
        return response()->json(["exists" => false]);
        }
    }
    
    public function checkBillingEmail(Request $request)
    {
        $email = $request->email;
        $admins = AdminInfo::where('billing_email', $email)->first();
        
        if ($admins) {
            return response()->json(['exists' => true]);
        }else{
            
        return response()->json(["exists" => false]);
        }
    }

    public function verify($id, Request $req)
    {
        $admin = admin::find($id);
        $admin->verified = 1;
        $admin->save();

        $req->session()->flash('success', 'Your email has been successfully verified. Please login to visit your dashboard');
        return redirect('/');
    }

    public function update_payment_method(Request $request)
    {
        $userInfo = admin::with('adminInfo')->find(session('admin_id'));

        if ($userInfo->role == admin::ROLE_OWNER_ADMIN || $userInfo->role == admin::ROLE_SUPER_ADMIN) {
            $admin = AdminInfo::where('admin_id', $userInfo->id)->first();
        } else {
            $admin = AdminInfo::where('admin_id', $userInfo->owner_id)->first();
        }
        
        $admin->update([
            'payment_token' => $request->payment_token,
            'stax_customer_id' => $request->stax_customer_id
            ]);
         $mail= Mail::send('client.mail.updatePaymentEmail', ['billing' => $request->all()], function ($message) use ($request, $userInfo) {
              $message->to($userInfo->email)->subject("Payment Update");
           });
        return redirect('/settings');
    }

    public function client_update_payment_method(Request $request)
    {
        $userInfo = admin::with('adminInfo')->find($request->admin_id);

        $admin = AdminInfo::where('admin_id', $userInfo->id)->first();

        if ($request->payment_type == 'ACH') {
            $payment_type = 2;
        } else {
            $payment_type = 1;
        }
        
        $admin->update([
            'payment_type' => $payment_type,
            'payment_token' => $request->payment_token,
            'stax_customer_id' => $request->stax_customer_id,
            'billing_state' => $request->billing_state,
            'billing_city' => $request->billing_city,
            'billing_zip' => $request->billing_zip,
            ]);
        $mail= Mail::send('client.mail.updatePaymentEmail', ['billing' => $request->all()], function ($message) use ($request, $userInfo) {
              $message->to($userInfo->email)->subject("Payment Update");
           });
        return redirect('/view-client/'. $request->admin_id .'?tab=payment');
    }

    public function update_payment_method_for_client(Request $request)
    {
        $userInfo = admin::with('adminInfo')->find($request->admin_id);

        $admin = AdminInfo::where('admin_id', $userInfo->id)->first();

        if ($request->payment_type == 'ACH') {
            $payment_type = 2;
        } else {
            $payment_type = 1;
        }
        
        $admin->update([
            'payment_type' => $payment_type,
            'payment_token' => $request->payment_token,
            'stax_customer_id' => $request->stax_customer_id,
            'billing_state' => $request->billing_state,
            'billing_city' => $request->billing_city,
            'billing_zip' => $request->billing_zip,
            ]);
        $mail= Mail::send('client.mail.updatePaymentEmail', ['billing' => $request->all()], function ($message) use ($request, $userInfo) {
              $message->to($userInfo->email)->subject("Payment Update");
           });
        return redirect('/profile/?tab=payment');
    }

    public function update_payment_method_for_account_user(Request $request)
    {
        $userInfo = admin::with('adminInfo')->find($request->admin_id);

        $admin = AdminInfo::where('admin_id', $userInfo->id)->first();

        if ($request->payment_type == 'ACH') {
            $payment_type = 2;
        } else {
            $payment_type = 1;
        }
        
        $admin->update([
            'payment_type' => $payment_type,
            'payment_token' => $request->payment_token,
            'stax_customer_id' => $request->stax_customer_id,
            'billing_state' => $request->billing_state,
            'billing_city' => $request->billing_city,
            'billing_zip' => $request->billing_zip,
            ]);
        $mail= Mail::send('client.mail.updatePaymentEmail', ['billing' => $request->all()], function ($message) use ($request, $userInfo) {
              $message->to($userInfo->email)->subject("Payment Update");
           });
        return redirect('/profile/?tab=payment');
    }

    public function register(Request $request)
    {

        $admin = admin::create([
            'owner_id' => !empty($request->owner_id) ? $request->owner_id : NULL,
            'name' => $request->fname . ' ' . $request->lname,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => !empty($request->role) ? $request->role : admin::ROLE_OWNER_ADMIN,
            'open_credit' => !empty($request->open_credit) ? 1 : 0,
            'password' => Hash::make($request->password)
        ]);
        
        $arr = [
            'admin_id' => $admin->id,
            'type_of_account' => $request->deperment,
            'referral' => $request->referral,
            'referral_other' => $request->referral_other,
            'account_name' => $request->acc_name,
            'address' => $request->address,
            'billing_name' => $request->primary_billing_name,
            'billing_email' => $request->primary_billing_email,
            'billing_state' => $request->business_state,
            'billing_city' => $request->business_city,
            'zip' => $request->business_zipcode,
            'billing_phone' => $request->primary_billing_phone,
            'billing_code_on_invoice' => $request->invoice_code == 'Yes' ? true : false,
            'payment_token' => $request->payment_token,
            'stax_customer_id' => $request->stax_customer_id
        ];
        
        $paymentType =null;
        
        if( $request->open_credit )
        {
            $arr['payment_type'] = 3;
        } elseif( $request->payment_type == 'ACH' )
        {
            $arr['payment_type'] = 2;
        } else {
            $arr['payment_type'] = 1;
        }

        $adminInfo = AdminInfo::create($arr);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, env('FATT_LABS_API_BASE_URL') . "/customer/" . $request->stax_customer_id);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT");

        curl_setopt($ch, CURLOPT_POSTFIELDS, "{
            \"reference\": \"$admin->id\"
        }");

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJtZXJjaGFudCI6IjNhYjBmYTJlLTA0Y2MtNDlmZC1hZDlmLTY5MDMzMzRmN2ExZCIsImdvZFVzZXIiOmZhbHNlLCJhc3N1bWluZyI6ZmFsc2UsImJyYW5kIjoiZmF0dG1lcmNoYW50LXNhbmRib3giLCJzdWIiOiI2ZjNjMWJiNy04NzI3LTQyZjItOGUzMC1hYTJjMTU4NWI2NDkiLCJpc3MiOiJodHRwOi8vYXBpcHJvZC5mYXR0bGFicy5jb20vc2FuZGJveCIsImlhdCI6MTcxMDkxMDgwNiwiZXhwIjo0ODY0NTEwODA2LCJuYmYiOjE3MTA5MTA4MDYsImp0aSI6InNkTWt1SFVvaFF1Vm04UmIifQ.x8DM8HLfbvxWKXITcHPsMZ6pFzlQdxbIGdCu3hEcySM",
            "Accept: application/json"
        ));

        $response = curl_exec($ch);
        curl_close($ch);

        if ($request->attorney) {
            Attorney::create([
                'name' => $request->fname . ' ' . $request->lname,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'street_address' => $request->address,
                'state' => $request->business_state,
                'city' => $request->business_city,
                'bar_id' => $request->bar_id
            ]);
        }

        $mail= Mail::send('client.mail.verifyEmail', ['id' => $admin->id ,'type' => $request->deperment, 'name' => $request->fname . ' ' . $request->lname, 'email' => $request->email, 'zipCode' => $request->business_zipcode], function ($message) use ($request) {
            $message->to($request->email)->subject("Welcome to Countrywide Process");
        });

        $accessTokenObj = QuickbookInfo::first();
        
        $realmId = $accessTokenObj->realm_id;
        $refreshToken = $accessTokenObj->refresh_token;
        $accessToken = $accessTokenObj->access_token;
        $expired = false;
        
        if ($this->isAccessTokenExpired($accessTokenObj)) {
            $expired = true;
            $loginHelper = new OAuth2LoginHelper(env('QUICKBOOKS_CLIENT_ID'), env('QUICKBOOKS_CLIENT_SECRET'));
            $accessTokenObj = $loginHelper->refreshAccessTokenWithRefreshToken($refreshToken);
            
            $accessToken = $accessTokenObj->getAccessToken();
            $refreshToken = $accessTokenObj->getRefreshToken();
            
            $this->updateTokens($accessTokenObj);
        }
        
        $dataService = DataService::Configure(array(
             'auth_mode' => 'oauth2',
             'ClientID' => env('QUICKBOOKS_CLIENT_ID'),
             'ClientSecret' => env('QUICKBOOKS_CLIENT_SECRET'),
             'accessTokenKey' => $accessToken,
             'refreshTokenKey' => $refreshToken,
             'QBORealmID' => $realmId,
             'baseUrl' => env('QUICKBOOKS_ENV')
        ));
        
        $data = [
            "FullyQualifiedName" => $request->fname . ' ' . $request->lname,
            "PrimaryEmailAddr" => [
                "Address" => $request->email,
            ],
            "DisplayName" => $request->fname . ' ' . $request->lname,
            "PrimaryPhone" => [
                "FreeFormNumber" =>  $request->phone,
            ],
            "CompanyName" => $request->acc_name,
            "BillAddr" => [
                "CountrySubDivisionCode" => "USA",
                "City" => $request->business_city,
                "Line1" => $request->address,
                "Country" => "USA",
            ],
            "GivenName" => $request->fname,
        ];
        
        $newCustomer = $this->addQuickBooksCustomer($dataService, $data);
        
        $admin = admin::find($admin->id);
        $admin->quickbooks_customer_id = $newCustomer->Id;
        $admin->save();

        return $newCustomer->Id;
    }
    
    private function updateTokens($accessToken)
    {
        $quickbook = QuickbookInfo::first();
        $quickbook->access_token = $accessToken->getAccessToken();
        $quickbook->refresh_token = $accessToken->getRefreshToken();
        
        $expiresAt = $accessToken->getAccessTokenExpiresAt();
        if ($expiresAt instanceof \DateTime) {
            $quickbook->expires_at = $expiresAt->getTimestamp();
        } else {
            // Handle the case where $expiresAt is not a DateTime object
            // You might want to log an error or handle it in another way
            $quickbook->expires_at = $expiresAt; // Or set it to a default value
        }
        $quickbook->save();
    }
    
    public function addQuickBooksCustomer(DataService $dataService, $customerData)
    {
        // Create a Customer object
        $customer = Customer::create($customerData);
    
        // Add the customer to QuickBooks
        $resultingCustomer = $dataService->Add($customer);
    
        // Process the result and return the data
        return $resultingCustomer;
    }
    
    private function isAccessTokenExpired($accessToken)
    {
        return strtotime($accessToken->expires_at) <= time();
    }

    public function login(Request $req)
    {
        $pass = $req->post('password');
        $notVerified = false;
        $validUser = false;
        $openCreditUser = false;
        $creditVerified = false;

        // Fetch user by email with related adminInfo
        $user = Admin::where('email', $req->post('email'))->with('adminInfo')->first();

        if ($user && Hash::check($pass, $user->password)) {
            if ($user->verified) {
                $validUser = true;

                if ($user->open_credit) {
                    $openCreditUser = true;
                    $creditVerified = ($user->open_credit_verify != 0 && $user->open_credit_verify != 2);
                }
            } else {
                $notVerified = true;
            }
        }

        // Handle verification status
        if ($validUser) {
            if ($openCreditUser && !$creditVerified) {
                $errorMsg = ($user->open_credit_verify == 0) ? "Your open credit request has not been approved yet" : "Your open credit request has been rejected";
                $req->session()->flash('error', $errorMsg);
                return redirect('/');
            }

            // Store user session data
            $req->session()->put('admin_login', true);
            $req->session()->put('admin_id', $user->id);
            $req->session()->put('admin_name', $user->name);
            $req->session()->put('admin_role', $user->role);
            $req->session()->put('attorney', $user->attorney);

            return redirect('dashboard');
        }

        if ($notVerified) {
            $req->session()->flash('error', "Your account is not verified yet");
        } else {
            $req->session()->flash('error', "Please enter valid credentials");
        }

        return redirect('/');
    }


    public function update_password_info(Request $req)
    {
        if ($req->input('password') != $req->input('confirm_password')) {
            return redirect('settings')->with('error', 'Password and confirm password has to be the same');
        }

        $admin = admin::find(session('admin_id'));

        $admin->update([
            'password' => Hash::make($req->input('password'))
        ]);

        return redirect('settings')->with('success', 'Password updated successfully');
    }
    public function update_info(Request $req)
    {
        
        $admin = admin::find(session('admin_id'));

        $admin->update([
            'name' => $req->input('name'),
            'phone' => $req->input('phone')
        ]);

        if (!empty(AdminInfo::where('admin_id', session('admin_id'))->first())) {

            $adminInfo = AdminInfo::where('admin_id', session('admin_id'))
                ->update([
                    'address' => $req->input('address'),
                    'billing_state' => $req->input('state'),
                    'billing_city' => $req->input('city'),
                ]);

        } else {

            $adminInfo = AdminInfo::create([
                'admin_id' => session('admin_id'),
                'type_of_account' => 'Admin',
                'address' => $req->input('address'),
                'billing_state' => $req->input('state'),
                'billing_city' => $req->input('city'),
            ]);

        }
        // Assuming $req is the incoming request and 'sign' is the input key
        $inputType = 'settings'; // Define the input type for reference
        $key = 'sign'; // Define the key for this setting

        // Determine the value based on the request
        $value = ($req->sign == 'on') ? 1 : 0;

        // Update or create the setting in the database
        Setting::updateOrCreate(
            ['key' => $key, 'input_type' => $inputType], // Match based on key and input type
            ['value' => $value] // Update the value
        );

        return redirect('settings')->with('success', 'User updated successfully');
    }

    public function offices()
    {
        return view('client.offices');
    }

    public function add_offices()
    {
        return view('client.add_offices');
    }

    public function officeStore(Request $request)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|min:12|max:12',
            'street_address_1' => 'required|string',
            'street_address_2' => 'nullable|string',
            'contact_name' => 'required|string',
            'fax' => 'required',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zipcode' => 'required|string',
        ]);
    
        $office = Office::create([
            'name' => $validatedData['full_name'],
            'email' => $validatedData['email'],
            'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
            'street_address_1' => $validatedData['street_address_1'],
            'street_address_2' => $validatedData['street_address_2'],
            'contact_name' => $validatedData['contact_name'],
            'fax' => $validatedData['fax'],
            'state' => $validatedData['state'],
            'city' => $validatedData['city'],
            'zip' => $validatedData['zipcode']
        ]);

        return redirect('/add-office')->with(['success' => 'Office created successfully']);
    }

    public function view_offices(Request $request, $id)
    {
        $activeTab = !empty($request->get('tab')) ? $request->get('tab') : 'details';
        $officeData = Office::where('id', $id)->with('office_hours')->first();
        return view('client.office_details', compact('officeData', 'activeTab'));
    }

    public function update_offices(Request $request, $id)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|min:12|max:12',
            'street_address_1' => 'required|string',
            'street_address_2' => 'nullable|string',
            'contact_name' => 'required|string',
            'fax' => 'required',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zipcode' => 'required|string',
        ]);

        $office = Office::find($id);
        $office->name = $validatedData['full_name'];
        $office->email = $validatedData['email'];
        $office->phone = $validatedData['phone'];
        $office->street_address_1 = $validatedData['street_address_1'];
        $office->street_address_2 = $validatedData['street_address_2'];
        $office->contact_name = $validatedData['contact_name'];
        $office->fax = $validatedData['fax'];
        $office->state = $validatedData['state'];
        $office->city = $validatedData['city'];
        $office->zip = $validatedData['zipcode'];
        $office->save();

        return redirect()->back()->with(['success' => 'Office data updated successfully']);;
    }
    
    public function filterOffices(Request $request){
        $query = Office::query();

        if (!empty($request->office_name)) {
            $officeName = $request->input('office_name');
            $query->where('name', 'LIKE', '%' . $officeName . '%');
        }
        
        if (!empty($request->office_address)) {
            $officeAddress = $request->input('office_address');
            $query->where('street_address_1', 'LIKE', '%' . $officeAddress . '%')
                    ->orWhere('street_address_2', 'LIKE', '%' . $officeAddress . '%')
                    ->orWhere('city', 'LIKE', '%' . $officeAddress . '%')
                    ->orWhere('state', 'LIKE', '%' . $officeAddress . '%')
                    ->orWhere('zip', 'LIKE', '%' . $officeAddress . '%');
        }
        
        if (!empty($request->office_phone)) {
            $officePhone = $request->input('office_phone');
            $query->where('phone', 'LIKE', '%' . $officePhone . '%');
        }
        
        if ($request->status != '') {
            $status = $request->input('status');
            $query->where('status', $status);
        }
        
        $offices = $query->get();
        return response()->json($offices);
    }

    public function update_office_status(Request $request, $id)
    {
        $office = Office::where('id', $id)->first();
        if ($office->status == "1") {
            $status = '0';
        } else {
            $status = '1';
        }
        
        $office->status = $status;
        $office->save();
        
        return response()->json([
            'office' => $office,
            'message' => 'Status updated Successfully'
        ]);
    }   
    
    
    public function updateOfficeHours(Request $request, $id)
    {
        // Validate input data
        $request->validate([
            'time_open' => 'required|array',
            'time_closed' => 'required|array',
            'office_closed' => 'array',
        ]);

        $officeHours = OfficeHour::where('office_id', $id)->get(); // Get the office hours for the given office

        // Loop through each day (1 to 7) and update office hours
        foreach (range(1, 7) as $day) {
            // Determine if the office is closed for the current day (if not provided, default to 0)

            // Set default times if office is closed
            $defaultTime = '00:00'; // You can set any default valid time

            // Update or create office hours for the current day
            $officeHour = $officeHours->where('day', $day)->first();
            
            if ($officeHour) {
                // If the record exists, update it
                $officeHour->update([
                    'time_open' => $request->office_closed[$day] ? $defaultTime : $request->time_open[$day - 1], // Use default time if closed
                    'time_closed' => $request->office_closed[$day] ? $defaultTime : $request->time_closed[$day - 1],
                    'office_closed' => $request->office_closed[$day],
                ]);
            } else {
                // If the record does not exist, create it
                OfficeHour::create([
                    'office_id' => $id,
                    'day' => $day,
                    'time_open' => $request->office_closed[$day] ? $defaultTime : $request->time_open[$day - 1],
                    'time_closed' => $request->office_closed[$day] ? $defaultTime : $request->time_closed[$day - 1],
                    'office_closed' => $request->office_closed[$day],
                ]);
            }
        }

        // Redirect back to the office details page with a success message
        return redirect('view-office/'. $id . '?tab=dispatch_hours')->with('success', 'Office hours updated successfully!');
    }

    


}
