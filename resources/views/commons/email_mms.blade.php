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

    <p>Please reply as soon as possible or click the following link to login and update the order on <a href="https://app.countrywideprocess.com/server">app.countrywideprocess.com/server</a></p>
    <p>Thank you for your anticipated quick update.</p>
    <p>Best regards,</p>
    <p>The Countrywide Team</p>
    <p>{{ env('ADMIN_PHONE') }}</p>
</body>

</html>
