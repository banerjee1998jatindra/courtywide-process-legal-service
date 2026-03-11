<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\QuickbookController;
use App\Http\Controllers\Controller;
use App\Models\{document, OrderJobsStatus, order, Transaction};
use App\Models\admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use App\Models\QuickbookInfo;
use QuickBooksOnline\API\DataService\DataService;
use QuickBooksOnline\API\Core\OAuth\OAuth2\OAuth2LoginHelper;
use QuickBooksOnline\API\Core\Http\Serialization\XmlObjectSerializer;
use QuickBooksOnline\API\Facades\Customer;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Response;
use SimpleXMLElement;
use SoapClient;
use SoapFault;
use App\Http\Controllers\OrderController;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Illuminate\Support\Str;
use Carbon\Carbon;
use QuickBooksOnline\API\Facades\Invoice;

class InvoicePostManageController extends Controller
{
    public function ready_to_post_invoices(Request $request)
    {
        if (empty($request->selectedOrders)) return redirect()->back()->with(['error' => 'Please select atleast one invoice']);

        $QbController = new QuickbookController();
        $dataService = $QbController->getDataService();

        // Generate a new numeric batch ID
        $batchId = BatchIdController::getNextBatchId('post');

        $res = $this->caseJobIds($request->selectedOrders);

        $jobDetails = []; 

        foreach ($res['jobId'] as $key => $jid) {
            if( !empty($res['orderId'][$key]) )
            {
                $order = order::find($res['orderId'][$key]);

                if( empty($order) || $order->order_type != order::TYPE_ERECORDING_FORM )
                {
                    $checkJob = OrderJobsStatus::with([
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
                                'user.adminInfo',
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
                    ])->where('job_id', $jid)->first();
                } else {
                    $checkJob = OrderJobsStatus::with([
                        'order' => function ($query) {
                            $query->with([
                                'e_records',
                                'county',
                                'user',
                                'user.adminInfo'
                            ]);
                        },
                    ])->where('order_id', $order->id)->first();
                }
            } else 
            {
                $checkJob = OrderJobsStatus::with([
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
                            'user.adminInfo',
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
                ])->where('job_id', $jid)->first();
            }

            $amount = $checkJob->amount;

            $userInfo = admin::with('adminInfo')->find($checkJob->order->user_id);

            switch ($checkJob->order->user->adminInfo->payment_type) {
                case 1:
                    $processingAmount = $amount  * (env('PAYMENT_CHARGE_CARD') / 100);
                    break;
                case 2;
                    $processingAmount = env('PAYMENT_CHARGE_BANK');
                    break;
                default;
                    $processingAmount = env('PAYMENT_CHARGE_OPEN_CREDIT');
                    break;
            }

            $quickbookC = new QuickbookController;

            switch ($checkJob->order->order_type) {
                case order::TYPE_ERECORDING_FORM:
                    $invoiceData = $quickbookC->prepareRecordingInvoiceData($userInfo->quickbooks_customer_id, $amount, $userInfo, $checkJob, $processingAmount);
                    break;
                
                default:
                    $invoiceData = $quickbookC->prepareInvoiceData($userInfo->quickbooks_customer_id, $amount, $userInfo, $checkJob);
                    break;
            }

            $jobDetails[$jid] = [
                'checkJob' => $checkJob,
                'amount' => $amount,
                'userInfo' => $userInfo,
                'invoiceData' => $invoiceData,
                'processingAmount' => $processingAmount
            ];
        }

        foreach ($jobDetails as $jid => $details) {
            $checkJob = $details['checkJob'];
            $amount = $details['amount'];
            $userInfo = $details['userInfo'];
            $invoiceData = $details['invoiceData'];
            $processingAmount = $details['processingAmount'];

            // Send individual request to QuickBooks
            $invoice = Invoice::create($invoiceData);
            $createdInvoice = $dataService->Add($invoice);
            if ($createdInvoice) {
                $invoiceId = $createdInvoice->Id;

                $transactions = new Transaction();
                $transactions->user_id = $checkJob->order->user_id;
                $transactions->order_id = $checkJob->order->id;
                $transactions->invoice_id = $invoiceId;
                $transactions->order_number = $checkJob->order_number;
                $transactions->amount = $amount;

                $transactions->save();

                $checkJob->update([
                    'posted' => 1,
                    'posted_error' => 0,
                    'post_date' => date('Y-m-d'),
                    'invoice_id' => $invoiceId,
                    'post_batch_id' => $batchId,
                    'processing_fee' => $processingAmount
                ]);
            } else {
                $checkJob->update([
                    'posted_error' => 1,
                    'post_batch_id' => $batchId
                ]);
            }
        }

        return redirect()->back()->with(['batch_id' => $batchId, 'success' => 'Invoices processed successfully']);
    }

