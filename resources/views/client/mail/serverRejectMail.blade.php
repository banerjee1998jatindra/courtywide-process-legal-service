@section('title', 'Order Details')
@extends('commons.email')
@section('content')
    <h2>Order rejected</h2>
    <p>Dear Admin,</p>
    <p>I am writing to inform you that order has been rejected by the server. Below are the details of the order:</p>
    <ul>
        <li><strong>Order ID:</strong> #{{$orderid}}</li>
    </ul>
@endsection
