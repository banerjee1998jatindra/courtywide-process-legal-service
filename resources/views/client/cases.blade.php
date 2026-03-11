@php
    use Carbon\Carbon;
@endphp
@section('meta_desc', 'Process Serving')
@section('title', 'Process Serving')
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
                                                        aria-sort="descending">Case
                                                    </th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Purchased On: activate to sort column ascending">
                                                        County</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Customer: activate to sort column ascending">Jurisdiction</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Ship to: activate to sort column ascending">Last Activity
                                                    </th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1" aria-label="Action">Action
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($cases as $case )
                                                    <tr>
                                                        <td>
                                                            <div>
                                                                {{ isset($case->case_title) ? $case->case_title : '' }}
                                                            </div>
                                                            <div>
                                                                <strong>{{ isset($case->case_no) ? $case->case_no : '' }}</strong>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            {{ isset($case->jurisdiction_info->county_name) ? $case->jurisdiction_info->county_name : 'N/A' }}
                                                        </td>
                                                        <td>
                                                            {{ isset($case->jurisdiction_info->court_name) ? $case->jurisdiction_info->court_name : 'N/A' }}
                                                        </td>
                                                        <td>
                                                            <strong>{{ $case->last_activity }}</strong>
                                                        </td>
                                                        <td>
                                                            <a class="btn btn-primary text-white m-1" href="{{ route('viewCaseDetails', $case->id) }}">View</a>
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
        $(".support-mail").on('click', function(e) {
            e.preventDefault();

            var name = $(this).data('name');
            var orderId = $(this).data('id');

            $(".subject-support-email").text(name);
            $(".support-email-orderid").val(orderId);
            $("#support-email-modal").modal('show');
        })
    </script>
@endsection
