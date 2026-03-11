@section('title', 'Request Status Email')
@extends('commons.email_mms')
@section('content')
    <p>Hi, {{ $jobInfo->server->name }}</p>
    <p>{{ $statusInfo->name }}</p>
    <p>{{ $message_to_vendor }}</p>
@endsection