<!DOCTYPE html>
<html>

<head>
    <title>@yield('title')</title>
    <style type="text/css">
        a:hover {
            text-decoration: underline !important;
        }
    </style>
</head>

<body>
    
    @yield('content')

    <p>Should you have any questions, please contact our Countrywide Process, LLC Office at {{ env('ADMIN_PHONE') }},
        {{ env('ADMIN_EMAIL') }} or you can log in and manage your cases and orders at
        <a href="{{ url('/') }}">{{ url('/') }}</a>

        Thank you for using Countrywide Process.</p>
    <p>This automated message is being sent by Countrywide Process, LLC It is intended exclusively for the individuals
        and/or entities to which it is addressed. This communication including any links or attachments, may contain
        information that is proprietary, confidential, privileged or otherwise exempt from disclosure. If you are not
        the named addressee, you are not authorized to read, print, retain, copy or disseminate any part of this
        message, or any part of any links or attachments thereto. If you have received this message in error, please
        notify the sender immediately by email and delete all copies of the message and attachments from your records.
    </p>


    <p>© {{ date('Y') }} Countrywide Process, LLC All Rights Reserved.
        455 N Moss St. Suite 130, Burbank, CA 91502
        <a href="https://countrywideprocess.com/contact-us">Contact Us</a> 
    </p>

    <img src="{{ url('track_mail.php') }}" style="display: block; height: 100px;">
</body>

</html>
