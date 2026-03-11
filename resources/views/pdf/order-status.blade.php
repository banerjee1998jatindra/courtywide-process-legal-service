@section('title', 'Order Status')
@extends('commons.pdf')
@section('content')

    <h4 class="top_heading" style="color: #4B49AC;margin-bottom: 10px;"><span
            style="width: 50%;float:left;">{{ $order->servee->p_t_serve }}</span><span style="width: 50%;float:right;">Agent:
            {{ $order->order->user->name }},
            {{ $order->order->user->phone }}</span></h4>
    <p class="top_cont" style="margin-top: 0;">
        {{ $order->order->case->case_no . ' - ' . $order->order->case->case_title }} (Billing<br> Code:
        {{ $order->order->b_code }})</p>

    <table class="cust_tbl1"
        style="width: 100%;border: 1px solid #ddd;padding: 15px;margin-bottom: 25px;border-collapse: collapse;">
        <tr>
            <th style="width: 100%;text-align: left;padding: 12px;border: 1px solid #ddd;"><span>Order#:</span></th>
            <td style="width: 100%;border: 1px solid #ddd;padding: 12px;"><span>{{ $order->order_number }}</span></td>
            <th style="width: 100%;text-align: left;padding: 12px;border: 1px solid #ddd;"><span>CASE NAME:</span></th>
            <td style="width: 100%;border: 1px solid #ddd;padding: 12px;">
                <span>{{ $order->order->case->case_title }}</span>
            </td>
        </tr>
        <tr>
            <th style="width: 100%;text-align: left;padding: 12px;border: 1px solid #ddd;"><span>Service Level:</span>
            </th>
            <td style="width: 100%;border: 1px solid #ddd;padding: 12px;"><span>{{ $order->attempt_type }}</span></td>
        </tr>
        <tr>
            <th style="width: 100%;text-align: left;padding: 12px;border: 1px solid #ddd;"><span>Status:</span></th>
            <td style="width: 100%;border: 1px solid #ddd;padding: 12px;"><span>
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
            </td>
            <th style="width: 100%;text-align: left;padding: 12px;border: 1px solid #ddd;"><span>Billing Code:</span>
            </th>
            <td style="width: 100%;border: 1px solid #ddd;padding: 12px;"><span>{{ $order->order->b_code }}</span></td>
        </tr>
        <tr>
            <th style="width: 100%;text-align: left;padding: 12px;border: 1px solid #ddd;"><span>Order by:</span></th>
            <td style="width: 100%;border: 1px solid #ddd;padding: 12px;"><span>{{ $order->order->user->name }}</span>
            </td>
            <th style="width: 100%;text-align: left;padding: 12px;border: 1px solid #ddd;"><span>Order Type:</span></th>
            <td style="width: 100%;border: 1px solid #ddd;padding: 12px;">
                <span>{{ Str::title(str_replace('_', ' ', $order->order->order_type)) }}</span>
            </td>
        </tr>
    </table>

    <table class="cust_tbl2" style="width: 100%;padding: 15px;margin-bottom: 25px;border-collapse: collapse;">
        <thead>
            <td style="padding-bottom:20px;"><strong> Fee Summary</strong></td>
        </thead>
        <thead class="thead-light">
            <tr>
                <th style="border: 1px solid #ddd;padding: 8px;text-align: left;">Description</th>
                <th style="border: 1px solid #ddd;padding: 8px;text-align: left;">Amount</th>
                <th style="border: 1px solid #ddd;padding: 8px;text-align: left;">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #ddd;padding: 8px;text-align: left;">Service of Process,
                    {{ $order->attempt_type }}</td>
                <td style="border: 1px solid #ddd;padding: 8px;text-align: left;"></td>
                <td class="text-right" style="border: 1px solid #ddd;padding: 8px;text-align: left;">
                    <strong>${{ number_format($order->amount, 2) }}</strong>
                </td>
            </tr>
            <tr>
                <td style="border: 1px solid #ddd;padding: 8px;text-align: left;">Payment Processing Fee</td>
                <td style="border: 1px solid #ddd;padding: 8px;text-align: left;"></td>
                <td class="text-right" style="border: 1px solid #ddd;padding: 8px;text-align: left;">
                    <strong>$0.00</strong>
                </td>
            </tr>
        </tbody>
        <tfoot class="thead-light">
            <tr>
                <th style="border: 1px solid #ddd;padding: 8px;text-align: left;"><strong>Order Total</strong></th>
                <th style="border: 1px solid #ddd;padding: 8px;text-align: left;"></th>
                <td class="text-right" style="border: 1px solid #ddd;padding: 8px;text-align: left;">
                    <strong>${{ number_format($order->amount, 2) }}</strong>
                </td>
            </tr>
        </tfoot>
    </table>

    <table class="cust_tbl3" style="width: 100%;padding: 15px;margin-bottom: 25px;border-collapse: collapse;">
        <tbody>
            <tr>
                <td style="padding-bottom:20px;">
                    <strong> Payment method</strong>
                </td>
            </tr>
            <tr>
                <td style="width: 10%">
                    <img src="{{ url('/images/payment.png') }}" alt=""
                        style="max-width: 300px; display: inline-block;">
                </td>
                <td style="font-size:16px;width: 90%;padding: 8px;text-align: left;">
                    <strong>{{ $order->order->user->name . '#' . $order->order->user->id }}</strong><br><strong>{{ isset($paymentInfo['nickname']) ? $paymentInfo['nickname'] : '' }}
                        @if ($paymentInfo['method'] == 'bank')
                            ACH
                        @endif
                    </strong><br>
                    x{{ isset($paymentInfo['card_last_four']) ? $paymentInfo['card_last_four'] : '' }}
                    @if (isset($paymentInfo['card_exp']))
                        {{ \Carbon\Carbon::createFromFormat('mY', $paymentInfo['card_exp'])->format('m/Y') }}
                    @endif
                </td>
            </tr>
        </tbody>

    </table>

    <table class="cust_tbl4" style="width: 100%;padding: 15px;margin-bottom: 25px;border-collapse: collapse;">
        <thead class="thead-light">
            <tr>
                <td style="padding: 10px;text-align: left;"><strong>Status Updates</strong></td>
            </tr>
        <tbody>
            <tr>
                <th style="padding: 10px;text-align: left;background-color: #e9ecef;border-right:1px solid #ddd;">
                    Date/Time</th>
                <th style="padding: 10px;text-align: left;background-color: #e9ecef;">Status</th>
            </tr>
        </tbody>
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
