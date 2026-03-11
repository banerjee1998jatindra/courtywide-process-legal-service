<?php

use App\Models\OrderJobsStatus;
use App\Helpers\StringHelper;
?>
@extends('commons.main')
@section('content')
    <section class="orderMain">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-3">
                    <strong>{{ $order->servee->p_t_serve }}</strong>
                    <p><b>{{ !empty($order->order->case->case_no) ? $order->order->case->case_no . ' - ' : '' }}
                            {{ $order->order->case->case_title }} (Billing Code:
                            {{ $order->order->b_code }})</b></p>
                </div>
                <div class="col-sm-6 col-md-6">
                    <strong>Agent: {{ $order->order->user->name }},
                        {{ $order->order->user->phone }}</strong>
                </div>
                <div class="col-sm-12 mainTabs">
                    <div class="d-flex justify-content-between">

                        <ul class="nav nav-pills">
                            <li class="nav-item">
                                <button type="button" class="nav-link {{ $activeTab == 'dispatch' ? 'active' : '' }}"
                                    data-toggle="pill" href="#home">Court Dispatch
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link {{ (in_array($order->status, [OrderJobsStatus::STATUS_PENDING, OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED,  OrderJobsStatus::STATUS_INCOMING]) && $order->court_dispatch_vendor_id && !empty($issuedByCourtStatus)) ? ($activeTab == 'service dispatch' ? 'active' : '') : 'disabled'}}"
                                    data-toggle="pill" href="#serviceDispatch">Service Dispatch
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button"
                                    class="nav-link {{ (in_array($order->status, [OrderJobsStatus::STATUS_PENDING, OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED, OrderJobsStatus::STATUS_INCOMING]) && $order->vendor_id) ? ($activeTab == 'status' ? 'active' : '') : 'disabled' }}"
                                    data-toggle="pill" href="#menu1">Status
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button"
                                    class="nav-link {{ in_array($order->status, [OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED]) && $order->vendor_id ? ($activeTab == 'fees' ? 'active' : '') : 'disabled' }}"
                                    data-toggle="pill" href="#menu2">Fees
                                </button>
                            </li>
                            <li class="nav-item">
                                <button type="button"
                                    class="nav-link {{ in_array($order->status, [OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED])  && $order->vendor_id ? ($activeTab == 'deliverables' ? 'active' : '') : 'disabled' }}"
                                    data-toggle="pill" href="#menu3">Returns
                                </button>
                            </li>    
                        </ul>
                        <div>
                            <a href="{{ url()->previous() }}" type="button"
                                class="nav-link active back-button">Back
                            </a>
                        </div>
                    </div>

                    <!-- Tab panes -->
                    <div class="tab-content">
                        <h4 class="text-right order-number-text">Order # {{ $order->order_number }}</h4>
                        <div class="tab-pane {{ $activeTab == 'dispatch' ? 'active' : 'fade' }}" id="home">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open wraps-box">
                                    <div class="row justify-content-between">
                                        <div class="col-md-12">
                                            <form class="" action="{{ route('subpoena_update_dispatch_details') }}" method="POST" id="dispatch_details">
                                                @csrf
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <div class="form-group office-box">
                                                            <label>location:</label> 
                                                            <input type="text" class="form-control " name="location" id="location" value="{{$order->order->non_ca_courts->court_name}}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group office-box">
                                                            <label for="exampleFormControlSelect1">Office</label>
                                                            <select class="form-control office_id" name="office_id" id="exampleFormControlSelect1" disabled>
                                                                <option value="">Select Office</option>
                                                                @foreach ($offices as $office)                                                                    
                                                                    <option value="{{ $office->id }}" {{ ($order->office_id == $office->id) ? 'selected' : ''}}>{{ $office->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>  
                                                    </div> 
                                                    <div class="col-md-3">
                                                        <div class="form-group office-box">
                                                            <label for="operator_id">Operator</label>
                                                            <select class="form-control office_id" name="operator_id" id="operator_id" disabled>
                                                                <option value="" selected disabled>Select Operator</option>
                                                                @foreach($staffUsers as $staff)
                                                                    <option value="{{$staff->id}}" {{$order->operator_id == $staff->id ? 'selected' : ''}}>{{$staff->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>  
                                                    </div> 
                                                    <input type="hidden" name="tab" value="courtDispatch">
                                                    <div class="col-md-2 text-right">
                                                        <button class="edit-icon edit_button"><i class="bi bi-pencil-square"></i></button>
                                                        <button class="edit-icon save_button d-none"><i class="bi bi-save"></i></button>
                                                    </div>
                                                </div>
                                            </form> 
                                        </div>
                                        <div class="col-md-4">
                                           
                                            @php
                                                $string = $order->attempt_type;
                                                $wordToRemove = 'Service';
                                                $result = str_replace($wordToRemove, '', $string);
                                                // Sample time
                                                $time = $order->attempt_time;

                                                // Convert the time to a timestamp
                                                $timestamp = strtotime($time);

                                                // Format the time to "h:i A" format
                                                $formattedTime = date('h:i A', $timestamp);

                                                // Add periods to "AM" or "PM"
                                                $formattedTime = str_replace('AM', 'A.M.', $formattedTime);
                                                $formattedTime = str_replace('PM', 'P.M.', $formattedTime);

                                                if ($order->hold_until) {
                                                    $dateString = $order->hold_until;
                                                    // Convert to a Unix timestamp
                                                    $timestamp = strtotime($dateString);
                                                    // Format the timestamp to the 'datetime-local' format
                                                    $datetimeLocalValue = !empty($dateString) ? date('Y-m-d\TH:i', $timestamp) : '';
                                                    $holdUntilValue = str_replace(['AM', 'PM'], ['A.M.', 'P.M.'], date('m-d-Y h:i A', strtotime($datetimeLocalValue)));
                                                } else {
                                                    $datetimeLocalValue = '';
                                                    $holdUntilValue = '';
                                                }
                                            @endphp
                                            <div class="boxBody">
                                                <strong>Order Details:</strong>
                                                <p><strong>Service Level:</strong> {{ $result }}</p>
                                                <p><strong>Status By:</strong> {{ \Carbon\Carbon::parse($order->attempt_date)->format('m-d-Y') }}
                                                    {{ $formattedTime }}</p>
                                                <input type='hidden' class="form-control"
                                                    placeholder="Choose your date & time" id="status_by_date"
                                                    value="{{ $datetimeLocalValue }}" />
                                                <input type='hidden' class="form-control" id="order_job_status_id"
                                                    value="{{ $order->id }}" />
                                                <p><strong>Hold Until:</strong> <input type='datetime-local'
                                                        class="form-control" placeholder="Choose your date & time"
                                                        id="hold_until" value="{{ $datetimeLocalValue }}" /></p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong>
                                                @if($order->servee->no_s_inst == '0')
                                                    <small class="btn btn-primary btn-sm"
                                                        data-toggle="modal" data-target="#viewModal">View</small>
                                                @endif
                                            </div>
                                        </div>
                                        @php

                                            $orderJobSettings = $order->orderJobSettings;
                                            $file_proof_checked = '';
                                            $notarize_checked = '';
                                            $original_checked = '';
                                            if (isset($orderJobSettings)) {
                                                foreach ($orderJobSettings as $data) {
                                                    if ($data->keys == 'file_proof' && $data->value == '1') {
                                                        $file_proof_checked = 'checked';
                                                    }
                                                    if ($data->keys == 'notarize' && $data->value == '1') {
                                                        $notarize_checked = 'checked';
                                                    }
                                                    if ($data->keys == 'original' && $data->value == '1') {
                                                        $original_checked = 'checked';
                                                    }
                                                }
                                            }

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="boxBody">
                                                <strong>documents:</strong>
                                                <div class="row">
                                                    @foreach ($order->order->order_files as $k => $doc)
                                                        <p><a target="_blank"
                                                                href="{{ route('getS3File', base64_encode($doc->file_path)) }}">{{ $doc->file_path }}</a>
                                                        </p>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6>Document Prep ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="GFG">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Sent Via</th>
                                                            <th>Title</th>
                                                            <th class="w150">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="document-sortable-table">
                                                        @php $i=1; @endphp
                                                        @foreach ($order->order->order_files as $k => $doc)
                                                            @if($doc->file_type != App\Models\OrderFile::FOREIGN_SUBPOENA)
                                                                <tr data-id="{{ $doc->id }}">
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>{{ $doc->order_type}}</td>
                                                                    <td>{{ $doc->file_type}}</td>
                                                                    <td>
                                                                        <a target="_blank"
                                                                            href="{{ route('getS3File', base64_encode($doc->file_path)) }}"
                                                                            class="btn btn-sm btn-primary">View</a>
                                                                        <a href="#!" data-id="{{ $doc->id }}"
                                                                            class="delete-document btn btn-sm btn-danger" data-via="subpoena">Delete</a>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                        @foreach ($order->servee->documents as $k => $doc)
                                                            @if($doc->dispatch_type  == \App\Models\Document::COURT_DISPATCH)
                                                                <tr data-id="{{ $doc->id }}">
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>Upload</td>
                                                                    <td>
                                                                        <p>{{ $doc->d_title }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <a target="_blank"
                                                                            href="{{ route('getStorageFile', $doc->id) }}"
                                                                            class="btn btn-sm btn-primary">View</a>
                                                                        <a target="_blank" href="#!"
                                                                            data-title="{{ $doc->d_title }}"
                                                                            data-id="{{ $doc->id }}"
                                                                            class="edit-document btn btn-sm btn-secondary">Edit</a>
                                                                        <a href="#!" data-id="{{ $doc->id }}"
                                                                            class="delete-document btn btn-sm btn-danger" data-via="upload">Delete</a>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            @if ($order->status != \App\Models\Order::STATUS_EXECUTED || $order->status != \App\Models\Order::STATUS_COMPLETED)
                                                <div class="btn-group d-flex justify-content-center align-items-center">
                                                    <strong>Add: </strong>
                                                    <input type="text" class="form-control" id="document_title"
                                                        placeholder="Enter document title, select from  or hit enter">
                                                    <div class="file-upload">
                                                        <label for="upload"
                                                            class="file-upload__label btn-primary">Browse</label>
                                                        <input id="upload" class="file-upload__input" type="file"
                                                            name="file-upload">
                                                    </div>
                                                    <span><a href="#" id="save_another_document"
                                                            class="btn btn-success d-inline-block"><i
                                                                class="ti-save"></i></a></span>

                                                </div>
                                                <div class="btn-group justify-content-between d-flex align-items-center mt-4">
                                                    <span><a href="{{ route('subpoena_generate_service_copy', [$order->job_id]) }}"
                                                            data-job="{{ $order->job_id }}" id="generate-service-copy"
                                                            class="btn btn-primary">Generate Service
                                                            Copy</a></span>
                                                    <strong id="service-copy">
                                                        @if (!empty($order->service_copy))
                                                            <a target="_blank"
                                                                href="{{ route('getS3File', [base64_encode($order->service_copy)]) }}">{{ $order->service_copy }}</a>
                                                        @endif
                                                    </strong>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Locations ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                            <th>Field Agent</th>
                                                            <th>Notes to Field Agent</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Court</td>
                                                            <td>
                                                                {{ implode(', ', array_filter([
                                                                            $order->order->non_ca_courts->address ?? '',
                                                                            $order->order->non_ca_courts->unit ?? '',
                                                                            $order->order->non_ca_courts->state ?? '',
                                                                            $order->order->non_ca_courts->city_name ?? '',
                                                                            $order->order->non_ca_courts->zip_code ?? ''
                                                                        ])) 
                                                                    }}
                                                            </td>
                                                            <td>{{ $order->attempt_type }}</td>
                                                            <td>
                                                                <select class="form-control" name="server_id"
                                                                    id="server_id">
                                                                    <option value="">Choose a Field Agent</option>
                                                                    <optgroup label="Vendors">
                                                                    @foreach ($vendors as $vendor)
                                                                        <option
                                                                            {{ $order->court_dispatch_vendor_role == \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR && $vendor->id == $order->court_dispatch_vendor_id ? 'selected' : '' }}
                                                                            data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR }}"
                                                                            value="{{ $vendor->id }}">
                                                                            {{ $vendor->name }}
                                                                        </option>
                                                                    @endforeach
                                                                    </optgroup>
                                                                    <optgroup label="Staffs">
                                                                    @foreach($staffUsers as $staff)
                                                                        <option value="{{$staff->id}}"
                                                                            {{$order->court_dispatch_vendor_role == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF && $order->court_dispatch_vendor_id == $staff->id ? 'selected' : ''}}
                                                                            data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}">
                                                                            {{$staff->name}}</option>
                                                                    @endforeach
                                                                    </optgroup>
                                                                </select>
                                                            <td>
                                                                <textarea class="form-control notes" rows="5">{{ $order->notes }}</textarea>
                                                                <input type="hidden" name="job_id" class="job_id"
                                                                    value="{{ $order->job_id }}">
                                                            </td>
                                                            <td>
                                                                <a href="#"
                                                                    class="edit_location btn btn-primary btn-sm">Edit</a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="btn-group d-flex align-items-center">
                                                <span><button type="button" href="#" id="dispatch-button" disabled
                                                        class="btn btn-primary">Dispatch</button></span>
                                                <span><a href="#"
                                                        class="btn btn-primary court-print-service-copy {{$order->service_copy == null ? 'disabled' : ''}}">Print Service
                                                        Copy</a></span>
                                                <span><a target="_blank"
                                                        href="{{ route('print_work_order', ['job_number' => $order->job_id ?? 'N/A']) }}"
                                                        class="btn btn-primary">Print Work
                                                        Order</a></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6 class="pointer">Status Updates ▾</h6>
                                <div class="wraps-inner">
                                    <div class="btn-group d-flex flex-wrap align-items-center">
                                        <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                id="open-add-status-form-1" onclick="openStatusForm1(event)">Add Status
                                                Update</a></span>
                                        @if ( !empty($serverInfo) )
                                            <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                id="open-request-status-form" onclick="openRequestStatusForm(event)">Request Status</a></span>
                                        @endif
                                        <p class="status-email-text"><strong>Email will be sent to: </strong>
                                            {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>
                                            
                                        <p class="request-status-text d-none"><strong>Message will be sent to: </strong>
                                            {{ 
                                                !empty($serverInfo) 
                                                ? $serverInfo->email . ', ' . 
                                                  (!empty($serverInfo->mobile_carriers) && isset($serverInfo->mobile_carriers->default_email) 
                                                    ? str_replace('{number}', $serverInfo->phone, $serverInfo->mobile_carriers->default_email) 
                                                    : '') . 
                                                  ', ' . env('ADMIN_ORDER_EMAIL_CWP')  
                                                : env('ADMIN_ORDER_EMAIL_CWP') 
                                            }}                                            
                                        </p>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="add-status-1">
                                                    <form method="post" id="add-status-job-form-1">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th class="w220">Date/Time </th>
                                                                <th>Status</th>
                                                                <th>Address</th>
                                                                <th class="w100">Related Orders</th>
                                                                <th class="w50">Field Attempt</th>
                                                                <th class="w50">Internal Office Note</th>
                                                                <th class="w50">Email Note</th>
                                                                <th class="w100">Status By</th>
                                                                <th class="w100">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <input type="hidden" name="job_number"
                                                                value="{{ $order->job_id }}">
                                                            <input type="hidden" name="order_id"
                                                                value="{{ $order->order_id }}">
                                                            <input type="hidden" name="servee_id"
                                                                value="{{ $order->servee_id }}">

                                                                <tr class="d-none" id="add-request-status-form-wrapper">
                                                                    <td class="w150">
                                                                        <label>Date/Time</label>
                                                                        <input name="date" required type='date'
                                                                            class="form-control mb-1" id='request-status-date-1' />
                                                                        <input name="time" required type='time'
                                                                            class="form-control mb-1" id='request-status-time-1' />
                                                                        <select class="form-control" required name="timezone" id="request-status-timezone-1">
                                                                                <option value="Eastern Standard Time">
                                                                                    Eastern
                                                                                    Standard Time</option>
                                                                                <option
                                                                                    value="Central Standard Time">
                                                                                    Central
                                                                                    Standard Time</option>
                                                                                <option 
                                                                                    value="Mountain Standard Time">
                                                                                    Mountain
                                                                                    Standard Time</option>
                                                                                <option selected
                                                                                    value="Pacific Standard Time">
                                                                                    Pacific
                                                                                    Standard Time</option>
                                                                                <option 
                                                                                    value="Alaskan Standard Time">
                                                                                    Alaskan
                                                                                    Standard Time</option>
                                                                                <option 
                                                                                    value="Hawaiian Standard Time">
                                                                                    Hawaiian
                                                                                    Standard Time</option>
                                                                        </select>
                                                                    </td>
                                                                    <td colspan="2">
                                                                        <label for="status-type-1">Status</label>
                                                                        <select name="status_id" required id="request-status-type-1"
                                                                            class="form-control">
                                                                            <option value="">Select a Request Status</option>
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_REQUEST) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <label for="request_related_orders">Related Orders</label>
                                                                        <input name="related_orders"
                                                                            class="height-auto form-control"
                                                                            id='request_related_orders' placeholder="" />
                                                                    </td>
                                                                    <td colspan="4">
                                                                        <label for="message_to_vendor">Message to Vendor</label>
                                                                        <textarea name="message_to_vendor" id="message_to_vendor" class="form-control height-auto"></textarea>
                                                                    </td>
                                                                    <td>
                                                                        <a href="#" data-type="{{ \App\Models\OrderStatus::REQUEST_STATUS_EMAIL }}"
                                                                            class="btn btn-sm btn-success btn-sm send-request-email">
                                                                            <i class="bi bi-at"></i>
                                                                        </a>
                                                                        <a type="submit" href="#" data-type="{{ \App\Models\OrderStatus::REQUEST_STATUS_MMS }}"
                                                                            class="btn btn-sm btn-primary btn-sm send-request-mms">
                                                                            <i class="bi bi-chat-fill"></i>
                                                                        </a>
                                                                        <a href="#" onclick="closeRequestStatusForm(event)"
                                                                            class="btn btn-sm btn-danger btn-sm">
                                                                            <i class="ti-close"></i>
                                                                        </a>
                                                                    </td>
                                                                </tr>

                                                            <tr  class="d-none" id="add-status-job-form-wrapper-1">
                                                                <td  class="w150">
                                                                    <input name="date" required type='date'
                                                                        class="form-control mb-1" id='status-date-1' />
                                                                    <input name="time" required type='time'
                                                                        class="form-control mb-1" id='status-time-1' />
                                                                    <select class="form-control" required name="timezone" id="status-timezone-1">
                                                                            <option value="Eastern Standard Time">
                                                                                Eastern
                                                                                Standard Time</option>
                                                                            <option
                                                                                value="Central Standard Time">
                                                                                Central
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Mountain Standard Time">
                                                                                Mountain
                                                                                Standard Time</option>
                                                                            <option selected
                                                                                value="Pacific Standard Time">
                                                                                Pacific
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Alaskan Standard Time">
                                                                                Alaskan
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Hawaiian Standard Time">
                                                                                Hawaiian
                                                                                Standard Time</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type-1"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Received">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_RECEIVED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Dispatched">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_DISPATCHED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED)) > 0)
                                                                            @if ($order->order->order_type != \App\Models\order::TYPE_PROCESS_SERVING)
                                                                                <optgroup label="Completed">
                                                                                    @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED) as $status)
                                                                                        <option
                                                                                            value="{{ $status->id }}">
                                                                                            {{ $status->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </optgroup>
                                                                            @endif
                                                                        @endif
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED)) > 0)
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        <optgroup label="Closed">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CLOSED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Cancelled">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CANCELLED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    </select>

                                                                    <div class="mt-2 d-none" id="status-name-parent-1">
                                                                        <input type="text" name="status_name" id="status-name-1" class="form-control" />
                                                                    </div>

                                                                    <div id="child-status-parent-1" class="mt-2 d-none">
                                                                        <select name="child_status_id"
                                                                            id="child-status-type-1" class="form-control">

                                                                        </select>
                                                                    </div>
                                                                    <div class="mt-2 d-none" id="child-status-name-parent-1">
                                                                        <input type="text" name="child_status_name" id="child-status-name-1" class="form-control">
                                                                    </div>

                                                                    <div id="status-additional-info-1" class="mt-2 d-none">
                                                                        <input type="text"
                                                                            name="status_additional_info"
                                                                            id="status_additional_info-1"
                                                                            class="form-control" />
                                                                    </div>

                                                                </td>
                                                                <td>
                                                                    <select required name="address" id="address_status-1"
                                                                        class="form-control">
                                                                        <option value="">Select a Address</option>
                                                                        @if (!empty($order->servee->address))
                                                                            @foreach (json_decode($order->servee->address) as $key => $address)
                                                                                <option value="{{ $address }}">
                                                                                    {{ $address }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input name="related_orders"
                                                                        class="height-auto form-control"
                                                                        id='related_orders-1' placeholder="" />
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="field_attempt" id="field_attempt-1" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="note" id="internal_office_note-1" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="email_note" id="email_note-1" >
                                                                </td>
                                                                <td>
                                                                    <select required name="status_by" id="status_by-1"
                                                                        class="form-control">
                                                                        <option value="">Select a User</option>
                                                                        @if ($fieldAgentsCourtTab->isNotEmpty())
                                                                            <optgroup label="Vendors">
                                                                                @foreach ($fieldAgentsCourtTab as $key => $fieldAgent)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}"
                                                                                        value="{{ $fieldAgent->id }}">
                                                                                        {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        @if (!empty($staffUsers))
                                                                            <optgroup label="Staffs">
                                                                                @foreach ($staffUsers as $key => $staff)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                        value="{{ $staff->id }}">
                                                                                        {{ $staff->name }}</option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <input type="hidden" name="tab" value="{{\App\Models\Document::COURT_DISPATCH}}">
                                                                <td>
                                                                    <button type="submit" href="#"
                                                                        class="btn btn-sm btn-success btn-sm editBtn"
                                                                        id="add-status-btn-1">
                                                                        <i class="bi bi-check2"></i>
                                                                    </button>
                                                                    <a href="#" onclick="closeStatusForm1(event)"
                                                                        class="btn btn-sm btn-danger btn-sm">
                                                                        <i class="ti-close"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>

                                                            @if (!empty($order->all_status))
                                                                @foreach ($order->all_status as $key => $status)
                                                                    @php
                                                                        $childStatus = isset(
                                                                            $status->subpoena_child_status->name,
                                                                        )
                                                                            ? $status->subpoena_child_status->name
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status->additional_info
                                                                        )
                                                                            ? ' - ' . $status->additional_info
                                                                            : '';

                                                                        $serveeInfo = !empty($order->servee_info)
                                                                            ? json_decode($order->servee_info)
                                                                            : [];
                                                                        $completedInfo = !empty($order->completed_info)
                                                                            ? json_decode($order->completed_info)
                                                                            : [];
                                                                        $orderServeeInfo = json_decode($status->servee_info);
                                                                    @endphp
                                                                    <tr class="status-type-row-1" id="row-{{$status->id}}">
                                                                        <td class="status-type-date-1">
                                                                            {!! $status->date !!}
                                                                            <br>
                                                                            {!! \Carbon\Carbon::createFromFormat('H:i:s', $status->time)->format('h:i A') !!}
                                                                        </td>
                                                                        <td class="d-none status-type-date-timezone-1">{{$status->timezone}}</td>
                                                                        <td class="status-type-name-1">
                                                                            {!! ($status->status_name != '' ?  $status->status_name : $status->subpoena_status->name) . $additionalInfo . '<br>' . ($status->child_status_name ? $status->child_status_name : $childStatus) !!}<br>
                                                                            @if (!empty($serveeInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_EXECUTED)
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                    {{ !empty($serveeInfo->servee_title) ? $serveeInfo->servee_title : 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_person_served))
                                                                                    <strong>Person Served:</strong>
                                                                                    {{ $serveeInfo->servee_person_served ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                    {{ $serveeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                    {{ $serveeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                    {{ $serveeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                    {{ $serveeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                    {{ $serveeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_hair))
                                                                                    <strong>Hair:</strong>
                                                                                    {{ $serveeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_other))
                                                                                    <strong>Other Info:</strong>
                                                                                    {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($serveeInfo->servee_image)]) }}">
                                                                                            {!! $serveeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $serveeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $serveeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @elseif(!empty($completedInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                @if ($completedInfo->payment_status == 'witness_public_entity')
                                                                                    <strong>Were tendered to the witness's
                                                                                        public entity employer as required
                                                                                        by
                                                                                        Goverment Code section
                                                                                        68097.2:</strong>
                                                                                    {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                    <strong>The amount tendered
                                                                                        was:</strong>
                                                                                    {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @elseif($status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_PENDING)
                                                                                @if (isset($orderServeeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_title))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                        {{ $orderServeeInfo->servee_title ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_agent))
                                                                                    <strong>Registered Agent:</strong>
                                                                                        {{ $orderServeeInfo->servee_agent ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                        {{ $orderServeeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                        {{ $orderServeeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                        {{ $orderServeeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                        {{ $orderServeeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_hair))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($orderServeeInfo->servee_image)]) }}">
                                                                                            {!! $orderServeeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_other))
                                                                                    <strong>Other:</strong>
                                                                                        {{ $orderServeeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td class="status-type-address-1">
                                                                            {{ $status->address }}
                                                                        </td>
                                                                        <td class="status-type-related_orders-1">
                                                                            @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td class="status-type-field_attempt-1">
                                                                            <input type="checkbox" disabled {{ $status->field_attempt ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-note-1">
                                                                            <input type="checkbox" disabled {{ $status->note ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-email_note-1">
                                                                            <input type="checkbox" disabled {{ $status->email_note ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-related_status_by_name-1"> 
                                                                            @if (!empty($status->status_by_type))
                                                                                @if ($status->status_by_type == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF)
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @else
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : ''}}
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            <div class="status-type-close-1">
                                                                                <a href="#!"
                                                                                    data-id="{{ $status->id }}"
                                                                                    class="delete-status btn btn-sm btn-danger">Delete</a>
                                                                            </div>
                                                                            <div class="status-type-submit-1">
                                                                                <button type="submit"
                                                                                    class="btn btn-sm btn-success btn-sm status-type-edit-1" data-tab="{{\App\Models\Document::COURT_DISPATCH}}">
                                                                                    Edit
                                                                                </button>
                                                                            </div>
                                                                            <button type="submit"
                                                                                class="btn btn-sm btn-primary btn-sm show-comment" onclick="showComment({{$status->additional_comments}})">
                                                                                View
                                                                            </button>
                                                                                
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </form>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane {{ $activeTab == 'service dispatch' ? 'active' : 'fade' }}" id="serviceDispatch">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open wraps-box">
                                    <div class="row justify-content-between">
                                        <div class="col-md-12">
                                            <form class="" action="{{ route('subpoena_update_dispatch_details') }}" method="POST" id="dispatch_details2">
                                                @csrf
                                                <div class="row align-items-center">
                                                    <div class="col-md-2">
                                                        <div class="form-group ">
                                                            <label>Party to Serve:</label> 
                                                            <input type="text" class="form-control servee_name" name="servee_name" value="{{ $order->servee->p_t_serve}}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group capacity-box">
                                                            <label for="exampleFormControlSelect1">Capacity</label>
                                                            <select class="form-control capacity" name="capacity" id="exampleFormControlSelect1" disabled>
                                                                <option value='Association or Partnership' {{ ($order->servee->role == 'Association or Partnership') ? 'selected' : ''}}>Association or Partnership</option>
                                                                <option value='Authorized Person' {{ ($order->servee->role == 'Authorized Person') ? 'selected' : ''}}>Authorized Person</option>
                                                                <option value='Business Organization, Form Unknown' {{ ($order->servee->role == 'Business Organization, Form Unknown') ? 'selected' : ''}}>Business Organization, Form Unknown</option>
                                                                <option value='Corporation' {{ ($order->servee->role == 'Corporation') ? 'selected' : ''}}>Corporation</option>
                                                                <option value='Defunct Corporation' {{ ($order->servee->role == 'Defunct Corporation') ? 'selected' : ''}}>Defunct Corporation</option>
                                                                <option value='Estate' {{ ($order->servee->role == 'Estate') ? 'selected' : ''}}>Estate</option>
                                                                <option value='Fictitious' {{ ($order->servee->role == 'Fictitious') ? 'selected' : ''}}>Fictitious</option>
                                                                <option value='Individual' {{ ($order->servee->role == 'Individual') ? 'selected' : ''}}>Individual</option>
                                                                <option value='Joint Stock Company/Association' {{ ($order->servee->role == 'Joint Stock Company/Association') ? 'selected' : ''}}>Joint Stock Company/Association</option>
                                                                <option value='Minor' {{ ($order->servee->role == 'Minor') ? 'selected' : ''}}>Minor</option>
                                                                <option value='Occupant Prejudgment Claim' {{ ($order->servee->role == 'Occupant Prejudgment Claim') ? 'selected' : ''}}>Occupant Prejudgment Claim</option>
                                                                <option value='Public Entity' {{ ($order->servee->role == 'Public Entity') ? 'selected' : ''}}>Public Entity</option>
                                                                <option value='Sole Proprietorship' {{ ($order->servee->role == 'Sole Proprietorship') ? 'selected' : ''}}>Sole Proprietorship</option>
                                                                <option value='Trust' {{ ($order->servee->role == 'Trust') ? 'selected' : ''}}>Trust</option>
                                                            </select>
                                                        </div>  
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group office-box">
                                                            <label for="exampleFormControlSelect1">Office</label>
                                                            <select class="form-control office_id" name="office_id" id="exampleFormControlSelect1" disabled>
                                                                <option value="">Select Office</option>
                                                                @foreach ($offices as $office)                                                                    
                                                                    <option value="{{ $office->id }}" {{ ($order->office_id == $office->id) ? 'selected' : ''}}>{{ $office->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>  
                                                    </div> 
                                                    <div class="col-md-3">
                                                        <div class="form-group office-box">
                                                            <label for="operator_id">Operator</label>
                                                            <select class="form-control office_id" name="operator_id" id="operator_id" disabled>
                                                                <option value="" selected disabled>Select Operator</option>
                                                                @foreach($staffUsers as $staff)
                                                                    <option value="{{$staff->id}}" {{$order->operator_id == $staff->id ? 'selected' : ''}}>{{$staff->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>  
                                                    </div> 
                                                    <div class="col-md-2 text-right">
                                                        <button class="edit-icon edit_button2"><i class="bi bi-pencil-square"></i></button>
                                                        <button class="edit-icon save_button2 d-none"><i class="bi bi-save"></i></button>
                                                    </div>
                                                    <input type="hidden" name="tab" value="serviceDispatch">
                                                </div>
                                            </form> 
                                        </div>
                                        <div class="col-md-4">
                                           
                                            @php
                                                $string = $order->attempt_type;
                                                $wordToRemove = 'Service';
                                                $result = str_replace($wordToRemove, '', $string);
                                                // Sample time
                                                $time = $order->attempt_time;

                                                // Convert the time to a timestamp
                                                $timestamp = strtotime($time);

                                                // Format the time to "h:i A" format
                                                $formattedTime = date('h:i A', $timestamp);

                                                // Add periods to "AM" or "PM"
                                                $formattedTime = str_replace('AM', 'A.M.', $formattedTime);
                                                $formattedTime = str_replace('PM', 'P.M.', $formattedTime);

                                                if ($order->hold_until) {
                                                    $dateString = $order->hold_until;
                                                } else {
                                                    $dateString = '';
                                                }

                                                // Convert to a Unix timestamp
                                                $timestamp = strtotime($dateString);

                                                // Format the timestamp to the 'datetime-local' format
                                                $datetimeLocalValue = !empty($dateString) ? date('Y-m-d\TH:i', $timestamp) : '';
                                            @endphp
                                            <div class="boxBody">
                                                <strong>Order Details:</strong>
                                                <p><strong>Service Level:</strong> {{ $result }}</p>
                                                <p><strong>Status By:</strong> {{ \Carbon\Carbon::parse($order->attempt_date)->format('m-d-Y') }}
                                                    {{ $formattedTime }}</p>
                                                <input type='hidden' class="form-control"
                                                    placeholder="Choose your date & time" id="status_by_date"
                                                    value="{{ $datetimeLocalValue }}" />
                                                <input type='hidden' class="form-control" id="order_job_status_id"
                                                    value="{{ $order->id }}" />
                                                <p><strong>Hold Until:</strong> <input type='datetime-local'
                                                        class="form-control" placeholder="Choose your date & time"
                                                        id="hold_until" value="{{ $datetimeLocalValue }}" /></p>
                                                <p><strong>Hrg/Depo:</strong> <input type='datetime-local'
                                                        class="form-control" id='hrg_depo5'
                                                        value="{{ $datetimeString }}" />
                                                </p>
                                                <p><strong>Dept/Div:</strong>
                                                    <input type='text' class="form-control order_dept" id='dept_div'
                                                        value="{{ $order->dept_div }}" />
                                                    <input type="button" class="btn btn-primary btn-sm" id="dept_div_save"
                                                        value="Save">
                                                </p>
                                                <p></p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> 
                                                @if($order->servee->no_s_inst == '0')
                                                    <small class="btn btn-primary btn-sm"
                                                        data-toggle="modal" data-target="#viewModal">View</small>
                                                @endif

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @if ($order->order->order_type == \App\Models\order::TYPE_SUBPOENA_FORM)
                                                    @foreach ($order->order->order_files as $k => $doc)
                                                        <p><a target="_blank"
                                                                href="{{ route('getS3File', base64_encode($doc->file_path)) }}">{{ $doc->file_path }}</a>
                                                        </p>
                                                    @endforeach
                                                @else
                                                    @foreach ($order->servee->documents as $k => $doc)
                                                        @if ($doc->pos == 0)                                                      
                                                            <p><a target="_blank"
                                                                    href="{{ route('getStorageFile', $doc->id) }}">{{ $doc->document }}</a>
                                                            </p>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                        @php

                                            $orderJobSettings = $order->orderJobSettings;
                                            $file_proof_checked = '';
                                            $notarize_checked = '';
                                            $original_checked = '';
                                            if (isset($orderJobSettings)) {
                                                foreach ($orderJobSettings as $data) {
                                                    if ($data->keys == 'file_proof' && $data->value == '1') {
                                                        $file_proof_checked = 'checked';
                                                    }
                                                    if ($data->keys == 'notarize' && $data->value == '1') {
                                                        $notarize_checked = 'checked';
                                                    }
                                                    if ($data->keys == 'original' && $data->value == '1') {
                                                        $original_checked = 'checked';
                                                    }
                                                }
                                            }

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="boxBody">
                                                <strong>Proofs:</strong>
                                                <p><strong>Settings:</strong></p>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input file_proof"
                                                                    value="file_proof" {{ $file_proof_checked }}>File Proof
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input notarize"
                                                                    value="notarize" {{ $notarize_checked }}>Notarize
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input original"
                                                                    value="original" {{ $original_checked }}>Original
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox"
                                                                    class="form-check-input overrideHeaderCheckbox"
                                                                    name="overrideHeader" value="">Override Header
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p><strong>Type: </strong><span
                                                        class="proof_type">{{ !empty($order->proofType->name) ? $order->proofType->name : 'N/A' }}</span>
                                                </p>
                                                <p><strong>Header:</strong> <span class="order_job_address">
                                                        {{ $order->orderAttorneyAddress->name . ', ' . $order->orderAttorneyAddress->b_id }}<br>
                                                        {{ $order->orderAttorneyAddress->firm_name }}<br>
                                                        {{ $order->orderAttorneyAddress->address }}<br>
                                                        {{ $order->orderAttorneyAddress->city }},
                                                        {{ $order->orderAttorneyAddress->state_details->code }},
                                                        {{ $order->orderAttorneyAddress->zip }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6>Document Prep ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="row d-none">
                                                <div class="btn-group d-flex align-items-center col-md-4">
                                                    <strong>Proof Type: </strong>
                                                    <select class="form-control" id="proof_type"
                                                        {{ $order->order->order_type == \App\Models\Order::TYPE_SUBPOENA_FORM ? 'disabled' : '' }}>
                                                        @if ($order->order->order_type == \App\Models\Order::TYPE_PROCESS_SERVING)
                                                            @foreach ($proofTypes->where('type', \App\Models\ProofType::TYPE_SERVING) as $proofType)
                                                                <option value="{{ $proofType->id }}"
                                                                    @if ($proofType->id == $order->proof_type_id) {{ 'selected' }} @endif>
                                                                    {{ $proofType->name }}
                                                                </option>
                                                            @endforeach
                                                        @elseif($order->order->order_type == \App\Models\Order::TYPE_SUBPOENA_FORM)
                                                            @foreach ($proofTypes->where('type', \App\Models\ProofType::TYPE_SUBPOENA) as $proofType)
                                                                <option selected value="{{ $proofType->id }}"
                                                                    @if ($proofType->id == $order->proof_type_id) {{ 'selected' }} @endif>
                                                                    {{ $proofType->name }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="formprt mb-3 row align-items-baseline">
                                                        <div class="col-md-2"><label class="form-label">Must Mail:</label></div>
                                                        <div class="col-md-5">
                                                            <div class="form-check">
                                                                <input class="form-check-input mail-receipt-checkbox"
                                                                    type="checkbox"
                                                                    name="mail_receipt"
                                                                    id="mail_receipt_yes"
                                                                    value="Yes" 
                                                                    onclick="mailReceiptCheckbox(this)"
                                                                    {{$order->servee->mail_receipt == 'Yes' ? 'checked' : ''}}>
                                                                <label class="form-check-label" for="mail_receipt_yes">
                                                                    Certified With Receipt Requested
                                                                </label>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-5">
                                                            <div class="form-check">
                                                                <input class="form-check-input mail-receipt-checkbox"
                                                                    type="checkbox"
                                                                    name="mail_receipt"
                                                                    id="mail_receipt_no"
                                                                    value="No"
                                                                    onclick="mailReceiptCheckbox(this)"
                                                                    {{$order->servee->mail_receipt == 'No' ? 'checked' : ''}}>
                                                                <label class="form-check-label" for="mail_receipt_no">
                                                                    Certified, No receipt requested
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="GFG">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Sent Via</th>
                                                            <th>Title</th>
                                                            <th class="w150">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="document-sortable-table">
                                                        @php $i=1; @endphp
                                                        @foreach ($order->order->order_files as $k => $doc)
                                                            @if($doc->file_type == App\Models\OrderFile::FOREIGN_SUBPOENA)
                                                                <tr data-id="{{ $doc->id }}">
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>{{ $doc->order_type}}</td>
                                                                    <td>{{ $doc->file_type}}</td>
                                                                    <td>
                                                                        <a target="_blank"
                                                                            href="{{ route('getS3File', base64_encode($doc->file_path)) }}"
                                                                            class="btn btn-sm btn-primary">View</a>
                                                                        <a href="#!" data-id="{{ $doc->id }}"
                                                                            class="delete-document btn btn-sm btn-danger" data-via="subpoena">Delete</a>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                        @if($issuedByCourtStatus)
                                                            @php 
                                                                $infoJsonData = json_decode($issuedByCourtStatus->servee_info);
                                                                $image = $infoJsonData ? $infoJsonData->servee_image : '';
                                                            @endphp
                                                            <tr>
                                                                <td>{{ $i++ }}</td>
                                                                <td>{{ App\Models\OrderFile::SUBPOENA}}</td>
                                                                <td>{{ $issuedByCourtStatus->status_name}}</td>
                                                                <td>
                                                                    <a target="_blank"
                                                                        href="{{ route('getS3File', base64_encode($image)) }}"
                                                                        class="btn btn-sm btn-primary">View</a>
                                                                    <a href="#!" data-id="{{ $doc->id }}"
                                                                        class="delete-document btn btn-sm btn-danger d-none" data-via="subpoena">Delete</a>
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        @foreach ($order->servee->documents as $k => $doc)
                                                            @if($doc->dispatch_type  == \App\Models\Document::SERVICE_DISPATCH)
                                                                <tr data-id="{{ $doc->id }}">
                                                                    <td>{{ $i++ }}</td>
                                                                    <td>Upload</td>
                                                                    <td>
                                                                        <p>{{ $doc->d_title }}</p>
                                                                    </td>
                                                                    <td>
                                                                        <a target="_blank"
                                                                            href="{{ route('getStorageFile', $doc->id) }}"
                                                                            class="btn btn-sm btn-primary">View</a>
                                                                        <a target="_blank" href="#!"
                                                                            data-title="{{ $doc->d_title }}"
                                                                            data-id="{{ $doc->id }}"
                                                                            class="edit-document btn btn-sm btn-secondary">Edit</a>
                                                                        <a href="#!" data-id="{{ $doc->id }}"
                                                                            class="delete-document btn btn-sm btn-danger" data-via="upload">Delete</a>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            @if ($order->status != \App\Models\Order::STATUS_EXECUTED || $order->status != \App\Models\Order::STATUS_COMPLETED)
                                                <div class="btn-group d-flex justify-content-center align-items-center">
                                                    <strong>Add: </strong>
                                                    <input type="text" class="form-control" id="document_title2"
                                                        placeholder="Enter document title, select from  or hit enter">
                                                    <div class="file-upload">
                                                        <label for="upload2"
                                                            class="file-upload__label btn-primary">Browse</label>
                                                        <input id="upload2" class="file-upload__input" type="file"
                                                            name="file-upload">
                                                    </div>
                                                    <span><a href="#" id="save_another_document2"
                                                            class="btn btn-success d-inline-block"><i
                                                                class="ti-save"></i></a></span>

                                                </div>
                                                <div class="btn-group justify-content-between d-flex align-items-center mt-4">
                                                    <span><a href="{{ route('subpoena_generate_service_copy', [$order->job_id]) }}"
                                                            data-job="{{ $order->job_id }}" id="generate-service-copy2"
                                                            class="btn btn-primary">Generate Service
                                                            Copy</a></span>
                                                    <strong id="service-copy2">
                                                        @if (!empty($order->service_dispatch_copy))
                                                            <a target="_blank"
                                                                href="{{ route('getS3File', [base64_encode($order->service_dispatch_copy)]) }}">{{ $order->service_dispatch_copy }}</a>
                                                        @endif
                                                    </strong>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Locations ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                            <th>Field Agent</th>
                                                            <th>Notes to Field Agent</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>{{ $order->address_type }}</td>
                                                            <td>
                                                                {{ implode(', ', array_filter([
                                                                        $order->address ?? '',
                                                                        $order->unit ?? '',
                                                                        $order->state_details->code ?? '',
                                                                        $order->city ?? '',
                                                                        $order->zip_code ?? ''
                                                                    ])) 
                                                                }}
                                                            </td>
                                                            <td>{{ $order->attempt_type }}</td>
                                                            <td>
                                                                <select class="form-control" name="server_id2"
                                                                    id="server_id2">
                                                                    <option value="">Choose a Field Agent</option>
                                                                    @if (!empty($vendors))
                                                                        <optgroup label="Vendors">
                                                                            @foreach ($vendors as $vendor)
                                                                                <option
                                                                                    {{ ($vendor->id == $order->vendor_id && \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR == $order->vendor_role) ? 'selected' : '' }}
                                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR }}"
                                                                                    value="{{ $vendor->id }}">
                                                                                    {{-- *******Company name add in place of name*********  --}}
                                                                                    @if( $vendor->company_name)
                                                                                    {{ $vendor->company_name }}
                                                                                    @else
                                                                                    {{ $vendor->name }}
                                                                                    @endif
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endif
                                                                    @if (!empty($staffUsers))
                                                                        <optgroup label="Staffs">
                                                                            @foreach($staffUsers as $staff)
                                                                                <option value="{{$staff->id}}"
                                                                                    {{$order->vendor_role == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF && $order->vendor_id == $staff->id ? 'selected' : ''}}
                                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                    {{isset($order->servee_info->servee_status_by) && $order->servee_info->servee_status_by == $staff->id ? 'selected' : ''}}>
                                                                                    {{$staff->name}}</option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endif
                                                                </select>
                                                            <td>
                                                                <textarea class="form-control notes" rows="5">{{ $order->notes }}</textarea>
                                                                <input type="hidden" name="job_id" class="job_id"
                                                                    value="{{ $order->job_id }}">
                                                            </td>
                                                            <td>
                                                                <a href="#"
                                                                    class="edit_location2 btn btn-primary btn-sm">Edit</a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="btn-group d-flex align-items-center">
                                                <span><button type="button" href="#" id="dispatch-button2" disabled
                                                        class="btn btn-primary">Dispatch</button></span>
                                                <span><a href="#"
                                                        class="btn btn-primary serviceDisatch-print-service-copy {{$order->service_copy == null ? 'disabled' : ''}}">Print Service
                                                        Copy</a></span>
                                                <span><a target="_blank"
                                                        href="{{ route('print_work_order', ['job_number' => $order->job_id ?? 'N/A']) }}"
                                                        class="btn btn-primary">Print Work
                                                        Order</a></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6 class="pointer">Status Updates ▾</h6>
                                <div class="wraps-inner">
                                    <div class="btn-group d-flex flex-wrap align-items-center">
                                        <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                id="open-add-status-form-2" onclick="openStatusForm2(event)">Add Status
                                                Update</a></span>
                                        @if ( !empty($serverInfo) )
                                            <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn d-none"
                                                id="open-request-status-form" onclick="openRequestStatusForm(event)">Request Status</a></span>
                                        @endif
                                        <p class="status-email-text"><strong>Email will be sent to: </strong>
                                            {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>
                                            
                                        <p class="request-status-text d-none"><strong>Message will be sent to: </strong>
                                            {{ 
                                                !empty($serverInfo) 
                                                ? $serverInfo->email . ', ' . 
                                                  (!empty($serverInfo->mobile_carriers) && isset($serverInfo->mobile_carriers->default_email) 
                                                    ? str_replace('{number}', $serverInfo->phone, $serverInfo->mobile_carriers->default_email) 
                                                    : '') . 
                                                  ', ' . env('ADMIN_ORDER_EMAIL_CWP')  
                                                : env('ADMIN_ORDER_EMAIL_CWP') 
                                            }}                                            
                                        </p>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="add-status-2">
                                                    <form method="post" id="add-status-job-form-2">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th class="w220">Date/Time </th>
                                                                <th>Status</th>
                                                                <th>Address</th>
                                                                <th class="w100">Related Orders</th>
                                                                <th class="w50">Field Attempt</th>
                                                                <th class="w50">Internal Office Note</th>
                                                                <th class="w50">Email Note</th>
                                                                <th class="w100">Status By</th>
                                                                <th class="w100">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <input type="hidden" name="job_number"
                                                                value="{{ $order->job_id }}">
                                                            <input type="hidden" name="order_id"
                                                                value="{{ $order->order_id }}">
                                                            <input type="hidden" name="servee_id"
                                                                value="{{ $order->servee_id }}">

                                                                <tr class="d-none" id="add-request-status-form-wrapper">
                                                                    <td class="w150">
                                                                        <label>Date/Time</label>
                                                                        <input name="date" required type='date'
                                                                            class="form-control mb-1" id='request-status-date-2' />
                                                                        <input name="time" required type='time'
                                                                            class="form-control mb-1" id='request-status-time-2' />
                                                                        <select class="form-control" required name="timezone" id="request-status-timezone-2">
                                                                                <option value="Eastern Standard Time">
                                                                                    Eastern
                                                                                    Standard Time</option>
                                                                                <option
                                                                                    value="Central Standard Time">
                                                                                    Central
                                                                                    Standard Time</option>
                                                                                <option 
                                                                                    value="Mountain Standard Time">
                                                                                    Mountain
                                                                                    Standard Time</option>
                                                                                <option selected
                                                                                    value="Pacific Standard Time">
                                                                                    Pacific
                                                                                    Standard Time</option>
                                                                                <option 
                                                                                    value="Alaskan Standard Time">
                                                                                    Alaskan
                                                                                    Standard Time</option>
                                                                                <option 
                                                                                    value="Hawaiian Standard Time">
                                                                                    Hawaiian
                                                                                    Standard Time</option>
                                                                        </select>
                                                                    </td>
                                                                    <td colspan="2">
                                                                        <label for="status-type-2">Status</label>
                                                                        <select name="status_id" required id="request-status-type-2"
                                                                            class="form-control">
                                                                            <option value="">Select a Request Status</option>
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_REQUEST) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <label for="request_related_orders">Related Orders</label>
                                                                        <input name="related_orders"
                                                                            class="height-auto form-control"
                                                                            id='request_related_orders' placeholder="" />
                                                                    </td>
                                                                    <td colspan="4">
                                                                        <label for="message_to_vendor">Message to Vendor</label>
                                                                        <textarea name="message_to_vendor" id="message_to_vendor" class="form-control height-auto"></textarea>
                                                                    </td>
                                                                    <td>
                                                                        <a href="#" data-type="{{ \App\Models\OrderStatus::REQUEST_STATUS_EMAIL }}"
                                                                            class="btn btn-sm btn-success btn-sm send-request-email">
                                                                            <i class="bi bi-at"></i>
                                                                        </a>
                                                                        <a type="submit" href="#" data-type="{{ \App\Models\OrderStatus::REQUEST_STATUS_MMS }}"
                                                                            class="btn btn-sm btn-primary btn-sm send-request-mms">
                                                                            <i class="bi bi-chat-fill"></i>
                                                                        </a>
                                                                        <a href="#" onclick="closeRequestStatusForm(event)"
                                                                            class="btn btn-sm btn-danger btn-sm">
                                                                            <i class="ti-close"></i>
                                                                        </a>
                                                                    </td>
                                                                </tr>

                                                            <tr  class="d-none" id="add-status-job-form-wrapper-2">
                                                                <td  class="w150">
                                                                    <input name="date" required type='date'
                                                                        class="form-control mb-1" id='status-date-2' />
                                                                    <input name="time" required type='time'
                                                                        class="form-control mb-1" id='status-time-2' />
                                                                    <select class="form-control" required name="timezone" id="status-timezone-2">
                                                                            <option value="Eastern Standard Time">
                                                                                Eastern
                                                                                Standard Time</option>
                                                                            <option
                                                                                value="Central Standard Time">
                                                                                Central
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Mountain Standard Time">
                                                                                Mountain
                                                                                Standard Time</option>
                                                                            <option selected
                                                                                value="Pacific Standard Time">
                                                                                Pacific
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Alaskan Standard Time">
                                                                                Alaskan
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Hawaiian Standard Time">
                                                                                Hawaiian
                                                                                Standard Time</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type-2"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Received">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_RECEIVED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Dispatched">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_DISPATCHED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED)) > 0)
                                                                            @if ($order->order->order_type != \App\Models\order::TYPE_PROCESS_SERVING)
                                                                                <optgroup label="Completed">
                                                                                    @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED) as $status)
                                                                                        <option
                                                                                            value="{{ $status->id }}">
                                                                                            {{ $status->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </optgroup>
                                                                            @endif
                                                                        @endif
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED)) > 0)
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        <optgroup label="Closed">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CLOSED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Cancelled">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CANCELLED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    </select>

                                                                    <div class="mt-2 d-none" id="status-name-parent-2">
                                                                        <input type="text" name="status_name" id="status-name-2" class="form-control" />
                                                                    </div>

                                                                    <div id="child-status-parent-2" class="mt-2 d-none">
                                                                        <select name="child_status_id"
                                                                            id="child-status-type-2" class="form-control">

                                                                        </select>
                                                                    </div>
                                                                    <div class="mt-2 d-none" id="child-status-name-parent-2">
                                                                        <input type="text" name="child_status_name" id="child-status-name-2" class="form-control">
                                                                    </div>

                                                                    <div id="status-additional-info-2" class="mt-2 d-none">
                                                                        <input type="text"
                                                                            name="status_additional_info"
                                                                            id="status_additional_info-2"
                                                                            class="form-control" />
                                                                    </div>

                                                                </td>
                                                                <td>
                                                                    <select required name="address" id="address_status-2"
                                                                        class="form-control">
                                                                        <option value="">Select a Address</option>
                                                                        @if (!empty($order->servee->address))
                                                                            @foreach (json_decode($order->servee->address) as $key => $address)
                                                                                <option value="{{ $address }}">
                                                                                    {{ $address }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input name="related_orders"
                                                                        class="height-auto form-control"
                                                                        id='related_orders-2' placeholder="" />
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="field_attempt" id="field_attempt-2" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="note" id="internal_office_note-2" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="email_note" id="email_note-2" >
                                                                </td>
                                                                <td>
                                                                    <select required name="status_by" id="status_by-2"
                                                                        class="form-control">
                                                                        <option value="">Select a User</option>
                                                                        @if ($fieldAgents->isNotEmpty())
                                                                            <optgroup label="Vendors">
                                                                                @foreach ($fieldAgents as $key => $fieldAgent)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}"
                                                                                        value="{{ $fieldAgent->id }}">
                                                                                        {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        @if (!empty($staffUsers))
                                                                            <optgroup label="Staffs">
                                                                                @foreach ($staffUsers as $key => $staff)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                        value="{{ $staff->id }}">
                                                                                        {{ $staff->name }}</option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <input type="hidden" name="tab" value="{{\App\Models\Document::SERVICE_DISPATCH}}">
                                                                <td>
                                                                    <button type="submit" href="#"
                                                                        class="btn btn-sm btn-success btn-sm editBtn"
                                                                        id="add-status-btn-2">
                                                                        <i class="bi bi-check2"></i>
                                                                    </button>
                                                                    <a href="#" onclick="closeStatusForm2(event)"
                                                                        class="btn btn-sm btn-danger btn-sm">
                                                                        <i class="ti-close"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>

                                                            @if (!empty($order->all_status))
                                                                @foreach ($order->all_status as $key => $status)
                                                                    @php
                                                                        $childStatus = isset(
                                                                            $status->subpoena_child_status->name,
                                                                        )
                                                                            ? $status->subpoena_child_status->name
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status->additional_info
                                                                        )
                                                                            ? ' - ' . $status->additional_info
                                                                            : '';

                                                                        $serveeInfo = !empty($order->servee_info)
                                                                            ? json_decode($order->servee_info)
                                                                            : [];
                                                                        $completedInfo = !empty($order->completed_info)
                                                                            ? json_decode($order->completed_info)
                                                                            : [];
                                                                        $orderServeeInfo = json_decode($status->servee_info);
                                                                    @endphp
                                                                    <tr class="status-type-row-1" id="row-edit2-{{$status->id}}">
                                                                        <td class="status-type-date-1">
                                                                            {!! $status->date !!}
                                                                            <br>
                                                                            {!! \Carbon\Carbon::createFromFormat('H:i:s', $status->time)->format('h:i A') !!}
                                                                        </td>
                                                                        <td class="d-none status-type-date-timezone-1">{{$status->timezone}}</td>
                                                                        <td class="status-type-name-1">
                                                                            {!! ($status->status_name != '' ?  $status->status_name : $status->subpoena_status->name) . $additionalInfo . '<br>' . ($status->child_status_name ? $status->child_status_name : $childStatus) !!}<br>
                                                                            @if (!empty($serveeInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_EXECUTED)
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                    {{ !empty($serveeInfo->servee_title) ? $serveeInfo->servee_title : 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_person_served))
                                                                                    <strong>Person Served:</strong>
                                                                                    {{ $serveeInfo->servee_person_served ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                    {{ $serveeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                    {{ $serveeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                    {{ $serveeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                    {{ $serveeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                    {{ $serveeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_hair))
                                                                                    <strong>Hair:</strong>
                                                                                    {{ $serveeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_other))
                                                                                    <strong>Other Info:</strong>
                                                                                    {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($serveeInfo->servee_image)]) }}">
                                                                                            {!! $serveeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $serveeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $serveeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @elseif(!empty($completedInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                @if ($completedInfo->payment_status == 'witness_public_entity')
                                                                                    <strong>Were tendered to the witness's
                                                                                        public entity employer as required
                                                                                        by
                                                                                        Goverment Code section
                                                                                        68097.2:</strong>
                                                                                    {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                    <strong>The amount tendered
                                                                                        was:</strong>
                                                                                    {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @elseif($status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_PENDING)
                                                                                @if (isset($orderServeeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_title))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                        {{ $orderServeeInfo->servee_title ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_agent))
                                                                                    <strong>Registered Agent:</strong>
                                                                                        {{ $orderServeeInfo->servee_agent ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                        {{ $orderServeeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                        {{ $orderServeeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                        {{ $orderServeeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                        {{ $orderServeeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_hair))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($orderServeeInfo->servee_image)]) }}">
                                                                                            {!! $orderServeeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_other))
                                                                                    <strong>Other:</strong>
                                                                                        {{ $orderServeeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td class="status-type-address-1">
                                                                            {{ $status->address }}
                                                                        </td>
                                                                        <td class="status-type-related_orders-1">
                                                                            @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td class="status-type-field_attempt-1">
                                                                            <input type="checkbox" disabled {{ $status->field_attempt ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-note-1">
                                                                            <input type="checkbox" disabled {{ $status->note ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-email_note-1">
                                                                            <input type="checkbox" disabled {{ $status->email_note ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-related_status_by_name-1"> 
                                                                            @if (!empty($status->status_by_type))
                                                                                @if ($status->status_by_type == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF)
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @else
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            <div class="status-type-close-1">
                                                                                <a href="#!"
                                                                                    data-id="{{ $status->id }}"
                                                                                    class="delete-status btn btn-sm btn-danger">Delete</a>
                                                                            </div>
                                                                            <div class="status-type-submit-1">
                                                                                <button type="submit"
                                                                                    class="btn btn-sm btn-success btn-sm status-type-edit-1" data-tab="{{\App\Models\Document::SERVICE_DISPATCH}}">
                                                                                    Edit
                                                                                </button>
                                                                            </div>
                                                                            <button type="submit"
                                                                                class="btn btn-sm btn-primary btn-sm show-comment" onclick="showComment({{$status->additional_comments}})">
                                                                                View
                                                                            </button>
                                                                                
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </form>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane {{ $activeTab == 'status' ? 'active' : 'fade' }}" id="menu1">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-md-4">
                                            <div class="heads d-flex justify-content-between">
                                                <strong>Party to Serve:</strong> {{ $order->servee->p_t_serve }}
                                            </div>
                                            <div class="boxBody">
                                                <strong>Order Details:</strong>
                                                <p><strong>Service Level:</strong> {{ $result }}</p>
                                                <p><strong>Status By:</strong> {{ \Carbon\Carbon::parse($order->attempt_date)->format('m-d-Y') }}
                                                    {{ $formattedTime }}</p>
                                                <p><strong>Hold Until:</strong><span
                                                        class="hold_until_date">{{ $order->hold_until }}</span></p>
                                                <p><strong>Hrg/Depo:</strong><span
                                                        class="hrg_depo_date">{{ $hrg_depo_date }}</span></p>
                                                <p><strong>Dept/Div:</strong><span
                                                        class="dept_div order_dept">{{ $order->dept_div }}</span></p>
                                                <p></p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="heads d-flex justify-content-between">
                                                <p><strong>Capacity: </strong> {{$order->servee->role}}</p>
                                                <p><strong>Office: </strong> {{ $order->office ? $order->office->name : '' }}</p>
                                            </div>
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> 
                                                @if($order->servee->no_s_inst == '0')
                                                    <small
                                                        class="btn btn-primary btn-sm" data-toggle="modal"
                                                        data-target="#viewModal">View</small>
                                                @endif

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @if ($order->order->order_type == \App\Models\order::TYPE_SUBPOENA_FORM)
                                                    @foreach ($order->order->order_files as $k => $doc)
                                                        <p><a target="_blank"
                                                                href="{{ route('getS3File', base64_encode($doc->file_path)) }}">{{ $doc->file_path }}</a>
                                                        </p>
                                                    @endforeach
                                                @else
                                                    @foreach ($order->servee->documents as $k => $doc)
                                                        @if ($doc->pos == 0)                                                            
                                                            <p><a target="_blank"
                                                                    href="{{ route('getStorageFile', $doc->id) }}">{{ $doc->document }}</a>
                                                            </p>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="boxBody">
                                                <strong>Proofs:</strong>
                                                <p><strong>Settings:</strong></p>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input file_proof"
                                                                    value="file_proof" {{ $file_proof_checked }}>File
                                                                Proof
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input notarize"
                                                                    value="notarize" {{ $notarize_checked }}>Notarize
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input original"
                                                                    value="original" {{ $original_checked }}>Original
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox"
                                                                    class="form-check-input overrideHeaderCheckbox"
                                                                    name="overrideHeader" value="">Override Header

                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p><strong>Type: </strong><span
                                                        class="proof_type">{{ !empty($order->proofType->name) ? $order->proofType->name : 'N/A' }}</span>
                                                </p>
                                                <p><strong>Header:</strong> <span class="order_job_address">
                                                        {{ $order->orderAttorneyAddress->name . ', ' . $order->orderAttorneyAddress->b_id }}<br>
                                                        {{ $order->orderAttorneyAddress->firm_name }}<br>
                                                        {{ $order->orderAttorneyAddress->address }}<br>
                                                        {{ $order->orderAttorneyAddress->city }},
                                                        {{ $order->orderAttorneyAddress->state_details->code }},
                                                        {{ $order->orderAttorneyAddress->zip }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Locations ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>&nbsp;</th>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                            <th>Field Agent</th>
                                                            <th>Notes to Field Agent</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td>{{ $order->address_type }}</td>
                                                            <td>
                                                                {{ implode(', ', array_filter([
                                                                        $order->address ?? '',
                                                                        $order->unit ?? '',
                                                                        $order->state_details->code ?? '',
                                                                        $order->city ?? '',
                                                                        $order->zip_code ?? ''
                                                                    ])) 
                                                                }}
                                                            </td>
                                                            <td>{{ $order->attempt_type }}</td>
                                                            <td>
                                                                <select class="form-control" name="server_id"
                                                                    id="server_id">
                                                                    <option value="">Choose a Field Agent</option>
                                                                    @if (!empty($vendors))
                                                                        <optgroup label="Vendors">
                                                                            @foreach ($vendors as $vendor)
                                                                                <option
                                                                                    {{ ($vendor->id == $order->vendor_id && \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR == $order->vendor_role) ? 'selected' : '' }}
                                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR }}"
                                                                                    value="{{ $vendor->id }}">
                                                                                    {{-- *******Company name add in place of name*********  --}}
                                                                                    @if( $vendor->company_name)
                                                                                    {{ $vendor->company_name }}
                                                                                    @else
                                                                                    {{ $vendor->name }}
                                                                                    @endif
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endif
                                                                    @if (!empty($staffUsers))
                                                                        <optgroup label="Staffs">
                                                                            @foreach($staffUsers as $staff)
                                                                                <option value="{{$staff->id}}"
                                                                                    {{$order->vendor_role == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF && $order->vendor_id == $staff->id ? 'selected' : ''}}
                                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                    {{isset($order->servee_info->servee_status_by) && $order->servee_info->servee_status_by == $staff->id ? 'selected' : ''}}>
                                                                                    {{$staff->name}}</option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endif
                                                                </select>
                                                            <td>
                                                                <textarea class="form-control notes" rows="5">{{ $order->notes }}</textarea>
                                                                <input type="hidden" name="job_id" class="job_id"
                                                                    value="{{ $order->job_id }}">
                                                            </td>
                                                            <td>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="btn-group d-flex align-items-center">
                                                <span><a href="#"
                                                        class="btn btn-primary serviceDisatch-print-service-copy">Print Service
                                                        Copy</a></span>
                                                <span><a target="_blank"
                                                        href="{{ route('print_work_order', ['job_number' => $order->job_id ?? 'N/A']) }}"
                                                        class="btn btn-primary">Print Work
                                                        Order</a></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6 class="pointer">Status Updates ▾</h6>
                                <div class="wraps-inner">
                                    <div class="btn-group d-flex flex-wrap align-items-center">
                                        <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                id="open-add-status-form" onclick="openStatusForm(event)">Add Status
                                                Update</a></span>
                                        <p class="status-email-text"><strong>Email will be sent to: </strong>
                                            {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>
                                        <p class="request-status-text d-none"><strong>Message will be sent to: </strong>
                                            {{ 
                                                !empty($serverInfo) 
                                                ? $serverInfo->email . ', ' . 
                                                  (!empty($serverInfo->mobile_carriers) && isset($serverInfo->mobile_carriers->default_email) 
                                                    ? str_replace('{number}', $serverInfo->phone, $serverInfo->mobile_carriers->default_email) 
                                                    : '') . 
                                                  ', ' . env('ADMIN_ORDER_EMAIL_CWP')  
                                                : env('ADMIN_ORDER_EMAIL_CWP') 
                                            }}
                                        </p>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="add-status">
                                                    <form method="post" id="add-status-job-form">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th class="w220">Date/Time </th>
                                                                <th>Status</th>
                                                                <th>Address</th>
                                                                <th class="w100">Related Orders</th>
                                                                <th class="w50">Field Attempt</th>
                                                                <th class="w50">Internal Office Note</th>
                                                                <th class="w50">Email Note</th>
                                                                <th class="w100">Status By</th>
                                                                <th class="w100">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <input type="hidden" name="job_number" id="job_id"
                                                                value="{{ $order->job_id }}">
                                                            <input type="hidden" name="order_id" id="order_id"
                                                                value="{{ $order->order_id }}">
                                                            <input type="hidden" name="servee_id" id="servee_id"
                                                                value="{{ $order->servee_id }}">

                                                            <tr class="d-none" id="add-status-job-form-wrapper">
                                                                <td>
                                                                    <input name="date" required type='date'
                                                                        class="form-control" id='status-date' />
                                                                    <input name="time" required type='time'
                                                                        class="form-control mb-1" id='status-time' />
                                                                    <select class="form-control" required name="timezone" id="status-timezone">
                                                                            <option value="Eastern Standard Time">
                                                                                Eastern
                                                                                Standard Time</option>
                                                                            <option
                                                                                value="Central Standard Time">
                                                                                Central
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Mountain Standard Time">
                                                                                Mountain
                                                                                Standard Time</option>
                                                                            <option selected
                                                                                value="Pacific Standard Time">
                                                                                Pacific
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Alaskan Standard Time">
                                                                                Alaskan
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Hawaiian Standard Time">
                                                                                Hawaiian
                                                                                Standard Time</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Received">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_RECEIVED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Dispatched">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_DISPATCHED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED)) > 0)
                                                                            @if ($order->order->order_type != \App\Models\order::TYPE_PROCESS_SERVING)
                                                                                <optgroup label="Completed">
                                                                                    @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED) as $status)
                                                                                        <option
                                                                                            value="{{ $status->id }}">
                                                                                            {{ $status->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </optgroup>
                                                                            @endif
                                                                        @endif
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED)) > 0)
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        <optgroup label="Closed">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CLOSED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Cancelled">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CANCELLED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    </select>

                                                                    <div class="mt-2 d-none" id="status-name-parent">
                                                                        <input type="text" name="status_name" id="status-name" class="form-control" />
                                                                    </div>

                                                                    <div id="child-status-parent" class="mt-2 d-none">
                                                                        <select name="child_status_id"
                                                                            id="child-status-type" class="form-control">

                                                                        </select>
                                                                    </div>
                                                                    <div class="mt-2 d-none" id="child-status-name-parent">
                                                                        <input type="text" name="child_status_name" id="child-status-name" class="form-control">
                                                                    </div>

                                                                    <div id="status-additional-info" class="mt-2 d-none">
                                                                        <input type="text"
                                                                            name="status_additional_info"
                                                                            id="status_additional_info"
                                                                            class="form-control" />
                                                                    </div>

                                                                </td>
                                                                <td>
                                                                    <select required name="address" id="address_status"
                                                                        class="form-control">
                                                                        <option value="">Select a Address</option>
                                                                        @if (!empty($order->servee->address))
                                                                            @foreach (json_decode($order->servee->address) as $key => $address)
                                                                                <option value="{{ $address }}">
                                                                                    {{ $address }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input name="related_orders"
                                                                        class="height-auto form-control"
                                                                        id='related_orders' placeholder="" />
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="field_attempt" id="field_attempt" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="note" id="internal_office_note" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="email_note" id="email_note" >
                                                                </td>
                                                                <td>
                                                                    <select required name="status_by" id="status_by"
                                                                        class="form-control">
                                                                        <option value="">Select a User</option>
                                                                        @if ($fieldAgents->isNotEmpty())
                                                                            <optgroup label="Vendors">
                                                                                @foreach ($fieldAgents as $key => $fieldAgent)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}"
                                                                                        value="{{ $fieldAgent->id }}">
                                                                                        {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        @if (!empty($staffUsers))
                                                                            <optgroup label="Staffs">
                                                                                @foreach ($staffUsers as $key => $staff)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                        value="{{ $staff->id }}">
                                                                                        {{ $staff->name }}</option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <input type="hidden" name="tab" value="{{\App\Models\Document::SERVICE_DISPATCH}}">
                                                                <td>
                                                                    <button type="submit" href="#"
                                                                        class="btn btn-sm btn-success btn-sm editBtn"
                                                                        id="add-status-btn">
                                                                        <i class="bi bi-check2"></i>
                                                                    </button>
                                                                    <a href="#" onclick="closeStatusForm(event)"
                                                                        class="btn btn-sm btn-danger btn-sm">
                                                                        <i class="ti-close"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>

                                                            @if (!empty($order->all_status))
                                                                @foreach ($order->all_status as $key => $status)
                                                                    @php
                                                                        $childStatus = isset(
                                                                            $status->subpoena_child_status->name,
                                                                        )
                                                                            ? $status->subpoena_child_status->name
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status->additional_info
                                                                        )
                                                                            ? ' - ' . $status->additional_info
                                                                            : '';

                                                                        $serveeInfo = !empty($order->servee_info)
                                                                            ? json_decode($order->servee_info)
                                                                            : [];
                                                                        $completedInfo = !empty($order->completed_info)
                                                                            ? json_decode($order->completed_info)
                                                                            : [];
                                                                        $orderServeeInfo = json_decode($status->servee_info);
                                                                    @endphp
                                                                    <tr class="status-type-row-1" id="row-edit-{{$status->id}}">
                                                                        <td class="status-type-date-1">
                                                                            {!! $status->date !!}
                                                                            <br>
                                                                            {!! \Carbon\Carbon::createFromFormat('H:i:s', $status->time)->format('h:i A') !!}
                                                                        </td>
                                                                        <td class="d-none status-type-date-timezone-1">{{$status->timezone}}</td>
                                                                        <td class="status-type-name-1">
                                                                            {!! ($status->status_name != '' ?  $status->status_name : $status->subpoena_status->name) . $additionalInfo . '<br>' . ($status->child_status_name ? $status->child_status_name : $childStatus) !!}<br>
                                                                            @if (!empty($serveeInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_EXECUTED)
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                    {{ !empty($serveeInfo->servee_title) ? $serveeInfo->servee_title : 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_person_served))
                                                                                    <strong>Person Served:</strong>
                                                                                    {{ $serveeInfo->servee_person_served ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                    {{ $serveeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                    {{ $serveeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                    {{ $serveeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                    {{ $serveeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                    {{ $serveeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_hair))
                                                                                    <strong>Hair:</strong>
                                                                                    {{ $serveeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_other))
                                                                                    <strong>Other Info:</strong>
                                                                                    {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($serveeInfo->servee_image)]) }}">
                                                                                            {!! $serveeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $serveeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $serveeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @elseif(!empty($completedInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                @if ($completedInfo->payment_status == 'witness_public_entity')
                                                                                    <strong>Were tendered to the witness's
                                                                                        public entity employer as required
                                                                                        by
                                                                                        Goverment Code section
                                                                                        68097.2:</strong>
                                                                                    {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                    <strong>The amount tendered
                                                                                        was:</strong>
                                                                                    {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @elseif($status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_PENDING)
                                                                                @if (isset($orderServeeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_title))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                        {{ $orderServeeInfo->servee_title ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_agent))
                                                                                    <strong>Registered Agent:</strong>
                                                                                        {{ $orderServeeInfo->servee_agent ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                        {{ $orderServeeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                        {{ $orderServeeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                        {{ $orderServeeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                        {{ $orderServeeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_hair))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($orderServeeInfo->servee_image)]) }}">
                                                                                            {!! $orderServeeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_other))
                                                                                    <strong>Other:</strong>
                                                                                        {{ $orderServeeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td class="status-type-address-1">
                                                                            {{ $status->address }}
                                                                        </td>
                                                                        <td class="status-type-related_orders-1">
                                                                            @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td class="status-type-field_attempt-1">
                                                                            <input type="checkbox" disabled {{ $status->field_attempt ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-note-1">
                                                                            <input type="checkbox" disabled {{ $status->note ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-email_note-1">
                                                                            <input type="checkbox" disabled {{ $status->email_note ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-related_status_by_name-1">
                                                                            @if (!empty($status->status_by_type))
                                                                                @if ($status->status_by_type == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF)
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @else
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            <div class="status-type-close-1">
                                                                                <a href="#!"
                                                                                    data-id="{{ $status->id }}"
                                                                                    class="delete-status btn btn-sm btn-danger">Delete</a>
                                                                            </div>
                                                                            <div class="status-type-submit-1">
                                                                                <button type="submit" class="btn btn-sm btn-success btn-sm status-type-edit-1" data-tab="{{\App\Models\Document::SERVICE_DISPATCH}}">
                                                                                    Edit
                                                                                </button>
                                                                            </div>
                                                                            <button type="submit"
                                                                                class="btn btn-sm btn-primary btn-sm show-comment" onclick="showComment({{$status->additional_comments}})">
                                                                                View
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </form>
                                                </table>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                            $order->servee_info = json_decode($order->servee_info);
                        @endphp
                        <div class="tab-pane {{ $activeTab == 'fees' ? 'active' : 'fade' }}" id="menu2">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-md-4">
                                            <div class="heads d-flex justify-content-between">
                                                <strong>Party to Serve:</strong> {{ $order->servee->p_t_serve }}
                                            </div>
                                            <div class="boxBody">
                                                <strong>Order Details:</strong>
                                                <p><strong>Service Level:</strong> {{ $result }}</p>
                                                <p><strong>Status By:</strong> {{ \Carbon\Carbon::parse($order->attempt_date)->format('m-d-Y') }}
                                                    {{ $formattedTime }}</p>
                                                <p><strong>Hold Until:</strong><span
                                                        class="hold_until_date">{{ $order->hold_until }}</span></p>
                                                <p><strong>Hrg/Depo:</strong><span
                                                        class="hrg_depo_date">{{ $hrg_depo_date }}</span></p>
                                                <p><strong>Dept/Div:</strong><span
                                                        class="dept_div order_dept">{{ $order->dept_div }}</span></p>
                                                <p></p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="heads d-flex justify-content-between">
                                                <p><strong>Capacity: </strong> {{ $order->servee->role }}</p>
                                                <p><strong>Office: </strong> {{ $order->office ? $order->office->name : '' }}</p>
                                            </div>
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> 
                                                @if($order->servee->no_s_inst == '0')
                                                    <small
                                                        class="btn btn-primary btn-sm" data-toggle="modal"
                                                        data-target="#viewModal">View</small>
                                                @endif

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @if ($order->order->order_type == \App\Models\order::TYPE_SUBPOENA_FORM)
                                                    @foreach ($order->order->order_files as $k => $doc)
                                                        <p><a target="_blank"
                                                                href="{{ route('getS3File', base64_encode($doc->file_path)) }}">{{ $doc->file_path }}</a>
                                                        </p>
                                                    @endforeach
                                                @else
                                                    @foreach ($order->servee->documents as $k => $doc)
                                                        @if ($doc->pos == 0)                                                            
                                                            <p><a target="_blank"
                                                                    href="{{ route('getStorageFile', $doc->id) }}">{{ $doc->document }}</a>
                                                            </p>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="boxBody">
                                                <strong>Proofs:</strong>
                                                <p><strong>Settings:</strong></p>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input file_proof"
                                                                    value="file_proof" {{ $file_proof_checked }}>File
                                                                Proof
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input notarize"
                                                                    value="notarize" {{ $notarize_checked }}>Notarize
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input original"
                                                                    value="original" {{ $original_checked }}>Original
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox"
                                                                    class="form-check-input overrideHeaderCheckbox"
                                                                    name="overrideHeader" value="">Override Header

                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p><strong>Type: </strong><span
                                                        class="proof_type">{{ !empty($order->proofType->name) ? $order->proofType->name : 'N/A' }}</span>
                                                </p>
                                                <p><strong>Header:</strong> <span class="order_job_address">
                                                        {{ $order->orderAttorneyAddress->name . ', ' . $order->orderAttorneyAddress->b_id }}<br>
                                                        {{ $order->orderAttorneyAddress->firm_name }}<br>
                                                        {{ $order->orderAttorneyAddress->address }}<br>
                                                        {{ $order->orderAttorneyAddress->city }},
                                                        {{ $order->orderAttorneyAddress->state_details->code }},
                                                        {{ $order->orderAttorneyAddress->zip }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6>Locations ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>&nbsp;</th>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                            <th>Field Agent</th>
                                                            <th>Notes to Field Agent</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td>Residence</td>
                                                            <td>
                                                                {{ implode(', ', array_filter([
                                                                        $order->address ?? '',
                                                                        $order->unit ?? '',
                                                                        $order->state_details->code ?? '',
                                                                        $order->city ?? '',
                                                                        $order->zip_code ?? ''
                                                                    ])) 
                                                                }}
                                                            </td>
                                                            <td>{{ $order->attempt_type }}</td>
                                                            <td>
                                                                <select class="form-control" name="server_id"
                                                                    id="server_id">
                                                                    <option value="">Choose a Field Agent</option>
                                                                    @if (!empty($vendors))
                                                                        <optgroup label="Vendors">
                                                                            @foreach ($vendors as $vendor)
                                                                                <option
                                                                                    {{ ($vendor->id == $order->vendor_id && \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR == $order->vendor_role) ? 'selected' : '' }}
                                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR }}"
                                                                                    value="{{ $vendor->id }}">
                                                                                    {{-- *******Company name add in place of name*********  --}}
                                                                                    @if( $vendor->company_name)
                                                                                    {{ $vendor->company_name }}
                                                                                    @else
                                                                                    {{ $vendor->name }}
                                                                                    @endif
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endif
                                                                    @if (!empty($staffUsers))
                                                                        <optgroup label="Staffs">
                                                                            @foreach($staffUsers as $staff)
                                                                                <option value="{{$staff->id}}"
                                                                                    {{$order->vendor_role == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF && $order->vendor_id == $staff->id ? 'selected' : ''}}
                                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                    {{isset($order->servee_info->servee_status_by) && $order->servee_info->servee_status_by == $staff->id ? 'selected' : ''}}>
                                                                                    {{$staff->name}}</option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endif
                                                                </select>
                                                            <td>
                                                                <textarea class="form-control notes" rows="5">{{ $order->notes }}</textarea>
                                                                <input type="hidden" name="job_id" class="job_id"
                                                                    value="{{ $order->job_id }}">
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps fee-summary">
                                <h6>Fee Summary ▾</h6>
                                <div class="wraps-inner ">
                                    <div class="btn-group d-flex justify-content-between align-items-end">
                                        <h5 class="mb-0">Vendor Fees</h5>
                                        <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                id="open-add-fees-form"
                                                onclick="openFeeForm(event, '{{ \App\Models\OrderFee::TYPE_VENDOR }}')">Add
                                                Vendor Fees</a></span>
                                    </div>

                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="vendor-table">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Description</th>
                                                            <th>Qty</th>
                                                            <th>Vendor</th>
                                                            <th>Commission</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $order_total = 0;
                                                        @endphp

                                                        @foreach ($order->order_fees->where('type', \App\Models\OrderFee::TYPE_VENDOR) as $key => $fee)
                                                            <tr>
                                                                <td class="fee_name">{{ $fee->service_info ? $fee->service_info->name : '' }}</td>
                                                                <td class="quantity">{{ $fee->quantity }}</td>
                                                                <td>{{ $fee->person_name }}</td>
                                                                <td class="text-right amount">
                                                                    <strong>${{ number_format($fee->amount * $fee->quantity, 2) }}</strong>
                                                                </td>
                                                                <td>
                                                                    <a href="#" data-id="{{ $fee->id }}"
                                                                        class="btn btn-sm btn-primary btn-sm editFeeBtn edit-fee-btn">
                                                                        <i class="bi bi-pencil"></i>
                                                                    </a>
                                                                    <a href="#!" data-id="{{ $fee->id }}" data-type="{{ \App\Models\OrderFee::TYPE_VENDOR }}"
                                                                        class="btn btn-sm btn-danger btn-sm delete-fee">
                                                                        <i class="ti-close"></i>
                                                                    </a>    
                                                                </td>
                                                            </tr>
                                                            @php
                                                                $order_total = ($order_total + $fee->amount * $fee->quantity);    
                                                            @endphp
                                                        @endforeach

                                                        <tr class="add-fee-wrapper-vendor d-none">
                                                            <td>
                                                                <select class="form-control" name="fee_name"
                                                                    id="add-vendor-fees-name">
                                                                    <option value="">Select Description</option>
                                                                    @foreach ($serviceFees as $key => $item)
                                                                        <option data-price="{{ $item->price }}"
                                                                            data-zip-required="{{ $item->zip_required }}"
                                                                            value="{{ $item->id }}">
                                                                            {{ $item->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control" id="add-vendor-fees-quantity" value="1"
                                                                    name="vendor_fee_quantity" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="vendor_fees_server" id="add-vendor-fees-server" disabled value="{{ !empty($order->server) ? $order->server->first_name . ' ' . $order->server->last_name : 'N/a' }}" />
                                                            </td>
                                                            <td>
                                                                <input type="text" class="form-control" name="vendor_fees_amount" id="add-vendor-fees-amount">
                                                            </td>
                                                            <td>
                                                                <button type="submit" href="#"
                                                                    class="btn btn-sm btn-success btn-sm editFeeBtn"
                                                                    id="add-vendor-fee-btn">
                                                                    <i class="bi bi-check2"></i>
                                                                </button>
                                                                <a href="#!"
                                                                    onclick="closeFeeForm('{{ \App\Models\OrderFee::TYPE_VENDOR }}')"
                                                                    class="btn btn-sm btn-danger btn-sm">
                                                                    <i class="ti-close"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot class="thead-light">
                                                        <tr>
                                                            <td><strong>Order Total</strong></td>
                                                            <td colspan="5" class="text-right order-total-vendor">
                                                                <strong>${{ number_format($order_total, 2) }}</strong>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($order->order->order_type != \App\Models\SubpoenaStatus::STATUS_COMPLETED)
                                        <div class="btn-group d-flex justify-content-between align-items-end">
                                            <h5 class="mb-0">Statutory Fees</h5>
                                            <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                    id="open-add-fees-form"
                                                    onclick="openFeeForm(event, '{{ \App\Models\OrderFee::TYPE_STATUTORY }}')">Add
                                                    Statutory Fees</a></span>
                                        </div>
                                    @endif
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="statutory-table">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Paid By</th>
                                                            <th>For</th>
                                                            <th>To</th>
                                                            <th>Check #</th>
                                                            <th>Amount</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $order_total = 0;
                                                        @endphp

                                                        @foreach ($order->order_fees->where('type', \App\Models\OrderFee::TYPE_STATUTORY) as $key => $fee)
                                                            <tr>
                                                                <td class="paid_by">{{ $fee->paid_by }}</td>
                                                                <td class="for">{{ $fee->for }}</td>
                                                                <td class="to">
                                                                    {{ $fee->to }}
                                                                    <span class='d-block mt-2'><strong>{{ $fee->person_name ? '-' . $fee->person_name : '' }}<strong></span>
                                                                </td>
                                                                <td class="check">{{ $fee->check }}</td>
                                                                <td class="text-right amount">
                                                                    <strong>${{ $fee->amount }}</strong>
                                                                </td>
                                                                <td>
                                                                    <a href="#" data-id="{{ $fee->id }}"
                                                                        class="btn btn-sm btn-primary btn-sm editFeeBtn edit-fee-btn">
                                                                        <i class="bi bi-pencil"></i>
                                                                    </a>
                                                                    <a href="#!" data-id="{{ $fee->id }}" data-type="{{ \App\Models\OrderFee::TYPE_STATUTORY }}"
                                                                        class="btn btn-sm btn-danger btn-sm delete-fee">
                                                                        <i class="ti-close"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                            @php
                                                                $order_total += $fee->amount;
                                                            @endphp
                                                        @endforeach

                                                        <tr class="add-fee-wrapper-statutory d-none">
                                                            <td>
                                                                <select class="form-control" name="statutory_paid_by"
                                                                    id="statutory_paid_by">
                                                                    <option value="">Select Paid By</option>
                                                                    <option value="Countrywide Process Advance Check">
                                                                        Countrywide Process Advance Check</option>
                                                                    <option value="Countrywide Process Credit Card">
                                                                        Countrywide Process Credit Card</option>
                                                                    <option value="Customer Check">Customer Check</option>
                                                                    <option value="Vendor check">Vendor Check</option>
                                                                    <option value="Affiliate Check">Affiliate Check
                                                                    </option>
                                                                    <option value="TBD" {{!empty($order->servee) && $order->servee->w_fee == 'Yes' ? 'selected' : ''}}>TBD
                                                                    </option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control" name="statutory_for"
                                                                    id="statutory_for">
                                                                    <option value="">Select For</option>
                                                                    <option value="Witness Fees">Witness Fees</option>
                                                                    <option value="Void">Void</option>
                                                                    <option value="Misc Fees"  {{!empty($order->servee) && $order->servee->w_fee == 'Yes' ? 'selected' : ''}}>Misc Fees</option>
                                                                    <option value="Filing Fee">Filing Fee</option>
                                                                    <option value="Court Fee">Court Fee</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control" name="statutory_to"
                                                                    id="statutory_to">
                                                                    <option value="">Select For</option>
                                                                    <option value="{{ $order->servee->p_t_serve }}">
                                                                        {{ $order->servee->p_t_serve }}</option>
                                                                </select>

                                                                <input type="text" name="statutory_person_name"
                                                                    id="statutory_person_name" class="form-control mt-2"
                                                                    placeholder="Name of the Person">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="statutory_check"
                                                                    id="statutory_check" class="form-control">
                                                            </td>
                                                            <td>
                                                                <input type="number" name="fee_amount_statutory"
                                                                    id="fee_amount_statutory" class="form-control" 
                                                                    value="{{!empty($order->servee) && $order->servee->w_fee == 'Yes' ? $order->servee->w_fee_amount : ''}}">
                                                            </td>
                                                            <td>
                                                                <button type="submit" href="#"
                                                                    class="btn btn-sm btn-success btn-sm editFeeBtn"
                                                                    id="add-fee-btn-statutory">
                                                                    <i class="bi bi-check2"></i>
                                                                </button>
                                                                <a href="#!"
                                                                    onclick="closeFeeForm('{{ \App\Models\OrderFee::TYPE_STATUTORY }}')"
                                                                    class="btn btn-sm btn-danger btn-sm">
                                                                    <i class="ti-close"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot class="thead-light">
                                                        <tr>
                                                            <td><strong>Order Total</strong></td>
                                                            <td colspan="5" class="text-right order-total-statutory">
                                                                <strong>${{ number_format($order_total, 2) }}</strong>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($order->order->order_type != \App\Models\SubpoenaStatus::STATUS_COMPLETED)
                                        <div class="btn-group d-flex justify-content-between align-items-end">
                                            <h5 class="mb-0">Service Fees</h5>
                                            <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                    id="open-add-fees-form"
                                                    onclick="openFeeForm(event, '{{ \App\Models\OrderFee::TYPE_SERVICE }}')">Add
                                                    Fees</a></span>
                                        </div>
                                    @endif
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="service-table">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Description</th>
                                                            <th>Quantity</th>
                                                            <th>Total</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $order_total = number_format($order->amount, 2);
                                                        @endphp
                                                        <tr>
                                                            <td>Service of Process, {{ $order->attempt_type }}</td>
                                                            <td>1</td>
                                                            <td class="text-right " id="default-price">
                                                                <strong>${{ number_format($order->amount, 2) }}</strong>
                                                            </td>
                                                            <td>
                                                                <a href="#"
                                                                    class="btn btn-sm btn-primary btn-sm editFeeBtn"
                                                                    id="edit-default-fee">
                                                                    <i class="bi bi-pencil"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        @foreach ($order->order_fees->where('type', \App\Models\OrderFee::TYPE_SERVICE) as $key => $fee)
                                                            <tr>
                                                                <td class="fee_name">{{ $fee->service_info->name }}</td>
                                                                <td class="quantity">{{ $fee->quantity }}</td>
                                                                <td class="text-right amount">
                                                                    <strong>${{ number_format($fee->amount * $fee->quantity, 2) }}</strong>
                                                                </td>
                                                                <td>
                                                                    <a href="#" data-id="{{ $fee->id }}"
                                                                        class="btn btn-sm btn-primary btn-sm editFeeBtn edit-fee-btn">
                                                                        <i class="bi bi-pencil"></i>
                                                                    </a>
                                                                    <a href="#!" data-id="{{ $fee->id }}" data-type="{{ \App\Models\OrderFee::TYPE_SERVICE }}"
                                                                        class="btn btn-sm btn-danger btn-sm delete-fee">
                                                                        <i class="ti-close"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                            @php
                                                                $order_total += $fee->amount * $fee->quantity;
                                                            @endphp
                                                        @endforeach

                                                        <tr class="add-fee-wrapper d-none">
                                                            <td>
                                                                <select class="form-control" name="fee_name"
                                                                    id="fee_name">
                                                                    <option value="">Select Service Fee</option>
                                                                    @foreach ($serviceFees as $key => $item)
                                                                        <option data-price="{{ $item->price }}"
                                                                            data-zip-required="{{ $item->zip_required }}"
                                                                            value="{{ $item->id }}">
                                                                            {{ $item->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                <input type="number" class="form-control mt-2 d-none" placeholder="Zip Code"
                                                                    name="fee_zip" id="fee_zip">
                                                            </td>
                                                            <td><input type="number" class="form-control" value="1"
                                                                    name="service_fee_quantity"
                                                                    id="service_fee_quantity" /></td>
                                                            <td>
                                                                <input type="number" name="fee_amount" id="fee_amount"
                                                                    class="form-control">
                                                            </td>
                                                            <td>
                                                                <button type="submit" href="#"
                                                                    class="btn btn-sm btn-success btn-sm editFeeBtn"
                                                                    id="add-fee-btn">
                                                                    <i class="bi bi-check2"></i>
                                                                </button>
                                                                <a href="#!"
                                                                    onclick="closeFeeForm('{{ \App\Models\OrderFee::TYPE_SERVICE }}')"
                                                                    class="btn btn-sm btn-danger btn-sm">
                                                                    <i class="ti-close"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot class="thead-light">
                                                        <tr>
                                                            <th><strong>Order Total</strong></th>
                                                            <td colspan="3" class="text-right order-total">
                                                                <strong>${{ number_format($order_total, 2) }}</strong>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th><strong>Grand Total</strong></th>
                                                            <td colspan="5" class="text-right grand-total">
                                                            <strong>${{ number_format($grandTotal, 2) }}</strong>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="btn-group d-flex flex-wrap align-items-center">
                                                <span><a href="javascript:void;"
                                                        class="btn btn-sm btn-secondary approve-fees">Approve</a></span>
                                                <span><a href="javascript:void;"
                                                        class="{{ $order->status == \App\Models\SubpoenaStatus::STATUS_COMPLETED ? 'disabled' : '' }} btn btn-sm btn-primary process-order">Approve
                                                        & Process</a></span>
                                                @if($order->status == \App\Models\SubpoenaStatus::STATUS_COMPLETED)
                                                <span><a target="_blank" href="/download-invoice/{{ $order->invoice_id }}" class="btn btn-sm btn-dark">Download Invoice</a>
                                                        </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="btn-group d-flex justify-content-between align-items-end mt-4">
                                        <h5 class="mb-0">Other Fees</h5>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Description</th>
                                                            <th>Amount</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Payment Processing Fee</td>
                                                            <td class="text-right">
                                                                <strong>${{ $order->processing_fee }}</strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6>Status Updates ▾</h6>
                                <div class="wraps-inner">
                                    <div class="btn-group d-flex flex-wrap align-items-center">
                                        <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                id="open-add-status-form-3" onclick="openStatusForm3(event)">Add Status
                                                Update</a></span>
                                        <p class="status-email-text"><strong>Email will be sent to: </strong>
                                            {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>
                                        <p class="request-status-text d-none"><strong>Message will be sent to: </strong>
                                            {{ 
                                                !empty($serverInfo) 
                                                ? $serverInfo->email . ', ' . 
                                                  (!empty($serverInfo->mobile_carriers) && isset($serverInfo->mobile_carriers->default_email) 
                                                    ? str_replace('{number}', $serverInfo->phone, $serverInfo->mobile_carriers->default_email) 
                                                    : '') . 
                                                  ', ' . env('ADMIN_ORDER_EMAIL_CWP')  
                                                : env('ADMIN_ORDER_EMAIL_CWP') 
                                            }}
                                        </p>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="add-status">
                                                    <form method="post" id="add-status-job-form-3">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th class="w220">Date/Time </th>
                                                                <th>Status</th>
                                                                <th>Address</th>
                                                                <th class="w100">Related Orders</th>
                                                                <th class="w50">Field Attempt</th>
                                                                <th class="w50">Internal Office Note</th>
                                                                <th class="w50">Email Note</th>
                                                                <th class="w100">Status By</th>
                                                                <th class="w100">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <input type="hidden" name="job_number" id="job_id"
                                                                value="{{ $order->job_id }}">
                                                            <input type="hidden" name="order_id" id="order_id"
                                                                value="{{ $order->order_id }}">
                                                            <input type="hidden" name="servee_id" id="servee_id"
                                                                value="{{ $order->servee_id }}">

                                                            <tr class="d-none" id="add-status-job-form-wrapper-3">
                                                                <td class="w150">
                                                                    <input name="date" required type='date'
                                                                        class="form-control" id='status-date-3' />
                                                                    <input name="time" required type='time'
                                                                        class="form-control mb-1" id='status-time-3' />
                                                                    <select class="form-control" required name="timezone" id="status-timezone-3">
                                                                            <option value="Eastern Standard Time">
                                                                                Eastern
                                                                                Standard Time</option>
                                                                            <option
                                                                                value="Central Standard Time">
                                                                                Central
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Mountain Standard Time">
                                                                                Mountain
                                                                                Standard Time</option>
                                                                            <option selected
                                                                                value="Pacific Standard Time">
                                                                                Pacific
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Alaskan Standard Time">
                                                                                Alaskan
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Hawaiian Standard Time">
                                                                                Hawaiian
                                                                                Standard Time</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type-3"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Received">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_RECEIVED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Dispatched">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_DISPATCHED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED)) > 0)
                                                                            @if ($order->order->order_type != \App\Models\order::TYPE_PROCESS_SERVING)
                                                                                <optgroup label="Completed">
                                                                                    @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED) as $status)
                                                                                        <option
                                                                                            value="{{ $status->id }}">
                                                                                            {{ $status->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </optgroup>
                                                                            @endif
                                                                        @endif
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED)) > 0)
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        <optgroup label="Closed">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CLOSED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Cancelled">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CANCELLED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    </select>

                                                                    <div class="mt-2 d-none" id="status-name-parent-3">
                                                                        <input type="text" name="status_name" id="status-name-3" class="form-control" />
                                                                    </div>

                                                                    <div id="child-status-parent-3" class="mt-2 d-none">
                                                                        <select name="child_status_id"
                                                                            id="child-status-type-3" class="form-control">

                                                                        </select>
                                                                    </div>
                                                                    <div class="mt-2 d-none" id="child-status-name-parent-3">
                                                                        <input type="text" name="child_status_name" id="child-status-name-3" class="form-control">
                                                                    </div>

                                                                    <div id="status-additional-info-3" class="mt-2 d-none">
                                                                        <input type="text"
                                                                            name="status_additional_info"
                                                                            id="status_additional_info-3"
                                                                            class="form-control" />
                                                                    </div>

                                                                </td>
                                                                <td>
                                                                    <select required name="address" id="address_status-3"
                                                                        class="form-control">
                                                                        <option value="">Select a Address</option>
                                                                        @if (!empty($order->servee->address))
                                                                            @foreach (json_decode($order->servee->address) as $key => $address)
                                                                                <option value="{{ $address }}">
                                                                                    {{ $address }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input name="related_orders"
                                                                        class="height-auto form-control"
                                                                        id='related_orders-3' placeholder="" />
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="field_attempt" id="field_attempt-3" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="note" id="internal_office_note-3" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="email_note" id="email_note-3" >
                                                                </td>
                                                                <td>
                                                                    <select required name="status_by" id="status_by-3"
                                                                        class="form-control">
                                                                        <option value="">Select a User</option>
                                                                        @if ($fieldAgents->isNotEmpty())
                                                                            <optgroup label="Vendors">
                                                                                @foreach ($fieldAgents as $key => $fieldAgent)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}"
                                                                                        value="{{ $fieldAgent->id }}">
                                                                                        {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        @if (!empty($staffUsers))
                                                                            <optgroup label="Staffs">
                                                                                @foreach ($staffUsers as $key => $staff)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                        value="{{ $staff->id }}">
                                                                                        {{ $staff->name }}</option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <input type="hidden" name="tab" value="{{\App\Models\Document::SERVICE_DISPATCH}}">
                                                                <td>
                                                                    <button type="submit" href="#"
                                                                        class="btn btn-sm btn-success btn-sm editBtn"
                                                                        id="add-status-btn-3">
                                                                        <i class="bi bi-check2"></i>
                                                                    </button>
                                                                    <a href="#" onclick="closeStatusForm3(event)"
                                                                        class="btn btn-sm btn-danger btn-sm">
                                                                        <i class="ti-close"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>

                                                            @if (!empty($order->all_status))
                                                                @foreach ($order->all_status as $key => $status)
                                                                    @php
                                                                        $childStatus = isset(
                                                                            $status->subpoena_child_status->name,
                                                                        )
                                                                            ? $status->subpoena_child_status->name
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status->additional_info
                                                                        )
                                                                            ? ' - ' . $status->additional_info
                                                                            : '';

                                                                        $serveeInfo = !empty($order->servee_info)
                                                                            ? $order->servee_info
                                                                            : [];
                                                                        $completedInfo = !empty($order->completed_info)
                                                                            ? $order->completed_info
                                                                            : [];
                                                                        $orderServeeInfo = json_decode($status->servee_info);
                                                                    @endphp
                                                                    <tr class="status-type-row-1" id="row-edit3-{{$status->id}}">
                                                                        <td class="status-type-date-1">
                                                                            {!! $status->date !!}
                                                                            <br>
                                                                            {!! \Carbon\Carbon::createFromFormat('H:i:s', $status->time)->format('h:i A') !!}
                                                                        </td>
                                                                        <td class="d-none status-type-date-timezone-1">{{$status->timezone}}</td>
                                                                        <td class="status-type-name-1">
                                                                            {!! ($status->status_name != '' ?  $status->status_name : $status->subpoena_status->name) . $additionalInfo . '<br>' . ($status->child_status_name ? $status->child_status_name : $childStatus) !!}<br>
                                                                            @if (!empty($serveeInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_EXECUTED)
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                    {{ !empty($serveeInfo->servee_title) ? $serveeInfo->servee_title : 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_person_served))
                                                                                    <strong>Person Served:</strong>
                                                                                    {{ $serveeInfo->servee_person_served ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                    {{ $serveeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                    {{ $serveeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                    {{ $serveeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                    {{ $serveeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                    {{ $serveeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_hair))
                                                                                    <strong>Hair:</strong>
                                                                                    {{ $serveeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_other))
                                                                                    <strong>Other Info:</strong>
                                                                                    {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($serveeInfo->servee_image)]) }}">
                                                                                            {!! $serveeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $serveeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $serveeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @elseif(!empty($completedInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                @if ($completedInfo->payment_status == 'witness_public_entity')
                                                                                    <strong>Were tendered to the witness's
                                                                                        public entity employer as required
                                                                                        by
                                                                                        Goverment Code section
                                                                                        68097.2:</strong>
                                                                                    {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                    <strong>The amount tendered
                                                                                        was:</strong>
                                                                                    {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @elseif($status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_PENDING)
                                                                                @if (isset($orderServeeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_title))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                        {{ $orderServeeInfo->servee_title ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_agent))
                                                                                    <strong>Registered Agent:</strong>
                                                                                        {{ $orderServeeInfo->servee_agent ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                        {{ $orderServeeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                        {{ $orderServeeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                        {{ $orderServeeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                        {{ $orderServeeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_hair))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($orderServeeInfo->servee_image)]) }}">
                                                                                            {!! $orderServeeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_other))
                                                                                    <strong>Other:</strong>
                                                                                        {{ $orderServeeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td class="status-type-address-1">
                                                                            {{ $status->address }}
                                                                        </td>
                                                                        <td class="status-type-related_orders-1">
                                                                            @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td class="status-type-field_attempt-1">
                                                                            <input type="checkbox" disabled {{ $status->field_attempt ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-note-1">
                                                                            <input type="checkbox" disabled {{ $status->note ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-email_note-1">
                                                                            <input type="checkbox" disabled {{ $status->email_note ? 'checked' : '' }}>
                                                                        </td>

                                                                        <td class="status-type-related_status_by_name-1">
                                                                            @if (!empty($status->status_by_type))
                                                                                @if ($status->status_by_type == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF)
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @else
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            <div class="status-type-close-1">
                                                                                <a href="#!"
                                                                                    data-id="{{ $status->id }}"
                                                                                    class="delete-status btn btn-sm btn-danger">Delete</a>
                                                                            </div>
                                                                            <div class="status-type-submit-1">
                                                                                <button type="submit"
                                                                                    class="btn btn-sm btn-success btn-sm status-type-edit-1" data-tab="{{\App\Models\Document::SERVICE_DISPATCH}}">
                                                                                    Edit
                                                                                </button>
                                                                            </div>
                                                                            <button type="submit"
                                                                                class="btn btn-sm btn-primary btn-sm show-comment" onclick="showComment({{$status->additional_comments}})">
                                                                                View
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </form>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane {{ $activeTab == 'deliverables' ? 'active' : 'fade' }}" id="menu3">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open wraps-box">
                                    <div class="row justify-content-between">
                                        <div class="col-md-12">
                                            <form class="" action="{{ route('subpoena_update_dispatch_details') }}" method="POST" id="dispatch_details5">
                                                @csrf
                                                <div class="row align-items-center">
                                                    <div class="col-md-2">
                                                        <div class="form-group ">
                                                            <label>Party to Serve:</label> 
                                                            <input type="text" class="form-control servee_name" name="servee_name" value="{{ $order->servee->p_t_serve}}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group capacity-box">
                                                            <label for="exampleFormControlSelect1">Capacity</label>
                                                            <select class="form-control capacity" name="capacity" id="exampleFormControlSelect5" disabled>
                                                                <option value='Association or Partnership' {{ ($order->servee->role == 'Association or Partnership') ? 'selected' : ''}}>Association or Partnership</option>
                                                                <option value='Authorized Person' {{ ($order->servee->role == 'Authorized Person') ? 'selected' : ''}}>Authorized Person</option>
                                                                <option value='Business Organization, Form Unknown' {{ ($order->servee->role == 'Business Organization, Form Unknown') ? 'selected' : ''}}>Business Organization, Form Unknown</option>
                                                                <option value='Corporation' {{ ($order->servee->role == 'Corporation') ? 'selected' : ''}}>Corporation</option>
                                                                <option value='Defunct Corporation' {{ ($order->servee->role == 'Defunct Corporation') ? 'selected' : ''}}>Defunct Corporation</option>
                                                                <option value='Estate' {{ ($order->servee->role == 'Estate') ? 'selected' : ''}}>Estate</option>
                                                                <option value='Fictitious' {{ ($order->servee->role == 'Fictitious') ? 'selected' : ''}}>Fictitious</option>
                                                                <option value='Individual' {{ ($order->servee->role == 'Individual') ? 'selected' : ''}}>Individual</option>
                                                                <option value='Joint Stock Company/Association' {{ ($order->servee->role == 'Joint Stock Company/Association') ? 'selected' : ''}}>Joint Stock Company/Association</option>
                                                                <option value='Minor' {{ ($order->servee->role == 'Minor') ? 'selected' : ''}}>Minor</option>
                                                                <option value='Occupant Prejudgment Claim' {{ ($order->servee->role == 'Occupant Prejudgment Claim') ? 'selected' : ''}}>Occupant Prejudgment Claim</option>
                                                                <option value='Public Entity' {{ ($order->servee->role == 'Public Entity') ? 'selected' : ''}}>Public Entity</option>
                                                                <option value='Sole Proprietorship' {{ ($order->servee->role == 'Sole Proprietorship') ? 'selected' : ''}}>Sole Proprietorship</option>
                                                                <option value='Trust' {{ ($order->servee->role == 'Trust') ? 'selected' : ''}}>Trust</option>
                                                            </select>
                                                        </div>  
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group office-box">
                                                            <label for="exampleFormControlSelect1">Office</label>
                                                            <select class="form-control office_id" name="office_id" id="exampleFormControlSelect5" disabled>
                                                                <option value="">Select Office</option>
                                                                @foreach ($offices as $office)                                                                    
                                                                    <option value="{{ $office->id }}" {{ ($order->office_id == $office->id) ? 'selected' : ''}}>{{ $office->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>  
                                                    </div> 
                                                    <div class="col-md-3">
                                                        <div class="form-group office-box">
                                                            <label for="operator_id">Operator</label>
                                                            <select class="form-control office_id" name="operator_id" id="operator_id5" disabled>
                                                                <option value="" selected disabled>Select Operator</option>
                                                                @foreach($staffUsers as $staff)
                                                                    <option value="{{$staff->id}}" {{$order->operator_id == $staff->id ? 'selected' : ''}}>{{$staff->name}}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>  
                                                    </div> 
                                                    <div class="col-md-2 text-right">
                                                        <button class="edit-icon edit_button5"><i class="bi bi-pencil-square"></i></button>
                                                        <button class="edit-icon save_button5 d-none"><i class="bi bi-save"></i></button>
                                                    </div>
                                                    <input type="hidden" name="tab" value="serviceDispatch">
                                                </div>
                                            </form> 
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                           
                                            @php
                                                $string = $order->attempt_type;
                                                $wordToRemove = 'Service';
                                                $result = str_replace($wordToRemove, '', $string);
                                                // Sample time
                                                $time = $order->attempt_time;

                                                // Convert the time to a timestamp
                                                $timestamp = strtotime($time);

                                                // Format the time to "h:i A" format
                                                $formattedTime = date('h:i A', $timestamp);

                                                // Add periods to "AM" or "PM"
                                                $formattedTime = str_replace('AM', 'A.M.', $formattedTime);
                                                $formattedTime = str_replace('PM', 'P.M.', $formattedTime);

                                                if ($order->hold_until) {
                                                    $dateString = $order->hold_until;
                                                } else {
                                                    $dateString = '';
                                                }

                                                // Convert to a Unix timestamp
                                                $timestamp = strtotime($dateString);

                                                // Format the timestamp to the 'datetime-local' format
                                                $datetimeLocalValue = !empty($dateString) ? date('Y-m-d\TH:i', $timestamp) : '';
                                            @endphp
                                            <div class="boxBody">
                                                <strong>Order Details:</strong>
                                                <p><strong>Service Level:</strong> {{ $result }}</p>
                                                <p><strong>Status By:</strong> {{ \Carbon\Carbon::parse($order->attempt_date)->format('m-d-Y') }}
                                                    {{ $formattedTime }}</p>
                                                <input type='hidden' class="form-control"
                                                    placeholder="Choose your date & time" id="status_by_date"
                                                    value="{{ $datetimeLocalValue }}" />
                                                <input type='hidden' class="form-control" id="order_job_status_id"
                                                    value="{{ $order->id }}" />
                                                <p><strong>Hold Until:</strong> <input type='datetime-local'
                                                        class="form-control" placeholder="Choose your date & time"
                                                        id="hold_until" value="{{ $datetimeLocalValue }}" /></p>
                                                <p><strong>Hrg/Depo:</strong> <input type='datetime-local'
                                                        class="form-control" id='hrg_depo'
                                                        value="{{ $datetimeString }}" />
                                                </p>
                                                <p><strong>Dept/Div:</strong>
                                                    <input type='text' class="form-control order_dept" id='dept_div5'
                                                        value="{{ $order->dept_div }}" />
                                                    <input type="button" class="btn btn-primary btn-sm" id="dept_div_save5"
                                                        value="Save">
                                                </p>
                                            </div>
                                        </div>

                                        @php

                                            $orderJobSettings = $order->orderJobSettings;
                                            $file_proof_checked = '';
                                            $notarize_checked = '';
                                            $original_checked = '';
                                            if (isset($orderJobSettings)) {
                                                foreach ($orderJobSettings as $data) {
                                                    if ($data->keys == 'file_proof' && $data->value == '1') {
                                                        $file_proof_checked = 'checked';
                                                    }
                                                    if ($data->keys == 'notarize' && $data->value == '1') {
                                                        $notarize_checked = 'checked';
                                                    }
                                                    if ($data->keys == 'original' && $data->value == '1') {
                                                        $original_checked = 'checked';
                                                    }
                                                }
                                            }

                                        @endphp

                                        <div class="col-md-4">
                                            <div class="boxBody">
                                                <strong>Proofs:</strong>
                                                <p><strong>Settings:</strong></p>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input file_proof"
                                                                    value="file_proof" {{ $file_proof_checked }}>File Proof
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input notarize"
                                                                    value="notarize" {{ $notarize_checked }}>Notarize
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" class="form-check-input original"
                                                                    value="original" {{ $original_checked }}>Original
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox"
                                                                    class="form-check-input overrideHeaderCheckbox"
                                                                    name="overrideHeader" value="">Override Header
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p><strong>Type: </strong><span
                                                        class="proof_type">{{ !empty($order->proofType->name) ? $order->proofType->name : 'N/A' }}</span>
                                                </p>
                                                <p><strong>Header:</strong> <span class="order_job_address">
                                                        {{ $order->orderAttorneyAddress->name . ', ' . $order->orderAttorneyAddress->b_id }}<br>
                                                        {{ $order->orderAttorneyAddress->firm_name }}<br>
                                                        {{ $order->orderAttorneyAddress->address }}<br>
                                                        {{ $order->orderAttorneyAddress->city }},
                                                        {{ $order->orderAttorneyAddress->state_details->code }},
                                                        {{ $order->orderAttorneyAddress->zip }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Locations ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>&nbsp;</th>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                            <th>Field Agent</th>
                                                            <th>Notes to Field Agent</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td>Residence</td>
                                                            <td>{{ implode(', ', array_filter([
                                                                        $order->address ?? '',
                                                                        $order->unit ?? '',
                                                                        $order->state_details->code ?? '',
                                                                        $order->city ?? '',
                                                                        $order->zip_code ?? ''
                                                                    ])) 
                                                                }}
                                                            </td>
                                                            <td>{{ $order->attempt_type }}</td>
                                                            <td>
                                                                <select class="form-control" name="server_id"
                                                                    id="server_id">
                                                                    <option value="">Choose a Field Agent</option>
                                                                    @if (!empty($vendors))
                                                                        <optgroup label="Vendors">
                                                                            @foreach ($vendors as $vendor)
                                                                                <option
                                                                                    {{ ($vendor->id == $order->vendor_id && \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR == $order->vendor_role) ? 'selected' : '' }}
                                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_VENDOR }}"
                                                                                    value="{{ $vendor->id }}">
                                                                                    {{-- *******Company name add in place of name*********  --}}
                                                                                    @if( $vendor->company_name)
                                                                                    {{ $vendor->company_name }}
                                                                                    @else
                                                                                    {{ $vendor->name }}
                                                                                    @endif
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endif
                                                                    @if (!empty($staffUsers))
                                                                        <optgroup label="Staffs">
                                                                            @foreach($staffUsers as $staff)
                                                                                <option value="{{$staff->id}}"
                                                                                    {{$order->vendor_role == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF && $order->vendor_id == $staff->id ? 'selected' : ''}}
                                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                    {{isset($order->servee_info->servee_status_by) && $order->servee_info->servee_status_by == $staff->id ? 'selected' : ''}}>
                                                                                    {{$staff->name}}</option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endif
                                                                </select>
                                                            <td>
                                                                <textarea class="form-control notes" rows="5">{{ $order->notes }}</textarea>
                                                                <input type="hidden" name="job_id" class="job_id"
                                                                    value="{{ $order->job_id }}">
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Serve Information ▾</h6>
                                <div class="wraps-inner">
                                    <form action="#!" id="serveInformationForm" method="post">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-12 d-flex justify-content-end">
                                                <a href="#!" id="edit-serve-information"><i
                                                        class="bi bi-pencil"></i></a>   
                                                <a href="#!" class="ml-2 d-none" id="save-serve-information"><i class="bi bi-check-circle"></i></a>
                                                <a href="#!" class="ml-2 d-none" id="close-serve-information"><i class="bi bi-x-circle"></i></a>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="heads order-detail-serve-information" >
                                                    <label for="form-select" class="form-label">Manner of Service:</label>
                                                    <select disabled class="form-select" name="manner_of_service"
                                                        aria-label="Default select example">
                                                        @foreach ($mannerOfServices as $key => $manner)
                                                            @if(!empty($order->serve_id))
                                                                <option value="{{ $manner->id }}" {{$order->serve_id == $manner->id ? 'selected' : ''}}>{{ $manner->name }}
                                                                </option>
                                                            @else
                                                                <option value="{{ $manner->id }}" {{$executedStatusData && $executedStatusData->execution_type == $manner->slug ? 'selected' : ''}}>{{ $manner->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
    
                                            </div>
    
                                            <div class="col-md-4">
                                                <div class="heads order-detail-serve-information">
                                                    <label for="form-select" class="form-label">Person Served:</label>
                                                    <input disabled name="person_served" type="text" class="form-control"
                                                        value="{{ $order->servee_info->servee_person_served ?? $order->servee->p_t_serve ?? '' }}"
                                                        placeholder="Person Served">
                                                </div>
    
                                            </div>
    
                                            <div class="col-md-4">
                                                <div class="heads order-detail-serve-information">
                                                    <label for="form-select" class="form-label">Title or Relationship:</label>
                                                    <input disabled name="title_relationship" type="text" class="form-control"
                                                        value="{{ !empty($order->servee_info->servee_title) ? $order->servee_info->servee_title : '' }}"
                                                        placeholder="Title or Relationship">
                                                </div>
    
                                            </div>
                                            <div class="col-md-4">
                                                <div class="heads order-detail-serve-information">
                                                    <label for="form-select" class="form-label">Registered Agent:</label>
                                                    <input disabled type="text" name="registered_agent" class="form-control"
                                                        value="{{ !empty($order->servee_info->servee_agent) ? $order->servee_info->servee_agent : $order->servee->agent }}"
                                                        placeholder="Registered Agent">
                                                </div>
    
                                            </div>
    
                                            <div class="col-md-4">
                                                <div class="heads order-detail-serve-information">
                                                    <label for="form-select" class="form-label">Mailed on (date):</label>
                                                    <input disabled type="date" name="mailed_on"
                                                        value="{{ !empty($order->servee_info->servee_mailing_date) ? $order->servee_info->servee_mailing_date : '' }}">
                                                </div>
    
    
                                            </div>
                                            <div class="col-md-4">
                                                <div class="heads order-detail-serve-information">
                                                    <label for="form-select" class="form-label">From (city):</label>
                                                    <input disabled type="text" name="city" class="form-control"
                                                        value="{{ !empty($order->servee_info->servee_mailing_city) ? $order->servee_info->servee_mailing_city : '' }}">
                                                </div>
    
                                            </div>
                                            @php 
                                                $to_address = !empty($order->servee_info->servee_address) 
                                                        ? $order->servee_info->servee_address 
                                                        : '';  
                                            @endphp
                                            <div class="col-md-4">
                                                <div class="heads order-detail-serve-information">
                                                    <label for="form-select" class="form-label">Mailed To (address):</label>
                                                    <input disabled type="text" class="form-control" name="address"
                                                        value="{{$to_address}}">
                                                </div>
    
                                            </div>
    
                                            <div class="col-md-4">
                                                <div class="heads order-detail-serve-information">
                                                    <label for="form-select" class="form-label">By:</label>
                                                    <select disabled class="form-select" aria-label="Default select example" name="status_by" id="status-by-serve-information">
                                                        <option value="" data-type="" {{!isset($order->servee_info->servee_status_by) ? 'selected' : ''}}>Select User</option>
                                                        @if (!empty($fieldAgents))
                                                            @foreach ($fieldAgents as $key => $fieldAgent)
                                                                <option
                                                                    data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}"
                                                                    value="{{ $fieldAgent->id }}"
                                                                    {{isset($order->servee_info->servee_status_by) && isset($order->servee_info->servee_status_by_type) && $order->servee_info->servee_status_by == $fieldAgent->id && $order->servee_info->servee_status_by_type ==  \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER ? 'selected' : ''}}>
                                                                    {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                        @foreach ($staffUsers as $key => $staff)
                                                            <option
                                                                data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                value="{{ $staff->id }}"
                                                                {{isset($order->servee_info->servee_status_by) && isset($order->servee_info->servee_status_by_type) && $order->servee_info->servee_status_by == $staff->id && $order->servee_info->servee_status_by_type ==  \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF ? 'selected' : ''}}>
                                                                {{ $staff->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
    
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <hr class="second-heads">
                                            </div>
    
                                            <div class="col-md-3">
                                                <div class="heads">
                                                    <label for="form-select" class="form-label">Age:</label>
                                                    <input disabled type="number" name="age" class="form-control"
                                                        placeholder="0"
                                                        value="{{ !empty($order->servee_info->servee_age) ? $order->servee_info->servee_age : '' }}">
                                                </div>
    
                                            </div>
                                            <div class="col-md-3">
                                                <div class="heads" >
                                                    <label for="form-select" class="form-label">Race:</label>
                                                    <select disabled name="servee_race" required class="form-control" id="race">
                                                        <option value="">Select Race</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'White' ? 'selected' : '' }}
                                                            value="White">White</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'Latin' ? 'selected' : '' }}
                                                            value="Latin">Latin
                                                        </option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'Black' ? 'selected' : '' }}
                                                            value="Black">Black
                                                        </option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'Asian' ? 'selected' : '' }}
                                                            value="Asian">Asian</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'Middle Eastern' ? 'selected' : '' }}
                                                            value="Middle Eastern">Middle Eastern
                                                        </option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'Native American' ? 'selected' : '' }}
                                                            value="Native American">Native American</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'Pacific Islander' ? 'selected' : '' }}
                                                            value="Pacific Islander">Pacific Islander
                                                        </option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'South Asian' ? 'selected' : '' }}
                                                            value="South Asian">South Asian
                                                        </option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'Biracial' ? 'selected' : '' }}
                                                            value="Biracial">Biracial
                                                        </option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_race) && $order->servee_info->servee_race == 'Other (unclear)' ? 'selected' : '' }}
                                                            value="Other (unclear)">Other (unclear)
                                                        </option>
                                                    </select>
                                                </div>
    
                                            </div>
                                            <div class="col-md-3">
                                                <div class="heads">
                                                    <label for="form-select" class="form-label">Gender:</label>
                                                    <select disabled class="form-select" name="gender">
                                                        <option value="">Select One</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_gender) && $order->servee_info->servee_gender == 'male' ? 'selected' : '' }}
                                                            value="male">Male</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_gender) && $order->servee_info->servee_gender == 'female' ? 'selected' : '' }}
                                                            value="female">Female</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_gender) && $order->servee_info->servee_gender == 'unknown' ? 'selected' : '' }}
                                                            value="unknown">Unknown</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="heads">
                                                    <label for="form-select" class="form-label">Height:</label>
                                                    <input disabled type="text" name="height" class="form-control"
                                                        placeholder="Height"
                                                        value="{{ !empty($order->servee_info->servee_height) ? $order->servee_info->servee_height : '' }}">
                                                </div>
    
                                            </div>
                                            <div class="col-md-3">
                                                <div class="heads" >
                                                    <label for="form-select" class="form-label">Weight:</label>
                                                    <input disabled type="text" name="weight" class="form-control"
                                                        placeholder="Weight"
                                                        value="{{ !empty($order->servee_info->servee_weight) ? $order->servee_info->servee_weight : '' }}">
                                                </div>
    
                                            </div>
                                            <div class="col-md-3">
                                                <div class="heads">
                                                    <label for="form-select" class="form-label">Hair:</label>
                                                    <select disabled name="servee_hair" required class="form-control">
                                                        <option value="">Select Hair Color</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'black' ? 'selected' : '' }}
                                                            value="black">Black</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'brown' ? 'selected' : '' }}
                                                            value="brown">Brown</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'blonde' ? 'selected' : '' }}
                                                            value="blonde">Blonde</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'gray' ? 'selected' : '' }}
                                                            value="gray">Gray</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'red' ? 'selected' : '' }}
                                                            value="red">Red</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'anburn' ? 'selected' : '' }}
                                                            value="anburn">Anburn</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'painted' ? 'selected' : '' }}
                                                            value="painted">Painted</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'salt_pepper' ? 'selected' : '' }}
                                                            value="salt_pepper">Salt & Pepper</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'white' ? 'selected' : '' }}
                                                            value="white">White</option>
                                                        <option
                                                            {{ !empty($order->servee_info->servee_hair) && $order->servee_info->servee_hair == 'bald' ? 'selected' : '' }}
                                                            value="bald">Bald</option>
                                                    </select>
                                                </div>
    
                                            </div>
                                            <div class="col-md-6">
                                                <div class="heads ">
                                                    <label for="form-select"
                                                        class="form-label mr-2">Additional Information:</label>
                                                    <textarea disabled class="form-control" name="other" placeholder="Other"> {{ !empty($order->servee_info->servee_other) ? $order->servee_info->servee_other : '' }} </textarea>
                                                </div>
    
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Deliverables ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="GFG">
                                                    @php
                                                        $sortedInformations = $order->posInformations;
                                                    @endphp
                                                    <thead class="thead-light">
                                                        <tr>
                                                            @if (!$sortedInformations->isEmpty())
                                                            <th>
                                                                <input type="checkbox" id="select-all-pos-informations-checkbox">
                                                            </th>
                                                            @endif
                                                            <th>Proof</th>
                                                            <th>Manner of Service</th>
                                                            <th>File Name</th>
                                                            <th>Served By</th>
                                                            <th>Status</th>
                                                            <th>Document</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="draggable-rows">
                                                    @if ($sortedInformations->isEmpty())
                                                        <tr class="information_data">
                                                            <td colspan="8" class="text-center"> No data available </td>
                                                        </tr>                                                        
                                                    @else
                                                        @foreach ($sortedInformations as $k => $information)
                                                            <tr class="information_data" data-id="{{ $information->id }}">
                                                                <td>
                                                                    <input type="checkbox" class="information-checkbox"
                                                                        name="selected_informations[]" 
                                                                        value="{{ $information->id }}" 
                                                                        id="information_{{ $k }}">
                                                                </td>
                                                                <td>{{ $information->pos_name }}</td>
                                                                <td>{{ $information->services ? $information->services->name : '' }}</td>
                                                                <td>{{ $information->documents->document }}</td>
                                                                <td>{{ $information->user_details->name }}</td>
                                                                <td>
                                                                    {{ ($information->status == 0) ? 'Not Signed' : 'Signed' }}
                                                                </td>
                                                                <td>
                                                                    <a target="_blank" href="{{ route('awsTemporaryImageUrl', ['name' => base64_encode($information->documents->document)]) }}">View/Print</a>
                                                                    <a href="javascript:void(0)" onclick="uploadPosSignature({{$information->id}})" class="{{ (empty($settings) || $settings->value == 0 || $information->status == 1) ? 'd-none' : ''}}">Sign</a>
                                                                    <a href="javascript:void(0)" onclick="uploadPos({{$information->id}})">Upload</a>
                                                                </td>
                                                                <td>
                                                                    <a href="javascript:void(0)" onclick="removePosInformation({{$information->id}})" class="btn btn-sm btn-danger btn-sm"><i class="ti-close"></i></a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                        
                                                    @endif
                                                    </tbody>
                                                </table>
                                                
                                            </div>
                                        </div>
                                    </div>
                                        <!-- Button to open modal -->
                                        <div class="mt-3">
                                            <button class="btn btn-primary {{ $order->serve_information_filled == 0 ? 'custom-readonly disabled' : ''}}" data-toggle="modal" data-target="#servingFormLargeModal">
                                                New
                                            </button>
                                            <button class="btn btn-primary {{ $order->serve_information_filled == 0 ? 'custom-readonly disabled' : ''}}" id="generate-new-proofs">
                                                Generate New Proofs
                                            </button>
                                            <button class="btn btn-primary recreate_deliverables custom-readonly disabled">
                                                Combine Proofs
                                            </button>
                                            <button class="btn btn-danger delete_proofs custom-readonly disabled">
                                                Delete Proofs
                                            </button>
                                        </div>
                                    <div class="row mt-3">
                                        <div class="col-md-5">
                                            <select class="form-control form-control-sm" id="email_subject">
                                                <option value="Proof of Service" selected>Proof of Service</option>
                                                <option value="Affidavit of Service">Affidavit of Service</option>
                                                <option value="Declaration of Non-Service">Declaration of Non-Service</option>
                                                <option value="Declaration">Declaration</option>
                                            </select>
                                        </div>
                                        @php  
                                            $base64EncodedName = base64_encode($order->deliver_document); 
                                        @endphp
                                        <div class="col-md-3 deliver-document-link">
                                            <a href="{{route('getS3File', [$base64EncodedName])}}" target="_blank">{{$order->deliver_document}}</a>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-primary float-right only-email">
                                                Email Only
                                            </button>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-primary email-and-close {{ ($order->status == 'completed') ? 'custom-readonly disabled' : ''}} ">
                                                Email and Close
                                            </button>
                                        </div>
                                    </div>   
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Status Updates ▾</h6>
                                <div class="wraps-inner">
                                    <div class="btn-group d-flex flex-wrap align-items-center">
                                        <span><a href="javascript:void;" class="btn btn-sm btn-dark addBtn"
                                                id="open-add-status-form-4" onclick="openStatusForm4(event)">Add Status
                                                Update</a></span>
                                        <p class="status-email-text"><strong>Email will be sent to: </strong>
                                            {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>
                                        <p class="request-status-text d-none"><strong>Message will be sent to: </strong>
                                            {{ 
                                                !empty($serverInfo) 
                                                ? $serverInfo->email . ', ' . 
                                                  (!empty($serverInfo->mobile_carriers) && isset($serverInfo->mobile_carriers->default_email) 
                                                    ? str_replace('{number}', $serverInfo->phone, $serverInfo->mobile_carriers->default_email) 
                                                    : '') . 
                                                  ', ' . env('ADMIN_ORDER_EMAIL_CWP')  
                                                : env('ADMIN_ORDER_EMAIL_CWP') 
                                            }}
                                        </p>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="add-status">
                                                    <form method="post" id="add-status-job-form-4">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th class="w220">Date/Time </th>
                                                                <th>Status</th>
                                                                <th>Address</th>
                                                                <th class="w100">Related Orders</th>
                                                                <th class="w50">Field Attempt</th>
                                                                <th class="w50">Internal Office Note</th>
                                                                <th class="w50">Email Note</th>
                                                                <th class="w100">Status By</th>
                                                                <th class="w100">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <input type="hidden" name="job_number" id="job_id"
                                                                value="{{ $order->job_id }}">
                                                            <input type="hidden" name="order_id" id="order_id"
                                                                value="{{ $order->order_id }}">
                                                            <input type="hidden" name="servee_id" id="servee_id"
                                                                value="{{ $order->servee_id }}">

                                                            <tr class="d-none" id="add-status-job-form-wrapper-4">
                                                                <td class="w150">
                                                                    <input name="date" required type='date'
                                                                        class="form-control" id='status-date-4' />
                                                                    <input name="time" required type='time'
                                                                        class="form-control mb-1" id='status-time-4' />
                                                                    <select class="form-control" required name="timezone" id="status-timezone-4">
                                                                            <option value="Eastern Standard Time">
                                                                                Eastern
                                                                                Standard Time</option>
                                                                            <option
                                                                                value="Central Standard Time">
                                                                                Central
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Mountain Standard Time">
                                                                                Mountain
                                                                                Standard Time</option>
                                                                            <option selected
                                                                                value="Pacific Standard Time">
                                                                                Pacific
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Alaskan Standard Time">
                                                                                Alaskan
                                                                                Standard Time</option>
                                                                            <option 
                                                                                value="Hawaiian Standard Time">
                                                                                Hawaiian
                                                                                Standard Time</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type-4"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Received">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_RECEIVED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Dispatched">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_DISPATCHED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED)) > 0)
                                                                            @if ($order->order->order_type != \App\Models\order::TYPE_PROCESS_SERVING)
                                                                                <optgroup label="Completed">
                                                                                    @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED) as $status)
                                                                                        <option
                                                                                            value="{{ $status->id }}">
                                                                                            {{ $status->name }}
                                                                                        </option>
                                                                                    @endforeach
                                                                                </optgroup>
                                                                            @endif
                                                                        @endif
                                                                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED)) > 0)
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        <optgroup label="Closed">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CLOSED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Cancelled">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CANCELLED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    </select>

                                                                    <div class="mt-2 d-none" id="status-name-parent-4">
                                                                        <input type="text" name="status_name" id="status-name-4" class="form-control" />
                                                                    </div>

                                                                    <div id="child-status-parent-4" class="mt-2 d-none">
                                                                        <select name="child_status_id"
                                                                            id="child-status-type-4" class="form-control">

                                                                        </select>
                                                                    </div>
                                                                    <div class="mt-2 d-none" id="child-status-name-parent-4">
                                                                        <input type="text" name="child_status_name" id="child-status-name-4" class="form-control">
                                                                    </div>

                                                                    <div id="status-additional-info-4" class="mt-2 d-none">
                                                                        <input type="text"
                                                                            name="status_additional_info"
                                                                            id="status_additional_info-4"
                                                                            class="form-control" />
                                                                    </div>

                                                                </td>
                                                                <td>
                                                                    <select required name="address" id="address_status-4"
                                                                        class="form-control">
                                                                        <option value="">Select a Address</option>
                                                                        @if (!empty($order->servee->address))
                                                                            @foreach (json_decode($order->servee->address) as $key => $address)
                                                                                <option value="{{ $address }}">
                                                                                    {{ $address }}
                                                                                </option>
                                                                            @endforeach
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input name="related_orders"
                                                                        class="height-auto form-control"
                                                                        id='related_orders-4' placeholder="" />
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="field_attempt" id="field_attempt-4" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="note" id="internal_office_note-4" >
                                                                </td>
                                                                <td>
                                                                    <input type="checkbox" name="email_note" id="email_note-4" >
                                                                </td>
                                                                <td>
                                                                    <select required name="status_by" id="status_by-4"
                                                                        class="form-control">
                                                                        <option value="">Select a User</option>
                                                                        @if ($fieldAgents->isNotEmpty())
                                                                            <optgroup label="Vendors">
                                                                                @foreach ($fieldAgents as $key => $fieldAgent)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}"
                                                                                        value="{{ $fieldAgent->id }}">
                                                                                        {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        @if (!empty($staffUsers))
                                                                            <optgroup label="Staffs">
                                                                                @foreach ($staffUsers as $key => $staff)
                                                                                    <option
                                                                                        data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                                                                        value="{{ $staff->id }}">
                                                                                        {{ $staff->name }}</option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                    </select>
                                                                </td>
                                                                <input type="hidden" name="tab" value="{{\App\Models\Document::SERVICE_DISPATCH}}">
                                                                <td>
                                                                    <button type="submit" href="#"
                                                                        class="btn btn-sm btn-success btn-sm editBtn"
                                                                        id="add-status-btn-4">
                                                                        <i class="bi bi-check2"></i>
                                                                    </button>
                                                                    <a href="#" onclick="closeStatusForm4(event)"
                                                                        class="btn btn-sm btn-danger btn-sm">
                                                                        <i class="ti-close"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>

                                                            @if (!empty($order->all_status))
                                                                @foreach ($order->all_status as $key => $status)
                                                                    @php
                                                                        $childStatus = isset(
                                                                            $status->subpoena_child_status->name,
                                                                        )
                                                                            ? $status->subpoena_child_status->name
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status->additional_info
                                                                        )
                                                                            ? ' - ' . $status->additional_info
                                                                            : '';

                                                                        $serveeInfo = !empty($order->servee_info)
                                                                            ? $order->servee_info
                                                                            : [];
                                                                        $completedInfo = !empty($order->completed_info)
                                                                            ? $order->completed_info
                                                                            : [];
                                                                        $orderServeeInfo = json_decode($status->servee_info);
                                                                    @endphp
                                                                    <tr class="status-type-row-1" id="row-edit4-{{$status->id}}">
                                                                        <td class="status-type-date-1">
                                                                            {!! $status->date !!}
                                                                            <br>
                                                                            {!! \Carbon\Carbon::createFromFormat('H:i:s', $status->time)->format('h:i A') !!}
                                                                        </td>
                                                                        <td class="d-none status-type-date-timezone-1">{{$status->timezone}}</td>
                                                                        <td class="status-type-name-1">
                                                                            {!! ($status->status_name != '' ?  $status->status_name : $status->subpoena_status->name) . $additionalInfo . '<br>' . ($status->child_status_name ? $status->child_status_name : $childStatus) !!}<br>
                                                                            @if (!empty($serveeInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_EXECUTED)
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                    {{ !empty($serveeInfo->servee_title) ? $serveeInfo->servee_title : 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_person_served))
                                                                                    <strong>Person Served:</strong>
                                                                                    {{ $serveeInfo->servee_person_served ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                    {{ $serveeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                    {{ $serveeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                    {{ $serveeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                    {{ $serveeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                    {{ $serveeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (isset($serveeInfo->servee_hair))
                                                                                    <strong>Hair:</strong>
                                                                                    {{ $serveeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                    {{ $serveeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                
                                                                                @if (!empty($serveeInfo->servee_other))
                                                                                    <strong>Other Info:</strong>
                                                                                    {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($serveeInfo->servee_image)]) }}">
                                                                                            {!! $serveeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $serveeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($serveeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $serveeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @elseif(!empty($completedInfo) && $status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                @if ($completedInfo->payment_status == 'witness_public_entity')
                                                                                    <strong>Were tendered to the witness's
                                                                                        public entity employer as required
                                                                                        by
                                                                                        Goverment Code section
                                                                                        68097.2:</strong>
                                                                                    {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                    <strong>The amount tendered
                                                                                        was:</strong>
                                                                                    {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @elseif($status->subpoena_status->type == \App\Models\SubpoenaStatus::STATUS_PENDING)
                                                                                @if (isset($orderServeeInfo->servee_mailing_date))
                                                                                    <strong>Mailing Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_mailing_city))
                                                                                    <strong>Mailed From City:</strong>
                                                                                        {{ $orderServeeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_title))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                        {{ $orderServeeInfo->servee_title ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_agent))
                                                                                    <strong>Registered Agent:</strong>
                                                                                        {{ $orderServeeInfo->servee_agent ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_age))
                                                                                    <strong>Age:</strong>
                                                                                        {{ $orderServeeInfo->servee_age ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_race))
                                                                                    <strong>Race:</strong>
                                                                                        {{ $orderServeeInfo->servee_race ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_gender))
                                                                                    <strong>Gender:</strong>
                                                                                        {{ $orderServeeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_height))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_height ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_weight))
                                                                                    <strong>Weight:</strong>
                                                                                        {{ $orderServeeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_hair))
                                                                                    <strong>Height:</strong>
                                                                                        {{ $orderServeeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_image))
                                                                                    <strong>Photo:</strong>
                                                                                        <a target="_blank" class="text-dark" href="{{route('awsTemporaryImageUrl', ['name' => base64_encode($orderServeeInfo->servee_image)]) }}">
                                                                                            {!! $orderServeeInfo->servee_image !!}</a><br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_date))
                                                                                    <strong>Date:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_date ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_upload_time))
                                                                                    <strong>Time:</strong>
                                                                                        {{ $orderServeeInfo->servee_upload_time ?? 'N/A' }}<br>
                                                                                @endif
                                                                                @if (isset($orderServeeInfo->servee_other))
                                                                                    <strong>Other:</strong>
                                                                                        {{ $orderServeeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td class="status-type-address-1">
                                                                            {{ $status->address }}
                                                                        </td>
                                                                        <td class="status-type-related_orders-1">
                                                                            @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td class="status-type-field_attempt-1">
                                                                            <input type="checkbox" disabled {{ $status->field_attempt ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-note-1">
                                                                            <input type="checkbox" disabled {{ $status->note ? 'checked' : '' }}>
                                                                        </td>
                                                                        <td class="status-type-email_note-1">
                                                                            <input type="checkbox" disabled {{ $status->email_note ? 'checked' : '' }}>
                                                                        </td>

                                                                        <td class="status-type-related_status_by_name-1">
                                                                            @if (!empty($status->status_by_type))
                                                                                @if ($status->status_by_type == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF)
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @else
                                                                                    {{ $status->relatedStatusBy ? $status->relatedStatusBy->name : '' }}
                                                                                @endif
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            <div class="status-type-close-1">
                                                                                <a href="#!"
                                                                                    data-id="{{ $status->id }}"
                                                                                    class="delete-status btn btn-sm btn-danger">Delete</a>
                                                                            </div>
                                                                            <div class="status-type-submit-1">
                                                                                <button type="submit"
                                                                                    class="btn btn-sm btn-success btn-sm status-type-edit-1" data-tab="{{\App\Models\Document::SERVICE_DISPATCH}}">
                                                                                    Edit
                                                                                </button>
                                                                            </div>
                                                                            <button type="submit"
                                                                                class="btn btn-sm btn-primary btn-sm show-comment" onclick="showComment({{$status->additional_comments}})">
                                                                                View
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            @endif
                                                        </tbody>
                                                    </form>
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
    </section>

    <!-- The Modal -->
    <div class="modal" id="viewModal">
        <div class="modal-dialog">
            <div class="modal-content">


                <!-- Modal body -->
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal">&times;</button><br><br>
                    <p><strong>Special Instructions:</strong><span id="special_instructions">
                            {{ $order->servee->s_inst }}</span></p>
                    <span><a href="#" class="btn btn-dark btn-sm special_instruction_copy"><i
                                class="ti-files"></i></a></span>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="editDocumentModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit Document</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="editDocumentForm" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <!-- Business Name (Text Field) -->
                            <div class="col-md-6 mb-2 ">
                                <label for="documentTitle">Title</label>
                                <input type="text" name="document_title" class="form-control" id="documentTitle">
                            </div>

                            <div class="col-md-6 mb-2">
                                <label for="documentFile">File</label>
                                <input type="file" name="document_file" class="form-control" id="documentFile">
                            </div>

                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-dark">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="editLocationModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit Location</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="orderJobStatusLocationForm" method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label for="service_level">Service Level</label>
                                <select name="service_level" id="service_level" required class="form-control">
                                    <option value="">Select Service Level</option>
                                    <option value="Routine Service">Routine Service</option>
                                    <option value="Priority Service">Priority Service</option>
                                    <option value="Urgent Service">Urgent Service</option>
                                    <option value="On Demand Service">On-Demand Service</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="addressType">Address Type:</label>
                                <select class="form-control" name="address_type" id="addressType">
                                    <option value="court">Court</option>
                                    <!-- Add more options as needed -->
                                </select>
                            </div>
                            <!-- Business Name (Text Field) -->
                            <div class="col-md-6 mb-2 d-none" id="business-name-wrapper">
                                <label for="businessName">Business Name:</label>
                                <input type="text" name="business_name" class="form-control" id="businessName">
                            </div>

                            <!-- Address (Auto-filled) -->
                            <div class="col-md-12 mb-2">
                                <label for="address">Street Address:</label>
                                <input type="text" name="address" class="form-control" required id="addressFull">
                            </div>

                            <!-- Unit or Suite (Text Field) -->
                            <div class="col-md-6 mb-2">
                                <label for="unitSuite">Unit or Suite:</label>
                                <input type="text" name="unit" class="form-control" id="unitSuite">
                            </div>

                            <!-- City (Text Field) -->
                            <div class="col-md-6 mb-2">
                                <label for="city">City:</label>
                                <input type="text" name="city" class="form-control" required id="cityAddress">
                            </div>

                            <!-- State (Select Box with US States) -->
                            <div class="col-md-6 mb-2">
                                <label for="state">State:</label>
                                <select class="form-control" name="state"  id="stateAddress" required>
                                    <option value="">Select...</option>
                                    @foreach($states as $state)
                                        <option value="{{$state->code}}">{{$state->code}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Zip (Text Field) -->
                            <div class="col-md-6 mb-2">
                                <label for="zip">Zip:</label>
                                <input type="text" name="zip_code" class="form-control" required id="zipAddress">
                            </div>
                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" id="court-address-save-btn" class="btn btn-dark address-save-btn">Save</button>
                            </div>
                            <input type="hidden" name="tab" value="courtDispatch">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="editLocationModal2">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit Location</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="orderJobStatusLocationForm2" method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label for="service_level">Service Level</label>
                                <select name="service_level" id="service_level2" required class="form-control">
                                    <option value="">Select Service Level</option>
                                    <option value="Routine Service">Routine Service</option>
                                    <option value="Priority Service">Priority Service</option>
                                    <option value="Urgent Service">Urgent Service</option>
                                    <option value="On-Demand Service">On-Demand Service</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="addressType">Address Type:</label>
                                <select class="form-control" name="address_type" id="addressType2">
                                    <option value="Business">Business</option>
                                    <option value="Residence">Residence</option>
                                    <!-- Add more options as needed -->
                                </select>
                            </div>
                            <!-- Business Name (Text Field) -->
                            <div class="col-md-6 mb-2 d-none" id="business-name-wrapper2">
                                <label for="businessName">Business Name:</label>
                                <input type="text" name="business_name" class="form-control" id="businessName2">
                            </div>

                            <!-- Address (Auto-filled) -->
                            <div class="col-md-12 mb-2">
                                <label for="address">Street Address:</label>
                                <input type="text" name="address" class="form-control" required id="addressFull2">
                            </div>

                            <!-- Unit or Suite (Text Field) -->
                            <div class="col-md-6 mb-2">
                                <label for="unitSuite">Unit or Suite:</label>
                                <input type="text" name="unit" class="form-control" id="unitSuite2">
                            </div>

                            <!-- City (Text Field) -->
                            <div class="col-md-6 mb-2">
                                <label for="city">City:</label>
                                <input type="text" name="city" class="form-control" required id="cityAddress2">
                            </div>

                            <!-- State (Select Box with US States) -->
                            <div class="col-md-6 mb-2">
                                <label for="state">State:</label>
                                <select class="form-control" name="state" id="stateAddress2" required>
                                    <option value="">Select...</option>
                                    @foreach($states as $state)
                                        <option value="{{$state->name}}">{{$state->code}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Zip (Text Field) -->
                            <div class="col-md-6 mb-2">
                                <label for="zip">Zip:</label>
                                <input type="text" name="zip_code" class="form-control" required id="zipAddress2">
                            </div>
                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-dark address-save-btn">Save</button>
                            </div>
                            <input type="hidden" name="tab" value="serviceDispatch">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="editModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Override Attorney Info</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="orderJobStatusAddressForm">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <input type='text' class="form-control" id='job_status_name' placeholder="Name"
                                    value="{{ $order->orderAttorneyAddress->name }}" />
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type='text' class="form-control" id='job_status_b_id' placeholder="Bar ID"
                                    value="{{ $order->orderAttorneyAddress->b_id }}" />
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type='text' class="form-control" id='job_status_firm_name'
                                    placeholder="Firm Name" value="{{ $order->orderAttorneyAddress->firm_name }}" />
                            </div>
                            <div class="col-md-12 mb-2">
                                <input type='text' class="form-control" id='job_status_address'
                                    placeholder="Address" value="{{ $order->orderAttorneyAddress->address }}" />
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type='text' class="form-control" id='job_status_city' placeholder="City"
                                    value="{{ $order->orderAttorneyAddress->city }}" />
                            </div>
                            <div class="col-md-4 mb-2">
                                <select class="form-control" id="job_status_state" required>
                                    <option value="">Select...</option>
                                    @foreach($states as $state)
                                        <option value="{{$state->name}}" {{ $order->orderAttorneyAddress->state == $state->name ? 'selected' : ''}}>{{$state->code}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type='text' class="form-control" id='job_status_zip_code'
                                    placeholder="Zip Code" value="{{ $order->orderAttorneyAddress->zip }}" />
                            </div>
                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-dark address-save-btn">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="editVendorFeeModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit Fee</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form action="#!" method="post" id="editVendorFeeForm">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <select required class="form-control" name="service_fee" id="edit_vendor_fee_name">
                                    <option value="">Select Service Fee</option>
                                    @foreach ($serviceFees as $key => $item)
                                        <option data-price="{{ $item->price }}"
                                            data-zip-required="{{ $item->zip_required }}"
                                            value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12 mb-2">
                                <input type="number" required class="form-control" value="1"
                                    name="service_fee_quantity" id="edit_vendor_fee_quantity" />
                            </div>

                            <div class="col-md-12 mb-2">
                                <input type="number" required name="fee_amount" id="edit_vendor_fee_amount"
                                    class="form-control">
                            </div>

                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-dark">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="editStatutoryFeeModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit Fee</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form action="#!" method="post" id="editStatutoryFeeForm">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label for="statutory_paid_by_edit">Paid By</label>
                                <select class="form-control" name="statutory_paid_by"
                                    id="statutory_paid_by_edit">
                                    <option value="">Select Paid By</option>
                                    <option value="Countrywide Process Advance Check">
                                        Countrywide Process Advance Check</option>
                                    <option value="Countrywide Process Credit Card">
                                        Countrywide Process Credit Card</option>
                                    <option value="Customer Check">Customer Check</option>
                                    <option value="Vendor check">Vendor Check</option>
                                    <option value="Affiliate Check">Affiliate Check
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-2">
                                <label for="statutory_for_edit">For</label>
                                <select class="form-control" name="statutory_for"
                                    id="statutory_for_edit">
                                    <option value="">Select For</option>
                                    <option value="Witness Fees">Witness Fees</option>
                                    <option value="Void">Void</option>
                                    <option value="Filing Fee">Filing Fee</option>
                                    <option value="Court Fee">Court Fee</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-2">
                                <label for="statutory_to_edit">To</label>
                                <select class="form-control" name="statutory_to"
                                    id="statutory_to_edit">
                                    <option value="">Select For</option>
                                    <option value="{{ $order->servee->p_t_serve }}">
                                        {{ $order->servee->p_t_serve }}</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-2">
                                <label for="statutory_check_edit">Person Name</label>
                                <input type="text" name="statutory_person_name" id="statutory_person_name_edit"
                                    class="form-control" placeholder="Name of the Person">
                            </div>

                            <div class="col-md-12 mb-2">
                                <label for="statutory_check_edit">Check #</label>
                                <input type="text" name="statutory_check" id="statutory_check_edit" class="form-control">
                            </div>
                            
                            <div class="col-md-12 mb-2">
                                <label for="fee_amount_statutory_edit">Amount</label>
                                <input type="number" name="fee_amount_statutory" id="fee_amount_statutory_edit" class="form-control">
                            </div>

                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-dark">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="editFeeModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit Fee</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form action="#!" method="post" id="editFeeForm">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <select required class="form-control" name="service_fee" id="edit_service_fee">
                                    <option value="">Select Service Fee</option>
                                    @foreach ($serviceFees as $key => $item)
                                        <option data-price="{{ $item->price }}"
                                            data-zip-required="{{ $item->zip_required }}"
                                            value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12 mb-2">
                                <input type="number" class="form-control mt-2 d-none"
                                    placeholder="Zip Code" name="fee_zip" id="edit_fee_zip">
                            </div>

                            <div class="col-md-12 mb-2">
                                <input type="number" required class="form-control" value="1"
                                    name="service_fee_quantity" id="edit_service_fee_quantity" />
                            </div>

                            <div class="col-md-12 mb-2">
                                <input type="number" required name="fee_amount" id="edit_fee_amount"
                                    class="form-control">
                            </div>

                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-dark">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="editDefaultFeeModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit Fee</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form action="#!" method="post" id="editDefaultFeeForm">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <input type="number" required name="fee_amount" value="{{ $order->amount }}"
                                    id="edit_default_fee_amount" class="form-control">
                            </div>

                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-dark">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="editAddressModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Override Attorney Info</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <input type='text' class="form-control" id='' placeholder="Address 1" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <input type='text' class="form-control" id='' placeholder="Address 2" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <select class="form-control">
                                <option>Choose Service Level</option>
                                <option>Routine</option>
                                <option>Priority</option>
                                <option>Rush</option>
                                <option>On demand</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <input type='text' class="form-control" id='' placeholder="City" />
                        </div>
                        <div class="col-md-6 mb-2">
                            <input type='text' class="form-control" id='' placeholder="Country" />
                        </div>
                        <div class="col-md-6 mb-2">
                            <input type='text' class="form-control" id='' placeholder="State" />
                        </div>
                        <div class="col-md-6 mb-2">
                            <input type='text' class="form-control" id='' placeholder="Zip Code" />
                        </div>

                        <div class="col-md-12 mt-3 text-right">
                            <button type="Submit" class="btn btn-dark">Submit</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="completeServingModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Additional Information</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="add-status-serving-modal" method="post">
                        <input type="hidden" name="to_function">
                        <input type="hidden" name="form_data">
                        <input type="hidden" name="row_id">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <select class="form-control" name="mailed_by">
                                    <option>Mailed By</option>
                                    @foreach ($servers as $key => $server)
                                        <option value="{{ $server->id }}">
                                            {{ implode(' ', [$server->first_name, $server->last_name]) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12 mt-3 text-right">
                                <button type="Submit" class="btn btn-dark">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="serveeInfoModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title" id="modal-title">Additional Service Information</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <form id="add-status-job-form-modal" method="POST">
                        <input type="hidden" name="to_function">
                        <input type="hidden" name="form_data">
                        <input type="hidden" name="row_id">
                        <input type="hidden" id="suffix">
                        <div class="row">
                            <div class="col-md-12 mb-2 complete-job-section">
                                <label>Witness fees and mileage both ways (check one): </label>
                                <div class="form-check">
                                    <input class="form-check-input ml-0" required type="radio" name="payment_status"
                                        id="was_paid" value="paid">
                                    <label class="form-check-label" for="was_paid">
                                        Were Paid
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12 complete-job-section">
                                <div id="amount-container" class="amount-input form-group mt-3 d-none">
                                    <label for="amount">Amount</label>
                                    <input type="text" class="form-control" id="paid_amount" name="paid_amount"
                                        placeholder="Enter amount">
                                </div>
                            </div>
                            <div class="col-md-12 mb-2 complete-job-section">
                                <div class="form-check">
                                    <input class="form-check-input ml-0" required type="radio" name="payment_status"
                                        id="was_not_paid" value="not_paid">
                                    <label class="form-check-label" for="was_not_paid">
                                        Were Not Paid
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12 mb-2 complete-job-section">
                                <div class="form-check">
                                    <input class="form-check-input ml-0" type="radio" name="payment_status"
                                        id="witness_public_entity" value="witness_public_entity">
                                    <label class="form-check-label" for="witness_public_entity">
                                        Were tendered to the witness's public entity employer as required by Goverment Code
                                        section 68097.2. The amount tendered was(specify): $
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12 complete-job-section">
                                <div id="public_entity_amount_container" class="amount-input form-group mt-3 d-none">
                                    <label for="amount">Amount</label>
                                    <input type="number" placeholder="Amount" class="form-control  mt-2"
                                        id="public_entity_amount" name="public_entity_amount" />
                                </div>
                            </div>

                            <div class="col-md-12 complete-job-section">
                                <label for="service_fee">Fee for Service</label>
                                <input type="number" class="form-control" id="service_fee" name="service_fee"
                                    placeholder="Service Fee">
                            </div>

                            <div class="mt-3 col-md-12 complete-job-section">
                                <label>I am</label>
                                <div class="form-check">
                                    <input class="form-check-input ml-0"
                                        value="Not a registered California process server." type="radio"
                                        name="california_process_server_status" id="not_registered"
                                        value="not_registered">
                                    <label class="form-check-label" for="not_registered">
                                        Not a registered California process server.
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input ml-0" value="A registered California process server."
                                        type="radio" name="california_process_server_status" id="registered"
                                        value="registered">
                                    <label class="form-check-label" for="registered">
                                        A registered California process server.
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input ml-0"
                                        value="An employee or independent contractor of a registered California process server."
                                        type="radio" name="california_process_server_status" id="employee"
                                        value="employee">
                                    <label class="form-check-label" for="employee">
                                        An employee or independent contractor of a registered California process server.
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input ml-0"
                                        value="Exempt from registration under Business & Professions Code section 22350(b)."
                                        type="radio" name="california_process_server_status" id="exempt"
                                        value="exempt">
                                    <label class="form-check-label" for="exempt">
                                        Exempt from registration under Business & Professions Code section 22350(b).
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12 mt-3 complete-job-section">
                                <label>Declarations</label>
                                <div class="form-check">
                                    <input class="form-check-input ml-0" type="checkbox" value="On"
                                        name="penalty_perjury" id="penalty_perjury">
                                    <label class="form-check-label" for="penalty_perjury">
                                        I declare under penalty of perjury under the laws of the State of California that
                                        the foregoing is true and correct.
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input ml-0" type="checkbox" value="On"
                                        name="sheriff_marshal" id="sheriff_marshal">
                                    <label class="form-check-label" for="sheriff_marshal">
                                        I am a California sheriff or marshal and certify that the foregoing is true and
                                        correct.
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-12 mb-2 serve-mail mailed-on-date">
                                <label for="servee_mailing_date">Mailed on Date</label>
                                <input type="date" placeholder="Mailing Date" required class="form-control"
                                    name="servee_mailing_date" id="servee_mailing_date" />
                            </div>
                            <div class="col-md-12 mb-2 serve-mail servee-mailing-city">
                                <label for="servee_mailing_date">Mailed from (City Name)</label>
                                <input type="text" placeholder="Mailed From City"
                                    value="{{ isset($serverInfo) && !empty($serverInfo->city) && !empty($serverInfo->state) ? $serverInfo->city . ', ' . $serverInfo->state : '' }}"
                                    required class="form-control" name="servee_mailing_city"
                                    id="servee_mailing_city" />
                            </div>

                            <div class="col-md-12 mb-2 serve-no-mail servee-title-relationship">
                                <select name="servee_title" class="form-control " id="servee-title">
                                    <option value="">Select Title or Relationship</option>
                                    <optgroup label="Business Relationships">
                                        <option value="Boss">Boss</option>
                                        <option value="Co-worker">Co-worker</option>
                                        <option value="Employee">Employee</option>
                                        <option value="Employer">Employer</option>
                                        <option value="Manager">Manager</option>
                                        <option value="Person Apparently in Charge of Business">Person Apparently in
                                            Charge
                                            of Business</option>
                                        <option value="Person Authorized to Accept">Person Authorized to Accept</option>
                                    </optgroup>
                                    <optgroup label="Residential Relationships">
                                        <option value="Aunt">Aunt</option>
                                        <option value="Brother">Brother</option>
                                        <option value="Co-Occupant">Co-Occupant</option>
                                        <option value="Cousin">Cousin</option>
                                        <option value="Daughter">Daughter</option>
                                        <option value="Father">Father</option>
                                        <option value="Granddaughter">Granddaughter</option>
                                        <option value="Grandfather">Grandfather</option>
                                        <option value="Grandmother">Grandmother</option>
                                        <option value="Grandson">Grandson</option>
                                        <option value="Husband">Husband</option>
                                        <option value="Mother">Mother</option>
                                        <option value="Sister">Sister</option>
                                        <option value="Son">Son</option>
                                        <option value="Uncle">Uncle</option>
                                        <option value="Wife">Wife</option>
                                    </optgroup>
                                </select>
                            </div>
                            <div class="col-md-12 mb-2 serve-no-mail servee_personal_info">
                                <input type='text' name="servee_agent" class="form-control"
                                    id='registered-agent' placeholder="Name of Authroized Person" />
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail servee_personal_info">
                                <select name="servee_race" class="form-control" id="race">
                                    <option value="">Select Race</option>
                                    <option value="White">White</option>
                                    <option value="Latin">Latin</option>
                                    <option value="Black">Black</option>
                                    <option value="Asian">Asian</option>
                                    <option value="Middle Eastern">Middle Eastern</option>
                                    <option value="Native American">Native American</option>
                                    <option value="Pacific Islander">Pacific Islander</option>
                                    <option value="South Asian">South Asian</option>
                                    <option value="Biracial">Biracial</option>
                                    <option value="Other (unclear)">Other (unclear)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail servee_personal_info">
                                <select class="form-control" name="servee_age" id="age">
                                    <option value="">Select Age</option>
                                    @for ($i = 18; $i <= 100; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail servee_personal_info">
                                <select name="servee_gender" class="form-control" id="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="unknown">Unknown</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail servee_personal_info">
                                <input type='number' name="servee_weight" class="form-control"
                                    id='weight' placeholder="Weight in Pounds" />
                            </div>
                            <div class="col-md-3 mb-2 serve-no-mail servee_personal_info">
                                <input type='number' name="servee_height_feet" class="form-control"
                                    id='height_feet' placeholder="Feet" />
                            </div>
                            <div class="col-md-3 mb-2 serve-no-mail servee_personal_info">
                                <input type='number' name="servee_height_inches" class="form-control"
                                    id='height_inches' placeholder="Inches" />
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail servee_personal_info">
                                <select name="servee_hair" class="form-control" id="hair">
                                    <option value="">Select Hair Color</option>
                                    <option value="black">Black</option>
                                    <option value="brown">Brown</option>
                                    <option value="blonde">Blonde</option>
                                    <option value="gray">Gray</option>
                                    <option value="red">Red</option>
                                    <option value="anburn">Anburn</option>
                                    <option value="painted">Painted</option>
                                    <option value="salt_pepper">Salt & Pepper</option>
                                    <option value="white">White</option>
                                    <option value="bald">Bald</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-2 other-info">
                                <textarea class="form-control" name="servee_other" id='other' placeholder="Additional Information"></textarea>
                            </div>
                            <div class="col-md-12 mb-2 servee_image">
                                <label for="servee_image">Photo</label>
                                <input type='file' name="servee_image" class="form-control"
                                    id='servee_image' />
                            </div>
                            <div class="col-md-12 mb-2" id="servee-image"></div>
                            <div class="col-md-12 mt-3 text-right">
                                <button type="button"  class="btn btn-dark add_skip" onclick="addAndSkip(event)">Skip</button>
                                <button type="Submit" class="btn btn-dark">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="addressModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add Address</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body text-center">
                    <p class="mb-4">THE LAW OFFICE OF KRISTINA T. WILSON, P.C.</p>
                    <span><a href="#" class="btn btn-dark btn-sm">Yes</a></span>
                    <span><a href="#" class="btn btn-danger btn-sm" data-dismiss="modal">No</a></span>
                </div>
            </div>
        </div>
    </div>

    <!-- The Modal -->
    <div class="modal" id="addressModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add Address</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body text-center">
                    <p>THE LAW OFFICE OF KRISTINA T. WILSON, P.C.</p>
                    <span><a href="#" class="btn btn-dark btn-sm">Yes</a></span>
                    <span><a href="#" class="btn btn-danger btn-sm" data-dismiss="modal">No</a></span>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade warning-modal" id="sendRequestMmsModal" tabindex="-1" role="dialog" aria-labelledby="warningSameDocumentModal" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <p>No Mobile Carrier was provided for Agent. Request Status via email instead. Click the Ok Send Email button to send the status request via email.</p>
                        <div class="w-100"><button type="button" class="btn btn-success w-100">Okay Send the Status Requet via Email</button></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="servingFormLargeModal" tabindex="-1" role="dialog" aria-labelledby="largeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form id="posForm" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="largeModalLabel">Create New Proof of Service</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Dropdowns Section -->
                        <div class="form-row">
                            <div class="form-group col-md-12">
                                <label for="servee_name">Servee:</label>
                                <select id="servee_name" name="servee_name" class="form-control" required>
                                    <option value="{{ $order->servee->p_t_serve }}">{{ $order->servee->p_t_serve }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="address">Address:</label>
                                <select id="address" name="address" class="form-control" required>
                                    <option value="{{ $order->address }}">{{ $order->address }}</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="users">Users:</label>
                                <select id="users" name="user_id" class="form-control" required>
                                    <option value="">-- Select Users --</option>
                                    @if (!empty($fieldAgents))
                                        @foreach ($fieldAgents as $key => $fieldAgent)
                                            <option
                                                data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}"
                                                value="{{ $fieldAgent->id }}"
                                                {{isset($order->servee_info->servee_status_by) && isset($order->servee_info->servee_status_by_type) && $order->servee_info->servee_status_by == $fieldAgent->id && $order->servee_info->servee_status_by_type ==  \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER ? 'selected' : ''}}>
                                                {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                    @foreach ($staffUsers as $key => $staff)
                                        <option
                                            data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}"
                                            value="{{ $staff->id }}"
                                            {{isset($order->servee_info->servee_status_by) && isset($order->servee_info->servee_status_by_type) && $order->servee_info->servee_status_by == $staff->id && $order->servee_info->servee_status_by_type ==  \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF ? 'selected' : ''}}>
                                            {{ $staff->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- Underline Divider -->
                        <div class="underline-divider">
                            <hr>
                        </div>
    
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="proof_type_id">Proof Types:</label>
                                <select id="proof_type_id" name="proof_type_id" class="form-control" required>                                    
                                    @if ($order->order->order_type == \App\Models\Order::TYPE_PROCESS_SERVING)
                                        @foreach ($proofTypes->where('type', \App\Models\ProofType::TYPE_SERVING) as $proofType)
                                            <option value="{{ $proofType->id }}" data-slug="{{ $proofType->slug }}"
                                                @if ($proofType->id == $order->proof_type_id) {{ 'selected' }} @endif>
                                                {{ $proofType->name }}
                                            </option>
                                        @endforeach
                                    @elseif($order->order->order_type == \App\Models\Order::TYPE_SUBPOENA_FORM)
                                        @foreach ($proofTypes->where('type', \App\Models\ProofType::TYPE_SUBPOENA) as $proofType)
                                            <option selected value="{{ $proofType->id }}" data-slug="{{ $proofType->slug }}"
                                                @if ($proofType->id == $order->proof_type_id) {{ 'selected' }} @endif>
                                                {{ $proofType->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="capacity_id">Capacity:</label>
                                <select id="capacity_id" name="capacity_id" class="form-control" required>
                                    <option value="">-- Select Capacity --</option>
                                    @foreach ($capacities as $capacity)
                                        <option value='{{ $capacity->id }}'
                                        @if ($order->servee->role == $capacity->name) {{ 'selected' }} @endif>{{ $capacity->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label for="manner_of_service_id">Manner of Service:</label>
                                <select id="manner_of_service_id" name="manner_of_service_id" class="form-control" required>
                                    <option value="">-- Select Manner --</option>
                                    @foreach ($mannerOfServices as $service)
                                        <option value='{{ $service->id }}'>{{ $service->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="jurisdiction">Jurisdiction:</label>
                                <select id="jurisdiction" name="jurisdiction" class="form-control" required>
                                    <option value="">-- Select Jurisdiction --</option>
                                    <option value="California" selected>California</option>
                                    <option value="Not California">Not California</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="address_type">Address Type:</label>
                                <select id="address_type" name="address_type" class="form-control" required>
                                    <option value="">-- Select Address Type --</option>
                                    <option value="Business" @if ($order->address_type == 'Business') {{ 'selected' }} @endif>Business</option>
                                    <option value="Residence" @if ($order->address_type == 'Residence') {{ 'selected' }} @endif>Residence</option>
                                    <option value="Unknown" @if ($order->address_type == 'Unknown') {{ 'selected' }} @endif>Unknown</option>
                                    <option value="Other" @if ($order->address_type == 'Other') {{ 'selected' }} @endif>Other</option>
                                </select>
                            </div>
                        </div>                        

                        <!-- Checkbox Table Section -->
                        <div class="form-group mt-4">
                            <h5>Selected Proof Types</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="thead-light">
                                        <tr>
                                            <th></th>
                                            <th>Proof</th>
                                            <th>Manner of Service</th>
                                            <th>File Name</th>
                                            <th>Served By</th>
                                            <th>Status</th>
                                            <th>Document</th>
                                        </tr>
                                    </thead>
                                    <tbody id="draggable-rows">
                                    @php
                                        $sortedInformations = $order->posInformations;
                                    @endphp
                                    @if ($sortedInformations->isEmpty())
                                        <tr class="information_data">
                                            <td colspan="8" class="text-center"> No data available </td>
                                        </tr>                                                        
                                    @else
                                        @foreach ($sortedInformations as $k => $information)
                                            <tr class="information_data" data-id="{{ $information->id }}">
                                                <td>
                                                    <input type="checkbox"
                                                        value="{{ $information->id }}" checked disabled>
                                                </td>
                                                <td>{{ $information->pos_name }}</td>
                                                <td>{{ $information->services->name }}</td>
                                                <td>{{ $information->documents->document }}</td>
                                                <td>{{ $information->users->name }}</td>
                                                <td>
                                                    {{ ($information->status == 0) ? 'Not Signed' : 'Signed' }}
                                                </td>
                                                <td>
                                                    <a target="_blank" href="{{ route('awsTemporaryImageUrl', ['name' => base64_encode($information->documents->document)]) }}">View/Print</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        
                                    @endif
                                    </tbody>
                                </table>
                                
                            </div>
                        </div>
    
                        <!-- Checkbox Table Section -->
                        <div class="form-group mt-4">
                            <h5>Proof Types</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="proofTypeTable">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="select-all-proof-data-checkbox">
                                            </th>
                                            <th>Proof Type</th>
                                            <th>Proof Type Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Content will be loaded via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">                        
                        <input type="hidden" name="order_job_status_id" value="{{ $order->id }}">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="uploadPosModal" tabindex="-1" role="dialog" aria-labelledby="uploadPosModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="uploadPos" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadPosModalLabel">Upload File</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="fileInput">Choose File</label>
                            <input type="file" class="form-control" name="document" id="fileInput" />
                            <input type="hidden" name="pos_id" id="pos_id">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="uploadSubmit">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal" id="commentModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Comment</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body text-center">
                    <p id="additional-comment"></p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom_js')
    <script>
        var orderType = '{{ $order->order->order_type }}';
        var tagify = new Tagify($("#related_orders")[0]);
        var tagify1 = new Tagify($("#related_orders-1")[0]);
        var tagify1 = new Tagify($("#related_orders-3")[0]);
        var tagify1 = new Tagify($("#related_orders-4")[0]);
        var tagify2 = new Tagify($("#request_related_orders")[0]);
        var editId, editElement, deleteElement, deleteId, statusForm;
        var jobId = $('#job_id').val();
        var zipRequired = false;
        let originalServeFormData = {}; // Object to store the original form data

        $(function () {
            $("#document-sortable-table").sortable({
                placeholder: "ui-state-highlight",
                update: function (event, ui) {
                    let orderIds = $(this).sortable("toArray", { attribute: "data-id" });

                    // Send the updated order to the server via AJAX
                    $.ajax({
                        url: '/update-document-order',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            orderIds: orderIds
                        }
                    });
                }
            });
            $("#document-sortable-table").disableSelection();
        });

        $(".send-request-email, .send-request-mms").on('click', async function(e) {
            e.preventDefault();

            var requestType = $(this).data('type');
            if (requestType == 'mms' && '{{ !empty($serverInfo->mobile_carriers) ? "yes" : "no" }}' == 'no' ) {
                $('#sendRequestMmsModal').modal('show');
                return false;
            }

            var errorMessages = '';

            if ($("#request-status-date-1").val() == '') {
                errorMessages += "Description is required.<br>";
                $("#request-status-date-1").addClass("is-invalid");
            } else {
                $("#request-status-date-1").removeClass("is-invalid");
            }

            if ($("#request-status-timezone-1").val() == '') {
                errorMessages += "Description is required.<br>";
                $("#request-status-timezone-1").addClass("is-invalid");
            } else {
                $("#request-status-timezone-1").removeClass("is-invalid");
            }
            
            if ($("#request-status-type-1").val() == '') {
                errorMessages += "Description is required.<br>";
                $("#request-status-type-1").addClass("is-invalid");
            } else {
                $("#request-status-type-1").removeClass("is-invalid");
            }

            if ($("#request-status-time-1").val() == '') {
                errorMessages += "Commission is required.<br>";
                $("#request-status-time-1").addClass("is-invalid");
            } else {
                $("#request-status-time-1").removeClass("is-invalid");
            }
            
            if ($("#message_to_vendor").val() == '') {
                errorMessages += "Commission is required.<br>";
                $("#message_to_vendor").addClass("is-invalid");
            } else {
                $("#message_to_vendor").removeClass("is-invalid");
            }

            if (errorMessages != '') {
                return toastr.error(errorMessages);
            }

            try {

                const response = await $.ajax({
                    type: "POST",
                    url: "/subpoena-send-request-status",
                    data: {
                        job_id: jobId,
                        date: $("#request-status-date-1").val(),
                        timezone: $("#request-status-timezone-1").val(),
                        status_id: $("#request-status-type-1").val(),
                        type: requestType,
                        time: $("#request-status-time-1").val(),
                        message_to_vendor: $("#message_to_vendor").val(),
                        related_orders: $("#request_related_orders").val()
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success("Mail Sent Successfully.");
                            closeRequestStatusForm(e);
                        } else {
                            toastr.error(response.message || "An error occurred.");
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error("An error occurred while sending the email.");
                    }
                });
            } catch (error) {
                toastr.error("There was an error. Please try again.");
            }
        });

        $("#add-vendor-fee-btn").on('click', async function(e) {
            e.preventDefault();

            var errorMessages = '';

            if ($("#add-vendor-fees-name").val() == '') {
                errorMessages += "Description is required.<br>";
                $("#add-vendor-fees-name").addClass("is-invalid");
            } else {
                $("#add-vendor-fees-name").removeClass("is-invalid");
            }

            if ($("#add-vendor-fees-quantity").val() == '') {
                errorMessages += "Quantity is required.<br>";
                $("#add-vendor-fees-quantity").addClass("is-invalid");
            } else {
                $("#add-vendor-fees-quantity").removeClass("is-invalid");
            }

            if ($("#add-vendor-fees-amount").val() == '') {
                errorMessages += "Commission is required.<br>";
                $("#add-vendor-fees-amount").addClass("is-invalid");
            } else {
                $("#add-vendor-fees-amount").removeClass("is-invalid");
            }

            if (errorMessages != '') {
                return toastr.error(errorMessages);
            }

            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/add-subpoena-new-fee",
                    data: {
                        fee_name: $("#add-vendor-fees-name").val(),
                        amount: $("#add-vendor-fees-amount").val(),
                        fee_quantity: $("#add-vendor-fees-quantity").val(),
                        type: "{{ \App\Models\OrderFee::TYPE_VENDOR }}",
                        job_id: $("#job_id").val(),
                        order_id: $("#order_id").val(),
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload();
                            let lastRow = $('.fee-summary #vendor-table tbody tr').not(':last')
                                .last();

                            if (lastRow.length) {
                                // If there's at least one <tr> other than the last one, append after it
                                lastRow.after(`
                                    <tr>
                                        <td>${response.serviceName}</td>
                                        <td>${$("#add-vendor-fees-quantity").val()}</td>
                                        <td>${$("#add-vendor-fees-server").val()}</td>
                                        <td class="text-right"><strong>$${response.fee}</strong></td>
                                        <td>
                                            <a href="#" data-id="${response.id}"
                                                class="btn btn-sm btn-primary btn-sm editFeeBtn edit-fee-btn">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="#!" data-id="${response.id}" data-type="{{ \App\Models\OrderFee::TYPE_VENDOR }}"
                                                class="btn btn-sm btn-danger btn-sm delete-fee">
                                                <i class="ti-close"></i>
                                            </a>    
                                        </td>
                                    </tr>
                                `);
                            } else {
                                // If there are no <tr> elements, just append to tbody
                                $('.fee-summary #vendor-table tbody').append(`
                                    <tr>
                                        <td>${response.serviceName}</td>
                                        <td>${$("#add-vendor-fees-quantity").val()}</td>
                                        <td>${$("#add-vendor-fees-server").val()}</td>
                                        <td class="text-right"><strong>$${$("#add-vendor-fees-amount").val()}</strong></td>
                                        <td></td>
                                    </tr>
                                `);
                            }

                            resetEvent();
                            $(".order-total-vendor strong").text("$" + response.total);
                            closeFeeForm('{{ \App\Models\OrderFee::TYPE_VENDOR }}');
                            return toastr.success(response.message);
                        } else {
                            return toastr.error(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error("An error occurred while adding fee.");
                    }
                });
            } catch (error) {
                toastr.error("There was an error. Please try again.");
            }
        });

        $("#edit-serve-information").on('click', function(e) {
            e.preventDefault();

            // Save original values of the form fields
            originalServeFormData = {}; // Reset before saving
            $('#serveInformationForm').find('input, textarea, select').each(function() {
                let field = $(this);
                originalServeFormData[field.attr('name')] = field.val(); // Save by field name
            });

            // Enable the form fields and toggle buttons
            $('#serveInformationForm').find('input, textarea, select').prop('disabled', false);
            $("#edit-serve-information").hide();
            $("#close-serve-information").removeClass("d-none");
            $("#save-serve-information").removeClass("d-none");
        });

        $("#close-serve-information").on('click', function(e) {
            e.preventDefault();

            // Revert form fields to original values
            $('#serveInformationForm').find('input, textarea, select').each(function() {
                let field = $(this);
                if (originalServeFormData.hasOwnProperty(field.attr('name'))) {
                    field.val(originalServeFormData[field.attr('name')]); // Restore original value
                }
            });

            // Disable the form fields and toggle buttons
            $('#serveInformationForm').find('input, textarea, select').prop('disabled', true);
            $("#close-serve-information").addClass("d-none");
            $("#save-serve-information").addClass("d-none");
            $("#edit-serve-information").show();
        });

        $(document).on("click", '.delete-status', function() {
            deleteId = $(this).data('id');

            if (confirm("Are you sure you want to delete this status?")) {
                $.ajax({
                    url: "/subpoena-delete-status",
                    data: {
                        status_id: deleteId,
                    },
                    type: "POST",
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Status Deleted successfully');
                            window.location.reload();
                        } else {
                            return toastr.error(response.message);
                        }
                    },
                });
            }
        })

        $(".delete-document").on("click", function() {
            deleteId = $(this).data('id');
            via = $(this).data('via');
            swal({
                title: "Are you sure?",
                text: "Are you sure you want to delete this document?",
                icon: "warning",
                buttons: [
                    'No, cancel it!',
                    'Yes, I am sure!'
                ],
                dangerMode: true,
            }).then(function(isConfirm) {
                if(isConfirm){
                    $.ajax({
                        url: "/delete-document",
                        data: {
                            document_id: deleteId,
                            via: via
                        },
                        type: "POST",
                        beforeSend: function () {
                            openLoader();
                        },
                        complete: function () {
                            closeLoader();
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success('Document Deleted successfully');
                                window.location.reload();
                            } else {
                                return toastr.error(response.message);
                            }
                        },
                    });
                }
            });
        })

        $(".edit-document").on('click', function(e) {
            e.preventDefault();

            editDocumentId = $(this).data('id');

            $("#documentTitle").val($(this).data('title'));

            $("#editDocumentModal").modal('show');
        })

        $("#editDocumentForm").on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this); // Use FormData to handle file uploads
            formData.append('document_id', editDocumentId); // Append other data as needed

            $.ajax({
                url: "/update-document",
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
                        toastr.success('Document updated successfully');
                        window.location.reload();
                    } else {
                        return toastr.error(response.message);
                    }
                },
            });
        })

        $("#orderJobStatusLocationForm, #orderJobStatusLocationForm2").on("submit", function(e) {
            e.preventDefault();
            $(".address-save-btn").html(
                    '<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait'
                );

            var formData = {};
            var serialize = $(this).serializeArray();

            $.each(serialize, function(_, field) {
                formData[field.name] = field.value;
            });

            formData['job_id'] = jobId;

            $.ajax({
                url: "/subpoena-update-location-info",
                data: formData,
                type: "POST",
                success: function(response) {

                    if (response.success) {

                        window.location.reload();
                    } else {
                        return toastr.error(response.message);
                    }
                },
            });
        })

        $(".edit_location").on("click", function(e) {
            e.preventDefault();

            $.ajax({
                url: "/subpoena-fetch-location-info",
                data: {
                    job_id: jobId,
                },
                type: "POST",
                beforeSend: function () {
                    openLoader();
                },
                complete: function () {
                    closeLoader();
                },
                success: function(response) {

                    if (response.success) {
                        $("#service_level").val(response.location_info.attempt_type);
                        $("#addressType").val('court');
                        $("#addressFull").val(response.court.address);
                        $("#cityAddress").val(response.court.city_name);
                        $("#stateAddress").val(response.court.state);
                        $("#zipAddress").val(response.court.zip_code);
                        $("#unitSuite").val(response.court.unit);

                        $("#editLocationModal").modal('show');

                    } else {
                        return toastr.error(response.message);
                    }
                },
            });
        })

        $(".edit_location2").on("click", function(e) {
            e.preventDefault();

            $.ajax({
                url: "/subpoena-fetch-location-info",
                data: {
                    job_id: jobId,
                },
                type: "POST",
                beforeSend: function () {
                    openLoader();
                },
                complete: function () {
                    closeLoader();
                },
                success: function(response) {
                    if (response.success) {
                        $("#service_level2").val(response.location_info.attempt_type);
                        $("#addressType2").val(response.location_info.address_type);
                        $("#addressFull2").val(response.location_info.address);
                        $("#cityAddress2").val(response.location_info.city);
                        $("#stateAddress2").val(response.location_info.state);
                        $("#zipAddress2").val(response.location_info.zip_code);
                        $("#unitSuite2").val(response.location_info.unit);

                        if (response.location_info.address_type == 'Business') {
                            $("#businessName2").val(response.location_info.business_name);
                            $("#business-name-wrapper2").removeClass("d-none");
                        }

                        $("#editLocationModal2").modal('show');

                    } else {
                        return toastr.error(response.message);
                    }
                },
            });
        })

        $("#edit-default-fee").on('click', function(e) {
            e.preventDefault();
            $("#editDefaultFeeModal").modal('show');
        })

        $("#editDefaultFeeForm").on('submit', function(e) {
            e.preventDefault();

            var amount = $("#edit_default_fee_amount").val();

            $.ajax({
                url: "/edit-subpoena-default-fee",
                data: {
                    job_id: jobId,
                    amount: amount
                },
                type: "POST",
                beforeSend: function () {
                    openLoader();
                },
                success: function(response) {

                    if (response.success) {

                        $("#edit_default_fee_amount").val(amount);
                        $("#default-price strong").text('$' + parseFloat(amount).toFixed(2));
                        $(".order-total strong").text('$' + response.total);

                        $("#editDefaultFeeModal").modal('hide');

                        toastr.success(response.message);
                        location.reload();
                    } else {
                        return toastr.error(response.message);
                    }
                },
            });
        })

        $("#edit_fee_zip").on('blur', function(e) {
            e.preventDefault();

            var zip = $(this).val();

            if (zip != '') {
                var jobId = $('#job_id').val();

                $.ajax({
                    url: "/fetch-zip-price",
                    data: {
                        zipCode: zip,
                        jobId: jobId,
                        serviceId: $("#edit_service_fee").val()
                    },
                    type: "POST",
                    success: function(response) {

                        if (response.success) {
                            $("#edit_fee_amount").val(response.fee);
                        }
                    },
                });
            }
        })

        function resetEvent() {
            $(".edit-fee-btn").on('click', function(e) {
                e.preventDefault();

                editElement = $(this).parent().parent();
                editId = $(this).data('id');

                $.ajax({
                    url: "/fetch-fee-info",
                    data: {
                        id: editId,
                    },
                    type: "POST",
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: function(response) {

                        if (response.success) {
                            if( response.fee_info.type == '{{ \App\Models\OrderFee::TYPE_SERVICE }}' ) {
                                $("#edit_service_fee").val(response.fee_info.name);
                                if (response.fee_info.service_info.zip_required == 1) {
                                    $("#edit_fee_zip").val(response.fee_info.zip);
                                    $("#edit_fee_zip").removeClass('d-none');
                                } else {
                                    $("#edit_fee_zip").addClass('d-none');
                                    $("#edit_fee_zip").val('');
                                }
                                $("#edit_service_fee_quantity").val(response.fee_info.quantity);
                                $("#edit_fee_amount").val(response.fee_info.amount);

                                $("#editFeeModal").modal('show');
                            } else if ( response.fee_info.type == '{{ \App\Models\OrderFee::TYPE_STATUTORY }}' ) {
                                $("#statutory_paid_by_edit").val(response.fee_info.paid_by);
                                $("#statutory_for_edit").val(response.fee_info.for);
                                $("#statutory_to_edit").val(response.fee_info.to);
                                $("#statutory_person_name_edit").val(response.fee_info.person_name);
                                $("#statutory_check_edit").val(response.fee_info.check);
                                $("#fee_amount_statutory_edit").val(response.fee_info.amount);

                                $("#editStatutoryFeeModal").modal('show');
                            } else if ( response.fee_info.type == '{{ \App\Models\OrderFee::TYPE_VENDOR }}' ) {
                                $("#edit_vendor_fee_name").val(response.fee_info.name);
                                $("#edit_vendor_fee_quantity").val(response.fee_info.quantity);
                                $("#edit_vendor_fee_amount").val(response.fee_info.amount);

                                $("#editVendorFeeModal").modal('show');
                            }
                        } else {
                            return toastr.error(response.message);
                        }
                    },
                });
            })

            $(".delete-fee").on("click", function(e) {
                e.preventDefault();

                if (confirm("Are you sure you want to delete this fee?")) {
                    deleteElement = $(this).parent().parent();
                    deleteId = $(this).data('id');
                    deleteType = $(this).data('type');
                    var jobId = $('#job_id').val();

                    $.ajax({
                        url: "/delete-subpoena-fee",
                        data: {
                            id: deleteId,
                            job_id: jobId,
                            type: deleteType
                        },
                        type: "POST",
                        beforeSend: function () {
                            openLoader();
                        },
                        success: function(response) {

                            if (response.success) {
                                deleteElement.remove();

                                if( deleteType == '{{ \App\Models\OrderFee::TYPE_SERVICE }}' ) {
                                    $(".order-total strong").text("$" + response.total);
                                } else if( deleteType == '{{ \App\Models\OrderFee::TYPE_STATUTORY }}' ) {
                                    $(".order-total-statutory  strong").text("$" + response.total);
                                } else {
                                    $(".order-total-vendor strong").text("$" + response.total);
                                }

                                toastr.success(response.message);
                                location.reload();
                            } else {
                                return toastr.error(response.message);
                            }
                        },
                    });
                }
            })
        }

        resetEvent();

        $("#edit_service_fee").on('change', function(e) {
            var selectedOption = $(this).find(':selected');

            // Check the value of data-zip-required attribute
            zipRequired = selectedOption.data('zip-required');

            // Toggle the visibility of the fee_zip input field
            if (zipRequired) {
                $("#edit_fee_amount").val('');
                $('#edit_fee_zip').val('');
                $('#edit_fee_zip').removeClass('d-none');
            } else {
                $("#edit_fee_amount").val(selectedOption.data('price'));
                $('#edit_fee_zip').val('');
                $('#edit_fee_zip').addClass('d-none');
            }
        })

        $("#fee_name").on('change', function(e) {
            var selectedOption = $(this).find(':selected');

            // Check the value of data-zip-required attribute
            zipRequired = selectedOption.data('zip-required');

            if (zipRequired) {
                $("#fee_amount").val('');
                $('#fee_zip').removeClass('d-none');

                if ($("#fee_zip").val() != '') {
                    var jobId = $('#job_id').val();

                    $.ajax({
                        url: "/fetch-zip-price",
                        data: {
                            zipCode: $("#fee_zip").val(),
                            jobId: jobId,
                            serviceId: $("#fee_name").val()
                        },
                        type: "POST",
                        success: function(response) {

                            if (response.success) {
                                $("#edit_fee_amount").val(response.fee);
                            }
                        },
                    });
                }
            } else {
                $("#fee_amount").val(selectedOption.data('price'));
                $('#fee_zip').addClass('d-none');
            }
        })

        $("#fee_zip").on('blur', function(e) {
            e.preventDefault();
            var zip = $(this).val();

            if (zip != '') {
                var jobId = $('#job_id').val();

                $.ajax({
                    url: "/fetch-zip-price",
                    data: {
                        zipCode: zip,
                        jobId: jobId,
                        serviceId: $("#fee_name").val()
                    },
                    type: "POST",
                    success: function(response) {

                        if (response.success) {
                            $("#fee_amount").val(response.fee);
                        }
                    },
                });
            }
        })

        $(".process-order").on('click', function(e) {
            e.preventDefault();

            var orderId = $("#order_id").val();
            var jobId = $("#job_id").val();

            $.ajax({
                url: "/subpoena-process-single-order",
                data: {
                    order_id: orderId,
                    job_id: jobId
                },
                type: "POST",
                beforeSend: function () {
                    openLoader();
                },
                complete: function () {
                    closeLoader();
                },
                success: function(response) {

                    if (response.success) {
                        toastr.success(response.message);
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        return toastr.error(response.message);
                    }
                },
            });
        })

        $(".approve-fees").on('click', function(e) {
            e.preventDefault();

            $('.nav-link.active').removeClass('active');
            $('.tab-pane.active').removeClass('active show');

            $('button[href="#menu3"]').addClass('active');
            $('#menu3').addClass('active show');
        })

        function openFeeForm(e, type) {
            e.preventDefault();

            if (type == '{{ \App\Models\OrderFee::TYPE_SERVICE }}') {
                $(".add-fee-wrapper").removeClass('d-none');
            } else if(type == '{{ \App\Models\OrderFee::TYPE_STATUTORY }}') {
                $(".add-fee-wrapper-statutory").removeClass('d-none');
            } else {
                $(".add-fee-wrapper-vendor").removeClass('d-none');
            }
        }

        function closeFeeForm(type) {

            if (type == '{{ \App\Models\OrderFee::TYPE_SERVICE }}') {
                $(".add-fee-wrapper").addClass('d-none');
                resetAddFeeForm();
            } else if(type == '{{ \App\Models\OrderFee::TYPE_STATUTORY }}') {
                $(".add-fee-wrapper-statutory").addClass('d-none');
                resetStatutoryAddFeeForm();
            } else {
                $(".add-fee-wrapper-vendor").addClass('d-none');
                resetVendorAddFeeForm();
            }
        }

        function resetAddFeeForm() {
            $("#fee_name").val("");
            $("#fee_amount").val("");
            $("#fee_name").removeClass("is-invalid");
            $("#fee_amount").removeClass("is-invalid");
        }

        function resetStatutoryAddFeeForm() {
            $("#fee_name_statutory").val("");
            $("#fee_amount_statutory").val("");
            $("#fee_name_statutory").removeClass("is-invalid");
            $("#fee_amount_statutory").removeClass("is-invalid");
        }

        function resetVendorAddFeeForm() {
            $("#add-vendor-fees-name").val("");
            $("#add-vendor-fees-quantity").val("");
            $("#add-vendor-fees-server").val("");
            $("#add-vendor-fees-amount").val("");

            $("#add-vendor-fees-name").removeClass("is-invalid");
            $("#add-vendor-fees-quantity").removeClass("is-invalid");
            $("#add-vendor-fees-server").removeClass("is-invalid");
            $("#add-vendor-fees-amount").removeClass("is-invalid");
        }

        function openStatusForm1(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper-1").removeClass('d-none');
            $("#add-request-status-form-wrapper").addClass('d-none');
            $(".status-email-text").removeClass('d-none');
            $(".request-status-text").addClass('d-none');
            closeStatusEditRow();
        }

        function openRequestStatusForm(e) {
            e.preventDefault();
            $("#add-request-status-form-wrapper").removeClass('d-none');
            $("#add-status-job-form-wrapper-1").addClass('d-none');
            $(".status-email-text").addClass('d-none');
            $(".request-status-text").removeClass('d-none');
        }

        function closeRequestStatusForm(e) {
            e.preventDefault();
            $("#add-request-status-form-wrapper").addClass('d-none');
            resetAddRequestStatusForm();
        }

        function closeStatusForm1(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper-1").addClass('d-none');
            $("#child-status-parent-1").addClass('d-none');
            $('#add-status-job-form-wrapper-1 input').val('');
            $('#add-status-job-form-wrapper-1 option').prop('selected', false);
            $('#add-status-job-form-wrapper-1 input[type="checkbox"]').prop('checked', false);
            resetAddStatusForm();
        }

        function openStatusForm(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper").removeClass('d-none');
            $("#add-request-status-form-wrapper").addClass('d-none');
            $(".status-email-text").removeClass('d-none');
            $(".request-status-text").addClass('d-none');
            closeStatusEditRow();
        }

        function closeStatusForm(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper").addClass('d-none');
            $("#child-status-parent").addClass('d-none');
            $('#add-status-job-form-wrapper input').val('');
            $('#add-status-job-form-wrapper option').prop('selected', false);
            $('#add-status-job-form-wrapper input[type="checkbox"]').prop('checked', false);
            resetAddStatusForm();
        }

        function resetAddStatusForm() {
            $("#status-time").val("");
            $("#status-type").val("");
            $("#child-status-type").val("");
            $("#internal_office_note").val("");
            $("#related_orders").val("");
            tagify.removeAllTags();
        }

        function resetAddRequestStatusForm() {
            $("#request-status-date-1").val("");
            $("#request-status-time-1").val("");
            $("#request-status-timezone-1").val("");
            $("#request-status-type-1").val("");
            $("#request_related_orders").val("");
            $("#message_to_vendor").val("");
            tagify2.removeAllTags();
        }

        function resetAddStatusForm1() {
            $("#status-time-1").val("");
            $("#status-type-1").val("");
            $("#child-status-type-1").val("");
            $("#internal_office_note-1").val("");
            $("#related_orders-1").val("");
            tagify1.removeAllTags();

            
        }

        function closeChildStatus(suffix = "") {
            $(`#child-status-type${suffix}`).attr("required", false);
            $(`#child-status-parent${suffix}`).addClass("d-none");
            const $select = $(`#child-status-type${suffix}`);
            $select.empty();
            $('#child-status-name-edit-1').addClass('d-none');
            $('.child_status_name').val('');

            $(`#child-status-name-parent${suffix}`).addClass('d-none');
            $(`#child-status-name${suffix}`).val('');
        }

        function openChildStatus(data, suffix = "", childStatusId) {
            const $select = $(`#child-status-type${suffix}`);
            $select.empty();
            $select.append('<option value="">Select Addition Info</option>');
            $.each(data, function (index, item) {
                const isSelected = item.id === childStatusId ? "selected" : "";
                $select.append('<option value="' + item.id + '"' + isSelected + '>' + item.name + "</option>");
            });
            $(`#child-status-type${suffix}`).attr("required", true);
            $(`#child-status-parent${suffix}`).removeClass("d-none");

            $(`#child-status-name${suffix}`).val('');
        }

        function closeAdditionalInfo(suffix = "") {
            $(`#status_additional_info${suffix}`).attr("required", false);
            $(`#status_additional_info${suffix}`).attr("placeholder", "");
            $(`#status_additional_info${suffix}`).val("");
            $(`#status-additional-info${suffix}`).addClass("d-none");
        }

        function openAdditionalInfo(placeholder, required, suffix = "", additionalInfo="") {
            if (required) {
                $(`#status_additional_info${suffix}`).attr("required", true);
            }
            $(`#status_additional_info${suffix}`).attr("placeholder", placeholder);
            $(`#status_additional_info${suffix}`).val(additionalInfo);
            $(`#status-additional-info${suffix}`).removeClass("d-none");
        }

        $("#add-fee-btn-statutory").on('click', async function(e) {
            e.preventDefault();

            var errorMessages = '';

            if ($("#statutory_paid_by").val() == '') {
                errorMessages += "Paid By is required.<br>";
                $("#statutory_paid_by").addClass("is-invalid");
            } else {
                $("#statutory_paid_by").removeClass("is-invalid");
            }

            if ($("#statutory_for").val() == '') {
                errorMessages += "For field is required.<br>";
                $("#statutory_for").addClass("is-invalid");
            } else {
                $("#statutory_for").removeClass("is-invalid");
            }

            if ($("#statutory_to").val() == '') {
                errorMessages += "To field is required.<br>";
                $("#statutory_to").addClass("is-invalid");
            } else {
                $("#statutory_to").removeClass("is-invalid");
            }

            if ($("#statutory_person_name").val().trim() == '') {
                errorMessages += "Person Name field is required.<br>";
                $("#statutory_person_name").addClass("is-invalid");
            } else {
                $("#statutory_person_name").removeClass("is-invalid");
            }

            if ($("#fee_amount_statutory").val() == '') {
                errorMessages += "Amount is required.<br>";
                $("#fee_amount_statutory").addClass("is-invalid");
            } else {
                $("#fee_amount_statutory").removeClass("is-invalid");
            }

            if (errorMessages != '') {
                return toastr.error(errorMessages);
            }

            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/add-subpoena-new-fee",
                    data: {
                        paid_by: $("#statutory_paid_by").val(),
                        for: $("#statutory_for").val(),
                        to: $("#statutory_to").val(),
                        person_name: $("#statutory_person_name").val(),
                        check: $("#statutory_check").val(),
                        amount: $("#fee_amount_statutory").val(),
                        type: "{{ \App\Models\OrderFee::TYPE_STATUTORY }}",
                        job_id: $("#job_id").val(),
                        order_id: $("#order_id").val(),
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    success: function(response) {
                        if (response.success) {
                            let lastRow = $('.fee-summary #statutory-table tbody tr').not(':last')
                                .last();

                            if (lastRow.length) {
                                // If there's at least one <tr> other than the last one, append after it
                                lastRow.after(`
                                    <tr>
                                        <td>${$("#statutory_paid_by").val()}</td>
                                        <td>${$("#statutory_for").val()}</td>
                                        <td>${$("#statutory_to").val()}
                                            <span class="d-block mt-2"><strong>${'-' + $("#statutory_person_name").val()}</strong></span>
                                        </td>
                                        <td>${$("#statutory_check").val()}</td>
                                        <td class="text-right"><strong>${'$' + response.fee}</strong></td>
                                        <td>
                                            <a href="#" data-id="${response.id}"
                                                class="btn btn-sm btn-primary btn-sm editFeeBtn edit-fee-btn">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="#!" data-id="${response.id}" data-type="{{ \App\Models\OrderFee::TYPE_STATUTORY }}"
                                                class="btn btn-sm btn-danger btn-sm delete-fee">
                                                <i class="ti-close"></i>
                                            </a>    
                                        </td>
                                    </tr>
                                `);
                            } else {
                                // If there are no <tr> elements, just append to tbody
                                $('.fee-summary #statutory-table tbody').append(`
                                    <tr>
                                        <td>${$("#statutory_paid_by").val()}</td>
                                        <td>${$("#statutory_for").val()}</td>
                                        <td>${$("#statutory_to").val()}
                                            <span class="d-block mt-2"><strong>${'-' + $("#statutory_person_name").val()}</strong></span>
                                        </td>
                                        <td>${$("#statutory_check").val()}</td>
                                        <td class="text-right"><strong>${'$' + response.fee}</strong></td>
                                        <td></td>
                                    </tr>
                                `);
                            }

                            resetEvent();
                            $(".order-total-statutory strong").text("$" + response.total);
                            $(".grand-total strong").text("$" + response.grand_total);
                            closeFeeForm('{{ \App\Models\OrderFee::TYPE_STATUTORY }}');
                            toastr.success(response.message);
                        } else {
                            return toastr.error(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error("An error occurred while adding fee.");
                    },
                    complete: function () {
                        closeLoader();
                    }
                });
            } catch (error) {
                toastr.error("There was an error. Please try again.");
            }
        });

        $("#editVendorFeeForm").on('submit', async function(e) {
            e.preventDefault();

            var errorMessages = '';

            if ($("#edit_vendor_fee_name").val() == '') {
                errorMessages += "Description is required.<br>";
                $("#edit_vendor_fee_name").addClass("is-invalid");
            } else {
                $("#edit_vendor_fee_name").removeClass("is-invalid");
            }

            if ($("#edit_vendor_fee_quantity").val() == '') {
                errorMessages += "Quantity is required.<br>";
                $("#edit_vendor_fee_quantity").addClass("is-invalid");
            } else {
                $("#edit_vendor_fee_quantity").removeClass("is-invalid");
            }

            if ($("#edit_vendor_fee_amount").val() < 1) {
                errorMessages += "Amount is required.<br>";
                $("#edit_vendor_fee_amount").addClass("is-invalid");
            } else {
                $("#edit_vendor_fee_amount").removeClass("is-invalid");
            }

            if (errorMessages != '') {
                return toastr.error(errorMessages);
            }

            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/edit-subpoena-vendor-fee",
                    data: {
                        fee_name: $("#edit_vendor_fee_name").val(),
                        fee_quantity: $("#edit_vendor_fee_quantity").val(),
                        amount: $("#edit_vendor_fee_amount").val(),
                        type: "{{ \App\Models\OrderFee::TYPE_VENDOR }}",
                        id: editId,
                        job_id: $("#job_id").val(),
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    success: function(response) {
                        if (response.success) {

                            editElement.find('.fee_name').text(response.fee_info.service_info.name);
                            editElement.find('.quantity').text(response.fee_info.quantity);
                            editElement.find('.amount strong').text('$' + response.fee);
                            $(".order-total-vendor strong").text("$" + response.total);
                            
                            $("#editVendorFeeModal").modal('hide');
                            $('#editVendorFeeForm').trigger('reset');
                            toastr.success(response.message);
                            location.reload();
                        } else {
                            return toastr.error(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error("An error occurred while updating fee.");
                    }
                });
            } catch (error) {
                toastr.error("There was an error. Please try again.");
            }
        });

        $("#editStatutoryFeeForm").on('submit', async function(e) {
            e.preventDefault();

            var errorMessages = '';

            if ($("#statutory_paid_by_edit").val() == '') {
                errorMessages += "Paid by is required.<br>";
                $("#statutory_paid_by_edit").addClass("is-invalid");
            } else {
                $("#statutory_paid_by_edit").removeClass("is-invalid");
            }

            if ($("#statutory_for_edit").val() == '') {
                errorMessages += "For is required.<br>";
                $("#statutory_for_edit").addClass("is-invalid");
            } else {
                $("#statutory_for_edit").removeClass("is-invalid");
            }

            if ($("#statutory_to_edit").val() < 1) {
                errorMessages += "To is required.<br>";
                $("#statutory_to_edit").addClass("is-invalid");
            } else {
                $("#statutory_to_edit").removeClass("is-invalid");
            }

            if ($("#statutory_person_name_edit").val().trim() == '') {
                errorMessages += "Person Name field is required.<br>";
                $("#statutory_person_name_edit").addClass("is-invalid");
            } else {
                $("#statutory_person_name_edit").removeClass("is-invalid");
            }

            if ($("#fee_amount_statutory_edit").val() == '') {
                errorMessages += "Fee Amount is required.<br>";
                $("#fee_amount_statutory_edit").addClass("is-invalid");
            } else {
                $("#fee_amount_statutory_edit").removeClass("is-invalid");
            }

            if (errorMessages != '') {
                return toastr.error(errorMessages);
            }

            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/edit-subpoena-statutory-fee",
                    data: {
                        paid_by: $("#statutory_paid_by_edit").val(),
                        for: $("#statutory_for_edit").val(),
                        to: $("#statutory_to_edit").val(),
                        person_name: $("#statutory_person_name_edit").val(),
                        amount: $("#fee_amount_statutory_edit").val(),
                        check: $("#statutory_check_edit").val(),
                        type: "{{ \App\Models\OrderFee::TYPE_STATUTORY }}",
                        id: editId
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    success: function(response) {
                        if (response.success) {

                            editElement.find('.paid_by').text(response.fee_info.paid_by);
                            editElement.find('.for').text(response.fee_info.for);
                            editElement.find('.to').html(`${response.fee_info.to}<span class="d-block mt-2"><strong>${'-' + response.fee_info.person_name}</strong></span>`);
                            editElement.find('.check').text(response.fee_info.check);
                            editElement.find('.amount strong').text('$' + response.fee);
                            $(".order-total-statutory strong").text("$" + response.total);
                            
                            $("#editStatutoryFeeModal").modal('hide');
                            $('#editStatutoryFeeForm').trigger('reset');
                            toastr.success(response.message);
                        } else {
                            if(response.error !== null) {
                                return toastr.error(response.error);
                            } else {
                                return toastr.error(response.message);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error("An error occurred while updating fee.");
                    },
                    complete: function () {
                        closeLoader();
                    }
                });
            } catch (error) {
                toastr.error("There was an error. Please try again.");
            }
        });

        $("#editFeeForm").on('submit', async function(e) {
            e.preventDefault();

            var errorMessages = '';

            if ($("#edit_service_fee").val() == '') {
                errorMessages += "Fee Type is required.<br>";
                $("#edit_service_fee").addClass("is-invalid");
            } else {
                $("#edit_service_fee").removeClass("is-invalid");
            }

            if ($("#edit_service_fee_quantity").val() == '') {
                errorMessages += "Fee Quantity is required.<br>";
                $("#edit_service_fee_quantity").addClass("is-invalid");
            } else {
                $("#edit_service_fee_quantity").removeClass("is-invalid");
            }
            
            if ($("#edit_service_fee_quantity").val() < 1) {
                errorMessages += "Please enter a valid Fee Quantity.<br>";
                $("#edit_service_fee_quantity").addClass("is-invalid");
            } else {
                $("#edit_service_fee_quantity").removeClass("is-invalid");
            }
            
            if (zipRequired) {
                if ($("#edit_fee_zip").val() <= 1) {
                    errorMessages += "Fee Zip Code is required.<br>";
                    $("#edit_fee_zip").addClass("is-invalid");
                } else {
                    $("#edit_fee_zip").removeClass("is-invalid");
                }
            }
            
            if ($("#edit_fee_amount").val() == '') {
                errorMessages += "Fee Amount is required.<br>";
                $("#edit_fee_amount").addClass("is-invalid");
            } else {
                $("#edit_fee_amount").removeClass("is-invalid");
            }
            
            if (errorMessages != '') {
                return toastr.error(errorMessages);
            }
            
            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/edit-service-fee",
                    data: {
                        fee_name: $("#edit_service_fee").val(),
                        amount: $("#edit_fee_amount").val(),
                        fee_quantity: $("#edit_service_fee_quantity").val(),
                        fee_zip: $("#edit_fee_zip").val(),
                        type: "{{ \App\Models\OrderFee::TYPE_SERVICE }}",
                        id: editId
                    },
                    beforeSend: function() {
                        openLoader();
                    },
                    success: function(response) {
                        if (response.success) {
                            
                            editElement.find('.fee_name').text(response.fee_info.service_info.name);
                            editElement.find('.quantity').text(response.fee_info.quantity);
                            editElement.find('.amount strong').text('$' + response.fee);
                            
                            $(".order-total strong").text("$" + response.total);

                            $("#editFeeModal").modal('hide');
                            $('#editFeeForm').trigger('reset');
                            return toastr.success(response.message);
                        } else {
                            return toastr.error(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error("An error occurred while updating fee.");
                    }
                });
            } catch (error) {
                toastr.error("There was an error. Please try again.");
            }
        });

        $("#add-fee-btn").on('click', async function(e) {
            e.preventDefault();

            var errorMessages = '';

            if ($("#fee_name").val() == '') {
                errorMessages += "Fee Type is required.<br>";
                $("#fee_name").addClass("is-invalid");
            } else {
                $("#fee_name").removeClass("is-invalid");
            }

            if ($("#service_fee_quantity").val() == '') {
                errorMessages += "Fee Quantity is required.<br>";
                $("#service_fee_quantity").addClass("is-invalid");
            } else {
                $("#service_fee_quantity").removeClass("is-invalid");
            }

            if ($("#service_fee_quantity").val() < 1) {
                errorMessages += "Please enter a valid Fee Quantity.<br>";
                $("#service_fee_quantity").addClass("is-invalid");
            } else {
                $("#service_fee_quantity").removeClass("is-invalid");
            }

            if (zipRequired) {
                if ($("#fee_zip").val() <= 1) {
                    errorMessages += "Fee Zip Code is required.<br>";
                    $("#fee_zip").addClass("is-invalid");
                } else {
                    $("#fee_zip").removeClass("is-invalid");
                }
            }

            if ($("#fee_amount").val() == '') {
                errorMessages += "Fee Amount is required.<br>";
                $("#fee_amount").addClass("is-invalid");
            } else {
                $("#fee_amount").removeClass("is-invalid");
            }

            if (errorMessages != '') {
                return toastr.error(errorMessages);
            }

            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/add-subpoena-new-fee",
                    data: {
                        fee_name: $("#fee_name").val(),
                        amount: $("#fee_amount").val(),
                        fee_quantity: $("#service_fee_quantity").val(),
                        fee_zip: $("#fee_zip").val(),
                        order_id: $("#order_id").val(),
                        type: "{{ \App\Models\OrderFee::TYPE_SERVICE }}",
                        job_id: $("#job_id").val()
                    },
                    success: function(response) {
                        if (response.success) {
                            $('.fee-summary #service-table tbody tr').not(':last').last().after(`
                                <tr>
                                    <td>${response.serviceName}</td>
                                    <td>${$("#service_fee_quantity").val()}</td>
                                    <td class="text-right"><strong>$${response.fee}</strong></td>
                                    <td>
                                        <a href="#" data-id="${response.id}"
                                            class="btn btn-sm btn-primary btn-sm editFeeBtn edit-fee-btn">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="#!" data-id="${response.id}" data-type="{{ \App\Models\OrderFee::TYPE_SERVICE }}"
                                            class="btn btn-sm btn-danger btn-sm delete-fee">
                                            <i class="ti-close"></i>
                                        </a>
                                    </td>
                                </tr>
                            `);

                            resetEvent();

                            $(".order-total strong").text("$" + response.total);
                            closeFeeForm('{{ \App\Models\OrderFee::TYPE_SERVICE }}');
                            toastr.success(response.message);
                            location.reload();
                        } else {
                            return toastr.error(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error("An error occurred while adding fee.");
                    }
                });
            } catch (error) {
                toastr.error("There was an error. Please try again.");
            }
        });

        const statusMap = {
            'add-status-btn': '',
            'add-status-btn-1': '-1',
            'add-status-btn-2': '-2',
            'add-status-btn-3': '-3',
            'add-status-btn-4': '-4'
        };

        $(".editBtn").on('click', function (e) {
            e.preventDefault();

            const btnId = $(this).attr('id');
            let order_id = "{{$order->order->id}}";
            const suffix = statusMap[btnId] ?? '';
            let errorMessages = "";

            const validateField = (selector, message) => {
                const field = $(selector + suffix);
                if (field.prop("required") && !field.val()) {
                    errorMessages += `${message}<br>`;
                    field.addClass("is-invalid");
                } else {
                    field.removeClass("is-invalid");
                }
            };

            validateField("#status-time", "Date/Time is required.");
            validateField("#status-date", "Date is required.");
            validateField("#status-timezone", "Timezone is required.");
            validateField("#address_status", "Address is required.");
            validateField("#status-type", "Status is required.");
            validateField("#status_by", "Status By is required.");
            validateField("#status_additional_info", "Enter Name Of Person.");

            if (errorMessages) {
                toastr.error(errorMessages);
                return;
            }

            const selectedOption = $("#status-type" + suffix).find("option:selected");
            const optgroupLabel = selectedOption.closest("optgroup").attr("label");
            $("#add-status-job-form-modal").find("input, select, textarea").val("");
            $("#servee-image").html("");

            $.ajax({
                type: "POST",
                url: "/subpoena-check-status-type",
                data: { statusId: $("#status-type" + suffix).val(), order_id : order_id },
                beforeSend: openLoader,
                complete: closeLoader,
                success: (response) => {
                    if (response.data.type == '{{ \App\Models\SubpoenaStatus::STATUS_PENDING }}'
                        || response.data.type == '{{ \App\Models\SubpoenaStatus::STATUS_EXECUTED }}'
                    ) {
                        if(response.data.additional_service_information_modal == 'show'){
                            $('#modal-title').text(response.data.additional_service_information_model_heading)
                            $(".complete-job-section").find('input').attr('required', false).end().hide();
                            $("#serveeInfoModal").modal(response.data.additional_service_information_modal);
                            response.data.mailed_date_show == 1 ? 
                            $('.mailed-on-date').show() : $('.mailed-on-date').hide();
                            response.data.mailed_date_required == 1 ? 
                            $('.mailed-on-date').find('input, select, textarea').attr('required', true) : 
                            $('.mailed-on-date').find('input, select, textarea').attr('required', false);

                            response.data.mailed_from_city_show == 1 ? 
                            $('.servee-mailing-city').show() : $('.servee-mailing-city').hide();
                            response.data.mailed_from_city_required == 1 ?
                            $('.servee-mailing-city').find('input, select, textarea').attr('required', true) :
                            $('.servee-mailing-city').find('input, select, textarea').attr('required', false);

                            response.data.servee_personal_info_show == 1 ? 
                            $('.servee_personal_info').show() : $('.servee_personal_info').hide();
                            response.data.servee_personal_info_required == 1 ?
                            $('.servee_personal_info').find('input, select, textarea').attr('required', true) :
                            $('.servee_personal_info').find('input, select, textarea').attr('required', false);

                            response.data.servee_personal_info_show == 1 ? 
                            $('#registered-agent').val($('#status_additional_info'+suffix).val()) : '';

                            response.data.title_relationship_show == 1 ? 
                            $('.servee-title-relationship').show() : $('.servee-title-relationship').hide();
                            response.data.title_relationship_required == 1 ?
                            $('.servee-title-relationship').find('input, select, textarea').attr('required', true) :
                            $('.servee-title-relationship').find('input, select, textarea').attr('required', false);

                            response.data.description_show == 1 ? 
                            $('.other-info').show() : $('.other-info').hide();
                            response.data.description_required == 1 ?
                            $('.other-info').find('input, select, textarea').attr('required', true) :
                            $('.other-info').find('input, select, textarea').attr('required', false);
                            $('#other').attr('placeholder', response.data.description_title);

                            response.data.photo_required == 1 ?
                            $('.servee_image').find('input, select, textarea').attr('required', true) :
                            $('.servee_image').find('input, select, textarea').attr('required', false);

                            $('.servee_image label').text(response.data.photo_label);

                            response.data.skip_button_show == 1 ? 
                            $('.add_skip').show() : $('.add_skip').hide();

                            $('#suffix').val(suffix);
                            return false;
                        }else{
                            addStatus(suffix);
                            return false;
                        }
                    }

                    statusForm = suffix;
                    $("#servee_mailing_date").val($("#status-time" + suffix).val().split('T')[0]);

                    let selectedOptionText = selectedOption.text().trim();
                    $(".complete-job-section").find('input').attr('required', false).end().hide();

                    $(".servee_image").hide();

                    if (orderType == '{{ \App\Models\order::TYPE_PROCESS_SERVING }}' &&
                        response.data.type == '{{ \App\Models\SubpoenaStatus::STATUS_COMPLETED }}') {
                        $("#completeServingModal").modal('show');
                        return;
                    }

                    $(".serve-mail, .serve-no-mail").hide().find('input, select').attr('required', false);

                    if (response.data.type == '{{ \App\Models\SubpoenaStatus::STATUS_COMPLETED }}') {
                        $(".serve-no-mail, .serve-mail, .other-info").hide().find('input, select').attr('required', false);
                        $("#servee-title").parent().hide();
                        $("#servee-title").attr('required', false);
                        $(".complete-job-section").find('input').not(
                            '#witness_public_entity').attr('required', true);
                        $(".complete-job-section").show();
                    }
                   

                    $("#registered-agent").parent().hide();
                    $("#registered-agent").attr('required', false);
                    $('.add_skip').hide();
                    $('#suffix').val(suffix);
                    $("#serveeInfoModal").modal('show');
                },
                error: () => toastr.error("There was an error. Please try again"),
            });
        });


        var statusByType = '';

        async function addStatus(statusForm) {
            var serveeFormData = $("#add-status-job-form-modal").serializeArray();
            var file = new FormData($("#add-status-job-form-modal")[0]);
            var formSelector = "#add-status-job-form" + statusForm;
            var formData = $(formSelector).serializeArray();
            
            // Merge the two serialized form data arrays into a single object
            var mergedData = {};
            $.each(serveeFormData, function(_, field) {
                mergedData[field.name] = field.value;
            });
            $.each(formData, function(_, field) {
                mergedData[field.name] = field.value;
            });
            file.forEach((value, key) => {
                if (value instanceof File) {
                    mergedData[key] = value;
                }
            });

            mergedData['status_by_type'] = statusByType;
            var finalFormData = new FormData();
            for (let key in mergedData) {
                finalFormData.append(key, mergedData[key]);
            }

            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/create-subpoena-order-status",
                    data: finalFormData,
                    contentType: false,
                        processData: false,
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    }
                });

                if (response.status) {

                    if (response.statusData.type === '{{ \App\Models\SubpoenaStatus::STATUS_COMPLETED }}' &&
                        response.pos_name !== '') {
                        try {

                            const pdfName = btoa(response.pos_name);
                            const signatureName = btoa(response.signature_name);
                            // Fetch the PDF and signature from your API
                            const pdfUrl = `{{ url('get-s3-by-document-type') }}/${pdfName}/pdf`;
                            const signatureUrl = `{{ url('get-s3-by-document-type') }}/${signatureName}/png`;

                            // Fetch the PDF from the API
                            const pdfResponse = await fetch(pdfUrl);
                            const pdfBytes = await pdfResponse.arrayBuffer();

                            // Load the PDF using pdf-lib
                            const pdfDoc = await PDFLib.PDFDocument.load(pdfBytes);
                            const pages = pdfDoc.getPages();
                            const firstPage = pages[0];

                            // Fetch the signature image from the API
                            const signatureResponse = await fetch(signatureUrl);
                            const signatureImage = await signatureResponse.arrayBuffer();
                            const signatureImageEmbed = await pdfDoc.embedPng(signatureImage);

                            // Define the position where the signature will be placed
                            const signatureWidth = 150; // adjust as necessary
                            const signatureHeight = 50; // adjust as necessary
                            const xPosition = 320; // X coordinate for the signature
                            const yPosition = 65; // Y coordinate for the signature

                            // Add the signature to the first page of the PDF
                            firstPage.drawImage(signatureImageEmbed, {
                                x: xPosition,
                                y: yPosition,
                                width: signatureWidth,
                                height: signatureHeight
                            });

                            // Save the modified PDF
                            const modifiedPdfBytes = await pdfDoc.save();

                            // Upload the modified PDF back to S3
                            await uploadToS3(response.pos_name, modifiedPdfBytes);

                            toastr.success('Signature added to the PDF successfully.');

                            if (response.statusOptions !== '') {
                                $("#status-type").html(response.statusOptions);
                                $("#status-type-1").html(response.statusOptions);
                            }

                            var html = '<tr><td>' + response.date + '</td><td>' + response.statusName + '<br>' +
                                response.serveeInfo +
                                '</td><td>' + response.reltedOrders + '</td><td>' + response.note +
                                '</td><td></td></tr>';

                            $("#add-status-job-form-wrapper").addClass('d-none');
                            $("#add-status-job-form-wrapper-1").addClass('d-none');
                            resetAddStatusForm();
                            resetAddStatusForm1();
                            resetAddStatusForm3();
                            resetAddStatusForm4();
                            $("#serveeInfoModal").modal('hide');

                            window.location.reload();
                        } catch (error) {
                            closeLoader();
                            toastr.error('Failed to add signature to the PDF.');
                        }
                    } else {
                        toastr.success(response.message);

                        if (response.statusOptions !== '') {
                            $("#status-type").html(response.statusOptions);
                            $("#status-type-1").html(response.statusOptions);
                        }

                        var html = '<tr><td>' + response.date + '</td><td>' + response.statusName + '<br>' +
                            response.serveeInfo +
                            '</td><td>' + response.reltedOrders + '</td><td>' + response.note +
                            '</td><td></td></tr>';

                        $("#add-status-job-form-wrapper").addClass('d-none');
                        $("#add-status-job-form-wrapper-1").addClass('d-none');

                        resetAddStatusForm();
                        resetAddStatusForm1();
                        resetAddStatusForm3();
                        resetAddStatusForm4();
                        $("#serveeInfoModal").modal('hide');

                        window.location.reload();
                    }
                } else {
                    closeLoader();
                    toastr.error(response.message);
                }
            } catch (error) {
                closeLoader();
                if (error.responseJSON && error.responseJSON.message) {
                    toastr.error(error.responseJSON.message);
                } else {
                    toastr.error("There was an error. Please try again.");
                }
            }
        }

        async function uploadToS3(fileName, pdfBytes) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const formData = new FormData();
            formData.append('file', new Blob([pdfBytes], {
                type: 'application/pdf'
            }));
            formData.append('fileName', fileName);

            await fetch('/upload-to-s3', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Add CSRF token to the request headers
                },
                body: formData
            });
        }


        $("#add-status-job-form-modal").on('submit', function(e) {
            e.preventDefault();
            var functionName = $("#add-status-job-form-modal [name='to_function']").val();
            var formData = $("#add-status-job-form-modal [name='form_data']").val();
            var suffix = $('#suffix').val();
            if(formData != ''){
                var parsedFormData = JSON.parse(formData);
            }
            var rowId = $("#add-status-job-form-modal [name='row_id']").val();
            if(functionName == 'editStatus'){
                editStatus(suffix, parsedFormData, rowId);
            }else{
                addStatus(suffix);
            }
            
        })

        $("#add-status-serving-modal").on('submit', function(e) {
            e.preventDefault();
            var functionName = $("#add-status-serving-modal [name='to_function']").val();
            var formData = $("#add-status-job-form-modal [name='form_data']").val();
            if(formData != ''){
                var parsedFormData = JSON.parse(formData);
            };
            var rowId = $("#add-status-job-form-modal [name='row_id']").val();
            if(functionName == 'editStatus'){
                editStatus(statusForm, parsedFormData, rowId);
            }else{
                addStatus(statusForm);
            }
        })

        function addAndSkip(event){
            event?.preventDefault();
            $('#serveeInfoModal').find('input').removeAttr('required');
            $('#serveeInfoModal').find('select').removeAttr('required');
            $('.serve-mail').find('input, select, textarea').val('');
            $('.serve-no-mail').find('input, select, textarea').val('');
            $('.other-info').find('input').val('');
            $('.servee_image').find('input').val('');
            $('#add-status-job-form-modal').submit();
        }

        $("#status-type, #status-type-1, #status-type-2, #status-type-3, #status-type-4").on('change', function(e) {
            e.preventDefault();
            const id = $(this).attr('id');
            const value = $(this).val();
            let order_id = "{{$order->order->id}}";
            var status_name_text = $(this).find(':selected').text().trim();
            const statusMap = {
                'status-type-1': '1',
                'status-type-2': '2',
                'status-type-3': '3',
                'status-type-4': '4',
                'status-type': ''
            };
            const statusKey = statusMap[id] ?? '';

            if(value != ''){

                $('#status-name-parent' + (statusKey ? '-' + statusKey : '')).removeClass('d-none');
                $('#status-name' + (statusKey ? '-' + statusKey : '')).val(status_name_text);

            }else{
                $('#status-name-parent' + (statusKey ? '-' + statusKey : '')).addClass('d-none');
                $('#status-name' + (statusKey ? '-' + statusKey : '')).val('');

                $('#child-status-parent' + (statusKey ? '-' + statusKey : '')).addClass('d-none');
                $('#child-status-type' + (statusKey ? '-' + statusKey : '')).val('').attr("required", false);

                $('#child-status-name-parent' + (statusKey ? '-' + statusKey : '')).addClass('d-none');
                $('#child-status-name' + (statusKey ? '-' + statusKey : '')).val('');
            }

            $.ajax({
                type: "GET",
                url: "/subpoena-process-server-child-types/" + $(this).val() + "?order_id="+ order_id,
                beforeSend: function () {
                    openLoader();
                },
                complete: function () {
                    closeLoader();
                },
                success: (response) => {

                    updatedStatusFields(response, id);

                    if(response.statusInfo.type == 'executed' || response.statusInfo.type == 'pending'){
                        $('#address_status' + (statusKey ? '-' + statusKey : '') + ' option:eq(1)').prop('selected', true);
                    }else{
                        $('#address_status' + (statusKey ? '-' + statusKey : '') + ' option:eq(1)').prop('selected', false);
                    }

                    if (response.status) {
                        closeAdditionalInfo(statusKey ? `-${statusKey}` : '');
                        openChildStatus(response.data, statusKey ? `-${statusKey}` : '');
                    } else if (response.statusInfo.type === "executed") {
                        closeChildStatus(statusKey ? `-${statusKey}` : '');

                        if (response.statusInfo.additional_info_placeholder) {
                            openAdditionalInfo(response.statusInfo.additional_info_placeholder, response.statusInfo.required, statusKey ? `-${statusKey}` : '');
                        } else {
                            closeAdditionalInfo(statusKey ? `-${statusKey}` : '');
                        }
                    }
                    if(response.status == false){
                        closeChildStatus(statusKey ? `-${statusKey}` : '');
                    }
                    
                },
                error: () => {
                    toastr.error("There was an error. Please try again");
                },
            });
        })
        const statusInfoName = {
            "Assignment Received":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:true,checked:true},email_note:{disabled:true,checked:false}},
            "Order Information:":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Dispatched To":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:true,checked:true},email_note:{disabled:true,checked:false}},
            "Documents in Transit":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Order Received":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Order Pending":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:true,checked:true},email_note:{disabled:true,checked:false}},
            "Status Update:":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Documents filed and Issued by Court Clerk.":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Job on hold.":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Document(s) Rejected by Court Clerk.":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Order Removed From Hold":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:true,checked:true},email_note:{disabled:true,checked:false}},
            "Status of Assignment Sent via email":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:true,checked:true},email_note:{disabled:true,checked:false}},
            "The Records Custodian is not in at this time per non-authorized co-worker.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Per Records Custodian, the requested records are not available at this time as they do not exist in our files or have been destroyed in accordance with our records retention policy.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Per Records Custodian, the requested documents contain sensitive or confidential information protected by law, and we cannot release them without further legal authority or a court order.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Per Records Custodian, the subpoena is too broad and lacks specificity regarding the documents being requested. Please provide more detailed information on the records sought.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Per Records Custodian, the requested records are subject to a protective order or court seal, and we are not authorized to release them.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Per Records Custodian, we require a signed consent or authorization from the individual whose records are being requested to release these documents.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Per Records Custodian, the documents requested are not within our custody or control; they are managed by another entity or department.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "The subject is not home per co-occupant.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "The subject is not in at business address per co-worker.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "The subject is not in at business address per security.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "The subject is not in at business address per employer":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "There is no access to this business address.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "There is no access to this residence address.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "There is no access to this gated community.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "There is no access to the front door at residence address, dogs on duty.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "There is no answer at the provided business address.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "There is no answer at the provided residence address.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "This is a multi-Unit Building. Unable to gain access.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Assignment Complete":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:true}},
            "Assignment completed, automated email sent.":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:true,checked:true},email_note:{disabled:true,checked:false}},
            "Documents Posted":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:true,checked:true}},
            "Documents Mailed":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:true,checked:true}},
            "Personally Served":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:true,checked:true}},
            "Personally Served, Registered Agent":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:true,checked:true}},
            "Sub-Served on Co-Occupant":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:true,checked:true}},
            "Sub-Served on Person in Charge":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:true,checked:true}},
            "Sub-Served on Spouse":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:true,checked:true}},
            "The address given does not exist.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "The subject is no longer at this business address.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "This business address is vacant.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "This residence address is vacant.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Order Closed-Additional Information.":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Proof emailed to the customer":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Cancelled by Customer.":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Cancelled by Agency":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Completed, additional info:":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Complete Billing.":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:true,checked:true},email_note:{disabled:true,checked:false}},
            "The provided address does not exist.":{field_attempt:{disabled:false,checked:true},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
            "Proof emailed to customer":{field_attempt:{disabled:false,checked:false},internal_office_note:{disabled:false,checked:false},email_note:{disabled:false,checked:false}},
        };
        function updatedStatusFields(response, id){
            const surffix = id == 'status-type-1' ? '-1' : 
                            id == 'status-type-2' ? '-2' :
                            id == 'status-type-3' ? '-3' :
                            id == 'status-type-4' ? '-4' : '';
            const statusInfo = statusInfoName[response.statusInfo.name] || {};

            $(`#field_attempt${surffix}`).prop('disabled',statusInfo.field_attempt?.disabled || false)
                                         .prop('checked',statusInfo.field_attempt?.checked || false);
            $(`#internal_office_note${surffix}`).prop('disabled',statusInfo.internal_office_note?.disabled || false)
                                                .prop('checked',statusInfo.internal_office_note?.checked || false);
            $(`#email_note${surffix}`).prop('disabled',statusInfo.email_note?.disabled || false)
                                      .prop('checked',statusInfo.email_note?.checked || false);
        }

        function updatedStatusFieldsEdit(response, id = '-edit-1'){
            const surffix = id;
            const statusInfo = statusInfoName[response.name] || {};

            $(`#field_attempt${surffix}`).prop('disabled',statusInfo.field_attempt?.disabled || false)
                                         .prop('checked',statusInfo.field_attempt?.checked || false);
            $(`#internal_office_note${surffix}`).prop('disabled',statusInfo.internal_office_note?.disabled || false)
                                                .prop('checked',statusInfo.internal_office_note?.checked || false);
            $(`#email_note${surffix}`).prop('disabled',statusInfo.email_note?.disabled || false)
                                      .prop('checked',statusInfo.email_note?.checked || false);
        }

        $("#child-status-type-1").on('change',function(){
            var selectedText = $(this).find("option:selected").text();
            $('#child-status-name-parent-1').removeClass('d-none')
            $('#child-status-name-1').val(selectedText);
           
        });
        $("#child-status-type").on('change',function(){
            var selectedText = $(this).find("option:selected").text();
            $('#child-status-name-parent').removeClass('d-none')
            $('#child-status-name').val(selectedText);
           
        });
        $("#child-status-type-3").on('change',function(){
            var selectedText = $(this).find("option:selected").text();
            $('#child-status-name-parent-3').removeClass('d-none')
            $('#child-status-name-3').val(selectedText);
           
        });
        $("#child-status-type-2").on('change',function(){
            var selectedText = $(this).find("option:selected").text();
            $('#child-status-name-parent-2').removeClass('d-none')
            $('#child-status-name-2').val(selectedText);
           
        });
        $("#child-status-type-4").on('change',function(){
            var selectedText = $(this).find("option:selected").text();
            $('#child-status-name-parent-4').removeClass('d-none')
            $('#child-status-name-4').val(selectedText);
           
        });

        function openStatusForm3(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper-3").removeClass('d-none');
            $("#add-request-status-form-wrapper").addClass('d-none');
            $(".status-email-text").removeClass('d-none');
            $(".request-status-text").addClass('d-none');
            closeStatusEditRow();
        }
        function openStatusForm2(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper-2").removeClass('d-none');
            $("#add-request-status-form-wrapper").addClass('d-none');
            $(".status-email-text").removeClass('d-none');
            $(".request-status-text").addClass('d-none');
            closeStatusEditRow();
        }
        function openStatusForm4(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper-4").removeClass('d-none');
            $("#add-request-status-form-wrapper").addClass('d-none');
            $(".status-email-text").removeClass('d-none');
            $(".request-status-text").addClass('d-none');
            closeStatusEditRow();
        }
        function closeStatusForm3(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper-3").addClass('d-none');
            $("#child-status-parent-3").addClass('d-none');
            $('#add-status-job-form-wrapper-3 input').val('');
            $('#add-status-job-form-wrapper-3 option').prop('selected', false);
            $('#add-status-job-form-wrapper-3 input[type="checkbox"]').prop('checked', false);
            resetAddStatusForm();
        }
        function closeStatusForm2(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper-2").addClass('d-none');
            $("#child-status-parent-2").addClass('d-none');
            $('#add-status-job-form-wrapper-2 input').val('');
            $('#add-status-job-form-wrapper-2 option').prop('selected', false);
            $('#add-status-job-form-wrapper-2 input[type="checkbox"]').prop('checked', false);
            resetAddStatusForm();
        }
        function closeStatusForm4(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper-4").addClass('d-none');
            $("#child-status-parent-4").addClass('d-none');
            $('#add-status-job-form-wrapper-4 input').val('');
            $('#add-status-job-form-wrapper-4 option').prop('selected', false);
            $('#add-status-job-form-wrapper-4 input[type="checkbox"]').prop('checked', false);
            resetAddStatusForm();
        }
        function resetAddStatusForm3() {
            $("#status-time-1").val("");
            $("#status-type-1").val("");
            $("#child-status-type-1").val("");
            $("#internal_office_note-1").val("");
            $("#related_orders-1").val("");
            tagify1.removeAllTags();

            
        }
        function resetAddStatusForm4() {
            $("#status-time-1").val("");
            $("#status-type-1").val("");
            $("#child-status-type-1").val("");
            $("#internal_office_note-1").val("");
            $("#related_orders-1").val("");
            tagify1.removeAllTags();

            
        }

        $("#status_by, #status_by-1, #status_by-2, #status_by-3, #status_by-4").on("change", function(e) {
            e.preventDefault();
            statusByType = $(this).find(':selected').data('type');
        });

    </script>

    <script type="text/javascript">
        $(function() {
            $('input[name="payment_status"]').on('change', function() {
                if ($(this).val() === 'paid') {
                    $('#public_entity_amount_container').addClass('d-none');
                    $('#public_entity_amount').attr('required', false);
                    $('#amount-container').removeClass('d-none');
                    $('#paid_amount').attr('required', true);
                } else if ($(this).val() === 'witness_public_entity') {
                    $('#amount-container').addClass('d-none');
                    $('#paid_amount').attr('required', false);
                    $('#public_entity_amount_container').removeClass('d-none');
                    $('#public_entity_amount').attr('required', true);
                } else {
                    $('#amount-container').addClass('d-none');
                    $('#paid_amount').attr('required', false);
                    $('#public_entity_amount_container').addClass('d-none');
                    $('#public_entity_amount').attr('required', false);
                }
            });

            $('#editModal').on('hidden.bs.modal', function() {
                $('input[name="overrideHeader"]').prop('checked', false);
            });

            $(".notes").on('blur', function(e) {
                e.preventDefault();

                var notes = $(this).val();
                var jobId = $(this).next('.job_id').val();

                $.ajax({
                    type: "POST",
                    url: "{{ route('add_notes_to_jobs') }}",
                    data: {
                        notes: notes,
                        jobId: jobId
                    },
                    success: (response) => {
                        $(".notes").val(notes);
                    },
                    error: () => {
                        toastr.error("There was an error please try again");
                    },
                });
            })

            $(".court-print-service-copy").on('click', function(e) {
                e.preventDefault();

                var link = "{{ route('subpoena_print_service_copy', ['job_number' => $order->job_id ?? 'N/A']) }}";
                let serverId = $("#server_id").val();
                let byType = $("#server_id option:selected").data('type');
                let tab = '{{\App\Models\Document::COURT_DISPATCH}}';
                let _token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    type: "POST",
                    url: link,
                    data: {
                        _token: _token,
                        serverId: serverId,
                        jobId: "{{ $order->job_id }}",
                        byType: byType,
                        tab : tab
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: (response) => {
                        if(response.status == true){
                            window.open(response.service_link);
                        }else {
                            toastr.error('Invalid response data format');
                        }
                        window.location.reload();
                    },
                    error: () => {
                        toastr.error("Service Copy could not be generated");
                    },
                });
            });

            $(".serviceDisatch-print-service-copy").on('click', function(e) {
                e.preventDefault();

                var link = "{{ route('subpoena_print_service_copy', ['job_number' => $order->job_id ?? 'N/A']) }}";
                let serverId = $("#server_id2").val();
                let byType = $("#server_id2 option:selected").data('type');
                let tab = '{{\App\Models\Document::SERVICE_DISPATCH}}';
                let _token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    type: "POST",
                    url: link,
                    data: {
                        _token: _token,
                        serverId: serverId,
                        jobId: "{{ $order->job_id }}",
                        byType: byType,
                        tab : tab
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: (response) => {
                        if(response.status == true){
                            window.open(response.service_link);
                        }else {
                            toastr.error('Invalid response data format');
                        }
                        window.location.reload();
                    },
                    error: () => {
                        toastr.error("Service Copy could not be generated");
                    },
                });
            })

            $("#generate-service-copy, #generate-service-copy2").on('click', function(e) {
                e.preventDefault();

                var link = $(this).attr('href');
                var  id = $(this).attr('id');

                var dispatch_type = '';
                if(id == 'generate-service-copy'){
                    dispatch_type = '{{\App\Models\Document::COURT_DISPATCH}}';
                }else if(id == 'generate-service-copy2'){
                    dispatch_type = '{{\App\Models\Document::SERVICE_DISPATCH}}';
                }

                $.ajax({
                    type: "GET",
                    url: link,
                    data :{dispatch_type:dispatch_type},
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: (response) => {
                        if (response.status) {
                            var html = "<a target='_blank' href=" + response.service_link +
                                ">" + response
                                .service_name + "</a>";

                            if(id == 'generate-service-copy'){
                                $("#service-copy").html(html);
                            }else if(id == 'generate-service-copy2'){
                                $("#service-copy2").html(html);
                            }
                            $('.print-service-copy').removeClass('disabled').prop('disabled', false);
                            toastr.success("Service Copy generated successfully");
                        } else {
                            $("#secureDocModel").modal('show');
                            toastr.error(response.message);
                        }
                        window.location.reload();
                    },
                    error: () => {
                        closeLoader();
                        $("#secureDocModel").modal('show');
                        toastr.error("Service Copy could not be generated");
                    },
                });
            })

            $("#dispatch-button").on('click', function(e) {
                e.preventDefault();

                let serverId = $("#server_id").val();
                let byType = $("#server_id option:selected").data('type');
                let tab = '{{\App\Models\Document::COURT_DISPATCH}}';
                let _token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: "{{ route('subpoenaDispatchJob') }}",
                    method: 'POST',
                    data: {
                        _token: _token,
                        serverId: serverId,
                        jobId: "{{ $order->job_id }}",
                        byType: byType,
                        tab : tab
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: function(response) {
                        $("#dispatch-button").attr('disabled', true);
                        toastr.success("The order has been dispatched successfully");
                        window.location.reload();
                    },
                    error: function(error) {
                        closeLoader();
                        toastr.error(error);
                    }
                });
            })

            $("#dispatch-button2").on('click', function(e) {
                e.preventDefault();

                let serverId = $("#server_id2").val();
                let byType = $("#server_id2 option:selected").data('type');
                let tab = '{{\App\Models\Document::SERVICE_DISPATCH}}';
                let _token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: "{{ route('subpoenaDispatchJob') }}",
                    method: 'POST',
                    data: {
                        _token: _token,
                        serverId: serverId,
                        jobId: "{{ $order->job_id }}",
                        byType: byType,
                        tab : tab
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: function(response) {
                        $("#dispatch-button").attr('disabled', true);
                        toastr.success("The order has been dispatched successfully");
                        window.location.reload();
                    },
                    error: function(error) {
                        closeLoader();
                        toastr.error(error);
                    }
                });
            })

            $("#server_id").on('change', function(e) {
                e.preventDefault();

                var serverId = $(this).val();

                if (serverId !== '') {
                    var vendor_id = {!! json_encode($order->court_dispatch_vendor_id) !!};
                    if(!vendor_id){
                        $("#dispatch-button").attr('disabled', false);
                    }
                } else {
                    $("#dispatch-button").attr('disabled', true);
                }
            });

            $("#server_id2").on('change', function(e) {
                e.preventDefault();

                var serverId = $(this).val();

                if (serverId !== '') {
                    var vendor_id = {!! json_encode($order->vendor_id) !!};
                    if(!vendor_id){
                        $("#dispatch-button2").attr('disabled', false);
                    }
                } else {
                    $("#dispatch-button2").attr('disabled', true);
                }
            });

            $(document).ready(function() {
                var date = $('#status_by_date').val();
                const statusByDate = new Date(date);

                // Initialize Select2 with tagging
                $('#address').select2({
                    tags: true, // Enables adding custom input
                    placeholder: 'Select or enter an address',
                    allowClear: true,
                    width: '100%',
                });

                $('#servee_name').select2({
                    tags: true, // Enables adding custom input
                    placeholder: 'Select or enter Servee Name',
                    allowClear: true,
                    width: '100%',
                });

                $("#draggable-rows").sortable({
                    update: function (event, ui) {
                        // Get the updated order of rows
                        let orderedIds = $("#draggable-rows")
                            .children("tr")
                            .map(function () {
                                return $(this).data("id");
                            })
                            .get();

                        // Send the new order to the server
                        $.ajax({
                            url: "/update-pos-order", // Update this route
                            method: "POST",
                            data: {
                                _token: "{{ csrf_token() }}", // CSRF token for Laravel
                                order: orderedIds, // Array of IDs in the new order
                            },
                            success: function (response) {
                                toastr.success(response.message);
                            },
                            error: function (xhr) {
                            },
                        });
                    },
                })
                
                $('#posForm').on('submit', function(e){
                    e.preventDefault();
                    
                    var form = $(this).serialize();
                    let serveeType = $('#users option:selected').data("type");  
                    //changes to add user role start
                    let userRole = (serveeType == "{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}") ? 'server' : 'staff';
                    form = form + "&servee_type=" + serveeType + "&user_role=" + userRole;
                    //end                  
                    

                    $.ajax({
                        type: "POST",
                        url: "/create_subpoena_pos_information",
                        data: form,
                        beforeSend: function () {
                            // Call the loader function before sending the request
                            $('#posForm').find('.error-message').remove();
                            openLoader();
                        },
                        success: (response) => {
                            if (response.photo_attachment_pos.length > 0) {
                                $.each(response.photo_attachment_pos,function(index,value){
                                    uploadServeePhoto(value);
                                })                    
                            }
                            else{
                                toastr.success('Pos added successfully');
                                location.reload();
                            }
                        },
                        error: (xhr) => {
                            closeLoader();
                            let errors = xhr.responseJSON.errors;

                            // Check if proof_type field has errors
                            if (errors && errors.proof_type) {
                                // Append the error message below the name field
                                $('#proofTypeTable').after(
                                    `<div class="error-message text-danger">${errors.proof_type[0]}</div>`
                                );
                            }
                            // If the field is a multi-select or regular select
                            else if ($(`select[name="${field}[]"]`).length > 0) {
                                $(`select[name="${field}[]"]`).after(
                                    `<div class="error-message text-danger">${errorMessage}</div>`
                                );
                            }
                        }
                    });
                });

                async function uploadServeePhoto(pos_id) {

                    try {
                        const csrfToken = $('meta[name="csrf-token"]').attr("content");

                        // Fetch image and PDF paths
                        const response = await $.ajax({
                            url: '/get-servee-image-local-path',
                            type: 'GET',
                            data: { pos_id },
                        });

                        if (response.status == false) {
                            toastr.success('Pos added successfully');
                            location.reload();
                        }

                        const docName = response.doc_url;
                        const signatureDocName = response.photo_url;

                        // Fetch PDF and signature image
                        const pdfBytes = await fetch(docName).then(res => res.arrayBuffer());
                        const signatureImageResponse = await fetch(signatureDocName);

                        const signatureImageBlob = await signatureImageResponse.blob();
                        const signatureImageType = signatureImageBlob.type || "";

                        // Load PDF
                        const pdfDoc = await PDFLib.PDFDocument.load(pdfBytes);
                        const firstPage = pdfDoc.getPages()[0];

                        // Read image bytes
                        const signatureImageBytes = await signatureImageBlob.arrayBuffer();
                        let signatureImage;

                        // Embed image based on detected type
                        if (signatureImageType.includes("png")) {
                            signatureImage = await pdfDoc.embedPng(signatureImageBytes);
                        } else if (signatureImageType.includes("jpeg") || signatureImageType.includes("jpg")) {
                            signatureImage = await pdfDoc.embedJpg(signatureImageBytes);
                        } else {
                            // Convert unsupported formats to PNG
                            signatureImage = await convertToPng(signatureImageBlob, pdfDoc);
                        }

                        const { width, height } = signatureImage;

                        // Define position and size for the image
                        const x = response.x;
                        const y = response.y;
                        const signatureWidth = response.photoWidth;
                        const signatureHeight = response.photoHeight;

                        // Draw image on PDF
                        firstPage.drawImage(signatureImage, {
                            x,
                            y,
                            width: signatureWidth,
                            height: signatureHeight,
                        });

                        // Serialize the modified PDF
                        const modifiedPdfBytes = await pdfDoc.save();
                        const blob = new Blob([modifiedPdfBytes], { type: "application/pdf" });

                        // Prepare FormData for upload
                        const formData = new FormData();
                        formData.append("file", blob, "updated_with_servee_photo.pdf");
                        formData.append("pos_id", pos_id);

                        // Upload the modified PDF
                        await $.ajax({
                            url: "/update-pos-server-photo",
                            type: "POST",
                            data: formData,
                            processData: false,
                            contentType: false,
                            headers: { "X-CSRF-TOKEN": csrfToken },
                            success: function (response) {
                                toastr.success(response.message);
                                location.reload();
                            },
                            error: function (error) {
                                closeLoader();
                            },
                        });

                    } catch (error) {
                        closeLoader();

                        $('#fileInput').after(
                            `<span class="error-message text-danger">${error.message || "An unexpected error occurred"}</span>`
                        );
                    }
                }

                // Function to format date to 'YYYY-MM-DDTHH:MM'
                function formatDateToLocalInput(date) {
                    const year = date.getFullYear();
                    const month = (date.getMonth() + 1).toString().padStart(2, '0');
                    const day = date.getDate().toString().padStart(2, '0');
                    const hours = date.getHours().toString().padStart(2, '0');
                    const minutes = date.getMinutes().toString().padStart(2, '0');

                    return `${year}-${month}-${day}T${hours}:${minutes}`;
                }

                // Function to format date to 'YYYY-MM-DD H:MM P.M.'
                function formatDateToDisplay(datetimeLocalValue) {
                    const dateTimeParts = datetimeLocalValue.split('T');
                    const datePart = dateTimeParts[0];
                    const timePart = dateTimeParts[1].substring(0, 5);

                    const dateObj = new Date(`${datePart}T${timePart}`);
                    let hours = dateObj.getHours();
                    const minutes = dateObj.getMinutes().toString().padStart(2, '0');
                    const ampm = hours >= 12 ? 'P.M.' : 'A.M.';
                    hours = hours % 12;
                    hours = hours ? hours : 12; // The hour '0' should be '12'

                    return `${datePart} ${hours}:${minutes} ${ampm}`;
                }

                $("#hold_until").on('change', function(e) {
                    e.preventDefault();
                    const selectedDate = new Date($(this).val());
                    // Format the date
                    const formattedDate = formatDateToLocalInput(selectedDate);
                    const displayDate = formatDateToDisplay(formattedDate);
                    const order_job_status_id = $('#order_job_status_id').val();
                    let _token = $('meta[name="csrf-token"]').attr('content');

                    if (statusByDate > selectedDate) {
                        toastr.error('The selected date must be after ' + statusByDate.toISOString()
                            .substring(0, 16).replace("T", " ") + '.');
                    } else {
                        $.ajax({
                            type: "POST",
                            url: "/hold_until_update_subpoena",
                            data: {
                                _token: _token,
                                displayDate: displayDate,
                                order_job_status_id: order_job_status_id,
                            },
                            success: function(response) {
                                $('.hold_until_date').text(displayDate);
                                toastr.success(
                                    "The Hold Until date has been extended successfully"
                                );
                                window.location.reload();
                            },
                            error: function(error) {
                                toastr.error("There was an error. Please try again");
                            }
                        });
                    }
                });

                function updateHrgDepoDate(selectedDate) {
                    // Format the date
                    const formattedDate = formatDateToLocalInput(selectedDate);
                    const displayDate = formatDateToDisplay(formattedDate);
                    const order_job_status_id = $('#order_job_status_id').val();
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        type: "POST",
                        url: "/hrg_depo_update",
                        data: {
                            _token: _token,
                            displayDate: displayDate,
                            order_job_status_id: order_job_status_id,
                        },
                        success: function(response) {
                            $('.hrg_depo_date').text(displayDate);
                            toastr.success(
                                "The Hrg/Depo date has been extended successfully");
                            window.location.reload();
                        },
                        error: function(error) {
                            toastr.error("There was an error. Please try again");
                        }
                    });
                };

                $("#hrg_depo").on('change', function(e) {
                    e.preventDefault();
                    const selectedDate = new Date($(this).val());
                    updateHrgDepoDate(selectedDate);
                });

                $("#hrg_depo5").on('change', function(e) {
                    e.preventDefault();
                    const selectedDate = new Date($(this).val());
                    updateHrgDepoDate(selectedDate);
                });

                function dept_div_save(selectedData) {
                    const order_job_status_id = $('#order_job_status_id').val();
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        type: "POST",
                        url: "/dept_div_update",
                        data: {
                            _token: _token,
                            selectedData: selectedData,
                            order_job_status_id: order_job_status_id,
                        },
                        success: function(response) {
                            $('.dept_div').text(selectedData);
                            $('.order_dept').val(selectedData);
                            toastr.success(
                                "The Dept/Div has been saved successfully");
                        },
                        error: function(error) {
                            toastr.error("There was an error. Please try again");
                        }
                    });
                };

                $("#dept_div_save").on('click', function(e) {
                    const selectedData = $('#dept_div').val();
                    dept_div_save(selectedData)
                });

                $("#dept_div_save5").on('click', function(e) {
                    const selectedData = $('#dept_div5').val();
                    dept_div_save(selectedData);
                });

                $("#proof_type").on('change', function(e) {
                    const selectedData = $(this).val();
                    const order_job_status_id = $('#order_job_status_id').val();
                    const order_job_status_name = $('#proof_type option:selected').text();
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        type: "POST",
                        url: "/order_job_status_proof_type_update",
                        data: {
                            _token: _token,
                            selectedData: selectedData,
                            order_job_status_id: order_job_status_id,
                        },
                        beforeSend: function () {
                            openLoader();
                        },
                        complete: function () {
                            closeLoader();
                        },
                        success: function(response) {
                            $('.proof_type').text(order_job_status_name);
                            toastr.success("Proof type updated successfully");
                            location.reload();
                        },
                        error: function(error) {
                            toastr.error("There was an error. Please try again");
                        }
                    });
                });

                const orderJobStatusAddressForm = $("#orderJobStatusAddressForm");
                orderJobStatusAddressForm.on('submit', function(e) {
                    e.preventDefault();
                    
                    const $button = $(".address-save-btn");
                    const originalButtonHtml = $button.html();
                    $button.html('<span id="spinner" class="fa fa-spinner fa-spin"></span> Wait');

                    const job_status_name = orderJobStatusAddressForm.find('#job_status_name')
                        .val();
                    const job_status_b_id = orderJobStatusAddressForm.find('#job_status_b_id')
                        .val();
                    const job_status_firm_name = orderJobStatusAddressForm.find(
                            '#job_status_firm_name')
                        .val();
                    const job_status_address = orderJobStatusAddressForm.find('#job_status_address')
                        .val();
                    const job_status_city = orderJobStatusAddressForm.find('#job_status_city')
                        .val();
                    const job_status_state = orderJobStatusAddressForm.find('#job_status_state')
                        .val();
                    const job_status_state_text = orderJobStatusAddressForm.find('#job_status_state option:selected')
                        .text();
                    const job_status_zip_code = orderJobStatusAddressForm.find(
                        '#job_status_zip_code').val();
                    const order_job_status_id = $('#order_job_status_id').val();
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        type: "POST",
                        url: "/order_job_status_address_update",
                        data: {
                            _token: _token,
                            job_status_address: job_status_address,
                            job_status_city: job_status_city,
                            job_status_state: job_status_state,
                            job_status_zip_code: job_status_zip_code,
                            order_job_status_id: order_job_status_id,
                            job_status_name: job_status_name,
                            job_status_b_id: job_status_b_id,
                            job_status_firm_name: job_status_firm_name,
                        },
                        success: function(response) {
                            $('.order_job_address').html('');
                            $('.order_job_address').append(`
                                  ${job_status_name}, ${job_status_b_id} <br> ${job_status_name} <br> ${job_status_address} <br> ${job_status_city}, ${job_status_state_text}, ${job_status_zip_code}
                            `);

                            toastr.success(response.message);
                            $('#editModal').modal('hide');
                            $('input[name="overrideHeader"]').prop('checked', false);
                            $button.html(originalButtonHtml);
                        },
                        error: function(xhr, status, error) {
                            if (xhr.responseJSON && xhr.responseJSON.errors) {
                                const errors = xhr.responseJSON.errors;
                                Object.values(errors).forEach(function(value) {
                                    toastr.error(value, 'Validation Error');
                                });
                            } else {
                                toastr.error(
                                    'Something went wrong. Please try again later.');
                            }
                            $button.html(originalButtonHtml);
                        }
                    });
                });

                $(".notarize").on('change', function(e) {
                    const keys = $(this).val();
                    const value = $(this).prop('checked') ? 1 : 0;
                    if (value == 1) {
                        $(".notarize").prop('checked', true);
                    } else {
                        $(".notarize").prop('checked', false);
                    }
                    return orderJobSettings(keys, value);
                });

                $(".original").on('change', function(e) {
                    const keys = $(this).val();
                    const value = $(this).prop('checked') ? 1 : 0;
                    if (value == 1) {
                        $(".original").prop('checked', true);
                    } else {
                        $(".original").prop('checked', false);
                    }
                    return orderJobSettings(keys, value);
                });

                $(".file_proof").on('change', function(e) {
                    const keys = $(this).val();
                    const value = $(this).prop('checked') ? 1 : 0;
                    if (value == 1) {
                        $(".file_proof").prop('checked', true);
                    } else {
                        $(".file_proof").prop('checked', false);
                    }
                    return orderJobSettings(keys, value);
                });

                function orderJobSettings(keys, value) {
                    const order_job_status_id = $('#order_job_status_id').val();
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        type: "POST",
                        url: "/order_job_settings",
                        data: {
                            _token: _token,
                            keys: keys,
                            value: value,
                            order_job_status_id: order_job_status_id,
                        },
                        success: function(response) {
                            toastr.success(response.text + " updated successfully");
                        },
                        error: function(error) {
                            toastr.error("There was an error. Please try again");
                        }
                    });
                }
                $('.overrideHeaderCheckbox').change(function() {
                    if (this.checked) {
                        $('#editModal').modal('show');
                    }
                });

                $('#save_another_document').click(function(e) {
                    e.preventDefault();

                    let title = $('#document_title').val();
                    let file = $('#upload')[0].files[0];
                    let order_id = $('#order_id').val();
                    let servee_id = $('#servee_id').val();
                    let dispatch_type = '{{\App\Models\Document::COURT_DISPATCH}}';

                    // Validate document title and file upload
                    if (!title || !file) {
                        toastr.error("Please enter a document title and select a file.");
                        return;
                    }

                    // Prepare the form data
                    let formData = new FormData();
                    formData.append('order_id', order_id);
                    formData.append('servee_id', servee_id);
                    formData.append('title', title);
                    formData.append('file', file);
                    formData.append('dispatch_type', dispatch_type);

                    // AJAX request to save the document
                    $.ajax({
                        url: '/subpoena_add_another_document', // Update this with your route
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content') // Include CSRF token
                        },
                        beforeSend: function () {
                            openLoader();
                        },
                        complete: function () {
                            closeLoader();
                        },
                        success: function(response) {
                            if (response.success) {
                                // Clear the title and file input fields
                                $('#document_title').val('');
                                $('#upload').val(''); // For clearing file input
                                toastr.success("Document saved successfully!");
                                window.location.reload();
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            closeLoader();
                            toastr.error(
                            "An error occurred while saving the document.");
                        }
                    });
                });

                $('#save_another_document2').click(function(e) {
                    e.preventDefault();

                    let title = $('#document_title2').val();
                    let file = $('#upload2')[0].files[0];
                    let order_id = $('#order_id').val();
                    let servee_id = $('#servee_id').val();
                    let dispatch_type = '{{\App\Models\Document::SERVICE_DISPATCH}}';

                    // Validate document title and file upload
                    if (!title || !file) {
                        toastr.error("Please enter a document title and select a file.");
                        return;
                    }

                    // Prepare the form data
                    let formData = new FormData();
                    formData.append('order_id', order_id);
                    formData.append('servee_id', servee_id);
                    formData.append('title', title);
                    formData.append('file', file);
                    formData.append('dispatch_type', dispatch_type);

                    // AJAX request to save the document
                    $.ajax({
                        url: '/subpoena_add_another_document', // Update this with your route
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content') // Include CSRF token
                        },
                        beforeSend: function () {
                            openLoader();
                        },
                        complete: function () {
                            closeLoader();
                        },
                        success: function(response) {
                            if (response.success) {
                                // Clear the title and file input fields
                                $('#document_title').val('');
                                $('#upload').val(''); // For clearing file input
                                toastr.success("Document saved successfully!");
                                window.location.reload();
                            } else {
                                toastr.error(response.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            closeLoader();
                            toastr.error(
                            "An error occurred while saving the document.");
                        }
                    });
                });

                $("#proof_type_id").on('change', function(e) {
                    e.preventDefault();

                    getProcessServeForms();
                });

                $("#capacity_id").on('change', function(e) {
                    e.preventDefault();
                    getProcessServeForms();
                    $('#select-all-proof-data-checkbox').prop('checked', false);
                });

                $("#manner_of_service_id").on('change', function(e) {
                    e.preventDefault();
                    getProcessServeForms();
                    $('#select-all-proof-data-checkbox').prop('checked', false);
                });
                getProcessServeForms();
            });

            function getProcessServeForms(){      
                
                var proof_type_id = $('#proof_type_id').val();
                var order_job_status_id = $('#order_job_status_id').val();
                var capacity_id = $('#capacity_id').val();
                var manner_of_service_id = $('#manner_of_service_id').val();
                var jurisdiction = $('#jurisdiction').val();
                var address_type = $('#address_type').val();
                var proof_type_text = $('#proof_type_id :selected').text();
                var proof_type_slug = $('#proof_type_id option:selected').data("slug");    
                
                var capacity_text = capacity_id != '' ? ' - ' + $('#capacity_id option:selected').text() : '';


                if (proof_type_slug == '{{ \App\Models\ProofType::NOTICE_3_30_DAY }}') {
                    $("#capacity_id").prop('disabled', true);
                    $("#jurisdiction").prop('disabled', true);
                    $("#address_type").prop('disabled', true);                    
                    capacity_id = jurisdiction = address_type = null;
                }else{
                    $("#capacity_id").prop('disabled', false);
                    $("#jurisdiction").prop('disabled', false);
                    $("#address_type").prop('disabled', false);
                }
                

                $.ajax({
                    url: '/get-subpoena-forms', // Replace with your route
                    method: "GET",
                    data: { 
                        proof_type_id : proof_type_id,
                        order_job_status_id : order_job_status_id,
                        capacity_id : capacity_id,
                        manner_of_service_id : manner_of_service_id,
                        jurisdiction : jurisdiction,
                        address_type : address_type
                    }, //
                    beforeSend: function () {
                        // Call the loader function before sending the request
                        openLoader();
                    },
                    success: function (response) {
                        closeLoader(); // Call the loader function after receiving the response
                        let tableBody = '';
                        response.forEach(function (item) {
                            const isChecked = item.pos_informations.length > 0 ? 'checked disabled' : ''; // Check if pos_informations is not empty
                            if (item.pos_informations.length < 1) {                                
                                tableBody += `
                                    <tr>
                                        <td>
                                            <input type="checkbox" class="proof-checkbox" name="proof_type[]" value="${item.id}" ${isChecked}>
                                        </td>
                                        <td>${proof_type_text}</td>
                                        <td>${item.form_name + capacity_text}</td>
                                    </tr>
                                `;
                            }
                        });
                        $('#proofTypeTable tbody').html(tableBody);
                    },
                    error: function (error) {
                        closeLoader(); // Call the loader function after receiving the response
                    }
                });
            }
            var dispatch_details = $('#dispatch_details');
            var dispatch_edit_button = dispatch_details.find('.edit_button');
            var dispatch_save_button = dispatch_details.find('.save_button');

            dispatch_edit_button.on('click', function(e) {
                e.preventDefault();
                
                dispatch_details.find('input').removeAttr('readonly');
                dispatch_details.find('select').removeAttr('disabled');
                dispatch_edit_button.addClass('d-none');
                dispatch_save_button.removeClass('d-none');
            });

            dispatch_save_button.on('click', function(e) {
                e.preventDefault();

                // Serialize form data
                const formData = dispatch_details.serialize() + '&orderJobStatusID=' + encodeURIComponent($('#order_job_status_id').val());
                

                // AJAX request
                $.ajax({
                    url: dispatch_details.attr('action'), // Use the form's action attribute
                    method: dispatch_details.attr('method'), // Use the form's method attribute
                    data: formData,
                    success: function(response) {
                        // Handle success response
                        // Display a success message, clear form, or redirect
                        toastr.success(response.message);
                
                        dispatch_details.find('input').attr('readonly', true);
                        dispatch_details.find('select').attr('disabled', true);
                        dispatch_edit_button.removeClass('d-none');
                        dispatch_save_button.addClass('d-none');
                        location.reload();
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

            var dispatch_details2 = $('#dispatch_details2');
            var dispatch_edit_button2 = dispatch_details2.find('.edit_button2');
            var dispatch_save_button2 = dispatch_details2.find('.save_button2');

            dispatch_edit_button2.on('click', function(e) {
                e.preventDefault();
                
                dispatch_details2.find('input').removeAttr('readonly');
                dispatch_details2.find('select').removeAttr('disabled');
                dispatch_edit_button2.addClass('d-none');
                dispatch_save_button2.removeClass('d-none');
            });

            dispatch_save_button2.on('click', function(e) {
                e.preventDefault();

                // Serialize form data
                const formData = dispatch_details2.serialize() + '&orderJobStatusID=' + encodeURIComponent($('#order_job_status_id').val());
                

                // AJAX request
                $.ajax({
                    url: dispatch_details2.attr('action'), // Use the form's action attribute
                    method: dispatch_details2.attr('method'), // Use the form's method attribute
                    data: formData,
                    success: function(response) {
                        // Handle success response
                        // Display a success message, clear form, or redirect
                        toastr.success(response.message);
                
                        dispatch_details2.find('input').attr('readonly', true);
                        dispatch_details2.find('select').attr('disabled', true);
                        dispatch_edit_button2.removeClass('d-none');
                        dispatch_save_button2.addClass('d-none');
                        location.reload();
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

            var dispatch_details5 = $('#dispatch_details5');
            var dispatch_edit_button5 = dispatch_details5.find('.edit_button5');
            var dispatch_save_button5 = dispatch_details5.find('.save_button5');

            dispatch_edit_button5.on('click', function(e) {
                e.preventDefault();

                dispatch_details5.find('input').removeAttr('readonly');
                dispatch_details5.find('select').removeAttr('disabled');
                dispatch_edit_button5.addClass('d-none');
                dispatch_save_button5.removeClass('d-none');
            });

            dispatch_save_button5.on('click', function(e) {
                e.preventDefault();

                // Serialize form data
                const formData = dispatch_details5.serialize() + '&orderJobStatusID=' + encodeURIComponent($('#order_job_status_id').val());

                // AJAX request
                $.ajax({
                    url: dispatch_details5.attr('action'), // Use the form's action attribute
                    method: dispatch_details5.attr('method'), // Use the form's method attribute
                    data: formData,
                    success: function(response) {
                        // Handle success response
                        // Display a success message, clear form, or redirect
                        toastr.success(response.message);

                        dispatch_details5.find('input').attr('readonly', true);
                        dispatch_details5.find('select').attr('disabled', true);
                        dispatch_edit_button5.removeClass('d-none');
                        dispatch_save_button5.addClass('d-none');
                        location.reload();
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

        });
    </script>
    <script>
        $(".editTitle").click(function() {
            $(this).hide();
            $(this).next().addClass('show');
        });

        $(".closeBtn").click(function() {
            $(this).parent('.inputWrap').removeClass('show');
            $('.editTitle').show();
        });
    </script>

    <script>
        $(".wraps h6").click(function() {
            $(this).parent().find('.wraps-inner').toggleClass('open');
        });
    </script>
    <script>
        $('.recreate_deliverables').on('click',function(){
            var selectedInformations = [];
            $('.information_data input[type="checkbox"]:checked').each(function () {
                var row = $(this).closest('.information_data');
                var id = row.data('id');
                var fileName = row.find('td:nth-child(4)').text().trim();
                selectedInformations.push({ id: id, document: fileName});
            });
            var order_id = "{{$order->order_id}}";
            var job_id =  "{{$order->job_id}}";
            if (selectedInformations.length > 0) {
                $.ajax({
                    url : '/recreate-deliverables-document-generate',
                    type : 'POST',
                    data : {
                        data:selectedInformations, 
                        order_id:order_id, 
                        job_id:job_id
                    },
                    cache: false,
                    beforeSend: function () {
                        // Call the loader function before sending the request
                        openLoader();
                    },
                    success : function(response){
                        if(response.status == true){
                            toastr.success("Deliver Pos document generate successfully");
                            window.location.reload();
                        }
                    }
                })
            }
        });

        $('.only-email').on('click',function(){
            var type = 'only-email';
            posEmailGenerate(type);
        })
        $('.email-and-close').on('click',function(){
            var type = 'email-close';
            posEmailGenerate(type);
        });

        $('#uploadPos').on('submit',function(e){
            e.preventDefault();            
            $.ajax({
                url : '/update-pos-document',
                type : 'POST',
                data : new FormData(this),
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function () {
                    $('#uploadPos').find('.text-danger').remove();
                    // Call the loader function before sending the request
                    openLoader();
                },
                success : function(response){
                    if(response.status == true){
                        toastr.success("POS deliverables generated successfully");
                        window.location.reload();
                    }
                },
                error: function (xhr) {
                    closeLoader();
                    if (xhr.status === 404) {
                        // Extract the error message from the response
                        let errorMessage = xhr.responseJSON.message;

                        // Append error message after the relevant field
                        $('#fileInput').after(`<span class="error-message text-danger">${errorMessage}</span>`);
                    }
                    else {
                        // Extract the error message from the response
                        let errorMessage = xhr.responseJSON.message;

                        // Append error message after the relevant field
                        $('#fileInput').after(`<span class="error-message text-danger">${errorMessage}</span>`);
                    }
                },
            })
        })

        $(".delete_proofs").on("click", function () {

            let selectedProofs = $(".information-checkbox:checked").map(function () {
                return $(this).val();
            }).get(); // Get array of selected IDs

            if (selectedProofs.length === 0) {
                toastr.warning("Please select at least one proof to delete.");
                return;
            }

            if (!confirm("Are you sure you want to delete selected proofs?")) {
                return;
            }

            $.ajax({
                url: "/delete-multiple-pos", // Replace with your actual route
                type: "GET",
                data: {
                    proof_ids: selectedProofs,
                    _token: $('meta[name="csrf-token"]').attr("content") // CSRF token for Laravel
                },
                beforeSend: function () {
                    openLoader();
                },
                success: function (response) {
                    toastr.success(response.message);
                    location.reload();
                },
                error: function (error) {
                    toastr.error("Error deleting proofs. Please try again.");
                    closeLoader();
                }
            });
        });
        

        function toggleButtonVisibility() {
            const isChecked = $('.information-checkbox:checked').length > 0;
            
            if (isChecked) {
                $('.recreate_deliverables').removeClass('custom-readonly disabled');
                $('.delete_proofs').removeClass('custom-readonly disabled');
            } else {
                $('.recreate_deliverables').addClass('custom-readonly disabled');
                $('.delete_proofs').addClass('custom-readonly disabled');
            }
        }

        // Attach change event to checkboxes
        $('.information-checkbox').on('change', toggleButtonVisibility);

        // Initial check on page load
        toggleButtonVisibility();

        function posEmailGenerate(type) {
            var order_id = "{{$order->order_id}}";
            var job_id =  "{{$order->job_id}}";
            var email_subject =  $('#email_subject :selected').val();
            
            $.ajax({
                url : '/deliver-email-send',
                type : 'POST',
                data : {
                    type:type,
                    order_id:order_id,
                    job_id:job_id,
                    email_subject:email_subject
                },
                cache : false,
                beforeSend: function () {
                    // Call the loader function before sending the request
                    openLoader();
                },
                success : function(response){
                    if(response.status == true){
                        toastr.success(response.message);
                        location.reload();
                    }
                },
                error : function(error){
                    closeLoader();
                },
                complete : function(error){
                    closeLoader();
                }
            })            
        }

        function removePosInformation(id) {

            if (confirm("Are you sure you want to delete this pos?")) {
                $.ajax({
                    url: "/delete-pos",
                    data: {
                        pos_id: id
                    },
                    type: "GET",
                    beforeSend: function () {
                        // Call the loader function before sending the request
                        openLoader();
                    },
                    success: function(response) {
                        toastr.success(response.message);
                        location.reload();
                    },
                });
            }
        }

        function uploadPos(pos_id) {
            $('#uploadPosModal').modal('show');
            $('#uploadPosModal').find('#pos_id').val(pos_id);
            $('#fileInput').val('');
            $('#uploadPos').find('.text-danger').remove();
        }

        async function uploadPosSignature(pos_id) {
            try {
                const csrfToken = $('meta[name="csrf-token"]').attr("content");

                // Fetch the PDF and signature paths
                const response = await $.ajax({
                    url: '/get-pdf-image-local-path',
                    type: 'GET',
                    data: { pos_id },
                    beforeSend: function () {
                        openLoader();
                    },
                });

                if (response.status) {
                    const docName = response.doc_url;
                    const signatureDocName = response.signature_doc_url;

                    // Fetch the PDF and the signature image
                    const pdfBytes = await fetch(docName).then(res => res.arrayBuffer());
                    const signatureImageResponse = await fetch(signatureDocName);
                    const signatureImageBlob = await signatureImageResponse.blob();
                    const signatureImageType = signatureImageBlob.type || "";

                    const signatureImageBytes = await fetch(signatureDocName).then(res => res.arrayBuffer());
                    // Load the PDF using pdf-lib
                    const pdfDoc = await PDFLib.PDFDocument.load(pdfBytes);

                    // Get the first page of the PDF
                    const pages = pdfDoc.getPages();

                    // Read image bytes
                    let signatureImage;
                    
                    const firstPage = pages[0];

                    // Embed image based on detected type
                    if (signatureImageType.includes("png")) {
                        signatureImage = await pdfDoc.embedPng(signatureImageBytes);
                    } else if (signatureImageType.includes("jpeg") || signatureImageType.includes("jpg")) {
                        signatureImage = await pdfDoc.embedJpg(signatureImageBytes);
                    } else {
                        // Convert non-supported formats (GIF, WebP, etc.) to PNG
                        signatureImage = await convertToPng(signatureImageBlob, pdfDoc);
                    }
                    const { width, height } = signatureImage;

                    // Define position and size for the signature
                    const x = response.x; // Adjust X position
                    const y = response.y; // Adjust Y position
                    const signatureWidth = response.signatureWidth; // Adjust width
                    const signatureHeight = response.signatureHeight; // Maintain aspect ratio

                    if (x != 0 && y != 0) {
                        // Draw the signature on the PDF
                        firstPage.drawImage(signatureImage, {
                            x,
                            y,
                            width: signatureWidth,
                            height: signatureHeight,
                        });                        
                    }

                    if (pages.length > 1) {
                        const secondPage = pages[1];

                        // Define position and size for the signature
                        const x_axis_page_2 = response.x_axis_page_2; // Adjust X position
                        const y_axis_page_2 = response.y_axis_page_2; // Adjust Y position
                        const pageWidth = secondPage.getWidth();
                        const pageHeight = secondPage.getHeight();

                        const validX = Math.min(Math.max(0, response.x_axis_page_2), pageWidth - signatureWidth);
                        const validY = Math.min(Math.max(0, pageHeight - response.y_axis_page_2), pageHeight - signatureHeight);

                        if (validX != 0 && validY != 0) {
                            secondPage.drawImage(signatureImage, {
                                x: validX,
                                y: validY,
                                width: signatureWidth,
                                height: signatureHeight,
                            });                            
                        }                        
                    }

                    // Serialize the PDF to bytes
                    const modifiedPdfBytes = await pdfDoc.save();

                    // Create a Blob and prepare FormData
                    const blob = new Blob([modifiedPdfBytes], { type: "application/pdf" });

                    const formData = new FormData();
                    formData.append("file", blob, "updated_with_signature.pdf");
                    formData.append("pos_id", pos_id);

                    // Send the updated PDF to the Laravel endpoint
                    const saveResponse = await $.ajax({
                        url: "/update-pos-server-signature",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        beforeSend: function () {
                        },
                        success: function(response) {
                            toastr.success(response.message);
                            location.reload();
                        },
                        error : function(error){
                            closeLoader();
                        },
                    });
                } else {
                    closeLoader();
                }
                } catch (error) {

                if (error.responseJSON && error.responseJSON.message) {
                    const errorMessage = error.responseJSON.message;
                    $('#fileInput').after(`<span class="error-message text-danger">${errorMessage}</span>`);
                } else {
                    $('#fileInput').after(`<span class="error-message text-danger">An unexpected error occurred</span>`);
                }
            }
        }
        
        $("#select-all-pos-informations-checkbox").on("change", function () {
            $(".information-checkbox").prop("checked", this.checked);
            toggleButtonVisibility();
        });

        $(".information-checkbox").on("change", function () {
            if ($(".information-checkbox:checked").length === $(".information-checkbox").length) {
                $("#select-all-pos-informations-checkbox").prop("checked", true);
            } else {
                $("#select-all-pos-informations-checkbox").prop("checked", false);
            }
        });

        function bindSelectAllEvent() {
            $("#select-all-proof-data-checkbox").off("change").on("change", function () {
                // Check only enabled checkboxes, ignore disabled ones
                $(".proof-checkbox:not(:disabled)").prop("checked", this.checked);
            });

            $(document).off("change", ".proof-checkbox").on("change", ".proof-checkbox", function () {
                // Count only enabled checkboxes
                var totalCheckboxes = $(".proof-checkbox:not(:disabled)").length;
                var checkedCheckboxes = $(".proof-checkbox:not(:disabled):checked").length;

                // Update "Select All" based on enabled checkboxes
                $("#select-all-proof-data-checkbox").prop("checked", totalCheckboxes === checkedCheckboxes);
            });
        }

        // Call the function initially in case the checkboxes exist from the start
        bindSelectAllEvent();

        function generateNewProofs(message) {
            let statusByType = $('#status-by-serve-information option:selected').data("type");
            var order_job_status_id = "{{$order->id}}";
            let data = {
                'order_job_status_id': order_job_status_id,
                '_token': "{{ csrf_token() }}" 
            };
            if (statusByType != '') {
                data.servee_type = statusByType;
            }
            $.ajax({
                url : '/new_generate_pos_information_subpoena',
                type : 'POST',
                data :  data,
                beforeSend: function () {
                    openLoader();
                },
                success : function(response){
                    if (response.photo_attachment_pos.length > 0) {
                        $.each(response.photo_attachment_pos,function(index,value){
                            uploadServeePhoto(value);
                        })                    
                    }
                    else{
                        toastr.success('Pos added successfully');
                        location.reload();
                    }
                },
                error : function(xhr){
                    let errorMessage = "There was an error. Please try again";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }

                    toastr.error(errorMessage);
                    closeLoader();
                }

            });
        }

        $('#generate-new-proofs').on('click',function(){
            generateNewProofs();
        });
        
        $('#save-serve-information').on('click',function(){
            var formData = $('#serveInformationForm').serialize();
            var order_id = "{{$order->order->id}}";
            var job_id = "{{$order->job_id}}"
            var statusByType = $('#status-by-serve-information').find(':selected').data('type'); 
            formData += `&job_id=${job_id}&order_id=${order_id}&status_by_type=${statusByType}`;
            $.ajax({
                url : '/updated/subpoena/serve/information',
                type : 'post',
                data : formData,
                cache : false,
                beforeSend: function () {
                    openLoader();
                },
                success : function(result){
                    if(result.status==true){
                        generateNewProofs(result.message);
                    }
                },
                error : function(error){
                    toastr.error("There was an error. Please try again");
                    closeLoader();
                },
            })
        });

        async function uploadServeePhoto(pos_id) {

            try {
                const csrfToken = $('meta[name="csrf-token"]').attr("content");

                // Fetch image and PDF paths
                const response = await $.ajax({
                    url: '/get-servee-image-local-path',
                    type: 'GET',
                    data: { pos_id },
                });

                if (response.status == false) {
                    toastr.success('Pos added successfully');
                    location.reload();
                }

                const docName = response.doc_url;
                const signatureDocName = response.photo_url;

                // Fetch PDF and signature image
                const pdfBytes = await fetch(docName).then(res => res.arrayBuffer());
                const signatureImageResponse = await fetch(signatureDocName);

                const signatureImageBlob = await signatureImageResponse.blob();
                const signatureImageType = signatureImageBlob.type || "";

                // Load PDF
                const pdfDoc = await PDFLib.PDFDocument.load(pdfBytes);
                const firstPage = pdfDoc.getPages()[0];

                // Read image bytes
                const signatureImageBytes = await signatureImageBlob.arrayBuffer();
                let signatureImage;

                // Embed image based on detected type
                if (signatureImageType.includes("png")) {
                    signatureImage = await pdfDoc.embedPng(signatureImageBytes);
                } else if (signatureImageType.includes("jpeg") || signatureImageType.includes("jpg")) {
                    signatureImage = await pdfDoc.embedJpg(signatureImageBytes);
                } else {
                    // Convert unsupported formats to PNG
                    signatureImage = await convertToPng(signatureImageBlob, pdfDoc);
                }

                const { width, height } = signatureImage;

                // Define position and size for the image
                const x = response.x;
                const y = response.y;
                const signatureWidth = response.photoWidth;
                const signatureHeight = response.photoHeight;

                // Draw image on PDF
                firstPage.drawImage(signatureImage, {
                    x,
                    y,
                    width: signatureWidth,
                    height: signatureHeight,
                });

                // Serialize the modified PDF
                const modifiedPdfBytes = await pdfDoc.save();
                const blob = new Blob([modifiedPdfBytes], { type: "application/pdf" });

                // Prepare FormData for upload
                const formData = new FormData();
                formData.append("file", blob, "updated_with_servee_photo.pdf");
                formData.append("pos_id", pos_id);

                // Upload the modified PDF
                await $.ajax({
                    url: "/update-pos-server-photo",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { "X-CSRF-TOKEN": csrfToken },
                    success: function (response) {
                        toastr.success(response.message);
                        location.reload();
                    },
                    error: function (error) {
                        closeLoader();
                    },
                });

            } catch (error) {
                closeLoader();

                $('#fileInput').after(
                    `<span class="error-message text-danger">${error.message || "An unexpected error occurred"}</span>`
                );
            }
        }
        
        var previousRowHtml = null;
        var previousRowId = null;
        var statusByType = '';
        function closeStatusEditRow(){
            if (previousRowHtml != null) {
                $("#" + previousRowId).html(previousRowHtml);
            }
        }

        $(document).on('click','.status-type-edit-1',function(){
            $("#add-status-job-form-wrapper-1").addClass('d-none');
            $("#add-status-job-form-wrapper-2").addClass('d-none');
            $("#add-status-job-form-wrapper").addClass('d-none');
            $("#add-status-job-form-wrapper-3").addClass('d-none');
            $("#add-status-job-form-wrapper-4").addClass('d-none');
            $("#child-status-parent-1").addClass('d-none');
            resetAddStatusForm();

            var row = $(this).closest('tr');
            var tabType = $(this).data('tab');
            
            if (previousRowHtml != null) {
                $("#" + previousRowId).html(previousRowHtml);
            }
            
            previousRowHtml = row.html();
            previousRowId = row.attr("id");
            
            var rowId = row.attr("id");
            var parts = rowId.split('-');
            var numericId = parts[parts.length - 1]; 
            var rowId = parseInt(numericId, 10); 

            var status_type_date_1 = row.find('.status-type-date-1').text();
            var status_type_date_timezone_1 = row.find('.status-type-date-timezone-1').text();
            var status_type_name_1 = row.find('.status-type-name-1').text();
            var status_type_address_1 = row.find('.status-type-address-1').text();
            var status_type_related_orders_1= row.find('.status-type-related_orders-1').text();
            var status_type_field_attempt_1 = row.find(".status-type-field_attempt-1 input[type='checkbox']").prop('checked');
            var status_type_note_1 = row.find(".status-type-note-1 input[type='checkbox']").prop('checked');
            var status_type_email_note_1 = row.find(".status-type-email_note-1 input[type='checkbox']").prop('checked');
            var status_type_related_status_by_name_1 = row.find('.status-type-related_status_by_name-1').text();

            var status_type_date_1 =  status_type_date_1 ?  status_type_date_1.replace(/\s+/g, ' ').trim() : "2025-01-07 01:37 AM";
            var datePart = status_type_date_1.split(' ')[0];
            var timePart = status_type_date_1.split(' ')[1] + ' ' + status_type_date_1.split(' ')[2];
            row.find('.show-comment').addClass('d-none');
            row.find(".status-type-date-1").html(`
                <input name="date" required type="date"
                    class="form-control mb-1" id="status-date-edit-1" value="${datePart}" />
                <input name="time" required type="time"
                    class="form-control mb-1" id="status-time-edit-1" value="${convertTo24HourFormat(timePart)}" />
                <select class="form-control" required name="timezone" id="status-timezone-edit-1">
                    <option value="Eastern Standard Time" ${status_type_date_timezone_1 == 'Eastern Standard Time' ? 'selected' : ''}>Eastern Standard Time</option>
                    <option value="Central Standard Time" ${status_type_date_timezone_1 == 'Central Standard Time' ? 'selected' : ''}>Central Standard Time</option>
                    <option value="Mountain Standard Time" ${status_type_date_timezone_1 == 'Mountain Standard Time' ? 'selected' : ''}>Mountain Standard Time</option>
                    <option value="Pacific Standard Time" ${status_type_date_timezone_1 == 'Pacific Standard Time' ? 'selected' : ''}>Pacific Standard Time</option>
                    <option value="Alaskan Standard Time" ${status_type_date_timezone_1 == 'Alaskan Standard Time' ? 'selected' : ''}>Alaskan Standard Time</option>
                    <option value="Hawaiian Standard Time" ${status_type_date_timezone_1 == 'Hawaiian Standard Time' ? 'selected' : ''}>Hawaiian Standard Time</option>
                </select>
            `);
            function convertTo24HourFormat(time) {
                let [hours, minutes] = time.split(':');
                let period = minutes.split(' ')[1];
                minutes = minutes.split(' ')[0];
                if (period === 'PM' && hours !== '12') {
                    hours = parseInt(hours) + 12;
                }
                if (period === 'AM' && hours === '12') {
                    hours = '00';
                }
                return `${hours}:${minutes}`;
            }

            var orderData = @json($order);
            var status = orderData.all_status.find(status => status.id == rowId); // PARENT DATA

            var processServerStatus = @json($processServerStatus);
            var ServerStatus = processServerStatus.filter(item => item.parent_id == status.subpoena_status.id || item.parent_id == 0); // find child
            if(status.subpoena_status.type == "executed"){
                row.find(".status-type-name-1").html(`
                    <select name="status_id" required id="status-type-edit-1" class="form-control">
                        <option value="">Select a Status</option>
                            <optgroup label="Pending">
                                @foreach ($completedAndExecute->where('type', \App\Models\ProcessServerStatus::STATUS_PENDING) as $status)
                                    <option value="{{ $status->id }}" ${status.status.id == {{ $status->id }} && status.status.type == 'pending' ? 'selected' : ''}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Executed">
                                @foreach ($completedAndExecute->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED) as $status)
                                    <option value="{{ $status->id }}" ${status.subpoena_status.id == {{ $status->id }} && status.subpoena_status.type == 'executed' ? 'selected' : ''}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                    </select>
                    
                    <div class="mt-2 " >
                        <input type="text" name="status_name" id="status-name-edit-1" class="form-control" />
                    </div>

                    <div id="child-status-parent-edit-1" class="mt-2 d-none">
                        <select name="child_status_id"  id="child-status-type-edit-1" class="form-control"></select>
                    </div>

                    <div id="child-status-name-edit-1" class="mt-2 d-none">
                        <input type="text" name="child_status_name" class="form-control child_status_name" />
                    </div>

                    <div id="status-additional-info-edit-1" class="mt-2 d-none">
                        <input type="text" name="status_additional_info" id="status_additional_info-edit-1" class="form-control" />
                    </div>
                `);
            }else{
                row.find(".status-type-name-1").html(`
                    <select name="status_id" required id="status-type-edit-1" class="form-control">
                        <option value="">Select a Status</option>
                        <optgroup label="Received">
                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_RECEIVED) as $status)
                                <option value="{{ $status->id }}" ${status.subpoena_status.id == {{ $status->id }} && status.subpoena_status.type == 'received' ? 'selected' : ''}>{{ $status->name }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Dispatched">
                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_DISPATCHED) as $status)
                                <option value="{{ $status->id }}" ${status.subpoena_status.id == {{ $status->id }} && status.subpoena_status.type == 'dispatched' ? 'selected' : ''}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Pending">
                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_PENDING) as $status)
                                <option value="{{ $status->id }}" ${status.subpoena_status.id == {{ $status->id }} && status.subpoena_status.type == 'pending' ? 'selected' : ''}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </optgroup>
                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED)) > 0)
                            @if ($order->order->order_type != \App\Models\order::TYPE_PROCESS_SERVING)
                                <optgroup label="Completed">
                                    @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_COMPLETED) as $status)
                                        <option
                                            value="{{ $status->id }}" ${status.subpoena_status.id == {{ $status->id }} && status.subpoena_status.type == 'completed' ? 'selected' : ''}>
                                            {{ $status->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                        @endif
                        @if (count($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED)) > 0)
                            <optgroup label="Executed">
                                @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_EXECUTED) as $status)
                                    <option value="{{ $status->id }}" ${status.subpoena_status.id == {{ $status->id }} && status.subpoena_status.type == 'executed' ? 'selected' : ''}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                        <optgroup label="Closed">
                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CLOSED) as $status)
                                <option value="{{ $status->id }}" ${status.subpoena_status.id == {{ $status->id }} && status.subpoena_status.type == 'closed' ? 'selected' : ''}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Cancelled">
                            @foreach ($serverStatuses->where('type', \App\Models\SubpoenaStatus::STATUS_CANCELLED) as $status)
                                <option value="{{ $status->id }}" ${status.subpoena_status.id == {{ $status->id }} && status.subpoena_status.type == 'cancelled' ? 'selected' : ''}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    </select>

                    <div class="mt-2 ">
                        <input type="text" name="status_name" id="status-name-edit-1" class="form-control" />
                    </div>

                    <div id="child-status-parent-edit-1" class="mt-2 d-none">
                        <select name="child_status_id"  id="child-status-type-edit-1" class="form-control"></select>
                    </div>
                    
                    <div id="child-status-name-edit-1" class="mt-2 ${status.child_status_id != 0 ? '': "d-none" }">
                        <input type="text" name="child_status_name" class="form-control child_status_name" value="${status.child_status_name}" />
                    </div>

                    <div id="status-additional-info-edit-1" class="mt-2 d-none">
                        <input type="text" name="status_additional_info" id="status_additional_info-edit-1" class="form-control" />
                    </div>
                `);
            }
            
            $('#status-type-edit-1').on('change',function(){
                var id = $(this).val();
                parentStatusChange(id);
                $('.child_status_name').val('');
                
            });
            parentStatusChange(status.subpoena_status.id, status.child_status_id, status);

            function parentStatusChange(id, childStatusId = null,rowData){
                var status = false;
                data = [];
                var STATUS_PENDING = @json(\App\Models\SubpoenaStatus::STATUS_PENDING);
                var HOLD = @json(\App\Models\ProcessServerStatus::HOLD);
                var statusInfo = processServerStatus.find(item => item.id == id);
                updatedStatusFieldsEdit(statusInfo)

                if(rowData && (rowData.status_name !='' || rowData.status_name != null)){

                    $('#status-name-edit-1').val(rowData.status_name );
                } else if (statusInfo){

                    $('#status-name-edit-1').val(statusInfo.name);
                }

                if(statusInfo && statusInfo.type == STATUS_PENDING){
                    var data = processServerStatus.filter(item => item.parent_id == id);
                    if(data.length > 0){
                        status = true;
                    }
                }
                
                if (status ==true) {
                    closeAdditionalInfo("-edit-1");
                    openChildStatus(data,"-edit-1", childStatusId);
                }else{
                    closeChildStatus("-edit-1");
                    if(statusInfo && statusInfo.type == 'executed') {
                        if (statusInfo.additional_info_placeholder !== '' && statusInfo.additional_info_placeholder !== null) {
                            var additionalinfo = rowData && rowData.additional_info ? rowData.additional_info : '';
                            openAdditionalInfo(statusInfo.additional_info_placeholder, statusInfo.required,"-edit-1", additionalinfo);
                        } else {
                            closeAdditionalInfo("-edit-1");
                        }
                    }
                }
            }

            row.find(".status-type-address-1").html(`
                <select required name="address" id="address_status-edit-1" class="form-control">
                    <option value="">Select a Address</option>
                    @if (!empty($order->servee->address))
                    @foreach (json_decode($order->servee->address) as $key => $address)
                        <option value="{{ $address }}" ${status.address == "{{ $address }}" ? 'selected' : ''}>{{ $address }}</option>
                    @endforeach
                    @endif
                </select>
            `);
            
            row.find(".status-type-related_orders-1").html(`
                <input name="related_orders" 
                        class="height-auto form-control " 
                        id="related_orders-edit-1" 
                        placeholder="" />
            `);
            var relatedOrdersArray = JSON.parse(status.related_orders);
            var relatedOrdersDisplay = relatedOrdersArray.join(", ");
            const inputElement = row.find("#related_orders-edit-1")[0];
            var tagify = new Tagify(inputElement);
            tagify.addTags(relatedOrdersArray);

            row.find(".status-type-field_attempt-1").html(`
                <input type="checkbox" name="field_attempt" id="field_attempt-edit-1" ${status.field_attempt == '1' ? 'checked' : ''}>
            `);
            row.find(".status-type-note-1").html(`
                <input type="checkbox" name="note" id="internal_office_note-edit-1" ${status.note == '1' ? 'checked' : ''}>
            `);
            row.find(".status-type-email_note-1").html(`
                <input type="checkbox" name="email_note" id="email_note-edit-1" ${status.email_note == '1' ? 'checked' : ''}>
            `);

            const SERVICE_DISPATCH = @json(\App\Models\Document::SERVICE_DISPATCH);
            const COURT_DISPATCH = @json(\App\Models\Document::COURT_DISPATCH);
            if (tabType === SERVICE_DISPATCH) {
                row.find(".status-type-related_status_by_name-1").html(`
                    <select required name="status_by" id="status_by-edit-1" class="form-control">
                        <option value="">Select a User</option>
                        @if ($fieldAgents->isNotEmpty())
                            <optgroup label="Vendors">
                                @foreach ($fieldAgents as $key => $fieldAgent)
                                    <option data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}" value="{{ $fieldAgent->id }}" 
                                        ${status.status_by_type == "{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}" && status.status_by == "{{$fieldAgent->id}}" ? 'selected' : ''}>
                                        {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if (!empty($staffUsers))
                            <optgroup label="Staffs">
                                @foreach ($staffUsers as $key => $staff)
                                    <option data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}" value="{{ $staff->id }}"
                                    ${status.related_status_by && status.related_status_by.id == "{{$staff->id}}" ? 'selected' : ''} >
                                        {{ $staff->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                `);
            } else if (tabType === COURT_DISPATCH) {
                row.find(".status-type-related_status_by_name-1").html(`
                    <select required name="status_by" id="status_by-edit-1" class="form-control">
                        <option value="">Select a User</option>
                        @if($fieldAgentsCourtTab->isNotEmpty())
                            <optgroup label="Vendors">
                                @foreach ($fieldAgentsCourtTab as $key => $fieldAgent)
                                    <option data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}" value="{{ $fieldAgent->id }}" 
                                        ${status.status_by_type == "{{ \App\Models\OrderStatus::STATUS_BY_TYPE_SERVER }}" && status.status_by == "{{$fieldAgent->id}}" ? 'selected' : ''}>
                                        {{ $fieldAgent->first_name . ' ' . $fieldAgent->last_name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                        @if (!empty($staffUsers))
                            <optgroup label="Staffs">
                                @foreach ($staffUsers as $key => $staff)
                                    <option data-type="{{ \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF }}" value="{{ $staff->id }}"
                                    ${status.related_status_by && status.related_status_by.id == "{{$staff->id}}" ? 'selected' : ''} >
                                        {{ $staff->name }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                `);
            }
            row.find(".status-type-close-1").html(`
                <button 
                    class="btn btn-sm btn-danger close-edit-row">
                    <i class="ti-close"></i>
                </button>
            `);
            row.find(".status-type-submit-1").html(`
                <input type="hidden" name="job_number"
                    value="{{ $order->job_id }}">
                <input type="hidden" name="order_id"
                    value="{{ $order->order_id }}">
                <input type="hidden" name="servee_id"
                    value="{{ $order->servee_id }}">
                <input type="hidden" name="tab"
                    value="${tabType}">
                <button 
                        class="btn btn-sm btn-success btn-sm status-type-update-1">
                        <i class="bi bi-check2"></i>
                </button>
            `);
                statusByType = $('#status_by-edit-1').find(':selected').data('type');

        });

        $(document).on('click', '.status-type-update-1', function(e) {
            e.preventDefault();
            var row = $(this).closest('tr');
            let order_id = "{{$order->order->id}}";
            var rowId = row.attr("id");
            var parts = rowId.split('-');
            var numericId = parts[parts.length - 1]; 
            var rowId = parseInt(numericId, 10); 
            
            var formData = row.find(':input').serializeArray();

            var orderData = @json($order);
            var statusData = orderData.all_status.find(status => status.id == rowId);
            statusData = JSON.parse(statusData.servee_info);
            var errorMessages = "";
            $('#dynamicImage').attr('src', '');

            // Check if the date_time input is required
            var timeInput = $("#status-time-edit-1");
            if (timeInput.prop("required") && !timeInput.val()) {
                errorMessages += "Time is required.<br>";
                $(timeInput).addClass("is-invalid");
            } else {
                $(timeInput).removeClass("is-invalid");
            }

            var dateInput = $("#status-date-edit-1");
            if (dateInput.prop("required") && !dateInput.val()) {
                errorMessages += "Date is required.<br>";
                $(dateInput).addClass("is-invalid");
            } else {
                $(dateInput).removeClass("is-invalid");
            }

            var timezoneInput = $("#status-timezone-edit-1");
            if (timezoneInput.prop("required") && !timezoneInput.val()) {
                errorMessages += "Timezone is required.<br>";
                $(timezoneInput).addClass("is-invalid");
            } else {
                $(timezoneInput).removeClass("is-invalid");
            }

            var addressInput = $("#address_status-edit-1");
            if (addressInput.prop("required") && !addressInput.val()) {
                errorMessages += "Address is required.<br>";
                $(addressInput).addClass("is-invalid");
            } else {
                $(addressInput).removeClass("is-invalid");
            }

            var dateInput = $("#status-time-edit-1");
            if (dateInput.prop("required") && !dateInput.val()) {
                errorMessages += "Date/Time is required.<br>";
                $(dateInput).addClass("is-invalid");
            } else {
                $(dateInput).removeClass("is-invalid");
            }

            // Check if the status_id select is required
            var statusSelect = $("#status-type-edit-1");
            if (statusSelect.prop("required") && !statusSelect.val()) {
                errorMessages += "Status is required.<br>";
                $(statusSelect).addClass("is-invalid");
            } else {
                $(statusSelect).removeClass("is-invalid");
            }

            var statusBySelect = $("#status_by-edit-1");
            if (statusBySelect.prop("required") && !statusBySelect.val()) {
                errorMessages += "Status By is required.<br>";
                $(statusBySelect).addClass("is-invalid");
            } else {
                $(statusSelect).removeClass("is-invalid");
            }

            var additionalInfo = $("#status_additional_info-edit-1");
            if (additionalInfo.prop("required") && !additionalInfo.val()) {
                errorMessages += "Enter Name Of Person.<br>";
                $(additionalInfo).addClass("is-invalid");
            } else {
                $(additionalInfo).removeClass("is-invalid");
            }

            if (errorMessages) {
                toastr.error(errorMessages);
            } else {
                var selectedOption = $("#status-type-edit-1").find("option:selected");
                var optgroupLabel = selectedOption.closest("optgroup").attr("label");

                $.ajax({
                    type: "POST",
                    url: "/subpoena-check-status-type",
                    data: {
                        statusId: $("#status-type-edit-1").val(),
                        order_id : order_id
                    },
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    },
                    success: (response) => {
                        if (response.data.type == '{{ \App\Models\SubpoenaStatus::STATUS_PENDING }}'
                            || response.data.type == '{{ \App\Models\SubpoenaStatus::STATUS_EXECUTED }}'
                        ) {
                            if(response.data.additional_service_information_modal == 'show'){
                                $(".complete-job-section").find('input').attr('required', false).end().hide();
                                $("#serveeInfoModal").modal(response.data.additional_service_information_modal);
                                response.data.mailed_date_show == 1 ? 
                                $('.mailed-on-date').show() : $('.mailed-on-date').hide();
                                response.data.mailed_date_required == 1 ? 
                                $('.mailed-on-date').find('input, select, textarea').attr('required', true) : 
                                $('.mailed-on-date').find('input, select, textarea').attr('required', false);

                                response.data.mailed_from_city_show == 1 ? 
                                $('.servee-mailing-city').show() : $('.servee-mailing-city').hide();
                                response.data.mailed_from_city_required == 1 ?
                                $('.servee-mailing-city').find('input, select, textarea').attr('required', true) :
                                $('.servee-mailing-city').find('input, select, textarea').attr('required', false);

                                response.data.title_relationship_show == 1 ? 
                                $('.servee-title-relationship').show() : $('.servee-title-relationship').hide();
                                response.data.title_relationship_required == 1 ?
                                $('.servee-title-relationship').find('input, select, textarea').attr('required', true) :
                                $('.servee-title-relationship').find('input, select, textarea').attr('required', false);

                                response.data.servee_personal_info_show == 1 ? 
                                $('.servee_personal_info').show() : $('.servee_personal_info').hide();
                                response.data.servee_personal_info_required == 1 ?
                                $('.servee_personal_info').find('input, select, textarea').attr('required', true) :
                                $('.servee_personal_info').find('input, select, textarea').attr('required', false);

                                response.data.servee_personal_info_show == 1 ? $('#registered-agent').val($('#status_additional_info-edit-1').val()) : '';

                                response.data.description_show == 1 ? 
                                $('.other-info').show() : $('.other-info').hide();
                                response.data.description_required == 1 ?
                                $('.other-info').find('input, select, textarea').attr('required', true) :
                                $('.other-info').find('input, select, textarea').attr('required', false);
                                $('#other').attr('placeholder', response.data.description_title);

                                const imageInputs = $('.servee_image').find('input, select, textarea');
                                if (response.data.photo_required == 1) {
                                    if (statusData && statusData.servee_image) {
                                        imageInputs.attr('required', false);
                                    } else {
                                        imageInputs.attr('required', true);
                                    }
                                } else {
                                    imageInputs.attr('required', false);
                                }

                                response.data.skip_button_show == 1 ? 
                                $('.add_skip').show() : $('.add_skip').hide();

                                if (statusData) {
                                    if (statusData.servee_mailing_date) {
                                        $('#add-status-job-form-modal #servee_mailing_date').val(statusData.servee_mailing_date);
                                    }
                                    if (statusData.servee_mailing_city) {
                                        $('#add-status-job-form-modal #servee_mailing_city').val(statusData.servee_mailing_city);
                                    }

                                    if (statusData.servee_title) {
                                        $('#add-status-job-form-modal #servee-title').val(statusData.servee_title);
                                    }
                                    if (statusData.servee_agent) {
                                        $('#add-status-job-form-modal #registered-agent').val($('#status_additional_info-edit-1').val());
                                    }
                                    if (statusData.servee_race) {
                                        $('#add-status-job-form-modal #race').val(statusData.servee_race);
                                    }
                                    if (statusData.servee_age) {
                                        $('#add-status-job-form-modal #age').val(statusData.servee_age);
                                    }
                                    if (statusData.servee_gender) {
                                        $('#add-status-job-form-modal #gender').val(statusData.servee_gender);
                                    }
                                    if (statusData.servee_weight) {
                                        $('#add-status-job-form-modal #weight').val(statusData.servee_weight);
                                    }
                                    let serveeHeight = statusData.servee_height;
                                    if (statusData.servee_height) {
                                        let match = serveeHeight.match(/(\d+)' (\d+)"/);
                                        if (match) {
                                            let feet = match[1];
                                            let inches = match[2];

                                            $('#add-status-job-form-modal #height_feet').val(feet);
                                            $('#add-status-job-form-modal #height_inches').val(inches);
                                        }
                                    }
                                    if(statusData.servee_hair){
                                        $('#add-status-job-form-modal #hair').val(statusData.servee_hair);
                                    }
                                    if(statusData.servee_other){
                                        $('#add-status-job-form-modal #other').val(statusData.servee_other);
                                    }
                                    var signatureImage = statusData.servee_image ?? null;
                                    if(signatureImage != null){
                                        var encodedName = btoa(signatureImage);
                                        $.ajax({
                                            url: `{{ route('awsTemporaryImageData', ['name' => ':name']) }}`.replace(':name', encodedName),
                                            type: 'GET',
                                            success: function(response) {
                                                if (response.status) {
                                                    $('#servee-image').html(`<img id="dynamicImage" height="100" src="${response.url}">`);
                                                }
                                            },
                                                error: function(xhr, status, error) {
                                            }
                                        });
                                    }
                                }

                                $("#serveeInfoModal [name='to_function']").val('editStatus');
                                var serializedFormData = JSON.stringify(formData);
                                $("#serveeInfoModal [name='form_data']").val(serializedFormData);
                                $("#serveeInfoModal [name='row_id']").val(rowId);
                                return false;
                            }else{
                                editStatus('dispatch', formData, rowId);
                                return false;
                            }
                        }

                        statusForm = 'dispatch';

                        $("#servee_mailing_date").val($("#status-time-1").val().split('T')[0]);

                        var selectedOptionText = $("#status-type-edit-1 option:selected").text().trim();
                        $(".complete-job-section").find('input').attr('required', false);
                        $(".complete-job-section").hide();

                        if (orderType == '{{ \App\Models\order::TYPE_PROCESS_SERVING }}' && response.data.type == '{{ \App\Models\SubpoenaStatus::STATUS_COMPLETED }}') {
                            $("#completeServingModal [name='to_function']").val('editStatus');
                            var serializedFormData = JSON.stringify(formData);
                            $("#serveeInfoModal [name='form_data']").val(serializedFormData);
                            $("#serveeInfoModal [name='row_id']").val(rowId);
                            $("#completeServingModal").modal('show');
                            
                        } 

                        if (response.data.type == '{{ \App\Models\SubpoenaStatus::STATUS_COMPLETED }}') {

                            $(".serve-no-mail").find('input').attr('required', false);
                            $(".serve-no-mail").find('select').attr('required', false);
                            $(".serve-no-mail").hide();

                            $(".serve-mail").hide();

                            $(".other-info").hide();

                            $(".serve-mail").find('input').attr('required', false);
                            $(".serve-mail").find('select').attr('required', false);

                            $("#servee-title").parent().hide();
                            $("#servee-title").attr('required', false);
                            $("#servee-title").val('');

                            $(".complete-job-section").find('input').not(
                                '#witness_public_entity').attr('required', true);
                            $(".complete-job-section").show();
                        }

                        $("#registered-agent").parent().hide();
                        $("#registered-agent").attr('required', false);
                        $("#registered-agent").val('');

                        $("#serveeInfoModal [name='to_function']").val('editStatus');
                        var serializedFormData = JSON.stringify(formData);
                        $("#serveeInfoModal [name='form_data']").val(serializedFormData);
                        $("#serveeInfoModal [name='row_id']").val(rowId);

                        $("#serveeInfoModal").modal('show');
                        
                    },
                    error: () => {
                        return toastr.error("There was an error. Please try again");
                    },
                });
            }
        });
        
        $(document).on("change",'#status_by-edit-1', function(e) {
            e.preventDefault();

            statusByType = $(this).find(':selected').data('type');
        })

        async function editStatus(statusForm = "status" , formData, rowId) {
            var serveeFormData = $("#add-status-job-form-modal").serializeArray();
            var file = new FormData($("#add-status-job-form-modal")[0]);
            
            // Merge the two serialized form data arrays into a single object
            var mergedData = {};
            $.each(serveeFormData, function(_, field) {
                mergedData[field.name] = field.value;
            });
            $.each(formData, function(_, field) {
                mergedData[field.name] = field.value;
            });
            file.forEach((value, key) => {
                if (value instanceof File) {
                    mergedData[key] = value;
                }
            });
            mergedData['status_by_type'] = statusByType;
            var finalFormData = new FormData();
            for (let key in mergedData) {
                finalFormData.append(key, mergedData[key]);
            }
            finalFormData.append("rowId", rowId);
            
            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/create-subpoena-order-status-edit",
                    data: finalFormData,
                    contentType: false,
                    processData: false,
                    beforeSend: function () {
                        openLoader();
                    },
                    complete: function () {
                        closeLoader();
                    }
                });

                if (response.status) {

                    if (response.statusData.type === '{{ \App\Models\SubpoenaStatus::STATUS_COMPLETED }}' &&
                        response.pos_name !== '') {
                        
                    } else {
                        toastr.success(response.message);

                        if (response.statusOptions !== '') {
                            $("#status-type").html(response.statusOptions);
                            $("#status-type-1").html(response.statusOptions);
                        }

                        var html = '<tr><td>' + response.date + '</td><td>' + response.statusName + '<br>' +
                            response.serveeInfo +
                            '</td><td>' + response.reltedOrders + '</td><td>' + response.note +
                            '</td><td></td></tr>';


                        $("#add-status-job-form-wrapper").addClass('d-none');
                        $("#add-status-job-form-wrapper-1").addClass('d-none');

                        resetAddStatusForm();
                        resetAddStatusForm1();
                        resetAddStatusForm3();
                        resetAddStatusForm4();
                        $("#serveeInfoModal").modal('hide');

                        window.location.reload();
                    }
                } else {
                    closeLoader();
                    toastr.error(response.message);
                }
            } catch (error) {
                if (error.responseJSON && error.responseJSON.errors) {
                    const errors = error.responseJSON.errors;
                    Object.values(errors).forEach(function(value) {
                        if (Array.isArray(value)) {
                            value.forEach(msg => toastr.error(msg));
                        } else {
                            toastr.error('Something went wrong. Please try again later.');
                        }
                    });
                } else {
                    toastr.error('Something went wrong. Please try again later.');
                }
            }
        }

        $(document).on('change', '#child-status-type-edit-1', function(){
            var selectedText = $(this).find("option:selected").text();
            $('.child_status_name').val(selectedText);
            $('#child-status-name-edit-1').removeClass('d-none');
        });

        $(document).on('click','.close-edit-row',function(){
            closeStatusEditRow()
        });

        $('#registered-agent').on('input',function(){
            value = $(this).val();
            $('#status_additional_info-edit-1').val(value);
            $('#status_additional_info-1').val(value);
            $('#status_additional_info-2').val(value);
            $('#status_additional_info').val(value);
            $('#status_additional_info-3').val(value);
            $('#status_additional_info-4').val(value);
        });

        function showComment(value){
            $('#commentModal').modal('show');
            $('#additional-comment').text(value);

        };
    </script>
@endsection
