@extends('commons.main')
@section('content')
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class=" cncl_tleb">
                                <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <div class="row">
                                        <div class="col-sm-12 table-responsive">                                       
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="cncl_tleb mt-5" id="vendors_data">
                                                        <p class="text-20"><strong>Vendor: </strong> {{ $jobs[0]?->server?->name ?? null }}</p>
                                                        <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer mt-5">
                                                            <div class="row">
                                                                <div class="col-sm-12 table-responsive">
                                                                    <table id="all-vendors" class="table dataTable no-footer"
                                                                        role="grid" aria-describedby="admin-listing_info">
                                                                        <thead>
                                                                            <tr role="row">
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Purchased On: activate to sort column ascending">Job ID#</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Customer: activate to sort column ascending">Servee</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Customer: activate to sort column ascending">Address</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Customer: activate to sort column ascending">City</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Customer: activate to sort column ascending">State</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Customer: activate to sort column ascending">Zip</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Ship to: activate to sort column ascending">Amount
                                                                                </th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Ship to: activate to sort column ascending">Action
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody id="vendors">
                                                                            @foreach ($jobs as $item)
                                                                                <tr class="odd">
                                                                                    <td>{{ $item->job_id }}</td>
                                                                                    <td>{{ $item->Servee->p_t_serve }}</td>
                                                                                    <td>{{ $item->address }}</td>
                                                                                    <td>{{ $item->city ?? 'N/A' }}</td>
                                                                                    <td>{{ $item->state ?? 'N/A' }}</td>
                                                                                    <td>{{ $item->zip_code ?? 'N/A' }}</td>
                                                                                    <td>${{ $item->amount }}</td>
                                                                                    <td><a target="_blank" href="{{ url('order-details-view', ['jobId' => $item->job_id, 'id' => $item->order_id ]) }}" class="btn btn-primary text-white my-1 mx-1">View</a></td>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection

@section("custom_js")
<script>
$(document).ready(function() {

    $('#all-vendors').DataTable({
        paging: true,
        searching: true,
        servering: true,
        info: true
    });

});

</script>
@endsection