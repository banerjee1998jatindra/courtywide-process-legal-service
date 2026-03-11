<?php

use App\Models\OrderJobsStatus;
?>

@extends('commons.main')
@section('content')
    
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">


                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <a class="nav-link" aria-current="page" href="{{ url('invoices') }}">Ready To Post</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('ready-to-payment') }}">Ready To Payment</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ url('invoice-payment-failure') }}">Payment errors</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('ready-to-post-errors') }}">Post errors</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " href="{{ url('invoice-payment-success') }}">Completed</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('invoice-statement') }}">Statement</a>
                        </li>
                    </ul>

                    <div class="row">
                        <div class="col-12">
                            <form id="orderForm" method="POST" action="{{ url('ready-to-pay-action') }}">
                                @csrf

                                <div class="text-right my-2">
                                    <button type="submit" class="btn btn-primary btn-sm" value="Submit">Retry Payment</button>
                                </div>


                                <div class="cncl_tleb">
                                    <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                        <div class="row">
                                            <div class="col-sm-12 table-responsive">
                                                <table id="pending-order-table" class="table dataTable no-footer"
                                                    role="grid" aria-describedby="order-listing_info">
                                                    <thead>
                                                        <tr role="row">
                                                            <th class="sorting_desc" tabindex="0"
                                                                aria-controls="order-listing" rowspan="1" colspan="1"
                                                                aria-label="Order #: activate to sort column ascending"
                                                                aria-sort="ascending">#
                                                            </th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Purchased On: activate to sort column ascending">
                                                                #Invoice</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Customer: activate to sort column ascending">Post Date</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Ship to: activate to sort column ascending">
                                                                Order Type
                                                            </th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Base Price: activate to sort column ascending">
                                                                Account</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Base Price: activate to sort column ascending">
                                                                Amount</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Base Price: activate to sort column ascending">
                                                            Balance Due</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Base Price: activate to sort column ascending">
                                                                Payment Option</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Base Price: activate to sort column ascending">
                                                                Invoice Status</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Base Price: activate to sort column ascending">
                                                                Post Batch#</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                rowspan="1" colspan="1"
                                                                aria-label="Base Price: activate to sort column ascending">
                                                                Pay Batch#</th>
                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Base Price: activate to sort column ascending">
                                                            Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($orders as $order)
                                                            <tr>
                                                                <td>
                                                                    <input type="checkbox" name="selectedOrders[]" value="{{$order->ldmax_id}}_{{$order->job_id}}_{{$order->order_id}}">
                                                                </td>
                                                                <td><a class="btn btn-primary text-white" href="{{ route('downloadInvoice', ['id' => $order->invoice_id]) }}">{{$order->invoice_id}}</a>
                                                                </td>
                                                                <td>{{$order->post_date}}
                                                                </td>
                                                                <td>{{ Str::of($order->order->order_type)->replace('_', ' ')->title() }}
                                                                </td>
                                                                <td>
                                                                    N/A
                                                                </td>
                                                                <td>
                                                                    ${{ $order->amount }}
                                                                </td>
                                                                <td>
                                                                    N/A
                                                                </td>
                                                                <td>
                                                                    @if ($order->order->user->adminInfo->payment_type == 1) Credit

                                                                    @elseif($order->order->user->adminInfo->payment_type == 2) ACH
                                                                    
                                                                    @else
                                                                        Open Credit
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    Completed
                                                                </td>
                                                                <td>
                                                                    {{ $order->post_batch_id ? $order->post_batch_id : 'N/A' }}
                                                                </td>
                                                                <td>
                                                                    {{ $order->pay_batch_id ? $order->pay_batch_id : 'N/A' }}
                                                                </td>
                                                                <td>
                                                                    @if ($order->order->order_type == \App\Models\order::TYPE_ERECORDING_FORM)
                                                                        <a target="_blank" class="btn btn-primary text-white m-1" href="{{ route('orderDetailsERecordingView', [$order->order->id]) }}">View</a>                                                                  
                                                                    @else
                                                                        <a target="_blank" class="btn btn-primary text-white" href="{{ route('orderDetailsView', [$order->job_id, $order->order_id]) }}">View</a>                                                                
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach


                                                    </tbody>
                                                </table>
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
   
@endsection
