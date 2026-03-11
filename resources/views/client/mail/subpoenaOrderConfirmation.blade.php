@section('title', 'Order')
@extends('commons.email')
@section('content')
    <h2 style="color: #324ab1">Subpoena Domestication (Filing and Service of Process) Order Confirmation</h2>
    <h3>This confirms Countrywide Process has received your Subpoena Domestication order to file the following document(s):</h3>

    {{ $subpoenaTypeStr }}

    <p>
        Your document(s) were received and placed in queue for {{ $filingType }} submission to:
        {{ $order['subpoena_court']['courthouse_name'] }}
        {{ $order['subpoena_court']['address'] . ', ' . $order['subpoena_court']['city'] . ', ' . $order['subpoena_court']['state'] . ', ' . $order['subpoena_court']['zip_code']  }}
    </p>

    <p>
        Once your Filing order has been submitted and reviewed you will receive a status update with details stating if your documents were Accepted or Rejected by the Clerk, followed by your conformed or received copy(s) or else rejection notice.
    </p>

    <p>
        This confirms Countrywide Process has received your Process Serving order to Serve the following entities(s):
    </p>

    {{ $serveeStr }}

    <p>
        As soon as your Process Serving order(s) have been attempted you will receive a daily or weekly status update based on the service level you selected. Status update to include details stating if your party(s) were served or not, followed by your Proof of Service or Declaration.
    </p>

    <p>Order(s): <strong>{{ $orderNumStr }}</strong></p>
    <p>Billing Code: <strong>{{ $order['b_code'] }}</strong></p>

@endsection