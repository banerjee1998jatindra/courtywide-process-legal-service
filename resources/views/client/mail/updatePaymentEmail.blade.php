@section('title', 'Process Payment')
@extends('commons.email')
@section('content')

    <h1 style="color: #4b49ac">Update Payment Details</h1>
    <p>{{ $billing['billing_address'] }}
    </p>

    <p>{{ $billing['billing_state'] }}
    </p>
    <p>{{ $billing['billing_city'] }}
    </p>
    <p>{{ $billing['billing_zip'] }}
    </p>
@endsection
