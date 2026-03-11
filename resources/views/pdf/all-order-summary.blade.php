@section('title', 'Order Summary')
@extends('commons.pdf')
@section('content')

    <h4 class="top_heading" style="color: #4B49AC;margin-bottom: 10px;"><span>{{ $job->servee->p_t_serve }}</span><span
            style="float: right;">Agent: {{ $order->user->name }},
            {{ $order->user->phone }}</span></h4>
    <p class="top_cont" style="width: 50% !important;margin-top: 0;">
        {{ $order->case->case_no . ' - ' . $order->case->case_title }} (Billing<br> Code:
        {{ $order->b_code }})</p>

    <table class="cust_summary" style="width: 100%;padding: 15px;margin-bottom: 25px;border-collapse: collapse;">
        <thead>
            <td style="padding-bottom:15px;"><strong> Fee Summary</strong></td>
        </thead>
        <thead>
            <td class="mrn_tp"
                style="padding-bottom: 50px; text-align: left;padding: 12px 0;color: #4B49AC !important;font-weight: 600;">
                Order:#{{ $job->order_number }}</td>
        </thead>

        <tbody class="main_tb" style="padding: 20px;margin-top: 50px;">
            <tr style="border: 1px solid #ddd;">
                <td
                    style="border-right: 1px solid #ddd;width: 20%;padding: 10px;font-weight: bold;font-size: 15px;color: #4B49AC;">
                    <strong>Order Info</strong></td>
                <td class="brdr_lft" style="padding: 10px;">
                    <p>{{ Str::of($order->order_type)->replace('_', ' ')->title() .': ' .$order->case->case_title }}
                    </p>
                    <p>Service of Process,
                        {{ $job->attempt_type . ', ' . $job->address . ', ' . $job->zip_code }}
                    </p>
                </td>
            </tr>
            <tr style="border: 1px solid #ddd;">
                <td
                    style="border-right: 1px solid #ddd;width: 20%;padding: 10px;font-weight: bold;font-size: 15px;color: #4B49AC;">
                    <strong>Case Info</strong></td>
                <td class="brdr_lft" style="padding: 10px;">
                    <p>Case Number: {{ $order->case->case_no }}</p>
                    <p>Case Title: {{ $order->case->case_title }}</p>
                    <p>Jurisdiction: {{ $jurisdictionName }}</p>
                </td>
            </tr>
            <tr class="case_princ" style="border: 1px solid #ddd;">
                <td
                    style="border-right: 1px solid #ddd;width: 20%;padding: 10px;font-weight: bold;font-size: 15px;color: #4B49AC;">
                    <strong>Case Participants</strong></td>
                <td class="brdr_lft" style="padding: 10px">
                    <table class="table no_border" style="border: none">
                        <tbody>
                            <tr>
                                <td>
                                    @foreach ($order->parties as $key => $val)
                                        <p>{{ $val->name }}</p>
                                    @endforeach
                                </td>
                                <td>
                                    <p>Client: {{ $order->user->name }}</p>
                                    <p>Billing Code: {{ $order->b_code }}
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr style="border: 1px solid #ddd;">
                <td
                    style="border-right: 1px solid #ddd;width: 20%;padding: 10px;font-weight: bold;font-size: 15px;color: #4B49AC;">
                    <strong>Document</strong></td>
                <td class="brdr_lft" style="padding: 10px;">
                    <p>
                        @foreach ($order->documents as $key => $doc)
                            {{ $key ? ', ' . $doc->d_title : $doc->d_title }}
                        @endforeach
                    </p>
                </td>
            </tr>
            <tr class="serve_info" style="border: 1px solid #ddd;">
                <td
                    style="border-right: 1px solid #ddd;width: 20%;padding: 10px;font-weight: bold;font-size: 15px;color: #4B49AC;">
                    <strong>Serve Info</strong></td>
                <td class="brdr_lft" style="padding: 10px;">
                    <p><strong>Party/Address to Serve:</strong></p>
                    <p>{{ $job->servee->p_t_serve . ', ' . $job->servee->role }}</p>
                    <table class="table table-bordered" style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr style="border:1px solid #ddd;">
                                <th style="border:1px solid #ddd;padding:10px;">Business Name</th>
                                <th style="border:1px solid #ddd;padding:10px;">Type</th>
                                <th style="border:1px solid #ddd;padding:10px;">Address</th>
                                <th style="border:1px solid #ddd;padding:10px;">City</th>
                                <th style="border:1px solid #ddd;padding:10px;">State</th>
                                <th>Zipcode</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="border:1px solid #ddd;padding:10px;">&nbsp;</td>
                                <td class="brdr_lft" style="border:1px solid #ddd;padding:10px;">
                                    {{ !empty(json_decode($job->servee->type, true)[0]) ? json_decode($job->servee->type, true)[0] : 'N/A' }}
                                </td>
                                <td class="brdr_lft" style="border:1px solid #ddd;padding:10px;">{{ $job->address }}</td>
                                <td class="brdr_lft" style="border:1px solid #ddd;padding:10px;">{{ $job->city }}</td>
                                <td class="brdr_lft" style="border:1px solid #ddd;padding:10px;">{{ $job->state }}</td>
                                <td class="brdr_lft" style="border:1px solid #ddd;padding:10px;">{{ $job->zip_code }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr style="border: 1px solid #ddd;">
                <td
                    style="border-right: 1px solid #ddd;width: 20%;padding: 10px;font-weight: bold;font-size: 15px;color: #4B49AC;">
                    <strong>Notifications</strong></td>
                <td class="brdr_lft" style="padding: 10px;">
                    <p>N/A</p>
                </td>
            </tr>
            <tr class="order_info" style="border: 1px solid #ddd;">
                <td
                    style="border-right: 1px solid #ddd;width: 20%;padding: 10px;font-weight: bold;font-size: 15px;color: #4B49AC;">
                    <strong>Order Info</strong></td>
                <td class="brdr_lft" style="padding: 10px;">
                    <p class="boxBody">
                        <span style="display: block;margin-bottom: 10px;"><strong>On Demand:</strong> No</span>
                        <span style="display: block;margin-bottom: 10px;"><strong>On Hold:</strong> No</span>
                        <span style="display: block;margin-bottom: 10px;"><strong>Notify:</strong> N/A</span>
                        <span style="display: block;margin-bottom: 10px;"><strong>Secial Instructions:</strong>
                            {{ $job->instructions }}</span>
                    </p>
                </td>
            </tr>
        </tbody>
    </table>

@endsection
