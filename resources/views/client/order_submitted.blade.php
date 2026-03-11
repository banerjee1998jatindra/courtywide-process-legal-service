@php
use App\Helpers\BusinessDayHelper;
use App\Models\order;
@endphp
@extends('commons.main')
@section('content')
<div class="order-submit-container">
    <div class="order-submit-subcontainer">
        <div class="icon">
            <svg xmlns="http://www.w3.org/2000/svg" height="64" width="64" viewBox="0 0 24 24" fill="green">
                <circle cx="12" cy="12" r="10" fill="green" />
                <path d="M9 12.5l2.5 2.5L15 10" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>
        <h1>Order submitted</h1>
        <p>Order ID: <strong>{{$order->order_id}}</strong>, Case No: <strong>{{$order->case->case_no}}</strong></p>
        <p>Attorney: <strong>{{$order->attorney->attorney}}</strong>, Jurisdiction Name: <strong>{{$jurisdictionName}}</strong> </p>
        <p>Order Number: 
            @foreach($order->jobStatus as $index => $row)
               <a target="_blank" href="{{ url('order-details-view', ['jobId' => $row->job_id, 'id' => $row->order_id ]) }}" class="text-decoration-none"> {{$row->order_number}}</a>@if($index < count($order->jobStatus) - 1), @endif
            @endforeach
        </p>
        <div class="contact d-flex justify-content-around mt-4">
            <a href="{{url('place-order')}}" type="button" class="btn btn-primary text-white">Create Order</a>
            <a href="#" type="button" class="btn btn-primary text-white" onclick="downloadPdf({{ $order->id }})">Print</a>
        </div>
    </div>
</div>
@endsection
@section('custom_js')
   <script>
        function downloadPdf(id) {
        var url = '/download-pdf-all-order-summary/' + id;

        $.ajax({
            url: url,
            method: 'GET',
            success: function (response) {
                if (response.status) {
                    response.download_links.forEach(function (link) {
                        window.open(link, '_blank');
                    });
                } else {
                    alert('Failed to generate PDFs. Please try again.');
                }
            }
        });
    }
   </script>
@endsection