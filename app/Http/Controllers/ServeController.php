<?php

namespace App\Http\Controllers;

use App\Helpers\BusinessDayHelper;
use App\Helpers\CustomHelpers;
use App\Models\City;
use App\Models\CourtCase;
use App\Models\JobType;
use App\Models\order;
use App\Models\OrderJobSettings;
use App\Models\OrderJobsStatus;
use App\Models\party;
use App\Models\OrderSettings;
use App\Models\PriceZone;
use App\Models\ProcessServer;
use Illuminate\Http\Request;
use App\Models\serve;
use App\Models\State;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;
class ServeController extends Controller
{
    public function add_serve(Request $req)
    {
        $caseInfo = CourtCase::find(session('case_id'));
        $order = order::find(session('order_id'));
        $checkNewPartyLClient = party::where('id', $order->l_client)->where('order_id', session('order_id'))->first();
        if (!empty(session('case_id'))) {
            if (!empty($caseInfo->case_no)) {
                $oldParties = party::where('case_no', $caseInfo->case_no)
                    ->where('order_id', '!=', session('order_id'))
                    ->where('serve_party', 1)
                    ->get();
                foreach($oldParties as $party){
                    $checkParty = party::where('order_id', session('order_id'))
                        ->where('case_no', $caseInfo->case_no)
                        ->where('name', $party->name)
                        ->first();
                    if(!$checkParty){
                        $newParty = party::create([
                            'order_id' => session('order_id'),
                            'case_no' => $caseInfo->case_no,
                            'type' => $party->type,
                            'role' => $party->role,
                            'role_type' => $party->role_type,
                            'name' => $party->name,
                            'sfx' => $party->sfx,
                            'l_client' => $checkNewPartyLClient ? 'no' : $party->l_client,
                            'b_code' => $checkNewPartyLClient ? null : $party->b_code,
                            'serve_party' => 0,
                            'existing_party_id' => $party->id,
                        ]);
                        if(!$checkNewPartyLClient){
                            if($newParty->l_client == 'yes'){
                                $order->l_client = $newParty->id;
                                $order->b_code = $newParty->b_code;
                                $order->save();
                            }
                        }                        
                    }
                }
            }
        }

        $parties = party::where('order_id', session('order_id'))->get();
        $plaintiffCount = 0;
        $defendantCount = 0;
        $count_l_client = 0;

        foreach ($parties as $party) {
            if ($party->role_type === 'plaintiff') {
                $plaintiffCount++;
            } elseif ($party->role_type === 'defendant') {
                $defendantCount++;
            }
            if($party->l_client == 'yes'){
                $count_l_client++;
            }
        }

        if ($plaintiffCount < 1 || $defendantCount < 1) {
            return response()->json([
                'success' => false,
                'message' => 'You must have at least one Plaintiff and one Defendant.',
            ]);
        }
        $order = order::find(session('order_id'));
        if(empty($order->l_client) || $order->l_client == null){
            return response()->json([
                'success' => false,
                'message' => 'You must have at least one lead Client of any parties.',
            ]);
        }

        $req->session()->put('step', 3);
        $caseInfo = CourtCase::find(session('case_id'));
        $order->step = 3;

        $insertedData = [];

        $order->save();
        if(!$req->input('serve_id')){
            $servee = serve::where('order_id',session('order_id'))->delete();
        }
        foreach ($req->input('party') as $index => $value) {

            $checkNewParty = party::where('order_id', session('order_id'))
                ->where('case_no', $caseInfo->case_no)
                ->where('name', $req->input('party')[$index])
                ->first();

            if (!$checkNewParty) {
                $checkNewParty = party::create([
                    'order_id' => session('order_id'),
                    'case_no' => $caseInfo->case_no,
                    'name' => $req->input('party')[$index],
                    'sfx' => '',
                    'l_client' => 'no',
                    'role' => $req->input('role')[$index],
                    'type' => $parties->where('name',$req->input('party')[$index])->first() ? $parties->where('name',$req->input('party')[$index])->first()->type : 'person',
                    'role_type' => $req->input('servee_role_type')[$index],
                ]);
            }
            $existingData = '';
            if (isset($req->input('serve_id')[$index]) && !empty($req->input('serve_id')[$index])) {

                $existingData = serve::find($req->input('serve_id')[$index]);
            }
            $suffix = !empty($checkNewParty->sfx) ? ', '.$checkNewParty->sfx : '';
            if (!$existingData) {
                $newServe = serve::create([
                    'order_id' => session('order_id'),
                    'party_id' => $checkNewParty->id,
                    'p_t_serve' => $req->input('party')[$index].$suffix,
                    'role_type' => $req->input('servee_role_type')[$index],
                    'role' => $req->input('role')[$index],
                    'agent' => $req->input('agent')[$index],
                    'status' => 0,
                ]);
                $insertedData[] = $newServe;
            }else{
                $existingData->party_id = $req->input('party_id')[$index];
                $existingData->p_t_serve = $req->input('party')[$index].$suffix;
                $existingData->role_type = $req->input('servee_role_type')[$index];
                $existingData->role = $req->input('role')[$index];
                $existingData->agent =  $req->input('agent')[$index];
                $existingData->update();
                $insertedData[] = $existingData;
            }
        }
        return response()->json($insertedData);
    }