    public function ready_to_post_errors(Request $request) 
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
        ])->where('status', 'completed')->where('posted_error', 1)->get();

        return view('client.admin.post_invoices_error', compact('orders'));
    }
    
    public function ready_to_pay_action(Request $request)
    {
        if (empty($request->selectedOrders)) return redirect()->back()->with(['error' => 'Please select atleast one invoice']);

        $res = $this->caseJobIds($request->selectedOrders);
        $payDetails = [];
        
        $batchId = BatchIdController::getNextBatchId('pay');
        $recordOrder = false;
        
        foreach($res['jobId'] as $key => $jid){
            if (!empty($res['orderId'][$key])) {
                $order = order::find($res['orderId'][$key]);

                if (!empty($order) && $order->order_type == order::TYPE_ERECORDING_FORM) 
                {
                    $recordOrder = true;
                }
            }

            if( !$recordOrder )
            {
                $orderJobDetail = OrderJobsStatus::where('job_id', $jid)->first();
                $order_number = $orderJobDetail->order_number;
                $transactions = Transaction::where('order_number', $order_number)->first();
                $amount = ($orderJobDetail->amount + $orderJobDetail->processing_fee);
                $orderDetail = order::with('plaintiffParty', 'defendantParty')->whereId($orderJobDetail->order_id)->first();
                $adminDetail = admin::with('adminInfo')->whereId($orderDetail->user_id)->first();

                $admin = admin::where('role', admin::ROLE_SUPER_ADMIN)->first();

                if ($adminDetail->open_credit_verify == 0) {
                    $payDetails = OrderController::chargeJob($res['caseId'][$key], $amount);
                } else {
                    $payDetails = null;
                }

                if ($amount == 0 || $adminDetail->open_credit_verify == 1) {
                    OrderJobsStatus::where('job_id', $jid)->update([
                        'charged' => 1,
                        'failed' => 0,
                        'payment_date' => date('Y-m-d'),
                        'pay_batch_id' => $batchId
                    ]);
                } else if ($payDetails['status'] == "SUCCESS") {
                    OrderJobsStatus::where('job_id', $jid)->update([
                        'charged' => 1,
                        'failed' => 0,
                        'payment_date' => date('Y-m-d'),
                        'payment_details' => json_encode($payDetails),
                        'pay_batch_id' => $batchId
                    ]);
                    
                    $orderJobDetail->save();

                    $transactions->paid = $amount;
                    $transactions->status = 1;
                    $transactions->save();

                    $invoiceResponse = QuickbookController::invoiceComplete($orderJobDetail, $payDetails);
                } else {
                    OrderJobsStatus::where('job_id', $jid)->update([
                        'failed' => 1,
                        'pay_batch_id' => $batchId,
                        'payment_details' => json_encode($payDetails)
                    ]);
                }

                $invoicelnk = route('downloadInvoice', ['id' => $orderJobDetail->invoice_id]);
                $document = document::where('order_id', $orderDetail->id)->first();

                $scproof = route('downloadDocument', ['documentId' => $document->id]);

                $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $orderJobDetail->job_id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($request, $admin) {
                        $message->to($admin->email)->subject("Process Payment");
                    });
            } else {
                $orderJobDetail = OrderJobsStatus::where('order_id', $order->id)->first();
                $order_number = $orderJobDetail->order_number;
                $transactions = Transaction::where('order_number', $order_number)->first();
                $amount = $orderJobDetail->final_amount;
                $orderDetail = order::with('plaintiffParty', 'defendantParty')->whereId($orderJobDetail->order_id)->first();
                $adminDetail = admin::with('adminInfo')->whereId($orderDetail->user_id)->first();

                $admin = admin::where('role', admin::ROLE_SUPER_ADMIN)->first();

                if ($adminDetail->open_credit_verify == 1) {
                    $payDetails = OrderController::chargeJob($res['caseId'][$key], $amount);
                } else {
                    $payDetails = null;
                }

                
                if ($amount == 0 || $adminDetail->open_credit_verify ==0) {
                    OrderJobsStatus::where('order_id', $order->id)->update([
                        'charged' => 1,
                        'failed' => 0,
                        'payment_date' => date('Y-m-d'),
                        'pay_batch_id' => $batchId
                    ]);
                } else if ($payDetails['status'] == "SUCCESS") {
                    OrderJobsStatus::where('order_id', $order->id)->update([
                        'charged' => 1,
                        'failed' => 0,
                        'payment_date' => date('Y-m-d'),
                        'payment_details' => json_encode($payDetails),
                        'pay_batch_id' => $batchId
                    ]);

                    $orderJobDetail->save();

                    $transactions->paid = $amount;
                    $transactions->status = 1;
                    $transactions->save();

                    $invoiceResponse = QuickbookController::invoiceComplete($orderJobDetail, $payDetails);
                } else {
                    OrderJobsStatus::where('order_id', $order->id)->update([
                        'failed' => 1,
                        'pay_batch_id' => $batchId,
                        'payment_details' => json_encode($payDetails)
                    ]);
                }
            }
        }
        
        return redirect()->back()->with('success', 'Orders Processed Successfully');
        
    }
    
    public function caseJobIds($selectedOrders){
        $res = [
            'caseId' => [],
            'jobId' => [],
            'orderId' => [],
        ];
        
        foreach($selectedOrders as $ord){
             $exp = explode('_', $ord);
             $res['caseId'][] = $exp[0];
             $res['jobId'][] = $exp[1];
             $res['orderId'][] = $exp[2];
             
             if (count($exp) > 3) {
                    // If there is, add it to a separate array
                    $res['amount'][] = $exp[3];
             }
        }
        
        return $res;
    }
    
    public function ready_to_payment()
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
        ])->where('status', OrderJobsStatus::STATUS_COMPLETED)->where('posted', 1)->where('charged', 0)->get();
        
        return view('client.ready_to_pay', compact('orders'));
    }
    
    public function paynment_failure(){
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
        ])->where('status', OrderJobsStatus::STATUS_COMPLETED)->where('posted', 1)->where('charged', 1)->where('failed', 1)->get();
        return view('client.pay_fail', compact('orders'));
    }
    
    public function paynment_success(){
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
        ])->where('status', OrderJobsStatus::STATUS_COMPLETED)->where('posted', 1)->where('charged', 1)->where('failed', 0)->get();
        return view('client.pay_success', compact('orders'));
    }
    
    public function invoiceStatement(Request $request){
        // Define the roles you want to filter by
        $roles = [admin::ROLE_OWNER_ADMIN, admin::ROLE_ATTORNEY_ADMIN, admin::ROLE_SUPER_ADMIN, admin::ROLE_ATTORNEY_STAFF_MEMBER, admin::ROLE_STAFF_MEMBER];
        
        $users = admin::whereIn('role', $roles)->get();
        $query = OrderJobsStatus::query();
        $query = $query->with([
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
        ])->where('posted', 1)->where('status', OrderJobsStatus::STATUS_COMPLETED);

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
            } else {
                $query->where('charged', 1)->where('failed', 0);
            }
        }
        
        $orders = $query->get();
        return view('client.admin.statement', compact('orders', 'users'));
    }
    
    public function filterInvoiceStatement(Request $request){
        $query = OrderJobsStatus::query();
        $query = $query->with([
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
        ])->where('posted', 1)->where('status', OrderJobsStatus::STATUS_COMPLETED);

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

            if ($invoiceStatus) {

                if ($invoiceStatus == 'open') {
                    $query->where('charged', 0);
                } elseif ($invoiceStatus == 'failed') {
                    $query->where('charged', 1)->where('failed', 1);
                } else {
                    $query->where('charged', 1)->where('failed', 0);
                }
            }
        }
        
        $orders = $query->get();
        return response()->json($orders);
    }
    
    public function xmlRes(){
        $jxml = "<?xml version=\"1.0\" ?>
                <auth>
                    <ldapikey>" . env("LDMAX_API_KEY") . "</ldapikey>
                    <custid>cw</custid>
                    <func>SEARCHCASES</func>
                    <filters>
                        <filter>
                            <param>jobs.statusid</param>
                            <qualifier>=</qualifier>
                            <value>1</value>
                        </filter>
                        <filter>
                            <param>cases.active</param>
                            <qualifier>=</qualifier>
                            <value>1</value>
                        </filter>
                        <filter>
                            <param>cases.clientid</param>
                            <qualifier>like</qualifier>
                            <value>" . session('ClientIDn') . "</value>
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

            $resxml = json_decode(json_encode($res), true);
        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }

        if( !empty($resxml) && !isset($resxml['Case']['CaseID']) )
        {
            foreach ($resxml['Case'] as $key => $order) {
                $ldmaxId = $order['CaseID'];

                $resxml['Case'][$key]['orderInfo'] = order::with('case', 'servees','jobStatus')->where('ldmax_id', $ldmaxId)->first();
            }
        }
        elseif(!empty($resxml) && isset($resxml['Case']['CaseID']))
        {
            $tempXml = $resxml;
            $resxml = [];
            $resxml['Case'][] = $tempXml['Case'];

            foreach ($resxml['Case'] as $key => $order) {
                $ldmaxId = $order['CaseID'];

                $resxml['Case'][$key]['orderInfo'] = order::with('case', 'servees','jobStatus')->where('ldmax_id', $ldmaxId)->first();
            }
        }

        return $resxml;
    }

    public function singleJob($jid){
        $jxml = "<?xml version=\"1.0\" ?>
            <auth>
                <ldapikey>" . env("LDMAX_API_KEY") . "</ldapikey>
                <custid>cw</custid>
                <func>SEARCHJOBS</func>
                <filters>
                    <filter>
                        <param>jobs.instance</param>
                        <qualifier>=</qualifier>
                        <value>". $jid ."</value>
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
            return $order;
        }
        catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }

    }
}
