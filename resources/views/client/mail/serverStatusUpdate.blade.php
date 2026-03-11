@section('title', 'Server Status Update')
@extends('commons.email')
@section('content')
    <h2 style="color: #324ab1">Process Serving Order Attempted By {{ $serverData ? $serverData->name :'' }}</h2>
    <h3>Process Serving Order attempted for the following document(s)</h3>
    <p>{{$docStr}}</p>

    <p>
        <strong>PARTY TO SERVE: </strong> {{ $jobData->p_t_serve }}
    </p>
    <p>
        <strong>{{ json_decode($jobData->address, true)[0] }}</strong>
    </p>
    <p>
        <strong>DATE: {{ date('m-d-Y', strtotime($date)) }}</strong>
    </p>
    <p>
        <strong>TIME: {{ $time }}</strong>
    </p>
    <p>
        <strong>{{ $statusData['name'] . ', ' . ($childStatusData ? $childStatusData['name'] : '') }}</strong>
    </p>
    <p>
        Should you have any questions, please contact our Countrywide Process, LLC Office at {{ env('ADMIN_PHONE') }}, {{ env('ADMIN_ORDER_EMAIL_CWP') }} or you can log in and manage your cases and orders at https://countrywideprocess.com
    </p>

        <p>Thank you for using Countrywide Process.</p>
        <p>Order(s): {{ $orderNumbers }}</p>
        <p>Billing Code: {{ $orderData->b_code }}</p>


@endsection