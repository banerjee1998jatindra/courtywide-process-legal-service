<?php

use App\Models\OrderJobsStatus;
use App\Models\order;

?>
@extends('server.app')
@section('content')
    <section class="orderMain">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-3">
                    <strong>{{ $order['servee']['p_t_serve'] ?? 'N/A' }}</strong>
                    <p><b>{{ ($order['order']['case']['case_no'] ?? 'N/A') . ' - ' . ($order['order']['case']['case_title'] ?? 'N/A') }}
                            (Billing Code:
                            {{ $order['order']['b_code'] ?? 'N/A' }})</b></p>
                </div>
                <div class="col-sm-6 col-md-6">
                    <strong>Agent: {{ $order['order']['attorney']['attorney_info']['name'] ?? 'N/A' }},
                        {{ $order['order']['attorney']['attorney_info']['phone'] ?? 'N/A' }}</strong>
                </div>
                <div class="col-sm-12 mainTabs">
                    <div class="d-flex justify-content-between">
                        <ul class="nav nav-pills">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="pill" href="#home">Dispatch</a>
                            </li>
                            <li class="nav-item">
                                <button type="button" class="nav-link {{ in_array($order['status'], [OrderJobsStatus::STATUS_PENDING, OrderJobsStatus::STATUS_EXECUTED, OrderJobsStatus::STATUS_COMPLETED]) ? '' : 'disabled' }}" data-toggle="pill" href="#menu1">Status</button>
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
                        @if ($order['status'] == order::STATUS_INCOMING)
                            <div class="d-flex justify-content-between mb-4 align-items-center">
                                <div>
                                    <a target="_blank"
                                        class="approve-job btn btn-primary text-white"
                                        href="#!" data-id="{{ $order['id'] }}">Accept</a>

                                    <a target="_blank" data-id="{{ $order['id'] }}"
                                        class="reject-job btn btn-danger text-white"
                                        href="#!">Decline</a>
                                </div>
                                <h4 class="text-right order-number-text">Order # {{ $order['order_number'] }}</h4>
                            </div>
                        @else
                            <h4 class="text-right order-number-text">Order # {{ $order['order_number'] }}</h4>
                        @endif
                        
                        <div class="tab-pane active" id="home">
                            <div class="wraps">
                                <h6 class="pointer">Details ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-md-4">
                                            <div class="heads d-flex justify-content-between">
                                                <strong>Party to Serve:</strong> {{ $order['servee']['p_t_serve'] ?? 'N/A' }}
                                            </div>
                                            @php
                                                $string = $order['attempt_type'];
                                                $wordToRemove = "Service";
                                                $result = str_replace($wordToRemove, "", $string);
                                                // Sample time
                                                $time = $order['attempt_time'];

                                                // Convert the time to a timestamp
                                                $timestamp = strtotime($time);

                                                // Format the time to "h:i A" format
                                                $formattedTime = date('h:i A', $timestamp);

                                                // Add periods to "AM" or "PM"
                                                $formattedTime = str_replace('AM', 'A.M.', $formattedTime);
                                                $formattedTime = str_replace('PM', 'P.M.', $formattedTime);

                                                if ($order['hold_until']) {
                                                    $dateString = $order['hold_until'];
                                                } else {
                                                    $dateString = $order['attempt_date'] .''. $formattedTime;
                                                }

                                                // Convert to a Unix timestamp
                                                $timestamp = strtotime($dateString);

                                                // Format the timestamp to the 'datetime-local' format
                                                $datetimeLocalValue = date('Y-m-d H:i', $timestamp);
                                            @endphp

                                            <div class="boxBody">
                                                <strong>Order Details:</strong>
                                                <p><strong>Service Level:</strong> {{ $result }}</p>
                                                <p><strong>Status By:</strong> {{ $order['attempt_date'] }} {{ $formattedTime }}</p>
                                                <p><strong>Hold Until: </strong> {{ $order['hold_until'] }} </p>
                                                <p><strong>Hrg/Depo: </strong>{{ $order['hrg_depo'] }} </p>
                                                <p><strong>Dept/Div: </strong> {{ $order['dept_div'] }} </p>
                                                <p></p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="heads d-flex justify-content-between">
                                                <p><strong>Capacity: </strong> Individual</p>
                                                <p><strong>Office: </strong> Countrywide Process, LLC</p>
                                            </div>
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> <small class="btn btn-primary btn-sm"
                                                    data-toggle="modal" data-target="#viewModal">View</small>

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @if ($order['order']['order_type'] == \App\Models\order::TYPE_SUBPOENA_FORM)
                                                    @foreach ($order['order']['order_files'] as $k => $doc)
                                                        <p><a target="_blank"
                                                                href="{{ route('getServerS3File', $doc['file_path']) }}">{{ $doc['file_path'] }}</a>
                                                        </p>
                                                    @endforeach                                                    
                                                @else
                                                    @foreach ($order['servee']['documents'] as $k => $doc)
                                                        <p><a target="_blank"
                                                                href="{{ route('getStorageFile', $doc['id']) }}">{{ $doc['document'] }}</a>
                                                        </p>
                                                    @endforeach                                                    
                                                @endif
                                            </div>
                                        </div>

                                        @php

                                        $orderJobSettings = $order['order_job_settings'];
                                        $file_proof_checked = '';
                                        $notarize_checked = '';
                                        $original_checked = '';

                                        if (!empty($orderJobSettings)) {
                                            foreach ($orderJobSettings as $data) {
                                                if ($data['keys'] == 'file_proof' && $data['value'] == '1') {
                                                    $file_proof_checked = 'checked';
                                                }
                                                if ($data['keys'] == 'notarize' && $data['value'] == '1') {
                                                    $notarize_checked = 'checked';
                                                }
                                                if ($data['keys'] == 'original' && $data['value'] == '1') {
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
                                                                <input type="checkbox" {{ $file_proof_checked }} disabled class="form-check-input"
                                                                    value="">File Proof
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" {{ $notarize_checked }} disabled class="form-check-input"
                                                                    value="">Notarize
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" {{ $original_checked }} disabled class="form-check-input"
                                                                    value="">Original
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p><strong>Type: </strong><span class="proof_type">{{ !empty($order['proof_type']['name']) ? $order['proof_type']['name'] : 'N/A' }}</span></p>
                                                <p><strong>Header:</strong> <span class="order_job_address"> {{ $order['address'] }}<br>
                                                    {{ $order['city'] }}<br>
                                                    {{ $order['state'] }}, {{ $order['zip_code'] }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6 class="pointer">Document Prep ▾</h6>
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
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($order['servee']['documents'] as $k => $doc)
                                                            <tr>
                                                                <td>{{ $doc['id'] }}</td>
                                                                <td>Upload</td>
                                                                <td>
                                                                    <p class="editTitle">{{ $doc['d_title'] }}<i
                                                                            class="ti-pencil"></i></p>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="btn-group justify-content-between d-flex align-items-center mt-4">
                                                <span><a href="{{ route('generate_service_copy', [$order['job_id']]) }}"
                                                        data-job="{{ $order['job_id'] }}" id="generate-service-copy"
                                                        class="btn btn-primary">Generate Service
                                                        Copy</a></span>
                                                <strong id="service-copy">
                                                    @if (!empty($order['service_copy']))
                                                        <a target="_blank"
                                                            href="{{ url('uploads/service_copy/' . $order['service_copy']) }}">{{ $order['service_copy'] }}</a>
                                                    @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wraps">
                                <h6 class="pointer">Locations ▾</h6>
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
                                                            <th>Notes to Field Agent</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td></td>
                                                            <td>Residence</td>
                                                            <td>
                                                                {{ $order['address'] . ', ' . $order['zip_code'] }}
                                                            </td>
                                                            <td>{{ $order['attempt_type'] }}</td>
                                                            <td>
                                                                {{ $order['notes'] }}
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="btn-group d-flex align-items-center">
                                                <span><a id="print-service-copy"
                                                        href="{{ route('print_service_copy', ['job_number' => $order['job_id'] ?? 'N/A']) }}"
                                                        class="btn btn-primary">Print Service
                                                        Copy</a></span>
                                                <span><a target="_blank"
                                                        href="{{ route('print_work_order', ['job_number' => $order['job_id'] ?? 'N/A']) }}"
                                                        class="btn btn-primary">Print Work
                                                        Order</a></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="menu1">
                            <div class="wraps">
                                <h6 class="pointer">Details ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-md-4">
                                            <div class="heads d-flex justify-content-between">
                                                <strong>Party to Serve:</strong> {{ $order['servee']['p_t_serve'] }}
                                            </div>
                                            <div class="boxBody">
                                                <strong>Order Details:</strong>
                                                <p><strong>Service Level:</strong> {{ $result }}</p>
                                                <p><strong>Status By:</strong> {{ $order['attempt_date'] }} {{ $formattedTime }}</p>
                                                <p><strong>Hold Until:</strong> {{ $order['hold_until'] }}</p>
                                                <p><strong>Hrg/Depo:</strong></strong> {{ $order['hrg_depo'] }} </p>
                                                <p><strong>Dept/Div:</strong> {{ $order['dept_div'] }}</p>
                                                <p></p>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="heads d-flex justify-content-between">
                                                <p><strong>Capacity: </strong> Corporation</p>
                                                <p><strong>Office: </strong> Countrywide Process, LLC</p>
                                            </div>
                                            <div class="boxBody">
                                                <strong>Special Instructions:</strong> <small class="btn btn-primary btn-sm"
                                                    data-toggle="modal" data-target="#viewModal">View</small>

                                                <strong class="mt-4 d-block">Documents:</strong>
                                                @if ($order['order']['order_type'] == \App\Models\order::TYPE_SUBPOENA_FORM)
                                                    @foreach ($order['order']['order_files'] as $k => $doc)
                                                        <p><a target="_blank"
                                                                href="{{ route('getServerS3File', $doc['file_path']) }}">{{ $doc['file_path'] }}</a>
                                                        </p>
                                                    @endforeach                                                    
                                                @else
                                                    @foreach ($order['servee']['documents'] as $k => $doc)
                                                        <p><a target="_blank"
                                                                href="{{ route('getStorageFile', $doc['id']) }}">{{ $doc['document'] }}</a>
                                                        </p>
                                                    @endforeach                                                    
                                                @endif
                                            </div>
                                        </div>

                                        @php

                                        $orderJobSettings = $order['order_job_settings'];
                                        $file_proof_checked = '';
                                        $notarize_checked = '';
                                        $original_checked = '';

                                        if (!empty($orderJobSettings)) {
                                            foreach ($orderJobSettings as $data) {
                                                if ($data['keys'] == 'file_proof' && $data['value'] == '1') {
                                                    $file_proof_checked = 'checked';
                                                }
                                                if ($data['keys'] == 'notarize' && $data['value'] == '1') {
                                                    $notarize_checked = 'checked';
                                                }
                                                if ($data['keys'] == 'original' && $data['value'] == '1') {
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
                                                                <input type="checkbox" {{ $file_proof_checked }} disabled class="form-check-input"
                                                                    value="">File Proof
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" {{ $notarize_checked }} disabled class="form-check-input"
                                                                    value="">Notarize
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check">
                                                            <label class="form-check-label">
                                                                <input type="checkbox" {{ $original_checked }} disabled class="form-check-input"
                                                                    value="">Original
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p><strong>Type: </strong><span class="proof_type">{{ !empty($order['proof_type']['name']) ? $order['proof_type']['name'] : 'N/A' }}</span></p>
                                                <p><strong>Header:</strong> <span class="order_job_address"> {{ $order['address'] }}<br>
                                                    {{ $order['city'] }}<br>
                                                    {{ $order['state'] }}, {{ $order['zip_code'] }}</span>
                                                </p>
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
                                        <p><strong>Email will be sent to: </strong> {{ env('ADMIN_ORDER_EMAIL') . ', ' . env('ADMIN_ORDER_EMAIL_CWP') }}</p>

                                        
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
                                                                value="{{ $order['job_id'] }}">
                                                            <input type="hidden" name="order_id"
                                                                value="{{ $order['order_id'] }}">

                                                            <tr style="display: none;" id="add-status-job-form-wrapper">
                                                                <td>
                                                                    <input name="date_time" required type='datetime-local'
                                                                        class="form-control datetimepicker"
                                                                        id='status-time' />
                                                                </td>
                                                                <td>
                                                                    <select name="status_id" required id="status-type"
                                                                        class="form-control">
                                                                        <option value="">Select a Status</option>
                                                                        <optgroup label="Pending">
                                                                            @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_PENDING) as $status)
                                                                                <option value="{{ $status->id }}">
                                                                                    {{ $status->name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                        @if ( count($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_EXECUTED)) > 0 )
                                                                            <optgroup label="Executed">
                                                                                @foreach ($serverStatuses->where('type', \App\Models\ProcessServerStatus::STATUS_EXECUTED) as $status)
                                                                                    <option value="{{ $status->id }}">
                                                                                        {{ $status->name }}
                                                                                    </option>
                                                                                @endforeach
                                                                            </optgroup>
                                                                        @endif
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
                                                                        class="height-auto form-control datetimepicker"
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

                                                            @if (!empty($order['order']['all_status']))
                                                                @foreach ($order['order']['all_status'] as $key => $status)
                                                                    @php
                                                                        $childStatus = isset(
                                                                            $status['child_status']['name'],
                                                                        )
                                                                            ? $status['child_status']['name']
                                                                            : '';

                                                                        $additionalInfo = !empty(
                                                                            $status['additional_info']
                                                                        )
                                                                            ? ' - ' . $status['additional_info']
                                                                            : '';

                                                                        $serveeInfo = !empty($order['servee_info'])
                                                                            ? json_decode($order['servee_info'])
                                                                            : [];
                                                                        $completedInfo = !empty($order['completed_info'])
                                                                            ? json_decode($order['completed_info'])
                                                                            : [];
                                                                    @endphp
                                                                    <tr>
                                                                        <td>{{ $status['date'] . ' ' . $status['time'] }}
                                                                        </td>
                                                                        <td>
                                                                            {!! $status['status']['name'] . $additionalInfo . '<br>' . $childStatus !!}<br>
                                                                            @if (!empty($serveeInfo) && $status['status']['type'] == \App\Models\ProcessServerStatus::STATUS_EXECUTED)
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
                                                                            @elseif(!empty($completedInfo) && $status['status']['type'] == \App\Models\ProcessServerStatus::STATUS_COMPLETED)
                                                                                <strong>Payment Status:</strong>
                                                                                {{ StringHelper::convertKeyToPlainText($completedInfo->payment_status) ?? 'N/A' }}<br>
                                                                                @if ($completedInfo->payment_status == 'paid')
                                                                                    <strong>Payment Amount:</strong>
                                                                                    {{ !empty($completedInfo->paid_amount) ? '$' . $completedInfo->paid_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                @if ($completedInfo->payment_status == 'witness_public_entity')
                                                                                    <strong>Were tendered to the witness's
                                                                                        public entity employer as required by
                                                                                        Goverment Code section 68097.2:</strong>
                                                                                    {{ StringHelper::convertKeyToPlainText($completedInfo->witness_public_entity) ?? 'N/A' }}<br>
                                                                                    <strong>The amount tendered was:</strong>
                                                                                    {{ !empty($completedInfo->public_entity_amount) ? '$' . $completedInfo->public_entity_amount : 'N/A' }}<br>
                                                                                @endif
                                                                                <strong>Fee For Service:</strong>
                                                                                {{ !empty($completedInfo->service_fee) ? '$' . $completedInfo->service_fee : 'N/A' }}<br>
                                                                                <strong>Server Is:</strong>
                                                                                {{ $completedInfo->california_process_server_status }}
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @foreach (json_decode($status['related_orders'], true) as $key => $val)
                                                                                {{ $key == 0 ? $val : ', ' . $val }}
                                                                            @endforeach
                                                                        </td>
                                                                        <td>{{ $status['note'] }}</td>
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
                    <p><strong>Special Instructions:</strong><span id="special_instructions">{{ $order['servee']['s_inst'] }}</span></p>
                    <span><a href="#" class="btn btn-dark btn-sm special_instruction_copy""><i class="ti-files"></i></a></span>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="serveeInfoModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title">Servee Information</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <div class="modal-body">
                    <form id="add-status-job-form-modal" method="POST">
                        <div class="row">
                            <div class="col-md-12 mb-2 serve-mail">
                                <input type="date" placeholder="Mailing Date" required class="form-control" name="servee_mailing_date" id="servee_mailing_date" />
                            </div>
                            <div class="col-md-12 mb-2 serve-mail">
                                <input type="text" placeholder="Mailed From City" value="{{ $serverInfo->city . ', ' . $serverInfo->state }}" required class="form-control" name="servee_mailing_city" id="servee_mailing_city" />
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
                                        <option value="Person Apparently in Charge of Business">Person Apparently in Charge of Business</option>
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
                                <input type='number' name="servee_height_feet" required class="form-control" id='height_feet'
                                    placeholder="Feet" />
                            </div>
                            <div class="col-md-3 mb-2 serve-no-mail">
                                <input type='number' name="servee_height_inches" required class="form-control" id='height_inches'
                                    placeholder="Inches" />
                            </div>
                            <div class="col-md-6 mb-2 serve-no-mail">
                                <select name="servee_hair" required class="form-control" id="hair">
                                    <option value="">Select Hair Color</option>
                                    @foreach (\App\Models\Serve::HAIR_COLORS as $color)
                                        <option value="{{ $color }}">{{ $color }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 mb-2">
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
                    <div class="row">
                        <div class="col-md-12 mb-2">
                            <input type='text' class="form-control" id='' placeholder="Address 1" />
                        </div>
                        <div class="col-md-12 mb-2">
                            <input type='text' class="form-control" id='' placeholder="Address 2" />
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

    <div class="modal" id="secureDocModel">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Secure Documents</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body text-center">
                    <p>Generating service copy will not be possible as some of the documents are secure documents.</p>
                    <span><a href="#" class="btn btn-success btn-sm">Print work order and service documents in
                            individual tabs</a></span>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom_js')
    <script type="text/javascript">
        $(".approve-job").on('click', function(e) {
            e.preventDefault();
            var orderJobId = $(this).data('id');

            if (confirm('Are you sure you want to accept this order?')) {
                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                });

                $.ajax({
                    type: "POST",
                    url: "{{ route('accept_incoming_server_orders') }}",
                    data: {
                        id: orderJobId
                    },
                    success: (response) => {
                        if( response.status ) {
                            window.location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: () => {},
                });
            }
        })

        $(".reject-job").on('click', function(e) {
            e.preventDefault();
            var orderJobId = $(this).data('id');

            if (confirm('Are you sure you want to accept this order?')) {
                $.ajaxSetup({
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                });

                $.ajax({
                    type: "POST",
                    url: "{{ route('reject_incoming_server_orders') }}",
                    data: {
                        id: orderJobId
                    },
                    success: (response) => {
                        if( response.status ) {
                            window.location.reload();
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: () => {},
                });
            }
        })

        var tagify = new Tagify($("#related_orders")[0]);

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
            if( required ) {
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

                if( 
                    optgroupLabel === 'Pending' || 
                    $("#status-type option:selected").text().trim() == 'The address given does not exist.' ||
                    $("#status-type option:selected").text().trim() == 'This business address is vacant.' ||
                    $("#status-type option:selected").text().trim() == 'This residential address is vacant.'
                ) {
                    addStatus();
                } else {
                    $("#servee_mailing_date").val($("#status-time").val().split('T')[0]);

                    var selectedOptionText = $("#status-type option:selected").text().trim();

                    if( 
                        selectedOptionText.includes("Posted") ||
                        selectedOptionText.includes("Sub-Served")
                    ) {
                        $(".serve-mail").show();
                        $(".serve-mail").find('input').attr('required', true);

                        if( selectedOptionText.includes("Posted") ) {
                            $(".serve-no-mail").find('input').attr('required', false);
                            $(".serve-no-mail").find('select').attr('required', false);
                            $(".serve-no-mail").hide();
                        } else {
                            $(".serve-no-mail").find('input').attr('required', true);
                            $(".serve-no-mail").find('select').attr('required', true);
                            $(".serve-no-mail").show();
                        }
                    } else {
                        $(".serve-mail").hide();
                        $(".serve-mail").find('input').attr('required', false);
                        $(".serve-mail").find('select').attr('required', false);

                        $(".serve-no-mail").find('input').attr('required', true);
                        $(".serve-no-mail").find('select').attr('required', true);
                        $(".serve-no-mail").show();

                        if( selectedOptionText.includes('Personally Served') ) {
                            $("#servee-title").parent().hide();
                            $("#servee-title").attr('required', false);
                        }
                    }

                    $("#registered-agent").parent().hide();
                    $("#registered-agent").attr('required', false);
                    $("#serveeInfoModal").modal('show');
                }
            }

        })

        function addStatus() {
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

            $.ajax({
                type: "POST",
                url: "/server/create-order-status",
                data: mergedData,
                success: (response) => {
                    if (response.status) {
                        toastr.success(response.message);

                        if( response.statusOptions !== '' ) {
                            $("#status-type").html(response.statusOptions);
                        }

                    var html = '<tr><td>' + response.date + '</td><td>' + response.statusName + '<br>' + response.serveeInfo  +
                            '</td><td>' + response.reltedOrders + '</td><td>' + response.note +
                            '</td><td></td></tr>';
                        $("#add-status-job-form-wrapper").after(html);

                        $("#add-status-job-form-wrapper").hide();
                        resetAddStatusForm();
                        $("#serveeInfoModal").modal('hide');
                    } else {
                        return toastr.error(response.message);
                    }
                },
                error: () => {
                    return toastr.error("There was an error. Please try again");
                },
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
                url: "/server/process-server-child-types/" + $(this).val(),
                success: (response) => {
                    if (response.status) {
                        closeAdditionalInfo();
                        openChildStatus(response.data);
                    } else {
                        if (response.statusInfo.type === 'executed') {
                            closeChildStatus();

                            if (response.statusInfo.additional_info_placeholder !== '' && response
                                .statusInfo.additional_info_placeholder !== null) {
                                openAdditionalInfo(response.statusInfo.additional_info_placeholder, response.statusInfo.required);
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
                        var html = "<a target='_blank' href=" + response.service_link + ">" + response
                            .service_name + "</a>";

                        $("#service-copy").html(html);

                        toastr.success("Service Copy generated successfully");
                    } else {
                        $("#secureDocModel").modal('show');
                    }
                },
                error: () => {
                    $("#secureDocModel").modal('show');
                },
            });
        })

        function updateSettings(elm, key, job_number, order_id) {
            $.ajax({
                type: "POST",
                url: "{{ route('update_job_settings') }}",
                data: {
                    key: key,
                    value: $(elm).val(),
                    job_number: job_number,
                    order_id: order_id
                },
                success: (response) => {
                    if (response.status) {
                        toastr.success(key + " updated successfully");
                    } else {
                        toastr.error(response.message);
                    }
                },
                error: () => {
                    toastr.error("An error occurred while updating the settings.");
                },
            });
        }

        $(".wraps .pointer").click(function() {
            var wraps-inner = $(this).parent().find('.wraps-inner');
            if (wraps-inner.hasClass('open')) {
                wraps-inner.removeClass('open');
            } else {
                wraps-inner.addClass('open');
            }
        });
    </script>
@endsection
