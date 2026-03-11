@section('title', 'Process Payment')
@extends('commons.email')
@section('content')

    <h1 style="color: #4b49ac">Process Serving Proof of Service of - #{{ $orderid }}</h1>
    <p>Your Proof of Service for your Process Serving order is ready for viewing, downloading or printing.</p>
    
    <a target="_blank" href="{{ $invoicelnk }}">Invoice</a>
    <a target="_blank" href="{{ $scproof }}">Proof of Service</a>

@endsection
