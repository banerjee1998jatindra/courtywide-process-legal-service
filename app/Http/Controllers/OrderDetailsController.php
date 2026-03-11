<?php

namespace App\Http\Controllers;

use App\Helpers\UsaStateNameHelper;
use App\Models\admin;
use App\Models\Capacity;
use App\Models\Court;
use App\Models\CourtCase;
use App\Models\ERecord;
use App\Models\ERecordingCounties;
use App\Models\MannerOfService;
use App\Models\Office;
use App\Models\PriceZone;
use Illuminate\Http\Request;
use App\Models\order_details;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\order;
use App\Models\OrderJobsStatus;
use App\Models\OrderStatus;
use App\Models\ProcessServer;
use App\Models\ProcessServerStatus;
use App\Models\SubpoenaStatus;
use App\Models\ProcessServingForm;
use App\Models\ProofType;
use App\Models\ServiceType;
use App\Models\Setting;
use SoapClient;
use SoapFault;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\serve;
use App\Exports\VendorFeesExport;
use App\Models\OrderFee;
use App\Models\State;
use App\Models\Zip;
use Maatwebsite\Excel\Facades\Excel;

class OrderDetailsController extends Controller
{
    public function index($jobId, $id)
    {
        $order = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'all_status.status',
                    'all_status.subpoena_status',
                    'all_status.child_status',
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
                    'posInformations' => function ($posQuery) {
                        $posQuery->orderBy('order', 'ASC');
                    },
                    'posInformations.documents',
                    'posInformations.proofTypes',
                    'posInformations.users',
                    'posInformations.capacities',
                    'posInformations.services',
                    'posInformations.posForms',
                ]);
            },
            'settings',
            'orderJobSettings',
            'server',
            'servee',
            'servee.documents',
            'servee.pos_documents',
            'proofType',
            'all_status',
            'all_status.status',
            'all_status.subpoena_status',
            'orderAttorneyAddress',
            'order_fees',
            'order_fees.service_info',
            'posInformations' => function ($posQuery) {
                $posQuery->orderBy('order', 'ASC');
            },
            'posInformations.documents',
            'posInformations.proofTypes',
            'posInformations.users',
            'posInformations.capacities',
            'posInformations.services',
            'posInformations.posForms',
        ])->where('job_id', $jobId)->first();

        $id = $order->id;

        $userInfo = $order->order->user;
        $customerId = '';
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

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Bearer " . env('STAX_BACKEND_KEY'),
            "Accept: application/json"
        ));

        $response = curl_exec($ch);
        curl_close($ch);

        $paymentInfo = json_decode($response, true);

        $jurisdictionName = '';

        if ($order && $order->order && $order->order->case) {
            $jurData = Court::find($order->order->case->jurisdiction);
            $jurisdictionName = !empty($jurData->court_name) ? $jurData->court_name : 'N/A';
        }

        $ju =  Court::get();
        $servers = ProcessServer::all();

        $orderCompleted  = OrderStatus::whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_COMPLETED);
        })->where('job_number', $order['job_id'])->get();

        $orderDispatch  = OrderStatus::whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_DISPATCHED);
        })->where('job_number', $order['job_id'])->get();

        $proofTypes = ProofType::all();

        if($order->order->order_type == order::TYPE_PROCESS_SERVING){

            $query = ProcessServerStatus::orderBy('type')->where('parent_id', null);
            $completedAndExecute = $query->get();

            // Check if there are any order statuses
            if (count($orderCompleted) > 0) {
                // Exclude the 'executed' status
                $query->where('type', '!=', ProcessServerStatus::STATUS_EXECUTED);
            }

            if ($order->order_type == order::TYPE_PROCESS_SERVING || count($orderCompleted) > 0) {
                // Exclude the 'completed' status
                $query->where('type', '!=', ProcessServerStatus::STATUS_COMPLETED);
            }

        }else if($order->order->order_type == order::TYPE_SUBPOENA_FORM){

            $query = SubpoenaStatus::orderBy('type')->where('parent_id', null);
            $completedAndExecute = $query->get();

            if (count($orderCompleted) > 0) {
                $query->where('type', '!=', SubpoenaStatus::STATUS_EXECUTED);
            }

            if ($order->order->order_type == order::TYPE_SUBPOENA_FORM || count($orderCompleted) > 0) {
                $query->where('type', '!=', SubpoenaStatus::STATUS_COMPLETED);
            }
        }
        // Fetch the results
        $serverStatuses = $query->get();

        $serverInfo = ProcessServer::with('mobile_carriers')->find($order->server_id);

        $fieldAgents = '';
        if (!empty($order->vendor_id) && $order->vendor_role == OrderStatus::STATUS_BY_TYPE_VENDOR) {
            $fieldAgents = ProcessServer::with('mobile_carriers')
                                        ->where('vendor_id', $order->vendor_id)
                                        ->where('field_agent', 1)
                                        ->orderBy('id', 'desc')
                                        ->where('status', 1)
                                        ->get();
        }

        $activeTab = 'dispatch'; // Default to 'dispatch'
    
        if($order->order->order_type == order::TYPE_PROCESS_SERVING){
            if ($order->status == OrderJobsStatus::STATUS_EXECUTED) {
                $activeTab = 'fees'; // Set 'fees' tab active if status is 'executed'
            } elseif ($order->status == OrderJobsStatus::STATUS_COMPLETED) {
                $activeTab = 'deliverables'; // Set 'deliverables' tab active if status is 'completed'
            }

        }else if($order->order->order_type == order::TYPE_SUBPOENA_FORM){
            if(in_array($order->status, [OrderJobsStatus::STATUS_PENDING, OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED, OrderJobsStatus::STATUS_INCOMING]) && !empty($order->court_dispatch_vendor_id)){
                $activeTab = 'service dispatch';
            }
            if (in_array($order->status, [OrderJobsStatus::STATUS_PENDING, OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED, OrderJobsStatus::STATUS_INCOMING]) && !empty($order->vendor_id)) {
                $activeTab = 'status';
            }
            if ($order->status == OrderJobsStatus::STATUS_EXECUTED && !empty($order->vendor_id)) {
                $activeTab = 'fees';
            }if ($order->status == OrderJobsStatus::STATUS_COMPLETED && !empty($order->vendor_id)) {
                $activeTab = 'deliverables';
            }
        }
        
        $mannerOfServices = MannerOfService::where('type', $order->order->order_type)->get();
        
        $executedStatuses = $order->all_status->filter(function ($status) {
            return $status->status->type == 'executed';
        });

        $firstExecutedStatus = $executedStatuses->first();
        $executedStatusData = $firstExecutedStatus ? $firstExecutedStatus->status : null;

        $serviceFees = ServiceType::where('status', true);

        if($order->order->order_type == order::TYPE_PROCESS_SERVING){
            $serviceFees = $serviceFees->where('order_type', order::TYPE_PROCESS_SERVING);
        }
        $serviceFees = $serviceFees->get();

        $staffUsers = admin::where('role', admin::ROLE_ATTORNEY_STAFF_MEMBER)->orWhere('role', admin::ROLE_STAFF_ADMIN)->orWhere('role', admin::ROLE_STAFF_MEMBER)->orWhere('role', admin::ROLE_ATTORNEY_ADMIN)->get();
        
        if($order->order->order_type == order::TYPE_PROCESS_SERVING)
        {
            $processServerStatus = ProcessServerStatus::all();

        }else if($order->order->order_type == order::TYPE_SUBPOENA_FORM)
        {
            $processServerStatus = SubpoenaStatus::all();
        }

        $offices = Office::all();

        $processServingForms = ProcessServingForm::where('proof_type_id', $order->proof_type_id)->where('main', '1')->where('status', '1')->get();

        $capacities = Capacity::where('status', '1')->get();

        $settings = Setting::where('key', 'sign')->first();

        $vendors = ProcessServer::where('status', 1)
                ->with('state')
                ->with('serveCoverageArea')
                ->orderBy('id', 'desc')
                ->where(function ($q) {
                        $q->where(function ($nestedQuery) {
                            $nestedQuery->where('vendor_id', null)
                                        ->where('field_agent', 0);
                        })
                        ->orWhere('affiliate', 1);
                    })
                ->get();


        $redirectPage = match ($order->order->order_type) {
            Order::TYPE_PROCESS_SERVING => 'order_details_view',
            Order::TYPE_SUBPOENA_FORM => 'order_details_subpoena_view',
            default => 'order_details_view',
        };

        $initialServiceFees = $order->amount;

        $totalServiceFees = OrderFee::where('job_id', $order['job_id'])
        ->selectRaw('SUM(amount * quantity) as total')
        ->value('total');

        $grandTotal = $initialServiceFees + $totalServiceFees;

        switch (session('admin_role')) {
            case admin::ROLE_SUPER_ADMIN:
            case admin::ROLE_ATTORNEY_ADMIN:
            case admin::ROLE_STAFF_ADMIN:
            case admin::ROLE_ATTORNEY_STAFF_MEMBER:
            case admin::ROLE_STAFF_MEMBER:
                return view('client.admin.'.$redirectPage, compact('mannerOfServices', 'serviceFees', 'activeTab', 'order', 'ju', 'jurisdictionName', 'paymentInfo', 'servers', 'serverStatuses', 'serverInfo', 'staffUsers', 'proofTypes', 'processServingForms', 'capacities',  'settings', 'executedStatusData', 'offices', 'processServerStatus', 'completedAndExecute', 'vendors', 'fieldAgents','fieldAgentsCourtTab','grandTotal'));
                break;
            default:
                return view('client.order_details_view_client', compact('mannerOfServices', 'serviceFees', 'activeTab', 'order', 'ju', 'jurisdictionName', 'paymentInfo', 'servers', 'serverInfo', 'proofTypes', 'jobId', 'id', 'staffUsers', 'processServingForms', 'capacities',  'settings', 'grandTotal'));
                break;
        }
    }

    public function subpoena_index($jobId, $id){
        $order = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'all_status',
                    'all_status.status',
                    'all_status.subpoena_status',
                    'all_status.child_status',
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
                    'posInformations' => function ($posQuery) {
                        $posQuery->orderBy('order', 'ASC');
                    },
                    'posInformations.documents',
                    'posInformations.proofTypes',
                    'posInformations.users',
                    'posInformations.capacities',
                    'posInformations.services',
                    'posInformations.posForms',
                ]);
            },
            'settings',
            'orderJobSettings',
            'server',
            'servee',
            'servee.documents',
            'servee.pos_documents',
            'proofType',
            'all_status',
            'all_status.status',
            'all_status.subpoena_status',
            'orderAttorneyAddress',
            'order_fees',
            'order_fees.service_info',
            'posInformations' => function ($posQuery) {
                $posQuery->orderBy('order', 'ASC');
            },
            'posInformations.documents',
            'posInformations.proofTypes',
            'posInformations.users',
            'posInformations.capacities',
            'posInformations.services',
            'posInformations.posForms',
            'state_details',
            'office'
        ])->where('job_id', $jobId)->first();

        $id = $order->id;
        $zipCode = $order->zip_code;
        $zip_id = Zip::where('zip_code', $zipCode)->first()->id;

        $userInfo = $order->order->user;
        $customerId = '';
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

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Bearer " . env('STAX_BACKEND_KEY'),
            "Accept: application/json"
        ));

        $response = curl_exec($ch);
        curl_close($ch);

        $paymentInfo = json_decode($response, true);

        $jurisdictionName = '';

        if ($order && $order->order && $order->order->case) {
            $jurData = Court::find($order->order->case->jurisdiction);
            $jurisdictionName = !empty($jurData->court_name) ? $jurData->court_name : 'N/A';
        }

        $ju =  Court::get();
        $servers = ProcessServer::all();

        $orderCompleted  = OrderStatus::whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_COMPLETED);
        })->where('job_number', $order['job_id'])->get();

        $proofTypes = ProofType::all();

        $query = SubpoenaStatus::orderBy('type')->where('parent_id', null);
        $completedAndExecute = $query->get();

        if (count($orderCompleted) > 0) {
            $query->where('type', '!=', SubpoenaStatus::STATUS_EXECUTED);
        }

        if ($order->order->order_type == order::TYPE_SUBPOENA_FORM || count($orderCompleted) > 0) {
            $query->where('type', '!=', SubpoenaStatus::STATUS_COMPLETED);
        }
        // Fetch the results
        $serverStatuses = $query->get();

        $serverInfo = ProcessServer::with('mobile_carriers')->find($order->server_id);

        $fieldAgents = collect();
        $fieldAgentsCourtTab = collect();
        
        if (!empty($order->vendor_id) && $order->vendor_role == OrderStatus::STATUS_BY_TYPE_VENDOR) {
            $fieldAgents = ProcessServer::with('mobile_carriers')
                                        ->where('vendor_id', $order->vendor_id)
                                        ->where('field_agent', 1)
                                        ->orderBy('id', 'desc')
                                        ->where('status', 1)
                                        ->get();
        }

        if (!empty($order->court_dispatch_vendor_id) && $order->court_dispatch_vendor_role == OrderStatus::STATUS_BY_TYPE_VENDOR) {
            $fieldAgentsCourtTab = ProcessServer::with('mobile_carriers')
                                        ->where('vendor_id', $order->court_dispatch_vendor_id)
                                        ->where('field_agent', 1)
                                        ->orderBy('id', 'desc')
                                        ->where('status', 1)
                                        ->get();
        }

        $issuedByCourtStatus = OrderStatus::with('subpoena_status')->whereHas('subpoena_status', function ($query) {
            $query->where('execution_type', SubpoenaStatus::ISSUED_BY_COURT_CLERK);
        })->where('job_number', $jobId)->first();
        $activeTab = 'dispatch'; // Default to 'dispatch'
        if(in_array($order->status, [OrderJobsStatus::STATUS_PENDING, OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED, OrderJobsStatus::STATUS_INCOMING]) && !empty($order->court_dispatch_vendor_id) && !empty($issuedByCourtStatus)){
            $activeTab = 'service dispatch';
        }
        if (in_array($order->status, [OrderJobsStatus::STATUS_PENDING, OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED, OrderJobsStatus::STATUS_INCOMING]) && !empty($order->vendor_id)) {
            $activeTab = 'status';
        }
        if ($order->status == OrderJobsStatus::STATUS_EXECUTED && !empty($order->vendor_id)) {
            if ($order->approve_fees == '1') {
                $activeTab = 'deliverables'; // Set 'deliverables' tab active if status is 'Fees Approved'
            }
            else {
                $activeTab = 'fees'; // Set 'fees' tab active if status is 'executed' but 'Disapprove Fees'
            }
        }if ($order->status == OrderJobsStatus::STATUS_COMPLETED && !empty($order->vendor_id)) {
            $activeTab = 'deliverables';
        }
        
        $mannerOfServices = MannerOfService::where('type', $order->order->order_type)->get();
        
        $executedStatuses = $order->all_status->filter(function ($status) {
            return $status->status->type == 'executed';
        });

        $firstExecutedStatus = $executedStatuses->first();
        $executedStatusData = $firstExecutedStatus ? $firstExecutedStatus->status : null;

        $serviceFees = ServiceType::where('status', true)->get();
        $staffUsers = admin::where('role', admin::ROLE_ATTORNEY_STAFF_MEMBER)->orWhere('role', admin::ROLE_STAFF_ADMIN)->orWhere('role', admin::ROLE_STAFF_MEMBER)->orWhere('role', admin::ROLE_ATTORNEY_ADMIN)->get();
        $processServerStatus = SubpoenaStatus::all();
        $offices = Office::all();
        $processServingForms = ProcessServingForm::where('proof_type_id', $order->proof_type_id)->where('main', '1')->where('status', '1')->get();
        $capacities = Capacity::where('status', '1')->get();
        $settings = Setting::where('key', 'sign')->first();
        
        $vendors = ProcessServer::where('status', 1)
                ->with('state')
                ->whereHas('serveCoverageArea', function ($query) use ($zip_id) {
                    $query->where('status', '1')->where('zip_id', $zip_id);
                })
                ->orderBy('id', 'desc')
                ->where(function ($q) {
                        $q->where(function ($nestedQuery) {
                            $nestedQuery->where('vendor_id', null)
                                        ->where('field_agent', 0);
                        })
                        ->orWhere('affiliate', 1);
                    })
                ->get();

        $initialServiceFees = $order->amount;

        $totalServiceFees = OrderFee::where('job_id', $order['job_id'])
        ->selectRaw('SUM(amount * quantity) as total')
        ->value('total');

        $grandTotal = $order->total_service_fees;

        if ($order->hrg_depo) {
            $datetimeString = $order->hrg_depo;
        } elseif ($order->hearing_date && $order->hearing_time) {
            $datetimeString = $order->hearing_date . ' ' . $order->hearing_time;
        } else {
            $datetimeString = null;
        }

        $hrg_depo_date = $datetimeString
            ? str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], date('m-d-Y h:i A', strtotime($datetimeString)))
            : '';

        $datetimeString = !empty($datetimeString) ? \Carbon\Carbon::parse($datetimeString)->format('Y-m-d\TH:i') : null;
        
        $states = State::get();
        switch (session('admin_role')) {
            case admin::ROLE_SUPER_ADMIN:
            case admin::ROLE_ATTORNEY_ADMIN:
            case admin::ROLE_STAFF_ADMIN:
            case admin::ROLE_ATTORNEY_STAFF_MEMBER:
            case admin::ROLE_STAFF_MEMBER:
                return view('client.admin.order_details_subpoena_view',compact('datetimeString','mannerOfServices', 'serviceFees', 'activeTab', 'order', 'ju', 'jurisdictionName', 'paymentInfo', 'servers', 'serverStatuses', 'serverInfo', 'staffUsers', 'proofTypes', 'processServingForms', 'capacities',  'settings', 'executedStatusData', 'offices', 'processServerStatus', 'completedAndExecute', 'vendors', 'fieldAgents','fieldAgentsCourtTab','grandTotal','states','hrg_depo_date','issuedByCourtStatus'));
                break;
            default:
                return view('client.order_details_view_client', compact('mannerOfServices', 'serviceFees', 'activeTab', 'order', 'ju', 'jurisdictionName', 'paymentInfo', 'servers', 'serverInfo', 'proofTypes', 'jobId', 'id', 'staffUsers', 'processServingForms', 'capacities',  'settings', 'grandTotal'));
                break;
        }
    }

    public function eRecordingView($id)
    {
        $order = order::with('e_records', 'jobStatus')->where('id', $id)->where('order_type', order::TYPE_ERECORDING_FORM)->first();

        $userInfo = $order->user;
        $customerId = '';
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

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Bearer " . env('STAX_BACKEND_KEY'),
            "Accept: application/json"
        ));

        $response = curl_exec($ch);
        curl_close($ch);

        $paymentInfo = json_decode($response, true);

        $jurisdictionName = '';

        if ($order && $order->order && $order->order->case) {
            $jurData = Court::find($order->order->case->jurisdiction);
            $jurisdictionName = $jurData->court_name;
        }

        $ju =  Court::get();
        $servers = ProcessServer::all();

        $orderStatuses = OrderStatus::whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
        })->where('job_number', $order['job_id'])->get();

        $orderCompleted  = OrderStatus::whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_COMPLETED);
        })->where('job_number', $order['job_id'])->get();

        $proofTypes = ProofType::all();

        $query = ProcessServerStatus::orderBy('type')->where('parent_id', null);

        // Check if there are any order statuses
        if (count($orderStatuses) > 0 || count($orderCompleted) > 0) {
            // Exclude the 'executed' status
            $query->where('type', '!=', ProcessServerStatus::STATUS_EXECUTED);
        }

        if ($order->order_type == order::TYPE_PROCESS_SERVING || count($orderCompleted) > 0) {
            // Exclude the 'completed' status
            $query->where('type', '!=', ProcessServerStatus::STATUS_COMPLETED);
        }

        $eRecordCounties = ERecordingCounties::where('recipientID', $order->county_id)->first();
        $orderStateName = UsaStateNameHelper::getUSAStateFullName($eRecordCounties->state);
        $order['state_name'] = $orderStateName;

        // Fetch the results
        $serverStatuses = $query->get();

        $serverInfo = ProcessServer::find($order->server_id);

        switch (session('admin_role')) {
            case admin::ROLE_SUPER_ADMIN:
            case admin::ROLE_ATTORNEY_ADMIN:
            case admin::ROLE_STAFF_ADMIN:
            case admin::ROLE_ATTORNEY_STAFF_MEMBER:
            case admin::ROLE_STAFF_MEMBER:
                return view('client.admin.order_details_erecording_view', compact('order', 'ju', 'jurisdictionName', 'paymentInfo', 'servers', 'serverStatuses', 'serverInfo', 'proofTypes'));
                break;
            default:
                return view('client.order_details_erecording_view_client', compact('order', 'ju', 'jurisdictionName', 'paymentInfo', 'servers', 'serverInfo', 'proofTypes'));
                break;
        }
    }
    


    public function eRecordingChangeStatus(Request $request)
    {
        $order = Order::with('e_records', 'e_records.documents' ,'case', 'documents', 'parties', 'servees', 'serveAddress', 'plaintiffParty', 'defendantParty')->find($request->order_id);
        $orderJobStatus = OrderJobsStatus::where('order_id', $request->order_id)->first();

        $documents = [];
        $documentFiles = [];

        foreach ($order->e_records as $key => $record) 
        {
            $documentuploadedArray = [];
            $fileContent = Storage::disk('s3')->get('apmaas/' . $record->doc_file);
            $fileBase64 = base64_encode($fileContent);
            $documentFiles[$key] = $fileBase64;

            foreach( $record->documents as $doc )
            {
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

            if( !empty($caseInfo['grantors']) )
            {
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
                "submitterDocumentID" => $order->order_id . '-' . $record->id,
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
            "submitterPackageID" => $order->order_id,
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
        ])->timeout(180) // Set a high timeout value, like 300 seconds
        ->post(env('SIMPLIFILE_ENDPOINT') . $endkey, $data);

        $data = json_decode($jdata);
        $admin = admin::where('id', $order->user_id)->first();
        
        if ($data->resultCode == 'SUCCESS') {
            $order->simplifile_id = !empty($data->packageStatus->id) ? $data->packageStatus->id : '';
            $order->status = order::STATUS_PENDING;
            $order->save();

            $orderJobStatus->status = OrderJobsStatus::STATUS_PENDING;
            $orderJobStatus->save();

            Mail::send('client.mail.documentVerifiedEmail', ['orderId' => $orderJobStatus->order_number], function ($message) use ($admin) {
                $message->to(env('ADMIN_EMAIL'))->subject("Order status has been changed");
            });

            return response()->json(['status' => true, 'message' => 'Status changed Successfully.']);
        } elseif ($data->resultCode == 'FAILURE') {
            $reason = 'Error Submitting the form, Please try again.';
            if (!empty($data->failure->errors[0]->label)) {
                $reason = $data->failure->errors[0]->label;
            }

            return response()->json(['status' => false, 'message' => $reason]);
        }
        else {
            return response()->json(['status' => false, 'message' => 'Error Submitting the form, Please try again.']);
        }
    }
    
    public function order_details(Request $req)
    {
        $existingData = order_details::where('order_id', $req->session()->get('order_id'))->first();
        $caseInfo = CourtCase::find(session('case_id'));

        if (!$existingData) {
            DB::table('order_details')->insert([
                'order_id' => session('order_id'),
                'case_no' => $caseInfo->case_no,
                'attempt' => $req->input('optradio'),
                'irn' => $req->input('irn'),
                'notification' => $req->input('notification'),
                'status' => 1,
            ]);
        } else {
            DB::table('order_details')
                ->where('order_id', session('order_id'))
                ->update([
                    'order_id' => session('order_id'),
                    'case_no' => $caseInfo->case_no,
                    'attempt' => $req->input('optradio'),
                    'irn' => $req->input('irn'),
                    'notification' => $req->input('notification'),
                    'status' => 1,
                ]);
        }
        session()->forget('order_id');
        session()->forget('case_id');
        session()->forget('doc_check');
        session()->forget('add_check');
        Session::forget('step2');
        Session::forget('step3');
        return true;
    }
    public function order_draft(Request $req)
    {
        $caseInfo = CourtCase::find(session('case_id'));
        
        DB::table('order_details')->insert([
            'order_id' => session('order_id'),
            'case_no' => $caseInfo->case_no,
            'attempt' => $req->input('optradio'),
            'irn' => $req->input('irn'),
            'notification' => $req->input('notification'),
            'status' => 2,
        ]);
        session()->forget('order_id');
        session()->forget('case_id');
        session()->forget('doc_check');
        session()->forget('add_check');
        Session::forget('step2');
        Session::forget('step3');

        return true;
    }

    public function update_serve_information(Request $request){
        $order_job_status = OrderJobsStatus::where('order_id',$request->order_id)->where('job_id',$request->job_id)->first();
        $order_job_status->serve_id = $request->manner_of_service;

        $old_serve_info = json_decode($order_job_status->servee_info);
        $old_serve_img = $old_serve_info && isset($old_serve_info->servee_image) ? $old_serve_info->servee_image : '';
        $old_img_upload_date = $old_serve_info && isset($old_serve_info->servee_upload_date) ? $old_serve_info->servee_upload_date : '';
        $old_img_time_date = $old_serve_info && isset($old_serve_info->servee_upload_time) ? $old_serve_info->servee_upload_time : '';

        $serve_info = [
            'servee_title' => $request->title_relationship,
            'servee_agent' => $request->registered_agent,
            'servee_race' => $request->servee_race,
            'servee_age' => $request->age,
            'servee_gender' => $request->gender,
            'servee_height' => $request->height,
            'servee_weight' => $request->weight,
            'servee_hair' => $request->servee_hair,
            'servee_mailing_date' => $request->mailed_on,
            'servee_mailing_city' => $request->city,
            'servee_other' => $request->other,
            'servee_address' => $request->address,
            'servee_person_served' => $request->person_served,
            'servee_status_by' => $request->status_by,
            'servee_status_by_type' => $request->status_by_type,
        ];

        if (!empty($old_serve_img)) {
            $serve_info['servee_image'] = $old_serve_img;
        }
        if (!empty($old_img_upload_date)) {
            $serve_info['servee_upload_date'] = $old_img_upload_date;
        }
        if (!empty($old_img_time_date)) {
            $serve_info['servee_upload_time'] = $old_img_time_date;
        }

        $order_job_status->servee_info = json_encode($serve_info);
        $order_job_status->serve_information_filled = '1';
        $order_job_status->update();

        $executedStatus = OrderStatus::with('status')->whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
        })->where('job_number', $request->job_id)->first();
        $executedStatus->servee_info = json_encode($serve_info);
        $executedStatus->update();

        return response()->json(['status' => true, 'message'=>'Serve Information Update successfully']);
    }

    // For subpoena serve information update
    public function update_subpoena_serve_information(Request $request){
        $order_job_status = OrderJobsStatus::where('order_id',$request->order_id)->where('job_id',$request->job_id)->first();
        $order_job_status->serve_id = $request->manner_of_service;

        $old_serve_info = json_decode($order_job_status->servee_info);
        $old_serve_img = $old_serve_info && isset($old_serve_info->servee_image) ? $old_serve_info->servee_image : '';
        $old_img_upload_date = $old_serve_info && isset($old_serve_info->servee_upload_date) ? $old_serve_info->servee_upload_date : '';
        $old_img_time_date = $old_serve_info && isset($old_serve_info->servee_upload_time) ? $old_serve_info->servee_upload_time : '';

        $serve_info = [
            'servee_title' => $request->title_relationship,
            'servee_agent' => $request->registered_agent,
            'servee_race' => $request->servee_race,
            'servee_age' => $request->age,
            'servee_gender' => $request->gender,
            'servee_height' => $request->height,
            'servee_weight' => $request->weight,
            'servee_hair' => $request->servee_hair,
            'servee_mailing_date' => $request->mailed_on,
            'servee_mailing_city' => $request->city,
            'servee_other' => $request->other,
            'servee_address' => $request->address,
            'servee_person_served' => $request->person_served,
            'servee_status_by' => $request->status_by,
            'servee_status_by_type' => $request->status_by_type,
        ];

        if (!empty($old_serve_img)) {
            $serve_info['servee_image'] = $old_serve_img;
        }
        if (!empty($old_img_upload_date)) {
            $serve_info['servee_upload_date'] = $old_img_upload_date;
        }
        if (!empty($old_img_time_date)) {
            $serve_info['servee_upload_time'] = $old_img_time_date;
        }

        $order_job_status->servee_info = json_encode($serve_info);
        $order_job_status->serve_information_filled = '1';
        $order_job_status->update();

        $executedStatus = OrderStatus::with('status')->whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
        })->where('job_number', $request->job_id)->first();
        $executedStatus->servee_info = json_encode($serve_info);
        $executedStatus->update();

        return response()->json(['status' => true, 'message'=>'Serve Information Update successfully']);
    }
    //vendor Fees import
    public function vendorFeesExport($jobId,$id)
    {
        $orderFee = OrderFee::where('order_id', $id)
                            ->where('job_id', $jobId)
                            ->with('service_info', 'jobStatus')
                            ->get();
      
        if ($orderFee->isNotEmpty()) {
              $totalCommission = $orderFee->sum(function ($fee) {
            return $fee->quantity * $fee->amount;
            });
            return Excel::download(new VendorFeesExport($orderFee,$totalCommission), 'vendor_fees_order_' . $orderFee[0]->jobStatus->order_number . '.csv');
           
        }
        return response()->json(['error' => 'Order not found'], 404);

    }
}
