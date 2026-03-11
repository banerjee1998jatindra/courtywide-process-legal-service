@extends('commons.main')
@section('content')
    <div class="content-wrapper">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <div class=" cncl_tleb">
                            <a href="{{ url('add-user') }}" class="float-right btn btn-primary text-white mb-3">Add User</a>
                            <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                <div class="row">
                                    <div class="col-sm-12 table-responsive">
                                        <div class="row">
                                            <div class="col-12">
                                                <form id="adminForm" method="GET">

                                                    <div class="row mt-5">
                                                        <div class="col-md-2">
                                                            <input type="text" id="user_name" class="form-control" placeholder="User Name">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="email" id="user_email" class="form-control" placeholder="User Email">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select id="office_id" name="office_id" class="form-control">
                                                                <option value="" selected disabled>Select a Office</option>
                                                                @foreach ($offices as $office)
                                                                    <option value="{{ $office->id }}">{{ $office->name }}</option>                        
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="text" id="user_role" class="form-control" placeholder="User Role">
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select id="auto_assign_orders" name="auto_assign_orders" class="form-control">
                                                                <option value="all" selected>All</option>
                                                                <option value="1">Yes</option>
                                                                <option value="0">No</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select id="account_status" name="account_status" class="form-control">
                                                                <option value="1">{{ \App\Models\admin::ACCOUNT_STATUS_ACTIVE }}</option>
                                                                <option value="0">{{ \App\Models\admin::ACCOUNT_STATUS_INACTIVE }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </form>

                                                <div class="cncl_tleb mt-5" id="users_data">
                                                    <div id="admin-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                                        <div class="row">
                                                            <div class="col-sm-12 table-responsive">
                                                                <table id="all-users" class="table dataTable no-footer"
                                                                    role="grid" aria-describedby="admin-listing_info">
                                                                    <thead>
                                                                        <tr role="row">
                                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Purchased On: activate to sort column ascending">User
                                                                                id</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Purchased On: activate to sort column ascending">User
                                                                                Name</th>
                                                                            <th class="sorting_desc" tabindex="0" aria-controls="order-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Order #: activate to sort column ascending"
                                                                                aria-sort="descending">Email
                                                                            </th>
                                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Customer: activate to sort column ascending">Office</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Role</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                                aria-label="Ship to: activate to sort column ascending">Auto Assign Orders
                                                                            </th>
                        
                                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                                aria-label="Ship to: activate to sort column ascending">Status</th>
                                                                            <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                                                rowspan="1" colspan="1"
                                                                                aria-label="Ship to: activate to sort column ascending">Action</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody id="users">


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



<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>


<script>
    $(document).ready(function() {
        $("#office_id").select2();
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
                        details.admin_info_single.user_role === "1" ? "credit card" :
                        details.admin_info_single.user_role === "2" ? "ach" :
                        details.admin_info_single.user_role === "3" ? "open credit" :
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


        var user_name = $('#adminForm').find('#user_name');
        var user_email = $('#adminForm').find('#user_email');
        var office_id = $('#adminForm').find('#office_id');
        var user_role = $('#adminForm').find('#user_role');
        var account_status = $('#adminForm').find('#account_status');
        var auto_assign_orders = $('#adminForm').find('#auto_assign_orders');

        account_status.on('change', function() {
            showTable();                
        });

        auto_assign_orders.on('change', function() {
            showTable();                
        });

        user_role.on('change', function() {
            showTable();                
        });

        user_name.on('input', function() {
            showTable();                
        });

        user_email.on('input', function() {
            showTable();                
        });

        office_id.on('input', function() {
            showTable();                
        });

        showTable();

    });
    function showTable() {

        var user_name = $('#adminForm').find('#user_name').val();
        var user_email = $('#adminForm').find('#user_email').val();
        var office_id = $('#adminForm').find('#office_id').val();
        var account_status = $('#adminForm').find('#account_status').val();
        var auto_assign_orders = $('#adminForm').find('#auto_assign_orders').val();
        var user_role = $('#adminForm').find('#user_role').val();

        // Fetch data using AJAX
        $.ajax({
            url: '/filter-users', // Replace with your server endpoint
            type: 'GET', // or 'POST' depending on your requirement
            data: {
                user_name: user_name,
                user_email: user_email,
                office_id: office_id,
                user_role: user_role,
                auto_assign_orders: auto_assign_orders,
                account_status: account_status,
            },
            success: function(response) {                
                const users = response; // Assuming the response is an array of users
                let rows = '';

                // Generate table rows dynamically
                users.forEach(user => {
                    var viewUserUrl = '/view-user/' + user.id;

                    var viewButton = `                    
                        <a href="${viewUserUrl}" class="btn btn-primary text-white my-1 mx-1 details-view">View</a>
                    `;
                    var office_name = '';
                    rows += `

                        <tr class="odd">
                            <td>${user.id}</td>
                            <td>${user.name}</td>
                            <td>${user.email}</td>
                            <td>${(user.admin_info.office) ? user.admin_info.office.name : ''}</td>
                            <td>${formatString(user.role)}</td>
                            <td>${user.admin_info.auto_assign_orders ? 'Yes' : 'No'}</td>
                            <td>${user.account_status ? '{{ \App\Models\admin::ACCOUNT_STATUS_ACTIVE }}' : '{{ \App\Models\admin::ACCOUNT_STATUS_INACTIVE }}'}</td>
                            <td>${viewButton}</td>
                        </tr>
                    `;
                });

                // If DataTable is already initialized
                if ($.fn.DataTable.isDataTable('#all-users')) {
                    // Clear and destroy the existing table to avoid conflicts
                    $('#all-users').DataTable().clear().destroy();
                }

                // Inject new rows into the table body
                $('#users').html(rows);

                // Reinitialize the DataTable after inserting new rows
                $('#all-users').DataTable({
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

    function formatString(str) {
        return str.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
    }
</script>
