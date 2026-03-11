<?php

namespace App\Http\Controllers;

use App\Helpers\StaxHelper;
use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use App\Models\OrderJobsStatus;
use App\Models\Court;
use App\Models\admin;
use App\Models\order;
use PDF;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;


class PrintController extends Controller
{
    public function orderSummary($jobId,$id)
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
        ])->where('job_id', $jobId)->first();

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
        $jurData = Court::find($order->order->case->jurisdiction);
        $jurisdictionName = $jurData->court_name;
        
        $ju =  Court::get();

        $adminInfo = admin::find(session('admin_id'));

        return response()->json([
            'status' => true,
            'html' => view('print.order-summary', compact('order', 'ju', 'jurisdictionName', 'paymentInfo'))->render()
        ]);
    }
    
    public function orderStatus($jobId,$id)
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
        ])->where('job_id', $jobId)->first();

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
        $jurData = Court::find($order->order->case->jurisdiction);
        $jurisdictionName = $jurData->court_name;

        $ju =  Court::get();

        $adminInfo = admin::find(session('admin_id'));

        return response()->json([
            'status' => true,
            'html' => view('print.order-status', compact('order', 'ju', 'jurisdictionName', 'paymentInfo'))->render()
        ]);
    }
    public function downloadOrderSummary($jobId,$id)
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
        ])->where('job_id', $jobId)->first();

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
        $jurData = Court::find($order->order->case->jurisdiction);
        $jurisdictionName = $jurData->court_name;

        $ju =  Court::get();

        $adminInfo = admin::find(session('admin_id'));

        $uniqueName = Str::uuid()->toString();

        $filename = 'order-summary-'. $uniqueName . '-' . $id . '-' . time() . '.pdf';

        $pdf = PDF::loadView('pdf.order-summary', compact('order', 'ju', 'jurisdictionName', 'paymentInfo'));
        // Set options
        $pdf->setPaper('A4', 'portrait'); // or 'portrait'
        // Return the PDF as a download with correct headers
        return response($pdf->stream($filename), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
    
    public function downloadOrderStatus($jobId,$id)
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
        ])->where('job_id', $jobId)->first();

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
            if( $order->order->order_type == order::TYPE_PROCESS_SERVING )
            {
                $jurData = XmlCallController::allCourts();
                $data = [];
                foreach( $jurData['Court'] as $key => $val )
                {
                    $data[$val['CourtID']] = $val;
                }

                $jurisdictionName = $data[$order->order->case->jurisdiction]['Court'];
            } else {
                $jurData = Court::find($order->order->case->jurisdiction);
                $jurisdictionName = $jurData->court_name;
            }
        }

        $ju =  Court::get();

        $adminInfo = admin::find(session('admin_id'));

        $uniqueName = Str::uuid()->toString();

        $filename = 'order-status-'. $uniqueName . '-' . $id . '-' . time() . '.pdf';

        $pdf = PDF::loadView('pdf.order-status', compact('order', 'ju', 'jurisdictionName', 'paymentInfo'));
        // Set options
        $pdf->setPaper('A4', 'portrait'); // or 'portrait'
        // Return the PDF as a download with correct headers
        return response($pdf->stream($filename), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function downloadAllOrderSummary($id){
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
            'jobStatus'=> function ($query) {
                $query->with([
                    'settings',
                    'server',
                    'servee',
                    'all_status',
                    'all_status.status'
                ]);
            },
        ])->where('id', $id)->first();

        $userInfo = $order->user;
        $customerId = '';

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

        $response = StaxHelper::getPaymentInfo($paymentMethod);

        $paymentInfo = json_decode($response, true);

        $jurisdictionName = '';
        $jurData = Court::find($order->case->jurisdiction);
        $jurisdictionName = $jurData ? $jurData->court_name : 'N/A';

        $ju =  Court::get();

        $adminInfo = admin::find(session('admin_id'));

        $downloadLinks = [];

        foreach ($order->jobStatus as $index => $job) {
            $pdf = PDF::loadView('pdf.all-order-summary', compact('order', 'job', 'ju', 'jurisdictionName'));
            
            $filename = 'all-order-summary-' . $id . '-job-' . ($index + 1) . '-' . time() . '.pdf';
            if (!File::exists(public_path('uploads/'))) {
                File::makeDirectory(public_path('uploads/'), 0755, true);
            }
            $filePath = public_path('uploads/' . $filename);

            $pdf->save($filePath);

            $downloadLinks[] = url('uploads/' . $filename);
        }

        return response()->json(['status' => true, 'download_links' => $downloadLinks]);
    }
}