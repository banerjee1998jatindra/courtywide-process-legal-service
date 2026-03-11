@section('title', 'Process Payment')
@extends('commons.email')
@section('content')
    <h1 style="color: #4b49ac">Process Serving Proof of Service of - #{{ $orderid }}</h1>
    <p>{{$mailNotificationText}}</p>

 
@endsection
