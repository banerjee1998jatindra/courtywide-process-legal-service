<?php

namespace App\Http\Controllers;

use SoapFault;
use SoapClient;
use App\Models\admin;
use App\Models\Attorney;
use App\Models\OrderAttorneyAddress;
use App\Models\State;
use App\Models\AdminInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Bugsnag\BugsnagLaravel\Facades\Bugsnag;

class AttorneyController extends Controller
{
    public function update_attorney(Request $req)
    {
        $attorney = Attorney::find($req->input('s_id'));

        if(session()->has('order_id')){
            $orderAttorneyAddress = OrderAttorneyAddress::where('order_id', session('order_id'))->first();
            $orderAttorneyAddress->order_id = session('order_id');
            $orderAttorneyAddress->unique_id = null;
        }else{
            if(session()->has('attorney_unique_id'))
            {
                $orderAttorneyAddress = OrderAttorneyAddress::where('unique_id', session('attorney_unique_id'))->first();
            }else{
                $orderAttorneyAddress = new OrderAttorneyAddress();
                $unique_id = rand(1000, 9999) . now()->format('YmdHis');
                $req->session()->put('attorney_unique_id', $unique_id);
                $orderAttorneyAddress->unique_id = $unique_id;
            }
        }
        $orderAttorneyAddress->name = $req->s_name;
        $orderAttorneyAddress->b_id = $req->s_bid;
        $orderAttorneyAddress->firm_name = $req->s_afm;
        $orderAttorneyAddress->email = $req->s_em;
        $orderAttorneyAddress->phone = $req->s_ph;
        $orderAttorneyAddress->attorney_id = $attorney->id;
        $orderAttorneyAddress->address = $req->s_fa;
        $orderAttorneyAddress->state = $req->s_state;
        $orderAttorneyAddress->zip = $req->s_zip;
        $orderAttorneyAddress->city = $req->s_city;
        $orderAttorneyAddress->save();

        return response()->json([
            'status' => true
        ]);
    }
    
    public function subpoena_update_attorney(Request $req)
    {
        $attorney = Attorney::find($req->input('s_id'));

        if(session()->has('order_id')){
            $orderAttorneyAddress = OrderAttorneyAddress::where('order_id', session('order_id'))->first();
            $orderAttorneyAddress->order_id = session('order_id');
            $orderAttorneyAddress->unique_id = null;
        }else{
            if(session()->has('attorney_unique_id'))
            {
                $orderAttorneyAddress = OrderAttorneyAddress::where('unique_id', session('attorney_unique_id'))->first();
            }else{
                $orderAttorneyAddress = new OrderAttorneyAddress();
                $unique_id = rand(1000, 9999) . now()->format('YmdHis');
                $req->session()->put('attorney_unique_id', $unique_id);
                $orderAttorneyAddress->unique_id = $unique_id;
            }
        }
        $orderAttorneyAddress->name = $req->s_name;
        $orderAttorneyAddress->b_id = $req->s_bid;
        $orderAttorneyAddress->firm_name = $req->s_afm;
        $orderAttorneyAddress->email = $req->s_em;
        $orderAttorneyAddress->phone = $req->s_ph;
        $orderAttorneyAddress->attorney_id = $attorney->id;
        $orderAttorneyAddress->address = $req->s_fa;
        $orderAttorneyAddress->state = $req->s_state;
        $orderAttorneyAddress->zip = $req->s_zip;
        $orderAttorneyAddress->city = $req->s_city;
        $orderAttorneyAddress->save();

        return response()->json([
            'status' => true
        ]);
    }

