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
use App\Models\order;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
class CronjobController extends Controller
{
    public function new_closed_orders( Request $request )
    {
        echo 1;
    }
}