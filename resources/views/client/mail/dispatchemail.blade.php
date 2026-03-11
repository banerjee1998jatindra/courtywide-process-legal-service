@section('title', 'Order Details')
@extends('commons.email')
@section('content')
    <h2 style="color: #4b49ac">{{ ucwords(str_replace(' Service', '',$jobInfo->attempt_type)) . ' ' . ucwords(str_replace('_', ' ', $jobInfo->order->order_type)) . ' Order' }}</h2>
    <p>This confirms Countrywide Process has assigned you the following Process Serving order to deliver the following document(s):</p>
    <h3 style="color: #201d1d">{{ $str }}</h3>
    <p>As soon as this Process Serving order has been attempted or served you will send a status update based on the service details stating if your party(s) listed below were served or not.</p>

    @foreach ( $serve as $row )
        <p>For: <strong>{{ $row->p_t_serve . ", " . $row->role }}</strong></p>
        @php
            $addresses = json_decode($row->address);
        @endphp
        <p>At: <strong>{{ implode(", ", $addresses) }}</strong></p>
        <p>Level: <strong>{{ ucwords(str_replace(' Service', '', $jobInfo->attempt_type)) }}</strong></p>
        <br>
    @endforeach

    <p>Should you have any questions, please contact us or log in and manage your cases and orders at <a href="{{ url('/') }}">{{ url('/') }}</a></p>
    <p>Thank you in advance for your timey updates... Countrywide Process.</p>

    <p>Order(s): <strong style="color: #201d1d">{{ $orderid }}</strong></p>
    <p>Billing Code: <strong style="color: #201d1d">{{ !empty($jobInfo->order->b_code) ? $jobInfo->order->b_code : 'N/A' }}</strong></p>
    <p>Internal Reference Number: <strong style="color: #201d1d">{{ !empty($jobInfo->order->internal_reference_number) ? $jobInfo->order->internal_reference_number : 'N/A' }}</strong></p>

    {{-- **************pdf link generation********* --}}
    @if(!empty($service_copy_link))
        <p>
            <a href="{{ $service_copy_link }}" target="_blank" style="color: #4b49ac; font-weight: bold;">
                Click here to view the service copy
            </a>
        </p>
    @endif
@endsection
