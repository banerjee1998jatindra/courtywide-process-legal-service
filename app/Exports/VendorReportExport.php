<?php

namespace App\Exports;

use App\Models\OrderJobsStatus;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VendorReportExport implements FromCollection, WithHeadings
{
    protected $serverId;
    public function __construct($serverId)
    {
        $this->serverId = $serverId;
    }

    public function collection()
    {
        $jobs = OrderJobsStatus::with('servee')
            ->where('server_id', $this->serverId)
            ->get();

        return $jobs->map(function ($item) {
            return [
                'Job ID#' => $item->job_id,
                'Servee' => $item->Servee->p_t_serve ?? 'N/A',
                'Address' => $item->address,
                'City' => $item->city ?? 'N/A',
                'State' => $item->state ?? 'N/A',
                'Zip' => $item->zip_code ?? 'N/A',
                'Amount' => '$' . number_format($item->amount, 2),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Job ID#',
            'Servee',
            'Address',
            'City',
            'State',
            'Zip',
            'Amount'
        ];
    }
}
