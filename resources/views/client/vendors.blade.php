@extends('commons.main')
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class=" cncl_tleb">
                            <a href="{{ url('add-client') }}" class="float-right btn btn-primary text-white mb-3">New Account</a>
                            <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 table-responsive">                                       

                                        <div class="row">
                                            <div class="col-12">
                                                <form id="adminForm" method="GET">

                                                    <div class="row mt-5">
                                                        <div class="col-md-2">
                                                            <select id="payment_frequency" name="payment_frequency" class="form-control">
                                                                <option value="" selected disabled>Select a Payment Frequency</option>
                                                                @foreach ($payment_frequencies as $frequency)
                                                                    <option value="{{ $frequency->id }}">{{ $frequency->name }}</option>                        
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select id="payment_option" name="payment_option" class="form-control">
                                                                <option value="" selected disabled>Choose Payment Status</option>
                                                                <option value="Secured - Payment Guarantee on file">Secured - Payment Guarantee on file</option>
                                                                <option value="Unsecured - No Guarantee on file">Unsecured - No Guarantee on file</option>
                                                                <option value="Payment Guarantee Required">Payment Guarantee Required</option>
                                                                <option value="Payment Warning">Payment Warning</option>
                                                                <option value="Collections">Collections</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select id="payment_type" name="payment_type" class="form-control">
                                                                <option value="" selected disabled>Choose Payment Status</option>
                                                                <option value="1">Credit Card</option>
                                                                <option value="2">ACH</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="text" id="user_name" class="form-control" placeholder="User Name">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="email" id="user_email" class="form-control" placeholder="User Email">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="text" id="user_phone" class="form-control" placeholder="User Phone Number">
                                                        </div>
                                                    </div>
                                                </form>

                                                <div class="cncl_tleb mt-5" id="clients_data">
                                                    <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                        <div class="row">
                                                            <div class="col-sm-12 table-responsive">
                                                                <table id="all-clients" class="table dataTable no-footer"
                                                                    role="grid" aria-describedby="admin-listing_info">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Purchased On: activate to sort column ascending">Account</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Purchased On: activate to sort column ascending">User
                                                                                Name & Address</th>
                                                                            <th class="sorting_desc" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Order #: activate to sort column ascending"
                                                                                aria-sort="descending">Contact
                                                                            </th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Customer: activate to sort column ascending">Payment Option</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Payment Frequency</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Payment Status
                                                                            </th>
                        
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Route</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Retainer</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Account Status</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="admin-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="clients">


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

        var payment_frequency = $('#adminForm').find('#payment_frequency');

        var payment_option = $('#adminForm').find('#payment_option');
        var payment_type = $('#adminForm').find('#payment_type');
        var user_name = $('#adminForm').find('#user_name');
        var user_email = $('#adminForm').find('#user_email');
        var user_phone = $('#adminForm').find('#user_phone');

        payment_frequency.on('change', function() {
            showTable();                
        });

        payment_option.on('change', function() {
            showTable();                
        });

        payment_type.on('change', function() {
            showTable();                
        });

        user_name.on('input', function() {
            showTable();                
        });

        user_email.on('input', function() {
            showTable();                
        });

        user_phone.on('input', function() {
            showTable();                
        });

        showTable();
    });
    function showTable() {

        var payment_frequency = $('#adminForm').find('#payment_frequency').val();

        var payment_option = $('#adminForm').find('#payment_option').val();
        var payment_type = $('#adminForm').find('#payment_type').val();
        var user_name = $('#adminForm').find('#user_name').val();
        var user_email = $('#adminForm').find('#user_email').val();
        var user_phone = $('#adminForm').find('#user_phone').val();

        // Fetch data using AJAX
        $.ajax({
            url: '/filter-accounts', // Replace with your server endpoint
            type: 'GET', // or 'POST' depending on your requirement
            data: {
                payment_frequency: payment_frequency,
                payment_option: payment_option,
                payment_type: payment_type,
                user_name: user_name,
                user_email: user_email,
                user_phone: user_phone,
            },
            success: function(response) {                
                const orders = response; // Assuming the response is an array of orders
                let rows = '';

                // Generate table rows dynamically
                orders.forEach(order => {
                    var viewClientUrl = '/view-vendor/' + order.id;

                    var viewButton = `
                        <a href="${viewClientUrl}" class="btn btn-primary text-white my-1 mx-1">View</a>
                    `;
                    rows += `

                        <tr class="odd">
                            <td>${order.id}</td>
                            <td>${order.name} <br> ${order.admin_info.address}</td>
                            <td>${order.email} <br> ${order.phone}</td>
                            <td>
                                ${
                                    (function() {
                                        if (order.admin_info.payment_type == 1) {
                                            return 'Credit Card';
                                        } else if (order.admin_info.payment_type == 2) {
                                            return 'ACH';
                                        } else if (order.admin_info.payment_type == 3) {
                                            return 'Open Credit';
                                        } else {
                                            return 'Unknown Payment Type';
                                        }
                                    })()
                                }
                            </td>
                            <td>${order.admin_info.payment_frequency.name}</td>
                            <td>${order.admin_info.payment_status}</td>
                            <td></td>
                            <td></td>
                            <td>${order.account_status ? '{{ \App\Models\admin::ACCOUNT_STATUS_ACTIVE }}' : '{{ \App\Models\admin::ACCOUNT_STATUS_INACTIVE }}'}</td>
                            <td>${viewButton}</td>
                        </tr>
                    `;
                });

                // If DataTable is already initialized
                if ($.fn.DataTable.isDataTable('#all-clients')) {
                    // Clear and destroy the existing table to avoid conflicts
                    $('#all-clients').DataTable().clear().destroy();
                }

                // Inject new rows into the table body
                $('#clients').html(rows);

                // Reinitialize the DataTable after inserting new rows
                $('#all-clients').DataTable({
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
</script>
@endsection
