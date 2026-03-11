@extends('commons.main')
@section('content')
    <section class="orderMain" id="orderMain">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-3">
                    <strong>{{ $order->servee->p_t_serve }}</strong>
                    <p><b>{{ $order->order->case->case_no . $order->order->case->case_no=='' ? '':' - ' . $order->order->case->case_title }} (Billing Code:
                            {{ $order->order->b_code==null ? 'N/A' : $order->order->b_code }}) </b></p>
                            <!-- The Modal -->
                            <div class="modal" id="viewModal">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                        
                        
                                        <!-- Modal body -->
                                        <div class="modal-body">
                                            <button type="button" class="close" data-dismiss="modal">&times;</button><br><br>
                                            <p><strong>Special Instructions:</strong><span id="special_instructions"> {{ $order->servee->s_inst=='' ? 'N/A' : $order->servee->s_inst }}</span></p>
                                            <span><a href="#" class="btn btn-dark btn-sm special_instruction_copy"><i class="ti-files"></i></a></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                </div>
                <div class="col-sm-6 col-md-6">
                    <strong>Agent: {{ $order->order->user->name }},
                        {{ $order->order->user->phone }}</strong>
                </div>
                <div class="col-sm-12 mainTabs">
                    <div class="d-flex justify-content-between">
                        <ul class="nav nav-pills">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="pill" href="#menu1">Status</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="pill" href="#menu2">Document</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="pill" href="#menu3">Summary</a>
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
                        <div class="tab-pane active" id="menu1">
                            <div class="wraps">
                                <div class="row justify-content-between">
                                    <div class="col-md-3">
                                        <div class="boxBody">
                                            <p><strong>Order#:</strong> {{ $order->order_number }}</p>
                                            <p><strong>Service Level:</strong> {{ $order->attempt_type }}</p>
                                            <p><strong>Status:</strong> 
                                            @if($order->status == \App\Models\OrderJobsStatus::STATUS_INCOMING)
                                                {{ ucfirst(\App\Models\OrderJobsStatus::STATUS_SUBMITTED) }}
                                            @else
                                                {{ ucfirst($order->status) }}
                                            @endif
                                            </p>
                                            <p><strong>Order by:</strong> {{ $order->order->user->name }}</p>
                                            <p><strong>Order Type:</strong>
                                                {{ Str::title(str_replace('_', ' ', $order->order->order_type)) }}</p>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="boxBody">
                                            <p class="text-uppercase"><strong>case Name:</strong>
                                                {{ $order->order->case->case_title }}</p>
                                            <p><strong>Client billing:</strong> Sed ut perspiciatis unde omnis iste natus
                                                error sit voluptatem accusantium</p>
                                            <p><strong>Billing Code:</strong> {{ $order->order->b_code }}</p>
                                            <strong>Special Instructions:</strong> <small class="btn btn-primary btn-sm"
                                                data-toggle="modal" data-target="#viewModal">View</small>
                                        </div>
                                    </div>

                                    <div class="col-md-3 d-flex justify-content-end">
                                        @if( $order->status == 'completed' && (!empty($order->invoice_id)) )
                                            <span><a target="_blank"
                                                href="/download-invoice/{{ $order->invoice_id }}" class="btn btn-primary mr-3 no-print">Invoice</a></span>
                                        @endif
                                        <span><a href="#" onclick="printDiv('orderStatus',{{ $jobId }},{{ $id }})"
                                                class="btn btn-dark mr-3 no-print">Print</a></span>
                                        <span><a href="#" class="btn btn-success no-print d-none" onclick="downloadPdf('orderStatus',{{ $jobId }},{{ $id }})">Save</a></span>
                                    </div>
                                </div>
                            </div>
                            <div class="wraps">
                                <h6>Fee Summary ▾</h6>
                                <div class="wraps-inner ">
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered">
                                                    <h5 class="mb-1 ">Service Fees</h5>
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Description</th>
                                                            <th>Quantity</th>
                                                            <th>Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>Service of Process, {{ $order->attempt_type }}</td>
                                                            <td>1</td>
                                                            <td class="text-right">
                                                                <strong>${{ number_format($order->amount, 2) }}</strong>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td colspan="2">Payment Processing Fee</td>
                                                            <td colspan="2" class="text-right"><strong>${{ $order->processing_fee }}</strong></td>
                                                        </tr>
                                                    </tbody>
                                                    @php
                                                        $order_total = number_format($order->amount, 2) + ($order->processing_fee);
                                                    @endphp
                                                    <tfoot class="thead-light">
                                                        <tr>
                                                            <th colspan="2"><strong>Order Total</strong></th>
                                                            <th colspan="2" class="text-right">
                                                                <strong>${{ $order_total }}</strong>
                                                            </th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                                <table class="table table-bordered">
                                                    <h5 class="mb-1 mt-4">Statutory Fees</h5>
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Paid By</th>
                                                            <th>For</th>
                                                            <th>To</th>
                                                            <th>Check #</th>
                                                            <th>Amount</th>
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
                                                        <td class="to">{{ $fee->to }}</td>
                                                        <td class="check">{{ $fee->check }}</td>
                                                        <td class="text-right amount">
                                                            <strong>{{ $fee->amount }}</strong>
                                                        </td>
                                                    </tr>
                                                    @php
                                                    $order_total += $fee->amount;
                                                    @endphp
                                                    @endforeach
                                                    <tfoot class="thead-light">
                                                        <tr>
                                                            <th colspan="4"><strong>Order Total</strong></th>
                                                            <th colspan="4" class="text-right">
                                                                <strong>${{ $order_total }}</strong>
                                                            </th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                                <table class="table table-bordered">
                                                    <h5 class="mb-1 mt-4">Other Fees</h5>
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
                                                                <strong>${{ $order->processing_fee }}</strong>
                                                            </td>
                                                        </tr>
                                                </table>
                                            </div>
                                        </div>                                         
                                    </div>
                                </div>
                            </div>
                            @if (!empty($paymentInfo))
                            <div class="wraps">
                                <h6>Payment method ▾</h6>
                                <div class="wraps-inner ">
                                    <div class="row justify-content-between">
                                        <div class="col-12 col-sm-6">
                                            <div class="d-flex payBox">
                                                <span class="mr-3"><i style="font-size: 36px"
                                                        class="text-success bi bi-file-earmark-post-fill"></i></span>
                                                <div>
                                                    <h4 class="mb-2">
                                                        {{ $order->order->user->name . '#' . $order->order->user->id }}
                                                    </h4>
                                                    @if ($order->order->user->open_credit)
                                                        <p>Open Credit. Your account will be billed for this order.</p>
                                                    @else
                                                        <p class="mb-0">
                                                            <strong>{{ isset($paymentInfo['nickname']) ? $paymentInfo['nickname'] : '' }}</strong>
                                                        </p>
                                                        <p>
                                                            
                                                            @if ( $paymentInfo['method'] == 'bank' )
                                                                ACH: 
                                                            @endif
                                                            <span>x{{ isset($paymentInfo['card_last_four']) ? $paymentInfo['card_last_four'] : '' }}</span>
                                                            @if ( isset($paymentInfo['card_exp']) )
                                                                <span>
                                                                    {{ \Carbon\Carbon::createFromFormat('mY', $paymentInfo['card_exp'])->format('m/Y') }}
                                                                </span>
                                                            @endif
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                                
                            @endif
                            <div class="wraps">
                                <h6>Status Updates ▾</h6>
                                <div class="wraps-inner">

                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered status">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>Date/Time </th>
                                                            <th>Status</th>
                                                            <th>Address</th>
                                                            <th>Related Orders</th>
                                                            <th>Status By</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if (!empty($order->all_status))
                                                            @foreach ($order->all_status as $key => $status)
                                                                @php
                                                                    $output = '';
                                                                    $childStatus = isset($status->child_status_name)
                                                                        ? $status->child_status_name
                                                                        : '';

                                                                    $additionalInfo = !empty($status->additional_info)
                                                                        ? ' - ' . $status->additional_info
                                                                        : '';

                                                                    $serveeInfo = !empty($order->servee_info)
                                                                        ? json_decode($order->servee_info)
                                                                        : [];

                                                                    if (
                                                                        !empty($serveeInfo->servee_title) &&
                                                                        $status->status->type == 'executed'
                                                                    ) {
                                                                        $output =
                                                                            '<br> <strong>Title or Relationship</strong>: ' .
                                                                            ($serveeInfo->servee_title ?? 'N/A') .
                                                                            '<br>';

                                                                        $output .=
                                                                            '<strong>Age</strong>: ' .
                                                                            ($serveeInfo->servee_age ?? 'N/A') .
                                                                            '<br>' .
                                                                            '<strong>Race</strong>: ' .
                                                                            ($serveeInfo->servee_race ?? 'N/A') .
                                                                            '<br>' .
                                                                            '<strong>Gender</strong>: ' .
                                                                            ($serveeInfo->servee_gender ?? 'N/A') .
                                                                            '<br>' .
                                                                            '<strong>Height</strong>: ' .
                                                                            ($serveeInfo->servee_height ?? 'N/A');

                                                                        $output .=
                                                                            '<br>' .
                                                                            '<strong>Weight</strong>: ' .
                                                                            ($serveeInfo->servee_weight ?? 'N/A') .
                                                                            '<br>' .
                                                                            '<strong>Hair</strong>: ' .
                                                                            ($serveeInfo->servee_hair ?? 'N/A') .
                                                                            '<br>' .
                                                                            '<strong>Other Info</strong>: ' .
                                                                            ($serveeInfo->servee_other ?? 'N/A') .
                                                                            '<br>';
                                                                    } elseif (
                                                                        !empty($serveeInfo->servee_mailing_date)
                                                                    ) {
                                                                        $output =
                                                                            '<br> <strong>Mailing Date</strong>: ' .
                                                                            ($serveeInfo->servee_mailing_date ??
                                                                                'N/A') .
                                                                            '<br>' .
                                                                            '<strong>Mailed From City</strong>: ' .
                                                                            ($serveeInfo->servee_mailing_city ??
                                                                                'N/A') .
                                                                            '<br>' .
                                                                            '<strong>Other Info</strong>: ' .
                                                                            ($serveeInfo->servee_other ?? 'N/A') .
                                                                            '<br>';
                                                                    }
                                                                @endphp
                                                                <tr>
                                                                    <td>{{ $status->date . ' ' . $status->time }}
                                                                    </td>
                                                                    <td>
                                                                        {!! $status->status->name . $additionalInfo . '<br>' . $childStatus !!}
                                                                        <br>
                                                                        @if ($status->status->type == 'executed')
                                                                            {!! $output !!}
                                                                        @endif
                                                                    </td>
                                                                    <td> {{ $status->address }}</td>
                                                                    <td>
                                                                        @foreach (json_decode($status->related_orders, true) as $key => $val)
                                                                        {{ $key == 0 ? $val : ', ' . $val }}
                                                                        @endforeach
                                                                    </td>
                                                                    <td>
                                                                        @if (!empty($status->status_by_type))
                                                                        @if ($status->status_by_type == \App\Models\OrderStatus::STATUS_BY_TYPE_STAFF)
                                                                        {{ $status->relatedStatusBy->name }}
                                                                        @else
                                                                        {{ $status->relatedStatusBy->first_name . ' ' . $status->relatedStatusBy->last_name }}
                                                                        @endif
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="menu2">
                            <div class="wraps">
                                <h6>Documents ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered status">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Title</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        @php $i=1; @endphp
                                                        @if ($order->order->order_type == \App\Models\order::TYPE_SUBPOENA_FORM)
                                                            @foreach ($order->order->order_files as $k => $doc)
                                                                <tr>
                                                                    <td>{{$i++}}</td>
                                                                    <td>{{ $doc->file_path }}</td>
                                                                    <td><a href="{{ route('getS3File', base64_encode($doc->file_path)) }}"
                                                                            target="_blank">View</a></td>
                                                                </tr>
                                                            @endforeach                                                    
                                                        @else
                                                            @foreach ($order->servee->documents as $key => $document)
                                                                <tr>
                                                                    <td>{{$i++}}</td>
                                                                    <td>{{ $document->d_title }}</td>
                                                                    <td><a href="{{ route('getStorageFile', $document->id) }}"
                                                                            target="_blank">View</a></td>
                                                                </tr>
                                                            @endforeach                                                    
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="menu3">
                            <div class="wraps">
                                <h6>Summary ▾</h6>
                                <div class="wraps-inner open">
                                    <div class="row justify-content-between">
                                        <div class="col-12 d-flex justify-content-between align-items-center">
                                            <strong>Order:#{{ $order->order_number }}</strong>
                                            <div>
                                                <span><a href="#" class="btn btn-dark mr-3" onclick="printDiv('orderSummary',{{ $jobId }},{{ $id }})">Print</a></span>
                                                <span><a href="#" class="btn btn-success" onclick="downloadPdf('orderSummary',{{ $jobId }},{{ $id }})">Save</a></span>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="table-responsive mv-15">
                                                <table class="table table-bordered" id="wrap_table">
                                                    <tbody>
                                                        <tr>
                                                            <td><strong>Order Info</strong></td>
                                                            <td>
                                                                <p>{{ Str::of($order->order->order_type)->replace('_', ' ')->title() .': ' .$order->order->case->case_title }}
                                                                </p>
                                                                <p>Service of Process,
                                                                    {{ $order->attempt_type . ', ' . $order->address . ', ' . $order->zip_code }}
                                                                </p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Case Info</strong></td>
                                                            <td>
                                                                <p>Case Number: {{ $order->order->case->case_no }}</p>
                                                                <p>Case Title: {{ $order->order->case->case_title }}</p>
                                                                <p>Jurisdiction: {{ $jurisdictionName }}</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Case Percipitants</strong></td>
                                                            <td style="padding: 0">
                                                                <table class="table no_border" style="border: none">
                                                                    <tr>
                                                                        <td>
                                                                            @foreach ($order->order->parties as $key => $val)
                                                                                <p>{{ $val->name }}</p>
                                                                            @endforeach
                                                                        </td>
                                                                        <td>
                                                                            <p>Client: {{ $order->order->user->name }}</p>
                                                                            <p>Billing Code: {{ $order->order->b_code }}
                                                                            </p>
                                                                        </td>
                                                                    </tr>
                                                                </table>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Document</strong></td>
                                                            <td>
                                                                <p>
                                                                    @foreach ($order->order->documents as $key => $doc)
                                                                        {{ $key ? ', ' . $doc->d_title : $doc->d_title }}
                                                                    @endforeach
                                                                </p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Serve Info</strong></td>
                                                            <td>
                                                                <p><strong>Party/Address to Serve:</strong></p>

                                                                <p>{{ $order->servee->p_t_serve . ', ' . $order->servee->role }}
                                                                </p>
                                                                <div class="table-responsive mv-15">
                                                                    <table class="table table-bordered">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Business Name</th>
                                                                                <th>Type</th>
                                                                                <th>Address</th>
                                                                                <th>City</th>
                                                                                <th>State</th>
                                                                                <th>Zipcode</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr>
                                                                                <td>{{ $order->business_name }}</td>
                                                                                <td>{{ $order->address_type }}
                                                                                </td>
                                                                                <td>{{ $order->address }}</td>
                                                                                <td>{{ $order->city }}</td>
                                                                                <td>{{ $order->state }}</td>
                                                                                <td>{{ $order->zip_code }}</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Notifications</strong></td>
                                                            <td>
                                                                <p>N/A</p>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Order Details</strong></td>
                                                            <td>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="boxBody">
                                                                            <p><strong>On Demand:</strong> {{ $order->attempt_type == \App\Models\OrderJobsStatus::ORDER_TYPE_ON_DEMAND ? 'Yes' : 'No' }}</p>
                                                                            <p><strong>On Hold:</strong> No</p>
                                                                            <p><strong>Notify:</strong> N/A</p>
                                                                            <p><strong>Secial Instructions:</strong>
                                                                                {{ $order->instructions }}</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>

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
    </section>

    <!-- The Modal -->
    <div class="modal" id="viewModal">
        <div class="modal-dialog">
            <div class="modal-content">


                <!-- Modal body -->
                <div class="modal-body">
                    <button type="button" class="close" data-dismiss="modal">&times;</button><br><br>
                    <p><strong>Special Instructions:</strong><span id="special_instructions"> {{ $order->servee->s_inst=='' ? 'N/A' : $order->servee->s_inst }}</span></p>
                    <span><a href="#" class="btn btn-dark btn-sm special_instruction_copy"><i class="ti-files"></i></a></span>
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
@endsection

@section('custom_js')
    <script>

        function printDiv(orderRequest, jobId, id) {
            if (orderRequest == 'orderStatus') {
                var url = '/print-order-status/' + jobId + '/' + id;                
            } else {
                var url = '/print-order-summary/' + jobId + '/' + id;               
            }
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                success: function(data) {

                    // Example: Print the fetched data
                    var printWindow = window.open('', '_blank', 'height=600,width=800');
                    printWindow.document.write(data.html);
                    printWindow.document.close();
                    printWindow.focus();
                    printWindow.print();
                    printWindow.close();
                },
                error: function(xhr, status, error) {
                    toastr.error("Failed! Please try again")
                }
            });
        }

        function downloadPdf(orderRequest, jobId, id) {
            if (orderRequest == 'orderStatus') {
                var url = '/download-pdf-order-status/' + jobId + '/' + id;                
            } else {
                var url = '/download-pdf-order-summary/' + jobId + '/' + id;               
            }
            window.open(url, '_blank');
        }

    </script>

    <script type="text/javascript">
        $(function() {
            $('.datetimepicker').datetimepicker();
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