    public function subpoena_add_serve(Request $req)
    {

        $parties  = party::where('order_id', session('order_id'))
                    ->get();
        $order = order::find(session('order_id'));

        $plaintiffCount = 0;
        $defendantCount = 0;
        $count_l_client = 0;

        foreach ($parties as $party) {
            if ($party->role_type === 'plaintiff') {
                $plaintiffCount++;
            } elseif ($party->role_type === 'defendant') {
                $defendantCount++;
            }
            if($party->l_client == 'yes'){
                $count_l_client++;
            }
        }

        if ($plaintiffCount < 1 || $defendantCount < 1) {
            return response()->json([
                'success' => false,
                'message' => 'You must have at least one Plaintiff and one Defendant.',
            ]);
        }

        if($order->order_type == order::TYPE_PROCESS_SERVING){
            if($count_l_client == 0){
                return response()->json([
                    'success' => false,
                    'message' => 'You must have at least one lead Client of any parties.',
                ]);
            }
        }

        $req->session()->put('step', 3);
        $caseInfo = CourtCase::find(session('case_id'));
        $order->step = 3;

        $insertedData = [];

        $order->save();
        if(!$req->input('serve_id')){
            $servee = serve::where('order_id',session('order_id'))->delete();
        }
        foreach ($req->input('party') as $index => $value) {

            $checkNewParty = party::where('order_id', session('order_id'))
                ->where('case_no', $caseInfo->case_no)
                ->where('name', $req->input('party')[$index])
                ->first();

            if (!$checkNewParty) {
                $newServe = party::create([
                    'order_id' => session('order_id'),
                    'case_no' => $caseInfo->case_no,
                    'name' => $req->input('party')[$index],
                    'role' => $req->input('role')[$index]
                ]);
            }

            $existingData = '';
            if (isset($req->input('serve_id')[$index]) && !empty($req->input('serve_id')[$index])) {
                $existingData = serve::find($req->input('serve_id')[$index]);
            }
            
            if (!$existingData) {
                $newServe = serve::create([
                    'order_id' => session('order_id'),
                    'p_t_serve' => $req->input('party')[$index],
                    'role_type' => $req->input('servee_role_type')[$index],
                    'role' => $req->input('role')[$index],
                    'agent' => $req->input('agent')[$index],
                    'status' => 0,
                ]);
                $insertedData[] = $newServe;
            }else{
                $existingData->p_t_serve = $req->input('party')[$index];
                $existingData->role_type = $req->input('servee_role_type')[$index];
                $existingData->role = $req->input('role')[$index];
                $existingData->agent =  $req->input('agent')[$index];
                $existingData->update();
            }
        }
        return response()->json($insertedData);
    }

    public function upd_sere(Request $request)
    {
        // Retrieve the data from the form inputs
        $sIdArray = $request->input('s_id_s');
        $sAddArray = $request->input('s_add');
        $sTzArray = $request->input('s_t_z');
        $hTimeArray = $request->input('h_time');
        $dptArray = $request->input('dpt');
        $wFeeArray = $request->input('w_fee');
        $proofArray = $request->input('proof');
        $sInstructionArray = $request->input('s_instruction');

        // Loop through the arrays and update the records
        foreach ($sIdArray as $index => $sId) {
            $record = Serve::find($sId);

            if ($record) {
                $record->address = $sAddArray[$index];
                $record->timezone = $sTzArray[$index];
                $record->h_date = $hTimeArray[$index];
                $record->dept = $dptArray[$index];
                $record->w_fee = $wFeeArray[$index];
                $record->proof = $proofArray[$index];
                $record->s_inst = $sInstructionArray[$index];
                $record->save();
            }
        }

        return true;
    }

