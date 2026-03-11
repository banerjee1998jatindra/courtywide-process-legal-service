@extends('commons.main')
@section('content')
   
        <div class="content-wrapper">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="cncl_tleb">
                                <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <div class="row">
                                        <div class="col-sm-12 table-responsive">
                                            <table id="pending-order-table" class="table dataTable no-footer" role="grid"
                                                aria-describedby="order-listing_info">
                                                <thead>
                                                    <tr role="row">
                                                        <th class="sorting_desc" tabindex="0"
                                                            aria-controls="order-listing" rowspan="1" colspan="1"
                                                            aria-label="Job ID" aria-sort="descending">Job Id
                                                        </th>
                                                        <th class="sorting_desc" tabindex="0"
                                                            aria-controls="order-listing" rowspan="1" colspan="1"
                                                            aria-label="Servee Name" aria-sort="descending">Name
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1" aria-label="Job Type">Job Type
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1"
                                                            aria-label="Hearing Date/Hearing Time<">Hearing Date/Hearing
                                                            Time</th>
                                                        <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1" aria-label="Charges">Charges
                                                        </th>
                                                        <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                            rowspan="1" colspan="1" aria-label="Action">Action
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                    @if( isset($order['Defendants']['Defendant']['DefendantID']) )
                                                        @php
                                                            $orderInfo = $order['Defendants']['Defendant'];
                                                        @endphp
                                                        @foreach ($orderInfo['Jobs'] as $job)
                                                            
                                                            @php
                                                            
                                                                $charge = 0 ;
                                                                $charges = [];
                                                                $jobType = '';
                                                                
                                                                if( isset($job['Charges']['Charge']['Amount']) ) 
                                                                {
                                                                    $charges[] = $job['Charges']['Charge'];
                                                                    $jobType = $job['Charges']['Charge']['ChargeName'];
                                                                } else {
                                                                    $charges = $job['Charges']['Charge'];
                                                                    $jobType = $job['Charges']['Charge'][0]['ChargeName'];
                                                                }
                                                                
                                                                foreach($charges as $char) 
                                                                {
                                                                    $charge += $char['Amount'];
                                                                }
                                                            @endphp
                                                            <tr class="odd">
                                                                <td>#{{ $job['JobNum'] }}</td>
                                                                <td>{{ $orderInfo['Name'] }}</td>
                                                                <td>{{ $jobType }}</td>
                                                                <td>{{ $job['HearingDate'] . ' / ' . $job['HearingTime'] }}
                                                                </td>
                                                                <td>${{ $charge }}
                                                                </td>
                                                                <td>
                                                                    <a target="_blank" class="btn btn-primary text-white" href="{{ url('order-details-view', ['jobId' => $job['JobNum'], 'id' => $order['orderInfo']->id ]) }}">View Details</a>
                                                                    
                                                                    <a class="btn btn-primary text-white" href="{{ url('/order-dispatch-email', [  'zipcode' => (int)$job['ZipCode'], 'jobId' => (int)$job['JobNum'], 'id' => $order['orderInfo']->id  ]) }}">Dispatch Order</a>
                                                                    @foreach( $order['orderInfo']['jobStatus'] as $key => $jobz )
                                                                        @if( $jobz['job_id'] == $job['JobNum'] && !empty($jobz['invoice_id']) )
                                                                            <a target="_blank" class="btn btn-primary text-white" href="{{ route('downloadInvoice', ['id' => $jobz['invoice_id']]) }}">Invoice</a>
                                                                        @endif
                                                                    @endforeach
    
                                                                    @if(!empty($job['Attachments']['Attachment']))
                                                                    @if (isset($job['Attachments']['Attachment']['doctype']))
                                                                        @if (Str::endsWith($job['Attachments']['Attachment']['doctype'], '_Proof'))
                                                                            <a target="_blank" class="btn btn-primary" href="{{ route('downloadLdmaxAttatchments3', ['id' => $job['Attachments']['Attachment']['AttachmentID']]) }}">Download POS</a>
                                                                            
                                                                            @isset($jobid[$job['JobNum']])
                                                                                <a class="btn btn-primary text-white" href="{{url('/send-email',$jobid[$job['JobNum']])}}">Send Email</a>
                                                                            @endisset
                                                                        @endif
                                                                    @else
                                                                        @foreach ($job['Attachments']['Attachment'] as $key3 => $value3)
                                                                            @if (Str::endsWith($value3['doctype'], '_Proof'))
                                                                                <a target="_blank" class="btn btn-primary text-white" href="{{ route('downloadLdmaxAttatchments3', ['id' =>$value3['AttachmentID']]) }}">Download POS</a>
                                                                                
                                                                                @isset($jobid[$job['JobNum']])
                                                                                    <a class="btn btn-primary text-white" href="{{url('/send-email',$jobid[$job['JobNum']])}}">Send Email</a>
                                                                                @endisset
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                    @endif

                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        @foreach ($order['Defendants']['Defendant'] as $orderInfo)

                                                            @foreach ($orderInfo['Jobs'] as $job)
                                                            
                                                                @php
                                                                
                                                                    
                                                                    $charge = 0 ;
                                                                    $charges = [];
                                                                    $jobType = '';
                                                                    
                                                                    if( isset($job['Charges']['Charge']['Amount']) ) 
                                                                    {
                                                                        $charges[] = $job['Charges']['Charge'];
                                                                        $jobType = $job['Charges']['Charge']['ChargeName'];
                                                                    } else {
                                                                        $charges = $job['Charges']['Charge'];
                                                                        $jobType = $job['Charges']['Charge'][0]['ChargeName'];
                                                                    }
                                                                    
                                                                    foreach($charges as $char) 
                                                                    {
                                                                        $charge += $char['Amount'];
                                                                    }
                                                                @endphp
                                                                <tr class="odd">
                                                                    <td>#{{ $job['JobNum'] }}</td>
                                                                    <td>{{ $orderInfo['Name'] }}</td>
                                                                    <td>{{ $jobType }}</td>
                                                                    <td>{{ $job['HearingDate'] . ' / ' . $job['HearingTime'] }}
                                                                    </td>
                                                                    <td>${{ $charge }}
                                                                    </td>
                                                                    <td>
                                                                        <a target="_blank" class="btn btn-primary text-white" href="{{ url('order-details-view', ['jobId' => $job['JobNum'], 'id' => $order['orderInfo']->id ]) }}">View Details</a>
                                                                        
                                                                        <a class="btn btn-primary text-white" href="{{ url('/order-dispatch-email', [  'zipcode' => (int)$job['ZipCode'], 'jobId' => (int)$job['JobNum'], 'id' => $order['orderInfo']->id  ]) }}">Dispatch Order</a>
                                                                        @foreach( $order['orderInfo']['jobStatus'] as $key => $jobz )
                                                                            @if( $jobz['job_id'] == $job['JobNum'] && !empty($jobz['invoice_id']) )
                                                                                <a target="_blank" class="btn btn-primary text-white" href="{{ route('downloadInvoice', ['id' => $jobz['invoice_id']]) }}">Invoice</a>
                                                                            @endif
                                                                        @endforeach
        
                                                                        @if(!empty($job['Attachments']['Attachment']))
                                                                        @if (isset($job['Attachments']['Attachment']['doctype']))
                                                                            @if (Str::endsWith($job['Attachments']['Attachment']['doctype'], '_Proof'))
                                                                                <a target="_blank" class="btn btn-primary" href="{{ route('downloadLdmaxAttatchments3', ['id' => $job['Attachments']['Attachment']['AttachmentID']]) }}">Download POS</a>
                                                                            @endif
                                                                        @else
                                                                            @foreach ($job['Attachments']['Attachment'] as $key3 => $value3)
                                                                                @if (Str::endsWith($value3['doctype'], '_Proof'))
                                                                                    <a target="_blank" class="btn btn-primary text-white" href="{{ route('downloadLdmaxAttatchments3', ['id' =>$value3['AttachmentID']]) }}">Download POS</a>
                                                                                @endif
                                                                            @endforeach
                                                                        @endif
                                                                        @endif
                                                                        
                                                                    @isset($jobid[$job['JobNum']])
                                                                        <a class="btn btn-primary text-white" href="{{url('/send-email',$jobid[$job['JobNum']])}}">Send Email</a>
                                                                    
                                                                    @endisset

                                                                    </td>
                                                                </tr>
                                                            @endforeach

                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
  
@endsection
