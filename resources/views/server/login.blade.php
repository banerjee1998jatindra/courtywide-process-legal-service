@extends('commons.auth-server')
@section('title')
Server Login Form
@endsection
@section('content')
<section class="registrsecty loginscty py-5">
    <div class="container">
        <div class="row g-0 align-items-center">
            <div class="col-md-12 text-center">
                <div class="rghtprt d-flex flex-column justify-content-center">
                    <h2>Process Server Login</h2>
                    <div class="cform mt-4">
                        <form method="POST" action="{{ route('server_login_submit') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3 material-textfield">
                                        <input type="email" id="email" name="email" placeholder="">
                                        <label for="">Email</label>

                                        @error('email')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 material-textfield position-relative">
                                        <input type="password" id="password" name="password" placeholder="">
                                        <label for="">Password</label>
                                        <a href="#!" id="hide_unhide"><i class="fa fa-eye" aria-hidden="true"></i></a>

                                        @error('password')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            @if (null != session('error'))
                                <div class="alert alert-danger fade show pe-5" role="alert">
                                    <span class="badge rounded-pill badge-danger shadow-100">Error</span>
                                    &nbsp; {{ session('error') }}
                                </div>
                            @endif
                            @if (null != session('success'))
                                <div class="alert alert-success  fade show pe-5" role="alert">
                                    <span class="badge rounded-pill badge-success shadow-100">Success</span>
                                    &nbsp; {{ session('success') }}
                                </div>
                            @endif
                            @if (null != session('warning'))
                                <div class="alert alert-warning fade show pe-5" role="alert">
                                    <span class="badge rounded-pill badge-warning shadow-100">Warning</span>
                                    {{ session('warning') }}
                                </div>
                            @endif
                            <div class="form-check">
                                <input name="remember_me" class="form-check-input" type="checkbox" value="" id="remember_me">
                                <label class="form-check-label" for="flexCheckChecked">
                                Remember Me
                                </label>
                            </div>
                            <a href="{{ url('forgot-password') }}">Forgot Password? Click Here</a>
                            <div class="actnbtns mt-5">
                                <ul>
                                    <li><button type="submit" href="javascript:void(0)"
                                            class="penqbtn">Login</button></li>
                                </ul>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    var passwordType = 'password';
    $("#hide_unhide").on('click', function(e) {
        if( passwordType === 'password' )
        {
            $("#password").attr('type', 'text');
            passwordType = 'text';
        } else {
            $("#password").attr('type', 'password');
            passwordType = 'password';
        }
    })    
</script>
@endsection
