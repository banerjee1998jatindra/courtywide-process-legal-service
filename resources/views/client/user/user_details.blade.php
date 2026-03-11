<?php

use Carbon\Carbon;
use App\Models\OrderJobsStatus;
use App\Helpers\StringHelper;
?>
@extends('commons.main')
@section('content')
    <section class="orderMain">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-6">
                    <strong>Account Status: {{ ($adminData->account_status) ? \App\Models\admin::ACCOUNT_STATUS_ACTIVE : \App\Models\admin::ACCOUNT_STATUS_INACTIVE }}</strong>
                    <strong>Created: {{ $adminData->created_at }}</strong>
                    <strong>Last Modified: {{ $adminData->updated_at }}</strong>
                </div>
                <div class="col-sm-12 mainTabs">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link {{ $activeTab == 'profile' ? 'active' : '' }}"
                                data-toggle="pill" href="#profile">Profile</button>
                        </li>
                        @if(session('admin_role') == \App\Models\admin::ROLE_SUPER_ADMIN || session('admin_role') == \App\Models\admin::ROLE_OWNER_ADMIN || session('admin_role') == \App\Models\admin::ROLE_STAFF)
                                <li class="nav-item">
                                    <button type="button"
                                        class="nav-link {{ $activeTab == 'payment' ? 'active' : '' }}"
                                        data-toggle="pill" href="#payment_info">Payment Info</button>
                                </li>
                                @if(session('admin_role') == \App\Models\admin::ROLE_SUPER_ADMIN || session('admin_role') == \App\Models\admin::ROLE_OWNER_ADMIN)
                                <li class="nav-item">
                                    <button type="button"
                                        class="nav-link {{ $activeTab == 'account' ? 'active' : '' }}"
                                        data-toggle="pill" href="#account_users">Account Users</button>
                                </li>
                                @endif
                        @endif
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane {{ $activeTab == 'profile' ? 'active' : 'fade' }}" id="profile">
                            <form class="row" action="{{ route('update_clients_profile', ['id' => $adminData->id]) }}"  method="POST">
                                @csrf
                                <div class="col-md-6">
                                    <div class="boxBody">            
                                        <div class="col-md-12 mb-4">
                                            <label for="name" class="form-label">Name:<span class="required-field">*</span></label>
                                            <input type="text" class="form-control" name="name" value="{{ $adminData->name }}" required="">
                                            @error('name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                
                                        <div class="col-md-12 mb-4">
                                            <label for="deperment" class="form-label">Type of Account<span class="required-field"> *</span></label>
                                            <select class="form-select form-select-sm form-control" aria-invalid="false" id="deperment" name="deperment" required="">

                                                <option value="" selected>Choose Type of Account</option>
                                                <option value="Law Firm/Legal Department" {{ isset($adminData->adminInfo) && $adminData->adminInfo->type_of_account == 'Law Firm/Legal Department' ? 'selected' : '' }}>Law Firm/Legal Department</option>
                                                <option value="Party Without Attorney" {{ isset($adminData->adminInfo) && $adminData->adminInfo->type_of_account == 'Party Without Attorney' ? 'selected' : '' }}>Party Without Attorney</option>
                                                <option value="Insurance Company" {{ isset($adminData->adminInfo) && $adminData->adminInfo->type_of_account == 'Insurance Company' ? 'selected' : '' }}>Insurance Company</option>
                                                <option value="Government Agency" {{ isset($adminData->adminInfo) && $adminData->adminInfo->type_of_account == 'Government Agency' ? 'selected' : '' }}>Government Agency</option>
                                                <option value="eFiling Fee Waiver (Pro Per)" {{ isset($adminData->adminInfo) && $adminData->adminInfo->type_of_account == 'eFiling Fee Waiver (Pro Per)' ? 'selected' : '' }}>eFiling Fee Waiver (Pro Per)</option>
                                                <option value="Affiliate Partner" {{ isset($adminData->adminInfo) && $adminData->adminInfo->type_of_account == 'Affiliate Partner' ? 'selected' : '' }}>Affiliate Partner</option>
                                                <option value="Paralegal" {{ isset($adminData->adminInfo) && $adminData->adminInfo->type_of_account == 'Paralegal' ? 'selected' : '' }}>Paralegal</option>

                                            </select>
                                        </div>            

                                        <div class="col-md-12 mb-4">
                                            <label for="address" class="form-label">Address:<span class="required-field">*</span></label>
                                            <input type="text" class="form-control" name="address" value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->address : '' }}" required="">

                                            @error('address')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                
                                        <div class="col-md-12">
                                            <label for="Primary Contact" class="form-label">Primary Contact</label>
                                            <div class="row">
                                                <div class="col-md-4 mb-4">
                                                    <label for="phone" class="form-label">Name:<span class="required-field">*</span></label>
                                                    <div class="cont_wrapper">
                                                        <input type="text" class="form-control mb-2 mr-1 ml-1" id="primary_contact_name" name="primary_contact_name" value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->primary_contact_name : '' }}" required="">

                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-4">
                                                    <label for="email" class="form-label">Email:<span class="required-field">*</span></label>
                                                    <div class="cont_wrapper">
                                                        <input type="text" class="form-control mb-2 mr-1 ml-1" id="primary_contact_email" name="primary_contact_email" value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->primary_contact_email : '' }}" required="">

                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-4">
                                                    <label for="phone_number" class="form-label">Phone Number:<span class="required-field">*</span></label>
                                                    <div class="cont_wrapper">
                                                        <input type="text" class="form-control mb-2 mr-1 ml-1" name="primary_contact_phone_number" id="primary_contact_phone_number"  value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->primary_contact_phone_number : '' }}" required="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    
                                        <div class="col-md-12">
                                            <label for="Secondary Contact" class="form-label">Secondary Contact</label>
                                            <div class="row">
                                                <div class="col-md-4 mb-4">
                                                    <label for="phone" class="form-label">Name:</label>
                                                    <div class="cont_wrapper">
                                                        <input type="text" class="form-control mb-2 mr-1 ml-1" id="secondary_contact_name" name="secondary_contact_name" value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->secondary_contact_name : '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-4">
                                                    <label for="email" class="form-label">Email:</label>
                                                    <div class="cont_wrapper">
                                                        <input type="text" class="form-control mb-2 mr-1 ml-1" name="secondary_contact_email" id="secondary_contact_email"  value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->secondary_contact_email : '' }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mb-4">
                                                    <label for="phone_number" class="form-label">Phone Number:</label>
                                                    <div class="cont_wrapper">
                                                        <input type="text" class="form-control mb-2 mr-1 ml-1" name="secondary_contact_phone_number" id="secondary_contact_phone_number" value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->secondary_contact_phone_number : '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                
                                        <div class="col-md-12 mb-4">
                                            <label for="phone" class="form-label">Notes:</label>
                                            <div class="cont_wrapper">
                                                <textarea class="form-control" name="notes" id="notes">{{ isset($adminData->adminInfo) ? $adminData->adminInfo->notes : '' }}</textarea>

                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="Select Option" class="sect">Select Payment Status<span
                                                        class="required-field"> * </span></label>
                                                        <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="payment_status" required="">
                                                            <option value="" selected="">Choose Payment Status</option>
                                                            <option value="Secured - Payment Guarantee on file" {{ isset($adminData->adminInfo) && $adminData->adminInfo->payment_status == 'Secured - Payment Guarantee on file' ? 'selected' : '' }}>
                                                                Secured - Payment Guarantee on file
                                                            </option>
                                                            <option value="Unsecured - No Guarantee on file" {{ isset($adminData->adminInfo) && $adminData->adminInfo->payment_status == 'Unsecured - No Guarantee on file' ? 'selected' : '' }}>
                                                                Unsecured - No Guarantee on file
                                                            </option>
                                                            <option value="Payment Guarantee Required" {{ isset($adminData->adminInfo) && $adminData->adminInfo->payment_status == 'Payment Guarantee Required' ? 'selected' : '' }}>
                                                                Payment Guarantee Required
                                                            </option>
                                                            <option value="Payment Warning" {{ isset($adminData->adminInfo) && $adminData->adminInfo->payment_status == 'Payment Warning' ? 'selected' : '' }}>
                                                                Payment Warning
                                                            </option>
                                                            <option value="Collections" {{ isset($adminData->adminInfo) && $adminData->adminInfo->payment_status == 'Collections' ? 'selected' : '' }}>
                                                                Collections
                                                            </option>
                                                        </select>

                                            </div>
                                        </div>
                        
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="Select Option" class="sect">Select Payment Frequency<span class="required-field"> * </span></label>
                                                <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="payment_frequency" required="">
                                                    <option value="" selected="">Choose Payment Frequency</option>
                                                    @foreach ($payment_frequency as $item)
                                                        <option value="{{ $item->id }}" 
                                                            {{ isset($adminData->adminInfo) && $adminData->adminInfo->payment_frequency == $item->id ? 'selected' : '' }}>
                                                            {{ $item->name }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                        
                                        <div class="col-md-12 mb-4"> 
                                            <label for="pre_auth" class="form-label">Pre-auth required? :<span class="required-field"> * </span></label>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                    <input type="radio" name="pre_auth" value="Yes" 
                                                    {{ isset($adminData->adminInfo) && $adminData->adminInfo->pre_auth == 'Yes' ? 'checked' : '' }}> Yes
                                                </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                    <input type="radio" name="pre_auth" value="No" 
                                                    {{ isset($adminData->adminInfo) && $adminData->adminInfo->pre_auth == 'No' ? 'checked' : '' }}> No
                                                </label>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="boxBody">

                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="">Enter State<span class="required-field"> *
                                                            </span></label>
                                                            <input type="text" class="form-control" id="business_state"
                                                            placeholder="Enter State" name="business_state" 
                                                            value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->state : '' }}" required="">

                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="">Enter City<span class="required-field"> *
                                                            </span></label>
                                                        <input type="text" class="form-control" id="business_city"
                                                            placeholder="Enter City" name="business_city" value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->city : '' }}" required="">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="">Enter Zipcode<span class="required-field"> *
                                                            </span></label>
                                                        <input type="text" class="form-control" id="business_zipcode"
                                                            placeholder="Enter Zipcode" name="business_zipcode" value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->zip : '' }}" required="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                        
                                        <div class="col-md-12 account-info">
                                            <div class="mb-3">
                                                <label for="Account Name" class="form-label">Account Name <span
                                                        class="required-field"> * </span></label>
                                                <input type="text" autocomplete="new-acc_name"
                                                    placeholder="Enter Account Name" class="form-control" id="acc_name"
                                                    name="acc_name"  value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->account_name : '' }}" required="">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="Primary Billing Name" class="form-label">Primary Billing Name<span class="required-field"> * </span></label>
                                                        <input type="text" placeholder="Enter Primary Billing Name"
                                                            class="form-control" id="primary_billing_name"
                                                            name="primary_billing_name"  value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->billing_name : '' }}" required="">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="Primary Billing Email" class="form-label">Primary Billing Email<span class="required-field"> * </span></label>
                                                        <input type="email" placeholder="Enter Primary Billing Email"
                                                            class="form-control" id="primary_billing_email"
                                                            name="primary_billing_email"  value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->billing_email : '' }}" required="">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="Primary Billing Phone" class="form-label">Primary Billing Phone<span class="required-field"> * </span></label>
                                                        <input type="tel"
                                                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                                            placeholder="Enter Primary Billing Phone" class="form-control"
                                                            id="primary_billing_phone" name="primary_billing_phone"
                                                            value="{{ isset($adminData->adminInfo) ? $adminData->adminInfo->billing_phone : '' }}" required="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                        </div>
                                        <div class="col-md-12 business-type d-none">
                                            <div class="form-check mb-4">
                                                <input type="radio" class="form-check-input ml-0" name="status"
                                                    value="Individual" {{ old('status') == 'Individual' ? 'checked' : '' }} >
                                                <label class="form-check-label"> Individual </label>
                                            </div>
                                            <div class="form-check mb-4">
                                                <input type="radio" class="form-check-input ml-0" name="status"
                                                    value="Company" {{ old('status') == 'Company' ? 'checked' : '' }}>
                                                <label class="form-check-label"> Company </label>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-4"> 
                                            <label for="billing_code" class="form-label">Billing Code on Invoice? :</label>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                    <input type="radio" name="invoice_code" value="Yes" 
                                                        {{ isset($adminData->adminInfo) && $adminData->adminInfo->billing_code_on_invoice == '1' ? 'checked' : '' }}> Yes
                                                </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                    <input type="radio" name="invoice_code" value="No" 
                                                        {{ isset($adminData->adminInfo) && $adminData->adminInfo->billing_code_on_invoice == '0' ? 'checked' : '' }}> No
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-4 mb-4">
                                            <label for="billing_code" class="form-label">Payment Processing Fee :</label>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for=""> Default(ACH) <br> <strong>$0.50 per transaction</strong></label>
                                            </div>
                                        </div>
                        
                                        <div class="col-md-12 mb-4">
                                            <label for="retainer" class="form-label">Retainer? :</label>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                <input type="radio" name="retainer" value="Show Pricing" checked> Show Pricing </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                <input checked="" type="radio" name="retainer" value="Allow Bulk Report"> Allow Bulk Report </label>
                                            </div>
                                        </div>
                                    
                                        <div class="col-md-12 mb-4"> 
                                            <label for="service_office" class="form-label">Service Office</label>
                                            <select class="form-select form-select-sm form-control" aria-invalid="false" id="office_id" name="office_id">
                                                <option value="" selected>Select</option>
                                                @foreach ($offices as $office)
                                                    <option value="{{ $office->id }}" 
                                                        {{ isset($adminData->adminInfo) && $adminData->adminInfo->office_id == $office->id ? 'selected' : '' }}>
                                                        {{ $office->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    
                                        <div class="col-md-12 mb-4">
                                            <label for="service_office" class="form-label">Route :</label>
                                        </div>
                                    
                                        <div class="col-md-12 mb-4">
                                            <label for="service_office" class="form-label">Pickup Time :</label>
                                        </div>
                        
                                        <div class="col-md-12 mb-4">
                                            <label for="invoice_delivery" class="form-label">Invoice Delivery :</label>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                <input type="radio" name="invoice_delivery" value="Email" checked> Email </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                <input type="radio" name="invoice_delivery" value="Print"> Print </label>
                                            </div>
                                        </div>
                        
                                        <div class="col-md-12 mb-4">
                                            <label for="payment_processing" class="form-label">Payment Processing :</label>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                <input type="radio" name="payment_processing" value="Pay Invoices In Groups" checked> Pay Invoices In Groups </label>
                                            </div>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for="">
                                                <input type="radio" name="payment_processing" value="Individual Payment Per Invoice"> Individual Payment Per Invoice </label>
                                            </div>
                                        </div>
                        
                                        <div class="col-md-12 mb-4">
                                            <label for="payment_processing" class="form-label">eFile Account :</label>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for=""></label>
                                            </div>
                                        </div>
                        
                                        <div class="col-md-12 mb-4">
                                            <label for="payment_processing" class="form-label">History Log :</label>
                                            <div class="form-check-inline">
                                                <label class="form-check-label" for=""></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                        <div class="tab-pane {{ $activeTab == 'payment' ? 'active' : 'fade' }}" id="payment_info">
                        
                            <div class="row">
                                <div class="col-md-6">
                                    
                                    <div class="boxBody">
                                        <strong class="title">Payment Method </strong>
                                        <div class="btn-group d-flex justify-content-start mt-3">
                                            <div class="btn_group1">
                                            <i class="fa fa-university" aria-hidden="true"></i>
                                            @if (!empty($paymentInfo) && isset($paymentInfo['customer_id']))
                                            <div>
                                                <p class="mb-0">
                                                    <strong>{{ isset($paymentInfo['nickname']) ? $paymentInfo['nickname'] : '' }}</strong>
                                                </p>
                                                <p>

                                                    @if ($paymentInfo['method'] == 'bank')
                                                        ACH:
                                                    @endif
                                                    <span>x{{ isset($paymentInfo['card_last_four']) ? $paymentInfo['card_last_four'] : '' }}</span>
                                                    @if (isset($paymentInfo['card_exp']))
                                                        <span>
                                                            {{ \Carbon\Carbon::createFromFormat('mY', $paymentInfo['card_exp'])->format('m/Y') }}
                                                        </span>
                                                    @endif
                                                </p>
                                            </div>
                                           
                                            </div>
                                            <div class="border-top"></div>
                                            @endif
                                            
                                            <h5><button type="button" data-toggle="modal" data-target="#paymentModal" class="btn btn-primary mb-2 "><i class="fa fa-plus" aria-hidden="true"></i>Add Payment Method</button></h5>
                                        </div>
                                       
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane {{ $activeTab == 'account' ? 'active' : 'fade' }}" id="account_users">
                            <div class="row">
                                <div class="col-12">
                                    <form id="adminForm" method="GET">
                                        <div class="row mt-5">
                                            <div class="col-md-3">
                                                <input type="text" id="user_name" class="form-control" placeholder="User Name">
                                            </div>
                                            <div class="col-md-3">
                                                <input type="email" id="user_email" class="form-control" placeholder="User Email">
                                            </div>
                                            <div class="col-md-3">
                                                <input type="text" id="user_phone" class="form-control" placeholder="User Phone">
                                            </div>
                                            <div class="col-md-3">
                                                <select id="account_status" name="account_status" class="form-control">
                                                    <option value="1">{{ \App\Models\admin::ACCOUNT_STATUS_ACTIVE }}</option>
                                                    <option value="0">{{ \App\Models\admin::ACCOUNT_STATUS_INACTIVE }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </form>

                                    <div class="cncl_tleb mt-5" id="users_data">
                                        <h5><button type="button" data-toggle="modal" data-target="#addAccountUsersModal" class="btn btn-primary float-right btn btn-primary text-white mb-3"><i class="fa fa-plus" aria-hidden="true"></i>New Account User</button></h5>
                                        <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                            <div class="row">
                                                <div class="col-sm-12 table-responsive">
                                                    <table id="all-users" class="table dataTable no-footer"
                                                        role="grid" aria-describedby="admin-listing_info">
                                                        <thead>
                                                            <tr role="row">
                                                                <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                    rowspan="1" colspan="1"
                                                                    aria-label="Purchased On: activate to sort column ascending">User
                                                                    Name</th>
                                                                <th class="sorting_desc" tabindex="0" aria-controls="order-listing"
                                                                    rowspan="1" colspan="1"
                                                                    aria-label="Order #: activate to sort column ascending"
                                                                    aria-sort="descending">Email
                                                                </th>
                                                                <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                    rowspan="1" colspan="1"
                                                                    aria-label="Customer: activate to sort column ascending">Phone</th>
                                                                <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                    rowspan="1" colspan="1"
                                                                    aria-label="Ship to: activate to sort column ascending">Role</th>
                                                                <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                    rowspan="1" colspan="1"
                                                                    aria-label="Customer: activate to sort column ascending">Attorney</th>
                                                                <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                    rowspan="1" colspan="1"
                                                                    aria-label="Ship to: activate to sort column ascending">Bar</th>
            
                                                                <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                    aria-label="Ship to: activate to sort column ascending">Status</th>
                                                                <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                    rowspan="1" colspan="1"
                                                                    aria-label="Ship to: activate to sort column ascending">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="users">


                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="paymentModal" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog " role="document">
                <div class="modal-content">
                    <form method="post" id="payment-type-form" action="{{ url('update_payment_method_for_client') }}">
                        @csrf
                        <input type="hidden" name="payment_token" id="payment_token">
                        <input type="hidden" name="stax_customer_id" id="stax_customer_id">
                        <input type="hidden" name="owner_id" id="owner_id" value="{{ $adminData->owner_id }}">
                        <input type="hidden" name="admin_id" id="admin_id" value="{{ $adminData->id }}">
                        <input type="hidden" name="phone" id="phone" value="{{ isset($adminData) ? $adminData->phone : '' }}">
                        <div class="modal-header">
                            <h5 class="modal-title" id="paymentModalLabel">Edit Payment Information
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div clss="row">
                                <div class="mb-3">
                                    <span>Payment Type :</span><span class="required-field"> * </span>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" name="payment_type" value="ACH" checked=""> ACH
                                        </label>
                                    </div>
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                            <input type="radio" name="payment_type" value="Credit Card"> Credit Card
                                        </label>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>First Name:<span class="required-field"> * </span></label>
                                        <input type="text" class="form-control" name="first_name" id="first_name">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Last Name:<span class="required-field"> * </span></label>
                                        <input type="text" class="form-control" name="last_name" id="last_name">
                                    </div>
                                </div>
                                <div id="ach-type">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label>Account Type:<span class="required-field"> * </span></label>
                                            <select class="valid form-control" aria-invalid="false" name="checking"
                                                required="">
                                                <option value="" selected="">Choose Account Type
                                                </option>
                                                <option value="Business Checking">Business Checking
                                                </option>
                                                <option value="Personal Checking">Personal Checking
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Tax ID:<span class="required-field"> * </span></label>
                                            <input type="text" class="form-control" id="tax_id"
                                                placeholder="Enter Tax ID" name="tax_id" required="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label>Account Holder Name:<span class="required-field"> * </span></label>
                                            <input type="text" class="form-control" id="acc_holder_name"
                                                placeholder="Enter Account Holder Name" name="acc_holder_name"
                                                required="">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Bank Name:<span class="required-field"> * </span></label>
                                            <input type="text" class="form-control" id="bank_name"
                                                placeholder="Enter Bank Name" name="bank_name" required="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label>Bank Account Number:<span class="required-field"> * </span></label>
                                            <input type="text" class="form-control" id="bank_acc_number"
                                                placeholder="Enter Bank Account Number" name="bank_acc_number"
                                                required="">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label>Bank Routing Number:<span class="required-field"> * </span></label>
                                            <input type="text" class="form-control" id="bank_routing_number"
                                                placeholder="Enter Bank Routing Number" name="bank_routing_number"
                                                required="">
                                        </div>
                                    </div>
                                </div>
                                <div id="card-type" class="d-none">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="">Card Number:<span class="required-field"> * </span></label>
                                            <div id="card-number" class="user-card-number"></div>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="">Card Cvv:<span class="required-field"> * </span></label>
                                            <div id="card-cvv" class="user-card-number"></div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="">Expiry Month<span class="required-field"> * </span></label>
                                            <select class="valid form-control" aria-invalid="false" name="expiry_month"
                                                id="expiry_month" required="">
                                                <option selected="">Select Expiry Month</option>
                                                <option value="01">Jan</option>
                                                <option value="02">Feb</option>
                                                <option value="03">Mar</option>
                                                <option value="04">Apr</option>
                                                <option value="05">May</option>
                                                <option value="06">Jun</option>
                                                <option value="07">Jul</option>
                                                <option value="08">Aug</option>
                                                <option value="09">Sep</option>
                                                <option value="10">Oct</option>
                                                <option value="11">Nov</option>
                                                <option value="12">Dec</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="">Expiry Year<span class="required-field"> * </span></label>
                                            <select class="valid form-control" aria-invalid="false" name="expiry_year"
                                                id="expiry_year" required="">
                                                <option selected="">Select Expiry Year</option>
                                                <option value="2023">2023</option>
                                                <option value="2024">2024</option>
                                                <option value="2025">2025</option>
                                                <option value="2026">2026</option>
                                                <option value="2027">2027</option>
                                                <option value="2028">2028</option>
                                                <option value="2029">2029</option>
                                                <option value="2030">2030</option>
                                                <option value="2031">2031</option>
                                                <option value="2032">2032</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Billing Address:<span class="required-field"> * </span></label>
                                        <input type="text" class="form-control" id="billing_address"
                                            placeholder="Enter Billing Address" name="billing_address" required="">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Billing State:<span class="required-field"> * </span></label>
                                        <input type="text" class="form-control" id="billing_state"
                                            placeholder="Enter Billing State" name="billing_state" required="">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Billing City:<span class="required-field"> * </span></label>
                                        <input type="text" class="form-control" id="billing_city"
                                            placeholder="Enter Billing City" name="billing_city" required="">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label>Billing Zip:<span class="required-field"> * </span></label>
                                        <input type="text" class="form-control" id="billing_zip"
                                            placeholder="Enter Billing Zip" name="billing_zip" required="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" id="submitButton" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- Manual Signature Modal -->
        <div class="modal fade addAccountUsersModal" id="addAccountUsersModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Create New User</h5>
                    </div>
                    <div class="modal-body">
                        <form class="row" action="{{ route('store_account_users_for_client') }}" method="POST" id="account_users_form">
                            <input type="hidden" name="owner_id" value="{{ $adminData->id }}">
                            @csrf
                        
                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">First Name:*</label>
                                <input type="text" class="form-control" name="first_name" value="{{ old('first_name') }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">Last Name:*</label>
                                <input type="text" class="form-control" name="last_name" value="{{ old('last_name') }}">
                            </div>
                        
                            <div class="col-md-6 mb-4">
                                <label for="role" class="form-label">Role:*</label>
                                <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="role">
                                    <option value="{{ \App\Models\admin::ROLE_STAFF }}" selected>Staff</option>
                                </select>
                            </div>
                        
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="attorney" class="sect">Attorney: 
                                        <input type="checkbox" class="attorney" name="attorney" {{ old('attorney') ? 'checked' : '' }}>
                                    </label>
                                    <div class="bar_field d-none">
                                        <label for="bar_id" class="form-label">Bar Id:
                                            <input type="text" class="form-control" name="bar_id" value="{{ old('bar_id') }}">
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="email" class="form-label">Email:*</label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2 mr-1 ml-1" name="email" value="{{ old('email') }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="account_users_phone" class="form-label">Phone:*</label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2 mr-1 ml-1" id="account_users_phone" name="phone" value="{{ old('account_users_phone') }}">
                                </div>
                            </div>
                        
                            <div class="col-md-6 mb-4">
                                <label for="password" class="form-label">Password:*</label>
                                <input type="password" class="form-control" name="password" value="{{ old('password') }}">
                            </div>

                            <div class="col-md-12">            
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="button" class="btn btn-primary cancel-btn">Cancel</button>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>


        <!-- Manual Signature Modal -->
        <div class="modal fade EditAccountUserModal" id="EditAccountUserModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit New User</h5>
                    </div>
                    <div class="modal-body">
                        <form class="row" action="{{ route('update_account_users_for_client') }}" method="POST" id="edit_account_users_form">
                            <input type="hidden" name="owner_id" value="{{ $adminData->id }}">
                            <input type="hidden" name="user_id" id="user_id" value="">
                            @csrf
                        

                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">First Name:*</label>
                                <input type="text" class="form-control" name="first_name" value="{{ old('first_name') }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">Last Name:*</label>
                                <input type="text" class="form-control" name="last_name" value="{{ old('last_name') }}">
                            </div>
                        
                            <div class="col-md-6 mb-4">
                                <label for="role" class="form-label">Role:*</label>
                                <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="role">
                                    <option value="{{ \App\Models\admin::ROLE_STAFF }}" selected>Staff</option>
                                </select>
                            </div>
                        
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="attorney" class="sect">Attorney: 
                                        <input type="checkbox" class="attorney" name="attorney" {{ old('attorney') ? 'checked' : '' }}>
                                    </label>
                                    <div class="bar_field d-none">
                                        <label for="bar_id" class="form-label">Bar Id:
                                            <input type="text" class="form-control" name="bar_id" value="{{ old('bar_id') }}">
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="email" class="form-label">Email:*</label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2 mr-1 ml-1" name="email" value="{{ old('email') }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="account_users_phone" class="form-label">Phone:*</label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2 mr-1 ml-1" id="account_edit_users_phone" name="phone" value="{{ old('account_users_phone') }}">
                                </div>
                            </div>
                        
                            <div class="col-md-6 mb-4">
                                <label for="password" class="form-label">Password:*</label>
                                <input type="password" class="form-control" name="password" value="{{ old('password') }}" required>
                            </div>

                            <div class="col-md-12">            
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <button type="button" class="btn btn-primary cancel-btn">Cancel</button>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom_js')


<script>

    
    $(document).ready(function() {

        var user_name = $('#adminForm').find('#user_name');
        var user_email = $('#adminForm').find('#user_email');
        var user_phone = $('#adminForm').find('#user_phone');
        var account_status = $('#adminForm').find('#account_status');

        account_status.on('change', function() {
            showTable();                
        });

        user_name.on('input', function() {
            showTable();                
        });

        user_email.on('input', function() {
            showTable();                
        });

        user_phone.on('input', function() {
            showTable();                
        });

        showTable();
    });
    
    new Cleave('#primary_billing_phone', {
        phone: true,
        phoneRegionCode: 'US'
    }); 
    
    
    new Cleave('#primary_contact_phone_number', {
        phone: true,
        phoneRegionCode: 'US'
    });
    
    new Cleave('#secondary_contact_phone_number', {
        phone: true,
        phoneRegionCode: 'US'
    });
    
    new Cleave('#account_users_phone', {
        phone: true,
        phoneRegionCode: 'US'
    });
    
    new Cleave('#account_edit_users_phone', {
        phone: true,
        phoneRegionCode: 'US'
    }); 

    var cleave = new Cleave('#card-number', {
        creditCard: true,
        onCreditCardTypeChanged: function(type) {}
    });


    $("input[name='payment_type']").on('change', function(e) {
        e.preventDefault();

        if ($(this).val() == 'ACH') {
            $("#ach-type").show();
            $("#card-type").addClass('d-none');
        } else {
            $("#ach-type").hide();
            $("#card-type").removeClass('d-none');
        }
    });

    var staxjs = new StaxJs("{{ env('STAX_FRONTEND_KEY') }}", {
        number: {
            id: 'card-number', // the html id of the div you want to contain the credit card number field
            placeholder: '0000 0000 0000 0000', // the placeholder the field should contain
            style: 'height: 30px;border: 1px solid #ced4da;font-size: 15 px;padding: 0.375rem 0.75rem;border-radius: 0.25rem;', // the style to apply to the field
            type: 'text', // the input type (optional)
            format: 'prettyFormat' // the formatting of the CC number (prettyFormat || plainFormat || maskedFormat)
        },
        cvv: {
            id: 'card-cvv', // the html id of the div you want to contain the cvv field
            placeholder: 'CVV', // the placeholder the field should contain
            style: 'height: 30px;border: 1px solid #ced4da;font-size: 15 px;padding: 0.375rem 0.75rem;border-radius: 0.25rem;', // the style to apply to the field
            type: 'text' // the input type (optional)
        }
    });

    staxjs.showCardForm();

    document.querySelector('#submitButton').onclick = (e) => {
        e.preventDefault();
        var errorStr = '';
        if ($("#billing_address").val() == '') {
            errorStr += 'Billing Address is empty';
        } else if ($("#billing_state").val() == '') {
            errorStr += 'Billing Address is empty';
        } else if ($("#billing_city").val() == '') {
            errorStr += 'Billing City is empty';
        } else if ($("#billing_zip").val() == '') {
            errorStr += 'Billing Zip is empty';
        }

        if (errorStr != '') {
            return toastr.error(errorStr);
        }

        var form = document.querySelector('#payment-type-form');
        if ($("input[name='payment_type']:checked").val() !== 'ACH') {
            var extraDetails = {
                total: 1,
                address_zip: $("#billing_zip").val(),
                firstname: $("#first_name").val(),
                lastname: $("#last_name").val(),
                month: $('#expiry_month').val(),
                year: $('#expiry_year').val(),
                address_1: $("#billing_address").val(),
                address_city: $("#billing_city").val(),
                state: $("#billing_state").val(),
                reference: "23452",
                method: 'card',
                validate: false,
                customer_id: '{{ isset($adminData->adminInfo) ? $adminData->adminInfo->stax_customer_id : "" }}'
            };

        } else {
            var extraDetails = {
                firstname: $("#first_name").val(),
                lastname: $("#last_name").val(),
                person_name: $("#acc_holder_name").val(),
                method: "bank",
                address_zip: $("#billing_zip").val(),
                bank_type: "savings",
                bank_name: $('#bank_name').val(),
                bank_account: $('#bank_acc_number').val(),
                bank_routing: $('#bank_routing_number').val(),
                bank_holder_type: "personal",
                address_1: $("#billing_address").val(),
                address_city: $("#billing_city").val(),
                state: $("#billing_state").val(),
                reference: "23452",
                validate: false,
                match_customer: false,
                customer_id: '{{ isset($adminData->adminInfo) ? $adminData->adminInfo->stax_customer_id : "" }}'
            };

        }

        

        staxjs.tokenize(extraDetails).then((result) => {
                if (result) {
                    $("#payment_token").val(result.id);
                    $("#stax_customer_id").val(result.customer_id);
                    form.submit();
                }
            })
            .catch((err) => {
                if ($("input[name='payment_type']:checked").val() === 'ACH') {
                    if (err.errors) {
                        var errorString = err.errors.join('<br>');
                    } else {

                        var errorString = "";
                        for (var key in err) {
                            if (err.hasOwnProperty(key)) {
                                var errors = err[key];
                                errorString += errors.join('<br>') + '<br>';
                            }
                        }
                    }
                    toastr.error(errorString);
                } else {
                    if ($("#card-cvv").val() == '') {
                        toastr.error("Card cvv is required");
                    } else {
                        if (err.address_state) {
                            toastr.error(err.address_state[0]);
                        } else {
                            toastr.error(err.message);
                        }
                    }
                }
            });
    }

    function updateOpenCredit(admin_id) {
        // Prompt the user for confirmation
        const userConfirmed = confirm("Are you sure you want to change this?");     
        
        if (userConfirmed) {

            $.ajax({
                type: "POST",
                url: "/open-credit-status-change",
                data: {
                    admin_id: admin_id
                },
                success: (response) => {                        
                    if (response.adminData.open_credit == 1) {
                        $('#enable_open_credit').hide();
                        $('#disable_open_credit').show();
                    }
                    else{
                        $('#enable_open_credit').show();
                        $('#disable_open_credit').hide();
                    }
                    if (response) {
                        toastr.success(response.message);
                    }
                },
                error: () => {
                    return toastr.error("There was an error. Please try again");
                },
            });
            
        }
    }        

    // jQuery to close modal when close button is clicked
    $(document).on('click', '.btn-close', function() {
        $('.signatureModal').modal('hide');
    });        

    // jQuery to close modal when close button is clicked
    $(document).on('click', '.cancel-btn', function() {
        $(this).closest('.modal').modal('hide');
    });

    // Toggle bar field visibility based on attorney checkbox state within each modal
    $('.attorney').on('change', function () {
        const $attorneyCheckbox = $(this);
        const $barField = $attorneyCheckbox.closest('.mb-4').find('.bar_field');
        
        if ($attorneyCheckbox.is(':checked')) {
            $barField.show();
        } else {
            $barField.hide();
        }
    });

    $('#account_users_form').on('submit', function(e) {
        e.preventDefault();

        // Clear any previous error messages
        $('#account_users_form').find('.alert-danger').remove();
    
        // Serialize form data
        const formData = $(this).serialize();

        // AJAX request
        $.ajax({
            url: $(this).attr('action'),  // Use the form's action attribute
            method: $(this).attr('method'),  // Use the form's method attribute
            data: formData,
            success: function(response) {
                // Handle success response
                // Display a success message, clear form, or redirect
                toastr.success("Form submitted successfully!");
                $('#account_users_form')[0].reset();  // Clear the form if needed

                window.location.href = '/view-client/{{ $adminData->id }}?tab=account';
            },
            error: function(xhr) {
                // Handle errors
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    // Display error messages for each form field
                    for (const [key, messages] of Object.entries(errors)) {
                        const errorMessage = messages.join(', ');
                        $(`[name="${key}"]`).after(`<div class="alert alert-danger">${errorMessage}</div>`);
                    }
                }
            }
        });
        
    });

    $('#edit_account_users_form').on('submit', function(e) {
        e.preventDefault();

        // Clear any previous error messages
        $('#edit_account_users_form').find('.alert-danger').remove();

        // Serialize form data
        const formData = $(this).serialize();

        // AJAX request
        $.ajax({
            url: $(this).attr('action'),  // Use the form's action attribute
            method: $(this).attr('method'),  // Use the form's method attribute
            data: formData,
            success: function(response) {
                // Handle success response
                // Display a success message, clear form, or redirect
                toastr.success("Form updated successfully!");
                $('#edit_account_users_form')[0].reset(); 
    
                new Cleave('#account_edit_users_phone', {
                    phone: true,
                    phoneRegionCode: 'US'
                }); 

                window.location.href = '/view-client/{{ $adminData->id }}?tab=account';
            },
            error: function(xhr) {
                // Handle errors
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    // Display error messages for each form field
                    for (const [key, messages] of Object.entries(errors)) {
                        const errorMessage = messages.join(', ');
                        $(`[name="${key}"]`).after(`<div class="alert alert-danger">${errorMessage}</div>`);
                    }
                }
            }
        });
        
    });        

    // jQuery to close modal when close button is clicked
    $(document).on('click', '.edit-view', function(e) {
        e.preventDefault();
        $('#EditAccountUserModal').modal('show');
        var userId = $(this).data('attribute'); // Retrieves the data-attribute value
        $('#edit_account_users_form').find('#user_id').val(userId);
        $.ajax({
            url: '/user-details/'+userId,  // Use the form's action attribute
            method: 'GET',  // Use the form's method attribute
            success: function(response) {
                $('#edit_account_users_form').find('#user_id').val(userId);
                $('#edit_account_users_form').find('[name="first_name"]').val(response.name);
                $('#edit_account_users_form').find('[name="last_name"]').val(response.name);
                $('#edit_account_users_form').find('[name="email"]').val(response.email);
                $('#edit_account_users_form').find('[name="phone"]').val(response.phone);

                // Check the attorney checkbox if the value is 1
                if (response.attorney === 1) {
                    $('#edit_account_users_form').find('.attorney').prop('checked', true);
                    $('.bar_field').removeClass('d-none'); // Show the bar field
                    $('#edit_account_users_form').find('[name="bar_id"]').val(response.attorney_info.b_id); // Set the value of the Bar ID input
                }
    
                new Cleave('#account_edit_users_phone', {
                    phone: true,
                    phoneRegionCode: 'US'
                }); 
            }
        });
    });
    
    function showTable() {

        var owner_id = $('#owner_id').val();
        var admin_id = $('#admin_id').val();
        var user_name = $('#adminForm').find('#user_name').val();
        var user_email = $('#adminForm').find('#user_email').val();
        var user_phone = $('#adminForm').find('#user_phone').val();
        var account_status = $('#adminForm').find('#account_status').val();

        // Fetch data using AJAX
        $.ajax({
            url: '/filter-account-users', // Replace with your server endpoint
            type: 'GET', // or 'POST' depending on your requirement
            data: {
                owner_id: owner_id,
                admin_id: admin_id,
                user_name: user_name,
                user_email: user_email,
                user_phone: user_phone,
                account_status: account_status,
            },
            success: function(response) {                
                const users = response; // Assuming the response is an array of users
                let rows = '';

                // Generate table rows dynamically
                users.forEach(user => {
                    var viewUserUrl = '/view-user/' + user.id;

                    var viewButton = `                    
                        <a href="#" class="btn btn-primary text-white my-1 mx-1 edit-view" data-attribute="${user.id}">Edit</a>
                    `;
                    // Check if attorney_info is available
                    var attorney = (user.attorney == 1) 
                        ? `Yes`
                        : 'No';
                    // Check if attorney_info is available
                    var barID = user.attorney_info 
                        ? `${user.attorney_info.b_id}`
                        : 'N/A';
                    var office_name = '';
                    rows += `

                        <tr class="odd">
                            <td>${user.name}</td>
                            <td>${user.email}</td>
                            <td>${user.phone}</td>
                            <td>${formatString(user.role)}</td>
                            <td>${attorney}</td>
                            <td>${barID}</td>
                            <td>${user.account_status ? '{{ \App\Models\admin::ACCOUNT_STATUS_ACTIVE }}' : '{{ \App\Models\admin::ACCOUNT_STATUS_INACTIVE }}'}</td>
                            <td>${viewButton}</td>
                        </tr>
                    `;
                });

                // If DataTable is already initialized
                if ($.fn.DataTable.isDataTable('#all-users')) {
                    // Clear and destroy the existing table to avoid conflicts
                    $('#all-users').DataTable().clear().destroy();
                }

                // Inject new rows into the table body
                $('#users').html(rows);

                // Reinitialize the DataTable after inserting new rows
                $('#all-users').DataTable({
                    paging: true,
                    searching: true,
                    ordering: true,
                    info: true
                });
            },
            error: function(xhr, status, error) {
                toastr.error('Error! Please try again');
            }
        });
    }

    function formatString(str) {
        return str.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
    }
</script>
@endsection