    public function del_serves(Request $req, $id)
    {
        if ($req->ajax()) {
            $model = serve::find($id);
            $model->delete();
            return true;
        }
        return abort(404);
    }

    public function upd_serve(Request $request)
    {
        $errors = []; // Collect all errors

        foreach ($request->input('business_type') as $key => $types) {
            foreach ($types as $index => $type) {
                // Generate the error key as error_{{ $index }}
                $errorKey = "error_$key";

                // Check for Business type requiring a business name
                if ($type === 'Business' && empty($request->input("s_add_business_name.$key.$index"))) {
                    $errors[$errorKey][] = 'Business name is required.';
                }

                // Validate address and associated fields
                $address = $request->input("s_add.$key.$index");

                if (!empty($address)) {
                    $state = $request->input("state.$key.$index");
                    $city = $request->input("city.$key.$index");
                    $zip = $request->input("zip.$key.$index");

                    // Check if any of the associated fields are empty
                    if (empty($state) || empty($city) || empty($zip)) {
                        $errors[$errorKey][] = 'Provide a proper address with state, city, ZIP.';
                    }
                } else {
                    $errors[$errorKey][] = 'Address is required.';
                }
            }
        }


        // Return all collected errors in a single response
        if (!empty($errors)) {
            return response()->json(['errors' => $errors], 422);
        }

        
        $caseInfo = CourtCase::find(session('case_id'));
        $order_details = order::find(session('order_id'));
        // Retrieve the data from the form inputs
        $sIdArray = $request->input('s_id_s');
        $mailReceiptArray = $request->input('mail_receipt');
        $sAddArray = $request->input('s_add');
        $sNameArray = $request->input('s_add_business_name');
        $sStateArray = $request->input('state');
        $sUnitArray = $request->input('unit');
        $sZipArray = $request->input('zip');
        $sCityArray = $request->input('city');
        $sTypeArray = $request->input('business_type');
        $sTzArray = $request->input('s_t_z');
        $hTimeArray = $request->input('h_time');
        $hTimeSameArray = $request->input('hearing_datesame');
        $servePhoneNumberArray = CustomHelpers::cleanPhoneInput($request->input('serve_phone'));
        $dptArray = $request->input('dpt');
        $proofArray = $request->input('proof');
        $notarizeArray = $request->input('notarize');
        $sInstructionArray = $request->input('s_instruction');
        $depositionArray = $request->input('deposition_officer');
        $depositiondateArray = $request->input('deposition_date');
        $depositiontimeArray = $request->input('deposition_time');
        $depositionaddressArray = $request->input('deposition_address');

        if (isset($sIdArray)) {
            $c = 1;
            foreach ($sIdArray as $index => $sId) {
                if ($index == 0 && !empty($hTimeSameArray[$sId])) {
                    $first_servee_h_time = isset($hTimeArray[$index]) ? $hTimeArray[$index] : null;
                }
                $record = Serve::find($sId);
                if ($record) {

                    $record->address = json_encode($sAddArray[$sId]);
                    $record->type = json_encode($sTypeArray[$sId]);
                    $record->business_name = json_encode($sNameArray[$sId]);
                    $record->state = json_encode($sStateArray[$sId]);
                    $record->unit = json_encode($sUnitArray[$sId]);
                    $record->zip = json_encode($sZipArray[$sId]);
                    $record->city = json_encode($sCityArray[$sId]);
                    $record->timezone = $sTzArray[$index];
                    if ($index > 0) {
                        if (!empty($hTimeSameArray[$sId])) {
                            $record->h_date = $first_servee_h_time;
                        }
                    }
                    if ($order_details->order_type == order::TYPE_PROCESS_SERVING) {
                        $record->hearing_datetime = isset($hTimeArray[$index]) ? $hTimeArray[$index] : null;
                        $record->dept = isset($dptArray[$index]) ? $dptArray[$index] : null;
                    }
                    $record->phone_number = $servePhoneNumberArray[$index];
                    $record->w_fee = $request->input('w_fee_' . $c);
                    $record->w_fee_amount = !empty($request->input('w_fee_amount_' . $c))  ? $request->input('w_fee_amount_' . $c) : null;

                    if (isset($mailReceiptArray[$c])) {
                        $record->mail_receipt = $mailReceiptArray[$c] == 'Yes' ? 'Yes' : 'No';
                    }
        

                    $record->file_proof = isset($proofArray[$index]) ? 'yes' : 'no';
                    $record->notarize = isset($notarizeArray[$index]) ? 'yes' : 'no';
                    $record->s_inst = $sInstructionArray[$index];
                    $record->save();
                    
                    $order = order::where('id',session('order_id'))->first();
                    if($order->order_type == order::TYPE_SUBPOENA_FORM){
                        
                        $ordersetting = OrderSettings::where('order_id',session('order_id'))->where('servee_id',$sId)->get();
                        foreach($ordersetting as $orderdata){
                            $orderdata->deposition_officer = $depositionArray[$index] ?? null;
                            $orderdata->deposition_date = $depositiondateArray[$index] ?? null;
                            $orderdata->deposition_time = $depositiontimeArray[$index] ?? null;
                            $orderdata->deposition_address = $depositionaddressArray[$index] ?? null;
                            $orderdata->save();
                        }
                   
                    }
                }

                if (isset($proofArray[$index])) {
                    $orderJobStatus = OrderJobsStatus::where('order_id', session('order_id'))->where('servee_id', $sId)->first();
                    if (!empty($orderJobStatus)) {
                        $orderJobSettings = OrderJobSettings::where('order_job_status_id', $orderJobStatus->id)->first();
                        if (!empty($orderJobSettings)) {
                            $orderJobSettings = new OrderJobSettings();
                        }
                        $orderJobSettings->order_job_status_id = $orderJobStatus->id;
                        $orderJobSettings->keys = 'file_proof';
                        $orderJobSettings->value = 1;

                        $orderJobSettings->save();
                    }
                }
                
            
                $values['give_testimony'] = $request->input('give_testimony')[$sId] ?? '';
                $values['copy_material'] = $request->input('copy_material')[$sId] ?? '';
                $values['inspect_premises'] = $request->input('inspect_premises')[$sId] ?? '';
                
                foreach ($values as $key => $value) {
                    $ordersave = OrderSettings::where('order_id', session('order_id'))->where('servee_id', $sId)->where('keys', $key)->first();
                    if (empty($ordersave)) {
                        $ordersave = new OrderSettings();
                    }
                    $ordersave->order_id = session('order_id');
                    $ordersave->servee_id = $sId;
                    $ordersave->keys = $key;
                    $ordersave->value = $value;
                    $ordersave->deposition_officer = $depositionArray[$index] ?? null;
                    $ordersave->deposition_date = $depositiondateArray[$index] ?? null;
                    $ordersave->deposition_time = $depositiontimeArray[$index] ?? null;
                    $ordersave->deposition_address = $depositionaddressArray[$index] ?? null;
                    $ordersave->save();
                }
                $c++;
            }
        } else {
            $records = Serve::where('order_id', session('order_id'))->get();

            $c = 1;
            foreach( $sAddArray as $index => $sId )
            {
                foreach ($records as $key => $record) 
                {
                    $record->address = json_encode($sAddArray[$index]);
                    $record->type = json_encode($sTypeArray[$index]);
                    $record->business_name = json_encode($sNameArray[$index]);
                    $record->state = json_encode($sStateArray[$index]);
                    $record->unit = json_encode($sUnitArray[$index]);
                    $record->zip = json_encode($sZipArray[$index]);
                    $record->city = json_encode($sCityArray[$index]);
                    $record->h_date = isset($hTimeArray[$index]) ? $hTimeArray[$index] : null;
                    if ($order_details->order_type == order::TYPE_PROCESS_SERVING) {
                        $record->hearing_datetime = isset($hTimeArray[$index]) ? $hTimeArray[$index] : null;
                        $record->dept = isset($dptArray[$index]) ? $dptArray[$index] : null;
                    }
                    $record->timezone = $sTzArray[$index];
                    $record->phone_number = $servePhoneNumberArray[$index];
                    $record->w_fee = $request->input('w_fee_' . session('order_id'));
                    $record->w_fee_amount = !empty($request->input('w_fee_amount_' . session('order_id'))) ? $request->input('w_fee_amount_' . session('order_id')) : null;

                    if (isset($mailReceiptArray[$index])) {
                        $record->mail_receipt = $mailReceiptArray[$index] == 'Yes' ? 'Yes' : 'No';
                    }
        
                    $record->file_proof = isset($proofArray) ? 'yes' : 'no';
                    $record->notarize = isset($notarizeArray) ? 'yes' : 'no';
                    $record->s_inst = $sInstructionArray[$index];
                    $record->save();

                    $order = order::where('id',session('order_id'))->first();

                    if($order->order_type == order::TYPE_SUBPOENA_FORM){
                        
                        $ordersetting = OrderSettings::where('order_id',session('order_id'))->where('servee_id',$record->id)->get();
                        foreach($ordersetting as $orderdata){
                            $orderdata->deposition_officer = $depositionArray[$index] ?? null;
                            $orderdata->deposition_date = $depositiondateArray[$index] ?? null;
                            $orderdata->deposition_time = $depositiontimeArray[$index] ?? null;
                            $orderdata->deposition_address = $depositionaddressArray[$index] ?? null;
                            $orderdata->save();
                        }
                   
                    }

                    if (isset($proofArray[$index])) {
                        $orderJobStatus = OrderJobsStatus::where('order_id', session('order_id'))->where('servee_id', $record->id)->first();
                        if (!empty($orderJobStatus)) {
                            $orderJobSettings = OrderJobSettings::where('order_job_status_id', $orderJobStatus->id)->first();
                            if (!empty($orderJobSettings)) {
                                $orderJobSettings = new OrderJobSettings();
                            }
                            $orderJobSettings->order_job_status_id = $orderJobStatus->id;
                            $orderJobSettings->keys = 'file_proof';
                            $orderJobSettings->value = 1;
    
                            $orderJobSettings->save();
                        }
                    }
                    
                
                    $values['give_testimony'] = $request->input('give_testimony')[$index] ?? '';
                    $values['copy_material'] = $request->input('copy_material')[$index] ?? '';
                    $values['inspect_premises'] = $request->input('inspect_premises')[$index] ?? '';
                    
                    foreach ($values as $key => $value) {
                        $ordersave = OrderSettings::where('order_id', session('order_id'))->where('servee_id', $record->id)->where('keys', $key)->first();
                        if (empty($ordersave)) {
                            $ordersave = new OrderSettings();
                        }
                        $ordersave->order_id = session('order_id');
                        $ordersave->servee_id = $record->id;
                        $ordersave->keys = $key;
                        $ordersave->value = $value;
                        $ordersave->deposition_officer = $depositionArray[$index] ?? null;
                        $ordersave->deposition_date = $depositiondateArray[$index] ?? null;
                        $ordersave->deposition_time = $depositiontimeArray[$index] ?? null;
                        $ordersave->deposition_address = $depositionaddressArray[$index] ?? null;
                        $ordersave->save();
                    }
                }

                
                $c++;
            }
               
        }

        $request->session()->put('step', 5);
        $order = order::find(session('order_id'));
        $order->step = 5;
        $order->save();

        return true;
    }

