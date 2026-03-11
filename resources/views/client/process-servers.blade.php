@extends('commons.main')
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class=" cncl_tleb">
                            <a href="{{ url('add-vendor') }}" class="float-right btn btn-primary text-white mb-3">New Vendor</a>
                            <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 table-responsive">                                       

                                        <div class="row">
                                            <div class="col-12">
                                                <form id="adminForm" method="GET">

                                                    <div class="row mt-5">
                                                        <div class="col-md-3 mb-3">
                                                            <label for="Select Option" class="sect">Vendor ID:</label>
                                                            <input type="text" id="vendor_id" class="form-control" placeholder="Vendor">
                                                            <input type="hidden" id="role" value="vendor">
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label for="Select Option" class="sect">Vendor Name:</label>
                                                            <input type="text" id="vendor_name" class="form-control" placeholder="Vendor Name">
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label for="Select Option" class="sect">Vendor Address:</label>
                                                            <input type="text" id="vendor_address" class="form-control" placeholder="Vendor Address">
                                                        </div>
                                                        <div class="col-md-3 mb-3">
                                                            <label for="Select Option" class="sect">Vendor Status:</label>
                                                            <select id="vendor_status" name="vendor_status" class="form-control">
                                                                <option value="1">Active</option>
                                                                <option value="0">Inactive</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="Select Option" class="sect">Job Type</label>
                                                            <select class="form-select form-select-sm form-control job_type"
                                                                aria-label=".form-select-sm example" name="jobType"
                                                                 required="">
                                                                 <option value="">Select an option</option>
                                                                @foreach ($jobTypes as $jobType)
                                                                    <option value="{{ $jobType->id }}">
                                                                        {{ $jobType->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="Select Option" class="sect">State:</label>
                                                            <select class="form-select form-select-sm form-control area_state_id"
                                                                aria-label=".form-select-sm example" name="area_state_id[]"
                                                                 required="" multiple>
                                                                @foreach ($states as $state)
                                                                    <option value="{{ $state->id }}" data-attr="{{ $state->code }}">{{ $state->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="Select Option" class="sect">County:</label>
                                                            <select class="form-select form-select-sm form-control area_county_id"
                                                                aria-label=".form-select-sm example" name="area_county_id[]"
                                                                 required="">
                                                                <option value="" selected>Select County</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3 city-scroll">
                                                            <label for="Select Option" class="sect">City:</label>
                                                            <select class="form-select form-select-sm form-control area_city_id"
                                                                aria-label=".form-select-sm example" name="area_city_id[]"
                                                                 required="">
                                                                <option value="" selected>Select City</option>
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
                                                                                aria-label="Ship to: activate to sort column ascending">Email
                                                                            </th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Status</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Action</th>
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
                                        <div class="modal fade" id="invite-modal" tabindex="-1" role="dialog"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Invite a user
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="{{ route('inviteUser') }}" method="post"
                                                        id="invite-user">
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div clss="row">
                                                                <div class="form-group">
                                                                    <label for="">Email Id</label>
                                                                    <input type="email" class="form-control"
                                                                        name="email">

                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="">Role</label>
                                                                    <Select class="form-control" name="role">
                                                                        <optgroup label="Admin">
                                                                            <option value="{{ \App\Models\admin::ROLE_ATTORNEY_ADMIN }}" {{ old('role') == \App\Models\admin::ROLE_ATTORNEY_ADMIN ? 'selected' : '' }}>Attorney Admin</option>
                                                                            <option value="{{ \App\Models\admin::ROLE_STAFF_ADMIN }}" {{ old('role') == \App\Models\admin::ROLE_STAFF_ADMIN ? 'selected' : '' }}>Staff Admin</option>
                                                                        </optgroup>
                                                                        
                                                                        <optgroup label="Staff">
                                                                            <option value="{{ \App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER }}" {{ old('role') == \App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER ? 'selected' : '' }}>Attorney Staff Member</option>
                                                                            <option value="{{ \App\Models\admin::ROLE_STAFF_MEMBER }}" {{ old('role') == \App\Models\admin::ROLE_STAFF_MEMBER ? 'selected' : '' }}>Staff Member</option>
                                                                        </optgroup>
                                                                    </Select>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Invite</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Acount Information
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div clss="row">
                                                            <div class="col-md-12 mb-3">
                                                                <strong> Name:</strong>
                                                                <span id="name"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Email:</strong>
                                                                <span id="email"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Phone Number:</strong>
                                                                <span id="phone"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Address :</strong>
                                                                <span id="address"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>City:</strong>
                                                                <span id="city"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>State:</strong>
                                                                <span id="state"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Zip Code:</strong>
                                                                <span id="zip"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Billing Email:</strong>
                                                                <span id="billing_email"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Billing Contact:</strong>
                                                                <span id="billing_contact"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Type Of Account:</strong>
                                                                <span id="type_of_account"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Attorney_id:</strong>
                                                                <span id="attornies"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Role:</strong>
                                                                <span id="roles"></span>
                                                            </div>
                                                            <div class="col-md-12 mb-3">
                                                                <strong>Payment Type:</strong>
                                                                <span id="payment"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Close</button>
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
        let adminForm = $('#adminForm');
        adminForm.find(".area_state_id").select2();
        adminForm.find(".area_state_id").select2({
            placeholder: "Select States",
            allowClear: true
        });
        $('.details-view').on('click', function() {
            var id = $(this).data('id');

            $.ajax({
                url: '{{ url('account-details') }}' + "/" + id,
                type: 'GET',
                dataType: 'json',
                success: function(details) {
                    $('#name').text(details.name);
                    $('#email').text(details.email);
                    $('#phone').text(details.phone);
                    $('#address').text(details.admin_info_single.address);
                    $('#city').text(details.admin_info_single.billing_city);
                    $('#state').text(details.admin_info_single.billing_state);
                    $('#zip').text(details.admin_info_single.zip);
                    $('#billing_email').text(details.admin_info_single.billing_email);
                    $('#billing_contact').text(details.admin_info_single.billing_phone);
                    $('#type_of_account').text(details.admin_info_single.type_of_account);
                    $('#attornies').text(details.attorney_info ? details.attorney_info
                        .b_id : 'No attorney');
                    $('#roles').text(
                        formatRoleName(details.role)
                    );
                    $('#payment').text(
                        details.admin_info_single.payment_type === "1" ? "credit card" :
                        details.admin_info_single.payment_type === "2" ? "ach" :
                        details.admin_info_single.payment_type === "3" ? "open credit" :
                        "No Payment"
                    );
                },
                error: function(error) {
                    toastr.error('Ajax request failed: ', error);
                }
            });
        });

        function formatRoleName(role) {
            // Replace underscores with spaces
            var formattedRole = role.replace(/_/g, ' ');
            // Capitalize each word
            formattedRole = formattedRole.replace(/\b\w/g, function (char) {
                return char.toUpperCase();
            });
            return formattedRole;
        }
        var vendor_id = $('#adminForm').find('#vendor_id');
        var vendor_name = $('#adminForm').find('#vendor_name');
        var vendor_address = $('#adminForm').find('#vendor_address');
        var vendor_status = $('#adminForm').find('#vendor_status');

        vendor_id.on('input', function() {
            showTable();                
        });

        vendor_name.on('input', function() {
            showTable();                
        });

        vendor_address.on('input', function() {
            showTable();                
        });

        vendor_status.on('change', function() {
            showTable();                
        });

        // jQuery to close modal when close button is clicked
        adminForm.find('.area_state_id').on('change', function(e) {
            e.preventDefault();
            var area_state_id = adminForm.find('.area_state_id').val();
            

            getCountiesByMultipleStates(area_state_id).then(function(response) {

                if (response.status && response.counties) {
                    adminForm.find(".area_county_id").attr("multiple", "multiple");
                    adminForm.find('.area_county_id').html('');
                    adminForm.find('.area_county_id').append(`<option value="">Select County</option>`);
                    adminForm.find('.area_city_id').html('');
                    adminForm.find('.area_city_id').append(`<option value="">Select City</option>`);
                    // Map through counties to generate option elements
                    let options = response.counties.map(function(county) {
                        return `<option value="${county.id}">${county.name}</option>`;
                    }).join(''); // Join the array into a single string


                    // Append the options to the select element
                    adminForm.find('.area_county_id').append(options);
                    adminForm.find(".area_county_id").select2({
                        placeholder: "Select Counties",
                        allowClear: true
                    });

                    showTable();
                }
            }).catch(function(error) {});
        });

        // jQuery to close modal when close button is clicked
        adminForm.find('.area_county_id').on('change', function(e) {
            e.preventDefault();
            var area_state_id = adminForm.find('.area_state_id').val();
            var area_county_id = adminForm.find('.area_county_id').val();

            getCitiesByMultipleCounties(area_state_id, area_county_id).then(function(response) {

                if (response.status && response.cities) {
                    adminForm.find('.area_city_id').html('');
                    adminForm.find(".area_city_id").attr("multiple", "multiple");
                    let options = `<option value="select_all">Select All Cities</option>`;
                    // Map through cities to generate option elements
                    options += response.cities.map(function(city) {
                        return `<option value="${city.alias_name}">${city.alias_name}</option>`;
                    }).join(''); // Join the array into a single string

                    // Append the options to the select element
                    adminForm.find('.area_city_id').append(options);
                    adminForm.find(".area_city_id").select2({
                        placeholder: "Select Cities",
                        allowClear: true
                    });

                    showTable();
                }
            }).catch(function(error) {});
        });

        // jQuery to close modal when close button is clicked
        adminForm.find('.area_city_id').on('change', function(e) {
            e.preventDefault();
            let selectedValues = $(this).val();
            

            if (selectedValues && selectedValues.includes('select_all')) {
                // Get all option values
                let allOptions = adminForm.find('.area_city_id option').map(function () {
                    return $(this).val();
                }).get();

                // Exclude "select_all" from the selection
                allOptions = allOptions.filter(value => value !== 'select_all');

                // Set all options as selected
                $(this).val(allOptions).trigger('change');
            }
            else{
                showTable();
            }
        });

        // jQuery to close modal when close button is clicked
        adminForm.find('.job_type').on('change', function(e) {
            e.preventDefault();
            showTable();
        });

        showTable();
    });

    function getCountiesByMultipleStates(state_ids) {            
        return $.ajax({
            url: '/get-counties-by-multiple-states',
            method: 'GET',
            data: {
                state_ids: state_ids // Get state_ids from the form
            }
        });
    }

    function getCitiesByMultipleCounties(state_ids, county_ids) {
        return $.ajax({
            url: '/get-cities-by-multiple-counties',
            method: 'GET',
            data: {
                state_ids: state_ids,
                county_ids: county_ids
            }
        });
    }

    function showTable() {
        var vendor_id = $('#adminForm').find('#vendor_id').val();
        var job_type = $('#adminForm').find('.job_type').val();
        var vendor_name = $('#adminForm').find('#vendor_name').val();
        var vendor_address = $('#adminForm').find('#vendor_address').val();
        var vendor_status = $('#adminForm').find('#vendor_status').val();            
        var area_state_id = $('#adminForm').find('.area_state_id').val();
        var area_county_id = $('#adminForm').find('.area_county_id').val();
        var area_city_id = $('#adminForm').find('.area_city_id').val();

        // Fetch data using AJAX
        $.ajax({
            url: '/filter-process-servers', // Replace with your server endpoint
            type: 'POST', // or 'POST' depending on your requirement
            data: {
                vendor_id: vendor_id,
                job_type: job_type,
                vendor_name: vendor_name,
                vendor_address: vendor_address,
                area_state_id: area_state_id,
                area_county_id: area_county_id,
                area_city_id: area_city_id,
                vendor_status: vendor_status,
            },
            success: function(response) {                
                const servers = response; // Assuming the response is an array of servers
                let rows = '';

                // Generate table rows dynamically
                servers.forEach(server => {
                    var viewClientUrl = '/view-vendor/' + server.id;

                    var viewButton = `
                        <a href="${viewClientUrl}" class="btn btn-primary text-white my-1 mx-1">View</a>
                    `;
                    rows += `

                        <tr class="odd">
                            <td>${server.id}</td>
                            <td>${server.name}</td>
                            <td>${server.street_address_1}</td>
                            <td>${server.phone}</td>
                            <td>${server.email}</td>
                            <td>${server.status ? '{{ \App\Models\ProcessServer::STATUS_ACTIVE }}' : '{{ \App\Models\ProcessServer::STATUS_INACTIVE }}'}</td>
                            <td>${viewButton}</td>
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
</script>
@endsection
