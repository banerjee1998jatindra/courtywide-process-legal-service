@extends('server.app')
@section('content')
    <div class="main-panel cancel_order">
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
                                                        <th class="sorting_desc" tabindex="0"
                                                            aria-controls="order-listing" rowspan="1" colspan="1"
                                                            aria-label="Job ID" aria-sort="descending">Job Id
                                                        </th>
                                                        <th class="sorting_desc" tabindex="0"
                                                            aria-controls="order-listing" rowspan="1" colspan="1"
                                                            aria-label="Servee Name" aria-sort="descending">Name
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Hearing Date/Hearing Time<">Hearing Date/Hearing
                                                            Time</th>
                                                        <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1" aria-label="Charges">Charges
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1" aria-label="Action">Action
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($orders as $order)
                                                        @php $jobDetails = json_decode($order['job_details'], true); @endphp
                                                        <tr class="odd">
                                                            <td>#{{ $order['job_id'] }}</td>
                                                            <td>{{ $order['order']['case']['case_title'] }}</td>
                                                            <td>
                                                                @if(isset($jobDetails['HearingDate']) && !empty($jobDetails['HearingDate']))
                                                                    {{ $jobDetails['HearingDate'] . ' / ' . $jobDetails['HearingTime'] }}
                                                                @endif
                                                            </td>
                                                            <td>${{ $order['amount'] }}
                                                            </td>
                                                            <td>
                                                                <a target="_blank"
                                                                    class="approve-job btn btn-primary text-white"
                                                                    href="#!" data-id="{{ $order['id'] }}">Accept</a>

                                                                <a target="_blank" data-id="{{ $order['id'] }}"
                                                                    class="reject-job btn btn-danger text-white"
                                                                    href="#!">Decline</a>
                                                                <a target="_blank" class="btn btn-primary text-white"
                                                                    href="{{ route('server_order_details', ['id' => $order['id']]) }}">View Details</a>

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
    </div>
@endsection

@section('custom_js')
    <script>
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
    </script>
@endsection
