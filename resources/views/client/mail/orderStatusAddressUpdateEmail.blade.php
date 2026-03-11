@section('title', 'Process Payment')
@extends('commons.email')
@section('content')
    <h1 style="color: #4b49ac">Process Serving Proof of Service of - #{{ $orderid }}</h1>
    <p>Your job status update changed successfully. Here is your information as follows <br> Name: {{ $name }}, {{ $b_id }} <br> {{ $firm_name }} <br>Address: {{ $address }}<br>City: {{ $city }}<br>State: {{ $state }}<br>Zip Code: {{ $zip_code }}<br></p>
    </p>

 
@endsection
