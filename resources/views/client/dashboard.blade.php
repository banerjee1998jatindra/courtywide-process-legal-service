@section('meta_desc', 'Process Serving')
@section('title', 'Process Serving')
@extends('commons.main')
@section('styles')
    <style>
        .circle {
            display: inline-block;
            width: 40px;
            /* Adjust the size as needed */
            height: 40px;
            /* Adjust the size as needed */
            line-height: 40px;
            /* Match this to the height to center text vertically */
            border-radius: 50%;
            color: #fff !important;
            /* Adjust the background color as needed */
            text-align: center;
            font-size: 20px;
            /* Adjust the font size as needed */
        }

        .card .card-body.cardmxy {
            padding: 0.65rem;
            border-radius: 0px !important;
        }

        .card {
            border-radius: 10px !important;
        }

        .dashboard_page .cardmxy {
            justify-content: space-between;
        }

        .card .card-body .rightprt {
            display: flex;
            align-items: center;
        }

        .card .card-body .rightprt img {
            width: 40px;
            height: auto;
        }

        .card .card-body .rightprt h2 {
            margin-right: 8px;
            margin-bottom: 0;
        }

        .card .card-body .rightprt .icon-background {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            padding: 5px;
            display: flex;
        }
    </style>
@endsection
@section('content')
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin">
                <div class="row">
                    <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                        <h3 class="font-weight-bold">Welcome {{ session('admin_name') }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                <div class="card card-ble">
                    <a href="{{ url('/draft-order') }}">
                        <div class="card-body cardmxy">
                            <div class="leftprt">
                                <h3 class="mb-2 text-white">Draft </h3>
                            </div>
                            <div class="rightprt">
                                <h2>
                                    <strong class="circle text-primary">{{ count($draftOrders) }}</strong>
                                </h2>
                                <div class="icon-background">
                                    <img src="{{ asset('images/icons/violet/draft.png') }}">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                <div class="card card-ble">
                    <a href="{{ url('/order') }}">
                        <div class="card-body cardmxy">
                            <div class="leftprt">
                                <h3 class="mb-2 text-white">{{$incomingTitle}} </h3>
                            </div>
                            <div class="rightprt">
                                <h2><strong class="circle text-primary">{{ count($allOrders['incoming']) }}</strong> </h2>
                                <div class="icon-background">
                                    <img src="{{ asset('images/icons/violet/incoming.png') }}">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                <div class="card card-ble">
                    <a href="{{ url('/pending-order') }}">
                        <div class="card-body cardmxy">
                            <div class="leftprt">
                                <h3 class="mb-2 text-white">Pending </h3>
                            </div>
                            <div class="rightprt">
                                <h2><strong class="circle text-primary">{{ count($allOrders['pending']) }}</strong> </h2>
                                <div class="icon-background">
                                    <img src="{{ asset('images/icons/violet/pending.png') }}">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @switch(session('admin_role'))
            @case(\App\Models\admin::ROLE_SUPER_ADMIN)
            @case(\App\Models\admin::ROLE_ATTORNEY_ADMIN)
            @case(\App\Models\admin::ROLE_STAFF_ADMIN)
            @case(\App\Models\admin::ROLE_ATTORNEY_STAFF_MEMBER)
            @case(\App\Models\admin::ROLE_STAFF_MEMBER)
            <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                <div class="card card-ble">
                    <a href="{{ url('/executed-order') }}">
                        <div class="card-body cardmxy">
                            <div class="leftprt">
                                <h3 class="mb-2 text-white">On-Hold </h3>
                            </div>
                            <div class="rightprt">
                                <h2><strong class="circle text-primary">{{ count($allOrders['executed']) }}</strong>
                                </h2>
                                <div class="icon-background">
                                    <img src="{{ asset('images/icons/violet/onhold.png') }}">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                <div class="card card-ble">
                    <a href="{{ url('/executed-order') }}">
                        <div class="card-body cardmxy">
                            <div class="leftprt">
                                <h3 class="mb-2 text-white">Executed </h3>
                            </div>
                            <div class="rightprt">
                                <h2><strong class="circle text-primary">{{ count($allOrders['executed']) }}</strong>
                                </h2>
                                <div class="icon-background">
                                    <img src="{{ asset('images/icons/violet/executed.png') }}">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @break
            @endswitch
            <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                <div class="card card-ble">
                    <a href="{{ url('/close-order') }}">
                        <div class="card-body cardmxy">
                            <div class="leftprt">
                                <h3 class="mb-2 text-white">Closed </h3>
                            </div>
                            <div class="rightprt">
                                <div class="icon-background">
                                    <img src="{{ asset('images/icons/violet/close.png') }}">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                <div class="card card-ble">
                    <a href="{{ url('/cases') }}">
                        <div class="card-body cardmxy">
                            <div class="leftprt">
                                <h3 class="mb-2 text-white">Cases </h3>
                            </div>
                            <div class="rightprt">
                                <div class="icon-background">
                                    <img src="{{ asset('images/icons/violet/cases.png') }}">
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-md-3 mb-lg-3 stretch-card transparent">
                <div class="card">
                    <div class="dropdown" id="wrap-dashboard">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <h3>Place Order</h3>
                            <span class="icon-background">
                                <img src="{{ asset('images/icons/violet/placeorder.png') }}">
                            </span> 
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" href="{{ url('place-order') }}">Process Serving</a>
                            <a class="dropdown-item" href="{{ url('subpoena-order') }}">Subpoena Domestication</a>
                            <a class="dropdown-item" href="{{ url('e-recording-order') }}">E-Recording</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card cardxyt mt-5">
                    <div class="card-body">
                        <div class="d-flex card_head justify-content-between">
                            <p class="card-title mb-0">Recent Orders</p>
                        </div>
                        <div class="table-responsive shadow-main p-3">
                            <table class="table table-bordered common-datatable">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Order Type</th>
                                        <th>Case No</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentOrders as $order)
                                        <tr>
                                            <td>{{ $order->order_number }}</td>
                                            <td>{{ Str::title(str_replace('_', ' ', $order->order->order_type)) }}</td>
                                            <td class="font-weight-bold">
                                                {{ isset($order->order->case) ? $order->order->case->case_no : 'N/A' }}
                                            </td>
                                            <td>
                                                @if(session('admin_role') == \App\Models\admin::ROLE_OWNER_ADMIN || session('admin_role') == \App\Models\admin::ROLE_STAFF)
                                                    @if($order->status==\App\Models\OrderJobsStatus::STATUS_INCOMING)
                                                        {{ ucfirst(\App\Models\OrderJobsStatus::STATUS_SUBMITTED) }}
                                                    @else
                                                        {{ ucfirst($order->status) }}
                                                    @endif
                                                @else
                                                    {{ ucfirst($order->status) }}
                                                @endif
                                            </td>
                                            <td>
                                                @if ($order->order->order_type == \App\Models\order::TYPE_ERECORDING_FORM)
                                                    <a target="_blank" class="btn btn-primary text-white"
                                                        href="{{ route('orderDetailsERecordingView', [$order->order->id]) }}">View
                                                        Details</a>
                                                @else
                                                    <a target="_blank" class="btn btn-primary text-white"
                                                        href="{{ route('orderDetailsView', [$order->job_id, $order->order_id]) }}">View
                                                        Details</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card cardxyt mt-5">
                    <div class="card-body">
                        <div class="d-flex card_head justify-content-between">
                            <p class="card-title mb-0">Draft Orders</p>
                            <p class="card-title mb-0"><a href="{{ url('/draft-order') }}">View Draft Orders</a></p>
                        </div>
                        <div class="table-responsive shadow-main p-3">
                            <table class="table table-bordered dataTable common-datatable">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Order Type</th>
                                        <th>Case No</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($draftOrders as $draftOrder)
                                        <tr>
                                            <td>{{ $draftOrder->order_id }}</td>
                                            <td>{{ Str::title(str_replace('_', ' ', $draftOrder->order_type)) }}</td>
                                            <td class="font-weight-bold">
                                                {{ $draftOrder->case->case_no ?? 'N/A' }}</td>
                                            <td>{{ ucfirst($draftOrder->status) }}</td>
                                            <td>
                                                <a class="btn btn-primary text-white"
                                                    href="{{ route('edit_draft_order', ['id' => $draftOrder->id]) }}">View
                                                    Details</a>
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
@endsection
