@section('title', 'Order Summary')
@extends('commons.print')
@section('content')

    <h4 class="top_heading"><span>{{ $order->servee->p_t_serve }}</span><span>Agent: {{ $order->order->user->name }},
            {{ $order->order->user->phone }}</span></h4>
    <p class="top_cont">{{ $order->order->case->case_no . ' - ' . $order->order->case->case_title }} (Billing<br> Code:
        {{ $order->order->b_code }})</p>

    <table class="cust_summary">
        <thead>
            <td><strong> Fee Summary</strong></td>
        </thead>
        <thead>
            <th>Order:#{{ $order->order_number }}</th>
        </thead>

        <tbody class="main_tb">
            <tr>
                <td><strong>Order Info</strong></td>
                <td>
                    <p>{{ Str::of($order->order->order_type)->replace('_', ' ')->title() .': ' .$order->order->case->case_title }}
                    </p>
                    <p>Service of Process,
                        {{ $order->attempt_type . ', ' . $order->address . ', ' . $order->zip_code }}
                    </p>
                </td>
            </tr>
            <tr>
                <td><strong>Case Info</strong></td>
                <td>
                    <p>Case Number: {{ $order->order->case->case_no }}</p>
                    <p>Case Title: {{ $order->order->case->case_title }}</p>
                    <p>Jurisdiction: {{ $jurisdictionName }}</p>
                </td>
            </tr>
            <tr>
                <td><strong>Case Participants</strong></td>
                <td style="padding: 0">
                    <table class="table no_border" style="border: none">
                        <tbody>
                            <tr>
                                <td>
                                    @foreach ($order->order->parties as $key => $val)
                                        <p>{{ $val->name }}</p>
                                    @endforeach
                                </td>
                                <td>
                                    <p>Client: {{ $order->order->user->name }}</p>
                                    <p>Billing Code: {{ $order->order->b_code }}
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td><strong>Document</strong></td>
                <td>
                    <p>
                        @foreach ($order->order->documents as $key => $doc)
                            {{ $key ? ', ' . $doc->d_title : $doc->d_title }}
                        @endforeach
                    </p>
                </td>
            </tr>
            <tr>
                <td><strong>Serve Info</strong></td>
                <td>
                    <p><strong>Party/Address to Serve:</strong></p>
                    <p>{{ $order->servee->p_t_serve . ', ' . $order->servee->role }}</p>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Business Name</th>
                                <th>Type</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>State</th>
                                <th>Zipcode</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>&nbsp;</td>
                                <td>
                                    {{ !empty(json_decode($order->servee->type, true)[0]) ? json_decode($order->servee->type, true)[0] : 'N/A' }}
                                </td>
                                <td>{{ $order->address }}</td>
                                <td>{{ $order->city }}</td>
                                <td>{{ $order->state }}</td>
                                <td>{{ $order->zip_code }}</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td><strong>Notifications</strong></td>
                <td>
                    <p>N/A</p>
                </td>
            </tr>
            <tr>
                <td><strong>Order Details</strong></td>
                <td>
                    <p class="boxBody">
                        <span><strong>On Demand:</strong> {{ $order->attempt_type == \App\Models\OrderJobsStatus::ORDER_TYPE_ON_DEMAND ? 'Yes' : 'No' }}</span>
                        <span><strong>On Hold:</strong> No</span>
                        <span><strong>Notify:</strong> N/A</span>
                        <span><strong>Secial Instructions:</strong>
                            {{ $order->instructions }}</span>
                    </p>
                </td>
            </tr>
        </tbody>
    </table>

@endsection
