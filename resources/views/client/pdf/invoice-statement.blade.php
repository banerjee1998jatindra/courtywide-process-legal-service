<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Country Wide</title>
    <link rel="icon" href="{{ url('/images/countrywideprocess_logo.png') }}" type="image/x-icon">
    <style>
        @media print {
            body,
            html {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>

<body>
    <h4 class="top_heading"
        style="color: #4B49AC;margin-bottom: 10px;display: flex;align-items: center;justify-content: space-between;"><img
            style="width:50%;max-width:250px;height:auto;" src="{{ url('/images/countrywideprocess_logo.png') }}"></h4>
    <h4 class="mdl_heading"
        style="font-weight:normal;margin-bottom:0;display:flex;justify-content:space-between;align-items:center;">
        <p class="top_cont" style="margin-top: 0;display:grid;font-size:22px;width:50%;margin-bottom:0;">
            <strong>To:</strong>
            <span>{{ $user->name }}</span><br>
            @if (!empty($user->adminInfo))
                <span>{{ $user->adminInfo->address }}</span>,
                <span>{{ $user->adminInfo->billing_state }}</span><br>
                <span>{{ $user->adminInfo->billing_city }}</span>,
                <span>{{ $user->adminInfo->zip }}</span>                
            @endif
        </p>
        <p style="width:50%;float:right;padding:0;margin-top:-80px;">
        <span style="width:100%;float:right;margin:0;text-align:right;font-size:24px;color:#000;"><strong>Statement ID: {{ $statementBatchId }}</strong></span>
        <p style="text-align:right;font-size:22px;">
            <span>{{$from_date}} - {{$to_date}}</span>
        </p>
        </p>
    </h4>
    <table class="cust_tbl1" style="width: 100%;border-collapse: collapse;">
        <tbody>
            <tr style="background-color:#61a5fa;">
                <th style="align: top;text-align:left;padding:12px;color:#fff;" colspan="2"><span>Date</span></th>
                <th style="text-align:left;padding:12px;color:#fff;" colspan="3"><span>Activity</span></th>
                <th style="text-align:left;padding:12px;color:#fff;"><span>Amount</span></th>
                <th style="text-align:left;padding:12px;color:#fff;"><span>Balance</span></th>
            </tr>
            @php
                $balance = 0.00;
            @endphp
            @foreach ($orders as $order)
            @php
                $balance +=  $order->amount;
                $balance = number_format($balance, 2, '.', '');   
            @endphp
            <tr>
                    <td style="text-align:left;padding:12px;color:#000;vertical-align: top;" colspan="2"><span>{{$order->post_date}}</span></td>
                    <td style="text-align:left;padding:12px;color:#000;vertical-align: top;" colspan="3"><span>Invoice#: {{$order->invoice_id}}
                        @if( $order->order->order_type != \App\Models\order::TYPE_ERECORDING_FORM )
                            BILING CODE: {{$order->order->b_code}} CASE #: {{$order->order->case->case_no}} CASE NAME: {{$order->order->case->case_title}} 
                        @endif
                    </span></td>
                    <td style="text-align:left;padding:12px;color:#000;vertical-align: top;"><span>{{$order->amount}}</span></td>
                    <td style="text-align:left;padding:12px;color:#000;vertical-align: top;"><span>{{$balance}}</span></td>
            </tr>     
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color:#61a5fa;">
                <th style="text-align:left;padding:12px;color:#fff;"><span>Current Due</span></th>
                <th style="text-align:left;padding:12px;color:#fff;"><span>1-30 Days Past Due</span></th>
                <th style="text-align:left;padding:12px;color:#fff;"><span>31-60 Days Past Due</span></th>
                <th style="text-align:left;padding:12px;color:#fff;"><span>61-90 Days Past Due</span></th>
                <th style="text-align:left;padding:12px;color:#fff;"><span>90+ Days Past Due</span></th>
                <th style="text-align:left;padding:12px;color:#fff;" colspan="2"><span>Amount Due</span></th>
            </tr>
            <tr>
                <td style="text-align:left;padding:12px;color:#000;"><span>{{ $totalUnpaidAmount }} </span></td>
                <td style="text-align:left;padding:12px;color:#000;"><span>{{ $dateWiseUnpaidSums['one_plus'] }}</span></td>
                <td style="text-align:left;padding:12px;color:#000;"><span>{{ $dateWiseUnpaidSums['thirty_plus'] }}</span></td>
                <td style="text-align:left;padding:12px;color:#000;"><span>{{ $dateWiseUnpaidSums['sixty_plus'] }}</span></td>
                <td style="text-align:left;padding:12px;color:#000;"><span>{{ $dateWiseUnpaidSums['ninety_plus'] }}</span></td>
                <td style="text-align:left;padding:12px;color:#000;" colspan="2"><span>Total: ${{$balance}}</span></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
