@php
    use Carbon\Carbon;
@endphp
@section('meta_desc', 'Process Serving')
@section('title', 'Process Serving')
@extends('commons.main')
@section('content')
    <section class="orderMain" id="orderMain">
        <div class="container-fluid">
            <div class="row justify-content-between">

                <div class="col-sm-12 mainTabs">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="pill" href="#menu1">Orders</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="pill" href="#menu2">Documents</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="pill" href="#menu3">Case</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane active" id="menu1">
                            <div class="row justify-content-between">
                                <div class="col-md-12">
                                    <div class="table-responsive mv-15">
                                        <table class="table dataTable" id="order-details-table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Order Id</th>
                                                    <th>Order Type</th>
                                                    <th>Court/Party</th>
                                                    <th>Status</th>
                                                    <th>Order Date</th>
                                                    <th>Closed Date</th>
                                                    <th>Client</th>
                                                    <th>Billing Code</th>
                                                    <th>Invoice</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($case->orders as $orders)
                                                    @foreach ($orders->jobStatus as $order)
                                                        <tr>
                                                            <td>{{ $order->order_number }}</td>
                                                            <td>{{ ucwords(str_replace('_', ' ', $orders->order_type)) }}
                                                            </td>
                                                            <td>{{ $jurisdictionName }}</td>
                                                            <td>{{ ucwords($order->status) }}</td>
                                                            <td>{{ Carbon::parse($order->created_at)->format('m-d-Y') }}</td>
                                                            <td>{{ $order->closed_at }}</td>
                                                            <td>{{ $order->servee->p_t_serve }}</td>
                                                            <td>{{ $orders->b_code }}</td>
                                                            <td>
                                                                @if ( $order->status == 'completed' )
                                                                    <a href="#!">View</a>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="menu2">
                            <div class="row justify-content-between">
                                <div class="col-md-12">
                                    <div class="table-responsive mv-15">
                                        <table class="table dataTable" id="doc-details-table">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Order #</th>
                                                    <th>Title</th>
                                                    <th>Date Uploaded</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($case->orders as $orders)
                                                    @foreach ( $orders->documents as $doc )
                                                        <tr>
                                                            <td>{{ $order->order_number }}</td>
                                                            <td>{{ $doc->d_title }}</td>
                                                            <td>{{ Carbon::parse($doc->created_at)->format('m-d-Y') }}</td>
                                                            <td>
                                                                <a href="{{ route('getStorageFile', $doc->id) }}"
                                                                    target="_blank">View</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="menu3">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <div class="boxBody">
                                        <p><strong>Case #:</strong> {{ $case->case_no }}</p>
                                        <p><strong>Case Name:</strong> {{ $case->case_title }}</p>
                                        <p><strong>Jurisdiction:</strong> {{ $jurisdictionName }}</p>
                                        <p><strong>Attorney:</strong>{{$attorney}}</p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="boxBody">
                                        <p class="text-uppercase"><strong>Category:</strong></p>
                                        <p><strong>Jurisdictional Amount:</strong></p>
                                        <p><strong>Client:</strong> {{ $userInfo->name }}</p>
                                        <p><strong>Billing Code:</strong> {{ $case->b_code }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('custom_js')
    <script>
        function printDiv(divId) {
            var divToPrint = document.getElementById(divId).innerHTML;
            var myWindow = window.open('', 'Print-Window', 'height=600,width=800');
            myWindow.document.write('<html><head><title>Print</title>');
            myWindow.document.write('<style>@media print { .no-print { display: none; } }</style>');
            myWindow.document.write('</head><body>');
            myWindow.document.write(divToPrint);
            myWindow.document.write('</body></html>');
            myWindow.document.close();
            myWindow.focus();
            myWindow.print();
            myWindow.close();
        }
    </script>

    <script type="text/javascript">
        $(function() {
            $('.datetimepicker').datetimepicker();
        });
    </script>
    <script>
        $(".editTitle").click(function() {
            $(this).hide();
            $(this).next().addClass('show');
        });

        $(".closeBtn").click(function() {
            $(this).parent('.inputWrap').removeClass('show');
            $('.editTitle').show();
        });
    </script>

    <script>
        $(".wraps").click(function() {
            $(this).find('.wraps-inner').addClass('open');
        });
    </script>

    <script>
        $(function() {
            $("#GFG").sortable({
                items: 'tr:not(tr:first-child)',
                dropOnEmpty: false,
                start: function(G, ui) {
                    ui.item.addClass("select");
                },
                stop: function(G, ui) {
                    ui.item.removeClass("select");
                    $(this).find("tr").each(function(GFG) {
                        if (GFG > 0) {
                            $(this).find("td").eq(2).html(GFG);
                        }
                    });
                }
            });
        });
    </script>
@endsection
