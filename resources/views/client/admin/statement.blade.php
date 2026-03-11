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
                            <a class="nav-link" href="{{ url('invoice-payment-failure') }}">Payment errors</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('ready-to-post-errors') }}">Post errors</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('invoice-payment-success') }}">Completed</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ url('invoice-statement') }}">Statement</a>
                        </li>
                    </ul>

                    <div class="row">
                        <div class="col-12">
                            <form id="orderForm" method="GET" action="{{ url('invoice-statement') }}">

                                <div class="row mt-5">
                                    <div class="col-md-2">
                                        <input type="date" id="from_date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="date" id="to_date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                                    </div>
                                    <div class="col-md-3">
                                        <select id="user_id" name="user_id" class="form-control">
                                            <option value="" selected disabled>Select a User ID</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>                        
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select id="invoice_status" name="invoice_status" class="form-control">
                                            <option value="" selected disabled>Select a Invoice Status</option>
                                            <option value="open" {{ request('invoice_status') == 'open' ? 'selected' : '' }}>Open</option>
                                            <option value="failed" {{ request('invoice_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                            <option value="paid" {{ request('invoice_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <button type="button" id="generate_pdf" onclick="generatePdf()" class="btn btn-primary btn-sm form-control">Generate Pdf</button>
                                    </div>
                                </div>

                                <div class="cncl_tleb mt-5" id="order_job_status_data">
                                    <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                        <div class="row">
                                            <div class="col-sm-12 table-responsive">
                                                <table id="pending-order" class="table dataTable no-footer"
                                                    role="grid" aria-describedby="order-listing_info">
                                                    <thead>
                                                        <tr role="row">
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
                                                    <tbody id="order_job_status">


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

        @section('custom_js')
        <script>

            $(document).ready(function() {
                $("#user_id").select2();
                showTable();
            });

            var fromDate = $('#orderForm').find('#from_date');
            var toDate = $('#orderForm').find('#to_date');
            var userID = $('#orderForm').find('#user_id');
            var invoiceStatus = $('#orderForm').find('#invoice_status');

            fromDate.on('change', function() {
                showTable();                
            });

            toDate.on('change', function() {
                showTable();                
            });

            userID.on('change', function() {
                showTable();                
            });

            invoiceStatus.on('change', function() {
                showTable();                
            });
            
            function showTable() {
                const from_date = fromDate.val();
                const to_date = toDate.val();
                const user_id = userID.val();
                const invoice_status = invoiceStatus.val();

                if (from_date && to_date && user_id) {
                    $('#order_job_status_data').show();
                    $('#generate_pdf').show();

                    // Fetch data using AJAX
                    $.ajax({
                        url: '/filter-invoice-statement', // Replace with your server endpoint
                        type: 'GET', // or 'POST' depending on your requirement
                        data: {
                            from_date: from_date,
                            to_date: to_date,
                            user_id: user_id,
                            invoice_status: invoice_status
                        },
                        success: function(response) {
                            const orders = response; // Assuming the response is an array of orders
                            let rows = '';

                            // Generate table rows dynamically
                            orders.forEach(order => {
                                rows += `
                                    <tr>
                                        <td>
                                            ${order.invoice_id ? `<a class="btn btn-primary text-white" href="/download-invoice/${order.invoice_id}">Invoice</a>` : 'N/A'}
                                        </td>
                                        <td>${order.post_date ? order.post_date : 'N/A'}</td>
                                        <td>${order.order ? order.order.order_type.replace('_', ' ').toUpperCase() : ''}</td>
                                        <td>${order.order && order.order.user.ldmax_id ? order.order.user.ldmax_id : 'N/A'}</td>
                                        <td>$${order.amount}</td>
                                        <td>N/A</td>
                                        <td>
                                            ${order.order ? (
                                                order.order.user.admin_info.payment_type == 1 ? 'Credit' :
                                                order.order.user.admin_info.payment_type == 2 ? 'ACH' : 'Open Credit'
                                            ) : ''}
                                        </td>
                                        <td>
                                            ${order.posted == 1 ? (
                                                order.charged == 0 ? 'Open' :
                                                order.failed == 1 ? 'Payment failed' : 'Paid'
                                            ) : (
                                                order.posted_error == 1 ? 'Failure to generate' : 'N/A'
                                            )}
                                        </td>
                                        <td>${order.post_batch_id ? order.post_batch_id : 'N/A'}</td>
                                        <td>${order.pay_batch_id ? order.pay_batch_id : 'N/A'}</td>
                                        <td>
                                            ${order.order ? (
                                                order.order.order_type === '{{ \App\Models\order::TYPE_ERECORDING_FORM }}'
                                                ? `<a target="_blank" class="btn btn-primary text-white m-1" href="/order-details-e-recording-view/${order.order.id}">View</a>` 
                                                : `<a target="_blank" class="btn btn-primary text-white m-1" href="/order-details-view/${order.job_id}/${order.order.id}">View</a>`
                                            ) : ''}
                                        </td>
                                    </tr>
                                `;
                            });

                            // If DataTable is already initialized
                            if ($.fn.DataTable.isDataTable('#pending-order')) {
                                // Clear and destroy the existing table to avoid conflicts
                                $('#pending-order').DataTable().clear().destroy();
                            }

                            // Inject new rows into the table body
                            $('#order_job_status').html(rows);

                            // Reinitialize the DataTable after inserting new rows
                            $('#pending-order').DataTable({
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
                } else {
                    $('#order_job_status_data').hide();
                    $('#generate_pdf').hide();
                }
            }

            function generatePdf() {
                const from_date = fromDate.val();
                const to_date = toDate.val();
                const user_id = userID.val();
                const invoice_status = invoiceStatus.val();
                const baseUrl = '{{ route('invoiceStatementPdf') }}';

                $.ajax({
                    url: baseUrl,
                    method: 'POST',
                    xhrFields: {
                        responseType: 'blob' // Set the response type to blob for binary data
                    },
                    data: {
                        from_date: from_date,
                        to_date: to_date,
                        user_id: user_id,
                        invoice_status: invoice_status,
                        _token: '{{ csrf_token() }}' // Include CSRF token for security
                    },
                    success: function(blob, status, xhr) {
                        // Get the statement ID from the response headers
                        var statementId = xhr.getResponseHeader('Statement-ID');
                        var filename = `Statement-${statementId}.pdf`;

                        // Create a link element
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = filename;

                        // Append the link to the body
                        document.body.appendChild(link);

                        // Programmatically click the link to trigger the download
                        link.click();

                        // Remove the link from the document
                        document.body.removeChild(link);
                    },
                    error: function(xhr, status, error) {
                        // Handle errors here
                        toastr.error('An error occurred: Please try again later');
                    }
                });
            }

        </script>            
        @endsection

@endsection
