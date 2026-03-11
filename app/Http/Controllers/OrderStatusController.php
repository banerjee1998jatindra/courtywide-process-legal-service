<?php

namespace App\Http\Controllers;

use App\Models\admin;
use App\Models\document;
use App\Models\order;
use App\Models\OrderJobsStatus;
use App\Models\OrderStatus;
use App\Models\ProcessServer;
use App\Models\ProcessServerStatus;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use SoapClient;
use SoapFault;
use Illuminate\Support\Facades\Storage;
use App\Models\SubpoenaStatus;
use App\Models\OrderFee;
use App\Models\PosInformation;


class OrderStatusController extends Controller
{
    public function sendRequestStatus(Request $request)
    {
        $validatedData = $request->validate([
            'date' =>'required',
            'time' =>'required',
            'type' =>'required',
            'timezone' =>'required',
            'status_id' =>'required',
            'related_orders' =>'nullable',
            'message_to_vendor' =>'required',
            'job_id' =>'required',
        ]);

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
            'server.mobile_carriers',
            'servee'
        ])->where('job_id', $validatedData['job_id'])->first();

        $statusInfo = ProcessServerStatus::find($validatedData['status_id']);

        try {
            $subject = 'Status Request - Order #' . $jobInfo->job_id;

            if( $validatedData['type'] == OrderStatus::REQUEST_STATUS_EMAIL ) 
            { 
                $mail = Mail::send('client.mail.requestStatusEmail', [
                    'date' => $validatedData['date'],
                    'time' => $validatedData['time'],
                    'timezone' => $validatedData['timezone'],
                    'related_orders' => $validatedData['related_orders'],
                    'message_to_vendor' => $validatedData['message_to_vendor'],
                    'statusInfo' => $statusInfo,
                    'jobInfo' => $jobInfo
                ], function ($message) use ($subject, $jobInfo) {
                    $message->to([$jobInfo->server->email, env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                });

                return response()->json([
                    'success' => true,
                    'message' => 'Email sent successfully.'
                ]);
            } else {
                $mail = Mail::send('client.mail.requestStatusMms', [
                    'date' => $validatedData['date'],
                    'time' => $validatedData['time'],
                    'timezone' => $validatedData['timezone'],
                    'related_orders' => $validatedData['related_orders'],
                    'message_to_vendor' => $validatedData['message_to_vendor'],
                    'statusInfo' => $statusInfo,
                    'jobInfo' => $jobInfo
                ], function ($message) use ($subject, $jobInfo) {
                    $message->to([str_replace('{number}', $jobInfo->server->phone, $jobInfo->server->mobile_carriers->default_email), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                });

                return response()->json([
                    'success' => true,
                    'message' => 'MMS sent successfully.'
                ]);
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function subpoenaSendRequestStatus(Request $request){
        $validatedData = $request->validate([
            'date' =>'required',
            'time' =>'required',
            'type' =>'required',
            'timezone' =>'required',
            'status_id' =>'required',
            'related_orders' =>'nullable',
            'message_to_vendor' =>'required',
            'job_id' =>'required',
        ]);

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
            'server.mobile_carriers',
            'servee'
        ])->where('job_id', $validatedData['job_id'])->first();

        $statusInfo = SubpoenaStatus::find($validatedData['status_id']);

        try {
            $subject = 'Status Request - Order #' . $jobInfo->job_id;

            if( $validatedData['type'] == OrderStatus::REQUEST_STATUS_EMAIL ) 
            { 
                $mail = Mail::send('client.mail.requestStatusEmail', [
                    'date' => $validatedData['date'],
                    'time' => $validatedData['time'],
                    'timezone' => $validatedData['timezone'],
                    'related_orders' => $validatedData['related_orders'],
                    'message_to_vendor' => $validatedData['message_to_vendor'],
                    'statusInfo' => $statusInfo,
                    'jobInfo' => $jobInfo
                ], function ($message) use ($subject, $jobInfo) {
                    $message->to([$jobInfo->server->email, env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                });

                return response()->json([
                    'success' => true,
                    'message' => 'Email sent successfully.'
                ]);
            } else {
                $mail = Mail::send('client.mail.requestStatusMms', [
                    'date' => $validatedData['date'],
                    'time' => $validatedData['time'],
                    'timezone' => $validatedData['timezone'],
                    'related_orders' => $validatedData['related_orders'],
                    'message_to_vendor' => $validatedData['message_to_vendor'],
                    'statusInfo' => $statusInfo,
                    'jobInfo' => $jobInfo
                ], function ($message) use ($subject, $jobInfo) {
                    $message->to([str_replace('{number}', $jobInfo->server->phone, $jobInfo->server->mobile_carriers->default_email), env('ADMIN_ORDER_EMAIL_CWP')])->subject($subject);
                });

                return response()->json([
                    'success' => true,
                    'message' => 'MMS sent successfully.'
                ]);
            }

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function deleteStatus(Request $request)
    {
        $request->validate([
            'status_id' => 'required',
        ]);

        $status = OrderStatus::find($request->status_id);
        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Status not found.'
            ], 404);
        }
        $servee_infoOld = json_decode($status->servee_info);
        $oldFileName = isset($servee_infoOld->servee_image) ? $servee_infoOld->servee_image : '';
        if($oldFileName) {
            Storage::disk('s3')->delete('apmaas/' . $oldFileName);
        }

        if($status->status->type == ProcessServerStatus::STATUS_DISPATCHED) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $status->job_number)->first();
            $orderJobStatus->vendor_id = null;
            $orderJobStatus->vendor_role = null;
            $orderJobStatus->save();
        }

        if($status->status->execution_type == ProcessServerStatus::HOLD) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $status->job_number)->first();
            $timeFormat = \Carbon\Carbon::createFromFormat('H:i:s', $status->time)->format('g:i A');
            $timeFormat = str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], $timeFormat);
            if($status->date . ' '. $timeFormat == $orderJobStatus->hold_until){
                $orderJobStatus->hold_until = null;
                $orderJobStatus->save();
            }
        }
        // Delete the document record from the database
        $status->delete();

        return response()->json([
            'success' => true,
            'message' => 'Status deleted successfully.'
        ], 200);
    }

    public function subpoenaDeleteStatus(Request $request){
        $request->validate([
            'status_id' => 'required',
        ]);

        $status = OrderStatus::find($request->status_id);
        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Status not found.'
            ], 404);
        }
        $servee_infoOld = json_decode($status->servee_info);
        $oldFileName = isset($servee_infoOld->servee_image) ? $servee_infoOld->servee_image : '';
        if($oldFileName) {
            Storage::disk('s3')->delete('apmaas/' . $oldFileName);
        }

        if($status->subpoena_status->type == SubpoenaStatus::STATUS_DISPATCHED) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $status->job_number)->first();
            $orderJobStatus->vendor_id = null;
            $orderJobStatus->vendor_role = null;
            $orderJobStatus->save();
        }
        
        if($status->subpoena_status->execution_type == SubpoenaStatus::HOLD) {
            $orderJobStatus = OrderJobsStatus::where('job_id', $status->job_number)->first();
            $timeFormat = \Carbon\Carbon::createFromFormat('H:i:s', $status->time)->format('g:i A');
            $timeFormat = str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], $timeFormat);
            if($status->date . ' '. $timeFormat == $orderJobStatus->hold_until){
                $orderJobStatus->hold_until = null;
                $orderJobStatus->save();
            }
        }
        $processServerStatus = SubpoenaStatus::find($status->status_id);
        if($processServerStatus->type == SubpoenaStatus::STATUS_EXECUTED)
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $status->job_number)->first();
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

        // Delete the document record from the database
        $status->delete();

        return response()->json([
            'success' => true,
            'message' => 'Status deleted successfully.'
        ], 200);
    }

    public function check_status_type( Request $request )
    {
        $statusInfo = ProcessServerStatus::find($request->post('statusId'));

        $valid = false;

        if( 
            $statusInfo->type == ProcessServerStatus::STATUS_PENDING ||  
            $statusInfo->type == ProcessServerStatus::STATUS_RECEIVED  ||
            $statusInfo->type == ProcessServerStatus::STATUS_DISPATCHED  ||
            $statusInfo->type == ProcessServerStatus::STATUS_CLOSED  ||
            $statusInfo->type == ProcessServerStatus::STATUS_CANCELLED  ||
            $statusInfo->name == 'The address given does not exist.' ||
            $statusInfo->name == 'This business address is vacant.' ||
            $statusInfo->name == 'This residential address is vacant.'
        )
        {
            $valid = true;
        }
                        
        return response()->json([
            'status' => true,
            'data' => $statusInfo,
            'valid' => $valid
        ]);
    }

    public function subpoena_check_status_type(Request $request){

        $statusInfo = SubpoenaStatus::find($request->post('statusId'));
        
        $valid = false;

        if( 
            $statusInfo->type == SubpoenaStatus::STATUS_PENDING ||  
            $statusInfo->type == SubpoenaStatus::STATUS_RECEIVED  ||
            $statusInfo->type == SubpoenaStatus::STATUS_DISPATCHED  ||
            $statusInfo->type == SubpoenaStatus::STATUS_CLOSED  ||
            $statusInfo->type == SubpoenaStatus::STATUS_CANCELLED  ||
            $statusInfo->name == 'The address given does not exist.' ||
            $statusInfo->name == 'This business address is vacant.' ||
            $statusInfo->name == 'This residential address is vacant.'
        )
        {
            $valid = true;
        }
                        
        return response()->json([
            'status' => true,
            'data' => $statusInfo,
            'valid' => $valid
        ]);
    }

    public function store(Request $request)
    {
        if( empty(self::isServerAuthorized($request->post('job_number'), session('server_id'))) ) return response()->json([
            'status' => false,
            'message' => 'Not Authorized'
        ]);

        // Define validation rules
        $validatedData = $request->validate([
            'order_id' => 'required',
            'job_number' => 'required',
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
        ]);

        $serveeArr = [];
        $totalInches = (float) $validatedData['servee_height_feet'] * 12 + (float) $validatedData['servee_height_inches'];
        $normalizedFeet = intdiv($totalInches, 12);
        $remainingInches = $totalInches % 12;

        if(!empty($validatedData['servee_age']) )
        {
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
        } elseif( !empty($validatedData['servee_mailing_date']) )
        {
            $serveeArr = [
                'servee_mailing_date' => $validatedData['servee_mailing_date'],
                'servee_mailing_city' => $validatedData['servee_mailing_city'],
                'servee_other' => $validatedData['servee_other']
            ];
        }

        list($date, $time) = explode('T', $validatedData['date_time']);

        $relatedOrders = [];

        if( !empty($validatedData['related_orders']) )
        {
            foreach (json_decode($validatedData['related_orders'], true) as $item) {
                if (isset($item['value'])) {
                    $relatedOrders[] = $item['value'];
                }
            }
        }

        $orderStatus = new OrderStatus();
        $orderStatus->order_id = $validatedData['order_id'];
        $orderStatus->job_number = $validatedData['job_number'];
        $orderStatus->date = $date;
        $orderStatus->time = $time;
        $orderStatus->additional_info = $validatedData['status_additional_info'];
        $orderStatus->status_id = $validatedData['status_id'];
        $orderStatus->child_status_id = isset($validatedData['child_status_id']) ? $validatedData['child_status_id'] : 0;
        $orderStatus->related_orders = json_encode($relatedOrders);
        $orderStatus->field_attempt = !empty($validatedData['field_attempt']) ? true : false;
        $orderStatus->internal = !empty($validatedData['internal']) ? true : false;
        $orderStatus->note = $validatedData['note'];
        $orderStatus->save();

        if( !empty($validatedData['servee_age']) || !empty($validatedData['servee_mailing_date']) )
        {
            $orderJobStatus = OrderJobsStatus::where('job_id', $validatedData['job_number'])->first();
            $orderJobStatus->servee_info = json_encode($serveeArr);
            $orderJobStatus->save();
        }

        $childStatusData = [];

        $statusData = ProcessServerStatus::find($validatedData['status_id']);
        $orderData = order::find($validatedData['order_id']);

        if( !empty($validatedData['child_status_id']) )
        {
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

            $jobData = OrderJobsStatus::with([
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
            ])->where('job_id', $validatedData['job_number'])->first();

            $serverData = ProcessServer::find(session('server_id'));

            $docStr = '';
            $docs = document::where('order_id', $validatedData['order_id'])->get();
            foreach ($docs as $doc) 
            {
                $docStr .= $doc->d_title . "\n";
            }

            $statusName = '';
            $output = '';

            if (!empty($validatedData['servee_title']) && $statusData->type == 'executed') {
                $output = "<br> <strong>Title or Relationship</strong>: " . ($validatedData['servee_title'] ?? "N/A") . "<br>";

                $output .= "<strong>Age</strong>: " . ($validatedData['servee_age'] ?? "N/A") . "<br>" .
                "<strong>Race</strong>: " . ($validatedData['servee_race'] ?? "N/A") . "<br>" .
                "<strong>Gender</strong>: " . ($validatedData['servee_gender'] ?? "N/A") . "<br>" .
                "<strong>Height</strong>: " . "$normalizedFeet' $remainingInches\"";

                $output .= "<br>" .
                    "<strong>Weight</strong>: " . ($validatedData['servee_weight'] ?? "N/A") . "<br>" .
                    "<strong>Hair</strong>: " . ($validatedData['servee_hair'] ?? "N/A") . "<br>" .
                    "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            } else if( !empty($validatedData['servee_mailing_date']) )
            {
                $output = "<br> <strong>Mailing Date</strong>: " . ($validatedData['servee_mailing_date'] ?? "N/A") . "<br>" .
                "<strong>Mailed From City</strong>: " . ($validatedData['servee_mailing_city'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>"; 
            }

            $statusOptions = '';
            switch ($statusData->type) {
                case OrderJobsStatus::STATUS_PENDING:
                    $subject = "Process Service Status Update for $orderNumbers, {$jobData->servee->pt_serve}, {$jobData->case->case_no}";
                    $statusName = $statusData->name . '<br>' . $childStatusData->name;
                    try {
                        $mail = Mail::send('client.mail.serverStatusUpdate', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobData->servee,
                            'data' => $validatedData,
                            'date' => $date,
                            'time' => $time,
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
                default:
                    OrderJobsStatus::where('job_id', $validatedData['job_number'])->update(['status' => OrderJobsStatus::STATUS_EXECUTED]);

                    $serverStatuses = ProcessServerStatus::orderBy('type')->where('parent_id', null)->where('type', '!=', ProcessServerStatus::STATUS_EXECUTED)->get();

                    $statusOptions .= '<option value="">Select a Status</option><optgroup label="Pending">';

                    foreach (
                        $serverStatuses as $data
                    ) {
                        $statusOptions .= '<option value="' . $data->id . '">' . $data->name . '</option>';
                    }

                    $statusOptions .= '</optgroup>';

                    $subject = "Order Number(s) $orderNumbers Executed for {$jobData['Servee']} {$jobData['CaseNo']}";
                    $statusName = $statusData->name;
                    $statusName .= !empty($statusData->additional_info) ? ' - ' . $statusData->additional_info : '';
                    try {
                        $mail = Mail::send('client.mail.serverStatusExecuted', [
                            'statusData' => $statusData,
                            'orderData' => $orderData,
                            'jobData' => $jobData->servee,
                            'data' => $validatedData,
                            'date' => $date,
                            'time' => $time,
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
            'message' => 'Order status added'
        ], 201);
    }

    public function store_erecording(Request $request)
    {
        if( empty(self::isServerAuthorized($request->post('job_number'), session('server_id'))) ) return response()->json([
            'status' => false,
            'message' => 'Not Authorized'
        ]);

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
        ]);

        $serveeArr = [];
        $totalInches = (float) $validatedData['servee_height_feet'] * 12 + (float) $validatedData['servee_height_inches'];
        $normalizedFeet = intdiv($totalInches, 12);
        $remainingInches = $totalInches % 12;

        if(!empty($validatedData['servee_age']) )
        {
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
        } elseif( !empty($validatedData['servee_mailing_date']) )
        {
            $serveeArr = [
                'servee_mailing_date' => $validatedData['servee_mailing_date'],
                'servee_mailing_city' => $validatedData['servee_mailing_city'],
                'servee_other' => $validatedData['servee_other']
            ];
        }

        list($date, $time) = explode('T', $validatedData['date_time']);

        $relatedOrders = [];

        if( !empty($validatedData['related_orders']) )
        {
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
        $orderStatus->child_status_id = isset($validatedData['child_status_id']) ? $validatedData['child_status_id'] : 0;
        $orderStatus->related_orders = json_encode($relatedOrders);
        $orderStatus->field_attempt = !empty($validatedData['field_attempt']) ? true : false;
        $orderStatus->internal = !empty($validatedData['internal']) ? true : false;
        $orderStatus->note = $validatedData['note'];
        $orderStatus->save();

        if( !empty($validatedData['servee_age']) || !empty($validatedData['servee_mailing_date']) )
        {
            $orderJobStatus = OrderJobsStatus::where('order_id', $validatedData['order_id'])->first();
            $orderJobStatus->servee_info = json_encode($serveeArr);
            $orderJobStatus->save();
        }

        $childStatusData = [];

        $statusData = ProcessServerStatus::find($validatedData['status_id']);
        $orderData = order::find($validatedData['order_id']);

        if( !empty($validatedData['child_status_id']) )
        {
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

            $jobData = OrderJobsStatus::with([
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
            ])->where('job_id', $validatedData['job_number'])->first();

            $serverData = ProcessServer::find(session('server_id'));

            $docStr = '';
            $docs = document::where('order_id', $validatedData['order_id'])->get();
            foreach ($docs as $doc) 
            {
                $docStr .= $doc->d_title . "\n";
            }

            $statusName = '';
            $output = '';

            if (!empty($validatedData['servee_title']) && $statusData->type == 'executed') {
                $output = "<br> <strong>Title or Relationship</strong>: " . ($validatedData['servee_title'] ?? "N/A") . "<br>";

                $output .= "<strong>Age</strong>: " . ($validatedData['servee_age'] ?? "N/A") . "<br>" .
                "<strong>Race</strong>: " . ($validatedData['servee_race'] ?? "N/A") . "<br>" .
                "<strong>Gender</strong>: " . ($validatedData['servee_gender'] ?? "N/A") . "<br>" .
                "<strong>Height</strong>: " . "$normalizedFeet' $remainingInches\"";

                $output .= "<br>" .
                    "<strong>Weight</strong>: " . ($validatedData['servee_weight'] ?? "N/A") . "<br>" .
                    "<strong>Hair</strong>: " . ($validatedData['servee_hair'] ?? "N/A") . "<br>" .
                    "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>";
            } else if( !empty($validatedData['servee_mailing_date']) )
            {
                $output = "<br> <strong>Mailing Date</strong>: " . ($validatedData['servee_mailing_date'] ?? "N/A") . "<br>" .
                "<strong>Mailed From City</strong>: " . ($validatedData['servee_mailing_city'] ?? "N/A") . "<br>" .
                "<strong>Other Info</strong>: " . ($validatedData['servee_other'] ?? "N/A") . "<br>"; 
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
            'statusOptions' => '',
            'message' => 'Order status added'
        ], 201);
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
            die("SOAP Fault:<br />fault code: {$fault->faultcode}, fault string: {$fault->faultstring}");
        }
    }

    public static function isServerAuthorized( $jobNumber, $serverId )
    {
        return OrderJobsStatus::where('job_id', $jobNumber)->where('server_id', $serverId)->first();


    }
}
