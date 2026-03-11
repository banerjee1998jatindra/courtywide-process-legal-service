<?php

use App\Models\OrderJobsStatus;
use App\Models\ERecord;
use App\Helpers\StringHelper;
?>
@extends('commons.main')
@section('content')
@php
    
@endphp
    <section class="orderMain">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-6">
                    <strong>Agent: {{ $order->user->name }},
                        {{ $order->user->phone }}</strong>
                </div>
                <div class="col-sm-12 mainTabs">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" data-toggle="pill" href="#home">Dispatch</button>
                        </li>
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link {{ in_array($order->status, [OrderJobsStatus::STATUS_PENDING, OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED]) ? '' : 'disabled' }}"
                                data-toggle="pill" href="#menu1">Status</button>
                        </li>
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link"
                                data-toggle="pill" href="#menu2">Fees</button>
                        </li>
                        <li class="nav-item">
                            <button type="button"
                                class="nav-link"
                                data-toggle="pill" href="#menu3">Deliverables</button>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content">
                        <h4 class="text-right order-number-text">Order # {{ $order->jobStatus[0]->order_number }}</h4>
                        <div class="tab-pane active" id="home">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-md-6">
                                            @php
                                                $attemptType = $order->attempt_type; // Your JSON encoded data
                                                $arrayAttemptType = json_decode($attemptType, true); // Decode the JSON data to an array
                                                $result = ucfirst($arrayAttemptType[0]);
                                                // Sample time
                                                $time = $order->attempt_time;

                                                // Convert the time to a timestamp
                                                $timestamp = strtotime($time);

                                                // Format the time to "h:i A" format
                                                $formattedTime = date('h:i A', $timestamp);

                                                // Add periods to "AM" or "PM"
                                                $formattedTime = str_replace('AM', 'A.M.', $formattedTime);
                                                $formattedTime = str_replace('PM', 'P.M.', $formattedTime);

                                                $attempt_date_time = json_decode($time, true)[0];

                                                if ($order->jobStatus[0]->hold_until) {
                                                    $dateString = $order->jobStatus[0]->hold_until;
                                                } else {
                                                    $dateString = $order->jobStatus[0]->attempt_date . '' . $formattedTime;
                                                }

                                                // Convert to a Unix timestamp
                                                $timestamp = strtotime($dateString);

                                                // Format the timestamp to the 'datetime-local' format
                                                $datetimeLocalValue = date('Y-m-d\TH:i', $timestamp);
                                            @endphp
                                            <div class="boxBody e-recording-package-details">
                                                <strong>Order Details:</strong>
                                                <p>
                                                    <strong>Status: </strong> 
                                                    {{ !empty($order->simplifile_status) ? $order->simplifile_status : 'N/A' }}
                                                    @switch(session('admin_role'))
                                                        @case(\App\Models\admin::ROLE_SUPER_ADMIN)
                                                        @case(\App\Models\admin::ROLE_ATTORNEY_ADMIN)
                                                        @case(\App\Models\admin::ROLE_STAFF_ADMIN)
                                                            @if ($order->simplifile_status != ERecord::STATUS_RECORDED)
                                                                <a href="#!" id="reupload-document" class="ml-3" data-toggle="modal" data-target="#reuploadModal">Upload Documents</a>
                                                            @endif
                                                        @break
                                                    @endswitch
                                                </p>
                                                <p><strong>Package Name: </strong> {{ $order->package_name }}</p>
                                                <p><strong>County Name: </strong> {{ $order->county_id }}</p>
                                                <p><strong>Service Level: </strong> {{ $result }}</p>
                                                <p><strong>Status By: </strong> {{ $order->attempt_date }}
                                                    {{ $formattedTime }}</p>
                                                <input type='hidden' class="form-control"
                                                    placeholder="Choose your date & time" id="status_by_date"
                                                    value="{{ $datetimeLocalValue }}" />
                                                <input type='hidden' class="form-control" id="order_job_status_id"
                                                    value="{{ $order->jobStatus[0]->id }}" />
                                                <p><strong>Hold Until:</strong> <input type='datetime-local'
                                                        class="form-control" placeholder="Choose your date & time"
                                                        id="hold_until" value="{{ $datetimeLocalValue }}" /></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="heads d-flex justify-content-between">
                                                <p><strong>Location: </strong> {{ $order->state_name }}</p>
                                                <p><strong>Office: </strong> Countrywide Process, LLC</p>
                                            </div>
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> <small class="btn btn-primary btn-sm"
                                                    data-toggle="modal" data-target="#viewModal">View</small>

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @foreach ($order->e_records as $k => $doc)
                                                    <p><a target="_blank" href="{{ route('getS3File', base64_encode($doc->doc_file)) }}">{{ $doc->doc_file }}</a>
                                                    </p>
                                                @endforeach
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
                                                            <th>Type</th>
                                                            <th>Name</th>
                                                            <th>Link</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($order->e_records as $k => $doc)
                                                            <tr>
                                                                <td>{{ $doc->id }}</td>
                                                                <td>
                                                                    <p class="editTitle">{{ $doc->doc_id }}</p>
                                                                </td>
                                                                <td>
                                                                    <p class="editTitle">{{ $doc->doc_name }}</p>
                                                                </td>
                                                                <td>
                                                                    <a target="_blank" href="{{  route('getS3File', base64_encode($doc->doc_file)) }}">Link</a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Locations▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="btn-group d-flex align-items-center">
                                                <span><a href="#" class="btn btn-sm btn-dark d-none" data-toggle="modal"
                                                        data-target="#addressModal">Add Address</a></span>
                                            </div>
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>County</td>
                                                            <td>
                                                                {{ $order->state_name }}
                                                            </td>
                                                            <td>{{ $result }} ({{ $attempt_date_time }})</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6>Fees ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <p>Statutory Fees</p>
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Doc ID</th>
                                                            <th>Service</th>
                                                            <th>Fee</th>
                                                            <th>Submission Fee</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $total_amount = 0;
                                                            $submission_total = 0;
                                                        @endphp
                                                        @foreach ($order->e_records as $k => $doc)
                                                        @php
                                                            $total_amount += $doc->fees_charges;
                                                            $submission_total += $doc->submission_fee;
                                                        @endphp
                                                            <tr>
                                                                <td>{{ $doc->doc_name }}</td>
                                                                <td>{{ $doc->doc_id }}</td>
                                                                <td>{{ $result }}</td>
                                                                <td>${{ $doc->fees_charges }}</td>
                                                                <td>${{ $doc->submission_fee }}</td>
                                                            </tr>
                                                        @endforeach
                                                        @php
                                                            $final_amount = $total_amount + $submission_total;
                                                        @endphp
                                                        <tr>
                                                            <td colspan="4">
                                                                Total:
                                                            </td>
                                                            <td>${{ number_format($final_amount, 2) }}</td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <p>Service Fees</p>
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Description</th>
                                                            <th>Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="1">
                                                                Total:
                                                            </td>
                                                            <td>${{ number_format($order->jobStatus[0]->amount, 2) }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        @if ($order->status == OrderJobsStatus::STATUS_COMPLETED)
                                            <div class="btn-group d-flex align-items-center">
                                                <span><a target="_blank"
                                                        href="/download-invoice/{{ $order->invoice_id }}"
                                                        class="btn btn-primary">View Invoice</a></span>
                                                <p><strong>Billed on {{ $order->post_date }}</strong>
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="btn-group d-flex justify-content-start" style="margin-top: 20px;">
                                        <strong>Payment Method: </strong>
                                        @if ($order->user->open_credit)
                                            <p>Open Credit. Your account will be billed for this order.</p>
                                        @else
                                            @if (!empty($paymentInfo) && isset($paymentInfo['customer_id']))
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
                                            @endif
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="menu1">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-md-6">
                                            @php
                                                $attemptType = $order->attempt_type; // Your JSON encoded data
                                                $arrayAttemptType = json_decode($attemptType, true); // Decode the JSON data to an array
                                                $result = ucfirst($arrayAttemptType[0]);
                                                // Sample time
                                                $time = $order->attempt_time;

                                                // Convert the time to a timestamp
                                                $timestamp = strtotime($time);

                                                // Format the time to "h:i A" format
                                                $formattedTime = date('h:i A', $timestamp);

                                                // Add periods to "AM" or "PM"
                                                $formattedTime = str_replace('AM', 'A.M.', $formattedTime);
                                                $formattedTime = str_replace('PM', 'P.M.', $formattedTime);

                                                $attempt_date_time = json_decode($time, true)[0];

                                                if ($order->hold_until) {
                                                    $dateString = $order->hold_until;
                                                } else {
                                                    $dateString = $order->attempt_date . '' . $formattedTime;
                                                }

                                                // Convert to a Unix timestamp
                                                $timestamp = strtotime($dateString);

                                                // Format the timestamp to the 'datetime-local' format
                                                $datetimeLocalValue = date('Y-m-d\TH:i', $timestamp);
                                            @endphp
                                            <div class="boxBody e-recording-package-details">
                                                <strong>Order Details:</strong>
                                                <p>
                                                    <strong>Status: </strong> 
                                                    {{ !empty($order->simplifile_status) ? $order->simplifile_status : 'N/A' }}
                                                    @switch(session('admin_role'))
                                                        @case(\App\Models\admin::ROLE_SUPER_ADMIN)
                                                        @case(\App\Models\admin::ROLE_ATTORNEY_ADMIN)
                                                        @case(\App\Models\admin::ROLE_STAFF_ADMIN)
                                                            @if ($order->simplifile_status != ERecord::STATUS_RECORDED)
                                                                <a href="#!" id="reupload-document" class="ml-3" data-toggle="modal" data-target="#reuploadModal">Upload Documents</a>
                                                            @endif
                                                        @break
                                                    @endswitch
                                                </p>
                                                <p><strong>Package Name: </strong> {{ $order->package_name }}</p>
                                                <p><strong>County Name: </strong> {{ $order->county_id }}</p>
                                                <p><strong>Service Level: </strong> {{ $result }}</p>
                                                <p><strong>Status By: </strong> {{ $order->attempt_date }}
                                                    {{ $formattedTime }}</p>
                                                <p><strong>Hold Until:</strong> <span
                                                    class="hold_until_date">{{ $order->jobStatus[0]->hold_until }}</span></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="heads d-flex justify-content-between">
                                                <p><strong>Location: </strong> {{ $order->state_name }}</p>
                                                <p><strong>Office: </strong> Countrywide Process, LLC</p>
                                            </div>
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> <small class="btn btn-primary btn-sm"
                                                    data-toggle="modal" data-target="#viewModal">View</small>

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @foreach ($order->e_records as $k => $doc)
                                                    <p><a target="_blank" href="{{ route('getS3File', base64_encode($doc->doc_file)) }}">{{ $doc->doc_file }}</a>
                                                    </p>
                                                @endforeach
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
                                            <div class="btn-group d-flex align-items-center">
                                                <span><a href="#" class="btn btn-sm btn-dark d-none" data-toggle="modal"
                                                        data-target="#addressModal">Add Address</a></span>
                                            </div>
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>County</td>
                                                            <td>
                                                                {{ $order->state_name }}
                                                            </td>
                                                            <td>{{ $result }} ({{ $attempt_date_time }})</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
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
                                        <p><strong>Email will be sent to: </strong>
                                            {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="add-status">
                                                    <form method="post" id="add-status-job-form">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Date/Time </th>
                                                                <th>Status</th>
                                                                <th>Related Orders</th>
                                                                <th>Internal Office Note</th>
                                                                <th width="150px">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <input type="hidden" name="job_number"
                                                                value="">
                                                            <input type="hidden" name="order_id"
                                                                value="{{ $order->id }}">

                                                            <tr style="display: none;" id="add-status-job-form-wrapper">
                                                                <td>
                                                                    <input name="date_time" required type='datetime-local'
                                                                        class="form-control" id='status-time' />
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Received">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_RECEIVED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Dispatched">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_DISPATCHED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if (count($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_COMPLETED)) > 0)
                                                                            <optgroup label="Completed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_COMPLETED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        @if (count($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_EXECUTED)) > 0)
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        <optgroup label="Closed">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_CLOSED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Cancelled">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_CANCELLED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    </select>

                                                                    <div id="child-status-parent" class="mt-2"
                                                                        style="display: none">
                                                                        <select name="child_status_id"
                                                                            id="child-status-type" class="form-control">

                                                                        </select>
                                                                    </div>

                                                                    <div id="status-additional-info" class="mt-2"
                                                                        style="display: none">
                                                                        <input type="text"
                                                                            name="status_additional_info"
                                                                            id="status_additional_info"
                                                                            class="form-control" />
                                                                    </div>

                                                                </td>
                                                                <td>
                                                                    <input name="related_orders"
                                                                        class="height-auto form-control"
                                                                        id='related_orders' placeholder="" />
                                                                </td>
                                                                <td>
                                                                    <textarea rows="5" name="note" class="form-control" id='internal_office_note'></textarea>
                                                                </td>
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
                                                                            $status->child_status->name,
                                                                        )
                                                                            ? $status->child_status->name
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status->additional_info
                                                                        )
                                                                            ? ' - ' . $status->additional_info
                                                                            : '';

                                                                        $serveeInfo = !empty($order->jobStatus[0]->servee_info)
                                                                            ? json_decode($order->jobStatus[0]->servee_info)
                                                                            : [];
                                                                        $completedInfo = !empty($order->jobStatus[0]->completed_info)
                                                                            ? json_decode($order->jobStatus[0]->completed_info)
                                                                            : [];
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $status->date . ' ' . $status->time }}
                                                                        </td>
                                                                        <td>
                                                                            {!! $status->status->name . $additionalInfo . '<br>' . $childStatus !!}<br>
                                                                            @if (!empty($serveeInfo) && $status->status->type == \App\Models\ProcessServerStatus::STATUS_EXECUTED)
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                    {{ !empty($serveeInfo->servee_title) ? $serveeInfo->servee_title : 'N/A' }}<br>
                                                                                    <strong>Registered Agent:</strong>
                                                                                    {{ !empty($serveeInfo->servee_agent) ? $serveeInfo->servee_agent : 'N/A' }}<br>
                                                                                    <strong>Age:</strong>
                                                                                    {{ $serveeInfo->servee_age ?? 'N/A' }}<br>
                                                                                    <strong>Race:</strong>
                                                                                    {{ $serveeInfo->servee_race ?? 'N/A' }}<br>
                                                                                    <strong>Gender:</strong>
                                                                                    {{ $serveeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                    <strong>Height:</strong>
                                                                                    {{ $serveeInfo->servee_height }}<br>
                                                                                    <strong>Weight:</strong>
                                                                                    {{ $serveeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                    <strong>Hair:</strong>
                                                                                    {{ $serveeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                    <strong>Other:</strong>
                                                                                    {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @else
                                                                                    @if (!empty($serveeInfo->servee_mailing_date))
                                                                                        <strong>Mailing Date:</strong>
                                                                                        {{ $serveeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                        <strong>Mailed From City:</strong>
                                                                                        {{ $serveeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                        <strong>Other Info:</strong>
                                                                                        {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                    @endif
                                                                                @endif
                                                                            @elseif(!empty($completedInfo) && $status->status->type == \App\Models\ProcessServerStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Were tendered to the witness's
                                                                                    public entity employer as required by
                                                                                    Goverment Code section 68097.2:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                <strong>The amount tendered was:</strong>
                                                                                {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td>{{ $status->note }}</td>
                                                                        <td>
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
                        <div class="tab-pane fade" id="menu2">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-md-6">
                                            <div class="boxBody e-recording-package-details">
                                                <strong>Order Details:</strong>
                                                <p>
                                                    <strong>Status: </strong> 
                                                    {{ !empty($order->simplifile_status) ? $order->simplifile_status : 'N/A' }}
                                                    @switch(session('admin_role'))
                                                        @case(\App\Models\admin::ROLE_SUPER_ADMIN)
                                                        @case(\App\Models\admin::ROLE_ATTORNEY_ADMIN)
                                                        @case(\App\Models\admin::ROLE_STAFF_ADMIN)
                                                            @if ($order->simplifile_status != ERecord::STATUS_RECORDED)
                                                                <a href="#!" id="reupload-document" class="ml-3" data-toggle="modal" data-target="#reuploadModal">Upload Documents</a>
                                                            @endif
                                                        @break
                                                    @endswitch
                                                </p>
                                                <p><strong>Package Name: </strong> {{ $order->package_name }}</p>
                                                <p><strong>County Name: </strong> {{ $order->county_id }}</p>
                                                <p><strong>Service Level: </strong> {{ $result }}</p>
                                                <p><strong>Status By: </strong> {{ $order->attempt_date }}
                                                    {{ $formattedTime }}</p>
                                                <p><strong>Hold Until:</strong> <span
                                                    class="hold_until_date">{{ $order->jobStatus[0]->hold_until }}</span></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="heads d-flex justify-content-between">
                                                <p><strong>Location: </strong> {{ $order->state_name }}</p>
                                                <p><strong>Office: </strong> Countrywide Process, LLC</p>
                                            </div>
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> <small class="btn btn-primary btn-sm"
                                                    data-toggle="modal" data-target="#viewModal">View</small>

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @foreach ($order->e_records as $k => $doc)
                                                    <p><a target="_blank" href="{{ route('getS3File', base64_encode($doc->doc_file)) }}">{{ $doc->doc_file }}</a>
                                                    </p>
                                                @endforeach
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
                                            <div class="btn-group d-flex align-items-center">
                                                <span><a href="#" class="btn btn-sm btn-dark d-none" data-toggle="modal"
                                                        data-target="#addressModal">Add Address</a></span>
                                            </div>
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>County</td>
                                                            <td>
                                                                {{ $order->state_name }}
                                                            </td>
                                                            <td>{{ $result }} ({{ $attempt_date_time }})</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6>Fees ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <p>Statutory Fees</p>
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Doc ID</th>
                                                            <th>Service</th>
                                                            <th>Fee</th>
                                                            <th>Submission Fee</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $total_amount = 0;
                                                            $submission_total = 0;
                                                        @endphp
                                                        @foreach ($order->e_records as $k => $doc)
                                                        @php
                                                            $total_amount += $doc->fees_charges;
                                                            $submission_total += $doc->submission_fee;
                                                        @endphp
                                                            <tr>
                                                                <td>{{ $doc->doc_name }}</td>
                                                                <td>{{ $doc->doc_id }}</td>
                                                                <td>{{ $result }}</td>
                                                                <td>${{ $doc->fees_charges }}</td>
                                                                <td>${{ $doc->submission_fee }}</td>
                                                            </tr>
                                                        @endforeach
                                                        @php
                                                            $final_amount = $total_amount + $submission_total;
                                                        @endphp
                                                        <tr>
                                                            <td colspan="4">
                                                                Total:
                                                            </td>
                                                            <td>${{ number_format($final_amount, 2) }}</td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <p>Service Fees</p>
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Description</th>
                                                            <th>Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td colspan="1">
                                                                Total:
                                                            </td>
                                                            <td>${{ number_format($order->jobStatus[0]->amount, 2) }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        @if ($order->status == OrderJobsStatus::STATUS_COMPLETED)
                                            <div class="btn-group d-flex align-items-center">
                                                <span><a target="_blank"
                                                        href="/download-invoice/{{ $order->invoice_id }}"
                                                        class="btn btn-primary">View Invoice</a></span>
                                                <p><strong>Billed on {{ $order->post_date }}</strong>
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="btn-group d-flex justify-content-start" style="margin-top: 20px;">
                                        <strong>Payment Method: </strong>
                                        @if ($order->user->open_credit)
                                            <p>Open Credit. Your account will be billed for this order.</p>
                                        @else
                                            @if (!empty($paymentInfo) && isset($paymentInfo['customer_id']))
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
                                            @endif
                                        @endif

                                    </div>
                                </div>
                            </div>
                            
                            <div class="wraps">
                                <h6 class="pointer">Status Updates ▾</h6>
                                <div class="wraps-inner">
                                    <div class="btn-group d-flex flex-wrap align-items-center">
                                        <p><strong>Email will be sent to: </strong>
                                            {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="add-status">
                                                    <form method="post" id="add-status-job-form">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Date/Time </th>
                                                                <th>Status</th>
                                                                <th>Related Orders</th>
                                                                <th>Internal Office Note</th>
                                                                <th width="150px">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <input type="hidden" name="job_number"
                                                                value="">
                                                            <input type="hidden" name="order_id"
                                                                value="{{ $order->id }}">

                                                            <tr style="display: none;" id="add-status-job-form-wrapper">
                                                                <td>
                                                                    <input name="date_time" required type='datetime-local'
                                                                        class="form-control" id='status-time' />
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Received">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_RECEIVED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Dispatched">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_DISPATCHED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if (count($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_COMPLETED)) > 0)
                                                                            <optgroup label="Completed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_COMPLETED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        @if (count($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_EXECUTED)) > 0)
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        <optgroup label="Closed">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_CLOSED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Cancelled">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_CANCELLED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    </select>

                                                                    <div id="child-status-parent" class="mt-2"
                                                                        style="display: none">
                                                                        <select name="child_status_id"
                                                                            id="child-status-type" class="form-control">

                                                                        </select>
                                                                    </div>

                                                                    <div id="status-additional-info" class="mt-2"
                                                                        style="display: none">
                                                                        <input type="text"
                                                                            name="status_additional_info"
                                                                            id="status_additional_info"
                                                                            class="form-control" />
                                                                    </div>

                                                                </td>
                                                                <td>
                                                                    <input name="related_orders"
                                                                        class="height-auto form-control"
                                                                        id='related_orders' placeholder="" />
                                                                </td>
                                                                <td>
                                                                    <textarea rows="5" name="note" class="form-control" id='internal_office_note'></textarea>
                                                                </td>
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
                                                                            $status->child_status->name,
                                                                        )
                                                                            ? $status->child_status->name
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status->additional_info
                                                                        )
                                                                            ? ' - ' . $status->additional_info
                                                                            : '';

                                                                        $serveeInfo = !empty($order->jobStatus[0]->servee_info)
                                                                            ? json_decode($order->jobStatus[0]->servee_info)
                                                                            : [];
                                                                        $completedInfo = !empty($order->jobStatus[0]->completed_info)
                                                                            ? json_decode($order->jobStatus[0]->completed_info)
                                                                            : [];
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $status->date . ' ' . $status->time }}
                                                                        </td>
                                                                        <td>
                                                                            {!! $status->status->name . $additionalInfo . '<br>' . $childStatus !!}<br>
                                                                            @if (!empty($serveeInfo) && $status->status->type == \App\Models\ProcessServerStatus::STATUS_EXECUTED)
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                    {{ !empty($serveeInfo->servee_title) ? $serveeInfo->servee_title : 'N/A' }}<br>
                                                                                    <strong>Registered Agent:</strong>
                                                                                    {{ !empty($serveeInfo->servee_agent) ? $serveeInfo->servee_agent : 'N/A' }}<br>
                                                                                    <strong>Age:</strong>
                                                                                    {{ $serveeInfo->servee_age ?? 'N/A' }}<br>
                                                                                    <strong>Race:</strong>
                                                                                    {{ $serveeInfo->servee_race ?? 'N/A' }}<br>
                                                                                    <strong>Gender:</strong>
                                                                                    {{ $serveeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                    <strong>Height:</strong>
                                                                                    {{ $serveeInfo->servee_height }}<br>
                                                                                    <strong>Weight:</strong>
                                                                                    {{ $serveeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                    <strong>Hair:</strong>
                                                                                    {{ $serveeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                    <strong>Other:</strong>
                                                                                    {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @else
                                                                                    @if (!empty($serveeInfo->servee_mailing_date))
                                                                                        <strong>Mailing Date:</strong>
                                                                                        {{ $serveeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                        <strong>Mailed From City:</strong>
                                                                                        {{ $serveeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                        <strong>Other Info:</strong>
                                                                                        {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                    @endif
                                                                                @endif
                                                                            @elseif(!empty($completedInfo) && $status->status->type == \App\Models\ProcessServerStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Were tendered to the witness's
                                                                                    public entity employer as required by
                                                                                    Goverment Code section 68097.2:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                <strong>The amount tendered was:</strong>
                                                                                {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td>{{ $status->note }}</td>
                                                                        <td>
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
                        <div class="tab-pane fade" id="menu3">
                            <div class="wraps">
                                <h6>Details ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-md-6">
                                            <div class="boxBody e-recording-package-details">
                                                <strong>Order Details:</strong>
                                                <p>
                                                    <strong>Status: </strong> 
                                                    {{ !empty($order->simplifile_status) ? $order->simplifile_status : 'N/A' }}
                                                    @switch(session('admin_role'))
                                                        @case(\App\Models\admin::ROLE_SUPER_ADMIN)
                                                        @case(\App\Models\admin::ROLE_ATTORNEY_ADMIN)
                                                        @case(\App\Models\admin::ROLE_STAFF_ADMIN)
                                                            @if ($order->simplifile_status != ERecord::STATUS_RECORDED)
                                                                <a href="#!" id="reupload-document" class="ml-3" data-toggle="modal" data-target="#reuploadModal">Upload Documents</a>
                                                            @endif
                                                        @break
                                                    @endswitch
                                                </p>
                                                <p><strong>Package Name: </strong> {{ $order->package_name }}</p>
                                                <p><strong>County Name: </strong> {{ $order->county_id }}</p>
                                                <p><strong>Service Level: </strong> {{ $result }}</p>
                                                <p><strong>Status By: </strong> {{ $order->attempt_date }}
                                                    {{ $formattedTime }}</p>
                                                <p><strong>Hold Until:</strong> <span
                                                    class="hold_until_date">{{ $order->jobStatus[0]->hold_until }}</span></p>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="heads d-flex justify-content-between">
                                                <p><strong>Location: </strong> {{ $order->state_name }}</p>
                                                <p><strong>Office: </strong> Countrywide Process, LLC</p>
                                            </div>
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> <small class="btn btn-primary btn-sm"
                                                    data-toggle="modal" data-target="#viewModal">View</small>

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @foreach ($order->e_records as $k => $doc)
                                                    <p><a target="_blank" href="{{ route('getS3File', base64_encode($doc->doc_file)) }}">{{ $doc->doc_file }}</a>
                                                    </p>
                                                @endforeach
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
                                            <div class="btn-group d-flex align-items-center">
                                                <span><a href="#" class="btn btn-sm btn-dark d-none" data-toggle="modal"
                                                        data-target="#addressModal">Add Address</a></span>
                                            </div>
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Туре</th>
                                                            <th>Address</th>
                                                            <th>Service Level</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>County</td>
                                                            <td>
                                                                {{ $order->state_name }}
                                                            </td>
                                                            <td>{{ $result }} ({{ $attempt_date_time }})</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6>Deliverables ▾</h6>
                                <div class="wraps-inner">
                                    <div class="row justify-content-between">
                                        <div class="col-12">

                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Document Name</th>
                                                            <th>Document</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                           $i = 0; 
                                                        @endphp
                                                        @foreach ($order->e_records as $k => $doc)
                                                        @php
                                                            $i++;
                                                        @endphp
                                                            <tr>
                                                                <td>{{ $i }}</td>
                                                                <td>{{ $doc->doc_name }}</td>
                                                                <td>{!! !empty($doc->recorded_document) ? '<a target="_blank" href="'. route('getS3File', $doc->recorded_document) .'">Link</a>' : 'N/A'!!}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="wraps">
                                <h6 class="pointer">Status Updates ▾</h6>
                                <div class="wraps-inner">
                                    <div class="btn-group d-flex flex-wrap align-items-center">
                                        <p><strong>Email will be sent to: </strong>
                                            {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>
                                    </div>
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="add-status">
                                                    <form method="post" id="add-status-job-form">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Date/Time </th>
                                                                <th>Status</th>
                                                                <th>Related Orders</th>
                                                                <th>Internal Office Note</th>
                                                                <th width="150px">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            <input type="hidden" name="job_number"
                                                                value="">
                                                            <input type="hidden" name="order_id"
                                                                value="{{ $order->id }}">

                                                            <tr style="display: none;" id="add-status-job-form-wrapper">
                                                                <td>
                                                                    <input name="date_time" required type='datetime-local'
                                                                        class="form-control" id='status-time' />
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Received">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_RECEIVED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Dispatched">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_DISPATCHED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if (count($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_COMPLETED)) > 0)
                                                                            <optgroup label="Completed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_COMPLETED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        @if (count($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_EXECUTED)) > 0)
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
                                                                        <optgroup label="Closed">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_CLOSED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        <optgroup label="Cancelled">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_CANCELLED) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    </select>

                                                                    <div id="child-status-parent" class="mt-2"
                                                                        style="display: none">
                                                                        <select name="child_status_id"
                                                                            id="child-status-type" class="form-control">

                                                                        </select>
                                                                    </div>

                                                                    <div id="status-additional-info" class="mt-2"
                                                                        style="display: none">
                                                                        <input type="text"
                                                                            name="status_additional_info"
                                                                            id="status_additional_info"
                                                                            class="form-control" />
                                                                    </div>

                                                                </td>
                                                                <td>
                                                                    <input name="related_orders"
                                                                        class="height-auto form-control"
                                                                        id='related_orders' placeholder="" />
                                                                </td>
                                                                <td>
                                                                    <textarea rows="5" name="note" class="form-control" id='internal_office_note'></textarea>
                                                                </td>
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
                                                                            $status->child_status->name,
                                                                        )
                                                                            ? $status->child_status->name
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status->additional_info
                                                                        )
                                                                            ? ' - ' . $status->additional_info
                                                                            : '';

                                                                        $serveeInfo = !empty($order->jobStatus[0]->servee_info)
                                                                            ? json_decode($order->jobStatus[0]->servee_info)
                                                                            : [];
                                                                        $completedInfo = !empty($order->jobStatus[0]->completed_info)
                                                                            ? json_decode($order->jobStatus[0]->completed_info)
                                                                            : [];
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $status->date . ' ' . $status->time }}
                                                                        </td>
                                                                        <td>
                                                                            {!! $status->status->name . $additionalInfo . '<br>' . $childStatus !!}<br>
                                                                            @if (!empty($serveeInfo) && $status->status->type == \App\Models\ProcessServerStatus::STATUS_EXECUTED)
                                                                                @if (isset($serveeInfo->servee_race))
                                                                                    <strong>Title or Relationship:</strong>
                                                                                    {{ !empty($serveeInfo->servee_title) ? $serveeInfo->servee_title : 'N/A' }}<br>
                                                                                    <strong>Registered Agent:</strong>
                                                                                    {{ !empty($serveeInfo->servee_agent) ? $serveeInfo->servee_agent : 'N/A' }}<br>
                                                                                    <strong>Age:</strong>
                                                                                    {{ $serveeInfo->servee_age ?? 'N/A' }}<br>
                                                                                    <strong>Race:</strong>
                                                                                    {{ $serveeInfo->servee_race ?? 'N/A' }}<br>
                                                                                    <strong>Gender:</strong>
                                                                                    {{ $serveeInfo->servee_gender ?? 'N/A' }}<br>
                                                                                    <strong>Height:</strong>
                                                                                    {{ $serveeInfo->servee_height }}<br>
                                                                                    <strong>Weight:</strong>
                                                                                    {{ $serveeInfo->servee_weight ?? 'N/A' }}<br>
                                                                                    <strong>Hair:</strong>
                                                                                    {{ $serveeInfo->servee_hair ?? 'N/A' }}<br>
                                                                                    <strong>Other:</strong>
                                                                                    {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                @else
                                                                                    @if (!empty($serveeInfo->servee_mailing_date))
                                                                                        <strong>Mailing Date:</strong>
                                                                                        {{ $serveeInfo->servee_mailing_date ?? 'N/A' }}<br>
                                                                                        <strong>Mailed From City:</strong>
                                                                                        {{ $serveeInfo->servee_mailing_city ?? 'N/A' }}<br>
                                                                                        <strong>Other Info:</strong>
                                                                                        {{ $serveeInfo->servee_other ?? 'N/A' }}<br>
                                                                                    @endif
                                                                                @endif
                                                                            @elseif(!empty($completedInfo) && $status->status->type == \App\Models\ProcessServerStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Were tendered to the witness's
                                                                                    public entity employer as required by
                                                                                    Goverment Code section 68097.2:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                <strong>The amount tendered was:</strong>
                                                                                {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td>{{ $status->note }}</td>
                                                                        <td>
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
                    <p><strong>Special Instructions:</strong><span id="special_instructions"> Please Advance  Recorders Fees</span></p>
                    <span><a href="#" class="btn btn-dark btn-sm special_instruction_copy""><i class="ti-files"></i></a></span>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="reuploadModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Reupload Files</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="reuploadFiles" enctype="multipart/form-data">
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <h4>Rejection Reason:</h4>
                                <p>{{ $order->record_rejection_reason }}</p>
                                <hr>
                            </div>
                            @foreach ( $order->e_records as $key => $record )
                                <div class="col-md-12 mb-3">
                                    <label>{{ $record->doc_name .'(' . $record->doc_id . ')' }}</label>
                                    <input type='file' required class="form-control-file" name="doc_file[]" />
                                    <input type="hidden" name="doc_id[]" value="{{ $record->id }}">
                                </div>
                            @endforeach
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
    <div class="modal" id="editModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Edit address</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="orderJobStatusAddressForm">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <input type='text' class="form-control" id='job_status_address' placeholder="Address"
                                    value="{{ $order->address }}" />
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type='text' class="form-control" id='job_status_city' placeholder="City"
                                    value="{{ $order->city }}" />
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type='text' class="form-control" id='job_status_state' placeholder="State"
                                    value="{{ $order->state }}" />
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type='text' class="form-control" id='job_status_zip_code'
                                    placeholder="Zip Code" value="{{ $order->zip_code }}" />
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
                    <h4 class="modal-title">Edit address</h4>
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

    <div class="modal" id="serveeInfoModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">Extra Information</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <form id="add-status-job-form-modal" method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-2 complete-job-section">
                                <label>Payment Status</label>
                                <div class="form-check">
                                    <input class="form-check-input ml-0" required type="radio" name="payment_status"
                                        id="was_paid" value="paid">
                                    <label class="form-check-label" for="was_paid">
                                        Paid
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12 mb-2 complete-job-section">
                                <div class="form-check">
                                    <input class="form-check-input ml-0" required type="radio" name="payment_status"
                                        id="was_not_paid" value="not_paid">
                                    <label class="form-check-label" for="was_not_paid">
                                        Not Paid
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-12 complete-job-section">
                                <div id="amount-container" class="amount-input form-group mt-3" style="display: none">
                                    <label for="amount">Amount</label>
                                    <input type="text" class="form-control" id="paid_amount" name="paid_amount"
                                        placeholder="Enter amount">
                                </div>
                            </div>
                            <div class="col-md-12 mb-2 complete-job-section">
                                <div class="form-check">
                                    <input class="form-check-input ml-0" value="On" type="checkbox"
                                        name="witness_public_entity" id="witness_public_entity">
                                    <label class="form-check-label" for="witness_public_entity">
                                        Were tendered to the witness's public entity employer as required by Goverment Code
                                        section 68097.2. The amount tendered was(specify): $
                                    </label>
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

                            <div class="col-md-12 mb-2 serve-mail">
                                <input type="date" placeholder="Mailing Date" required class="form-control"
                                    name="servee_mailing_date" id="servee_mailing_date" />
                            </div>
                            <div class="col-md-12 mb-2 serve-mail">
                                <input type="text" placeholder="Mailed From City"
                                    value="{{ !empty($serverInfo ? $serverInfo->city . ', ' . $serverInfo->state : '') }}"
                                    required class="form-control" name="servee_mailing_city" id="servee_mailing_city" />
                            </div>

                            <div class="col-md-12 mb-2 serve-no-mail">
                                <select name="servee_title" class="form-control " id="servee-title">
                                    <option value="">Select Title or Relationship</option>
                                    <optgroup label="Business Relationships">
                                        <option value="Boss">Boss</option>
                                        <option value="Co-worker">Co-worker</option>
                                        <option value="Employee">Employee</option>
                                        <option value="Employer">Employer</option>
                                        <option value="Manager">Manager</option>
                                        <option value="Person Apparently in Charge of Business">Person Apparently in Charge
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
                            <div class="col-md-12 mb-2 serve-no-mail">
                                <input type='text' name="servee_agent" required class="form-control"
                                    id='registered-agent' placeholder="Name of Authroized Person" />
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail">
                                <select name="servee_race" required class="form-control" id="race">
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
                            <div class="col-md-6 mb-2 serve-no-mail">
                                <select class="form-control" required name="servee_age" id="age">
                                    <option value="">Select Age</option>
                                    @for ($i = 18; $i <= 100; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail">
                                <select name="servee_gender" required class="form-control" id="gender">
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="unknown">Unknown</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail">
                                <input type='number' name="servee_weight" required class="form-control" id='weight'
                                    placeholder="Weight in Pounds" />
                            </div>
                            <div class="col-md-3 mb-2 serve-no-mail">
                                <input type='number' name="servee_height_feet" required class="form-control"
                                    id='height_feet' placeholder="Feet" />
                            </div>
                            <div class="col-md-3 mb-2 serve-no-mail">
                                <input type='number' name="servee_height_inches" required class="form-control"
                                    id='height_inches' placeholder="Inches" />
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail">
                                <select name="servee_hair" required class="form-control" id="hair">
                                    <option value="">Select Hair Color</option>
                                    @foreach (\App\Models\Serve::HAIR_COLORS as $color)
                                        <option value="{{ $color }}">{{ $color }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-2 other-info">
                                <textarea class="form-control" name="servee_other" id='other' placeholder="Other Info"></textarea>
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
@endsection

@section('custom_js')
    <script>
        var tagify = new Tagify($("#related_orders")[0]);

        $("#reuploadFiles").on('submit', async function(e) {
            e.preventDefault();

            var formData = new FormData($('#reuploadFiles')[0]);

            await $.ajax({
                type: "POST",
                url: "/reupload-rejected-recording",
                data: formData,
                contentType: false,  // Prevent jQuery from setting the content type
                processData: false,  // Prevent jQuery from converting the FormData into a string
                success: (response) => {
                    if( response.status ) {
                        toastr.success(response.message);
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: () => {
                    toastr.error("There was an error. Please try again");
                },
            });
        })

        function openStatusForm(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper").show();
        }

        function closeStatusForm(e) {
            e.preventDefault();
            $("#add-status-job-form-wrapper").hide();
            $("#child-status-parent").hide();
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

        function closeChildStatus() {
            $("#child-status-type").attr('required', false);
            $("#child-status-parent").hide();
            var $select = $('#child-status-type');
            $select.empty();
        }

        function openChildStatus(data) {
            var $select = $('#child-status-type');
            $select.empty();
            $select.append('<option value="">Select Addition Info</option>');
            $.each(data, function(index, item) {
                $select.append('<option value="' + item.id + '">' + item.name +
                    '</option>');
            });
            $("#child-status-type").attr('required', true);
            $("#child-status-parent").show();
        }

        function closeAdditionalInfo() {
            $("#status_additional_info").attr('required', false);
            $("#status_additional_info").attr('placeholder', '');
            $("#status_additional_info").val('');
            $("#status-additional-info").hide();
        }

        function openAdditionalInfo(placeholder, required) {
            if (required) {
                $("#status_additional_info").attr('required', true);
            }
            $("#status_additional_info").attr('placeholder', placeholder);
            $("#status_additional_info").val('');
            $("#status-additional-info").show();
        }

        $("#add-status-btn").on('click', function(e) {
            e.preventDefault();

            var errorMessages = "";

            // Check if the date_time input is required
            var dateInput = $("#status-time");
            if (dateInput.prop("required") && !dateInput.val()) {
                errorMessages += "Date/Time is required.<br>";
                $(dateInput).addClass("is-invalid");
            } else {
                $(dateInput).removeClass("is-invalid");
            }

            // Check if the status_id select is required
            var statusSelect = $("#status-type");
            if (statusSelect.prop("required") && !statusSelect.val()) {
                errorMessages += "Status is required.<br>";
                $(statusSelect).addClass("is-invalid");
            } else {
                $(statusSelect).removeClass("is-invalid");
            }

            var childStatus = $("#child-status-type");
            if (childStatus.prop("required") && !childStatus.val()) {
                errorMessages += "Additional Info is required.<br>";
                $(childStatus).addClass("is-invalid");
            } else {
                $(childStatus).removeClass("is-invalid");
            }

            var additionalInfo = $("#status_additional_info");
            if (additionalInfo.prop("required") && !additionalInfo.val()) {
                errorMessages += "Enter Name Of Person.<br>";
                $(additionalInfo).addClass("is-invalid");
            } else {
                $(additionalInfo).removeClass("is-invalid");
            }

            if (errorMessages) {
                toastr.error(errorMessages);
            } else {
                var selectedOption = $("#status-type").find("option:selected");
                var optgroupLabel = selectedOption.closest("optgroup").attr("label");

                $.ajax({
                    type: "POST",
                    url: "/check-status-type",
                    data: {
                        statusId: $("#status-type").val()
                    },
                    success: (response) => {
                        if (response.valid) {
                            addStatus();
                        } else {

                            $("#servee_mailing_date").val($("#status-time").val().split('T')[0]);

                            var selectedOptionText = $("#status-type option:selected").text().trim();
                            $(".complete-job-section").find('input').attr('required', false);
                            $(".complete-job-section").hide();

                            if (
                                selectedOptionText.includes("Posted") ||
                                selectedOptionText.includes("Sub-Served")
                            ) {
                                $(".serve-mail").show();
                                $(".serve-mail").find('input').attr('required', true);

                                if (selectedOptionText.includes("Posted")) {
                                    $(".serve-no-mail").find('input').attr('required', false);
                                    $(".serve-no-mail").find('select').attr('required', false);
                                    $(".serve-no-mail").hide();
                                } else {
                                    $(".serve-no-mail").find('input').attr('required', true);
                                    $(".serve-no-mail").find('select').attr('required', true);
                                    $(".serve-no-mail").show();
                                }
                            } else {
                                if (response.data.type == '{{ \App\Models\ProcessServerStatus::STATUS_COMPLETED }}') {

                                    $(".serve-no-mail").find('input').attr('required', false);
                                    $(".serve-no-mail").find('select').attr('required', false);
                                    $(".serve-no-mail").hide();

                                    $(".serve-mail").hide();
                                    $(".other-info").hide();
                                    $(".serve-mail").find('input').attr('required', false);
                                    $(".serve-mail").find('select').attr('required', false);

                                    $("#servee-title").parent().hide();
                                    $("#servee-title").attr('required', false);

                                    $(".complete-job-section").find('input').not(
                                        '#witness_public_entity').attr('required', true);
                                    $(".complete-job-section").show();
                                } else {
                                    $(".serve-mail").hide();
                                    $(".serve-mail").find('input').attr('required', false);
                                    $(".serve-mail").find('select').attr('required', false);

                                    $(".serve-no-mail").find('input').attr('required', true);
                                    $(".serve-no-mail").find('select').attr('required', true);
                                    $(".serve-no-mail").show();

                                    if (selectedOptionText.includes('Personally Served')) {
                                        $("#servee-title").parent().hide();
                                        $("#servee-title").attr('required', false);
                                    }
                                }
                            }

                            $("#registered-agent").parent().hide();
                            $("#registered-agent").attr('required', false);
                            $("#serveeInfoModal").modal('show');
                        }
                    },
                    error: () => {
                        return toastr.error("There was an error. Please try again");
                    },
                });
            }

        })

        async function addStatus() {
            var serveeFormData = $("#add-status-job-form-modal").serializeArray();
            var formData = $("#add-status-job-form").serializeArray();

            // Merge the two serialized form data arrays into a single object
            var mergedData = {};
            $.each(serveeFormData, function(_, field) {
                mergedData[field.name] = field.value;
            });
            $.each(formData, function(_, field) {
                mergedData[field.name] = field.value;
            });

            try {
                const response = await $.ajax({
                    type: "POST",
                    url: "/create-order-status-erecording",
                    data: mergedData
                });

                if (response.status) {

                    if (response.statusData.type === '{{ \App\Models\ProcessServerStatus::STATUS_COMPLETED }}' && response.pos_name !== '') {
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
                            const signatureHeight = 50;  // adjust as necessary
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
                            }

                            var html = '<tr><td>' + response.date + '</td><td>' + response.statusName + '<br>' +
                                response.serveeInfo +
                                '</td><td>' + response.reltedOrders + '</td><td>' + response.note +
                                '</td><td></td></tr>';
                            $("#add-status-job-form-wrapper").after(html);

                            $("#add-status-job-form-wrapper").hide();
                            resetAddStatusForm();
                            $("#serveeInfoModal").modal('hide');
                        } catch (error) {
                            toastr.error('Failed to add signature to the PDF.');
                        }
                    } else {
                        toastr.success(response.message);

                        if (response.statusOptions !== '') {
                            $("#status-type").html(response.statusOptions);
                        }

                        var html = '<tr><td>' + response.date + '</td><td>' + response.statusName + '<br>' +
                            response.serveeInfo +
                            '</td><td>' + response.reltedOrders + '</td><td>' + response.note +
                            '</td><td></td></tr>';
                        $("#add-status-job-form-wrapper").after(html);

                        $("#add-status-job-form-wrapper").hide();
                        resetAddStatusForm();
                        $("#serveeInfoModal").modal('hide');

                        if( response.statusData.type === '{{ \App\Models\ProcessServerStatus::STATUS_COMPLETED }}' ) {
                            window.location.reload();
                        }
                    }
                } else {
                    toastr.error(response.message);
                }
            } catch (error) {
                toastr.error("There was an error. Please try again.");
            }
        }

        async function uploadToS3(fileName, pdfBytes) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const formData = new FormData();
            formData.append('file', new Blob([pdfBytes], { type: 'application/pdf' }));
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
            addStatus();
        })

        $("#status-type").on('change', function(e) {
            e.preventDefault();

            $.ajax({
                type: "GET",
                url: "/process-server-child-types/" + $(this).val(),
                success: (response) => {
                    if (response.status) {
                        closeAdditionalInfo();
                        openChildStatus(response.data);
                    } else {
                        if (response.statusInfo.type === 'executed') {
                            closeChildStatus();

                            if (response.statusInfo.additional_info_placeholder !== '' && response
                                .statusInfo.additional_info_placeholder !== null) {
                                openAdditionalInfo(response.statusInfo.additional_info_placeholder,
                                    response.statusInfo.required);
                            } else {
                                closeAdditionalInfo();
                            }
                        }
                    }
                },
                error: () => {
                    toastr.error("There was an error. Please try again");
                },
            });
        })
    </script>

    <script type="text/javascript">
        $(function() {
            $('input[name="payment_status"]').on('change', function() {
                if ($(this).val() === 'paid') {
                    $('#amount-container').show();
                    $('#paid_amount').attr('required', true);
                } else {
                    $('#amount-container').hide();
                    $('#paid_amount').attr('required', false);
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
                    error: () => {
                        toastr.error("There was an error please try again");
                    },
                });
            })

            $("#print-service-copy").on('click', function(e) {
                e.preventDefault();

                var link = $(this).attr('href');

                $.ajax({
                    type: "GET",
                    url: link,
                    success: (response) => {
                        if (response && Array.isArray(response.files)) {
                            response.files.forEach(function(item) {
                                if (item) {
                                    window.open(item, '_blank');
                                }
                            });
                        } else {
                            toastr.error('Invalid response data format');
                        }
                    },
                    error: () => {
                        toastr.error("Service Copy could not be generated");
                    },
                });
            })

            $("#generate-service-copy").on('click', function(e) {
                e.preventDefault();

                var link = $(this).attr('href');

                $.ajax({
                    type: "GET",
                    url: link,
                    success: (response) => {
                        if (response.status) {
                            var html = "<a target='_blank' href=" + response.service_link +
                                ">" + response
                                .service_name + "</a>";

                            $("#service-copy").html(html);

                            toastr.success("Service Copy generated successfully");
                        } else {
                            $("#secureDocModel").modal('show');
                            toastr.error(response.message);
                        }
                    },
                    error: () => {
                        $("#secureDocModel").modal('show');
                        toastr.error("Service Copy could not be generated");
                    },
                });
            })

            $("#dispatch-button").on('click', function(e) {
                e.preventDefault();

                let serverId = $("#server_id").val();

                let _token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: "{{ route('dispatchJob') }}",
                    method: 'POST',
                    data: {
                        _token: _token,
                        serverId: serverId,
                        jobId: "{{ $order->job_id }}"
                    },
                    success: function(response) {
                        $("#dispatch-button").attr('disabled', true);
                        toastr.success("The order has been dispatched successfully");
                    },
                    error: function(error) {
                        toastr.error(error);
                    }
                });
            })


            $("#server_id").on('change', function(e) {
                e.preventDefault();

                var serverId = $(this).val();

                if (serverId !== '') {
                    $("#dispatch-button").attr('disabled', false);
                } else {
                    $("#dispatch-button").attr('disabled', true);
                }
            });

            $(document).ready(function() {
                var date = $('#status_by_date').val();
                const statusByDate = new Date(date);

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
                            url: "/hold_until_update",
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
                            },
                            error: function(error) {
                                toastr.error("There was an error. Please try again");
                            }
                        });
                    }
                });

                $("#hrg_depo").on('change', function(e) {
                    e.preventDefault();
                    const selectedDate = new Date($(this).val());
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
                        },
                        error: function(error) {
                            toastr.error("There was an error. Please try again");
                        }
                    });
                });

                $("#dept_div").on('blur', function(e) {
                    const selectedData = $(this).val();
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
                            toastr.success(
                                "The Dept/Div date has been extended successfully");
                        },
                        error: function(error) {
                            toastr.error("There was an error. Please try again");
                        }
                    });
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
                        success: function(response) {
                            $('.proof_type').text(order_job_status_name);
                            toastr.success("Proof type updated successfully");
                        },
                        error: function(error) {
                            toastr.error("There was an error. Please try again");
                        }
                    });
                });

                const orderJobStatusAddressForm = $("#orderJobStatusAddressForm");
                orderJobStatusAddressForm.on('submit', function(e) {
                    e.preventDefault();
                    const job_status_address = orderJobStatusAddressForm.find('#job_status_address')
                        .val();
                    const job_status_city = orderJobStatusAddressForm.find('#job_status_city')
                        .val();
                    const job_status_state = orderJobStatusAddressForm.find('#job_status_state')
                        .val();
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
                        },
                        success: function(response) {
                            $('.order_job_address').html('');
                            $('.order_job_address').append(`
                                    ${job_status_address} <br> ${job_status_city} <br> ${job_status_state} ,${job_status_zip_code}
                            `);
                            toastr.success(response.message);
                            $('#editModal').modal('hide');
                            $('input[name="overrideHeader"]').prop('checked', false);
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
@endsection
