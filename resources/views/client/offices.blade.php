@extends('commons.main')
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class=" cncl_tleb">
                            <a href="{{ url('add-office') }}" class="float-right btn btn-primary text-white mb-3">New Office</a>
                            <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 table-responsive">                                       

                                        <div class="row">
                                            <div class="col-12">
                                                <form id="adminForm" method="GET">

                                                    <div class="row mt-5">
                                                        <div class="col-md-3">
                                                            <input type="text" id="office_name" class="form-control" placeholder="Office Name">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="office_address" class="form-control" placeholder="Office Address">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" id="office_phone" class="form-control" placeholder="Office Phone Number">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <select id="status" name="status" class="form-control">
                                                                <option value="" selected disabled>Choose Status</option>
                                                                <option value="1">{{ \App\Models\Office::STATUS_ACTIVE }}</option>
                                                                <option value="0">{{ \App\Models\Office::STATUS_INACTIVE }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </form>

                                                <div class="cncl_tleb mt-5" id="offices_data">
                                                    <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                        <div class="row">
                                                            <div class="col-sm-12 table-responsive">
                                                                <table id="all-offices" class="table dataTable no-footer"
                                                                    role="grid" aria-describedby="admin-listing_info">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Purchased On: activate to sort column ascending">Office Name</th>
                                                                            <th class="sorting_desc" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Order #: activate to sort column ascending"
                                                                                aria-sort="descending">Office Address
                                                                            </th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Customer: activate to sort column ascending">Phone Number</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Status</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="offices">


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
        var office_name = $('#adminForm').find('#office_name');
        var office_address = $('#adminForm').find('#office_address');
        var office_phone = $('#adminForm').find('#office_phone');
        var status = $('#adminForm').find('#status');

        office_name.on('input', function() {
            showTable();                
        });

        office_address.on('input', function() {
            showTable();                
        });

        office_phone.on('input', function() {
            showTable();                
        });

        status.on('change', function() {
            showTable();                
        });

        showTable();
    });
    function showTable() {

        var office_name = $('#adminForm').find('#office_name').val();
        var office_address = $('#adminForm').find('#office_address').val();
        var office_phone = $('#adminForm').find('#office_phone').val();
        var status = $('#adminForm').find('#status').val();

        // Fetch data using AJAX
        $.ajax({
            url: '/filter-offices', // Replace with your server endpoint
            type: 'GET', // or 'POST' depending on your requirement
            data: {
                office_name: office_name,
                office_address: office_address,
                office_phone: office_phone,
                status: status,
            },
            success: function(response) {                          
                const offices = response; // Assuming the response is an array of offices
                let rows = '';

                // Generate table rows dynamically
                offices.forEach(office => {
                    var viewClientUrl = '/view-office/' + office.id;

                    var viewButton = `
                        <a href="${viewClientUrl}" class="btn btn-primary text-white my-1 mx-1">View</a>
                    `;

                    // Create the status dropdown with "Active" and "Inactive" options
                    var statusDropdown = `
                        <select onchange="updateOfficeStatus(${office.id})" class="status-dropdown form-control" data-office-id="${office.id}">
                            <option value="1" ${office.status == 1 ? 'selected' : ''}>{{ \App\Models\Office::STATUS_ACTIVE }}</option>
                            <option value="0" ${office.status == 0 ? 'selected' : ''}>{{ \App\Models\Office::STATUS_INACTIVE }}</option>
                        </select>
                    `;

                    rows += `

                        <tr class="odd">
                            <td>${office.name}</td>
                            <td>${office.street_address_1}, ${office.city}, ${office.state}, ${office.zip}</td>
                            <td>${office.phone}</td>
                            <td>${statusDropdown}
                            </td>
                            <td>${viewButton}</td>
                        </tr>
                    `;
                });

                // If DataTable is already initialized
                if ($.fn.DataTable.isDataTable('#all-offices')) {
                    // Clear and destroy the existing table to avoid conflicts
                    $('#all-offices').DataTable().clear().destroy();
                }

                // Inject new rows into the table body
                $('#offices').html(rows);

                // Reinitialize the DataTable after inserting new rows
                $('#all-offices').DataTable({
                    paging: true,
                    searching: true,
                    ordering: true,
                    info: true
                });
            },
            error: function(xhr, status, error) {
                toastr.error('Error! Please try again');
            }
        });
    }

    function updateOfficeStatus(office_id){
        $.ajax({
            url: '/update-office-status/'+office_id, // Replace with your server endpoint
            type: 'POST', // or 'POST' depending on your requirement
            data: {
                office_id: office_id,
            },
            success: function(response) {
                toastr.success('Status Updated Successfully');
                $('#adminForm')[0].reset();
                showTable();
            },
            error: function(xhr, status, error) {
                toastr.error('Error! Please try again');
            }
        });
    }
</script>
@endsection
