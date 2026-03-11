@section('title', 'Welcome To Countrywide Process')
@extends('commons.email')
@section('content')
    <h2 style="color: #324ab1">Accept your order and update orders in minutes!</h2>
    <h3>Hi, {{ $serverData['first_name'] }},</h3>

    <p>
        Thank you for registering with Countrywide Process!
    </p>
    <p>
        <strong style="color: red">Important Account Information</strong>
    </p>
    <p>
        Your login email is: <strong>{{ $serverData['email'] }}</strong>
    </p>
    <p>
        Your Partner Account #: <strong>{{ $serverData['id'] }}</strong>
    </p>
    <p>
        Your Account Zip Code is: <strong>{{ $serverData['zip_code'] }}</strong>
    </p>
    <p>
        Your Partner Account Type is: <strong>{{ $serverData['role'] == 'vendor' ? 'Individual Process Server' : 'Process Service Agency' }}</strong>
    </p>
    <p>
        <em>If this is not the type of account you intended on opening please <a href="https://www.countrywideprocess.com/contact-us">Contact Us</a>.</em>
    </p>
    <p>
        <em>View your Electronic <a href="https://legalconnect.s3.amazonaws.com/tenantlogos/countrywideprocess/docs/EndUserTermsOfService.pdf">Terms of Service</a> and <a href="https://d106vg71wiygj.cloudfront.net/Customers/211556/SignupAgreements-Kenneth-Petrbok.pdf">Sign-Up Agreement.</a>.</em>
    </p>
    <p>
        <em>If you are an Administrator on your account, please keep this information handy as you will need it to add additional users to your account on our <a href="https://countrywideprocess.legalconnect.com/">website</a>.</em>
    </p>
    <p>
        <strong>Getting Started</strong><br>
        Sign into your account at <a href="{{ env('APP_URL') }}">{{ env('APP_NAME') }} </a> with your email and password (If an Administrator created your account, please ask them for your password). Once inside, simply click on Dashboard and check your incoming tab for any New Order(s). Once accepted, you can add attempts and notes and complete the order from your computer or other device.
    </p>
    <p>We look forward to working with you!</p>

@endsection