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
                <div class="col-sm-12 mainTabs">
                    <div class="d-flex justify-content-between align-items-center ">
                        <ul class="nav nav-pills align-items-center">
                            <li class="nav-item">
                                <button type="button" class="nav-link {{ $activeTab == 'profile' ? 'active' : '' }}" data-toggle="pill" href="#profile">Profile</button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link {{ $activeTab == 'add_new_area' ? 'active' : '' }}" data-toggle="pill" href="#add_new_area">Jobs/Coverage Areas</button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link {{ $activeTab == 'field_agents' ? 'active' : '' }}" data-toggle="pill" href="#field_agents">Field
                                    Agents</button>
                            </li>
                        </ul>
                        <h4 class="vendor-details-company">{{ $serverData->company_name }}</h4>
                    </div>
                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div class="tab-pane {{ $activeTab == 'profile' ? 'active' : 'fade' }}" id="profile">
                            <div class="enable-disable-status d-flex justify-content-between align-items-center ">
                                <a href="#" onclick="updateStatus({{ $serverData->id }})" class="{{ $serverData->status == 1 ? 'd-none' : '' }}" id="enable_status">Enable Status</a>
                                <a href="#" onclick="updateStatus({{ $serverData->id }})" class="{{ $serverData->status == 0 ? 'd-none' : '' }}" id="disable_status">Disable Status</a>
                                <a href="{{ route('processServers') }}" class="d-flex align-items-center backProcess"><i class="bi bi-arrow-left"></i> Back to Process Server</a>
                            </div>
                            <form class="row" action="{{ route('update_vendors', ['id' => $serverData->id]) }}"
                                method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="col-md-6">
                                    <div class="boxBody">
                                        <div class="col-md-12 mb-4">
                                            <label for="company_name" class="form-label">Vendor (Company) Name:<span
                                                    class="required-field">*</span></label>
                                            <input type="text" class="form-control mb-2" name="company_name"
                                                value="{{ $serverData->company_name }}">
                                            @error('company_name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="name" class="form-label">Contact Name:<span
                                                    class="required-field">*</span></label>
                                            <input type="text" class="form-control mb-2" name="name"
                                                value="{{ $serverData->name }}">
                                            @error('name')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-12 mb-4">
                                            <label for="street_address_1" class="form-label">Street Address 1:<span
                                                    class="required-field">*</span></label>
                                            <div class="cont_wrapper">
                                                <textarea class="form-control mb-2" name="street_address_1" id="street_address_1">{{ $serverData->street_address_1 }}</textarea>
                                            </div>
                                            @error('street_address_1')
                                                <div class="alert alert-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-4">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="Select Option" class="sect">State<span
                                                                class="required-field"> * </span></label>
                                                        <select class="form-select form-select-sm form-control"
                                                            aria-label=".form-select-sm example" name="state"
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
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="">Zip-Code<span class="required-field"> *
                                                            </span></label>
                                                        <input type="text" class="form-control mb-2" id="zipcode"
                                                            placeholder="Enter Zipcode" name="zipcode"
                                                            value="{{ $serverData->zip_code }}" required="">
                                                    </div>
                                                </div>
        
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label for="">City<span class="required-field"> *
                                                            </span></label>
                                                        <input type="text" class="form-control" id="city"
                                                            placeholder="Enter City" name="city"
                                                            value="{{ $serverData->city }}" required="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-12 mb-4">
                                            <label for="phone" class="form-label">Notes:</label>
                                            <div class="cont_wrapper">
                                                <textarea class="form-control" name="notes" id="notes">{{ $serverData->notes }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-4">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="boxBody">
                                        <div class="col-md-12">
                                            <div class="row">
                                                <div class="col-md-12 mb-4">
                                                    <label for="activated_date" class="form-label">Start (Activated) Date:<span
                                                            class="required-field">*</span></label>
                                                    <input type="text" class="form-control mb-2" name="activated_date"
                                                        value="{{ date('dS F Y', strtotime($serverData->created_at)) }}"
                                                        readonly>
                                                    @error('activated_date')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-12 mb-4">
                                                    <label for="email" class="form-label">Email:<span
                                                            class="required-field">*</span></label>
                                                    <input type="email" class="form-control mb-2" name="email"
                                                        value="{{ $serverData->email }}">
                                                    @error('email')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-12 mb-4">
                                                    <label for="street_address_2" class="form-label">Street Address 2 (Suite #):</label>
                                                    <div class="cont_wrapper">
                                                        <textarea class="form-control mb-2" name="street_address_2" id="street_address_2">{{ $serverData->street_address_2 }}</textarea>
                                                    </div>
                                                    @error('street_address_2')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="col-md-12 mb-4">
                                                    <label for="phone" class="form-label">Phone Number:<span
                                                            class="required-field">*</span></label>
                                                    <input type="text" class="form-control mb-2" name="phone"
                                                        id="phone" value="{{ $serverData->phone }}">
                                                    @error('phone')
                                                        <div class="alert alert-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                
                                                <div class="col-md-12 mb-4">
                                                    <label for="role" class="form-label">Role:<span
                                                        class="required-field">*</span></label>
                                                    <div class="cont_wrapper">
                                                        <select class="form-control custom-readonly" name="role" readonly>
                                                            <option value="">Select..</option>
                                                            <option value="{{ \App\Models\ProcessServer::ROLE_SERVER_VENDOR }}" {{ $serverData->role == \App\Models\ProcessServer::ROLE_SERVER_VENDOR ? 'selected' : '' }}>{{ ucfirst(\App\Models\ProcessServer::ROLE_SERVER_VENDOR) }}
                                                            </option>
                                                            <option value="{{ \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE }}" {{ $serverData->role == \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE ? 'selected' : '' }}>
                                                                {{ ucfirst(\App\Models\ProcessServer::ROLE_SERVER_VENDOR_AFFILIATE) }}</option>
                                                        </select>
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

                                        <div class="row">
                                            <div class="col-md-9">
                                                <h3 class="text-primary">All coverage areas</h3>
                                            </div>
                                            <div class="col-md-3">                                        
                                                <div style="text-align: end">
                                                    <button type="button" class="btn btn-primary admin-add-button" style="margin-bottom:0;"><i class="fa fa-plus" aria-hidden="true"></i> &nbsp;&nbsp;Add</button>
                                                </div>
                                            </div>
                                        </div>
                                        <form class="areaForm" method="GET">
                                            <div class="row mt-5">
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
                                                    <select class="form-select form-select-sm form-control area_city_id "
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
                                                                <div class="accordion table-wrap">
                                                                    <div class="card">

                                                                        <div class="">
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
                                                                                                <th style="width:97px; padding: 13px;">
                                                                                                    <h6>Status</h6>
                                                                                                    <select class="select-wrapper1 row_status" >
                                                                                                        <option value="all">All
                                                                                                        </option>
                                                                                                        <option value="1">Active</option>
                                                                                                        <option value="0">Inactive
                                                                                                        </option>
                                                                                                    </select>
                                                                                                </th>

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
                                    <div class="col-sm-12 table-responsive d-none" id="coverage_area_add">

                                        <div class="row">
                                            <div class="col-md-9">
                                                <h3 class="text-primary">Add new coverage area</h3>
                                            </div>
                                            <div class="col-md-3"> 
                                        
                                                <div style="text-align: end">
                                                    <button class="btn btn-sm btn-danger btn-sm admin-cancel-button">
                                                        <i class="ti-close"></i> Cancel
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <form class="areaForm" method="GET">
                                            <div class="row mt-5">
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
                                                        aria-label=".form-select-sm example" name="area_state_id"
                                                         required="">
                                                        <option value="" selected disabled>Select State</option>
                                                        @foreach ($states as $state)
                                                            <option value="{{ $state->id }}" data-attr="{{ $state->code }}">{{ $state->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Select Option" class="sect">Add County</label>
                                                    <select class="form-select form-select-sm form-control area_county_id"
                                                        aria-label=".form-select-sm example" name="area_county_id"
                                                         required="">
                                                        <option value="" selected disabled>Select County</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 city-scroll">
                                                    <label for="Select Option" class="sect">Add City</label>
                                                    <select class="form-select form-select-sm form-control area_city_id"
                                                        aria-label=".form-select-sm example" name="area_city_id[]"
                                                         required="">
                                                        <option value="" selected disabled>Select City</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="cncl_tleb mt-5 areas_data d-none">
                                                    <form id="coverageForm" method="POST" action="/save-coverage-data">
                                                        <div id="admin-listing_wrapper"
                                                        class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                        <div class="row">
                                                            <div class="col-sm-12 table-responsive">
                                                                  <div class=text-right><button type="button" class="btn btn-success coverage-area-save" onclick="getCoverageFormData()">Save</button></div>  
                                                                    <!-- Save Button on Accordion -->
                                                                    <div class="accordion table-wrap" id="accordionExample">
                                                                        <div class="card">
                                                                            <div class="card-header" id="headingOne">
                                                                                <h2 class="mb-0">
                                                                                    <button
                                                                                        class="btn btn-link btn-block text-left state_name"
                                                                                        type="button" data-toggle="collapse"
                                                                                        data-target="#collapseOne"
                                                                                        aria-expanded="true"
                                                                                        aria-controls="collapseOne" >
                                                                                    </button>
                                                                                </h2>
                                                                            </div>
    
                                                                            <div id="collapseOne" class="collapse"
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
                                                                                                    <th style="width:97px; padding: 13px;">
                                                                                                        <h6>Status</h6>
                                                                                                        <select class="select-wrapper1 row_status" >
                                                                                                            <option value="all">All
                                                                                                            </option>
                                                                                                            <option value="1">Active</option>
                                                                                                            <option value="0">Inactive
                                                                                                            </option>
                                                                                                        </select>
                                                                                                    </th>
                                                                                                    <th>Action</th>
    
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
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane {{ $activeTab == 'field_agents' ? 'active' : 'fade' }}" id="field_agents">
                            @if ($serverData->affiliate == 0)
                                <h5>
                                    <button type="button" data-toggle="modal" data-target="#addFieldAgentModal" id="addFieldAgentButton"
                                        class="btn btn-primary mb-2 "><i class="fa fa-plus" aria-hidden="true"></i>Add Field
                                        Agents
                                    </button>
                                </h5>
                            @endif
                            <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 table-responsive">

                                        <div class="row">
                                            <div class="col-12">
                                                <form id="adminForm" method="GET">
                                                    <input type="hidden" value="{{ $serverData->id }}" id="server_id">
                                                </form>

                                                <div class="cncl_tleb mt-5" id="agents_data">
                                                    <div id="admin-listing_wrapper"
                                                        class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                        <div class="row">
                                                            <div class="col-sm-12 table-responsive">
                                                                <table id="all-agents" class="table dataTable no-footer"
                                                                    role="grid" aria-describedby="admin-listing_info">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th class="sorting" tabindex="0"
                                                                                aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Purchased On: activate to sort column ascending">
                                                                                Name</th>
                                                                            <th class="sorting" tabindex="0"
                                                                                aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Purchased On: activate to sort column ascending">
                                                                                Email</th>
                                                                            <th class="sorting_desc" tabindex="0"
                                                                                aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Order #: activate to sort column ascending"
                                                                                aria-sort="descending">Role
                                                                            </th>
                                                                            <th class="sorting" tabindex="0"
                                                                                aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Customer: activate to sort column ascending">
                                                                                Status</th>
                                                                            <th class="sorting" tabindex="0"
                                                                                aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Customer: activate to sort column ascending">
                                                                                Action</th>

                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="agents">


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
                </div>
            </div>
        </div>


        <!-- Manual Signature Modal -->
        <div class="modal fade addFieldAgentModal vendor-field-agent-modal" id="addFieldAgentModal" tabindex="-1"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Field Agent</h5>
                    </div>
                    <div class="modal-body">
                        <form class="row" id="account_users_form" action="{{ route('store_field_agents') }}" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="owner_id" value="{{ $serverData->id }}">
                            @csrf

                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">First Name:<span class="required-field">*</span></label>
                                <input type="text" class="form-control mb-2" name="fname" value="{{ old('fname') }}">
                                @error('fname')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">Last Name:<span class="required-field">*</span></label>
                                <input type="text" class="form-control mb-2" name="lname" value="{{ old('lname') }}">
                                @error('lname')
                                <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="email" class="form-label">Email:<span class="required-field">*</span></label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2" name="email"
                                        value="{{ old('email') }}">
                                        @error('email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="field_agents_phone" class="form-label">Phone Number:<span class="required-field">*</span></label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2" id="field_agents_phone"
                                        name="phone" value="{{ old('field_agents_phone') }}">
                                        @error('phone')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="field_agents_mobile_number" class="form-label">Mobile Number:</label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2"
                                        id="field_agents_mobile_number" name="mobile_number"
                                        value="{{ old('mobile_number') }}">
                                        @error('mobile_number')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="field_agents_mobile_carrier" class="form-label">Mobile Carrier:</label>
                                <div class="cont_wrapper">
                                    <select class="form-control" name="mobile_carrier">
                                        <option value="">Select..</option>
                                        @foreach ($mobileCarriers as $mobileCarrier)
                                            <option value="{{ $mobileCarrier->id }}"
                                                {{ old('mobile_carrier') == $mobileCarrier->id ? 'selected' : '' }}>
                                                {{ $mobileCarrier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="role" class="form-label">Role:<span class="required-field">*</span></label>
                                <div class="cont_wrapper">
                                    <select class="form-control mb-2" name="role">
                                        <option value="">Select..</option>
                                        <option value="{{ \App\Models\ProcessServer::ROLE_SERVER_VENDOR }}" {{ old('role') == \App\Models\ProcessServer::ROLE_SERVER_VENDOR ? 'selected' : '' }}>{{ ucfirst(\App\Models\ProcessServer::ROLE_SERVER_VENDOR) }}
                                        </option>
                                        <option value="{{ \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE }}" {{ old('role', \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE) == \App\Models\ProcessServer::ROLE_SERVER_AFFILIATE ? 'selected' : '' }}>
                                            {{ ucfirst(\App\Models\ProcessServer::ROLE_SERVER_VENDOR_AFFILIATE) }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="password" class="form-label">Password:<span class="required-field">*</span></label>
                                <input type="password" class="form-control mb-2" name="password"
                                    value="{{ old('password') }}">
                                    @error('password')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="notes" class="form-label">Notes:</label>
                                <div class="cont_wrapper">
                                    <textarea class="form-control" name="notes">{{ old('notes') }}</textarea>
                                    @error('notes')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="driving_license_number" class="form-label">Driver's License Number:<span class="required-field">*</span></label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2" id="driving_license_number" name="driving_license_number" value="{{ old('driving_license_number') }}">
                                    @error('driving_licence_number')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-12 mb-4 parent_state">
                                <label for="state_id" class="form-label">State:<span class="required-field">*</span></label>
                                <div class="cont_wrapper mb-2">
                                    <select class="form-control" name="state_id" id="state_id">
                                        <option value="">Select..</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}">{{ $state->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>        
        
                            <div class="col-md-6 mb-4 d-none">
                                <label for="county" class="form-label">County:</label>
                                <div class="cont_wrapper">
                                    <select class="form-control" id="county_id" name="county_id">
                                        <option value="">Select..</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12 d-none" id="california_service_types">
                                <div class="row">
                                    <div class="col-md-12 mb-4 parent_service_types">                                        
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
                                    <div class="col-md-12 mb-4 parent_service_types">
                                        <label for="company_name" class="form-label">I am:<span class="required-field">*</span></label>
                                        <div class="cont_wrapper service_register">
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="service_type_4" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}" onclick="serviceTypes()">
                                                <label class="form-check-label" for="service_type_4">{{ \App\Models\ProcessServer::I_AM_LICENSED_PROCESS_SERVER }}</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="service_type_5" name="service_types" class="service_types" value="{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}" onclick="serviceTypes()">
                                                <label class="form-check-label" for="service_type_5">{{ \App\Models\ProcessServer::I_AM_NOT_LICENSED_PROCESS_SERVER }}</label>
                                            </div>                                     
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 d-none" id="california_server">
                                <div class="row">
                                    <div class="col-md-12 mb-3 parent_registered">
                                        <label for="company_name" class="form-label">Registered As:<span class="required-field">*</span></label>
                                        <div class="cont_wrapper service_register">
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="owner" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_OWNER }}">
                                                <label class="form-label" for="owner">{{ \App\Models\ProcessServer::REGISTERED_AS_OWNER }}</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="employee" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE }}">
                                                <label class="form-label" for="employee">{{ \App\Models\ProcessServer::REGISTERED_AS_EMPLOYEE }}</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="independent_contractor" name="registered_as" value="{{ \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR }}">
                                                <label class="form-label" for="independent_contractor">{{ \App\Models\ProcessServer::REGISTERED_AS_INDEPENDENT_CONTRACTOR }}</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3 parent_reg_country">
                                        <label for="reg_county" class="form-label">Registration County:</label>
                                        <div class="cont_wrapper mb-2">
                                            <select class="form-control" id="reg_county" name="reg_county">
                                                <option value="">Select..</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="reg_number" class="form-label">Registration No:</label>
                                        <div class="cont_wrapper">
                                            <input type="text" class="form-control mb-2 mr-1 ml-1" name="reg_number" value="{{ old('reg_number') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="">Registration Expiration Date</label>
                                            <input type="date" class="form-control mb-2" id="reg_expiry_date"
                                                placeholder="Registration Expiration Date" name="reg_expiry_date" value="{{ old('reg_expiry_date') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="agent_signature_image" class="form-label">Signature Image:</label>
                                <input type="file" class="form-control" id="agent_signature_image"
                                name="agent_signature_image">
                                <div id="signature_preview" class="mt-3">
                                    <!-- Preview will appear here -->
                                </div>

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
        <div class="modal fade EditAccountUserModal" id="EditAccountUserModal" tabindex="-1"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit New User</h5>
                    </div>
                    <div class="modal-body">
                        <form class="row" action="{{ route('update_account_users') }}" method="POST"
                            id="edit_account_users_form">
                            <input type="hidden" name="owner_id" value="{{ $serverData->id }}">
                            <input type="hidden" name="user_id" id="user_id" value="">
                            @csrf

                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">Name:<span class="required-field">*</span></label>
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="role" class="form-label">Role:<span class="required-field">*</span></label>
                                <select class="form-select form-select-sm form-control"
                                    aria-label=".form-select-sm example" name="role">
                                    <option value="{{ \App\Models\admin::ROLE_STAFF }}" selected>Staff</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="attorney" class="sect">Attorney:
                                        <input type="checkbox" class="attorney" name="attorney"
                                            {{ old('attorney') ? 'checked' : '' }}>
                                    </label>
                                    <div class="bar_field d-none">
                                        <label for="bar_id" class="form-label">Bar Id:
                                            <input type="text" class="form-control" name="bar_id"
                                                value="{{ old('bar_id') }}">
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="email" class="form-label">Email:<span class="required-field">*</span></label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2 mr-1 ml-1" name="email"
                                        value="{{ old('email') }}">
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="account_users_phone" class="form-label">Phone:<span class="required-field">*</span></label>
                                <div class="cont_wrapper">
                                    <input type="text" class="form-control mb-2 mr-1 ml-1"
                                        id="account_edit_users_phone" name="phone"
                                        value="{{ old('account_users_phone') }}">
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="password" class="form-label">Password:<span class="required-field">*</span></label>
                                <input type="password" class="form-control" name="password"
                                    value="{{ old('password') }}">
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

            showTable();
            urlFilter();
            showCoverageAreaTable(1);
            $("#state_id").select2();
            coverage_area_add.find(".area_state_id").select2();
            coverage_area_show.find(".area_state_id").select2();
        });

        coverage_area_add.find(".job_type").on('change', function() {
            $(this).attr('disabled', true);
        });

        new Cleave('#phone', {
            phone: true,
            phoneRegionCode: 'US'
        });

        new Cleave('#field_agents_phone', {
            phone: true,
            phoneRegionCode: 'US'
        });

        new Cleave('#field_agents_mobile_number', {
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

        // jQuery to close modal when close button is clicked
        $('#addFieldAgentButton').on('click', function() {
            // Reset the form fields
            $('#account_users_form')[0].reset();
            $('#account_users_form').find('#state_id').val(null).trigger('change');

            // Clear any file input preview if needed
            $('#account_users_form').find('#signature_preview').empty();

            // Optionally reset dynamically populated fields (like select options)
            $('#account_users_form').find('#county_id').html('<option value="">Select..</option>');
            $('#account_users_form').find('#reg_county').html('<option value="">Select..</option>');

            // Hide any conditional sections if required
            $('#account_users_form').find('#california_service_types').addClass('d-none');
            $('#account_users_form').find('#non_california_service_types').addClass('d-none');
            $('#account_users_form').find('#california_server').addClass('d-none');
            $('#account_users_form').find('.alert-danger').remove();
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
                    url: "/update-process-server-status-change",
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
            var owner_id = $('#owner_id').val();

            $('#account_users_form').find('.alert-danger').remove();

            // Create a FormData object from the form
            const formData = new FormData(this);

            // Append the file manually (if needed)
            const agent_signature_image = $('#agent_signature_image')[0].files[0];
            if (agent_signature_image) {
                formData.append('agent_signature_image', agent_signature_image);
            }

            // AJAX request
            $.ajax({
                url: $(this).attr('action'), // Use the form's action attribute
                method: $(this).attr('method'), // Use the form's method attribute
                data: formData,
                processData: false, // Prevent jQuery from processing the data
                contentType: false, // Prevent jQuery from setting the Content-Type header
                success: function(response) {
                    // Handle success response
                    // Display a success message, clear form, or redirect
                    toastr.success("Form submitted successfully!");
                    $('#account_users_form')[0].reset(); // Clear the form if needed
                   
                    if (response.success) {
                        window.location.href = response.redirect_url; // Redirect to the provided URL
                    }
                },
                error: function(xhr) {
                    // Handle errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        // Display error messages for each form field
                        for (const [key, messages] of Object.entries(errors)) {
                            const errorMessage = messages.join(', ');
                            const serviceTypesWrapper = $('.parent_service_types');
                            const registeredWrapper = $('.parent_registered');
                            const regCountyWrapper = $('.parent_reg_country');
                            const stateWrapper = $('.parent_state');
                            if (key == 'service_types') {
                    
                                serviceTypesWrapper.append(
                                    `<div class="alert alert-danger">${errorMessage}</div>`
                                );
                            }  else if (key == 'registered_as') {
                            
                                registeredWrapper.append(
                                    `<div class="alert alert-danger">${errorMessage}</div>`
                                );
                            } else if (key == 'reg_county') {
    
                                regCountyWrapper.append(
                                    `<div class="alert alert-danger">${errorMessage}</div>`
                                );

                            } else if (key == 'state_id') {
    
                                stateWrapper.append(
                                    `<div class="alert alert-danger">${errorMessage}</div>`
                                );

                            }
                            else{
                                $(`[name="${key}"]`).after(
                                    `<div class="alert alert-danger">${errorMessage}</div>`);

                            }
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
                    
                    $('#field_agents_form').find('.alert-danger').remove();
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
                        $('.bar_field').removeClass('d-none'); // Show the bar field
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

            $('#california_service_types, #non_california_service_types').find('.alert-danger').remove();
            
            var state_id = $('#state_id').val();
            const california_state_id = '{{ $california_state_id }}';
            
            $('#california_service_types, #non_california_service_types')
            .find('input, select')
            .each(function() {
                if ($(this).is(':radio') || $(this).is(':checkbox')) {
                    $(this).prop('checked', false); // Uncheck radio buttons and checkboxes
                }
            });
            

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
                    
                    $('#reg_county').html('');
                    $('#reg_county').append(`<option value="">Select..</option>`);
                    // Append the options to the select element
                    $('#reg_county').append(options);
                    $("#reg_county").select2();
                }
            }).catch(function(error) {});

            if (state_id == california_state_id) {
                $('#non_california_service_types').addClass('d-none');
                $('#california_service_types').removeClass('d-none');
            } else {
                $('#non_california_service_types').removeClass('d-none');
                $('#california_service_types').addClass('d-none');
            }

            $('#california_server').addClass('d-none');

            resetInput();
        });

        $('.admin-add-button').on('click', function() {
            $('#coverage_area_add').removeClass('d-none');
            $('#coverage_area_show').addClass('d-none');
            areaFormReset();
        });

        $('.admin-cancel-button').on('click', function() {
            $('#coverage_area_add').addClass('d-none');
            $('#coverage_area_show').removeClass('d-none');
            areaFormReset();
        });

        // jQuery to close modal when close button is clicked
        coverage_area_add.find('.area_state_id').on('change', function(e) {
            e.preventDefault();
            var area_state_id = coverage_area_add.find('.area_state_id').val();


                getCounty(area_state_id).then(function(response) {

                    if (response.status && response.counties) {
                        coverage_area_add.find('.area_state_id').attr('disabled', true);
                        coverage_area_add.find('.area_county_id').html('');
                        coverage_area_add.find('.area_county_id').append(`<option value="">Select County</option>`);
                        coverage_area_add.find('.area_city_id').html('');
                        coverage_area_add.find('.area_city_id').append(`<option value="">Select City</option>`);
                        // Remove 'multiple' attribute from #area_state_id
                        coverage_area_add.find(".area_state_id").removeAttr("multiple");
                        // Map through counties to generate option elements
                        let options = response.counties.map(function(county) {
                            return `<option value="${county.id}">${county.name}</option>`;
                        }).join(''); // Join the array into a single string

                        // Append the options to the select element
                        coverage_area_add.find('.area_county_id').append(options);
                        coverage_area_add.find(".area_county_id").select2();

                        showAddCoverageAreaTable(1);
                    }
                }).catch(function(error) {});
                
        });

        // jQuery to close modal when close button is clicked
        coverage_area_add.find('.area_county_id').on('change', function(e) {
            e.preventDefault();
            var area_state_id = coverage_area_add.find('.area_state_id').val();
            var area_county_id = coverage_area_add.find('.area_county_id').val();

                getCity(area_state_id, area_county_id).then(function(response) {
    
                    if (response.status && response.cities) {
                        coverage_area_add.find('.area_county_id').attr('disabled', true);
                        coverage_area_add.find('.area_city_id').html('');
                        coverage_area_add.find(".area_city_id").attr("multiple", "multiple");
                        // Add "Select All" option at the top
                        let options = `<option value="select_all">Select All Cities</option>`;
                        // Map through cities to generate option elements
                        options += response.cities.map(function(city) {
                            return `<option value="${city.alias_name}">${city.alias_name}</option>`;
                        }).join(''); // Join the array into a single string
    
                        // Append the options to the select element
                        coverage_area_add.find('.area_city_id').append(options);
                        coverage_area_add.find(".area_city_id").select2({
                            placeholder: "Select Cities",
                            allowClear: true
                        });
    
                        showAddCoverageAreaTable(1);
                    }
                }).catch(function(error) {});
                

        });

        // jQuery to close modal when close button is clicked
        coverage_area_add.find('.area_city_id').on('change', function(e) {
            e.preventDefault();
            let selectedValues = $(this).val();
            
            if (selectedValues.includes('select_all')) {
                
                // Get all option values
                let allOptions = coverage_area_add.find('.area_city_id option').map(function () {
                    return $(this).val();
                }).get();

                // Exclude "select_all" from the selection
                allOptions = allOptions.filter(value => value !== 'select_all');

                // Set all options as selected
                $(this).val(allOptions).trigger('change');
            } else {
                // Call the function only when 'select_all' is not selected
                showAddCoverageAreaTable(1);
            }
        });

        function getCounty(state_id) {
            if (state_id) {
                return $.ajax({
                    url: '/get-county/' + state_id,
                    method: 'GET'
                });                
            } else {
                return Promise.resolve({ status: false, counties: [] }); // Return a resolved Promise with a default response
            }  
        }

        function getCity(state_id, county_id) {
            if (state_id && county_id) {                
                return $.ajax({
                    url: '/get-city/' + state_id + '/' + county_id,
                    method: 'GET'
                });
            } else {
                return Promise.resolve({ status: false, cities: [] }); // Return a resolved Promise with a default response
            }
        }

        function showAddCoverageAreaTable( paged = 1) {
            var server_id = $('#server_id').val();
            var skipped_zips = coverage_area_add.find('.skipped_zips').find('option:selected').val();            
            var area_state_id = coverage_area_add.find('.area_state_id').val();
            var area_county_id = coverage_area_add.find('.area_county_id').val();
            var area_city_id = coverage_area_add.find('.area_city_id').val();
            var job_type = coverage_area_add.find('.job_type').val();
            var status = coverage_area_add.find('.row_status').val();
            
            const isFormComplete = job_type && area_state_id && area_county_id && area_city_id;            

            if (isFormComplete != '' && isFormComplete != null) {
                // Fetch data using AJAX
                $.ajax({
                    url: '/filter-zips', // Replace with your server endpoint
                    type: 'GET', // or 'POST' depending on your requirement
                    data: {
                        server_id: server_id,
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
                            coverage_area_add.find('.areas_data').removeClass('d-none');
                            coverage_area_add.find('.state_name').html(coverage_area_add.find(".area_state_id option:selected").data('attr'));                        
                        }

                        coverage_area_add.find('.areas').html('');
                        
                        const areas = response.zips; // Assuming the response is an array of areas
                        const next_paged = response.next_paged;
                        const totalEntries = response.total_zips_count;
                        const currentPage = response.current_page;

                        // Calculate starting and ending entries
                        const startEntry = (currentPage - 1) * skipped_zips + 1;
                        const endEntry = Math.min(currentPage * skipped_zips, totalEntries);
                        let rows = '';
                        let county = '';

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
                            const status = serveCoverageArea ? serveCoverageArea.status : 1; // Default to 0 (inactive)

                            county = `
                                <tr class="accordion-header" style="cursor: pointer;">
                                    <td colspan="11">${area.county.name}</td>
                                </tr>                            
                            `;

                            rows += `
                                <tr class="accordion-body">
                                    <td scope="row">${area.state.code}</td>
                                    <td>${area.county.name}</td>
                                    <td>${area.city.name}</td>
                                    <td>${area.city.alias_name}</td>
                                    <td>${area.zip_code}</td>
                                    <td>
                                        <input type="hidden" name="zip_id[${area.id}]" value="${area.id}">
                                        <input type="hidden" name="job_type_id[${area.id}]" value="${job_type}">
                                        <input type="hidden" name="server_id[${area.id}]" value="${server_id}">
                                        <input type="number" class="form-control coverage_fees_${area.id} routine_fees_${area.id}" name="routine_fees[${area.id}]"  value="${routineFees}" readonly>
                                    </td>
                                    <td><input type="number" class="form-control coverage_fees_${area.id} priority_fees_${area.id}" name="priority_fees[${area.id}]"  value="${priorityFees}" readonly>
                                    </td>
                                    <td><input type="number" class="form-control coverage_fees_${area.id} urgent_fees_${area.id}" name="urgent_fees[${area.id}]"  value="${urgentFees}" readonly>
                                    </td>
                                    <td><input type="number" class="form-control coverage_fees_${area.id} on_demand_fees_${area.id}" name="on_demand_fees[${area.id}]"  value="${onDemandFees}" readonly>
                                    </td>
                                    <td>
                                        <select class="select-wrapper2 zip_status_${area.id} ${status == 1 ? 'button-green' : 'button-red'}" name="zip_status[${area.id}]"  onclick="changeStatus(${area.id})" disabled>
                                            <option value="1" ${status == 1 ? 'selected' : ''}>Active</option>
                                            <option value="0" ${status == 1 ? '' : 'selected'}>Inactive</option>
                                        </select>
                                    </td>
                                    <td class="d-flex">
                                        <button type="button" class="btn edit-button" id="edit_button_${area.id}" onclick="editCoverageArea(${area.id})"><i class="bi bi-pencil"></i></button>
                                        <button type="button" class="btn save-button d-none" id="save_button_${area.id}" onclick="saveCoverageArea(${area.id})"><i class="bi bi-save"></i></button>
                                    </td>
                                </tr>
                            `;
                        });
                        
                        //Inject new rows into the table body
                        coverage_area_add.find('.areas').html(county + rows);

                        coverage_area_add.find('.current_page').data('attr', currentPage);
                        coverage_area_add.find('.current_page').html(currentPage);

                        if (paged == 1) {
                            coverage_area_add.find('.first_page').hide();
                            coverage_area_add.find('.previous_page').hide();
                            coverage_area_add.find('.next_page').show();
                            coverage_area_add.find('.last_page').show();
                            if (skipped_zips >= response.total_zips_count) {
                                coverage_area_add.find('.next_page').hide();
                                coverage_area_add.find('.last_page').hide();                                
                            }
                        }                        
                        else if (paged == response.total_pages) {
                            coverage_area_add.find('.first_page').show();
                            coverage_area_add.find('.previous_page').show();
                            coverage_area_add.find('.next_page').hide();
                            coverage_area_add.find('.last_page').hide();                            
                        }
                        else{
                            coverage_area_add.find('.first_page').show();
                            coverage_area_add.find('.previous_page').show();
                            coverage_area_add.find('.next_page').show();
                            coverage_area_add.find('.last_page').show();
                        }

                        // Update the <p> tag
                        coverage_area_add.find('.pagination-info').text(`Showing ${startEntry} to ${endEntry} of ${totalEntries} entries`);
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

        coverage_area_add.find('.first_page').on('click', function() {
            showAddCoverageAreaTable(1);
        });

        coverage_area_add.find('.previous_page').on('click', function() {
            var current_page = parseInt(coverage_area_add.find('.current_page').data('attr'));
            previous_page = current_page - 1;
            showAddCoverageAreaTable(previous_page);
        });

        coverage_area_add.find('.next_page').on('click', function() {
            var current_page = parseInt(coverage_area_add.find('.current_page').data('attr'));
            next_page = current_page + 1;    
            showAddCoverageAreaTable(next_page);
        });

        coverage_area_add.find('.last_page').on('click', function() {
            showAddCoverageAreaTable('last');
        });

        coverage_area_add.find('.skipped_zips').on('change', function() {
            showAddCoverageAreaTable(1);
        });

        coverage_area_add.find('.row_status').on('change', function() {
            showAddCoverageAreaTable(1);            
        })

        function saveCoverageArea(zipID) {
            var server_id = $('#server_id').val();
            var job_type_id = coverage_area_add.find('.job_type').val();
            var routine_fees = coverage_area_add.find('.routine_fees_'+zipID).val();
            var priority_fees = coverage_area_add.find('.priority_fees_'+zipID).val();
            var urgent_fees = coverage_area_add.find('.urgent_fees_'+zipID).val();
            var on_demand_fees = coverage_area_add.find('.on_demand_fees_'+zipID).val();
            var status = coverage_area_add.find('.zip_status_'+zipID).find('option:selected').val();
            
            // Create a new instance of FormData
            const formData = new FormData();

            // Append data properly to FormData
            formData.append('server_id', server_id);
            formData.append('job_type_id', job_type_id);
            formData.append('routine_fees', routine_fees);
            formData.append('priority_fees', priority_fees);
            formData.append('urgent_fees', urgent_fees);
            formData.append('on_demand_fees', on_demand_fees);
            formData.append('zipID', zipID);
            formData.append('status', status);

            coverage_area_add.find('.routine_fees_'+zipID).removeClass('is-invalid');
            coverage_area_add.find('.priority_fees_'+zipID).removeClass('is-invalid');
            coverage_area_add.find('.urgent_fees_'+zipID).removeClass('is-invalid');
            coverage_area_add.find('.on_demand_fees_'+zipID).removeClass('is-invalid');

            // AJAX request
            $.ajax({
                url: '{{ route('store_coverage_area') }}',
                type: 'POST',
                data: formData,
                processData: false, // Prevents jQuery from automatically transforming FormData into a query string
                contentType: false, // Ensures proper Content-Type header for FormData
                success: function(response) {
                    toastr.success("Form submitted successfully!");
                    coverage_area_add.find('.coverage_fees_'+zipID).attr('readonly', true);
                    coverage_area_add.find('.zip_status_'+zipID).attr('disabled', true);
                    $('#edit_button_'+zipID).removeClass('d-none');
                    $('#save_button_'+zipID).addClass('d-none');
                    if (data.status == 0) {
                        coverage_area_add.find('.zip_status_'+zipID).find('.dropdown-toggle').text('Inactive');                         
                    }
                    else{                        
                        coverage_area_add.find('.zip_status_'+zipID).find('.dropdown-toggle').text('Active');
                    }
                },
                error: function(xhr) {
                    // Handle errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        // Display error messages for each form field
                        for (const [key, messages] of Object.entries(errors)) {
                            const errorMessage = messages.join(', ');                          
                            coverage_area_add.find('.'+key+'_'+zipID).addClass('is-invalid');
                        }
                    }
                }
            });     
        }

        function changeStatus(zipID) {
            var status = coverage_area_add.find('.zip_status_'+zipID).find('option:selected').val();
            if (status == 1) {
                coverage_area_add.find('.zip_status_'+zipID).removeClass('button-red');
                coverage_area_add.find('.zip_status_'+zipID).addClass('button-green');
            }
            else{
                coverage_area_add.find('.zip_status_'+zipID).addClass('button-red');
                coverage_area_add.find('.zip_status_'+zipID).removeClass('button-green');
            }
        }

        function editCoverageArea(zipID) {
            coverage_area_add.find('.coverage_fees_'+zipID).attr('readonly', false);
            coverage_area_add.find('.zip_status_'+zipID).attr('disabled', false);
            $('#edit_button_'+zipID).addClass('d-none');
            $('#save_button_'+zipID).removeClass('d-none');
        }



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

        function getCountiesByMultipleStates(state_ids) {            
            if (state_ids.length > 0) {                
                return $.ajax({
                    url: '/get-counties-by-multiple-states',
                    method: 'GET',
                    data: {
                        state_ids: state_ids // Get state_ids from the form
                    }
                });
            } else {
                return Promise.resolve({ status: true, counties: [] }); // Return a resolved Promise with a default response
            }       
        }

        function getCitiesByMultipleCounties(state_ids, county_ids) {
            if (state_ids.length > 0 && county_ids.length > 0) {
                
                return $.ajax({
                    url: '/get-cities-by-multiple-counties',
                    method: 'GET',
                    data: {
                        state_ids: state_ids,
                        county_ids: county_ids
                    }
                });
            } else {
                return Promise.resolve({ status: true, cities: [] }); // Return a resolved Promise with a default response
            }
        }

        function showCoverageAreaTable( paged = 1) {
            var server_id = $('#server_id').val();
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
                        skipped_zips: skipped_zips,
                        area_state_id: area_state_id,
                        area_county_id: area_county_id,
                        area_city_id: area_city_id,
                        job_type: job_type,
                        paged: paged,
                        status: status
                    },
                    //add loader 
                    beforeSend: function () {
                        openLoader();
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
                                        <tr class="state-header text-uppercase fw-bold text-primary" style="cursor: pointer;" data-state="state-${stateCounter}">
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
                                        <tr class="county-header fw-bold text-primary" style="cursor: pointer;" data-state="state-${stateCounter}" data-county="county-${countyCounter}">
                                            <td colspan="11">COUNTY : ${currentCounty}<span class="arrow"><i class="bi bi-arrow-down-up"></i></span></td>
                                        </tr>   
                                    `;
                                }

                                rows += `
                                    <tr class="area-row" data-state="state-${stateCounter}" data-county="county-${countyCounter}">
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
                                            <select class="select-wrapper2 zip_status_${area.id} ${status == 1 ? 'button-green' : 'button-red'}"  onclick="changeStatus(${area.id})" disabled>
                                                <option value="1" ${status == 1 ? 'selected' : ''}>Active</option>
                                                <option value="0" ${status == 1 ? '' : 'selected'}>Inactive</option>
                                            </select>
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
                        $('.county-header, .area-row').hide();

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
                        closeLoader();
                    },
                    //loader
                    complete: function () {
                        closeLoader();
                    }
                    
                });
            }
        }

        function formatString(str) {
            return str.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        }


        // Add click event listener to each accordion header
        $('.accordion-header').on('click', function() {
            // Find the next row with class 'accordion-body' and toggle its display
            $(this).next('.accordion-body').toggle();

            // Toggle the arrow icon direction
            $(this).find('.arrow i').toggleClass('bi-arrow-down-up bi-arrow-up-down');
        });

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
        })



        // Toggle counties when a state header is clicked
        $(document).on('click', '.state-header', function () {
            const stateClass = $(this).data('state');
            
            // Select related elements that are not `.state-header` and not `.area-row`
            const relatedElements = $(`[data-state="${stateClass}"]`).not('.state-header, .area-row');
            
            // Toggle visibility of related elements, excluding .area-row
            relatedElements.toggle();

            // Check for `.area-row` elements with the matching stateClass and hide them if visible
            $(`[data-state="${stateClass}"].area-row`).each(function () {
                if ($(this).is(':visible')) {
                    $(this).hide(); // Hide the area-row if it is visible
                }
            });
        });

        // Toggle areas when a county header is clicked
        $(document).on('click','.county-header', function () {
            const countyClass = $(this).data('county');
            $(`[data-county="${countyClass}"]`).not('.county-header').toggle(); // Show/hide all areas under this county
        });

        $('#agent_signature_image').on('change', function () {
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


        // Field Agent Section

        function showTable() {

            var server_id = $('#server_id').val();

            // Fetch data using AJAX
            $.ajax({
                url: '/filter-field-agents', // Replace with your server endpoint
                type: 'GET', // or 'POST' depending on your requirement
                data: {
                    server_id: server_id,
                },
                success: function(response) {
                    const agents = response; // Assuming the response is an array of agents
                    let rows = '';

                    // Generate table rows dynamically
                    agents.forEach(agent => {
                        var viewagentUrl = '/view-field-agent/' + agent.id;

                        var viewButton = `                    
                            <a href="${viewagentUrl}" class="btn btn-primary text-white my-1 mx-1" data-attribute="${agent.id}">View</a>
                        `;
                        rows += `

                        <tr class="odd">
                            <td>${agent.name}</td>
                            <td>${agent.email}</td>
                            <td>${formatString(agent.role)}</td>
                            <td>${(agent.status == 1) ? '{{ \App\Models\ProcessServer::ACCOUNT_STATUS_ACTIVE }}' : '{{ \App\Models\ProcessServer::ACCOUNT_STATUS_INACTIVE }}'}</td>
                            <td>${viewButton}</td>
                        </tr>
                    `;
                    });

                    // If DataTable is already initialized
                    if ($.fn.DataTable.isDataTable('#all-agents')) {
                        // Clear and destroy the existing table to avoid conflicts
                        $('#all-agents').DataTable().clear().destroy();
                    }

                    // Inject new rows into the table body
                    $('#agents').html(rows);

                    // Reinitialize the DataTable after inserting new rows
                    $('#all-agents').DataTable({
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

        function areaFormReset() {
            const form1 = $('.areaForm').eq(0); // Target the first form
            const form2 = $('.areaForm').eq(1); // Target the second form

            // Reset both forms
            form1[0].reset();
            form2[0].reset();

            // Reset Select2 multi-select in the first form (multi-select state_id)
            form1.find('.area_state_id').val([]).trigger('change'); // Clear multi-select
            $('.area_county_id')
                .val([])
                .html('')
                .append('<option value="" selected>Select County</option>')
                .trigger('change');
            $('.area_city_id')
                .val([])
                .html('')
                .append('<option value="" selected>Select City</option>')
                .trigger('change');

            // Reset Select2 single-select in the second form (single-select state_id)
            form2.find('.area_state_id').val(null).trigger('change'); // Clear single-select

            // Enable job_type field
            $('.job_type').prop('disabled', false);

            // Re-initialize Select2 for both forms
            form1.find(".area_state_id").select2({
                placeholder: "Select States",
                allowClear: true
            });
            form2.find(".area_state_id").select2();

            if (form1.find(".area_county_id").data('select2')) {
                form1.find(".area_county_id").select2('destroy');
            }

            if (form1.find(".area_city_id").data('select2')) {
                form1.find(".area_city_id").select2('destroy');
            }    

            if (form2.find(".area_city_id").data('select2')) {
                form2.find(".area_city_id").select2('destroy');
            }         

            form1.find(".area_county_id").removeAttr("multiple");
            $(".area_city_id").removeAttr("multiple");            

            // Disable fields in the first form
            form1.find('.area_state_id, .area_county_id, .area_city_id').prop('disabled', true);

            // Enable fields in the second form
            form2.find('.area_state_id, .area_county_id, .area_city_id').prop('disabled', false);
            $('.areas_data').addClass('d-none');
        }

        function getCoverageFormData() {
            let allData = [];            
            var area_state_id = coverage_area_add.find('.area_state_id').val();
            var area_county_id = coverage_area_add.find('.area_county_id').val();
            var area_city_id = coverage_area_add.find('.area_city_id').val();          

            // Convert array to a string, separating by commas
            var cityString = area_city_id.join(',');  // 'ARKANSAS CITY,ARK CITY'

            // Base64 encode the string
            var base64CityId = btoa(cityString);  // Base64 encode the city string
            
            var job_type = coverage_area_add.find('.job_type').val();

            var formData = new FormData();

            // Loop through all data and append it to the FormData object
            $('.accordion-body').each(function () {
                let zipId = $(this).find('input[name^="zip_id"]').val();
                let jobTypeId = $(this).find('input[name^="job_type_id"]').val();
                let serverId = $(this).find('input[name^="server_id"]').val();

                // Only include rows with valid data
                if (zipId || jobTypeId || serverId) {
                    formData.append('data[]', JSON.stringify({
                        zip_id: zipId || "",
                        job_type_id: jobTypeId || "",
                        server_id: serverId || "",
                        routine_fees: $(this).find('input[name^="routine_fees"]').val() || 0.00,
                        priority_fees: $(this).find('input[name^="priority_fees"]').val() || 0.00,
                        urgent_fees: $(this).find('input[name^="urgent_fees"]').val() || 0.00,
                        on_demand_fees: $(this).find('input[name^="on_demand_fees"]').val() || 0.00,                        
                        status: $(this).find('select[name^="zip_status"]').val()
                    }));
                    
                }
            });
            

            // AJAX request
            $.ajax({
                url: '{{ route('store_multiple_coverage_areas') }}',
                type: 'POST',
                data: formData,
                processData: false, // Prevents jQuery from automatically transforming FormData into a query string
                contentType: false, // Ensures proper Content-Type header for FormData
                success: function(response) {
                    toastr.success("Form submitted successfully!");
                    window.location.href = response.url + 
                    '&selected_job_type=' + job_type + 
                    '&selected_state_id=' + area_state_id + 
                    '&selected_county_id=' + area_county_id +
                    '&selected_city_id=' + base64CityId;
                },
                error: function(xhr) {
                    // Handle errors
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        // Display error messages for each form field
                        for (const [key, messages] of Object.entries(errors)) {
                            const errorMessage = messages.join(', ');                          
                            coverage_area_add.find('.'+key+'_'+zipID).addClass('is-invalid');
                        }
                    }
                }
            });


        }

        function urlFilter() {            
            const urlParams = new URLSearchParams(window.location.search);
            const selectedJobType = urlParams.get('selected_job_type');
            const selectedStateId = urlParams.get('selected_state_id');
            const selectedCountyId = urlParams.get('selected_county_id');
            const selectedCityId = urlParams.get('selected_city_id');

            if (selectedJobType && selectedStateId && selectedCountyId) {
                
                coverage_area_show.find('.area_state_id').attr('disabled', false);
                coverage_area_show.find('.area_county_id').attr('disabled', false);
                coverage_area_show.find('.area_city_id').attr('disabled', false);
     
                // Set the value of the select element
                coverage_area_show.find('.job_type').val(selectedJobType);
                // Set the value of the select element
                coverage_area_show.find('.area_state_id').val(selectedStateId).trigger('change');

                const stateIds = [parseInt(selectedStateId)];
                const countyIds = [parseInt(selectedCountyId)];
            
                getCountiesByMultipleStates(stateIds).then(function(response) {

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
                        coverage_area_show.find('.area_county_id').val(selectedCountyId).trigger('change');
                        coverage_area_show.find(".area_county_id").select2({
                            placeholder: "Select Counties",
                            allowClear: true
                        });

                        getCitiesByMultipleCounties(stateIds, countyIds).then(function(response) {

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
                            }


                            // Decode the Base64 encoded city ID
                            var cityString = atob(selectedCityId); // Decode from Base64

                            // Split the decoded string into an array (if it's comma-separated)
                            var selectedCityArray = cityString.split(',');  // Assuming the city names are comma-separated

                            // Set each city in the select field as selected
                            selectedCityArray.forEach(function (city) {                        
                                coverage_area_show.find('.area_city_id option').each(function () {                        
                                    // Check if the current option text matches the city in the array
                                    if ($(this).text().trim() == city.trim()) {
                                        $(this).prop('selected', true);  // Set the option as selected
                                    }
                                });
                            });

                            // Trigger change event to update the UI (if using select2 or similar)
                            coverage_area_show.find('.area_city_id').trigger('change');

                        }).catch(function(error) {});
                    }
                }).catch(function(error) {});
            }
            
            resetInput();
            
        }
    </script>
@endsection
