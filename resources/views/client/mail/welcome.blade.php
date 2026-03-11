
@section('title', 'Welcome to Countrywide Process')
@extends('commons.email')
@section('content')

    <h1 style="color: #4b49ac">Submit your order within minutes!</h1>
    <h4>Hi {{ $name }},</h4>
    <p>Thank you for registering with Countrywide Process!</p>
    <p>Your login email is: <a href="mailto:"><strong>{{ $email }}</strong></a></p>
    @if (!empty($pass))
        <p>Your Customer password is: <strong>{{ $pass }}</strong></p>        
    @endif
    @if (!empty($type))
        <p>Your Customer Type is: <strong>{{ $type }}</strong></p>        
    @endif
    <small><em>View your Electronic<a href="#!"><strong>Terms of Service</strong></a>and<a
                href="#!"><strong>Sign-Up Agreement</strong></a>.
        </em></small>
    <small><em>If you are an Administrator on your account, please keep this information handy as you will need it to
            add additional users to your account on our website.</em></small>
    <p><strong>Getting Started</strong></p>
    <p>Sign into your account at<a
            href="{{ url('/') }}"><strong>{{ env('APP_NAME') }}</strong></a> with
        your
        email and password (If an
        Administrator created your account, please ask them for your password). Once inside, simply click on Place an
        Order, select the type of service you would like to purchase, and complete the ordering process. Once your order
        is placed, we will take care of the rest.</p>
   
    <a style="display: block" href="#!"><strong>Contact Us</strong></a>
    <p><a href="{{ url('email-verify/' . $id) }}"><strong>Click here</strong></a> to finalise
        your acount and login
    </p>

    @endsection
