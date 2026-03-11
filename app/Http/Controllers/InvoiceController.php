<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\admin;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Models\AdminInfo;
use App\Models\Attorney;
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
use App\Models\order;
use App\Models\OrderJobsStatus;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
class InvoiceController extends Controller
{
    public function invoices(Request $request) 
    {
        $orders = OrderJobsStatus::with([
            'order' => function ($query) {
                $query->where(
                    'status',
                    order::STATUS_COMPLETED
                )->with([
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
        ])->where('status', OrderJobsStatus::STATUS_COMPLETED)->where('posted', 0)->get();

        return view('client.invoices', compact('orders'));
    }
}




?>