    public function subpoena_upd_serve(Request $request)
    {
        $errors = []; // Collect all errors

        foreach ($request->input('business_type') as $key => $types) {
            foreach ($types as $index => $type) {
                // Generate the error key as error_{{ $index }}
                $errorKey = "error_$key";

                // Check for Business type requiring a business name
                if ($type === 'Business' && empty($request->input("s_add_business_name.$key.$index"))) {
                    $errors[$errorKey][] = 'Business name is required.';
                }

                // Validate address and associated fields
                $address = $request->input("s_add.$key.$index");

                if (!empty($address)) {
                    $state = $request->input("state.$key.$index");
                    $city = $request->input("city.$key.$index");
                    $zip = $request->input("zip.$key.$index");

                    // Check if any of the associated fields are empty
                    if (empty($state) || empty($city) || empty($zip)) {
                        $errors[$errorKey][] = 'Provide a proper address with state, city, ZIP.';
                    }
                } else {
                    $errors[$errorKey][] = 'Address is required.';
                }
            }
        }


        if(!$request->give_testimony && !$request->copy_material && !$request->inspect_premises){
            $errors['error'] = 'Please select at least one of the following options: Give testimony, Copy material, or Inspect premises.';
        }

        foreach ($request->s_instruction as $index => $instruction) {
            if (isset($request->no_s_instructions[$index])) {
                if ($request->no_s_instructions[$index] !== 'on' && empty($instruction)) {
                    $errors['error_' . $index][] = 'Special Instructions is required.';
                }
            } else {
                if (empty($instruction)) {
                    $errors['error_' . $index][] = 'Special Instructions is required.';
                }
            }
        }
        // Return all collected errors in a single response
        if (!empty($errors)) {
            return response()->json(['errors' => $errors], 422);
        }

        
        $caseInfo = CourtCase::find(session('case_id'));
        // Retrieve the data from the form inputs
        $sIdArray = $request->input('s_id_s');
        $mailReceiptArray = $request->input('mail_receipt');
        $sAddArray = $request->input('s_add');
        $sNameArray = $request->input('s_add_business_name');
        $sStateArray = $request->input('state');
        $sUnitArray = $request->input('unit');
        $sZipArray = $request->input('zip');
        $sCityArray = $request->input('city');
        $sTypeArray = $request->input('business_type');
        $sTzArray = $request->input('s_t_z');
        $hTimeArray = $request->input('h_time');
        $hTimeSameArray = $request->input('hearing_datesame');
        $servePhoneNumberArray = CustomHelpers::cleanPhoneInput($request->input('serve_phone'));
        $dptArray = $request->input('dpt');
        $proofArray = $request->input('proof');
        $notarizeArray = $request->input('notarize');
        $sInstructionArray = $request->input('s_instruction');
        $depositionArray = $request->input('deposition_officer');
        $depositiondateArray = $request->input('deposition_date');
        $depositiontimeArray = $request->input('deposition_time');
        $depositionaddressArray = $request->input('deposition_address');

        if (isset($sIdArray)) {
            $c = 1;
            foreach ($sIdArray as $index => $sId) {
                if ($index == 0 && !empty($hTimeSameArray[$sId])) {
                    $first_servee_h_time = $hTimeArray[$index];
                }
                $record = Serve::find($sId);
                if ($record) {

                    $record->address = json_encode($sAddArray[$sId]);
                    $record->type = json_encode($sTypeArray[$sId]);
                    $record->business_name = json_encode($sNameArray[$sId]);
                    $record->state = json_encode($sStateArray[$sId]);
                    $record->unit = json_encode($sUnitArray[$sId]);
                    $record->zip = json_encode($sZipArray[$sId]);
                    $record->city = json_encode($sCityArray[$sId]);
                    $record->timezone = $sTzArray[$index];
                    if ($index > 0) {
                        if (!empty($hTimeSameArray[$sId])) {
                            $record->h_date = $first_servee_h_time;
                        }
                    }
                    $record->phone_number = $servePhoneNumberArray[$index];
                    $record->w_fee = $request->input('w_fee_' . $c);
                    $record->w_fee_amount = !empty($request->input('w_fee_amount_' . $c))  ? $request->input('w_fee_amount_' . $c) : null;

                    if (isset($mailReceiptArray[$c])) {
                        $record->mail_receipt = $mailReceiptArray[$c] == 'Yes' ? 'Yes' : 'No';
                    }
        

                    $record->file_proof = isset($proofArray[$index]) ? 'yes' : 'no';
                    $record->notarize = isset($notarizeArray[$index]) ? 'yes' : 'no';
                    $record->s_inst = $sInstructionArray[$index];
                    $record->no_s_inst = isset($request->no_s_instructions[$index]) && $request->no_s_instructions[$index] == 'on' ? 1 : 0;
                    $record->court_document_status = $request->input('check_document_original_or_copy');
                    $record->save();
                    
                    $order = order::where('id',session('order_id'))->first();
                    if($order->order_type == order::TYPE_SUBPOENA_FORM){
                        
                        $ordersetting = OrderSettings::where('order_id',session('order_id'))->where('servee_id',$sId)->get();
                        foreach($ordersetting as $orderdata){
                            $orderdata->deposition_officer = $depositionArray[$index] ?? null;
                            $orderdata->deposition_date = $depositiondateArray[$index] ?? null;
                            $orderdata->deposition_time = $depositiontimeArray[$index] ?? null;
                            $orderdata->deposition_address = $depositionaddressArray[$index] ?? null;
                            $orderdata->save();
                        }
                   
                    }
                }

                if (isset($proofArray[$index])) {
                    $orderJobStatus = OrderJobsStatus::where('order_id', session('order_id'))->where('servee_id', $sId)->first();
                    if (!empty($orderJobStatus)) {
                        $orderJobSettings = OrderJobSettings::where('order_job_status_id', $orderJobStatus->id)->first();
                        if (!empty($orderJobSettings)) {
                            $orderJobSettings = new OrderJobSettings();
                        }
                        $orderJobSettings->order_job_status_id = $orderJobStatus->id;
                        $orderJobSettings->keys = 'file_proof';
                        $orderJobSettings->value = 1;

                        $orderJobSettings->save();
                    }
                }
                
            
                $values['give_testimony'] = $request->input('give_testimony')[$sId] ?? '';
                $values['copy_material'] = $request->input('copy_material')[$sId] ?? '';
                $values['inspect_premises'] = $request->input('inspect_premises')[$sId] ?? '';
                
                foreach ($values as $key => $value) {
                    $ordersave = OrderSettings::where('order_id', session('order_id'))->where('servee_id', $sId)->where('keys', $key)->first();
                    if (empty($ordersave)) {
                        $ordersave = new OrderSettings();
                    }
                    $ordersave->order_id = session('order_id');
                    $ordersave->servee_id = $sId;
                    $ordersave->keys = $key;
                    $ordersave->value = $value;
                    $ordersave->deposition_officer = $depositionArray[$index] ?? null;
                    $ordersave->deposition_date = $depositiondateArray[$index] ?? null;
                    $ordersave->deposition_time = $depositiontimeArray[$index] ?? null;
                    $ordersave->deposition_address = $depositionaddressArray[$index] ?? null;
                    $ordersave->save();
                }
                $c++;
            }
        } else {
            $records = Serve::where('order_id', session('order_id'))->get();
            
            $c = 1;
            foreach( $sAddArray as $index => $sId )
            {
                foreach ($records as $key => $record) 
                {
                    $record->address = json_encode($sAddArray[$index]);
                    $record->type = json_encode($sTypeArray[$index]);
                    $record->business_name = json_encode($sNameArray[$index]);
                    $record->state = json_encode($sStateArray[$index]);
                    $record->unit = json_encode($sUnitArray[$index]);
                    $record->zip = json_encode($sZipArray[$index]);
                    $record->city = json_encode($sCityArray[$index]);
                    $record->h_date = $hTimeArray[$index];
                    $record->dept = $dptArray[$index];
                    $record->timezone = $sTzArray[$index];
                    $record->phone_number = $servePhoneNumberArray[$index];
                    $record->w_fee = $request->input('w_fee_' . session('order_id'));
                    $record->w_fee_amount = !empty($request->input('w_fee_amount_' . session('order_id'))) ? $request->input('w_fee_amount_' . session('order_id')) : null;

                    if (isset($mailReceiptArray[$index])) {
                        $record->mail_receipt = $mailReceiptArray[$index] == 'Yes' ? 'Yes' : 'No';
                    }
        
                    $record->file_proof = isset($proofArray) ? 'yes' : 'no';
                    $record->notarize = isset($notarizeArray) ? 'yes' : 'no';
                    $record->s_inst = $sInstructionArray[$index];
                    $record->no_s_inst = isset($request->no_s_instructions[$index]) && $request->no_s_instructions[$index] == 'on' ? 1 : 0;
                    $record->court_document_status = $request->input('check_document_original_or_copy');
                    $record->save();

                    $order = order::where('id',session('order_id'))->first();

                    if($order->order_type == order::TYPE_SUBPOENA_FORM){
                        
                        $ordersetting = OrderSettings::where('order_id',session('order_id'))->where('servee_id',$record->id)->get();
                        foreach($ordersetting as $orderdata){
                            $orderdata->deposition_officer = $depositionArray[$index] ?? null;
                            $orderdata->deposition_date = $depositiondateArray[$index] ?? null;
                            $orderdata->deposition_time = $depositiontimeArray[$index] ?? null;
                            $orderdata->deposition_address = $depositionaddressArray[$index] ?? null;
                            $orderdata->save();
                        }
                   
                    }

                    if (isset($proofArray[$index])) {
                        $orderJobStatus = OrderJobsStatus::where('order_id', session('order_id'))->where('servee_id', $record->id)->first();
                        if (!empty($orderJobStatus)) {
                            $orderJobSettings = OrderJobSettings::where('order_job_status_id', $orderJobStatus->id)->first();
                            if (!empty($orderJobSettings)) {
                                $orderJobSettings = new OrderJobSettings();
                            }
                            $orderJobSettings->order_job_status_id = $orderJobStatus->id;
                            $orderJobSettings->keys = 'file_proof';
                            $orderJobSettings->value = 1;
    
                            $orderJobSettings->save();
                        }
                    }
                    
                
                    $values['give_testimony'] = $request->input('give_testimony')[$index] ?? '';
                    $values['copy_material'] = $request->input('copy_material')[$index] ?? '';
                    $values['inspect_premises'] = $request->input('inspect_premises')[$index] ?? '';
                    
                    foreach ($values as $key => $value) {
                        $ordersave = OrderSettings::where('order_id', session('order_id'))->where('servee_id', $record->id)->where('keys', $key)->first();
                        if (empty($ordersave)) {
                            $ordersave = new OrderSettings();
                        }
                        $ordersave->order_id = session('order_id');
                        $ordersave->servee_id = $record->id;
                        $ordersave->keys = $key;
                        $ordersave->value = $value;
                        $ordersave->deposition_officer = $depositionArray[$index] ?? null;
                        $ordersave->deposition_date = $depositiondateArray[$index] ?? null;
                        $ordersave->deposition_time = $depositiontimeArray[$index] ?? null;
                        $ordersave->deposition_address = $depositionaddressArray[$index] ?? null;
                        $ordersave->save();
                    }
                }

                
                $c++;
            }
               
        }

        $request->session()->put('step', 5);
        $order = order::find(session('order_id'));
        $order->step = 5;
        $order->save();

        return true;
    }