    public function add_attorney(Request $req)
    {
        $rules = [
            'fname' => 'required',
            'lname' => 'required',
            'email' => 'required|email',
            'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'b_id' => 'required',
            'firm_name' => 'required',
            'street_address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip' => 'required',
            'pass' => 'required|min:4',
            'cpass' => 'required|min:4|same:pass',
        ];

        $messages = [
            'required' => 'The :attribute field is required.',
            'in' => 'Invalid value for :attribute.',
            'required_if' => 'The :attribute field is required',
            'user_id.required' => 'The user field is required.',
            // Add more custom messages as needed
        ];

        $user_id = '';
        if(session('admin_role') == admin::ROLE_STAFF || session('admin_role') == admin::ROLE_OWNER_ADMIN){
            $user_id = session('admin_id');
        }else{
            $rules['user_id'] = 'required';
            $user_id = $req->input('user_id');
        }

        $validator = Validator::make($req->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $admin = admin::create([
            'owner_id' => $user_id,
            'attorney' => true,
            'role' => admin::ROLE_STAFF,
            'verified' => 1,
            'password' => Hash::make($req->input('pass')),
            'name' => $req->input('fname') . ' ' . $req->input('lname'),
            'email' => $req->input('email'),
            'phone' => $req->input('phone'),
        ]);
        
        $attorney = Attorney::create([
            'admin_id' => $admin->id,
            'owner_id' => $user_id,
            'temp_password' => $req->input('pass'),
            'password' => Hash::make($req->input('pass')),
            'name' => $req->input('fname') . ' ' . $req->input('lname'),
            'email' => $req->input('email'),
            'phone' => $req->input('phone'),
            'b_id' => $req->input('b_id'),
            'firm_name' => $req->firm_name,
            'street_address' => $req->street_address,
            'city' => $req->city,
            'state' => $req->state,
            'zip' => $req->zip,
        ]);

        $data = [
            'id' => $attorney->id,
            'name' => $req->input('fname') . ' ' . $req->input('lname'),
            'email' => $req->input('email'),
            'phone' => $req->input('phone'),
            'b_id' => $req->input('b_id'),
            'firm_name' => $req->firm_name,
            'street_address' => $req->street_address,
            'city' => $req->city,
            'state' => $req->state,
            'zip' => $req->zip,
        ];

        Mail::send('client.mail.welcome', ['type' => 'Attorney', 'pass' => $req->pass, 'name' => $req->fname . ' ' . $req->lname, 'email' => $req->email, 'id' => $admin->id], function ($message) use ($req) {
            $message->to($req->email)->subject("Welcome to Countrywide Process");
        });

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function get_attorney($id)
    {
        if(session()->has('order_id')){
            $data = OrderAttorneyAddress::where('attorney_id', $id)->where('order_id',session('order_id'))->first();
            $table = 'orderAttorneyAddress';
            if(!$data)
            {
                $data = Attorney::where('id', $id)->first();
                $table = 'attorney';
            }
        }else{
            if(session()->has('attorney_unique_id'))
            {
                $data = OrderAttorneyAddress::where('attorney_id', $id)->where('unique_id',session('attorney_unique_id'))->first();
                $table = 'orderAttorneyAddress';
                if(!$data)
                {
                    $data = Attorney::where('id', $id)->first();
                    $table = 'attorney';
                }
            }else{
                $data = Attorney::where('id', $id)->first();
                $table = 'attorney';
            }
        }
        return response()->json(['data'=>$data, 'table'=>$table]);
    }

    public function subpoena_add_attorney(Request $req)
    {
        $rules = [
            'fname' => 'required',
            'lname' => 'required',
            'email' => 'required|email',
            'phone' => 'required|regex:/^([0-9\s\-\+\(\)]*)$/|min:10',
            'b_id' => 'required',
            'firm_name' => 'required',
            'street_address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip' => 'required',
            'pass' => 'required|min:4',
            'cpass' => 'required|min:4|same:pass',
        ];

        $messages = [
            'required' => 'The :attribute field is required.',
            'in' => 'Invalid value for :attribute.',
            'required_if' => 'The :attribute field is required',
            // Add more custom messages as needed
        ];

        $validator = Validator::make($req->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }

        $admin = admin::create([
            'owner_id' => session('admin_id'),
            'attorney' => true,
            'role' => admin::ROLE_STAFF,
            'verified' => 1,
            'password' => Hash::make($req->input('pass')),
            'name' => $req->input('fname') . ' ' . $req->input('lname'),
            'email' => $req->input('email'),
            'phone' => $req->input('phone'),
        ]);
        
        $attorney = Attorney::create([
            'admin_id' => $admin->id,
            'owner_id' => session('admin_id'),
            'temp_password' => $req->input('pass'),
            'password' => Hash::make($req->input('pass')),
            'name' => $req->input('fname') . ' ' . $req->input('lname'),
            'email' => $req->input('email'),
            'phone' => $req->input('phone'),
            'b_id' => $req->input('b_id'),
            'firm_name' => $req->firm_name,
            'street_address' => $req->street_address,
            'city' => $req->city,
            'state' => $req->state,
            'zip' => $req->zip,
        ]);

        $state_details = State::where('name', $req->state)->first();

        $data = [
            'id' => $attorney->id,
            'name' => $req->input('fname') . ' ' . $req->input('lname'),
            'email' => $req->input('email'),
            'phone' => $req->input('phone'),
            'b_id' => $req->input('b_id'),
            'firm_name' => $req->firm_name,
            'street_address' => $req->street_address,
            'city' => $req->city,
            'state' => $req->state,
            'state_code' => $state_details->code,
            'zip' => $req->zip,
        ];

        Mail::send('client.mail.welcome', ['type' => 'Attorney', 'pass' => $req->pass, 'name' => $req->fname . ' ' . $req->lname, 'email' => $req->email, 'id' => $admin->id], function ($message) use ($req) {
            $message->to($req->email)->subject("Welcome to Countrywide Process");
        });

        return response()->json([
            'status' => true,
            'data' => $data
        ]);
    }

    public function subpoena_get_attorney($id){
        if(session()->has('order_id')){
            $data = OrderAttorneyAddress::with('state_details')->where('attorney_id', $id)->where('order_id',session('order_id'))->first();
            $table = 'orderAttorneyAddress';
            if(!$data)
            {
                $data = Attorney::with('state_details')->where('id', $id)->first();
                $table = 'attorney';
            }
        }else{
            if(session()->has('attorney_unique_id'))
            {
                $data = OrderAttorneyAddress::with('state_details')->where('attorney_id', $id)->where('unique_id',session('attorney_unique_id'))->first();
                $table = 'orderAttorneyAddress';
                if(!$data)
                {
                    $data = Attorney::with('state_details')->where('id', $id)->first();
                    $table = 'attorney';
                }
            }else{
                $data = Attorney::with('state_details')->where('id', $id)->first();
                $table = 'attorney';
            }
        }
        return response()->json(['data'=>$data, 'table'=>$table]);
    }
}
