<?php

namespace App\Http\Controllers;

use App\Models\admin;
use App\Models\CourtCase;
use App\Models\Attorney;
use App\Models\Court;
use Illuminate\Http\Request;
use App\Models\order;
use App\Models\OrderAttorneyAddress;
use App\Models\party;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
class CaseController extends Controller
{
    public function add_case(Request $req)
    {
        
        $req->session()->put('step', 2);
        $existingCase = CourtCase::where('case_no', $req->input('c_num'))->first();

        $userInfo = admin::find(session('admin_id'));

        if( $userInfo->role == admin::ROLE_OWNER_ADMIN )
        {
            $user_id = session('admin_id');
        } else if ( $userInfo->role == admin::ROLE_STAFF ) {
            $user_id = $userInfo->owner_id;
        } else {
            if ($req->input('form_name') == order::TYPE_PROCESS_SERVING) {
                $user_id = $req->input('user_id');
            }else {
                $user_id = session('admin_id');
            }
        }

        if (!session()->has('order_id')) {
            $exists = order::latest()->where('order_type', order::TYPE_PROCESS_SERVING)->first();
            if ($exists) {
                $unique_id = explode('PS', $exists->order_id)[1];
                $unique_id = (int)$unique_id + 1;
                $unique_id = 'PS' . str_pad($unique_id, 7, '0', STR_PAD_LEFT); 
            } else {
                $unique_id = 'PS0000001';
            }

            $courtId = null;

            if( $req->input('form_name') == 'subpoena_form' )
            {
                $courtName = $req->input('nonca_court');
    
                $newCourt = new Court();
                $newCourt->court_name = $courtName;
                $newCourt->address = $req->input('foreign_address');
                $newCourt->state = $req->input('foreign_state');
                $newCourt->zip_code = $req->input('foreign_zipcode');
                $newCourt->status = '0';
                $newCourt->custom = true;
                $newCourt->save();
    
                // Take the new court's id
                $courtId = $newCourt->id;
            }

            $arr = [
                'user_id' => $user_id,
                'order_id' => $unique_id,
                'step' => 2,
                'order_type' => $req->input('form_name'),
                'ca_court' => $req->input('ca_court'),
                'non_ca_court' => $courtId,
                'non_ca_court_address' => $req->input('foreign_address'),
                'city' => $req->input('foreign_city'),
                'state' => $req->input('foreign_state'),
                'zipcode' => $req->input('foreign_zipcode'),
                'country' => $req->input('foreign_country'),
                'plaintiff_name' => $req->input('plaintiff_name'),
                'defendant_name' => $req->input('defendant_name'),
                'applicant_name' => $req->input('applicant_name'),
                'attorney_for' => $req->input('attorney_type'),
                'other_applicant_type' => $req->input('other_applicant_type'),
                'doc_check' => true,
                'add_check' => true,
            ];

            if( !empty($existingCase)  )
            {
                $party = party::where('l_client', 'yes')->where('case_no', $req->input('c_num'))->first();

                
                if( !empty($party) )
                {
                    $arr['l_client'] =  $party->id;
                    $arr['b_code'] = $party->b_code;
                }
            }
            $order = order::create($arr);

            $req->session()->put('order_id', $order->id);
        }
        
        
        if ($existingCase) {
            CourtCase::where('case_no', $req->input('c_num'))
                ->update([
                    'attorney' => $req->input('c_at'),
                    'order_id' => session('order_id')
                ]);
                
            $req->session()->put('case_id', $existingCase->id);

            $order = order::find(session('order_id'));
            $order->case_id = $existingCase->id;
            $order->court_zipcode = $req->court_zipcode;
            $order->ca_court = $req->ca_court;
            $order->applicant_name = $req->applicant_name;
            $order->attorney_for = $req->attorney_type;
            $order->other_applicant_type = $req->other_applicant_type;
            $order->user_id = $user_id;
            $order->non_ca_court_address = $req->input('foreign_address');
            $order->city = $req->input('foreign_city');
            $order->state = $req->input('foreign_state');
            $order->zipcode = $req->input('foreign_zipcode');
            $order->country = $req->input('foreign_country');
            $order->plaintiff_name = $req->input('plaintiff_name');
            $order->defendant_name = $req->input('defendant_name');
            $order->save();
        } else {
            
            $order = order::find(session('order_id'));

            if( $req->input('form_name') == 'subpoena_form' )
            {
                $courtName = $req->input('nonca_court');
                $existingCourt = Court::where('court_name', $courtName)->first();

                if($existingCourt){
                    $courtId = $order->non_ca_court;

                }else{
                    $newCourt = new Court();
                    $newCourt->court_name = $courtName;
                    $newCourt->city_name = $req->input('foreign_city');
                    $newCourt->address = $req->input('foreign_address');
                    $newCourt->state = $req->input('foreign_state');
                    $newCourt->zip_code = $req->input('foreign_zipcode');
                    $newCourt->status = '0';
                    $newCourt->custom = true;
                    $newCourt->save();

                    $courtId = $newCourt->id;
                    $order->non_ca_court = $courtId;
                }
            }
            CourtCase::where('order_id',session('order_id'))->delete();
            $caseInfo = CourtCase::create([
                'order_id' => session('order_id'),
                'case_no' => $req->input('c_num'),
                'case_title' => $req->input('c_ti'),
                'jurisdiction' => $req->input('form_name') == 'subpoena_form' ? $courtId : $req->input('c_ju'),
                'attorney' => $req->input('c_at'),
            ]);
            
            $req->session()->put('case_id', $caseInfo->id);
            
            $order->case_id = $caseInfo->id;
            $order->court_zipcode = $req->court_zipcode;
            $order->ca_court = $req->ca_court;
            $order->applicant_name = $req->applicant_name;
            $order->attorney_for = $req->attorney_type;
            $order->other_applicant_type = $req->other_applicant_type;
            $order->user_id = $user_id;
            $order->non_ca_court_address = $req->input('foreign_address');
            $order->city = $req->input('foreign_city');
            $order->state = $req->input('foreign_state');
            $order->zipcode = $req->input('foreign_zipcode');
            $order->country = $req->input('foreign_country');
            $order->plaintiff_name = $req->input('plaintiff_name');
            $order->defendant_name = $req->input('defendant_name');
            $order->save();
        }

        if ($req->input('form_name') == 'subpoena_form') 
        {
            $party = party::where('order_id', session('order_id'))->where('role', 'Plaintiff')->first();
            if (empty($party)) {
                $party = new Party();
            }
            $party->order_id = session('order_id');
            $party->case_no = $req->input('c_num');
            $party->type = 'Organization';
            $party->role = 'Plaintiff';
            $party->role_type = 'plaintiff';
            $party->name = $req->input('plaintiff_name');
            $party->sfx = 'default';
            $party->l_client = 'no';
            $party->save();
            
            $party = party::where('order_id', session('order_id'))->where('role', 'Defendant')->first();
            if (empty($party)) {
                $party = new Party();
            }
            $party->order_id = session('order_id');
            $party->case_no = $req->input('c_num');
            $party->type = 'Organization';
            $party->role = 'Defendant';
            $party->role_type = 'defendant';
            $party->name = $req->input('defendant_name');
            $party->sfx = 'default';
            $party->l_client = 'no';
            $party->save();
        }

    }

