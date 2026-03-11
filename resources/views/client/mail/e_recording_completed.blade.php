@section('title', 'Order')
@extends('commons.email')
@section('content')

    <h1 style="color: #4b49ac">County Recorders Recorded Copy</h1>
    <p>Your Recorded Copy for your County Recorders order is ready for viewing, downloading or printing.</p>
    <p>To retrieve your documents, please click the following link <a target="_blank" href="{{ route('getS3File', [base64_encode($order->id . '_recorded_documents.pdf')]) }}">Recorded Copy</a>.</p>

@endsection