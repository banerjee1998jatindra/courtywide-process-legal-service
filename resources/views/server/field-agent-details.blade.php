<?php

use Carbon\Carbon;
use App\Models\OrderJobsStatus;
use App\Helpers\StringHelper;
?>
@extends('server.app')
@section('content')
    <section class="orderMain">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-sm-12 mainTabs">
                    <ul class="nav nav-pills">
                        @if ($serverData->affiliate == 0)
                            <li class="nav-item">
                                <button type="button" class="nav-link {{ $activeTab == 'profile' ? 'active' : '' }}" data-toggle="pill" href="#profile">Profile</button>
                            </li>
                        @endif
                        <li class="nav-item">
                            <button type="button" class="nav-link {{ $activeTab == 'add_new_area' ? 'active' : '' }}" data-toggle="pill" href="#add_new_area">Jobs/Coverage Areas</button>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane {{ $activeTab == 'profile' ? 'active' : 'fade' }}" id="profile">
                            <div class="enable-disable-status d-flex justify-content-between align-items-center ">
                                <a href="#" onclick="updateStatus({{ $serverData->id }})" class="{{ $serverData->status == 1 ? 'd-none' : '' }}" id="enable_status">Enable Status</a>
                                <a href="#" onclick="updateStatus({{ $serverData->id }})" class="{{ $serverData->status == 0 ? 'd-none' : '' }}" id="disable_status">Disable Status</a>
                                <a href="{{ route('server_profile') }}" class="d-flex align-items-center backProcess"><i class="bi bi-arrow-left"></i> Back to Vendor</a>
                            </div>
                            <form class="row" action="{{ route('update_server_field_agents', ['id' => $serverData->id]) }}"
                                method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="agent_id" value="{{ $serverData->id }}" id="agent_id">
                                <input type="hidden" value="{{ $serverData->vendor_id }}" id="server_id">
                                @csrf
                                <div class="col-md-6">
                                    <div class="boxBody">
                                        <div class="col-md-12 mb-4">
                                            <label for="name" class="form-label">First Name:<span
                                                    class="required-field">*</span></label>
                                            <input type="text" class="form-control" name="fname"
                                                value="{{ $serverData->first_name }}">
                                            @error('fname')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        
                                        <div class="col-md-12 mb-4">
                                            <label for="name" class="form-label">Last Name:<span
                                                    class="required-field">*</span></label>
                                            <input type="text" class="form-control" name="lname"
                                                value="{{ $serverData->last_name }}">
                                            @error('lname')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        
                                        <div class="col-md-12 mb-4">
                                            <label for="email" class="form-label">Email:<span
                                                class="required-field">*</span></label>
                                            <input type="email" class="form-control" name="email"
                                                value="{{ $serverData->email }}">
                                            @error('email')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-12 mb-4">
                                            <label for="phone" class="form-label">Phone Number:<span
                                                class="required-field">*</span></label>
                                            <input type="text" class="form-control" id="field_agents_phone"
                                            name="phone" value="{{ $serverData->phone }}">
                                            @error('phone')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-12 mb-4">
                                            <label for="field_agents_office_phone" class="form-label">Mobile Number:</label>
                                            <input type="text" class="form-control" id="field_agents_office_phone"
                                            name="office_phone" value="{{ $serverData->office_phone }}">
                                            @error('office_phone')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="notes" class="form-label">Notes:</label>
                                            <div class="cont_wrapper">
                                                <textarea class="form-control" name="notes" id="notes">{{ $serverData->notes }}</textarea>
                                            </div>
                                            @error('notes')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="col-md-12 mb-4">
                                            <label for="signature_image" class="form-label">Signature Image:</label>
                                            <input type="file" class="form-control" id="signature_image"
                                            name="signature_image">
                                            <div id="signature_preview" class="mt-3">
                                                <!-- Preview will appear here -->
                                                @if ($serverData->signature)
                                                    <img id="dynamicImage" src="" alt="Loading...">                                      
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="boxBody">

                                        <div class="col-md-12">
                                            <div class="row">

                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="field_agents_role" class="form-label">Role:<span
                                                            class="required-field">*</span></label>
                                                        <select class="form-control custom-readonly" name="role" readonly>
                                                            <option value="">Select..</option>
                                                            <option value="{{ \App\Models\ProcessServer::ROLE_SERVER_VENDOR }}" {{ $serverData->role == \App\Models\ProcessServer::ROLE_SERVER_VENDOR ? 'selected' : '' }}>{{ ucfirst(\App\Models\ProcessServer::ROLE_SERVER_VENDOR) }}
                                                            </option>
                                                            <option value="{{ \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE }}" {{ $serverData->role == \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE ? 'selected' : '' }}>
                                                                {{ ucfirst(\App\Models\ProcessServer::ROLE_SERVER_VENDOR_AFFILIATE) }}</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="field_agents_mobile_carrier" class="form-label">Mobile Carrier:</label>
                                                        <select class="form-control" name="mobile_carrier">
                                                            <option value="">Select..</option>
                                                            @foreach ($mobileCarriers as $mobileCarrier)
                                                                <option value="{{ $mobileCarrier->id }}"
                                                                    {{ $serverData->mobile_carrier == $mobileCarrier->id ? 'selected' : '' }}>
                                                                    {{ $mobileCarrier->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                        
                                                <div class="col-md-12 mb-4">
                                                    <label for="driving_license_number" class="form-label">Driver's License Number:</label>
                                                    <input type="text" class="form-control" id="driving_license_number"
                                                    name="driving_license_number" value="{{ $serverData->driving_license_number }}">
                                                    @error('driving_license_number')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="Select Option" class="sect">Select State<span
                                                                class="required-field"> * </span></label>
                                                        <select class="form-select form-select-sm form-control"
                                                            aria-label=".form-select-sm example" name="state_id" id="state_id"
                                                            required="">
                                                            <option value="" selected="">Choose State
                                                            </option>
                                                            @foreach ($states as $state)
                                                                <option value="{{ $state->id }}"
                                                                    {{ $serverData->state_id == $state->id ? 'selected' : '' }}>
                                                                    {{ $state->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4 d-none">
                                                    <div class="mb-3">
                                                        <label for="">County</label>
                                                        <select class="form-control" id="county_id" name="county_id">
                                                            <option value="" {{ empty($serverData->county_id) ? 'selected' : '' }} disabled>Select..</option>
                                                            @foreach ($counties as $county)
                                                                <option value="{{ $county->id }}"
                                                                    {{ $serverData->county_id == $county->id ? 'selected' : '' }}>
                                                                    {{ $county->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                    
                                                <div class="col-md-12 d-none" id="california_service_types">
                                                    <div class="row">
                                                        <div class="col-md-12 mb-4">                                        
                                                            <label for="company_name" class="form-label">I am:<span class="required-field">*</span></label>
                                                            <div class="cont_wrapper service_register">
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_1" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}" onclick="serviceTypes()" {{ ($serverData->service_type == \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? 'checked' : ''}}>
                                                                    <label class="form-label" for="service_type_1">{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_2" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B }}" onclick="serviceTypes()" {{ ($serverData->service_type == \App\Models\ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B) ? 'checked' : ''}}>
                                                                    <label class="form-label" for="service_type_2">{{ \App\Models\ProcessServer::EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_3" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::NOT_A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}" onclick="serviceTypes()" {{ ($serverData->service_type == \App\Models\ProcessServer::NOT_A_REGISTERED_CALIFORNIA_PROCESS_SERVER) ? 'checked' : ''}}>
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
                                                                    <input type="radio" class="form-check-input" id="service_type_4" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}" onclick="serviceTypes()" {{ ($serverData->service_type == \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER) ? 'checked' : ''}}>
                                                                    <label class="form-label" for="service_type_4">{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="service_type_5" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}" onclick="serviceTypes()" {{ ($serverData->service_type == \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER) ? 'checked' : ''}}>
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
                                                                    <input type="radio" class="form-check-input" id="owner" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_OWNER }}" {{ ($serverData->registered_as == \App\Models\ProcessServer::REGISTERED_AS_OWNER) ? 'checked' : ''}}>
                                                                    <label class="form-label" for="owner">{{ \App\Models\ProcessServer::REGISTERED_AS_OWNER }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="employee" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE }}" {{ ($serverData->registered_as == \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE) ? 'checked' : ''}}>
                                                                    <label class="form-label" for="employee">{{ \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE }}</label>
                                                                </div>
                                                                <div class="form-check">
                                                                    <input type="radio" class="form-check-input" id="independent_contractor" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR }}" {{ ($serverData->registered_as == \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR) ? 'checked' : ''}}>
                                                                    <label class="form-label" for="independent_contractor">{{ \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR }}</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label for="reg_county" class="form-label">Registration County:<span class="required-field">*</span></label>
                                                            <div class="cont_wrapper">
                                                                <select class="form-control" id="reg_county" name="reg_county">
                                                                    <option value="" {{ empty($serverData->registration_county) ? 'selected' : '' }} disabled>Select..</option>
                                                                    @foreach ($counties as $county)
                                                                        <option value="{{ $county->id }}"
                                                                            {{ $serverData->registration_county == $county->id ? 'selected' : '' }}>
                                                                            {{ $county->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label for="reg_number" class="form-label">Registration No:<span class="required-field">*</span></label>
                                                            <div class="cont_wrapper">
                                                                <input type="text" class="form-control mb-2 mr-1 ml-1" name="reg_number" value="{{ $serverData->registration_no }}">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <div class="mb-3">
                                                                <label for="">Registration Expiry Date<span class="required-field"> *
                                                                    </span></label>
                                                                <input type="date" class="form-control" id="reg_expiry_date"
                                                                    placeholder="Registration Expiry Date" name="reg_expiry_date" value="{{ $serverData->registration_expiry_date }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane {{ $activeTab == 'add_new_area' ? 'active' : 'fade' }}" id="add_new_area">
                            <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 table-responsive" id="coverage_area_show">
                                        <form class="areaForm" method="GET">
                                            <div class="row mt-5">
                                                <div class="col-md-12 mb-4">
                                                    <h3 class="text-primary">Agent: {{ $serverData->name }}</h3>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Select Option" class="sect">Job Type</label>
                                                    <select class="form-select form-select-sm form-control job_type"
                                                        aria-label=".form-select-sm example" name="jobType"
                                                         required="">
                                                         <option value="">Select an option</option>
                                                        @foreach ($jobTypes as $jobType)
                                                            <option value="{{ $jobType->id }}">
                                                                {{ $jobType->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Select Option" class="sect">Add State</label>
                                                    <select class="form-select form-select-sm form-control area_state_id"
                                                        aria-label=".form-select-sm example" name="area_state_id[]"
                                                         required="" multiple disabled>
                                                        @foreach ($states as $state)
                                                            <option value="{{ $state->id }}" data-attr="{{ $state->code }}">{{ $state->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Select Option" class="sect">Add County</label>
                                                    <select class="form-select form-select-sm form-control area_county_id"
                                                        aria-label=".form-select-sm example" name="area_county_id[]"
                                                         required="" disabled>
                                                        <option value="" selected>Select County</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 city-scroll">
                                                    <label for="Select Option" class="sect">Add City</label>
                                                    <select class="form-select form-select-sm form-control area_city_id"
                                                        aria-label=".form-select-sm example" name="area_city_id[]"
                                                         required="" disabled>
                                                        <option value="" selected>Select City</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="cncl_tleb mt-5 areas_data d-none">
                                                    <div id="admin-listing_wrapper"
                                                        class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                        <div class="row">
                                                            <div class="col-sm-12 table-responsive">
                                                                <div class="accordion table-wrap" id="accordionExample">
                                                                    <div class="card">

                                                                        <div id="collapseOne" class="collapse show"
                                                                            aria-labelledby="headingOne"
                                                                            data-parent="#accordionExample">
                                                                            <div class="card-body">
                                                                                <div
                                                                                    class="table-responsive table-bordered">
                                                                                    <table id="all-areas" class="table no-footer">
                                                                                        <thead>
                                                                                            <tr role="row">
                                                                                                <th>State</th>
                                                                                                <th>County</th>
                                                                                                <th>City</th>
                                                                                                <th>Alias City</th>
                                                                                                <th>Zip Code</th>
                                                                                                <th>Routine</th>
                                                                                                <th>Priority</th>
                                                                                                <th>Urgent</th>
                                                                                                <th>On Demand
                                                                                                </th>
                                                                                                <th class="d-none">
                                                                                                    <h6>Status</h6>
                                                                                                    <select class="select-wrapper1 row_status" >
                                                                                                        <option value="1" selected>Active</option>
                                                                                                    </select>
                                                                                                </th>
                                                                                                <th>Assign</th>

                                                                                            </tr>
                                                                                        </thead>
                                                                                        <tbody class="areas" >
                                                                                        </tbody>                                                                                        
                                                                                    </table>
                                                                                    
                                                                                </div>
                                                                                <div id="admin-table">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="admin-table">
                                                                                                <div class="d-flex align-items-center">
                                                                                                    <div class="d-flex align-items-center"><p>Show &nbsp; </p>
                                                                                                        <select class="custom-select skipped_zips" id="exampleFormControlSelect1">
                                                                                                            <option value="3">3</option>
                                                                                                            <option value="25">25</option>
                                                                                                            <option value="50">50</option>
                                                                                                            <option value="100" selected>100</option>
                                                                                                        </select> 
                                                                                                      &nbsp; <p>entries</p></div>
                                                                                                    
                                                                                                      <p class="pagination-info" ></p>
                                                                                                    
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="admin-button d-flex justify-content-end">
                                                                                                <button type="button"  class="btn btn-primary first_page">First</button>
                                                                                                <button type="button"  data-attr="" class="btn btn-primary previous_page">Previous</button>
                                                                                                <button type="button"  data-attr="1" class="btn btn-primary current_page">1</button>
                                                                                                <button type="button"  data-attr="" class="btn btn-primary next_page">Next</button>
                                                                                                <button type="button"  class="btn btn-primary last_page">Last</button>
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
                        <button type="button" class="btn btn-primary" id="save_field_agent_signature">Save
                            changes</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom_js')
    <script>
        let coverage_area_add = $('#coverage_area_add');
        let coverage_area_show = $('#coverage_area_show');
        $(document).ready(function() {

            showCoverageAreaTable(1);
            stateDetails();
            $("#state_id").select2();
            coverage_area_show.find(".area_state_id").select2();

            signatureImage();
        });

        $('#signature_image').on('change', function () {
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

        coverage_area_add.find(".job_type").on('change', function() {
            $(this).attr('disabled', true);
        });

        new Cleave('#field_agents_phone', {
            phone: true,
            phoneRegionCode: 'US'
        });

        new Cleave('#field_agents_office_phone', {
            phone: true,
            phoneRegionCode: 'US'
        });

        // jQuery to close modal when close button is clicked
        $(document).on('click', '.btn-close', function() {
            $('.signatureModal').modal('hide');
            setTimeout(function() {
                $('#addFieldAgentModal').modal('show');
            }, 500); // Adjust the delay as needed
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
        });


        $("input[name='payment_type']").on('change', function(e) {
            e.preventDefault();

            if ($(this).val() == 'ACH') {
                $("#ach-type").show();
                $("#card-type").hide();
            } else {
                $("#ach-type").hide();
                $("#card-type").show();
            }
        });

        function updateStatus(server_id) {
            // Prompt the user for confirmation
            const userConfirmed = confirm("Are you sure you want to change this?");

            if (userConfirmed) {

                $.ajax({
                    type: "POST",
                    url: "/server/update-process-server-status-change",
                    data: {
                        server_id: server_id
                    },
                    success: (response) => {
                        
                        if (response.processServerData.status == 1) {
                            $('#enable_status').addClass('d-none');
                            $('#disable_status').removeClass('d-none');
                        } else {
                            $('#enable_status').removeClass('d-none');
                            $('#disable_status').addClass('d-none');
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
        $(document).on('click', '.cancel-btn', function() {
            $(this).closest('.modal').modal('hide');
        });

        // Toggle bar field visibility based on attorney checkbox state within each modal
        $('.attorney').on('change', function() {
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

            // Serialize form data
            const formData = $(this).serialize();

            // AJAX request
            $.ajax({
                url: $(this).attr('action'), // Use the form's action attribute
                method: $(this).attr('method'), // Use the form's method attribute
                data: formData,
                success: function(response) {
                    // Handle success response
                    // Display a success message, clear form, or redirect
                    toastr.success("Form submitted successfully!");
                    $('#account_users_form')[0].reset(); // Clear the form if needed
                    $('#account_users_form').find('.alert-danger').remove();
                },
                error: function(xhr) {
                    // Handle errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        // Display error messages for each form field
                        for (const [key, messages] of Object.entries(errors)) {
                            const errorMessage = messages.join(', ');
                            $(`[name="${key}"]`).after(
                                `<div class="alert alert-danger">${errorMessage}</div>`);
                        }
                    }
                }
            });

        });

        $('#field_agents_form').on('submit', function(e) {
            e.preventDefault();
            var server_id = $('#server_id').val();

            // Serialize form data
            const formData = $(this).serialize();

            // AJAX request
            $.ajax({
                url: $(this).attr('action'), // Use the form's action attribute
                method: $(this).attr('method'), // Use the form's method attribute
                data: formData,
                success: function(response) {
                    // Handle success response
                    // Display a success message, clear form, or redirect
                    toastr.success("Form submitted successfully!");
                    window.location.href = '/view-vendor/'+ server_id +'?tab=field_agents';
                },
                error: function(xhr) {
                    // Handle errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        // Display error messages for each form field
                        for (const [key, messages] of Object.entries(errors)) {
                            const errorMessage = messages.join(', ');
                            $(`[name="${key}"]`).after(
                                `<div class="alert alert-danger">${errorMessage}</div>`);
                        }
                    }
                }
            });

        });

        $('#edit_account_users_form').on('submit', function(e) {
            e.preventDefault();

            // Serialize form data
            const formData = $(this).serialize();

            // AJAX request
            $.ajax({
                url: $(this).attr('action'), // Use the form's action attribute
                method: $(this).attr('method'), // Use the form's method attribute
                data: formData,
                success: function(response) {
                    // Handle success response
                    // Display a success message, clear form, or redirect
                    toastr.success("Form updated successfully!");
                    $('#edit_account_users_form').find('.alert-danger').remove();

                    new Cleave('#account_edit_users_phone', {
                        phone: true,
                        phoneRegionCode: 'US'
                    });
                },
                error: function(xhr) {
                    // Handle errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        // Display error messages for each form field
                        for (const [key, messages] of Object.entries(errors)) {
                            const errorMessage = messages.join(', ');
                            $(`[name="${key}"]`).after(
                                `<div class="alert alert-danger">${errorMessage}</div>`);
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
                url: '/user-details/' + userId, // Use the form's action attribute
                method: 'GET', // Use the form's method attribute
                success: function(response) {
                    $('#edit_account_users_form').find('#user_id').val(userId);
                    $('#edit_account_users_form').find('[name="name"]').val(response.name);
                    $('#edit_account_users_form').find('[name="email"]').val(response.email);
                    $('#edit_account_users_form').find('[name="phone"]').val(response.phone);

                    // Check the attorney checkbox if the value is 1
                    if (response.attorney === 1) {
                        $('#edit_account_users_form').find('.attorney').prop('checked', true);
                        $('.bar_field').show(); // Show the bar field
                        $('#edit_account_users_form').find('[name="bar_id"]').val(response.attorney_info
                            .b_id); // Set the value of the Bar ID input
                    }

                    new Cleave('#account_edit_users_phone', {
                        phone: true,
                        phoneRegionCode: 'US'
                    });
                }
            });
        });

        // jQuery to close modal when close button is clicked
        $(document).on('change', '#state_id', function(e) {
            e.preventDefault();
            $('#county_id').html('');
            $('#reg_county').html('');
            stateDetails();
            resetInput();
            $('#california_server').addClass('d-none');
            
            $('#california_service_types, #non_california_service_types')
            .find('input, select')
            .each(function() {
                if ($(this).is(':radio') || $(this).is(':checkbox')) {
                    $(this).prop('checked', false); // Uncheck radio buttons and checkboxes
                }
            });
        });



        // Show Coverage Areas Data

        coverage_area_show.find(".job_type").on('change', function() {
            coverage_area_show.find('.area_state_id').attr('disabled', false);
            coverage_area_show.find('.area_county_id').attr('disabled', false);
            coverage_area_show.find('.area_city_id').attr('disabled', false);
            showCoverageAreaTable(1);
        });

        // jQuery to close modal when close button is clicked
        coverage_area_show.find('.area_state_id').on('change', function(e) {
            e.preventDefault();
            var area_state_id = coverage_area_show.find('.area_state_id').val();
            

            getCountiesByMultipleStates(area_state_id).then(function(response) {

                if (response.status && response.counties) {
                    coverage_area_show.find(".area_county_id").attr("multiple", "multiple");
                    coverage_area_show.find('.area_county_id').html('');
                    coverage_area_show.find('.area_county_id').append(`<option value="">Select County</option>`);
                    coverage_area_show.find('.area_city_id').html('');
                    coverage_area_show.find('.area_city_id').append(`<option value="">Select City</option>`);
                    // Map through counties to generate option elements
                    let options = response.counties.map(function(county) {
                        return `<option value="${county.id}">${county.name}</option>`;
                    }).join(''); // Join the array into a single string


                    // Append the options to the select element
                    coverage_area_show.find('.area_county_id').append(options);
                    coverage_area_show.find(".area_county_id").select2({
                        placeholder: "Select Counties",
                        allowClear: true
                    });

                    showCoverageAreaTable(1);
                }
            }).catch(function(error) {});
        });

        // jQuery to close modal when close button is clicked
        coverage_area_show.find('.area_county_id').on('change', function(e) {
            e.preventDefault();
            var area_state_id = coverage_area_show.find('.area_state_id').val();
            var area_county_id = coverage_area_show.find('.area_county_id').val();

            getCitiesByMultipleCounties(area_state_id, area_county_id).then(function(response) {

                if (response.status && response.cities) {
                    coverage_area_show.find('.area_city_id').html('');
                    coverage_area_show.find(".area_city_id").attr("multiple", "multiple");
                    let options = `<option value="select_all">Select All Cities</option>`;
                    // Map through cities to generate option elements
                    options += response.cities.map(function(city) {
                        return `<option value="${city.alias_name}">${city.alias_name}</option>`;
                    }).join(''); // Join the array into a single string

                    // Append the options to the select element
                    coverage_area_show.find('.area_city_id').append(options);
                    coverage_area_show.find(".area_city_id").select2({
                        placeholder: "Select Cities",
                        allowClear: true
                    });

                    showCoverageAreaTable(1);
                }
            }).catch(function(error) {});
        });

        // jQuery to close modal when close button is clicked
        coverage_area_show.find('.area_city_id').on('change', function(e) {
            e.preventDefault();
            let selectedValues = $(this).val();
            

            if (selectedValues && selectedValues.includes('select_all')) {
                // Get all option values
                let allOptions = coverage_area_show.find('.area_city_id option').map(function () {
                    return $(this).val();
                }).get();

                // Exclude "select_all" from the selection
                allOptions = allOptions.filter(value => value !== 'select_all');

                // Set all options as selected
                $(this).val(allOptions).trigger('change');
            }
            else{
                showCoverageAreaTable(1);
            }
        });

        function stateDetails(){

            var state_id = $('#state_id').val();
            const california_state_id = '{{ $california_state_id }}';
            const county_id = $('#county_id').val();
            const reg_county = $('#reg_county').val();

            if (!county_id) {
                
                getCounty(state_id).then(function(response) {
                    if (response.status && response.counties) {
                        $('#county_id').html('');
                        $('#county_id').append(`<option value="">Select..</option>`);
                        // Map through counties to generate option elements
                        let options = response.counties.map(function(county) {
                            return `<option value="${county.id}">${county.name}</option>`;
                        }).join(''); // Join the array into a single string

                        // Append the options to the select element
                        $('#county_id').append(options);
                        $("#county_id").select2();
                    }
                }).catch(function(error) {});
                
            }

            if (!reg_county) {
                
                getCounty(state_id).then(function(response) {
                    if (response.status && response.counties) {                        
                        $('#reg_county').html('');
                        $('#reg_county').append(`<option value="">Select..</option>`);
                        // Append the options to the select element
                        let options = response.counties.map(function(county) {
                            return `<option value="${county.id}">${county.name}</option>`;
                        }).join(''); // Join the array into a single string
                        $('#reg_county').append(options);
                        $("#reg_county").select2();
                    }
                }).catch(function(error) {});
                
            }
            
            
            
            if (state_id == california_state_id) {
                $('#non_california_service_types').addClass('d-none');
                $('#california_service_types').removeClass('d-none');
            } else {
                $('#non_california_service_types').removeClass('d-none');
                $('#california_service_types').addClass('d-none');
            }
            
            // Define the target value
            const registered_ca_process_server = "{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}";
            const licensed_process_server = "{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}";

            // Get the checked value of the radio button group
            const selectedValue = $('input[name="service_types"]:checked').val();

            // Compare the checked value with the target value
            if (selectedValue === registered_ca_process_server || selectedValue === licensed_process_server) {
                $('#california_server').removeClass('d-none');
            } else {
                $('#california_server').addClass('d-none');
                resetInput();
            }
        }

        function getCountiesByMultipleStates(state_ids) {            
            return $.ajax({
                url: '/get-counties-by-multiple-states',
                method: 'GET',
                data: {
                    state_ids: state_ids // Get state_ids from the form
                }
            });
        }

        function getCitiesByMultipleCounties(state_ids, county_ids) {
            return $.ajax({
                url: '/get-cities-by-multiple-counties',
                method: 'GET',
                data: {
                    state_ids: state_ids,
                    county_ids: county_ids
                }
            });
        }

        function showCoverageAreaTable( paged = 1) {
            var server_id = $('#server_id').val();
            var agent_id = $('#agent_id').val();
            var skipped_zips = coverage_area_show.find('.skipped_zips').find('option:selected').val();            
            var area_state_id = coverage_area_show.find('.area_state_id').val();
            var area_county_id = coverage_area_show.find('.area_county_id').val();
            var area_city_id = coverage_area_show.find('.area_city_id').val();
            var job_type = coverage_area_show.find('.job_type').val();
            var status = coverage_area_show.find('.row_status').val();       

            if (job_type != '' && job_type != null) {
                // Fetch data using AJAX
                $.ajax({
                    url: '/filter-zips-by-multiple-data', // Replace with your server endpoint
                    type: 'POST', // or 'POST' depending on your requirement
                    data: {
                        server_id: server_id,
                        agent_id: agent_id,
                        skipped_zips: skipped_zips,
                        area_state_id: area_state_id,
                        area_county_id: area_county_id,
                        area_city_id: area_city_id,
                        job_type: job_type,
                        paged: paged,
                        status: status
                    },
                    success: function(response) {
                        if (area_state_id) {
                            coverage_area_show.find('.areas_data').removeClass('d-none');
                            coverage_area_show.find('.state_name').html(coverage_area_show.find(".area_state_id option:selected").data('attr'));                        
                        }

                        coverage_area_show.find('.areas').html('');
                        
                        const areas = response.zips; // Assuming the response is an array of areas
                        const next_paged = response.next_paged;
                        const totalEntries = response.total_zips_count;
                        const currentPage = response.current_page;

                        // Calculate starting and ending entries
                        const startEntry = (currentPage - 1) * skipped_zips + 1;
                        const endEntry = Math.min(currentPage * skipped_zips, totalEntries);
                        let rows = '';
                        let currentCounty = ''; // Track the current county
                        let currentState = ''; // Track the current county
                        let stateCounter = 0; // To generate unique classes for states
                        let countyCounter = 0; // To generate unique classes for counties

                        if (areas.length != 0) {
                            

                            // Generate table rows dynamically
                            areas.forEach(area => {
                                // Check if serve_coverage_area exists and has data
                                const serveCoverageArea = area.serve_coverage_area && area.serve_coverage_area.length > 0
                                    ? area.serve_coverage_area[0] // Assuming we handle the first coverage area for simplicity
                                    : null;

                                // Extract fees and status if serve_coverage_area exists
                                const routineFees = serveCoverageArea ? serveCoverageArea.routine_fees : '';
                                const priorityFees = serveCoverageArea ? serveCoverageArea.priority_fees : '';
                                const urgentFees = serveCoverageArea ? serveCoverageArea.urgent_fees : '';
                                const onDemandFees = serveCoverageArea ? serveCoverageArea.on_demand_fees : '';
                                const status = serveCoverageArea ? serveCoverageArea.status : 0; // Default to 0 (inactive)

                                // Check if the state has changed
                                if (currentState !== area.state.name) {
                                    // Add a new state header row
                                    currentState = area.state.name;
                                    stateCounter++;
                                    rows += `
                                        <tr class="state-header text-uppercase fw-bold pointer text-primary" data-state="state-${stateCounter}">
                                            <td colspan="11">STATE : ${currentState}<span class="arrow"><i class="bi bi-arrow-down-up"></i></span></td>
                                        </tr>  
                                    `;
                                }

                                // Check if the county has changed
                                if (currentCounty !== area.county.name) {
                                    // Add a new county header row
                                    currentCounty = area.county.name;
                                    countyCounter++;
                                    rows += `
                                        <tr class="county-header fw-bold pointer text-primary d-none" data-state="state-${stateCounter}" data-county="county-${countyCounter}">
                                            <td colspan="11">COUNTY : ${currentCounty}<span class="arrow"><i class="bi bi-arrow-down-up"></i></span></td>
                                        </tr>  
                                    `;
                                }

                                rows += `
                                    <tr class="area-row d-none" data-state="state-${stateCounter}" data-county="county-${countyCounter}">
                                        <td scope="row">${area.state.code}</td>
                                        <td>${area.county.name}</td>
                                        <td>${area.city.name}</td>
                                        <td>${area.city.alias_name}</td>
                                        <td>${area.zip_code}</td>
                                        <td><input type="number" class="form-control coverage_fees_${area.id} routine_fees_${area.id}"  value="${routineFees}" readonly>
                                        </td>
                                        <td><input type="number" class="form-control coverage_fees_${area.id} priority_fees_${area.id}"  value="${priorityFees}" readonly>
                                        </td>
                                        <td><input type="number" class="form-control coverage_fees_${area.id} urgent_fees_${area.id}"  value="${urgentFees}" readonly>
                                        </td>
                                        <td><input type="number" class="form-control coverage_fees_${area.id} on_demand_fees_${area.id}"  value="${onDemandFees}" readonly>
                                        </td>
                                        <td>
                                            <input type="checkbox" 
                                                class="form-check-input area-checkbox_${area.serve_coverage_area[0].id}" 
                                                id="checkbox_${area.serve_coverage_area[0].id}" 
                                                ${area.agent_coverage_area && area.agent_coverage_area.length > 0 ? 'checked' : ''} 
                                                onchange="assignAgent(${area.serve_coverage_area[0].id}, ${area.id})">
                                            <label for="checkbox_${area.id}" class="form-check-label field_agent_checkbox" for="checkbox_${area.serve_coverage_area[0].id}">Assign</label>
                                        </td>
                                    </tr>
                                `;
                            });    

                            
                            
                            

                            // Update the <p> tag
                            coverage_area_show.find('.pagination-info').text(`Showing ${startEntry} to ${endEntry} of ${totalEntries} entries`);                        
                            
                        } else {

                            rows += `
                                <tr class="accordion-body text-center">
                                    <td colspan="11">No Data Found</td>
                                </tr>
                            `;
                            // Update the <p> tag
                            coverage_area_show.find('.pagination-info').text(`Showing 0 to ${endEntry} of ${totalEntries} entries`);
                            
                        }
                        
                        //Inject new rows into the table body
                        coverage_area_show.find('.areas').html(rows);


                        // Initially hide all county and area rows
                        $('.county-header, .area-row').addClass('d-none');

                        coverage_area_show.find('.current_page').data('attr', currentPage);
                        coverage_area_show.find('.current_page').html(currentPage);

                        if (paged == 1) {
                            coverage_area_show.find('.first_page').hide();
                            coverage_area_show.find('.previous_page').hide();
                            coverage_area_show.find('.next_page').show();
                            coverage_area_show.find('.last_page').show();
                            if (skipped_zips >= response.total_zips_count) {
                                coverage_area_show.find('.next_page').hide();
                                coverage_area_show.find('.last_page').hide();                                
                            }
                        }                        
                        else if (paged == response.total_pages) {
                            coverage_area_show.find('.first_page').show();
                            coverage_area_show.find('.previous_page').show();
                            coverage_area_show.find('.next_page').hide();
                            coverage_area_show.find('.last_page').hide();                            
                        }
                        else{
                            coverage_area_show.find('.first_page').show();
                            coverage_area_show.find('.previous_page').show();
                            coverage_area_show.find('.next_page').show();
                            coverage_area_show.find('.last_page').show();
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error('Error! Please try again');
                    }
                    
                });
            }
        }

        function formatString(str) {
            return str.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        }

        function assignAgent(serve_coverage_area_id, area_id) {
            var server_id = $('#server_id').val();
            var isChecked  = $('#checkbox_'+serve_coverage_area_id).is(':checked');
            var agent_id = $('#agent_id').val();
                   

            // Fetch data using AJAX
            $.ajax({
                url: '/server/assign-agent-coverage-area', // Replace with your server endpoint
                type: 'GET', // or 'POST' depending on your requirement
                data: {
                    agent_id: agent_id,
                    server_id: server_id,
                    serve_coverage_area_id: serve_coverage_area_id,
                    area_id: area_id
                },
                success: function(response) {
                    toastr.success(response.message);
                },
                error: function(xhr, status, error) {
                    toastr.error('Error! Please try again');
                }
                
            });
            
        }

        coverage_area_show.find('.first_page').on('click', function() {
            showCoverageAreaTable(1);
        });

        coverage_area_show.find('.previous_page').on('click', function() {
            var current_page = parseInt(coverage_area_show.find('.current_page').data('attr'));
            previous_page = current_page - 1;
            showCoverageAreaTable(previous_page);
        });

        coverage_area_show.find('.next_page').on('click', function() {
            var current_page = parseInt(coverage_area_show.find('.current_page').data('attr'));
            next_page = current_page + 1;    
            showCoverageAreaTable(next_page);
        });

        coverage_area_show.find('.last_page').on('click', function() {
            showCoverageAreaTable('last');
        });

        coverage_area_show.find('.skipped_zips').on('change', function() {
            showCoverageAreaTable(1);
        });

        coverage_area_show.find('.row_status').on('change', function() {
            showCoverageAreaTable(1);            
        });



        // Toggle counties when a state header is clicked
        $(document).on('click', '.state-header', function () {
            const stateClass = $(this).data('state');
            
            // Select related elements that are not `.state-header` and not `.area-row`
            const relatedElements = $(`[data-state="${stateClass}"]`).not('.state-header, .area-row');
            
            // Toggle visibility by adding/removing the 'd-none' class
            relatedElements.each(function () {
                $(this).toggleClass('d-none');
            });

            // Check for `.area-row` elements with the matching stateClass and hide them if visible
            $(`[data-state="${stateClass}"].area-row`).each(function () {
                if (!$(this).hasClass('d-none')) {
                    $(this).addClass('d-none');
                }
            });
        });

        // Toggle areas when a county header is clicked
        $(document).on('click','.county-header', function () {
            const countyClass = $(this).data('county');
            // Select all related areas under this county and toggle the `d-none` class
            $(`[data-county="${countyClass}"]`).not('.county-header').each(function () {
                $(this).toggleClass('d-none');
            });
        });

        function serviceTypes() {
            var selectedValue = $('input[name="service_types"]:checked').val();
            
            
            const registeredAsOwner = '{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}'; // Inject the Laravel constant

            if (selectedValue == registeredAsOwner) {
                $('#california_server').removeClass('d-none');
            } else {
                $('#california_server').addClass('d-none');
            }        
        }

        function getCounty(state_id) {
            return $.ajax({
                url: '/get-county/' + state_id,
                method: 'GET'
            });
        }

        function serviceTypes() {
            var selectedValue = $('input[name="service_types"]:checked').val();
            
            
            const licensed_process_server = '{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}'; // Inject the Laravel constant
            const registered_ca_process_server = '{{ \App\Models\ProcessServer::A_REGISTERED_CALIFORNIA_PROCESS_SERVER }}'; // Inject the Laravel constant

            if (selectedValue == licensed_process_server || selectedValue == registered_ca_process_server) {
                $('#california_server').removeClass('d-none');
            } else {
                $('#california_server').addClass('d-none');
            }
            
            resetInput();
            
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

        function signatureImage() {
        var signatureImage = @json($serverData->signature); // Safely pass the PHP variable to JavaScript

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


    </script>
@endsection
