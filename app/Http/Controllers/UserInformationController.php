<?php

namespace App\Http\Controllers;

use App\Models\admin;
use App\Models\AdminInfo;
use App\Models\Attorney;
use App\Models\QuickbookInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use QuickBooksOnline\API\DataService\DataService;
use QuickBooksOnline\API\Core\OAuth\OAuth2\OAuth2LoginHelper;
use QuickBooksOnline\API\Facades\Customer;
use App\Helpers\CustomHelpers;

class UserInformationController extends Controller
{
    
    public function register()
    {
        $ownerId = isset($_REQUEST['owner_id']) ? $_REQUEST['owner_id'] : '';
        $role = isset($_REQUEST['role']) ? $_REQUEST['role'] : '';
        return view('client.register', compact('ownerId', 'role'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'phone' => 'required|min:12|max:12',
            'open_credit' => 'nullable',
            'role' => 'nullable|string|in:owner_admin',
            'deperment' => 'nullable|string|max:255',
            'referral' => 'nullable|string|max:255',
            'referral_other' => 'nullable|string|max:255',
            'acc_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'primary_billing_name' => 'required|string|max:255',
            'primary_billing_phone' => 'required|min:12|max:12',
            'primary_billing_email' => 'required|email|max:255',
            'business_state' => 'nullable|string|max:255',
            'business_city' => 'nullable|string|max:255',
            'business_zipcode' => 'nullable|string|max:10',
            'invoice_code' => 'nullable|string|max:255',
            'payment_token' => 'nullable|string|max:255',
            'attorney' => 'nullable|string|max:255',
            'password' => 'required|string|min:8', // Password field
            'confirmed_password' => 'required|string|min:8|same:password',
            'bar_id' => 'nullable|string|max:255',
            'stax_customer_id' => 'nullable|string|max:255',
            'payment_type' => 'nullable|string|max:255'
        ]);
    
        $admin = admin::create([
            'owner_id' => !empty($validatedData['owner_id']) ? $validatedData['owner_id'] : NULL,
            'name' => $validatedData['fname'] . ' ' . $validatedData['lname'],
            'email' => $validatedData['email'],
            'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
            'role' => !empty($validatedData['role']) ? $validatedData['role'] : admin::ROLE_OWNER_ADMIN,
            'open_credit' => !empty($validatedData['open_credit']) ? 1 : 0,
            'password' => Hash::make($validatedData['password'])
        ]);
    
        $arr = [
            'admin_id' => $admin->id,
            'type_of_account' => $validatedData['deperment'],
            'referral' => $validatedData['referral'],
            'referral_other' => $validatedData['referral_other'],
            'account_name' => $validatedData['acc_name'],
            'address' => $validatedData['address'],
            'billing_name' => $validatedData['primary_billing_name'],
            'billing_email' => $validatedData['primary_billing_email'],
            'billing_phone' => CustomHelpers::cleanPhoneInput($validatedData['primary_billing_phone']),
            'state' => $validatedData['business_state'],
            'city' => $validatedData['business_city'],
            'zip' => $validatedData['business_zipcode'],
            'billing_code_on_invoice' => isset($validatedData['invoice_code']) && $validatedData['invoice_code'] == 'Yes' ? true : false,
            'payment_token' => $validatedData['payment_token'],
            'stax_customer_id' => $validatedData['stax_customer_id']
        ];
    
        if (isset($validatedData['open_credit'])) {
            $arr['payment_type'] = 3;
        } elseif (isset($validatedData['payment_type']) == 'ACH') {
            $arr['payment_type'] = 2;
        } else {
            $arr['payment_type'] = 1;
        }
    
        AdminInfo::create($arr);

        if (!empty($validatedData['attorney']) && $validatedData['attorney']) {
            Attorney::create([
                'admin_id' => $admin->id,
                'name' => $validatedData['fname'] . ' ' . $validatedData['lname'],
                'email' => $validatedData['email'],
                'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
                'password' => Hash::make($validatedData['password']),
                'street_address' => $validatedData['address'],
                'state' => $validatedData['business_state'],
                'city' => $validatedData['business_city'],
                'zip' => $validatedData['business_zipcode'],
                'firm_name' => $validatedData['acc_name'],
                'street_address' => $validatedData['address'],
                'b_id' => $validatedData['bar_id']
            ]);
        }
    
        Mail::send('client.mail.verifyEmail', [
            'id' => $admin->id,
            'type' => $validatedData['deperment'],
            'name' => $validatedData['fname'] . ' ' . $validatedData['lname'],
            'email' => $validatedData['email'],
            'zipCode' => $validatedData['business_zipcode']
        ], function ($message) use ($validatedData) {
            $message->to($validatedData['email'])->subject("Welcome to Countrywide Process");
        });

        $qb = new QuickbookController;
    
        $accessTokenObj = QuickbookInfo::first();
    
        $realmId = $accessTokenObj->realm_id;
        $refreshToken = $accessTokenObj->refresh_token;
        $accessToken = $accessTokenObj->access_token;
        $expired = false;
    
        if ($qb->isAccessTokenExpired($accessTokenObj)) {
            $expired = true;
            $loginHelper = new OAuth2LoginHelper(env('QUICKBOOKS_CLIENT_ID'), env('QUICKBOOKS_CLIENT_SECRET'));
            $accessTokenObj = $loginHelper->refreshAccessTokenWithRefreshToken($refreshToken);
    
            $accessToken = $accessTokenObj->getAccessToken();
            $refreshToken = $accessTokenObj->getRefreshToken();
    
            $qb->updateTokens($accessTokenObj);
        }
    
        $dataService = $qb->getDataService();

        // Customer details
        $customerName = $validatedData['fname'] . ' ' . $validatedData['lname'];
        $customerEmail = $validatedData['email'];
        
        // Search for existing customers with the same base name
        $query = "SELECT DisplayName FROM Customer WHERE DisplayName LIKE '$customerName%'";
        $existingCustomers = (array) $dataService->Query($query);
        
        $suffix = count($existingCustomers) + 1;

        if( !empty($existingCustomers) )
        {
            $customerName .= ' #' . $suffix;
        }
    
        $data = [
            "FullyQualifiedName" => $customerName,
            "PrimaryEmailAddr" => [
                "Address" => $validatedData['email'],
            ],
            "DisplayName" => $customerName,
            "PrimaryPhone" => [
                "FreeFormNumber" => $validatedData['phone'],
            ],
            "CompanyName" => $validatedData['acc_name'],
            "BillAddr" => [
                "CountrySubDivisionCode" => "USA",
                "City" => $validatedData['business_city'],
                "Line1" => $validatedData['address'],
                "Country" => "USA",
            ],
            "GivenName" => $customerName,
        ];

        $newCustomer = $qb->addQuickBooksCustomer($dataService, $data);
    
        $admin->quickbooks_customer_id = $newCustomer->Id;
        $admin->save();

        return redirect('/')->with(['success' => 'Customer created successfully']);
    }

