@section('title', 'Order')
@extends('commons.email')
@section('content')

    <h1 style="color: #4b49ac">County Recorders Rejection Notice</h1>
    <p>Your Rejection Notice for your County Recorders order is ready for viewing, downloading or printing.</p>
    <p>To retrieve your documents, please click the following link: {{ $allReasonsString }}</p>

@endsection