    public function getSelectedBusinessDayTime(Request $request)
    {
        $dateTime = $request->dateTime;
        $zipcode = $request->zipcode;
        $routine_date_time = BusinessDayHelper::getSelectedBusinessDayAndTime(96, $dateTime);
        $priority_date_time = BusinessDayHelper::getSelectedBusinessDayAndTime(72, $dateTime);
        $urgent_date_time = BusinessDayHelper::getSelectedBusinessDayAndTime(48, $dateTime);
        $on_demand_date_time = BusinessDayHelper::getSelectedBusinessDayAndTime(28, $dateTime);
                                            
        // Accessing prices for a specific order type
        $orderType = order::TYPE_SUBPOENA_FORM;

        $routine_price = config("prices.{$orderType}.routine");
        $urgent_price = config("prices.{$orderType}.urgent");
        $priority_price = config("prices.{$orderType}.priority");
        $on_demand_price = config("prices.{$orderType}.on_demand");

        $pricezone =  PriceZone::where('zip_code', $zipcode)->first();

        if (!empty($pricezone)) {
            $routine_price = $pricezone->routine;
            $urgent_price = $pricezone->urgent;
            $priority_price = $pricezone->priority;
            $on_demand_price = $pricezone->on_demand;
        }

        $routine_text = '<strong>Routine Service </strong> Attempt by <strong>'. $routine_date_time .'</strong> for '.$routine_price;
        $urgent_text = '<strong>Urgent Service </strong> Attempt by <strong>'. $urgent_date_time .'</strong> for '.$urgent_price;
        $priority_text = '<strong>Priority Service </strong> Attempt by <strong>'. $priority_date_time .'</strong> for '.$priority_price;
        $on_demand_text = '<strong>On Demand Service </strong> Attempt by <strong>'. $on_demand_date_time .'</strong> for '.$on_demand_price;

        $data = [           
            'routine_date_time' => $routine_date_time,
            'urgent_date_time' => $urgent_date_time,
            'priority_date_time' => $priority_date_time,
            'on_demand_date_time' => $on_demand_date_time,           
            'routine_text' => $routine_text,
            'urgent_text' => $urgent_text,
            'priority_text' => $priority_text,
            'on_demand_text' => $on_demand_text,
        ];
        return response()->json(['message' => 'Service Information Found', 'data' => $data]);
    }

    public function set_session(Request $req)
    {
        $key = $req->input('key');
        $value = $req->input('value');
        $req->session()->put($key, $value);
        return response()->json(['message' => 'Session value set successfully']);
    }

    
    public function processServers()
    {
        $serverInfo = ProcessServer::where('role', 'vendor')->get();
        $states = State::all();
        $jobTypes = JobType::all();

        return view('client.process-servers', compact('serverInfo', 'states', 'jobTypes'));
    }
}
