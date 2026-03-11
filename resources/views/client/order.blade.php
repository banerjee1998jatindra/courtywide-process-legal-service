@php
    use Carbon\Carbon;
@endphp
@extends('commons.main')
@section('content')

    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class="cncl_tleb">
                            <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 table-responsive">
                                        <table id="pending-order-table" class="table dataTable no-footer" role="grid"
                                            aria-describedby="order-listing_info">
                                            <thead>
                                                <tr role="row">
                                                    <th class="sorting_desc" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Order #: activate to sort column ascending"
                                                        aria-sort="descending">Order Date
                                                    </th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Purchased On: activate to sort column ascending">
                                                        Order #</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Customer: activate to sort column ascending">Order
                                                        Type</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Ship to: activate to sort column ascending">Case
                                                    </th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Base Price: activate to sort column ascending">Name
                                                        & Location</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Status: activate to sort column ascending">Status
                                                    </th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1" aria-label="Action">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach ( $orders as $order )
                                                    <tr>
                                                        <td>
                                                            {{ Carbon::parse($order->created_at)->format('m-d-Y') }}
                                                        </td>
                                                        <td>
                                                            {{ $order->order_number }}
                                                        </td>
                                                        <td>
                                                            <div>
                                                                <strong>{{ $order->attempt_type }}</strong>
                                                            </div>
                                                            <div>
                                                                {{ Str::title(str_replace('_', ' ', $order->order->order_type)) }}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                {{ isset($order->order->case->case_title) ? $order->order->case->case_title : '' }}
                                                            </div>
                                                            <div>
                                                                <strong>{{ isset($order->order->case->case_no) ? $order->order->case->case_no : '' }}</strong>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div>
                                                                {{ isset($order->servee->p_t_serve) ? $order->servee->p_t_serve : '' }}
                                                            </div>
                                                            <div>
                                                                {{ isset($order->address) ? $order->address : '' }}
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($order->status == \App\Models\OrderJobsStatus::STATUS_INCOMING)
                                                                {{ ucfirst(strtolower(\App\Models\OrderJobsStatus::STATUS_SUBMITTED)) }}
                                                            @else
                                                                {{ ucfirst(strtolower($order->status)) }}
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($order->order->order_type == \App\Models\order::TYPE_ERECORDING_FORM)
                                                                <a class="btn btn-primary text-white m-1" href="{{ route('orderDetailsERecordingView', [$order->order->id]) }}">View</a>                                                                  
                                                            @else
                                                                <a class="btn btn-primary text-white m-1" href="{{ route('orderDetailsView', [$order->job_id, $order->order->id]) }}">View</a>                                                                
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
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="modal fade" id="support-email-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Support for Order
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('orderSupportEmail') }}" method="post" id="invite-user">
                @csrf
                <div class="modal-body">
                    <div clss="row">
                        <div class="form-group d-flex justify-content-between">
                            <label for="">To:</label>
                            <h5><u>Countrywide Process Customer Support</u></p>
                        </div>
                        <div class="form-group d-flex justify-content-between">
                            <label for="">Subject:</label>
                            <h5 class="subject-support-email"></h5>
                        </div>
                        <div class="form-group d-flex justify-content-between">
                            <textarea class="form-control" name="message" rows=10></textarea>
                        </div>

                        <input type="hidden" name="orderId" class="support-email-orderid" />
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Invite</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(".support-mail").on('click', function (e) {
        e.preventDefault();

        var name = $(this).data('name');
        var orderId = $(this).data('id');

        $(".subject-support-email").text(name);
        $(".support-email-orderid").val(orderId);
        $("#support-email-modal").modal('show');
    })
</script>
@endsection