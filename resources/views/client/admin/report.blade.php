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
                                                    <form id="adminForm" method="GET">
                                                        <div class="row mt-5">
                                                            <div class="col-md-3 mb-3">
                                                                <label class="sect">From date:</label>
                                                                <input type="date" id="from_date"  class="form-control" placeholder="From date">
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <label class="sect">To date:</label>
                                                                <input type="date" id="to_date" class="form-control" placeholder="To date">
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <label for="Select Option" class="sect">Vendor:</label>
                                                                <select id="vendor" name="vendor" class="form-control">
                                                                    <option value="">Choose vendor</option>
                                                                    @foreach ($vendors as $item)
                                                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-3 mb-3">
                                                                <label for="vendor_status" class="sect">status:</label>
                                                                <select id="vendor_status" name="status" class="form-control">
                                                                    <option value="">Choose status</option>
                                                                    <option value="0">Inactive</option>
                                                                    <option value="1">Active</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </form>
                                                    <div class="cncl_tleb mt-5" id="vendors_data">
                                                        <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                            <div class="row">
                                                                <div class="col-sm-12 table-responsive">
                                                                    <table id="all-vendors" class="table dataTable no-footer"
                                                                        role="grid" aria-describedby="admin-listing_info">
                                                                        <thead>
                                                                            <tr role="row">
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Purchased On: activate to sort column ascending">Vendor#</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Purchased On: activate to sort column ascending">Vendor Name</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Customer: activate to sort column ascending">Address</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Ship to: activate to sort column ascending">Phone</th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Ship to: activate to sort column ascending">Amount
                                                                                </th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Job count
                                                                                </th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Ship to: activate to sort column ascending">Action
                                                                                </th>
                                                                                <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                    rowspan="1" colspan="1"
                                                                                    aria-label="Ship to: activate to sort column ascending">Export
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody id="vendors">
    
    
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

    $("#vendor").select2();

    $(document).on('input', '#from_date', function() {
        showTable($('#vendor').val(), $(this).val(), $('#to_date').val(), '');
    });

    $(document).on('input', '#to_date', function() {
        showTable($('#vendor').val(), $('#from_date').val(), $(this).val(), '');
    });

    $(document).on('change', '#vendor', function() {
        showTable($(this).val(), $('#from_date').val(), $('#to_date').val(), '');
    });

    $(document).on('change', '#vendor_status', function() {
        showTable($('#vendor').val(), $('#from_date').val(), $('#to_date').val(), $(this).val());
    });

    showTable();

    function showTable(vendor_id = null, from_date = null, to_date = null, vendor_status = null) {
    
        $.ajax({
            url: '/vendor-report-process-servers',
            type: 'POST',
            data: {
                vendor_id: vendor_id,
                from_date: from_date,
                to_date: to_date,
                vendor_status: vendor_status
            },
            success: function(response) {                
                const servers = response; 
                let rows = '';

                servers.forEach(server => {

                    var viewClientUrl = '/vendor-report-view/' + server.id;
                    var viewExportUrl = '/vendor-export-view/' + server.id;

                    var viewButton = `
                        <a href="${viewClientUrl}" class="btn btn-primary text-white my-1 mx-1">View</a>
                    `;
                    var exportButton = `
                        <a href="${viewExportUrl}" class="btn btn-primary text-white my-1 mx-1">Export</a>
                    `;
                    rows += `

                        <tr class="odd">
                            <td>${server.id}</td>
                            <td>${server.name}</td>
                            <td>${server.street_address_1}</td>
                            <td>${server.phone}</td>
                            <td>$${server?.order_job_status[0]?.total_amount ??  0}</td>
                            <td>${server?.order_job_status[0]?.count ?? 0}</td>
                            <td>${viewButton}</td>
                            <td>${exportButton}</td>
                           
                        </tr>
                    `;
                });

                // If DataTable is already initialized
                if ($.fn.DataTable.isDataTable('#all-vendors')) {
                    // Clear and destroy the existing table to avoid conflicts
                    $('#all-vendors').DataTable().clear().destroy();
                }

                // Inject new rows into the table body
                $('#vendors').html(rows);

                // Reinitialize the DataTable after inserting new rows
                $('#all-vendors').DataTable({
                    paging: true,
                    searching: true,
                    servering: true,
                    info: true
                });
            },
            error: function(xhr, status, error) {
                toastr.error('Error! Please try again');
            }
        });
    }

});

</script>
@endsection