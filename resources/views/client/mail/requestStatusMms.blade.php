@section('title', 'Request Status Email')
@extends('commons.mms')
@section('content')
Hi, {{ $jobInfo->server->name }}

{{ $statusInfo->name }}

{{ $message_to_vendor }}
@endsection