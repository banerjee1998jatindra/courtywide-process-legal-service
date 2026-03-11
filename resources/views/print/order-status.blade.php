@section('title', 'Order Status')
@extends('commons.print')
@section('content')

    <h4 class="top_heading"><span>{{ $order->servee->p_t_serve }}</span><span>Agent: {{ $order->order->user->name }},
            {{ $order->order->user->phone }}</span></h4>
    <p class="top_cont">{{ $order->order->case->case_no . ' - ' . $order->order->case->case_title }} (Billing<br> Code:
        {{ $order->order->b_code }})</p>

    <table class="cust_tbl1">
        <tr>
            <th>
                <p>Order#:</p>
                <span>{{ $order->order_number }}</span>
            </th>
            <th>
                <p>Service Level:</p>
                <span>{{ $order->attempt_type }}</span>
            </th>
            <th>
                <p>Status:</p>
                <span>
                    @if(session('admin_role') == \App\Models\admin::ROLE_OWNER_ADMIN || session('admin_role') == \App\Models\admin::ROLE_STAFF)
                        @if($order->status==\App\Models\OrderJobsStatus::STATUS_INCOMING)
                            {{ ucfirst(\App\Models\OrderJobsStatus::STATUS_SUBMITTED) }}
                        @else
                            {{ ucfirst($order->status) }}
                        @endif
                    @else
                        {{ ucfirst($order->status) }}
                    @endif
                </span>
            </th>
            <th>
                <p>Order by:</p>
                <span>{{ $order->order->user->name }}</span>
            </th>
            <th>
                <p>Order Type:</p>
                <span>{{ Str::title(str_replace('_', ' ', $order->order->order_type)) }}</span>
            </th>
        </tr>
        <tr>
            <th>
                <p>CASE NAME:</p>
                <span>{{ $order->order->case->case_title }}</span>
            </th>
            <th>
                <p>Client billing:</p>
                <span>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium</span>
            </th>
            <th>
                <p>Billing Code:</p>
                <span>{{ $order->order->b_code }}</span>
            </th>
        </tr>
    </table>

    <table class="cust_tbl2">
        <thead>
            <td><strong> Fee Summary</strong></td>
        </thead>
        <thead class="thead-light">
            <tr>
                <th>Description</th>
                <th>Amount</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Service of Process, {{ $order->attempt_type }}</td>
                <td></td>
                <td class="text-right">
                    <strong>${{ number_format($order->amount, 2) }}</strong>
                </td>
            </tr>
            <tr>
                <td>Payment Processing Fee</td>
                <td></td>
                <td class="text-right"><strong>$0.00</strong></td>
            </tr>
        </tbody>
        <tfoot class="thead-light">
            <tr>
                <th><strong>Order Total</strong></th>
                <th></th>
                <td class="text-right">
                    <strong>${{ number_format($order->amount, 2) }}</strong>
                </td>
            </tr>
        </tfoot>
    </table>

    <table class="cust_tbl3">
        <thead>
            <th>Payment method</th>
        </thead>
        <tbody>
            <tr>
                <td><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                        <path fill="#57B657"
                            d="M320 464c8.8 0 16-7.2 16-16V160H256c-17.7 0-32-14.3-32-32V48H64c-8.8 0-16 7.2-16 16V448c0 8.8 7.2 16 16 16H320zM0 64C0 28.7 28.7 0 64 0H229.5c17 0 33.3 6.7 45.3 18.7l90.5 90.5c12 12 18.7 28.3 18.7 45.3V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V64z" />
                    </svg></td>
            </tr>
            <tr>
                <th><span>{{ $order->order->user->name . '#' . $order->order->user->id }}</span></th>
                <th>{{ isset($paymentInfo['nickname']) ? $paymentInfo['nickname'] : '' }}</th>

                @if (isset($paymentInfo['method']) && $paymentInfo['method'] == 'bank')
                    ACH:
                @endif
                <th>x{{ isset($paymentInfo['card_last_four']) ? $paymentInfo['card_last_four'] : '' }}
                    @if (isset($paymentInfo['card_exp']))
                        {{ \Carbon\Carbon::createFromFormat('mY', $paymentInfo['card_exp'])->format('m/Y') }}
                    @endif
                </th>
            </tr>
            </h4>
        </tbody>

    </table>

    <table class="cust_tbl4">
        <thead class="thead-light">
            <tr>
                <td><strong>Status Updates</strong></td>
            </tr>
            <tr>
                <th>Date/Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @if (!empty($order->all_status))
                @foreach ($order->all_status as $key => $status)
                    @php
                        $output = '';
                        $childStatus = isset($status->child_status_name) ? $status->child_status_name : '';

                        $additionalInfo = !empty($status->additional_info) ? ' - ' . $status->additional_info : '';

                        $serveeInfo = !empty($order->servee_info) ? json_decode($order->servee_info) : [];

                        if (!empty($serveeInfo->servee_title) && $status->status->type == 'executed') {
                            $output =
                                '<br> <strong>Title or Relationship</strong>: ' .
                                ($serveeInfo->servee_title ?? 'N/A') .
                                '<br>';

                            $output .=
                                '<strong>Age</strong>: ' .
                                ($serveeInfo->servee_age ?? 'N/A') .
                                '<br>' .
                                '<strong>Race</strong>: ' .
                                ($serveeInfo->servee_race ?? 'N/A') .
                                '<br>' .
                                '<strong>Gender</strong>: ' .
                                ($serveeInfo->servee_gender ?? 'N/A') .
                                '<br>' .
                                '<strong>Height</strong>: ' .
                                ($serveeInfo->servee_height ?? 'N/A');

                            $output .=
                                '<br>' .
                                '<strong>Weight</strong>: ' .
                                ($serveeInfo->servee_weight ?? 'N/A') .
                                '<br>' .
                                '<strong>Hair</strong>: ' .
                                ($serveeInfo->servee_hair ?? 'N/A') .
                                '<br>' .
                                '<strong>Other Info</strong>: ' .
                                ($serveeInfo->servee_other ?? 'N/A') .
                                '<br>';
                        } elseif (!empty($serveeInfo->servee_mailing_date)) {
                            $output =
                                '<br> <strong>Mailing Date</strong>: ' .
                                ($serveeInfo->servee_mailing_date ?? 'N/A') .
                                '<br>' .
                                '<strong>Mailed From City</strong>: ' .
                                ($serveeInfo->servee_mailing_city ?? 'N/A') .
                                '<br>' .
                                '<strong>Other Info</strong>: ' .
                                ($serveeInfo->servee_other ?? 'N/A') .
                                '<br>';
                        }
                    @endphp
                    <tr>
                        <td>{{ $status->date . ' ' . $status->time }}
                        </td>
                        <td>
                            {!! $status->status->name . $additionalInfo . '<br>' . $childStatus !!}
                            <br>
                            @if ($status->status->type == 'executed')
                                {!! $output !!}
                            @endif
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>

    </table>

@endsection
