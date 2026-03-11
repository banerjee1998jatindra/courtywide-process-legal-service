@extends('server.app')

@section('custom_css')
    <style>
        @font-face {
            font-family: myFirstFont;
            src: url(../font/arialunicodems.ttf);
        }

        @font-face {
            font-family: myFirstFont;
            src: url(../font/mistral/MISTRAL.TTF);
        }

        @font-face {
            font-family: myFirstFont;
            src: url(../font/rage/RAGE_1.TTF);
        }

        a {
            text-decoration: none;
            color: #000;
        }


        .wrap {
            border: 1px solid #000;
            padding: 10px 21px 11px 23px;
        }

        .box {
            margin-top: 2rem;
        }

        .wrap p {
            font-size: 15px;
        }

        .wrap h6 {
            font-size: 20px;
        }

        .box-wrp-form input {
            border: 0;
            border-bottom: 1px solid #000;
        }

        .check-form input {
            border: 1px solid #0d6efd !important;
            border-radius: 50% !important;
        }

        .arial-text h4 {
            margin-top: 1rem;
        }

        .check-form {
            margin-top: 2rem;
        }

        .arial-text {
            position: relative;
            border: 2px solid #0d6efd;
            border-radius: 20px;
            z-index: -1;
            margin-top: 23px;
            margin-left: 0px;
            ;
        }

        .arial-text::after {
            position: absolute;
            content: "";
            background-color: #fff;
            width: 100%;
            height: 107px;
            left: 28px;
            top: -8px;
            z-index: -1;
        }

        .arial-text h4,
        .arial-text p {
            position: relative;
            z-index: 1;
        }

        .arial-text h4 {
            position: relative;
            z-index: 1;
            margin-top: 13px;
            margin-left: 13px;
        }

        .form-check {
            margin-bottom: 36px;
        }

        .form-check-input:checked[type=radio] {
            background-image: url(../image/check.png) !important;
            color: #fff !important;
        }
        .circle {
            display: inline-block;
            width: 40px; /* Adjust the size as needed */
            height: 40px; /* Adjust the size as needed */
            line-height: 40px; /* Match this to the height to center text vertically */
            border-radius: 50%;
            background-color: #fff; /* Adjust the background color as needed */
            text-align: center;
            font-size: 20px; /* Adjust the font size as needed */
        }

        .card .card-body.cardmxy{
            padding: 0.65rem;
            border-radius: 0px !important;
        }

        .card{
            border-radius: 10px !important;
        }
        
        .dashboard_page .cardmxy{
            justify-content: space-between;
        }
        .card .card-body .rightprt {
            display: flex;
            align-items: center;
        }
        .card .card-body .rightprt img {
            width: 40px;
            height: auto;
        }
        .card .card-body .rightprt h2 {
            margin-left: 8px;
            margin-bottom: 0;
        }
        .card .card-body .rightprt .icon-background {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            padding: 5px;
            display: flex;
        }
    </style>
@endsection

@section('content')
    <link
        href="https://fonts.googleapis.com/css2?family=Allura&family=Great+Vibes&family=Parisienne&family=Satisfy&family=Cookie&family=Dancing+Script&family=Sacramento&family=Kalam&display=swap"
        rel="stylesheet">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-12 grid-margin">
                    <div class="row">
                        <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                            <h3 class="font-weight-bold">Welcome {{ session('admin_name') }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                    <div class="card card-ble">
                        <a href="{{ url('/server/incoming-orders') }}">
                            <div class="card-body cardmxy">
                                <div class="leftprt">
                                    <h3 class="mb-2 text-white">Incoming Orders</h3>
                                </div>
                                <div class="rightprt">
                                    <div class="icon-background">
                                        <img src="{{ asset('images/icons/violet/incoming.png') }}">
                                    </div>
                                    <h2><strong class="circle text-primary">{{ count( $allOrders['incoming'] ) }}</strong> </h2>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                    <div class="card card-ble">
                        <a href="{{ url('/server/pending-orders') }}">
                            <div class="card-body cardmxy">
                                <div class="leftprt">
                                    <h3 class="mb-2 text-white">Pending Orders</h3>
                                </div>
                                <div class="rightprt">
                                    <div class="icon-background">
                                        <img src="{{ asset('images/icons/violet/pending.png') }}">
                                    </div>
                                    <h2><strong class="circle text-primary">{{ count( $allOrders['pending'] ) }}</strong> </h2>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 mb-4 mb-lg-3 stretch-card transparent">
                    <div class="card card-ble">
                        <a href="{{ url('/server/executed-orders') }}">
                            <div class="card-body cardmxy">
                                <div class="leftprt">
                                    <h3 class="mb-2 text-white">Executed Orders</h3>
                                </div>
                                <div class="rightprt">
                                    <div class="icon-background">
                                        <img src="{{ asset('images/icons/violet/executed.png') }}">
                                    </div>
                                    <h2><strong class="circle text-primary">{{ count( $allOrders['executed'] ) }}</strong> </h2>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-3 mb-lg-3 stretch-card transparent">
                    <div class="card card-ble">
                        <a href="{{ url('/server/closed-orders') }}">
                            <div class="card-body cardmxy">
                                <div class="leftprt">
                                    <h3 class="mb-2 text-white">Closed Orders</h3>
                                </div>
                                <div class="rightprt">
                                    <div class="icon-background">
                                        <img src="{{ asset('images/icons/violet/close.png') }}">
                                    </div>
                                    <h2><strong class="circle text-primary">{{ count( $allOrders['completed'] ) }}</strong> </h2>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

@endsection