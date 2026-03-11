<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <!----------Custom CSS------------>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <script src="//d2wy8f7a9ursnm.cloudfront.net/v7/bugsnag.min.js"></script>
    <script type="module">
        import BugsnagPerformance from '//d2wy8f7a9ursnm.cloudfront.net/v1/bugsnag-performance.min.js'
        Bugsnag.start({ apiKey: '{{ env('BUGSNAG_FRONT_API_KEY') }}' })
        BugsnagPerformance.start({ apiKey: '{{ env('BUGSNAG_FRONT_API_KEY') }}' })
    </script>
</head>

<body>
    <section class="registrsecty loginscty py-5">
        <div class="container">
            <div class="row g-0 align-items-center">
                <div class="col-md-4">
                    <div class="lftprt">
                        <div>
                            <h2>Create your Account</h2>
                            <p>To keep track on your dashboard please login with your personal info.</p>
                            <div class="btnprt mt-4">
                                <a href="{{ url('user-information-register') }}"
                                    class="lgmnbtn">Register</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8 text-center">
                    <div class="rghtprt d-flex flex-column justify-content-center">
                        <div class="cform mt-4">
                            <h2 class="text-center">You have successfully disconnected from Quickbooks.</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
</body>

</html>
