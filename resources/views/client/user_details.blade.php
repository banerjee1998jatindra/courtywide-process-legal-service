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
                                class="nav-link active"
                                data-toggle="pill" href="#profile">Profile</button>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane active" id="profile">
                            <form class="row" method="POST" enctype="multipart/form-data" id="userForm">
                                @csrf
                                <div class="col-md-6">
                                    <div class="boxBody">
                                        <div class="row">            
                                            <div class="col-md-12 mb-4">
                                                <label for="name" class="form-label">Name:<span class="required-field">*</span></label>
                                                <input type="text" class="form-control" name="name" value="{{ $adminData->name }}">
                                                @error('name')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                
                                            <div class="col-md-12 mb-4">
                                                <label for="role" class="form-label">Role:*</label>
                                                <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="role">
                                                    <option value="" selected disabled>Open this select menu</option>
                                                    @if ($userInfo->role == (\App\Models\admin::ROLE_SUPER_ADMIN || \App\Models\admin::ROLE_ATTORNEY_ADMIN || \App\Models\admin::ROLE_STAFF_ADMIN))
                                                        <optgroup label="Admin">
                                                            <option value="{{ \App\Models\admin::ROLE_ATTORNEY_ADMIN }}" {{ $adminData->role == \App\Models\admin::ROLE_ATTORNEY_ADMIN ? 'selected' : '' }}>Attorney Admin</option>
                                                            <option value="{{ \App\Models\admin::ROLE_STAFF_ADMIN }}" {{ $adminData->role == \App\Models\admin::ROLE_STAFF_ADMIN ? 'selected' : '' }}>Staff Admin</option>
                                                        </optgroup>
                                                        
                                                        <optgroup label="Staff">
                                                            <option value="{{ \App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER }}" {{ $adminData->role == \App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER ? 'selected' : '' }}>Attorney Staff Member</option>
                                                            <option value="{{ \App\Models\admin::ROLE_STAFF_MEMBER }}" {{ $adminData->role == \App\Models\admin::ROLE_STAFF_MEMBER ? 'selected' : '' }}>Staff Member</option>
                                                        </optgroup>
                                                    @elseif ($userInfo->role == \App\Models\admin::ROLE_OWNER_ADMIN)
                                                        <option value="{{ \App\Models\admin::ROLE_STAFF }}" {{ $adminData->role == \App\Models\admin::ROLE_STAFF ? 'selected' : '' }}>Staff</option>
                                                    @endif
                                                </select>
                                                @error('role')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>            

                                            <div class="col-md-12 mb-4">
                                                <label for="address1" class="form-label">Address 1:<span class="required-field">*</span></label>
                                                <input type="text" class="form-control" name="address1" value="{{ $adminData->adminInfo->address }}">
                                                @error('address1')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>            

                                            <div class="col-md-12 mb-4">
                                                <label for="address2" class="form-label">Address 2:</label>
                                                <input type="text" class="form-control" name="address2" value="{{ $adminData->adminInfo->address2 }}">
                                                @error('address2')
                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                @enderror
                                            </div>
                    
                                            <div class="col-md-12 mb-4">
                                                <label for="phone" class="form-label">Notes:</label>
                                                <div class="cont_wrapper">
                                                    <textarea class="form-control" name="notes" id="notes">{{ $adminData->adminInfo->notes }}</textarea>
                                                </div>
                                            </div>
                            
                                            <div class="col-md-12 mb-4">
                                                <label for="auto_assign_orders" class="sect">Auto Assign Orders: 
                                                    <input type="checkbox" id="auto_assign_orders" name="auto_assign_orders" {{ ($adminData->adminInfo->auto_assign_orders == '1') ? 'checked' : '' }}>
                                                </label>
                                            </div>
                                        
                                            <div class="col-md-12 mb-4">
                                                <label for="user_signature_image" class="form-label">Signature Image:</label>
                                                <input type="file" class="form-control" id="user_signature_image"
                                                name="signature_image">
                                                <div id="signature_preview" class="mt-3">
                                                    <!-- Preview will appear here -->
                                                    @if ($adminData->adminInfo->signature_image)
                                                        <img id="dynamicImage" src="" alt="Loading...">                                      
                                                    @endif
                                                </div>
                                            </div>
                                            <input type="hidden" name="old_signature_image" id="old_signature_image" value="{{ $adminData->adminInfo->signature_image }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="boxBody">

                                        <div class="col-md-12">
                                            <div class="row">            
                                                <div class="col-md-12 mb-4">
                                                    <label for="state" class="form-label">State:<span class="required-field">*</span></label>
                                                    <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" name="state" id="state">
                                                        <option value="">Open this select menu</option>
                                                        @foreach ($states as $state)
                                                            <option value="{{ $state->name }}" data-id="{{$state->id}}" {{$adminData->adminInfo->state_id == $state->id ? 'selected' : ''}}>{{ $state->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-4 mb-4 d-none">
                                                    <label class="form-label">Reg County:</label>
                                                    <select class="form-select form-select-sm form-control" aria-label=".form-select-sm example" disabled>
                                                        <option value="">Select County</option>

                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="">Enter City<span class="required-field"> *
                                                            </span></label>
                                                        <input type="text" class="form-control" id="city"
                                                            placeholder="Enter City" name="city" value="{{ $adminData->adminInfo->city }}" required="">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="">Enter Zipcode<span class="required-field"> *
                                                            </span></label>
                                                        <input type="text" class="form-control" id="zip"
                                                            placeholder="Enter Zipcode" name="zip" value="{{ $adminData->adminInfo->zip }}" required="">
                                                    </div>
                                                </div>
                                    
                                                <div class="col-md-12 mb-4">
                                                    <label for="service_office" class="form-label">Service Office</label>
                                                    <select class="form-select form-select-sm form-control" aria-invalid="false" id="office_id" name="office_id">
                                                        <option value="" selected>Select</option>
                                                        @foreach ($offices as $office)
                                                            <option value="{{ $office->id }}" {{ $adminData->adminInfo->office_id == $office->id ? 'selected' : '' }}>{{ $office->name }}</option>                                                    
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-4 mb-4 d-none">
                                                    <label class="form-label">Expiration Date:</label>
                                                    <input type="date" class="form-control">
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <label for="skype_id" class="form-label">Skype ID:</label>
                                                    <input type="text" class="form-control" name="skype_id" value="{{ $adminData->adminInfo->skype_id }}">
                                                    @error('skype_id')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-4">
                                                    <label for="job_title" class="form-label">Job Title:</label>
                                                    <input type="text" class="form-control" name="job_title" value="{{ $adminData->adminInfo->job_title }}">
                                                    @error('job_title')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
            
                                                <div class="col-md-6 mb-4 d-none">
                                                    <label for="process_reg" class="form-label">Registration Number:</label>
                                                    <input type="text" class="form-control">
                                                </div>
    
                                                <div class="col-md-12 mb-4">
                                                    <label for="mobile_number" class="form-label">Mobile Number:</label>
                                                    <div class="cont_wrapper">
                                                        <input type="text" class="form-control mb-2 mr-1 ml-1" id="mobile_number" name="mobile_number" value="{{ $adminData->adminInfo->mobile_number }}">
                                                    </div>
                                                </div>

                                                <div class="col-md-12 d-none" id="california_service_types">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-4">                                        
                                                            <label for="company_name" class="form-label">I am:<span class="required-field">*</span></label>
                                                            <div class="cont_wrapper service_register">
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_1" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}" 
                                                                        {{ $adminData->adminInfo->service_type == \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER ? 'checked' : ''}} onclick="serviceTypes()">
                                                                    <label class="form-label" for="service_type_1">{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_2" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B }}"
                                                                        {{ $adminData->adminInfo->service_type == \App\Models\ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B ? 'checked' : ''}} onclick="serviceTypes()">
                                                                    <label class="form-label" for="service_type_2">{{ \App\Models\ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_3" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::NOT_A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}"
                                                                        {{ $adminData->adminInfo->service_type == \App\Models\ProcessServer::NOT_A_REGISTERED_CALIFORNIA_PROCESS_SERVER ? 'checked' : ''}} onclick="serviceTypes()">
                                                                    <label class="form-label" for="service_type_3">{{ \App\Models\ProcessServer::NOT_A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                    
                                                <div class="col-md-12 d-none" id="non_california_service_types">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-4">
                                                            <label for="company_name" class="form-label">I am:<span class="required-field">*</span></label>
                                                            <div class="cont_wrapper service_register">
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_4" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}"
                                                                        {{ $adminData->adminInfo->service_type == \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER ? 'checked' : ''}} onclick="serviceTypes()">
                                                                    <label class="form-label" for="service_type_4">{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_5" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}"
                                                                        {{ $adminData->adminInfo->service_type == \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER ? 'checked' : ''}} onclick="serviceTypes()">
                                                                    <label class="form-label" for="service_type_5">{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-12 d-none" id="california_server">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-3">
                                                            <label for="company_name" class="form-label">Registered As:<span class="required-field">*</span></label>
                                                            <div class="cont_wrapper service_register">
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="owner" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_OWNER }}"
                                                                        {{ $adminData->adminInfo->registered_as == \App\Models\ProcessServer::REGISTERED_AS_OWNER ? 'checked' : '' }}>
                                                                    <label class="form-label" for="owner">{{ \App\Models\ProcessServer::REGISTERED_AS_OWNER }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="employee" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE }}" 
                                                                        {{ $adminData->adminInfo->registered_as == \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE ? 'checked' : '' }}>
                                                                    <label class="form-label" for="employee">{{ \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="independent_contractor" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR }}"
                                                                        {{ $adminData->adminInfo->registered_as == \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR ? 'checked' : '' }}>
                                                                    <label class="form-label" for="independent_contractor">{{ \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR }}</label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="reg_state" class="form-label">Registration County:</label>
                                                            <div class="cont_wrapper">
                                                                <select class="form-control"  name="reg_state" id="reg_state">
                                                                    <option value="" disabled>Select..</option>
                                                                </select>
                                                            </div>
                                                            @error('reg_state')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>

                                                        <div class="col-md-6 mb-3">
                                                            <label for="process_reg" class="form-label">Registration No:</label>
                                                            <div class="cont_wrapper">
                                                                <input type="text" id="process_reg" class="form-control mb-2 mr-1 ml-1" name="process_reg" 
                                                                    value="{{ $adminData->adminInfo->process_reg }}">
                                                            </div>
                                                            @error('process_reg')
                                                                <div class="alert alert-danger">{{ $message }}</div>
                                                            @enderror
                                                        </div>

                                                        <div class="col-md-12">
                                                            <div class="mb-3">
                                                                <label for="reg_expiry_date">Registration Expiry Date</label>
                                                                <input type="date" class="form-control" id="reg_expiry_date" placeholder="Registration Expiry Date"
                                                                    name="expiration_date" value="{{ $adminData->adminInfo->expiration_date }}">
                                                                @error('expiration_date')
                                                                    <div class="alert alert-danger">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Manual Signature Modal -->
    <div class="modal fade signatureModal" id="signatureModal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="wrapper">
                        <canvas id="signature-pad" class="signature-pad" width=400 height=200></canvas>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="clear">Clear</button>
                    <button type="button" class="btn btn-primary" id="save">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Auto Signature Modal -->
    <div class="modal fade signatureModal" id="autosignatureModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Type & Select Your Signature</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="wrapper">
                        <div class="row justify-content-center">
                            <div class="col-md-10">
                                <div class="wrap">
                                    <div class="box-wrp">
                                        <h6>Signature Styles</h6>
                                        <p>Select the signature styles available in the Adopt Your Signature dialog. If no
                                            styles
                                            are
                                            selected,
                                            then Arial Unicode is used. For language specific styles, select the language
                                            tab and
                                            then
                                            select
                                            the signature styles. </p>
                                    </div>
                                    <div class="box-wrp-form">
                                        <form action="{{ url('generate_sig') }}" method="POST" id="autosign">
                                            @csrf
                                            <input required type="text" id="signatureInput" name="name">
                                            <div class="d-flex flex-wrap check-form">
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault1">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault1" value="Allura">
                                                            Allura
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature1"
                                                                style="font-family: 'Allura', cursive; padding:0px 30px;"></h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault2">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault2"
                                                                value="GreatVibes"> Great Vibes
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature2"
                                                                style="font-family: 'Great Vibes', cursive; padding:0px 30px;">
                                                            </h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault3">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault3"
                                                                value="Parisienne"> Parisienne
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature3"
                                                                style="font-family: 'Parisienne', cursive; padding:0px 30px;">
                                                            </h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault4">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault4" value="Satisfy">
                                                            Satisfy
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature4"
                                                                style="font-family: 'Satisfy', cursive; padding:0px 30px;"></h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault5">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault5" value="Cookie">
                                                            Cookie
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature5"
                                                                style="font-family: 'Cookie', cursive; padding:0px 30px;"></h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault6">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault6"
                                                                value="DancingScript"> Dancing Script
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature6"
                                                                style="font-family: 'Dancing Script', cursive; padding:0px 30px;">
                                                            </h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault7">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault7"
                                                                value="Sacramento"> Sacramento
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature7"
                                                                style="font-family: 'Sacramento', cursive; padding:0px 30px;">
                                                            </h4>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-check">

                                                        <label class="form-check-label" for="flexRadioDefault8">
                                                            <input required class="form-check-input" type="radio"
                                                                name="font" id="flexRadioDefault8" value="Kalam">
                                                            Kalam
                                                        </label>
                                                    </div>
                                                    <div class="arial-text">
                                                        <a href="#">
                                                            <p style="margin-left: 30px;">Signed by
                                                            </p>
                                                            <h4 id="signature8"
                                                                style="font-family: 'Kalam', cursive; padding:0px 30px;"></h4>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary" id="submitsign">Submit</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom_js')


<script>
    $('#state').on('change', function(e) {
        e.preventDefault();
        var selectedId = $(this).find(':selected').data('id');
        const california_state_id = '{{ \App\Helpers\UsaStateNameHelper::getStateId("CA") }}';
        get_county(selectedId);

        $('#california_server').addClass('d-none');

        $('#california_service_types, #non_california_service_types').find('input, select').each(function() {
            if ($(this).is(':radio') || $(this).is(':checkbox')) {
                $(this).prop('checked', false); // Uncheck radio buttons and checkboxes
            }
        });
        
        if (selectedId == california_state_id) {
            $('#non_california_service_types').addClass('d-none');
            $('#california_service_types').removeClass('d-none');
        } else if(selectedId == undefined) {
            $('#non_california_service_types').addClass('d-none');
            $('#california_service_types').addClass('d-none');
        } else {
            $('#non_california_service_types').removeClass('d-none');
            $('#california_service_types').addClass('d-none');
        }
    });

    function serviceTypes() {
        const california_server_enabled_array = ['{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}', '{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}']; // Inject Laravel constant
        var selectedValue = $('input[name="service_types"]:checked').val();

        if (california_server_enabled_array.includes(selectedValue)) {
            resetInput();        
            $('#california_server').removeClass('d-none');
        } else {
            $('#california_server').addClass('d-none');
        }
    }

    function resetInput() {
        $('#california_server').find('input, select').each(function() {
            if ($(this).is(':radio') || $(this).is(':checkbox')) {
                $(this).prop('checked', false); // Uncheck radio buttons and checkboxes
            } else if ($(this).is('input[type="date"]')) {
                $(this).val(''); // Clear date fields
            } else if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).val(null).trigger('change'); // Reset Select2 dropdown
            } else {
                $(this).val(''); // Clear other input fields
            }
        });
    }

    $(document).ready(function() {
        $('#state').select2();
        var selectedId = $('#state').find(':selected').data('id');
        const california_state_id = '{{ \App\Helpers\UsaStateNameHelper::getStateId("CA") }}';
        get_county(selectedId);

        if (selectedId == california_state_id) {
            $('#non_california_service_types').addClass('d-none');
            $('#california_service_types').removeClass('d-none');
        } else if(selectedId == undefined) {
            $('#non_california_service_types').addClass('d-none');
            $('#california_service_types').addClass('d-none');
        } else {
            $('#non_california_service_types').removeClass('d-none');
            $('#california_service_types').addClass('d-none');
        }

        // Define the target value
        const california_server_enabled_array = ['{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}', '{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}']; // Inject Laravel constant

        // Get the checked value of the radio button group
        let selectedServiceType = "{{ $adminData->adminInfo->service_type }}";

        // Compare the checked value with the target value
        if (california_server_enabled_array.includes(selectedServiceType)) {
            $('#california_server').removeClass('d-none');
        } else {
            $('#california_server').addClass('d-none');
        }
    });

    function get_county(selectedId){
        state_ids = [];
        if (selectedId !== undefined) {
            state_ids.push(selectedId);
        }
        $.ajax({
            url: "{{url('get-counties-by-multiple-states')}}",
            type: 'GET',
            data: {
                state_ids: state_ids
            },
            beforeSend: function () {
                openLoader();
            },
            complete: function () {
                closeLoader();
            },
            success: function(response) {
                if (response.status === true) {
                    var selectedCounty = "{{ $adminData->adminInfo->county_id }}";
                    $("#reg_state").removeAttr('disabled');
                    $("#reg_state").empty();
                    $("#reg_state").append('<option value="">--- Select County ---</option>');
                    $.each(response.counties, function(index, value) {
                        var selected = (value.id == selectedCounty) ? 'selected' : '';
                        $("#reg_state").append('<option value="' + value.name + '" data-id="' + value.id + '" ' + selected + '>' + value.name + '</option>');
                    });
                    $("#reg_state").select2();
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
            }
        });
    }

    $('#user_signature_image').on('change', function () {
        const previewDiv = $('#signature_preview');
        const file = this.files[0];
        

        // Clear any existing preview
        previewDiv.html('');

        if (file) {
            const reader = new FileReader();
            
            reader.onload = function (e) {
                // Create an img element and set its src to the image data
                const img = $('<img>', {
                    src: e.target.result,
                    css: {
                        'max-width': '100%',
                        'height': 'auto'
                    },
                    alt: 'Signature Preview'
                });
                previewDiv.append(img);
            };

            // Read the image file as a data URL
            reader.readAsDataURL(file);
        }
    });
    
    
    new Cleave('#mobile_number', {
        phone: true,
        phoneRegionCode: 'US'
    });

    var input = document.getElementById("signatureInput");

    // jQuery to close modal when close button is clicked
    $(document).on('click', '.btn-close', function() {
        $('.signatureModal').modal('hide');
    });

    $(document).ready(function() {
        $("#reg_state").val($("#state").val());
        // Show manual div by default
        $("#manual").hide();
        $("#auto").hide();
        // Hide/show div based on radio button selection
        $("input[name='sign']").change(function() {
            if ($(this).val() == "manual") {
                $("#manual").show();
                $("#auto").hide();
            } else {
                $("#manual").hide();
                $("#auto").show();
            }
        });       

        signatureImage();
    });

    var input = document.getElementById("signatureInput");

    input.addEventListener("input", function() {
        var signatures = document.querySelectorAll(".arial-text h4");
        for (var i = 0; i < signatures.length; i++) {
            signatures[i].textContent = input.value;
        }
    });

    function signatureImage() {
        var signatureImage = @json($adminData->adminInfo->signature_image); // Safely pass the PHP variable to JavaScript

        if (!signatureImage) {
            return;
        }

        // Encode the name dynamically
        var encodedName = btoa(signatureImage); // Base64 encode in JavaScript

        // Make the AJAX call to fetch the image URL
        return $.ajax({
            url: `{{ route('awsTemporaryImageData', ['name' => ':name']) }}`.replace(':name', encodedName),
            type: 'GET',
            success: function(response) {
                if (response.status) {                      
                    // Set the `src` of the image
                    $('#dynamicImage').attr('src', response.url);
                } else {
                }
            },
            error: function(xhr, status, error) {
            }
        });
        
    }

    $("#userForm").on('submit', function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        
        var state_id = $('#state').find(':selected').data('id');
        var county_id = $('#reg_state').find(':selected').data('id');
        var county = $('#reg_state').val();

        formData.append('state_id', state_id);
        formData.append('county_id', county_id);
        formData.append('county', county);

        $.ajax({
            url: "{{ route('update_users', ['id' => $adminData->id]) }}",
            data: formData,
            type: "POST",
            contentType: false, // Required for file uploads
            processData: false,
            beforeSend: function () {
                openLoader();
            },
            complete: function () {
                closeLoader();
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.reload();
                } else {
                    return toastr.error(response.message);
                }
            },
            error: function(xhr) {
                // Handle errors
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    // Display error messages for each form field
                    for (const [key, messages] of Object.entries(errors)) {
                        const errorMessage = messages.join(', ');
                        toastr.error(errorMessage);
                    }
                }
            }
        });
    });
</script>
@endsection