    public function subpoena_add_case(Request $req){
        $req->session()->put('step', 2);
        $existingCase = CourtCase::where('case_no', $req->input('c_num'))->first();

        $userInfo = admin::find(session('admin_id'));

        if( $userInfo->role == admin::ROLE_OWNER_ADMIN )
        {
            $user_id = session('admin_id');
        } else if ( $userInfo->role == admin::ROLE_STAFF ) {
            $user_id = $userInfo->owner_id;
        } else {
            if ($req->input('form_name') == order::TYPE_PROCESS_SERVING) {
                $user_id = $req->input('user_id');
            }else {
                $user_id = session('admin_id');
            }
        }
        $courtId = null;

        if( $req->input('form_name') == 'subpoena_form' )
        {
            $courtName = $req->input('nonca_court');
            $existingCourt = Court::where('court_name', $courtName)->first();

            if($existingCourt){
                $order = order::find(session('order_id'));
                if($order && $existingCourt->id == $order->non_ca_court && $existingCourt->custom == 1){
                    $existingCourt->court_name = $courtName;
                    $existingCourt->address = $req->input('foreign_address');
                    $existingCourt->state = $req->input('foreign_state');
                    $existingCourt->zip_code = $req->input('foreign_zipcode');
                    $existingCourt->city_name = $req->input('foreign_city');
                    $existingCourt->save();
                    $courtId = $existingCourt->id;

                }else if($existingCourt->custom == 1){
                    $newCourt = new Court();
                    $newCourt->court_name = $courtName;
                    $newCourt->address = $req->input('foreign_address');
                    $newCourt->state = $req->input('foreign_state');
                    $newCourt->zip_code = $req->input('foreign_zipcode');
                    $newCourt->city_name = $req->input('foreign_city');
                    $newCourt->status = '0';
                    $newCourt->custom = true;
                    $newCourt->save();
                    $courtId = $newCourt->id;

                }else{
                    $courtId = $existingCourt->id;
                }
            }else{
                $newCourt = new Court();
                $newCourt->court_name = $courtName;
                $newCourt->address = $req->input('foreign_address');
                $newCourt->state = $req->input('foreign_state');
                $newCourt->zip_code = $req->input('foreign_zipcode');
                $newCourt->city_name = $req->input('foreign_city');
                $newCourt->status = '0';
                $newCourt->custom = true;
                $newCourt->save();
                // Take the new court's id
                $courtId = $newCourt->id;
            }
        }

        if (!session()->has('order_id')) {
            $exists = order::latest()->where('order_type', order::TYPE_SUBPOENA_FORM)->first();
            if ($exists) {
                $unique_id = explode('SD', $exists->order_id)[1];
                $unique_id = (int)$unique_id + 1;
                $unique_id = 'SD' . str_pad($unique_id, 7, '0', STR_PAD_LEFT);
            } else {
                $unique_id = 'SD0000001';
            }

            $arr = [
                'user_id' => $user_id,
                'order_id' => $unique_id,
                'step' => 2,
                'order_type' => $req->input('form_name'),
                'ca_court' => $req->input('ca_court'),
                'non_ca_court' => $courtId,
                'non_ca_court_address' => $req->input('foreign_address'),
                'city' => $req->input('foreign_city'),
                'state' => $req->input('foreign_state'),
                'zipcode' => $req->input('foreign_zipcode'),
                'country' => $req->input('foreign_country'),
                'plaintiff_name' => $req->input('plaintiff_name'),
                'defendant_name' => $req->input('defendant_name'),
                'applicant_name' => $req->input('applicant_name'),
                'attorney_for' => $req->input('attorney_type'),
                'other_applicant_type' => $req->input('other_applicant_type'),
                'doc_check' => true,
                'add_check' => true,
            ];

            if( !empty($existingCase)  )
            {
                $party = party::where('l_client', 'yes')->where('case_no', $req->input('c_num'))->first();

                
                if( !empty($party) )
                {
                    $arr['l_client'] =  $party->id;
                    $arr['b_code'] = $party->b_code;
                }
            }
            $order = order::create($arr);

            $req->session()->put('order_id', $order->id);
        }
        
        
        if ($existingCase) {

            CourtCase::where('case_no', $req->input('c_num'))
                ->update([
                    'attorney' => $req->input('c_at'),
                    'order_id' => session('order_id')
                ]);
                
            $req->session()->put('case_id', $existingCase->id);

            $order = order::find(session('order_id'));
            $order->case_id = $existingCase->id;
            $order->court_zipcode = $req->court_zipcode;
            $order->ca_court = $req->ca_court;
            $order->applicant_name = $req->applicant_name;
            $order->attorney_for = $req->attorney_type;
            $order->other_applicant_type = $req->other_applicant_type;
            $order->user_id = $user_id;
            $order->non_ca_court_address = $req->input('foreign_address');
            $order->non_ca_court = $courtId;
            $order->city = $req->input('foreign_city');
            $order->state = $req->foreign_state;
            $order->zipcode = $req->input('foreign_zipcode');
            $order->country = $req->input('foreign_country');
            $order->plaintiff_name = $req->input('plaintiff_name');
            $order->defendant_name = $req->input('defendant_name');
            $order->save();
        } else {
            
            $order = order::find(session('order_id'));

            CourtCase::where('order_id',session('order_id'))->delete();
            $caseInfo = CourtCase::create([
                'order_id' => session('order_id'),
                'case_no' => $req->input('c_num'),
                'case_title' => $req->input('c_ti'),
                'jurisdiction' => $req->input('form_name') == 'subpoena_form' ? $courtId : $req->input('c_ju'),
                'attorney' => $req->input('c_at'),
            ]);
            
            $req->session()->put('case_id', $caseInfo->id);
            
            $order->case_id = $caseInfo->id;
            $order->court_zipcode = $req->court_zipcode;
            $order->ca_court = $req->ca_court;
            $order->applicant_name = $req->applicant_name;
            $order->attorney_for = $req->attorney_type;
            $order->other_applicant_type = $req->other_applicant_type;
            $order->user_id = $user_id;
            $order->non_ca_court_address = $req->input('foreign_address');
            $order->non_ca_court = $courtId;
            $order->city = $req->input('foreign_city');
            $order->state = $req->input('foreign_state');
            $order->zipcode = $req->input('foreign_zipcode');
            $order->country = $req->input('foreign_country');
            $order->plaintiff_name = $req->input('plaintiff_name');
            $order->defendant_name = $req->input('defendant_name');
            $order->save();
        }

        if ($req->input('form_name') == 'subpoena_form') 
        {
            $party = party::where('order_id', session('order_id'))->where('role', 'Plaintiff')->first();
            if (empty($party)) {
                $party = new Party();
            }
            $party->order_id = session('order_id');
            $party->case_no = $req->input('c_num');
            $party->type = 'Organization';
            $party->role = 'Plaintiff';
            $party->role_type = 'plaintiff';
            $party->name = $req->input('plaintiff_name');
            $party->sfx = 'default';
            $party->l_client = 'no';
            $party->save();
            
            $party = party::where('order_id', session('order_id'))->where('role', 'Defendant')->first();
            if (empty($party)) {
                $party = new Party();
            }
            $party->order_id = session('order_id');
            $party->case_no = $req->input('c_num');
            $party->type = 'Organization';
            $party->role = 'Defendant';
            $party->role_type = 'defendant';
            $party->name = $req->input('defendant_name');
            $party->sfx = 'default';
            $party->l_client = 'no';
            $party->save();
        }

        if(session()->has('attorney_unique_id'))
        {
            $orderAttorneyAddress = OrderAttorneyAddress::where('unique_id', session('attorney_unique_id'))->first();
            $orderAttorneyAddress->order_id = session('order_id');
            $orderAttorneyAddress->unique_id = null;
            $orderAttorneyAddress->save();
            session()->forget('attorney_unique_id');

        }else if(session()->has('order_id'))
        {
            $attorney_info = Attorney::where('name', $req->input('c_at'))->first();
            $orderAttorneyAddress = OrderAttorneyAddress::where('order_id', session('order_id'))->first();
            
            if(!$orderAttorneyAddress){
                $orderAttorneyAddress = new OrderAttorneyAddress();
            }
            $orderAttorneyAddress->order_id = session('order_id');
            $orderAttorneyAddress->name = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->name : $attorney_info->name) : $attorney_info->name;
            $orderAttorneyAddress->b_id = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->b_id : $attorney_info->b_id) : $attorney_info->b_id;
            $orderAttorneyAddress->firm_name = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->firm_name : $attorney_info->firm_name) : $attorney_info->firm_name;
            $orderAttorneyAddress->email = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->email : $attorney_info->email) : $attorney_info->email;
            $orderAttorneyAddress->phone = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->phone : $attorney_info->phone) : $attorney_info->phone;
            $orderAttorneyAddress->address = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->address : $attorney_info->street_address) : $attorney_info->street_address;
            $orderAttorneyAddress->state = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->state : $attorney_info->state) : $attorney_info->state;
            $orderAttorneyAddress->zip = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->zip : $attorney_info->zip) : $attorney_info->zip;
            $orderAttorneyAddress->city = $orderAttorneyAddress ? ($attorney_info->id == $orderAttorneyAddress->attorney_id ? $orderAttorneyAddress->city : $attorney_info->city) : $attorney_info->city;
            $orderAttorneyAddress->attorney_id = $attorney_info->id;
            $orderAttorneyAddress->save();
        }
    }

    public function get_case($ccase)
    {
        $data = CourtCase::where('case_no', $ccase)->first();
        
        if( !empty($data) )
        {
            $data->attorneyRow = Attorney::where("name", $data->attorney)->first();
            $data->order = order::find($data->order_id);
        }   

        return response()->json($data);
    }

    public function get_case_subpoena($ccase){
        $data = CourtCase::where('case_no', $ccase)->first();
        
        if( !empty($data) )
        {
            $data->attorneyRow = Attorney::where("name", $data->attorney)->first();
        }   

        return response()->json($data);
    }

    public function previous_step( Request $req )
    {
        $step = session('step');
        
        if( !empty($step) && $step != 1 ) {
            $req->session()->put('step',  --$step);
        }    
    }
}