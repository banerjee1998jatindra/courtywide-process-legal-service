@section('title', 'Server Status Executed')
@extends('commons.email')
@section('content')
    <h2 style="color: #324ab1">Process Serving Order Executed By {{ $serverData? $serverData->first_name . ' ' . $serverData->last_name : '' }}</h2>
    <p>{{ $serverData ? $serverData->registration_county . ' County Reg. #' . $serverData->registration_no : '' }}</p>
    <h3>Process Serving Order completed by serving the following document(s)</h3>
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
        <strong>{{ $statusData['name'] . ' '. $statusData['additional_info_placeholder'] .' ' . $data['status_additional_info'] }}</strong>
    </p>
    @if ( !empty($serverInfo) )
        <p>
            {!! $serverInfo !!}
        </p>
    @endif
    <p>
        An email with a link to your executed document will be sent to you no later than <strong>3 business days</strong>.
    </p>
    <p>
        Should you have any questions, please contact our Countrywide Process, LLC Office at {{ env('ADMIN_PHONE') }}, {{ env('ADMIN_ORDER_EMAIL_CWP') }} or you can log in and manage your cases and orders at https://countrywideprocess.com
    </p>

        <p>Thank you for using Countrywide Process.</p>
        <p>Order(s): {{ $orderNumbers }}</p>
        <p>Billing Code: {{ $orderData->b_code }}</p>


@endsection