    public function store_by_admin(Request $request)
    {
        $validatedData = $request->validate([
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'phone' => 'required|min:12|max:12',
            'open_credit' => 'nullable',
            'role' => 'nullable|string|in:owner_admin',
            'deperment' => 'nullable|string|max:255',
            'referral' => 'nullable|string|max:255',
            'referral_other' => 'nullable|string|max:255',
            'acc_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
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
            'primary_billing_name' => 'nullable|string|max:255',
            'primary_billing_email' => 'nullable|email|max:255',
            'business_state' => 'nullable|string|max:255',
            'business_city' => 'nullable|string|max:255',
            'primary_billing_phone' => 'nullable|min:12|max:12',
            'invoice_code' => 'nullable|string|max:255',
            'payment_token' => 'nullable|string|max:255',
            'attorney' => 'nullable|string|max:255',
            'password' => 'required|string|min:8', // Password field
            'confirmed_password' => 'required|string|min:8|same:password',
            'business_zipcode' => 'nullable|string|max:10',
            'bar_id' => 'nullable|string|max:255',
            'stax_customer_id' => 'nullable|string|max:255',
            'payment_type' => 'nullable|string|max:255'
        ]);
    
        $admin = admin::create([
            'owner_id' => !empty($request->owner_id) ? $request->owner_id : NULL,
            'name' => $validatedData['fname'] . ' ' . $validatedData['lname'],
            'email' => $validatedData['email'],
            'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
            'role' => !empty($validatedData['role']) ? $validatedData['role'] : admin::ROLE_OWNER_ADMIN,
            'open_credit' => !empty($validatedData['open_credit']) ? 1 : 0,
            'open_credit_verify' => !empty($validatedData['open_credit']) ? 1 : 0,
            'password' => Hash::make($validatedData['password']),
            'verified' => 1,
            'account_status' => 1
        ]);
    
        $arr = [
            'admin_id' => $admin->id,
            'type_of_account' => $validatedData['deperment'],
            'referral' => $validatedData['referral'],
            'referral_other' => $validatedData['referral_other'],
            'account_name' => $validatedData['acc_name'],
            'address' => $validatedData['address'],
            'office_id' => $validatedData['office_id'],
            'primary_contact_name' => $validatedData['primary_contact_name'],
            'primary_contact_email' => $validatedData['primary_contact_email'],
            'primary_contact_phone_number' => CustomHelpers::cleanPhoneInput($validatedData['primary_contact_phone_number']),
            'secondary_contact_name' => $validatedData['secondary_contact_name'],
            'secondary_contact_email' => $validatedData['secondary_contact_email'],
            'secondary_contact_phone_number' => CustomHelpers::cleanPhoneInput($validatedData['secondary_contact_phone_number']),
            'notes' => $validatedData['notes'],
            'payment_status' => $validatedData['payment_status'],
            'payment_frequency' => $validatedData['payment_frequency'],
            'pre_auth' => $validatedData['pre_auth'],
            'billing_name' => $validatedData['primary_billing_name'],
            'billing_email' => $validatedData['primary_billing_email'],
            'state' => $validatedData['business_state'],
            'city' => $validatedData['business_city'],
            'zip' => $validatedData['business_zipcode'],
            'billing_phone' => CustomHelpers::cleanPhoneInput($validatedData['primary_billing_phone']),
            'billing_code_on_invoice' => isset($validatedData['invoice_code']) && $validatedData['invoice_code'] == 'Yes' ? 1 : 0,
            'payment_token' => $validatedData['payment_token'],
            'stax_customer_id' => $validatedData['stax_customer_id']
        ];
    
        if ($validatedData['payment_type'] == 'ACH') {
            $arr['payment_type'] = 2;
        } else {
            $arr['payment_type'] = 1;
        }
    
        AdminInfo::create($arr);

        if (!empty($validatedData['attorney']) && $validatedData['attorney']) {
            Attorney::create([
                'admin_id' => $admin->id,
                'name' => $validatedData['fname'] . ' ' . $validatedData['lname'],
                'email' => $validatedData['email'],
                'phone' => CustomHelpers::cleanPhoneInput($validatedData['phone']),
                'password' => Hash::make($validatedData['password']),
                'firm_name' => $validatedData['acc_name'],
                'street_address' => $validatedData['address'],
                'state' => $validatedData['business_state'],
                'city' => $validatedData['business_city'],
                'b_id' => $validatedData['bar_id']
            ]);
        }
    
        Mail::send('client.mail.verifyEmail', [
            'id' => $admin->id,
            'type' => $validatedData['deperment'],
            'name' => $validatedData['fname'] . ' ' . $validatedData['lname'],
            'email' => $validatedData['email'],
            'zipCode' => $validatedData['business_zipcode']
        ], function ($message) use ($validatedData) {
            $message->to($validatedData['email'])->subject("Welcome to Countrywide Process");
        });

        $qb = new QuickbookController;
    
        $accessTokenObj = QuickbookInfo::first();
    
        $realmId = $accessTokenObj->realm_id;
        $refreshToken = $accessTokenObj->refresh_token;
        $accessToken = $accessTokenObj->access_token;
        $expired = false;
    
        if ($qb->isAccessTokenExpired($accessTokenObj)) {
            $expired = true;
            $loginHelper = new OAuth2LoginHelper(env('QUICKBOOKS_CLIENT_ID'), env('QUICKBOOKS_CLIENT_SECRET'));
            $accessTokenObj = $loginHelper->refreshAccessTokenWithRefreshToken($refreshToken);
    
            $accessToken = $accessTokenObj->getAccessToken();
            $refreshToken = $accessTokenObj->getRefreshToken();
    
            $qb->updateTokens($accessTokenObj);
        }
    
        $dataService = $qb->getDataService();

        // Customer details
        $customerName = $validatedData['fname'] . ' ' . $validatedData['lname'];
        $customerEmail = $validatedData['email'];
        
        // Search for existing customers with the same base name
        $query = "SELECT DisplayName FROM Customer WHERE DisplayName LIKE '$customerName%'";
        $existingCustomers = (array) $dataService->Query($query);
        
        $suffix = count($existingCustomers) + 1;

        if( !empty($existingCustomers) )
        {
            $customerName .= ' #' . $suffix;
        }
    
        $data = [
            "FullyQualifiedName" => $customerName,
            "PrimaryEmailAddr" => [
                "Address" => $validatedData['email'],
            ],
            "DisplayName" => $customerName,
            "PrimaryPhone" => [
                "FreeFormNumber" => $validatedData['phone'],
            ],
            "CompanyName" => $validatedData['acc_name'],
            "BillAddr" => [
                "CountrySubDivisionCode" => "USA",
                "City" => $validatedData['business_city'],
                "Line1" => $validatedData['address'],
                "Country" => "USA",
            ],
            "GivenName" => $customerName,
        ];

        $newCustomer = $qb->addQuickBooksCustomer($dataService, $data);
    
        $admin->quickbooks_customer_id = $newCustomer->Id;
        $admin->save();

        return redirect()->back()->with(['success' => 'New client added successfully']);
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
    
    
    public function checkEmail(Request $request)
    {
        $email = $request->email;
        $admins = admin::where('email', $email)->first();
        
        if (!empty($admins)) {
            return response()->json(['exists' => true]);
        }else{
            return response()->json(["exists" => false]);
        }

    }
    
    public function checkBillingEmail(Request $request)
    {
        $email = $request->email;
        $admins = AdminInfo::where('billing_email', $email)->first();
        
        if (!empty($admins)) {
            return response()->json(['exists' => true]);
        }else{
            return response()->json(["exists" => false]);
        }

    }
    
}
