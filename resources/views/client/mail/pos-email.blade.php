
@section('title', 'Welcome to Countrywide Process')
@extends('commons.email')
@section('content')

    <h1 style="color: #4b49ac">Process Serving {{ $data['email_subject'] }}</h1>
    <h4>Your order was completed and the {{ $data['email_subject'] }} for your Process Serving order is ready for viewing, downloading or printing.</h4>
    <p>Please click the following link <a href="{{ $data['service_link'] }}"><strong>{{ $data['email_subject'] }}</strong></a> to retrieve your documents</p>
    <p>If you have any questions, please contact Countrywide Process, LLC Office at 888-962-9696, <a href="mailto:cwprocess@gmail.com"><strong>cwprocess@gmail.com</strong></a> or you can log in and manage your cases and orders at https://app.countrywideprocess.com</p>
        Thank you for using Countrywide Process.
    <p>Order(s): {{ $data['order_number'] }}</p>
    <p>Billing Code: {{ $data['b_code'] }}</p>
    <p>Internal File / Matter /  Reference Number: {{ $data['internal_reference_number'] }}</p>

@endsection
