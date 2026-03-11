<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\OrderFee; 
use App\Models\OrderJobsStatus; 

class VendorFeesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $orderFee;
    protected $totalCommission;

    public function __construct($orderFee, $totalCommission)
    {
        $this->orderFee = $orderFee;
        $this->totalCommission = $totalCommission;
    }

    public function collection()
    {
        // return $this->orderFee;
        $orderFee = $this->orderFee;
        $totalRow = new \stdClass(); 
        $totalRow->service_info = new \stdClass(); 
        $totalRow->service_info->name = 'Total';
        $totalRow->quantity = ''; 
        $totalRow->amount = ''; 
        $totalRow->commission = $this->totalCommission; 
        $orderFee->push($totalRow);
        return $orderFee;  
    }

    public function headings(): array
    {
        return ['Description', 'Qty', 'Vendor', 'Commission'];
    }
    public function map($row): array
    {
       if ($row->service_info->name == 'Total') {
            return [
                $row->service_info->name,  
                '',  
                '',  
                $row->commission  
            ];
        }

        $jobStatus = $row->jobStatus;
        if($jobStatus->server_role == OrderJobsStatus::SERVER_ROLE_SERVER) {
            $server = $row->jobStatus->server;
            $vendorName = $server ? $server->first_name . ' ' . $server->last_name : 'N/A';
        }
        else if($jobStatus->server_role == OrderJobsStatus::SERVER_ROLE_STAFF) {
            $staff = $row->jobStatus->staff;
            $vendorName = $staff ? $staff->name : 'N/A';           
        }
        else {
            $vendorName = 'N/A';
        }
        $description = $row->service_info->name; 
        $commission = $row->quantity * $row->amount;
        return [
            $description,            
            $row->quantity,          
            $vendorName,            
            $commission,             
        ];
    }

   
}