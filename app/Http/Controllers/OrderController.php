<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelpers;
use App\Helpers\StringHelper;
use Exception;
use SoapFault;
use SoapClient;
use Carbon\Carbon;
use Aws\S3\S3Client;
use App\Models\admin;
use App\Models\order;
use App\Models\serve;
use App\Models\ZipData;
use App\Models\document;
use App\Models\ZipPrice;
use App\Models\OrderFile;
use App\Models\PriceZone;

use App\Models\OrderNotify;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\OrderSettings;
use App\Models\SubpoenaServee;
use App\Models\OrderJobsStatus;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\OrderStatus;
use App\Models\ProcessServer;
use App\Models\SubpoenaForm;
use App\Models\Attorney;
use App\Models\Capacity;
use App\Models\County;
use App\Models\MannerOfService;
use App\Models\OrderAttorneyAddress;
use App\Models\OrderFee;
use App\Models\OrderJobSettings;
use App\Models\party as ModelsParty;
use App\Models\PosInformation;
use App\Models\ProofType;
use App\Models\ProcessServerStatus;
use App\Models\ProcessServingForm;
use App\Models\ServiceType;
use App\Models\State;
use App\Models\Transaction;
use App\Models\CourtDefinedDocument;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use mikehaertl\pdftk\Pdf;
use QuickBooksOnline\API\Facades\Invoice;
use Mpdf\Mpdf;
use oasis\names\specification\ubl\schema\xsd\CommonAggregateComponents_2\Party;
use App\Http\Controllers\PageManageController;
use App\Models\Court;
use App\Models\SubpoenaStatus;
use App\Models\JobType;
use App\Models\ServeCoverageArea;


class OrderController extends Controller
{
    
    public function updateLocationInfo( Request $request )
    {
        $request->validate([
            'job_id' =>'required',
            'service_level' =>'required',
            'address_type' => 'required',
            'business_name' => 'nullable',
            'address' => 'required',
            'unit' => 'nullable',
            'city' => 'required',
            'state' => 'required',
            'zip_code' => 'required',
        ]);

        $jobInfo = OrderJobsStatus::where( 'job_id', '=', $request->job_id )->first();

        try {
            if (!empty($jobInfo)) {
                $jobInfo->attempt_type = $request->service_level;
                $jobInfo->address_type = $request->address_type;
                $jobInfo->business_name = $request->business_name;
                $jobInfo->address = $request->address;
                $jobInfo->unit = $request->unit;
                $jobInfo->city = $request->city;
                $jobInfo->state = $request->state;
                $jobInfo->zip_code = $request->zip_code;
                $jobInfo->save();
    
                return response()->json([
                    'job_info' => $jobInfo,
                    'success' => true
                ]);
            } else {
                return response()->json([
                    'message' => 'Job not found',
                    'success' => false
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'success' => false
            ]);
        }
    }

    public function subpoenaUpdateLocationInfo(Request $request){
        
        $request->validate([
            'job_id' =>'required',
            'service_level' =>'required',
            'address_type' => 'required',
            'business_name' => 'nullable',
            'address' => 'required',
            'unit' => 'nullable',
            'city' => 'required',
            'state' => 'required',
            'zip_code' => 'required',
        ]);

        $jobInfo = OrderJobsStatus::where( 'job_id', '=', $request->job_id )->first();

        try {
            if (!empty($jobInfo)) {

                if($request->tab == 'courtDispatch')
                {
                    $court = Court::find($jobInfo->order->non_ca_courts->id);
                    $court->address = $request->address;
                    $court->city_name = $request->city;
                    $court->state = $request->state;
                    $court->zip_code = $request->zip_code;
                    $court->unit = $request->unit;
                    $court->update();
                }else if($request->tab == 'serviceDispatch')
                {
                    $jobInfo->attempt_type = $request->service_level;
                    $jobInfo->address_type = $request->address_type;
                    $jobInfo->business_name = $request->business_name;
                    $jobInfo->address = $request->address;
                    $jobInfo->unit = $request->unit;
                    $jobInfo->city = $request->city;
                    $jobInfo->state = $request->state;
                    $jobInfo->zip_code = $request->zip_code;
                }

                $jobInfo->attempt_type = $request->service_level;
                $jobInfo->save();
    
                return response()->json([
                    'job_info' => $jobInfo,
                    'success' => true
                ]);
            } else {
                return response()->json([
                    'message' => 'Job not found',
                    'success' => false
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'success' => false
            ]);
        }
    }
    
    public function fetchLocationInfo( Request $request )
    {
        $request->validate([
            'job_id' => 'required'
        ]);

        $jobInfo = OrderJobsStatus::where( 'job_id', '=', $request->job_id )->first();

        if (!empty($jobInfo)) {
            return response()->json([
                'location_info' => $jobInfo,
                'success' => true
            ]);
        } else {
            return response()->json([
                'message' => 'Location info not found',
                'success' => false
            ]);
        }
    }

    public function subpoenaFetchLocationInfo(Request $request){
        
        $request->validate([
            'job_id' => 'required'
        ]);

        $jobInfo = OrderJobsStatus::where( 'job_id', '=', $request->job_id )->first();

        if (!empty($jobInfo)) {
            $court = $jobInfo->order->non_ca_courts;
            return response()->json([
                'location_info' => $jobInfo,
                'court' => $court,
                'success' => true
            ]);
        } else {
            return response()->json([
                'message' => 'Location info not found',
                'success' => false
            ]);
        }
    }

    public function fetchFeeInfo( Request $request )
    {
        $request->validate([
            'id' => 'required'
        ]);

        $orderFee = OrderFee::with('service_info')->where('id', $request->id)->first();

        if (!empty($orderFee)) {
            return response()->json([
                'fee_info' => $orderFee,
                'success' => true
            ]);
        } else {
            return response()->json([
                'message' => 'Fee not found',
                'success' => false
            ]);
        }
    }

    public function processSingleOrder(Request $request) 
    {
        $request->validate([
            'order_id' => 'required',
            'job_id' => 'required'
        ]);

        try {
            
            $orderId = $request->order_id;
            $jobId = $request->job_id;
            
            $QbController = new QuickbookController();
            $dataService = $QbController->getDataService();

            // Generate a new numeric batch ID
            $batchId = BatchIdController::getNextBatchId('post');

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
                'all_status.status',
                'order_fees',
                'order_fees.service_info'
            ])->where('job_id', $jobId)->first();

            $amount = $checkJob->amount;

            $fees = OrderFee::where('job_id', $jobId)->get();
            foreach( $fees as $fee )
            {
                $amount += $fee->amount;
            }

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
            
            $invoiceData = $quickbookC->prepareInvoiceData($userInfo->quickbooks_customer_id, $amount, $userInfo, $checkJob);
            
            if( $invoiceData == 404 )
            {
                return response()->json([
                    'message' => 'Failed to process order. Please try again.',
                    'success' => false
                ]);
            }
            
            $jobDetails[$jobId] = [
                'checkJob' => $checkJob,
                'amount' => $amount,
                'userInfo' => $userInfo,
                'invoiceData' => $invoiceData,
                'processingAmount' => $processingAmount
            ];

            foreach ($jobDetails as $jid => $details) {
                $checkJob = $details['checkJob'];
                $amount = $details['amount'];
                $userInfo = $details['userInfo'];
                $invoiceData = $details['invoiceData'];
                $processingAmount = $details['processingAmount'];
                
                // Send individual request to QuickBooks
                $invoice = Invoice::create($invoiceData);
                $createdInvoice = $dataService->Add($invoice);
                if (!$createdInvoice) {
                    $error = $dataService->getLastError();
                }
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

                    $order_number = $checkJob->order_number;
                    $transactions = Transaction::where('order_number', $order_number)->first();
                    $orderDetail = order::with('plaintiffParty', 'defendantParty')->whereId($checkJob->order_id)->first();
                    $adminDetail = admin::with('adminInfo')->whereId($orderDetail->user_id)->first();

                    $amount = $this->calculateChargeAmount($checkJob->job_id);

                    $admin = admin::where('role', admin::ROLE_SUPER_ADMIN)->first();

                    if ($adminDetail->open_credit_verify == 0) {
                        $payDetails = OrderController::chargeJob($checkJob->order_id, $amount);
                    } else {
                        $payDetails = null;
                    }

                    if ($amount == 0 || $adminDetail->open_credit_verify == 1) {
                        OrderJobsStatus::where('job_id', $jid)->update([
                            'charged' => 1,
                            'failed' => 0,
                            'payment_date' => date('Y-m-d'),
                            'pay_batch_id' => $batchId,
                            'status' => OrderJobsStatus::STATUS_COMPLETED
                        ]);
                    } else if ($payDetails['status'] == "SUCCESS") {
                        OrderJobsStatus::where('job_id', $jid)->update([
                            'charged' => 1,
                            'failed' => 0,
                            'payment_date' => date('Y-m-d'),
                            'payment_details' => json_encode($payDetails),
                            'pay_batch_id' => $batchId,
                            'status' => OrderJobsStatus::STATUS_COMPLETED
                        ]);
                        
                        $checkJob->save();

                        $transactions->paid = $amount;
                        $transactions->status = 1;
                        $transactions->save();

                        $invoiceResponse = QuickbookController::invoiceComplete($checkJob, $payDetails);
                    } else {
                        OrderJobsStatus::where('job_id', $jid)->update([
                            'failed' => 1,
                            'pay_batch_id' => $batchId,
                            'payment_details' => json_encode($payDetails)
                        ]);
                    }

                    $invoicelnk = route('downloadInvoice', ['id' => $checkJob->invoice_id]);
                    $document = document::where('order_id', $orderDetail->id)->first();

                    $scproof = route('downloadDocument', ['documentId' => $document->id]);

                    $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $checkJob->job_id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($request, $admin) {
                            $message->to($admin->email)->subject("Process Payment");
                        });

                    return response()->json([
                        'message' => 'Successfully processed payment',
                        'success' => true
                    ]);
                } else {
                    $checkJob->update([
                        'posted_error' => 1,
                        'post_batch_id' => $batchId
                    ]);

                    return response()->json([
                        'message' => 'Failed to process order. Please try again.',
                        'success' => false
                    ]);
                }
            }

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to process order. Please try again.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function subpoenaProcessSingleOrder(Request $request){
        $request->validate([
            'order_id' => 'required',
            'job_id' => 'required'
        ]);

        try {
            
            $orderId = $request->order_id;
            $jobId = $request->job_id;
            
            $QbController = new QuickbookController();
            $dataService = $QbController->getDataService();

            // Generate a new numeric batch ID
            $batchId = BatchIdController::getNextBatchId('post');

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
                'all_status.status',
                'order_fees',
                'order_fees.service_info'
            ])->where('job_id', $jobId)->first();

            $amount = $checkJob->amount;

            $fees = OrderFee::where('job_id', $jobId)->get();
            foreach( $fees as $fee )
            {
                $amount += $fee->amount;
            }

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
            
            $invoiceData = $quickbookC->prepareInvoiceData($userInfo->quickbooks_customer_id, $amount, $userInfo, $checkJob);
            
            if( $invoiceData == 404 )
            {
                return response()->json([
                    'message' => 'Failed to process order. Please try again.',
                    'success' => false
                ]);
            }
            
            $jobDetails[$jobId] = [
                'checkJob' => $checkJob,
                'amount' => $amount,
                'userInfo' => $userInfo,
                'invoiceData' => $invoiceData,
                'processingAmount' => $processingAmount
            ];

            foreach ($jobDetails as $jid => $details) {
                $checkJob = $details['checkJob'];
                $amount = $details['amount'];
                $userInfo = $details['userInfo'];
                $invoiceData = $details['invoiceData'];
                $processingAmount = $details['processingAmount'];
                
                // Send individual request to QuickBooks
                $invoice = Invoice::create($invoiceData);
                $createdInvoice = $dataService->Add($invoice);
                if (!$createdInvoice) {
                    $error = $dataService->getLastError();
                }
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

                    $order_number = $checkJob->order_number;
                    $transactions = Transaction::where('order_number', $order_number)->first();
                    $orderDetail = order::with('plaintiffParty', 'defendantParty')->whereId($checkJob->order_id)->first();
                    $adminDetail = admin::with('adminInfo')->whereId($orderDetail->user_id)->first();

                    $amount = $this->calculateChargeAmount($checkJob->job_id);

                    $admin = admin::where('role', admin::ROLE_SUPER_ADMIN)->first();

                    if ($adminDetail->open_credit_verify == 0) {
                        $payDetails = OrderController::chargeJob($checkJob->order_id, $amount);
                    } else {
                        $payDetails = null;
                    }

                    if ($amount == 0 || $adminDetail->open_credit_verify == 1) {
                        OrderJobsStatus::where('job_id', $jid)->update([
                            'charged' => 1,
                            'failed' => 0,
                            'payment_date' => date('Y-m-d'),
                            'pay_batch_id' => $batchId,
                            'status' => OrderJobsStatus::STATUS_COMPLETED
                        ]);
                    } else if ($payDetails['status'] == "SUCCESS") {
                        OrderJobsStatus::where('job_id', $jid)->update([
                            'charged' => 1,
                            'failed' => 0,
                            'payment_date' => date('Y-m-d'),
                            'payment_details' => json_encode($payDetails),
                            'pay_batch_id' => $batchId,
                            'status' => OrderJobsStatus::STATUS_COMPLETED
                        ]);
                        
                        $checkJob->save();

                        $transactions->paid = $amount;
                        $transactions->status = 1;
                        $transactions->save();

                        $invoiceResponse = QuickbookController::invoiceComplete($checkJob, $payDetails);
                    } else {
                        OrderJobsStatus::where('job_id', $jid)->update([
                            'failed' => 1,
                            'pay_batch_id' => $batchId,
                            'payment_details' => json_encode($payDetails)
                        ]);
                    }

                    $invoicelnk = route('downloadInvoice', ['id' => $checkJob->invoice_id]);
                    $document = document::where('order_id', $orderDetail->id)->first();

                    $scproof = route('downloadDocument', ['documentId' => $document->id]);

                    $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $checkJob->job_id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($request, $admin) {
                            $message->to($admin->email)->subject("Process Payment");
                        });

                    return response()->json([
                        'message' => 'Successfully processed payment',
                        'success' => true
                    ]);
                } else {
                    $checkJob->update([
                        'posted_error' => 1,
                        'post_batch_id' => $batchId
                    ]);

                    return response()->json([
                        'message' => 'Failed to process order. Please try again.',
                        'success' => false
                    ]);
                }
            }

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to process order. Please try again.',
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function calculateChargeAmount($jobId)
    {
        $jobInfo = OrderJobsStatus::with('order')->where('job_id', $jobId)->first();
        $amount = ($jobInfo->amount + $jobInfo->processing_fee);

        $fees = OrderFee::where('job_id', $jobId)->get();

        foreach( $fees as $fee )
        {
            $amount += $fee->amount;
        }

        return StringHelper::convertIntegerToFloat($amount);
    }

    public function deleteFee( Request $request ) 
    {
        try {
            $request->validate([
                'id' => 'required',
                'job_id' => 'required',
            ]);

            // Attempt to delete the order fee
            $orderFee = OrderFee::find($request->id);
            $orderFee->delete();

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $request->job_id)->first();

            $total = $request->type == OrderFee::TYPE_SERVICE ? $jobInfo->amount : 0;

            foreach ($jobInfo->order_fees->where('type', $request->type) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            return response()->json([
                'success' => true,
                'message' => 'Fee deleted successfully',
                'total' => StringHelper::convertIntegerToFloat($total)
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    function deleteSubpoenaFee( Request $request ){
        try {
            $request->validate([
                'id' => 'required',
                'job_id' => 'required',
            ]);

            // Attempt to delete the order fee
            $orderFee = OrderFee::find($request->id);
            $orderFeeType = $orderFee->type;
            $orderFeeAmount = ($orderFee->amount) * ($orderFee->quantity);
            $orderFee->delete();

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $request->job_id)->first();

            $total = $request->type == OrderFee::TYPE_SERVICE ? $jobInfo->amount : 0;

            foreach ($jobInfo->order_fees->where('type', $request->type) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            $grandTotal = $jobInfo->total_service_fees;

            if ($orderFeeType != OrderFee::TYPE_VENDOR) {
                $grandTotal = $grandTotal - $orderFeeAmount;
            }

            $jobInfo->total_service_fees = $grandTotal;
            $jobInfo->save();

            return response()->json([
                'success' => true,
                'message' => 'Fee deleted successfully',
                'total' => StringHelper::convertIntegerToFloat($total),
                'grand_total' => StringHelper::convertIntegerToFloat($grandTotal)
            ]);

        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function editDefaultFee(Request $request)
    {
        $request->validate([
            'job_id' => 'required',
            'amount' => 'required',
        ]);

        try {
            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $request->job_id)->first();
            $jobInfo->amount = $request->amount;
            $jobInfo->save();

            $total = $request->amount;

            foreach ($jobInfo->order_fees->where('type', OrderFee::TYPE_SERVICE) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            return response()->json([
                'success' => true,
                'total' => $total,
                'message' => 'Fee has been updated successfully'
            ]);

        } catch ( Exception $e ) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function editSubpoenaDefaultFee(Request $request)
    {
        $request->validate([
            'job_id' => 'required',
            'amount' => 'required',
        ]);

        try {
            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $request->job_id)->first();
            $jobInfo->amount = $request->amount;
            $jobInfo->save();

            $total = $request->amount;

            foreach ($jobInfo->order_fees->where('type', OrderFee::TYPE_SERVICE) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            return response()->json([
                'success' => true,
                'total' => $total,
                'message' => 'Fee has been updated successfully'
            ]);

        } catch ( Exception $e ) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function editVendorFee( Request $request )
    {
        try {
            $request->validate([
                'fee_name' => 'nullable',
                'fee_quantity' => 'nullable',
                'amount' => 'required',
                'job_id' => 'required',
                'id' => 'required',
            ]);

            // Attempt to update the order fee
            $orderFee = OrderFee::find($request->id);
            $orderFee->name =!empty($request->fee_name) ? $request->fee_name : '';
            $orderFee->quantity =!empty($request->fee_quantity) ? intval($request->fee_quantity) : 1;
            $orderFee->amount = $request->amount;
            $orderFee->save();

            $orderFee = OrderFee::with('service_info')->find($request->id);

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $orderFee->job_id)->first();

            $total = 0;

            foreach ($jobInfo->order_fees->where('type', OrderFee::TYPE_VENDOR) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            return response()->json([
                'success' => true,
                'fee_info' => $orderFee,
                'fee' => number_format($orderFee->amount * $orderFee->quantity, 2),
                'total' => number_format($total, 2),
                'message' => 'Fee has been updated successfully'
            ]);
        } catch( Exception $e ) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function editSubpoenaVendorFee( Request $request ){

        try {
            $request->validate([
                'fee_name' => 'nullable',
                'fee_quantity' => 'nullable',
                'amount' => 'required',
                'job_id' => 'required',
                'id' => 'required',
            ]);

            // Attempt to update the order fee
            $orderFee = OrderFee::find($request->id);
            $orderFee->name =!empty($request->fee_name) ? $request->fee_name : '';
            $orderFee->quantity =!empty($request->fee_quantity) ? intval($request->fee_quantity) : 1;
            $orderFee->amount = $request->amount;
            $orderFee->save();

            $orderFee = OrderFee::with('service_info')->find($request->id);

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $orderFee->job_id)->first();

            $total = 0;

            foreach ($jobInfo->order_fees->where('type', OrderFee::TYPE_VENDOR) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            return response()->json([
                'success' => true,
                'fee_info' => $orderFee,
                'fee' => number_format($orderFee->amount * $orderFee->quantity, 2),
                'total' => number_format($total, 2),
                'message' => 'Fee has been updated successfully'
            ]);
        } catch( Exception $e ) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function editStatutoryFee( Request $request )
    {
        try {

            $request->validate([
                'paid_by' => 'required',
                'for' => 'required',
                'to' => 'required',
                'amount' => 'required',
                'check' => 'nullable',
                'id' => 'required',
            ]);

            // Attempt to update the order fee
            $orderFee = OrderFee::find($request->id);
            $orderFee->paid_by = $request->paid_by;
            $orderFee->for = $request->for;
            $orderFee->to = $request->to;
            $orderFee->check = $request->check;
            $orderFee->amount = $request->amount;
            $orderFee->save();

            $orderFee = OrderFee::with('service_info')->find($request->id);

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $orderFee->job_id)->first();

            $total = 0;

            foreach ($jobInfo->order_fees->where('type', OrderFee::TYPE_STATUTORY) as $key => $fee) {
                $total += $fee->amount;
            }

            return response()->json([
                'success' => true,
                'fee_info' => $orderFee,
                'fee' => StringHelper::convertIntegerToFloat($orderFee->amount),
                'total' => StringHelper::convertIntegerToFloat($total),
                'message' => 'Fee has been updated successfully'
            ]);
        } catch( Exception $e ) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function editSubpoenaStatutoryFee( Request $request)
    {
        try {

            $request->validate([
                'paid_by' => 'required',
                'for' => 'required',
                'to' => 'required',
                'person_name' => 'required|string',
                'amount' => 'required',
                'check' => 'nullable',
                'id' => 'required|exists:order_fees,id',
            ]);

            // Attempt to update the order fee
            $orderFee = OrderFee::find($request->id);
            $orderFee->paid_by = $request->paid_by;
            $orderFee->for = $request->for;
            $orderFee->to = $request->to;
            $orderFee->person_name = $request->person_name;
            $orderFee->check = $request->check;
            $orderFee->amount = $request->amount;
            $orderFee->save();

            $orderFee = OrderFee::with('service_info')->find($request->id);

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $orderFee->job_id)->first();

            $total = 0;

            foreach ($jobInfo->order_fees->where('type', OrderFee::TYPE_STATUTORY) as $key => $fee) {
                $total += $fee->amount;
            }

            return response()->json([
                'success' => true,
                'fee_info' => $orderFee,
                'fee' => StringHelper::convertIntegerToFloat($orderFee->amount),
                'total' => StringHelper::convertIntegerToFloat($total),
                'message' => 'Fee has been updated successfully'
            ]);
        } catch( Exception $e ) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }

    public function editServiceFee( Request $request )
    {
        try {
            $request->validate([
                'id' => 'required',
                'name' => 'required',
                'quantity' => 'required',
                'zip' => 'nullable',
                'amount' => 'nullable',
            ]);

            // Attempt to update the order fee
            $orderFee = OrderFee::find($request->id);
            $orderFee->name =!empty($request->fee_name) ? $request->fee_name : '';
            $orderFee->quantity =!empty($request->fee_quantity) ? intval($request->fee_quantity) : 1;
            $orderFee->zip =!empty($request->fee_zip) ? intval($request->fee_zip) : NULL;
            $orderFee->amount = $request->amount;
            $orderFee->save();

            $orderFee = OrderFee::with('service_info')->find($request->id);

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $orderFee->job_id)->first();

            $total = $jobInfo->amount;

            foreach ($jobInfo->order_fees->where('type', OrderFee::TYPE_SERVICE) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            return response()->json([
                'success' => true,
                'fee_info' => $orderFee,
                'fee' => StringHelper::convertIntegerToFloat($orderFee->amount * $orderFee->quantity),
                'total' => StringHelper::convertIntegerToFloat($total),
                'message' => 'Fee has been updated successfully'
            ]);
        } catch( Exception $e ) {
            return response()->json([
                'error' => $e->getMessage(),
                'file' => $e->getFile(),       // File where the error occurred
                'line' => $e->getLine(),
                'success' => false
            ]);
        }
    }
    
    public function addNewFee( Request $request )
    {
        try {
            $request->validate([
                'order_id' => 'required',
                'job_id' => 'required',
            ]);

            // Attempt to create a new order fee
            $orderFee = new OrderFee();
            $orderFee->order_id = $request->order_id;
            $orderFee->name = !empty($request->fee_name) ? $request->fee_name : '';
            $orderFee->quantity = !empty($request->fee_quantity) ? intval($request->fee_quantity) : 1;
            $orderFee->zip = !empty($request->fee_zip) ? intval($request->fee_zip) : NULL;
            $orderFee->job_id = $request->job_id;
            $orderFee->paid_by = $request->paid_by;
            $orderFee->for = $request->for;
            $orderFee->to = $request->to;
            $orderFee->check = $request->check;
            $orderFee->type = $request->type;
            $orderFee->amount = $request->amount;
            $orderFee->save();

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $request->job_id)->first();

            $total = $request->type == OrderFee::TYPE_SERVICE ? $jobInfo->amount : 0;

            foreach ($jobInfo->order_fees->where('type', $request->type) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            if( !empty($request->fee_name) )
            {
                $serviceInfo = ServiceType::find($request->fee_name);
            }

            // Return success response
            return response()->json([
                'message' => 'Fee added successfully',
                'fee' => StringHelper::convertIntegerToFloat($request->amount * $orderFee->quantity) ,
                'total' => StringHelper::convertIntegerToFloat($total) ,
                'serviceName' => !empty($serviceInfo->name) ? $serviceInfo->name : '',
                'id' => $orderFee->id,
                'success' => true,
            ], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add fee. Please try again.',
                'error' => $e->getMessage(),
                'success' => false
            ]);
        }
    }

    public function addSubpoenaNewFee( Request $request )
    {
        try {
            $request->validate([
                'order_id' => 'required',
                'job_id' => 'required',
            ]);

            // Attempt to create a new order fee
            $orderFee = new OrderFee();
            $orderFee->order_id = $request->order_id;
            $orderFee->name = !empty($request->fee_name) ? $request->fee_name : '';
            $orderFee->quantity = !empty($request->fee_quantity) ? intval($request->fee_quantity) : 1;
            $orderFee->zip = !empty($request->fee_zip) ? intval($request->fee_zip) : NULL;
            $orderFee->job_id = $request->job_id;
            $orderFee->paid_by = $request->paid_by;
            $orderFee->for = $request->for;
            $orderFee->to = $request->to;
            $orderFee->person_name = $request->person_name;
            $orderFee->check = $request->check;
            $orderFee->type = $request->type;
            $orderFee->amount = $request->amount;
            $orderFee->save();

            $jobInfo = OrderJobsStatus::with('order_fees', 'order_fees.service_info')->where('job_id', $request->job_id)->first();

            $total = $request->type == OrderFee::TYPE_SERVICE ? $jobInfo->amount : 0;

            foreach ($jobInfo->order_fees->where('type', $request->type) as $key => $fee) {
                $total += ($fee->amount * $fee->quantity);
            }

            $grand_total = 0;
            if ($request->type != OrderFee::TYPE_VENDOR) {
                $quantity = 1;
                if ($request->type == OrderFee::TYPE_SERVICE) {
                    $quantity = $request->fee_quantity;
                }
                $grand_total = $jobInfo->total_service_fees + (($request->amount) * $quantity);
                $orderJobStatusDetails = OrderJobsStatus::where('job_id', $request->job_id)->first();
                $orderJobStatusDetails->total_service_fees = $grand_total;
                $orderJobStatusDetails->save();
            }

            if( !empty($request->fee_name) )
            {
                $serviceInfo = ServiceType::find($request->fee_name);
            }

            // Return success response
            return response()->json([
                'message' => 'Fee added successfully',
                'fee' => StringHelper::convertIntegerToFloat($request->amount * $orderFee->quantity) ,
                'total' => StringHelper::convertIntegerToFloat($total) ,
                'serviceName' => !empty($serviceInfo->name) ? $serviceInfo->name : '',
                'id' => $orderFee->id,
                'grand_total' => $grand_total,
                'success' => true,
            ], 200);
    
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to add fee. Please try again.',
                'error' => $e->getMessage(),
                'success' => false
            ]);
        }
    }

    public function fetch_child_server_status( $id)
    {
        $status = false;
        $statusInfo = ProcessServerStatus::find($id);
        $data = [];

        if ($statusInfo->type == ProcessServerStatus::STATUS_PENDING && $statusInfo->execution_type != ProcessServerStatus::HOLD) {
            $status = true;
            $data = ProcessServerStatus::where('parent_id', $id)->orWhere('parent_id', 0)->get();
        }

        return response()->json([
            'status' => $status,
            'data' => $data,
            'statusInfo' => $statusInfo
        ]);
    }

    public function subpoena_fetch_child_server_status(Request $request, $id){
        
        $status = false;
        $data = [];

        
        $statusInfo = SubpoenaStatus::find($id);

        if ($statusInfo->type == SubpoenaStatus::STATUS_PENDING) {
            $data = SubpoenaStatus::where('parent_id', $id)->get();
            if($data->isNotEmpty()){
                $status = true;
            }
        }

        return response()->json([
            'status' => $status,
            'data' => $data,
            'statusInfo' => $statusInfo
        ]);
    }

    public function addSignaturePos( Request $request )
    {
        $statusInfo = $request->orderStatus;
        $posName = $request->pos_name;


    }

    public function create_order_status( Request $request )
    {
        // Define validation rules
        $validatedData = $request->validate([
            'order_id' => 'required',
            'job_number' => 'required',
            'date' => 'required',
            'time' => 'required',
            'timezone' => 'required',
            'status_id' => 'required',
            'status_name' => 'required',
            'child_status_id' => 'nullable',
            'child_status_name' => 'nullable',
            'related_orders' => 'nullable',
            'note' => 'nullable',
            'status_additional_info' => 'nullable',
            'servee_title' => 'nullable',
            'servee_agent' => 'nullable',
            'servee_race' => 'nullable',
            'servee_age' => 'nullable',
            'servee_gender' => 'nullable',
            'servee_height_feet' => 'nullable',
            'servee_height_inches' => 'nullable',
            'servee_weight' => 'nullable',
            'servee_hair' => 'nullable',
            'servee_other' => 'nullable',
            'servee_mailing_date' => 'nullable',
            'servee_mailing_city' => 'nullable',
            'payment_status' => 'nullable',
            'paid_amount' => 'nullable',
            'witness_public_entity' => 'nullable',
            'public_entity_amount' => 'nullable',
            'service_fee' => 'nullable',
            'california_process_server_status' => 'nullable',
            'penalty_perjury' => 'nullable',
            'sheriff_marshal' => 'nullable',
            'mailed_by' => 'nullable',
            'email_note' => 'nullable',
            'note' => 'nullable',
            'status_by' => 'nullable',
            'status_by_type' => 'nullable',
            'address' => 'nullable',
            'field_attempt' => 'nullable',
            'servee_image' => 'nullable'
        ]);
        $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();

        $statusData = ProcessServerStatus::with('manner_of_service')->find($validatedData['status_id']);
        $orderData = order::find($validatedData['order_id']);

        $completedArr = [];
        $serveeArr = [];
        $serveeInfo = [];
        $orderJobStatusServeeInfo = [];
        $totalInches = (float) $validatedData['servee_height_feet'] * 12 + (float) $validatedData['servee_height_inches'];
        $normalizedFeet = intdiv($totalInches, 12);
        $remainingInches = $totalInches % 12;

        if (!empty($validatedData['servee_image'])) {
            if ($request->hasFile('servee_image')) {
                $file = $request->file('servee_image');
                $extension = $file->getClientOriginalExtension();
                $fileName = time(). '_'. $validatedData['job_number'] .'_' .'photo_attachment'. '.'. $extension;
    
                Storage::disk('s3')->put( 'apmaas/' . $fileName, file_get_contents($file), 'public');

                $serveeInfo['servee_image'] = $fileName;
                $serveeInfo['servee_upload_date'] = date('Y-m-d');
                $serveeInfo['servee_upload_time'] = date('H:i:s');
            }
        }
        
        if ( !empty($validatedData['payment_status']) && $statusData->type == ProcessServerStatus::STATUS_COMPLETED ) {
            $completedArr = [
                'payment_status' => $validatedData['payment_status'],
                'paid_amount' => $validatedData['paid_amount'],
                'witness_public_entity' => $request->witness_public_entity,
                'public_entity_amount' => $validatedData['public_entity_amount'],
                'service_fee' => $validatedData['service_fee'],
                'california_process_server_status' => $validatedData['california_process_server_status'],
                'penalty_perjury' => $validatedData['penalty_perjury'],
                'sheriff_marshal' => $validatedData['sheriff_marshal'],
            ];
        }

        $relatedOrders = [];

        if (!empty($validatedData['related_orders'])) {
            foreach (json_decode($validatedData['related_orders'], true) as $item) {
                if (isset($item['value'])) {
                    $relatedOrders[] = $item['value'];
                }
            }
        }

        if($statusData->type == ProcessServerStatus::STATUS_EXECUTED ){
            $orderJobStatus->server_id = $validatedData['status_by'];
            $orderJobStatus->server_role = $validatedData['status_by_type'];
            $orderJobStatus->save();

            $executedStatus = OrderStatus::with('status')->whereHas('status', function ($query) {
                $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
            })->where('job_number', $validatedData['job_number'])->first();

            if ($executedStatus) {
                $executedStatus->delete();
            }
        }

        if ($statusData->type == ProcessServerStatus::STATUS_PENDING || $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {

            if(!empty($validatedData['servee_mailing_date']) )
            {
                $serveeInfo['servee_mailing_date'] = $validatedData['servee_mailing_date'];
            }
            
            if(!empty($validatedData['servee_mailing_city']) )
            {
                $serveeInfo['servee_mailing_city'] = $validatedData['servee_mailing_city'];
            }
            if(!empty($validatedData['servee_title']) )
            {
                $serveeInfo['servee_title'] = $validatedData['servee_title'];
            }
            if(!empty($validatedData['servee_race']) )
            {
                $serveeInfo['servee_race'] = $validatedData['servee_race'];
            }
            if(!empty($validatedData['servee_age']) )
            {
                $serveeInfo['servee_age'] = $validatedData['servee_age'];
            }
            if(!empty($validatedData['servee_gender']) )
            {
                $serveeInfo['servee_gender'] = $validatedData['servee_gender'];
            }
            if(!empty($normalizedFeet) )
            {
                $serveeInfo['servee_height'] = "$normalizedFeet' $remainingInches\"";
            }
            if(!empty($validatedData['servee_weight']) )
            {
                $serveeInfo['servee_weight'] = $validatedData['servee_weight'];
            }
            if(!empty($validatedData['servee_hair']) )
            {
                $serveeInfo['servee_hair'] = $validatedData['servee_hair'];
            }
            if(!empty($validatedData['servee_other']) )
            {
                $serveeInfo['servee_other'] = $validatedData['servee_other'];
            }
            if ($statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $capacity = ['Association or Partnership','Corporation','Joint Stock Company/Association'];
                $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
    
                if($orderJobStatus && $orderJobStatus->servee && in_array($orderJobStatus->servee->role, $capacity, true)){
                    $serveeInfo['servee_agent'] =  $orderJobStatus->servee->agent;
                }
            }

            $orderJobStatusServeeInfo = $serveeInfo;
            if(!empty($validatedData['address']) )
            {
                $serveeInfo['servee_address'] = $validatedData['address'];
                if ($statusData->execution_type != ProcessServerStatus::PERSONALLY_SERVED) {
                    $orderJobStatusServeeInfo['servee_address'] = $validatedData['address'];
                }
            }

            if(!empty($validatedData['status_by']) )
            {
                $serveeInfo['servee_status_by'] = $validatedData['status_by'];
            }
        }else{
            $serveeInfo = [];
            $orderJobStatusServeeInfo = [];
        }
        
        if ($statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
            if(!empty($validatedData['status_additional_info'])){
                $serveeInfo['servee_person_served'] = $validatedData['status_additional_info'];
                $orderJobStatusServeeInfo['servee_person_served'] = $validatedData['status_additional_info'];
            }
        }


        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $validatedData['order_id'];
        $orderStatus->job_number = $validatedData['job_number'];
        $orderStatus->date = $validatedData['date'];
        $orderStatus->time = $validatedData['time'];
        $orderStatus->timezone = $validatedData['timezone'];
        $orderStatus->address = $validatedData['address'];
        $orderStatus->status_by = $validatedData['status_by'];
        $orderStatus->status_by_type = $validatedData['status_by_type'];
        $orderStatus->additional_info = $validatedData['status_additional_info'];
        $orderStatus->status_id = $validatedData['status_id'];
        $orderStatus->status_name = $validatedData['status_name'];
        $orderStatus->child_status_id = isset($validatedData['child_status_id']) && !empty($validatedData['child_status_id']) ? $validatedData['child_status_id'] : 0;
        $orderStatus->child_status_name	= isset($validatedData['child_status_name']) ? $validatedData['child_status_name'] : null;
        $orderStatus->related_orders = json_encode($relatedOrders);
        $orderStatus->field_attempt = !empty($validatedData['field_attempt']) ? true : false;
        $orderStatus->note = !empty($validatedData['note']) ? true : false;
        $orderStatus->email_note = !empty($validatedData['email_note']) ? true : false;
        $orderStatus->servee_info = json_encode($serveeInfo);
        $orderStatus->save();

        if ($statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();

            $servee_infoOld = json_decode($orderJobStatus->servee_info);
            $oldFileName = isset($servee_infoOld->servee_image) ? $servee_infoOld->servee_image : '';
            if($oldFileName) {
                Storage::disk('s3')->delete('apmaas/' . $oldFileName);
            }
            
            $orderJobStatus->servee_info = json_encode($orderJobStatusServeeInfo);
            if(!empty($orderJobStatus->serve_id)){
                $orderJobStatus->serve_id = $statusData->manner_of_service ? $statusData->manner_of_service->id : null;
            }
            $orderJobStatus->save();
        }

        if ($statusData->execution_type == ProcessServerStatus::HOLD) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $timeFormat = \Carbon\Carbon::createFromFormat('H:i', $validatedData['time'])->format('g:i A');
            $timeFormat = str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], $timeFormat);
            $orderJobStatus->hold_until = $validatedData['date'] . ' '. $timeFormat;
            $orderJobStatus->save();
        }
        
        if ( !empty($completedArr) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->completed_info = json_encode($completedArr);
            $orderJobStatus->save();
        }

        if ( !empty($validatedData['mailed_by']) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->mailed_by = $validatedData['mailed_by'];
            $orderJobStatus->save();
        }

        $childStatusData = [];

        if (!empty($validatedData['child_status_id'])) {
            $childStatusData = ProcessServerStatus::find($validatedData['child_status_id']);
        }

        if (!empty($statusData)) {
            $orderNumbers = $orderData->order_id;
            $relatedOrderString = '';

            foreach ($relatedOrders as $key => $relatedOrder) {
                $orderNumbers .= ', ' . $relatedOrder;
                $relatedOrderString .= $key ? ', ' : '';
                $relatedOrderString .= $relatedOrder;
            }

            $jobInfo = OrderJobsStatus::with([
                'order' => function ($query) {
                    $query->with([
                        'case',
                        'case.attorney_info',
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'servees.documents',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'subpoena_court',
                        'non_ca_courts',
                        'leadParty'
                    ]);
                },
                'settings',
                'server',
                'servee',
                'servee.documents',
            ])->where('job_id', $validatedData['job_number'])->first();

            $serverInfo = $jobInfo->server;
            $serverData = ProcessServer::find($jobInfo->server_id);

            $docStr = '';
            $docs = document::where('order_id', $validatedData['order_id'])->get();
            foreach ($docs as $doc) {
                $docStr .= $doc->d_title . "\n";
            }

            $statusName = '';
            $output = '';
            $statusOptions = '';
            $s3FileName = '';

            if (!empty($validatedData['servee_race']) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Title or Relationship</strong>: " . ($validatedData['servee_title'] ?? "N/A") . "<br>";

                $output .= "<strong>Age</strong>: " . ($validatedData['servee_age'] ?? "N/A") . "<br>" .
                "<strong>Race</strong>: " . ($validatedData['servee_race'] ?? "N/A") . "<br>" .
                "<strong>Gender</strong>: " . ($validatedData['servee_gender'] ?? "N/A") . "<br>" .
                "<strong>Height</strong>: " . "$normalizedFeet' $remainingInches\"";

                $output .= "<br>" .
                "<strong>Weight</strong>: " . ($validatedData['servee_weight'] ?? "N/A") . "<br>" .
                "<strong>Hair</strong>: " . ($validatedData['servee_hair'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            } else if (!empty($validatedData['servee_mailing_city']) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Mailing Date</strong>: " . ($validatedData['servee_mailing_date'] ?? "N/A") . "<br>" .
                "<strong>Mailed From City</strong>: " . ($validatedData['servee_mailing_city'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            }

            if( $statusData->type == ProcessServerStatus::STATUS_COMPLETED && $jobInfo->order->order_type != order::TYPE_PROCESS_SERVING )
            {
                $output = "<strong>Payment Status:</strong> " . (StringHelper::convertKeyToPlainText($validatedData['payment_status']) ?? "N/A") . "<br>";

                if( $validatedData['payment_status'] == 'paid' )
                {
                    $output .= "<strong>Payment Amount:</strong> ". '$' . $validatedData['paid_amount'] . "<br> ";
                }

                $output .= "<strong>Were tendered to the witness's public entity employer as required by Goverment Code section 68097.2:</strong> " . StringHelper::convertKeyToPlainText($request->witness_public_entity) . "<br> " .
                "<strong>The amount tendered was:</strong>: " . '$' . $validatedData['public_entity_amount'] . "<br> " .
                "<strong>Fee For Service:</strong> " . '$' . $validatedData['service_fee'] . "<br> " .
                "<strong>Server Is:</strong> " . $validatedData['california_process_server_status'] . "<br> ";
            }

            switch ($statusData->type) {
                case ProcessServerStatus::STATUS_PENDING:
                    $subject = "Process Service Status Update for" . $orderNumbers . $jobInfo->servee->p_t_serve . $jobInfo->order->case->case_no;
                    $statusName = $statusData->name . '<br>' . ($childStatusData ? $childStatusData->name : '');
                    try {
                        $mail = Mail::send('client.mail.serverStatusUpdate', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobInfo->servee,
                            'data' => $validatedData,
                            'date' => $validatedData['date'],
                            'time' => $validatedData['time'],
                            'docStr' => $docStr,
                            'serverData' => $serverData,
                            'childStatusData' => $childStatusData,
                            'orderNumbers' => $orderNumbers
                        ], function ($message) use ($subject) {
                            $message->to([env('ADMIN_ORDER_EMAIL'), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                        });
                    } catch (Exception $e) {
                        throw $e;
                    }

                    break;
                case ProcessServerStatus::STATUS_EXECUTED:

                    OrderJobsStatus::where('job_id', $validatedData['job_number'])->update(['status' => OrderJobsStatus::STATUS_EXECUTED]);

                    $serverStatuses = ProcessServerStatus::orderBy('type')->where('parent_id', null)->where('type', '!=', ProcessServerStatus::STATUS_EXECUTED)->get();

                    $statusOptions .= '<option value="">Select a Status</option><optgroup label="Pending">';

                    foreach ($serverStatuses as $data) {
                        $statusOptions .= '<option value="' . $data->id . '">' . $data->name . '</option>';
                    }

                    $statusOptions .= '</optgroup>';

                    $subject = "Order Number(s)" . $orderNumbers . "Executed for" . $jobInfo->servee->p_t_serve. $jobInfo->order->case->case_no;
                    $statusName = $statusData->name;
                    $statusName .= !empty($statusData->additional_info) ? ' - ' . $statusData->additional_info : '';
                    try {
                        $mail = Mail::send('client.mail.serverStatusExecuted', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobInfo->servee,
                            'data' => $validatedData,
                            'date' => $validatedData['date'],
                            'time' => $validatedData['time'],
                            'docStr' => $docStr,
                            'serverData' => $serverData,
                            'orderNumbers' => $orderNumbers,
                            'serverInfo' => $output
                        ], function ($message) use ($subject) {
                            $message->to([env('ADMIN_ORDER_EMAIL'), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                        });
                    } catch (Exception $e) {
                        throw $e;
                    }

                    break;

                case ProcessServerStatus::STATUS_COMPLETED :
                    $jobNumber = $validatedData['job_number'];
                    $orderId = $validatedData['order_id'];
                    $order = order::find($orderId);

                    OrderJobsStatus::where('job_id', $jobNumber)->update(['status' => OrderJobsStatus::STATUS_COMPLETED]);

                    $notCompletedOrders = OrderJobsStatus::where('order_id', $orderId)->where('status', '!=', OrderJobsStatus::STATUS_COMPLETED)->get();

                    if (
                        count($notCompletedOrders) < 1
                    ) {
                        $order->status = order::STATUS_COMPLETED;
                        $order->save();
                    }

                    if( $jobInfo->order->order_type == order::TYPE_PROCESS_SERVING )
                    {
                        $docStr = [];
                        foreach ($jobInfo->servee->documents as $key => $doc) {
                            $docStr[] = $doc->d_title;
                        }
                        $docStr = implode(', ', $docStr);

                        $executedStatus = OrderStatus::with('status')->whereHas('status', function ($query) {
                            $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
                        })->where('job_number', $jobInfo->job_id)->first();

                        switch ( $executedStatus->status->execution_type ) {
                            case ProcessServerStatus::POSTED:
                                
                                break;

                            case ProcessServerStatus::PERSONALLY_SERVED:
                                $data = [
                                    'attoryney_name_and_bar' => $jobInfo->order->case->attorney_info->name . ', ' . $jobInfo->order->case->attorney_info->b_id,
                                    'attorney_firm' => $jobInfo->order->case->attorney_info->firm_name,
                                    'attorney_telephone_number' => $jobInfo->order->case->attorney_info->phone,
                                    'attorney_address_1' => $jobInfo->order->case->attorney_info->street_address,
                                    'attorney_for' => $jobInfo->order->leadParty->role,
                                    'short_title_of_case' => $jobInfo->order->case->case_title,
                                    'case_date_af_date' => \Carbon\Carbon::parse($order->hrg_depo)->format('m-d-Y'),
                                    'case_time' => \Carbon\Carbon::parse($order->hrg_depo)->format('h:i A'),
                                    'dep_or_div' => $order->dept_div,
                                    'case_number' => $jobInfo->order->case->case_no,
                                    'served_tenant_with' => $docStr,
                                    'served_tenant_date_af_date' => \Carbon\Carbon::parse($executedStatus->date)->format('m-d-Y'), // Format date as needed
                                    'served_tenant_time' => \Carbon\Carbon::createFromFormat('H:i:s', $executedStatus->time)->format('h:i A'),
                                    'tenant_name' => $executedStatus->additional_info,
                                    'tenant_address' => $jobInfo->address,
                                    'person_who_served_name' => $jobInfo->server->first_name . ' ' . $jobInfo->server->last_name,
                                    'person_who_served_address' => $jobInfo->server->street_address_1   . ', ' . $jobInfo->server->city . ', ' . $jobInfo->server->state . ', ' . $jobInfo->server->zip_code,
                                    'person_who_served_phone_number' => $jobInfo->server->phone,
                                    'service_fees' => 0,
                                    'registered_california_process_server_registration_number' => $jobInfo->server->registration_no,
                                    'registered_california_process_server_county' => $jobInfo->server->registration_county,
                                    'signature' => $jobInfo->server->first_name . ' ' . $jobInfo->server->last_name,
                                    'signature_date' => date('m-d-Y'),
                                ];

                                $s3FileName = $jobInfo->order_number . '_' . time() . '_pos.pdf';

                                $this->fillServingPdf(ProcessServerStatus::PERSONALLY_SERVED, $data, $s3FileName);

                                $document = new document();
                                $document->order_id = $orderId;
                                $document->case_no = $jobInfo->order->case->case_no;
                                $document->type = ProcessServerStatus::PERSONALLY_SERVED;
                                $document->pos = true;
                                $document->s_no = $jobInfo->servee->id;
                                $document->d_title = 'Personally Served POS';
                                $document->document = $s3FileName;
                                $document->save();

                                $scproof = route('downloadDocument', ['documentId' => $document->id]);
                                $admin = admin::where('id', $order->user_id)->first();
                                $invoicelnk = route('downloadInvoice', ['id' => $jobNumber]);

                                $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $jobNumber, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($admin) {
                                    $message->to($admin->email)->subject("Job has been completed");
                                });

                                $mail = Mail::send('client.mail.adminEmail', ['orderid' => $admin->id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) {
                                    $message->to(env('ADMIN_EMAIL'))->subject("A new job has been completed");
                                });

                                $request->session()->flash('success', "Job has been completed Successfully");

                                break;

                            case ProcessServerStatus::SUB_SERVED:
                                
                                break;
                        }
                    } else {
                        $orderFile = OrderFile::where('order_id', $orderId)
                        ->where('servee_id', $jobInfo->servee_id)
                        ->whereNotIn('file_type', [SubpoenaForm::SUBP_030, SubpoenaForm::MC_025])
                        ->first();

                        if( !empty($orderFile) )
                        {
                            $attorney = $jobInfo->order->attorney->attorney_info;
                            $serverInfo = $jobInfo->server;

                            $documentStr = '';

                            foreach ($jobInfo->order->documents as $key => $doc) {
                                $documentStr .= $key >= 1 ? ', ' : '';
                                $documentStr .= $doc->d_title;
                            }

                            $timestamp = strtotime($orderStatus->time);
                            $am_pm = date('A', $timestamp);

                            $data = [
                                'attorney_info' => $attorney->name,
                                'attorney_bar_number' => $attorney->b_id,
                                'attorney_firm_name' => $attorney->firm_name,
                                'attorney_address' => $attorney->street_address,
                                'attorney_telephone' => $attorney->phone,
                                'attorney_email' => $attorney->email,
                                'attorney_for' => ucfirst(strtolower($jobInfo->order->attorney_for)),
                                'superior_court_county' => $jobInfo->order->subpoena_court->county_name,
                                'street_address' => $jobInfo->order->subpoena_court->address,
                                'mailing_address' => $jobInfo->order->subpoena_court->address,
                                'city_and_zipcode' => $jobInfo->order->subpoena_court->city . ', ' . $jobInfo->order->subpoena_court->zip_code,
                                'branch_name' => $jobInfo->order->subpoena_court->courthouse_name,
                                'plaintiff' => $jobInfo->order->plaintiff_name,
                                'defendant' => $jobInfo->order->defendant_name,
                                'case_number' => $jobInfo->order->case->case_no,
                                'documents' => $documentStr,
                                'person_served' => $jobInfo->servee->p_t_serve,
                                'address_served' => json_decode($jobInfo->servee->address, true)[0],
                                'current_date' => date('m-d-Y'),
                                'server_name' => $serverInfo->first_name . ' ' . $serverInfo->last_name,
                                'server_info' => $serverInfo->first_name . ' ' . $serverInfo->last_name . ', ' . $serverInfo->street_address_1 . ', ' . $serverInfo->phone . ', ' . $serverInfo->registration_county . ', ' . $serverInfo->registration_no,
                                'date_of_delivery' => $orderStatus->date,
                                'time_of_delivery' => $orderStatus->time .' '. $am_pm,
                                'witness_public_entity' => $request->witness_public_entity,
                                'public_entity_amount' => $validatedData['public_entity_amount'],
                                'service_fee' => $validatedData['service_fee'],
                                'declare_under_penalty_of_perjury' => $validatedData['penalty_perjury'],
                                'declare_ca_sheriff' => $validatedData['sheriff_marshal'],
                            ];

                            switch ($validatedData['california_process_server_status']) {
                                case 'Not a registered California process server.':
                                    $data['not_ca_registered'] = 'On';

                                    break;
                                case 'A registered California process server.':
                                    $data['ca_registered'] = 'On';

                                    break;
                                case 'An employee or independent contractor of a registered California process server.':
                                    $data['employee_registered_ca_server'] = 'On';

                                    break;
                                case 'Exempt from registration under Business & Professions Code section 22350(b).':
                                    $data['exempt_from_registration'] = 'On';

                                    break;
                            }

                            switch ($validatedData['payment_status']) {
                                case 'paid':
                                    $data['was_paid'] = 'On';
                                    $data['paid_amount'] = $validatedData['paid_amount'];

                                    break;
                                case 'not_paid':
                                    $data['was_not_paid'] = 'On';

                                    break;
                                case 'witness_public_entity':
                                    $data['witness_public_entity'] = 'On';

                                    break;
                            }

                            // Define the S3 file path
                            $s3FileName = $jobInfo->job_id . '_' . time() . '_pos.pdf';

                            $this->fillPdf($orderFile->file_type, $data, $s3FileName);

                            $document = new document();
                            $document->order_id = $orderId;
                            $document->case_no = $jobInfo->order->case->case_no;
                            $document->type = document::DOCUMENT_SUBP_PROOF;
                            $document->pos = true;
                            $document->s_no = $jobInfo->servee->id;
                            $document->d_title = 'Proof of Service';
                            $document->document = $s3FileName;
                            $document->save();

                            $scproof = route('downloadDocument', ['documentId' => $document->id]);
                            $admin = admin::where('id', $order->user_id)->first();
                            $invoicelnk = route('downloadInvoice', ['id' => $jobNumber]);

                            $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $jobNumber, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($admin) {
                                $message->to($admin->email)->subject("Job has been completed");
                            });

                            $mail = Mail::send('client.mail.adminEmail', ['orderid' => $admin->id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) {
                                $message->to(env('ADMIN_EMAIL'))->subject("A new job has been completed");
                            });

                            $request->session()->flash('success', "Job has been completed Successfully");
                        }
                    }

                    break;
            }
        }

        return response()->json([
            'status' => true,
            'data' => $orderStatus,
            'date' => $validatedData['date'] . ' ' . $validatedData['time'],
            'reltedOrders' => $relatedOrderString,
            'note' => !empty($validatedData['note']) ? true : false,
            'email_note' => !empty($validatedData['email_note']) ? true : false,
            'field_attempt' => !empty($validatedData['field_attempt']) ? true : false,
            'statusName' => $statusName,
            'serveeInfo' => $output,
            'statusOptions' => $statusOptions,
            'statusData' => $statusData,
            'pos_name' => $s3FileName,
            'signature_name' => $serverInfo? $serverInfo->signature : '' ,
            'message' => 'Order status added'
        ], 201);
    }

    public function create_order_status_edit(Request $request){
        $rowId = $request->rowId;
        $mergedData = $request->all();
        
        
        $validatedData =  Validator::make($mergedData, [
            'order_id' => 'required',
            'job_number' => 'required',
            'date' => 'required',
            'time' => 'required',
            'timezone' => 'required',
            'status_id' => 'required',
            'status_name' => 'required',
            'child_status_id' => 'nullable',
            'child_status_name' => 'nullable',
            'related_orders' => 'nullable',
            'note' => 'nullable',
            'status_additional_info' => 'nullable',
            'servee_title' => 'nullable',
            'servee_agent' => 'nullable',
            'servee_race' => 'nullable',
            'servee_age' => 'nullable',
            'servee_gender' => 'nullable',
            'servee_height_feet' => 'nullable',
            'servee_height_inches' => 'nullable',
            'servee_weight' => 'nullable',
            'servee_hair' => 'nullable',
            'servee_other' => 'nullable',
            'servee_mailing_date' => 'nullable',
            'servee_mailing_city' => 'nullable',
            'payment_status' => 'nullable',
            'paid_amount' => 'nullable',
            'witness_public_entity' => 'nullable',
            'public_entity_amount' => 'nullable',
            'service_fee' => 'nullable',
            'california_process_server_status' => 'nullable',
            'penalty_perjury' => 'nullable',
            'sheriff_marshal' => 'nullable',
            'mailed_by' => 'nullable',
            'email_note' => 'nullable',
            'note' => 'nullable',
            'status_by' => 'nullable',
            'status_by_type' => 'nullable',
            'address' => 'nullable',
            'field_attempt' => 'nullable',
            'servee_image' => 'nullable'
            ])->validate();       
            
        $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first(); 

        $statusData = ProcessServerStatus::with('manner_of_service')->find($validatedData['status_id']);
        if( $statusData->type == ProcessServerStatus::STATUS_DISPATCHED){
            return response()->json([
                'message' => 'The dispatch status cannot be edited.',
                'error' => 'error',
                'success' => false
            ]);
        }
        $orderData = order::find($validatedData['order_id']);

        $completedArr = [];
        $serveeInfo = [];
        $orderJobStatusServeeInfo = [];
        $totalInches = (float) $validatedData['servee_height_feet'] * 12 + (float) $validatedData['servee_height_inches'];
        $normalizedFeet = intdiv($totalInches, 12);
        $remainingInches = $totalInches % 12;

       
        
        if ( !empty($validatedData['payment_status']) && $statusData->type == ProcessServerStatus::STATUS_COMPLETED ) {
            $completedArr = [
                'payment_status' => $validatedData['payment_status'],
                'paid_amount' => $validatedData['paid_amount'],
                'witness_public_entity' => $request->witness_public_entity,
                'public_entity_amount' => $validatedData['public_entity_amount'],
                'service_fee' => $validatedData['service_fee'],
                'california_process_server_status' => $validatedData['california_process_server_status'],
                'penalty_perjury' => $validatedData['penalty_perjury'],
                'sheriff_marshal' => $validatedData['sheriff_marshal'],
            ];
        }

        $relatedOrders = [];

        if (!empty($validatedData['related_orders'])) {
            foreach (json_decode($validatedData['related_orders'], true) as $item) {
                if (isset($item['value'])) {
                    $relatedOrders[] = $item['value'];
                }
            }
        }

        if($statusData->type == ProcessServerStatus::STATUS_EXECUTED ){
            $orderJobStatus->server_id = $validatedData['status_by'];
            $orderJobStatus->server_role = $validatedData['status_by_type'];
            $orderJobStatus->save();
            $executedStatus = OrderStatus::with('status')->whereHas('status', function ($query) {
                $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
            })->where('job_number', $validatedData['job_number'])->first();

            if ($executedStatus && $executedStatus->id != $rowId) {
                $exeServeeInfo = json_decode($executedStatus->servee_info, true);
                $exeServeeImg = isset($exeServeeInfo['servee_image']) ? $exeServeeInfo['servee_image'] : '';
                if($exeServeeImg) {
                    Storage::disk('s3')->delete('apmaas/' . $exeServeeImg);
                }
                $executedStatus->delete();
            }
        }

        if ($statusData->type == ProcessServerStatus::STATUS_PENDING || $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {

            if(!empty($validatedData['servee_mailing_date']) )
            {
                $serveeInfo['servee_mailing_date'] = $validatedData['servee_mailing_date'];
            }
            
            if(!empty($validatedData['servee_mailing_city']) )
            {
                $serveeInfo['servee_mailing_city'] = $validatedData['servee_mailing_city'];
            }
            if(!empty($validatedData['servee_title']) )
            {
                $serveeInfo['servee_title'] = $validatedData['servee_title'];
            }
            if(!empty($validatedData['servee_race']) )
            {
                $serveeInfo['servee_race'] = $validatedData['servee_race'];
            }
            if(!empty($validatedData['servee_age']) )
            {
                $serveeInfo['servee_age'] = $validatedData['servee_age'];
            }
            if(!empty($validatedData['servee_gender']) )
            {
                $serveeInfo['servee_gender'] = $validatedData['servee_gender'];
            }
            if(!empty($normalizedFeet) )
            {
                $serveeInfo['servee_height'] = "$normalizedFeet' $remainingInches\"";
            }
            if(!empty($validatedData['servee_weight']) )
            {
                $serveeInfo['servee_weight'] = $validatedData['servee_weight'];
            }
            if(!empty($validatedData['servee_hair']) )
            {
                $serveeInfo['servee_hair'] = $validatedData['servee_hair'];
            }
            if(!empty($validatedData['servee_other']) )
            {
                $serveeInfo['servee_other'] = $validatedData['servee_other'];
            }
            if ($statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $capacity = ['Association or Partnership','Corporation','Joint Stock Company/Association'];
                $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
    
                if($orderJobStatus && $orderJobStatus->servee && in_array($orderJobStatus->servee->role, $capacity, true)){
                    $serveeInfo['servee_agent'] =  $orderJobStatus->servee->agent;
                }
            }
            
            $orderJobStatusServeeInfo = $serveeInfo;
            if(!empty($validatedData['address']) )
            {
                $serveeInfo['servee_address'] = $validatedData['address'];
                if ($statusData->execution_type != ProcessServerStatus::PERSONALLY_SERVED) {
                    $orderJobStatusServeeInfo['servee_address'] = $validatedData['address'];
                }
            }
            if(!empty($validatedData['status_by']) )
            {
                $serveeInfo['servee_status_by'] = $validatedData['status_by'];
            }
        }

        if ($statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
            if(!empty($validatedData['status_additional_info'])){
                $serveeInfo['servee_person_served'] = $validatedData['status_additional_info'];
                $orderJobStatusServeeInfo['servee_person_served'] = $validatedData['status_additional_info'];
            }
            $orderJobStatus->server_id = $validatedData['status_by'];
            $orderJobStatus->save();
        }

        
        $orderStatus = OrderStatus::where('id', $rowId)->first();
        $oldStatusId = $orderStatus->status_id;
        $oldOrderServeeInfo = json_decode($orderStatus->servee_info, true);
        $orderStatus->order_id = $validatedData['order_id'];
        $orderStatus->job_number = $validatedData['job_number'];
        $orderStatus->date = $validatedData['date'];
        $orderStatus->time = $validatedData['time'];
        $orderStatus->timezone = $validatedData['timezone'];
        $orderStatus->address = $validatedData['address'];
        $orderStatus->status_by = $validatedData['status_by'];
        $orderStatus->status_by_type = $validatedData['status_by_type'];
        $orderStatus->additional_info = $validatedData['status_additional_info'];
        $orderStatus->status_id = $validatedData['status_id'];
        $orderStatus->status_name = $validatedData['status_name'];
        $orderStatus->child_status_id = isset($validatedData['child_status_id']) && !empty($validatedData['child_status_id']) ? $validatedData['child_status_id'] : 0;
        $orderStatus->child_status_name	= isset($validatedData['child_status_name']) ? $validatedData['child_status_name'] : null;
        $orderStatus->related_orders = json_encode($relatedOrders);
        $orderStatus->field_attempt = !empty($validatedData['field_attempt']) ? true : false;
        $orderStatus->note = !empty($validatedData['note']) ? true : false;
        $orderStatus->email_note = !empty($validatedData['email_note']) ? true : false;
        $orderStatus->save();
        
        $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();

        $oldOrderFileName = isset($oldOrderServeeInfo['servee_image']) ? $oldOrderServeeInfo['servee_image'] : '';
        $oldOrderDate = isset($oldOrderServeeInfo['servee_upload_date']) ? $oldOrderServeeInfo['servee_upload_date'] : '';
        $oldOrderTime = isset($oldOrderServeeInfo['servee_upload_time']) ? $oldOrderServeeInfo['servee_upload_time'] : '';

        if (!empty($validatedData['servee_image'])) {
            if ($request->hasFile('servee_image')) {
                $file = $request->file('servee_image');
                $extension = $file->getClientOriginalExtension();
                $fileName = time(). '_'. $validatedData['job_number'] .'_' .'photo_attachment'. '.'. $extension;
    
                Storage::disk('s3')->put( 'apmaas/' . $fileName, file_get_contents($file), 'public');

                $serveeInfo['servee_image'] = $fileName;
                $serveeInfo['servee_upload_date'] = date('Y-m-d');
                $serveeInfo['servee_upload_time'] = date('H:i:s');

                $orderJobStatusServeeInfo['servee_image'] = $fileName;
                $orderJobStatusServeeInfo['servee_upload_date'] = date('Y-m-d');
                $orderJobStatusServeeInfo['servee_upload_time'] = date('H:i:s');
                
                if($oldOrderFileName) {
                    Storage::disk('s3')->delete('apmaas/' . $oldOrderFileName);
                }
            }
        }else{
            if ($oldStatusId == $validatedData['status_id'] ) {
                if($oldOrderFileName){
                    $serveeInfo['servee_image'] = $oldOrderFileName;
                    $orderJobStatusServeeInfo['servee_image'] = $oldOrderFileName;
                }
                if($oldOrderDate){
                    $serveeInfo['servee_upload_date'] = $oldOrderDate;
                    $orderJobStatusServeeInfo['servee_upload_date'] = $oldOrderDate;
                }
                if($oldOrderTime){
                    $serveeInfo['servee_upload_time'] = $oldOrderTime;
                    $orderJobStatusServeeInfo['servee_upload_time'] = $oldOrderTime;
                }
            }else{
                if($oldOrderFileName) {
                    Storage::disk('s3')->delete('apmaas/' . $oldOrderFileName);
                }
            }
        }

        if ( $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
            $orderJobStatus->servee_info = json_encode($orderJobStatusServeeInfo);
            if(!empty($orderJobStatus->serve_id)){
                $orderJobStatus->serve_id = $statusData->manner_of_service ? $statusData->manner_of_service->id : null;
            }
            $orderJobStatus->save();
        }

        if ($statusData->execution_type == ProcessServerStatus::HOLD) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $timeFormat = \Carbon\Carbon::createFromFormat('H:i', $validatedData['time'])->format('g:i A');
            $timeFormat = str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], $timeFormat);
            $orderJobStatus->hold_until = $validatedData['date'] . ' '. $timeFormat;
            $orderJobStatus->save();
        }

        $orderStatus = OrderStatus::where('id', $rowId)->first();
        $orderStatus->servee_info = json_encode($serveeInfo);
        $orderStatus->save();
       
        
        if ( !empty($completedArr) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->completed_info = json_encode($completedArr);
            $orderJobStatus->save();
        }

        if ( !empty($validatedData['mailed_by']) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->mailed_by = $validatedData['mailed_by'];
            $orderJobStatus->save();
        }

        $childStatusData = [];

        if (!empty($validatedData['child_status_id'])) {
            $childStatusData = ProcessServerStatus::find($validatedData['child_status_id']);
        }

        if (!empty($statusData)) {
            $orderNumbers = $orderData->order_id;
            $relatedOrderString = '';

            foreach ($relatedOrders as $key => $relatedOrder) {
                $orderNumbers .= ', ' . $relatedOrder;
                $relatedOrderString .= $key ? ', ' : '';
                $relatedOrderString .= $relatedOrder;
            }

            $jobInfo = OrderJobsStatus::with([
                'order' => function ($query) {
                    $query->with([
                        'case',
                        'case.attorney_info',
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'servees.documents',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'subpoena_court',
                        'non_ca_courts',
                        'leadParty'
                    ]);
                },
                'settings',
                'server',
                'servee',
                'servee.documents',
            ])->where('job_id', $validatedData['job_number'])->first();

            $serverInfo = $jobInfo->server;
            $serverData = ProcessServer::find($jobInfo->server_id);

            $docStr = '';
            $docs = document::where('order_id', $validatedData['order_id'])->get();
            foreach ($docs as $doc) {
                $docStr .= $doc->d_title . "\n";
            }

            $statusName = '';
            $output = '';
            $statusOptions = '';
            $s3FileName = '';

            if (!empty($validatedData['servee_race']) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Title or Relationship</strong>: " . ($validatedData['servee_title'] ?? "N/A") . "<br>";

                $output .= "<strong>Age</strong>: " . ($validatedData['servee_age'] ?? "N/A") . "<br>" .
                "<strong>Race</strong>: " . ($validatedData['servee_race'] ?? "N/A") . "<br>" .
                "<strong>Gender</strong>: " . ($validatedData['servee_gender'] ?? "N/A") . "<br>" .
                "<strong>Height</strong>: " . "$normalizedFeet' $remainingInches\"";

                $output .= "<br>" .
                "<strong>Weight</strong>: " . ($validatedData['servee_weight'] ?? "N/A") . "<br>" .
                "<strong>Hair</strong>: " . ($validatedData['servee_hair'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            } else if (!empty($validatedData['servee_mailing_city']) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Mailing Date</strong>: " . ($validatedData['servee_mailing_date'] ?? "N/A") . "<br>" .
                "<strong>Mailed From City</strong>: " . ($validatedData['servee_mailing_city'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            }

            if( $statusData->type == ProcessServerStatus::STATUS_COMPLETED && $jobInfo->order->order_type != order::TYPE_PROCESS_SERVING )
            {
                $output = "<strong>Payment Status:</strong> " . (StringHelper::convertKeyToPlainText($validatedData['payment_status']) ?? "N/A") . "<br>";

                if( $validatedData['payment_status'] == 'paid' )
                {
                    $output .= "<strong>Payment Amount:</strong> ". '$' . $validatedData['paid_amount'] . "<br> ";
                }

                $output .= "<strong>Were tendered to the witness's public entity employer as required by Goverment Code section 68097.2:</strong> " . StringHelper::convertKeyToPlainText($request->witness_public_entity) . "<br> " .
                "<strong>The amount tendered was:</strong>: " . '$' . $validatedData['public_entity_amount'] . "<br> " .
                "<strong>Fee For Service:</strong> " . '$' . $validatedData['service_fee'] . "<br> " .
                "<strong>Server Is:</strong> " . $validatedData['california_process_server_status'] . "<br> ";
            }

            switch ($statusData->type) {
                case ProcessServerStatus::STATUS_PENDING:
                    $subject = "Process Service Status Update for" . $orderNumbers. $jobInfo->servee->p_t_serve. $jobInfo->order->case->case_no;
                    $statusName = $statusData->name . '<br>' . ($childStatusData ? $childStatusData->name : '');
                    try {
                        $mail = Mail::send('client.mail.serverStatusUpdate', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobInfo->servee,
                            'data' => $validatedData,
                            'date' => $validatedData['date'],
                            'time' => $validatedData['time'],
                            'docStr' => $docStr,
                            'serverData' => $serverData,
                            'childStatusData' => $childStatusData,
                            'orderNumbers' => $orderNumbers
                        ], function ($message) use ($subject) {
                            $message->to([env('ADMIN_ORDER_EMAIL'), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                        });
                    } catch (Exception $e) {
                        throw $e;
                    }

                    break;
                case ProcessServerStatus::STATUS_EXECUTED:

                    OrderJobsStatus::where('job_id', $validatedData['job_number'])->update(['status' => OrderJobsStatus::STATUS_EXECUTED]);

                    $serverStatuses = ProcessServerStatus::orderBy('type')->where('parent_id', null)->where('type', '!=', ProcessServerStatus::STATUS_EXECUTED)->get();

                    $statusOptions .= '<option value="">Select a Status</option><optgroup label="Pending">';

                    foreach ($serverStatuses as $data) {
                        $statusOptions .= '<option value="' . $data->id . '">' . $data->name . '</option>';
                    }

                    $statusOptions .= '</optgroup>';

                    $subject = "Order Number(s)" . $orderNumbers . "Executed for" . $jobInfo->servee->p_t_serve . $jobInfo->order->case->case_no;
                    $statusName = $statusData->name;
                    $statusName .= !empty($statusData->additional_info) ? ' - ' . $statusData->additional_info : '';
                    try {
                        $mail = Mail::send('client.mail.serverStatusExecuted', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobInfo->servee,
                            'data' => $validatedData,
                            'date' => $validatedData['date'],
                            'time' => $validatedData['time'],
                            'docStr' => $docStr,
                            'serverData' => $serverData,
                            'orderNumbers' => $orderNumbers,
                            'serverInfo' => $output
                        ], function ($message) use ($subject) {
                            $message->to([env('ADMIN_ORDER_EMAIL'), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                        });
                    } catch (Exception $e) {
                        throw $e;
                    }

                    break;

                case ProcessServerStatus::STATUS_COMPLETED :
                    $jobNumber = $validatedData['job_number'];
                    $orderId = $validatedData['order_id'];
                    $order = order::find($orderId);

                    OrderJobsStatus::where('job_id', $jobNumber)->update(['status' => OrderJobsStatus::STATUS_COMPLETED]);

                    $notCompletedOrders = OrderJobsStatus::where('order_id', $orderId)->where('status', '!=', OrderJobsStatus::STATUS_COMPLETED)->get();

                    if (
                        count($notCompletedOrders) < 1
                    ) {
                        $order->status = order::STATUS_COMPLETED;
                        $order->save();
                    }

                    if( $jobInfo->order->order_type == order::TYPE_PROCESS_SERVING )
                    {
                        $docStr = [];
                        foreach ($jobInfo->servee->documents as $key => $doc) {
                            $docStr[] = $doc->d_title;
                        }
                        $docStr = implode(', ', $docStr);

                        $executedStatus = OrderStatus::with('status')->whereHas('status', function ($query) {
                            $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
                        })->where('job_number', $jobInfo->job_id)->first();

                        switch ( $executedStatus->status->execution_type ) {
                            case ProcessServerStatus::POSTED:
                                
                                break;

                            case ProcessServerStatus::PERSONALLY_SERVED:
                                $data = [
                                    'attoryney_name_and_bar' => $jobInfo->order->case->attorney_info->name . ', ' . $jobInfo->order->case->attorney_info->b_id,
                                    'attorney_firm' => $jobInfo->order->case->attorney_info->firm_name,
                                    'attorney_telephone_number' => $jobInfo->order->case->attorney_info->phone,
                                    'attorney_address_1' => $jobInfo->order->case->attorney_info->street_address,
                                    'attorney_for' => $jobInfo->order->leadParty->role,
                                    'short_title_of_case' => $jobInfo->order->case->case_title,
                                    'case_date_af_date' => \Carbon\Carbon::parse($order->hrg_depo)->format('m-d-Y'),
                                    'case_time' => \Carbon\Carbon::parse($order->hrg_depo)->format('h:i A'),
                                    'dep_or_div' => $order->dept_div,
                                    'case_number' => $jobInfo->order->case->case_no,
                                    'served_tenant_with' => $docStr,
                                    'served_tenant_date_af_date' => \Carbon\Carbon::parse($executedStatus->date)->format('m-d-Y'), // Format date as needed
                                    'served_tenant_time' => \Carbon\Carbon::createFromFormat('H:i:s', $executedStatus->time)->format('h:i A'),
                                    'tenant_name' => $executedStatus->additional_info,
                                    'tenant_address' => $jobInfo->address,
                                    'person_who_served_name' => $jobInfo->server->first_name . ' ' . $jobInfo->server->last_name,
                                    'person_who_served_address' => $jobInfo->server->street_address_1   . ', ' . $jobInfo->server->city . ', ' . $jobInfo->server->state . ', ' . $jobInfo->server->zip_code,
                                    'person_who_served_phone_number' => $jobInfo->server->phone,
                                    'service_fees' => 0,
                                    'registered_california_process_server_registration_number' => $jobInfo->server->registration_no,
                                    'registered_california_process_server_county' => $jobInfo->server->registration_county,
                                    'signature' => $jobInfo->server->first_name . ' ' . $jobInfo->server->last_name,
                                    'signature_date' => date('m-d-Y'),
                                ];

                                $s3FileName = $jobInfo->order_number . '_' . time() . '_pos.pdf';

                                $this->fillServingPdf(ProcessServerStatus::PERSONALLY_SERVED, $data, $s3FileName);

                                $document = document::where('order_id', $orderId)->first();
                                $document->order_id = $orderId;
                                $document->case_no = $jobInfo->order->case->case_no;
                                $document->type = ProcessServerStatus::PERSONALLY_SERVED;
                                $document->pos = true;
                                $document->s_no = $jobInfo->servee->id;
                                $document->d_title = 'Personally Served POS';
                                $document->document = $s3FileName;
                                $document->save();

                                $scproof = route('downloadDocument', ['documentId' => $document->id]);
                                $admin = admin::where('id', $order->user_id)->first();
                                $invoicelnk = route('downloadInvoice', ['id' => $jobNumber]);

                                $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $jobNumber, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($admin) {
                                    $message->to($admin->email)->subject("Job has been completed");
                                });

                                $mail = Mail::send('client.mail.adminEmail', ['orderid' => $admin->id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) {
                                    $message->to(env('ADMIN_EMAIL'))->subject("A new job has been completed");
                                });

                                $request->session()->flash('success', "Job has been completed Successfully");

                                break;

                            case ProcessServerStatus::SUB_SERVED:
                                
                                break;
                        }
                    } else {
                        $orderFile = OrderFile::where('order_id', $orderId)
                        ->where('servee_id', $jobInfo->servee_id)
                        ->whereNotIn('file_type', [SubpoenaForm::SUBP_030, SubpoenaForm::MC_025])
                        ->first();

                        if( !empty($orderFile) )
                        {
                            $attorney = $jobInfo->order->attorney->attorney_info;
                            $serverInfo = $jobInfo->server;

                            $documentStr = '';

                            foreach ($jobInfo->order->documents as $key => $doc) {
                                $documentStr .= $key >= 1 ? ', ' : '';
                                $documentStr .= $doc->d_title;
                            }

                            $timestamp = strtotime($orderStatus->time);
                            $am_pm = date('A', $timestamp);

                            $data = [
                                'attorney_info' => $attorney->name,
                                'attorney_bar_number' => $attorney->b_id,
                                'attorney_firm_name' => $attorney->firm_name,
                                'attorney_address' => $attorney->street_address,
                                'attorney_telephone' => $attorney->phone,
                                'attorney_email' => $attorney->email,
                                'attorney_for' => ucfirst(strtolower($jobInfo->order->attorney_for)),
                                'superior_court_county' => $jobInfo->order->subpoena_court->county_name,
                                'street_address' => $jobInfo->order->subpoena_court->address,
                                'mailing_address' => $jobInfo->order->subpoena_court->address,
                                'city_and_zipcode' => $jobInfo->order->subpoena_court->city . ', ' . $jobInfo->order->subpoena_court->zip_code,
                                'branch_name' => $jobInfo->order->subpoena_court->courthouse_name,
                                'plaintiff' => $jobInfo->order->plaintiff_name,
                                'defendant' => $jobInfo->order->defendant_name,
                                'case_number' => $jobInfo->order->case->case_no,
                                'documents' => $documentStr,
                                'person_served' => $jobInfo->servee->p_t_serve,
                                'address_served' => json_decode($jobInfo->servee->address, true)[0],
                                'current_date' => date('m-d-Y'),
                                'server_name' => $serverInfo->first_name . ' ' . $serverInfo->last_name,
                                'server_info' => $serverInfo->first_name . ' ' . $serverInfo->last_name . ', ' . $serverInfo->street_address_1 . ', ' . $serverInfo->phone . ', ' . $serverInfo->registration_county . ', ' . $serverInfo->registration_no,
                                'date_of_delivery' => $orderStatus->date,
                                'time_of_delivery' => $orderStatus->time .' '. $am_pm,
                                'witness_public_entity' => $request->witness_public_entity,
                                'public_entity_amount' => $validatedData['public_entity_amount'],
                                'service_fee' => $validatedData['service_fee'],
                                'declare_under_penalty_of_perjury' => $validatedData['penalty_perjury'],
                                'declare_ca_sheriff' => $validatedData['sheriff_marshal'],
                            ];

                            switch ($validatedData['california_process_server_status']) {
                                case 'Not a registered California process server.':
                                    $data['not_ca_registered'] = 'On';

                                    break;
                                case 'A registered California process server.':
                                    $data['ca_registered'] = 'On';

                                    break;
                                case 'An employee or independent contractor of a registered California process server.':
                                    $data['employee_registered_ca_server'] = 'On';

                                    break;
                                case 'Exempt from registration under Business & Professions Code section 22350(b).':
                                    $data['exempt_from_registration'] = 'On';

                                    break;
                            }

                            switch ($validatedData['payment_status']) {
                                case 'paid':
                                    $data['was_paid'] = 'On';
                                    $data['paid_amount'] = $validatedData['paid_amount'];

                                    break;
                                case 'not_paid':
                                    $data['was_not_paid'] = 'On';

                                    break;
                                case 'witness_public_entity':
                                    $data['witness_public_entity'] = 'On';

                                    break;
                            }

                            // Define the S3 file path
                            $s3FileName = $jobInfo->job_id . '_' . time() . '_pos.pdf';

                            $this->fillPdf($orderFile->file_type, $data, $s3FileName);

                            $document = document::where('order_id', $orderId)->first();
                            $document->order_id = $orderId;
                            $document->case_no = $jobInfo->order->case->case_no;
                            $document->type = document::DOCUMENT_SUBP_PROOF;
                            $document->pos = true;
                            $document->s_no = $jobInfo->servee->id;
                            $document->d_title = 'Proof of Service';
                            $document->document = $s3FileName;
                            $document->save();

                            $scproof = route('downloadDocument', ['documentId' => $document->id]);
                            $admin = admin::where('id', $order->user_id)->first();
                            $invoicelnk = route('downloadInvoice', ['id' => $jobNumber]);

                            $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $jobNumber, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($admin) {
                                $message->to($admin->email)->subject("Job has been completed");
                            });

                            $mail = Mail::send('client.mail.adminEmail', ['orderid' => $admin->id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) {
                                $message->to(env('ADMIN_EMAIL'))->subject("A new job has been completed");
                            });

                            $request->session()->flash('success', "Job has been completed Successfully");
                        }
                    }

                    break;
            }
        }

        return response()->json([
            'status' => true,
            'data' => $orderStatus,
            'date' => $validatedData['date'] . ' ' . $validatedData['time'],
            'reltedOrders' => $relatedOrderString,
            'note' => !empty($validatedData['note']) ? true : false,
            'email_note' => !empty($validatedData['email_note']) ? true : false,
            'field_attempt' => !empty($validatedData['field_attempt']) ? true : false,
            'statusName' => $statusName,
            'serveeInfo' => $output,
            'statusOptions' => $statusOptions,
            'statusData' => $statusData,
            'pos_name' => $s3FileName,
            'signature_name' => $serverInfo? $serverInfo->signature : '' ,
            'message' => 'Order status updated'
        ], 201);
    }

    public function create_subpoena_order_status(Request $request){
        // Define validation rules
        $validatedData = $request->validate([
            'order_id' => 'required',
            'job_number' => 'required',
            'date' => 'required',
            'time' => 'required',
            'timezone' => 'required',
            'status_id' => 'required',
            'status_name' => 'required',
            'child_status_id' => 'nullable',
            'child_status_name' => 'nullable',
            'related_orders' => 'nullable',
            'note' => 'nullable',
            'status_additional_info' => 'nullable',
            'servee_title' => 'nullable',
            'servee_agent' => 'nullable',
            'servee_race' => 'nullable',
            'servee_age' => 'nullable',
            'servee_gender' => 'nullable',
            'servee_height_feet' => 'nullable',
            'servee_height_inches' => 'nullable',
            'servee_weight' => 'nullable',
            'servee_hair' => 'nullable',
            'servee_other' => 'nullable',
            'servee_mailing_date' => 'nullable',
            'servee_mailing_city' => 'nullable',
            'payment_status' => 'nullable',
            'paid_amount' => 'nullable',
            'witness_public_entity' => 'nullable',
            'public_entity_amount' => 'nullable',
            'service_fee' => 'nullable',
            'california_process_server_status' => 'nullable',
            'penalty_perjury' => 'nullable',
            'sheriff_marshal' => 'nullable',
            'mailed_by' => 'nullable',
            'email_note' => 'nullable',
            'note' => 'nullable',
            'status_by' => 'nullable',
            'status_by_type' => 'nullable',
            'address' => 'nullable',
            'field_attempt' => 'nullable',
            'servee_image' => 'nullable'
        ]);

        $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
        $statusData = SubpoenaStatus::find($validatedData['status_id']);
        $orderData = order::find($validatedData['order_id']);

        if($statusData->type == SubpoenaStatus::STATUS_PENDING &&
            $statusData->execution_type == SubpoenaStatus::ISSUED_BY_COURT_CLERK &&  
            empty($orderJobStatus->court_dispatch_vendor_id)) 
        {
            return response()->json([
                'error' => 'error',
                'success' => false,
                'message' => 'Order was not Dispatched from the court dispatch tab'
            ], 422);
        }

        if (in_array($statusData->execution_type, [SubpoenaStatus::REJECTED_BY_COURT_CLERK, SubpoenaStatus::ISSUED_BY_COURT_CLERK])) {
            foreach ([SubpoenaStatus::ISSUED_BY_COURT_CLERK, SubpoenaStatus::REJECTED_BY_COURT_CLERK] as $type) {
                $status = OrderStatus::with('subpoena_status')->where('job_number', $validatedData['job_number'])
                    ->whereHas('subpoena_status', fn($q) => $q->where('execution_type', $type))->first();

                if ($status) {
                    $img = json_decode($status->servee_info, true);
                    if (!empty($img['servee_image'])) {
                        Storage::disk('s3')->delete('apmaas/' . $img['servee_image']);
                    }
                    $status->delete();
                }
            }
        }
        $completedArr = [];
        $serveeArr = [];
        $serveeInfo = [];
        $orderJobStatusServeeInfo = [];
        $totalInches = (float) $validatedData['servee_height_feet'] * 12 + (float) $validatedData['servee_height_inches'];
        $normalizedFeet = intdiv($totalInches, 12);
        $remainingInches = $totalInches % 12;

        if (in_array($statusData->type, [SubpoenaStatus::STATUS_EXECUTED, SubpoenaStatus::STATUS_CLOSED])) {
           
            $proofTypeId = $orderJobStatus['proof_type_id'] ?? null;
            $proofTypeMissing = empty($proofTypeId);

            if ($proofTypeMissing) {
                return response()->json([
                    'error' => 'error',
                    'success' => false,
                    'message' => 'Please select a Proof Type'
                ], 422);
            }

            if($request->tab == Document::COURT_DISPATCH && empty($orderJobStatus->court_dispatch_vendor_id) 
                && empty($orderJobStatus->court_dispatch_vendor_role)){
                    return response()->json([
                        'error' => 'error',
                        'success' => false,
                        'message' => 'Order was not Dispatched from the court dispatch tab'
                    ], 422);
            }

            if($request->tab == Document::SERVICE_DISPATCH && empty($orderJobStatus->vendor_id) 
                && empty($orderJobStatus->vendor_role)){
                    return response()->json([
                        'error' => 'error',
                        'success' => false,
                        'message' => 'Order was not Dispatched from the service dispatch tab'
                    ], 422);
            }

            if(empty($orderJobStatus->vendor_id) || empty($orderJobStatus->court_dispatch_vendor_id)){
                return response()->json([
                    'error' => 'error',
                    'success' => false,
                    'message' => 'The order was not dispatched from either the court dispatch tab or the service dispatch tab.'
                ], 422);
            }
        }

        if (!empty($validatedData['servee_image'])) {
            if ($request->hasFile('servee_image')) {
                $file = $request->file('servee_image');
                $extension = $file->getClientOriginalExtension();
                $fileName = time(). '_'. $validatedData['job_number'] .'_' .'photo_attachment'. '.'. $extension;
    
                Storage::disk('s3')->put( 'apmaas/' . $fileName, file_get_contents($file), 'public');

                $serveeInfo['servee_image'] = $fileName;
                $serveeInfo['servee_upload_date'] = date('Y-m-d');
                $serveeInfo['servee_upload_time'] = date('H:i:s');
            }
        }
        
        if ( !empty($validatedData['payment_status']) && $statusData->type == SubpoenaStatus::STATUS_COMPLETED ) {
            $completedArr = [
                'payment_status' => $validatedData['payment_status'],
                'paid_amount' => $validatedData['paid_amount'],
                'witness_public_entity' => $request->witness_public_entity,
                'public_entity_amount' => $validatedData['public_entity_amount'],
                'service_fee' => $validatedData['service_fee'],
                'california_process_server_status' => $validatedData['california_process_server_status'],
                'penalty_perjury' => $validatedData['penalty_perjury'],
                'sheriff_marshal' => $validatedData['sheriff_marshal'],
            ];
        }

        $relatedOrders = [];

        if (!empty($validatedData['related_orders'])) {
            foreach (json_decode($validatedData['related_orders'], true) as $item) {
                if (isset($item['value'])) {
                    $relatedOrders[] = $item['value'];
                }
            }
        }

        if($statusData->type == SubpoenaStatus::STATUS_EXECUTED ){
            $orderJobStatus->server_id = $validatedData['status_by'];
            $orderJobStatus->server_role = $validatedData['status_by_type'];
            $orderJobStatus->save();

            $executedStatus = OrderStatus::with('subpoena_status')->whereHas('subpoena_status', function ($query) {
                $query->where('type', SubpoenaStatus::STATUS_EXECUTED);
            })->where('job_number', $validatedData['job_number'])->first();

            if ($executedStatus) {
                $executedStatus->delete();
            }
        }

        if ($statusData->type == SubpoenaStatus::STATUS_PENDING || $statusData->type == SubpoenaStatus::STATUS_EXECUTED) {

            if(!empty($validatedData['servee_mailing_date']) )
            {
                $serveeInfo['servee_mailing_date'] = $validatedData['servee_mailing_date'];
            }
            
            if(!empty($validatedData['servee_mailing_city']) )
            {
                $serveeInfo['servee_mailing_city'] = $validatedData['servee_mailing_city'];
            }
            if(!empty($validatedData['servee_title']) )
            {
                $serveeInfo['servee_title'] = $validatedData['servee_title'];
            }
            if(!empty($validatedData['servee_agent']) )
            {
                $serveeInfo['servee_agent'] = $validatedData['servee_agent'];
            }
            if(!empty($validatedData['servee_race']) )
            {
                $serveeInfo['servee_race'] = $validatedData['servee_race'];
            }
            if(!empty($validatedData['servee_age']) )
            {
                $serveeInfo['servee_age'] = $validatedData['servee_age'];
            }
            if(!empty($validatedData['servee_gender']) )
            {
                $serveeInfo['servee_gender'] = $validatedData['servee_gender'];
            }
            if(!empty($normalizedFeet) )
            {
                $serveeInfo['servee_height'] = "$normalizedFeet' $remainingInches\"";
            }
            if(!empty($validatedData['servee_weight']) )
            {
                $serveeInfo['servee_weight'] = $validatedData['servee_weight'];
            }
            if(!empty($validatedData['servee_hair']) )
            {
                $serveeInfo['servee_hair'] = $validatedData['servee_hair'];
            }
            if(!empty($validatedData['servee_other']) )
            {
                $serveeInfo['servee_other'] = $validatedData['servee_other'];
            }
            if(!empty($validatedData['address']) )
            {
                $serveeInfo['servee_address'] = $validatedData['address'];
            }

            if(!empty($validatedData['status_by']) )
            {
                $serveeInfo['servee_status_by'] = $validatedData['status_by'];
            }

            if ($statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
                $serveeInfo['servee_agent'] =  $orderJobStatus->servee->agent;
            }

            $orderJobStatusServeeInfo = $serveeInfo;
            if(!empty($validatedData['address']) )
            {
                $serveeInfo['servee_address'] = $validatedData['address'];
                if ($statusData->execution_type != ProcessServerStatus::PERSONALLY_SERVED) {
                    $orderJobStatusServeeInfo['servee_address'] = $validatedData['address'];
                }
            }
        }else{
            $serveeInfo = [];
            $orderJobStatusServeeInfo = [];
        }

        if ($statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
            if(!empty($validatedData['status_additional_info'])){
                $serveeInfo['servee_person_served'] = $validatedData['status_additional_info'];
                $orderJobStatusServeeInfo['servee_person_served'] = $validatedData['status_additional_info'];
            }
        }

        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $validatedData['order_id'];
        $orderStatus->job_number = $validatedData['job_number'];
        $orderStatus->date = $validatedData['date'];
        $orderStatus->time = $validatedData['time'];
        $orderStatus->timezone = $validatedData['timezone'];
        $orderStatus->address = $validatedData['address'];
        $orderStatus->status_by = $validatedData['status_by'];
        $orderStatus->status_by_type = $validatedData['status_by_type'];
        $orderStatus->additional_info = $validatedData['status_additional_info'];
        $orderStatus->status_id = $validatedData['status_id'];
        $orderStatus->status_name = $validatedData['status_name'];
        $orderStatus->child_status_id = isset($validatedData['child_status_id']) && !empty($validatedData['child_status_id']) ? $validatedData['child_status_id'] : 0;
        $orderStatus->child_status_name	= isset($validatedData['child_status_name']) ? $validatedData['child_status_name'] : null;
        $orderStatus->related_orders = json_encode($relatedOrders);
        $orderStatus->field_attempt = !empty($validatedData['field_attempt']) ? true : false;
        $orderStatus->note = !empty($validatedData['note']) ? true : false;
        $orderStatus->email_note = !empty($validatedData['email_note']) ? true : false;
        $orderStatus->servee_info = json_encode($serveeInfo);
        $orderStatus->save();

        if ($statusData->type == SubpoenaStatus::STATUS_EXECUTED) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();

            $servee_infoOld = json_decode($orderJobStatus->servee_info);
            $oldFileName = isset($servee_infoOld->servee_image) ? $servee_infoOld->servee_image : '';
            if($oldFileName) {
                Storage::disk('s3')->delete('apmaas/' . $oldFileName);
            }
            
            $orderJobStatus->servee_info = json_encode($orderJobStatusServeeInfo);
            $orderJobStatus->save();
            
            $jobType = JobType::where('name', JobType::PROCESS_SERVING)->first();
            $amount = 0;
            $vendor = '';
            $serveCoverageArea = '';

            if($request->tab == Document::COURT_DISPATCH && !empty($orderJobStatus->court_dispatch_vendor_id) 
                && $orderJobStatus->court_dispatch_vendor_role == ProcessServer::ROLE_SERVER_VENDOR){

                OrderFee::where('order_id', $orderJobStatus->order_id)
                ->where('job_id', $orderJobStatus->job_id)
                ->where('type', OrderFee::TYPE_VENDOR)
                ->delete();
                
                $serveCoverageArea = ServeCoverageArea::where('server_id', $orderJobStatus->court_dispatch_vendor_id)
                ->where('zip_id', $orderJobStatus->zip->id)
                ->where('job_type_id', $jobType->id)
                ->where('status', '1')->first();

                $vendor = ProcessServer::find($orderJobStatus->court_dispatch_vendor_id);
            }

            if($request->tab == Document::SERVICE_DISPATCH && !empty($orderJobStatus->vendor_id) && 
                $orderJobStatus->vendor_role == ProcessServer::ROLE_SERVER_VENDOR){

                OrderFee::where('order_id', $orderJobStatus->order_id)
                ->where('job_id', $orderJobStatus->job_id)
                ->where('type', OrderFee::TYPE_VENDOR)
                ->delete();

                $serveCoverageArea = ServeCoverageArea::where('server_id', $orderJobStatus->vendor_id)
                ->where('zip_id', $orderJobStatus->zip->id)
                ->where('job_type_id', $jobType->id)
                ->where('status', '1')->first();

                $vendor = ProcessServer::find($orderJobStatus->vendor_id);

            }

            switch ($orderJobStatus->attempt_type) {
                case OrderJobsStatus::ORDER_TYPE_ON_DEMAND:
                    $amount = $serveCoverageArea ? $serveCoverageArea->on_demand_fees : 0;
                    $feeName = ServiceType::where('name', ServiceType::SERVICE_OF_PROCESS_ON_DEMAND)->first();
                    break;

                case OrderJobsStatus::ORDER_TYPE_ROUTINE:
                    $amount = $serveCoverageArea ? $serveCoverageArea->routine_fees : 0;
                    $feeName = ServiceType::where('name', ServiceType::SERVICE_OF_PROCESS_ROUTINE)->first();
                    break;

                case OrderJobsStatus::ORDER_TYPE_URGENT:
                    $amount = $serveCoverageArea ? $serveCoverageArea->urgent_fees : 0;
                    $feeName = ServiceType::where('name', ServiceType::SERVICE_OF_PROCESS_URGENT)->first();
                    break;

                case OrderJobsStatus::ORDER_TYPE_PRIORITY:
                    $amount = $serveCoverageArea ? $serveCoverageArea->priority_fees : 0;
                    $feeName = ServiceType::where('name', ServiceType::SERVICE_OF_PROCESS_PRIORITY)->first();
                    break;
            }
            if($serveCoverageArea){
                $orderFee = new OrderFee();
                $orderFee->order_id = $orderJobStatus->order_id;
                $orderFee->name = $feeName->id;
                $orderFee->quantity = 1;
                $orderFee->job_id = $orderJobStatus->job_id;
                $orderFee->type = OrderFee::TYPE_VENDOR;
                $orderFee->amount = $amount;
                $orderFee->person_name = $vendor ? ($vendor->name ? $vendor->name : $vendor->first_name. ' '. $vendor->last_name) : '';
                $orderFee->save();
            }
        }
        
        if ($statusData->execution_type == SubpoenaStatus::HOLD) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $timeFormat = \Carbon\Carbon::createFromFormat('H:i', $validatedData['time'])->format('g:i A');
            $timeFormat = str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], $timeFormat);
            $orderJobStatus->hold_until = $validatedData['date'] . ' '. $timeFormat;
            $orderJobStatus->save();
        }

        if ( !empty($completedArr) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->completed_info = json_encode($completedArr);
            $orderJobStatus->save();
        }

        if ( !empty($validatedData['mailed_by']) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->mailed_by = $validatedData['mailed_by'];
            $orderJobStatus->save();
        }

        $childStatusData = [];

        if (!empty($validatedData['child_status_id'])) {
            $childStatusData = SubpoenaStatus::find($validatedData['child_status_id']);
        }

        if (!empty($statusData)) {
            $orderNumbers = $orderData->order_id;
            $relatedOrderString = '';

            foreach ($relatedOrders as $key => $relatedOrder) {
                $orderNumbers .= ', ' . $relatedOrder;
                $relatedOrderString .= $key ? ', ' : '';
                $relatedOrderString .= $relatedOrder;
            }

            $jobInfo = OrderJobsStatus::with([
                'order' => function ($query) {
                    $query->with([
                        'case',
                        'case.attorney_info',
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'servees.documents',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'subpoena_court',
                        'non_ca_courts',
                        'leadParty'
                    ]);
                },
                'settings',
                'server',
                'servee',
                'servee.documents',
            ])->where('job_id', $validatedData['job_number'])->first();

            $serverInfo = $jobInfo->server;
            $serverData = ProcessServer::find($jobInfo->server_id);

            $docStr = '';
            $docs = document::where('order_id', $validatedData['order_id'])->get();
            foreach ($docs as $doc) {
                $docStr .= $doc->d_title . "\n";
            }

            $statusName = '';
            $output = '';
            $statusOptions = '';
            $s3FileName = '';

            if (!empty($validatedData['servee_race']) && $statusData->type == SubpoenaStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Title or Relationship</strong>: " . ($validatedData['servee_title'] ?? "N/A") . "<br>";

                $output .= "<strong>Age</strong>: " . ($validatedData['servee_age'] ?? "N/A") . "<br>" .
                "<strong>Race</strong>: " . ($validatedData['servee_race'] ?? "N/A") . "<br>" .
                "<strong>Gender</strong>: " . ($validatedData['servee_gender'] ?? "N/A") . "<br>" .
                "<strong>Height</strong>: " . "$normalizedFeet' $remainingInches\"";

                $output .= "<br>" .
                "<strong>Weight</strong>: " . ($validatedData['servee_weight'] ?? "N/A") . "<br>" .
                "<strong>Hair</strong>: " . ($validatedData['servee_hair'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            } else if (!empty($validatedData['servee_mailing_city']) && $statusData->type == SubpoenaStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Mailing Date</strong>: " . ($validatedData['servee_mailing_date'] ?? "N/A") . "<br>" .
                "<strong>Mailed From City</strong>: " . ($validatedData['servee_mailing_city'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            }

            if( $statusData->type == SubpoenaStatus::STATUS_COMPLETED && $jobInfo->order->order_type != order::TYPE_PROCESS_SERVING )
            {
                $output = "<strong>Payment Status:</strong> " . (StringHelper::convertKeyToPlainText($validatedData['payment_status']) ?? "N/A") . "<br>";

                if( $validatedData['payment_status'] == 'paid' )
                {
                    $output .= "<strong>Payment Amount:</strong> ". '$' . $validatedData['paid_amount'] . "<br> ";
                }

                $output .= "<strong>Were tendered to the witness's public entity employer as required by Goverment Code section 68097.2:</strong> " . StringHelper::convertKeyToPlainText($request->witness_public_entity) . "<br> " .
                "<strong>The amount tendered was:</strong>: " . '$' . $validatedData['public_entity_amount'] . "<br> " .
                "<strong>Fee For Service:</strong> " . '$' . $validatedData['service_fee'] . "<br> " .
                "<strong>Server Is:</strong> " . $validatedData['california_process_server_status'] . "<br> ";
            }

            switch ($statusData->type) {
                case SubpoenaStatus::STATUS_PENDING:
                    $subject = "Process Service Status Update for" . $orderNumbers . $jobInfo->servee->p_t_serve . $jobInfo->order->case->case_no;
                    $statusName = $statusData->name . '<br>' . ($childStatusData ? $childStatusData->name : '');
                    try {
                        $mail = Mail::send('client.mail.serverStatusUpdate', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobInfo->servee,
                            'data' => $validatedData,
                            'date' => $validatedData['date'],
                            'time' => $validatedData['time'],
                            'docStr' => $docStr,
                            'serverData' => $serverData,
                            'childStatusData' => $childStatusData,
                            'orderNumbers' => $orderNumbers
                        ], function ($message) use ($subject) {
                            $message->to([env('ADMIN_ORDER_EMAIL'), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                        });
                    } catch (Exception $e) {
                        throw $e;
                    }

                    break;
                case SubpoenaStatus::STATUS_EXECUTED:

                    OrderJobsStatus::where('job_id', $validatedData['job_number'])->update(['status' => OrderJobsStatus::STATUS_EXECUTED]);

                    $serverStatuses = SubpoenaStatus::orderBy('type')->where('parent_id', null)->where('type', '!=', SubpoenaStatus::STATUS_EXECUTED)->get();

                    $statusOptions .= '<option value="">Select a Status</option><optgroup label="Pending">';

                    foreach ($serverStatuses as $data) {
                        $statusOptions .= '<option value="' . $data->id . '">' . $data->name . '</option>';
                    }

                    $statusOptions .= '</optgroup>';

                    $subject = "Order Number(s)" . $orderNumbers . "Executed for" . $jobInfo->servee->p_t_serve. $jobInfo->order->case->case_no;
                    $statusName = $statusData->name;
                    $statusName .= !empty($statusData->additional_info) ? ' - ' . $statusData->additional_info : '';
                    try {
                        $mail = Mail::send('client.mail.serverStatusExecuted', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobInfo->servee,
                            'data' => $validatedData,
                            'date' => $validatedData['date'],
                            'time' => $validatedData['time'],
                            'docStr' => $docStr,
                            'serverData' => $serverData,
                            'orderNumbers' => $orderNumbers,
                            'serverInfo' => $output
                        ], function ($message) use ($subject) {
                            $message->to([env('ADMIN_ORDER_EMAIL'), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                        });
                    } catch (Exception $e) {
                        throw $e;
                    }

                    break;

                case SubpoenaStatus::STATUS_COMPLETED :
                    $jobNumber = $validatedData['job_number'];
                    $orderId = $validatedData['order_id'];
                    $order = order::find($orderId);

                    OrderJobsStatus::where('job_id', $jobNumber)->update(['status' => OrderJobsStatus::STATUS_COMPLETED]);

                    $notCompletedOrders = OrderJobsStatus::where('order_id', $orderId)->where('status', '!=', OrderJobsStatus::STATUS_COMPLETED)->get();

                    if (
                        count($notCompletedOrders) < 1
                    ) {
                        $order->status = order::STATUS_COMPLETED;
                        $order->save();
                    }

                    
                    $orderFile = OrderFile::where('order_id', $orderId)
                    ->where('servee_id', $jobInfo->servee_id)
                    ->whereNotIn('file_type', [SubpoenaForm::SUBP_030, SubpoenaForm::MC_025])
                    ->first();

                    if( !empty($orderFile) )
                    {
                        $attorney = $jobInfo->order->attorney->attorney_info;
                        $serverInfo = $jobInfo->server;

                        $documentStr = '';

                        foreach ($jobInfo->order->documents as $key => $doc) {
                            $documentStr .= $key >= 1 ? ', ' : '';
                            $documentStr .= $doc->d_title;
                        }

                        $timestamp = strtotime($orderStatus->time);
                        $am_pm = date('A', $timestamp);

                        $data = [
                            'attorney_info' => $attorney->name,
                            'attorney_bar_number' => $attorney->b_id,
                            'attorney_firm_name' => $attorney->firm_name,
                            'attorney_address' => $attorney->street_address,
                            'attorney_telephone' => $attorney->phone,
                            'attorney_email' => $attorney->email,
                            'attorney_for' => ucfirst(strtolower($jobInfo->order->attorney_for)),
                            'superior_court_county' => $jobInfo->order->subpoena_court->county_name,
                            'street_address' => $jobInfo->order->subpoena_court->address,
                            'mailing_address' => $jobInfo->order->subpoena_court->address,
                            'city_and_zipcode' => $jobInfo->order->subpoena_court->city . ', ' . $jobInfo->order->subpoena_court->zip_code,
                            'branch_name' => $jobInfo->order->subpoena_court->courthouse_name,
                            'plaintiff' => $jobInfo->order->plaintiff_name,
                            'defendant' => $jobInfo->order->defendant_name,
                            'case_number' => $jobInfo->order->case->case_no,
                            'documents' => $documentStr,
                            'person_served' => $jobInfo->servee->p_t_serve,
                            'address_served' => json_decode($jobInfo->servee->address, true)[0],
                            'current_date' => date('m-d-Y'),
                            'server_name' => $serverInfo->first_name . ' ' . $serverInfo->last_name,
                            'server_info' => $serverInfo->first_name . ' ' . $serverInfo->last_name . ', ' . $serverInfo->street_address_1 . ', ' . $serverInfo->phone . ', ' . $serverInfo->registration_county . ', ' . $serverInfo->registration_no,
                            'date_of_delivery' => $orderStatus->date,
                            'time_of_delivery' => $orderStatus->time .' '. $am_pm,
                            'witness_public_entity' => $request->witness_public_entity,
                            'public_entity_amount' => $validatedData['public_entity_amount'],
                            'service_fee' => $validatedData['service_fee'],
                            'declare_under_penalty_of_perjury' => $validatedData['penalty_perjury'],
                            'declare_ca_sheriff' => $validatedData['sheriff_marshal'],
                        ];

                        switch ($validatedData['california_process_server_status']) {
                            case 'Not a registered California process server.':
                                $data['not_ca_registered'] = 'On';

                                break;
                            case 'A registered California process server.':
                                $data['ca_registered'] = 'On';

                                break;
                            case 'An employee or independent contractor of a registered California process server.':
                                $data['employee_registered_ca_server'] = 'On';

                                break;
                            case 'Exempt from registration under Business & Professions Code section 22350(b).':
                                $data['exempt_from_registration'] = 'On';

                                break;
                        }

                        switch ($validatedData['payment_status']) {
                            case 'paid':
                                $data['was_paid'] = 'On';
                                $data['paid_amount'] = $validatedData['paid_amount'];

                                break;
                            case 'not_paid':
                                $data['was_not_paid'] = 'On';

                                break;
                            case 'witness_public_entity':
                                $data['witness_public_entity'] = 'On';

                                break;
                        }

                        // Define the S3 file path
                        $s3FileName = $jobInfo->job_id . '_' . time() . '_pos.pdf';

                        $this->fillPdf($orderFile->file_type, $data, $s3FileName);

                        $document = new document();
                        $document->order_id = $orderId;
                        $document->case_no = $jobInfo->order->case->case_no;
                        $document->type = document::DOCUMENT_SUBP_PROOF;
                        $document->pos = true;
                        $document->s_no = $jobInfo->servee->id;
                        $document->d_title = 'Proof of Service';
                        $document->document = $s3FileName;
                        $document->save();

                        $scproof = route('downloadDocument', ['documentId' => $document->id]);
                        $admin = admin::where('id', $order->user_id)->first();
                        $invoicelnk = route('downloadInvoice', ['id' => $jobNumber]);

                        $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $jobNumber, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($admin) {
                            $message->to($admin->email)->subject("Job has been completed");
                        });

                        $mail = Mail::send('client.mail.adminEmail', ['orderid' => $admin->id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) {
                            $message->to(env('ADMIN_EMAIL'))->subject("A new job has been completed");
                        });

                        $request->session()->flash('success', "Job has been completed Successfully");
                    }

                    break;
            }
        }

        return response()->json([
            'status' => true,
            'data' => $orderStatus,
            'date' => $validatedData['date'] . ' ' . $validatedData['time'],
            'reltedOrders' => $relatedOrderString,
            'note' => !empty($validatedData['note']) ? true : false,
            'email_note' => !empty($validatedData['email_note']) ? true : false,
            'field_attempt' => !empty($validatedData['field_attempt']) ? true : false,
            'statusName' => $statusName,
            'serveeInfo' => $output,
            'statusOptions' => $statusOptions,
            'statusData' => $statusData,
            'pos_name' => $s3FileName,
            'signature_name' => $serverInfo? $serverInfo->signature : '' ,
            'message' => 'Order status added'
        ], 201);
    }

    public function create_subpoena_order_status_edit( Request $request ){
        $rowId = $request->rowId;
        $mergedData = $request->all();
        
        
        $validatedData =  Validator::make($mergedData, [
            'order_id' => 'required',
            'job_number' => 'required',
            'date' => 'required',
            'time' => 'required',
            'timezone' => 'required',
            'status_id' => 'required',
            'status_name' => 'required',
            'child_status_id' => 'nullable',
            'child_status_name' => 'nullable',
            'related_orders' => 'nullable',
            'note' => 'nullable',
            'status_additional_info' => 'nullable',
            'servee_title' => 'nullable',
            'servee_agent' => 'nullable',
            'servee_race' => 'nullable',
            'servee_age' => 'nullable',
            'servee_gender' => 'nullable',
            'servee_height_feet' => 'nullable',
            'servee_height_inches' => 'nullable',
            'servee_weight' => 'nullable',
            'servee_hair' => 'nullable',
            'servee_other' => 'nullable',
            'servee_mailing_date' => 'nullable',
            'servee_mailing_city' => 'nullable',
            'payment_status' => 'nullable',
            'paid_amount' => 'nullable',
            'witness_public_entity' => 'nullable',
            'public_entity_amount' => 'nullable',
            'service_fee' => 'nullable',
            'california_process_server_status' => 'nullable',
            'penalty_perjury' => 'nullable',
            'sheriff_marshal' => 'nullable',
            'mailed_by' => 'nullable',
            'email_note' => 'nullable',
            'note' => 'nullable',
            'status_by' => 'nullable',
            'status_by_type' => 'nullable',
            'address' => 'nullable',
            'field_attempt' => 'nullable',
            'servee_image' => 'nullable'
            ])->validate();        

        $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
        $statusData = SubpoenaStatus::find($validatedData['status_id']);
        $orderData = order::find($validatedData['order_id']);

        if($statusData->type == SubpoenaStatus::STATUS_PENDING &&
            $statusData->execution_type == SubpoenaStatus::ISSUED_BY_COURT_CLERK &&  
            empty($orderJobStatus->court_dispatch_vendor_id)) 
        {
            return response()->json([
                'error' => 'error',
                'success' => false,
                'message' => 'Order was not Dispatched from the court dispatch tab'
            ], 422);
        }

        if (in_array($statusData->execution_type, [SubpoenaStatus::REJECTED_BY_COURT_CLERK, SubpoenaStatus::ISSUED_BY_COURT_CLERK])) {
            foreach ([SubpoenaStatus::ISSUED_BY_COURT_CLERK, SubpoenaStatus::REJECTED_BY_COURT_CLERK] as $type) {
                $status = OrderStatus::with('subpoena_status')->where('job_number', $validatedData['job_number'])
                    ->whereHas('subpoena_status', fn($q) => $q->where('execution_type', $type))->first();

                if ($status && ($status->id != $rowId)) {
                    $img = json_decode($status->servee_info, true);
                    if (!empty($img['servee_image'])) {
                        Storage::disk('s3')->delete('apmaas/' . $img['servee_image']);
                    }
                    $status->delete();
                }
            }
        }

        $completedArr = [];
        $serveeInfo = [];
        $orderJobStatusServeeInfo = [];
        $totalInches = (float) $validatedData['servee_height_feet'] * 12 + (float) $validatedData['servee_height_inches'];
        $normalizedFeet = intdiv($totalInches, 12);
        $remainingInches = $totalInches % 12;

       
        
        if ( !empty($validatedData['payment_status']) && $statusData->type == SubpoenaStatus::STATUS_COMPLETED ) {
            $completedArr = [
                'payment_status' => $validatedData['payment_status'],
                'paid_amount' => $validatedData['paid_amount'],
                'witness_public_entity' => $request->witness_public_entity,
                'public_entity_amount' => $validatedData['public_entity_amount'],
                'service_fee' => $validatedData['service_fee'],
                'california_process_server_status' => $validatedData['california_process_server_status'],
                'penalty_perjury' => $validatedData['penalty_perjury'],
                'sheriff_marshal' => $validatedData['sheriff_marshal'],
            ];
        }

        $relatedOrders = [];

        if (!empty($validatedData['related_orders'])) {
            foreach (json_decode($validatedData['related_orders'], true) as $item) {
                if (isset($item['value'])) {
                    $relatedOrders[] = $item['value'];
                }
            }
        }

        if($statusData->type == SubpoenaStatus::STATUS_EXECUTED ){
            $orderJobStatus->server_id = $validatedData['status_by'];
            $orderJobStatus->server_role = $validatedData['status_by_type'];

            $executedStatus = OrderStatus::with('subpoena_status')->whereHas('subpoena_status', function ($query) {
                $query->where('type', SubpoenaStatus::STATUS_EXECUTED);
            })->where('job_number', $validatedData['job_number'])->first();

            if ($executedStatus && $executedStatus->id != $rowId) {
                $exeServeeInfo = json_decode($executedStatus->servee_info, true);
                $exeServeeImg = isset($exeServeeInfo['servee_image']) ? $exeServeeInfo['servee_image'] : '';
                if($exeServeeImg) {
                    Storage::disk('s3')->delete('apmaas/' . $exeServeeImg);
                }
                $executedStatus->delete();
            }
        }

        if ($statusData->type == SubpoenaStatus::STATUS_PENDING || $statusData->type == SubpoenaStatus::STATUS_EXECUTED) {

            if(!empty($validatedData['servee_mailing_date']) )
            {
                $serveeInfo['servee_mailing_date'] = $validatedData['servee_mailing_date'];
            }
            
            if(!empty($validatedData['servee_mailing_city']) )
            {
                $serveeInfo['servee_mailing_city'] = $validatedData['servee_mailing_city'];
            }
            if(!empty($validatedData['servee_title']) )
            {
                $serveeInfo['servee_title'] = $validatedData['servee_title'];
            }
            if(!empty($validatedData['servee_agent']) )
            {
                $serveeInfo['servee_agent'] = $validatedData['servee_agent'];
            }
            if(!empty($validatedData['servee_race']) )
            {
                $serveeInfo['servee_race'] = $validatedData['servee_race'];
            }
            if(!empty($validatedData['servee_age']) )
            {
                $serveeInfo['servee_age'] = $validatedData['servee_age'];
            }
            if(!empty($validatedData['servee_gender']) )
            {
                $serveeInfo['servee_gender'] = $validatedData['servee_gender'];
            }
            if(!empty($normalizedFeet) )
            {
                $serveeInfo['servee_height'] = "$normalizedFeet' $remainingInches\"";
            }
            if(!empty($validatedData['servee_weight']) )
            {
                $serveeInfo['servee_weight'] = $validatedData['servee_weight'];
            }
            if(!empty($validatedData['servee_hair']) )
            {
                $serveeInfo['servee_hair'] = $validatedData['servee_hair'];
            }
            if(!empty($validatedData['servee_other']) )
            {
                $serveeInfo['servee_other'] = $validatedData['servee_other'];
            }

            if ($statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
                $serveeInfo['servee_agent'] =  $orderJobStatus->servee->agent;
            }
            
            $orderJobStatusServeeInfo = $serveeInfo;
            if(!empty($validatedData['address']) )
            {
                $serveeInfo['servee_address'] = $validatedData['address'];
                if ($statusData->execution_type != ProcessServerStatus::PERSONALLY_SERVED) {
                    $orderJobStatusServeeInfo['servee_address'] = $validatedData['address'];
                }
            }
            if(!empty($validatedData['status_by']) )
            {
                $serveeInfo['servee_status_by'] = $validatedData['status_by'];
            }
        }
        if ($statusData->type == SubpoenaStatus::STATUS_EXECUTED) {
            if(!empty($validatedData['status_additional_info'])){
                $serveeInfo['servee_person_served'] = $validatedData['status_additional_info'];
                $orderJobStatusServeeInfo['servee_person_served'] = $validatedData['status_additional_info'];
            }
        }

        $orderStatus = OrderStatus::where('id', $rowId)->first();
        $oldStatusId = $orderStatus->status_id;
        $oldOrderServeeInfo = json_decode($orderStatus->servee_info, true);
        $orderStatus->order_id = $validatedData['order_id'];
        $orderStatus->job_number = $validatedData['job_number'];
        $orderStatus->date = $validatedData['date'];
        $orderStatus->time = $validatedData['time'];
        $orderStatus->timezone = $validatedData['timezone'];
        $orderStatus->address = $validatedData['address'];
        $orderStatus->status_by = $validatedData['status_by'];
        $orderStatus->status_by_type = $validatedData['status_by_type'];
        $orderStatus->additional_info = $validatedData['status_additional_info'];
        $orderStatus->status_id = $validatedData['status_id'];
        $orderStatus->status_name = $validatedData['status_name'];
        $orderStatus->child_status_id = isset($validatedData['child_status_id']) && !empty($validatedData['child_status_id']) ? $validatedData['child_status_id'] : 0;
        $orderStatus->child_status_name	= isset($validatedData['child_status_name']) ? $validatedData['child_status_name'] : null;
        $orderStatus->related_orders = json_encode($relatedOrders);
        $orderStatus->field_attempt = !empty($validatedData['field_attempt']) ? true : false;
        $orderStatus->note = !empty($validatedData['note']) ? true : false;
        $orderStatus->email_note = !empty($validatedData['email_note']) ? true : false;
        $orderStatus->save();
        
        $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();

        $oldOrderFileName = isset($oldOrderServeeInfo['servee_image']) ? $oldOrderServeeInfo['servee_image'] : '';
        $oldOrderDate = isset($oldOrderServeeInfo['servee_upload_date']) ? $oldOrderServeeInfo['servee_upload_date'] : '';
        $oldOrderTime = isset($oldOrderServeeInfo['servee_upload_time']) ? $oldOrderServeeInfo['servee_upload_time'] : '';

        if (!empty($validatedData['servee_image'])) {
            if ($request->hasFile('servee_image')) {
                $file = $request->file('servee_image');
                $extension = $file->getClientOriginalExtension();
                $fileName = time(). '_'. $validatedData['job_number'] .'_' .'photo_attachment'. '.'. $extension;
    
                Storage::disk('s3')->put( 'apmaas/' . $fileName, file_get_contents($file), 'public');

                $serveeInfo['servee_image'] = $fileName;
                $serveeInfo['servee_upload_date'] = date('Y-m-d');
                $serveeInfo['servee_upload_time'] = date('H:i:s');

                $orderJobStatusServeeInfo['servee_image'] = $fileName;
                $orderJobStatusServeeInfo['servee_upload_date'] = date('Y-m-d');
                $orderJobStatusServeeInfo['servee_upload_time'] = date('H:i:s');
                
                if($oldOrderFileName) {
                    Storage::disk('s3')->delete('apmaas/' . $oldOrderFileName);
                }
            }
        }else{
            if ($oldStatusId == $validatedData['status_id'] ) {
                if($oldOrderFileName){
                    $serveeInfo['servee_image'] = $oldOrderFileName;
                    $orderJobStatusServeeInfo['servee_image'] = $oldOrderFileName;
                }
                if($oldOrderDate){
                    $serveeInfo['servee_upload_date'] = $oldOrderDate;
                    $orderJobStatusServeeInfo['servee_upload_date'] = $oldOrderDate;
                }
                if($oldOrderTime){
                    $serveeInfo['servee_upload_time'] = $oldOrderTime;
                    $orderJobStatusServeeInfo['servee_upload_time'] = $oldOrderTime;
                }
            }else{
                if($oldOrderFileName) {
                    Storage::disk('s3')->delete('apmaas/' . $oldOrderFileName);
                }
            }
        }

        if ( $statusData->type == SubpoenaStatus::STATUS_EXECUTED) {
            $orderJobStatus->servee_info = json_encode($orderJobStatusServeeInfo);
            $orderJobStatus->save();

            $jobType = JobType::where('name', JobType::PROCESS_SERVING)->first();
            $amount = 0;
            $vendor = '';
            $serveCoverageArea = '';

            if($request->tab == Document::COURT_DISPATCH && !empty($orderJobStatus->court_dispatch_vendor_id) 
                && $orderJobStatus->court_dispatch_vendor_role == ProcessServer::ROLE_SERVER_VENDOR){

                OrderFee::where('order_id', $orderJobStatus->order_id)
                ->where('job_id', $orderJobStatus->job_id)
                ->where('type', OrderFee::TYPE_VENDOR)
                ->delete();
                
                $serveCoverageArea = ServeCoverageArea::where('server_id', $orderJobStatus->court_dispatch_vendor_id)
                ->where('zip_id', $orderJobStatus->zip->id)
                ->where('job_type_id', $jobType->id)
                ->where('status', '1')->first();

                $vendor = ProcessServer::find($orderJobStatus->court_dispatch_vendor_id);
            }

            if($request->tab == Document::SERVICE_DISPATCH && !empty($orderJobStatus->vendor_id) && 
                $orderJobStatus->vendor_role == ProcessServer::ROLE_SERVER_VENDOR){

                OrderFee::where('order_id', $orderJobStatus->order_id)
                ->where('job_id', $orderJobStatus->job_id)
                ->where('type', OrderFee::TYPE_VENDOR)
                ->delete();

                $serveCoverageArea = ServeCoverageArea::where('server_id', $orderJobStatus->vendor_id)
                ->where('zip_id', $orderJobStatus->zip->id)
                ->where('job_type_id', $jobType->id)
                ->where('status', '1')->first();

                $vendor = ProcessServer::find($orderJobStatus->vendor_id);
            }

            switch ($orderJobStatus->attempt_type) {
                case OrderJobsStatus::ORDER_TYPE_ON_DEMAND:
                    $amount = $serveCoverageArea ? $serveCoverageArea->on_demand_fees : 0;
                    $feeName = ServiceType::where('name', ServiceType::SERVICE_OF_PROCESS_ON_DEMAND)->first();
                    break;

                case OrderJobsStatus::ORDER_TYPE_ROUTINE:
                    $amount = $serveCoverageArea ? $serveCoverageArea->routine_fees : 0;
                    $feeName = ServiceType::where('name', ServiceType::SERVICE_OF_PROCESS_ROUTINE)->first();
                    break;

                case OrderJobsStatus::ORDER_TYPE_URGENT:
                    $amount = $serveCoverageArea ? $serveCoverageArea->urgent_fees : 0;
                    $feeName = ServiceType::where('name', ServiceType::SERVICE_OF_PROCESS_URGENT)->first();
                    break;

                case OrderJobsStatus::ORDER_TYPE_PRIORITY:
                    $amount = $serveCoverageArea ? $serveCoverageArea->priority_fees : 0;
                    $feeName = ServiceType::where('name', ServiceType::SERVICE_OF_PROCESS_PRIORITY)->first();
                    break;
            }
            if($serveCoverageArea){
                $orderFee = new OrderFee();
                $orderFee->order_id = $orderJobStatus->order_id;
                $orderFee->name = $feeName->id;
                $orderFee->quantity = 1;
                $orderFee->job_id = $orderJobStatus->job_id;
                $orderFee->type = OrderFee::TYPE_VENDOR;
                $orderFee->amount = $amount;
                $orderFee->person_name = $vendor ? ($vendor->name ? $vendor->name : $vendor->first_name. ' '. $vendor->last_name) : '';
                $orderFee->save();
            }
        }

        $orderStatus = OrderStatus::where('id', $rowId)->first();
        $orderStatus->servee_info = json_encode($serveeInfo);
        $orderStatus->save();

        if ($statusData->execution_type == SubpoenaStatus::HOLD) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $timeFormat = \Carbon\Carbon::createFromFormat('H:i', $validatedData['time'])->format('g:i A');
            $timeFormat = str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], $timeFormat);
            $orderJobStatus->hold_until = $validatedData['date'] . ' '. $timeFormat;
            $orderJobStatus->save();
        }

        $checkExecutedOrder = SubpoenaStatus::find($oldStatusId);
        if($checkExecutedOrder->type == SubpoenaStatus::STATUS_EXECUTED && $statusData->type == SubpoenaStatus::STATUS_PENDING)
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->server_id = null;
            $orderJobStatus->server_role = null;
            $orderJobStatus->servee_info = null;
            $orderJobStatus->status = OrderJobsStatus::STATUS_PENDING;
            $orderJobStatus->serve_id = null;
            $orderJobStatus->serve_information_filled = '0';
            $orderJobStatus->save();

            OrderFee::where('order_id', $orderJobStatus->order_id)
            ->where('job_id', $orderJobStatus->job_id)
            ->where('type', OrderFee::TYPE_VENDOR)
            ->delete();

            $posRecords = PosInformation::where('order_job_status_id',$orderJobStatus->id)
            ->where('order_id', $orderJobStatus->order_id)
            ->with('documents')
            ->get();

            if ($posRecords->isNotEmpty()) {
                foreach ($posRecords as $pos) {
                    if ($pos->documents && isset($pos->documents->document)) {
                        $filePath = 'apmaas/' . $pos->documents->document;
                        if (Storage::disk('s3')->exists($filePath)) {
                            Storage::disk('s3')->delete($filePath);
                        }
                    }
                    $pos->documents()->delete();
                }

                PosInformation::where('order_job_status_id',$orderJobStatus->id)
                ->where('order_id', $orderJobStatus->order_id)
                ->with('documents')
                ->delete();
            }
        }

        if ( !empty($completedArr) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->completed_info = json_encode($completedArr);
            $orderJobStatus->save();
        }

        if ( !empty($validatedData['mailed_by']) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->mailed_by = $validatedData['mailed_by'];
            $orderJobStatus->save();
        }

        $childStatusData = [];

        if (!empty($validatedData['child_status_id'])) {
            $childStatusData = SubpoenaStatus::find($validatedData['child_status_id']);
        }

        if (!empty($statusData)) {
            $orderNumbers = $orderData->order_id;
            $relatedOrderString = '';

            foreach ($relatedOrders as $key => $relatedOrder) {
                $orderNumbers .= ', ' . $relatedOrder;
                $relatedOrderString .= $key ? ', ' : '';
                $relatedOrderString .= $relatedOrder;
            }

            $jobInfo = OrderJobsStatus::with([
                'order' => function ($query) {
                    $query->with([
                        'case',
                        'case.attorney_info',
                        'all_status',
                        'attorney',
                        'documents',
                        'parties',
                        'servees',
                        'servees.documents',
                        'serveAddress',
                        'plaintiffParty',
                        'defendantParty',
                        'user',
                        'order_setting',
                        'subpoena_form',
                        'subpoena_court',
                        'non_ca_courts',
                        'leadParty'
                    ]);
                },
                'settings',
                'server',
                'servee',
                'servee.documents',
            ])->where('job_id', $validatedData['job_number'])->first();

            $serverInfo = $jobInfo->server;
            $serverData = ProcessServer::find($jobInfo->server_id);

            $docStr = '';
            $docs = document::where('order_id', $validatedData['order_id'])->get();
            foreach ($docs as $doc) {
                $docStr .= $doc->d_title . "\n";
            }

            $statusName = '';
            $output = '';
            $statusOptions = '';
            $s3FileName = '';

            if (!empty($validatedData['servee_race']) && $statusData->type == SubpoenaStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Title or Relationship</strong>: " . ($validatedData['servee_title'] ?? "N/A") . "<br>";

                $output .= "<strong>Age</strong>: " . ($validatedData['servee_age'] ?? "N/A") . "<br>" .
                "<strong>Race</strong>: " . ($validatedData['servee_race'] ?? "N/A") . "<br>" .
                "<strong>Gender</strong>: " . ($validatedData['servee_gender'] ?? "N/A") . "<br>" .
                "<strong>Height</strong>: " . "$normalizedFeet' $remainingInches\"";

                $output .= "<br>" .
                "<strong>Weight</strong>: " . ($validatedData['servee_weight'] ?? "N/A") . "<br>" .
                "<strong>Hair</strong>: " . ($validatedData['servee_hair'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            } else if (!empty($validatedData['servee_mailing_city']) && $statusData->type == SubpoenaStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Mailing Date</strong>: " . ($validatedData['servee_mailing_date'] ?? "N/A") . "<br>" .
                "<strong>Mailed From City</strong>: " . ($validatedData['servee_mailing_city'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            }

            if( $statusData->type == SubpoenaStatus::STATUS_COMPLETED && $jobInfo->order->order_type != order::TYPE_PROCESS_SERVING )
            {
                $output = "<strong>Payment Status:</strong> " . (StringHelper::convertKeyToPlainText($validatedData['payment_status']) ?? "N/A") . "<br>";

                if( $validatedData['payment_status'] == 'paid' )
                {
                    $output .= "<strong>Payment Amount:</strong> ". '$' . $validatedData['paid_amount'] . "<br> ";
                }

                $output .= "<strong>Were tendered to the witness's public entity employer as required by Goverment Code section 68097.2:</strong> " . StringHelper::convertKeyToPlainText($request->witness_public_entity) . "<br> " .
                "<strong>The amount tendered was:</strong>: " . '$' . $validatedData['public_entity_amount'] . "<br> " .
                "<strong>Fee For Service:</strong> " . '$' . $validatedData['service_fee'] . "<br> " .
                "<strong>Server Is:</strong> " . $validatedData['california_process_server_status'] . "<br> ";
            }

            switch ($statusData->type) {
                case SubpoenaStatus::STATUS_PENDING:
                    $subject = "Process Service Status Update for" . $orderNumbers. $jobInfo->servee->p_t_serve. $jobInfo->order->case->case_no;
                    $statusName = $statusData->name . '<br>' . ($childStatusData ? $childStatusData->name : '');
                    try {
                        $mail = Mail::send('client.mail.serverStatusUpdate', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobInfo->servee,
                            'data' => $validatedData,
                            'date' => $validatedData['date'],
                            'time' => $validatedData['time'],
                            'docStr' => $docStr,
                            'serverData' => $serverData,
                            'childStatusData' => $childStatusData,
                            'orderNumbers' => $orderNumbers
                        ], function ($message) use ($subject) {
                            $message->to([env('ADMIN_ORDER_EMAIL'), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                        });
                    } catch (Exception $e) {
                        throw $e;
                    }

                    break;
                case SubpoenaStatus::STATUS_EXECUTED:

                    OrderJobsStatus::where('job_id', $validatedData['job_number'])->update(['status' => OrderJobsStatus::STATUS_EXECUTED]);

                    $serverStatuses = SubpoenaStatus::orderBy('type')->where('parent_id', null)->where('type', '!=', SubpoenaStatus::STATUS_EXECUTED)->get();

                    $statusOptions .= '<option value="">Select a Status</option><optgroup label="Pending">';

                    foreach ($serverStatuses as $data) {
                        $statusOptions .= '<option value="' . $data->id . '">' . $data->name . '</option>';
                    }

                    $statusOptions .= '</optgroup>';

                    $subject = "Order Number(s)" . $orderNumbers . "Executed for" . $jobInfo->servee->p_t_serve . $jobInfo->order->case->case_no;
                    $statusName = $statusData->name;
                    $statusName .= !empty($statusData->additional_info) ? ' - ' . $statusData->additional_info : '';
                    try {
                        $mail = Mail::send('client.mail.serverStatusExecuted', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobInfo->servee,
                            'data' => $validatedData,
                            'date' => $validatedData['date'],
                            'time' => $validatedData['time'],
                            'docStr' => $docStr,
                            'serverData' => $serverData,
                            'orderNumbers' => $orderNumbers,
                            'serverInfo' => $output
                        ], function ($message) use ($subject) {
                            $message->to([env('ADMIN_ORDER_EMAIL'), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                        });
                    } catch (Exception $e) {
                        throw $e;
                    }

                    break;

                case SubpoenaStatus::STATUS_COMPLETED :
                    $jobNumber = $validatedData['job_number'];
                    $orderId = $validatedData['order_id'];
                    $order = order::find($orderId);

                    OrderJobsStatus::where('job_id', $jobNumber)->update(['status' => OrderJobsStatus::STATUS_COMPLETED]);

                    $notCompletedOrders = OrderJobsStatus::where('order_id', $orderId)->where('status', '!=', OrderJobsStatus::STATUS_COMPLETED)->get();

                    if (
                        count($notCompletedOrders) < 1
                    ) {
                        $order->status = order::STATUS_COMPLETED;
                        $order->save();
                    }
                    
                    $orderFile = OrderFile::where('order_id', $orderId)
                    ->where('servee_id', $jobInfo->servee_id)
                    ->whereNotIn('file_type', [SubpoenaForm::SUBP_030, SubpoenaForm::MC_025])
                    ->first();

                    if( !empty($orderFile) )
                    {
                        $attorney = $jobInfo->order->attorney->attorney_info;
                        $serverInfo = $jobInfo->server;

                        $documentStr = '';

                        foreach ($jobInfo->order->documents as $key => $doc) {
                            $documentStr .= $key >= 1 ? ', ' : '';
                            $documentStr .= $doc->d_title;
                        }

                        $timestamp = strtotime($orderStatus->time);
                        $am_pm = date('A', $timestamp);

                        $data = [
                            'attorney_info' => $attorney->name,
                            'attorney_bar_number' => $attorney->b_id,
                            'attorney_firm_name' => $attorney->firm_name,
                            'attorney_address' => $attorney->street_address,
                            'attorney_telephone' => $attorney->phone,
                            'attorney_email' => $attorney->email,
                            'attorney_for' => ucfirst(strtolower($jobInfo->order->attorney_for)),
                            'superior_court_county' => $jobInfo->order->subpoena_court->county_name,
                            'street_address' => $jobInfo->order->subpoena_court->address,
                            'mailing_address' => $jobInfo->order->subpoena_court->address,
                            'city_and_zipcode' => $jobInfo->order->subpoena_court->city . ', ' . $jobInfo->order->subpoena_court->zip_code,
                            'branch_name' => $jobInfo->order->subpoena_court->courthouse_name,
                            'plaintiff' => $jobInfo->order->plaintiff_name,
                            'defendant' => $jobInfo->order->defendant_name,
                            'case_number' => $jobInfo->order->case->case_no,
                            'documents' => $documentStr,
                            'person_served' => $jobInfo->servee->p_t_serve,
                            'address_served' => json_decode($jobInfo->servee->address, true)[0],
                            'current_date' => date('m-d-Y'),
                            'server_name' => $serverInfo->first_name . ' ' . $serverInfo->last_name,
                            'server_info' => $serverInfo->first_name . ' ' . $serverInfo->last_name . ', ' . $serverInfo->street_address_1 . ', ' . $serverInfo->phone . ', ' . $serverInfo->registration_county . ', ' . $serverInfo->registration_no,
                            'date_of_delivery' => $orderStatus->date,
                            'time_of_delivery' => $orderStatus->time .' '. $am_pm,
                            'witness_public_entity' => $request->witness_public_entity,
                            'public_entity_amount' => $validatedData['public_entity_amount'],
                            'service_fee' => $validatedData['service_fee'],
                            'declare_under_penalty_of_perjury' => $validatedData['penalty_perjury'],
                            'declare_ca_sheriff' => $validatedData['sheriff_marshal'],
                        ];

                        switch ($validatedData['california_process_server_status']) {
                            case 'Not a registered California process server.':
                                $data['not_ca_registered'] = 'On';

                                break;
                            case 'A registered California process server.':
                                $data['ca_registered'] = 'On';

                                break;
                            case 'An employee or independent contractor of a registered California process server.':
                                $data['employee_registered_ca_server'] = 'On';

                                break;
                            case 'Exempt from registration under Business & Professions Code section 22350(b).':
                                $data['exempt_from_registration'] = 'On';

                                break;
                        }

                        switch ($validatedData['payment_status']) {
                            case 'paid':
                                $data['was_paid'] = 'On';
                                $data['paid_amount'] = $validatedData['paid_amount'];

                                break;
                            case 'not_paid':
                                $data['was_not_paid'] = 'On';

                                break;
                            case 'witness_public_entity':
                                $data['witness_public_entity'] = 'On';

                                break;
                        }

                        // Define the S3 file path
                        $s3FileName = $jobInfo->job_id . '_' . time() . '_pos.pdf';

                        $this->fillPdf($orderFile->file_type, $data, $s3FileName);

                        $document = document::where('order_id', $orderId)->first();
                        $document->order_id = $orderId;
                        $document->case_no = $jobInfo->order->case->case_no;
                        $document->type = document::DOCUMENT_SUBP_PROOF;
                        $document->pos = true;
                        $document->s_no = $jobInfo->servee->id;
                        $document->d_title = 'Proof of Service';
                        $document->document = $s3FileName;
                        $document->save();

                        $scproof = route('downloadDocument', ['documentId' => $document->id]);
                        $admin = admin::where('id', $order->user_id)->first();
                        $invoicelnk = route('downloadInvoice', ['id' => $jobNumber]);

                        $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $jobNumber, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($admin) {
                            $message->to($admin->email)->subject("Job has been completed");
                        });

                        $mail = Mail::send('client.mail.adminEmail', ['orderid' => $admin->id, 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) {
                            $message->to(env('ADMIN_EMAIL'))->subject("A new job has been completed");
                        });

                        $request->session()->flash('success', "Job has been completed Successfully");
                    }

                    break;
            }
        }

        return response()->json([
            'status' => true,
            'data' => $orderStatus,
            'date' => $validatedData['date'] . ' ' . $validatedData['time'],
            'reltedOrders' => $relatedOrderString,
            'note' => !empty($validatedData['note']) ? true : false,
            'email_note' => !empty($validatedData['email_note']) ? true : false,
            'field_attempt' => !empty($validatedData['field_attempt']) ? true : false,
            'statusName' => $statusName,
            'serveeInfo' => $output,
            'statusOptions' => $statusOptions,
            'statusData' => $statusData,
            'pos_name' => $s3FileName,
            'signature_name' => $serverInfo? $serverInfo->signature : '' ,
            'message' => 'Order status updated'
        ], 201);
    }

    public function create_order_status_erecording( Request $request )
    {
        // Define validation rules
        $validatedData = $request->validate([
            'order_id' => 'required',
            'job_number' => 'nullable',
            'date_time' => 'required',
            'status_id' => 'required',
            'child_status_id' => 'nullable',
            'related_orders' => 'nullable',
            'note' => 'nullable',
            'status_additional_info' => 'nullable',
            'servee_title' => 'nullable',
            'servee_agent' => 'nullable',
            'servee_race' => 'nullable',
            'servee_age' => 'nullable',
            'servee_gender' => 'nullable',
            'servee_height_feet' => 'nullable',
            'servee_height_inches' => 'nullable',
            'servee_weight' => 'nullable',
            'servee_hair' => 'nullable',
            'servee_other' => 'nullable',
            'servee_mailing_date' => 'nullable',
            'servee_mailing_city' => 'nullable',
            'payment_status' => 'nullable',
            'paid_amount' => 'nullable',
            'witness_public_entity' => 'nullable',
            'public_entity_amount' => 'nullable',
            'service_fee' => 'nullable',
            'california_process_server_status' => 'nullable',
            'penalty_perjury' => 'nullable',
            'sheriff_marshal' => 'nullable',
        ]);

        $statusData = ProcessServerStatus::find($validatedData['status_id']);
        $orderData = order::find($validatedData['order_id']);

        $completedArr = [];
        $serveeArr = [];
        $totalInches = (float) $validatedData['servee_height_feet'] * 12 + (float) $validatedData['servee_height_inches'];
        $normalizedFeet = intdiv($totalInches, 12);
        $remainingInches = $totalInches % 12;

        if ( !empty($validatedData['servee_age']) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED ) {
            $serveeArr = [
                'servee_title' => $validatedData['servee_title'],
                'servee_agent' => $validatedData['servee_agent'],
                'servee_race' => $validatedData['servee_race'],
                'servee_age' => $validatedData['servee_age'],
                'servee_gender' => $validatedData['servee_gender'],
                'servee_height' => "$normalizedFeet' $remainingInches\"",
                'servee_weight' => $validatedData['servee_weight'],
                'servee_hair' => $validatedData['servee_hair'],
                'servee_other' => $validatedData['servee_other'],
            ];
        } elseif ( !empty($validatedData['servee_mailing_date']) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED ) {
            $serveeArr = [
                'servee_mailing_date' => $validatedData['servee_mailing_date'],
                'servee_mailing_city' => $validatedData['servee_mailing_city'],
                'servee_other' => $validatedData['servee_other']
            ];
        }
        
        if ( !empty($validatedData['payment_status']) && $statusData->type == ProcessServerStatus::STATUS_COMPLETED ) {
            $completedArr = [
                'payment_status' => $validatedData['payment_status'],
                'paid_amount' => $validatedData['paid_amount'],
                'witness_public_entity' => $request->witness_public_entity,
                'public_entity_amount' => $validatedData['public_entity_amount'],
                'service_fee' => $validatedData['service_fee'],
                'california_process_server_status' => $validatedData['california_process_server_status'],
                'penalty_perjury' => $validatedData['penalty_perjury'],
                'sheriff_marshal' => $validatedData['sheriff_marshal'],
            ];
        }

        list($date, $time) = explode('T', $validatedData['date_time']);

        $relatedOrders = [];

        if (!empty($validatedData['related_orders'])) {
            foreach (json_decode($validatedData['related_orders'], true) as $item) {
                if (isset($item['value'])) {
                    $relatedOrders[] = $item['value'];
                }
            }
        }

        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $validatedData['order_id'];
        $orderStatus->date = $date;
        $orderStatus->time = $time;
        $orderStatus->additional_info = $validatedData['status_additional_info'];
        $orderStatus->status_id = $validatedData['status_id'];
        $orderStatus->child_status_id = isset($validatedData['child_status_id']) && !empty($validatedData['child_status_id']) ? $validatedData['child_status_id'] : 0;
        $orderStatus->related_orders = json_encode($relatedOrders);
        $orderStatus->field_attempt = !empty($validatedData['field_attempt']) ? true : false;
        $orderStatus->internal = !empty($validatedData['internal']) ? true : false;
        $orderStatus->note = $validatedData['note'];
        $orderStatus->save(); 

        if ((!empty($validatedData['servee_age']) || !empty($validatedData['servee_mailing_date'])) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {

            $orderJobStatus = OrderJobsStatus::where('order_id', $validatedData['order_id'])->first();
            $orderJobStatus->servee_info = json_encode($serveeArr);
            $orderJobStatus->save();
        }
        
        if ( !empty($completedArr) )
        {
            $orderJobStatus = OrderJobsStatus::where('order_id', $validatedData['order_id'])->first();
            $orderJobStatus->completed_info = json_encode($completedArr);
            $orderJobStatus->save();
        }

        $childStatusData = [];

        if (!empty($validatedData['child_status_id'])) {
            $childStatusData = ProcessServerStatus::find($validatedData['child_status_id']);
        }

        if (!empty($statusData)) {
            $orderNumbers = $orderData->order_id;
            $relatedOrderString = '';

            foreach ($relatedOrders as $key => $relatedOrder) {
                $orderNumbers .= ', ' . $relatedOrder;
                $relatedOrderString .= $key ? ', ' : '';
                $relatedOrderString .= $relatedOrder;
            }

            $jobInfo = OrderJobsStatus::with([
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
                        'subpoena_court',
                        'non_ca_courts',
                    ]);
                },
                'settings',
                'server',
                'servee'
            ])->where('order_id', $validatedData['order_id'])->first();

            $serverInfo = $jobInfo->server;
            $serverData = ProcessServer::find($jobInfo->server_id);

            $docStr = '';
            $docs = document::where('order_id', $validatedData['order_id'])->get();
            foreach ($docs as $doc) {
                $docStr .= $doc->d_title . "\n";
            }

            $statusName = '';
            $output = '';
            $statusOptions = '';
            $s3FileName = '';

            if (!empty($validatedData['servee_race']) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Title or Relationship</strong>: " . ($validatedData['servee_title'] ?? "N/A") . "<br>";

                $output .= "<strong>Age</strong>: " . ($validatedData['servee_age'] ?? "N/A") . "<br>" .
                "<strong>Race</strong>: " . ($validatedData['servee_race'] ?? "N/A") . "<br>" .
                "<strong>Gender</strong>: " . ($validatedData['servee_gender'] ?? "N/A") . "<br>" .
                "<strong>Height</strong>: " . "$normalizedFeet' $remainingInches\"";

                $output .= "<br>" .
                "<strong>Weight</strong>: " . ($validatedData['servee_weight'] ?? "N/A") . "<br>" .
                "<strong>Hair</strong>: " . ($validatedData['servee_hair'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            } else if (!empty($validatedData['servee_mailing_city']) && $statusData->type == ProcessServerStatus::STATUS_EXECUTED) {
                $output = "<br> <strong>Mailing Date</strong>: " . ($validatedData['servee_mailing_date'] ?? "N/A") . "<br>" .
                "<strong>Mailed From City</strong>: " . ($validatedData['servee_mailing_city'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            }

            if( $statusData->type == ProcessServerStatus::STATUS_COMPLETED )
            {
                $output = "<strong>Payment Status:</strong> " . (StringHelper::convertKeyToPlainText($validatedData['payment_status']) ?? "N/A") . "<br>";

                if( $validatedData['payment_status'] == 'paid' )
                {
                    $output .= "<strong>Payment Amount:</strong> ". '$' . $validatedData['paid_amount'] . "<br> ";
                }

                $output .= "<strong>Were tendered to the witness's public entity employer as required by Goverment Code section 68097.2:</strong> " . StringHelper::convertKeyToPlainText($request->witness_public_entity) . "<br> " .
                "<strong>The amount tendered was:</strong>: " . '$' . $validatedData['public_entity_amount'] . "<br> " .
                "<strong>Fee For Service:</strong> " . '$' . $validatedData['service_fee'] . "<br> " .
                "<strong>Server Is:</strong> " . $validatedData['california_process_server_status'] . "<br> ";
            }
        }

        return response()->json([
            'status' => true,
            'data' => $orderStatus,
            'date' => $date . ' ' . $time,
            'reltedOrders' => $relatedOrderString,
            'note' => $validatedData['note'],
            'statusName' => $statusName,
            'serveeInfo' => $output,
            'statusOptions' => $statusOptions,
            'statusData' => $statusData,
            'pos_name' => $s3FileName,
            'message' => 'Order status added'
        ], 201);
    }

    function fillServingPdf($type, $data, $s3FileName)
    {
        $pdfConfig = config("forms.process_serving.{$type}");


        $data = array_map(function ($value) {
            return Str::ascii($value);
        }, $data);

        if (!$pdfConfig) {
            throw new \Exception("No configuration found for form key: {$type}");
        }

        $inputPdfPath = public_path($pdfConfig['path']);

        // Check if the input PDF exists
        if (!file_exists($inputPdfPath)) {
            throw new \Exception("PDF template not found at path: {$inputPdfPath}");
        }

        // Initialize the PDF
        $pdf = new Pdf($inputPdfPath);

        // Fill the PDF form using the provided data
        $result = $pdf->fillForm($data)
                        ->needAppearances()
                        ->execute();

        if ($result === false) {
            throw new \Exception("Error filling PDF form: " . $pdf->getError());
        }

        // Capture the PDF content as a string if you need to upload to S3
        $content = file_get_contents((string) $pdf->getTmpFile());

        if (!$content) {
            throw new \Exception("Failed to read the filled PDF content.");
        }

        // Upload directly to S3
        $result = Storage::disk('s3')->put('apmaas/' . $s3FileName, $content, 'public');

        return true; // Indicate success
    }

    function fillPdf($formKey, $data, $s3FileName)
    {
        // Retrieve the PDF configuration using the provided key
        $pdfConfig = config("forms.subpoena.{$formKey}");

        $data = array_map(function ($value) {
            return Str::ascii($value);
        }, $data);

        if (!$pdfConfig) {
            throw new \Exception("No configuration found for form key: {$formKey}");
        }

        $inputPdfPath = public_path($pdfConfig['pos']);

        // Check if the input PDF exists
        if (!file_exists($inputPdfPath)) {
            throw new \Exception("PDF template not found at path: {$inputPdfPath}");
        }

        // Initialize the PDF
        $pdf = new Pdf($inputPdfPath);

        // Fill the PDF form using the provided data
        $result = $pdf->fillForm($data)
                        ->needAppearances()
                        ->execute();

        if ($result === false) {
            throw new \Exception("Error filling PDF form: " . $pdf->getError());
        }

        // Capture the PDF content as a string if you need to upload to S3
        $content = file_get_contents((string) $pdf->getTmpFile());

        if (!$content) {
            throw new \Exception("Failed to read the filled PDF content.");
        }

        // Upload directly to S3
        $result = Storage::disk('s3')->put('apmaas/' . $s3FileName, $content, 'public');

        return true; // Indicate success
    }

    function fillProcessServingPdf($type, $data, $s3FileName)
    {

        $data = array_map(function ($value) {
            return Str::ascii($value);
        }, $data);

        if (!$type) {
            throw new \Exception("No configuration found for form key: {$type}");
        }

        $inputPdfPath = public_path($type['file_path']);

        // Check if the input PDF exists
        if (!file_exists($inputPdfPath)) {
            throw new \Exception("PDF template not found at path: {$inputPdfPath}");
        }

        // Initialize the PDF
        $pdf = new Pdf($inputPdfPath);

        // Fill the PDF form using the provided data
        $result = $pdf->fillForm($data)
                        ->needAppearances()
                        ->execute();

        if ($result === false) {
            throw new \Exception("Error filling PDF form: " . $pdf->getError());
        }

        // Capture the PDF content as a string if you need to upload to S3
        $content = file_get_contents((string) $pdf->getTmpFile());

        if (!$content) {
            throw new \Exception("Failed to read the filled PDF content.");
        }

        // Upload directly to S3
        $result = Storage::disk('s3')->put('apmaas/' . $s3FileName, $content, 'public');

        return true; // Indicate success
    }

    public function addNotesToJob( Request $req )
    {
        $notes = $req->post('notes');
        $jobId = $req->post('jobId');

        $jobInfo = OrderJobsStatus::where('job_id', $jobId)->first();
        $jobInfo->notes = $notes;
        $jobInfo->save();

        return response()->json([
            'status' => true
        ]);
    }

    public function dispatchJob( Request $req )
    {        
        $serverId = $req->post('serverId');
        $jobId = $req->post('jobId');
        $byType = $req->post('byType');
        $service_copy_link = '';
        
        $serveInfo = ($byType == OrderStatus::STATUS_BY_TYPE_STAFF) ? admin::find($serverId) : ProcessServer::find($serverId);
        $jobInfo = OrderJobsStatus::where('job_id', $jobId)->with('order')->first();
        $jobInfo->vendor_id = $serverId;
        $jobInfo->vendor_role = $byType;
        $jobInfo->save();

        order::where('id', $jobInfo->order_id)
        ->update(['status' => order::STATUS_PENDING]);

        $str = '';
        $docs = document::where('order_id', $jobInfo->order_id)->get();
        foreach ($docs as $doc) {
            $str .= $doc->d_title . "\n";
        }
        $serve = serve::where('order_id', $jobInfo->order_id)->get();

        $receivedId = ProcessServerStatus::where('type', 'dispatched')->first();
        $existingStatus = OrderStatus::where('job_number',$jobId)->where('status_id',$receivedId->id)->first();

        if($existingStatus){
            return response()->json([
                'status' => false,
                'message' => 'You Have Already Dispatched This Job'
            ], 404);
        }

        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $jobInfo->order_id;
        $orderStatus->job_number = $jobId;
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

        // ***************pdf generate start **********************
            
        $printRequest = new Request([
            'serverId' => $serverId,
            'byType' => $byType
        ]);
        $pageController = new PageManageController();
        $response = $pageController->print_service_copy($printRequest, $jobId);
        $responseData = $response->getData(true);
        $service_copy_link = $responseData['status'] ? $responseData['service_copy_link'] : null;
          
          
        // ***************pdf generate end **********************


        $subject = 'You Have A New ' . $jobInfo->attempt_type . ': ' . $jobInfo->order_number . '; from Countrywide Process, LLC';
        $mail = Mail::send('client.mail.dispatchemail', ['serve' => $serve, 'orderid' => $jobInfo->order_number, 'id' => $jobInfo->order_id, 'jobInfo' => $jobInfo, 'str' => $str, 'service_copy_link' => $service_copy_link], function ($message) use ($subject) {
            $message->to(env('ADMIN_INFO_EMAIL'))->subject($subject);
        });

        $mail = Mail::send('client.mail.dispatchemail', ['serve' => $serve, 'orderid' => $jobInfo->order_number, 'id' => $jobInfo->order_id, 'jobInfo' => $jobInfo, 'str' => $str, 'service_copy_link' => $service_copy_link], function ($message) use ($serveInfo) {
            $message->to($serveInfo->email)->subject("Order Dispatch");
        });
    }

    public function subpoenaDispatchJob(Request $req){
 
        $serverId = $req->post('serverId');
        $jobId = $req->post('jobId');
        $byType = $req->post('byType');
 
        $jobInfo = OrderJobsStatus::where('job_id', $jobId)->with('order')->first();
 
        if($byType == OrderStatus::STATUS_BY_TYPE_VENDOR){
            $serveInfo = ProcessServer::find($serverId);
 
        }else if($byType == OrderStatus::STATUS_BY_TYPE_STAFF){
            $serveInfo = admin::find($serverId);
        }
 
        if($req->tab == Document::COURT_DISPATCH)
        {
            $jobInfo->court_dispatch_vendor_id = $serverId;
            $jobInfo->court_dispatch_vendor_role = $byType;
 
        }else if($req->tab == Document::SERVICE_DISPATCH)
        {
            $jobInfo->vendor_id = $serverId;
            $jobInfo->vendor_role =  $byType;
        }
       
        $jobInfo->save();
 
        order::where('id', $jobInfo->order_id)
        ->update(['status' => order::STATUS_PENDING]);
 
        $str = '';
        $docs = document::where('order_id', $jobInfo->order_id)->get();
        foreach ($docs as $doc) {
            $str .= $doc->d_title . "\n";
        }
        $serve = serve::where('order_id', $jobInfo->order_id)->get();
        $receivedId = SubpoenaStatus::where('type', 'dispatched')->first();
 
        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $jobInfo->order_id;
        $orderStatus->job_number = $jobId;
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
 
        $subject = 'You Have A New ' . $jobInfo->attempt_type . ': ' . $jobInfo->order_number . '; from Countrywide Process, LLC';
        $mail = Mail::send('client.mail.dispatchemail', ['serve' => $serve, 'orderid' => $jobInfo->order_number, 'id' => $jobInfo->order_id, 'jobInfo' => $jobInfo, 'str' => $str], function ($message) use ($subject) {
            $message->to(env('ADMIN_INFO_EMAIL'))->subject($subject);
        });
 
        $mail = Mail::send('client.mail.dispatchemail', ['serve' => $serve, 'orderid' => $jobInfo->order_number, 'id' => $jobInfo->order_id, 'jobInfo' => $jobInfo, 'str' => $str], function ($message) use ($serveInfo) {
            $message->to($serveInfo->email)->subject("Order Dispatch");
        });
    }

    public function orderSupportEmail( Request $request )
    {

        $orderId = $request->input('orderId');
        $messageBody = $request->input('message');

        $adminInfo = admin::find(session('admin_id'));

        Mail::send('client.mail.orderSupport', ['email' => $adminInfo->email, 'orderId' => $orderId, 'body' => $messageBody], function ($message) use ($adminInfo, $orderId) {
            $message->to(env('ADMIN_EMAIL'))->subject("Support for Order Id: #" . $orderId);
        });

        return redirect()->back();
    }

    public static function chargeJob($orderId, $amount)
    {
        $orderInfo = order::find($orderId);

        $apiKey = env('STAX_BACKEND_KEY');

        $customerId = '';
        $paymentToken = '';
        $apiEndpoint = env('STAX_BACKEND_ENDPOINT') . 'charge';

        $userInfo = admin::with('adminInfo')->find($orderInfo->user_id);
        if ($userInfo->role == admin::ROLE_OWNER_ADMIN || $userInfo->role == admin::ROLE_SUPER_ADMIN) {
            $customerId = $userInfo->adminInfo->stax_customer_id;
            $paymentToken = $userInfo->adminInfo->payment_token;
        } else {
            $ownerInfo = admin::with('adminInfo')->find($userInfo->owner_id);
            $paymentToken = $ownerInfo->adminInfo->payment_token;
            $customerId = $ownerInfo->adminInfo->stax_customer_id;
        }

        $arr = [
            'payment_method_id' => "$paymentToken",
            "total" => $amount,
            "pre_auth" => true,
            "meta" => [
                'poNumber' => $customerId,
                'payment_note' => "Billing CHarge"
            ]
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $apiEndpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arr));


        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Bearer $apiKey",
            "Accept: application/json"
        ));

        $response = curl_exec($ch);

        curl_close($ch);

        return json_decode($response, true);
    }

    public function edit_draft_order($id)
    {
        $order = order::with('case')->where('status', 'draft')->find($id);

        session()->put('order_id', $id);
        session()->put('case_id', $order->case_id);
        session()->put('step', $order->step);

        if ($order->doc_check) {
            session()->put('doc_check', true);
        }

        if ($order->add_check) {
            session()->put('add_check', true);
        }

        if ($order->order_type == order::TYPE_PROCESS_SERVING) {
            return redirect('place-order');
        } else if ( $order->order_type == order::TYPE_ERECORDING_FORM )
        {
            return redirect('e-recording-order');
        }
        else{
             return redirect('subpoena-order');
        }
    }

    public function del_order(Request $req, $id)
    {
        if ($req->ajax()) {
            $order = order::find($id);
            $order->delete();
            return true;
        }
        return abort(404);
    }

    public function save_as_draft()
    {
        $order = Order::find(session('order_id'));
        $order->status = 'draft';
        $order->save();

        session()->forget('order_id');
        session()->forget('case_id');
        session()->forget('step');
        session()->forget('doc_check');
        session()->forget('add_check');
    }

    public function reset_order(Request $request, $type = null)
    {
        session()->forget('order_id');
        session()->forget('case_id');
        session()->forget('step');
        session()->forget('doc_check');
        session()->forget('add_check');
        if($request->type == order::TYPE_ERECORDING_FORM){
            return redirect()->to('e-recording-order');  
        }else if($request->type == order::TYPE_SUBPOENA_FORM){
            return redirect()->to('subpoena-order');  
        }else{  
            return redirect()->to('place-order');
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

    public function hold_until_update(Request $req)
    {
        $order_job_status_id = $req->order_job_status_id;
        $orderJobStatus = OrderJobsStatus::find($order_job_status_id);
        $hold_until_date = $req->displayDate;
        $orderJobStatus->hold_until = $hold_until_date;
        $orderJobStatus->save();

        $statusData = ProcessServerStatus::where('type',  ProcessServerStatus::STATUS_PENDING)->where('execution_type', ProcessServerStatus::HOLD)->first();
        $address = json_decode($orderJobStatus->servee->address, true);
        $normalized = str_replace(['A.M.', 'P.M.'], ['AM', 'PM'], $hold_until_date);
        $datetime = Carbon::createFromFormat('Y-m-d h:i A', $normalized);
        $date = $datetime->toDateString();
        $time = $datetime->format('H:i:s');

        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $orderJobStatus->order_id;
        $orderStatus->job_number = $orderJobStatus->job_id;
        $orderStatus->date = $date;
        $orderStatus->time = $time;
        $orderStatus->timezone = 'Eastern Standard Time';
        $orderStatus->address = $address ? $address[0] : '';
        $orderStatus->status_by = null;
        $orderStatus->status_by_type = null;
        $orderStatus->status_id = $statusData->id;
        $orderStatus->status_name = $statusData->name;
        $orderStatus->child_status_id = 0;
        $orderStatus->child_status_name	= null;
        $orderStatus->field_attempt = false;
        $orderStatus->note = false;
        $orderStatus->email_note = false;
        $orderStatus->related_orders = "[]";
        $orderStatus->save();

        return response()->json([
            'status' => true,
            'message' => 'Hold Until Updated'
        ], 200);
    }

    public function hold_until_update_subpoena(Request $req)
    {
        $order_job_status_id = $req->order_job_status_id;
        $orderJobStatus = OrderJobsStatus::find($order_job_status_id);
        $hold_until_date = $req->displayDate;
        $orderJobStatus->hold_until = $hold_until_date;
        $orderJobStatus->save();

        $statusData = SubpoenaStatus::where('type',  SubpoenaStatus::STATUS_PENDING)->where('execution_type', SubpoenaStatus::HOLD)->first();
        $address = json_decode($orderJobStatus->servee->address, true);
        $normalized = str_replace(['A.M.', 'P.M.'], ['AM', 'PM'], $hold_until_date);
        $datetime = Carbon::createFromFormat('Y-m-d h:i A', $normalized);
        $date = $datetime->toDateString();
        $time = $datetime->format('H:i:s');

        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $orderJobStatus->order_id;
        $orderStatus->job_number = $orderJobStatus->job_id;
        $orderStatus->date = $date;
        $orderStatus->time = $time;
        $orderStatus->timezone = 'Eastern Standard Time';
        $orderStatus->address = $address ? $address[0] : '';
        $orderStatus->status_by = null;
        $orderStatus->status_by_type = null;
        $orderStatus->status_id = $statusData->id;
        $orderStatus->status_name = $statusData->name;
        $orderStatus->child_status_id = 0;
        $orderStatus->child_status_name	= null;
        $orderStatus->field_attempt = false;
        $orderStatus->note = false;
        $orderStatus->email_note = false;
        $orderStatus->related_orders = "[]";
        $orderStatus->save();

        return response()->json([
            'status' => true,
            'message' => 'Hold Until Updated'
        ], 200);
    }

    public function hrg_depo_update(Request $req)
    {
        $order_job_status_id = $req->order_job_status_id;
        $orderJobStatus = OrderJobsStatus::find($order_job_status_id);
        $hrg_depo_date = trim($req->displayDate);
        $hrg_depo_date = trim(str_replace(['A.M.', 'P.M.', 'a.m.', 'p.m.'], ['AM', 'PM', 'AM', 'PM'], $hrg_depo_date));
        if (empty($hrg_depo_date)) {
            $orderJobStatus->hrg_depo = '';
            $orderJobStatus->hearing_date = '';
            $orderJobStatus->hearing_time = '';
        }else {
            $orderJobStatus->hrg_depo = $hrg_depo_date;            
            $dt = \DateTime::createFromFormat('Y-m-d h:i A', $hrg_depo_date);
            if ($dt !== false) {
                $orderJobStatus->hearing_date = $dt->format('Y-m-d');
                $orderJobStatus->hearing_time = $dt->format('H:i');
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid date/time format.'
                ], 400);
            }
        }
        $orderJobStatus->save();
        return response()->json([
            'status' => true,
            'message' => 'Hrg/Depo Updated'
        ], 200);
    }

    public function dept_div_update(Request $req)
    {
        $order_job_status_id = $req->order_job_status_id;
        $orderJobStatus = OrderJobsStatus::find($order_job_status_id);
        $dept_div_date = $req->selectedData;
        $orderJobStatus->dept_div = $dept_div_date;
        $orderJobStatus->save();

        $servee = serve::find($orderJobStatus->servee_id);
        $servee->dept = $dept_div_date;
        $servee->save();

        return response()->json([
            'status' => true,
            'message' => 'Dept/Div Updated'
        ], 200);
    }

    public function orderJobStatusProofTypeUpdate(Request $req)
    {
        $order_job_status_id = $req->order_job_status_id;
        $orderJobStatus = OrderJobsStatus::find($order_job_status_id);
        $proof_type_id = $req->selectedData;
        $orderJobStatus->proof_type_id = $proof_type_id;
        $orderJobStatus->save();

        $order = order::find($orderJobStatus->order_id);

        PosInformation::where('order_job_status_id', $order_job_status_id)->delete();

        document::where('order_id', $order->id)->where('servee_id', $orderJobStatus->servee_id)->where('pos', 1)->delete();
        return response()->json([
            'status' => true,
            'message' => 'Proof Type Updated'
        ], 200);
    }

    public function dispatchDetailsUpdate(Request $req)
    {
        $validatedData = $req->validate([
            'servee_name' => 'required|string|max:255',
            'capacity'    => 'required',
        ], [
            'servee_name.required' => 'The Party to Serve field is required.',
            'capacity.required'    => 'The Capacity field is required.',
        ]);

        $orderJobStatusDetails = OrderJobsStatus::find($req->orderJobStatusID);
        $serveeDetails = serve::find($orderJobStatusDetails->servee_id);
        $serveeDetails->p_t_serve = $validatedData['servee_name'];
        $serveeDetails->role = $validatedData['capacity'];
        $serveeDetails->save();
        if (!empty($req->office_id)) {
            $orderJobStatusDetails->office_id = $req->office_id;
            $orderJobStatusDetails->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Order Details Updated'
        ], 200);
    }

    public function subpoenaDispatchDetailsUpdate(Request $req){
        
        $orderJobStatusDetails = OrderJobsStatus::find($req->orderJobStatusID);

        if($req->tab == 'serviceDispatch'){
            $validatedData = $req->validate([
                'operator_id'    => 'required',
                'servee_name' => 'required|string|max:255',
                'capacity'    => 'required'
            ], [
                'operator_id.required'    => 'The Operator field is required.',
                'servee_name.required' => 'The Party to Serve field is required.',
                'operator_id.required'    => 'The Operator field is required.'
            ]);
            
        }else if($req->tab == 'courtDispatch'){
            $validatedData = $req->validate([
                'location' => 'required|string|max:255',
                'operator_id'    => 'required',
            ], [
                'location.required' => 'The Court name field is required.',
                'operator_id.required'    => 'The Operator field is required.',
            ]);
        }
        
        $orderJobStatusDetails->operator_id = isset($validatedData['operator_id']) ? $validatedData['operator_id'] :  $orderJobStatusDetails->operator_id;

        if(isset($validatedData['location'])){
            $courtDetails = Court::find($orderJobStatusDetails->order->non_ca_court);
            $courtDetails->court_name = $validatedData['location'];
            $courtDetails->save();
        }
       
        $serveeDetails = serve::find($orderJobStatusDetails->servee_id);
        $serveeDetails->p_t_serve = isset($validatedData['servee_name']) ? $validatedData['servee_name'] : $serveeDetails->p_t_serve;
        $serveeDetails->role = isset($validatedData['capacity']) ? $validatedData['capacity'] : $serveeDetails->role ;
        $serveeDetails->save();

        if (!empty($req->office_id)) {
            $orderJobStatusDetails->office_id = $req->office_id;
            $orderJobStatusDetails->save();
        }

        return response()->json([
            'status' => true,
            'message' => 'Order Details Updated'
        ], 200);
    }

    public function orderJobSettings(Request $req)
    {
        $order_job_status_id = $req->order_job_status_id;
        $keys = $req->keys;
        $text = $this->convertToCamelCase($keys);
        $value = $req->value;
        if ($value == '1') {
            $mailNotificationText = $text.' has been added into work order';
        }
        else {
            $mailNotificationText = $text.' has been removed from work order';
        }
        $orderJobStatus = OrderJobsStatus::find($req->order_job_status_id);
    
        // Update or create the OrderJobSetting record
        $orderJobSetting = OrderJobSettings::updateOrCreate(
            [
                'order_job_status_id' => $order_job_status_id,
                'keys' => $keys // This assumes you're storing proof_type_id as a key
            ],
            [
                'value' => $value
            ]
        );

        $mail = Mail::send('client.mail.orderJobSettingsEmail', [
            'orderid' => $orderJobStatus['job_id'],
            'mailNotificationText' => $mailNotificationText
        ], function ($message) use ($order_job_status_id) {
            $recipients = [
                env('ADMIN_ORDER_EMAIL'),
                env('ADMIN_ORDER_EMAIL_CWP'),
                env('ADMIN_ORDER_EMAIL_FILENSERVE')
            ];
            
            $message->to($recipients)->subject("Order job Settings updated");
        });

        if ($mail) {

            return response()->json([
                'status' => true,
                'text' => $text,
                'message' => 'Mail sent successfully'
            ], 200);
        }
        else {

            return response()->json([
                'status' => false,
                'message' => 'Mail has not snet'
            ], 404);
        }
    }


    public function convertToCamelCase($string)
    {
        if (strpos($string, '_') !== false) {
            // Replace underscores with spaces
            $string = str_replace('_', ' ', $string);

            // Capitalize the first letter of each word
            $string = ucwords($string);
        } else {
            // Capitalize the first letter of the string
            $string = ucfirst($string);
        }

        return $string;
    }

    public function orderJobStatusAddressUpdate(Request $req)
    {
        // Define validation rules
        $validator = Validator::make($req->all(), [
            'order_job_status_id' => 'required|exists:order_job_status,id',
            'job_status_address' => 'required|string',
            'job_status_city' => 'required|string',
            'job_status_state' => 'required|string',
            'job_status_zip_code' => 'required|string',
            'job_status_name' => 'required|string',
            'job_status_b_id' => 'required|string',
            'job_status_firm_name' => 'required|string'
        ]);
    
        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()->all()
            ], 422);
        }
    
        // Validation passed, update the order job status
        $orderJobStatus = OrderJobsStatus::find($req->order_job_status_id);
        if (!$orderJobStatus) {
            return response()->json([
                'status' => false,
                'message' => 'Order job status not found'
            ], 404);
        }

        $order_job_status_id = $req->order_job_status_id;
        $orderJobStatus = OrderJobsStatus::find($order_job_status_id);
        $OrderAttorneyAddress = OrderAttorneyAddress::where('order_job_status_id', $order_job_status_id)->first();
        $OrderAttorneyAddress->address = $req->job_status_address;
        $OrderAttorneyAddress->state = $req->job_status_state;
        $OrderAttorneyAddress->city = $req->job_status_city;
        $OrderAttorneyAddress->zip = $req->job_status_zip_code;
        $OrderAttorneyAddress->name = $req->job_status_name;
        $OrderAttorneyAddress->b_id = $req->job_status_b_id;
        $OrderAttorneyAddress->firm_name = $req->job_status_firm_name;
        $OrderAttorneyAddress->save();

        $mail = Mail::send('client.mail.orderStatusAddressUpdateEmail', [
            'orderid' => $orderJobStatus['job_id'],
            'address' => $req->job_status_address,
            'city' => $req->job_status_city,
            'state' => $req->job_status_state,
            'zip_code' => $req->job_status_zip_code,
            'name' => $req->job_status_name,
            'b_id' => $req->job_status_b_id,
            'firm_name' => $req->job_status_firm_name,
        ], function ($message) use ($orderJobStatus) {
            $recipients = [
                env('ADMIN_ORDER_EMAIL'),
                env('ADMIN_ORDER_EMAIL_CWP'),
                env('ADMIN_ORDER_EMAIL_FILENSERVE')
            ];
            
            $message->to($recipients)->subject("Order job status updated");
        });

        if ($mail) {

            return response()->json([
                'status' => true,
                'message' => 'Mail sent successfully'
            ], 200);
        }
        else {

            return response()->json([
                'status' => false,
                'message' => 'Mail has not snet'
            ], 404);
        }
    }

    public function final_step(Request $req)
    {
        $userInfo = admin::with('adminInfo')->find(session('admin_id'));
        $order = Order::with('case', 'documents', 'parties', 'servees', 'serveAddress', 'plaintiffParty', 'defendantParty')->find(session('order_id'));

        $attemptType = [];
        $attemptTime = [];

        foreach ($req->input('attempt_type') as $key => $arr) {
            foreach ($arr as $key2 => $val) {
                $attemptType[] = $val;
                $attemptTime[] = $req->input('optradio')[$key][$key2];
            }
        }

        $order->attempt_type = json_encode($attemptType);
        $order->attempt_time = json_encode($attemptTime);
        $order->internal_reference_number = $req->input('irn');
        $order->notification = $req->input('notification');
        $order->status = order::STATUS_PENDING;
        $order->save();

        if (!empty($req->users)) {
            foreach($req->users as $data){
                $notify = new OrderNotify();
                $notify->user_id = $data;
                $notify->order_id = session('order_id');
                $notify->save();
            }
        }

        $attroeny = Attorney::where('name', $order->case->attorney)->first();

        $xmlservenodes = '';

        $attemptTimeArr = [];
        $attemptDateArr = [];
                                            
        // Accessing prices for a specific order type
        $orderType = order::TYPE_PROCESS_SERVING;

        $routine_price = config("prices.{$orderType}.routine");
        $urgent_price = config("prices.{$orderType}.urgent");
        $priority_price = config("prices.{$orderType}.priority");
        $on_demand_price = config("prices.{$orderType}.on_demand");

        foreach ($order->servees as $serveeKey => $serve) 
        {
            $addresses = json_decode($serve->address, true);
            $states = json_decode($serve->state, true);
            $units = json_decode($serve->unit, true);
            $zips = json_decode($serve->zip, true);
            $cities = json_decode($serve->city, true);
            $attemptType = json_decode($order->attempt_type, true);
            $attemptTime = json_decode($order->attempt_time, true);
            $businessName = json_decode($serve->business_name, true);
            $businessTypes = json_decode($serve->type, true);

            foreach ($addresses as $key => $address) {
                $priceZone =  isset($zips[$key]) ? PriceZone::where('zip_code', $zips[$key])->first() : null;

                $chargeName = 'Routine Service';

                $price = $routine_price;
    
                if (!empty($priceZone)) {
                    $price = $priceZone->routine;
                    $chargeName = 'Routine Service';

                    switch ($attemptType[$serveeKey]) {
                        case 'urgent':
                            $price = $priceZone->urgent;
                            $chargeName = 'Urgent Service';
                            break;
                        case 'priority':
                            $price = $priceZone->priority;
                            $chargeName = 'Priority Service';
                            break;
                        case 'on demand':
                            $price = $priceZone->on_demand;
                            $chargeName = 'On Demand Service';
                            break;
                    }
                } else {
                    switch ($attemptType[$serveeKey]) {
                        case 'urgent':
                            $price = $urgent_price;
                            $chargeName = 'Urgent Service';
                            break;
                        case 'priority':
                            $price = $priority_price;
                            $chargeName = 'Priority Service';
                            break;
                        case 'on demand':
                            $price = $on_demand_price;
                            $chargeName = 'On Demand Service';
                            break;
                    }
                }

                serve::where('id', $serve->id)
                    ->update([
                        'amount' => $price,
                        'attempt_type' => $chargeName,
                    ]);

                $busName = !empty($businessName[$key]) ? $businessName[$key] : '';
                $addressType = !empty($businessTypes[$key]) ? $businessTypes[$key] : '';
                $unit = !empty($units[$key]) ? $units[$key] : '';

                $dept = $serve->dept;
                $hrDate = '';
                $hrTime = '';

                if( !empty($serve->h_date) )  
                {
                    $date = Carbon::parse($serve->h_date);
                    $hrDate = $date->format('Y-m-d');
                    $hrTime = $date->format('H:i');
                }
                

                $addrFull = trim(explode(',', $address)[0]);
                $dateTime = Carbon::createFromFormat('l, F j, Y \a\t g A', $attemptTime[$serveeKey]);

                $attemptDateArr[$serve->p_t_serve] = $dateTime->format('Y-m-d');
                $attemptTimeArr[$serve->p_t_serve] = $dateTime->format('H:i');
                $zip = $zips[$key] ?? '';
    
                $maxOrderId = order::select('order_id')->where('id',session('order_id'))->first();
                $totalServees = count($order->servees);
                if($totalServees > 1){
                    $orderNumber = $maxOrderId->order_id . '-' . str_pad($serveeKey + $key + 1, 2, '0', STR_PAD_LEFT);
                }else{
                    $orderNumber = $maxOrderId->order_id;
                }
                do {
                    $jobNum = mt_rand(1000000, 9999999);
        
                    $exists = OrderJobsStatus::where('job_id', $jobNum)->exists();
                } while ($exists);
        
                $receivedId = ProcessServerStatus::where('type', 'received')->first();
        
                $orderStatus = new OrderStatus();
                $orderStatus->order_id = session('order_id');
                $orderStatus->job_number = $jobNum;
                $orderStatus->date = date('Y-m-d');
                $orderStatus->time = date('H:i:s');
                $orderStatus->status_id = $receivedId->id;
                $orderStatus->child_status_id = 0;
                $orderStatus->related_orders = "[]";
                $orderStatus->field_attempt = 0;
                $orderStatus->internal = 0;
                $orderStatus->save();
        
                $zipInfo = ZipData::where('zipcode', $zip)->first();
                $zipEmail = '';
                if (!empty($zipInfo)) {
                    $zipEmail = $zipInfo->complaint_email;
                }
        
                $amount = $price;
                $attemptTypeCharge = $chargeName;
    
                $processServerID = null;
                if (!empty($zipEmail)) {
                    $processServer = ProcessServer::where('email', $zipEmail)->first();
                }
        
                if( !empty($processServer) )
                {
                    $receivedId = ProcessServerStatus::where('type', 'dispatched')->first();
        
                    $processServerID = $processServer->id;
                    $orderStatus = new OrderStatus();
                    $orderStatus->order_id = session('order_id');
                    $orderStatus->job_number = $jobNum;
                    $orderStatus->date = date('Y-m-d');
                    $orderStatus->time = date('H:i:s');
                    $orderStatus->status_id = $receivedId->id;
                    $orderStatus->child_status_id = 0;
                    $orderStatus->related_orders = "[]";
                    $orderStatus->field_attempt = 0;
                    $orderStatus->internal = 0;
                    $orderStatus->save();                            
                }
                $serveeId = $serve->id;
                $courtDocCategory = '';
                $court_defined_category = document::select('type','d_title')->where('order_id',session('order_id'))->where('s_no',$serve->id)->first();
                if($court_defined_category){
                    $courtDocCategory = CourtDefinedDocument::where('category',$court_defined_category->type)->where('document',$court_defined_category->d_title)->first();
                }

                $orderJobStatus = new OrderJobsStatus();
                $orderJobStatus->order_number = $orderNumber;
                $orderJobStatus->order_id = $order->id;
                $orderJobStatus->job_id = $jobNum;
                $orderJobStatus->servee_id = $serveeId;
                $orderJobStatus->attempt_date = $dateTime->format('Y-m-d');
                $orderJobStatus->attempt_time = $dateTime->format('H:i');
                $orderJobStatus->business_name = !empty($busName) ? $busName : 'N/A';
                $orderJobStatus->address_type = !empty($addressType) ? $addressType : 'N/A';
                $orderJobStatus->unit = !empty($unit) ? $unit : 'N/A';
                $orderJobStatus->address = !empty($addrFull) ? $addrFull : 'N/A';
                $orderJobStatus->state = !empty($cities[$key]) ? $cities[$key] : 'N/A';
                $orderJobStatus->city = !empty($states[$key]) ? $states[$key] : 'N/A';
                $orderJobStatus->zip_code = !empty($zips[$key]) ? $zips[$key] : 'N/A';
                $orderJobStatus->hearing_date = !empty($hrDate) ? $hrDate : '';
                $orderJobStatus->hearing_time = !empty($hrTime) ? $hrTime : '';
                $orderJobStatus->dept_div = !empty($dept) ? $dept : 'N/A';
                $orderJobStatus->instructions = !empty($serve->s_inst) ? $serve->s_inst : 'N/A';
                $orderJobStatus->attempt_type = $attemptTypeCharge;
                $orderJobStatus->amount = $amount;
                $orderJobStatus->total_service_fees = $amount;
                $orderJobStatus->proof_type_id = $courtDocCategory && $courtDocCategory->proof_type_id ? $courtDocCategory->proof_type_id : null;
                $orderJobStatus->save();
        
                $attorney_info = $order->attorney->attorney_info;
        
                $orderAttorneyAddress = new OrderAttorneyAddress();
                $orderAttorneyAddress->order_job_status_id = $orderJobStatus->id;
                $orderAttorneyAddress->name = $attorney_info->name;
                $orderAttorneyAddress->b_id = $attorney_info->b_id;
                $orderAttorneyAddress->firm_name = $attorney_info->firm_name;
                $orderAttorneyAddress->attorney_id = $attorney_info->id;
                $orderAttorneyAddress->address = $attorney_info->street_address;
                $orderAttorneyAddress->state = $attorney_info->state;
                $orderAttorneyAddress->zip = $attorney_info->zip;
                $orderAttorneyAddress->city = $attorney_info->city;
                $orderAttorneyAddress->save();

                if($serve->file_proof == 'yes'){
                    OrderJobSettings::updateOrCreate(
                         [
                            'order_job_status_id' => $orderJobStatus->id,
                            'keys' => 'file_proof'
                         ],
                         ['value' => '1']
                     );
                 }
                 if($serve->notarize == 'yes'){
                     OrderJobSettings::updateOrCreate(
                         [
                            'order_job_status_id' => $orderJobStatus->id,
                            'keys' => 'notarize'
                         ],
                         ['value' => '1']
                     );
                 }
            }

        }

        
        $docs = document::where('order_id',$order->id)->get();        
        $serve = serve::where('order_id',$order->id)->get();
        $attempt_types = json_decode($order->attempt_type, true); // Decode the attempt_type JSON
        $billcode = !empty($order->b_code) ? $order->b_code : "N/A";
        $orderId = session('order_id');
        $notify = OrderNotify::where('order_id',$orderId)->get();
        foreach($notify as $notifydata){
            $userEmail = Admin::where('id',$notifydata->user_id)->first();
            $mail = Mail::send('client.mail.orderEmail', ['docs' => $docs, 'serve' => $serve, 'attempt_types' => $attempt_types, 'billcode' => $billcode, 'order' => $order], function ($message) use ($req, $order, $userEmail) {
                $message->to($userEmail->email)->subject("Process Serving Order Confirmation: for: " . $order->plaintiffParty->name .  " _vs_ "  . $order->defendantParty->name . ", Case#" . $order->case->case_no);
            });
         
        }

        $mail = Mail::send('client.mail.orderEmail', ['docs' => $docs, 'serve' => $serve, 'attempt_types' => $attempt_types, 'billcode' => $billcode, 'order' => $order], function ($message) use ($req, $order) {
            $message->to(env('ADMIN_ORDER_EMAIL'))->subject("Process Serving Order Confirmation: for: " . $order->plaintiffParty->name .  "_vs_"  . $order->defendantParty->name . ", Case#" . $order->case->case_no);
        });        

        $orderId = session()->get('order_id');
           
        session()->forget('order_id');
        session()->forget('case_id');
        session()->forget('doc_check');
        session()->forget('add_check');
        session()->forget('step');

        return ['success' => true, 'order_id' => $orderId];
    }

    public function order_details_view(Request $req, $id)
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
             foreach($order['orderInfo']->jobStatus as $key => $value)
             {
                  $jobid[$value->job_id] = $value;
             }

        } catch (SoapFault $fault) {
            Bugsnag::notifyException($fault);
        }

        return view('client.order_details', compact('order', 'id', 'jobid'));
    }


    public function sendEmail($id)
    {
        $orderjobstatus = OrderJobsStatus::where('id', $id)->first();
        $orders = order::with('user')->where('id', $orderjobstatus->order_id)->first();
     
        $scproof = "";
        $invoicelnk = route('downloadInvoice', ['id' => $orderjobstatus['job_id']]);
        $mail = Mail::send('client.mail.processPaymentEmail', ['orderid' => $orderjobstatus['job_id'], 'invoicelnk' => $invoicelnk, 'scproof' => $scproof], function ($message) use ($orders) {
            $message->to($orders->user->email)->subject("Job has been completed");
        });
        
        return back()->with('success', 'Email Send Successfully');
    }

    public function downloadFile($fileName, $fileContent)
    {
        $file = fopen($fileName, 'w');

        // Check if the file was opened successfully
        if ($file) {
            // Write data to the file
            fwrite($file, base64_decode($fileContent));

            // Close the file
            fclose($file);

            // Set appropriate headers for file download
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $fileName . '"');
            header('Content-Length: ' . filesize($fileName));

            // Read the file and output its content to the browser
            readfile($fileName);

            // Optionally, you can delete the file after download
            unlink($fileName);

            exit; // Stop further execution
        } else {
            echo "Unable to open file '$fileName' for writing.";
        }
    }

    public function getS3File($fileName)
    {
        $fileName = base64_decode($fileName);
        $filename = 'apmaas/' . $fileName;

        try {
            // Get the file content from S3 using Laravel Storage
            $fileContent = Storage::disk('s3')->get($filename);
            $mimeType = Storage::disk('s3')->mimeType($filename);

            // Send appropriate headers for file download
            return Response::make($fileContent, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($filename) . '"',
            ]);
        } catch (Exception $e) {
            // Handle the exception if needed
            return redirect('/')->with('error', 'File not found.');
        }
    }

    public function getOrderFile($documentId)
    {
        $document = OrderFile::find($documentId);

        if (empty($document)) return redirect('/');

        $filename = 'apmaas/' . $document->file_path;

        try {
            // Get the file content from S3 using Laravel Storage
            $fileContent = Storage::disk('s3')->get($filename);
            $mimeType = Storage::disk('s3')->mimeType($filename);

            // Send appropriate headers for file download
            return Response::make($fileContent, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($filename) . '"',
            ]);
        } catch (Exception $e) {
            // Handle the exception if needed
            return redirect('/')->with('error', 'File not found.');
        }
    }

    public function getStorageFile($documentId)
    {
        $document = document::find($documentId);

        if (empty($document)) return redirect('/');

        $filename = 'apmaas/' . $document->document;

        try {
            // Get the file content from S3 using Laravel Storage
            $fileContent = Storage::disk('s3')->get($filename);
            $mimeType = Storage::disk('s3')->mimeType($filename);

            // Send appropriate headers for file download
            return Response::make($fileContent, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($filename) . '"',
            ]);
        } catch (Exception $e) {
            // Handle the exception if needed
            return redirect('/')->with('error', 'File not found.');
        }
    }

    public function downloadLdmaxAttatchments3($attatchmentId)
    {
        $jxml = "<?xml version=\"1.0\" ?>
                    <auth>
                        <ldapikey>" . env("LDMAX_API_KEY") . "</ldapikey>
                        <custid>cw</custid>
                        <func>FETCHSCANINFO</func>
                        <scanid>" . $attatchmentId . "</scanid>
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
            $arr = json_decode(json_encode($res), true);

            $arr = $arr['Scan'];

            // Set AWS credentials for the current operation
            config([
                'filesystems.disks.s3.key' => $arr['awskey'],
                'filesystems.disks.s3.secret' => $arr['awssecretkey'],
                'filesystems.disks.s3.region' => $arr['awsregion'],
                'filesystems.disks.s3.bucket' => $arr['bucketname'],
                'filesystems.disks.s3.endpoint' => $arr['awsendpoint'],
            ]);

            $filename = $arr['filename'];

            // Get the file content from S3 using Laravel Storage
            try {
                $fileContent = Storage::disk('s3')->get($filename);
                $mimeType = Storage::disk('s3')->mimeType($filename);

                // Send appropriate headers for file download
                return Response::make($fileContent, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="' . basename($filename) . '"',
                ]);
            } catch (Exception $e) {
                // Handle the exception if needed
                return redirect('/')->with('error', 'File not found.');
            }
        } catch (SoapFault $fault) {
            // Handle SOAP exception if needed
            return redirect('/')->with('error', 'SOAP request failed.');
        }
    }

    public function downloadLdmaxAttatchment($attatchmentId, $fileName)
    {
        $jxml = "<?xml version=\"1.0\" ?>
                    <auth>
                        <ldapikey>" . env("LDMAX_API_KEY") . "</ldapikey>
                        <custid>cw</custid>
                        <func>FETCHSCAN</func>
                        <scanid>" . $attatchmentId . "</scanid>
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
            $arr = json_decode(json_encode($res), true);

            $fileContent = $arr['Scan']['filedata'];

            $this->downloadFile($fileName, $fileContent);
        } catch (SoapFault $fault) {
        }
    }
    
    
    
    public function subpoena_order_step(Request $req)
    {
        $userInfo = admin::with('adminInfo')->find(session('admin_id'));
        $order = Order::with('case', 'documents', 'parties', 'servees', 'serveAddress', 'plaintiffParty', 'defendantParty', 'order_setting', 'attorney')->find(session('order_id'));

        $attemptType = [];
        $attemptTime = [];
        foreach ($req->input('attempt_type') as $key => $arr) {
            foreach ($arr as $key2 => $val) {
                $attemptType[] = $val;
                $attemptTime[] = $req->input('optradio')[$key][$key2];
            }
        }

        $filingAttemptType = [];
        $filingAttemptTime = [];
        foreach ($req->input('attempt_types') as $key => $arr) {
            foreach ($arr as $key2 => $val) {
                $filingAttemptType[] = $val;
                $filingAttemptTime[] = $req->input('optradios')[$key][$key2];
            }
        }

        $order->attempt_type = json_encode($attemptType);
        $order->attempt_time = json_encode($attemptTime);
        $order->filing_attempt_type = json_encode($filingAttemptType);
        $order->filing_attempt_time = json_encode($filingAttemptTime);
        $order->internal_reference_number = $req->input('irn');
        $order->notification = $req->input('notification');
        $order->step = 5;
        $order->status = order::STATUS_PENDING;
        $order->save();
        $orders = OrderSettings::where('order_id',session('order_id'))->first();

        if (!empty($req->users)) {
            foreach($req->users as $data){
                $notify = new OrderNotify();
                $notify->user_id = $data;
                $notify->order_id = session('order_id');
                $notify->save();
            }
        }
        
      

        $attroeny = Attorney::where('name', $order->case->attorney)->first();

        $xmlservenodes = '';
                                            
        // Accessing prices for a specific order type
        $orderType = order::TYPE_SUBPOENA_FORM;

        $routine_price = config("prices.{$orderType}.routine");
        $urgent_price = config("prices.{$orderType}.urgent");
        $priority_price = config("prices.{$orderType}.priority");
        $on_demand_price = config("prices.{$orderType}.on_demand");

        foreach ($order->servees as $serve) {
            $addresses = json_decode($serve->address, true);
            $states = json_decode($serve->state, true);
            $units = json_decode($serve->unit, true);
            $zips = json_decode($serve->zip, true);
            $cities = json_decode($serve->city, true);
            $attemptType = json_decode($order->attempt_type, true);
            $attemptTime = json_decode($order->attempt_time, true);
            $filingAttemptType = json_decode($order->filing_attempt_type, true);
            $filingAttemptTime = json_decode($order->filing_attempt_time, true);
            $businessName = json_decode($serve->business_name, true);
            foreach ($addresses as $key => $address) 
            {
                $priceZone = PriceZone::where('zip_code', $zips[$key])->first();

                $price = $routine_price;
                $chargeName = 'Routine Service';
                $filingChargeName = 'Routine Service';

                if (!empty($priceZone)) {
                    $price = $priceZone->routine;
                    $chargeName = 'Routine Service';

                    switch ($attemptType[$key]) {
                        case 'urgent':
                            $price = $priceZone->urgent;
                            $chargeName = 'Urgent Service';
                            break;
                        case 'priority':
                            $price = $priceZone->priority;
                            $chargeName = 'Priority Service';
                            break;
                        case 'on demand':
                            $price = $priceZone->on_demand;
                            $chargeName = 'On Demand Service';
                            break;
                    }

                    switch ($filingAttemptType[$key]) {
                        case 'urgent':
                            $price = $priceZone->urgent;
                            $filingChargeName = 'Urgent Service';
                            break;
                        case 'priority':
                            $price = $priceZone->priority;
                            $filingChargeName = 'Priority Service';
                            break;
                        case 'on demand':
                            $price = $priceZone->on_demand;
                            $filingChargeName = 'On Demand Service';
                            break;
                    }
                } else {
                    switch ($attemptType[$key]) {
                        case 'urgent':
                            $price = $urgent_price;
                            $chargeName = 'Urgent Service';
                            break;
                        case 'priority':
                            $price = $priority_price;
                            $chargeName = 'Priority Service';
                            break;
                        case 'on demand':
                            $price = $on_demand_price;
                            $chargeName = 'On Demand Service';
                            break;
                    }
                    switch ($filingAttemptType[$key]) {
                        case 'urgent':
                            $price = $urgent_price;
                            $filingChargeName = 'Urgent Service';
                            break;
                        case 'priority':
                            $price = $priority_price;
                            $filingChargeName = 'Priority Service';
                            break;
                        case 'on demand':
                            $price = $on_demand_price;
                            $filingChargeName = 'On Demand Service';
                            break;
                    }                    
                }

                $dateTime = Carbon::createFromFormat('l, F j, Y \a\t g A', $attemptTime[$key]);
                $filingDateTime = Carbon::createFromFormat('l, F j, Y \a\t g A', $filingAttemptTime[$key]);
        
                $serveeAttemptDate = $dateTime->format('Y-m-d');
                $serveeAttemptTime = $dateTime->format('H:i');
                $serveeFilingAttemptDate = $filingDateTime->format('Y-m-d');
                $serveeFilingAttemptTime = $filingDateTime->format('H:i');

                serve::where('id', $serve->id)
                    ->update([
                        'amount' => $price,
                        'attempt_type' => $chargeName,
                        'attempt_date' => $serveeAttemptDate,
                        'attempt_time' => $serveeAttemptTime,
                        'filing_attempt_type' => $filingChargeName,
                        'filing_attempt_date' => $serveeFilingAttemptDate,
                        'filing_attempt_time' => $serveeFilingAttemptTime,
                    ]);

                $busName = !empty($businessName[$key]) ? $businessName[$key] : '';

                $date = Carbon::parse($serve->h_date);

                $hrDate = $date->format('Y-m-d');
                $hrTime = $date->format('H:i');

                $addrFull = trim(explode(',', $address)[0]);

                $docs = OrderFile::where('order_id', session('order_id'))->get();

                foreach ($docs as $doc) {
                    $filename = 'apmaas/' . $doc->file_path;

                    try {
                        // Get the file content from S3 using Laravel Storage
                        $fileContent = Storage::disk('s3')->get($filename);
                        $getcnt = base64_encode($fileContent);
                    } catch (Exception $e) {
                        Bugsnag::notifyException($e);
                        continue;
                    }
                }
            }
        }
        
        $str = '';
        $docs = document::where('order_id', session('order_id'))->get();
        foreach ($docs as $doc) {
            $str .= $doc->d_title . "\n";
        }

        $str2 = '';
        $serve = serve::where('order_id', session('order_id'))->get();
        foreach ($serve as $servedoc) {
            $str2 .= "For: " . $servedoc->p_t_serve . ", " . $servedoc->role . "\n";
            $addresses = json_decode($servedoc->address);
            $str2 .= "At: " . implode("\n", $addresses);
            $str2 .= "\n";
        }
        $orders = Order::with('attorney', 'subpoena_court', 'case', 'documents', 'parties', 'servees', 'serveAddress','plaintiffParty', 'defendantParty','order_setting','subpoena_form.form','ca_court', 'non_ca_courts')->find(session('order_id'))->toArray();
        $serveeId = '';
        foreach( $orders['subpoena_form'] as $key => $value )
        {
            
            foreach( $orders['servees'] as $key2 => $value2 )
            {
                $orders['subpoena_form'][$key]['case_info'] = $orders['case'];
                $orders['subpoena_form'][$key]['ca_court'] = $orders['ca_court'];
                $orders['subpoena_form'][$key]['non_ca_court'] = $orders['non_ca_courts'];
                $orders['subpoena_form'][$key]['non_ca_court_address'] = $orders['non_ca_court_address'];
                $orders['subpoena_form'][$key]['non_ca_court_state'] = $orders['state'];
                $orders['subpoena_form'][$key]['non_ca_court_zipcode'] = $orders['zipcode'];
                $orders['subpoena_form'][$key]['non_ca_court_city'] = $orders['city'];
                $orders['subpoena_form'][$key]['country'] = $orders['country'];
                $orders['subpoena_form'][$key]['attorney_for'] = $orders['attorney_for'];
                $orders['subpoena_form'][$key]['plaintiff_name'] = $orders['plaintiff_name'];
                $orders['subpoena_form'][$key]['defendant_name'] = $orders['defendant_name'];
            
                
                
                if( $value2['id'] == $value['servee_id'] )
                {
                    $orders['subpoena_form'][$key]['servee_info'] = $value2;
                }
            }

            foreach ($orders['order_setting'] as $key2 => $value2) {
                if ($value2['servee_id'] == $value['servee_id']) {
                    if ($value['form']['id'] == 1 && $value2['keys'] == 'records') {
                    } else {
                        $orders['subpoena_form'][$key]['order_settings_info'][$value2["keys"]] = $value2;
                    }
                }
            }
        }

        $zipInfo = ZipData::where('zipcode', $orders['subpoena_court']['zip_code'])->first();
        $orderNumStr = '';

        foreach ($orders['servees'] as $key => $value) 
        {
            $addresses = json_decode($value['address'], true);
            $addrFull = explode(',', $addresses[0]);
            $addrFull = trim($addrFull[0]);
            $states = json_decode($value['state'], true);
            $units = json_decode($value['unit'], true);
            $zips = json_decode($value['zip'], true);
            $cities = json_decode($value['city'], true);
            $addressType = json_decode($value['type'], true);
            do {
                $orderNumber = 'SD' . mt_rand(1000000, 9999999);

                $exists = OrderJobsStatus::where('order_number', $orderNumber)->exists();
            } while ($exists);

            
            do {
                $jobID = mt_rand(1000000, 9999999);

                $exists = OrderJobsStatus::where('job_id', $jobID)->exists();
            } while ($exists);

            $address = json_decode($value['address'], true);

            $orderNumStr .= $key != 0 ? ', ' . $orderNumber : $orderNumber;

            $orderJobStatus = new OrderJobsStatus();
            $orderJobStatus->order_number = $orderNumber;
            $orderJobStatus->order_id = $order->id;
            $orderJobStatus->job_id = $jobID;
            $orderJobStatus->servee_id = $value['id'];
            $orderJobStatus->address = $addrFull  ? $addrFull : 'N/A';
            $orderJobStatus->address_type = $addressType[0] ? $addressType[0] : 'N/A';
            $orderJobStatus->unit = $units[0] ? $units[0] : 'N/A';
            $orderJobStatus->state =$states[0] ? $states[0] : 'N/A';
            $orderJobStatus->city = $cities[0] ? $cities[0] : 'N/A';
            $orderJobStatus->zip_code = $zips[0] ? $zips[0] : 'N/A';
            $orderJobStatus->attempt_type = $value['attempt_type'];
            $orderJobStatus->attempt_date = $value['attempt_date'];
            $orderJobStatus->attempt_time = $value['attempt_time'];
            $orderJobStatus->filing_attempt_type = $value['filing_attempt_type'];
            $orderJobStatus->filing_attempt_date = $value['filing_attempt_date'];
            $orderJobStatus->filing_attempt_time = $value['filing_attempt_time'];
            $orderJobStatus->dept_div = $value['dept'];            
            $orderJobStatus->proof_type_id = 8;
            $orderJobStatus->instructions = $value['s_inst'];
            $orderJobStatus->ldmax_id = NULL;
            $orderJobStatus->job_details = NULL;
            $orderJobStatus->amount = $value['amount'];
            $orderJobStatus->total_service_fees = $value['amount'];
            $orderJobStatus->save();

            $servee = serve::find($value['id']);
            if (!empty($servee->proof)) {
                $orderJobSetting = new OrderJobSettings();
                $orderJobSetting->order_job_status_id = $orderJobStatus->id;
                $orderJobSetting->keys = 'file_proof';
                $orderJobSetting->value = 1;
                $orderJobSetting->save();
            }

            $attorney_info =  OrderAttorneyAddress::where('order_id', session('order_id'))->first();

            $orderAttorneyAddress = new OrderAttorneyAddress();
            $orderAttorneyAddress->order_id = session('order_id');
            $orderAttorneyAddress->order_job_status_id = $orderJobStatus->id;
            $orderAttorneyAddress->name = $attorney_info->name;
            $orderAttorneyAddress->b_id = $attorney_info->b_id;
            $orderAttorneyAddress->firm_name = $attorney_info->firm_name;
            $orderAttorneyAddress->attorney_id = $attorney_info->attorney_id;
            $orderAttorneyAddress->address = $attorney_info->address;
            $orderAttorneyAddress->state = $attorney_info->state;
            $orderAttorneyAddress->zip = $attorney_info->zip;
            $orderAttorneyAddress->city = $attorney_info->city;
            $orderAttorneyAddress->email = $attorney_info->email;
            $orderAttorneyAddress->phone = $attorney_info->phone;
            $orderAttorneyAddress->save();

            $orders['order_attorney_address']  = $orderAttorneyAddress;
            $orders['attorney_state_code'] = $orderAttorneyAddress->state_details ? $orderAttorneyAddress->state_details->code : '';
        }

        OrderAttorneyAddress::where('order_id', session('order_id'))->whereNull('order_job_status_id')->delete();

        $subpoenaTypeStr = '';
        $subpoenaServee = SubpoenaServee::where('order_id', session('order_id'))->get();
        $subpoenas = SubpoenaForm::get();
        $allSubpoenas = [];

        foreach( $subpoenas as $val )
        {
            $allSubpoenas[$val->id] = $val;
        }

        $filingType = $orders['subpoena_court']['filing_method'];
        
        foreach ($subpoenaServee as $key => $subServ) 
        {
            $subpoenaTypeStr .= '
                <p style="color: #324ab1"><u>'. $subServ->form_name . '</u></p>
            ';
        }

        $serveeStr = '';
        $serve = serve::where('order_id', session('order_id'))->get();
        $attempt_types = json_decode($order->attempt_type, true); // Decode the attempt_type JSON
        foreach ($serve as $index => $servedoc) {
            $serveeStr .= "<p>For: " . "<b style='margin-left='15px''>" . $servedoc->p_t_serve . "</b>" . ", " . "<b>" . $servedoc->role . "</b>" . "<br>";
            $addresses = json_decode($servedoc->address);
            $serveeStr .= "<div style='margin-top='3px''>At: " . "<b style='margin-left='15px''>" . implode("\n", $addresses) . "</b>" . "</div><br>";
            // Check if the current index exists in attempt types
            if (isset($attempt_types[$index])) {
                $serveeStr .= "<div style='margin-top='3px''>Attempt Type: " . "<b style='margin-left='15px''>" . strtoupper($attempt_types[$index]) . "</div></b>" . "<br>";
            } else {
                $serveeStr .= "<div style='margin-top='3px''>Attempt Type: N/A</div><br>"; // Default if not found
            }
            $serveeStr .= "<br></p>";
        }

        $mail= Mail::send('client.mail.subpoenaOrderConfirmation', ['orderNumStr' => $orderNumStr, 'serveeStr' => $serveeStr, 'order' => $orders, 'subpoenaTypeStr' => $subpoenaTypeStr, 'filingType' => $filingType ], function ($message) use ($order) {
            $message->to([$order->user->email])->subject("Subpoena Domestication Order Confirmation " . $order->plaintiffParty->name . "vs" . $order->defendantParty->name . " Foreign Case #" . $order->case->case_no);
        });
        
        return response()->json($orders);
    }


    public function ldmaxSubpoenaSave(Request $req)
    {      
        $id = session('order_id');
        session()->forget('order_id');
        session()->forget('case_id');
        session()->forget('doc_check');
        session()->forget('add_check');
        session()->forget('step');

        return response()->json(['id'=>$id]);
    }

    
    public function subpoena_final_step(Request $request)
    {
        
        $userInfo = admin::with('adminInfo')->find(session('admin_id'));
        $order = Order::with('case', 'documents', 'parties', 'servees', 'serveAddress', 'plaintiffParty', 'defendantParty', 'order_setting')->find(session('order_id'));
        $dataToSave = collect($request->all())->except('_token')->except('servee_id')->toArray();
        foreach ($request->servee_id as $serveeKey => $serveeId) {
            foreach ($request->toArray() as $key => $data) {
                if (is_array($data) && isset($data[$serveeKey])) {
                    $save_form = new OrderSettings();
                    $save_form->order_id = $order->id;
                    $save_form->servee_id = $serveeId;
                    $save_form->key = $key;
                    $save_form->value = $data[$serveeKey];
                    $save_form->save();
                }
            }
        }

        
        $order->status = order::STATUS_PENDING;
        $order->save();
        $orders = Order::with('case', 'documents', 'parties', 'servees', 'serveAddress','plaintiffParty', 'defendantParty','order_setting','subpoena_form.form')->find(session('order_id'));
        session()->forget('order_id');
        session()->forget('case_id');
        session()->forget('doc_check');
        session()->forget('add_check');
        session()->forget('step');

        return true;
        
    }

    public function get_serving_forms(Request $request)
    {
        $orderjobStatusId = $request->order_job_status_id;
        $capacity_id = $request->capacity_id;
        $order_job_status = OrderJobsStatus::with('all_status.status')->find($orderjobStatusId);
        $servee_type = $request->servee_type;
        $process_servers_statuses_count = $order_job_status->all_status->filter(function ($status) {
            return ($status->field_attempt == 1 && $status->status->type == ProcessServerStatus::STATUS_PENDING) 
                || ($status->status->type == ProcessServerStatus::STATUS_EXECUTED);
        })->count();

        $manner_of_service_id = $request->manner_of_service_id;
        $proof_type = ProofType::find($request->proof_type_id);
        $query = ProcessServingForm::where('proof_type_id', $request->proof_type_id)
                                                ->where('status', '1')
                                                ->with(['posInformations' => function ($query) use ($orderjobStatusId, $capacity_id, $proof_type) {
                                                    $query = $query->where('order_job_status_id', $orderjobStatusId); // Optionally filter in the eager-loaded data

                                                    // filter based on proof_type
                                                    if ($proof_type->slug == ProofType::NOTICE_3_30_DAY) {
                                                        $query = $query->where([['capacity_id', null], ['proof_type_id', $proof_type->id]]);
                                                    } else {
                                                        $query = $query->where('capacity_id', $capacity_id); 
                                                    }
                                                    
                                                    return $query;
                                                }]);

        if (!empty($manner_of_service_id)) {
            $manner_of_service = MannerOfService::find($manner_of_service_id);
            if ($manner_of_service->slug == MannerOfService::MAILING) {
                if($proof_type->slug == ProofType::SMALL_CLAIMS) {
                    if ($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                        $query->where('mailing', '1');
                    } else {
                        $query->whereNotIn('mailing', ['0', '1']);
                    }
                } else {
                    $query->where(function ($q){
                        $q->where('mailing', '1');
                    });
                }
            } elseif ($manner_of_service->slug == MannerOfService::CERTRIFIED_MAILING) {
                $query->where('certified_mailing', '1');
            } elseif ($manner_of_service->slug == MannerOfService::DILIGENCE) {
                $query->where('diligence', '>', 0);
            } else {
                $query->where(function ($q) use ($manner_of_service, $proof_type, $servee_type){
                    if ($proof_type->slug == ProofType::SMALL_CLAIMS && $manner_of_service->slug == MannerOfService::SUB_SERVED && $servee_type == 'server') {
                        $q->where('execution_type', $manner_of_service->slug)->where('mailing','!=', '1');                        
                    } else {
                        $q->where('execution_type', $manner_of_service->slug)->orWhere('execution_type', '');
                    }
                    
                });
            }
        }

        $processServingForms = $query->get();

        // **Filter response based on diligence**
        $processServingForms = $processServingForms->filter(function ($form) use ($process_servers_statuses_count) {
            if ($form->diligence > 0) {
                if ($process_servers_statuses_count <= 5) {
                    return $form->diligence == 1;
                } else {
                    return $form->diligence == 2;
                }
            }
            return true; // Keep forms that don't have diligence filtering
        })->values(); // Reset array keys

        return response()->json($processServingForms);
    }

    // For subpoena get forms
    public function get_subpoena_forms(Request $request)
    {
        $orderjobStatusId = $request->order_job_status_id;
        $capacity_id = $request->capacity_id;
        $order_job_status = OrderJobsStatus::with('all_status.status')->find($orderjobStatusId);
        $servee_type = $request->servee_type;
        $process_servers_statuses_count = $order_job_status->all_status->filter(function ($status) {
            return ($status->field_attempt == 1 && $status->status->type == SubpoenaStatus::STATUS_PENDING) 
                || ($status->status->type == SubpoenaStatus::STATUS_EXECUTED);
        })->count();

        $manner_of_service_id = $request->manner_of_service_id;
        $proof_type = ProofType::find($request->proof_type_id);
        $query = ProcessServingForm::where('proof_type_id', $request->proof_type_id)
                                                ->where('status', '1')
                                                ->with(['posInformations' => function ($query) use ($orderjobStatusId, $capacity_id, $proof_type) {
                                                    $query = $query->where('order_job_status_id', $orderjobStatusId); // Optionally filter in the eager-loaded data

                                                    // filter based on proof_type
                                                    if ($proof_type->slug == ProofType::NOTICE_3_30_DAY) {
                                                        $query = $query->where([['capacity_id', null], ['proof_type_id', $proof_type->id]]);
                                                    } else {
                                                        $query = $query->where('capacity_id', $capacity_id); 
                                                    }
                                                    
                                                    return $query;
                                                }]);

        if (!empty($manner_of_service_id)) {
            $manner_of_service = MannerOfService::find($manner_of_service_id);
            if ($manner_of_service->slug == MannerOfService::MAILING) {
                if($proof_type->slug == ProofType::SMALL_CLAIMS) {
                    if ($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                        $query->where('mailing', '1');
                    } else {
                        $query->whereNotIn('mailing', ['0', '1']);
                    }
                } else {
                    $query->where(function ($q){
                        $q->where('mailing', '1');
                    });
                }
            } elseif ($manner_of_service->slug == MannerOfService::CERTRIFIED_MAILING) {
                $query->where('certified_mailing', '1');
            } elseif ($manner_of_service->slug == MannerOfService::DILIGENCE) {
                $query->where('diligence', '>', 0);
            } else {
                $query->where(function ($q) use ($manner_of_service, $proof_type, $servee_type){
                    if ($proof_type->slug == ProofType::SMALL_CLAIMS && $manner_of_service->slug == MannerOfService::SUB_SERVED && $servee_type == 'server') {
                        $q->where('execution_type', $manner_of_service->slug)->where('mailing','!=', '1');                        
                    } else {
                        $q->where('execution_type', $manner_of_service->slug)->orWhere('execution_type', '');
                    }
                    
                });
            }
        }

        $processServingForms = $query->get();

        // **Filter response based on diligence**
        $processServingForms = $processServingForms->filter(function ($form) use ($process_servers_statuses_count) {
            if ($form->diligence > 0) {
                if ($process_servers_statuses_count <= 5) {
                    return $form->diligence == 1;
                } else {
                    return $form->diligence == 2;
                }
            }
            return true; // Keep forms that don't have diligence filtering
        })->values(); // Reset array keys

        return response()->json($processServingForms);
    }

    public function create_pos_information(Request $request)
    {
        $request->validate([
            'servee_name' => 'required|string|max:255',
            'servee_type' => 'required|string|max:255',
            'address' => 'required|string|max:255', // Ensures address is a string and not too long
            'user_id' => 'required|integer', // Must be an integer and exist in the users table
            'proof_type_id' => 'required|integer|exists:proof_types,id', // Must exist in proof_types table
            'capacity_id' => 'nullable|integer|exists:capacities,id', // Must exist in capacities table
            'manner_of_service_id' => 'required|integer|exists:manner_of_services,id', // Must exist in manner_of_services table
            'jurisdiction' => 'nullable|string|max:255', // Should be a valid string
            'address_type' => 'nullable|string', // Must be one of these values
            'proof_type' => 'required|array', // Must be an array
        ]);

        $proofTypes = $request->proof_type; // This should be an array (e.g., [1, 2])
        $manner_of_service_id = $request->manner_of_service_id;
        $proof_type_details = ProofType::find($request->proof_type_id);
        $servee_type = $request->servee_type;

        $query = ProcessServingForm::whereIn('id', $proofTypes)->where('status', '1');
        $jobInfo = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'case.attorney_info',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'servees.documents',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'subpoena_court',
                    'non_ca_courts',
                    'leadParty',
                ]);
            },
            'settings',
            'server',
            'server.company',
            'server.company.state_details',
            'servee',
            'servee.documents',
            'all_status',
            'all_status.status',
        ])->where('id', $request->order_job_status_id)->first();

        if($servee_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $person_details = ProcessServer::find($request->user_id);
        } elseif ($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
            $person_details = admin::with('adminInfo')->find($request->user_id);
        }

        $order_statuses = $jobInfo->all_status;

        // Count where status type is 'pending'
        $pendingCount = collect($order_statuses)->filter(function ($status) {
            return $status['status']['type'] == ProcessServerStatus::STATUS_PENDING && $status['field_attempt'] == 1;
        })->count();

        if ($pendingCount < 5) {
            $pendingAttempt = 4;
        }
        else {
            $pendingAttempt = 9;
        }
        
        $status_id_array = $order_statuses->sortBy([['date', 'desc'], ['time', 'desc']])->pluck('id');

        $pending_orders = [];
        $executed_order = null;

        foreach ($status_id_array as $status_id) {
            $order_status = $order_statuses->find($status_id);
            $process_servers_status = $order_status->status;

            if($process_servers_status->type == ProcessServerStatus::STATUS_PENDING && $order_status->field_attempt && count($pending_orders) < $pendingAttempt) {
                array_push($pending_orders, $order_status);
            } elseif ($process_servers_status->type == ProcessServerStatus::STATUS_EXECUTED && empty($executed_order)) {
                $executed_order = $order_status;
            }

            if (count($pending_orders) == $pendingAttempt && !empty($executed_order)) {
                break;
            }
        }

        if ($jobInfo->server_role == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $server_details = $jobInfo->server;
            $server_name = $server_details->name;
            $server_role = $server_details->role;
            $server_phone = $server_details->phone;
            $server_registration_no = $server_details->registration_no;
            $server_address_street_1 = $server_details->street_address_1;
            $server_address_city = $server_details->city;
            $server_address_state = $server_details->state;
            $server_address_zip_code = $server_details->zip_code;
            $server_service_type = $server_details->service_type;
            $server_registered_as = $server_details->registered_as;
            $server_agency_name = $server_details->company?->name;
            $server_agency_phone = $server_details->company?->phone;
            $server_agency_address_city = $server_details->company?->city;
            $server_agency_address_state = $server_details->company?->state_details->name;
            $server_agency_address_zip_code = $server_details->company?->zip_code;
            $server_register_county = $server_details->register_county;
            $server_register_county_name = $server_details->register_county?->name;
        } elseif ($jobInfo->server_role == OrderStatus::STATUS_BY_TYPE_STAFF) {
            $server_details = $jobInfo->staff;
            $server_name = $server_details->name;
            $server_role = $server_details->role;
            $server_phone = $server_details->phone;
            $server_registration_no = $server_details->adminInfo?->process_reg;
            $server_address_street_1 = $server_details->adminInfo?->address;
            $server_address_city = $server_details->adminInfo?->city;
            $server_address_state = $server_details->adminInfo?->state;
            $server_address_zip_code = $server_details->adminInfo?->zip;
            $server_service_type = $server_details->adminInfo?->service_type;
            $server_registered_as = $server_details->adminInfo?->registered_as;
            $server_agency_name = $server_details->name;
            $server_agency_phone = $server_details->phone;
            $server_agency_address_city = $server_details->adminInfo?->city;
            $server_agency_address_state = $server_details->adminInfo?->state;
            $server_agency_address_zip_code = $server_details->adminInfo?->zip;
            $server_register_county = isset($server_details->adminInfo) && $server_details->adminInfo->reg_county_id ? County::find($server_details->adminInfo->reg_county_id) : null;
            $server_register_county_name = $server_details->adminInfo?->reg_state;
        } else {
            $server_details = '';
            $server_name = '';
            $server_role = '';
            $server_phone = '';
            $server_registration_no = '';
            $server_address_street_1 = '';
            $server_address_city = '';
            $server_address_state = '';
            $server_address_zip_code = '';
            $server_service_type = '';
            $server_registered_as = '';
            $server_agency_name = '';
            $server_agency_phone = '';
            $server_agency_address_city = '';
            $server_agency_address_state = '';
            $server_agency_address_zip_code = '';
            $server_register_county = '';
            $server_register_county_name = '';
        }

        if (!empty($manner_of_service_id)) {
            $manner_of_service = MannerOfService::find($manner_of_service_id);
        }

        $processServingForms = $query->get();
        $attorney_for = !empty($jobInfo->order->leadParty) ? $jobInfo->order->leadParty->role : '';

        $checkbox_for_not_registered_server = (!in_array($server_service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
        $checkbox_for_exempt_from_registration = ($server_service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
        $checkbox_for_registered_server = ($server_service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
        $checkbox_for_registered_server_owner = ($server_registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
        $checkbox_for_registered_server_employee = ($server_registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
        $checkbox_for_registered_server_independent_contractor = ($server_registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
        $checkbox_for_employee_registered_ca_server = in_array($server_registered_as, [ProcessServer::REGISTERED_AS_EMPLOYEE, ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR]) ? "Yes" : '';

        $capacity = Capacity::find($request->capacity_id);

        $capacity_slug = $capacity->slug ?? '';

        $check_individual = ($capacity_slug == Capacity::INDIVIDUAL) ? "Yes" : '';
        $check_sole_proprietorship = ($capacity_slug == Capacity::SOLE_PROPRIETORSHIP) ? "Yes" : '';  
        $check_corporation = ($capacity_slug == Capacity::CORPORATION) ? "Yes" : ''; 
        $check_business_organization_form_unknown = ($capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) ? "Yes" : ''; 
        $check_defunct_corporation = ($capacity_slug == Capacity::DEFUNCT_CORPORATION) ? "Yes" : ''; 
        $check_minor = ($capacity_slug == Capacity::MINOR) ? "Yes" : ''; 
        $check_joint_stock_company_association = ($capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) ? "Yes" : ''; 
        $check_llc_association_or_partnership = ($capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) ? "Yes" : ''; 
        $check_authorized_person = ($capacity_slug == Capacity::AUTHORIZED_PERSON) ? "Yes" : ''; 
        $check_public_entity = ($capacity_slug == Capacity::PUBLIC_ENTITY) ? "Yes" : ''; 
        $check_occupant = ($capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) ? "Yes" : '';  

        // Filter `all_status` by `type` in `process_servers_status`
        $executedStatuses = $jobInfo->order->all_status->filter(function ($status) {
            // Convert to JSON for response if needed            
            return $status->status->type == 'executed';
        });

        $dateTimeString = $executedStatuses->first()->created_at ?? null;
        
        // Using explode to separate date and time
        list($service_date, $service_time) = explode(' ', $dateTimeString);

        // Separate hours, minutes, and seconds
        list($hour, $minute, $second) = explode(':', $service_time);
        
        // Initialize AM and PM variables
        $service_time_am = '';
        $service_time_pm = '';
        
        // Check if the time is AM or PM and assign accordingly
        if ((int)$hour < 12) {
            // AM case
            $service_time_am = $service_time;  // Store the time in AM
        } else {
            // PM case
            $service_time_pm = $service_time;  // Store the time in PM
        }
        
        $carbon_service_time = Carbon::createFromFormat('H:i:s', $service_time);
        $serviceformattedTime = $carbon_service_time->format('h:i a');

        $order = Order::where('id', $jobInfo->order_id)->first();

        $jurisdiction = $jobInfo->order->case->jurisdiction_info;

        $attorney_info = $jobInfo->order->case->attorney_info;

        $serveeInfo = json_decode($jobInfo->servee_info); // Decode as an object
        $serveeInfo = empty($serveeInfo) ? new \stdClass() : $serveeInfo;

        $serveeData = [
            property_exists($serveeInfo, 'servee_person_served') ? 'Name: ' . $serveeInfo->servee_person_served : '',
            property_exists($serveeInfo, 'servee_title') ? 'Title or Relationship: ' . $serveeInfo->servee_title : '',
            property_exists($serveeInfo, 'servee_age') ? 'Age: ' . $serveeInfo->servee_age : '',
            property_exists($serveeInfo, 'servee_height') ? 'Height: ' . $serveeInfo->servee_height : '',
            property_exists($serveeInfo, 'servee_weight') ? 'Weight: ' . $serveeInfo->servee_weight : '',
            property_exists($serveeInfo, 'servee_gender') ? 'Gender: ' . ucfirst($serveeInfo->servee_gender) : '',
            property_exists($serveeInfo, 'servee_hair') ? 'Color: ' . ucfirst($serveeInfo->servee_hair) : '',
        ];
        
        // Remove empty values and join with commas
        $person_served_name_and_description = implode(', ', array_filter($serveeData));

        $mailed_documents = $jobInfo->servee->documents
                            ->filter(fn($doc) => $doc->pos == 0)
                            ->pluck('d_title')
                            ->implode(', ');

        $l_client = null;
        if ($jobInfo && $jobInfo->order && $jobInfo->order->parties) {
            $l_client = $jobInfo->order->parties->where('l_client', 'yes')->first();
        }

        $agency_address = env('ADMIN_POS_COMPANY_ADDRESS');

        $onBehalfCondition = (!in_array($capacity_slug, [Capacity::INDIVIDUAL, Capacity::SOLE_PROPRIETORSHIP]));

        $invalidCapacitiesPersonOtherThanTheParty = [
            Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN,
            Capacity::ESTATE,
            Capacity::FICTITIOUS,
            Capacity::SOLE_PROPRIETORSHIP,
            Capacity::PUBLIC_ENTITY,
            Capacity::JOINT_STOCK_COMPANY_ASSOCIATION,
            Capacity::DEFUNCT_CORPORATION,
            Capacity::MINOR,
            Capacity::CORPORATION,
            Capacity::ASSOCIATION_OR_PARTNERSHIP,
            Capacity::INDIVIDUAL
        ];
        
        $personOtherThenTheParty = $manner_of_service->slug == MannerOfService::SUB_SERVED 
            || ($manner_of_service->slug == MannerOfService::PERSONALLY_SERVED 
                && in_array($capacity_slug, $invalidCapacitiesPersonOtherThanTheParty));

        $servee_title = property_exists($serveeInfo, 'servee_title') ? $serveeInfo->servee_title : '';
        $servee_agent = property_exists($serveeInfo, 'servee_agent') ? $serveeInfo->servee_agent : '';
        $servee_race = property_exists($serveeInfo, 'servee_race') ? $serveeInfo->servee_race : '';
        $servee_age = property_exists($serveeInfo, 'servee_age') ? $serveeInfo->servee_age : '';
        $servee_gender = property_exists($serveeInfo, 'servee_gender') ? $serveeInfo->servee_gender : '';
        $servee_height = property_exists($serveeInfo, 'servee_height') ? $serveeInfo->servee_height : '';
        $servee_weight = property_exists($serveeInfo, 'servee_weight') ? $serveeInfo->servee_weight : '';
        $servee_hair = property_exists($serveeInfo, 'servee_hair') ? $serveeInfo->servee_hair : '';
        $servee_mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
        $servee_mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
        $servee_other = property_exists($serveeInfo, 'servee_other') ? $serveeInfo->servee_other : '';
        $servee_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '';
        $servee_person_served = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '';  

        $servee_info_text = trim($request->servee_name);
        $servee_info_text_array = [];
        !empty($servee_age) ? array_push($servee_info_text_array, 'Age: ' . trim($servee_age)) : null;
        !empty($servee_race) ? array_push($servee_info_text_array, 'Race: ' . trim($servee_race)) : null;
        !empty($servee_gender) ? array_push($servee_info_text_array, 'Gender: ' . trim($servee_gender)) : null;
        !empty($servee_height) ? array_push($servee_info_text_array, 'Height: ' . trim($servee_height)) : null;
        !empty($servee_weight) ? array_push($servee_info_text_array, 'Weight: ' . trim($servee_weight)) : null;
        !empty($servee_hair) ? array_push($servee_info_text_array, 'Hair: ' . trim($servee_hair)) : null;
        !empty($servee_other) ? array_push($servee_info_text_array, trim($servee_other)) : null;
    
        if(count($servee_info_text_array)) {
            $servee_info_text .= ' - ' . implode('; ', $servee_info_text_array);
        }

        $as_the_person_sued_under_the_fictitious_name = '';
        $as_the_person_sued_under_the_fictitious_name_specify = '';
        $served_by_substituted_service_business = $request->address_type == 'Business' ? 'Yes' : '';
        $served_by_substituted_service_home = $request->address_type == 'Residence' ? 'Yes' : '';
        $served_by_substituted_service_physical_address_unknown = $request->address_type == 'Unknown' ? 'Yes' : '';
        $served_by_substituted_service_mailed = 'Yes';
        $served_by_substituted_service_mailed_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
        $served_by_substituted_service_mailed_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
        $served_by_substituted_service_mailed_declaration_of_mailing = 'Yes';
        $declaration_of_diligence = 'Yes';
        $person_served_name_and_relationship = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '') : '';
        $served_by_substituted_service_name = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $servee_info_text : '';
        $person_served = $personOtherThenTheParty ? 'Yes' : '';
        $on_behalf_specify = '';            
        $on_behalf = '';
        $check_other_code_of_civil_procedure = '';
        $specify_other_code_of_civil_procedure_other = '';
        $by_other_means = ($manner_of_service->slug == MannerOfService::POSTED) ? 'Yes' : '';
        $specify_means_of_service_and_authorizing_code_section = ($manner_of_service->slug == MannerOfService::POSTED) ? 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time : '';
        $served_by_substituted_service = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? 'Yes' : '';
        $served_by_substituted_service_date = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $service_date : '';
        $served_by_substituted_service_time = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $service_time : '';

        if($servee_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $person_details = ProcessServer::with('company')->find($request->user_id);
            $person_who_mailed_name = $person_details->name;
            $agency_phone_number = $person_details->company?->phone;
            $i_am_checkbox_for_not_registered_server = (!in_array($person_details->service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
            $i_am_checkbox_for_exempt_from_registration = ($person_details->service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
            $i_am_checkbox_for_registered_server = ($person_details->service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_owner = ($person_details->registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_employee = ($person_details->registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_independent_contractor = ($person_details->registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
            $registered_california_process_server_registration_number = $person_details->registration_no;
            $registered_california_process_server_county = $person_details->register_county?->name;
        } elseif ($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
            $person_details = admin::with('adminInfo')->find($request->user_id);
            $person_who_mailed_name = $person_details->name;
            $agency_phone_number = $person_details->phone;
            $i_am_checkbox_for_not_registered_server = (!in_array($person_details->adminInfo?->service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
            $i_am_checkbox_for_exempt_from_registration = ($person_details->adminInfo?->service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
            $i_am_checkbox_for_registered_server = ($person_details->adminInfo?->service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_owner = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_employee = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_independent_contractor = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
            $registered_california_process_server_registration_number = $person_details->adminInfo?->process_reg;
            $registered_california_process_server_county = $person_details->adminInfo?->reg_state;
        } else {
            $person_details = $server_details;
            $person_who_mailed_name = $server_name;
            $agency_phone_number = $server_agency_phone;
            $i_am_checkbox_for_not_registered_server = $checkbox_for_not_registered_server;
            $i_am_checkbox_for_exempt_from_registration = $checkbox_for_exempt_from_registration;
            $i_am_checkbox_for_registered_server = $checkbox_for_registered_server_employee;
            $i_am_checkbox_for_registered_server_owner = $checkbox_for_registered_server_owner;
            $i_am_checkbox_for_registered_server_employee = $checkbox_for_registered_server_employee;
            $i_am_checkbox_for_registered_server_independent_contractor = $checkbox_for_registered_server_independent_contractor;
            $registered_california_process_server_registration_number = $server_registration_no;
            $registered_california_process_server_county = $server_register_county_name;
        }

        if ($proof_type_details->slug == ProofType::SMALL_CLAIMS) {
            $address_city_state = '';

            if (!empty($jurisdiction->city_name)) {
                $address_city_state .= $jurisdiction->city_name . ', ';
            }

            if (!empty($jurisdiction->state)) {
                $state = State::where('code', $jurisdiction->state)->first();
                $address_city_state .= (!empty($state) ? $state->name : $jurisdiction->state) . ', ';
            }

            if (!empty($jurisdiction->zip_code)) {
                $address_city_state .= $jurisdiction->zip_code;
            }

            $address_city_state = rtrim($address_city_state, ', ');

            $small_claims_court_county = $jurisdiction->county_name;
            $small_claims_court_street_address = $jurisdiction->address;
            $small_claims_court_city_state_zipcode = $address_city_state;
            $small_claims_court_branch = $jurisdiction->court_name;
            $person_served_name = '';
            $party_served_name = '';
            $registered_agent_name = '';
            $registered_agent_title = '';
            $order_document = $jobInfo->order->documents->where('s_no', $jobInfo->servee_id)->first();
            $sc_100_plaintiff_claim_checkbox = '';
            $sc_120_defendants_claim_checkbox = '';
            $order_for_examination_checkbox = '';
            $sc_134_checkbox = '';
            $at_138_or_ej_125_checkbox = '';
            $other_served_checkbox = '';
            $serve_the_subject_with = '';
            $person_served_name_and_description = $servee_info_text;
            $mailed_by_person_who_served = '';
            $mailed_by_staff = '';

            if (in_array($capacity_slug, [Capacity::INDIVIDUAL, Capacity::SOLE_PROPRIETORSHIP, Capacity::FICTITIOUS])) {
                $person_served_name = $jobInfo->servee->p_t_serve;
            } else {
                $party_served_name = $jobInfo->servee->p_t_serve;
                $registered_agent_name = $servee_agent;
                if (in_array($capacity_slug, [Capacity::ASSOCIATION_OR_PARTNERSHIP, Capacity::CORPORATION, Capacity::JOINT_STOCK_COMPANY_ASSOCIATION])) {
                    $registered_agent_title = 'Registered Agent';
                }
                else {
                    $registered_agent_title = $servee_title;
                }    
            }

            if($order_document->d_title == "Plaintiff's Claim and ORDER to Go to Small Claims Court") {
                $sc_100_plaintiff_claim_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Defendant's Claim and ORDER to Go to Small Claims Court (Small Claims)") {
                $sc_120_defendants_claim_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Application and Order to Produce Statement of Assets and to Appear for Examination") {
                $order_for_examination_checkbox = 'Yes';
                $sc_134_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Application and Order for Appearance and Examination") {
                $order_for_examination_checkbox = 'Yes';
                $at_138_or_ej_125_checkbox = 'Yes';
            } else {
                $other_served_checkbox = 'Yes';
                $serve_the_subject_with = $order_document->d_title;
            }

            if (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::PERSONALLY_SERVED) {
                $service_date_1 = $service_date;
                $service_time_1 = $carbon_service_time->format('h:i');
                $service_time_am_1 = $carbon_service_time->format('H') < 12 ? 'Yes' : '';
                $service_time_pm_1 = $carbon_service_time->format('H') >= 12 ? 'Yes' : '';
                $service_address_1 = $request->address;
                $service_address_city_1 = $jobInfo->city;
                $service_address_state_1 = $jobInfo->state;
                $service_address_zip_code_1 = $jobInfo->zip_code;
                $person_served_name_and_description = '';
                $mailing_date = $mailing_city = '';
                $service_date_2 = $service_time_2 = $service_time_am_2 = $service_time_pm_2 = '';
                $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
                $residence_service_address = $business_service_address = $mailing_address_service_address = ''; 
            } elseif (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED) {
                $service_date_2 = $service_date;
                $service_time_2 = $carbon_service_time->format('h:i');
                $service_time_am_2 = $carbon_service_time->format('H') < 12 ? 'Yes' : '';
                $service_time_pm_2 = $carbon_service_time->format('H') >= 12 ? 'Yes' : '';
                $service_address_2 = $request->address;
                $service_address_city_2 = $jobInfo->city;
                $service_address_state_2 = $jobInfo->state;
                $service_address_zip_code_2 = $jobInfo->zip_code;
                $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
                $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
                $service_date_1 = $service_time_1 = $service_time_am_1 = $service_time_pm_1 = '';
                $service_address_1 = $service_address_city_1 = $service_address_state_1 = $service_address_zip_code_1 = '';
                $residence_service_address = ($request->address_type == 'Residence') ? 'Yes' : '';//POS-104 Template Plaintiff’s Claim
                $business_service_address = ($request->address_type == 'Business') ? 'Yes' : '';//POS-104 Template Plaintiff’s Claim
                $mailing_address_service_address = ($request->address_type == 'Unknown') ? 'Yes' : ''; //POS-104 Template Plaintiff’s Claim
            } else {
                $service_date_1 = $service_time_1 = $service_time_am_1 = $service_time_pm_1 = '';
                $service_address_1 = $service_address_city_1 = $service_address_state_1 = $service_address_zip_code_1 = '';
                $service_date_2 = $service_time_2 = $service_time_am_2 = $service_time_pm_2 = '';
                $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
                $mailing_date = $mailing_city = '';
                $residence_service_address = $business_service_address = $mailing_address_service_address = ''; 
            }

            if (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED) {
                if($servee_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
                    $mailed_by_person_who_served = 'Yes';
                } elseif($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                    $mailed_by_staff = 'Yes';
                }
            }
        } else {
            $person_served_name = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : ''; //Generic Affidavit of Service with Notary Seal Section
            $party_served_name = $jobInfo->servee->p_t_serve; //Summons Personal - Corp Reg Agent Template
            $registered_agent_name = $server_details->name; //POS-104 Template Plaintiff’s Claim
            $registered_agent_title = '';
            $sc_100_plaintiff_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_120_defendants_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $order_for_examination_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_134_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $at_138_or_ej_125_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $other_served_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $serve_the_subject_with = $mailed_documents; //Summons OTP Posting
            $mailed_by_person_who_served = $server_details->name;
            $mailed_by_staff = ''; //POS-104 Template Plaintiff’s Claim
            $service_address_1 = $request->address;
            $service_address_city_1 = $jobInfo->city;
            $service_address_state_1 = $jobInfo->state;
            $service_address_zip_code_1 = $jobInfo->zip_code;
            $service_date_1 = $service_date_2 = $service_date;
            $service_time_1 = $service_time_2 = $serviceformattedTime;
            $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
            $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
            $service_time_am_1 = $service_time_pm_1 = '';
            $service_time_am_2 = $service_time_pm_2 = '';
            $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
            $residence_service_address = ($request->address_type == 'Residence') ? $request->address : '';//POS-104 Template Plaintiff’s Claim
            $business_service_address = ($request->address_type == 'Business') ? $request->address : '';//POS-104 Template Plaintiff’s Claim
            $mailing_address_service_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : ''; //POS-104 Template Plaintiff’s Claim
            $small_claims_court_county = '';
            $small_claims_court_branch = '';
            $small_claims_court_street_address = '';
            $small_claims_court_city_state_zipcode = '';
        }

        
        if (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $person_served_name_and_relationship = '';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED_AGENT == $manner_of_service->slug 
                && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
                && $capacity_slug == Capacity::CORPORATION) {
            
            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ', ' . $serveeInfo->servee_title : '') . (property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? ', ' . $serveeInfo->servee_agent : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $person_served = 'Yes';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served_name_and_relationship = property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? 'By Serving ' . $serveeInfo->servee_agent . ', Registered Agent' : '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED_AGENT == $manner_of_service->slug 
                && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
                && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {
            
            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ', ' . $serveeInfo->servee_title : '') . (property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? ', ' . $serveeInfo->servee_agent : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $person_served = 'Yes';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served_name_and_relationship = property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? 'By Serving ' . $serveeInfo->servee_agent . ', Registered Agent' : '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
                && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
                && $capacity_slug == Capacity::TRUST) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 416.70';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” Public Entity c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');            
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::TRUST) {
                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 416.70';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::AUTHORIZED_PERSON) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::AUTHORIZED_PERSON) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) {

            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                  
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ESTATE) {

            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.10';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ESTATE) {
            
            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_ORGANIZATION && $request->address_type == 'Business') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            elseif ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && ($request->address_type == 'Business' || $request->address_type == 'Residence')) {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::FICTITIOUS) {

            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $request->servee_name . '”';                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.10';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::FICTITIOUS) {

            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $request->servee_name . '”';                
            $specify_other_code_of_civil_procedure_other = '';
            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_ORGANIZATION && $request->address_type == 'Business') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            elseif ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && ($request->address_type == 'Business' || $request->address_type == 'Residence')) {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::SOLE_PROPRIETORSHIP) {

            $check_individual = 'Yes';
            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'CCP § 415.10';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::SOLE_PROPRIETORSHIP) {

            $check_individual = 'Yes';
            $on_behalf_specify = '';            
            $on_behalf = '';

            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && ($request->address_type == 'Business' || $request->address_type == 'Residence')) {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            }
        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::PUBLIC_ENTITY) {

            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';   
            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';
        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::PUBLIC_ENTITY) {
                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';            
            $on_behalf_specify = 'By serving [' . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '') . '] at the Office of ' . $jobInfo->servee->p_t_serve;
            $on_behalf = 'Yes';
        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) {

            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                   
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');            
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) {
                
            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_ORGANIZATION && $request->address_type == 'Business') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
            }
            elseif ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && $request->address_type == 'Residence') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            }

            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::DEFUNCT_CORPORATION) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';
            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::DEFUNCT_CORPORATION) {
                
            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_ORGANIZATION && $request->address_type == 'Business') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
            }
            elseif ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && $request->address_type == 'Residence') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            }

            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::MINOR) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';   
            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $request->servee_name . '”';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $person_served_name_and_relationship = $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::MINOR) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';            
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $person_served = '';
            $person_served_name_and_relationship = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        }


        $servee = $jobInfo->servee;
        $defendant_or_respondent = $plaintiff_or_petitioner = '';        
        
        if ($servee->role_type == 'plaintiff') {
            $plaintiff_or_petitioner = $servee->p_t_serve;
            $defendant_or_respondent = $jobInfo->order->defendantParty->name;
        } elseif ($servee->role_type == 'defendant') {
            $plaintiff_or_petitioner = $jobInfo->order->plaintiffParty->name;
            $defendant_or_respondent = $servee->p_t_serve;            
        } else {
            $plaintiff_or_petitioner = $jobInfo->order->plaintiffParty->name;
            $defendant_or_respondent = $jobInfo->order->defendantParty->name;
        }

        $witness_fees = CustomHelpers::filterOrderFees($jobInfo->job_id, OrderFee::FOR_WITNESS_FEE);
        $public_entity_fees = CustomHelpers::filterOrderFees($jobInfo->job_id, OrderFee::FOR_PUBLIC_ENTITY);
        $server_info = $server_name . ", " . $agency_address . ", " . env("ADMIN_PHONE");

        $data = [
            'attorney_name_and_bar' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'attorney_name_bar_number' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'attorney_name' => $attorney_info->name,
            'attorney_name_1' => $attorney_info->name,
            'attorney_name_2' => $attorney_info->name,
            'attorney_client_name' => $attorney_info->name,
            'attorney_info' => $attorney_info->name,
            'attorney_name_and_bar_number' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'bar_number' => $attorney_info->b_id,
            'attorney_bar' => $attorney_info->b_id,
            'attorney_bar_id' => $attorney_info->b_id,
            'attorney_bar_number' => $attorney_info->b_id,
            'attorney_firm' => $attorney_info->firm_name,
            'attorney_firm_name' => $attorney_info->firm_name,
            'firm_name' => $attorney_info->firm_name,
            'attorney_firm_name_1' => $attorney_info->firm_name,
            'attorney_firm_name_2' => $attorney_info->firm_name,
            'attorney_firm_business_name' => $attorney_info->firm_name,
            'attorney_telephone_number' => $attorney_info->phone,
            'attorney_phone_number' => $attorney_info->phone,
            'attorney_phone_number_1' => $attorney_info->phone,
            'attorney_phone_number_2' => $attorney_info->phone,
            'attorney_phone' => $attorney_info->phone,
            'client_phone_number' => $attorney_info->phone,
            'attorney_telephone' => $attorney_info->phone,
            'attorney_fax' => '', //Photo Attachment for Posted Proofs
            'attorney_email' => $attorney_info->email,
            'attorney_address' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_address_1' => $attorney_info->street_address,
            'attorney_address_line_1' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'address_line_1' => $attorney_info->street_address,
            'client_address' => $attorney_info->street_address,
            'attorney_address_2' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_address_line_2' => $attorney_info->street_address,
            'address_line_2' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_address_city' => $attorney_info->city,
            'attorney_address_state' => $attorney_info->state,
            'attorney_address_zip_code' => $attorney_info->zip,
            'client_city_state_zipcode' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code_1' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code_2' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_for' => $attorney_for,
            'attorney_for_1' => $attorney_for,
            'attorney_for_name' => $attorney_for,
            'attorney_for_plaintiff_or_defendant' => $attorney_for,
            'attorney_for_which_party' => $attorney_for,
            'attorney_for_which_party_1' => $attorney_for,
            'attorney_for_which_party_2' => $attorney_for,
            'court_street_address' => $jurisdiction->address ? $jurisdiction->address : '', //Summons Personal - Corp Reg Agent Template
            'court_county' => $jurisdiction->county_name,
            'court_county_1' => $jurisdiction->county_name,
            'court_county_2' => $jurisdiction->county_name,
            'court_county_branch' => $jurisdiction->county_name,
            'county_branch_address_line_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address' => $jurisdiction->address ? $jurisdiction->address : '',
            'court_address_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address_1_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address_2_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'city_state_zipcode' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'branch_name' => $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '', //POS-SUB-001
            'street_address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-SUB-001
            'mailing_address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-SUB-001
            'superior_court_county' => '', //POS-SUB-001
            'court_address_1_2' => $jurisdiction->address ? $jurisdiction->address : '', //Bank Levy Proof
            'court_address_2_2' => $jurisdiction->address ? $jurisdiction->address : '', //Bank Levy Proof
            'county_branch_address_line_2' => $jurisdiction->address ? $jurisdiction->address : '', //1011 Sub-Service Proof - Business
            'court_address_2' => $jurisdiction->address ? $jurisdiction->address : '', //Wage Garnishment Proof
            'court_county_branch_full__address' => $jurisdiction->address ? $jurisdiction->address : '',  //POS-104 Template Plaintiff’s Claim
            'court_city' => $jurisdiction->city_name, 
            'court_state' => $jurisdiction->state, 
            'state_name' => '', //Notary //Not Necessary right now
            'court_zipcode' => $jurisdiction->zip_code,
            'court_city_state_zip' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_state_and_zip_code_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_state_and_zip_code_2' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_zip' => $jurisdiction->city_name . ' ' . $jurisdiction->zip_code,
            'court_branch' => $jurisdiction->county_name,
            'court_name' => $jurisdiction->court_name,
            'short_case_title' => $jobInfo->order->case->case_title,
            'short_title_of_case' => $jobInfo->order->case->case_title,
            'short_title_of_case_1' => $jobInfo->order->case->case_title,
            'short_title_of_case_2' => $jobInfo->order->case->case_title,
            'levy_officer_number' => '', //Wage Garnishment Proof //Manually Fill
            'levy_officer_number_1' => '', //Bank Levy Proof //Manually Fill
            'levy_officer_number_2' => '', //Bank Levy Proof //Manually Fill
            'plaintiff_or_petitioner' => $plaintiff_or_petitioner,
            'plaintiff_or_petitioner_1' => $plaintiff_or_petitioner,
            'plaintiff' => $jobInfo->order->plaintiffParty->name,
            'defendant_or_respondent' => $defendant_or_respondent,
            'defendant_or_respondent_1' => $defendant_or_respondent,
            'defendant' => $jobInfo->order->defendantParty->name,
            'defendant_served_name' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '', //Bank Levy Proof
            'defendant_address_mailed_to' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //Bank Levy Proof
            'other_parent_party' => '', //FL-330 Family Law Personal Service 1011 //Not Necessary right now
            'case_hearing_date' => \Carbon\Carbon::parse($jobInfo->hearing_date)->format('m-d-Y'),
            'hearing_date' => \Carbon\Carbon::parse($jobInfo->hearing_date)->format('m-d-Y'),
            'case_hearing_date_1' => \Carbon\Carbon::parse($jobInfo->hearing_date)->format('m-d-Y'),
            'case_hearing_time' => \Carbon\Carbon::parse($jobInfo->hearing_time)->format('h:i A'),
            'hearing_time' => \Carbon\Carbon::parse($jobInfo->hearing_time)->format('h:i A'),
            'case_hearing_time_1' => \Carbon\Carbon::parse($jobInfo->hearing_time)->format('h:i A'),
            'court_dept' => $jobInfo->dept_div,
            'case_dep_or_div' => $jobInfo->dept_div,
            'case_dep_or_div_1' => $jobInfo->dept_div,
            'case_number' => $jobInfo->order->case->case_no,
            'case_number_1' => $jobInfo->order->case->case_no,
            'case_number_2' => $jobInfo->order->case->case_no,
            'acknowledgement_of_receipt' => ($manner_of_service->slug == MannerOfService::MAILING) ? 'Yes' : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_date' => ($manner_of_service->slug == MannerOfService::MAILING) ? (property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '') : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_city' => ($manner_of_service->slug == MannerOfService::MAILING) ? (property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '') : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_two_copies_of_return_envelope' => '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'california_with_return_receipt' => '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'by_other_means' => $by_other_means, //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'specify_means_of_service_and_authorizing_code_section' => $specify_means_of_service_and_authorizing_code_section, //Summons Personal - Corp Reg Agent Template
            'specify_means_of_service_and_authorizing_code_section_1' => $specify_means_of_service_and_authorizing_code_section, //Summons Sub-Served -Unnamed Occupants Home
            'specify_means_of_service_and_authorizing_code_section_2' => $specify_means_of_service_and_authorizing_code_section, //Summons Sub-Served -Unnamed Occupants Home
            'additional_page_describing_service_attached' => '', //Summons Personal - Corp Reg Agent Template
            'as_an_individual_defendant' => $check_individual, //Summons Personal - Corp Reg Agent Template
            'as_the_person_sued_under_the_fictitious_name' => $as_the_person_sued_under_the_fictitious_name, //Summons Personal - Corp Reg Agent Template
            'as_the_person_sued_under_the_fictitious_name_specify' => $as_the_person_sued_under_the_fictitious_name_specify, //Summons Personal - Corp Reg Agent Template
            'as_occupant' => $check_occupant, //Summons Personal - Corp Reg Agent Template
            'on_behalf' => $on_behalf, //Summons Personal - Corp Reg Agent Template
            'on_behalf_specify' => $on_behalf_specify, //Summons Personal - Corp Reg Agent Template
            'check_corporation' => $check_corporation, //Summons Personal - Corp Reg Agent Template
            'check_business_organization_form_unknown' => $check_business_organization_form_unknown, //Summons Personal - Corp Reg Agent Template
            'check_defunct_corporation' => $check_defunct_corporation, //Summons Personal - Corp Reg Agent Template
            'check_minor' => $check_minor, //Summons Personal - Corp Reg Agent Template
            'check_joint_stock_company_association' => $check_joint_stock_company_association, //Summons Personal - Corp Reg Agent Template
            'check_llc_association_or_partnership' => $check_llc_association_or_partnership, //Summons Personal - Corp Reg Agent Template
            'check_authorized_person' => $check_authorized_person, //Summons Personal - Corp Reg Agent Template
            'check_public_entity' => $check_public_entity, //Summons Personal - Corp Reg Agent Template
            'check_occupant' => $check_occupant, //Summons Personal - Corp Reg Agent Template
            'check_other_code_of_civil_procedure' => $check_other_code_of_civil_procedure, //Summons Personal - Corp Reg Agent Template
            'specify_other_code_of_civil_procedure_other' => $specify_other_code_of_civil_procedure_other, //Summons Personal - Corp Reg Agent Template
            'check_ward_of_conservatee' => '', //Summons Sub-Served - Corp Business
            'ref_no_or_file_no' => $jobInfo->order->b_code,
            'ref_or_file_number' => $jobInfo->order->b_code,
            'ref_or_file_number_1' => $jobInfo->order->b_code,
            'ref_or_file_number_2' => $jobInfo->order->b_code,
            'mailed_date' => property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '', //Bank Levy Proof
            'document_served' => $mailed_documents, //Bank Levy Proof
            'served_copy_others_specify' => '', //Summons Personal - Corp Reg Agent Template
            'subject_name' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '', //Photo Attachment for Posted Proofs
            'date_of_mailing' => property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '',
            'mailing_date' => $mailing_date,
            'mailed_documents' => $mailed_documents, //Certified Mailing Proof “No” Return Receipt Requested
            'mailed_from_city' => property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '',
            'city_mailed_from' => property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '',
            'mailing_city' => $mailing_city,
            'mailed_to_name' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '',
            'mailed_to_address' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //Certified Mailing Proof “No” Return Receipt Requested
            'court_mailing_address' => $jurisdiction->address ? $jurisdiction->address : '', 
            'mailing_address_service_address' => $mailing_address_service_address, //POS-104 Template Plaintiff’s Claim
            'personal_serve_attempt_date' => $executedStatuses->first()->date,
            'personal_serve_attempt_time' => $executedStatuses->first()->time, //Sub-Served Rent Notice Proof
            'serve_the_subject_with' => $serve_the_subject_with,//Summons OTP Posting
            'photo_attachment_name' => 'Service Completion Photo',//Photo Attachment for Posted Proofs
            'photo_attachment_date' => property_exists($serveeInfo, 'servee_upload_date') ? $serveeInfo->servee_upload_date : '',//Photo Attachment for Posted Proofs
            'photo_attachment_time' => property_exists($serveeInfo, 'servee_upload_time') ? $serveeInfo->servee_upload_time : '',//Photo Attachment for Posted Proofs
            'service_date' => $service_date,
            'service_date_1' => $service_date_1,
            'service_date_2' => $service_date_2,
            'service_date_3' => $service_date,
            'service_time' => $serviceformattedTime,
            'service_time_1' => $service_time_1,
            'service_time_2' => $service_time_2,
            'service_time_3' => $serviceformattedTime,
            'service_time_am_1' => $service_time_am_1,
            'service_time_am_2' => $service_time_am_2,
            'service_time_pm_1' => $service_time_pm_1,
            'service_time_pm_2' => $service_time_pm_2,
            'sub_served_name_and_title' => $executedStatuses->first()->additional_info ? $executedStatuses->first()->additional_info : '', //Wage Garnishment Proof
            'party_served_name' => $party_served_name, //Summons Personal - Corp Reg Agent Template
            'party_served_name_2' => $jobInfo->servee->p_t_serve, //Generic Affidavit of Service with Notary Seal Section
            'service_by_leaving_with' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '', //Sub-Served Rent Notice Proof
            'servee_name' => $request->servee_name,
            'served_yes' => '', //FEDERAL AO 88A Subpoena
            'served_yes_1' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_yes_2' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_yes_3' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'left_with_the_summons' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_on' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_organization' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_no' => '', //FEDERAL AO 88A Subpoena
            'not_served_reason' => '', //FEDERAL AO 88A Subpoena
            'not_served' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'not_served_other' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'not_served_other_reason' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'paid_amount' => count($witness_fees) ? $witness_fees->sum('amount') : '', //FEDERAL AO 88A Subpoena
            'travel_cost' => '', //FEDERAL AO 88A Subpoena
            'service_address' => $request->address,
            'service_address_1' => $service_address_1,
            'service_address_2' => $service_address_2,
            'service_address_city_1' => $service_address_city_1,
            'service_address_city_2' => $service_address_city_2,
            'service_address_state_1' => $service_address_state_1,
            'service_address_state_2' => $service_address_state_2,
            'service_address_zip_code_1' => $service_address_zip_code_1,
            'service_address_zip_code_2' => $service_address_zip_code_2,
            'service_state' => $jobInfo->state, //Generic Affidavit of Service with Notary Seal Section
            'sex_gender' => property_exists($serveeInfo, 'servee_gender') ? $serveeInfo->servee_gender : '', //Generic Affidavit of Service with Notary Seal Section
            'race_or_color_of_skin' => property_exists($serveeInfo, 'servee_race') ? $serveeInfo->servee_race : '', //Generic Affidavit of Service with Notary Seal Section
            'hair_color' => property_exists($serveeInfo, 'servee_hair') ? $serveeInfo->servee_hair : '', //Generic Affidavit of Service with Notary Seal Section
            'age' => property_exists($serveeInfo, 'servee_age') ? $serveeInfo->servee_age : '', //Generic Affidavit of Service with Notary Seal Section
            'weight' => property_exists($serveeInfo, 'servee_weight') ? $serveeInfo->servee_weight : '', //Generic Affidavit of Service with Notary Seal Section
            'height' => property_exists($serveeInfo, 'servee_height') ? $serveeInfo->servee_height : '', //Generic Affidavit of Service with Notary Seal Section
            'served_on_date' => property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '', //Bank Levy Proof
            'served_at_time' => $executedStatuses->first()->time, //Bank Levy Proof
            'servee_address' => $jobInfo->address,
            'tenant_address' => $jobInfo->address,
            'person_to_serve' => $request->servee_name,
            'person_served' => $person_served, //Summons Personal - Corp Reg Agent Template
            'person_served_name' => $person_served_name, //Generic Affidavit of Service with Notary Seal Section
            'person_served_name_and_description' => $person_served_name_and_description,//POS-104 Template Plaintiff’s Claim
            'person_served_relationship' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '',//1011 Sub-Service Proof - Business
            'person_served_name_and_relationship' => $person_served_name_and_relationship, //Summons Personal - Corp Reg Agent Template
            'address_served' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //POS-SUB-001
            'date_of_delivery' => Carbon::createFromFormat('Y-m-d', $executed_order->date)->format('m/d/Y'), //POS-SUB-001
            'time_of_delivery' => Carbon::parse($executed_order->time)->format('h:i A'), //POS-SUB-001
            'was_paid' => count($witness_fees) ? 'Yes' : '', //POS-SUB-001
            'was_not_paid' => !count($witness_fees) ? 'Yes' : '', //POS-SUB-001
            'witness_public_entity' => count($public_entity_fees) ? 'Yes' : '', //POS-SUB-001
            'public_entity_amount' => count($public_entity_fees) ? $public_entity_fees->sum('amount') : '', //POS-SUB-001
            'not_ca_registered' => $checkbox_for_not_registered_server, //POS-SUB-001
            'ca_registered' => $checkbox_for_registered_server, //POS-SUB-001
            'employee_registered_ca_server' => $checkbox_for_employee_registered_ca_server, //POS-SUB-001
            'registered_professional_photocopier' => '', //POS-SUB-001
            'server_info' => $server_info, //POS-SUB-001
            'declare_under_penalty_of_perjury' => 'Yes', //POS-SUB-001
            'declare_ca_sheriff' => 'Yes', //POS-SUB-001
            'person_who_served' => $server_name,
            'person_who_served_name' => $server_name,
            'person_who_served_name_1' => $server_name,
            'person_who_served_name_2' => $server_name,
            'person_who_mailed_name' => $person_who_mailed_name,
            'mailed_by_person_who_served' => $mailed_by_person_who_served,
            'mailed_by_business' => '',//POS-104 Template Plaintiff’s Claim
            'mailed_by_staff' => $mailed_by_staff,//POS-104 Template Plaintiff’s Claim
            'served_by_personal_service' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? 'Yes' : '', //Summons Personal - Corp Reg Agent Template
            'served_by_personal_service_date' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? $service_date : '', //Summons Personal - Corp Reg Agent Template
            'served_by_personal_service_time' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? $service_time : '', //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service' => $served_by_substituted_service, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_date' => $served_by_substituted_service_date, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_time' => $served_by_substituted_service_time, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_name' => $served_by_substituted_service_name, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_business' => $served_by_substituted_service_business, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_home' => $served_by_substituted_service_home, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_physical_address_unknown' => $served_by_substituted_service_physical_address_unknown, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed' => $served_by_substituted_service_mailed, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_date' => $served_by_substituted_service_mailed_date, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_city' => $served_by_substituted_service_mailed_city, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_declaration_of_mailing' => $served_by_substituted_service_mailed_declaration_of_mailing, //Summons Personal - Corp Reg Agent Template
            'declaration_of_diligence' => $declaration_of_diligence, //Summons Personal - Corp Reg Agent Template
            'residence_service_address' => $residence_service_address,//POS-104 Template Plaintiff’s Claim
            'business_service_address' => $business_service_address,//POS-104 Template Plaintiff’s Claim
            'agency_name' => $server_agency_name, //Declaration of Non-Service
            'registered_agent_name' => $registered_agent_name,//POS-104 Template Plaintiff’s Claim
            'registered_agent_title' => $registered_agent_title,
            'agency_address' => $agency_address,
            'agency_address_1' => $agency_address,
            'agency_phone_number' => $agency_phone_number, //Declaration of Non-Service
            'agency_phone_number_1' => $server_agency_phone, //Declaration of Non-Service
            'agency_phone_number_2' => $server_agency_phone, //Declaration of Non-Service
            'agency_address_city' => $server_agency_address_city, //POS-104 Template Plaintiff’s Claim
            'agency_address_state' => $server_agency_address_state, //POS-104 Template Plaintiff’s Claim
            'agency_address_zip_code' => $server_agency_address_zip_code, //POS-104 Template Plaintiff’s Claim
            'sc_100_plaintiff_claim_checkbox' => $sc_100_plaintiff_claim_checkbox, //POS-104 Template Plaintiff’s Claim
            "sc_120_defendant's_claim_checkbox" => $sc_120_defendants_claim_checkbox, //POS-104 Template Plaintiff’s Claim
            'order_for_examination_checkbox' => $order_for_examination_checkbox, //POS-104 Template Plaintiff’s Claim
            'sc_134_checkbox' => $sc_134_checkbox, //POS-104 Template Plaintiff’s Claim
            'at_138_or_ej_125_checkbox' => $at_138_or_ej_125_checkbox, //POS-104 Template Plaintiff’s Claim
            'other_served_checkbox' => $other_served_checkbox, //POS-104 Template Plaintiff’s Claim
            'service_fee' => !empty($jobInfo->total_service_fees) ? $jobInfo->total_service_fees : 0.00, //Declaration of Non-Service
            'service_fees' => !empty($jobInfo->total_service_fees) ? $jobInfo->total_service_fees : 0.00, //Declaration of Non-Service
            'service_fees_1' => !empty($jobInfo->total_service_fees) ? $jobInfo->total_service_fees : 0.00, //Declaration of Non-Service
            'service_fees_2' => !empty($jobInfo->total_service_fees) ? $jobInfo->total_service_fees : 0.00, //Declaration of Non-Service
            'services_fee' => '', //FEDERAL AO 88A Subpoena
            'services_fee_total' => '', //FEDERAL AO 88A Subpoena
            'current_date' => Carbon::createFromFormat('Y-m-d', $executed_order->date)->format('m/d/Y'), //FEDERAL AO 88A Subpoena
            'server_title' => $server_name,
            'server_title_1' => $server_name,
            'server_role' => ucwords(str_replace('_', ' ', $server_role)), //Declaration of Non-Service
            'server_name' => $server_name,
            'subscribed_and_sworn_date' => '', //Generic Affidavit of Service with Notary Seal Section
            'notary_public_signature' => '', //Generic Affidavit of Service with Notary Seal Section
            'notary_permission_expiration_date' => '', //Generic Affidavit of Service with Notary Seal Section
            'company_name_address_city_state_zipcode_phone' => '', //FEDERAL AO 88A Subpoena
            'additional_details' => '', //FEDERAL AO 88A Subpoena
            'penalty_of_perjury_declaration' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_not_registered_server' => $i_am_checkbox_for_not_registered_server,
            'not_registered_california_process_server' => $checkbox_for_not_registered_server,
            'checkbox_for_exempt_from_registration' => $checkbox_for_exempt_from_registration,
            'exempt_from_registration' => $i_am_checkbox_for_exempt_from_registration,
            'checkbox_for_registered_server' => $i_am_checkbox_for_registered_server,
            'check_if_Reg_ca_process_server' => $checkbox_for_registered_server,
            'registered_california_process_server' => $checkbox_for_registered_server,
            'checkbox_for_registered_server_owner' => $i_am_checkbox_for_registered_server_owner,
            'registered_california_process_server_owner' => $checkbox_for_registered_server_owner,
            'checkbox_for_registered_server_employee' => $i_am_checkbox_for_registered_server_employee,
            'registered_california_process_server_employee' => $checkbox_for_registered_server_employee,
            'checkbox_for_california_sheriff_or_marshal' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_california_sheriff_or_marshal_2' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_registered_server_independent_contractor' => $i_am_checkbox_for_registered_server_independent_contractor,
            'registered_california_process_server_independent' => $checkbox_for_registered_server_independent_contractor,
            'check_if_independent_contractor' => $checkbox_for_registered_server_independent_contractor,
            'person_who_served_address' => $server_address_street_1 . ', ' . $server_address_city . ', ' . $server_address_state . ', ' . $server_address_zip_code,
            'person_who_served_phone_number' => $server_phone,
            'check_reg_number' => $server_registration_no ? 'Yes' : '',
            'registered_california_process_server_registration_number' => $registered_california_process_server_registration_number,
            'registration_number' => $server_registration_no,
            'registration_number_1' => $server_registration_no,
            'registration_number_2' => $server_registration_no,
            'check_reg_county' => $server_register_county ? 'Yes' : '',
            'registered_california_process_server_county' => $registered_california_process_server_county,
            'registration_county' => $server_register_county_name,
            'registration_county_1' => $server_register_county_name,
            'registration_county_2' => $server_register_county_name,
            'server_signature' => $server_name,
            'server_signature_name' => $server_name,
            'server_signature_name_1' => $server_name,
            'server_signature_name_2' => $server_name,
            'signature_name' => $server_name,
            'server_signature_date' => date('m-d-Y'),
            'server_signature_date_1' => date('m-d-Y'),
            'server_signature_date_2' => date('m-d-Y'),
            'signature_date' => date('m-d-Y'),
            'server_signature_time' => '', //FL-330 Family Law Personal Service 1011
            'attachment_a_document' => '',//Attachment A for Large Document Sets
            'service_documents' => $mailed_documents,//Declaration of Diligence needs to show when NEW BUTTON is clicked
            'documents' => $mailed_documents,  //POS-SUB-001
            'service_document_name' => $mailed_documents, //Bank Levy Proof
            'date_received' => $jobInfo->created_at->format('m/d/Y'), //FEDERAL AO 88A Subpoena
            'invoice_number' => $jobInfo->order_number,
            'invoice_number_1' => $jobInfo->order_number,
            'invoice_number_2' => $jobInfo->order_number,
            'small_claims_court_county' => $small_claims_court_county,
            'small_claims_court_branch' => $small_claims_court_branch,
            'small_claims_court_street_address' => $small_claims_court_street_address,
            'small_claims_court_city_state_zipcode' => $small_claims_court_city_state_zipcode,
            'photo_attachment_firm_name' => env('PHOTO_ATTACHMENT_FIRM_NAME')
        ];

        $attempt_count = $pendingAttempt + 1;
        $pending_orders_count = count($pending_orders);

        for ($i = 1; $i <= $attempt_count; $i++) {
            $pending_order_exists = $pending_orders_count >= $i;
            $is_executed_order = isset($executed_order) && ($pending_orders_count == $i - 1);
        
            $data["attempt_date_{$i}"] = $pending_order_exists ? $pending_orders[$i - 1]->date : ($is_executed_order ? $executed_order->date : '');
            $data["attempt_time_{$i}"] = $pending_order_exists ? $pending_orders[$i - 1]->time : ($is_executed_order ? $executed_order->time : '');
            $data["attempt_address_{$i}"] = $pending_order_exists ? $pending_orders[$i - 1]->address : ($is_executed_order ? $executed_order->address : '');
            $data["attempt_{$i}"] = $pending_order_exists ? $pending_orders[$i - 1]->status_name : ($is_executed_order ? $executed_order->status_name : '');
        }

        $photo_attachment_pos = [];

        foreach ($processServingForms as $servingForm) {
            DB::transaction(function () use ($servingForm, $jobInfo, $data, $request, $order, $executedStatuses, &$photo_attachment_pos, $capacity, $servee_type, $server_name,
                $server_agency_phone, $checkbox_for_not_registered_server, $checkbox_for_exempt_from_registration, $checkbox_for_registered_server, $checkbox_for_registered_server_owner,
                $checkbox_for_registered_server_employee, $checkbox_for_registered_server_independent_contractor, $server_registration_no, $server_register_county_name) {
                // Create and save the POS information first to get its ID
                $posInformation = new PosInformation();
                $posInformation->order_job_status_id = $jobInfo->id;
                $posInformation->order_id = $jobInfo->order->id;
                $posInformation->servee_name = $request->servee_name;
                $posInformation->servee_type = $servee_type;
                $posInformation->address = $request->address;
                $posInformation->user_id = $request->user_id;
                $posInformation->proof_type_id = $request->proof_type_id;
                $posInformation->pos_name =  $servingForm->form_name . (!empty($capacity) ? ' - ' . $capacity->name : '');
                $posInformation->capacity_id = $request->capacity_id;
                $posInformation->manner_of_service_id = $request->manner_of_service_id;
                $posInformation->jurisdiction = $request->jurisdiction;
                $posInformation->address_type = $request->address_type;
                $posInformation->pos_form_id = $servingForm->id;
                $posInformation->save();
            
                // Now generate the filename using the ID of the saved POS information
                $s3FileName = $jobInfo->order_number . '_' . $posInformation->id . '_pos.pdf';
            
                // Process the PDF
                if ($servingForm->mailing != '1' && $servingForm->certified_mailing != '1') {
                    $data['person_who_mailed_name'] = $server_name;
                    $data['agency_phone_number'] = $server_agency_phone;
                    $data['checkbox_for_not_registered_server'] = $checkbox_for_not_registered_server;
                    $data['checkbox_for_exempt_from_registration'] = $checkbox_for_exempt_from_registration;
                    $data['checkbox_for_registered_server'] = $checkbox_for_registered_server;
                    $data['checkbox_for_registered_server_owner'] = $checkbox_for_registered_server_owner;
                    $data['checkbox_for_registered_server_employee'] = $checkbox_for_registered_server_employee;
                    $data['checkbox_for_registered_server_independent_contractor'] = $checkbox_for_registered_server_independent_contractor;
                    $data['registered_california_process_server_registration_number'] = $server_registration_no;
                    $data['registered_california_process_server_county'] = $server_register_county_name;
                }

                $this->fillProcessServingPdf($servingForm, $data, $s3FileName);
            
                // Save the document with the generated filename
                $document = new Document();
                $document->order_id = $order->id;
                $document->case_no = $jobInfo->order->case->case_no;
                $document->type = ProcessServerStatus::PERSONALLY_SERVED;
                $document->pos = true;
                $document->s_no = $jobInfo->servee->id;
                $document->d_title = $executedStatuses->first()->status->name;
                $document->document = $s3FileName; // Use the generated filename
                $document->save();
            
                // Update the POS information with the document ID
                $posInformation->document_id = $document->id;
                $posInformation->save();


                if($servingForm->photo_attachment == 1 && $servingForm->status == 1){
                    $photo_attachment_pos[] = $posInformation->id;
                }
            });
        }

        return response()->json([
            'message' => 'Matching forms retrieved successfully',
            'processServingForms' => $processServingForms,
            'order' => $jobInfo,
            'photo_attachment_pos' => $photo_attachment_pos
        ]);
    }

    // For subpoena pos information
    public function create_subpoena_pos_information(Request $request){
        
        $request->validate([
            'servee_name' => 'required|string|max:255',
            'servee_type' => 'required|string|max:255',
            'address' => 'required|string|max:255', // Ensures address is a string and not too long
            'user_id' => 'required|integer', // Must be an integer and exist in the users table
            'proof_type_id' => 'required|integer|exists:proof_types,id', // Must exist in proof_types table
            'capacity_id' => 'nullable|integer|exists:capacities,id', // Must exist in capacities table
            'manner_of_service_id' => 'required|integer|exists:manner_of_services,id', // Must exist in manner_of_services table
            'jurisdiction' => 'nullable|string|max:255', // Should be a valid string
            'address_type' => 'nullable|string', // Must be one of these values
            'proof_type' => 'required|array', // Must be an array
        ]);

        $proofTypes = $request->proof_type; // This should be an array (e.g., [1, 2])
        $manner_of_service_id = $request->manner_of_service_id;
        $proof_type_details = ProofType::find($request->proof_type_id);
        $servee_type = $request->servee_type;

        $query = ProcessServingForm::whereIn('id', $proofTypes)->where('status', '1');
        $jobInfo = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'case.attorney_info',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'servees.documents',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'subpoena_court',
                    'non_ca_courts',
                    'leadParty',
                ]);
            },
            'settings',
            'server',
            'server.company',
            'server.company.state_details',
            'servee',
            'servee.documents',
            'all_status',
            'all_status.status',
        ])->where('id', $request->order_job_status_id)->first();

        if($servee_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $person_details = ProcessServer::find($request->user_id);
        } elseif ($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
            $person_details = admin::with('adminInfo')->find($request->user_id);
        }

        $order_statuses = $jobInfo->all_status;

        // Count where status type is 'pending'
        $pendingCount = collect($order_statuses)->filter(function ($status) {
            return $status['status']['type'] == ProcessServerStatus::STATUS_PENDING && $status['field_attempt'] == 1;
        })->count();

        if ($pendingCount < 5) {
            $pendingAttempt = 4;
        }
        else {
            $pendingAttempt = 9;
        }
        
        $status_id_array = $order_statuses->sortBy([['date', 'desc'], ['time', 'desc']])->pluck('id');

        $pending_orders = [];
        $executed_order = null;

        foreach ($status_id_array as $status_id) {
            $order_status = $order_statuses->find($status_id);
            $process_servers_status = $order_status->status;

            if($process_servers_status->type == ProcessServerStatus::STATUS_PENDING && $order_status->field_attempt && count($pending_orders) < $pendingAttempt) {
                array_push($pending_orders, $order_status);
            } elseif ($process_servers_status->type == ProcessServerStatus::STATUS_EXECUTED && empty($executed_order)) {
                $executed_order = $order_status;
            }

            if (count($pending_orders) == $pendingAttempt && !empty($executed_order)) {
                break;
            }
        }

        if ($jobInfo->server_role == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $server_details = $jobInfo->server;
            $server_name = $server_details->name;
            $server_phone = $server_details->phone;
            $server_registration_no = $server_details->registration_no;
            $server_address_street_1 = $server_details->street_address_1;
            $server_address_city = $server_details->city;
            $server_address_state = $server_details->state;
            $server_address_zip_code = $server_details->zip_code;
            $server_service_type = $server_details->service_type;
            $server_registered_as = $server_details->registered_as;
            $server_agency_name = $server_details->company?->name;
            $server_agency_phone = $server_details->company?->phone;
            $server_agency_address_city = $server_details->company?->city;
            $server_agency_address_state = $server_details->company?->state_details->name;
            $server_agency_address_zip_code = $server_details->company?->zip_code;
            $server_register_county = $server_details->register_county;
            $server_register_county_name = $server_details->register_county?->name;
            $server_role = $server_service_type;
        } elseif ($jobInfo->server_role == OrderStatus::STATUS_BY_TYPE_STAFF) {
            $server_details = $jobInfo->staff;
            $server_name = $server_details->name;
            $server_phone = $server_details->phone;
            $server_registration_no = $server_details->adminInfo?->process_reg;
            $server_address_street_1 = $server_details->adminInfo?->address;
            $server_address_city = $server_details->adminInfo?->city;
            $server_address_state = $server_details->adminInfo?->state;
            $server_address_zip_code = $server_details->adminInfo?->zip;
            $server_service_type = $server_details->adminInfo?->service_type;
            $server_registered_as = $server_details->adminInfo?->registered_as;
            $server_agency_name = $server_details->name;
            $server_agency_phone = $server_details->phone;
            $server_agency_address_city = $server_details->adminInfo?->city;
            $server_agency_address_state = $server_details->adminInfo?->state;
            $server_agency_address_zip_code = $server_details->adminInfo?->zip;
            $server_register_county = isset($server_details->adminInfo) && $server_details->adminInfo->reg_county_id ? County::find($server_details->adminInfo->reg_county_id) : null;
            $server_register_county_name = $server_details->adminInfo?->county;
            $server_role = $server_service_type;
        } else {
            $server_details = '';
            $server_name = '';
            $server_role = '';
            $server_phone = '';
            $server_registration_no = '';
            $server_address_street_1 = '';
            $server_address_city = '';
            $server_address_state = '';
            $server_address_zip_code = '';
            $server_service_type = '';
            $server_registered_as = '';
            $server_agency_name = '';
            $server_agency_phone = '';
            $server_agency_address_city = '';
            $server_agency_address_state = '';
            $server_agency_address_zip_code = '';
            $server_register_county = '';
            $server_register_county_name = '';
        }

        if (!empty($manner_of_service_id)) {
            $manner_of_service = MannerOfService::find($manner_of_service_id);
        }

        $processServingForms = $query->get();
        $attorney_for = !empty($jobInfo->order->orderLeadParty) ? $jobInfo->order->orderLeadParty->role : '';

        $checkbox_for_not_registered_server = (!in_array($server_service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
        $checkbox_for_exempt_from_registration = ($server_service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
        $checkbox_for_registered_server = ($server_service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
        $checkbox_for_registered_server_owner = ($server_registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
        $checkbox_for_registered_server_employee = ($server_registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
        $checkbox_for_registered_server_independent_contractor = ($server_registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
        $checkbox_for_employee_registered_ca_server = in_array($server_registered_as, [ProcessServer::REGISTERED_AS_EMPLOYEE, ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR]) ? "Yes" : '';

        $capacity = Capacity::find($request->capacity_id);

        $capacity_slug = $capacity->slug ?? '';

        $check_individual = ($capacity_slug == Capacity::INDIVIDUAL) ? "Yes" : '';
        $check_sole_proprietorship = ($capacity_slug == Capacity::SOLE_PROPRIETORSHIP) ? "Yes" : '';  
        $check_corporation = ($capacity_slug == Capacity::CORPORATION) ? "Yes" : ''; 
        $check_business_organization_form_unknown = ($capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) ? "Yes" : ''; 
        $check_defunct_corporation = ($capacity_slug == Capacity::DEFUNCT_CORPORATION) ? "Yes" : ''; 
        $check_minor = ($capacity_slug == Capacity::MINOR) ? "Yes" : ''; 
        $check_joint_stock_company_association = ($capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) ? "Yes" : ''; 
        $check_llc_association_or_partnership = ($capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) ? "Yes" : ''; 
        $check_authorized_person = ($capacity_slug == Capacity::AUTHORIZED_PERSON) ? "Yes" : ''; 
        $check_public_entity = ($capacity_slug == Capacity::PUBLIC_ENTITY) ? "Yes" : ''; 
        $as_occupant = $check_occupant = ($capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) ? "Yes" : '';  

        // Filter `all_status` by `type` in `process_servers_status`
        $executedStatuses = $jobInfo->order->all_status->filter(function ($status) {
            // Convert to JSON for response if needed            
            return $status->status->type == 'executed';
        });

        $dateTimeString = $executedStatuses->first()->created_at ?? null;
        
        // Using explode to separate date and time
        list($service_date, $service_time) = explode(' ', $dateTimeString);

        $service_date = \Carbon\Carbon::parse($service_date)->format('m-d-Y');

        // Separate hours, minutes, and seconds
        list($hour, $minute, $second) = explode(':', $service_time);
        
        // Initialize AM and PM variables
        $service_time_am = '';
        $service_time_pm = '';
        
        // Check if the time is AM or PM and assign accordingly
        if ((int)$hour < 12) {
            // AM case
            $service_time_am = $service_time;  // Store the time in AM
        } else {
            // PM case
            $service_time_pm = $service_time;  // Store the time in PM
        }
        
        $carbon_service_time = Carbon::createFromFormat('H:i:s', $service_time);
        $serviceformattedTime = $carbon_service_time->format('h:i a');

        // Replace "am" with "a.m." and "pm" with "p.m."
        $serviceformattedTime = str_replace(['am', 'pm'], ['a.m.', 'p.m.'], $serviceformattedTime);

        $service_time = $serviceformattedTime;
        
        // For Small Claims
        $served_date = $executedStatuses->first()->date ?? null;
        $served_date = \Carbon\Carbon::parse($served_date)->format('m-d-Y');
        $served_time = $executedStatuses->first()->time ?? null;

        // Separate hours, minutes, and seconds
        list($hour, $minute, $second) = explode(':', $served_time);
        
        // Initialize AM and PM variables
        $served_time_am = '';
        $served_time_pm = '';
        
        // Check if the time is AM or PM and assign accordingly
        if ((int)$hour < 12) {
            // AM case
            // For Small Claims
            $served_time_am = $served_time;  // Store the time in AM
        } else {
            // PM case
            // For Small Claims
            $served_time_pm = $served_time;  // Store the time in PM
        }

        // For Small Claims
        $carbon_served_time = Carbon::createFromFormat('H:i:s', $served_time);
        $servedformattedTime = $carbon_served_time->format('h:i a');

        // For Small Claims
        $servedformattedTime = str_replace(['am', 'pm'], ['a.m.', 'p.m.'], $servedformattedTime);

        // For Small Claims
        $served_time = $servedformattedTime;

        $service_date = $served_date;
        $service_time = $served_time;

        $order = Order::where('id', $jobInfo->order_id)->first();

        $jurisdiction = $jobInfo->order->case->jurisdiction_info;

        $attorney_info = $jobInfo->order->case->attorney_info;
        $attorney_state = $attorney_info->state_details->code;

        $serveeInfo = json_decode($jobInfo->servee_info); // Decode as an object
        $serveeInfo = empty($serveeInfo) ? new \stdClass() : $serveeInfo;

        $serveeData = [
            property_exists($serveeInfo, 'servee_person_served') ? 'Name: ' . $serveeInfo->servee_person_served : '',
            property_exists($serveeInfo, 'servee_title') ? 'Title or Relationship: ' . $serveeInfo->servee_title : '',
            property_exists($serveeInfo, 'servee_age') ? 'Age: ' . $serveeInfo->servee_age : '',
            property_exists($serveeInfo, 'servee_height') ? 'Height: ' . $serveeInfo->servee_height : '',
            property_exists($serveeInfo, 'servee_weight') ? 'Weight: ' . $serveeInfo->servee_weight : '',
            property_exists($serveeInfo, 'servee_gender') ? 'Gender: ' . ucfirst($serveeInfo->servee_gender) : '',
            property_exists($serveeInfo, 'servee_hair') ? 'Color: ' . ucfirst($serveeInfo->servee_hair) : '',
        ];
        
        // Remove empty values and join with commas
        $person_served_name_and_description = implode(', ', array_filter($serveeData));

        $mailed_documents = $jobInfo->servee->documents
                            ->filter(fn($doc) => $doc->pos == 0)
                            ->pluck('d_title')
                            ->implode(', ');
                             
        $agency_address = env('ADMIN_POS_COMPANY_ADDRESS');
        $agency_address_unit =  env('ADMIN_POS_COMPANY_STREET_ADDRESS') . ', ' . env('ADMIN_POS_COMPANY_ADDRESS_UNIT');
        $agency_address_city_state_zip =  env('ADMIN_POS_COMPANY_CITY') . ', ' . env('ADMIN_POS_COMPANY_STATE') . ' ' . env('ADMIN_POS_COMPANY_ZIP');
        
        $l_client = null;
        if ($jobInfo && $jobInfo->order && $jobInfo->order->parties) {
            $l_client = $jobInfo->order->parties->where('l_client', 'yes')->first();
        } 

        $manner_of_service = MannerOfService::find($manner_of_service_id);

        $onBehalfCondition = (!in_array($capacity_slug, [Capacity::INDIVIDUAL, Capacity::SOLE_PROPRIETORSHIP]));

        $invalidCapacitiesPersonOtherThanTheParty = [
            Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN,
            Capacity::ESTATE,
            Capacity::FICTITIOUS,
            Capacity::SOLE_PROPRIETORSHIP,
            Capacity::PUBLIC_ENTITY,
            Capacity::JOINT_STOCK_COMPANY_ASSOCIATION,
            Capacity::DEFUNCT_CORPORATION,
            Capacity::MINOR,
            Capacity::CORPORATION,
            Capacity::ASSOCIATION_OR_PARTNERSHIP,
            Capacity::INDIVIDUAL
        ];
        
        $personOtherThenTheParty = $manner_of_service->slug == MannerOfService::SUB_SERVED 
            || ($manner_of_service->slug == MannerOfService::PERSONALLY_SERVED 
                && in_array($capacity_slug, $invalidCapacitiesPersonOtherThanTheParty));

        $servee_title = property_exists($serveeInfo, 'servee_title') ? $serveeInfo->servee_title : '';
        $servee_agent = property_exists($serveeInfo, 'servee_agent') ? $serveeInfo->servee_agent : '';
        $servee_race = property_exists($serveeInfo, 'servee_race') ? $serveeInfo->servee_race : '';
        $servee_age = property_exists($serveeInfo, 'servee_age') ? $serveeInfo->servee_age : '';
        $servee_gender = property_exists($serveeInfo, 'servee_gender') ? $serveeInfo->servee_gender : '';
        $servee_height = property_exists($serveeInfo, 'servee_height') ? $serveeInfo->servee_height : '';
        $servee_weight = property_exists($serveeInfo, 'servee_weight') ? $serveeInfo->servee_weight : '';
        $servee_hair = property_exists($serveeInfo, 'servee_hair') ? $serveeInfo->servee_hair : '';
        $servee_mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
        $servee_mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
        $servee_other = property_exists($serveeInfo, 'servee_other') ? $serveeInfo->servee_other : '';
        $servee_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '';
        $servee_person_served = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '';  

        $servee_info_text = trim($servee_person_served);
        $servee_info_text_array = [];
        
        // Map of label => value (trimmed)
        $fields = [
            'Gender' => ucfirst(trim($servee_gender)),
            'Age'    => trim($servee_age),
            'Height' => trim($servee_height),
            'Weight' => trim($servee_weight),
            'Race'   => trim($servee_race),
            'Hair'   => trim($servee_hair),
            'Other'  => trim($servee_other),
        ];
        
        // Add only non-empty fields to the array
        foreach ($fields as $label => $value) {
            if ($value != '') {
                $servee_info_text_array[] = "{$label}: {$value}";
            }
        }
        
        // Append to text only if there's at least one field
        if (count($servee_info_text_array)) {
            $servee_info_text .= ' (' . implode(', ', $servee_info_text_array) . ')';
        }

        $as_the_person_sued_under_the_fictitious_name = '';
        $as_the_person_sued_under_the_fictitious_name_specify = '';
        $served_by_substituted_service_business = $request->address_type == 'Business' ? 'Yes' : '';
        $served_by_substituted_service_home = $request->address_type == 'Residence' ? 'Yes' : '';
        $served_by_substituted_service_physical_address_unknown = $request->address_type == 'Unknown' ? 'Yes' : '';
        $served_by_substituted_service_mailed = 'Yes';
        $served_by_substituted_service_mailed_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
        $served_by_substituted_service_mailed_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
        $served_by_substituted_service_mailed_declaration_of_mailing = 'Yes';
        $declaration_of_diligence = 'Yes';
        $person_served_name_and_relationship = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $request->servee_name . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '') : '';
        $served_by_substituted_service_name = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $servee_info_text : '';
        $person_served = $personOtherThenTheParty ? 'Yes' : '';
        $on_behalf_specify = '';            
        $on_behalf = '';
        $check_other_code_of_civil_procedure = '';
        $specify_other_code_of_civil_procedure_other = '';
        $by_other_means = ($manner_of_service->slug == MannerOfService::POSTED) ? 'Yes' : '';
        $specify_means_of_service_and_authorizing_code_section = ($manner_of_service->slug == MannerOfService::POSTED) ? 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time : '';
        $served_by_substituted_service = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? 'Yes' : '';
        $served_by_substituted_service_date = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $service_date : '';
        $served_by_substituted_service_time = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $service_time : '';
        $attorney_address = $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip;
        $attorney_address_1 = $attorney_info->street_address;
        $attorney_address_2 = $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip;
        $defendant_served_name = $servee_person_served;
        $defendant_address_mailed_to = $servee_address;

        if($servee_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $person_details = ProcessServer::with('company')->find($request->user_id);
            $person_who_mailed_name = $person_details->name;
            $agency_phone_number = $person_details->company?->phone;
            $i_am_checkbox_for_not_registered_server = (!in_array($person_details->service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
            $i_am_checkbox_for_exempt_from_registration = ($person_details->service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
            $i_am_checkbox_for_registered_server = ($person_details->service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_owner = ($person_details->registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_employee = ($person_details->registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_independent_contractor = ($person_details->registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
            $registered_california_process_server_registration_number = $person_details->registration_no;
            $registered_california_process_server_county = $person_details->register_county?->name;
        } elseif ($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
            $person_details = admin::with('adminInfo')->find($request->user_id);
            $person_who_mailed_name = $person_details->name;
            $agency_phone_number = $person_details->phone;
            $i_am_checkbox_for_not_registered_server = (!in_array($person_details->adminInfo?->service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
            $i_am_checkbox_for_exempt_from_registration = ($person_details->adminInfo?->service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
            $i_am_checkbox_for_registered_server = ($person_details->adminInfo?->service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_owner = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_employee = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
            $i_am_checkbox_for_registered_server_independent_contractor = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
            $registered_california_process_server_registration_number = $person_details->adminInfo?->process_reg;
            $registered_california_process_server_county = $person_details->adminInfo?->county;
        } else {
            $person_details = $server_details;
            $person_who_mailed_name = $server_name;
            $agency_phone_number = $server_agency_phone;
            $i_am_checkbox_for_not_registered_server = $checkbox_for_not_registered_server;
            $i_am_checkbox_for_exempt_from_registration = $checkbox_for_exempt_from_registration;
            $i_am_checkbox_for_registered_server = $checkbox_for_registered_server_employee;
            $i_am_checkbox_for_registered_server_owner = $checkbox_for_registered_server_owner;
            $i_am_checkbox_for_registered_server_employee = $checkbox_for_registered_server_employee;
            $i_am_checkbox_for_registered_server_independent_contractor = $checkbox_for_registered_server_independent_contractor;
            $registered_california_process_server_registration_number = $server_registration_no;
            $registered_california_process_server_county = $server_register_county_name;
        }

        if ($proof_type_details->slug == ProofType::SMALL_CLAIMS) {
            $address_city_state = '';

            if (!empty($jurisdiction->city_name)) {
                $address_city_state .= $jurisdiction->city_name . ', ';
            }

            if (!empty($jurisdiction->state)) {
                $state = State::where('code', $jurisdiction->state)->first();
                $address_city_state .= (!empty($state) ? $state->name : $jurisdiction->state) . ', ';
            }

            if (!empty($jurisdiction->zip_code)) {
                $address_city_state .= $jurisdiction->zip_code;
            }

            $address_city_state = rtrim($address_city_state, ', ');

            $small_claims_court_county = $jurisdiction->county_name;
            $small_claims_court_street_address = $jurisdiction->address;
            $small_claims_court_city_state_zipcode = $address_city_state;
            $small_claims_court_branch = $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '';
            $person_served_name = '';
            $party_served_name = '';
            $registered_agent_name = '';
            $registered_agent_title = '';
            $order_document = $jobInfo->order->documents->where('s_no', $jobInfo->servee_id)->first();
            $sc_100_plaintiff_claim_checkbox = '';
            $sc_120_defendants_claim_checkbox = '';
            $order_for_examination_checkbox = '';
            $sc_134_checkbox = '';
            $at_138_or_ej_125_checkbox = '';
            $other_served_checkbox = '';
            $serve_the_subject_with = '';
            $person_served_name_and_description = $servee_info_text;
            $mailed_by_person_who_served = '';
            $mailed_by_staff = '';

            if (in_array($capacity_slug, [Capacity::INDIVIDUAL, Capacity::SOLE_PROPRIETORSHIP, Capacity::FICTITIOUS])) {
                $person_served_name = $jobInfo->servee->p_t_serve;
            } else {
                $party_served_name = $jobInfo->servee->p_t_serve;
                $registered_agent_name = $servee_agent;
                if (in_array($capacity_slug, [Capacity::ASSOCIATION_OR_PARTNERSHIP, Capacity::CORPORATION, Capacity::JOINT_STOCK_COMPANY_ASSOCIATION])) {
                    $registered_agent_title = 'Registered Agent';
                }
                else {
                    $registered_agent_title = $servee_title;
                }    
            }

            if($order_document->d_title == "Plaintiff's Claim and ORDER to Go to Small Claims Court") {
                $sc_100_plaintiff_claim_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Defendant's Claim and ORDER to Go to Small Claims Court (Small Claims)") {
                $sc_120_defendants_claim_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Application and Order to Produce Statement of Assets and to Appear for Examination") {
                $order_for_examination_checkbox = 'Yes';
                $sc_134_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Application and Order for Appearance and Examination") {
                $order_for_examination_checkbox = 'Yes';
                $at_138_or_ej_125_checkbox = 'Yes';
            } else {
                $other_served_checkbox = 'Yes';
                $serve_the_subject_with = $order_document->d_title;
            }

            if (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::PERSONALLY_SERVED) {
                $service_address = $request->address;
                $service_date_1 = $served_date;
                $service_time_1 = $carbon_served_time->format('h:i');
                $service_time_am_1 = $carbon_served_time->format('H') < 12 ? 'Yes' : '';
                $service_time_pm_1 = $carbon_served_time->format('H') >= 12 ? 'Yes' : '';
                $service_address_1 = $request->address;
                $service_address_city_1 = $jobInfo->city;
                $service_address_state_1 = $jobInfo->state_details->code;
                $service_address_zip_code_1 = $jobInfo->zip_code;
                $person_served_name_and_description = '';
                $mailing_date = $mailing_city = '';
                $service_date_2 = $service_time_2 = $service_time_am_2 = $service_time_pm_2 = '';
                $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
                $residence_service_address = $business_service_address = $mailing_address_service_address = ''; 
            } elseif (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED) {
                $service_address = $request->address;
                $service_date_2 = $service_date;
                $service_time_2 = $carbon_served_time->format('h:i');
                $service_time_am_2 = $carbon_served_time->format('H') < 12 ? 'Yes' : '';
                $service_time_pm_2 = $carbon_served_time->format('H') >= 12 ? 'Yes' : '';
                $service_address_2 = $request->address;
                $service_address_city_2 = $jobInfo->city;
                $service_address_state_2 = $jobInfo->state_details->code;
                $service_address_zip_code_2 = $jobInfo->zip_code;
                $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
                $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
                $service_date_1 = $service_time_1 = $service_time_am_1 = $service_time_pm_1 = '';
                $service_address_1 = $service_address_city_1 = $service_address_state_1 = $service_address_zip_code_1 = '';
                $residence_service_address = ($request->address_type == 'Residence') ? 'Yes' : '';//POS-104 Template Plaintiff’s Claim
                $business_service_address = ($request->address_type == 'Business') ? 'Yes' : '';//POS-104 Template Plaintiff’s Claim
                $mailing_address_service_address = ($request->address_type == 'Unknown') ? 'Yes' : ''; //POS-104 Template Plaintiff’s Claim
            } else {
                $service_address = $request->address;
                $service_date_1 = $service_time_1 = $service_time_am_1 = $service_time_pm_1 = '';
                $service_address_1 = $service_address_city_1 = $service_address_state_1 = $service_address_zip_code_1 = '';
                $service_date_2 = $service_time_2 = $service_time_am_2 = $service_time_pm_2 = '';
                $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
                $mailing_date = $mailing_city = '';
                $residence_service_address = $business_service_address = $mailing_address_service_address = ''; 
            }

            if (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED) {
                if($servee_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
                    $mailed_by_person_who_served = 'Yes';
                } elseif($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                    $mailed_by_staff = 'Yes';
                }
            }
            $person_left_with = '';
            $served_agent_tenant_details = '';
        } else if ($proof_type_details->slug == ProofType::LEVY_EWO){
            $attorney_address = $attorney_info->street_address;
            $attorney_address_2 = $attorney_info->street_address;            
            $defendant_served_name = $request->servee_name;
            $defendant_address_mailed_to = $request->address;
            $person_served_name = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : ''; //Generic Affidavit of Service with Notary Seal Section
            $person_left_with = $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $person_served_name_and_relationship = $servee_info_text . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $sub_served_name_and_title = $person_left_with;
            $party_served_name = $jobInfo->servee->p_t_serve; //Summons Personal - Corp Reg Agent Template
            $served_agent_tenant_details = $party_served_name . ' - c/o ' . $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $registered_agent_name = $server_details->name; //POS-104 Template Plaintiff’s Claim
            $registered_agent_title = '';
            $sc_100_plaintiff_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_120_defendants_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $order_for_examination_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_134_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $at_138_or_ej_125_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $other_served_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $serve_the_subject_with = $mailed_documents; //Summons OTP Posting
            $mailed_by_person_who_served = $server_details->name;
            $mailed_by_staff = ''; //POS-104 Template Plaintiff’s Claim
            $service_address = $request->address;
            $service_address_1 = $request->address;
            $service_address_city_1 = $jobInfo->city;
            $service_address_state_1 = $jobInfo->state_details->code;
            $service_address_zip_code_1 = $jobInfo->zip_code;
            $service_date_1 = $service_date_2 = $service_date;
            $service_time_1 = $service_time_2 = $service_time;
            $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
            $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
            $service_time_am_1 = $service_time_pm_1 = '';
            $service_time_am_2 = $service_time_pm_2 = '';
            $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
            $residence_service_address = ($request->address_type == 'Residence') ? $request->address : '';//POS-104 Template Plaintiff’s Claim
            $business_service_address = ($request->address_type == 'Business') ? $request->address : '';//POS-104 Template Plaintiff’s Claim
            $mailing_address_service_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : ''; //POS-104 Template Plaintiff’s Claim
            $small_claims_court_county = '';
            $small_claims_court_branch = '';
            $small_claims_court_street_address = '';
            $small_claims_court_city_state_zipcode = '';
        } else {
            $person_served_name = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : ''; //Generic Affidavit of Service with Notary Seal Section
            $person_left_with = $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $sub_served_name_and_title = $person_left_with;
            $party_served_name = $jobInfo->servee->p_t_serve; //Summons Personal - Corp Reg Agent Template
            $served_agent_tenant_details = $party_served_name . ' - c/o ' . $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $registered_agent_name = $server_details->name; //POS-104 Template Plaintiff’s Claim
            $registered_agent_title = '';
            $sc_100_plaintiff_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_120_defendants_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $order_for_examination_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_134_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $at_138_or_ej_125_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $other_served_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $serve_the_subject_with = $mailed_documents; //Summons OTP Posting
            $mailed_by_person_who_served = $server_details->name;
            $mailed_by_staff = ''; //POS-104 Template Plaintiff’s Claim
            $service_address = $request->address;
            $service_address_1 = $request->address;
            $service_address_city_1 = $jobInfo->city;
            $service_address_state_1 = $jobInfo->state_details->code;
            $service_address_zip_code_1 = $jobInfo->zip_code;
            $service_date_1 = $service_date_2 = $service_date;
            $service_time_1 = $service_time_2 = $service_time;
            $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
            $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
            $service_time_am_1 = $service_time_pm_1 = '';
            $service_time_am_2 = $service_time_pm_2 = '';
            $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
            $residence_service_address = ($request->address_type == 'Residence') ? $request->address : '';//POS-104 Template Plaintiff’s Claim
            $business_service_address = ($request->address_type == 'Business') ? $request->address : '';//POS-104 Template Plaintiff’s Claim
            $mailing_address_service_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : ''; //POS-104 Template Plaintiff’s Claim
            $small_claims_court_county = '';
            $small_claims_court_branch = '';
            $small_claims_court_street_address = '';
            $small_claims_court_city_state_zipcode = '';
        }

        
        if (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $person_served_name_and_relationship = '';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $served_by_substituted_service_name = ($request->address_type == 'Business' ? $servee_person_served : $servee_info_text ) . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ' ' . $serveeInfo->servee_title : '');

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED_AGENT == $manner_of_service->slug 
                && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
                && $capacity_slug == Capacity::CORPORATION) {
            
            $person_served_name_and_relationship = $servee_person_served . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $person_served = 'Yes';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served_name_and_relationship = property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? 'By Serving ' . $serveeInfo->servee_agent . ', Registered Agent' : '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';
            $served_by_substituted_service_name = $servee_info_text . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ' ' . $serveeInfo->servee_title : '');
        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED_AGENT == $manner_of_service->slug 
                && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
                && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {
            
            $person_served_name_and_relationship = $servee_person_served . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $person_served = 'Yes';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served_name_and_relationship = property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? 'By Serving ' . $serveeInfo->servee_agent . ', Registered Agent' : '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
                && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
                && $capacity_slug == Capacity::TRUST) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 416.70';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” Public Entity c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');            
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::TRUST) {
                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 416.70';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::AUTHORIZED_PERSON) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::AUTHORIZED_PERSON) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                  
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ESTATE) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.10';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ESTATE) {
            
            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_ORGANIZATION && $request->address_type == 'Business') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            elseif ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && ($request->address_type == 'Business' || $request->address_type == 'Residence')) {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::FICTITIOUS) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $request->servee_name . '”';                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.10';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::FICTITIOUS) {

            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $request->servee_name . '”';                
            $specify_other_code_of_civil_procedure_other = '';
            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_ORGANIZATION && $request->address_type == 'Business') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            elseif ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && ($request->address_type == 'Business' || $request->address_type == 'Residence')) {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::SOLE_PROPRIETORSHIP) {

            $check_individual = 'Yes';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'CCP § 415.10';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::SOLE_PROPRIETORSHIP) {

            $check_individual = 'Yes';
            $on_behalf_specify = '';            
            $on_behalf = '';

            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && ($request->address_type == 'Business' || $request->address_type == 'Residence')) {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            }
        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::PUBLIC_ENTITY) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';   
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';
        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::PUBLIC_ENTITY) {
                
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';            
            $on_behalf_specify = 'By serving [' . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '') . '] at the Office of ' . $jobInfo->servee->p_t_serve;
            $on_behalf = 'Yes';
        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                   
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');            
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) {
                
            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_ORGANIZATION && $request->address_type == 'Business') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
            }
            elseif ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && $request->address_type == 'Residence') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            }

            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::DEFUNCT_CORPORATION) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::DEFUNCT_CORPORATION) {
                
            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_ORGANIZATION && $request->address_type == 'Business') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
            }
            elseif ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && $request->address_type == 'Residence') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            }

            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $request->servee_name . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::MINOR) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';   
            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $request->servee_name . '”';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::MINOR) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';            
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $person_served = '';
            $person_served_name_and_relationship = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = $jobInfo->servee->p_t_serve;
            $on_behalf = 'Yes';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;
            $served_by_substituted_service_name = $servee_person_served . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ', ' . $serveeInfo->servee_title : '');
            $as_occupant = '';
        }


        $servee = $jobInfo->servee;
        $defendant_or_respondent = $plaintiff_or_petitioner = '';        
        
        if ($servee->role_type == 'plaintiff') {
            $plaintiff_or_petitioner = $servee->p_t_serve;
            $defendant_or_respondent = $jobInfo->order->defendantParty->name;
        } elseif ($servee->role_type == 'defendant') {
            $plaintiff_or_petitioner = $jobInfo->order->plaintiffParty->name;
            $defendant_or_respondent = $servee->p_t_serve;            
        } else {
            $plaintiff_or_petitioner = $jobInfo->order->plaintiffParty->name;
            $defendant_or_respondent = $jobInfo->order->defendantParty->name;
        }

        $witness_fees = CustomHelpers::filterOrderFees($jobInfo->job_id, OrderFee::FOR_WITNESS_FEE);
        $public_entity_fees = CustomHelpers::filterOrderFees($jobInfo->job_id, OrderFee::FOR_PUBLIC_ENTITY);
        $server_info = $server_name . ", " . $agency_address . ", " . env("ADMIN_PHONE");
        $server_info_name = $server_name;
        $server_info_address_unit = $agency_address_unit;
        $server_info_city_state_zip = $agency_address_city_state_zip;
        $server_info_phone = env("ADMIN_PHONE");

        $service_fees = OrderFee::where('job_id', $jobInfo->job_id)
        ->where('order_id', $jobInfo->order_id)
        ->where('type', OrderFee::TYPE_SERVICE)
        ->get()
        ->sum(function ($fee) {
            return $fee->amount * $fee->quantity;
        });

        $service_fees = $service_fees > 0 ? $service_fees : '0.00';

        $total_service_fees = $service_fees + $jobInfo->amount;

        $total_service_fees = number_format((float) $total_service_fees, 2, '.', '');

        $date_of_delivery = $executed_order->date
            ? Carbon::createFromFormat('Y-m-d', $executed_order->date)->format('m-d-Y')
            : '';

        $time_of_delivery = $executed_order->time
            ? str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], date('h:i A', strtotime($executed_order->time)))
            : '';

        $photo_attachment_date = $date_of_delivery;
        $photo_attachment_time = $time_of_delivery;

        $total_witness_fees = count($witness_fees) ? number_format($witness_fees->sum('amount'), 2, '.', '') : '';

        $total_public_entity_fees = count($public_entity_fees) ? number_format($public_entity_fees->sum('amount'), 2, '.', '') : '';

        $hearing_date = !empty($jobInfo->hearing_date) ? \Carbon\Carbon::parse($jobInfo->hearing_date)->format('m-d-Y') : '';
        $hearing_time = !empty($jobInfo->hearing_time) ? \Carbon\Carbon::parse($jobInfo->hearing_time)->format('h:i A') : '';

        $service_by_leaving_with = $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '');

        $data = [
            'attorney_name_and_bar' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'attorney_name_bar_number' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'attorney_name' => $attorney_info->name,
            'attorney_name_1' => $attorney_info->name,
            'attorney_name_2' => $attorney_info->name,
            'attorney_client_name' => $attorney_info->name,
            'attorney_info' => $attorney_info->name,
            'attorney_name_and_bar_number' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'bar_number' => $attorney_info->b_id,
            'attorney_bar' => $attorney_info->b_id,
            'attorney_bar_id' => $attorney_info->b_id,
            'attorney_bar_number' => $attorney_info->b_id,
            'attorney_firm' => $attorney_info->firm_name,
            'attorney_firm_name' => $attorney_info->firm_name,
            'firm_name' => $attorney_info->firm_name,
            'attorney_firm_name_1' => $attorney_info->firm_name,
            'attorney_firm_name_2' => $attorney_info->firm_name,
            'attorney_firm_business_name' => $attorney_info->firm_name,
            'attorney_telephone_number' => $attorney_info->phone,
            'attorney_phone_number' => $attorney_info->phone,
            'attorney_phone_number_1' => $attorney_info->phone,
            'attorney_phone_number_2' => $attorney_info->phone,
            'attorney_phone' => $attorney_info->phone,
            'client_phone_number' => $attorney_info->phone,
            'attorney_telephone' => $attorney_info->phone,
            'attorney_fax' => '', //Photo Attachment for Posted Proofs
            'attorney_email' => $attorney_info->email,
            'attorney_address' => $attorney_address,
            'attorney_address_1' => $attorney_address_1,
            'attorney_address_line_1' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'address_line_1' => $attorney_info->street_address,
            'client_address' => $attorney_info->street_address,
            'attorney_address_2' => $attorney_address_2,
            'attorney_address_line_2' => $attorney_info->street_address,
            'address_line_2' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_address_city' => $attorney_info->city,
            'attorney_address_state' => $attorney_state,
            'attorney_address_zip_code' => $attorney_info->zip,
            'client_city_state_zipcode' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code_1' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code_2' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_for' => $attorney_for,
            'attorney_for_1' => $attorney_for,
            'attorney_for_name' => $attorney_for,
            'attorney_for_plaintiff_or_defendant' => $attorney_for,
            'attorney_for_which_party' => $attorney_for,
            'attorney_for_which_party_1' => $attorney_for,
            'attorney_for_which_party_2' => $attorney_for,
            'court_street_address' => $jurisdiction->address ? $jurisdiction->address : '', //Summons Personal - Corp Reg Agent Template
            'court_county' => $jurisdiction->county_name,
            'court_county_1' => $jurisdiction->county_name,
            'court_county_2' => $jurisdiction->county_name,
            'court_county_branch' => $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '',
            'county_branch_address_line_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address' => $jurisdiction->address ? $jurisdiction->address : '',
            'court_address_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address_1_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address_2_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'city_state_zipcode' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'branch_name' => $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '', //POS-SUB-001
            'street_address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-SUB-001
            'mailing_address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-SUB-001
            'superior_court_county' => $jurisdiction->county_name, //POS-SUB-001
            'court_address_1_2' => $jurisdiction->address ? $jurisdiction->address : '', //Bank Levy Proof
            'court_address_2_2' => $jurisdiction->address ? $jurisdiction->address : '', //Bank Levy Proof
            'county_branch_address_line_2' => $jurisdiction->address ? $jurisdiction->address : '', //1011 Sub-Service Proof - Business
            'court_address_2' => $jurisdiction->address ? $jurisdiction->address : '', //Wage Garnishment Proof
            'court_county_branch_full__address' => $jurisdiction->address ? $jurisdiction->address : '',  //POS-104 Template Plaintiff’s Claim
            'court_city' => $jurisdiction->city_name, 
            'court_state' => $jurisdiction->state, 
            'state_name' => '', //Notary //Not Necessary right now
            'court_zipcode' => $jurisdiction->zip_code,
            'court_city_state_zip' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_state_and_zip_code_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_state_and_zip_code_2' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_zip' => $jurisdiction->city_name . ' ' . $jurisdiction->zip_code,
            'court_branch' => $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '',
            'court_name' => $jurisdiction->court_name,
            'short_case_title' => $jobInfo->order->case->case_title,
            'short_title_of_case' => $jobInfo->order->case->case_title,
            'short_title_of_case_1' => $jobInfo->order->case->case_title,
            'short_title_of_case_2' => $jobInfo->order->case->case_title,
            'levy_officer_number' => '', //Wage Garnishment Proof //Manually Fill
            'levy_officer_number_1' => '', //Bank Levy Proof //Manually Fill
            'levy_officer_number_2' => '', //Bank Levy Proof //Manually Fill
            'plaintiff_or_petitioner' => $plaintiff_or_petitioner,
            'plaintiff_or_petitioner_1' => $plaintiff_or_petitioner,
            'plaintiff' => $jobInfo->order->plaintiffParty->name,
            'defendant_or_respondent' => $defendant_or_respondent,
            'defendant_or_respondent_1' => $defendant_or_respondent,
            'defendant' => $jobInfo->order->defendantParty->name,
            'defendant_served_name' => $defendant_served_name, //Bank Levy Proof
            'defendant_address_mailed_to' => $defendant_address_mailed_to, //Bank Levy Proof
            'other_parent_party' => '', //FL-330 Family Law Personal Service 1011 //Not Necessary right now
            'case_hearing_date' => $hearing_date,
            'hearing_date' => $hearing_date,
            'case_hearing_date_1' => $hearing_date,
            'case_hearing_time' => $hearing_time,
            'hearing_time' => $hearing_time,
            'case_hearing_time_1' => $hearing_time,
            'court_dept' => $jobInfo->dept_div,
            'case_dep_or_div' => $jobInfo->dept_div,
            'case_dep_or_div_1' => $jobInfo->dept_div,
            'case_number' => $jobInfo->order->case->case_no,
            'case_number_1' => $jobInfo->order->case->case_no,
            'case_number_2' => $jobInfo->order->case->case_no,
            'acknowledgement_of_receipt' => ($manner_of_service->slug == MannerOfService::MAILING) ? 'Yes' : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_date' => ($manner_of_service->slug == MannerOfService::MAILING) ? (property_exists($serveeInfo, 'servee_mailing_date') ? \Carbon\Carbon::parse($serveeInfo->servee_mailing_date)->format('m-d-Y') : '') : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_city' => ($manner_of_service->slug == MannerOfService::MAILING) ? (property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '') : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_two_copies_of_return_envelope' => '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'california_with_return_receipt' => '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'by_other_means' => $by_other_means, //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'specify_means_of_service_and_authorizing_code_section' => $specify_means_of_service_and_authorizing_code_section, //Summons Personal - Corp Reg Agent Template
            'specify_means_of_service_and_authorizing_code_section_1' => $specify_means_of_service_and_authorizing_code_section, //Summons Sub-Served -Unnamed Occupants Home
            'specify_means_of_service_and_authorizing_code_section_2' => $specify_means_of_service_and_authorizing_code_section, //Summons Sub-Served -Unnamed Occupants Home
            'additional_page_describing_service_attached' => '', //Summons Personal - Corp Reg Agent Template
            'as_an_individual_defendant' => $check_individual, //Summons Personal - Corp Reg Agent Template
            'as_the_person_sued_under_the_fictitious_name' => $as_the_person_sued_under_the_fictitious_name, //Summons Personal - Corp Reg Agent Template
            'as_the_person_sued_under_the_fictitious_name_specify' => $as_the_person_sued_under_the_fictitious_name_specify, //Summons Personal - Corp Reg Agent Template
            'as_occupant' => $as_occupant, //Summons Personal - Corp Reg Agent Template
            'on_behalf' => $on_behalf, //Summons Personal - Corp Reg Agent Template
            'on_behalf_specify' => $on_behalf_specify, //Summons Personal - Corp Reg Agent Template
            'check_corporation' => $check_corporation, //Summons Personal - Corp Reg Agent Template
            'check_business_organization_form_unknown' => $check_business_organization_form_unknown, //Summons Personal - Corp Reg Agent Template
            'check_defunct_corporation' => $check_defunct_corporation, //Summons Personal - Corp Reg Agent Template
            'check_minor' => $check_minor, //Summons Personal - Corp Reg Agent Template
            'check_joint_stock_company_association' => $check_joint_stock_company_association, //Summons Personal - Corp Reg Agent Template
            'check_llc_association_or_partnership' => $check_llc_association_or_partnership, //Summons Personal - Corp Reg Agent Template
            'check_authorized_person' => $check_authorized_person, //Summons Personal - Corp Reg Agent Template
            'check_public_entity' => $check_public_entity, //Summons Personal - Corp Reg Agent Template
            'check_occupant' => $check_occupant, //Summons Personal - Corp Reg Agent Template
            'check_other_code_of_civil_procedure' => $check_other_code_of_civil_procedure, //Summons Personal - Corp Reg Agent Template
            'specify_other_code_of_civil_procedure_other' => $specify_other_code_of_civil_procedure_other, //Summons Personal - Corp Reg Agent Template
            'check_ward_of_conservatee' => '', //Summons Sub-Served - Corp Business
            'ref_no_or_file_no' => $jobInfo->order->b_code,
            'ref_or_file_number' => $jobInfo->order->b_code,
            'ref_or_file_number_1' => $jobInfo->order->b_code,
            'ref_or_file_number_2' => $jobInfo->order->b_code,
            'mailed_date' => $servee_mailing_date ? \Carbon\Carbon::parse($servee_mailing_date)->format('m-d-Y') : '', //Bank Levy Proof
            'document_served' => $mailed_documents, //Bank Levy Proof
            'served_copy_others_specify' => '', //Summons Personal - Corp Reg Agent Template
            'subject_name' => $party_served_name, //Photo Attachment for Posted Proofs
            'date_of_mailing' => property_exists($serveeInfo, 'servee_mailing_date') ? \Carbon\Carbon::parse($serveeInfo->servee_mailing_date)->format('m-d-Y') : '',
            'mailing_date' => $mailing_date,
            'mailed_documents' => $mailed_documents, //Certified Mailing Proof “No” Return Receipt Requested
            'mailed_from_city' => property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '',
            'city_mailed_from' => $servee_mailing_city,
            'mailing_city' => $mailing_city,
            'mailed_to_name' => $party_served_name,
            'mailed_to_address' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //Certified Mailing Proof “No” Return Receipt Requested
            'court_mailing_address' => $jurisdiction->address ? $jurisdiction->address : '', 
            'mailing_address_service_address' => $mailing_address_service_address, //POS-104 Template Plaintiff’s Claim
            'personal_serve_attempt_date' => \Carbon\Carbon::parse($executedStatuses->first()->date)->format('m-d-Y'),
            'personal_serve_attempt_time' => \Carbon\Carbon::parse($executedStatuses->first()->time)->format('h:i A'), //Sub-Served Rent Notice Proof
            'serve_the_subject_with' => $serve_the_subject_with,//Summons OTP Posting
            'photo_attachment_name' => 'Service Completion Photo',//Photo Attachment for Posted Proofs
            'photo_attachment_date' => $photo_attachment_date,//Photo Attachment for Posted Proofs
            'photo_attachment_time' => $photo_attachment_time,//Photo Attachment for Posted Proofs
            'service_date' => $service_date,
            'service_date_1' => $service_date_1,
            'service_date_2' => $service_date_2,
            'service_date_3' => $service_date,
            'service_time' => $service_time,
            'service_time_1' => $service_time_1,
            'service_time_2' => $service_time_2,
            'service_time_3' => $service_time,
            'service_time_am_1' => $service_time_am_1,
            'service_time_am_2' => $service_time_am_2,
            'service_time_pm_1' => $service_time_pm_1,
            'service_time_pm_2' => $service_time_pm_2,
            'sub_served_name_and_title' => $sub_served_name_and_title, //Wage Garnishment Proof
            'party_served_name' => $party_served_name, //Summons Personal - Corp Reg Agent Template
            'party_served_name_2' => $jobInfo->servee->p_t_serve, //Generic Affidavit of Service with Notary Seal Section
            'service_by_leaving_with' => $service_by_leaving_with, //Sub-Served Rent Notice Proof
            'servee_name' => $request->servee_name,
            'served_yes' => '', //FEDERAL AO 88A Subpoena
            'served_yes_1' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_yes_2' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_yes_3' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'left_with_the_summons' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_on' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_organization' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_no' => '', //FEDERAL AO 88A Subpoena
            'not_served_reason' => '', //FEDERAL AO 88A Subpoena
            'not_served' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'not_served_other' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'not_served_other_reason' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'paid_amount' => $total_witness_fees, //FEDERAL AO 88A Subpoena
            'travel_cost' => '', //FEDERAL AO 88A Subpoena
            'service_address' => $service_address,
            'service_address_1' => $service_address_1,
            'service_address_2' => $service_address_2,
            'service_address_city_1' => $service_address_city_1,
            'service_address_city_2' => $service_address_city_2,
            'service_address_state_1' => $service_address_state_1,
            'service_address_state_2' => $service_address_state_2,
            'service_address_zip_code_1' => $service_address_zip_code_1,
            'service_address_zip_code_2' => $service_address_zip_code_2,
            'service_state' => $jobInfo->state_details->code, //Generic Affidavit of Service with Notary Seal Section
            'sex_gender' => property_exists($serveeInfo, 'servee_gender') ? $serveeInfo->servee_gender : '', //Generic Affidavit of Service with Notary Seal Section
            'race_or_color_of_skin' => property_exists($serveeInfo, 'servee_race') ? $serveeInfo->servee_race : '', //Generic Affidavit of Service with Notary Seal Section
            'hair_color' => property_exists($serveeInfo, 'servee_hair') ? $serveeInfo->servee_hair : '', //Generic Affidavit of Service with Notary Seal Section
            'age' => property_exists($serveeInfo, 'servee_age') ? $serveeInfo->servee_age : '', //Generic Affidavit of Service with Notary Seal Section
            'weight' => property_exists($serveeInfo, 'servee_weight') ? $serveeInfo->servee_weight : '', //Generic Affidavit of Service with Notary Seal Section
            'height' => property_exists($serveeInfo, 'servee_height') ? $serveeInfo->servee_height : '', //Generic Affidavit of Service with Notary Seal Section
            'served_on_date' => property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '', //Bank Levy Proof
            'served_at_time' => $executedStatuses->first()->time, //Bank Levy Proof
            'servee_address' => $jobInfo->address,
            'tenant_address' => $jobInfo->address,
            'person_to_serve' => $request->servee_name,
            'person_served' => $person_served, //Summons Personal - Corp Reg Agent Template
            'person_served_name' => $person_served_name, //Generic Affidavit of Service with Notary Seal Section
            'person_served_name_and_description' => $person_served_name_and_description,//POS-104 Template Plaintiff’s Claim
            'person_served_relationship' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '',//1011 Sub-Service Proof - Business
            'person_served_name_and_relationship' => $person_served_name_and_relationship, //Summons Personal - Corp Reg Agent Template
            'address_served' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //POS-SUB-001
            'date_of_delivery' => $date_of_delivery, //POS-SUB-001
            'time_of_delivery' => $time_of_delivery, //POS-SUB-001
            'was_paid' => count($witness_fees) ? 'Yes' : '', //POS-SUB-001
            'was_not_paid' => !count($witness_fees) ? 'Yes' : '', //POS-SUB-001
            'witness_public_entity' => count($public_entity_fees) ? 'Yes' : '', //POS-SUB-001
            'public_entity_amount' => $total_public_entity_fees, //POS-SUB-001
            'not_ca_registered' => $checkbox_for_not_registered_server, //POS-SUB-001
            'ca_registered' => $checkbox_for_registered_server, //POS-SUB-001
            'employee_registered_ca_server' => $checkbox_for_employee_registered_ca_server, //POS-SUB-001
            'registered_professional_photocopier' => '', //POS-SUB-001
            'server_info' => $server_info, //POS-SUB-001
            'server_info_name' => $server_info_name, //POS-SUB-001
            'server_info_address_unit' => $server_info_address_unit, //POS-SUB-001
            'server_info_city_state_zip' => $server_info_city_state_zip, //POS-SUB-001
            'server_info_phone' => $server_info_phone, //POS-SUB-001
            'declare_under_penalty_of_perjury' => 'Yes', //POS-SUB-001
            'declare_ca_sheriff' => '', //POS-SUB-001
            'person_who_served' => $server_name,
            'person_who_served_name' => $server_name,
            'person_who_served_name_1' => $server_name,
            'person_who_served_name_2' => $server_name,
            'person_who_mailed_name' => $person_who_mailed_name,
            'mailed_by_person_who_served' => $mailed_by_person_who_served,
            'mailed_by_business' => '',//POS-104 Template Plaintiff’s Claim
            'mailed_by_staff' => $mailed_by_staff,//POS-104 Template Plaintiff’s Claim
            'served_by_personal_service' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? 'Yes' : '', //Summons Personal - Corp Reg Agent Template
            'served_by_personal_service_date' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? $service_date : '', //Summons Personal - Corp Reg Agent Template
            'served_by_personal_service_time' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? $service_time : '', //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service' => $served_by_substituted_service, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_date' => $served_by_substituted_service_date, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_time' => $served_by_substituted_service_time, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_name' => $served_by_substituted_service_name, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_business' => $served_by_substituted_service_business, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_home' => $served_by_substituted_service_home, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_physical_address_unknown' => $served_by_substituted_service_physical_address_unknown, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed' => $served_by_substituted_service_mailed, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_date' => !empty($served_by_substituted_service_mailed_date) ? \Carbon\Carbon::parse($served_by_substituted_service_mailed_date)->format('m-d-Y') : '', //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_city' => $served_by_substituted_service_mailed_city, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_declaration_of_mailing' => $served_by_substituted_service_mailed_declaration_of_mailing, //Summons Personal - Corp Reg Agent Template
            'declaration_of_diligence' => $declaration_of_diligence, //Summons Personal - Corp Reg Agent Template
            'residence_service_address' => $residence_service_address,//POS-104 Template Plaintiff’s Claim
            'business_service_address' => $business_service_address,//POS-104 Template Plaintiff’s Claim
            'agency_name' => $server_agency_name, //Declaration of Non-Service
            'registered_agent_name' => $registered_agent_name,//POS-104 Template Plaintiff’s Claim
            'registered_agent_title' => $registered_agent_title,
            'agency_address' => $agency_address,
            'agency_address_1' => $agency_address,
            'agency_phone_number' => $agency_phone_number, //Declaration of Non-Service
            'agency_phone_number_1' => $server_agency_phone, //Declaration of Non-Service
            'agency_phone_number_2' => $server_agency_phone, //Declaration of Non-Service
            'agency_address_city' => $server_agency_address_city, //POS-104 Template Plaintiff’s Claim
            'agency_address_state' => $server_agency_address_state, //POS-104 Template Plaintiff’s Claim
            'agency_address_zip_code' => $server_agency_address_zip_code, //POS-104 Template Plaintiff’s Claim
            'sc_100_plaintiff_claim_checkbox' => $sc_100_plaintiff_claim_checkbox, //POS-104 Template Plaintiff’s Claim
            "sc_120_defendant's_claim_checkbox" => $sc_120_defendants_claim_checkbox, //POS-104 Template Plaintiff’s Claim
            'order_for_examination_checkbox' => $order_for_examination_checkbox, //POS-104 Template Plaintiff’s Claim
            'sc_134_checkbox' => $sc_134_checkbox, //POS-104 Template Plaintiff’s Claim
            'at_138_or_ej_125_checkbox' => $at_138_or_ej_125_checkbox, //POS-104 Template Plaintiff’s Claim
            'other_served_checkbox' => $other_served_checkbox, //POS-104 Template Plaintiff’s Claim
            'service_fee' => $total_service_fees, //Declaration of Non-Service
            'service_fees' => $total_service_fees, //Declaration of Non-Service
            'service_fees_1' => $total_service_fees, //Declaration of Non-Service
            'service_fees_2' => $total_service_fees, //Declaration of Non-Service
            'services_fee' => '', //FEDERAL AO 88A Subpoena
            'services_fee_total' => '', //FEDERAL AO 88A Subpoena
            'current_date' => Carbon::createFromFormat('Y-m-d', $executed_order->date)->format('m-d-Y'), //FEDERAL AO 88A Subpoena
            'server_title' => $server_name,
            'server_title_1' => $server_name,
            'server_role' => $server_role, //Declaration of Non-Service
            'server_name' => $server_name,
            'subscribed_and_sworn_date' => '', //Generic Affidavit of Service with Notary Seal Section
            'notary_public_signature' => '', //Generic Affidavit of Service with Notary Seal Section
            'notary_permission_expiration_date' => '', //Generic Affidavit of Service with Notary Seal Section
            'company_name_address_city_state_zipcode_phone' => '', //FEDERAL AO 88A Subpoena
            'additional_details' => '', //FEDERAL AO 88A Subpoena
            'penalty_of_perjury_declaration' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_not_registered_server' => $i_am_checkbox_for_not_registered_server,
            'not_registered_california_process_server' => $checkbox_for_not_registered_server,
            'checkbox_for_exempt_from_registration' => $checkbox_for_exempt_from_registration,
            'exempt_from_registration' => $i_am_checkbox_for_exempt_from_registration,
            'checkbox_for_registered_server' => $i_am_checkbox_for_registered_server,
            'check_if_Reg_ca_process_server' => $checkbox_for_registered_server,
            'registered_california_process_server' => $checkbox_for_registered_server,
            'checkbox_for_registered_server_owner' => $i_am_checkbox_for_registered_server_owner,
            'registered_california_process_server_owner' => $checkbox_for_registered_server_owner,
            'checkbox_for_registered_server_employee' => $i_am_checkbox_for_registered_server_employee,
            'registered_california_process_server_employee' => $checkbox_for_registered_server_employee,
            'checkbox_for_california_sheriff_or_marshal' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_california_sheriff_or_marshal_2' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_registered_server_independent_contractor' => $i_am_checkbox_for_registered_server_independent_contractor,
            'registered_california_process_server_independent' => $checkbox_for_registered_server_independent_contractor,
            'check_if_independent_contractor' => $checkbox_for_registered_server_independent_contractor,
            'person_who_served_address' => $server_address_street_1 . ', ' . $server_address_city . ', ' . $server_address_state . ', ' . $server_address_zip_code,
            'person_who_served_phone_number' => $server_phone,
            'check_reg_number' => $server_registration_no ? 'Yes' : '',
            'registered_california_process_server_registration_number' => $registered_california_process_server_registration_number,
            'registration_number' => $server_registration_no,
            'registration_number_1' => $server_registration_no,
            'registration_number_2' => $server_registration_no,
            'check_reg_county' => $server_register_county ? 'Yes' : '',
            'registered_california_process_server_county' => $registered_california_process_server_county,
            'registration_county' => $server_register_county_name,
            'registration_county_1' => $server_register_county_name,
            'registration_county_2' => $server_register_county_name,
            'server_signature' => $server_name,
            'server_signature_name' => $server_name,
            'server_signature_name_1' => $server_name,
            'server_signature_name_2' => $server_name,
            'signature_name' => $server_name,
            'server_signature_date' => date('m-d-Y'),
            'server_signature_date_1' => date('m-d-Y'),
            'server_signature_date_2' => date('m-d-Y'),
            'signature_date' => date('m-d-Y'),
            'server_signature_time' => '', //FL-330 Family Law Personal Service 1011
            'attachment_a_document' => '',//Attachment A for Large Document Sets
            'service_documents' => $mailed_documents,//Declaration of Diligence needs to show when NEW BUTTON is clicked
            'documents' => $mailed_documents,  //POS-SUB-001
            'service_document_name' => $mailed_documents, //Bank Levy Proof
            'date_received' => $jobInfo->created_at->format('m-d-Y'), //FEDERAL AO 88A Subpoena
            'invoice_number' => $jobInfo->order_number,
            'invoice_number_1' => $jobInfo->order_number,
            'invoice_number_2' => $jobInfo->order_number,
            'small_claims_court_county' => $small_claims_court_county,
            'small_claims_court_branch' => $small_claims_court_branch,
            'small_claims_court_street_address' => $small_claims_court_street_address,
            'small_claims_court_city_state_zipcode' => $small_claims_court_city_state_zipcode,
            'person_left_with' => $person_left_with,
            'served_agent_tenant_details' => $served_agent_tenant_details,
            'photo_attachment_firm_name' => env('PHOTO_ATTACHMENT_FIRM_NAME')
        ];

        $attempt_count = $pendingAttempt + 1;
        $pending_orders_count = count($pending_orders);

        for ($i = 1; $i <= $attempt_count; $i++) {
            $pending_order_exists = $pending_orders_count >= $i;
            $is_executed_order = isset($executed_order) && ($pending_orders_count == $i - 1);
        
            $data["attempt_date_{$i}"] = $pending_order_exists
                ? (!empty($pending_orders[$i - 1]->date) ? Carbon::parse($pending_orders[$i - 1]->date)->format('m-d-Y') : '')
                : ($is_executed_order && !empty($executed_order->date) ? Carbon::parse($executed_order->date)->format('m-d-Y') : '');
        
            $data["attempt_time_{$i}"] = $pending_order_exists
                ? (!empty($pending_orders[$i - 1]->time) ? str_replace(['am', 'pm'], ['a.m.', 'p.m.'], Carbon::createFromFormat('H:i:s', $pending_orders[$i - 1]->time)->format('h:i a')) : '')
                : ($is_executed_order && !empty($executed_order->time) ? str_replace(['am', 'pm'], ['a.m.', 'p.m.'], Carbon::createFromFormat('H:i:s', $executed_order->time)->format('h:i a')) : '');
        
            $data["attempt_address_{$i}"] = $pending_order_exists
                ? $pending_orders[$i - 1]->address
                : ($is_executed_order ? $executed_order->address : '');
        
            $data["attempt_{$i}"] = $pending_order_exists
                ? $pending_orders[$i - 1]->status_name
                : ($is_executed_order ? $executed_order->status_name : '');
        }
        
        $photo_attachment_pos = [];
       
        foreach ($processServingForms as $servingForm) {
            DB::transaction(function () use ($servingForm, $jobInfo, $data, $request, $order, $executedStatuses, &$photo_attachment_pos, $capacity, $servee_type, $server_name,
                $server_agency_phone, $checkbox_for_not_registered_server, $checkbox_for_exempt_from_registration, $checkbox_for_registered_server, $checkbox_for_registered_server_owner,
                $checkbox_for_registered_server_employee, $checkbox_for_registered_server_independent_contractor, $server_registration_no, $server_register_county_name) {
                // Create and save the POS information first to get its ID
                $posInformation = new PosInformation();
                $posInformation->order_job_status_id = $jobInfo->id;
                $posInformation->order_id = $jobInfo->order->id;
                $posInformation->servee_name = $request->servee_name;
                $posInformation->servee_type = $servee_type;
                $posInformation->address = $request->address;
                $posInformation->user_id = $request->user_id;
                $posInformation->user_role = $request->user_role;
                $posInformation->proof_type_id = $request->proof_type_id;
                $posInformation->pos_name =  $servingForm->form_name . (!empty($capacity) ? ' - ' . $capacity->name : '');
                $posInformation->capacity_id = $request->capacity_id;
                $posInformation->manner_of_service_id = $request->manner_of_service_id;
                $posInformation->jurisdiction = $request->jurisdiction;
                $posInformation->address_type = $request->address_type;
                $posInformation->pos_form_id = $servingForm->id;
                $posInformation->save();
            
                // Now generate the filename using the ID of the saved POS information
                $s3FileName = $jobInfo->order_number . '_' . $posInformation->id . '_pos.pdf';
            
                // Process the PDF
                if ($servingForm->mailing != '1' && $servingForm->certified_mailing != '1') {
                    $data['person_who_mailed_name'] = $server_name;
                    $data['agency_phone_number'] = $server_agency_phone;
                    $data['checkbox_for_not_registered_server'] = $checkbox_for_not_registered_server;
                    $data['checkbox_for_exempt_from_registration'] = $checkbox_for_exempt_from_registration;
                    $data['checkbox_for_registered_server'] = $checkbox_for_registered_server;
                    $data['checkbox_for_registered_server_owner'] = $checkbox_for_registered_server_owner;
                    $data['checkbox_for_registered_server_employee'] = $checkbox_for_registered_server_employee;
                    $data['checkbox_for_registered_server_independent_contractor'] = $checkbox_for_registered_server_independent_contractor;
                    $data['registered_california_process_server_registration_number'] = $server_registration_no;
                    $data['registered_california_process_server_county'] = $server_register_county_name;
                }

                $this->fillProcessServingPdf($servingForm, $data, $s3FileName);
            
                // Save the document with the generated filename
                $document = new Document();
                $document->order_id = $order->id;
                $document->case_no = $jobInfo->order->case->case_no;
                $document->type = ProcessServerStatus::PERSONALLY_SERVED;
                $document->pos = true;
                $document->s_no = $jobInfo->servee->id;
                $document->d_title = $executedStatuses->first()->status->name;
                $document->document = $s3FileName; // Use the generated filename
                $document->save();
            
                // Update the POS information with the document ID
                $posInformation->document_id = $document->id;
                $posInformation->save();


                if($servingForm->photo_attachment == 1 && $servingForm->status == 1){
                    $photo_attachment_pos[] = $posInformation->id;
                }
            });
        }

        return response()->json([
            'message' => 'Matching forms retrieved successfully',
            'processServingForms' => $processServingForms,
            'order' => $jobInfo,
            'photo_attachment_pos' => $photo_attachment_pos
        ]);
    }

    public function new_generate_pos_information(Request $request){
        $jobInfo = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'case.attorney_info',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'servees.documents',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'subpoena_court',
                    'non_ca_courts',
                    'leadParty',
                ]);
            },
            'settings',
            'staff',
            'server',
            'server.company',
            'server.company.state_details',
            'servee',
            'servee.documents',
            'all_status',
            'all_status.status'
        ])->where('id', $request->order_job_status_id)->first();

        $servee_type = $request->servee_type;

        $order_statuses = $jobInfo->all_status;

        // Count where status type is 'pending'
        $pendingCount = collect($order_statuses)->filter(function ($status) {
            return $status['status']['type'] == ProcessServerStatus::STATUS_PENDING && $status['field_attempt'] == 1;
        })->count();

        if ($pendingCount < 5) {
            $pendingAttempt = 4;
        }
        else {
            $pendingAttempt = 9;
        }

        $status_id_array = $order_statuses->sortBy([['date', 'desc'], ['time', 'desc']])->pluck('id');

        $pending_orders = [];
        $executed_order = null;

        foreach ($status_id_array as $status_id) {
            $order_status = $order_statuses->find($status_id);
            $process_servers_status = $order_status->status;

            if($process_servers_status->type == ProcessServerStatus::STATUS_PENDING && $order_status->field_attempt && count($pending_orders) < $pendingAttempt) {
                array_push($pending_orders, $order_status);
            } elseif ($process_servers_status->type == ProcessServerStatus::STATUS_EXECUTED && empty($executed_order)) {
                $executed_order = $order_status;
            }

            if (count($pending_orders) == $pendingAttempt && !empty($executed_order)) {
                break;
            }
        }

        if($jobInfo->proof_type_id == null){
            return response()->json([
                'status' => false,
                'message' => 'Proof Type not found, please selecte proof type'
            ], 404);
        }

        $executedStatus = OrderStatus::with('status')->whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
        })->where('job_number', $jobInfo->job_id)->first();
        
        if ($jobInfo->server_role == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $server_details = $jobInfo->server;
            $server_name = $server_details->name;
            $server_role = $server_details->role;
            $server_phone = $server_details->phone;
            $server_registration_no = $server_details->registration_no;
            $server_address_street_1 = $server_details->street_address_1;
            $server_address_city = $server_details->city;
            $server_address_state = $server_details->state;
            $server_address_zip_code = $server_details->zip_code;
            $server_service_type = $server_details->service_type;
            $server_registered_as = $server_details->registered_as;
            $server_agency_name = $server_details->company?->name;
            $server_agency_phone = $server_details->company?->phone;
            $server_agency_address_city = $server_details->company?->city;
            $server_agency_address_state = $server_details->company?->state_details->name;
            $server_agency_address_zip_code = $server_details->company?->zip_code;
            $server_register_county = $server_details->register_county;
            $server_register_county_name = $server_details->register_county?->name;
        } elseif ($jobInfo->server_role == OrderStatus::STATUS_BY_TYPE_STAFF) {
            $server_details = $jobInfo->staff;
            $server_name = $server_details->name;
            $server_role = $server_details->role;
            $server_phone = $server_details->phone;
            $server_registration_no = $server_details->adminInfo?->process_reg;
            $server_address_street_1 = $server_details->adminInfo?->address;
            $server_address_city = $server_details->adminInfo?->city;
            $server_address_state = $server_details->adminInfo?->state;
            $server_address_zip_code = $server_details->adminInfo?->zip;
            $server_service_type = $server_details->adminInfo?->service_type;
            $server_registered_as = $server_details->adminInfo?->registered_as;
            $server_agency_name = $server_details->name;
            $server_agency_phone = $server_details->phone;
            $server_agency_address_city = $server_details->adminInfo?->city;
            $server_agency_address_state = $server_details->adminInfo?->state;
            $server_agency_address_zip_code = $server_details->adminInfo?->zip;
            $server_register_county = isset($server_details->adminInfo) && $server_details->adminInfo->reg_county_id ? County::find($server_details->adminInfo->reg_county_id) : null;
            $server_register_county_name = $server_details->adminInfo?->reg_state;
        } else {
            $server_details = '';
            $server_name = '';
            $server_role = '';
            $server_phone = '';
            $server_registration_no = '';
            $server_address_street_1 = '';
            $server_address_city = '';
            $server_address_state = '';
            $server_address_zip_code = '';
            $server_service_type = '';
            $server_registered_as = '';
            $server_agency_name = '';
            $server_agency_phone = '';
            $server_agency_address_city = '';
            $server_agency_address_state = '';
            $server_agency_address_zip_code = '';
            $server_register_county = '';
            $server_register_county_name = '';
        }
        $proofTypes = $jobInfo->proof_type_id;
        $executionTypes = $executedStatus->status->execution_type;
        $manner_of_service_id = $jobInfo->serve_id;
        $proof_type_details = ProofType::find($jobInfo->proof_type_id);
        $mailReceipt = $jobInfo->servee->mail_receipt ? $jobInfo->servee->mail_receipt : '';
        $servee_role = $jobInfo->servee->role;
        $capacity = Capacity::where('name',$servee_role)->first();
        $capacity_slug = $capacity->slug ?? '';
        $query = ProcessServingForm::where('proof_type_id', $proofTypes)
        ->where('status', '1');
        
        if (!empty($manner_of_service_id)) {
            $manner_of_service = MannerOfService::find($manner_of_service_id);
            if ($manner_of_service->slug == MannerOfService::MAILING) {
                if ($proof_type_details->slug == ProofType::SMALL_CLAIMS) {
                    if ($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                        $query->where('mailing', '1');
                    }
                    else {
                        $query->whereNotIn('mailing', ['0', '1']);
                    }
                }
                else {
                    $query->where('mailing', '1');
                }
            } elseif ($manner_of_service->slug == MannerOfService::CERTRIFIED_MAILING) {
                if (in_array($proof_type_details->slug, [ProofType::NOTICE_3_30_DAY, ProofType::CA_SUMMONS_POS_010])) {
                    if ($mailReceipt == 'No') {
                        $query->where('certified_mailing', '1')->where(function ($q) {
                            $q->where('mail_receipt', '=', '1')
                            ->orWhere('mail_receipt', '');
                        });
                    } elseif ($mailReceipt == 'Yes') {
                        $query->where('certified_mailing', '1')->where(function ($q) {
                            $q->where('mail_receipt', '=', '2')
                            ->orWhere('mail_receipt', '');
                        });
                    } else {
                        $query->where('certified_mailing', '1')->where(function ($q) {
                            $q->where('mail_receipt', '=', '0')
                            ->orWhere('mail_receipt', '');
                        });
                    }
                } else {
                    $query->where('certified_mailing', '1');
                }
            } elseif ($manner_of_service->slug == MannerOfService::DILIGENCE) {
                $query->where('diligence', '>', 0);
            }
            else {
                $query = $query->where('execution_type', $manner_of_service->slug);
                if ($manner_of_service->slug == MannerOfService::POSTED) {
                    
                    if ($mailReceipt == 'No') {
                        $query->where(function ($q) {
                            $q->where('mail_receipt', '=', '1')
                            ->orWhere('mail_receipt', '');
                        });
                    } elseif ($mailReceipt == 'Yes') {
                        $query->where(function ($q) {
                            $q->where('mail_receipt', '=', '2')
                            ->orWhere('mail_receipt', '');
                        });
                    } else {
                        $query->where(function ($q) {
                            $q->where('mail_receipt', '=', '0')
                            ->orWhere('mail_receipt', '');
                        });
                    }
                }
                elseif ($manner_of_service->slug == MannerOfService::SUB_SERVED && $proof_type_details->slug == ProofType::SMALL_CLAIMS) {
                    if ($servee_type == 'server') {
                        $query->where('mailing', '!=', '1');
                    }
                }
            }
        }
        if($proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 ){
            if(!empty($capacity_slug) && $capacity_slug == Capacity::INDIVIDUAL){
                $query->where('capacity', 'LIKE', "%$capacity_slug%");
            }
        } elseif ($proof_type_details->slug == ProofType::SMALL_CLAIMS && 
            (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED && 
            (isset($servee_type) && $servee_type == OrderStatus::STATUS_BY_TYPE_STAFF))) {
            $query->orWhere(function ($sub_query) use ($proof_type_details, $manner_of_service) {
                $sub_query->where('proof_type_id', $proof_type_details->id)
                    ->where('execution_type', $manner_of_service->slug)
                    ->where('mailing', 1);
            });
        }
        
        $processServingForms = $query->get();

        $orderjobStatusId = $request->order_job_status_id;
        $order_job_status = OrderJobsStatus::with('all_status.status')->find($orderjobStatusId);

        $process_servers_statuses_count = $order_job_status->all_status->filter(function ($status) {
            return ($status->field_attempt == 1 && $status->status->type == ProcessServerStatus::STATUS_PENDING) 
                || ($status->status->type == ProcessServerStatus::STATUS_EXECUTED);
        })->count();
        $processServingForms = $processServingForms->filter(function ($form) use ($process_servers_statuses_count) {
            if ($form->diligence > 0) {
                if ($process_servers_statuses_count <= 5) {
                    return $form->diligence == 1;
                } else {
                    return $form->diligence == 2;
                }
            }
            return true; // Keep forms that don't have diligence filtering
        })->values(); // Reset array keys
                
        $attorney_for = !empty($jobInfo->order->leadParty) ? $jobInfo->order->leadParty->role : '';
        if(empty($server_details)){
            return response()->json([
                'status' => false,
                'message' => "You haven't dispatched the order yet. Please dispatch first"
            ], 404);
        }
        $checkbox_for_not_registered_server = (!in_array($server_service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
        $checkbox_for_exempt_from_registration = ($server_service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
        $checkbox_for_registered_server = ($server_service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
        $checkbox_for_registered_server_owner = ($server_registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
        $checkbox_for_registered_server_employee = ($server_registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
        $checkbox_for_registered_server_independent_contractor = ($server_registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
        $checkbox_for_employee_registered_ca_server = in_array($server_registered_as, [ProcessServer::REGISTERED_AS_EMPLOYEE, ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR]) ? "Yes" : '';

        $check_individual = ($capacity_slug == Capacity::INDIVIDUAL) ? "Yes" : '';

        $check_sole_proprietorship = ($capacity_slug == Capacity::SOLE_PROPRIETORSHIP) ? "Yes" : ''; 
        $check_corporation = ($capacity_slug == Capacity::CORPORATION) ? "Yes" : ''; 
        $check_business_organization_form_unknown = ($capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) ? "Yes" : '';
        $check_defunct_corporation = ($capacity_slug == Capacity::DEFUNCT_CORPORATION) ? "Yes" : ''; 
        $check_minor = ($capacity_slug == Capacity::MINOR) ? "Yes" : '';
        $check_joint_stock_company_association = ($capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) ? "Yes" : ''; 
        $check_llc_association_or_partnership = ($capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) ? "Yes" : '';
        $check_authorized_person = ($capacity_slug == Capacity::AUTHORIZED_PERSON) ? "Yes" : ''; 
        $check_public_entity = ($capacity_slug == Capacity::PUBLIC_ENTITY) ? "Yes" : ''; 
        $check_occupant = ($capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) ? "Yes" : ''; 

        $executedStatuses = $jobInfo->order->all_status->filter(function ($status) {
            // Convert to JSON for response if needed            
            return $status->status->type == 'executed';
        });

        $dateTimeString =  $executedStatuses->first()->created_at ?? null;

        // Using explode to separate date and time
        list($service_date, $service_time) = explode(' ', $dateTimeString);

        // Separate hours, minutes, and seconds
        list($hour, $minute, $second) = explode(':', $service_time);

        // Initialize AM and PM variables
        $service_time_am = '';
        $service_time_pm = '';

        // Check if the time is AM or PM and assign accordingly
        if ((int)$hour < 12) {
            // AM case
            $service_time_am = $service_time;  // Store the time in AM
        } else {
            // PM case
            $service_time_pm = $service_time;  // Store the time in PM
        }
        
        $carbon_service_time = Carbon::createFromFormat('H:i:s', $service_time);
        $serviceformattedTime = $carbon_service_time->format('h:i a');


        $order = Order::where('id', $jobInfo->order_id)->first();
        

        $jurisdiction = $jobInfo->order->case->jurisdiction_info;

        $attorney_info = $jobInfo->order->case->attorney_info;

        $serveeInfo = json_decode($jobInfo->servee_info); // Decode as an object

        $serveeData = [
            property_exists($serveeInfo, 'servee_person_served') ? 'Name: ' . $serveeInfo->servee_person_served : '',
            property_exists($serveeInfo, 'servee_title') ? 'Title or Relationship: ' . $serveeInfo->servee_title : '',
            property_exists($serveeInfo, 'servee_age') ? 'Age: ' . $serveeInfo->servee_age : '',
            property_exists($serveeInfo, 'servee_height') ? 'Height: ' . $serveeInfo->servee_height : '',
            property_exists($serveeInfo, 'servee_weight') ? 'Weight: ' . $serveeInfo->servee_weight : '',
            property_exists($serveeInfo, 'servee_gender') ? 'Gender: ' . ucfirst($serveeInfo->servee_gender) : '',
            property_exists($serveeInfo, 'servee_hair') ? 'Color: ' . ucfirst($serveeInfo->servee_hair) : '',
        ];
        
        // Remove empty values and join with commas
        $person_served_name_and_description = implode(', ', array_filter($serveeData));

        $mailed_documents = $jobInfo->servee->documents
                            ->filter(fn($doc) => $doc->pos == 0)
                            ->pluck('d_title')
                            ->implode(', ');

        $l_client = null;
        if ($jobInfo && $jobInfo->order && $jobInfo->order->parties) {
            $l_client = $jobInfo->order->parties->where('l_client', 'yes')->first();
        }

        $agency_address =  env('ADMIN_POS_COMPANY_ADDRESS');

        $onBehalfCondition = (!in_array($capacity_slug, [Capacity::INDIVIDUAL, Capacity::SOLE_PROPRIETORSHIP]));

        $invalidCapacitiesPersonOtherThanTheParty = [
            Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN,
            Capacity::ESTATE,
            Capacity::FICTITIOUS,
            Capacity::SOLE_PROPRIETORSHIP,
            Capacity::PUBLIC_ENTITY,
            Capacity::JOINT_STOCK_COMPANY_ASSOCIATION,
            Capacity::DEFUNCT_CORPORATION,
            Capacity::MINOR,
            Capacity::CORPORATION,
            Capacity::ASSOCIATION_OR_PARTNERSHIP,
            Capacity::INDIVIDUAL
        ];

        $personOtherThenTheParty = $manner_of_service->slug == MannerOfService::SUB_SERVED 
            || ($manner_of_service->slug == MannerOfService::PERSONALLY_SERVED 
                && in_array($capacity_slug, $invalidCapacitiesPersonOtherThanTheParty));

        $servee_title = property_exists($serveeInfo, 'servee_title') ? $serveeInfo->servee_title : '';
        $servee_agent = property_exists($serveeInfo, 'servee_agent') ? $serveeInfo->servee_agent : '';
        $servee_race = property_exists($serveeInfo, 'servee_race') ? $serveeInfo->servee_race : '';
        $servee_age = property_exists($serveeInfo, 'servee_age') ? $serveeInfo->servee_age : '';
        $servee_gender = property_exists($serveeInfo, 'servee_gender') ? $serveeInfo->servee_gender : '';
        $servee_height = property_exists($serveeInfo, 'servee_height') ? $serveeInfo->servee_height : '';
        $servee_weight = property_exists($serveeInfo, 'servee_weight') ? $serveeInfo->servee_weight : '';
        $servee_hair = property_exists($serveeInfo, 'servee_hair') ? $serveeInfo->servee_hair : '';
        $servee_mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
        $servee_mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
        $servee_other = property_exists($serveeInfo, 'servee_other') ? $serveeInfo->servee_other : '';
        $servee_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '';
        $servee_person_served = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '';
        
        $servee_info_text = trim($servee_person_served);
        $servee_info_text_array = [];
        !empty($servee_age) ? array_push($servee_info_text_array, 'Age: ' . trim($servee_age)) : null;
        !empty($servee_race) ? array_push($servee_info_text_array, 'Race: ' . trim($servee_race)) : null;
        !empty($servee_gender) ? array_push($servee_info_text_array, 'Gender: ' . trim($servee_gender)) : null;
        !empty($servee_height) ? array_push($servee_info_text_array, 'Height: ' . trim($servee_height)) : null;
        !empty($servee_weight) ? array_push($servee_info_text_array, 'Weight: ' . trim($servee_weight)) : null;
        !empty($servee_hair) ? array_push($servee_info_text_array, 'Hair: ' . trim($servee_hair)) : null;
        !empty($servee_other) ? array_push($servee_info_text_array, trim($servee_other)) : null;
        if(count($servee_info_text_array)) {

            $servee_info_text .= ' - ' . implode('; ', $servee_info_text_array);
        }

        $as_the_person_sued_under_the_fictitious_name = '';
        $as_the_person_sued_under_the_fictitious_name_specify = '';
        $served_by_substituted_service_business = $jobInfo->address_type == 'Business' ? 'Yes' : '';
        $served_by_substituted_service_home = $jobInfo->address_type == 'Residence' ? 'Yes' : '';
        $served_by_substituted_service_physical_address_unknown = $jobInfo->address_type == 'Unknown' ? 'Yes' : '';
        $served_by_substituted_service_mailed = 'Yes';
        $served_by_substituted_service_mailed_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
        $served_by_substituted_service_mailed_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
        $served_by_substituted_service_mailed_declaration_of_mailing = 'Yes';
        $declaration_of_diligence = 'Yes';
        $person_served_name_and_relationship = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '') : '';
        $served_by_substituted_service_name = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $servee_info_text : '';
        $person_served = $personOtherThenTheParty ? 'Yes' : '';
        $on_behalf_specify = '';
        $on_behalf = '';
        $check_other_code_of_civil_procedure = '';
        $specify_other_code_of_civil_procedure_other = '';
        $by_other_means = ($manner_of_service->slug == MannerOfService::POSTED) ? 'Yes' : ''; //Summons Personal - Corp Reg Agent Template //Not necessary right now
        $specify_means_of_service_and_authorizing_code_section = ($manner_of_service->slug == MannerOfService::POSTED) ? 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time : ''; //Summons Personal - Corp Reg Agent Template
        $served_by_substituted_service = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? 'Yes' : '';
        $served_by_substituted_service_date = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $service_date : '';
        $served_by_substituted_service_time = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $service_time : '';

        if (property_exists($serveeInfo, 'servee_status_by') && property_exists($serveeInfo, 'servee_status_by_type')) {
            if($serveeInfo->servee_status_by_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
                $person_details = ProcessServer::with('company')->find($serveeInfo->servee_status_by);
                $person_who_mailed_name = $person_details->name;
                $agency_phone_number = $person_details->company?->phone;
                $i_am_checkbox_for_not_registered_server = (!in_array($person_details->service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
                $i_am_checkbox_for_exempt_from_registration = ($person_details->service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
                $i_am_checkbox_for_registered_server = ($person_details->service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_owner = ($person_details->registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_employee = ($person_details->registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_independent_contractor = ($person_details->registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
                $registered_california_process_server_registration_number = $person_details->registration_no;
                $registered_california_process_server_county = $person_details->register_county?->name;
            } elseif ($serveeInfo->servee_status_by_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                $person_details = admin::with('adminInfo')->find($serveeInfo->servee_status_by);
                $person_who_mailed_name = $person_details->name;
                $agency_phone_number = $person_details->phone;
                $i_am_checkbox_for_not_registered_server = (!in_array($person_details->adminInfo?->service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
                $i_am_checkbox_for_exempt_from_registration = ($person_details->adminInfo?->service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
                $i_am_checkbox_for_registered_server = ($person_details->adminInfo?->service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_owner = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_employee = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_independent_contractor = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
                $registered_california_process_server_registration_number = $person_details->adminInfo?->process_reg;
                $registered_california_process_server_county = $person_details->adminInfo?->reg_state;
            } else {
                $person_details = $server_details;
                $person_who_mailed_name = $server_name;
                $agency_phone_number = $server_agency_phone;
                $i_am_checkbox_for_not_registered_server = $checkbox_for_not_registered_server;
                $i_am_checkbox_for_exempt_from_registration = $checkbox_for_exempt_from_registration;
                $i_am_checkbox_for_registered_server = $checkbox_for_registered_server;
                $i_am_checkbox_for_registered_server_owner = $checkbox_for_registered_server_owner;
                $i_am_checkbox_for_registered_server_employee = $checkbox_for_registered_server_employee;
                $i_am_checkbox_for_registered_server_independent_contractor = $checkbox_for_registered_server_independent_contractor;
                $registered_california_process_server_registration_number = $server_registration_no;
                $registered_california_process_server_county = $server_register_county_name;
            }
        } else {
            $person_details = $server_details;
            $person_who_mailed_name = $server_name;
            $i_am_checkbox_for_not_registered_server = $checkbox_for_not_registered_server;
            $i_am_checkbox_for_exempt_from_registration = $checkbox_for_exempt_from_registration;
            $i_am_checkbox_for_registered_server = $checkbox_for_registered_server;
            $i_am_checkbox_for_registered_server_owner = $checkbox_for_registered_server_owner;
            $i_am_checkbox_for_registered_server_employee = $checkbox_for_registered_server_employee;
            $i_am_checkbox_for_registered_server_independent_contractor = $checkbox_for_registered_server_independent_contractor;
            $registered_california_process_server_registration_number = $server_registration_no;
            $registered_california_process_server_county = $server_register_county_name;
        }
        
        if ($proof_type_details->slug == ProofType::SMALL_CLAIMS) {
            $address_city_state = '';

            if (!empty($jurisdiction->city_name)) {
                $address_city_state .= $jurisdiction->city_name . ', ';
            }

            if (!empty($jurisdiction->state)) {
                $state = State::where('code', $jurisdiction->state)->first();
                $address_city_state .= (!empty($state) ? $state->name : $jurisdiction->state) . ', ';
            }

            if (!empty($jurisdiction->zip_code)) {
                $address_city_state .= $jurisdiction->zip_code;
            }

            $address_city_state = rtrim($address_city_state, ', ');

            $small_claims_court_county = $jurisdiction->county_name;
            $small_claims_court_street_address = $jurisdiction->address;
            $small_claims_court_city_state_zipcode = $address_city_state;
            $small_claims_court_branch = $jurisdiction->court_name;
            $person_served_name = '';
            $party_served_name = '';
            $registered_agent_name = '';
            $registered_agent_title = '';
            $order_document = $jobInfo->order->documents->where('s_no', $jobInfo->servee_id)->first();
            $sc_100_plaintiff_claim_checkbox = '';
            $sc_120_defendants_claim_checkbox = '';
            $order_for_examination_checkbox = '';
            $sc_134_checkbox = '';
            $at_138_or_ej_125_checkbox = '';
            $other_served_checkbox = '';
            $serve_the_subject_with = '';
            $person_served_name_and_description = $servee_info_text;
            $mailed_by_person_who_served = '';
            $mailed_by_staff = '';

            if (in_array($capacity_slug, [Capacity::INDIVIDUAL, Capacity::SOLE_PROPRIETORSHIP, Capacity::FICTITIOUS])) {
                $person_served_name = $jobInfo->servee->p_t_serve;
            } else {
                $party_served_name = $jobInfo->servee->p_t_serve;
                $registered_agent_name = $servee_agent;
                if (in_array($capacity_slug, [Capacity::ASSOCIATION_OR_PARTNERSHIP, Capacity::CORPORATION, Capacity::JOINT_STOCK_COMPANY_ASSOCIATION])) {
                    $registered_agent_title = 'Registered Agent';
                }
                else {
                    $registered_agent_title = $servee_title;
                }
            }

            if($order_document->d_title == "Plaintiff's Claim and ORDER to Go to Small Claims Court") {
                $sc_100_plaintiff_claim_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Defendant's Claim and ORDER to Go to Small Claims Court (Small Claims)") {
                $sc_120_defendants_claim_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Application and Order to Produce Statement of Assets and to Appear for Examination") {
                $order_for_examination_checkbox = 'Yes';
                $sc_134_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Application and Order for Appearance and Examination") {
                $order_for_examination_checkbox = 'Yes';
                $at_138_or_ej_125_checkbox = 'Yes';
            } else {
                $other_served_checkbox = 'Yes';
                $serve_the_subject_with = $order_document->d_title;
            }

            if (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::PERSONALLY_SERVED) {
                $service_date_1 = $service_date;
                $service_time_1 = $carbon_service_time->format('h:i');
                $service_time_am_1 = $carbon_service_time->format('H') < 12 ? 'Yes' : '';
                $service_time_pm_1 = $carbon_service_time->format('H') >= 12 ? 'Yes' : '';
                $service_address_1 = $jobInfo->address;
                $service_address_city_1 = $jobInfo->city;
                $service_address_state_1 = $jobInfo->state;
                $service_address_zip_code_1 = $jobInfo->zip_code;
                $person_served_name_and_description = '';
                $mailing_date = $mailing_city = '';
                $service_date_2 = $service_time_2 = $service_time_am_2 = $service_time_pm_2 = '';
                $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
                $residence_service_address = $business_service_address = $mailing_address_service_address = ''; 
            } elseif (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED) {
                $service_date_2 = $service_date;
                $service_time_2 = $carbon_service_time->format('h:i');
                $service_time_am_2 = $carbon_service_time->format('H') < 12 ? 'Yes' : '';
                $service_time_pm_2 = $carbon_service_time->format('H') >= 12 ? 'Yes' : '';
                $service_address_2 = $jobInfo->address;
                $service_address_city_2 = $jobInfo->city;
                $service_address_state_2 = $jobInfo->state;
                $service_address_zip_code_2 = $jobInfo->zip_code;
                $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
                $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
                $service_date_1 = $service_time_1 = $service_time_am_1 = $service_time_pm_1 = '';
                $service_address_1 = $service_address_city_1 = $service_address_state_1 = $service_address_zip_code_1 = '';
                $residence_service_address = ($jobInfo->address_type == 'Residence') ? 'Yes' : '';//POS-104 Template Plaintiff’s Claim
                $business_service_address = ($jobInfo->address_type == 'Business') ? 'Yes' : '';//POS-104 Template Plaintiff’s Claim
                $mailing_address_service_address = ($jobInfo->address_type == 'Unknown') ? 'Yes' : ''; //POS-104 Template Plaintiff’s Claim
            } else {
                $service_date_1 = $service_time_1 = $service_time_am_1 = $service_time_pm_1 = '';
                $service_address_1 = $service_address_city_1 = $service_address_state_1 = $service_address_zip_code_1 = '';
                $service_date_2 = $service_time_2 = $service_time_am_2 = $service_time_pm_2 = '';
                $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
                $mailing_date = $mailing_city = '';
                $residence_service_address = $business_service_address = $mailing_address_service_address = ''; 
            }

            if (isset($servee_type) && isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED) {
                if($servee_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
                    $mailed_by_person_who_served = 'Yes';
                } elseif($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                    $mailed_by_staff = 'Yes';
                }
            }
        } else {
            $person_served_name = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : ''; //Generic Affidavit of Service with Notary Seal Section
            $party_served_name = $jobInfo->servee->p_t_serve; //Summons Personal - Corp Reg Agent Template
            $registered_agent_name = $server_name; //POS-104 Template Plaintiff’s Claim
            $registered_agent_title = '';
            $sc_100_plaintiff_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_120_defendants_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $order_for_examination_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_134_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $at_138_or_ej_125_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $other_served_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $serve_the_subject_with = $mailed_documents; //Summons OTP Posting
            $mailed_by_person_who_served = $server_name;
            $mailed_by_staff = ''; //POS-104 Template Plaintiff’s Claim
            $service_address_1 = $jobInfo->address;
            $service_address_city_1 = $jobInfo->city;
            $service_address_state_1 = $jobInfo->state;
            $service_address_zip_code_1 = $jobInfo->zip_code;
            $service_date_1 = $service_date_2 = $service_date;
            $service_time_1 = $service_time_2 = $serviceformattedTime;
            $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
            $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
            $service_time_am_1 = $service_time_pm_1 = '';
            $service_time_am_2 = $service_time_pm_2 = '';
            $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
            $residence_service_address = ($jobInfo->address_type == 'Residence') ? $jobInfo->address : '';//POS-104 Template Plaintiff’s Claim
            $business_service_address = ($jobInfo->address_type == 'Business') ? $jobInfo->address : '';//POS-104 Template Plaintiff’s Claim
            $mailing_address_service_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : ''; //POS-104 Template Plaintiff’s Claim
            $small_claims_court_county = '';
            $small_claims_court_street_address = '';
            $small_claims_court_city_state_zipcode = '';
            $small_claims_court_branch = '';
        }

        if (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $person_served_name_and_relationship = ''; 
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        }elseif (MannerOfService::PERSONALLY_SERVED_AGENT == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ', ' . $serveeInfo->servee_title : '') . (property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? ', ' . $serveeInfo->servee_agent : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = ''; 
            $person_served = 'Yes';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served_name_and_relationship = property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? 'By Serving ' . $serveeInfo->servee_agent . ', Registered Agent' : '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED_AGENT == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ', ' . $serveeInfo->servee_title : '') . (property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? ', ' . $serveeInfo->servee_agent : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = ''; 
            $person_served = 'Yes';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served_name_and_relationship = property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? 'By Serving ' . $serveeInfo->servee_agent . ', Registered Agent' : '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::TRUST) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 416.70';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” Public Entity c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::TRUST) {

            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 416.70';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::AUTHORIZED_PERSON) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::AUTHORIZED_PERSON) {
            
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        }elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) {

            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ESTATE) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = ''; 
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.10';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ESTATE) {

            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_ORGANIZATION && $jobInfo->address_type == 'Business') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            elseif ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && ($jobInfo->address_type == 'Business' || $jobInfo->address_type == 'Residence')) {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::FICTITIOUS) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $servee_person_served . '”';
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.10';
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::FICTITIOUS) {

            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $servee_person_served . '”';
            $specify_other_code_of_civil_procedure_other = '';
            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_ORGANIZATION && $jobInfo->address_type == 'Business') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            elseif ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && ($jobInfo->address_type == 'Business' || $jobInfo->address_type == 'Residence')) {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::SOLE_PROPRIETORSHIP) {

            $check_individual = 'Yes';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'CCP § 415.10'; 
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::SOLE_PROPRIETORSHIP) {

            $check_individual = 'Yes';
            $on_behalf_specify = '';
            $on_behalf = '';

            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && ($jobInfo->address_type == 'Business' || $jobInfo->address_type == 'Residence')) {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            }

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::PUBLIC_ENTITY) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::PUBLIC_ENTITY) {

            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            $on_behalf_specify = 'By serving [' . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '') . '] at the Office of ' . $jobInfo->servee->p_t_serve;
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) {

            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_ORGANIZATION && $jobInfo->address_type == 'Business') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
            }
            elseif ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && $jobInfo->address_type == 'Residence') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::DEFUNCT_CORPORATION) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::DEFUNCT_CORPORATION) {

            if ($jobInfo->order->leadParty->type == ModelsParty::TYPE_ORGANIZATION && $jobInfo->address_type == 'Business') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
            }
            elseif ($jobInfo->order->leadParty->type == ModelsParty::TYPE_PERSON && $jobInfo->address_type == 'Residence') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::MINOR) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $jobInfo->servee->p_t_serve . '”';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';
            $on_behalf = '';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::MINOR) {

            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify =  '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        }elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $person_served = '';
            $person_served_name_and_relationship = '';
            $declaration_of_diligence = '';
            $on_behalf_specify =  '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;
        }

        $servee = $jobInfo->servee;
        $defendant_or_respondent = $plaintiff_or_petitioner = '';

        if ($servee->role_type == 'plaintiff') {
            $plaintiff_or_petitioner = $servee->p_t_serve;
            $defendant_or_respondent = $jobInfo->order->defendantParty->name;
        } elseif ($servee->role_type == 'defendant') {
            $plaintiff_or_petitioner = $jobInfo->order->plaintiffParty->name;
            $defendant_or_respondent = $servee->p_t_serve;            
        } else {
            $plaintiff_or_petitioner = $jobInfo->order->plaintiffParty->name;
            $defendant_or_respondent = $jobInfo->order->defendantParty->name;
        }

        $witness_fees = CustomHelpers::filterOrderFees($jobInfo->job_id, OrderFee::FOR_WITNESS_FEE);
        $public_entity_fees = CustomHelpers::filterOrderFees($jobInfo->job_id, OrderFee::FOR_PUBLIC_ENTITY);
        $server_info = $server_name . ", " . $agency_address . ", " . env("ADMIN_PHONE");

        $data = [
            'attorney_name_and_bar' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'attorney_name_bar_number' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'attorney_name' => $attorney_info->name,
            'attorney_name_1' => $attorney_info->name,
            'attorney_name_2' => $attorney_info->name,
            'attorney_client_name' => $attorney_info->name,
            'attorney_info' => $attorney_info->name,
            'attorney_name_and_bar_number' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'bar_number' => $attorney_info->b_id,
            'attorney_bar' => $attorney_info->b_id,
            'attorney_bar_id' => $attorney_info->b_id,
            'attorney_bar_number' => $attorney_info->b_id,
            'attorney_firm' => $attorney_info->firm_name,
            'attorney_firm_name' => $attorney_info->firm_name,
            'firm_name' => $attorney_info->firm_name,
            'attorney_firm_name_1' => $attorney_info->firm_name,
            'attorney_firm_name_2' => $attorney_info->firm_name,
            'attorney_firm_business_name' => $attorney_info->firm_name,
            'attorney_telephone_number' => $attorney_info->phone,
            'attorney_phone_number' => $attorney_info->phone,
            'attorney_phone_number_1' => $attorney_info->phone,
            'attorney_phone_number_2' => $attorney_info->phone,
            'attorney_phone' => $attorney_info->phone,
            'client_phone_number' => $attorney_info->phone,
            'attorney_telephone' => $attorney_info->phone,
            'attorney_fax' => '', //Photo Attachment for Posted Proofs
            'attorney_email' => $attorney_info->email,
            'attorney_address' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_address_1' => $attorney_info->street_address,
            'attorney_address_line_1' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'address_line_1' => $attorney_info->street_address,
            'client_address' => $attorney_info->street_address,
            'attorney_address_2' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_address_line_2' => $attorney_info->street_address,
            'address_line_2' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_address_city' => $attorney_info->city,
            'attorney_address_state' => $attorney_info->state,
            'attorney_address_zip_code' => $attorney_info->zip,
            'client_city_state_zipcode' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code_1' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code_2' => $attorney_info->city . ' ' . $attorney_info->state . ' ' . $attorney_info->zip,
            'attorney_for' => $attorney_for,
            'attorney_for_1' => $attorney_for,
            'attorney_for_name' => $attorney_for,
            'attorney_for_plaintiff_or_defendant' => $attorney_for,
            'attorney_for_which_party' => $attorney_for,
            'attorney_for_which_party_1' => $attorney_for,
            'attorney_for_which_party_2' => $attorney_for,
            'court_street_address' => $jurisdiction->address ? $jurisdiction->address : '', //Summons Personal - Corp Reg Agent Template
            'court_county' => $jurisdiction->county_name,
            'court_county_1' => $jurisdiction->county_name,
            'court_county_2' => $jurisdiction->county_name,
            'court_county_branch' => $jurisdiction->county_name,
            'county_branch_address_line_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address' => $jurisdiction->address ? $jurisdiction->address : '',
            'court_address_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address_1_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address_2_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'city_state_zipcode' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'branch_name' => $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '', //POS-SUB-001
            'street_address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-SUB-001
            'mailing_address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-SUB-001
            'superior_court_county' => '', //POS-SUB-001
            'court_address_1_2' => $jurisdiction->address ? $jurisdiction->address : '', //Bank Levy Proof
            'court_address_2_2' => $jurisdiction->address ? $jurisdiction->address : '', //Bank Levy Proof
            'county_branch_address_line_2' => $jurisdiction->address ? $jurisdiction->address : '', //1011 Sub-Service Proof - Business
            'court_address_2' => $jurisdiction->address ? $jurisdiction->address : '', //Wage Garnishment Proof
            'court_county_branch_full__address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-104 Template Plaintiff’s Claim
            'court_city' => $jurisdiction->city_name, 
            'court_state' => $jurisdiction->state, 
            'state_name' => '', //Notary //Not Necessary right now
            'court_zipcode' => $jurisdiction->zip_code,
            'court_city_state_zip' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_state_and_zip_code_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_state_and_zip_code_2' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_zip' => $jurisdiction->city_name . ' ' . $jurisdiction->zip_code,
            'court_branch' => $jurisdiction->county_name,
            'court_name' => $jurisdiction->court_name,
            'short_case_title' => $jobInfo->order->case->case_title,
            'short_title_of_case' => $jobInfo->order->case->case_title,
            'short_title_of_case_1' => $jobInfo->order->case->case_title,
            'short_title_of_case_2' => $jobInfo->order->case->case_title,
            'levy_officer_number' => '', //Wage Garnishment Proof //Manually Fill
            'levy_officer_number_1' => '', //Bank Levy Proof //Manually Fill
            'levy_officer_number_2' => '', //Bank Levy Proof //Manually Fill
            'plaintiff_or_petitioner' => $plaintiff_or_petitioner,
            'plaintiff_or_petitioner_1' => $plaintiff_or_petitioner,
            'plaintiff' => $jobInfo->order->plaintiffParty->name,
            'defendant_or_respondent' => $defendant_or_respondent,
            'defendant_or_respondent_1' => $defendant_or_respondent,
            'defendant' => $jobInfo->order->defendantParty->name,
            'defendant_served_name' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '', //Bank Levy Proof
            'defendant_address_mailed_to' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //Bank Levy Proof
            'other_parent_party' => '', //FL-330 Family Law Personal Service 1011 //Not Necessary right now
            'case_hearing_date' => \Carbon\Carbon::parse($jobInfo->hearing_date)->format('m-d-Y'),
            'hearing_date' => \Carbon\Carbon::parse($jobInfo->hearing_date)->format('m-d-Y'),
            'case_hearing_date_1' => \Carbon\Carbon::parse($jobInfo->hearing_date)->format('m-d-Y'),
            'case_hearing_time' => \Carbon\Carbon::parse($jobInfo->hearing_time)->format('h:i A'),
            'hearing_time' => \Carbon\Carbon::parse($jobInfo->hearing_time)->format('h:i A'),
            'case_hearing_time_1' => \Carbon\Carbon::parse($jobInfo->hearing_time)->format('h:i A'),
            'court_dept' => $jobInfo->dept_div,
            'case_dep_or_div' => $jobInfo->dept_div,
            'case_dep_or_div_1' => $jobInfo->dept_div,
            'case_number' => $jobInfo->order->case->case_no,
            'case_number_1' => $jobInfo->order->case->case_no,
            'case_number_2' => $jobInfo->order->case->case_no,
            'acknowledgement_of_receipt' => ($manner_of_service->slug == MannerOfService::MAILING) ? 'Yes' : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_date' => ($manner_of_service->slug == MannerOfService::MAILING) ? (property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '') : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_city' => ($manner_of_service->slug == MannerOfService::MAILING) ? (property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '') : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_two_copies_of_return_envelope' => '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'california_with_return_receipt' => '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'by_other_means' => $by_other_means, //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'specify_means_of_service_and_authorizing_code_section' => $specify_means_of_service_and_authorizing_code_section, //Summons Personal - Corp Reg Agent Template
            'specify_means_of_service_and_authorizing_code_section_1' => $specify_means_of_service_and_authorizing_code_section, //Summons Sub-Served -Unnamed Occupants Home
            'specify_means_of_service_and_authorizing_code_section_2' => $specify_means_of_service_and_authorizing_code_section, //Summons Sub-Served -Unnamed Occupants Home
            'additional_page_describing_service_attached' => '', //Summons Personal - Corp Reg Agent Template
            'as_an_individual_defendant' => $check_individual, //Summons Personal - Corp Reg Agent Template
            'as_the_person_sued_under_the_fictitious_name' => $as_the_person_sued_under_the_fictitious_name, //Summons Personal - Corp Reg Agent Template
            'as_the_person_sued_under_the_fictitious_name_specify' => $as_the_person_sued_under_the_fictitious_name_specify, //Summons Personal - Corp Reg Agent Template
            'as_occupant' => $check_occupant, //Summons Personal - Corp Reg Agent Template
            'on_behalf' => $on_behalf, //Summons Personal - Corp Reg Agent Template
            'on_behalf_specify' => $on_behalf_specify, //Summons Personal - Corp Reg Agent Template
            'check_corporation' => $check_corporation, //Summons Personal - Corp Reg Agent Template
            'check_business_organization_form_unknown' => $check_business_organization_form_unknown, //Summons Personal - Corp Reg Agent Template
            'check_defunct_corporation' => $check_defunct_corporation, //Summons Personal - Corp Reg Agent Template
            'check_minor' => $check_minor, //Summons Personal - Corp Reg Agent Template
            'check_joint_stock_company_association' => $check_joint_stock_company_association, //Summons Personal - Corp Reg Agent Template
            'check_llc_association_or_partnership' => $check_llc_association_or_partnership, //Summons Personal - Corp Reg Agent Template
            'check_authorized_person' => $check_authorized_person, //Federal Summons in CA Use the POS-010 Summons
            'check_public_entity' => $check_public_entity, //Federal Summons in CA Use the POS-010 Summons
            'check_occupant' => $check_occupant, //Federal Summons in CA Use the POS-010 Summons
            'check_other_code_of_civil_procedure' => $check_other_code_of_civil_procedure, //Summons Personal - Corp Reg Agent Template
            'specify_other_code_of_civil_procedure_other' => $specify_other_code_of_civil_procedure_other, //Summons Personal - Corp Reg Agent Template
            'check_ward_of_conservatee' => '', //Summons Sub-Served - Corp Business
            'ref_no_or_file_no' => $jobInfo->order->b_code,
            'ref_or_file_number' => $jobInfo->order->b_code,
            'ref_or_file_number_1' => $jobInfo->order->b_code,
            'ref_or_file_number_2' => $jobInfo->order->b_code,
            'mailed_date' => property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '', //Bank Levy Proof
            'document_served' => $mailed_documents, //Bank Levy Proof
            'served_copy_others_specify' => '', //Federal Summons in CA Use the POS-010 Summons
            'subject_name' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '', //Photo Attachment for Posted Proofs
            'date_of_mailing' => property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '',
            'mailing_date' => $mailing_date,
            'mailed_documents' => $mailed_documents, //Certified Mailing Proof “No” Return Receipt Requested
            'mailed_from_city' => property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '',
            'city_mailed_from' => property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '',
            'mailing_city' => $mailing_city,
            'mailed_to_name' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '',
            'mailed_to_address' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //Certified Mailing Proof “No” Return Receipt Requested
            'court_mailing_address' => $jurisdiction->address ? $jurisdiction->address : '', //Federal Summons in CA Use the POS-010 Summons
            'mailing_address_service_address' => $mailing_address_service_address, //POS-104 Template Plaintiff’s Claim
            'personal_serve_attempt_date' => $executedStatuses->first()->date,
            'personal_serve_attempt_time' => $executedStatuses->first()->time, //Sub-Served Rent Notice Proof
            'serve_the_subject_with' => $serve_the_subject_with,//Summons OTP Posting
            'photo_attachment_name' => 'Service Completion Photo',//Photo Attachment for Posted Proofs
            'photo_attachment_date' => property_exists($serveeInfo, 'servee_upload_date') ? $serveeInfo->servee_upload_date : '',//Photo Attachment for Posted Proofs
            'photo_attachment_time' => property_exists($serveeInfo, 'servee_upload_time') ? $serveeInfo->servee_upload_time : '',//Photo Attachment for Posted Proofs
            'service_date' => $service_date,
            'service_date_1' => $service_date_1,
            'service_date_2' => $service_date_2,
            'service_date_3' => $service_date,
            'service_time' => $serviceformattedTime,
            'service_time_1' => $service_time_1,
            'service_time_2' => $service_time_2,
            'service_time_3' => $serviceformattedTime,
            'service_time_am_1' => $service_time_am_1,
            'service_time_am_2' => $service_time_am_2,
            'service_time_pm_1' => $service_time_pm_1,
            'service_time_pm_2' => $service_time_pm_2,
            'sub_served_name_and_title' => $executedStatuses->first()->additional_info ? $executedStatuses->first()->additional_info : '', //Wage Garnishment Proof
            'party_served_name' => $party_served_name, //Summons Personal - Corp Reg Agent Template 
            'party_served_name_2' => $jobInfo->servee->p_t_serve, //Generic Affidavit of Service with Notary Seal Section
            'service_by_leaving_with' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '', //Sub-Served Rent Notice Proof
            'servee_name' => $servee_person_served,
            'served_yes' => '', //FEDERAL AO 88A Subpoena
            'served_yes_1' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_yes_2' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_yes_3' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'left_with_the_summons' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_on' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_organization' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_no' => '', //FEDERAL AO 88A Subpoena
            'not_served_reason' => '', //FEDERAL AO 88A Subpoena
            'not_served' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'not_served_other' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'not_served_other_reason' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'paid_amount' => count($witness_fees) ? $witness_fees->sum('amount') : '', //FEDERAL AO 88A Subpoena
            'travel_cost' => '', //FEDERAL AO 88A Subpoena
            'service_address' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '',
            'service_address_1' => $service_address_1,
            'service_address_2' => $service_address_2,
            'service_address_city_1' => $service_address_city_1,
            'service_address_city_2' => $service_address_city_2,
            'service_address_state_1' => $service_address_state_1,
            'service_address_state_2' => $service_address_state_2,
            'service_address_zip_code_1' => $service_address_zip_code_1,
            'service_address_zip_code_2' => $service_address_zip_code_2,
            'service_state' => $jobInfo->state, //Generic Affidavit of Service with Notary Seal Section
            'sex_gender' => property_exists($serveeInfo, 'servee_gender') ? $serveeInfo->servee_gender : '', //Generic Affidavit of Service with Notary Seal Section
            'race_or_color_of_skin' => property_exists($serveeInfo, 'servee_race') ? $serveeInfo->servee_race : '', //Generic Affidavit of Service with Notary Seal Section
            'hair_color' => property_exists($serveeInfo, 'servee_hair') ? $serveeInfo->servee_hair : '', //Generic Affidavit of Service with Notary Seal Section
            'age' => property_exists($serveeInfo, 'servee_age') ? $serveeInfo->servee_age : '', //Generic Affidavit of Service with Notary Seal Section
            'weight' => property_exists($serveeInfo, 'servee_weight') ? $serveeInfo->servee_weight : '', //Generic Affidavit of Service with Notary Seal Section
            'height' => property_exists($serveeInfo, 'servee_height') ? $serveeInfo->servee_height : '', //Generic Affidavit of Service with Notary Seal Section
            'served_on_date' => property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '', //Bank Levy Proof
            'served_at_time' => $executedStatuses->first()->time, //Bank Levy Proof
            'servee_address' => $jobInfo->address,
            'tenant_address' => $jobInfo->address,
            'person_to_serve' => $jobInfo->servee->p_t_serve,
            'person_served' => $person_served, //Federal Summons in CA Use the POS-010 Summons
            'person_served_name' => $person_served_name, //Generic Affidavit of Service with Notary Seal Section
            'person_served_name_and_description' => $person_served_name_and_description,//POS-104 Template Plaintiff’s Claim
            'person_served_relationship' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '',//1011 Sub-Service Proof - Business
            'person_served_name_and_relationship' => $person_served_name_and_relationship, //Summons Personal - Corp Reg Agent Template
            'address_served' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //POS-SUB-001
            'date_of_delivery' => Carbon::createFromFormat('Y-m-d', $executed_order->date)->format('m/d/Y'), //POS-SUB-001
            'time_of_delivery' => Carbon::parse($executed_order->time)->format('h:i A'), //POS-SUB-001
            'was_paid' => count($witness_fees) ? 'Yes' : '', //POS-SUB-001
            'was_not_paid' => !count($witness_fees) ? 'Yes' : '', //POS-SUB-001
            'witness_public_entity' => count($public_entity_fees) ? 'Yes' : '', //POS-SUB-001
            'public_entity_amount' => count($public_entity_fees) ? $public_entity_fees->sum('amount') : '', //POS-SUB-001
            'not_ca_registered' => $checkbox_for_not_registered_server, //POS-SUB-001
            'ca_registered' => $checkbox_for_registered_server, //POS-SUB-001
            'employee_registered_ca_server' => $checkbox_for_employee_registered_ca_server, //POS-SUB-001
            'registered_professional_photocopier' => '', //POS-SUB-001
            'server_info' => $server_info, //POS-SUB-001
            'declare_under_penalty_of_perjury' => 'Yes', //POS-SUB-001
            'declare_ca_sheriff' => 'Yes', //POS-SUB-001
            'person_who_served' => $server_name,
            'person_who_served_name' => $server_name,
            'person_who_served_name_1' => $server_name,
            'person_who_served_name_2' => $server_name,
            'person_who_mailed_name' => $person_who_mailed_name,
            'mailed_by_person_who_served' => $mailed_by_person_who_served,
            'mailed_by_business' => '',//POS-104 Template Plaintiff’s Claim
            'mailed_by_staff' => $mailed_by_staff,//POS-104 Template Plaintiff’s Claim
            'served_by_personal_service' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? 'Yes' : '', //Summons Personal - Corp Reg Agent Template
            'served_by_personal_service_date' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? $service_date : '', //Summons Personal - Corp Reg Agent Template
            'served_by_personal_service_time' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? $service_time : '', //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service' => $served_by_substituted_service, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_date' => $served_by_substituted_service_date, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_time' => $served_by_substituted_service_time, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_name' => $served_by_substituted_service_name, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_business' => $served_by_substituted_service_business, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_home' => $served_by_substituted_service_home, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_physical_address_unknown' => $served_by_substituted_service_physical_address_unknown, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed' => $served_by_substituted_service_mailed, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_date' => $served_by_substituted_service_mailed_date, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_city' => $served_by_substituted_service_mailed_city, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_declaration_of_mailing' => $served_by_substituted_service_mailed_declaration_of_mailing, //Summons Personal - Corp Reg Agent Template
            'declaration_of_diligence' => $declaration_of_diligence, //Summons Personal - Corp Reg Agent Template
            'residence_service_address' => $residence_service_address,//POS-104 Template Plaintiff’s Claim
            'business_service_address' => $business_service_address,//POS-104 Template Plaintiff’s Claim
            'agency_name' => $server_agency_name, //Declaration of Non-Service
            'registered_agent_name' => $registered_agent_name,//POS-104 Template Plaintiff’s Claim
            'registered_agent_title' => $registered_agent_title,
            'agency_address' => $agency_address,
            'agency_address_1' => $agency_address,
            'agency_phone_number' => $agency_phone_number, //Declaration of Non-Service
            'agency_phone_number_1' => $server_agency_phone, //Declaration of Non-Service
            'agency_phone_number_2' => $server_agency_phone, //Declaration of Non-Service
            'agency_address_city' => $server_agency_address_city, //POS-104 Template Plaintiff’s Claim
            'agency_address_state' => $server_agency_address_state, //POS-104 Template Plaintiff’s Claim
            'agency_address_zip_code' => $server_agency_address_zip_code, //POS-104 Template Plaintiff’s Claim
            'sc_100_plaintiff_claim_checkbox' => $sc_100_plaintiff_claim_checkbox, //POS-104 Template Plaintiff’s Claim
            "sc_120_defendant's_claim_checkbox" => $sc_120_defendants_claim_checkbox, //POS-104 Template Plaintiff’s Claim
            'order_for_examination_checkbox' => $order_for_examination_checkbox, //POS-104 Template Plaintiff’s Claim
            'sc_134_checkbox' => $sc_134_checkbox, //POS-104 Template Plaintiff’s Claim
            'at_138_or_ej_125_checkbox' => $at_138_or_ej_125_checkbox, //POS-104 Template Plaintiff’s Claim
            'other_served_checkbox' => $other_served_checkbox, //POS-104 Template Plaintiff’s Claim
            'service_fee' => !empty($jobInfo->total_service_fees) ? $jobInfo->total_service_fees : 0.00, //Declaration of Non-Service
            'service_fees' => !empty($jobInfo->total_service_fees) ? $jobInfo->total_service_fees : 0.00, //Declaration of Non-Service
            'service_fees_1' => !empty($jobInfo->total_service_fees) ? $jobInfo->total_service_fees : 0.00, //Declaration of Non-Service
            'service_fees_2' => !empty($jobInfo->total_service_fees) ? $jobInfo->total_service_fees : 0.00, //Declaration of Non-Service
            'services_fee' => '', //FEDERAL AO 88A Subpoena
            'services_fee_total' => '', //FEDERAL AO 88A Subpoena
            'current_date' => Carbon::createFromFormat('Y-m-d', $executed_order->date)->format('m/d/Y'), //FEDERAL AO 88A Subpoena
            'server_title' => $server_name,
            'server_title_1' => $server_name,
            'server_role' => ucwords(str_replace('_', ' ', $server_role)), //Declaration of Non-Service
            'server_name' => $server_name,
            'subscribed_and_sworn_date' => '', //Generic Affidavit of Service with Notary Seal Section
            'notary_public_signature' => '', //Generic Affidavit of Service with Notary Seal Section
            'notary_permission_expiration_date' => '', //Generic Affidavit of Service with Notary Seal Section
            'company_name_address_city_state_zipcode_phone' => '', //FEDERAL AO 88A Subpoena
            'additional_details' => '', //FEDERAL AO 88A Subpoena
            'penalty_of_perjury_declaration' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_not_registered_server' => $i_am_checkbox_for_not_registered_server,
            'not_registered_california_process_server' => $checkbox_for_not_registered_server,
            'checkbox_for_exempt_from_registration' => $i_am_checkbox_for_exempt_from_registration,
            'exempt_from_registration' => $checkbox_for_exempt_from_registration,
            'checkbox_for_registered_server' => $i_am_checkbox_for_registered_server,
            'check_if_Reg_ca_process_server' => $checkbox_for_registered_server,
            'registered_california_process_server' => $checkbox_for_registered_server,
            'checkbox_for_registered_server_owner' => $i_am_checkbox_for_registered_server_owner,
            'registered_california_process_server_owner' => $checkbox_for_registered_server_owner,
            'checkbox_for_registered_server_employee' => $i_am_checkbox_for_registered_server_employee,
            'registered_california_process_server_employee' => $checkbox_for_registered_server_employee,
            'checkbox_for_california_sheriff_or_marshal' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_california_sheriff_or_marshal_2' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_registered_server_independent_contractor' => $i_am_checkbox_for_registered_server_independent_contractor,
            'registered_california_process_server_independent' => $checkbox_for_registered_server_independent_contractor,
            'check_if_independent_contractor' => $checkbox_for_registered_server_independent_contractor,
            'person_who_served_address' => $server_address_street_1 . ', ' . $server_address_city . ', ' . $server_address_state . ', ' . $server_address_zip_code,
            'person_who_served_phone_number' => $server_phone,
            'check_reg_number' => $server_registration_no ? 'Yes' : '',
            'registered_california_process_server_registration_number' => $registered_california_process_server_registration_number,
            'registration_number' => $server_registration_no,
            'registration_number_1' => $server_registration_no,
            'registration_number_2' => $server_registration_no,
            'check_reg_county' => $server_register_county ? 'Yes' : '',
            'registered_california_process_server_county' => $registered_california_process_server_county,
            'registration_county' => $server_register_county_name,
            'registration_county_1' => $server_register_county_name,
            'registration_county_2' => $server_register_county_name,
            'server_signature' => $server_name,
            'server_signature_name' => $server_name,
            'server_signature_name_1' => $server_name,
            'server_signature_name_2' => $server_name,
            'signature_name' => $server_name,
            'server_signature_date' => date('m-d-Y'),
            'server_signature_date_1' => date('m-d-Y'),
            'server_signature_date_2' => date('m-d-Y'),
            'signature_date' => date('m-d-Y'),
            'server_signature_time' => '', //FL-330 Family Law Personal Service 1011
            'attachment_a_document' => '',//Attachment A for Large Document Sets
            'service_documents' => $mailed_documents,//Declaration of Diligence needs to show when NEW BUTTON is clicked
            'documents' => $mailed_documents,  //POS-SUB-001
            'service_document_name' => $mailed_documents, //Bank Levy Proof
            'date_received' => $jobInfo->created_at->format('m/d/Y'), //FEDERAL AO 88A Subpoena
            'invoice_number' => $jobInfo->order_number,
            'invoice_number_1' => $jobInfo->order_number,
            'invoice_number_2' => $jobInfo->order_number,
            'small_claims_court_county' => $small_claims_court_county,
            'small_claims_court_branch' => $small_claims_court_branch,
            'small_claims_court_street_address' => $small_claims_court_street_address,
            'small_claims_court_city_state_zipcode' => $small_claims_court_city_state_zipcode,
            'photo_attachment_firm_name' => env('PHOTO_ATTACHMENT_FIRM_NAME')
        ];

        $attempt_count = $pendingAttempt + 1;
        $pending_orders_count = count($pending_orders);

        for ($i = 1; $i <= $attempt_count; $i++) {
            $pending_order_exists = $pending_orders_count >= $i;
            $is_executed_order = isset($executed_order) && ($pending_orders_count == $i - 1);
        
            $data["attempt_date_{$i}"] = $pending_order_exists ? $pending_orders[$i - 1]->date : ($is_executed_order ? $executed_order->date : '');
            $data["attempt_time_{$i}"] = $pending_order_exists ? $pending_orders[$i - 1]->time : ($is_executed_order ? $executed_order->time : '');
            $data["attempt_address_{$i}"] = $pending_order_exists ? $pending_orders[$i - 1]->address : ($is_executed_order ? $executed_order->address : '');
            $data["attempt_{$i}"] = $pending_order_exists ? $pending_orders[$i - 1]->status_name : ($is_executed_order ? $executed_order->status_name : '');
        }

        $posRecords = PosInformation::where('order_id', $jobInfo->order->id)
            ->where('order_job_status_id', $jobInfo->id)->with('documents')->get();

        if ($posRecords->isNotEmpty()) {
            foreach ($posRecords as $pos) {
                // Delete associated document files from S3
                if ($pos->documents && isset($pos->documents->document)) {
                    $filePath = 'apmaas/' . $pos->documents->document; // Adjust path as needed
                    if (Storage::disk('s3')->exists($filePath)) {
                        Storage::disk('s3')->delete($filePath);
                    }
                }

                // Delete associated document records
                $pos->documents()->delete();
            }

            // Delete the POS records
            PosInformation::where('order_id', $jobInfo->order->id)
                ->where('order_job_status_id', $jobInfo->id)
                ->delete();
        }
        
        $photo_attachment_pos = [];
        foreach ($processServingForms as $servingForm) {
            DB::transaction(function () use ($servingForm, $jobInfo, $data, $order, $executedStatuses, $serveeInfo, &$photo_attachment_pos, $jurisdiction, $capacity, $servee_type,
                $server_name, $server_agency_phone, $checkbox_for_not_registered_server, $checkbox_for_exempt_from_registration, $checkbox_for_registered_server,
                $checkbox_for_registered_server_owner, $checkbox_for_registered_server_employee, $checkbox_for_registered_server_independent_contractor, 
                $server_registration_no, $server_register_county_name) {
                // Create and save the POS information first to get its ID
                $posInformation = new PosInformation();
                $posInformation->order_job_status_id = $jobInfo->id;
                $posInformation->order_id = $jobInfo->order->id;
                $posInformation->servee_name = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '';
                $posInformation->servee_type = $servee_type;
                $posInformation->address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '';
                $posInformation->user_id = property_exists($serveeInfo, 'servee_status_by') ? $serveeInfo->servee_status_by : '';
                $posInformation->proof_type_id = $jobInfo->proof_type_id;
                $posInformation->pos_name =  $servingForm->form_name. ' - '. $capacity->name;
                $posInformation->capacity_id =  $jobInfo->proofType->slug != ProofType::NOTICE_3_30_DAY ? $capacity->id : null;
                $posInformation->manner_of_service_id = $jobInfo->serve_id;
                $posInformation->jurisdiction = $jobInfo->proofType->slug != ProofType::NOTICE_3_30_DAY ? ($jurisdiction ? $jurisdiction->jurisdiction : '') : null;
                $posInformation->address_type = $jobInfo->proofType->slug != ProofType::NOTICE_3_30_DAY ? $jobInfo->address_type : null;
                $posInformation->pos_form_id = $servingForm->id;
                $posInformation->save();
            
                // Now generate the filename using the ID of the saved POS information
                $s3FileName = $jobInfo->order_number . '_' . $posInformation->id . '_pos.pdf';
            
                // Process the PDF
                if ($servingForm->mailing != '1' && $servingForm->certified_mailing != '1') {
                    $data['person_who_mailed_name'] = $server_name;
                    $data['agency_phone_number'] = $server_agency_phone;
                    $data['checkbox_for_not_registered_server'] = $checkbox_for_not_registered_server;
                    $data['checkbox_for_exempt_from_registration'] = $checkbox_for_exempt_from_registration;
                    $data['checkbox_for_registered_server'] = $checkbox_for_registered_server;
                    $data['checkbox_for_registered_server_owner'] = $checkbox_for_registered_server_owner;
                    $data['checkbox_for_registered_server_employee'] = $checkbox_for_registered_server_employee;
                    $data['checkbox_for_registered_server_independent_contractor'] = $checkbox_for_registered_server_independent_contractor;
                    $data['registered_california_process_server_registration_number'] = $server_registration_no;
                    $data['registered_california_process_server_county'] = $server_register_county_name;
                }

                $this->fillProcessServingPdf($servingForm, $data, $s3FileName);
            
                // Save the document with the generated filename
                $document = new Document();
                $document->order_id = $order->id;
                $document->case_no = $jobInfo->order->case->case_no;
                $document->type = ProcessServerStatus::PERSONALLY_SERVED;
                $document->pos = true;
                $document->s_no = $jobInfo->servee->id;
                $document->d_title = $executedStatuses->first()->status->name;
                $document->document = $s3FileName; // Use the generated filename
                $document->save();
            
                // Update the POS information with the document ID
                $posInformation->document_id = $document->id;
                $posInformation->save();

                if($servingForm->photo_attachment == 1 && $servingForm->status == 1){
                    $photo_attachment_pos[] = $posInformation->id;
                }
            });
        }   

        return response()->json([
            'status' => true,
            'message' => 'Matching forms retrieved successfully',
            'processServingForms' => $processServingForms,
            'order' => $jobInfo,
            'photo_attachment_pos' => $photo_attachment_pos
        ]);
    }

    // For subpoena new generate pos information
    public function new_generate_pos_information_subpoena(Request $request){
        $jobInfo = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->with([
                    'case',
                    'case.attorney_info',
                    'all_status.status',
                    'attorney',
                    'documents',
                    'parties',
                    'servees',
                    'servees.documents',
                    'serveAddress',
                    'plaintiffParty',
                    'defendantParty',
                    'user',
                    'order_setting',
                    'subpoena_form',
                    'subpoena_court',
                    'non_ca_courts',
                    'leadParty',
                ]);
            },
            'settings',
            'staff',
            'server',
            'server.company',
            'server.company.state_details',
            'servee',
            'servee.documents',
            'all_status',
            'all_status.status',
            'state_details',
        ])->where('id', $request->order_job_status_id)->first();

        $unit = !empty($jobInfo->unit) ? $jobInfo->unit . ', ' : '';

        $servee_type = $request->servee_type;

        $order_statuses = $jobInfo->all_status;

        // Count where status type is 'pending'
        $pendingCount = collect($order_statuses)->filter(function ($status) {
            return $status['status']['type'] == ProcessServerStatus::STATUS_PENDING && $status['field_attempt'] == 1;
        })->count();

        if ($pendingCount < 5) {
            $pendingAttempt = 4;
        }
        else {
            $pendingAttempt = 9;
        }

        $status_id_array = $order_statuses->sortBy([['date', 'desc'], ['time', 'desc']])->pluck('id');

        $pending_orders = [];
        $executed_order = null;

        foreach ($status_id_array as $status_id) {
            $order_status = $order_statuses->find($status_id);
            $process_servers_status = $order_status->status;

            if($process_servers_status->type == ProcessServerStatus::STATUS_PENDING && $order_status->field_attempt && count($pending_orders) < $pendingAttempt) {
                array_push($pending_orders, $order_status);
            } elseif ($process_servers_status->type == ProcessServerStatus::STATUS_EXECUTED && empty($executed_order)) {
                $executed_order = $order_status;
            }

            if (count($pending_orders) == $pendingAttempt && !empty($executed_order)) {
                break;
            }
        }

        if($jobInfo->proof_type_id == null){
            return response()->json([
                'status' => false,
                'message' => 'Proof Type not found, please selecte proof type'
            ], 404);
        }

        $executedStatus = OrderStatus::with('status')->whereHas('status', function ($query) {
            $query->where('type', ProcessServerStatus::STATUS_EXECUTED);
        })->where('job_number', $jobInfo->job_id)->first();
        
        if ($jobInfo->server_role == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $server_details = $jobInfo->server;
            $server_name = $server_details->name;
            $server_phone = $server_details->phone;
            $server_registration_no = $server_details->registration_no;
            $server_address_street_1 = $server_details->street_address_1;
            $server_address_city = $server_details->city;
            $server_address_state = $server_details->state;
            $server_address_zip_code = $server_details->zip_code;
            $server_service_type = $server_details->service_type;
            $server_registered_as = $server_details->registered_as;
            $server_agency_name = $server_details->company?->name;
            $server_agency_phone = $server_details->company?->phone;
            $server_agency_address_city = $server_details->company?->city;
            $server_agency_address_state = $server_details->company?->state_details->name;
            $server_agency_address_zip_code = $server_details->company?->zip_code;
            $server_register_county = $server_details->register_county;
            $server_register_county_name = $server_details->register_county?->name;
            $server_role = $server_service_type;
        } elseif ($jobInfo->server_role == OrderStatus::STATUS_BY_TYPE_STAFF) {
            $server_details = $jobInfo->staff;
            $server_name = $server_details->name;
            $server_phone = $server_details->phone;
            $server_registration_no = $server_details->adminInfo?->process_reg;
            $server_address_street_1 = $server_details->adminInfo?->address;
            $server_address_city = $server_details->adminInfo?->city;
            $server_address_state = $server_details->adminInfo?->state;
            $server_address_zip_code = $server_details->adminInfo?->zip;
            $server_service_type = $server_details->adminInfo?->service_type;
            $server_registered_as = $server_details->adminInfo?->registered_as;
            $server_agency_name = $server_details->name;
            $server_agency_phone = $server_details->phone;
            $server_agency_address_city = $server_details->adminInfo?->city;
            $server_agency_address_state = $server_details->adminInfo?->state;
            $server_agency_address_zip_code = $server_details->adminInfo?->zip;
            $server_register_county = isset($server_details->adminInfo) && $server_details->adminInfo->reg_county_id ? County::find($server_details->adminInfo->reg_county_id) : null;
            $server_register_county_name = $server_details->adminInfo?->county;
            $server_role = $server_service_type;
        } else {
            $server_details = '';
            $server_name = '';
            $server_role = '';
            $server_phone = '';
            $server_registration_no = '';
            $server_address_street_1 = '';
            $server_address_city = '';
            $server_address_state = '';
            $server_address_zip_code = '';
            $server_service_type = '';
            $server_registered_as = '';
            $server_agency_name = '';
            $server_agency_phone = '';
            $server_agency_address_city = '';
            $server_agency_address_state = '';
            $server_agency_address_zip_code = '';
            $server_register_county = '';
            $server_register_county_name = '';
        }
        $proofTypes = $jobInfo->proof_type_id;
        $executionTypes = $executedStatus->status->execution_type;
        $manner_of_service_id = $jobInfo->serve_id;
        $proof_type_details = ProofType::find($jobInfo->proof_type_id);
        $mailReceipt = $jobInfo->servee->mail_receipt ? $jobInfo->servee->mail_receipt : '';
        $servee_role = $jobInfo->servee->role;
        $capacity = Capacity::where('name',$servee_role)->first();
        $capacity_slug = $capacity->slug ?? '';
        $query = ProcessServingForm::where('proof_type_id', $proofTypes)
        ->where('status', '1');
        
        if (!empty($manner_of_service_id)) {
            $manner_of_service = MannerOfService::find($manner_of_service_id);
            if ($manner_of_service->slug == MannerOfService::MAILING) {
                if ($proof_type_details->slug == ProofType::SMALL_CLAIMS) {
                    if ($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                        $query->where('mailing', '1');
                    }
                    else {
                        $query->whereNotIn('mailing', ['0', '1']);
                    }
                }
                else {
                    $query->where('mailing', '1');
                }
            } elseif ($manner_of_service->slug == MannerOfService::CERTRIFIED_MAILING) {
                if (in_array($proof_type_details->slug, [ProofType::NOTICE_3_30_DAY, ProofType::CA_SUMMONS_POS_010])) {
                    if ($mailReceipt == 'No') {
                        $query->where('certified_mailing', '1')->where(function ($q) {
                            $q->where('mail_receipt', '=', '1')
                            ->orWhere('mail_receipt', '');
                        });
                    } elseif ($mailReceipt == 'Yes') {
                        $query->where('certified_mailing', '1')->where(function ($q) {
                            $q->where('mail_receipt', '=', '2')
                            ->orWhere('mail_receipt', '');
                        });
                    } else {
                        $query->where('certified_mailing', '1')->where(function ($q) {
                            $q->where('mail_receipt', '=', '0')
                            ->orWhere('mail_receipt', '');
                        });
                    }
                } else {
                    $query->where('certified_mailing', '1');
                }
            } elseif ($manner_of_service->slug == MannerOfService::DILIGENCE) {
                $query->where('diligence', '>', 0);
            }
            else {
                $query = $query->where('execution_type', $manner_of_service->slug);
                if ($manner_of_service->slug == MannerOfService::POSTED) {
                    
                    if ($mailReceipt == 'No') {
                        $query->where(function ($q) {
                            $q->where('mail_receipt', '=', '1')
                            ->orWhere('mail_receipt', '');
                        });
                    } elseif ($mailReceipt == 'Yes') {
                        $query->where(function ($q) {
                            $q->where('mail_receipt', '=', '2')
                            ->orWhere('mail_receipt', '');
                        });
                    } else {
                        $query->where(function ($q) {
                            $q->where('mail_receipt', '=', '0')
                            ->orWhere('mail_receipt', '');
                        });
                    }
                }
                elseif ($manner_of_service->slug == MannerOfService::SUB_SERVED && $proof_type_details->slug == ProofType::SMALL_CLAIMS) {
                    if ($servee_type == 'server') {
                        $query->where('mailing', '!=', '1');
                    }
                }
            }
        }
        if($proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 ){
            if(!empty($capacity_slug) && $capacity_slug == Capacity::INDIVIDUAL){
                $query->where('capacity', 'LIKE', "%$capacity_slug%");
            }
        } elseif ($proof_type_details->slug == ProofType::SMALL_CLAIMS && 
            (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED && 
            (isset($servee_type) && $servee_type == OrderStatus::STATUS_BY_TYPE_STAFF))) {
            $query->orWhere(function ($sub_query) use ($proof_type_details, $manner_of_service) {
                $sub_query->where('proof_type_id', $proof_type_details->id)
                    ->where('execution_type', $manner_of_service->slug)
                    ->where('mailing', 1);
            });
        } elseif ($proof_type_details->slug == ProofType::LEVY_EWO) {
            $query->where('mailing', '!=', '1');
        }
        
        $processServingForms = $query->get();

        $orderjobStatusId = $request->order_job_status_id;
        $order_job_status = OrderJobsStatus::with('all_status.status')->find($orderjobStatusId);

        $process_servers_statuses_count = $order_job_status->all_status->filter(function ($status) {
            return ($status->field_attempt == 1 && $status->status->type == ProcessServerStatus::STATUS_PENDING) 
                || ($status->status->type == ProcessServerStatus::STATUS_EXECUTED);
        })->count();
        $processServingForms = $processServingForms->filter(function ($form) use ($process_servers_statuses_count) {
            if ($form->diligence > 0) {
                if ($process_servers_statuses_count <= 5) {
                    return $form->diligence == 1;
                } else {
                    return $form->diligence == 2;
                }
            }
            return true; // Keep forms that don't have diligence filtering
        })->values(); // Reset array keys
                
        $attorney_for = !empty($jobInfo->order->orderLeadParty) ? $jobInfo->order->orderLeadParty->role : '';
        if(empty($server_details)){
            return response()->json([
                'status' => false,
                'message' => "You haven't dispatched the order yet. Please dispatch first"
            ], 404);
        }
        $checkbox_for_not_registered_server = (!in_array($server_service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
        $checkbox_for_exempt_from_registration = ($server_service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
        $checkbox_for_registered_server = ($server_service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
        $checkbox_for_registered_server_owner = ($server_registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
        $checkbox_for_registered_server_employee = ($server_registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
        $checkbox_for_registered_server_independent_contractor = ($server_registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
        $checkbox_for_employee_registered_ca_server = in_array($server_registered_as, [ProcessServer::REGISTERED_AS_EMPLOYEE, ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR]) ? "Yes" : '';

        $check_individual = ($capacity_slug == Capacity::INDIVIDUAL) ? "Yes" : '';

        $check_sole_proprietorship = ($capacity_slug == Capacity::SOLE_PROPRIETORSHIP) ? "Yes" : ''; 
        $check_corporation = ($capacity_slug == Capacity::CORPORATION) ? "Yes" : ''; 
        $check_business_organization_form_unknown = ($capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) ? "Yes" : '';
        $check_defunct_corporation = ($capacity_slug == Capacity::DEFUNCT_CORPORATION) ? "Yes" : ''; 
        $check_minor = ($capacity_slug == Capacity::MINOR) ? "Yes" : '';
        $check_joint_stock_company_association = ($capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) ? "Yes" : ''; 
        $check_llc_association_or_partnership = ($capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) ? "Yes" : '';
        $check_authorized_person = ($capacity_slug == Capacity::AUTHORIZED_PERSON) ? "Yes" : ''; 
        $check_public_entity = ($capacity_slug == Capacity::PUBLIC_ENTITY) ? "Yes" : ''; 
        $as_occupant = $check_occupant = ($capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) ? "Yes" : ''; 

        $executedStatuses = $jobInfo->order->all_status->filter(function ($status) {
            // Convert to JSON for response if needed            
            return $status->status->type == 'executed';
        });

        $dateTimeString =  $executedStatuses->first()->created_at ?? null;

        // Using explode to separate date and time
        list($service_date, $service_time) = explode(' ', $dateTimeString);

        $service_date = \Carbon\Carbon::parse($service_date)->format('m-d-Y');

        // Separate hours, minutes, and seconds
        list($hour, $minute, $second) = explode(':', $service_time);

        // Initialize AM and PM variables
        $service_time_am = '';
        $service_time_pm = '';

        // Check if the time is AM or PM and assign accordingly
        if ((int)$hour < 12) {
            // AM case
            $service_time_am = $service_time;  // Store the time in AM
        } else {
            // PM case
            $service_time_pm = $service_time;  // Store the time in PM
        }
        
        $carbon_service_time = Carbon::createFromFormat('H:i:s', $service_time);
        $serviceformattedTime = $carbon_service_time->format('h:i a');

        // Replace "am" with "a.m." and "pm" with "p.m."
        $serviceformattedTime = str_replace(['am', 'pm'], ['a.m.', 'p.m.'], $serviceformattedTime);

        $service_time = $serviceformattedTime;

        // For Small Claims
        $served_date = $executedStatuses->first()->date ?? null;
        $served_date = \Carbon\Carbon::parse($served_date)->format('m-d-Y');
        $served_time = $executedStatuses->first()->time ?? null;

        // Separate hours, minutes, and seconds
        list($hour, $minute, $second) = explode(':', $served_time);
        
        // Initialize AM and PM variables
        $served_time_am = '';
        $served_time_pm = '';
        
        // Check if the time is AM or PM and assign accordingly
        if ((int)$hour < 12) {
            // AM case
            // For Small Claims
            $served_time_am = $served_time;  // Store the time in AM
        } else {
            // PM case
            // For Small Claims
            $served_time_pm = $served_time;  // Store the time in PM
        }

        // For Small Claims
        $carbon_served_time = Carbon::createFromFormat('H:i:s', $served_time);
        $servedformattedTime = $carbon_served_time->format('h:i a');

        // For Small Claims
        $servedformattedTime = str_replace(['am', 'pm'], ['a.m.', 'p.m.'], $servedformattedTime);

        // For Small Claims
        $served_time = $servedformattedTime;

        $service_date = $served_date;
        $service_time = $served_time;


        $order = Order::where('id', $jobInfo->order_id)->first();
        

        $jurisdiction = $jobInfo->order->case->jurisdiction_info;

        $attorney_info = $jobInfo->order->case->attorney_info;
        $attorney_state = $attorney_info->state_details->code;

        $serveeInfo = json_decode($jobInfo->servee_info); // Decode as an object

        $serveeData = [
            property_exists($serveeInfo, 'servee_person_served') ? 'Name: ' . $serveeInfo->servee_person_served : '',
            property_exists($serveeInfo, 'servee_title') ? 'Title or Relationship: ' . $serveeInfo->servee_title : '',
            property_exists($serveeInfo, 'servee_age') ? 'Age: ' . $serveeInfo->servee_age : '',
            property_exists($serveeInfo, 'servee_height') ? 'Height: ' . $serveeInfo->servee_height : '',
            property_exists($serveeInfo, 'servee_weight') ? 'Weight: ' . $serveeInfo->servee_weight : '',
            property_exists($serveeInfo, 'servee_gender') ? 'Gender: ' . ucfirst($serveeInfo->servee_gender) : '',
            property_exists($serveeInfo, 'servee_hair') ? 'Color: ' . ucfirst($serveeInfo->servee_hair) : '',
        ];
        
        // Remove empty values and join with commas
        $person_served_name_and_description = implode(', ', array_filter($serveeData));

        $mailed_documents = $jobInfo->servee->documents
                            ->filter(fn($doc) => $doc->pos == 0)
                            ->pluck('d_title')
                            ->implode(', ');

        $l_client = null;
        if ($jobInfo && $jobInfo->order && $jobInfo->order->parties) {
            $l_client = $jobInfo->order->parties->where('l_client', 'yes')->first();
        }

        $agency_address =  env('ADMIN_POS_COMPANY_ADDRESS');
        $agency_address_unit =  env('ADMIN_POS_COMPANY_STREET_ADDRESS') . ', ' . env('ADMIN_POS_COMPANY_ADDRESS_UNIT');
        $agency_address_city_state_zip =  env('ADMIN_POS_COMPANY_CITY') . ', ' . env('ADMIN_POS_COMPANY_STATE') . ' ' . env('ADMIN_POS_COMPANY_ZIP');

        $onBehalfCondition = (!in_array($capacity_slug, [Capacity::INDIVIDUAL, Capacity::SOLE_PROPRIETORSHIP]));

        $invalidCapacitiesPersonOtherThanTheParty = [
            Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN,
            Capacity::ESTATE,
            Capacity::FICTITIOUS,
            Capacity::SOLE_PROPRIETORSHIP,
            Capacity::PUBLIC_ENTITY,
            Capacity::JOINT_STOCK_COMPANY_ASSOCIATION,
            Capacity::DEFUNCT_CORPORATION,
            Capacity::MINOR,
            Capacity::CORPORATION,
            Capacity::ASSOCIATION_OR_PARTNERSHIP,
            Capacity::INDIVIDUAL
        ];

        $personOtherThenTheParty = $manner_of_service->slug == MannerOfService::SUB_SERVED 
            || ($manner_of_service->slug == MannerOfService::PERSONALLY_SERVED 
                && in_array($capacity_slug, $invalidCapacitiesPersonOtherThanTheParty));

        $servee_title = property_exists($serveeInfo, 'servee_title') ? $serveeInfo->servee_title : '';
        $servee_agent = property_exists($serveeInfo, 'servee_agent') ? $serveeInfo->servee_agent : '';
        $servee_race = property_exists($serveeInfo, 'servee_race') ? $serveeInfo->servee_race : '';
        $servee_age = property_exists($serveeInfo, 'servee_age') ? $serveeInfo->servee_age : '';
        $servee_gender = property_exists($serveeInfo, 'servee_gender') ? $serveeInfo->servee_gender : '';
        $servee_height = property_exists($serveeInfo, 'servee_height') ? $serveeInfo->servee_height : '';
        $servee_weight = property_exists($serveeInfo, 'servee_weight') ? $serveeInfo->servee_weight : '';
        $servee_hair = property_exists($serveeInfo, 'servee_hair') ? $serveeInfo->servee_hair : '';
        $servee_mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
        $servee_mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
        $servee_other = property_exists($serveeInfo, 'servee_other') ? $serveeInfo->servee_other : '';
        $servee_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '';
        $servee_person_served = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '';
        //add for status by and status type start
        $servee_status_by = property_exists($serveeInfo, 'servee_status_by') ? $serveeInfo->servee_status_by : '';
        $servee_status_by_type = property_exists($serveeInfo, 'servee_status_by_type') ? $serveeInfo->servee_status_by_type : '';
        //end
        
        $servee_info_text = trim($servee_person_served);
        $servee_info_text_array = [];
        
        // Map of label => value (trimmed)
        $fields = [
            'Gender' => ucfirst(trim($servee_gender)),
            'Age'    => trim($servee_age),
            'Height' => trim($servee_height),
            'Weight' => trim($servee_weight),
            'Race'   => trim($servee_race),
            'Hair'   => trim($servee_hair),
            'Other'  => trim($servee_other),
        ];
        
        // Add only non-empty fields to the array
        foreach ($fields as $label => $value) {
            if ($value != '') {
                $servee_info_text_array[] = "{$label}: {$value}";
            }
        }
        
        // Append to text only if there's at least one field
        if (count($servee_info_text_array)) {
            $servee_info_text .= ' (' . implode(', ', $servee_info_text_array) . ')';
        }

        $as_the_person_sued_under_the_fictitious_name = '';
        $as_the_person_sued_under_the_fictitious_name_specify = '';
        $served_by_substituted_service_business = $jobInfo->address_type == 'Business' ? 'Yes' : '';
        $served_by_substituted_service_home = $jobInfo->address_type == 'Residence' ? 'Yes' : '';
        $served_by_substituted_service_physical_address_unknown = $jobInfo->address_type == 'Unknown' ? 'Yes' : '';
        $served_by_substituted_service_mailed = 'Yes';
        $served_by_substituted_service_mailed_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
        $served_by_substituted_service_mailed_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
        $served_by_substituted_service_mailed_declaration_of_mailing = 'Yes';
        $declaration_of_diligence = 'Yes';
        $person_served_name_and_relationship = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '') : '';
        $served_by_substituted_service_name = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $servee_info_text : '';
        $person_served = $personOtherThenTheParty ? 'Yes' : '';
        $on_behalf_specify = '';
        $on_behalf = '';
        $check_other_code_of_civil_procedure = '';
        $specify_other_code_of_civil_procedure_other = '';
        $by_other_means = ($manner_of_service->slug == MannerOfService::POSTED) ? 'Yes' : ''; //Summons Personal - Corp Reg Agent Template //Not necessary right now
        $specify_means_of_service_and_authorizing_code_section = ($manner_of_service->slug == MannerOfService::POSTED) ? 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time : ''; //Summons Personal - Corp Reg Agent Template
        $served_by_substituted_service = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? 'Yes' : '';
        $served_by_substituted_service_date = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $service_date : '';
        $served_by_substituted_service_time = ($manner_of_service->slug == MannerOfService::SUB_SERVED) ? $service_time : '';
        $attorney_address = $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip;
        $attorney_address_1 = $attorney_info->street_address;
        $attorney_address_2 = $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip;
        $defendant_served_name = $servee_person_served;
        $defendant_address_mailed_to = $servee_address;

        if (property_exists($serveeInfo, 'servee_status_by') && property_exists($serveeInfo, 'servee_status_by_type')) {
            if($serveeInfo->servee_status_by_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
                $person_details = ProcessServer::with('company')->find($serveeInfo->servee_status_by);
                $person_who_mailed_name = $person_details->name;
                $agency_phone_number = $person_details->company?->phone;
                $i_am_checkbox_for_not_registered_server = (!in_array($person_details->service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
                $i_am_checkbox_for_exempt_from_registration = ($person_details->service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
                $i_am_checkbox_for_registered_server = ($person_details->service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_owner = ($person_details->registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_employee = ($person_details->registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_independent_contractor = ($person_details->registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
                $registered_california_process_server_registration_number = $person_details->registration_no;
                $registered_california_process_server_county = $person_details->register_county?->name;
            } elseif ($serveeInfo->servee_status_by_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                $person_details = admin::with('adminInfo')->find($serveeInfo->servee_status_by);
                $person_who_mailed_name = $person_details->name;
                $agency_phone_number = $person_details->phone;
                $i_am_checkbox_for_not_registered_server = (!in_array($person_details->adminInfo?->service_type, [ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER, ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B])) ? "Yes" : '';
                $i_am_checkbox_for_exempt_from_registration = ($person_details->adminInfo?->service_type == ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? "Yes" : '';
                $i_am_checkbox_for_registered_server = ($person_details->adminInfo?->service_type == ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_owner = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_OWNER) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_employee = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_EMPLOYEE) ? "Yes" : '';
                $i_am_checkbox_for_registered_server_independent_contractor = ($person_details->adminInfo?->registered_as == ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? "Yes" : '';
                $registered_california_process_server_registration_number = $person_details->adminInfo?->process_reg;
                $registered_california_process_server_county = $person_details->adminInfo?->county;
            } else {
                $person_details = $server_details;
                $person_who_mailed_name = $server_name;
                $agency_phone_number = $server_agency_phone;
                $i_am_checkbox_for_not_registered_server = $checkbox_for_not_registered_server;
                $i_am_checkbox_for_exempt_from_registration = $checkbox_for_exempt_from_registration;
                $i_am_checkbox_for_registered_server = $checkbox_for_registered_server;
                $i_am_checkbox_for_registered_server_owner = $checkbox_for_registered_server_owner;
                $i_am_checkbox_for_registered_server_employee = $checkbox_for_registered_server_employee;
                $i_am_checkbox_for_registered_server_independent_contractor = $checkbox_for_registered_server_independent_contractor;
                $registered_california_process_server_registration_number = $server_registration_no;
                $registered_california_process_server_county = $server_register_county_name;
            }
        } else {
            $person_details = $server_details;
            $person_who_mailed_name = $server_name;
            $agency_phone_number = $server_agency_phone;
            $i_am_checkbox_for_not_registered_server = $checkbox_for_not_registered_server;
            $i_am_checkbox_for_exempt_from_registration = $checkbox_for_exempt_from_registration;
            $i_am_checkbox_for_registered_server = $checkbox_for_registered_server;
            $i_am_checkbox_for_registered_server_owner = $checkbox_for_registered_server_owner;
            $i_am_checkbox_for_registered_server_employee = $checkbox_for_registered_server_employee;
            $i_am_checkbox_for_registered_server_independent_contractor = $checkbox_for_registered_server_independent_contractor;
            $registered_california_process_server_registration_number = $server_registration_no;
            $registered_california_process_server_county = $server_register_county_name;
        }
        
        if ($proof_type_details->slug == ProofType::SMALL_CLAIMS) {
            $address_city_state = '';

            if (!empty($jurisdiction->city_name)) {
                $address_city_state .= $jurisdiction->city_name . ', ';
            }

            if (!empty($jurisdiction->state)) {
                $state = State::where('code', $jurisdiction->state)->first();
                $address_city_state .= (!empty($state) ? $state->name : $jurisdiction->state) . ', ';
            }

            if (!empty($jurisdiction->zip_code)) {
                $address_city_state .= $jurisdiction->zip_code;
            }

            $address_city_state = rtrim($address_city_state, ', ');

            $small_claims_court_county = $jurisdiction->county_name;
            $small_claims_court_street_address = $jurisdiction->address;
            $small_claims_court_city_state_zipcode = $address_city_state;
            $small_claims_court_branch = $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '';
            $person_served_name = '';
            $party_served_name = '';
            $registered_agent_name = '';
            $registered_agent_title = '';
            $order_document = $jobInfo->order->documents->where('s_no', $jobInfo->servee_id)->first();
            $sc_100_plaintiff_claim_checkbox = '';
            $sc_120_defendants_claim_checkbox = '';
            $order_for_examination_checkbox = '';
            $sc_134_checkbox = '';
            $at_138_or_ej_125_checkbox = '';
            $other_served_checkbox = '';
            $serve_the_subject_with = '';
            $person_served_name_and_description = $servee_info_text;
            $mailed_by_person_who_served = '';
            $mailed_by_staff = '';

            if (in_array($capacity_slug, [Capacity::INDIVIDUAL, Capacity::SOLE_PROPRIETORSHIP, Capacity::FICTITIOUS])) {
                $person_served_name = $jobInfo->servee->p_t_serve;
            } else {
                $party_served_name = $jobInfo->servee->p_t_serve;
                $registered_agent_name = $servee_agent;
                if (in_array($capacity_slug, [Capacity::ASSOCIATION_OR_PARTNERSHIP, Capacity::CORPORATION, Capacity::JOINT_STOCK_COMPANY_ASSOCIATION])) {
                    $registered_agent_title = 'Registered Agent';
                }
                else {
                    $registered_agent_title = $servee_title;
                }
            }

            if($order_document->d_title == "Plaintiff's Claim and ORDER to Go to Small Claims Court") {
                $sc_100_plaintiff_claim_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Defendant's Claim and ORDER to Go to Small Claims Court (Small Claims)") {
                $sc_120_defendants_claim_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Application and Order to Produce Statement of Assets and to Appear for Examination") {
                $order_for_examination_checkbox = 'Yes';
                $sc_134_checkbox = 'Yes';
            } elseif ($order_document->d_title == "Application and Order for Appearance and Examination") {
                $order_for_examination_checkbox = 'Yes';
                $at_138_or_ej_125_checkbox = 'Yes';
            } else {
                $other_served_checkbox = 'Yes';
                $serve_the_subject_with = $order_document->d_title;
            }

            if (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::PERSONALLY_SERVED) {
                $service_address = $jobInfo->address . ', ' . $unit . $jobInfo->city . ', ' . $jobInfo->state_details->code . ' ' . $jobInfo->zip_code;
                $service_date_1 = $served_date;
                $service_time_1 = $carbon_served_time->format('h:i');
                $service_time_am_1 = $carbon_served_time->format('H') < 12 ? 'Yes' : '';
                $service_time_pm_1 = $carbon_served_time->format('H') >= 12 ? 'Yes' : '';
                $service_address_1 = $jobInfo->address;
                $service_address_city_1 = $jobInfo->city;
                $service_address_state_1 = $jobInfo->state_details->code;
                $service_address_zip_code_1 = $jobInfo->zip_code;
                $person_served_name_and_description = '';
                $mailing_date = $mailing_city = '';
                $service_date_2 = $service_time_2 = $service_time_am_2 = $service_time_pm_2 = '';
                $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
                $residence_service_address = $business_service_address = $mailing_address_service_address = ''; 
            } elseif (isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED) {
                $service_date_2 = $served_date;
                $service_time_2 = $carbon_served_time->format('h:i');
                $service_time_am_2 = $carbon_served_time->format('H') < 12 ? 'Yes' : '';
                $service_time_pm_2 = $carbon_served_time->format('H') >= 12 ? 'Yes' : '';
                $service_address_2 = $jobInfo->address;
                $service_address_city_2 = $jobInfo->city;
                $service_address_state_2 = $jobInfo->state_details->code;
                $service_address_zip_code_2 = $jobInfo->zip_code;
                $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
                $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
                $service_date_1 = $service_time_1 = $service_time_am_1 = $service_time_pm_1 = '';
                $service_address = $jobInfo->address . ', ' . $unit . $jobInfo->city . ', ' . $jobInfo->state_details->code . ' ' . $jobInfo->zip_code;
                $service_address_1 = $service_address_city_1 = $service_address_state_1 = $service_address_zip_code_1 = '';
                $residence_service_address = ($jobInfo->address_type == 'Residence') ? 'Yes' : '';//POS-104 Template Plaintiff’s Claim
                $business_service_address = ($jobInfo->address_type == 'Business') ? 'Yes' : '';//POS-104 Template Plaintiff’s Claim
                $mailing_address_service_address = ($jobInfo->address_type == 'Unknown') ? 'Yes' : ''; //POS-104 Template Plaintiff’s Claim
            } else {
                $service_address = $jobInfo->address . ', ' . $unit . $jobInfo->city . ', ' . $jobInfo->state_details->code . ' ' . $jobInfo->zip_code;
                $service_date_1 = $service_time_1 = $service_time_am_1 = $service_time_pm_1 = '';
                $service_address_1 = $service_address_city_1 = $service_address_state_1 = $service_address_zip_code_1 = '';
                $service_date_2 = $service_time_2 = $service_time_am_2 = $service_time_pm_2 = '';
                $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
                $mailing_date = $mailing_city = '';
                $residence_service_address = $business_service_address = $mailing_address_service_address = ''; 
            }

            if (isset($servee_type) && isset($manner_of_service) && $manner_of_service->slug == MannerOfService::SUB_SERVED) {
                if($servee_type == OrderStatus::STATUS_BY_TYPE_SERVER) {
                    $mailed_by_person_who_served = 'Yes';
                } elseif($servee_type == OrderStatus::STATUS_BY_TYPE_STAFF) {
                    $mailed_by_staff = 'Yes';
                }
            }
            $person_left_with = '';
            $served_agent_tenant_details = '';
        } else if ($proof_type_details->slug == ProofType::LEVY_EWO){
            $attorney_address = $attorney_info->street_address;
            $attorney_address_2 = $attorney_info->street_address;
            $person_served_name = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : ''; //Generic Affidavit of Service with Notary Seal Section
            $person_left_with = $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $person_served_name_and_relationship = $servee_info_text . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $sub_served_name_and_title = $person_left_with;
            $party_served_name = $jobInfo->servee->p_t_serve; //Summons Personal - Corp Reg Agent Template
            $served_agent_tenant_details = $party_served_name . ' - c/o ' . $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $registered_agent_name = $server_details->name; //POS-104 Template Plaintiff’s Claim
            $registered_agent_title = '';
            $sc_100_plaintiff_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_120_defendants_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $order_for_examination_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_134_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $at_138_or_ej_125_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $other_served_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $serve_the_subject_with = $mailed_documents; //Summons OTP Posting
            $mailed_by_person_who_served = $server_name;
            $mailed_by_staff = ''; //POS-104 Template Plaintiff’s Claim
            $service_address = $jobInfo->address . ', ' . $unit . $jobInfo->city . ', ' . $jobInfo->state_details->code . ' ' . $jobInfo->zip_code;
            $service_address_1 = $jobInfo->address;
            $service_address_city_1 = $jobInfo->city;
            $service_address_state_1 = $jobInfo->state_details->code;
            $service_address_zip_code_1 = $jobInfo->zip_code;
            $service_date_1 = $service_date_2 = $service_date;
            $service_time_1 = $service_time_2 = $service_time;
            $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
            $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
            $service_time_am_1 = $service_time_pm_1 = '';
            $service_time_am_2 = $service_time_pm_2 = '';
            $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
            $residence_service_address = ($jobInfo->address_type == 'Residence') ? $jobInfo->address : '';//POS-104 Template Plaintiff’s Claim
            $business_service_address = ($jobInfo->address_type == 'Business') ? $jobInfo->address : '';//POS-104 Template Plaintiff’s Claim
            $mailing_address_service_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : ''; //POS-104 Template Plaintiff’s Claim
            $small_claims_court_county = '';
            $small_claims_court_street_address = '';
            $small_claims_court_city_state_zipcode = '';
            $small_claims_court_branch = '';
        } else {
            $person_served_name = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : ''; //Generic Affidavit of Service with Notary Seal Section
            $person_left_with = $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $sub_served_name_and_title = $person_left_with;
            $party_served_name = $jobInfo->servee->p_t_serve; //Summons Personal - Corp Reg Agent Template
            $served_agent_tenant_details = $party_served_name . ' - c/o ' . $person_left_with;
            $registered_agent_name = $server_name; //POS-104 Template Plaintiff’s Claim
            $registered_agent_title = '';
            $sc_100_plaintiff_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_120_defendants_claim_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $order_for_examination_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $sc_134_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $at_138_or_ej_125_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $other_served_checkbox = ''; //POS-104 Template Plaintiff’s Claim
            $serve_the_subject_with = $mailed_documents; //Summons OTP Posting
            $mailed_by_person_who_served = $server_name;
            $mailed_by_staff = ''; //POS-104 Template Plaintiff’s Claim
            $service_address = $jobInfo->address . ', ' . $unit . $jobInfo->city . ', ' . $jobInfo->state_details->code . ' ' . $jobInfo->zip_code;
            $service_address_1 = $jobInfo->address;
            $service_address_city_1 = $jobInfo->city;
            $service_address_state_1 = $jobInfo->state_details->code;
            $service_address_zip_code_1 = $jobInfo->zip_code;
            $service_date_1 = $service_date_2 = $service_date;
            $service_time_1 = $service_time_2 = $service_time;
            $mailing_date = property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '';
            $mailing_city = property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '';
            $service_time_am_1 = $service_time_pm_1 = '';
            $service_time_am_2 = $service_time_pm_2 = '';
            $service_address_2 = $service_address_city_2 = $service_address_state_2 = $service_address_zip_code_2 = '';
            $residence_service_address = ($jobInfo->address_type == 'Residence') ? $jobInfo->address : '';//POS-104 Template Plaintiff’s Claim
            $business_service_address = ($jobInfo->address_type == 'Business') ? $jobInfo->address : '';//POS-104 Template Plaintiff’s Claim
            $mailing_address_service_address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : ''; //POS-104 Template Plaintiff’s Claim
            $small_claims_court_county = '';
            $small_claims_court_street_address = '';
            $small_claims_court_city_state_zipcode = '';
            $small_claims_court_branch = '';
        }

        if (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $person_served_name_and_relationship = ''; 
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';
            $on_behalf = '';
            $served_by_substituted_service_name = ($jobInfo->address_type == 'Business' ? $servee_person_served : $servee_info_text) . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ' ' . $serveeInfo->servee_title : '');
        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::INDIVIDUAL) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED_AGENT == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served_name_and_relationship = $servee_person_served . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = ''; 
            $person_served = 'Yes';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served_name_and_relationship = property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? 'By Serving ' . $serveeInfo->servee_agent . ', Registered Agent' : '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';
            $served_by_substituted_service_name = $servee_info_text . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ' ' . $serveeInfo->servee_title : '');
        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::CORPORATION) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED_AGENT == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served_name_and_relationship = $servee_person_served . (!empty($servee_title) ? ' - ' . $servee_title : '') . (!empty($servee_agent) ? ' For Registered Agent - ' . $servee_agent : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = ''; 
            $person_served = 'Yes';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served_name_and_relationship = property_exists($serveeInfo, 'servee_agent') && !empty($serveeInfo->servee_agent) ? 'By Serving ' . $serveeInfo->servee_agent . ', Registered Agent' : '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::POSTED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ASSOCIATION_OR_PARTNERSHIP) {

            $person_served = '';
            $served_by_substituted_service = 'Yes';
            $served_by_substituted_service_date = $service_date;
            $served_by_substituted_service_time = $service_time;
            $served_by_substituted_service_name = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::TRUST) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 416.70';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” Public Entity c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::TRUST) {

            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 416.70';            
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::AUTHORIZED_PERSON) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::AUTHORIZED_PERSON) {
            
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        }elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::BUSINESS_ORGANIZATION_FORM_UNKNOWN) {

            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ESTATE) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = ''; 
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.10';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::ESTATE) {

            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_ORGANIZATION && $jobInfo->address_type == 'Business') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            elseif ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && ($jobInfo->address_type == 'Business' || $jobInfo->address_type == 'Residence')) {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::FICTITIOUS) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $servee_person_served . '”';
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.10';
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::FICTITIOUS) {

            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $servee_person_served . '”';
            $specify_other_code_of_civil_procedure_other = '';
            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_ORGANIZATION && $jobInfo->address_type == 'Business') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            elseif ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && ($jobInfo->address_type == 'Business' || $jobInfo->address_type == 'Residence')) {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::SOLE_PROPRIETORSHIP) {

            $check_individual = 'Yes';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'CCP § 415.10'; 
            $on_behalf_specify = '';
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::SOLE_PROPRIETORSHIP) {

            $check_individual = 'Yes';
            $on_behalf_specify = '';
            $on_behalf = '';

            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && ($jobInfo->address_type == 'Business' || $jobInfo->address_type == 'Residence')) {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            }

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::PUBLIC_ENTITY) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::PUBLIC_ENTITY) {

            $check_other_code_of_civil_procedure = 'Yes';
            $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
            $on_behalf_specify = 'By serving [' . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '') . '] at the Office of ' . $jobInfo->servee->p_t_serve;
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) {

            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');
            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::JOINT_STOCK_COMPANY_ASSOCIATION) {

            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_ORGANIZATION && $jobInfo->address_type == 'Business') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
            }
            elseif ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && $jobInfo->address_type == 'Residence') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::DEFUNCT_CORPORATION) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::DEFUNCT_CORPORATION) {

            if ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_ORGANIZATION && $jobInfo->address_type == 'Business') {
                $check_other_code_of_civil_procedure = 'Yes';
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(a)';
            }
            elseif ($jobInfo->order->orderLeadParty->type == ModelsParty::TYPE_PERSON && $jobInfo->address_type == 'Residence') {
                $specify_other_code_of_civil_procedure_other = 'Under CCP § 415.20(b)';
                $check_other_code_of_civil_procedure = 'Yes';
            }
            $on_behalf_specify = '“' . $jobInfo->servee->p_t_serve . '” c/o ' 
                . $servee_person_served . (!empty($servee_title) ? ', ' . $servee_title : '');
            $on_behalf = 'Yes';

        } elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::MINOR) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $as_the_person_sued_under_the_fictitious_name = 'Yes';
            $as_the_person_sued_under_the_fictitious_name_specify = '“' . $jobInfo->servee->p_t_serve . '”';                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';
            $on_behalf = '';
            $person_served_name_and_relationship = $servee_person_served . '' . (property_exists($serveeInfo, 'servee_other') && !empty($serveeInfo->servee_other) ? ' & ' . $serveeInfo->servee_other : '');

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010
            && $capacity_slug == Capacity::MINOR) {

            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify =  '“' . $jobInfo->servee->p_t_serve . '”';
            $on_behalf = 'Yes';

        }elseif (MannerOfService::PERSONALLY_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) {

            $served_by_substituted_service_business = '';
            $served_by_substituted_service_home = '';
            $served_by_substituted_service_physical_address_unknown = '';
            $served_by_substituted_service_mailed = '';
            $served_by_substituted_service_mailed_date = '';
            $served_by_substituted_service_mailed_city = '';
            $served_by_substituted_service_mailed_declaration_of_mailing = '';
            $declaration_of_diligence = '';
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $on_behalf_specify = '';            
            $on_behalf = '';

        } elseif (MannerOfService::SUB_SERVED == $manner_of_service->slug 
            && $proof_type_details->slug == ProofType::CA_SUMMONS_POS_010 
            && $capacity_slug == Capacity::OCCUPANT_PREJUDGMENT_CLAIM) {
                
            $check_other_code_of_civil_procedure = '';
            $specify_other_code_of_civil_procedure_other = '';
            $person_served = '';
            $person_served_name_and_relationship = '';
            $declaration_of_diligence = '';
            $on_behalf_specify = $jobInfo->servee->p_t_serve;
            $on_behalf = 'Yes';
            $by_other_means = 'Yes';
            $specify_means_of_service_and_authorizing_code_section = 'by posting and mailing the copies pursuant to C.C.P. 415.45 On: '. $service_date .' At: '.$service_time;
            $served_by_substituted_service_name = $servee_person_served . (property_exists($serveeInfo, 'servee_title') && !empty($serveeInfo->servee_title) ? ', ' . $serveeInfo->servee_title : '');
            $as_occupant = '';
        }

        $servee = $jobInfo->servee;
        $defendant_or_respondent = $plaintiff_or_petitioner = '';

        if ($servee->role_type == 'plaintiff') {
            $plaintiff_or_petitioner = $servee->p_t_serve;
            $defendant_or_respondent = $jobInfo->order->defendantParty->name;
        } elseif ($servee->role_type == 'defendant') {
            $plaintiff_or_petitioner = $jobInfo->order->plaintiffParty->name;
            $defendant_or_respondent = $servee->p_t_serve;            
        } else {
            $plaintiff_or_petitioner = $jobInfo->order->plaintiffParty->name;
            $defendant_or_respondent = $jobInfo->order->defendantParty->name;
        }

        $witness_fees = CustomHelpers::filterOrderFees($jobInfo->job_id, OrderFee::FOR_WITNESS_FEE);
        $public_entity_fees = CustomHelpers::filterOrderFees($jobInfo->job_id, OrderFee::FOR_PUBLIC_ENTITY);
        $server_info = $server_name . ", " . $agency_address . ", " . env("ADMIN_PHONE");
        $server_info_name = $server_name;
        $server_info_address_unit = $agency_address_unit;
        $server_info_city_state_zip = $agency_address_city_state_zip;
        $server_info_phone = env("ADMIN_PHONE");

        $service_fees = OrderFee::where('job_id', $jobInfo->job_id)
        ->where('order_id', $jobInfo->order_id)
        ->where('type', OrderFee::TYPE_SERVICE)
        ->get()
        ->sum(function ($fee) {
            return $fee->amount * $fee->quantity;
        });

        $service_fees = $service_fees > 0 ? $service_fees : '0.00';

        $total_service_fees = $service_fees + $jobInfo->amount;

        $total_service_fees = number_format((float) $total_service_fees, 2, '.', '');

        $date_of_delivery = $executed_order->date
            ? Carbon::createFromFormat('Y-m-d', $executed_order->date)->format('m-d-Y')
            : '';
        
        $time_of_delivery = $executed_order->time
            ? str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], date('h:i A', strtotime($executed_order->time)))
            : '';

        $photo_attachment_date = $date_of_delivery;
        $photo_attachment_time = $time_of_delivery;

        $total_witness_fees = count($witness_fees) ? number_format($witness_fees->sum('amount'), 2, '.', '') : '';

        $total_public_entity_fees = count($public_entity_fees) ? number_format($public_entity_fees->sum('amount'), 2, '.', '') : '';
        
        $hearing_date = !empty($jobInfo->hearing_date) ? \Carbon\Carbon::parse($jobInfo->hearing_date)->format('m-d-Y') : '';
        $hearing_time = !empty($jobInfo->hearing_time) ? \Carbon\Carbon::parse($jobInfo->hearing_time)->format('h:i A') : '';

        $service_by_leaving_with = $person_served_name . (!empty($servee_title) ? ' - ' . $servee_title : '');

        $data = [
            'attorney_name_and_bar' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'attorney_name_bar_number' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'attorney_name' => $attorney_info->name,
            'attorney_name_1' => $attorney_info->name,
            'attorney_name_2' => $attorney_info->name,
            'attorney_client_name' => $attorney_info->name,
            'attorney_info' => $attorney_info->name,
            'attorney_name_and_bar_number' => $attorney_info->name . ', ' . $attorney_info->b_id,
            'bar_number' => $attorney_info->b_id,
            'attorney_bar' => $attorney_info->b_id,
            'attorney_bar_id' => $attorney_info->b_id,
            'attorney_bar_number' => $attorney_info->b_id,
            'attorney_firm' => $attorney_info->firm_name,
            'attorney_firm_name' => $attorney_info->firm_name,
            'firm_name' => $attorney_info->firm_name,
            'attorney_firm_name_1' => $attorney_info->firm_name,
            'attorney_firm_name_2' => $attorney_info->firm_name,
            'attorney_firm_business_name' => $attorney_info->firm_name,
            'attorney_telephone_number' => $attorney_info->phone,
            'attorney_phone_number' => $attorney_info->phone,
            'attorney_phone_number_1' => $attorney_info->phone,
            'attorney_phone_number_2' => $attorney_info->phone,
            'attorney_phone' => $attorney_info->phone,
            'client_phone_number' => $attorney_info->phone,
            'attorney_telephone' => $attorney_info->phone,
            'attorney_fax' => '', //Photo Attachment for Posted Proofs
            'attorney_email' => $attorney_info->email,
            'attorney_address' => $attorney_address,
            'attorney_address_1' => $attorney_address_1,
            'attorney_address_line_1' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'address_line_1' => $attorney_info->street_address,
            'client_address' => $attorney_info->street_address,
            'attorney_address_2' => $attorney_address_2,
            'attorney_address_line_2' => $attorney_info->street_address,
            'address_line_2' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_address_city' => $attorney_info->city,
            'attorney_address_state' => $attorney_state,
            'attorney_address_zip_code' => $attorney_info->zip,
            'client_city_state_zipcode' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code_1' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_city_state_zip_code_2' => $attorney_info->city . ' ' . $attorney_state . ' ' . $attorney_info->zip,
            'attorney_for' => $attorney_for,
            'attorney_for_1' => $attorney_for,
            'attorney_for_name' => $attorney_for,
            'attorney_for_plaintiff_or_defendant' => $attorney_for,
            'attorney_for_which_party' => $attorney_for,
            'attorney_for_which_party_1' => $attorney_for,
            'attorney_for_which_party_2' => $attorney_for,
            'court_street_address' => $jurisdiction->address ? $jurisdiction->address : '', //Summons Personal - Corp Reg Agent Template
            'court_county' => $jurisdiction->county_name,
            'court_county_1' => $jurisdiction->county_name,
            'court_county_2' => $jurisdiction->county_name,
            'court_county_branch' => $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '',
            'county_branch_address_line_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address' => $jurisdiction->address ? $jurisdiction->address : '',
            'court_address_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address_1_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_address_2_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'city_state_zipcode' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'branch_name' => $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '', //POS-SUB-001
            'street_address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-SUB-001
            'mailing_address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-SUB-001
            'superior_court_county' => $jurisdiction->county_name, //POS-SUB-001
            'court_address_1_2' => $jurisdiction->address ? $jurisdiction->address : '', //Bank Levy Proof
            'court_address_2_2' => $jurisdiction->address ? $jurisdiction->address : '', //Bank Levy Proof
            'county_branch_address_line_2' => $jurisdiction->address ? $jurisdiction->address : '', //1011 Sub-Service Proof - Business
            'court_address_2' => $jurisdiction->address ? $jurisdiction->address : '', //Wage Garnishment Proof
            'court_county_branch_full__address' => $jurisdiction->address ? $jurisdiction->address : '', //POS-104 Template Plaintiff’s Claim
            'court_city' => $jurisdiction->city_name, 
            'court_state' => $jurisdiction->state, 
            'state_name' => '', //Notary //Not Necessary right now
            'court_zipcode' => $jurisdiction->zip_code,
            'court_city_state_zip' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_state_and_zip_code_1' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_state_and_zip_code_2' => $jurisdiction->city_name . ' ' . $jurisdiction->state . ' ' . $jurisdiction->zip_code,
            'court_city_zip' => $jurisdiction->city_name . ' ' . $jurisdiction->zip_code,
            'court_branch' => $jurisdiction->jurisdiction ? $jurisdiction->jurisdiction : '',
            'court_name' => $jurisdiction->court_name,
            'short_case_title' => $jobInfo->order->case->case_title,
            'short_title_of_case' => $jobInfo->order->case->case_title,
            'short_title_of_case_1' => $jobInfo->order->case->case_title,
            'short_title_of_case_2' => $jobInfo->order->case->case_title,
            'levy_officer_number' => '', //Wage Garnishment Proof //Manually Fill
            'levy_officer_number_1' => '', //Bank Levy Proof //Manually Fill
            'levy_officer_number_2' => '', //Bank Levy Proof //Manually Fill
            'plaintiff_or_petitioner' => $plaintiff_or_petitioner,
            'plaintiff_or_petitioner_1' => $plaintiff_or_petitioner,
            'plaintiff' => $jobInfo->order->plaintiffParty->name,
            'defendant_or_respondent' => $defendant_or_respondent,
            'defendant_or_respondent_1' => $defendant_or_respondent,
            'defendant' => $jobInfo->order->defendantParty->name,
            'defendant_served_name' => $defendant_served_name, //Bank Levy Proof
            'defendant_address_mailed_to' => $defendant_address_mailed_to, //Bank Levy Proof
            'other_parent_party' => '', //FL-330 Family Law Personal Service 1011 //Not Necessary right now
            'case_hearing_date' => $hearing_date,
            'hearing_date' => $hearing_date,
            'case_hearing_date_1' => $hearing_date,
            'case_hearing_time' => $hearing_time,
            'hearing_time' => $hearing_time,
            'case_hearing_time_1' => $hearing_time,
            'court_dept' => $jobInfo->dept_div,
            'case_dep_or_div' => $jobInfo->dept_div,
            'case_dep_or_div_1' => $jobInfo->dept_div,
            'case_number' => $jobInfo->order->case->case_no,
            'case_number_1' => $jobInfo->order->case->case_no,
            'case_number_2' => $jobInfo->order->case->case_no,
            'acknowledgement_of_receipt' => ($manner_of_service->slug == MannerOfService::MAILING) ? 'Yes' : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_date' => ($manner_of_service->slug == MannerOfService::MAILING) ? (property_exists($serveeInfo, 'servee_mailing_date') ? \Carbon\Carbon::parse($serveeInfo->servee_mailing_date)->format('m-d-Y') : '') : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_city' => ($manner_of_service->slug == MannerOfService::MAILING) ? (property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '') : '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'acknowledgement_of_receipt_two_copies_of_return_envelope' => '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'california_with_return_receipt' => '', //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'by_other_means' => $by_other_means, //Summons Personal - Corp Reg Agent Template //Not necessary right now
            'specify_means_of_service_and_authorizing_code_section' => $specify_means_of_service_and_authorizing_code_section, //Summons Personal - Corp Reg Agent Template
            'specify_means_of_service_and_authorizing_code_section_1' => $specify_means_of_service_and_authorizing_code_section, //Summons Sub-Served -Unnamed Occupants Home
            'specify_means_of_service_and_authorizing_code_section_2' => $specify_means_of_service_and_authorizing_code_section, //Summons Sub-Served -Unnamed Occupants Home
            'additional_page_describing_service_attached' => '', //Summons Personal - Corp Reg Agent Template
            'as_an_individual_defendant' => $check_individual, //Summons Personal - Corp Reg Agent Template
            'as_the_person_sued_under_the_fictitious_name' => $as_the_person_sued_under_the_fictitious_name, //Summons Personal - Corp Reg Agent Template
            'as_the_person_sued_under_the_fictitious_name_specify' => $as_the_person_sued_under_the_fictitious_name_specify, //Summons Personal - Corp Reg Agent Template
            'as_occupant' => $as_occupant, //Summons Personal - Corp Reg Agent Template
            'on_behalf' => $on_behalf, //Summons Personal - Corp Reg Agent Template
            'on_behalf_specify' => $on_behalf_specify, //Summons Personal - Corp Reg Agent Template
            'check_corporation' => $check_corporation, //Summons Personal - Corp Reg Agent Template
            'check_business_organization_form_unknown' => $check_business_organization_form_unknown, //Summons Personal - Corp Reg Agent Template
            'check_defunct_corporation' => $check_defunct_corporation, //Summons Personal - Corp Reg Agent Template
            'check_minor' => $check_minor, //Summons Personal - Corp Reg Agent Template
            'check_joint_stock_company_association' => $check_joint_stock_company_association, //Summons Personal - Corp Reg Agent Template
            'check_llc_association_or_partnership' => $check_llc_association_or_partnership, //Summons Personal - Corp Reg Agent Template
            'check_authorized_person' => $check_authorized_person, //Federal Summons in CA Use the POS-010 Summons
            'check_public_entity' => $check_public_entity, //Federal Summons in CA Use the POS-010 Summons
            'check_occupant' => $check_occupant, //Federal Summons in CA Use the POS-010 Summons
            'check_other_code_of_civil_procedure' => $check_other_code_of_civil_procedure, //Summons Personal - Corp Reg Agent Template
            'specify_other_code_of_civil_procedure_other' => $specify_other_code_of_civil_procedure_other, //Summons Personal - Corp Reg Agent Template
            'check_ward_of_conservatee' => '', //Summons Sub-Served - Corp Business
            'ref_no_or_file_no' => $jobInfo->order->b_code,
            'ref_or_file_number' => $jobInfo->order->b_code,
            'ref_or_file_number_1' => $jobInfo->order->b_code,
            'ref_or_file_number_2' => $jobInfo->order->b_code,
            'mailed_date' => $servee_mailing_date ? \Carbon\Carbon::parse($servee_mailing_date)->format('m-d-Y') : '', //Bank Levy Proof
            'document_served' => $mailed_documents, //Bank Levy Proof
            'served_copy_others_specify' => '', //Federal Summons in CA Use the POS-010 Summons
            'subject_name' => $party_served_name, //Photo Attachment for Posted Proofs
            'date_of_mailing' => property_exists($serveeInfo, 'servee_mailing_date') ? \Carbon\Carbon::parse($serveeInfo->servee_mailing_date)->format('m-d-Y') : '',
            'mailing_date' => $mailing_date,
            'mailed_documents' => $mailed_documents, //Certified Mailing Proof “No” Return Receipt Requested
            'mailed_from_city' => property_exists($serveeInfo, 'servee_mailing_city') ? $serveeInfo->servee_mailing_city : '',
            'city_mailed_from' => $servee_mailing_city,
            'mailing_city' => $mailing_city,
            'mailed_to_name' => $party_served_name,
            'mailed_to_address' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //Certified Mailing Proof “No” Return Receipt Requested
            'court_mailing_address' => $jurisdiction->address ? $jurisdiction->address : '', //Federal Summons in CA Use the POS-010 Summons
            'mailing_address_service_address' => $mailing_address_service_address, //POS-104 Template Plaintiff’s Claim
            'personal_serve_attempt_date' => \Carbon\Carbon::parse($executedStatuses->first()->date)->format('m-d-Y'),
            'personal_serve_attempt_time' => \Carbon\Carbon::parse($executedStatuses->first()->time)->format('h:i A'), //Sub-Served Rent Notice Proof
            'serve_the_subject_with' => $serve_the_subject_with,//Summons OTP Posting
            'photo_attachment_name' => 'Service Completion Photo',//Photo Attachment for Posted Proofs
            'photo_attachment_date' => $photo_attachment_date,//Photo Attachment for Posted Proofs
            'photo_attachment_time' => $photo_attachment_time,//Photo Attachment for Posted Proofs
            'service_date' => $service_date,
            'service_date_1' => $service_date_1,
            'service_date_2' => $service_date_2,
            'service_date_3' => $service_date,
            'service_time' => $service_time,
            'service_time_1' => $service_time_1,
            'service_time_2' => $service_time_2,
            'service_time_3' => $service_time,
            'service_time_am_1' => $service_time_am_1,
            'service_time_am_2' => $service_time_am_2,
            'service_time_pm_1' => $service_time_pm_1,
            'service_time_pm_2' => $service_time_pm_2,
            'sub_served_name_and_title' => $sub_served_name_and_title, //Wage Garnishment Proof
            'party_served_name' => $party_served_name, //Summons Personal - Corp Reg Agent Template 
            'party_served_name_2' => $jobInfo->servee->p_t_serve, //Generic Affidavit of Service with Notary Seal Section
            'service_by_leaving_with' => $service_by_leaving_with, //Sub-Served Rent Notice Proof
            'servee_name' => $servee_person_served,
            'served_yes' => '', //FEDERAL AO 88A Subpoena
            'served_yes_1' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_yes_2' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_yes_3' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'left_with_the_summons' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_on' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_organization' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'served_no' => '', //FEDERAL AO 88A Subpoena
            'not_served_reason' => '', //FEDERAL AO 88A Subpoena
            'not_served' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'not_served_other' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'not_served_other_reason' => '', //Federal Summons AO440  (NATIONWIDE NON-CA)
            'paid_amount' => $total_witness_fees, //FEDERAL AO 88A Subpoena
            'travel_cost' => '', //FEDERAL AO 88A Subpoena
            'service_address' => $service_address,
            'service_address_1' => $service_address_1,
            'service_address_2' => $service_address_2,
            'service_address_city_1' => $service_address_city_1,
            'service_address_city_2' => $service_address_city_2,
            'service_address_state_1' => $service_address_state_1,
            'service_address_state_2' => $service_address_state_2,
            'service_address_zip_code_1' => $service_address_zip_code_1,
            'service_address_zip_code_2' => $service_address_zip_code_2,
            'service_state' => $jobInfo->state_details->code, //Generic Affidavit of Service with Notary Seal Section
            'sex_gender' => property_exists($serveeInfo, 'servee_gender') ? $serveeInfo->servee_gender : '', //Generic Affidavit of Service with Notary Seal Section
            'race_or_color_of_skin' => property_exists($serveeInfo, 'servee_race') ? $serveeInfo->servee_race : '', //Generic Affidavit of Service with Notary Seal Section
            'hair_color' => property_exists($serveeInfo, 'servee_hair') ? $serveeInfo->servee_hair : '', //Generic Affidavit of Service with Notary Seal Section
            'age' => property_exists($serveeInfo, 'servee_age') ? $serveeInfo->servee_age : '', //Generic Affidavit of Service with Notary Seal Section
            'weight' => property_exists($serveeInfo, 'servee_weight') ? $serveeInfo->servee_weight : '', //Generic Affidavit of Service with Notary Seal Section
            'height' => property_exists($serveeInfo, 'servee_height') ? $serveeInfo->servee_height : '', //Generic Affidavit of Service with Notary Seal Section
            'served_on_date' => property_exists($serveeInfo, 'servee_mailing_date') ? $serveeInfo->servee_mailing_date : '', //Bank Levy Proof
            'served_at_time' => $executedStatuses->first()->time, //Bank Levy Proof
            'servee_address' => $jobInfo->address,
            'tenant_address' => $jobInfo->address,
            'person_to_serve' => $jobInfo->servee->p_t_serve,
            'person_served' => $person_served, //Federal Summons in CA Use the POS-010 Summons
            'person_served_name' => $person_served_name, //Generic Affidavit of Service with Notary Seal Section
            'person_served_name_and_description' => $person_served_name_and_description,//POS-104 Template Plaintiff’s Claim
            'person_served_relationship' => property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '',//1011 Sub-Service Proof - Business
            'person_served_name_and_relationship' => $person_served_name_and_relationship, //Summons Personal - Corp Reg Agent Template
            'address_served' => property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '', //POS-SUB-001
            'date_of_delivery' => $date_of_delivery, //POS-SUB-001
            'time_of_delivery' => $time_of_delivery, //POS-SUB-001
            'was_paid' => count($witness_fees) ? 'Yes' : '', //POS-SUB-001
            'was_not_paid' => !count($witness_fees) ? 'Yes' : '', //POS-SUB-001
            'witness_public_entity' => count($public_entity_fees) ? 'Yes' : '', //POS-SUB-001
            'public_entity_amount' => $total_public_entity_fees, //POS-SUB-001
            'not_ca_registered' => $checkbox_for_not_registered_server, //POS-SUB-001
            'ca_registered' => $checkbox_for_registered_server, //POS-SUB-001
            'employee_registered_ca_server' => $checkbox_for_employee_registered_ca_server, //POS-SUB-001
            'registered_professional_photocopier' => '', //POS-SUB-001
            'server_info' => $server_info, //POS-SUB-001
            'server_info_name' => $server_info_name, //POS-SUB-001
            'server_info_address_unit' => $server_info_address_unit, //POS-SUB-001
            'server_info_city_state_zip' => $server_info_city_state_zip, //POS-SUB-001
            'server_info_phone' => $server_info_phone, //POS-SUB-001
            'declare_under_penalty_of_perjury' => 'Yes', //POS-SUB-001
            'declare_ca_sheriff' => '', //POS-SUB-001
            'person_who_served' => $server_name,
            'person_who_served_name' => $server_name,
            'person_who_served_name_1' => $server_name,
            'person_who_served_name_2' => $server_name,
            'person_who_mailed_name' => $person_who_mailed_name,
            'mailed_by_person_who_served' => $mailed_by_person_who_served,
            'mailed_by_business' => '',//POS-104 Template Plaintiff’s Claim
            'mailed_by_staff' => $mailed_by_staff,//POS-104 Template Plaintiff’s Claim
            'served_by_personal_service' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? 'Yes' : '', //Summons Personal - Corp Reg Agent Template
            'served_by_personal_service_date' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? $service_date : '', //Summons Personal - Corp Reg Agent Template
            'served_by_personal_service_time' => in_array($manner_of_service->slug, [MannerOfService::PERSONALLY_SERVED, MannerOfService::PERSONALLY_SERVED_AGENT]) ? $service_time : '', //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service' => $served_by_substituted_service, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_date' => $served_by_substituted_service_date, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_time' => $served_by_substituted_service_time, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_name' => $served_by_substituted_service_name, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_business' => $served_by_substituted_service_business, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_home' => $served_by_substituted_service_home, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_physical_address_unknown' => $served_by_substituted_service_physical_address_unknown, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed' => $served_by_substituted_service_mailed, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_date' => !empty($served_by_substituted_service_mailed_date) ? \Carbon\Carbon::parse($served_by_substituted_service_mailed_date)->format('m-d-Y') : '', //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_city' => $served_by_substituted_service_mailed_city, //Summons Personal - Corp Reg Agent Template
            'served_by_substituted_service_mailed_declaration_of_mailing' => $served_by_substituted_service_mailed_declaration_of_mailing, //Summons Personal - Corp Reg Agent Template
            'declaration_of_diligence' => $declaration_of_diligence, //Summons Personal - Corp Reg Agent Template
            'residence_service_address' => $residence_service_address,//POS-104 Template Plaintiff’s Claim
            'business_service_address' => $business_service_address,//POS-104 Template Plaintiff’s Claim
            'agency_name' => $server_agency_name, //Declaration of Non-Service
            'registered_agent_name' => $registered_agent_name,//POS-104 Template Plaintiff’s Claim
            'registered_agent_title' => $registered_agent_title,
            'agency_address' => $agency_address,
            'agency_address_1' => $agency_address,
            'agency_phone_number' => $agency_phone_number, //Declaration of Non-Service
            'agency_phone_number_1' => $server_agency_phone, //Declaration of Non-Service
            'agency_phone_number_2' => $server_agency_phone, //Declaration of Non-Service
            'agency_address_city' => $server_agency_address_city, //POS-104 Template Plaintiff’s Claim
            'agency_address_state' => $server_agency_address_state, //POS-104 Template Plaintiff’s Claim
            'agency_address_zip_code' => $server_agency_address_zip_code, //POS-104 Template Plaintiff’s Claim
            'sc_100_plaintiff_claim_checkbox' => $sc_100_plaintiff_claim_checkbox, //POS-104 Template Plaintiff’s Claim
            "sc_120_defendant's_claim_checkbox" => $sc_120_defendants_claim_checkbox, //POS-104 Template Plaintiff’s Claim
            'order_for_examination_checkbox' => $order_for_examination_checkbox, //POS-104 Template Plaintiff’s Claim
            'sc_134_checkbox' => $sc_134_checkbox, //POS-104 Template Plaintiff’s Claim
            'at_138_or_ej_125_checkbox' => $at_138_or_ej_125_checkbox, //POS-104 Template Plaintiff’s Claim
            'other_served_checkbox' => $other_served_checkbox, //POS-104 Template Plaintiff’s Claim
            'service_fee' => $total_service_fees, //Declaration of Non-Service
            'service_fees' => $total_service_fees, //Declaration of Non-Service
            'service_fees_1' => $total_service_fees, //Declaration of Non-Service
            'service_fees_2' => $total_service_fees, //Declaration of Non-Service
            'services_fee' => '', //FEDERAL AO 88A Subpoena
            'services_fee_total' => '', //FEDERAL AO 88A Subpoena
            'current_date' => Carbon::createFromFormat('Y-m-d', $executed_order->date)->format('m-d-Y'), //FEDERAL AO 88A Subpoena
            'server_title' => $server_name,
            'server_title_1' => $server_name,
            'server_role' => $server_role, //Declaration of Non-Service
            'server_name' => $server_name,
            'subscribed_and_sworn_date' => '', //Generic Affidavit of Service with Notary Seal Section
            'notary_public_signature' => '', //Generic Affidavit of Service with Notary Seal Section
            'notary_permission_expiration_date' => '', //Generic Affidavit of Service with Notary Seal Section
            'company_name_address_city_state_zipcode_phone' => '', //FEDERAL AO 88A Subpoena
            'additional_details' => '', //FEDERAL AO 88A Subpoena
            'penalty_of_perjury_declaration' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_not_registered_server' => $i_am_checkbox_for_not_registered_server,
            'not_registered_california_process_server' => $checkbox_for_not_registered_server,
            'checkbox_for_exempt_from_registration' => $i_am_checkbox_for_exempt_from_registration,
            'exempt_from_registration' => $checkbox_for_exempt_from_registration,
            'checkbox_for_registered_server' => $i_am_checkbox_for_registered_server,
            'check_if_Reg_ca_process_server' => $checkbox_for_registered_server,
            'registered_california_process_server' => $checkbox_for_registered_server,
            'checkbox_for_registered_server_owner' => $i_am_checkbox_for_registered_server_owner,
            'registered_california_process_server_owner' => $checkbox_for_registered_server_owner,
            'checkbox_for_registered_server_employee' => $i_am_checkbox_for_registered_server_employee,
            'registered_california_process_server_employee' => $checkbox_for_registered_server_employee,
            'checkbox_for_california_sheriff_or_marshal' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_california_sheriff_or_marshal_2' => '',//FL-330 Family Law Personal Service 1011
            'checkbox_for_registered_server_independent_contractor' => $i_am_checkbox_for_registered_server_independent_contractor,
            'registered_california_process_server_independent' => $checkbox_for_registered_server_independent_contractor,
            'check_if_independent_contractor' => $checkbox_for_registered_server_independent_contractor,
            'person_who_served_address' => $server_address_street_1 . ', ' . $server_address_city . ', ' . $server_address_state . ', ' . $server_address_zip_code,
            'person_who_served_phone_number' => $server_phone,
            'check_reg_number' => $server_registration_no ? 'Yes' : '',
            'registered_california_process_server_registration_number' => $registered_california_process_server_registration_number,
            'registration_number' => $server_registration_no,
            'registration_number_1' => $server_registration_no,
            'registration_number_2' => $server_registration_no,
            'check_reg_county' => $server_register_county ? 'Yes' : '',
            'registered_california_process_server_county' => $registered_california_process_server_county,
            'registration_county' => $server_register_county_name,
            'registration_county_1' => $server_register_county_name,
            'registration_county_2' => $server_register_county_name,
            'server_signature' => $server_name,
            'server_signature_name' => $server_name,
            'server_signature_name_1' => $server_name,
            'server_signature_name_2' => $server_name,
            'signature_name' => $server_name,
            'server_signature_date' => date('m-d-Y'),
            'server_signature_date_1' => date('m-d-Y'),
            'server_signature_date_2' => date('m-d-Y'),
            'signature_date' => date('m-d-Y'),
            'server_signature_time' => '', //FL-330 Family Law Personal Service 1011
            'attachment_a_document' => '',//Attachment A for Large Document Sets
            'service_documents' => $mailed_documents,//Declaration of Diligence needs to show when NEW BUTTON is clicked
            'documents' => $mailed_documents,  //POS-SUB-001
            'service_document_name' => $mailed_documents, //Bank Levy Proof
            'date_received' => $jobInfo->created_at->format('m-d-Y'), //FEDERAL AO 88A Subpoena
            'invoice_number' => $jobInfo->order_number,
            'invoice_number_1' => $jobInfo->order_number,
            'invoice_number_2' => $jobInfo->order_number,
            'small_claims_court_county' => $small_claims_court_county,
            'small_claims_court_branch' => $small_claims_court_branch,
            'small_claims_court_street_address' => $small_claims_court_street_address,
            'small_claims_court_city_state_zipcode' => $small_claims_court_city_state_zipcode,
            'person_left_with' => $person_left_with,
            'served_agent_tenant_details' => $served_agent_tenant_details,
            'photo_attachment_firm_name' => env('PHOTO_ATTACHMENT_FIRM_NAME')
        ];

        $attempt_count = $pendingAttempt + 1;
        $pending_orders_count = count($pending_orders);

        for ($i = 1; $i <= $attempt_count; $i++) {
            $pending_order_exists = $pending_orders_count >= $i;
            $is_executed_order = isset($executed_order) && ($pending_orders_count == $i - 1);

            $data["attempt_date_{$i}"] = $pending_order_exists
                ? Carbon::parse($pending_orders[$i - 1]->date)->format('m-d-Y')
                : ($is_executed_order ? Carbon::parse($executed_order->date)->format('m-d-Y') : '');

            $data["attempt_time_{$i}"] = $pending_order_exists
                ? str_replace(['am', 'pm'], ['a.m.', 'p.m.'], Carbon::createFromFormat('H:i:s', $pending_orders[$i - 1]->time)->format('h:i a'))
                : ($is_executed_order ? str_replace(['am', 'pm'], ['a.m.', 'p.m.'], Carbon::createFromFormat('H:i:s', $executed_order->time)->format('h:i a')) : '');

            $data["attempt_address_{$i}"] = $pending_order_exists
                ? $pending_orders[$i - 1]->address
                : ($is_executed_order ? $executed_order->address : '');

            $data["attempt_{$i}"] = $pending_order_exists
                ? $pending_orders[$i - 1]->status_name
                : ($is_executed_order ? $executed_order->status_name : '');
        }


        $posRecords = PosInformation::where('order_id', $jobInfo->order->id)
            ->where('order_job_status_id', $jobInfo->id)->with('documents')->get();

        if ($posRecords->isNotEmpty()) {
            foreach ($posRecords as $pos) {
                // Delete associated document files from S3
                if ($pos->documents && isset($pos->documents->document)) {
                    $filePath = 'apmaas/' . $pos->documents->document; // Adjust path as needed
                    if (Storage::disk('s3')->exists($filePath)) {
                        Storage::disk('s3')->delete($filePath);
                    }
                }

                // Delete associated document records
                $pos->documents()->delete();
            }

            // Delete the POS records
            PosInformation::where('order_id', $jobInfo->order->id)
                ->where('order_job_status_id', $jobInfo->id)
                ->delete();
        }
        $photo_attachment_pos = [];
        
        $photo_attachment_pos = [];
        foreach ($processServingForms as $servingForm) {
            DB::transaction(function () use ($servingForm, $jobInfo, $data, $order, $executedStatuses, $serveeInfo, &$photo_attachment_pos, $jurisdiction, $capacity, $servee_type,
                $server_name, $server_agency_phone, $checkbox_for_not_registered_server, $checkbox_for_exempt_from_registration, $checkbox_for_registered_server,
                $checkbox_for_registered_server_owner, $checkbox_for_registered_server_employee, $checkbox_for_registered_server_independent_contractor, 
                $server_registration_no, $server_register_county_name,$servee_status_by,$servee_status_by_type) {
                // Create and save the POS information first to get its ID
                $posInformation = new PosInformation();
                $posInformation->order_job_status_id = $jobInfo->id;
                $posInformation->order_id = $jobInfo->order->id;
                $posInformation->servee_name = property_exists($serveeInfo, 'servee_person_served') ? $serveeInfo->servee_person_served : '';
                $posInformation->servee_type = $servee_type;
                $posInformation->address = property_exists($serveeInfo, 'servee_address') ? $serveeInfo->servee_address : '';
                $posInformation->user_id = !empty($servee_status_by) ? $servee_status_by : $jobInfo->server_id;
                $posInformation->user_role = !empty($servee_status_by_type) ? $servee_status_by_type : $jobInfo->server_role;
                $posInformation->proof_type_id = $jobInfo->proof_type_id;
                $posInformation->pos_name =  $servingForm->form_name. ' - '. $capacity->name;
                $posInformation->capacity_id =  $jobInfo->proofType->slug != ProofType::NOTICE_3_30_DAY ? $capacity->id : null;
                $posInformation->manner_of_service_id = $jobInfo->serve_id;
                $posInformation->jurisdiction = $jobInfo->proofType->slug != ProofType::NOTICE_3_30_DAY ? ($jurisdiction ? $jurisdiction->jurisdiction : '') : null;
                $posInformation->address_type = $jobInfo->proofType->slug != ProofType::NOTICE_3_30_DAY ? $jobInfo->address_type : null;
                $posInformation->pos_form_id = $servingForm->id;
                $posInformation->save();
            
                // Now generate the filename using the ID of the saved POS information
                $s3FileName = $jobInfo->order_number . '_' . $posInformation->id . '_pos.pdf';
            
                // Process the PDF
                if ($servingForm->mailing != '1' && $servingForm->certified_mailing != '1') {
                    $data['person_who_mailed_name'] = $server_name;
                    $data['agency_phone_number'] = $server_agency_phone;
                    $data['checkbox_for_not_registered_server'] = $checkbox_for_not_registered_server;
                    $data['checkbox_for_exempt_from_registration'] = $checkbox_for_exempt_from_registration;
                    $data['checkbox_for_registered_server'] = $checkbox_for_registered_server;
                    $data['checkbox_for_registered_server_owner'] = $checkbox_for_registered_server_owner;
                    $data['checkbox_for_registered_server_employee'] = $checkbox_for_registered_server_employee;
                    $data['checkbox_for_registered_server_independent_contractor'] = $checkbox_for_registered_server_independent_contractor;
                    $data['registered_california_process_server_registration_number'] = $server_registration_no;
                    $data['registered_california_process_server_county'] = $server_register_county_name;
                }

                $this->fillProcessServingPdf($servingForm, $data, $s3FileName);
            
                // Save the document with the generated filename
                $document = new Document();
                $document->order_id = $order->id;
                $document->case_no = $jobInfo->order->case->case_no;
                $document->type = ProcessServerStatus::PERSONALLY_SERVED;
                $document->pos = true;
                $document->s_no = $jobInfo->servee->id;
                $document->d_title = $executedStatuses->first()->status->name;
                $document->document = $s3FileName; // Use the generated filename
                $document->save();
            
                // Update the POS information with the document ID
                $posInformation->document_id = $document->id;
                $posInformation->save();

                if($servingForm->photo_attachment == 1 && $servingForm->status == 1){
                    $photo_attachment_pos[] = $posInformation->id;
                }
            });
        }   

        return response()->json([
            'status' => true,
            'message' => 'Matching forms retrieved successfully',
            'processServingForms' => $processServingForms,
            'order' => $jobInfo,
            'photo_attachment_pos' => $photo_attachment_pos
        ]);
    }

    public function updatePosOrder(Request $request)
    {
        $orderIds = $request->order; // Array of IDs in new order

        foreach ($orderIds as $index => $id) {
            // Update the `order` column with the new index
            PosInformation::where('id', $id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Order updated successfully']);
    }

    public function deletePos(Request $request)
    {

        $posId = $request->pos_id; // Array of IDs in new order
        
        // Find the POS entry with its associated documents
        $pos = PosInformation::where('id', $posId)->with('documents')->first();
        
        if ($pos) {
            // Delete the document file from AWS S3
            if ($pos->documents && isset($pos->documents->document)) {
                $filePath = 'apmaas/' . $pos->documents->document; // Adjust path as needed
                if (Storage::disk('s3')->exists($filePath)) {
                    Storage::disk('s3')->delete($filePath);
                }
            }
        
            // Delete the related document from the database
            $pos->documents()->delete();
        
            // Delete the POS record from the database
            $pos->delete();
        
            return response()->json(['message' => 'POS and related document deleted successfully']);
        }
        
        return response()->json(['message' => 'POS not found'], 404);
    }

    public function deleteMultiplePos(Request $request)
    {
        $proofIds = $request->input('proof_ids');

        if (!empty($proofIds)) {
            // Fetch all POS records along with their documents
            $posRecords = PosInformation::whereIn('id', $proofIds)->with('documents')->get();

            if ($posRecords->isNotEmpty()) {
                foreach ($posRecords as $pos) {
                    // Delete associated document files from S3
                    if ($pos->documents && isset($pos->documents->document)) {
                        $filePath = 'apmaas/' . $pos->documents->document; // Adjust path as needed
                        if (Storage::disk('s3')->exists($filePath)) {
                            Storage::disk('s3')->delete($filePath);
                        }
                    }

                    // Delete associated document records
                    $pos->documents()->delete();
                }

                // Delete the POS records
                PosInformation::whereIn('id', $proofIds)->delete();

                return response()->json(['message' => 'Selected proofs and their documents deleted successfully.']);
            }

            return response()->json(['message' => 'No valid proofs found.'], 404);
        }

        return response()->json(['message' => 'No proofs selected.'], 400);
    }

    public function updatePosDocument(Request $request)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf', // Adjust mime types as needed
        ]);

        // Get the uploaded document
        $uploadedDocument = $request->file('document');
        $uploadedDocumentName = $uploadedDocument->getClientOriginalName();

        // Find the record by pos_id
        $posInformation = PosInformation::where('id', $request->pos_id)->with('documents')->first();

        if (!$posInformation) {
            return response()->json([
                'status' => false,
                'message' => 'POS ID not found.',
            ], 404);
        }

        // Check if document names are the same
        if ($posInformation->documents->document === $uploadedDocumentName) {
            
            $file = $request->file('document');
            $fileName = $posInformation->documents->document;

            Storage::disk('s3')->put( 'apmaas/' . $fileName, file_get_contents($file), 'public');

            $posInformation->status = 1;
            $posInformation->save();

            return response()->json([
                'status' => true,
                'message' => 'Document updated successfully.',
            ]);
        } else {
            // Document names are not the same
            return response()->json([
                'status' => false,
                'message' => 'Uploaded document name does not match the existing document name.',
            ], 404);
        }
    }

    public function getPdfImageLocalPath(Request $request)
    {
        $pos_id = $request->pos_id;

        // Fetch related data
        $posInformation = PosInformation::findOrFail($pos_id);
        $orderJobStatus = OrderJobsStatus::findOrFail($posInformation->order_job_status_id);
        $document = Document::findOrFail($posInformation->document_id);
        
        if ($orderJobStatus->server_role == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $processServer = ProcessServer::findOrFail($orderJobStatus->server_id);
            $signature = $processServer->signature;
        } else {
            $processServer = admin::findOrFail($orderJobStatus->server_id);
            $signature = $processServer->adminInfo->signature_image;
        }
        
        $processServingForm = ProcessServingForm::findOrFail($posInformation->pos_form_id);

        // File paths
        $originalPdfPath = 'apmaas/' . $document->document;
        $signatureImagePath = 'apmaas/' . $signature;
        $localPdfPath = public_path('uploads/updated_' . $document->document);
        $localSignaturePath = public_path('uploads/signature_' . $signature);

        // Retrieve content from S3
        $pdfContent = Storage::disk('s3')->get($originalPdfPath);
        $imageContent = Storage::disk('s3')->get($signatureImagePath);

        // Save the PDF and image locally temporarily
        file_put_contents($localPdfPath, $pdfContent);
        file_put_contents($localSignaturePath, $imageContent);

        // Generate local URLs
        $localPdfUrl = url('uploads/updated_' . $document->document);
        $localSignatureUrl = url('uploads/signature_' . $signature);

        // Return JSON response
        return response()->json([
            'status' => true,
            'message' => 'Local URLs fetched successfully',
            'doc_url' => $localPdfUrl,
            'signature_doc_url' => $localSignatureUrl,
            'x' => $processServingForm->x_axis,
            'y' => $processServingForm->y_axis,
            'x_axis_page_2' => $processServingForm->x_axis_page_2,
            'y_axis_page_2' => $processServingForm->y_axis_page_2,
            'signatureHeight' => $processServingForm->signature_height,
            'signatureWidth' => $processServingForm->signature_width,
        ], 200);

    }

    public function updatePosServerSignature(Request $request)
    {
        // Validate the file
        $request->validate([
            'file' => 'required|file|mimes:pdf|max:20480', // Max size 20MB
        ]);
        
        // Get the file
        $uploadedFile = $request->file('file');
        
        // Define the path to save the file
        $filePath = public_path('uploads/updated_' . $request->docName);
        
        // Ensure the directory exists
        if (!file_exists(public_path('uploads'))) {
            mkdir(public_path('uploads'), 0755, true);
        }
        
        // Move the uploaded file to the desired location
        $uploadedFile->move(public_path('uploads'), 'updated_with_signature.pdf');

        $pos_id = $request->pos_id;
        // Fetch related data
        $posInformation = PosInformation::findOrFail($pos_id);
        $orderJobStatus = OrderJobsStatus::findOrFail($posInformation->order_job_status_id);
        $document = Document::findOrFail($posInformation->document_id);

        if ($orderJobStatus->server_role == OrderStatus::STATUS_BY_TYPE_SERVER) {
            $processServer = ProcessServer::findOrFail($orderJobStatus->server_id);
            $signature = $processServer->signature;
        } else {
            $processServer = admin::findOrFail($orderJobStatus->server_id);
            $signature = $processServer->adminInfo->signature_image;
        }

        $localPdfPath = public_path('uploads/updated_' . $document->document);
        $localSignaturePath = public_path('uploads/signature_' . $signature);
        $outputPdfPath = public_path('uploads/updated_with_signature.pdf');

        $posInformation->status = 1;
        $posInformation->save();

        Storage::disk('s3')->put('apmaas/' . $document->document, file_get_contents($outputPdfPath));

        unlink($localPdfPath);
        unlink($localSignaturePath);
        unlink($outputPdfPath);
        
        // Return the response with the public path
        return response()->json([
            'message' => 'PDF saved successfully',
        ]);

    }

    public function getServeeImageLocalPath(Request $request)
    {
        $pos_id = $request->pos_id;

        // Fetch related data
        $posInformation = PosInformation::findOrFail($pos_id);
        $orderJobStatus = OrderJobsStatus::findOrFail($posInformation->order_job_status_id);
        $document = Document::findOrFail($posInformation->document_id);
        $processServingForm = ProcessServingForm::findOrFail($posInformation->pos_form_id);
        $servee_info = json_decode($orderJobStatus->servee_info);

        if (!isset($servee_info->servee_image)) {
            // Return JSON response
            return response()->json([
                'status' => false,
                'message' => 'No Servee image found',
            ]);
        }

        // File paths
        $originalPdfPath = 'apmaas/' . $document->document;
        $serveeImagePath = 'apmaas/' . (isset($servee_info->servee_image) ? $servee_info->servee_image : '');
        $localPdfPath = public_path('uploads/updated_' . $document->document);
        $localImagePath = public_path('uploads/servee_photo_' . (isset($servee_info->servee_image) ? $servee_info->servee_image : ''));

        // Retrieve content from S3
        $pdfContent = Storage::disk('s3')->get($originalPdfPath);
        $imageContent = Storage::disk('s3')->get($serveeImagePath);

        // Save the PDF and image locally temporarily
        file_put_contents($localPdfPath, $pdfContent);
        file_put_contents($localImagePath, $imageContent);


        $localPdfUrl = url('uploads/updated_' . $document->document);
        $localPhotoUrl = url('uploads/servee_photo_' . (isset($servee_info->servee_image) ? $servee_info->servee_image : ''));

        // Return JSON response
        return response()->json([
            'status' => true,
            'message' => 'Local URLs fetched successfully',
            'doc_url' => $localPdfUrl,
            'photo_url' => $localPhotoUrl,
            'x' => $processServingForm->photo_attachment_x_axis,
            'y' => $processServingForm->photo_attachment_y_axis,
            'photoHeight' => $processServingForm->photo_attachment_height,
            'photoWidth' => $processServingForm->photo_attachment_width,
        ], 200);

    }

    public function updatePosServerPhoto(Request $request){
        // Validate the file
        $request->validate([
            'file' => 'required|file|max:20480', // Max size 20MB
        ]);
        
        // Get the file
        $uploadedFile = $request->file('file');
        
        // Define the path to save the file
        $filePath = public_path('uploads/servee_photo_' . $request->docName);
        
        // Ensure the directory exists
        if (!file_exists(public_path('uploads'))) {
            mkdir(public_path('uploads'), 0755, true);
        }
        
        // Move the uploaded file to the desired location
        $uploadedFile->move(public_path('uploads'), 'updated_with_servee_photo.pdf');

        $pos_id = $request->pos_id;
        // Fetch related data
        $posInformation = PosInformation::findOrFail($pos_id);
        $orderJobStatus = OrderJobsStatus::findOrFail($posInformation->order_job_status_id);
        $document = Document::findOrFail($posInformation->document_id);
        $servee_info = json_decode($orderJobStatus->servee_info);

        $localPdfPath = public_path('uploads/updated_' . $document->document);
        $serveeImage = isset($servee_info->servee_image) ? $servee_info->servee_image : '';
        $localSignaturePath = public_path('uploads/servee_photo_' . $serveeImage);
        $outputPdfPath = public_path('uploads/updated_with_servee_photo.pdf');

        Storage::disk('s3')->put('apmaas/' . $document->document, file_get_contents($outputPdfPath));

        unlink($localPdfPath);
        unlink($localSignaturePath);
        unlink($outputPdfPath);
        
        // Return the response with the public path
        return response()->json([
            'message' => 'PDF saved successfully',
        ]);
    }

    // For subpoena update server photo
    public function updateSubpoenaPosServerPhoto(Request $request)
    {
        // Validate the file
        $request->validate([
            'file' => 'required|file|max:20480', // Max size 20MB
        ]);
        
        // Get the file
        $uploadedFile = $request->file('file');
        
        // Define the path to save the file
        $filePath = public_path('uploads/servee_photo_' . $request->docName);
        
        // Ensure the directory exists
        if (!file_exists(public_path('uploads'))) {
            mkdir(public_path('uploads'), 0755, true);
        }
        
        // Move the uploaded file to the desired location
        $uploadedFile->move(public_path('uploads'), 'updated_with_servee_photo.pdf');

        $pos_id = $request->pos_id;
        // Fetch related data
        $posInformation = PosInformation::findOrFail($pos_id);
        $orderJobStatus = OrderJobsStatus::findOrFail($posInformation->order_job_status_id);
        $document = Document::findOrFail($posInformation->document_id);
        $servee_info = json_decode($orderJobStatus->servee_info);

        $localPdfPath = public_path('uploads/updated_' . $document->document);
        $serveeImage = isset($servee_info->servee_image) ? $servee_info->servee_image : '';
        $localSignaturePath = public_path('uploads/servee_photo_' . $serveeImage);
        $outputPdfPath = public_path('uploads/updated_with_servee_photo.pdf');

        Storage::disk('s3')->put('apmaas/' . $document->document, file_get_contents($outputPdfPath));

        unlink($localPdfPath);
        unlink($localSignaturePath);
        unlink($outputPdfPath);
        
        // Return the response with the public path
        return response()->json([
            'message' => 'PDF saved successfully',
        ]);
    }
    
    public function awsTemporaryUrl($documentId)
    {
        $documentName = document::findOrFail($documentId)->document;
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
        $filename = 'apmaas/' . $documentName;

        try {

            // Generate a temporary URL
            $cmd = $s3->getCommand('GetObject', [
                'Bucket' => $bucket,
                'Key'    => $filename
            ]);
        
            $request = $s3->createPresignedRequest($cmd, '+1 minute');
        
            // Get the actual presigned-url
            $presignedUrl = (string) $request->getUri();
            
            return redirect($presignedUrl);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e
            ], 404);
        }
    }


    public function awsTemporaryImageUrl($imageName)
    {
        $imageName = base64_decode($imageName);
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
        $filename = 'apmaas/' . $imageName;

        try {

            // Generate a temporary URL
            $cmd = $s3->getCommand('GetObject', [
                'Bucket' => $bucket,
                'Key'    => $filename
            ]);
        
            $request = $s3->createPresignedRequest($cmd, '+5 minute');
        
            // Get the actual presigned-url
            $presignedUrl = (string) $request->getUri();
            
            return redirect($presignedUrl);
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e
            ], 404);
        }
    }


    public function awsTemporaryImageData($imageName)
    {
        $imageName = base64_decode($imageName);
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
        $filename = 'apmaas/' . $imageName;

        try {

            // Generate a temporary URL
            $cmd = $s3->getCommand('GetObject', [
                'Bucket' => $bucket,
                'Key'    => $filename
            ]);
        
            $request = $s3->createPresignedRequest($cmd, '+5 minute');
        
            // Get the actual presigned-url
            $presignedUrl = (string) $request->getUri();
            
            return response()->json([
                'status' => true,
                'url'    => $presignedUrl,
            ])->header('Access-Control-Allow-Origin', '*');
            
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e
            ], 404);
        }
    }

    public function convertToUnderscoreAdvanced($input) {
        // Replace all non-alphanumeric characters or spaces with underscores, then convert to lowercase
        return strtolower(preg_replace('/\s+/', '_', trim($input)));
    }
    public function get_attorney_list(Request $req){
        if(session('admin_role') == admin::ROLE_STAFF || session('admin_role') == admin::ROLE_OWNER_ADMIN){
            $att = Attorney::where('admin_id', session('admin_id'))->orWhere('owner_id',session('admin_id'))->get();
            return response()->json([
                'status' => true,
                'data'    => $att
            ]);
        }else{
            if( $req->id){
                $att = Attorney::where('owner_id', $req->id)->orWhere('admin_id', $req->id)->get();
                return response()->json([
                    'status' => true,
                    'data'    => $att
                ]);
            }
        }
    }

    public function changeMailReceipt(Request $req){
        $serve = serve::find($req->servee_id);
        $serve->mail_receipt = $req->val;
        $serve->save();
        if($serve){
            return response()->json([
                'status' => true,
                'message' => 'Mail Receipt updated successfully.',
            ]);
        }
        return response()->json([
            'status' => false,
            'message' => 'Failed to update mail receipt.',
        ]);
    }

    public function fetchCourtDetails(Request $request){
        $id = $request->id;
        $data = Court::find($id);
        if($data){
            return response()->json([
                'status' => true,
                'data' => $data
            ]);
        }
        return response()->json([
            'status' => false,
            'message' => 'The Court not found.',
        ]);
    }
}
