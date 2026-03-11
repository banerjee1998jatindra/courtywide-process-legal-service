@section('title', 'Order Details')
@extends('commons.email')
@section('content')
    <h2>Order accepted</h2>
    <p>Dear Admin,</p>
    <p>We are pleased to inform you that your order has been successfully accepted by the server. Here are the details of your order:</p>
    <ul>
        <li><strong>Order ID:</strong> #{{$orderid}}</li>
    </ul>
@endsection
