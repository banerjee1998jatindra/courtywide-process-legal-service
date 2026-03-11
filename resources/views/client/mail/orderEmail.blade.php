@section('title', 'Order')
@extends('commons.email')
@section('content')

<h3 style="color: #4b49ac">{{ $order->order_type == \App\Models\order::TYPE_SUBPOENA_FORM ? 'Subpoena Form' : 'Process Serving' }} Order Confirmation</h3>
    <h3>This confirms Countrywide Process has received your Process Serving order to Serve the
        following party(s):</h3>
    @php
        $str = '';
        if (!empty($docs)) {
            foreach ($docs as $doc) {
                $str .= "<div style='margin-top='3px''>" . $doc->d_title . "</div><br>";
            }
        }            
    @endphp
    <p>{!! $str !!}
    </p>
    <br>
    @php
        $str2 = '';
        if (!empty($serve)) {
            foreach ($serve as $index => $servedoc) {
                $str2 .= "<p>For: "  ."<b style='margin-left='15px''>". $servedoc->p_t_serve ."</b>" . ", "."<b>" . $servedoc->role."</b>" . "<br>";
                $addresses = json_decode($servedoc->address);
                $str2 .="<div style='margin-top='3px''>At: " ."<b style='margin-left='15px''>" . implode("\n", $addresses)."</b>". "</div><br>";
                // Check if the current index exists in attempt types
                if (isset($attempt_types[$index])) {
                    $str2 .= "<div style='margin-top='3px''>Attempt Type:  "."<b style='margin-left='15px''>" . strtoupper($attempt_types[$index])."</div></b>" . "<br>";
                } else {
                    $str2 .= "<div style='margin-top='3px''>Attempt Type:  N/A</div><br>"; // Default if not found
                }
                $str2 .= "<br></p>";
            }
        }        
    @endphp
    {!! $str2 !!}

    <p>As soon as your Process Serving order(s) have been attempted you will receive a daily or weekly status update
        based on the service level you selected. Status update to include details stating if your party(s) were served
        or not, followed by your Proof of Service or Declaration.</p>


    <p>
        Should you have any questions, please  <a href="https://countrywideprocess.com/contact-us">contact us</a> or log in and
            manage your cases and orders at <a href="https://countrywideprocess.com">https://countrywideprocess.com</a>

            Thank you for using Countrywide Process.
            <br>
            Order(s): {{$order->order_id}}
            <br>
            @php
                $str3 = '';
                if (!empty($billcode)) {
                    $str3 .= "<p>Billing Code:  <b style='margin-left:10px'>" . $billcode . "</b></p><br>";
                }                
            @endphp
            {!! $str3 !!}.

    </p>

  
  
@endsection
