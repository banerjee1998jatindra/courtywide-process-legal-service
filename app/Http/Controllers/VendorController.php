<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\JobType;
use App\Models\OrderJobsStatus;
use Illuminate\Http\Request;
use App\Models\ProcessServer;
use App\Exports\VendorReportExport;
use Maatwebsite\Excel\Facades\Excel;

class VendorController extends Controller
{
    


    public function index()
    {
        $query = ProcessServer::query();
        $query->where(function ($q) {
            $q->where(function ($nestedQuery) {
                $nestedQuery->where('vendor_id', null)
                            ->where('field_agent', 0);
            })
            ->orWhere('affiliate', 1);
        });
        
        $vendors = $query->get();

        return view('client.admin.report', compact('vendors'));
    }

    public function report_vendor(Request $request)
    {

        $query = ProcessServer::query();

        $query->with([
            'orderJobStatus' => function ($q) use ($request) {

                if (!empty($request->from_date)) {
                    $fromDate = $request->input('from_date');
                    $q->whereDate('created_at', '>=', $fromDate);
                }
            
                if (!empty($request->to_date)) {
                    $toDate = $request->input('to_date');
                    $q->whereDate('created_at', '<=', $toDate);
                }
        
                if (!empty($request->from_date) && !empty($request->to_date)) {
                    $fromDate = $request->input('from_date');
                    $toDate = $request->input('to_date');
                    $q->whereBetween('created_at', [$fromDate, $toDate]);
                }

                $q->select('server_id')
                  ->selectRaw('ANY_VALUE(created_at) as created_at, COUNT(*) as count, SUM(amount) as total_amount')
                  ->groupBy('server_id');
            }
        ])->orderBy('id', 'desc');
    
        if ($request->vendor_status == 0 || $request->vendor_status == 1) {
            $query->where('status', $request->vendor_status );
        }

        if (!empty($request->vendor_id)) {
            $vendorID = $request->input('vendor_id');
            $query->where('id', $vendorID);
        }

        $query->where(function ($q) {
            $q->where(function ($nestedQuery) {
                $nestedQuery->where('vendor_id', null)
                            ->where('field_agent', 0);
            })
            ->orWhere('affiliate', 1);
        });

        $report = $query->get();

        return response()->json($report);
    }

    public function report_view($id)
    {
        $jobs = OrderJobsStatus::with('server', 'servee')->where('server_id', $id)->get();

        if(count($jobs) == 0){
            return redirect('/report');
        }

        return view('client.admin.report_view', compact('jobs'));
    }
    // ***********Vendor Report Export Start***********
    public function export_view($id)
    {
        $jobs = OrderJobsStatus::with('server', 'servee')->where('server_id', $id)->get();
        if ($jobs->isNotEmpty()) {
            return Excel::download(new VendorReportExport($id), 'vendor_report_export.csv');
        }
        return response()->json(['error' => 'Order not found'], 404);
    }
    // ***********Vendor Report Export End***********

}
